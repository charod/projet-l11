<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class StripePaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    public function createCheckoutSession(array $data)
    {
        return StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $data['name']
                    ],
                    'unit_amount' => $data['amount'], // en centimes
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => $data['success_url'] . '&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => $data['cancel_url'],
        ]);
    }

    public function retrieveSession($sessionId)
    {
        return StripeSession::retrieve($sessionId);
    }
}
