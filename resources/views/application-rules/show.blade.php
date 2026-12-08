@extends('layouts.app')

@section('title', 'Application Assignment Rules')

@push('head')
<style>
    .application-rules-page { width:100%; max-width:1180px; margin:0 auto; padding:10px 4px 34px; color:#1f2937; font-family:Inter,"Segoe UI",Arial,sans-serif; }
    .application-rules-toolbar { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:16px; }
    .application-rules-toolbar-title { color:#17385f; font-size:18px; font-weight:500; }
    .application-rules-toolbar-actions { display:flex; align-items:center; flex-wrap:wrap; gap:8px; }
    .ar-btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; min-height:36px; padding:0 12px; border:1px solid #d9e2ed; border-radius:8px; background:#fff; color:#334155; font-size:11px; font-weight:500; text-decoration:none; cursor:pointer; }
    .ar-btn:hover { background:#f7faff; border-color:#b9cbe0; color:#1d4ed8; text-decoration:none; }
    .ar-btn-primary { background:#21436d; border-color:#21436d; color:#fff; }
    .ar-btn-primary:hover { background:#173557; border-color:#173557; color:#fff; }
    .ar-btn svg { width:14px; height:14px; fill:none; stroke:currentColor; stroke-width:1.7; stroke-linecap:round; stroke-linejoin:round; }
    .ar-alert { margin-bottom:14px; padding:10px 13px; border:1px solid #bbf7d0; border-radius:9px; background:#f0fdf4; color:#166534; font-size:11px; }
    .ar-version-note { margin:0 0 12px; color:#718096; font-size:10px; }
    .ar-document { width:min(100%, 210mm); min-height:297mm; margin:0 auto; padding:17mm 17mm 14mm; display:flex; flex-direction:column; background:#fff; border:1px solid #e1e7ef; box-shadow:0 9px 30px rgba(15,35,65,.08); }
    .ar-document-brand { margin:0; padding:0 0 7px; border-bottom:2px solid #23436d; color:#23436d; font-size:15px; font-weight:700; letter-spacing:.015em; }
    .ar-document-title { margin:25px 0 1px; color:#23436d; font-size:27px; line-height:1.18; font-weight:700; letter-spacing:-.025em; }
    .ar-document-subtitle { margin:2px 0 12px; color:#64748b; font-size:14px; font-style:italic; }
    .ar-document-intro { margin:0 0 12px; color:#252525; font-size:15px; line-height:1.45; }
    .ar-definitions { width:100%; border-collapse:collapse; margin:0 0 16px; }
    .ar-definitions td { padding:7px 10px; border:1px solid #cbd5e1; background:#eef2f7; color:#303030; font-size:14px; line-height:1.35; vertical-align:top; }
    .ar-definitions td:first-child { width:16%; font-weight:700; white-space:nowrap; }
    .ar-rule { margin:0 0 15px; break-inside:avoid; page-break-inside:avoid; }
    .ar-rule h2 { margin:0 0 6px; padding:6px 10px; background:#23436d; color:#fff; font-size:16px; line-height:1.3; font-weight:700; }
    .ar-rule ul { margin:0; padding-left:19px; }
    .ar-rule li { margin:0 0 5px; padding-left:1px; color:#292929; font-size:14px; line-height:1.43; }
    .ar-document-footer { display:flex; justify-content:space-between; gap:12px; margin-top:auto; padding-top:9px; border-top:1px solid #d5dce6; color:#667085; font-size:11px; }
    .ar-document-footer span:last-child { white-space:nowrap; }
    @media (max-width:760px) {
        .ar-document { min-height:0; padding:24px 18px; }
        .ar-document-title { margin-top:20px; font-size:22px; }
        .ar-definitions td { font-size:12px; }
        .ar-definitions td:first-child { width:28%; }
        .ar-rule h2 { font-size:14px; }
        .ar-rule li { font-size:12px; }
    }
    @media print {
        @page { size:A4; margin:0; }
        html, body, .app, .main, .page-shell { margin:0 !important; padding:0 !important; background:#fff !important; }
        .app > .sidebar, .application-rules-toolbar, .ar-version-note, .ar-alert { display:none !important; }
        .application-rules-page { max-width:none !important; margin:0 !important; padding:0 !important; }
        .ar-document { width:210mm !important; min-height:297mm !important; margin:0 !important; padding:17mm 17mm 14mm !important; border:0 !important; box-shadow:none !important; }
        .ar-rule { break-inside:avoid; page-break-inside:avoid; }
        * { -webkit-print-color-adjust:exact !important; print-color-adjust:exact !important; }
    }
</style>
@endpush

@section('content')
<div class="application-rules-page">
    @if(session('success'))
        <div class="ar-alert" role="status">{{ session('success') }}</div>
    @endif

    <div class="application-rules-toolbar">
        <div class="application-rules-toolbar-title">Application Assignment Rules</div>
        <div class="application-rules-toolbar-actions">
            <a class="ar-btn" href="{{ route('application-rules.history') }}">Version History</a>
            <a class="ar-btn" href="{{ asset('documents/application-assignment-rules-original.pdf') }}" target="_blank" rel="noopener">Original PDF</a>
            <button class="ar-btn" type="button" onclick="window.print()">Print / Save PDF</button>
            @if($canManage && $isCurrent)
                <a class="ar-btn ar-btn-primary" href="{{ route('application-rules.edit') }}">Edit Rules</a>
            @elseif($canManage)
                <form method="POST" action="{{ route('application-rules.history.restore', $version->version_number) }}" onsubmit="return confirm('Restore this version as a new published version?')">
                    @csrf
                    <button class="ar-btn ar-btn-primary" type="submit">Restore This Version</button>
                </form>
            @endif
        </div>
    </div>
    <p class="ar-version-note">
        Version {{ $version->version_number }} · Published {{ \Carbon\Carbon::parse($version->published_at)->format('d M Y, h:i A') }}
        @if(!empty($version->publisher_name)) · By {{ $version->publisher_name }} @endif
        @if(!$isCurrent) · Historical reference @endif
    </p>

    <article class="ar-document">
        <h1 class="ar-document-brand">BENNETT UNIVERSITY</h1>
        <h2 class="ar-document-title">{{ $document['title'] }}</h2>
        @if(!empty($document['subtitle']))
            <p class="ar-document-subtitle">{{ $document['subtitle'] }}</p>
        @endif
        <p class="ar-document-intro">{{ $document['intro'] }}</p>

        @if(!empty($document['definitions']))
            <table class="ar-definitions" aria-label="Definitions">
                <tbody>
                @foreach($document['definitions'] as $definition)
                    <tr>
                        <td>{{ $definition['term'] ?? '' }}</td>
                        <td>{{ $definition['definition'] ?? '' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif

        @foreach($document['rules'] as $rule)
            <section class="ar-rule">
                <h2>{{ $rule['heading'] ?? '' }}</h2>
                <ul>
                    @foreach(($rule['bullets'] ?? []) as $bullet)
                        <li>{{ $bullet }}</li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <footer class="ar-document-footer">
            <span>Lead/Application Assignment Guidelines</span>
            <span>Page 1 · Version {{ $version->version_number }}</span>
        </footer>
    </article>
</div>
@endsection
