@extends('layouts.app')

@section('title', 'Unassigned Balances')

@section('content')

<div class="unassigned-page">
    <style>
        .unassigned-page {
            --ub-ink: #172033;
            --ub-muted: #667085;
            --ub-line: #e5eaf1;
            --ub-soft: #f7f9fc;
            --ub-primary: #2457a7;
            --ub-primary-dark: #19457f;
            --ub-green: #087a55;
            --ub-orange: #a65b0a;
            color: var(--ub-ink);
            padding: 8px 0 28px;
        }
        .unassigned-page * { box-sizing: border-box; }
        .ub-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 22px;
        }
        .ub-eyebrow {
            color: var(--ub-primary);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-bottom: 7px;
        }
        .ub-title {
            color: var(--ub-ink);
            font-size: clamp(23px, 3vw, 30px);
            font-weight: 800;
            line-height: 1.2;
            margin: 0;
        }
        .ub-subtitle {
            color: var(--ub-muted);
            font-size: 13px;
            line-height: 1.6;
            margin: 7px 0 0;
            max-width: 760px;
        }
        .ub-access-note {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #d8e5f7;
            border-radius: 999px;
            background: #f3f7fd;
            color: #234f8b;
            padding: 9px 13px;
            font-size: 12px;
            font-weight: 700;
        }
        .ub-access-note span:first-child {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #2d75c7;
        }
        .ub-alert {
            border: 1px solid transparent;
            border-radius: 12px;
            margin: 0 0 16px;
            padding: 12px 15px;
            font-size: 13px;
            line-height: 1.5;
        }
        .ub-alert-success { background: #eefaf4; border-color: #bce8cf; color: #17633f; }
        .ub-alert-error { background: #fff2f1; border-color: #f1c6c2; color: #a3312a; }
        .ub-summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
            margin-bottom: 18px;
        }
        .ub-summary-card {
            background: #fff;
            border: 1px solid var(--ub-line);
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(16, 24, 40, .035);
            min-width: 0;
            padding: 16px 17px;
        }
        .ub-summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
        }
        .ub-summary-label { color: var(--ub-muted); font-size: 12px; font-weight: 700; }
        .ub-summary-tag {
            border-radius: 999px;
            background: #f0f4fa;
            color: #43536b;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .04em;
            padding: 5px 8px;
            text-transform: uppercase;
        }
        .ub-summary-main {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }
        .ub-metric-value { color: var(--ub-ink); font-size: 20px; font-weight: 800; line-height: 1.2; }
        .ub-metric-caption { color: var(--ub-muted); font-size: 10px; margin-top: 5px; }
        .ub-summary-card.target { border-top: 3px solid #3971b9; }
        .ub-summary-card.achievement { border-top: 3px solid #15936b; }
        .ub-summary-card.combined { border-top: 3px solid #8a6ab7; }
        .ub-filter-panel {
            background: #fff;
            border: 1px solid var(--ub-line);
            border-radius: 14px;
            margin-bottom: 20px;
            padding: 15px;
        }
        .ub-filter-heading { color: var(--ub-ink); font-size: 13px; font-weight: 800; margin: 0 0 12px; }
        .ub-filter-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr 1fr auto auto;
            align-items: end;
            gap: 10px;
        }
        .ub-field label {
            color: #526078;
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin: 0 0 6px;
        }
        .ub-field select, .ub-field input {
            background: #fff;
            border: 1px solid #d8dee8;
            border-radius: 9px;
            color: var(--ub-ink);
            display: block;
            font: inherit;
            font-size: 12px;
            min-height: 39px;
            outline: none;
            padding: 8px 10px;
            width: 100%;
        }
        .ub-field select:focus, .ub-field input:focus { border-color: #7ba2d7; box-shadow: 0 0 0 3px rgba(55, 111, 183, .10); }
        .ub-btn {
            align-items: center;
            border: 1px solid transparent;
            border-radius: 9px;
            cursor: pointer;
            display: inline-flex;
            font-size: 12px;
            font-weight: 800;
            justify-content: center;
            min-height: 39px;
            padding: 8px 13px;
            text-decoration: none;
            white-space: nowrap;
        }
        .ub-btn-primary { background: var(--ub-primary); color: #fff; }
        .ub-btn-primary:hover { background: var(--ub-primary-dark); color: #fff; }
        .ub-btn-light { background: #fff; border-color: #d8dee8; color: #46546a; }
        .ub-btn-light:hover { background: #f7f9fc; color: var(--ub-ink); }
        .ub-team-section {
            background: #fff;
            border: 1px solid var(--ub-line);
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(16, 24, 40, .035);
            margin-bottom: 17px;
            overflow: hidden;
        }
        .ub-team-header {
            align-items: center;
            background: #f8fafd;
            border-bottom: 1px solid var(--ub-line);
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            justify-content: space-between;
            padding: 15px 17px;
        }
        .ub-team-title { color: var(--ub-ink); font-size: 15px; font-weight: 800; margin: 0; }
        .ub-team-subtitle { color: var(--ub-muted); font-size: 11px; margin-top: 4px; }
        .ub-team-pools { display: flex; flex-wrap: wrap; gap: 8px; }
        .ub-pool-chip {
            background: #fff;
            border: 1px solid var(--ub-line);
            border-radius: 999px;
            color: #526078;
            font-size: 10px;
            padding: 6px 9px;
        }
        .ub-pool-chip strong { color: var(--ub-ink); margin-left: 4px; }
        .ub-table-wrap { overflow-x: auto; width: 100%; }
        .ub-table { border-collapse: collapse; min-width: 1060px; width: 100%; }
        .ub-table th {
            background: #fff;
            color: #748096;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .045em;
            padding: 11px 12px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .ub-table td { border-top: 1px solid #edf0f5; color: #344054; font-size: 12px; padding: 13px 12px; vertical-align: middle; }
        .ub-table tbody tr:hover { background: #fbfcfe; }
        .ub-type-badge {
            border-radius: 999px;
            display: inline-block;
            font-size: 10px;
            font-weight: 800;
            padding: 5px 8px;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .ub-type-target { background: #edf4ff; color: #285b9d; }
        .ub-type-achievement { background: #eaf8f1; color: #087a55; }
        .ub-cell-main { color: var(--ub-ink); font-weight: 700; }
        .ub-cell-sub { color: #8791a2; font-size: 10px; margin-top: 4px; }
        .ub-number { font-variant-numeric: tabular-nums; font-weight: 800; white-space: nowrap; }
        .ub-number.available { color: var(--ub-green); }
        .ub-number.zero { color: #98a2b3; }
        .ub-allocation-form { display: grid; gap: 6px; min-width: 280px; }
        .ub-allocation-controls { align-items: center; display: grid; grid-template-columns: minmax(145px, 1fr) 82px auto; gap: 6px; }
        .ub-allocation-form select, .ub-allocation-form input {
            background: #fff;
            border: 1px solid #d8dee8;
            border-radius: 7px;
            color: var(--ub-ink);
            font: inherit;
            font-size: 11px;
            min-height: 34px;
            min-width: 0;
            padding: 6px 7px;
            width: 100%;
        }
        .ub-allocation-form select:focus, .ub-allocation-form input:focus { border-color: #7ba2d7; outline: 2px solid rgba(55, 111, 183, .10); }
        .ub-allocation-form .ub-btn { min-height: 34px; padding: 6px 9px; font-size: 10px; }
        .ub-allocation-form .ub-notes { display: block; }
        .ub-allocation-form .ub-btn:disabled { background: #e7ebf1; color: #98a2b3; cursor: not-allowed; }
        .ub-history-link { color: var(--ub-primary); font-size: 11px; font-weight: 800; text-decoration: none; white-space: nowrap; }
        .ub-history-link:hover { text-decoration: underline; }
        .ub-empty {
            background: #fff;
            border: 1px dashed #cbd5e1;
            border-radius: 15px;
            color: var(--ub-muted);
            padding: 35px 18px;
            text-align: center;
        }
        .ub-empty strong { color: var(--ub-ink); display: block; font-size: 14px; margin-bottom: 6px; }
        .ub-empty p { font-size: 12px; margin: 0; }
        .ub-footnote { color: #7b8798; font-size: 11px; line-height: 1.55; margin-top: 14px; }
        /* Group all monthly releases under one original counsellor profile. */
        .ub-counsellor-list { display: grid; gap: 10px; padding: 12px; }
        .ub-counsellor-card {
            background: #fff;
            border: 1px solid var(--ub-line);
            border-radius: 12px;
            overflow: hidden;
        }
        .ub-counsellor-summary {
            align-items: center;
            cursor: pointer;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            justify-content: space-between;
            list-style: none;
            min-height: 68px;
            padding: 12px 14px;
        }
        .ub-counsellor-summary::-webkit-details-marker { display: none; }
        .ub-counsellor-summary:hover { background: #fbfcfe; }
        .ub-counsellor-summary:focus-visible { outline: 2px solid #7ba2d7; outline-offset: -2px; }
        .ub-counsellor-identity { align-items: center; display: flex; gap: 11px; min-width: 220px; }
        .ub-counsellor-avatar {
            align-items: center;
            background: #edf4ff;
            border: 1px solid #d7e5fb;
            border-radius: 10px;
            color: #285b9d;
            display: inline-flex;
            flex: 0 0 36px;
            font-size: 12px;
            font-weight: 800;
            height: 36px;
            justify-content: center;
        }
        .ub-counsellor-name { color: var(--ub-ink); font-size: 13px; font-weight: 800; }
        .ub-counsellor-meta { color: var(--ub-muted); display: block; font-size: 11px; line-height: 1.45; margin-top: 3px; }
        .ub-counsellor-metrics { align-items: center; display: flex; flex: 1 1 420px; flex-wrap: wrap; gap: 8px; justify-content: flex-end; }
        .ub-mini-metric {
            background: #f7f9fc;
            border: 1px solid #e8edf4;
            border-radius: 8px;
            color: #586579;
            font-size: 10px;
            padding: 7px 9px;
            white-space: nowrap;
        }
        .ub-mini-metric strong { color: var(--ub-ink); font-size: 11px; margin-left: 4px; }
        .ub-mini-metric.available strong { color: var(--ub-green); }
        .ub-expand-label { color: var(--ub-primary); font-size: 11px; font-weight: 800; white-space: nowrap; }
        .ub-expand-label .ub-collapse-text { display: none; }
        .ub-counsellor-card[open] .ub-expand-label .ub-expand-text { display: none; }
        .ub-counsellor-card[open] .ub-expand-label .ub-collapse-text { display: inline; }
        .ub-counsellor-body { border-top: 1px solid var(--ub-line); padding: 13px 14px 14px; }
        .ub-counsellor-body-head {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .ub-counsellor-body-title { color: #526078; font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .ub-counsellor-table { min-width: 980px; }
        @media (max-width: 700px) {
            .ub-counsellor-summary { align-items: flex-start; }
            .ub-counsellor-metrics { justify-content: flex-start; }
        }
        @media (max-width: 950px) {
            .ub-summary-grid { grid-template-columns: 1fr; }
            .ub-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .ub-filter-grid .ub-filter-actions { grid-column: span 2; display: flex; gap: 8px; }
        }
        @media (max-width: 600px) {
            .ub-header { display: block; }
            .ub-access-note { margin-top: 14px; }
            .ub-filter-grid { grid-template-columns: 1fr; }
            .ub-filter-grid .ub-filter-actions { grid-column: auto; }
            .ub-summary-main { gap: 5px; }
            .ub-metric-value { font-size: 17px; }
            .ub-team-header { align-items: flex-start; }
        }


        /* ==============================================================
           UNASSIGNED BALANCES — MATCH COUNSELLORS PAGE UI
           Visual-only overrides. Blade data, permissions, routes and
           allocation behaviour remain unchanged.
           ============================================================== */
        .unassigned-page {
            --ub-ink: #172b49 !important;
            --ub-muted: #7185a5 !important;
            --ub-line: #dce7f7 !important;
            --ub-soft: #f3f6fc !important;
            --ub-primary: #315efb !important;
            --ub-primary-dark: #1d45c7 !important;
            color: #172b49 !important;
            max-width: 1600px !important;
            margin: 0 auto !important;
            padding: 10px 10px 30px !important;
            border-radius: 16px !important;
            background: linear-gradient(180deg, #f3f6fc 0%, #f7f9fd 48%, #f1f5fb 100%) !important;
            font-size: 12px !important;
            line-height: 1.45 !important;
            font-weight: 400 !important;
        }

        .unassigned-page,
        .unassigned-page * {
            box-sizing: border-box;
            font-weight: 400 !important;
        }

        /* Compact navy-to-blue page banner. */
        .unassigned-page .ub-header {
            position: relative !important;
            isolation: isolate !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 20px !important;
            min-height: 116px !important;
            margin: 0 0 18px !important;
            padding: 21px 26px !important;
            border: 1px solid #294d80 !important;
            border-radius: 15px !important;
            background: linear-gradient(110deg, #172f52 0%, #21477f 56%, #315efb 100%) !important;
            box-shadow: 0 9px 24px rgba(23, 45, 80, .13) !important;
        }
        .unassigned-page .ub-header::after {
            content: "" !important;
            position: absolute !important;
            z-index: -1 !important;
            width: 250px !important;
            height: 250px !important;
            top: -142px !important;
            right: 10% !important;
            border: 1px solid rgba(255,255,255,.13) !important;
            border-radius: 50% !important;
            background: rgba(255,255,255,.025) !important;
            box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 46px rgba(255,255,255,.022) !important;
            pointer-events: none !important;
        }
        .unassigned-page .ub-header > div:first-child {
            position: relative !important;
            z-index: 1 !important;
            min-width: 0 !important;
        }
        .unassigned-page .ub-eyebrow {
            margin: 0 0 5px !important;
            color: #a9caff !important;
            font-size: 9px !important;
            letter-spacing: .11em !important;
        }
        .unassigned-page .ub-title {
            margin: 0 !important;
            color: #fff !important;
            font-size: clamp(25px, 2.1vw, 29px) !important;
            font-weight: 500 !important;
            line-height: 1.2 !important;
            letter-spacing: -.025em !important;
        }
        .unassigned-page .ub-subtitle {
            max-width: 780px !important;
            margin: 7px 0 0 !important;
            color: #e2ebf8 !important;
            font-size: 12px !important;
            font-weight: 400 !important;
            line-height: 1.5 !important;
        }
        .unassigned-page .ub-access-note {
            position: relative !important;
            z-index: 1 !important;
            display: inline-flex !important;
            align-items: center !important;
            flex: 0 0 auto !important;
            gap: 9px !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            color: #eff6ff !important;
            font-size: 11px !important;
            white-space: nowrap !important;
        }
        .unassigned-page .ub-access-note span:first-child {
            width: 7px !important;
            height: 7px !important;
            flex: 0 0 7px !important;
            background: #34d399 !important;
            box-shadow: 0 0 0 4px rgba(52,211,153,.15) !important;
        }

        /* Alerts and summary cards. */
        .unassigned-page .ub-alert {
            margin-bottom: 14px !important;
            padding: 10px 13px !important;
            border-radius: 10px !important;
            font-size: 10px !important;
            line-height: 1.5 !important;
        }
        .unassigned-page .ub-summary-grid {
            gap: 10px !important;
            margin-bottom: 17px !important;
        }
        .unassigned-page .ub-summary-card {
            min-width: 0 !important;
            padding: 14px 15px !important;
            border: 1px solid #e2eaf5 !important;
            border-radius: 12px !important;
            background: linear-gradient(130deg, #f7faff 0%, #fff 78%) !important;
            box-shadow: 0 3px 10px rgba(37,99,235,.035) !important;
        }
        .unassigned-page .ub-summary-card.target { border-top: 3px solid #3975f6 !important; }
        .unassigned-page .ub-summary-card.achievement { border-top: 3px solid #15936b !important; }
        .unassigned-page .ub-summary-card.combined { border-top: 3px solid #8a6ab7 !important; }
        .unassigned-page .ub-summary-top {
            gap: 8px !important;
            margin-bottom: 11px !important;
        }
        .unassigned-page .ub-summary-label {
            color: #55739e !important;
            font-size: 9px !important;
        }
        .unassigned-page .ub-summary-tag {
            padding: 4px 7px !important;
            border: 1px solid #dce7f7 !important;
            background: #edf4ff !important;
            color: #587093 !important;
            font-size: 8px !important;
            letter-spacing: .04em !important;
        }
        .unassigned-page .ub-summary-main { gap: 8px !important; }
        .unassigned-page .ub-metric-value {
            color: #173b75 !important;
            font-size: clamp(19px, 1.8vw, 23px) !important;
            font-weight: 500 !important;
            letter-spacing: -.025em !important;
            line-height: 1.2 !important;
        }
        .unassigned-page .ub-metric-caption {
            margin-top: 4px !important;
            color: #8191a8 !important;
            font-size: 8px !important;
        }

        /* Filters and shared form controls. */
        .unassigned-page .ub-filter-panel {
            margin-bottom: 17px !important;
            padding: 14px 16px !important;
            border: 1px solid #dce7f7 !important;
            border-radius: 12px !important;
            background: linear-gradient(110deg, #edf4ff 0%, #f8fbff 42%, #fff 100%) !important;
            box-shadow: 0 5px 15px rgba(37,99,235,.045) !important;
        }
        .unassigned-page .ub-filter-heading {
            margin: 0 0 10px !important;
            color: #172b49 !important;
            font-size: 12px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-filter-grid { gap: 9px !important; }
        .unassigned-page .ub-field label {
            margin-bottom: 5px !important;
            color: #617895 !important;
            font-size: 8px !important;
            letter-spacing: .055em !important;
        }
        .unassigned-page .ub-field select,
        .unassigned-page .ub-field input,
        .unassigned-page .ub-allocation-form select,
        .unassigned-page .ub-allocation-form input {
            min-height: 38px !important;
            padding: 8px 10px !important;
            border: 1px solid #dce5f2 !important;
            border-radius: 8px !important;
            background: #fff !important;
            color: #263b59 !important;
            font-family: inherit !important;
            font-size: 10px !important;
            font-weight: 400 !important;
            line-height: 1.4 !important;
        }
        .unassigned-page .ub-field select:focus,
        .unassigned-page .ub-field input:focus,
        .unassigned-page .ub-allocation-form select:focus,
        .unassigned-page .ub-allocation-form input:focus {
            border-color: #86a1ff !important;
            box-shadow: 0 0 0 3px rgba(49,94,251,.10) !important;
            outline: none !important;
        }
        .unassigned-page .ub-btn {
            min-height: 36px !important;
            padding: 7px 11px !important;
            border-radius: 8px !important;
            font-family: inherit !important;
            font-size: 9px !important;
            font-weight: 500 !important;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease !important;
        }
        .unassigned-page .ub-btn-primary {
            border: 1px solid #2563eb !important;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important;
            color: #fff !important;
            box-shadow: 0 4px 10px rgba(37,99,235,.13) !important;
        }
        .unassigned-page .ub-btn-primary:hover {
            background: linear-gradient(135deg, #2563eb, #173fae) !important;
            color: #fff !important;
        }
        .unassigned-page .ub-btn-light {
            border: 1px solid #d6e2f2 !important;
            background: #fff !important;
            color: #526b91 !important;
        }

        /* Source-team sections and counsellor accordion cards. */
        .unassigned-page .ub-team-section {
            margin-bottom: 17px !important;
            border: 1px solid #dce7f7 !important;
            border-radius: 13px !important;
            background: #fff !important;
            box-shadow: 0 5px 15px rgba(27,48,87,.035) !important;
        }
        .unassigned-page .ub-team-header {
            padding: 14px 17px !important;
            border-bottom: 1px solid #e1ebfa !important;
            background: linear-gradient(110deg, #f0f5ff 0%, #fff 100%) !important;
        }
        .unassigned-page .ub-team-title {
            color: #172b49 !important;
            font-size: 14px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-team-subtitle {
            margin-top: 4px !important;
            color: #8191a8 !important;
            font-size: 9px !important;
        }
        .unassigned-page .ub-team-pools { gap: 7px !important; }
        .unassigned-page .ub-pool-chip {
            padding: 5px 8px !important;
            border: 1px solid #dce7f7 !important;
            border-radius: 8px !important;
            background: #f4f8ff !important;
            color: #587093 !important;
            font-size: 8px !important;
        }
        .unassigned-page .ub-pool-chip strong {
            color: #244d91 !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-counsellor-list {
            display: grid !important;
            gap: 9px !important;
            padding: 11px !important;
        }
        .unassigned-page .ub-counsellor-card {
            border: 1px solid #e1e9f4 !important;
            border-radius: 10px !important;
            background: #fff !important;
            box-shadow: 0 2px 8px rgba(37,99,235,.025) !important;
        }
        .unassigned-page .ub-counsellor-summary {
            min-height: 62px !important;
            gap: 12px !important;
            padding: 10px 12px !important;
        }
        .unassigned-page .ub-counsellor-summary:hover { background: #f5f8ff !important; }
        .unassigned-page .ub-counsellor-avatar {
            flex-basis: 34px !important;
            width: 34px !important;
            height: 34px !important;
            border: 1px solid #c9dcff !important;
            border-radius: 9px !important;
            background: linear-gradient(135deg, #e4efff, #cfe0ff) !important;
            color: #1d4ed8 !important;
            font-size: 11px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-counsellor-name {
            color: #172b49 !important;
            font-size: 11px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-counsellor-meta {
            margin-top: 3px !important;
            color: #8191a8 !important;
            font-size: 8px !important;
        }
        .unassigned-page .ub-counsellor-metrics { gap: 6px !important; }
        .unassigned-page .ub-mini-metric {
            padding: 6px 8px !important;
            border: 1px solid #e2eaf5 !important;
            border-radius: 7px !important;
            background: #f5f8ff !important;
            color: #587093 !important;
            font-size: 8px !important;
        }
        .unassigned-page .ub-mini-metric strong {
            color: #244d91 !important;
            font-size: 9px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-mini-metric.available strong { color: #16734d !important; }
        .unassigned-page .ub-expand-label {
            color: #2458c6 !important;
            font-size: 9px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-counsellor-body {
            padding: 11px 12px 12px !important;
            border-top: 1px solid #e1e9f4 !important;
            background: linear-gradient(180deg, #fbfdff 0%, #fff 100%) !important;
        }
        .unassigned-page .ub-counsellor-body-head { margin-bottom: 9px !important; }
        .unassigned-page .ub-counsellor-body-title {
            color: #617895 !important;
            font-size: 8px !important;
            letter-spacing: .055em !important;
        }

        /* Monthly detail tables. */
        .unassigned-page .ub-table-wrap {
            border: 1px solid #e1e9f4 !important;
            border-radius: 9px !important;
            background: #fff !important;
        }
        .unassigned-page .ub-table {
            color: #405572 !important;
            font-size: 9px !important;
        }
        .unassigned-page .ub-table th {
            padding: 9px 10px !important;
            border-bottom: 1px solid #d7e4f8 !important;
            background: #f3f7fd !important;
            color: #647895 !important;
            font-size: 8px !important;
            font-weight: 500 !important;
            letter-spacing: .05em !important;
        }
        .unassigned-page .ub-table td {
            padding: 9px 10px !important;
            border-top: 1px solid #edf1f6 !important;
            color: #405572 !important;
            font-size: 9px !important;
            font-weight: 400 !important;
        }
        .unassigned-page .ub-table tbody tr:hover { background: #f5f8ff !important; }
        .unassigned-page .ub-type-badge {
            padding: 4px 7px !important;
            font-size: 8px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-cell-main {
            color: #24446f !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-cell-sub {
            margin-top: 3px !important;
            color: #8797ad !important;
            font-size: 8px !important;
        }
        .unassigned-page .ub-number {
            color: #344f73 !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-number.available { color: #16734d !important; }
        .unassigned-page .ub-number.zero { color: #98a2b3 !important; }
        .unassigned-page .ub-allocation-form { gap: 5px !important; min-width: 270px !important; }
        .unassigned-page .ub-allocation-controls {
            grid-template-columns: minmax(135px, 1fr) 78px auto !important;
            gap: 5px !important;
        }
        .unassigned-page .ub-allocation-form select,
        .unassigned-page .ub-allocation-form input {
            min-height: 32px !important;
            padding: 5px 7px !important;
            font-size: 9px !important;
        }
        .unassigned-page .ub-allocation-form .ub-btn {
            min-height: 32px !important;
            padding: 5px 8px !important;
            font-size: 8px !important;
        }
        .unassigned-page .ub-history-link {
            color: #2458c6 !important;
            font-size: 9px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-footnote {
            margin-top: 12px !important;
            color: #8191a8 !important;
            font-size: 9px !important;
            line-height: 1.5 !important;
        }
        .unassigned-page .ub-empty {
            padding: 28px 16px !important;
            border: 1px dashed #cbdaf2 !important;
            border-radius: 11px !important;
            background: linear-gradient(110deg, #f1f6ff, #fff) !important;
            color: #647895 !important;
            font-size: 10px !important;
        }
        .unassigned-page .ub-empty strong {
            margin-bottom: 5px !important;
            color: #263f62 !important;
            font-size: 12px !important;
            font-weight: 500 !important;
        }
        .unassigned-page .ub-empty p { font-size: 9px !important; }
        .unassigned-page strong,
        .unassigned-page b { font-weight: 500 !important; }

        @media (max-width: 950px) {
            .unassigned-page .ub-summary-grid { grid-template-columns: 1fr !important; }
        }
        @media (max-width: 700px) {
            .unassigned-page { padding: 7px 5px 25px !important; }
            .unassigned-page .ub-header {
                align-items: flex-start !important;
                flex-direction: column !important;
                gap: 13px !important;
                padding: 17px !important;
            }
            .unassigned-page .ub-access-note { align-self: flex-start !important; }
            .unassigned-page .ub-counsellor-summary { align-items: flex-start !important; }
            .unassigned-page .ub-counsellor-metrics { justify-content: flex-start !important; }
        }
        @media (max-width: 600px) {
            .unassigned-page .ub-filter-grid { grid-template-columns: 1fr !important; }
            .unassigned-page .ub-filter-grid .ub-filter-actions { grid-column: auto !important; }
            .unassigned-page .ub-summary-main { gap: 5px !important; }
            .unassigned-page .ub-metric-value { font-size: 17px !important; }
            .unassigned-page .ub-team-header { align-items: flex-start !important; }
        }

    </style>

    <header class="ub-header">
        <div>
            <div class="ub-eyebrow">CC Team Performance</div>
            <h1 class="ub-title">Unassigned Balances</h1>
            <p class="ub-subtitle">
                Manage released targets and achievements.
            </p>
        </div>
    </header>

    @if(session('success'))
        <div class="ub-alert ub-alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="ub-alert ub-alert-error" role="alert">
            <strong>Please check the following:</strong>
            <ul style="margin: 7px 0 0; padding-left: 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="ub-summary-grid" aria-label="Unassigned balance summary">
        <article class="ub-summary-card target">
            <div class="ub-summary-top">
                <span class="ub-summary-label">Unassigned targets</span>
                <span class="ub-summary-tag">Target pool</span>
            </div>
            <div class="ub-summary-main">
                <div>
                    <div class="ub-metric-value">{{ number_format($summary['target_released'] ?? 0) }}</div>
                    <div class="ub-metric-caption">Released</div>
                </div>
                <div>
                    <div class="ub-metric-value">{{ number_format($summary['target_allocated'] ?? 0) }}</div>
                    <div class="ub-metric-caption">Allocated</div>
                </div>
                <div>
                    <div class="ub-metric-value">{{ number_format($summary['target_available'] ?? 0) }}</div>
                    <div class="ub-metric-caption">Available</div>
                </div>
            </div>
        </article>

        <article class="ub-summary-card achievement">
            <div class="ub-summary-top">
                <span class="ub-summary-label">Unassigned achievements</span>
                <span class="ub-summary-tag">Achievement pool</span>
            </div>
            <div class="ub-summary-main">
                <div>
                    <div class="ub-metric-value">{{ number_format($summary['achievement_released'] ?? 0) }}</div>
                    <div class="ub-metric-caption">Released</div>
                </div>
                <div>
                    <div class="ub-metric-value">{{ number_format($summary['achievement_allocated'] ?? 0) }}</div>
                    <div class="ub-metric-caption">Allocated</div>
                </div>
                <div>
                    <div class="ub-metric-value">{{ number_format($summary['achievement_available'] ?? 0) }}</div>
                    <div class="ub-metric-caption">Available</div>
                </div>
            </div>
        </article>

        <article class="ub-summary-card combined">
            <div class="ub-summary-top">
                <span class="ub-summary-label">Balance overview</span>
                <span class="ub-summary-tag">Current filters</span>
            </div>
            <div class="ub-summary-main">
                <div>
                    <div class="ub-metric-value">{{ number_format(($summary['target_available'] ?? 0) + ($summary['achievement_available'] ?? 0)) }}</div>
                    <div class="ub-metric-caption">Total available</div>
                </div>
                <div>
                    <div class="ub-metric-value">{{ $balances->count() }}</div>
                    <div class="ub-metric-caption">Balance records</div>
                </div>
                <div>
                    <div class="ub-metric-value">{{ $balancesByTeam->count() }}</div>
                    <div class="ub-metric-caption">Source teams</div>
                </div>
            </div>
        </article>
    </section>

    <section class="ub-filter-panel">
        <h2 class="ub-filter-heading">Filter balances</h2>
        <form method="GET" action="{{ route('unassigned-balances.index') }}" class="ub-filter-grid">
            <div class="ub-field">
                <label for="ub-academic-year">Academic year</label>
                <select id="ub-academic-year" name="academic_year_id">
                    <option value="">All academic years</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}" @selected((string)($filters['academic_year_id'] ?? '') === (string)$year->id)>
                            {{ $year->name ?? ($year->start_date . ' - ' . $year->end_date) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="ub-field">
                <label for="ub-team">Source team</label>
                <select id="ub-team" name="team_id">
                    <option value="">All source teams</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" @selected((string)($filters['team_id'] ?? '') === (string)$team->id)>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="ub-field">
                <label for="ub-type">Balance type</label>
                <select id="ub-type" name="balance_type">
                    <option value="">Targets &amp; achievements</option>
                    <option value="target" @selected(($filters['balance_type'] ?? '') === 'target')>Target only</option>
                    <option value="achievement" @selected(($filters['balance_type'] ?? '') === 'achievement')>Achievement only</option>
                </select>
            </div>

            <div class="ub-filter-actions">
                <button type="submit" class="ub-btn ub-btn-primary">Apply filters</button>
                <a href="{{ route('unassigned-balances.index') }}" class="ub-btn ub-btn-light">Clear</a>
            </div>
        </form>
    </section>

    @if($balances->isEmpty())
        <div class="ub-empty">
            <strong>No unassigned balances found</strong>
            <p>There are no released target or achievement balances for the selected filters.</p>
        </div>
    @else
        @foreach($balancesByTeam as $sourceTeamId => $teamBalances)
            @php
                $firstBalance = $teamBalances->first();
                $sourceTeamName = $firstBalance?->sourceTeam?->name ?? ('Team #' . $sourceTeamId);
                $teamTargetAvailable = (int) $teamBalances
                    ->where('balance_type', \App\Models\CounsellorUnassignedBalance::TYPE_TARGET)
                    ->sum('available_amount');
                $teamAchievementAvailable = (int) $teamBalances
                    ->where('balance_type', \App\Models\CounsellorUnassignedBalance::TYPE_ACHIEVEMENT)
                    ->sum('available_amount');

                // Keep each original counsellor's monthly balance rows together.
                // Records with no source counsellor are kept separate rather than
                // incorrectly combining unrelated balances under one unknown name.
                $balancesByCounsellor = $teamBalances->groupBy(function ($balance) {
                    return $balance->source_counsellor_id
                        ? 'counsellor-' . $balance->source_counsellor_id
                        : 'unknown-balance-' . $balance->id;
                });
            @endphp

            <section class="ub-team-section">
                <div class="ub-team-header">
                    <div>
                        <h2 class="ub-team-title">{{ $sourceTeamName }}</h2>
                        <div class="ub-team-subtitle">
                            Original source team · {{ $balancesByCounsellor->count() }} counsellor group(s) · {{ $teamBalances->count() }} monthly balance record(s)
                        </div>
                    </div>
                    <div class="ub-team-pools">
                        <span class="ub-pool-chip">Target available <strong>{{ number_format($teamTargetAvailable) }}</strong></span>
                        <span class="ub-pool-chip">Achievement available <strong>{{ number_format($teamAchievementAvailable) }}</strong></span>
                    </div>
                </div>

                <div class="ub-counsellor-list">
                    @foreach($balancesByCounsellor as $counsellorBalances)
                        @php
                            $firstCounsellorBalance = $counsellorBalances->first();
                            $sourceCounsellor = $firstCounsellorBalance?->sourceCounsellor;
                            $sourceCounsellorName = $sourceCounsellor?->name ?? 'Counsellor record unavailable';
                            $sourceCounsellorEmail = $sourceCounsellor?->email ?? '';
                            $initials = collect(preg_split('/\s+/', trim($sourceCounsellorName)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->implode('');
                            $initials = $initials !== '' ? $initials : 'C';

                            $targetBalances = $counsellorBalances->where('balance_type', \App\Models\CounsellorUnassignedBalance::TYPE_TARGET);
                            $achievementBalances = $counsellorBalances->where('balance_type', \App\Models\CounsellorUnassignedBalance::TYPE_ACHIEVEMENT);
                            $targetAvailable = (int) $targetBalances->sum('available_amount');
                            $achievementAvailable = (int) $achievementBalances->sum('available_amount');
                            $targetReleased = (int) $targetBalances->sum('released_amount');
                            $achievementReleased = (int) $achievementBalances->sum('released_amount');
                            $targetAllocated = (int) $targetBalances->sum('allocated_amount');
                            $achievementAllocated = (int) $achievementBalances->sum('allocated_amount');
                        @endphp

                        <details class="ub-counsellor-card">
                            <summary class="ub-counsellor-summary">
                                <div class="ub-counsellor-identity">
                                    <span class="ub-counsellor-avatar">{{ $initials }}</span>
                                    <span>
                                        <span class="ub-counsellor-name">{{ $sourceCounsellorName }}</span>
                                        <span class="ub-counsellor-meta">
                                            {{ $sourceCounsellorEmail ?: 'Original source profile' }} · {{ $counsellorBalances->count() }} monthly balance record(s)
                                        </span>
                                    </span>
                                </div>
                                <div class="ub-counsellor-metrics">
                                    <span class="ub-mini-metric">Target available <strong>{{ number_format($targetAvailable) }}</strong></span>
                                    <span class="ub-mini-metric">Achievement available <strong>{{ number_format($achievementAvailable) }}</strong></span>
                                    <span class="ub-mini-metric available">Total available <strong>{{ number_format($targetAvailable + $achievementAvailable) }}</strong></span>
                                    <span class="ub-expand-label"><span class="ub-expand-text">View months +</span><span class="ub-collapse-text">Hide months −</span></span>
                                </div>
                            </summary>

                            <div class="ub-counsellor-body">
                                <div class="ub-counsellor-body-head">
                                    <span class="ub-counsellor-body-title">Monthly target &amp; achievement breakdown</span>
                                    <div class="ub-team-pools">
                                        <span class="ub-pool-chip">Target: {{ number_format($targetReleased) }} released · {{ number_format($targetAllocated) }} allocated</span>
                                        <span class="ub-pool-chip">Achievement: {{ number_format($achievementReleased) }} released · {{ number_format($achievementAllocated) }} allocated</span>
                                    </div>
                                </div>

                                <div class="ub-table-wrap">
                                    <table class="ub-table ub-counsellor-table">
                                        <thead>
                                            <tr>
                                                <th>Type / Period</th>
                                                <th>Academic year</th>
                                                <th>Released</th>
                                                <th>Allocated</th>
                                                <th>Available</th>
                                                <th>Allocate to active counsellor</th>
                                                <th>History</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($counsellorBalances as $balance)
                                                @php
                                                    $availableAmount = (int) $balance->available_amount;
                                                    $periodLabel = $balance->period_month
                                                        ? $balance->period_month->format('M Y')
                                                        : 'Not specified';
                                                    $isTarget = $balance->balance_type === \App\Models\CounsellorUnassignedBalance::TYPE_TARGET;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <span class="ub-type-badge {{ $isTarget ? 'ub-type-target' : 'ub-type-achievement' }}">
                                                            {{ $isTarget ? 'Target' : 'Achievement' }}
                                                        </span>
                                                        <div class="ub-cell-sub">{{ $periodLabel }}</div>
                                                    </td>
                                                    <td>
                                                        <div class="ub-cell-main">{{ $balance->academicYear?->name ?? '—' }}</div>
                                                        @if($balance->academicYear && !$balance->academicYear->name)
                                                            <div class="ub-cell-sub">{{ $balance->academicYear->start_date }} – {{ $balance->academicYear->end_date }}</div>
                                                        @endif
                                                    </td>
                                                    <td><span class="ub-number">{{ number_format((int) $balance->released_amount) }}</span></td>
                                                    <td><span class="ub-number">{{ number_format((int) $balance->allocated_amount) }}</span></td>
                                                    <td>
                                                        <span class="ub-number {{ $availableAmount > 0 ? 'available' : 'zero' }}">{{ number_format($availableAmount) }}</span>
                                                    </td>
                                                    <td>
                                                        @if($availableAmount > 0 && $activeCounsellors->isNotEmpty())
                                                            <form
                                                                method="POST"
                                                                action="{{ route('unassigned-balances.allocate', $balance) }}"
                                                                class="ub-allocation-form"
                                                                onsubmit="return confirm('Allocate this {{ $balance->balance_type }} balance for {{ $periodLabel }} to the selected counsellor? Please verify the recipient and amount.');"
                                                            >
                                                                @csrf
                                                                <div class="ub-allocation-controls">
                                                                    <select name="destination_counsellor_id" aria-label="Destination counsellor" required>
                                                                        <option value="" disabled selected>Select counsellor</option>
                                                                        @foreach($activeCounsellors as $recipient)
                                                                            @php
                                                                                $recipientTeam = $teams->firstWhere('id', $recipient->team_id);
                                                                                $recipientTeamName = $recipientTeam?->name ?? ('Team #' . $recipient->team_id);
                                                                            @endphp
                                                                            <option value="{{ $recipient->id }}">{{ $recipient->name }} — {{ $recipientTeamName }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                    <input
                                                                        type="number"
                                                                        name="amount"
                                                                        min="1"
                                                                        max="{{ $availableAmount }}"
                                                                        step="1"
                                                                        placeholder="Amount"
                                                                        aria-label="Allocation amount"
                                                                        required
                                                                    >
                                                                    <button type="submit" class="ub-btn ub-btn-primary">Allocate</button>
                                                                </div>
                                                                <input class="ub-notes" type="text" name="notes" maxlength="2000" placeholder="Optional allocation note">
                                                            </form>
                                                        @elseif($availableAmount <= 0)
                                                            <span class="ub-cell-sub">Fully allocated</span>
                                                        @else
                                                            <span class="ub-cell-sub">No active recipient available</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a class="ub-history-link" href="{{ route('unassigned-balances.history', $balance) }}">View history</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </details>
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif

    <p class="ub-footnote">
        Allocation changes the available unassigned balance; it does not edit the original target or daily application records. Target and achievement pools are kept separate. A recipient can belong to a different team from the source team.
    </p>
</div>

@endsection
