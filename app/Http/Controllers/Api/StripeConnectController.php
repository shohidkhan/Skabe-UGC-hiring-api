<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UGCProfile;
use App\Services\StripeService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Stripe\Exception\ApiErrorException;

class StripeConnectController extends Controller
{
    use ApiResponse;

    protected $stripeService;

    public function __construct(StripeService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    public function connect(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'success_redirect_url' => 'required|url',
            'cancel_redirect_url' => 'required|url',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $ugcProfile = UGCProfile::where('user_id', auth()->user()->id)->first();

        if (! $ugcProfile) {
            return $this->error([], 'Please complete your profile before connect your stripe account.', 404);
        }

        // dd($ugcProfile);

        if ($ugcProfile->stripe_account_status == 'Enabled') {
            return $this->error([], 'Your account is already connected.', 409);
        }

        try {
            $stripeAccountId = $this->stripeService->createOrRetrieveAccount($ugcProfile);
            $onBoardingLink = $this->stripeService->generateAccountLink($ugcProfile, $stripeAccountId, $request->success_redirect_url, $request->cancel_redirect_url);

            return $onBoardingLink->url;
        } catch (ApiErrorException $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function success(Request $request)
    {
        // dd($request->get('userId'));
        $ugcProfile = UGCProfile::find( $request->get('userId'));

        // return $request->get('userId');
        if (! $ugcProfile) {
            return $this->error([], 'Please complete your profile before connect your stripe account.', 404);
        }
        // $ugcProfile->stripe_account_status = 'Enabled';

        // return $ugcProfile;

        return $this->stripeService->checkAndUpdateAccountStatus(
            $ugcProfile,
            $request->get('id'),
            $request->get('success_redirect_url'),
            $request->get('cancel_redirect_url')
        );
    }

    public function cancel(Request $request)
    {
        $ugcProfile = UGCProfile::where( $request->get('userId'))->first();
        // dd($ugcProfile);

        if (! $ugcProfile) {
            return $this->error([], 'Please complete your profile before connect your stripe account.', 404);
        }
        $link = $this->stripeService->regenerateAccountLink($ugcProfile, $request->id, $request->get('success_redirect_url'), $request->get('cancel_redirect_url'));

        return redirect($link);
    }
}
