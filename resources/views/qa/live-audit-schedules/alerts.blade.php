@extends('layouts.app')

@section('title', 'Live Audit Escalation Alerts')
@section('content')
<style>
    .laa-page{max-width:1250px;margin:0 auto;padding:22px 18px 36px;color:#172033}
    .laa-header{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;flex-wrap:wrap;margin-bottom:24px}
    .laa-title{font-size:27px;line-height:1.2;font-weight:780;margin:0 0 7px;color:#101828}
    .laa-subtitle{margin:0;color:#667085;font-size:14px;line-height:1.5}
    .laa-card{background:#fff;border:1px solid #e4e7ec;border-radius:14px;box-shadow:0 2px 8px rgba(16,24,40,.045);overflow:hidden}
    .laa-card-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:16px 19px;border-bottom:1px solid #eaecf0;background:#fcfcfd}
    .laa-card-head h2{font-size:17px;font-weight:750;margin:0;color:#101828}
    .laa-btn{display:inline-flex;align-items:center;justify-content:center;min-height:38px;border:1px solid #d0d5dd;border-radius:8px;padding:9px 13px;background:#fff;color:#344054;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer}
    .laa-btn:hover{background:#f9fafb;color:#101828}
    .laa-alert{padding:13px 15px;border-radius:9px;margin:0 0 16px;border:1px solid #abefc6;background:#ecfdf3;color:#067647;font-size:14px}
    .laa-table-wrap{overflow-x:auto}
    .laa-table{width:100%;border-collapse:separate;border-spacing:0;font-size:13px}
    .laa-table th{background:#f9fafb;color:#475467;text-align:left;font-size:11px;letter-spacing:.035em;text-transform:uppercase;font-weight:800;padding:13px 14px;border-bottom:1px solid #eaecf0;white-space:nowrap}
    .laa-table td{padding:14px;border-bottom:1px solid #eaecf0;vertical-align:top;color:#344054}
    .laa-table tbody tr:last-child td{border-bottom:0}
    .laa-table tbody tr:hover{background:#fcfcfd}
    .laa-unread{background:#fffaeb}
    .laa-strong{font-weight:750;color:#101828}
    .laa-muted{color:#667085;font-size:12px}
    .laa-badge{display:inline-block;padding:5px 8px;border-radius:6px;font-size:11px;font-weight:800;line-height:1.25}
    .laa-badge-unread{background:#fef0c7;color:#93370d}
    .laa-badge-read{background:#f2f4f7;color:#344054}
    .laa-badge-escalated{background:#fee4e2;color:#b42318}
    .laa-message{min-width:270px;max-width:480px;white-space:pre-line;line-height:1.5;font-size:12px;margin-top:5px}
    .laa-empty{text-align:center;padding:32px 16px!important;color:#667085!important}
    @media(max-width:600px){.laa-page{padding:16px 11px 28px}.laa-title{font-size:23px}.laa-table th,.laa-table td{padding:10px}}
</style>
<div class="laa-page">
    <div class="laa-header">
        <div>
            <h1 class="laa-title">Live Audit Escalation Alerts</h1>
            <p class="laa-subtitle">Alerts for unanswered Live Audit requests. Admin users act as Team Leaders for counsellors in their assigned teams.</p>
        </div>
        @if ($role === 'qa')
            <a href="{{ route('qa.live-audit-schedules.index') }}" class="laa-btn">Back to schedules</a>
        @else
            <a href="{{ route('dashboard') }}" class="laa-btn">Back to dashboard</a>
        @endif
    </div>

    @if (session('success'))
        <div class="laa-alert" role="status">{{ session('success') }}</div>
    @endif

    <div class="laa-card">
        <div class="laa-card-head">
            <h2>Alerts assigned to you</h2>
            <span class="laa-muted">Unread alerts appear first.</span>
        </div>
        <div class="laa-table-wrap">
            <table class="laa-table">
                <thead>
                    <tr><th>Alert</th><th>Counsellor / Team</th><th>QA owner</th><th>Scheduled slot</th><th>Request status</th><th>Received</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($alerts as $alert)
                        <tr class="{{ $alert->read_at ? '' : 'laa-unread' }}">
                            <td>
                                <div class="laa-strong">{{ str_contains($alert->alert_type, 'auto') ? 'Automatic escalation' : 'Manual escalation' }}</div>
                                <div class="laa-message">{{ $alert->message }}</div>
                                @if ($alert->read_at)
                                    <span class="laa-badge laa-badge-read">Read</span>
                                @else
                                    <span class="laa-badge laa-badge-unread">Unread</span>
                                @endif
                            </td>
                            <td><div class="laa-strong">{{ $alert->counsellor_name }}</div><div class="laa-muted">{{ $alert->team_name }}</div></td>
                            <td>{{ $alert->qa_name ?? 'QA team member' }}</td>
                            <td><div>{{ \Carbon\Carbon::parse($alert->scheduled_start_at)->format('d M Y, h:i A') }}</div><div class="laa-muted">Ends {{ \Carbon\Carbon::parse($alert->scheduled_end_at)->format('h:i A') }}</div></td>
                            <td><span class="laa-badge laa-badge-escalated">{{ ucfirst(str_replace('_', ' ', $alert->request_status)) }}</span></td>
                            <td>{{ $alert->alert_created_at ? \Carbon\Carbon::parse($alert->alert_created_at)->format('d M Y, h:i A') : '—' }}</td>
                            <td>
                                @if (! $alert->read_at)
                                    <form method="POST" action="{{ route('qa.live-audit-schedules.alerts.read', $alert->id) }}">
                                        @csrf
                                        <button type="submit" class="laa-btn">Mark read</button>
                                    </form>
                                @else
                                    <span class="laa-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="laa-empty">No Live Audit escalation alerts have been assigned to you.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
