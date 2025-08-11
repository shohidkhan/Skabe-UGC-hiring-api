<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\UGCProfile;
use App\Notifications\PaymentNotication;
use App\Notifications\PaymentNotification;
use App\Traits\ApiResponse;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }



    public function orderService(Request $request){

      $validator = Validator::make($request->all(), [
            'due_date' => 'required|date|after_or_equal:today',
            'revisions' => 'required',
            'buyout_id' => 'nullable|exists:buyouts,id',
            'video_type_id' => 'required|exists:video_types,id',
            'video_type_length_id' => 'nullable|exists:video_type_lengths,id',
            'video_quantity_id' => 'required|exists:video_quantities,id',
            'extra_video_length_id' => 'nullable|exists:extra_video_lengths,id',
            'ugc_creator_id' => 'required|exists:u_g_c_profiles,id',
            'price' => 'required|numeric',
            'success_redirect_url' => 'required|url',
            'cancel_redirect_url' => 'required|url',

        ], [
            'due_date.required' => 'The due date is required.',
            'due_date.after_or_equal' => 'The due date must be today or a future date.',
            'revisions.required' => 'Please select a revision.',
            'video_type_id.required' => 'Video type is required.',
            'video_type_id.exists' => 'Selected video type does not exist.',
            'video_quantity_id.required' => 'Please specify the video quantity.',
            'ugc_creator_id.required' => 'You must select a UGC creator.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a number.',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),422);
        }


        try{
        $user =  auth()->user();
        $companyProfile  =  CompanyProfile::whereUserId($user->id)->first();
        if(!$companyProfile){
            return $this->error([],'Please complete your profile before order a service.',422);
        }
        // return $companyProfile;

        $ugcCreatorId  = $request->ugc_creator_id;
        $ugcCreator =  UGCProfile::with('user')->find($ugcCreatorId);
        if($ugcCreator->stripe_account_status !== 'Enabled') {
            return $this->error([],'This creator is not available for order.',422);
        }
        $ugcCreatorName  =  $ugcCreator->user->first_name  ." ".$ugcCreator->user->last_name;
        // return $ugcCreatorName;
        $platformFee = round(($request->price * 0.20));
        // return $platformFee;
        $ultimateServiceFee =  $request->price - $platformFee;

        $checkoutSession = Session::create([
                'payment_method_types' => ['card'],
                'line_items'           => [[
                    'price_data' => [
                        'currency'     => 'eur',
                        'unit_amount'  => $request->price * 100,
                        'product_data' => [
                            'name' => $ugcCreatorName,
                        ],
                    ],
                    'quantity'   => 1,
                ]],
                'customer_email'       => $user->email,
                'mode'                 => 'payment',
                'success_url' => $request->get('success_redirect_url'),
                'cancel_url'  => $request->get('cancel_redirect_url'),
                'payment_intent_data' => [
                    // Optional: you can still add application_fee_amount if you want Stripe to deduct fee automatically later on transfer, or handle manually in payout
                ],
                // 'payment_intent_data'  => [
                //     'capture_method'         => 'manual',
                //     'application_fee_amount' => $platformFee * 100,
                //     'transfer_data'          => [
                //         'destination' => $ugcCreator->stripe_account_id,
                //     ],
                // ],
                'metadata' => [
                    'ugc_creator_id' => $ugcCreatorId,
                    'company_id'    => $companyProfile->id,
                    // 'video_length_id'    => $request->video_length_id,
                    // 'video_file_id'    => $request->video_file_id,
                    'revisions'    => $request->revisions,
                    'buyout_id'    => $request->buyout_id,
                    'video_type_id'    => $request->video_type_id,
                    'video_type_length_id'    => $request->video_type_length_id,
                    'video_quantity_id'    => $request->video_quantity_id,
                    'extra_video_length_id'    => $request->extra_video_length_id,
                    'platform_fee' => $platformFee,
                    'ugc_fee' => $ultimateServiceFee,
                    'total_fee' => $request->price,
                    'due_date'         => $request->due_date,

                ],
            ]);



            // return $checkoutSession->payment_intent;


        return $this->success($checkoutSession->url, 'Checkout session created successfully.', 201);
        }catch(Exception $e){
            return $this->error([],$e->getMessage(),500);
        }
    }

    // public function checkoutSuccess(Request $request)  {
    //     if (! $request->query('session_id')) {
    //         return $this->error([], 'Session ID not found.', 200);
    //     }
    //     DB::beginTransaction();
    //     try{
    //         $sessionId = $request->query('session_id');
    //         $checkoutSession = Session::retrieve($sessionId);
    //         $metadata = $checkoutSession->metadata;
    //         $success_redirect_url = $metadata->success_redirect_url ?? '';
    //         $due_date  = $metadata->due_date;
    //         // $video_file_id  = $metadata->video_file_id;
    //         // $video_length_id  = $metadata->video_length_id;
    //         $order_id =   time();


    //         $order = Order::create([
    //             'order_id' => $order_id,
    //             'due_date' => $due_date,
    //             'ugc_creator_id' => $metadata->ugc_creator_id,
    //             // 'video_file_id' => $video_file_id,
    //             // 'video_length_id' => $video_length_id,
    //             'company_id' => $metadata->company_id,
    //             'extra_video_length_id' => $metadata->extra_video_length_id,
    //             'video_quantity_id' => $metadata->video_quantity_id,
    //             'video_type_length_id' => $metadata->video_type_length_id,
    //             'video_type_id' => $metadata->video_type_id,
    //             'buyout_id' => $metadata->buyout_id,
    //             'revisions' => $metadata->revisions,
    //             'price' => $metadata->total_fee,
    //             'payment_status' => 'paid',
    //             'status' => 'in progress',
    //         ]);

    //         Transaction::create([
    //             'order_id' => $order->id,
    //             'ugc_creator_id' => $metadata->ugc_creator_id,
    //             'platform_fee' => $metadata->platform_fee,
    //             'ugc_fee' => $metadata->ugc_fee,
    //             'total_fee' => $metadata->total_fee,
    //         ]);

    //         $ugcCreator = UGCProfile::with('user')->find($metadata->ugc_creator_id);
    //         $company = CompanyProfile::with('user')->find($metadata->company_id);
    //         $ugcCreator->user->notify(new PaymentNotification($ugcCreator,$company,$metadata->ugc_fee));
    //         DB::commit();
    //         return redirect($success_redirect_url);
    //     }catch(Exception $e){
    //         DB::rollBack();
    //         return $this->error([],$e->getMessage(),500);
    //     }
    // }
}
