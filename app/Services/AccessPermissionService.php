<?php

namespace App\Services;

use App\Models\AccessAuditLog;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\Team;
use App\Models\User;
use App\Models\UserFunctionalAccessGroup;
use App\Models\UserPermissionOverride;
use App\UserRole;
use Illuminate\Support\Str;

class AccessPermissionService
{
    /** @var array<string, bool> */
    private array $requestCache = [];

    /** @var array<int, array<int, string>> */
    private array $groupCache = [];

    /** @var array<string, bool> */
    private array $functionalPermissionCache = [];

    public function can(User $user, string $permissionKey): bool
    {
        if (!$user->is_active) {
            return false;
        }

        $role = $this->roleValue($user->role);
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

        if (!$permission || $this->isProtectedPermission($permissionKey)) {
            return $this->requestCache[$cacheKey] = false;
        }

        $override = UserPermissionOverride::query()
            ->where('user_id', $user->getKey())
            ->where('permission_id', $permission->getKey())
            ->value('effect');

        if ($override === 'deny') {
            return $this->requestCache[$cacheKey] = false;
        }

        // Functional-group permissions no longer inherit the old role ceiling
        // or role template. They are granted by the functional bundle, with an
        // account-specific Allow/Deny remaining available as an exception.
        if ($this->isFunctionalPermissionKey($permissionKey)) {
            if ($override === 'allow') {
                return $this->requestCache[$cacheKey] = $this->passesPermissionScope($user, $permissionKey);
            }

            $allowed = $this->groupAllowsPermission($user, $permissionKey)
                && $this->passesPermissionScope($user, $permissionKey);

            return $this->requestCache[$cacheKey] = $allowed;
        }

        // Non-group permissions retain the existing role ceiling.
        if (!in_array($role, $permission->allowed_roles ?? [], true)) {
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

    /**
     * The role middleware may cross its legacy role list only for a mapped,
     * non-protected permission deliberately assigned through a functional group.
     */
    public function canEnterFunctionalRoute(User $user, ?string $routeName, string $method): bool
    {
        if (!$routeName) {
            return false;
        }

        // These routes are tied to the signed-in counsellor's own profile or
        // personal QA reports. A functional group must not turn them into
        // shared/team routes for a different login role.
        if (
            Str::is('counsellor.qa-reports.*', $routeName)
            || $routeName === 'counsellor.team-performance'
            || Str::is('counsellor.notifications.*', $routeName)
            || $routeName === 'counsellor.qa.notification.acknowledge'
        ) {
            return $user->isCounsellor()
                && ($permissionKey = $this->resolveRoutePermission($routeName, $method)) !== null
                && $this->isFunctionalPermissionKey($permissionKey)
                && $this->can($user, $permissionKey);
        }

        // qa.reports.view is also used by the counsellor's personal "My QA
        // Reports" page. Do not let the counsellor's default personal access
        // implicitly open the shared QA Reports centre. Require an explicit
        // QA functional group (or a deliberate per-account Allow override).
        if (Str::is('qa.reports*', $routeName) && $user->isCounsellor()) {
            $permissionId = Permission::query()->where('key', 'qa.reports.view')->value('id');
            $assignedGroups = $this->assignedFunctionalGroupKeys($user);
            $hasQaGroup = in_array('quality_assurance', $assignedGroups, true)
                || in_array('management_oversight', $assignedGroups, true);
            $hasExplicitAllow = $permissionId !== null
                && $this->overrideFor((int) $user->id, (int) $permissionId) === 'allow';

            return ($hasQaGroup || $hasExplicitAllow)
                && $this->can($user, 'qa.reports.view');
        }

        $permissionKey = $this->resolveRoutePermission($routeName, $method);

        return $permissionKey !== null
            && $this->isFunctionalPermissionKey($permissionKey)
            && !$this->isProtectedPermission($permissionKey)
            && $this->can($user, $permissionKey);
    }

    public function isFunctionalPermissionKey(string $permissionKey): bool
    {
        if (array_key_exists($permissionKey, $this->functionalPermissionCache)) {
            return $this->functionalPermissionCache[$permissionKey];
        }

        foreach (config('functional_access_groups.groups', []) as $group) {
            if (in_array($permissionKey, $group['permissions'] ?? [], true)) {
                return $this->functionalPermissionCache[$permissionKey] = true;
            }

            foreach (($group['role_permissions'] ?? []) as $rolePermissions) {
                if (in_array($permissionKey, $rolePermissions, true)) {
                    return $this->functionalPermissionCache[$permissionKey] = true;
                }
            }
        }

        return $this->functionalPermissionCache[$permissionKey] = false;
    }

    public function groupAllowsPermission(User $user, string $permissionKey): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        $role = $this->roleValue($user->role);
        $assigned = $this->assignedFunctionalGroupKeys($user);
        $hasManagementBundle = in_array('management_oversight', $assigned, true);
        // A Counsellor's default Counsellor Performance bundle is personal-only.
        // A separate Team Leadership or MIS assignment explicitly expands the
        // shared counsellor-performance tools they need for those duties.
        // QA access alone must not expose the shared counsellor directory.
        $expandedCounsellorAccess = $role === UserRole::COUNSELLOR->value && (
            $hasManagementBundle
            || count(array_intersect($assigned, ['team_leadership', 'mis_operations'])) > 0
        );

        if ($hasManagementBundle) {
            $assigned = array_keys(config('functional_access_groups.groups', []));
        }

        foreach ($assigned as $groupKey) {
            $group = config("functional_access_groups.groups.{$groupKey}");
            if (!$group) {
                continue;
            }

            $roleSpecificPermissions = $group['role_permissions'][$role] ?? null;
            if (is_array($roleSpecificPermissions)) {
                // When a bundle defines a role-specific list, it replaces the
                // general list for that role instead of adding to it. This keeps
                // Counsellor Performance from exposing the shared counsellor
                // directory/export to a normal Counsellor login.
                if (in_array($permissionKey, $roleSpecificPermissions, true)) {
                    return true;
                }

                // A normal Counsellor's baseline performance bundle remains
                // personal-only. Once Super Admin explicitly grants an
                // additional operational group, the shared directory/export
                // rights in Counsellor Performance become available within
                // that account's separately assigned team scope.
                if (
                    $expandedCounsellorAccess
                    && in_array($permissionKey, $group['permissions'] ?? [], true)
                ) {
                    return true;
                }

                continue;
            }

            if (in_array($permissionKey, $group['permissions'] ?? [], true)) {
                return true;
            }
        }

        return false;
    }

    /** @return array<int, string> */
    public function assignedFunctionalGroupKeys(User $user): array
    {
        if ($user->isSuperAdmin()) {
            return array_keys(config('functional_access_groups.groups', []));
        }

        if (!array_key_exists($user->id, $this->groupCache)) {
            $this->groupCache[$user->id] = UserFunctionalAccessGroup::query()
                ->where('user_id', $user->id)
                ->orderBy('group_key')
                ->pluck('group_key')
                ->filter(fn ($key) => array_key_exists($key, config('functional_access_groups.groups', [])))
                ->values()
                ->all();
        }

        return $this->groupCache[$user->id];
    }

    public function forgetUserCache(User $user): void
    {
        unset($this->groupCache[$user->id]);
        $this->requestCache = [];
    }

    public function functionalGroupEnabled(User $user, string $groupKey): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        $assigned = $this->assignedFunctionalGroupKeys($user);
        return in_array('management_oversight', $assigned, true)
            || in_array($groupKey, $assigned, true);
    }

