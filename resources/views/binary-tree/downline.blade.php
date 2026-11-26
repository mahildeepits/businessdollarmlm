@extends('layout.main')
@section('content')
    <x-page-breadcrumb current-page='My Downline' sub-menu='Network' />

    <!-- Binary Downline (Left & Right Teams) -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card h-100 shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header text-white py-3" style="background: linear-gradient(105deg, #a97820, #dfbf62); border-radius: 12px 12px 0 0;">
                    <h6 class="card-title mb-0 text-white" style="font-size: 0.95rem;"><i class="icon-arrow-left mr-2"></i> Left Team Downline ({{ count($leftUsers) }})</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped text-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Package</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leftUsers as $u)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $u->user_id }}</strong></td>
                                        <td>{{ $u->user->name ?? 'N/A' }}</td>
                                        <td><span class="badge bg-info text-white">{{ $u->user?->kit_name ?? 'No Package' }}</span></td>
                                        <td>
                                            @if($u->user && $u->user->is_paid)
                                                <span class="badge bg-success text-white">Paid</span>
                                            @else
                                                <span class="badge bg-danger text-white">Unpaid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No members in Left team yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card h-100 shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header text-white py-3" style="background: linear-gradient(105deg, #a97820, #dfbf62); border-radius: 12px 12px 0 0;">
                    <h6 class="card-title mb-0 text-white" style="font-size: 0.95rem;"><i class="icon-arrow-right mr-2"></i> Right Team Downline ({{ count($rightUsers) }})</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped text-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Package</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rightUsers as $u)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $u->user_id }}</strong></td>
                                        <td>{{ $u->user->name ?? 'N/A' }}</td>
                                        <td><span class="badge bg-info text-white">{{ $u->user?->kit_name ?? 'No Package' }}</span></td>
                                        <td>
                                            @if($u->user && $u->user->is_paid)
                                                <span class="badge bg-success text-white">Paid</span>
                                            @else
                                                <span class="badge bg-danger text-white">Unpaid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No members in Right team yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Generation Levels Downline -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header bg-dark text-white py-3" style="border-radius: 12px 12px 0 0;">
                    <h6 class="card-title mb-0 text-white"><i class="icon-layers mr-2"></i> Sponsor Generation Levels</h6>
                </div>
                <div class="card-body">
                    @php $loopChilds = $childs; @endphp
                    @for ($i = 1; $i <= 3; $i++)
                        @php
                            if ($i > 1 && $loopChilds->count() > 0) {
                                $loopChilds = getSponsoredChilds($loopChilds->pluck('member_id')->toArray());
                            }
                        @endphp
                        @if ($loopChilds->count() > 0)
                            <div class="col-md-12 mb-4">
                                <h6 class="text-primary font-weight-bold">Level {{ $i }} ({{ chr(64 + $i) }}) - {{ $loopChilds->count() }} Members</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover text-nowrap">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>User ID</th>
                                                <th>Package</th>
                                                <th>Deposit Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($loopChilds as $user)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $user->name }}</td>
                                                    <td><strong>{{ $user->member_id }}</strong></td>
                                                    <td>
                                                        @if ($user->is_paid)
                                                            <span class="badge bg-success text-white">{{ $user->agentCategory()?->name ?? 'Paid' }}</span>
                                                        @else
                                                            <span class="badge bg-danger text-white">No Package</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>${{ number_format($user->getTotalDeposits(), 2) }}</strong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    @endfor
                </div>
            </div>
        </div>
    </div>
@endsection
