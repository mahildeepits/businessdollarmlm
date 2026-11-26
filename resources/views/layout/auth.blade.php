<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Authentication') :: {{ config('app.name') }}</title>
    
    <!-- plugins:css -->
    <link rel="stylesheet" href="{{ asset('stellar_assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar_assets/vendors/flag-icon-css/css/flag-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar_assets/vendors/css/vendor.bundle.base.css') }}">
    <link href="{{ asset('plugins/toast/jquery.toast.min.css') }}" rel="stylesheet">
    
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('stellar_assets/css/vertical-light-layout/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('icons/icon-192x192.png') }}" />
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap">
    <style>
        :root {
            --db-gold:           #b58a2d;
            --db-gold-dark:      #8f6719;
            --db-gold-light:     #dfbf62;
            --db-gold-accent:    #bd9336;
            --db-gold-border:    rgba(188, 146, 52, 0.28);
            --db-gold-soft:      #fdfaf3;
            --db-gold-bg:        #fcf8ed;
            --db-ink:            #39342a;
            --db-ink-muted:      #776b50;
            --db-bg:             #f7f6f2;
            --db-btn-gradient:   linear-gradient(105deg, #a97820 0%, #dfbf62 100%);
            --db-btn-hover:      linear-gradient(105deg, #966919 0%, #d4b254 100%);
        }
        *, body { font-family: 'Inter', sans-serif; box-sizing: border-box; }
        body, html { height: 100%; margin: 0; background: var(--db-bg); }

        /* ── BACKGROUND: warm luxury ivory with animated SVG shapes ── */
        .content-wrapper.auth {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            background: var(--db-bg);
            padding: 2rem 1rem;
        }

        /* Animated SVG background canvas */
        .auth-bg-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .auth-bg-canvas svg {
            width: 100%;
            height: 100%;
        }

        /* Floating shape animations */
        @keyframes floatUp {
            0%   { transform: translateY(0px) rotate(0deg); opacity: 0.12; }
            50%  { transform: translateY(-24px) rotate(4deg); opacity: 0.20; }
            100% { transform: translateY(0px) rotate(0deg); opacity: 0.12; }
        }
        @keyframes floatSide {
            0%   { transform: translateX(0px) rotate(0deg); }
            50%  { transform: translateX(18px) rotate(-4deg); }
            100% { transform: translateX(0px) rotate(0deg); }
        }
        @keyframes pulse-ring {
            0%   { r: 40; opacity: 0.12; }
            50%  { r: 60; opacity: 0.05; }
            100% { r: 40; opacity: 0.12; }
        }
        .shape-float  { animation: floatUp 6s ease-in-out infinite; }
        .shape-float2 { animation: floatUp 8s ease-in-out infinite 1s; }
        .shape-float3 { animation: floatSide 7s ease-in-out infinite 0.5s; }
        .pulse-circle { animation: pulse-ring 4s ease-in-out infinite; }

        /* ── FORM CARD: luxury white card with gold accents ── */
        .auth-form-glass, .auth-form-light {
            background: #ffffff !important;
            border-radius: 20px;
            border: 1px solid var(--db-gold-border);
            box-shadow: 0 16px 45px rgba(73, 54, 17, 0.08), 0 4px 18px rgba(188, 146, 52, 0.07);
            padding: 2.2rem 2rem;
            width: 100%;
            margin: auto;
            color: var(--db-ink) !important;
            position: relative;
            z-index: 2;
        }

        /* Top metallic gold accent bar */
        .auth-form-glass::before, .auth-form-light::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #a97820 0%, #e1c56c 50%, #a97820 100%);
            border-radius: 20px 20px 0 0;
        }

        /* Brand logo */
        .brand-logo {
            margin-bottom: 0.5rem;
        }
        .brand-logo img {
            max-width: 125px;
            height: auto;
            margin-bottom: 12px;
            filter: drop-shadow(0 6px 16px rgba(181, 138, 45, 0.28));
            transition: transform 0.3s ease;
        }
        .brand-logo img:hover {
            transform: scale(1.05);
        }

        .auth-form-glass h4, .auth-form-light h3 {
            color: #2e281e !important;
            font-weight: 750 !important;
            font-size: 1.45rem !important;
            letter-spacing: -0.01em;
            margin-bottom: 0.35rem;
        }
        .auth-form-glass h6, .auth-form-light p {
            color: var(--db-ink-muted) !important;
            font-weight: 400 !important;
            font-size: 0.92rem;
            margin-bottom: 1.25rem;
        }
        .auth-form-glass label, .auth-form-light label {
            color: #4a4133 !important;
            font-weight: 600 !important;
        }
        .auth-form-glass .text-muted, .auth-form-light .text-muted {
            color: var(--db-ink-muted) !important;
        }

        /* Links */
        .auth-form-glass .text-primary, .auth-form-light .text-primary,
        .auth-form-glass a.text-primary, .auth-form-light a.text-primary {
            color: #a97820 !important;
            font-weight: 700 !important;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .auth-form-glass a.text-primary:hover, .auth-form-light a.text-primary:hover {
            color: #735718 !important;
            text-decoration: underline;
        }

        .auth-form-glass a.auth-link, .auth-form-glass .auth-link.text-black,
        .auth-form-light a.auth-link, .auth-form-light .auth-link.text-black {
            color: var(--db-ink-muted) !important;
            font-size: 0.88rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .auth-form-glass a.auth-link:hover, .auth-form-glass .auth-link.text-black:hover,
        .auth-form-light a.auth-link:hover, .auth-form-light .auth-link.text-black:hover {
            color: #a97820 !important;
            text-decoration: underline;
        }

        .auth-form-glass .text-success {
            color: #16a34a !important;
            font-weight: 500;
        }

        /* ── INPUT GROUPS (luxury gold & ivory) ── */
        .auth-form-glass .input-group, .auth-form-light .input-group {
            border: 1.5px solid #e5dcce;
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            transition: all 0.22s ease;
            box-shadow: 0 1px 3px rgba(73, 54, 17, 0.04);
        }
        .auth-form-glass .input-group:hover, .auth-form-light .input-group:hover {
            border-color: #d1c1a5;
        }
        .auth-form-glass .input-group:focus-within, .auth-form-light .input-group:focus-within {
            border-color: #b58a2d !important;
            box-shadow: 0 0 0 3.5px rgba(181, 138, 45, 0.2) !important;
            background: #ffffff;
        }

        .auth-form-glass .input-group-text, .auth-form-light .input-group-text,
        .input-group-text {
            background: #fcf9f0 !important;
            border: none !important;
            border-right: 1.5px solid #e5dcce !important;
            border-radius: 0 !important;
            color: #a98b45 !important;
            padding: 0.68rem 1rem !important;
            font-size: 1.05rem !important;
            transition: all 0.22s ease;
        }
        .auth-form-glass .input-group:focus-within .input-group-text,
        .auth-form-light .input-group:focus-within .input-group-text {
            border-right-color: #b58a2d !important;
            background: #faf4e4 !important;
            color: #8e6819 !important;
        }

        .auth-form-glass .input-group .form-control,
        .auth-form-light .input-group .form-control {
            border: none !important;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            color: #2e281e;
            font-size: 0.92rem;
            padding: 0.68rem 1rem;
            height: auto;
        }
        .auth-form-glass .form-control::placeholder,
        .auth-form-light .form-control::placeholder {
            color: #9e9584;
            font-weight: 400;
        }

        /* Standalone form controls */
        .auth-form-glass .form-control:not(.input-group .form-control),
        .auth-form-light .form-control:not(.input-group .form-control) {
            background: #ffffff;
            border: 1.5px solid #e5dcce;
            border-radius: 12px;
            color: #2e281e;
            padding: 0.68rem 1rem;
            font-size: 0.92rem;
            transition: all 0.22s ease;
        }
        .auth-form-glass .form-control:not(.input-group .form-control):focus,
        .auth-form-light .form-control:not(.input-group .form-control):focus {
            border-color: #b58a2d;
            box-shadow: 0 0 0 3.5px rgba(181, 138, 45, 0.2);
            background: #ffffff;
            color: #2e281e;
        }

        /* ── SELECT dropdown ── */
        .auth-form-glass select.form-control, .auth-form-light select.form-control {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a98b45' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1.1em;
            outline: none;
            cursor: pointer;
        }
        .auth-form-glass select.form-control option, .auth-form-light select.form-control option {
            background-color: #ffffff;
            color: #2e281e;
        }

        /* ── BUTTON: Signature Luxury Gold Gradient (matches Dashboard) ── */
        .btn-main, .auth-form-btn {
            background: linear-gradient(105deg, #a97820 0%, #dfbf62 100%) !important;
            color: #ffffff !important;
            border: 1px solid #bd9336 !important;
            border-radius: 12px !important;
            font-weight: 700 !important;
            padding: 0.85rem 2rem;
            transition: all 0.25s ease;
            letter-spacing: 0.05em;
            box-shadow: 0 5px 18px rgba(169, 120, 32, 0.32) !important;
            text-shadow: 0 1px 2px rgba(75, 50, 5, 0.25);
        }
        .btn-main:hover, .auth-form-btn:hover {
            background: linear-gradient(105deg, #966919 0%, #d4b254 100%) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(169, 120, 32, 0.45) !important;
            color: #ffffff !important;
        }
        .btn-main:active, .auth-form-btn:active {
            transform: translateY(0);
            box-shadow: 0 3px 12px rgba(169, 120, 32, 0.28) !important;
        }

        /* ── CHECKBOX: Luxury Gold Accent (replaces teal/cyan) ── */
        .auth-form-glass .form-check-label, .auth-form-light .form-check-label {
            color: #554d3e !important;
            font-size: 0.88rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            cursor: pointer;
        }
        .form-check .form-check-label input[type=checkbox]+.input-helper:before {
            border: 2px solid #bd9336 !important;
            border-radius: 4px !important;
            background: #ffffff !important;
            transition: all 0.2s ease;
        }
        .form-check .form-check-label input[type=checkbox]:checked+.input-helper:before {
            background: linear-gradient(105deg, #a97820, #dfbf62) !important;
            border-color: #a97820 !important;
        }
        .form-check .form-check-label input[type=checkbox]+.input-helper:after {
            color: #ffffff !important;
        }
        .form-check-input {
            accent-color: #a97820 !important;
            border-color: #bd9336 !important;
        }
        .form-check-input:focus {
            border-color: #b58a2d !important;
            box-shadow: 0 0 0 3px rgba(181, 138, 45, 0.2) !important;
        }

        .container-scroller, .page-body-wrapper {
            background: transparent !important;
        }
    </style>

    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#b58a2d">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
</head>
<body>
    <!-- Animated SVG Background -->
    <div class="auth-bg-canvas">
        <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="goldGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#dfbf62;stop-opacity:0.16"/>
                    <stop offset="100%" style="stop-color:#a97820;stop-opacity:0.06"/>
                </linearGradient>
                <linearGradient id="goldGrad2" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#b58a2d;stop-opacity:0.14"/>
                    <stop offset="100%" style="stop-color:#dfc56f;stop-opacity:0.04"/>
                </linearGradient>
                <linearGradient id="bgGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#faf8f3;stop-opacity:1"/>
                    <stop offset="50%" style="stop-color:#f7f6f2;stop-opacity:1"/>
                    <stop offset="100%" style="stop-color:#f4f1e8;stop-opacity:1"/>
                </linearGradient>
            </defs>
            <!-- Background fill -->
            <rect width="1440" height="900" fill="url(#bgGrad)"/>

            <!-- Large soft circles -->
            <circle cx="120" cy="120" r="230" fill="url(#goldGrad1)" class="shape-float"/>
            <circle cx="1350" cy="800" r="200" fill="url(#goldGrad2)" class="shape-float2"/>

            <!-- Hexagon top-right -->
            <polygon points="1280,50 1340,84 1340,152 1280,186 1220,152 1220,84" fill="none" stroke="#b58a2d" stroke-width="1.5" stroke-opacity="0.18" class="shape-float3"/>
            <polygon points="1310,90 1355,116 1355,168 1310,194 1265,168 1265,116" fill="none" stroke="#dfbf62" stroke-width="1" stroke-opacity="0.12" class="shape-float"/>

            <!-- Hexagon bottom-left -->
            <polygon points="80,700 140,734 140,802 80,836 20,802 20,734" fill="none" stroke="#b58a2d" stroke-width="1.5" stroke-opacity="0.16" class="shape-float2"/>

            <!-- Rising arrows (right side) -->
            <g class="shape-float3" opacity="0.16">
                <line x1="1380" y1="600" x2="1380" y2="400" stroke="#b58a2d" stroke-width="2" stroke-linecap="round"/>
                <polyline points="1370,420 1380,400 1390,420" fill="none" stroke="#b58a2d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <g class="shape-float2" opacity="0.14">
                <line x1="1410" y1="650" x2="1410" y2="500" stroke="#dfbf62" stroke-width="2" stroke-linecap="round"/>
                <polyline points="1400,520 1410,500 1420,520" fill="none" stroke="#dfbf62" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </g>

            <!-- Rising arrows (left side) -->
            <g class="shape-float" opacity="0.15">
                <line x1="50" y1="500" x2="50" y2="320" stroke="#b58a2d" stroke-width="2" stroke-linecap="round"/>
                <polyline points="40,340 50,320 60,340" fill="none" stroke="#b58a2d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </g>

            <!-- Diamond shapes -->
            <rect x="200" y="780" width="20" height="20" rx="2" transform="rotate(45 210 790)" fill="#b58a2d" fill-opacity="0.14" class="shape-float3"/>
            <rect x="1200" y="100" width="16" height="16" rx="2" transform="rotate(45 1208 108)" fill="#dfbf62" fill-opacity="0.16" class="shape-float"/>
            <rect x="700" y="820" width="12" height="12" rx="2" transform="rotate(45 706 826)" fill="#b58a2d" fill-opacity="0.12" class="shape-float2"/>
            <rect x="100" y="400" width="14" height="14" rx="2" transform="rotate(45 107 407)" fill="#dfbf62" fill-opacity="0.15" class="shape-float3"/>

            <!-- Network dots -->
            <circle cx="300" cy="200" r="3" fill="#b58a2d" fill-opacity="0.2" class="shape-float"/>
            <circle cx="1100" cy="300" r="3" fill="#dfbf62" fill-opacity="0.18" class="shape-float2"/>
            <circle cx="900" cy="750" r="4" fill="#b58a2d" fill-opacity="0.18" class="shape-float3"/>
            <circle cx="500" cy="100" r="3" fill="#dfbf62" fill-opacity="0.16" class="shape-float"/>

            <!-- Connecting lines (network effect) -->
            <line x1="300" y1="200" x2="1100" y2="300" stroke="#b58a2d" stroke-width="0.5" stroke-opacity="0.1"/>
            <line x1="120" y1="120" x2="300" y2="200" stroke="#b58a2d" stroke-width="0.5" stroke-opacity="0.12"/>
            <line x1="1100" y1="300" x2="1350" y2="800" stroke="#dfbf62" stroke-width="0.5" stroke-opacity="0.1"/>
            <line x1="500" y1="100" x2="900" y2="750" stroke="#b58a2d" stroke-width="0.4" stroke-opacity="0.08"/>

            <!-- Soft glow blobs -->
            <ellipse cx="720" cy="450" rx="360" ry="210" fill="#dfbf62" fill-opacity="0.04"/>
            <ellipse cx="200" cy="600" rx="190" ry="130" fill="#b58a2d" fill-opacity="0.035"/>
            <ellipse cx="1200" cy="200" rx="210" ry="140" fill="#dfbf62" fill-opacity="0.04"/>
        </svg>
    </div>

    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
          <div class="row flex-grow w-100 mx-0">
            <div class="@yield('auth-col', 'col-lg-4') mx-auto px-1">
              @yield('content')
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- plugins:js -->
    <script src="{{ asset('stellar_assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('plugins/toast/jquery.toast.min.js') }}"></script>
    <script src="{{ asset('stellar_assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('stellar_assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('stellar_assets/js/misc.js') }}"></script>
    <script src="{{ asset('stellar_assets/js/settings.js') }}"></script>
    <script src="{{ asset('stellar_assets/js/todolist.js') }}"></script>
    
    <!--Password show & hide js -->
    <script>
        $(document).ready(function () {
            $("#show_hide_password a").on('click', function (event) {
                event.preventDefault();
                if ($('#show_hide_password input').attr("type") == "text") {
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i').addClass("bx-hide");
                    $('#show_hide_password i').removeClass("bx-show");
                } else if ($('#show_hide_password input').attr("type") == "password") {
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i').removeClass("bx-hide");
                    $('#show_hide_password i').addClass("bx-show");
                }
            });
        });
    </script>
    
    @section('scripts')
        <script type="text/javascript">
            function route(){
                return '{{ url('/') }}';
            }
            $(document).ready(function(){
                @if(session()->has('success'))
                    @php
                        $sessionData = explode('|',session('success'));
                    @endphp
                    $.toast({
                        heading: '{{ $sessionData[0] }}',
                        text: '{{ $sessionData[1] ?? session('success') }}',
                        icon: 'info',
                        showHideTransition: 'slide',
                        loader: true,        
                        loaderBg: '#9EC600'  
                    });
                @endif
                @if(session()->has('error'))
                    @php
                        $sessionData = explode('|',session('error'));
                    @endphp
                    $.toast({
                        heading: '{{ $sessionData[0] }}',
                        text: '{{ $sessionData[1] ?? session('error') }}',
                        icon: 'error',
                        showHideTransition: 'slide',
                        loader: true,        
                        loaderBg: '#c6001e'  
                    });
                @endif
                @if($errors->any())
                    @foreach($errors->all() as $error)
                        $.toast({
                            heading: 'Error',
                            text: '{{ $error }}',
                            icon: 'error',
                            showHideTransition: 'slide',
                            loader: true,        
                            loaderBg: '#c6001e'  
                        });
                    @endforeach
                @endif
            })
        </script>
    @show

    <script>
        if (!navigator.serviceWorker.controller) {
            navigator.serviceWorker.register("/sw.js").then(function (reg) {
                console.log("Service worker registered for Auth: " + reg.scope);
            });
        }

        // Prevent the browser's native PWA installation prompt
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
        });
    </script>
</body>
</html>
