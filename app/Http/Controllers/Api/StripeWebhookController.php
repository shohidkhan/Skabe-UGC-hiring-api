<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

        }

        return response('Webhook handled', 200);
    }
}
