@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

{{-- TEMPORARY GIT SYNC TEST: 2026-12-11. Remove after push/pull verification. --}}

@push('head')
<style>
/* =========================================================
   FILTERS
   ========================================================= */.dashboard-page .filters {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 18px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    transition: box-shadow .22s ease, border-color .22s ease;
}.dashboard-page .filters:focus-within {
    border-color: #dbe3ef;
    box-shadow: 0 8px 22px rgba(33, 45, 71, 0.06);
}.dashboard-page .filter label {
    display: block;
    color: #64748b;
    font-size: 10px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .8px;
    margin-bottom: 7px;
}.dashboard-page .filter select {
    width: 100%;
    min-height: 40px;
    background: #f8fafc;
    color: #0f172a;
    border: 1px solid #e2e8f0;
    padding: 10px 12px;
    border-radius: 9px;
    outline: none;
    font-family: inherit;
    font-size: 12px;
    font-weight: 400;
    cursor: pointer;
    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background .2s ease;
}.dashboard-page .filter select:hover {
    border-color: #cbd5e1;
    background: #fff;
}.dashboard-page .filter select:focus {
    border-color: #93c5fd;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
}.dashboard-page /* =========================================================
       KPI CARDS
       ========================================================= */

    .kpis {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }.dashboard-page /* =========================================================
   KPI CARDS
   ========================================================= */

.kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}.dashboard-page .card {
    position: relative;
    overflow: hidden;

    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;

    padding: 20px;

    box-shadow:
        0 2px 8px rgba(15, 23, 42, 0.04);

    transition:
        transform 0.22s ease,
        box-shadow 0.22s ease,
        border-color 0.22s ease;
}.dashboard-page .card::before {
    content: "";

    position: absolute;
    left: 0;
    top: 0;

    width: 100%;
    height: 3px;

    background: #2563eb;

    opacity: 0.9;
}.dashboard-page .card::after {
    content: "";

    position: absolute;

    width: 100px;
    height: 100px;

    right: -50px;
    top: -50px;

    border-radius: 50%;

    background: #eff6ff;

    pointer-events: none;
}.dashboard-page .card:hover {
    transform: translateY(-2px);

    border-color: #dbe3ef;

    box-shadow:
        0 10px 28px rgba(15, 23, 42, 0.08);
}.dashboard-page .card-label {
    position: relative;
    z-index: 1;

    color: #64748b;

    font-size: 10px;
    font-weight: 600;

    text-transform: uppercase;
    letter-spacing: 0.9px;
}.dashboard-page .card-value {
    position: relative;
    z-index: 1;

    margin-top: 10px;

    color: #0f172a;

    font-size: 28px;
    font-weight: 650;

    line-height: 1.1;
    letter-spacing: -0.03em;
}.dashboard-page .card-small {
    position: relative;
    z-index: 1;

    margin-top: 7px;

    color: #94a3b8;

    font-size: 10px;
    font-weight: 400;
    line-height: 1.4;
}/* Super Admin Achieved KPI: counsellor achievement + unassigned = total. */
.dashboard-page .kpis > .card .card-value.achieved-reconciliation {
    display: flex !important;
    align-items: baseline !important;
    flex-wrap: nowrap !important;
    gap: clamp(5px, .65vw, 9px) !important;
    white-space: nowrap !important;
    font-size: clamp(20px, 1.8vw, 27px) !important;
    letter-spacing: -.025em !important;
    line-height: 1.2 !important;
}
.dashboard-page .achieved-reconciliation-base,
.dashboard-page .achieved-reconciliation-total {
    color: #16a34a !important;
}
.dashboard-page .achieved-reconciliation-unassigned {
    color: #2563eb !important;
}
.dashboard-page .achieved-reconciliation-operator {
    color: #8a97a8 !important;
    font-size: .78em !important;
    font-weight: 400 !important;
}

.dashboard-page .dashboard-page /* KPI status colors */

