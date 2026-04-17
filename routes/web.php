<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\{
    ProfileController,
    ProjectController,
    WalletController,
    StripeController,
    WebhookController,
    TransactionController,
    SubmissionController,
    ProposalController,
    DashboardController,
};

/*
|--------------------------------------------------------------------------
| 1. Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => \Illuminate\Foundation\Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

/*
|--------------------------------------------------------------------------
| 2. Authenticated & Verified Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Dashboard ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- Profile Management ---
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // --- Marketplace: Projects ---
    Route::prefix('projects')->name('projects.')->controller(ProjectController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        // Rate limiting (5 projects per min) to prevent spam
        Route::post('/', 'store')->name('store')->middleware('throttle:5,1'); 
        Route::get('/{project}', 'show')->name('show');
        Route::post('/hire', 'hireFreelancer')->name('hire');
    });

    // --- Workspace: Submissions & Proposals ---
    Route::post('/projects/{project}/submit', [SubmissionController::class, 'store'])
        ->name('projects.submit')
        ->middleware('throttle:10,1');

    Route::post('/proposals', [ProposalController::class, 'store'])
        ->name('proposals.store')
        ->middleware('throttle:10,1');

    Route::post('/escrow/{escrow}/approve', [ProjectController::class, 'approveWork'])
        ->name('escrow.approve');

    /*
    |--------------------------------------------------------------------------
    | 3. Finance & Payments Section
    |--------------------------------------------------------------------------
    */
    Route::prefix('finance')->group(function () {
        // Wallet Management
        Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
        Route::post('/wallet/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
        
        // Transaction History
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

        // Stripe Payments (Throttled for security)
        Route::post('/stripe/session', [StripeController::class, 'createSession'])
            ->name('stripe.session')
            ->middleware('throttle:3,1');
    });
});

/*
|--------------------------------------------------------------------------
| 4. External Webhooks (No Auth)
|--------------------------------------------------------------------------
| CRITICAL: CSRF check must be disabled for this route in bootstrap/app.php
*/
Route::post('/stripe/webhook', [WebhookController::class, 'handle']);

require __DIR__.'/auth.php';