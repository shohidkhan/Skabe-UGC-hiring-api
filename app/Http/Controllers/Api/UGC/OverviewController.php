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
        if(!$ugcProfile){
            return $this->error([],'UGC profile not found.',201);
        }
        $totalProjects  = Order::where('ugc_creator_id',$ugcProfile->id)->count();
        $totalInprogressProjects  = Order::where('ugc_creator_id',$ugcProfile->id)->where('status','in progress')->count();

        $notifications = $user->notifications()
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'type' => class_basename($notification->type),
                        'data' => $notification->data,
                        'read_at' => $notification->read_at,
                        'created_at' => $notification->created_at->diffForHumans(),
                    ];
                });
        // return $notifications;
        $data =[
            'totalProjects' => $totalProjects,
            'totalInprogressProjects' => $totalInprogressProjects,
            'profilesViews' => $ugcProfile->views,
            'notifications' => $notifications,
        ];

        return $this->success($data, " Overview data.",200);
    }
}
