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

        // The root dashboard route dispatches users to their role dashboard,
        // so resolve its permission from the signed-in account's existing role.
        if (!$permissionKey && $routeName === 'dashboard') {
            $role = $this->permissions->roleValue($user->role);
            $permissionKey = match ($role) {
                'admin' => 'dashboard.admin.view',
                'mis' => 'dashboard.mis.view',
                'qa' => 'dashboard.qa.view',
                'counsellor' => 'dashboard.counsellor.view',
                default => null,
            };
        }

        if ($permissionKey && !$this->permissions->can($user, $permissionKey)) {
            abort(403, 'Access to this feature has been restricted for your account.');
        }

        return $next($request);
    }
}
