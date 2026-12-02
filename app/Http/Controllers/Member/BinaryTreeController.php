<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\AdminCharge;
use App\Models\UserSeries;
use App\Models\UserAdditionalInfo;
use App\Helpers\RewardHelper;

class BinaryTreeController extends Controller
{
    public function index($treeId = 1){
        $user = \Auth::guard('member')->user();
        $totalDirects = $user->allChildMembers()->count();
        $paidDirects = $user->allChildMembers()->where('is_paid', 1)->count();
        $unlockedLevels = min(10, $paidDirects);
        $totalTeam = $user->total_users_count;

        return view('binary-tree.index', compact('totalDirects', 'paidDirects', 'unlockedLevels', 'totalTeam'));
    }

    public function tree(Request $request, $number = 1){
        $loggedInUser = \Auth::guard('member')->user();
        $number = $number ?? 1;

        $requestedUsername = trim((string) $request->input('username', ''));
        $targetUsername = $requestedUsername !== '' ? $requestedUsername : $loggedInUser->member_id;
        $searchNotice = null;

        $relations = [
            'latestUserAgentCategory.agentCategory',
            'allChildMembers.latestUserAgentCategory.agentCategory',
            'allChildMembers.allChildMembers',
        ];

        $currentUser = User::with($relations)->where('member_id', $targetUsername)->first();

        if ($requestedUsername !== '' && !$currentUser) {
            $searchNotice = "Member ID '{$requestedUsername}' was not found.";
        }

        // Build sponsor chain from currentUser up to loggedInUser (or root) for security & breadcrumbs
        $buildSponsorChain = function ($target) use ($loggedInUser) {
            $chain = [];
            $visited = [];
            $cursor = $target;
            $isAdminOrCompany = (in_array(strtolower($loggedInUser->member_id), ['company', 'admin']) || $loggedInUser->role == 1);
            $foundLoggedIn = ($target->id == $loggedInUser->id);

            while ($cursor && !isset($visited[$cursor->id])) {
                $visited[$cursor->id] = true;
                array_unshift($chain, $cursor);
                if ($cursor->id == $loggedInUser->id) {
                    $foundLoggedIn = true;
                    break;
                }
                if (empty($cursor->sponsor_id) || in_array(strtolower($cursor->sponsor_id), ['company', 'admin'])) {
                    break;
                }
                $cursor = User::where('member_id', $cursor->sponsor_id)->first();
            }

            return [
                'authorized' => ($foundLoggedIn || $isAdminOrCompany),
                'chain'      => $chain,
            ];
        };

        $breadcrumbs = [];
        $currentDepth = 0;

        if ($currentUser) {
            $trail = $buildSponsorChain($currentUser);
            if (!$trail['authorized']) {
                $searchNotice = "Member '{$currentUser->member_id}' is not in your downline network.";
                $currentUser = null;
            } else {
                $chain = $trail['chain'];
                $currentDepth = max(0, count($chain) - 1);
                foreach ($chain as $idx => $node) {
                    $breadcrumbs[] = [
                        'member_id'  => $node->member_id,
                        'name'       => $node->name,
                        'is_current' => ($node->id == $currentUser->id),
                    ];
                }
            }
        }

        if (!$currentUser) {
            $currentUser = User::with($relations)->where('member_id', $loggedInUser->member_id)->first();
            $currentDepth = 0;
            $breadcrumbs = [[
                'member_id'  => $loggedInUser->member_id,
                'name'       => $loggedInUser->name,
                'is_current' => true,
            ]];
        }

        // Determine upward navigation (previous sponsor in hierarchy)
        $previousUser = false;
        if ($currentUser->member_id != $loggedInUser->member_id && !empty($currentUser->sponsor_id) && !in_array(strtolower($currentUser->sponsor_id), ['company', 'admin'])) {
            $previousUser = $currentUser->sponsor_id;
        }

        // Direct referrals of current focus user
        $children = $currentUser->allChildMembers;

        return view('binary-tree.tree', [
            'username'     => $currentUser,
            'children'     => $children,
            'previousUser' => $previousUser,
            'breadcrumbs'  => $breadcrumbs,
            'loggedInUser' => $loggedInUser,
            'currentDepth' => $currentDepth,
            'searchNotice' => $searchNotice,
        ]);
    }

