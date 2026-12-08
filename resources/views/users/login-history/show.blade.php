@extends('layouts.app')

@section('title', 'Login History - ' . $user->name)

@section('content')
@php
    $formatDuration = function ($seconds) {
        $seconds = max(0, (int) $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        return $hours > 0 ? $hours . 'h ' . $minutes . 'm' : $minutes . 'm';
    };
    $formatDate = function ($value) {
        return $value ? $value->timezone(config('app.timezone', 'Asia/Kolkata'))->format('d M Y, h:i A') : '—';
    };
@endphp

<style>
.user-history-page{color:#142b4d;font-family:inherit}
.user-history-header{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:17px;padding:20px 24px;border-radius:14px;background:linear-gradient(110deg,#172b4d,#244a82);color:#fff}
.user-history-header h1{margin:0;font-size:25px;font-weight:750}.user-history-header p{margin:6px 0 0;color:#d8e7fb;font-size:12px}
.user-history-actions{display:flex;gap:8px;flex-wrap:wrap}.user-history-actions a{display:inline-flex;align-items:center;min-height:36px;padding:0 12px;border:1px solid rgba(255,255,255,.35);border-radius:8px;background:rgba(255,255,255,.1);color:#fff;text-decoration:none;font-size:11px;font-weight:750}
.user-history-cards{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:11px;margin-bottom:16px}.user-history-card{padding:15px;border:1px solid #dce7f7;border-radius:12px;background:#fff}.user-history-card span{display:block;color:#7185a3;font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.07em}.user-history-card strong{display:block;margin-top:7px;color:#102b50;font-size:22px;font-weight:800}
.user-history-table-card{border:1px solid #dce7f7;border-radius:13px;background:#fff;overflow:hidden}.user-history-table-head{padding:16px 18px;border-bottom:1px solid #e8eef7;background:#f8fbff}.user-history-table-head h2{margin:0;color:#173454;font-size:15px;font-weight:800}.user-history-scroll{overflow-x:auto}.user-history-table{width:100%;min-width:1080px;border-collapse:collapse}.user-history-table th{padding:12px;background:#f3f7fd;color:#617894;font-size:9px;text-align:left;text-transform:uppercase;letter-spacing:.07em;white-space:nowrap}.user-history-table td{padding:12px;border-top:1px solid #edf1f7;color:#344b68;font-size:11px;vertical-align:middle}.user-history-ip{font-family:Consolas,monospace;font-size:10px}.user-history-status{display:inline-flex;padding:4px 8px;border-radius:999px;font-size:9px;font-weight:800;text-transform:capitalize;white-space:nowrap}.user-history-status.active{background:#eafaf1;color:#12804c}.user-history-status.idle{background:#fff7e8;color:#99600a}.user-history-status.logged_out{background:#f1f5f9;color:#52657b}.user-history-status.interrupted{background:#fff1f2;color:#be123c}.user-history-muted{color:#8798ad;font-size:10px}.user-history-pagination{padding:14px 18px;border-top:1px solid #edf1f7}
@media(max-width:1000px){.user-history-cards{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:700px){.user-history-header{align-items:flex-start;flex-direction:column;padding:17px}.user-history-header h1{font-size:21px}.user-history-cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
</style>

<div class="user-history-page">
    <header class="user-history-header">
        <div>
            <h1>{{ $user->name }}</h1>
            <p>{{ $user->email }} · {{ $user->role?->value ?? $user->role }} · Individual login history (IST)</p>
        </div>
        <div class="user-history-actions"><a href="{{ route('users.login-history.index') }}">All Login History</a><a href="{{ route('users') }}">User Management</a></div>
    </header>

    <section class="user-history-cards">
        <div class="user-history-card"><span>Total Sessions</span><strong>{{ number_format($summary['sessions']) }}</strong></div>
        <div class="user-history-card"><span>Last Login</span><strong style="font-size:14px">{{ $summary['last_login_at'] ? \Illuminate\Support\Carbon::parse($summary['last_login_at'])->timezone(config('app.timezone', 'Asia/Kolkata'))->format('d M, h:i A') : 'Never' }}</strong></div>
        <div class="user-history-card"><span>Active Today</span><strong>{{ $formatDuration($summary['active_seconds_today']) }}</strong></div>
        <div class="user-history-card"><span>Total Active Time</span><strong>{{ $formatDuration($summary['active_seconds_total']) }}</strong></div>
        <div class="user-history-card"><span>Total Idle Time</span><strong>{{ $formatDuration($summary['idle_seconds_total']) }}</strong></div>
    </section>

    <section class="user-history-table-card">
        <div class="user-history-table-head"><h2>Login Sessions · {{ $sessions->total() }} records</h2></div>
        <div class="user-history-scroll">
            <table class="user-history-table">
                <thead><tr><th>Login</th><th>Logout / End</th><th>IP Address</th><th>Browser</th><th>Device</th><th>Active Time</th><th>Idle Time</th><th>Total Duration</th><th>Status</th><th>End Reason</th></tr></thead>
                <tbody>
                @forelse($sessions as $session)
                    @php
                        $end = $session->logout_at ?? $session->ended_at ?? $session->last_seen_at ?? $session->login_at;
                        $duration = $session->login_at && $end ? (int) $session->login_at->diffInSeconds($end) : 0;
                    @endphp
                    <tr>
                        <td>{{ $formatDate($session->login_at) }}</td>
                        <td>{{ $formatDate($session->logout_at ?? $session->ended_at) }}@if($session->end_reason)<span class="user-history-muted">{{ str_replace('_',' ',$session->end_reason) }}</span>@endif</td>
                        <td class="user-history-ip">{{ $session->ip_address ?: 'Not available' }}</td>
                        <td>{{ $session->browser_name ?: 'Unknown' }}</td>
                        <td>{{ ucfirst($session->device_type ?: 'Unknown') }}</td>
                        <td>{{ $formatDuration($session->active_seconds_total ?? 0) }}</td>
                        <td>{{ $formatDuration($session->idle_seconds_total ?? 0) }}</td>
                        <td>{{ $formatDuration($duration) }}</td>
                        <td><span class="user-history-status {{ $session->session_status }}">{{ str_replace('_',' ',$session->session_status) }}</span></td>
                        <td>{{ $session->end_reason ? str_replace('_',' ',$session->end_reason) : '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" style="padding:32px;text-align:center;color:#8798ad">No login sessions have been recorded for this account yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if($sessions->hasPages())<div class="user-history-pagination">{{ $sessions->links() }}</div>@endif
    </section>
</div>
@endsection
