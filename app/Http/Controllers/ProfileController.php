<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Services\PendingEmailChangeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /** Display the user's profile form. */
    public function edit(Request $request, PendingEmailChangeService $emailChanges): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'pendingEmailChange' => $emailChanges->pendingFor($request->user()),
        ]);
    }

    /** Update the name and start a verified email-change request when needed. */
    public function update(ProfileUpdateRequest $request, PendingEmailChangeService $emailChanges): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();
        $emailChanged = strtolower(trim((string) $validated['email'])) !== strtolower((string) $user->email);

        $user->name = $validated['name'];
        $user->save();

        if (! $emailChanged) {
            return Redirect::route('profile.edit')->with('status', 'profile-updated');
        }

        $result = $emailChanges->requestChange($user, (string) $validated['email'], $request);

        if ($result['status'] === 'sent') {
            return Redirect::route('profile.edit')
                ->with('status', 'profile-updated')
                ->with('email_change_status', 'verification-code-sent');
        }

        $messages = [
            'rate_limited' => 'Too many email-change requests. Please try again later.',
            'cooldown' => 'A verification code was sent recently. Please wait before requesting another code.',
            'email_in_use' => 'That email address is already registered or is pending verification for another account.',
            'mail_not_configured' => 'Email delivery is not securely configured. Contact the system administrator.',
            'delivery_failed' => 'The verification email could not be delivered. Your current email address has not changed.',
            'storage_failed' => 'The email-change request could not be saved securely. Your current email address has not changed. Please contact the administrator.',
        ];

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->withErrors(['email_change' => $messages[$result['status']] ?? 'The email change could not be started.']);
    }

    /** Delete the user's account. */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
