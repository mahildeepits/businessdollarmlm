@extends('layout.coreui')

@section('title', 'Daily Trade & Task')
@section('breadcrumb', 'Daily Trade')

@section('css')
<style>
    .trade-card {
        background: linear-gradient(135deg, #07122e 0%, #0c2260 55%, #034bb3 100%);
        border-radius: 20px !important;
        padding: 40px 30px !important;
        position: relative;
        overflow: hidden;
        color: #fff;
        box-shadow: 0 12px 40px rgba(3,75,179,0.3) !important;
    }
    .trade-card::before {
        content: '';
        position: absolute; top: -20%; right: -10%;
        width: 350px; height: 350px;
        background: radial-gradient(circle, rgba(201, 168, 76, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }
    .trade-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 22px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        backdrop-filter: blur(10px);
        margin-bottom: 20px;
        letter-spacing: 0.5px;
    }
    .status-pending { background: rgba(245, 158, 11, 0.25); border: 1px solid rgba(245, 158, 11, 0.5); color: #f59e0b; }
    .status-completed { background: rgba(34, 197, 94, 0.25); border: 1px solid rgba(34, 197, 94, 0.5); color: #22c55e; }
    .status-ready { background: rgba(201, 168, 76, 0.25); border: 1px solid rgba(201, 168, 76, 0.5); color: #ECCB7B; }
    .status-locked { background: rgba(239, 68, 68, 0.25); border: 1px solid rgba(239, 68, 68, 0.5); color: #ef4444; }

    .daily-earn-highlight {
        background: linear-gradient(135deg, rgba(201, 168, 76, 0.22) 0%, rgba(201, 168, 76, 0.08) 100%);
        border: 2px solid rgba(201, 168, 76, 0.55);
        border-radius: 18px;
        padding: 24px;
        margin: 20px 0 25px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    .daily-earn-label {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #ECCB7B;
        font-weight: 750;
        margin-bottom: 4px;
    }
    .daily-earn-value {
        font-size: 3rem;
        font-weight: 900;
        color: #ffffff;
        text-shadow: 0 0 25px rgba(201, 168, 76, 0.5);
    }

    .btn-trade {
        background: linear-gradient(90deg, #ECCB7B 0%, #C9A84C 50%, #9f7926 100%);
        border: none;
        padding: 16px 45px;
        border-radius: 50px;
        color: #0A192B;
        font-weight: 800;
        font-size: 1.15rem;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        box-shadow: 0 8px 30px rgba(201, 168, 76, 0.45);
        transition: all 0.3s ease;
    }
    .btn-trade:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(201, 168, 76, 0.65);
        color: #0A192B;
    }
    .btn-trade:disabled {
        background: #475569;
        box-shadow: none;
        opacity: 0.65;
        cursor: not-allowed;
        color: #cbd5e1;
    }

    /* Loader Overlay */
    #tradeLoaderOverlay {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        background: rgba(5, 15, 50, 0.95);
        z-index: 99999;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        color: white;
        text-align: center;
    }
    .loader-content {
        max-width: 480px;
        width: 100%;
        padding: 24px;
    }
    .loader-timer {
        font-size: 4rem;
        font-weight: 900;
        margin: 15px 0;
        background: linear-gradient(90deg, #ECCB7B, #fff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 35px rgba(201, 168, 76, 0.5);
    }
    .warning-box {
        background: rgba(220, 38, 38, 0.2);
        border: 2px solid #ef4444;
        border-radius: 12px;
        padding: 16px;
        color: #fca5a5;
        font-size: 0.95rem;
        font-weight: 700;
        margin-top: 20px;
        animation: pulseWarning 1.5s infinite;
    }
    @keyframes pulseWarning {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    .trade-progress {
        height: 8px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        overflow: hidden;
        margin: 20px 0;
    }
    .trade-progress-inner {
        height: 100%;
        background: linear-gradient(90deg, #C9A84C, #ECCB7B);
        width: 0%;
        transition: width 1s linear;
    }
</style>
@endsection

@section('content')
<div class="body flex-grow-1 px-3 px-md-4 py-4">
    <div class="container-fluid" style="max-width: 820px;">
        <div class="trade-card text-center">
            @if(!$isEligible)
                <div class="trade-status-badge status-locked">
                    <i class="cil-lock-locked"></i> INACTIVE ACCOUNT
                </div>
                <h2 class="fw-bold mb-2">Trade Feature Locked</h2>
                <p class="text-white-50 mb-4">You must activate your account with your $50 deposit to unlock daily trading and earn daily ROI income.</p>
                <a href="{{ route('member.activate') }}" class="btn btn-trade">
                    <i class="cil-bolt me-1"></i> Activate Now
                </a>
            @elseif($todayTrade && $todayTrade->status == 'completed')
                <div class="trade-status-badge status-completed">
                    <i class="cil-check-circle"></i> TODAY'S TRADE COMPLETED
                </div>
                <h2 class="fw-bold mb-2">Daily Profit Credited!</h2>
                <p class="text-white-50 mb-3">You have completed your daily trade. ${{ number_format($dailyEarning, 2) }} has been credited to your wallet balance.</p>

                <div class="daily-earn-highlight">
                    <div class="daily-earn-label">Daily Earning Highlight</div>
                    <div class="daily-earn-value">${{ number_format($dailyEarning, 2) }} <span style="font-size: 1.2rem; font-weight: 600; opacity: 0.85;">USDT / Day</span></div>
                </div>

                <div class="mt-4">
                    <div class="text-white-50 small mb-2 text-uppercase fw-bold letter-spacing-1">Next Trade Available In:</div>
                    <button class="btn btn-trade" disabled style="font-size: 1.25rem;">
                        <span id="nextTradeCountdown"><i class="cil-clock me-1"></i> Calculating...</span>
                    </button>
                </div>
            @elseif($todayTrade && $todayTrade->status == 'pending')
                <div class="trade-status-badge status-pending">
                    <i class="cil-sync"></i> TRADE IN PROGRESS
                </div>
                <h2 class="fw-bold mb-2">Executing Trade...</h2>
                <p class="text-white-50 mb-3">Order matching is in progress. Please do not close or leave this page.</p>

                <div class="daily-earn-highlight">
                    <div class="daily-earn-label">Daily Earning Highlight</div>
                    <div class="daily-earn-value">${{ number_format($dailyEarning, 2) }} <span style="font-size: 1.2rem; font-weight: 600; opacity: 0.85;">USDT / Day</span></div>
                </div>

                <div class="trade-progress">
                    <div class="trade-progress-inner" id="innerProgressBar" style="width: 0%;"></div>
                </div>

                <button class="btn btn-trade" disabled>
                    <span id="processingTimer">Processing...</span>
                </button>
            @else
                <div class="trade-status-badge status-ready">
                    <i class="cil-check"></i> READY FOR TRADE
                </div>
                <h2 class="fw-bold mb-2">Execute Daily Task / Trade</h2>
                <p class="text-white-50 mb-3">Click the button below to initiate today's 45-second trade and receive your daily income.</p>

                {{-- Highlighted Daily Earning Box --}}
                <div class="daily-earn-highlight">
                    <div class="daily-earn-label">Daily Earning Highlight</div>
                    <div class="daily-earn-value">${{ number_format($dailyEarning, 2) }} <span style="font-size: 1.2rem; font-weight: 600; opacity: 0.85;">USDT / Day</span></div>
                    <div class="text-white-50 small mt-1">Credited directly to your wallet upon task completion</div>
                </div>

                <form action="{{ route('member.trade.start') }}" method="POST" id="startTradeForm">
                    @csrf
                    <button type="submit" class="btn btn-trade">
                        <i class="cil-chart-line me-1"></i> START TRADE NOW
                    </button>
                </form>
            @endif
        </div>

        {{-- Guidelines Card --}}
        <div class="card mt-4 border-0 shadow-sm" style="border-radius: 16px;">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-3"><i class="cil-info text-warning me-2"></i> Daily Trade Rules</h5>
                <ul class="list-unstyled mb-0" style="font-size: 0.92rem; color: #475569;">
                    <li class="mb-2 d-flex gap-2">
                        <i class="cil-check text-success mt-1"></i>
                        <span>You can execute your trade task <strong>once per 24-hour cycle</strong>.</span>
                    </li>
                    <li class="mb-2 d-flex gap-2">
                        <i class="cil-check text-success mt-1"></i>
                        <span>Each trade execution takes <strong>40–50 seconds</strong> to complete on the market.</span>
                    </li>
                    <li class="mb-2 d-flex gap-2">
                        <i class="cil-check text-danger mt-1"></i>
                        <span><strong>Warning:</strong> Do not refresh, navigate back, or close the page while the 45-second trade is running.</span>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="cil-check text-success mt-1"></i>
                        <span>Upon successful completion, <strong>${{ number_format($dailyEarning, 2) }} Daily ROI Income</strong> is credited instantly to your wallet.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Fullscreen Loader Overlay during 40-50s --}}
<div id="tradeLoaderOverlay">
    <div class="loader-content">
        <div class="spinner-border text-warning mb-3" style="width: 4rem; height: 4rem; border-width: 4px;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <div class="loader-timer" id="overlayCountdown">45</div>
        <h3 class="fw-bold mb-1">Trading Algorithm Executing...</h3>
        <p class="text-white-50 mb-3" style="font-size: 0.95rem;">Analyzing liquidity and executing market orders.</p>

        <div class="trade-progress" style="height: 10px;">
            <div class="trade-progress-inner" id="overlayProgressBar" style="width: 0%;"></div>
        </div>

        {{-- Mandatory Warning Box --}}
        <div class="warning-box">
            <i class="cil-warning me-1"></i> WARNING: Please DO NOT go back, refresh, or close this page until the trade is complete!
        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Midnight Countdown Timer
        const nextTradeTimer = document.getElementById('nextTradeCountdown');
        if (nextTradeTimer) {
            function updateMidnightTimer() {
                const now = new Date();
                const midnight = new Date();
                midnight.setHours(24, 0, 0, 0);

                let diff = midnight.getTime() - now.getTime();
                if (diff <= 0) {
                    nextTradeTimer.innerHTML = 'Available Now';
                    location.reload();
                    return;
                }

                let h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                let s = Math.floor((diff % (1000 * 60)) / 1000);

                h = (h < 10) ? "0" + h : h;
                m = (m < 10) ? "0" + m : m;
                s = (s < 10) ? "0" + s : s;

                nextTradeTimer.innerHTML = h + `h : ` + m + `m : ` + s + `s`;
            }
            updateMidnightTimer();
            setInterval(updateMidnightTimer, 1000);
        }

        // 2. 45-Second Trade Simulation
        @if(isset($remainingSeconds) && $remainingSeconds > 0)
            let timeLeft = {{ $remainingSeconds }};
            const totalDuration = 45;
            const overlay = document.getElementById('tradeLoaderOverlay');
            const overlayTimer = document.getElementById('overlayCountdown');
            const overlayProgress = document.getElementById('overlayProgressBar');
            const processingBtnTimer = document.getElementById('processingTimer');
            const innerProgressBar = document.getElementById('innerProgressBar');

            overlay.style.display = 'flex';

            // Prevent user from navigating away during trade
            window.onbeforeunload = function() {
                return "Trade is executing! Leaving will interrupt your trade completion.";
            };

            function runTimer() {
                if (timeLeft <= 0) {
                    overlayTimer.innerHTML = 'Finalizing...';
                    completeTrade();
                    return;
                }

                overlayTimer.innerHTML = timeLeft;
                if (processingBtnTimer) processingBtnTimer.innerHTML = `Wait ${timeLeft}s`;

                let percent = ((totalDuration - timeLeft) / totalDuration) * 100;
                if (overlayProgress) overlayProgress.style.width = percent + '%';
                if (innerProgressBar) innerProgressBar.style.width = percent + '%';

                timeLeft--;
                setTimeout(runTimer, 1000);
            }

            function completeTrade() {
                window.onbeforeunload = null; // Remove warning

                fetch('{{ route("member.trade.complete") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    }
                })
                .then(res => res.json())
                .then(data => {
                    overlay.style.display = 'none';
                    if (data.success) {
                        alert(data.message || 'Trade completed successfully! $1.00 credited.');
                        location.reload();
                    } else {
                        alert(data.message || 'Trade finalizing error. Please refresh.');
                        location.reload();
                    }
                })
                .catch(err => {
                    window.onbeforeunload = null;
                    overlay.style.display = 'none';
                    location.reload();
                });
            }

            runTimer();
        @endif
    });
</script>
@endsection
