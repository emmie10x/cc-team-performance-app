<?php

namespace App\Exports;

use App\Models\AccessAuditLog;
use App\Models\Permission;
use App\Models\RolePermission;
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
        $permissions = Permission::query()->where('is_active', true)->orderBy('sort_order')->get();
        $roleDefaults = RolePermission::query()->get()->keyBy(fn ($row) => $row->role.':'.$row->permission_id);
        $overrides = UserPermissionOverride::query()
            ->with('permission:id,key,label,module,allowed_roles')
            ->get()
            ->groupBy('user_id');
        $roleTemplateChanges = AccessAuditLog::query()
            ->where('action', 'role_template_updated')
            ->whereNull('target_user_id')
            ->selectRaw('target_role, MAX(created_at) as latest_change')
            ->groupBy('target_role')
            ->pluck('latest_change', 'target_role');

        $users = User::query()
            ->with('teams:id,name')
            ->withMax('loginSessions', 'login_at')
            ->withMax('accessAuditLogs', 'created_at')
            ->orderBy('name')
            ->get();

        return $users->map(function (User $user) use ($permissions, $roleDefaults, $overrides, $roleTemplateChanges): array {
            $role = app(AccessPermissionService::class)->roleValue($user->role);
            $userOverrides = $overrides->get($user->id, collect())->keyBy('permission_id');
            $effective = [];
            $overrideLabels = [];
            $allowedModules = [];

            foreach ($permissions as $permission) {
                $roleAllowed = $role === UserRole::SUPER_ADMIN->value
                    || in_array($role, $permission->allowed_roles ?? [], true);

                if (!$roleAllowed) {
                    continue;
                }

                $override = $userOverrides->get($permission->id);
                $default = (bool) ($roleDefaults->get($role.':'.$permission->id)?->is_allowed ?? false);
                $isAllowed = $user->is_active && (
                    $role === UserRole::SUPER_ADMIN->value
                        ? true
                        : ($override?->effect === 'deny'
                            ? false
                            : ($override?->effect === 'allow' ? true : $default))
                );

                if ($override) {
                    $overrideLabels[] = $permission->label.' = '.strtoupper($override->effect);
                }

                if ($isAllowed) {
                    $effective[] = $permission->label;
                    $allowedModules[$permission->module] = true;
                }
            }

            return [
                $user->name,
                $user->email,
                $this->roleLabel($role),
                $user->is_active ? 'Active' : 'Inactive',
                $user->teams->pluck('name')->implode(', '),
                $role === UserRole::SUPER_ADMIN->value ? 'All modules' : implode(', ', array_keys($allowedModules)),
                implode('; ', $effective),
                implode('; ', $overrideLabels),
                $this->formatDate($user->login_sessions_max_login_at),
                $this->formatDate(max((string) ($user->access_audit_logs_max_created_at ?? ''), (string) ($roleTemplateChanges[$role] ?? ''))),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'User', 'Email', 'Role', 'Account Status', 'Assigned Teams',
            'Allowed Modules', 'Effective Permissions', 'Individual Overrides',
            'Last Login', 'Last Permission Change',
        ];
    }

    private function roleLabel(string $role): string
    {
        return match ($role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Admin / TL',
            'mis' => 'MIS',
            'qa' => 'QA',
            'counsellor' => 'Counsellor',
            default => ucfirst(str_replace('_', ' ', $role)),
        };
    }

    private function formatDate(mixed $value): string
    {
        return $value ? \Illuminate\Support\Carbon::parse($value)->timezone(config('app.timezone'))->format('d M Y, h:i A') : '';
    }
}
