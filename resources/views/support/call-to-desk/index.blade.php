@extends('layouts.app')

@section('title', 'Call to Desk')

@push('head')
<style>
.call-desk-page{max-width:1680px;margin:0 auto;padding:8px 4px 34px;color:#172b49;font-family:Inter,"Segoe UI",Roboto,Arial,sans-serif;font-size:13px}
.call-desk-page *{box-sizing:border-box}
.cd-header{display:flex;align-items:center;justify-content:space-between;gap:18px;margin:0 0 18px;padding:22px 26px;min-height:118px;border:1px solid #244879;border-radius:15px;background:linear-gradient(110deg,#172f52 0%,#1f477a 58%,#28568f 100%);color:#fff;box-shadow:0 8px 22px rgba(23,43,77,.11)}
.cd-eyebrow{margin:0 0 5px;color:#b8d2f5;font-size:10px;letter-spacing:.12em;text-transform:uppercase;font-weight:500}
.cd-header h1{margin:0;color:#fff;font-size:27px;line-height:1.2;font-weight:500;letter-spacing:-.025em}
.cd-header p{margin:7px 0 0;color:#d9e8fa;font-size:12px;font-weight:400}
.cd-card{margin:0 0 16px;border:1px solid #dce5f1;border-radius:13px;background:#fff;box-shadow:0 4px 16px rgba(25,49,84,.045);overflow:hidden}
.cd-card-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:15px 18px;border-bottom:1px solid #e7edf5;background:linear-gradient(110deg,#f3f7fd,#fff)}
.cd-card-head h2{margin:0;color:#18375f;font-size:15px;font-weight:500}
.cd-card-head p{margin:4px 0 0;color:#7a8ba2;font-size:11px;font-weight:400}
.cd-card-body{padding:16px 18px}
.cd-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin:0 0 16px}
.cd-stat{padding:15px 16px;border:1px solid #dce6f4;border-top:3px solid #3975ed;border-radius:11px;background:linear-gradient(145deg,#fff,#f7faff)}
.cd-stat:nth-child(2){border-top-color:#d59a36}.cd-stat:nth-child(3){border-top-color:#16a078}.cd-stat:nth-child(4){border-top-color:#7b8aa2}
.cd-stat-label{color:#70829b;font-size:10px;font-weight:500;letter-spacing:.06em;text-transform:uppercase}
.cd-stat-value{margin-top:7px;color:#17365e;font-size:25px;line-height:1.1;font-weight:500;font-variant-numeric:tabular-nums}
.cd-stat-note{margin-top:5px;color:#8291a5;font-size:10px}
.cd-alert{margin:0 0 13px;padding:10px 13px;border-radius:9px;font-size:12px;line-height:1.5}
.cd-alert-success{border:1px solid #ccebd9;background:#effaf4;color:#28734f}.cd-alert-error{border:1px solid #f3d8d1;background:#fff5f2;color:#a34b3b}
.cd-filter-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto auto;gap:10px;align-items:end}
.cd-field label{display:block;margin:0 0 6px;color:#60738f;font-size:10px;font-weight:500;letter-spacing:.045em;text-transform:uppercase}
.cd-field input,.cd-field select,.cd-note-input{width:100%;min-width:0;height:38px;padding:8px 10px;border:1px solid #d7e2f0;border-radius:8px;background:#fbfcfe;color:#233b5e;font-family:inherit;font-size:12px;font-weight:400}
.cd-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:36px;padding:8px 13px;border:1px solid #d3dfef;border-radius:8px;background:#fff;color:#385471;text-decoration:none;font-family:inherit;font-size:11px;font-weight:500;white-space:nowrap;cursor:pointer}
.cd-btn-primary{border-color:#2456d9;background:#2862e8;color:#fff}.cd-btn-primary:hover{background:#1e50c7}.cd-btn:disabled{opacity:.5;cursor:not-allowed}
.cd-recipient-toolbar{display:flex;align-items:end;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:12px}
.cd-bulk-controls{display:grid;grid-template-columns:minmax(220px,1fr) auto auto;gap:9px;align-items:end;padding:12px;border:1px solid #e2eaf5;border-radius:10px;background:#f8faff}
.cd-bulk-controls label{display:block;margin-bottom:6px;color:#61738d;font-size:10px;font-weight:500}
.cd-table-wrap{width:100%;overflow:auto;border:1px solid #e3eaf3;border-radius:10px}
.cd-table{width:100%;min-width:850px;border-collapse:collapse}
.cd-table thead th{padding:11px 12px;background:#f3f7fc;color:#6c7f98;text-align:left;font-size:10px;font-weight:500;letter-spacing:.055em;text-transform:uppercase;white-space:nowrap}
.cd-table tbody td{padding:11px 12px;border-top:1px solid #edf1f6;color:#405674;font-size:11px;vertical-align:middle}
.cd-table tbody tr:nth-child(even){background:#fbfcff}.cd-table tbody tr:hover{background:#f2f7ff}
.cd-person{color:#17365e;font-weight:500}.cd-sub{display:block;margin-top:3px;color:#8897aa;font-size:10px;font-weight:400}
.cd-status{display:inline-flex;align-items:center;gap:5px;padding:5px 8px;border-radius:999px;font-size:10px;font-weight:500;white-space:nowrap}
.cd-status-pending{background:#fff5e8;color:#9b6417;border:1px solid #f3dfbd}.cd-status-viewed{background:#eff5ff;color:#315d9f;border:1px solid #d5e4fb}.cd-status-responded{background:#eaf8f0;color:#20734c;border:1px solid #ccebd9}
.cd-row-actions{display:flex;align-items:center;gap:7px}.cd-note-input{height:32px;max-width:190px;font-size:10px}
.cd-empty{padding:24px;text-align:center;color:#8392a7;font-size:12px}
.cd-pagination{padding:12px 14px}
.cd-section-note{margin-top:9px;color:#8291a5;font-size:10px;line-height:1.5}
@media(max-width:1050px){.cd-filter-grid{grid-template-columns:repeat(3,minmax(0,1fr))}.cd-stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){.call-desk-page{padding:5px 0 24px}.cd-header{align-items:flex-start;flex-direction:column;padding:18px}.cd-header h1{font-size:23px}.cd-filter-grid{grid-template-columns:1fr 1fr}.cd-bulk-controls{grid-template-columns:1fr}.cd-stats{gap:8px}.cd-stat{padding:12px}.cd-card-body{padding:13px}}
</style>
@endpush

@section('content')
<div class="call-desk-page">
    <header class="cd-header">
        <div>
            <div class="cd-eyebrow">Support Centre</div>
            <h1>Call to Desk</h1>
            <p>Contact counsellors, request a review and follow each response from one workspace.</p>
        </div>
    </header>

    @if(session('success')) <div class="cd-alert cd-alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="cd-alert cd-alert-error">{{ session('error') }}</div> @endif
    @if($errors->any()) <div class="cd-alert cd-alert-error">{{ $errors->first() }}</div> @endif

    <section class="cd-stats" aria-label="Call to Desk summary">
        <div class="cd-stat"><div class="cd-stat-label">Pending Responses</div><div class="cd-stat-value">{{ number_format($pendingCount) }}</div><div class="cd-stat-note">Requests awaiting a counsellor response</div></div>
        <div class="cd-stat"><div class="cd-stat-label">Responded</div><div class="cd-stat-value">{{ number_format($respondedCount) }}</div><div class="cd-stat-note">Responses received in the selected scope</div></div>
        <div class="cd-stat"><div class="cd-stat-label">Calls Sent Today</div><div class="cd-stat-value">{{ number_format($sentTodayCount) }}</div><div class="cd-stat-note">Requests sent today</div></div>
        <div class="cd-stat"><div class="cd-stat-label">Active Counsellors</div><div class="cd-stat-value">{{ number_format($activeCounsellorCount) }}</div><div class="cd-stat-note">Available in the current team filter</div></div>
    </section>

    <section class="cd-card">
        <div class="cd-card-head"><div><h2>Find Counsellors & Filter Activity</h2><p>Search recipients and narrow the response history by team, status or date.</p></div></div>
        <div class="cd-card-body">
            <form method="GET" action="{{ route('support.call-to-desk.index') }}" class="cd-filter-grid">
                <div class="cd-field"><label for="cdSearch">Search</label><input id="cdSearch" type="search" name="search" value="{{ $search }}" placeholder="Counsellor, email, team or sender"></div>
                <div class="cd-field"><label for="cdTeam">CC Team</label><select id="cdTeam" name="team"><option value="">All accessible teams</option>@foreach($teams as $team)<option value="{{ $team->id }}" @selected((string)$selectedTeamId === (string)$team->id)>{{ $team->name }}</option>@endforeach</select></div>
                <div class="cd-field"><label for="cdStatus">Response Status</label><select id="cdStatus" name="status"><option value="all" @selected($selectedStatus==='all')>All statuses</option><option value="pending" @selected($selectedStatus==='pending')>Pending response</option><option value="responded" @selected($selectedStatus==='responded')>Responded</option></select></div>
                <div class="cd-field"><label for="cdDateFrom">Sent From</label><input id="cdDateFrom" type="date" name="date_from" value="{{ $dateFrom }}"></div>
                <div class="cd-field"><label for="cdDateTo">Sent To</label><input id="cdDateTo" type="date" name="date_to" value="{{ $dateTo }}"></div>
                <button type="submit" class="cd-btn cd-btn-primary">Apply Filters</button>
                <a href="{{ route('support.call-to-desk.index') }}" class="cd-btn">Reset</a>
            </form>
            <div class="cd-section-note">The date range filters the activity history. The recipient list remains limited to active counsellors you are authorised to contact.</div>
        </div>
    </section>

    <section class="cd-card" id="send-desk-call">
        <div class="cd-card-head"><div><h2>Send a Desk Call</h2><p>Select one counsellor or multiple recipients. Each counsellor receives an individual request.</p></div><span class="cd-status cd-status-viewed">Maximum 100 per bulk request</span></div>
        <div class="cd-card-body">
            <form id="cdBulkForm" method="POST" action="{{ route('support.call-to-desk.bulk') }}" class="cd-bulk-controls">
                @csrf
                <div><label for="cdBulkNote">Optional message for selected counsellors</label><input class="cd-note-input" style="max-width:none;width:100%;height:38px" id="cdBulkNote" type="text" name="note" maxlength="240" placeholder="Add a short reason or review instruction"></div>
                <div id="cdSelectedCount" class="cd-sub" aria-live="polite">0 selected</div>
                <button class="cd-btn cd-btn-primary" id="cdBulkSubmit" type="submit" disabled>Call Selected (0)</button>
            </form>

            <div class="cd-table-wrap" style="margin-top:13px">
                <table class="cd-table">
                    <thead><tr><th style="width:38px"><input type="checkbox" id="cdSelectAll" aria-label="Select all displayed counsellors"></th><th>Counsellor</th><th>CC Team</th><th>Latest Request</th><th>Response</th><th>Individual Action</th></tr></thead>
                    <tbody>
                    @forelse($recipients as $counsellor)
                        @php
                            $latest = $latestCallStatuses->get($counsellor->id);
                            $latestResponse = $latest?->response_status;
                            $latestState = $latestResponse ? 'responded' : (($latest?->status === 'read') ? 'viewed' : ($latest ? 'pending' : 'none'));
                            $latestLabel = match ($latestResponse) { 'coming' => "I'm Coming", 'on_call' => "I'm On Call", 'acknowledged' => 'Acknowledged', 'ready' => 'Ready', default => $latestState === 'pending' ? 'Awaiting response' : ($latestState === 'viewed' ? 'Viewed · Awaiting response' : ($latest ? 'Request sent' : 'No request yet')) };
                            $hasPending = $latest && ! $latestResponse && in_array($latest->status, ['unread','read'], true);
                        @endphp
                        <tr>
                            <td><input class="cd-recipient-check" type="checkbox" name="counsellor_ids[]" value="{{ $counsellor->id }}" form="cdBulkForm" aria-label="Select {{ $counsellor->name }}"></td>
                            <td><span class="cd-person">{{ $counsellor->name }}</span><span class="cd-sub">{{ $counsellor->email ?: 'No email recorded' }}</span></td>
                            <td>{{ $counsellor->team?->name ?? '—' }}</td>
                            <td>@if($latest?->sent_at){{ \Carbon\Carbon::parse($latest->sent_at)->format('d M Y, h:i A') }}@else<span class="cd-sub">No previous request</span>@endif</td>
                            <td><span class="cd-status {{ $latestState === 'responded' ? 'cd-status-responded' : (in_array($latestState,['pending','viewed'],true) ? ($latestState === 'viewed' ? 'cd-status-viewed' : 'cd-status-pending') : 'cd-status-viewed') }}">{{ $latestLabel }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('support.call-to-desk.send', $counsellor->id) }}" class="cd-row-actions">
                                    @csrf
                                    <input class="cd-note-input" type="text" name="note" maxlength="240" placeholder="Optional note" aria-label="Optional note for {{ $counsellor->name }}">
                                    <button type="submit" class="cd-btn cd-btn-primary" @disabled($hasPending)>{{ $hasPending ? 'Pending' : 'Call to Desk' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="cd-empty">No active counsellors match the current filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if($recipients->hasPages())<div class="cd-pagination">{{ $recipients->links() }}</div>@endif
        </div>
    </section>

    <section class="cd-card" id="desk-call-activity">
        <div class="cd-card-head"><div><h2>Desk Call Activity</h2><p>Track who requested a counsellor, when it was sent and how the counsellor responded.</p></div><span class="cd-status cd-status-viewed">Live status refresh · 30 seconds</span></div>
        <div class="cd-card-body">
            <div class="cd-table-wrap">
                <table class="cd-table">
                    <thead><tr><th>Counsellor</th><th>CC Team</th><th>Requested By</th><th>Request Sent</th><th>Response</th><th>Responded At</th><th>Message</th></tr></thead>
                    <tbody>
                    @forelse($activities as $activity)
                        @php
                            $state = $activity->response_status ? 'responded' : ($activity->status === 'read' ? 'viewed' : 'pending');
                            $label = match ($activity->response_status) { 'coming' => "I'm Coming", 'on_call' => "I'm On Call", 'acknowledged' => 'Acknowledged', 'ready' => 'Ready', default => $state === 'pending' ? 'Awaiting response' : ($state === 'viewed' ? 'Viewed · Awaiting response' : ucfirst(str_replace('_',' ',(string)$activity->response_status))) };
                        @endphp
                        <tr data-desk-activity-row data-notification-id="{{ $activity->notification_id }}">
                            <td><span class="cd-person">{{ $activity->counsellor_name }}</span><span class="cd-sub">{{ $activity->counsellor_email }}</span></td>
                            <td>{{ $activity->team_name ?? '—' }}</td>
                            <td>{{ $activity->sender_name ?? '—' }}</td>
                            <td>{{ $activity->sent_at ? \Carbon\Carbon::parse($activity->sent_at)->format('d M Y, h:i A') : '—' }}</td>
                            <td><span class="cd-status {{ $state === 'responded' ? 'cd-status-responded' : ($state === 'viewed' ? 'cd-status-viewed' : 'cd-status-pending') }}" data-desk-status-label>{{ $label }}</span></td>
                            <td data-desk-responded-at>{{ $activity->responded_at ? \Carbon\Carbon::parse($activity->responded_at)->format('d M Y, h:i A') : '—' }}</td>
                            <td style="max-width:260px;white-space:normal;line-height:1.45">{{ $activity->message ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="cd-empty">No desk-call activity matches the selected filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="cd-section-note">Showing the latest 100 matching requests. Use the date, team and status filters to narrow the activity history.</div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('cdSelectAll');
    const checks = Array.from(document.querySelectorAll('.cd-recipient-check'));
    const form = document.getElementById('cdBulkForm');
    const count = document.getElementById('cdSelectedCount');
    const submit = document.getElementById('cdBulkSubmit');

    function updateSelection() {
        const selected = checks.filter((item) => item.checked).length;
        if (count) count.textContent = selected + ' selected';
        if (submit) {
            submit.disabled = selected < 1 || selected > 100;
            submit.textContent = 'Call Selected (' + selected + ')';
        }
        if (selectAll) selectAll.checked = checks.length > 0 && checks.every((item) => item.checked);
    }

    if (selectAll) selectAll.addEventListener('change', function () {
        checks.forEach((item) => { item.checked = selectAll.checked; });
        updateSelection();
    });
    checks.forEach((item) => item.addEventListener('change', updateSelection));
    if (form) form.addEventListener('submit', function (event) {
        const selected = checks.filter((item) => item.checked).length;
        if (!selected || selected > 100) {
            event.preventDefault();
            window.alert(selected ? 'Select no more than 100 counsellors per request.' : 'Select at least one counsellor.');
            return;
        }
        if (!window.confirm('Send a separate Call to Desk request to ' + selected + ' counsellor(s)?')) event.preventDefault();
    });

    // Refresh the visible request status without creating a new notification workflow.
    const rows = Array.from(document.querySelectorAll('[data-desk-activity-row]'));
    const ids = rows.map((row) => row.dataset.notificationId).filter(Boolean);
    if (!ids.length) return;

    const statusUrl = @json(route('support.call-to-desk.statuses'));
    async function refreshStatuses() {
        try {
            const query = ids.map((id) => 'notification_ids[]=' + encodeURIComponent(id)).join('&');
            const response = await fetch(statusUrl + '?' + query, {
                credentials: 'same-origin',
                headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}
            });
            if (!response.ok) return;
            const payload = await response.json();
            rows.forEach((row) => {
                const state = payload.statuses && payload.statuses[row.dataset.notificationId];
                if (!state) return;
                const badge = row.querySelector('[data-desk-status-label]');
                const respondedAt = row.querySelector('[data-desk-responded-at]');
                if (badge) {
                    badge.textContent = state.label || 'Awaiting response';
                    badge.classList.remove('cd-status-pending','cd-status-viewed','cd-status-responded');
                    badge.classList.add(state.state === 'responded' ? 'cd-status-responded' : (state.state === 'viewed' ? 'cd-status-viewed' : 'cd-status-pending'));
                }
                if (respondedAt && state.responded_at) {
                    const date = new Date(state.responded_at.replace(' ', 'T'));
                    respondedAt.textContent = Number.isNaN(date.getTime()) ? state.responded_at : date.toLocaleString();
                }
            });
        } catch (error) {
            // Status refresh is non-blocking; the normal page remains usable.
        }
    }
    window.setInterval(refreshStatuses, 30000);
});
</script>
@endpush
