<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    use ApiResponse;

    public function index(){
        $user = auth()->user();
        $company =  CompanyProfile::where('user_id',$user->id)->first();
        $orders  = Order::with('ugcCreator','ugcCreator.user','videoFile','videoLength','revision','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->where('company_id',$company->id)->get();

        if($orders->isEmpty()){
            return $this->error([],'Not found data.',200);
        }
        return $this->success($orders, 'All orders data');
    }
    public function orderDetails($id){
        $order = Order::with('ugcCreator','ugcCreator.user','videoFile','videoLength','revision','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->find($id);

        if(!$order){
            return $this->error([],'Not found data.',200);
        }

        return $this->success($order, ' orders Details ');
    }


    public function storeReview(Request $request){
        $validator = Validator::make($request->all(),[
            'ugc_creator_id' => 'required|exists:u_g_c_profiles,id',
            'rating' => 'required|numeric|max:5|min:1',
            'review' => 'required|string'
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),200);
        }

        $user = auth()->user();
        $company =  CompanyProfile::where('user_id',$user->id)->first();
        if(!$company){
            return $this->error([],'Please complete your profile before gives a review.',404);
        }
        $order =  Order::where('company_id',$company->id)->exists();
        if(!$order){
            return $this->error([],'You can not give a review until purchase a service',400);
        }

        $orderFromCreator  =  Order::where('company_id',$company->id)->where('ugc_creator_id',$request->ugc_creator_id)->exists();
        if(!$orderFromCreator){
            return $this->error([],'You can not give a review until purchase a service from this creator.',400);
        }

        $review  =  Review::create([
            'ugc_creator_id' => $request->ugc_creator_id,
            'company_id' => $company->id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return $this->success($review,'Review submitted successfully.',201);
    }
}
