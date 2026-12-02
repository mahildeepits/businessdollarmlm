@extends('layout.coreui')

@section('title', 'Activate Account')
@section('breadcrumb', 'Account Activation')

@section('css')
<style>
    .activate-card {
        background: #ffffff;
        border: 1px solid rgba(201, 168, 76, 0.25);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(10, 25, 43, 0.08);
        overflow: hidden;
    }
    .activate-header {
        background: linear-gradient(135deg, #0A192B 0%, #1B3A5C 60%, #28527a 100%);
        color: #fff;
        padding: 30px 25px;
        text-align: center;
        position: relative;
    }
    .activate-amount-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(105deg, #a97820, #dfbf62);
        color: #fff;
        font-weight: 800;
        font-size: 1.55rem;
        padding: 8px 24px;
        border-radius: 50px;
        box-shadow: 0 6px 18px rgba(169, 120, 32, 0.35);
        margin: 15px 0 8px;
    }
    .qr-container {
        background: #ffffff;
        border: 2px dashed rgba(201, 168, 76, 0.45);
        border-radius: 16px;
        padding: 16px;
        display: inline-block;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
    }
    .wallet-box {
        background: #fbf9f3;
        border: 1.5px solid rgba(201, 168, 76, 0.35);
        border-radius: 12px;
        padding: 14px 18px;
        word-break: break-all;
        font-family: monospace;
        font-size: 0.95rem;
        color: #1B3A5C;
        font-weight: 600;
    }
    .btn-track {
        background: linear-gradient(135deg, #C9A84C 0%, #a97820 100%);
        border: none;
        color: #fff;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 14px 30px;
        border-radius: 50px;
        letter-spacing: 0.5px;
        box-shadow: 0 6px 20px rgba(169, 120, 32, 0.35);
        transition: all 0.25s ease;
    }
    .btn-track:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(169, 120, 32, 0.45);
        color: #fff;
    }
    .btn-track:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
<div class="body flex-grow-1 px-3 px-md-4 py-4">
    <div class="container-fluid" style="max-width: 760px;">
        <div class="activate-card">
            <div class="activate-header">
                <span class="badge bg-warning text-dark text-uppercase px-3 py-1 mb-2 fw-bold">Step 2 • Activation</span>
                <h2 class="fw-bold mb-1">Activate Your Account</h2>
                <p class="text-white-50 mb-0" style="font-size: 0.95rem;">Send the exact activation amount to the company wallet address below</p>
                <div class="activate-amount-badge">
                    ${{ number_format($activationAmount, 2) }} USDT
                </div>
                <div class="small text-white-50">Network: <strong class="text-warning">BEP-20 (Binance Smart Chain)</strong></div>
            </div>

            <div class="p-4 p-md-5">
                {{-- Compulsory Warning Alert --}}
                @if(!empty($userConnectedAddress))
                    <div class="alert alert-warning border-0 d-flex gap-3 align-items-start p-3 mb-4" style="background: rgba(201, 168, 76, 0.12); border-left: 5px solid #C9A84C !important; border-radius: 10px;">
                        <i class="cil-warning text-warning" style="font-size: 1.6rem; flex-shrink: 0; margin-top: 2px;"></i>
                        <div style="font-size: 0.88rem; color: #4a3b1a;">
                            <strong class="d-block mb-1 text-dark" style="font-size: 0.95rem;">Compulsory Connected Wallet Requirement:</strong>
                            You <strong>MUST</strong> send this ${{ number_format($activationAmount, 2) }} deposit from your registered connected wallet:
                            <div class="font-monospace fw-bold mt-1 text-primary" style="word-break: break-all;">
                                {{ $userConnectedAddress }}
                            </div>
                            <small class="d-block mt-1 text-muted">Transfers sent from any other address cannot be verified by our automated tracking system.</small>
                        </div>
                    </div>
                @else
                    <div class="alert alert-danger border-0 d-flex flex-column flex-md-row gap-3 align-items-md-center justify-content-between p-3 mb-4" style="background: rgba(220, 53, 69, 0.08); border-left: 5px solid #dc3545 !important; border-radius: 10px;">
                        <div class="d-flex gap-3 align-items-start">
                            <i class="cil-warning text-danger" style="font-size: 1.6rem; flex-shrink: 0; margin-top: 2px;"></i>
                            <div style="font-size: 0.88rem; color: #58151c;">
                                <strong class="d-block mb-1 text-dark" style="font-size: 0.95rem;">No BEP-20 Wallet Connected Yet</strong>
                                Please add your personal BEP-20 wallet address before sending your ${{ number_format($activationAmount, 2) }} activation deposit so our system can verify your transfer.
                            </div>
                        </div>
                        <a href="{{ route('edit.wallet.address') }}" class="btn btn-danger fw-bold text-nowrap rounded-pill px-3 py-2">
                            <i class="cil-wallet me-1"></i> Add Wallet Address
                        </a>
                    </div>
                @endif

                {{-- QR Code & Wallet Address --}}
                <div class="text-center mb-4">
                    <label class="fw-bold text-muted small text-uppercase mb-2 d-block">Scan QR to Pay Company Wallet</label>
                    <div class="qr-container mb-3">
                        @if(!empty($companyQrImage))
                            <img src="{{ asset('images/' . $companyQrImage) }}" alt="Company QR Code" style="width: 200px; height: 200px; object-fit: contain;">
                        @elseif(!empty($qrCodeSvg))
                            {!! $qrCodeSvg !!}
                        @else
                            <div class="p-4 text-muted">No QR Available</div>
                        @endif
                    </div>

                    <div class="text-start mt-2">
                        <label class="fw-bold small text-muted text-uppercase mb-1">Company BEP-20 Deposit Address</label>
                        <div class="d-flex align-items-center gap-2">
                            <div class="wallet-box flex-grow-1" id="companyAddressText">{{ $companyAddress ?? 'Address Not Configured' }}</div>
                            <button type="button" class="btn btn-outline-warning text-dark px-3 py-2 fw-bold" onclick="copyAddress()" title="Copy Address" style="border-radius: 10px; height: 50px;">
                                <i class="cil-copy"></i> Copy
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Tracking Form --}}
                <div class="border-top pt-4">
                    <h5 class="fw-bold text-dark mb-2"><i class="cil-search text-warning me-1"></i> Track Your Deposit</h5>
                    <p class="text-muted small mb-3">
                        Once you have sent ${{ number_format($activationAmount, 2) }} USDT from your connected wallet, click the button below. Our blockchain engine will scan the BSC network, verify your transaction, and activate your account immediately.
                    </p>

                    <div class="mb-3">
                        <label class="form-label small text-muted">Transaction Hash / TxID (Optional - leave empty for auto-scan):</label>
                        <input type="text" id="transactionHashInput" class="form-control font-monospace" placeholder="0x... paste transaction hash if available">
                    </div>

                    {{-- Feedback Alert Box --}}
                    <div id="trackingFeedback" class="alert d-none mb-3 py-2 px-3" style="border-radius: 10px; font-size: 0.9rem;"></div>

                    <button type="button" id="btnTrackDeposit" class="btn btn-track w-100 py-3 d-flex align-items-center justify-content-center gap-2" onclick="trackMyDeposit()" {{ empty($userConnectedAddress) ? 'disabled' : '' }}>
                        <i class="cil-reload" id="trackBtnIcon"></i>
                        <span id="trackBtnText">{{ empty($userConnectedAddress) ? 'Add Wallet Address First to Track Deposit' : 'Track My Deposit' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    function copyAddress() {
        const text = document.getElementById('companyAddressText').innerText.trim();
        navigator.clipboard.writeText(text).then(() => {
            alert('Company wallet address copied to clipboard!');
        }).catch(() => {
            const temp = document.createElement('textarea');
            temp.value = text;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            alert('Company wallet address copied to clipboard!');
        });
    }

    function trackMyDeposit() {
        const btn = document.getElementById('btnTrackDeposit');
        const icon = document.getElementById('trackBtnIcon');
        const text = document.getElementById('trackBtnText');
        const feedback = document.getElementById('trackingFeedback');
        const txHash = document.getElementById('transactionHashInput').value.trim();

        // Loading state
        btn.disabled = true;
        icon.classList.add('fa-spin');
        text.innerText = 'Scanning BSC Blockchain...';
        feedback.className = 'alert alert-info d-block';
        feedback.innerHTML = '<div class="d-flex align-items-center gap-2"><span class="spinner-border spinner-border-sm"></span> Scanning USDT BEP-20 smart contract for transfer from your connected wallet...</div>';

        fetch("{{ route('member.activate.track') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                transaction_hash: txHash
            })
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            icon.classList.remove('fa-spin');
            text.innerText = 'Track My Deposit';

            if (data.status) {
                feedback.className = 'alert alert-success d-block';
                feedback.innerHTML = '<strong>🎉 Success!</strong> ' + (data.message || 'Deposit verified successfully! Redirecting...');
                setTimeout(() => {
                    window.location.href = data.redirect || "{{ route('member.dashboard') }}";
                }, 2000);
            } else {
                feedback.className = 'alert alert-danger d-block';
                feedback.innerHTML = '<strong>⚠️ Not Detected:</strong> ' + (data.message || 'Deposit not found yet. Please wait a minute and retry.');
            }
        })
        .catch(err => {
            btn.disabled = false;
            icon.classList.remove('fa-spin');
            text.innerText = 'Track My Deposit';
            feedback.className = 'alert alert-danger d-block';
            feedback.innerHTML = '<strong>Error:</strong> Failed to connect to server. Please try again.';
        });
    }
</script>
@endsection
