<?php

namespace App\Http\Controllers;

use App\Services\PendingEmailChangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileEmailChangeController extends Controller
{
    public function verify(Request $request, PendingEmailChangeService $emailChanges): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'code.required' => 'Enter the six-digit email-change verification code.',
            'code.regex' => 'The verification code must contain exactly six digits.',
        ]);

        $result = $emailChanges->verify($request->user(), $validated['code'], $request);

        if ($result['status'] === 'verified') {
            return back()->with('email_change_status', 'email-changed');
        }

        $messages = [
            'missing' => 'There is no pending email change. Submit a new email address from your profile first.',
            'expired' => 'The verification code has expired. Request a new code.',
            'locked' => 'The code was entered incorrectly too many times. Request a new code.',
            'incorrect' => 'The verification code is incorrect. Please try again.',
            'email_in_use' => 'That email address is no longer available. Start again with another address.',
            'storage_failed' => 'The verification request could not be saved securely. Contact the system administrator.',
            'rate_limited' => 'Too many verification attempts. Please try again later.',
        ];

        return back()->withErrors([
            'email_change_code' => $messages[$result['status']] ?? 'The email change could not be verified.',
        ])->withInput($request->except('code'));
    }

    public function resend(Request $request, PendingEmailChangeService $emailChanges): RedirectResponse
    {
        $result = $emailChanges->resend($request->user(), $request);

        if ($result['status'] === 'sent') {
            return back()->with('email_change_status', 'verification-code-sent');
        }

        $messages = [
            'missing' => 'There is no pending email change to verify.',
            'rate_limited' => 'Too many verification-code requests. Please try again later.',
            'cooldown' => 'Please wait before requesting another verification code.',
            'mail_not_configured' => 'Email delivery is not securely configured. Contact the system administrator.',
            'delivery_failed' => 'The verification email could not be delivered. Please try again later.',
            'email_in_use' => 'That email address is no longer available. Start again with another address.',
        ];

        return back()->withErrors([
            'email_change' => $messages[$result['status']] ?? 'The verification code could not be sent.',
        ]);
    }
}
