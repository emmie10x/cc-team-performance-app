@extends('layouts.app')
@section('title', 'Application Rules Version History')
@push('head')
<style>
.ar-history-page{width:100%;max-width:1100px;margin:0 auto;padding:10px 4px 34px;color:#1f2937}.ar-history-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}.ar-history-title{margin:0;color:#17385f;font-size:22px;font-weight:500}.ar-history-card{overflow:hidden;border:1px solid #e2e8f0;border-radius:13px;background:#fff;box-shadow:0 5px 18px rgba(15,35,65,.05)}.ar-history-table{width:100%;border-collapse:collapse}.ar-history-table th{padding:12px 14px;background:#f3f6fa;color:#64748b;font-size:9px;letter-spacing:.07em;text-align:left;text-transform:uppercase}.ar-history-table td{padding:13px 14px;border-top:1px solid #edf1f5;color:#475569;font-size:11px;vertical-align:middle}.ar-history-table tr.current td{background:#f7fbff}.ar-history-table a{color:#1d4ed8;text-decoration:none}.ar-history-table a:hover{text-decoration:underline}.ar-history-badge{display:inline-flex;padding:4px 7px;border-radius:999px;background:#ecfdf3;color:#15803d;font-size:9px}.ar-history-actions{display:flex;align-items:center;flex-wrap:wrap;gap:7px}.ar-history-actions form{margin:0}.ar-history-btn{display:inline-flex;align-items:center;justify-content:center;min-height:31px;padding:0 9px;border:1px solid #dbe3ec;border-radius:7px;background:#fff;color:#334155;font-size:10px;text-decoration:none;cursor:pointer}.ar-history-btn:hover{background:#f7faff;color:#1d4ed8}.ar-history-empty{padding:35px;color:#718096;text-align:center;font-size:12px}@media(max-width:700px){.ar-history-card{overflow-x:auto}.ar-history-table{min-width:760px}}
</style>
@endpush
@section('content')
<div class="ar-history-page">
    <div class="ar-history-head">
        <h1 class="ar-history-title">Application Rules – Version History</h1>
        <div class="ar-history-actions">
            <a class="ar-history-btn" href="{{ route('application-rules.index') }}">Back to Current Rules</a>
            @if($canManage)<a class="ar-history-btn" href="{{ route('application-rules.edit') }}">Edit Current Rules</a>@endif
        </div>
    </div>
    <div class="ar-history-card">
        @if($versions->isEmpty())
            <div class="ar-history-empty">No published versions are available.</div>
        @else
            <table class="ar-history-table">
                <thead><tr><th>Version</th><th>Published</th><th>Published By</th><th>Change Summary</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach($versions as $item)
                    <tr class="{{ $item->is_current ? 'current' : '' }}">
                        <td>Version {{ $item->version_number }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y, h:i A') }}</td>
                        <td>{{ $item->publisher_name ?: 'Initial reference' }}</td>
                        <td>{{ $item->change_summary ?: '—' }}</td>
                        <td>@if($item->is_current)<span class="ar-history-badge">Current</span>@else — @endif</td>
                        <td><div class="ar-history-actions">
                            <a class="ar-history-btn" href="{{ route('application-rules.history.show', $item->version_number) }}">View</a>
                            @if($canManage && !$item->is_current)
                                <form method="POST" action="{{ route('application-rules.history.restore', $item->version_number) }}" onsubmit="return confirm('Restore version {{ $item->version_number }} as a new published version?')">@csrf<button class="ar-history-btn" type="submit">Restore</button></form>
                            @endif
                        </div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
