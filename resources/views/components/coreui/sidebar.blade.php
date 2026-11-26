<div class="sidebar sidebar-fixed border-end" id="sidebar">
    <div class="sidebar-header border-bottom">
        <a class="sidebar-brand" href="{{ route('member.dashboard') }}" aria-label="{{ env('APP_NAME', 'SkyWorld') }} dashboard">
            <img class="sidebar-brand-full" src="{{ asset('images/member-logo-db.png') }}" alt="Dollar Business">
            <img class="sidebar-brand-narrow" src="{{ asset('images/member-logo-db.png') }}" alt="">
        </a>
        <button class="btn-close d-lg-none" type="button" aria-label="Close sidebar" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
    </div>
    <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
        <li class="nav-title">Main menu</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard') }}"><i class="nav-icon cil-speedometer"></i> Dashboard</a>
        </li>
        @if(!authUser()->is_paid)
            <li class="nav-item">
                <a class="nav-link text-warning fw-bold {{ request()->routeIs('member.activate') ? 'active' : '' }}" href="{{ route('member.activate') }}" style="background: rgba(201, 168, 76, 0.15) !important;">
                    <i class="nav-icon cil-bolt text-warning"></i> Activate Now
                    <span class="badge bg-warning text-dark ms-auto">Unpaid</span>
                </a>
            </li>
        @endif
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('member.trade') ? 'active' : '' }}" href="{{ route('member.trade') }}"><i class="nav-icon cil-chart-line"></i> Daily Trade / Task</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('register', ['sponsor' => authUser()->member_id]) }}" target="_blank"><i class="nav-icon cil-user-follow"></i> Join New User</a>
        </li>

        <li class="nav-title">Account</li>
        <li class="nav-group {{ request()->routeIs(['account.profile','account.change-password','account.kyc-details','edit.wallet.address']) ? 'show' : '' }}">
            <a class="nav-link nav-group-toggle" href="#"><i class="nav-icon cil-user"></i> My Information</a>
            <ul class="nav-group-items">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('account.profile') ? 'active' : '' }}" href="{{ route('account.profile') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> My Profile</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('account.change-password') ? 'active' : '' }}" href="{{ route('account.change-password') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> Change Password</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('account.kyc-details') ? 'active' : '' }}" href="{{ route('account.kyc-details') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> KYC Details</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('edit.wallet.address') ? 'active' : '' }}" href="{{ route('edit.wallet.address') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> Wallet Address</a></li>
            </ul>
        </li>
        <li class="nav-group {{ request()->routeIs(['member.tree','member.tree.view','my-directs','my-downline','member.downline.business']) ? 'show' : '' }}">
            <a class="nav-link nav-group-toggle" href="#"><i class="nav-icon cil-people"></i> Network</a>
            <ul class="nav-group-items">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs(['member.tree','member.tree.view']) ? 'active' : '' }}" href="{{ route('member.tree', 1) }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> View Tree</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('my-directs') ? 'active' : '' }}" href="{{ route('my-directs') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> My Directs</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('my-downline') ? 'active' : '' }}" href="{{ route('my-downline') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> My Downline</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('member.downline.business') ? 'active' : '' }}" href="{{ route('member.downline.business') }}"><span class="nav-icon"><span class="nav-icon-bullet"></span></span> Downline Business</a></li>
            </ul>
        </li>

        <li class="nav-title">Wallet</li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('member.wallet') ? 'active' : '' }}" href="{{ route('member.wallet') }}"><i class="nav-icon cil-credit-card"></i> Transactions</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('wallet.deposit') ? 'active' : '' }}" href="{{ route('wallet.deposit') }}"><i class="nav-icon cil-wallet"></i> Deposit</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('wallet.withdrawl') ? 'active' : '' }}" href="{{ route('wallet.withdrawl') }}"><i class="nav-icon cil-arrow-circle-top"></i> Withdrawal</a></li>
        @if(!in_array(authUser()->member_id, ['Company','company']))
            <li class="nav-item"><a class="nav-link {{ request()->routeIs('wallet.transfer') ? 'active' : '' }}" href="{{ route('wallet.transfer') }}"><i class="nav-icon cil-transfer"></i> Transfer</a></li>
        @endif

        <li class="nav-title">Updates</li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('announcements.list') ? 'active' : '' }}" href="{{ route('announcements.list') }}"><i class="nav-icon cil-bullhorn"></i> Announcements</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('logout') }}"><i class="nav-icon cil-account-logout"></i> Logout</a></li>
    </ul>
    <div class="sidebar-footer border-top d-none d-md-flex">
        <button class="sidebar-toggler" type="button" aria-label="Collapse sidebar"></button>
    </div>
</div>
