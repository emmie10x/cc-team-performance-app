@extends('layouts.app')



@section('title', 'QA Audit Result')



@section('content')



<style>

    .qa-result-page {

        max-width: 1180px;

        margin: 0 auto;

    }



    .qa-result-header {

        display: flex;

        justify-content: space-between;

        align-items: flex-start;

        gap: 20px;

        margin-bottom: 20px;

    }



    .qa-result-kicker {

        color: #64748b;

        font-size: 10px;

        font-weight: 750;

        letter-spacing: 1px;

        text-transform: uppercase;

        margin-bottom: 7px;

    }



    .qa-result-title {

        margin: 0;

        color: #0f172a;

        font-size: 27px;

        font-weight: 750;

        line-height: 1.2;

    }



    .qa-result-subtitle {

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



    .qa-result-header-actions {

        display: flex;

        align-items: center;

        justify-content: flex-end;

        flex-wrap: wrap;

        gap: 8px;

    }



    .qa-delete-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 38px;

        padding: 0 13px;

        border: 1px solid #fecaca;

        border-radius: 9px;

        background: #fff7f7;

        color: #b91c1c;

        font-family: inherit;

        font-size: 11px;

        font-weight: 750;

        cursor: pointer;

    }



    .qa-delete-button:hover {

        background: #fef2f2;

    }



    .qa-summary-grid {

        display: grid;

        grid-template-columns: repeat(4, minmax(0, 1fr));

        gap: 12px;

        margin-bottom: 16px;

    }



    .qa-summary-card {

        padding: 14px;

        border: 1px solid #e5e7eb;

        border-radius: 12px;

        background: #ffffff;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

    }



    .qa-summary-label {

        color: #94a3b8;

        font-size: 9px;

        font-weight: 750;

        letter-spacing: .6px;

        text-transform: uppercase;

    }



    .qa-summary-value {

        margin-top: 6px;

        color: #0f172a;

        font-size: 12px;

        font-weight: 750;

        line-height: 1.45;

    }



    .qa-result-main {

        display: grid;

        grid-template-columns: minmax(0, 1fr) 260px;

        gap: 16px;

        align-items: start;

    }



    .qa-result-card {

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        background: #ffffff;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

        overflow: hidden;

    }



    .qa-result-card-head {

        padding: 16px 18px;

        border-bottom: 1px solid #eef2f7;

    }



    .qa-result-card-title {

        margin: 0;

        color: #0f172a;

        font-size: 14px;

        font-weight: 750;

    }



    .qa-result-card-text {

        margin-top: 4px;

        color: #94a3b8;

        font-size: 10px;

    }



    .qa-parameter-list {

        padding: 14px;

        background: #f8fafc;

        display: grid;

        gap: 10px;

    }



    .qa-parameter-card {

        padding: 14px;

        border: 1px solid #e5e7eb;

        border-radius: 11px;

        background: #ffffff;

    }



    .qa-parameter-top {

        display: flex;

        justify-content: space-between;

        align-items: flex-start;

        gap: 15px;

    }



    .qa-parameter-left {

        display: flex;

        gap: 9px;

        align-items: flex-start;

        min-width: 0;

    }



    .qa-parameter-code {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        flex: 0 0 auto;

        width: 25px;

        height: 25px;

        border-radius: 7px;

        background: #eff6ff;

        color: #2563eb;

        font-size: 10px;

        font-weight: 800;

    }



    .qa-parameter-name {

        padding-top: 2px;

        color: #0f172a;

        font-size: 11px;

        font-weight: 750;

        line-height: 1.5;

    }



    .qa-rating {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-width: 58px;

        min-height: 29px;

        padding: 0 9px;

        border-radius: 8px;

        font-size: 9px;

        font-weight: 800;

        text-transform: uppercase;

        white-space: nowrap;

    }



    .qa-rating-pass {

        border: 1px solid #bbf7d0;

        background: #f0fdf4;

        color: #15803d;

    }



    .qa-rating-fail {

        border: 1px solid #fecaca;

        background: #fef2f2;

        color: #b91c1c;

    }



    .qa-rating-na {

        border: 1px solid #dbe3ec;

        background: #f8fafc;

        color: #64748b;

    }



    .qa-reason-box {

        margin-top: 10px;

        padding: 10px 11px;

        border-radius: 8px;

        background: #f8fafc;

    }



    .qa-reason-label {

        color: #94a3b8;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .6px;

        text-transform: uppercase;

    }



    .qa-reason-text {

        margin-top: 4px;

        color: #475569;

        font-size: 10px;

        line-height: 1.55;

        white-space: pre-wrap;

    }



    .qa-empty-reason {

        color: #94a3b8;

        font-style: italic;

    }



    .qa-side-card {

        padding: 16px;

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        background: #ffffff;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

    }



    .qa-aqs-label {

        color: #94a3b8;

        font-size: 9px;

        font-weight: 750;

        letter-spacing: .7px;

        text-transform: uppercase;

    }



    .qa-aqs-value {

        margin-top: 6px;

        color: #0f172a;

        font-size: 40px;

        font-weight: 800;

        line-height: 1;

    }



    .qa-aqs-unit {

        font-size: 17px;

        color: #64748b;

        font-weight: 750;

    }



    .qa-status {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        margin-top: 11px;

        min-height: 28px;

        padding: 0 11px;

        border-radius: 999px;

        font-size: 9px;

        font-weight: 800;

        text-transform: uppercase;

    }



    .qa-status-green {

        border: 1px solid #bbf7d0;

        background: #f0fdf4;

        color: #15803d;

    }



    .qa-status-amber {

        border: 1px solid #fde68a;

        background: #fffbeb;

        color: #b45309;

    }



    .qa-status-red {

        border: 1px solid #fecaca;

        background: #fef2f2;

        color: #b91c1c;

    }



    .qa-side-divider {

        height: 1px;

        margin: 16px 0;

        background: #eef2f7;

    }



    .qa-side-item + .qa-side-item {

        margin-top: 12px;

    }



    .qa-side-item-label {

        color: #94a3b8;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .6px;

        text-transform: uppercase;

    }



    .qa-side-item-value {

        margin-top: 4px;

        color: #334155;

        font-size: 10px;

        font-weight: 650;

        line-height: 1.45;

        word-break: break-word;

    }



    .qa-feedback-card {

        margin-top: 16px;

        padding: 16px;

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        background: #ffffff;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

    }



    .qa-feedback-title {

        margin: 0;

        color: #0f172a;

        font-size: 12px;

        font-weight: 750;

    }



    .qa-feedback-text {

        margin-top: 8px;

        color: #475569;

        font-size: 10px;

        line-height: 1.6;

        white-space: pre-wrap;

    }



    .qa-feedback-empty {

        color: #94a3b8;

        font-style: italic;

    }



    .qa-feedback-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

        flex-wrap: wrap;

    }



    .qa-action-edit-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 34px;

        padding: 0 12px;

        border: 1px solid #cbd5e1;

        border-radius: 8px;

        background: #f8fafc;

        color: #334155;

        font-family: inherit;

        font-size: 10px;

        font-weight: 750;

        cursor: pointer;

    }



    .qa-action-edit-button:hover {

        background: #eef2f7;

    }



    .qa-action-editor {

        margin-top: 14px;

        padding-top: 14px;

        border-top: 1px solid #e5e7eb;

    }



    .qa-action-label {

        display: block;

        margin-bottom: 7px;

        color: #334155;

        font-size: 10px;

        font-weight: 750;

    }



    .qa-action-textarea {

        display: block;

        width: 100%;

        min-height: 140px;

        box-sizing: border-box;

        padding: 11px 12px;

        border: 1px solid #cbd5e1;

        border-radius: 9px;

        background: #ffffff;

        color: #334155;

        font-family: inherit;

        font-size: 12px;

        line-height: 1.55;

        resize: vertical;

    }



    .qa-action-textarea:focus {

        outline: 2px solid #bfdbfe;

        border-color: #60a5fa;

    }



    .qa-action-help {

        margin: 7px 0 0;

        color: #64748b;

        font-size: 10px;

        line-height: 1.5;

    }



    .qa-action-form-actions {

        display: flex;

        align-items: center;

        gap: 8px;

        flex-wrap: wrap;

        margin-top: 12px;

    }



    .qa-action-save-button {

        min-height: 36px;

        padding: 0 14px;

        border: 1px solid #0f766e;

        border-radius: 8px;

        background: #0f766e;

        color: #ffffff;

        font-family: inherit;

        font-size: 10px;

        font-weight: 800;

        cursor: pointer;

    }



    .qa-action-cancel-button {

        min-height: 36px;

        padding: 0 14px;

        border: 1px solid #cbd5e1;

        border-radius: 8px;

        background: #ffffff;

        color: #475569;

        font-family: inherit;

        font-size: 10px;

        font-weight: 750;

        cursor: pointer;

    }



    .qa-action-alert {

        margin: 12px 0 0;

        padding: 10px 12px;

        border-radius: 8px;

        font-size: 11px;

        line-height: 1.5;

    }



    .qa-action-alert-success {

        border: 1px solid #bbf7d0;

        background: #f0fdf4;

        color: #166534;

    }



    .qa-action-alert-error {

        border: 1px solid #fecaca;

        background: #fef2f2;

        color: #991b1b;

    }



    @media (max-width: 950px) {

        .qa-summary-grid {

            grid-template-columns: repeat(2, minmax(0, 1fr));

        }



        .qa-result-main {

            grid-template-columns: 1fr;

        }

    }



    @media (max-width: 650px) {

        .qa-result-header {

            flex-direction: column;

        }



        .qa-summary-grid {

            grid-template-columns: 1fr;

        }



        .qa-parameter-top {

            flex-direction: column;

        }

    }

