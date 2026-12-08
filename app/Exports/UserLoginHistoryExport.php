<?php

namespace App\Exports;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserLoginHistoryExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private readonly Builder $sessions)
    {
    }

    public function query(): Builder
    {
        // A unique secondary order keeps chunked XLSX export deterministic.
        return $this->sessions
            ->orderBy('user_login_sessions.id');
    }

    public function headings(): array
    {
        return [
            'User Name',
            'Email',
            'Role',
            'IP Address',
            'Browser',
            'Device',
            'Login At (IST)',
            'Logout At (IST)',
            'Last Seen At (IST)',
            'Total Session Duration',
            'Active Screen Time',
            'Idle Time',
            'Session Status',
            'End Reason',
        ];
    }

    public function map(mixed $session): array
    {
        $end = $session->logout_at
            ?? $session->ended_at
            ?? $session->last_seen_at
            ?? $session->login_at;

        $durationSeconds = ($session->login_at && $end)
            ? (int) $session->login_at->diffInSeconds($end)
            : 0;

        return [
            $session->user_name,
            $session->user_email,
            match ($session->user_role) {
                'super_admin' => 'Super Admin',
                'admin' => 'Admin / TL',
                'mis' => 'MIS',
                'qa' => 'QA',
                'counsellor' => 'Counsellor',
                default => ucwords(str_replace('_', ' ', (string) $session->user_role)),
            },
            $session->ip_address,
            $session->browser_name,
            $session->device_type,
            $this->formatDate($session->login_at),
            $this->formatDate($session->logout_at),
            $this->formatDate($session->last_seen_at),
            $this->formatDuration($durationSeconds),
            $this->formatDuration((int) ($session->active_seconds_total ?? 0)),
            $this->formatDuration((int) ($session->idle_seconds_total ?? 0)),
            str_replace('_', ' ', (string) $session->session_status),
            str_replace('_', ' ', (string) $session->end_reason),
        ];
    }

    private function formatDate(mixed $value): string
    {
        if (!$value) {
            return '';
        }

        if ($value instanceof CarbonInterface) {
            return $value->timezone(config('app.timezone', 'Asia/Kolkata'))->format('d M Y, h:i:s A');
        }

        return (string) $value;
    }

    private function formatDuration(int $seconds): string
    {
        $seconds = max(0, $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $remainingSeconds = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%dh %02dm', $hours, $minutes);
        }

        if ($minutes > 0) {
            return sprintf('%dm %02ds', $minutes, $remainingSeconds);
        }

        return $remainingSeconds . 's';
    }
}
