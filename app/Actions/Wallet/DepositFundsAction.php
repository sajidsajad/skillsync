<?php

namespace App\Actions\Wallet;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DepositFundsAction
{
    public function execute(float $amount): void
    {
        // Har financial move transaction ke andar hona chahiye
        DB::transaction(function () use ($amount) {
            $user = Auth::user();
            $wallet = $user->wallet;

            if (!$wallet) {
                throw new \Exception("Wallet not found for this user. Please contact support.");
            }

            // Kuch business logic checks
            if ($amount > 100000) {
                throw new \Exception("Single deposit limit exceeded. Maximum allowed: $100,000.");
            }

            // 1. Update Balance
            $wallet->increment('balance', $amount);

            // 2. Log Transaction
            Transaction::create([
                'user_id'     => $user->id,
                'amount'      => $amount,
                'type'        => 'credit',
                'description' => "Manual deposit via Dashboard",
            ]);
            
            // Note: Agar yahan Transaction::create fail hua, toh balance automatically purana wala ho jayega (Rollback).
        });
    }
}