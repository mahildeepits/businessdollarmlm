<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DailyTrade;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DailyTradeController extends Controller
{
    public function index()
    {
        $user = auth('member')->user();
        $adminCharges = \App\Models\AdminCharge::first();
        $dailyEarning = (float) ($adminCharges->daily_roi_amount ?? 1.00);

        $todayTrade = DailyTrade::where('user_id', $user->id)
            ->where('trade_date', now()->toDateString())
            ->first();

        $isEligible = ($user->is_paid == 1);
        $totalWalletBalance = $user->income_balance ?? 0;

        $remainingSeconds = 0;
        if ($todayTrade && $todayTrade->status == 'pending') {
            $elapsedSeconds = now()->diffInSeconds($todayTrade->created_at);
            if ($elapsedSeconds >= 45) {
                // Auto-complete if user refreshes and 45s is up
                $this->finalizeTrade($todayTrade);
                $todayTrade->refresh();
            } else {
                $remainingSeconds = 45 - $elapsedSeconds;
            }
        }

        return view('dashboard.trade', compact(
            'todayTrade',
            'isEligible',
            'dailyEarning',
            'totalWalletBalance',
            'remainingSeconds'
        ));
    }

    public function store(Request $request)
    {
        $user = auth('member')->user();

        // Check eligibility
        if ($user->is_paid != 1) {
            return back()->with('error', 'You are not eligible for daily trade. Please activate your account first.');
        }

        // Check if already traded today
        $alreadyTraded = DailyTrade::where('user_id', $user->id)
            ->where('trade_date', now()->toDateString())
            ->exists();

        if ($alreadyTraded) {
            return back()->with('error', 'You have already completed your trade for today.');
        }

        $adminCharges = \App\Models\AdminCharge::first();
        $profit = (float) ($adminCharges->daily_roi_amount ?? 1.00);

        // CREATE TRADE IN PENDING STATE (45 seconds duration)
        $trade = DailyTrade::create([
            'user_id' => $user->id,
            'trade_date' => now()->toDateString(),
            'rate' => 100,
            'base_amount' => $profit,
            'profit_amount' => $profit,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Trade process started. Please wait 45 seconds for completion.');
    }

    public function completeTrade(Request $request)
    {
        $user = auth('member')->user();
        $trade = DailyTrade::where('user_id', $user->id)
            ->where('trade_date', now()->toDateString())
            ->where('status', 'pending')
            ->first();

        if (!$trade) {
            return response()->json(['success' => false, 'message' => 'No active trade found.']);
        }

        if (now()->diffInSeconds($trade->created_at) < 40) {
            return response()->json(['success' => false, 'message' => 'Trade is still executing. Please do not close or leave this page.']);
        }

        $this->finalizeTrade($trade);

        return response()->json([
            'success' => true,
            'message' => 'Congratulations! Your trade is complete and $' . number_format($trade->profit_amount, 2) . ' Daily ROI Income has been credited to your wallet.'
        ]);
    }

    private function finalizeTrade($trade)
    {
        if ($trade->status !== 'pending') return;

        \DB::transaction(function() use ($trade) {
            $trade->status = 'completed';
            $trade->save();

            $user = $trade->user;
            $profit = (float) $trade->profit_amount;

            if ($profit > 0) {
                \App\Models\UnifiedTransaction::create([
                    'user_id'          => $user->id,
                    'amount'           => $profit,
                    'transaction_type' => 'Credit',
                    'category'         => 'Daily Profit Income',
                    'status'           => 'Completed',
                    'description'      => 'Daily Task / Trade Income ($' . number_format($profit, 2) . ')',
                ]);

                if ($user->reward_points == null || $user->reward_points == 0) {
                    $user->reward_points = 1;
                } else {
                    $user->reward_points += 1;
                }
                $user->save();
            }
        });
    }
}
