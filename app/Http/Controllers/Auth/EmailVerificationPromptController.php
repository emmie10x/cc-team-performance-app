<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\PendingEmailChangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmailVerificationPromptController extends Controller
{
    public function __invoke(Request $request, PendingEmailChangeService $emailChanges): RedirectResponse|View
    {
        if ($request->user()->email_verified_at !== null) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        return view('auth.verify-email', [
            'user' => $request->user(),
            'pendingEmailChange' => $emailChanges->pendingFor($request->user()),
        ]);
    }
}
