
@extends('layouts.app')

@section('title', 'My Notifications')

@section('content')
<style>
    .cn-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 8px 0 32px;
        color: #101828;
    }

    .cn-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
    }

    .cn-title {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -.03em;
    }

    .cn-subtitle {
        margin: 7px 0 0;
        color: #667085;
        font-size: 13px;
        line-height: 1.6;
    }

    .cn-back,
    .cn-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 13px;
        border: 1px solid #d0d5dd;
        border-radius: 9px;
        background: #fff;
        color: #344054;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
    }

    .cn-back:hover,
    .cn-button:hover {
        background: #f9fafb;
    }

    .cn-button-primary {
        border-color: #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .cn-button-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .cn-summary {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 16px 18px;
        border: 1px solid #e4e7ec;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(16, 24, 40, .035);
    }

    .cn-summary-number {
        color: #2563eb;
        font-size: 25px;
        font-weight: 800;
    }

    .cn-summary-label {
        color: #475467;
        font-size: 12px;
    }

    .cn-notice {
        margin-bottom: 16px;
        padding: 12px 15px;
        border: 1px solid #abefc6;
        border-radius: 9px;
        background: #ecfdf3;
        color: #067647;
        font-size: 13px;
    }

    .cn-section {
        overflow: hidden;
        border: 1px solid #e4e7ec;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(16, 24, 40, .035);
    }

    .cn-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 17px 19px;
        border-bottom: 1px solid #eaecf0;
        background: #fcfcfd;
    }

    .cn-section-header h2 {
        margin: 0;
        font-size: 16px;
        font-weight: 800;
    }

    .cn-section-header span {
        color: #667085;
        font-size: 11px;
    }

    .cn-list {
        display: grid;
        gap: 0;
    }

    .cn-item {
        padding: 20px;
        border-bottom: 1px solid #eaecf0;
    }

    .cn-item:last-child {
        border-bottom: 0;
    }

    .cn-item-unread {
        background: #fffdf7;
        box-shadow: inset 3px 0 #f59e0b;
    }

    .cn-item-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 12px;
    }

    .cn-item-title {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
        color: #101828;
    }

    .cn-sender {
        margin-top: 5px;
        color: #667085;
        font-size: 12px;
    }

    .cn-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .cn-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 9px;
        border-radius: 999px;
        background: #f2f4f7;
        color: #475467;
        font-size: 10px;
        font-weight: 800;
    }

    .cn-badge-unread {
        background: #fef0c7;
        color: #93370d;
    }

    .cn-badge-read {
        background: #ecfdf3;
        color: #067647;
    }

    .cn-badge-coming {
        background: #dcfae6;
        color: #067647;
    }

    .cn-badge-on-call {
        background: #eff8ff;
        color: #175cd3;
    }

    .cn-message {
        margin: 12px 0;
        padding: 13px 14px;
        border: 1px solid #eaecf0;
        border-radius: 9px;
        background: #fff;
        color: #344054;
        font-size: 13px;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .cn-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 18px;
        color: #667085;
        font-size: 11px;
    }

    .cn-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 15px;
    }

    .cn-form {
        margin: 0;
    }

    .cn-button-coming {
        border-color: #12b76a;
        background: #ecfdf3;
        color: #067647;
    }

    .cn-button-coming:hover {
        background: #d1fadf;
    }

    .cn-button-call {
        border-color: #84adff;
        background: #eff8ff;
        color: #175cd3;
    }

    .cn-button-ready {
        border-color: #12b76a;
        background: #ecfdf3;
        color: #067647;
    }

    .cn-empty {
        padding: 48px 20px;
        text-align: center;
        color: #667085;
    }

    .cn-empty-icon {
        margin-bottom: 10px;
        font-size: 30px;
    }

    .cn-empty h3 {
        margin: 0 0 7px;
        color: #344054;
        font-size: 16px;
    }

    .cn-empty p {
        margin: 0;
        font-size: 12px;
    }

    .cn-pagination {
        padding: 16px 20px;
        border-top: 1px solid #eaecf0;
    }

    @media (max-width: 600px) {
        .cn-title {
            font-size: 23px;
        }

        .cn-item {
            padding: 15px;
        }

        .cn-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .cn-actions form,
        .cn-actions button {
            width: 100%;
        }
    }
</style>

