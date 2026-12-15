<?php

namespace App\Services;

use App\Models\AccessAuditLog;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\UserRole;
use Illuminate\Support\Str;

class AccessPermissionService
{
    /** @var array<string, bool> */
    private array $requestCache = [];

    public function can(User $user, string $permissionKey): bool
    {
        if (!$user->is_active) {
            return false;
        }

        $role = $this->roleValue($user->role);

        // Super Admin remains the protected recovery/admin role.
        if ($role === UserRole::SUPER_ADMIN->value) {
            return true;
        }

        $cacheKey = $user->getKey().':'.$role.':'.$permissionKey;
        if (array_key_exists($cacheKey, $this->requestCache)) {
            return $this->requestCache[$cacheKey];
        }

        $permission = Permission::query()
            ->where('key', $permissionKey)
            ->where('is_active', true)
            ->first();

        if (!$permission || !in_array($role, $permission->allowed_roles ?? [], true)) {
            return $this->requestCache[$cacheKey] = false;
        }

        $override = UserPermissionOverride::query()
            ->where('user_id', $user->getKey())
            ->where('permission_id', $permission->getKey())
            ->value('effect');

        if ($override === 'deny') {
            return $this->requestCache[$cacheKey] = false;
        }

        if ($override === 'allow') {
            return $this->requestCache[$cacheKey] = true;
        }

        $roleDefault = RolePermission::query()
            ->where('role', $role)
            ->where('permission_id', $permission->getKey())
            ->value('is_allowed');

        return $this->requestCache[$cacheKey] = (bool) $roleDefault;
    }

    public function roleDefault(string $role, int $permissionId): bool
    {
        return (bool) RolePermission::query()
            ->where('role', $role)
            ->where('permission_id', $permissionId)
            ->value('is_allowed');
    }

    public function overrideFor(int $userId, int $permissionId): ?string
    {
        $effect = UserPermissionOverride::query()
            ->where('user_id', $userId)
            ->where('permission_id', $permissionId)
            ->value('effect');

        return in_array($effect, ['allow', 'deny'], true) ? $effect : null;
    }

    public function effectiveFor(User $user, Permission $permission): bool
    {
        return $this->can($user, $permission->key);
    }

    public function resolveRoutePermission(?string $routeName, string $method): ?string
    {
        if (!$routeName) {
            return null;
        }

        $exact = config('access_permissions.route_permissions', []);
        if (array_key_exists($routeName, $exact)) {
            return $exact[$routeName];
        }

        // A small number of route families use a shared permission rule.
        foreach ($exact as $pattern => $permissionKey) {
            if (str_contains($pattern, '*') && Str::is($pattern, $routeName)) {
                return $permissionKey;
            }
        }

        foreach (config('access_permissions.route_patterns', []) as $pattern => $methodMap) {
            if (!Str::is($pattern, $routeName)) {
                continue;
            }

            return $methodMap[strtoupper($method)] ?? null;
        }

        return null;
    }

    public function recordAudit(
        ?int $actorId,
        ?int $targetUserId,
        ?string $targetRole,
        ?int $permissionId,
        string $action,
        ?string $previousValue,
        ?string $newValue,
        ?string $reason,
        array $metadata = [],
        ?string $ipAddress = null,
        ?string $userAgent = null,
    ): void {
        AccessAuditLog::query()->create([
            'actor_user_id' => $actorId,
            'target_user_id' => $targetUserId,
            'target_role' => $targetRole,
            'permission_id' => $permissionId,
            'action' => $action,
            'previous_value' => $previousValue,
            'new_value' => $newValue,
            'reason' => $reason,
            'metadata' => $metadata ?: null,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'created_at' => now(),
        ]);
    }

    public function roleValue(UserRole|string|null $role): string
    {
        return $role instanceof UserRole ? $role->value : (string) $role;
    }
}
