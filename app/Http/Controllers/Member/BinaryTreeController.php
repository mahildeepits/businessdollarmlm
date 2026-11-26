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
        $green_left = ($user->leftChild != null) ? $user->leftChild->paidUnpaidChilds(1)->count() : 0;
        $green_right = ($user->rightChild != null) ? $user->rightChild->paidUnpaidChilds(1)->count() : 0;
        $red_left = ($user->leftChild != null) ? $user->leftChild->paidUnpaidChilds(0)->count() : 0;
        $red_right = ($user->rightChild != null) ? $user->rightChild->paidUnpaidChilds(0)->count() : 0;
        return view('binary-tree.index', compact('green_left', 'green_right', 'red_left', 'red_right'));
    }

    public function tree(Request $request, $number){
        $loggedInUser = \Auth::guard('member')->user();
        $number = $number ?? 1;

        $username = User::with(['position_rel' => function($query) use ($number){
            return $query->where(['tree_id' => $number]);
        }]);

        if ($request->has('username') && !empty($request->username)) {
            $username = $username->where(['member_id' => $request->username])->first();
        } else {
            $username = $username->where(['member_id' => $loggedInUser->member_id])->first();
        }

        // Security check: restrict viewing to users in downline only (unless Company or Admin)
        if ($username != null && $loggedInUser->member_id != 'Company' && $loggedInUser->role != 1) {
            if (!in_array($loggedInUser->id, $username->parentStringArray())) {
                $username = User::with(['position_rel' => function($query) use ($number){
                    return $query->where(['tree_id' => $number]);
                }])->where(['member_id' => $loggedInUser->member_id])->first();
            }
        }

        if (!$username) {
            $username = User::with(['position_rel' => function($query) use ($number){
                return $query->where(['tree_id' => $number]);
            }])->where(['member_id' => $loggedInUser->member_id])->first();
        }

        // Upward navigation logic
        if ($request->has('username') && !empty($request->username)) {
            $currentPos = Position::where(['user_id' => $username->member_id, 'tree_id' => 1])->first();
            if ($currentPos != null) {
                if ($username->member_id == $currentPos->parent_id ||
                    $currentPos->parent_id == 'Company' || 
                    strtoupper($request->username) == strtoupper($loggedInUser->member_id) || 
                    $loggedInUser->member_id == $username->member_id) {
                    $previousUser = false;
                } else {
                    $previousUser = $currentPos->parent_id;
                }
            } else {
                $previousUser = false;
            }
        } else {
            $previousUser = false;
        }

        return view('binary-tree.tree', ['username' => $username, 'previousUser' => $previousUser]);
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

    public function downline(){
        $user = \Auth::guard('member')->user()->member_id;
        $leftUsers = Position::findPosition($user, 'left');
        $rightUsers = Position::findPosition($user, 'right');
        $childs = getSponsoredChilds([$user]);
        return view('binary-tree.downline', compact('leftUsers', 'rightUsers', 'childs'));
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
        $level = 1;

        while ($level <= 10 && !empty($levelIds)) {
            $currentLevelUsers = User::with(['latestUserAgentCategory.agentCategory'])
                ->whereIn('sponsor_id', $levelIds)
                ->get();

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
            'position' => 'required|in:left,right',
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
        $position = $request->position ?? 'left';
        $data['password'] = \Hash::make($request->password);
        $data['enc_password'] = \Crypt::encrypt($request->password);
        $data['is_paid'] = 0;
        $data['user_icon'] = 'userunpaid.png';
        $data['member_id'] = $adminSettings->id_prefix . str_pad($userSeries->series, 5, 0, STR_PAD_LEFT);
        $data['parent_leg'] = $position;
        $additionalInfo = $request->only('education','tech_education','language','skills','experiences','inspirations');
        try {
            $user = User::create($data);
            if($user){
                $additionalInfo['user_id'] = $user->id;
                $userSeries->series = $userSeries->series + 1;
                $userSeries->save();

                // Binary Placement
                $placementDetails = [
                    'sponsor' => $request->sponsor_id,
                    'position' => $position,
                    'parent_id' => $request->parent_id ?? null,
                ];
                $parentId = $authController->putPositions($user, $placementDetails);
                $user->parent_id = $parentId;
                $user->parent_leg = $position;
                $user->save();

                $parentMember = User::where('member_id', $parentId)->first();
                if ($parentMember) {
                    if ($position == 'left') {
                        $parentMember->leftChild()->associate($user);
                    } else {
                        $parentMember->rightChild()->associate($user);
                    }
                    $parentMember->save();
                    $authController->updateParentCounts($user);
                }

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
