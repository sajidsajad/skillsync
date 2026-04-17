<?php

namespace App\Services;

use App\Models\User;
use App\Models\Escrow;
use App\Models\Transaction;
use App\Enums\EscrowStatus;
use Illuminate\Support\Facades\DB;
use Exception;

class EscrowService
{
    /**
     * Deduct funds from the client's wallet and lock them in Escrow.
     */
    public function lockFunds(User $client, int $freelancerId, int $projectId, float $amount): Escrow
    {
        return DB::transaction(function () use ($client, $freelancerId, $projectId, $amount) {
            // 1. Balance Validation
            if ($client->wallet->balance < $amount) {
                throw new Exception("Insufficient wallet balance. Please recharge to initiate the project.");
            }

            // 2. Debit Client Wallet
            $client->wallet->decrement('balance', $amount);

            // 3. Create Escrow Record (Status: HELD)
            $escrow = Escrow::create([
                'project_id'    => $projectId,
                'client_id'     => $client->id,
                'freelancer_id' => $freelancerId,
                'amount'        => $amount,
                'status'        => EscrowStatus::HELD,
            ]);

            // 4. Log Transaction (Debit for Client)
            Transaction::create([
                'tenant_id'   => $client->id,
                'user_id'     => $client->id,
                'amount'      => $amount,
                'type'        => 'debit',
                'description' => "Funds secured in escrow for project #{$projectId}",
                'status'      => 'completed',
                'reference_id' => $projectId, // Link to project
            ]);

            return $escrow;
        });
    }

    /**
     * Release funds from Escrow to the Freelancer upon project approval.
     */
    public function releaseFunds(Escrow $escrow): bool
    {
        return DB::transaction(function () use ($escrow) {
            // Only 'HELD' status funds can be released
            if ($escrow->status !== EscrowStatus::HELD) {
                throw new Exception("Funds cannot be released. Current escrow status: " . strtoupper($escrow->status->value));
            }

            // 1. Update Escrow Status
            $escrow->update(['status' => EscrowStatus::RELEASED]);

            // 2. Credit Freelancer Wallet
            $freelancer = User::findOrFail($escrow->freelancer_id);
            $freelancer->wallet()->increment('balance', $escrow->amount);

            // 3. Log Transaction (Credit for Freelancer)
            Transaction::create([
                'tenant_id'   => $freelancer->id,
                'user_id'     => $freelancer->id,
                'amount'      => $escrow->amount,
                'type'        => 'credit',
                'description' => "Payment received for completed project #{$escrow->project_id}",
                'status'      => 'completed',
            ]);

            return true;
        });
    }

    /**
     * Refund funds back to the Client if a project is cancelled or disputed.
     */
    public function refundFunds(Escrow $escrow): bool
    {
        return DB::transaction(function () use ($escrow) {
            if ($escrow->status !== EscrowStatus::HELD) {
                throw new Exception("Refund is not applicable for the current escrow status.");
            }

            $escrow->update(['status' => EscrowStatus::REFUNDED]);

            // Return money to the client
            $client = User::findOrFail($escrow->client_id);
            $client->wallet()->increment('balance', $escrow->amount);

            Transaction::create([
                'tenant_id'   => $client->id,
                'user_id'     => $client->id,
                'amount'      => $escrow->amount,
                'type'        => 'credit',
                'description' => "Refund processed for project #{$escrow->project_id}",
                'status'      => 'completed',
            ]);

            return true;
        });
    }
}