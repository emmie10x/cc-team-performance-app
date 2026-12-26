<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\UserLoginActivityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(
        LoginRequest $request,
        UserLoginActivityService $loginActivity
    ): RedirectResponse {
        $request->authenticate();

        $request->session()->regenerate();

        // Store the session security version on every fresh login. The web
        // middleware uses it to revoke concurrent sessions after account changes.
        if ($user = $request->user()) {
            $request->session()->put('auth_session_version', (int) ($user->session_version ?? 1));
        }

        // Create the history record only after authentication succeeds.
        if ($user = $request->user()) {
            $loginActivity->startSession($request, $user);
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(
        Request $request,
        UserLoginActivityService $loginActivity
    ): RedirectResponse {
        // Record logout before invalidating the Laravel session ID.
        $loginActivity->endSession($request);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
