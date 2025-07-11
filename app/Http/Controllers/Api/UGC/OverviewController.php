<?php

namespace App\Http\Controllers\Api\UGC;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\UGCProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class OverviewController extends Controller
{
    use ApiResponse;

    public function index(){
        $user =  auth()->user();
        $ugcProfile =  UGCProfile::where('user_id', $user->id)->first();
        $totalProjects  = Order::where('ugc_creator_id',$ugcProfile->id)->count();
        $totalInprogressProjects  = Order::where('ugc_creator_id',$ugcProfile->id)->where('status','in progress')->count();


        $data  =[
            ['totalProjects' => $totalProjects,],
           [ 'totalInprogressProjects' => $totalInprogressProjects,],
           [ 'profilesViews' => $ugcProfile->views,]
        ];

        return $this->success($data, " Overview data.",200);
    }
}