    /**
     * Apply the recommended starting functional bundles for a newly created
     * account or when User Management explicitly changes its system role.
     */
    public function syncDefaultFunctionalGroups(User $user, ?int $assignedBy = null): void
    {
        UserFunctionalAccessGroup::query()->where('user_id', $user->id)->delete();
        $role = $this->roleValue($user->role);
        $groupKeys = config("functional_access_groups.default_groups_by_role.{$role}", []);
        $now = now();

        foreach ($groupKeys as $groupKey) {
            UserFunctionalAccessGroup::query()->create([
                'user_id' => $user->id,
                'group_key' => $groupKey,
                'assigned_by' => $assignedBy,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        unset($this->groupCache[$user->id]);
        $this->requestCache = [];
    }

    public function isProtectedPermission(string $permissionKey): bool
    {
        return in_array($permissionKey, config('functional_access_groups.protected_permissions', []), true);
    }

    private function passesPermissionScope(User $user, string $permissionKey): bool
    {
        // The existing monthly upload file is an organisation-wide workbook
        // containing all active team sheets. Until import is safely separable
        // by team, require complete active-team assignment for non-Super-Admins.
        if (!in_array($permissionKey, ['uploads.view', 'uploads.manage'], true) || $user->isSuperAdmin()) {
            return true;
        }

        $requiredTeamIds = Team::query()
            ->where('is_active', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        $assignedTeamIds = collect($user->accessibleTeamIds())
            ->map(fn ($id) => (int) $id)
            ->sort()
            ->values()
            ->all();

        return $requiredTeamIds !== [] && $assignedTeamIds === $requiredTeamIds;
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
