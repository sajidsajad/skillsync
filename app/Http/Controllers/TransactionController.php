<?php

namespace App\Http\Controllers;

use App\Models\Transaction;

use Inertia\Inertia;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        return Inertia::render('Transactions/Index', [
            'transactions' => Transaction::where('user_id', auth()->id())
                ->latest()
                ->paginate(10) // Per page 10 items
        ]);
    }
}