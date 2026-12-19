@extends('layouts.app')

@section('title', 'QA Audit Report Details')

@section('content')
<div class="my-qa-report-detail-page">
    <style>
        .my-qa-report-detail-page { max-width: 1120px; margin: 0 auto; color: #172033; }
        .my-qa-report-detail-page * { box-sizing: border-box; }
        .my-qa-detail-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; margin-bottom: 23px; }
        .my-qa-detail-back { display: inline-flex; align-items: center; gap: 8px; color: #1d4ed8; font-size: 13px; font-weight: 800; text-decoration: none; margin-bottom: 17px; }
        .my-qa-detail-back:hover { color: #1e40af; text-decoration: underline; }
        .my-qa-detail-eyebrow { color: #64748b; font-size: 11px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 7px; }
        .my-qa-detail-title { margin: 0; color: #111827; font-size: clamp(25px, 3vw, 32px); line-height: 1.2; font-weight: 850; letter-spacing: -.035em; }
        .my-qa-detail-subtitle { color: #64748b; font-size: 14px; line-height: 1.55; margin: 8px 0 0; }
        .my-qa-detail-status { display: inline-flex; align-items: center; justify-content: center; align-self: flex-start; padding: 7px 11px; border-radius: 999px; font-size: 11px; font-weight: 850; text-transform: capitalize; white-space: nowrap; }
        .my-qa-detail-status-green { background: #dcfce7; color: #166534; }
        .my-qa-detail-status-amber { background: #fef3c7; color: #92400e; }
        .my-qa-detail-status-red { background: #fee2e2; color: #991b1b; }
        .my-qa-detail-status-neutral { background: #f1f5f9; color: #475569; }
        .my-qa-detail-summary { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 13px; margin-bottom: 20px; }
        .my-qa-detail-stat { min-width: 0; border: 1px solid #e5eaf1; border-radius: 15px; padding: 17px 18px; background: #fff; box-shadow: 0 3px 12px rgba(15,23,42,.035); }
        .my-qa-detail-stat-label { color: #64748b; font-size: 11px; font-weight: 750; margin-bottom: 9px; }
        .my-qa-detail-stat-value { color: #111827; font-size: 21px; font-weight: 850; line-height: 1.25; overflow-wrap: anywhere; }
        .my-qa-detail-stat-note { margin-top: 5px; color: #94a3b8; font-size: 11px; }
        .my-qa-detail-panel { border: 1px solid #e5eaf1; border-radius: 16px; overflow: hidden; background: #fff; box-shadow: 0 3px 12px rgba(15,23,42,.035); margin-bottom: 20px; }
        .my-qa-detail-panel-head { padding: 19px 22px; border-bottom: 1px solid #edf0f5; }
        .my-qa-detail-panel-title { margin: 0; color: #172033; font-size: 17px; line-height: 1.35; font-weight: 850; }
        .my-qa-detail-panel-description { margin-top: 5px; color: #64748b; font-size: 12px; line-height: 1.5; }
        .my-qa-detail-meta { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; padding: 20px 22px; }
        .my-qa-detail-meta-label { color: #64748b; font-size: 11px; font-weight: 750; margin-bottom: 6px; }
        .my-qa-detail-meta-value { color: #172033; font-size: 13px; font-weight: 750; overflow-wrap: anywhere; }
        .my-qa-parameter-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; padding: 18px; }
        .my-qa-parameter-card { min-width: 0; border: 1px solid #e7ebf2; border-radius: 13px; padding: 16px; background: #fff; }
        .my-qa-parameter-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .my-qa-parameter-title-wrap { display: flex; align-items: flex-start; gap: 10px; min-width: 0; }
        .my-qa-parameter-letter { flex: 0 0 31px; width: 31px; height: 31px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center; background: #eff6ff; color: #1d4ed8; font-size: 12px; font-weight: 900; }
        .my-qa-parameter-name { color: #172033; font-size: 13px; font-weight: 800; line-height: 1.45; overflow-wrap: anywhere; padding-top: 5px; }
        .my-qa-rating { display: inline-flex; justify-content: center; align-items: center; padding: 5px 9px; border-radius: 999px; font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: .035em; white-space: nowrap; }
        .my-qa-rating-pass { background: #dcfce7; color: #166534; }
        .my-qa-rating-fail { background: #fee2e2; color: #991b1b; }
        .my-qa-rating-na { background: #f1f5f9; color: #475569; }
        .my-qa-rating-unrecorded { background: #fef3c7; color: #92400e; }
        .my-qa-parameter-reason-label { margin-top: 17px; margin-bottom: 6px; color: #64748b; font-size: 10px; font-weight: 850; letter-spacing: .08em; text-transform: uppercase; }
        .my-qa-parameter-reason { margin: 0; color: #475569; font-size: 12px; line-height: 1.7; white-space: pre-line; overflow-wrap: anywhere; }
        .my-qa-parameter-reason-empty { color: #94a3b8; font-style: italic; }
        .my-qa-feedback-body { padding: 20px 22px; color: #334155; font-size: 13px; line-height: 1.8; white-space: pre-line; overflow-wrap: anywhere; }
        .my-qa-feedback-empty { color: #94a3b8; font-style: italic; }
        .my-qa-detail-footer { display: flex; justify-content: flex-end; margin-top: 5px; }
        .my-qa-detail-back-button { display: inline-flex; align-items: center; gap: 8px; border: 1px solid #dbe3ee; border-radius: 10px; padding: 10px 14px; background: #fff; color: #334155; font-size: 12px; font-weight: 800; text-decoration: none; }
        .my-qa-detail-back-button:hover { background: #f8fafc; color: #172033; }
        @media (max-width: 850px) { .my-qa-detail-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); } .my-qa-detail-meta { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .my-qa-detail-top { flex-direction: column; } .my-qa-parameter-grid { grid-template-columns: 1fr; padding: 12px; } .my-qa-detail-summary { gap: 9px; } .my-qa-detail-stat { padding: 14px; } .my-qa-detail-stat-value { font-size: 18px; } .my-qa-detail-meta { grid-template-columns: 1fr 1fr; padding: 17px; gap: 15px; } .my-qa-detail-panel-head { padding: 17px; } .my-qa-feedback-body { padding: 17px; } }
    </style>

    @php
        $rawStatus = strtolower((string) ($audit->qa_status ?? ''));
        $statusClass = in_array($rawStatus, ['green', 'amber', 'red'], true) ? 'my-qa-detail-status-' . $rawStatus : 'my-qa-detail-status-neutral';
        $durationSeconds = isset($audit->call_duration_seconds) ? (int) $audit->call_duration_seconds : null;
        $durationLabel = $durationSeconds === null
            ? 'Not recorded'
            : ($durationSeconds >= 3600 ? gmdate('H:i:s', $durationSeconds) : gmdate('i:s', $durationSeconds));
        $auditDateLabel = $audit->audited_at ? \Illuminate\Support\Carbon::parse($audit->audited_at)->format('d M Y') : 'Date not recorded';
        $auditDateTimeLabel = $audit->audited_at ? \Illuminate\Support\Carbon::parse($audit->audited_at)->format('d M Y, h:i A') : 'Date not recorded';
        $auditTypeLabel = ucfirst(str_replace('_', ' ', (string) (($audit->display_audit_type ?? $audit->audit_type) ?? 'Not recorded')));
    @endphp

    <a class="my-qa-detail-back" href="{{ route('counsellor.qa-reports.index') }}"><span aria-hidden="true">←</span> Back to My QA Reports</a>

    <header class="my-qa-detail-top">
        <div>
            <div class="my-qa-detail-eyebrow">Quality assurance · Audit #{{ $audit->id }}</div>
            <h1 class="my-qa-detail-title">QA Audit Report</h1>
            <p class="my-qa-detail-subtitle">Your read-only audit result, parameter ratings and coaching feedback.</p>
        </div>
        <span class="my-qa-detail-status {{ $statusClass }}">{{ $rawStatus !== '' ? ucfirst($rawStatus) . ' status' : 'Status not recorded' }}</span>
    </header>

    <section class="my-qa-detail-summary" aria-label="Audit score summary">
        <div class="my-qa-detail-stat">
            <div class="my-qa-detail-stat-label">AQS score</div>
            <div class="my-qa-detail-stat-value">
                @if ($audit->aqs_percentage !== null)
                    {{ number_format((float) $audit->aqs_percentage, 1) }}<span style="font-size:13px;color:#64748b;">%</span>
                @else
                    —
                @endif
            </div>
            <div class="my-qa-detail-stat-note">Audit Quality Score</div>
        </div>
        <div class="my-qa-detail-stat">
            <div class="my-qa-detail-stat-label">Audit date</div>
            <div class="my-qa-detail-stat-value" style="font-size:17px;">{{ $auditDateLabel }}</div>
            <div class="my-qa-detail-stat-note">Recorded audit date</div>
        </div>
        <div class="my-qa-detail-stat">
            <div class="my-qa-detail-stat-label">Call duration</div>
            <div class="my-qa-detail-stat-value">{{ $durationLabel }}</div>
            <div class="my-qa-detail-stat-note">{{ $durationSeconds !== null ? 'MM:SS or H:MM:SS' : 'Duration not recorded' }}</div>
        </div>
        <div class="my-qa-detail-stat">
            <div class="my-qa-detail-stat-label">Call type</div>
            <div class="my-qa-detail-stat-value" style="font-size:18px;">{{ $auditTypeLabel }}</div>
            <div class="my-qa-detail-stat-note">Audit #{{ $audit->id }}</div>
        </div>
    </section>

    <section class="my-qa-detail-panel">
        <div class="my-qa-detail-panel-head">
            <h2 class="my-qa-detail-panel-title">Audit information</h2>
            <div class="my-qa-detail-panel-description">Details recorded for this audit.</div>
        </div>
        <div class="my-qa-detail-meta">
            <div>
                <div class="my-qa-detail-meta-label">Counsellor</div>
                <div class="my-qa-detail-meta-value">{{ $counsellor->name ?? '—' }}</div>
            </div>
            <div>
                <div class="my-qa-detail-meta-label">Phone number / audited lead</div>
                <div class="my-qa-detail-meta-value">{{ filled($audit->phone_number ?? null) ? $audit->phone_number : 'Not recorded' }}</div>
            </div>
            <div>
                <div class="my-qa-detail-meta-label">Call date</div>
                <div class="my-qa-detail-meta-value">
                    @if (!empty($audit->call_date))
                        {{ \Illuminate\Support\Carbon::parse($audit->call_date)->format('d M Y') }}
                    @else
                        Not recorded
                    @endif
                </div>
            </div>
            <div>
                <div class="my-qa-detail-meta-label">Audit date and time</div>
                <div class="my-qa-detail-meta-value">{{ $auditDateTimeLabel }}</div>
            </div>
            <div>
                <div class="my-qa-detail-meta-label">Audit ID</div>
                <div class="my-qa-detail-meta-value">#{{ $audit->id }}</div>
            </div>
            <div>
                <div class="my-qa-detail-meta-label">Overall QA status</div>
                <div class="my-qa-detail-meta-value">{{ $rawStatus !== '' ? ucfirst($rawStatus) : 'Not recorded' }}</div>
            </div>
            <div>
                <div class="my-qa-detail-meta-label">Call duration</div>
                <div class="my-qa-detail-meta-value">{{ $durationLabel }}</div>
            </div>
        </div>
    </section>

    <section class="my-qa-detail-panel">
        <div class="my-qa-detail-panel-head">
            <h2 class="my-qa-detail-panel-title">Eight QA parameters</h2>
            <div class="my-qa-detail-panel-description">Ratings and detailed reasons are shown exactly as recorded. This page is read-only.</div>
        </div>
        <div class="my-qa-parameter-grid">
            @foreach ($parameters as $parameter)
                @php
                    $ratingRaw = strtoupper(trim((string) ($parameter->rating ?? '')));
                    $ratingClass = match ($ratingRaw) {
                        'PASS' => 'my-qa-rating-pass',
                        'FAIL' => 'my-qa-rating-fail',
                        'NA', 'N/A' => 'my-qa-rating-na',
                        default => 'my-qa-rating-unrecorded',
                    };
                    $ratingLabel = $ratingRaw !== '' ? ($ratingRaw === 'NA' ? 'N/A' : $ratingRaw) : 'Not recorded';
                @endphp
                <article class="my-qa-parameter-card">
                    <div class="my-qa-parameter-head">
                        <div class="my-qa-parameter-title-wrap">
                            <span class="my-qa-parameter-letter">{{ $parameter->code }}</span>
                            <div class="my-qa-parameter-name">{{ $parameter->name }}</div>
                        </div>
                        <span class="my-qa-rating {{ $ratingClass }}">{{ $ratingLabel }}</span>
                    </div>
                    <div class="my-qa-parameter-reason-label">Detailed reason / observation</div>
                    @if (filled($parameter->detailed_reason ?? null))
                        <p class="my-qa-parameter-reason">{{ $parameter->detailed_reason }}</p>
                    @else
                        <p class="my-qa-parameter-reason my-qa-parameter-reason-empty">No detailed reason was recorded for this parameter.</p>
                    @endif
                </article>
            @endforeach
        </div>
    </section>

    <section class="my-qa-detail-panel">
        <div class="my-qa-detail-panel-head">
            <h2 class="my-qa-detail-panel-title">QA coaching feedback</h2>
            <div class="my-qa-detail-panel-description">Feedback saved by the QA reviewer for this audit.</div>
        </div>
        <div class="my-qa-feedback-body">
            @if (filled($audit->feedback ?? null))
                {{ $audit->feedback }}
            @else
                <span class="my-qa-feedback-empty">No coaching feedback was recorded for this audit.</span>
            @endif
        </div>
    </section>

    <div class="my-qa-detail-footer">
        <a class="my-qa-detail-back-button" href="{{ route('counsellor.qa-reports.index') }}"><span aria-hidden="true">←</span> Return to audit history</a>
    </div>
</div>
@endsection
