@extends('layouts.app')

@section('title', 'QA Dashboard')

@section('content')

<style>
    
/* ================================================================
   QA DASHBOARD — SUPER ADMIN / MIS VISUAL THEME
   Existing dashboard styling retained; KPI cards are now clickable and open a modal window with detailed audit information.
   and existing dashboard styling retained; KPI cards are now clickable. --- IGNORE ---
   ================================================================ */

.qa-dashboard {
    --qa-navy: #0f264d;
    --qa-blue: #315efb;
    --qa-blue-dark: #244a82;
    --qa-ink: #172b49;
    --qa-muted: #7185a5;
    --qa-line: #dce7f7;
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 10px 10px 32px;
    color: var(--qa-ink);
    font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.45;
}

.qa-dashboard,
.qa-dashboard * {
    box-sizing: border-box;
}

.qa-dashboard h1,
.qa-dashboard h2,
.qa-dashboard h3,
.qa-dashboard p {
    font-family: inherit;
}

/* Header — matching the navy / blue dashboard banner. */
.qa-dashboard-header {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 112px;
    margin: 0 0 18px;
    padding: 21px 26px;
    border: 1px solid #dce6f7;
    border-radius: 15px;
    background: linear-gradient(112deg, #172d50 0%, #21477f 57%, #315efb 100%);
    box-shadow: 0 9px 24px rgba(23, 45, 80, .13);
}

.qa-dashboard-header::after {
    content: "";
    position: absolute;
    z-index: -1;
    top: -122px;
    right: 10%;
    width: 245px;
    height: 245px;
    border: 1px solid rgba(255, 255, 255, .13);
    border-radius: 50%;
    box-shadow: 0 0 0 23px rgba(255, 255, 255, .035),
                0 0 0 48px rgba(255, 255, 255, .022);
    pointer-events: none;
}

.qa-dashboard-header > div:first-child {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.qa-eyebrow {
    margin: 0 0 6px;
    color: #b9cbea;
    font-size: 9px;
    font-weight: 500;
    letter-spacing: .12em;
    line-height: 1.4;
    text-transform: uppercase;
}

.qa-title {
    margin: 0;
    color: #fff;
    font-size: clamp(24px, 2.2vw, 29px);
    font-weight: 500;
    letter-spacing: -.03em;
    line-height: 1.2;
}

.qa-subtitle {
    margin: 7px 0 0;
    color: #d8e6fb;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.5;
}

.qa-dashboard-header > div:last-child {
    position: relative;
    z-index: 2;
}

.qa-header-action {
    display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:36px;padding:0 12px;
    border:1px solid rgba(255,255,255,.28);border-radius:8px;background:rgba(255,255,255,.11);
    color:#f4f8ff;font-size:10px;font-weight:500;text-decoration:none;white-space:nowrap;
    transition:background .16s ease,border-color .16s ease,transform .16s ease;
}
.qa-header-action:hover {background:rgba(255,255,255,.2);border-color:rgba(255,255,255,.48);color:#fff;transform:translateY(-1px)}
.qa-kpi-card--coverage::before {background:linear-gradient(90deg,#0f9f78,#6ee7b7)}
.qa-kpi-card--live::before {background:linear-gradient(90deg,#2563eb,#93c5fd)}
.qa-kpi-link {color:inherit;text-decoration:none}
.qa-control-card {overflow:hidden;margin:0 0 16px;border:1px solid #dfe8f5;border-radius:14px;background:#fff;box-shadow:0 5px 16px rgba(27,48,87,.04)}
.qa-control-table {width:100%;min-width:850px;border-collapse:collapse;font-size:10px}
.qa-control-table th {padding:11px 13px;background:linear-gradient(110deg,#edf4ff,#f6f9ff);color:#647d9e;font-size:8px;font-weight:500;letter-spacing:.06em;text-transform:uppercase;text-align:left;white-space:nowrap}
.qa-control-table td {padding:11px 13px;border-top:1px solid #edf2f8;color:#405572;vertical-align:middle}
.qa-control-table tbody tr:nth-child(even){background:#f9fbff}
.qa-control-actions {display:flex;gap:6px;align-items:center;flex-wrap:wrap}
.qa-control-button {display:inline-flex;align-items:center;justify-content:center;min-height:29px;padding:0 9px;border:1px solid #c9dcff;border-radius:7px;background:#eff5ff;color:#2458c6;font-size:9px;font-weight:500;text-decoration:none;white-space:nowrap}
.qa-control-button:hover{background:#e4efff;color:#1d4ed8}
.qa-gauge-grid {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin:0 0 16px}
.qa-gauge-card {display:flex;align-items:center;gap:14px;padding:13px 16px;border:1px solid #dfe8f5;border-radius:13px;background:linear-gradient(110deg,#f4f8ff,#fff);box-shadow:0 4px 13px rgba(37,99,235,.035)}
.qa-gauge-ring {width:64px;height:64px;flex:0 0 64px;border-radius:50%;display:grid;place-items:center;background:conic-gradient(var(--gauge-color) 0 calc(var(--gauge-value)*1%),#e7edf5 calc(var(--gauge-value)*1%) 100%);position:relative}
.qa-gauge-ring::before {content:'';position:absolute;inset:7px;border-radius:50%;background:#fff}
.qa-gauge-value {position:relative;z-index:1;color:#173b75;font-size:13px;font-weight:500;font-variant-numeric:tabular-nums}
.qa-gauge-title {color:#244567;font-size:11px;font-weight:500}
.qa-gauge-note {margin-top:3px;color:#8193ad;font-size:9px;line-height:1.45}
.qa-coverage-note {margin:0 0 11px;padding:8px 11px;border:1px solid #dce7f7;border-radius:8px;background:#f6f9ff;color:#6c809b;font-size:9px;line-height:1.5}
.qa-coverage-cell {min-width:105px}
.qa-coverage-bar {height:6px;overflow:hidden;margin-top:5px;border-radius:999px;background:#e9eff7}
.qa-coverage-bar span {display:block;height:100%;border-radius:999px;background:linear-gradient(90deg,#2563eb,#34a3e9)}
.qa-small-muted {color:#8193ad;font-size:9px}
.qa-quality-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:13px;margin:0 0 16px}
.qa-quality-card{background:#fff;border:1px solid #dfe8f5;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px rgba(15,38,67,.035)}
.qa-quality-card-head{padding:13px 15px;border-bottom:1px solid #e8eef7;background:linear-gradient(100deg,#f2f7ff,#fff)}
.qa-quality-card-title{margin:0;color:#1c3d66;font-size:12px;font-weight:500}
.qa-quality-card-note{margin-top:4px;color:#8193ad;font-size:9px;line-height:1.45}
.qa-quality-card-body{padding:14px 15px}
.qa-quality-row{display:grid;grid-template-columns:minmax(110px,1fr) 2fr 48px;align-items:center;gap:9px;margin:0 0 11px;color:#52677f;font-size:10px}
.qa-quality-track{height:7px;background:#edf2f8;border-radius:999px;overflow:hidden}
.qa-quality-track span{display:block;height:100%;border-radius:999px;background:linear-gradient(90deg,#2563eb,#60a5fa)}
.qa-rag-counts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
.qa-rag-count{padding:11px;border-radius:9px;background:#f7f9fc}
.qa-rag-count strong{display:block;font-size:19px;font-weight:500;font-variant-numeric:tabular-nums}
.qa-rag-count span{font-size:9px;color:#718096}
.qa-rag-green strong{color:#15803d}.qa-rag-amber strong{color:#a16207}.qa-rag-red strong{color:#b91c1c}
.qa-quality-team-table{width:100%;border-collapse:collapse;font-size:10px}
.qa-quality-team-table td{padding:8px 0;border-bottom:1px solid #eef2f7;color:#53677f}
.qa-quality-team-table tr:last-child td{border-bottom:0}
.qa-analytics-empty{color:#8a9bb0;font-size:10px;padding:12px 0}
@media(max-width:760px){.qa-quality-grid{grid-template-columns:1fr}}

@media(max-width:1050px){.qa-kpis{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.qa-gauge-grid{grid-template-columns:1fr}.qa-dashboard-header > div:last-child{justify-content:flex-start!important}}
@media(max-width:560px){.qa-kpis{grid-template-columns:1fr}.qa-header-action{flex:1 1 auto}}

.qa-role-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    min-height: 31px;
    padding: 0 11px;
    border: 1px solid rgba(255, 255, 255, .24);
    border-radius: 999px;
    background: rgba(8, 31, 67, .24);
    color: #eff6ff;
    font-size: 10px;
    font-weight: 500;
    white-space: nowrap;
}

.qa-role-dot {
    width: 7px;
    height: 7px;
    flex: 0 0 7px;
    border-radius: 50%;
    background: #60a5fa;
    box-shadow: 0 0 0 4px rgba(96, 165, 250, .15);
}

/* Filter panel — soft blue fade into white. */
.qa-filter-card {
    margin: 0 0 18px;
    padding: 15px 17px;
    border: 1px solid var(--qa-line);
    border-radius: 14px;
    background: linear-gradient(110deg, #edf4ff 0%, #f7faff 48%, #fff 100%);
    box-shadow: 0 6px 18px rgba(37, 99, 235, .045);
}

.qa-filter-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

.qa-filter-field { min-width: 0; }

.qa-filter-label {
    display: block;
    margin: 0 0 5px;
    color: #617895;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .065em;
    text-transform: uppercase;
}

.qa-filter-select,
.qa-filter-input {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 38px;
    padding: 8px 10px;
    border: 1px solid #d7e3f3;
    border-radius: 8px;
    background: #fff;
    color: #263b59;
    font-family: inherit;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.4;
    outline: none;
    transition: border-color .18s ease, box-shadow .18s ease;
}

.qa-filter-select:hover,
.qa-filter-input:hover { border-color: #a9c2eb; }

.qa-filter-select:focus,
.qa-filter-input:focus {
    border-color: #6f9cf5;
    box-shadow: 0 0 0 3px rgba(49, 94, 251, .11);
}

.qa-filter-actions {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    min-width: 0;
}

.qa-filter-button,
.qa-filter-reset {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 37px;
    padding: 0 13px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 9px;
    font-weight: 500;
    line-height: 1;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
}

.qa-filter-button {
    border: 1px solid #315efb;
    background: linear-gradient(135deg, #3978ed, #2455d8);
    color: #fff;
    box-shadow: 0 4px 10px rgba(37, 99, 235, .14);
}

.qa-filter-button:hover {
    background: linear-gradient(135deg, #2d6ce5, #1e49c4);
    box-shadow: 0 6px 13px rgba(37, 99, 235, .18);
}

.qa-filter-reset {
    border: 1px solid #d5e1f0;
    background: rgba(255, 255, 255, .88);
    color: #536985;
}

.qa-filter-reset:hover { background: #f4f8ff; }

.qa-custom-dates {
    display: none;
    grid-column: span 2;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 2px;
    padding-top: 12px;
    border-top: 1px solid #e4edf9;
}

.qa-custom-dates.is-visible { display: grid; }

/* KPI cards — same soft blue treatment as the main dashboards. */
.qa-kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin: 0 0 18px;
}

.qa-kpi-card {
    position: relative;
    overflow: hidden;
    min-width: 0;
    min-height: 108px;
    padding: 15px 17px;
    border: 1px solid #dfe8f5;
    border-radius: 13px;
    background: linear-gradient(135deg, #f5f9ff 0%, #fff 78%);
    box-shadow: 0 4px 13px rgba(37, 99, 235, .045);
    transition: transform .18s ease, box-shadow .18s ease;
}

.qa-kpi-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: linear-gradient(90deg, #64748b 0%, #94a3b8 72%, #cbd5e1 100%);
}

.qa-kpi-card--today::before {
    background: linear-gradient(90deg, #2563eb 0%, #60a5fa 72%, #bfdbfe 100%);
}

.qa-kpi-card--weekly::before {
    background: linear-gradient(90deg, #7c3aed 0%, #a78bfa 72%, #ddd6fe 100%);
}

.qa-kpi-card--passed::before {
    background: linear-gradient(90deg, #059669 0%, #34d399 72%, #a7f3d0 100%);
}

.qa-kpi-card--aqs::before {
    background: linear-gradient(90deg, #d97706 0%, #fbbf24 72%, #fde68a 100%);
}

.qa-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(37, 99, 235, .075);
}

/* Button reset keeps clickable KPI cards visually identical. */
.qa-kpi-trigger {
    display: block;
    width: 100%;
    font-family: inherit;
    text-align: left;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
}

.qa-kpi-trigger:focus-visible {
    outline: 3px solid rgba(49, 94, 251, .30);
    outline-offset: 3px;
}

.qa-kpi-label {
    color: #617895;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .075em;
    text-transform: uppercase;
}

.qa-kpi-value {
    margin-top: 7px;
    color: #173b75;
    font-size: 25px;
    font-weight: 500;
    letter-spacing: -.025em;
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
}

.qa-kpi-note {
    margin-top: 5px;
    color: #8193ad;
    font-size: 9px;
    font-weight: 400;
}

/* KPI detail modal. */
.qa-detail-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2500;
    align-items: center;
    justify-content: center;
    padding: 18px;
}

.qa-detail-modal.is-open { display: flex; }

.qa-detail-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(15, 31, 55, .48);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
}

.qa-detail-dialog {
    position: relative;
    z-index: 1;
    width: min(760px, 100%);
    max-height: 82vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #dce7f7;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 20px 60px rgba(16, 38, 72, .22);
    animation: qaDetailAppear .18s ease-out;
}

@keyframes qaDetailAppear {
    from { opacity: 0; transform: translateY(9px) scale(.99); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.qa-detail-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 20px;
    border-bottom: 1px solid #e3ebf7;
    background: linear-gradient(110deg, #edf4ff 0%, #fff 100%);
}

.qa-detail-eyebrow {
    margin-bottom: 4px;
    color: #7185a5;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.qa-detail-heading {
    margin: 0;
    color: #172b49;
    font-size: 16px;
    font-weight: 500;
}

.qa-detail-close {
    display: grid;
    place-items: center;
    width: 31px;
    height: 31px;
    flex: 0 0 31px;
    border: 1px solid #dce6f3;
    border-radius: 8px;
    background: #fff;
    color: #536985;
    font-size: 19px;
    font-weight: 400;
    line-height: 1;
    cursor: pointer;
    transition: background .15s ease;
}

.qa-detail-close:hover { background: #edf4ff; }

.qa-detail-body {
    overflow-y: auto;
    padding: 19px 20px 21px;
}

.qa-detail-panel[hidden] { display: none !important; }

.qa-detail-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 15px;
    padding: 14px 16px;
    border: 1px solid #dce7f7;
    border-radius: 10px;
    background: linear-gradient(110deg, #f1f6ff, #fff);
}

.qa-detail-summary-label {
    color: #617895;
    font-size: 10px;
    font-weight: 400;
}

.qa-detail-summary-value {
    color: #173b75;
    font-size: 23px;
    font-weight: 500;
    font-variant-numeric: tabular-nums;
}

.qa-detail-description {
    margin: 0 0 15px;
    color: #7185a5;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.65;
}

.qa-detail-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e1e9f4;
    border-radius: 9px;
}

.qa-detail-table {
    width: 100%;
    min-width: 520px;
    border-collapse: collapse;
    font-size: 10px;
}

.qa-detail-table th {
    padding: 11px 12px;
    background: #f1f6ff;
    color: #647d9e;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .06em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.qa-detail-table td {
    padding: 11px 12px;
    border-top: 1px solid #edf2f8;
    color: #405572;
    font-weight: 400;
    vertical-align: middle;
}

.qa-detail-table tbody tr:nth-child(even) { background: #f9fbff; }
.qa-detail-table td strong { color: #203754; font-weight: 500; }

.qa-detail-empty {
    padding: 22px 12px !important;
    color: #8193ad !important;
    text-align: center;
}

.qa-detail-history-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    margin-top: 14px;
    padding: 0 13px;
    border: 1px solid #c9dcff;
    border-radius: 8px;
    background: #eff5ff;
    color: #2458c6;
    font-size: 10px;
    font-weight: 500;
    text-decoration: none;
}

.qa-detail-history-link:hover { background: #e4efff; }
body.qa-detail-modal-open { overflow: hidden; }

/* Audit tracking card and table. */
.qa-main-card {
    overflow: hidden;
    margin: 0 0 16px;
    border: 1px solid #dfe8f5;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 5px 16px rgba(27, 48, 87, .04);
}

.qa-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 14px 17px;
    border-bottom: 1px solid #e3ebf7;
    background: linear-gradient(110deg, #f0f5ff 0%, #fff 100%);
}

.qa-card-title {
    margin: 0;
    color: #172b49;
    font-size: 14px;
    font-weight: 500;
    letter-spacing: -.01em;
}

.qa-card-caption {
    margin-top: 4px;
    color: #8191a8;
    font-size: 9px;
    font-weight: 400;
}

.qa-table-wrap { width: 100%; overflow-x: auto; background: #fff; }

.qa-table {
    width: 100%;
    min-width: 1060px;
    border-collapse: separate;
    border-spacing: 0;
    color: #405572;
    font-size: 10px;
}

.qa-table th {
    padding: 11px 14px;
    border-bottom: 1px solid #dce7f5;
    background: linear-gradient(110deg, #edf4ff 0%, #f6f9ff 100%);
    color: #647d9e;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .065em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.qa-table td {
    padding: 12px 14px;
    border-bottom: 1px solid #edf2f8;
    color: #405572;
    font-size: 10px;
    font-weight: 400;
    vertical-align: middle;
}

.qa-table tbody tr { background: #fff; transition: background .15s ease; }
.qa-table tbody tr:nth-child(even) { background: #f9fbff; }
.qa-table tbody tr:hover { background: #eef4ff; }
.qa-table tbody tr:last-child td { border-bottom: 0; }

.qa-table td strong,
.qa-table td b { color: #203754; font-weight: 500; }

/* Status indicators keep their semantic green / amber / red meaning. */
.qa-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 23px;
    padding: 4px 8px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 8px;
    font-weight: 500;
    line-height: 1.25;
    white-space: nowrap;
}

.qa-status-pending { border-color: #e2eaf4; background: #f1f5fa; color: #667b96; }
.qa-status-green { border-color: #d0efdf; background: #e9f8f0; color: #16734d; }
.qa-status-amber { border-color: #f6e5be; background: #fff6e5; color: #9b6815; }
.qa-status-red { border-color: #f3d6d6; background: #fff0f0; color: #b53b3b; }

/* Audit action links — coordinated blue and green controls. */
.qa-table td a {
    min-height: 31px !important;
    padding: 0 10px !important;
    border-radius: 8px !important;
    font-size: 9px !important;
    font-weight: 500 !important;
    box-shadow: none;
    transition: background .15s ease, border-color .15s ease;
}

.qa-table td a[href*="/result"] {
    border-color: #b9e4cf !important;
    background: #f0faf4 !important;
    color: #18734c !important;
}

.qa-table td a[href*="/result"]:hover { background: #e5f6ec !important; }

.qa-table td a[href*="/create"] {
    border-color: #c9dcff !important;
    background: #eff5ff !important;
    color: #2458c6 !important;
}

.qa-table td a[href*="/create"]:hover { background: #e4efff !important; }

/* Empty state. */
.qa-empty { padding: 34px 18px; text-align: center; }

.qa-empty-icon {
    display: grid;
    place-items: center;
    width: 40px;
    height: 40px;
    margin: 0 auto 11px;
    border: 1px solid #dce7f7;
    border-radius: 11px;
    background: #edf4ff;
    color: #315db5;
    font-size: 13px;
    font-weight: 500;
}

.qa-empty-title { color: #263d5c; font-size: 12px; font-weight: 500; }

.qa-empty-text {
    max-width: 440px;
    margin: 6px auto 0;
    color: #8797ad;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.6;
}

/* Bottom information cards. */
.qa-bottom-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 14px;
}

.qa-info-card {
    min-width: 0;
    padding: 16px 17px;
    border: 1px solid #dfe8f5;
    border-radius: 13px;
    background: linear-gradient(135deg, #f5f9ff 0%, #fff 78%);
    box-shadow: 0 4px 13px rgba(37, 99, 235, .04);
}

.qa-info-title { margin: 0; color: #1d3556; font-size: 13px; font-weight: 500; }
.qa-info-list { display: grid; gap: 9px; margin-top: 13px; }

.qa-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 9px;
    border-bottom: 1px solid #eaf0f8;
}

.qa-info-row:last-child { padding-bottom: 0; border-bottom: 0; }
.qa-info-label { color: #7185a5; font-size: 10px; font-weight: 400; }
.qa-info-value { color: #203754; font-size: 10px; font-weight: 500; text-align: right; }

/* Keep all typography calm and consistent, including inline markup. */
.qa-dashboard strong,
.qa-dashboard b { font-weight: 500 !important; }



/* ================================================================
   COLOUR ACCENTS — KPI CARDS AND THEIR DETAIL WINDOWS
   Light, restrained colours coordinated with the dashboard banner.
   ================================================================ */
.qa-kpi-trigger {
    position: relative;
    display: block;
    width: 100%;
    padding: 15px 17px 13px;
    font-family: inherit;
    text-align: left;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    color: inherit;
}

.qa-kpi-card--today { background: linear-gradient(135deg, #edf5ff 0%, #fff 82%); }
.qa-kpi-card--weekly { background: linear-gradient(135deg, #f5f0ff 0%, #fff 82%); }
.qa-kpi-card--passed { background: linear-gradient(135deg, #ecfbf4 0%, #fff 82%); }
.qa-kpi-card--aqs { background: linear-gradient(135deg, #fff8e9 0%, #fff 82%); }

.qa-kpi-card--today:hover { border-color: #b8d4ff; }
.qa-kpi-card--weekly:hover { border-color: #d4c1ff; }
.qa-kpi-card--passed:hover { border-color: #b9e8d0; }
.qa-kpi-card--aqs:hover { border-color: #f3d69b; }


.qa-kpi-note {
    display: block;
}


.qa-kpi-trigger:focus-visible {
    outline: 3px solid rgba(49, 94, 251, .30);
    outline-offset: 3px;
}

.qa-detail-dialog { width: min(820px, 100%); }
.qa-detail-dialog[data-detail="today"] .qa-detail-header { background: linear-gradient(110deg, #eaf3ff 0%, #fff 90%); }
.qa-detail-dialog[data-detail="weekly"] .qa-detail-header { background: linear-gradient(110deg, #f2ebff 0%, #fff 90%); }
.qa-detail-dialog[data-detail="passed"] .qa-detail-header { background: linear-gradient(110deg, #e9f9f1 0%, #fff 90%); }
.qa-detail-dialog[data-detail="average"] .qa-detail-header { background: linear-gradient(110deg, #fff5df 0%, #fff 90%); }

.qa-detail-dialog[data-detail="today"] .qa-detail-eyebrow { color: #3572ca; }
.qa-detail-dialog[data-detail="weekly"] .qa-detail-eyebrow { color: #7951bd; }
.qa-detail-dialog[data-detail="passed"] .qa-detail-eyebrow { color: #16825a; }
.qa-detail-dialog[data-detail="average"] .qa-detail-eyebrow { color: #a66a0d; }

.qa-detail-summary {
    border-left: 4px solid #3978ed;
    background: linear-gradient(105deg, #edf5ff 0%, #fff 100%);
}
.qa-detail-panel--weekly .qa-detail-summary { border-left-color: #8b5cf6; background: linear-gradient(105deg, #f4efff 0%, #fff 100%); }
.qa-detail-panel--passed .qa-detail-summary { border-left-color: #10a36f; background: linear-gradient(105deg, #ebfaf2 0%, #fff 100%); }
.qa-detail-panel--average .qa-detail-summary { border-left-color: #e09a20; background: linear-gradient(105deg, #fff7e7 0%, #fff 100%); }

.qa-detail-summary-kicker {
    margin-bottom: 3px;
    color: #4773b8;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .08em;
    text-transform: uppercase;
}
.qa-detail-panel--weekly .qa-detail-summary-kicker { color: #7951bd; }
.qa-detail-panel--passed .qa-detail-summary-kicker { color: #16825a; }
.qa-detail-panel--average .qa-detail-summary-kicker { color: #a66a0d; }

.qa-detail-insight {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin: 15px 0 2px;
    padding: 14px;
    border: 1px solid #dce9fb;
    border-radius: 10px;
    background: #f6f9ff;
}

.qa-detail-insight-icon {
    display: grid;
    place-items: center;
    width: 32px;
    height: 32px;
    flex: 0 0 32px;
    border-radius: 9px;
    background: #e1edff;
    color: #2563eb;
    font-size: 15px;
}

.qa-detail-insight-title {
    margin: 0 0 4px;
    color: #203754;
    font-size: 11px;
    font-weight: 500;
}

.qa-detail-insight .qa-detail-description { margin: 0; }

.qa-detail-section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 4px 0 12px;
}

.qa-detail-section-title {
    color: #203754;
    font-size: 11px;
    font-weight: 500;
}

.qa-detail-section-note {
    margin-top: 3px;
    color: #8193ad;
    font-size: 9px;
    font-weight: 400;
}

.qa-detail-count-pill {
    display: inline-flex;
    align-items: center;
    min-height: 24px;
    padding: 0 9px;
    border: 1px solid #d9e7fb;
    border-radius: 999px;
    background: #eef5ff;
    color: #3569b2;
    font-size: 9px;
    font-weight: 500;
    white-space: nowrap;
}
.qa-detail-count-pill--green { border-color: #ccebd9; background: #edfaf3; color: #16825a; }
.qa-detail-count-pill--amber { border-color: #f1dfb8; background: #fff8e9; color: #a66a0d; }

.qa-detail-history-link {
    gap: 9px;
    border-color: #bfd6fb;
    background: linear-gradient(110deg, #eaf3ff, #f6f9ff);
    color: #2458c6;
}

.qa-detail-history-link:hover { border-color: #9fc1f5; background: #e4efff; }

@media (max-width: 650px) {
    .qa-kpi-note { align-items: flex-start; flex-wrap: wrap; }
    .qa-detail-section-heading { align-items: flex-start; }
    .qa-detail-count-pill { flex: 0 0 auto; }
}

@media (max-width: 1050px) {
    .qa-filter-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .qa-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 650px) {
    .qa-dashboard { padding: 7px 5px 24px; }

    .qa-dashboard-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
        padding: 18px;
    }

    .qa-dashboard-header > div:last-child { width: 100%; justify-content: flex-start; }
    .qa-filter-grid, .qa-kpis, .qa-bottom-grid { grid-template-columns: 1fr; }
    .qa-filter-card { padding: 13px; }
    .qa-custom-dates { grid-column: span 1; grid-template-columns: 1fr; }
    .qa-filter-actions { align-items: stretch; }
    .qa-filter-button, .qa-filter-reset { flex: 1; }
    .qa-kpi-card { min-height: 96px; }
    .qa-card-header { align-items: flex-start; padding: 13px 14px; }
    .qa-table { min-width: 720px; }
    .qa-detail-modal { padding: 10px; }
    .qa-detail-dialog { max-height: 88vh; }
    .qa-detail-header { padding: 14px; }
    .qa-detail-body { padding: 14px; }
}
</style>

<div class="qa-dashboard">

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="qa-dashboard-header">

        <div>
            <h1 class="qa-title">QA Dashboard</h1>

            <p class="qa-subtitle">
                Monitor counsellor audits, quality scores and weekly audit coverage.
            </p>
        </div>

        <div style="display:flex;align-items:center;gap:7px;flex-wrap:wrap;">
            @include('application-rules.partials.shortcut', ['appearance' => 'dark'])
            @if(auth()->user()->canAccessPermission('qa.audit.export'))
                <a href="{{ route('qa.audit.history.export', request()->query()) }}" class="qa-header-action" title="Download filtered QA audit report" aria-label="Download QA Excel report">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></svg> Excel
                </a>
            @endif
            <div class="qa-role-badge"><span class="qa-role-dot"></span>QA</div>
        </div>

    </div>

    {{-- =========================================================
         QA FILTERS
    ========================================================== --}}

    <section class="qa-filter-card">

        <form method="GET" action="{{ route('qa.dashboard') }}">

            <div class="qa-filter-grid">

                {{-- Academic Year --}}
                <div class="qa-filter-field">
                    <label for="qa-academic-year" class="qa-filter-label">Academic Year</label>

                    <select id="qa-academic-year" name="academic_year" class="qa-filter-select">
                        @foreach($academicYears as $academicYear)
                            <option
                                value="{{ $academicYear->id }}"
                                @selected((int) $selectedAcademicYearId === (int) $academicYear->id)
                            >
                                {{ $academicYear->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Period --}}
                <div class="qa-filter-field">
                    <label for="qa-period" class="qa-filter-label">Period</label>

                    <select id="qa-period" name="period" class="qa-filter-select">
                        <option value="this_week" @selected($selectedPeriod === 'this_week')>This Week</option>
                        <option value="last_7_days" @selected($selectedPeriod === 'last_7_days')>Last 7 Days</option>
                        <option value="current_15_days" @selected($selectedPeriod === 'current_15_days')>Current 15 Days</option>
                        <option value="custom" @selected($selectedPeriod === 'custom')>Custom Range</option>
                    </select>
                </div>

                {{-- Team --}}
                <div class="qa-filter-field">
                    <label for="qa-team" class="qa-filter-label">Team</label>

                    <select id="qa-team" name="team" class="qa-filter-select">
                        <option value="">All Teams</option>

                        @foreach($teams as $team)
                            <option
                                value="{{ $team->id }}"
                                @selected((string) $selectedTeamId === (string) $team->id)
                            >
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Counsellor --}}
                <div class="qa-filter-field">
                    <label for="qa-counsellor" class="qa-filter-label">Counsellor</label>

                    <select id="qa-counsellor" name="counsellor" class="qa-filter-select">
                        <option value="">All Counsellors</option>

                        @foreach($filterCounsellors as $filterCounsellor)
                            <option
                                value="{{ $filterCounsellor->id }}"
                                data-team-id="{{ $filterCounsellor->team_id }}"
                                @selected((string) $selectedCounsellorId === (string) $filterCounsellor->id)
                            >
                                {{ $filterCounsellor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Audit Coverage --}}
                <div class="qa-filter-field">
                    <label for="qa-coverage" class="qa-filter-label">Audit Coverage</label>

                    <select id="qa-coverage" name="coverage" class="qa-filter-select">
                        <option value="all" @selected($selectedCoverage === 'all')>All Counsellors</option>
                        <option value="audited" @selected($selectedCoverage === 'audited')>Audited</option>
                        <option value="pending" @selected($selectedCoverage === 'pending')>No Audit Yet</option>
                        <option value="due" @selected($selectedCoverage === 'due')>Due This Week</option>
                        <option value="overdue" @selected($selectedCoverage === 'overdue')>Overdue</option>
                    </select>
                </div>

                {{-- AQS Status --}}
                <div class="qa-filter-field">
                    <label for="qa-aqs-status" class="qa-filter-label">AQS Status</label>

                    <select id="qa-aqs-status" name="aqs_status" class="qa-filter-select">
                        <option value="all" @selected($selectedAqsStatus === 'all')>All</option>
                        <option value="green" @selected($selectedAqsStatus === 'green')>Green</option>
                        <option value="amber" @selected($selectedAqsStatus === 'amber')>Amber</option>
                        <option value="red" @selected($selectedAqsStatus === 'red')>Red</option>
                    </select>
                </div>

                {{-- Audit Type --}}
                <div class="qa-filter-field">
                    <label for="qa-audit-type" class="qa-filter-label">Audit Type</label>

                    <select id="qa-audit-type" name="audit_type" class="qa-filter-select">
                        <option value="all" @selected($selectedAuditType === 'all')>All</option>
                        <option value="regular" @selected($selectedAuditType === 'regular')>Regular</option>
                        <option value="live" @selected($selectedAuditType === 'live')>Live</option>
                        <option value="extra" @selected($selectedAuditType === 'extra')>Extra</option>
                    </select>
                </div>

                {{-- Actions --}}
                <div class="qa-filter-actions">
                    <button type="submit" class="qa-filter-button">Apply Filters</button>

                    <a href="{{ route('qa.dashboard') }}" class="qa-filter-reset">Reset</a>
                </div>

                {{-- Custom Date Range --}}
                <div id="qa-custom-dates" class="qa-custom-dates">

                    <div class="qa-filter-field">
                        <label for="qa-start-date" class="qa-filter-label">Start Date</label>

                        <input
                            id="qa-start-date"
                            type="date"
                            name="start_date"
                            class="qa-filter-input"
                            value="{{ request('start_date') }}"
                        >
                    </div>

                    <div class="qa-filter-field">
                        <label for="qa-end-date" class="qa-filter-label">End Date</label>

                        <input
                            id="qa-end-date"
                            type="date"
                            name="end_date"
                            class="qa-filter-input"
                            value="{{ request('end_date') }}"
                        >
                    </div>

                </div>

            </div>

        </form>
        @if(!empty($customRangeMessage))
            <div style="margin-top:9px;color:#b54708;font-size:10px;">{{ $customRangeMessage }}</div>
        @endif

    </section>

    {{-- =========================================================
         KPI SUMMARY — CLICKABLE CARDS
    ========================================================== --}}

    <div class="qa-kpis">

        {{-- AUDITS TODAY --}}
        <button
            type="button"
            class="qa-kpi-card qa-kpi-card--today qa-kpi-trigger"
            data-qa-detail="today"
            aria-haspopup="dialog"
            aria-controls="qa-detail-modal"
        >
            <div class="qa-kpi-label">Audits Today</div>
            <div class="qa-kpi-value">{{ $auditsToday }}</div>
            <div class="qa-kpi-note">
                Daily QA activity
            </div>
        </button>

        {{-- WEEKLY AUDITS --}}
        <button
            type="button"
            class="qa-kpi-card qa-kpi-card--weekly qa-kpi-trigger"
            data-qa-detail="weekly"
            aria-haspopup="dialog"
            aria-controls="qa-detail-modal"
        >
            <div class="qa-kpi-label">Audits in Period</div>
            <div class="qa-kpi-value">{{ $auditsInPeriod }}</div>
            <div class="qa-kpi-note">
                {{ $auditPeriodLabel }}
            </div>
        </button>

        {{-- AUDITS PASSED --}}
        <button
            type="button"
            class="qa-kpi-card qa-kpi-card--passed qa-kpi-trigger"
            data-qa-detail="passed"
            aria-haspopup="dialog"
            aria-controls="qa-detail-modal"
        >
            <div class="qa-kpi-label">Green Audits</div>
            <div class="qa-kpi-value">{{ $auditsPassed }}</div>
            <div class="qa-kpi-note">
                Based on AQS status
            </div>
        </button>

        {{-- AVERAGE AQS --}}
        <button
            type="button"
            class="qa-kpi-card qa-kpi-card--aqs qa-kpi-trigger"
            data-qa-detail="average"
            aria-haspopup="dialog"
            aria-controls="qa-detail-modal"
        >
            <div class="qa-kpi-label">Average AQS</div>
            <div class="qa-kpi-value">{{ $averageAqs !== null ? $averageAqs . '%' : '—' }}</div>
            <div class="qa-kpi-note">
                {{ $averageAqs !== null ? 'Selected audit scope' : 'No audits recorded yet' }}
            </div>
        </button>

        <a href="#qa-counsellor-tracking" class="qa-kpi-card qa-kpi-link qa-kpi-card--coverage">
            <div class="qa-kpi-label">Weekly Coverage</div>
            <div class="qa-kpi-value">{{ number_format($coveragePercentage, 1) }}%</div>
            <div class="qa-kpi-note">All completed audit types · {{ $coverageAchieved }}/{{ $coverageRequired }} Counsellor-weeks</div>
        </a>

        <a href="#qa-live-audit-control" class="qa-kpi-card qa-kpi-link qa-kpi-card--live">
            <div class="qa-kpi-label">Live Audit Queue</div>
            <div class="qa-kpi-value">{{ $liveAuditQueueCount }}</div>
            <div class="qa-kpi-note">Open schedules across permitted teams</div>
        </a>

    </div>

    <div class="qa-gauge-grid" id="qa-quality-health">
        <div class="qa-gauge-card">
            <div class="qa-gauge-ring" style="--gauge-value:{{ min(100, max(0, $coveragePercentage)) }};--gauge-color:#15966a"><span class="qa-gauge-value">{{ number_format($coveragePercentage, 1) }}%</span></div>
            <div><div class="qa-gauge-title">Weekly Audit Coverage</div><div class="qa-gauge-note">{{ $coverageAchieved }} of {{ $coverageRequired }} Counsellor-week targets covered. Regular, Live and Extra audits count once per week.</div></div>
        </div>
        <div class="qa-gauge-card">
            <div class="qa-gauge-ring" style="--gauge-value:{{ min(100, max(0, (float) ($averageAqs ?? 0))) }};--gauge-color:#3569dc"><span class="qa-gauge-value">{{ $averageAqs !== null ? $averageAqs.'%' : '—' }}</span></div>
            <div><div class="qa-gauge-title">Average AQS</div><div class="qa-gauge-note">Selected reporting period and audit-type filter. Existing eight-parameter scoring remains unchanged.</div></div>
        </div>
    </div>

    {{-- =========================================================
         KPI DETAIL MODAL
    ========================================================== --}}

    <div class="qa-detail-modal" id="qa-detail-modal" aria-hidden="true">

        <div class="qa-detail-backdrop" data-qa-modal-close></div>

        <section
            class="qa-detail-dialog"
            data-detail="today"
            role="dialog"
            aria-modal="true"
            aria-labelledby="qa-detail-title"
            tabindex="-1"
        >

            <div class="qa-detail-header">
                <div>
                    <div class="qa-detail-eyebrow">QA Dashboard Details</div>
                    <h2 class="qa-detail-heading" id="qa-detail-title">Audit Details</h2>
                </div>

                <button
                    type="button"
                    class="qa-detail-close"
                    data-qa-modal-close
                    aria-label="Close details"
                >
                    ×
                </button>
            </div>

            <div class="qa-detail-body">

                {{-- AUDITS TODAY --}}
                <div class="qa-detail-panel qa-detail-panel--today" data-qa-panel="today" hidden>

                    <div class="qa-detail-summary">
                        <div>
                            <div class="qa-detail-summary-kicker">Daily activity</div>
                            <span class="qa-detail-summary-label">Total audits recorded today · selected team and Counsellor</span>
                        </div>
                        <span class="qa-detail-summary-value">{{ $auditsToday }}</span>
                    </div>

                    <div class="qa-detail-insight">
                        <span class="qa-detail-insight-icon" aria-hidden="true">◷</span>
                        <div>
                            <div class="qa-detail-insight-title">Today's QA activity</div>
                            <p class="qa-detail-description">
                                This figure is the dashboard's current total for audits recorded today.
                                Open Audit History to inspect the individual audit entries, results and timestamps.
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('qa.audit.history') }}" class="qa-detail-history-link">
                        <span>View individual audit records</span>
                        <span aria-hidden="true">→</span>
                    </a>

                </div>

                {{-- WEEKLY AUDITS --}}
                <div class="qa-detail-panel qa-detail-panel--weekly" data-qa-panel="weekly" hidden>

                    <div class="qa-detail-summary">
                        <span class="qa-detail-summary-label">Audits in Selected Period</span>
                        <span class="qa-detail-summary-value">{{ $auditsInPeriod }}</span>
                    </div>

                    <div class="qa-detail-section-heading">
                        <div>
                            <div class="qa-detail-section-title">Counsellor-wise breakdown</div>
                            <div class="qa-detail-section-note">{{ $auditPeriodLabel }} · current dashboard filters</div>
                        </div>
                        <span class="qa-detail-count-pill">{{ $counsellors->count() }} counsellors</span>
                    </div>

                    <div class="qa-detail-table-wrap">
                        <table class="qa-detail-table">
                            <thead>
                                <tr>
                                    <th>Counsellor</th>
                                    <th>Team</th>
                                    <th>Audits</th>
                                    <th>Latest AQS</th>
                                    <th>Status</th>
                                    <th>Last Audit</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($counsellors as $counsellor)
                                    @php
                                        $stats = $counsellorAuditStats[$counsellor->id] ?? [
                                            'audit_count' => 0,
                                            'latest_aqs' => null,
                                            'status' => null,
                                            'last_audit' => null,
                                            'latest_audit_id' => null,
                                        ];
                                    @endphp

                                    <tr>
                                        <td><strong>{{ $counsellor->name }}</strong></td>
                                        <td>{{ $counsellor->team?->name ?? '—' }}</td>
                                        <td>{{ $stats['audit_count'] }}</td>
                                        <td>
                                            {{ $stats['latest_aqs'] !== null
                                                ? $stats['latest_aqs'] . '%'
                                                : '—'
                                            }}
                                        </td>
                                        <td>
                                            @if($stats['status'] === 'green')
                                                <span class="qa-status qa-status-green">Green</span>
                                            @elseif($stats['status'] === 'amber')
                                                <span class="qa-status qa-status-amber">Amber</span>
                                            @elseif($stats['status'] === 'red')
                                                <span class="qa-status qa-status-red">Red</span>
                                            @else
                                                <span class="qa-status qa-status-pending">Pending Audit</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ !empty($stats['last_audit'])
                                                ? \Carbon\Carbon::parse($stats['last_audit'])->format('d M Y, h:i A')
                                                : '—'
                                            }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="qa-detail-empty">
                                            No counsellor records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                {{-- AUDITS PASSED --}}
                <div class="qa-detail-panel qa-detail-panel--passed" data-qa-panel="passed" hidden>

                    <div class="qa-detail-summary">
                        <span class="qa-detail-summary-label">Green Audits</span>
                        <span class="qa-detail-summary-value">{{ $auditsPassed }}</span>
                    </div>

                    <div class="qa-detail-section-heading">
                        <div>
                            <div class="qa-detail-section-title">Latest AQS status by counsellor</div>
                            <div class="qa-detail-section-note">Current dashboard scope · latest available result</div>
                        </div>
                        <span class="qa-detail-count-pill qa-detail-count-pill--green">{{ $counsellors->count() }} counsellors</span>
                    </div>

                    <p class="qa-detail-description">
                        The total above is the passed-audit count calculated by the dashboard.
                        This table shows each counsellor's latest available AQS status for context.
                    </p>

                    <div class="qa-detail-table-wrap">
                        <table class="qa-detail-table">
                            <thead>
                                <tr>
                                    <th>Counsellor</th>
                                    <th>Latest AQS</th>
                                    <th>AQS Status</th>
                                    <th>Last Audit</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($counsellors as $counsellor)
                                    @php
                                        $stats = $counsellorAuditStats[$counsellor->id] ?? [
                                            'audit_count' => 0,
                                            'latest_aqs' => null,
                                            'status' => null,
                                            'last_audit' => null,
                                            'latest_audit_id' => null,
                                        ];
                                    @endphp

                                    <tr>
                                        <td><strong>{{ $counsellor->name }}</strong></td>
                                        <td>
                                            {{ $stats['latest_aqs'] !== null
                                                ? $stats['latest_aqs'] . '%'
                                                : '—'
                                            }}
                                        </td>
                                        <td>
                                            @if($stats['status'] === 'green')
                                                <span class="qa-status qa-status-green">Green</span>
                                            @elseif($stats['status'] === 'amber')
                                                <span class="qa-status qa-status-amber">Amber</span>
                                            @elseif($stats['status'] === 'red')
                                                <span class="qa-status qa-status-red">Red</span>
                                            @else
                                                <span class="qa-status qa-status-pending">Pending Audit</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ !empty($stats['last_audit'])
                                                ? \Carbon\Carbon::parse($stats['last_audit'])->format('d M Y, h:i A')
                                                : '—'
                                            }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="qa-detail-empty">
                                            No audit records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                {{-- AVERAGE AQS --}}
                <div class="qa-detail-panel qa-detail-panel--average" data-qa-panel="average" hidden>

                    <div class="qa-detail-summary">
                        <span class="qa-detail-summary-label">Average AQS</span>
                        <span class="qa-detail-summary-value">
                            {{ $averageAqs !== null ? $averageAqs . '%' : '—' }}
                        </span>
                    </div>

                    <div class="qa-detail-section-heading">
                        <div>
                            <div class="qa-detail-section-title">Counsellor AQS performance</div>
                            <div class="qa-detail-section-note">Latest available score for each counsellor</div>
                        </div>
                        <span class="qa-detail-count-pill qa-detail-count-pill--amber">{{ $counsellors->count() }} counsellors</span>
                    </div>

                    <p class="qa-detail-description">
                        The overall average above uses the selected audit scope. Individual rows show
                        the latest available AQS score and status for each counsellor.
                    </p>

                    <div class="qa-detail-table-wrap">
                        <table class="qa-detail-table">
                            <thead>
                                <tr>
                                    <th>Counsellor</th>
                                    <th>Team</th>
                                    <th>Latest AQS</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($counsellors as $counsellor)
                                    @php
                                        $stats = $counsellorAuditStats[$counsellor->id] ?? [
                                            'audit_count' => 0,
                                            'latest_aqs' => null,
                                            'status' => null,
                                            'last_audit' => null,
                                            'latest_audit_id' => null,
                                        ];
                                    @endphp

                                    <tr>
                                        <td><strong>{{ $counsellor->name }}</strong></td>
                                        <td>{{ $counsellor->team?->name ?? '—' }}</td>
                                        <td>
                                            {{ $stats['latest_aqs'] !== null
                                                ? $stats['latest_aqs'] . '%'
                                                : '—'
                                            }}
                                        </td>
                                        <td>
                                            @if($stats['status'] === 'green')
                                                <span class="qa-status qa-status-green">Green</span>
                                            @elseif($stats['status'] === 'amber')
                                                <span class="qa-status qa-status-amber">Amber</span>
                                            @elseif($stats['status'] === 'red')
                                                <span class="qa-status qa-status-red">Red</span>
                                            @else
                                                <span class="qa-status qa-status-pending">Pending Audit</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="qa-detail-empty">
                                            No AQS records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </section>
    </div>

    {{-- =========================================================
         LIVE AUDIT CONTROL TOWER
    ========================================================== --}}
    <section class="qa-control-card" id="qa-live-audit-control">
        <div class="qa-card-header">
            <div>
                <h2 class="qa-card-title">Live Audit Control Tower</h2>
                <div class="qa-card-caption">Open scheduled audits, Counsellor responses and completion actions across your permitted teams.</div>
            </div>
            @if(auth()->user()->canAccessPermission('qa.live_audit.manage'))
                <a href="{{ route('qa.live-audit-schedules.index') }}" class="qa-control-button">Manage schedules</a>
            @endif
        </div>
        <div class="qa-table-wrap">
            <table class="qa-control-table">
                <thead><tr><th>Counsellor</th><th>Team</th><th>Scheduled slot</th><th>QA owner</th><th>Response</th><th>Schedule</th><th>Action</th></tr></thead>
                <tbody>
                @forelse($liveAuditQueue as $liveRequest)
                    <tr>
                        <td><strong>{{ $liveRequest->counsellor_name }}</strong></td>
                        <td>{{ $liveRequest->team_name }}</td>
                        <td>{{ $liveRequest->scheduled_start_label }}<div class="qa-small-muted">Ends {{ $liveRequest->scheduled_end_label }}</div></td>
                        <td>{{ $liveRequest->qa_name ?? 'Former QA user' }}</td>
                        <td><span class="qa-status qa-status-{{ $liveRequest->response_class === 'success' ? 'green' : ($liveRequest->response_class === 'danger' ? 'red' : ($liveRequest->response_class === 'warning' ? 'amber' : 'pending')) }}">{{ $liveRequest->response_label }}</span></td>
                        <td>{{ ucfirst(str_replace('_', ' ', (string) $liveRequest->status)) }}</td>
                        <td><div class="qa-control-actions">
                            @if(!empty($liveRequest->completed_audit_id))
                                <a class="qa-control-button" href="{{ route('qa.audit.result', $liveRequest->completed_audit_id) }}">View result</a>
                            @elseif($liveRequest->can_start)
                                <a class="qa-control-button" href="{{ route('qa.audit.create', ['counsellor' => $liveRequest->counsellor_id, 'live_audit_request_id' => $liveRequest->id]) }}">Start Live Audit</a>
                            @else
                                <span class="qa-small-muted">Not yet due</span>
                            @endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="qa-empty-text" style="text-align:center;padding:22px;">No open Live Audit schedules are currently available for the selected team and Counsellor filters.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- =========================================================
         QUALITY INTELLIGENCE
    ========================================================== --}}
    <section class="qa-quality-grid" id="qa-quality-intelligence">
        <div class="qa-quality-card">
            <div class="qa-quality-card-head">
                <h2 class="qa-quality-card-title">AQS Trend</h2>
                <div class="qa-quality-card-note">Weekly average quality score · current filters</div>
            </div>
            <div class="qa-quality-card-body">
                @forelse($aqsTrend as $trend)
                    <div class="qa-quality-row">
                        <span>{{ $trend['week'] }}</span>
                        <div class="qa-quality-track"><span style="width:{{ min(100,max(0,$trend['average'])) }}%"></span></div>
                        <strong>{{ number_format($trend['average'],1) }}%</strong>
                    </div>
                @empty
                    <div class="qa-analytics-empty">No scored audits in the selected period.</div>
                @endforelse
            </div>
        </div>
        <div class="qa-quality-card">
            <div class="qa-quality-card-head">
                <h2 class="qa-quality-card-title">Parameter Failure Analysis</h2>
                <div class="qa-quality-card-note">Failure rate excludes NA ratings from the denominator.</div>
            </div>
            <div class="qa-quality-card-body">
                @forelse($parameterFailureAnalysis as $parameter)
                    <div class="qa-quality-row">
                        <span title="{{ $parameter->parameter_name }}">{{ $parameter->parameter_code }} · {{ \Illuminate\Support\Str::limit($parameter->parameter_name, 22) }}</span>
                        <div class="qa-quality-track"><span style="width:{{ min(100,max(0,$parameter->failure_rate)) }}%;background:linear-gradient(90deg,#dc6b55,#efaa74)"></span></div>
                        <strong>{{ number_format($parameter->failure_rate,1) }}%</strong>
                    </div>
                @empty
                    <div class="qa-analytics-empty">No parameter ratings are available for this period.</div>
                @endforelse
            </div>
        </div>
        <div class="qa-quality-card">
            <div class="qa-quality-card-head">
                <h2 class="qa-quality-card-title">RAG Distribution</h2>
                <div class="qa-quality-card-note">Audit result distribution for the selected period.</div>
            </div>
            <div class="qa-quality-card-body">
                <div class="qa-rag-counts">
                    <div class="qa-rag-count qa-rag-green"><strong>{{ $ragDistribution['green'] }}</strong><span>Green</span></div>
                    <div class="qa-rag-count qa-rag-amber"><strong>{{ $ragDistribution['amber'] }}</strong><span>Amber</span></div>
                    <div class="qa-rag-count qa-rag-red"><strong>{{ $ragDistribution['red'] }}</strong><span>Red</span></div>
                </div>
            </div>
        </div>
        <div class="qa-quality-card">
            <div class="qa-quality-card-head">
                <h2 class="qa-quality-card-title">Team Quality Comparison</h2>
                <div class="qa-quality-card-note">Average AQS by team · selected period</div>
            </div>
            <div class="qa-quality-card-body">
                @forelse($teamQualityComparison as $teamQuality)
                    <div class="qa-quality-row">
                        <span>{{ \Illuminate\Support\Str::limit($teamQuality['team_name'], 24) }}</span>
                        <div class="qa-quality-track"><span style="width:{{ min(100,max(0,$teamQuality['average_aqs'])) }}%"></span></div>
                        <strong>{{ number_format($teamQuality['average_aqs'],1) }}%</strong>
                    </div>
                @empty
                    <div class="qa-analytics-empty">No team audit data for this period.</div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- =========================================================
         COUNSELLOR AUDIT TRACKING
    ========================================================== --}}

    <section class="qa-main-card" id="qa-counsellor-tracking">

        <div class="qa-card-header">
            <div>
                <h2 class="qa-card-title">Counsellor Audit Tracking</h2>

                <div class="qa-card-caption">
                    Weekly target coverage counts every completed Regular, Scheduled Live and Extra Audit. Multiple audits in one week count as one covered week.
                </div>
            </div>
        </div>

        <div class="qa-table-wrap">

            <table class="qa-table">

                <thead>
                    <tr>
                        <th>Counsellor</th>
                        <th>Team</th>
                        <th>Completed</th>
                        <th>Audit Mix (R / L / E)</th>
                        <th>Weekly Coverage</th>
                        <th>Latest AQS</th>
                        <th>Quality</th>
                        <th>Last Audit</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($counsellors as $counsellor)

                        @php
                            $stats = $counsellorAuditStats[$counsellor->id] ?? [
                                'audit_count' => 0, 'total_completed_audits' => 0,
                                'regular_count' => 0, 'live_count' => 0, 'extra_count' => 0,
                                'latest_aqs' => null, 'status' => null, 'last_audit' => null, 'latest_audit_id' => null,
                                'covered_weeks' => 0, 'required_weeks' => 0, 'coverage_percentage' => 0, 'coverage_status' => 'pending',
                            ];
                        @endphp

                        <tr>

                            {{-- Counsellor --}}
                            <td>
                                <strong>{{ $counsellor->name }}</strong>
                            </td>

                            {{-- Team --}}
                            <td>{{ $counsellor->team?->name ?? '—' }}</td>

                            {{-- Completed audit records: all audit types count once per unique QA audit record. --}}
                            <td>{{ $stats['total_completed_audits'] }}</td>

                            <td><span class="qa-small-muted">R {{ $stats['regular_count'] }} · L {{ $stats['live_count'] }} · E {{ $stats['extra_count'] }}</span></td>

                            <td class="qa-coverage-cell">
                                <strong>{{ $stats['covered_weeks'] }}/{{ $stats['required_weeks'] }}</strong>
                                <span class="qa-small-muted">{{ number_format($stats['coverage_percentage'], 1) }}%</span>
                                <div class="qa-coverage-bar"><span style="width:{{ min(100, max(0, $stats['coverage_percentage'])) }}%"></span></div>
                            </td>

                            {{-- Latest AQS --}}
                            <td>{{ $stats['latest_aqs'] !== null ? $stats['latest_aqs'] . '%' : '—' }}</td>

                            {{-- Latest quality status and weekly compliance --}}
                            <td>
                                @if($stats['status'] === 'green')
                                    <span class="qa-status qa-status-green">Green</span>
                                @elseif($stats['status'] === 'amber')
                                    <span class="qa-status qa-status-amber">Amber</span>
                                @elseif($stats['status'] === 'red')
                                    <span class="qa-status qa-status-red">Red</span>
                                @else
                                    <span class="qa-status qa-status-pending">No AQS</span>
                                @endif
                                <div class="qa-small-muted">{{ ucfirst(str_replace('_', ' ', $stats['coverage_status'])) }}</div>
                            </td>

                            {{-- Last Audit --}}
                            <td>
                                {{ !empty($stats['last_audit'])
                                    ? \Carbon\Carbon::parse($stats['last_audit'])->format('d M Y, h:i A')
                                    : '—'
                                }}
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div style="display:flex; gap:7px; flex-wrap:wrap;">

                                    @if($stats['latest_audit_id'])
                                        <a
                                            href="{{ route('qa.audit.result', $stats['latest_audit_id']) }}"
                                            style="display:inline-flex; align-items:center; justify-content:center; min-height:32px; padding:0 10px; border:1px solid #16a34a; border-radius:8px; background:#f0fdf4; color:#15803d; font-size:10px; font-weight:500; text-decoration:none; white-space:nowrap;"
                                        >
                                            View Result
                                        </a>
                                    @endif

                                    @if(auth()->user()->canAccessPermission('qa.audit.manage'))
                                    <a
                                        href="{{ route('qa.audit.create', $counsellor) }}"
                                        style="display:inline-flex; align-items:center; justify-content:center; min-height:32px; padding:0 11px; border:1px solid #2563eb; border-radius:8px; background:#eff6ff; color:#1d4ed8; font-size:10px; font-weight:500; text-decoration:none; white-space:nowrap;"
                                    >
                                        Start Audit
                                    </a>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9">
                                <div class="qa-empty">
                                    <div class="qa-empty-icon">QA</div>

                                    <div class="qa-empty-title">
                                        No counsellors available
                                    </div>

                                    <div class="qa-empty-text">
                                        There are currently no active counsellors assigned to your QA team access.
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================================
         QA INFORMATION
    ========================================================== --}}

    <div class="qa-bottom-grid">

        <div class="qa-info-card">
            <h3 class="qa-info-title">Audit Rules</h3>

            <div class="qa-info-list">

                <div class="qa-info-row">
                    <span class="qa-info-label">Parameters</span>
                    <span class="qa-info-value">8</span>
                </div>

                <div class="qa-info-row">
                    <span class="qa-info-label">Rating Options</span>
                    <span class="qa-info-value">Pass / Fail / NA</span>
                </div>

                <div class="qa-info-row">
                    <span class="qa-info-label">NA Treatment</span>
                    <span class="qa-info-value">Same as Pass</span>
                </div>

                <div class="qa-info-row">
                    <span class="qa-info-label">Weekly Audit Target</span>
                    <span class="qa-info-value">1 per counsellor</span>
                </div>

            </div>
        </div>

        <div class="qa-info-card">
            <h3 class="qa-info-title">AQS Status</h3>

            <div class="qa-info-list">

                <div class="qa-info-row">
                    <span class="qa-info-label">Green</span>
                    <span class="qa-info-value">100%</span>
                </div>

                <div class="qa-info-row">
                    <span class="qa-info-label">Amber</span>
                    <span class="qa-info-value">88–99%</span>
                </div>

                <div class="qa-info-row">
                    <span class="qa-info-label">Red</span>
                    <span class="qa-info-value">Below 88%</span>
                </div>

                <div class="qa-info-row">
                    <span class="qa-info-label">Live Audit</span>
                    <span class="qa-info-value">Counts when completed</span>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
/* ---------------------------------------------------------
   Dashboard background refresh

   - Refreshes only this dashboard page every 30 seconds.
   - Keeps the current URL/filter state.
   - Restores the previous scroll position after reload.
   - Skips refresh while the user is interacting with a form/control.
   - Also skips refresh while a KPI detail modal is open.
   --------------------------------------------------------- */
(function () {
    const REFRESH_MS = 30000;
    const SCROLL_KEY = 'qa-dashboard-scroll-y';

    function saveScrollPosition() {
        try {
            sessionStorage.setItem(SCROLL_KEY, String(window.scrollY || 0));
        } catch (e) {
            // Ignore storage errors; refresh still works.
        }
    }

    function restoreScrollPosition() {
        try {
            const saved = sessionStorage.getItem(SCROLL_KEY);
            if (saved !== null) {
                window.scrollTo(0, parseInt(saved, 10) || 0);
                sessionStorage.removeItem(SCROLL_KEY);
            }
        } catch (e) {
            // Ignore storage errors.
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        restoreScrollPosition();

        setInterval(function () {
            // Do not close a KPI detail popup while it is being viewed.
            if (document.body.classList.contains('qa-detail-modal-open')) {
                return;
            }

            const active = document.activeElement;
            const tag = active ? active.tagName : '';

            // Do not interrupt someone while they are using a control.
            if (['INPUT', 'SELECT', 'TEXTAREA', 'BUTTON'].includes(tag)) {
                return;
            }

            saveScrollPosition();
            window.location.reload();
        }, REFRESH_MS);
    });
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const periodSelect = document.getElementById('qa-period');
    const customDates = document.getElementById('qa-custom-dates');
    const teamSelect = document.getElementById('qa-team');
    const counsellorSelect = document.getElementById('qa-counsellor');

    /* CUSTOM DATE RANGE */
    function updateCustomDates() {
        if (!periodSelect || !customDates) {
            return;
        }

        customDates.classList.toggle(
            'is-visible',
            periodSelect.value === 'custom'
        );
    }

    if (periodSelect) {
        periodSelect.addEventListener('change', updateCustomDates);
        updateCustomDates();
    }

    /* TEAM → COUNSELLOR DEPENDENCY */
    function updateCounsellorOptions() {
        if (!teamSelect || !counsellorSelect) {
            return;
        }

        const selectedTeamId = teamSelect.value;
        const options = counsellorSelect.querySelectorAll('option[data-team-id]');

        options.forEach(function (option) {
            const optionTeamId = option.getAttribute('data-team-id');

            // All Teams selected.
            if (selectedTeamId === '') {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            // Specific Team selected.
            const matches = optionTeamId === selectedTeamId;
            option.hidden = !matches;
            option.disabled = !matches;
        });

        // Reset invalid counsellor selection.
        const selectedOption = counsellorSelect.options[counsellorSelect.selectedIndex];

        if (
            selectedOption &&
            selectedOption.dataset.teamId &&
            selectedTeamId !== '' &&
            selectedOption.dataset.teamId !== selectedTeamId
        ) {
            counsellorSelect.value = '';
        }
    }

    if (teamSelect) {
        teamSelect.addEventListener('change', updateCounsellorOptions);
        updateCounsellorOptions();
    }

});
</script>

<script>
/* ---------------------------------------------------------
   KPI DETAIL MODAL
   - Opens the relevant detail panel when a KPI is clicked.
   - Closes on close button, backdrop click, or Escape key.
   - Returns keyboard focus to the KPI card after closing.
   --------------------------------------------------------- */
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('qa-detail-modal');

    if (!modal) {
        return;
    }

    const triggers = document.querySelectorAll('.qa-kpi-trigger');
    const panels = modal.querySelectorAll('[data-qa-panel]');
    const title = document.getElementById('qa-detail-title');
    const closeButtons = modal.querySelectorAll('[data-qa-modal-close]');
    const closeButton = modal.querySelector('.qa-detail-close');
    const dialog = modal.querySelector('.qa-detail-dialog');

    let previousTrigger = null;

    const detailTitles = {
        today: 'Audits Today',
        weekly: 'Audits in Period',
        passed: 'Green Audits',
        average: 'Average AQS'
    };

    function openDetail(key, trigger) {
        const selectedPanel = Array.from(panels).find(function (panel) {
            return panel.dataset.qaPanel === key;
        });

        if (!selectedPanel) {
            return;
        }

        panels.forEach(function (panel) {
            panel.hidden = panel !== selectedPanel;
        });

        title.textContent = detailTitles[key] || 'Audit Details';
        dialog.dataset.detail = key;
        previousTrigger = trigger;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('qa-detail-modal-open');

        if (closeButton) {
            closeButton.focus();
        }
    }

    function closeDetail() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('qa-detail-modal-open');

        if (previousTrigger) {
            previousTrigger.focus();
            previousTrigger = null;
        }
    }

    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            openDetail(trigger.dataset.qaDetail, trigger);
        });
    });

    closeButtons.forEach(function (button) {
        button.addEventListener('click', closeDetail);
    });

    document.addEventListener('keydown', function (event) {
        if (!modal.classList.contains('is-open')) {
            return;
        }

        if (event.key === 'Escape') {
            closeDetail();
        }
    });

});
</script>

@endsection
