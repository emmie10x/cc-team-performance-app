<?php

namespace App\Exports;

use App\Models\AccessAuditLog;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AccessAuditExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function query(): Builder
    {
        return AccessAuditLog::query()
            ->with(['actor:id,name,email', 'targetUser:id,name,email', 'permission:id,key,label'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'Changed At', 'Changed By', 'Target User', 'Target Role', 'Permission',
            'Action', 'Previous Value', 'New Value', 'Reason', 'IP Address',
        ];
    }

    public function map(mixed $log): array
    {
        return [
            $log->created_at?->timezone(config('app.timezone'))->format('d M Y, h:i:s A'),
            $log->actor?->name ?? 'System / deleted user',
            $log->targetUser?->name ?? 'Role template',
            $this->roleLabel((string) $log->target_role),
            $log->permission?->label ?? (string) ($log->metadata['permission_label'] ?? ''),
            str_replace('_', ' ', $log->action),
            $log->previous_value,
            $log->new_value,
            $log->reason,
            $log->ip_address,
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
            default => $role,
        };
    }
}
