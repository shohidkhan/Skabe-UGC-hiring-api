<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\UGCProfile;
use App\Notifications\PaymentNotification;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class StripeWebhookController extends Controller
{
    use ApiResponse;

    public function handleWebhook(Request $request){

        $webHookSecret = config('services.stripe.webhook_secret');

        $payload=$request->getContent();
        $signature_header=$request->server('HTTP_STRIPE_SIGNATURE');

        try{
           $event=Webhook::constructEvent($payload,$signature_header,$webHookSecret);
        }catch(Exception $e){
            Log::error('Stripe Webhook error: ' . $e->getMessage());
            return response('Invalid signature', 400);
        }
         Log::info('Stripe Webhook event received:', ['type' => $event->type, 'payload' => $event]);

        if( $event->type == 'checkout.session.completed'){
            $session=$event->data->object;
            Log::info('Checkout Session Completed:', ['session' => $session]);
            $paymentIntent=$session->payment_intent;

            $metaData = $session->metadata;

            // return $metaData;

            $order_id =   time();
            $due_date  = $metaData->due_date;

            $order = Order::create([
                'order_id' => $order_id,
                'due_date' => $due_date,
                'ugc_creator_id' => $metaData->ugc_creator_id,
                // 'video_file_id' => $video_file_id,
                // 'video_length_id' => $video_length_id,
                'company_id' => $metaData->company_id,
                'extra_video_length_id' => $metaData->extra_video_length_id,
                'video_quantity_id' => $metaData->video_quantity_id,
                'video_type_length_id' => $metaData->video_type_length_id,
                'video_type_id' => $metaData->video_type_id,
                'buyout_id' => $metaData->buyout_id,
                'revisions' => $metaData->revisions,
                'price' => $metaData->total_fee,
                'payment_intent_id' => $paymentIntent,
                'payment_status' => 'paid',
                'status' => 'pending',
            ]);

            Transaction::create([
                'order_id' => $order->id,
                'ugc_creator_id' => $metaData->ugc_creator_id,
                'platform_fee' => $metaData->platform_fee,
                'ugc_fee' => $metaData->ugc_fee,
                'total_fee' => $metaData->total_fee,
            ]);

            $ugcCreator = UGCProfile::with('user')->find($metaData->ugc_creator_id);
            $company = CompanyProfile::with('user')->find($metaData->company_id);
            $ugcCreator->user->notify(new PaymentNotification($ugcCreator,$company,$metaData->ugc_fee));
        }

        return response('Webhook handled', 200);
    }
}
