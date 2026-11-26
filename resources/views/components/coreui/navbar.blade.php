<header class="header header-sticky p-0 mb-4">
    <div class="container-fluid border-bottom px-4">
        <button class="header-toggler" type="button" aria-label="Toggle sidebar" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()">
            <i class="cil-menu" aria-hidden="true"></i>
        </button>
        <nav aria-label="Breadcrumb">
            <ol class="breadcrumb my-0">
                <li class="breadcrumb-item"><a href="{{ route('member.dashboard') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">@yield('breadcrumb', 'Dashboard')</li>
            </ol>
        </nav>
        <ul class="header-nav ms-auto align-items-center">
            <li class="nav-item"><a class="nav-link" href="{{ route('announcements.list') }}" aria-label="Announcements"><i class="cil-bell"></i></a></li>
            <li class="nav-item dropdown">
                <button class="btn btn-link nav-link py-2 px-2 d-flex align-items-center" type="button" data-coreui-toggle="dropdown" aria-label="Choose color theme" aria-expanded="false">
                    <svg class="icon icon-lg theme-icon-active" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="M256 32a224 224 0 1 0 0 448 16 16 0 0 0 0-32 32 32 0 0 1 0-64h48a112 112 0 0 0 0-224h-8a32 32 0 0 1-32-32V48a16 16 0 0 0-8-16M144 240a24 24 0 1 1 0-48 24 24 0 0 1 0 48m48-96a24 24 0 1 1 0-48 24 24 0 0 1 0 48m112 0a24 24 0 1 1 0-48 24 24 0 0 1 0 48m48 96a24 24 0 1 1 0-48 24 24 0 0 1 0 48"/></svg>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="light"><svg class="icon me-2" viewBox="0 0 512 512"><path fill="currentColor" d="M256 104a152 152 0 1 0 0 304 152 152 0 0 0 0-304M240 16h32v48h-32zm0 432h32v48h-32zM16 240h48v32H16zm432 0h48v32h-48z"/></svg>Light</button></li>
                    <li><button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="dark"><svg class="icon me-2" viewBox="0 0 512 512"><path fill="currentColor" d="M268 496A252 252 0 0 1 154 19a24 24 0 0 1 35 29 220 220 0 0 0 242 284 24 24 0 0 1 29 35 252 252 0 0 1-192 129"/></svg>Dark</button></li>
                    <li><button class="dropdown-item d-flex align-items-center" type="button" data-coreui-theme-value="auto"><svg class="icon me-2" viewBox="0 0 512 512"><circle cx="256" cy="256" r="220" fill="none" stroke="currentColor" stroke-width="32"/><path fill="currentColor" d="M256 36a220 220 0 0 1 0 440z"/></svg>Auto</button></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link py-0 pe-0 d-flex align-items-center" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                    <div class="avatar avatar-md"><img class="avatar-img account-avatar" src="{{ authUser()->profile_image_url }}" alt="{{ authUser()->name }}"></div>
                </a>
                <div class="dropdown-menu dropdown-menu-end pt-0">
                    <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">{{ authUser()->name }}</div>
                    <a class="dropdown-item" href="{{ route('account.profile') }}"><i class="cil-user me-2"></i>My Profile</a>
                    <a class="dropdown-item" href="{{ route('account.change-password') }}"><i class="cil-lock-locked me-2"></i>Change Password</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('logout') }}"><i class="cil-account-logout me-2"></i>Logout</a>
                </div>
            </li>
        </ul>
    </div>
</header>