.blue {
    color: #2563eb;
}.dashboard-page .green {
    color: #16a34a;
}.dashboard-page .orange {
    color: #d97706;
}.dashboard-page .red {
    color: #dc2626;
}.dashboard-page /* =========================================================
       CHART / SECTION AREA
       ========================================================= */

    .grid-two {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 16px;
        margin-top: 16px;
    }.dashboard-page .section-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 21px;
        box-shadow: var(--shadow-sm);
    }.dashboard-page .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }.dashboard-page .section-header h3 {
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
    }.dashboard-page .section-header span {
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 500;
    }
    /* =========================================================
       ACADEMIC YEAR TREND CHART
       ========================================================= */

    .dashboard-page .trend-chart-wrap {
        position: relative;
        height: 292px;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        background: linear-gradient(180deg, #fbfdff 0%, #ffffff 72%);
        overflow: hidden;
    }

    .dashboard-page .trend-chart-svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    .dashboard-page .trend-grid-line {
        stroke: #e9eef5;
        stroke-width: 1;
        stroke-dasharray: 4 5;
    }

    .dashboard-page .trend-axis-label {
        fill: #94a3b8;
        font-size: 10px;
        font-weight: 600;
    }

    .dashboard-page .trend-month-label {
        fill: #64748b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .04em;
    }

    .dashboard-page .trend-target-line {
        stroke: #94a3b8;
        stroke-width: 1.5;
        stroke-dasharray: 7 6;
    }

    .dashboard-page .trend-target-label {
        fill: #64748b;
        font-size: 9px;
        font-weight: 700;
    }

    .dashboard-page .trend-area {
        fill: url(#trendAreaGradient);
        opacity: .85;
    }

    .dashboard-page .trend-line {
        fill: none;
        stroke: #2563eb;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
        filter: drop-shadow(0 5px 9px rgba(37, 99, 235, .16));
    }

    .dashboard-page .trend-point-hit {
        fill: transparent;
        stroke: transparent;
        cursor: pointer;
    }

    .dashboard-page .trend-point {
        fill: #ffffff;
        stroke: #2563eb;
        stroke-width: 2.5;
        transition: r .18s ease, stroke-width .18s ease;
        pointer-events: none;
    }

    .dashboard-page .trend-point.active {
        fill: #2563eb;
        stroke: #ffffff;
        stroke-width: 3;
    }

    .dashboard-page .trend-hover-line {
        stroke: #cbd5e1;
        stroke-width: 1;
        stroke-dasharray: 3 4;
        opacity: 0;
        pointer-events: none;
    }

    .dashboard-page .trend-tooltip {
        position: absolute;
        min-width: 150px;
        padding: 10px 11px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        background: rgba(255,255,255,.97);
        box-shadow: 0 12px 28px rgba(15,23,42,.12);
        pointer-events: none;
        opacity: 0;
        transform: translateY(5px);
        transition: opacity .16s ease, transform .16s ease;
        z-index: 5;
    }

    .dashboard-page .trend-tooltip.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .dashboard-page .trend-tooltip-month {
        color: #0f172a;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .dashboard-page .trend-tooltip-value {
        margin-top: 4px;
        color: #2563eb;
        font-size: 18px;
        font-weight: 750;
        line-height: 1.1;
    }

    .dashboard-page .trend-tooltip-meta {
        margin-top: 5px;
        color: #64748b;
        font-size: 9px;
        line-height: 1.45;
    }

    .dashboard-page .trend-legend {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 10px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 600;
    }

    .dashboard-page .trend-legend-left {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .dashboard-page .trend-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .dashboard-page .trend-legend-swatch {
        width: 18px;
        height: 3px;
        border-radius: 999px;
        background: #2563eb;
    }

    .dashboard-page .trend-legend-swatch.target {
        background: repeating-linear-gradient(
            90deg,
            #94a3b8 0 5px,
            transparent 5px 8px
        );
    }

    .dashboard-page .trend-legend-note {
        white-space: nowrap;
    }

    @media (max-width: 650px) {
        .dashboard-page .trend-chart-wrap {
            height: 270px;
        }

        .dashboard-page .trend-tooltip {
            min-width: 135px;
        }

        .dashboard-page .trend-legend {
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-page .trend-legend-note {
            white-space: normal;
        }
    }

    .dashboard-page .chart-empty {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        font-size: 11px;
    }.dashboard-page /* =========================================================
       TEAM PERFORMANCE
       ========================================================= */

    .teams {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }.dashboard-page .team {
        padding: 16px;
        background: var(--surface-soft);
        border: 1px solid var(--border);
        border-radius: 11px;
    }.dashboard-page .team:hover {
        border-color: var(--primary-border);
        box-shadow: var(--shadow-sm);
    }.dashboard-page .team-name {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-secondary);
    }.dashboard-page .team-value {
        color: var(--text);
        font-size: 22px;
        font-weight: 750;
        margin-top: 8px;
    }.dashboard-page .team-bar {
        height: 5px;
        background: #e8edf3;
        border-radius: 5px;
        margin-top: 12px;
        overflow: hidden;
    }.dashboard-page .team-bar div {
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #60a5fa);
        border-radius: 5px;
    }.dashboard-page /* =========================================================
       TABLE
       ========================================================= */

    .table-wrap {
        overflow-x: auto;
    }.dashboard-page table {
        width: 100%;
        border-collapse: collapse;
    }.dashboard-page th {
        text-align: left;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 11px 12px;
        border-bottom: 1px solid var(--border);
        background: var(--surface-soft);
    }.dashboard-page th:first-child {
        border-radius: 8px 0 0 8px;
    }.dashboard-page th:last-child {
        border-radius: 0 8px 8px 0;
    }.dashboard-page td {
        padding: 13px 12px;
        font-size: 11px;
        color: var(--text-secondary);
        border-bottom: 1px solid #edf1f5;
    }.dashboard-page tbody tr {
        transition: background 0.18s ease;
    }.dashboard-page tbody tr:hover {
        background: #f8fafc;
    }.dashboard-page tbody tr:last-child td {
        border-bottom: none;
    }.dashboard-page /* =========================================================
       BADGES
       ========================================================= */

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }.dashboard-page .badge-good {
        background: var(--success-soft);
        color: var(--success);
        border: 1px solid var(--success-border);
    }.dashboard-page .badge-risk {
        background: var(--danger-soft);
        color: var(--danger);
        border: 1px solid var(--danger-border);
    }.dashboard-page .badge-amber {
        background: var(--warning-soft);
        color: var(--warning);
        border: 1px solid var(--warning-border);
    }.dashboard-page /* =========================================================
       APPLICATION PROGRESS
       ========================================================= */

    .application-progress {
        min-height: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 26px;
    }.dashboard-page .progress-ring {
        width: 158px;
        height: 158px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: conic-gradient(
            var(--success) calc(var(--progress) * 1%),
            #e8edf3 0
        );
        box-shadow: 0 8px 24px rgba(22, 163, 74, 0.10);
        position: relative;
    }.dashboard-page .progress-ring::before {
        content: "";
        position: absolute;
        inset: 12px;
        border-radius: inherit;
        background: var(--surface);
    }.dashboard-page .progress-ring-content {
        position: relative;
        text-align: center;
    }.dashboard-page .progress-ring-value {
        color: var(--success);
        font-size: 28px;
        font-weight: 750;
    }.dashboard-page .progress-ring-label {
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        margin-top: 3px;
        text-transform: uppercase;
    }.dashboard-page .progress-summary {
        display: grid;
        gap: 13px;
    }.dashboard-page .progress-stat {
        border-left: 2px solid var(--primary);
        padding-left: 11px;
    }.dashboard-page .progress-stat.remaining {
        border-left-color: var(--warning);
    }.dashboard-page .progress-stat-label {
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }.dashboard-page .progress-stat-value {
        color: var(--text);
        font-size: 19px;
        font-weight: 750;
        margin-top: 4px;
    }

    /* =========================================================
       SUPER ADMIN PERFORMANCE GAUGE
       Reuses the Counsellor Dashboard speedometer visual.
       ========================================================= */
    .dashboard-page .dashboard-gauge-card {
        position: relative;
        overflow: hidden;
    }

    .dashboard-page .dashboard-gauge-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: #dfe5ec;
    }

    .dashboard-page .dashboard-gauge-card.status-red::before {
        background: #ef4444;
    }

    .dashboard-page .dashboard-gauge-card.status-amber::before {
        background: #f59e0b;
    }

    .dashboard-page .dashboard-gauge-card.status-green::before,
    .dashboard-page .dashboard-gauge-card.status-over::before {
        background: #16a34a;
    }

    .dashboard-page .dashboard-gauge-body {
        display: grid;
        grid-template-columns: minmax(230px, 1fr) minmax(125px, .55fr);
        align-items: center;
        gap: 12px;
        padding: 7px 12px 10px;
    }

    .dashboard-page .dashboard-gauge-stage {
        position: relative;
        width: 300px;
        max-width: 100%;
        height: 158px;
        margin: 0 auto;
    }


    /* Target completion celebration: shown only when achievement reaches 100%. */
    .dashboard-page .dashboard-gauge-stage {
        overflow: hidden;
    }

    .dashboard-page .gauge-celebration {
        position: absolute;
        inset: -12px 2px 0;
        pointer-events: none;
        z-index: 3;
        overflow: hidden;
        border-radius: 14px;
    }

    .dashboard-page .gauge-celebration-title {
        position: absolute;
        top: 2px;
        left: 50%;
        transform: translateX(-50%);
        padding: 5px 11px;
        border: 1px solid #bbf7d0;
        border-radius: 999px;
        background: #f0fdf4;
        color: #15803d;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(22, 163, 74, .10);
    }

    .dashboard-page .gauge-confetti {
        position: absolute;
        top: -10px;
        width: 7px;
        height: 11px;
        border-radius: 2px;
        opacity: 0;
        animation: gaugeConfettiFall 2.2s ease-in infinite;
    }

    .dashboard-page .gauge-confetti:nth-child(2) { left: 8%; background: #6366f1; animation-delay: .05s; }
    .dashboard-page .gauge-confetti:nth-child(3) { left: 18%; background: #f59e0b; animation-delay: .35s; }
    .dashboard-page .gauge-confetti:nth-child(4) { left: 29%; background: #16a34a; animation-delay: .7s; }
    .dashboard-page .gauge-confetti:nth-child(5) { left: 41%; background: #ec4899; animation-delay: .2s; }
    .dashboard-page .gauge-confetti:nth-child(6) { left: 55%; background: #3b82f6; animation-delay: .55s; }
    .dashboard-page .gauge-confetti:nth-child(7) { left: 68%; background: #f97316; animation-delay: .9s; }
    .dashboard-page .gauge-confetti:nth-child(8) { left: 80%; background: #14b8a6; animation-delay: .4s; }
    .dashboard-page .gauge-confetti:nth-child(9) { left: 92%; background: #a855f7; animation-delay: .75s; }

    @keyframes gaugeConfettiFall {
        0% { transform: translateY(-8px) rotate(0deg); opacity: 0; }
        12% { opacity: .95; }
        100% { transform: translateY(175px) rotate(300deg); opacity: 0; }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-page .gauge-confetti { animation: none; opacity: .7; }
    }

    .dashboard-page .dashboard-gauge-stage svg {
        display: block;
        width: 100%;
        height: 100%;
        overflow: visible;
    }

    .dashboard-page .dashboard-gauge-background {
        fill: none;
        stroke: #edf1f5;
        stroke-width: 17;
        stroke-linecap: round;
    }

    .dashboard-page .dashboard-gauge-segment {
        fill: none;
        stroke-width: 17;
        stroke-linecap: round;
    }

    .dashboard-page .dashboard-gauge-red {
        stroke: #ef4444;
    }

    .dashboard-page .dashboard-gauge-amber {
        stroke: #f59e0b;
    }

    .dashboard-page .dashboard-gauge-green {
        stroke: #16a34a;
    }

    .dashboard-page .dashboard-gauge-over {
        stroke: #0f766e;
        opacity: .65;
    }

    .dashboard-page .dashboard-gauge-needle {
        stroke: #0f172a;
        stroke-width: 3;
        stroke-linecap: round;
    }

    .dashboard-page .dashboard-gauge-tail {
        stroke: #0f172a;
        stroke-width: 5;
        stroke-linecap: round;
    }

    .dashboard-page .dashboard-gauge-center {
        fill: #fff;
        stroke: #0f172a;
        stroke-width: 2.5;
    }

    .dashboard-page .dashboard-gauge-scale {
        fill: #94a3b8;
        font-family: inherit;
        font-size: 7px;
        font-weight: 650;
    }

    .dashboard-page .dashboard-gauge-value {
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

    .dashboard-page .dashboard-gauge-value.muted {
        color: #98a2b3;
        font-size: 20px;
    }

    .dashboard-page .dashboard-gauge-status {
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

    .dashboard-page .dashboard-gauge-status.none {
        background: #f2f4f7;
        color: #667085;
    }

    .dashboard-page .dashboard-gauge-status.red {
        background: #fef2f2;
        color: #b91c1c;
    }

    .dashboard-page .dashboard-gauge-status.amber {
        background: #fffbeb;
        color: #b45309;
    }

    .dashboard-page .dashboard-gauge-status.green {
        background: #ecfdf3;
        color: #15803d;
    }

    .dashboard-page .dashboard-gauge-status.over {
        background: #ecfeff;
        color: #0f766e;
    }

    .dashboard-page .dashboard-gauge-stats {
        display: grid;
        gap: 8px;
    }

    .dashboard-page .dashboard-gauge-stat {
        padding: 8px 9px;
        border: 1px solid #edf1f5;
        border-radius: 8px;
        background: #fafbfc;
    }

    .dashboard-page .dashboard-gauge-stat-label {
        margin-bottom: 3px;
        color: #94a3b8;
        font-size: 7px;
        font-weight: 750;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .dashboard-page .dashboard-gauge-stat-value {
        color: #0f172a;
        font-size: 15px;
        font-weight: 650;
    }

    .dashboard-page .dashboard-gauge-stat-note {
        margin-top: 2px;
        color: #98a2b3;
        font-size: 7px;
    }

    .dashboard-page .dashboard-gauge-footnote {
        grid-column: 1 / -1;
        color: #98a2b3;
        font-size: 7px;
        line-height: 1.35;
        text-align: center;
    }

    .dashboard-page .team-status-neutral .team-list-achievement {
        color: #98a2b3;
    }

    .dashboard-page .team-status-neutral .team-list-progress-bar {
        width: 0 !important;
        background: #cbd5e1;
    }

    .dashboard-page .team-status-neutral .team-list-title {
        color: #64748b;
    }

    @media (max-width: 1000px) {
        .dashboard-page .dashboard-gauge-body {
            grid-template-columns: 1fr;
        }

        .dashboard-page .dashboard-gauge-stage {
            width: 300px;
        }
    }

    @media (max-width: 650px) {
        .dashboard-page .dashboard-gauge-stage {
            width: 100%;
            height: 150px;
        }
    }

    .dashboard-page /* =========================================================
       PERFORMANCE STATUS
       ========================================================= */

    .counsellor-dashboard-grid {
        display: grid;
        grid-template-columns: 1.35fr 2fr;
        gap: 16px;
        margin-top: 16px;
    }.dashboard-page .status-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        height: 100%;
    }.dashboard-page .status-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 340px;
        padding: 18px;
        border-radius: 13px;
        overflow: hidden;
        background: var(--surface);
    }.dashboard-page .status-card-green {
        border: 1px solid var(--success-border);
        background: linear-gradient(
            145deg,
            #f0fdf4,
            #ffffff 70%
        );
    }.dashboard-page .status-card-amber {
        border: 1px solid var(--warning-border);
        background: linear-gradient(
            145deg,
            #fffbeb,
            #ffffff 70%
        );
    }.dashboard-page .status-card-red {
        border: 1px solid var(--danger-border);
        background: linear-gradient(
            145deg,
            #fef2f2,
            #ffffff 70%
        );
    }.dashboard-page .status-card-header {
        position: relative;
        z-index: 1;
    }.dashboard-page .status-card-title {
        font-size: 14px;
        font-weight: 700;
    }.dashboard-page .status-card-green .status-card-title {
        color: var(--success);
    }.dashboard-page .status-card-amber .status-card-title {
        color: var(--warning);
    }.dashboard-page .status-card-red .status-card-title {
        color: var(--danger);
    }.dashboard-page .status-card-subtitle {
        margin-top: 5px;
        color: var(--text-muted);
        font-size: 9px;
        line-height: 1.4;
    }.dashboard-page .status-card-count {
        position: relative;
        z-index: 1;
        margin-top: 15px;
        color: var(--text);
        font-size: 31px;
        font-weight: 750;
    }.dashboard-page .status-card-green .status-card-count {
        color: var(--success);
    }.dashboard-page .status-card-amber .status-card-count {
        color: var(--warning);
    }.dashboard-page .status-card-red .status-card-count {
        color: var(--danger);
    }.dashboard-page .status-card-count-label {
        color: var(--text-muted);
        font-size: 9px;
        margin-top: 2px;
    }.dashboard-page .status-list {
        position: relative;
        z-index: 1;
        margin-top: 18px;
        overflow: auto;
        flex: 1;
        scrollbar-width: thin;
    }.dashboard-page .status-person {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
    }.dashboard-page .status-person:last-child {
        border-bottom: none;
    }.dashboard-page .status-person-info {
        min-width: 0;
    }.dashboard-page .status-person-name {
        color: var(--text);
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }.dashboard-page .status-person-team {
        margin-top: 3px;
        color: var(--text-muted);
        font-size: 9px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }.dashboard-page .status-person-percentage {
        flex-shrink: 0;
        padding: 4px 7px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        background: var(--surface-muted);
        color: var(--text-secondary);
    }.dashboard-page .status-card-green .status-person-percentage {
        background: var(--success-soft);
        color: var(--success);
    }.dashboard-page .status-card-amber .status-person-percentage {
        background: var(--warning-soft);
        color: var(--warning);
    }.dashboard-page .status-card-red .status-person-percentage {
        background: var(--danger-soft);
        color: var(--danger);
    }.dashboard-page .status-empty {
        color: var(--text-muted);
        font-size: 10px;
        padding-top: 10px;
    }.dashboard-page .status-view-all {
        position: relative;
        z-index: 1;
        padding-top: 12px;
        margin-top: 8px;
        border-top: 1px solid var(--border);
        text-align: center;
        font-size: 10px;
        font-weight: 600;
    }.dashboard-page .status-card-green .status-view-all {
        color: var(--success);
    }.dashboard-page .status-card-amber .status-view-all {
        color: var(--warning);
    }.dashboard-page .status-card-red .status-view-all {
        color: var(--danger);
    }@media (prefers-reduced-motion: no-preference) {.dashboard-page .status-card-green:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(22, 163, 74, 0.08);
        }.dashboard-page .status-card-amber:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(217, 119, 6, 0.08);
        }.dashboard-page .status-card-red:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(220, 38, 38, 0.08);
        }
    }.dashboard-page /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 1100px) {
        .counsellor-dashboard-grid {
            grid-template-columns: 1fr;
        }

        .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }@media (max-width: 1000px) {.dashboard-page .sidebar {
            width: 210px;
        }.dashboard-page .main {
            margin-left: 210px;
            width: calc(100% - 210px);
            padding: 24px;
        }.dashboard-page .kpis {
            grid-template-columns: repeat(2, 1fr);
        }.dashboard-page .filters {
            grid-template-columns: repeat(2, 1fr);
        }.dashboard-page .grid-two {
            grid-template-columns: 1fr;
        }.dashboard-page .counsellor-dashboard-grid {
            grid-template-columns: 1fr !important;
        }.dashboard-page .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }@media (max-width: 750px) {.dashboard-page .status-grid {
            grid-template-columns: 1fr;
        }.dashboard-page .status-card {
            min-height: 280px;
        }
    }@media (max-width: 650px) {.dashboard-page .sidebar {
            display: none;
        }.dashboard-page .main {
            margin-left: 0;
            width: 100%;
            padding: 18px;
        }.dashboard-page .topbar {
            align-items: flex-start;
            flex-direction: column;
        }.dashboard-page .kpis,
.dashboard-page .filters {
            grid-template-columns: 1fr;
        }.dashboard-page .teams {
            grid-template-columns: 1fr 1fr;
        }.dashboard-page .application-progress {
            align-items: flex-start;
            flex-direction: column;
        }.dashboard-page .status-grid {
            grid-template-columns: 1fr;
        }
    }


/* =========================================================
   CLICKABLE PERFORMANCE STATUS CARDS
   ========================================================= */
.dashboard-page .status-card.is-clickable {
    cursor: pointer;
    outline: none;
}
.dashboard-page .status-card.is-clickable:focus-visible {
    box-shadow: 0 0 0 3px rgba(37,99,235,.13), 0 12px 28px rgba(15,23,42,.08);
}
.dashboard-page .status-card.is-clickable::after {
    content: "View counsellors";
    position: absolute;
    right: 14px;
    bottom: 12px;
    color: #94a3b8;
    font-size: 8px;
    font-weight: 650;
    letter-spacing: .03em;
    opacity: .9;
    transition: color .18s ease, transform .18s ease;
}
.dashboard-page .status-card.is-clickable:hover::after {
    color: #475569;
    transform: translateX(-2px);
}
.dashboard-page .performance-status-modal {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 22px;
    background: rgba(15,23,42,.48);
    backdrop-filter: blur(4px);
}
.dashboard-page .performance-status-modal[hidden] { display: none; }
.dashboard-page .performance-status-dialog {
    width: min(920px, 100%);
    max-height: min(760px, calc(100vh - 44px));
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    box-shadow: 0 24px 65px rgba(15,23,42,.22);
}
.dashboard-page .performance-status-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 18px 20px;
    border-bottom: 1px solid #eef2f7;
}
.dashboard-page .performance-status-modal-title {
    color: #0f172a;
    font-size: 16px;
    font-weight: 750;
}
.dashboard-page .performance-status-modal-subtitle {
    margin-top: 4px;
    color: #94a3b8;
    font-size: 9px;
    line-height: 1.45;
}
.dashboard-page .performance-status-modal-close {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    border: 1px solid #e5e7eb;
    border-radius: 9px;
    background: #fff;
    color: #64748b;
    font-size: 17px;
    line-height: 1;
    cursor: pointer;
}
.dashboard-page .performance-status-modal-close:hover { background: #f8fafc; color: #0f172a; }
.dashboard-page .performance-status-modal-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 20px;
    background: #fbfcfe;
    border-bottom: 1px solid #eef2f7;
}
.dashboard-page .performance-status-modal-count { color: #475569; font-size: 9px; font-weight: 700; }
.dashboard-page .performance-status-modal-context { color: #94a3b8; font-size: 8px; text-align: right; }
.dashboard-page .performance-status-modal-body { overflow: auto; padding: 14px 20px 18px; }
.dashboard-page .performance-status-table-wrap { overflow-x: auto; }
.dashboard-page .performance-status-table { width: 100%; border-collapse: collapse; min-width: 620px; }
.dashboard-page .performance-status-table th {
    padding: 10px 11px;
    color: #94a3b8;
    background: #f8fafc;
    border-bottom: 1px solid #e8edf3;
    font-size: 8px;
    font-weight: 750;
    letter-spacing: .07em;
    text-align: left;
    text-transform: uppercase;
}
.dashboard-page .performance-status-table td {
    padding: 12px 11px;
    border-bottom: 1px solid #edf1f5;
    color: #475569;
    font-size: 10px;
    vertical-align: middle;
}
.dashboard-page .performance-status-table tbody tr:hover { background: #fbfdff; }
.dashboard-page .performance-status-name { color: #0f172a; font-weight: 700; }
.dashboard-page .performance-status-team { margin-top: 3px; color: #94a3b8; font-size: 8px; }
.dashboard-page .performance-status-number { color: #0f172a; font-weight: 650; }
.dashboard-page .performance-status-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 7px;
    border-radius: 999px;
    font-size: 8px;
    font-weight: 750;
}
.dashboard-page .performance-status-pill.green { background: #ecfdf3; color: #15803d; }
.dashboard-page .performance-status-pill.amber { background: #fffbeb; color: #b45309; }
.dashboard-page .performance-status-pill.red { background: #fef2f2; color: #b91c1c; }
.dashboard-page .performance-status-empty { padding: 42px 20px; text-align: center; color: #94a3b8; font-size: 10px; }
.dashboard-page.modal-open { overflow: hidden; }
@media (max-width: 650px) {
    .dashboard-page .performance-status-modal { padding: 10px; }
    .dashboard-page .performance-status-dialog { max-height: calc(100vh - 20px); border-radius: 14px; }
    .dashboard-page .performance-status-modal-header,
    .dashboard-page .performance-status-modal-toolbar,
    .dashboard-page .performance-status-modal-body { padding-left: 14px; padding-right: 14px; }
    .dashboard-page .performance-status-modal-context { display: none; }
}

/* ------------------------------------------------------------
   DASHBOARD POLISH
------------------------------------------------------------ */
.dashboard-page { width: 100%; }
.dashboard-page .topbar { margin-bottom: 22px; }
.dashboard-page .page-title h2 { font-size: 26px; font-weight: 650; }
.dashboard-page .page-title p { font-size: 12px; }
.dashboard-page .filters,
.dashboard-page .section-card,
.dashboard-page .card,
.dashboard-page .status-card { border-color: #e6ebf2; box-shadow: 0 3px 14px rgba(15,23,42,.045); }
.dashboard-page .filters { padding: 16px; gap: 12px; }
.dashboard-page .filter select { min-height: 42px; font-size: 12px; }
.dashboard-page .kpis { gap: 12px; }
.dashboard-page .card { padding: 18px; }
.dashboard-page .card-value { font-size: 25px; font-weight: 400; letter-spacing: -.015em; }
.dashboard-page .card-label { font-size: 9px; font-weight: 650; }
.dashboard-page .card-small { font-size: 9px; }
.dashboard-page .section-card { padding: 19px; }
.dashboard-page .section-header { margin-bottom: 15px; }
.dashboard-page .section-header h3 { font-size: 13px; font-weight: 650; }
.dashboard-page .section-header span { font-size: 9px; }
.dashboard-page .team { padding: 13px; }
.dashboard-page .team-value { font-size: 20px; font-weight: 500; }
.dashboard-page .progress-ring-value { font-size: 27px; font-weight: 400; }
.dashboard-page .progress-ring-label,
.dashboard-page .progress-stat-label { font-weight: 500; }
.dashboard-page .progress-stat-value { font-size: 18px; font-weight: 400; }
.dashboard-page .status-card-count { font-size: 28px; font-weight: 500; }
@media (max-width: 900px) { .dashboard-page .kpis { grid-template-columns: repeat(2, minmax(0,1fr)); } }
@media (max-width: 700px) { .dashboard-page .kpis { grid-template-columns: 1fr; } }



.performance-status-modal{
    position:fixed!important;
    inset:0!important;
    z-index:99999!important;
    display:flex!important;
    align-items:center!important;
    justify-content:center!important;
    padding:22px!important;
    background:rgba(15,23,42,.48)!important;
    backdrop-filter:blur(4px)!important;
}
.performance-status-modal[hidden]{
    display:none!important;
}
.performance-status-dialog{
    width:min(920px,100%)!important;
    max-height:min(760px,calc(100vh - 44px))!important;
    display:flex!important;
    flex-direction:column!important;
    overflow:hidden!important;
    background:#fff!important;
    border:1px solid #e5e7eb!important;
    border-radius:16px!important;
    box-shadow:0 24px 65px rgba(15,23,42,.22)!important;
}


    /* =========================================================
       PERFORMANCE STATUS MODAL — FINAL POLISH
       ========================================================= */

    .performance-status-modal,
    .performance-status-modal * {
        box-sizing: border-box;
    }

    .performance-status-modal {
        position: fixed !important;
        inset: 0 !important;
        z-index: 99999 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 24px !important;
        background: rgba(15,23,42,.58) !important;
        backdrop-filter: blur(7px) !important;
    }

    .performance-status-modal[hidden] {
        display: none !important;
    }

    .performance-status-dialog {
        width: min(980px, calc(100vw - 48px)) !important;
        max-height: min(760px, calc(100vh - 48px)) !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        background: #fff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 18px !important;
        box-shadow: 0 30px 80px rgba(15,23,42,.25) !important;
    }

    .performance-status-modal-header {
        display: flex !important;
        align-items: flex-start !important;
        justify-content: space-between !important;
        gap: 18px !important;
        padding: 20px 22px 16px !important;
        background: #fff !important;
        border-bottom: 1px solid #edf1f5 !important;
    }

    .performance-status-modal-heading {
        display: flex !important;
        align-items: flex-start !important;
        gap: 12px !important;
        min-width: 0 !important;
    }

    .performance-status-modal-accent {
        width: 4px !important;
        min-width: 4px !important;
        height: 42px !important;
        border-radius: 999px !important;
        background: #2563eb !important;
    }

    .performance-status-modal-accent.green { background: #16a34a !important; }
    .performance-status-modal-accent.amber { background: #d97706 !important; }
    .performance-status-modal-accent.red { background: #dc2626 !important; }

    .performance-status-modal-title {
        margin: 0 !important;
        color: #0f172a !important;
        font-size: 17px !important;
        line-height: 1.25 !important;
        font-weight: 750 !important;
    }

    .performance-status-modal-subtitle {
        margin-top: 5px !important;
        color: #64748b !important;
        font-size: 10px !important;
        line-height: 1.45 !important;
    }

    .performance-status-modal-close {
        width: 36px !important;
        height: 36px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 auto !important;
        border: 1px solid #dfe5ec !important;
        border-radius: 10px !important;
        background: #fff !important;
        color: #64748b !important;
        font-size: 19px !important;
        line-height: 1 !important;
        cursor: pointer !important;
    }

    .performance-status-modal-close:hover {
        background: #f8fafc !important;
        color: #0f172a !important;
        border-color: #cbd5e1 !important;
    }

    .performance-status-modal-toolbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 14px !important;
        padding: 11px 22px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #edf1f5 !important;
    }

    .performance-status-modal-count {
        color: #334155 !important;
        font-size: 10px !important;
        font-weight: 750 !important;
    }

    .performance-status-modal-context {
        color: #64748b !important;
        font-size: 9px !important;
        text-align: right !important;
    }

    .performance-status-modal-body {
        min-height: 220px !important;
        max-height: 540px !important;
        overflow: auto !important;
        padding: 14px 16px 18px !important;
        background: #fff !important;
    }

    .performance-status-table-wrap {
        overflow-x: auto !important;
    }

    .performance-status-table {
        width: 100% !important;
        min-width: 700px !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
    }

    .performance-status-table th {
        padding: 10px 11px !important;
        color: #94a3b8 !important;
        background: #f8fafc !important;
        border-top: 1px solid #e8edf3 !important;
        border-bottom: 1px solid #e8edf3 !important;
        font-size: 8px !important;
        font-weight: 750 !important;
        letter-spacing: .08em !important;
        text-align: left !important;
        text-transform: uppercase !important;
    }

    .performance-status-table td {
        padding: 12px 11px !important;
        background: #fff !important;
        border-bottom: 1px solid #edf1f5 !important;
        color: #475569 !important;
        font-size: 10px !important;
        vertical-align: middle !important;
    }

    .performance-status-table tbody tr:hover td {
        background: #fbfdff !important;
    }

    .performance-status-name {
        color: #0f172a !important;
        font-size: 10px !important;
        font-weight: 700 !important;
    }

    .performance-status-team {
        margin-top: 3px !important;
        color: #94a3b8 !important;
        font-size: 8px !important;
    }

    .performance-status-number {
        color: #0f172a !important;
        font-weight: 650 !important;
    }

    .performance-status-pill {
        display: inline-flex !important;
        align-items: center !important;
        padding: 5px 8px !important;
        border-radius: 999px !important;
        font-size: 8px !important;
        font-weight: 750 !important;
    }

    .performance-status-pill.green {
        background: #ecfdf3 !important;
        color: #15803d !important;
    }

    .performance-status-pill.amber {
        background: #fffbeb !important;
        color: #b45309 !important;
    }

    .performance-status-pill.red {
        background: #fef2f2 !important;
        color: #b91c1c !important;
    }

    .performance-status-empty {
        min-height: 270px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 30px 20px !important;
        color: #64748b !important;
        font-size: 10px !important;
        text-align: center !important;
    }

    @media (max-width: 700px) {
        .performance-status-modal {
            padding: 10px !important;
        }

        .performance-status-dialog {
            width: calc(100vw - 20px) !important;
            max-height: calc(100vh - 20px) !important;
            border-radius: 14px !important;
        }

        .performance-status-modal-header {
            padding: 16px !important;
        }

        .performance-status-modal-toolbar,
        .performance-status-modal-body {
            padding-left: 14px !important;
            padding-right: 14px !important;
        }

        .performance-status-modal-context {
            display: none !important;
        }
    }


    .performance-status-modal {
        position: fixed !important;
        inset: 0 !important;
        z-index: 99999 !important;
    }

    .performance-status-modal[hidden] {
        display: none !important;
    }

    /* =========================================================
       COUNSELLOR DETAIL MODAL
       ========================================================= */

    .performance-status-name-button {
        padding: 0 !important;
        border: 0 !important;
        background: transparent !important;
        color: #0f172a !important;
        font-family: inherit !important;
        font-size: 10px !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
        text-align: left !important;
        cursor: pointer !important;
    }
    .performance-status-name-button:hover { color:#2563eb !important; text-decoration:underline !important; text-underline-offset:3px !important; }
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
    @media (max-width:700px){ .performance-counsellor-detail{padding:10px !important;} .performance-counsellor-detail-dialog{width:calc(100vw - 20px) !important; max-height:calc(100vh - 20px) !important;} .performance-counsellor-detail-performance,.performance-counsellor-detail-grid{grid-template-columns:1fr !important;} .performance-counsellor-detail-card.full{grid-column:auto !important;} }

    .dashboard-page .health-row.health-not-reported,
    .dashboard-page .health-row.health-no-target {
        background: #f8fafc;
        color: #64748b;
    }

    .dashboard-page .health-row.health-not-reported .health-dot {
        background: #64748b;
    }

    .dashboard-page .health-row.health-no-target .health-dot {
        background: #cbd5e1;
    }

    .dashboard-page .health-row.health-not-reported .health-label {
        color: #475569;
    }

    .dashboard-page .health-row.health-no-target .health-label {
        color: #64748b;
    }


/* =========================================================
   SUPER ADMIN DASHBOARD — VISUAL REDESIGN OVERRIDES
   Inline in this Blade file so no npm/Vite build is required.
   UI only: existing Blade data, forms, routes and JS are untouched.
   ========================================================= */
.dashboard-page {
    --sa-ink: #14213b;
    --sa-muted: #71819a;
    --sa-line: #e5ebf4;
    --sa-blue: #315efb;
    --sa-blue-dark: #1d3fae;
    --sa-bg: #f3f6fc;
    width: 100%;
    max-width: 1700px;
    margin: 0 auto;
    padding: 8px 2px 34px;
    color: var(--sa-ink);
}
.dashboard-page .topbar {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin: 0 0 22px;
    padding: 27px 30px;
    border: 1px solid #dce6f8;
    border-radius: 20px;
    background: linear-gradient(115deg, #14294d 0%, #1e4382 62%, #315efb 100%);
    box-shadow: 0 14px 32px rgba(26, 58, 112, .16);
}
.dashboard-page .topbar::after {
    content: "";
    position: absolute;
    width: 260px;
    height: 260px;
    right: 10%;
    top: -175px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 50%;
    box-shadow: 0 0 0 28px rgba(255,255,255,.035), 0 0 0 58px rgba(255,255,255,.025);
    pointer-events: none;
}
.dashboard-page .page-title,
.dashboard-page .live { position: relative; z-index: 1; }
.dashboard-page .page-title h2 {
    margin: 0;
    color: #fff;
    font-size: clamp(25px, 3vw, 34px);
    font-weight: 800;
    letter-spacing: -.045em;
    line-height: 1.15;
}
.dashboard-page .page-title p {
    margin: 8px 0 0;
    color: rgba(235,242,255,.82);
    font-size: 13px;
    letter-spacing: .01em;
}
.dashboard-page .live {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 15px;
    border: 1px solid rgba(167,243,208,.45);
    border-radius: 999px;
    background: rgba(7, 35, 73, .28);
    color: #d1fae5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .09em;
}
/* Blinking live indicator */
.dashboard-page .live-dot {
    width: 8px;
    height: 8px;
    flex: 0 0 8px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 5px rgba(52,211,153,.15);
    animation: dashboardLiveBlink 1.2s ease-in-out infinite;
}
@keyframes dashboardLiveBlink {
    0%, 100% { opacity: 1; transform: scale(1); box-shadow: 0 0 0 5px rgba(52,211,153,.15); }
    50% { opacity: .35; transform: scale(.78); box-shadow: 0 0 0 8px rgba(52,211,153,.06); }
}
@media (prefers-reduced-motion: reduce) {
    .dashboard-page .live-dot { animation: none; }
}
.dashboard-page .filters {
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 16px;
    padding: 20px;
    margin: 0 0 17px;
    border: 1px solid #e1e8f3;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(28,48,82,.055);
}
.dashboard-page .filter label {
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .09em;
    margin-bottom: 8px;
}
.dashboard-page .filter select {
    min-height: 46px;
    padding: 11px 13px;
    border: 1px solid #dce5f1;
    border-radius: 10px;
    background: #f8faff;
    color: #1e2d47;
    font-size: 13px;
    font-weight: 600;
}
.dashboard-page .filter select:hover,
.dashboard-page .filter select:focus {
    border-color: #8da9ff;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(49,94,251,.09);
}
.dashboard-page .filter input[type="date"] {
    width: 100%;
    min-height: 46px;
    padding: 11px 13px;
    border: 1px solid #dce5f1;
    border-radius: 10px;
    background: #f8faff;
    color: #1e2d47;
    font-family: inherit;
    font-size: 13px;
    font-weight: 500;
}
.dashboard-page .filter input[type="date"]:hover,
.dashboard-page .filter input[type="date"]:focus {
    border-color: #8da9ff;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(49,94,251,.09);
    outline: none;
}
.dashboard-page .filters [hidden] {
    display: none !important;
}
.dashboard-page .custom-range-apply button {
    width: 100%;
    min-height: 46px;
    padding: 10px 14px;
    border: 1px solid #2456d9;
    border-radius: 10px;
    background: #315efb;
    color: #fff;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s ease, box-shadow .2s ease;
}
.dashboard-page .custom-range-apply button:hover {
    background: #244fd8;
    box-shadow: 0 4px 12px rgba(49,94,251,.18);
}
.dashboard-page .kpis {
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 15px;
    margin-top: 15px;
}
.dashboard-page .card {
    min-height: 150px;
    padding: 21px 21px 19px;
    border: 1px solid #e3eaf4;
    border-radius: 17px;
    background: linear-gradient(145deg,#fff 0%,#fff 70%,#f7f9ff 100%);
    box-shadow: 0 8px 22px rgba(24,43,76,.055);
    transition: transform .2s ease, box-shadow .2s ease;
}
.dashboard-page .card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 30px rgba(24,43,76,.11);
}
.dashboard-page .card::before { height: 4px; opacity: 1; }
.dashboard-page .card::after {
    width: 116px;
    height: 116px;
    right: -58px;
    top: -58px;
    background: #edf3ff;
    opacity: .95;
}
.dashboard-page .card-label {
    color: #64748b;
    font-size: 10px;
    font-weight: 850;
    letter-spacing: .105em;
}
.dashboard-page .card-value {
    margin-top: 15px;
    color: #14213b;
    font-size: clamp(28px, 2.5vw, 34px);
    font-weight: 800;
    letter-spacing: -.045em;
}
.dashboard-page .card-small {
    margin-top: 8px;
    color: #8190a7;
    font-size: 11px;
    font-weight: 550;
}
.dashboard-page .card:nth-child(1)::before { background: #64748b; }
.dashboard-page .card:nth-child(2)::before { background: #3b6df6; }
.dashboard-page .card:nth-child(3)::before { background: #16a36a; }
.dashboard-page .card:nth-child(4)::before { background: #e99a28; }
.dashboard-page .card:nth-child(5)::before { background: #16a36a; }
.dashboard-page .card:nth-child(6)::before { background: #e99a28; }
.dashboard-page .card:nth-child(7)::before { background: #e34d58; }
.dashboard-page .grid-two {
    grid-template-columns: minmax(0,1.45fr) minmax(330px,1fr);
    gap: 18px;
    margin-top: 20px;
}
.dashboard-page .section-card {
    padding: 23px;
    border: 1px solid #e2e9f3;
    border-radius: 18px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(24,43,76,.05);
}
.dashboard-page .section-header {
    align-items: flex-start;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid #edf1f7;
}
.dashboard-page .section-header h3 {
    margin: 0;
    color: #172744;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: -.02em;
}
.dashboard-page .section-header span,
.dashboard-page .dashboard-section-context {
    color: #8492a8;
    font-size: 10px;
    font-weight: 650;
}
.dashboard-page .trend-chart-wrap {
    height: 310px;
    border: 1px solid #e8eef7;
    border-radius: 14px;
    background: linear-gradient(180deg,#f9fbff 0%,#fff 85%);
}
.dashboard-page .application-progress {
    min-height: 260px;
    gap: 30px;
}
.dashboard-page .progress-ring {
    width: 172px;
    height: 172px;
    box-shadow: 0 12px 28px rgba(22,163,74,.12);
}
.dashboard-page .progress-ring::before { inset: 13px; }
.dashboard-page .progress-ring-value { font-size: 31px; font-weight: 850; }
.dashboard-page .progress-stat {
    padding: 11px 0 11px 13px;
    border-left-width: 3px;
}
.dashboard-page .progress-stat-value { font-size: 21px; font-weight: 800; }
.dashboard-page .dashboard-team-health-grid {
    display: grid;
    grid-template-columns: minmax(0,1.35fr) minmax(300px,.85fr);
    gap: 18px;
    margin-top: 20px;
    align-items: stretch;
}
.dashboard-page .dashboard-team-performance,
.dashboard-page .dashboard-performance-health { min-width: 0; }
.dashboard-page .team-list { display: grid; gap: 12px; }
.dashboard-page .team-list-row {
    display: grid;
    grid-template-columns: minmax(0,1fr) 72px 112px;
    align-items: center;
    gap: 14px;
    padding: 13px 14px;
    border: 1px solid #edf1f6;
    border-radius: 12px;
    background: #fbfcff;
    transition: border-color .18s ease, transform .18s ease, box-shadow .18s ease;
}
.dashboard-page .team-list-row:hover {
    transform: translateY(-2px);
    border-color: #d7e2f5;
    box-shadow: 0 7px 16px rgba(25,45,80,.06);
}
.dashboard-page .team-list-title {
    color: #263650;
    font-size: 12px;
    font-weight: 800;
}
.dashboard-page .team-list-progress {
    height: 8px;
    margin-top: 9px;
    overflow: hidden;
    border-radius: 999px;
    background: #e9eef6;
}
.dashboard-page .team-list-progress-bar { height: 100%; border-radius: inherit; }
.dashboard-page .team-status-good .team-list-progress-bar { background: linear-gradient(90deg,#16a36a,#34c58a); }
.dashboard-page .team-status-amber .team-list-progress-bar { background: linear-gradient(90deg,#e69a25,#f5bd58); }
.dashboard-page .team-status-risk .team-list-progress-bar { background: linear-gradient(90deg,#df4b4b,#f07878); }
.dashboard-page .team-list-achievement {
    color: #1d2c46;
    font-size: 13px;
    font-weight: 850;
    text-align: right;
}
.dashboard-page .team-list-result {
    color: #64748b;
    font-size: 11px;
    text-align: right;
    white-space: nowrap;
}
.dashboard-page .team-achieved { color: #243550; font-weight: 800; }
.dashboard-page .team-target { color: #8794a8; font-weight: 650; }
.dashboard-page .health-list { display: grid; gap: 11px; }
.dashboard-page .health-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 16px;
    border: 1px solid #e9eef5;
    border-radius: 12px;
    background: #fbfcff;
}
.dashboard-page .health-label { color: #34445e; font-size: 12px; font-weight: 750; }
.dashboard-page .health-row strong { color: #172744; font-size: 19px; font-weight: 850; }
.dashboard-page .health-row.health-green { background: #f0fbf5; border-color: #d5f2e1; }
.dashboard-page .health-row.health-amber { background: #fff9ed; border-color: #f7e7c5; }
.dashboard-page .health-row.health-red { background: #fff3f3; border-color: #f8dddd; }
.dashboard-page .health-row.health-not-reported,
.dashboard-page .health-row.health-no-target { background: #f6f8fb; }
.dashboard-page .table-wrap { border: 1px solid #e7edf5; border-radius: 13px; overflow-x: auto; }
.dashboard-page table { border-collapse: separate; border-spacing: 0; }
.dashboard-page th {
    padding: 13px 14px;
    color: #687991;
    background: #f5f8fd;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: .08em;
}
.dashboard-page td { padding: 13px 14px; color: #45556e; font-size: 11px; border-bottom: 1px solid #edf1f6; }
.dashboard-page tbody tr:hover { background: #f7faff; }
.dashboard-page .badge { padding: 5px 9px; font-size: 9px; }
.dashboard-page .status-grid { gap: 14px; }
.dashboard-page .status-card { border-radius: 15px; padding: 19px; box-shadow: 0 6px 18px rgba(25,45,80,.045); }
.dashboard-page .status-card-title { font-size: 14px; font-weight: 850; }
.dashboard-page .status-card-count { font-size: 34px; font-weight: 850; }
.dashboard-page .status-person { padding: 12px 0; }
.dashboard-page .status-person-name { font-size: 11px; font-weight: 750; }
.dashboard-page .performance-status-modal,
.dashboard-page .performance-counsellor-detail { z-index: 100000; }
@media (max-width: 1100px) {
    .dashboard-page .dashboard-team-health-grid { grid-template-columns: 1fr; }
    .dashboard-page .grid-two { grid-template-columns: 1fr; }
}
@media (max-width: 850px) {
    .dashboard-page .kpis { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .dashboard-page .filters { grid-template-columns: repeat(2,minmax(0,1fr)); }
}
@media (max-width: 600px) {
    .dashboard-page { padding: 4px 0 24px; }
    .dashboard-page .topbar { align-items: flex-start; flex-direction: column; padding: 22px; border-radius: 15px; }
    .dashboard-page .live { align-self: flex-start; }
    .dashboard-page .filters { grid-template-columns: 1fr; padding: 15px; }
    .dashboard-page .kpis { grid-template-columns: 1fr 1fr; gap: 10px; }
    .dashboard-page .card { min-height: 132px; padding: 16px; }
    .dashboard-page .card-value { font-size: 25px; }
    .dashboard-page .section-card { padding: 16px; }
    .dashboard-page .team-list-row { grid-template-columns: minmax(0,1fr) 58px; gap: 8px; }
    .dashboard-page .team-list-result { grid-column: 1 / -1; text-align: left; padding-left: 2px; }
    .dashboard-page .application-progress { flex-direction: column; align-items: center; padding: 15px 0; }
    .dashboard-page .progress-summary { width: 100%; grid-template-columns: 1fr 1fr; }
}
@media (max-width: 390px) {
    .dashboard-page .kpis { grid-template-columns: 1fr; }
}



/* ==========================================================
   FINAL CLEAN LAYOUT — reduce visual clutter and long panels
   UI only. Existing Blade logic, routes and JavaScript remain.
   ========================================================== */
.dashboard-page {
    --sa-ink: #17263f;
    --sa-muted: #718096;
    --sa-line: #e7edf4;
    --sa-blue: #3568d4;
    background: transparent;
    color: var(--sa-ink);
    max-width: 1600px;
    margin: 0 auto;
    padding: 8px 4px 36px;
}

/* Quiet, compact page header */
.dashboard-page .topbar {
    padding: 22px 26px;
    margin-bottom: 18px;
    border: 1px solid #dfe7f2;
    border-radius: 14px;
    background: linear-gradient(110deg, #172b4d 0%, #244a82 100%);
    box-shadow: 0 7px 20px rgba(23, 43, 77, .10);
}
.dashboard-page .topbar::after { opacity: .35; }
.dashboard-page .page-title h2 {
    font-size: clamp(23px, 2.2vw, 29px);
    letter-spacing: -.035em;
    font-weight: 750;
}
.dashboard-page .page-title p { font-size: 12px; }

/* Filters: one calm compact panel */
.dashboard-page .filters {
    padding: 16px 18px;
    margin-bottom: 14px;
    gap: 12px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(23, 43, 77, .035);
}
.dashboard-page .filter label {
    font-size: 10px;
    margin-bottom: 6px;
    letter-spacing: .065em;
}
.dashboard-page .filter select {
    min-height: 41px;
    font-size: 12px;
    border-radius: 8px;
}

/* KPI cards: shorter, consistent, less decorative */
.dashboard-page .kpis {
    gap: 12px;
    margin-top: 12px;
}
.dashboard-page .card {
    min-height: 126px;
    padding: 17px 18px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(23, 43, 77, .04);
    background: #fff;
}
.dashboard-page .card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(23, 43, 77, .075);
}
.dashboard-page .card::before { height: 3px; }
.dashboard-page .card::after {
    width: 82px;
    height: 82px;
    right: -42px;
    top: -42px;
    opacity: .55;
}
.dashboard-page .card-label {
    font-size: 9px;
    letter-spacing: .075em;
}
.dashboard-page .card-value {
    margin-top: 11px;
    font-size: clamp(24px, 2vw, 29px);
    font-weight: 750;
}
.dashboard-page .card-small { margin-top: 5px; font-size: 10px; }

/* Chart panels: same visual language and reduced empty space */
.dashboard-page .grid-two {
    gap: 15px;
    margin-top: 16px;
    grid-template-columns: minmax(0, 1.25fr) minmax(320px, .9fr);
}
.dashboard-page .section-card {
    padding: 19px;
    border-radius: 14px;
    box-shadow: 0 3px 13px rgba(23, 43, 77, .04);
}
.dashboard-page .section-header {
    margin-bottom: 13px;
    padding-bottom: 11px;
}
.dashboard-page .section-header h3 {
    font-size: 14px;
    font-weight: 750;
}
.dashboard-page .trend-chart-wrap {
    height: 260px;
    border-radius: 11px;
}
.dashboard-page .application-progress {
    min-height: 220px;
    gap: 18px;
}
.dashboard-page .progress-ring {
    width: 148px;
    height: 148px;
}
.dashboard-page .progress-ring-value { font-size: 27px; }

/* Team performance + health: compact side-by-side panels */
.dashboard-page .dashboard-team-health-grid {
    grid-template-columns: minmax(0, 1.2fr) minmax(280px, .8fr);
    gap: 15px;
    margin-top: 16px;
    align-items: start;
}
.dashboard-page .dashboard-team-performance,
.dashboard-page .dashboard-performance-health {
    min-width: 0;
}
.dashboard-page .team-list { gap: 8px; }
.dashboard-page .team-list-row {
    grid-template-columns: minmax(0, 1fr) 66px 92px;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    background: #fff;
}
.dashboard-page .team-list-title { font-size: 11px; }
.dashboard-page .team-list-progress { height: 7px; margin-top: 7px; }
.dashboard-page .team-list-achievement { font-size: 12px; }
.dashboard-page .team-list-result { font-size: 10px; }
.dashboard-page .health-list { gap: 8px; }
.dashboard-page .health-row {
    padding: 11px 13px;
    border-radius: 10px;
}
.dashboard-page .health-label { font-size: 11px; }
.dashboard-page .health-row strong { font-size: 17px; }
.dashboard-page .health-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 7px 12px;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid #edf1f6;
}
.dashboard-page .health-legend span {
    color: #7b8798;
    font-size: 9px;
    line-height: 1.5;
}

/* Counsellor section: avoid three narrow, very tall columns.
   Put the ranking table first, then three compact status panels. */
.dashboard-page .counsellor-dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
    margin-top: 16px;
    align-items: start;
}
.dashboard-page .counsellor-dashboard-grid > .section-card {
    width: 100%;
    min-width: 0;
}
.dashboard-page .counsellor-dashboard-grid .table-wrap {
    max-height: 390px;
    overflow: auto;
}
.dashboard-page .counsellor-dashboard-grid table {
    width: 100%;
    min-width: 600px;
}
.dashboard-page .counsellor-dashboard-grid th {
    position: sticky;
    top: 0;
    z-index: 2;
}
.dashboard-page .status-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    height: auto;
    align-items: stretch;
}
.dashboard-page .status-card {
    min-width: 0;
    min-height: 0;
    height: auto;
    padding: 16px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(23, 43, 77, .035);
}
.dashboard-page .status-card-header { min-height: 42px; }
.dashboard-page .status-card-title { font-size: 13px; }
.dashboard-page .status-card-subtitle { font-size: 10px; }
.dashboard-page .status-card-count {
    margin-top: 8px;
    font-size: 28px;
}
.dashboard-page .status-card-count-label { font-size: 10px; }
.dashboard-page .status-list {
    flex: initial;
    max-height: 185px;
    margin-top: 10px;
    overflow-y: auto;
    scrollbar-width: thin;
}
.dashboard-page .status-person {
    gap: 10px;
    padding: 9px 0;
}
.dashboard-page .status-person-name { font-size: 10px; }
.dashboard-page .status-person-team { font-size: 9px; }
.dashboard-page .status-person-percentage { font-size: 9px; }
.dashboard-page .status-empty { font-size: 10px; }
.dashboard-page .status-view-all { padding-top: 9px; margin-top: 6px; }

/* Tables: legible, not oversized */
.dashboard-page .table-wrap {
    border-radius: 11px;
}
.dashboard-page table { width: 100%; }
.dashboard-page th {
    padding: 11px 13px;
    font-size: 9px;
}
.dashboard-page td {
    padding: 10px 13px;
    font-size: 11px;
}
.dashboard-page tbody tr:hover { background: #f7f9fd; }

/* Tablet and mobile layouts */
@media (max-width: 1100px) {
    .dashboard-page .grid-two,
    .dashboard-page .dashboard-team-health-grid {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 850px) {
    .dashboard-page .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .dashboard-page .filters { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .dashboard-page .status-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .dashboard-page .topbar { padding: 18px; }
    .dashboard-page .filters { grid-template-columns: 1fr; }
    .dashboard-page .kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .dashboard-page .status-grid { grid-template-columns: 1fr; }
    .dashboard-page .status-list { max-height: 220px; }
    .dashboard-page .team-list-row {
        grid-template-columns: minmax(0, 1fr) 58px;
    }
    .dashboard-page .team-list-result {
        grid-column: 1 / -1;
        text-align: left;
    }
}
@media (max-width: 390px) {
    .dashboard-page .kpis { grid-template-columns: 1fr; }
}


/* =========================================================
   COMPACT TEAM PERFORMANCE + PERFORMANCE HEALTH LAYOUT
   UI-only section redesign; existing data and calculations retained.
   ========================================================= */
.dashboard-page .dashboard-overview-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 20px;
    align-items: stretch;
    margin-top: 18px;
}
.dashboard-page .dashboard-overview-card {
    min-width: 0;
    min-height: 410px;
    padding: 22px 20px;
    border: 1px solid #e1e7f0;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(15,23,42,.045);
}
.dashboard-page .dashboard-overview-card .section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 0 0 21px;
    padding: 0 0 14px;
    border-bottom: 1px solid #edf1f6;
}
.dashboard-page .dashboard-overview-card .section-header h3 {
    margin: 0;
    color: #172744;
    font-size: 16px;
    font-weight: 750;
}
.dashboard-page .dashboard-overview-card .section-header span {
    color: #7b879b;
    font-size: 12px;
    font-weight: 500;
    text-align: right;
}

/* Performance health: four compact cards */
.dashboard-page .health-band-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}
.dashboard-page .health-band-card {
    min-width: 0;
    min-height: 122px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 17px 15px;
    border: 1px solid #e0e6ef;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(15,23,42,.045);
}
.dashboard-page .health-band-label {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    color: #334155;
    font-size: 12px;
    font-weight: 550;
    line-height: 1.4;
}
.dashboard-page .health-band-dot {
    width: 10px;
    height: 10px;
    flex: 0 0 10px;
    margin-top: 4px;
    border-radius: 50%;
}
.dashboard-page .health-band-card strong {
    display: block;
    margin-top: 9px;
    color: #111827;
    font-size: 27px;
    font-weight: 800;
    line-height: 1;
}
.dashboard-page .health-band-green .health-band-dot { background: #15934b; }
.dashboard-page .health-band-yellow .health-band-dot { background: #c2760b; }
.dashboard-page .health-band-red .health-band-dot { background: #df3b32; }
.dashboard-page .health-band-neutral .health-band-dot { background: #a8b1bf; }
.dashboard-page .health-unreported-note {
    margin-top: 14px;
    color: #79869a;
    font-size: 10px;
    text-align: right;
}

/* Team performance: horizontal progress bars */
.dashboard-page .team-performance-list {
    display: grid;
    gap: 18px;
}
.dashboard-page .team-performance-row {
    min-width: 0;
    display: grid;
    gap: 8px;
}
.dashboard-page .team-performance-heading {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 12px;
    min-width: 0;
}
.dashboard-page .team-performance-name {
    min-width: 0;
    color: #253247;
    font-size: 13px;
    font-weight: 600;
}
.dashboard-page .team-performance-numbers {
    flex: 0 0 auto;
    color: #536176;
    font-size: 12px;
    white-space: nowrap;
}
.dashboard-page .team-performance-numbers strong {
    color: #111827;
    font-size: 12px;
    font-weight: 800;
}
.dashboard-page .team-performance-track {
    width: 100%;
    height: 5px;
    overflow: hidden;
    border-radius: 999px;
    background: #edf1f6;
}
.dashboard-page .team-performance-fill {
    height: 100%;
    min-width: 0;
    border-radius: inherit;
    transition: width .35s ease;
}
.dashboard-page .team-performance-row.team-status-good .team-performance-track { background: #e1f4e8; }
.dashboard-page .team-performance-row.team-status-good .team-performance-fill { background: #15934b; }
.dashboard-page .team-performance-row.team-status-amber .team-performance-track { background: #fff0d6; }
.dashboard-page .team-performance-row.team-status-amber .team-performance-fill { background: #c2760b; }
.dashboard-page .team-performance-row.team-status-risk .team-performance-track { background: #fde4e2; }
.dashboard-page .team-performance-row.team-status-risk .team-performance-fill { background: #df3b32; }
.dashboard-page .team-performance-row.team-status-neutral .team-performance-track { background: #edf1f6; }
.dashboard-page .team-performance-row.team-status-neutral .team-performance-fill { background: #a8b1bf; }

@media (max-width: 1150px) {
    .dashboard-page .dashboard-overview-grid { grid-template-columns: 1fr; }
    .dashboard-page .dashboard-overview-card { min-height: 0; }
}
@media (max-width: 850px) {
    .dashboard-page .health-band-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .dashboard-page .dashboard-overview-card { padding: 17px 14px; }
    .dashboard-page .team-performance-heading { align-items: flex-start; flex-direction: column; gap: 3px; }
    .dashboard-page .team-performance-numbers { white-space: normal; }
}


/* =========================================================
   SUPER ADMIN CHART + OVERALL PROGRESS REDESIGN
   Existing Laravel data variables and calculations retained.
   ========================================================= */

.dashboard-page .dashboard-visualization-grid {
    grid-template-columns: minmax(0, 1.35fr) minmax(360px, .95fr);
    gap: 18px;
    align-items: stretch;
    margin-top: 20px;
}

.dashboard-page .achievement-chart-card,
.dashboard-page .overall-progress-card {
    min-width: 0;
    min-height: 390px;
    padding: 22px;
    border: 1px solid #e3eaf4;
    border-radius: 17px;
    background: #fff;
    box-shadow: 0 8px 22px rgba(24,43,76,.05);
}

.dashboard-page .achievement-chart-card .section-header,
.dashboard-page .overall-progress-card .section-header {
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid #edf1f7;
}

.dashboard-page .achievement-chart-shell {
    display: grid;
    grid-template-columns: 39px minmax(0, 1fr);
    gap: 8px;
    height: 265px;
    padding: 8px 5px 0 0;
}

.dashboard-page .achievement-chart-axis {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 12px 0 28px;
    color: #8794a8;
    font-size: 9px;
    font-weight: 650;
    text-align: right;
}

.dashboard-page .achievement-chart-main {
    position: relative;
    min-width: 0;
    height: 237px;
}

.dashboard-page .achievement-chart-columns {
    position: relative;
    z-index: 2;
    display: grid;
    grid-template-columns: repeat(12, minmax(0, 1fr));
    gap: 7px;
    width: 100%;
    height: 100%;
}

.dashboard-page .achievement-month-column {
    min-width: 0;
    display: grid;
    grid-template-rows: 22px minmax(0, 1fr) 22px;
    gap: 3px;
    text-align: center;
}

.dashboard-page .achievement-month-value {
    overflow: hidden;
    color: #53647e;
    font-size: 9px;
    font-weight: 750;
    line-height: 22px;
    white-space: nowrap;
}

.dashboard-page .achievement-month-plot {
    position: relative;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    min-height: 0;
    border-bottom: 1px solid #dfe7f1;
}

.dashboard-page .achievement-month-bar {
    position: relative;
    z-index: 2;
    width: min(30px, 66%);
    min-height: 0;
    border-radius: 7px 7px 2px 2px;
    background: linear-gradient(180deg, #5d8cff 0%, #315efb 100%);
    box-shadow: 0 4px 10px rgba(49,94,251,.14);
    transition: height .35s ease, filter .2s ease;
}

.dashboard-page .achievement-month-column:hover .achievement-month-bar {
    filter: brightness(.94);
}

.dashboard-page .achievement-month-column.no-target .achievement-month-bar {
    background: #cbd5e1;
    box-shadow: none;
}

.dashboard-page .achievement-month-label {
    color: #64748b;
    font-size: 9px;
    font-weight: 800;
    line-height: 22px;
    letter-spacing: .035em;
    white-space: nowrap;
}

.dashboard-page .achievement-chart-target-line {
    position: absolute;
    z-index: 1;
    top: 53px;
    left: 0;
    right: 0;
    border-top: 1.5px dashed #8798b2;
    pointer-events: none;
}

.dashboard-page .achievement-chart-target-line span {
    position: absolute;
    right: 2px;
    top: -17px;
    padding: 2px 5px;
    border-radius: 4px;
    background: #fff;
    color: #65758e;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: .03em;
    white-space: nowrap;
}

.dashboard-page .achievement-chart-gridline {
    position: absolute;
    z-index: 0;
    left: 0;
    right: 0;
    border-top: 1px dashed #edf1f6;
    pointer-events: none;
}

.dashboard-page .achievement-chart-gridline-60 { top: 122px; }
.dashboard-page .achievement-chart-gridline-0 {
    bottom: 22px;
    border-top-style: solid;
    border-color: #dfe7f1;
}

.dashboard-page .achievement-chart-empty {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 220px;
    color: #8794a8;
    font-size: 11px;
    text-align: center;
}

.dashboard-page .achievement-chart-legend {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px 18px;
    margin-top: 12px;
    color: #8492a8;
    font-size: 9px;
    font-weight: 650;
}

.dashboard-page .achievement-legend-item {
    display: inline-flex;
    align-items: center;
    gap: 7px;
}

.dashboard-page .achievement-legend-swatch {
    width: 17px;
    height: 5px;
    border-radius: 99px;
    background: #315efb;
}

.dashboard-page .achievement-legend-target {
    width: 18px;
    border-top: 2px dashed #8798b2;
}

.dashboard-page .achievement-legend-note {
    margin-left: auto;
}

/* Horizontal progress summary replaces the semicircle speedometer. */
.dashboard-page .overall-progress-card {
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

.dashboard-page .overall-progress-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: #dce5f2;
}

.dashboard-page .overall-progress-card.status-red::before { background: #df3b32; }
.dashboard-page .overall-progress-card.status-amber::before { background: #c2760b; }
.dashboard-page .overall-progress-card.status-green::before,
.dashboard-page .overall-progress-card.status-over::before { background: #15934b; }

.dashboard-page .overall-progress-summary {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin: 7px 0 18px;
}

.dashboard-page .overall-progress-eyebrow {
    color: #8290a6;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.dashboard-page .overall-progress-percentage {
    margin-top: 6px;
    color: #162a49;
    font-size: clamp(38px, 4vw, 48px);
    font-weight: 850;
    line-height: 1;
    letter-spacing: -1.8px;
}

.dashboard-page .overall-progress-percentage.is-muted { color: #9aa6b8; }

.dashboard-page .overall-progress-description {
    margin-top: 8px;
    color: #78879e;
    font-size: 11px;
    line-height: 1.5;
}

.dashboard-page .overall-progress-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    flex: 0 0 auto;
    padding: 7px 10px;
    border-radius: 999px;
    background: #fef2f2;
    color: #c3342d;
    font-size: 9px;
    font-weight: 850;
    letter-spacing: .045em;
    text-transform: uppercase;
}

.dashboard-page .overall-progress-status.status-amber {
    background: #fff7e8;
    color: #a96308;
}

.dashboard-page .overall-progress-status.status-green,
.dashboard-page .overall-progress-status.status-over {
    background: #eaf8ef;
    color: #168248;
}

.dashboard-page .overall-progress-status.status-none {
    background: #f1f4f8;
    color: #64748b;
}

.dashboard-page .overall-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.dashboard-page .overall-progress-track {
    width: 100%;
    height: 13px;
    overflow: hidden;
    border-radius: 999px;
    background: #edf1f6;
}

.dashboard-page .overall-progress-fill {
    height: 100%;
    min-width: 0;
    border-radius: inherit;
    background: #df3b32;
    transition: width .5s ease;
}

.dashboard-page .overall-progress-fill.status-amber { background: #c2760b; }
.dashboard-page .overall-progress-fill.status-green,
.dashboard-page .overall-progress-fill.status-over { background: #15934b; }
.dashboard-page .overall-progress-fill.status-none { background: #a8b1bf; }

.dashboard-page .overall-progress-scale {
    display: flex;
    justify-content: space-between;
    margin-top: 7px;
    color: #9aa6b8;
    font-size: 8px;
    font-weight: 700;
}

.dashboard-page .overall-progress-metrics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 10px;
    margin-top: 25px;
}

.dashboard-page .overall-progress-metric {
    min-width: 0;
    padding: 13px 12px;
    border: 1px solid #e8edf4;
    border-radius: 12px;
    background: #fafbfd;
}

.dashboard-page .overall-metric-label {
    display: block;
    color: #8290a6;
    font-size: 8px;
    font-weight: 850;
    letter-spacing: .065em;
    text-transform: uppercase;
}

.dashboard-page .overall-progress-metric strong {
    display: block;
    margin-top: 7px;
    color: #192d4b;
    font-size: 21px;
    font-weight: 850;
    line-height: 1.1;
}

.dashboard-page .overall-progress-metric small {
    display: block;
    margin-top: 5px;
    color: #98a4b6;
    font-size: 8px;
    line-height: 1.35;
}

.dashboard-page .overall-progress-footnote {
    margin-top: auto;
    padding-top: 17px;
    color: #8a97aa;
    font-size: 9px;
    line-height: 1.5;
    text-align: center;
}

.dashboard-page .overall-target-achieved {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 13px;
    padding: 9px 11px;
    border: 1px solid #ccebd7;
    border-radius: 10px;
    background: #f0fbf4;
    color: #168248;
    font-size: 10px;
    font-weight: 800;
}

.dashboard-page .overall-target-achieved-icon {
    width: 19px;
    height: 19px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #15934b;
    color: #fff;
    font-size: 12px;
}

@media (max-width: 1150px) {
    .dashboard-page .dashboard-visualization-grid { grid-template-columns: minmax(0,1fr); }
    .dashboard-page .achievement-chart-card,
    .dashboard-page .overall-progress-card { min-height: auto; }
    .dashboard-page .overall-progress-footnote { margin-top: 18px; }
}

@media (max-width: 650px) {
    .dashboard-page .achievement-chart-card,
    .dashboard-page .overall-progress-card { padding: 16px 13px; }
    .dashboard-page .achievement-chart-shell {
        grid-template-columns: 30px minmax(0,1fr);
        gap: 5px;
        height: 235px;
    }
    .dashboard-page .achievement-chart-axis { font-size: 8px; padding-bottom: 27px; }
    .dashboard-page .achievement-chart-main { height: 207px; }
    .dashboard-page .achievement-chart-columns { gap: 3px; }
    .dashboard-page .achievement-month-value { font-size: 8px; }
    .dashboard-page .achievement-month-label { font-size: 7px; }
    .dashboard-page .achievement-month-bar { width: 60%; }
    .dashboard-page .achievement-chart-target-line { top: 48px; }
    .dashboard-page .achievement-chart-gridline-60 { top: 106px; }
    .dashboard-page .achievement-chart-legend { gap: 9px 12px; }
    .dashboard-page .achievement-legend-note { width: 100%; margin-left: 0; }
    .dashboard-page .overall-progress-summary {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }
    .dashboard-page .overall-progress-metrics { gap: 7px; }
    .dashboard-page .overall-progress-metric { padding: 11px 8px; }
    .dashboard-page .overall-progress-metric strong { font-size: 18px; }
}


/* =========================================================
   VIBRANT PARTY-POPPER CELEBRATION — PROGRESS CARD ONLY
   ========================================================= */
.dashboard-page .overall-progress-card {
    position: relative;
    overflow: hidden;
    isolation: isolate;
}

.dashboard-page .overall-progress-card > *:not(.overall-progress-confetti) {
    position: relative;
    z-index: 4;
}

.overall-progress-confetti {
    position: absolute;
    inset: 0;
    z-index: 2;
    overflow: hidden;
    pointer-events: none;
    border-radius: inherit;
}

/* Bright, moving light blooms at both burst points. */
.overall-progress-confetti::before,
.overall-progress-confetti::after {
    content: "";
    position: absolute;
    bottom: -78px;
    width: 230px;
    height: 230px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(34,197,94,.24) 0%, rgba(59,130,246,.13) 27%, rgba(236,72,153,.09) 48%, transparent 72%);
    animation: progressPartyGlow 2.4s ease-in-out infinite;
}
.overall-progress-confetti::before { left: -78px; }
.overall-progress-confetti::after { right: -78px; animation-delay: 1.2s; }

.overall-progress-confetti span {
    position: absolute;
    left: var(--x);
    top: var(--y);
    width: var(--w);
    height: var(--h);
    border-radius: var(--shape);
    background: var(--color);
    opacity: 0;
    box-shadow: 0 1px 5px rgba(15,23,42,.15);
    transform-origin: center;
    animation: progressPartyBurst var(--duration) cubic-bezier(.12,.68,.25,1) var(--delay) infinite;
    will-change: transform, opacity;
}

/* The pieces shoot upward and outward from two popper points, then flutter down. */
@keyframes progressPartyBurst {
    0% {
        opacity: 0;
        transform: translate3d(0, 18px, 0) rotate(0deg) scale(.25);
    }
    7% { opacity: 1; }
    38% {
        opacity: 1;
        transform: translate3d(var(--drift), var(--rise), 0) rotate(var(--spin)) scale(1.08);
    }
    67% {
        opacity: .92;
        transform: translate3d(calc(var(--drift) * 1.18), calc(var(--rise) * .58), 0) rotate(calc(var(--spin) * 1.45)) scale(.92);
    }
    100% {
        opacity: 0;
        transform: translate3d(calc(var(--drift) * 1.42), var(--fall), 0) rotate(calc(var(--spin) * 2.1)) scale(.62);
    }
}

@keyframes progressPartyGlow {
    0%, 100% { transform: scale(.72); opacity: .45; }
    50% { transform: scale(1.2); opacity: 1; }
}

@media (prefers-reduced-motion: reduce) {
    .overall-progress-confetti::before,
    .overall-progress-confetti::after,
    .overall-progress-confetti span { animation-duration: 10s; }
}

/* =========================================================
   TARGET VS ACHIEVED — SEMICIRCLE GAUGE INSPIRED BY REFERENCE
   ========================================================= */
.dashboard-page .overall-progress-card {
    position: relative;
    overflow: hidden;
    isolation: isolate;
}
.dashboard-page .overall-progress-card > *:not(.overall-progress-confetti) {
    position: relative;
    z-index: 2;
}
.dashboard-page .overall-progress-confetti {
    position: absolute;
    inset: 0;
    z-index: 1;
    overflow: hidden;
    pointer-events: none;
    border-radius: inherit;
}
.dashboard-page .overall-progress-confetti span {
    position: absolute;
    top: -12px;
    left: var(--x);
    width: 6px;
    height: 10px;
    border-radius: 2px;
    background: var(--color);
    opacity: 0;
    animation: targetGaugeConfetti var(--duration) linear var(--delay) infinite;
}
@keyframes targetGaugeConfetti {
    0% { opacity: 0; transform: translate3d(0,-8px,0) rotate(0); }
    10% { opacity: .9; }
    100% { opacity: 0; transform: translate3d(var(--drift), 360px, 0) rotate(720deg); }
}
.dashboard-page .target-gauge-layout {
    display: grid;
    grid-template-columns: minmax(220px, .82fr) minmax(0, 1.5fr);
    gap: 24px;
    align-items: center;
}
.dashboard-page .target-gauge-visual {
    position: relative;
    min-width: 0;
    padding: 8px 8px 2px;
    text-align: center;
}
.dashboard-page .target-gauge-svg {
    display: block;
    width: min(100%, 290px);
    height: auto;
    margin: 0 auto;
    overflow: visible;
}
.dashboard-page .target-gauge-track,
.dashboard-page .target-gauge-progress {
    fill: none;
    stroke-width: 16;
    stroke-linecap: round;
}
.dashboard-page .target-gauge-track { stroke: #e8edf4; }
.dashboard-page .target-gauge-progress {
    stroke: #15934b;
    transition: stroke-dashoffset 1.1s cubic-bezier(.2,.75,.25,1);
}
.dashboard-page .target-gauge-progress.status-red { stroke: #df3b32; }
.dashboard-page .target-gauge-progress.status-amber { stroke: #c2760b; }
.dashboard-page .target-gauge-progress.status-green { stroke: #15934b; }
.dashboard-page .target-gauge-progress.status-over { stroke: #0f766e; }
.dashboard-page .target-gauge-progress.status-none { stroke: #a8b1bf; }

.dashboard-page .target-gauge-endpoint { fill: #94a3b8; }
.dashboard-page .target-gauge-needle {
    transform-box: view-box;
    transform-origin: 120px 132px;
    transition: transform 1.1s cubic-bezier(.2,.75,.25,1);
}
.dashboard-page .target-gauge-needle line {
    stroke: #172744;
    stroke-width: 3;
    stroke-linecap: round;
}
.dashboard-page .target-gauge-needle circle { fill: #172744; }
.dashboard-page .target-gauge-needle.status-red line { stroke: #df3b32; }
.dashboard-page .target-gauge-needle.status-red circle { fill: #df3b32; }
.dashboard-page .target-gauge-needle.status-amber line { stroke: #c2760b; }
.dashboard-page .target-gauge-needle.status-amber circle { fill: #c2760b; }
.dashboard-page .target-gauge-needle.status-green line { stroke: #15934b; }
.dashboard-page .target-gauge-needle.status-green circle { fill: #15934b; }
.dashboard-page .target-gauge-needle.status-over line { stroke: #0f766e; }
.dashboard-page .target-gauge-needle.status-over circle { fill: #0f766e; }
.dashboard-page .target-gauge-needle.status-none line { stroke: #98a2b3; }
.dashboard-page .target-gauge-needle.status-none circle { fill: #98a2b3; }

.dashboard-page .target-gauge-scale {
    display: flex;
    justify-content: space-between;
    width: 82%;
    margin: -13px auto 0;
    color: #8a96a8;
    font-size: 10px;
}
.dashboard-page .target-gauge-value {
    margin-top: 2px;
    color: #172744;
    font-size: clamp(30px, 3vw, 43px);
    font-weight: 850;
    letter-spacing: -1.5px;
    line-height: 1.12;
}
.dashboard-page .target-gauge-value.status-red { color: #b91c1c; }
.dashboard-page .target-gauge-value.status-amber { color: #a96308; }
.dashboard-page .target-gauge-value.status-green { color: #168248; }
.dashboard-page .target-gauge-value.status-over { color: #0f766e; }
.dashboard-page .target-gauge-value.status-none { color: #98a2b3; }

.dashboard-page .target-gauge-caption {
    margin-top: 5px;
    color: #718096;
    font-size: 12px;
}
.dashboard-page .target-gauge-details { min-width: 0; }
.dashboard-page .target-gauge-status {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
    padding: 8px 12px;
    border-radius: 999px;
    background: #eaf8ef;
    color: #128047;
    font-size: 11px;
    font-weight: 800;
}
.dashboard-page .target-gauge-status.status-red { background: #fef2f2; color: #b91c1c; }
.dashboard-page .target-gauge-status.status-amber { background: #fff7e8; color: #a96308; }
.dashboard-page .target-gauge-status.status-green { background: #eaf8ef; color: #168248; }
.dashboard-page .target-gauge-status.status-over { background: #ecfeff; color: #0f766e; }
.dashboard-page .target-gauge-status.status-none { background: #f1f4f8; color: #64748b; }

.dashboard-page .target-gauge-progress-line {
    height: 12px;
    overflow: hidden;
    border-radius: 999px;
    background: #e7f3eb;
}
.dashboard-page .target-gauge-progress-line-fill {
    height: 100%;
    border-radius: inherit;
    background: linear-gradient(90deg, #168b49, #35c477);
    transition: width 1s ease;
}
.dashboard-page .target-gauge-progress-line.status-red { background: #fde4e2; }
.dashboard-page .target-gauge-progress-line.status-amber { background: #fff0d6; }
.dashboard-page .target-gauge-progress-line.status-green { background: #e1f4e8; }
.dashboard-page .target-gauge-progress-line.status-over { background: #d9f3f0; }
.dashboard-page .target-gauge-progress-line.status-none { background: #edf1f6; }
.dashboard-page .target-gauge-progress-line-fill.status-red { background: linear-gradient(90deg, #df3b32, #f07878); }
.dashboard-page .target-gauge-progress-line-fill.status-amber { background: linear-gradient(90deg, #c2760b, #f5bd58); }
.dashboard-page .target-gauge-progress-line-fill.status-green { background: linear-gradient(90deg, #168b49, #35c477); }
.dashboard-page .target-gauge-progress-line-fill.status-over { background: linear-gradient(90deg, #0f766e, #2dd4bf); }
.dashboard-page .target-gauge-progress-line-fill.status-none { background: #a8b1bf; }

.dashboard-page .target-gauge-progress-labels {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    margin-top: 7px;
    color: #8793a5;
    font-size: 10px;
}
.dashboard-page .target-gauge-progress-labels strong {
    color: #168448;
    font-weight: 750;
}
.dashboard-page .target-gauge-progress-labels.status-red strong { color: #b91c1c; }
.dashboard-page .target-gauge-progress-labels.status-amber strong { color: #a96308; }
.dashboard-page .target-gauge-progress-labels.status-green strong { color: #168248; }
.dashboard-page .target-gauge-progress-labels.status-over strong { color: #0f766e; }
.dashboard-page .target-gauge-progress-labels.status-none strong { color: #64748b; }

.dashboard-page .target-gauge-details .overall-progress-metrics {
    margin-top: 18px;
}
.dashboard-page .target-gauge-details .overall-progress-metric {
    min-width: 0;
}
.dashboard-page .overall-progress-footnote {
    margin-top: 14px;
}
@media (max-width: 760px) {
    .dashboard-page .target-gauge-layout {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    .dashboard-page .target-gauge-visual { max-width: 330px; margin: 0 auto; width: 100%; }
}


/* =========================================================
   REQUESTED DASHBOARD PANEL REFINEMENTS
   1) Performance Health typography matches the reference.
   2) Academic Year Performance and Target vs Achieved
      panel headings are centered and use regular/medium weight.
   ========================================================= */

/* Performance Health heading and helper label */
.dashboard-page .dashboard-performance-health > .section-header {
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
}
.dashboard-page .dashboard-performance-health > .section-header h3 {
    width: 100%;
    margin: 0 !important;
    font-size: 14px !important;
    line-height: 1.35 !important;
    font-weight: 500 !important;
    letter-spacing: 0 !important;
    text-align: center !important;
}
.dashboard-page .dashboard-performance-health > .section-header span {
    font-size: 11px !important;
    line-height: 1.4 !important;
    font-weight: 400 !important;
    text-align: center !important;
}

/* Performance Health band labels and counts */
.dashboard-page .dashboard-performance-health .health-band-label,
.dashboard-page .dashboard-performance-health .health-band-label > span:last-child {
    font-size: 11px !important;
    line-height: 1.4 !important;
    font-weight: 400 !important;
}
.dashboard-page .dashboard-performance-health .health-band-card strong {
    margin-top: 8px !important;
    font-size: 24px !important;
    line-height: 1.15 !important;
    font-weight: 500 !important;
    letter-spacing: -0.02em !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}
.dashboard-page .dashboard-performance-health .health-unreported-note {
    font-size: 10px !important;
    font-weight: 400 !important;
}

/* Center the two chart-panel headings */
.dashboard-page .achievement-chart-card > .section-header,
.dashboard-page .overall-progress-card > .section-header {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    text-align: center !important;
}
.dashboard-page .achievement-chart-card > .section-header h3,
.dashboard-page .overall-progress-card > .section-header h3 {
    width: 100%;
    margin: 0 !important;
    font-size: 14px !important;
    line-height: 1.35 !important;
    font-weight: 500 !important;
    letter-spacing: 0 !important;
    text-align: center !important;
}
.dashboard-page .achievement-chart-card > .section-header span,
.dashboard-page .overall-progress-card > .section-header span {
    width: 100%;
    font-size: 11px !important;
    line-height: 1.4 !important;
    font-weight: 400 !important;
    text-align: center !important;
}

/* Keep chart labels and gauge figures clean, not heavy */
.dashboard-page .achievement-chart-card .achievement-chart-axis,
.dashboard-page .achievement-chart-card .achievement-month-value,
.dashboard-page .achievement-chart-card .achievement-month-label,
.dashboard-page .achievement-chart-card .achievement-chart-legend,
.dashboard-page .achievement-chart-card .achievement-chart-footnote {
    font-weight: 400 !important;
}
.dashboard-page .overall-progress-card .target-gauge-value,
.dashboard-page .overall-progress-card .target-gauge-stat-value,
.dashboard-page .overall-progress-card .target-gauge-footnote {
    font-weight: 400 !important;
}
.dashboard-page .overall-progress-card .target-gauge-value {
    font-variant-numeric: tabular-nums lining-nums !important;
}

/* Smaller screens: keep the centered headings readable */
@media (max-width: 650px) {
    .dashboard-page .dashboard-performance-health > .section-header h3,
    .dashboard-page .achievement-chart-card > .section-header h3,
    .dashboard-page .overall-progress-card > .section-header h3 {
        font-size: 13px !important;
    }
}


/* =========================================================
   DASHBOARD VISUAL REFINEMENT — EQUAL PANELS + RAG GAUGE
   ========================================================= */

/* The Academic Year Performance and Target vs Achieved
   panels now receive equal width. */
.dashboard-page .dashboard-visualization-grid {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
    gap: 18px !important;
    align-items: stretch !important;
}
.dashboard-page .achievement-chart-card,
.dashboard-page .overall-progress-card {
    min-width: 0 !important;
    width: 100% !important;
}

/* Performance Health heading and descriptor on one clean line.
   This prevents "counsellors per band" from wrapping. */
.dashboard-page .dashboard-performance-health > .section-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    text-align: left !important;
}
.dashboard-page .dashboard-performance-health > .section-header h3 {
    width: auto !important;
    flex: 0 1 auto !important;
    margin: 0 !important;
    text-align: left !important;
    white-space: nowrap !important;
}
.dashboard-page .dashboard-performance-health > .section-header span {
    width: auto !important;
    flex: 0 0 auto !important;
    margin-left: auto !important;
    text-align: right !important;
    white-space: nowrap !important;
}

/* Thin RAG accent line across the Target vs Achieved card. */
.dashboard-page .overall-progress-card::before {
    height: 3px !important;
    background: #a8b1bf !important;
}
.dashboard-page .overall-progress-card.status-red::before {
    background: #dc3b35 !important;
}
.dashboard-page .overall-progress-card.status-amber::before {
    background: #d18a18 !important;
}
.dashboard-page .overall-progress-card.status-green::before {
    background: #15934b !important;
}
.dashboard-page .overall-progress-card.status-over::before {
    background: #0f766e !important;
}
.dashboard-page .overall-progress-card.status-none::before {
    background: #a8b1bf !important;
}

/* Match the speedometer arc, needle, center and main percentage
   to the same RAG status. */
.dashboard-page .target-gauge-progress.status-red {
    stroke: #dc3b35 !important;
}
.dashboard-page .target-gauge-progress.status-amber {
    stroke: #d18a18 !important;
}
.dashboard-page .target-gauge-progress.status-green {
    stroke: #15934b !important;
}
.dashboard-page .target-gauge-progress.status-over {
    stroke: #0f766e !important;
}
.dashboard-page .target-gauge-progress.status-none {
    stroke: #a8b1bf !important;
}
.dashboard-page .target-gauge-needle.status-red line,
.dashboard-page .target-gauge-needle.status-red circle {
    stroke: #dc3b35 !important;
    fill: #dc3b35 !important;
}
.dashboard-page .target-gauge-needle.status-amber line,
.dashboard-page .target-gauge-needle.status-amber circle {
    stroke: #d18a18 !important;
    fill: #d18a18 !important;
}
.dashboard-page .target-gauge-needle.status-green line,
.dashboard-page .target-gauge-needle.status-green circle {
    stroke: #15934b !important;
    fill: #15934b !important;
}
.dashboard-page .target-gauge-needle.status-over line,
.dashboard-page .target-gauge-needle.status-over circle {
    stroke: #0f766e !important;
    fill: #0f766e !important;
}
.dashboard-page .target-gauge-needle.status-none line,
.dashboard-page .target-gauge-needle.status-none circle {
    stroke: #a8b1bf !important;
    fill: #a8b1bf !important;
}
.dashboard-page .target-gauge-value.status-red { color: #c62828 !important; }
.dashboard-page .target-gauge-value.status-amber { color: #b77912 !important; }
.dashboard-page .target-gauge-value.status-green { color: #158447 !important; }
.dashboard-page .target-gauge-value.status-over { color: #0f766e !important; }
.dashboard-page .target-gauge-value.status-none { color: #8b95a5 !important; }

/* RAG status pill and progress fill */
.dashboard-page .target-gauge-status.status-red {
    color: #b91c1c !important;
    background: #fff0ef !important;
}
.dashboard-page .target-gauge-status.status-amber {
    color: #a96308 !important;
    background: #fff5df !important;
}
.dashboard-page .target-gauge-status.status-green {
    color: #168248 !important;
    background: #eaf8ef !important;
}
.dashboard-page .target-gauge-status.status-over {
    color: #0f766e !important;
    background: #e7f7f5 !important;
}
.dashboard-page .target-gauge-status.status-none {
    color: #64748b !important;
    background: #f1f4f8 !important;
}
.dashboard-page .target-gauge-progress-line-fill.status-red {
    background: linear-gradient(90deg, #dc3b35, #f27670) !important;
}
.dashboard-page .target-gauge-progress-line-fill.status-amber {
    background: linear-gradient(90deg, #d18a18, #efbd63) !important;
}
.dashboard-page .target-gauge-progress-line-fill.status-green {
    background: linear-gradient(90deg, #15934b, #35c477) !important;
}
.dashboard-page .target-gauge-progress-line-fill.status-over {
    background: linear-gradient(90deg, #0f766e, #2dd4bf) !important;
}
.dashboard-page .target-gauge-progress-line-fill.status-none {
    background: #a8b1bf !important;
}

@media (max-width: 900px) {
    .dashboard-page .dashboard-visualization-grid {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}
@media (max-width: 520px) {
    .dashboard-page .dashboard-performance-health > .section-header {
        align-items: flex-start !important;
        flex-direction: column !important;
        gap: 4px !important;
    }
    .dashboard-page .dashboard-performance-health > .section-header span {
        margin-left: 0 !important;
        white-space: normal !important;
        text-align: left !important;
    }
}


/* =========================================================
   PREMIUM RAG ACCENT — REFINED TOP INDICATOR
   A slim inset gradient line with a soft status-matched glow.
   ========================================================= */
.dashboard-page .overall-progress-card {
    position: relative !important;
    isolation: isolate;
    overflow: hidden !important;
}

/* Replace the flat full-width strip with a refined inset line. */
.dashboard-page .overall-progress-card::before {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: 22px !important;
    right: 22px !important;
    width: auto !important;
    height: 3px !important;
    border-radius: 0 0 8px 8px !important;
    background: linear-gradient(90deg, #f7b4b0 0%, #df3b32 18%, #df3b32 82%, #f7b4b0 100%) !important;
    box-shadow: 0 2px 8px rgba(223, 59, 50, .16) !important;
    opacity: .98;
    z-index: 2;
}
.dashboard-page .overall-progress-card.status-red::before {
    background: linear-gradient(90deg, #f6b7b3 0%, #df3b32 18%, #df3b32 82%, #f6b7b3 100%) !important;
    box-shadow: 0 2px 9px rgba(223, 59, 50, .20) !important;
}
.dashboard-page .overall-progress-card.status-amber::before {
    background: linear-gradient(90deg, #f8dfb3 0%, #c2760b 18%, #c2760b 82%, #f8dfb3 100%) !important;
    box-shadow: 0 2px 9px rgba(194, 118, 11, .17) !important;
}
.dashboard-page .overall-progress-card.status-green::before {
    background: linear-gradient(90deg, #b9e8ca 0%, #15934b 18%, #15934b 82%, #b9e8ca 100%) !important;
    box-shadow: 0 2px 9px rgba(21, 147, 75, .17) !important;
}
.dashboard-page .overall-progress-card.status-over::before {
    background: linear-gradient(90deg, #afe6df 0%, #0f766e 18%, #0f766e 82%, #afe6df 100%) !important;
    box-shadow: 0 2px 9px rgba(15, 118, 110, .17) !important;
}
.dashboard-page .overall-progress-card.status-none::before {
    background: linear-gradient(90deg, #dce3ec 0%, #94a3b8 18%, #94a3b8 82%, #dce3ec 100%) !important;
    box-shadow: 0 2px 8px rgba(100, 116, 139, .12) !important;
}

/* Subtle matching halo in the upper-right corner, kept behind content. */
.dashboard-page .overall-progress-card::after {
    content: "" !important;
    position: absolute !important;
    top: -72px !important;
    right: -58px !important;
    width: 190px !important;
    height: 150px !important;
    border-radius: 0 0 0 100% !important;
    background: radial-gradient(circle at top right, rgba(223,59,50,.075), rgba(223,59,50,0) 72%) !important;
    pointer-events: none !important;
    z-index: 0 !important;
}
.dashboard-page .overall-progress-card.status-amber::after {
    background: radial-gradient(circle at top right, rgba(194,118,11,.085), rgba(194,118,11,0) 72%) !important;
}
.dashboard-page .overall-progress-card.status-green::after {
    background: radial-gradient(circle at top right, rgba(21,147,75,.075), rgba(21,147,75,0) 72%) !important;
}
.dashboard-page .overall-progress-card.status-over::after {
    background: radial-gradient(circle at top right, rgba(15,118,110,.075), rgba(15,118,110,0) 72%) !important;
}
.dashboard-page .overall-progress-card.status-none::after {
    background: radial-gradient(circle at top right, rgba(100,116,139,.06), rgba(100,116,139,0) 72%) !important;
}

/* Keep all card content above the decorative halo. */
.dashboard-page .overall-progress-card > * {
    position: relative;
    z-index: 1;
}

@media (max-width: 650px) {
    .dashboard-page .overall-progress-card::before {
        left: 15px !important;
        right: 15px !important;
    }
}


/* =========================================================
   TARGET VS ACHIEVED — VISIBLE RAG ACCENT + SLIM PROGRESS STRIP
   These selectors match the actual Blade classes and markup.
   ========================================================= */

/* Use the explicit HTML accent element, not the old pseudo strip. */
.dashboard-page .overall-progress-card::before {
    content: none !important;
    display: none !important;
}
.dashboard-page .overall-progress-card {
    position: relative !important;
    overflow: hidden !important;
}
.dashboard-page .overall-progress-card > .overall-progress-accent {
    display: block !important;
    position: absolute !important;
    top: 0 !important;
    left: 22px !important;
    right: 22px !important;
    height: 3px !important;
    min-height: 3px !important;
    border-radius: 0 0 5px 5px !important;
    z-index: 5 !important;
    pointer-events: none !important;
    background: linear-gradient(90deg, #f6b9b5 0%, #df3b32 20%, #df3b32 80%, #f6b9b5 100%) !important;
    box-shadow: 0 1px 7px rgba(223, 59, 50, .18) !important;
}
.dashboard-page .overall-progress-card > .overall-progress-accent.status-red {
    background: linear-gradient(90deg, #f6b9b5 0%, #df3b32 20%, #df3b32 80%, #f6b9b5 100%) !important;
    box-shadow: 0 1px 7px rgba(223, 59, 50, .18) !important;
}
.dashboard-page .overall-progress-card > .overall-progress-accent.status-amber {
    background: linear-gradient(90deg, #f8dfb3 0%, #c2760b 20%, #c2760b 80%, #f8dfb3 100%) !important;
    box-shadow: 0 1px 7px rgba(194, 118, 11, .16) !important;
}
.dashboard-page .overall-progress-card > .overall-progress-accent.status-green {
    background: linear-gradient(90deg, #b9e8ca 0%, #15934b 20%, #15934b 80%, #b9e8ca 100%) !important;
    box-shadow: 0 1px 7px rgba(21, 147, 75, .16) !important;
}
.dashboard-page .overall-progress-card > .overall-progress-accent.status-over {
    background: linear-gradient(90deg, #afe6df 0%, #0f766e 20%, #0f766e 80%, #afe6df 100%) !important;
    box-shadow: 0 1px 7px rgba(15, 118, 110, .16) !important;
}
.dashboard-page .overall-progress-card > .overall-progress-accent.status-none {
    background: linear-gradient(90deg, #dce3ec 0%, #94a3b8 20%, #94a3b8 80%, #dce3ec 100%) !important;
    box-shadow: 0 1px 7px rgba(100, 116, 139, .12) !important;
}

/* The orange-marked progress track: slim, elegant 5px strip. */
.dashboard-page .overall-progress-card .target-gauge-progress-line {
    display: block !important;
    width: 100% !important;
    height: 5px !important;
    min-height: 5px !important;
    max-height: 5px !important;
    margin: 0 0 8px !important;
    overflow: hidden !important;
    border-radius: 999px !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-line-fill {
    display: block !important;
    height: 5px !important;
    min-height: 5px !important;
    max-height: 5px !important;
    border-radius: 999px !important;
    transition: width .8s ease !important;
}

/* Keep the status badge and progress label compactly spaced around the strip. */
.dashboard-page .overall-progress-card .target-gauge-status {
    margin-bottom: 10px !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-labels {
    margin-top: 0 !important;
    margin-bottom: 12px !important;
    font-size: 10px !important;
    line-height: 1.35 !important;
    font-weight: 400 !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-labels strong {
    font-size: 10px !important;
    font-weight: 500 !important;
}

/* Ensure the new accent never covers the card's heading or content. */
.dashboard-page .overall-progress-card > .section-header,
.dashboard-page .overall-progress-card > .target-gauge-layout,
.dashboard-page .overall-progress-card > .overall-progress-footnote {
    position: relative !important;
    z-index: 1 !important;
}

@media (max-width: 650px) {
    .dashboard-page .overall-progress-card > .overall-progress-accent {
        left: 15px !important;
        right: 15px !important;
    }
}


/* =========================================================
   TARGET VS ACHIEVED — SLIM GAUGE + POLISHED METRIC TILES
   ========================================================= */

/* Make the semicircle gauge lighter and more refined. */
.dashboard-page .target-gauge-track,
.dashboard-page .target-gauge-progress {
    stroke-width: 10 !important;
}
.dashboard-page .target-gauge-needle line {
    stroke-width: 2.1 !important;
}
.dashboard-page .target-gauge-needle circle {
    r: 4.8px;
}

/* More breathing room and a clean split between gauge and details. */
.dashboard-page .target-gauge-layout {
    grid-template-columns: minmax(190px, .78fr) minmax(0, 1.55fr) !important;
    gap: 22px !important;
    align-items: center !important;
}
.dashboard-page .target-gauge-visual {
    padding: 8px 12px 4px !important;
}
.dashboard-page .target-gauge-svg {
    width: min(100%, 270px) !important;
}
.dashboard-page .target-gauge-value {
    font-size: clamp(30px, 2.7vw, 39px) !important;
    font-weight: 500 !important;
    letter-spacing: -1.2px !important;
}
.dashboard-page .target-gauge-caption {
    font-size: 11px !important;
    font-weight: 400 !important;
}

/* Header with a compact target icon badge. */
.dashboard-page .overall-progress-card > .target-gauge-heading {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    padding: 0 0 13px !important;
}
.dashboard-page .target-gauge-heading-title {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    min-width: 0 !important;
}
.dashboard-page .target-gauge-heading-icon {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex: 0 0 38px !important;
    width: 38px !important;
    height: 38px !important;
    border-radius: 11px !important;
    color: #df3b32 !important;
    background: #fff0ef !important;
    border: 1px solid #ffe0dd !important;
}
.dashboard-page .target-gauge-heading-icon svg {
    display: block !important;
    width: 20px !important;
    height: 20px !important;
    fill: none !important;
    stroke: currentColor !important;
    stroke-width: 1.8 !important;
    stroke-linecap: round !important;
    stroke-linejoin: round !important;
}
.dashboard-page .target-gauge-heading-copy {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 3px !important;
    min-width: 0 !important;
}
.dashboard-page .target-gauge-heading-copy h3 {
    margin: 0 !important;
    font-size: 14px !important;
    line-height: 1.3 !important;
    font-weight: 600 !important;
    text-align: left !important;
}
.dashboard-page .target-gauge-heading-copy > span {
    font-size: 11px !important;
    line-height: 1.35 !important;
    font-weight: 400 !important;
    text-align: left !important;
}

/* Metric tiles: icon + label on one line, then value and helper text. */
.dashboard-page .overall-progress-card .overall-progress-metrics {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 10px !important;
    margin-top: 14px !important;
}
.dashboard-page .overall-progress-card .overall-progress-metric {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: flex-start !important;
    min-width: 0 !important;
    min-height: 104px !important;
    padding: 11px 12px 10px !important;
    border: 1px solid #e4eaf3 !important;
    border-radius: 13px !important;
    background: #fbfcfe !important;
    box-shadow: 0 2px 7px rgba(28, 48, 79, .035) !important;
    transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease !important;
}
.dashboard-page .overall-progress-card .overall-progress-metric:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 15px rgba(28, 48, 79, .07) !important;
}
.dashboard-page .overall-progress-card .overall-metric-topline {
    display: flex !important;
    align-items: center !important;
    gap: 7px !important;
    width: 100% !important;
    min-width: 0 !important;
    margin-bottom: 8px !important;
}
.dashboard-page .overall-progress-card .overall-metric-icon {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex: 0 0 19px !important;
    width: 19px !important;
    height: 19px !important;
}
.dashboard-page .overall-progress-card .overall-metric-icon svg {
    display: block !important;
    width: 17px !important;
    height: 17px !important;
    fill: none !important;
    stroke: currentColor !important;
    stroke-width: 2 !important;
    stroke-linecap: round !important;
    stroke-linejoin: round !important;
}
.dashboard-page .overall-progress-card .overall-metric-label {
    display: block !important;
    min-width: 0 !important;
    color: #7b8799 !important;
    font-size: 9px !important;
    line-height: 1.25 !important;
    font-weight: 650 !important;
    letter-spacing: .055em !important;
    text-transform: uppercase !important;
}
.dashboard-page .overall-progress-card .overall-progress-metric > strong {
    display: block !important;
    margin: 0 0 3px !important;
    color: #172744 !important;
    font-size: 21px !important;
    line-height: 1.2 !important;
    font-weight: 600 !important;
    letter-spacing: -.5px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}
.dashboard-page .overall-progress-card .overall-progress-metric > small {
    color: #8490a2 !important;
    font-size: 9px !important;
    line-height: 1.35 !important;
    font-weight: 400 !important;
}

/* Individual metric colour identities. */
.dashboard-page .overall-progress-card .metric-target {
    background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%) !important;
    border-color: #e0eafa !important;
}
.dashboard-page .overall-progress-card .metric-target .overall-metric-icon {
    color: #3978df !important;
}
.dashboard-page .overall-progress-card .metric-achieved {
    background: linear-gradient(180deg, #f5fcf7 0%, #ffffff 100%) !important;
    border-color: #dcefe2 !important;
}
.dashboard-page .overall-progress-card .metric-achieved .overall-metric-icon {
    color: #16a05a !important;
}
.dashboard-page .overall-progress-card .metric-achieved .overall-metric-icon svg {
    fill: #16a05a !important;
    stroke: #ffffff !important;
}
.dashboard-page .overall-progress-card .metric-remaining {
    background: linear-gradient(180deg, #fffaf3 0%, #ffffff 100%) !important;
    border-color: #f5e7d4 !important;
}
.dashboard-page .overall-progress-card .metric-remaining .overall-metric-icon {
    color: #e68a1d !important;
}

/* Keep the status pill and slim progress track compact. */
.dashboard-page .overall-progress-card .target-gauge-status {
    margin-bottom: 10px !important;
    padding: 7px 11px !important;
    font-size: 11px !important;
    font-weight: 600 !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-line {
    height: 5px !important;
    min-height: 5px !important;
    max-height: 5px !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-line-fill {
    height: 5px !important;
    min-height: 5px !important;
    max-height: 5px !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-labels {
    margin-top: 7px !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}
.dashboard-page .overall-progress-card .target-gauge-progress-labels strong {
    font-size: 10px !important;
    font-weight: 500 !important;
}

/* Responsive layout: keep metric tiles readable on smaller screens. */
@media (max-width: 900px) {
    .dashboard-page .target-gauge-layout {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 12px !important;
    }
    .dashboard-page .target-gauge-visual {
        max-width: 300px !important;
        margin: 0 auto !important;
        width: 100% !important;
    }
}
@media (max-width: 520px) {
    .dashboard-page .overall-progress-card .overall-progress-metrics {
        grid-template-columns: 1fr !important;
    }
    .dashboard-page .overall-progress-card .overall-progress-metric {
        min-height: 82px !important;
    }
}


/* =========================================================
   FINAL REQUESTED TWEAKS
   - Target vs achieved title group: left aligned, not centered.
   - Top summary KPI cards: regular-weight typography.
   ========================================================= */

/* Blue-highlighted heading: align icon, title and month to the left. */
.dashboard-page .overall-progress-card > .target-gauge-heading {
    display: flex !important;
    width: 100% !important;
    align-items: center !important;
    justify-content: flex-start !important;
    text-align: left !important;
}
.dashboard-page .overall-progress-card .target-gauge-heading-title {
    display: flex !important;
    width: auto !important;
    margin: 0 auto 0 0 !important;
    align-items: center !important;
    justify-content: flex-start !important;
    text-align: left !important;
}
.dashboard-page .overall-progress-card .target-gauge-heading-copy {
    align-items: flex-start !important;
    text-align: left !important;
}
.dashboard-page .overall-progress-card .target-gauge-heading-copy h3,
.dashboard-page .overall-progress-card .target-gauge-heading-copy > span {
    text-align: left !important;
}

/* Brown-highlighted summary cards: remove the heavy/bold appearance.
   Keep the figures prominent through size, not excessive font weight. */
.dashboard-page .kpis > .card .card-label {
    font-size: 10px !important;
    font-weight: 500 !important;
    letter-spacing: .065em !important;
}
.dashboard-page .kpis > .card .card-value {
    font-size: clamp(26px, 2.1vw, 30px) !important;
    line-height: 1.2 !important;
    font-weight: 500 !important;
    letter-spacing: -.025em !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}
.dashboard-page .kpis > .card .card-small {
    font-size: 11px !important;
    line-height: 1.4 !important;
    font-weight: 400 !important;
}

/* Also keep the second row of summary percentage/risk cards regular. */
.dashboard-page .kpis > .card .card-value strong,
.dashboard-page .kpis > .card .card-label strong,
.dashboard-page .kpis > .card .card-small strong {
    font-weight: 500 !important;
}


/* =========================================================
   PERFORMANCE RAG COUNTS — REGULAR, NOT BOLD
   Applies to the Green, Amber and Red counsellor counts and
   the "Counsellors" labels directly beneath them.
   ========================================================= */
.dashboard-page .status-card .status-card-count {
    font-size: 31px !important;
    line-height: 1.15 !important;
    font-weight: 400 !important;
    letter-spacing: -0.035em !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}
.dashboard-page .status-card .status-card-count-label {
    font-size: 11px !important;
    line-height: 1.4 !important;
    font-weight: 400 !important;
    letter-spacing: 0 !important;
}


/* LIVE badge styled and positioned like the supplied Attendance Dashboard reference. */
.dashboard-page .page-title h2 {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    flex-wrap: wrap;
    gap: 12px;
}
.dashboard-page .page-title h2 .live {
    position: static !important;
    z-index: 1;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    flex: 0 0 auto !important;
    margin: 0 !important;
    padding: 5px 10px !important;
    min-height: 25px;
    border: 1px solid #b8e8e5 !important;
    border-radius: 999px !important;
    background: #e8f8f7 !important;
    color: #167c78 !important;
    font-size: 10px !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    letter-spacing: .035em !important;
    box-shadow: none !important;
}
.dashboard-page .page-title h2 .live .live-dot {
    width: 6px !important;
    height: 6px !important;
    flex: 0 0 6px !important;
    border-radius: 50% !important;
    background: #16a6a0 !important;
    box-shadow: 0 0 0 3px rgba(22,166,160,.13) !important;
    animation: dashboardLiveBlink 1.6s ease-in-out infinite !important;
}
@media (prefers-reduced-motion: reduce) {
    .dashboard-page .page-title h2 .live .live-dot {
        animation: none !important;
    }
}
@media (max-width: 640px) {
    .dashboard-page .page-title h2 {
        gap: 8px !important;
    }
}


/* LIVE status: anchored at the hero's upper-right corner with a calm pulse. */
.dashboard-page .page-title h2 {
    display: block !important;
    text-align: left !important;
}
.dashboard-page .topbar {
    position: relative !important;
    padding-right: 168px !important;
}
.dashboard-page .topbar > .live {
    position: absolute !important;
    top: 50% !important;
    right: 76px !important;
    transform: translateY(-50%) !important;
    z-index: 3 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    min-height: 30px !important;
    margin: 0 !important;
    padding: 6px 13px !important;
    border: 1px solid rgba(153, 230, 224, .55) !important;
    border-radius: 999px !important;
    background: rgba(224, 248, 246, .12) !important;
    color: #d9fffb !important;
    font-size: 10px !important;
    font-weight: 600 !important;
    letter-spacing: .06em !important;
    line-height: 1 !important;
    box-shadow: none !important;
}
.dashboard-page .topbar > .overall-report-export-btn {
    position: absolute !important;
    top: 50% !important;
    right: 26px !important;
    transform: translateY(-50%) !important;
    z-index: 4 !important;
    width: 36px !important;
    min-width: 36px !important;
    max-width: 36px !important;
    height: 36px !important;
    min-height: 36px !important;
    background: rgba(255,255,255,.96) !important;
    border-color: rgba(219,229,241,.9) !important;
    color: #dceffb !important;
    box-shadow: 0 3px 10px rgba(8, 25, 50, .12) !important;
}
.dashboard-page .topbar > .overall-report-export-btn:hover {
    background: #ffffff !important;
    color: #2563eb !important;
    border-color: #bfdbfe !important;
    transform: translateY(calc(-50% - 1px)) !important;
}
.dashboard-page .topbar > .overall-report-export-btn svg {
    stroke: #2563eb !important;
}
/* Layout-only dot sizing. The #superAdminLiveDot rule below is the sole
   owner of opacity, transform, glow and animation properties. */
.dashboard-page .topbar > .live .live-dot {
    width: 7px !important;
    height: 7px !important;
    flex: 0 0 7px !important;
    border-radius: 50% !important;
    background: #39d6b8 !important;
}
@media (max-width: 640px) {
    .dashboard-page .topbar {
        padding-right: 18px !important;
        padding-bottom: 62px !important;
    }
    .dashboard-page .topbar > .live {
        top: auto !important;
        right: 66px !important;
        bottom: 18px !important;
        transform: none !important;
    }
    .dashboard-page .topbar > .overall-report-export-btn {
        top: auto !important;
        right: 18px !important;
        bottom: 14px !important;
        transform: none !important;
    }
}
@media (prefers-reduced-motion: reduce) {
    .dashboard-page .topbar > .live .live-dot {
        animation: none !important;
    }
}


/* Do not set opacity, transform, box-shadow or animation on this class.
   Those are animated by the single authoritative #superAdminLiveDot rule. */
.dashboard-page .topbar > .live .live-dot {
    will-change: opacity, transform, box-shadow;
}
/* Keep the LIVE label stable; only its small dot gently pulses. */
.dashboard-page .topbar > .live {
    animation: none !important;
}


/* =========================================================
   RAG RED CARD — SOFT RED CORNER SHADING
   Adds the subtle red tint visible around both upper corners
   of the Target vs Achieved card when performance is RED.
   ========================================================= */
.dashboard-page .dashboard-gauge-card.status-red {
    background-color: #fff !important;
    background-image:
        radial-gradient(
            ellipse 210px 145px at 0% 0%,
            rgba(239, 68, 68, .105) 0%,
            rgba(239, 68, 68, .045) 42%,
            rgba(239, 68, 68, 0) 78%
        ),
        radial-gradient(
            ellipse 245px 155px at 100% 0%,
            rgba(239, 68, 68, .12) 0%,
            rgba(239, 68, 68, .05) 45%,
            rgba(239, 68, 68, 0) 80%
        ) !important;
}

/* Make the thin top accent blend from red into a soft red tint. */
.dashboard-page .dashboard-gauge-card.status-red::before {
    height: 4px !important;
    background: linear-gradient(
        90deg,
        #fca5a5 0%,
        #ef4444 28%,
        #dc2626 55%,
        #ef4444 78%,
        #fca5a5 100%
    ) !important;
    box-shadow: 0 1px 8px rgba(239, 68, 68, .16) !important;
}

/* Keep the red tint subtle and contained within the card. */
.dashboard-page .dashboard-gauge-card.status-red {
    isolation: isolate;
}


/* =========================================================
   FIX: RED RAG SHADING ON THE ACTUAL TARGET VS ACHIEVED CARD
   The card uses .overall-progress-card.status-red (not
   .dashboard-gauge-card.status-red).
   ========================================================= */
.dashboard-page .overall-progress-card.status-red {
    background-color: #fff !important;
    background-image:
        radial-gradient(
            ellipse 230px 165px at 0% 0%,
            rgba(239, 68, 68, .14) 0%,
            rgba(239, 68, 68, .075) 38%,
            rgba(239, 68, 68, .025) 64%,
            rgba(239, 68, 68, 0) 82%
        ),
        radial-gradient(
            ellipse 250px 175px at 100% 0%,
            rgba(239, 68, 68, .15) 0%,
            rgba(239, 68, 68, .08) 40%,
            rgba(239, 68, 68, .025) 66%,
            rgba(239, 68, 68, 0) 84%
        ) !important;
}

/* Strengthen the upper-right decorative halo and add a matching
   upper-left halo without covering card content. */
.dashboard-page .overall-progress-card.status-red::after {
    top: -70px !important;
    right: -60px !important;
    width: 230px !important;
    height: 180px !important;
    background:
        radial-gradient(
            ellipse at top right,
            rgba(239, 68, 68, .16) 0%,
            rgba(239, 68, 68, .075) 42%,
            rgba(239, 68, 68, 0) 76%
        ) !important;
    pointer-events: none !important;
}

/* Left-side tint is painted on the card background; keep content
   above the decorative layers. */
.dashboard-page .overall-progress-card.status-red > * {
    position: relative;
    z-index: 1;
}



/* LIVE DOT V4: the dot is controlled by a dedicated JS interval below. */

/* Ensure the two-column dashboard grid and its cards can shrink safely. */
.dashboard-page .dashboard-visualization-grid,
.dashboard-page .dashboard-visualization-grid > *,
.dashboard-page .overall-progress-card,
.dashboard-page .overall-progress-card * {
    box-sizing: border-box;
}

.dashboard-page .dashboard-visualization-grid > .overall-progress-card {
    min-width: 0 !important;
    max-width: 100% !important;
    width: 100% !important;
}

/* Remove intrinsic minimums that can push the Target vs achieved content out. */
.dashboard-page .overall-progress-card > .target-gauge-heading,
.dashboard-page .overall-progress-card > .target-gauge-layout,
.dashboard-page .overall-progress-card .target-gauge-heading-title,
.dashboard-page .overall-progress-card .target-gauge-heading-copy,
.dashboard-page .overall-progress-card .target-gauge-visual,
.dashboard-page .overall-progress-card .target-gauge-details,
.dashboard-page .overall-progress-card .overall-progress-footnote {
    min-width: 0 !important;
    max-width: 100% !important;
}

.dashboard-page .overall-progress-card .target-gauge-layout {
    width: 100% !important;
    grid-template-columns: minmax(0, .78fr) minmax(0, 1.55fr) !important;
}

/* Let long heading/helper text wrap instead of protruding past the card. */
.dashboard-page .overall-progress-card .target-gauge-heading-copy h3,
.dashboard-page .overall-progress-card .target-gauge-heading-copy > span,
.dashboard-page .overall-progress-card .target-gauge-caption,
.dashboard-page .overall-progress-card .overall-progress-footnote {
    max-width: 100% !important;
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    word-break: normal !important;
}

.dashboard-page .overall-progress-card .target-gauge-heading-copy {
    flex: 1 1 0% !important;
}

.dashboard-page .overall-progress-card .target-gauge-status {
    max-width: 100% !important;
    white-space: normal !important;
    flex-wrap: wrap !important;
}

/* Keep the progress label pair inside the details column at narrow widths. */
.dashboard-page .overall-progress-card .target-gauge-progress-labels {
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: flex-start !important;
    justify-content: space-between !important;
    gap: 4px 10px !important;
    min-width: 0 !important;
    max-width: 100% !important;
}

.dashboard-page .overall-progress-card .target-gauge-progress-labels > span,
.dashboard-page .overall-progress-card .target-gauge-progress-labels > strong {
    min-width: 0 !important;
    max-width: 100% !important;
    white-space: normal !important;
    overflow-wrap: anywhere !important;
}

/* Each metric tile and its labels are allowed to shrink and wrap cleanly. */
.dashboard-page .overall-progress-card .overall-progress-metrics {
    width: 100% !important;
    min-width: 0 !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
}

.dashboard-page .overall-progress-card .overall-progress-metric,
.dashboard-page .overall-progress-card .overall-metric-topline,
.dashboard-page .overall-progress-card .overall-metric-label,
.dashboard-page .overall-progress-card .overall-progress-metric > strong,
.dashboard-page .overall-progress-card .overall-progress-metric > small {
    min-width: 0 !important;
    max-width: 100% !important;
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    word-break: normal !important;
}

.dashboard-page .overall-progress-card .overall-metric-topline {
    flex-wrap: wrap !important;
}

/* The overview card helper labels also wrap rather than escape their panels. */
.dashboard-page .dashboard-overview-card > .section-header {
    min-width: 0 !important;
    max-width: 100% !important;
    flex-wrap: wrap !important;
    gap: 6px 12px !important;
}

.dashboard-page .dashboard-overview-card > .section-header h3,
.dashboard-page .dashboard-overview-card > .section-header > span {
    min-width: 0 !important;
    max-width: 100% !important;
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    word-break: normal !important;
}

@media (max-width: 760px) {
    .dashboard-page .overall-progress-card .target-gauge-layout {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .dashboard-page .overall-progress-card .target-gauge-visual {
        width: 100% !important;
    }
}

@media (max-width: 520px) {
    .dashboard-page .overall-progress-card .overall-progress-metrics {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}



/* =========================================================
   LIVE DOT BASE — size and colour only.
   The final keyframes block below owns all animated properties.
   ========================================================= */
#superAdminLiveDot {
    position: relative !important;
    display: inline-block !important;
    width: 7px !important;
    height: 7px !important;
    min-width: 7px !important;
    min-height: 7px !important;
    flex: 0 0 7px !important;
    border-radius: 50% !important;
    background: #39d6b8 !important;
    will-change: opacity, transform, box-shadow;
}

/* =========================================================
   DAILY PERFORMANCE + TEAM TARGET PACE
   Additive styles — existing Super Admin dashboard styles remain intact.
   ========================================================= */
.dashboard-page .daily-performance-panel,
.dashboard-page .team-target-pace-panel {
    margin-top: 18px;
    min-width: 0;
}
.dashboard-page .daily-performance-header {
    align-items: center;
    gap: 14px;
}
.dashboard-page .daily-performance-header > div {
    min-width: 0;
}
.dashboard-page .daily-date-filter {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 9px;
    flex-wrap: wrap;
}
.dashboard-page .daily-date-filter label {
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
}
.dashboard-page .daily-date-filter input[type="date"] {
    min-height: 36px;
    border: 1px solid #dbe4f0;
    border-radius: 9px;
    background: #f8fafc;
    color: #0f172a;
    padding: 7px 10px;
    font: inherit;
    font-size: 11px;
}
.dashboard-page .daily-date-pending {
    color: #94a3b8;
    font-size: 10px;
    font-weight: 600;
}
.dashboard-page .daily-period-note {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin: -3px 0 13px;
    color: #94a3b8;
    font-size: 9px;
}
.dashboard-page .daily-period-note span:first-child {
    color: #64748b;
    font-weight: 700;
}
.dashboard-page .daily-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}
.dashboard-page .daily-kpi-card {
    min-width: 0;
    min-height: 112px;
}
.dashboard-page .daily-kpi-card .card-value {
    font-variant-numeric: tabular-nums;
}
.dashboard-page .daily-empty-state {
    border: 1px dashed #dbe4f0;
    border-radius: 10px;
    background: #f8fafc;
    color: #64748b;
    padding: 18px;
    font-size: 11px;
    line-height: 1.6;
}
.dashboard-page .team-pace-summary {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin: 0 0 14px;
}
.dashboard-page .team-pace-summary > div {
    min-width: 0;
    border: 1px solid #e7edf5;
    border-radius: 10px;
    background: #f8fafc;
    padding: 11px 13px;
}
.dashboard-page .team-pace-summary-label {
    display: block;
    color: #94a3b8;
    font-size: 9px;
    font-weight: 650;
    line-height: 1.4;
    text-transform: uppercase;
    letter-spacing: .06em;
}
.dashboard-page .team-pace-summary strong {
    display: block;
    margin-top: 5px;
    color: #0f172a;
    font-size: 19px;
    font-weight: 700;
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
}
.dashboard-page .daily-pace-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e7edf5;
    border-radius: 11px;
}
.dashboard-page .daily-pace-table {
    width: 100%;
    min-width: 850px;
    border-collapse: separate;
    border-spacing: 0;
}
.dashboard-page .daily-pace-table th {
    white-space: nowrap;
    padding: 11px 12px;
    background: #f8fafc;
    color: #64748b;
    font-size: 9px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: .055em;
    border-bottom: 1px solid #e7edf5;
}
.dashboard-page .daily-pace-table td {
    padding: 12px;
    border-bottom: 1px solid #edf1f6;
    color: #475569;
    font-size: 10px;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}
.dashboard-page .daily-pace-table tbody tr:last-child td {
    border-bottom: 0;
}
.dashboard-page .daily-pace-table .text-right {
    text-align: right;
}
.dashboard-page .daily-pace-table .daily-pace-team-name {
    color: #1e293b;
    font-weight: 700;
}
.dashboard-page .daily-pace-table .daily-pace-required {
    color: #1d4ed8;
    font-weight: 750;
}
.dashboard-page .daily-pace-status {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: 5px 8px;
    font-size: 9px;
    font-weight: 750;
    white-space: nowrap;
}
.dashboard-page .daily-pace-status.is-good {
    background: #ecfdf5;
    color: #047857;
}
.dashboard-page .daily-pace-status.is-warning {
    background: #fff7ed;
    color: #c2410c;
}
.dashboard-page .daily-pace-status.is-danger {
    background: #fef2f2;
    color: #b91c1c;
}
.dashboard-page .daily-pace-status.is-muted {
    background: #f1f5f9;
    color: #64748b;
}
.dashboard-page .daily-pace-empty {
    padding: 20px !important;
    text-align: center;
    color: #94a3b8 !important;
    white-space: normal !important;
}
.dashboard-page .daily-pace-footnote {
    margin-top: 10px;
    color: #94a3b8;
    font-size: 9px;
    line-height: 1.6;
}
@media (max-width: 980px) {
    .dashboard-page .daily-kpi-grid,
    .dashboard-page .team-pace-summary {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 650px) {
    .dashboard-page .daily-performance-header {
        align-items: flex-start;
        flex-direction: column;
    }
    .dashboard-page .daily-date-filter {
        width: 100%;
        justify-content: flex-start;
    }
    .dashboard-page .daily-period-note {
        align-items: flex-start;
        flex-direction: column;
    }
    .dashboard-page .daily-kpi-grid,
    .dashboard-page .team-pace-summary {
        grid-template-columns: minmax(0, 1fr);
    }
}



/* =========================================================
   ACADEMIC PERFORMANCE + TARGET GAUGE — REQUESTED FINAL UI
   - Academic chart takes approximately 36% of the row.
   - Target vs achieved takes approximately 64%.
   - Metric values share one fixed baseline.
   - Monthly hover shows an application-count tooltip and blue focus shade.
   ========================================================= */

.dashboard-page .dashboard-visualization-grid {
    grid-template-columns: minmax(0, .72fr) minmax(0, 1.28fr) !important;
    gap: 18px !important;
    align-items: stretch !important;
}

.dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
.dashboard-page .dashboard-visualization-grid > .overall-progress-card {
    min-width: 0 !important;
    width: 100% !important;
    min-height: 490px !important;
}

.dashboard-page .achievement-chart-card {
    overflow: visible !important;
}

/* Keep the chart proportions comfortable inside the narrower left panel. */
.dashboard-page .achievement-chart-columns {
    gap: 5px !important;
}

.dashboard-page .achievement-month-column {
    position: relative !important;
    min-width: 0 !important;
    outline: none !important;
    cursor: pointer !important;
    transition: color .18s ease !important;
}

.dashboard-page .achievement-month-plot {
    position: relative !important;
    overflow: visible !important;
    border-radius: 9px 9px 2px 2px !important;
    transition: background .18s ease !important;
}

.dashboard-page .achievement-month-bar {
    width: min(30px, 72%) !important;
    background: linear-gradient(180deg, #9fc5ff 0%, #6398f4 48%, #3267e8 100%) !important;
    box-shadow: 0 4px 11px rgba(50, 103, 232, .16) !important;
    transition: height .35s ease, filter .18s ease, box-shadow .18s ease !important;
}

.dashboard-page .achievement-month-column.no-target .achievement-month-bar {
    background: #dbe5f2 !important;
    box-shadow: none !important;
}

.dashboard-page .achievement-month-column:hover,
.dashboard-page .achievement-month-column:focus {
    z-index: 30 !important;
}

.dashboard-page .achievement-month-column:hover .achievement-month-plot,
.dashboard-page .achievement-month-column:focus .achievement-month-plot {
    background: linear-gradient(
        180deg,
        rgba(239, 246, 255, .12) 0%,
        rgba(219, 234, 254, .48) 100%
    ) !important;
}

.dashboard-page .achievement-month-column:hover .achievement-month-bar,
.dashboard-page .achievement-month-column:focus .achievement-month-bar {
    filter: saturate(1.08) brightness(1.04) !important;
    box-shadow: 0 5px 14px rgba(37, 99, 235, .24) !important;
}

.dashboard-page .achievement-month-column:hover .achievement-month-value,
.dashboard-page .achievement-month-column:focus .achievement-month-value,
.dashboard-page .achievement-month-column:hover .achievement-month-label,
.dashboard-page .achievement-month-column:focus .achievement-month-label {
    color: #2563eb !important;
}

/* Floating blue-tinted tooltip, anchored just above the hovered month's bar. */
.dashboard-page .achievement-month-tooltip {
    position: absolute !important;
    left: 50% !important;
    bottom: calc(var(--month-tooltip-bottom, 18%) + 8px) !important;
    z-index: 50 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 3px !important;
    width: max-content !important;
    min-width: 142px !important;
    max-width: 190px !important;
    padding: 9px 11px !important;
    border: 1px solid #d9e7fb !important;
    border-radius: 11px !important;
    background: rgba(255, 255, 255, .98) !important;
    box-shadow: 0 10px 26px rgba(37, 99, 235, .16) !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
    transform: translate(-50%, 6px) !important;
    transition: opacity .16s ease, transform .16s ease, visibility .16s ease !important;
    text-align: left !important;
}

.dashboard-page .achievement-month-column:hover .achievement-month-tooltip,
.dashboard-page .achievement-month-column:focus .achievement-month-tooltip {
    opacity: 1 !important;
    visibility: visible !important;
    transform: translate(-50%, 0) !important;
}

.dashboard-page .achievement-month-tooltip-date {
    color: #8291a8 !important;
    font-size: 8px !important;
    line-height: 1.3 !important;
    font-weight: 600 !important;
    letter-spacing: .04em !important;
    text-transform: uppercase !important;
    white-space: nowrap !important;
}

.dashboard-page .achievement-month-tooltip-count {
    color: #172744 !important;
    font-size: 15px !important;
    line-height: 1.25 !important;
    font-weight: 500 !important;
    white-space: nowrap !important;
}

.dashboard-page .achievement-month-tooltip-meta {
    display: flex !important;
    align-items: center !important;
    gap: 5px !important;
    color: #6f8099 !important;
    font-size: 8px !important;
    line-height: 1.35 !important;
    font-weight: 400 !important;
    white-space: nowrap !important;
}

/* Align all three metric tiles to the same label, number and helper-text rows.
   This prevents a wrapped "Total target" label from pushing its value down. */
.dashboard-page .overall-progress-card .overall-progress-metrics {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    align-items: stretch !important;
    gap: 10px !important;
}

.dashboard-page .overall-progress-card .overall-progress-metric {
    display: grid !important;
    grid-template-rows: 27px 27px minmax(16px, auto) !important;
    align-content: start !important;
    align-items: start !important;
    justify-content: stretch !important;
    gap: 3px !important;
    min-width: 0 !important;
    min-height: 104px !important;
    padding: 11px 12px 10px !important;
}

.dashboard-page .overall-progress-card .overall-metric-topline {
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    gap: 7px !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 27px !important;
    height: 27px !important;
    margin: 0 !important;
    overflow: hidden !important;
}

.dashboard-page .overall-progress-card .overall-metric-icon {
    flex: 0 0 19px !important;
}

.dashboard-page .overall-progress-card .overall-metric-label {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
    color: #7b8799 !important;
    font-size: 8px !important;
    line-height: 1.2 !important;
    font-weight: 600 !important;
    letter-spacing: .035em !important;
    white-space: nowrap !important;
    text-overflow: ellipsis !important;
}

.dashboard-page .overall-progress-card .overall-progress-metric > strong {
    display: flex !important;
    align-items: center !important;
    min-width: 0 !important;
    min-height: 27px !important;
    height: 27px !important;
    margin: 0 !important;
    color: #172744 !important;
    font-family: inherit !important;
    font-size: 21px !important;
    line-height: 1 !important;
    font-weight: 500 !important;
    letter-spacing: -.45px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
    white-space: nowrap !important;
}

.dashboard-page .overall-progress-card .overall-progress-metric > small {
    display: block !important;
    min-width: 0 !important;
    min-height: 16px !important;
    margin: 0 !important;
    color: #8490a2 !important;
    font-size: 8px !important;
    line-height: 1.35 !important;
    font-weight: 400 !important;
    white-space: normal !important;
}

/* Match the gauge percentage's type treatment to the metric numerals,
   while retaining a larger size so it remains the main gauge reading. */
.dashboard-page .overall-progress-card .target-gauge-value {
    font-family: inherit !important;
    font-size: clamp(30px, 2.35vw, 35px) !important;
    line-height: 1.05 !important;
    font-weight: 500 !important;
    letter-spacing: -.45px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}

/* Preserve the requested side-by-side proportions on desktop; stack on tablet/mobile. */
@media (max-width: 1150px) {
    .dashboard-page .dashboard-visualization-grid {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
    .dashboard-page .dashboard-visualization-grid > .overall-progress-card {
        min-height: 390px !important;
    }
}

@media (max-width: 650px) {
    .dashboard-page .overall-progress-card .overall-progress-metrics {
        grid-template-columns: minmax(0, 1fr) !important;
    }

    .dashboard-page .overall-progress-card .overall-progress-metric {
        grid-template-rows: 27px 27px minmax(16px, auto) !important;
        min-height: 86px !important;
    }

    .dashboard-page .achievement-month-tooltip {
        min-width: 128px !important;
        padding: 8px 9px !important;
    }
}



/* =========================================================
   ACADEMIC YEAR PERFORMANCE — CLEAN CHART FINISH
   - Remove the distracting percentage row above the bars.
   - Let the columns use the full plotting height.
   - Add a restrained, soft shadow to distinguish this panel.
   ========================================================= */

.dashboard-page .achievement-chart-card {
    border: 1px solid #e3eaf4 !important;
    background: linear-gradient(180deg, #ffffff 0%, #fdfefe 100%) !important;
    box-shadow:
        0 10px 28px rgba(31, 61, 104, .065),
        0 2px 7px rgba(31, 61, 104, .035) !important;
    transition:
        border-color .2s ease,
        box-shadow .2s ease !important;
}

.dashboard-page .achievement-chart-card:hover {
    border-color: #dce6f3 !important;
    box-shadow:
        0 13px 32px rgba(31, 61, 104, .085),
        0 3px 9px rgba(31, 61, 104, .04) !important;
}

/* The monthly percentage row is no longer displayed.
   The hover tooltip continues to show applications and achievement %. */
.dashboard-page .achievement-month-value {
    display: none !important;
}

.dashboard-page .achievement-month-column {
    grid-template-rows: minmax(0, 1fr) 22px !important;
    gap: 3px !important;
}

/* Reposition the 100% and 60% guides for the taller plotting area. */
.dashboard-page .achievement-chart-target-line {
    top: 38px !important;
}

.dashboard-page .achievement-chart-gridline-60 {
    top: 109px !important;
}

.dashboard-page .achievement-chart-gridline-0 {
    bottom: 22px !important;
}

/* Keep the chart balanced on compact screens too. */
@media (max-width: 650px) {
    .dashboard-page .achievement-chart-target-line {
        top: 33px !important;
    }

    .dashboard-page .achievement-chart-gridline-60 {
        top: 94px !important;
    }
}




/* =========================================================
   SUPER ADMIN DASHBOARD — FINAL DESIGN POLISH
   Keep the current card proportions and dashboard behaviour.
   Refine the Academic Year Performance panel with a softer
   chart surface, clearer hierarchy and intentional hover states.
   ========================================================= */

.dashboard-page .achievement-chart-card {
    position: relative !important;
    isolation: isolate !important;
    border: 1px solid #e4ebf5 !important;
    border-radius: 17px !important;
    background:
        radial-gradient(ellipse at 92% 0%, rgba(219, 234, 254, .34) 0%, rgba(239, 246, 255, 0) 42%),
        linear-gradient(180deg, #fbfdff 0%, #ffffff 44%, #ffffff 100%) !important;
    box-shadow:
        0 9px 26px rgba(31, 61, 104, .055),
        0 2px 6px rgba(31, 61, 104, .025) !important;
    transition: border-color .22s ease, box-shadow .22s ease !important;
}

/* A very fine blue highlight gives the card a finished top edge. */
.dashboard-page .achievement-chart-card::after {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: 22px !important;
    right: 22px !important;
    height: 2px !important;
    border-radius: 0 0 999px 999px !important;
    background: linear-gradient(90deg, rgba(147, 184, 245, 0), rgba(147, 184, 245, .72), rgba(147, 184, 245, 0)) !important;
    pointer-events: none !important;
    z-index: 2 !important;
}

.dashboard-page .achievement-chart-card > .section-header,
.dashboard-page .achievement-chart-card > .achievement-chart-shell,
.dashboard-page .achievement-chart-card > .achievement-chart-legend {
    position: relative !important;
    z-index: 1 !important;
}

.dashboard-page .achievement-chart-card:hover {
    border-color: #dce7f5 !important;
    box-shadow:
        0 13px 30px rgba(31, 61, 104, .075),
        0 3px 8px rgba(31, 61, 104, .03) !important;
}

.dashboard-page .achievement-chart-card > .section-header {
    padding-bottom: 15px !important;
    margin-bottom: 17px !important;
    border-bottom: 1px solid #edf2f8 !important;
}

.dashboard-page .achievement-chart-card > .section-header h3 {
    color: #1c2f4b !important;
    font-size: 14px !important;
    line-height: 1.35 !important;
    font-weight: 550 !important;
    letter-spacing: -.01em !important;
}

.dashboard-page .achievement-chart-card > .section-header h3::after {
    content: "" !important;
    display: block !important;
    width: 28px !important;
    height: 2px !important;
    margin: 7px auto 0 !important;
    border-radius: 99px !important;
    background: linear-gradient(90deg, #b8d2fb, #5d91ed) !important;
}

.dashboard-page .achievement-chart-card > .section-header span {
    color: #8492a7 !important;
    font-size: 10px !important;
    line-height: 1.4 !important;
    font-weight: 400 !important;
}

/* A near-white blue tint separates the plot from the card without
   introducing another visible box or outline. */
.dashboard-page .achievement-chart-card .achievement-chart-main {
    border-radius: 10px !important;
    background: linear-gradient(180deg, rgba(247, 250, 255, .72) 0%, rgba(255, 255, 255, .18) 100%) !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-axis {
    color: #91a0b4 !important;
    font-size: 9px !important;
    font-weight: 450 !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-gridline {
    border-top-color: #eaf0f7 !important;
    border-top-style: solid !important;
    opacity: .88 !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-gridline-0 {
    border-top-color: #dce5f0 !important;
    opacity: 1 !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-target-line {
    border-top: 1px dashed #9aabc2 !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-target-line span {
    padding: 3px 7px !important;
    border: 1px solid #e8eef7 !important;
    border-radius: 999px !important;
    background: #f8fbff !important;
    color: #63758f !important;
    font-size: 8px !important;
    font-weight: 550 !important;
}

.dashboard-page .achievement-chart-card .achievement-month-bar {
    width: min(33px, 74%) !important;
    border-radius: 7px 7px 3px 3px !important;
    background: linear-gradient(180deg, #a9cbff 0%, #79aaf8 42%, #477de9 100%) !important;
    box-shadow:
        0 4px 9px rgba(55, 111, 220, .12),
        inset 0 1px 0 rgba(255, 255, 255, .35) !important;
    transition: height .35s ease, filter .18s ease, box-shadow .18s ease, transform .18s ease !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column.no-target .achievement-month-bar {
    background: linear-gradient(180deg, #e6edf6 0%, #d5dfec 100%) !important;
    box-shadow: none !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column:hover .achievement-month-bar,
.dashboard-page .achievement-chart-card .achievement-month-column:focus .achievement-month-bar {
    filter: saturate(1.08) brightness(1.02) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 7px 14px rgba(37, 99, 235, .20) !important;
}

.dashboard-page .achievement-chart-card .achievement-month-label {
    color: #76869c !important;
    font-size: 9px !important;
    font-weight: 550 !important;
    letter-spacing: .045em !important;
    transition: color .18s ease !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column:hover .achievement-month-label,
.dashboard-page .achievement-chart-card .achievement-month-column:focus .achievement-month-label {
    color: #326bd0 !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column:focus-visible {
    outline: 2px solid rgba(59, 130, 246, .35) !important;
    outline-offset: 2px !important;
    border-radius: 8px !important;
}

/* Keep tooltip cards fully inside the plot at the two outer edges. */
.dashboard-page .achievement-chart-card .achievement-month-column:first-child .achievement-month-tooltip {
    left: 0 !important;
    transform: translate(0, 6px) !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column:first-child:hover .achievement-month-tooltip,
.dashboard-page .achievement-chart-card .achievement-month-column:first-child:focus .achievement-month-tooltip {
    transform: translate(0, 0) !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column:last-child .achievement-month-tooltip {
    left: auto !important;
    right: 0 !important;
    transform: translate(0, 6px) !important;
}

.dashboard-page .achievement-chart-card .achievement-month-column:last-child:hover .achievement-month-tooltip,
.dashboard-page .achievement-chart-card .achievement-month-column:last-child:focus .achievement-month-tooltip {
    transform: translate(0, 0) !important;
}

.dashboard-page .achievement-chart-card .achievement-month-tooltip {
    border-color: #dce8f8 !important;
    box-shadow: 0 12px 26px rgba(34, 76, 137, .14) !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-legend {
    gap: 10px 16px !important;
    margin-top: 15px !important;
    padding-top: 12px !important;
    border-top: 1px solid #eef2f7 !important;
    color: #8190a5 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}

.dashboard-page .achievement-chart-card .achievement-legend-swatch {
    width: 16px !important;
    height: 4px !important;
    background: linear-gradient(90deg, #7eabf5, #356de5) !important;
}

.dashboard-page .achievement-chart-card .achievement-legend-target {
    border-top: 1.5px dashed #91a2ba !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-legend .achievement-legend-note {
    color: #97a3b4 !important;
    font-size: 8px !important;
}

@media (prefers-reduced-motion: reduce) {
    .dashboard-page .achievement-chart-card,
    .dashboard-page .achievement-chart-card *,
    .dashboard-page .achievement-chart-card::after {
        transition: none !important;
    }
}

@media (max-width: 650px) {
    .dashboard-page .achievement-chart-card::after {
        left: 14px !important;
        right: 14px !important;
    }

    .dashboard-page .achievement-chart-card .achievement-chart-legend .achievement-legend-note {
        white-space: normal !important;
    }
}



/* =========================================================
   TARGET VS ACHIEVED — FINAL REQUESTED ALIGNMENT
   - Align 0 / 100% exactly with the gauge arc endpoints.
   - Match the gauge percentage to the metric number size.
   - Keep the gauge and the detail/metric area in the requested
     left-visual / right-details composition.
   - Remove the metric helper-caption row after deleting its markup.
   ========================================================= */

@media (min-width: 1151px) {
    .dashboard-page .overall-progress-card .target-gauge-layout {
        grid-template-columns: minmax(0, .78fr) minmax(0, 1.55fr) !important;
        align-items: center !important;
        column-gap: 20px !important;
    }

    .dashboard-page .overall-progress-card .target-gauge-visual {
        width: 100% !important;
        max-width: 270px !important;
        justify-self: center !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    .dashboard-page .overall-progress-card .target-gauge-details {
        width: 100% !important;
        min-width: 0 !important;
    }
}

/* The SVG and scale share the same width, so labels sit under
   x=20 and x=220 — the exact left and right arc endpoints. */
.dashboard-page .overall-progress-card .target-gauge-svg {
    display: block !important;
    width: min(100%, 270px) !important;
    height: auto !important;
    margin-left: auto !important;
    margin-right: auto !important;
}

.dashboard-page .overall-progress-card .target-gauge-scale {
    position: relative !important;
    display: block !important;
    width: min(100%, 270px) !important;
    height: 14px !important;
    margin: -13px auto 0 !important;
    padding: 0 !important;
    line-height: 14px !important;
    font-size: 10px !important;
}

.dashboard-page .overall-progress-card .target-gauge-scale span {
    position: absolute !important;
    top: 0 !important;
    display: block !important;
    white-space: nowrap !important;
    line-height: 14px !important;
}

.dashboard-page .overall-progress-card .target-gauge-scale span:first-child {
    left: 8.333333% !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}

.dashboard-page .overall-progress-card .target-gauge-scale span:last-child {
    left: 91.666667% !important;
    right: auto !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}

/* Same 21px numeral size and weight as 665 / 89 / 576. */
.dashboard-page .overall-progress-card .target-gauge-value {
    margin-top: 3px !important;
    font-size: 21px !important;
    line-height: 1.2 !important;
    font-weight: 500 !important;
    letter-spacing: -.45px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}

/* With the helper captions removed, keep every metric tile tidy
   and make the value row the final content row. */
.dashboard-page .overall-progress-card .overall-progress-metric {
    grid-template-rows: 27px 27px !important;
    min-height: 88px !important;
    align-content: start !important;
}

.dashboard-page .overall-progress-card .overall-progress-metric > small {
    display: none !important;
}

@media (max-width: 1150px) {
    .dashboard-page .overall-progress-card .target-gauge-layout {
        grid-template-columns: minmax(0, 1fr) !important;
        row-gap: 16px !important;
    }

    .dashboard-page .overall-progress-card .target-gauge-visual {
        width: min(100%, 300px) !important;
        max-width: 300px !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }
}

@media (max-width: 520px) {
    .dashboard-page .overall-progress-card .overall-progress-metric {
        grid-template-rows: 27px 27px !important;
        min-height: 82px !important;
    }
}



/* =========================================================
   FINAL TWO-CARD LAYOUT
   - Academic Year Performance is wider.
   - Target vs Achieved is one compact, unified card.
   - Gauge, status, progress and metric tiles share one panel.
   ========================================================= */
.dashboard-page .dashboard-visualization-grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr) !important;
    gap: 18px !important;
    align-items: stretch !important;
    margin-top: 20px !important;
}

.dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
.dashboard-page .dashboard-visualization-grid > .target-overview-card {
    grid-row: 1 !important;
    min-width: 0 !important;
    width: 100% !important;
    min-height: 490px !important;
    height: 100% !important;
    box-sizing: border-box !important;
}

/* Wider academic chart: it now takes the full left half of the row. */
.dashboard-page .dashboard-visualization-grid > .achievement-chart-card {
    grid-column: 1 !important;
    overflow: visible !important;
}

.dashboard-page .achievement-chart-columns {
    gap: 7px !important;
}

/* One unified Target vs Achieved card on the right. */
.dashboard-page .dashboard-visualization-grid > .target-overview-card {
    grid-column: 2 !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: flex-start !important;
    position: relative !important;
    isolation: isolate !important;
    overflow: hidden !important;
    padding: 22px 22px 18px !important;
    border: 1px solid #e5ebf4 !important;
    border-radius: 17px !important;
    background: linear-gradient(180deg, #fffefe 0%, #ffffff 58%, #fcfdff 100%) !important;
    box-shadow: 0 8px 22px rgba(24, 43, 76, .055) !important;
}

.dashboard-page .target-overview-card::before {
    content: "" !important;
    position: absolute !important;
    top: 0 !important;
    left: 22px !important;
    right: 22px !important;
    height: 3px !important;
    border-radius: 0 0 6px 6px !important;
    z-index: 2 !important;
    background: linear-gradient(90deg, #f6b9b5 0%, #df3b32 20%, #df3b32 80%, #f6b9b5 100%) !important;
    box-shadow: 0 1px 7px rgba(223, 59, 50, .16) !important;
}
.dashboard-page .target-overview-card.status-amber::before {
    background: linear-gradient(90deg, #f8dfb3 0%, #c2760b 20%, #c2760b 80%, #f8dfb3 100%) !important;
}
.dashboard-page .target-overview-card.status-green::before {
    background: linear-gradient(90deg, #b9e8ca 0%, #15934b 20%, #15934b 80%, #b9e8ca 100%) !important;
}
.dashboard-page .target-overview-card.status-over::before {
    background: linear-gradient(90deg, #afe6df 0%, #0f766e 20%, #0f766e 80%, #afe6df 100%) !important;
}
.dashboard-page .target-overview-card.status-none::before {
    background: linear-gradient(90deg, #dce3ec 0%, #94a3b8 20%, #94a3b8 80%, #dce3ec 100%) !important;
}

.dashboard-page .target-overview-card::after {
    content: "" !important;
    position: absolute !important;
    top: -72px !important;
    right: -58px !important;
    width: 190px !important;
    height: 150px !important;
    border-radius: 0 0 0 100% !important;
    background: radial-gradient(circle at top right, rgba(223,59,50,.07), rgba(223,59,50,0) 72%) !important;
    pointer-events: none !important;
    z-index: 0 !important;
}
.dashboard-page .target-overview-card.status-amber::after {
    background: radial-gradient(circle at top right, rgba(194,118,11,.08), rgba(194,118,11,0) 72%) !important;
}
.dashboard-page .target-overview-card.status-green::after {
    background: radial-gradient(circle at top right, rgba(21,147,75,.07), rgba(21,147,75,0) 72%) !important;
}
.dashboard-page .target-overview-card.status-over::after {
    background: radial-gradient(circle at top right, rgba(15,118,110,.07), rgba(15,118,110,0) 72%) !important;
}
.dashboard-page .target-overview-card.status-none::after {
    background: radial-gradient(circle at top right, rgba(100,116,139,.06), rgba(100,116,139,0) 72%) !important;
}

.dashboard-page .target-overview-card > *:not(.overall-progress-confetti) {
    position: relative !important;
    z-index: 1 !important;
}

/* Header spans the whole combined card. */
.dashboard-page .target-overview-card > .target-gauge-heading {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    flex: 0 0 auto !important;
    min-width: 0 !important;
    margin: 0 0 16px !important;
    padding: 1px 0 13px !important;
    border-bottom: 1px solid #edf1f7 !important;
}
.dashboard-page .target-overview-card .target-gauge-heading-title {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    min-width: 0 !important;
}
.dashboard-page .target-overview-card .target-gauge-heading-icon {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    flex: 0 0 36px !important;
    width: 36px !important;
    height: 36px !important;
    border-radius: 10px !important;
}
.dashboard-page .target-overview-card .target-gauge-heading-icon svg {
    width: 19px !important;
    height: 19px !important;
}
.dashboard-page .target-overview-card .target-gauge-heading-copy h3 {
    margin: 0 !important;
    font-size: 13px !important;
    line-height: 1.3 !important;
    font-weight: 600 !important;
}
.dashboard-page .target-overview-card .target-gauge-heading-copy > span {
    display: block !important;
    margin-top: 3px !important;
    font-size: 10px !important;
    line-height: 1.35 !important;
}

/* Gauge + performance details are now two columns inside ONE card. */
.dashboard-page .target-overview-card .target-gauge-layout {
    display: grid !important;
    grid-template-columns: minmax(155px, .72fr) minmax(0, 1.65fr) !important;
    align-items: center !important;
    gap: 16px !important;
    flex: 1 1 auto !important;
    min-height: 0 !important;
    width: 100% !important;
    margin: 0 !important;
}

.dashboard-page .target-overview-card .target-gauge-visual {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 4px 0 !important;
    text-align: center !important;
}
.dashboard-page .target-overview-card .target-gauge-svg {
    display: block !important;
    width: min(100%, 205px) !important;
    height: auto !important;
    margin: 0 auto !important;
}
.dashboard-page .target-overview-card .target-gauge-scale {
    position: relative !important;
    display: block !important;
    width: min(100%, 205px) !important;
    height: 14px !important;
    margin: -12px auto 0 !important;
    padding: 0 !important;
    font-size: 9px !important;
    line-height: 14px !important;
}
.dashboard-page .target-overview-card .target-gauge-scale span {
    position: absolute !important;
    top: 0 !important;
    display: block !important;
    line-height: 14px !important;
    white-space: nowrap !important;
}
.dashboard-page .target-overview-card .target-gauge-scale span:first-child {
    left: 8.333333% !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}
.dashboard-page .target-overview-card .target-gauge-scale span:last-child {
    left: 91.666667% !important;
    right: auto !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}
.dashboard-page .target-overview-card .target-gauge-value {
    margin-top: 2px !important;
    font-size: 21px !important;
    line-height: 1.15 !important;
    font-weight: 500 !important;
    letter-spacing: -.4px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}
.dashboard-page .target-overview-card .target-gauge-caption {
    margin-top: 4px !important;
    font-size: 9px !important;
    line-height: 1.35 !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-details {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    margin: 0 !important;
}
.dashboard-page .target-overview-card .target-gauge-status {
    margin-bottom: 9px !important;
    padding: 7px 10px !important;
    font-size: 10px !important;
    font-weight: 600 !important;
}
.dashboard-page .target-overview-card .target-gauge-progress-line {
    display: block !important;
    width: 100% !important;
    height: 5px !important;
    min-height: 5px !important;
    max-height: 5px !important;
    margin: 0 0 7px !important;
    overflow: hidden !important;
    border-radius: 999px !important;
}
.dashboard-page .target-overview-card .target-gauge-progress-line-fill {
    display: block !important;
    height: 5px !important;
    min-height: 5px !important;
    max-height: 5px !important;
    border-radius: 999px !important;
}
.dashboard-page .target-overview-card .target-gauge-progress-labels {
    display: flex !important;
    justify-content: space-between !important;
    gap: 8px !important;
    margin: 0 0 12px !important;
    font-size: 9px !important;
    line-height: 1.35 !important;
    font-weight: 400 !important;
}
.dashboard-page .target-overview-card .target-gauge-progress-labels strong {
    font-size: 9px !important;
    font-weight: 500 !important;
}

.dashboard-page .target-overview-card .overall-progress-metrics {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    align-items: stretch !important;
    gap: 8px !important;
    margin-top: 0 !important;
}
.dashboard-page .target-overview-card .overall-progress-metric {
    display: grid !important;
    grid-template-rows: 25px 27px !important;
    align-content: start !important;
    align-items: start !important;
    min-width: 0 !important;
    min-height: 76px !important;
    padding: 9px 9px 8px !important;
    border-radius: 11px !important;
}
.dashboard-page .target-overview-card .overall-metric-topline {
    display: flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    gap: 5px !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 25px !important;
    height: 25px !important;
    margin: 0 !important;
    overflow: hidden !important;
}
.dashboard-page .target-overview-card .overall-metric-icon {
    flex: 0 0 17px !important;
    width: 17px !important;
    height: 17px !important;
}
.dashboard-page .target-overview-card .overall-metric-icon svg {
    width: 16px !important;
    height: 16px !important;
}
.dashboard-page .target-overview-card .overall-metric-label {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
    font-size: 7px !important;
    line-height: 1.2 !important;
    font-weight: 600 !important;
    letter-spacing: .025em !important;
    white-space: nowrap !important;
    text-overflow: ellipsis !important;
}
.dashboard-page .target-overview-card .overall-progress-metric > strong {
    display: flex !important;
    align-items: center !important;
    min-width: 0 !important;
    min-height: 27px !important;
    height: 27px !important;
    margin: 0 !important;
    font-size: 20px !important;
    line-height: 1 !important;
    font-weight: 500 !important;
    letter-spacing: -.4px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
    white-space: nowrap !important;
}

.dashboard-page .target-overview-card .overall-progress-footnote {
    flex: 0 0 auto !important;
    margin-top: 12px !important;
    padding-top: 0 !important;
    font-size: 8px !important;
    line-height: 1.4 !important;
    text-align: center !important;
}

@media (max-width: 1150px) {
    .dashboard-page .dashboard-visualization-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 16px !important;
    }
    .dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
    .dashboard-page .dashboard-visualization-grid > .target-overview-card {
        grid-column: 1 !important;
        grid-row: auto !important;
        min-height: 390px !important;
    }
    .dashboard-page .target-overview-card .target-gauge-layout {
        grid-template-columns: minmax(170px, .72fr) minmax(0, 1.65fr) !important;
    }
}

@media (max-width: 760px) {
    .dashboard-page .target-overview-card .target-gauge-layout {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 12px !important;
    }
    .dashboard-page .target-overview-card .target-gauge-visual {
        max-width: 240px !important;
        margin: 0 auto !important;
    }
}

@media (max-width: 520px) {
    .dashboard-page .target-overview-card {
        padding: 18px 14px !important;
    }
    .dashboard-page .target-overview-card .overall-progress-metrics {
        grid-template-columns: minmax(0, 1fr) !important;
    }
    .dashboard-page .target-overview-card .overall-progress-metric {
        min-height: 68px !important;
    }
}



/* =========================================================
   FINAL LAYOUT CORRECTION — EQUAL PANELS + TOP BORDER ACCENT
   1) Academic Year Performance and Target vs Achieved are 50/50.
   2) RAG accent is absolutely anchored inside the card's top border.
      It does not occupy layout space or push the heading down.
   ========================================================= */
.dashboard-page .dashboard-visualization-grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
    gap: 20px !important;
    align-items: stretch !important;
}

.dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
.dashboard-page .dashboard-visualization-grid > .target-overview-card {
    grid-row: 1 !important;
    min-width: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    min-height: 490px !important;
    height: 100% !important;
    box-sizing: border-box !important;
}

.dashboard-page .dashboard-visualization-grid > .achievement-chart-card {
    grid-column: 1 !important;
}

.dashboard-page .dashboard-visualization-grid > .target-overview-card {
    grid-column: 2 !important;
    position: relative !important;
    isolation: isolate !important;
    overflow: hidden !important;
}

/* Disable the competing pseudo-element; use the actual RAG accent node. */
.dashboard-page .target-overview-card::before {
    content: none !important;
    display: none !important;
}

/* IMPORTANT: later generic child rules had changed this node to
   position:relative, making it sit in the content flow below the border.
   This more-specific final rule pins it to the inside top edge. */
.dashboard-page .target-overview-card > .overall-progress-accent {
    display: block !important;
    position: absolute !important;
    top: 1px !important;
    left: 1px !important;
    right: 1px !important;
    bottom: auto !important;
    width: auto !important;
    height: 3px !important;
    min-height: 3px !important;
    max-height: 3px !important;
    margin: 0 !important;
    padding: 0 !important;
    flex: none !important;
    align-self: auto !important;
    transform: none !important;
    border-radius: 16px 16px 0 0 !important;
    z-index: 10 !important;
    pointer-events: none !important;
}

@media (max-width: 1150px) {
    .dashboard-page .dashboard-visualization-grid {
        grid-template-columns: minmax(0, 1fr) !important;
        gap: 16px !important;
    }

    .dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
    .dashboard-page .dashboard-visualization-grid > .target-overview-card {
        grid-column: 1 !important;
        grid-row: auto !important;
        min-height: 390px !important;
    }
}



/* =========================================================
   TARGET VS ACHIEVED — GAUGE ABOVE THE AT-RISK STATUS
   Keep the gauge in the highlighted upper area, with the
   status, progress track and metrics arranged underneath.
   ========================================================= */

.dashboard-page .target-overview-card .target-gauge-layout {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    grid-template-rows: auto auto !important;
    align-content: start !important;
    align-items: start !important;
    justify-items: stretch !important;
    gap: 10px !important;
    width: 100% !important;
    min-width: 0 !important;
    margin: 0 !important;
}

.dashboard-page .target-overview-card .target-gauge-visual {
    grid-column: 1 !important;
    grid-row: 1 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: flex-start !important;
    width: 100% !important;
    max-width: 190px !important;
    min-width: 0 !important;
    margin: 0 auto 2px !important;
    padding: 0 !important;
    text-align: center !important;
}

/* Compact the gauge so its complete reading fits in the highlighted
   band above the At Risk status, without crowding the panel header. */
.dashboard-page .target-overview-card .target-gauge-svg {
    display: block !important;
    width: min(100%, 180px) !important;
    max-width: 180px !important;
    height: auto !important;
    margin: 0 auto !important;
}

.dashboard-page .target-overview-card .target-gauge-scale {
    display: block !important;
    position: relative !important;
    width: min(100%, 180px) !important;
    max-width: 180px !important;
    height: 12px !important;
    margin: -13px auto 0 !important;
    padding: 0 !important;
    font-size: 8px !important;
    line-height: 12px !important;
}

.dashboard-page .target-overview-card .target-gauge-scale span {
    position: absolute !important;
    top: 0 !important;
    display: block !important;
    line-height: 12px !important;
    white-space: nowrap !important;
}

.dashboard-page .target-overview-card .target-gauge-scale span:first-child {
    left: 8.333333% !important;
    right: auto !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-scale span:last-child {
    left: 91.666667% !important;
    right: auto !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-value {
    margin: 0 !important;
    font-size: 21px !important;
    line-height: 1.1 !important;
    font-weight: 500 !important;
    letter-spacing: -.4px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
}

.dashboard-page .target-overview-card .target-gauge-caption {
    margin: 3px 0 0 !important;
    font-size: 9px !important;
    line-height: 1.25 !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-details {
    grid-column: 1 !important;
    grid-row: 2 !important;
    display: block !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    margin: 0 !important;
    align-self: stretch !important;
}

.dashboard-page .target-overview-card .target-gauge-status {
    display: inline-flex !important;
    align-items: center !important;
    margin: 0 0 9px !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-line {
    width: 100% !important;
    margin: 0 0 7px !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-labels {
    width: 100% !important;
    margin: 0 0 12px !important;
}

.dashboard-page .target-overview-card .overall-progress-metrics {
    width: 100% !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 10px !important;
}

/* Keep the unified top-border RAG accent anchored inside the card border. */
.dashboard-page .target-overview-card > .overall-progress-accent {
    top: 1px !important;
    left: 1px !important;
    right: 1px !important;
    width: auto !important;
    height: 3px !important;
    min-height: 3px !important;
    max-height: 3px !important;
    position: absolute !important;
    margin: 0 !important;
    padding: 0 !important;
    flex: none !important;
    z-index: 10 !important;
}

@media (max-width: 760px) {
    .dashboard-page .target-overview-card .target-gauge-visual {
        max-width: 190px !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }
}

@media (max-width: 520px) {
    .dashboard-page .target-overview-card .overall-progress-metrics {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}



/* =========================================================
   TARGET GAUGE — LEFT ALIGNED + SLIGHTLY LARGER
   Keep the gauge group anchored to the left edge of the panel.
   The reading and achieved caption remain centred under the arc.
   ========================================================= */
.dashboard-page .target-overview-card .target-gauge-visual {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: flex-start !important;
    width: min(100%, 230px) !important;
    max-width: 230px !important;
    min-width: 0 !important;
    margin: 0 auto 2px 0 !important;
    padding: 0 !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-svg {
    display: block !important;
    width: min(100%, 220px) !important;
    max-width: 220px !important;
    height: auto !important;
    margin: 0 !important;
}

.dashboard-page .target-overview-card .target-gauge-scale {
    width: min(100%, 220px) !important;
    max-width: 220px !important;
    margin: -15px 0 0 !important;
}

.dashboard-page .target-overview-card .target-gauge-value,
.dashboard-page .target-overview-card .target-gauge-caption {
    width: 100% !important;
    text-align: center !important;
}

@media (max-width: 760px) {
    .dashboard-page .target-overview-card .target-gauge-visual {
        width: min(100%, 230px) !important;
        max-width: 230px !important;
        margin: 0 auto 2px 0 !important;
    }

    .dashboard-page .target-overview-card .target-gauge-svg,
    .dashboard-page .target-overview-card .target-gauge-scale {
        width: min(100%, 220px) !important;
        max-width: 220px !important;
    }
}



/* =========================================================
   TARGET VS ACHIEVED — BALANCED HORIZONTAL COMPOSITION
   Gauge occupies the left 1/3; status, progress and metrics
   occupy the right 2/3. The card's header and RAG border stay
   untouched, and all existing Blade values/calculations remain.
   ========================================================= */
.dashboard-page .target-overview-card {
    display: flex !important;
    flex-direction: column !important;
    min-width: 0 !important;
    min-height: 490px !important;
}

.dashboard-page .target-overview-card > .target-gauge-heading {
    flex: 0 0 auto !important;
    width: 100% !important;
    margin: 0 0 12px !important;
}

.dashboard-page .target-overview-card .target-gauge-layout {
    display: grid !important;
    grid-template-columns: minmax(225px, .78fr) minmax(0, 1.9fr) !important;
    grid-template-rows: minmax(0, 1fr) !important;
    align-items: center !important;
    justify-items: stretch !important;
    align-content: stretch !important;
    gap: 20px !important;
    flex: 1 1 auto !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 300px !important;
    margin: 0 !important;
}

/* Larger gauge, anchored in its own left-hand column. */
.dashboard-page .target-overview-card .target-gauge-visual {
    grid-column: 1 !important;
    grid-row: 1 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    justify-self: start !important;
    width: 100% !important;
    max-width: 250px !important;
    min-width: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-svg {
    display: block !important;
    width: min(100%, 245px) !important;
    max-width: 245px !important;
    height: auto !important;
    margin: 0 auto !important;
}

.dashboard-page .target-overview-card .target-gauge-scale {
    display: block !important;
    position: relative !important;
    width: min(100%, 245px) !important;
    max-width: 245px !important;
    height: 15px !important;
    margin: -15px auto 0 !important;
    padding: 0 !important;
    font-size: 9px !important;
    line-height: 15px !important;
}

.dashboard-page .target-overview-card .target-gauge-scale span {
    position: absolute !important;
    top: 0 !important;
    display: block !important;
    line-height: 15px !important;
    white-space: nowrap !important;
}

.dashboard-page .target-overview-card .target-gauge-scale span:first-child {
    left: 8.333333% !important;
    right: auto !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-scale span:last-child {
    left: 91.666667% !important;
    right: auto !important;
    transform: translateX(-50%) !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-value {
    width: 100% !important;
    margin: 5px 0 0 !important;
    font-size: 27px !important;
    line-height: 1.1 !important;
    font-weight: 500 !important;
    letter-spacing: -.45px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
    text-align: center !important;
}

.dashboard-page .target-overview-card .target-gauge-caption {
    width: 100% !important;
    margin: 5px 0 0 !important;
    font-size: 10px !important;
    line-height: 1.35 !important;
    text-align: center !important;
}

/* The right column uses the width for the status, progress and tiles. */
.dashboard-page .target-overview-card .target-gauge-details {
    grid-column: 2 !important;
    grid-row: 1 !important;
    display: block !important;
    align-self: center !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: none !important;
    margin: 0 !important;
}

.dashboard-page .target-overview-card .target-gauge-status {
    display: inline-flex !important;
    align-items: center !important;
    margin: 0 0 12px !important;
    padding: 7px 11px !important;
    font-size: 10px !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-line {
    display: block !important;
    width: 100% !important;
    height: 6px !important;
    min-height: 6px !important;
    max-height: 6px !important;
    margin: 0 0 8px !important;
    overflow: hidden !important;
    border-radius: 999px !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-line-fill {
    display: block !important;
    height: 6px !important;
    min-height: 6px !important;
    max-height: 6px !important;
    border-radius: 999px !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-labels {
    display: flex !important;
    justify-content: space-between !important;
    align-items: center !important;
    gap: 10px !important;
    width: 100% !important;
    margin: 0 0 15px !important;
    font-size: 10px !important;
    line-height: 1.35 !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-labels strong {
    font-size: 10px !important;
    font-weight: 500 !important;
    white-space: nowrap !important;
}

.dashboard-page .target-overview-card .overall-progress-metrics {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    align-items: stretch !important;
    gap: 10px !important;
    width: 100% !important;
    margin: 0 !important;
}

.dashboard-page .target-overview-card .overall-progress-metric {
    display: grid !important;
    grid-template-rows: 27px 30px !important;
    align-content: start !important;
    align-items: start !important;
    min-width: 0 !important;
    min-height: 82px !important;
    padding: 11px 12px !important;
    border-radius: 12px !important;
}

.dashboard-page .target-overview-card .overall-metric-topline {
    display: flex !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    gap: 7px !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 27px !important;
    height: 27px !important;
    margin: 0 !important;
    overflow: hidden !important;
}

.dashboard-page .target-overview-card .overall-metric-icon {
    flex: 0 0 18px !important;
    width: 18px !important;
    height: 18px !important;
}

.dashboard-page .target-overview-card .overall-metric-label {
    flex: 1 1 auto !important;
    min-width: 0 !important;
    overflow: hidden !important;
    font-size: 8px !important;
    line-height: 1.2 !important;
    font-weight: 600 !important;
    letter-spacing: .025em !important;
    white-space: nowrap !important;
    text-overflow: ellipsis !important;
}

.dashboard-page .target-overview-card .overall-progress-metric > strong {
    display: flex !important;
    align-items: center !important;
    min-width: 0 !important;
    min-height: 30px !important;
    height: 30px !important;
    margin: 0 !important;
    font-size: 22px !important;
    line-height: 1 !important;
    font-weight: 500 !important;
    letter-spacing: -.4px !important;
    font-variant-numeric: tabular-nums lining-nums !important;
    white-space: nowrap !important;
}

/* Keep the card note at the bottom without pushing the main content apart. */
.dashboard-page .target-overview-card .overall-progress-footnote {
    flex: 0 0 auto !important;
    margin: 10px 0 0 !important;
    padding: 0 !important;
    font-size: 8px !important;
    line-height: 1.4 !important;
    text-align: center !important;
}

/* On narrow cards, stack the gauge over the details to prevent cramped tiles. */
@media (max-width: 680px) {
    .dashboard-page .target-overview-card .target-gauge-layout {
        grid-template-columns: minmax(0, 1fr) !important;
        grid-template-rows: auto auto !important;
        gap: 16px !important;
        min-height: 0 !important;
    }

    .dashboard-page .target-overview-card .target-gauge-visual {
        grid-column: 1 !important;
        grid-row: 1 !important;
        justify-self: center !important;
        width: min(100%, 245px) !important;
        max-width: 245px !important;
        margin: 0 auto !important;
    }

    .dashboard-page .target-overview-card .target-gauge-details {
        grid-column: 1 !important;
        grid-row: 2 !important;
    }
}

@media (max-width: 520px) {
    .dashboard-page .target-overview-card .overall-progress-metrics {
        grid-template-columns: minmax(0, 1fr) !important;
    }
}



/* =========================================================
   FINAL SPACING REFINEMENT — USE THE CARD AREA MORE EFFICIENTLY
   Preserve the approved 50:50 panels and horizontal gauge layout.
   Reduce excess vertical height without shrinking the chart bars.
   ========================================================= */
.dashboard-page .dashboard-visualization-grid {
    gap: 18px !important;
    align-items: stretch !important;
}

.dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
.dashboard-page .dashboard-visualization-grid > .target-overview-card {
    min-height: 430px !important;
    height: auto !important;
}

/* Academic chart: tighten the title-to-plot gap and bring the legend
   closer to the chart, while keeping the plot/bar height unchanged. */
.dashboard-page .achievement-chart-card > .section-header {
    padding-bottom: 12px !important;
    margin-bottom: 12px !important;
}

.dashboard-page .achievement-chart-card > .achievement-chart-shell {
    margin-top: 0 !important;
}

.dashboard-page .achievement-chart-card .achievement-chart-legend {
    margin-top: 9px !important;
    padding-top: 8px !important;
    gap: 9px 14px !important;
}

/* Target panel: reduce the minimum content row and let the gauge + details
   remain vertically balanced within the shorter card. */
.dashboard-page .target-overview-card {
    min-height: 430px !important;
    padding-bottom: 16px !important;
}

.dashboard-page .target-overview-card > .target-gauge-heading {
    margin-bottom: 8px !important;
    padding-bottom: 11px !important;
}

.dashboard-page .target-overview-card .target-gauge-layout {
    min-height: 255px !important;
    gap: 16px !important;
    flex: 1 1 auto !important;
}

.dashboard-page .target-overview-card .target-gauge-details {
    align-self: center !important;
}

.dashboard-page .target-overview-card .target-gauge-status {
    margin-bottom: 9px !important;
}

.dashboard-page .target-overview-card .target-gauge-progress-labels {
    margin-bottom: 11px !important;
}

.dashboard-page .target-overview-card .overall-progress-metric {
    min-height: 78px !important;
    padding-top: 9px !important;
    padding-bottom: 9px !important;
}

/* Put the footnote shortly after the metrics, not at the bottom edge. */
.dashboard-page .target-overview-card .overall-progress-footnote {
    margin-top: 9px !important;
    padding-top: 0 !important;
    line-height: 1.35 !important;
}

/* On compact screens, cards size to their content instead of forcing
   a desktop-height blank panel. */
@media (max-width: 1150px) {
    .dashboard-page .dashboard-visualization-grid > .achievement-chart-card,
    .dashboard-page .dashboard-visualization-grid > .target-overview-card {
        min-height: 0 !important;
    }

    .dashboard-page .target-overview-card .target-gauge-layout {
        min-height: 255px !important;
    }
}

@media (max-width: 680px) {
    .dashboard-page .target-overview-card .target-gauge-layout {
        min-height: 0 !important;
        gap: 12px !important;
    }
}


/* =========================================================
   SECTION-LEVEL EXCEL EXPORT CONTROLS
   Compact controls are positioned in the user-highlighted
   header areas. They do not submit surrounding filter forms.
   ========================================================= */
.dashboard-page .dashboard-export-btn {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 0 !important;
    width: 34px !important;
    min-width: 34px !important;
    max-width: 34px !important;
    height: 34px !important;
    min-height: 34px !important;
    padding: 0 !important;
    border: 1px solid #dbe5f1 !important;
    border-radius: 9px !important;
    background: #ffffff !important;
    color: #2563eb !important;
    font-family: inherit !important;
    font-size: 0 !important;
    line-height: 0 !important;
    white-space: nowrap !important;
    cursor: pointer !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .035) !important;
    transition: background .16s ease, border-color .16s ease, box-shadow .16s ease, transform .16s ease !important;
}
.dashboard-page .dashboard-export-btn:hover {
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
    box-shadow: 0 3px 9px rgba(37, 99, 235, .09) !important;
    transform: translateY(-1px);
}
.dashboard-page .dashboard-export-btn:focus-visible {
    outline: 3px solid rgba(37, 99, 235, .16) !important;
    outline-offset: 2px !important;
}
.dashboard-page .dashboard-export-btn svg {
    display: block !important;
    width: 15px !important;
    height: 15px !important;
    flex: 0 0 15px !important;
    fill: none !important;
    stroke: currentColor !important;
    stroke-width: 1.8 !important;
    stroke-linecap: round !important;
    stroke-linejoin: round !important;
}
.dashboard-page .section-header-actions {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 10px !important;
    min-width: 0 !important;
    margin-left: auto !important;
}
.dashboard-page .section-header-actions > span {
    color: #8491a3 !important;
    font-size: 9px !important;
    font-weight: 500 !important;
    white-space: nowrap !important;
}
.dashboard-page .target-gauge-heading .target-gauge-export-btn {
    margin-left: auto !important;
    flex: 0 0 auto !important;
}
.dashboard-page .daily-header-actions {
    display: flex !important;
    align-items: flex-end !important;
    justify-content: flex-end !important;
    gap: 9px !important;
    min-width: 0 !important;
    margin-top: 9px !important;
    align-self: flex-end !important;
}
.dashboard-page .daily-header-actions .daily-export-btn {
    flex: 0 0 34px !important;
    margin-bottom: 1px !important;
}
.dashboard-page .daily-header-actions .daily-date-filter {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: flex-end !important;
    gap: 4px !important;
}
.dashboard-page .daily-header-actions .daily-date-filter label {
    display: block !important;
    margin: 0 !important;
    line-height: 1.2 !important;
}
.dashboard-page .daily-header-actions .daily-date-filter input[type="date"] {
    width: 184px !important;
    max-width: 100% !important;
}
.dashboard-page .status-card-header {
    padding-right: 58px !important;
}
.dashboard-page .status-card-header .status-export-btn {
    position: absolute !important;
    top: 0 !important;
    right: 0 !important;
    min-height: 27px !important;
    padding: 5px 7px !important;
    font-size: 8px !important;
    z-index: 3 !important;
}
.dashboard-page .status-card-header .status-export-btn svg {
    width: 12px !important;
    height: 12px !important;
    flex-basis: 12px !important;
}
@media (max-width: 700px) {
    .dashboard-page .section-header-actions {
        gap: 7px !important;
        flex-wrap: wrap !important;
    }
    .dashboard-page .section-header-actions > span {
        white-space: normal !important;
    }
    .dashboard-page .dashboard-export-btn {
        min-height: 28px !important;
        padding: 5px 8px !important;
    }
    .dashboard-page .daily-header-actions {
        width: 100% !important;
        justify-content: flex-start !important;
        align-self: flex-start !important;
        margin-top: 10px !important;
        flex-wrap: wrap !important;
    }
    .dashboard-page .daily-header-actions .daily-date-filter {
        align-items: flex-start !important;
        justify-content: flex-start !important;
    }
    .dashboard-page .daily-header-actions .daily-date-filter input[type="date"] {
        width: min(184px, 100%) !important;
    }
}


/* Unassigned application volume is operational data, not achievement. */
.dashboard-page .unassigned-applications-kpi::before {
    background: #3b82f6;
}
.dashboard-page .unassigned-applications-kpi .card-value {
    color: #2563eb;
}
.dashboard-page .team-performance-unassigned {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: -2px;
    color: #7b8798;
    font-size: 9px;
    line-height: 1.35;
}
.dashboard-page .team-performance-unassigned strong {
    color: #2563eb;
    font-size: 10px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
}



/* =========================================================
   SUPER ADMIN DASHBOARD — REQUESTED FINAL REFINEMENTS
   ========================================================= */

/* Box the Daily Performance date context and four daily metrics as one unit. */
.dashboard-page .daily-performance-summary-box {
    padding: 13px;
    border: 1px solid #e2eaf4;
    border-radius: 13px;
    background: linear-gradient(145deg, #fbfdff 0%, #ffffff 72%);
    box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 2px 8px rgba(15,23,42,.025);
}
.dashboard-page .daily-performance-summary-box .daily-period-note {
    margin: 0 2px 12px;
    padding: 0 1px 10px;
    border-bottom: 1px solid #edf2f7;
}
.dashboard-page .daily-performance-summary-box .daily-kpi-grid {
    gap: 12px;
}
.dashboard-page .daily-performance-summary-box .daily-kpi-card {
    min-height: 108px;
    box-shadow: 0 2px 7px rgba(15,23,42,.035);
}

/* Place the Daily Performance export icon after the As of date control. */
.dashboard-page .daily-header-actions {
    align-items: flex-end !important;
    gap: 9px !important;
}
.dashboard-page .daily-header-actions .daily-date-filter {
    order: 1 !important;
}
.dashboard-page .daily-header-actions .daily-export-btn {
    order: 2 !important;
    align-self: flex-end !important;
    margin: 0 0 1px !important;
}

/* Performance Health keeps its title at left and puts the export at right. */
.dashboard-page .dashboard-performance-health > .health-section-header {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    width: 100% !important;
    text-align: left !important;
}
.dashboard-page .dashboard-performance-health > .health-section-header h3 {
    width: auto !important;
    flex: 0 1 auto !important;
    margin: 0 !important;
    color: #111827 !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    white-space: nowrap !important;
}
.dashboard-page .dashboard-performance-health > .health-section-header .health-export-actions {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    flex: 0 0 auto !important;
    gap: 9px !important;
    margin-left: auto !important;
}
.dashboard-page .dashboard-performance-health > .health-section-header .health-export-actions > span {
    color: #8491a3 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
    white-space: nowrap !important;
}

/* Soft RAG colour on the unfilled remainder of the semicircle gauge. */
.dashboard-page .target-gauge-track {
    stroke: #edf1f6 !important;
    transition: stroke .25s ease;
}
.dashboard-page .target-gauge-track.status-red { stroke: #fde3e1 !important; }
.dashboard-page .target-gauge-track.status-amber { stroke: #fff0d5 !important; }
.dashboard-page .target-gauge-track.status-green { stroke: #e0f2e6 !important; }
.dashboard-page .target-gauge-track.status-over { stroke: #d9f2ef !important; }
.dashboard-page .target-gauge-track.status-none { stroke: #edf1f6 !important; }

/* Keep the gauge and its right-side metrics vertically aligned. */
@media (min-width: 1151px) {
    .dashboard-page .overall-progress-card .target-gauge-layout {
        align-items: stretch !important;
    }
    .dashboard-page .overall-progress-card .target-gauge-visual {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        align-self: stretch !important;
        min-height: 100% !important;
    }
    .dashboard-page .overall-progress-card .target-gauge-details {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-self: stretch !important;
        min-height: 100% !important;
    }
}


/* SUPER ADMIN LIVE DOT — smooth full fade (100% bright to 0% dim).
   One authoritative animation controls the actual dot. */
#superAdminLiveDot {
    position: relative !important;
    display: inline-block !important;
    width: 7px !important;
    height: 7px !important;
    min-width: 7px !important;
    min-height: 7px !important;
    flex: 0 0 7px !important;
    border-radius: 50% !important;
    background: #39d6b8 !important;

    /* Keep animation properties free of !important so keyframes interpolate. */
    animation: superAdminLiveBlink 1.6s ease-in-out infinite !important;
    animation-play-state: running !important;
    will-change: opacity, transform, box-shadow;
}

/* Subtle halo complements the dot fade; it does not replace it. */
#superAdminLiveDot::after {
    content: "";
    position: absolute;
    inset: -4px;
    border: 1px solid rgba(57,214,184,.36);
    border-radius: 50%;
    pointer-events: none;
    animation: superAdminLiveHalo 1.6s ease-out infinite;
}

/* Smoothly fade all the way down to invisible, then back to full brightness. */
@keyframes superAdminLiveBlink {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
        box-shadow:
            0 0 0 2px rgba(57,214,184,.20),
            0 0 8px rgba(57,214,184,.24);
    }

    50% {
        opacity: 0;
        transform: scale(.92);
        box-shadow:
            0 0 0 1px rgba(57,214,184,0),
            0 0 2px rgba(57,214,184,0);
    }
}

@keyframes superAdminLiveHalo {
    0% {
        opacity: .34;
        transform: scale(.78);
    }

    100% {
        opacity: 0;
        transform: scale(1.7);
    }
}



/* Box the top summary KPIs as one exportable dashboard panel. */
.dashboard-page .dashboard-kpi-summary-panel {
    margin: 10px 0 16px !important;
    padding: 13px 14px 14px !important;
    border: 1px solid #e2eaf4 !important;
    border-radius: 14px !important;
    background: #ffffff !important;
    box-shadow: 0 3px 12px rgba(15,23,42,.035) !important;
}
.dashboard-page .dashboard-kpi-summary-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-height: 34px;
    margin: 0 1px 12px;
    padding: 0 1px 10px;
    border-bottom: 1px solid #edf2f7;
}
.dashboard-page .dashboard-kpi-summary-context {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    flex: 1 1 auto;
    min-width: 0;
    gap: 5px;
    color: #64748b;
    font-size: 9px;
    line-height: 1.45;
    font-weight: 400;
}
.dashboard-page .dashboard-kpi-summary-heading h3 {
    margin: 0;
    color: #111827;
    font-size: 14px;
    line-height: 1.35;
    font-weight: 500;
    letter-spacing: 0;
}
.dashboard-page .dashboard-kpi-summary-heading p {
    margin: 4px 0 0;
    color: #8491a3;
    font-size: 10px;
    line-height: 1.5;
    font-weight: 400;
}
.dashboard-page .dashboard-kpi-summary-roster {
    color: #8491a3;
    font-size: 9px;
    line-height: 1.4;
    font-weight: 400;
}
.dashboard-page .dashboard-kpi-summary-context strong {
    color: #64748b !important;
    font-weight: 500 !important;
}
.dashboard-page .dashboard-kpi-summary-panel .kpis {
    gap: 12px !important;
}
.dashboard-page .dashboard-kpi-summary-panel .card {
    box-shadow: 0 2px 8px rgba(15,23,42,.035) !important;
}
.dashboard-page .dashboard-kpi-summary-panel .kpi-summary-export-btn {
    flex: 0 0 34px !important;
    margin-left: auto !important;
}
@media (max-width: 700px) {
    .dashboard-page .dashboard-kpi-summary-panel {
        padding: 10px !important;
    }
    .dashboard-page .dashboard-kpi-summary-toolbar {
        align-items: flex-start;
    }
    .dashboard-page .dashboard-kpi-summary-context {
        flex-direction: column;
        align-items: flex-start;
    }
}


/* =========================================================
   TARGET VS ACHIEVED — GAUGE VERTICAL ALIGNMENT
   Raise the complete gauge group slightly so its percentage
   aligns more closely with the Total Target metric value.
   Keep the compact/mobile stacked layout unchanged.
   ========================================================= */
@media (min-width: 681px) {
    .dashboard-page .target-overview-card .target-gauge-visual {
        transform: translateY(-18px) !important;
    }
}



/* =========================================================
   DAILY PERFORMANCE — WHOLE-APPLICATION PRESENTATION
   ========================================================= */
.dashboard-page .daily-performance-panel .section-header h3 {
    color: #172b45;
    font-size: 14px;
    font-weight: 500;
}
.dashboard-page .daily-performance-panel .section-header > div > span {
    display: block;
    margin-top: 5px;
    color: #7b899b;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.5;
}
.dashboard-page .daily-performance-summary-box {
    padding: 15px;
    border: 1px solid #e5ebf3;
    border-radius: 14px;
    background: #ffffff;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
}
.dashboard-page .daily-performance-summary-box .daily-period-note {
    margin: 0 2px 13px;
    padding: 0 1px 11px;
    border-bottom: 1px solid #edf1f6;
    color: #8290a2;
    font-size: 10px;
    font-weight: 400;
}
.dashboard-page .daily-performance-summary-box .daily-period-note span:first-child {
    color: #43546a;
    font-weight: 500;
}
.dashboard-page .daily-performance-summary-box .daily-kpi-grid {
    gap: 12px;
}
.dashboard-page .daily-performance-summary-box .daily-kpi-card {
    min-height: 122px;
    padding: 17px;
    border: 1px solid #e7edf4;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
}
.dashboard-page .daily-performance-summary-box .daily-kpi-card .card-label {
    color: #718096;
    font-size: 9px;
    font-weight: 500;
    letter-spacing: .075em;
}
.dashboard-page .daily-performance-summary-box .daily-kpi-card .card-value {
    margin-top: 11px;
    color: #172b45;
    font-size: 28px;
    font-weight: 500;
    line-height: 1.1;
    letter-spacing: -.025em;
    font-variant-numeric: tabular-nums;
}
.dashboard-page .daily-performance-summary-box .daily-kpi-card .card-value.blue { color: #2563eb; }
.dashboard-page .daily-performance-summary-box .daily-kpi-card .card-value.green { color: #15945a; }
.dashboard-page .daily-performance-summary-box .daily-kpi-card .card-value.orange { color: #c47a21; }
.dashboard-page .daily-performance-summary-box .daily-kpi-card .card-small {
    margin-top: 8px;
    color: #8996a7;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.45;
}
.dashboard-page .daily-plan-explainer {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 13px;
    padding: 11px 13px;
    border: 1px solid #e5edf8;
    border-radius: 11px;
    background: #f8fbff;
}
.dashboard-page .daily-plan-explainer-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 21px;
    width: 21px;
    height: 21px;
    border: 1px solid #cfe0fb;
    border-radius: 50%;
    background: #edf5ff;
    color: #3269bd;
    font-size: 11px;
    font-weight: 500;
}
.dashboard-page .daily-plan-explainer-copy { min-width: 0; }
.dashboard-page .daily-plan-explainer-title {
    color: #40536d;
    font-size: 10px;
    font-weight: 500;
    line-height: 1.4;
}
.dashboard-page .daily-plan-explainer-text {
    margin-top: 3px;
    color: #7c8ba0;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.55;
}
@media (max-width: 650px) {
    .dashboard-page .daily-performance-summary-box { padding: 11px; }
    .dashboard-page .daily-performance-summary-box .daily-kpi-card { min-height: 105px; }
    .dashboard-page .daily-plan-explainer { padding: 10px; }
}

</style>
@endpush

@section('content')

<div class="dashboard-page">


        <div class="topbar">

            <div class="page-title">

                <h2>
                    <span>Super Admin Dashboard</span>
                </h2>

                <p>
                    Performance Intelligence &amp; Team Control Center
                </p>

            </div>

            @include('application-rules.partials.shortcut', ['appearance' => 'dark', 'className' => 'superadmin-application-rules-shortcut'])

            <div class="live" role="status" aria-label="Dashboard live status">
                <span id="superAdminLiveDot" class="live-dot" aria-hidden="true"></span>
                LIVE
            </div>

            <button
                type="button"
                class="dashboard-export-btn overall-report-export-btn"
                onclick="downloadSuperAdminExcel('overall-report', event)"
                title="Download overall dashboard report"
                aria-label="Download overall dashboard report"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3v11"></path>
                    <path d="m8 10 4 4 4-4"></path>
                    <path d="M5 17v3h14v-3"></path>
                </svg>
            </button>

        </div>


        <!-- FILTERS -->

        @php
            $filterAcademicYear = $academicYears->firstWhere('id', (int) $selectedAcademicYear);
            $customDateMin = $filterAcademicYear
                ? \Carbon\Carbon::parse($filterAcademicYear->start_date)->toDateString()
                : '';
            $customDateMaxDate = $filterAcademicYear
                ? \Carbon\Carbon::parse($filterAcademicYear->end_date)->startOfDay()
                : now()->startOfDay();
            $todayForCustomRange = now()->startOfDay();
            if ($customDateMaxDate->gt($todayForCustomRange)) {
                $customDateMaxDate = $todayForCustomRange;
            }
            $customDateMax = $customDateMaxDate->toDateString();
        @endphp

        <form
            method="GET"
            action="{{ route('dashboard.super-admin') }}"
            class="filters"
        >

            <input type="hidden" name="daily_date" value="{{ $dailyPerformance['date'] ?? '' }}">

            <div class="filter">

                <label>
                    Academic Year
                </label>

                <select
                    name="academic_year"
                    onchange="document.getElementById('selected-counsellor').value=''; this.form.submit();"
                >

                    @foreach($academicYears as $year)

                        <option
                            value="{{ $year->id }}"
                            {{ (string) $selectedAcademicYear === (string) $year->id ? 'selected' : '' }}
                        >
                            {{ $year->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter">

                <label>
                    Month
                </label>

                <select
                    name="month"
                    onchange="handleSuperAdminMonthFilterChange(this)"
                >

                    @if($selectedAcademicYear)

                        <option
                            value="overall"
                            {{ $selectedMonth === 'overall' ? 'selected' : '' }}
                        >
                            Overall Academic Year
                        </option>

                    @endif

                    <option
                        value="custom"
                        {{ $selectedMonth === 'custom' ? 'selected' : '' }}
                    >
                        Custom Date Range
                    </option>

                    @forelse($availableMonths as $availableMonth)

                        <option
                            value="{{ $availableMonth }}"
                            {{ $selectedMonth === $availableMonth ? 'selected' : '' }}
                        >
                            {{ date('F Y', strtotime($availableMonth . '-01')) }}
                        </option>

                    @empty

                        @if(!$selectedAcademicYear)

                            <option value="">
                                No months available
                            </option>

                        @endif

                    @endforelse

                </select>

            </div>

            <div class="filter custom-date-filter" data-custom-date-control @if($selectedMonth !== 'custom') hidden @endif>
                <label for="super-admin-custom-from-date">From Date</label>
                <input
                    id="super-admin-custom-from-date"
                    type="date"
                    name="from_date"
                    value="{{ $selectedFromDate ?? '' }}"
                    min="{{ $customDateMin }}"
                    max="{{ $customDateMax }}"
                    data-custom-date-input
                    {{ $selectedMonth === 'custom' ? 'required' : '' }}
                >
            </div>

            <div class="filter custom-date-filter" data-custom-date-control @if($selectedMonth !== 'custom') hidden @endif>
                <label for="super-admin-custom-to-date">To Date</label>
                <input
                    id="super-admin-custom-to-date"
                    type="date"
                    name="to_date"
                    value="{{ $selectedToDate ?? '' }}"
                    min="{{ $customDateMin }}"
                    max="{{ $customDateMax }}"
                    data-custom-date-input
                    {{ $selectedMonth === 'custom' ? 'required' : '' }}
                >
            </div>

            <div class="filter custom-range-apply" data-custom-date-control @if($selectedMonth !== 'custom') hidden @endif>
                <label>&nbsp;</label>
                <button type="submit">Apply Date Range</button>
            </div>

            <div class="filter">

                <label>
                    CC Team
                </label>

                <select
                    name="team"
                    onchange="document.getElementById('selected-counsellor').value=''; this.form.submit();"
                >

                    <option value="">
                        All CC Teams
                    </option>

                    @foreach($teams as $team)

                        <option
                            value="{{ $team->id }}"
                            {{ (string)$selectedTeam === (string)$team->id ? 'selected' : '' }}
                        >
                            {{ $team->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter">

                <label>
                    Counsellor
                </label>

                <select
                    id="selected-counsellor"
                    name="counsellor"
                    onchange="this.form.submit()"
                >

                    <option value="">
                        All Counsellors
                    </option>

                    @foreach($counsellors as $counsellor)

                        <option
                            value="{{ $counsellor->id }}"
                            {{ (string)$selectedCounsellor === (string)$counsellor->id ? 'selected' : '' }}
                        >
                            {{ $counsellor->name }}
                        </option>

                    @endforeach

                </select>

            </div>

        </form>

        <section class="section-card dashboard-kpi-summary-panel" aria-label="Dashboard performance summary">
            <div class="dashboard-kpi-summary-toolbar">
                <div class="dashboard-kpi-summary-context">
                    <div class="dashboard-kpi-summary-heading">
                        <h3>Performance Overview</h3>
                        <p>A consolidated snapshot of team targets, achievements, remaining gaps and counsellor performance health.</p>
                    </div>

                    @if($latestRosterUpload)
                        <span class="dashboard-kpi-summary-roster">
                            Latest roster:
                            <strong>
                                {{ $latestRosterUpload->reporting_date
                                    ? \Carbon\Carbon::parse($latestRosterUpload->reporting_date)->format('d M Y')
                                    : 'Completed upload' }}
                            </strong>
                        </span>
                    @endif
                </div>
                <button type="button" class="dashboard-export-btn kpi-summary-export-btn" onclick="downloadSuperAdminExcel('kpi-summary', event)" title="Download KPI summary report" aria-label="Download KPI summary report">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
                </button>
            </div>

            <!-- KPI -->

            <div class="kpis">

            <div class="card">

                <div class="card-label">
                    Counsellors
                </div>

                <div class="card-value">
                    {{ number_format($counsellorCount) }}
                </div>

                <div class="card-small">
                    Active CC team
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Total Target
                </div>

                <div class="card-value blue">
                    {{ number_format($totalTarget) }}
                </div>

                <div class="card-small">

                    @if($selectedMonth === 'overall')
                        Overall academic year
                    @elseif($selectedMonth === 'custom')
                        Custom date range
                    @elseif($selectedMonth)
                        Current month
                    @else
                        Selected period
                    @endif

                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Achieved
                </div>

                @if(
                    ($isSuperAdminDashboard ?? false)
                    && ($unassignedApplicationsIncludedInAchievement ?? false)
                    && (float) ($unassignedApplicationsIncludedTotal ?? 0) > 0
                )
                    <div class="card-value green achieved-reconciliation" aria-label="{{ number_format($assignedCounsellorAchievedForSummary ?? 0) }} counsellor achieved plus {{ number_format($unassignedApplicationsIncludedTotal ?? 0) }} unassigned applications equals {{ number_format($totalAchieved) }} total achieved">
                        <span class="achieved-reconciliation-base">{{ number_format($assignedCounsellorAchievedForSummary ?? 0) }}</span>
                        <span class="achieved-reconciliation-operator" aria-hidden="true">+</span>
                        <span class="achieved-reconciliation-unassigned">{{ number_format($unassignedApplicationsIncludedTotal ?? 0) }}</span>
                        <span class="achieved-reconciliation-operator" aria-hidden="true">=</span>
                        <span class="achieved-reconciliation-total">{{ number_format($totalAchieved) }}</span>
                    </div>
                @else
                    <div class="card-value green">
                        {{ number_format($totalAchieved) }}
                    </div>
                @endif

                <div class="card-small">
                    {{ number_format($achievementPercentage, 1) }}% achievement
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Target Gap
                </div>

                <div class="card-value orange">
                    {{ number_format($targetGap) }}
                </div>

                <div class="card-small">
                    Units remaining
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Overall Application Percentage
                </div>

                <div class="card-value green">
                    {{ number_format($overallApplicationPercentage, 1) }}%
                </div>

                <div class="card-small">
                    Achieved against target
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Remaining Overall Application Percentage
                </div>

                <div class="card-value orange">
                    {{ number_format($remainingOverallApplicationPercentage, 1) }}%
                </div>

                <div class="card-small">
                    Remaining to reach target
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    At Risk
                </div>

                <div class="card-value red">
                    {{ number_format($atRiskCount) }}
                </div>

                <div class="card-small">
                    Below 60% achievement
                </div>

            </div>

            @if($isSuperAdminDashboard ?? false)
                <div class="card unassigned-applications-kpi">
                    <div class="card-label">Unassigned Applications</div>
                    <div class="card-value blue">
                        {{ number_format((int) ($unassignedApplicationsTotal ?? 0)) }}
                    </div>
                    <div class="card-small">
                        @if($unassignedApplicationsIncludedInAchievement ?? false)
                            Included in Overall Achieved above
                        @else
                            Team-level volume · not attributed to selected counsellor
                        @endif
                    </div>
                </div>
            @endif

            </div>
        </section>


        {{-- =========================================================
             DAILY PERFORMANCE — ADDITIVE SECTION
             Whole-number daily goals are balanced to preserve the monthly total.
        ========================================================== --}}
        @php
        /*
         * Applications are whole units, so do not present a fractional daily
         * quota as if a counsellor/team can submit part of an application.
         * Distribute the rounded monthly application target across working days
         * using cumulative floors. This spreads the extra applications evenly
         * and guarantees that all daily quotas add back up to the monthly target.
         */
        $dailyActualForCalculation = !empty($dailyPerformance['daily_entries_found'])
            && ($dailyPerformance['daily_achieved'] ?? null) !== null
            ? (float) $dailyPerformance['daily_achieved']
            : null;

        $dailyMonthlyTargetValue = max(0, (float) ($dailyPerformance['monthly_target'] ?? 0));
        $dailyMonthlyTargetUnits = (int) round($dailyMonthlyTargetValue);
        $dailyMonthWorkingDays = max(0, (int) ($dailyPerformance['month_working_days'] ?? 0));
        $dailyAveragePace = $dailyMonthWorkingDays > 0
            ? $dailyMonthlyTargetUnits / $dailyMonthWorkingDays
            : (isset($dailyPerformance['daily_target']) ? (float) $dailyPerformance['daily_target'] : null);

        $dailySelectedDate = !empty($dailyPerformance['date'])
            ? \Carbon\Carbon::parse($dailyPerformance['date'])->startOfDay()
            : null;

        $dailyIsWorkingDay = $dailySelectedDate
            ? ((array_key_exists('is_working_day', $dailyPerformance)
                ? $dailyPerformance['is_working_day'] !== false
                : true) && !$dailySelectedDate->isSunday())
            : null;

        $dailyWorkingDayIndex = 0;
        if ($dailySelectedDate && $dailyIsWorkingDay && $dailyMonthWorkingDays > 0) {
            $dailyCursor = $dailySelectedDate->copy()->startOfMonth();
            while ($dailyCursor->lte($dailySelectedDate)) {
                if (!$dailyCursor->isSunday()) {
                    $dailyWorkingDayIndex++;
                }
                $dailyCursor->addDay();
            }
        }

        $dailyOperationalTarget = null;
        if (
            $dailyIsWorkingDay
            && $dailyMonthWorkingDays > 0
            && $dailyWorkingDayIndex > 0
            && $dailyWorkingDayIndex <= $dailyMonthWorkingDays
            && $dailyMonthlyTargetUnits > 0
        ) {
            $dailyCurrentCumulativeTarget = (int) floor(
                ($dailyWorkingDayIndex * $dailyMonthlyTargetUnits) / $dailyMonthWorkingDays
            );
            $dailyPreviousCumulativeTarget = (int) floor(
                (($dailyWorkingDayIndex - 1) * $dailyMonthlyTargetUnits) / $dailyMonthWorkingDays
            );
            $dailyOperationalTarget = $dailyCurrentCumulativeTarget - $dailyPreviousCumulativeTarget;
        }

        $dailyPlanMinimum = ($dailyMonthWorkingDays > 0 && $dailyMonthlyTargetUnits > 0)
            ? (int) floor($dailyMonthlyTargetUnits / $dailyMonthWorkingDays)
            : null;
        $dailyPlanMaximum = ($dailyMonthWorkingDays > 0 && $dailyMonthlyTargetUnits > 0)
            ? (int) ceil($dailyMonthlyTargetUnits / $dailyMonthWorkingDays)
            : null;
        $dailyPlanRangeLabel = $dailyPlanMinimum !== null
            ? ($dailyPlanMinimum === $dailyPlanMaximum
                ? number_format($dailyPlanMinimum)
                : number_format($dailyPlanMinimum) . '–' . number_format($dailyPlanMaximum))
            : null;

        $dailyOperationalGap = ($dailyOperationalTarget !== null && $dailyActualForCalculation !== null)
            ? $dailyOperationalTarget - (int) round($dailyActualForCalculation)
            : null;
        $dailyOperationalPercentage = ($dailyOperationalTarget !== null && $dailyOperationalTarget > 0 && $dailyActualForCalculation !== null)
            ? round(($dailyActualForCalculation / $dailyOperationalTarget) * 100, 1)
            : null;

        @endphp
        <section class="section-card daily-performance-panel">
            <div class="section-header daily-performance-header">
                <div>
                    <h3>Daily Performance</h3>
                    <span>
                        Whole-number daily targets are balanced across working days, keeping the monthly target unchanged (Sundays excluded).
                    </span>
                </div>

                @php
                    /*
                     * The previous date bounds were limited to the selected month.
                     * Chrome therefore disabled its previous/next month arrows.
                     * Use the available months in the selected academic year as the
                     * picker range, while keeping the chosen date and month in sync.
                     */
                    $dailyDatePickerMonths = collect($availableMonths ?? [])
                        ->map(fn ($month) => trim((string) $month))
                        ->filter(fn ($month) => preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month))
                        ->sort()
                        ->values();

                    $dailyDatePickerMin = $dailyDatePickerMonths->isNotEmpty()
                        ? $dailyDatePickerMonths->first() . '-01'
                        : ($dailyPerformance['date_min'] ?? null);

                    $dailyDatePickerMax = $dailyDatePickerMonths->isNotEmpty()
                        ? date('Y-m-t', strtotime($dailyDatePickerMonths->last() . '-01'))
                        : ($dailyPerformance['date_max'] ?? null);
                @endphp

                <div class="daily-header-actions">
                    <form method="GET" action="{{ route('dashboard.super-admin') }}" class="daily-date-filter">
                    <input type="hidden" name="academic_year" value="{{ $selectedAcademicYear }}">
                    <input id="super-admin-daily-month" type="hidden" name="month" value="{{ $selectedMonth }}">
                    <input type="hidden" name="team" value="{{ $selectedTeam }}">
                    <input type="hidden" name="counsellor" value="{{ $selectedCounsellor }}">
                    @if(!empty($selectedFromDate))
                        <input type="hidden" name="from_date" value="{{ $selectedFromDate }}">
                    @endif
                    @if(!empty($selectedToDate))
                        <input type="hidden" name="to_date" value="{{ $selectedToDate }}">
                    @endif
                    <label for="super-admin-daily-date">As of date</label>
                    @if(!empty($dailyPerformance['date_min']) && !empty($dailyPerformance['date_max']) && $dailyPerformance['date_min'] <= $dailyPerformance['date_max'])
                        <input
                            id="super-admin-daily-date"
                            type="date"
                            name="daily_date"
                            value="{{ $dailyPerformance['date'] ?? '' }}"
                            min="{{ $dailyDatePickerMin }}"
                            max="{{ $dailyDatePickerMax }}"
                            onchange="if (this.value && document.getElementById('super-admin-daily-month').value !== 'custom') { document.getElementById('super-admin-daily-month').value = this.value.slice(0, 7); } this.form.submit();"
                        >
                    @else
                        <span class="daily-date-pending">Month not started</span>
                    @endif
                    </form>
                    <button type="button" class="dashboard-export-btn daily-export-btn" onclick="downloadSuperAdminExcel('daily-performance', event)" title="Download Daily Performance report" aria-label="Download Daily Performance report">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
                    </button>
                </div>
            </div>

            @if(!empty($dailyPerformance['month_label']))
                <div class="daily-performance-summary-box" aria-label="Daily performance summary">
                <div class="daily-period-note">
                    <span>{{ $dailyPerformance['month_label'] }}</span>
                    @if(!empty($dailyPerformance['date']))
                        <span>Achievement through {{ \Carbon\Carbon::parse($dailyPerformance['date'])->format('d M Y') }}</span>
                    @else
                        <span>Planning view · no daily actuals yet</span>
                    @endif
                </div>

                <div class="daily-kpi-grid">
                    <div class="card daily-kpi-card">
                        <div class="card-label">Daily Target</div>
                        <div class="card-value blue daily-target-value">
                            @if($dailyOperationalTarget !== null)
                                {{ number_format($dailyOperationalTarget) }}
                            @elseif($dailyIsWorkingDay === false)
                                —
                            @elseif($dailyPlanRangeLabel !== null)
                                {{ $dailyPlanRangeLabel }}
                            @else
                                —
                            @endif
                        </div>
                        <div class="card-small">
                            @if($dailyIsWorkingDay === false)
                                Non-working day · no daily target
                            @elseif($dailyOperationalTarget !== null)
                                Whole applications planned for this date
                            @else
                                Whole-number daily planning range
                            @endif
                        </div>
                    </div>

                    <div class="card daily-kpi-card">
                        <div class="card-label">Daily Achieved</div>
                        <div class="card-value green">
                            @if(($dailyPerformance['daily_achieved'] ?? null) !== null && !empty($dailyPerformance['daily_entries_found']))
                                {{ number_format((float) $dailyPerformance['daily_achieved']) }}
                            @else
                                —
                            @endif
                        </div>
                        <div class="card-small">
                            @if(empty($dailyPerformance['date']))
                                Waiting for month start
                            @elseif(empty($dailyPerformance['daily_entries_found']))
                                Awaiting MIS daily entry
                            @elseif(($dailyPerformance['daily_unassigned_included'] ?? 0) > 0)
                                Includes {{ number_format((int) $dailyPerformance['daily_unassigned_included']) }} unassigned applications
                            @elseif(($dailyPerformance['daily_unassigned'] ?? 0) > 0)
                                Team has {{ number_format((int) $dailyPerformance['daily_unassigned']) }} unassigned; not included in this counsellor view
                            @else
                                Applications recorded on selected date
                            @endif
                        </div>
                    </div>

                    <div class="card daily-kpi-card">
                        <div class="card-label">Daily Gap</div>
                        <div class="card-value {{ $dailyOperationalGap !== null && $dailyOperationalGap <= 0 ? 'green' : 'orange' }}">
                            @if($dailyOperationalGap !== null)
                                {{ number_format(abs($dailyOperationalGap)) }}
                            @else
                                —
                            @endif
                        </div>
                        <div class="card-small">
                            @if($dailyOperationalGap === null)
                                Waiting for daily entry
                            @elseif($dailyOperationalGap > 0)
                                Applications still needed to meet today's plan
                            @elseif($dailyOperationalGap < 0)
                                Applications above today's plan
                            @else
                                Today's daily target achieved
                            @endif
                        </div>
                    </div>

                    <div class="card daily-kpi-card">
                        <div class="card-label">Daily Achievement</div>
                        <div class="card-value">
                            @if($dailyOperationalPercentage !== null)
                                {{ number_format($dailyOperationalPercentage, 1) }}%
                            @else
                                —
                            @endif
                        </div>
                        <div class="card-small">Achieved against today's whole-number target</div>
                    </div>
                </div>

                @if($dailyMonthlyTargetUnits > 0 && $dailyMonthWorkingDays > 0 && $dailyAveragePace !== null)
                    <div class="daily-plan-explainer">
                        <div class="daily-plan-explainer-icon" aria-hidden="true">i</div>
                        <div class="daily-plan-explainer-copy">
                            <div class="daily-plan-explainer-title">Why the daily target can be {{ $dailyPlanRangeLabel }} applications</div>
                            <div class="daily-plan-explainer-text">
                                {{ number_format($dailyMonthlyTargetUnits) }} monthly applications ÷
                                {{ number_format($dailyMonthWorkingDays) }} working days =
                                {{ number_format($dailyAveragePace, 1) }} on average. The daily plan uses whole applications
                                and balances {{ $dailyPlanRangeLabel }} across the month, so the total stays at
                                {{ number_format($dailyMonthlyTargetUnits) }}.
                            </div>
                        </div>
                    </div>
                @endif
                </div>
            @else
                <div class="daily-empty-state">
                    Daily performance is unavailable because there is no applicable academic-year period for the current selection.
                </div>
            @endif
        </section>

        {{-- =========================================================
             TEAM-WISE TARGET PACE — ADDITIVE SECTION
        ========================================================== --}}
        <section class="section-card team-target-pace-panel">
            <div class="section-header">
                <h3>Team-wise Target Pace</h3>
                <div class="section-header-actions">
                    <span>Average achievement each team needs to complete its monthly target</span>
                    <button type="button" class="dashboard-export-btn " onclick="downloadSuperAdminExcel('team-wise-target-pace', event)" title="Download" aria-label="Download">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>
                </div>
            </div>

            @if(!empty($dailyPerformance['month_label']))
                <div class="team-pace-summary">
                    <div>
                        <span class="team-pace-summary-label">Working days in month</span>
                        <strong>{{ number_format((int) ($dailyPerformance['month_working_days'] ?? 0)) }}</strong>
                    </div>
                    <div>
                        <span class="team-pace-summary-label">Elapsed working days</span>
                        <strong>{{ number_format((int) ($dailyPerformance['elapsed_working_days'] ?? 0)) }}</strong>
                    </div>
                    <div>
                        <span class="team-pace-summary-label">Remaining working days</span>
                        <strong>{{ number_format((int) ($dailyPerformance['remaining_working_days'] ?? 0)) }}</strong>
                    </div>
                    <div>
                        <span class="team-pace-summary-label">Monthly target in scope</span>
                        <strong>{{ number_format((float) ($dailyPerformance['monthly_target'] ?? 0)) }}</strong>
                    </div>
                </div>

                <div class="daily-pace-table-wrap">
                    <table class="daily-pace-table">
                        <thead>
                            <tr>
                                <th>CC Team</th>
                                <th class="text-right">Monthly Target</th>
                                <th class="text-right">Achieved to Date</th>
                                <th class="text-right">Unassigned {{ $selectedCounsellor ? '(team reference)' : '(included)' }}</th>
                                <th class="text-right">Remaining Target</th>
                                <th class="text-right">Actual Avg. / Day</th>
                                <th class="text-right">Required Avg. / Day</th>
                                <th>Pace Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyTeamPace ?? collect() as $pace)
                                <tr>
                                    <td class="daily-pace-team-name">{{ $pace['team'] }}</td>
                                    <td class="text-right">{{ number_format((float) $pace['monthly_target']) }}</td>
                                    <td class="text-right">{{ number_format((float) $pace['achieved_to_date']) }}</td>
                                    <td class="text-right" style="color:#2563eb;">{{ number_format((float) ($pace['unassigned_achieved_to_date'] ?? 0)) }}</td>
                                    <td class="text-right">{{ number_format((float) $pace['remaining_target']) }}</td>
                                    <td class="text-right">
                                        {{ $pace['actual_average_per_day'] !== null ? number_format((float) $pace['actual_average_per_day'], 1) : '—' }}
                                    </td>
                                    <td class="text-right daily-pace-required">
                                        {{ $pace['required_average_per_day'] !== null ? number_format((float) $pace['required_average_per_day'], 1) : '—' }}
                                    </td>
                                    <td>
                                        <span class="daily-pace-status {{ 'is-' . ($pace['status_class'] ?? 'muted') }}">
                                            {{ $pace['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="daily-pace-empty">
                                        No monthly counsellor targets or achievement records are available for this team/date selection.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="daily-pace-footnote">
                    Achieved to Date includes attributed counsellor applications plus unassigned applications for the CC Team through the selected date. The Unassigned column is a breakdown already included in Achieved to Date. Individual counsellor views do not absorb team-level unassigned counts; incentive counts are excluded.
                </div>
            @else
                <div class="daily-empty-state">Team-wise target pace is unavailable for the current academic-year selection.</div>
            @endif
        </section>

        <!-- CHARTS -->

        <div class="grid-two dashboard-visualization-grid">

    {{-- ACADEMIC YEAR MONTHLY ACHIEVEMENT --}}

    <div class="section-card achievement-chart-card">

        <div class="section-header">
            <h3>Academic Year Performance</h3>
            <div class="section-header-actions">
                <span>Monthly achievement against target</span>
                <button type="button" class="dashboard-export-btn " onclick="downloadSuperAdminExcel('academic-year-performance', event)" title="Download" aria-label="Download">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>
            </div>
        </div>

        @php
            $trendChartData = collect($academicYearPerformance ?? [])
                ->map(function ($monthData) {
                    return [
                        'month' => (string) ($monthData['month'] ?? ''),
                        'month_key' => (string) ($monthData['month_key'] ?? ''),
                        'target' => (float) ($monthData['target'] ?? 0),
                        'achieved' => (float) ($monthData['achieved'] ?? 0),
                        'percentage' => (float) ($monthData['percentage'] ?? 0),
                    ];
                })
                ->values();
        @endphp

        <div class="achievement-chart-shell">

            <div class="achievement-chart-axis" aria-hidden="true">
                <span>120%</span>
                <span>100%</span>
                <span>60%</span>
                <span>0%</span>
            </div>

            <div class="achievement-chart-main">

                <div class="achievement-chart-columns">

                    @forelse($trendChartData as $monthData)

                        @php
                            $monthPercentage = (float) ($monthData['percentage'] ?? 0);
                            $monthHasTarget = (float) ($monthData['target'] ?? 0) > 0;
                            $monthBarHeight = $monthHasTarget
                                ? min(max($monthPercentage, 0), 120) / 120 * 100
                                : 0;
                            // Keep the hover card just above the bar, with a minimum offset for zero/short bars.
                            $monthTooltipBottom = max($monthBarHeight, 18);
                        @endphp

                        <div
                            class="achievement-month-column {{ $monthHasTarget ? 'has-target' : 'no-target' }}"
                            tabindex="0"
                            aria-label="{{ strtoupper($monthData['month']) }}{{ $monthData['month_key'] ? ' ' . $monthData['month_key'] : '' }}: {{ number_format($monthData['achieved']) }} applications, target {{ number_format($monthData['target']) }}, achievement {{ number_format($monthPercentage, 1) }} percent"
                        >

                            <div
                                class="achievement-month-plot"
                                style="--month-tooltip-bottom: {{ number_format($monthTooltipBottom, 2, '.', '') }}%;"
                            >
                                <div
                                    class="achievement-month-bar"
                                    style="height: {{ number_format($monthBarHeight, 2, '.', '') }}%;"
                                ></div>

                                <div class="achievement-month-tooltip" role="status">
                                    <span class="achievement-month-tooltip-date">
                                        {{ strtoupper($monthData['month']) }}{{ $monthData['month_key'] ? ' · ' . $monthData['month_key'] : '' }}
                                    </span>
                                    <span class="achievement-month-tooltip-count">
                                        {{ number_format($monthData['achieved']) }} applications
                                    </span>
                                    <span class="achievement-month-tooltip-meta">
                                        Target: {{ number_format($monthData['target']) }}
                                        <span aria-hidden="true">·</span>
                                        {{ number_format($monthPercentage, 1) }}% achieved
                                    </span>
                                </div>
                            </div>

                            <div class="achievement-month-label">
                                {{ strtoupper($monthData['month']) }}
                            </div>

                        </div>

                    @empty

                        <div class="achievement-chart-empty">
                            No monthly performance data is available for this academic year.
                        </div>

                    @endforelse

                </div>

                <div class="achievement-chart-target-line" aria-hidden="true">
                    <span>100% target</span>
                </div>

                <div class="achievement-chart-gridline achievement-chart-gridline-60" aria-hidden="true"></div>
                <div class="achievement-chart-gridline achievement-chart-gridline-0" aria-hidden="true"></div>

            </div>

        </div>

        <div class="achievement-chart-legend">
            <span class="achievement-legend-item">
                <span class="achievement-legend-swatch"></span>
                Monthly achievement
            </span>
            <span class="achievement-legend-item">
                <span class="achievement-legend-target"></span>
                100% target
            </span>
            <span class="achievement-legend-note">
                Hover over a month to view achieved and target values.
            </span>
        </div>

    </div>


    {{-- OVERALL APPLICATION PROGRESS --}}

    @php
        if ($dashboardGaugeTarget <= 0) {
            $targetGaugeStatusClass = 'none';
            $targetGaugeStatusLabel = 'Target Not Configured';
        } elseif (!$dashboardGaugeHasActualData) {
            $targetGaugeStatusClass = 'none';
            $targetGaugeStatusLabel = 'Not Reported';
        } elseif ($dashboardGaugePercentage >= 110) {
            $targetGaugeStatusClass = 'over';
            $targetGaugeStatusLabel = 'Over Target';
        } elseif ($dashboardGaugePercentage >= 90) {
            $targetGaugeStatusClass = 'green';
            $targetGaugeStatusLabel = 'Healthy';
        } elseif ($dashboardGaugePercentage >= 60) {
            $targetGaugeStatusClass = 'amber';
            $targetGaugeStatusLabel = 'Needs Improvement';
        } else {
            $targetGaugeStatusClass = 'red';
            $targetGaugeStatusLabel = 'At Risk';
        }
    @endphp

    @php
        $overallProgressValue = (float) ($dashboardGaugePercentage ?? 0);
        $overallProgressWidth = ($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData)
            ? min(max($overallProgressValue, 0), 100)
            : 0;
        $gaugeArcLength = 314.16;
        $gaugeDashOffset = $gaugeArcLength * (1 - ($overallProgressWidth / 100));
        $gaugeNeedleAngle = -90 + ($overallProgressWidth * 1.8);
    @endphp

    {{-- UNIFIED TARGET VS ACHIEVED PANEL --}}
    <div class="section-card overall-progress-card target-overview-card status-{{ $targetGaugeStatusClass }}">
        <div class="overall-progress-accent status-{{ $targetGaugeStatusClass }}" aria-hidden="true"></div>

        <div class="section-header target-gauge-heading">
            <div class="target-gauge-heading-title">
                <span class="target-gauge-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" focusable="false">
                        <circle cx="12" cy="12" r="8.5"></circle>
                        <circle cx="12" cy="12" r="4.8"></circle>
                        <circle cx="12" cy="12" r="1.4"></circle>
                        <path d="M14.5 9.5 21 3m-5.5 0H21v5.5"></path>
                    </svg>
                </span>
                <div class="target-gauge-heading-copy">
                    <h3>Target vs achieved</h3>
                    <span>{{ $dashboardGaugeCaption }}</span>
                </div>
            </div>
            <button type="button" class="dashboard-export-btn target-gauge-export-btn" onclick="downloadSuperAdminExcel('target-vs-achieved', event)" title="Download" aria-label="Download">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>
        </div>

        @if($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData && $dashboardGaugePercentage >= 100)
            <div class="overall-progress-confetti" aria-hidden="true">
                @for($i = 0; $i < 84; $i++)
                    <span style="
                        --x: {{ ($i * 31 + 4) % 96 }}%;
                        --delay: -{{ ($i % 21) * .23 }}s;
                        --duration: {{ 2.8 + (($i % 9) * .24) }}s;
                        --drift: {{ (($i % 2) ? 1 : -1) * (18 + ($i % 68)) }}px;
                        --color: {{ ['#16a34a', '#22c55e', '#4ade80', '#86efac', '#facc15', '#fb923c', '#ec4899', '#38bdf8'][$i % 8] }};
                    "></span>
                @endfor
            </div>
        @endif

        <div class="target-gauge-layout">
            <div class="target-gauge-visual" role="img"
                 aria-label="Achievement {{ $dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData ? number_format($dashboardGaugePercentage, 1) . '%' : 'not available' }}">
                <svg class="target-gauge-svg" viewBox="0 0 240 150" aria-hidden="true">
                    <path class="target-gauge-track status-{{ $targetGaugeStatusClass }}" d="M 20 132 A 100 100 0 0 1 220 132" />
                    <path class="target-gauge-progress status-{{ $targetGaugeStatusClass }}" d="M 20 132 A 100 100 0 0 1 220 132"
                          style="stroke-dasharray: {{ $gaugeArcLength }}; stroke-dashoffset: {{ $gaugeDashOffset }};" />
                    <circle cx="20" cy="132" r="4" class="target-gauge-endpoint"/>
                    <circle cx="220" cy="132" r="4" class="target-gauge-endpoint"/>
                    <g class="target-gauge-needle status-{{ $targetGaugeStatusClass }}" style="transform: rotate({{ $gaugeNeedleAngle }}deg);">
                        <line x1="120" y1="132" x2="120" y2="47"/>
                        <circle cx="120" cy="132" r="6"/>
                    </g>
                </svg>
                <div class="target-gauge-scale"><span>0</span><span>100%</span></div>
                <div class="target-gauge-value status-{{ $targetGaugeStatusClass }}">
                    @if($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData)
                        {{ number_format($dashboardGaugePercentage, 1) }}%
                    @else
                        —
                    @endif
                </div>
                <div class="target-gauge-caption">
                    {{ number_format($dashboardGaugeAchieved) }} of {{ number_format($dashboardGaugeTarget) }} achieved
                </div>
            </div>

            <div class="target-gauge-details">
                <div class="target-gauge-status status-{{ $targetGaugeStatusClass }}">
                    <span class="overall-status-dot"></span>
                    {{ $targetGaugeStatusLabel }}
                </div>
                @if($dashboardGaugeTarget > 0 && $dashboardGaugeHasActualData && $dashboardGaugePercentage >= 100)
                    <div class="overall-target-achieved">
                        <span class="overall-target-achieved-icon">✓</span>
                        Target achieved — excellent work!
                    </div>
                @endif
                <div class="target-gauge-progress-line status-{{ $targetGaugeStatusClass }}">
                    <div class="target-gauge-progress-line-fill status-{{ $targetGaugeStatusClass }}"
                         style="width: {{ number_format($overallProgressWidth, 2, '.', '') }}%;"></div>
                </div>
                <div class="target-gauge-progress-labels status-{{ $targetGaugeStatusClass }}">
                    <span>Progress</span>
                    <strong>{{ number_format($overallProgressWidth, 1) }}% of target</strong>
                </div>
                <div class="overall-progress-metrics">
                    <div class="overall-progress-metric metric-target">
                        <div class="overall-metric-topline">
                            <span class="overall-metric-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" focusable="false">
                                    <circle cx="12" cy="12" r="8"></circle>
                                    <circle cx="12" cy="12" r="4"></circle>
                                    <circle cx="12" cy="12" r="1.2"></circle>
                                    <path d="m14.5 9.5 5-5m-4 0h4v4"></path>
                                </svg>
                            </span>
                            <span class="overall-metric-label">Total target</span>
                        </div>
                        <strong>{{ number_format($dashboardGaugeTarget) }}</strong>
                    </div>
                    <div class="overall-progress-metric metric-achieved">
                        <div class="overall-metric-topline">
                            <span class="overall-metric-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" focusable="false">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="m7.5 12.2 3 3 6-6.4"></path>
                                </svg>
                            </span>
                            <span class="overall-metric-label">Achieved</span>
                        </div>
                        <strong>{{ number_format($dashboardGaugeAchieved) }}</strong>
                    </div>
                    <div class="overall-progress-metric metric-remaining">
                        <div class="overall-metric-topline">
                            <span class="overall-metric-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" focusable="false">
                                    <path d="m12 3 9 5-9 5-9-5 9-5Z"></path>
                                    <path d="m3 12 9 5 9-5M3 16l9 5 9-5"></path>
                                </svg>
                            </span>
                            <span class="overall-metric-label">Remaining</span>
                        </div>
                        <strong>{{ number_format($dashboardGaugeRemaining) }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="overall-progress-footnote">
            @if($dashboardGaugeTarget <= 0)
                Configure an official target to start tracking progress.
            @elseif(!$dashboardGaugeHasActualData)
                Progress will appear here when performance data is reported.
            @else
                {{ number_format($dashboardGaugeAchieved) }} of {{ number_format($dashboardGaugeTarget) }} achieved for {{ $dashboardGaugeCaption }}.
            @endif
        </div>
    </div>

</div>


<!-- TEAM PERFORMANCE + PERFORMANCE HEALTH -->

        <div class="dashboard-overview-grid">

            {{-- PERFORMANCE HEALTH --}}

            <div class="section-card dashboard-overview-card dashboard-performance-health">

                <div class="section-header health-section-header">
                    <h3>Performance health</h3>
                    <div class="section-header-actions health-export-actions">
                        <span>counsellors per band</span>
                        <button type="button" class="dashboard-export-btn" onclick="downloadSuperAdminExcel('performance-health', event)" title="Download Performance Health report" aria-label="Download Performance Health report">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="health-band-grid">

                    <div class="health-band-card health-band-green">
                        <div class="health-band-label">
                            <span class="health-band-dot"></span>
                            <span>Green (≥ 90%)</span>
                        </div>
                        <strong>{{ number_format($performanceHealthGreen) }}</strong>
                    </div>

                    <div class="health-band-card health-band-yellow">
                        <div class="health-band-label">
                            <span class="health-band-dot"></span>
                            <span>Yellow (60–89%)</span>
                        </div>
                        <strong>{{ number_format($performanceHealthAmber) }}</strong>
                    </div>

                    <div class="health-band-card health-band-red">
                        <div class="health-band-label">
                            <span class="health-band-dot"></span>
                            <span>Red (&lt; 60%)</span>
                        </div>
                        <strong>{{ number_format($performanceHealthRed) }}</strong>
                    </div>

                    <div class="health-band-card health-band-neutral">
                        <div class="health-band-label">
                            <span class="health-band-dot"></span>
                            <span>No target</span>
                        </div>
                        <strong>
                            {{ ($performanceHealthNoTarget ?? 0) > 0
                                ? number_format($performanceHealthNoTarget)
                                : '—' }}
                        </strong>
                    </div>

                </div>

                @if(($performanceHealthNotReported ?? 0) > 0)
                    <div class="health-unreported-note">
                        Not reported: {{ number_format($performanceHealthNotReported) }} counsellors
                    </div>
                @endif

            </div>


            {{-- TEAM PERFORMANCE --}}

            <div class="section-card dashboard-overview-card dashboard-team-performance">

                <div class="section-header">
                    <h3>Team performance</h3>
                    <div class="section-header-actions">
                        <span>achieved / target</span>
                        <button type="button" class="dashboard-export-btn " onclick="downloadSuperAdminExcel('team-performance', event)" title="Download" aria-label="Download">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>
                    </div>
                </div>

                <div class="team-performance-list">

                    @forelse($teamPerformance as $team)

                        @php
                            $percentage = (float) ($team['percentage'] ?? 0);
                            $hasActualData = !empty($team['has_actual_data']);
                            $hasTeamTarget = (float) ($team['target'] ?? 0) > 0;

                            // Teams without a configured target show actual volume
                            // without receiving a misleading 0% / red status.
                            if (!$hasActualData || !$hasTeamTarget) {
                                $statusClass = 'team-status-neutral';
                                $barColor = '#a8b1bf';
                                $trackColor = '#edf1f6';
                            } elseif ($percentage >= 90) {
                                $statusClass = 'team-status-good';
                                $barColor = '#15934b';
                                $trackColor = '#e1f4e8';
                            } elseif ($percentage >= 60) {
                                $statusClass = 'team-status-amber';
                                $barColor = '#c2760b';
                                $trackColor = '#fff0d6';
                            } else {
                                $statusClass = 'team-status-risk';
                                $barColor = '#df3b32';
                                $trackColor = '#fde4e2';
                            }

                            $barWidth = ($hasActualData && $hasTeamTarget)
                                ? min(max($percentage, 0), 100)
                                : 0;
                        @endphp

                        <div class="team-performance-row {{ $statusClass }}">

                            <div class="team-performance-heading">
                                <span class="team-performance-name">
                                    {{ $team['team'] }}
                                </span>

                                <span class="team-performance-numbers">
                                    {{ $hasActualData ? number_format($team['achieved']) : '—' }}
                                    /
                                    {{ number_format($team['target']) }}
                                    <strong>
                                        · {{ !$hasTeamTarget ? 'No target' : ($hasActualData ? number_format($percentage, 1) . '%' : '—') }}
                                    </strong>
                                </span>
                            </div>

                            @if($isSuperAdminDashboard ?? false)
                                <div class="team-performance-unassigned">
                                    <span>
                                        @if($team['unassigned_included_in_achieved'] ?? false)
                                            Unassigned included in achieved
                                        @else
                                            Unassigned team applications (not included in this counsellor view)
                                        @endif
                                    </span>
                                    <strong>{{ number_format((int) ($team['unassigned_applications'] ?? 0)) }}</strong>
                                </div>
                            @endif

                            <div
                                class="team-performance-track"
                                style="background-color: {{ $trackColor }};"
                            >
                                <div
                                    class="team-performance-fill"
                                    style="width: {{ $barWidth }}%; background-color: {{ $barColor }};"
                                ></div>
                            </div>

                        </div>

                    @empty

                        <div class="chart-empty">
                            No performance data available for this selection.
                        </div>

                    @endforelse

                </div>

            </div>

        </div>


        <!-- COUNSELLOR PERFORMANCE -->

        <div class="counsellor-dashboard-grid">

            <!-- TOP COUNSELLORS -->

            <div class="section-card">

                <div class="section-header">

                    <h3>
                        Top Counsellors
                    </h3>

                    <div class="section-header-actions">
                        <span>Achievement %</span>
                        <button type="button" class="dashboard-export-btn " onclick="downloadSuperAdminExcel('top-counsellors', event)" title="Download" aria-label="Download">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>
                    </div>

                </div>


                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Rank
                                </th>

                                <th>
                                    Counsellor
                                </th>

                                <th>
                                    Team
                                </th>

                                <th>
                                    Achievement
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($topCounsellors as $index => $record)

                                <tr>

                                    <td>
                                        #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td>
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </td>

                                    <td>
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </td>

                                    <td>

                                        <span @class([

                                            'badge',

                                            'badge-good' =>
                                                $record->calculated_percentage >= 90,

                                            'badge-amber' =>
                                                $record->calculated_percentage >= 60
                                                &&
                                                $record->calculated_percentage < 90,

                                            'badge-risk' =>
                                                $record->calculated_percentage < 60,

                                        ])>

                                            {{ number_format($record->calculated_percentage, 1) }}%

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4">
                                        No counsellor data available.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            @php
                $hasUnreportedPerformance =
                    ($performanceHealthNotReported ?? 0) > 0;
            @endphp


            <!-- THREE STATUS CARDS -->

            <div class="status-grid">

                <!-- GREEN -->

                <div class="status-card status-card-green is-clickable" onclick="openPerformanceModal('top')" data-performance-status="top" tabindex="0" role="button" aria-label="View Green counsellors">

                    <div class="status-card-header">

                        <div class="status-card-title">
                            Green
                        </div>

                        <div class="status-card-subtitle">
                            90% and above
                        </div>

                        <button type="button" class="dashboard-export-btn status-export-btn" onclick="downloadSuperAdminExcel('rag-green', event)" title="Download Green counsellor report" aria-label="Download Green counsellor report">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>

                    </div>


                    <div class="status-card-count">
                        {{ number_format($topPerformers->count()) }}
                    </div>

                    <div class="status-card-count-label">
                        Counsellors
                    </div>


                    <div class="status-list">

                        @forelse($topPerformers->take(5) as $record)

                            <div class="status-person">

                                <div class="status-person-info">

                                    <div class="status-person-name">
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </div>

                                    <div class="status-person-team">
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </div>

                                </div>

                                <div class="status-person-percentage">
                                    {{ number_format($record->calculated_percentage, 1) }}%
                                </div>

                            </div>

                        @empty

                            <div class="status-empty">
                                {{
                                    $hasUnreportedPerformance
                                        ? 'No reported performance yet for this period.'
                                        : 'No counsellors in this range.'
                                }}
                            </div>

                        @endforelse

                    </div>


                    @if($topPerformers->count() > 5)

                        <div class="status-view-all">
                            +{{ $topPerformers->count() - 5 }} more
                        </div>

                    @endif

                </div>


                <!-- AMBER -->

                <div class="status-card status-card-amber is-clickable" onclick="openPerformanceModal('needs')" data-performance-status="needs" tabindex="0" role="button" aria-label="View Amber counsellors">

                    <div class="status-card-header">

                        <div class="status-card-title">
                            Amber
                        </div>

                        <div class="status-card-subtitle">
                            60% – 89.99%
                        </div>

                        <button type="button" class="dashboard-export-btn status-export-btn" onclick="downloadSuperAdminExcel('rag-amber', event)" title="Download Amber counsellor report" aria-label="Download Amber counsellor report">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>

                    </div>


                    <div class="status-card-count">
                        {{ number_format($needsImprovement->count()) }}
                    </div>

                    <div class="status-card-count-label">
                        Counsellors
                    </div>


                    <div class="status-list">

                        @forelse($needsImprovement->take(5) as $record)

                            <div class="status-person">

                                <div class="status-person-info">

                                    <div class="status-person-name">
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </div>

                                    <div class="status-person-team">
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </div>

                                </div>

                                <div class="status-person-percentage">
                                    {{ number_format($record->calculated_percentage, 1) }}%
                                </div>

                            </div>

                        @empty

                            <div class="status-empty">
                                {{
                                    $hasUnreportedPerformance
                                        ? 'No reported performance yet for this period.'
                                        : 'No counsellors in this range.'
                                }}
                            </div>

                        @endforelse

                    </div>


                    @if($needsImprovement->count() > 5)

                        <div class="status-view-all">
                            +{{ $needsImprovement->count() - 5 }} more
                        </div>

                    @endif

                </div>


                <!-- RED -->

                <div class="status-card status-card-red is-clickable" onclick="openPerformanceModal('risk')" data-performance-status="risk" tabindex="0" role="button" aria-label="View Red counsellors">

                    <div class="status-card-header">

                        <div class="status-card-title">
                            Red
                        </div>

                        <div class="status-card-subtitle">
                            Below 60%
                        </div>

                        <button type="button" class="dashboard-export-btn status-export-btn" onclick="downloadSuperAdminExcel('rag-red', event)" title="Download Red counsellor report" aria-label="Download Red counsellor report">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v11"></path><path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path><path d="M5 17.5V21h14v-3.5"></path></svg>
    
</button>

                    </div>


                    <div class="status-card-count">
                        {{ number_format($atRiskCounsellors->count()) }}
                    </div>

                    <div class="status-card-count-label">
                        Counsellors
                    </div>


                    <div class="status-list">

                        @forelse($atRiskCounsellors->take(5) as $record)

                            <div class="status-person">

                                <div class="status-person-info">

                                    <div class="status-person-name">
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </div>

                                    <div class="status-person-team">
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </div>

                                </div>

                                <div class="status-person-percentage">
                                    {{ number_format($record->calculated_percentage, 1) }}%
                                </div>

                            </div>

                        @empty

                            <div class="status-empty">
                                {{
                                    $hasUnreportedPerformance
                                        ? 'No reported performance yet for this period.'
                                        : 'No counsellors in this range.'
                                }}
                            </div>

                        @endforelse

                    </div>


                    @if($atRiskCounsellors->count() > 5)

                        <div class="status-view-all">
                            +{{ $atRiskCounsellors->count() - 5 }} more
                        </div>

                    @endif

                </div>

            </div>

        </div>

    
</div>



<div
    class="performance-status-modal"
    id="performanceStatusModal"
    hidden
    aria-hidden="true"
>
    <div
        class="performance-status-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="performanceStatusModalTitle"
    >

        <div class="performance-status-modal-header">

            <div class="performance-status-modal-heading">

                <span
                    class="performance-status-modal-accent"
                    id="performanceStatusModalAccent"
                    aria-hidden="true"
                ></span>

                <div>
                    <h3
                        class="performance-status-modal-title"
                        id="performanceStatusModalTitle"
                    >
                        Counsellors
                    </h3>

                    <div
                        class="performance-status-modal-subtitle"
                        id="performanceStatusModalSubtitle"
                    >
                        Current performance selection
                    </div>
                </div>

            </div>

            <button
                type="button"
                class="performance-status-modal-close"
                onclick="closePerformanceModal()"
                aria-label="Close counsellor list"
            >
                ×
            </button>

        </div>

        <div class="performance-status-modal-toolbar">

            <div
                class="performance-status-modal-count"
                id="performanceStatusModalCount"
            ></div>

            <div
                class="performance-status-modal-context"
            >
                @if($selectedAcademicYear)
                    {{ $academicYears->firstWhere('id', $selectedAcademicYear)?->name }}
                @endif

                @if($selectedMonth === 'overall')
                    · Overall Academic Year
                @elseif($selectedMonth === 'custom' && $selectedFromDate && $selectedToDate)
                    · {{ \Carbon\Carbon::parse($selectedFromDate)->format('d M Y') }} – {{ \Carbon\Carbon::parse($selectedToDate)->format('d M Y') }}
                @elseif($selectedMonth && $selectedMonth !== 'custom')
                    · {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}
                @endif

                @if($selectedTeam)
                    · {{ $teams->firstWhere('id', $selectedTeam)?->name }}
                @endif
            </div>

        </div>

        <div class="performance-status-modal-body">

            {{-- GREEN RAG --}}
            <div
                class="performance-modal-pane"
                id="performanceModalPane-top"
                hidden
            >
                @if($topPerformers->isEmpty())

                    <div class="performance-status-empty">
                        <div>
                            <div class="performance-status-empty-icon">✓</div>
                            <div class="performance-status-empty-title">
                                No Green counsellors
                            </div>
                            <div class="performance-status-empty-copy">
                                No counsellors are currently at 90% achievement or above for the selected dashboard filters.
                            </div>
                        </div>
                    </div>

                @else

                    <div class="performance-status-table-wrap">
                        <table class="performance-status-table">
                            <thead>
                                <tr>
                                    <th>Counsellor</th>
                                    <th>Team</th>
                                    <th>Target</th>
                                    <th>Achieved</th>
                                    <th>Achievement</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topPerformers as $record)
                                    <tr>
                                        <td>
                                            <button
                                                type="button"
                                                class="performance-status-name-button"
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
                                            >
                                                {{ $record->counsellor?->name ?? 'Unknown' }}
                                            </button>
                                        </td>
                                        <td>
                                            <div class="performance-status-team">
                                                {{ $record->team?->name ?? 'Unknown' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="performance-status-number">
                                                {{ number_format($record->target ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="performance-status-number">
                                                {{ number_format($record->achieved ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                {{ number_format($record->calculated_percentage ?? 0, 1) }}%
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="performance-status-pill green">
                                                Green
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif
            </div>

            {{-- AMBER RAG --}}
            <div
                class="performance-modal-pane"
                id="performanceModalPane-needs"
                hidden
            >
                @if($needsImprovement->isEmpty())

                    <div class="performance-status-empty">
                        <div>
                            <div class="performance-status-empty-icon">✓</div>
                            <div class="performance-status-empty-title">
                                No Counsellors in This Range
                            </div>
                            <div class="performance-status-empty-copy">
                                No counsellors are currently between 60% and 89.99% achievement for the selected dashboard filters.
                            </div>
                        </div>
                    </div>

                @else

                    <div class="performance-status-table-wrap">
                        <table class="performance-status-table">
                            <thead>
                                <tr>
                                    <th>Counsellor</th>
                                    <th>Team</th>
                                    <th>Target</th>
                                    <th>Achieved</th>
                                    <th>Achievement</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($needsImprovement as $record)
                                    <tr>
                                        <td>
                                            <button
                                                type="button"
                                                class="performance-status-name-button"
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
                                            >
                                                {{ $record->counsellor?->name ?? 'Unknown' }}
                                            </button>
                                        </td>
                                        <td>
                                            <div class="performance-status-team">
                                                {{ $record->team?->name ?? 'Unknown' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="performance-status-number">
                                                {{ number_format($record->target ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="performance-status-number">
                                                {{ number_format($record->achieved ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                {{ number_format($record->calculated_percentage ?? 0, 1) }}%
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="performance-status-pill amber">
                                                Amber
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif
            </div>

            {{-- RED RAG --}}
            <div
                class="performance-modal-pane"
                id="performanceModalPane-risk"
                hidden
            >
                @if($atRiskCounsellors->isEmpty())

                    <div class="performance-status-empty">
                        <div>
                            <div class="performance-status-empty-icon">✓</div>
                            <div class="performance-status-empty-title">
                                No Red counsellors
                            </div>
                            <div class="performance-status-empty-copy">
                                No counsellors are currently below 60% achievement for the selected dashboard filters.
                            </div>
                        </div>
                    </div>

                @else

                    <div class="performance-status-table-wrap">
                        <table class="performance-status-table">
                            <thead>
                                <tr>
                                    <th>Counsellor</th>
                                    <th>Team</th>
                                    <th>Target</th>
                                    <th>Achieved</th>
                                    <th>Achievement</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($atRiskCounsellors as $record)
                                    <tr>
                                        <td>
                                            <button
                                                type="button"
                                                class="performance-status-name-button"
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
                                            >
                                                {{ $record->counsellor?->name ?? 'Unknown' }}
                                            </button>
                                        </td>
                                        <td>
                                            <div class="performance-status-team">
                                                {{ $record->team?->name ?? 'Unknown' }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="performance-status-number">
                                                {{ number_format($record->target ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="performance-status-number">
                                                {{ number_format($record->achieved ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            <strong>
                                                {{ number_format($record->calculated_percentage ?? 0, 1) }}%
                                            </strong>
                                        </td>
                                        <td>
                                            <span class="performance-status-pill red">
                                                Red
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif
            </div>

        </div>
    </div>
</div>

<script>
function openPerformanceModal(type) {

    const modal = document.getElementById('performanceStatusModal');

    if (!modal) {
        return;
    }

    const configs = {
        top: {
            title: 'Green',
            subtitle: 'RAG status: 90% achievement and above',
            count: @json($topPerformers->count()),
            accent: 'green'
        },
        needs: {
            title: 'Amber',
            subtitle: 'RAG status: 60% – 89.99% achievement',
            count: @json($needsImprovement->count()),
            accent: 'amber'
        },
        risk: {
            title: 'Red',
            subtitle: 'RAG status: below 60% achievement',
            count: @json($atRiskCounsellors->count()),
            accent: 'red'
        }
    };

    const config = configs[type];

    if (!config) {
        return;
    }

    document
        .querySelectorAll('.performance-modal-pane')
        .forEach(function (pane) {
            pane.hidden = true;
        });

    const pane =
        document.getElementById(
            'performanceModalPane-' + type
        );

    if (pane) {
        pane.hidden = false;
    }

    document.getElementById(
        'performanceStatusModalTitle'
    ).textContent = config.title;

    document.getElementById(
        'performanceStatusModalSubtitle'
    ).textContent = config.subtitle;

    document.getElementById(
        'performanceStatusModalCount'
    ).textContent =
        Number(config.count).toLocaleString() +
        (Number(config.count) === 1
            ? ' counsellor'
            : ' counsellors');

    const accent =
        document.getElementById(
            'performanceStatusModalAccent'
        );

    if (accent) {
        accent.className =
            'performance-status-modal-accent ' +
            config.accent;
    }

    modal.hidden = false;
    modal.setAttribute(
        'aria-hidden',
        'false'
    );

    document.documentElement.style.overflow = 'hidden';
    document.body.style.overflow = 'hidden';

    const closeButton =
        modal.querySelector(
            '.performance-status-modal-close'
        );

    if (closeButton) {
        closeButton.focus();
    }
}

function closePerformanceModal() {

    const modal =
        document.getElementById(
            'performanceStatusModal'
        );

    if (!modal) {
        return;
    }

    modal.hidden = true;
    modal.setAttribute(
        'aria-hidden',
        'true'
    );

    document.documentElement.style.overflow = '';
    document.body.style.overflow = '';
}

document.addEventListener(
    'keydown',
    function (event) {

        if (
            event.key === 'Escape'
        ) {
            closePerformanceModal();
        }
    }
);

document.getElementById(
    'performanceStatusModal'
)?.addEventListener(
    'click',
    function (event) {

        if (
            event.target === this
        ) {
            closePerformanceModal();
        }
    }
);
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const REFRESH_INTERVAL = 30000;

    function isUserEditing() {
        const active = document.activeElement;

        if (!active) {
            return false;
        }

        const tag = active.tagName;

        return (
            tag === 'INPUT' ||
            tag === 'SELECT' ||
            tag === 'TEXTAREA' ||
            tag === 'BUTTON'
        );
    }

    window.setInterval(function () {

        if (document.hidden) {
            return;
        }

        if (isUserEditing()) {
            return;
        }

        const scrollY =
            window.scrollY ||
            window.pageYOffset ||
            0;

        try {
            sessionStorage.setItem(
                'super_admin_dashboard_scroll_y',
                String(scrollY)
            );
        } catch (error) {
            // Ignore storage restrictions.
        }

        window.location.reload();

    }, REFRESH_INTERVAL);

    try {
        const savedScrollY =
            sessionStorage.getItem(
                'super_admin_dashboard_scroll_y'
            );

        if (savedScrollY !== null) {

            window.scrollTo(
                0,
                parseInt(savedScrollY, 10) || 0
            );

            sessionStorage.removeItem(
                'super_admin_dashboard_scroll_y'
            );
        }

    } catch (error) {
        // Ignore storage restrictions.
    }

});
</script>


<div class="performance-counsellor-detail" id="performanceCounsellorDetail" hidden aria-hidden="true">
    <div class="performance-counsellor-detail-dialog" role="dialog" aria-modal="true" aria-labelledby="performanceCounsellorDetailName">
        <div class="performance-counsellor-detail-header">
            <div class="performance-counsellor-detail-person">
                <div class="performance-counsellor-detail-avatar" id="performanceCounsellorDetailAvatar">CC</div>
                <div>
                    <h3 class="performance-counsellor-detail-name" id="performanceCounsellorDetailName">Counsellor</h3>
                    <div class="performance-counsellor-detail-team" id="performanceCounsellorDetailTeam">—</div>
                </div>
            </div>
            <button type="button" class="performance-counsellor-detail-close" onclick="closeCounsellorDetail()" aria-label="Close counsellor details">×</button>
        </div>
        <div class="performance-counsellor-detail-body">
            <div class="performance-counsellor-detail-performance">
                <div class="performance-counsellor-detail-metric"><div class="performance-counsellor-detail-metric-label">Target</div><div class="performance-counsellor-detail-metric-value" id="detailMetricTarget">0</div></div>
                <div class="performance-counsellor-detail-metric"><div class="performance-counsellor-detail-metric-label">Achieved</div><div class="performance-counsellor-detail-metric-value" id="detailMetricAchieved">0</div></div>
                <div class="performance-counsellor-detail-metric"><div class="performance-counsellor-detail-metric-label">Achievement</div><div class="performance-counsellor-detail-metric-value" id="detailMetricPercentage">0%</div></div>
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
function openCounsellorDetail(button){
    const modal=document.getElementById('performanceCounsellorDetail');
    if(!modal||!button)return;
    const name=button.dataset.counsellorName||'Unknown';
    const team=button.dataset.counsellorTeam||'Unknown';
    const active=button.dataset.counsellorActive==='1';
    document.getElementById('performanceCounsellorDetailName').textContent=name;
    document.getElementById('performanceCounsellorDetailTeam').textContent=team;
    document.getElementById('performanceCounsellorDetailAvatar').textContent=name.trim().split(/\\s+/).slice(0,2).map(p=>p.charAt(0).toUpperCase()).join('')||'CC';
    document.getElementById('detailMetricTarget').textContent=Number(button.dataset.counsellorTarget||0).toLocaleString();
    document.getElementById('detailMetricAchieved').textContent=Number(button.dataset.counsellorAchieved||0).toLocaleString();
    document.getElementById('detailMetricPercentage').textContent=Number(button.dataset.counsellorPercentage||0).toFixed(1)+'%';
    document.getElementById('detailEmail').textContent=button.dataset.counsellorEmail||'Not available';
    document.getElementById('detailAgency').textContent=button.dataset.counsellorAgency||'Not available';
    document.getElementById('detailDoj').textContent=button.dataset.counsellorDoj||'Not available';
    document.getElementById('detailAcknowledgment').textContent=button.dataset.counsellorAcknowledgment||'Not available';
    document.getElementById('detailStatus').innerHTML='<span class="performance-counsellor-detail-status '+(active?'active':'inactive')+'">'+(active?'● Active':'● Inactive')+'</span>';
    const manage=document.getElementById('detailManageButton'); manage.href=button.dataset.counsellorManageUrl||'#'; manage.style.display=button.dataset.counsellorManageUrl?'inline-flex':'none';
    const form=document.getElementById('detailStatusForm'); const statusButton=document.getElementById('detailStatusButton'); form.action=button.dataset.counsellorToggleUrl||''; form.style.display=button.dataset.counsellorToggleUrl?'block':'none'; statusButton.textContent=active?'Deactivate':'Activate'; statusButton.className='performance-counsellor-detail-action '+(active?'deactivate':'activate');
    modal.hidden=false; modal.setAttribute('aria-hidden','false'); document.documentElement.style.overflow='hidden'; document.body.style.overflow='hidden';
    document.getElementById('performanceCounsellorDetailClose')?.focus();
}
function closeCounsellorDetail(){const modal=document.getElementById('performanceCounsellorDetail');if(!modal)return;modal.hidden=true;modal.setAttribute('aria-hidden','true');document.documentElement.style.overflow='';document.body.style.overflow='';}
document.getElementById('performanceCounsellorDetail')?.addEventListener('click',function(e){if(e.target===this)closeCounsellorDetail();});
document.addEventListener('keydown',function(e){if(e.key==='Escape'){const m=document.getElementById('performanceCounsellorDetail');if(m&&!m.hidden)closeCounsellorDetail();}});
</script>



@php
    /*
     * Build exports from the same server-filtered collections/arrays shown
     * on this page. Only operational metrics are included; private contact
     * details are deliberately excluded so reports can be shared in groups.
     */
    $exportRagRows = function ($records) {
        return collect($records ?? [])->values()->map(function ($record) {
            return [
                $record->counsellor?->name ?? 'Unknown',
                $record->team?->name ?? 'Unknown',
                (float) ($record->target ?? 0),
                (float) ($record->achieved ?? 0),
                (float) ($record->calculated_percentage ?? 0),
            ];
        })->all();
    };

    $exportTopCounsellorRows = collect($topCounsellors ?? [])->values()->map(function ($record, $index) {
        return [
            $index + 1,
            $record->counsellor?->name ?? 'Unknown',
            $record->team?->name ?? 'Unknown',
            (float) ($record->calculated_percentage ?? 0),
        ];
    })->all();

    $exportAcademicYearRows = collect($academicYearPerformance ?? [])->values()->map(function ($monthData) {
        return [
            (string) ($monthData['month'] ?? ''),
            (string) ($monthData['month_key'] ?? ''),
            (float) ($monthData['target'] ?? 0),
            (float) ($monthData['achieved'] ?? 0),
            (float) ($monthData['percentage'] ?? 0),
        ];
    })->all();

    $exportTeamPerformanceRows = collect($teamPerformance ?? [])->values()->map(function ($team) {
        $hasActual = !empty($team['has_actual_data']);
        return [
            (string) ($team['team'] ?? 'Unknown'),
            $hasActual ? (float) ($team['achieved'] ?? 0) : null,
            (float) ($team['target'] ?? 0),
            $hasActual ? (float) ($team['percentage'] ?? 0) : null,
            (int) ($team['unassigned_applications'] ?? 0),
            $hasActual ? 'Reported' : 'Not reported',
        ];
    })->all();

    $exportTeamPaceRows = collect($dailyTeamPace ?? [])->values()->map(function ($pace) {
        return [
            (string) ($pace['team'] ?? 'Unknown'),
            (float) ($pace['monthly_target'] ?? 0),
            (float) ($pace['achieved_to_date'] ?? 0),
            (float) ($pace['unassigned_achieved_to_date'] ?? 0),
            (float) ($pace['remaining_target'] ?? 0),
            $pace['actual_average_per_day'] !== null ? (float) $pace['actual_average_per_day'] : null,
            $pace['required_average_per_day'] !== null ? (float) $pace['required_average_per_day'] : null,
            (string) ($pace['status'] ?? 'Not available'),
        ];
    })->all();

    $exportAcademicYearName = $academicYears->firstWhere('id', $selectedAcademicYear)?->name ?? 'All academic years';
    $exportPeriodName = $selectedMonth === 'overall'
        ? 'Overall Academic Year'
        : ($selectedMonth === 'custom' && $selectedFromDate && $selectedToDate
            ? \Carbon\Carbon::parse($selectedFromDate)->format('d-M-Y') . '_to_' . \Carbon\Carbon::parse($selectedToDate)->format('d-M-Y')
            : (!empty($selectedMonth) && $selectedMonth !== 'custom'
                ? \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y')
                : 'All months'));
    $exportTeamName = $teams->firstWhere('id', $selectedTeam)?->name ?? 'All teams';
    $exportSelectedCounsellor = !empty($selectedCounsellor)
        ? collect($counsellors ?? [])->firstWhere('id', $selectedCounsellor)
        : null;
    $exportCounsellorName = !empty($selectedCounsellor)
        ? ($exportSelectedCounsellor?->name ?? 'Selected counsellor')
        : 'All counsellors';

    $exportDailyAchieved = !empty($dailyPerformance['daily_entries_found'])
        && ($dailyPerformance['daily_achieved'] ?? null) !== null
        ? (float) $dailyPerformance['daily_achieved']
        : null;

    $exportAllRagRows = collect(array_merge(
        $exportRagRows($topPerformers ?? []),
        $exportRagRows($needsImprovement ?? []),
        $exportRagRows($atRiskCounsellors ?? [])
    ))->sortByDesc(function ($row) {
        return (float) ($row[4] ?? 0);
    })->values()->all();

    $exportGreenCount = (int) ($topPerformers?->count() ?? 0);
    $exportAmberCount = (int) ($needsImprovement?->count() ?? 0);
    $exportRedCount = (int) ($atRiskCounsellors?->count() ?? 0);
    $exportUnreportedCount = (int) ($performanceHealthNotReported ?? 0);
    $exportNoTargetCount = (int) ($performanceHealthNoTarget ?? 0);
    $exportCounsellorCount = (int) ($counsellorCount ?? ($exportGreenCount + $exportAmberCount + $exportRedCount));

    $exportSummaryRows = [
        ['Active counsellors in scope', $exportCounsellorCount],
        ['Green counsellors (90% and above)', $exportGreenCount],
        ['Amber counsellors (60%–89.99%)', $exportAmberCount],
        ['Red counsellors (below 60%)', $exportRedCount],
        ['No target', $exportNoTargetCount],
        ['Not reported / no performance data', $exportUnreportedCount],
        ['Total target', (float) ($dashboardGaugeTarget ?? 0)],
        ['Assigned counsellor applications', (float) ($assignedCounsellorAchievedForSummary ?? 0)],
        ['Unassigned applications (team-level breakdown)', (int) ($unassignedApplicationsTotal ?? 0)],
        ['Unassigned applications included in achieved', (float) ($unassignedApplicationsIncludedTotal ?? 0)],
        ['Total achieved (assigned + included unassigned)', (float) ($dashboardGaugeAchieved ?? 0)],
        ['Remaining target', (float) ($dashboardGaugeRemaining ?? 0)],
        ['Overall achievement %', (float) ($dashboardGaugePercentage ?? 0)],
        ['Daily operational target', $dailyOperationalTarget],
        ['Average daily pace (applications/day)', $dailyAveragePace],
        ['Daily achieved', $exportDailyAchieved],
        ['Daily gap', $dailyOperationalGap],
        ['Daily achievement %', $dailyOperationalPercentage],
    ];

    $dashboardExcelExportData = [
        'context' => [
            'academicYear' => $exportAcademicYearName,
            'period' => $exportPeriodName,
            'team' => $exportTeamName,
            'counsellor' => $exportCounsellorName,
            'fromDate' => $selectedFromDate ?? 'Not set',
            'toDate' => $selectedToDate ?? 'Not set',
            'selectedDate' => !empty($dailyPerformance['date']) ? \Carbon\Carbon::parse($dailyPerformance['date'])->format('d M Y') : 'Not available',
        ],
        'reports' => [
            'overall-report' => [
                'title' => 'CC Team Performance – Overall Dashboard Report',
                'sheetName' => 'Executive Summary',
                'fileBase' => 'Overall_Dashboard_Report',
                'sheets' => [
                    [
                        'title' => 'CC Team Performance | Summary',
                        'sheetName' => 'Executive Summary',
                        'headers' => ['Performance Indicator', 'Value'],
                        'rows' => $exportSummaryRows,
                    ],
                    [
                        'title' => 'Counsellor RAG Analysis',
                        'sheetName' => 'Counsellor RAG',
                        'subtitle' => 'Achievement bands are shown through soft row shading: Green ≥90% · Amber 60–89.99% · Red <60%',
                        'headers' => ['Counsellor', 'Team', 'Target', 'Achieved', 'Achievement %'],
                        'rows' => $exportAllRagRows,
                        'ragPercentColumnIndex' => 4,
                        'tabColor' => '2563EB',
                    ],
                    [
                        'title' => 'Top Counsellors',
                        'sheetName' => 'Top Counsellors',
                        'subtitle' => 'Ranked by achievement · row shading indicates the performance band',
                        'headers' => ['Rank', 'Counsellor', 'Team', 'Achievement %'],
                        'rows' => $exportTopCounsellorRows,
                        'ragPercentColumnIndex' => 3,
                        'tabColor' => '16A34A',
                    ],
                    [
                        'title' => 'Academic Year Performance',
                        'sheetName' => 'Academic Performance',
                        'headers' => ['Month', 'Month Key', 'Target', 'Achieved', 'Achievement %'],
                        'rows' => $exportAcademicYearRows,
                    ],
                    [
                        'title' => 'Target vs Achieved',
                        'sheetName' => 'Target vs Achieved',
                        'headers' => ['Metric', 'Value'],
                        'rows' => [
                            ['Total Target', (float) ($dashboardGaugeTarget ?? 0)],
                            ['Achieved', (float) ($dashboardGaugeAchieved ?? 0)],
                            ['Remaining', (float) ($dashboardGaugeRemaining ?? 0)],
                            ['Achievement %', (float) ($dashboardGaugePercentage ?? 0)],
                            ['Period', (string) ($dashboardGaugeCaption ?? $exportPeriodName)],
                        ],
                    ],
                    [
                        'title' => 'Team Performance',
                        'sheetName' => 'Team Performance',
                        'headers' => ['CC Team', ($unassignedApplicationsIncludedInAchievement ?? false) ? 'Achieved (incl. unassigned)' : 'Achieved (counsellor filter)', 'Target', 'Achievement %', 'Unassigned Team Applications (breakdown)', 'Data Status'],
                        'rows' => $exportTeamPerformanceRows,
                    ],
                    [
                        'title' => 'Daily Performance',
                        'sheetName' => 'Daily Performance',
                        'headers' => ['Metric', 'Value'],
                        'rows' => [
                            ['Selected Date', (string) ($dailyPerformance['date'] ?? 'Not available')],
                            ['Month', (string) ($dailyPerformance['month_label'] ?? $exportPeriodName)],
                            ['Daily Operational Target', $dailyOperationalTarget],
                            ['Average Daily Pace (applications/day)', $dailyAveragePace],
                            ['Daily Achieved (assigned + unassigned where team scope)', $exportDailyAchieved],
                            ['Unassigned Daily Applications (team reference)', (int) ($dailyPerformance['daily_unassigned'] ?? 0)],
                            ['Unassigned Daily Applications Included in Achieved', (int) ($dailyPerformance['daily_unassigned_included'] ?? 0)],
                            ['Monthly Unassigned Applications Through Selected Date (team reference)', (int) ($dailyPerformance['monthly_unassigned_to_date'] ?? 0)],
                            ['Monthly Unassigned Applications Included in Pace', (int) ($dailyPerformance['monthly_unassigned_included_to_date'] ?? 0)],
                            ['Daily Gap', $dailyOperationalGap],
                            ['Daily Achievement %', $dailyOperationalPercentage],
                            ['Working Day', array_key_exists('is_working_day', $dailyPerformance) ? ($dailyPerformance['is_working_day'] === false ? 'No' : 'Yes') : 'Not available'],
                            ['Daily Entries Reported', !empty($dailyPerformance['daily_entries_found']) ? 'Yes' : 'No'],
                            ['Working Days in Month', isset($dailyPerformance['month_working_days']) ? (int) $dailyPerformance['month_working_days'] : null],
                            ['Elapsed Working Days', isset($dailyPerformance['elapsed_working_days']) ? (int) $dailyPerformance['elapsed_working_days'] : null],
                            ['Remaining Working Days', isset($dailyPerformance['remaining_working_days']) ? (int) $dailyPerformance['remaining_working_days'] : null],
                            ['Monthly Target', isset($dailyPerformance['monthly_target']) ? (float) $dailyPerformance['monthly_target'] : null],
                        ],
                    ],
                    [
                        'title' => 'Team-wise Target Pace',
                        'sheetName' => 'Team Target Pace',
                        'headers' => ['CC Team', 'Monthly Target', ($selectedCounsellor ?? null) ? 'Achieved to Date (counsellor)' : 'Achieved to Date (incl. unassigned)', ($selectedCounsellor ?? null) ? 'Unassigned (not included)' : 'Unassigned Included (breakdown)', 'Remaining Target', 'Actual Avg. / Day', 'Required Avg. / Day', 'Pace Status'],
                        'rows' => $exportTeamPaceRows,
                    ],
                ],
            ],
            'top-counsellors' => [
                'title' => 'Top Counsellors',
                'sheetName' => 'Top Counsellors',
                'fileBase' => 'Top_Counsellors',
                'subtitle' => 'Ranked by achievement · row shading indicates the performance band',
                'headers' => ['Rank', 'Counsellor', 'Team', 'Achievement %'],
                'rows' => $exportTopCounsellorRows,
                'ragPercentColumnIndex' => 3,
                'tabColor' => '16A34A',
            ],
            'rag-green' => [
                'title' => 'Counsellor Performance Report',
                'sheetName' => 'Counsellor Report',
                'fileBase' => 'Counsellor_Performance_Green',
                'subtitle' => 'Achievement of 90% and above · counsellor rows are softly shaded for quick recognition',
                'headers' => ['Counsellor', 'Team', 'Target', 'Achieved', 'Achievement %'],
                'rows' => $exportRagRows($topPerformers ?? []),
                'ragStatus' => 'Green',
                'ragPercentColumnIndex' => 4,
                'tabColor' => '16A34A',
            ],
            'rag-amber' => [
                'title' => 'Counsellor Performance Report',
                'sheetName' => 'Counsellor Report',
                'fileBase' => 'Counsellor_Performance_Amber',
                'subtitle' => 'Achievement from 60% to 89.99% · counsellor rows are softly shaded for quick recognition',
                'headers' => ['Counsellor', 'Team', 'Target', 'Achieved', 'Achievement %'],
                'rows' => $exportRagRows($needsImprovement ?? []),
                'ragStatus' => 'Amber',
                'ragPercentColumnIndex' => 4,
                'tabColor' => 'D97706',
            ],
            'rag-red' => [
                'title' => 'Counsellor Performance Report',
                'sheetName' => 'Counsellor Report',
                'fileBase' => 'Counsellor_Performance_Red',
                'subtitle' => 'Achievement below 60% · counsellor rows are softly shaded for quick recognition',
                'headers' => ['Counsellor', 'Team', 'Target', 'Achieved', 'Achievement %'],
                'rows' => $exportRagRows($atRiskCounsellors ?? []),
                'ragStatus' => 'Red',
                'ragPercentColumnIndex' => 4,
                'tabColor' => 'DC2626',
            ],
            'academic-year-performance' => [
                'title' => 'Academic Year Performance',
                'sheetName' => 'Academic Performance',
                'fileBase' => 'Academic_Year_Performance',
                'headers' => ['Month', 'Month Key', 'Target', 'Achieved', 'Achievement %'],
                'rows' => $exportAcademicYearRows,
            ],
            'target-vs-achieved' => [
                'title' => 'Target vs Achieved',
                'sheetName' => 'Target vs Achieved',
                'fileBase' => 'Target_vs_Achieved',
                'headers' => ['Metric', 'Value'],
                'rows' => [
                    ['Total Target', (float) ($dashboardGaugeTarget ?? 0)],
                    ['Achieved', (float) ($dashboardGaugeAchieved ?? 0)],
                    ['Remaining', (float) ($dashboardGaugeRemaining ?? 0)],
                    ['Achievement %', (float) ($dashboardGaugePercentage ?? 0)],
                    ['Period', (string) ($dashboardGaugeCaption ?? $exportPeriodName)],
                ],
            ],
            'team-performance' => [
                'title' => 'Team Performance',
                'sheetName' => 'Team Performance',
                'fileBase' => 'Team_Performance',
                'headers' => ['CC Team', ($unassignedApplicationsIncludedInAchievement ?? false) ? 'Achieved (incl. unassigned)' : 'Achieved (counsellor filter)', 'Target', 'Achievement %', 'Unassigned Team Applications (breakdown)', 'Data Status'],
                'rows' => $exportTeamPerformanceRows,
            ],
            'daily-performance' => [
                'title' => 'Daily Performance',
                'sheetName' => 'Daily Performance',
                'fileBase' => 'Daily_Performance',
                'headers' => ['Metric', 'Value'],
                'rows' => [
                    ['Selected Date', (string) ($dailyPerformance['date'] ?? 'Not available')],
                    ['Month', (string) ($dailyPerformance['month_label'] ?? $exportPeriodName)],
                    ['Daily Operational Target', $dailyOperationalTarget],
                            ['Average Daily Pace (applications/day)', $dailyAveragePace],
                    ['Daily Achieved', $exportDailyAchieved],
                    ['Daily Gap', $dailyOperationalGap],
                    ['Daily Achievement %', $dailyOperationalPercentage],
                    ['Working Day', array_key_exists('is_working_day', $dailyPerformance) ? ($dailyPerformance['is_working_day'] === false ? 'No' : 'Yes') : 'Not available'],
                    ['Daily Entries Reported', !empty($dailyPerformance['daily_entries_found']) ? 'Yes' : 'No'],
                    ['Working Days in Month', isset($dailyPerformance['month_working_days']) ? (int) $dailyPerformance['month_working_days'] : null],
                    ['Elapsed Working Days', isset($dailyPerformance['elapsed_working_days']) ? (int) $dailyPerformance['elapsed_working_days'] : null],
                    ['Remaining Working Days', isset($dailyPerformance['remaining_working_days']) ? (int) $dailyPerformance['remaining_working_days'] : null],
                    ['Monthly Target', isset($dailyPerformance['monthly_target']) ? (float) $dailyPerformance['monthly_target'] : null],
                ],
            ],
            'kpi-summary' => [
                'title' => 'Dashboard KPI Summary',
                'sheetName' => 'KPI Summary',
                'fileBase' => 'Dashboard_KPI_Summary',
                'subtitle' => 'Top-level Super Admin dashboard metrics for the selected academic year, month, team and counsellor filters',
                'headers' => ['Performance Indicator', 'Value'],
                'rows' => [
                    ['Active counsellors', (int) ($counsellorCount ?? 0)],
                    ['Total target', (float) ($totalTarget ?? 0)],
                    ['Achieved', (float) ($totalAchieved ?? 0)],
                    ['Achievement percentage', (float) ($achievementPercentage ?? 0)],
                    ['Target gap', (float) ($targetGap ?? 0)],
                    ['Overall application percentage', (float) ($overallApplicationPercentage ?? 0)],
                    ['Remaining overall application percentage', (float) ($remainingOverallApplicationPercentage ?? 0)],
                    ['At-risk counsellors', (int) ($atRiskCount ?? 0)],
                    ['Unassigned applications', (int) ($unassignedApplicationsTotal ?? 0)],
                ],
                'tabColor' => '2563EB',
            ],
            'performance-health' => [
                'title' => 'Performance Health — RAG Summary',
                'sheetName' => 'Performance Health',
                'fileBase' => 'Performance_Health',
                'subtitle' => 'Counsellor distribution by achievement band for the selected dashboard filters',
                'headers' => ['Performance Band', 'Counsellor Count'],
                'rows' => [
                    ['Green (90% and above)', (int) ($performanceHealthGreen ?? 0)],
                    ['Yellow / Amber (60%–89.99%)', (int) ($performanceHealthAmber ?? 0)],
                    ['Red (below 60%)', (int) ($performanceHealthRed ?? 0)],
                    ['No target configured', (int) ($performanceHealthNoTarget ?? 0)],
                    ['Not reported / no performance data', (int) ($performanceHealthNotReported ?? 0)],
                ],
                'tabColor' => '2563EB',
            ],
            'team-wise-target-pace' => [
                'title' => 'Team-wise Target Pace',
                'sheetName' => 'Team Target Pace',
                'fileBase' => 'Team_Wise_Target_Pace',
                'headers' => ['CC Team', 'Monthly Target', ($selectedCounsellor ?? null) ? 'Achieved to Date (counsellor)' : 'Achieved to Date (incl. unassigned)', ($selectedCounsellor ?? null) ? 'Unassigned (not included)' : 'Unassigned Included (breakdown)', 'Remaining Target', 'Actual Avg. / Day', 'Required Avg. / Day', 'Pace Status'],
                'rows' => $exportTeamPaceRows,
            ],
        ],
    ];
@endphp

<script>
(function () {
    'use strict';

    const exportPayload = @json($dashboardExcelExportData);

    function xmlEscape(value) {
        return String(value == null ? '' : value)
            .replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&apos;');
    }

    function excelColumnName(index) {
        let name = '';
        let n = index;
        while (n > 0) {
            const remainder = (n - 1) % 26;
            name = String.fromCharCode(65 + remainder) + name;
            n = Math.floor((n - 1) / 26);
        }
        return name;
    }

    function makeWorksheetXml(report, context) {
        const exportedAtLabel = new Date().toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
        const metadata = [
            ['Academic Year', context.academicYear || 'All academic years'],
            ['Reporting Period', context.period || 'All periods'],
            ['Team Filter', context.team || 'All teams'],
            ['Counsellor Filter', context.counsellor || 'All counsellors'],
            ['Date Range', (context.fromDate && context.fromDate !== 'Not set' && context.toDate && context.toDate !== 'Not set') ? (context.fromDate + ' to ' + context.toDate) : 'No custom date range'],
            ['Selected Date', context.selectedDate || 'Not available'],
            ['Prepared On', exportedAtLabel]
        ];

        const sourceRows = Array.isArray(report.rows) ? report.rows : [];
        const headers = Array.isArray(report.headers) ? report.headers : [];
        const maxColumns = Math.max(2, headers.length, ...sourceRows.map(function (row) {
            return Array.isArray(row) ? row.length : 0;
        }));
        const lastColumn = excelColumnName(maxColumns);
        const title = report.title || report.sheetName || 'CC Team Performance Report';
        const subtitle = report.subtitle || ('Filtered performance report · ' + (context.period || 'All periods') + ' · Prepared for internal sharing');

        const grid = [
            [{ value: title, style: 1 }],
            [{ value: subtitle, style: 2 }],
            [],
            ...metadata.map(function (pair) {
                return [{ value: pair[0], style: 3 }, { value: pair[1], style: 4 }];
            }),
            [],
            headers.map(function (header) { return { value: header, style: 5 }; })
        ];

        const statusToStyle = { green: 'green', amber: 'amber', red: 'red' };
        function rowRagStatus(row) {
            let status = String(report.ragStatus || '').toLowerCase();
            if (!status && Number.isInteger(report.ragPercentColumnIndex)) {
                const percentage = Number(row[report.ragPercentColumnIndex]);
                if (Number.isFinite(percentage)) {
                    status = percentage >= 90 ? 'green' : (percentage >= 60 ? 'amber' : 'red');
                }
            }
            return statusToStyle[status] || '';
        }

        if (sourceRows.length) {
            sourceRows.forEach(function (sourceRow, rowIndex) {
                const row = Array.isArray(sourceRow) ? sourceRow : [];
                let rag = rowRagStatus(row);
                const rowMetricLabel = String(row[0] || '').toLowerCase();
                if (!rag && maxColumns === 2) {
                    if (rowMetricLabel.startsWith('green counsellors')) rag = 'green';
                    else if (rowMetricLabel.startsWith('amber counsellors')) rag = 'amber';
                    else if (rowMetricLabel.startsWith('red counsellors')) rag = 'red';
                    else if (/achievement\s*%|achievement percentage/.test(rowMetricLabel)) {
                        const percentage = Number(row[1]);
                        if (Number.isFinite(percentage)) rag = percentage >= 90 ? 'green' : (percentage >= 60 ? 'amber' : 'red');
                    }
                }
                const alternate = rowIndex % 2 === 1;
                grid.push(row.map(function (value, columnIndex) {
                    const header = String(headers[columnIndex] || '').toLowerCase();
                    const isPercent = /%|percentage/.test(header) || (columnIndex === 1 && /achievement\s*%|achievement percentage|percentage$/.test(rowMetricLabel));
                    const isNumeric = typeof value === 'number' && Number.isFinite(value);
                    const isDecimal = isNumeric && Math.abs(value - Math.round(value)) > 0.000001;
                    let style;
                    if (rag === 'green') style = isPercent ? 17 : (isDecimal ? 23 : (isNumeric ? 14 : 11));
                    else if (rag === 'amber') style = isPercent ? 18 : (isDecimal ? 24 : (isNumeric ? 15 : 12));
                    else if (rag === 'red') style = isPercent ? 19 : (isDecimal ? 25 : (isNumeric ? 16 : 13));
                    else if (isNumeric && isPercent) style = alternate ? 10 : 8;
                    else if (isDecimal) style = alternate ? 22 : 21;
                    else if (isNumeric) style = alternate ? 9 : 7;
                    else style = alternate ? 6 : 0;
                    return { value: value, style: style };
                }));
            });
        } else {
            grid.push([{ value: 'No records are available for the selected dashboard filters.', style: 20 }]);
        }

        const lastRow = grid.length;
        const maxChars = new Array(maxColumns).fill(12);
        grid.forEach(function (row, rowIndex) {
            if (rowIndex < 2) return; // merged title/subtitle must not widen column A
            (row || []).forEach(function (cell, columnIndex) {
                const value = cell && Object.prototype.hasOwnProperty.call(cell, 'value') ? cell.value : cell;
                maxChars[columnIndex] = Math.max(maxChars[columnIndex] || 12, Math.min(String(value == null ? '' : value).length + 3, 42));
            });
        });

        const colsXml = maxChars.map(function (width, index) {
            const header = String(headers[index] || '').toLowerCase();
            let safeWidth = Math.max(13, Math.min(width, 38));
            if (/counsellor|team|name|indicator|metric/.test(header)) safeWidth = Math.max(safeWidth, 22);
            if (/achievement %|percentage|%/.test(header)) safeWidth = Math.max(15, Math.min(safeWidth, 20));
            if (/target|achieved|remaining|rank|value/.test(header) && !/team|counsellor|indicator|metric/.test(header)) {
                safeWidth = Math.min(Math.max(safeWidth, 13), 18);
            }
            if (index === 0 && maxColumns === 2) safeWidth = Math.max(safeWidth, 34);
            if (index === 1 && maxColumns === 2) safeWidth = Math.max(safeWidth, 22);
            return '<col min="' + (index + 1) + '" max="' + (index + 1) + '" width="' + safeWidth + '" customWidth="1"/>';
        }).join('');

        const rowsXml = grid.map(function (row, rowIndex) {
            const cellsXml = (row || []).map(function (cell, columnIndex) {
                if (!cell || !Object.prototype.hasOwnProperty.call(cell, 'value')) cell = { value: cell, style: 0 };
                const value = cell.value;
                const cellRef = excelColumnName(columnIndex + 1) + (rowIndex + 1);
                const style = Number.isInteger(cell.style) ? cell.style : 0;
                if (value === null || value === undefined || value === '') return '<c r="' + cellRef + '" s="' + style + '"/>';
                if (typeof value === 'number' && Number.isFinite(value)) return '<c r="' + cellRef + '" s="' + style + '"><v>' + String(value) + '</v></c>';
                return '<c r="' + cellRef + '" s="' + style + '" t="inlineStr"><is><t xml:space="preserve">' + xmlEscape(value) + '</t></is></c>';
            }).join('');

            let rowHeight = 21;
            if (rowIndex === 0) rowHeight = 36;
            else if (rowIndex === 1) rowHeight = 25;
            else if (rowIndex === 2 || rowIndex === 9) rowHeight = 9;
            else if (rowIndex >= 3 && rowIndex <= 8) rowHeight = 21;
            else if (rowIndex === 10) rowHeight = 10;
            else if (rowIndex === 11) rowHeight = 29;
            else if (!sourceRows.length && rowIndex === 12) rowHeight = 32;
            return '<row r="' + (rowIndex + 1) + '" ht="' + rowHeight + '" customHeight="1">' + cellsXml + '</row>';
        }).join('');

        const tableHeaderRow = 12;
        const autoFilter = sourceRows.length ? '<autoFilter ref="A' + tableHeaderRow + ':' + lastColumn + lastRow + '"/>' : '';
        const mergeRefs = ['A1:' + lastColumn + '1', 'A2:' + lastColumn + '2'];
        if (!sourceRows.length) mergeRefs.push('A13:' + lastColumn + '13');
        const mergeXml = '<mergeCells count="' + mergeRefs.length + '">' + mergeRefs.map(function (ref) {
            return '<mergeCell ref="' + ref + '"/>';
        }).join('') + '</mergeCells>';
        const tabColor = String(report.tabColor || '2563EB').replace('#', '').toUpperCase();

        return '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' +
            '<sheetPr><tabColor rgb="FF' + tabColor + '"/><pageSetUpPr fitToPage="1" autoPageBreaks="0"/></sheetPr>' +
            '<dimension ref="A1:' + lastColumn + lastRow + '"/>' +
            '<sheetViews><sheetView showGridLines="0" zoomScale="90" workbookViewId="0"><pane ySplit="12" topLeftCell="A13" activePane="bottomLeft" state="frozen"/><selection pane="bottomLeft" activeCell="A13" sqref="A13"/></sheetView></sheetViews>' +
            '<sheetFormatPr defaultRowHeight="21" baseColWidth="12"/>' +
            '<cols>' + colsXml + '</cols>' +
            '<sheetData>' + rowsXml + '</sheetData>' + autoFilter + mergeXml +
            '<printOptions horizontalCentered="0"/><pageMargins left="0.28" right="0.28" top="0.55" bottom="0.55" header="0.22" footer="0.22"/>' +
            '<pageSetup paperSize="9" orientation="landscape" fitToWidth="1" fitToHeight="0"/>' +
            '<headerFooter><oddHeader>&amp;L&amp;BCC Team Performance</oddHeader><oddFooter>&amp;LInternal report&amp;RPage &amp;P of &amp;N</oddFooter></headerFooter>' +
            '</worksheet>';
    }

    function crc32(bytes) {
        let crc = 0xFFFFFFFF;
        for (let i = 0; i < bytes.length; i++) {
            crc = (crc >>> 8) ^ crcTable[(crc ^ bytes[i]) & 0xFF];
        }
        return (crc ^ 0xFFFFFFFF) >>> 0;
    }

    const crcTable = (function () {
        const table = new Uint32Array(256);
        for (let n = 0; n < 256; n++) {
            let c = n;
            for (let k = 0; k < 8; k++) {
                c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
            }
            table[n] = c >>> 0;
        }
        return table;
    })();

    function write16(view, offset, value) {
        view.setUint16(offset, value, true);
    }

    function write32(view, offset, value) {
        view.setUint32(offset, value >>> 0, true);
    }

    function makeZip(entries) {
        const encoder = new TextEncoder();
        const localParts = [];
        const centralParts = [];
        let localOffset = 0;

        const now = new Date();
        const dosTime = (now.getHours() << 11) | (now.getMinutes() << 5) | Math.floor(now.getSeconds() / 2);
        const dosDate = ((Math.max(1980, now.getFullYear()) - 1980) << 9) |
            ((now.getMonth() + 1) << 5) | now.getDate();

        entries.forEach(function (entry) {
            const nameBytes = encoder.encode(entry.name);
            const dataBytes = encoder.encode(entry.content);
            const checksum = crc32(dataBytes);

            const localHeader = new Uint8Array(30);
            const localView = new DataView(localHeader.buffer);
            write32(localView, 0, 0x04034b50);
            write16(localView, 4, 20);
            write16(localView, 6, 0);
            write16(localView, 8, 0);
            write16(localView, 10, dosTime);
            write16(localView, 12, dosDate);
            write32(localView, 14, checksum);
            write32(localView, 18, dataBytes.length);
            write32(localView, 22, dataBytes.length);
            write16(localView, 26, nameBytes.length);
            write16(localView, 28, 0);

            localParts.push(localHeader, nameBytes, dataBytes);

            const centralHeader = new Uint8Array(46);
            const centralView = new DataView(centralHeader.buffer);
            write32(centralView, 0, 0x02014b50);
            write16(centralView, 4, 20);
            write16(centralView, 6, 20);
            write16(centralView, 8, 0);
            write16(centralView, 10, 0);
            write16(centralView, 12, dosTime);
            write16(centralView, 14, dosDate);
            write32(centralView, 16, checksum);
            write32(centralView, 20, dataBytes.length);
            write32(centralView, 24, dataBytes.length);
            write16(centralView, 28, nameBytes.length);
            write16(centralView, 30, 0);
            write16(centralView, 32, 0);
            write16(centralView, 34, 0);
            write16(centralView, 36, 0);
            write32(centralView, 38, 0);
            write32(centralView, 42, localOffset);

            centralParts.push(centralHeader, nameBytes);
            localOffset += localHeader.length + nameBytes.length + dataBytes.length;
        });

        const centralSize = centralParts.reduce(function (total, part) {
            return total + part.length;
        }, 0);

        const endRecord = new Uint8Array(22);
        const endView = new DataView(endRecord.buffer);
        write32(endView, 0, 0x06054b50);
        write16(endView, 4, 0);
        write16(endView, 6, 0);
        write16(endView, 8, entries.length);
        write16(endView, 10, entries.length);
        write32(endView, 12, centralSize);
        write32(endView, 16, localOffset);
        write16(endView, 20, 0);

        return new Blob([].concat(localParts, centralParts, [endRecord]), {
            type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        });
    }

    function safeSheetName(name) {
        return String(name || 'Report')
            .replace(/[\\\/:*?\[\]]/g, ' ')
            .trim()
            .slice(0, 31) || 'Report';
    }

    function safeFileToken(value) {
        return String(value || '')
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^A-Za-z0-9_-]+/g, '_')
            .replace(/^_+|_+$/g, '')
            .slice(0, 45);
    }

    function buildWorkbook(report, context) {
        const requestedSheets = Array.isArray(report.sheets) && report.sheets.length
            ? report.sheets
            : [report];
        const usedNames = new Set();
        const sheetEntries = [];

        requestedSheets.forEach(function (sheetReport, index) {
            let sheetName = safeSheetName(sheetReport.sheetName || sheetReport.title || ('Report ' + (index + 1)));
            const baseName = sheetName;
            let suffix = 2;
            while (usedNames.has(sheetName.toLowerCase())) {
                const suffixText = ' ' + suffix++;
                sheetName = baseName.slice(0, 31 - suffixText.length) + suffixText;
            }
            usedNames.add(sheetName.toLowerCase());
            sheetEntries.push({
                name: sheetName,
                path: 'worksheets/sheet' + (index + 1) + '.xml',
                content: makeWorksheetXml(Object.assign({}, sheetReport, { sheetName: sheetName }), context),
                index: index + 1
            });
        });

        const workbookSheetsXml = sheetEntries.map(function (sheet) {
            return '<sheet name="' + xmlEscape(sheet.name) + '" sheetId="' + sheet.index + '" r:id="rId' + sheet.index + '"/>';
        }).join('');

        const workbookXml = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" ' +
            'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">' +
            '<bookViews><workbookView activeTab="0"/></bookViews>' + '<sheets>' + workbookSheetsXml + '</sheets></workbook>';

        const stylesXml = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">' +
            '<numFmts count="3"><numFmt numFmtId="164" formatCode="0.0&quot;%&quot;"/><numFmt numFmtId="165" formatCode="#,##0"/><numFmt numFmtId="166" formatCode="#,##0.0#"/></numFmts>' +
            '<fonts count="8">' +
            '<font><sz val="10"/><color rgb="FF334155"/><name val="Aptos"/></font>' +
            '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Aptos"/></font>' +
            '<font><b/><sz val="17"/><color rgb="FFFFFFFF"/><name val="Aptos Display"/></font>' +
            '<font><b/><sz val="9"/><color rgb="FF475569"/><name val="Aptos"/></font>' +
            '<font><sz val="9"/><color rgb="FF64748B"/><name val="Aptos"/></font>' +
            '<font><b/><sz val="10"/><color rgb="FF166534"/><name val="Aptos"/></font>' +
            '<font><b/><sz val="10"/><color rgb="FF92400E"/><name val="Aptos"/></font>' +
            '<font><b/><sz val="10"/><color rgb="FF991B1B"/><name val="Aptos"/></font>' +
            '</fonts>' +
            '<fills count="10">' +
            '<fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FF17365D"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFEAF1FB"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFF1F5F9"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFBFCFE"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFF7F9FC"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFEAF7EE"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFFF6E5"/><bgColor indexed="64"/></patternFill></fill>' +
            '<fill><patternFill patternType="solid"><fgColor rgb="FFFCEEEE"/><bgColor indexed="64"/></patternFill></fill>' +
            '</fills>' +
            '<borders count="3">' +
            '<border><left/><right/><top/><bottom/><diagonal/></border>' +
            '<border><left/><right/><top/><bottom style="hair"><color rgb="FFE4EAF2"/></bottom><diagonal/></border>' +
            '<border><left style="thin"><color rgb="FFD9E2EF"/></left><right style="thin"><color rgb="FFD9E2EF"/></right><top style="thin"><color rgb="FFD9E2EF"/></top><bottom style="thin"><color rgb="FFD9E2EF"/></bottom><diagonal/></border>' +
            '</borders>' +
            '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>' +
            '<cellXfs count="26">' +
            '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>' +
            '<xf numFmtId="0" fontId="2" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"><alignment vertical="center" horizontal="left"/></xf>' +
            '<xf numFmtId="0" fontId="4" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1"><alignment vertical="center" horizontal="left"/></xf>' +
            '<xf numFmtId="0" fontId="3" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>' +
            '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFill="1" applyBorder="1"><alignment vertical="center" wrapText="1"/></xf>' +
            '<xf numFmtId="0" fontId="1" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>' +
            '<xf numFmtId="0" fontId="0" fillId="6" borderId="1" xfId="0" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>' +
            '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="165" fontId="0" fillId="6" borderId="1" xfId="0" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="164" fontId="0" fillId="6" borderId="1" xfId="0" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="0" fontId="5" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>' +
            '<xf numFmtId="0" fontId="6" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>' +
            '<xf numFmtId="0" fontId="7" fillId="9" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center"/></xf>' +
            '<xf numFmtId="165" fontId="5" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="165" fontId="6" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="165" fontId="7" fillId="9" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="164" fontId="5" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="164" fontId="6" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="164" fontId="7" fillId="9" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="0" fontId="4" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center" wrapText="1"/></xf>' +
            '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"><alignment vertical="center" wrapText="1"/></xf>' +
            '<xf numFmtId="166" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="166" fontId="0" fillId="6" borderId="1" xfId="0" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="166" fontId="5" fillId="7" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="166" fontId="6" fillId="8" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '<xf numFmtId="166" fontId="7" fillId="9" borderId="1" xfId="0" applyFont="1" applyFill="1" applyNumberFormat="1" applyBorder="1"><alignment horizontal="right" vertical="center"/></xf>' +
            '</cellXfs>' +
            '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>' +
            '</styleSheet>';


        const contentTypeSheets = sheetEntries.map(function (sheet) {
            return '<Override PartName="/xl/' + sheet.path + '" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }).join('');

        const contentTypesXml = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">' +
            '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>' +
            '<Default Extension="xml" ContentType="application/xml"/>' +
            '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' +
            contentTypeSheets +
            '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>' +
            '</Types>';

        const rootRelsXml = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' +
            '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>' +
            '</Relationships>';

        const worksheetRelationships = sheetEntries.map(function (sheet) {
            return '<Relationship Id="rId' + sheet.index + '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="' + sheet.path + '"/>';
        }).join('');
        const stylesRelationshipId = sheetEntries.length + 1;
        const workbookRelsXml = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?>' +
            '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' +
            worksheetRelationships +
            '<Relationship Id="rId' + stylesRelationshipId + '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>' +
            '</Relationships>';

        const zipEntries = [
            { name: '[Content_Types].xml', content: contentTypesXml },
            { name: '_rels/.rels', content: rootRelsXml },
            { name: 'xl/workbook.xml', content: workbookXml },
            { name: 'xl/_rels/workbook.xml.rels', content: workbookRelsXml },
            { name: 'xl/styles.xml', content: stylesXml }
        ];

        sheetEntries.forEach(function (sheet) {
            zipEntries.push({ name: 'xl/' + sheet.path, content: sheet.content });
        });

        return makeZip(zipEntries);
    }

    window.downloadSuperAdminExcel = function (reportKey, clickEvent) {
        if (clickEvent && typeof clickEvent.stopPropagation === 'function') {
            clickEvent.stopPropagation();
        }

        const report = exportPayload && exportPayload.reports
            ? exportPayload.reports[reportKey]
            : null;

        if (!report) {
            window.alert('This Excel report is not available.');
            return;
        }

        try {
            const blob = buildWorkbook(report, exportPayload.context || {});
            const periodToken = safeFileToken(exportPayload.context && exportPayload.context.period) || 'All_Periods';
            const teamValue = exportPayload.context && exportPayload.context.team;
            const teamToken = teamValue && teamValue !== 'All teams'
                ? safeFileToken(teamValue)
                : 'All_Teams';
            const filename = 'CC_Team_Performance_' +
                safeFileToken(report.fileBase || report.title) + '_' +
                periodToken + '_' + teamToken + '.xlsx';

            const objectUrl = URL.createObjectURL(blob);
            const anchor = document.createElement('a');
            anchor.href = objectUrl;
            anchor.download = filename;
            anchor.style.display = 'none';
            document.body.appendChild(anchor);
            anchor.click();
            anchor.remove();

            window.setTimeout(function () {
                URL.revokeObjectURL(objectUrl);
            }, 1500);
        } catch (error) {
            console.error('Super Admin Excel export failed:', error);
            window.alert('The Excel file could not be generated. Please refresh the dashboard and try again.');
        }
    };
})();
</script>

@push('scripts')
<script>
window.handleSuperAdminMonthFilterChange = function (monthSelect) {
    const form = monthSelect.form;
    const isCustomRange = monthSelect.value === 'custom';
    const controls = form.querySelectorAll('[data-custom-date-control]');
    const dateInputs = form.querySelectorAll('[data-custom-date-input]');

    controls.forEach(function (control) {
        control.hidden = !isCustomRange;
    });

    dateInputs.forEach(function (input) {
        input.required = isCustomRange;
        if (!isCustomRange) {
            input.value = '';
        }
    });

    // Custom range requires both dates and an explicit Apply action.
    // Normal month/overall selections continue to submit immediately.
    if (!isCustomRange) {
        form.submit();
    }
};
</script>
@endpush

@endsection
