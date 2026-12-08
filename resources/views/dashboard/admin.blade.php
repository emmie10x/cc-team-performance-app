@extends('layouts.app')



@section('title', 'TL Dashboard')



@php

    $selectedYearRecord = $academicYears->firstWhere('id', (int) $selectedAcademicYear);

    $selectedYearName = $selectedYearRecord?->name ?? 'Latest Academic Year';



    $achievement = (float) ($achievementPercentage ?? 0);

    // Keep the summary cards aligned with the active dashboard filters.

    $teamCount = ($selectedTeam || $selectedCounsellor) ? 1 : $teams->count();

    $activeCounsellors = $selectedCounsellor

        ? 1

        : (int) ($counsellorCount ?? 0);



    $periodLabel = match (true) {

        ($isCustomDateRange ?? false) => (

            ($selectedFromDate ? \Carbon\Carbon::parse($selectedFromDate)->format('d M Y') : 'Start')

            . ' → ' .

            ($selectedToDate ? \Carbon\Carbon::parse($selectedToDate)->format('d M Y') : 'End')

        ),

        $selectedMonth === 'overall' => $selectedYearName . ' · Overall',

        !empty($selectedMonth) => \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y'),

        default => 'Current Selection',

    };



    $reportQuery = array_filter([

        'academic_year' => $selectedAcademicYear,

        'month' => $selectedMonth,

        'team' => $selectedTeam,

        'counsellor' => $selectedCounsellor,

        'from_date' => $selectedFromDate ? \Carbon\Carbon::parse($selectedFromDate)->format('Y-m-d') : null,

        'to_date' => $selectedToDate ? \Carbon\Carbon::parse($selectedToDate)->format('Y-m-d') : null,

    ], fn ($value) => $value !== null && $value !== '');



    $remainingPercent = max(100 - $achievement, 0);



    $performanceStatus = $achievement >= 110

        ? 'Over Target'

        : ($achievement >= 90

            ? 'Target Achieved'

            : ($achievement >= 60

                ? 'Approaching Target'

                : 'Behind Target'));



    $performanceStatusClass = $achievement >= 110

        ? 'over'

        : ($achievement >= 90

            ? 'green'

            : ($achievement >= 60 ? 'amber' : 'red'));



    $topPreview = collect($topCounsellors ?? [])->take(8);

    $attentionPreview = collect($atRiskCounsellors ?? [])->take(8);



    $chartValues = collect($academicYearPerformance ?? []);

    $maxChartValue = max(

        1,

        (float) ($chartValues->max('achieved') ?? 0),

        (float) ($chartValues->max('target') ?? 0)

    );

@endphp



@push('head')

