@extends('layout.main')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/treeview.css?ref='.rand(1111,9999)) }}">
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
    </style>

    <!--breadcrumb-->
    <x-page-breadcrumb current-page='View Tree' sub-menu='Network' />
    <!--end breadcrumb-->

    <!-- Tree Summary Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-info-subtle text-info">
                    <img src="{{ asset('images/btree.png') }}" width="22" alt="Tree" />
                </div>
                <div>
                    <span class="text-muted small d-block">Left Count</span>
                    <h5 class="mb-0 font-weight-bold text-dark">{{ auth()->guard('member')->user()->left_count ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-info-subtle text-info">
                    <img src="{{ asset('images/btree.png') }}" width="22" alt="Tree" />
                </div>
                <div>
                    <span class="text-muted small d-block">Right Count</span>
                    <h5 class="mb-0 font-weight-bold text-dark">{{ auth()->guard('member')->user()->right_count ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-success-subtle text-success">
                    <i class="icon-check"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Green (Left / Right)</span>
                    <h5 class="mb-0 font-weight-bold text-success">{{ $green_left ?? 0 }} / {{ $green_right ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="tree-stat-card">
                <div class="tree-stat-icon bg-danger-subtle text-danger">
                    <i class="icon-close"></i>
                </div>
                <div>
                    <span class="text-muted small d-block">Red (Left / Right)</span>
                    <h5 class="mb-0 font-weight-bold text-danger">{{ $red_left ?? 0 }} / {{ $red_right ?? 0 }}</h5>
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
                                {!! Form::text('search',null,['class'=>'form-control userId','placeholder'=>'Search Member ID...']) !!}
                            </div>
                            <button type="button" class="btn btn-main btn-sm ms-2 mx-2 view-id shadow-sm text-nowrap" style="border-radius: 10px; height: 38px; padding: 0 16px;">
                                <i class="icon-graph mr-1 me-1"></i> View Tree
                            </button>
                        </div>
                        
                        @if (auth()->guard('member')->user()->userRole && auth()->guard('member')->user()->userRole->for_admin)
                            <a href="{{route('register')}}" class="btn btn-outline-primary btn-sm px-3 py-2 text-nowrap" style="border-radius: 10px; border-width: 2px; font-weight: 700; height: 38px; display: inline-flex; align-items: center;">
                                <i class="icon-user-follow mr-1 me-1"></i> Add New Member
                            </a>
                        @endif
                    </div>
                    
                    {{-- Zoom & Navigation Toolbar --}}
                    <div class="tree-controls-bar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small font-weight-bold d-none d-sm-inline"><i class="icon-eye mr-1"></i> Zoom:</span>
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-secondary btn-tree-ctrl" id="btnZoomOut" title="Zoom Out (-)">
                                    <i class="icon-minus"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-tree-ctrl" id="btnZoomReset" title="Reset Zoom (100%)">
                                    <span id="zoomLevel">100%</span>
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-tree-ctrl" id="btnZoomIn" title="Zoom In (+)">
                                    <i class="icon-plus"></i>
                                </button>
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm btn-tree-ctrl" id="btnFitScreen" title="Fit Entire Tree to Screen">
                                <i class="icon-size-actual mr-1 me-1"></i> Fit
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm btn-tree-ctrl" id="btnCenterTree" title="Center Root User">
                                <i class="icon-target mr-1 me-1"></i> Center
                            </button>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-light text-muted small border px-2 py-1 shadow-sm">
                                <i class="icon-cursor-move mr-1 me-1"></i> Drag / Swipe to explore
                            </span>
                        </div>
                    </div>

                    {!! Form::hidden('tree_number', request()->number ?? 1) !!}
                    
                    <div class="tree-scroll-container" id="treeScrollContainer">
                        <div class="tree-viewport" id="treeViewport">
                            <div id="tree">
                                <!-- Tree will be loaded here via Ajax -->
                            </div>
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
        var currentZoom = 1.0;

        function applyZoom() {
            $('#treeViewport').css({
                'transform': 'scale(' + currentZoom + ')',
                'transform-origin': 'top center'
            });
            $('#zoomLevel').text(Math.round(currentZoom * 100) + '%');
        }

        function centerTree() {
            var container = document.getElementById('treeScrollContainer');
            if (container && container.scrollWidth > container.clientWidth) {
                container.scrollTo({
                    left: (container.scrollWidth - container.clientWidth) / 2,
                    behavior: 'smooth'
                });
            }
        }

        function fitTreeToScreen() {
            var $container = $('#treeScrollContainer');
            var containerWidth = $container.width();
            var treeBaseWidth = 960;
            if (containerWidth < treeBaseWidth) {
                var fitZoom = Math.min(1.0, Math.max(0.32, (containerWidth - 24) / treeBaseWidth));
                // Toggle between fit and 100%
                if (Math.abs(currentZoom - fitZoom) < 0.05) {
                    currentZoom = 1.0;
                } else {
                    currentZoom = fitZoom;
                }
            } else {
                currentZoom = 1.0;
            }
            applyZoom();
            setTimeout(centerTree, 150);
        }

        $(document).ready(function(){
            getTree(`{{ auth()->guard('member')->user()->member_id }}`);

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
                    }, 1000);
                }
            });

            // Zoom In / Out / Reset
            $('#btnZoomIn').on('click', function(){
                currentZoom = Math.min(1.6, Math.round((currentZoom + 0.15) * 100) / 100);
                applyZoom();
            });

            $('#btnZoomOut').on('click', function(){
                currentZoom = Math.max(0.35, Math.round((currentZoom - 0.15) * 100) / 100);
                applyZoom();
            });

            $('#btnZoomReset').on('click', function(){
                currentZoom = 1.0;
                applyZoom();
                centerTree();
            });

            $('#btnFitScreen').on('click', function(){
                fitTreeToScreen();
            });

            $('#btnCenterTree').on('click', function(){
                centerTree();
            });

            // Drag-to-scroll on desktop mouse
            var isDown = false;
            var startX, scrollLeft;
            var $slider = $('#treeScrollContainer');

            $slider.on('mousedown', function(e) {
                if ($(e.target).closest('a, button, img').length) return;
                isDown = true;
                $slider.addClass('grabbing');
                startX = e.pageX - $slider.offset().left;
                scrollLeft = $slider.scrollLeft();
            });

            $(document).on('mouseup', function() {
                if (isDown) {
                    isDown = false;
                    $slider.removeClass('grabbing');
                }
            });

            $slider.on('mousemove', function(e) {
                if (!isDown) return;
                e.preventDefault();
                var x = e.pageX - $slider.offset().left;
                var walk = (x - startX) * 1.5;
                $slider.scrollLeft(scrollLeft - walk);
            });
        });
    </script>
@endsection
