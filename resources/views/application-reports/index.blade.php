@extends('layouts.app')

@section('title', 'Application Reports')

@push('head')
<style>
    .application-reports-page{max-width:1500px;margin:0 auto;color:#172033}
    .ar-header{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;margin-bottom:20px;flex-wrap:wrap}
    .ar-eyebrow{font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:#7890ad;font-weight:800;margin-bottom:7px}
    .ar-title{font-size:27px;line-height:1.2;font-weight:750;color:#142b4d;margin:0}
    .ar-subtitle{font-size:13px;color:#71839b;margin:7px 0 0}
    .ar-panel{background:#fff;border:1px solid #e3eaf3;border-radius:16px;box-shadow:0 4px 14px rgba(20,44,78,.045);padding:19px;margin-bottom:17px}
    .ar-filter-top{display:grid;grid-template-columns:minmax(230px, .9fr) minmax(0,2fr);gap:14px;align-items:end;margin-bottom:15px}
    .ar-month-box{padding:13px 14px;background:#f8faff;border:1px solid #e5edf7;border-radius:12px;min-width:0}
    .ar-filter-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}
    .ar-field{min-width:0}.ar-field label{display:block;font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#71839b;margin:0 0 7px}
    .ar-field input,.ar-field select{width:100%;height:42px;border:1px solid #dce5f0;border-radius:10px;background:#f8faff;padding:0 11px;color:#142b4d;font-size:12px;outline:none;min-width:0}
    .ar-field input:focus,.ar-field select:focus{border-color:#8bb7ff;box-shadow:0 0 0 3px rgba(37,99,235,.09)}
    .ar-hint{font-size:10px;color:#8495aa;margin:6px 0 0;line-height:1.45}
    .ar-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:14px}
    .ar-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:39px;padding:0 14px;border-radius:10px;text-decoration:none;font-size:11px;font-weight:750;border:1px solid transparent;cursor:pointer;transition:background .15s ease,border-color .15s ease,transform .15s ease}
    .ar-btn:hover{transform:translateY(-1px)}.ar-btn-primary{background:#2563eb;color:#fff}.ar-btn-primary:hover{background:#1d4ed8}.ar-btn-light{background:#fff;color:#334155;border-color:#dbe4ef}.ar-btn-excel{background:#effaf3;color:#15803d;border-color:#c8ead4}.ar-btn-pdf{background:#fff2f2;color:#dc2626;border-color:#ffd6d6}
    .ar-kpis{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px;margin-bottom:17px}
    .ar-kpi{background:#fff;border:1px solid #e3eaf3;border-radius:15px;padding:16px 17px;position:relative;overflow:hidden;box-shadow:0 4px 14px rgba(20,44,78,.035)}
    .ar-kpi:before{content:"";position:absolute;left:0;right:0;top:0;height:3px;background:#9cb7de}.ar-kpi:nth-child(2):before{background:#2563eb}.ar-kpi:nth-child(3):before{background:#0ca678}.ar-kpi:nth-child(4):before{background:#e79a33}
    .ar-kpi-label{font-size:9px;text-transform:uppercase;letter-spacing:.08em;color:#71839b;font-weight:800}.ar-kpi-value{font-size:26px;font-weight:760;color:#142b4d;margin-top:8px;line-height:1.1;font-variant-numeric:tabular-nums}.ar-kpi-note{font-size:10px;color:#8393a8;margin-top:6px}
    .ar-tabs-shell{background:#fff;border:1px solid #e3eaf3;border-radius:16px;box-shadow:0 4px 14px rgba(20,44,78,.035);overflow:hidden}
    .ar-tabs{display:flex;align-items:center;gap:5px;padding:11px 13px;border-bottom:1px solid #e9eef5;background:#fbfcfe;overflow-x:auto}
    .ar-tab{appearance:none;border:1px solid transparent;background:transparent;color:#667a93;padding:10px 13px;border-radius:9px;font:inherit;font-size:11px;font-weight:750;white-space:nowrap;cursor:pointer;display:inline-flex;align-items:center;gap:8px}
    .ar-tab:hover{background:#f0f5fb;color:#24466f}.ar-tab[aria-selected="true"]{background:#eaf1ff;border-color:#d9e6ff;color:#2563eb}
    .ar-tab-count{min-width:20px;height:19px;padding:0 6px;border-radius:20px;display:inline-flex;align-items:center;justify-content:center;background:#eef2f7;color:#64748b;font-size:9px;font-weight:800}.ar-tab[aria-selected="true"] .ar-tab-count{background:#d6e5ff;color:#1d4ed8}
    .ar-tab-panel{padding:18px}.ar-tab-panel[hidden]{display:none!important}
    .ar-panel-heading{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
    .ar-section-title{font-size:14px;font-weight:780;color:#18385e;margin:0}.ar-section-note{font-size:10px;color:#8495aa;margin:4px 0 0;line-height:1.45}
    .ar-overview-grid{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(260px,.75fr);gap:14px}
    .ar-inner-card{border:1px solid #e7edf5;border-radius:13px;padding:15px;min-width:0;background:#fff}
    .ar-chart-list{display:flex;flex-direction:column;gap:14px;margin-top:17px}
    .ar-chart-row{display:grid;grid-template-columns:minmax(110px,165px) minmax(60px,1fr) 34px;gap:10px;align-items:center}
    .ar-chart-name{font-size:10px;color:#53677f;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.ar-track{height:9px;background:#eef3f9;border-radius:20px;overflow:hidden}.ar-fill{height:100%;border-radius:20px;background:linear-gradient(90deg,#8ab0ec,#2563eb);min-width:0}.ar-chart-value{text-align:right;font-size:10px;font-weight:800;color:#1c3558;font-variant-numeric:tabular-nums}
    .ar-insight-list{display:flex;flex-direction:column;gap:0;margin-top:8px}.ar-insight{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:11px 0;border-bottom:1px solid #edf1f6}.ar-insight:last-child{border-bottom:0}.ar-insight-label{font-size:10px;color:#8090a4}.ar-insight-value{font-size:12px;font-weight:760;color:#1d3555;text-align:right}
    .ar-highlight{background:#f4f8ff;border:1px solid #e1ebfb;border-radius:11px;padding:12px;margin-top:12px}.ar-highlight-label{font-size:9px;text-transform:uppercase;letter-spacing:.07em;color:#7288a5;font-weight:800}.ar-highlight-value{font-size:15px;font-weight:780;color:#1c477f;margin-top:5px}
    .ar-table-tools{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin:0 0 12px}.ar-search{height:36px;width:min(100%,280px);border:1px solid #dce5f0;border-radius:9px;background:#fbfcfe;padding:0 11px;font-size:11px;color:#1c3558;outline:none}.ar-search:focus{border-color:#8bb7ff;box-shadow:0 0 0 3px rgba(37,99,235,.08)}
    .ar-page-size{height:35px;border:1px solid #dce5f0;border-radius:9px;background:#fff;padding:0 8px;color:#53677f;font-size:10px}.ar-table-wrap{width:100%;overflow:auto;border:1px solid #e8edf4;border-radius:11px}.ar-table{width:100%;border-collapse:collapse;min-width:650px;font-size:11px}
    .ar-table th{font-size:9px;letter-spacing:.065em;text-transform:uppercase;color:#73869e;background:#f7f9fc;text-align:left;padding:11px 12px;border-bottom:1px solid #e8edf4;white-space:nowrap;font-weight:800}
    .ar-table td{padding:10px 12px;border-bottom:1px solid #edf1f6;color:#33465f;white-space:nowrap}.ar-table tbody tr:hover{background:#fbfdff}.ar-table tbody tr:last-child td{border-bottom:0}.ar-table .num{text-align:right;font-variant-numeric:tabular-nums;font-weight:750;color:#1c3558}.ar-table-empty{text-align:center;padding:24px 12px!important;color:#8695a8!important;font-size:11px!important}
    .ar-table-footer{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-top:11px}.ar-page-info{font-size:10px;color:#8495aa}.ar-pager{display:flex;align-items:center;gap:6px}.ar-page-btn{height:31px;min-width:32px;padding:0 9px;border:1px solid #dce5f0;background:#fff;border-radius:8px;color:#52677f;font-size:10px;font-weight:700;cursor:pointer}.ar-page-btn:disabled{opacity:.4;cursor:not-allowed}.ar-page-btn:not(:disabled):hover{background:#f0f5fb;border-color:#bfd2ed}
    .ar-pill{display:inline-flex;padding:4px 7px;border-radius:20px;background:#eff6ff;color:#285caa;font-size:9px;font-weight:750}.ar-number-positive{color:#147b51!important;font-weight:800!important}
    .ar-empty-state{border:1px dashed #dbe5f0;border-radius:11px;padding:28px 15px;text-align:center;color:#8898ac;font-size:11px}
    @media(max-width:1050px){.ar-filter-top{grid-template-columns:1fr}.ar-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.ar-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}.ar-overview-grid{grid-template-columns:1fr}}
    @media(max-width:600px){.ar-header{margin-bottom:15px}.ar-title{font-size:23px}.ar-panel{padding:13px}.ar-filter-grid{grid-template-columns:1fr}.ar-kpis{gap:9px}.ar-kpi{padding:13px}.ar-kpi-value{font-size:22px}.ar-tabs{padding:8px}.ar-tab{padding:9px 10px}.ar-tab-panel{padding:13px}.ar-chart-row{grid-template-columns:95px minmax(40px,1fr) 28px;gap:7px}.ar-actions .ar-btn{flex:1 1 calc(50% - 8px)}.ar-table-tools{align-items:stretch}.ar-search{width:100%;max-width:none}}


    /* Unified main-dashboard presentation: regular typography and a consistent blue/white system. */
    .application-reports-page {
        max-width: 1500px !important;
        margin: 0 auto !important;
        color: #243b59 !important;
        font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        font-synthesis: none !important;
    }

    .application-reports-page,
    .application-reports-page *,
    .application-reports-page *::before,
    .application-reports-page *::after {
        box-sizing: border-box;
        font-family: inherit !important;
        font-weight: 400 !important;
        font-style: normal !important;
        font-synthesis: none !important;
        -webkit-text-stroke: 0 !important;
        text-shadow: none !important;
    }

    /* Main page banner */
    .application-reports-page .ar-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        min-height: 112px;
        margin: 0 0 18px;
        padding: 19px 24px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 14px;
        background: linear-gradient(110deg, #172b4d 0%, #244a82 100%);
        box-shadow: 0 7px 20px rgba(23,43,77,.10);
    }

    .application-reports-page .ar-header::before,
    .application-reports-page .ar-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        pointer-events: none;
    }

    .application-reports-page .ar-header::before {
        width: 260px;
        height: 260px;
        top: -178px;
        right: 95px;
    }

    .application-reports-page .ar-header::after {
        width: 185px;
        height: 185px;
        top: -135px;
        right: 132px;
    }

    .application-reports-page .ar-header > div {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .application-reports-page .ar-eyebrow {
        margin: 0 0 5px;
        color: #c2dcff !important;
        font-size: 9px !important;
        font-weight: 400 !important;
        letter-spacing: .12em;
        line-height: 1.4;
    }

    .application-reports-page .ar-title {
        margin: 0;
        color: #fff !important;
        font-size: clamp(25px, 2.1vw, 29px) !important;
        font-weight: 400 !important;
        letter-spacing: -.025em;
        line-height: 1.2;
    }

    .application-reports-page .ar-subtitle {
        margin: 6px 0 0;
        color: rgba(239,246,255,.88) !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 1.5;
    }

    /* Filter panel */
    .application-reports-page .ar-panel {
        margin-bottom: 16px;
        padding: 15px;
        border: 1px solid #e2eaf4;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(28,65,110,.035);
    }

    .application-reports-page .ar-filter-top {
        gap: 12px;
        margin-bottom: 13px;
    }

    .application-reports-page .ar-month-box {
        padding: 13px;
        border: 1px solid #e2eaf4;
        border-radius: 10px;
        background: linear-gradient(145deg, #fff 0%, #f7faff 100%);
    }

    .application-reports-page .ar-filter-grid {
        gap: 11px;
    }

    .application-reports-page .ar-field label {
        margin-bottom: 6px;
        color: #263b56 !important;
        font-size: 9px !important;
        font-weight: 400 !important;
        letter-spacing: .075em;
    }

    .application-reports-page .ar-field input,
    .application-reports-page .ar-field select {
        height: 40px;
        border: 1px solid #dce5f0;
        border-radius: 8px;
        background: #fbfdff;
        color: #243b59;
        font-size: 12px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-hint {
        color: #8292a8;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-btn {
        min-height: 38px;
        border-radius: 8px;
        font-size: 11px !important;
        font-weight: 400 !important;
    }

    /* KPI cards: slim blue accent along the top, fading into white. */
    .application-reports-page .ar-kpis {
        gap: 12px;
        margin-bottom: 16px;
    }

    .application-reports-page .ar-kpi {
        min-width: 0;
        padding: 14px 16px;
        border: 1px solid #e2eaf4;
        border-radius: 12px;
        background: linear-gradient(145deg, #fff 0%, #f8fbff 100%);
        box-shadow: 0 3px 12px rgba(28,65,110,.035);
    }

    .application-reports-page .ar-kpi::before,
    .application-reports-page .ar-kpi:nth-child(2)::before,
    .application-reports-page .ar-kpi:nth-child(3)::before,
    .application-reports-page .ar-kpi:nth-child(4)::before {
        left: 0;
        right: 0;
        top: 0;
        height: 3px;
        background: linear-gradient(90deg, #2563eb 0%, #8db9f4 55%, rgba(255,255,255,0) 100%);
    }

    .application-reports-page .ar-kpi-label {
        color: #253b57 !important;
        font-size: 9px !important;
        font-weight: 400 !important;
        letter-spacing: .08em;
    }

    .application-reports-page .ar-kpi-value {
        margin-top: 8px;
        color: #172b4d !important;
        font-size: 25px !important;
        font-weight: 400 !important;
        line-height: 1.1;
    }

    .application-reports-page .ar-kpi-note {
        color: #8292a8 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    /* Report tabs and section hierarchy */
    .application-reports-page .ar-tabs-shell {
        border: 1px solid #e2eaf4;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(28,65,110,.035);
    }

    .application-reports-page .ar-tabs {
        gap: 5px;
        padding: 10px 12px;
        border-bottom: 1px solid #e8eef6;
        background: linear-gradient(110deg, #fff 0%, #f7faff 100%);
    }

    .application-reports-page .ar-tab {
        padding: 9px 12px;
        border-radius: 8px;
        color: #31465f;
        font-size: 11px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-tab[aria-selected="true"] {
        border-color: #d9e6ff;
        background: #eaf2ff;
        color: #1d4ed8;
    }

    .application-reports-page .ar-tab-count {
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-tab-panel {
        padding: 16px;
    }

    .application-reports-page .ar-section-title {
        margin: 0;
        color: #111827 !important;
        font-size: 14px !important;
        font-weight: 400 !important;
        line-height: 1.35;
    }

    .application-reports-page .ar-section-note {
        color: #7b8da5 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
        line-height: 1.45;
    }

    .application-reports-page .ar-inner-card {
        border-color: #e2eaf4;
        border-radius: 11px;
        box-shadow: 0 2px 8px rgba(28,65,110,.02);
    }

    .application-reports-page .ar-chart-name,
    .application-reports-page .ar-chart-value,
    .application-reports-page .ar-insight-label,
    .application-reports-page .ar-insight-value,
    .application-reports-page .ar-highlight-label,
    .application-reports-page .ar-highlight-value {
        font-weight: 400 !important;
    }

    .application-reports-page .ar-chart-name,
    .application-reports-page .ar-chart-value {
        font-size: 10px !important;
    }

    .application-reports-page .ar-insight-label {
        color: #596d86 !important;
        font-size: 10px !important;
    }

    .application-reports-page .ar-insight-value {
        color: #172b4d !important;
        font-size: 12px !important;
    }

    .application-reports-page .ar-highlight-label {
        color: #253b57 !important;
        font-size: 9px !important;
    }

    .application-reports-page .ar-highlight-value {
        color: #1c477f !important;
        font-size: 14px !important;
    }

    /* Tables, search and pagination */
    .application-reports-page .ar-search,
    .application-reports-page .ar-page-size {
        font-size: 11px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-table {
        font-size: 10px !important;
    }

    .application-reports-page .ar-table th {
        padding: 11px 12px;
        color: #253b57 !important;
        font-size: 9px !important;
        font-weight: 400 !important;
        letter-spacing: .065em;
    }

    .application-reports-page .ar-table td {
        padding: 10px 12px;
        color: #344b68;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-table .num,
    .application-reports-page .ar-number-positive {
        font-weight: 400 !important;
    }

    .application-reports-page .ar-pill,
    .application-reports-page .ar-page-btn {
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-table-empty,
    .application-reports-page .ar-empty-state,
    .application-reports-page .ar-page-info {
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .application-reports-page .ar-number-positive {
        color: #147b51 !important;
    }

    @media (max-width: 600px) {
        .application-reports-page .ar-header {
            min-height: 0;
            padding: 17px;
            margin-bottom: 15px;
        }

        .application-reports-page .ar-title {
            font-size: 25px !important;
        }

        .application-reports-page .ar-kpi-value {
            font-size: 22px !important;
        }
    }

</style>
@endpush

@section('content')
@php
    $maxTeamApplications = max(1, (int) collect($teamSummary)->max('applications'));
    $topTeam = collect($teamSummary)->sortByDesc('applications')->first();
@endphp
<div class="application-reports-page">
    <div class="ar-header">
        <div>
            <div class="ar-eyebrow">Reports · Super Admin</div>
            <h1 class="ar-title">Application Reports</h1>
            <p class="ar-subtitle">A focused view of application activity across teams and counsellors.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('application-reports.index') }}" class="ar-panel" id="application-report-filters">
        <div class="ar-filter-top">
            <div class="ar-month-box ar-field">
                <label for="ar-month">Quick Monthly Report</label>
                <input id="ar-month" type="month" name="report_month" value="{{ $reportMonth ?? '' }}" max="{{ now()->format('Y-m') }}" aria-describedby="ar-month-hint">
                <p class="ar-hint" id="ar-month-hint">Choose a month to preview its reporting dates. Apply or download when ready.</p>
            </div>
            <div class="ar-filter-grid">
                <div class="ar-field">
                    <label for="ar-from">From Date</label>
                    <input id="ar-from" type="date" name="from_date" value="{{ $fromDate }}" required>
                </div>
                <div class="ar-field">
                    <label for="ar-to">To Date</label>
                    <input id="ar-to" type="date" name="to_date" value="{{ $toDate }}" required>
                </div>
                <div class="ar-field">
                    <label for="ar-team">CC Team</label>
                    <select id="ar-team" name="team_id" onchange="document.getElementById('ar-counsellor').value=''; this.form.requestSubmit();">
                        <option value="">All CC Teams</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ (string)$selectedTeamId === (string)$team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="ar-field">
                    <label for="ar-counsellor">Counsellor</label>
                    <select id="ar-counsellor" name="counsellor_id">
                        <option value="">All Counsellors</option>
                        @foreach($counsellors as $counsellor)
                            <option value="{{ $counsellor->id }}" {{ (string)$selectedCounsellorId === (string)$counsellor->id ? 'selected' : '' }}>{{ $counsellor->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        @if ($errors->any())
            <div style="margin-top:10px;color:#b91c1c;font-size:11px;">{{ $errors->first() }}</div>
        @endif
        <div class="ar-actions">
            <button type="submit" class="ar-btn ar-btn-primary">Apply Filters</button>
            <a class="ar-btn ar-btn-light" href="{{ route('application-reports.index') }}">Reset</a>
            <button type="submit" formaction="{{ route('application-reports.excel') }}" formmethod="GET" class="ar-btn ar-btn-excel">Download Excel</button>
            <button type="submit" formaction="{{ route('application-reports.pdf') }}" formmethod="GET" class="ar-btn ar-btn-pdf">Download PDF</button>
        </div>
    </form>

    <div class="ar-kpis">
        <div class="ar-kpi"><div class="ar-kpi-label">Total Applications</div><div class="ar-kpi-value">{{ number_format($totalApplications) }}</div><div class="ar-kpi-note">Regular application counts only</div></div>
        <div class="ar-kpi"><div class="ar-kpi-label">CC Teams</div><div class="ar-kpi-value">{{ number_format($uniqueTeamCount) }}</div><div class="ar-kpi-note">Teams with entries in this period</div></div>
        <div class="ar-kpi"><div class="ar-kpi-label">Counsellors</div><div class="ar-kpi-value">{{ number_format($uniqueCounsellorCount) }}</div><div class="ar-kpi-note">Counsellors with entries in this period</div></div>
        <div class="ar-kpi"><div class="ar-kpi-label">Daily Records</div><div class="ar-kpi-value">{{ number_format($entryCount) }}</div><div class="ar-kpi-note">{{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}</div></div>
    </div>

    <div class="ar-tabs-shell" id="application-report-tabs">
        <div class="ar-tabs" role="tablist" aria-label="Application report views">
            <button type="button" class="ar-tab" role="tab" id="ar-tab-overview" aria-controls="ar-panel-overview" aria-selected="true" data-ar-tab="overview"><span>Overview</span></button>
            <button type="button" class="ar-tab" role="tab" id="ar-tab-teams" aria-controls="ar-panel-teams" aria-selected="false" data-ar-tab="teams"><span>Team-wise</span><span class="ar-tab-count">{{ $teamSummary->count() }}</span></button>
            <button type="button" class="ar-tab" role="tab" id="ar-tab-counsellors" aria-controls="ar-panel-counsellors" aria-selected="false" data-ar-tab="counsellors"><span>Counsellor-wise</span><span class="ar-tab-count">{{ $counsellorSummary->count() }}</span></button>
            <button type="button" class="ar-tab" role="tab" id="ar-tab-daily" aria-controls="ar-panel-daily" aria-selected="false" data-ar-tab="daily"><span>Daily Records</span><span class="ar-tab-count">{{ $entryCount }}</span></button>
        </div>

        {{-- OVERVIEW --}}
        <section class="ar-tab-panel" role="tabpanel" id="ar-panel-overview" aria-labelledby="ar-tab-overview" data-ar-panel="overview">
            <div class="ar-overview-grid">
                <div class="ar-inner-card">
                    <div class="ar-panel-heading">
                        <div>
                            <h2 class="ar-section-title">Team application distribution</h2>
                            <p class="ar-section-note">Application volume by the counsellor's recorded CC Team.</p>
                        </div>
                        <span class="ar-pill">{{ $teamSummary->count() }} teams</span>
                    </div>
                    @if($teamSummary->isEmpty())
                        <div class="ar-empty-state">No application entries were found for this reporting period.</div>
                    @else
                        <div class="ar-chart-list">
                            @foreach($teamSummary as $teamRow)
                                <div class="ar-chart-row">
                                    <div class="ar-chart-name" title="{{ $teamRow['team_name'] }}">{{ $teamRow['team_name'] }}</div>
                                    <div class="ar-track"><div class="ar-fill" style="width:{{ round(((int)$teamRow['applications'] / $maxTeamApplications) * 100, 1) }}%"></div></div>
                                    <div class="ar-chart-value">{{ number_format($teamRow['applications']) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="ar-inner-card">
                    <h2 class="ar-section-title">Report snapshot</h2>
                    <p class="ar-section-note">Summary for the currently selected reporting filters.</p>
                    <div class="ar-insight-list">
                        <div class="ar-insight"><span class="ar-insight-label">Reporting period</span><span class="ar-insight-value">{{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}</span></div>
                        <div class="ar-insight"><span class="ar-insight-label">Applications per record</span><span class="ar-insight-value">{{ $entryCount > 0 ? number_format($totalApplications / $entryCount, 2) : '0.00' }}</span></div>
                        <div class="ar-insight"><span class="ar-insight-label">Average per counsellor</span><span class="ar-insight-value">{{ $uniqueCounsellorCount > 0 ? number_format($totalApplications / $uniqueCounsellorCount, 2) : '0.00' }}</span></div>
                    </div>
                    @if($topTeam)
                        <div class="ar-highlight">
                            <div class="ar-highlight-label">Highest application volume</div>
                            <div class="ar-highlight-value">{{ $topTeam['team_name'] }}</div>
                            <p class="ar-section-note">{{ number_format($topTeam['applications']) }} applications in the selected period.</p>
                        </div>
                    @endif
                    <div class="ar-highlight" style="background:#f7fbf9;border-color:#dcefe5;">
                        <div class="ar-highlight-label">Data source</div>
                        <div class="ar-highlight-value" style="color:#147b51;">Daily application entries</div>
                        <p class="ar-section-note">Incentive application counts are excluded from this report.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- TEAM-WISE --}}
        <section class="ar-tab-panel" role="tabpanel" id="ar-panel-teams" aria-labelledby="ar-tab-teams" data-ar-panel="teams" hidden>
            <div class="ar-panel-heading">
                <div>
                    <h2 class="ar-section-title">Team-wise applications</h2>
                    <p class="ar-section-note">A compact comparison of all teams in the selected period.</p>
                </div>
            </div>
            <div class="ar-table-wrap">
                <table class="ar-table">
                    <thead><tr><th>CC Team</th><th class="num">Counsellors</th><th class="num">Records</th><th class="num">Applications</th><th class="num">Share</th></tr></thead>
                    <tbody>
                    @forelse($teamSummary as $teamRow)
                        <tr>
                            <td>{{ $teamRow['team_name'] }}</td>
                            <td class="num">{{ number_format($teamRow['counsellors']) }}</td>
                            <td class="num">{{ number_format($teamRow['entries']) }}</td>
                            <td class="num ar-number-positive">{{ number_format($teamRow['applications']) }}</td>
                            <td class="num">{{ $totalApplications > 0 ? number_format(($teamRow['applications'] / $totalApplications) * 100, 1) : '0.0' }}%</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="ar-table-empty">No team application data for these filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- COUNSELLOR-WISE --}}
        <section class="ar-tab-panel" role="tabpanel" id="ar-panel-counsellors" aria-labelledby="ar-tab-counsellors" data-ar-panel="counsellors" hidden>
            <div class="ar-panel-heading">
                <div>
                    <h2 class="ar-section-title">Counsellor-wise applications</h2>
                    <p class="ar-section-note">Search individual counsellors and browse results in manageable pages.</p>
                </div>
            </div>
            <div class="ar-table-tools">
                <input type="search" class="ar-search" id="ar-counsellor-search" placeholder="Search counsellor or team…" aria-label="Search counsellors">
                <label style="display:flex;align-items:center;gap:7px;font-size:10px;color:#8495aa;">Rows <select class="ar-page-size" id="ar-counsellor-size"><option>10</option><option selected>15</option><option>25</option><option>50</option></select></label>
            </div>
            <div class="ar-table-wrap">
                <table class="ar-table" id="ar-counsellor-table">
                    <thead><tr><th>Counsellor</th><th>CC Team</th><th class="num">Records</th><th class="num">Applications</th></tr></thead>
                    <tbody>
                    @forelse($counsellorSummary as $counsellorRow)
                        <tr data-ar-row data-search="{{ strtolower($counsellorRow['counsellor_name'].' '.$counsellorRow['team_name']) }}">
                            <td>{{ $counsellorRow['counsellor_name'] }}</td>
                            <td>{{ $counsellorRow['team_name'] }}</td>
                            <td class="num">{{ number_format($counsellorRow['entries']) }}</td>
                            <td class="num ar-number-positive">{{ number_format($counsellorRow['applications']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="ar-table-empty">No counsellor application data for these filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="ar-table-footer" data-ar-pagination="counsellors">
                <span class="ar-page-info" id="ar-counsellor-info">Showing 0 of 0</span>
                <div class="ar-pager"><button type="button" class="ar-page-btn" id="ar-counsellor-prev" disabled>Previous</button><button type="button" class="ar-page-btn" id="ar-counsellor-next" disabled>Next</button></div>
            </div>
            <div class="ar-empty-state" id="ar-counsellor-empty" hidden>No counsellors match your search.</div>
        </section>

        {{-- DAILY RECORDS --}}
        <section class="ar-tab-panel" role="tabpanel" id="ar-panel-daily" aria-labelledby="ar-tab-daily" data-ar-panel="daily" hidden>
            <div class="ar-panel-heading">
                <div>
                    <h2 class="ar-section-title">Daily application records</h2>
                    <p class="ar-section-note">Individual application entries for the selected dates. Incentive application counts are excluded.</p>
                </div>
            </div>
            <div class="ar-table-tools">
                <input type="search" class="ar-search" id="ar-daily-search" placeholder="Search date, team or counsellor…" aria-label="Search daily records">
                <label style="display:flex;align-items:center;gap:7px;font-size:10px;color:#8495aa;">Rows <select class="ar-page-size" id="ar-daily-size"><option>10</option><option selected>15</option><option>25</option><option>50</option></select></label>
            </div>
            <div class="ar-table-wrap">
                <table class="ar-table" id="ar-daily-table">
                    <thead><tr><th>Application Date</th><th>CC Team</th><th>Counsellor</th><th class="num">Applications</th></tr></thead>
                    <tbody>
                    @forelse($rows as $row)
                        <tr data-ar-row data-search="{{ strtolower(\Carbon\Carbon::parse($row->application_date)->format('d M Y').' '.$row->team_name.' '.$row->counsellor_name) }}">
                            <td>{{ \Carbon\Carbon::parse($row->application_date)->format('d M Y') }}</td>
                            <td>{{ $row->team_name }}</td>
                            <td>{{ $row->counsellor_name }}</td>
                            <td class="num ar-number-positive">{{ number_format($row->application_count) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="ar-table-empty">No daily records for these filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="ar-table-footer" data-ar-pagination="daily">
                <span class="ar-page-info" id="ar-daily-info">Showing 0 of 0</span>
                <div class="ar-pager"><button type="button" class="ar-page-btn" id="ar-daily-prev" disabled>Previous</button><button type="button" class="ar-page-btn" id="ar-daily-next" disabled>Next</button></div>
            </div>
            <div class="ar-empty-state" id="ar-daily-empty" hidden>No records match your search.</div>
        </section>
    </div>
</div>

<script>
(function () {
    'use strict';

    // Tab switching: only one reporting view is visible at a time.
    const tabRoot = document.getElementById('application-report-tabs');
    if (tabRoot) {
        const tabs = Array.from(tabRoot.querySelectorAll('[data-ar-tab]'));
        const panels = Array.from(tabRoot.querySelectorAll('[data-ar-panel]'));
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                const selected = tab.getAttribute('data-ar-tab');
                tabs.forEach(function (item) {
                    const active = item === tab;
                    item.setAttribute('aria-selected', active ? 'true' : 'false');
                    item.setAttribute('tabindex', active ? '0' : '-1');
                });
                panels.forEach(function (panel) {
                    panel.hidden = panel.getAttribute('data-ar-panel') !== selected;
                });
            });
        });
    }

    // Lightweight client-side search and pagination keeps the page compact
    // without adding new database queries or changing report calculations.
    function setupTable(config) {
        const table = document.getElementById(config.table);
        const search = document.getElementById(config.search);
        const size = document.getElementById(config.size);
        const info = document.getElementById(config.info);
        const prev = document.getElementById(config.prev);
        const next = document.getElementById(config.next);
        const empty = document.getElementById(config.empty);
        if (!table || !search || !size || !info || !prev || !next) return;

        const rows = Array.from(table.querySelectorAll('tbody tr[data-ar-row]'));
        let page = 1;

        function render() {
            const term = search.value.trim().toLocaleLowerCase();
            const filtered = rows.filter(function (row) {
                return (row.getAttribute('data-search') || row.textContent || '').toLocaleLowerCase().includes(term);
            });
            const pageSize = Math.max(1, parseInt(size.value, 10) || 15);
            const pageCount = Math.max(1, Math.ceil(filtered.length / pageSize));
            page = Math.min(Math.max(1, page), pageCount);
            const start = (page - 1) * pageSize;
            const end = Math.min(start + pageSize, filtered.length);
            const visible = new Set(filtered.slice(start, end));

            rows.forEach(function (row) { row.hidden = !visible.has(row); });
            info.textContent = filtered.length === 0
                ? 'Showing 0 of 0'
                : 'Showing ' + (start + 1) + '–' + end + ' of ' + filtered.length;
            prev.disabled = page <= 1 || filtered.length === 0;
            next.disabled = page >= pageCount || filtered.length === 0;
            if (empty) empty.hidden = filtered.length !== 0;
        }

        search.addEventListener('input', function () { page = 1; render(); });
        size.addEventListener('change', function () { page = 1; render(); });
        prev.addEventListener('click', function () { page -= 1; render(); });
        next.addEventListener('click', function () { page += 1; render(); });
        render();
    }

    setupTable({table:'ar-counsellor-table',search:'ar-counsellor-search',size:'ar-counsellor-size',info:'ar-counsellor-info',prev:'ar-counsellor-prev',next:'ar-counsellor-next',empty:'ar-counsellor-empty'});
    setupTable({table:'ar-daily-table',search:'ar-daily-search',size:'ar-daily-size',info:'ar-daily-info',prev:'ar-daily-prev',next:'ar-daily-next',empty:'ar-daily-empty'});

    // Choosing a month previews its start/end dates. It never auto-submits.
    const monthPicker = document.getElementById('ar-month');
    const fromInput = document.getElementById('ar-from');
    const toInput = document.getElementById('ar-to');
    if (monthPicker && fromInput && toInput) {
        monthPicker.addEventListener('change', function () {
            if (!this.value) return;
            const parts = this.value.split('-').map(Number);
            const year = parts[0], month = parts[1];
            if (!year || !month || month < 1 || month > 12) return;
            const pad = value => String(value).padStart(2, '0');
            const start = year + '-' + pad(month) + '-01';
            const today = new Date();
            const current = year === today.getFullYear() && month === today.getMonth() + 1;
            const lastDay = new Date(year, month, 0).getDate();
            const endDay = current ? today.getDate() : lastDay;
            fromInput.value = start;
            toInput.value = year + '-' + pad(month) + '-' + pad(endDay);
        });
        [fromInput, toInput].forEach(function (input) {
            input.addEventListener('change', function () { monthPicker.value = ''; });
        });
    }
})();
</script>
@endsection