<style>

    .atl-page {

        width: 100%;

        max-width: 1650px;

        margin: 0 auto;

        color: #0f172a;

    }



    .atl-header {

        display: flex;

        justify-content: space-between;

        align-items: flex-start;

        gap: 20px;

        margin-bottom: 18px;

    }



    .atl-eyebrow {

        margin-bottom: 5px;

        color: #64748b;

        font-size: 10px;

        font-weight: 750;

        letter-spacing: .09em;

        text-transform: uppercase;

    }



    .atl-title {

        margin: 0;

        color: #0f172a;

        font-size: 27px;

        line-height: 1.15;

        font-weight: 700;

        letter-spacing: -.025em;

    }



    .atl-subtitle {

        margin: 6px 0 0;

        color: #64748b;

        font-size: 12px;

    }



    .atl-role-badge {

        display: inline-flex;

        align-items: center;

        gap: 7px;

        padding: 9px 11px;

        border: 1px solid #dbe5f3;

        border-radius: 10px;

        background: #fff;

        color: #2563eb;

        font-size: 10px;

        font-weight: 750;

        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);

        white-space: nowrap;

    }



    .atl-role-dot {

        width: 7px;

        height: 7px;

        border-radius: 50%;

        background: #2563eb;

    }



    .atl-filter-card,

    .atl-card {

        border: 1px solid #e6ebf2;

        border-radius: 13px;

        background: #fff;

        box-shadow: 0 3px 14px rgba(15, 23, 42, .045);

    }



    .atl-filter-card {

        padding: 15px;

        margin-bottom: 15px;

    }



    .atl-filter-grid {

        display: grid;

        grid-template-columns: repeat(4, minmax(0, 1fr));

        gap: 12px;

    }



    .atl-filter label {

        display: block;

        margin-bottom: 6px;

        color: #64748b;

        font-size: 9px;

        font-weight: 700;

        letter-spacing: .07em;

        text-transform: uppercase;

    }



    .atl-filter select {

        width: 100%;

        min-height: 41px;

        padding: 9px 11px;

        border: 1px solid #dfe6ee;

        border-radius: 9px;

        background: #f8fafc;

        color: #0f172a;

        font: inherit;

        font-size: 11px;

        outline: none;

    }



    .atl-filter select:focus {

        border-color: #93c5fd;

        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);

        background: #fff;

    }



    .atl-filter-actions {

        display: flex;

        justify-content: flex-end;

        align-items: end;

        gap: 8px;

    }



    .atl-btn {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 41px;

        padding: 9px 13px;

        border-radius: 9px;

        text-decoration: none;

        font-size: 10px;

        font-weight: 750;

        cursor: pointer;

    }



    .atl-btn-primary {

        border: 1px solid #2563eb;

        background: #2563eb;

        color: #fff;

    }



    .atl-btn-secondary {

        border: 1px solid #dfe6ee;

        background: #fff;

        color: #475569;

    }



    .atl-context {

        display: flex;

        justify-content: space-between;

        align-items: center;

        gap: 12px;

        margin-bottom: 13px;

        color: #64748b;

        font-size: 9px;

    }



    .atl-context strong {

        color: #0f172a;

        font-size: 10px;

    }



    .atl-kpis {

        display: grid;

        grid-template-columns: repeat(4, minmax(0, 1fr));

        gap: 12px;

        margin-bottom: 15px;

    }



    .atl-kpi {

        position: relative;

        overflow: hidden;

        padding: 16px;

        border: 1px solid #e6ebf2;

        border-radius: 12px;

        background: #fff;

        box-shadow: 0 3px 14px rgba(15, 23, 42, .045);

    }



    .atl-kpi::before {

        content: "";

        position: absolute;

        inset: 0 0 auto;

        height: 3px;

        background: #2563eb;

    }



    .atl-kpi-label {

        color: #64748b;

        font-size: 9px;

        font-weight: 700;

        letter-spacing: .07em;

        text-transform: uppercase;

    }



    .atl-kpi-value {

        margin-top: 8px;

        color: #0f172a;

        font-size: 24px;

        line-height: 1.1;

        font-weight: 650;

        letter-spacing: -.02em;

    }



    .atl-kpi-note {

        margin-top: 5px;

        color: #94a3b8;

        font-size: 9px;

    }



    .atl-main-grid {

        display: grid;

        grid-template-columns: 1.18fr .82fr;

        gap: 15px;

        margin-bottom: 15px;

    }



    .atl-card {

        padding: 18px;

    }



    .atl-card-head {

        display: flex;

        align-items: flex-start;

        justify-content: space-between;

        gap: 14px;

        margin-bottom: 14px;

    }



    .atl-card-title {

        margin: 0;

        color: #0f172a;

        font-size: 13px;

        font-weight: 700;

    }



    .atl-card-subtitle {

        margin-top: 4px;

        color: #94a3b8;

        font-size: 9px;

    }



    .atl-status-pill {

        display: inline-flex;

        align-items: center;

        padding: 5px 8px;

        border-radius: 999px;

        font-size: 8px;

        font-weight: 750;

        white-space: nowrap;

    }



    .atl-status-pill.red {

        background: #fef2f2;

        color: #b91c1c;

    }



    .atl-status-pill.amber {

        background: #fffbeb;

        color: #b45309;

    }



    .atl-status-pill.green {

        background: #ecfdf3;

        color: #15803d;

    }



    .atl-status-pill.over {

        background: #ecfeff;

        color: #0f766e;

    }



    .atl-gauge-layout {

        display: grid;

        grid-template-columns: minmax(290px, 1fr) 155px;

        gap: 12px;

        align-items: center;

    }



    .atl-gauge {

        position: relative;

        width: 300px;

        max-width: 100%;

        height: 158px;

        margin: 0 auto;

    }



    .atl-gauge svg {

        display: block;

        width: 100%;

        height: 100%;

        overflow: visible;

    }



    .atl-gauge-bg {

        fill: none;

        stroke: #edf1f5;

        stroke-width: 17;

        stroke-linecap: round;

    }



    .atl-gauge-seg {

        fill: none;

        stroke-width: 17;

        stroke-linecap: round;

    }



    .atl-gauge-red { stroke: #ef4444; }

    .atl-gauge-amber { stroke: #f59e0b; }

    .atl-gauge-green { stroke: #16a34a; }

    .atl-gauge-over { stroke: #0f766e; opacity: .62; }



    .atl-gauge-needle {

        stroke: #0f172a;

        stroke-width: 3;

        stroke-linecap: round;

    }



    .atl-gauge-tail {

        stroke: #0f172a;

        stroke-width: 5;

        stroke-linecap: round;

    }



    .atl-gauge-center {

        fill: #fff;

        stroke: #0f172a;

        stroke-width: 2.5;

    }



    .atl-gauge-scale {

        fill: #94a3b8;

        font-family: inherit;

        font-size: 7px;

        font-weight: 650;

    }



    .atl-gauge-value {

        position: absolute;

        left: 50%;

        top: 79px;

        transform: translate(-50%, -50%);

        color: #0f172a;

        font-size: 22px;

        line-height: 1;

        font-weight: 700;

        letter-spacing: -.03em;

    }



    .atl-gauge-caption {

        position: absolute;

        left: 50%;

        top: 101px;

        transform: translateX(-50%);

        white-space: nowrap;

        padding: 4px 8px;

        border-radius: 999px;

        font-size: 7px;

        font-weight: 750;

        letter-spacing: .04em;

        text-transform: uppercase;

    }



    .atl-gauge-caption.red {

        background: #fef2f2;

        color: #b91c1c;

    }



    .atl-gauge-caption.amber {

        background: #fffbeb;

        color: #b45309;

    }



    .atl-gauge-caption.green {

        background: #ecfdf3;

        color: #15803d;

    }



    .atl-gauge-caption.over {

        background: #ecfeff;

        color: #0f766e;

    }



    .atl-gauge-stats {

        display: grid;

        gap: 8px;

    }



    .atl-gauge-stat {

        padding: 8px 9px;

        border: 1px solid #edf1f5;

        border-radius: 8px;

        background: #fafbfc;

    }



    .atl-gauge-stat-label {

        color: #94a3b8;

        font-size: 7px;

        font-weight: 750;

        letter-spacing: .05em;

        text-transform: uppercase;

    }



    .atl-gauge-stat-value {

        margin-top: 3px;

        color: #0f172a;

        font-size: 14px;

        font-weight: 650;

    }



    .atl-mini-grid {

        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 8px;

        margin-top: 14px;

    }



    .atl-mini {

        padding: 9px;

        border-radius: 8px;

        background: #f8fafc;

        border: 1px solid #edf1f5;

    }



    .atl-mini-label {

        color: #94a3b8;

        font-size: 7px;

        font-weight: 700;

        text-transform: uppercase;

    }



    .atl-mini-value {

        margin-top: 3px;

        color: #0f172a;

        font-size: 13px;

        font-weight: 650;

    }



    .atl-team-list {

        display: grid;

        gap: 9px;

    }



    .atl-team-row {

        padding: 10px 11px;

        border: 1px solid #edf1f5;

        border-radius: 9px;

        background: #fafbfc;

    }



    .atl-team-top {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

    }



    .atl-team-name {

        color: #0f172a;

        font-size: 10px;

        font-weight: 700;

    }



    .atl-team-percent {

        color: #0f172a;

        font-size: 10px;

        font-weight: 750;

    }



    .atl-team-meta {

        margin-top: 4px;

        color: #94a3b8;

        font-size: 8px;

    }



    .atl-bar {

        height: 5px;

        margin-top: 8px;

        overflow: hidden;

        border-radius: 999px;

        background: #e8edf3;

    }



    .atl-bar-fill {

        height: 100%;

        border-radius: inherit;

        background: linear-gradient(90deg, #2563eb, #60a5fa);

    }



    .atl-two-col {

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 15px;

        margin-bottom: 15px;

    }



    .atl-table-wrap {

        overflow-x: auto;

    }



    .atl-table {

        width: 100%;

        border-collapse: collapse;

    }



    .atl-table th {

        padding: 9px 8px;

        color: #94a3b8;

        background: #f8fafc;

        border-bottom: 1px solid #e6ebf2;

        text-align: left;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .06em;

        text-transform: uppercase;

    }



    .atl-table td {

        padding: 10px 8px;

        color: #475569;

        border-bottom: 1px solid #edf1f5;

        font-size: 9px;

    }



    .atl-table tr:last-child td {

        border-bottom: none;

    }



    .atl-name {

        color: #0f172a;

        font-weight: 650;

    }



    .atl-badge {

        display: inline-flex;

        padding: 4px 7px;

        border-radius: 999px;

        font-size: 8px;

        font-weight: 750;

    }



    .atl-badge-green {

        background: #ecfdf3;

        color: #15803d;

    }



    .atl-badge-amber {

        background: #fffbeb;

        color: #b45309;

    }



    .atl-badge-red {

        background: #fef2f2;

        color: #b91c1c;

    }



    .atl-chart {

        display: grid;

        grid-template-columns: repeat(12, minmax(0, 1fr));

        gap: 8px;

        align-items: end;

        min-height: 225px;

        padding-top: 10px;

    }



    .atl-chart-col {

        min-width: 0;

        height: 210px;

        display: flex;

        flex-direction: column;

        justify-content: end;

        gap: 5px;

    }



    .atl-bars {

        position: relative;

        height: 175px;

        display: flex;

        justify-content: center;

        align-items: end;

        gap: 3px;

    }



    .atl-chart-bar {

        width: 38%;

        min-height: 2px;

        border-radius: 4px 4px 2px 2px;

    }



    .atl-chart-target {

        background: #dbeafe;

    }



    .atl-chart-achieved {

        background: #2563eb;

    }



    .atl-chart-month {

        text-align: center;

        color: #94a3b8;

        font-size: 7px;

        font-weight: 700;

    }



    .atl-empty {

        padding: 30px 10px;

        color: #94a3b8;

        text-align: center;

        font-size: 10px;

    }



    .atl-coverage {

        display: grid;

        grid-template-columns: repeat(4, 1fr);

        gap: 9px;

    }



    .atl-coverage-item {

        padding: 10px;

        border: 1px solid #edf1f5;

        border-radius: 9px;

        background: #fafbfc;

        text-align: center;

    }



    .atl-coverage-value {

        color: #0f172a;

        font-size: 18px;

        font-weight: 700;

    }



    .atl-coverage-label {

        margin-top: 3px;

        color: #94a3b8;

        font-size: 8px;

        font-weight: 650;

    }



    .atl-date-field {

        display: none;

    }



    .atl-date-field.is-visible {

        display: block;

    }



    .atl-date-field input {

        width: 100%;

        min-height: 41px;

        padding: 9px 11px;

        border: 1px solid #dfe6ee;

        border-radius: 9px;

        background: #f8fafc;

        color: #0f172a;

        font: inherit;

        font-size: 11px;

        outline: none;

    }



    .atl-action-row {

        display: flex;

        justify-content: flex-end;

        align-items: center;

        flex-wrap: wrap;

        gap: 8px;

        margin-top: 10px;

    }



    .atl-clickable-row {

        cursor: pointer;

        transition: background .15s ease;

    }



    .atl-clickable-row:hover {

        background: #f8fbff;

    }



    .atl-clickable-row:focus-visible {

        outline: 2px solid #93c5fd;

        outline-offset: -2px;

    }



    .performance-counsellor-detail { position:fixed !important; inset:0 !important; z-index:100001 !important; display:flex !important; align-items:center !important; justify-content:center !important; padding:24px !important; background:rgba(15,23,42,.64) !important; backdrop-filter:blur(7px) !important; }

    .performance-counsellor-detail[hidden] { display:none !important; }

    .performance-counsellor-detail-dialog { width:min(760px,calc(100vw - 48px)) !important; max-height:min(760px,calc(100vh - 48px)) !important; display:flex !important; flex-direction:column !important; overflow:hidden !important; background:#fff !important; border:1px solid #e5e7eb !important; border-radius:18px !important; box-shadow:0 30px 80px rgba(15,23,42,.28) !important; }

    .performance-counsellor-detail-header { display:flex !important; align-items:flex-start !important; justify-content:space-between !important; gap:16px !important; padding:20px 22px !important; border-bottom:1px solid #edf1f5 !important; }

    .performance-counsellor-detail-person { display:flex !important; align-items:center !important; gap:12px !important; min-width:0 !important; }

    .performance-counsellor-detail-avatar { width:44px !important; height:44px !important; min-width:44px !important; display:flex !important; align-items:center !important; justify-content:center !important; border-radius:13px !important; background:#eff6ff !important; color:#2563eb !important; font-size:15px !important; font-weight:750 !important; }

    .performance-counsellor-detail-name { margin:0 !important; color:#0f172a !important; font-size:16px !important; font-weight:750 !important; }

    .performance-counsellor-detail-team { margin-top:4px !important; color:#64748b !important; font-size:9px !important; }

    .performance-counsellor-detail-close { width:36px !important; height:36px !important; display:inline-flex !important; align-items:center !important; justify-content:center !important; border:1px solid #dfe5ec !important; border-radius:10px !important; background:#fff !important; color:#64748b !important; font-size:19px !important; cursor:pointer !important; }

    .performance-counsellor-detail-body { overflow:auto !important; padding:18px 22px 22px !important; }

    .performance-counsellor-detail-performance { display:grid !important; grid-template-columns:repeat(3,minmax(0,1fr)) !important; gap:10px !important; }

    .performance-counsellor-detail-metric { padding:13px 14px !important; border-radius:12px !important; border:1px solid #e9eef4 !important; background:#fff !important; }

    .performance-counsellor-detail-metric-label { color:#94a3b8 !important; font-size:8px !important; font-weight:750 !important; text-transform:uppercase !important; letter-spacing:.06em !important; }

    .performance-counsellor-detail-metric-value { margin-top:5px !important; color:#0f172a !important; font-size:17px !important; font-weight:750 !important; }

    .performance-counsellor-detail-grid { display:grid !important; grid-template-columns:repeat(2,minmax(0,1fr)) !important; gap:12px !important; margin-top:12px !important; }

    .performance-counsellor-detail-card { padding:13px 14px !important; border:1px solid #e9eef4 !important; border-radius:12px !important; background:#fbfcfe !important; }

    .performance-counsellor-detail-card.full { grid-column:1 / -1 !important; }

    .performance-counsellor-detail-label { color:#94a3b8 !important; font-size:8px !important; font-weight:750 !important; letter-spacing:.07em !important; text-transform:uppercase !important; }

    .performance-counsellor-detail-value { margin-top:6px !important; color:#0f172a !important; font-size:11px !important; font-weight:650 !important; line-height:1.45 !important; word-break:break-word !important; }

    .performance-counsellor-detail-status { display:inline-flex !important; padding:5px 8px !important; border-radius:999px !important; font-size:8px !important; font-weight:750 !important; }

    .performance-counsellor-detail-status.active { color:#15803d !important; background:#ecfdf3 !important; border:1px solid #bbf7d0 !important; }

    .performance-counsellor-detail-status.inactive { color:#b91c1c !important; background:#fef2f2 !important; border:1px solid #fecaca !important; }

    .performance-counsellor-detail-actions { display:flex !important; flex-wrap:wrap !important; justify-content:flex-end !important; gap:9px !important; margin-top:16px !important; }

    .performance-counsellor-detail-action { min-height:34px !important; display:inline-flex !important; align-items:center !important; justify-content:center !important; padding:0 12px !important; border-radius:9px !important; font-family:inherit !important; font-size:9px !important; font-weight:700 !important; text-decoration:none !important; cursor:pointer !important; background:#fff !important; }

    .performance-counsellor-detail-action.manage { color:#2563eb !important; border:1px solid #bfdbfe !important; }

    .performance-counsellor-detail-action.activate { color:#15803d !important; border:1px solid #bbf7d0 !important; }

    .performance-counsellor-detail-action.deactivate { color:#b91c1c !important; border:1px solid #fecaca !important; }



    @media (max-width: 1200px) {

        .atl-main-grid,

        .atl-two-col {

            grid-template-columns: 1fr;

        }

        .atl-filter-grid {

            grid-template-columns: repeat(2, minmax(0, 1fr));

        }

        .atl-kpis {

            grid-template-columns: repeat(2, minmax(0, 1fr));

        }

    }



    @media (max-width: 800px) {

        .atl-gauge-layout {

            grid-template-columns: 1fr;

        }

        .atl-chart {

            gap: 5px;

        }

    }



    @media (max-width: 650px) {

        .atl-header {

            flex-direction: column;

        }

        .atl-filter-grid,

        .atl-kpis,

        .atl-mini-grid,

        .atl-coverage {

            grid-template-columns: 1fr;

        }

        .atl-chart {

            overflow-x: auto;

            grid-template-columns: repeat(12, 54px);

        }

        .performance-counsellor-detail {

            padding: 10px !important;

        }

        .performance-counsellor-detail-dialog {

            width: calc(100vw - 20px) !important;

            max-height: calc(100vh - 20px) !important;

        }

        .performance-counsellor-detail-performance,

        .performance-counsellor-detail-grid {

            grid-template-columns: 1fr !important;

        }

        .performance-counsellor-detail-card.full {

            grid-column: auto !important;

        }

    }


    /* =========================================================
       TL DASHBOARD — SUPER ADMIN VISUAL LANGUAGE
       Presentation-only overrides. Keep all existing data,
       routes, forms, calculations and JavaScript intact.
       ========================================================= */

    .atl-page {
        --atl-ink: #14213b;
        --atl-muted: #71819a;
        --atl-line: #e5ebf4;
        --atl-blue: #315efb;
        width: 100%;
        max-width: 1700px;
        margin: 0 auto;
        padding: 8px 2px 34px;
        color: var(--atl-ink);
    }

    /* Super Admin-style navy gradient banner */
    .atl-page .atl-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        min-height: 112px;
        margin: 0 0 22px;
        padding: 27px 30px;
        border: 1px solid #dce6f8;
        border-radius: 20px;
        background: linear-gradient(115deg, #14294d 0%, #1e4382 62%, #315efb 100%);
        box-shadow: 0 14px 32px rgba(26, 58, 112, .16);
    }

    .atl-page .atl-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        width: 260px;
        height: 260px;
        right: 10%;
        top: -175px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        box-shadow:
            0 0 0 28px rgba(255,255,255,.035),
            0 0 0 58px rgba(255,255,255,.025);
        pointer-events: none;
    }

    .atl-page .atl-header > div {
        position: relative;
        z-index: 1;
        width: 100%;
    }

    .atl-page .atl-title {
        margin: 0;
        color: #fff;
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 800;
        letter-spacing: -.045em;
        line-height: 1.15;
    }

    .atl-page .atl-subtitle {
        margin: 8px 0 0;
        color: rgba(235,242,255,.84);
        font-size: 13px;
        letter-spacing: .01em;
        line-height: 1.5;
    }

    /* Filters */
    .atl-page .atl-filter-card {
        padding: 18px;
        margin-bottom: 18px;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15,23,42,.04);
        transition: box-shadow .22s ease, border-color .22s ease;
    }

    .atl-page .atl-filter-card:focus-within {
        border-color: #dbe3ef;
        box-shadow: 0 8px 22px rgba(15,23,42,.06);
    }

    .atl-page .atl-filter label {
        color: #64748b;
        font-size: 10px;
        font-weight: 650;
        letter-spacing: .08em;
        margin-bottom: 7px;
    }

    .atl-page .atl-filter select,
    .atl-page .atl-date-field input {
        min-height: 40px;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        color: #17263f;
        font-size: 12px;
        font-weight: 400;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .atl-page .atl-filter select:hover,
    .atl-page .atl-date-field input:hover {
        border-color: #cbd5e1;
        background: #fff;
    }

    .atl-page .atl-filter select:focus,
    .atl-page .atl-date-field input:focus {
        border-color: #93c5fd;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,.08);
    }

    .atl-page .atl-btn {
        min-height: 40px;
        padding: 10px 14px;
        border-radius: 9px;
        font-size: 10px;
        font-weight: 700;
        transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .atl-page .atl-btn-primary {
        border: 1px solid #315efb;
        background: #315efb;
        color: #fff;
        box-shadow: 0 4px 10px rgba(49,94,251,.13);
    }

    .atl-page .atl-btn-primary:hover {
        background: #244edc;
        box-shadow: 0 7px 15px rgba(49,94,251,.18);
        transform: translateY(-1px);
    }

    .atl-page .atl-btn-secondary {
        border: 1px solid #dfe6ef;
        background: #fff;
        color: #40516b;
    }

    .atl-page .atl-btn-secondary:hover {
        border-color: #bfd0eb;
        background: #f7faff;
    }

    .atl-page .atl-context {
        margin-bottom: 13px;
        color: #8492a8;
        font-size: 9px;
    }

    .atl-page .atl-context strong {
        color: #17263f;
        font-size: 10px;
        font-weight: 700;
    }

    /* KPI cards */
    .atl-page .atl-kpis {
        gap: 14px;
        margin-bottom: 18px;
    }

    .atl-page .atl-kpi {
        min-height: 126px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15,23,42,.04);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .atl-page .atl-kpi::before {
        height: 3px;
        background: #315efb;
        opacity: .95;
    }

    .atl-page .atl-kpi::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -50px;
        top: -50px;
        border-radius: 50%;
        background: #eff6ff;
        pointer-events: none;
    }

    .atl-page .atl-kpi:hover {
        transform: translateY(-2px);
        border-color: #dbe3ef;
        box-shadow: 0 10px 28px rgba(15,23,42,.08);
    }

    .atl-page .atl-kpi-label,
    .atl-page .atl-kpi-value,
    .atl-page .atl-kpi-note {
        position: relative;
        z-index: 1;
    }

    .atl-page .atl-kpi-label {
        color: #64748b;
        font-size: 10px;
        font-weight: 650;
        letter-spacing: .08em;
    }

    .atl-page .atl-kpi-value {
        margin-top: 10px;
        color: #14213b;
        font-size: 27px;
        font-weight: 700;
        letter-spacing: -.03em;
    }

    .atl-page .atl-kpi-note {
        color: #8492a8;
        font-size: 9px;
    }

    /* Main analytics cards */
    .atl-page .atl-main-grid,
    .atl-page .atl-two-col {
        gap: 15px;
        margin-bottom: 18px;
    }

    .atl-page .atl-card {
        min-width: 0;
        padding: 19px;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15,23,42,.04);
    }

    .atl-page .atl-card-head {
        align-items: flex-start;
        margin-bottom: 15px;
        padding-bottom: 11px;
        border-bottom: 1px solid #edf1f7;
    }

    .atl-page .atl-card-title {
        color: #172744;
        font-size: 14px;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .atl-page .atl-card-subtitle {
        color: #8492a8;
        font-size: 9px;
    }

    .atl-page .atl-gauge-stat,
    .atl-page .atl-mini,
    .atl-page .atl-coverage-item {
        border: 1px solid #e5edf8;
        border-radius: 9px;
        background: #f8fafd;
    }

    .atl-page .atl-gauge-stat-label,
    .atl-page .atl-mini-label,
    .atl-page .atl-coverage-label {
        color: #8492a8;
    }

    .atl-page .atl-gauge-stat-value,
    .atl-page .atl-mini-value,
    .atl-page .atl-coverage-value {
        color: #14213b;
    }

    /* Team progress rows */
    .atl-page .atl-team-row {
        padding: 11px 12px;
        border: 1px solid #e8eef6;
        border-radius: 9px;
        background: #fbfcfe;
        transition: border-color .18s ease, background .18s ease;
    }

    .atl-page .atl-team-row:hover {
        border-color: #d3e1f7;
        background: #f7faff;
    }

    .atl-page .atl-team-name,
    .atl-page .atl-team-percent {
        color: #263750;
    }

    .atl-page .atl-team-meta {
        color: #8492a8;
    }

    .atl-page .atl-bar {
        background: #edf1f6;
    }

    .atl-page .atl-bar-fill {
        background: linear-gradient(90deg,#315efb,#76a5ff);
    }

    /* Trend chart */
    .atl-page .atl-chart-target {
        background: #dce7f7;
    }

    .atl-page .atl-chart-achieved {
        background: linear-gradient(180deg,#5b8cff 0%,#315efb 100%);
    }

    .atl-page .atl-chart-month {
        color: #8492a8;
        font-size: 8px;
    }

    /* Data tables */
    .atl-page .atl-table-wrap {
        border: 1px solid #edf1f6;
        border-radius: 10px;
        background: #fff;
    }

    .atl-page .atl-table th {
        padding: 10px 9px;
        background: #f7f9fc;
        color: #8492a8;
        font-size: 8px;
        letter-spacing: .07em;
    }

    .atl-page .atl-table td {
        padding: 11px 9px;
        border-bottom-color: #edf1f6;
        color: #53627a;
        font-size: 9px;
    }

    .atl-page .atl-name {
        color: #17263f;
        font-weight: 700;
    }

    .atl-page .atl-clickable-row:hover {
        background: #f6f9ff;
    }

    /* Counsellor detail popup */
    .performance-counsellor-detail-dialog {
        border-color: #e4ebf4 !important;
        border-radius: 16px !important;
        box-shadow: 0 24px 70px rgba(23,43,77,.22) !important;
    }

    .performance-counsellor-detail-header {
        background: #fbfcff !important;
    }

    .performance-counsellor-detail-avatar {
        background: #edf3ff !important;
        color: #315efb !important;
    }

    /* Responsive layout */
    @media (max-width: 1200px) {
        .atl-page .atl-main-grid,
        .atl-page .atl-two-col {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 800px) {
        .atl-page .atl-gauge-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 650px) {
        .atl-page {
            padding: 4px 0 24px;
        }

        .atl-page .atl-header {
            min-height: 100px;
            padding: 22px;
            border-radius: 15px;
        }

        .atl-page .atl-filter-grid,
        .atl-page .atl-kpis {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .atl-page .atl-card,
        .atl-page .atl-filter-card {
            padding: 15px;
        }

        .atl-page .atl-mini-grid,
        .atl-page .atl-coverage {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .atl-page .atl-chart {
            overflow-x: auto;
            grid-template-columns: repeat(12,54px);
        }
    }

    @media (max-width: 420px) {
        .atl-page .atl-filter-grid {
            grid-template-columns: 1fr;
        }

        .atl-page .atl-kpi {
            min-height: 112px;
            padding: 14px 12px;
        }

        .atl-page .atl-kpi-value {
            font-size: 23px;
        }
    }


    /* Header refinement requested: regular title + unboxed TL profile */
    .atl-page .atl-header {
        justify-content: space-between;
        align-items: center;
        gap: 24px;
    }

    .atl-page .atl-header-copy {
        min-width: 0;
        flex: 1 1 auto;
    }

    .atl-page .atl-title {
        font-weight: 400 !important;
        letter-spacing: -.025em;
    }

    .atl-page .atl-subtitle {
        font-weight: 400 !important;
    }

    .atl-page .atl-header-profile {
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
        min-width: 150px;
        margin-left: auto;
        padding: 4px 8px;
        border: 0;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
        color: #fff;
        text-align: center;
    }

    .atl-page .atl-header-profile-name {
        color: #fff;
        font-size: 15px;
        font-weight: 500;
        line-height: 1.35;
        overflow-wrap: anywhere;
        text-align: center;
    }

    .atl-page .atl-header-profile-role {
        margin-top: 4px;
        color: rgba(235,242,255,.82);
        font-size: 11px;
        font-weight: 400;
        line-height: 1.3;
        letter-spacing: .02em;
        text-align: center;
    }

    @media (max-width: 650px) {
        .atl-page .atl-header {
            align-items: flex-start;
            flex-direction: row;
            padding: 20px;
        }

        .atl-page .atl-header-profile {
            min-width: 92px;
            padding: 2px 0;
        }

        .atl-page .atl-header-profile-name {
            font-size: 12px;
        }

        .atl-page .atl-header-profile-role {
            font-size: 10px;
        }
    }

    @media (max-width: 420px) {
        .atl-page .atl-header {
            flex-wrap: wrap;
        }

        .atl-page .atl-header-copy {
            flex-basis: 100%;
        }

        .atl-page .atl-header-profile {
            margin-left: auto;
        }
    }


    /* =========================================================
       HEADER LAYOUT FIX — MATCH COUNSELLOR DASHBOARD REFERENCE
       Left: one-line title and subtitle.
       Right: signed-in user's name with TL centred underneath.
       ========================================================= */

    .atl-page .atl-header {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 24px !important;
        min-height: 110px !important;
        padding: 24px 36px !important;
    }

    /* Override the earlier broad ".atl-header > div { width:100% }" rule. */
    .atl-page .atl-header .atl-header-copy {
        position: relative !important;
        z-index: 2 !important;
        display: block !important;
        flex: 1 1 auto !important;
        width: auto !important;
        min-width: 0 !important;
        max-width: calc(100% - 205px) !important;
    }

    .atl-page .atl-header .atl-title {
        display: block !important;
        width: auto !important;
        max-width: 100% !important;
        margin: 0 !important;
        color: #fff !important;
        font-size: clamp(25px, 2.1vw, 30px) !important;
        font-weight: 400 !important;
        line-height: 1.2 !important;
        letter-spacing: -.025em !important;
        white-space: nowrap !important;
        overflow-wrap: normal !important;
    }

    .atl-page .atl-header .atl-subtitle {
        display: block !important;
        width: auto !important;
        max-width: 100% !important;
        margin: 8px 0 0 !important;
        color: rgba(235,242,255,.86) !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 1.45 !important;
        white-space: nowrap !important;
        overflow-wrap: normal !important;
    }

    .atl-page .atl-header .atl-header-profile {
        position: relative !important;
        z-index: 3 !important;
        display: flex !important;
        flex: 0 0 180px !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        width: 180px !important;
        min-width: 180px !important;
        max-width: 180px !important;
        margin: 0 0 0 auto !important;
        padding: 4px 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        text-align: center !important;
    }

    .atl-page .atl-header .atl-header-profile-name {
        display: block !important;
        width: 100% !important;
        margin: 0 !important;
        color: #fff !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.35 !important;
        text-align: center !important;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
    }

    .atl-page .atl-header .atl-header-profile-role {
        display: block !important;
        width: 100% !important;
        margin: 4px 0 0 !important;
        color: rgba(235,242,255,.84) !important;
        font-size: 11px !important;
        font-weight: 400 !important;
        line-height: 1.3 !important;
        text-align: center !important;
    }

    @media (max-width: 900px) {
        .atl-page .atl-header {
            gap: 16px !important;
            padding: 22px 24px !important;
        }

        .atl-page .atl-header .atl-header-copy {
            max-width: calc(100% - 155px) !important;
        }

        .atl-page .atl-header .atl-header-profile {
            flex-basis: 140px !important;
            width: 140px !important;
            min-width: 140px !important;
            max-width: 140px !important;
        }

        .atl-page .atl-header .atl-title {
            font-size: 25px !important;
        }

        .atl-page .atl-header .atl-subtitle {
            white-space: normal !important;
        }
    }

    @media (max-width: 600px) {
        .atl-page .atl-header {
            align-items: flex-start !important;
            flex-direction: column !important;
            gap: 15px !important;
            padding: 20px !important;
        }

        .atl-page .atl-header .atl-header-copy {
            width: 100% !important;
            max-width: 100% !important;
        }

        .atl-page .atl-header .atl-title {
            white-space: normal !important;
            font-size: 25px !important;
        }

        .atl-page .atl-header .atl-subtitle {
            white-space: normal !important;
        }

        .atl-page .atl-header .atl-header-profile {
            align-self: flex-end !important;
            flex: 0 0 auto !important;
            width: auto !important;
            min-width: 110px !important;
            max-width: 100% !important;
            margin: 0 !important;
        }
    }


    /* =========================================================
       TL DASHBOARD BODY — MATCH COUNSELLOR DASHBOARD REFERENCE
       Compact filter toolbar, four accented KPI cards and
       clean analytics panels. Existing markup/data/JS intact.
       ========================================================= */

    /* Compact toolbar: filters and report actions share one row
       on wide screens, like the counsellor performance date bar. */
    .atl-page .atl-filter-card {
        padding: 12px 16px;
        margin-bottom: 10px;
        border: 1px solid #dce6f3;
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(22,42,75,.045);
    }

    .atl-page .atl-filter-card form {
        display: grid;
        grid-template-columns: minmax(0,1fr) auto;
        align-items: end;
        column-gap: 12px;
        row-gap: 8px;
    }

    .atl-page .atl-filter-grid {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        align-items: end;
        gap: 10px;
        min-width: 0;
    }

    .atl-page .atl-filter label {
        margin-bottom: 5px;
        color: #61738e;
        font-size: 8px;
        font-weight: 700;
        letter-spacing: .075em;
    }

    .atl-page .atl-filter select,
    .atl-page .atl-date-field input {
        min-height: 37px;
        padding: 8px 10px;
        border: 1px solid #dce5f2;
        border-radius: 8px;
        background: #f8faff;
        color: #233653;
        font-size: 10px;
        font-weight: 400;
        box-shadow: none;
    }

    .atl-page .atl-filter select:focus,
    .atl-page .atl-date-field input:focus {
        border-color: #9bb9ef;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(49,94,251,.08);
    }

    .atl-page .atl-action-row {
        display: flex;
        align-items: end;
        justify-content: flex-end;
        flex-wrap: nowrap;
        gap: 7px;
        margin-top: 0;
        white-space: nowrap;
    }

    .atl-page .atl-btn {
        min-height: 37px;
        padding: 8px 11px;
        border-radius: 8px;
        font-size: 9px;
        font-weight: 650;
        white-space: nowrap;
    }

    .atl-page .atl-btn-primary {
        border-color: #2563eb;
        background: #2563eb;
        box-shadow: none;
    }

    .atl-page .atl-btn-primary:hover {
        background: #1d4ed8;
        box-shadow: 0 4px 10px rgba(37,99,235,.16);
        transform: translateY(-1px);
    }

    .atl-page .atl-btn-secondary {
        border-color: #dce5f2;
        color: #334967;
        background: #fff;
    }

    .atl-page .atl-context {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-height: 20px;
        margin: 0 0 9px;
        padding: 0 4px;
        color: #7b8ba3;
        font-size: 8px;
    }

    .atl-page .atl-context strong {
        color: #1c2f4c;
        font-size: 9px;
        font-weight: 650;
    }

    /* Four KPI cards: same dimensions and individual accent colours
       as the counsellor dashboard reference. */
    .atl-page .atl-kpis {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 13px;
        margin-bottom: 15px;
    }

    .atl-page .atl-kpi {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-height: 114px;
        padding: 17px 18px 15px;
        border: 1px solid #e1e8f2;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(23,43,77,.045);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .atl-page .atl-kpi::before {
        height: 3px;
        background: var(--atl-kpi-accent,#315efb);
    }

    .atl-page .atl-kpi:nth-child(1) { --atl-kpi-accent: #64748b; }
    .atl-page .atl-kpi:nth-child(2) { --atl-kpi-accent: #3568ff; }
    .atl-page .atl-kpi:nth-child(3) { --atl-kpi-accent: #059b73; }
    .atl-page .atl-kpi:nth-child(4) { --atl-kpi-accent: #f59e0b; }

    .atl-page .atl-kpi::after {
        content: "";
        position: absolute;
        z-index: -1;
        top: -44px;
        right: -44px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #eff5fc;
        opacity: .9;
        pointer-events: none;
    }

    .atl-page .atl-kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(23,43,77,.075);
    }

    .atl-page .atl-kpi-label {
        position: relative;
        z-index: 1;
        color: #60738f;
        font-size: 8px;
        font-weight: 650;
        letter-spacing: .08em;
    }

    .atl-page .atl-kpi-value {
        position: relative;
        z-index: 1;
        margin-top: 9px;
        color: #142743;
        font-size: 25px;
        line-height: 1.12;
        font-weight: 650;
        letter-spacing: -.025em;
    }

    .atl-page .atl-kpi-note {
        position: relative;
        z-index: 1;
        margin-top: 5px;
        color: #8192aa;
        font-size: 8px;
        line-height: 1.4;
    }

    /* Main analytics panels: clean, lightly bordered white cards
       with compact section headings and subtle separators. */
    .atl-page .atl-main-grid {
        display: grid;
        grid-template-columns: 1.18fr .82fr;
        gap: 15px;
        margin-bottom: 15px;
    }

    .atl-page .atl-two-col {
        gap: 15px;
        margin-bottom: 15px;
    }

    .atl-page .atl-card {
        padding: 17px 18px;
        border: 1px solid #e1e8f2;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(23,43,77,.04);
    }

    .atl-page .atl-card-head {
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #edf1f7;
    }

    .atl-page .atl-card-title {
        color: #142743;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: -.01em;
    }

    .atl-page .atl-card-subtitle {
        margin-top: 4px;
        color: #8292a9;
        font-size: 8px;
    }

    /* Gauge layout remains the same, only its visual balance is refined. */
    .atl-page .atl-gauge {
        width: 300px;
        max-width: 100%;
        height: 158px;
    }

    .atl-page .atl-gauge-value {
        color: #142743;
        font-size: 21px;
        font-weight: 700;
    }

    .atl-page .atl-gauge-stat {
        padding: 9px 10px;
        border: 1px solid #e1eaf7;
        border-radius: 9px;
        background: #f8faff;
    }

    .atl-page .atl-gauge-stat-label,
    .atl-page .atl-mini-label {
        color: #8192aa;
        font-size: 7px;
        font-weight: 700;
    }

    .atl-page .atl-gauge-stat-value,
    .atl-page .atl-mini-value {
        color: #142743;
        font-weight: 650;
    }

    .atl-page .atl-mini-grid {
        gap: 8px;
        margin-top: 12px;
    }

    .atl-page .atl-mini {
        padding: 9px 10px;
        border: 1px solid #e2eaf6;
        border-radius: 9px;
        background: #f8faff;
    }

    /* Assigned team rows and progress bars. */
    .atl-page .atl-team-list {
        gap: 8px;
    }

    .atl-page .atl-team-row {
        padding: 10px 11px;
        border: 1px solid #e6edf7;
        border-radius: 9px;
        background: #fbfcff;
    }

    .atl-page .atl-team-name,
    .atl-page .atl-team-percent {
        color: #142743;
        font-size: 9px;
    }

    .atl-page .atl-team-name { font-weight: 650; }
    .atl-page .atl-team-percent { font-weight: 700; }

    .atl-page .atl-team-meta {
        color: #8292a9;
        font-size: 7px;
    }

    .atl-page .atl-bar {
        height: 5px;
        margin-top: 7px;
        background: #eaf0f7;
    }

    .atl-page .atl-bar-fill {
        background: linear-gradient(90deg,#3568ff,#74a3ff);
    }

    /* Health and target progress summary tiles. */
    .atl-page .atl-coverage {
        gap: 8px;
    }

    .atl-page .atl-coverage-item {
        padding: 10px;
        border: 1px solid #e3ebf6;
        border-radius: 9px;
        background: #f8faff;
    }

    .atl-page .atl-coverage-value {
        color: #142743;
        font-size: 17px;
        font-weight: 700;
    }

    .atl-page .atl-coverage-label {
        color: #8192aa;
        font-size: 7px;
    }

    /* Academic year trend bars. */
    .atl-page .atl-chart {
        gap: 8px;
    }

    .atl-page .atl-chart-target { background: #dce7f7; }

    .atl-page .atl-chart-achieved {
        background: linear-gradient(180deg,#74a3ff,#3568ff);
    }

    .atl-page .atl-chart-month {
        color: #8192aa;
        font-size: 7px;
    }

    /* Table styling consistent with the same card family. */
    .atl-page .atl-table-wrap {
        overflow-x: auto;
        border: 1px solid #e7edf6;
        border-radius: 9px;
    }

    .atl-page .atl-table th {
        padding: 9px 8px;
        background: #f6f9fd;
        color: #8192aa;
        font-size: 7px;
    }

    .atl-page .atl-table td {
        padding: 10px 8px;
        color: #52647f;
        font-size: 8px;
    }

    .atl-page .atl-name {
        color: #142743;
        font-weight: 650;
    }

    .atl-page .atl-clickable-row:hover {
        background: #f5f8ff;
    }

    /* Responsive: stack toolbar controls and dashboard panels neatly. */
    @media (max-width: 1350px) {
        .atl-page .atl-filter-card form {
            grid-template-columns: 1fr;
        }

        .atl-page .atl-action-row {
            justify-content: flex-end;
            margin-top: 2px;
        }
    }

    @media (max-width: 1200px) {
        .atl-page .atl-main-grid,
        .atl-page .atl-two-col {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 800px) {
        .atl-page .atl-filter-grid {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .atl-page .atl-kpis {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .atl-page .atl-gauge-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 560px) {
        .atl-page .atl-filter-grid {
            grid-template-columns: 1fr;
        }

        .atl-page .atl-action-row {
            justify-content: stretch;
            flex-wrap: wrap;
        }

        .atl-page .atl-action-row .atl-btn {
            flex: 1 1 auto;
        }

        .atl-page .atl-context {
            align-items: flex-start;
            flex-direction: column;
            gap: 3px;
        }

        .atl-page .atl-kpis {
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 9px;
        }

        .atl-page .atl-kpi {
            min-height: 108px;
            padding: 14px 12px;
        }

        .atl-page .atl-kpi-value {
            font-size: 22px;
        }

        .atl-page .atl-card {
            padding: 14px;
        }

        .atl-page .atl-mini-grid,
        .atl-page .atl-coverage {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .atl-page .atl-chart {
            overflow-x: auto;
            grid-template-columns: repeat(12,54px);
        }
    }


    /* SPEEDOMETER: neutral half-arc, dynamic needle, clear percentage */
    .atl-page .atl-gauge-layout {
        grid-template-columns: minmax(280px,1fr) 198px;
        gap: 16px;
        align-items: center;
    }

    .atl-page .atl-gauge {
        position: relative;
        width: min(100%,350px);
        height: 218px;
        margin: 0 auto;
    }

    .atl-page .atl-gauge svg {
        display: block;
        width: 100%;
        height: 166px;
        overflow: visible;
    }

    .atl-page .atl-gauge-bg {
        fill: none;
        stroke: #e9eef4;
        stroke-width: 13;
        stroke-linecap: round;
    }

    .atl-page .atl-gauge-start-dot {
        fill: #e05252;
        stroke: #fff;
        stroke-width: 2;
    }

    .atl-page .atl-gauge-end-dot {
        fill: #d7e0ec;
        stroke: #fff;
        stroke-width: 2;
    }

    .atl-page .atl-gauge-needle {
        stroke: #26364d;
        stroke-width: 3;
        stroke-linecap: round;
    }

    .atl-page .atl-gauge-center {
        fill: #fff;
        stroke: #26364d;
        stroke-width: 3;
    }

    .atl-page .atl-gauge-scale {
        fill: #63748d;
        font-family: inherit;
        font-size: 10px;
        font-weight: 650;
    }

    .atl-page .atl-gauge-value {
        position: absolute;
        top: 169px;
        left: 50%;
        transform: translateX(-50%);
        color: #142743;
        font-size: 23px;
        line-height: 1;
        font-weight: 650;
        letter-spacing: -.025em;
        white-space: nowrap;
    }

    .atl-page .atl-gauge-value.red { color: #df3b32; }
    .atl-page .atl-gauge-value.amber { color: #bd7a15; }
    .atl-page .atl-gauge-value.green { color: #15934b; }
    .atl-page .atl-gauge-value.over { color: #0f766e; }

    .atl-page .atl-gauge-caption {
        top: 200px;
        left: 50%;
        transform: translateX(-50%);
        padding: 6px 12px;
        font-size: 8px;
        font-weight: 750;
        letter-spacing: .035em;
    }

    /* Target / achieved / remaining metric tiles */
    .atl-page .atl-gauge-stats {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .atl-page .atl-gauge-stat {
        position: relative;
        overflow: hidden;
        min-height: 66px;
        padding: 11px 13px;
        border: 1px solid #e1eaf7;
        border-radius: 11px;
        background: #f7faff;
    }

    .atl-page .atl-gauge-stat::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 3px;
        border-radius: 11px 0 0 11px;
        background: #4c8cf5;
    }

    .atl-page .atl-gauge-stat:nth-child(2) {
        border-color: #d9eee4;
        background: #f7fcf9;
    }

    .atl-page .atl-gauge-stat:nth-child(2)::before { background: #159b73; }

    .atl-page .atl-gauge-stat:nth-child(3) {
        border-color: #f1e4d1;
        background: #fffaf4;
    }

    .atl-page .atl-gauge-stat:nth-child(3)::before { background: #d28a27; }

    .atl-page .atl-gauge-stat-label {
        color: #6f829d;
        font-size: 8px;
        font-weight: 650;
    }

    .atl-page .atl-gauge-stat-value {
        margin-top: 4px;
        color: #2459b8;
        font-size: 20px;
        font-weight: 500;
        line-height: 1.1;
    }

    .atl-page .atl-gauge-stat:nth-child(2) .atl-gauge-stat-value { color: #159b73; }
    .atl-page .atl-gauge-stat:nth-child(3) .atl-gauge-stat-value { color: #b7791f; }

    /* Team Performance RAG progress rows */
    .atl-page .atl-team-list { display: grid; gap: 0; }

    .atl-page .atl-team-row {
        padding: 12px 2px 13px;
        border: 0;
        border-bottom: 1px solid #edf1f5;
        border-radius: 0;
        background: transparent;
    }

    .atl-page .atl-team-row:last-child { border-bottom: 0; }

    .atl-page .atl-team-row:hover {
        border-color: #edf1f5;
        background: #fbfcfe;
    }

    .atl-page .atl-team-name,
    .atl-page .atl-team-percent {
        color: #172b49;
        font-size: 10px;
    }

    .atl-page .atl-team-name { font-weight: 600; }
    .atl-page .atl-team-percent { font-weight: 650; }
    .atl-page .atl-team-meta { margin-top: 4px; color: #71839e; font-size: 8px; }

    .atl-page .atl-bar {
        height: 6px;
        margin-top: 8px;
        border-radius: 999px;
        background: #fde4e2;
    }

    .atl-page .atl-bar-fill {
        height: 100%;
        border-radius: inherit;
        transition: width .45s ease;
    }

    .atl-page .atl-bar-fill.rag-red { background: #e83e36; }
    .atl-page .atl-team-row.rag-red .atl-bar { background: #fde4e2; }

    .atl-page .atl-bar-fill.rag-amber { background: #d89020; }
    .atl-page .atl-team-row.rag-amber .atl-bar { background: #fbeed5; }

    .atl-page .atl-bar-fill.rag-green { background: #15934b; }
    .atl-page .atl-team-row.rag-green .atl-bar { background: #dff3e6; }

    .atl-page .atl-bar-fill.rag-neutral { background: #94a3b8; }
    .atl-page .atl-team-row.rag-neutral .atl-bar { background: #edf1f5; }

    /* Performance Health cards: colour-code the existing four bands */
    .atl-page .atl-coverage { gap: 10px; }

    .atl-page .atl-coverage-item {
        position: relative;
        overflow: hidden;
        min-height: 86px;
        padding: 13px 12px;
        border: 1px solid #e5ebf3;
        border-radius: 10px;
        background: #fafbfd;
        text-align: left;
    }

    .atl-page .atl-coverage-item::before {
        content: "";
        position: absolute;
        inset: 0 auto 0 0;
        width: 3px;
        background: #94a3b8;
    }

    .atl-page .atl-coverage-item.rag-green { border-color: #d9eee1; background: #f3fbf6; }
    .atl-page .atl-coverage-item.rag-green::before { background: #15934b; }
    .atl-page .atl-coverage-item.rag-green .atl-coverage-value { color: #15803d; }

    .atl-page .atl-coverage-item.rag-amber { border-color: #f3e6cc; background: #fffaf0; }
    .atl-page .atl-coverage-item.rag-amber::before { background: #d18a18; }
    .atl-page .atl-coverage-item.rag-amber .atl-coverage-value { color: #b77912; }

    .atl-page .atl-coverage-item.rag-red { border-color: #f5d9d7; background: #fff6f5; }
    .atl-page .atl-coverage-item.rag-red::before { background: #df3b32; }
    .atl-page .atl-coverage-item.rag-red .atl-coverage-value { color: #c53030; }

    .atl-page .atl-coverage-item.rag-neutral { border-color: #e3e8ef; background: #f7f9fc; }
    .atl-page .atl-coverage-item.rag-neutral::before { background: #94a3b8; }
    .atl-page .atl-coverage-item.rag-neutral .atl-coverage-value { color: #64748b; }

    .atl-page .atl-coverage-value {
        font-size: 20px;
        line-height: 1.1;
        font-weight: 650;
    }

    .atl-page .atl-coverage-label {
        margin-top: 6px;
        color: #718096;
        font-size: 8px;
        font-weight: 600;
    }

    @media (max-width: 800px) {
        .atl-page .atl-gauge-layout { grid-template-columns: minmax(0,1fr); }
        .atl-page .atl-gauge { width: min(100%,360px); }
        .atl-page .atl-gauge-stats { grid-template-columns: repeat(3,minmax(0,1fr)); }
    }

    @media (max-width: 560px) {
        .atl-page .atl-gauge-stats { grid-template-columns: 1fr; }
        .atl-page .atl-coverage { grid-template-columns: repeat(2,minmax(0,1fr)); }
    }


    /* COMPACT ANALYTICS LAYOUT — MATCH THE SHARED REFERENCE */

    /* Natural-height panels rather than stretching the gauge card to the team list. */
    .atl-page .atl-main-grid {
        align-items: start !important;
        grid-template-columns: 1.18fr .82fr !important;
        gap: 15px !important;
    }

    .atl-page .atl-main-grid > .atl-card {
        align-self: start !important;
        min-height: 0 !important;
    }

    /* Compact half-gauge at approximately the reference screenshot scale. */
    .atl-page .atl-gauge-layout {
        grid-template-columns: minmax(0,1fr) 198px !important;
        gap: 12px !important;
        align-items: center !important;
    }

    .atl-page .atl-gauge {
        width: 240px !important;
        max-width: 100% !important;
        height: 188px !important;
        margin: 0 auto !important;
    }

    .atl-page .atl-gauge svg {
        width: 100% !important;
        height: 126px !important;
        display: block !important;
        overflow: visible !important;
    }

    .atl-page .atl-gauge-bg { stroke-width: 11 !important; }
    .atl-page .atl-gauge-needle { stroke-width: 2.5 !important; }
    .atl-page .atl-gauge-center { stroke-width: 2.5 !important; }
    .atl-page .atl-gauge-scale { font-size: 8px !important; }

    .atl-page .atl-gauge-value {
        top: 135px !important;
        font-size: 22px !important;
        font-weight: 600 !important;
    }

    .atl-page .atl-gauge-caption {
        top: 163px !important;
        padding: 5px 11px !important;
        font-size: 7px !important;
    }

    /* Smaller target / achieved / remaining tiles */
    .atl-page .atl-gauge-stats { gap: 7px !important; }

    .atl-page .atl-gauge-stat {
        min-height: 58px !important;
        padding: 8px 11px !important;
        border-radius: 10px !important;
    }

    .atl-page .atl-gauge-stat-label { font-size: 7px !important; }

    .atl-page .atl-gauge-stat-value {
        margin-top: 3px !important;
        font-size: 17px !important;
        font-weight: 500 !important;
    }

    .atl-page .atl-mini-grid {
        gap: 7px !important;
        margin-top: 10px !important;
    }

    .atl-page .atl-mini { padding: 8px 9px !important; }
    .atl-page .atl-mini-label { font-size: 6.5px !important; }
    .atl-page .atl-mini-value { margin-top: 2px !important; font-size: 12px !important; }

    /* Compact team rows: name and achieved/target/% on one line, bar below. */
    .atl-page .atl-team-list {
        display: grid !important;
        gap: 0 !important;
    }

    .atl-page .atl-team-row {
        min-height: 52px !important;
        padding: 7px 2px 8px !important;
        border: 0 !important;
        border-bottom: 1px solid #edf1f5 !important;
        border-radius: 0 !important;
        background: transparent !important;
    }

    .atl-page .atl-team-row:last-child { border-bottom: 0 !important; }
    .atl-page .atl-team-row:hover { background: #fbfcfe !important; }

    .atl-page .atl-team-top {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 12px !important;
        min-height: 14px !important;
        line-height: 1.25 !important;
    }

    .atl-page .atl-team-name {
        color: #172b49 !important;
        font-size: 9px !important;
        font-weight: 550 !important;
        line-height: 1.25 !important;
    }

    .atl-page .atl-team-percent {
        color: #53647e !important;
        font-size: 9px !important;
        font-weight: 400 !important;
        line-height: 1.25 !important;
        text-align: right !important;
        white-space: nowrap !important;
    }

    .atl-page .atl-team-percent strong {
        color: #142743 !important;
        font-size: 9px !important;
        font-weight: 700 !important;
    }

    .atl-page .atl-team-meta { display: none !important; }

    .atl-page .atl-team-row .atl-bar {
        height: 5px !important;
        margin-top: 6px !important;
        border-radius: 999px !important;
    }

    .atl-page .atl-team-row.rag-red .atl-bar { background: #fde4e2 !important; }
    .atl-page .atl-team-row.rag-amber .atl-bar { background: #fbeed5 !important; }
    .atl-page .atl-team-row.rag-green .atl-bar { background: #dff3e6 !important; }
    .atl-page .atl-team-row.rag-neutral .atl-bar { background: #edf1f5 !important; }

    .atl-page .atl-bar-fill.rag-red { background: #e83e36 !important; }
    .atl-page .atl-bar-fill.rag-amber { background: #d89020 !important; }
    .atl-page .atl-bar-fill.rag-green { background: #15934b !important; }
    .atl-page .atl-bar-fill.rag-neutral { background: #94a3b8 !important; }

    /* Tighten card padding and heading spacing to match the reference proportions. */
    .atl-page .atl-card { padding: 16px 17px !important; }
    .atl-page .atl-card-head {
        margin-bottom: 10px !important;
        padding-bottom: 9px !important;
    }
    .atl-page .atl-card-title { font-size: 12px !important; }
    .atl-page .atl-card-subtitle { font-size: 8px !important; }

    @media (max-width: 800px) {
        .atl-page .atl-main-grid {
            align-items: stretch !important;
            grid-template-columns: 1fr !important;
        }

        .atl-page .atl-gauge-layout {
            grid-template-columns: minmax(0,1fr) 190px !important;
        }
    }

    @media (max-width: 560px) {
        .atl-page .atl-gauge-layout { grid-template-columns: 1fr !important; }
        .atl-page .atl-gauge { width: 240px !important; height: 188px !important; }
        .atl-page .atl-gauge-stats { grid-template-columns: repeat(3,minmax(0,1fr)) !important; }

        .atl-page .atl-gauge-stat {
            min-width: 0 !important;
            padding: 8px !important;
        }

        .atl-page .atl-gauge-stat-value { font-size: 15px !important; }
    }


    /* =========================================================
       TEAM PERFORMANCE PANELS — EQUAL HEIGHT + ROW DIVIDERS
       Both cards in the main analytics row share one height.
       The compact gauge layout inside the left card is preserved.
       ========================================================= */

    .atl-page .atl-main-grid {
        display: grid !important;
        grid-template-columns: 1.18fr .82fr !important;
        align-items: stretch !important;
        gap: 15px !important;
    }

    .atl-page .atl-main-grid > .atl-card {
        align-self: stretch !important;
        height: 100% !important;
        min-height: 0 !important;
    }

    /* Keep the left card's content anchored at the top while its
       outer card stretches to match Assigned Team Performance. */
    .atl-page .atl-main-grid > .atl-card:first-child {
        display: flex !important;
        flex-direction: column !important;
    }

    .atl-page .atl-main-grid > .atl-card:first-child > .atl-card-head,
    .atl-page .atl-main-grid > .atl-card:first-child > .atl-gauge-layout,
    .atl-page .atl-main-grid > .atl-card:first-child > .atl-mini-grid {
        flex: 0 0 auto !important;
    }

    /* Clear, subtle horizontal separators between each team. */
    .atl-page .atl-team-row {
        padding: 10px 2px 11px !important;
        border: 0 !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-radius: 0 !important;
        background: transparent !important;
    }

    .atl-page .atl-team-row:last-child {
        border-bottom: 0 !important;
    }

    .atl-page .atl-team-row + .atl-team-row {
        border-top: 0 !important;
    }

    .atl-page .atl-team-row:hover {
        background: #f8faff !important;
    }

    /* Keep team separators visible without changing RAG progress colours. */
    .atl-page .atl-team-row.rag-red,
    .atl-page .atl-team-row.rag-amber,
    .atl-page .atl-team-row.rag-green,
    .atl-page .atl-team-row.rag-neutral {
        border-bottom-color: #e2e8f0 !important;
    }

    @media (max-width: 1200px) {
        .atl-page .atl-main-grid {
            align-items: stretch !important;
            grid-template-columns: 1fr !important;
        }

        .atl-page .atl-main-grid > .atl-card {
            height: auto !important;
        }
    }


    /* Team names: hover emphasis only; no selected/filter state */
    .atl-page .atl-team-hover-target {
        display: inline-flex !important;
        align-items: center !important;
        width: auto !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 3px !important;
        background: transparent !important;
        color: #172b49 !important;
        font: inherit !important;
        font-size: 9px !important;
        font-weight: 600 !important;
        line-height: 1.3 !important;
        text-align: left !important;
        cursor: pointer !important;
        transition: color .16s ease, text-decoration-color .16s ease;
    }

    .atl-page .atl-team-hover-target:hover,
    .atl-page .atl-team-hover-target:focus-visible,
    .atl-page .atl-team-row.is-previewing .atl-team-hover-target {
        color: #2563eb !important;
        text-decoration: underline !important;
        text-decoration-thickness: 1px !important;
        text-underline-offset: 3px !important;
    }

    .atl-page .atl-team-hover-target:focus-visible {
        outline: 2px solid #93c5fd !important;
        outline-offset: 4px !important;
    }

    .atl-page .atl-team-row {
        position: relative !important;
    }

    .atl-page .atl-team-row.is-previewing {
        z-index: 20 !important;
        background: #f5f8ff !important;
    }

    /* Floating team details; JavaScript auto-hides this after five seconds. */
    .atl-page .atl-team-preview {
        position: absolute !important;
        z-index: 50 !important;
        top: calc(100% - 2px) !important;
        left: 0 !important;
        width: min(310px, calc(100% - 8px)) !important;
        padding: 11px 12px !important;
        border: 1px solid #dce6f4 !important;
        border-radius: 10px !important;
        background: #fff !important;
        box-shadow: 0 12px 28px rgba(20,40,70,.16) !important;
        opacity: 0 !important;
        visibility: hidden !important;
        pointer-events: none !important;
        transform: translateY(5px) !important;
        transition: opacity .16s ease, transform .16s ease, visibility .16s ease !important;
    }

    .atl-page .atl-team-preview.is-visible {
        opacity: 1 !important;
        visibility: visible !important;
        transform: translateY(0) !important;
    }

    .atl-page .atl-team-preview-heading {
        margin-bottom: 8px !important;
        color: #203754 !important;
        font-size: 9px !important;
        font-weight: 750 !important;
    }

    .atl-page .atl-team-preview-grid {
        display: grid !important;
        grid-template-columns: repeat(2,minmax(0,1fr)) !important;
        gap: 7px !important;
    }

    .atl-page .atl-team-preview-metric {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        padding: 6px 7px !important;
        border: 1px solid #edf1f6 !important;
        border-radius: 7px !important;
        background: #f8fafd !important;
    }

    .atl-page .atl-team-preview-metric span {
        color: #7c8da5 !important;
        font-size: 7px !important;
        font-weight: 600 !important;
    }

    .atl-page .atl-team-preview-metric strong {
        color: #1d3556 !important;
        font-size: 9px !important;
        font-weight: 750 !important;
    }

    .atl-page .atl-team-preview-status {
        display: inline-flex !important;
        margin-top: 8px !important;
        padding: 4px 7px !important;
        border-radius: 999px !important;
        font-size: 7px !important;
        font-weight: 750 !important;
    }

    .atl-page .atl-team-preview-status.rag-red {
        color: #b91c1c !important;
        background: #fef2f2 !important;
    }

    .atl-page .atl-team-preview-status.rag-amber {
        color: #a16207 !important;
        background: #fffbeb !important;
    }

    .atl-page .atl-team-preview-status.rag-green {
        color: #15803d !important;
        background: #ecfdf3 !important;
    }

    .atl-page .atl-team-preview-status.rag-neutral {
        color: #64748b !important;
        background: #f1f5f9 !important;
    }

    @media (max-width: 560px) {
        .atl-page .atl-team-preview {
            width: min(280px, calc(100vw - 72px)) !important;
        }
    }


    /* Dynamic RAG progress arc. The rest of the gauge remains a soft neutral track. */
    .atl-page .atl-gauge-progress {
        fill: none;
        stroke: #cbd5e1;
        stroke-width: 11;
        stroke-linecap: round;
        stroke-dasharray: 0 100;
        stroke-dashoffset: 0;
        transition:
            stroke-dasharray 900ms cubic-bezier(.2,.8,.2,1),
            stroke .25s ease;
        pointer-events: none;
    }

    .atl-page .atl-gauge-progress.red {
        stroke: #e83e36;
    }

    .atl-page .atl-gauge-progress.amber {
        stroke: #d89020;
    }

    .atl-page .atl-gauge-progress.green {
        stroke: #15934b;
    }

    .atl-page .atl-gauge-progress.over {
        stroke: #0f766e;
    }

    .atl-page .atl-gauge-progress.neutral {
        stroke: #cbd5e1;
    }


    /* =========================================================
       TEAMS / AT RISK / REMAINING / ROSTER
       Match the four larger KPI cards above: white surface,
       thin coloured top accent, pale corner circle and matching
       label/value hierarchy. Values and Blade logic unchanged.
       ========================================================= */

    .atl-page .atl-mini-grid {
        display: grid !important;
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 9px !important;
        margin-top: 12px !important;
    }

    .atl-page .atl-mini {
        position: relative !important;
        isolation: isolate !important;
        overflow: hidden !important;
        min-width: 0 !important;
        min-height: 78px !important;
        padding: 12px 13px !important;
        border: 1px solid #e1e8f2 !important;
        border-radius: 12px !important;
        background: #fff !important;
        box-shadow: 0 3px 12px rgba(23,43,77,.045) !important;
        transition: transform .18s ease, box-shadow .18s ease !important;
    }

    .atl-page .atl-mini::before {
        content: "" !important;
        position: absolute !important;
        z-index: 0 !important;
        inset: 0 0 auto 0 !important;
        height: 3px !important;
        border-radius: 12px 12px 0 0 !important;
        background: var(--atl-mini-accent, #64748b) !important;
    }

    .atl-page .atl-mini::after {
        content: "" !important;
        position: absolute !important;
        z-index: 0 !important;
        top: -34px !important;
        right: -34px !important;
        width: 76px !important;
        height: 76px !important;
        border-radius: 50% !important;
        background: #eff5fc !important;
        opacity: .95 !important;
        pointer-events: none !important;
    }

    .atl-page .atl-mini:nth-child(1) {
        --atl-mini-accent: #64748b;
    }

    .atl-page .atl-mini:nth-child(2) {
        --atl-mini-accent: #e05252;
    }

    .atl-page .atl-mini:nth-child(3) {
        --atl-mini-accent: #f59e0b;
    }

    .atl-page .atl-mini:nth-child(4) {
        --atl-mini-accent: #3568ff;
    }

    .atl-page .atl-mini:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 7px 17px rgba(23,43,77,.075) !important;
    }

    .atl-page .atl-mini-label {
        position: relative !important;
        z-index: 1 !important;
        color: #647895 !important;
        font-size: 8px !important;
        font-weight: 650 !important;
        line-height: 1.25 !important;
        letter-spacing: .065em !important;
        text-transform: uppercase !important;
    }

    .atl-page .atl-mini-value {
        position: relative !important;
        z-index: 1 !important;
        margin-top: 7px !important;
        color: #142743 !important;
        font-size: 18px !important;
        font-weight: 650 !important;
        line-height: 1.1 !important;
        letter-spacing: -.02em !important;
    }

    @media (max-width: 560px) {
        .atl-page .atl-mini-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .atl-page .atl-mini {
            min-height: 74px !important;
            padding: 11px 12px !important;
        }

        .atl-page .atl-mini-value {
            font-size: 17px !important;
        }
    }


    /* =========================================================
       PERFORMANCE HEALTH — KPI CARD STYLE WITH RAG TOP ACCENTS
       Same visual language as the four upper KPI cards:
       white card, thin top line, pale corner decoration.
       ========================================================= */

    .atl-page .atl-coverage {
        display: grid !important;
        grid-template-columns: repeat(4,minmax(0,1fr)) !important;
        gap: 9px !important;
    }

    .atl-page .atl-coverage-item {
        position: relative !important;
        isolation: isolate !important;
        overflow: hidden !important;
        min-width: 0 !important;
        min-height: 88px !important;
        padding: 13px 13px 12px !important;
        border: 1px solid #e1e8f2 !important;
        border-radius: 12px !important;
        background: #fff !important;
        box-shadow: 0 3px 12px rgba(23,43,77,.045) !important;
        text-align: left !important;
        transition: transform .18s ease, box-shadow .18s ease !important;
    }

    .atl-page .atl-coverage-item::before {
        content: "" !important;
        position: absolute !important;
        z-index: 0 !important;
        inset: 0 0 auto 0 !important;
        width: 100% !important;
        height: 3px !important;
        background: var(--atl-health-accent,#94a3b8) !important;
    }

    .atl-page .atl-coverage-item::after {
        content: "" !important;
        position: absolute !important;
        z-index: 0 !important;
        top: -34px !important;
        right: -34px !important;
        width: 78px !important;
        height: 78px !important;
        border-radius: 50% !important;
        background: #eff5fc !important;
        opacity: .95 !important;
        pointer-events: none !important;
    }

    .atl-page .atl-coverage-item.rag-green {
        --atl-health-accent: #159b63;
        border-color: #e1eae5 !important;
        background: #fff !important;
    }

    .atl-page .atl-coverage-item.rag-amber {
        --atl-health-accent: #e09519;
        border-color: #eee7da !important;
        background: #fff !important;
    }

    .atl-page .atl-coverage-item.rag-red {
        --atl-health-accent: #e05252;
        border-color: #f0e2e2 !important;
        background: #fff !important;
    }

    .atl-page .atl-coverage-item.rag-neutral {
        --atl-health-accent: #94a3b8;
        border-color: #e1e8f2 !important;
        background: #fff !important;
    }

    .atl-page .atl-coverage-item:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 7px 17px rgba(23,43,77,.075) !important;
    }

    .atl-page .atl-coverage-value,
    .atl-page .atl-coverage-label {
        position: relative !important;
        z-index: 1 !important;
    }

    .atl-page .atl-coverage-value {
        color: #142743 !important;
        font-size: 21px !important;
        line-height: 1.1 !important;
        font-weight: 650 !important;
    }

    .atl-page .atl-coverage-label {
        margin-top: 7px !important;
        color: #71839e !important;
        font-size: 8px !important;
        font-weight: 600 !important;
        line-height: 1.35 !important;
    }

    /* =========================================================
       TARGET PROGRESS — UPPER KPI CARD VISUAL STYLE
       Slim blue progress line and two compact KPI-style cards.
       ========================================================= */

    .atl-page .atl-target-progress {
        padding-top: 2px;
    }

    .atl-page .atl-target-progress-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 8px;
    }

    .atl-page .atl-target-progress-heading span {
        color: #647895;
        font-size: 9px;
        font-weight: 650;
    }

    .atl-page .atl-target-progress-heading strong {
        color: #142743;
        font-size: 13px;
        font-weight: 700;
    }

    /* Thin blue line, like the upper dashboard accents. */
    .atl-page .atl-target-progress-track {
        width: 100%;
        height: 4px;
        margin-top: 0;
        overflow: hidden;
        border-radius: 999px;
        background: #e8eef7;
    }

    .atl-page .atl-target-progress-fill {
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg,#3568ff 0%,#74a3ff 100%);
        transition: width .35s ease;
    }

    .atl-page .atl-target-progress-metrics {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 9px;
        margin-top: 11px;
    }

    .atl-page .atl-target-progress-metric {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-width: 0;
        min-height: 70px;
        padding: 11px 12px;
        border: 1px solid #e1e8f2;
        border-radius: 11px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(23,43,77,.04);
    }

    .atl-page .atl-target-progress-metric::before {
        content: "";
        position: absolute;
        z-index: 0;
        inset: 0 0 auto 0;
        height: 3px;
        background: var(--atl-target-accent,#3568ff);
    }

    .atl-page .atl-target-progress-metric::after {
        content: "";
        position: absolute;
        z-index: 0;
        top: -31px;
        right: -31px;
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #eff5fc;
        pointer-events: none;
    }

    .atl-page .atl-target-progress-metric.remaining {
        --atl-target-accent: #e09519;
    }

    .atl-page .atl-target-progress-metric.target {
        --atl-target-accent: #3568ff;
    }

    .atl-page .atl-target-progress-metric-label,
    .atl-page .atl-target-progress-metric-value {
        position: relative;
        z-index: 1;
    }

    .atl-page .atl-target-progress-metric-label {
        color: #71839e;
        font-size: 7px;
        font-weight: 650;
        letter-spacing: .045em;
        line-height: 1.35;
        text-transform: uppercase;
    }

    .atl-page .atl-target-progress-metric-value {
        margin-top: 6px;
        color: #142743;
        font-size: 19px;
        font-weight: 650;
        line-height: 1.1;
    }

    @media (max-width: 800px) {
        .atl-page .atl-coverage {
            grid-template-columns: repeat(2,minmax(0,1fr)) !important;
        }
    }

    @media (max-width: 560px) {
        .atl-page .atl-target-progress-metrics {
            grid-template-columns: 1fr;
        }
    }


/* SIMPLE PERFORMANCE HEALTH + TARGET PROGRESS */
.atl-page .atl-coverage {
    display: grid !important;
    grid-template-columns: repeat(4,minmax(0,1fr)) !important;
    gap: 10px !important;
}
.atl-page .atl-coverage-item {
    position: relative !important;
    isolation: auto !important;
    overflow: visible !important;
    min-width: 0 !important;
    min-height: 78px !important;
    padding: 12px 13px !important;
    border: 1px solid #e5eaf1 !important;
    border-left: 3px solid #94a3b8 !important;
    border-radius: 9px !important;
    background: #fff !important;
    box-shadow: none !important;
    text-align: left !important;
    transition: border-color .15s ease, background .15s ease !important;
}
.atl-page .atl-coverage-item::before,
.atl-page .atl-coverage-item::after {
    content: none !important;
    display: none !important;
}
.atl-page .atl-coverage-item.rag-green {
    border-color: #e5eaf1 !important;
    border-left-color: #159b63 !important;
    background: #fff !important;
}
.atl-page .atl-coverage-item.rag-amber {
    border-color: #e5eaf1 !important;
    border-left-color: #df9419 !important;
    background: #fff !important;
}
.atl-page .atl-coverage-item.rag-red {
    border-color: #e5eaf1 !important;
    border-left-color: #e05252 !important;
    background: #fff !important;
}
.atl-page .atl-coverage-item.rag-neutral {
    border-color: #e5eaf1 !important;
    border-left-color: #94a3b8 !important;
    background: #fff !important;
}
.atl-page .atl-coverage-item:hover {
    transform: none !important;
    box-shadow: none !important;
    background: #fafbfd !important;
}
.atl-page .atl-coverage-value,
.atl-page .atl-coverage-label {
    position: static !important;
    z-index: auto !important;
}
.atl-page .atl-coverage-value {
    margin: 0 !important;
    color: #172b49 !important;
    font-size: 21px !important;
    line-height: 1.15 !important;
    font-weight: 650 !important;
}
.atl-page .atl-coverage-item.rag-green .atl-coverage-value { color: #15803d !important; }
.atl-page .atl-coverage-item.rag-amber .atl-coverage-value { color: #b77912 !important; }
.atl-page .atl-coverage-item.rag-red .atl-coverage-value { color: #d93636 !important; }
.atl-page .atl-coverage-item.rag-neutral .atl-coverage-value { color: #64748b !important; }
.atl-page .atl-coverage-label {
    margin-top: 6px !important;
    color: #718096 !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    line-height: 1.35 !important;
}

/* Target Progress: thin blue line and plain metric cards */
.atl-page .atl-target-progress { padding-top: 2px !important; }
.atl-page .atl-target-progress-heading { margin-bottom: 7px !important; }
.atl-page .atl-target-progress-heading span {
    color: #718096 !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.atl-page .atl-target-progress-heading strong {
    color: #172b49 !important;
    font-size: 12px !important;
    font-weight: 650 !important;
}
.atl-page .atl-target-progress-track {
    height: 4px !important;
    border-radius: 999px !important;
    background: #e8edf4 !important;
}
.atl-page .atl-target-progress-fill {
    height: 100% !important;
    border-radius: 999px !important;
    background: #477df4 !important;
}
.atl-page .atl-target-progress-metrics {
    display: grid !important;
    grid-template-columns: repeat(2,minmax(0,1fr)) !important;
    gap: 9px !important;
    margin-top: 10px !important;
}
.atl-page .atl-target-progress-metric {
    position: relative !important;
    isolation: auto !important;
    overflow: visible !important;
    min-width: 0 !important;
    min-height: 62px !important;
    padding: 10px 11px !important;
    border: 1px solid #e5eaf1 !important;
    border-radius: 9px !important;
    background: #fff !important;
    box-shadow: none !important;
}
.atl-page .atl-target-progress-metric::before,
.atl-page .atl-target-progress-metric::after {
    content: none !important;
    display: none !important;
}
.atl-page .atl-target-progress-metric.remaining,
.atl-page .atl-target-progress-metric.target {
    border-color: #e5eaf1 !important;
}
.atl-page .atl-target-progress-metric-label,
.atl-page .atl-target-progress-metric-value {
    position: static !important;
    z-index: auto !important;
}
.atl-page .atl-target-progress-metric-label {
    color: #718096 !important;
    font-size: 7px !important;
    font-weight: 550 !important;
    letter-spacing: .035em !important;
    line-height: 1.35 !important;
    text-transform: uppercase !important;
}
.atl-page .atl-target-progress-metric-value {
    margin-top: 5px !important;
    color: #172b49 !important;
    font-size: 18px !important;
    font-weight: 650 !important;
    line-height: 1.1 !important;
}
@media (max-width: 800px) {
    .atl-page .atl-coverage { grid-template-columns: repeat(2,minmax(0,1fr)) !important; }
}
@media (max-width: 560px) {
    .atl-page .atl-target-progress-metrics { grid-template-columns: 1fr !important; }
}


    /* Performance Health: move RAG colour from the side to the top edge.
       Keep cards simple: no corner decoration, no shadows, no side stripe. */
    .atl-page .atl-coverage-item {
        border: 1px solid #e5eaf1 !important;
        border-top: 3px solid #94a3b8 !important;
        border-left: 1px solid #e5eaf1 !important;
        border-radius: 9px !important;
        background: #fff !important;
        box-shadow: none !important;
        padding-top: 10px !important;
    }

    .atl-page .atl-coverage-item.rag-green {
        border-top-color: #159b63 !important;
    }

    .atl-page .atl-coverage-item.rag-amber {
        border-top-color: #df9419 !important;
    }

    .atl-page .atl-coverage-item.rag-red {
        border-top-color: #e05252 !important;
    }

    .atl-page .atl-coverage-item.rag-neutral {
        border-top-color: #94a3b8 !important;
    }


    /* =========================================================
       TOP COUNSELLORS + ATTENTION REQUIRED
       RAG-tinted card surfaces and soft shadows that fade into
       white. Tables remain compact, readable and interactive.
       ========================================================= */

    .atl-page .atl-two-col > .atl-card {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        border: 1px solid #e5ebf2;
        border-radius: 15px;
        background-color: #fff;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    /* Positive / high-performing card: soft green wash fading to white. */
    .atl-page .atl-two-col > .atl-card:first-child {
        background:
            linear-gradient(118deg,
                rgba(220, 252, 231, .62) 0%,
                rgba(240, 253, 244, .34) 24%,
                rgba(255, 255, 255, .98) 58%,
                #fff 100%);
        border-color: #dceee3;
        box-shadow:
            0 8px 18px rgba(22, 163, 74, .045),
            0 18px 34px rgba(22, 163, 74, .035);
    }

    /* Attention / at-risk card: soft red wash fading to white. */
    .atl-page .atl-two-col > .atl-card:last-child {
        background:
            linear-gradient(118deg,
                rgba(254, 226, 226, .70) 0%,
                rgba(255, 245, 245, .42) 24%,
                rgba(255, 255, 255, .98) 58%,
                #fff 100%);
        border-color: #f1dddd;
        box-shadow:
            0 8px 18px rgba(220, 38, 38, .045),
            0 18px 34px rgba(220, 38, 38, .035);
    }

    .atl-page .atl-two-col > .atl-card:hover {
        transform: translateY(-1px);
    }

    .atl-page .atl-two-col > .atl-card:first-child:hover {
        box-shadow:
            0 10px 22px rgba(22, 163, 74, .065),
            0 20px 38px rgba(22, 163, 74, .045);
    }

    .atl-page .atl-two-col > .atl-card:last-child:hover {
        box-shadow:
            0 10px 22px rgba(220, 38, 38, .065),
            0 20px 38px rgba(220, 38, 38, .045);
    }

    /* Header area: slightly stronger hierarchy and a coloured hairline. */
    .atl-page .atl-two-col > .atl-card .atl-card-head {
        position: relative;
        align-items: center;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid rgba(226, 232, 240, .88);
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-card-head::after,
    .atl-page .atl-two-col > .atl-card:last-child .atl-card-head::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -1px;
        width: 64px;
        height: 2px;
        border-radius: 999px;
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-card-head::after {
        background: #22a06b;
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-card-head::after {
        background: #e05252;
    }

    .atl-page .atl-two-col > .atl-card .atl-card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #142743;
        font-size: 13px;
        font-weight: 750;
        letter-spacing: -.015em;
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-card-title::before {
        content: "★";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 23px;
        height: 23px;
        border-radius: 7px;
        background: #e7f7ed;
        color: #18834c;
        font-size: 11px;
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-card-title::before {
        content: "!";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 23px;
        height: 23px;
        border-radius: 7px;
        background: #fff0ef;
        color: #d93636;
        font-size: 12px;
        font-weight: 800;
    }

    .atl-page .atl-two-col > .atl-card .atl-card-subtitle {
        margin-top: 4px;
        color: #718096;
        font-size: 8px;
    }

    .atl-page .atl-insight-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex: 0 0 auto;
        padding: 6px 9px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 7px;
        font-weight: 800;
        letter-spacing: .055em;
        white-space: nowrap;
    }

    .atl-page .atl-insight-tag-top {
        border-color: #ccebd7;
        background: rgba(236, 253, 243, .92);
        color: #187748;
    }

    .atl-page .atl-insight-tag-top::before {
        content: "";
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #22a06b;
    }

    /* Existing "at risk" count becomes a clearer action-oriented pill. */
    .atl-page .atl-two-col > .atl-card:last-child .atl-status-pill.red {
        padding: 6px 10px;
        border: 1px solid #f5d3d1;
        border-radius: 999px;
        background: rgba(255, 241, 240, .95);
        color: #c53030;
        font-size: 8px;
        font-weight: 750;
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-status-pill.red::before {
        content: "";
        display: inline-block;
        width: 5px;
        height: 5px;
        margin-right: 5px;
        border-radius: 50%;
        background: #e05252;
        vertical-align: 1px;
    }

    /* Table wrapper and headings. */
    .atl-page .atl-two-col > .atl-card .atl-table-wrap {
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, .92);
        border-radius: 10px;
        background: rgba(255, 255, 255, .90);
    }

    .atl-page .atl-two-col > .atl-card .atl-table {
        border-collapse: separate;
        border-spacing: 0;
    }

    .atl-page .atl-two-col > .atl-card .atl-table th {
        padding: 10px 9px;
        border-bottom: 1px solid #e8edf3;
        color: #718096;
        font-size: 7px;
        font-weight: 800;
        letter-spacing: .075em;
        background: rgba(248, 250, 252, .96);
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-table th {
        background: #f3faf5;
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-table th {
        background: #fff6f5;
    }

    .atl-page .atl-two-col > .atl-card .atl-table td {
        padding: 10px 9px;
        border-bottom: 1px solid #edf1f5;
        color: #4b5f7a;
        font-size: 8px;
        transition: background .14s ease;
    }

    .atl-page .atl-two-col > .atl-card .atl-table tr:last-child td {
        border-bottom: 0;
    }

    /* Gentle green/red row tint fades out to white; click behaviour is preserved. */
    .atl-page .atl-two-col > .atl-card:first-child .atl-clickable-row {
        background: linear-gradient(90deg, rgba(236, 253, 243, .30), rgba(255,255,255,.96) 72%);
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-clickable-row {
        background: linear-gradient(90deg, rgba(254, 242, 242, .40), rgba(255,255,255,.96) 72%);
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-clickable-row:hover {
        background: linear-gradient(90deg, rgba(220, 252, 231, .70), #fff 82%);
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-clickable-row:hover {
        background: linear-gradient(90deg, rgba(254, 226, 226, .72), #fff 82%);
    }

    .atl-page .atl-two-col > .atl-card .atl-name {
        color: #1b304e;
        font-weight: 700;
    }

    /* Rank cell in Top Counsellors: compact neutral/green rank marker. */
    .atl-page .atl-two-col > .atl-card:first-child .atl-table tbody tr td:first-child {
        width: 44px;
        color: #248153;
        font-size: 7px;
        font-weight: 800;
    }

    /* RAG achievement pills remain aligned with the same 60/90 thresholds. */
    .atl-page .atl-two-col > .atl-card:first-child .atl-badge-green {
        border: 1px solid #cdebd7;
        background: #ecfdf3;
        color: #187748;
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-badge-amber {
        border: 1px solid #f2dfb9;
        background: #fffbeb;
        color: #a16207;
    }

    .atl-page .atl-two-col > .atl-card:first-child .atl-badge-red {
        border: 1px solid #f3d1cf;
        background: #fff1f0;
        color: #c53030;
    }

    .atl-page .atl-two-col > .atl-card:last-child .atl-badge-red {
        border: 1px solid #f3d1cf;
        background: #fff1f0;
        color: #c53030;
    }

    @media (max-width: 700px) {
        .atl-page .atl-two-col > .atl-card {
            padding: 13px !important;
        }

        .atl-page .atl-two-col > .atl-card .atl-card-head {
            align-items: flex-start;
        }

        .atl-page .atl-insight-tag {
            padding: 5px 7px;
            font-size: 6px;
        }

        .atl-page .atl-two-col > .atl-card .atl-table th,
        .atl-page .atl-two-col > .atl-card .atl-table td {
            padding: 8px 7px;
        }
    }


    /* =========================================================
       COUNSELLOR DETAIL POPUP — CC PERFORMANCE BRAND THEME
       ========================================================= */

    .performance-counsellor-detail {
        background: rgba(13, 29, 54, .62) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        padding: 22px !important;
    }

    .performance-counsellor-detail-dialog {
        width: min(800px, calc(100vw - 44px)) !important;
        max-height: min(790px, calc(100vh - 44px)) !important;
        border: 1px solid #dce7f5 !important;
        border-radius: 18px !important;
        background: #fff !important;
        box-shadow: 0 28px 80px rgba(17, 42, 82, .30) !important;
    }

    .performance-counsellor-detail-header {
        position: relative !important;
        overflow: hidden !important;
        align-items: center !important;
        padding: 19px 22px !important;
        border-bottom: 0 !important;
        background: linear-gradient(112deg, #172d50 0%, #214a87 65%, #315efb 100%) !important;
    }

    .performance-counsellor-detail-header::after {
        content: "" !important;
        position: absolute !important;
        width: 190px !important;
        height: 190px !important;
        top: -130px !important;
        right: 80px !important;
        border: 1px solid rgba(255,255,255,.13) !important;
        border-radius: 50% !important;
        box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 46px rgba(255,255,255,.025) !important;
        pointer-events: none !important;
    }

    .performance-counsellor-detail-person {
        position: relative !important;
        z-index: 1 !important;
        align-items: center !important;
        gap: 13px !important;
    }

    .performance-counsellor-detail-avatar {
        width: 48px !important;
        height: 48px !important;
        min-width: 48px !important;
        border: 1px solid rgba(255,255,255,.58) !important;
        border-radius: 14px !important;
        background: rgba(255,255,255,.96) !important;
        color: #315efb !important;
        font-size: 14px !important;
        font-weight: 800 !important;
        box-shadow: 0 5px 14px rgba(10,25,50,.16) !important;
    }

    .performance-counsellor-detail-identity {
        min-width: 0 !important;
    }

    .performance-counsellor-detail-overline {
        margin-bottom: 4px !important;
        color: #bfd2f4 !important;
        font-size: 7px !important;
        font-weight: 800 !important;
        letter-spacing: .12em !important;
    }

    .performance-counsellor-detail-name {
        color: #fff !important;
        font-size: 17px !important;
        font-weight: 750 !important;
        letter-spacing: -.02em !important;
    }

    .performance-counsellor-detail-team {
        display: inline-flex !important;
        align-items: center !important;
        margin-top: 5px !important;
        padding: 4px 8px !important;
        border: 1px solid rgba(219,234,254,.24) !important;
        border-radius: 999px !important;
        background: rgba(255,255,255,.10) !important;
        color: #e4edfb !important;
        font-size: 8px !important;
        font-weight: 600 !important;
    }

    .performance-counsellor-detail-close {
        position: relative !important;
        z-index: 2 !important;
        width: 34px !important;
        height: 34px !important;
        min-width: 34px !important;
        border: 1px solid rgba(255,255,255,.35) !important;
        border-radius: 10px !important;
        background: rgba(255,255,255,.12) !important;
        color: #fff !important;
        font-size: 19px !important;
        transition: background .16s ease, transform .16s ease !important;
    }

    .performance-counsellor-detail-close:hover {
        background: rgba(255,255,255,.23) !important;
        transform: translateY(-1px) !important;
    }

    .performance-counsellor-detail-body {
        padding: 18px 22px 20px !important;
        background: linear-gradient(180deg,#f8faff 0%,#fff 46%) !important;
    }

    .performance-counsellor-detail-performance {
        gap: 10px !important;
    }

    .performance-counsellor-detail-metric {
        position: relative !important;
        overflow: hidden !important;
        min-height: 94px !important;
        padding: 13px 14px !important;
        border: 1px solid #e4ebf5 !important;
        border-radius: 12px !important;
        background: #fff !important;
        box-shadow: 0 3px 10px rgba(23,43,77,.035) !important;
    }

    .performance-counsellor-detail-metric::before {
        content: "" !important;
        position: absolute !important;
        inset: 0 0 auto 0 !important;
        height: 3px !important;
        background: #3978ee !important;
    }

    .performance-counsellor-detail-metric.metric-target {
        background: linear-gradient(135deg,#f1f6ff 0%,#fff 75%) !important;
        border-color: #dce8fb !important;
    }

    .performance-counsellor-detail-metric.metric-target::before {
        background: #3978ee !important;
    }

    .performance-counsellor-detail-metric.metric-achieved {
        background: linear-gradient(135deg,#effbf4 0%,#fff 75%) !important;
        border-color: #d9efe2 !important;
    }

    .performance-counsellor-detail-metric.metric-achieved::before {
        background: #159b63 !important;
    }

    .performance-counsellor-detail-metric.metric-achievement {
        background: linear-gradient(135deg,#fff6f5 0%,#fff 75%) !important;
        border-color: #f1dfde !important;
    }

    .performance-counsellor-detail-metric.metric-achievement::before {
        background: #e05252 !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-amber {
        background: linear-gradient(135deg,#fff9ed 0%,#fff 75%) !important;
        border-color: #f2e5cd !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-amber::before {
        background: #df9419 !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-green {
        background: linear-gradient(135deg,#effbf4 0%,#fff 75%) !important;
        border-color: #d9efe2 !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-green::before {
        background: #159b63 !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-over {
        background: linear-gradient(135deg,#edfafa 0%,#fff 75%) !important;
        border-color: #d4eeee !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-over::before {
        background: #0f8b8d !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-neutral {
        background: linear-gradient(135deg,#f4f6f9 0%,#fff 75%) !important;
        border-color: #e4e9f0 !important;
    }

    .performance-counsellor-detail-metric.metric-achievement.rag-neutral::before {
        background: #94a3b8 !important;
    }

    .performance-counsellor-detail-metric-label {
        color: #8192aa !important;
        font-size: 7px !important;
        font-weight: 800 !important;
        letter-spacing: .075em !important;
    }

    .performance-counsellor-detail-metric-value {
        margin-top: 7px !important;
        color: #172b49 !important;
        font-size: 22px !important;
        font-weight: 750 !important;
        letter-spacing: -.025em !important;
        line-height: 1.1 !important;
    }

    .metric-achieved .performance-counsellor-detail-metric-value {
        color: #128253 !important;
    }

    .metric-achievement.rag-red .performance-counsellor-detail-metric-value {
        color: #d93636 !important;
    }

    .metric-achievement.rag-amber .performance-counsellor-detail-metric-value {
        color: #b77912 !important;
    }

    .metric-achievement.rag-green .performance-counsellor-detail-metric-value {
        color: #15803d !important;
    }

    .metric-achievement.rag-over .performance-counsellor-detail-metric-value {
        color: #0f766e !important;
    }

    .performance-counsellor-detail-metric-note {
        margin-top: 5px !important;
        color: #8a9ab0 !important;
        font-size: 7px !important;
    }

    .performance-counsellor-detail-rag {
        display: inline-flex !important;
        margin-top: 7px !important;
        padding: 4px 7px !important;
        border-radius: 999px !important;
        font-size: 7px !important;
        font-weight: 750 !important;
        line-height: 1.2 !important;
    }

    .performance-counsellor-detail-rag.rag-red {
        color: #b91c1c !important;
        background: #fef2f2 !important;
    }

    .performance-counsellor-detail-rag.rag-amber {
        color: #a16207 !important;
        background: #fffbeb !important;
    }

    .performance-counsellor-detail-rag.rag-green {
        color: #15803d !important;
        background: #ecfdf3 !important;
    }

    .performance-counsellor-detail-rag.rag-over {
        color: #0f766e !important;
        background: #e8f8f8 !important;
    }

    .performance-counsellor-detail-rag.rag-neutral {
        color: #64748b !important;
        background: #f1f5f9 !important;
    }

    .performance-counsellor-detail-progress {
        height: 4px !important;
        margin-top: 7px !important;
        overflow: hidden !important;
        border-radius: 999px !important;
        background: rgba(148,163,184,.18) !important;
    }

    .performance-counsellor-detail-progress-fill {
        width: 0;
        height: 100% !important;
        border-radius: inherit !important;
        background: #e05252 !important;
        transition: width .35s ease, background .2s ease !important;
    }

    .metric-achievement.rag-amber .performance-counsellor-detail-progress-fill {
        background: #df9419 !important;
    }

    .metric-achievement.rag-green .performance-counsellor-detail-progress-fill {
        background: #159b63 !important;
    }

    .metric-achievement.rag-over .performance-counsellor-detail-progress-fill {
        background: #0f8b8d !important;
    }

    .performance-counsellor-detail-grid {
        gap: 10px !important;
        margin-top: 12px !important;
    }

    .performance-counsellor-detail-card {
        padding: 12px 14px !important;
        border: 1px solid #e5ebf4 !important;
        border-radius: 10px !important;
        background: #fff !important;
        box-shadow: 0 2px 8px rgba(23,43,77,.025) !important;
    }

    .performance-counsellor-detail-label {
        color: #8192aa !important;
        font-size: 7px !important;
        letter-spacing: .075em !important;
    }

    .performance-counsellor-detail-value {
        color: #203754 !important;
        font-size: 10px !important;
        font-weight: 650 !important;
    }

    .performance-counsellor-detail-status.active {
        color: #15803d !important;
        border: 1px solid #cdebd7 !important;
        background: #effbf4 !important;
    }

    .performance-counsellor-detail-status.inactive {
        color: #b91c1c !important;
        border: 1px solid #f2d3d1 !important;
        background: #fff3f2 !important;
    }

    .performance-counsellor-detail-actions {
        margin-top: 14px !important;
    }

    .performance-counsellor-detail-action {
        min-height: 36px !important;
        padding: 0 13px !important;
        border-radius: 9px !important;
        font-size: 8px !important;
        transition: transform .16s ease, box-shadow .16s ease, background .16s ease !important;
    }

    .performance-counsellor-detail-action:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 10px rgba(23,43,77,.08) !important;
    }

    .performance-counsellor-detail-action.manage {
        color: #fff !important;
        border: 1px solid #315efb !important;
        background: #315efb !important;
    }

    .performance-counsellor-detail-action.activate {
        color: #15803d !important;
        border: 1px solid #bbf7d0 !important;
        background: #f0fdf4 !important;
    }

    .performance-counsellor-detail-action.deactivate {
        color: #b91c1c !important;
        border: 1px solid #fecaca !important;
        background: #fff !important;
    }

    /* =========================================================
       ACADEMIC-YEAR TREND — REFINED GROUPED BAR CHART
       12 balanced month columns, subtle grid, clearer target
       versus achieved colours, and a compact legend.
       ========================================================= */

    .atl-page .atl-chart-period-tag {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border: 1px solid #dce7f5;
        border-radius: 999px;
        background: #f4f8ff;
        color: #54719a;
        font-size: 7px;
        font-weight: 800;
        letter-spacing: .07em;
        white-space: nowrap;
    }

    .atl-page .atl-card:has(.atl-chart) {
        border-color: #e1e9f4;
        background: linear-gradient(180deg,#fff 0%,#fbfdff 100%);
    }

    .atl-page .atl-chart {
        position: relative;
        display: grid;
        grid-template-columns: repeat(12,minmax(0,1fr));
        align-items: end;
        gap: 7px;
        min-height: 230px;
        margin-top: 10px;
        padding: 16px 12px 8px;
        border: 1px solid #e7edf6;
        border-radius: 12px;
        background: #fbfdff;
        overflow: hidden;
    }

    .atl-page .atl-chart-col {
        position: relative;
        z-index: 1;
        min-width: 0;
        height: 205px;
        display: flex;
        flex-direction: column;
        justify-content: end;
        align-items: stretch;
        gap: 8px;
        padding: 0 2px;
        border-radius: 8px;
        transition: background .15s ease;
    }

    .atl-page .atl-chart-col:hover {
        background: rgba(231,240,255,.55);
    }

    .atl-page .atl-bars {
        position: relative;
        height: 178px;
        min-height: 178px;
        display: flex;
        justify-content: center;
        align-items: end;
        gap: 4px;
        padding: 0 2px;
        border-bottom: 1px solid #dce5f0;
        background:
            repeating-linear-gradient(
                to top,
                transparent 0,
                transparent calc(25% - 1px),
                rgba(148,163,184,.14) calc(25% - 1px),
                rgba(148,163,184,.14) 25%
            );
    }

    .atl-page .atl-chart-bar {
        position: relative;
        width: min(28px, 38%);
        min-width: 5px;
        min-height: 3px;
        border-radius: 6px 6px 2px 2px;
        transform-origin: bottom center;
        transition: filter .16s ease, opacity .16s ease, transform .16s ease;
    }

    .atl-page .atl-chart-bar:hover {
        filter: saturate(1.15) brightness(.98);
        transform: scaleX(1.08);
    }

    .atl-page .atl-chart-target {
        background: linear-gradient(180deg,#d9e7fb 0%,#b9d0f2 100%);
        box-shadow: inset 0 1px 0 rgba(255,255,255,.75);
    }

    .atl-page .atl-chart-achieved {
        background: linear-gradient(180deg,#5a8cff 0%,#2d63e8 100%);
        box-shadow: 0 3px 7px rgba(49,94,251,.16);
    }

    .atl-page .atl-chart-month {
        min-height: 17px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3px 2px;
        border-radius: 6px;
        color: #6e809b;
        font-size: 7px;
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        white-space: nowrap;
    }

    .atl-page .atl-chart-col:hover .atl-chart-month {
        background: #eaf2ff;
        color: #2859ad;
    }

    .atl-page .atl-chart + div[style*="justify-content:center"] {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        margin-top: 10px !important;
        color: #647895 !important;
        font-size: 8px !important;
    }

    .atl-page .atl-chart + div[style*="justify-content:center"] > span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border: 1px solid #e5ebf4;
        border-radius: 999px;
        background: #fff;
        font-weight: 650;
    }

    .atl-page .atl-chart + div[style*="justify-content:center"] span span {
        width: 8px !important;
        height: 8px !important;
        margin: 0 !important;
        border-radius: 3px !important;
    }

    @media (max-width: 900px) {
        .atl-page .atl-chart {
            grid-template-columns: repeat(12,minmax(48px,1fr));
            overflow-x: auto;
        }
    }

    @media (max-width: 600px) {
        .performance-counsellor-detail {
            padding: 10px !important;
        }

        .performance-counsellor-detail-dialog {
            width: calc(100vw - 20px) !important;
            max-height: calc(100vh - 20px) !important;
            border-radius: 14px !important;
        }

        .performance-counsellor-detail-header {
            padding: 15px !important;
        }

        .performance-counsellor-detail-body {
            padding: 14px !important;
        }

        .performance-counsellor-detail-performance {
            grid-template-columns: repeat(3,minmax(0,1fr)) !important;
            gap: 7px !important;
        }

        .performance-counsellor-detail-metric {
            min-height: 88px !important;
            padding: 10px 9px !important;
        }

        .performance-counsellor-detail-metric-value {
            font-size: 17px !important;
        }

        .performance-counsellor-detail-grid {
            grid-template-columns: 1fr !important;
        }

        .performance-counsellor-detail-card.full {
            grid-column: auto !important;
        }
    }



    /* =========================================================
       MY ASSIGNED TEAM — additive TL portfolio section
       Kept separate from existing CC Team scoped reporting.
       ========================================================= */
    .atl-portfolio {
        margin: 0 0 16px;
        overflow: hidden;
        border: 1px solid #e1e9f5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(20, 45, 85, .045);
    }

    .atl-portfolio-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 17px 12px;
        border-bottom: 1px solid #edf2f8;
    }

    .atl-portfolio-title {
        margin: 0;
        color: #172744;
        font-size: 13px;
        font-weight: 750;
        letter-spacing: -.015em;
    }

    .atl-portfolio-subtitle {
        margin-top: 4px;
        color: #8492a8;
        font-size: 8.5px;
        line-height: 1.4;
    }

    .atl-portfolio-period {
        flex: 0 0 auto;
        padding: 5px 8px;
        border: 1px solid #e0e9f7;
        border-radius: 999px;
        background: #f7faff;
        color: #526b8c;
        font-size: 8px;
        font-weight: 650;
        white-space: nowrap;
    }

    .atl-portfolio-body { padding: 13px 16px 16px; }

    .atl-portfolio-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 13px;
    }

    .atl-portfolio-kpi {
        min-width: 0;
        padding: 11px 12px;
        border: 1px solid #e5edf8;
        border-radius: 10px;
        background: #f8fafd;
    }

    .atl-portfolio-kpi-label {
        display: block;
        margin-bottom: 5px;
        color: #8492a8;
        font-size: 7.5px;
        font-weight: 700;
        letter-spacing: .065em;
        text-transform: uppercase;
    }

    .atl-portfolio-kpi-value {
        display: block;
        color: #14213b;
        font-size: 20px;
        font-weight: 750;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .atl-portfolio-kpi.achieved .atl-portfolio-kpi-value { color: #15803d; }
    .atl-portfolio-kpi.percentage .atl-portfolio-kpi-value { color: #315efb; }

    .atl-portfolio-table-wrap {
        overflow-x: auto;
        border: 1px solid #edf1f6;
        border-radius: 10px;
    }

    .atl-portfolio-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 620px;
    }

    .atl-portfolio-table th {
        padding: 9px 10px;
        background: #f7f9fc;
        color: #8492a8;
        border-bottom: 1px solid #e9eef5;
        font-size: 7.5px;
        font-weight: 750;
        letter-spacing: .065em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .atl-portfolio-table td {
        padding: 10px;
        color: #53627a;
        border-bottom: 1px solid #edf1f6;
        font-size: 9px;
        white-space: nowrap;
    }

    .atl-portfolio-table tr:last-child td { border-bottom: 0; }
    .atl-portfolio-counsellor { color: #17263f; font-weight: 700; }
    .atl-portfolio-program { color: #8492a8; font-size: 8px; }
    .atl-portfolio-status {
        display: inline-flex;
        align-items: center;
        padding: 3px 6px;
        border-radius: 999px;
        background: #ecfdf3;
        color: #15803d;
        font-size: 7px;
        font-weight: 750;
    }
    .atl-portfolio-status.inactive { background: #f1f5f9; color: #64748b; }
    .atl-portfolio-percent { color: #17263f; font-weight: 750; }
    .atl-portfolio-link {
        display: inline-flex;
        align-items: center;
        min-height: 31px;
        padding: 0 10px;
        border: 1px solid #dce5f2;
        border-radius: 8px;
        background: #fff;
        color: #315efb;
        font-size: 8px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }
    .atl-portfolio-link:hover { background: #f6f9ff; border-color: #bfd0eb; }
    .atl-portfolio-empty {
        padding: 22px 12px;
        color: #8492a8;
        font-size: 9px;
        text-align: center;
    }

    @media (max-width: 800px) {
        .atl-portfolio-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .atl-portfolio-head { flex-direction: column; }
    }



    /* APPLICATION RULES HEADER ALIGNMENT — keep shortcut beside TL identity */
    .atl-page .atl-header .atl-header-actions {
        position: relative !important;
        z-index: 4 !important;
        display: flex !important;
        flex: 0 0 auto !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 14px !important;
        width: auto !important;
        max-width: none !important;
        min-width: 0 !important;
    }

    .atl-page .atl-header .atl-header-actions .atl-header-profile {
        margin: 0 !important;
    }

    .atl-page .atl-header .atl-header-copy {
        max-width: calc(100% - 335px) !important;
    }

    @media (max-width: 900px) {
        .atl-page .atl-header .atl-header-copy {
            max-width: calc(100% - 295px) !important;
        }
        .atl-page .atl-header .atl-header-actions {
            gap: 10px !important;
        }
    }

    @media (max-width: 600px) {
        .atl-page .atl-header .atl-header-actions {
            align-self: flex-end !important;
            max-width: 100% !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
        }
        .atl-page .atl-header .atl-header-profile {
            flex: 0 0 auto !important;
            width: auto !important;
            min-width: 105px !important;
            max-width: 180px !important;
        }
    }

</style>

@endpush



@section('content')



<div class="atl-page">



        <header class="atl-header">

        <div class="atl-header-copy">
            <h1 class="atl-title">TL Dashboard</h1>

            <p class="atl-subtitle">
                Monitor assigned team performance, targets and counsellor progress.
            </p>
        </div>

        <div class="atl-header-actions">
            @include('application-rules.partials.shortcut', ['appearance' => 'dark'])

            <div class="atl-header-profile" aria-label="Team leader profile">
                <div class="atl-header-profile-name">
                    {{ auth()->user()?->name ?? 'Team Lead' }}
                </div>
                <div class="atl-header-profile-role">TL</div>
            </div>
        </div>

    </header>



    <section class="atl-filter-card">

        <form method="GET" action="{{ route('dashboard.admin') }}">

            <div class="atl-filter-grid">



                <div class="atl-filter">

                    <label>Academic Year</label>

                    <select name="academic_year">

                        @foreach($academicYears as $year)

                            <option

                                value="{{ $year->id }}"

                                @selected((string) $selectedAcademicYear === (string) $year->id)

                            >

                                {{ $year->name }}

                            </option>

                        @endforeach

                    </select>

                </div>



                <div class="atl-filter">

                    <label>Period</label>

                    <select name="month">

                        @if($selectedAcademicYear)

                            <option

                                value="overall"

                                @selected($selectedMonth === 'overall')

                            >

                                Overall Academic Year

                            </option>

                        @endif



                        @foreach($availableMonths as $month)

                            <option

                                value="{{ $month }}"

                                @selected($selectedMonth === $month)

                            >

                                {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}

                            </option>

                        @endforeach



                        <option

                            value="custom"

                            @selected($selectedMonth === 'custom')

                        >

                            Custom Date Range

                        </option>

                    </select>

                </div>



                <div class="atl-filter atl-date-field" id="atlFromDateField">

                    <label>From Date</label>

                    <input

                        type="date"

                        id="atlFromDate"

                        name="from_date"

                        value="{{ ($isCustomDateRange ?? false) && $selectedFromDate ? \Carbon\Carbon::parse($selectedFromDate)->format('Y-m-d') : '' }}"

                        min="{{ $selectedYearRecord?->start_date ? \Carbon\Carbon::parse($selectedYearRecord->start_date)->format('Y-m-d') : '' }}"

                        max="{{ min(\Carbon\Carbon::now()->format('Y-m-d'), $selectedYearRecord?->end_date ? \Carbon\Carbon::parse($selectedYearRecord->end_date)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d')) }}"

                    >

                </div>



                <div class="atl-filter atl-date-field" id="atlToDateField">

                    <label>To Date</label>

                    <input

                        type="date"

                        id="atlToDate"

                        name="to_date"

                        value="{{ ($isCustomDateRange ?? false) && $selectedToDate ? \Carbon\Carbon::parse($selectedToDate)->format('Y-m-d') : '' }}"

                        min="{{ $selectedYearRecord?->start_date ? \Carbon\Carbon::parse($selectedYearRecord->start_date)->format('Y-m-d') : '' }}"

                        max="{{ min(\Carbon\Carbon::now()->format('Y-m-d'), $selectedYearRecord?->end_date ? \Carbon\Carbon::parse($selectedYearRecord->end_date)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d')) }}"

                    >

                </div>



                <div class="atl-filter">

                    <label>Team</label>

                    <select name="team">

                        <option value="">All Assigned Teams</option>



                        @foreach($teams as $team)

                            <option

                                value="{{ $team->id }}"

                                @selected((string) $selectedTeam === (string) $team->id)

                            >

                                {{ $team->name }}

                            </option>

                        @endforeach

                    </select>

                </div>



                <div class="atl-filter">

                    <label>Counsellor</label>

                    <select id="selected-counsellor" name="counsellor">

                        <option value="">All Counsellors</option>



                        @foreach(($allCounsellors ?? $counsellors) as $counsellor)

                            <option

                                value="{{ $counsellor->id }}"

                                data-team-id="{{ $counsellor->team_id }}"

                                @selected((string) $selectedCounsellor === (string) $counsellor->id)

                            >

                                {{ $counsellor->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>



            <div class="atl-action-row">

                <a

                    href="{{ url('/reports/admin-tl/excel') . '?' . http_build_query($reportQuery) }}"

                    class="atl-btn atl-btn-secondary"

                    target="_blank"

                    rel="noopener"

                >

                    Download Report

                </a>



                <a

                    href="{{ route('dashboard.admin') }}"

                    class="atl-btn atl-btn-secondary"

                >

                    Reset

                </a>



                <button type="submit" class="atl-btn atl-btn-primary">

                    Apply Filters

                </button>

            </div>

        </form>

    </section>



    <div class="atl-context">

        <span>

            Current view:

            <strong>{{ $periodLabel }}</strong>

        </span>



        @if($latestRosterUpload)

            <span>

                Roster:

                <strong>

                    {{ $latestRosterUpload->reporting_date

                        ? \Carbon\Carbon::parse($latestRosterUpload->reporting_date)->format('d M Y')

                        : 'Latest completed upload' }}

                </strong>

            </span>

        @endif

    </div>





    {{-- TL ASSIGNED PORTFOLIO — independent of legacy CC Team filters. --}}
    <section class="atl-portfolio" aria-labelledby="atlPortfolioTitle">
        <div class="atl-portfolio-head">
            <div>
                <h2 class="atl-portfolio-title" id="atlPortfolioTitle">My Assigned Team</h2>
                <div class="atl-portfolio-subtitle">
                    Counsellors assigned to you across all programs. This portfolio is separate from the existing CC Team filters below.
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <span class="atl-portfolio-period">{{ $tlPortfolioPeriodLabel ?? $periodLabel }}</span>
                <a href="{{ route('tl-performance') }}" class="atl-portfolio-link">TL Performance</a>
            </div>
        </div>

        <div class="atl-portfolio-body">
            @php
                $portfolioSummary = $tlPortfolio['summary'] ?? [
                    'counsellors' => 0, 'target' => 0, 'achieved' => 0, 'gap' => 0, 'ahead' => 0, 'percentage' => 0,
                ];
                $portfolioCounsellors = $tlPortfolio['counsellors'] ?? collect();
            @endphp

            <div class="atl-portfolio-kpis">
                <div class="atl-portfolio-kpi">
                    <span class="atl-portfolio-kpi-label">Assigned Counsellors</span>
                    <strong class="atl-portfolio-kpi-value">{{ number_format((int) ($portfolioSummary['counsellors'] ?? $portfolioCounsellors->count())) }}</strong>
                </div>
                <div class="atl-portfolio-kpi">
                    <span class="atl-portfolio-kpi-label">Portfolio Target</span>
                    <strong class="atl-portfolio-kpi-value">{{ number_format((float) ($portfolioSummary['target'] ?? 0)) }}</strong>
                </div>
                <div class="atl-portfolio-kpi achieved">
                    <span class="atl-portfolio-kpi-label">Portfolio Achieved</span>
                    <strong class="atl-portfolio-kpi-value">{{ number_format((float) ($portfolioSummary['achieved'] ?? 0)) }}</strong>
                </div>
                <div class="atl-portfolio-kpi percentage">
                    <span class="atl-portfolio-kpi-label">Achievement</span>
                    <strong class="atl-portfolio-kpi-value">{{ number_format((float) ($portfolioSummary['percentage'] ?? 0), 1) }}%</strong>
                </div>
            </div>

            @if($portfolioCounsellors->isNotEmpty())
                <div class="atl-portfolio-table-wrap">
                    <table class="atl-portfolio-table">
                        <thead>
                            <tr>
                                <th>Counsellor</th>
                                <th>Program / CC Team</th>
                                <th>Target</th>
                                <th>Achieved</th>
                                <th>Achievement</th>
                                <th>Remaining</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($portfolioCounsellors as $portfolioCounsellor)
                                <tr>
                                    <td class="atl-portfolio-counsellor">{{ $portfolioCounsellor['name'] ?? 'Counsellor' }}</td>
                                    <td class="atl-portfolio-program">{{ $portfolioCounsellor['team'] ?? '—' }}</td>
                                    <td>{{ number_format((float) ($portfolioCounsellor['target'] ?? 0)) }}</td>
                                    <td>{{ number_format((float) ($portfolioCounsellor['achieved'] ?? 0)) }}</td>
                                    <td class="atl-portfolio-percent">{{ number_format((float) ($portfolioCounsellor['percentage'] ?? 0), 1) }}%</td>
                                    <td>{{ number_format((float) ($portfolioCounsellor['gap'] ?? 0)) }}</td>
                                    <td>
                                        <span class="atl-portfolio-status {{ empty($portfolioCounsellor['is_active']) ? 'inactive' : '' }}">
                                            {{ empty($portfolioCounsellor['is_active']) ? 'Inactive' : 'Active' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="atl-portfolio-empty">
                    No counsellors are assigned to your TL portfolio for this reporting period yet.
                </div>
            @endif
        </div>
    </section>


    <section class="atl-kpis">



        <div class="atl-kpi">

            <div class="atl-kpi-label">Assigned Counsellors</div>

            <div class="atl-kpi-value">{{ number_format($activeCounsellors) }}</div>

            <div class="atl-kpi-note">{{ $selectedCounsellor ? 'Selected counsellor' : 'Current active roster in scope' }}</div>

        </div>



        <div class="atl-kpi">

            <div class="atl-kpi-label">Official Target</div>

            <div class="atl-kpi-value">{{ number_format($totalTarget) }}</div>

            <div class="atl-kpi-note">Management-configured target</div>

        </div>



        <div class="atl-kpi">

            <div class="atl-kpi-label">Achieved</div>

            <div class="atl-kpi-value">{{ number_format($totalAchieved) }}</div>

            <div class="atl-kpi-note">Recorded performance</div>

        </div>



        <div class="atl-kpi">

            <div class="atl-kpi-label">Achievement</div>

            <div class="atl-kpi-value">{{ number_format($achievement, 1) }}%</div>

            <div class="atl-kpi-note">{{ $performanceStatus }}</div>

        </div>



    </section>



    <section class="atl-main-grid">



        <div class="atl-card">

            <div class="atl-card-head">

                <div>

                    <h2 class="atl-card-title">{{ $selectedCounsellor ? 'Counsellor Performance' : 'Team Performance' }}</h2>

                    <div class="atl-card-subtitle">

                        {{ $periodLabel }}

                    </div>

                </div>



                <span class="atl-status-pill {{ $performanceStatusClass }}">

                    {{ $performanceStatus }}

                </span>

            </div>



            <div class="atl-gauge-layout">

                <div class="atl-gauge">



                    <svg
                        viewBox="0 0 420 220"
                        role="img"
                        aria-label="Team achievement speedometer"
                    >
                        <path
                            d="M 55 184 A 155 155 0 0 1 365 184"
                            class="atl-gauge-bg"
                        />

                        {{-- Dynamic RAG progress arc: colour and length follow the gauge value --}}
                        <path
                            id="atlTeamGaugeProgress"
                            d="M 55 184 A 155 155 0 0 1 365 184"
                            pathLength="100"
                            class="atl-gauge-progress {{ ($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData) ? $performanceStatusClass : 'neutral' }}"
                            style="stroke-dasharray: {{ ($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData) ? min(max($achievement, 0), 100) : 0 }} 100;"
                        />
                        <circle cx="55" cy="184" r="5" class="atl-gauge-start-dot" />
                        <circle cx="365" cy="184" r="4" class="atl-gauge-end-dot" />

                        @if($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData)
                            <g
                                id="atlTeamGaugeNeedle"
                                transform="rotate(-90 210 184)"
                            >
                                <line
                                    x1="210"
                                    y1="184"
                                    x2="210"
                                    y2="88"
                                    class="atl-gauge-needle"
                                />
                                <circle
                                    cx="210"
                                    cy="184"
                                    r="6"
                                    class="atl-gauge-center"
                                />
                            </g>
                        @endif

                        <text x="46" y="208" class="atl-gauge-scale">0</text>
                        <text x="374" y="208" text-anchor="end" class="atl-gauge-scale">100%</text>
                    </svg>



                    <div class="atl-gauge-value {{ $performanceStatusClass }}">

                        {{ number_format($achievement, 1) }}%

                    </div>



                    <div class="atl-gauge-caption {{ $performanceStatusClass }}">

                        {{ $performanceStatus }}

                    </div>

                </div>



                <div class="atl-gauge-stats">



                    <div class="atl-gauge-stat">

                        <div class="atl-gauge-stat-label">Target</div>

                        <div class="atl-gauge-stat-value">

                            {{ number_format($totalTarget) }}

                        </div>

                    </div>



                    <div class="atl-gauge-stat">

                        <div class="atl-gauge-stat-label">Achieved</div>

                        <div class="atl-gauge-stat-value">

                            {{ number_format($totalAchieved) }}

                        </div>

                    </div>



                    <div class="atl-gauge-stat">

                        <div class="atl-gauge-stat-label">Remaining</div>

                        <div class="atl-gauge-stat-value">

                            {{ number_format($targetGap) }}

                        </div>

                    </div>



                </div>

            </div>



            <div class="atl-mini-grid">

                <div class="atl-mini">

                    <div class="atl-mini-label">Teams</div>

                    <div class="atl-mini-value">{{ number_format($teamCount) }}</div>

                </div>



                <div class="atl-mini">

                    <div class="atl-mini-label">At Risk</div>

                    <div class="atl-mini-value">{{ number_format($atRiskCount) }}</div>

                </div>



                <div class="atl-mini">

                    <div class="atl-mini-label">Remaining %</div>

                    <div class="atl-mini-value">{{ number_format($remainingPercent, 1) }}%</div>

                </div>



                <div class="atl-mini">

                    <div class="atl-mini-label">Roster</div>

                    <div class="atl-mini-value">{{ number_format($activeCounsellors) }}</div>

                </div>

            </div>

        </div>



        <div class="atl-card">

            <div class="atl-card-head">

                <div>

                    <h2 class="atl-card-title">{{ $selectedCounsellor ? 'Selected Counsellor Performance' : 'Assigned Team Performance' }}</h2>

                    <div class="atl-card-subtitle">

                        {{ $selectedCounsellor ? 'Target vs achieved for the selected counsellor' : 'Target vs achieved by team' }}

                    </div>

                </div>

            </div>



            <div class="atl-team-list">

                @forelse($teamPerformance as $team)

                    @php

                        $teamPercentage = (float) ($team['percentage'] ?? 0);

                        $teamBarWidth = min(max($teamPercentage, 0), 100);
                        $teamHasTarget = (float) ($team['target'] ?? 0) > 0;
                        $teamHasActualData = array_key_exists('has_actual_data', $team)
                            ? (bool) $team['has_actual_data']
                            : array_key_exists('achieved', $team);

                        $teamRagClass = (!$teamHasTarget || !$teamHasActualData)
                            ? 'rag-neutral'
                            : ($teamPercentage >= 90
                                ? 'rag-green'
                                : ($teamPercentage >= 60 ? 'rag-amber' : 'rag-red'));

                    @endphp
                    <div class="atl-team-row {{ $teamRagClass }}">


                        <div class="atl-team-top">

                            <button
                                type="button"
                                class="atl-team-name atl-team-hover-target"
                                data-team-preview="{{ $team['team_id'] ?? '' }}"
                                aria-expanded="false"
                                aria-controls="atl-team-preview-{{ $team['team_id'] ?? 'unknown' }}"
                                title="Preview {{ $team['team'] ?? 'this team' }} details"
                            >
                                {{ $team['team'] ?? 'Unknown Team' }}
                            </button>


                            <div class="atl-team-percent">

                                {{ number_format($team['achieved'] ?? 0) }}

                                /

                                {{ number_format($team['target'] ?? 0) }}

                                ·

                                <strong>{{ number_format($teamPercentage, 1) }}%</strong>

                            </div>

                        </div>


                        <div class="atl-bar">

                            <div

                                class="atl-bar-fill {{ $teamRagClass }}"

                                style="width: {{ $teamBarWidth }}%;"

                            ></div>

                        </div>

                        <div
                            class="atl-team-preview"
                            id="atl-team-preview-{{ $team['team_id'] ?? 'unknown' }}"
                            role="status"
                            aria-live="polite"
                            aria-hidden="true"
                        >
                            <div class="atl-team-preview-heading">
                                {{ $team['team'] ?? 'Team' }} · Team details
                            </div>

                            <div class="atl-team-preview-grid">
                                <div class="atl-team-preview-metric">
                                    <span>Target</span>
                                    <strong>{{ number_format((float) ($team['target'] ?? 0)) }}</strong>
                                </div>
                                <div class="atl-team-preview-metric">
                                    <span>Achieved</span>
                                    <strong>{{ number_format((float) ($team['achieved'] ?? 0)) }}</strong>
                                </div>
                                <div class="atl-team-preview-metric">
                                    <span>Achievement</span>
                                    <strong>{{ number_format($teamPercentage, 1) }}%</strong>
                                </div>
                                <div class="atl-team-preview-metric">
                                    <span>Counsellors</span>
                                    <strong>{{ number_format((int) ($team['counsellors'] ?? 0)) }}</strong>
                                </div>
                            </div>

                            <div class="atl-team-preview-status {{ $teamRagClass }}">
                                {{ $teamHasActualData && $teamHasTarget
                                    ? ($teamPercentage >= 110 ? 'Over Target' : ($teamPercentage >= 90 ? 'Target Achieved' : ($teamPercentage >= 60 ? 'Approaching Target' : 'Behind Target')))
                                    : 'No data / target' }}
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="atl-empty">

                        No team performance data available for this selection.

                    </div>

                @endforelse

            </div>

        </div>



    </section>



    <section class="atl-two-col">



        <div class="atl-card">

            <div class="atl-card-head">

                <div>

                    <h2 class="atl-card-title">Performance Health</h2>

                    <div class="atl-card-subtitle">

                        Current counsellor status in your assigned scope

                    </div>

                </div>

            </div>



            <div class="atl-coverage">

                <div class="atl-coverage-item rag-green">

                    <div class="atl-coverage-value">{{ number_format($performanceHealthGreen) }}</div>

                    <div class="atl-coverage-label">Green · 90%+</div>

                </div>



                <div class="atl-coverage-item rag-amber">

                    <div class="atl-coverage-value">{{ number_format($performanceHealthAmber) }}</div>

                    <div class="atl-coverage-label">Amber · 60–89.99%</div>

                </div>



                <div class="atl-coverage-item rag-red">

                    <div class="atl-coverage-value">{{ number_format($performanceHealthRed) }}</div>

                    <div class="atl-coverage-label">Red · Below 60%</div>

                </div>



                <div class="atl-coverage-item rag-neutral">

                    <div class="atl-coverage-value">{{ number_format($performanceHealthUnknown) }}</div>

                    <div class="atl-coverage-label">Grey · No data / target</div>

                </div>

            </div>

        </div>



        <div class="atl-card">

            <div class="atl-card-head">

                <div>

                    <h2 class="atl-card-title">Target Progress</h2>

                    <div class="atl-card-subtitle">

                        Remaining gap to the official target

                    </div>

                </div>

            </div>



            <div class="atl-target-progress">

                <div class="atl-target-progress-heading">
                    <span>Progress</span>
                    <strong>{{ number_format($achievement, 1) }}%</strong>
                </div>

                <div
                    class="atl-target-progress-track"
                    role="progressbar"
                    aria-valuenow="{{ min(max($achievement, 0), 100) }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                    aria-label="Overall target achievement"
                >
                    <div
                        class="atl-target-progress-fill"
                        style="width:{{ min(max($achievement, 0), 100) }}%;"
                    ></div>
                </div>

                <div class="atl-target-progress-metrics">
                    <div class="atl-target-progress-metric remaining">
                        <div class="atl-target-progress-metric-label">
                            Remaining Applications
                        </div>
                        <div class="atl-target-progress-metric-value">
                            {{ number_format($targetGap) }}
                        </div>
                    </div>

                    <div class="atl-target-progress-metric target">
                        <div class="atl-target-progress-metric-label">
                            Applications to Target
                        </div>
                        <div class="atl-target-progress-metric-value">
                            {{ number_format($totalTarget) }}
                        </div>
                    </div>
                </div>

            </div>

        </div>



    </section>



    <section class="atl-card" style="margin-bottom:15px;">

        <div class="atl-card-head">

            <div>

                <h2 class="atl-card-title">Academic-Year Trend</h2>

                <div class="atl-card-subtitle">
                    October → September · official monthly targets vs achieved
                </div>

            </div>

            <span class="atl-chart-period-tag">12-MONTH OVERVIEW</span>

        </div>



        @if($chartValues->isNotEmpty())

            <div class="atl-chart">

                @foreach($chartValues as $month)

                    @php

                        $targetHeight = ((float) ($month['target'] ?? 0) / $maxChartValue) * 175;

                        $achievedHeight = ((float) ($month['achieved'] ?? 0) / $maxChartValue) * 175;

                    @endphp



                    <div class="atl-chart-col">

                        <div class="atl-bars">

                            <div

                                class="atl-chart-bar atl-chart-target"

                                style="height:{{ max(2, $targetHeight) }}px;"

                                title="Target: {{ number_format($month['target'] ?? 0) }}"
                                aria-label="{{ $month['month'] ?? 'Month' }} target {{ number_format($month['target'] ?? 0) }}"

                            ></div>



                            <div

                                class="atl-chart-bar atl-chart-achieved"

                                style="height:{{ max(2, $achievedHeight) }}px;"

                                title="Achieved: {{ number_format($month['achieved'] ?? 0) }}"
                                aria-label="{{ $month['month'] ?? 'Month' }} achieved {{ number_format($month['achieved'] ?? 0) }}"

                            ></div>

                        </div>



                        <div class="atl-chart-month">

                            {{ $month['month'] ?? '' }}

                        </div>

                    </div>

                @endforeach

            </div>



            <div style="display:flex;justify-content:center;gap:14px;margin-top:8px;color:#94a3b8;font-size:8px;">

                <span><span style="display:inline-block;width:9px;height:9px;border-radius:2px;background:#dbeafe;margin-right:4px;vertical-align:-1px;"></span>Target</span>

                <span><span style="display:inline-block;width:9px;height:9px;border-radius:2px;background:#2563eb;margin-right:4px;vertical-align:-1px;"></span>Achieved</span>

            </div>

        @else

            <div class="atl-empty">

                No academic-year trend data available for this selection.

            </div>

        @endif

    </section>



    <section class="atl-two-col">



        <div class="atl-card">

            <div class="atl-card-head">

                <div>

                    <h2 class="atl-card-title">Top Counsellors</h2>

                    <div class="atl-card-subtitle">

                        Highest achievement within your assigned scope

                    </div>

                </div>

                <span class="atl-insight-tag atl-insight-tag-top">
                    TOP PERFORMERS
                </span>

            </div>



            <div class="atl-table-wrap">

                <table class="atl-table">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Counsellor</th>

                            <th>Team</th>

                            <th>Achievement</th>

                        </tr>

                    </thead>



                    <tbody>

                        @forelse($topPreview as $index => $record)

                            <tr class="atl-clickable-row" tabindex="0" role="button" aria-label="View {{ $record->counsellor?->name ?? 'Unknown' }} details"

                                data-counsellor-name="{{ $record->counsellor?->name ?? 'Unknown' }}"

                                data-counsellor-team="{{ $record->team?->name ?? 'Unknown' }}"

                                data-counsellor-email="{{ $record->counsellor?->email ?? '' }}"

                                data-counsellor-agency="{{ $record->counsellor?->agency_name ?? '' }}"

                                data-counsellor-doj="{{ $record->counsellor?->doj ? \Carbon\Carbon::parse($record->counsellor->doj)->format('d M Y') : '' }}"

                                data-counsellor-acknowledgment="{{ $record->counsellor?->acknowledgment ?? '' }}"

                                data-counsellor-active="{{ !empty($record->counsellor?->is_active) ? '1' : '0' }}"

                                data-counsellor-target="{{ (float) ($record->target ?? 0) }}"

                                data-counsellor-achieved="{{ (float) ($record->achieved ?? 0) }}"

                                data-counsellor-percentage="{{ (float) ($record->calculated_percentage ?? 0) }}"

                                data-counsellor-toggle-url="{{ $record->counsellor ? route('counsellors.toggle-status', $record->counsellor) : '' }}"

                                data-counsellor-manage-url="{{ $record->counsellor ? route('counsellors', ['academic_year' => $selectedAcademicYear, 'month' => $selectedMonth, 'team' => $selectedTeam, 'counsellor' => $record->counsellor->id]) : route('counsellors') }}"

                                onclick="openCounsellorDetail(this)"

                                onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openCounsellorDetail(this); }">

                                <td>#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>

                                <td class="atl-name">

                                    {{ $record->counsellor?->name ?? 'Unknown' }}

                                </td>

                                <td>

                                    {{ $record->team?->name ?? 'Unknown' }}

                                </td>

                                <td>

                                    @php

                                        $pct = (float) ($record->calculated_percentage ?? 0);

                                    @endphp



                                    <span class="atl-badge {{ $pct >= 90 ? 'atl-badge-green' : ($pct >= 60 ? 'atl-badge-amber' : 'atl-badge-red') }}">

                                        {{ number_format($pct, 1) }}%

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4">

                                    No counsellor performance data available.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



        <div class="atl-card">

            <div class="atl-card-head">

                <div>

                    <h2 class="atl-card-title">Attention Required</h2>

                    <div class="atl-card-subtitle">

                        Counsellors below 60% achievement

                    </div>

                </div>



                <span class="atl-status-pill red">

                    {{ number_format($atRiskCount) }} at risk

                </span>

            </div>



            <div class="atl-table-wrap">

                <table class="atl-table">

                    <thead>

                        <tr>

                            <th>Counsellor</th>

                            <th>Team</th>

                            <th>Achievement</th>

                        </tr>

                    </thead>



                    <tbody>

                        @forelse($attentionPreview as $record)

                            <tr class="atl-clickable-row" tabindex="0" role="button" aria-label="View {{ $record->counsellor?->name ?? 'Unknown' }} details"

                                data-counsellor-name="{{ $record->counsellor?->name ?? 'Unknown' }}"

                                data-counsellor-team="{{ $record->team?->name ?? 'Unknown' }}"

                                data-counsellor-email="{{ $record->counsellor?->email ?? '' }}"

                                data-counsellor-agency="{{ $record->counsellor?->agency_name ?? '' }}"

                                data-counsellor-doj="{{ $record->counsellor?->doj ? \Carbon\Carbon::parse($record->counsellor->doj)->format('d M Y') : '' }}"

                                data-counsellor-acknowledgment="{{ $record->counsellor?->acknowledgment ?? '' }}"

                                data-counsellor-active="{{ !empty($record->counsellor?->is_active) ? '1' : '0' }}"

                                data-counsellor-target="{{ (float) ($record->target ?? 0) }}"

                                data-counsellor-achieved="{{ (float) ($record->achieved ?? 0) }}"

                                data-counsellor-percentage="{{ (float) ($record->calculated_percentage ?? 0) }}"

                                data-counsellor-toggle-url="{{ $record->counsellor ? route('counsellors.toggle-status', $record->counsellor) : '' }}"

                                data-counsellor-manage-url="{{ $record->counsellor ? route('counsellors', ['academic_year' => $selectedAcademicYear, 'month' => $selectedMonth, 'team' => $selectedTeam, 'counsellor' => $record->counsellor->id]) : route('counsellors') }}"

                                onclick="openCounsellorDetail(this)"

                                onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openCounsellorDetail(this); }">

                                <td class="atl-name">

                                    {{ $record->counsellor?->name ?? 'Unknown' }}

                                </td>

                                <td>

                                    {{ $record->team?->name ?? 'Unknown' }}

                                </td>

                                <td>

                                    <span class="atl-badge atl-badge-red">

                                        {{ number_format($record->calculated_percentage ?? 0, 1) }}%

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3">

                                    No counsellors are currently below 60%.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>



    </section>



</div>





<div class="performance-counsellor-detail" id="performanceCounsellorDetail" hidden aria-hidden="true">

    <div class="performance-counsellor-detail-dialog" role="dialog" aria-modal="true" aria-labelledby="performanceCounsellorDetailName">

        <div class="performance-counsellor-detail-header">

            <div class="performance-counsellor-detail-person">

                <div class="performance-counsellor-detail-avatar" id="performanceCounsellorDetailAvatar">CC</div>

                <div class="performance-counsellor-detail-identity">
                    <div class="performance-counsellor-detail-overline">COUNSELLOR PROFILE</div>
                    <h3 class="performance-counsellor-detail-name" id="performanceCounsellorDetailName">Counsellor</h3>
                    <div class="performance-counsellor-detail-team" id="performanceCounsellorDetailTeam">—</div>
                </div>

            </div>

            <button type="button" class="performance-counsellor-detail-close" onclick="closeCounsellorDetail()" aria-label="Close counsellor details">×</button>

        </div>

        <div class="performance-counsellor-detail-body">

            <div class="performance-counsellor-detail-performance">

                <div class="performance-counsellor-detail-metric metric-target">
                    <div class="performance-counsellor-detail-metric-label">Target</div>
                    <div class="performance-counsellor-detail-metric-value" id="detailMetricTarget">0</div>
                    <div class="performance-counsellor-detail-metric-note">Assigned applications</div>
                </div>

                <div class="performance-counsellor-detail-metric metric-achieved">
                    <div class="performance-counsellor-detail-metric-label">Achieved</div>
                    <div class="performance-counsellor-detail-metric-value" id="detailMetricAchieved">0</div>
                    <div class="performance-counsellor-detail-metric-note">Recorded applications</div>
                </div>

                <div class="performance-counsellor-detail-metric metric-achievement rag-red" id="detailMetricAchievementCard">
                    <div class="performance-counsellor-detail-metric-label">Achievement</div>
                    <div class="performance-counsellor-detail-metric-value" id="detailMetricPercentage">0%</div>
                    <span class="performance-counsellor-detail-rag" id="detailMetricRagBadge">Behind Target</span>
                    <div class="performance-counsellor-detail-progress">
                        <div class="performance-counsellor-detail-progress-fill" id="detailMetricProgressFill"></div>
                    </div>
                </div>

            </div>

            <div class="performance-counsellor-detail-grid">

                <div class="performance-counsellor-detail-card"><div class="performance-counsellor-detail-label">Email</div><div class="performance-counsellor-detail-value" id="detailEmail">—</div></div>

                <div class="performance-counsellor-detail-card"><div class="performance-counsellor-detail-label">Agency</div><div class="performance-counsellor-detail-value" id="detailAgency">—</div></div>

                <div class="performance-counsellor-detail-card"><div class="performance-counsellor-detail-label">Date of Joining</div><div class="performance-counsellor-detail-value" id="detailDoj">—</div></div>

                <div class="performance-counsellor-detail-card"><div class="performance-counsellor-detail-label">Acknowledgement</div><div class="performance-counsellor-detail-value" id="detailAcknowledgment">—</div></div>

                <div class="performance-counsellor-detail-card full"><div class="performance-counsellor-detail-label">Account Status</div><div class="performance-counsellor-detail-value" id="detailStatus">—</div></div>

            </div>

            <div class="performance-counsellor-detail-actions">

                <a href="#" class="performance-counsellor-detail-action manage" id="detailManageButton">Open Counsellor Management</a>

                <form method="POST" id="detailStatusForm" style="margin:0;">@csrf @method('PATCH')<button type="submit" class="performance-counsellor-detail-action" id="detailStatusButton">Deactivate</button></form>

            </div>

        </div>

    </div>

</div>



<script>

document.addEventListener('DOMContentLoaded', function () {

    function moveAdminGaugeNeedle(percentage, hasData = true) {

        const needle = document.getElementById('atlTeamGaugeNeedle');
        const progressArc = document.getElementById('atlTeamGaugeProgress');

        // Preserve values above 100 for the RAG status decision, while the
        // physical needle and visible arc stop at the 100% gauge endpoint.
        const rawValue = Math.max(0, Number(percentage) || 0);
        const gaugeValue = Math.min(rawValue, 100);

        // Move the needle using the same percentage as the progress arc.
        if (needle) {
            const rotation = -90 + ((gaugeValue / 100) * 180);

            needle.style.transition = 'transform 900ms cubic-bezier(.2,.8,.2,1)';
            needle.setAttribute('transform', `rotate(${rotation} 210 184)`);
        }

        // Apply the RAG colour to the visible portion of the arc.
        if (progressArc) {
            let ragClass = 'neutral';

            if (hasData) {
                if (rawValue >= 110) {
                    ragClass = 'over';
                } else if (rawValue >= 90) {
                    ragClass = 'green';
                } else if (rawValue >= 60) {
                    ragClass = 'amber';
                } else {
                    ragClass = 'red';
                }
            }

            progressArc.classList.remove('red', 'amber', 'green', 'over', 'neutral');
            progressArc.classList.add(ragClass);

            progressArc.style.transition =
                'stroke-dasharray 900ms cubic-bezier(.2,.8,.2,1), stroke .25s ease';
            progressArc.style.strokeDasharray = `${hasData ? gaugeValue : 0} 100`;
        }

        // Keep the large percentage and status pill on the same RAG band.
        const gaugeValueLabel = document.querySelector('.atl-gauge-value');
        const gaugeStatusLabel = document.querySelector('.atl-gauge-caption');

        if (gaugeValueLabel && hasData) {
            gaugeValueLabel.classList.remove('red', 'amber', 'green', 'over', 'neutral');
            gaugeValueLabel.classList.add(
                rawValue >= 110 ? 'over' :
                rawValue >= 90 ? 'green' :
                rawValue >= 60 ? 'amber' : 'red'
            );
        }

        if (gaugeStatusLabel && hasData) {
            gaugeStatusLabel.classList.remove('red', 'amber', 'green', 'over', 'neutral');
            gaugeStatusLabel.classList.add(
                rawValue >= 110 ? 'over' :
                rawValue >= 90 ? 'green' :
                rawValue >= 60 ? 'amber' : 'red'
            );
        }
    }



    const monthSelect = document.querySelector('select[name="month"]');

    const fromField = document.getElementById('atlFromDateField');

    const toField = document.getElementById('atlToDateField');

    const fromInput = document.getElementById('atlFromDate');

    const toInput = document.getElementById('atlToDate');



    function syncCustomDateFields() {

        const custom = monthSelect?.value === 'custom';

        if (fromField) fromField.style.display = custom ? 'block' : 'none';

        if (toField) toField.style.display = custom ? 'block' : 'none';

        if (fromInput) fromInput.required = custom;

        if (toInput) toInput.required = custom;

    }



    monthSelect?.addEventListener('change', syncCustomDateFields);

    syncCustomDateFields();



    fromInput?.addEventListener('change', function () {

        if (toInput && this.value) {

            toInput.min = this.value;

            if (!toInput.value || toInput.value < this.value) toInput.value = this.value;

        }

    });



    const teamSelect = document.querySelector('select[name="team"]');

    const counsellorSelect = document.getElementById('selected-counsellor');



    if (teamSelect && counsellorSelect) {

        const originalCounsellorOptions = Array.from(counsellorSelect.options)

            .slice(1)

            .map(function (option) {

                return {

                    value: option.value,

                    text: option.textContent.trim(),

                    teamId: option.getAttribute('data-team-id') || ''

                };

            });



        function rebuildCounsellors() {

            const teamId = teamSelect.value;

            const currentValue = counsellorSelect.value;



            while (counsellorSelect.options.length > 1) {

                counsellorSelect.remove(1);

            }



            originalCounsellorOptions

                .filter(function (item) {

                    return !teamId || item.teamId === teamId;

                })

                .forEach(function (item) {

                    const option = document.createElement('option');

                    option.value = item.value;

                    option.textContent = item.text;

                    option.setAttribute('data-team-id', item.teamId);

                    counsellorSelect.appendChild(option);

                });



            const stillAvailable = Array.from(counsellorSelect.options)

                .some(function (option) {

                    return option.value === currentValue;

                });



            counsellorSelect.value = stillAvailable ? currentValue : '';

        }



        teamSelect.addEventListener('change', function () {

            rebuildCounsellors();

        });



        rebuildCounsellors();

    }

    /*
     * Team names are preview-only. They do not submit the Team filter.
     * Hover/focus displays the team's own figures for up to five seconds.
     * A tap on a touchscreen opens the same temporary preview.
     */
    const teamPreviewButtons = document.querySelectorAll('.atl-team-hover-target[data-team-preview]');
    const teamPreviewTimers = new WeakMap();

    function hideTeamPreview(button) {
        const timer = teamPreviewTimers.get(button);
        if (timer) window.clearTimeout(timer);
        teamPreviewTimers.delete(button);

        const row = button.closest('.atl-team-row');
        const previewId = button.getAttribute('aria-controls');
        const preview = previewId ? document.getElementById(previewId) : null;

        if (preview) {
            preview.classList.remove('is-visible');
            preview.setAttribute('aria-hidden', 'true');
        }

        if (row) row.classList.remove('is-previewing');
        button.setAttribute('aria-expanded', 'false');
    }

    function showTeamPreview(button) {
        const row = button.closest('.atl-team-row');
        const previewId = button.getAttribute('aria-controls');
        const preview = previewId ? document.getElementById(previewId) : null;

        if (!row || !preview) return;

        // Only one team's preview is shown at a time.
        teamPreviewButtons.forEach(function (otherButton) {
            if (otherButton !== button) hideTeamPreview(otherButton);
        });

        const previousTimer = teamPreviewTimers.get(button);
        if (previousTimer) window.clearTimeout(previousTimer);

        row.classList.add('is-previewing');
        preview.classList.add('is-visible');
        preview.setAttribute('aria-hidden', 'false');
        button.setAttribute('aria-expanded', 'true');

        const timer = window.setTimeout(function () {
            hideTeamPreview(button);
        }, 5000);

        teamPreviewTimers.set(button, timer);
    }

    teamPreviewButtons.forEach(function (button) {
        button.addEventListener('mouseenter', function () {
            showTeamPreview(button);
        });

        button.addEventListener('mouseleave', function () {
            hideTeamPreview(button);
        });

        button.addEventListener('focus', function () {
            showTeamPreview(button);
        });

        button.addEventListener('blur', function () {
            hideTeamPreview(button);
        });

        // Click/tap previews details only; it never changes the Team filter.
        button.addEventListener('click', function (event) {
            event.preventDefault();
            showTeamPreview(button);
        });

        button.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                showTeamPreview(button);
            }

            if (event.key === 'Escape') {
                hideTeamPreview(button);
                button.blur();
            }
        });
    });

    moveAdminGaugeNeedle(
        {{ $dashboardGaugePercentage }},
        {{ ($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData) ? 'true' : 'false' }}
    );

});



function openCounsellorDetail(button) {

    const modal = document.getElementById('performanceCounsellorDetail');

    if (!modal || !button) return;

    const name = button.dataset.counsellorName || 'Unknown';

    const active = button.dataset.counsellorActive === '1';

    document.getElementById('performanceCounsellorDetailName').textContent = name;

    document.getElementById('performanceCounsellorDetailTeam').textContent = button.dataset.counsellorTeam || 'Unknown';

    document.getElementById('performanceCounsellorDetailAvatar').textContent = name.trim().split(/\s+/).slice(0,2).map(p => p.charAt(0).toUpperCase()).join('') || 'CC';

    document.getElementById('detailMetricTarget').textContent = Number(button.dataset.counsellorTarget || 0).toLocaleString();

    document.getElementById('detailMetricAchieved').textContent = Number(button.dataset.counsellorAchieved || 0).toLocaleString();

    const targetValue = Number(button.dataset.counsellorTarget || 0);
    const achievedValue = Number(button.dataset.counsellorAchieved || 0);
    const achievementValue = Number(button.dataset.counsellorPercentage || 0);

    document.getElementById('detailMetricPercentage').textContent = achievementValue.toFixed(1) + '%';

    const achievementCard = document.getElementById('detailMetricAchievementCard');
    const achievementBadge = document.getElementById('detailMetricRagBadge');
    const achievementFill = document.getElementById('detailMetricProgressFill');

    let achievementRag = 'neutral';
    let achievementStatus = 'No target assigned';

    if (targetValue > 0) {
        if (achievementValue >= 110) {
            achievementRag = 'over';
            achievementStatus = 'Over Target';
        } else if (achievementValue >= 90) {
            achievementRag = 'green';
            achievementStatus = 'Target Achieved';
        } else if (achievementValue >= 60) {
            achievementRag = 'amber';
            achievementStatus = 'Approaching Target';
        } else {
            achievementRag = 'red';
            achievementStatus = 'Behind Target';
        }
    }

    achievementCard.classList.remove('rag-red', 'rag-amber', 'rag-green', 'rag-over', 'rag-neutral');
    achievementCard.classList.add('rag-' + achievementRag);

    achievementBadge.className = 'performance-counsellor-detail-rag rag-' + achievementRag;
    achievementBadge.textContent = achievementStatus;

    achievementFill.style.width = (targetValue > 0 ? Math.min(Math.max(achievementValue, 0), 100) : 0) + '%';

    document.getElementById('detailEmail').textContent = button.dataset.counsellorEmail || 'Not available';

    document.getElementById('detailAgency').textContent = button.dataset.counsellorAgency || 'Not available';

    document.getElementById('detailDoj').textContent = button.dataset.counsellorDoj || 'Not available';

    document.getElementById('detailAcknowledgment').textContent = button.dataset.counsellorAcknowledgment || 'Not available';

    document.getElementById('detailStatus').innerHTML = '<span class="performance-counsellor-detail-status ' + (active ? 'active' : 'inactive') + '">' + (active ? '● Active' : '● Inactive') + '</span>';

    const manage = document.getElementById('detailManageButton');

    manage.href = button.dataset.counsellorManageUrl || '#';

    manage.style.display = button.dataset.counsellorManageUrl ? 'inline-flex' : 'none';

    const form = document.getElementById('detailStatusForm');

    const statusButton = document.getElementById('detailStatusButton');

    form.action = button.dataset.counsellorToggleUrl || '';

    form.style.display = button.dataset.counsellorToggleUrl ? 'block' : 'none';

    statusButton.textContent = active ? 'Deactivate' : 'Activate';

    statusButton.className = 'performance-counsellor-detail-action ' + (active ? 'deactivate' : 'activate');

    modal.hidden = false;

    modal.setAttribute('aria-hidden', 'false');

    document.documentElement.style.overflow = 'hidden';

    document.body.style.overflow = 'hidden';

}



function closeCounsellorDetail() {

    const modal = document.getElementById('performanceCounsellorDetail');

    if (!modal) return;

    modal.hidden = true;

    modal.setAttribute('aria-hidden', 'true');

    document.documentElement.style.overflow = '';

    document.body.style.overflow = '';

}



document.getElementById('performanceCounsellorDetail')?.addEventListener('click', function (event) {

    if (event.target === this) closeCounsellorDetail();

});



document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {

        const modal = document.getElementById('performanceCounsellorDetail');

        if (modal && !modal.hidden) closeCounsellorDetail();

    }

});

</script>



@endsection
