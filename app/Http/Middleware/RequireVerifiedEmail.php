<?php

namespace App\Http\Middleware;

use App\Services\AccountSecurityEventService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequireVerifiedEmail
{
    /**
     * Keep authenticated users inside the one-time email verification gate.
     *
     * Unverified users may access only the routes required to complete
     * verification, change their pending email address, or sign out.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        // Guests and users who have verified their email continue normally.
        if (! $user || $user->email_verified_at !== null) {
            return $next($request);
        }

        $allowedRoutes = [
            'verification.notice',
            'verification.send',
            'verification.code.verify',
            'profile.email-change.verify',
            'profile.email-change.resend',
            'profile.update',
            'logout',
        ];

        // Avoid blocking the verification and recovery workflow itself.
        if (in_array($request->route()?->getName(), $allowedRoutes, true)) {
            return $next($request);
        }

        // AccountSecurityEventService::record signature:
        // (Request, eventType, severity, ?User, ?attemptedEmail,
        //  ?oldEmail, metadata).
        app(AccountSecurityEventService::class)->record(
            $request,
            'unverified_application_access',
            'warning',
            $user,
            null,
            null,
            [
                'route' => $request->route()?->getName(),
                'path' => $request->path(),
            ]
        );

        return redirect()->route('verification.notice');
    }
}
