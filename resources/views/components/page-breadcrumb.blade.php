<div class="page-breadcrumb d-flex align-items-center">
    @if ($subMenu != null)
        <div class="breadcrumb-title pe-2">{{ $subMenu }}</div>
        <span class="breadcrumb-divider">/</span>
    @endif
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 p-0" style="border: none !important; background: transparent !important;">
                @if ($currentPage != 'Dashboard')
                <li class="breadcrumb-item d-flex align-items-center">
                    <a href="{{ route('member.dashboard') }}" class="ps-1 d-inline-flex align-items-center" style="text-decoration: none;" aria-label="Home">
                        <i class="fa fa-home"></i> 
                    </a>
                </li>
                <li class="breadcrumb-item d-flex align-items-center">
                    <i class="fa fa-angle-right"></i>
                </li>
                @endif
                <li class="breadcrumb-item active d-flex align-items-center" aria-current="page">{{ $currentPage }}</li>
            </ol>
        </nav>
    </div>
</div>
