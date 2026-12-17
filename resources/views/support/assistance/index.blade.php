@extends('layouts.app')

@section('title', 'Assistance Inbox')

@section('content')
@include('support.partials.styles')

<style>
/* Assistance Inbox — compact blue-and-white dashboard styling */
.support-page {
    --support-navy: #172f53;
    --support-blue: #315efb;
    --support-blue-dark: #1d45c7;
    --support-ink: #172b49;
    --support-muted: #8191a8;
    --support-line: #dfe8f4;
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 10px 10px 30px;
    border-radius: 18px;
    background: #f5f8ff;
    color: var(--support-ink);
    font-family: inherit;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.45;
}
.support-page,
.support-page * { box-sizing: border-box; }
.support-page :is(p, span, div, td, th, label, a, button, select, input, h1, h2, h3, strong) {
    font-family: inherit;
}
.support-page strong,
.support-page b { font-weight: 500 !important; }

/* Main navy-to-blue page header */
.support-page .support-hero {
    position: relative !important;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 116px;
    margin: 0 0 18px;
    padding: 21px 26px;
    border: 1px solid #294d80;
    border-radius: 15px;
    background: linear-gradient(110deg, #172f52 0%, #21477f 57%, #315efb 100%);
    color: #fff;
    box-shadow: 0 9px 24px rgba(23,45,80,.13);
}
.support-page .support-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 250px;
    height: 250px;
    top: -142px;
    right: 10%;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50%;
    background: rgba(255,255,255,.025);
    box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 46px rgba(255,255,255,.022);
    pointer-events: none;
}
.support-page .support-hero > div { position: relative; z-index: 1; min-width: 0; }
.support-page .support-hero .eyebrow {
    margin: 0 0 5px;
    color: #bcd6ff;
    font-size: 10px;
    font-weight: 500 !important;
    letter-spacing: .11em;
    line-height: 1.4;
    text-transform: uppercase;
}
.support-page .support-hero h1 {
    margin: 0;
    color: #fff;
    font-size: clamp(23px, 2.1vw, 29px);
    font-weight: 500 !important;
    letter-spacing: -.025em;
    line-height: 1.2;
}
.support-page .support-hero p:not(.eyebrow) {
    margin: 7px 0 0;
    color: #e2ebf8;
    font-size: 12px;
    font-weight: 400 !important;
    line-height: 1.5;
}

/* White request panel */
.support-page .support-card {
    overflow: hidden;
    padding: 17px 18px 16px;
    border: 1px solid #dce7f7;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 5px 15px rgba(27,48,87,.04);
}
.support-page .support-card > div:first-child {
    padding: 0 0 12px;
    border-bottom: 1px solid #eaf0f8;
}
.support-page .support-card h2 {
    margin: 0;
    color: #172b49;
    font-size: 14px;
    font-weight: 500 !important;
    letter-spacing: -.01em;
}
.support-page .support-muted {
    color: #8191a8 !important;
    font-size: 9px;
    font-weight: 400 !important;
    line-height: 1.5;
}
.support-page .support-card h2 + p,
.support-page .support-card .support-muted {
    margin-top: 4px;
}

/* Filter controls */
.support-page form select,
.support-page select {
    min-height: 36px;
    padding: 7px 10px !important;
    border: 1px solid #dce5f2 !important;
    border-radius: 8px !important;
    outline: none;
    background: #fff !important;
    color: #263b59 !important;
    font-family: inherit;
    font-size: 10px !important;
    font-weight: 400 !important;
}
.support-page select:focus {
    border-color: #86a1ff !important;
    box-shadow: 0 0 0 3px rgba(49,94,251,.11);
}

