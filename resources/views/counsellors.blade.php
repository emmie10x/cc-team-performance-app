@extends('layouts.app')



@section('title', 'Counsellors Performance')

@push('head')
<style>
/* ==============================================================
   CC TEAM PERFORMANCE — PROFESSIONAL COUNSELLORS PAGE
   Page-scoped styles only. No external CSS, npm, or build required.
   ============================================================== */
.counsellor-page {
    --cc-ink: #17243b;
    --cc-muted: #718096;
    --cc-line: #e5ebf3;
    --cc-blue: #315efb;
    --cc-blue-dark: #2448d8;
    --cc-blue-soft: #eef3ff;
    --cc-green: #15845a;
    --cc-amber: #b7791f;
    --cc-red: #c24141;
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 8px 4px 34px;
    color: var(--cc-ink);
    font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
    font-size: 15px;
    line-height: 1.55;
}
.counsellor-page,
.counsellor-page * { box-sizing: border-box; }
.counsellor-page h1,
.counsellor-page h2,
.counsellor-page h3,
.counsellor-page p { font-family: inherit; }

/* Header */
.counsellor-page .counsellor-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 20px;
    margin: 4px 0 22px;
    padding: 25px 28px;
    border: 1px solid #e2e9f4;
    border-radius: 17px;
    background: linear-gradient(118deg, #fff 0%, #f4f7ff 100%);
    box-shadow: 0 7px 22px rgba(24, 43, 78, .045);
}
.counsellor-page .counsellor-header-left { min-width: 0; }
.counsellor-page .counsellor-eyebrow {
    margin: 0 0 7px;
    color: var(--cc-blue);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .13em;
    line-height: 1.4;
    text-transform: uppercase;
}
.counsellor-page .counsellor-page-title {
    margin: 0;
    color: #14213a;
    font-size: clamp(27px, 3vw, 34px);
    font-weight: 800;
    letter-spacing: -.045em;
    line-height: 1.15;
}
.counsellor-page .counsellor-page-subtitle {
    margin: 8px 0 0;
    color: #748198;
    font-size: 14px;
    line-height: 1.65;
}
.counsellor-page .counsellor-roster-badge {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    flex: 0 0 auto;
    padding: 8px 13px;
    border: 1px solid #dce6f8;
    border-radius: 999px;
    background: #fff;
    color: #56657d;
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    box-shadow: 0 3px 10px rgba(32, 66, 130, .04);
}
.counsellor-page .counsellor-roster-badge strong {
    display: inline-grid;
    place-items: center;
    min-width: 27px;
    height: 27px;
    padding: 0 7px;
    border-radius: 999px;
    background: var(--cc-blue);
    color: #fff;
    font-size: 12px;
    font-weight: 800;
}
.counsellor-page .live-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    flex: 0 0 8px;
    border-radius: 50%;
    background: #18a874;
    box-shadow: 0 0 0 4px #e7f8f1;
}

/* Filter panel */
.counsellor-page .counsellor-filters {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
    gap: 14px;
    margin: 0 0 22px;
    padding: 19px 20px;
    border: 1px solid var(--cc-line);
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 5px 17px rgba(27, 48, 87, .035);
}
.counsellor-page .counsellor-filter { min-width: 0; }
.counsellor-page .counsellor-filter-label {
    display: block;
    margin: 0 0 7px;
    color: #65748a;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .065em;
    text-transform: uppercase;
}
.counsellor-page .counsellor-filter select,
.counsellor-page select,
.counsellor-page input:not([type="checkbox"]):not([type="radio"]),
.counsellor-page textarea {
    max-width: 100%;
    min-height: 41px;
    padding: 9px 11px;
    border: 1px solid #dce4ef;
    border-radius: 9px;
    background-color: #fbfcfe;
    color: #263650;
    font-family: inherit;
    font-size: 14px;
    line-height: 1.45;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
}
.counsellor-page textarea { min-height: 74px; width: 100%; resize: vertical; }
.counsellor-page select:focus,
.counsellor-page input:focus,
.counsellor-page textarea:focus {
    outline: none;
    border-color: #86a1ff;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(49, 94, 251, .11);
}
.counsellor-page .counsellor-filter-help {
    display: block;
    margin-top: 6px;
    color: #8a97aa;
    font-size: 11px;
    line-height: 1.5;
}