    public function updateLeftRightCount(){
        $positions = Position::where(['tree_id'=>1])->where('parent_id','!=','Company')->get();
        foreach($positions as $key => $user){
            $sponsor = $user->parent_id;
            $position = $user->position;
            while($sponsor != 'Company'){
                $userParent = User::with(['position_rel'])->where(['member_id'=>$sponsor])->first();
                if($position == 'left'){
                    $userParent->left_count = $userParent->left_count + 1;
                    $userParent->save();
                }else{
                    $userParent->right_count = $userParent->right_count + 1;
                    $userParent->save();
                }
                $sponsor = $userParent->position_rel->parent_id;
                $position = $userParent->position_rel->position;
                if($sponsor == 'SSB00001' && $position == 'right'){
                    dd($userParent,$user,$sponsor,$position);
                }
            }
        }
    }


    public function myDirects(){
        $directs = User::with(['latestUserAgentCategory.agentCategory', 'unifiedTransactions'])
            ->whereSponsorId(\Auth::guard('member')->user()->member_id)
            ->get();
        return view('binary-tree.directs',compact('directs'));
    }

    public function downline(Request $request){
        $authMemberId = \Auth::guard('member')->user()->member_id;
        $selectedLevel = $request->get('level', 'all');

        $downline = collect();
        $levelCounts = [];
        $levelIds = [$authMemberId];
        $visited = [$authMemberId => true];
        $level = 1;

        while ($level <= 10 && !empty($levelIds)) {
            $currentLevelUsers = User::with(['latestUserAgentCategory.agentCategory', 'allChildMembers'])
                ->whereIn('sponsor_id', $levelIds)
                ->get()
                ->filter(function ($u) use (&$visited) {
                    if (isset($visited[$u->member_id])) {
                        return false;
                    }
                    $visited[$u->member_id] = true;
                    return true;
                })
                ->values();

            if ($currentLevelUsers->isEmpty()) {
                break;
            }

            $levelCounts[$level] = $currentLevelUsers->count();

            foreach ($currentLevelUsers as $user) {
                $downline->push((object)[
                    'level' => $level,
                    'user'  => $user,
                ]);
            }

            $levelIds = $currentLevelUsers->pluck('member_id')->toArray();
            $level++;
        }

        $filteredDownline = $downline;
        if ($selectedLevel !== 'all' && is_numeric($selectedLevel)) {
            $filteredDownline = $downline->where('level', (int)$selectedLevel);
        }

        return view('binary-tree.downline', compact('downline', 'filteredDownline', 'levelCounts', 'selectedLevel'));
    }

    public function downlineBusiness(Request $request){
        $authMemberId = \Auth::guard('member')->user()->member_id;
        $filter = $request->get('filter', 'till_date');

        $allowedFilters = ['till_date', 'this_month', 'today'];
        if (!in_array($filter, $allowedFilters)) {
            $filter = 'till_date';
        }

        $downline = collect();
        $levelIds = [$authMemberId];
        $visited = [$authMemberId => true];
        $level = 1;

        while ($level <= 10 && !empty($levelIds)) {
            $currentLevelUsers = User::with(['latestUserAgentCategory.agentCategory'])
                ->whereIn('sponsor_id', $levelIds)
                ->get()
                ->filter(function ($u) use (&$visited) {
                    if (isset($visited[$u->member_id])) {
                        return false;
                    }
                    $visited[$u->member_id] = true;
                    return true;
                })
                ->values();

            if ($currentLevelUsers->isEmpty()) {
                break;
            }

            foreach ($currentLevelUsers as $user) {
                $downline->push([
                    'level' => $level,
                    'user' => $user,
                ]);
            }

            $levelIds = $currentLevelUsers->pluck('member_id')->toArray();
            $level++;
        }

        $userIds = $downline->pluck('user.id')->filter()->unique()->toArray();

        $transactionsQuery = \App\Models\UnifiedTransaction::whereIn('user_id', $userIds)
            ->where(function ($query) {
                $query->whereIn('category', ['Daily ROI Income', 'Daily Profit Income'])
                      ->orWhere('category', 'like', 'Level % Income')
                      ->orWhere('category', 'Team Profit Income');
            })
            ->whereIn('status', ['Completed', 'success']);

        if ($filter === 'this_month') {
            $transactionsQuery->whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year);
        } elseif ($filter === 'today') {
            $transactionsQuery->whereDate('created_at', now()->toDateString());
        }

