@php
    $auth_member_id = authUser('member')->member_id;
@endphp
<div class="jOrgChart">
    @if ($previousUser != false)
        <p style="text-align:center;cursor:pointer;">
            <img src="{{ asset('images/up.png') }}" style="margin:auto" id="up-link" class="load-tree"
                 data-id="{{ $previousUser }}" onclick="getTree('{{ $previousUser }}')">
        </p>
    @endif
    <div id="TreeView_ContainerDiv_0" align="center">
        <div id="TreeView_ContainerDiv_0_Inner" align="center">
            <div class="user1" style="background-color: white;" id="Tree0_1">
                <a href="javascript:void(0)">
                    <div class="con">
                        @if ($username->position_rel->status == 1)
                            <img src="{{ asset('images/'.$username->user_icon) }}" class="user-img load-tree"
                                 data-left="{{ $username->left_count }}"
                                 onclick="getTree('{{ $username->member_id }}');"
                                 data-right="{{ $username->right_count }}"
                                 data-id="{{ $username->member_id }}" data-name="{{ $username->name }}"
                                 data-joindate="{{ $username->created_at->format('d-m-Y h:i A') }}"
                                 data-left_sv="{{ $username?->left_sv }}"
                                 data-right_sv="{{ $username?->right_sv }}"
                                 data-my_sv="{{ $username?->my_sv ?? 0 }}"
                                 data-kit="{{ $username->kit_name }}" data-deposit="{{ number_format($username->getTotalDeposits(), 2) }}"
                                 data-total_sv="{{ $username->total_sv }}"
                                 data-sponsor="{{ $username->sponsor->name ?? 'Company' }}" />
                        @else
                            <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                 data-left="{{ $username->left_count }}"
                                 onclick="getTree('{{ $username->member_id }}');"
                                 onclick="getTree('{{ $username->member_id }}');"
                                 data-right="{{ $username->right_count }}"
                                 data-id="{{ $username->member_id }}" data-name="{{ $username->name }}"
                                 data-joindate="{{ $username->created_at->format('d-m-Y h:i A') }}"
                                 data-left_sv="{{ $username?->left_sv }}"
                                 data-right_sv="{{ $username?->right_sv }}"
                                 data-my_sv="{{ $username?->my_sv ?? 0 }}"
                                 data-kit="{{ $username->kit_name }}" data-deposit="{{ number_format($username->getTotalDeposits(), 2) }}"
                                 data-total_sv="{{ $username->total_sv }}"
                                 data-sponsor="{{ $username->sponsor->name ?? 'Company' }}" />
                        @endif
                        <div class="line down"></div>
                        <div class="username text-nowrap">
                            <b>{{ $username->member_id }}</b>
                            <p>{{ $username->name }}</p>
                        </div>
                        <div class="line down"></div>
                    </div>
                    <table>
                        <tbody>
                        <tr>
                            <td class="line left">&nbsp;</td>
                            <td class="line right top">&nbsp;</td>
                            <td class="line left top">&nbsp;</td>
                            <td class="line right">&nbsp;</td>
                        </tr>
                        </tbody>
                    </table>
                </a>
                <div class="user1" style="background-color: white;" id="Tree0_2">
                    <a href="javascript:void(0)"></a>
                    <a href="javascript:void(0)">
                        @php
                            $username11 = get_user_by_position($username->member_id, 'left');
                        @endphp
                        <div class="con">
                            @if ($username11 == false)
                                <img src="{{ asset('images/unnamed.png') }}"
                                    onclick="handleEmptyNode('left','{{ @$username->member_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                     title="" />
                            @else
                                @if ($username11->status == 1)
                                    <img src="{{ asset('images/'.$username11->user->user_icon) }}" class="user-img load-tree"
                                         data-left="{{ $username11->user->left_count }}"
                                         data-right="{{ $username11->user->right_count }}" title=""
                                         onclick="getTree('{{ $username11->user_id }}');"
                                         data-id="{{ $username11->user_id }}"
                                         data-name="{{ $username11->user->name }}"
                                         data-sponsor="{{ $username11->user->sponsor_id }}"
                                         data-joindate="{{ $username11->user->created_at->format('d-m-Y h:i A') }}"
                                         data-left_sv="{{ $username11->user?->left_sv }}"
                                         data-right_sv="{{ $username11->user?->right_sv }}"
                                         data-my_sv="{{ $username11->user?->my_sv ?? 0 }}"
                                         data-kit="{{ $username11->user->kit_name }}" data-deposit="{{ number_format($username11->user->getTotalDeposits(), 2) }}"
                                         data-sponsor="{{ $username11->user->name ?? '' }}"
                                         data-total_sv="{{ $username11->user->total_sv }}" />
                                @else
                                    <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                         data-left="{{ $username11->user->left_count }}"
                                         data-right="{{ $username11->user->right_count }}" title=""
                                         onclick="getTree('{{ $username11->user_id }}');"
                                         data-id="{{ $username11->user_id }}"
                                         data-name="{{ $username11->user->name }}"
                                         data-sponsor="{{ $username11->user->sponsor_id }}"
                                         data-joindate="{{ $username11->user->created_at->format('d-m-Y h:i A') }}"
                                         data-left_sv="{{ $username11->user?->left_sv }}"
                                         data-right_sv="{{ $username11->user?->right_sv }}"
                                         data-my_sv="{{ $username11->user?->my_sv ?? 0 }}"
                                         data-kit="{{ $username11->user->kit_name }}" data-deposit="{{ number_format($username11->user->getTotalDeposits(), 2) }}"
                                         data-sponsor="{{ $username11->user->name ?? '' }}"
                                         data-total_sv="{{ $username11->user->total_sv }}" />
                                @endif
                            @endif
                            <div class="line down"></div>
                            <div class="username">
                                @if ($username11 == false)
                                    Blank
                                @else
                                    {{ $username11->user_id }}
                                    <p>{{ ucwords($username11->user->name) }}</p>
                                @endif
                            </div>
                            <div class="line down"></div>
                        </div>
                        <table>
                            <tbody>
                            <tr>
                                <td class="line left">&nbsp;</td>
                                <td class="line right top">&nbsp;</td>
                                <td class="line left top">&nbsp;</td>
                                <td class="line right">&nbsp;</td>
                            </tr>
                            </tbody>
                        </table>
                    </a>

                    <div class="user1" style="background-color: white;" id="Tree0_3">
                        <a href="javascript:void(0)"></a>
                        <a href="javascript:void(0)">
                            @php
                                $username111 = get_user_by_position(@$username11->user_id, 'left');
                            @endphp
                            <div class="con">
                                @if ($username111 == false)
                                    <img src="{{ asset('images/unnamed.png') }}"
                                         onclick="handleEmptyNode('left','{{  @$username11->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                         title="" />
                                @else
                                    @if ($username111->status == 1)
                                        <img src="{{ asset('images/'.$username111->user->user_icon) }}" class="user-img load-tree"
                                             data-left="{{ $username111->user->left_count }}"
                                             data-right="{{ $username111->user->right_count }}" title=""
                                             onclick="getTree('{{ $username111->user_id }}');"
                                             data-id="{{ $username111->user_id }}"
                                             data-name="{{ $username111->user->name }}"
                                             data-sponsor="{{ $username111->user->sponsor_id }}"
                                             data-joindate="{{ $username111->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username111->user?->left_sv }}"
                                             data-right_sv="{{ $username111->user?->right_sv }}"
                                             data-my_sv="{{ $username111->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username111->user->kit_name }}" data-deposit="{{ number_format($username111->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username111->user->name ?? '' }}"
                                             data-total_sv="{{ $username111->user->total_sv }}" />
                                    @else
                                        <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                             data-left="{{ $username111->user->left_count }}"
                                             data-right="{{ $username111->user->right_count }}" title=""
                                             onclick="getTree('{{ $username111->user_id }}');"
                                             data-id="{{ $username111->user_id }}"
                                             data-name="{{ $username111->user->name }}"
                                             data-sponsor="{{ $username111->user->sponsor_id }}"
                                             data-joindate="{{ $username111->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username111->user?->left_sv }}"
                                             data-right_sv="{{ $username111->user?->right_sv }}"
                                             data-my_sv="{{ $username111->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username111->user->kit_name }}" data-deposit="{{ number_format($username111->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username111->user->name ?? '' }}"
                                             data-total_sv="{{ $username111->user->total_sv }}" />
                                    @endif
                                @endif
                                <div class="line down"></div>
                                <div class="username">
                                    @if ($username111 == false)
                                        Blank
                                    @else
                                        {{ $username111->user_id }}
                                        <p>{{ ucwords($username111->user->name) }}</p>
                                    @endif
                                </div>
                                <div class="line down"></div>
                            </div>
                            <table>
                                <tbody>
                                <tr>
                                    <td class="line left">&nbsp;</td>
                                    <td class="line right top">&nbsp;</td>
                                    <td class="line left top">&nbsp;</td>
                                    <td class="line right">&nbsp;</td>
                                </tr>
                                </tbody>
                            </table>
                        </a>
                        <div class="user1" style="background-color: white;" id="Tree0_10">
                            <a href="javascript:void(0)"></a>
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1111 = get_user_by_position(@$username111->user_id, 'left');
                                    @endphp
                                    @if ($username1111 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                             onclick="handleEmptyNode('left','{{  @$username111->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" title="" />
                                    @else
                                        <img src="{{ asset('images/'.$username1111->user->user_icon) }}" class="user-img load-tree"
                                             data-left="{{ $username1111->user->left_count }}"
                                             data-right="{{ $username1111->user->right_count }}" title=""
                                             data-id="{{ $username1111->user_id }}"
                                             onclick="getTree('{{ $username1111->user_id }}');"
                                             data-name="{{ $username1111->user->name }}"
                                             data-sponsor="{{ $username1111->user->sponsor_id }}"
                                             data-joindate="{{ $username1111->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username1111->user?->left_sv }}"
                                             data-right_sv="{{ $username1111->user?->right_sv }}"
                                             data-my_sv="{{ $username1111->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username1111->user->kit_name }}" data-deposit="{{ number_format($username1111->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username1111->user->name ?? '' }}"
                                             data-total_sv="{{ $username1111->user->total_sv }}" />
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1111 == false)
                                        Blank
                                    @else
                                        {{ $username1111->user_id }}
                                        <p>{{ ucwords($username1111->user->name) }}</p>
                                    @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="user1" style="background-color: white;" id="Tree0_11">
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1112 = get_user_by_position(@$username111->user_id, 'right');
                                    @endphp
                                    @if ($username1112 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                                onclick="handleEmptyNode('right','{{ @$username111->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" />
                                    @else
                                        @if ($username1112->status == 1)
                                            <img src="{{ asset('images/'.$username1112->user->user_icon) }}" class="user-img load-tree"
                                                 data-left="{{ $username1112->user->left_count }}"
                                                 data-right="{{ $username1112->user->right_count }}" title=""
                                                 data-id="{{ $username1112->user_id }}"
                                                 data-name="{{ $username1112->user->name }}"
                                                 onclick="getTree('{{ $username1112->user_id }}');"
                                                 data-sponsor="{{ $username1112->user->sponsor_id }}"
                                                 data-joindate="{{ $username1112->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1112->user?->left_sv }}"
                                                 data-right_sv="{{ $username1112->user?->right_sv }}"
                                                 data-my_sv="{{ $username1112->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1112->user->kit_name }}" data-deposit="{{ number_format($username1112->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1112->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1112->user->total_sv }}" />
                                        @else
                                            <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                                 data-left="{{ $username1112->user->left_count }}"
                                                 data-right="{{ $username1112->user->right_count }}" title=""
                                                 data-id="{{ $username1112->user_id }}"
                                                 onclick="getTree('{{ $username1112->user_id }}');"
                                                 data-name="{{ $username1112->user->name }}"
                                                 data-sponsor="{{ $username1112->user->sponsor_id }}"
                                                 data-joindate="{{ $username1112->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1112->user?->left_sv }}"
                                                 data-right_sv="{{ $username1112->user?->right_sv }}"
                                                 data-my_sv="{{ $username1112->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1112->user->kit_name }}" data-deposit="{{ number_format($username1112->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1112->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1112->user->total_sv }}"/>
                                        @endif
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1112 == false)
                                            Blank
                                        @else
                                            {{ $username1112->user_id }}
                                            <p>{{ ucwords($username1112->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="user1" style="background-color: white;" id="Tree0_4">
                        <a href="javascript:void(0)">
                            @php
                                $username112 = get_user_by_position(@$username11->user_id, 'right');
                            @endphp
                            <div class="con">
                                @if ($username112 == false)
                                    <img src="{{ asset('images/unnamed.png') }}"
                                         onclick="handleEmptyNode('right','{{   @$username11->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                         title="" />
                                @else
                                    @if ($username112->status == 1)
                                        <img src="{{ asset('images/'.$username112->user->user_icon) }}" class="user-img load-tree"
                                             onclick="getTree('{{ $username112->user_id }}');" title=""
                                             data-left="{{ $username112->user->left_count }}"
                                             data-id="{{ $username112->user_id }}"
                                             data-name="{{ $username112->user->name }}"
                                             data-sponsor="{{ $username112->user->sponsor_id }}"
                                             data-joindate="{{ $username112->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username112->user?->left_sv }}"
                                             data-right_sv="{{ $username112->user?->right_sv }}"
                                             data-my_sv="{{ $username112->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username112->user->kit_name }}" data-deposit="{{ number_format($username112->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username112->user->name ?? '' }}"
                                             data-total_sv="{{ $username112->user->total_sv }}" />
                                    @else
                                        <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                             onclick="getTree('{{ $username112->user_id }}');" title=""
                                             data-left="{{ $username112->user->left_count }}"
                                             data-id="{{ $username112->user_id }}"
                                             data-name="{{ $username112->user->name }}"
                                             data-sponsor="{{ $username112->user->sponsor_id }}"
                                             data-joindate="{{ $username112->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username112->user?->left_sv }}"
                                             data-right_sv="{{ $username112->user?->right_sv }}"
                                             data-my_sv="{{ $username112->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username112->user->kit_name }}" data-deposit="{{ number_format($username112->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username112->user->name ?? '' }}"
                                             data-total_sv="{{ $username112->user->total_sv }}" />
                                    @endif
                                @endif
                                <div class="line down"></div>
                                <div class="username">
                                    @if ($username112 == false)
                                        Blank
                                    @else
                                        {{ $username112->user_id }}
                                        <p>{{ ucwords($username112->user->name) }}</p>
                                    @endif
                                </div>
                                <div class="line down"></div>
                            </div>
                            <table>
                                <tbody>
                                <tr>
                                    <td class="line left">&nbsp;</td>
                                    <td class="line right top">&nbsp;</td>
                                    <td class="line left top">&nbsp;</td>
                                    <td class="line right">&nbsp;</td>
                                </tr>
                                </tbody>
                            </table>
                        </a>
                        <div class="user1" style="background-color: white;" id="Tree0_12">
                            <a href="javascript:void(0)"></a>
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1121 = get_user_by_position(@$username112->user_id, 'left');
                                    @endphp
                                    @if ($username1121 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                             onclick="handleEmptyNode('left','{{  @$username112->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" title="" />
                                    @else
                                        <img src="{{ asset('images/'.$username1121->user->user_icon) }}" class="user-img load-tree"
                                             data-left="{{ $username1121->user->left_count }}"
                                             data-right="{{ $username1121->user->right_count }}" title=""
                                             data-id="{{ $username1121->user_id }}"
                                             onclick="getTree('{{ $username1121->user_id }}');"
                                             data-name="{{ $username1121->user->name }}"
                                             data-sponsor="{{ $username1121->user->sponsor_id }}"
                                             data-joindate="{{ $username1121->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username1121->user?->left_sv }}"
                                             data-right_sv="{{ $username1121->user?->right_sv }}"
                                             data-my_sv="{{ $username1121->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username1121->user->kit_name }}" data-deposit="{{ number_format($username1121->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username1121->user->name ?? '' }}"
                                             data-total_sv="{{ $username1121->user->total_sv }}" />
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1121 == false)
                                            Blank
                                        @else
                                            {{ $username1121->user_id }}
                                            <p>{{ ucwords($username1121->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="user1" style="background-color: white;" id="Tree0_13">
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1122 = get_user_by_position(@$username112->user_id, 'right');
                                    @endphp
                                    @if ($username1122 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                                onclick="handleEmptyNode('right','{{ @$username112->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" />
                                    @else
                                        @if ($username1122->status == 1)
                                            <img src="{{ asset('images/'.$username1122->user->user_icon) }}" class="user-img load-tree"
                                                 data-left="{{ $username1122->user->left_count }}"
                                                 data-right="{{ $username1122->user->right_count }}" title=""
                                                 data-id="{{ $username1122->user_id }}"
                                                 data-name="{{ $username1122->user->name }}"
                                                 onclick="getTree('{{ $username1122->user_id }}');"
                                                 data-sponsor="{{ $username1122->user->sponsor_id }}"
                                                 data-joindate="{{ $username1122->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1122->user?->left_sv }}"
                                                 data-right_sv="{{ $username1122->user?->right_sv }}"
                                                 data-my_sv="{{ $username1122->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1122->user->kit_name }}" data-deposit="{{ number_format($username1122->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1122->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1122->user->total_sv }}" />
                                        @else
                                            <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                                 data-left="{{ $username1122->user->left_count }}"
                                                 data-right="{{ $username1122->user->right_count }}" title=""
                                                 data-id="{{ $username1122->user_id }}"
                                                 onclick="getTree('{{ $username1122->user_id }}');"
                                                 data-name="{{ $username1122->user->name }}"
                                                 data-sponsor="{{ $username1122->user->sponsor_id }}"
                                                 data-joindate="{{ $username1122->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1122->user?->left_sv }}"
                                                 data-right_sv="{{ $username1122->user?->right_sv }}"
                                                 data-my_sv="{{ $username1122->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1122->user->kit_name }}" data-deposit="{{ number_format($username1122->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1122->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1122->user->total_sv }}"/>
                                        @endif
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1122 == false)
                                            Blank
                                        @else
                                            {{ $username1122->user_id }}
                                            <p>{{ ucwords($username1122->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="user1" style="background-color: white;" id="Tree0_5">
                    <a href="javascript:void(0)">
                        <div class="con">
                            @php
                                $username12 = get_user_by_position($username->member_id, 'right');
                            @endphp
                            @if ($username12 == false)
                                <img src="{{ asset('images/unnamed.png') }}"
                                     onclick="handleEmptyNode('right','{{  $username->member_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                     title="" />
                            @else
                                @if ($username12->status == 1)
                                    <img src="{{ asset('images/'.$username12->user->user_icon) }}" class="user-img load-tree"
                                         data-left="{{ $username12->user->left_count }}"
                                         data-right="{{ $username12->user->right_count }}" title=""
                                         data-id="{{ $username12->user_id }}"
                                         onclick="getTree('{{ $username12->user_id }}');"
                                         data-name="{{ $username12->user->name }}"
                                         data-sponsor="{{ $username12->user->sponsor_id }}"
                                         data-joindate="{{ $username12->user->created_at->format('d-m-Y h:i A') }}"
                                         data-left_sv="{{ $username12->user?->left_sv }}"
                                         data-right_sv="{{ $username12->user?->right_sv }}"
                                         data-my_sv="{{ $username12->user?->my_sv ?? 0 }}"
                                         data-kit="{{ $username12->user->kit_name }}" data-deposit="{{ number_format($username12->user->getTotalDeposits(), 2) }}"
                                         data-sponsor="{{ $username12->user->name ?? '' }}"
                                         data-total_sv="{{ $username12->user->total_sv }}"  />
                                @else
                                    <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                         data-left="{{ $username12->user->left_count }}"
                                         data-right="{{ $username12->user->right_count }}" title=""
                                         data-id="{{ $username12->user_id }}"
                                         onclick="getTree('{{ $username12->user_id }}');"
                                         data-name="{{ $username12->user->name }}"
                                         data-sponsor="{{ $username12->user->sponsor_id }}"
                                         data-joindate="{{ $username12->user->created_at->format('d-m-Y h:i A') }}"
                                         data-left_sv="{{ $username12->user?->left_sv }}"
                                         data-right_sv="{{ $username12->user?->right_sv }}"
                                         data-my_sv="{{ $username12->user?->my_sv ?? 0 }}"
                                         data-kit="{{ $username12->user->kit_name }}" data-deposit="{{ number_format($username12->user->getTotalDeposits(), 2) }}"
                                         data-sponsor="{{ $username12->user->name ?? '' }}"
                                         data-total_sv="{{ $username12->user->total_sv }}" />
                                @endif
                            @endif
                            <div class="line down"></div>
                            <div class="username">
                                @if ($username12 == false)
                                    Blank
                                @else
                                    {{ $username12->user_id }}
                                    <p>{{ ucwords($username12->user->name) }}</p>
                                @endif
                            </div>
                            <div class="line down"></div>
                        </div>
                        <table>
                            <tbody>
                            <tr>
                                <td class="line left">&nbsp;</td>
                                <td class="line right top">&nbsp;</td>
                                <td class="line left top">&nbsp;</td>
                                <td class="line right">&nbsp;</td>
                            </tr>
                            </tbody>
                        </table>
                    </a>
                    <div class="user1" style="background-color: white;" id="Tree0_6">
                        <a href="javascript:void(0)"></a>
                        <a href="javascript:void(0)">
                            <div class="con">
                                @php
                                    $username121 = get_user_by_position(@$username12->user_id, 'left');
                                @endphp
                                @if ($username121 == false)
                                    <img src="{{ asset('images/unnamed.png') }}"
                                         onclick="handleEmptyNode('left','{{  @$username12->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                         title="" title="" />
                                @else
                                    <img src="{{ asset('images/'.$username121->user->user_icon) }}" class="user-img load-tree"
                                         data-left="{{ $username121->user->left_count }}"
                                         data-right="{{ $username121->user->right_count }}" title=""
                                         data-id="{{ $username121->user_id }}"
                                         onclick="getTree('{{ $username121->user_id }}');"
                                         data-name="{{ $username121->user->name }}"
                                         data-sponsor="{{ $username121->user->sponsor_id }}"
                                         data-joindate="{{ $username121->user->created_at->format('d-m-Y h:i A') }}"
                                         data-left_sv="{{ $username121->user?->left_sv }}"
                                         data-right_sv="{{ $username121->user?->right_sv }}"
                                         data-my_sv="{{ $username121->user?->my_sv ?? 0 }}"
                                         data-kit="{{ $username121->user->kit_name }}" data-deposit="{{ number_format($username121->user->getTotalDeposits(), 2) }}"
                                         data-sponsor="{{ $username121->user->name ?? '' }}"
                                         data-total_sv="{{ $username121->user->total_sv }}" />
                                @endif
                                <div class="line down"></div>
                                <div class="username">
                                    @if ($username121 == false)
                                        Blank
                                    @else
                                        {{ $username121->user_id }}
                                        <p>{{ ucwords($username121->user->name) }}</p>
                                    @endif
                                </div>
                                <div class="line down"></div>
                            </div>
                            <table>
                                <tbody>
                                <tr>
                                    <td class="line left">&nbsp;</td>
                                    <td class="line right top">&nbsp;</td>
                                    <td class="line left top">&nbsp;</td>
                                    <td class="line right">&nbsp;</td>
                                </tr>
                                </tbody>
                            </table>
                        </a>
                        <div class="user1" style="background-color: white;" id="Tree0_14">
                            <a href="javascript:void(0)"></a>
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1211 = get_user_by_position(@$username121->user_id, 'left');
                                    @endphp
                                    @if ($username1211 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                             onclick="handleEmptyNode('left','{{  @$username121->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" title="" />
                                    @else
                                        <img src="{{ asset('images/'.$username1211->user->user_icon) }}" class="user-img load-tree"
                                             data-left="{{ $username1211->user->left_count }}"
                                             data-right="{{ $username1211->user->right_count }}" title=""
                                             data-id="{{ $username1211->user_id }}"
                                             onclick="getTree('{{ $username1211->user_id }}');"
                                             data-name="{{ $username1211->user->name }}"
                                             data-sponsor="{{ $username1211->user->sponsor_id }}"
                                             data-joindate="{{ $username1211->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username1211->user?->left_sv }}"
                                             data-right_sv="{{ $username1211->user?->right_sv }}"
                                             data-my_sv="{{ $username1211->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username1211->user->kit_name }}" data-deposit="{{ number_format($username1211->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username1211->user->name ?? '' }}"
                                             data-total_sv="{{ $username1211->user->total_sv }}" />
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1211 == false)
                                            Blank
                                        @else
                                            {{ $username1211->user_id }}
                                            <p>{{ ucwords($username1211->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="user1" style="background-color: white;" id="Tree0_15">
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1212 = get_user_by_position(@$username121->user_id, 'right');
                                    @endphp
                                    @if ($username1212 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                                onclick="handleEmptyNode('right','{{ @$username121->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" />
                                    @else
                                        @if ($username1212->status == 1)
                                            <img src="{{ asset('images/'.$username1212->user->user_icon) }}" class="user-img load-tree"
                                                 data-left="{{ $username1212->user->left_count }}"
                                                 data-right="{{ $username1212->user->right_count }}" title=""
                                                 data-id="{{ $username1212->user_id }}"
                                                 data-name="{{ $username1212->user->name }}"
                                                 onclick="getTree('{{ $username1212->user_id }}');"
                                                 data-sponsor="{{ $username1212->user->sponsor_id }}"
                                                 data-joindate="{{ $username1212->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1212->user?->left_sv }}"
                                                 data-right_sv="{{ $username1212->user?->right_sv }}"
                                                 data-my_sv="{{ $username1212->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1212->user->kit_name }}" data-deposit="{{ number_format($username1212->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1212->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1212->user->total_sv }}" />
                                        @else
                                            <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                                 data-left="{{ $username1212->user->left_count }}"
                                                 data-right="{{ $username1212->user->right_count }}" title=""
                                                 data-id="{{ $username1212->user_id }}"
                                                 onclick="getTree('{{ $username1212->user_id }}');"
                                                 data-name="{{ $username1212->user->name }}"
                                                 data-sponsor="{{ $username1212->user->sponsor_id }}"
                                                 data-joindate="{{ $username1212->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1212->user?->left_sv }}"
                                                 data-right_sv="{{ $username1212->user?->right_sv }}"
                                                 data-my_sv="{{ $username1212->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1212->user->kit_name }}" data-deposit="{{ number_format($username1212->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1212->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1212->user->total_sv }}"/>
                                        @endif
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1212 == false)
                                            Blank
                                        @else
                                            {{ $username1212->user_id }}
                                            <p>{{ ucwords($username1212->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="user1" style="background-color: white;" id="Tree0_7">
                        <a href="javascript:void(0)">
                            <div class="con">
                                @php
                                    $username122 = get_user_by_position(@$username12->user_id, 'right');
                                @endphp
                                @if ($username122 == false)
                                    <img src="{{ asset('images/unnamed.png') }}"
                                            onclick="handleEmptyNode('right','{{ @$username12->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                         title="" />
                                @else
                                    @if ($username122->status == 1)
                                        <img src="{{ asset('images/'.$username122->user->user_icon) }}" class="user-img load-tree"
                                             data-left="{{ $username122->user->left_count }}"
                                             data-right="{{ $username122->user->right_count }}" title=""
                                             data-id="{{ $username122->user_id }}"
                                             data-name="{{ $username122->user->name }}"
                                             onclick="getTree('{{ $username122->user_id }}');"
                                             data-sponsor="{{ $username122->user->sponsor_id }}"
                                             data-joindate="{{ $username122->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username122->user?->left_sv }}"
                                             data-right_sv="{{ $username122->user?->right_sv }}"
                                             data-my_sv="{{ $username122->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username122->user->kit_name }}" data-deposit="{{ number_format($username122->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username122->user->name ?? '' }}"
                                             data-total_sv="{{ $username122->user->total_sv }}" />
                                    @else
                                        <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                             data-left="{{ $username122->user->left_count }}"
                                             data-right="{{ $username122->user->right_count }}" title=""
                                             data-id="{{ $username122->user_id }}"
                                             onclick="getTree('{{ $username122->user_id }}');"
                                             data-name="{{ $username122->user->name }}"
                                             data-sponsor="{{ $username122->user->sponsor_id }}"
                                             data-joindate="{{ $username122->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username122->user?->left_sv }}"
                                             data-right_sv="{{ $username122->user?->right_sv }}"
                                             data-my_sv="{{ $username122->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username122->user->kit_name }}" data-deposit="{{ number_format($username122->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username122->user->name ?? '' }}"
                                             data-total_sv="{{ $username122->user->total_sv }}"/>
                                    @endif
                                @endif
                                <div class="line down"></div>
                                <div class="username">
                                    @if ($username122 == false)
                                        Blank
                                    @else
                                        {{ $username122->user_id }}
                                        <p>{{ ucwords($username122->user->name) }}</p>
                                    @endif
                                </div>
                                <div class="line down"></div>
                            </div>
                            <table>
                                <tbody>
                                <tr>
                                    <td class="line left">&nbsp;</td>
                                    <td class="line right top">&nbsp;</td>
                                    <td class="line left top">&nbsp;</td>
                                    <td class="line right">&nbsp;</td>
                                </tr>
                                </tbody>
                            </table>
                        </a>
                        <div class="user1" style="background-color: white;" id="Tree0_16">
                            <a href="javascript:void(0)"></a>
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1221 = get_user_by_position(@$username122->user_id, 'left');
                                    @endphp
                                    @if ($username1221 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                             onclick="handleEmptyNode('left','{{  @$username122->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" title="" />
                                    @else
                                        <img src="{{ asset('images/'.$username1221->user->user_icon) }}" class="user-img load-tree"
                                             data-left="{{ $username1221->user->left_count }}"
                                             data-right="{{ $username1221->user->right_count }}" title=""
                                             data-id="{{ $username1221->user_id }}"
                                             onclick="getTree('{{ $username1221->user_id }}');"
                                             data-name="{{ $username1221->user->name }}"
                                             data-sponsor="{{ $username1221->user->sponsor_id }}"
                                             data-joindate="{{ $username1221->user->created_at->format('d-m-Y h:i A') }}"
                                             data-left_sv="{{ $username1221->user?->left_sv }}"
                                             data-right_sv="{{ $username1221->user?->right_sv }}"
                                             data-my_sv="{{ $username1221->user?->my_sv ?? 0 }}"
                                             data-kit="{{ $username1221->user->kit_name }}" data-deposit="{{ number_format($username1221->user->getTotalDeposits(), 2) }}"
                                             data-sponsor="{{ $username1221->user->name ?? '' }}"
                                             data-total_sv="{{ $username1221->user->total_sv }}" />
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1221 == false)
                                            Blank
                                        @else
                                            {{ $username1221->user_id }}
                                            <p>{{ ucwords($username1221->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="user1" style="background-color: white;" id="Tree0_17">
                            <a href="javascript:void(0)">
                                <div class="con">
                                    @php
                                        $username1222 = get_user_by_position(@$username122->user_id, 'right');
                                    @endphp
                                    @if ($username1222 == false)
                                        <img src="{{ asset('images/unnamed.png') }}"
                                                onclick="handleEmptyNode('right','{{ @$username122->user_id }}', '{{ auth()->guard('member')->user()->member_id }}','{{ route('register') }}')"
                                             title="" />
                                    @else
                                        @if ($username1222->status == 1)
                                            <img src="{{ asset('images/'.$username1222->user->user_icon) }}" class="user-img load-tree"
                                                 data-left="{{ $username1222->user->left_count }}"
                                                 data-right="{{ $username1222->user->right_count }}" title=""
                                                 data-id="{{ $username1222->user_id }}"
                                                 data-name="{{ $username1222->user->name }}"
                                                 onclick="getTree('{{ $username1222->user_id }}');"
                                                 data-sponsor="{{ $username1222->user->sponsor_id }}"
                                                 data-joindate="{{ $username1222->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1222->user?->left_sv }}"
                                                 data-right_sv="{{ $username1222->user?->right_sv }}"
                                                 data-my_sv="{{ $username1222->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1222->user->kit_name }}" data-deposit="{{ number_format($username1222->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1222->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1222->user->total_sv }}" />
                                        @else
                                            <img src="{{ asset('images/userunpaid.png') }}" class="user-img load-tree"
                                                 data-left="{{ $username1222->user->left_count }}"
                                                 data-right="{{ $username1222->user->right_count }}" title=""
                                                 data-id="{{ $username1222->user_id }}"
                                                 onclick="getTree('{{ $username1222->user_id }}');"
                                                 data-name="{{ $username1222->user->name }}"
                                                 data-sponsor="{{ $username1222->user->sponsor_id }}"
                                                 data-joindate="{{ $username1222->user->created_at->format('d-m-Y h:i A') }}"
                                                 data-left_sv="{{ $username1222->user?->left_sv }}"
                                                 data-right_sv="{{ $username1222->user?->right_sv }}"
                                                 data-my_sv="{{ $username1222->user?->my_sv ?? 0 }}"
                                                 data-kit="{{ $username1222->user->kit_name }}" data-deposit="{{ number_format($username1222->user->getTotalDeposits(), 2) }}"
                                                 data-sponsor="{{ $username1222->user->name ?? '' }}"
                                                 data-total_sv="{{ $username1222->user->total_sv }}"/>
                                        @endif
                                    @endif
                                    <div class="line down"></div>
                                    <div class="username">
                                        @if ($username1222 == false)
                                            Blank
                                        @else
                                            {{ $username1222->user_id }}
                                            <p>{{ ucwords($username1222->user->name) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="tooltip_div" style="display: none;">
    <div id="user_1" class="tooltip_div" style="background: #ffffff; border: 1px solid #dee2e6; border-radius: 8px; padding: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); min-width: 200px;">
        <div class="img_bg text-center pb-2 border-bottom">
            <span class="span_username badge bg-dark text-white px-2 py-1" style="font-size: 13px;"></span>
            <div class="sponsor-details font-weight-bold text-primary mt-1" style="font-size: 13px;"></div>
        </div>
        <div class="tooltip_details mt-2">
            <table class="tooltip_table table-sm text-left w-100" style="font-size: 12px; color: #333;">
                <tbody>
                    <tr>
                        <td style="padding: 2px 4px;"><b>Sponsor:</b></td>
                        <td style="padding: 2px 4px;"><span class="sponsor"></span></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px;"><b>Joined:</b></td>
                        <td style="padding: 2px 4px;"><span class="user_join_date"></span></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px;"><b>Package:</b></td>
                        <td style="padding: 2px 4px;"><span class="joining_kit badge bg-success text-white"></span></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px;"><b>Deposit:</b></td>
                        <td style="padding: 2px 4px;"><span class="deposit_amount text-success font-weight-bold"></span></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px;"><b>Left Team:</b></td>
                        <td style="padding: 2px 4px;"><span class="left_count badge bg-info text-white"></span></td>
                    </tr>
                    <tr>
                        <td style="padding: 2px 4px;"><b>Right Team:</b></td>
                        <td style="padding: 2px 4px;"><span class="right_count badge bg-info text-white"></span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>