<?php

namespace App\Http\Controllers\Api\UGC;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusMail;
use App\Models\Order;
use App\Models\UGCProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Stripe\PaymentIntent;
use Stripe\Refund;
use Stripe\Stripe;
use Stripe\Transfer;

class OrderController extends Controller
{
    use ApiResponse;

    public function index(Request $request){
        $user = auth()->user();
        $ugcCreator =  UGCProfile::where('user_id',$user->id)->first();
        $query  = Order::query();

        if($request->filled('status')){
            $query = $query->where('status',$request->status);
        }

        if($request->filled('order_id')){
            $query = $query->where('order_id',$request->order_id);
        }

        $orders = $query->with('company','company.user','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->where('ugc_creator_id',$ugcCreator->id)->latest()->get();

        if($orders->isEmpty()){
            return $this->error([],'Not found data.',404);
        }

        return $this->success($orders, 'All orders data');
    }


    public function orderDetails($id){
        $order = Order::with('company','company.user','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->find($id);

        if(!$order){
            return $this->error([],'Not found data.',404);
        }

        return $this->success($order, ' orders Details');
    }

    public function changeOrderStatus(Request $request, $id){
        $order = Order::with('company','company.user','videoQuantity','videoType','extraVideoLength','buyout','videoTypeLength')->find($id);

        if(!$order){
            return $this->error([],'Order not found.',404);
        }

        if(!$request->filled('status')){
            return $this->error([],'Status is required.',400);
        }

            // for pending
            if($request->status == 'pending' && $order->status == 'pending' ){
                return $this->error([],'Order is already in pending.',400);
            }


            // for accepted
            // if(($request->status == 'accepted' || $request->status == 'canceled' ||  $request->status == 'pending') && $order->status == 'accepted' ){
            //     return $this->error([],'Order is already accepted.',400);
            // }


            // for in progress
            if(($request->status  == 'pending' || $request->status  == 'accepted' || $request->status  == 'in progress' || $request->status == 'canceled') && $order->status == 'in progress' ){
                return $this->error([],'Order is already in progress.',400);
            }

            //for canceled
            // if(($request->status  == 'in progress' || $request->status  == 'pending' || $request->status == 'accepted' || $request->status == 'completed' || $request->status == 'canceled') && $order->status == 'canceled' ){
            //     return $this->error([],'Order is already canceled.',400);
            // }

            //for completed
            if(($request->status  == 'in progress' || $request->status  == 'pending' || $request->status == 'accepted' || $request->status == 'canceled' || $request->status == 'completed') && $order->status == 'completed' ){
                return $this->error([],'Order is already completed.',400);
            }


            if($request->status == 'accepted'){
                // Stripe::setApiKey(config('services.stripe.secret'));

                // $order->load('ugcCreator','transaction');
                //  Transfer::create([
                //     'amount' => (int) $order->transaction->ugc_fee*100,
                //     'currency' => 'eur',
                //     'destination' => $order->ugcCreator->stripe_account_id,
                //     'description' => 'Payout for Order #' . $order->id,
                // ]);

                // $intent = PaymentIntent::retrieve($order->payment_intent_id);
                // $intent->capture();

                $order->status = $request->status;
                $order->save();
                Mail::to($order->company->user->email)->send(new OrderStatusMail($order));
                return $this->success($order, 'Order accepted successfully.');
            }

            if($request->status == 'canceled'){
                // Stripe::setApiKey(config('services.stripe.secret'));
                // $intent = PaymentIntent::retrieve($order->payment_intent_id);
                // $intent->cancel();
                if($order->status == 'canceled'){
                    return $this->error([],'Order is already canceled.',400);
                }
                Refund::create([
                    'payment_intent' => $order->payment_intent_id,
                ]);

                $order->status = $request->status;
                $order->save();
                Mail::to($order->company->user->email)->send(new OrderStatusMail($order));
                return $this->success($order, 'Order canceled successfully.');
            }
        $order->status = $request->status;
        $order->save();


        Mail::to($order->company->user->email)->send(new OrderStatusMail($order));

        return $this->success($order, 'Order status updated successfully.');
    }


}
