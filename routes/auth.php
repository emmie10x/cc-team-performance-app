<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationCodeController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ProfileEmailChangeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    // Email changes are verified separately; the active login email remains unchanged until OTP confirmation.
    Route::post('profile/email-change/verify', [ProfileEmailChangeController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('profile.email-change.verify');

    Route::post('profile/email-change/resend', [ProfileEmailChangeController::class, 'resend'])
        ->middleware('throttle:5,1')
        ->name('profile.email-change.resend');
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    // Send a six-digit code to the authenticated user's current email address.
    Route::post('email/verification-notification', [EmailVerificationCodeController::class, 'send'])
        ->middleware('throttle:5,1')
        ->name('verification.send');

    // Check the one-time code. No email address is accepted from the form;
    // verification is always bound to the signed-in user's account.
    Route::post('email/verification-code', [EmailVerificationCodeController::class, 'verify'])
        ->middleware('throttle:10,1')
        ->name('verification.code.verify');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
