<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use ApiResponse;

    public function index(){
        $user = auth()->user();
        $company =  CompanyProfile::where('user_id',$user->id)->first();
        $orders  = Order::with('company','product')->where('company_id',$company->id)->get();

        if($orders->isEmpty()){
            return $this->error([],'Not found data.',404);
        }
        return $this->success($orders, 'All orders data');
    }
    public function orderDetails($id){
        $order = Order::with('company','product')->find($id);

        if(!$order){
            return $this->error([],'Not found data.',404);
        }
        return $this->success($order, ' orders Details ');
    }
}