</style>



<div class="qa-result-page">



    @php

        $isCompletedExtraAudit =

            isset($extraAuditRequest)

            && $extraAuditRequest

            && (int) $extraAuditRequest->completed_audit_id === (int) $audit->id;

    @endphp



    @if(session('extra_audit_success'))



    <div

        style="

            margin-bottom:14px;

            padding:11px 13px;

            border:1px solid #bbf7d0;

            border-radius:10px;

            background:#f0fdf4;

            color:#166534;

            font-size:10px;

            font-weight:700;

        "

    >

        {{ session('extra_audit_success') }}

    </div>



@endif





@if(session('extra_audit_info'))



    <div

        style="

            margin-bottom:14px;

            padding:11px 13px;

            border:1px solid #fde68a;

            border-radius:10px;

            background:#fffbeb;

            color:#92400e;

            font-size:10px;

            font-weight:700;

        "

    >

        {{ session('extra_audit_info') }}

    </div>



@endif





@if($errors->has('extra_audit'))



    <div

        style="

            margin-bottom:14px;

            padding:11px 13px;

            border:1px solid #fecaca;

            border-radius:10px;

            background:#fef2f2;

            color:#991b1b;

            font-size:10px;

            font-weight:700;

        "

    >

        {{ $errors->first('extra_audit') }}

    </div>



