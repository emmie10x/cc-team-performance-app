@extends('layouts.app')

@section('title', 'Assistance Request Details')

@section('content')
@include('support.partials.styles')
<div class="support-page">
    <div class="support-hero">
        <div>
            <p class="eyebrow">Support Centre</p>
            <h1>Assistance Request</h1>
            <p>Review the complete issue raised by the counsellor and update its progress.</p>
        </div>
        <a href="{{ route('support.assistance.index') }}" class="support-open" style="align-self:flex-start;">Back to inbox</a>
    </div>

    @if (session('success'))
        <div class="support-alert">{{ session('success') }}</div>
    @endif

    <section class="support-card" style="margin-bottom:18px;">
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:14px;flex-wrap:wrap;">
            <div>
                <p class="support-muted" style="margin:0 0 7px;">SUBJECT</p>
                <h2 style="font-size:21px;margin:0;">{{ $assistanceRequest->subject }}</h2>
            </div>
            <span class="support-status {{ $assistanceRequest->status }}">{{ ucfirst($assistanceRequest->status) }}</span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:14px;margin-top:22px;padding-top:17px;border-top:1px solid #edf1f7;">
            <div><div class="support-muted">FROM</div><strong style="display:block;margin-top:4px;color:#172554;">{{ $assistanceRequest->requester_name }}</strong><div class="support-muted">{{ str_replace('_', ' ', ucfirst($assistanceRequest->requester_role)) }}</div></div>
            <div><div class="support-muted">SENT TO</div><strong style="display:block;margin-top:4px;color:#172554;">{{ $assistanceRequest->recipient_name }}</strong><div class="support-muted">{{ str_replace('_', ' ', ucfirst($assistanceRequest->recipient_role)) }}</div></div>
            <div><div class="support-muted">SUBMITTED</div><strong style="display:block;margin-top:4px;color:#172554;">{{ $assistanceRequest->created_at?->format('d M Y, h:i A') }}</strong></div>
        </div>
    </section>

    @if ($assistanceRequest->attachments->isNotEmpty())
        <section class="support-card" style="margin-bottom:18px;">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                <div>
                    <h2 style="margin-bottom:4px;">Attached screenshots</h2>
                    <p class="support-muted" style="margin:0;">Private attachments are available for 72 hours from request submission.</p>
                </div>
                <span class="support-muted">{{ $assistanceRequest->attachments->count() }} image(s)</span>
            </div>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:12px;">
                @foreach ($assistanceRequest->attachments as $attachment)
                    <div style="min-width:0;padding:9px;border:1px solid #e3eaf4;border-radius:11px;background:#fbfdff;">
                        <a href="{{ route('support.attachments.view', $attachment) }}" target="_blank" rel="noopener" style="display:block;">
                            <img src="{{ route('support.attachments.view', $attachment) }}" alt="{{ $attachment->original_name }}" loading="lazy" style="display:block;width:100%;height:145px;object-fit:contain;border-radius:7px;background:#f1f5f9;">
                        </a>
                        <div style="margin-top:8px;color:#334155;font-size:10px;font-weight:500;overflow-wrap:anywhere;">{{ $attachment->original_name }}</div>
                        <div class="support-muted" style="margin-top:3px;">Expires {{ $attachment->expires_at?->format('d M Y, h:i A') }}</div>
                        <a class="support-open" style="display:inline-flex;margin-top:8px;" href="{{ route('support.attachments.download', $attachment) }}">Download screenshot</a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="support-card">
        <h2 style="margin-bottom:12px;">Full request message</h2>
        <div style="padding:17px;border:1px solid #e4eaf5;border-radius:12px;background:#fbfdff;color:#334155;font-size:14px;line-height:1.8;white-space:pre-wrap;overflow-wrap:anywhere;">{{ $assistanceRequest->issue }}</div>

        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:20px;padding-top:17px;border-top:1px solid #edf1f7;">
            <div>
                <h2 style="margin-bottom:4px;">Request progress</h2>
                <p class="support-muted" style="margin:0;">Pending → Acknowledged → Contacted → Resolved</p>
            </div>
            @php
                $nextStatus = [
                    'pending' => ['acknowledged', 'Acknowledge'],
                    'acknowledged' => ['contacted', 'Mark contacted'],
                    'contacted' => ['resolved', 'Resolve request'],
                ][$assistanceRequest->status] ?? null;
            @endphp
            @if ($nextStatus)
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                    <form method="POST" action="{{ route('support.assistance.status', $assistanceRequest) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $nextStatus[0] }}">
                        <button class="support-open" type="submit">{{ $nextStatus[1] }}</button>
                    </form>
                    @if ($assistanceRequest->status === 'acknowledged')
                        <form method="POST" action="{{ route('support.assistance.status', $assistanceRequest) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="resolved">
                            <button class="support-open" type="submit">Resolve directly</button>
                        </form>
                    @endif
                </div>
            @else
                <span class="support-muted">This request has been resolved.</span>
            @endif
        </div>

        @if ($assistanceRequest->acknowledged_at || $assistanceRequest->contacted_at || $assistanceRequest->resolved_at)
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-top:18px;">
                @if ($assistanceRequest->acknowledged_at)
                    <div class="support-muted">Acknowledged<br><strong style="color:#334155;">{{ $assistanceRequest->acknowledged_at->format('d M Y, h:i A') }}</strong></div>
                @endif
                @if ($assistanceRequest->contacted_at)
                    <div class="support-muted">Contacted<br><strong style="color:#334155;">{{ $assistanceRequest->contacted_at->format('d M Y, h:i A') }}</strong></div>
                @endif
                @if ($assistanceRequest->resolved_at)
                    <div class="support-muted">Resolved<br><strong style="color:#334155;">{{ $assistanceRequest->resolved_at->format('d M Y, h:i A') }}</strong></div>
                @endif
            </div>
        @endif
    </section>
</div>
@endsection
