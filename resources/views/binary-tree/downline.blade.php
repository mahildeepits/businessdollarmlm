@extends('layout.main')
@section('content')
    <x-page-breadcrumb current-page='My Downline' sub-menu='Network' />

    {{-- Level Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; background: #fff; border-left: 4px solid #b58a2d !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(181, 138, 45, 0.12); color: #b58a2d; font-size: 1.25rem;">
                        <i class="icon-people"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Total Downline</span>
                        <h4 class="mb-0 fw-bold text-dark">{{ $downline->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; background: #fff; border-left: 4px solid #22c55e !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(34, 197, 94, 0.12); color: #166534; font-size: 1.25rem;">
                        <i class="icon-check"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Active (Paid)</span>
                        <h4 class="mb-0 fw-bold text-success">{{ $downline->where('user.is_paid', 1)->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; background: #fff; border-left: 4px solid #034bb3 !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(3, 75, 179, 0.12); color: #034bb3; font-size: 1.25rem;">
                        <i class="icon-user-follow"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Level 1 (Directs)</span>
                        <h4 class="mb-0 fw-bold text-primary">{{ $levelCounts[1] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 14px; background: #fff; border-left: 4px solid #f59e0b !important;">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background: rgba(245, 158, 11, 0.12); color: #b45309; font-size: 1.25rem;">
                        <i class="icon-layers"></i>
                    </div>
                    <div>
                        <span class="text-muted small d-block text-uppercase fw-bold" style="font-size: 0.72rem;">Levels with Team</span>
                        <h4 class="mb-0 fw-bold text-dark">{{ count($levelCounts) }} <small class="text-muted" style="font-size:0.75rem;">/ 10</small></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Downline Table Card --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                        <div>
                            <h5 class="card-title mb-1 fw-bold text-dark"><i class="icon-organization mr-2 me-1 text-primary"></i> Team Downline Explorer</h5>
                            <p class="text-muted small mb-0">Browse members across all 10 referral levels in your downline network.</p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('member.tree', 1) }}" class="btn btn-outline-primary btn-sm px-3 shadow-sm" style="border-radius: 8px;">
                                <i class="icon-graph mr-1 me-1"></i> Interactive Tree View
                            </a>
                        </div>
                    </div>

                    {{-- Level Filter Pills --}}
                    <div class="mb-4 pb-2 border-bottom">
                        <span class="text-muted small fw-bold d-block mb-2 text-uppercase" style="font-size: 0.72rem;">Filter by Level:</span>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('my-downline', ['level' => 'all']) }}" 
                               class="btn btn-sm {{ $selectedLevel === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}" 
                               style="border-radius: 20px; font-weight: 600; font-size: 0.8rem; padding: 4px 14px;">
                                All Levels ({{ $downline->count() }})
                            </a>
                            @for($lvl = 1; $lvl <= 10; $lvl++)
                                @if(isset($levelCounts[$lvl]) && $levelCounts[$lvl] > 0)
                                    <a href="{{ route('my-downline', ['level' => $lvl]) }}" 
                                       class="btn btn-sm {{ $selectedLevel == $lvl ? 'btn-primary' : 'btn-outline-secondary' }}" 
                                       style="border-radius: 20px; font-weight: 600; font-size: 0.8rem; padding: 4px 14px;">
                                        Level {{ $lvl }} ({{ $levelCounts[$lvl] }})
                                    </a>
                                @endif
                            @endfor
                        </div>
                    </div>

                    {{-- Downline Members Table --}}
                    <div class="table-responsive">
                        <table class="table table-hover table-striped text-nowrap align-middle mb-0" id="downlineTable">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">#</th>
                                    <th>Level</th>
                                    <th>Member ID</th>
                                    <th>Full Name</th>
                                    <th>Sponsor ID</th>
                                    <th>Package</th>
                                    <th>Deposit</th>
                                    <th>Directs</th>
                                    <th>Status</th>
                                    <th>Join Date</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($filteredDownline as $item)
                                    @php 
                                        $u = $item->user; 
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="badge {{ $item->level == 1 ? 'bg-primary' : 'bg-secondary' }}" style="font-size: 0.78rem;">
                                                Level {{ $item->level }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong class="font-monospace text-dark">{{ $u->member_id }}</strong>
                                        </td>
                                        <td>{{ $u->name }}</td>
                                        <td>
                                            <span class="text-muted">{{ $u->sponsor_id ?? 'Company' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1">
                                                {{ $u->agentCategory()?->name ?? 'Standard' }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>${{ number_format($u->getTotalDeposits(), 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">{{ $u->allChildMembers->count() }}</span>
                                        </td>
                                        <td>
                                            @if($u->is_paid)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                    <i class="icon-check me-1"></i> Paid
                                                </span>
                                            @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                                    Unpaid
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-muted small">
                                            {{ $u->created_at->format('d M, Y') }}
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('member.tree', 1) }}?username={{ $u->member_id }}" class="btn btn-sm btn-outline-primary" style="border-radius: 6px; padding: 2px 10px; font-size: 0.78rem;" title="Inspect in Tree View">
                                                <i class="icon-graph me-1"></i> View Tree
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-5 text-muted">
                                            <div class="mb-2" style="font-size: 2rem; color: #b58a2d;"><i class="icon-people"></i></div>
                                            <h6 class="fw-bold mb-1">No Members Found</h6>
                                            <p class="small text-muted mb-0">No downline members found for the selected level filter.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
