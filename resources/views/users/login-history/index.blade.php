@extends('layouts.app')

@section('title', 'User Activity & Access Monitoring')

@section('content')
@php
    $timezone = config('app.timezone', 'Asia/Kolkata');
    $formatDuration = function ($seconds) {
        $seconds = max(0, (int) $seconds);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        return $hours > 0 ? $hours . 'h ' . $minutes . 'm' : $minutes . 'm';
    };
    $formatDate = function ($value) use ($timezone) {
        if (!$value) return '—';
        return \Illuminate\Support\Carbon::parse($value, $timezone)
            ->timezone($timezone)->format('d M Y, h:i A');
    };
    $roleLabel = function ($role) {
        return match ((string) $role) {
            'super_admin' => 'Manager',
            'admin' => 'Admin / TL',
            'mis' => 'MIS',
            'qa' => 'QA',
            'counsellor' => 'Counsellor',
            default => ucwords(str_replace('_', ' ', (string) $role)),
        };
    };
@endphp

<style>
.login-history-page{color:#142b4d;font-family:inherit}
.login-history-header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:16px;padding:20px 24px;border-radius:14px;background:linear-gradient(110deg,#172b4d,#244a82);color:#fff}
.login-history-header h1{margin:0;font-size:26px;font-weight:750;letter-spacing:-.03em}
.login-history-header p{margin:6px 0 0;color:#d8e7fb;font-size:12px}
.login-history-header-actions{display:flex;gap:8px;flex-wrap:wrap}
.login-history-btn{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 13px;border:1px solid rgba(255,255,255,.35);border-radius:8px;background:rgba(255,255,255,.1);color:#fff;text-decoration:none;font-size:11px;font-weight:750}
.login-history-btn.primary{background:#fff;color:#1e477e;border-color:#fff}
.login-history-cards{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:10px;margin-bottom:15px}
.login-history-card{padding:14px 15px;border:1px solid #dce7f7;border-radius:12px;background:linear-gradient(145deg,#fff,#f8fbff);box-shadow:0 4px 13px rgba(28,65,110,.04);min-width:0}
.login-history-card span{display:block;color:#7185a3;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
.login-history-card strong{display:block;margin-top:7px;color:#102b50;font-size:22px;font-weight:800;font-variant-numeric:tabular-nums}
.login-history-card small{display:block;margin-top:4px;color:#8294aa;font-size:9px;line-height:1.4}
.login-history-tabs{display:flex;gap:6px;flex-wrap:wrap;margin:0 0 15px;padding:6px;border:1px solid #dce7f7;border-radius:11px;background:#fff}
.login-history-tab{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:0 14px;border-radius:8px;color:#526985;text-decoration:none;font-size:11px;font-weight:750;white-space:nowrap}
.login-history-tab:hover{background:#f3f7fd;color:#245bd1}
.login-history-tab.active{background:#eaf2ff;color:#1d4ed8;box-shadow:inset 0 0 0 1px #cfe0ff}
.login-history-filter,.login-history-table-card,.login-history-note{margin-bottom:15px;border:1px solid #dce7f7;border-radius:13px;background:#fff;box-shadow:0 4px 14px rgba(28,65,110,.04);overflow:hidden}
.login-history-filter{padding:15px}
.login-history-filters{display:grid;grid-template-columns:1.5fr repeat(5,minmax(110px,1fr)) auto;gap:9px;align-items:end}
.login-history-filters label{display:block;margin-bottom:5px;color:#60758f;font-size:9px;font-weight:800;text-transform:uppercase;letter-spacing:.07em}
.login-history-filters input,.login-history-filters select{width:100%;height:38px;border:1px solid #d9e3f0;border-radius:8px;padding:0 10px;background:#fbfdff;color:#263f5e;font:inherit;font-size:11px;min-width:0}
.login-history-submit{height:38px;padding:0 14px;border:0;border-radius:8px;background:#2563eb;color:#fff;font-size:11px;font-weight:750;cursor:pointer}
.login-history-reset{display:inline-flex;align-items:center;height:38px;padding:0 12px;border:1px solid #d9e3f0;border-radius:8px;color:#415b78;text-decoration:none;font-size:11px;font-weight:700}
.login-history-table-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 18px;border-bottom:1px solid #e8eef7;background:#f8fbff}
.login-history-table-head h2{margin:0;color:#173454;font-size:15px;font-weight:800}
.login-history-table-head p{margin:4px 0 0;color:#8496ad;font-size:10px}
.login-history-scroll{overflow-x:auto}
.login-history-table{width:100%;min-width:1050px;border-collapse:collapse}
.login-history-table th{padding:12px 13px;background:#f3f7fd;color:#617894;border-bottom:1px solid #e1eaf5;text-align:left;font-size:9px;font-weight:800;letter-spacing:.07em;text-transform:uppercase;white-space:nowrap}
.login-history-table td{padding:12px 13px;border-bottom:1px solid #edf1f7;color:#344b68;font-size:11px;vertical-align:middle}
.login-history-table tr:last-child td{border-bottom:0}
.login-history-user{font-weight:800;color:#173454}
.login-history-muted{display:block;margin-top:3px;color:#8798ad;font-size:10px}
.login-history-ip{font-family:Consolas,monospace;font-size:10px;color:#425a78}
.login-history-status{display:inline-flex;padding:4px 8px;border-radius:999px;font-size:9px;font-weight:800;text-transform:capitalize;white-space:nowrap}
.login-history-status.active{background:#eafaf1;border:1px solid #b9efd0;color:#12804c}
.login-history-status.idle{background:#fff7e8;border:1px solid #f5d89a;color:#99600a}
.login-history-status.logged_out{background:#f1f5f9;border:1px solid #d9e1ea;color:#52657b}
.login-history-status.interrupted{background:#fff1f2;border:1px solid #fecdd3;color:#be123c}
.login-history-link{display:inline-flex;align-items:center;min-height:29px;padding:0 9px;border:1px solid #c8dcff;border-radius:7px;background:#eff6ff;color:#245bd1;text-decoration:none;font-size:10px;font-weight:750;white-space:nowrap}
.login-history-empty{padding:35px 15px;text-align:center;color:#8798ad;font-size:12px}
.login-history-pagination{padding:14px 18px;border-top:1px solid #edf1f7}
.login-history-mini-cards{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:15px}
.login-history-mini-card{padding:13px 15px;border:1px solid #dce7f7;border-radius:11px;background:#fff}
.login-history-mini-card span{display:block;color:#7185a3;font-size:9px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}
.login-history-mini-card strong{display:block;margin-top:6px;color:#173454;font-size:21px;font-weight:800}
.login-history-note{padding:12px 15px;color:#526985;font-size:11px;line-height:1.55;background:#f8fbff}
.login-history-note.warning{border-color:#f3dfb6;background:#fffaf0;color:#805b19}
.login-history-level{display:inline-flex;padding:4px 8px;border-radius:999px;font-size:9px;font-weight:800;white-space:nowrap}
.login-history-level.no_record{background:#f1f5f9;color:#52657b;border:1px solid #d9e1ea}
.login-history-level.3_6{background:#fff7e8;color:#99600a;border:1px solid #f5d89a}
.login-history-level.7_14{background:#fff1e8;color:#b45309;border:1px solid #fed7aa}
.login-history-level.15_plus{background:#fff1f2;color:#be123c;border:1px solid #fecdd3}
.login-history-event{display:inline-flex;padding:4px 8px;border-radius:999px;background:#fff1f2;border:1px solid #fecdd3;color:#be123c;font-size:9px;font-weight:800}
@media(max-width:1400px){.login-history-cards{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:1200px){.login-history-filters{grid-template-columns:repeat(3,minmax(0,1fr))}.login-history-filters .wide{grid-column:span 2}}
@media(max-width:850px){.login-history-mini-cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:700px){.login-history-header{align-items:flex-start;flex-direction:column;padding:17px}.login-history-header h1{font-size:22px}.login-history-cards{grid-template-columns:repeat(2,minmax(0,1fr))}.login-history-filters{grid-template-columns:1fr}.login-history-filters .wide{grid-column:auto}.login-history-tabs{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))}.login-history-tab{padding:0 8px}.login-history-mini-cards{grid-template-columns:repeat(2,minmax(0,1fr))}}


/* ------------------------------------------------------------------
   Unified dashboard finish
   Keep typography, sizing and spacing consistent with the other pages.
   All page text uses regular 400 weight; visual hierarchy comes from size/colour.
   ------------------------------------------------------------------ */
.login-history-page,
.login-history-page *,
.login-history-page *::before,
.login-history-page *::after {
    font-family: Inter, "Segoe UI Variable", "Segoe UI", Roboto, Arial, sans-serif !important;
    font-weight: 400 !important;
    font-style: normal !important;
    font-synthesis: none !important;
    -webkit-text-stroke: 0 !important;
    text-shadow: none !important;
    box-sizing: border-box;
}

.login-history-page {
    color: #243b59;
    font-size: 12px !important;
    line-height: 1.45;
}

/* Main banner follows the same navy-to-blue dashboard header treatment. */
.login-history-header {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    box-shadow: 0 7px 20px rgba(23, 43, 77, .10);
}

.login-history-header::before,
.login-history-header::after {
    content: "";
    position: absolute;
    z-index: -1;
    border: 1px solid rgba(255, 255, 255, .10);
    border-radius: 50%;
    pointer-events: none;
}

.login-history-header::before {
    width: 260px;
    height: 260px;
    top: -178px;
    right: 95px;
}

.login-history-header::after {
    width: 185px;
    height: 185px;
    top: -135px;
    right: 132px;
}

.login-history-header > div {
    position: relative;
    z-index: 1;
}

.login-history-header h1 {
    font-size: clamp(25px, 2.1vw, 29px) !important;
    line-height: 1.2;
    letter-spacing: -.025em;
}

.login-history-header p {
    font-size: 12px !important;
    line-height: 1.5;
}

/* Summary cards use the top-edge accent, fading gently into white. */
.login-history-card,
.login-history-mini-card {
    position: relative;
    overflow: hidden;
    padding-top: 17px;
}

.login-history-card::before,
.login-history-mini-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, #2563eb 0%, #68a5f7 42%, rgba(219, 234, 254, 0) 100%);
    pointer-events: none;
}

.login-history-card span,
.login-history-mini-card span,
.login-history-filters label,
.login-history-table th {
    font-size: 9px !important;
    line-height: 1.4;
    letter-spacing: .075em;
}

.login-history-card strong,
.login-history-mini-card strong {
    font-size: 25px !important;
    line-height: 1.1;
    font-variant-numeric: tabular-nums;
}

.login-history-card small,
.login-history-table-head p,
.login-history-muted {
    font-size: 10px !important;
    line-height: 1.45;
}

/* Tabs and controls */
.login-history-btn,
.login-history-tab,
.login-history-submit,
.login-history-reset {
    font-size: 11px !important;
    line-height: 1.35;
}

.login-history-filters input,
.login-history-filters select {
    font-size: 12px !important;
    line-height: 1.4;
}

.login-history-table-head h2 {
    font-size: 14px !important;
    line-height: 1.35;
}

/* Table content matches the compact directory tables on other pages. */
.login-history-table td {
    font-size: 10px !important;
    line-height: 1.45;
}

.login-history-user,
.login-history-ip {
    font-size: 10px !important;
}

.login-history-ip {
    font-family: Consolas, "Courier New", monospace !important;
}

.login-history-status,
.login-history-level,
.login-history-event {
    font-size: 9px !important;
    line-height: 1.4;
}

.login-history-link {
    font-size: 10px !important;
}

.login-history-note,
.login-history-empty {
    font-size: 10px !important;
    line-height: 1.5;
}

.login-history-pagination,
.login-history-pagination * {
    font-size: 10px !important;
    font-weight: 400 !important;
}

@media (max-width: 700px) {
    .login-history-header h1 {
        font-size: 23px !important;
    }

    .login-history-card strong,
    .login-history-mini-card strong {
        font-size: 23px !important;
    }
}


/* Heading contrast refinement: keep the banner title white for contrast,
   while making section headings and structural labels dark black. */
.login-history-table-head h2,
.login-history-card span,
.login-history-mini-card span {
    color: #111827 !important;
}

.login-history-filters label,
.login-history-table th {
    color: #1f2937 !important;
}

</style>

<div class="login-history-page">
    <header class="login-history-header">
        <div>
            <h1>User Activity &amp; Access Monitoring</h1>
            <p>Review successful logins, daily application activity, inactivity patterns and security events. All timestamps use {{ $timezone }}.</p>
        </div>
        <div class="login-history-header-actions">
            <a class="login-history-btn" href="{{ route('users') }}">Back to User Management</a>
            @if($tab === 'sessions')
                <a class="login-history-btn primary" href="{{ route('users.login-history.export', request()->query()) }}">Export Excel</a>
            @endif
        </div>
    </header>

    <section class="login-history-cards">
        <div class="login-history-card"><span>Active Sessions</span><strong>{{ number_format($summary['active_sessions']) }}</strong><small>Recently active dashboard sessions</small></div>
        <div class="login-history-card"><span>Idle Sessions</span><strong>{{ number_format($summary['idle_sessions']) }}</strong><small>Signed in, no recent interaction</small></div>
        <div class="login-history-card"><span>Logins Today</span><strong>{{ number_format($summary['logins_today']) }}</strong><small>Successful login sessions</small></div>
        <div class="login-history-card"><span>Active Time Today</span><strong>{{ $formatDuration($summary['active_seconds_today']) }}</strong><small>Combined dashboard active time</small></div>
        <div class="login-history-card"><span>No Recorded Login</span><strong>{{ number_format($summary['no_recorded_login']) }}</strong><small>Active accounts with no login captured since tracking began</small></div>
        <div class="login-history-card"><span>Failed Attempts · 24h</span><strong>{{ number_format($summary['failed_attempts_24h']) }}</strong><small>Unsuccessful or rate-limited sign-in attempts</small></div>
    </section>

    <nav class="login-history-tabs" aria-label="Login history sections">
        <a class="login-history-tab {{ $tab === 'sessions' ? 'active' : '' }}" href="{{ route('users.login-history.index', ['tab' => 'sessions']) }}">Login Sessions</a>
        <a class="login-history-tab {{ $tab === 'daily' ? 'active' : '' }}" href="{{ route('users.login-history.index', ['tab' => 'daily']) }}">Daily Activity</a>
        <a class="login-history-tab {{ $tab === 'inactivity' ? 'active' : '' }}" href="{{ route('users.login-history.index', ['tab' => 'inactivity']) }}">Inactivity Alerts</a>
        <a class="login-history-tab {{ $tab === 'security' ? 'active' : '' }}" href="{{ route('users.login-history.index', ['tab' => 'security']) }}">Security Monitoring</a>
    </nav>

    @if($tab === 'sessions')
        <section class="login-history-filter">
            <form method="GET" action="{{ route('users.login-history.index') }}" class="login-history-filters">
                <input type="hidden" name="tab" value="sessions">
                <div class="wide"><label for="login-search">Search user or IP</label><input id="login-search" type="text" name="search" value="{{ $filters['search'] }}" placeholder="Name, email or IP address"></div>
                <div><label for="login-role">Role</label><select id="login-role" name="role"><option value="all">All roles</option>@foreach(['super_admin'=>'Manager','admin'=>'Admin / TL','mis'=>'MIS','qa'=>'QA','counsellor'=>'Counsellor'] as $value=>$label)<option value="{{ $value }}" @selected($filters['role']===$value)>{{ $label }}</option>@endforeach</select></div>
                <div><label for="login-status">Session status</label><select id="login-status" name="status"><option value="all">All statuses</option>@foreach(['active'=>'Active','idle'=>'Idle','logged_out'=>'Logged out','interrupted'=>'Interrupted'] as $value=>$label)<option value="{{ $value }}" @selected($filters['status']===$value)>{{ $label }}</option>@endforeach</select></div>
                <div><label for="login-from">Login from</label><input id="login-from" type="date" name="date_from" value="{{ $filters['date_from'] }}"></div>
                <div><label for="login-to">Login to</label><input id="login-to" type="date" name="date_to" value="{{ $filters['date_to'] }}"></div>
                <div><label for="login-ip">IP contains</label><input id="login-ip" type="text" name="ip" value="{{ $filters['ip'] }}" placeholder="IP address"></div>
                <div style="display:flex;gap:6px"><button class="login-history-submit" type="submit">Filter</button><a class="login-history-reset" href="{{ route('users.login-history.index', ['tab' => 'sessions']) }}">Reset</a></div>
            </form>
        </section>

        <section class="login-history-table-card">
            <div class="login-history-table-head"><div><h2>Recorded Login Sessions</h2><p>{{ $sessions->total() }} session records found</p></div></div>
            <div class="login-history-scroll">
                <table class="login-history-table">
                    <thead><tr><th>User</th><th>Role</th><th>Login</th><th>IP Address</th><th>Browser / Device</th><th>Active</th><th>Idle</th><th>Duration</th><th>Status</th><th>Details</th></tr></thead>
                    <tbody>
                    @forelse($sessions as $session)
                        @php
                            $end = $session->logout_at ?? $session->ended_at ?? $session->last_seen_at ?? $session->login_at;
                            $duration = $session->login_at && $end ? (int) $session->login_at->diffInSeconds($end) : 0;
                        @endphp
                        <tr>
                            <td><span class="login-history-user">{{ $session->user_name }}</span><span class="login-history-muted">{{ $session->user_email }}</span></td>
                            <td>{{ $roleLabel($session->user_role) }}</td>
                            <td>{{ $formatDate($session->login_at) }}</td>
                            <td><span class="login-history-ip">{{ $session->ip_address ?: 'Not available' }}</span></td>
                            <td>{{ $session->browser_name ?: 'Unknown' }}<span class="login-history-muted">{{ ucfirst($session->device_type ?: 'Unknown') }}</span></td>
                            <td>{{ $formatDuration($session->active_seconds_total ?? 0) }}</td>
                            <td>{{ $formatDuration($session->idle_seconds_total ?? 0) }}</td>
                            <td>{{ $formatDuration($duration) }}</td>
                            <td><span class="login-history-status {{ $session->session_status }}">{{ str_replace('_',' ',$session->session_status) }}</span></td>
                            <td>@if($session->user_id)<a class="login-history-link" href="{{ route('users.login-history.show', $session->user_id) }}">View user</a>@else<span class="login-history-muted">Deleted account</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="login-history-empty">No login history matches these filters. New sessions will appear after users sign in again.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($sessions->hasPages())<div class="login-history-pagination">{{ $sessions->links() }}</div>@endif
        </section>
    @elseif($tab === 'daily')
        <section class="login-history-filter">
            <form method="GET" action="{{ route('users.login-history.index') }}" class="login-history-filters">
                <input type="hidden" name="tab" value="daily">
                <div><label for="activity-date">Activity date (IST)</label><input id="activity-date" type="date" name="activity_date" value="{{ $activityDate }}"></div>
                <div><label for="activity-role">Role</label><select id="activity-role" name="activity_role"><option value="all">All roles</option>@foreach(['super_admin'=>'Manager','admin'=>'Admin / TL','mis'=>'MIS','qa'=>'QA','counsellor'=>'Counsellor'] as $value=>$label)<option value="{{ $value }}" @selected(request('activity_role','all')===$value)>{{ $label }}</option>@endforeach</select></div>
                <div class="wide"><label for="activity-search">Search user</label><input id="activity-search" type="text" name="activity_search" value="{{ request('activity_search') }}" placeholder="Name or email"></div>
                <div style="display:flex;gap:6px"><button class="login-history-submit" type="submit">Apply</button><a class="login-history-reset" href="{{ route('users.login-history.index', ['tab'=>'daily']) }}">Reset</a></div>
            </form>
        </section>

        <section class="login-history-mini-cards">
            <div class="login-history-mini-card"><span>Users Logged In</span><strong>{{ number_format($dailySummary['users_with_login']) }}</strong></div>
            <div class="login-history-mini-card"><span>Sessions Started</span><strong>{{ number_format($dailySummary['sessions_started']) }}</strong></div>
            <div class="login-history-mini-card"><span>Active App Time</span><strong>{{ $formatDuration($dailySummary['active_seconds']) }}</strong></div>
            <div class="login-history-mini-card"><span>Idle App Time</span><strong>{{ $formatDuration($dailySummary['idle_seconds']) }}</strong></div>
        </section>

        <section class="login-history-table-card">
            <div class="login-history-table-head"><div><h2>Daily User Activity</h2><p>Application activity for {{ \Illuminate\Support\Carbon::parse($activityDate)->format('d M Y') }} (IST). Users appear when a session started or activity was recorded on this date.</p></div></div>
            <div class="login-history-scroll">
                <table class="login-history-table" style="min-width:1050px">
                    <thead><tr><th>User</th><th>Role</th><th>First Login</th><th>Last Session Activity</th><th>Sessions Started</th><th>Active App Time</th><th>Idle App Time</th><th>Account</th></tr></thead>
                    <tbody>
                    @forelse($dailyActivity as $row)
                        <tr>
                            <td><span class="login-history-user">{{ $row->name }}</span><span class="login-history-muted">{{ $row->email }}</span></td>
                            <td>{{ $roleLabel($row->role) }}</td>
                            <td>{{ $formatDate($row->first_login_at) }}</td>
                            <td>{{ $formatDate($row->last_session_activity_at) }}</td>
                            <td>{{ number_format((int) ($row->sessions_started ?? 0)) }}</td>
                            <td>{{ $formatDuration($row->active_seconds ?? 0) }}</td>
                            <td>{{ $formatDuration($row->idle_seconds ?? 0) }}</td>
                            <td>{{ $row->is_active ? 'Active' : 'Inactive' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="login-history-empty">No recorded application activity for this date and filter.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($dailyActivity->hasPages())<div class="login-history-pagination">{{ $dailyActivity->links() }}</div>@endif
        </section>
    @elseif($tab === 'inactivity')
        <section class="login-history-mini-cards">
            <div class="login-history-mini-card"><span>No Recorded Login</span><strong>{{ number_format($inactivityCounts['no_record']) }}</strong></div>
            <div class="login-history-mini-card"><span>Last Login · 3–6 Days</span><strong>{{ number_format($inactivityCounts['3_6']) }}</strong></div>
            <div class="login-history-mini-card"><span>Last Login · 7–14 Days</span><strong>{{ number_format($inactivityCounts['7_14']) }}</strong></div>
            <div class="login-history-mini-card"><span>Last Login · 15+ Days</span><strong>{{ number_format($inactivityCounts['15_plus']) }}</strong></div>
        </section>
        <div class="login-history-note">These are informational follow-up alerts for currently active accounts. “No Recorded Login” means no login has been captured since tracking was installed; earlier activity cannot be reconstructed. This page does not automatically deactivate accounts.</div>
        <section class="login-history-filter">
            <form method="GET" action="{{ route('users.login-history.index') }}" class="login-history-filters">
                <input type="hidden" name="tab" value="inactivity">
                <div><label for="inactivity-level">Inactivity level</label><select id="inactivity-level" name="inactivity_level"><option value="all" @selected($inactivityLevel==='all')>All alerts</option><option value="no_record" @selected($inactivityLevel==='no_record')>No recorded login</option><option value="3_6" @selected($inactivityLevel==='3_6')>3–6 days</option><option value="7_14" @selected($inactivityLevel==='7_14')>7–14 days</option><option value="15_plus" @selected($inactivityLevel==='15_plus')>15+ days</option></select></div>
                <div><label for="inactivity-role">Role</label><select id="inactivity-role" name="inactivity_role"><option value="all">All roles</option>@foreach(['super_admin'=>'Manager','admin'=>'Admin / TL','mis'=>'MIS','qa'=>'QA','counsellor'=>'Counsellor'] as $value=>$label)<option value="{{ $value }}" @selected(request('inactivity_role','all')===$value)>{{ $label }}</option>@endforeach</select></div>
                <div class="wide"><label for="inactivity-search">Search user</label><input id="inactivity-search" type="text" name="inactivity_search" value="{{ request('inactivity_search') }}" placeholder="Name or email"></div>
                <div style="display:flex;gap:6px"><button class="login-history-submit" type="submit">Filter</button><a class="login-history-reset" href="{{ route('users.login-history.index', ['tab'=>'inactivity']) }}">Reset</a></div>
            </form>
        </section>
        <section class="login-history-table-card">
            <div class="login-history-table-head"><div><h2>Accounts Requiring Follow-up</h2><p>{{ $inactiveUsers->total() }} active accounts match this inactivity view</p></div></div>
            <div class="login-history-scroll">
                <table class="login-history-table" style="min-width:900px">
                    <thead><tr><th>User</th><th>Role</th><th>Last Recorded Login</th><th>Elapsed Since Login</th><th>Alert</th><th>History</th></tr></thead>
                    <tbody>
                    @forelse($inactiveUsers as $row)
                        @php
                            if (!$row->last_login_at) { $level = 'no_record'; $label = 'No recorded login'; $elapsed = '—'; }
                            else {
                                $hours = max(0, (int) $row->hours_since_login);
                                $days = intdiv($hours, 24);
                                $elapsed = $days . ' days, ' . ($hours % 24) . ' hours';
                                if ($days >= 15) { $level = '15_plus'; $label = '15+ days'; }
                                elseif ($days >= 7) { $level = '7_14'; $label = '7–14 days'; }
                                else { $level = '3_6'; $label = '3–6 days'; }
                            }
                        @endphp
                        <tr>
                            <td><span class="login-history-user">{{ $row->name }}</span><span class="login-history-muted">{{ $row->email }}</span></td>
                            <td>{{ $roleLabel($row->role) }}</td>
                            <td>{{ $formatDate($row->last_login_at) }}</td>
                            <td>{{ $elapsed }}</td>
                            <td><span class="login-history-level {{ $level }}">{{ $label }}</span></td>
                            <td><a class="login-history-link" href="{{ route('users.login-history.show', $row->id) }}">View history</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="login-history-empty">No active accounts match this inactivity level.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($inactiveUsers->hasPages())<div class="login-history-pagination">{{ $inactiveUsers->links() }}</div>@endif
        </section>
    @elseif($tab === 'security')
        <section class="login-history-mini-cards">
            <div class="login-history-mini-card"><span>Failed Attempts · 24h</span><strong>{{ number_format($securitySummary['failed_24h']) }}</strong></div>
            <div class="login-history-mini-card"><span>Rate Limited · 24h</span><strong>{{ number_format($securitySummary['rate_limited_24h']) }}</strong></div>
            <div class="login-history-mini-card"><span>First-seen IPs · 30d</span><strong>{{ number_format($securitySummary['new_ips_30d']) }}</strong></div>
            <div class="login-history-mini-card"><span>Account Security Events · 24h</span><strong>{{ number_format($securitySummary['account_events_24h'] ?? 0) }}</strong></div>
            <div class="login-history-mini-card"><span>High-risk Events · 24h</span><strong>{{ number_format($securitySummary['high_risk_24h'] ?? 0) }}</strong></div>
        </section>
        <div class="login-history-note warning">A first-seen IP is a review prompt, not proof of suspicious activity. Mobile networks, home broadband and office networks can change IP addresses. Review the user, time and device context before taking action. Failed attempts never store passwords.</div>
        <section class="login-history-filter">
            <form method="GET" action="{{ route('users.login-history.index') }}" class="login-history-filters">
                <input type="hidden" name="tab" value="security">
                <div class="wide"><label for="security-search">Search email, user, event or IP</label><input id="security-search" type="text" name="security_search" value="{{ $securitySearch }}" placeholder="Email, user name, event or IP address"></div>
                <div><label for="security-severity">Severity</label><select id="security-severity" name="security_severity"><option value="all" @selected(($securitySeverity ?? 'all') === 'all')>All severities</option><option value="info" @selected(($securitySeverity ?? 'all') === 'info')>Information</option><option value="warning" @selected(($securitySeverity ?? 'all') === 'warning')>Warning</option><option value="high" @selected(($securitySeverity ?? 'all') === 'high')>High</option></select></div>
                <div style="display:flex;gap:6px"><button class="login-history-submit" type="submit">Filter</button><a class="login-history-reset" href="{{ route('users.login-history.index', ['tab'=>'security']) }}">Reset</a></div>
            </form>
        </section>

        @if(!$securityTableReady)
            <div class="login-history-note warning">The failed-login table has not been created yet. Run the SQL script supplied with this patch in your local database before testing failed-login monitoring.</div>
        @endif

        <section class="login-history-table-card">
            <div class="login-history-table-head"><div><h2>Failed Login Attempts</h2><p>Unsuccessful sign-in attempts recorded during the last 30 days</p></div></div>
            <div class="login-history-scroll">
                <table class="login-history-table" style="min-width:850px">
                    <thead><tr><th>Attempted Email</th><th>Matched Account</th><th>IP Address</th><th>Event</th><th>Attempted At</th></tr></thead>
                    <tbody>
                    @if($failedLoginEvents)
                        @forelse($failedLoginEvents as $event)
                            <tr>
                                <td>{{ $event->attempted_email }}</td>
                                <td>{{ $event->account_name ?: ($event->user_id ? 'Account no longer available' : 'No matching account') }}</td>
                                <td><span class="login-history-ip">{{ $event->ip_address ?: 'Not available' }}</span></td>
                                <td><span class="login-history-event">{{ $event->event_type === 'rate_limited' ? 'Rate limited' : 'Invalid credentials' }}</span></td>
                                <td>{{ $formatDate($event->attempted_at) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="login-history-empty">No failed login attempts recorded in the last 30 days.</td></tr>
                        @endforelse
                    @else
                        <tr><td colspan="5" class="login-history-empty">Failed-login monitoring is not configured yet.</td></tr>
                    @endif
                    </tbody>
                </table>
            </div>
            @if($failedLoginEvents && $failedLoginEvents->hasPages())<div class="login-history-pagination">{{ $failedLoginEvents->links() }}</div>@endif
        </section>

        @if(!$accountSecurityTableReady)
            <div class="login-history-note warning">Account security event monitoring is not installed yet. Run the included database migration before testing email-change monitoring.</div>
        @else
            <section class="login-history-table-card">
                <div class="login-history-table-head"><div><h2>Account Security Events</h2><p>{{ $accountSecurityEvents->total() }} account security events recorded in the last 30 days</p></div></div>
                <div class="login-history-scroll">
                    <table class="login-history-table" style="min-width:1150px">
                        <thead><tr><th>Account</th><th>Event</th><th>Severity</th><th>Previous Email</th><th>Requested / New Email</th><th>IP Address</th><th>Time</th></tr></thead>
                        <tbody>
                        @forelse($accountSecurityEvents as $event)
                            @php
                                $eventLabels = [
                                    'email_change_requested' => 'Email change requested',
                                    'email_change_otp_resent' => 'Verification code resent',
                                    'email_change_otp_failed' => 'Incorrect verification code',
                                    'email_change_otp_expired' => 'Verification code expired',
                                    'email_change_completed' => 'Email change completed',
                                    'email_change_cancelled' => 'Pending email change cancelled',
                                    'email_change_password_failed' => 'Current password rejected',
                                    'email_change_validation_rejected' => 'Email change validation rejected',
                                    'email_change_duplicate_rejected' => 'Duplicate email rejected',
                                    'email_change_rate_limited' => 'Email change rate limited',
                                    'email_change_delivery_failed' => 'Verification email delivery failed',
                                    'email_change_storage_failed' => 'Email-change storage failure',
                                    'email_change_mail_not_configured' => 'Email delivery not configured',
                                    'email_change_old_address_notification_failed' => 'Old-address notification failed',
                                    'email_change_request_notification_failed' => 'Change-request alert to old email failed',
                                    'pending_email_login_attempt' => 'Login attempted with pending email',
                                    'pending_email_password_reset' => 'Password reset attempted with pending email',
                                    'session_version_mismatch' => 'Revoked session attempted to continue',
                                    'admin_email_change_blocked' => 'Admin email-change bypass blocked',
                                ];
                            @endphp
                            <tr>
                                <td><span class="login-history-user">{{ $event->account_name ?: 'Account unavailable' }}</span><span class="login-history-muted">{{ $event->account_email ?: ($event->user_id ? 'Deleted account' : 'Unmatched account') }}</span></td>
                                <td>{{ $eventLabels[$event->event_type] ?? str_replace('_', ' ', ucfirst($event->event_type)) }}</td>
                                <td><span class="login-history-level {{ $event->severity }}">{{ ucfirst($event->severity) }}</span></td>
                                <td>{{ $event->old_email ?: '—' }}</td>
                                <td>{{ $event->attempted_email ?: '—' }}</td>
                                <td><span class="login-history-ip">{{ $event->ip_address ?: 'Not available' }}</span></td>
                                <td>{{ $formatDate($event->created_at) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="login-history-empty">No account security events match the selected filters in the last 30 days.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                @if($accountSecurityEvents->hasPages())<div class="login-history-pagination">{{ $accountSecurityEvents->links() }}</div>@endif
            </section>
        @endif

        <section class="login-history-table-card">
            <div class="login-history-table-head"><div><h2>First-seen IP Addresses</h2><p>First time an IP address was recorded for an account during the last 30 days</p></div></div>
            <div class="login-history-scroll">
                <table class="login-history-table" style="min-width:950px">
                    <thead><tr><th>User</th><th>Role</th><th>IP Address</th><th>Browser / Device</th><th>First Observed</th><th>Details</th></tr></thead>
                    <tbody>
                    @forelse($newIpLogins as $login)
                        <tr>
                            <td><span class="login-history-user">{{ $login->user_name }}</span><span class="login-history-muted">{{ $login->user_email }}</span></td>
                            <td>{{ $roleLabel($login->user_role) }}</td>
                            <td><span class="login-history-ip">{{ $login->ip_address }}</span></td>
                            <td>{{ $login->browser_name ?: 'Unknown' }}<span class="login-history-muted">{{ ucfirst($login->device_type ?: 'Unknown') }}</span></td>
                            <td>{{ $formatDate($login->login_at) }}</td>
                            <td>@if($login->user_id)<a class="login-history-link" href="{{ route('users.login-history.show', $login->user_id) }}">View user</a>@else<span class="login-history-muted">Deleted account</span>@endif</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="login-history-empty">No first-seen IP addresses were recorded in the last 30 days.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($newIpLogins->hasPages())<div class="login-history-pagination">{{ $newIpLogins->links() }}</div>@endif
        </section>
    @endif
</div>
@endsection
