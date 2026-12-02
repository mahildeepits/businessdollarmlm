<?php
namespace App\Services;

use Validator;
use App\Models\User;
use App\Models\WalletOtp;
use App\Models\Transaction;
use App\Models\DepositsTracking;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use App\Models\TransactionTracking;
use Illuminate\Support\Facades\Hash;

class TransactionsService{
    public function editWalletAddress($request)
    {
        $rules = [
            'wallet_address' => ['required', 'string'],
            'type' => 'required',
            'otp' => 'required_unless:skip_otp,1',
        ];
        if (strtoupper((string) $request->type) === 'BEP-20') {
            $rules['wallet_address'][] = 'regex:/^0x[a-fA-F0-9]{40}$/';
        }

        $validator = Validator::make($request->all(), $rules, [
            'wallet_address.regex' => 'Please enter a valid BSC / BEP-20 wallet address (starts with 0x and 42 characters)',
            'otp.required_unless' => 'OTP is required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $skip_otp = ($request->has('skip_otp') && $request->skip_otp == 1) ? true : false;
        $user = User::find(authUser()->id);

        if ($skip_otp == false) {
            // 1. Verify Email OTP
            $varifiedResponse = checkOtp($request->otp);
            if ($varifiedResponse['status'] == false) {
                return response()->json(['errors' => ['otp' => [$varifiedResponse['message']]]], 422);
            }
        }

        $address = strtolower(trim($request->wallet_address));
        $type = $request->type;

        // Restriction: Ensure the wallet address is unique across all users (excluding current user)
        $isUsed = User::where(function($query) use ($type, $address) {
            $query->where('wallet_addresses->' . $type, $address)
                  ->orWhere('bep20_wallet_address', $address) // Check flat column as well
                  ->orWhere('wallet_addresses', 'LIKE', '%"' . $address . '"%'); // Extra fallback for JSON strings
        })->where('id', '!=', $user->id)->exists();

        if ($isUsed) {
            return response()->json(['status' => false, 'message' => 'This wallet address is already used. Please try another one', 'code' => 400]);
        }

        DB::beginTransaction();
        try {
            if ($address != null && $address != '' && $user != null) {
                $existingAddresses = $user->wallet_addresses ?? [];

                // Decode if stored as JSON string
                if (is_string($existingAddresses)) {
                    $existingAddresses = json_decode($existingAddresses, true);
                }

                // Update the address for the specific type
                $existingAddresses[$type] = $address;
                $updateData = ['wallet_addresses' => $existingAddresses];
                if (strtoupper($type) === 'BEP-20') {
                    $updateData['bep20_wallet_address'] = $address;
                }

                if (!$user->google2fa_setup_at && $user->google2fa_secret) {
                    $updateData['google2fa_setup_at'] = now();
                }

                if ($user->update($updateData)) {
                    if ($skip_otp == false) {
                        $otp = WalletOtp::where('otp', $request->otp)->first();
                        if ($otp) {
                            $otp->update(['is_used' => 1]);
                        }
                    }
                    DB::commit();
                    return response()->json(['status' => true, 'message' => 'Wallet Address added successfully', 'refresh' => true, 'code' => 200], 200);
                }
            }
            throw new \Exception("Error Processing Request", 1);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $th->getMessage(), 'code' => 400], 400);
        }
    }
    public function addTransaction($request){
        $validator = Validator::make($request->all(),[
            'amount'      => 'required|numeric|min:10',
            'email_otp'   => 'required',
            'income_type' => 'required|in:roi,ib',
        ]);
        if($validator->fails()){
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = authUser();
        
        // 1. Verify Email OTP
        $otpResponse = checkOtp($request->email_otp);
        if ($otpResponse['status'] == false) {
            return response()->json(['status' => false, 'message' => $otpResponse['message'], 'code' => 400]);
        }

        // 2. Fetch Wallet Address
        $userWallets = $user->wallet_addresses ?? [];
        if (empty($userWallets['BEP-20'])) {
            return response()->json(['status' => false, 'message' => 'BEP-20 Wallet Address is missing. Please add it first.', 'code' => 400]);
        }
        $formattedBankDetails = $userWallets['BEP-20'];

        // 3. Check Balance with Trading Lock & $50 Lock (Removed for separate wallets)
        $totalBalance = $user->income_balance;
        
        $categoryName = '';
        if ($request->income_type === 'roi') {
            $availableBalance = $user->getROIBalance();
            $categoryName = 'Withdrawal - Profit';
        } else {
            $availableBalance = $user->getIBBalance();
            $categoryName = 'Withdrawal - IB';
        }

        if($request->amount > $availableBalance){
            return response()->json(['status' => false,'message' => 'Insufficient Balance in the selected wallet.','code' => 400]);
        }

        // 3.0.1 Check Max Withdrawal Limit (2x Deposit + Referrals)
        $maxLimit = $user->getWithdrawalLimit();
        $totalWithdrawn = $user->getTotalWithdrawals();
        $remainingLimit = $user->getRemainingWithdrawalLimit();

        // if ($request->amount > $remainingLimit) {
        //     return response()->json([
        //         'status' => false, 
        //         'message' => 'Withdrawal Limit Exceeded! Your total limit is $' . number_format($maxLimit, 2) . '. Remaining limit is $' . number_format($remainingLimit, 2) . '. Please deposit more or refer direct members to increase your limit.', 
        //         'code' => 400
        //     ]);
        // }

        // 3.0.2 Check Per-Transaction Category Limit
        $activeCategory = $user->agentCategory();
        // if ($activeCategory) {
        //     $categoryUnlockBalance = $activeCategory->unlock_balance;
        //     $maxSingleLimit = ($categoryUnlockBalance == 50) ? 200 : $categoryUnlockBalance;

        //     if ($request->amount > $maxSingleLimit) {
        //         return response()->json([
        //             'status' => false, 
        //             'message' => "Maximum withdrawal limit for your current level ({$activeCategory->name}) is $" . number_format($maxSingleLimit, 2) . " per transaction.", 
        //             'code' => 400
        //         ]);
        //     }
        // }

        // 3.1 Check Activation Date (3 days wait from Agent Category Activation)
        $latestAgentCategoryRecord = $user->firstUserAgentCategory;
        $activationDate = $latestAgentCategoryRecord ? $latestAgentCategoryRecord->created_at : ($user->joiningKit?->used_at ?? $user->created_at);
        $daysSinceActivation = \Carbon\Carbon::parse($activationDate)->diffInDays(\Carbon\Carbon::now());

        // if ($daysSinceActivation < 3) {
        //     return response()->json(['status' => false, 'message' => 'Withdrawal can be done after 3 days of activation/upgrade.', 'code' => 400]);
        // }



        // 3.1.5 Check 72 hours since last withdrawal
        $lastWithdrawal = Transaction::where('user_id', $user->id)
                            ->where('type', 'withdrawl')
                            ->latest()
                            ->first();

        // if ($lastWithdrawal && \Carbon\Carbon::parse($lastWithdrawal->created_at)->addHours(72)->isFuture()) {
        //     return response()->json(['status' => false, 'message' => 'You can only make another withdrawal 72 hours after your previous withdrawal.', 'code' => 400]);
        // }



        // 4. Monthly Transaction Limit (Max 5)
        $monthlyLimit = 5;
        $monthlyCount = Transaction::where('user_id', $user->id)
            ->where('type', 'withdrawl')
            ->whereIn('status', ['pending', 'success', 'Completed']) // Count non-rejected ones
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        if ($monthlyCount >= $monthlyLimit) {
            return response()->json(['status' => false, 'message' => "Monthly withdrawal limit reached. You can only perform {$monthlyLimit} withdrawals per month.", 'code' => 400]);
        }

        // 5. Calculate 6% TDS
        $tds_percentage = 0.06;
        $tds_amount = round($request->amount * $tds_percentage, 2);
        $net_amount = round($request->amount - $tds_amount, 2);

        $data = [
            'wallet_address'   => $formattedBankDetails,
            'amount'           => $request->amount,
            'transaction_fees' => $tds_amount,
            'net_amount'       => $net_amount,
            'user_id'          => $user->id,
            'status'           => 'pending',
            'type'             => 'withdrawl',
        ];

        try {
            DB::beginTransaction();
            $transaction = Transaction::create($data);
            TransactionTracking::create([
                'user_id'     => $user->id,
                'type'        => 'withdrawl',
                'keyword'     => 'Transaction',
                'amount'      => $data['amount'],
                'transaction_fee'  => $tds_amount,
                'net_amount'  => $net_amount,
                'related_id'  => $transaction->id,
                'remark'      => 'Withdrawal Income (6% TDS Deducted)',
            ]);

            \App\Models\UnifiedTransaction::create([
                'user_id'          => $user->id,
                'amount'           => $data['amount'],
                'transaction_type' => 'Debit',
                'category'         => $categoryName,
                'related_id'       => $transaction->id,
                'status'           => 'Pending',
                'description'      => 'Withdrawal Request initiated for $' . number_format($data['amount'], 2) . ' (TDS: $' . $tds_amount . ')',
            ]);

            // Mark OTP as used
            $otp = WalletOtp::where('user_id', $user->id)->where('otp', $request->email_otp)->first();
            if($otp){
                $otp->update(['is_used' => 1]);
            }

            // Check if Agent Category needs to be reset (Low Balance)
            $remainingBalance = round($totalBalance - $request->amount, 2);
            $activeCategory = $user->agentCategory();
            if ($activeCategory && $remainingBalance < $activeCategory->unlock_balance) {
                $user->latestUserAgentCategory()->update(['is_active' => 0]);

                // Find the highest category the user qualifies for with the remaining balance
                $eligibleCategory = \App\Models\AgentCategory::where('unlock_balance', '<=', $remainingBalance)
                    ->orderBy('unlock_balance', 'desc')
                    ->first();

                if ($eligibleCategory) {
                    \App\Models\UserAgentCategory::updateOrCreate(
                        [
                            'user_id' => $user->id,
                            'agent_category_id' => $eligibleCategory->id,
                        ],
                        [
                            'is_active' => 1,
                        ]
                    );
                }
            }

            DB::commit();
            return response()->json(['status' => true,'message' => 'Withdrawal request placed successfully. The process will take 24-72 hours.','refresh' => true,'code' => 200],200);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => false,'message' => $th->getMessage(),'code' => 400]);
        }
    }
    public function setTransactionPin($request){
        $validator = Validator::make($request->all(),[
            'current_password' => 'required',
            'wallet_pin' => 'required|min:4|max:4',
            'confirm_pin' => 'required|min:4|max:4',
            'otp' => 'required_unless:skip_otp,1',
        ],[
            'otp.required_unless' => 'OTP is required',
        ]);
        if($validator->fails()){
            return response()->json(['errors' => $validator->errors() ],422);
        }
         $skip_otp = ($request->has('skip_otp') && $request->skip_otp == 1) ? true : false;
        if((!$request->has('skip_otp') || $request->skip_otp != 1) && $request->otp == null){
            return response()->json(['errors' => ['otp' => ['OTP is required']]], 422);
        }
        $user = authUser();
        $confirmed = Hash::check($request->current_password,$user->password);
        if(!$confirmed){
            return response()->json(['status' => false,'message' => 'Incorrect Password','code' => 400]);
        }
        if($request->wallet_pin != $request->confirm_pin){
            return response()->json(['status' => false,'message' => 'Pin confirm does not match','code' => 400]);
        }
        if($skip_otp == false){
            $varifiedResponse = checkOtp($request->otp);
            if ($varifiedResponse['status'] == false) {
                return response()->json(['errors' => ['otp' => [$varifiedResponse['message']]]], 422);
            }
        }

        try {
            if($user->update(['wallet_pin' => Hash::make($request->wallet_pin)])){
                if($skip_otp == false){
                    $otp = WalletOtp::where('otp', $request->otp)->first();
                    if($otp){
                        $otp->update(['is_used' => 1]);
                    }
                }
                return response()->json(['status' => true,'message' => 'Pin set successfully','refresh' => true,'code' => 200],200);
            }
            throw new \Exception("Error Processing Request", 1);
        } catch (\Throwable $th) {
            return response()->json(['status' => false,'message' => $th->getMessage(),'code' => 400]);
        }
    }
    public function addDepositTransaction($request){
        $validator = Validator::make($request->all(),[
            'paid_from_address' => 'required',
            'type' => 'required',
            'receipt' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
        ]);
        if($validator->fails()){
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $user = authUser();
        $data = $request->only('transaction_hash','type','paid_from_address');
        $data['user_id'] = $user->id;

        DB::beginTransaction();
        try {
            $filename = null;
            if ($request->hasFile('receipt')) {
                $file = $request->file('receipt');
                $filename = "receipt_" . time() . "_" . rand(11111111, 99999999) . "." . $file->getClientOriginalExtension();
                $file->move('images/receipts/', $filename);
            }

            // Find the registration request for this user and update it with the receipt
            $regRequest = \App\Models\RegistrationRequest::where('user_id', $user->id)
                ->where('status', 'pending')
                ->first();
            
            if (!$regRequest) {
                // Check for any other existing registration request for this user
                $regRequest = \App\Models\RegistrationRequest::where('user_id', $user->id)
                    ->orderBy('id', 'desc')
                    ->first();
            }

            if ($regRequest) {
                $regRequest->receipt = $filename;
                $regRequest->save();
            } else {
                // Create a pending request if none exists
                \App\Models\RegistrationRequest::create([
                    'user_id' => $user->id,
                    'receipt' => $filename,
                    'status' => 'pending',
                ]);
            }

            $transaction = DepositsTracking::create($data);
            if($transaction){
                DB::commit();
                return response()->json(['status' => true,'message' => 'Deposit receipt and details submitted successfully!','refresh' => true,'code' => 200]);
            }
            throw new \Exception("Error Processing Request", 1);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => false,'message' => $th->getMessage(),'code' => 400]);
        }
    }

    public function trackUserActivationDeposit($request)
    {
        $user = authUser();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 401);
        }

        if ($user->is_paid == 1) {
            return response()->json([
                'status' => true,
                'already_paid' => true,
                'message' => 'Your account is already active!',
                'redirect' => route('member.dashboard')
            ]);
        }

        $connectedAddress = $user->bep20_wallet_address ?? ($user->wallet_addresses['BEP-20'] ?? null);
        if (!$connectedAddress) {
            return response()->json([
                'status' => false,
                'message' => 'Connected BEP-20 wallet address is missing. Please add your BEP-20 wallet address from Wallet Address settings first.',
                'code' => 400
            ]);
        }

        $adminCharges = \App\Models\AdminCharge::first();
        $activationAmount = (float) ($adminCharges->activation_amount ?? 50.00);
        $companyAddress = $adminCharges->company_bep20_address ?: env('BEP_20_ADDRESS');

        if (!$companyAddress) {
            return response()->json([
                'status' => false,
                'message' => 'Company deposit address is not configured. Please contact administration.',
                'code' => 500
            ]);
        }

        $contractAddress = '0x55d398326f99059fF775485246999027B3197955'; // USDT BEP-20
        $inputHash = $request->input('transaction_hash') ? strtolower(trim($request->input('transaction_hash'))) : null;

        // Existing hashes
        $existingHashes = array_map('strtolower', array_filter(array_merge(
            Transaction::whereNotNull('transaction_hash')->pluck('transaction_hash')->toArray(),
            DepositsTracking::whereNotNull('transaction_hash')->pluck('transaction_hash')->toArray()
        )));

        if ($inputHash && in_array($inputHash, $existingHashes)) {
            return response()->json([
                'status' => false,
                'message' => 'This transaction hash has already been credited to an account.',
                'code' => 400
            ]);
        }

        $matchedTx = null;
        $NODE_REAL_URL = env('BEP_20_API');

        // Strategy A: If user provided a Tx Hash, check receipt directly
        if ($inputHash && $NODE_REAL_URL) {
            try {
                $res = \Illuminate\Support\Facades\Http::post($NODE_REAL_URL, [
                    'jsonrpc' => '2.0',
                    'id' => 1,
                    'method' => 'eth_getTransactionReceipt',
                    'params' => [$inputHash]
                ]);

                if ($res->successful()) {
                    $receipt = $res->json()['result'] ?? null;
                    if ($receipt && ($receipt['status'] === '0x1' || $receipt['status'] === 1)) {
                        foreach ($receipt['logs'] as $log) {
                            if (strtolower($log['address']) === strtolower($contractAddress) &&
                                isset($log['topics'][0]) && strtolower($log['topics'][0]) === '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef') {
                                $from = '0x' . substr($log['topics'][1], 26);
                                $to = '0x' . substr($log['topics'][2], 26);
                                $val = hexdec($log['data']) / 1e18;

                                if (strtolower($from) === strtolower($connectedAddress) &&
                                    strtolower($to) === strtolower($companyAddress) &&
                                    $val >= ($activationAmount - 0.10)) {
                                    $matchedTx = [
                                        'hash' => $inputHash,
                                        'from' => $from,
                                        'to' => $to,
                                        'amount' => $val,
                                    ];
                                    break;
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Error checking tx receipt: " . $e->getMessage());
            }
        }

        // Strategy B: eth_getLogs for Transfer(userConnected -> company)
        if (!$matchedTx && $NODE_REAL_URL) {
            try {
                $blockRes = \Illuminate\Support\Facades\Http::post($NODE_REAL_URL, [
                    'jsonrpc' => '2.0', 'id' => 1, 'method' => 'eth_blockNumber', 'params' => []
                ]);
                $fromBlock = "0x0";
                if ($blockRes->successful()) {
                    $currentBlock = hexdec($blockRes->json()['result'] ?? '0x0');
                    if ($currentBlock > 15000) {
                        $fromBlock = '0x' . dechex($currentBlock - 15000);
                    }
                }

                $userTopic = '0x000000000000000000000000' . strtolower(substr($connectedAddress, 2));
                $companyTopic = '0x000000000000000000000000' . strtolower(substr($companyAddress, 2));

                $logsRes = \Illuminate\Support\Facades\Http::post($NODE_REAL_URL, [
                    'jsonrpc' => '2.0',
                    'id' => 2,
                    'method' => 'eth_getLogs',
                    'params' => [
                        [
                            "fromBlock" => $fromBlock,
                            "toBlock"   => "latest",
                            "address"   => $contractAddress,
                            "topics"    => [
                                "0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef",
                                $userTopic,
                                $companyTopic
                            ]
                        ]
                    ]
                ]);

                if ($logsRes->successful()) {
                    $rawLogs = $logsRes->json()['result'] ?? [];
                    foreach ($rawLogs as $tx) {
                        $txHash = strtolower($tx['transactionHash'] ?? '');
                        if (in_array($txHash, $existingHashes)) {
                            continue;
                        }
                        $val = hexdec($tx['data'] ?? '0x0') / 1e18;
                        if ($val >= ($activationAmount - 0.10)) {
                            $matchedTx = [
                                'hash' => $txHash,
                                'from' => $connectedAddress,
                                'to' => $companyAddress,
                                'amount' => $val,
                            ];
                            break;
                        }
                    }
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning("Error in eth_getLogs: " . $e->getMessage());
            }
        }

        if (!$matchedTx) {
            return response()->json([
                'status' => false,
                'message' => 'No confirmed deposit of $' . number_format($activationAmount, 2) . ' USDT found yet from your connected wallet ' . $connectedAddress . ' to ' . $companyAddress . '. Please make sure you transferred from your registered wallet and allow 30-60 seconds for block confirmations before clicking Track My Deposit again.',
                'code' => 404
            ]);
        }

        // Matched! Perform activation
        DB::beginTransaction();
        try {
            $txHash = $matchedTx['hash'];
            $amount = round($matchedTx['amount'], 2);

            DepositsTracking::create([
                'user_id' => $user->id,
                'transaction_hash' => $txHash,
                'type' => 'BEP-20',
                'paid_from_address' => $connectedAddress,
                'confirmed_at' => now(),
            ]);

            $txRecord = Transaction::create([
                'user_id' => $user->id,
                'wallet_address' => $connectedAddress,
                'type' => 'deposit',
                'amount' => $amount,
                'transaction_fees' => 0,
                'net_amount' => $amount,
                'transaction_hash' => $txHash,
                'status' => 'success',
            ]);

            TransactionTracking::create([
                'user_id'    => $user->id,
                'type'       => 'deposit',
                'keyword'    => 'Transaction',
                'amount'     => $amount,
                'net_amount' => $amount,
                'related_id' => $txRecord->id,
                'remark'     => 'Activation Deposit tracked from connected BEP-20: ' . $connectedAddress,
            ]);

            \App\Models\UnifiedTransaction::create([
                'user_id'          => $user->id,
                'amount'           => $amount,
                'transaction_type' => 'Credit',
                'category'         => 'Deposit',
                'status'           => 'Completed',
                'tx_hash'          => $txHash,
                'description'      => 'Account Activation Deposit ($' . number_format($amount, 2) . ')',
            ]);

            $user->update([
                'is_paid' => 1,
                'user_icon' => 'payment-done.png',
                'activation_date' => now(),
            ]);

            // Trigger Direct Referral Income & Level Plan Activation
            \App\Helpers\RewardHelper::processActivationCommissions($user);

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Deposit verified successfully! Your account is now active.',
                'tx_hash' => $txHash,
                'redirect' => route('member.dashboard')
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $th->getMessage(), 'code' => 500]);
        }
    }
}
?>
