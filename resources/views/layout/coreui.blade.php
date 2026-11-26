<!DOCTYPE html>
<html lang="en" data-coreui-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', env('APP_NAME', 'SkyWorld'))</title>
    <link rel="stylesheet" href="{{ asset('coreui/vendors/simplebar/css/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/css/vendors/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/css/examples.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/vendors/@coreui/icons/css/free.min.css') }}">
    <link rel="stylesheet" href="{{ asset('coreui/vendors/@coreui/chartjs/css/coreui-chartjs.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar_assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="icon" href="{{ asset('icons/icon-192x192.png') }}" type="image/png">
    <script src="{{ asset('coreui/js/config.js') }}"></script>
    <script src="{{ asset('coreui/js/color-modes.js') }}"></script>
    <style>
      :root {
        --brand-navy: #1B3A5C;
        --brand-navy-dark: #0E2234;
        --brand-gold: #C9A84C;
        --brand-gold-light: #fdf9ee;
      }

      /* ─── Sidebar Brand & Header ─── */
      .sidebar-brand-full { width: 48px; height: 48px; object-fit: contain; }
      .sidebar-brand-narrow { width: 34px; height: 34px; object-fit: contain; }
      .sidebar-header {
        border-bottom: 1px solid rgba(201, 168, 76, 0.22) !important;
        background: #ffffff !important;
      }

      /* ─── CoreUI Sidebar Variables & Container ─── */
      .sidebar {
        --cui-sidebar-bg: #ffffff;
        --cui-sidebar-color: #1B3A5C;
        --cui-sidebar-nav-link-color: #1B3A5C;
        --cui-sidebar-nav-link-hover-color: #1B3A5C;
        --cui-sidebar-nav-link-hover-bg: rgba(201, 168, 76, 0.12);
        --cui-sidebar-nav-link-active-color: #ffffff;
        --cui-sidebar-nav-link-active-bg: linear-gradient(135deg, #1B3A5C 0%, #28527a 100%);
        --cui-sidebar-nav-title-color: #C9A84C;
        --cui-sidebar-border-color: rgba(27, 58, 92, 0.1);
        border-right: 1px solid rgba(27, 58, 92, 0.1) !important;
        box-shadow: 4px 0 24px rgba(27, 58, 92, 0.06) !important;
      }

      /* ─── Nav Titles (MAIN MENU, ACCOUNT, WALLET, UPDATES) ─── */
      .sidebar-nav .nav-title {
        color: #C9A84C !important;
        font-size: 0.72rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em !important;
        text-transform: uppercase !important;
        padding: 1.1rem 1rem 0.45rem !important;
      }

      /* ─── Nav Links & Icons ─── */
      .sidebar-nav .nav-link,
      .sidebar-nav .nav-item .nav-link {
        color: #1B3A5C !important;
        font-size: 0.92rem !important;
        font-weight: 600 !important;
        border-radius: 9px !important;
        margin: 2px 8px !important;
        padding: 9px 12px !important;
        transition: all 0.22s ease !important;
        display: flex !important;
        align-items: center !important;
      }

      .sidebar-nav .nav-link .nav-icon,
      .sidebar-nav .nav-link i.nav-icon,
      .sidebar-nav .nav-link svg.nav-icon {
        color: #C9A84C !important;
        fill: #C9A84C !important;
        font-size: 1.15rem !important;
        margin-right: 12px !important;
        transition: all 0.22s ease !important;
      }

      /* Hover state */
      .sidebar-nav .nav-link:hover,
      .sidebar-nav .nav-item .nav-link:hover {
        color: #1B3A5C !important;
        background: rgba(201, 168, 76, 0.12) !important;
        transform: translateX(3px);
      }
      .sidebar-nav .nav-link:hover .nav-icon,
      .sidebar-nav .nav-link:hover i.nav-icon,
      .sidebar-nav .nav-link:hover svg.nav-icon {
        color: #B59338 !important;
        fill: #B59338 !important;
        transform: scale(1.08);
      }

      /* Active item (e.g. Dashboard) */
      .sidebar-nav .nav-link.active,
      .sidebar-nav .nav-item .nav-link.active {
        background: linear-gradient(135deg, #1B3A5C 0%, #28527a 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 14px rgba(27, 58, 92, 0.25) !important;
      }
      .sidebar-nav .nav-link.active .nav-icon,
      .sidebar-nav .nav-link.active i.nav-icon,
      .sidebar-nav .nav-link.active svg.nav-icon {
        color: #C9A84C !important;
        fill: #C9A84C !important;
      }

      /* Dropdown / Group arrow */
      .sidebar-nav .nav-group-toggle::after {
        color: #C9A84C !important;
      }

      /* Submenu items */
      .sidebar-nav .nav-group-items .nav-link {
        color: #334155 !important;
        font-size: 0.85rem !important;
        font-weight: 500 !important;
        padding-left: 28px !important;
      }
      .sidebar-nav .nav-group-items .nav-link:hover {
        color: #1B3A5C !important;
        background: rgba(201, 168, 76, 0.1) !important;
      }
      .sidebar-nav .nav-group-items .nav-link.active {
        color: #ffffff !important;
        background: linear-gradient(135deg, #1B3A5C 0%, #28527a 100%) !important;
      }
      .sidebar-nav .nav-icon-bullet {
        background-color: #C9A84C !important;
      }

      /* Logout link */
      .sidebar-nav .nav-link[href*="logout"]:hover {
        color: #dc2626 !important;
        background: rgba(220, 38, 38, 0.08) !important;
      }
      .sidebar-nav .nav-link[href*="logout"]:hover .nav-icon {
        color: #dc2626 !important;
        fill: #dc2626 !important;
      }

      /* Close button on mobile */
      .btn-close:focus {
        box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.25) !important;
      }

      /* Top Header elements */
      .header-toggler {
        color: #1B3A5C !important;
      }
      .account-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid #C9A84C; }
      .header .nav-link { color: var(--cui-body-color); }
      .breadcrumb-item a { color: #1B3A5C; text-decoration: none; }
      .breadcrumb-item a:hover { color: #C9A84C; }
      .breadcrumb-item.active { color: #C9A84C !important; font-weight: 600; }

      /* ── Full Width Hero Welcome Section ── */
      .db-hero-welcome-card {
        width: 100%;
        background: linear-gradient(135deg, #0A192B 0%, #132E4A 50%, #0A192B 100%);
        border: 1px solid rgba(201, 168, 76, 0.35);
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(10, 25, 43, 0.25);
        transition: all 0.3s ease;
      }
      .db-hero-welcome-card::before {
        content: '';
        position: absolute;
        top: -40%;
        right: -10%;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(201, 168, 76, 0.16) 0%, transparent 70%);
        pointer-events: none;
      }
      .db-hero-welcome-card::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: -5%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(27, 58, 92, 0.35) 0%, transparent 70%);
        pointer-events: none;
      }
      .db-hero-content {
        position: relative;
        z-index: 2;
      }
      .db-hero-logo-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
      }
      .db-hero-logo {
        width: 100%;
        height: 40vh;
        object-fit: contain;
        border-radius: 50%;
        padding: 4px;
        /* background: rgba(201, 168, 76, 0.15);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3), 0 0 20px rgba(201, 168, 76, 0.25); */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      .db-hero-logo:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4), 0 0 28px rgba(201, 168, 76, 0.45);
      }
      .db-hero-divider {
        width: 100%;
        max-width: 380px;
        height: 2px;
        margin: 14px auto;
        background: linear-gradient(90deg, transparent 0%, #C9A84C 25%, #E5CE82 50%, #C9A84C 75%, transparent 100%);
        position: relative;
        border-radius: 2px;
      }
      .db-hero-divider::after {
        content: '★';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: #C9A84C;
        font-size: 0.75rem;
        background: #0E2338;
        padding: 0 8px;
        line-height: 1;
      }
      .db-hero-title {
        color: #ffffff;
        font-size: 1.85rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
      }
      .db-hero-title-highlight {
        background: linear-gradient(135deg, #ECCB7B 0%, #C9A84C 50%, #E8D394 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800;
        letter-spacing: 0.04em;
      }
      .db-hero-subtitle {
        color: rgba(255, 255, 255, 0.75);
        font-size: 0.88rem;
        font-weight: 400;
        letter-spacing: 0.03em;
      }
      @media (max-width: 768px) {
        .db-hero-title {
          font-size: 1.35rem;
        }
        .db-hero-logo {
          width: 100%;
          height: 50vh;
        }
        .db-hero-divider {
          max-width: 260px;
        }
      }
    </style>
    @yield('css')
</head>
<body>
    @include('components.coreui.sidebar')
    <div class="wrapper d-flex flex-column min-vh-100">
        @include('components.coreui.navbar')
        @yield('content')
        <footer class="footer px-4">
            <div><a href="{{ route('member.dashboard') }}">{{ env('APP_NAME', 'SkyWorld') }}</a> &copy; {{ now()->year }}</div>
            <div class="ms-auto">Member Dashboard</div>
        </footer>
    </div>

    <script src="{{ asset('coreui/vendors/@coreui/coreui/js/coreui.bundle.min.js') }}"></script>
    <script src="{{ asset('coreui/vendors/simplebar/js/simplebar.min.js') }}"></script>
    <script>
      const header = document.querySelector('header.header');
      document.addEventListener('scroll', () => header?.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0));
    </script>
    <script src="{{ asset('coreui/vendors/chart.js/js/chart.umd.js') }}"></script>
    <script src="{{ asset('coreui/vendors/@coreui/chartjs/js/coreui-chartjs.js') }}"></script>
    <script src="{{ asset('coreui/vendors/@coreui/utils/js/index.js') }}"></script>
    @yield('scripts')
</body>
</html>
