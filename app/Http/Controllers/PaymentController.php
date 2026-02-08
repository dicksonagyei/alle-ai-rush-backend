<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Spin;
use App\Services\PrizeDeliveryService;
use App\Services\ReferralService;
use App\Services\StripeService;
use Illuminate\Http\Request;
use Stripe\Webhook;

class PaymentController extends Controller
{
    public function createCheckout(Request $request, StripeService $stripe)
    {
        $data = $request->validate([
            'spin_id' => 'nullable|integer|exists:spins,id',
        ]);

        $spin = null;
        if (!empty($data['spin_id'])) {
            $spin = Spin::query()->where('id', $data['spin_id'])
                ->where('user_id', $request->user()->id)
                ->firstOrFail();
        }

        $session = $stripe->createCheckoutSession($request->user(), $spin);
        return response()->json(['url' => $session->url]);
    }

    public function webhook(Request $request, StripeService $stripe, ReferralService $referrals, PrizeDeliveryService $delivery)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $intent = $event->data->object;
            $paymentIntentId = $intent->id;
            $customerId = $intent->customer ?? null;
            $paymentMethodId = $intent->payment_method ?? null;

            $stripe->handlePaymentSucceeded($paymentIntentId, $customerId, $paymentMethodId);

            $payment = Payment::query()->where('payment_intent_id', $paymentIntentId)->first();
            if ($payment) {
                $payment->status = 'succeeded';
                $payment->save();

                if ($payment->spin_id) {
                    $spin = Spin::query()->find($payment->spin_id);
                    if ($spin && $spin->status === 'pending_payment') {
                        $spin->status = 'paid_unclaimed';
                        $spin->payment_id = $payment->id;
                        $spin->save();

                        $spin->load('user');
                        $referrals->handlePaidSpin($spin->user);
                    }
                }
            }
        }

        return response()->json(['received' => true]);
    }
}
