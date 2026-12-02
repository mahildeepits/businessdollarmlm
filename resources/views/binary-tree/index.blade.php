@extends('layout.main')

@section('content')
    <style>
        .tree-stat-card {
            border-radius: 12px;
            padding: 12px 18px;
            background: #ffffff;
            border: 1px solid rgba(188, 146, 52, 0.17);
            box-shadow: 0 4px 16px rgba(43, 35, 19, 0.06);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .tree-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .level-tree-container {
            background: #fdfbf7;
            border: 1px solid rgba(188, 146, 52, 0.2);
            border-radius: 14px;
            padding: 18px 16px 24px;
            min-height: 340px;
        }
    </style>

    <!--breadcrumb-->
    <x-page-breadcrumb current-page='View Tree' sub-menu='Network' />
    <!--end breadcrumb-->

    <!-- Tree Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-info-subtle text-info">
                    <i class="icon-user-follow"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">My Directs</span>
                    <h5 class="mb-0 font-weight-bold text-dark">{{ $totalDirects ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-success-subtle text-success">
                    <i class="icon-check"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Active Directs</span>
                    <h5 class="mb-0 font-weight-bold text-success">{{ $paidDirects ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-warning-subtle text-warning">
                    <i class="icon-layers"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">IB Levels Unlocked</span>
                    <h5 class="mb-0 font-weight-bold text-dark">{{ $unlockedLevels ?? 0 }} <small class="text-muted" style="font-size:0.75rem;">/ 10</small></h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-primary-subtle text-primary">
                    <i class="icon-people"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Total Team</span>
                    <h5 class="mb-0 font-weight-bold text-primary">{{ $totalTeam ?? 0 }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                        <div class="d-flex align-items-center flex-grow-1" style="max-width: 440px;">
                            <div class="input-group shadow-sm flex-grow-1">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="icon-magnifier"></i></span>
                                </div>
                                {!! Form::text('search', request()->query('username'), ['class'=>'form-control userId','placeholder'=>'Search Member ID...']) !!}
                            </div>
                            <button type="button" class="btn btn-main btn-sm ms-2 mx-1 view-id shadow-sm text-nowrap" style="border-radius: 10px; height: 38px; padding: 0 16px;">
                                <i class="icon-graph mr-1 me-1"></i> View Tree
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm ms-1 shadow-sm text-nowrap" onclick="$('.userId').val(''); getTree('{{ auth()->guard('member')->user()->member_id }}')" style="border-radius: 10px; height: 38px; padding: 0 14px;" title="Reset to My Root Tree">
                                <i class="icon-home mr-1 me-1"></i> My Tree
                            </button>
                        </div>
                        
                        @if (auth()->guard('member')->user()->userRole && auth()->guard('member')->user()->userRole->for_admin)
                            <a href="{{route('register')}}" class="btn btn-outline-primary btn-sm px-3 py-2 text-nowrap" style="border-radius: 10px; border-width: 2px; font-weight: 700; height: 38px; display: inline-flex; align-items: center;">
                                <i class="icon-user-follow mr-1 me-1"></i> Add New Member
                            </a>
                        @endif
                    </div>

                    {!! Form::hidden('tree_number', request()->number ?? 1) !!}
                    
                    <div class="level-tree-container" id="treeScrollContainer">
                        <div id="tree">
                            <!-- Level Tree will be loaded here via Ajax -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @parent
    <script src="{{ asset('js/easyTooltip.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/treeview.js?ref='.rand(1111,9999)) }}" type="text/javascript"></script>
    <script>
        $(document).ready(function(){
            var initialTarget = @json(request()->query('username') ?: auth()->guard('member')->user()->member_id);
            getTree(initialTarget);

            $('.userId').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    $('.view-id').trigger('click');
                }
            });

            $('.view-id').click(function(){
                var userid = $('.userId').val().trim();
                if(userid === ''){
                    if (typeof toasterMessage === 'function') {
                        toasterMessage('error', 'Please enter a valid User ID');
                    } else {
                        alert('Please enter a valid User ID');
                    }
                }else{
                    $(this).html('<i class="fa fa-spinner fa-spin mr-1"></i> Loading...').prop('disabled', true);
                    getTree(userid);
                    setTimeout(() => {
                        $(this).html('<i class="icon-graph mr-1 me-1"></i> View Tree').prop('disabled', false);
                    }, 600);
                }
            });
        });
    </script>
@endsection
