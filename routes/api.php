<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\SpinController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/magic-link/request', [AuthController::class, 'requestMagicLink']);
Route::post('/auth/magic-link/verify', [AuthController::class, 'verifyMagicLink']);
Route::get('/auth/google/redirect', [AuthController::class, 'googleRedirect']);
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback']);

Route::post('/payments/checkout', [PaymentController::class, 'createCheckout'])->middleware('auth:sanctum');
Route::post('/payments/webhook', [PaymentController::class, 'webhook']);

Route::get('/campaign', [CampaignController::class, 'status']);

Route::middleware(['auth:sanctum', 'throttle:10,1'])->group(function () {
    Route::post('/spin/start', [SpinController::class, 'start']);
    Route::post('/spin/{spin}/claim', [SpinController::class, 'claim']);
    Route::get('/spins', [SpinController::class, 'history']);

    Route::get('/referrals', [ReferralController::class, 'index']);
});

Route::middleware(['auth:sanctum', 'can:admin'])->prefix('admin')->group(function () {
    Route::get('/overview', [AdminController::class, 'overview']);
    Route::get('/spins', [AdminController::class, 'spins']);
    Route::get('/suspicious', [AdminController::class, 'suspicious']);
    Route::post('/campaign/pause', [AdminController::class, 'pauseCampaign']);
    Route::post('/payouts/{spin}/approve', [AdminController::class, 'approvePayout']);
});