<div class="cn-page">
    <header class="cn-header">
        <div>
            <h1 class="cn-title">My Notifications</h1>
            <p class="cn-subtitle">
                View Live Audit requests, reminders and responses in one place.
                Respond to each request from here.
            </p>
        </div>

        <a
            href="{{ route('dashboard.counsellor') }}"
            class="cn-back"
        >
            ← Back to dashboard
        </a>
    </header>

    @if (session('success'))
        <div class="cn-notice" role="status">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
    <div class="cn-notice" role="alert"
         style="background:#fef3f2;border-color:#fecdca;color:#b42318;">
        <strong>Please check the following:</strong>
        <ul style="margin:8px 0 0;padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="cn-summary">
        <div class="cn-summary-number">
            {{ $unreadCount }}
        </div>

        <div>
            <div style="font-weight:800;font-size:13px;">
                Unread notifications
            </div>
            <div class="cn-summary-label">
                Your recent notifications and reminders are kept below.
            </div>
        </div>
    </div>

    <section class="cn-section">
        <div class="cn-section-header">
            <h2>All notifications</h2>
            <span>
                {{ $notifications->total() }}
                {{ $notifications->total() === 1 ? 'notification' : 'notifications' }}
            </span>
        </div>

        @if ($notifications->count())
            <div class="cn-list">
                @foreach ($notifications as $notification)
                    @php
                        $type = strtolower((string) $notification->type);

                        $title = match ($type) {
                            'live_audit' => 'Live Audit Request',
                            'live_audit_reminder' => 'Live Audit Reminder',
                            'extra_qa_audit' => 'Extra QA Audit Request',
                            'qa_audit_reminder' => 'QA Reminder',
                            default => 'QA Notification',
                        };

                        $isReminder = $type === 'live_audit_reminder';

                        $hasResponded = ! empty($notification->response_status);

                        $needsResponse =
                            $notification->status === 'unread'
                            && ! $hasResponded
                            && in_array($type, ['live_audit', 'live_audit_reminder', 'extra_qa_audit'], true);

                        $responseLabel = match (
                            strtolower((string) $notification->response_status)
                        ) {
                            'coming' => 'Coming',
                            'on_call' => 'On Call',
                            'ready' => 'Ready for audit',
                            'acknowledged' => 'Acknowledged',
                            default => $notification->response_status
                                ? ucfirst(str_replace('_', ' ', $notification->response_status))
                                : null,
                        };
                    @endphp

                    <article class="cn-item {{ $notification->status === 'unread' ? 'cn-item-unread' : '' }}">
                        <div class="cn-item-top">
                            <div>
                                <h3 class="cn-item-title">
                                    {{ $title }}
                                </h3>

                                <div class="cn-sender">
                                    From:
                                    {{ $notification->sender_name ?: 'QA team member' }}
                                </div>
                            </div>

                            <div class="cn-badges">
                                @if ($notification->status === 'unread')
                                    <span class="cn-badge cn-badge-unread">
                                        Unread
                                    </span>
                                @else
                                    <span class="cn-badge cn-badge-read">
                                        Read
                                    </span>
                                @endif

                                @if ($responseLabel)
                                    <span class="cn-badge {{ $notification->response_status === 'coming' ? 'cn-badge-coming' : ($notification->response_status === 'on_call' ? 'cn-badge-on-call' : '') }}">
                                        {{ $responseLabel }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="cn-message">{{ $notification->message }}</div>
                        <div class="cn-meta">
                            <span>
                                Received:
                                {{ $notification->sent_at
                                    ? \Carbon\Carbon::parse($notification->sent_at)->format('d M Y, h:i A')
                                    : 'Time unavailable' }}
                            </span>

                            @if ($notification->responded_at)
                                <span>
                                    Responded:
                                    {{ \Carbon\Carbon::parse($notification->responded_at)->format('d M Y, h:i A') }}
                                </span>
                            @endif
                        </div>

                        
@php
    $canRequestReschedule =
        ! empty($notification->live_audit_request_id)
        && in_array(
            $notification->live_audit_status,
            ['scheduled', 'acknowledged'],
            true
        )
        && empty($notification->live_audit_escalated_at)
        && ! empty($notification->live_audit_scheduled_end_at)
        && \Carbon\Carbon::parse(
            $notification->live_audit_scheduled_end_at
        )->isFuture()
        && empty($notification->pending_reschedule_id);

    $reschedulePending =
        $notification->live_audit_status === 'reschedule_pending'
        || ! empty($notification->pending_reschedule_id);
@endphp

@if ($reschedulePending)
    <div class="cn-notice" style="margin-top:14px;margin-bottom:0;">
        Your reschedule request is awaiting QA review. The original slot
        remains recorded until a decision is made.
    </div>
@elseif ($canRequestReschedule)
    <details style="margin-top:15px;">
        <summary style="cursor:pointer;color:#2563eb;font-size:12px;font-weight:800;">
            Request Reschedule
        </summary>

        <form
            class="cn-form"
            method="POST"
            action="{{ route('counsellor.notifications.reschedule', $notification->id) }}"
            style="margin-top:14px;padding:16px;border:1px solid #e4e7ec;border-radius:10px;background:#fcfcfd;"
        >
            @csrf

            <div class="cn-field" style="margin-bottom:12px;">
                <label for="reschedule-reason-{{ $notification->id }}"
                       style="display:block;margin-bottom:6px;font-size:12px;font-weight:750;">
                    Reason for rescheduling *
                </label>

                <textarea
                    id="reschedule-reason-{{ $notification->id }}"
                    name="reason"
                    required
                    minlength="5"
                    maxlength="1000"
                    rows="3"
                    placeholder="Briefly explain why you need a different time..."
                    style="width:100%;box-sizing:border-box;padding:10px;border:1px solid #d0d5dd;border-radius:8px;font:inherit;font-size:12px;"
                >{{ old('reason') }}</textarea>
            </div>

            <p style="margin:0 0 12px;color:#667085;font-size:11px;line-height:1.5;">
                Preferred timing is optional. Leave both fields blank if
                you would like QA to suggest a suitable slot.
            </p>

            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;">
                <div>
                    <label for="reschedule-start-{{ $notification->id }}"
                           style="display:block;margin-bottom:6px;font-size:12px;font-weight:750;">
                        Preferred start
                    </label>

                    <input
                        id="reschedule-start-{{ $notification->id }}"
                        type="datetime-local"
                        name="proposed_start_at"
                        value="{{ old('proposed_start_at') }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        style="width:100%;box-sizing:border-box;min-height:40px;padding:8px;border:1px solid #d0d5dd;border-radius:8px;font:inherit;font-size:11px;"
                    >
                </div>

                <div>
                    <label for="reschedule-end-{{ $notification->id }}"
                           style="display:block;margin-bottom:6px;font-size:12px;font-weight:750;">
                        Preferred end
                    </label>

                    <input
                        id="reschedule-end-{{ $notification->id }}"
                        type="datetime-local"
                        name="proposed_end_at"
                        value="{{ old('proposed_end_at') }}"
                        min="{{ now()->format('Y-m-d\TH:i') }}"
                        style="width:100%;box-sizing:border-box;min-height:40px;padding:8px;border:1px solid #d0d5dd;border-radius:8px;font:inherit;font-size:11px;"
                    >
                </div>
            </div>

            <div class="cn-actions">
                <button type="submit" class="cn-button cn-button-primary">
                    Submit Reschedule Request
                </button>
            </div>
        </form>
    </details>
@endif


                        @if ($needsResponse)
                            <div class="cn-actions">
                                @if ($isReminder)
                                    <form
                                        class="cn-form"
                                        method="POST"
                                        action="{{ route('counsellor.qa.notification.acknowledge', $notification->id) }}"
                                    >
                                        @csrf
                                        <input
                                            type="hidden"
                                            name="response_status"
                                            value="ready"
                                        >

                                        <button
                                            type="submit"
                                            class="cn-button cn-button-ready"
                                        >
                                            ✓ OK, I'll be ready
                                        </button>
                                    </form>
                                @else
                                    <form
                                        class="cn-form"
                                        method="POST"
                                        action="{{ route('counsellor.qa.notification.acknowledge', $notification->id) }}"
                                    >
                                        @csrf
                                        <input
                                            type="hidden"
                                            name="response_status"
                                            value="coming"
                                        >

                                        <button
                                            type="submit"
                                            class="cn-button cn-button-coming"
                                        >
                                            ✓ I'm Coming
                                        </button>
                                    </form>

                                    <form
                                        class="cn-form"
                                        method="POST"
                                        action="{{ route('counsellor.qa.notification.acknowledge', $notification->id) }}"
                                    >
                                        @csrf
                                        <input
                                            type="hidden"
                                            name="response_status"
                                            value="on_call"
                                        >

                                        <button
                                            type="submit"
                                            class="cn-button cn-button-call"
                                        >
                                            ☎ I'm On Call
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($notifications->hasPages())
                <div class="cn-pagination">
                    {{ $notifications->links() }}
                </div>
            @endif
        @else
            <div class="cn-empty">
                <div class="cn-empty-icon">♧</div>
                <h3>You're all caught up</h3>
                <p>New Live Audit requests and reminders will appear here.</p>
            </div>
        @endif
    </section>
</div>
@endsection
