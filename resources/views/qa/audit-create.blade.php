@extends('layouts.app')


    @section('title', ($isExtraAudit ?? false) ? 'Start Extra QA Audit' : 'Start QA Audit')


    @section('content')

    @if(isset($liveAuditRequest) && $liveAuditRequest)
        <div style="margin:0 auto 14px;max-width:1180px;padding:11px 14px;border:1px solid #cfe0fb;border-radius:10px;background:#f1f6ff;color:#244d83;font-size:11px;">
            <strong>Scheduled Live Audit</strong> · {{ \Carbon\Carbon::parse($liveAuditRequest->scheduled_start_at)->format('d M Y, h:i A') }}
            – {{ \Carbon\Carbon::parse($liveAuditRequest->scheduled_end_at)->format('h:i A') }}
        </div>
    @endif


    <style>

        .qa-audit-page {

            max-width: 1180px;

            margin: 0 auto;

        }


        .qa-audit-header {

            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            gap: 20px;

            margin-bottom: 20px;

        }


        .qa-audit-kicker {

            color: #64748b;

            font-size: 10px;

            font-weight: 750;

            letter-spacing: 1px;

            text-transform: uppercase;

            margin-bottom: 7px;

        }


        .qa-audit-title {

            margin: 0;

            color: #0f172a;

            font-size: 27px;

            font-weight: 750;

            line-height: 1.2;

        }


        .qa-audit-subtitle {

            margin: 7px 0 0;

            color: #64748b;

            font-size: 13px;

        }


        .qa-back-button {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-height: 38px;

            padding: 0 13px;

            border: 1px solid #dbe3ec;

            border-radius: 9px;

            background: #ffffff;

            color: #334155;

            font-size: 11px;

            font-weight: 700;

            text-decoration: none;

        }


        .qa-back-button:hover {

            background: #f8fafc;

        }


        .qa-counsellor-card {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            padding: 17px 18px;

            margin-bottom: 16px;

            border: 1px solid #e5e7eb;

            border-radius: 14px;

            background: #ffffff;

            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

        }


        .qa-counsellor-label {

            color: #94a3b8;

            font-size: 9px;

            font-weight: 750;

            letter-spacing: .7px;

            text-transform: uppercase;

        }


        .qa-counsellor-name {

            margin-top: 5px;

            color: #0f172a;

            font-size: 18px;

            font-weight: 750;

        }


        .qa-counsellor-team {

            margin-top: 4px;

            color: #64748b;

            font-size: 11px;

        }


        .qa-audit-type {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 8px 11px;

            border: 1px solid #dbe7ff;

            border-radius: 999px;

            background: #f7faff;

            color: #2563eb;

            font-size: 10px;

            font-weight: 750;

        }


        .qa-audit-type-dot {

            width: 7px;

            height: 7px;

            border-radius: 50%;

            background: #2563eb;

        }


        .qa-form-card {

            border: 1px solid #e5e7eb;

            border-radius: 14px;

            background: #ffffff;

            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

            overflow: hidden;

        }


        .qa-form-head {

            padding: 17px 18px;

            border-bottom: 1px solid #eef2f7;

        }


        .qa-form-head-title {

            margin: 0;

            color: #0f172a;

            font-size: 14px;

            font-weight: 750;

        }


        .qa-form-head-text {

            margin-top: 4px;

            color: #94a3b8;

            font-size: 11px;

            line-height: 1.5;

        }


        .qa-parameter-list {

            display: grid;

            gap: 12px;

            padding: 16px;

            background: #f8fafc;

        }


        .qa-parameter-card {

            padding: 15px;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            background: #ffffff;

        }


        .qa-audit-meta-grid {

            display: grid;

            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 12px;

            padding: 16px 16px 0;

        }


        .qa-meta-field {

            min-width: 0;

        }


        .qa-meta-label {

            display: block;

            margin-bottom: 6px;

            color: #64748b;

            font-size: 10px;

            font-weight: 750;

            letter-spacing: .4px;

            text-transform: uppercase;

        }


        .qa-meta-input,

        .qa-form-input {

            width: 100%;

            min-height: 39px;

            padding: 9px 11px;

            border: 1px solid #dfe5ec;

            border-radius: 8px;

            background: #f8fafc;

            color: #0f172a;

            font-family: inherit;

            font-size: 11px;

            outline: none;

            box-sizing: border-box;

        }


        .qa-meta-hint {

            display: block;

            margin-top: 5px;

            color: #94a3b8;

            font-size: 9px;

            line-height: 1.45;

        }


        .qa-validation-error,

        .qa-client-error {

            margin-top: 6px;

            color: #b91c1c;

            font-size: 10px;

            font-weight: 650;

            line-height: 1.4;

        }


        .qa-meta-input.qa-field-invalid,

        .qa-form-input.qa-field-invalid {

            border-color: #dc2626 !important;

            background: #fff7f7 !important;

            box-shadow: 0 0 0 3px rgba(220, 38, 38, .14) !important;

        }


        .qa-meta-field.qa-field-invalid {

            border-radius: 9px;

        }


        .qa-parameter-card.qa-field-invalid {

            border-color: #dc2626 !important;

            background: #fffafa !important;

            box-shadow: 0 0 0 3px rgba(220, 38, 38, .14), 0 0 12px rgba(220, 38, 38, .10) !important;

        }


        .qa-parameter-card.qa-field-invalid .qa-parameter-code {

            color: #b91c1c;

            background: #fee2e2;

        }


        .qa-parameter-top {

            display: flex;

            justify-content: space-between;

            align-items: flex-start;

            gap: 18px;

        }


        .qa-parameter-code {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 25px;

            height: 25px;

            margin-right: 8px;

            border-radius: 7px;

            background: #eff6ff;

            color: #2563eb;

            font-size: 10px;

            font-weight: 800;

            vertical-align: middle;

        }


        .qa-parameter-name {

            color: #0f172a;

            font-size: 12px;

            font-weight: 750;

            line-height: 1.5;

        }


        .qa-rating-group {

            display: flex;

            align-items: center;

            gap: 7px;

            flex-shrink: 0;

        }


        .qa-rating-option {

            position: relative;

        }


        .qa-rating-option input {

            position: absolute;

            opacity: 0;

            pointer-events: none;

        }


        .qa-rating-option label {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 58px;

            min-height: 31px;

            padding: 0 10px;

            border: 1px solid #dbe3ec;

            border-radius: 8px;

            background: #ffffff;

            color: #475569;

            cursor: pointer;

            font-size: 10px;

            font-weight: 750;

            transition:

                border-color .15s ease,

                background .15s ease,

                color .15s ease;

        }


        .qa-rating-option label:hover {

            border-color: #bfdbfe;

            background: #f8fbff;

        }


        .qa-rating-option input:checked + label {

            border-color: #2563eb;

            background: #eff6ff;

            color: #1d4ed8;

        }


        .qa-reason-wrap {

            margin-top: 13px;

        }


        .qa-reason-label {

            display: block;

            margin-bottom: 6px;

            color: #64748b;

            font-size: 9px;

            font-weight: 750;

            letter-spacing: .6px;

            text-transform: uppercase;

        }


        .qa-reason-input {

            width: 100%;

            min-height: 68px;

            padding: 10px 11px;

            border: 1px solid #dfe5ec;

            border-radius: 8px;

            background: #ffffff;

            color: #0f172a;

            font-family: inherit;

            font-size: 11px;

            outline: none;

            resize: vertical;

            box-sizing: border-box;

        }


        .qa-reason-input:focus {

            border-color: #93c5fd;

            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);

        }


        .qa-feedback-card {

            margin-top: 14px;

            padding: 16px;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            background: #ffffff;

        }


        .qa-feedback-label {

            display: block;

            margin-bottom: 7px;

            color: #64748b;

            font-size: 9px;

            font-weight: 750;

            letter-spacing: .6px;

            text-transform: uppercase;

        }


        .qa-feedback-input {

            width: 100%;

            min-height: 90px;

            padding: 10px 11px;

            border: 1px solid #dfe5ec;

            border-radius: 8px;

            background: #ffffff;

            color: #0f172a;

            font-family: inherit;

            font-size: 11px;

            outline: none;

            resize: vertical;

            box-sizing: border-box;

        }


        .qa-footer {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 15px;

            padding: 16px 18px;

            border-top: 1px solid #eef2f7;

            background: #ffffff;

        }


        .qa-footer-note {

            color: #94a3b8;

            font-size: 10px;

        }


        .qa-footer-actions {

            display: flex;

            gap: 9px;

        }


        .qa-cancel-button,

        .qa-save-button {

            min-height: 39px;

            padding: 0 15px;

            border-radius: 9px;

            font-family: inherit;

            font-size: 11px;

            font-weight: 750;

            cursor: pointer;

        }


        .qa-cancel-button {

            border: 1px solid #dbe3ec;

            background: #ffffff;

            color: #334155;

        }


        .qa-save-button {

            border: 1px solid #2563eb;

            background: #2563eb;

            color: #ffffff;

        }


        @media (max-width: 800px) {

            .qa-audit-meta-grid {

                grid-template-columns: 1fr;

            }


            .qa-audit-header {

                flex-direction: column;

            }


            .qa-counsellor-card {

                align-items: flex-start;

                flex-direction: column;

            }


            .qa-parameter-top {

                flex-direction: column;

            }


            .qa-rating-group {

                width: 100%;

            }


            .qa-rating-option {

                flex: 1;

            }


            .qa-rating-option label {

                width: 100%;

                box-sizing: border-box;

            }


            .qa-footer {

                align-items: flex-start;

                flex-direction: column;

            }

        }

    </style>


    <div class="qa-audit-page">


        {{-- =========================================================

             HEADER

        ========================================================== --}}


        <div class="qa-audit-header">


            <div>

                <div class="qa-audit-kicker">

                    Quality Assurance

                </div>


                <h1 class="qa-audit-title">

                    {{ ($isExtraAudit ?? false) ? 'Start Extra QA Audit' : 'Start QA Audit' }}

                </h1>


                <p class="qa-audit-subtitle">

                    {{ ($isExtraAudit ?? false)

                        ? 'Complete the additional QA review for this counsellor.'

                        : 'Complete all eight QA parameters for this counsellor.'

                    }}

                </p>

            </div>


            <a

                href="{{ route('qa.dashboard') }}"

                class="qa-back-button"

            >

                ← Back to QA Dashboard

            </a>


        </div>


        {{-- =========================================================

             COUNSELLOR

        ========================================================== --}}


        <section class="qa-counsellor-card">


            <div>


                <div class="qa-counsellor-label">

                    Counsellor

                </div>


                <div class="qa-counsellor-name">

                    {{ $counsellor->name }}

                </div>


                <div class="qa-counsellor-team">

                    Team: {{ $counsellor->team?->name ?? '—' }}

                </div>


            </div>


            <div class="qa-audit-type">

                <span class="qa-audit-type-dot"></span>

                {{ ($isExtraAudit ?? false) ? 'Extra Audit' : 'Regular Audit' }}

            </div>


        </section>


        @if(($isExtraAudit ?? false) && isset($extraAuditRequest) && $extraAuditRequest)

            <div

                style="

                    margin-bottom:16px;

                    padding:13px 15px;

                    border:1px solid #fed7aa;

                    border-radius:12px;

                    background:#fff7ed;

                    color:#9a3412;

                    font-size:11px;

                    line-height:1.55;

                "

            >

                <strong>🔁 Extra QA Audit</strong><br>

                This is an additional audit requested after a failed QA audit.

                Request #{{ $extraAuditRequest->id }} is currently pending.

            </div>

        @endif


        {{-- CALL TO DESK --}}
        @if(session('desk_call_success'))
            <div style="margin-bottom:12px;padding:11px 13px;border:1px solid #bbf7d0;border-radius:10px;background:#f0fdf4;color:#166534;font-size:11px;font-weight:650;">
                {{ session('desk_call_success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="margin-bottom:12px;padding:11px 13px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#b91c1c;font-size:11px;font-weight:650;">
                {{ session('error') }}
            </div>
        @endif

        <section class="qa-desk-call-card" style="display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-bottom:20px;padding:16px 18px;border:1px solid #dbe7ff;border-radius:14px;background:#ffffff;box-shadow:0 2px 8px rgba(15,23,42,.04);">
            <div style="flex:1 1 260px;min-width:0;">
                <div style="color:#64748b;font-size:9px;font-weight:750;letter-spacing:.7px;text-transform:uppercase;margin-bottom:5px;">Counsellor coordination</div>
                <h2 style="margin:0;color:#0f172a;font-size:15px;font-weight:750;">Call to Desk</h2>
                <p style="margin:5px 0 0;color:#64748b;font-size:11px;line-height:1.5;">Send a request asking {{ $counsellor->name }} to come to the QA desk. The counsellor will receive it through the existing notification system.</p>
            </div>

            @if($counsellor->is_active)
                <form method="POST" action="{{ route('qa.audit.desk-call', $counsellor) }}" style="display:flex;align-items:flex-end;gap:9px;flex:1 1 420px;min-width:260px;flex-wrap:wrap;">
                    @csrf
                    <div style="flex:1 1 220px;min-width:200px;">
                        <label for="qa-desk-call-note" style="display:block;margin-bottom:5px;color:#64748b;font-size:9px;font-weight:750;letter-spacing:.5px;text-transform:uppercase;">Optional note</label>
                        <input
                            type="text"
                            id="qa-desk-call-note"
                            name="note"
                            value="{{ old('note') }}"
                            maxlength="240"
                            placeholder="Add a short reason (optional)"
                            style="width:100%;min-height:39px;padding:9px 11px;border:1px solid #dfe5ec;border-radius:8px;background:#f8fafc;color:#0f172a;font-family:inherit;font-size:11px;box-sizing:border-box;"
                        >
                        @error('note')
                            <div class="qa-validation-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" style="display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:39px;padding:0 16px;border:1px solid #2563eb;border-radius:9px;background:#2563eb;color:#ffffff;font-family:inherit;font-size:11px;font-weight:750;cursor:pointer;white-space:nowrap;">
                        <span aria-hidden="true">🔔</span>
                        Call to Desk
                    </button>
                </form>
            @else
                <span style="display:inline-flex;align-items:center;padding:8px 12px;border-radius:9px;background:#f1f5f9;color:#64748b;font-size:10px;font-weight:700;">Counsellor inactive — desk call unavailable</span>
            @endif
        </section>


        @if(!empty($latestDeskCall))
            @php
                $initialDeskCallStatus = $latestDeskCall->response_status ?: 'awaiting_response';
                [$initialDeskCallLabel, $initialDeskCallMessage, $initialDeskCallBg, $initialDeskCallColor] = match ($initialDeskCallStatus) {
                    'coming' => ["I'm Coming", 'The counsellor has confirmed they are coming to the QA desk.', '#dcfce7', '#166534'],
                    'on_call' => ["I'm On Call", 'The counsellor has informed QA that they are currently on a call.', '#dbeafe', '#1d4ed8'],
                    'acknowledged' => ['Acknowledged', 'The counsellor has acknowledged the desk-call request.', '#e0f2fe', '#075985'],
                    default => ['Waiting for Response', 'Desk-call sent. Waiting for the counsellor to respond.', '#fef3c7', '#92400e'],
                };
            @endphp

            <section
                id="qa-desk-call-response-panel"
                data-status-url="{{ route('qa.audit.desk-call.status', $counsellor) }}"
                aria-live="polite"
                style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin:-7px 0 20px;padding:14px 16px;border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;box-shadow:0 2px 7px rgba(15,23,42,.035);"
            >
                <div style="min-width:220px;flex:1;">
                    <div style="color:#64748b;font-size:9px;font-weight:750;letter-spacing:.7px;text-transform:uppercase;margin-bottom:5px;">Latest desk-call update</div>
                    <div id="qa-desk-call-response-message" style="color:#334155;font-size:11px;line-height:1.55;">{{ $initialDeskCallMessage }}</div>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:6px;color:#94a3b8;font-size:9px;">
                        <span>Sent: {{ $latestDeskCall->sent_at ? \Carbon\Carbon::parse($latestDeskCall->sent_at)->format('d M Y, h:i A') : '—' }}</span>
                        <span id="qa-desk-call-responded-at">{{ $latestDeskCall->responded_at ? 'Responded: ' . \Carbon\Carbon::parse($latestDeskCall->responded_at)->format('d M Y, h:i A') : 'Awaiting counsellor response' }}</span>
                    </div>
                </div>
                <span
                    id="qa-desk-call-response-badge"
                    style="display:inline-flex;align-items:center;gap:6px;padding:7px 10px;border-radius:999px;background:{{ $initialDeskCallBg }};color:{{ $initialDeskCallColor }};font-size:10px;font-weight:750;white-space:nowrap;"
                >
                    <span aria-hidden="true" style="width:6px;height:6px;border-radius:50%;background:currentColor;"></span>
                    {{ $initialDeskCallLabel }}
                </span>
            </section>

            <script>
            (function () {
                'use strict';

                const panel = document.getElementById('qa-desk-call-response-panel');
                if (!panel) return;

                const statusUrl = panel.dataset.statusUrl;
                const badge = document.getElementById('qa-desk-call-response-badge');
                const message = document.getElementById('qa-desk-call-response-message');
                const respondedAt = document.getElementById('qa-desk-call-responded-at');
                let timer = null;
                let busy = false;

                const palette = {
                    coming: ['#dcfce7', '#166534'],
                    on_call: ['#dbeafe', '#1d4ed8'],
                    acknowledged: ['#e0f2fe', '#075985'],
                    awaiting_response: ['#fef3c7', '#92400e']
                };

                async function refreshDeskCallStatus() {
                    if (busy || document.hidden) return;
                    busy = true;
                    try {
                        const url = new URL(statusUrl, window.location.origin);
                        url.searchParams.set('_', String(Date.now()));

                        const response = await fetch(url.toString(), {
                            method: 'GET',
                            credentials: 'same-origin',
                            cache: 'no-store',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (!response.ok) throw new Error('Unable to refresh desk-call status.');
                        const data = await response.json();
                        if (!data.requested) return;

                        badge.lastChild.textContent = ' ' + (data.status_label || 'Updated');
                        message.textContent = data.message || 'The counsellor has responded.';

                        const colors = palette[data.status] || palette.awaiting_response;
                        badge.style.background = colors[0];
                        badge.style.color = colors[1];

                        respondedAt.textContent = data.responded_at_label
                            ? 'Responded: ' + data.responded_at_label
                            : 'Awaiting counsellor response';
                    } catch (error) {
                        // Preserve the last successfully displayed response if polling briefly fails.
                    } finally {
                        busy = false;
                    }
                }

                refreshDeskCallStatus();
                timer = window.setInterval(refreshDeskCallStatus, 5000);
                document.addEventListener('visibilitychange', function () {
                    if (!document.hidden) refreshDeskCallStatus();
                });
                window.addEventListener('beforeunload', function () {
                    if (timer) window.clearInterval(timer);
                });
            })();
            </script>
        @endif

        {{-- =========================================================

             AUDIT FORM

        ========================================================== --}}


        <section class="qa-form-card">


            <div class="qa-form-head">


                <h2 class="qa-form-head-title">

                    {{ ($isExtraAudit ?? false) ? 'Extra QA Parameters' : 'QA Parameters' }}

                </h2>


                <div class="qa-form-head-text">

                    Mark each parameter as Pass, Fail or NA. NA is treated the same as Pass

                    when calculating AQS.

                </div>


            </div>


            <form

        id="qa-audit-form"

        method="POST"

        action="{{ route('qa.audit.store', $counsellor) }}"

        novalidate

    >

        @csrf


        @if(($isExtraAudit ?? false) && isset($extraAuditRequest) && $extraAuditRequest)

            <input

                type="hidden"

                name="extra_audit_request_id"

                value="{{ $extraAuditRequest->id }}"

            >

        @endif

        @if(isset($liveAuditRequest) && $liveAuditRequest)
            <input type="hidden" name="live_audit_request_id" value="{{ $liveAuditRequest->id }}">
        @endif


        <div class="qa-audit-meta-grid">

            <div class="qa-meta-field" data-field-wrapper="call_date">

                <label class="qa-meta-label" for="call_date">Call Date <span aria-hidden="true">*</span></label>

                <input

                    type="date"

                    id="call_date"

                    name="call_date"

                    class="qa-meta-input"

                    value="{{ old('call_date') }}"

                    required

                    aria-describedby="call-date-hint"

                >

                <small class="qa-meta-hint" id="call-date-hint">Select the date on which the counselling call took place.</small>

                @error('call_date')

                    <div class="qa-validation-error">{{ $message }}</div>

                @enderror

            </div>


            <div class="qa-meta-field" data-field-wrapper="call_duration">

                <label class="qa-meta-label" for="call_duration">Call Duration (MM:SS) <span aria-hidden="true">*</span></label>

                <input

                    type="text"

                    id="call_duration"

                    name="call_duration"

                    class="qa-meta-input"

                    value="{{ old('call_duration') }}"

                    placeholder="e.g. 08:35"

                    maxlength="6"

                    inputmode="numeric"

                    autocomplete="off"

                    required

                    aria-describedby="call-duration-hint"

                >

                <small class="qa-meta-hint" id="call-duration-hint">Enter minutes and seconds, for example 08:35.</small>

                @error('call_duration')

                    <div class="qa-validation-error">{{ $message }}</div>

                @enderror

            </div>

        </div>


           <div

    style="

        margin:16px;

        padding:15px;

        border:1px solid #e5e7eb;

        border-radius:12px;

        background:#ffffff;

    "

>

    <div>


        <label

            for="phone_number"

            style="

                display:block;

                margin-bottom:6px;

                color:#64748b;

                font-size:9px;

                font-weight:750;

                letter-spacing:.6px;

                text-transform:uppercase;

            "

        >

            Student / Lead Phone Number

        </label>


        <input

            type="tel"

            id="phone_number"

            name="phone_number"

            class="qa-form-input"

            value="{{ old('phone_number') }}"

            placeholder="Enter the phone number of the student / lead"

            maxlength="20"

            required

            style="

                width:100%;

                min-height:39px;

                padding:9px 11px;

                border:1px solid #dfe5ec;

                border-radius:8px;

                background:#f8fafc;

                color:#0f172a;

                font-family:inherit;

                font-size:11px;

                outline:none;

                box-sizing:border-box;

            "

        >


        @error('phone_number')

            <div

                class="qa-validation-error"

                style="

                    margin-top:5px;

                    color:#dc2626;

                    font-size:9px;

                "

            >

                {{ $message }}

            </div>

        @enderror


    </div>


    <div

        style="

            margin-top:7px;

            color:#94a3b8;

            font-size:9px;

        "

    >

        Enter the number on which the counsellor conducted the audited counselling call.

    </div>


</div>


            <div class="qa-parameter-list">


                {{-- A --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">A</span>

                            Opening of the call

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="a-pass"

                                    name="parameter_A"

                                    value="pass"

                                    @checked(old('parameter_A') === 'pass')

                                >

                                <label for="a-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="a-fail"

                                    name="parameter_A"

                                    value="fail"

                                    @checked(old('parameter_A') === 'fail')

                                >

                                <label for="a-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="a-na"

                                    name="parameter_A"

                                    value="NA"

                                    @checked(old('parameter_A') === 'NA')

                                >

                                <label for="a-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_A">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_A"

                            class="qa-reason-input"

                            name="reason_A"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_A') }}</textarea>

                    </div>


                </div>


                {{-- B --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">B</span>

                            Language / Grammar / Sentence Construction / Punctuation

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="b-pass"

                                    name="parameter_B"

                                    value="pass"

                                    @checked(old('parameter_B') === 'pass')

                                >

                                <label for="b-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="b-fail"

                                    name="parameter_B"

                                    value="fail"

                                    @checked(old('parameter_B') === 'fail')

                                >

                                <label for="b-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="b-na"

                                    name="parameter_B"

                                    value="NA"

                                    @checked(old('parameter_B') === 'NA')

                                >

                                <label for="b-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_B">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_B"

                            class="qa-reason-input"

                            name="reason_B"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_B') }}</textarea>

                    </div>


                </div>


                {{-- C --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">C</span>

                            Active listening

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="c-pass"

                                    name="parameter_C"

                                    value="pass"

                                    @checked(old('parameter_C') === 'pass')

                                >

                                <label for="c-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="c-fail"

                                    name="parameter_C"

                                    value="fail"

                                    @checked(old('parameter_C') === 'fail')

                                >

                                <label for="c-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="c-na"

                                    name="parameter_C"

                                    value="NA"

                                    @checked(old('parameter_C') === 'NA')

                                >

                                <label for="c-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_C">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_C"

                            class="qa-reason-input"

                            name="reason_C"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_C') }}</textarea>

                    </div>


                </div>


                {{-- D --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">D</span>

                            Politeness

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="d-pass"

                                    name="parameter_D"

                                    value="pass"

                                    @checked(old('parameter_D') === 'pass')

                                >

                                <label for="d-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="d-fail"

                                    name="parameter_D"

                                    value="fail"

                                    @checked(old('parameter_D') === 'fail')

                                >

                                <label for="d-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="d-na"

                                    name="parameter_D"

                                    value="NA"

                                    @checked(old('parameter_D') === 'NA')

                                >

                                <label for="d-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_D">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_D"

                            class="qa-reason-input"

                            name="reason_D"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_D') }}</textarea>

                    </div>


                </div>


                {{-- E --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">E</span>

                            Was correct &amp; complete Information provided

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="e-pass"

                                    name="parameter_E"

                                    value="pass"

                                    @checked(old('parameter_E') === 'pass')

                                >

                                <label for="e-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="e-fail"

                                    name="parameter_E"

                                    value="fail"

                                    @checked(old('parameter_E') === 'fail')

                                >

                                <label for="e-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="e-na"

                                    name="parameter_E"

                                    value="NA"

                                    @checked(old('parameter_E') === 'NA')

                                >

                                <label for="e-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_E">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_E"

                            class="qa-reason-input"

                            name="reason_E"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_E') }}</textarea>

                    </div>


                </div>


                {{-- F --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">F</span>

                            USP not informed

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="f-pass"

                                    name="parameter_F"

                                    value="pass"

                                    @checked(old('parameter_F') === 'pass')

                                >

                                <label for="f-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="f-fail"

                                    name="parameter_F"

                                    value="fail"

                                    @checked(old('parameter_F') === 'fail')

                                >

                                <label for="f-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="f-na"

                                    name="parameter_F"

                                    value="NA"

                                    @checked(old('parameter_F') === 'NA')

                                >

                                <label for="f-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_F">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_F"

                            class="qa-reason-input"

                            name="reason_F"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_F') }}</textarea>

                    </div>


                </div>


                {{-- G --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">G</span>

                            Call Closure

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="g-pass"

                                    name="parameter_G"

                                    value="pass"

                                    @checked(old('parameter_G') === 'pass')

                                >

                                <label for="g-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="g-fail"

                                    name="parameter_G"

                                    value="fail"

                                    @checked(old('parameter_G') === 'fail')

                                >

                                <label for="g-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="g-na"

                                    name="parameter_G"

                                    value="NA"

                                    @checked(old('parameter_G') === 'NA')

                                >

                                <label for="g-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_G">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_G"

                            class="qa-reason-input"

                            name="reason_G"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_G') }}</textarea>

                    </div>


                </div>


                {{-- H --}}

                <div class="qa-parameter-card">


                    <div class="qa-parameter-top">


                        <div class="qa-parameter-name">

                            <span class="qa-parameter-code">H</span>

                            Lead Conversion

                        </div>


                        <div class="qa-rating-group">


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="h-pass"

                                    name="parameter_H"

                                    value="pass"

                                    @checked(old('parameter_H') === 'pass')

                                >

                                <label for="h-pass">Pass</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="h-fail"

                                    name="parameter_H"

                                    value="fail"

                                    @checked(old('parameter_H') === 'fail')

                                >

                                <label for="h-fail">Fail</label>

                            </div>


                            <div class="qa-rating-option">

                                <input

                                    type="radio"

                                    id="h-na"

                                    name="parameter_H"

                                    value="NA"

                                    @checked(old('parameter_H') === 'NA')

                                >

                                <label for="h-na">NA</label>

                            </div>


                        </div>


                    </div>


                    <div class="qa-reason-wrap">

                        <label class="qa-reason-label" for="reason_H">

                            Detailed Reason

                        </label>


                        <textarea

                            id="reason_H"

                            class="qa-reason-input"

                            name="reason_H"

                            placeholder="Enter reason / observation..."

                        >{{ old('reason_H') }}</textarea>

                    </div>


                </div>


                {{-- =====================================================

                     GENERAL FEEDBACK

                ====================================================== --}}


                <div class="qa-feedback-card">


                    <label

                        for="feedback"

                        class="qa-feedback-label"

                    >

                        QA Feedback / Coaching Notes

                    </label>


                    <textarea

                        id="feedback"

                        name="feedback"

                        class="qa-feedback-input"

                        placeholder="Enter overall feedback or coaching notes..."

                    >{{ old('feedback') }}</textarea>


                </div>


            </div>


            {{-- =========================================================

                 FOOTER

            ========================================================== --}}


            <div class="qa-footer">


                <div class="qa-footer-note">

                    {{ ($isExtraAudit ?? false)

                        ? 'This Extra Audit will be linked to the pending QA request.'

                        : 'AQS will be calculated from the eight parameter results.'

                    }}

                </div>


                <div class="qa-footer-actions">


                    <a

                        href="{{ route('qa.dashboard') }}"

                        class="qa-cancel-button"

                        style="display:inline-flex;align-items:center;text-decoration:none;"

                    >

                        Cancel

                    </a>


                    <button

        type="submit"

        class="qa-save-button"

    >

        {{ ($isExtraAudit ?? false) ? 'Save Extra Audit' : 'Save Audit' }}

    </button>


                </div>


            </div>


                  </form>


        </section>


    </div>





    <script>

(function () {

    'use strict';


    const form = document.getElementById('qa-audit-form');

    if (!form) return;


    const dateInput = document.getElementById('call_date');

    const durationInput = document.getElementById('call_duration');

    const phoneInput = document.getElementById('phone_number');

    const parameterCodes = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

    const durationPattern = /^\d{1,3}:[0-5]\d$/;

    const phonePattern = /^[0-9+\\-\s()]+$/;

    const serverErrors = @json($errors->messages());


    function clearError(wrapper, input) {

        if (input) {

            input.classList.remove('qa-field-invalid');

            input.removeAttribute('aria-invalid');

        }

        if (wrapper) {

            wrapper.classList.remove('qa-field-invalid');

            wrapper.querySelectorAll('[data-client-error], .qa-validation-error').forEach(function (node) { node.remove(); });

        }

    }


    function showError(wrapper, input, message) {

        if (!wrapper) return;

        wrapper.classList.add('qa-field-invalid');

        if (input) {

            input.classList.add('qa-field-invalid');

            input.setAttribute('aria-invalid', 'true');

        }

        let error = wrapper.querySelector('[data-client-error]');

        if (!error) {

            error = document.createElement('div');

            error.className = 'qa-client-error';

            error.setAttribute('data-client-error', '1');

            error.setAttribute('role', 'alert');

            wrapper.appendChild(error);

        }

        error.textContent = message;

    }


    function wrapperFor(input) {

        return input ? (input.closest('[data-field-wrapper]') || input.parentElement) : null;

    }


    function clearParameterError(code) {

        const input = form.querySelector('input[name="parameter_' + code + '"]');

        const card = input ? input.closest('.qa-parameter-card') : null;

        if (card) clearError(card, null);

    }


    function validateForm() {

        // Clear only dynamically generated errors, then recalculate the current state.

        form.querySelectorAll('[data-client-error], .qa-validation-error').forEach(function (node) { node.remove(); });

        form.querySelectorAll('.qa-field-invalid').forEach(function (node) {

            node.classList.remove('qa-field-invalid');

            node.removeAttribute('aria-invalid');

        });


        let firstInvalid = null;

        function fail(wrapper, input, message) {

            showError(wrapper, input, message);

            if (!firstInvalid) firstInvalid = input || wrapper;

        }


        if (!dateInput.value) {

            fail(wrapperFor(dateInput), dateInput, 'Please select the call date.');

        }


        if (!durationInput.value.trim()) {

            fail(wrapperFor(durationInput), durationInput, 'Please enter the call duration in MM:SS format.');

        } else if (!durationPattern.test(durationInput.value.trim())) {

            fail(wrapperFor(durationInput), durationInput, 'Use MM:SS format, for example 08:35.');

        }


        const phone = phoneInput.value.trim();

        if (!phone) {

            fail(wrapperFor(phoneInput), phoneInput, 'Please enter the student / lead phone number.');

        } else if (phone.length > 20 || !phonePattern.test(phone)) {

            fail(wrapperFor(phoneInput), phoneInput, 'Enter a valid phone number using digits and optional +, -, spaces or brackets.');

        }


        parameterCodes.forEach(function (code) {

            const radios = form.querySelectorAll('input[name="parameter_' + code + '"]');

            const chosen = form.querySelector('input[name="parameter_' + code + '"]:checked');

            if (!chosen) {

                const card = radios.length ? radios[0].closest('.qa-parameter-card') : null;

                const label = card ? (card.querySelector('.qa-parameter-name')?.innerText || ('Parameter ' + code)) : ('Parameter ' + code);

                fail(card, null, 'Please select Pass, Fail or NA for ' + label.replace(/^\s*[A-H]\s*/, '').trim() + '.');

            }

        });


        if (firstInvalid) {

            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });

            if (typeof firstInvalid.focus === 'function') {

                window.setTimeout(function () { firstInvalid.focus({ preventScroll: true }); }, 250);

            }

            return false;

        }


        return true;

    }


    form.addEventListener('submit', function (event) {

        if (!validateForm()) event.preventDefault();

    });


    [dateInput, durationInput, phoneInput].forEach(function (input) {

        input.addEventListener('input', function () {

            const wrapper = wrapperFor(input);

            clearError(wrapper, input);

        });

        input.addEventListener('change', function () {

            const wrapper = wrapperFor(input);

            clearError(wrapper, input);

        });

    });


    parameterCodes.forEach(function (code) {

        form.querySelectorAll('input[name="parameter_' + code + '"]').forEach(function (radio) {

            radio.addEventListener('change', function () { clearParameterError(code); });

        });

    });


    // Re-highlight fields rejected by server-side validation after a redirect.

    Object.keys(serverErrors).forEach(function (key) {

        const message = serverErrors[key] && serverErrors[key][0] ? serverErrors[key][0] : 'Please review this field.';

        if (key === 'call_date' || key === 'call_duration' || key === 'phone_number') {

            const input = document.getElementById(key);

            const wrapper = wrapperFor(input);

            if (wrapper && wrapper.querySelector('.qa-validation-error')) {

                wrapper.classList.add('qa-field-invalid');

                input.classList.add('qa-field-invalid');

                input.setAttribute('aria-invalid', 'true');

            } else {

                showError(wrapper, input, message);

            }

        } else if (/^parameter_[A-H]$/.test(key)) {

            const code = key.slice(-1);

            const radio = form.querySelector('input[name="' + key + '"]');

            const card = radio ? radio.closest('.qa-parameter-card') : null;

            showError(card, null, message);

        }

    });

})();

</script>


@endsection
