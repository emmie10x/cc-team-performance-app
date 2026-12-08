@extends('layouts.app')

@section('title', 'TL Performance')

@section('content')
<style>
    .tl-performance-page{max-width:1600px;margin:0 auto;color:#172b4d}
    .tl-performance-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:18px;padding:20px 24px;border:1px solid #dce6f3;border-radius:14px;background:linear-gradient(110deg,#172b4d,#28558d);color:#fff}
    .tl-performance-eyebrow{font-size:10px;font-weight:800;letter-spacing:.13em;color:#b9d7ff;text-transform:uppercase;margin-bottom:5px}
    .tl-performance-header h1{margin:0;font-size:26px;font-weight:800;letter-spacing:-.03em}
    .tl-performance-header p{margin:6px 0 0;color:#e0edff;font-size:12px}
    .tl-filter-card,.tl-panel{background:#fff;border:1px solid #dfe7f2;border-radius:14px;box-shadow:0 5px 18px rgba(23,43,77,.045);margin-bottom:18px;overflow:hidden}
    .tl-filter-form{display:flex;align-items:end;gap:12px;flex-wrap:wrap;padding:16px 18px}
    .tl-filter-field{min-width:210px;flex:1}
    .tl-filter-field label{display:block;margin-bottom:6px;color:#5c718d;font-size:10px;font-weight:800;letter-spacing:.07em;text-transform:uppercase}
    .tl-filter-field select{width:100%;min-height:40px;border:1px solid #d8e2ef;border-radius:8px;padding:0 11px;background:#fbfdff;color:#193654;font:inherit;font-size:12px}
    .tl-filter-button{height:40px;padding:0 17px;border:1px solid #1d4ed8;border-radius:8px;background:#2563eb;color:#fff;font-size:12px;font-weight:800;cursor:pointer}
    .tl-period{align-self:center;margin-left:auto;color:#7185a3;font-size:11px;font-weight:700}
    .tl-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:18px}
    .tl-metric{padding:16px 18px;border:1px solid #dfe7f2;border-radius:12px;background:#fff;box-shadow:0 4px 13px rgba(28,65,110,.04)}
    .tl-metric-label{color:#7185a3;font-size:9px;font-weight:800;letter-spacing:.1em;text-transform:uppercase}
    .tl-metric-value{margin-top:8px;color:#132e50;font-size:26px;font-weight:850;line-height:1.1;font-variant-numeric:tabular-nums}
    .tl-metric-sub{margin-top:5px;color:#8496ad;font-size:10px}
    .tl-panel-head{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:16px 19px;border-bottom:1px solid #e8eef7;background:#f8fbff}
    .tl-panel-head h2{margin:0;font-size:15px;font-weight:800;color:#173454}
    .tl-panel-head p{margin:4px 0 0;font-size:10px;color:#7185a3}
    .tl-table-wrap{overflow-x:auto}
    .tl-performance-table{width:100%;border-collapse:collapse;min-width:760px}
    .tl-performance-table th{padding:12px 14px;background:#f3f7fd;border-bottom:1px solid #e1eaf5;color:#617894;text-align:left;font-size:9px;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap}
    .tl-performance-table td{padding:12px 14px;border-bottom:1px solid #edf1f7;color:#344b68;font-size:11px;vertical-align:middle}
    .tl-performance-table tr:last-child td{border-bottom:0}
    .tl-name{font-weight:800;color:#173454}.tl-name-sub{margin-top:3px;color:#8496ad;font-size:10px}
    .tl-num{font-weight:750;font-variant-numeric:tabular-nums;white-space:nowrap}
    .tl-rank{display:inline-grid;place-items:center;width:25px;height:25px;border-radius:8px;background:#eff6ff;color:#2458b7;font-size:10px;font-weight:850}
    .tl-self-row{background:#f8fbff}
    .tl-you{display:inline-flex;margin-left:6px;padding:3px 6px;border-radius:999px;background:#eaf2ff;color:#2458b7;font-size:8px;font-weight:850;text-transform:uppercase}
    .tl-percentage{font-weight:850;color:#173454}
    .tl-detail-group{border-bottom:1px solid #e8eef7}.tl-detail-group:last-child{border-bottom:0}
    .tl-detail-group summary{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 18px;cursor:pointer;list-style:none;background:#fff}
    .tl-detail-group summary::-webkit-details-marker{display:none}
    .tl-detail-group summary:hover{background:#f8fbff}
    .tl-detail-group[open] summary{background:#f8fbff;border-bottom:1px solid #edf1f7}
    .tl-summary-name{font-weight:800;color:#173454;font-size:12px}.tl-summary-meta{color:#7185a3;font-size:10px}
    .tl-empty{padding:28px;text-align:center;color:#8193aa;font-size:12px}
    .tl-status-active{color:#12804c;font-weight:800}.tl-status-inactive{color:#9a6700;font-weight:800}
    .tl-note{margin:0 18px 16px;padding:10px 12px;border:1px solid #dbeafe;border-radius:8px;background:#f8fbff;color:#526985;font-size:10px;line-height:1.5}
    @media(max-width:900px){.tl-metrics{grid-template-columns:repeat(2,minmax(0,1fr))}.tl-performance-header{flex-direction:column}}
    @media(max-width:560px){.tl-metrics{grid-template-columns:1fr 1fr}.tl-metric{padding:13px}.tl-metric-value{font-size:21px}.tl-performance-header{padding:17px}.tl-performance-header h1{font-size:22px}.tl-filter-field{min-width:100%}.tl-period{margin-left:0;width:100%}}

    /* My TL Performance workspace additions - scoped to this page only. */
    .tl-flash{display:flex;align-items:flex-start;gap:10px;margin:0 0 16px;padding:12px 15px;border-radius:10px;font-size:12px;line-height:1.5;font-weight:650;border:1px solid transparent}
    .tl-flash-success{color:#166534;background:#f0fdf4;border-color:#bbf7d0}
    .tl-flash-error{color:#9a3412;background:#fff7ed;border-color:#fed7aa}
    .tl-flash-validation{color:#991b1b;background:#fef2f2;border-color:#fecaca}
    .tl-flash ul{margin:4px 0 0;padding-left:18px;font-weight:500}
    .tl-page-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .tl-action-link,.tl-action-button{display:inline-flex;align-items:center;justify-content:center;min-height:37px;padding:0 13px;border:1px solid rgba(255,255,255,.35);border-radius:8px;background:rgba(255,255,255,.12);color:#fff;text-decoration:none;font-size:11px;font-weight:800;cursor:pointer}
    .tl-action-button.primary{background:#fff;color:#173b70;border-color:#fff}
    .tl-workspace-filters{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:11px;flex:1 1 100%}
    .tl-workspace-filters .tl-filter-field{min-width:0}
    .tl-filter-form .tl-filter-actions{display:flex;align-items:center;gap:8px}
    .tl-reset-link{display:inline-flex;align-items:center;justify-content:center;height:40px;padding:0 13px;border:1px solid #d8e2ef;border-radius:8px;background:#fff;color:#526985;text-decoration:none;font-size:11px;font-weight:750}
    .tl-team-distribution{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px;padding:15px 18px 18px}
    .tl-team-card{display:block;padding:14px;border:1px solid #dfe7f2;border-radius:11px;background:linear-gradient(145deg,#fff,#f8fbff);text-decoration:none;color:#173454;transition:border-color .16s ease,transform .16s ease,box-shadow .16s ease}
    .tl-team-card:hover{border-color:#9fc1f5;transform:translateY(-1px);box-shadow:0 6px 16px rgba(31,77,139,.08)}
    .tl-team-card.is-selected{border-color:#4385e8;background:#f0f6ff}
    .tl-team-card-title{font-size:12px;font-weight:850}
    .tl-team-card-count{margin-top:5px;color:#637a96;font-size:10px}
    .tl-team-card-metrics{display:flex;justify-content:space-between;gap:8px;margin-top:10px;color:#647b96;font-size:9px}
    .tl-mini-track{height:6px;margin-top:9px;border-radius:99px;background:#e8eef7;overflow:hidden}
    .tl-mini-track span{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#2871d8,#72a9f1)}
    .tl-portfolio-toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid #e8eef7}
    .tl-portfolio-tools{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .tl-portfolio-note{width:min(310px,100%);min-height:35px;padding:0 10px;border:1px solid #d8e2ef;border-radius:8px;font:inherit;font-size:11px;color:#243b59}
    .tl-bulk-call{min-height:36px;padding:0 13px;border:1px solid #1d4ed8;border-radius:8px;background:#2563eb;color:#fff;font-size:11px;font-weight:800;cursor:pointer}
    .tl-bulk-call:disabled{opacity:.45;cursor:not-allowed}
    .tl-portfolio-table{min-width:1080px}
    .tl-portfolio-table td:first-child,.tl-portfolio-table th:first-child{width:38px;text-align:center}
    .sa-portfolio-readonly-table td:first-child,.sa-portfolio-readonly-table th:first-child{width:auto;text-align:left}
    .tl-rag-pill,.tl-desk-pill{display:inline-flex;align-items:center;padding:5px 8px;border-radius:999px;font-size:9px;font-weight:800;white-space:nowrap}
    .tl-rag-red{background:#fff1f0;color:#bd3630;border:1px solid #f3d1cf}
    .tl-rag-amber{background:#fffbeb;color:#a16207;border:1px solid #f2dfb9}
    .tl-rag-green{background:#ecfdf3;color:#187748;border:1px solid #cdebd7}
    .tl-rag-none{background:#f1f5f9;color:#64748b;border:1px solid #dbe3ec}
    .tl-desk-pending{background:#fff7ed;color:#b45309;border:1px solid #fed7aa}
    .tl-desk-viewed{background:#eff6ff;color:#2458b7;border:1px solid #cfe0ff}
    .tl-desk-responded{background:#ecfdf3;color:#187748;border:1px solid #cdebd7}
    .tl-desk-none{background:#f1f5f9;color:#64748b;border:1px solid #dbe3ec}
    .tl-single-call{min-height:30px;padding:0 9px;border:1px solid #c8dcff;border-radius:7px;background:#eff6ff;color:#245bd1;font-size:10px;font-weight:800;cursor:pointer}
    .tl-single-call:disabled{opacity:.4;cursor:not-allowed}
    .tl-portfolio-checkbox{width:15px;height:15px;accent-color:#2563eb;cursor:pointer}
    .tl-modal-backdrop{position:fixed;inset:0;z-index:10050;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(15,23,42,.48)}
    .tl-modal-backdrop.is-open{display:flex}
    .tl-modal{width:min(480px,100%);padding:20px;border:1px solid #dce6f3;border-radius:15px;background:#fff;box-shadow:0 24px 70px rgba(15,23,42,.25)}
    .tl-modal h3{margin:0;color:#173454;font-size:17px;font-weight:850}
    .tl-modal p{margin:6px 0 15px;color:#7185a3;font-size:11px;line-height:1.5}
    .tl-modal-option{display:flex;gap:10px;align-items:flex-start;padding:12px;margin:9px 0;border:1px solid #dfe7f2;border-radius:10px;cursor:pointer}
    .tl-modal-option:has(input:checked){border-color:#75a5ed;background:#f5f9ff}
    .tl-modal-option strong{display:block;color:#173454;font-size:12px}
    .tl-modal-option small{display:block;margin-top:4px;color:#7185a3;font-size:10px;line-height:1.45}
    .tl-modal-actions{display:flex;justify-content:flex-end;gap:8px;margin-top:16px}
    .tl-modal-cancel,.tl-modal-submit{min-height:37px;padding:0 13px;border-radius:8px;font-size:11px;font-weight:800;cursor:pointer}
    .tl-modal-cancel{border:1px solid #d8e2ef;background:#fff;color:#526985}
    .tl-modal-submit{border:1px solid #1d4ed8;background:#2563eb;color:#fff}
    @media(max-width:1100px){.tl-team-distribution{grid-template-columns:repeat(2,minmax(0,1fr))}.tl-workspace-filters{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media(max-width:560px){.tl-page-actions{width:100%}.tl-page-actions>*{flex:1}.tl-team-distribution{grid-template-columns:1fr 1fr;padding:12px}.tl-workspace-filters{grid-template-columns:1fr}.tl-portfolio-tools{width:100%}.tl-portfolio-note{width:100%}.tl-portfolio-toolbar{align-items:stretch}.tl-bulk-call{width:100%}}



    /* Unified dashboard typography — CSS-only override.
       Keep the existing UI and responsive layout; use regular 400 weight
       throughout and the same compact type scale as the other dashboard pages. */
    .tl-performance-page {
        font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        font-synthesis: none !important;
    }

    .tl-performance-page,
    .tl-performance-page *,
    .tl-performance-page *::before,
    .tl-performance-page *::after {
        font-family: inherit !important;
        font-weight: 400 !important;
        font-style: normal !important;
        font-synthesis: none !important;
        -webkit-text-stroke: 0 !important;
        text-shadow: none !important;
    }

    /* Main heading and supporting text */
    .tl-performance-page .tl-performance-header h1 {
        font-size: clamp(25px, 2.1vw, 29px) !important;
        line-height: 1.2 !important;
    }
    .tl-performance-page .tl-performance-eyebrow {
        font-size: 9px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-performance-header p {
        font-size: 12px !important;
        line-height: 1.5 !important;
    }

    /* Filters, buttons and period label */
    .tl-performance-page .tl-filter-field label {
        font-size: 10px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-filter-field select,
    .tl-performance-page .tl-portfolio-note {
        font-size: 12px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-filter-button,
    .tl-performance-page .tl-action-link,
    .tl-performance-page .tl-action-button,
    .tl-performance-page .tl-reset-link,
    .tl-performance-page .tl-bulk-call,
    .tl-performance-page .tl-single-call,
    .tl-performance-page .tl-modal-cancel,
    .tl-performance-page .tl-modal-submit {
        font-size: 11px !important;
        line-height: 1.3 !important;
    }
    .tl-performance-page .tl-period {
        font-size: 10px !important;
    }

    /* Metric cards */
    .tl-performance-page .tl-metric-label {
        font-size: 9px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-metric-value {
        font-size: 25px !important;
        line-height: 1.1 !important;
    }
    .tl-performance-page .tl-metric-sub {
        font-size: 10px !important;
        line-height: 1.4 !important;
    }

    /* Section headings and descriptions */
    .tl-performance-page .tl-panel-head h2 {
        font-size: 14px !important;
        line-height: 1.35 !important;
    }
    .tl-performance-page .tl-panel-head p,
    .tl-performance-page .tl-note,
    .tl-performance-page .tl-flash {
        font-size: 10px !important;
        line-height: 1.5 !important;
    }
    .tl-performance-page .tl-summary-name {
        font-size: 12px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-summary-meta,
    .tl-performance-page .tl-name-sub {
        font-size: 10px !important;
        line-height: 1.4 !important;
    }

    /* Tables and status indicators */
    .tl-performance-page .tl-performance-table th {
        font-size: 9px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-performance-table td,
    .tl-performance-page .tl-name,
    .tl-performance-page .tl-num,
    .tl-performance-page .tl-percentage {
        font-size: 10px !important;
        line-height: 1.45 !important;
    }
    .tl-performance-page .tl-rank,
    .tl-performance-page .tl-you,
    .tl-performance-page .tl-rag-pill,
    .tl-performance-page .tl-desk-pill {
        font-size: 9px !important;
        line-height: 1.35 !important;
    }
    .tl-performance-page .tl-team-card-title,
    .tl-performance-page .tl-modal-option strong {
        font-size: 12px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-team-card-count,
    .tl-performance-page .tl-modal p,
    .tl-performance-page .tl-modal-option small {
        font-size: 10px !important;
        line-height: 1.45 !important;
    }
    .tl-performance-page .tl-team-card-metrics {
        font-size: 9px !important;
        line-height: 1.4 !important;
    }
    .tl-performance-page .tl-empty {
        font-size: 12px !important;
        line-height: 1.5 !important;
    }

    /* Keep the compact mobile hierarchy consistent with desktop. */
    @media (max-width: 560px) {
        .tl-performance-page .tl-performance-header h1 {
            font-size: 25px !important;
        }
        .tl-performance-page .tl-metric-value {
            font-size: 22px !important;
        }
    }
</style>

<div class="tl-performance-page">
    @if (session('success'))
        <div class="tl-flash tl-flash-success" role="status" aria-live="polite">
            <span aria-hidden="true">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="tl-flash tl-flash-error" role="alert">
            <span aria-hidden="true">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="tl-flash tl-flash-validation" role="alert">
            <div>
                <strong>The request could not be completed.</strong>
                <ul>
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
    <header class="tl-performance-header">
        <div>
            <div class="tl-performance-eyebrow">COUNSELLOR PORTFOLIO PERFORMANCE</div>
            <h1>{{ $isSuperAdmin ? 'TL Performance Overview' : 'My TL Performance' }}</h1>
            <p>{{ $isSuperAdmin ? 'Review TL-level results and individual counsellor attribution across all portfolios.' : 'Track your assigned counsellors and compare your aggregate performance with other TLs.' }}</p>
        </div>
        @if($isSuperAdmin)
            <div class="tl-page-actions">
                <a href="{{ route('tl-assignments.index') }}" class="tl-action-link">Manage Assignments</a>
                @if($selectedAcademicYear)
                    <button type="button" class="tl-action-button primary" id="saOpenExportModal">Download Excel</button>
                @endif
            </div>
        @else
            @if($selectedAcademicYear)
                <div class="tl-page-actions">
                    <button type="button" class="tl-action-button primary" id="tlOpenExportModal">Download Excel</button>
                    <a class="tl-action-link" href="#tl-portfolio">Call to Desk</a>
                </div>
            @endif
        @endif
    </header>

    <section class="tl-filter-card">
        <form method="GET" action="{{ route('tl-performance') }}" class="tl-filter-form">
            <div class="tl-filter-field">
                <label for="academic_year">Academic Year</label>
                <select name="academic_year" id="academic_year">
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" @selected((int)$selectedAcademicYear === (int)$year->id)>{{ $year->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="tl-filter-field">
                <label for="month">Reporting Period</label>
                <select name="month" id="month">
                    <option value="overall" @selected($selectedMonth === 'overall')>Overall Academic Year</option>
                    @foreach($monthOptions as $month)
                        <option value="{{ $month['value'] }}" @selected($selectedMonth === $month['value'])>{{ $month['label'] }}</option>
                    @endforeach
                </select>
            </div>
            @if($isSuperAdmin)
                <div class="tl-workspace-filters">
                    <div class="tl-filter-field">
                        <label for="sa-tl-filter">Team Leader</label>
                        <select name="tl" id="sa-tl-filter">
                            <option value="">All TLs</option>
                            @foreach($tlOptions as $tlOption)
                                <option value="{{ $tlOption['id'] }}" @selected($selectedTlId === (int) $tlOption['id'])>{{ $tlOption['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="tl-filter-field">
                        <label for="sa-team-filter">CC Team</label>
                        <select name="team" id="sa-team-filter">
                            <option value="">All CC Teams</option>
                            @foreach($teamOptions as $team)
                                <option value="{{ $team['id'] }}" @selected($selectedTeamId === (int) $team['id'])>{{ $team['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="tl-filter-field">
                        <label for="sa-counsellor-filter">Counsellor</label>
                        <select name="counsellor" id="sa-counsellor-filter">
                            <option value="">All Counsellors</option>
                            @foreach($counsellorOptions as $person)
                                <option value="{{ $person['id'] }}" @selected($selectedCounsellorId === (int) $person['id'])>{{ $person['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="tl-filter-field">
                        <label for="sa-rag-filter">Performance Status</label>
                        <select name="rag" id="sa-rag-filter">
                            <option value="all" @selected($selectedRag === 'all')>All Statuses</option>
                            <option value="red" @selected($selectedRag === 'red')>Red · At Risk</option>
                            <option value="amber" @selected($selectedRag === 'amber')>Amber · Approaching</option>
                            <option value="green" @selected($selectedRag === 'green')>Green · On Track</option>
                            <option value="no_target" @selected($selectedRag === 'no_target')>Target Pending</option>
                        </select>
                    </div>
                </div>
            @else
                <div class="tl-workspace-filters">
                    <div class="tl-filter-field">
                        <label for="tl-team-filter">CC Team</label>
                        <select name="team" id="tl-team-filter">
                            <option value="">All Assigned Teams</option>
                            @foreach($teamOptions as $team)
                                <option value="{{ $team['id'] }}" @selected($selectedTeamId === (int) $team['id'])>{{ $team['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="tl-filter-field">
                        <label for="tl-counsellor-filter">Counsellor</label>
                        <select name="counsellor" id="tl-counsellor-filter">
                            <option value="">All Assigned Counsellors</option>
                            @foreach($ownCounsellors as $person)
                                @if($selectedTeamId === null || (int) ($person['team_id'] ?? 0) === $selectedTeamId)
                                    <option value="{{ $person['counsellor_id'] }}" @selected($selectedCounsellorId === (int) $person['counsellor_id'])>{{ $person['counsellor_name'] }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="tl-filter-field">
                        <label for="tl-rag-filter">Performance Status</label>
                        <select name="rag" id="tl-rag-filter">
                            <option value="all" @selected($selectedRag === 'all')>All Statuses</option>
                            <option value="red" @selected($selectedRag === 'red')>Red · At Risk</option>
                            <option value="amber" @selected($selectedRag === 'amber')>Amber · Approaching</option>
                            <option value="green" @selected($selectedRag === 'green')>Green · On Track</option>
                            <option value="no_target" @selected($selectedRag === 'no_target')>Target Pending</option>
                        </select>
                    </div>
                    <div class="tl-filter-field">
                        <label for="tl-desk-filter">Desk Call Status</label>
                        <select name="desk_call" id="tl-desk-filter">
                            <option value="all" @selected($selectedDeskCallStatus === 'all')>All Desk Call Statuses</option>
                            <option value="pending" @selected($selectedDeskCallStatus === 'pending')>Waiting for Response</option>
                            <option value="viewed" @selected($selectedDeskCallStatus === 'viewed')>Viewed · Awaiting Response</option>
                            <option value="responded" @selected($selectedDeskCallStatus === 'responded')>Responded</option>
                            <option value="none" @selected($selectedDeskCallStatus === 'none')>No Recent Call</option>
                        </select>
                    </div>
                </div>
            @endif
            <div class="tl-filter-actions">
                <button class="tl-filter-button" type="submit">Apply Filters</button>
                <a class="tl-reset-link" href="{{ route('tl-performance', ['academic_year' => $selectedAcademicYear, 'month' => $selectedMonth]) }}">Reset</a>
            </div>
            <div class="tl-period">{{ $periodLabel }}</div>
        </form>
    </section>

    @if($isSuperAdmin)
        <section class="tl-metrics">
            <div class="tl-metric"><div class="tl-metric-label">Total TLs</div><div class="tl-metric-value">{{ number_format($superAdminSummary['tl_count'] ?? 0) }}</div><div class="tl-metric-sub">Matching the selected filters</div></div>
            <div class="tl-metric"><div class="tl-metric-label">Assigned Counsellors</div><div class="tl-metric-value">{{ number_format($superAdminSummary['counsellor_count'] ?? 0) }}</div><div class="tl-metric-sub">Unique counsellors across selected portfolios</div></div>
            <div class="tl-metric"><div class="tl-metric-label">TL-Attributed Target</div><div class="tl-metric-value">{{ number_format($superAdminSummary['target'] ?? 0) }}</div><div class="tl-metric-sub">Targets for counsellor-months assigned to a TL</div></div>
            <div class="tl-metric"><div class="tl-metric-label">TL-Attributed Achievement</div><div class="tl-metric-value">{{ number_format($superAdminSummary['achieved'] ?? 0) }}</div><div class="tl-metric-sub">{{ number_format($superAdminSummary['percentage'] ?? 0, 2) }}% of TL-attributed target</div></div>
        </section>

        @if($selectedTlId === null)
            <section class="tl-metrics" aria-label="Unassigned performance reconciliation">
                <div class="tl-metric">
                    <div class="tl-metric-label">Not Assigned to a TL · Counsellors</div>
                    <div class="tl-metric-value">{{ number_format($unassignedTlSummary['counsellor_count'] ?? 0) }}</div>
                    <div class="tl-metric-sub">Unique active counsellors with at least one month outside TL attribution</div>
                </div>
                <div class="tl-metric">
                    <div class="tl-metric-label">Not Assigned to a TL · Target</div>
                    <div class="tl-metric-value">{{ number_format($unassignedTlSummary['target'] ?? 0) }}</div>
                    <div class="tl-metric-sub">Monthly counsellor targets outside TL portfolios</div>
                </div>
                <div class="tl-metric">
                    <div class="tl-metric-label">Not Assigned to a TL · Achievement</div>
                    <div class="tl-metric-value">{{ number_format($unassignedTlSummary['achieved'] ?? 0) }}</div>
                    <div class="tl-metric-sub">Counsellor achievement not credited to a TL</div>
                </div>
                <div class="tl-metric">
                    <div class="tl-metric-label">Unassigned Team Applications</div>
                    <div class="tl-metric-value">{{ number_format($unassignedTeamApplications ?? 0) }}</div>
                    <div class="tl-metric-sub">Team-level MIS entries; not credited to any TL</div>
                </div>
            </section>
        @endif
    @elseif($ownMetrics)
        <section class="tl-metrics">
            <div class="tl-metric"><div class="tl-metric-label">Assigned Counsellors</div><div class="tl-metric-value">{{ number_format($ownMetrics['counsellor_count']) }}</div><div class="tl-metric-sub">In your portfolio for this period</div></div>
            <div class="tl-metric"><div class="tl-metric-label">Official Target</div><div class="tl-metric-value">{{ number_format($ownMetrics['target']) }}</div><div class="tl-metric-sub">Monthly counsellor targets combined</div></div>
            <div class="tl-metric"><div class="tl-metric-label">Achievement</div><div class="tl-metric-value">{{ number_format($ownMetrics['achieved']) }}</div><div class="tl-metric-sub">Regular application counts</div></div>
            <div class="tl-metric"><div class="tl-metric-label">Achievement %</div><div class="tl-metric-value">{{ number_format($ownMetrics['percentage'], 2) }}%</div><div class="tl-metric-sub">{{ $ownMetrics['ahead'] > 0 ? number_format($ownMetrics['ahead']).' ahead of target' : number_format($ownMetrics['gap']).' remaining' }}</div></div>
        </section>
    @endif

    @if($isSuperAdmin || $teamDistribution->isNotEmpty())
        <section class="tl-panel">
            <div class="tl-panel-head">
                <div>
                    <h2>{{ $isSuperAdmin ? 'TL-Attributed CC Team Distribution' : 'My Team Distribution' }}</h2>
                    <p>{{ $isSuperAdmin ? 'See how TL-attributed counsellor targets and applications are distributed across CC Teams for the selected reporting period.' : 'Count and performance of counsellors assigned to you, grouped by their CC Team.' }}</p>
                </div>
                <span class="tl-summary-meta">{{ $teamOptions->count() }} CC Teams</span>
            </div>
            @if($teamDistribution->isNotEmpty())
                <div class="tl-team-distribution">
                    @foreach($teamDistribution as $team)
                        @php
                            $barWidth = min(100, max(0, (float) ($team['distribution_percentage'] ?? $team['percentage'])));
                            $isSelectedTeam = $selectedTeamId !== null && $selectedTeamId === (int) $team['team_id'];
                            $teamUrl = route('tl-performance', array_merge(request()->query(), ['team' => $team['team_id'] ?: '', 'counsellor' => '']));
                        @endphp
                        <a href="{{ $teamUrl }}" class="tl-team-card {{ $isSelectedTeam ? 'is-selected' : '' }}">
                            <div class="tl-team-card-title">{{ $team['team_name'] }}</div>
                            <div class="tl-team-card-count">{{ number_format($team['counsellor_count']) }} assigned counsellor{{ $team['counsellor_count'] === 1 ? '' : 's' }}@if($isSuperAdmin) · {{ number_format($team['tl_count'] ?? 0) }} TLs represented @endif</div>
                            <div class="tl-mini-track"><span style="width:{{ $barWidth }}%"></span></div>
                            <div class="tl-team-card-metrics">
                                <span>{{ number_format($team['distribution_percentage'] ?? 0, 1) }}% of portfolio</span>
                                <span>{{ number_format($team['percentage'], 1) }}% achieved</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="tl-empty">No assigned counsellor distribution is available for this reporting period.</div>
            @endif
        </section>
    @endif

    <section class="tl-panel">
        <div class="tl-panel-head">
            <div>
                <h2>{{ $isSuperAdmin ? 'All TLs · Aggregate Comparison' : 'TL Performance Comparison' }}</h2>
                <p>{{ $isSuperAdmin ? 'Select a TL name to focus the page on that portfolio. Filters apply consistently to the comparison and detailed portfolio below.' : 'Only TL-level aggregate figures are shown here. Other TLs’ counsellor names and individual records are not exposed.' }}</p>
            </div>
        </div>
        <div class="tl-table-wrap">
            <table class="tl-performance-table">
                <thead><tr><th>Rank</th><th>TL</th><th>Counsellors</th><th>Target</th><th>Achieved</th><th>Achievement %</th><th>Gap / Ahead</th></tr></thead>
                <tbody>
                    @forelse($comparisonRows as $row)
                        <tr class="{{ $row['is_self'] && !$isSuperAdmin ? 'tl-self-row' : '' }}">
                            <td><span class="tl-rank">{{ $row['rank'] }}</span></td>
                            <td>
                                @if($isSuperAdmin)
                                    <a class="tl-name" style="text-decoration:none" href="{{ route('tl-performance', array_merge(request()->query(), ['tl' => $row['tl_user_id']])) }}" title="View this TL portfolio">{{ $row['tl_name'] }}</a>
                                @else
                                    <span class="tl-name">{{ $row['tl_name'] }}</span>@if($row['is_self'])<span class="tl-you">You</span>@endif
                                @endif
                            </td>
                            <td class="tl-num">{{ number_format($row['counsellor_count']) }}</td>
                            <td class="tl-num">{{ number_format($row['target']) }}</td>
                            <td class="tl-num">{{ number_format($row['achieved']) }}</td>
                            <td class="tl-percentage">{{ number_format($row['percentage'], 2) }}%</td>
                            <td class="tl-num">{{ $row['ahead'] > 0 ? number_format($row['ahead']).' ahead' : number_format($row['gap']).' behind' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="tl-empty">No TL assignment data is available for this reporting period.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="tl-note">TL assignments are effective from the first day of the month. A transfer requested during a month does not split that month's target or achievement between TLs. Unassigned target and achievement releases are deducted from the source counsellor, and allocations are credited to the receiving counsellor using the existing balance history.</div>
    </section>

    @if(!$isSuperAdmin)
        <section class="tl-panel" id="tl-portfolio">
            <div class="tl-panel-head">
                <div><h2>My Counsellor Portfolio</h2><p>Only counsellors assigned to your TL portfolio are shown. Historical assignments remain visible for historical reporting; Call to Desk is enabled only for currently assigned active counsellors.</p></div>
                <span class="tl-summary-meta">{{ $filteredOwnCounsellors->count() }} counsellors shown</span>
            </div>
            <div class="tl-portfolio-toolbar">
                <div class="tl-portfolio-tools">
                    <input type="text" id="tlDeskCallNote" class="tl-portfolio-note" maxlength="240" placeholder="Optional note for the desk-call request">
                    <button type="submit" form="tlBulkDeskCallForm" class="tl-bulk-call" id="tlBulkDeskCallButton">Call Selected Counsellors</button>
                </div>
                <span class="tl-summary-meta">Select current assigned counsellors to send a bulk request.</span>
            </div>
            <form id="tlBulkDeskCallForm" method="POST" action="{{ route('tl-performance.desk-call.bulk') }}" style="display:none">
                @csrf
                <input type="hidden" name="note" id="tlBulkDeskCallNote">
            </form>
            <div class="tl-table-wrap">
                <table class="tl-performance-table tl-portfolio-table">
                    <thead><tr><th><input type="checkbox" class="tl-portfolio-checkbox" id="tlSelectAllCurrent" aria-label="Select all currently assigned counsellors"></th><th>Counsellor</th><th>CC Team</th><th>Status</th><th>Target</th><th>Achieved</th><th>Remaining</th><th>Achievement %</th><th>Health</th><th>Desk Call</th><th>Action</th></tr></thead>
                    <tbody>
                        @forelse($filteredOwnCounsellors as $counsellor)
                            @php
                                $counsellorId = (int) $counsellor['counsellor_id'];
                                $canCall = $counsellor['is_active'] && $currentAssignedCounsellorIds->contains($counsellorId);
                                $ragClass = match ($counsellor['rag_status']) { 'red' => 'tl-rag-red', 'amber' => 'tl-rag-amber', 'green' => 'tl-rag-green', default => 'tl-rag-none' };
                                $deskState = $counsellor['desk_call']['state'] ?? 'none';
                                $deskClass = match ($deskState) { 'pending' => 'tl-desk-pending', 'viewed' => 'tl-desk-viewed', 'responded' => 'tl-desk-responded', default => 'tl-desk-none' };
                            @endphp
                            <tr data-tl-counsellor-row="{{ $counsellorId }}">
                                <td>
                                    @if($canCall)
                                        <input type="checkbox" class="tl-portfolio-checkbox tl-counsellor-select" form="tlBulkDeskCallForm" name="counsellor_ids[]" value="{{ $counsellorId }}" aria-label="Select {{ $counsellor['counsellor_name'] }}">
                                    @else
                                        <span class="tl-summary-meta">—</span>
                                    @endif
                                </td>
                                <td><span class="tl-name">{{ $counsellor['counsellor_name'] }}</span></td>
                                <td>{{ $counsellor['team_name'] }}</td>
                                <td class="{{ $counsellor['is_active'] ? 'tl-status-active' : 'tl-status-inactive' }}">{{ $counsellor['is_active'] ? 'Active' : 'Offboarded' }}</td>
                                <td class="tl-num">{{ number_format($counsellor['target']) }}</td>
                                <td class="tl-num">{{ number_format($counsellor['achieved']) }}</td>
                                <td class="tl-num">{{ number_format(max(0, $counsellor['target'] - $counsellor['achieved'])) }}</td>
                                <td class="tl-percentage">{{ number_format($counsellor['percentage'], 2) }}%</td>
                                <td><span class="tl-rag-pill {{ $ragClass }}">{{ $counsellor['rag_label'] }}</span></td>
                                <td>
                                    <span class="tl-desk-pill tl-desk-{{ $deskState }}" data-tl-desk-status="{{ $counsellorId }}" data-state="{{ $deskState }}">{{ $counsellor['desk_call']['label'] }}</span>
                                    @if(!empty($counsellor['desk_call']['sender_name']))
                                        <div class="tl-name-sub">By {{ $counsellor['desk_call']['sender_name'] }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($canCall)
                                        <form method="POST" action="{{ route('tl-performance.desk-call', $counsellorId) }}" class="tl-single-desk-call-form">
                                            @csrf
                                            <input type="hidden" name="note" value="">
                                            <button type="submit" class="tl-single-call">Call to Desk</button>
                                        </form>
                                    @else
                                        <span class="tl-summary-meta">{{ $counsellor['is_active'] ? 'Not currently assigned' : 'Unavailable' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="11" class="tl-empty">No counsellors match the selected filters for this reporting period.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <section class="tl-panel" id="sa-portfolio-details">
            <div class="tl-panel-head">
                <div><h2>TL Portfolio Details</h2><p>Review each TL’s assigned counsellors, CC Team distribution and individual performance across the selected reporting period.</p></div>
                <span class="tl-summary-meta">{{ $allTlDetails->count() }} portfolios shown</span>
            </div>
            @forelse($allTlDetails as $group)
                <details class="tl-detail-group" @if($selectedTlId !== null && (int) $selectedTlId === (int) $group['tl_user_id']) open @endif>
                    <summary>
                        <span class="tl-summary-name">{{ $group['tl_name'] }}</span>
                        <span class="tl-summary-meta">{{ number_format($group['metrics']['counsellor_count']) }} counsellors · Target {{ number_format($group['metrics']['target']) }} · Achieved {{ number_format($group['metrics']['achieved']) }} · {{ number_format($group['metrics']['percentage'], 2) }}%</span>
                    </summary>
                    <div class="tl-table-wrap">
                        <table class="tl-performance-table tl-portfolio-table sa-portfolio-readonly-table">
                            <thead><tr><th>Counsellor</th><th>CC Team</th><th>Status</th><th>Target</th><th>Achieved</th><th>Remaining</th><th>Achievement %</th><th>Health</th></tr></thead>
                            <tbody>
                                @forelse($group['counsellors'] as $counsellor)
                                    @php
                                        $ragClass = match ($counsellor['rag_status']) { 'red' => 'tl-rag-red', 'amber' => 'tl-rag-amber', 'green' => 'tl-rag-green', default => 'tl-rag-none' };
                                    @endphp
                                    <tr>
                                        <td><span class="tl-name">{{ $counsellor['counsellor_name'] }}</span></td>
                                        <td>{{ $counsellor['team_name'] }}</td>
                                        <td class="{{ $counsellor['is_active'] ? 'tl-status-active' : 'tl-status-inactive' }}">{{ $counsellor['is_active'] ? 'Active' : 'Offboarded' }}</td>
                                        <td class="tl-num">{{ number_format($counsellor['target']) }}</td>
                                        <td class="tl-num">{{ number_format($counsellor['achieved']) }}</td>
                                        <td class="tl-num">{{ number_format(max(0, $counsellor['target'] - $counsellor['achieved'])) }}</td>
                                        <td class="tl-percentage">{{ number_format($counsellor['percentage'], 2) }}%</td>
                                        <td><span class="tl-rag-pill {{ $ragClass }}">{{ $counsellor['rag_label'] }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="tl-empty">No counsellors match the selected filters for this portfolio.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </details>
            @empty
                <div class="tl-empty">No TL portfolios match the selected filters for this reporting period.</div>
            @endforelse
        </section>
    @endif
    @unless($isSuperAdmin)
        <div class="tl-modal-backdrop" id="tlExportModal" aria-hidden="true">
            <div class="tl-modal" role="dialog" aria-modal="true" aria-labelledby="tlExportModalTitle">
                <h3 id="tlExportModalTitle">Download TL Performance Report</h3>
                <p>Choose which counsellor population to include. Your selected academic year and reporting period will be retained.</p>
                <form method="GET" action="{{ route('tl-performance.export') }}" id="tlExportForm">
                    <input type="hidden" name="academic_year" value="{{ $selectedAcademicYear }}">
                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                    <input type="hidden" name="team" value="{{ $selectedTeamId ?? '' }}">
                    <input type="hidden" name="counsellor" value="{{ $selectedCounsellorId ?? '' }}">
                    <input type="hidden" name="rag" value="{{ $selectedRag }}">
                    <input type="hidden" name="desk_call" value="{{ $selectedDeskCallStatus }}">
                    <label class="tl-modal-option">
                        <input type="radio" name="scope" value="assigned" checked>
                        <span><strong>My Assigned Counsellors</strong><small>Only counsellors assigned to you for the selected reporting period. Includes portfolio, team, counsellor and daily application sheets. Current CC Team, counsellor, RAG and desk-call status filters are respected.</small></span>
                    </label>
                    <label class="tl-modal-option">
                        <input type="radio" name="scope" value="teams">
                        <span><strong>All Counsellors in Accessible CC Teams</strong><small>Uses the existing team-wise Excel report for all CC Teams accessible to your account. Page-specific Team, Counsellor, RAG and desk-call filters are not applied to this broader report.</small></span>
                    </label>
                    <div class="tl-modal-actions">
                        <button type="button" class="tl-modal-cancel" id="tlCloseExportModal">Cancel</button>
                        <button type="submit" class="tl-modal-submit">Download Excel</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
        (function () {
            'use strict';

            const exportModal = document.getElementById('tlExportModal');
            const openExport = document.getElementById('tlOpenExportModal');
            const closeExport = document.getElementById('tlCloseExportModal');
            const sharedNote = document.getElementById('tlDeskCallNote');
            const bulkNote = document.getElementById('tlBulkDeskCallNote');
            const bulkForm = document.getElementById('tlBulkDeskCallForm');
            const bulkButton = document.getElementById('tlBulkDeskCallButton');
            const selectAll = document.getElementById('tlSelectAllCurrent');

            function openModal() {
                if (!exportModal) return;
                exportModal.classList.add('is-open');
                exportModal.setAttribute('aria-hidden', 'false');
            }
            function closeModal() {
                if (!exportModal) return;
                exportModal.classList.remove('is-open');
                exportModal.setAttribute('aria-hidden', 'true');
            }
            if (openExport) openExport.addEventListener('click', openModal);
            if (closeExport) closeExport.addEventListener('click', closeModal);
            if (exportModal) {
                exportModal.addEventListener('click', function (event) {
                    if (event.target === exportModal) closeModal();
                });
            }
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeModal();
            });

            const selectedBoxes = () => Array.from(document.querySelectorAll('.tl-counsellor-select'));
            function updateBulkButton() {
                if (!bulkButton) return;
                const count = selectedBoxes().filter(box => box.checked).length;
                bulkButton.disabled = count === 0;
                bulkButton.textContent = count > 0 ? 'Call Selected (' + count + ')' : 'Call Selected Counsellors';
            }
            selectedBoxes().forEach(box => box.addEventListener('change', updateBulkButton));
            if (selectAll) {
                selectAll.addEventListener('change', function () {
                    selectedBoxes().forEach(box => { box.checked = selectAll.checked; });
                    updateBulkButton();
                });
            }
            if (bulkForm) {
                bulkForm.addEventListener('submit', function (event) {
                    const count = selectedBoxes().filter(box => box.checked).length;
                    if (count === 0) {
                        event.preventDefault();
                        alert('Select at least one currently assigned counsellor.');
                        return;
                    }
                    if (!confirm('Send a Call to Desk request to ' + count + ' selected counsellor(s)?')) {
                        event.preventDefault();
                        return;
                    }
                    if (bulkNote && sharedNote) bulkNote.value = sharedNote.value;
                });
            }
            document.querySelectorAll('.tl-single-desk-call-form').forEach(form => {
                form.addEventListener('submit', function (event) {
                    const counsellorName = form.closest('tr')?.querySelector('.tl-name')?.textContent?.trim() || 'this counsellor';
                    if (!confirm('Send a Call to Desk request to ' + counsellorName + '?')) {
                        event.preventDefault();
                        return;
                    }
                    const noteInput = form.querySelector('input[name="note"]');
                    if (noteInput && sharedNote) noteInput.value = sharedNote.value;
                });
            });
            updateBulkButton();

            // Refresh only the current TL's own assigned counsellor call states.
            const statusUrl = @json($deskCallStatusUrl);
            const currentIds = @json($currentAssignedCounsellorIds->values());
            async function refreshDeskCallStatuses() {
                if (!statusUrl || !Array.isArray(currentIds) || currentIds.length === 0) return;
                const url = new URL(statusUrl, window.location.origin);
                currentIds.forEach(id => url.searchParams.append('counsellor_ids[]', String(id)));
                try {
                    const response = await fetch(url.toString(), {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) return;
                    const data = await response.json();
                    const statuses = data.statuses || {};
                    Object.keys(statuses).forEach(id => {
                        const badge = document.querySelector('[data-tl-desk-status="' + id + '"]');
                        if (!badge) return;
                        const item = statuses[id];
                        const state = item.state || 'none';
                        badge.textContent = item.label || 'No recent call';
                        badge.dataset.state = state;
                        badge.classList.remove('tl-desk-pending', 'tl-desk-viewed', 'tl-desk-responded', 'tl-desk-none');
                        badge.classList.add('tl-desk-' + state);
                    });
                } catch (error) {
                    // A temporary polling failure must not affect page actions.
                }
            }
            refreshDeskCallStatuses();
            window.setInterval(refreshDeskCallStatuses, 20000);
        })();
        </script>
    @endunless

    @if($isSuperAdmin)
        <div class="tl-modal-backdrop" id="saExportModal" aria-hidden="true">
            <div class="tl-modal" role="dialog" aria-modal="true" aria-labelledby="saExportModalTitle">
                <h3 id="saExportModalTitle">Download Super Admin TL Report</h3>
                <p>Export all TL portfolios, one selected TL portfolio, or one CC Team across all TLs. The academic year and reporting period are retained.</p>
                <form method="GET" action="{{ route('tl-performance.export') }}" id="saExportForm">
                    <input type="hidden" name="academic_year" value="{{ $selectedAcademicYear }}">
                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                    <input type="hidden" name="counsellor" value="{{ $selectedCounsellorId ?? '' }}">
                    <input type="hidden" name="rag" value="{{ $selectedRag }}">
                    <label class="tl-modal-option">
                        <input type="radio" name="scope" value="all_tls" checked>
                        <span><strong>All TL Portfolios</strong><small>Combined organisation-wide TL, team and counsellor report. The TL filter is intentionally ignored for this scope.</small></span>
                    </label>
                    <label class="tl-modal-option">
                        <input type="radio" name="scope" value="selected_tl">
                        <span><strong>Selected TL Portfolio</strong><small>Export the complete counsellor portfolio for one TL in the selected reporting period.</small></span>
                    </label>
                    <div class="tl-filter-field" style="margin:0 0 10px">
                        <label for="sa-export-tl">Select TL</label>
                        <select name="tl" id="sa-export-tl">
                            <option value="">Choose a TL</option>
                            @foreach($tlOptions as $tlOption)
                                <option value="{{ $tlOption['id'] }}" @selected($selectedTlId === (int) $tlOption['id'])>{{ $tlOption['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <label class="tl-modal-option">
                        <input type="radio" name="scope" value="selected_team">
                        <span><strong>Selected CC Team Across All TLs</strong><small>Show how counsellors from one CC Team are distributed across their assigned TL portfolios.</small></span>
                    </label>
                    <div class="tl-filter-field" style="margin:0">
                        <label for="sa-export-team">Select CC Team</label>
                        <select name="team" id="sa-export-team">
                            <option value="">Choose a CC Team</option>
                            @foreach($teamOptions as $team)
                                <option value="{{ $team['id'] }}" @selected($selectedTeamId === (int) $team['id'])>{{ $team['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="tl-modal-actions">
                        <button type="button" class="tl-modal-cancel" id="saCloseExportModal">Cancel</button>
                        <button type="submit" class="tl-modal-submit">Download Excel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
        (function () {
            'use strict';
            const exportModal = document.getElementById('saExportModal');
            const openExport = document.getElementById('saOpenExportModal');
            const closeExport = document.getElementById('saCloseExportModal');
            const exportForm = document.getElementById('saExportForm');
            const tlSelect = document.getElementById('sa-export-tl');
            const teamSelect = document.getElementById('sa-export-team');

            function openModal() {
                if (!exportModal) return;
                exportModal.classList.add('is-open');
                exportModal.setAttribute('aria-hidden', 'false');
            }
            function closeModal() {
                if (!exportModal) return;
                exportModal.classList.remove('is-open');
                exportModal.setAttribute('aria-hidden', 'true');
            }
            if (openExport) openExport.addEventListener('click', openModal);
            if (closeExport) closeExport.addEventListener('click', closeModal);
            if (exportModal) exportModal.addEventListener('click', event => { if (event.target === exportModal) closeModal(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape') closeModal(); });
            if (exportForm) {
                exportForm.addEventListener('submit', function (event) {
                    const scope = exportForm.querySelector('input[name="scope"]:checked')?.value || 'all_tls';
                    if (scope === 'selected_tl' && (!tlSelect || !tlSelect.value)) {
                        event.preventDefault();
                        alert('Please select a TL for the selected portfolio report.');
                    }
                    if (scope === 'selected_team' && (!teamSelect || !teamSelect.value)) {
                        event.preventDefault();
                        alert('Please select a CC Team for the team report.');
                    }
                });
            }

        })();
        </script>
    @endif
</div>
@endsection