@endif



@if(session('delete_audit_error'))

    <div

        role="alert"

        style="

            margin-bottom:14px;

            padding:11px 13px;

            border:1px solid #fecaca;

            border-radius:10px;

            background:#fef2f2;

            color:#991b1b;

            font-size:10px;

            font-weight:700;

            line-height:1.5;

        "

    >

        {{ session('delete_audit_error') }}

    </div>

@endif



    <div class="qa-result-header">



        <div>

            <div class="qa-result-kicker">

                Quality Assurance

            </div>



            <h1 class="qa-result-title">

                Audit Result

            </h1>



            <p class="qa-result-subtitle">

                Detailed result of the completed QA audit.

            </p>

        </div>



        <div class="qa-result-header-actions">

            @if(!$isSuperAdmin)
            <form

                method="POST"

                action="{{ route('qa.audit.destroy', $audit->id) }}"

                onsubmit="return confirm('Delete audit #{{ $audit->id }} permanently? Its parameter ratings will also be deleted. This action cannot be undone.');"

                style="margin:0;"

            >

                @csrf

                @method('DELETE')



                <button type="submit" class="qa-delete-button">

                    Delete Audit

                </button>

            </form>
            @endif



            <a

                href="{{ $isSuperAdmin ? route('qa.reports') : route('qa.dashboard') }}"

                class="qa-back-button"

            >

                {{ $isSuperAdmin ? 'Back to QA Reports' : '← Back to QA Dashboard' }}

            </a>

        </div>



    </div>





    {{-- =========================================================

         SUMMARY

    ========================================================== --}}



    <div class="qa-summary-grid">



        <div class="qa-summary-card">

            <div class="qa-summary-label">

                Counsellor

            </div>



            <div class="qa-summary-value">

                {{ $counsellor->name ?? '—' }}

            </div>

        </div>





        <div class="qa-summary-card">

            <div class="qa-summary-label">

                Team

            </div>



            <div class="qa-summary-value">

                {{ $team->name ?? '—' }}

            </div>

        </div>





        <div class="qa-summary-card">

            <div class="qa-summary-label">

                QA

            </div>



            <div class="qa-summary-value">

                {{ $qaUser->name ?? '—' }}

            </div>

        </div>





        <div class="qa-summary-card">

            <div class="qa-summary-label">

                Audit Type

            </div>



            <div class="qa-summary-value">

                {{ $isCompletedExtraAudit ? 'Extra Audit' : ucfirst($audit->audit_type ?? 'Regular') }}

            </div>

        </div>



    </div>





    <div class="qa-result-main">



        {{-- =====================================================

             PARAMETERS

        ====================================================== --}}



        <div>



            <section class="qa-result-card">



                <div class="qa-result-card-head">



                    <h2 class="qa-result-card-title">

                        QA Parameters

                    </h2>



                    <div class="qa-result-card-text">

                        Individual result and observation for each audited parameter.

                    </div>



                </div>





                <div class="qa-parameter-list">



                    @forelse($parameters as $parameter)



                        @php

                            $rating = strtolower((string) $parameter->rating);



                            $ratingClass = match ($rating) {

                                'pass' => 'qa-rating-pass',

                                'fail' => 'qa-rating-fail',

                                'na' => 'qa-rating-na',

                                default => 'qa-rating-na',

                            };

                        @endphp



                        <div class="qa-parameter-card">



                            <div class="qa-parameter-top">



                                <div class="qa-parameter-left">



                                    <span class="qa-parameter-code">

                                        {{ $parameter->parameter_code }}

                                    </span>



                                    <div class="qa-parameter-name">

                                        {{ $parameter->parameter_name }}

                                    </div>



                                </div>



                                <span class="qa-rating {{ $ratingClass }}">

                                    {{ strtoupper($parameter->rating) }}

                                </span>



                            </div>





                            <div class="qa-reason-box">



                                <div class="qa-reason-label">

                                    Detailed Reason

                                </div>



                                <div class="qa-reason-text">



                                    @if(filled($parameter->detailed_reason))

                                        {{ $parameter->detailed_reason }}

                                    @else

                                        <span class="qa-empty-reason">

                                            No reason or observation recorded.

                                        </span>

                                    @endif



                                </div>



                            </div>



                        </div>



                    @empty



                        <div class="qa-parameter-card">

                            <div class="qa-reason-text">

                                No parameter results were found for this audit.

                            </div>

                        </div>



                    @endforelse



                </div>



            </section>





            {{-- =================================================

                 FEEDBACK

            ================================================== --}}



            <section class="qa-feedback-card">



                <div class="qa-feedback-header">

                    <h3 class="qa-feedback-title">

                        Action Items / QA Feedback &amp; Coaching Notes

                    </h3>



                    @if(!$isSuperAdmin)
                    <button

                        type="button"

                        class="qa-action-edit-button"

                        id="qa-action-items-edit-button"

                        @if($errors->has('action_items')) hidden @endif

                        onclick="document.getElementById('qa-action-items-editor').hidden = false; document.getElementById('qa-action-items-edit-button').hidden = true; document.getElementById('qa-action-items-textarea').focus();"

                    >

                        Amend Action Items

                    </button>
                    @endif

                </div>



                @if(session('action_items_updated'))

                    <div class="qa-action-alert qa-action-alert-success" role="status">

                        {{ session('action_items_updated') }}

                    </div>

                @endif



                @if($errors->has('action_items'))

                    <div class="qa-action-alert qa-action-alert-error" role="alert">

                        {{ $errors->first('action_items') }}

                    </div>

                @endif



                <div class="qa-feedback-text">

                    @if(filled($audit->feedback))

                        {{ $audit->feedback }}

                    @else

                        <span class="qa-feedback-empty">

                            No action items or overall feedback have been recorded.

                        </span>

                    @endif

                </div>



                @if(!$isSuperAdmin)
                <div

                    class="qa-action-editor"

                    id="qa-action-items-editor"

                    @if(!$errors->has('action_items')) hidden @endif

                >

                    <form

                        method="POST"

                        action="{{ route('qa.audit.action-items.update', $audit->id) }}"

                    >

                        @csrf

                        @method('PATCH')



                        <label class="qa-action-label" for="qa-action-items-textarea">

                            Action Items / QA Feedback / Coaching Notes

                        </label>



                        <textarea

                            class="qa-action-textarea"

                            id="qa-action-items-textarea"

                            name="action_items"

                            maxlength="10000"

                            aria-describedby="qa-action-items-help"

                        >{{ old('action_items', $audit->feedback ?? '') }}</textarea>



                        <p class="qa-action-help" id="qa-action-items-help">

                            This updates only the existing feedback/action-items notes. Audit scores and individual parameter ratings will remain unchanged.

                        </p>



                        <div class="qa-action-form-actions">

                            <button type="submit" class="qa-action-save-button">

                                Save Action Items

                            </button>



                            <button

                                type="button"

                                class="qa-action-cancel-button"

                                onclick="document.getElementById('qa-action-items-editor').hidden = true; document.getElementById('qa-action-items-edit-button').hidden = false;"

                            >

                                Cancel

                            </button>

                        </div>

                    </form>

                </div>
                @endif



            </section>



        </div>





        {{-- =====================================================

             SUMMARY SIDE PANEL

        ====================================================== --}}



        <aside class="qa-side-card">



            <div class="qa-aqs-label">

                AQS

            </div>



            <div class="qa-aqs-value">

                {{ $audit->aqs_percentage ?? 0 }}<span class="qa-aqs-unit">%</span>

            </div>





            @php

                $status = strtolower((string) ($audit->qa_status ?? ''));



                $statusClass = match ($status) {

                    'green' => 'qa-status-green',

                    'amber' => 'qa-status-amber',

                    'red' => 'qa-status-red',

                    default => 'qa-status-amber',

                };

            @endphp



            <div class="qa-status {{ $statusClass }}">

                {{ ucfirst($audit->qa_status ?? 'Unknown') }}

            </div>



                @if(strtolower((string) $audit->qa_status) === 'red' || $isCompletedExtraAudit)



    <div

        style="

            margin-top:14px;

            padding:12px;

            border:1px solid #fecaca;

            border-radius:10px;

            background:#fef2f2;

        "

    >



        <div

            style="

                color:#991b1b;

                font-size:9px;

                font-weight:800;

                letter-spacing:.6px;

                text-transform:uppercase;

            "

        >

            {{ $isCompletedExtraAudit ? 'Extra Audit' : 'Failed Audit' }}

        </div>



        <div

            style="

                margin-top:5px;

                color:#7f1d1d;

                font-size:9px;

                line-height:1.5;

            "

        >

            @if($isCompletedExtraAudit)

                This is the completed Extra Audit requested for the original failed QA audit.

            @else

                This audit is below the required AQS threshold.

            @endif

        </div>



        @if(isset($extraAuditRequest) && $extraAuditRequest)



            @if($extraAuditRequest->status === 'pending' && ! $isCompletedExtraAudit)



                <div

                    style="

                        margin-top:10px;

                        padding:9px 10px;

                        border:1px solid #fde68a;

                        border-radius:8px;

                        background:#fffbeb;

                        color:#92400e;

                        font-size:9px;

                        font-weight:750;

                    "

                >

                    ⏳ Extra Audit Pending

                </div>



                @if(!$isSuperAdmin)
                <a

                    href="{{ route(

                        'qa.audit.extra.create',

                        [

                            'counsellor' => $counsellor->id,

                            'extraAuditRequest' => $extraAuditRequest->id,

                        ]

                    ) }}"

                    style="

                        display:inline-flex;

                        align-items:center;

                        justify-content:center;

                        width:100%;

                        min-height:36px;

                        margin-top:8px;

                        border:1px solid #d97706;

                        border-radius:8px;

                        background:#d97706;

                        color:#ffffff;

                        font-size:9px;

                        font-weight:800;

                        text-decoration:none;

                        box-sizing:border-box;

                    "

                >

                    ▶ Start Extra Audit

                </a>
                @endif



            @elseif($extraAuditRequest->status === 'completed')



                <div

                    style="

                        margin-top:10px;

                        padding:9px 10px;

                        border:1px solid #bbf7d0;

                        border-radius:8px;

                        background:#f0fdf4;

                        color:#166534;

                        font-size:9px;

                        font-weight:750;

                    "

                >

                    ✓ Extra Audit Completed

                </div>



                @if($isCompletedExtraAudit)



                    @if($extraAuditRequest->original_audit_id)



                        <a

                            href="{{ route(

                                'qa.audit.result',

                                $extraAuditRequest->original_audit_id

                            ) }}"

                            style="

                                display:inline-flex;

                                align-items:center;

                                justify-content:center;

                                width:100%;

                                min-height:34px;

                                margin-top:8px;

                                border:1px solid #16a34a;

                                border-radius:8px;

                                background:#ffffff;

                                color:#15803d;

                                font-size:9px;

                                font-weight:750;

                                text-decoration:none;

                                box-sizing:border-box;

                            "

                        >

                            View Original Failed Audit

                        </a>



                    @endif



                @elseif($extraAuditRequest->completed_audit_id)



                    <a

                        href="{{ route(

                            'qa.audit.result',

                            $extraAuditRequest->completed_audit_id

                        ) }}"

                        style="

                            display:inline-flex;

                            align-items:center;

                            justify-content:center;

                            width:100%;

                            min-height:34px;

                            margin-top:8px;

                            border:1px solid #16a34a;

                            border-radius:8px;

                            background:#ffffff;

                            color:#15803d;

                            font-size:9px;

                            font-weight:750;

                            text-decoration:none;

                            box-sizing:border-box;

                        "

                    >

                        View Extra Audit Result

                    </a>



                @endif



            @endif



        @elseif(!$isCompletedExtraAudit)



            @if(!$isSuperAdmin)
            <form

                method="POST"

                action="{{ route(

                    'qa.audit.extra.request',

                    $audit->id

                ) }}"

                style="margin-top:10px;"

            >

                @csrf



                <button

                    type="submit"

                    style="

                        width:100%;

                        min-height:36px;

                        border:1px solid #dc2626;

                        border-radius:8px;

                        background:#dc2626;

                        color:#ffffff;

                        font-family:inherit;

                        font-size:9px;

                        font-weight:800;

                        cursor:pointer;

                    "

                >

                    🔁 Request Extra Audit

                </button>



            </form>
            @endif



        @endif



    </div>



