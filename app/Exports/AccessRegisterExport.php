<?php

namespace App\Exports;

use App\Models\AccessAuditLog;
use App\Models\Permission;
use App\Models\User;
use App\Models\UserPermissionOverride;
use App\Services\AccessPermissionService;
use App\UserRole;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AccessRegisterExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        $permissions = Permission::query()
            ->where('is_active', true)
            ->orderBy('module')
            ->orderBy('sort_order')
            ->get();

        $overrides = UserPermissionOverride::query()
            ->with('permission:id,key,label,module')
            ->get()
            ->groupBy('user_id');

        $roleTemplateChanges = AccessAuditLog::query()
            ->where('action', 'role_template_updated')
            ->whereNull('target_user_id')
            ->selectRaw('target_role, MAX(created_at) as latest_change')
            ->groupBy('target_role')
            ->pluck('latest_change', 'target_role');

        $users = User::query()
            ->with(['teams:id,name', 'counsellor.team:id,name', 'functionalAccessGroups:id,user_id,group_key'])
            ->withMax('loginSessions', 'login_at')
            ->withMax('accessAuditLogs', 'created_at')
            ->orderBy('name')
            ->get();

        $permissionService = app(AccessPermissionService::class);
        $groupDefinitions = config('functional_access_groups.groups', []);

        return $users->map(function (User $user) use (
            $permissions,
            $overrides,
            $roleTemplateChanges,
            $permissionService,
            $groupDefinitions
        ): array {
            $role = $permissionService->roleValue($user->role);
            $userOverrides = $overrides->get($user->id, collect())->keyBy('permission_id');
            $effective = [];
            $overrideLabels = [];
            $allowedModules = [];
            $assignedGroups = $permissionService->assignedFunctionalGroupKeys($user);
            $allOperationalGroups = $user->isSuperAdmin()
                || in_array('management_oversight', $assignedGroups, true);

            foreach ($permissions as $permission) {
                $override = $userOverrides->get($permission->id);
                if ($override) {
                    $overrideLabels[] = $permission->label.' = '.strtoupper($override->effect);
                }

                if ($permissionService->can($user, $permission->key)) {
                    $effective[] = $permission->label;
                    $allowedModules[$permission->module] = true;
                }
            }

            $groupStates = [];
            foreach ($groupDefinitions as $groupKey => $definition) {
                $enabled = $user->isSuperAdmin()
                    || $allOperationalGroups
                    || in_array($groupKey, $assignedGroups, true);
                $groupStates[] = $definition['label'].': '.($enabled ? 'Enabled' : 'Disabled');
            }

            $lastRoleChange = (string) ($roleTemplateChanges[$role] ?? '');
            $lastAccessChange = (string) ($user->access_audit_logs_max_created_at ?? '');

            return [
                $user->name,
                $user->email,
                $this->roleLabel($role),
                $user->is_active ? 'Active' : 'Inactive',
                ($user->isCounsellor()
                    ? (string) ($user->counsellor?->team?->name ?? '')
                    : $user->teams->pluck('name')->implode(', ')),
                implode('; ', $groupStates),
                $user->isSuperAdmin() ? 'All protected platform access' : implode(', ', array_keys($allowedModules)),
                implode('; ', $effective),
                implode('; ', $overrideLabels),
                $this->formatDate($user->login_sessions_max_login_at),
                $this->formatDate(max($lastAccessChange, $lastRoleChange)),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'User',
            'Email',
            'System Role',
            'Account Status',
            'Assigned Teams',
            'Functional Access Groups',
            'Allowed Modules',
            'Effective Permissions',
            'Individual Overrides',
            'Last Login',
            'Last Permission Change',
        ];
    }

    private function roleLabel(string $role): string
    {
        return match ($role) {
            UserRole::SUPER_ADMIN->value => 'Super Admin',
            UserRole::ADMIN->value => 'Admin / TL',
            UserRole::MIS->value => 'MIS',
            UserRole::QA->value => 'QA',
            UserRole::COUNSELLOR->value => 'Counsellor',
            default => ucfirst(str_replace('_', ' ', $role)),
        };
    }

    private function formatDate(mixed $value): string
    {
        return $value
            ? \Illuminate\Support\Carbon::parse($value)->timezone(config('app.timezone'))->format('d M Y, h:i A')
            : '';
    }
}
