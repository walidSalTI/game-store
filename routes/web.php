<?php

use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('games/{game_id}/players', [StripeController::class, 'pay']); //web
Route::get('stripe/success', [StripeController::class, 'success'])
    ->name('stripe.success');

Route::get('stripe/cancel', fn() => response()->json(['message' => 'Payment canceled']))
    ->name('stripe.cancel');
Route::get('payment-success', [StripeController::class, 'afterSuccess'])
    ->name('payment.success');