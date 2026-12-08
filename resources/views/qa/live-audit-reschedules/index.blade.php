
@extends('layouts.app')

@section('title', 'Live Audit Reschedule Requests')

@section('content')
<style>
    .lar-page { max-width: 1250px; margin: 0 auto; padding: 8px 0 32px; color: #101828; }
    .lar-header { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 22px; }
    .lar-title { margin: 0; font-size: 27px; font-weight: 800; letter-spacing: -.025em; }
    .lar-subtitle { margin: 7px 0 0; color: #667085; font-size: 13px; line-height: 1.6; }
    .lar-card { overflow: hidden; border: 1px solid #e4e7ec; border-radius: 14px; background: #fff; box-shadow: 0 3px 12px rgba(16,24,40,.035); }
    .lar-card-head { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; padding: 17px 20px; border-bottom: 1px solid #eaecf0; background: #fcfcfd; }
    .lar-card-head h2 { margin: 0; font-size: 16px; font-weight: 800; }
    .lar-muted { color: #667085; font-size: 12px; }
    .lar-alert { padding: 12px 15px; border: 1px solid #abefc6; border-radius: 9px; margin-bottom: 15px; background: #ecfdf3; color: #067647; font-size: 13px; }
    .lar-alert-info { border-color: #b2ddff; background: #eff8ff; color: #175cd3; }
    .lar-alert-error { border-color: #fecdca; background: #fef3f2; color: #b42318; }
    .lar-item { padding: 20px; border-bottom: 1px solid #eaecf0; }
    .lar-item:last-child { border-bottom: 0; }
    .lar-item-pending { box-shadow: inset 3px 0 #f79009; background: #fffdf8; }
    .lar-item-top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 15px; }
    .lar-item-title { margin: 0; font-size: 16px; font-weight: 800; }
    .lar-meta { margin-top: 5px; color: #667085; font-size: 12px; line-height: 1.6; }
    .lar-badge { display: inline-flex; align-items: center; padding: 5px 9px; border-radius: 999px; background: #f2f4f7; color: #475467; font-size: 10px; font-weight: 800; }
    .lar-badge-pending { background: #fef0c7; color: #93370d; }
    .lar-badge-approved { background: #dcfae6; color: #067647; }
    .lar-badge-declined { background: #fee4e2; color: #b42318; }
    .lar-reason { margin: 12px 0 16px; padding: 14px; border: 1px solid #eaecf0; border-radius: 9px; background: #fff; }
    .lar-reason-label { margin-bottom: 6px; color: #667085; font-size: 10px; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
    .lar-reason-text { color: #344054; font-size: 13px; line-height: 1.65; white-space: pre-line; overflow-wrap: anywhere; }
    .lar-section-title { margin: 16px 0 10px; font-size: 13px; font-weight: 800; }
    .lar-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    .lar-field { display: flex; flex-direction: column; gap: 6px; }
    .lar-field label { color: #475467; font-size: 11px; font-weight: 750; }
    .lar-field input, .lar-field textarea { width: 100%; min-height: 40px; padding: 9px 11px; border: 1px solid #d0d5dd; border-radius: 8px; background: #fff; color: #101828; font: inherit; font-size: 12px; box-sizing: border-box; }
    .lar-field textarea { min-height: 76px; resize: vertical; }
    .lar-field input:focus, .lar-field textarea:focus { outline: none; border-color: #84adff; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .lar-error { color: #b42318; font-size: 11px; }
    .lar-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 16px; }
    .lar-button { display: inline-flex; justify-content: center; align-items: center; min-height: 39px; padding: 9px 14px; border: 1px solid #d0d5dd; border-radius: 8px; background: #fff; color: #344054; font-family: inherit; font-size: 12px; font-weight: 800; cursor: pointer; text-decoration: none; }
    .lar-button-approve { border-color: #039855; background: #039855; color: #fff; }
    .lar-button-approve:hover { background: #027a48; }
    .lar-button-decline { border-color: #fda29b; background: #fff; color: #b42318; }
    .lar-button-decline:hover { background: #fef3f2; }
    .lar-empty { padding: 38px 18px; text-align: center; color: #667085; font-size: 13px; }
    .lar-pagination { padding: 16px 20px; border-top: 1px solid #eaecf0; }
    @media (max-width: 650px) { .lar-title { font-size: 23px; } .lar-item { padding: 15px; } .lar-grid { grid-template-columns: 1fr; } .lar-actions { flex-direction: column; } .lar-actions button { width: 100%; } }
</style>

<div class="lar-page">
    <header class="lar-header">
        <div>
            <h1 class="lar-title">Live Audit Reschedule Requests</h1>
            <p class="lar-subtitle">
                Review counsellor requests, confirm an alternative slot and notify the counsellor of your decision.
            </p>
        </div>

        <a href="{{ route('qa.live-audit-schedules.index') }}" class="lar-button">
            ← Back to schedules
        </a>
    </header>

    @if (session('success'))
        <div class="lar-alert" role="status">{{ session('success') }}</div>
    @endif

    @if (session('info'))
        <div class="lar-alert lar-alert-info" role="status">{{ session('info') }}</div>
    @endif

    @if ($errors->any())
        <div class="lar-alert lar-alert-error" role="alert">
            <strong>Please review the following:</strong>
            <ul style="margin:8px 0 0;padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="lar-card">
        <div class="lar-card-head">
            <h2>Requests assigned to you</h2>
            <span class="lar-muted">{{ $requests->total() }} total</span>
        </div>

        @forelse ($requests as $item)
            @php
                $pending = $item->status === 'pending';

                $statusClass = match ($item->status) {
                    'pending' => 'lar-badge-pending',
                    'approved' => 'lar-badge-approved',
                    'declined' => 'lar-badge-declined',
                    default => '',
                };
            @endphp

            <article class="lar-item {{ $pending ? 'lar-item-pending' : '' }}">
                <div class="lar-item-top">
                    <div>
                        <h3 class="lar-item-title">{{ $item->counsellor_name }}</h3>
                        <div class="lar-meta">
                            Team: {{ $item->team_name }}<br>
                            Requested: {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') : 'Time unavailable' }}<br>
                            Live Audit request #{{ $item->live_audit_request_id }}
                        </div>
                    </div>

                    <span class="lar-badge {{ $statusClass }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                <div class="lar-reason">
                    <div class="lar-reason-label">Counsellor's reason</div>
                    <div class="lar-reason-text">{{ $item->reason }}</div>
                </div>

                <div class="lar-grid">
                    <div>
                        <div class="lar-reason-label">Original slot</div>
                        <div class="lar-reason-text">
                            {{ \Carbon\Carbon::parse($item->scheduled_start_at)->format('d M Y, h:i A') }}
                            – {{ \Carbon\Carbon::parse($item->scheduled_end_at)->format('h:i A') }}
                        </div>
                    </div>

                    <div>
                        <div class="lar-reason-label">Counsellor's preferred slot</div>
                        <div class="lar-reason-text">
                            @if ($item->proposed_start_at && $item->proposed_end_at)
                                {{ \Carbon\Carbon::parse($item->proposed_start_at)->format('d M Y, h:i A') }}
                                – {{ \Carbon\Carbon::parse($item->proposed_end_at)->format('h:i A') }}
                            @else
                                No preferred time provided
                            @endif
                        </div>
                    </div>
                </div>

                @if ($item->status !== 'pending')
                    <div class="lar-reason" style="margin-top:16px;margin-bottom:0;">
                        <div class="lar-reason-label">Decision details</div>
                        <div class="lar-reason-text">
                            {{ $item->review_note ?: 'No review note provided.' }}
                            @if ($item->reviewer_name)
                                <br>Reviewed by: {{ $item->reviewer_name }}
                            @endif
                            @if ($item->reviewed_at)
                                <br>Reviewed: {{ \Carbon\Carbon::parse($item->reviewed_at)->format('d M Y, h:i A') }}
                            @endif
                        </div>
                    </div>
                @endif

                @if ($pending)
                    <h4 class="lar-section-title">Review this request</h4>

                    <form
                        method="POST"
                        action="{{ route('qa.live-audit-reschedules.review', $item->id) }}"
                    >
                        @csrf

                        <div class="lar-grid">
                            <div class="lar-field">
                                <label for="approved-start-{{ $item->id }}">Confirmed start time (required to approve)</label>
                                <input
                                    type="datetime-local"
                                    id="approved-start-{{ $item->id }}"
                                    name="approved_start_at"
                                    value="{{ old('approved_start_at', $item->proposed_start_at ? \Carbon\Carbon::parse($item->proposed_start_at)->format('Y-m-d\TH:i') : '') }}"
                                >
                            </div>

                            <div class="lar-field">
                                <label for="approved-end-{{ $item->id }}">Confirmed end time (required to approve)</label>
                                <input
                                    type="datetime-local"
                                    id="approved-end-{{ $item->id }}"
                                    name="approved_end_at"
                                    value="{{ old('approved_end_at', $item->proposed_end_at ? \Carbon\Carbon::parse($item->proposed_end_at)->format('Y-m-d\TH:i') : '') }}"
                                >
                            </div>

                            <div class="lar-field" style="grid-column:1/-1;">
                                <label for="review-note-{{ $item->id }}">Decision note (required when declining)</label>
                                <textarea
                                    id="review-note-{{ $item->id }}"
                                    name="review_note"
                                    maxlength="2000"
                                    placeholder="Explain your decision to the counsellor..."
                                >{{ old('review_note') }}</textarea>
                            </div>
                        </div>

                        <div class="lar-actions">
                            <button
                                type="submit"
                                name="decision"
                                value="approve"
                                class="lar-button lar-button-approve"
                            >
                                ✓ Approve reschedule
                            </button>

                            <button
                                type="submit"
                                name="decision"
                                value="decline"
                                class="lar-button lar-button-decline"
                            >
                                Decline request
                            </button>
                        </div>
                    </form>
                @endif
            </article>
        @empty
            <div class="lar-empty">
                No reschedule requests have been submitted yet.
            </div>
        @endforelse

        @if ($requests->hasPages())
            <div class="lar-pagination">
                {{ $requests->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
