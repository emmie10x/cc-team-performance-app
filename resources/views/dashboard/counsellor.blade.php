
@extends('layouts.app')

@section('title', 'My Dashboard')

@push('head')
<style>
    /* =========================================================
       COUNSELLOR DASHBOARD — SUPER ADMIN VISUAL STYLE
       ========================================================= */

    .cd-page {
        width: 100%;
        max-width: none;
        min-height: 100vh;
        margin: 0;
        padding: 24px clamp(16px, 2.2vw, 32px) 34px;
        background: linear-gradient(180deg, #edf3fa 0%, #e9eff7 100%);
        color: #14243d;
        box-sizing: border-box;
        border-radius: 14px;
        overflow-x: clip;
    }

    .cd-page *, .cd-page *::before, .cd-page *::after {
        box-sizing: border-box;
    }

    /* HEADER */
    /* BLUE HERO HEADER — MATCHES THE SUPER ADMIN DASHBOARD */
    .cd-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 136px;
        margin-bottom: 19px;
        padding: 27px clamp(22px, 2.5vw, 36px);
        border: 1px solid #afc6e2;
        border-radius: 17px;
        background: linear-gradient(112deg, #d4e2f2 0%, #c4d7ec 52%, #b5cce6 100%);
        box-shadow: 0 12px 28px rgba(38, 73, 117, .13), inset 0 1px 0 rgba(255,255,255,.72);
    }

    .cd-header::before,
    .cd-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        pointer-events: none;
        border: 1px solid rgba(54, 96, 146, .14);
        border-radius: 50%;
    }

    .cd-header::before {
        width: 340px;
        height: 340px;
        top: -195px;
        right: 10%;
        box-shadow:
            0 0 0 42px rgba(54, 96, 146, .055),
            0 0 0 84px rgba(54, 96, 146, .035);
    }

    .cd-header::after {
        width: 245px;
        height: 245px;
        top: -150px;
        right: 25%;
        border-color: rgba(54, 96, 146, .10);
    }

    .cd-header > div:first-child,
    .cd-header-profile {
        position: relative;
        z-index: 1;
    }

    .cd-eyebrow {
        margin-bottom: 7px;
        color: #45688f;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .cd-title {
        margin: 0;
        color: #17385f;
        font-size: 29px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.03em;
    }

    .cd-subtitle {
        margin: 7px 0 0;
        color: #45678c;
        font-size: 13px;
        font-weight: 400;
    }

    .cd-header-profile {
        display: flex;
        align-items: center;
        gap: 13px;
        flex-shrink: 0;
        min-width: 205px;
        padding: 12px 17px;
        border: 1px solid rgba(255, 255, 255, .28);
        border-radius: 14px;
        background: linear-gradient(135deg, #355f8c 0%, #284f78 58%, #214468 100%);
        box-shadow: 0 9px 22px rgba(27, 58, 94, .20), inset 0 1px 0 rgba(255,255,255,.13);
    }

    .cd-profile-name {
        color: #ffffff;
        font-size: 14px;
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: .015em;
    }

    .cd-profile-team {
        display: inline-flex;
        align-items: center;
        margin-top: 5px;
        padding: 3px 8px;
        border: 1px solid rgba(215, 231, 249, .22);
        border-radius: 999px;
        background: rgba(218, 234, 252, .12);
        color: #d7e7f8;
        font-size: 9px;
        line-height: 1.2;
        font-weight: 600;
        letter-spacing: .075em;
        text-transform: uppercase;
    }

    /* DATE BAR */
    .cd-date-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 15px;
        padding: 13px 16px;
        border: 1px solid #dce6f3;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(35,69,116,.045);
    }

    .cd-date-copy strong {
        display: block;
        color: #1b2b45;
        font-size: 11px;
        font-weight: 500;
    }

    .cd-date-copy span {
        display: block;
        margin-top: 4px;
        color: #8594a9;
        font-size: 9px;
    }

    .cd-date-form {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cd-date-form input,
    .cd-date-form select {
        min-height: 37px;
        padding: 7px 11px;
        border: 1px solid #d7e1ef;
        border-radius: 8px;
        background: #f8faff;
        color: #263750;
        font-family: inherit;
        font-size: 11px;
        outline: none;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .cd-date-form input:focus,
    .cd-date-form select:focus {
        border-color: #8db6f5;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37,99,235,.10);
    }

    .cd-date-form button {
        min-height: 37px;
        border: 0;
        border-radius: 8px;
        background: #2563eb;
        color: #fff;
        padding: 0 16px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 500;
        cursor: pointer;
        box-shadow: 0 3px 8px rgba(37,99,235,.18);
        transition: background .18s ease, transform .18s ease;
    }

    .cd-date-form button:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    /* KPI CARDS */
    .cd-kpis {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 13px;
        margin-bottom: 15px;
    }

    .cd-kpi {
        position: relative;
        overflow: hidden;
        min-height: 104px;
        padding: 16px 17px 14px;
        border: 1px solid #dce6f3;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 5px 16px rgba(35,69,116,.05);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .cd-kpi:hover {
        transform: translateY(-2px);
        box-shadow: 0 9px 22px rgba(35,69,116,.085);
    }

    .cd-kpi::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: linear-gradient(90deg,#2563eb,#60a5fa);
    }

    .cd-kpi-label {
        margin-bottom: 9px;
        color: #718096;
        font-size: 8px;
        font-weight: 500;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .cd-kpi-value {
        color: #17263f;
        font-size: 26px;
        line-height: 1;
        font-weight: 550;
        letter-spacing: -.035em;
        font-variant-numeric: tabular-nums;
    }

    .cd-kpi-note {
        margin-top: 8px;
        color: #91a0b4;
        font-size: 9px;
    }

    /* MAIN PERFORMANCE GRID */
    .cd-main-grid {
        display: grid;
        grid-template-columns: minmax(340px,.80fr) minmax(0,1.20fr);
        gap: 14px;
        margin-bottom: 15px;
        align-items: start;
    }

    .cd-gauge-stack {
        display: grid;
        gap: 12px;
    }

    .cd-card {
        min-width: 0;
        border: 1px solid #d9e5f4;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 19px rgba(42,76,120,.055);
    }

    .cd-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 16px;
        border-bottom: 1px solid #edf3fa;
    }

    .cd-card-title {
        margin: 0;
        color: #1b3658;
        font-size: 13px;
        font-weight: 650;
    }

    .cd-card-caption {
        color: #8a99ad;
        font-size: 8px;
        white-space: nowrap;
    }

    /* GAUGE CARDS */
    .cd-gauge-card {
        position: relative;
        overflow: hidden;
    }

    .cd-gauge-card::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: #cbd9eb;
    }

    .cd-gauge-card.status-red::before { background: #dc6267; }
    .cd-gauge-card.status-amber::before { background: #c47a12; }
    .cd-gauge-card.status-green::before { background: #239b68; }
    .cd-gauge-card.status-over::before { background: #168f88; }

    .cd-gauge-body {
        display: grid;
        grid-template-columns: minmax(0,1fr) minmax(132px,.54fr);
        align-items: center;
        gap: 10px;
        padding: 11px 12px 12px;
    }

    /* UPDATED: SMALLER SPEEDOMETER */
    .cd-gauge-stage {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        gap: 0;
        width: 178px;
        max-width: 100%;
        min-height: 0;
        margin: 0 auto;
        border-radius: 10px;
    }

    .cd-gauge-stage svg {
        display: block;
        width: 100%;
        height: auto;
        max-height: 94px;
        overflow: visible;
    }

    .cd-gauge-stage.is-celebratable {
        cursor: pointer;
        outline: none;
    }

    .cd-gauge-stage.is-celebratable:hover {
        filter: drop-shadow(0 2px 5px rgba(37,99,235,.10));
    }

    .cd-gauge-stage.is-celebratable:focus-visible {
        box-shadow: 0 0 0 3px rgba(37,99,235,.22);
    }

    .cd-gauge-track {
        fill: none;
        stroke: #edf1f6;
        stroke-width: 14;
        stroke-linecap: round;
        transition: stroke .35s ease;
    }

    /* Soft RAG tint for the unfilled / remaining part of each speedometer. */
    .cd-gauge-track.red   { stroke: #f5dfe1; }
    .cd-gauge-track.amber { stroke: #f5ead2; }
    .cd-gauge-track.green { stroke: #deeee5; }
    .cd-gauge-track.over  { stroke: #dcefeb; }
    .cd-gauge-track.none  { stroke: #edf1f6; }

    .cd-gauge-progress {
        fill: none;
        stroke-width: 14;
        stroke-linecap: round;
        transition: stroke-dasharray 900ms cubic-bezier(.2,.8,.2,1);
    }

    .cd-gauge-progress.red { stroke: #dc6267; }
    .cd-gauge-progress.amber { stroke: #c47a12; }
    .cd-gauge-progress.green { stroke: #239b68; }
    .cd-gauge-progress.over { stroke: #168f88; }
    .cd-gauge-progress.none { stroke: transparent; }

    .cd-gauge-needle {
        stroke: #172235;
        stroke-width: 3;
        stroke-linecap: round;
    }

    .cd-gauge-center {
        fill: #172235;
        stroke: #fff;
        stroke-width: 1.6;
    }

    /* UPDATED: LARGER CORNER NUMBERS */
    .cd-gauge-scale-pill {
        fill: #dce9f8;
        stroke: #b8cde6;
        stroke-width: 1.5;
    }

    .cd-gauge-scale {
        fill: #345f8e;
        font-family: inherit;
        font-size: 28px;
        font-weight: 700;
    }

    .cd-gauge-value {
        position: relative;
        z-index: 5;
        left: auto;
        top: auto;
        transform: none;
        display: block;
        margin-top: 16px;
        padding: 2px 8px 0;
        color: #285b91;
        font-size: clamp(30px,2.2vw,36px);
        line-height: 1.08;
        font-weight: 600;
        letter-spacing: -.025em;
        font-variant-numeric: tabular-nums;
        text-align: center;
    }

    .cd-gauge-value.muted {
        color: #9aa8ba;
        font-size: 24px;
    }

    .cd-gauge-status {
        position: relative;
        z-index: 5;
        left: auto;
        top: auto;
        transform: none;
        margin-top: 9px;
        white-space: nowrap;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 550;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .cd-gauge-status.none { background: #f1f5f9; color: #64748b; }
    .cd-gauge-status.red { background: #fff0f0; color: #bd3434; }
    .cd-gauge-status.amber { background: #fff8e8; color: #a76a08; }
    .cd-gauge-status.green { background: #eaf8f0; color: #18794e; }
    .cd-gauge-status.over { background: #e8f8f6; color: #087f75; }

    .cd-gauge-stats {
        display: grid;
        gap: 7px;
        align-content: center;
    }

    .cd-gauge-stat {
        position: relative;
        min-height: 61px;
        padding: 9px 10px;
        border: 1px solid #e3eaf4;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(35,69,116,.025);
    }

    .cd-gauge-stat-label {
        margin-bottom: 4px;
        color: #8191a8;
        font-size: 7px;
        font-weight: 500;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .cd-gauge-stat-value {
        color: #1b2b45;
        font-size: 18px;
        font-weight: 550;
        line-height: 1.05;
        font-variant-numeric: tabular-nums;
    }

    .cd-gauge-stat-note {
        margin-top: 4px;
        color: #8c9bb0;
        font-size: 7px;
    }

    .cd-gauge-stat:first-child {
        padding-left: 13px;
        border-color: #dce7f6;
        background: #f7faff;
    }

    .cd-gauge-stat:first-child::before {
        content: "";
        position: absolute;
        top: 9px;
        bottom: 9px;
        left: 0;
        width: 2px;
        border-radius: 0 4px 4px 0;
        background: #60a5fa;
    }

    .cd-gauge-stat:first-child .cd-gauge-stat-label { color: #7187a8; }

    .cd-gauge-stat:first-child .cd-gauge-stat-value {
        color: #2858ad;
        font-size: 21px;
    }

    .cd-gauge-stat:nth-child(2) {
        border-color: #e0eee7;
        background: #f8fcf9;
    }

    .cd-gauge-stat:nth-child(2) .cd-gauge-stat-value { color: #21805d; }

    .cd-gauge-stat:nth-child(3) {
        border-color: #eee6d8;
        background: #fffdf9;
    }

    .cd-gauge-stat:nth-child(3) .cd-gauge-stat-value { color: #9a6b24; }

    .cd-gauge-footnote {
        grid-column: 1 / -1;
        color: #8797ad;
        font-size: 8px;
        line-height: 1.4;
        text-align: center;
    }

    /* CELEBRATION */
    .cd-screen-celebration {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 100000;
        align-items: center;
        justify-content: center;
        padding: 18px;
        pointer-events: none;
        background: transparent;
        isolation: isolate;
        overflow: hidden;
    }

    .cd-screen-celebration.is-visible { display: flex; }

    .cd-celebration-canvas {
        position: absolute;
        inset: 0;
        z-index: 1;
        display: block;
        width: 100%;
        height: 100%;
        pointer-events: none;
    }

    .cd-success-popup {
        position: relative;
        z-index: 2;
        overflow: hidden;
        width: min(440px,calc(100vw - 36px));
        padding: 19px 23px 20px;
        border: 1px solid #d8e8e1;
        border-radius: 17px;
        background:
            radial-gradient(circle at 8% 0%, rgba(16,185,129,.10), transparent 35%),
            radial-gradient(circle at 100% 100%, rgba(37,99,235,.07), transparent 38%),
            #ffffff;
        box-shadow: 0 22px 58px rgba(25,55,100,.22), 0 4px 14px rgba(15,23,42,.06);
        text-align: center;
        opacity: 0;
        visibility: hidden;
        transform: translateY(12px) scale(.96);
        transition: opacity .22s ease, transform .22s ease, visibility .22s ease;
    }

    .cd-success-popup::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 4px;
        background: linear-gradient(90deg, #159a72, #65c69a, #3b82f6);
    }

    .cd-success-popup.is-showing {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .cd-success-popup.is-no-activity {
        border-color: #e5eaf1;
        background:
            radial-gradient(circle at 8% 0%, rgba(148,163,184,.12), transparent 35%),
            #ffffff;
    }

    .cd-success-popup.is-no-activity::before {
        background: linear-gradient(90deg, #94a3b8, #cbd5e1, #94a3b8);
    }

    .cd-success-title {
        margin: 0;
        color: #17345d;
        font-size: clamp(19px,3.5vw,24px);
        line-height: 1.2;
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .cd-success-copy {
        max-width: 430px;
        margin: 7px auto 0;
        color: #62758f;
        font-size: 12px;
        line-height: 1.55;
    }

    @media (max-width: 520px) {
        .cd-success-popup {
            width: min(390px,calc(100vw - 32px));
            padding: 17px 17px 18px;
            border-radius: 15px;
        }

        .cd-success-title {
            font-size: 20px;
        }

        .cd-success-copy {
            font-size: 11px;
        }
    }

    /* ACADEMIC YEAR PROGRESS */
    .cd-trend-card { min-width: 0; }

    .cd-trend-chart {
        width: 100%;
        height: 395px;
        position: relative;
    }

    .cd-trend-chart svg {
        display: block;
        width: 100%;
        height: 100%;
    }

    .cd-grid-line { stroke: #edf1f5; stroke-width: 1; }
    .cd-axis-text { fill: #94a3b8; font-family: inherit; font-size: 9px; }
    .cd-target-line { stroke: #94a3b8; stroke-width: 1.5; stroke-dasharray: 5 5; }
    .cd-achievement-line { fill: none; stroke: #2563eb; stroke-width: 2.5; stroke-linejoin: round; stroke-linecap: round; }
    .cd-achievement-area { fill: rgba(37,99,235,.06); stroke: none; }
    .cd-trend-point { fill: #fff; stroke: #2563eb; stroke-width: 2; cursor: pointer; }
    .cd-trend-point:hover { r: 5; }

    .cd-trend-tooltip {
        position: absolute;
        z-index: 5;
        min-width: 120px;
        padding: 8px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(15,23,42,.12);
        pointer-events: none;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .12s ease,transform .12s ease;
    }

    .cd-trend-tooltip.show {
        opacity: 1;
        transform: translateY(0);
    }

    .cd-tooltip-month {
        color: #94a3b8;
        font-size: 8px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .cd-tooltip-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 4px;
        color: #334155;
        font-size: 9px;
    }

    .cd-tooltip-row strong {
        color: #0f172a;
        font-weight: 700;
    }

    /* MONTHLY BREAKDOWN */
    .cd-breakdown-card,
    .cd-recent-card {
        margin-bottom: 15px;
    }

    .cd-breakdown-wrap { overflow-x: auto; }

    .cd-breakdown-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cd-breakdown-table th {
        padding: 10px 13px;
        background: linear-gradient(90deg, #e5efff 0%, #edf4ff 58%, #f5f8ff 100%);
        color: #41658f;
        border-bottom: 1px solid #d8e6f8;
        font-size: 8px;
        font-weight: 600;
        letter-spacing: .055em;
        text-align: left;
        text-transform: uppercase;
    }

    .cd-breakdown-table td {
        padding: 11px 13px;
        border-top: 1px solid #edf2f8;
        color: #526176;
        font-size: 10px;
    }

    /* Light RAG-tinted row shading, strongest on the left and fading by 58%. */
    .cd-breakdown-table tbody tr.rag-row-red {
        background: linear-gradient(
            90deg,
            #fce8e8 0%,
            #fff2f2 30%,
            rgba(255,246,246,0) 58%,
            rgba(255,255,255,0) 58%
        );
    }

    .cd-breakdown-table tbody tr.rag-row-amber {
        background: linear-gradient(
            90deg,
            #fff3dc 0%,
            #fff9ed 30%,
            rgba(255,250,240,0) 58%,
            rgba(255,255,255,0) 58%
        );
    }

    .cd-breakdown-table tbody tr.rag-row-green {
        background: linear-gradient(
            90deg,
            #e8f6ed 0%,
            #f2faf5 30%,
            rgba(244,251,246,0) 58%,
            rgba(255,255,255,0) 58%
        );
    }

    .cd-breakdown-table tbody tr.rag-row-over {
        background: linear-gradient(
            90deg,
            #e5f6f2 0%,
            #f0faf8 30%,
            rgba(242,251,249,0) 58%,
            rgba(255,255,255,0) 58%
        );
    }

    .cd-breakdown-table tbody tr.rag-row-upcoming,
    .cd-breakdown-table tbody tr.rag-row-neutral {
        background: linear-gradient(
            90deg,
            #edf1f6 0%,
            #f5f7fa 30%,
            rgba(247,249,252,0) 58%,
            rgba(255,255,255,0) 58%
        );
    }

    .cd-breakdown-table tbody tr > td {
        background: transparent;
        transition: background-color .18s ease;
    }

    .cd-breakdown-table tbody tr:hover > td {
        background: rgba(255,255,255,.18);
    }

    .cd-month-name {
        color: #1b2b45;
        font-weight: 650;
    }

    .cd-percentage { font-weight: 700; }
    .cd-percentage.red { color: #dc2626; }
    .cd-percentage.amber { color: #d97706; }
    .cd-percentage.green { color: #16a34a; }
    .cd-percentage.none { color: #94a3b8; }

    .cd-status-badge {
        display: inline-flex;
        align-items: center;
        min-height: 22px;
        padding: 0 8px;
        border-radius: 999px;
        font-size: 8px;
        font-weight: 550;
    }

    .cd-status-badge.red { background: #fef2f2; color: #b91c1c; }
    .cd-status-badge.amber { background: #fffbeb; color: #b45309; }
    .cd-status-badge.green { background: #ecfdf3; color: #15803d; }
    .cd-status-badge.none { background: #f2f4f7; color: #667085; }

    /* RECENT DAILY ACTIVITY — 7-DAY BLUE HEATMAP */
    .cd-recent-grid {
        display: grid;
        grid-template-columns: repeat(7,minmax(0,1fr));
        gap: 8px;
        padding: 10px 12px 12px;
    }

    .cd-day {
        display: flex;
        min-width: 0;
        min-height: 88px;
        flex-direction: column;
        justify-content: center;
        padding: 12px;
        border: 1px solid #dce8f7;
        border-radius: 10px;
        background: #f2f6fc;
        cursor: pointer;
        text-align: left;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .cd-day:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(37, 99, 235, .12);
    }

    .cd-day:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 2px;
    }

    .cd-day:active {
        transform: translateY(0);
    }

    .cd-day-label {
        color: #58769d;
        font-size: 8px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .cd-day-value {
        margin-top: 9px;
        color: #285b91;
        font-size: 19px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .cd-day-note {
        margin-top: 3px;
        color: #718eaf;
        font-size: 8px;
    }

    /* Blue intensity levels */
    .cd-day.heat-0 {
        background: #f2f6fc;
        border-color: #e1eaf6;
    }

    .cd-day.heat-1 {
        background: #e2edfb;
        border-color: #d2e2f7;
    }

    .cd-day.heat-2 {
        background: #c5daf5;
        border-color: #b2cdee;
    }

    .cd-day.heat-3 {
        background: #91b8e8;
        border-color: #7fa9df;
    }

    .cd-day.heat-4 {
        background: #4b83c8;
        border-color: #3b72b7;
    }

    .cd-day.heat-4 .cd-day-label,
    .cd-day.heat-4 .cd-day-value,
    .cd-day.heat-4 .cd-day-note {
        color: #ffffff;
    }

    .cd-empty {
        padding: 30px 16px;
        color: #93a1b4;
        font-size: 10px;
        text-align: center;
    }

    /* ACADEMIC YEAR MONTH CARDS */
    .cd-trend-subtitle {
        margin-top: 4px;
        color: #8a99ad;
        font-size: 9px;
        line-height: 1.4;
    }

    .cd-year-summary {
        display: grid;
        grid-template-columns: repeat(4,minmax(0,1fr));
        gap: 9px;
        padding: 14px 16px 9px;
    }

    .cd-year-summary-item {
        padding: 11px;
        border: 1px solid #e4ebf5;
        border-radius: 10px;
        background: #f8faff;
    }

    .cd-year-summary-item.emphasis {
        border-color: #d5e4fa;
        background: #f1f7ff;
    }

    .cd-year-summary-label {
        display: block;
        margin-bottom: 5px;
        color: #8a99ad;
        font-size: 7px;
        font-weight: 500;
        letter-spacing: .065em;
        text-transform: uppercase;
    }

    .cd-year-summary-item strong {
        display: block;
        color: #1b2b45;
        font-size: 16px;
        line-height: 1;
        font-weight: 550;
        font-variant-numeric: tabular-nums;
    }

    .cd-month-grid {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 10px;
        padding: 9px 16px 6px;
    }

    .cd-month-card {
        min-width: 0;
        padding: 12px;
        border: 1px solid #e3eaf4;
        border-top: 3px solid #cbd5e1;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(35,69,116,.035);
    }

    .cd-month-card.green { border-top-color: #16a34a; }
    .cd-month-card.amber { border-top-color: #f59e0b; }
    .cd-month-card.red { border-top-color: #ef4444; }
    .cd-month-card.over { border-top-color: #0f9488; }
    .cd-month-card.none { border-top-color: #cbd5e1; }

    .cd-month-card-top,
    .cd-month-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 7px;
    }

    .cd-month-card-name {
        color: #66768c;
        font-size: 8px;
        font-weight: 500;
        letter-spacing: .075em;
    }

    .cd-month-card-percent {
        color: #1b2b45;
        font-size: 12px;
        font-weight: 550;
        font-variant-numeric: tabular-nums;
    }

    .cd-month-card.none .cd-month-card-percent { color: #98a2b3; }

    .cd-month-card-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 7px;
        margin-top: 11px;
    }

    .cd-month-card-stats span {
        display: block;
        color: #94a3b8;
        font-size: 7px;
        font-weight: 500;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .cd-month-card-stats strong {
        display: block;
        margin-top: 4px;
        color: #263750;
        font-size: 11px;
        font-weight: 550;
    }

    .cd-month-progress-track {
        height: 5px;
        margin-top: 11px;
        overflow: hidden;
        border-radius: 999px;
        background: #edf2f8;
    }

    .cd-month-progress-fill {
        height: 100%;
        border-radius: inherit;
        background: #2563eb;
    }

    .cd-month-card.green .cd-month-progress-fill { background: #16a34a; }
    .cd-month-card.amber .cd-month-progress-fill { background: #f59e0b; }
    .cd-month-card.red .cd-month-progress-fill { background: #ef4444; }
    .cd-month-card.over .cd-month-progress-fill { background: #0f9488; }
    .cd-month-card.none .cd-month-progress-fill { background: #cbd5e1; }

    .cd-month-card-footer { margin-top: 9px; }

    .cd-month-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 7px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 6.5px;
        font-weight: 550;
        line-height: 1;
        white-space: nowrap;
    }

    .cd-month-card.green .cd-month-status-badge { background: #ecfdf3; color: #15803d; }
    .cd-month-card.amber .cd-month-status-badge { background: #fffbeb; color: #b45309; }
    .cd-month-card.red .cd-month-status-badge { background: #fef2f2; color: #b91c1c; }
    .cd-month-card.over .cd-month-status-badge { background: #ecfeff; color: #0f766e; }

    .cd-month-remaining {
        color: #94a3b8;
        font-size: 6.5px;
        white-space: nowrap;
    }

    .cd-month-grid-note {
        padding: 5px 16px 15px;
        color: #8a99ad;
        font-size: 7.5px;
        line-height: 1.45;
    }

    /* RESPONSIVE */
    @media (max-width: 1150px) {
        .cd-kpis {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .cd-main-grid { grid-template-columns: 1fr; }

        .cd-gauge-stack {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .cd-gauge-body {
            grid-template-columns: minmax(0,1fr) minmax(118px,.54fr);
            gap: 8px;
            padding: 10px;
        }

        .cd-gauge-stage { width: 178px; }

        .cd-gauge-stage svg { max-height: 94px; }

        .cd-gauge-scale { font-size: 28px; }

        .cd-gauge-value {
            margin-top: 15px;
            font-size: clamp(28px,3vw,32px);
        }

        .cd-gauge-stat {
            min-height: 56px;
            padding: 8px 9px;
        }
    }

    @media (max-width: 760px) {
        .cd-page {
            padding: 16px 12px 24px;
            border-radius: 0;
        }

        .cd-header {
            align-items: stretch;
            flex-direction: column;
            min-height: 0;
            padding: 22px 20px;
            gap: 16px;
        }

        .cd-title { font-size: clamp(23px, 6vw, 28px); }

        .cd-subtitle { max-width: 58ch; line-height: 1.5; }

        .cd-header-profile {
            width: 100%;
            min-width: 0;
        }

        .cd-date-bar {
            align-items: flex-start;
            flex-direction: column;
        }

        .cd-date-form {
            width: 100%;
            flex-wrap: wrap;
        }

        .cd-date-form input,
        .cd-date-form select {
            min-width: 0;
            flex: 1 1 130px;
        }

        .cd-date-form button { flex: 0 0 auto; }

        .cd-kpis {
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 9px;
        }

        .cd-kpi {
            min-height: 94px;
            padding: 13px;
        }

        .cd-kpi-value { font-size: 22px; }

        .cd-gauge-stack { grid-template-columns: 1fr; }

        .cd-gauge-body {
            grid-template-columns: minmax(0,1fr) minmax(105px,.55fr);
            gap: 8px;
            padding: 10px;
        }

        .cd-gauge-stage { width: 178px; }

        .cd-gauge-stage svg { max-height: 94px; }

        .cd-gauge-scale { font-size: 28px; }

        .cd-gauge-value {
            margin-top: 15px;
            font-size: clamp(27px,6vw,32px);
        }

        .cd-gauge-stat:first-child .cd-gauge-stat-value {
            font-size: 19px;
        }

        .cd-year-summary {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .cd-month-grid {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .cd-recent-grid {
            grid-template-columns: repeat(2,minmax(0,1fr));
        }

        .cd-day { border-bottom: 1px solid #edf2f8; }
    }

    @media (max-width: 430px) {
        .cd-gauge-body { grid-template-columns: 1fr; }

        .cd-gauge-stage {
            width: 100%;
            max-width: 190px;
        }

        .cd-gauge-stage svg {
            height: auto;
            max-height: 100px;
        }

        .cd-gauge-scale { font-size: 28px; }

        .cd-gauge-value {
            margin-top: 15px;
            font-size: clamp(27px,8vw,32px);
        }

        .cd-gauge-stat { min-height: 58px; }

        .cd-month-grid { grid-template-columns: 1fr; }

        .cd-date-form input,
        .cd-date-form select { flex-basis: 100%; }
    }

    @media (prefers-reduced-motion: reduce) {
        .cd-page *,
        .cd-page *::before,
        .cd-page *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }
    }


    /* =========================================================
       FINAL VISUAL ALIGNMENT — MATCH SUPER ADMIN DASHBOARD
       ========================================================= */
    .cd-page {
        background: #f3f6fa;
        color: #14243d;
    }

    .cd-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        min-height: 136px;
        padding: 27px clamp(22px, 2.5vw, 36px);
        border: 1px solid rgba(120, 158, 207, .24);
        border-radius: 16px;
        background: linear-gradient(112deg, #172b49 0%, #1d3d66 54%, #284f7d 100%);
        box-shadow: 0 10px 26px rgba(22, 48, 82, .14), inset 0 1px 0 rgba(255,255,255,.06);
    }

    .cd-header::before,
    .cd-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        pointer-events: none;
        border: 1px solid rgba(178, 207, 240, .10);
        border-radius: 50%;
    }

    .cd-header::before {
        width: 350px;
        height: 350px;
        top: -205px;
        right: 10%;
        box-shadow:
            0 0 0 42px rgba(178, 207, 240, .045),
            0 0 0 84px rgba(178, 207, 240, .025);
    }

    .cd-header::after {
        width: 250px;
        height: 250px;
        top: -155px;
        right: 25%;
        border-color: rgba(178, 207, 240, .075);
    }

    .cd-header > div:first-child,
    .cd-header-profile {
        position: relative;
        z-index: 1;
    }

    .cd-eyebrow {
        color: #b9cde7;
        font-size: 10px;
        font-weight: 650;
        letter-spacing: .11em;
    }

    .cd-title {
        color: #fff;
        font-size: 29px;
        font-weight: 750;
        letter-spacing: -.03em;
    }

    .cd-subtitle {
        color: #d5e2f2;
        font-size: 13px;
    }

    /* No card, border, or framed panel around the counsellor name/team. */
    .cd-header-profile {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 13px;
        min-width: 0;
        padding: 0;
        border: 0 !important;
        border-radius: 0;
        background: transparent !important;
        box-shadow: none !important;
    }

    .cd-profile-name {
        color: #fff;
        font-size: 15px;
        line-height: 1.25;
        font-weight: 750;
        letter-spacing: -.01em;
    }

    .cd-profile-team {
        display: block;
        margin-top: 4px;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #c8d8eb;
        font-size: 11px;
        line-height: 1.3;
        font-weight: 450;
        letter-spacing: .01em;
        text-transform: none;
    }

    /* KPI cards follow the Super Admin scorecard treatment. */
    .cd-kpi {
        min-height: 112px;
        padding: 18px 19px 16px;
        border: 1px solid #e0e8f2;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(37, 65, 103, .055);
    }

    .cd-kpi::before {
        z-index: 1;
        height: 4px;
        background: #64748b;
    }

    .cd-kpi::after {
        content: "";
        position: absolute;
        z-index: 0;
        top: -48px;
        right: -48px;
        width: 104px;
        height: 104px;
        border-radius: 50%;
        background: #f2f6fc;
        pointer-events: none;
    }

    .cd-kpi:nth-child(1)::before { background: #64748b; }
    .cd-kpi:nth-child(2)::before { background: #356cfb; }
    .cd-kpi:nth-child(3)::before { background: #159b72; }
    .cd-kpi:nth-child(4)::before { background: #e9971e; }

    .cd-kpi > * {
        position: relative;
        z-index: 2;
    }

    .cd-kpi-label {
        color: #64748b;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: .075em;
    }

    .cd-kpi-value {
        color: #172b49;
        font-size: 27px;
        font-weight: 650;
    }

    .cd-kpi-note {
        color: #8192aa;
        font-size: 9px;
    }

    .cd-card {
        border: 1px solid #e0e8f2;
        border-radius: 14px;
        box-shadow: 0 6px 18px rgba(37, 65, 103, .05);
    }

    .cd-card-header {
        padding: 13px 16px;
        border-bottom-color: #edf2f8;
    }

    .cd-card-title {
        color: #172f50;
        font-size: 13px;
        font-weight: 650;
    }

    @media (max-width: 760px) {
        .cd-header {
            min-height: 0;
            padding: 22px 20px;
        }

        .cd-header-profile {
            width: auto;
            justify-content: flex-start;
            align-self: flex-start;
        }
    }



    /* =========================================================
       FINAL FIX — CLEAN COUNSELLOR IDENTITY & GAUGE READABILITY
       ========================================================= */
    .cd-header-profile {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        min-width: 0;
        padding: 0;
        border: 0 !important;
        border-radius: 0;
        background: transparent !important;
        box-shadow: none !important;
        text-align: right;
    }

    /* The initials tile is intentionally removed from the header. */

    .cd-profile-name {
        color: #fff;
        font-size: 16px;
        line-height: 1.25;
        font-weight: 750;
        letter-spacing: -.01em;
    }

    .cd-profile-team {
        display: block;
        margin-top: 5px;
        padding: 0;
        border: 0;
        border-radius: 0;
        background: transparent;
        color: #c8d8eb;
        font-size: 12px;
        line-height: 1.3;
        font-weight: 450;
        letter-spacing: .01em;
        text-transform: none;
    }

    /* Remove the small filled boxes around 0 and 100%. */
    .cd-gauge-scale-pill {
        display: none;
    }

    .cd-gauge-stage {
        width: 178px;
        gap: 0;
    }

    .cd-gauge-stage svg {
        width: 100%;
        height: auto;
        max-height: 102px;
        overflow: visible;
    }

    .cd-gauge-scale {
        fill: #294f79;
        font-family: inherit;
        font-size: 34px;
        font-weight: 750;
    }

    /* This value is a separate block AFTER the SVG, below the arc. */
    .cd-gauge-value {
        position: static;
        display: block;
        transform: none;
        margin: 13px 0 0;
        padding: 0 4px;
        color: #315b88;
        font-size: clamp(32px, 2.35vw, 36px);
        line-height: 1.12;
        font-weight: 300 !important;
        letter-spacing: -.015em;
        font-variant-numeric: tabular-nums;
        text-align: center;
        white-space: nowrap;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    /* Keep both monthly and yearly gauge percentages light, including responsive views. */
    .cd-gauge-stage > .cd-gauge-value {
        font-weight: 300 !important;
    }

    .cd-gauge-value.muted {
        color: #9aa8ba;
        font-size: 30px;
    }

    .cd-gauge-status {
        margin-top: 9px;
    }

    @media (max-width: 1150px) {
        .cd-gauge-stage { width: 178px; }
        .cd-gauge-stage svg { max-height: 102px; }
        .cd-gauge-scale { font-size: 34px; }
        .cd-gauge-value { margin-top: 13px; font-size: clamp(30px, 3.2vw, 35px); }
    }

    @media (max-width: 760px) {
        .cd-header-profile {
            width: auto;
            min-width: 0;
            align-self: flex-end;
            justify-content: flex-end;
            margin-left: auto;
        }

        .cd-gauge-stage { width: 178px; }
        .cd-gauge-stage svg { max-height: 102px; }
        .cd-gauge-scale { font-size: 34px; }
        .cd-gauge-value { margin-top: 13px; font-size: clamp(29px, 7vw, 34px); }
    }

    @media (max-width: 430px) {
        .cd-gauge-stage { width: 190px; max-width: 100%; }
        .cd-gauge-stage svg { max-height: 108px; }
        .cd-gauge-scale { font-size: 34px; }
        .cd-gauge-value { margin-top: 13px; font-size: clamp(29px, 8vw, 34px); }
    }

    /* Interactive academic-year month cards */
    .cd-month-card[data-month-selector] {
        position: relative;
        cursor: pointer;
        text-align: left;
        transition: transform .16s ease, box-shadow .16s ease, outline-color .16s ease;
    }

    .cd-month-card[data-month-selector]:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(35,69,116,.09);
    }

    /* Month selection should not add the distracting blue focus ring.
       Keyboard users still get a restrained neutral focus indicator. */
    .cd-month-card[data-month-selector]:focus {
        outline: none;
    }

    .cd-month-card[data-month-selector]:focus-visible {
        outline: 2px solid rgba(100,116,139,.55);
        outline-offset: 2px;
    }

    .cd-month-card.is-selected {
        outline: none;
        outline-offset: 0;
        box-shadow: 0 3px 10px rgba(35,69,116,.045);
    }

    .cd-month-card.none,
    .cd-month-card.upcoming {
        border-top-color: #cbd5e1;
    }

    .cd-month-card.none .cd-month-progress-fill,
    .cd-month-card.upcoming .cd-month-progress-fill {
        background: #cbd5e1;
    }

    .cd-month-card.upcoming .cd-month-status-badge,
    .cd-month-card.none .cd-month-status-badge {
        background: #f1f5f9;
        color: #64748b;
    }

    .cd-percentage.over { color: #0f9488; }
    .cd-status-badge.over { background: #ecfeff; color: #0f766e; }



    /* Match the gauge percentage size to the Target / Achieved / Remaining figures.
       Keep the light font weight requested, and apply after responsive rules. */
    .cd-gauge-stage > .cd-gauge-value:not(.muted) {
        /* Match the green Achieved statistic exactly. */
        color: #21805d !important;
        font-size: 18px !important;
        font-weight: 550 !important;
        line-height: 1.05 !important;
        letter-spacing: 0 !important;
        font-variant-numeric: tabular-nums;
    }

    .cd-gauge-stage > .cd-gauge-value.muted {
        color: #9aa8ba !important;
        font-size: 18px !important;
        font-weight: 550 !important;
        line-height: 1.05 !important;
        letter-spacing: 0 !important;
    }



    /* Center the team label directly beneath the counsellor name. */
    .cd-header-profile > div {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .cd-header-profile .cd-profile-name,
    .cd-header-profile .cd-profile-team {
        text-align: center;
    }


    /* FINAL HEADER REFINEMENT — slimmer hero banner */
    .cd-header {
        min-height: 108px !important;
        padding: 18px clamp(22px, 2.5vw, 36px) !important;
    }

    @media (max-width: 760px) {
        .cd-header {
            min-height: 0 !important;
            padding: 16px 18px !important;
            gap: 12px !important;
        }
    }



    /* =========================================================
       MY TL & TEAM — additive portfolio section
       Uses the existing counsellor dashboard card language.
       ========================================================= */
    .cd-team-card {
        margin-bottom: 15px;
        overflow: hidden;
    }

    .cd-team-body {
        padding: 14px 16px 16px;
    }

    .cd-team-topline {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 13px;
    }

    .cd-team-leader {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .cd-team-leader-mark {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #d8e5f5;
        border-radius: 11px;
        background: #edf4ff;
        color: #315b88;
        font-size: 13px;
        font-weight: 750;
    }

    .cd-team-leader-label {
        color: #8a99ad;
        font-size: 8px;
        font-weight: 650;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .cd-team-leader-name {
        margin-top: 3px;
        color: #1b2b45;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.3;
    }

    .cd-team-role-pill {
        display: inline-flex;
        align-items: center;
        min-height: 24px;
        padding: 0 9px;
        border: 1px solid #dce8f7;
        border-radius: 999px;
        background: #f4f8ff;
        color: #41658f;
        font-size: 8px;
        font-weight: 700;
        white-space: nowrap;
    }

    .cd-team-transfer-note {
        margin: 0 0 13px;
        padding: 9px 11px;
        border: 1px solid #dce8f7;
        border-radius: 9px;
        background: #f6f9ff;
        color: #526b8c;
        font-size: 9px;
        line-height: 1.5;
    }

    .cd-team-transfer-note strong { color: #294f79; }

    .cd-team-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 14px;
    }

    .cd-team-summary-item {
        min-width: 0;
        padding: 10px 11px;
        border: 1px solid #e3eaf4;
        border-radius: 9px;
        background: #f8faff;
    }

    .cd-team-summary-label {
        display: block;
        margin-bottom: 5px;
        color: #8494aa;
        font-size: 7px;
        font-weight: 650;
        letter-spacing: .065em;
        text-transform: uppercase;
    }

    .cd-team-summary-value {
        display: block;
        color: #1b2b45;
        font-size: 18px;
        font-weight: 650;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .cd-team-summary-item.achieved .cd-team-summary-value { color: #21805d; }
    .cd-team-summary-item.percentage .cd-team-summary-value { color: #315b88; }

    .cd-team-roster-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
        color: #526176;
        font-size: 9px;
        font-weight: 700;
    }

    .cd-team-roster-count {
        color: #8a99ad;
        font-size: 8px;
        font-weight: 500;
    }

    .cd-team-roster {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .cd-team-member {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        min-width: 0;
        padding: 9px 10px;
        border: 1px solid #e6edf6;
        border-radius: 9px;
        background: #fff;
    }

    .cd-team-member.is-self {
        border-color: #cbdcf5;
        background: #f7faff;
    }

    .cd-team-member-main { min-width: 0; }

    .cd-team-member-name {
        overflow: hidden;
        color: #263750;
        font-size: 9px;
        font-weight: 650;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cd-team-member-program {
        overflow: hidden;
        margin-top: 3px;
        color: #94a3b8;
        font-size: 7px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cd-team-you {
        flex: 0 0 auto;
        padding: 3px 6px;
        border-radius: 999px;
        background: #eaf2ff;
        color: #315b88;
        font-size: 7px;
        font-weight: 750;
    }

    .cd-team-footnote {
        margin-top: 10px;
        color: #94a3b8;
        font-size: 7.5px;
        line-height: 1.45;
    }

    @media (max-width: 900px) {
        .cd-team-roster { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 600px) {
        .cd-team-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .cd-team-roster { grid-template-columns: 1fr; }
        .cd-team-body { padding: 12px; }
    }



    /* =========================================================
       TL CARD — SOFT, FRIENDLY IDENTITY PANEL
       ========================================================= */
    .cd-team-card {
        margin-bottom: 15px;
        overflow: hidden;
        border: 1px solid #e0e8f2;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(37, 65, 103, .045);
    }

    /* The TL section has no separate title row; the profile is the only content. */
    .cd-team-card .cd-team-body {
        padding: 12px 16px 13px;
    }

    .cd-team-card .cd-team-body {
        padding: 11px 16px 13px;
    }

    .cd-tl-profile {
        position: relative;
        display: flex;
        min-height: 78px;
        align-items: center;
        gap: 14px;
        overflow: hidden;
        padding: 12px 15px;
        border: 1px solid #e4eaf7;
        border-radius: 12px;
        background: linear-gradient(110deg, #f2f7ff 0%, #f8f7ff 58%, #fff8fc 100%);
    }

    /* A larger, professional identity tile replaces the decorative heart. */
    .cd-tl-avatar {
        position: relative;
        z-index: 1;
        display: flex;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        align-items: center;
        justify-content: center;
        border: 1px solid #d9e5f6;
        border-radius: 13px;
        background: linear-gradient(145deg, #e5efff 0%, #edf0ff 100%);
        color: #345f91;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.85), 0 3px 8px rgba(46,83,132,.06);
    }

    .cd-tl-avatar svg {
        display: block;
        width: 23px;
        height: 23px;
        stroke: currentColor;
        stroke-width: 1.7;
        fill: none;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .cd-tl-profile::after {
        content: "";
        position: absolute;
        top: -36px;
        right: 42px;
        width: 92px;
        height: 92px;
        border: 1px solid rgba(125, 151, 201, .10);
        border-radius: 50%;
        box-shadow: 0 0 0 13px rgba(125, 151, 201, .035);
        pointer-events: none;
    }

    .cd-tl-info {
        position: relative;
        z-index: 1;
        display: flex;
        min-width: 0;
        flex-direction: column;
    }

    /* Keep the label crisp and dark, with regular/medium typography. */
    .cd-tl-label {
        color: #111827;
        font-size: 9px;
        font-weight: 500;
        letter-spacing: .055em;
        line-height: 1.25;
        text-transform: uppercase;
    }

    .cd-tl-name-row {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: 7px;
        margin-top: 4px;
    }

    .cd-tl-name {
        overflow: hidden;
        color: #111827;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.3;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cd-tl-empty {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 13px;
        border: 1px dashed #dce6f3;
        border-radius: 11px;
        background: #f9fbff;
    }

    .cd-tl-empty-icon {
        display: flex;
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #edf4ff;
        color: #7893c0;
        font-size: 16px;
    }

    .cd-tl-empty-title {
        color: #405672;
        font-size: 11px;
        font-weight: 500;
    }

    .cd-tl-empty-copy {
        margin-top: 3px;
        color: #91a0b4;
        font-size: 9px;
        font-weight: 400;
        line-height: 1.4;
    }

    @media (max-width: 520px) {
        .cd-team-card .cd-team-body { padding: 10px 11px 12px; }
        .cd-tl-profile { min-height: 70px; gap: 10px; padding: 10px; }
        .cd-tl-avatar { width: 44px; height: 44px; flex-basis: 44px; }
        .cd-tl-avatar svg { width: 21px; height: 21px; }
    }



    /* =========================================================
       PERFORMANCE PANEL HEIGHT BALANCE — DESKTOP
       Keep the existing two-column dashboard layout, but make the
       Monthly and Academic Year gauge cards share the full height
       of the Academic Year Progress panel.
       Tablet and mobile layouts continue using the existing rules.
       ========================================================= */
    @media (min-width: 1151px) {
        .cd-main-grid {
            align-items: stretch;
        }

        .cd-gauge-stack {
            height: 100%;
            min-height: 0;
            align-self: stretch;
            grid-template-rows: repeat(2, minmax(0, 1fr));
        }

        .cd-gauge-stack > .cd-gauge-card {
            display: flex;
            min-height: 0;
            height: 100%;
            flex-direction: column;
        }

        .cd-gauge-stack > .cd-gauge-card > .cd-gauge-body {
            flex: 1 1 auto;
            min-height: 0;
            grid-template-rows: minmax(0, 1fr) auto;
            align-content: stretch;
        }

        .cd-gauge-stack .cd-gauge-stats {
            min-height: 0;
            grid-template-rows: repeat(3, minmax(0, 1fr));
            align-content: stretch;
        }

        .cd-gauge-stack .cd-gauge-stat {
            display: flex;
            min-height: 0;
            flex-direction: column;
            justify-content: center;
        }

        .cd-gauge-stack .cd-gauge-footnote {
            align-self: end;
            padding-top: 8px;
        }
    }



    /* APPLICATION RULES HEADER ALIGNMENT — shared with QA and Super Admin */
    .cd-header .cd-header-actions {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex: 0 0 auto;
        gap: 14px;
        min-width: 0;
    }

    .cd-header .cd-header-actions .cd-header-profile {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        margin: 0;
    }

    @media (max-width: 760px) {
        .cd-header .cd-header-actions {
            align-self: flex-end;
            width: auto;
            max-width: 100%;
            flex-wrap: wrap;
            gap: 12px;
        }
    }

</style>
@endpush

@section('content')

@php
    /* RECENT DAILY CHART DATA */
    $recentDailyMap = $recentDailyTotals->mapWithKeys(function ($row) {
        return [
            \Carbon\Carbon::parse($row->application_date)->format('Y-m-d') => (int) $row->total,
        ];
    });

    $recentDailyDays = collect(range(6, 0))->map(function ($offset) use ($selectedDate, $recentDailyMap) {
        $date = \Carbon\Carbon::parse($selectedDate)->subDays($offset);
        $key = $date->format('Y-m-d');

        return [
            'date' => $date,
            'value' => (int) ($recentDailyMap[$key] ?? 0),
        ];
    });

    // Scale the last-seven-days heatmap against the highest daily count
    // within this seven-day window. This is display-only; totals stay unchanged.
    $recentDailyMaximum = max(0, (int) $recentDailyDays->max('value'));

    /* GAUGE HELPERS */
    $monthlyPercentage = $monthlyAchievementPercentage;
    $yearlyPercentage = $yearlyAchievementPercentage;

    // Academic year runs October through September. This order is used to
    // distinguish elapsed/current months from future months in the RAG cards.
    $academicYearMonthOrder = [10, 11, 12, 1, 2, 3, 4, 5, 6, 7, 8, 9];
    $academicYearStartYear = (int) $selectedMonth->month >= 10
        ? (int) $selectedMonth->year
        : (int) $selectedMonth->year - 1;

    // Default the monthly gauge and month-card RAG to the real current month
    // whenever the selected academic year contains today's date.
    $today = now();
    $currentAcademicYearStartYear = $today->month >= 10
        ? (int) $today->year
        : (int) $today->year - 1;
    $currentAcademicMonthPosition = array_search((int) $today->month, $academicYearMonthOrder, true);
    $selectedAcademicMonthPosition = $currentAcademicYearStartYear === $academicYearStartYear
        ? $currentAcademicMonthPosition
        : array_search((int) $selectedMonth->month, $academicYearMonthOrder, true);
    $selectedAcademicMonthPosition = $selectedAcademicMonthPosition === false ? 0 : $selectedAcademicMonthPosition;

    $monthlyGaugeProgress = max(0, min(100, (float) $monthlyPercentage));
    $yearlyGaugeProgress = max(0, min(100, (float) $yearlyPercentage));

    $monthlyGaugeClass = $monthlyTarget <= 0
        ? 'none'
        : ($monthlyPercentage >= 110 ? 'over' : ($monthlyPercentage >= 90 ? 'green' : ($monthlyPercentage >= 60 ? 'amber' : 'red')));

    $monthlyStatus = !$academicYear
        ? 'No Active Academic Year'
        : ($monthlyTarget <= 0 ? 'Monthly Target Pending' : ($monthlyPercentage >= 110 ? 'Over Achieved' : ($monthlyPercentage >= 90 ? 'Target Achieved' : ($monthlyPercentage >= 60 ? 'Approaching Target' : 'Behind Target'))));

    $yearlyGaugeClass = $yearlyTarget <= 0
        ? 'none'
        : ($yearlyPercentage >= 110 ? 'over' : ($yearlyPercentage >= 90 ? 'green' : ($yearlyPercentage >= 60 ? 'amber' : 'red')));

    $yearlyStatus = $yearlyTarget <= 0
        ? 'Target Not Configured'
        : ($yearlyPercentage >= 110 ? 'Over Achieved' : ($yearlyPercentage >= 90 ? 'Target Achieved' : ($yearlyPercentage >= 60 ? 'Approaching Target' : 'Behind Target')));

@endphp

<div class="cd-page">

    {{-- HEADER --}}
    <header class="cd-header">
        <div>
            <h1 class="cd-title">My Performance Dashboard</h1>
            <p class="cd-subtitle">Track your applications, target achievement and academic-year performance.</p>
        </div>

        <div class="cd-header-actions">
            @include('application-rules.partials.shortcut', ['appearance' => 'dark'])

            <div class="cd-header-profile">
                <div>
                    <div class="cd-profile-name">{{ $counsellor->name }}</div>
                    <div class="cd-profile-team">{{ $counsellor->team?->name ?? 'No Team Assigned' }}</div>
                </div>
            </div>
        </div>
    </header>

    {{-- DATE SELECTOR --}}
    <div class="cd-date-bar">
        <div class="cd-date-copy">
            <strong>Performance as of {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</strong>
            <span>Academic Year: {{ $academicYear->name ?? '—' }}</span>
        </div>

        <form method="GET" action="{{ route('dashboard.counsellor') }}" class="cd-date-form">
            <select name="academic_year" aria-label="Academic Year" onchange="this.form.submit()">
                @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ (string) $selectedAcademicYearId === (string) $year->id ? 'selected' : '' }}>
                        {{ $year->name }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="date" value="{{ $selectedDate }}" max="{{ now()->toDateString() }}">
            <button type="submit">View</button>
        </form>
    </div>

    {{-- KPI CARDS --}}
    <div class="cd-kpis">
        <div class="cd-kpi">
            <div class="cd-kpi-label">Today's Applications</div>
            <div class="cd-kpi-value">{{ number_format($selectedDayApplications) }}</div>
            <div class="cd-kpi-note">Applications recorded for selected date</div>
        </div>

        <div class="cd-kpi">
            <div class="cd-kpi-label">Monthly Applications</div>
            <div class="cd-kpi-value">{{ number_format($monthlyAchieved) }}</div>
            <div class="cd-kpi-note">Cumulative current-month achievement</div>
        </div>

        <div class="cd-kpi">
            <div class="cd-kpi-label">Monthly Remaining</div>
            <div class="cd-kpi-value">{{ number_format($monthlyRemaining) }}</div>
            <div class="cd-kpi-note">Applications remaining to monthly target</div>
        </div>

        <div class="cd-kpi">
            <div class="cd-kpi-label">Academic Year Applications</div>
            <div class="cd-kpi-value">{{ number_format($yearlyAchieved) }}</div>
            <div class="cd-kpi-note">Cumulative academic-year achievement</div>
        </div>
    </div>



    {{-- TL information --}}
    @php
        $teamLeader = $tlTeamContext['tl'] ?? null;
    @endphp

    <section class="cd-card cd-team-card" aria-label="Team leader details">
        <div class="cd-team-body">
            @if($teamLeader)
                <div class="cd-tl-profile">
                    <div class="cd-tl-avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="3.5"></circle>
                            <path d="M5 20c.6-3.4 3.2-5.2 7-5.2s6.4 1.8 7 5.2"></path>
                        </svg>
                    </div>
                    <div class="cd-tl-info">
                        <span class="cd-tl-label" id="cdTlLabel">YOUR TEAM LEADER</span>
                        <div class="cd-tl-name-row">
                            <div class="cd-tl-name">{{ $teamLeader->name }}</div>
                        </div>
                    </div>
                </div>
            @else
                <div class="cd-tl-empty" aria-labelledby="cdTlEmptyTitle">
                    <span class="cd-tl-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="3.5"></circle>
                            <path d="M5 20c.6-3.4 3.2-5.2 7-5.2s6.4 1.8 7 5.2"></path>
                        </svg>
                    </span>
                    <div>
                        <div class="cd-tl-empty-title" id="cdTlEmptyTitle">No TL assigned yet</div>
                        <div class="cd-tl-empty-copy">Your team leader details will appear here once assigned.</div>
                    </div>
                </div>
            @endif
        </div>
    </section>


    {{-- PERFORMANCE GAUGES + ACADEMIC YEAR TREND --}}
    <div class="cd-main-grid">
        <div class="cd-gauge-stack">

            {{-- MONTHLY GAUGE --}}
            <div class="cd-card cd-gauge-card status-{{ $monthlyGaugeClass }}" id="cdMonthlyGaugeCard">
                <div class="cd-card-header">
                    <h2 class="cd-card-title">Monthly Performance</h2>
                    <span class="cd-card-caption" id="cdMonthlyCaption">{{ $selectedMonth->format('F Y') }}</span>
                </div>

                <div class="cd-gauge-body">
                    <div
                        id="cdMonthlyGaugeStage"
                        class="cd-gauge-stage {{ $monthlyTarget > 0 && $monthlyPercentage >= 100 ? 'is-celebratable' : '' }}"
                        data-monthly-gauge-stage
                        data-celebration-trigger
                        data-can-celebrate="{{ $monthlyTarget > 0 && $monthlyPercentage >= 100 ? 'true' : 'false' }}"
                        data-celebration-label="Monthly performance"
                        role="button"
                        tabindex="{{ $monthlyTarget > 0 && $monthlyPercentage >= 100 ? '0' : '-1' }}"
                        aria-disabled="{{ $monthlyTarget > 0 && $monthlyPercentage >= 100 ? 'false' : 'true' }}"
                        aria-label="Celebrate monthly target achievement"
                    >
                        <svg viewBox="0 0 420 240" role="img" aria-label="Monthly performance gauge">
                            <path d="M 45 180 A 155 155 0 0 1 355 180" class="cd-gauge-track {{ $monthlyGaugeClass }}" pathLength="1000" />

                            <path
                                d="M 45 180 A 155 155 0 0 1 355 180"
                                id="cdMonthlyGaugeProgress"
                                class="cd-gauge-progress {{ $monthlyGaugeClass }}"
                                pathLength="1000"
                                style="stroke-dasharray: {{ number_format($monthlyGaugeProgress * 10, 2, '.', '') }} 1000;"
                            />

                            <g id="cdMonthlyNeedle" transform="rotate(-90 200 180)" style="{{ $monthlyTarget > 0 ? '' : 'display:none;' }}">
                                <line x1="200" y1="180" x2="200" y2="83" class="cd-gauge-needle" />
                                <circle cx="200" cy="180" r="5.5" class="cd-gauge-center" />
                            </g>
                            <text x="45" y="225" text-anchor="middle" class="cd-gauge-scale">0</text>
                            <text x="355" y="225" text-anchor="middle" class="cd-gauge-scale">100%</text>
                        </svg>

                        <div id="cdMonthlyValue" class="cd-gauge-value {{ $monthlyTarget <= 0 ? 'muted' : '' }}">
                            @if($monthlyTarget > 0)
                                {{ number_format($monthlyPercentage, 1) }}%
                            @else
                                —
                            @endif
                        </div>

                        <div id="cdMonthlyStatus" class="cd-gauge-status {{ $monthlyGaugeClass }}">
                            {{ $monthlyStatus }}
                        </div>
                    </div>

                    <div class="cd-gauge-stats">
                        <div class="cd-gauge-stat">
                            <div class="cd-gauge-stat-label">Target</div>
                            <div class="cd-gauge-stat-value" id="cdMonthlyTargetValue">
                                @if($monthlyTarget > 0)
                                    {{ number_format($monthlyTarget) }}
                                @else
                                    —
                                @endif
                            </div>
                            <div class="cd-gauge-stat-note" id="cdMonthlyTargetNote">
                                @if($monthlyTarget > 0)
                                    Monthly target
                                @elseif(!$academicYear)
                                    No active academic year
                                @else
                                    Awaiting management target
                                @endif
                            </div>
                        </div>

                        <div class="cd-gauge-stat">
                            <div class="cd-gauge-stat-label">Achieved</div>
                            <div class="cd-gauge-stat-value" id="cdMonthlyAchievedValue">{{ number_format($monthlyAchieved) }}</div>
                            <div class="cd-gauge-stat-note">Applications</div>
                        </div>

                        <div class="cd-gauge-stat">
                            <div class="cd-gauge-stat-label">Remaining</div>
                            <div class="cd-gauge-stat-value" id="cdMonthlyRemainingValue">
                                @if($monthlyTarget > 0)
                                    {{ number_format($monthlyRemaining) }}
                                @else
                                    —
                                @endif
                            </div>
                            <div class="cd-gauge-stat-note" id="cdMonthlyRemainingNote">
                                @if($monthlyTarget > 0)
                                    To target
                                @else
                                    Target required
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="cd-gauge-footnote" id="cdMonthlyFootnote">
                        @if($monthlyTarget > 0)
                            {{ number_format($monthlyAchieved) }} of {{ number_format($monthlyTarget) }} applications achieved for {{ $selectedMonth->format('F Y') }}.
                        @elseif(!$academicYear)
                            No active academic year is configured for {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}.
                        @else
                            Monthly target has not yet been assigned by management for this period.
                        @endif
                    </div>
                </div>
            </div>

            {{-- YEARLY GAUGE --}}
            <div class="cd-card cd-gauge-card status-{{ $yearlyGaugeClass }}">
                <div class="cd-card-header">
                    <h2 class="cd-card-title">Academic Year Performance</h2>
                    <span class="cd-card-caption">{{ $academicYear->name ?? '—' }}</span>
                </div>

                <div class="cd-gauge-body">
                    <div
                        class="cd-gauge-stage {{ $yearlyTarget > 0 && $yearlyPercentage >= 100 ? 'is-celebratable' : '' }}"
                        @if($yearlyTarget > 0 && $yearlyPercentage >= 100)
                            data-celebration-trigger
                            data-celebration-label="Academic year performance"
                            role="button"
                            tabindex="0"
                            aria-label="Celebrate academic-year target achievement"
                        @endif
                    >
                        <svg viewBox="0 0 420 240" role="img" aria-label="Academic year performance gauge">
                            <path d="M 45 180 A 155 155 0 0 1 355 180" class="cd-gauge-track {{ $yearlyGaugeClass }}" pathLength="1000" />

                            <path
                                d="M 45 180 A 155 155 0 0 1 355 180"
                                class="cd-gauge-progress {{ $yearlyGaugeClass }}"
                                pathLength="1000"
                                style="stroke-dasharray: {{ number_format($yearlyGaugeProgress * 10, 2, '.', '') }} 1000;"
                            />

                            @if($yearlyTarget > 0)
                                <g id="cdYearlyNeedle" transform="rotate(-90 200 180)">
                                    <line x1="200" y1="180" x2="200" y2="83" class="cd-gauge-needle" />
                                    <circle cx="200" cy="180" r="5.5" class="cd-gauge-center" />
                                </g>
                            @endif
                            <text x="45" y="225" text-anchor="middle" class="cd-gauge-scale">0</text>
                            <text x="355" y="225" text-anchor="middle" class="cd-gauge-scale">100%</text>
                        </svg>

                        <div class="cd-gauge-value {{ $yearlyTarget <= 0 ? 'muted' : '' }}">
                            @if($yearlyTarget > 0)
                                {{ number_format($yearlyPercentage, 1) }}%
                            @else
                                —
                            @endif
                        </div>

                        <div class="cd-gauge-status {{ $yearlyGaugeClass }}">
                            {{ $yearlyStatus }}
                        </div>
                    </div>

                    <div class="cd-gauge-stats">
                        <div class="cd-gauge-stat">
                            <div class="cd-gauge-stat-label">Yearly Target</div>
                            <div class="cd-gauge-stat-value">{{ number_format($yearlyTarget) }}</div>
                            <div class="cd-gauge-stat-note">Your academic-year target</div>
                        </div>

                        <div class="cd-gauge-stat">
                            <div class="cd-gauge-stat-label">Achieved</div>
                            <div class="cd-gauge-stat-value">{{ number_format($yearlyAchieved) }}</div>
                            <div class="cd-gauge-stat-note">Applications</div>
                        </div>

                        <div class="cd-gauge-stat">
                            <div class="cd-gauge-stat-label">Remaining</div>
                            <div class="cd-gauge-stat-value">{{ number_format($yearlyRemaining) }}</div>
                            <div class="cd-gauge-stat-note">To target</div>
                        </div>
                    </div>

                    <div class="cd-gauge-footnote">
                        @if($yearlyTarget > 0)
                            {{ number_format($yearlyAchieved) }} of {{ number_format($yearlyTarget) }} applications achieved through {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}.
                        @else
                            Academic-year target has not been configured.
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: ACADEMIC YEAR PROGRESS --}}
        <div class="cd-card cd-trend-card">
            <div class="cd-card-header">
                <div>
                    <h2 class="cd-card-title">Academic Year Progress</h2>
                    <div class="cd-trend-subtitle">Your monthly target and achievement · October to September</div>
                </div>
                <span class="cd-card-caption">{{ $academicYear->name ?? '—' }}</span>
            </div>

            @if($academicYearPerformance->isEmpty())
                <div class="cd-empty">No academic-year target data available.</div>
            @else
                @php
                    $totalYearlyTarget = (float) $academicYearPerformance->sum('target');
                    $totalYearlyAchieved = (float) $academicYearPerformance->sum('achieved');
                    $totalYearlyRemaining = max($totalYearlyTarget - $totalYearlyAchieved, 0);

                    $totalYearlyPercentage = $totalYearlyTarget > 0
                        ? round(($totalYearlyAchieved / $totalYearlyTarget) * 100, 1)
                        : 0;
                @endphp

                <div class="cd-year-summary">
                    <div class="cd-year-summary-item">
                        <span class="cd-year-summary-label">Yearly Target</span>
                        <strong>{{ number_format($totalYearlyTarget) }}</strong>
                    </div>

                    <div class="cd-year-summary-item">
                        <span class="cd-year-summary-label">Achieved</span>
                        <strong>{{ number_format($totalYearlyAchieved) }}</strong>
                    </div>

                    <div class="cd-year-summary-item">
                        <span class="cd-year-summary-label">Remaining</span>
                        <strong>{{ number_format($totalYearlyRemaining) }}</strong>
                    </div>

                    <div class="cd-year-summary-item emphasis">
                        <span class="cd-year-summary-label">Completion</span>
                        <strong>{{ number_format($totalYearlyPercentage, 1) }}%</strong>
                    </div>
                </div>

                <div class="cd-month-grid">
                    @foreach($academicYearPerformance as $row)
                        @php
                            $target = (float) $row['target'];
                            $achieved = (float) $row['achieved'];
                            $percentage = $target > 0 ? round(($achieved / $target) * 100, 1) : 0;

                            // Row month values are supplied as month names/abbreviations.
                            $monthNumber = (int) \Carbon\Carbon::parse((string) $row['month'] . ' 1')->month;
                            $monthPosition = array_search($monthNumber, $academicYearMonthOrder, true);
                            $monthIsPastOrCurrent = $monthPosition !== false && $monthPosition <= $selectedAcademicMonthPosition;
                            $monthIsSelected = $monthPosition !== false && $monthPosition === $selectedAcademicMonthPosition;
                            $monthCalendarYear = $monthNumber >= 10 ? $academicYearStartYear : $academicYearStartYear + 1;
                            $monthLabel = \Carbon\Carbon::create($monthCalendarYear, $monthNumber, 1)->format('F Y');

                            // Future months remain neutral. Only elapsed/current months use RAG.
                            if (!$monthIsPastOrCurrent) {
                                $monthStatus = 'Upcoming';
                                $monthStatusClass = 'none';
                            } elseif ($target <= 0) {
                                $monthStatus = 'Target Pending';
                                $monthStatusClass = 'none';
                            } elseif ($percentage >= 110) {
                                $monthStatus = 'Over Achieved';
                                $monthStatusClass = 'over';
                            } elseif ($percentage >= 90) {
                                $monthStatus = 'Target Achieved';
                                $monthStatusClass = 'green';
                            } elseif ($percentage >= 60) {
                                $monthStatus = 'Approaching';
                                $monthStatusClass = 'amber';
                            } else {
                                $monthStatus = 'Behind Target';
                                $monthStatusClass = 'red';
                            }

                            $progressWidth = $monthIsPastOrCurrent && $target > 0
                                ? min($percentage, 100)
                                : 0;
                        @endphp

                        <div
                            class="cd-month-card {{ $monthStatusClass }} {{ $monthIsSelected ? 'is-selected' : '' }}"
                            data-month-selector
                            data-month-position="{{ $monthPosition === false ? -1 : $monthPosition }}"
                            data-is-current-month="{{ ($currentAcademicYearStartYear === $academicYearStartYear && $monthNumber === (int) $today->month) ? 'true' : 'false' }}"
                            data-month-label="{{ $monthLabel }}"
                            data-month-target="{{ $target }}"
                            data-month-achieved="{{ $achieved }}"
                            data-month-percentage="{{ $percentage }}"
                            data-month-elapsed="{{ $monthIsPastOrCurrent ? 'true' : 'false' }}"
                            role="button"
                            tabindex="0"
                            aria-pressed="{{ $monthIsSelected ? 'true' : 'false' }}"
                            aria-label="Show {{ $monthLabel }} performance"
                        >
                            <div class="cd-month-card-top">
                                <div class="cd-month-card-name">{{ strtoupper($row['month']) }}</div>
                                <div class="cd-month-card-percent">
                                    @if($target > 0)
                                        {{ number_format($percentage, 1) }}%
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>

                            <div class="cd-month-card-stats">
                                <div>
                                    <span>Target</span>
                                    <strong>
                                        @if($target > 0)
                                            {{ number_format($target) }}
                                        @else
                                            —
                                        @endif
                                    </strong>
                                </div>

                                <div>
                                    <span>Achieved</span>
                                    <strong>{{ number_format($achieved) }}</strong>
                                </div>
                            </div>

                            <div class="cd-month-progress-track">
                                <div class="cd-month-progress-fill" style="width: {{ $progressWidth }}%;"></div>
                            </div>

                            <div class="cd-month-card-footer">
                                <span class="cd-month-status-badge">{{ $monthStatus }}</span>

                                @if($target > 0)
                                    <span class="cd-month-remaining">
                                        {{ number_format(max($target - $achieved, 0)) }} remaining
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="cd-month-grid-note">
                    Each month shows your personal target, achievement and progress for {{ $academicYear->name ?? 'the selected academic year' }}.
                </div>
            @endif
        </div>
    </div>

    {{-- MONTHLY BREAKDOWN --}}
    <div class="cd-card cd-breakdown-card">
        <div class="cd-card-header">
            <h2 class="cd-card-title">Academic Year Monthly Breakdown</h2>
            <span class="cd-card-caption">October → September</span>
        </div>

        @if($academicYearPerformance->isEmpty())
            <div class="cd-empty">No monthly target or achievement data available.</div>
        @else
            <div class="cd-breakdown-wrap">
                <table class="cd-breakdown-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Target</th>
                            <th>Achieved</th>
                            <th>Remaining</th>
                            <th>Achievement</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($academicYearPerformance as $row)
                            @php
                                $breakdownMonthNumber = (int) \Carbon\Carbon::parse((string) $row['month'] . ' 1')->month;
                                $breakdownMonthPosition = array_search($breakdownMonthNumber, $academicYearMonthOrder, true);
                                $breakdownIsElapsed = $breakdownMonthPosition !== false
                                    && $breakdownMonthPosition <= $selectedAcademicMonthPosition;

                                if (!$breakdownIsElapsed) {
                                    $rowStatusClass = 'none';
                                    $rowStatus = 'Upcoming';
                                    $rowRagClass = 'upcoming';
                                } elseif ($row['target'] <= 0) {
                                    $rowStatusClass = 'none';
                                    $rowStatus = 'Not Configured';
                                    $rowRagClass = 'neutral';
                                } elseif ($row['percentage'] >= 110) {
                                    $rowStatusClass = 'over';
                                    $rowStatus = 'Over Achieved';
                                    $rowRagClass = 'over';
                                } elseif ($row['percentage'] >= 90) {
                                    $rowStatusClass = 'green';
                                    $rowStatus = 'Target Achieved';
                                    $rowRagClass = 'green';
                                } elseif ($row['percentage'] >= 60) {
                                    $rowStatusClass = 'amber';
                                    $rowStatus = 'Approaching';
                                    $rowRagClass = 'amber';
                                } else {
                                    $rowStatusClass = 'red';
                                    $rowStatus = 'Behind';
                                    $rowRagClass = 'red';
                                }
                            @endphp
                            <tr class="rag-row-{{ $rowRagClass }}">
                                <td>
                                    <span class="cd-month-name">{{ $row['month'] }}</span>
                                </td>
                                <td>{{ number_format($row['target']) }}</td>
                                <td>{{ number_format($row['achieved']) }}</td>
                                <td>{{ number_format(max($row['target'] - $row['achieved'], 0)) }}</td>

                                <td>
                                    <span class="cd-percentage {{ $rowStatusClass }}">
                                        @if($row['target'] > 0)
                                            {{ number_format($row['percentage'], 1) }}%
                                        @else
                                            —
                                        @endif
                                    </span>
                                </td>

                                <td>
                                    <span class="cd-status-badge {{ $rowStatusClass }}">
                                        {{ $rowStatus }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{-- RECENT DAILY ACTIVITY --}}
    <div class="cd-card cd-recent-card">
        <div class="cd-card-header">
            <h2 class="cd-card-title">Recent Daily Applications</h2>
            <span class="cd-card-caption">Last 7 days</span>
        </div>

        <div class="cd-recent-grid">
            @foreach($recentDailyDays as $day)
                @php
                    $dailyValue = (int) $day['value'];
                    $dailyRatio = $recentDailyMaximum > 0
                        ? ($dailyValue / $recentDailyMaximum)
                        : 0;

                    if ($dailyValue <= 0) {
                        $dailyHeatClass = 'heat-0';
                    } elseif ($dailyRatio <= 0.25) {
                        $dailyHeatClass = 'heat-1';
                    } elseif ($dailyRatio <= 0.50) {
                        $dailyHeatClass = 'heat-2';
                    } elseif ($dailyRatio <= 0.75) {
                        $dailyHeatClass = 'heat-3';
                    } else {
                        $dailyHeatClass = 'heat-4';
                    }
                @endphp

                <div
                    class="cd-day {{ $dailyHeatClass }}"
                    data-daily-feedback
                    data-daily-value="{{ $dailyValue }}"
                    data-daily-date="{{ $day['date']->format('D, d M') }}"
                    role="button"
                    tabindex="0"
                    aria-label="{{ $dailyValue > 0
                        ? 'View congratulations for ' . number_format($dailyValue) . ' applications on ' . $day['date']->format('d M Y')
                        : 'View daily application update for ' . $day['date']->format('d M Y') }}"
                >
                    <div class="cd-day-label">{{ $day['date']->format('D') }}</div>
                    <div class="cd-day-value">{{ number_format($dailyValue) }}</div>
                    <div class="cd-day-note">{{ $day['date']->format('d M') }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Shared overlay for daily-application hover feedback and target celebrations. --}}
<div
        class="cd-screen-celebration"
        id="cdScreenCelebration"
        aria-hidden="true"
    >
        <canvas class="cd-celebration-canvas" id="cdCelebrationCanvas" aria-hidden="true"></canvas>

        <div class="cd-success-popup is-success" id="cdSuccessPopup" role="status" aria-live="polite">
            <h2 class="cd-success-title">Congratulations!</h2>
            <p class="cd-success-copy">You've achieved your performance target.</p>
        </div>
</div>

{{-- GAUGE JAVASCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    function moveNeedle(id, percentage) {
        const needle = document.getElementById(id);
        if (!needle) return;

        const value = Math.max(0, Math.min(Number(percentage) || 0, 100));
        const rotation = -90 + ((value / 100) * 180);

        needle.style.transition = 'transform 1100ms cubic-bezier(.2,.8,.2,1)';
        needle.setAttribute('transform', `rotate(${rotation} 200 180)`);
    }

    moveNeedle('cdMonthlyNeedle', {{ $monthlyPercentage }});
    moveNeedle('cdYearlyNeedle', {{ $yearlyPercentage }});

    const celebrationOverlay = document.getElementById('cdScreenCelebration');
    const popup = document.getElementById('cdSuccessPopup');
    const popupTitle = popup ? popup.querySelector('.cd-success-title') : null;
    const popupCopy = popup ? popup.querySelector('.cd-success-copy') : null;
    const celebrationCanvas = document.getElementById('cdCelebrationCanvas');
    const confettiContext = celebrationCanvas ? celebrationCanvas.getContext('2d') : null;

    let hideOverlayTimer = null;
    let hideDailyFallbackTimer = null;
    let dailyFeedbackActive = false;
    let confettiFrame = null;
    let confettiInterval = null;
    let confettiParticles = [];
    let confettiActive = false;
    let canvasWidth = 0;
    let canvasHeight = 0;
    let canvasDpr = 1;

    function resizeConfettiCanvas() {
        if (!celebrationCanvas || !confettiContext) return;

        canvasDpr = Math.min(window.devicePixelRatio || 1, 2);
        canvasWidth = window.innerWidth;
        canvasHeight = window.innerHeight;

        celebrationCanvas.width = Math.round(canvasWidth * canvasDpr);
        celebrationCanvas.height = Math.round(canvasHeight * canvasDpr);
        celebrationCanvas.style.width = canvasWidth + 'px';
        celebrationCanvas.style.height = canvasHeight + 'px';

        confettiContext.setTransform(canvasDpr, 0, 0, canvasDpr, 0, 0);
    }

    function addConfettiBurst(originX, direction) {
        const colors = ['#3b82f6', '#60a5fa', '#14b8a6', '#34d399', '#fbbf24', '#fb7185', '#a78bfa'];
        const pieces = 18;

        for (let i = 0; i < pieces; i++) {
            const angle = direction === 'left'
                ? (-Math.PI * 0.43) + Math.random() * 0.45
                : (-Math.PI * 0.98) + Math.random() * 0.45;

            const speed = 3.5 + Math.random() * 5.5;

            confettiParticles.push({
                x: originX + (Math.random() * 14 - 7),
                y: canvasHeight * (0.68 + Math.random() * 0.12),
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - (1.5 + Math.random() * 2.2),
                gravity: 0.09 + Math.random() * 0.06,
                drag: 0.994,
                width: 4 + Math.random() * 4,
                height: 6 + Math.random() * 7,
                rotation: Math.random() * Math.PI * 2,
                rotationSpeed: (Math.random() - 0.5) * 0.18,
                sway: Math.random() * Math.PI * 2,
                swaySpeed: 0.025 + Math.random() * 0.04,
                life: 95 + Math.floor(Math.random() * 60),
                color: colors[Math.floor(Math.random() * colors.length)]
            });
        }
    }

    function drawConfetti() {
        if (!confettiActive || !confettiContext) return;

        confettiContext.clearRect(0, 0, canvasWidth, canvasHeight);

        confettiParticles = confettiParticles.filter(function (piece) {
            piece.vy += piece.gravity;
            piece.vx *= piece.drag;
            piece.x += piece.vx + Math.sin(piece.sway) * 0.5;
            piece.y += piece.vy;
            piece.sway += piece.swaySpeed;
            piece.rotation += piece.rotationSpeed;
            piece.life -= 1;

            if (
                piece.life <= 0 ||
                piece.y > canvasHeight + 24 ||
                piece.x < -30 ||
                piece.x > canvasWidth + 30
            ) {
                return false;
            }

            confettiContext.save();
            confettiContext.globalAlpha = Math.min(1, piece.life / 22);
            confettiContext.translate(piece.x, piece.y);
            confettiContext.rotate(piece.rotation);
            confettiContext.fillStyle = piece.color;
            confettiContext.fillRect(
                -piece.width / 2,
                -piece.height / 2,
                piece.width,
                piece.height
            );
            confettiContext.restore();

            return true;
        });

        confettiFrame = window.requestAnimationFrame(drawConfetti);
    }

    function stopConfetti() {
        confettiActive = false;

        if (confettiInterval !== null) window.clearInterval(confettiInterval);
        if (confettiFrame !== null) window.cancelAnimationFrame(confettiFrame);

        confettiInterval = null;
        confettiFrame = null;
        confettiParticles = [];

        if (confettiContext && celebrationCanvas) {
            confettiContext.clearRect(0, 0, canvasWidth, canvasHeight);
        }
    }

    function startConfetti() {
        if (!celebrationCanvas || !confettiContext) return;

        stopConfetti();
        resizeConfettiCanvas();
        confettiActive = true;

        addConfettiBurst(16, 'left');
        addConfettiBurst(canvasWidth - 16, 'right');

        confettiInterval = window.setInterval(function () {
            addConfettiBurst(16, 'left');
            addConfettiBurst(canvasWidth - 16, 'right');
        }, 780);

        confettiFrame = window.requestAnimationFrame(drawConfetti);
    }

    if (celebrationCanvas) {
        window.addEventListener('resize', function () {
            if (confettiActive) resizeConfettiCanvas();
        });
    }

    function playCelebration() {
        if (!celebrationOverlay || !popup) return;

        // A target celebration takes priority over any daily hover message.
        dailyFeedbackActive = false;
        window.clearTimeout(hideDailyFallbackTimer);
        window.clearTimeout(hideOverlayTimer);
        stopConfetti();

        popup.classList.remove('is-no-activity');
        popup.classList.add('is-success');
        if (popupTitle) popupTitle.textContent = 'Congratulations!';
        if (popupCopy) popupCopy.textContent = "You've achieved your performance target.";

        celebrationOverlay.classList.add('is-visible');
        celebrationOverlay.setAttribute('aria-hidden', 'false');

        popup.classList.remove('is-showing');
        void popup.offsetWidth;
        popup.classList.add('is-showing');

        startConfetti();

        hideOverlayTimer = window.setTimeout(function () {
            popup.classList.remove('is-showing');
            celebrationOverlay.classList.remove('is-visible');
            celebrationOverlay.setAttribute('aria-hidden', 'true');
            stopConfetti();
        }, 5000);
    }

    function showDailyApplicationFeedback(count, dateLabel) {
        if (!celebrationOverlay || !popup) return;

        dailyFeedbackActive = true;
        window.clearTimeout(hideDailyFallbackTimer);
        window.clearTimeout(hideOverlayTimer);
        stopConfetti();

        const hasApplications = count > 0;

        popup.classList.toggle('is-no-activity', !hasApplications);
        popup.classList.toggle('is-success', hasApplications);

        if (popupTitle) {
            popupTitle.textContent = hasApplications
                ? 'Well done!'
                : 'No applications';
        }

        if (popupCopy) {
            popupCopy.textContent = hasApplications
                ? count.toLocaleString() + ' applications · ' + dateLabel + '.'
                : 'No applications · ' + dateLabel + '. Try tomorrow!';
        }

        celebrationOverlay.classList.add('is-visible');
        celebrationOverlay.setAttribute('aria-hidden', 'false');

        popup.classList.remove('is-showing');
        void popup.offsetWidth;
        popup.classList.add('is-showing');
    }

    function hideDailyApplicationFeedback() {
        if (!dailyFeedbackActive || !celebrationOverlay || !popup) return;

        dailyFeedbackActive = false;
        window.clearTimeout(hideDailyFallbackTimer);
        popup.classList.remove('is-showing');
        celebrationOverlay.classList.remove('is-visible');
        celebrationOverlay.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-daily-feedback]').forEach(function (dayCard) {
        function showFeedback() {
            const count = Math.max(0, Number(dayCard.dataset.dailyValue) || 0);
            const dateLabel = dayCard.dataset.dailyDate || 'that day';
            showDailyApplicationFeedback(count, dateLabel);
        }

        const supportsHover = window.matchMedia &&
            window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        if (supportsHover) {
            // Desktop: display the feedback only while the pointer is over this day.
            dayCard.addEventListener('mouseenter', showFeedback);
            dayCard.addEventListener('mouseleave', hideDailyApplicationFeedback);
        } else {
            // Touch screens do not have hover, so keep a short tap-based fallback.
            dayCard.addEventListener('click', function () {
                showFeedback();
                window.clearTimeout(hideDailyFallbackTimer);
                hideDailyFallbackTimer = window.setTimeout(
                    hideDailyApplicationFeedback,
                    3000
                );
            });
        }

        // Keyboard users get the same information while the tile has visible focus.
        dayCard.addEventListener('focus', function () {
            if (dayCard.matches(':focus-visible')) showFeedback();
        });
        dayCard.addEventListener('blur', hideDailyApplicationFeedback);

        dayCard.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                showFeedback();
            }
        });
    });

    // Month cards and speedometers can request the same compact feedback popup.
    window.addEventListener('cd:counsellor-celebrate', playCelebration);

    document.querySelectorAll('[data-celebration-trigger]').forEach(function (speedometer) {
        function celebrateWhenEligible() {
            if (speedometer.dataset.canCelebrate === 'false') return;
            playCelebration();
        }

        speedometer.addEventListener('click', celebrateWhenEligible);

        speedometer.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                celebrateWhenEligible();
            }
        });
    });
});
</script>

{{-- MONTH CARD → MONTHLY GAUGE INTERACTION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthCards = Array.from(document.querySelectorAll('[data-month-selector]'));
    if (!monthCards.length) return;

    const gaugeCard = document.getElementById('cdMonthlyGaugeCard');
    const gaugeStage = document.getElementById('cdMonthlyGaugeStage');
    const gaugeProgress = document.getElementById('cdMonthlyGaugeProgress');
    const gaugeTrack = document.querySelector('#cdMonthlyGaugeCard .cd-gauge-track');
    const gaugeNeedle = document.getElementById('cdMonthlyNeedle');
    const gaugeValue = document.getElementById('cdMonthlyValue');
    const gaugeStatus = document.getElementById('cdMonthlyStatus');
    const monthCaption = document.getElementById('cdMonthlyCaption');
    const targetValue = document.getElementById('cdMonthlyTargetValue');
    const targetNote = document.getElementById('cdMonthlyTargetNote');
    const achievedValue = document.getElementById('cdMonthlyAchievedValue');
    const remainingValue = document.getElementById('cdMonthlyRemainingValue');
    const remainingNote = document.getElementById('cdMonthlyRemainingNote');
    const footnote = document.getElementById('cdMonthlyFootnote');

    const selectionStorageKey = 'ccCounsellorSelectedMonth:' + window.location.pathname + window.location.search;
    const numberFormat = new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 });
    const percentageFormat = new Intl.NumberFormat('en-IN', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1
    });
    const statusClasses = ['none', 'red', 'amber', 'green', 'over'];

    function getStatus(target, achieved, monthElapsed) {
        if (!monthElapsed) return { label: 'Upcoming', className: 'none' };
        if (target <= 0) return { label: 'Monthly Target Pending', className: 'none' };

        const percentage = (achieved / target) * 100;
        if (percentage >= 110) return { label: 'Over Achieved', className: 'over' };
        if (percentage >= 90) return { label: 'Target Achieved', className: 'green' };
        if (percentage >= 60) return { label: 'Approaching Target', className: 'amber' };
        return { label: 'Behind Target', className: 'red' };
    }

    function updateMonthlyGauge(card, triggerCelebration) {
        triggerCelebration = triggerCelebration === true;
        const target = Math.max(0, Number(card.dataset.monthTarget) || 0);
        const achieved = Math.max(0, Number(card.dataset.monthAchieved) || 0);
        const percentage = target > 0 ? (achieved / target) * 100 : 0;
        const remaining = Math.max(target - achieved, 0);
        const label = card.dataset.monthLabel || 'Selected month';
        const monthElapsed = card.dataset.monthElapsed === 'true';
        const status = getStatus(target, achieved, monthElapsed);
        const progress = monthElapsed ? Math.max(0, Math.min(percentage, 100)) : 0;
        const canCelebrate = monthElapsed && target > 0 && percentage >= 100;

        if (monthCaption) monthCaption.textContent = label;

        if (gaugeValue) {
            gaugeValue.textContent = target > 0 ? percentageFormat.format(percentage) + '%' : '—';
            gaugeValue.classList.toggle('muted', target <= 0);
        }

        if (gaugeStatus) {
            gaugeStatus.textContent = status.label;
            statusClasses.forEach(function (className) {
                gaugeStatus.classList.remove(className);
            });
            gaugeStatus.classList.add(status.className);
        }

        if (gaugeCard) {
            statusClasses.forEach(function (className) {
                gaugeCard.classList.remove('status-' + className);
            });
            gaugeCard.classList.add('status-' + status.className);
        }

        if (gaugeTrack) {
            statusClasses.forEach(function (className) {
                gaugeTrack.classList.remove(className);
            });
            gaugeTrack.classList.add(status.className);
        }

        if (gaugeProgress) {
            statusClasses.forEach(function (className) {
                gaugeProgress.classList.remove(className);
            });
            gaugeProgress.classList.add(status.className);
            gaugeProgress.style.strokeDasharray = (progress * 10).toFixed(2) + ' 1000';
        }

        if (gaugeNeedle) {
            if (target > 0) {
                const rotation = -90 + ((progress / 100) * 180);
                gaugeNeedle.style.display = '';
                gaugeNeedle.style.transition = 'transform 900ms cubic-bezier(.2,.8,.2,1)';
                gaugeNeedle.setAttribute('transform', 'rotate(' + rotation + ' 200 180)');
            } else {
                gaugeNeedle.style.display = 'none';
            }
        }

        if (targetValue) targetValue.textContent = target > 0 ? numberFormat.format(target) : '—';
        if (targetNote) targetNote.textContent = target > 0 ? 'Monthly target' : 'Awaiting management target';
        if (achievedValue) achievedValue.textContent = numberFormat.format(achieved);
        if (remainingValue) remainingValue.textContent = target > 0 ? numberFormat.format(remaining) : '—';
        if (remainingNote) remainingNote.textContent = target > 0 ? 'To target' : 'Target required';

        if (footnote) {
            if (!monthElapsed) {
                footnote.textContent = 'Upcoming month · RAG performance will appear when this month begins.';
            } else if (target > 0) {
                footnote.textContent = numberFormat.format(achieved) + ' of ' + numberFormat.format(target) + ' applications achieved for ' + label + '.';
            } else {
                footnote.textContent = 'Monthly target has not yet been assigned for ' + label + '.';
            }
        }

        if (gaugeStage) {
            gaugeStage.dataset.canCelebrate = canCelebrate ? 'true' : 'false';
            gaugeStage.classList.toggle('is-celebratable', canCelebrate);
            gaugeStage.setAttribute('aria-disabled', canCelebrate ? 'false' : 'true');
            gaugeStage.setAttribute('tabindex', canCelebrate ? '0' : '-1');
        }

        monthCards.forEach(function (monthCard) {
            const selected = monthCard === card;
            monthCard.classList.toggle('is-selected', selected);
            monthCard.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });

        try {
            sessionStorage.setItem(selectionStorageKey, card.dataset.monthPosition || '');
        } catch (error) {
            // The dashboard still works when browser storage is unavailable.
        }

        // Celebrate only after an actual user selection, never on initial page load.
        // Reaching 100% or more qualifies; upcoming months remain ineligible.
        if (triggerCelebration && canCelebrate) {
            window.dispatchEvent(new Event('cd:counsellor-celebrate'));
        }
    }

    monthCards.forEach(function (card) {
        card.addEventListener('click', function () {
            updateMonthlyGauge(card, true);
        });

        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                updateMonthlyGauge(card, true);
            }
        });
    });

    // Always show the real current calendar month on initial page load.
    // A user's month click changes the gauge during the current page session,
    // but a fresh page load starts again on the current month.
    const initialCard = monthCards.find(function (card) {
        return card.dataset.isCurrentMonth === 'true';
    }) || monthCards.find(function (card) {
        return card.classList.contains('is-selected');
    }) || monthCards[0];

    updateMonthlyGauge(initialCard);
});
</script>

{{-- DASHBOARD AUTO REFRESH --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const REFRESH_INTERVAL = 30000;
    const IDLE_GRACE_PERIOD = 5000;

    const scrollStorageKey = 'ccDashboardScroll:' + window.location.pathname + window.location.search;

    let lastInteractionAt = Date.now();
    let formDirty = false;

    function markInteraction() {
        lastInteractionAt = Date.now();
    }

    ['mousedown', 'touchstart', 'keydown', 'scroll'].forEach(function (eventName) {
        window.addEventListener(eventName, markInteraction, { passive: true });
    });

    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('input', function () {
            formDirty = true;
            markInteraction();
        });

        form.addEventListener('change', function () {
            formDirty = true;
            markInteraction();
        });
    });

    let savedScroll = null;

    try {
        savedScroll = sessionStorage.getItem(scrollStorageKey);
    } catch (error) {
        /* storage may be disabled */
    }

    if (savedScroll !== null) {
        try {
            sessionStorage.removeItem(scrollStorageKey);
        } catch (error) {
            /* storage may be disabled */
        }

        requestAnimationFrame(function () {
            window.scrollTo(0, Number(savedScroll) || 0);
        });
    }

    function shouldRefresh() {
        if (document.hidden || formDirty) return false;

        if ((Date.now() - lastInteractionAt) < IDLE_GRACE_PERIOD) {
            return false;
        }

        if (document.getElementById('cdQaNotificationModal')) {
            return false;
        }

        const congratulationsPopup = document.getElementById('cdScreenCelebration');

        if (
            congratulationsPopup &&
            congratulationsPopup.classList.contains('is-visible')
        ) {
            return false;
        }

        return true;
    }

    window.setInterval(function () {
        if (!shouldRefresh()) return;

        try {
            sessionStorage.setItem(
                scrollStorageKey,
                String(window.scrollY || window.pageYOffset || 0)
            );
        } catch (error) {
            /* storage may be disabled */
        }

        window.location.reload();
    }, REFRESH_INTERVAL);
});
</script>

@endsection
