@extends('layouts.app')



@section('title', 'Schedule Live Audits')

@section('content')

<style>

    .las-page{max-width:1250px;margin:0 auto;padding:22px 18px 36px;color:#172033}

    .las-header{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;flex-wrap:wrap;margin-bottom:24px}

    .las-title{font-size:27px;line-height:1.2;font-weight:780;margin:0 0 7px;color:#101828}

    .las-subtitle{margin:0;color:#667085;font-size:14px;line-height:1.5}

    .las-card{background:#fff;border:1px solid #e4e7ec;border-radius:14px;box-shadow:0 2px 8px rgba(16,24,40,.045);margin-bottom:22px;overflow:hidden}

    .las-card-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:16px 19px;border-bottom:1px solid #eaecf0;background:#fcfcfd}

    .las-card-head h2{font-size:17px;font-weight:750;margin:0;color:#101828}

    .las-card-body{padding:19px}

    .las-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:38px;border:1px solid transparent;border-radius:8px;padding:9px 13px;font:inherit;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;transition:background .15s ease,border-color .15s ease}

    .las-btn-primary{background:#175cd3;color:#fff}

    .las-btn-primary:hover{background:#1849a9;color:#fff}

    .las-btn-outline{background:#fff;color:#344054;border-color:#d0d5dd}

    .las-btn-outline:hover{background:#f9fafb;color:#101828}

    .las-btn-danger{background:#fff;color:#b42318;border-color:#fecdca}

    .las-btn-danger:hover{background:#fff5f4}

    .las-btn:disabled{opacity:.4;cursor:not-allowed}

    .las-alert{padding:13px 15px;border-radius:9px;margin:0 0 16px;border:1px solid;font-size:14px;line-height:1.5}

    .las-alert ul{margin:7px 0 0;padding-left:20px}

    .las-alert-success{background:#ecfdf3;border-color:#abefc6;color:#067647}

    .las-alert-info{background:#eff8ff;border-color:#b2ddff;color:#175cd3}

    .las-alert-warning{background:#fffaeb;border-color:#fedf89;color:#93370d}

    .las-alert-danger{background:#fef3f2;border-color:#fecdca;color:#b42318}

    .las-slot{border:1px solid #e4e7ec;border-radius:11px;padding:15px;margin-bottom:13px;background:#fff}

    .las-slot-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px;color:#344054;font-weight:750}

    .las-grid{display:grid;grid-template-columns:minmax(230px,2fr) repeat(3,minmax(135px,1fr));gap:14px}

    .las-field label{display:block;font-size:12px;font-weight:750;color:#344054;margin:0 0 6px}

    .las-field input,.las-field select{width:100%;min-height:41px;border:1px solid #d0d5dd;border-radius:8px;padding:9px 10px;background:#fff;color:#101828;font:inherit;font-size:14px;box-sizing:border-box}

    .las-field input:focus,.las-field select:focus{outline:3px solid #d1e9ff;border-color:#84caff}

    .las-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}

    .las-help{color:#667085;font-size:12px;line-height:1.55;margin:14px 0 0}

    .las-table-wrap{overflow-x:auto}

    .las-table{width:100%;border-collapse:separate;border-spacing:0;font-size:13px}

    .las-table th{background:#f9fafb;color:#475467;text-align:left;font-size:11px;letter-spacing:.035em;text-transform:uppercase;font-weight:800;padding:13px 14px;border-bottom:1px solid #eaecf0;white-space:nowrap}

    .las-table td{padding:14px;border-bottom:1px solid #eaecf0;vertical-align:middle;color:#344054}

    .las-table tbody tr:last-child td{border-bottom:0}

    .las-table tbody tr:hover{background:#fcfcfd}

    .las-strong{font-weight:750;color:#101828}

    .las-muted{color:#667085;font-size:12px}

    .las-badge{display:inline-block;padding:5px 8px;border-radius:6px;font-size:11px;font-weight:800;line-height:1.25;white-space:normal}

    .las-badge.bg-success{background:#dcfae6;color:#067647}

    .las-badge.bg-warning{background:#fef0c7;color:#93370d}

    .las-badge.bg-danger{background:#fee4e2;color:#b42318}

    .las-badge.bg-secondary{background:#f2f4f7;color:#344054}

    .las-empty{text-align:center;padding:32px 16px!important;color:#667085!important}

    @media(max-width:850px){.las-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.las-page{padding:16px 11px 28px}.las-card-body{padding:14px}}

    @media(max-width:520px){.las-grid{grid-template-columns:1fr}.las-title{font-size:23px}.las-table th,.las-table td{padding:10px}}



    /* ==============================================================
       LIVE AUDIT SCHEDULING — MAIN DASHBOARD VISUAL THEME
       Visual-only overrides. Blade data, routes and JavaScript remain intact.
       ============================================================= */
    .las-page {
        width: 100%;
        max-width: 1650px;
        margin: 0 auto;
        padding: 10px 10px 34px;
        color: #172b49;
        font-family: inherit;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.45;
        box-sizing: border-box;
    }

    .las-page,
    .las-page * {
        box-sizing: border-box;
    }

    /* Navy-to-blue dashboard banner */
    .las-page .las-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        min-height: 112px;
        margin: 0 0 18px;
        padding: 21px 26px;
        border: 1px solid #294d80;
        border-radius: 15px;
        background: linear-gradient(110deg, #172f52 0%, #21477f 57%, #315efb 100%);
        box-shadow: 0 9px 24px rgba(23, 45, 80, .13);
    }

    .las-page .las-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        top: -142px;
        right: 10%;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        background: rgba(255,255,255,.025);
        box-shadow: 0 0 0 22px rgba(255,255,255,.035),
                    0 0 0 46px rgba(255,255,255,.022);
        pointer-events: none;
    }

    .las-page .las-title {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #fff;
        font-size: clamp(24px, 2.1vw, 29px);
        font-weight: 500;
        line-height: 1.2;
        letter-spacing: -.025em;
    }

    .las-page .las-subtitle {
        position: relative;
        z-index: 1;
        margin: 7px 0 0;
        color: #e2ebf8;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
    }

    .las-page .las-btn {
        min-height: 36px;
        padding: 8px 12px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 500;
        line-height: 1.35;
        transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease;
    }

    .las-page .las-btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 5px 12px rgba(23, 45, 80, .10);
    }

    .las-page .las-header .las-btn-outline {
        position: relative;
        z-index: 2;
        border-color: rgba(255,255,255,.34);
        background: rgba(255,255,255,.12);
        color: #fff;
        box-shadow: none;
    }

    .las-page .las-header .las-btn-outline:hover {
        border-color: rgba(255,255,255,.55);
        background: rgba(255,255,255,.20);
        color: #fff;
    }

    /* Cards use the same white / pale-blue treatment as the main dashboards. */
    .las-page .las-card {
        margin-bottom: 17px;
        border: 1px solid #dce7f7;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(30, 64, 120, .045);
    }

    .las-page .las-card-head {
        padding: 14px 18px;
        border-bottom: 1px solid #e1ebfa;
        background: linear-gradient(110deg, #f0f5ff 0%, #fff 100%);
    }

    .las-page .las-card-head h2 {
        margin: 0;
        color: #173b75;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: -.01em;
    }

    .las-page .las-card-body {
        padding: 17px 18px;
        background: linear-gradient(180deg, #fff 0%, #fbfdff 100%);
    }

    /* A schedule slot is a soft-blue panel that fades into white. */
    .las-page .las-slot {
        margin-bottom: 12px;
        padding: 14px 15px;
        border: 1px solid #dce7f7;
        border-radius: 11px;
        background: linear-gradient(115deg, #f2f7ff 0%, #fff 72%);
        box-shadow: 0 3px 10px rgba(37, 99, 235, .025);
    }

    .las-page .las-slot-head {
        margin-bottom: 12px;
        color: #244d83;
        font-size: 12px;
        font-weight: 500;
    }

    .las-page .las-field label {
        margin-bottom: 5px;
        color: #617895;
        font-size: 9px;
        font-weight: 500;
        letter-spacing: .045em;
    }

    .las-page .las-field input,
    .las-page .las-field select {
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid #d3e0f4;
        border-radius: 8px;
        background: #fff;
        color: #263b59;
        font-family: inherit;
        font-size: 12px;
        font-weight: 400;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .las-page .las-field input:focus,
    .las-page .las-field select:focus {
        outline: none;
        border-color: #6f9cf5;
        box-shadow: 0 0 0 3px rgba(49, 94, 251, .11);
    }

    .las-page .las-btn-primary {
        border-color: #315efb;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #fff;
        box-shadow: 0 4px 11px rgba(49, 94, 251, .15);
    }

    .las-page .las-btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #173fae);
        color: #fff;
    }

    .las-page .las-btn-outline {
        border-color: #cbdcff;
        background: #f7faff;
        color: #3157a3;
    }

    .las-page .las-btn-outline:hover {
        border-color: #a9c5f5;
        background: #edf4ff;
        color: #214b99;
    }

    .las-page .las-btn-danger {
        border-color: #f2d5d5;
        background: #fff7f7;
        color: #b45353;
    }

    .las-page .las-btn-danger:hover {
        background: #fff0f0;
        color: #a33b3b;
    }

    .las-page .las-btn:disabled {
        opacity: .5;
        transform: none;
        box-shadow: none;
    }

    .las-page .las-actions {
        gap: 9px;
        margin-top: 14px;
    }

    .las-page .las-help {
        margin-top: 12px;
        padding: 10px 12px;
        border: 1px solid #e0eafa;
        border-radius: 9px;
        background: linear-gradient(110deg, #f1f6ff 0%, #fff 100%);
        color: #7186a8;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.55;
    }

    /* Audit schedule table */
    .las-page .las-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .las-page .las-table {
        min-width: 900px;
        font-size: 11px;
    }

    .las-page .las-table th {
        padding: 11px 13px;
        border-bottom: 1px solid #dce7f7;
        background: linear-gradient(110deg, #eaf2ff 0%, #f4f7ff 100%);
        color: #587398;
        font-size: 9px;
        font-weight: 500;
        letter-spacing: .055em;
    }

    .las-page .las-table td {
        padding: 12px 13px;
        border-bottom: 1px solid #edf2f8;
        color: #405572;
        font-size: 11px;
        font-weight: 400;
    }

    .las-page .las-table tbody tr:nth-child(even) {
        background: #f8fbff;
    }

    .las-page .las-table tbody tr:hover {
        background: #edf4ff;
    }

    .las-page .las-strong {
        color: #203754;
        font-weight: 500;
    }

    .las-page .las-muted {
        color: #8293ab;
        font-size: 10px;
        font-weight: 400;
    }

    .las-page .las-badge {
        padding: 5px 9px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 500;
        white-space: nowrap;
    }

    .las-page .las-badge.bg-success {
        border-color: #ccebd9;
        background: #eaf8f0;
        color: #16734d;
    }

    .las-page .las-badge.bg-warning {
        border-color: #f5e3b8;
        background: #fff7e7;
        color: #956514;
    }

    .las-page .las-badge.bg-danger {
        border-color: #f4d4d4;
        background: #fff0f0;
        color: #b53b3b;
    }

    .las-page .las-badge.bg-secondary {
        border-color: #e0e8f3;
        background: #f2f6fb;
        color: #647895;
    }

    .las-page .las-empty {
        padding: 30px 16px !important;
        color: #8293ab !important;
        font-size: 11px;
    }

    /* Keep validation and system messages clear within the new palette. */
    .las-page .las-alert {
        border-radius: 10px;
        font-size: 12px;
        font-weight: 400;
        box-shadow: 0 3px 10px rgba(30, 64, 120, .035);
    }

    @media (max-width: 850px) {
        .las-page {
            padding: 8px 6px 26px;
        }

        .las-page .las-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .las-page .las-header .las-btn-outline {
            align-self: flex-start;
        }

        .las-page .las-card-body {
            padding: 14px;
        }
    }

    @media (max-width: 520px) {
        .las-page .las-grid {
            grid-template-columns: 1fr;
        }

        .las-page .las-title {
            font-size: 23px;
        }

        .las-page .las-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .las-page .las-actions .las-btn {
            width: 100%;
        }
    }

</style>

<div class="las-page">

    <div class="las-header">

        <div>

            <h1 class="las-title">Schedule Live Audits</h1>

            <p class="las-subtitle">Schedule one or more counsellors. Each slot sends an immediate request showing your name.</p>

        </div>

        <a href="{{ route('qa.live-audit-schedules.alerts') }}" class="las-btn las-btn-outline">View escalation alerts</a>

    </div>



    @if (session('success'))

        <div class="las-alert las-alert-success" role="status">{{ session('success') }}</div>

    @endif

    @if (session('info'))

        <div class="las-alert las-alert-info" role="status">{{ session('info') }}</div>

    @endif

    @if ($errors->any())

        <div class="las-alert las-alert-danger" role="alert">

            <strong>Please review the following:</strong>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif



    @if (! $hasTeamAccess)

        <div class="las-alert las-alert-warning">Your QA account does not currently have team access. Ask Manager to assign your team access before creating Live Audit schedules.</div>

    @elseif ($counsellors->isEmpty())

        <div class="las-alert las-alert-warning">No active counsellors were found in your assigned teams.</div>

    @else

        @if(auth()->user()->canAccessPermission('qa.live_audit.manage'))
        <div class="las-card">

            <div class="las-card-head"><h2>New schedule batch</h2></div>

            <div class="las-card-body">

                <form method="POST" action="{{ route('qa.live-audit-schedules.store') }}" autocomplete="off">

                    @csrf

                    <div id="live-audit-slot-rows">

                        @php

                            $oldRows = old('rows', [[

                                'counsellor_id' => '',

                                'scheduled_date' => now()->format('Y-m-d'),

                                'start_time' => '',

                                'end_time' => '',

                            ]]);

                        @endphp

                        @foreach ($oldRows as $index => $oldRow)

                            <div class="las-slot live-audit-slot-row" data-row-index="{{ $index }}">

                                <div class="las-slot-head">

                                    <span>Slot <span class="slot-number">{{ $loop->iteration }}</span></span>

                                    <button type="button" class="las-btn las-btn-danger remove-slot" @disabled(count($oldRows) === 1)>Remove</button>

                                </div>

                                <div class="las-grid">

                                    <div class="las-field">

                                        <label for="counsellor-{{ $index }}">Counsellor</label>

                                        <select id="counsellor-{{ $index }}" name="rows[{{ $index }}][counsellor_id]" required>

                                            <option value="">Select counsellor</option>

                                            @foreach ($counsellors as $counsellor)

                                                <option value="{{ $counsellor->id }}" @selected((string) ($oldRow['counsellor_id'] ?? '') === (string) $counsellor->id)>

                                                    {{ $counsellor->name }} — {{ $counsellor->team_name }}

                                                </option>

                                            @endforeach

                                        </select>

                                    </div>

                                    <div class="las-field">

                                        <label for="date-{{ $index }}">Date</label>

                                        <input type="date" id="date-{{ $index }}" name="rows[{{ $index }}][scheduled_date]" min="{{ now()->format('Y-m-d') }}" value="{{ $oldRow['scheduled_date'] ?? now()->format('Y-m-d') }}" required>

                                    </div>

                                    <div class="las-field">

                                        <label for="start-{{ $index }}">Start time</label>

                                        <input type="time" id="start-{{ $index }}" name="rows[{{ $index }}][start_time]" value="{{ $oldRow['start_time'] ?? '' }}" required>

                                    </div>

                                    <div class="las-field">

                                        <label for="end-{{ $index }}">End time</label>

                                        <input type="time" id="end-{{ $index }}" name="rows[{{ $index }}][end_time]" value="{{ $oldRow['end_time'] ?? '' }}" required>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>



                    <template id="live-audit-slot-template">

                        <div class="las-slot live-audit-slot-row" data-row-index="__INDEX__">

                            <div class="las-slot-head">

                                <span>Slot <span class="slot-number"></span></span>

                                <button type="button" class="las-btn las-btn-danger remove-slot">Remove</button>

                            </div>

                            <div class="las-grid">

                                <div class="las-field">

                                    <label for="counsellor-__INDEX__">Counsellor</label>

                                    <select id="counsellor-__INDEX__" name="rows[__INDEX__][counsellor_id]" required>

                                        <option value="">Select counsellor</option>

                                        @foreach ($counsellors as $counsellor)

                                            <option value="{{ $counsellor->id }}">{{ $counsellor->name }} — {{ $counsellor->team_name }}</option>

                                        @endforeach

                                    </select>

                                </div>

                                <div class="las-field">

                                    <label for="date-__INDEX__">Date</label>

                                    <input type="date" id="date-__INDEX__" name="rows[__INDEX__][scheduled_date]" min="{{ now()->format('Y-m-d') }}" value="{{ now()->format('Y-m-d') }}" required>

                                </div>

                                <div class="las-field">

                                    <label for="start-__INDEX__">Start time</label>

                                    <input type="time" id="start-__INDEX__" name="rows[__INDEX__][start_time]" required>

                                </div>

                                <div class="las-field">

                                    <label for="end-__INDEX__">End time</label>

                                    <input type="time" id="end-__INDEX__" name="rows[__INDEX__][end_time]" required>

                                </div>

                            </div>

                        </div>

                    </template>



                    <div class="las-actions">

                        <button type="button" id="add-live-audit-slot" class="las-btn las-btn-outline">+ Add another counsellor</button>

                        <button type="submit" class="las-btn las-btn-primary">Schedule and notify counsellors</button>

                    </div>

                    <p class="las-help">Each counsellor receives a request as soon as you submit. Their acknowledgement will update this list. Unanswered requests are escalated to the relevant Admin/TL and Manager after the scheduled start time plus a 5-minute grace period.</p>

                </form>

            </div>

        </div>

    @endif



        @endif

    <div class="las-card">

        <div class="las-card-head">

            <h2>Team Live Audit Schedule</h2>

            <span class="las-muted">Status refreshes automatically while this page is open.</span>

        </div>

        <div class="las-table-wrap">

            <table class="las-table">

                <thead><tr><th>Counsellor</th><th>Team</th><th>Scheduled slot</th><th>Request sent</th><th>Status</th><th>Response</th><th>Action</th></tr></thead>

                <tbody>

                    @forelse ($requests as $row)

                        <tr data-schedule-id="{{ $row->id }}">

                            <td class="las-strong">{{ $row->counsellor_name }}</td>

                            <td>{{ $row->team_name }}</td>

                            <td><div>{{ $row->scheduled_start_label }}</div><small class="las-muted">Ends {{ $row->scheduled_end_label }}</small></td>

                            <td>{{ $row->sent_at_label ?? '—' }}</td>

                            <td>

                                <span class="las-badge bg-{{ $row->status_class }} schedule-status-label">{{ $row->status_label }}</span>

                                <div class="las-muted reminder-label">@if ($row->reminder_sent_at) Reminder sent {{ \Carbon\Carbon::parse($row->reminder_sent_at)->format('d M, h:i A') }} @endif</div>

                            </td>

                            <td class="schedule-response-time">{{ $row->responded_at_label ?? '—' }}</td>

                            <td>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                    @if(!empty($row->completed_audit_id))
                                        <a class="las-btn las-btn-outline" href="{{ route('qa.audit.result', $row->completed_audit_id) }}">View result</a>
                                    @elseif(auth()->user()->canAccessPermission('qa.audit.manage') && auth()->user()->canAccessPermission('qa.live_audit.manage') && !in_array($row->status, ['completed', 'cancelled'], true) && \Carbon\Carbon::parse($row->scheduled_start_at)->lte(now()))
                                        <a class="las-btn las-btn-primary" href="{{ route('qa.audit.create', ['counsellor' => $row->counsellor_id, 'live_audit_request_id' => $row->id]) }}">Start Live Audit</a>
                                    @elseif(auth()->user()->canAccessPermission('qa.live_audit.manage') && $row->status === 'scheduled' && empty($row->response_status) && empty($row->escalated_at))
                                        <form method="POST" action="{{ route('qa.live-audit-schedules.escalate', $row->id) }}" onsubmit="return confirm('Escalate this unanswered Live Audit request to the assigned Admin/TL and Manager?')">
                                            @csrf
                                            <button type="submit" class="las-btn las-btn-danger">Escalate now</button>
                                        </form>
                                    @else
                                        <span class="las-muted">Not yet due</span>
                                    @endif
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr><td colspan="7" class="las-empty">No Live Audit slots scheduled yet.</td></tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>



<script>

(function () {

    const rowsContainer = document.getElementById('live-audit-slot-rows');

    const template = document.getElementById('live-audit-slot-template');

    const addButton = document.getElementById('add-live-audit-slot');



    if (rowsContainer && template && addButton) {

        let nextIndex = Math.max(0, ...Array.from(rowsContainer.querySelectorAll('[data-row-index]'))

            .map((row) => Number(row.dataset.rowIndex) || 0)) + 1;



        const refreshNumbers = () => {

            const slotRows = Array.from(rowsContainer.querySelectorAll('.live-audit-slot-row'));

            slotRows.forEach((row, index) => {

                const number = row.querySelector('.slot-number');

                if (number) number.textContent = String(index + 1);

                const remove = row.querySelector('.remove-slot');

                if (remove) remove.disabled = slotRows.length === 1;

            });

        };



        addButton.addEventListener('click', () => {

            if (rowsContainer.querySelectorAll('.live-audit-slot-row').length >= 20) {

                alert('A batch can contain up to 20 counsellors.');

                return;

            }

            const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));

            const wrapper = document.createElement('div');

            wrapper.innerHTML = html.trim();

            rowsContainer.appendChild(wrapper.firstElementChild);

            refreshNumbers();

        });



        rowsContainer.addEventListener('click', (event) => {

            const button = event.target.closest('.remove-slot');

            if (!button) return;

            const slotRows = rowsContainer.querySelectorAll('.live-audit-slot-row');

            if (slotRows.length > 1) {

                button.closest('.live-audit-slot-row').remove();

                refreshNumbers();

            }

        });



        refreshNumbers();

    }



    const statusUrl = @json(route('qa.live-audit-schedules.status'));

    const csrfToken = @json(csrf_token());



    async function refreshStatuses() {

        try {

            const response = await fetch(statusUrl, {

                method: 'GET',

                headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken},

                credentials: 'same-origin',

                cache: 'no-store'

            });

            if (!response.ok) return;

            const data = await response.json();

            Object.entries(data.requests || {}).forEach(([id, item]) => {

                const row = document.querySelector('[data-schedule-id="' + id + '"]');

                if (!row) return;

                const label = row.querySelector('.schedule-status-label');

                if (label) {

                    label.textContent = item.status_label;

                    label.className = 'las-badge bg-' + item.status_class + ' schedule-status-label';

                }

                const responseTime = row.querySelector('.schedule-response-time');

                if (responseTime && item.responded_at_label) responseTime.textContent = item.responded_at_label;

                const actionCell = row.querySelector('td:last-child');

                if (actionCell && item.status_label !== 'Awaiting response' && item.status_label !== 'Reminder sent - awaiting response') {

                    const escalateForm = actionCell.querySelector('form');

                    if (escalateForm) {

                        escalateForm.remove();

                        if (item.status_label.startsWith('Ignored - Escalated')) {

                            actionCell.textContent = 'Escalated';

                        } else {

                            actionCell.textContent = '—';

                        }

                    }

                }

            });

        } catch (error) {

            // Keep the page usable if polling is temporarily unavailable.

        }

    }



    window.setInterval(refreshStatuses, 20000);

})();

</script>

@endsection
