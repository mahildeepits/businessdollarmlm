@php
    $auth_member_id = $loggedInUser->member_id;
    $isSelf = ($username->id == $loggedInUser->id);
@endphp

<style>
    .level-tree-wrapper {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 10px 0 30px;
    }
    
    /* ── Breadcrumb / Hierarchy Bar ── */
    .tree-nav-bar {
        background: #ffffff;
        border: 1px solid rgba(188, 146, 52, 0.2);
        border-radius: 12px;
        padding: 10px 16px;
        margin-bottom: 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
    }
    .tree-nav-bar .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        font-size: 1.1rem;
        line-height: 1;
        color: #b58a2d;
    }
    .tree-breadcrumb-link {
        color: #0c2260;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.2s;
    }
    .tree-breadcrumb-link:hover {
        color: #b58a2d;
        text-decoration: underline;
    }
    
    /* ── Focus Node Card ── */
    .focus-node-container {
        display: flex;
        justify-content: center;
        position: relative;
    }
    .focus-card {
        background: #ffffff;
        border: 2px solid #b58a2d;
        border-radius: 18px;
        padding: 22px 28px;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 10px 30px rgba(181, 138, 45, 0.15), 0 2px 8px rgba(0, 0, 0, 0.04);
        position: relative;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .focus-card-badge {
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        background: linear-gradient(105deg, #a97820, #dfbf62);
        color: #fff;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        padding: 3px 14px;
        border-radius: 20px;
        box-shadow: 0 3px 8px rgba(169, 120, 32, 0.35);
    }
    .focus-avatar {
        width: 72px;
        height: 72px;
        object-fit: contain;
        border-radius: 50%;
        padding: 4px;
        background: #fff;
        border: 2px solid #b58a2d;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        cursor: pointer;
    }
    .focus-id {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0c2260;
        letter-spacing: 0.5px;
    }
    .focus-name {
        font-size: 0.95rem;
        color: #64748b;
        font-weight: 600;
    }
    .focus-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 10px 8px;
        margin-top: 14px;
    }
    .focus-stat-item small {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .focus-stat-item span {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
    }
    
    /* ── Tree Branch Connectors ── */
    .tree-connector-stem {
        width: 3px;
        height: 32px;
        background: linear-gradient(to bottom, #b58a2d, #dfbf62);
        margin: 0 auto;
    }
    .tree-level-header {
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
    }
    .tree-level-pill {
        background: linear-gradient(135deg, #0c2260, #1e3a8a);
        color: #fff;
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.82rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(12, 34, 96, 0.2);
        z-index: 2;
    }
    .tree-connector-branch {
        position: relative;
        height: 24px;
        margin: 0 auto;
    }
    .tree-connector-stem-short {
        width: 3px;
        height: 18px;
        background: #dfbf62;
        margin: 0 auto;
    }
    
    /* ── Direct Referrals Grid ── */
    .children-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 16px;
        margin-top: 8px;
    }
    .child-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 16px;
        border: 1px solid rgba(188, 146, 52, 0.2);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        text-align: center;
        position: relative;
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .child-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(181, 138, 45, 0.18);
        border-color: #b58a2d;
    }
    .child-card.is-paid {
        border-top: 3px solid #22c55e;
    }
    .child-card.is-unpaid {
        border-top: 3px solid #ef4444;
    }
    .child-avatar {
        width: 52px;
        height: 52px;
        object-fit: contain;
        border-radius: 50%;
        padding: 2px;
        background: #fff;
        border: 2px solid #e2e8f0;
        margin-bottom: 8px;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .child-avatar:hover {
        transform: scale(1.08);
    }
    .child-id {
        font-weight: 800;
        font-size: 0.98rem;
        color: #0c2260;
        margin-bottom: 2px;
    }
    .child-name {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .child-metrics {
        display: flex;
        justify-content: space-around;
        background: #f8fafc;
        border-radius: 8px;
        padding: 6px;
        margin-bottom: 12px;
        font-size: 0.75rem;
    }
    .child-metrics small {
        display: block;
        color: #94a3b8;
        font-size: 0.65rem;
        text-transform: uppercase;
        font-weight: 700;
    }
    .child-metrics span {
        font-weight: 800;
        color: #1e293b;
    }
    .btn-drilldown {
        background: linear-gradient(105deg, #a97820, #dfbf62);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 6px 10px;
        transition: opacity 0.2s;
    }
    .btn-drilldown:hover {
        color: #fff;
        opacity: 0.92;
    }

    /* ── Empty State Card ── */
    .empty-state-box {
        background: #ffffff;
        border: 2px dashed rgba(188, 146, 52, 0.3);
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        max-width: 480px;
        margin: 10px auto 0;
    }
</style>

<div class="level-tree-wrapper">

    @if(!empty($searchNotice))
        <div class="alert alert-warning alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="border-radius: 10px; font-size: 0.88rem;">
            <i class="icon-info me-1"></i> {{ $searchNotice }} Showing your root level tree instead.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" onclick="$(this).closest('.alert').remove();"></button>
        </div>
    @endif

    {{-- Breadcrumb Navigation Bar --}}
    <div class="tree-nav-bar d-flex flex-wrap align-items-center justify-content-between gap-2">
        <nav aria-label="Tree hierarchy navigation" class="flex-grow-1">
            <ol class="breadcrumb mb-0 py-1" style="font-size: 0.88rem;">
                <li class="breadcrumb-item">
                    <span class="text-muted"><i class="icon-organization mr-1 me-1"></i> Level Tree:</span>
                </li>
                @foreach($breadcrumbs as $crumb)
                    @if($crumb['is_current'])
                        <li class="breadcrumb-item active fw-bold text-dark">
                            <span class="badge bg-warning-subtle text-dark border border-warning-subtle px-2 py-1">
                                {{ $crumb['member_id'] }} ({{ $crumb['name'] }})
                            </span>
                        </li>
                    @else
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0)" onclick="getTree('{{ $crumb['member_id'] }}')" class="tree-breadcrumb-link">
                                {{ $crumb['member_id'] }}
                            </a>
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>

        <div class="d-flex align-items-center gap-2">
            @if($previousUser)
                <button type="button" class="btn btn-sm btn-outline-primary shadow-sm" onclick="getTree('{{ $previousUser }}')" title="Up to Sponsor ({{ $previousUser }})">
                    <i class="icon-arrow-up mr-1 me-1"></i> Up to {{ $previousUser }}
                </button>
            @endif
            @if(!$isSelf)
                <button type="button" class="btn btn-sm btn-outline-secondary shadow-sm" onclick="getTree('{{ $loggedInUser->member_id }}')" title="Reset to Root">
                    <i class="icon-home mr-1 me-1"></i> My Tree
                </button>
            @endif
        </div>
    </div>

    {{-- Focus Member Card --}}
    <div class="focus-node-container">
        <div class="focus-card">
            <span class="focus-card-badge">
                {{ $isSelf ? 'My Root Account' : 'Level ' . ($currentDepth ?? 1) . ' Member' }}
            </span>

            <div class="mt-2 mb-2">
                <img src="{{ asset('images/' . ($username->user_icon ?: ($username->is_paid ? 'userpaid.png' : 'userunpaid.png'))) }}" 
                     alt="{{ $username->member_id }}" 
                     class="focus-avatar user-img"
                     data-id="{{ $username->member_id }}"
                     data-name="{{ $username->name }}"
                     data-sponsor="{{ $username->sponsor_id ?? 'Company' }}"
                     data-joindate="{{ $username->created_at->format('d-m-Y h:i A') }}"
                     data-kit="{{ $username->agentCategory()?->name ?? 'Standard' }}"
                     data-deposit="{{ number_format($username->getTotalDeposits(), 2) }}">
            </div>

            <div class="focus-id">{{ $username->member_id }}</div>
            <div class="focus-name mb-2">{{ $username->name }}</div>

            <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                @if($username->is_paid)
                    <span class="badge bg-success px-2 py-1"><i class="icon-check"></i> Active (Paid)</span>
                @else
                    <span class="badge bg-danger px-2 py-1"><i class="icon-close"></i> Unpaid</span>
                @endif
                <span class="badge bg-info text-white px-2 py-1">{{ $username->agentCategory()?->name ?? 'Standard Package' }}</span>
            </div>

            <div class="focus-stats-grid">
                <div class="focus-stat-item">
                    <small>Directs</small>
                    <span>{{ $username->allChildMembers->count() }}</span>
                </div>
                <div class="focus-stat-item">
                    <small>Active Directs</small>
                    <span class="text-success">{{ $username->allChildMembers->where('is_paid', 1)->count() }}</span>
                </div>
                <div class="focus-stat-item">
                    <small>Total Team</small>
                    <span class="text-primary">{{ $username->total_users_count }}</span>
                </div>
            </div>

            <div class="mt-2 pt-2 border-top text-muted small d-flex justify-content-between">
                <span><i class="icon-user-follow me-1"></i> Sponsor: <strong>{{ $username->sponsor_id ?? 'Company' }}</strong></span>
                <span><i class="icon-calendar me-1"></i> {{ $username->created_at->format('d M, Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Connector Stem --}}
    <div class="tree-connector-stem"></div>

    {{-- Level Directs Header --}}
    <div class="tree-level-header">
        <span class="tree-level-pill">
            <i class="icon-people me-1"></i> Direct Referrals (Level {{ ($currentDepth ?? 0) + 1 }}) &bull; {{ $children->count() }} {{ \Illuminate\Support\Str::plural('Member', $children->count()) }}
        </span>
    </div>

    <div class="tree-connector-stem-short"></div>

    {{-- Direct Referrals Grid --}}
    @if($children->isNotEmpty())
        <div class="children-grid">
            @foreach($children as $child)
                @php
                    $childDirectsCount = $child->allChildMembers->count();
                    $childPaidDirects = $child->allChildMembers->where('is_paid', 1)->count();
                @endphp
                <div class="child-card {{ $child->is_paid ? 'is-paid' : 'is-unpaid' }}">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            @if($child->is_paid)
                                <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.68rem;">Paid</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:0.68rem;">Unpaid</span>
                            @endif
                            <span class="badge bg-light text-muted border" style="font-size:0.68rem;">{{ $child->agentCategory()?->name ?? 'Standard' }}</span>
                        </div>

                        <img src="{{ asset('images/' . ($child->user_icon ?: ($child->is_paid ? 'userpaid.png' : 'userunpaid.png'))) }}" 
                             alt="{{ $child->member_id }}" 
                             class="child-avatar user-img"
                             onclick="getTree('{{ $child->member_id }}')"
                             data-id="{{ $child->member_id }}"
                             data-name="{{ $child->name }}"
                             data-sponsor="{{ $child->sponsor_id ?? 'N/A' }}"
                             data-joindate="{{ $child->created_at->format('d-m-Y h:i A') }}"
                             data-kit="{{ $child->agentCategory()?->name ?? 'No Package' }}"
                             data-deposit="{{ number_format($child->getTotalDeposits(), 2) }}"
                             title="Click to view {{ $child->member_id }} team">

                        <div class="child-id">{{ $child->member_id }}</div>
                        <div class="child-name" title="{{ $child->name }}">{{ $child->name }}</div>

                        <div class="child-metrics">
                            <div>
                                <small>Directs</small>
                                <span>{{ $childDirectsCount }}</span>
                            </div>
                            <div class="border-end"></div>
                            <div>
                                <small>Active</small>
                                <span class="text-success">{{ $childPaidDirects }}</span>
                            </div>
                            <div class="border-end"></div>
                            <div>
                                <small>Team</small>
                                <span class="text-primary">{{ $child->total_users_count }}</span>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-drilldown w-100" onclick="getTree('{{ $child->member_id }}')">
                        <i class="icon-organization mr-1 me-1"></i> View Team ({{ $childDirectsCount }})
                    </button>
                </div>
            @endforeach
        </div>
    @else
        {{-- Empty State Card --}}
        <div class="empty-state-box shadow-sm">
            <div class="text-muted mb-3" style="font-size: 2.2rem; color: #b58a2d !important;">
                <i class="icon-user-follow"></i>
            </div>
            <h6 class="fw-bold text-dark mb-1">No Direct Referrals Yet</h6>
            <p class="text-muted small mb-3">
                Member <strong>{{ $username->member_id }}</strong> has not sponsored any direct referrals yet.
            </p>

            @if($isSelf)
                <div class="input-group input-group-sm mb-2 shadow-sm" style="max-width: 360px; margin: 0 auto;">
                    <input type="text" id="refLinkInput" class="form-control font-monospace text-center bg-light" value="{{ route('register', ['sponsor' => $loggedInUser->member_id]) }}" readonly>
                    <button type="button" class="btn btn-main btn-sm" onclick="copyRefLink()">
                        <i class="icon-docs mr-1 me-1"></i> Copy
                    </button>
                </div>
                <small class="text-success fw-bold d-none" id="copySuccessMsg"><i class="icon-check me-1"></i> Referral link copied to clipboard!</small>
            @endif
        </div>
    @endif

</div>

{{-- Tooltip for Hover Details --}}
<div id="tooltip_div" style="display: none;">
    <div id="user_1" class="tooltip_div" style="background:#fff; border: 2px solid #b58a2d; border-radius: 10px; padding: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); min-width: 220px;">
        <div class="img_bg text-center pb-2 border-bottom">
            <span class="span_username fw-bold text-primary" style="font-size: 1rem;"></span>
        </div>
        <div class="tooltip_details mt-2">
            <table class="tooltip_table w-100" style="font-size: 0.8rem;">
                <tbody>
                    <tr><td class="text-muted py-1" width="70"><b>Name:</b></td><td class="sponsor-details fw-semibold"></td></tr>
                    <tr><td class="text-muted py-1"><b>Sponsor:</b></td><td class="sponsor"></td></tr>
                    <tr><td class="text-muted py-1"><b>Joined:</b></td><td class="user_join_date"></td></tr>
                    <tr><td class="text-muted py-1"><b>Package:</b></td><td class="joining_kit fw-semibold text-info"></td></tr>
                    <tr><td class="text-muted py-1"><b>Deposit:</b></td><td class="deposit_amount fw-bold text-success"></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function copyRefLink() {
        var copyText = document.getElementById("refLinkInput");
        if (copyText) {
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value).then(function() {
                $('#copySuccessMsg').removeClass('d-none').fadeIn();
                setTimeout(function() {
                    $('#copySuccessMsg').fadeOut();
                }, 2500);
            });
        }
    }
</script>
