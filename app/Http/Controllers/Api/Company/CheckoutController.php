<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\UGCProfile;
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



    public function orderService(Request $request,$id){

        // return 'ok';
        $validator =  Validator::make($request->all(),[
            'due_date' => 'required|date|after_or_equal:today',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),422);
        }



        try{
            $company =  auth()->user();
        // return
        $service =  Product::find($id);
        $companyProfile  =  CompanyProfile::where('user_id',$company->id)->first();

        if(!$companyProfile){
            return $this->error([],'Please complete your profile before order a service.',422);
        }

        // return $companyProfile;

        if(!$service){
            return $this->error([],'Service not found',422);
        }
        $ugcCreatorId  = $service->ugc_creator_id;
        $ugcCreator =  UGCProfile::with('user')->find($ugcCreatorId);
        $ugcCreatorName  =  $ugcCreator->user->first_name  ." ".$ugcCreator->user->last_name;
        // return $ugcCreatorName;
        $platformFee = round(($service->price * 0.20));
        // return $platformFee;
        $ultimateServiceFee =  $service->price - $platformFee;

        $checkoutSession = Session::create([
                'payment_method_types' => ['card'],
                'line_items'           => [[
                    'price_data' => [
                        'currency'     => 'usd',
                        'unit_amount'  => $service->price * 100,
                        'product_data' => [
                            'name' => $ugcCreatorName,
                        ],
                    ],
                    'quantity'   => 1,
                ]],
                'customer_email'       => $company->email,
                'mode'                 => 'payment',
                'success_url'          => route('checkout.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'           => route('checkout.cancel') . '?redirect_url=' . $request->get('cancel_redirect_url'),
                'payment_intent_data'  => [
                    'application_fee_amount' => $platformFee * 100,
                    'transfer_data'          => [
                        'destination' => $ugcCreator->stripe_account_id,
                    ],
                ],
                'metadata' => [
                    'ugc_creator_id' => $ugcCreatorId,
                    'company_id'    => $companyProfile->id,
                    'platform_fee' => $platformFee,
                    'ugc_fee' => $ultimateServiceFee,
                    'product_id'      => $id,
                    'price' => $service->price,
                    'total_fee' => $service->price,
                    'due_date'         => $request->due_date,
                    'success_redirect_url' => $request->get('success_redirect_url'),
                    'cancel_redirect_url'  => $request->get('cancel_redirect_url'),
                ],
            ]);
        return $this->success($checkoutSession->url, 'Checkout session created successfully.', 201);
        }catch(Exception $e){
            return $this->error([],$e->getMessage(),500);
        }
    }

    public function checkoutSuccess(Request $request)  {
        if (! $request->query('session_id')) {
            return $this->error([], 'Session ID not found.', 200);
        }
        DB::beginTransaction();
        try{
            $sessionId = $request->query('session_id');
            $checkoutSession = Session::retrieve($sessionId);
            $metadata = $checkoutSession->metadata;
            $success_redirect_url = $metadata->success_redirect_url ?? '';
            $due_date  = $metadata->due_date;
            $order_id =   time();
            $order = Order::create([
                'order_id' => $order_id,
                'due_date' => $due_date,
                'ugc_creator_id' => $metadata->ugc_creator_id,
                'company_id' => $metadata->company_id,
                'product_id' => $metadata->product_id,
                'price' => $metadata->price,
                'payment_status' => 'paid',
                'status' => 'in progress',
            ]);

            Transaction::create([
                'order_id' => $order->id,
                'ugc_creator_id' => $metadata->ugc_creator_id,
                'platform_fee' => $metadata->platform_fee,
                'ugc_fee' => $metadata->ugc_fee,
                'total_fee' => $metadata->total_fee,
            ]);
            DB::commit();
            return redirect($success_redirect_url);
        }catch(Exception $e){
            DB::rollBack();
            return $this->error([],$e->getMessage(),500);
        }
    }
}
