@extends('layouts.app')

@section('title', 'Request Assistance')

@section('content')
@include('support.partials.styles')

<style>
    /* Support Centre — aligned with the main dashboard visual system */
    .support-page {
        --support-navy: #172b49;
        --support-blue: #2563eb;
        --support-text: #172b49;
        --support-muted: #8192aa;
        --support-border: #e0e8f2;
        width: 100%;
        max-width: none;
        min-height: 100vh;
        margin: 0;
        padding: 24px clamp(16px, 2.2vw, 32px) 34px;
        color: var(--support-text);
        background: #f3f6fa;
        box-sizing: border-box;
        overflow-x: clip;
        font-family: inherit;
        font-size: 11px;
        font-weight: 400;
    }

    .support-page *,
    .support-page *::before,
    .support-page *::after { box-sizing: border-box; }

    .support-page h1,
    .support-page h2,
    .support-page p { margin-top: 0; }

    .support-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 136px;
        margin-bottom: 19px;
        padding: 25px clamp(22px, 2.5vw, 36px);
        overflow: hidden;
        border: 1px solid rgba(120,158,207,.24);
        border-radius: 16px;
        background: linear-gradient(112deg, #172b49 0%, #1d3d66 54%, #284f7d 100%);
        box-shadow: 0 10px 26px rgba(22,48,82,.14), inset 0 1px 0 rgba(255,255,255,.06);
    }

    .support-hero::before,
    .support-hero::after {
        content: "";
        position: absolute;
        z-index: -1;
        pointer-events: none;
        border: 1px solid rgba(178,207,240,.10);
        border-radius: 50%;
    }

    .support-hero::before {
        width: 350px;
        height: 350px;
        top: -205px;
        right: 10%;
        box-shadow: 0 0 0 42px rgba(178,207,240,.045), 0 0 0 84px rgba(178,207,240,.025);
    }

    .support-hero::after {
        width: 250px;
        height: 250px;
        top: -155px;
        right: 25%;
        border-color: rgba(178,207,240,.075);
    }

    .support-hero > div { position: relative; z-index: 1; max-width: 760px; }

    .support-page .eyebrow {
        margin-bottom: 7px;
        color: #b9cde7;
        font-size: 9px;
        line-height: 1.3;
        font-weight: 500;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .support-page .support-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(23px, 2.2vw, 29px);
        line-height: 1.2;
        font-weight: 500;
        letter-spacing: -.025em;
    }

    .support-page .support-hero p:last-child {
        margin: 7px 0 0;
        color: #d5e2f2;
        font-size: 12px;
        line-height: 1.55;
        font-weight: 400;
    }

    .support-hero-tag {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        padding: 8px 12px;
        border: 1px solid rgba(215,231,249,.22);
        border-radius: 999px;
        color: #d8e6f6;
        background: rgba(218,234,252,.09);
        font-size: 9px;
        font-weight: 400;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .support-alert {
        margin: 0 0 15px;
        padding: 11px 14px;
        border: 1px solid #cfe9dc;
        border-left: 3px solid #239b68;
        border-radius: 10px;
        color: #216b4d;
        background: #f2faf5;
        font-size: 10px;
        line-height: 1.5;
    }

    .support-grid {
        display: grid;
        grid-template-columns: minmax(290px, .82fr) minmax(0, 1.18fr);
        align-items: start;
        gap: 15px;
    }

    .support-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--support-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(37,65,103,.05);
    }

    .support-card-head {
        padding: 15px 17px 13px;
        border-bottom: 1px solid #edf2f8;
    }

    .support-page .support-card h2 {
        margin: 0;
        color: #172b49;
        font-size: 13px;
        line-height: 1.35;
        font-weight: 500;
        letter-spacing: -.01em;
    }

    .support-muted {
        margin: 5px 0 0;
        color: #8192aa;
        font-size: 9px;
        line-height: 1.5;
        font-weight: 400;
    }

    .support-card-body { padding: 15px 17px 17px; }

    .support-field { margin-bottom: 14px; }

    .support-field label {
        display: block;
        margin-bottom: 6px;
        color: #344761;
        font-size: 10px;
        line-height: 1.4;
        font-weight: 500;
    }

    .support-page .support-field input,
    .support-page .support-field select,
    .support-page .support-field textarea {
        display: block;
        width: 100%;
        min-height: 39px;
        margin: 0;
        padding: 9px 11px;
        border: 1px solid #d7e1ef;
        border-radius: 8px;
        outline: none;
        color: #263750;
        background: #f8faff;
        font: inherit;
        font-size: 10px;
        font-weight: 400;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .support-page .support-field textarea {
        min-height: 122px;
        resize: vertical;
        line-height: 1.55;
    }

    .support-page .support-field input::placeholder,
    .support-page .support-field textarea::placeholder { color: #a0adbf; }

    .support-page .support-field input:focus,
    .support-page .support-field select:focus,
    .support-page .support-field textarea:focus {
        border-color: #8db6f5;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,.10);
    }

    .support-error {
        margin: 5px 0 0;
        color: #c2414b;
        font-size: 9px;
        line-height: 1.4;
    }

    .support-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 39px;
        width: 100%;
        padding: 0 16px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        background: #2563eb;
        box-shadow: 0 3px 8px rgba(37,99,235,.18);
        font-family: inherit;
        font-size: 10px;
        font-weight: 500;
        cursor: pointer;
        transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .support-primary:hover {
        transform: translateY(-1px);
        background: #1d4ed8;
        box-shadow: 0 5px 12px rgba(37,99,235,.22);
    }

    .support-primary:focus-visible {
        outline: 3px solid rgba(37,99,235,.22);
        outline-offset: 2px;
    }

    .support-empty {
        margin: 15px 17px 17px;
        padding: 18px 14px;
        border: 1px dashed #d8e3f0;
        border-radius: 10px;
        color: #8192aa;
        background: #f8faff;
        font-size: 10px;
        line-height: 1.55;
        text-align: center;
    }

    .support-table-wrap {
        width: 100%;
        overflow-x: auto;
        margin-top: 0 !important;
    }

    .support-table {
        width: 100%;
        min-width: 570px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .support-table thead th {
        padding: 11px 13px;
        border-bottom: 1px solid #dce7f5;
        color: #41658f;
        background: linear-gradient(90deg,#e5efff 0%,#edf4ff 58%,#f5f8ff 100%);
        font-size: 8px;
        line-height: 1.4;
        font-weight: 500;
        letter-spacing: .055em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .support-table tbody td {
        padding: 12px 13px;
        border-bottom: 1px solid #edf2f8;
        color: #526176;
        background: #fff;
        font-size: 9px;
        line-height: 1.5;
        font-weight: 400;
        vertical-align: middle;
    }

    .support-table tbody tr:last-child td { border-bottom: 0; }
    .support-table tbody tr:hover td { background: #f9fbff; }

    .support-table td strong {
        color: #1b2b45;
        font-size: 10px;
        font-weight: 500;
    }

    .support-table .support-muted {
        margin-top: 3px;
        overflow-wrap: anywhere;
    }

    .support-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 22px;
        padding: 3px 8px;
        border: 1px solid #e4eaf2;
        border-radius: 999px;
        color: #64748b;
        background: #f3f6fa;
        font-size: 8px;
        line-height: 1.2;
        font-weight: 500;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .support-status.pending,
    .support-status.open {
        border-color: #f4e4bf;
        color: #a76a08;
        background: #fff8e8;
    }

    .support-status.acknowledged,
    .support-status.in_progress {
        border-color: #d5e4fa;
        color: #315f9a;
        background: #f0f6ff;
    }

    .support-status.resolved,
    .support-status.closed {
        border-color: #d5eadf;
        color: #18794e;
        background: #edf8f1;
    }

    .support-pagination {
        padding: 12px 14px 14px;
        border-top: 1px solid #edf2f8;
        color: #64748b;
        font-size: 9px;
    }

    .support-pagination nav { display: flex; justify-content: center; }
    .support-pagination svg { width: 14px; height: 14px; }
    .support-pagination a,
    .support-pagination span { font-size: 9px; }

    @media (max-width: 1050px) {
        .support-grid { grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); }
    }

    @media (max-width: 800px) {
        .support-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 600px) {
        .support-page { padding: 16px 12px 24px; }
        .support-hero {
            align-items: flex-start;
            flex-direction: column;
            min-height: 0;
            gap: 13px;
            padding: 21px 19px;
        }
        .support-hero-tag { align-self: flex-start; }
        .support-card-head { padding: 13px 14px 11px; }
        .support-card-body { padding: 13px 14px 15px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .support-page *,
        .support-page *::before,
        .support-page *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }

    /* Typography scale aligned with the Team Performance dashboard */
    .support-page .support-hero h1 {
        font-size: clamp(25px, 2.2vw, 30px);
    }

    .support-page .support-hero p:last-child {
        font-size: 12px;
        line-height: 1.5;
    }

    .support-page .support-card h2 {
        font-size: 13px;
    }

    .support-page .support-muted {
        font-size: 10px;
        line-height: 1.45;
    }

    .support-page .support-field label {
        font-size: 10px;
    }

    .support-page .support-field input,
    .support-page .support-field select,
    .support-page .support-field textarea {
        font-size: 11px;
    }

    .support-page .support-table thead th {
        font-size: 8px;
    }

    .support-page .support-table tbody td {
        font-size: 10px;
    }

    .support-page .support-table td strong {
        font-size: 11px;
    }

    .support-page .support-status {
        font-size: 8px;
    }

    .support-page .support-pagination,
    .support-page .support-pagination a,
    .support-page .support-pagination span {
        font-size: 9px;
    }

</style>

<div class="support-page">
    <div class="support-hero">
        <div>
            <p class="eyebrow">Support Centre</p>
            <h1>Request Assistance</h1>
            <p>Send your query to one administrator. They can acknowledge your request, contact you and mark it resolved.</p>
        </div>
        <span class="support-hero-tag">Assistance Desk</span>
    </div>

    @if (session('success'))
        <div class="support-alert" role="status">{{ session('success') }}</div>
    @endif

    <div class="support-grid">
        <section class="support-card" aria-labelledby="supportRaiseTitle">
            <div class="support-card-head">
                <h2 id="supportRaiseTitle">Raise a new request</h2>
                <p class="support-muted">Select the person you need help from and explain the issue clearly.</p>
            </div>

            <div class="support-card-body">
                @if ($administrators->isEmpty())
                    <div class="support-empty" style="margin:0;">No active administrators are available right now. Please contact your team through your existing channel.</div>
                @else
                    <form method="POST" action="{{ route('support.assistance.store') }}">
                        @csrf
                        <div class="support-field">
                            <label for="recipient_user_id">Send request to</label>
                            <select id="recipient_user_id" name="recipient_user_id" required>
                                <option value="">Choose an administrator</option>
                                @foreach ($administrators as $administrator)
                                    @php
                                        $adminRole = $administrator->role instanceof \BackedEnum ? $administrator->role->value : (string) $administrator->role;
                                        $adminDesignation = [
                                            'super_admin' => 'Super Admin',
                                            'admin' => 'Admin / TL',
                                            'qa' => 'QA',
                                            'mis' => 'MIS',
                                        ][$adminRole] ?? 'Administrator';
                                    @endphp
                                    <option value="{{ $administrator->id }}" @selected(old('recipient_user_id') == $administrator->id)>
                                        {{ $administrator->name }} — {{ $adminDesignation }}
                                    </option>
                                @endforeach
                            </select>
                            @error('recipient_user_id') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="support-field">
                            <label for="subject">Subject</label>
                            <input id="subject" name="subject" type="text" maxlength="160" value="{{ old('subject') }}" placeholder="e.g. Application update issue" required>
                            @error('subject') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="support-field">
                            <label for="issue">Explain your query / reason</label>
                            <textarea id="issue" name="issue" maxlength="5000" minlength="5" placeholder="Describe what you need help with..." required>{{ old('issue') }}</textarea>
                            @error('issue') <p class="support-error">{{ $message }}</p> @enderror
                        </div>

                        <button class="support-primary" type="submit">Send assistance request</button>
                    </form>
                @endif
            </div>
        </section>

        <section class="support-card" aria-labelledby="supportRequestsTitle">
            <div class="support-card-head">
                <h2 id="supportRequestsTitle">My assistance requests</h2>
                <p class="support-muted">Track the status of requests you have sent.</p>
            </div>

            @if ($requests->isEmpty())
                <div class="support-empty">You have not raised any assistance requests yet.</div>
            @else
                <div class="support-card-body" style="padding-bottom:0;">
                    <div class="support-table-wrap">
                        <table class="support-table">
                            <thead>
                                <tr><th>Request</th><th>Sent to</th><th>Status</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->subject }}</strong>
                                            <div class="support-muted" style="max-width:280px;">{{ \Illuminate\Support\Str::limit($item->issue, 95) }}</div>
                                        </td>
                                        <td>
                                            {{ $item->recipient_name }}
                                            <div class="support-muted">{{ str_replace('_', ' ', strtoupper($item->recipient_role)) }}</div>
                                        </td>
                                        <td><span class="support-status {{ $item->status }}">{{ $item->status }}</span></td>
                                        <td>{{ $item->created_at?->format('d M Y, h:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="support-pagination">{{ $requests->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection
