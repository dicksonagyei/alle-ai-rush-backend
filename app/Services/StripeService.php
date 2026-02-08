<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Spin;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\StripeClient;

class StripeService
{
    private StripeClient $client;

    public function __construct()
    {
        $this->client = new StripeClient(config('services.stripe.secret'));
    }

    public function createCheckoutSession(User $user, ?Spin $spin): Session
    {
        $session = $this->client->checkout->sessions->create([
            'mode' => 'payment',
            'success_url' => env('FRONTEND_URL', 'http://localhost:3000').'/spin?success=1',
            'cancel_url' => env('FRONTEND_URL', 'http://localhost:3000').'/spin?canceled=1',
            'customer' => $user->stripe_customer_id,
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Alle-AI February Spin Claim',
                        ],
                        'unit_amount' => 200,
                    ],
                    'quantity' => 1,
                ],
            ],
            'metadata' => [
                'user_id' => (string) $user->id,
                'spin_id' => $spin ? (string) $spin->id : null,
            ],
        ]);

        Payment::query()->create([
            'user_id' => $user->id,
            'payment_intent_id' => $session->payment_intent,
            'amount' => 200,
            'currency' => 'USD',
            'status' => 'requires_payment_method',
            'spin_id' => $spin?->id,
        ]);

        return $session;
    }

    public function handlePaymentSucceeded(string $paymentIntentId, ?string $customerId, ?string $paymentMethodId): void
    {
        $payment = Payment::query()->where('payment_intent_id', $paymentIntentId)->first();
        if (!$payment) {
            Log::warning('Payment intent not found', ['payment_intent_id' => $paymentIntentId]);
            return;
        }

        $payment->status = 'succeeded';
        $payment->save();

        $user = User::query()->find($payment->user_id);
        if (!$user) {
            return;
        }

        if ($customerId && !$user->stripe_customer_id) {
            $user->stripe_customer_id = $customerId;
        }

        if ($paymentMethodId) {
            $existing = User::query()->where('primary_payment_method_id', $paymentMethodId)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($existing) {
                Log::warning('Payment method reused across users', ['user_id' => $user->id, 'payment_method_id' => $paymentMethodId]);
                return;
            }

            if (!$user->primary_payment_method_id) {
                $user->primary_payment_method_id = $paymentMethodId;
            } elseif ($user->primary_payment_method_id !== $paymentMethodId) {
                Log::warning('User attempted to use a different payment method', ['user_id' => $user->id]);
                return;
            }
        }

        $user->save();
    }
}
