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
            $statusFlow = [
                'pending'     => ['pending'], // cannot set pending if already pending
                'accepted'    => ['accepted'], // cannot set accepted if already accepted
                'in progress' => ['in progress'], // cannot set in progress if already in progress
                'canceled'    => ['canceled'], // cannot set canceled if already canceled
                'completed'   => ['completed'], // cannot set completed if already completed
            ];

            if (isset($statusFlow[$request->status]) && in_array($order->status, $statusFlow[$request->status])) {
                return $this->error([], "Order is already {$order->status}.", 400);
            }


            if($request->status == 'accepted'){
                // Stripe::setApiKey(config('services.stripe.secret'));
                $order->status = $request->status;
                $order->save();
                Mail::to($order->company->user->email)->send(new OrderStatusMail($order));
                return $this->success($order, 'Order accepted successfully.');
            }

            if($request->status == 'canceled'){
                Stripe::setApiKey(config('services.stripe.secret'));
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
