<?php

namespace App\Http\Controllers;

use App\Models\AccessAuditLog;
use App\Models\Permission;
use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Services\AccessPermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccessManagementController extends Controller
{
    private const EDITABLE_ROLES = ['admin', 'mis', 'qa', 'counsellor'];

    public function __construct(private readonly AccessPermissionService $permissions)
    {
    }

    public function index(Request $request): View
    {
        $tab = in_array($request->query('tab'), ['users', 'roles', 'audit'], true)
            ? $request->query('tab')
            : 'users';

        $users = User::query()
            ->with('teams:id,name')
            ->withMax('loginSessions', 'login_at')
            ->withMax('accessAuditLogs', 'created_at')
            ->withCount('permissionOverrides')
            ->orderBy('name')
            ->get();

        $roleTemplateChanges = AccessAuditLog::query()
            ->where('action', 'role_template_updated')
            ->whereNull('target_user_id')
            ->selectRaw('target_role, MAX(created_at) as latest_change')
            ->groupBy('target_role')
            ->pluck('latest_change', 'target_role');

        $roles = self::EDITABLE_ROLES;
        $selectedRole = in_array($request->query('role'), $roles, true)
            ? $request->query('role')
            : 'admin';
        $roleAccountCount = User::query()->where('role', $selectedRole)->count();

        $templatePermissions = Permission::query()
            ->where('is_active', true)
            ->orderBy('module')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Permission $permission) => in_array($selectedRole, $permission->allowed_roles ?? [], true))
            ->values();

        $templateIds = $templatePermissions->pluck('id')->all();
        $templateDefaults = RolePermission::query()
            ->where('role', $selectedRole)
            ->whereIn('permission_id', $templateIds)
            ->pluck('is_allowed', 'permission_id');

        $templatePermissions->each(function (Permission $permission) use ($templateDefaults): void {
            $permission->setAttribute('role_default', (bool) ($templateDefaults[$permission->id] ?? false));
        });

        $auditLogs = AccessAuditLog::query()
            ->with(['actor:id,name,email', 'targetUser:id,name,email', 'permission:id,key,label'])
            ->latest('created_at')
            ->paginate(25, ['*'], 'audit_page')
            ->withQueryString();

        return view('access-management.index', compact(
            'tab', 'users', 'roles', 'selectedRole', 'templatePermissions', 'auditLogs', 'roleTemplateChanges', 'roleAccountCount'
        ));
    }

    public function edit(User $user): View
    {
        abort_if($user->isSuperAdmin(), 403, 'Super Admin access is protected and cannot be overridden.');

        $role = $this->permissions->roleValue($user->role);
        $permissions = Permission::query()
            ->where('is_active', true)
            ->with(['rolePermissions' => fn ($query) => $query->where('role', $role)])
            ->with(['userOverrides' => fn ($query) => $query->where('user_id', $user->id)])
            ->orderBy('module')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (Permission $permission) => in_array($role, $permission->allowed_roles ?? [], true))
            ->values();

        $permissions->each(function (Permission $permission) use ($user): void {
            $permission->setAttribute(
                'role_default',
                (bool) ($permission->rolePermissions->first()?->is_allowed ?? false)
            );
            $permission->setAttribute(
                'override_effect',
                $permission->userOverrides->first()?->effect
            );
            $permission->setAttribute(
                'effective_access',
                $this->permissions->can($user, $permission->key)
            );
        });

        $teamNames = $user->teams()->orderBy('name')->pluck('name');

        return view('access-management.user', compact('user', 'role', 'permissions', 'teamNames'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403, 'Super Admin access is protected and cannot be overridden.');

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:8', 'max:500'],
            'permissions' => ['required', 'array'],
            'permissions.*' => [Rule::in(['inherit', 'allow', 'deny'])],
        ]);

        $role = $this->permissions->roleValue($user->role);
        $submittedIds = array_map('intval', array_keys($validated['permissions']));
        $permissions = Permission::query()
            ->whereIn('id', $submittedIds)
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        foreach ($validated['permissions'] as $permissionId => $effect) {
            $permission = $permissions->get((int) $permissionId);
            abort_unless(
                $permission && in_array($role, $permission->allowed_roles ?? [], true),
                422,
                'One or more selected permissions are outside this account role.'
            );
        }

        DB::transaction(function () use ($validated, $permissions, $user, $role, $request): void {
            foreach ($validated['permissions'] as $permissionId => $newEffect) {
                $permission = $permissions->get((int) $permissionId);
                $existing = UserPermissionOverride::query()
                    ->where('user_id', $user->id)
                    ->where('permission_id', $permission->id)
                    ->first();
                $oldEffect = $existing?->effect ?? 'inherit';

                if ($oldEffect === $newEffect) {
                    continue;
                }

                if ($newEffect === 'inherit') {
                    $existing?->delete();
                } else {
                    UserPermissionOverride::query()->updateOrCreate(
                        ['user_id' => $user->id, 'permission_id' => $permission->id],
                        ['effect' => $newEffect, 'updated_by' => $request->user()->id],
                    );
                }

                $this->permissions->recordAudit(
                    $request->user()->id,
                    $user->id,
                    $role,
                    $permission->id,
                    'user_override_updated',
                    $oldEffect,
                    $newEffect,
                    $validated['reason'],
                    ['permission_key' => $permission->key, 'permission_label' => $permission->label],
                    $request->ip(),
                    $request->userAgent(),
                );
            }
        });

        return redirect()
            ->route('access-management.users.edit', $user)
            ->with('success', 'Account permissions have been updated.');
    }

    public function resetOverrides(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403, 'Super Admin access is protected and cannot be overridden.');

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:8', 'max:500'],
        ]);

        $overrides = UserPermissionOverride::query()
            ->with('permission:id,key,label')
            ->where('user_id', $user->id)
            ->get();
        $role = $this->permissions->roleValue($user->role);

        DB::transaction(function () use ($overrides, $user, $role, $request, $validated): void {
            foreach ($overrides as $override) {
                $this->permissions->recordAudit(
                    $request->user()->id,
                    $user->id,
                    $role,
                    $override->permission_id,
                    'user_override_reset',
                    $override->effect,
                    'inherit',
                    $validated['reason'],
                    [
                        'permission_key' => $override->permission?->key,
                        'permission_label' => $override->permission?->label,
                    ],
                    $request->ip(),
                    $request->userAgent(),
                );
            }

            UserPermissionOverride::query()->where('user_id', $user->id)->delete();
        });

        return redirect()
            ->route('access-management.users.edit', $user)
            ->with('success', 'All individual overrides have been reset to the role template.');
    }

    public function updateRoleTemplates(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(self::EDITABLE_ROLES)],
            'reason' => ['required', 'string', 'min:8', 'max:500'],
            'allowed' => ['nullable', 'array'],
            'allowed.*' => ['integer'],
        ]);

        $role = $validated['role'];
        $selectedIds = collect($validated['allowed'] ?? [])->map(fn ($id) => (int) $id)->unique();
        $permissions = Permission::query()
            ->where('is_active', true)
            ->get()
            ->filter(fn (Permission $permission) => in_array($role, $permission->allowed_roles ?? [], true))
            ->keyBy('id');

        abort_if($selectedIds->diff($permissions->keys())->isNotEmpty(), 422, 'A permission is outside this role boundary.');

        DB::transaction(function () use ($permissions, $selectedIds, $role, $request, $validated): void {
            foreach ($permissions as $permission) {
                $newAllowed = $selectedIds->contains((int) $permission->id);
                $existing = RolePermission::query()
                    ->where('role', $role)
                    ->where('permission_id', $permission->id)
                    ->first();
                $oldAllowed = (bool) ($existing?->is_allowed ?? false);

                if ($oldAllowed === $newAllowed) {
                    continue;
                }

                RolePermission::query()->updateOrCreate(
                    ['role' => $role, 'permission_id' => $permission->id],
                    ['is_allowed' => $newAllowed, 'updated_by' => $request->user()->id],
                );

                $this->permissions->recordAudit(
                    $request->user()->id,
                    null,
                    $role,
                    $permission->id,
                    'role_template_updated',
                    $oldAllowed ? 'allow' : 'deny',
                    $newAllowed ? 'allow' : 'deny',
                    $validated['reason'],
                    ['permission_key' => $permission->key, 'permission_label' => $permission->label],
                    $request->ip(),
                    $request->userAgent(),
                );
            }
        });

        return redirect()
            ->route('access-management.index', ['tab' => 'roles', 'role' => $role])
            ->with('success', 'Role template saved. Individual account overrides were preserved.');
    }
}
