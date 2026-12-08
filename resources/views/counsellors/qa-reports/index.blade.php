@extends('layouts.app')

@section('title', 'My QA Reports')

@section('content')
<div class="my-qa-reports-page">
    <style>
        .my-qa-reports-page { max-width: 1240px; margin: 0 auto; color: #172033; }
        .my-qa-reports-page * { box-sizing: border-box; }
        .my-qa-reports-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; margin-bottom: 24px; }
        .my-qa-reports-eyebrow { color: #64748b; font-size: 11px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 7px; }
        .my-qa-reports-title { margin: 0; font-size: clamp(25px, 3vw, 32px); line-height: 1.2; font-weight: 800; letter-spacing: -.035em; }
        .my-qa-reports-subtitle { color: #64748b; font-size: 14px; margin: 9px 0 0; line-height: 1.55; }
        .my-qa-report-summary { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 24px; }
        .my-qa-report-stat { background: #fff; border: 1px solid #e5eaf1; border-radius: 15px; padding: 19px 20px; box-shadow: 0 3px 12px rgba(15, 23, 42, .035); min-width: 0; }
        .my-qa-report-stat-label { color: #64748b; font-size: 12px; font-weight: 700; margin-bottom: 11px; }
        .my-qa-report-stat-value { color: #111827; font-size: 27px; font-weight: 800; line-height: 1.15; letter-spacing: -.03em; overflow-wrap: anywhere; }
        .my-qa-report-stat-note { color: #94a3b8; font-size: 12px; margin-top: 8px; }
        .my-qa-report-panel { background: #fff; border: 1px solid #e5eaf1; border-radius: 16px; overflow: hidden; box-shadow: 0 3px 12px rgba(15, 23, 42, .035); }
        .my-qa-report-panel-head { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 20px 22px; border-bottom: 1px solid #edf0f5; }
        .my-qa-report-panel-title { margin: 0; color: #172033; font-size: 17px; font-weight: 800; }
        .my-qa-report-panel-description { color: #64748b; font-size: 12px; margin-top: 5px; }
        .my-qa-report-count { white-space: nowrap; padding: 6px 10px; border-radius: 999px; background: #f1f5f9; color: #475569; font-size: 12px; font-weight: 800; }
        .my-qa-report-table-wrap { width: 100%; overflow-x: auto; }
        .my-qa-report-table { width: 100%; border-collapse: collapse; min-width: 720px; }
        .my-qa-report-table th { padding: 13px 18px; background: #f8fafc; color: #64748b; font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; text-align: left; white-space: nowrap; }
        .my-qa-report-table td { padding: 16px 18px; border-top: 1px solid #edf0f5; color: #334155; font-size: 13px; vertical-align: middle; }
        .my-qa-report-table tbody tr:hover { background: #fbfdff; }
        .my-qa-report-date { color: #172033; font-weight: 750; white-space: nowrap; }
        .my-qa-report-subtext { color: #94a3b8; font-size: 11px; margin-top: 5px; }
        .my-qa-report-score { color: #172033; font-size: 15px; font-weight: 800; white-space: nowrap; }
        .my-qa-report-status { display: inline-flex; align-items: center; gap: 6px; padding: 5px 9px; border-radius: 999px; font-size: 11px; font-weight: 800; text-transform: capitalize; white-space: nowrap; }
        .my-qa-report-status::before { content: ''; display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .my-qa-report-status-green { background: #dcfce7; color: #166534; }
        .my-qa-report-status-amber { background: #fef3c7; color: #92400e; }
        .my-qa-report-status-red { background: #fee2e2; color: #991b1b; }
        .my-qa-report-status-neutral { background: #f1f5f9; color: #475569; }
        .my-qa-report-view-link { display: inline-flex; align-items: center; gap: 7px; color: #1d4ed8; font-size: 12px; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .my-qa-report-view-link:hover { color: #1e40af; text-decoration: underline; }
        .my-qa-report-empty { padding: 52px 24px; text-align: center; }
        .my-qa-report-empty-icon { display: inline-flex; align-items: center; justify-content: center; width: 52px; height: 52px; border-radius: 15px; background: #f1f5f9; color: #64748b; margin-bottom: 14px; }
        .my-qa-report-empty h3 { margin: 0; color: #172033; font-size: 17px; font-weight: 800; }
        .my-qa-report-empty p { max-width: 420px; margin: 8px auto 0; color: #64748b; font-size: 13px; line-height: 1.6; }
        .my-qa-report-pagination { padding: 16px 20px; border-top: 1px solid #edf0f5; }
        .my-qa-report-pagination nav { display: flex; justify-content: flex-end; }
        @media (max-width: 760px) {
            .my-qa-reports-header { flex-direction: column; }
            .my-qa-report-summary { grid-template-columns: 1fr; }
            .my-qa-report-stat { padding: 16px 18px; }
            .my-qa-report-stat-value { font-size: 24px; }
            .my-qa-report-panel-head { padding: 17px 16px; }
        }
    </style>

    <header class="my-qa-reports-header">
        <div>
            <div class="my-qa-reports-eyebrow">Quality assurance</div>
            <h1 class="my-qa-reports-title">My QA Reports</h1>
            <p class="my-qa-reports-subtitle">Review your own call audit results, scores and coaching feedback.</p>
        </div>
    </header>

    <section class="my-qa-report-summary" aria-label="QA report summary">
        <div class="my-qa-report-stat">
            <div class="my-qa-report-stat-label">Total audits</div>
            <div class="my-qa-report-stat-value">{{ number_format($totalAudits) }}</div>
            <div class="my-qa-report-stat-note">Audits linked to your counsellor profile</div>
        </div>
        <div class="my-qa-report-stat">
            <div class="my-qa-report-stat-label">Average AQS</div>
            <div class="my-qa-report-stat-value">{{ number_format($averageAqs, 1) }}<span style="font-size:15px;color:#64748b;font-weight:700;">%</span></div>
            <div class="my-qa-report-stat-note">Average of audits with a recorded AQS</div>
        </div>
        <div class="my-qa-report-stat">
            <div class="my-qa-report-stat-label">Latest audit</div>
            <div class="my-qa-report-stat-value" style="font-size:21px;">
                @if ($latestAudit && $latestAudit->audited_at)
                    {{ \Illuminate\Support\Carbon::parse($latestAudit->audited_at)->format('d M Y') }}
                @else
                    —
                @endif
            </div>
            <div class="my-qa-report-stat-note">
                @if ($latestAudit && $latestAudit->aqs_percentage !== null)
                    Latest AQS: {{ number_format((float) $latestAudit->aqs_percentage, 1) }}%
                @else
                    No latest score available
                @endif
            </div>
        </div>
    </section>

    <section class="my-qa-report-panel">
        <div class="my-qa-report-panel-head">
            <div>
                <h2 class="my-qa-report-panel-title">Audit history</h2>
                <div class="my-qa-report-panel-description">Open any audit to view all eight parameter ratings and the feedback recorded for it.</div>
            </div>
            <span class="my-qa-report-count">{{ number_format($audits->total()) }} {{ $audits->total() === 1 ? 'report' : 'reports' }}</span>
        </div>

        @if ($audits->count())
            <div class="my-qa-report-table-wrap">
                <table class="my-qa-report-table">
                    <thead>
                        <tr>
                            <th>Audit date</th>
                            <th>Call type</th>
                            <th>Call duration</th>
                            <th>AQS score</th>
                            <th>QA status</th>
                            <th>Report</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($audits as $auditRow)
                            @php
                                $durationSeconds = isset($auditRow->call_duration_seconds) ? (int) $auditRow->call_duration_seconds : null;
                                $durationLabel = $durationSeconds === null
                                    ? '—'
                                    : ($durationSeconds >= 3600 ? gmdate('H:i:s', $durationSeconds) : gmdate('i:s', $durationSeconds));
                                $qaStatus = strtolower((string) ($auditRow->qa_status ?? ''));
                                $qaStatusClass = in_array($qaStatus, ['green', 'amber', 'red'], true) ? 'my-qa-report-status-' . $qaStatus : 'my-qa-report-status-neutral';
                            @endphp
                            <tr>
                                <td>
                                    <div class="my-qa-report-date">
                                        {{ $auditRow->audited_at ? \Illuminate\Support\Carbon::parse($auditRow->audited_at)->format('d M Y') : 'Date not recorded' }}
                                    </div>
                                    <div class="my-qa-report-subtext">Audit #{{ $auditRow->id }}</div>
                                </td>
                                <td>{{ ucfirst(str_replace('_', ' ', (string) ($auditRow->audit_type ?? '—'))) }}</td>
                                <td>{{ $durationLabel }}</td>
                                <td>
                                    @if ($auditRow->aqs_percentage !== null)
                                        <span class="my-qa-report-score">{{ number_format((float) $auditRow->aqs_percentage, 1) }}%</span>
                                    @else
                                        <span class="my-qa-report-subtext">Not recorded</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="my-qa-report-status {{ $qaStatusClass }}">{{ $qaStatus !== '' ? ucfirst($qaStatus) : 'Not recorded' }}</span>
                                </td>
                                <td>
                                    <a class="my-qa-report-view-link" href="{{ route('counsellor.qa-reports.show', ['audit' => $auditRow->id]) }}">
                                        View report <span aria-hidden="true">→</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($audits->hasPages())
                <div class="my-qa-report-pagination">
                    {{ $audits->links() }}
                </div>
            @endif
        @else
            <div class="my-qa-report-empty">
                <div class="my-qa-report-empty-icon" aria-hidden="true">
                    <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5"/><path d="M10 13h6M10 17h6"/>
                    </svg>
                </div>
                <h3>No QA reports yet</h3>
                <p>When a QA audit is recorded against your counsellor profile, it will appear here with its score, duration and detailed report.</p>
            </div>
        @endif
    </section>
</div>
@endsection
