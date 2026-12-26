<?php

namespace App\Http\Middleware;

use App\Services\AccountSecurityEventService;
use App\Services\UserLoginActivityService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCurrentSessionVersion
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $currentVersion = (int) ($user->session_version ?? 1);
        $sessionVersion = $request->session()->get('auth_session_version');

        // Existing sessions created before this control was deployed do not
        // have a version marker. Require one clean sign-in so that every
        // retained session has a trustworthy baseline for later revocation.
        if ($sessionVersion === null || (int) $sessionVersion !== $currentVersion) {
            if ($sessionVersion !== null) {
                app(AccountSecurityEventService::class)->record(
                    $request,
                    'session_version_mismatch',
                    'warning',
                    $user,
                    (string) $user->email,
                    null,
                    ['session_version' => (int) $sessionVersion, 'required_version' => $currentVersion]
                );
            }

            try {
                app(UserLoginActivityService::class)->endSession($request, 'security_revoked');
            } catch (\Throwable $exception) {
                report($exception);
            }

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Your session ended because account security settings changed. Please sign in again.',
            ]);
        }

        return $next($request);
    }
}
