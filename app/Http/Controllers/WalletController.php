<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

use App\Models\Transaction;
use App\Models\Wallet;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Actions\Wallet\DepositFundsAction;

class WalletController extends Controller
{
    public function index()
    {
        // 1. Get User's Wallet
        $wallet = Auth::user()->wallet;

        // 2. Get Recent Transactions (Latest first)
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->paginate(5); // Pagination is better for long history

        return Inertia::render('Wallet/Index', [
            'wallet' => $wallet,
            'transactions' => $transactions
        ]);
    }


    public function deposit(Request $request, DepositFundsAction $action)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        try {
            $action->execute($request->amount);

            return back()->with('message', 'Success! $' . number_format($request->amount, 2) . ' added to your wallet.');

        } catch (\Exception $e) {
            // Hum Exception ka message pakad kar 'amount' field ke niche dikhayenge
            return back()->withErrors([
                'amount' => 'Deposit Failed: ' . $e->getMessage()
            ])->withInput(); 
        }
    }
}

