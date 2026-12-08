@extends('layouts.app')



@section('title', 'Academic Year Management')





@push('head')

<style>

/* Academic Year Management — dashboard-matched visual theme */

.academic-year-page {

    --ay-navy: #172f53;

    --ay-blue: #2563eb;

    --ay-blue-dark: #1e4f91;

    --ay-text: #142744;

    --ay-muted: #6b7f9f;

    --ay-border: #dfe8f5;

    --ay-surface: #ffffff;

    color: var(--ay-text);

    width: 100%;

    max-width: 100%;

    padding: 8px 4px 30px;

    font-family: inherit;

}

.academic-year-page,

.academic-year-page * { box-sizing: border-box; }



.academic-year-page .academic-year-header {

    position: relative;

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 24px;

    min-height: 118px;

    margin: 0 0 18px;

    padding: 18px 27px;

    overflow: hidden;

    border: 1px solid rgba(255,255,255,.14);

    border-radius: 16px;

    color: #fff;

    background: linear-gradient(112deg, #172f53 0%, #1d477c 58%, #28558d 100%);

    box-shadow: 0 10px 25px rgba(25, 57, 99, .13);

}

.academic-year-page .academic-year-header:before,

.academic-year-page .academic-year-header:after {

    content: "";

    position: absolute;

    pointer-events: none;

    border: 1px solid rgba(255,255,255,.075);

    border-radius: 50%;

}

.academic-year-page .academic-year-header:before {

    width: 290px; height: 290px; right: 11%; top: -205px;

}

.academic-year-page .academic-year-header:after {

    width: 205px; height: 205px; right: 17%; top: -150px;

}

.academic-year-page .academic-year-header > div { position: relative; z-index: 1; }

.academic-year-page .academic-year-eyebrow {

    margin-bottom: 6px;

    color: #b9d5ff;

    font-size: 10px;

    font-weight: 800;

    letter-spacing: .17em;

}

.academic-year-page .academic-year-title {

    margin: 0;

    color: #fff;

    font-size: clamp(24px, 2.2vw, 29px);

    line-height: 1.18;

    font-weight: 800;

    letter-spacing: -.035em;

}

.academic-year-page .academic-year-subtitle {

    margin: 6px 0 0;

    color: #d7e6fb;

    font-size: 12px;

    line-height: 1.5;

}

.academic-year-page .academic-year-badge {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    flex: 0 0 auto;

    padding: 8px 12px;

    color: #eff6ff;

    background: rgba(12, 35, 67, .28);

    border: 1px solid rgba(191, 219, 254, .35);

    border-radius: 999px;

    font-size: 10px;

    font-weight: 750;

    white-space: nowrap;

}

.academic-year-page .academic-year-badge-dot {

    width: 8px; height: 8px; border-radius: 50%;

    background: #34d399;

    box-shadow: 0 0 0 4px rgba(52,211,153,.14);

}

.academic-year-page .academic-year-summary {

    display: grid;

    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 14px;

    margin-bottom: 20px;

}

.academic-year-page .academic-year-summary-card {

    position: relative;

    display: flex;

    align-items: center;

    gap: 15px;

    min-height: 91px;

    padding: 17px 20px;

    overflow: hidden;

    background: var(--ay-surface);

    border: 1px solid var(--ay-border);

    border-radius: 14px;

    box-shadow: 0 5px 16px rgba(25, 52, 87, .045);

}

.academic-year-page .academic-year-summary-card:after {

    content: "";

    position: absolute;

    width: 76px; height: 76px;

    top: -43px; right: -20px;

    border-radius: 50%;

    background: #eff6ff;

}

.academic-year-page .academic-year-summary-icon {

    position: relative; z-index: 1;

    display: grid; place-items: center;

    width: 43px; height: 43px; flex: 0 0 43px;

    border-radius: 12px;

}

.academic-year-page .academic-year-summary-icon svg { width: 21px; height: 21px; }

.academic-year-page .academic-year-summary-blue { color: #2563eb; background: #eff6ff; }

.academic-year-page .academic-year-summary-green { color: #059669; background: #ecfdf5; }

.academic-year-page .academic-year-summary-purple { color: #7c3aed; background: #f5f3ff; }

.academic-year-page .academic-year-summary-label {

    display: block;

    margin-bottom: 5px;

    color: #7084a3;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: .11em;

    text-transform: uppercase;

}

.academic-year-page .academic-year-summary-value {

    display: block;

    color: #142b4c;

    font-size: 22px;

    line-height: 1.15;

    font-weight: 800;

}

.academic-year-page .academic-year-summary-text { font-size: 19px; }

.academic-year-page .academic-year-grid {

    display: grid;

    grid-template-columns: minmax(0, 1.55fr) minmax(310px, .95fr);

    gap: 16px;

    align-items: stretch;

    margin-bottom: 20px;

}

.academic-year-page .academic-year-card {

    min-width: 0;

    overflow: hidden;

    background: #fff;

    border: 1px solid var(--ay-border);

    border-radius: 15px;

    box-shadow: 0 5px 18px rgba(25, 52, 87, .045);

}

.academic-year-page .academic-year-card-header {

    display: flex;

    align-items: flex-start;

    justify-content: space-between;

    gap: 14px;

    padding: 21px 23px 15px;

}

.academic-year-page .academic-year-section-kicker {

    margin-bottom: 6px;

    color: #4772ad;

    font-size: 9px;

    font-weight: 850;

    letter-spacing: .16em;

}

.academic-year-page .academic-year-card-header h2 {

    margin: 0;

    color: #142b4c;

    font-size: 17px;

    line-height: 1.3;

    font-weight: 800;

    letter-spacing: -.02em;

}

.academic-year-page .academic-year-card-header p {

    margin: 6px 0 0;

    color: #7184a0;

    font-size: 12px;

    line-height: 1.55;

}

.academic-year-page .academic-year-form { padding: 2px 23px 22px; }

.academic-year-page .academic-year-form-group { margin-top: 5px; }

.academic-year-page .academic-year-form-group label {

    display: block;

    margin-bottom: 7px;

    color: #344b6c;

    font-size: 11px;

    font-weight: 750;

}

.academic-year-page .academic-year-form-group input {

    display: block;

    width: 100%;

    min-height: 44px;

    padding: 10px 13px;

    color: #1d3557;

    background: #f8faff;

    border: 1px solid #d9e4f3;

    border-radius: 9px;

    outline: none;

    font: inherit;

    font-size: 13px;

    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;

}

.academic-year-page .academic-year-form-group input:focus {

    background: #fff;

    border-color: #6b9df5;

    box-shadow: 0 0 0 3px rgba(37,99,235,.10);

}

.academic-year-page .academic-year-form-group input::placeholder { color: #9aabc3; }

.academic-year-page .academic-year-help {

    display: block;

    margin: 6px 0 0;

    color: #8a9bb4;

    font-size: 10px;

}

.academic-year-page .academic-year-preview {

    margin-top: 17px;

    padding: 15px 16px;

    background: #f7faff;

    border: 1px solid #e1eaf6;

    border-radius: 11px;

}

.academic-year-page .academic-year-preview-header {

    display: flex; align-items: center; justify-content: space-between;

    gap: 12px; margin-bottom: 13px;

}

.academic-year-page .academic-year-preview-label {

    color: #3d5577; font-size: 9px; font-weight: 850; letter-spacing: .12em; text-transform: uppercase;

}

.academic-year-page .academic-year-preview-status { color: #059669; font-size: 10px; font-weight: 700; }

.academic-year-page .academic-year-preview-grid {

    display: grid; grid-template-columns: 1fr 1px 1fr; gap: 18px; align-items: center;

}

.academic-year-page .academic-year-preview-divider { width: 1px; height: 37px; background: #dce6f2; }

.academic-year-page .academic-year-preview-caption {

    display: block; margin-bottom: 5px; color: #899bb5; font-size: 10px;

}

.academic-year-page .academic-year-preview-value {

    display: block; color: #1b3559; font-size: 14px; font-weight: 800;

}

.academic-year-page .academic-year-form-note {

    display: flex; align-items: flex-start; gap: 9px;

    margin-top: 14px; color: #7b8eaa; font-size: 10px; line-height: 1.6;

}

.academic-year-page .academic-year-note-dot {

    width: 7px; height: 7px; flex: 0 0 7px; margin-top: 4px;

    border-radius: 50%; background: #16a36a;

}

.academic-year-page .academic-year-form-actions {

    display: flex; justify-content: flex-end; margin-top: 18px;

}

.academic-year-page .academic-year-primary-button {

    display: inline-flex; align-items: center; justify-content: center; gap: 9px;

    min-height: 43px; padding: 0 17px;

    color: #fff; background: linear-gradient(110deg, #2563eb, #1e50b5);

    border: 0; border-radius: 9px;

    box-shadow: 0 5px 12px rgba(37,99,235,.18);

    font: inherit; font-size: 11px; font-weight: 750;

    cursor: pointer; transition: transform .18s ease, box-shadow .18s ease;

}

.academic-year-page .academic-year-primary-button:hover {

    transform: translateY(-1px); box-shadow: 0 8px 16px rgba(37,99,235,.23);

}

.academic-year-page .academic-year-primary-button svg { width: 16px; height: 16px; }

.academic-year-page .academic-year-rules-card { padding-bottom: 8px; }

.academic-year-page .academic-year-rule-list { padding: 0 22px 12px; }

.academic-year-page .academic-year-rule {

    display: flex; align-items: flex-start; gap: 13px;

    padding: 13px 0; border-bottom: 1px solid #edf1f7;

}

.academic-year-page .academic-year-rule:last-child { border-bottom: 0; }

.academic-year-page .academic-year-rule-number {

    display: grid; place-items: center; width: 31px; height: 31px; flex: 0 0 31px;

    color: #3268bd; background: #f0f6ff; border: 1px solid #e1ecfb;

    border-radius: 9px; font-size: 9px; font-weight: 850;

}

.academic-year-page .academic-year-rule strong {

    display: block; margin: 1px 0 4px; color: #203957; font-size: 12px; font-weight: 800;

}

.academic-year-page .academic-year-rule p {

    margin: 0; color: #7b8da7; font-size: 10px; line-height: 1.55;

}

.academic-year-page .academic-year-table-card { margin-top: 0; }

.academic-year-page .academic-year-table-header {

    align-items: center; padding: 20px 23px 16px; border-bottom: 1px solid #e9eff7;

    background: linear-gradient(180deg, #fff, #fbfdff);

}

.academic-year-page .academic-year-count-pill {

    display: inline-flex; align-items: center; justify-content: center;

    min-height: 29px; padding: 0 11px; white-space: nowrap;

    color: #315f9e; background: #f1f6ff; border: 1px solid #e0eafb;

    border-radius: 999px; font-size: 10px; font-weight: 750;

}

.academic-year-page .academic-year-table-wrap { width: 100%; overflow-x: auto; }

.academic-year-page .academic-year-table {

    width: 100%; min-width: 650px; border-collapse: separate; border-spacing: 0;

}

.academic-year-page .academic-year-table thead th {

    padding: 12px 18px; color: #6e83a2; background: #f7faff;

    border-bottom: 1px solid #e6edf7; text-align: left;

    font-size: 9px; font-weight: 850; letter-spacing: .1em; text-transform: uppercase;

}

.academic-year-page .academic-year-table tbody td {

    padding: 13px 18px; color: #344b6b; border-bottom: 1px solid #edf1f7;

    font-size: 11px; vertical-align: middle;

}

.academic-year-page .academic-year-table tbody tr:last-child td { border-bottom: 0; }

.academic-year-page .academic-year-table tbody tr:hover { background: #f8fbff; }

.academic-year-page .academic-year-name-cell { display: flex; align-items: center; gap: 11px; }

.academic-year-page .academic-year-avatar {

    display: grid; place-items: center; width: 36px; height: 36px; flex: 0 0 36px;

    color: #2563eb; background: #eff6ff; border: 1px solid #dceafe;

    border-radius: 10px; font-size: 12px; font-weight: 850;

}

.academic-year-page .academic-year-name-cell strong {

    display: block; color: #1c3455; font-size: 12px; font-weight: 800;

}

.academic-year-page .academic-year-name-cell div > span {

    display: block; margin-top: 3px; color: #8a9bb3; font-size: 9px;

}

.academic-year-page .academic-year-date { color: #405875; font-weight: 650; white-space: nowrap; }

.academic-year-page .academic-year-target-count { color: #1d3557; font-size: 12px; font-weight: 800; }

.academic-year-page .academic-year-target-label { display: block; margin-top: 2px; color: #91a0b5; font-size: 9px; }

.academic-year-page .academic-year-status {

    display: inline-flex; align-items: center; gap: 6px; padding: 5px 9px;

    border-radius: 999px; font-size: 9px; font-weight: 750; white-space: nowrap;

}

.academic-year-page .academic-year-status > span { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

.academic-year-page .academic-year-status-active { color: #07865c; background: #ecfdf5; border: 1px solid #c9f2df; }

.academic-year-page .academic-year-status-future { color: #2563c7; background: #eff6ff; border: 1px solid #d8e7ff; }

.academic-year-page .academic-year-status-inactive { color: #7b8798; background: #f3f5f8; border: 1px solid #e6eaf0; }

.academic-year-page .academic-year-empty { padding: 34px 16px; text-align: center; }

.academic-year-page .academic-year-empty-icon {

    display: grid; place-items: center; width: 46px; height: 46px; margin: 0 auto 11px;

    color: #3975d5; background: #eff6ff; border-radius: 13px;

}

.academic-year-page .academic-year-empty-icon svg { width: 23px; height: 23px; }

.academic-year-page .academic-year-empty h3 { margin: 0 0 5px; color: #233c5c; font-size: 13px; font-weight: 800; }

.academic-year-page .academic-year-empty p { margin: 0; color: #8798b0; font-size: 11px; }

.academic-year-page .academic-year-alert {

    display: flex; align-items: flex-start; gap: 11px; margin: 0 0 16px;

    padding: 13px 15px; border-radius: 11px; font-size: 12px; line-height: 1.55;

}

.academic-year-page .academic-year-alert-success { color: #08734f; background: #effbf5; border: 1px solid #cceedd; }

.academic-year-page .academic-year-alert-error { color: #a52b36; background: #fff5f5; border: 1px solid #f5d6d9; }

.academic-year-page .academic-year-alert-icon { display: grid; place-items: center; width: 22px; height: 22px; flex: 0 0 22px; }

.academic-year-page .academic-year-alert-icon svg { width: 18px; height: 18px; }

.academic-year-page .academic-year-alert ul { margin: 6px 0 0; padding-left: 18px; }

@media (max-width: 1000px) {

    .academic-year-page .academic-year-grid { grid-template-columns: 1fr; }

}

@media (max-width: 700px) {

    .academic-year-page { padding: 4px 0 22px; }

    .academic-year-page .academic-year-header { min-height: 0; padding: 18px 16px; align-items: flex-start; flex-direction: column; }

    .academic-year-page .academic-year-badge { align-self: flex-start; }

    .academic-year-page .academic-year-summary { grid-template-columns: 1fr; gap: 10px; }

    .academic-year-page .academic-year-summary-card { min-height: 78px; }

    .academic-year-page .academic-year-card-header { padding: 18px 17px 13px; }

    .academic-year-page .academic-year-form { padding: 2px 17px 18px; }

    .academic-year-page .academic-year-rule-list { padding: 0 17px 10px; }

    .academic-year-page .academic-year-table-header { align-items: flex-start; flex-direction: column; }

    .academic-year-page .academic-year-form-actions { justify-content: stretch; }

    .academic-year-page .academic-year-primary-button { width: 100%; }

}



/* ==============================================================
   ACADEMIC YEAR PAGE — MATCH COUNSELLORS MANAGEMENT UI
   Visual-only overrides. Academic-year logic and interactions intact.
   ============================================================== */
.academic-year-page {
    width: 100% !important;
    max-width: 100% !important;
    padding: 10px 10px 30px !important;
    border-radius: 18px !important;
    color: #172b49 !important;
    background: linear-gradient(180deg, #f7f9ff 0%, #f0f5ff 100%) !important;
    font-size: 12px !important;
    line-height: 1.45 !important;
    font-weight: 400 !important;
}
.academic-year-page,
.academic-year-page * {
    box-sizing: border-box;
    font-weight: 400 !important;
}

/* Compact navy-to-blue page header. */
.academic-year-page .academic-year-header {
    position: relative !important;
    isolation: isolate !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 20px !important;
    min-height: 116px !important;
    margin: 0 0 18px !important;
    padding: 21px 26px !important;
    overflow: hidden !important;
    border: 1px solid #294d80 !important;
    border-radius: 15px !important;
    color: #fff !important;
    background: linear-gradient(110deg, #172f52 0%, #21477f 57%, #315efb 100%) !important;
    box-shadow: 0 9px 24px rgba(23, 45, 80, .13) !important;
}
.academic-year-page .academic-year-header > div {
    position: relative !important;
    z-index: 1 !important;
}
.academic-year-page .academic-year-header:before {
    width: 250px !important;
    height: 250px !important;
    top: -142px !important;
    right: 10% !important;
    border-color: rgba(255,255,255,.13) !important;
    box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 46px rgba(255,255,255,.022) !important;
}
.academic-year-page .academic-year-header:after {
    width: 190px !important;
    height: 190px !important;
    top: auto !important;
    right: -35px !important;
    bottom: -145px !important;
    background: rgba(255,255,255,.035) !important;
}
.academic-year-page .academic-year-eyebrow {
    margin: 0 0 5px !important;
    color: #a9caff !important;
    font-size: 10px !important;
    font-weight: 500 !important;
    letter-spacing: .11em !important;
}
.academic-year-page .academic-year-title {
    margin: 0 !important;
    color: #fff !important;
    font-size: clamp(25px, 2.1vw, 29px) !important;
    font-weight: 500 !important;
    letter-spacing: -.025em !important;
    line-height: 1.2 !important;
}
.academic-year-page .academic-year-subtitle {
    margin: 7px 0 0 !important;
    color: #e2ebf8 !important;
    font-size: 12px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

/* Summary cards. */
.academic-year-page .academic-year-summary {
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 10px !important;
    margin-bottom: 17px !important;
}
.academic-year-page .academic-year-summary-card {
    min-height: 82px !important;
    padding: 13px 14px !important;
    gap: 11px !important;
    border-color: #e2eaf5 !important;
    border-radius: 11px !important;
    background: linear-gradient(130deg, #f7faff 0%, #fff 78%) !important;
    box-shadow: 0 3px 10px rgba(37,99,235,.035) !important;
}
.academic-year-page .academic-year-summary-card:after {
    width: 68px !important;
    height: 68px !important;
    background: #edf4ff !important;
}
.academic-year-page .academic-year-summary-icon {
    width: 36px !important;
    height: 36px !important;
    flex-basis: 36px !important;
    border-radius: 10px !important;
}
.academic-year-page .academic-year-summary-icon svg {
    width: 18px !important;
    height: 18px !important;
}
.academic-year-page .academic-year-summary-label {
    margin-bottom: 4px !important;
    color: #55739e !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .07em !important;
}
.academic-year-page .academic-year-summary-value {
    color: #173b75 !important;
    font-size: 20px !important;
    font-weight: 500 !important;
    letter-spacing: -.02em !important;
    line-height: 1.15 !important;
}
.academic-year-page .academic-year-summary-text { font-size: 16px !important; }

/* Cards, headings and form controls. */
.academic-year-page .academic-year-grid {
    grid-template-columns: minmax(0, 1.55fr) minmax(290px, .95fr) !important;
    gap: 14px !important;
    margin-bottom: 17px !important;
}
.academic-year-page .academic-year-card {
    border-color: #e0e8f3 !important;
    border-radius: 13px !important;
    box-shadow: 0 5px 15px rgba(27,48,87,.035) !important;
}
.academic-year-page .academic-year-card-header {
    gap: 12px !important;
    padding: 14px 17px !important;
}
.academic-year-page .academic-year-section-kicker {
    margin-bottom: 5px !important;
    color: #617895 !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .09em !important;
}
.academic-year-page .academic-year-card-header h2 {
    margin: 0 0 4px !important;
    color: #172b49 !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    letter-spacing: -.01em !important;
}
.academic-year-page .academic-year-card-header p {
    margin: 4px 0 0 !important;
    color: #8191a8 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}
.academic-year-page .academic-year-form { padding: 2px 17px 17px !important; }
.academic-year-page .academic-year-form-group { margin-top: 5px !important; }
.academic-year-page .academic-year-form-group label {
    margin-bottom: 5px !important;
    color: #617895 !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-form-group input {
    min-height: 38px !important;
    padding: 8px 10px !important;
    border-color: #dce5f2 !important;
    border-radius: 8px !important;
    color: #263b59 !important;
    background: #fff !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}
.academic-year-page .academic-year-help,
.academic-year-page .academic-year-form-note {
    color: #8594aa !important;
    font-size: 8px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}
.academic-year-page .academic-year-preview {
    margin-top: 13px !important;
    padding: 12px 13px !important;
    border-color: #dce7f7 !important;
    border-radius: 10px !important;
    background: linear-gradient(110deg, #f1f6ff 0%, #fff 80%) !important;
}
.academic-year-page .academic-year-preview-header { margin-bottom: 10px !important; }
.academic-year-page .academic-year-preview-label {
    color: #617895 !important;
    font-size: 8px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-preview-status {
    font-size: 8px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-preview-caption {
    margin-bottom: 4px !important;
    color: #8191a8 !important;
    font-size: 8px !important;
}
.academic-year-page .academic-year-preview-value {
    color: #173b75 !important;
    font-size: 12px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-primary-button {
    min-height: 36px !important;
    padding: 7px 12px !important;
    border-radius: 8px !important;
    font-size: 9px !important;
    font-weight: 500 !important;
    box-shadow: 0 4px 10px rgba(37,99,235,.13) !important;
}
.academic-year-page .academic-year-primary-button svg { width: 14px !important; height: 14px !important; }

/* Rule list and existing academic-year table. */
.academic-year-page .academic-year-rule-list { padding: 0 17px 10px !important; }
.academic-year-page .academic-year-rule { gap: 10px !important; padding: 11px 0 !important; }
.academic-year-page .academic-year-rule-number {
    width: 28px !important;
    height: 28px !important;
    flex-basis: 28px !important;
    border-radius: 8px !important;
    font-size: 8px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-rule strong {
    margin: 1px 0 4px !important;
    color: #254263 !important;
    font-size: 10px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-rule p {
    color: #7b8fa9 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}
.academic-year-page .academic-year-table-header {
    padding: 14px 17px !important;
    background: linear-gradient(110deg, #f2f6ff 0%, #fff 100%) !important;
}
.academic-year-page .academic-year-count-pill {
    min-height: 26px !important;
    padding: 0 9px !important;
    font-size: 8px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-table thead th {
    padding: 10px 12px !important;
    color: #647895 !important;
    background: #f3f7fd !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .055em !important;
}
.academic-year-page .academic-year-table tbody td {
    padding: 10px 12px !important;
    color: #405572 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}
.academic-year-page .academic-year-avatar {
    width: 32px !important;
    height: 32px !important;
    flex-basis: 32px !important;
    border-radius: 9px !important;
    font-size: 10px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-name-cell strong,
.academic-year-page .academic-year-target-count {
    color: #1d3556 !important;
    font-size: 10px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-name-cell div > span,
.academic-year-page .academic-year-target-label,
.academic-year-page .academic-year-date {
    color: #8191a8 !important;
    font-size: 8px !important;
    font-weight: 400 !important;
}
.academic-year-page .academic-year-status {
    padding: 4px 7px !important;
    font-size: 8px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-alert {
    gap: 9px !important;
    margin-bottom: 12px !important;
    padding: 10px 12px !important;
    border-radius: 9px !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}
.academic-year-page .academic-year-alert strong { font-weight: 500 !important; }
.academic-year-page .academic-year-empty { padding: 28px 14px !important; }
.academic-year-page .academic-year-empty h3 {
    color: #203b60 !important;
    font-size: 11px !important;
    font-weight: 500 !important;
}
.academic-year-page .academic-year-empty p {
    color: #8294ad !important;
    font-size: 9px !important;
}

@media (max-width: 1000px) {
    .academic-year-page .academic-year-grid { grid-template-columns: 1fr !important; }
}
@media (max-width: 700px) {
    .academic-year-page { padding: 7px 5px 25px !important; }
    .academic-year-page .academic-year-header {
        align-items: flex-start !important;
        flex-direction: column !important;
        min-height: 0 !important;
        padding: 17px !important;
    }
    .academic-year-page .academic-year-summary { grid-template-columns: 1fr 1fr !important; }
    .academic-year-page .academic-year-card-header { padding: 14px !important; }
    .academic-year-page .academic-year-form { padding: 2px 14px 15px !important; }
    .academic-year-page .academic-year-rule-list { padding: 0 14px 9px !important; }
    .academic-year-page .academic-year-table-header { align-items: flex-start !important; flex-direction: column !important; }
    .academic-year-page .academic-year-form-actions { justify-content: stretch !important; }
    .academic-year-page .academic-year-primary-button { width: 100% !important; }
}
@media (max-width: 420px) {
    .academic-year-page .academic-year-summary { grid-template-columns: 1fr !important; }
}

</style>

@endpush





@section('content')



<div class="academic-year-page">



    {{-- =========================================================

         PAGE HEADER

    ========================================================== --}}

    <div class="academic-year-header">



        <div>

            <div class="academic-year-eyebrow">

                SYSTEM CONFIGURATION

            </div>



            <h1 class="academic-year-title">

                Academic Year Management

            </h1>



            <p class="academic-year-subtitle">

                Create and manage October–September academic years.

            </p>

        </div>
</div>





    {{-- =========================================================

         SUCCESS MESSAGE

    ========================================================== --}}

    @if (session('success'))

        <div class="academic-year-alert academic-year-alert-success">



            <div class="academic-year-alert-icon">

                <svg

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="2"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                >

                    <path d="M20 6L9 17l-5-5"/>

                </svg>

            </div>



            <div>

                {{ session('success') }}

            </div>



        </div>

    @endif





    {{-- =========================================================

         VALIDATION ERRORS

    ========================================================== --}}

    @if ($errors->any())

        <div class="academic-year-alert academic-year-alert-error">



            <div class="academic-year-alert-icon">

                <svg

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="2"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                >

                    <circle cx="12" cy="12" r="9"/>

                    <path d="M12 8v4"/>

                    <path d="M12 16h.01"/>

                </svg>

            </div>



            <div>

                <strong>

                    Please correct the following:

                </strong>



                <ul>

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>



        </div>

    @endif





    {{-- =========================================================

         SUMMARY

    ========================================================== --}}

    @php

        $totalYears = $academicYears->count();

        $latestYear = $academicYears->first();

    @endphp



    <div class="academic-year-summary">



        <div class="academic-year-summary-card">



            <div class="academic-year-summary-icon academic-year-summary-blue">

                <svg

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="1.8"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                >

                    <rect x="3" y="4" width="18" height="17" rx="2"/>

                    <path d="M16 2v4"/>

                    <path d="M8 2v4"/>

                    <path d="M3 10h18"/>

                </svg>

            </div>



            <div>

                <span class="academic-year-summary-label">

                    Academic Years

                </span>



                <strong class="academic-year-summary-value">

                    {{ $totalYears }}

                </strong>

            </div>



        </div>





        <div class="academic-year-summary-card">



            <div class="academic-year-summary-icon academic-year-summary-green">

                <svg

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="1.8"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                >

                    <path d="M20 7L10 17l-5-5"/>

                </svg>

            </div>



            <div>

                <span class="academic-year-summary-label">

                    Current Academic Year

                </span>



                <strong class="academic-year-summary-value academic-year-summary-text">

                    {{ $currentAcademicYear?->name ?? '—' }}

                </strong>

            </div>



        </div>





        <div class="academic-year-summary-card">



            <div class="academic-year-summary-icon academic-year-summary-purple">

                <svg

                    viewBox="0 0 24 24"

                    fill="none"

                    stroke="currentColor"

                    stroke-width="1.8"

                    stroke-linecap="round"

                    stroke-linejoin="round"

                >

                    <path d="M4 19V5"/>

                    <path d="M4 19h16"/>

                    <path d="M8 16v-5"/>

                    <path d="M12 16V7"/>

                    <path d="M16 16V4"/>

                </svg>

            </div>



            <div>

                <span class="academic-year-summary-label">

                    Latest Academic Year

                </span>



                <strong class="academic-year-summary-value academic-year-summary-text">

                    {{ $latestYear?->name ?? '—' }}

                </strong>

            </div>



        </div>



    </div>





    {{-- =========================================================

         CREATE NEW ACADEMIC YEAR

    ========================================================== --}}

    <div class="academic-year-grid">



        <section class="academic-year-card">



            <div class="academic-year-card-header">



                <div>

                    <div class="academic-year-section-kicker">

                        ACADEMIC CALENDAR

                    </div>



                    <h2>

                        Add Academic Year

                    </h2>



                    <p>

                        Create a new October–September academic year for

                        future planning and reporting.

                    </p>

                </div>



            </div>





            <form

                method="POST"

                action="{{ route('academic-years.store') }}"

                class="academic-year-form"

            >

                @csrf



                {{-- Academic Year --}}

                <div class="academic-year-form-group">



                    <label for="academic_year_name">

                        Academic Year

                    </label>



                    <input

                        type="text"

                        id="academic_year_name"

                        name="name"

                        value="{{ old('name') }}"

                        placeholder="e.g. 2027-28"

                        maxlength="7"

                        required

                        autocomplete="off"

                        inputmode="numeric"

                    >



                    <span class="academic-year-help">

                        Enter the academic year in YYYY-YY format.

                    </span>



                </div>





                {{-- Automatically calculated period --}}

                <div class="academic-year-preview">



                    <div class="academic-year-preview-header">

                        <span class="academic-year-preview-label">

                            Academic Year Period

                        </span>



                        <span class="academic-year-preview-status">

                            Automatically calculated

                        </span>

                    </div>





                    <div class="academic-year-preview-grid">



                        <div class="academic-year-preview-item">



                            <span class="academic-year-preview-caption">

                                Start Date

                            </span>



                            <strong

                                id="academic_year_start_preview"

                                class="academic-year-preview-value"

                            >

                                —

                            </strong>



                        </div>





                        <div class="academic-year-preview-divider"></div>





                        <div class="academic-year-preview-item">



                            <span class="academic-year-preview-caption">

                                End Date

                            </span>



                            <strong

                                id="academic_year_end_preview"

                                class="academic-year-preview-value"

                            >

                                —

                            </strong>



                        </div>



                    </div>



                </div>





                {{-- Rule note --}}

                <div class="academic-year-form-note">



                    <span class="academic-year-note-dot"></span>



                    <span>

                        The system automatically uses 1 October of the previous calendar year as the start and 30 September of the academic year as the end.

                    </span>



                </div>





                <div class="academic-year-form-actions">



                    <button

                        type="submit"

                        class="academic-year-primary-button"

                    >

                        <svg

                            viewBox="0 0 24 24"

                            fill="none"

                            stroke="currentColor"

                            stroke-width="1.9"

                            stroke-linecap="round"

                            stroke-linejoin="round"

                        >

                            <path d="M12 5v14"/>

                            <path d="M5 12h14"/>

                        </svg>



                        Create Academic Year

                    </button>



                </div>



            </form>



        </section>





        {{-- =====================================================

             RULES

        ====================================================== --}}

        <section class="academic-year-card academic-year-rules-card">



            <div class="academic-year-card-header">



                <div>

                    <div class="academic-year-section-kicker">

                        SYSTEM RULES

                    </div>



                    <h2>

                        Academic Year Rules

                    </h2>



                    <p>

                        These rules keep seasons consistent across

                        dashboards, targets and reports.

                    </p>

                </div>



            </div>





            <div class="academic-year-rule-list">



                <div class="academic-year-rule">



                    <span class="academic-year-rule-number">

                        01

                    </span>



                    <div>

                        <strong>

                            October start

                        </strong>



                        <p>

                            Every academic year begins on 1 October.

                        </p>

                    </div>



                </div>





                <div class="academic-year-rule">



                    <span class="academic-year-rule-number">

                        02

                    </span>



                    <div>

                        <strong>

                            September end

                        </strong>



                        <p>

                            Every academic year ends on 30 September of

                            the following year.

                        </p>

                    </div>



                </div>





                <div class="academic-year-rule">



                    <span class="academic-year-rule-number">

                        03

                    </span>



                    <div>

                        <strong>

                            Automatic date calculation

                        </strong>



                        <p>

                            Dates are generated from the academic year name

                            and are not manually editable.

                        </p>

                    </div>



                </div>





                <div class="academic-year-rule">



                    <span class="academic-year-rule-number">

                        04

                    </span>



                    <div>

                        <strong>

                            Existing history stays intact

                        </strong>



                        <p>

                            Creating a new year does not modify historical

                            performance records.

                        </p>

                    </div>



                </div>



            </div>



        </section>



    </div>





    {{-- =========================================================

         EXISTING ACADEMIC YEARS

    ========================================================== --}}

    <section class="academic-year-card academic-year-table-card">



        <div class="academic-year-card-header academic-year-table-header">



            <div>

                <div class="academic-year-section-kicker">

                    ACADEMIC CALENDAR

                </div>



                <h2>

                    Existing Academic Years

                </h2>



                <p>

                    All academic years currently configured in the system.

                </p>

            </div>



            <span class="academic-year-count-pill">

                {{ $totalYears }}

                {{ \Illuminate\Support\Str::plural('year', $totalYears) }}

            </span>



        </div>





        <div class="academic-year-table-wrap">



            <table class="academic-year-table">



                <thead>



                    <tr>



                        <th>

                            Academic Year

                        </th>



                        <th>

                            Start Date

                        </th>



                        <th>

                            End Date

                        </th>



                        <th>

                            Target Records

                        </th>



                        <th>

                            Status

                        </th>



                    </tr>



                </thead>





                <tbody>



                    @forelse ($academicYears as $year)



                        <tr>



                            <td>



                                <div class="academic-year-name-cell">



                                    <span class="academic-year-avatar">

                                        {{ substr($year->name, 0, 1) }}

                                    </span>



                                    <div>



                                        <strong>

                                            {{ $year->name }}

                                        </strong>



                                        <span>

                                            October — September

                                        </span>



                                    </div>



                                </div>



                            </td>





                            <td>

                                <span class="academic-year-date">

                                    {{ $year->start_date?->format('d M Y') }}

                                </span>

                            </td>





                            <td>

                                <span class="academic-year-date">

                                    {{ $year->end_date?->format('d M Y') }}

                                </span>

                            </td>





                            <td>



                                <span class="academic-year-target-count">

                                    {{ $year->performance_targets_count }}

                                </span>



                                <span class="academic-year-target-label">

                                    target records

                                </span>



                            </td>





                            <td>



                                @php

    $today = now()->startOfDay();



    $isCurrent =

        $year->start_date->startOfDay()->lte($today)

        && $year->end_date->endOfDay()->gte($today);



    $isFuture = $year->start_date->startOfDay()->gt($today);

@endphp



@if ($isCurrent)



    <span class="academic-year-status academic-year-status-active">

        <span></span>

        Current

    </span>



@elseif ($isFuture)



    <span class="academic-year-status academic-year-status-future">

        <span></span>

        Future

    </span>



@else



    <span class="academic-year-status academic-year-status-inactive">

        <span></span>

        Past

    </span>



@endif



                            </td>



                        </tr>



                    @empty



                        <tr>



                            <td colspan="5">



                                <div class="academic-year-empty">



                                    <div class="academic-year-empty-icon">

                                        <svg

                                            viewBox="0 0 24 24"

                                            fill="none"

                                            stroke="currentColor"

                                            stroke-width="1.7"

                                            stroke-linecap="round"

                                            stroke-linejoin="round"

                                        >

                                            <rect

                                                x="3"

                                                y="4"

                                                width="18"

                                                height="17"

                                                rx="2"

                                            />

                                            <path d="M16 2v4"/>

                                            <path d="M8 2v4"/>

                                            <path d="M3 10h18"/>

                                        </svg>

                                    </div>



                                    <h3>

                                        No academic years configured

                                    </h3>



                                    <p>

                                        Create the first academic year above.

                                    </p>



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>



    </section>



</div>



@endsection





@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const academicYearInput = document.getElementById('academic_year_name');

    const startPreview = document.getElementById('academic_year_start_preview');

    const endPreview = document.getElementById('academic_year_end_preview');



    if (!academicYearInput || !startPreview || !endPreview) {

        return;

    }



    function formatDate(date) {

        return new Intl.DateTimeFormat('en-GB', {

            day: '2-digit',

            month: 'short',

            year: 'numeric'

        }).format(date);

    }



    function updateAcademicYearPreview() {

        const value = academicYearInput.value.trim();



        const match = value.match(/^(\d{4})-(\d{2})$/);



        if (!match) {

            startPreview.textContent = '—';

            endPreview.textContent = '—';

            return;

        }



        const academicYear = parseInt(match[1], 10);

        const enteredEndYear = parseInt(match[2], 10);



        /*

         * University Academic Year Rule

         *

         * 2027-28

         * = 01 October 2026

         * -> 30 September 2027

         *

         * The academic year label ends with the

         * calendar year of the September end date.

         */

        const expectedEndYear = (academicYear + 1) % 100;



        if (enteredEndYear !== expectedEndYear) {

            startPreview.textContent = 'Invalid academic year';

            endPreview.textContent = 'Please use YYYY-YY';

            return;

        }



        /*

         * Example:

         *

         * 2027-28

         *

         * Start = 01 October 2026

         * End   = 30 September 2027

         */

        const startDate = new Date(

            academicYear - 1,

            9,

            1

        );



        const endDate = new Date(

            academicYear,

            8,

            30

        );



        startPreview.textContent = formatDate(startDate);

        endPreview.textContent = formatDate(endDate);

    }



    academicYearInput.addEventListener(

        'input',

        updateAcademicYearPreview

    );



    updateAcademicYearPreview();

});

</script>

@endpush