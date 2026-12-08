<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the six-digit email verification prompt.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user()->email_verified_at !== null
            ? redirect()->intended(route('dashboard', absolute: false))
            : view('auth.verify-email', ['user' => $request->user()]);
    }
}
