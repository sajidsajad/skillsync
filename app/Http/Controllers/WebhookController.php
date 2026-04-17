<?php

namespace App\Http\Controllers;

use Stripe\Webhook;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function handle(Request $request) 
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\Exception $e) {
            Log::error("Stripe Webhook Error: " . $e->getMessage());
            return response()->json(['error' => 'Invalid Webhook Signature'], 400);
        }

        // 1. Handle only successful checkout sessions
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;

            // 2. Extra Safety: Verify if the payment is actually successful
            if ($session->payment_status !== 'paid') {
                return response()->json(['status' => 'ignored'], 200);
            }

            $userId = $session->metadata->user_id;
            // Amount is usually in cents from Stripe, but since you use metadata, 
            // ensure it's the final decimal value.
            $amount = $session->metadata->amount; 
            $stripeSessionId = $session->id;

            try {
                DB::transaction(function () use ($userId, $amount, $stripeSessionId) {
                    
                    // 3. IDEMPOTENCY CHECK: Ek hi payment do baar credit na ho jaye
                    $alreadyProcessed = Transaction::where('reference_id', $stripeSessionId)->exists();
                    
                    if ($alreadyProcessed) {
                        return; // Simply exit the transaction
                    }

                    $user = User::findOrFail($userId);
                    
                    // 4. Update Wallet Balance
                    $user->wallet->increment('balance', $amount);

                    // 5. Audit Trail with Reference ID
                    Transaction::create([
                        'tenant_id'    => $user->tenant_id ?? $userId, 
                        'user_id'      => $userId,
                        'amount'       => $amount,
                        'type'         => 'credit',
                        'description'  => "Wallet Recharge via Stripe (Session: $stripeSessionId)",
                        'status'       => 'completed',
                        'reference_id' => $stripeSessionId, //  Critical for tracking
                    ]);
                });
            } catch (\Exception $e) {
                Log::critical("Failed to credit wallet for User ID: $userId. Error: " . $e->getMessage());
                return response()->json(['error' => 'Database error'], 500);
            }
        }

        return response()->json(['status' => 'success']);
    }
}