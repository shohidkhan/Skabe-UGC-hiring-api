<?php

use App\Http\Controllers\Api\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/email-verification-confirmation', [RegisterController::class, 'verifyEmailConfirm'])->name('email-verify-confirm');
Route::get('/email-verified', [RegisterController::class, 'verifiedEmail'])->name('email-verified');
Route::get('/email-expired', [RegisterController::class, 'verificationExpired'])->name('email.verificationExpired');