/* Profile card */
.counsellor-page .counsellor-profile {
    margin: 0 0 22px;
    padding: 21px 22px;
    border: 1px solid #dfe8fa;
    border-radius: 16px;
    background: linear-gradient(115deg, #f6f8ff 0%, #fff 76%);
    box-shadow: 0 6px 20px rgba(35, 66, 130, .045);
}
.counsellor-page .counsellor-profile-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
.counsellor-page .counsellor-profile-identity {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}
.counsellor-page .counsellor-profile-avatar,
.counsellor-page .counsellor-mini-avatar {
    display: inline-grid;
    place-items: center;
    flex: 0 0 auto;
    border: 1px solid #d8e4ff;
    border-radius: 12px;
    background: #e8efff;
    color: #315efb;
    font-weight: 800;
}
.counsellor-page .counsellor-profile-avatar { width: 52px; height: 52px; font-size: 17px; }
.counsellor-page .counsellor-mini-avatar { width: 32px; height: 32px; margin-right: 8px; border-radius: 9px; font-size: 10px; vertical-align: middle; }
.counsellor-page .counsellor-profile-name-row {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.counsellor-page .counsellor-profile-name {
    margin: 0;
    color: #17243b;
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -.025em;
}
.counsellor-page .counsellor-profile-team,
.counsellor-page .counsellor-profile-status,
.counsellor-page .counsellor-profile-rank {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    margin-top: 5px;
    padding: 5px 9px;
    border: 1px solid #e3eaf5;
    border-radius: 999px;
    background: #f4f7fc;
    color: #596982;
    font-size: 10px;
    font-weight: 750;
}
.counsellor-page .counsellor-profile-rank { margin: 0; background: #edf2ff; color: #3153c9; }
.counsellor-page .counsellor-profile-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 11px;
    margin-top: 19px;
}
.counsellor-page .counsellor-profile-detail {
    min-width: 0;
    padding: 11px 13px;
    border: 1px solid #e8edf5;
    border-radius: 10px;
    background: rgba(255,255,255,.86);
}
.counsellor-page .counsellor-detail-label,
.counsellor-page .counsellor-stat-label,
.counsellor-page .counsellor-consolidated-label {
    display: block;
    color: #8290a4;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .09em;
    text-transform: uppercase;
}
.counsellor-page .counsellor-detail-value {
    display: block;
    margin-top: 5px;
    color: #293952;
    font-size: 12px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

/* Section cards and headings */
.counsellor-page .counsellor-section {
    margin: 0 0 21px;
    overflow: hidden;
    border: 1px solid var(--cc-line);
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 5px 17px rgba(27, 48, 87, .035);
}
.counsellor-page .counsellor-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding: 17px 21px;
    border-bottom: 1px solid #edf1f6;
    background: linear-gradient(180deg, #fff 0%, #fcfdff 100%);
}
.counsellor-page .counsellor-section-title {
    margin: 0;
    color: #1b2a43;
    font-size: 17px;
    font-weight: 800;
    letter-spacing: -.015em;
}
.counsellor-page .counsellor-section-subtitle {
    margin-top: 4px;
    color: #8491a5;
    font-size: 12px;
}
.counsellor-page .counsellor-section-body { padding: 19px 21px; }

/* KPI cards */
.counsellor-page .counsellor-snapshot-grid,
.counsellor-page .counsellor-consolidated-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(145px, 1fr));
    gap: 12px;
    margin: 0;
}
.counsellor-page .counsellor-stat,
.counsellor-page .counsellor-consolidated-stat {
    position: relative;
    min-width: 0;
    padding: 16px 17px;
    border: 1px solid #e7edf6;
    border-radius: 12px;
    background: #fff;
    box-shadow: 0 3px 11px rgba(27, 48, 87, .025);
}
.counsellor-page .counsellor-stat:first-child,
.counsellor-page .counsellor-consolidated-stat:first-child { border-top: 3px solid var(--cc-blue); }
.counsellor-page .counsellor-stat-value,
.counsellor-page .counsellor-consolidated-value {
    display: block;
    margin-top: 8px;
    color: #1a2942;
    font-size: clamp(21px, 2.2vw, 27px);
    font-weight: 800;
    letter-spacing: -.035em;
    line-height: 1.15;
    overflow-wrap: anywhere;
}
.counsellor-page .counsellor-stat-note {
    display: block;
    margin-top: 6px;
    color: #8a97a9;
    font-size: 10px;
}
.counsellor-page .counsellor-range {
    margin-bottom: 14px;
    color: #748198;
    font-size: 11px;
}

/* Summary pills and table */
.counsellor-page .counsellor-summary-pills { display: flex; flex-wrap: wrap; gap: 7px; }
.counsellor-page .counsellor-summary-pill {
    display: inline-flex;
    align-items: center;
    padding: 6px 10px;
    border: 1px solid #e5ebf4;
    border-radius: 999px;
    background: #f5f7fb;
    color: #56657c;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}
.counsellor-page .counsellor-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e7edf4;
    border-radius: 11px;
    background: #fff;
}
.counsellor-page .counsellor-table {
    width: 100%;
    min-width: 830px;
    border-collapse: separate;
    border-spacing: 0;
    color: #35445c;
    font-size: 13px;
}
.counsellor-page .counsellor-table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    padding: 12px 13px;
    border-bottom: 1px solid #e4eaf2;
    background: #f5f7fb;
    color: #65748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .06em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}
.counsellor-page .counsellor-table tbody td,
.counsellor-page .counsellor-table tfoot td {
    padding: 14px 14px;
    border-bottom: 1px solid #edf1f6;
    vertical-align: middle;
    white-space: nowrap;
}
.counsellor-page .counsellor-table tbody tr { transition: background .15s ease; }
.counsellor-page .counsellor-table tbody tr:hover { background: #f7f9ff; }
.counsellor-page .counsellor-table tbody tr:last-child td { border-bottom: 0; }
.counsellor-page .counsellor-table tfoot td {
    border-top: 1px solid #e2e9f2;
    border-bottom: 0;
    background: #f2f5fa;
    color: #1d2c45;
    font-weight: 800;
}
.counsellor-page .counsellor-name-link {
    display: inline-flex;
    align-items: center;
    color: #2d56df;
    font-weight: 750;
    text-decoration: none;
}
.counsellor-page .counsellor-name-link:hover { color: #173dbb; text-decoration: underline; }
.counsellor-page .percentage { font-weight: 800; font-variant-numeric: tabular-nums; }

/* Status badges */
.counsellor-page .badge,
.counsellor-page .counsellor-zone-badge {
    display: inline-flex;
    align-items: center;
    padding: 5px 9px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 800;
    line-height: 1.3;
    white-space: nowrap;
}
.counsellor-page .badge-success,
.counsellor-page .zone-green { background: #e9f8f0; border-color: #d0efdf; color: #16734d; }
.counsellor-page .badge-warning,
.counsellor-page .zone-amber { background: #fff6e5; border-color: #f7e8c4; color: #9b6815; }
.counsellor-page .badge-danger,
.counsellor-page .zone-red { background: #fff0f0; border-color: #f5dada; color: #b53b3b; }
.counsellor-page .badge-neutral { background: #f1f4f8; border-color: #e3e8ef; color: #66758a; }

/* Controls and desk-call panels */
.counsellor-page button,
.counsellor-page input[type="submit"] {
    min-height: 35px;
    padding: 8px 12px;
    border: 1px solid #d9e2ef;
    border-radius: 8px;
    background: #fff;
    color: #34445d;
    font-family: inherit;
    font-size: 11px;
    font-weight: 750;
    cursor: pointer;
    transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
}
.counsellor-page button:hover,
.counsellor-page input[type="submit"]:hover { transform: translateY(-1px); box-shadow: 0 5px 12px rgba(30, 55, 100, .09); }
.counsellor-page button:disabled { cursor: not-allowed; transform: none; box-shadow: none; }
.counsellor-page button[type="submit"],
.counsellor-page input[type="submit"] { border-color: var(--cc-blue); background: var(--cc-blue); color: #fff; }
.counsellor-page button[type="submit"]:hover,
.counsellor-page input[type="submit"]:hover { background: var(--cc-blue-dark); }
.counsellor-page input[type="checkbox"] { width: 15px; height: 15px; accent-color: var(--cc-blue); cursor: pointer; }
.counsellor-page details { border-radius: 10px; }
.counsellor-page details > summary { cursor: pointer; }
.counsellor-page #bulkDeskCallForm {
    margin: 0 0 16px !important;
    padding: 17px !important;
    border: 1px solid #e3eaf3 !important;
    border-radius: 12px !important;
    background: #fbfcff !important;
    box-shadow: 0 3px 12px rgba(27, 48, 87, .025);
}
.counsellor-page #bulkDeskCallForm label { color: #52627a !important; }
.counsellor-page #bulkDeskCallForm textarea,
.counsellor-page td textarea { width: 100% !important; border-color: #dce4ef !important; border-radius: 8px !important; }
.counsellor-page #bulkDeskCallSubmit { border-radius: 8px !important; font-weight: 800 !important; }
.counsellor-page .counsellor-empty {
    padding: 30px 18px;
    border: 1px dashed #d8e1ee;
    border-radius: 12px;
    background: #fbfcff;
    text-align: center;
}
.counsellor-page .counsellor-empty-title { margin: 0 0 5px; color: #263650; font-size: 13px; font-weight: 800; }
.counsellor-page .counsellor-empty-text { margin: 0; color: #8794a7; font-size: 11px; }
.counsellor-page .counsellor-consolidation-control { display: flex; align-items: center; gap: 9px; flex-wrap: wrap; }
.counsellor-page .counsellor-consolidation-control label { color: #718096; font-size: 10px; font-weight: 750; }
.counsellor-page .counsellor-consolidation-control {
    display: flex;
    align-items: flex-end;
    justify-content: flex-end;
    gap: 10px;
    padding: 9px 11px;
    border: 1px solid #e1e9f3;
    border-radius: 12px;
    background: #f8faff;
}
.counsellor-page .counsellor-consolidation-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 145px;
}
.counsellor-page .counsellor-consolidation-field label {
    color: #66758b;
    font-size: 9px;
    font-weight: 500;
    letter-spacing: .06em;
    text-transform: uppercase;
}
.counsellor-page .counsellor-consolidation-field select,
.counsellor-page .counsellor-consolidation-field input {
    min-height: 36px;
    border: 1px solid #d9e3ef;
    border-radius: 8px;
    background: #fff;
    color: #263b56;
    padding: 7px 10px;
    font-size: 11px;
}
.counsellor-page .counsellor-consolidation-apply {
    min-height: 36px;
    border: 1px solid #245fcb;
    border-radius: 8px;
    background: #245fcb;
    color: #fff;
    padding: 7px 12px;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
}
@media (max-width: 760px) {
    .counsellor-page .counsellor-consolidation-control { justify-content: flex-start; width: 100%; }
    .counsellor-page .counsellor-consolidation-field { flex: 1 1 145px; }
}

/* Responsive layout */
@media (max-width: 900px) {
    .counsellor-page .counsellor-header { padding: 21px; }
    .counsellor-page .counsellor-section-head,
    .counsellor-page .counsellor-section-body { padding: 16px; }
}
@media (max-width: 680px) {
    .counsellor-page { padding: 4px 0 24px; }
    .counsellor-page .counsellor-header { align-items: flex-start; flex-direction: column; padding: 19px; border-radius: 13px; }
    .counsellor-page .counsellor-filters { grid-template-columns: 1fr 1fr; padding: 14px; }
    .counsellor-page .counsellor-profile { padding: 16px; }
    .counsellor-page .counsellor-profile-details { grid-template-columns: 1fr 1fr; }
    .counsellor-page .counsellor-section-head,
    .counsellor-page .counsellor-section-body { padding: 14px; }
    .counsellor-page .counsellor-table { min-width: 760px; }
}
@media (max-width: 420px) {
    .counsellor-page .counsellor-filters,
    .counsellor-page .counsellor-profile-details { grid-template-columns: 1fr; }
    .counsellor-page .counsellor-snapshot-grid,
    .counsellor-page .counsellor-consolidated-grid { grid-template-columns: 1fr 1fr; }
    .counsellor-page .counsellor-profile-identity { align-items: flex-start; }
}

/* Counsellor name search */
.counsellor-page .counsellor-search-panel {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin: 0 0 13px;
    padding: 14px 16px;
    border: 1px solid #dce7f8;
    border-radius: 12px;
    background: linear-gradient(110deg, #ffffff 0%, #f5f8ff 100%);
    box-shadow: 0 4px 13px rgba(35, 66, 130, .04);
}
.counsellor-page .counsellor-search-field {
    flex: 1 1 320px;
    min-width: 220px;
}
.counsellor-page .counsellor-search-label {
    display: block;
    margin: 0 0 7px;
    color: #526b91;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .065em;
    text-transform: uppercase;
}
.counsellor-page .counsellor-search-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.counsellor-page .counsellor-search-icon {
    position: absolute;
    left: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #8193b1;
    pointer-events: none;
}
.counsellor-page .counsellor-search-input {
    width: 100%;
    min-height: 43px;
    padding: 10px 42px 10px 39px !important;
    border: 1px solid #d9e5f6 !important;
    border-radius: 9px !important;
    background: #fff !important;
    color: #263650 !important;
    font-size: 14px !important;
}
.counsellor-page .counsellor-search-input::placeholder { color: #9aa9bf; }
.counsellor-page .counsellor-search-input:focus {
    border-color: #86a1ff !important;
    box-shadow: 0 0 0 3px rgba(49, 94, 251, .11) !important;
}
.counsellor-page .counsellor-search-clear {
    position: absolute;
    right: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 29px;
    min-height: 29px;
    padding: 3px 8px !important;
    border: 0 !important;
    border-radius: 7px !important;
    background: #eef3ff !important;
    color: #315efb !important;
    font-size: 11px !important;
    font-weight: 800 !important;
}
.counsellor-page .counsellor-search-clear:hover { background: #e1eaff !important; }
.counsellor-page .counsellor-search-count {
    padding: 7px 10px;
    border: 1px solid #dce7f8;
    border-radius: 999px;
    background: #edf4ff;
    color: #3153b9;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}
.counsellor-page .counsellor-search-empty {
    margin: 0 0 12px;
    padding: 17px 14px;
    border: 1px dashed #cbdaf2;
    border-radius: 10px;
    background: #f7faff;
    color: #647895;
    font-size: 12px;
    text-align: center;
}
.counsellor-page .counsellor-search-empty[hidden],
.counsellor-page .counsellor-search-clear[hidden] { display: none !important; }
.counsellor-page .counsellor-data-row[hidden] { display: none !important; }

@media (max-width: 680px) {
    .counsellor-page .counsellor-search-panel {
        align-items: stretch;
        flex-direction: column;
    }
    .counsellor-page .counsellor-search-count { align-self: flex-start; }
    .counsellor-page .counsellor-search-field { min-width: 100%; }
}



/* ==============================================================
   PREMIUM BLUE THEME OVERRIDES — NOV 2026
   Visual-only layer. Keeps all Blade data, routes and JS intact.
   ============================================================== */
.counsellor-page {
    --cc-ink: #142b50;
    --cc-muted: #7185a5;
    --cc-line: #dce7f7;
    --cc-blue: #315efb;
    --cc-blue-dark: #1d45c7;
    --cc-blue-soft: #edf4ff;
    color: var(--cc-ink);
    background: linear-gradient(180deg, #f7f9ff 0%, #f0f5ff 100%);
    border-radius: 20px;
    padding: 12px 10px 36px;
}

/* Header: premium navy-to-blue gradient matching Super Admin */
.counsellor-page .counsellor-header {
    position: relative;
    overflow: hidden;
    border: 1px solid #294d80;
    background: linear-gradient(110deg, #172f52 0%, #1e4578 55%, #28538c 100%);
    box-shadow: 0 10px 28px rgba(20, 48, 85, .18);
}
.counsellor-page .counsellor-header::after {
    content: "";
    position: absolute;
    width: 270px;
    height: 270px;
    right: 10%;
    top: -145px;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 50%;
    background: rgba(255,255,255,.025);
    pointer-events: none;
}
.counsellor-page .counsellor-header-left { position: relative; z-index: 1; }
.counsellor-page .counsellor-eyebrow { color: #a9caff; }
.counsellor-page .counsellor-page-title { color: #ffffff; }
.counsellor-page .counsellor-page-subtitle { color: #d5e5ff; }
.counsellor-page .counsellor-roster-badge {
    position: relative;
    z-index: 2;
    border-color: rgba(255,255,255,.22);
    background: rgba(255,255,255,.10);
    color: #ffffff;
    box-shadow: 0 5px 16px rgba(0,0,0,.08);
}
.counsellor-page .counsellor-roster-badge strong {
    background: linear-gradient(135deg, #60a5fa, #2563eb);
}

/* Filters */
.counsellor-page .counsellor-filters {
    border-color: #d8e5f8;
    background: linear-gradient(120deg, #ffffff, #f7faff);
    box-shadow: 0 7px 22px rgba(37, 99, 235, .055);
}
.counsellor-page .counsellor-filter-label { color: #42618e; }
.counsellor-page .counsellor-filter select,
.counsellor-page select,
.counsellor-page input:not([type="checkbox"]):not([type="radio"]),
.counsellor-page textarea {
    border-color: #d3e0f4;
}
.counsellor-page .counsellor-filter select:hover,
.counsellor-page select:hover { border-color: #9bbaf2; }
.counsellor-page select:focus,
.counsellor-page input:focus,
.counsellor-page textarea:focus {
    border-color: #6f9cf5;
    box-shadow: 0 0 0 3px rgba(49, 94, 251, .12);
}

/* Content cards */
.counsellor-page .counsellor-section,
.counsellor-page .counsellor-profile {
    border-color: #dce7f7;
    box-shadow: 0 7px 23px rgba(30, 64, 120, .055);
}
.counsellor-page .counsellor-section-head {
    background: linear-gradient(110deg, #f0f5ff 0%, #ffffff 100%);
    border-bottom-color: #e1ebfa;
}
.counsellor-page .counsellor-section-title { color: #173b75; }
.counsellor-page .counsellor-section-subtitle { color: #7186a8; }

/* KPI and snapshot cards */
.counsellor-page .counsellor-stat,
.counsellor-page .counsellor-consolidated-stat {
    border-color: #dce7f8;
    background: linear-gradient(145deg, #ffffff 0%, #f5f8ff 100%);
    box-shadow: 0 4px 14px rgba(37, 99, 235, .045);
    transition: transform .2s ease, box-shadow .2s ease;
}
.counsellor-page .counsellor-stat:hover,
.counsellor-page .counsellor-consolidated-stat:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 20px rgba(37, 99, 235, .10);
}
.counsellor-page .counsellor-stat-label,
.counsellor-page .counsellor-consolidated-label,
.counsellor-page .counsellor-detail-label { color: #55739e; }
.counsellor-page .counsellor-stat-value,
.counsellor-page .counsellor-consolidated-value,
.counsellor-page .counsellor-detail-value { color: #173b75; }
.counsellor-page .counsellor-stat:first-child,
.counsellor-page .counsellor-consolidated-stat:first-child {
    border-top-color: #3975f6;
}

/* Summary pills */
.counsellor-page .counsellor-summary-pill {
    border-color: #dce7f8;
    background: #f5f8ff;
    color: #42618e;
}
.counsellor-page .counsellor-summary-pill:hover {
    border-color: #c4d8ff;
    background: #eaf2ff;
}

/* Counsellor search */
.counsellor-page .counsellor-search-panel {
    border-color: #cbdcff;
    background: linear-gradient(115deg, #ffffff 0%, #eff5ff 62%, #e7f0ff 100%);
    box-shadow: 0 7px 20px rgba(37, 99, 235, .075);
    padding: 17px 19px;
}
.counsellor-page .counsellor-search-label { color: #244d91; }
.counsellor-page .counsellor-search-input {
    min-height: 46px;
    border-color: #c9daf5 !important;
    background: #ffffff !important;
    box-shadow: 0 2px 7px rgba(37, 99, 235, .035);
}
.counsellor-page .counsellor-search-input:focus {
    border-color: #3977ef !important;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, .12) !important;
}
.counsellor-page .counsellor-search-count {
    border-color: #cbdcff;
    background: #dceaff;
    color: #1d4ed8;
}
.counsellor-page .counsellor-search-clear {
    background: #eaf1ff !important;
    color: #2455d8 !important;
}
.counsellor-page .counsellor-search-empty,
.counsellor-page .counsellor-empty {
    border-color: #cbdcff;
    background: #f3f7ff;
    color: #5e7599;
}

/* Table */
.counsellor-page .counsellor-table-wrap {
    border-color: #d8e5f6;
    border-radius: 13px;
    box-shadow: 0 4px 14px rgba(37, 99, 235, .035);
}
.counsellor-page .counsellor-table thead th {
    background: linear-gradient(110deg, #eaf2ff, #f4f7ff);
    color: #31558d;
    border-bottom-color: #d7e4f8;
}
.counsellor-page .counsellor-table tbody tr:nth-child(even) { background: #f9fbff; }
.counsellor-page .counsellor-table tbody tr:hover { background: #edf4ff; }
.counsellor-page .counsellor-table tbody td { color: #405572; }
.counsellor-page .counsellor-table tfoot td {
    background: #eaf2ff;
    color: #173b75;
}
.counsellor-page .counsellor-name-link { color: #1d55c9; }
.counsellor-page .counsellor-name-link:hover { color: #123b9e; }
.counsellor-page .counsellor-mini-avatar,
.counsellor-page .counsellor-profile-avatar {
    border-color: #c9dcff;
    background: linear-gradient(135deg, #e4efff, #cfe0ff);
    color: #1d4ed8;
}

/* Buttons and desk-call area */
.counsellor-page button[type="submit"],
.counsellor-page input[type="submit"],
.counsellor-page #bulkDeskCallSubmit {
    border-color: #2563eb;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #ffffff;
    box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
}
.counsellor-page button[type="submit"]:hover,
.counsellor-page input[type="submit"]:hover,
.counsellor-page #bulkDeskCallSubmit:hover {
    background: linear-gradient(135deg, #2563eb, #173fae);
}
.counsellor-page #bulkDeskCallForm {
    border-color: #d6e4f8 !important;
    background: linear-gradient(120deg, #f7faff, #edf4ff) !important;
}
.counsellor-page #bulkDeskCallForm label { color: #526b91 !important; }
.counsellor-page #bulkDeskCallForm textarea,
.counsellor-page td textarea { border-color: #cbdaf0 !important; }
.counsellor-page details > summary {
    background: linear-gradient(110deg, #edf4ff, #f8faff);
    border-bottom: 1px solid #dce8fa;
}
.counsellor-page details > summary:hover { background: #e8f1ff; }
.counsellor-page input[type="checkbox"] { accent-color: #315efb; }

/* Preserve semantic performance colors (green / amber / red). */
.counsellor-page .badge-success,
.counsellor-page .zone-green { color: #16734d; }
.counsellor-page .badge-warning,
.counsellor-page .zone-amber { color: #9b6815; }
.counsellor-page .badge-danger,
.counsellor-page .zone-red { color: #b53b3b; }

@media (max-width: 680px) {
    .counsellor-page { padding: 7px 5px 25px; }
    .counsellor-page .counsellor-header { border-radius: 14px; }
    .counsellor-page .counsellor-search-panel { padding: 14px; }
}


/* Final header color safeguards */
.counsellor-page .counsellor-header .counsellor-eyebrow { color: #a9caff !important; }
.counsellor-page .counsellor-header .counsellor-page-title { color: #ffffff !important; }
.counsellor-page .counsellor-header .counsellor-page-subtitle { color: #d5e5ff !important; }

/* Compact page header aligned with the Super Admin dashboard */
.counsellor-page .counsellor-header {
    align-items: center;
    gap: 18px;
    margin: 0 0 18px;
    padding: 18px 24px;
    border: 1px solid #dfe7f2;
    border-radius: 14px;
    background: linear-gradient(110deg, #172b4d 0%, #244a82 100%);
    box-shadow: 0 7px 20px rgba(23, 43, 77, .10);
}
.counsellor-page .counsellor-header::after {
    opacity: .35;
}
.counsellor-page .counsellor-header .counsellor-eyebrow {
    margin-bottom: 5px;
    font-size: 10px;
    letter-spacing: .11em;
}
.counsellor-page .counsellor-header .counsellor-page-title {
    font-size: clamp(23px, 2.2vw, 29px);
    font-weight: 750;
    letter-spacing: -.035em;
    line-height: 1.15;
}
.counsellor-page .counsellor-header .counsellor-page-subtitle {
    margin-top: 6px;
    font-size: 12px;
    line-height: 1.5;
}
.counsellor-page .counsellor-header .counsellor-roster-badge {
    gap: 8px;
    padding: 8px 11px;
    border-color: rgba(167, 243, 208, .45);
    border-radius: 999px;
    background: rgba(7, 35, 73, .28);
    color: #d1fae5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .02em;
    box-shadow: none;
}
.counsellor-page .counsellor-header .live-dot {
    width: 7px;
    height: 7px;
    flex-basis: 7px;
    box-shadow: 0 0 0 4px rgba(52, 211, 153, .14);
}
.counsellor-page .counsellor-header .counsellor-roster-badge strong {
    min-width: 23px;
    height: 23px;
    padding: 0 6px;
    font-size: 11px;
}

@media (max-width: 680px) {
    .counsellor-page .counsellor-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
        padding: 17px;
    }
}



/* Call to Desk: keep table rows compact and align the action column. */
.counsellor-page .counsellor-table .desk-call-cell {
    width: 250px;
    min-width: 235px;
    max-width: 270px;
    vertical-align: middle;
    white-space: normal;
}
.counsellor-page .desk-call-status {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 5px;
    min-width: 0;
}
.counsellor-page .desk-call-status-label {
    display: block;
    color: #24436f;
    font-size: 12px;
    font-weight: 800;
    line-height: 1.35;
}
.counsellor-page .desk-call-meta {
    display: block;
    max-width: 100%;
    color: #71829b;
    font-size: 10px;
    font-weight: 500;
    line-height: 1.4;
    white-space: normal;
    overflow-wrap: anywhere;
}
.counsellor-page .desk-call-inactive { color: #9aa6b7; }
.counsellor-page .desk-call-open {
    min-height: 33px;
    margin-top: 3px;
    padding: 7px 12px;
    border: 1px solid #2d5de7;
    border-radius: 8px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    line-height: 1.2;
    white-space: nowrap;
    box-shadow: 0 3px 8px rgba(37, 99, 235, .13);
}
.counsellor-page .desk-call-open:hover {
    background: linear-gradient(135deg, #2563eb, #173fae);
    box-shadow: 0 5px 12px rgba(37, 99, 235, .18);
}
.counsellor-page .desk-call-dialog {
    width: min(460px, calc(100vw - 32px));
    max-width: 460px;
    max-height: calc(100vh - 32px);
    margin: auto;
    padding: 0;
    overflow: auto;
    border: 1px solid #d7e3f5;
    border-radius: 16px;
    background: #fff;
    color: #243650;
    box-shadow: 0 24px 70px rgba(17, 37, 70, .24);
}
.counsellor-page .desk-call-dialog::backdrop {
    background: rgba(15, 31, 56, .46);
    backdrop-filter: blur(2px);
}
.counsellor-page .desk-call-dialog-form { padding: 22px; }
.counsellor-page .desk-call-dialog-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    margin: 0 0 8px;
}
.counsellor-page .desk-call-dialog-title {
    margin: 0;
    color: #18345d;
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -.02em;
}
.counsellor-page .desk-call-dialog-description {
    margin: 0 0 18px;
    color: #71829b;
    font-size: 12px;
    line-height: 1.5;
}
.counsellor-page .desk-call-dialog-close {
    display: inline-grid;
    place-items: center;
    width: 30px;
    min-width: 30px;
    height: 30px;
    min-height: 30px;
    padding: 0;
    border: 1px solid #e2eaf5;
    border-radius: 8px;
    background: #f7f9fd;
    color: #61728c;
    font-size: 18px;
    line-height: 1;
}
.counsellor-page .desk-call-dialog-recipient {
    margin: 0 0 15px;
    padding: 9px 11px;
    border: 1px solid #e2ebfa;
    border-radius: 9px;
    background: #f5f8ff;
    color: #31558d;
    font-size: 12px;
    font-weight: 750;
}
.counsellor-page .desk-call-dialog-label {
    display: block;
    margin: 0 0 7px;
    color: #52647e;
    font-size: 11px;
    font-weight: 800;
}
.counsellor-page .desk-call-dialog textarea {
    display: block;
    width: 100%;
    min-height: 94px;
    resize: vertical;
    padding: 11px 12px;
    border: 1px solid #d5e0ef;
    border-radius: 9px;
    background: #fbfcff;
    color: #263650;
    font: inherit;
    font-size: 13px;
}
.counsellor-page .desk-call-dialog-actions {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 17px;
}
.counsellor-page .desk-call-dialog-cancel {
    min-height: 37px;
    padding: 8px 14px;
    border: 1px solid #dbe4f0;
    border-radius: 8px;
    background: #fff;
    color: #52647e;
    font-size: 11px;
    font-weight: 750;
}
.counsellor-page .desk-call-dialog-submit {
    min-height: 37px;
    padding: 8px 15px;
    border: 1px solid #1d4ed8;
    border-radius: 8px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
}
@media (max-width: 680px) {
    .counsellor-page .counsellor-table .desk-call-cell {
        width: 225px;
        min-width: 225px;
    }
    .counsellor-page .desk-call-dialog-form { padding: 18px; }
}



/* Counsellors Performance — refined to match the TL Performance workspace. */
.counsellor-page {
    max-width: 1680px;
    padding: 8px 4px 34px;
    border-radius: 0;
    background: #f4f7fb;
    font-size: 13px;
}
.counsellor-page .counsellor-header {
    align-items: center;
    min-height: 118px;
    margin: 0 0 18px;
    padding: 22px 26px;
    border: 1px solid #244879;
    border-radius: 15px;
    background: linear-gradient(110deg, #172f52 0%, #1f477a 58%, #28568f 100%);
    box-shadow: 0 8px 22px rgba(23, 43, 77, .11);
}
.counsellor-page .counsellor-page-title { font-size: clamp(23px, 2.1vw, 29px); font-weight: 500 !important; letter-spacing: -.025em; }
.counsellor-page .counsellor-eyebrow { font-size: 10px; font-weight: 500 !important; letter-spacing: .12em; }
.counsellor-page .counsellor-page-subtitle { font-size: 12px; font-weight: 400; }
.counsellor-page .counsellor-roster-badge { font-weight: 500; }
.counsellor-page .counsellor-roster-badge strong { font-weight: 500; }
.counsellor-page .counsellor-filters,
.counsellor-page .counsellor-section,
.counsellor-page .counsellor-profile {
    border-color: #dce5f1;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(25, 49, 84, .045);
}
.counsellor-page .counsellor-filter-label,
.counsellor-page .counsellor-stat-label,
.counsellor-page .counsellor-consolidated-label,
.counsellor-page .counsellor-detail-label { font-weight: 500 !important; letter-spacing: .055em; }
.counsellor-page .counsellor-section-title,
.counsellor-page .counsellor-profile-name,
.counsellor-page .counsellor-stat-value,
.counsellor-page .counsellor-consolidated-value,
.counsellor-page .counsellor-detail-value { font-weight: 500 !important; }
.counsellor-page .counsellor-section-head { padding: 16px 19px; }
.counsellor-page .counsellor-section-title { font-size: 15px; color: #172f52; }
.counsellor-page .counsellor-section-subtitle { font-size: 11px; }
.counsellor-page .counsellor-stat,
.counsellor-page .counsellor-consolidated-stat { border-radius: 11px; box-shadow: 0 3px 12px rgba(29, 56, 96, .04); }
.counsellor-page .counsellor-table thead th { font-weight: 500 !important; letter-spacing: .055em; }
.counsellor-page .counsellor-table tbody td,
.counsellor-page .counsellor-table tfoot td { font-size: 12px; }
.counsellor-page .counsellor-table strong,
.counsellor-page .counsellor-name-link { font-weight: 500 !important; }
.counsellor-page .counsellor-summary-pill { font-weight: 400 !important; }
.counsellor-page .badge { font-weight: 500 !important; }
.counsellor-page .counsellor-section,
.counsellor-page .counsellor-profile { margin-bottom: 17px; }
@media (max-width: 680px) {
    .counsellor-page .counsellor-header { min-height: 0; padding: 17px; }
}



/* Final polish: compact typography and a clearer reporting-period treatment. */
.counsellor-page * {
    font-weight: 400 !important;
}
.counsellor-page :is(
    h1, h2, h3, strong, b, button, label, th,
    .counsellor-eyebrow,
    .counsellor-page-title,
    .counsellor-section-title,
    .counsellor-stat-value,
    .counsellor-consolidated-value,
    .counsellor-profile-name,
    .counsellor-detail-label,
    .counsellor-stat-label,
    .counsellor-consolidated-label,
    .counsellor-filter-label,
    .counsellor-summary-pill,
    .counsellor-roster-badge,
    .counsellor-profile-team,
    .counsellor-profile-status,
    .counsellor-profile-rank
) {
    font-weight: 500 !important;
}
.counsellor-page .counsellor-eyebrow,
.counsellor-page .counsellor-page-title,
.counsellor-page .counsellor-section-title,
.counsellor-page .counsellor-stat-value,
.counsellor-page .counsellor-consolidated-value,
.counsellor-page .counsellor-profile-name,
.counsellor-page .counsellor-detail-label,
.counsellor-page .counsellor-stat-label,
.counsellor-page .counsellor-consolidated-label,
.counsellor-page .counsellor-filter-label,
.counsellor-page .counsellor-table thead th,
.counsellor-page .counsellor-summary-pill,
.counsellor-page .counsellor-roster-badge,
.counsellor-page .counsellor-profile-team,
.counsellor-page .counsellor-profile-status,
.counsellor-page .counsellor-profile-rank {
    font-weight: 500 !important;
}
.counsellor-page .counsellor-range {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin: 0 0 17px;
    padding: 14px 16px;
    border: 1px solid #dfe8f5;
    border-radius: 12px;
    background: linear-gradient(100deg, #f5f8ff 0%, #ffffff 78%);
    color: #30415b;
}
.counsellor-page .counsellor-range-copy {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}
.counsellor-page .counsellor-range-kicker {
    color: #71819a;
    font-size: 10px;
    font-weight: 500;
    letter-spacing: .08em;
    text-transform: uppercase;
}
.counsellor-page .counsellor-range-dates {
    color: #1c3558;
    font-size: 17px;
    font-weight: 500;
    letter-spacing: -.015em;
}
.counsellor-page .counsellor-range-dates span {
    padding: 0 4px;
    color: #6e8fcb;
}
.counsellor-page .counsellor-range-academic {
    color: #8793a5;
    font-size: 11px;
}
.counsellor-page .counsellor-range-count,
.counsellor-page .counsellor-period-mode {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 30px;
    padding: 6px 11px;
    border: 1px solid #dbe6f8;
    border-radius: 999px;
    background: #ffffff;
    color: #315a9a;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
}
.counsellor-page .counsellor-consolidation-control select {
    border-radius: 9px;
    min-width: 145px;
}
@media (max-width: 640px) {
    .counsellor-page .counsellor-header { align-items: flex-start; padding: 20px; }
    .counsellor-page .counsellor-range-dates { font-size: 15px; }
}



/* ================================================================
   COUNSELLORS PERFORMANCE — EXECUTIVE WORKSPACE REFINEMENT
   Full-width canvas, portfolio overview, team cards and insight panels.
   Typography intentionally remains regular / medium (400 / 500).
   ================================================================ */
body:has(.counsellor-page) .main {
    max-width: none !important;
    padding: 26px clamp(18px, 2vw, 34px) 34px !important;
}
body:has(.counsellor-page) .page-shell {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
}
.counsellor-page {
    width: 100% !important;
    max-width: none !important;
    margin: 0 !important;
    padding: 0 0 36px !important;
    color: #182a43;
    font-size: 13px;
}
.counsellor-page * { font-weight: 400; }
.counsellor-page :is(h1,h2,h3,strong,b,label,th,.counsellor-page-title,.counsellor-section-title,.cp-kpi-value,.cp-team-name,.cp-insight-name) {
    font-weight: 500 !important;
}
.counsellor-page .counsellor-header {
    position: relative;
    isolation: isolate;
    min-height: 132px;
    margin: 0 0 18px;
    padding: 25px 30px;
    overflow: hidden;
    border: 1px solid #173b68;
    border-radius: 16px;
    background: linear-gradient(112deg, #172f52 0%, #214b80 60%, #2d5d9a 100%);
    box-shadow: 0 9px 25px rgba(20, 49, 88, .13);
}
.counsellor-page .counsellor-header::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 420px;
    height: 420px;
    top: -275px;
    right: 10%;
    border: 1px solid rgba(207,226,255,.15);
    border-radius: 50%;
    box-shadow: 0 0 0 35px rgba(207,226,255,.035), 0 0 0 75px rgba(207,226,255,.025);
}
.counsellor-page .counsellor-header-left { position: relative; z-index: 1; }
.counsellor-page .counsellor-eyebrow { color: #b9d2f3 !important; font-size: 10px; letter-spacing: .14em; margin-bottom: 7px; }
.counsellor-page .counsellor-page-title { color: #fff !important; font-size: clamp(26px, 2.1vw, 33px) !important; letter-spacing: -.035em; line-height: 1.16; }
.counsellor-page .counsellor-page-subtitle { color: #dbe8f8 !important; font-size: 13px; margin-top: 7px; }
.counsellor-page .counsellor-roster-badge { position: relative; z-index: 1; border: 1px solid rgba(192,220,255,.42); background: rgba(9,34,68,.25); color: #e2edfb; padding: 8px 13px; font-size: 11px; box-shadow: none; }
.counsellor-page .counsellor-roster-badge strong { background: #dceaff; color: #1d4c86; }
.counsellor-page .counsellor-filters {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 18px;
    padding: 19px 21px;
    border: 1px solid #dce5f0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 5px 17px rgba(25,49,84,.045);
}
.counsellor-page .counsellor-filter-label { color: #536984; font-size: 10px; letter-spacing: .09em; }
.counsellor-page .counsellor-filter select { min-height: 43px; width: 100%; border-color: #d8e2ef; background: #fbfcfe; border-radius: 9px; font-size: 13px; }
.counsellor-page .counsellor-filter-help { min-height: 15px; font-size: 10px; color: #8796aa; }

/* Executive overview blocks */
.counsellor-page .cp-overview { display: grid; gap: 16px; margin: 0 0 18px; }
.counsellor-page .cp-section-card { border: 1px solid #dce5f0; border-radius: 14px; background: #fff; box-shadow: 0 5px 17px rgba(25,49,84,.045); overflow: hidden; }
.counsellor-page .cp-section-head { display: flex; justify-content: space-between; align-items: center; gap: 14px; padding: 16px 20px; border-bottom: 1px solid #e7edf5; background: linear-gradient(110deg,#f6f9ff 0%,#fff 75%); }
.counsellor-page .cp-section-title { margin: 0; color: #1b3558; font-size: 15px; letter-spacing: -.01em; }
.counsellor-page .cp-section-subtitle { margin: 4px 0 0; color: #8391a5; font-size: 11px; }
.counsellor-page .cp-section-body { padding: 17px 19px 19px; }
.counsellor-page .cp-kpi-grid { display: grid; grid-template-columns: repeat(5,minmax(0,1fr)); gap: 13px; }
.counsellor-page .cp-kpi {
    position: relative;
    min-width: 0;
    padding: 17px 17px 15px;
    border: 1px solid #e0e8f2;
    border-top: 3px solid var(--cp-accent,#3975e8);
    border-radius: 12px;
    background: linear-gradient(145deg,#fff 0%,#f7faff 100%);
    box-shadow: 0 3px 12px rgba(30,58,98,.035);
    transition: transform .18s ease, box-shadow .18s ease;
}
.counsellor-page .cp-kpi:hover { transform: translateY(-2px); box-shadow: 0 8px 19px rgba(30,58,98,.075); }
.counsellor-page .cp-kpi-label { color: #74849a; font-size: 10px; letter-spacing: .085em; text-transform: uppercase; }
.counsellor-page .cp-kpi-value { margin-top: 8px; color: #1b3558; font-size: clamp(23px,2vw,29px); letter-spacing: -.035em; font-variant-numeric: tabular-nums; line-height: 1.1; }
.counsellor-page .cp-kpi-note { margin-top: 6px; color: #8a98aa; font-size: 10px; line-height: 1.4; }
.counsellor-page .cp-kpi-blue { --cp-accent:#3975e8; }
.counsellor-page .cp-kpi-green { --cp-accent:#1c9a70; }
.counsellor-page .cp-kpi-amber { --cp-accent:#d49a35; }
.counsellor-page .cp-kpi-red { --cp-accent:#d65b63; }
.counsellor-page .cp-kpi-slate { --cp-accent:#72839b; }

.counsellor-page .cp-health-row { display: grid; grid-template-columns: minmax(0,1.5fr) minmax(260px,1fr); gap: 16px; }
.counsellor-page .cp-health-card { padding: 17px 19px; border: 1px solid #e0e8f2; border-radius: 12px; background: #fff; }
.counsellor-page .cp-health-top { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
.counsellor-page .cp-health-title { color:#294365; font-size:12px; }
.counsellor-page .cp-health-total { color:#7b8aa0; font-size:10px; }
.counsellor-page .cp-health-track { display:flex; width:100%; height:10px; gap:3px; overflow:hidden; border-radius:99px; background:#edf1f6; }
.counsellor-page .cp-health-segment { min-width:0; height:100%; border-radius:99px; }
.counsellor-page .cp-health-legend { display:flex; flex-wrap:wrap; gap:15px; margin-top:12px; }
.counsellor-page .cp-health-legend-item { display:inline-flex; align-items:center; gap:6px; color:#6c7d93; font-size:10px; }
.counsellor-page .cp-health-dot { width:7px; height:7px; border-radius:50%; }
.counsellor-page .cp-health-side { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.counsellor-page .cp-health-stat { padding:12px 13px; border:1px solid #e5ebf3; border-radius:10px; background:#f9fbfe; }
.counsellor-page .cp-health-stat-label { color:#7c8ba0; font-size:10px; }
.counsellor-page .cp-health-stat-value { margin-top:5px; color:#1e3b62; font-size:20px; font-variant-numeric:tabular-nums; }

.counsellor-page .cp-team-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:12px; }
.counsellor-page .cp-team-card { display:block; min-width:0; padding:15px 16px 14px; border:1px solid #e1e9f3; border-radius:12px; background:#fff; color:inherit; text-decoration:none; transition:border-color .18s ease, transform .18s ease, box-shadow .18s ease; }
.counsellor-page .cp-team-card:hover { transform:translateY(-2px); border-color:#bcd0ef; box-shadow:0 8px 18px rgba(33,75,130,.07); }
.counsellor-page .cp-team-top { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; }
.counsellor-page .cp-team-name { color:#263f61; font-size:13px; }
.counsellor-page .cp-team-count { padding:4px 8px; border:1px solid #dce7f7; border-radius:999px; background:#f3f7ff; color:#466a9e; font-size:10px; white-space:nowrap; }
.counsellor-page .cp-team-meta { display:flex; justify-content:space-between; gap:10px; margin-top:13px; color:#8290a4; font-size:10px; }
.counsellor-page .cp-team-numbers { display:flex; justify-content:space-between; gap:10px; margin-top:5px; color:#425a78; font-size:11px; font-variant-numeric:tabular-nums; }
.counsellor-page .cp-team-progress { height:6px; margin-top:11px; overflow:hidden; border-radius:99px; background:#edf1f6; }
.counsellor-page .cp-team-progress span { display:block; height:100%; border-radius:99px; background:linear-gradient(90deg,#4d82df,#2d60bb); }
.counsellor-page .cp-team-footer { display:flex; justify-content:space-between; gap:10px; margin-top:7px; color:#8492a5; font-size:10px; }

.counsellor-page .cp-insight-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:15px; }
.counsellor-page .cp-insight-panel { min-width:0; padding:0; border:1px solid #e0e8f2; border-radius:12px; background:#fff; overflow:hidden; }
.counsellor-page .cp-insight-head { display:flex; justify-content:space-between; align-items:center; gap:10px; padding:14px 16px; border-bottom:1px solid #e8eef5; background:#fafcff; }
.counsellor-page .cp-insight-title { color:#294365; font-size:12px; }
.counsellor-page .cp-insight-subtitle { margin-top:3px; color:#8a97a9; font-size:10px; }
.counsellor-page .cp-insight-list { padding:4px 15px; }
.counsellor-page .cp-insight-item { display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid #eef2f7; text-decoration:none; color:inherit; }
.counsellor-page .cp-insight-item:last-child { border-bottom:0; }
.counsellor-page .cp-insight-avatar { display:grid; place-items:center; flex:0 0 32px; width:32px; height:32px; border:1px solid #d9e5f8; border-radius:9px; background:#edf3ff; color:#315eab; font-size:10px; }
.counsellor-page .cp-insight-main { flex:1; min-width:0; }
.counsellor-page .cp-insight-name { display:block; overflow:hidden; color:#294365; font-size:11px; text-overflow:ellipsis; white-space:nowrap; }
.counsellor-page .cp-insight-team { display:block; margin-top:2px; color:#8a97a9; font-size:10px; }
.counsellor-page .cp-insight-value { flex:0 0 auto; color:#37577f; font-size:11px; font-variant-numeric:tabular-nums; }
.counsellor-page .cp-insight-empty { padding:18px 15px; color:#8a97a9; font-size:11px; }

/* Directory becomes an intentional roster workspace rather than the whole page. */
.counsellor-page .counsellor-section { margin-bottom:18px; border:1px solid #dce5f0; border-radius:14px; box-shadow:0 5px 17px rgba(25,49,84,.045); }
.counsellor-page .counsellor-section-head { padding:17px 20px; background:linear-gradient(110deg,#f6f9ff 0%,#fff 78%); }
.counsellor-page .counsellor-section-title { color:#1d385c; font-size:15px; }
.counsellor-page .counsellor-section-subtitle { color:#8694a8; font-size:11px; }
.counsellor-page .counsellor-search-panel { margin:0 16px 14px; padding:13px 15px; border:1px solid #e0e8f3; border-radius:11px; background:#f7faff; box-shadow:none; }
.counsellor-page .counsellor-search-label { font-size:10px; letter-spacing:.08em; }
.counsellor-page .counsellor-search-input { min-height:42px; }
.counsellor-page .counsellor-table-wrap { margin:0 16px 16px; border:1px solid #e2e9f2; border-radius:11px; }
.counsellor-page .counsellor-table { min-width:970px; }
.counsellor-page .counsellor-table thead th { padding:13px 14px; background:#f3f6fb; color:#687b94; font-size:10px; }
.counsellor-page .counsellor-table tbody td { padding:15px 14px; color:#465c78; font-size:12px; }
.counsellor-page .counsellor-table tbody tr { transition:background .15s ease; }
.counsellor-page .counsellor-table tbody tr:hover { background:#f4f8ff; }
.counsellor-page .counsellor-table tfoot td { padding:13px 14px; background:#f4f7fc; color:#294365; }
.counsellor-page .counsellor-mini-avatar { width:34px; height:34px; border-radius:10px; }
.counsellor-page .counsellor-name-link { gap:7px; color:#2457a4; font-size:12px; }
.counsellor-page .cp-row-progress { width:76px; height:4px; margin-top:5px; overflow:hidden; border-radius:99px; background:#edf1f6; }
.counsellor-page .cp-row-progress span { display:block; height:100%; border-radius:99px; background:#3e78d8; }
.counsellor-page .counsellor-summary-pill { padding:6px 10px; border:1px solid #dfe7f2; background:#f7f9fc; color:#5e718a; }
.counsellor-page .counsellor-profile { border:1px solid #dce5f0; box-shadow:0 5px 17px rgba(25,49,84,.045); }
.counsellor-page .counsellor-stat { border:1px solid #e1e9f3; background:linear-gradient(145deg,#fff,#f7faff); }

@media (max-width: 1250px) {
    .counsellor-page .cp-kpi-grid { grid-template-columns:repeat(3,minmax(0,1fr)); }
    .counsellor-page .cp-team-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media (max-width: 900px) {
    body:has(.counsellor-page) .main { padding:18px 16px 26px !important; }
    .counsellor-page .counsellor-filters { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .counsellor-page .cp-health-row { grid-template-columns:1fr; }
}
@media (max-width: 640px) {
    .counsellor-page .counsellor-header { padding:18px; min-height:0; }
    .counsellor-page .counsellor-filters { grid-template-columns:1fr; padding:15px; }
    .counsellor-page .cp-kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
    .counsellor-page .cp-team-grid,
    .counsellor-page .cp-insight-grid { grid-template-columns:1fr; }
    .counsellor-page .cp-section-head { align-items:flex-start; flex-direction:column; }
    .counsellor-page .counsellor-section-head { align-items:flex-start; flex-direction:column; }
    .counsellor-page .counsellor-table-wrap { margin-left:10px; margin-right:10px; }
    .counsellor-page .counsellor-search-panel { margin-left:10px; margin-right:10px; }
}


/* Header Excel export button — matches the dashboard's compact download control. */
.counsellor-page .counsellor-header-actions {
    position: relative;
    z-index: 1;
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    flex: 0 0 auto;
}
.counsellor-page .counsellor-export-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    min-width: 42px;
    height: 42px;
    border: 1px solid rgba(219, 229, 241, .92);
    border-radius: 11px;
    background: rgba(255, 255, 255, .97);
    color: #2563eb;
    box-shadow: 0 3px 10px rgba(8, 25, 55, .12);
    text-decoration: none;
    cursor: pointer;
    transition: background .18s ease, border-color .18s ease, color .18s ease, transform .18s ease, box-shadow .18s ease;
}
.counsellor-page .counsellor-export-btn:hover {
    background: #ffffff;
    border-color: #bfdbfe;
    color: #1d4ed8;
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(8, 25, 55, .16);
}
.counsellor-page .counsellor-export-btn:focus-visible {
    outline: 3px solid rgba(96, 165, 250, .42);
    outline-offset: 3px;
}
.counsellor-page .counsellor-export-btn svg {
    display: block;
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}
@media (max-width: 680px) {
    .counsellor-page .counsellor-header-actions {
        align-self: flex-end;
        margin-top: 10px;
    }
}

</style>
@endpush



@section('content')



@php

    // Call to Desk has its own Support Centre workspace.
    // Keep a false compatibility flag so no legacy action appears here.
    $canSendDeskCalls = false;
    $deskCallStatuses = collect();

@endphp



<div class="counsellor-page">



    {{-- =========================================================

         PAGE HEADER

    ========================================================== --}}



    <header class="counsellor-header">



        <div class="counsellor-header-left">



            <div class="counsellor-eyebrow">

                CC Team Performance

            </div>



            <h1 class="counsellor-page-title">

                Counsellors Performance

            </h1>



            <p class="counsellor-page-subtitle">

                Monitor individual targets, application achievement and performance health.

            </p>



        </div>



        <div class="counsellor-header-actions">

            <a
                class="counsellor-export-btn"
                href="{{ route('counsellors.export', request()->query()) }}"
                title="Download Counsellors Performance as Excel"
                aria-label="Download Counsellors Performance as Excel"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3v11"></path>
                    <path d="m8 10 4 4 4-4"></path>
                    <path d="M5 17v3h14v-3"></path>
                </svg>
            </a>

            <div class="counsellor-roster-badge">

                <span class="live-dot"></span>

                <span>Active Counsellors</span>

                <strong>{{ $tableCounsellorCount }}</strong>

            </div>

        </div>



    </header>





    {{-- =========================================================

         FILTERS

    ========================================================== --}}



    <form

        method="GET"

        action="{{ route('counsellors') }}"

        id="counsellorFilters"

        class="counsellor-filters"

    >



        {{-- Academic Year --}}

        <div class="counsellor-filter">



            <label

                for="academic_year"

                class="counsellor-filter-label"

            >

                Academic Year

            </label>



            <select

                id="academic_year"

                name="academic_year"

            >



                @foreach($academicYears as $year)



                    <option

                        value="{{ $year->id }}"

                        @selected(

                            (string) $selectedAcademicYearId ===

                            (string) $year->id

                        )

                    >

                        {{ $year->name ?? ($year->start_date . ' - ' . $year->end_date) }}

                    </option>



                @endforeach



            </select>



            <div class="counsellor-filter-help">

                Controls available months and teams.

            </div>



        </div>





        {{-- Month --}}

        <div class="counsellor-filter">



            <label

                for="month"

                class="counsellor-filter-label"

            >

                Month

            </label>



            <select

                id="month"

                name="month"

            >



                <option

                    value="overall"

                    @selected($selectedMonth === 'overall')

                >

                    Overall

                </option>



                @foreach($availableMonths as $month)



                    <option

                        value="{{ $month }}"

                        @selected($selectedMonth === $month)

                    >

                        {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}

                    </option>



                @endforeach



            </select>



            <div class="counsellor-filter-help">

                Full October–September cycle for the selected academic year.

            </div>



        </div>





        {{-- CC Team --}}

        <div class="counsellor-filter">



            <label

                for="team"

                class="counsellor-filter-label"

            >

                CC Team

            </label>



            <select

                id="team"

                name="team"

            >



                <option

                    value=""

                    @selected(!$selectedTeamId)

                >

                    All CC Teams

                </option>



                @foreach($availableTeams as $team)



                    <option

                        value="{{ $team->id }}"

                        @selected(

                            (string) $selectedTeamId ===

                            (string) $team->id

                        )

                    >

                        {{ $team->name }}

                    </option>



                @endforeach



            </select>



            <div class="counsellor-filter-help">

                Shows teams with active counsellors.

            </div>



        </div>





        {{-- Counsellor --}}

        <div class="counsellor-filter">



            <label

                for="counsellor"

                class="counsellor-filter-label"

            >

                Counsellor

            </label>



            <select

                id="counsellor"

                name="counsellor"

            >



                <option

                    value=""

                    @selected(!$selectedCounsellorId)

                >

                    All Counsellors

                </option>



                @foreach($filterCounsellors as $counsellor)



                    <option

                        value="{{ $counsellor->id }}"

                        @selected(

                            (string) $selectedCounsellorId ===

                            (string) $counsellor->id

                        )

                    >

                        {{ $counsellor->name }}

                    </option>



                @endforeach



            </select>



            <div class="counsellor-filter-help">

                Follows the selected CC Team and current roster.

            </div>



        </div>



        @if($canSendDeskCalls)



    {{-- Performance Zone --}}

    <div class="counsellor-filter">

        <label

            for="performance_zone"

            class="counsellor-filter-label"

        >

            Performance Zone

        </label>



        <select

            id="performance_zone"

            name="performance_zone"

        >

            <option

                value="all"

                @selected($selectedPerformanceZone === 'all')

            >

                All Zones

            </option>



            <option

                value="green"

                @selected($selectedPerformanceZone === 'green')

            >

                Green (90%+)

            </option>



            <option

                value="amber"

                @selected($selectedPerformanceZone === 'amber')

            >

                Amber (60–89.9%)

            </option>



            <option

                value="red"

                @selected($selectedPerformanceZone === 'red')

            >

                Red (Below 60%)

            </option>



            <option

    value="no_data"

    @selected($selectedPerformanceZone === 'no_data')

>

    No Data (No assigned target)

</option>

        </select>



        <div class="counsellor-filter-help">

            Filter by achievement percentage.

        </div>

    </div>







@endif

        <input type="hidden" name="consolidation_period" value="{{ $selectedConsolidationPeriod }}">
        <input type="hidden" name="consolidation_from" value="{{ $selectedConsolidationCustomFrom }}">
        <input type="hidden" name="consolidation_to" value="{{ $selectedConsolidationCustomTo }}">

    </form>

    @php
        $cpRows = collect($counsellorRows ?? []);
        $cpCount = $cpRows->count();
        $cpTarget = (float) $cpRows->sum(fn ($row) => (float) ($row['target'] ?? 0));
        $cpAchieved = (float) $cpRows->sum(fn ($row) => (float) ($row['achieved'] ?? 0));
        $cpPending = max(0, $cpTarget - $cpAchieved);
        $cpPercent = $cpTarget > 0 ? round(($cpAchieved / $cpTarget) * 100, 1) : 0;
        $cpGreen = $cpRows->filter(fn ($row) => (float) ($row['percentage'] ?? 0) >= 90)->count();
        $cpAmber = $cpRows->filter(fn ($row) => (float) ($row['percentage'] ?? 0) >= 60 && (float) ($row['percentage'] ?? 0) < 90)->count();
        $cpRed = $cpRows->filter(fn ($row) => (float) ($row['percentage'] ?? 0) < 60 && ($row['status'] ?? '') !== 'No Data')->count();
        $cpNoData = $cpRows->filter(fn ($row) => ($row['status'] ?? '') === 'No Data')->count();
        $cpHealthTotal = max(1, $cpGreen + $cpAmber + $cpRed + $cpNoData);
        $cpTeams = $cpRows->groupBy(fn ($row) => (string) ($row['team']?->id ?? 'none'))
            ->map(function ($teamRows) {
                $first = $teamRows->first();
                $target = (float) $teamRows->sum(fn ($row) => (float) ($row['target'] ?? 0));
                $achieved = (float) $teamRows->sum(fn ($row) => (float) ($row['achieved'] ?? 0));
                return [
                    'id' => $first['team']?->id,
                    'name' => $first['team']?->name ?? 'Unassigned team',
                    'count' => $teamRows->count(),
                    'target' => $target,
                    'achieved' => $achieved,
                    'percentage' => $target > 0 ? round(($achieved / $target) * 100, 1) : 0,
                ];
            })
            ->sortBy('name')
            ->values();
        $cpTopRows = $cpRows->filter(fn ($row) => (float) ($row['target'] ?? 0) > 0)
            ->sortByDesc(fn ($row) => (float) ($row['percentage'] ?? 0))->take(4)->values();
        $cpAttentionRows = $cpRows->filter(fn ($row) => (float) ($row['target'] ?? 0) > 0)
            ->sortBy(fn ($row) => (float) ($row['percentage'] ?? 0))->take(4)->values();
        $cpFilterLabel = $selectedMonth === 'overall'
            ? 'Overall academic year'
            : (\Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y'));
    @endphp

    <section class="cp-overview" aria-label="Counsellor performance overview">
        <div class="cp-section-card">
            <div class="cp-section-head">
                <div>
                    <h2 class="cp-section-title">Performance Overview</h2>
                    <p class="cp-section-subtitle">A consolidated view of the counsellor roster for {{ $cpFilterLabel }}.</p>
                </div>
                <div class="counsellor-summary-pills">
                    <span class="counsellor-summary-pill">{{ $cpCount }} counsellors in view</span>
                    <span class="counsellor-summary-pill">{{ $cpTeams->count() }} CC Teams</span>
                </div>
            </div>
            <div class="cp-section-body">
                <div class="cp-kpi-grid">
                    <div class="cp-kpi cp-kpi-slate">
                        <div class="cp-kpi-label">Counsellors</div>
                        <div class="cp-kpi-value">{{ number_format($cpCount) }}</div>
                        <div class="cp-kpi-note">Current roster in selected filters</div>
                    </div>
                    <div class="cp-kpi cp-kpi-blue">
                        <div class="cp-kpi-label">Combined Target</div>
                        <div class="cp-kpi-value">{{ number_format($cpTarget, 0) }}</div>
                        <div class="cp-kpi-note">Assigned counsellor targets</div>
                    </div>
                    <div class="cp-kpi cp-kpi-green">
                        <div class="cp-kpi-label">Achieved</div>
                        <div class="cp-kpi-value">{{ number_format($cpAchieved, 0) }}</div>
                        <div class="cp-kpi-note">Attributed application achievement</div>
                    </div>
                    <div class="cp-kpi cp-kpi-amber">
                        <div class="cp-kpi-label">Remaining</div>
                        <div class="cp-kpi-value">{{ number_format($cpPending, 0) }}</div>
                        <div class="cp-kpi-note">Target balance across this roster</div>
                    </div>
                    <div class="cp-kpi cp-kpi-red">
                        <div class="cp-kpi-label">Achievement</div>
                        <div class="cp-kpi-value">{{ number_format($cpPercent, 1) }}%</div>
                        <div class="cp-kpi-note">Achieved against assigned target</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="cp-health-row">
            <div class="cp-health-card">
                <div class="cp-health-top">
                    <div class="cp-health-title">Performance Health Distribution</div>
                    <div class="cp-health-total">{{ $cpCount }} counsellors</div>
                </div>
                <div class="cp-health-track" role="img" aria-label="{{ $cpGreen }} top, {{ $cpAmber }} improving, {{ $cpRed }} at risk, {{ $cpNoData }} no data">
                    <span class="cp-health-segment" style="width:{{ ($cpGreen / $cpHealthTotal) * 100 }}%;background:#26966d;"></span>
                    <span class="cp-health-segment" style="width:{{ ($cpAmber / $cpHealthTotal) * 100 }}%;background:#d49a35;"></span>
                    <span class="cp-health-segment" style="width:{{ ($cpRed / $cpHealthTotal) * 100 }}%;background:#d65b63;"></span>
                    <span class="cp-health-segment" style="width:{{ ($cpNoData / $cpHealthTotal) * 100 }}%;background:#a6b2c2;"></span>
                </div>
                <div class="cp-health-legend">
                    <span class="cp-health-legend-item"><i class="cp-health-dot" style="background:#26966d;"></i>Top {{ $cpGreen }}</span>
                    <span class="cp-health-legend-item"><i class="cp-health-dot" style="background:#d49a35;"></i>Improving {{ $cpAmber }}</span>
                    <span class="cp-health-legend-item"><i class="cp-health-dot" style="background:#d65b63;"></i>At Risk {{ $cpRed }}</span>
                    <span class="cp-health-legend-item"><i class="cp-health-dot" style="background:#a6b2c2;"></i>No Data {{ $cpNoData }}</span>
                </div>
            </div>
            <div class="cp-health-side">
                <div class="cp-health-stat">
                    <div class="cp-health-stat-label">Top Performers</div>
                    <div class="cp-health-stat-value" style="color:#16835e;">{{ $topCount }}</div>
                </div>
                <div class="cp-health-stat">
                    <div class="cp-health-stat-label">Needs Improvement</div>
                    <div class="cp-health-stat-value" style="color:#b77b22;">{{ $improvementCount }}</div>
                </div>
                <div class="cp-health-stat">
                    <div class="cp-health-stat-label">At Risk</div>
                    <div class="cp-health-stat-value" style="color:#c64c55;">{{ $riskCount }}</div>
                </div>
                <div class="cp-health-stat">
                    <div class="cp-health-stat-label">Selected Period</div>
                    <div class="cp-health-stat-value" style="font-size:15px;">{{ $selectedMonth === 'overall' ? 'Full year' : \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('M Y') }}</div>
                </div>
            </div>
        </div>

        <div class="cp-section-card">
            <div class="cp-section-head">
                <div>
                    <h2 class="cp-section-title">CC Team Performance</h2>
                    <p class="cp-section-subtitle">Compare assigned counsellor target and achievement across teams. Select a team card to filter the directory.</p>
                </div>
                <span class="counsellor-summary-pill">{{ $cpTeams->count() }} teams</span>
            </div>
            <div class="cp-section-body">
                <div class="cp-team-grid">
                    @forelse($cpTeams as $teamSummary)
                        @php
                            $teamProgress = min(100, max(0, (float) $teamSummary['percentage']));
                            $teamFilterUrl = $teamSummary['id']
                                ? request()->fullUrlWithQuery(['team' => $teamSummary['id'], 'counsellor' => null, 'performance_zone' => 'all'])
                                : request()->fullUrlWithQuery(['team' => null, 'counsellor' => null]);
                        @endphp
                        <a class="cp-team-card" href="{{ $teamFilterUrl }}">
                            <div class="cp-team-top">
                                <span class="cp-team-name">{{ $teamSummary['name'] }}</span>
                                <span class="cp-team-count">{{ $teamSummary['count'] }} counsellors</span>
                            </div>
                            <div class="cp-team-meta"><span>Target</span><span>Achieved</span></div>
                            <div class="cp-team-numbers">
                                <span>{{ number_format($teamSummary['target'], 0) }}</span>
                                <span>{{ number_format($teamSummary['achieved'], 0) }}</span>
                            </div>
                            <div class="cp-team-progress"><span style="width:{{ $teamProgress }}%;"></span></div>
                            <div class="cp-team-footer">
                                <span>{{ number_format($teamSummary['percentage'], 1) }}% achieved</span>
                                <span>View team <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                    @empty
                        <div class="cp-insight-empty">No team performance is available for the selected filters.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="cp-insight-grid">
            <div class="cp-insight-panel">
                <div class="cp-insight-head">
                    <div>
                        <div class="cp-insight-title">Leading Performers</div>
                        <div class="cp-insight-subtitle">Highest achievement against assigned target</div>
                    </div>
                    <span class="counsellor-summary-pill">Top 4</span>
                </div>
                <div class="cp-insight-list">
                    @forelse($cpTopRows as $spotlightRow)
                        @php
                            $spotlightName = trim($spotlightRow['counsellor']->name ?? 'Counsellor');
                            $spotlightInitials = collect(preg_split('/\s+/', $spotlightName))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
                            $spotlightUrl = request()->fullUrlWithQuery(['counsellor' => $spotlightRow['counsellor']->id, 'team' => $spotlightRow['team']?->id]);
                        @endphp
                        <a class="cp-insight-item" href="{{ $spotlightUrl }}">
                            <span class="cp-insight-avatar">{{ $spotlightInitials ?: 'C' }}</span>
                            <span class="cp-insight-main">
                                <span class="cp-insight-name">{{ $spotlightName }}</span>
                                <span class="cp-insight-team">{{ $spotlightRow['team']?->name ?? '—' }}</span>
                            </span>
                            <span class="cp-insight-value" style="color:#16835e;">{{ number_format((float) $spotlightRow['percentage'], 1) }}%</span>
                        </a>
                    @empty
                        <div class="cp-insight-empty">No achieved performance is available yet.</div>
                    @endforelse
                </div>
            </div>
            <div class="cp-insight-panel">
                <div class="cp-insight-head">
                    <div>
                        <div class="cp-insight-title">Attention Required</div>
                        <div class="cp-insight-subtitle">Lowest achievement against assigned target</div>
                    </div>
                    <span class="counsellor-summary-pill">Review focus</span>
                </div>
                <div class="cp-insight-list">
                    @forelse($cpAttentionRows as $spotlightRow)
                        @php
                            $spotlightName = trim($spotlightRow['counsellor']->name ?? 'Counsellor');
                            $spotlightInitials = collect(preg_split('/\s+/', $spotlightName))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
                            $spotlightUrl = request()->fullUrlWithQuery(['counsellor' => $spotlightRow['counsellor']->id, 'team' => $spotlightRow['team']?->id]);
                        @endphp
                        <a class="cp-insight-item" href="{{ $spotlightUrl }}">
                            <span class="cp-insight-avatar" style="background:#fff3f3;border-color:#f3dddd;color:#b94a4f;">{{ $spotlightInitials ?: 'C' }}</span>
                            <span class="cp-insight-main">
                                <span class="cp-insight-name">{{ $spotlightName }}</span>
                                <span class="cp-insight-team">{{ $spotlightRow['team']?->name ?? '—' }}</span>
                            </span>
                            <span class="cp-insight-value" style="color:#c64c55;">{{ number_format((float) $spotlightRow['percentage'], 1) }}%</span>
                        </a>
                    @empty
                        <div class="cp-insight-empty">No counsellors with assigned targets are available in this view.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         SELECTED COUNSELLOR





    {{-- =========================================================

         SELECTED COUNSELLOR

    ========================================================== --}}



    @if($selectedCounsellor)



        @php



            $profileName =

                trim($selectedCounsellor->name ?? '');



            $profileInitials = collect(

                preg_split('/\s+/', $profileName)

            )

            ->filter()

            ->take(2)

            ->map(

                fn ($part) =>

                    strtoupper(substr($part, 0, 1))

            )

            ->implode('');



            if ($profileInitials === '') {

                $profileInitials = 'C';

            }



        @endphp





        <section class="counsellor-profile">



            <div class="counsellor-profile-head">



                <div class="counsellor-profile-identity">



                    <div class="counsellor-profile-avatar">

                        {{ $profileInitials }}

                    </div>



                    <div>



                        <div class="counsellor-profile-name-row">



    @if($selectedCounsellorRank)

        <span class="counsellor-profile-rank">

            #{{ $selectedCounsellorRank }}

        </span>

    @endif



    <h2 class="counsellor-profile-name">

        {{ $selectedCounsellor->name }}

    </h2>



    @if($selectedCounsellorZone)

    <span

        class="

            counsellor-zone-badge

            {{

                $selectedCounsellorZone === 'Green'

                    ? 'zone-green'

                    : (

                        $selectedCounsellorZone === 'Amber'

                            ? 'zone-amber'

                            : 'zone-red'

                        )

                }}"

        title="{{ $selectedCounsellorZone }} Zone"

        aria-label="{{ $selectedCounsellorZone }} Zone"

    ></span>

@endif



</div>



                        <div class="counsellor-profile-team">

                            {{ $selectedCounsellor->team?->name ?? 'No Team Assigned' }}

                        </div>



                    </div>



                </div>





                <div class="counsellor-profile-status">



                    <span class="live-dot"></span>



                    Current Counsellor



                </div>



            </div>





            <div class="counsellor-profile-details">



                <div class="counsellor-profile-detail">



                    <div class="counsellor-detail-label">

                        Email

                    </div>



                    <div class="counsellor-detail-value">

                        {{ $selectedCounsellor->email ?: '—' }}

                    </div>



                </div>





                <div class="counsellor-profile-detail">



                    <div class="counsellor-detail-label">

                        Agency

                    </div>



                    <div class="counsellor-detail-value">

                        {{ $selectedCounsellor->agency_name ?: '—' }}

                    </div>



                </div>





                <div class="counsellor-profile-detail">



                    <div class="counsellor-detail-label">

                        Date of Joining

                    </div>



                    <div class="counsellor-detail-value">



                        @if($selectedCounsellor->doj)

                            {{ \Carbon\Carbon::parse($selectedCounsellor->doj)->format('d M Y') }}

                        @else

                            —

                        @endif



                    </div>



                </div>





                <div class="counsellor-profile-detail">



                    <div class="counsellor-detail-label">

                        Acknowledgment

                    </div>



                    <div class="counsellor-detail-value">

                        {{ $selectedCounsellor->acknowledgment ?: '—' }}

                    </div>



                </div>





                <div class="counsellor-profile-detail">



    <div class="counsellor-detail-label">

        Status

    </div>



    <div class="counsellor-detail-value">

        Active Counsellor

    </div>



</div>









            </div>



        </section>





        {{-- =====================================================

             PERFORMANCE SNAPSHOT

        ====================================================== --}}



        <section class="counsellor-section">



            <div class="counsellor-section-head">



                <div>



                    <h3 class="counsellor-section-title">

                        Performance Snapshot

                    </h3>



                    <div class="counsellor-section-subtitle">

                        Performance for the selected filters.

                    </div>



                </div>



            </div>





            <div class="counsellor-section-body">



                <div class="counsellor-snapshot-grid">



                    {{-- Target --}}

                    <div class="counsellor-stat">



                        <div class="counsellor-stat-label">

                            Target

                        </div>



                        <div class="counsellor-stat-value">

                            {{ number_format($totalTarget, 0) }}

                        </div>



                        <div class="counsellor-stat-note">

                            Total target

                        </div>



                    </div>





                    {{-- Achieved --}}

                    <div class="counsellor-stat">



                        <div class="counsellor-stat-label">

                            Achieved

                        </div>



                        <div class="counsellor-stat-value">

                            {{ number_format($totalAchieved, 0) }}

                        </div>



                        <div class="counsellor-stat-note">

                            Actual achievement

                        </div>



                    </div>





                    {{-- Pending --}}

                    <div class="counsellor-stat">



                        <div class="counsellor-stat-label">

                            Pending

                        </div>



                        <div class="counsellor-stat-value">

                            {{ number_format($totalPending, 0) }}

                        </div>



                        <div class="counsellor-stat-note">

                            Target remaining

                        </div>



                    </div>





                    {{-- Achievement --}}

                    <div class="counsellor-stat">



                        <div class="counsellor-stat-label">

                            Achievement

                        </div>



                        <div

                            class="counsellor-stat-value"

                            style="

                                color:

                                {{ $achievementPercentage >= 90

                                    ? '#16a34a'

                                    : ($achievementPercentage >= 60

                                        ? '#d97706'

                                        : '#dc2626') }};

                            "

                        >

                            {{ number_format($achievementPercentage, 1) }}%

                        </div>



                        <div class="counsellor-stat-note">

                            Achievement percentage

                        </div>



                    </div>





                    {{-- Applications --}}

                    <div class="counsellor-stat">



                        <div class="counsellor-stat-label">

                            Applications

                        </div>



                        <div class="counsellor-stat-value">

                            {{ number_format($totalApplications, 0) }}

                        </div>



                        <div class="counsellor-stat-note">

                            Applications achieved

                        </div>



                    </div>



                </div>



            </div>



        </section>





        {{-- =====================================================

             CONSOLIDATED PERFORMANCE

        ====================================================== --}}



        <section class="counsellor-section">



            <div class="counsellor-section-head">



                <div>



                    <h3 class="counsellor-section-title">

                        Consolidated Performance

                    </h3>



                    <div class="counsellor-section-subtitle">

                        {{ $consolidationWindowDescription ?? 'Performance across the selected reporting period.' }}

                    </div>



                </div>





                <form
                    method="GET"
                    action="{{ route('counsellors') }}"
                    class="counsellor-consolidation-control"
                    id="counsellorConsolidationForm"
                >
                    <input type="hidden" name="academic_year" value="{{ $selectedAcademicYearId }}">
                    <input type="hidden" name="month" value="{{ $selectedMonth }}">
                    <input type="hidden" name="team" value="{{ $selectedTeamId }}">
                    <input type="hidden" name="counsellor" value="{{ $selectedCounsellorId }}">
                    <input type="hidden" name="performance_zone" value="{{ $selectedPerformanceZone }}">

                    <div class="counsellor-consolidation-field">
                        <label for="consolidation_period">Reporting Window</label>
                        <select
                            id="consolidation_period"
                            name="consolidation_period"
                            onchange="this.form.submit()"
                        >
                            <option value="3" @selected($selectedConsolidationPeriod === '3')>Last 3 Months</option>
                            <option value="4" @selected($selectedConsolidationPeriod === '4')>Last 4 Months</option>
                            <option value="6" @selected($selectedConsolidationPeriod === '6')>Last 6 Months</option>
                            <option value="custom" @selected($selectedConsolidationPeriod === 'custom')>Custom Range</option>
                            <option value="full_year" @selected($selectedConsolidationPeriod === 'full_year')>Full Academic Year (12 Months)</option>
                        </select>
                    </div>

                    @if($selectedConsolidationPeriod === 'custom')
                        <div class="counsellor-consolidation-field">
                            <label for="consolidation_from">From</label>
                            <input
                                type="month"
                                id="consolidation_from"
                                name="consolidation_from"
                                value="{{ $selectedConsolidationCustomFrom }}"
                                min="{{ $academicYear ? \Carbon\Carbon::parse($academicYear->start_date)->format('Y-m') : '' }}"
                                max="{{ $academicYear ? \Carbon\Carbon::parse($academicYear->end_date)->format('Y-m') : '' }}"
                                required
                            >
                        </div>
                        <div class="counsellor-consolidation-field">
                            <label for="consolidation_to">To</label>
                            <input
                                type="month"
                                id="consolidation_to"
                                name="consolidation_to"
                                value="{{ $selectedConsolidationCustomTo }}"
                                min="{{ $academicYear ? \Carbon\Carbon::parse($academicYear->start_date)->format('Y-m') : '' }}"
                                max="{{ $academicYear ? \Carbon\Carbon::parse($academicYear->end_date)->format('Y-m') : '' }}"
                                required
                            >
                        </div>
                        <button type="submit" class="counsellor-consolidation-apply">Apply Range</button>
                    @endif
                </form>



            </div>





            <div class="counsellor-section-body">



                @if(

                    $consolidationStartMonthLabel &&

                    $consolidationEndMonthLabel

                )



                    <div class="counsellor-range">
                        <div class="counsellor-range-copy">
                            <span class="counsellor-range-kicker">
                                {{ ($consolidationMode ?? 'rolling') === 'academic_year' ? 'Full academic-year period' : (($consolidationMode ?? 'rolling') === 'custom' ? 'Custom reporting period' : 'Consolidated reporting window') }}
                            </span>
                            <strong class="counsellor-range-dates">
                                {{ $consolidationStartMonthLabel }} <span aria-hidden="true">→</span> {{ $consolidationEndMonthLabel }}
                            </strong>
                            @if(!empty($academicYearPeriodLabel))
                                <span class="counsellor-range-academic">Academic year: {{ $academicYearPeriodLabel }}</span>
                            @endif
                        </div>
                        <span class="counsellor-range-count">
                            {{ (int) ($consolidationMonthsIncluded ?? 0) }} {{ (int) ($consolidationMonthsIncluded ?? 0) === 1 ? 'month' : 'months' }} included
                        </span>
                    </div>





                    {{-- Consolidated summary --}}

                    <div class="counsellor-consolidated-grid">



                        <div class="counsellor-consolidated-stat">



                            <div class="counsellor-consolidated-label">

                                Target

                            </div>



                            <div class="counsellor-consolidated-value">

                                {{ number_format($consolidatedTarget, 0) }}

                            </div>



                        </div>





                        <div class="counsellor-consolidated-stat">



                            <div class="counsellor-consolidated-label">

                                Achieved

                            </div>



                            <div class="counsellor-consolidated-value">

                                {{ number_format($consolidatedAchieved, 0) }}

                            </div>



                        </div>





                        <div class="counsellor-consolidated-stat">



                            <div class="counsellor-consolidated-label">

                                Pending

                            </div>



                            <div class="counsellor-consolidated-value">

                                {{ number_format($consolidatedPending, 0) }}

                            </div>



                        </div>





                        <div class="counsellor-consolidated-stat">



                            <div class="counsellor-consolidated-label">

                                Applications

                            </div>



                            <div class="counsellor-consolidated-value">

                                {{ number_format($consolidatedApplications, 0) }}

                            </div>



                        </div>





                        <div class="counsellor-consolidated-stat">



                            <div class="counsellor-consolidated-label">

                                Consolidated %

                            </div>



                            <div

                                class="counsellor-consolidated-value"

                                style="

                                    color:

                                    {{ $consolidatedAchievementPercentage >= 90

                                        ? '#16a34a'

                                        : ($consolidatedAchievementPercentage >= 60

                                            ? '#d97706'

                                            : '#dc2626') }};

                                "

                            >

                                {{ number_format($consolidatedAchievementPercentage, 1) }}%

                            </div>



                        </div>





                        <div class="counsellor-consolidated-stat">



                            <div class="counsellor-consolidated-label">

                                Monthly Avg %

                            </div>



                            <div

                                class="counsellor-consolidated-value"

                                style="

                                    color:

                                    {{ $consolidatedAverageMonthlyPercentage >= 90

                                        ? '#16a34a'

                                        : ($consolidatedAverageMonthlyPercentage >= 60

                                            ? '#d97706'

                                            : '#dc2626') }};

                                "

                            >

                                {{ number_format($consolidatedAverageMonthlyPercentage, 1) }}%

                            </div>



                        </div>



                    </div>





                    {{-- Monthly breakdown --}}

                    @if($consolidatedPerformance->isNotEmpty())



                        <div class="counsellor-table-wrap">



                            <table class="counsellor-table">



                                <thead>



                                    <tr>

                                        <th>Month</th>

                                        <th>Target</th>

                                        <th>90% Target</th>

                                        <th>Achieved</th>

                                        <th>Pending</th>

                                        <th>Applications</th>

                                        <th>Achievement</th>

                                        <th>Status</th>

                                    </tr>



                                </thead>





                                <tbody>



                                    @foreach($consolidatedPerformance as $row)



                                        @php



                                            $statusClass = match($row['status']) {

                                                'Top' => 'badge-success',

                                                'Needs Improvement' => 'badge-warning',

                                                'At Risk' => 'badge-danger',

                                                default => 'badge-neutral',

                                            };



                                        @endphp





                                        <tr>



                                            <td>

                                                <strong>

                                                    {{ $row['month'] }}

                                                </strong>

                                            </td>



                                            <td>

                                                {{ number_format($row['target'], 0) }}

                                            </td>



                                            <td>

                                                {{ number_format($row['target_90'], 0) }}

                                            </td>



                                            <td>

                                                {{ number_format($row['achieved'], 0) }}

                                            </td>



                                            <td>

                                                {{ number_format($row['pending'], 0) }}

                                            </td>



                                            <td>

                                                {{ number_format($row['applications'], 0) }}

                                            </td>



                                            <td

                                                style="

                                                    color:

                                                    {{ $row['achievement_percentage'] >= 90

                                                        ? '#16a34a'

                                                        : ($row['achievement_percentage'] >= 60

                                                            ? '#d97706'

                                                            : '#dc2626') }};

                                                    font-weight:700;

                                                "

                                            >

                                                {{ number_format($row['achievement_percentage'], 1) }}%

                                            </td>



                                            <td>



                                                <span class="badge {{ $statusClass }}">

                                                    {{ $row['status'] }}

                                                </span>



                                            </td>



                                        </tr>



                                    @endforeach



                                </tbody>





                            </table>



                        </div>



                    @else



                        <div class="counsellor-empty">



                            <h3 class="counsellor-empty-title">

                                No recent performance data

                            </h3>



                            <p class="counsellor-empty-text">

                                No performance records were found for this counsellor

                                in the selected consolidation period.

                            </p>



                        </div>



                    @endif



                @else



                    <div class="counsellor-empty">



                        <h3 class="counsellor-empty-title">

                            No consolidation period available

                        </h3>



                    </div>



                @endif



            </div>



        </section>



    @endif





    {{-- =========================================================

         CURRENT COUNSELLORS

    ========================================================== --}}



    <section class="counsellor-section">



        <div class="counsellor-section-head">



            <div>



                <h3 class="counsellor-section-title">

                    Counsellor Directory

                </h3>



                <div class="counsellor-section-subtitle">

                    Active team members and their performance for the selected filters.

                </div>



            </div>





            <div class="counsellor-summary-pills">



                <span class="counsellor-summary-pill">

                    {{ $tableCounsellorCount }} Counsellors

                </span>



                <span class="counsellor-summary-pill">

                    {{ $topCount }} Top

                </span>



                <span class="counsellor-summary-pill">

                    {{ $improvementCount }} Improving

                </span>



                <span class="counsellor-summary-pill">

                    {{ $riskCount }} At Risk

                </span>



            </div>



        </div>



        @if($canSendDeskCalls)

    @php

        $respondedDeskCallRows = $counsellorRows

            ->filter(function ($row) use ($deskCallStatuses) {

                $call = $deskCallStatuses->get(

                    $row['counsellor']->id

                );



                return $call

                    && in_array(

                        $call->response_status,

                        ['coming', 'on_call'],

                        true

                    );

            })

            ->values();

    @endphp



    <details style="

        margin: 0 0 16px;

        background: #ffffff;

        border: 1px solid #dbe3ef;

        border-radius: 12px;

        overflow: hidden;

    ">

        <summary style="

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 16px;

            padding: 16px 18px;

            cursor: pointer;

            list-style-position: inside;

            background: #f8fafc;

        ">

            <div>

                <div style="

                    font-size: 15px;

                    font-weight: 800;

                    color: #0f172a;

                ">

                    Responded

                </div>



                <div style="

                    margin-top: 4px;

                    font-size: 12px;

                    color: #64748b;

                ">

                    View counsellors who responded to a desk call

                </div>

            </div>



            <div style="

                display: flex;

                align-items: center;

                gap: 10px;

            ">

                <span style="

                    min-width: 32px;

                    text-align: center;

                    padding: 7px 10px;

                    border-radius: 8px;

                    background: #dcfce7;

                    color: #166534;

                    font-size: 16px;

                    font-weight: 800;

                ">

                    {{ $respondedDeskCallRows->count() }}

                </span>



                <span style="

                    color: #1d4ed8;

                    font-size: 12px;

                    font-weight: 700;

                ">

                    View list

                </span>

            </div>

        </summary>



        <div style="padding: 16px;">

            @if($respondedDeskCallRows->isNotEmpty())

                <div class="counsellor-table-wrap">

                    <table class="counsellor-table">

                        <thead>

                            <tr>

                                <th>Counsellor</th>

                                <th>CC Team</th>

                                <th>Response</th>

                                <th>Requested By</th>

                                <th>Request Sent</th>

                                <th>Responded At</th>

                            </tr>

                        </thead>



                        <tbody>

                            @foreach($respondedDeskCallRows as $respondedRow)

                                @php

                                    $respondedCounsellor =

                                        $respondedRow['counsellor'];



                                    $respondedDeskCall =

                                        $deskCallStatuses->get(

                                            $respondedCounsellor->id

                                        );



                                    $responseLabel =

                                        $respondedDeskCall->response_status === 'coming'

                                            ? "I'm Coming"

                                            : "I'm On Call";

                                @endphp



                                <tr>

                                    <td>

                                        <strong>

                                            {{ $respondedCounsellor->name }}

                                        </strong>

                                    </td>



                                    <td>

                                        {{ $respondedRow['team']?->name ?? '—' }}

                                    </td>



                                    <td>

                                        <span style="

                                            display: inline-block;

                                            padding: 5px 9px;

                                            border-radius: 999px;

                                            background: {{ $respondedDeskCall->response_status === 'coming' ? '#dcfce7' : '#dbeafe' }};

                                            color: {{ $respondedDeskCall->response_status === 'coming' ? '#166534' : '#1d4ed8' }};

                                            font-size: 12px;

                                            font-weight: 700;

                                        ">

                                            {{ $responseLabel }}

                                        </span>

                                    </td>



                                    <td>

                                        {{ $respondedDeskCall->sender_name ?? '—' }}

                                    </td>



                                    <td>

                                        @if($respondedDeskCall->sent_at)

                                            {{ \Carbon\Carbon::parse($respondedDeskCall->sent_at)->format('d M Y, h:i A') }}

                                        @else

                                            —

                                        @endif

                                    </td>



                                    <td>

                                        @if($respondedDeskCall->responded_at)

                                            {{ \Carbon\Carbon::parse($respondedDeskCall->responded_at)->format('d M Y, h:i A') }}

                                        @else

                                            —

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div style="

                    padding: 24px 12px;

                    text-align: center;

                    color: #64748b;

                    font-size: 13px;

                ">

                    No counsellors have responded to desk calls

                    within the currently displayed roster and filters.

                </div>

            @endif

        </div>

    </details>

@endif



        @if($canSendDeskCalls)

    <form

        id="bulkDeskCallForm"

        method="POST"

        action="{{ route('counsellors.bulk-desk-call') }}"

        style="

            margin: 0 0 16px;

            padding: 16px;

            background: #ffffff;

            border: 1px solid #dbe3ef;

            border-radius: 10px;

        "

    >

        @csrf



        <div style="

            display: flex;

            flex-wrap: wrap;

            align-items: end;

            gap: 14px;

        ">

            <div style="flex: 1; min-width: 260px;">

                <label

                    for="bulkDeskCallNote"

                    style="

                        display: block;

                        margin-bottom: 6px;

                        font-size: 12px;

                        font-weight: 700;

                        color: #334155;

                    "

                >

                    Message for selected counsellors (optional)

                </label>



                <textarea

                    id="bulkDeskCallNote"

                    name="note"

                    maxlength="240"

                    rows="2"

                    placeholder="Example: Please come for a quick performance review."

                    style="

                        width: 100%;

                        box-sizing: border-box;

                        padding: 10px;

                        border: 1px solid #cbd5e1;

                        border-radius: 7px;

                        resize: vertical;

                    "

                >{{ old('note') }}</textarea>

            </div>



            <div style="

                display: flex;

                align-items: center;

                flex-wrap: wrap;

                gap: 12px;

            ">

                <span

                    id="bulkDeskCallSelectedCount"

                    style="font-size: 12px; color: #64748b;"

                    aria-live="polite"

                >

                    0 selected

                </span>



                <button

                    id="bulkDeskCallSubmit"

                    type="submit"

                    disabled

                    style="

                        padding: 10px 16px;

                        border: 0;

                        border-radius: 7px;

                        background: #1d4ed8;

                        color: #ffffff;

                        font-weight: 700;

                        cursor: pointer;

                        opacity: 0.55;

                    "

                >

                    Call Selected (0)

                </button>

            </div>

        </div>



        <p style="

            margin: 10px 0 0;

            font-size: 11px;

            color: #64748b;

        ">

            Select counsellors using the checkboxes below.

            Each recipient receives an individual notification.

        </p>

    </form>

@endif





        @if($counsellorRows->isNotEmpty())

            <div class="counsellor-search-panel">
                <div class="counsellor-search-field">
                    <label for="counsellorNameSearch" class="counsellor-search-label">
                        Search counsellor
                    </label>

                    <div class="counsellor-search-input-wrap">
                        <span class="counsellor-search-icon" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-4-4"></path>
                            </svg>
                        </span>

                        <input
                            type="search"
                            id="counsellorNameSearch"
                            class="counsellor-search-input"
                            placeholder="Type a counsellor name..."
                            autocomplete="off"
                            aria-describedby="counsellorSearchCount"
                        >

                        <button
                            type="button"
                            id="clearCounsellorSearch"
                            class="counsellor-search-clear"
                            aria-label="Clear counsellor search"
                            title="Clear search"
                            hidden
                        >
                            Clear
                        </button>
                    </div>
                </div>

                <span
                    id="counsellorSearchCount"
                    class="counsellor-search-count"
                    aria-live="polite"
                >
                    Showing {{ $counsellorRows->count() }} counsellors
                </span>
            </div>

            <div
                id="counsellorSearchEmpty"
                class="counsellor-search-empty"
                role="status"
                hidden
            >
                No counsellor found with that name. Try another search.
            </div>





            <div class="counsellor-table-wrap">



                <table class="counsellor-table">



                    <thead>







                            <tr>

                            @if($canSendDeskCalls)

                                <th style="width: 36px;">

                                    <input

                                        type="checkbox"

                                        id="selectAllDeskCallCounsellors"

                                        aria-label="Select all displayed counsellors"

                                        title="Select all displayed counsellors"

                                    >

                                </th>

                            @endif



                            <th>#</th>

                            <th>Counsellor</th>

                            <th>CC Team</th>

                            <th>Target</th>

                            <th>Achieved</th>

                            <th>Pending</th>

                            <th>Applications</th>

                            <th>Achievement</th>

                            <th>Status</th>

                            @if($canSendDeskCalls)

                                <th style="width: 250px; min-width: 235px;">Call to Desk</th>

                            @endif

                        </tr>



                    </thead>





                    <tbody>



                        @foreach($counsellorRows as $index => $row)



                            @php



                                $tableCounsellor =

                                    $row['counsellor'];



                                $name =

                                    trim(

                                        $tableCounsellor->name ?? ''

                                    );



                                $initials = collect(

                                    preg_split('/\s+/', $name)

                                )

                                ->filter()

                                ->take(2)

                                ->map(

                                    fn ($part) =>

                                        strtoupper(

                                            substr(

                                                $part,

                                                0,

                                                1

                                            )

                                        )

                                )

                                ->implode('');



                                if ($initials === '') {

                                    $initials = 'C';

                                }



                                $statusClass = match($row['status']) {

                                    'Top' => 'badge-success',

                                    'Needs Improvement' => 'badge-warning',

                                    'At Risk' => 'badge-danger',

                                    default => 'badge-neutral',

                                };



                                $percentage =

                                    (float) $row['percentage'];



                            @endphp





                            <tr
                                class="counsellor-data-row"
                                data-counsellor-name="{{ $name }}"
                            >



                            @if($canSendDeskCalls)

    <td style="text-align: center;">

        <input

            type="checkbox"

            class="bulk-desk-call-checkbox"

            name="counsellor_ids[]"

            value="{{ $tableCounsellor->id }}"

            form="bulkDeskCallForm"

            aria-label="Select {{ $tableCounsellor->name }}"

            style="width: 15px; height: 15px; cursor: pointer;"

        >

    </td>

@endif



                                <td>

                                    {{ $index + 1 }}

                                </td>





                                <td>



                                    <a

                                        href="{{ route('counsellors', [

                                            'academic_year' =>

                                                $selectedAcademicYearId,



                                            'month' =>

                                                $selectedMonth,



                                            'team' =>

                                                $selectedTeamId,



                                            'counsellor' =>

                                                $tableCounsellor->id,



                                            'consolidation_period' =>

                                                $selectedConsolidationPeriod,

                                            'consolidation_from' =>

                                                $selectedConsolidationCustomFrom,

                                            'consolidation_to' =>

                                                $selectedConsolidationCustomTo,

                                        ]) }}"

                                        class="counsellor-name-link"

                                    >



                                        <span class="counsellor-mini-avatar">

                                            {{ $initials }}

                                        </span>



                                        <span>

                                            {{ $tableCounsellor->name }}

                                        </span>



                                    </a>



                                </td>





                                <td>

                                    {{ $row['team']?->name ?? '—' }}

                                </td>





                                <td>

                                    {{ number_format($row['target'], 0) }}

                                </td>





                                <td>

                                    {{ number_format($row['achieved'], 0) }}

                                </td>





                                <td>

                                    {{ number_format($row['pending'], 0) }}

                                </td>





                                <td>

                                    {{ number_format($row['applications'], 0) }}

                                </td>





                                <td>



                                    <span
                                        class="percentage"
                                        style="color:{{ $percentage >= 90 ? '#16835e' : ($percentage >= 60 ? '#b77b22' : ($row['status'] === 'No Data' ? '#64748b' : '#c64c55')) }};"
                                    >{{ number_format($percentage, 1) }}%</span>
                                    <div class="cp-row-progress" aria-hidden="true">
                                        <span style="width:{{ min(100, max(0, $percentage)) }}%;background:{{ $percentage >= 90 ? '#26966d' : ($percentage >= 60 ? '#d49a35' : '#d65b63') }};"></span>
                                    </div>



                                </td>





                                <td>



                                    <span class="badge {{ $statusClass }}">

                                        {{ $row['status'] }}

                                    </span>



                                </td>



                                @if($canSendDeskCalls)

    @php

        $deskCallStatus = $deskCallStatuses->get(

            $tableCounsellor->id

        );



        $deskCallResponse = $deskCallStatus?->response_status;



        $deskCallLabel = match ($deskCallResponse) {

            'coming' => "I'm Coming",

            'on_call' => "I'm On Call",

            default => match ($deskCallStatus?->status) {

                'unread' => 'Awaiting response',

                'read' => 'Seen — awaiting response',

                default => $deskCallStatus

                    ? 'Request sent'

                    : 'No desk call yet',

            },

        };

    @endphp



    <td class="desk-call-cell">
        <div class="desk-call-status">
            <strong class="desk-call-status-label">{{ $deskCallLabel }}</strong>

            @if($deskCallStatus?->sent_at)
                <span class="desk-call-meta">
                    Sent: {{ \Carbon\Carbon::parse($deskCallStatus->sent_at)->format('d M Y, h:i A') }}
                </span>
            @endif

            @if($deskCallStatus?->responded_at)
                <span class="desk-call-meta">
                    Responded: {{ \Carbon\Carbon::parse($deskCallStatus->responded_at)->format('d M Y, h:i A') }}
                </span>
            @endif

            @if($deskCallStatus?->sender_name)
                <span class="desk-call-meta">
                    Requested by {{ $deskCallStatus->sender_name }}
                </span>
            @endif

            @if($tableCounsellor->is_active)
                <button
                    type="button"
                    class="desk-call-open"
                    data-desk-call-open
                    data-desk-call-url="{{ route('counsellors.desk-call', $tableCounsellor->id) }}"
                    data-counsellor-name="{{ $tableCounsellor->name }}"
                >
                    Call to Desk
                </button>
            @else
                <span class="desk-call-meta desk-call-inactive">Inactive counsellor</span>
            @endif
        </div>
    </td>

@endif



                            </tr>



                        @endforeach



                    </tbody>



                                        <tfoot>
                        <tr style="
                            background: #f1f5f9;
                            border-top: 2px solid #cbd5e1;
                        ">
                            {{-- Keep the totals aligned beneath the four numeric columns. --}}
                            <td
                                colspan="{{ $canSendDeskCalls ? 4 : 3 }}"
                                style="
                                    padding: 14px;
                                    text-align: right;
                                    font-weight: 500;
                                    color: #0f172a;
                                "
                            >
                                Grand Total
                            </td>

                            <td style="padding:14px;text-align:center;font-weight:500;color:#0f172a;">
                                {{ number_format((float) $counsellorRows->sum('target'), 0) }}
                            </td>
                            <td style="padding:14px;text-align:center;font-weight:500;color:#16835e;">
                                {{ number_format((float) $counsellorRows->sum('achieved'), 0) }}
                            </td>
                            <td style="padding:14px;text-align:center;font-weight:500;color:#b7791f;">
                                {{ number_format((float) $counsellorRows->sum('pending'), 0) }}
                            </td>
                            <td style="padding:14px;text-align:center;font-weight:500;color:#1d4ed8;">
                                {{ number_format((float) $counsellorRows->sum('applications'), 0) }}
                            </td>

                            {{-- Achievement percentage and Status columns have no additive total. --}}
                            <td colspan="2"></td>

                            @if($canSendDeskCalls)
                                <td></td>
                            @endif
                        </tr>
                    </tfoot>



                </table>



            </div>



            

        @else



            <div class="counsellor-empty">



                <h3 class="counsellor-empty-title">

                    No counsellors found

                </h3>



                <p class="counsellor-empty-text">

                    No current counsellors match the selected filters.

                </p>



            </div>



        @endif



    </section>



</div>



@endsection





@push('scripts')



<script>

    document.addEventListener('DOMContentLoaded', function () {



        const form =

            document.getElementById('counsellorFilters');



        if (!form) {

            return;

        }



        const academicYear =

            document.getElementById('academic_year');



        const month =

            document.getElementById('month');



        const team =

            document.getElementById('team');



        const counsellor =

            document.getElementById('counsellor');



        const performanceZone =

            document.getElementById('performance_zone');









        /*

        |--------------------------------------------------------------------------

        | Academic Year

        |--------------------------------------------------------------------------

        */



        if (academicYear) {



            academicYear.addEventListener(

                'change',

                function () {



                    if (month) {

                        month.value = 'overall';

                    }



                    if (team) {

                        team.value = '';

                    }



                    if (counsellor) {

                        counsellor.value = '';

                    }



                    form.submit();



                }

            );



        }





        /*

        |--------------------------------------------------------------------------

        | Month

        |--------------------------------------------------------------------------

        */



        if (month) {



            month.addEventListener(

                'change',

                function () {



                    if (team) {

                        team.value = '';

                    }



                    if (counsellor) {

                        counsellor.value = '';

                    }



                    form.submit();



                }

            );



        }





        /*

        |--------------------------------------------------------------------------

        | Team

        |--------------------------------------------------------------------------

        */



        if (team) {



            team.addEventListener(

                'change',

                function () {



                    if (counsellor) {

                        counsellor.value = '';

                    }



                    form.submit();



                }

            );



        }





        /*

        |--------------------------------------------------------------------------

        | Counsellor

        |--------------------------------------------------------------------------

        */



        if (counsellor) {



            counsellor.addEventListener(

                'change',

                function () {



                    form.submit();



                }

            );



        }



        if (performanceZone) {

    performanceZone.addEventListener('change', function () {

        if (counsellor) {

            counsellor.value = '';

        }



        form.submit();

    });

}




        // Instant counsellor-name search; this filters the current displayed roster only.
        const counsellorNameSearch = document.getElementById('counsellorNameSearch');
        const clearCounsellorSearch = document.getElementById('clearCounsellorSearch');
        const counsellorSearchCount = document.getElementById('counsellorSearchCount');
        const counsellorSearchEmpty = document.getElementById('counsellorSearchEmpty');
        const counsellorDataRows = Array.from(
            document.querySelectorAll('.counsellor-data-row')
        );

        function filterCounsellorRows() {
            if (!counsellorNameSearch) return;

            const query = counsellorNameSearch.value.trim().toLocaleLowerCase();
            let visibleCount = 0;

            counsellorDataRows.forEach(function (row) {
                const counsellorName = (
                    row.getAttribute('data-counsellor-name') || ''
                ).toLocaleLowerCase();

                const matches = counsellorName.includes(query);
                row.hidden = !matches;

                if (matches) visibleCount++;
            });

            if (counsellorSearchCount) {
                counsellorSearchCount.textContent = query
                    ? 'Showing ' + visibleCount + ' of ' + counsellorDataRows.length + ' counsellors'
                    : 'Showing ' + counsellorDataRows.length + ' counsellors';
            }

            if (counsellorSearchEmpty) {
                counsellorSearchEmpty.hidden = visibleCount !== 0;
            }

            if (clearCounsellorSearch) {
                clearCounsellorSearch.hidden = query.length === 0;
            }

            updateBulkDeskCallSelection();
        }

        if (counsellorNameSearch) {
            counsellorNameSearch.addEventListener('input', filterCounsellorRows);
        }

        if (clearCounsellorSearch) {
            clearCounsellorSearch.addEventListener('click', function () {
                counsellorNameSearch.value = '';
                filterCounsellorRows();
                counsellorNameSearch.focus();
            });
        }

// Bulk Call to Desk selection.

const selectAllDeskCallCounsellors =

    document.getElementById('selectAllDeskCallCounsellors');



const bulkDeskCallForm =

    document.getElementById('bulkDeskCallForm');



const bulkDeskCallSelectedCount =

    document.getElementById('bulkDeskCallSelectedCount');



const bulkDeskCallSubmit =

    document.getElementById('bulkDeskCallSubmit');



const bulkDeskCallCheckboxes = Array.from(

    document.querySelectorAll('.bulk-desk-call-checkbox')

);



function updateBulkDeskCallSelection() {

    const checkedCount = bulkDeskCallCheckboxes.filter(

        checkbox => checkbox.checked

    ).length;



    const visibleCheckboxes = bulkDeskCallCheckboxes.filter(function (checkbox) {
        const row = checkbox.closest('tr');
        return row && !row.hidden;
    });

    const visibleCheckedCount = visibleCheckboxes.filter(
        checkbox => checkbox.checked
    ).length;

    const visibleCount = visibleCheckboxes.length;



    if (bulkDeskCallSelectedCount) {

        bulkDeskCallSelectedCount.textContent =

            checkedCount + (checkedCount === 1 ? ' selected' : ' selected');

    }



    if (bulkDeskCallSubmit) {

        bulkDeskCallSubmit.disabled = checkedCount === 0;

        bulkDeskCallSubmit.textContent =

            'Call Selected (' + checkedCount + ')';



        bulkDeskCallSubmit.style.opacity =

            checkedCount === 0 ? '0.55' : '1';

    }



    if (selectAllDeskCallCounsellors) {

        selectAllDeskCallCounsellors.checked =
            visibleCount > 0 && visibleCheckedCount === visibleCount;

        selectAllDeskCallCounsellors.indeterminate =
            visibleCheckedCount > 0 && visibleCheckedCount < visibleCount;

    }

}



bulkDeskCallCheckboxes.forEach(function (checkbox) {

    checkbox.addEventListener('change', updateBulkDeskCallSelection);

});



if (selectAllDeskCallCounsellors) {

    selectAllDeskCallCounsellors.addEventListener('change', function () {

        bulkDeskCallCheckboxes.forEach(function (checkbox) {
            const row = checkbox.closest('tr');

            if (row && !row.hidden) {
                checkbox.checked = selectAllDeskCallCounsellors.checked;
            }
        });



        updateBulkDeskCallSelection();

    });

}



if (bulkDeskCallForm) {

    bulkDeskCallForm.addEventListener('submit', function (event) {

        const selectedCount = bulkDeskCallCheckboxes.filter(

            checkbox => checkbox.checked

        ).length;



        if (selectedCount === 0) {

            event.preventDefault();

            alert('Please select at least one counsellor.');

            return;

        }



        if (selectedCount > 100) {

            event.preventDefault();

            alert('Please select no more than 100 counsellors at a time.');

            return;

        }



        const confirmed = window.confirm(

            'Send a Call to Desk notification to ' +

            selectedCount +

            ' selected counsellor(s)?'

        );



        if (!confirmed) {

            event.preventDefault();

        }

    });

}



updateBulkDeskCallSelection();



    });

</script>



@endpush