@endif





            <div class="qa-side-divider"></div>





            <div class="qa-side-item">



                <div class="qa-side-item-label">

                    Student / Lead Phone Number

                </div>



                <div class="qa-side-item-value">

                    {{ $audit->phone_number ?? '—' }}

                </div>



            </div>





            <div class="qa-side-item">



                <div class="qa-side-item-label">

                    Audit Date

                </div>



                <div class="qa-side-item-value">

                    @if(!empty($audit->audited_at))

                        {{ \Carbon\Carbon::parse($audit->audited_at)->format('d M Y, h:i A') }}

                    @else

                        —

                    @endif

                </div>



            </div>





            <div class="qa-side-item">



                <div class="qa-side-item-label">

                    Call Duration

                </div>



                <div class="qa-side-item-value">

                    @php

                        $callDurationSeconds = is_numeric($audit->call_duration_seconds ?? null)

                            ? max(0, (int) $audit->call_duration_seconds)

                            : null;

                    @endphp



                    @if($callDurationSeconds !== null)

                        @if($callDurationSeconds >= 3600)

                            {{ intdiv($callDurationSeconds, 3600) }}:{{ str_pad((string) intdiv($callDurationSeconds % 3600, 60), 2, '0', STR_PAD_LEFT) }}:{{ str_pad((string) ($callDurationSeconds % 60), 2, '0', STR_PAD_LEFT) }}

                        @else

                            {{ intdiv($callDurationSeconds, 60) }}:{{ str_pad((string) ($callDurationSeconds % 60), 2, '0', STR_PAD_LEFT) }}

                        @endif

                    @else

                        —

                    @endif

                </div>



            </div>





            <div class="qa-side-item">



                <div class="qa-side-item-label">

                    Audit ID

                </div>



                <div class="qa-side-item-value">

                    #{{ $audit->id }}

                </div>



            </div>





        </aside>



    </div>



</div>



@endsection