<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusMail;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Mail;
use Stripe\Refund;
use Stripe\Stripe;
use Stripe\Transfer;

class OrderController extends Controller
{
    use ApiResponse;

    public function index(){
        $user = auth()->user();
        $company =  CompanyProfile::where('user_id',$user->id)->first();
        $orders  = Order::with('ugcCreator','ugcCreator.user','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->where('company_id',$company->id)->latest()->get();

        if($orders->isEmpty()){
            return $this->error([],'Not found data.',200);
        }
        return $this->success($orders, 'All orders data');
    }
    public function orderDetails($id){
        $order = Order::with('ugcCreator','ugcCreator.user','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->find($id);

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

    public function changeOrderStatus(Request $request,$id){
        $order = Order::with('company','company.user')->find($id);

        if(!$order){
            return $this->error([],'Order not found.',404);
        }

        if ($order->status === 'canceled' && in_array($request->status, ['canceled', 'completed'])) {
            return $this->error([], 'Order is already canceled.', 400);
        }

        if ($order->status === 'completed' && in_array($request->status, ['completed', 'canceled'])) {
            return $this->error([], 'Order is already completed.', 400);
        }
        // return $order->status;



        Stripe::setApiKey(config('services.stripe.secret'));
        if ($request->status === 'canceled') {

            // Refund to company (the buyer)
            Refund::create([
                'payment_intent' => $order->payment_intent_id,
            ]);

            $order->status = 'canceled';
            $order->save();

            Mail::to($order->company->user->email)->send(new OrderStatusMail($order));

            return $this->success($order, 'Order canceled & money refunded successfully.');
        }

        // ========== ✅ COMPLETED ==========
        if ($request->status === 'completed') {
            // Double-check UGC Creator’s Stripe account exists
            if (empty($order->ugcCreator->stripe_account_id)) {
                return $this->error([], 'UGC Creator has no connected Stripe account.', 400);
            }
            $order->load('ugcCreator','transaction');

            $transferAmount = (int) round($order->transaction->ugc_fee * 100); // convert € to cents
            // return $transferAmount;
            if ($transferAmount < 1) {
                return $this->error([], 'Transfer amount must be at least €0.01', 400);
            }

            // Transfer creator’s share
            Transfer::create([
                'amount'      => (int) $transferAmount,
                'currency'    => 'eur',
                'destination' => $order->ugcCreator->stripe_account_id,
                'metadata'    => [
                    'order_id' => $order->id,
                ],
            ]);

            $order->status = 'completed';
            $order->save();

            Mail::to($order->company->user->email)->send(new OrderStatusMail($order));

            return $this->success($order, 'Order marked as completed & funds transferred.');
        }
    }
}
