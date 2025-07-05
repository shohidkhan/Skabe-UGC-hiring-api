<?php

namespace App\Services;

use App\Models\UGCProfile;
use Stripe\StripeClient;

class StripeService
{
    protected $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createOrRetrieveAccount(UGCProfile $ugcProfile)
    {
        if ($ugcProfile->stripe_account_id) {
            return $ugcProfile->stripe_account_id;
        }

        $account = $this->stripe->accounts->create([
            'type' => 'express',
            'capabilities' => [
                // 'card_payments' => ['requested' => true],
                'transfers' => ['requested' => true],
            ],
        ]);

        $ugcProfile->fill([
            'stripe_account_id' => $account->id,
            'stripe_account_status' => 'Pending',
        ])->save();

        return $account->id;
    }

    public function generateAccountLink(UGCProfile $ugcProfile, $stripeAccountId, $success_redirect_url, $cancel_redirect_url)
    {
        $accountLink = $this->stripe->accountLinks->create([
            'account' => $stripeAccountId,
            'refresh_url' => route('connect.cancel').'?id='.$stripeAccountId.'&userId='.$ugcProfile->id.'&success_redirect_url='.$success_redirect_url.'&cancel_redirect_url='.$cancel_redirect_url,
            'return_url' => route('connect.success').'?id='.$stripeAccountId.'&userId='.$ugcProfile->id.'&success_redirect_url='.$success_redirect_url.'&cancel_redirect_url='.$cancel_redirect_url,
            'type' => 'account_onboarding',
        ]);

        return $accountLink;
    }

    public function checkAndUpdateAccountStatus(UGCProfile $ugcProfile, $stripeAccountId, $successUrl, $cancelUrl)
    {
        $account = $this->stripe->accounts->retrieve($stripeAccountId);
        // return $ugcProfile;
        if (! $account->details_submitted || ! $account->payouts_enabled) {
            $ugcProfile->stripe_account_status  = 'Rejected';
            return redirect()->away($cancelUrl);
        }

        // dd($ugcProfile);

        $ugcProfile->stripe_account_status  = 'Enabled';

        $ugcProfile->save();
        // return $ugcProfile;

        return redirect($successUrl);
    }

    public function regenerateAccountLink(UGCProfile $ugcProfile, $stripeAccountId, $successUrl, $cancelUrl)
    {
        return $this->generateAccountLink($ugcProfile, $stripeAccountId, $successUrl, $cancelUrl)->url;
    }
}