        $groupedTransactions = $transactionsQuery->get()->groupBy('user_id');

        $report = $downline->map(function ($item) use ($groupedTransactions) {
            $user = $item['user'];
            $userTransactions = $groupedTransactions->get($user->id, collect());

            $roiIncome = $userTransactions->whereIn('category', ['Daily ROI Income', 'Daily Profit Income'])->sum('amount');
            $ibIncome = $userTransactions->where('category', 'like', 'Level % Income')->sum('amount')
                      + $userTransactions->where('category', 'Team Profit Income')->sum('amount');

            return (object) [
                'level' => $item['level'],
                'user' => $user,
                'roi_income' => round($roiIncome, 2),
                'ib_income' => round($ibIncome, 2),
                'total_income' => round($roiIncome + $ibIncome, 2),
            ];
        });

        return view('binary-tree.downline-business', compact('report', 'filter'));
    }
    public function usersByRole(Request $request){
        $role_id = $request->role_id ?? null;
        $role = Role::find($role_id);
        $users = [];
        if($role != null){
            $parentLevel = ($role->level - 1);
            $users = User::whereNotNull('parent_id')->whereHas('userRole',function($subQuery)use($parentLevel){
                return $subQuery->where('level',$parentLevel);
            })->get()->pluck('member_id','member_id')->toArray();
        }
        return view('admin.roles.parent-users',compact('users'));
    }
    public function addMember(){
        if(auth()->guard('member')->user()->userRole->for_admin == 1){
            return view('binary-tree.user-form');
        }
        abort(403,"You does'nt have permission");
    }
    public function storeMember(Request $request){
        $adminSettings = AdminCharge::first();
        $userSeries = UserSeries::first();
        $authController = new AuthController;
        $request->validate([
            'role' => 'required',
            'sponsor_id' => 'required',
            'name' => 'required',
            'password' => 'required',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'required|numeric',
            'education' => 'required',
            'tech_education' => 'required',
            'language' => 'required',
            'skills' => 'required',
            'experiences' => 'required',
            'inspirations' => 'required',
        ]);
        $data = $request->only('role','sponsor_id','name','email','mobile');
        $data['password'] = \Hash::make($request->password);
        $data['enc_password'] = \Crypt::encrypt($request->password);
        $data['is_paid'] = 0;
        $data['user_icon'] = 'userunpaid.png';
        $data['member_id'] = $adminSettings->id_prefix . str_pad($userSeries->series, 5, 0, STR_PAD_LEFT);
        $data['parent_id'] = $request->sponsor_id;
        $data['parent_leg'] = null;
        $additionalInfo = $request->only('education','tech_education','language','skills','experiences','inspirations');
        try {
            $user = User::create($data);
            if($user){
                $additionalInfo['user_id'] = $user->id;
                $userSeries->series = $userSeries->series + 1;
                $userSeries->save();

                $authController->updateParentString($user);
                UserAdditionalInfo::create($additionalInfo);
                return ['status' => true,'message' => 'Member Added Successfully'];
            }
            throw new Exception("Error Processing Request", 1);

        } catch (\Throwable $th) {
            return ['status' => false,'message' => $th->getMessage()];
        }

    }
    public function replaceTree(Request $request){
        if($request->isMethod('post')){
            $request->validate([
                'parent_id' => 'required',
                'user_id' => 'required',
            ],[
                'parent_id.required' => 'This field is required',
                'user_id.required' => 'This field is required',
            ]);
            $parent_user = User::where('member_id',$request->parent_id)->first();
            if($parent_user == null){
                return back()->withErrors(['parent_id'=>'Parent user not found'])->withInput();
            }
            $user = User::where('member_id',$request->user_id)->first();
            if($user == null){
                return back()->withErrors(['user_id'=>'Replace user not found'])->withInput();
            }
            if($user->sponsor_id != 'Company' && $user->sponsor_id != 'company'){
                return back()->withErrors(['user_id'=>'This user tree can`t be replaced'])->withInput();
            }
            changeTree($parent_user,$user);
            \Session::flash('success','Success|Tree Replaced successfully!');
            return back();
        }
        return view('binary-tree.replace-tree');
    }
}
