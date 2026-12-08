@extends('layouts.app')

@section('title', 'MIS Executive Dashboard')

@push('head')
<style>
    /* =========================================================
       MIS EXECUTIVE DASHBOARD — COMMAND CENTER
       ========================================================= */

    .mis-page {
        width: 100%;
        max-width: 1650px;
        margin: 0 auto;
        padding: 6px 0 40px;
        color: #0f172a;
    }

    .mis-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 16px;
    }

    .mis-header-left {
        min-width: 0;
    }

    .mis-eyebrow {
        margin-bottom: 6px;
        color: #64748b;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .mis-title {
        margin: 0;
        font-size: 27px;
        line-height: 1.15;
        font-weight: 760;
        letter-spacing: -.03em;
    }

    .mis-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 12px;
    }

    .mis-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .mis-date-box {
        min-width: 165px;
        padding: 11px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
    }

    .mis-date-label {
        display: block;
        margin-bottom: 4px;
        color: #94a3b8;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .mis-date-value {
        color: #0f172a;
        font-size: 14px;
        font-weight: 750;
    }

    .mis-filter-card,
    .mis-card,
    .mis-action,
    .mis-gauge-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(15, 23, 42, .035);
    }

    .mis-filter-card {
        margin-bottom: 14px;
        padding: 13px;
    }

    .mis-filter-topline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .mis-section-label {
        color: #334155;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .mis-scope-chip {
        display: inline-flex;
        align-items: center;
        min-height: 26px;
        padding: 0 9px;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #f8fafc;
        color: #64748b;
        font-size: 9px;
        font-weight: 750;
    }

    .mis-filter-form {
        display: grid;
        grid-template-columns: 205px minmax(220px, 300px) auto auto;
        align-items: end;
        gap: 10px;
    }

    .mis-filter-field {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .mis-filter-field label {
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .mis-filter-field input,
    .mis-filter-field select,
    .mis-export-field input,
    .mis-export-field select {
        width: 100%;
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid #dfe5ec;
        border-radius: 9px;
        background: #f8fafc;
        color: #0f172a;
        font-family: inherit;
        font-size: 12px;
        outline: none;
        transition: border-color .16s ease, background .16s ease, box-shadow .16s ease;
        box-sizing: border-box;
    }

    .mis-filter-field input:hover,
    .mis-filter-field select:hover,
    .mis-export-field input:hover,
    .mis-export-field select:hover {
        border-color: #cbd5e1;
        background: #fff;
    }

    .mis-filter-field input:focus,
    .mis-filter-field select:focus,
    .mis-export-field input:focus,
    .mis-export-field select:focus {
        border-color: #93c5fd;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }

    .mis-filter-form .btn,
    .mis-header-actions .btn,
    .mis-action .btn {
        min-height: 39px;
        font-size: 11px;
    }

    .mis-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 11px;
        margin-bottom: 14px;
    }

    .mis-kpi {
        position: relative;
        display: block;
        overflow: hidden;
        min-height: 102px;
        padding: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 16px rgba(15, 23, 42, .035);
        color: inherit;
        text-decoration: none;
        transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }

    .mis-kpi:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .07);
    }

    .mis-kpi::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: #2563eb;
    }

    .mis-kpi.warning::before {
        background: #f59e0b;
    }

    .mis-kpi.success::before {
        background: #16a34a;
    }

    .mis-kpi.danger::before {
        background: #ef4444;
    }

    .mis-kpi-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }

    .mis-kpi-label {
        color: #64748b;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .mis-kpi-arrow {
        color: #94a3b8;
        font-size: 13px;
        line-height: 1;
    }

    .mis-kpi-value {
        color: #0f172a;
        font-size: 25px;
        line-height: 1.05;
        font-weight: 760;
        letter-spacing: -.03em;
    }

    .mis-kpi-meta {
        margin-top: 7px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.35;
    }

    /* ---------------------------------------------------------
       SPEEDOMETERS — SMALLER + CLEANER
       --------------------------------------------------------- */

    .mis-gauge-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 14px;
    }

    .mis-gauge-card {
        position: relative;
        overflow: hidden;
    }

    .mis-gauge-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: #cbd5e1;
    }

    .mis-gauge-card.status-red::before { background: #ef4444; }
    .mis-gauge-card.status-amber::before { background: #f59e0b; }
    .mis-gauge-card.status-green::before { background: #16a34a; }
    .mis-gauge-card.status-over::before { background: #0f766e; }

    .mis-gauge-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 15px 10px;
        border-bottom: 1px solid #edf1f5;
    }

    .mis-gauge-title {
        margin: 0;
        color: #0f172a;
        font-size: 13px;
        line-height: 1.3;
        font-weight: 760;
    }

    .mis-gauge-subtitle {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 9px;
    }

    .mis-gauge-period {
        flex-shrink: 0;
        padding: 5px 8px;
        border: 1px solid #e6ebf2;
        border-radius: 999px;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        font-weight: 800;
    }

    .mis-gauge-body {
        padding: 7px 15px 13px;
    }

    .mis-gauge-stage {
        position: relative;
        width: min(100%, 300px);
        height: 158px;
        margin: 0 auto;
    }

    .mis-gauge-svg {
        display: block;
        width: 100%;
        height: 100%;
        overflow: visible;
    }

    .mis-gauge-background,
    .mis-gauge-segment {
        fill: none;
        stroke-linecap: round;
    }

    .mis-gauge-background {
        stroke: #eef2f6;
        stroke-width: 20;
    }

    .mis-gauge-segment { stroke-width: 20; }
    .mis-gauge-segment.red { stroke: #ef4444; }
    .mis-gauge-segment.amber { stroke: #f59e0b; }
    .mis-gauge-segment.green { stroke: #16a34a; }
    .mis-gauge-segment.over { stroke: #0f766e; opacity: .72; }

    .mis-gauge-needle-line {
        stroke: #0f172a;
        stroke-width: 3.5;
        stroke-linecap: round;
    }

    .mis-gauge-needle-tail {
        stroke: #0f172a;
        stroke-width: 7;
        stroke-linecap: round;
    }

    .mis-gauge-center {
        fill: #fff;
        stroke: #0f172a;
        stroke-width: 3;
    }

    .mis-gauge-scale {
        fill: #94a3b8;
        font-family: inherit;
        font-size: 9px;
        font-weight: 600;
    }

    .mis-gauge-value {
        position: absolute;
        left: 50%;
        top: 92px;
        transform: translate(-50%, -50%);
        color: #0f172a;
        font-size: 25px;
        line-height: 1;
        font-weight: 760;
        letter-spacing: -.03em;
    }

    .mis-gauge-value.muted {
        color: #98a2b3;
        font-size: 22px;
    }

    .mis-gauge-status {
        position: absolute;
        left: 50%;
        top: 119px;
        transform: translateX(-50%);
        white-space: nowrap;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .mis-gauge-status.none { background: #f2f4f7; color: #667085; }
    .mis-gauge-status.red { background: #fef2f2; color: #b91c1c; }
    .mis-gauge-status.amber { background: #fffbeb; color: #b45309; }
    .mis-gauge-status.green { background: #ecfdf3; color: #15803d; }
    .mis-gauge-status.over { background: #ecfeff; color: #0f766e; }

    .mis-gauge-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        margin-top: -1px;
    }

    .mis-gauge-stat {
        padding: 8px 10px;
        border: 1px solid #edf1f5;
        border-radius: 9px;
        background: #fafbfc;
    }

    .mis-gauge-stat-label {
        margin-bottom: 3px;
        color: #94a3b8;
        font-size: 7px;
        font-weight: 800;
        letter-spacing: .065em;
        text-transform: uppercase;
    }

    .mis-gauge-stat-value {
        color: #0f172a;
        font-size: 15px;
        line-height: 1.1;
        font-weight: 700;
    }

    .mis-gauge-stat-note {
        margin-top: 2px;
        color: #98a2b3;
        font-size: 7px;
    }

    .mis-gauge-footnote {
        margin-top: 7px;
        color: #98a2b3;
        font-size: 8px;
        line-height: 1.45;
        text-align: center;
    }

    .mis-gauge-celebration {
        position: absolute;
        inset: 0;
        pointer-events: none;
        overflow: visible;
    }

    .mis-confetti {
        position: absolute;
        left: 50%;
        top: 49%;
        width: 5px;
        height: 10px;
        border-radius: 2px;
        opacity: 0;
        background: #16a34a;
    }

    .mis-gauge-celebration.active .mis-confetti:nth-child(1) { animation: misConfetti1 1s ease-out .05s infinite; }
    .mis-gauge-celebration.active .mis-confetti:nth-child(2) { animation: misConfetti2 1s ease-out .15s infinite; }
    .mis-gauge-celebration.active .mis-confetti:nth-child(3) { animation: misConfetti3 1s ease-out .1s infinite; }
    .mis-gauge-celebration.active .mis-confetti:nth-child(4) { animation: misConfetti4 1s ease-out .2s infinite; }
    .mis-gauge-celebration.active .mis-confetti:nth-child(5) { animation: misConfetti5 1s ease-out .12s infinite; }

    @keyframes misConfetti1 { 0% { opacity: 0; transform: translate(-4px, 0) rotate(0); } 25% { opacity: 1; } 100% { opacity: 0; transform: translate(-44px, -42px) rotate(140deg); } }
    @keyframes misConfetti2 { 0% { opacity: 0; transform: translate(0, 0) rotate(0); } 25% { opacity: 1; } 100% { opacity: 0; transform: translate(-18px, -55px) rotate(110deg); } }
    @keyframes misConfetti3 { 0% { opacity: 0; transform: translate(0, 0) rotate(0); } 25% { opacity: 1; } 100% { opacity: 0; transform: translate(24px, -52px) rotate(160deg); } }
    @keyframes misConfetti4 { 0% { opacity: 0; transform: translate(0, 0) rotate(0); } 25% { opacity: 1; } 100% { opacity: 0; transform: translate(44px, -30px) rotate(85deg); } }
    @keyframes misConfetti5 { 0% { opacity: 0; transform: translate(0, 0) rotate(0); } 25% { opacity: 1; } 100% { opacity: 0; transform: translate(-34px, -12px) rotate(120deg); } }

    /* ---------------------------------------------------------
       CHARTS
       --------------------------------------------------------- */

    .mis-chart-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(0, .85fr);
        gap: 14px;
        margin-bottom: 14px;
    }

    .mis-card {
        overflow: hidden;
    }

    .mis-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 15px;
        border-bottom: 1px solid #edf1f5;
    }

    .mis-card-title {
        margin: 0;
        color: #0f172a;
        font-size: 13px;
        font-weight: 760;
    }

    .mis-card-caption {
        color: #94a3b8;
        font-size: 9px;
    }

    .mis-card-action {
        color: #2563eb;
        font-size: 9px;
        font-weight: 750;
        text-decoration: none;
    }

    .mis-card-action:hover { text-decoration: underline; }

    .mis-line-chart-wrap {
        position: relative;
        padding: 10px 14px 12px;
    }

    .mis-line-chart {
        position: relative;
        width: 100%;
        height: 225px;
    }

    .mis-line-chart svg {
        display: block;
        width: 100%;
        height: 100%;
        overflow: visible;
    }

    .mis-chart-grid-line { stroke: #edf1f5; stroke-width: 1; }
    .mis-chart-axis-text { fill: #94a3b8; font-size: 9px; font-family: inherit; }
    .mis-area { fill: rgba(37, 99, 235, .07); stroke: none; }
    .mis-line { fill: none; stroke: #2563eb; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
    .mis-point { fill: #fff; stroke: #2563eb; stroke-width: 2; cursor: pointer; transition: r .15s ease, stroke-width .15s ease; }
    .mis-point:hover { r: 5.5; stroke-width: 2.5; }

    .mis-chart-tooltip {
        position: absolute;
        z-index: 5;
        min-width: 105px;
        padding: 8px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .12);
        pointer-events: none;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .12s ease, transform .12s ease;
    }

    .mis-chart-tooltip.show { opacity: 1; transform: translateY(0); }
    .mis-tooltip-date { color: #94a3b8; font-size: 8px; font-weight: 800; text-transform: uppercase; letter-spacing: .05em; }
    .mis-tooltip-value { margin-top: 2px; color: #0f172a; font-size: 13px; font-weight: 760; }

    .mis-team-chart-wrap { padding: 14px; }
    .mis-team-chart { display: flex; flex-direction: column; gap: 11px; }

    .mis-team-chart-row {
        display: block;
        color: inherit;
        text-decoration: none;
        cursor: pointer;
        padding: 3px 4px;
        border-radius: 8px;
        transition: background .14s ease;
    }

    .mis-team-chart-row:hover { background: #f8fafc; }

    .mis-team-chart-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 5px;
    }

    .mis-team-chart-name {
        overflow: hidden;
        color: #334155;
        font-size: 10px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mis-team-chart-value {
        flex-shrink: 0;
        color: #0f172a;
        font-size: 10px;
        font-weight: 800;
    }

    .mis-team-track {
        position: relative;
        height: 8px;
        overflow: hidden;
        border-radius: 999px;
        background: #eef2f6;
    }

    .mis-team-fill {
        height: 100%;
        border-radius: inherit;
        background: #2563eb;
        transition: width .45s cubic-bezier(.2,.7,.2,1), opacity .15s ease;
    }

    .mis-team-chart-row:hover .mis-team-fill { opacity: .78; }

    /* ---------------------------------------------------------
       LOWER OPERATIONS
       --------------------------------------------------------- */

    .mis-lower-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
        gap: 14px;
        margin-bottom: 14px;
    }

    .mis-team-summary-wrap { overflow-x: auto; }

    .mis-team-summary {
        width: 100%;
        min-width: 620px;
        border-collapse: collapse;
    }

    .mis-team-summary th {
        padding: 9px 12px;
        border-bottom: 1px solid #edf1f5;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: .06em;
        text-align: left;
        text-transform: uppercase;
    }

    .mis-team-summary td {
        padding: 10px 12px;
        border-bottom: 1px solid #f0f2f5;
        color: #475467;
        font-size: 10px;
        vertical-align: middle;
    }

    .mis-team-summary tbody tr { transition: background .14s ease; }
    .mis-team-summary tbody tr:hover td { background: #fbfcfe; }
    .mis-team-summary tbody tr:last-child td { border-bottom: none; }

    .mis-team-summary-link {
        display: block;
        color: inherit;
        text-decoration: none;
    }

    .mis-team-name-main { color: #0f172a; font-weight: 700; }
    .mis-team-name-sub { margin-top: 2px; color: #94a3b8; font-size: 8px; }
    .mis-number { color: #0f172a; font-weight: 700; }

    .mis-entry-badge {
        display: inline-flex;
        align-items: center;
        min-height: 21px;
        padding: 0 7px;
        border-radius: 999px;
        background: #ecfdf3;
        color: #067647;
        font-size: 8px;
        font-weight: 800;
    }

    .mis-entry-badge.pending { background: #fef3c7; color: #92400e; }

    .mis-open-link {
        display: inline-flex;
        align-items: center;
        min-height: 25px;
        padding: 0 8px;
        border: 1px solid #dbe5f1;
        border-radius: 7px;
        background: #fff;
        color: #2563eb;
        font-size: 8px;
        font-weight: 800;
        text-decoration: none;
    }

    .mis-open-link:hover { background: #eff6ff; border-color: #bfdbfe; }

    .mis-top-list { display: flex; flex-direction: column; }

    .mis-top-row {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr) 58px 24px;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border-bottom: 1px solid #f0f2f5;
        color: inherit;
        text-decoration: none;
        transition: background .14s ease;
    }

    .mis-top-row:last-child { border-bottom: none; }
    .mis-top-row:hover { background: #f8fafc; }

    .mis-rank {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        border-radius: 7px;
        background: #f2f4f7;
        color: #667085;
        font-size: 8px;
        font-weight: 800;
    }

    .mis-top-name {
        overflow: hidden;
        color: #0f172a;
        font-size: 10px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mis-top-team {
        margin-top: 2px;
        overflow: hidden;
        color: #94a3b8;
        font-size: 8px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mis-top-count { color: #0f172a; font-size: 13px; font-weight: 800; text-align: right; }
    .mis-top-arrow { color: #94a3b8; font-size: 11px; text-align: right; }

    .mis-empty { padding: 28px 14px; color: #94a3b8; font-size: 10px; text-align: center; }

    .mis-action {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 13px 15px;
    }

    .mis-action-left {
        min-width: 0;
    }

    .mis-action-copy strong {
        display: block;
        color: #0f172a;
        font-size: 11px;
    }

    .mis-action-copy span {
        display: block;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 9px;
    }

    .mis-action-buttons {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }

    /* ---------------------------------------------------------
       EXPORT MODAL
       --------------------------------------------------------- */

    .mis-modal {
        position: fixed;
        inset: 0;
        z-index: 1050;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .42);
        backdrop-filter: blur(2px);
    }

    .mis-modal.open { display: flex; }

    .mis-modal-card {
        width: min(100%, 540px);
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 24px 70px rgba(15, 23, 42, .22);
    }

    .mis-modal-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 18px;
        border-bottom: 1px solid #edf1f5;
    }

    .mis-modal-title {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 760;
    }

    .mis-modal-subtitle {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 9px;
        line-height: 1.45;
    }

    .mis-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        color: #64748b;
        cursor: pointer;
    }

    .mis-modal-body { padding: 17px 18px 18px; }

    .mis-export-types {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 7px;
        margin-bottom: 14px;
    }

    .mis-export-type {
        position: relative;
        padding: 9px 8px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        color: #475467;
        text-align: center;
        cursor: pointer;
        transition: border-color .14s ease, background .14s ease, color .14s ease;
    }

    .mis-export-type.active {
        border-color: #93c5fd;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .mis-export-type strong { display: block; font-size: 9px; font-weight: 800; }
    .mis-export-type span { display: block; margin-top: 2px; font-size: 7px; color: #94a3b8; }
    .mis-export-type.active span { color: #60a5fa; }

    .mis-export-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .mis-export-field { display: flex; flex-direction: column; gap: 5px; }
    .mis-export-field.full { grid-column: 1 / -1; }
    .mis-export-field label { color: #64748b; font-size: 8px; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; }

    .mis-export-help {
        margin-top: 10px;
        padding: 9px 10px;
        border: 1px solid #e6ebf2;
        border-radius: 8px;
        background: #f8fafc;
        color: #64748b;
        font-size: 8px;
        line-height: 1.5;
    }

    .mis-modal-foot {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding: 12px 18px;
        border-top: 1px solid #edf1f5;
        background: #fbfcfe;
    }

    .mis-modal-foot .btn { min-height: 37px; font-size: 10px; }

    @media (max-width: 1200px) {
        .mis-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .mis-chart-grid,
        .mis-lower-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 900px) {
        .mis-header { flex-direction: column; }
        .mis-header-actions,
        .mis-date-box { width: 100%; }
        .mis-header-actions { align-items: stretch; flex-direction: column; }
        .mis-filter-form { grid-template-columns: 1fr 1fr; }
        .mis-filter-form > .btn { width: 100%; }
    }

    @media (max-width: 620px) {
        .mis-page { padding-bottom: 26px; }
        .mis-title { font-size: 23px; }
        .mis-kpis,
        .mis-gauge-grid,
        .mis-filter-form,
        .mis-export-types,
        .mis-export-fields { grid-template-columns: 1fr; }
        .mis-gauge-stage { width: min(100%, 285px); }
        .mis-action { align-items: stretch; flex-direction: column; }
        .mis-action-buttons { align-items: stretch; flex-direction: column; }
        .mis-action-buttons .btn { width: 100%; }
        .mis-modal { padding: 10px; }
        .mis-export-field.full { grid-column: auto; }
    }


    /* =============================================================
       TL DASHBOARD VISUAL SYSTEM — MIS EXECUTIVE DASHBOARD
       Presentation-only overrides. Existing routes, values, filters,
       exports, links, and refresh behaviour are retained.
       ============================================================= */

    .mis-page {
        max-width: 1650px !important;
        padding: 8px 0 34px !important;
        color: #172b49 !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
    }

    /* Hero banner */
    .mis-page .mis-header {
        position: relative !important;
        isolation: isolate !important;
        overflow: hidden !important;
        align-items: center !important;
        min-height: 100px !important;
        margin-bottom: 17px !important;
        padding: 18px 24px !important;
        border: 1px solid #294d80 !important;
        border-radius: 16px !important;
        background: linear-gradient(110deg, #172f52 0%, #21477f 56%, #315efb 100%) !important;
        box-shadow: 0 10px 26px rgba(23, 45, 80, .13) !important;
    }

    .mis-page .mis-header::before {
        content: "" !important;
        position: absolute !important;
        z-index: -1 !important;
        top: -168px !important;
        right: 10% !important;
        width: 270px !important;
        height: 270px !important;
        border: 1px solid rgba(255, 255, 255, .14) !important;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, .025) !important;
        box-shadow: 0 0 0 24px rgba(255,255,255,.035), 0 0 0 50px rgba(255,255,255,.022) !important;
        pointer-events: none !important;
    }

    .mis-page .mis-header-left,
    .mis-page .mis-header-actions {
        position: relative !important;
        z-index: 1 !important;
    }

    .mis-page .mis-eyebrow {
        display: none !important;
    }

    .mis-page .mis-title {
        margin: 0 !important;
        color: #fff !important;
        font-size: 26px !important;
        line-height: 1.18 !important;
        font-weight: 500 !important;
        letter-spacing: -.025em !important;
    }

    .mis-page .mis-subtitle {
        margin: 6px 0 0 !important;
        color: #e2ebf8 !important;
        font-size: 11px !important;
        font-weight: 400 !important;
        line-height: 1.45 !important;
    }

    .mis-page .mis-header-actions {
        align-items: center !important;
        gap: 14px !important;
    }

    .mis-page .mis-date-box {
        min-width: 0 !important;
        padding: 2px 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
    }

    .mis-page .mis-date-label {
        margin-bottom: 3px !important;
        color: #c5d7f3 !important;
        font-size: 7px !important;
        font-weight: 650 !important;
        letter-spacing: .09em !important;
    }

    .mis-page .mis-date-value {
        color: #fff !important;
        font-size: 11px !important;
        font-weight: 650 !important;
    }

    .mis-page .mis-header-actions .btn-primary {
        min-height: 34px !important;
        padding: 0 11px !important;
        border: 1px solid rgba(255,255,255,.28) !important;
        border-radius: 8px !important;
        background: rgba(255,255,255,.10) !important;
        color: #fff !important;
        font-size: 9px !important;
        font-weight: 650 !important;
        box-shadow: none !important;
    }

    .mis-page .mis-header-actions .btn-primary:hover {
        border-color: rgba(255,255,255,.42) !important;
        background: rgba(255,255,255,.18) !important;
        transform: translateY(-1px) !important;
    }

    /* Filter strip */
    .mis-page .mis-filter-card {
        margin-bottom: 14px !important;
        padding: 12px 14px !important;
        border: 1px solid #dfe8f5 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 5px 16px rgba(27, 63, 112, .045) !important;
    }

    .mis-page .mis-filter-topline {
        margin-bottom: 8px !important;
    }

    .mis-page .mis-section-label {
        color: #4d6689 !important;
        font-size: 8px !important;
        font-weight: 700 !important;
        letter-spacing: .07em !important;
    }

    .mis-page .mis-scope-chip {
        min-height: 22px !important;
        padding: 0 8px !important;
        border: 1px solid #e1e9f4 !important;
        background: #f7faff !important;
        color: #607795 !important;
        font-size: 8px !important;
        font-weight: 600 !important;
    }

    .mis-page .mis-filter-form {
        grid-template-columns: minmax(170px, .8fr) minmax(220px, 1.2fr) auto auto !important;
        align-items: end !important;
        gap: 9px !important;
    }

    .mis-page .mis-filter-field {
        gap: 5px !important;
    }

    .mis-page .mis-filter-field label {
        color: #647895 !important;
        font-size: 7px !important;
        font-weight: 700 !important;
        letter-spacing: .065em !important;
    }

    .mis-page .mis-filter-field input,
    .mis-page .mis-filter-field select,
    .mis-page .mis-export-field input,
    .mis-page .mis-export-field select {
        min-height: 35px !important;
        padding: 7px 10px !important;
        border: 1px solid #dce5f2 !important;
        border-radius: 8px !important;
        background: #f8faff !important;
        color: #263b59 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .mis-page .mis-filter-field input:focus,
    .mis-page .mis-filter-field select:focus,
    .mis-page .mis-export-field input:focus,
    .mis-page .mis-export-field select:focus {
        border-color: #91adff !important;
        background: #fff !important;
        box-shadow: 0 0 0 3px rgba(49,94,251,.08) !important;
    }

    .mis-page .mis-filter-form .btn,
    .mis-page .mis-action .btn {
        min-height: 35px !important;
        padding: 0 11px !important;
        border-radius: 8px !important;
        font-size: 9px !important;
        font-weight: 650 !important;
    }

    .mis-page .mis-filter-form .btn-primary {
        border-color: #315efb !important;
        background: #315efb !important;
        box-shadow: 0 4px 11px rgba(49,94,251,.15) !important;
    }

    .mis-page .mis-filter-form .btn-primary:hover {
        background: #244fdf !important;
    }

    .mis-page .mis-filter-form .btn-secondary,
    .mis-page .mis-action .btn-secondary {
        border: 1px solid #dce5f2 !important;
        background: #fff !important;
        color: #385272 !important;
        box-shadow: none !important;
    }

    /* Summary KPI cards */
    .mis-page .mis-kpis {
        gap: 12px !important;
        margin-bottom: 14px !important;
    }

    .mis-page .mis-kpi {
        isolation: isolate !important;
        min-height: 103px !important;
        padding: 13px 15px !important;
        border: 1px solid #e1e9f4 !important;
        border-radius: 13px !important;
        background: linear-gradient(125deg, var(--mis-kpi-wash,#f1f6ff) 0%, #fff 72%) !important;
        box-shadow: 0 5px 16px rgba(35,76,137,.045) !important;
    }

    .mis-page .mis-kpi::before {
        height: 3px !important;
        background: var(--mis-kpi-accent,#3568ff) !important;
    }

    .mis-page .mis-kpi::after {
        content: "" !important;
        position: absolute !important;
        z-index: 0 !important;
        top: -35px !important;
        right: -35px !important;
        width: 82px !important;
        height: 82px !important;
        border-radius: 50% !important;
        background: var(--mis-kpi-orb,#e6efff) !important;
        opacity: .72 !important;
        pointer-events: none !important;
    }

    .mis-page .mis-kpi:nth-child(1) { --mis-kpi-accent:#647995; --mis-kpi-wash:#f5f8fc; --mis-kpi-orb:#eaf0f8; }
    .mis-page .mis-kpi:nth-child(2) { --mis-kpi-accent:#3568ff; --mis-kpi-wash:#f1f6ff; --mis-kpi-orb:#e5edff; }
    .mis-page .mis-kpi:nth-child(3) { --mis-kpi-accent:#0ba77b; --mis-kpi-wash:#effbf7; --mis-kpi-orb:#e1f7ef; }
    .mis-page .mis-kpi:nth-child(4) { --mis-kpi-accent:#f59e0b; --mis-kpi-wash:#fff9ed; --mis-kpi-orb:#fff0d3; }

    .mis-page .mis-kpi-label {
        color: #607795 !important;
        font-size: 7px !important;
        font-weight: 700 !important;
        letter-spacing: .065em !important;
    }

    .mis-page .mis-kpi-arrow {
        color: #9aabc0 !important;
        font-size: 11px !important;
    }

    .mis-page .mis-kpi-value {
        position: relative !important;
        z-index: 1 !important;
        color: #172b49 !important;
        font-size: 23px !important;
        line-height: 1.05 !important;
        font-weight: 700 !important;
        letter-spacing: -.025em !important;
    }

    .mis-page .mis-kpi-meta {
        position: relative !important;
        z-index: 1 !important;
        margin-top: 6px !important;
        color: #8193ac !important;
        font-size: 7px !important;
        line-height: 1.35 !important;
    }

    /* Monthly and academic-year gauges */
    .mis-page .mis-gauge-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 14px !important;
        margin-bottom: 14px !important;
    }

    .mis-page .mis-gauge-card {
        position: relative !important;
        overflow: hidden !important;
        border: 1px solid #e1e9f4 !important;
        border-radius: 14px !important;
        background: #fff !important;
        box-shadow: 0 5px 17px rgba(27,63,112,.05) !important;
    }

    .mis-page .mis-gauge-card::before {
        height: 3px !important;
        background: var(--mis-gauge-accent,#647995) !important;
    }

    .mis-page .mis-gauge-card.status-red { --mis-gauge-accent:#ef4444; --mis-gauge-soft:#fef2f2; }
    .mis-page .mis-gauge-card.status-amber { --mis-gauge-accent:#e59a20; --mis-gauge-soft:#fffbeb; }
    .mis-page .mis-gauge-card.status-green { --mis-gauge-accent:#16a05a; --mis-gauge-soft:#ecfdf3; }
    .mis-page .mis-gauge-card.status-over { --mis-gauge-accent:#0f8585; --mis-gauge-soft:#ecfeff; }
    .mis-page .mis-gauge-card.status-none { --mis-gauge-accent:#98a2b3; --mis-gauge-soft:#f2f4f7; }

    .mis-page .mis-gauge-header {
        min-height: 54px !important;
        padding: 11px 14px 9px !important;
        border-bottom: 1px solid #edf1f5 !important;
    }

    .mis-page .mis-gauge-title {
        color: #172b49 !important;
        font-size: 11px !important;
        line-height: 1.25 !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-gauge-subtitle {
        margin-top: 3px !important;
        color: #8395ad !important;
        font-size: 8px !important;
        line-height: 1.35 !important;
    }

    .mis-page .mis-gauge-period {
        padding: 4px 7px !important;
        border: 1px solid #e2eaf5 !important;
        border-radius: 999px !important;
        background: #f7faff !important;
        color: #647995 !important;
        font-size: 7px !important;
        font-weight: 650 !important;
    }

    .mis-page .mis-gauge-body {
        display: grid !important;
        grid-template-columns: minmax(0, 1.15fr) minmax(145px, .85fr) !important;
        align-items: center !important;
        column-gap: 8px !important;
        row-gap: 5px !important;
        padding: 8px 13px 11px !important;
    }

    .mis-page .mis-gauge-stage {
        position: relative !important;
        width: min(100%, 285px) !important;
        height: 178px !important;
        margin: 0 auto !important;
    }

    .mis-page .mis-gauge-svg {
        display: block !important;
        width: 100% !important;
        height: 145px !important;
        overflow: visible !important;
    }

    .mis-page .mis-gauge-background,
    .mis-page .mis-gauge-progress {
        fill: none !important;
        stroke-linecap: round !important;
    }

    .mis-page .mis-gauge-background {
        stroke: #e9eef5 !important;
        stroke-width: 13 !important;
    }

    .mis-page .mis-gauge-progress {
        stroke: var(--mis-gauge-accent,#ef4444) !important;
        stroke-width: 13 !important;
        stroke-dashoffset: 0 !important;
        transition: stroke-dasharray .4s ease-out !important;
    }

    .mis-page .mis-gauge-endpoint {
        fill: #fff !important;
        stroke: #dce4ee !important;
        stroke-width: 1.5 !important;
    }

    .mis-page .mis-gauge-start {
        stroke: var(--mis-gauge-accent,#ef4444) !important;
        stroke-width: 2 !important;
    }

    .mis-page .mis-gauge-needle-line {
        display: block !important;
        stroke: #263b59 !important;
        stroke-width: 2.5 !important;
        stroke-linecap: round !important;
        vector-effect: non-scaling-stroke;
    }

    .mis-page .mis-gauge-needle-tail {
        display: none !important;
    }

    .mis-page .mis-gauge-center {
        display: block !important;
        fill: #fff !important;
        stroke: #263b59 !important;
        stroke-width: 2.3 !important;
        vector-effect: non-scaling-stroke;
    }

    .mis-page .mis-gauge-scale {
        fill: #8a9bb1 !important;
        font-size: 8px !important;
        font-weight: 500 !important;
    }

    .mis-page .mis-gauge-value {
        top: 136px !important;
        color: var(--mis-gauge-accent,#ef4444) !important;
        font-size: 22px !important;
        line-height: 1 !important;
        font-weight: 650 !important;
        letter-spacing: -.025em !important;
    }

    .mis-page .mis-gauge-value.muted {
        color: #98a2b3 !important;
        font-size: 21px !important;
    }

    .mis-page .mis-gauge-status {
        top: 160px !important;
        padding: 4px 8px !important;
        border-radius: 999px !important;
        background: var(--mis-gauge-soft,#f2f4f7) !important;
        color: var(--mis-gauge-accent,#647995) !important;
        font-size: 7px !important;
        line-height: 1.2 !important;
        font-weight: 700 !important;
        letter-spacing: .025em !important;
        text-transform: uppercase !important;
    }

    .mis-page .mis-gauge-status.none { background: #f2f4f7 !important; color: #667085 !important; }
    .mis-page .mis-gauge-status.red { background: #fef2f2 !important; color: #b91c1c !important; }
    .mis-page .mis-gauge-status.amber { background: #fffbeb !important; color: #b45309 !important; }
    .mis-page .mis-gauge-status.green { background: #ecfdf3 !important; color: #15803d !important; }
    .mis-page .mis-gauge-status.over { background: #ecfeff !important; color: #0f766e !important; }

    .mis-page .mis-gauge-stats {
        display: flex !important;
        flex-direction: column !important;
        gap: 7px !important;
        margin: 0 !important;
    }

    .mis-page .mis-gauge-stat {
        min-height: 53px !important;
        padding: 8px 10px !important;
        border: 1px solid #e2eaf5 !important;
        border-radius: 9px !important;
        background: #f8fbff !important;
    }

    .mis-page .mis-gauge-stat-label {
        margin-bottom: 3px !important;
        color: #71839d !important;
        font-size: 7px !important;
        font-weight: 700 !important;
        letter-spacing: .055em !important;
    }

    .mis-page .mis-gauge-stat-value {
        color: #172b49 !important;
        font-size: 15px !important;
        line-height: 1.1 !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-gauge-stat-note,
    .mis-page .mis-gauge-footnote {
        color: #8797ad !important;
        font-size: 7px !important;
        line-height: 1.35 !important;
    }

    .mis-page .mis-gauge-footnote {
        grid-column: 1 / -1 !important;
        margin-top: 0 !important;
        text-align: center !important;
    }

    /* The reference uses a clean gauge face without celebratory clutter. */
    .mis-page .mis-gauge-celebration {
        display: none !important;
    }

    /* Trend and team cards */
    .mis-page .mis-chart-grid,
    .mis-page .mis-lower-grid {
        gap: 14px !important;
        margin-bottom: 14px !important;
    }

    .mis-page .mis-chart-grid {
        grid-template-columns: minmax(0, 1.45fr) minmax(0, .85fr) !important;
    }

    .mis-page .mis-lower-grid {
        grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr) !important;
    }

    .mis-page .mis-card {
        overflow: hidden !important;
        border: 1px solid #e1e9f4 !important;
        border-radius: 14px !important;
        background: #fff !important;
        box-shadow: 0 5px 17px rgba(27,63,112,.045) !important;
    }

    .mis-page .mis-card-header {
        padding: 11px 14px !important;
        border-bottom: 1px solid #edf1f5 !important;
    }

    /* Soft blue-to-white title bands for Application Trend and Team Applications. */
    .mis-page .mis-chart-grid > .mis-card:first-child .mis-card-header,
    .mis-page .mis-chart-grid > .mis-card:nth-child(2) .mis-card-header {
        background: linear-gradient(105deg, #eaf2ff 0%, #f3f7ff 48%, #ffffff 100%) !important;
    }

    /* Academic Year Performance keeps a clean white heading. */
    .mis-page .mis-gauge-grid > .mis-gauge-card:nth-child(2) .mis-gauge-header {
        background: #fff !important;
    }

    .mis-page .mis-card-title {
        color: #172b49 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-card-caption {
        color: #8597af !important;
        font-size: 8px !important;
    }

    .mis-page .mis-card-action {
        font-size: 8px !important;
        font-weight: 650 !important;
    }

    .mis-page .mis-line-chart-wrap {
        padding: 9px 12px 10px !important;
    }

    .mis-page .mis-line-chart {
        height: 205px !important;
    }

    .mis-page .mis-chart-grid-line { stroke: #edf1f5 !important; }
    .mis-page .mis-chart-axis-text { fill: #8b9bb0 !important; font-size: 8px !important; }
    .mis-page .mis-line { stroke: #315efb !important; stroke-width: 2.2 !important; }

    .mis-page .mis-team-chart-wrap {
        padding: 12px 13px !important;
    }

    .mis-page .mis-team-chart {
        gap: 9px !important;
    }

    .mis-page .mis-team-chart-row {
        padding: 3px 2px !important;
    }

    .mis-page .mis-team-chart-top {
        margin-bottom: 5px !important;
    }

    .mis-page .mis-team-chart-name,
    .mis-page .mis-team-chart-value {
        font-size: 8px !important;
    }

    .mis-page .mis-team-chart-name {
        color: #405775 !important;
        font-weight: 650 !important;
        cursor: help !important;
    }

    .mis-page .mis-team-chart-value {
        color: #263b59 !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-team-track {
        height: 6px !important;
        background: #eef2f6 !important;
    }

    .mis-page .mis-team-fill {
        background: #315efb !important;
    }

    /* Operational table, top counsellors and action strip */
    .mis-page .mis-team-summary th {
        padding: 8px 10px !important;
        background: #f8faff !important;
        color: #8395ad !important;
        font-size: 7px !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-team-summary td {
        padding: 9px 10px !important;
        color: #536781 !important;
        font-size: 8px !important;
    }

    .mis-page .mis-team-name-main,
    .mis-page .mis-number {
        color: #172b49 !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-team-name-sub,
    .mis-page .mis-top-team {
        color: #8b9bb0 !important;
        font-size: 7px !important;
    }

    .mis-page .mis-entry-badge {
        min-height: 19px !important;
        padding: 0 7px !important;
        font-size: 7px !important;
    }

    .mis-page .mis-open-link {
        min-height: 23px !important;
        padding: 0 7px !important;
        font-size: 7px !important;
    }

    .mis-page .mis-top-row {
        padding: 8px 11px !important;
    }

    .mis-page .mis-rank {
        width: 23px !important;
        height: 23px !important;
        font-size: 7px !important;
    }

    .mis-page .mis-top-name {
        color: #172b49 !important;
        font-size: 8px !important;
        font-weight: 700 !important;
    }

    .mis-page .mis-top-count {
        color: #172b49 !important;
        font-size: 11px !important;
    }

    .mis-page .mis-action {
        padding: 12px 14px !important;
        border: 1px solid #e1e9f4 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 5px 16px rgba(27,63,112,.04) !important;
    }

    .mis-page .mis-action-copy strong {
        color: #172b49 !important;
        font-size: 10px !important;
    }

    .mis-page .mis-action-copy span {
        color: #8496ae !important;
        font-size: 8px !important;
    }

    /* Export modal keeps its existing behaviour, matching page styling. */
    .mis-modal-card {
        border-color: #e1e9f4 !important;
        border-radius: 14px !important;
    }

    .mis-modal-title {
        color: #172b49 !important;
        font-size: 14px !important;
    }

    .mis-modal-subtitle,
    .mis-export-help {
        color: #8395ad !important;
        font-size: 8px !important;
    }

    .mis-export-type {
        border-color: #e1e9f4 !important;
        border-radius: 8px !important;
    }

    .mis-export-type strong { font-size: 8px !important; }
    .mis-export-type span { font-size: 7px !important; }

    /* Responsive sizing */
    @media (max-width: 1200px) {
        .mis-page .mis-gauge-grid {
            grid-template-columns: 1fr !important;
        }
        .mis-page .mis-chart-grid,
        .mis-page .mis-lower-grid {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 900px) {
        .mis-page .mis-header {
            flex-direction: row !important;
            align-items: center !important;
        }
        .mis-page .mis-header-actions {
            width: auto !important;
            align-items: center !important;
            flex-direction: row !important;
        }
        .mis-page .mis-filter-form {
            grid-template-columns: 1fr 1fr !important;
        }
        .mis-page .mis-filter-form > .btn {
            width: 100% !important;
        }
    }

    @media (max-width: 680px) {
        .mis-page {
            padding: 4px 0 25px !important;
        }
        .mis-page .mis-header {
            align-items: flex-start !important;
            flex-direction: column !important;
            gap: 12px !important;
            padding: 17px 18px !important;
        }
        .mis-page .mis-title {
            font-size: 22px !important;
        }
        .mis-page .mis-header-actions {
            width: 100% !important;
            justify-content: space-between !important;
        }
        .mis-page .mis-filter-form,
        .mis-page .mis-kpis,
        .mis-page .mis-gauge-grid,
        .mis-page .mis-export-types,
        .mis-page .mis-export-fields {
            grid-template-columns: 1fr !important;
        }
        .mis-page .mis-gauge-body {
            grid-template-columns: 1fr !important;
        }
        .mis-page .mis-gauge-stage {
            width: min(100%, 285px) !important;
        }
        .mis-page .mis-gauge-stats {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }
        .mis-page .mis-action {
            align-items: stretch !important;
            flex-direction: column !important;
        }
        .mis-page .mis-action-buttons {
            align-items: stretch !important;
            flex-direction: column !important;
        }
        .mis-page .mis-action-buttons .btn {
            width: 100% !important;
        }
        .mis-modal {
            padding: 10px !important;
        }
    }



    /* =============================================================
       FINAL REFINEMENT — LIGHT TYPOGRAPHY + RAG GAUGE TREATMENT
       ============================================================= */

    /* Keep the hero clean: only the unboxed download action remains. */
    .mis-page .mis-header-actions {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-direction: row !important;
        gap: 0 !important;
        width: auto !important;
    }

    .mis-page .mis-download-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 7px !important;
        min-height: 34px !important;
        padding: 4px 2px 4px 8px !important;
        border: 0 !important;
        border-radius: 0 !important;
        outline: 0 !important;
        background: transparent !important;
        color: #fff !important;
        box-shadow: none !important;
        font: inherit !important;
        font-size: 10px !important;
        font-weight: 450 !important;
        line-height: 1.2 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        appearance: none !important;
        -webkit-appearance: none !important;
        transition: opacity .15s ease, transform .15s ease !important;
    }

    .mis-page .mis-download-link:hover {
        border: 0 !important;
        background: transparent !important;
        color: #fff !important;
        box-shadow: none !important;
        opacity: .82 !important;
        transform: translateY(-1px) !important;
    }

    .mis-page .mis-download-link:focus-visible {
        outline: 2px solid rgba(255,255,255,.8) !important;
        outline-offset: 4px !important;
        border-radius: 3px !important;
    }

    .mis-page .mis-download-icon {
        display: block !important;
        width: 16px !important;
        height: 16px !important;
        flex: 0 0 16px !important;
        fill: none !important;
        stroke: currentColor !important;
        stroke-width: 1.7 !important;
        stroke-linecap: round !important;
        stroke-linejoin: round !important;
    }

    /* Lighter type throughout the dashboard; retain hierarchy without heavy bold. */
    .mis-page .mis-title {
        font-weight: 450 !important;
        letter-spacing: -.02em !important;
    }

    .mis-page .mis-subtitle,
    .mis-page .mis-date-value,
    .mis-page .mis-scope-chip,
    .mis-page .mis-filter-field input,
    .mis-page .mis-filter-field select,
    .mis-page .mis-export-field input,
    .mis-page .mis-export-field select,
    .mis-page .mis-gauge-subtitle,
    .mis-page .mis-gauge-stat-note,
    .mis-page .mis-gauge-footnote,
    .mis-page .mis-card-caption,
    .mis-page .mis-kpi-meta,
    .mis-page .mis-action-copy span {
        font-weight: 400 !important;
    }

    .mis-page .mis-section-label,
    .mis-page .mis-filter-field label,
    .mis-page .mis-kpi-label,
    .mis-page .mis-gauge-period,
    .mis-page .mis-gauge-stat-label,
    .mis-page .mis-team-summary th,
    .mis-page .mis-entry-badge,
    .mis-page .mis-open-link {
        font-weight: 500 !important;
    }

    .mis-page .mis-kpi-value,
    .mis-page .mis-gauge-title,
    .mis-page .mis-gauge-stat-value,
    .mis-page .mis-card-title,
    .mis-page .mis-team-chart-name,
    .mis-page .mis-team-chart-value,
    .mis-page .mis-team-name-main,
    .mis-page .mis-number,
    .mis-page .mis-top-name,
    .mis-page .mis-action-copy strong {
        font-weight: 500 !important;
    }

    .mis-page .mis-filter-form .btn,
    .mis-page .mis-action .btn,
    .mis-page .mis-modal-foot .btn {
        font-weight: 500 !important;
    }

    /* RAG colours: red <60%, amber 60–89.9%, green 90–109.9%, teal >=110%. */
    .mis-page .mis-gauge-card.status-red {
        --mis-gauge-accent: #e94b4b;
        --mis-gauge-soft: #fde4e4;
        --mis-gauge-stat-soft: #fff5f5;
    }

    .mis-page .mis-gauge-card.status-amber {
        --mis-gauge-accent: #d9911c;
        --mis-gauge-soft: #ffedc9;
        --mis-gauge-stat-soft: #fffaf0;
    }

    .mis-page .mis-gauge-card.status-green {
        --mis-gauge-accent: #159b62;
        --mis-gauge-soft: #dff4e9;
        --mis-gauge-stat-soft: #f2fbf6;
    }

    .mis-page .mis-gauge-card.status-over {
        --mis-gauge-accent: #0e8585;
        --mis-gauge-soft: #d9f1ef;
        --mis-gauge-stat-soft: #f1fbfa;
    }

    .mis-page .mis-gauge-card.status-none {
        --mis-gauge-accent: #8998aa;
        --mis-gauge-soft: #e9eef4;
        --mis-gauge-stat-soft: #f7f9fc;
    }

    /* Keep the unfilled gauge track a consistent pale red (no fade to white).
       The achieved/progress arc still follows the card's live RAG colour. */
    .mis-page .mis-gauge-background {
        fill: none !important;
        stroke: #fde4e4 !important;
        stroke-width: 13 !important;
        stroke-linecap: round !important;
    }

    .mis-page .mis-gauge-background.monthly-gauge-track,
    .mis-page .mis-gauge-background.yearly-gauge-track {
        stroke: #fde4e4 !important;
    }

    .mis-page .mis-gauge-progress {
        fill: none !important;
        stroke: var(--mis-gauge-accent) !important;
        stroke-width: 13 !important;
        stroke-linecap: round !important;
        stroke-dashoffset: 0 !important;
        transition: stroke-dasharray .45s ease-out !important;
    }

    .mis-page .mis-gauge-start {
        fill: var(--mis-gauge-accent) !important;
        stroke: #fff !important;
        stroke-width: 1.7 !important;
    }

    .mis-page .mis-gauge-end {
        fill: #fff !important;
        stroke: #dfe6ef !important;
        stroke-width: 1.5 !important;
    }

    .mis-page .mis-gauge-needle-line {
        stroke: #263b59 !important;
        stroke-width: 2.4 !important;
        stroke-linecap: round !important;
    }

    .mis-page .mis-gauge-center {
        fill: #fff !important;
        stroke: #263b59 !important;
        stroke-width: 2.2 !important;
    }

    /* Move the achievement percentage lower, under the arc, and remove bold weight. */
    .mis-page .mis-gauge-stage {
        width: min(100%, 285px) !important;
        height: 207px !important;
        margin: 0 auto !important;
    }

    .mis-page .mis-gauge-svg {
        width: 100% !important;
        height: 145px !important;
        overflow: visible !important;
    }

    .mis-page .mis-gauge-value {
        top: 153px !important;
        color: var(--mis-gauge-accent) !important;
        font-size: 23px !important;
        line-height: 1.05 !important;
        font-weight: 400 !important;
        letter-spacing: -.015em !important;
    }

    .mis-page .mis-gauge-value.muted {
        color: #98a2b3 !important;
        font-size: 22px !important;
        font-weight: 400 !important;
    }

    .mis-page .mis-gauge-status {
        top: 181px !important;
        padding: 4px 9px !important;
        font-size: 7px !important;
        font-weight: 500 !important;
        letter-spacing: .02em !important;
    }

    .mis-page .mis-gauge-status.red {
        background: #fff0f0 !important;
        color: #c53d3d !important;
    }

    .mis-page .mis-gauge-status.amber {
        background: #fff6e5 !important;
        color: #a76a0b !important;
    }

    .mis-page .mis-gauge-status.green {
        background: #eaf8f0 !important;
        color: #117b4d !important;
    }

    .mis-page .mis-gauge-status.over {
        background: #e8f7f6 !important;
        color: #0b7373 !important;
    }

    .mis-page .mis-gauge-status.none {
        background: #f1f4f7 !important;
        color: #667589 !important;
    }

    /* Lightly shaded target/achieved stat cards, differentiated by meaning. */
    .mis-page .mis-gauge-stats {
        gap: 8px !important;
    }

    .mis-page .mis-gauge-stat {
        min-height: 58px !important;
        padding: 9px 11px !important;
        border: 1px solid #e4ebf4 !important;
        border-radius: 9px !important;
        box-shadow: 0 3px 10px rgba(36,68,112,.035) !important;
    }

    .mis-page .mis-gauge-stat:nth-child(1) {
        border-color: #e1eaf8 !important;
        background: linear-gradient(112deg, #edf4ff 0%, #f8fbff 58%, #fff 100%) !important;
    }

    .mis-page .mis-gauge-stat:nth-child(2) {
        border-color: #dcefe6 !important;
        background: linear-gradient(112deg, #eaf8f0 0%, #f7fcf9 58%, #fff 100%) !important;
    }

    .mis-page .mis-gauge-stat-label {
        color: #71839b !important;
        font-size: 7px !important;
        font-weight: 500 !important;
    }

    .mis-page .mis-gauge-stat-value {
        color: #203a5d !important;
        font-size: 16px !important;
        font-weight: 500 !important;
    }

    @media (max-width: 680px) {
        .mis-page .mis-header-actions {
            width: 100% !important;
            justify-content: flex-start !important;
        }

        .mis-page .mis-gauge-stage {
            height: 207px !important;
        }

        .mis-page .mis-gauge-value {
            top: 153px !important;
        }

        .mis-page .mis-gauge-status {
            top: 181px !important;
        }
    }


    /* Global weight reset prevents the UI from reading as overly bold. */
    .mis-page,
    .mis-page * {
        font-weight: 400 !important;
    }

    .mis-page .mis-title,
    .mis-page .mis-kpi-value,
    .mis-page .mis-gauge-title,
    .mis-page .mis-gauge-stat-value,
    .mis-page .mis-card-title,
    .mis-page .mis-section-label,
    .mis-page .mis-kpi-label,
    .mis-page .mis-filter-field label,
    .mis-page .mis-gauge-period,
    .mis-page .mis-gauge-stat-label,
    .mis-page .mis-team-name-main,
    .mis-page .mis-number,
    .mis-page .mis-download-link,
    .mis-page .mis-filter-form .btn,
    .mis-page .mis-action .btn,
    .mis-page .mis-modal-foot .btn {
        font-weight: 500 !important;
    }

    .mis-page .mis-gauge-value,
    .mis-page .mis-gauge-value.muted {
        font-weight: 400 !important;
    }



    /* =============================================================
       LOWER DASHBOARD — COMPACT BARS + TEAM COLOUR IDENTITIES
       ============================================================= */

    /* Compact blue gradient bar chart, inspired by the supplied reference. */
    .mis-page .mis-line-chart-wrap {
        padding: 8px 12px 9px !important;
    }

    .mis-page .mis-line-chart {
        height: 166px !important;
    }

    .mis-page .mis-application-bar {
        cursor: pointer;
        opacity: .96;
        transition: opacity .14s ease, filter .14s ease;
    }

    .mis-page .mis-application-bar:hover,
    .mis-page .mis-application-bar:focus {
        opacity: 1;
        filter: saturate(1.12) drop-shadow(0 2px 3px rgba(49,94,251,.16));
        outline: none;
    }

    .mis-page .mis-chart-grid-line {
        stroke: #eaf0f8 !important;
        stroke-width: 1 !important;
    }

    .mis-page .mis-chart-axis-text {
        fill: #8294ad !important;
        font-size: 8px !important;
        font-weight: 400 !important;
    }

    /* Team Applications: RAG strong fill over a matching pale track. */
    .mis-page .mis-team-chart-row {
        padding: 4px 5px !important;
        border-radius: 9px !important;
        transition: background .15s ease, transform .15s ease !important;
    }

    .mis-page .mis-team-chart-row:hover {
        background: var(--team-soft, #f3f7ff) !important;
        transform: translateX(1px);
    }

    .mis-page .mis-team-chart-row.rag-over {
        --rag-accent: #0f8585;
        --rag-track: #e2f4f3;
    }

    .mis-page .mis-team-chart-row.rag-green {
        --rag-accent: #159b62;
        --rag-track: #e4f4eb;
    }

    .mis-page .mis-team-chart-row.rag-amber {
        --rag-accent: #d9911c;
        --rag-track: #fff0d2;
    }

    .mis-page .mis-team-chart-row.rag-red {
        --rag-accent: #e34b4b;
        --rag-track: #fde7e7;
    }

    .mis-page .mis-team-chart-row.rag-none {
        --rag-accent: #94a3b8;
        --rag-track: #edf1f6;
    }

    .mis-page .mis-team-chart-top {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
        margin-bottom: 5px !important;
        gap: 8px !important;
    }

    .mis-page .mis-team-chart-value {
        flex: 0 0 auto !important;
        color: var(--rag-accent, #647995) !important;
        font-size: 8px !important;
        line-height: 1.2 !important;
        white-space: nowrap !important;
    }

    .mis-page .mis-team-chart-name {
        display: block !important;
        flex: 1 1 auto !important;
        min-width: 0;
        padding: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        color: var(--team-text, #405775) !important;
        font-weight: 500 !important;
    }

    .mis-page .mis-team-icon {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 21px !important;
        height: 21px !important;
        flex: 0 0 21px !important;
        border-radius: 7px !important;
        background: var(--team-accent, #3974c8) !important;
        color: #fff !important;
        box-shadow: 0 2px 5px rgba(25,65,125,.14) !important;
        font-size: 12px !important;
        line-height: 1 !important;
        font-weight: 600 !important;
    }

    .mis-page .mis-team-chart-value {
        color: var(--rag-accent, #647995) !important;
        font-weight: 500 !important;
    }

    .mis-page .mis-team-track {
        height: 7px !important;
        overflow: hidden !important;
        border-radius: 999px !important;
        background: var(--rag-track, #edf1f6) !important;
    }

    .mis-page .mis-team-fill {
        border-radius: 999px !important;
        background: var(--rag-accent, #94a3b8) !important;
        transition: width .4s ease, background .2s ease !important;
    }

    /* Soft blue heading band on Team Summary and Top Counsellors. */
    .mis-page .mis-lower-grid > .mis-card > .mis-card-header {
        background: linear-gradient(105deg, #e8f1ff 0%, #f1f7ff 48%, #ffffff 100%) !important;
        border-bottom: 1px solid #e5edf8 !important;
    }

    .mis-page .mis-lower-grid > .mis-card > .mis-card-header .mis-card-title {
        color: #315b9b !important;
        font-weight: 500 !important;
    }

    /* Team Summary identity: a matching coloured icon and a wash that blends to white. */
    .mis-page .mis-team-summary-link {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        min-height: 35px;
        padding: 4px 7px !important;
        border-radius: 8px !important;
        background: linear-gradient(100deg, var(--team-soft, #eef5ff) 0%, #ffffff 96%) !important;
        border-left: 2px solid var(--team-accent, #3974c8) !important;
    }

    .mis-page .mis-team-copy {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        min-width: 0;
        gap: 2px;
    }

    .mis-page .mis-team-name-main {
        color: var(--team-text, #315b91) !important;
        font-weight: 500 !important;
        line-height: 1.25 !important;
    }

    .mis-page .mis-team-name-sub {
        color: #8798ad !important;
        font-weight: 400 !important;
    }

    /* Top Counsellors: counsellor name uses the identity shade of their team. */
    .mis-page .mis-top-person {
        min-width: 0;
    }

    .mis-page .mis-top-name {
        display: block !important;
        width: fit-content;
        max-width: 100%;
        overflow: hidden;
        padding: 3px 7px !important;
        border-left: 2px solid var(--team-accent, #3974c8) !important;
        border-radius: 5px !important;
        background: linear-gradient(95deg, var(--team-soft, #eef5ff) 0%, #ffffff 100%) !important;
        color: var(--team-text, #315b91) !important;
        font-size: 8px !important;
        font-weight: 500 !important;
        line-height: 1.3 !important;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mis-page .mis-top-team {
        margin: 3px 0 0 8px !important;
        color: #8798ad !important;
        font-weight: 400 !important;
    }

    @media (max-width: 680px) {
        .mis-page .mis-line-chart {
            height: 155px !important;
        }

        .mis-page .mis-team-summary-link {
            padding: 4px 5px !important;
        }
    }


    /* Latest chart layout refinements */
    .mis-page .mis-chart-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        column-gap: 10px !important;
        row-gap: 10px !important;
    }

    /* Keep team labels clean after removing the decorative team badges
       from the Team Applications panel. */
    .mis-page .mis-team-chart-name {
        display: block !important;
        padding: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        color: var(--team-text, #405775) !important;
        font-weight: 500 !important;
    }

    /* Three-second target-achievement toast. */
    .mis-team-achievement-toast[hidden] {
        display: none !important;
    }

    .mis-team-achievement-toast {
        position: fixed;
        z-index: 2200;
        top: 22px;
        left: 50%;
        display: flex;
        align-items: center;
        gap: 12px;
        width: min(420px, calc(100vw - 28px));
        padding: 13px 17px;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 14px;
        background: linear-gradient(112deg, #17355e 0%, #2455a5 62%, #315efb 100%);
        color: #fff;
        box-shadow: 0 14px 34px rgba(23,53,94,.25);
        opacity: 0;
        pointer-events: none;
        transform: translate(-50%, -14px);
        transition: opacity .22s ease, transform .22s ease;
    }

    .mis-team-achievement-toast.show {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    .mis-achievement-party {
        flex: 0 0 auto;
        font-size: 31px;
        line-height: 1;
        transform-origin: 50% 80%;
        animation: misPartyPop .7s ease-in-out infinite alternate;
    }

    .mis-achievement-copy {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: 3px;
    }

    .mis-achievement-copy strong {
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
    }

    .mis-achievement-copy span {
        color: #e8f0ff;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.35;
    }

    .mis-achievement-confetti {
        position: absolute;
        left: 72px;
        top: 50%;
        width: 6px;
        height: 10px;
        border-radius: 2px;
        background: var(--confetti-color, #ffe18a);
        opacity: 0;
        pointer-events: none;
        animation: misConfettiBurst 1.05s ease-out infinite;
    }

    .mis-achievement-confetti:nth-of-type(2)  { --dx:-38px; --dy:-30px; --confetti-color:#ffe18a; animation-delay:.02s; }
    .mis-achievement-confetti:nth-of-type(3)  { --dx:-20px; --dy:-46px; --confetti-color:#b9f2d1; animation-delay:.10s; }
    .mis-achievement-confetti:nth-of-type(4)  { --dx:  2px; --dy:-40px; --confetti-color:#ffd0e1; animation-delay:.16s; }
    .mis-achievement-confetti:nth-of-type(5)  { --dx: 22px; --dy:-30px; --confetti-color:#9ed0ff; animation-delay:.06s; }
    .mis-achievement-confetti:nth-of-type(6)  { --dx: 42px; --dy:-12px; --confetti-color:#ffe18a; animation-delay:.22s; }
    .mis-achievement-confetti:nth-of-type(7)  { --dx: 35px; --dy: 18px; --confetti-color:#b9f2d1; animation-delay:.12s; }
    .mis-achievement-confetti:nth-of-type(8)  { --dx: 12px; --dy: 35px; --confetti-color:#ffd0e1; animation-delay:.28s; }
    .mis-achievement-confetti:nth-of-type(9)  { --dx:-14px; --dy: 38px; --confetti-color:#9ed0ff; animation-delay:.18s; }
    .mis-achievement-confetti:nth-of-type(10) { --dx:-38px; --dy: 20px; --confetti-color:#ffe18a; animation-delay:.24s; }
    .mis-achievement-confetti:nth-of-type(11) { --dx:-54px; --dy: -2px; --confetti-color:#b9f2d1; animation-delay:.08s; }
    .mis-achievement-confetti:nth-of-type(12) { --dx: 55px; --dy:-38px; --confetti-color:#ffd0e1; animation-delay:.30s; }
    .mis-achievement-confetti:nth-of-type(13) { --dx: 58px; --dy: 34px; --confetti-color:#9ed0ff; animation-delay:.14s; }

    @keyframes misPartyPop {
        from { transform: rotate(-8deg) scale(.96); }
        to { transform: rotate(8deg) scale(1.06); }
    }

    @keyframes misConfettiBurst {
        0% { opacity: 0; transform: translate(0, 0) rotate(0) scale(.65); }
        18% { opacity: 1; }
        100% {
            opacity: 0;
            transform: translate(var(--dx, 0), var(--dy, -24px)) rotate(190deg) scale(1);
        }
    }

    @media (max-width: 900px) {
        .mis-page .mis-chart-grid {
            grid-template-columns: 1fr !important;
        }
    }



    /* =============================================================
       TEAM SUMMARY + TOP COUNSELLORS — CLEAN IDENTITY STYLE
       Keep team identity colours as small accents; remove broad washes,
       heavy colour blocks and boxed counsellor-name treatments.
       ============================================================= */

    .mis-page .mis-team-summary tbody tr {
        transition: background-color .16s ease !important;
    }

    .mis-page .mis-team-summary tbody tr:hover td {
        background: #f8fbff !important;
    }

    .mis-page .mis-team-summary-link {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        min-height: 40px !important;
        padding: 4px 5px !important;
        border: 0 !important;
        border-radius: 8px !important;
        background: transparent !important;
        box-shadow: none !important;
        transition: background-color .16s ease !important;
    }

    .mis-page .mis-team-summary-link:hover {
        background: #f5f8fd !important;
    }

    .mis-page .mis-team-icon {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 25px !important;
        height: 25px !important;
        flex: 0 0 25px !important;
        border: 1px solid var(--team-accent, #3974c8) !important;
        border-radius: 50% !important;
        background: var(--team-soft, #eef5ff) !important;
        color: var(--team-accent, #3974c8) !important;
        box-shadow: none !important;
        font-size: 12px !important;
        line-height: 1 !important;
        font-weight: 500 !important;
    }

    .mis-page .mis-team-copy {
        gap: 2px !important;
    }

    .mis-page .mis-team-name-main {
        color: #203650 !important;
        font-size: 8.5px !important;
        font-weight: 500 !important;
        line-height: 1.3 !important;
    }

    .mis-page .mis-team-name-sub {
        margin-top: 1px !important;
        color: #91a0b3 !important;
        font-size: 7px !important;
        font-weight: 400 !important;
    }

    .mis-page .mis-top-row {
        padding: 8px 12px !important;
        transition: background-color .16s ease !important;
    }

    .mis-page .mis-top-row:hover {
        background: #f8fbff !important;
    }

    .mis-page .mis-top-person {
        min-width: 0 !important;
    }

    .mis-page .mis-top-name {
        display: flex !important;
        align-items: center !important;
        gap: 7px !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        color: #203650 !important;
        font-size: 8.5px !important;
        font-weight: 500 !important;
        line-height: 1.35 !important;
        text-overflow: ellipsis !important;
        white-space: nowrap !important;
    }

    .mis-page .mis-top-name::before {
        content: "";
        display: inline-block;
        width: 6px;
        height: 6px;
        flex: 0 0 6px;
        border-radius: 50%;
        background: var(--team-accent, #3974c8);
        box-shadow: 0 0 0 3px var(--team-soft, #eef5ff);
    }

    .mis-page .mis-top-team {
        margin: 3px 0 0 13px !important;
        color: #91a0b3 !important;
        font-size: 7px !important;
        font-weight: 400 !important;
    }

    .mis-page .mis-rank {
        border: 1px solid #edf1f6 !important;
        background: #f7f9fc !important;
        color: #718096 !important;
        font-weight: 400 !important;
    }

    .mis-page .mis-top-count {
        color: #203650 !important;
        font-weight: 500 !important;
    }

    .mis-page .mis-top-arrow {
        color: #a0aec0 !important;
    }

    @media (max-width: 680px) {
        .mis-page .mis-team-summary-link {
            gap: 8px !important;
            padding: 4px 3px !important;
        }

        .mis-page .mis-top-row {
            padding: 8px 9px !important;
        }
    }



    /* =============================================================
       SUBTLE TEAM IDENTITY WASH — COLOUR THAT FADES INTO WHITE
       Keep the clean layout, add only a soft team-colour tint.
       ============================================================= */

    .mis-page .mis-team-summary-link {
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 62%, #ffffff) 0%,
            rgba(255, 255, 255, .98) 72%,
            #ffffff 100%
        ) !important;
        border: 0 !important;
        border-left: 0 !important;
        box-shadow: none !important;
    }

    .mis-page .mis-team-summary-link:hover {
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 78%, #ffffff) 0%,
            #ffffff 88%,
            #ffffff 100%
        ) !important;
    }

    .mis-page .mis-team-icon {
        background: linear-gradient(
            145deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 82%, #ffffff) 0%,
            #ffffff 100%
        ) !important;
        border-color: color-mix(in srgb, var(--team-accent, #3974c8) 38%, #ffffff) !important;
        color: var(--team-accent, #3974c8) !important;
    }

    .mis-page .mis-top-person {
        padding: 3px 7px !important;
        border-radius: 7px !important;
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 62%, #ffffff) 0%,
            rgba(255, 255, 255, .98) 72%,
            #ffffff 100%
        ) !important;
    }

    .mis-page .mis-top-name {
        background: transparent !important;
        color: #203650 !important;
        padding: 0 !important;
    }

    .mis-page .mis-top-name::before {
        box-shadow: 0 0 0 2px color-mix(in srgb, var(--team-soft, #eef5ff) 78%, #ffffff) !important;
    }

    .mis-page .mis-top-team {
        margin-left: 13px !important;
    }



    /* =============================================================
       FULL-WIDTH TEAM COLOUR WASHES
       The gradient belongs to the complete row, not just the name.
       ============================================================= */

    /* Team Summary: carry each team's pastel shade across every cell. */
    .mis-page .mis-team-summary tbody tr {
        background: linear-gradient(
            100deg,
            var(--team-soft, #eef5ff) 0%,
            rgba(255, 255, 255, .94) 66%,
            #ffffff 100%
        ) !important;
        transition: background .16s ease !important;
    }

    .mis-page .mis-team-summary tbody tr > td {
        background: transparent !important;
    }

    .mis-page .mis-team-summary tbody tr:hover {
        background: linear-gradient(
            100deg,
            var(--team-soft, #eef5ff) 0%,
            rgba(255, 255, 255, .88) 72%,
            #ffffff 100%
        ) !important;
    }

    .mis-page .mis-team-summary tbody tr:hover > td {
        background: transparent !important;
    }

    /* Keep the first-column link clear so the row gradient shows through. */
    .mis-page .mis-team-summary-link,
    .mis-page .mis-team-summary-link:hover {
        background: transparent !important;
        box-shadow: none !important;
    }

    /* Top Counsellors: one continuous team-colour wash across each row.
       Start the gradient at the left edge so no vertical gutter/strip forms
       beside the ranking badges. The rank badges remain individually white. */
    .mis-page .mis-top-row {
        width: 100% !important;
        box-sizing: border-box !important;
        border-radius: 8px !important;
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 72%, #ffffff) 0%,
            rgba(255, 255, 255, .96) 62%,
            #ffffff 100%
        ) !important;
        transition: background .16s ease !important;
    }

    .mis-page .mis-top-row:hover {
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 84%, #ffffff) 0%,
            rgba(255, 255, 255, .92) 68%,
            #ffffff 100%
        ) !important;
    }

    .mis-page .mis-rank {
        background: rgba(255, 255, 255, .88) !important;
        border-color: #e8eef6 !important;
    }

    .mis-page .mis-top-person {
        padding: 0 !important;
        background: transparent !important;
    }

    .mis-page .mis-top-name {
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
    }



    /* =============================================================
       TOP COUNSELLORS — TEAM-TINTED RANK BADGES AND ROW CORNERS
       Remove the decorative dots; use team colour on the rank chip
       and let the left corner of each row carry the same soft wash.
       ============================================================= */
    .mis-page .mis-top-name::before {
        content: none !important;
        display: none !important;
    }

    .mis-page .mis-top-name {
        display: block !important;
        width: auto !important;
        max-width: 100% !important;
        gap: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
    }

    .mis-page .mis-top-team {
        margin: 2px 0 0 !important;
    }

    .mis-page .mis-rank {
        position: relative !important;
        z-index: 1 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: linear-gradient(
            145deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 92%, #ffffff) 0%,
            color-mix(in srgb, var(--team-accent, #3974c8) 10%, #ffffff) 100%
        ) !important;
        border: 1px solid color-mix(in srgb, var(--team-accent, #3974c8) 34%, #ffffff) !important;
        color: var(--team-text, #315b91) !important;
        border-radius: 7px !important;
        box-shadow: 0 1px 3px rgba(35, 65, 105, .06) !important;
    }

    .mis-page .mis-top-row {
        border-radius: 9px !important;
        overflow: hidden !important;
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 86%, #ffffff) 0%,
            color-mix(in srgb, var(--team-soft, #eef5ff) 42%, #ffffff) 34%,
            rgba(255, 255, 255, .97) 72%,
            #ffffff 100%
        ) !important;
        border-bottom-color: #edf1f6 !important;
    }

    .mis-page .mis-top-row:hover {
        background: linear-gradient(
            100deg,
            color-mix(in srgb, var(--team-soft, #eef5ff) 96%, #ffffff) 0%,
            color-mix(in srgb, var(--team-soft, #eef5ff) 48%, #ffffff) 38%,
            #ffffff 100%
        ) !important;
    }



    /* APPLICATION RULES HEADER ALIGNMENT — match Super Admin and QA */
    .mis-page .mis-header-actions {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 12px !important;
        flex: 0 0 auto !important;
    }

    .mis-page .mis-header-actions .application-rules-shortcut {
        flex: 0 0 auto;
    }

    @media (max-width: 680px) {
        .mis-page .mis-header-actions {
            width: auto !important;
            max-width: 100% !important;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-end !important;
            flex-wrap: wrap !important;
        }
    }

</style>
@endpush

@section('content')

@php
    // Always render the complete seven-day window ending on the selected date.
    // Dates without a saved daily application row are represented as zero rather
    // than being omitted from the chart.
    $recentRowsByDate = $recentDailyTotals->keyBy(function ($row) {
        return \Carbon\Carbon::parse($row->application_date)->toDateString();
    });

    $chartEndDate = \Carbon\Carbon::parse($selectedDate)->startOfDay();
    $chartStartDate = $chartEndDate->copy()->subDays(6);

    $recentChart = collect(range(0, 6))
        ->map(function ($offset) use ($recentRowsByDate, $chartStartDate) {
            $day = $chartStartDate->copy()->addDays($offset);
            $row = $recentRowsByDate->get($day->toDateString());

            return [
                'date' => $day->format('d M'),
                'full_date' => $day->format('d M Y'),
                'value' => (int) ($row->total ?? 0),
            ];
        })
        ->values();

    $teamChart = $teamAcademicYearSummary
        ->map(function ($row) {
            return [
                'id' => (int) ($row['team_id'] ?? 0),
                'name' => $row['team_name'],
                'value' => (int) $row['application_total'],
            ];
        })
        ->values();

    $maxTeamApplications = max(1, $teamChart->max('value') ?? 0);

    // Load the actual academic-year team targets. The popup below is shown
    // only when a team's adjusted academic-year achievement meets its
    // configured season_team target; it does not infer a target from rank.
    $teamAnnualTargets = collect();
    $teamIdsForAnnualTargets = [];
    if ($academicYear && $teamChart->isNotEmpty()) {
        $teamIdsForAnnualTargets = $teamChart
            ->pluck('id')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($teamIdsForAnnualTargets !== []) {
            $teamAnnualTargets = \App\Models\PerformanceTarget::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('target_scope', 'season_team')
                ->whereNull('counsellor_id')
                ->whereNull('target_month')
                ->whereIn('team_id', $teamIdsForAnnualTargets)
                ->selectRaw('team_id, SUM(target) as target_total')
                ->groupBy('team_id')
                ->pluck('target_total', 'team_id');
        }
    }

    // Optional month-to-date team metrics for the monthly congratulations popup.
    // This is wrapped defensively: a missing optional table/column must not take
    // the entire dashboard offline. The dashboard itself continues to render.
    $teamMonthlyMetrics = collect();
    $teamMonthStart = \Carbon\Carbon::parse($selectedDate)->startOfMonth();
    $teamMonthEnd = \Carbon\Carbon::parse($selectedDate)->endOfDay();
    $teamMonthKey = $teamMonthStart->format('Y-m');
    $teamMonthStartDate = $teamMonthStart->toDateString();
    $teamMonthEndDate = $teamMonthEnd->toDateString();
    $teamMonthCutoff = $teamMonthEnd->toDateTimeString();

    try {
        if ($academicYear && !empty($teamIdsForAnnualTargets)) {
            $teamMonthlyTargets = \App\Models\PerformanceTarget::query()
                ->where('academic_year_id', $academicYear->id)
                ->where('target_scope', 'monthly_counsellor')
                ->where('target_month', $teamMonthKey)
                ->whereIn('team_id', $teamIdsForAnnualTargets)
                ->selectRaw('team_id, SUM(target) as target_total')
                ->groupBy('team_id')
                ->pluck('target_total', 'team_id');

            $teamMonthlyAchievements = \App\Models\DailyApplicationCount::query()
                ->whereBetween('application_date', [$teamMonthStartDate, $teamMonthEndDate])
                ->whereIn('team_id', $teamIdsForAnnualTargets)
                ->selectRaw('team_id, SUM(application_count) as achievement_total')
                ->groupBy('team_id')
                ->pluck('achievement_total', 'team_id');

            // Keep the same release/allocation treatment and as-of cutoff as the MIS controller.
            $loadTeamMonthlyAdjustments = function ($balanceType) use (
                $teamIdsForAnnualTargets,
                $teamMonthStartDate,
                $teamMonthCutoff
            ) {
                $released = \Illuminate\Support\Facades\DB::table('counsellor_unassigned_balances as b')
                    ->where('b.balance_type', $balanceType)
                    ->whereBetween('b.period_month', [$teamMonthStartDate, $teamMonthStartDate])
                    ->where('b.created_at', '<=', $teamMonthCutoff)
                    ->whereIn('b.source_team_id', $teamIdsForAnnualTargets)
                    ->selectRaw('b.source_team_id as team_id, SUM(b.released_amount) as total')
                    ->groupBy('b.source_team_id')
                    ->pluck('total', 'team_id')
                    ->map(function ($amount) { return (int) $amount; });

                $allocated = \Illuminate\Support\Facades\DB::table('counsellor_unassigned_allocations as a')
                    ->join('counsellor_unassigned_balances as b', 'b.id', '=', 'a.balance_id')
                    ->where('b.balance_type', $balanceType)
                    ->whereBetween('b.period_month', [$teamMonthStartDate, $teamMonthStartDate])
                    ->where('b.created_at', '<=', $teamMonthCutoff)
                    ->where('a.created_at', '<=', $teamMonthCutoff)
                    ->whereIn('a.destination_team_id', $teamIdsForAnnualTargets)
                    ->selectRaw('a.destination_team_id as team_id, SUM(a.amount) as total')
                    ->groupBy('a.destination_team_id')
                    ->pluck('total', 'team_id')
                    ->map(function ($amount) { return (int) $amount; });

                return ['released' => $released, 'allocated' => $allocated];
            };

            $monthlyTargetAdjustments = $loadTeamMonthlyAdjustments('target');
            $monthlyAchievementAdjustments = $loadTeamMonthlyAdjustments('achievement');

            foreach ($teamIdsForAnnualTargets as $teamId) {
                $baseTarget = (int) (
                    $teamMonthlyTargets->get($teamId)
                    ?? $teamMonthlyTargets->get((string) $teamId)
                    ?? 0
                );
                $baseAchievement = (int) (
                    $teamMonthlyAchievements->get($teamId)
                    ?? $teamMonthlyAchievements->get((string) $teamId)
                    ?? 0
                );

                $monthlyTargetForTeam = max(
                    0,
                    $baseTarget
                        - (int) $monthlyTargetAdjustments['released']->get($teamId, 0)
                        + (int) $monthlyTargetAdjustments['allocated']->get($teamId, 0)
                );
                $monthlyAchievementForTeam = max(
                    0,
                    $baseAchievement
                        - (int) $monthlyAchievementAdjustments['released']->get($teamId, 0)
                        + (int) $monthlyAchievementAdjustments['allocated']->get($teamId, 0)
                );

                $teamMonthlyMetrics->put($teamId, [
                    'target' => $monthlyTargetForTeam,
                    'achieved' => $monthlyAchievementForTeam,
                    'target_achieved' => $monthlyTargetForTeam > 0
                        && $monthlyAchievementForTeam >= $monthlyTargetForTeam,
                ]);
            }
        }
    } catch (\Throwable $monthlyMetricsError) {
        // Leave the optional popup disabled if monthly team metrics cannot be loaded.
        $teamMonthlyMetrics = collect();
    }

    // Stable team identity colours reused in the chart, summary and counsellor list.
    $teamPalette = [
        'engineering' => ['accent' => '#2563eb', 'soft' => '#edf4ff', 'text' => '#214f9b'],
        'law' => ['accent' => '#7c3aed', 'soft' => '#f4efff', 'text' => '#6031ae'],
        'management' => ['accent' => '#0f8b83', 'soft' => '#eaf8f7', 'text' => '#176c68'],
        'inbound' => ['accent' => '#d97706', 'soft' => '#fff5e7', 'text' => '#a85d0a'],
        'media & liberal arts' => ['accent' => '#4f46e5', 'soft' => '#efefff', 'text' => '#4039ad'],
        'design' => ['accent' => '#db2777', 'soft' => '#fff0f6', 'text' => '#ac1d5d'],
        'default' => ['accent' => '#3974c8', 'soft' => '#eef5ff', 'text' => '#315b91'],
    ];

    // Team Applications uses actual academic-year target attainment for RAG.

    $selectedTeamName = 'All Accessible Teams';
    if ($selectedTeamId) {
        $selectedTeamName = optional($teams->firstWhere('id', $selectedTeamId))->name ?? 'Selected Team';
    }
@endphp

<div class="mis-page">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="mis-header">
        <div class="mis-header-left">
            <div class="mis-eyebrow">MIS Operations</div>
            <h1 class="mis-title">MIS Executive Dashboard</h1>
            <p class="mis-subtitle">
                Daily application monitoring, target health and operational entry control.
            </p>
        </div>

        <div class="mis-header-actions">
            @include('application-rules.partials.shortcut', ['appearance' => 'dark'])
            <button
                type="button"
                class="mis-download-link"
                id="openMisExport"
                aria-label="Open Excel report download options"
                title="Download Excel"
            >
                <svg class="mis-download-icon" viewBox="0 0 16 16" aria-hidden="true" focusable="false">
                    <path d="M8 2.2v8.1M4.9 7.2 8 10.4l3.1-3.2M3 12.3v1.5h10v-1.5" />
                </svg>
                <span>Download Excel</span>
            </button>
        </div>
    </div>

    {{-- =====================================================
         FILTERS
    ====================================================== --}}

    <div class="mis-filter-card">
        <div class="mis-filter-topline">
            <span class="mis-section-label">Dashboard Filters</span>
            <span class="mis-scope-chip">Scope: {{ $selectedTeamName }}</span>
        </div>

        <form
            method="GET"
            action="{{ route('dashboard.mis') }}"
            class="mis-filter-form"
            id="misDashboardFilter"
        >
            <div class="mis-filter-field">
                <label for="mis-date">Date</label>
                <input
                    id="mis-date"
                    type="date"
                    name="date"
                    value="{{ $selectedDate }}"
                    required
                >
            </div>

            <div class="mis-filter-field">
                <label for="mis-team">CC Team</label>
                <select id="mis-team" name="team_id">
                    <option value="">All Accessible Teams</option>
                    @foreach($teams as $team)
                        <option
                            value="{{ $team->id }}"
                            @selected($selectedTeamId === $team->id)
                        >
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">View Dashboard</button>

            <button
                type="button"
                class="btn btn-secondary"
                id="misTodayBtn"
            >
                Today
            </button>
        </form>
    </div>

    {{-- =====================================================
         KPI CARDS
    ====================================================== --}}

    <div class="mis-kpis">
        <a
            class="mis-kpi"
            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $selectedTeamId]) }}"
        >
            <div class="mis-kpi-head">
                <div class="mis-kpi-label">Applications Today</div>
                <div class="mis-kpi-arrow">↗</div>
            </div>
            <div class="mis-kpi-value">{{ number_format($dailyTotal) }}</div>
            <div class="mis-kpi-meta">Includes assigned and separately recorded unassigned daily applications.</div>
        </a>

        <a
            class="mis-kpi"
            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $selectedTeamId]) }}"
        >
            <div class="mis-kpi-head">
                <div class="mis-kpi-label">Active Counsellors</div>
                <div class="mis-kpi-arrow">↗</div>
            </div>
            <div class="mis-kpi-value">{{ number_format($counsellorCount) }}</div>
            <div class="mis-kpi-meta">Current active roster in the selected operational scope.</div>
        </a>

        <a
            class="mis-kpi success"
            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $selectedTeamId]) }}"
        >
            <div class="mis-kpi-head">
                <div class="mis-kpi-label">Data Entered</div>
                <div class="mis-kpi-arrow">↗</div>
            </div>
            <div class="mis-kpi-value">{{ number_format($enteredCount) }}</div>
            <div class="mis-kpi-meta">Counsellors with a saved entry for the selected date.</div>
        </a>

        <a
            class="mis-kpi {{ $pendingCount > 0 ? 'warning' : 'success' }}"
            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $selectedTeamId]) }}"
        >
            <div class="mis-kpi-head">
                <div class="mis-kpi-label">Pending Entry</div>
                <div class="mis-kpi-arrow">↗</div>
            </div>
            <div class="mis-kpi-value">{{ number_format($pendingCount) }}</div>
            <div class="mis-kpi-meta">Counsellors still awaiting daily application entry.</div>
        </a>
    </div>

    {{-- =====================================================
         PERFORMANCE SPEEDOMETERS
    ====================================================== --}}

    <div class="mis-gauge-grid">

        @php
            if (!$monthlyTargetConfigured) {
                $monthlyGaugeClass = 'none';
                $monthlyStatus = 'Target Not Configured';
                $monthlyGaugePercentForNeedle = 0;
            } elseif ($monthlyAchievementPercentage >= 110) {
                $monthlyGaugeClass = 'over';
                $monthlyStatus = 'Over Target';
                $monthlyGaugePercentForNeedle = min(120, max(0, $monthlyAchievementPercentage));
            } elseif ($monthlyAchievementPercentage >= 90) {
                $monthlyGaugeClass = 'green';
                $monthlyStatus = 'Target Achieved';
                $monthlyGaugePercentForNeedle = min(120, max(0, $monthlyAchievementPercentage));
            } elseif ($monthlyAchievementPercentage >= 60) {
                $monthlyGaugeClass = 'amber';
                $monthlyStatus = 'Approaching Target';
                $monthlyGaugePercentForNeedle = min(120, max(0, $monthlyAchievementPercentage));
            } else {
                $monthlyGaugeClass = 'red';
                $monthlyStatus = 'Behind Target';
                $monthlyGaugePercentForNeedle = min(120, max(0, $monthlyAchievementPercentage));
            }
        @endphp

        <div class="mis-gauge-card status-{{ $monthlyGaugeClass }}">
            <div class="mis-gauge-header">
                <div>
                    <h2 class="mis-gauge-title">Monthly Performance</h2>
                    <div class="mis-gauge-subtitle">Cumulative achievement against current month target</div>
                </div>
                <span class="mis-gauge-period">
                    {{ \Carbon\Carbon::parse($selectedDate)->format('F Y') }}
                </span>
            </div>

            <div class="mis-gauge-body">
                <div class="mis-gauge-stage">
                    <svg
                        class="mis-gauge-svg"
                        viewBox="0 0 420 220"
                        role="img"
                        aria-label="Monthly performance gauge"
                    >
                        <defs>
                            <linearGradient id="monthlyGaugeTrackGradient" x1="55" y1="0" x2="365" y2="0" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="var(--mis-gauge-soft)" />
                                <stop offset="100%" stop-color="#ffffff" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M 55 184 A 155 155 0 0 1 365 184"
                            class="mis-gauge-background monthly-gauge-track"
                        />
                        <path
                            d="M 55 184 A 155 155 0 0 1 365 184"
                            pathLength="100"
                            stroke-dasharray="{{ $monthlyTargetConfigured ? min(max((float) $monthlyGaugePercentForNeedle, 0), 100) : 0 }} 100"
                            class="mis-gauge-progress"
                        />
                        <circle cx="55" cy="184" r="4.5" class="mis-gauge-endpoint mis-gauge-start" />
                        <circle cx="365" cy="184" r="4.5" class="mis-gauge-endpoint mis-gauge-end" />

                        <g id="monthlyGaugeNeedle" transform="rotate({{ -90 + (min(max((float) $monthlyGaugePercentForNeedle, 0), 100) * 1.8) }} 210 184)">
                            <line x1="210" y1="184" x2="210" y2="82" class="mis-gauge-needle-line" />
                            <circle cx="210" cy="184" r="5.5" class="mis-gauge-center" />
                        </g>

                        <text x="51" y="202" class="mis-gauge-scale">0</text>
                        <text x="369" y="202" text-anchor="end" class="mis-gauge-scale">100%</text>
                    </svg>

                    <div class="mis-gauge-value {{ !$monthlyTargetConfigured ? 'muted' : '' }}">
                        {{ $monthlyTargetConfigured ? number_format($monthlyAchievementPercentage, 1) . '%' : '—' }}
                    </div>

                    <div class="mis-gauge-status {{ $monthlyGaugeClass }}">
                        {{ $monthlyStatus }}
                    </div>

                    @if($monthlyTargetConfigured && $monthlyAchievementPercentage >= 90)
                        <div class="mis-gauge-celebration active" aria-hidden="true">
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                        </div>
                    @endif
                </div>

                <div class="mis-gauge-stats">
                    <div class="mis-gauge-stat">
                        <div class="mis-gauge-stat-label">Month Target</div>
                        <div class="mis-gauge-stat-value">{{ number_format($monthlyTarget) }}</div>
                        <div class="mis-gauge-stat-note">Current month target</div>
                    </div>
                    <div class="mis-gauge-stat">
                        <div class="mis-gauge-stat-label">Month Achieved</div>
                        <div class="mis-gauge-stat-value">{{ number_format($monthlyAchieved) }}</div>
                        <div class="mis-gauge-stat-note">Applications recorded</div>
                    </div>
                </div>

                @if($monthlyTargetConfigured)
                    <div class="mis-gauge-footnote">
                        {{ number_format($monthlyAchieved) }} of {{ number_format($monthlyTarget) }} applications achieved through {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}.
                    </div>
                @else
                    <div class="mis-gauge-footnote">Monthly target has not been configured.</div>
                @endif
            </div>
        </div>

        @php
            if (!$yearlyTargetConfigured) {
                $yearlyGaugeClass = 'none';
                $yearlyStatus = 'Target Not Configured';
                $yearlyGaugePercentForNeedle = 0;
            } elseif ($yearlyAchievementPercentage >= 110) {
                $yearlyGaugeClass = 'over';
                $yearlyStatus = 'Over Target';
                $yearlyGaugePercentForNeedle = min(120, max(0, $yearlyAchievementPercentage));
            } elseif ($yearlyAchievementPercentage >= 90) {
                $yearlyGaugeClass = 'green';
                $yearlyStatus = 'Target Achieved';
                $yearlyGaugePercentForNeedle = min(120, max(0, $yearlyAchievementPercentage));
            } elseif ($yearlyAchievementPercentage >= 60) {
                $yearlyGaugeClass = 'amber';
                $yearlyStatus = 'Approaching Target';
                $yearlyGaugePercentForNeedle = min(120, max(0, $yearlyAchievementPercentage));
            } else {
                $yearlyGaugeClass = 'red';
                $yearlyStatus = 'Behind Target';
                $yearlyGaugePercentForNeedle = min(120, max(0, $yearlyAchievementPercentage));
            }
        @endphp

        <div class="mis-gauge-card status-{{ $yearlyGaugeClass }}">
            <div class="mis-gauge-header">
                <div>
                    <h2 class="mis-gauge-title">Academic Year Performance</h2>
                    <div class="mis-gauge-subtitle">Cumulative achievement through the selected date</div>
                </div>
                <span class="mis-gauge-period">{{ $academicYear?->name ?? 'No Academic Year' }}</span>
            </div>

            <div class="mis-gauge-body">
                <div class="mis-gauge-stage">
                    <svg
                        class="mis-gauge-svg"
                        viewBox="0 0 420 220"
                        role="img"
                        aria-label="Academic year performance gauge"
                    >
                        <defs>
                            <linearGradient id="yearlyGaugeTrackGradient" x1="55" y1="0" x2="365" y2="0" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="var(--mis-gauge-soft)" />
                                <stop offset="100%" stop-color="#ffffff" />
                            </linearGradient>
                        </defs>
                        <path
                            d="M 55 184 A 155 155 0 0 1 365 184"
                            class="mis-gauge-background yearly-gauge-track"
                        />
                        <path
                            d="M 55 184 A 155 155 0 0 1 365 184"
                            pathLength="100"
                            stroke-dasharray="{{ $yearlyTargetConfigured ? min(max((float) $yearlyGaugePercentForNeedle, 0), 100) : 0 }} 100"
                            class="mis-gauge-progress"
                        />
                        <circle cx="55" cy="184" r="4.5" class="mis-gauge-endpoint mis-gauge-start" />
                        <circle cx="365" cy="184" r="4.5" class="mis-gauge-endpoint mis-gauge-end" />

                        <g id="yearlyGaugeNeedle" transform="rotate({{ -90 + (min(max((float) $yearlyGaugePercentForNeedle, 0), 100) * 1.8) }} 210 184)">
                            <line x1="210" y1="184" x2="210" y2="82" class="mis-gauge-needle-line" />
                            <circle cx="210" cy="184" r="5.5" class="mis-gauge-center" />
                        </g>

                        <text x="51" y="202" class="mis-gauge-scale">0</text>
                        <text x="369" y="202" text-anchor="end" class="mis-gauge-scale">100%</text>
                    </svg>

                    <div class="mis-gauge-value {{ !$yearlyTargetConfigured ? 'muted' : '' }}">
                        {{ $yearlyTargetConfigured ? number_format($yearlyAchievementPercentage, 1) . '%' : '—' }}
                    </div>

                    <div class="mis-gauge-status {{ $yearlyGaugeClass }}">
                        {{ $yearlyStatus }}
                    </div>

                    @if($yearlyTargetConfigured && $yearlyAchievementPercentage >= 90)
                        <div class="mis-gauge-celebration active" aria-hidden="true">
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                            <span class="mis-confetti"></span>
                        </div>
                    @endif
                </div>

                <div class="mis-gauge-stats">
                    <div class="mis-gauge-stat">
                        <div class="mis-gauge-stat-label">Year Target</div>
                        <div class="mis-gauge-stat-value">{{ number_format($yearlyTarget) }}</div>
                        <div class="mis-gauge-stat-note">Academic year target</div>
                    </div>
                    <div class="mis-gauge-stat">
                        <div class="mis-gauge-stat-label">Year Achieved</div>
                        <div class="mis-gauge-stat-value">{{ number_format($yearlyAchieved) }}</div>
                        <div class="mis-gauge-stat-note">Applications recorded</div>
                    </div>
                </div>

                @if($yearlyTargetConfigured)
                    <div class="mis-gauge-footnote">
                        {{ number_format($yearlyAchieved) }} of {{ number_format($yearlyTarget) }} applications achieved through {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}.
                    </div>
                @else
                    <div class="mis-gauge-footnote">Academic-year target has not been configured.</div>
                @endif
            </div>
        </div>
    </div>

    {{-- =====================================================
         CHARTS
    ====================================================== --}}

    <div class="mis-chart-grid">
        <div class="mis-card">
            <div class="mis-card-header">
                <h2 class="mis-card-title">Application Trend</h2>
                <span class="mis-card-caption">Last 7 days</span>
            </div>

            @if($recentChart->isEmpty())
                <div class="mis-empty">No daily application history available yet.</div>
            @else
                <div class="mis-line-chart-wrap">
                    <div class="mis-line-chart" id="misLineChart">
                        <svg
                            id="misLineSvg"
                            viewBox="0 0 760 180"
                            preserveAspectRatio="none"
                            aria-label="Application trend bar chart"
                        ></svg>
                        <div class="mis-chart-tooltip" id="misChartTooltip">
                            <div class="mis-tooltip-date" id="misTooltipDate"></div>
                            <div class="mis-tooltip-value" id="misTooltipValue"></div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="mis-card">
            <div class="mis-card-header">
                <h2 class="mis-card-title">Team Applications</h2>
                <span class="mis-card-caption">Academic-year total (not date-filtered)</span>
            </div>

            @if($teamChart->isEmpty())
                <div class="mis-empty">No team application data available.</div>
            @else
                <div class="mis-team-chart-wrap">
                    <div class="mis-team-chart">
                        @foreach($teamChart as $team)
                            @php
                                $teamIdentity = $teamPalette[strtolower(trim((string) $team['name']))] ?? $teamPalette['default'];
                                $teamTarget = (int) (
                                    $teamAnnualTargets->get($team['id'])
                                    ?? $teamAnnualTargets->get((string) $team['id'])
                                    ?? 0
                                );
                                $teamAchievementPercent = $teamTarget > 0
                                    ? (($team['value'] / $teamTarget) * 100)
                                    : 0;
                                $teamRagClass = $teamTarget <= 0
                                    ? 'none'
                                    : ($teamAchievementPercent >= 110
                                        ? 'over'
                                        : ($teamAchievementPercent >= 90
                                            ? 'green'
                                            : ($teamAchievementPercent >= 60 ? 'amber' : 'red')));
                                $teamRagDescription = $teamRagClass === 'over'
                                    ? 'Over target'
                                    : ($teamRagClass === 'green'
                                        ? 'On track'
                                        : ($teamRagClass === 'amber'
                                            ? 'Approaching target'
                                            : ($teamRagClass === 'red' ? 'Behind target' : 'Target not configured')));
                                $teamWidth = $teamTarget > 0
                                    ? min(100, max(0, $teamAchievementPercent))
                                    : 0;
                                $teamTooltip = $teamTarget > 0
                                    ? number_format($team['value']) . ' achieved out of ' . number_format($teamTarget) . ' academic-year target (' . number_format($teamAchievementPercent, 1) . '%). ' . $teamRagDescription . '.'
                                    : number_format($team['value']) . ' academic-year applications achieved. No team target configured.';
                                $monthlyTeamMetric = $teamMonthlyMetrics->get($team['id'])
                                    ?? $teamMonthlyMetrics->get((string) $team['id'])
                                    ?? ['target' => 0, 'achieved' => 0, 'target_achieved' => false];
                            @endphp

                            <a
                                class="mis-team-chart-row rag-{{ $teamRagClass }}"
                                style="--team-accent: {{ $teamIdentity['accent'] }}; --team-soft: {{ $teamIdentity['soft'] }}; --team-text: {{ $teamIdentity['text'] }};"
                                data-team-id="{{ $team['id'] }}"
                                data-team-name="{{ $team['name'] }}"
                                data-month-target="{{ $monthlyTeamMetric['target'] }}"
                                data-month-achieved="{{ $monthlyTeamMetric['achieved'] }}"
                                data-month-target-achieved="{{ $monthlyTeamMetric['target_achieved'] ? '1' : '0' }}"
                                data-reporting-month="{{ $teamMonthKey }}"
                                data-academic-year="{{ $academicYear?->id ?? 'none' }}"
                                href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $team['id'] ?: null]) }}"
                                title="{{ $teamTooltip }}"
                            >
                                <div class="mis-team-chart-top">
                                    <span class="mis-team-chart-value" title="Applications achieved / academic-year target">{{ number_format($team['value']) }} / {{ $teamTarget > 0 ? number_format($teamTarget) : '—' }}</span>
                                    <span
                                        class="mis-team-chart-name"
                                        title="{{ $teamTooltip }}"
                                        aria-label="{{ $teamTooltip }}"
                                    >{{ $team['name'] }}</span>
                                </div>
                                <div class="mis-team-track">
                                    <div class="mis-team-fill" style="width: {{ $teamWidth }}%;"></div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- =====================================================
         TEAM TARGET ACHIEVEMENT CELEBRATION
    ====================================================== --}}
    <div
        class="mis-team-achievement-toast"
        id="misTeamAchievementToast"
        role="status"
        aria-live="polite"
        hidden
    >
        <span class="mis-achievement-party" aria-hidden="true">🎉</span>
        <div class="mis-achievement-copy">
            <strong>Congratulations, <span id="misAchievementTeamName"></span>!</strong>
            <span id="misAchievementMessage">Your monthly target has been achieved.</span>
        </div>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
        <span class="mis-achievement-confetti" aria-hidden="true"></span>
    </div>

    {{-- =====================================================
         TEAM SUMMARY + TOP COUNSELLORS
    ====================================================== --}}

    <div class="mis-lower-grid">
        <div class="mis-card">
            <div class="mis-card-header">
                <h2 class="mis-card-title">Team Summary</h2>
                <span class="mis-card-caption">Daily operational status</span>
            </div>

            @if($teamSummary->isEmpty())
                <div class="mis-empty">No team data available for this date.</div>
            @else
                <div class="mis-team-summary-wrap">
                    <table class="mis-team-summary">
                        <thead>
                            <tr>
                                <th>Team</th>
                                <th>Counsellors</th>
                                <th>Applications</th>
                                <th>Unassigned</th>
                                <th>Entered</th>
                                <th>Pending</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teamSummary as $team)
                                @php
                                    $teamIdentity = $teamPalette[strtolower(trim((string) $team['team_name']))] ?? $teamPalette['default'];
                                @endphp
                                <tr style="--team-accent: {{ $teamIdentity['accent'] }}; --team-soft: {{ $teamIdentity['soft'] }}; --team-text: {{ $teamIdentity['text'] }};">
                                    <td>
                                        <a
                                            class="mis-team-summary-link"
                                            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $team['team_id'] ?? null]) }}"
                                        >
                                            <span class="mis-team-icon" aria-hidden="true">✦</span>
                                            <span class="mis-team-copy">
                                                <span class="mis-team-name-main">{{ $team['team_name'] }}</span>
                                                <span class="mis-team-name-sub">Open daily operational entry</span>
                                            </span>
                                        </a>
                                    </td>
                                    <td class="mis-number">{{ number_format($team['counsellor_count']) }}</td>
                                    <td class="mis-number">{{ number_format($team['application_total']) }}</td>
                                    <td class="mis-number">{{ number_format($team['unassigned_application_total'] ?? 0) }}</td>
                                    <td>
                                        <span class="mis-entry-badge">{{ number_format($team['entered_count']) }}</span>
                                    </td>
                                    <td>
                                        @if($team['pending_count'] > 0)
                                            <span class="mis-entry-badge pending">{{ number_format($team['pending_count']) }}</span>
                                        @else
                                            <span class="mis-entry-badge">Complete</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a
                                            class="mis-open-link"
                                            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $team['team_id'] ?? null]) }}"
                                        >
                                            Enter Counts
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="mis-card">
            <div class="mis-card-header">
                <h2 class="mis-card-title">Top Counsellors</h2>
                <span class="mis-card-caption">Selected date</span>
            </div>

            @if($topCounsellors->isEmpty())
                <div class="mis-empty">No application entries yet.</div>
            @else
                <div class="mis-top-list">
                    @foreach($topCounsellors as $index => $row)
                        @php
                            $counsellorTeamIdentity = $teamPalette[strtolower(trim((string) ($row['team_name'] ?? '')))] ?? $teamPalette['default'];
                        @endphp
                        <a
                            class="mis-top-row"
                            style="--team-accent: {{ $counsellorTeamIdentity['accent'] }}; --team-soft: {{ $counsellorTeamIdentity['soft'] }}; --team-text: {{ $counsellorTeamIdentity['text'] }};"
                            href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $row['team_id'] ?? $selectedTeamId]) }}"
                            title="Open this counsellor team in daily application entry"
                        >
                            <div class="mis-rank">{{ $index + 1 }}</div>
                            <div class="mis-top-person">
                                <div class="mis-top-name">{{ $row['name'] }}</div>
                                <div class="mis-top-team">{{ $row['team_name'] }}</div>
                            </div>
                            <div class="mis-top-count">{{ number_format($row['application_count']) }}</div>
                            <div class="mis-top-arrow">↗</div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- =====================================================
         QUICK ACTIONS
    ====================================================== --}}

    <div class="mis-action">
        <div class="mis-action-left mis-action-copy">
            <strong>Daily Application Entry</strong>
            <span>Use the operational screen to add or update counsellor counts for the selected date and team scope.</span>
        </div>

        <div class="mis-action-buttons">
            <a
                href="{{ route('daily-applications.index', ['date' => $selectedDate, 'team_id' => $selectedTeamId]) }}"
                class="btn btn-primary"
            >
                Enter / Update Counts
            </a>
            <button type="button" class="btn btn-secondary" id="openMisExportBottom">
                Download Excel
            </button>
        </div>
    </div>
</div>

{{-- =========================================================
     EXCEL EXPORT MODAL
========================================================= --}}

<div class="mis-modal" id="misExportModal" aria-hidden="true">
    <div class="mis-modal-card" role="dialog" aria-modal="true" aria-labelledby="misExportTitle">
        <div class="mis-modal-head">
            <div>
                <h2 class="mis-modal-title" id="misExportTitle">Download MIS Excel Report</h2>
                <div class="mis-modal-subtitle">
                    Choose a reporting period. The workbook contains a team summary and a separate counsellor-performance worksheet for each team included in your selected scope.
                </div>
            </div>
            <button type="button" class="mis-modal-close" id="closeMisExport" aria-label="Close">×</button>
        </div>

        <form
            method="GET"
            action="{{ route('dashboard.mis.export') }}"
            id="misExportForm"
        >
            <div class="mis-modal-body">
                <div class="mis-export-types">
                    <label class="mis-export-type active" data-export-type="date">
                        <input type="radio" name="report_type" value="date" checked hidden>
                        <strong>Single Date</strong>
                        <span>One operational day</span>
                    </label>
                    <label class="mis-export-type" data-export-type="month">
                        <input type="radio" name="report_type" value="month" hidden>
                        <strong>Month</strong>
                        <span>Full calendar month</span>
                    </label>
                    <label class="mis-export-type" data-export-type="custom">
                        <input type="radio" name="report_type" value="custom" hidden>
                        <strong>Custom Range</strong>
                        <span>Choose start and end</span>
                    </label>
                </div>

                <div class="mis-export-fields">
                    <div class="mis-export-field full" data-export-field="date">
                        <label for="misExportDate">Report Date</label>
                        <input
                            id="misExportDate"
                            type="date"
                            name="report_date"
                            value="{{ $selectedDate }}"
                        >
                    </div>

                    <div class="mis-export-field full" data-export-field="month" hidden>
                        <label for="misExportMonth">Report Month</label>
                        <input
                            id="misExportMonth"
                            type="month"
                            name="report_month"
                            value="{{ \Carbon\Carbon::parse($selectedDate)->format('Y-m') }}"
                        >
                    </div>

                    <div class="mis-export-field" data-export-field="custom" hidden>
                        <label for="misExportStart">Start Date</label>
                        <input
                            id="misExportStart"
                            type="date"
                            name="start_date"
                            value="{{ $selectedDate }}"
                        >
                    </div>

                    <div class="mis-export-field" data-export-field="custom" hidden>
                        <label for="misExportEnd">End Date</label>
                        <input
                            id="misExportEnd"
                            type="date"
                            name="end_date"
                            value="{{ $selectedDate }}"
                        >
                    </div>

                    <div class="mis-export-field full">
                        <label for="misExportTeam">CC Team</label>
                        <select id="misExportTeam" name="team_id">
                            <option value="">All Accessible Teams</option>
                            @foreach($teams as $team)
                                <option
                                    value="{{ $team->id }}"
                                    @selected($selectedTeamId === $team->id)
                                >
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mis-export-help">
                    Export data is restricted to teams available to your MIS account. Custom ranges are limited to one year.
                </div>
            </div>

            <div class="mis-modal-foot">
                <button type="button" class="btn btn-secondary" id="cancelMisExport">Cancel</button>
                <button type="submit" class="btn btn-primary">Generate &amp; Download</button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================
     SCRIPTS
========================================================= --}}

@if($recentChart->isNotEmpty())
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chart = document.getElementById('misLineChart');
    const svg = document.getElementById('misLineSvg');
    const tooltip = document.getElementById('misChartTooltip');
    const tooltipDate = document.getElementById('misTooltipDate');
    const tooltipValue = document.getElementById('misTooltipValue');

    if (!chart || !svg || !tooltip || !tooltipDate || !tooltipValue) {
        return;
    }

    const data = @json($recentChart);
    const width = 760;
    const height = 180;
    const padding = { top: 12, right: 16, bottom: 27, left: 34 };
    const chartWidth = width - padding.left - padding.right;
    const chartHeight = height - padding.top - padding.bottom;
    const maxValue = Math.max(1, ...data.map(function (item) {
        return Number(item.value) || 0;
    }));
    const axisMax = Math.max(4, Math.ceil(maxValue / 4) * 4);
    const pointCount = data.length;

    // Use all seven date slots and wider bars with restrained gaps.
    const plotWidth = chartWidth * 0.94;
    const plotLeft = padding.left + ((chartWidth - plotWidth) / 2);
    const groupWidth = plotWidth / Math.max(pointCount, 1);
    const barWidth = Math.min(62, Math.max(24, groupWidth * 0.72));
    const baseline = padding.top + chartHeight;

    while (svg.firstChild) {
        svg.removeChild(svg.firstChild);
    }

    const defs = document.createElementNS('http://www.w3.org/2000/svg', 'defs');
    const gradient = document.createElementNS('http://www.w3.org/2000/svg', 'linearGradient');
    gradient.setAttribute('id', 'misApplicationBarGradient');
    gradient.setAttribute('x1', '0');
    gradient.setAttribute('y1', '0');
    gradient.setAttribute('x2', '0');
    gradient.setAttribute('y2', '1');

    [
        { offset: '0%', color: '#cfe0ff' },
        { offset: '48%', color: '#78a4f7' },
        { offset: '100%', color: '#315efb' }
    ].forEach(function (stopData) {
        const stop = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
        stop.setAttribute('offset', stopData.offset);
        stop.setAttribute('stop-color', stopData.color);
        gradient.appendChild(stop);
    });

    defs.appendChild(gradient);
    svg.appendChild(defs);

    // Compact horizontal guides and readable value labels.
    [0, 1, 2, 3, 4].forEach(function (step) {
        const fraction = step / 4;
        const y = baseline - fraction * chartHeight;
        const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
        line.setAttribute('x1', padding.left);
        line.setAttribute('x2', width - padding.right);
        line.setAttribute('y1', y);
        line.setAttribute('y2', y);
        line.setAttribute('class', 'mis-chart-grid-line');
        svg.appendChild(line);

        const label = document.createElementNS('http://www.w3.org/2000/svg', 'text');
        label.setAttribute('x', padding.left - 8);
        label.setAttribute('y', y + 3);
        label.setAttribute('text-anchor', 'end');
        label.setAttribute('class', 'mis-chart-axis-text');
        label.textContent = Math.round(axisMax * fraction).toLocaleString('en-IN');
        svg.appendChild(label);
    });

    data.forEach(function (item, index) {
        const value = Math.max(0, Number(item.value) || 0);
        const centerX = plotLeft + (index + 0.5) * groupWidth;
        // Keep a small pale marker on zero-value days so all seven days
        // remain visibly represented on the baseline.
        const barHeight = value > 0 ? Math.max(2, (value / axisMax) * chartHeight) : 2;
        const barX = centerX - (barWidth / 2);
        const barY = baseline - barHeight;

        const bar = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
        bar.setAttribute('x', barX);
        bar.setAttribute('y', barY);
        bar.setAttribute('width', barWidth);
        bar.setAttribute('height', barHeight);
        bar.setAttribute('rx', 4);
        bar.setAttribute('fill', 'url(#misApplicationBarGradient)');
        bar.setAttribute('opacity', value > 0 ? '1' : '.28');
        bar.setAttribute('class', 'mis-application-bar');
        bar.setAttribute('tabindex', '0');
        bar.setAttribute('role', 'img');
        bar.setAttribute('aria-label', item.date + ': ' + value.toLocaleString('en-IN') + ' applications');

        function showTooltip() {
            tooltipDate.textContent = item.full_date || item.date;
            tooltipValue.textContent = value.toLocaleString('en-IN') + ' applications';

            const chartRect = chart.getBoundingClientRect();
            const svgRect = svg.getBoundingClientRect();
            const scaleX = svgRect.width / width;
            const scaleY = svgRect.height / height;
            const left = (centerX * scaleX) - 52;
            const top = (barY * scaleY) - 48;

            tooltip.style.left = Math.max(5, Math.min(chartRect.width - 116, left)) + 'px';
            tooltip.style.top = Math.max(3, top) + 'px';
            tooltip.classList.add('show');
        }

        bar.addEventListener('mouseenter', showTooltip);
        bar.addEventListener('focus', showTooltip);
        bar.addEventListener('mouseleave', function () {
            tooltip.classList.remove('show');
        });
        bar.addEventListener('blur', function () {
            tooltip.classList.remove('show');
        });
        svg.appendChild(bar);

        const dateLabel = document.createElementNS('http://www.w3.org/2000/svg', 'text');
        dateLabel.setAttribute('x', centerX);
        dateLabel.setAttribute('y', height - 8);
        dateLabel.setAttribute('text-anchor', 'middle');
        dateLabel.setAttribute('class', 'mis-chart-axis-text');
        dateLabel.textContent = item.date;
        svg.appendChild(dateLabel);
    });
});
</script>
@endif

<script>
function initializeMisDashboard() {
    function setGaugeNeedle(id, percentage) {
        const needle = document.getElementById(id);
        if (!needle) {
            return;
        }

        const value = Math.max(0, Math.min(Number(percentage) || 0, 100));
        const rotation = -90 + ((value / 100) * 180);

        // The SVG transform uses the gauge viewBox coordinate system directly.
        // Avoid CSS transform-origin, which can displace the needle at other sizes.
        needle.removeAttribute('style');
        needle.setAttribute('transform', 'rotate(' + rotation + ' 210 184)');
    }

    setGaugeNeedle('monthlyGaugeNeedle', {{ $monthlyGaugePercentForNeedle }});
    setGaugeNeedle('yearlyGaugeNeedle', {{ $yearlyGaugePercentForNeedle }});

    // Celebrate each team's month-to-date target once. The key includes the
    // academic year, reporting month, team and target, so refreshes do not replay it.
    const achievementToast = document.getElementById('misTeamAchievementToast');
    const achievementTeamName = document.getElementById('misAchievementTeamName');
    const achievementMessage = document.getElementById('misAchievementMessage');
    const achievedTeams = Array.from(
        document.querySelectorAll('.mis-team-chart-row[data-month-target-achieved="1"]')
    );

    const achievementQueue = [];
    achievedTeams.forEach(function (row) {
        const teamId = row.dataset.teamId || 'unknown';
        const teamName = row.dataset.teamName || 'Your team';
        const academicYearId = row.dataset.academicYear || 'none';
        const reportingMonth = row.dataset.reportingMonth || 'none';
        const monthlyTarget = Number(row.dataset.monthTarget) || 0;
        const monthlyAchieved = Number(row.dataset.monthAchieved) || 0;
        const storageKey = [
            'cc-mis-monthly-team-target-achieved',
            academicYearId,
            reportingMonth,
            teamId,
            monthlyTarget
        ].join(':');

        let alreadyCelebrated = false;
        try {
            alreadyCelebrated = window.localStorage.getItem(storageKey) === '1';
            if (!alreadyCelebrated) {
                window.localStorage.setItem(storageKey, '1');
            }
        } catch (error) {
            // Session storage is a fallback that also survives normal page reloads.
            try {
                alreadyCelebrated = window.sessionStorage.getItem(storageKey) === '1';
                if (!alreadyCelebrated) {
                    window.sessionStorage.setItem(storageKey, '1');
                }
            } catch (sessionError) {
                // Continue with the notification if all browser storage is blocked.
            }
        }

        if (!alreadyCelebrated && monthlyTarget > 0 && monthlyAchieved >= monthlyTarget) {
            achievementQueue.push({
                name: teamName,
                target: monthlyTarget,
                achieved: monthlyAchieved
            });
        }
    });

    function showNextTeamAchievement() {
        if (!achievementToast || !achievementTeamName || achievementQueue.length === 0) {
            return;
        }

        const achievement = achievementQueue.shift();
        achievementTeamName.textContent = achievement.name;
        if (achievementMessage) {
            achievementMessage.textContent = 'Your monthly target of '
                + achievement.target.toLocaleString('en-IN')
                + ' applications has been achieved ('
                + achievement.achieved.toLocaleString('en-IN')
                + ' recorded).';
        }
        achievementToast.hidden = false;
        achievementToast.classList.remove('show');

        window.requestAnimationFrame(function () {
            achievementToast.classList.add('show');
        });

        window.setTimeout(function () {
            achievementToast.classList.remove('show');
            window.setTimeout(function () {
                achievementToast.hidden = true;
                showNextTeamAchievement();
            }, 220);
        }, 2780);
    }

    if (achievementQueue.length > 0) {
        window.setTimeout(showNextTeamAchievement, 350);
    }

    const dateInput = document.getElementById('mis-date');
    const todayButton = document.getElementById('misTodayBtn');

    if (todayButton && dateInput) {
        todayButton.addEventListener('click', function () {
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            dateInput.value = yyyy + '-' + mm + '-' + dd;
            document.getElementById('misDashboardFilter').submit();
        });
    }

    const modal = document.getElementById('misExportModal');
    const openButtons = [
        document.getElementById('openMisExport'),
        document.getElementById('openMisExportBottom')
    ].filter(Boolean);
    const closeButtons = [
        document.getElementById('closeMisExport'),
        document.getElementById('cancelMisExport')
    ].filter(Boolean);
    const typeCards = Array.from(document.querySelectorAll('[data-export-type]'));
    const typeFields = Array.from(document.querySelectorAll('[data-export-field]'));

    let exportModalOpen = false;

    function setExportType(type) {
        typeCards.forEach(function (card) {
            card.classList.toggle('active', card.dataset.exportType === type);
            const input = card.querySelector('input[type="radio"]');
            if (input) {
                input.checked = card.dataset.exportType === type;
            }
        });

        typeFields.forEach(function (field) {
            field.hidden = field.dataset.exportField !== type;
        });
    }

    function openExportModal() {
        if (!modal) {
            return;
        }
        exportModalOpen = true;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeExportModal() {
        if (!modal) {
            return;
        }
        exportModalOpen = false;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    openButtons.forEach(function (button) {
        button.addEventListener('click', openExportModal);
    });

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeExportModal);
    });

    typeCards.forEach(function (card) {
        card.addEventListener('click', function () {
            setExportType(card.dataset.exportType);
        });
    });

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeExportModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && exportModalOpen) {
            closeExportModal();
        }
    });

    const exportForm = document.getElementById('misExportForm');
    if (exportForm) {
        exportForm.addEventListener('submit', function () {
            exportModalOpen = false;
            document.body.style.overflow = '';
        });
    }

    const REFRESH_INTERVAL = 30000;

    function isUserEditing() {
        const active = document.activeElement;
        if (!active) {
            return false;
        }

        const tag = active.tagName;
        return tag === 'INPUT' || tag === 'SELECT' || tag === 'TEXTAREA' || tag === 'BUTTON';
    }

    window.setInterval(function () {
        if (document.hidden || exportModalOpen || isUserEditing()) {
            return;
        }

        try {
            sessionStorage.setItem(
                'mis_dashboard_scroll_y',
                String(window.scrollY || window.pageYOffset || 0)
            );
        } catch (error) {
            // Ignore storage restrictions.
        }

        window.location.reload();
    }, REFRESH_INTERVAL);

    try {
        const savedScrollY = sessionStorage.getItem('mis_dashboard_scroll_y');
        if (savedScrollY !== null) {
            window.scrollTo(0, parseInt(savedScrollY, 10) || 0);
            sessionStorage.removeItem('mis_dashboard_scroll_y');
        }
    } catch (error) {
        // Ignore storage restrictions.
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeMisDashboard, { once: true });
} else {
    initializeMisDashboard();
}
</script>

@endsection
