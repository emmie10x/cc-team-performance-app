<?php

namespace App\Http\Middleware;

use App\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Your account is inactive.');
        }

        $allowedRoles = collect($roles)
            ->map(function (string $role) {
                return UserRole::tryFrom($role);
            })
            ->filter()
            ->values();

        if ($allowedRoles->isEmpty()) {
            abort(403, 'No valid roles were provided.');
        }

        if (!$allowedRoles->contains($user->role)) {
            abort(403, 'You are not authorized to access this page.');
        }

        return $next($request);
    }
}