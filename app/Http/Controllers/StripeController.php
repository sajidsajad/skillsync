<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use Stripe\Checkout\Session;

use Illuminate\Http\Request;

class StripeController extends Controller
{
    public function createSession(Request $request) 
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'SkillSync Wallet Recharge'],
                    'unit_amount' => $request->amount * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('wallet.index') . '?payment=success',
            'cancel_url' => route('wallet.index') . '?payment=failed',
            'metadata' => [
                'user_id' => auth()->id(),
                'amount' => $request->amount,
            ],
        ]);

        // ✅ Naya Tareeka: Session ka URL bhejein
        return response()->json(['url' => $session->url]);
    }
}