/* Primary action links and buttons */
.support-page .support-open {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 31px;
    padding: 6px 10px;
    border: 1px solid #2563eb;
    border-radius: 8px;
    background: linear-gradient(110deg, #3b82f6, #1d4ed8);
    color: #fff !important;
    font-family: inherit;
    font-size: 9px;
    font-weight: 500 !important;
    line-height: 1.3;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 3px 8px rgba(37,99,235,.12);
    transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
}
.support-page .support-open:hover {
    transform: translateY(-1px);
    background: linear-gradient(110deg, #2563eb, #173fae);
    color: #fff !important;
    box-shadow: 0 5px 12px rgba(37,99,235,.17);
}
.support-page button:focus-visible,
.support-page a:focus-visible,
.support-page select:focus-visible {
    outline: 2px solid #7aa5f5;
    outline-offset: 2px;
}

/* Request table */
.support-page .support-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e1e9f4;
    border-radius: 10px;
}
.support-page .support-table {
    width: 100%;
    min-width: 850px;
    border-collapse: separate;
    border-spacing: 0;
    color: #405572;
    font-size: 10px;
}
.support-page .support-table thead th {
    padding: 10px 12px;
    border-bottom: 1px solid #dce7f7;
    background: linear-gradient(110deg, #eaf2ff, #f4f7ff);
    color: #647895;
    font-size: 8px;
    font-weight: 500 !important;
    letter-spacing: .055em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}
.support-page .support-table tbody td {
    padding: 11px 12px;
    border-bottom: 1px solid #edf1f7;
    color: #405572;
    font-size: 9px;
    font-weight: 400 !important;
    line-height: 1.5;
    vertical-align: middle;
}
.support-page .support-table tbody tr:nth-child(even) { background: #f9fbff; }
.support-page .support-table tbody tr:hover { background: #edf4ff; }
.support-page .support-table tbody tr:last-child td { border-bottom: 0; }
.support-page .support-table td strong {
    color: #1d3556;
    font-size: 10px;
    font-weight: 500 !important;
}
.support-page .support-table td .support-muted {
    display: block;
    margin-top: 3px;
}

/* Status labels retain their semantic colours */
.support-page .support-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 8px;
    font-weight: 500 !important;
    line-height: 1.35;
    text-transform: capitalize;
    white-space: nowrap;
}
.support-page .support-status.pending {
    border-color: #f4dfb6;
    background: #fff7e8;
    color: #9a6817;
}
.support-page .support-status.acknowledged {
    border-color: #d6e5fb;
    background: #eff6ff;
    color: #315f9f;
}
.support-page .support-status.contacted {
    border-color: #ddd8fb;
    background: #f4f2ff;
    color: #6850a8;
}
.support-page .support-status.resolved {
    border-color: #ccebdc;
    background: #effaf4;
    color: #16734d;
}

.support-page .support-alert {
    margin: 0 0 14px;
    padding: 10px 13px;
    border: 1px solid #ccebdc;
    border-radius: 10px;
    background: #effaf4;
    color: #176345;
    font-size: 10px;
    font-weight: 400;
}
.support-page .support-empty {
    padding: 30px 16px;
    color: #8191a8;
    font-size: 11px;
    text-align: center;
}
.support-page .support-pagination {
    margin-top: 14px;
    color: #7186a8;
    font-size: 10px;
}
.support-page .support-pagination nav { display: flex; justify-content: center; }
.support-page .support-pagination a,
.support-page .support-pagination span { font-weight: 400 !important; }

@media (max-width: 700px) {
    .support-page { padding: 7px 5px 24px; }
    .support-page .support-hero {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
        min-height: 0;
        padding: 18px 17px;
    }
    .support-page .support-card { padding: 14px 12px; }
    .support-page .support-card > div:first-child { align-items: flex-start !important; }
    .support-page .support-card > div:first-child form { flex-wrap: wrap; }
    .support-page .support-table { min-width: 780px; }
}
</style>

<div class="support-page">
    <div class="support-hero">
        <div>
            <p class="eyebrow">Support Centre</p>
            <h1>Assistance Inbox</h1>
            <p>Review requests assigned to you and update their progress. Super Admin can oversee all requests.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="support-alert">{{ session('success') }}</div>
    @endif

    <section class="support-card">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:14px;">
            <div><h2>Requests</h2><p class="support-muted">Pending → Acknowledged → Contacted → Resolved</p></div>
            <form method="GET" action="{{ route('support.assistance.index') }}" style="display:flex;gap:8px;align-items:center;">
                <select name="status" aria-label="Filter by status" style="padding:9px 11px;border:1px solid #d7e0ee;border-radius:9px;color:#334155;background:#fff;font-size:12px;">
                    <option value="">All statuses</option>
                    @foreach (['pending','acknowledged','contacted','resolved'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button class="support-open" type="submit">Filter</button>
            </form>
        </div>

        @if ($requests->isEmpty())
            <div class="support-empty">No assistance requests match this view.</div>
        @else
            <div class="support-table-wrap">
                <table class="support-table">
                    <thead><tr><th>From</th><th>Subject / Reason</th><th>Sent to</th><th>Status</th><th>Progress</th></tr></thead>
                    <tbody>
                    @foreach ($requests as $item)
                        <tr>
                            <td><strong>{{ $item->requester_name }}</strong><div class="support-muted">{{ $item->created_at?->format('d M Y, h:i A') }}</div></td>
                            <td style="min-width:220px;">
                                <strong>{{ $item->subject }}</strong>
                                <div class="support-muted" style="white-space:pre-line;margin-top:5px;max-width:480px;">
                                    {{ \Illuminate\Support\Str::limit($item->issue, 150) }}
                                </div>
                                @if ((int) ($item->attachments_count ?? 0) > 0)
                                    <div class="support-muted" style="display:flex;align-items:center;gap:5px;margin-top:5px;">
                                        <span aria-hidden="true">📎</span>
                                        {{ $item->attachments_count }} screenshot{{ $item->attachments_count === 1 ? '' : 's' }} attached
                                    </div>
                                @endif
                                <a class="support-open" style="display:inline-flex;margin-top:8px;" href="{{ route('support.assistance.show', $item) }}">
                                    View full request
                                </a>
                            </td>
                            <td>{{ $item->recipient_name }}<div class="support-muted">{{ str_replace('_', ' ', strtoupper($item->recipient_role)) }}</div></td>
                            <td><span class="support-status {{ $item->status }}">{{ $item->status }}</span></td>
                            <td style="min-width:150px;">
                                @php
                                    $nextStatus = [
                                        'pending' => ['acknowledged', 'Acknowledge'],
                                        'acknowledged' => ['contacted', 'Mark contacted'],
                                        'contacted' => ['resolved', 'Resolve'],
                                    ][$item->status] ?? null;
                                @endphp
                                @if ($nextStatus)
                                    <form method="POST" action="{{ route('support.assistance.status', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $nextStatus[0] }}">
                                        <button class="support-open" type="submit">{{ $nextStatus[1] }}</button>
                                    </form>
                                    @if ($item->status === 'acknowledged')
                                        <form method="POST" action="{{ route('support.assistance.status', $item) }}" style="margin-top:6px;">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="resolved">
                                            <button class="support-open" type="submit">Resolve directly</button>
                                        </form>
                                    @endif
                                @else
                                    <span class="support-muted">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="support-pagination">{{ $requests->links() }}</div>
        @endif
    </section>
</div>
@endsection
