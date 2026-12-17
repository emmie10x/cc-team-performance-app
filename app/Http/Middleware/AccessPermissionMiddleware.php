<?php

namespace App\Http\Middleware;

use App\Services\AccessPermissionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccessPermissionMiddleware
{
    public function __construct(private readonly AccessPermissionService $permissions)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        if (!$user->is_active && $routeName !== 'logout') {
            abort(403, 'Your account is inactive.');
        }

        $permissionKey = $this->permissions->resolveRoutePermission($routeName, $request->method());

        // The root route dispatches to the signed-in user's preferred
        // dashboard, or to another dashboard/landing page granted through a
        // functional group. Do not lock out an account that has an alternate
        // functional dashboard but has had its role-default dashboard removed.
        if (!$permissionKey && $routeName === 'dashboard') {
            $hasLandingAccess = collect([
                'dashboard.admin.view',
                'dashboard.mis.view',
                'dashboard.qa.view',
                'dashboard.counsellor.view',
                'performance.view',
                'counsellors.view',
                'reports.view',
                'notifications.view',
                'profile.manage',
            ])->contains(fn (string $key) => $this->permissions->can($user, $key));

            abort_unless($hasLandingAccess, 403, 'No dashboard or landing page is currently assigned to your account.');
        }

        if ($permissionKey && !$this->permissions->can($user, $permissionKey)) {
            abort(403, 'Access to this feature has been restricted for your account.');
        }

        return $next($request);
    }
}
