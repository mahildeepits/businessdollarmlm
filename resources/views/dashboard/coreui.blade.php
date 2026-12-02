@extends('layout.coreui')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('css')
<style>
  :root { --db-gold:#b58a2d; --db-gold-light:#dfc56f; --db-ink:#39342a; }
  body { background:#f7f6f2; }
  .header { background:rgba(255,255,255,.97)!important; border-color:rgba(181,138,45,.2)!important; }
  .header .breadcrumb-item a { color:#776b50; }
  .header .breadcrumb-item.active { color:#9b7728; }
  .sidebar { --cui-sidebar-nav-link-active-bg:linear-gradient(105deg,#a97820,#dfbf62); --cui-sidebar-nav-link-hover-bg:#fbf6e9; }
  .sidebar-header { min-height:68px; }
  .sidebar-brand-full,.sidebar-brand-narrow { object-fit:contain; }
  .sidebar-nav .nav-title { color:#a68a4d!important; }
  .sidebar-nav .nav-link .nav-icon,.sidebar-nav .nav-link i.nav-icon { color:#a98b45!important; }
  .sidebar-nav .nav-link.active,.sidebar-nav .nav-item .nav-link.active { background:linear-gradient(105deg,#a97820,#dfbf62)!important; box-shadow:0 5px 14px rgba(154,111,31,.2); }
  .sidebar-nav .nav-link.active .nav-icon,.sidebar-nav .nav-link.active i.nav-icon { color:#fff!important; }
  .sidebar-nav .nav-link:hover,.sidebar-nav .nav-item .nav-link:hover { color:#735718!important; }
  .db-dashboard { padding-top:0; }
  .db-hero-welcome-card { width:100%; aspect-ratio:2.64/1; min-height:210px; overflow:hidden; border:4px double #bd9336; border-radius:4px; background:#f4edda; box-shadow:0 9px 22px rgba(73,54,17,.14); }
  .db-hero-welcome-card picture,.db-hero-welcome-card img { display:block; width:100%; height:100%; }
  .db-hero-welcome-card img { object-fit:cover; }
  .db-overview-card { position:relative; display:block; min-height:175px; height:100%; overflow:hidden; padding:20px 20px 16px; border:2px solid #9d7423; border-radius:12px; color:#fff; background:linear-gradient(135deg,#b98d31 0%,#e1c56c 48%,#a77a27 100%); box-shadow:inset 0 0 0 2px rgba(255,255,255,.32),0 6px 16px rgba(73,54,17,.15); text-decoration:none; transition:transform .2s ease,box-shadow .2s ease; }
  .db-overview-card:hover { color:#fff; transform:translateY(-3px); box-shadow:inset 0 0 0 2px rgba(255,255,255,.42),0 10px 22px rgba(73,54,17,.22); }
  .db-overview-card::after { content:''; position:absolute; width:130px; height:130px; right:-26px; top:-38px; border:1px solid rgba(255,255,255,.22); border-radius:50%; box-shadow:0 0 0 12px rgba(255,255,255,.05),0 0 0 25px rgba(255,255,255,.035); pointer-events:none; }
  .db-overview-label { display:block; color:rgba(255,255,255,.95); font-size:1.02rem; font-weight:700; letter-spacing:0.3px; }
  .db-overview-value { display:block; margin-top:8px; color:#fff; font-size:clamp(1.75rem,2.4vw,2.3rem); line-height:1.15; font-weight:800; text-shadow:0 1px 2px rgba(75,50,5,.2); }
  .db-overview-icon { position:absolute; right:18px; top:18px; color:rgba(255,255,255,.88); font-size:1.35rem; }
  .db-overview-spark { display:block; width:100%; height:40px; margin-top:10px; opacity:.92; }
  .db-overview-spark path { fill:none; stroke:rgba(255,255,255,.96); stroke-width:2.2; stroke-linecap:round; stroke-linejoin:round; }

  /* ── Gold Feature Cards (Package Amount & ID Status) ── */
  .db-gold-card {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    min-height: 175px;
    height: 100%;
    overflow: hidden;
    padding: 24px 24px 22px;
    border: 2px solid #8f6718;
    border-radius: 14px;
    color: #fff;
    background: linear-gradient(125deg, #b58828 0%, #d3aa47 24%, #ecd483 52%, #d7af4c 78%, #b18426 100%);
    box-shadow:
      inset 0 0 0 2px rgba(178, 134, 42, 0.55),
      inset 0 0 0 3.5px rgba(255, 248, 214, 0.42),
      0 8px 20px rgba(73, 54, 17, 0.16);
    text-decoration: none;
    transition: transform .2s ease, box-shadow .2s ease;
  }
  .db-gold-card:hover {
    color: #fff;
    transform: translateY(-3px);
    box-shadow:
      inset 0 0 0 2px rgba(178, 134, 42, 0.55),
      inset 0 0 0 3.5px rgba(255, 250, 224, 0.55),
      0 12px 24px rgba(73, 54, 17, 0.22);
  }
  .db-gold-card::before {
    content: '';
    position: absolute;
    width: 220px;
    height: 220px;
    right: -42px;
    top: -36px;
    border-radius: 50%;
    border: 1.5px solid rgba(255, 249, 222, 0.22);
    background: radial-gradient(circle, rgba(255, 249, 222, 0.08) 0%, rgba(255, 249, 222, 0.02) 65%, transparent 72%);
    box-shadow: 0 0 0 26px rgba(255, 249, 222, 0.045), 0 0 0 27px rgba(255, 249, 222, 0.14);
    pointer-events: none;
  }
  .db-gold-card-body {
    position: relative;
    z-index: 2;
    padding-right: 76px;
  }
  .db-gold-card-label {
    display: block;
    color: rgba(255, 255, 255, 0.96);
    font-size: clamp(0.78rem, 0.95vw, 0.94rem);
    font-weight: 700;
    letter-spacing: 0.45px;
    text-transform: uppercase;
    line-height: 1.25;
    text-shadow: 0 1px 2px rgba(75, 50, 5, 0.28);
  }
  .db-gold-card-value {
    display: block;
    margin-top: 16px;
    color: #fff;
    font-size: clamp(2rem, 2.5vw, 2.65rem);
    line-height: 1.05;
    font-weight: 800;
    letter-spacing: -0.3px;
    text-shadow: 0 2px 5px rgba(75, 50, 5, 0.26);
  }
  .db-gold-card-value--date {
    font-size: clamp(1.35rem, 1.8vw, 1.95rem);
    line-height: 1.15;
    white-space: nowrap;
  }
  .db-gold-card-art {
    position: absolute;
    right: 20px;
    top: 18px;
    z-index: 2;
    pointer-events: none;
    filter: drop-shadow(0 4px 6px rgba(70, 46, 6, 0.22));
  }

  /* ── Header & Summary (Wallet Card - High Lighted) ── */
  .wallet-header-card {
      background: linear-gradient(135deg, #875d0b 0%, #b88621 18%, #fad97a 48%, #dca832 75%, #8f600d 100%) !important;
      border-radius: 20px !important;
      padding: 34px !important;
      color: #fff !important;
      position: relative;
      overflow: hidden;
      margin-bottom: 25px;
      box-shadow: 0 16px 45px rgba(135, 93, 11, 0.4), 0 4px 15px rgba(0, 0, 0, 0.1), inset 0 1px 3px rgba(255, 255, 255, 0.7) !important;
      border: 2px solid rgba(255, 246, 210, 0.85) !important;
  }
  .wallet-header-card::before {
      content: ''; position: absolute; top: -25%; right: -10%;
      width: 380px; height: 380px;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.4) 0%, rgba(255, 255, 255, 0.1) 45%, transparent 70%);
      pointer-events: none;
  }
  .wallet-header-card::after {
      content: ''; position: absolute; bottom: -35%; left: -10%;
      width: 320px; height: 320px;
      background: radial-gradient(circle, rgba(255, 240, 180, 0.3) 0%, transparent 65%);
      pointer-events: none;
  }
  .wallet-badge-pill {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(255, 255, 255, 0.28);
      border: 1px solid rgba(255, 255, 255, 0.55);
      border-radius: 30px;
      padding: 4px 14px;
      backdrop-filter: blur(6px);
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      color: #fff;
  }
  .wallet-label { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1.2px; font-weight: 750; color: #fff; }
  .wallet-balance {
      font-size: 2.85rem; font-weight: 850; margin: 8px 0 16px; letter-spacing: -0.5px; color: #fff;
      text-shadow: 0 2px 12px rgba(70, 48, 8, 0.35), 0 0 25px rgba(255, 255, 255, 0.3);
  }
  
  .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
  .stat-pill {
      background: rgba(255, 255, 255, 0.26);
      border: 1.5px solid rgba(255, 255, 255, 0.55);
      padding: 15px 18px; border-radius: 14px;
      backdrop-filter: blur(8px);
      color: #fff;
      box-shadow: 0 4px 16px rgba(70, 48, 8, 0.16), inset 0 1px 2px rgba(255, 255, 255, 0.5);
      transition: transform 0.2s, background 0.2s;
  }
  .stat-pill:hover {
      background: rgba(255, 255, 255, 0.35);
      transform: translateY(-2px);
  }
  .stat-pill small { 
      display: block; font-size: 0.8rem; opacity: 0.95; 
      text-transform: uppercase; margin-bottom: 3px; font-weight: 750; letter-spacing: 0.8px;
      text-shadow: 0 1px 2px rgba(70, 48, 8, 0.25);
  }
  .stat-pill span { 
      font-weight: 850; font-size: 1.35rem; color: #fff;
      text-shadow: 0 1px 4px rgba(70, 48, 8, 0.3);
  }

  /* ── Transaction List ── */
  .tx-section-title { font-size: 1.1rem; font-weight: 700; color: #30343a; margin: 10px 0 20px; display: flex; align-items: center; gap: 10px; }
  .text-main { color: #b88c31 !important; }
  
  .tx-card {
      background: #fff;
      border-radius: 14px;
      padding: 16px;
      margin-bottom: 12px;
      box-shadow: 0 4px 16px rgba(43, 35, 19, 0.05);
      border: 1px solid rgba(188, 146, 52, 0.17);
      transition: transform 0.2s, box-shadow 0.2s;
  }
  .tx-card:active { transform: scale(0.98); }
  
  .tx-icon {
      width: 45px; height: 45px;
      border-radius: 12px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem; flex-shrink: 0;
  }
  .tx-icon.income { background: rgba(34,197,94,0.12); color: #166534; }
  .tx-icon.deposit { background: #fbf5e7; color: #8b7033; border: 1px solid rgba(188, 146, 52, 0.2); }
  .tx-icon.withdraw { background: rgba(239,68,68,0.12); color: #991b1b; }
  .tx-icon.transfer { background: #fbf5e7; color: #927126; border: 1px solid rgba(188, 146, 52, 0.2); }
  
  .tx-info { flex-grow: 1; padding-left: 14px; min-width: 0; }
  .tx-category { font-weight: 700; font-size: 0.95rem; color: #30343a; margin-bottom: 2px; }
  .tx-date { font-size: 0.72rem; color: #858a8e; }
  
  .tx-amount-side { text-align: right; flex-shrink: 0; }
  .tx-amount { font-weight: 800; font-size: 1.05rem; margin-bottom: 2px; color: #30343a; }
  .tx-status { font-size: 0.65rem; font-weight: 700; padding: 3px 8px; border-radius: 6px; text-transform: uppercase; }
  .status-Completed { background: #eaf7ed; color: #166534; border: 1px solid rgba(34, 197, 94, 0.25); }
  .status-Pending { background: #fbf5e7; color: #8b7033; border: 1px solid rgba(188, 146, 52, 0.25); }
  .status-Failed { background: #fee2e2; color: #991b1b; border: 1px solid rgba(239, 68, 68, 0.25); }
  .status-Rejected { background: #fee2e2; color: #991b1b; border: 1px solid rgba(239, 68, 68, 0.25); }
  .tx-details {
      margin-top: 12px; padding-top: 12px;
      border-top: 1px dashed rgba(188, 146, 52, 0.2);
      font-size: 0.75rem; color: #75633b;
  }
  .tx-hash-box {
      background: #fdfbf7; padding: 8px; border-radius: 8px;
      margin-top: 6px; font-family: monospace;
      word-break: break-all; color: #8b7033;
      border: 1px solid rgba(188, 146, 52, 0.2);
  }

  /* ── Pagination Custom ── */
  #custom-pagination {
      display: flex; justify-content: center; align-items: center;
      gap: 8px; margin-top: 25px; padding-bottom: 20px;
  }
  .pg-btn {
      width: 36px; height: 36px;
      border-radius: 10px; border: 1px solid rgba(188, 146, 52, 0.25);
      background: #fff; color: #75633b;
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
  }
  .pg-btn:hover:not(:disabled) { background: linear-gradient(105deg, #a97820, #dfbf62); color: #fff; border-color: #b88c31; }
  .pg-btn:disabled { opacity: 0.4; cursor: not-allowed; }
  .pg-info { font-size: 0.8rem; font-weight: 600; color: #75633b; margin: 0 10px; }

  .db-traffic-card,.db-referral-card,.db-community-card { background:#fff; border:1px solid rgba(188,146,52,.17); border-radius:10px; box-shadow:0 4px 16px rgba(43,35,19,.06); }
  .db-traffic-card { padding:18px 20px 12px; }
  .db-section-heading { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; margin-bottom:12px; }
  .db-section-heading h2 { margin:0; color:#30343a; font-size:1.08rem; font-weight:650; }
  .db-section-heading p { margin:3px 0 0; color:#858a8e; font-size:.78rem; }
  .db-traffic-chart { position:relative; height:225px; }
  .db-referral-card,.db-community-card { height:100%; padding:18px; }
  .db-referral-label,.db-community-label { margin:0 0 10px; color:#8b7033; font-weight:700; font-size:.93rem; }
  .db-referral-row { display:flex; align-items:center; gap:10px; }
  .db-referral-url { min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:#5c5139; font-size:.82rem; }
  .db-copy-link { flex:none; border:1px solid #dfc982; border-radius:8px; background:#f7efd9; color:#8d6b1d; padding:8px 12px; font-weight:600; }
  .db-copy-link:hover { background:#eee1bd; }
  .db-community-stats { display:flex; gap:12px; }
  .db-community-stat { flex:1; padding:12px; border-radius:8px; background:#fcf9f0; }
  .db-community-stat span { display:block; color:#837c6e; font-size:.77rem; }
  .db-community-stat strong { display:block; margin-top:3px; color:#62502a; font-size:1.3rem; }
  .footer { background:#fff; border-top:1px solid rgba(188,146,52,.13); }
  @media(max-width:767px) {
    .db-dashboard .container-fluid { padding-left:12px!important; padding-right:12px!important; }
    .db-hero-welcome-card { min-height:0; aspect-ratio:963/1632; border-width:3px; }
    .db-overview-card { min-height:145px; padding:18px 20px 14px; border-radius:14px; margin-bottom: 4px; }
    .db-overview-label { max-width:85%; font-size:1.05rem; font-weight:700; }
    .db-overview-value { font-size:2.05rem; margin-top:8px; font-weight:800; }
    .db-overview-icon { font-size:1.45rem; top:18px; right:20px; }
    .db-overview-spark { height:36px; margin-top:10px; }
    .db-gold-card { min-height:148px; padding:22px 22px 20px; border-radius:14px; margin-bottom: 4px; }
    .db-gold-card-body { padding-right: 78px; }
    .db-gold-card-label { font-size:0.95rem; }
    .db-gold-card-value { font-size:2.3rem; margin-top:14px; }
    .db-gold-card-value--date { font-size:1.75rem; }
    .db-gold-card-art { top:16px; right:18px; }
    .wallet-header-card { padding: 26px 20px !important; border-radius: 18px !important; }
    .wallet-balance { font-size: 2.45rem; }
    .stat-pill { padding: 14px 16px; border-radius: 12px; }
    .stat-pill small { font-size: 0.74rem; }
    .stat-pill span { font-size: 1.25rem; }
    .tx-card { padding: 16px; }
    .db-traffic-card { padding:15px 12px 10px; }
    .db-traffic-chart { height:185px; }
  }
</style>
@endsection

@section('content')
@php
    $unsettledROI = $user->getUnsettledROI();
    $unsettledLevelROI = $user->getUnsettledLevelROI();
    $totalUnsettled = $unsettledROI + $unsettledLevelROI;
    $availableBalance = ($user->income_balance ?? 0);
    $totalWithdrawals = ($user->walletIncomesByKey('withdrawls') ?? 0);
    $userTransations = $userTransations ?? collect();
@endphp
<div class="body flex-grow-1 db-dashboard">
  <div class="container-fluid px-3 px-md-4 pb-4">
    @if(!$user->is_paid)
      @php
        $hasWalletAddress = !empty($user->bep20_wallet_address) || !empty($user->wallet_addresses['BEP-20']);
      @endphp
      <div class="row mb-3">
        <div class="col-12">
          <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #0A192B 0%, #1B3A5C 60%, #28527a 100%); border-radius: 16px; color: #fff; overflow: hidden; border-left: 6px solid #C9A84C !important;">
            <div class="card-body p-3 p-md-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
              <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                  <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="cil-warning me-1"></i> Account Status: Unpaid</span>
                  <span class="text-white-50 small">Activation Required</span>
                </div>
                <h4 class="fw-bold mb-1 text-white">Activate Your Account to Start Daily Trading</h4>
                <p class="mb-0 text-white-50" style="font-size: 0.9rem;">
                  Pay ${{ number_format(\App\Models\AdminCharge::first()->activation_amount ?? 50.00, 2) }} USDT from your connected wallet to start earning $1 daily ROI and unlock 10-level IB Income commissions.
                  @if(!$hasWalletAddress)
                    <span class="d-block mt-1 text-warning">You haven't connected a BEP-20 wallet address yet — add it before sending your activation deposit.</span>
                  @endif
                </p>
              </div>
              <div class="d-flex flex-wrap align-items-center gap-2">
                @if(!$hasWalletAddress)
                  <a href="{{ route('edit.wallet.address') }}" class="btn btn-outline-warning btn-lg px-3 fw-bold d-inline-flex align-items-center gap-2 text-nowrap" style="border-radius: 30px; color: #ECCB7B; border-color: rgba(236, 203, 123, 0.7);">
                    <i class="cil-wallet"></i> Add Wallet Address
                  </a>
                @endif
                <a href="{{ route('member.activate') }}" class="btn btn-warning btn-lg px-4 fw-bold shadow text-dark d-inline-flex align-items-center gap-2 text-nowrap" style="background: linear-gradient(105deg, #ECCB7B 0%, #C9A84C 100%); border: none; border-radius: 30px; box-shadow: 0 4px 15px rgba(201, 168, 76, 0.4) !important;">
                  <i class="cil-bolt"></i> Activate Now &rarr;
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif

    <div class="row mb-3">
      <div class="col-12">
        <div class="db-hero-welcome-card">
          <picture>
            <source media="(max-width: 767px)" srcset="{{ asset('images/dollar-business-dashboard-banner-mobile-slogan.png') }}">
            <img src="{{ asset('images/dollar-business-dashboard-banner.jpeg') }}" alt="Welcome to Dollar Business — Real Business, Real Growth, Real Result">
          </picture>
        </div>
      </div>
    </div>

    @php
      $resolvedPackageAmount = $packageAmount ?? ($user->is_paid ? ($user->getTotalDeposits() > 0 ? $user->getTotalDeposits() : ($user->agentCategory()?->unlock_balance ?? (\App\Models\AdminCharge::first()->activation_amount ?? 50))) : (float) $user->getTotalDeposits());
      $formattedPackageAmount = fmod((float) $resolvedPackageAmount, 1) == 0.0
          ? number_format((float) $resolvedPackageAmount, 0)
          : number_format((float) $resolvedPackageAmount, 2);
      $resolvedIdStatus = $idStatus ?? ($user->is_blocked ? 'BLOCKED' : ($user->is_paid ? 'ACTIVE' : 'INACTIVE'));
    @endphp
    <div class="row g-3 mb-3">
      <div class="col-12 col-xl-3">
        <a class="db-gold-card" href="{{ $user->is_paid ? route('member.wallet') : route('member.activate') }}">
          <div class="db-gold-card-body">
            <span class="db-gold-card-label">MY PACKAGE AMOUNT USDT</span>
            <strong class="db-gold-card-value">${{ $formattedPackageAmount }}</strong>
          </div>
          <svg class="db-gold-card-art" width="54" height="60" viewBox="0 0 54 60" fill="none" aria-hidden="true">
            <defs>
              <linearGradient id="dbBagTop" x1="17" y1="3" x2="37" y2="16" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#a8761c"/>
                <stop offset="50%" stop-color="#f5dc82"/>
                <stop offset="100%" stop-color="#8c5f12"/>
              </linearGradient>
              <radialGradient id="dbBagBody" cx="38%" cy="34%" r="68%">
                <stop offset="0%" stop-color="#fff1ad"/>
                <stop offset="38%" stop-color="#e5be54"/>
                <stop offset="78%" stop-color="#b48221"/>
                <stop offset="100%" stop-color="#7c5310"/>
              </radialGradient>
              <linearGradient id="dbBagTie" x1="17" y1="14" x2="37" y2="18" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#5e3e0b"/>
                <stop offset="50%" stop-color="#9a6b1d"/>
                <stop offset="100%" stop-color="#4d3208"/>
              </linearGradient>
            </defs>
            <path d="M18 6 C21 3, 24 6, 27 4 C30 6, 33 3, 36 6 L34 15 L20 15 Z" fill="url(#dbBagTop)" stroke="#7c5310" stroke-width="0.9" stroke-linejoin="round"/>
            <path d="M23 6 L24 14 M27 5 L27 14 M31 6 L30 14" stroke="#855a11" stroke-width="0.9" stroke-linecap="round" opacity="0.65"/>
            <path d="M19 17 C12 23, 6 34, 7.5 45 C9 53, 15 56, 27 56 C39 56, 45 53, 46.5 45 C48 34, 42 23, 35 17 Z" fill="url(#dbBagBody)" stroke="#7a520f" stroke-width="1"/>
            <ellipse cx="21" cy="30" rx="7" ry="11" fill="#fff7cc" opacity="0.22" transform="rotate(-14 21 30)"/>
            <rect x="17.5" y="13.5" width="19" height="4.2" rx="2.1" fill="url(#dbBagTie)" stroke="#472d06" stroke-width="0.7"/>
            <text x="27" y="45" text-anchor="middle" fill="#3a2709" font-family="Arial, Helvetica, sans-serif" font-size="25" font-weight="800">$</text>
          </svg>
        </a>
      </div>
      <div class="col-12 col-xl-3">
        <a class="db-gold-card" href="{{ $user->is_paid ? route('account.profile') : route('member.activate') }}">
          <div class="db-gold-card-body">
            <span class="db-gold-card-label">MY ID STATUS</span>
            <strong class="db-gold-card-value">{{ $resolvedIdStatus }}</strong>
          </div>
          <svg class="db-gold-card-art" width="68" height="48" viewBox="0 0 68 48" fill="none" aria-hidden="true">
            <defs>
              <linearGradient id="dbIdCardBg" x1="2" y1="4" x2="62" y2="44" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#c99a34"/>
                <stop offset="35%" stop-color="#f7e18c"/>
                <stop offset="70%" stop-color="#d5a63d"/>
                <stop offset="100%" stop-color="#9e711a"/>
              </linearGradient>
              <linearGradient id="dbIdPhotoBg" x1="8" y1="12" x2="26" y2="34" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#e5bc55"/>
                <stop offset="100%" stop-color="#b58322"/>
              </linearGradient>
              <linearGradient id="dbIdCheckGreen" x1="46" y1="27" x2="64" y2="45" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#48c958"/>
                <stop offset="100%" stop-color="#1b8a2e"/>
              </linearGradient>
              <linearGradient id="dbIdWarnAmber" x1="46" y1="27" x2="64" y2="45" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#f59e0b"/>
                <stop offset="100%" stop-color="#b45309"/>
              </linearGradient>
              <linearGradient id="dbIdDangerRed" x1="46" y1="27" x2="64" y2="45" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#ef4444"/>
                <stop offset="100%" stop-color="#b91c1c"/>
              </linearGradient>
            </defs>
            <rect x="2" y="4" width="60" height="39" rx="5" fill="url(#dbIdCardBg)" stroke="#7c5410" stroke-width="1.2"/>
            <rect x="3.5" y="5.5" width="57" height="36" rx="4" stroke="#fff7cf" stroke-width="0.9" opacity="0.65"/>
            <rect x="8.5" y="12.5" width="18" height="22" rx="2.5" fill="url(#dbIdPhotoBg)" stroke="#7a520f" stroke-width="1.1"/>
            <circle cx="17.5" cy="19.2" r="3.6" fill="#704a0c"/>
            <path d="M11.2 31.8 C11.4 26.8, 23.6 26.8, 23.8 31.8 Z" fill="#704a0c"/>
            <rect x="32" y="15.5" width="22" height="3.6" rx="1.8" fill="#8b6114"/>
            <rect x="32" y="22.5" width="14.5" height="3.6" rx="1.8" fill="#8b6114"/>
            @if($resolvedIdStatus === 'ACTIVE')
              <circle cx="55.5" cy="36" r="9.5" fill="url(#dbIdCheckGreen)" stroke="#fff7d6" stroke-width="1.4"/>
              <path d="M51.2 36.1 L54.2 39.1 L60.2 33.1" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            @elseif($resolvedIdStatus === 'BLOCKED')
              <circle cx="55.5" cy="36" r="9.5" fill="url(#dbIdDangerRed)" stroke="#fff7d6" stroke-width="1.4"/>
              <path d="M52 32.5 L59 39.5 M59 32.5 L52 39.5" stroke="#ffffff" stroke-width="2.3" stroke-linecap="round"/>
            @else
              <circle cx="55.5" cy="36" r="9.5" fill="url(#dbIdWarnAmber)" stroke="#fff7d6" stroke-width="1.4"/>
              <path d="M55.5 31.5 V36.5" stroke="#ffffff" stroke-width="2.3" stroke-linecap="round"/>
              <circle cx="55.5" cy="39.8" r="1.2" fill="#ffffff"/>
            @endif
          </svg>
        </a>
      </div>
      <div class="col-12 col-xl-3">
        <a class="db-gold-card" href="{{ route('my-downline') }}">
          <div class="db-gold-card-body">
            <span class="db-gold-card-label">TOTAL TEAM</span>
            <strong class="db-gold-card-value">{{ number_format($totalUsersCount ?? $user->total_users_count ?? $totalMembers ?? 0) }}</strong>
          </div>
          <svg class="db-gold-card-art" width="66" height="52" viewBox="0 0 66 52" fill="none" aria-hidden="true">
            <defs>
              <linearGradient id="dbTeamSide" x1="6" y1="10" x2="58" y2="46" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#f2d675"/>
                <stop offset="55%" stop-color="#c6952c"/>
                <stop offset="100%" stop-color="#875c11"/>
              </linearGradient>
              <linearGradient id="dbTeamCenter" x1="20" y1="6" x2="46" y2="48" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#fff0a8"/>
                <stop offset="42%" stop-color="#e4bb4f"/>
                <stop offset="85%" stop-color="#ad7c1d"/>
                <stop offset="100%" stop-color="#7c530f"/>
              </linearGradient>
            </defs>
            {{-- Left Member --}}
            <circle cx="16" cy="18" r="6" fill="url(#dbTeamSide)" stroke="#754f0d" stroke-width="1.1"/>
            <path d="M5.5 40 C5.5 31.5, 10.5 27, 16 27 C21.5 27, 26.5 31.5, 26.5 40 C26.5 41.5, 25.3 42.5, 23.8 42.5 L8.2 42.5 C6.7 42.5, 5.5 41.5, 5.5 40 Z" fill="url(#dbTeamSide)" stroke="#754f0d" stroke-width="1.1"/>
            {{-- Right Member --}}
            <circle cx="50" cy="18" r="6" fill="url(#dbTeamSide)" stroke="#754f0d" stroke-width="1.1"/>
            <path d="M39.5 40 C39.5 31.5, 44.5 27, 50 27 C55.5 27, 60.5 31.5, 60.5 40 C60.5 41.5, 59.3 42.5, 57.8 42.5 L42.2 42.5 C40.7 42.5, 39.5 41.5, 39.5 40 Z" fill="url(#dbTeamSide)" stroke="#754f0d" stroke-width="1.1"/>
            {{-- Center Leader --}}
            <circle cx="33" cy="15.5" r="7.5" fill="url(#dbTeamCenter)" stroke="#6d480a" stroke-width="1.2"/>
            <circle cx="30.8" cy="13.2" r="2.2" fill="#fff7cc" opacity="0.4"/>
            <path d="M19 44 C19 33, 25.2 27.5, 33 27.5 C40.8 27.5, 47 33, 47 44 C47 45.8, 45.5 47, 43.7 47 L22.3 47 C20.5 47, 19 45.8, 19 44 Z" fill="url(#dbTeamCenter)" stroke="#6d480a" stroke-width="1.2"/>
            <path d="M24 34 C26.5 30.5, 30 29.5, 33 29.5" stroke="#fff7cf" stroke-width="1.2" stroke-linecap="round" opacity="0.55"/>
          </svg>
        </a>
      </div>
      <div class="col-12 col-xl-3">
        <a class="db-gold-card" href="{{ route('account.profile') }}">
          <div class="db-gold-card-body">
            <span class="db-gold-card-label">ACTIVATION DATE</span>
            <strong class="db-gold-card-value db-gold-card-value--date">{{ $activationDate ?? $user->activation_date ?? 'Not Active' }}</strong>
          </div>
          <svg class="db-gold-card-art" width="58" height="54" viewBox="0 0 58 54" fill="none" aria-hidden="true">
            <defs>
              <linearGradient id="dbCalBody" x1="4" y1="9" x2="54" y2="50" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#f7e18c"/>
                <stop offset="48%" stop-color="#deb348"/>
                <stop offset="100%" stop-color="#a5761c"/>
              </linearGradient>
              <linearGradient id="dbCalHeader" x1="4" y1="9" x2="54" y2="21" gradientUnits="userSpaceOnUse">
                <stop offset="0%" stop-color="#9e6f18"/>
                <stop offset="50%" stop-color="#bf8b27"/>
                <stop offset="100%" stop-color="#7c530e"/>
              </linearGradient>
              <linearGradient id="dbCalPin" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#fff2b2"/>
                <stop offset="100%" stop-color="#a8761c"/>
              </linearGradient>
            </defs>
            {{-- Calendar Base --}}
            <rect x="4" y="10" width="50" height="40" rx="6" fill="url(#dbCalBody)" stroke="#754e0c" stroke-width="1.2"/>
            <rect x="5.5" y="11.5" width="47" height="37" rx="4.8" stroke="#fff7cf" stroke-width="0.9" opacity="0.55"/>
            {{-- Header Band --}}
            <path d="M4 16 C4 12.7, 6.7 10, 10 10 L48 10 C51.3 10, 54 12.7, 54 16 L54 22 L4 22 Z" fill="url(#dbCalHeader)" stroke="#754e0c" stroke-width="1.1"/>
            {{-- Binder Pins --}}
            <rect x="15" y="5" width="5.5" height="10" rx="2.75" fill="url(#dbCalPin)" stroke="#6c470a" stroke-width="1"/>
            <rect x="37.5" y="5" width="5.5" height="10" rx="2.75" fill="url(#dbCalPin)" stroke="#6c470a" stroke-width="1"/>
            {{-- Date Grid --}}
            <rect x="11" y="27" width="7" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            <rect x="21" y="27" width="7" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            <rect x="31" y="27" width="7" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            <rect x="41" y="27" width="6" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            <rect x="11" y="35.5" width="7" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            <rect x="21" y="35.5" width="7" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            <rect x="31" y="35.5" width="7" height="5.5" rx="1.4" fill="#8b6013" opacity="0.82"/>
            {{-- Active Check Highlight --}}
            <circle cx="45" cy="39.5" r="7.5" fill="#239e38" stroke="#fff6d1" stroke-width="1.3"/>
            <path d="M41.7 39.6 L44 41.9 L48.5 37.3" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>
    </div>

    {{-- ═══════════════ WALLET SUMMARY ═══════════════ --}}
    <div class="wallet-header-card">
        <div class="row align-items-center">
            <div class="col-12 col-md-6 mb-4 mb-md-0">
                <div class="wallet-badge-pill mb-2">
                    <i class="icon-wallet" style="font-size: 0.95rem;"></i>
                    <span class="wallet-label mb-0">Available Balance</span>
                </div>
                <h1 class="wallet-balance">${{ number_format($availableBalance, 2) }}</h1>
                @if($totalUnsettled > 0)
                    <div class="d-inline-flex align-items-center gap-1 px-3 py-1 rounded-pill mt-1 mb-2" style="background: rgba(0,0,0,0.22); border: 1px solid rgba(255,255,255,0.28); font-size: 0.82rem; color: #fff;">
                        <i class="icon-info me-1"></i> Unsettled ROI & IB Income: ${{ number_format($totalUnsettled, 2) }} (available after monthly settlement)
                    </div>
                @endif
            </div>
            <div class="col-12 col-md-6">
                <div class="stats-grid">
                    <div class="stat-pill" style="grid-column: span 2;">
                        <small>Total Income</small>
                        <span class="text-white">${{ number_format($totalIncome, 2) }}</span>
                    </div>
                    <div class="stat-pill">
                        <small>Total Withdrawals</small>
                        <span class="text-white">${{ number_format($totalWithdrawals, 2) }}</span>
                    </div>
                    <div class="stat-pill">
                        <small>Total Records</small>
                        <span class="text-white">{{ $userTransations->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ TRANSACTION LIST ═══════════════ --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="tx-section-title mb-0">
            <i class="icon-list text-main"></i> Transaction History
        </h5>
        <a href="{{ route('member.wallet') }}" class="btn btn-sm btn-outline-warning text-dark fw-bold" style="border-radius: 8px; border-color: rgba(188,146,52,0.4); font-size: 0.78rem;">
            View Full Wallet &rarr;
        </a>
    </div>

    <div id="transactions-container">
        @forelse($userTransations as $tx)
            @php
                $isDebit = $tx->transaction_type === 'Debit';
                $sign = $isDebit ? '-' : '+';
                $color = $isDebit ? 'text-danger' : 'text-success';
                $icon = 'icon-credit-card';
                $iconClass = 'income';
                
                $cat = strtolower($tx->category);
                if(str_contains($cat, 'deposit')) { $icon='icon-plus'; $iconClass='deposit'; }
                elseif(str_contains($cat, 'withdraw')) { $icon='icon-wallet'; $iconClass='withdraw'; }
                elseif(str_contains($cat, 'transfer')) { $icon='icon-shuffle'; $iconClass='transfer'; }
                elseif(str_contains($cat, 'income') || str_contains($cat, 'commission')) { $icon='icon-arrow-down-circle'; $iconClass='income'; }

                // Map Team Profit / Team Income to IB Income for display
                $displayCategory = ucwords(str_replace('_', ' ', $tx->category));
                $displayCategory = str_ireplace(['Team Profit', 'Team Income'], 'IB Income', $displayCategory);
                
                $displayDescription = $tx->description;
                $displayDescription = str_ireplace(['Team Profit', 'Team Income'], 'IB Income', $displayDescription);
            @endphp
            
            <div class="tx-card" data-tx-id="{{ $tx->id }}">
                <div class="d-flex align-items-center">
                    <div class="tx-icon {{ $iconClass }}">
                        <i class="{{ $icon }}"></i>
                    </div>
                    <div class="tx-info">
                        <div class="tx-category">{{ $displayCategory }}</div>
                        <div class="tx-date text-uppercase">{{ $tx->created_at->format('d M Y • h:i A') }}</div>
                    </div>
                    <div class="tx-amount-side">
                        <div class="tx-amount {{ $color }}">{{ $sign }} ${{ number_format($tx->amount, 2) }}</div>
                        <span class="tx-status status-{{ $tx->status }}">{{ $tx->status }}</span>
                    </div>
                </div>
                
                <div class="tx-details">
                    <div class="mb-1"><i class="icon-info me-1"></i> {{ $displayDescription }}</div>
                    @if($tx->tx_hash)
                        <div class="small fw-bold mt-2 mb-1">TX HASH</div>
                        <div class="tx-hash-box">
                            {{ $tx->tx_hash }}
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded-3 border mb-3" style="border-color: rgba(188,146,52,0.17) !important;">
                <img src="{{ asset('images/no-data.png') }}" style="width: 100px; opacity: 0.5;">
                <p class="text-muted mt-3 mb-0 small">No transactions found yet.</p>
            </div>
        @endforelse
    </div>

    {{-- ═══════════════ PAGINATION ═══════════════ --}}
    @if($userTransations->count() > 10)
    <div id="custom-pagination">
        <button class="pg-btn" id="prevPage" type="button"><i class="icon-arrow-left"></i></button>
        <span class="pg-info" id="pageInfo">Page 1 of 1</span>
        <button class="pg-btn" id="nextPage" type="button"><i class="icon-arrow-right"></i></button>
    </div>
    @endif

    <section class="db-traffic-card mb-3" aria-labelledby="dbTrafficTitle">
      <div class="db-section-heading">
        <div>
          <h2 id="dbTrafficTitle">Wallet Activity</h2>
          <p>Transactions over the last six months</p>
        </div>
        <span class="badge rounded-pill" style="background:#fbf5e7;color:#927126;font-weight:600;">6 months</span>
      </div>
      <div class="db-traffic-chart"><canvas id="memberTrafficChart" aria-label="Monthly wallet transactions for the last six months"></canvas></div>
    </section>

    <div class="row g-3">
      <div class="col-lg-7">
        <section class="db-referral-card" aria-labelledby="dbReferralTitle">
          <h2 class="db-referral-label" id="dbReferralTitle">Your Invite Link</h2>
          <div class="db-referral-row">
            <span class="db-referral-url" id="referralUrl">{{ route('register') }}?sponsor={{ $user->member_id }}</span>
            <button class="db-copy-link" type="button" onclick="copyReferralLink()">Copy link</button>
          </div>
        </section>
      </div>
      <div class="col-lg-5">
        <section class="db-community-card" aria-labelledby="dbCommunityTitle">
          <h2 class="db-community-label" id="dbCommunityTitle">Community</h2>
          <div class="db-community-stats">
            <div class="db-community-stat"><span>Active Members</span><strong>{{ number_format($activeMembers) }}</strong></div>
            <div class="db-community-stat"><span>Inactive Members</span><strong>{{ number_format($inactiveMembers) }}</strong></div>
          </div>
        </section>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  const trafficCanvas = document.getElementById('memberTrafficChart');
  if (trafficCanvas && window.Chart) {
    new Chart(trafficCanvas, {
      type: 'line',
      data: {
        labels: @json($trafficLabels),
        datasets: [{
          data: @json($trafficCounts),
          borderColor: '#b68b2e',
          backgroundColor: 'rgba(209,177,96,.18)',
          pointBackgroundColor: '#fff',
          pointBorderColor: '#a67d28',
          pointBorderWidth: 2,
          pointRadius: 3,
          borderWidth: 2.5,
          fill: true,
          tension: .38
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { displayColors: false } },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#777064', maxRotation: 0 } },
          y: { beginAtZero: true, ticks: { precision: 0, color: '#8b8578' }, grid: { color: 'rgba(102,91,64,.09)' } }
        }
      }
    });
  }

  function copyReferralLink() {
    const referralText = document.getElementById('referralUrl').textContent.trim();
    const fallbackCopy = function () {
      const helper = document.createElement('textarea');
      helper.value = referralText;
      helper.style.position = 'fixed';
      helper.style.opacity = '0';
      document.body.appendChild(helper);
      helper.select();
      document.execCommand('copy');
      helper.remove();
      if (typeof toasterMessage === 'function') toasterMessage('success', 'Referral link copied!');
    };

    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(referralText).then(function () {
        if (typeof toasterMessage === 'function') toasterMessage('success', 'Referral link copied!');
      }).catch(fallbackCopy);
    } else {
      fallbackCopy();
    }
  }

  // Transaction Cards Pagination
  document.addEventListener('DOMContentLoaded', function () {
    let itemsPerPage = 10;
    let txCards = Array.from(document.querySelectorAll('.tx-card'));
    let currentPage = 1;
    let totalPages = Math.ceil(txCards.length / itemsPerPage);

    function showPage(page) {
        currentPage = page;
        let start = (page - 1) * itemsPerPage;
        let end = start + itemsPerPage;

        txCards.forEach((card, index) => {
            if (index >= start && index < end) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        const pageInfo = document.getElementById('pageInfo');
        if (pageInfo) pageInfo.textContent = `Page ${currentPage} of ${totalPages || 1}`;
        
        const prev = document.getElementById('prevPage');
        const next = document.getElementById('nextPage');
        if (prev) prev.disabled = (currentPage === 1);
        if (next) next.disabled = (currentPage === totalPages || totalPages === 0);
    }

    if (txCards.length > 0) {
        showPage(1);
    }

    document.getElementById('prevPage')?.addEventListener('click', () => {
        if (currentPage > 1) showPage(currentPage - 1);
    });

    document.getElementById('nextPage')?.addEventListener('click', () => {
        if (currentPage < totalPages) showPage(currentPage + 1);
    });
  });
</script>
@endsection
