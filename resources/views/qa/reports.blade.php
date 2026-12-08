@extends('layouts.app')



@section('title', 'QA Reports')



@section('content')



<style>



    .qa-reports-page {



        max-width: 1200px;



        margin: 0 auto;



    }



    .qa-reports-header {



        display: flex;



        justify-content: space-between;



        align-items: flex-start;



        gap: 18px;



        margin-bottom: 20px;



    }



    .qa-reports-kicker {



        color: #64748b;



        font-size: 10px;



        font-weight: 750;



        letter-spacing: 1px;



        text-transform: uppercase;



        margin-bottom: 7px;



    }



    .qa-reports-title {



        margin: 0;



        color: #0f172a;



        font-size: 27px;



        font-weight: 750;



        line-height: 1.2;



    }



    .qa-reports-subtitle {



        margin: 7px 0 0;



        color: #64748b;



        font-size: 13px;



    }



    .qa-reports-header-actions {



        display: flex;



        align-items: center;



        gap: 8px;



        flex-wrap: wrap;



    }



    .qa-report-button {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        min-height: 38px;



        padding: 0 13px;



        border: 1px solid #dbe3ec;



        border-radius: 9px;



        background: #ffffff;



        color: #334155;



        font-size: 11px;



        font-weight: 700;



        text-decoration: none;



    }



    .qa-report-button:hover {



        background: #f8fafc;



    }



    .qa-report-role-badge {



        display: inline-flex;



        align-items: center;



        gap: 7px;



        min-height: 38px;



        padding: 0 12px;



        border-radius: 999px;



        background: #f7faff;



        border: 1px solid #dbe7ff;



        color: #2563eb;



        font-size: 10px;



        font-weight: 750;



    }



    .qa-report-role-dot {



        width: 7px;



        height: 7px;



        border-radius: 50%;



        background: #2563eb;



    }



    .qa-report-filter-card {



        padding: 16px;



        margin-bottom: 18px;



        border: 1px solid #e5e7eb;



        border-radius: 14px;



        background: #ffffff;



        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);



    }



    .qa-report-filter-grid {



        display: grid;



        grid-template-columns: repeat(4, minmax(0, 1fr));



        gap: 12px;



    }



    .qa-report-filter-field label {



        display: block;



        margin-bottom: 6px;



        color: #64748b;



        font-size: 9px;



        font-weight: 750;



        letter-spacing: .7px;



        text-transform: uppercase;



    }



    .qa-report-filter-field select {



        width: 100%;



        min-height: 39px;



        box-sizing: border-box;



        padding: 0 11px;



        border: 1px solid #dbe3ec;



        border-radius: 8px;



        background: #ffffff;



        color: #334155;



        font-family: inherit;



        font-size: 11px;



        outline: none;



    }



    .qa-report-filter-field select:focus,



    .qa-report-filter-field input[type="date"]:focus {



        border-color: #93c5fd;



        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);



    }



    .qa-report-filter-field input[type="date"] {



        width: 100%;



        min-height: 39px;



        box-sizing: border-box;



        padding: 0 11px;



        border: 1px solid #dbe3ec;



        border-radius: 8px;



        background: #ffffff;



        color: #334155;



        font-family: inherit;



        font-size: 11px;



        outline: none;



    }



    .qa-report-custom-dates {



        display: none;



        grid-column: span 2;



        grid-template-columns: repeat(2, minmax(0, 1fr));



        gap: 12px;



        padding: 12px;



        border: 1px solid #dbe7ff;



        border-radius: 10px;



        background: #f8fbff;



    }



    .qa-report-custom-dates.is-visible {



        display: grid;



    }



    .qa-report-custom-note {



        grid-column: 1 / -1;



        margin-top: -4px;



        color: #64748b;



        font-size: 10px;



        line-height: 1.5;



    }



    .qa-report-range-error {



        margin-top: 8px;



        padding: 10px 12px;



        border: 1px solid #fecaca;



        border-radius: 8px;



        background: #fef2f2;



        color: #991b1b;



        font-size: 11px;



        font-weight: 600;



    }



    .qa-report-filter-actions {



        display: flex;



        justify-content: flex-end;



        align-items: center;



        gap: 8px;



        margin-top: 12px;



    }



    .qa-report-filter-submit,



    .qa-report-filter-reset {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        min-height: 38px;



        padding: 0 14px;



        border-radius: 8px;



        font-family: inherit;



        font-size: 10px;



        font-weight: 750;



        text-decoration: none;



        cursor: pointer;



        box-sizing: border-box;



    }



    .qa-report-filter-submit {



        border: 1px solid #2563eb;



        background: #2563eb;



        color: #ffffff;



    }



    .qa-report-filter-reset {



        border: 1px solid #dbe3ec;



        background: #ffffff;



        color: #475569;



    }



    .qa-report-period-card {



        display: flex;



        justify-content: space-between;



        align-items: center;



        gap: 18px;



        padding: 15px 17px;



        margin-bottom: 18px;



        border: 1px solid #e5e7eb;



        border-radius: 12px;



        background: #f8fafc;



    }



    .qa-report-period-label {



        color: #94a3b8;



        font-size: 9px;



        font-weight: 750;



        letter-spacing: .7px;



        text-transform: uppercase;



    }



    .qa-report-period-name {



        margin-top: 4px;



        color: #0f172a;



        font-size: 17px;



        font-weight: 750;



    }



    .qa-report-period-date {



        margin-top: 3px;



        color: #64748b;



        font-size: 11px;



    }



    .qa-summary-grid {



        display: grid;



        grid-template-columns: repeat(5, minmax(0, 1fr));



        gap: 12px;



        margin-bottom: 20px;



    }



    .qa-summary-card {



        padding: 15px;



        border: 1px solid #e5e7eb;



        border-radius: 12px;



        background: #ffffff;



        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);



    }



    .qa-summary-label {



        color: #94a3b8;



        font-size: 9px;



        font-weight: 750;



        letter-spacing: .65px;



        text-transform: uppercase;



    }



    .qa-summary-value {



        margin-top: 7px;



        color: #0f172a;



        font-size: 22px;



        font-weight: 800;



    }



    .qa-summary-meta {



        margin-top: 4px;



        color: #64748b;



        font-size: 10px;



    }



    .qa-summary-green .qa-summary-value {



        color: #15803d;



    }



    .qa-summary-amber .qa-summary-value {



        color: #b45309;



    }



    .qa-summary-red .qa-summary-value {



        color: #dc2626;



    }



    .qa-reports-section {



        margin-top: 4px;



    }



    .qa-reports-section-head {



        display: flex;



        justify-content: space-between;



        align-items: flex-end;



        gap: 14px;



        margin-bottom: 10px;



    }



    .qa-reports-section-title {



        margin: 0;



        color: #0f172a;



        font-size: 16px;



        font-weight: 750;



    }



    .qa-reports-section-subtitle {



        margin: 4px 0 0;



        color: #64748b;



        font-size: 11px;



    }



    .qa-report-table-wrap {



        overflow-x: auto;



        border: 1px solid #e5e7eb;



        border-radius: 14px;



        background: #ffffff;



        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);



    }



    .qa-report-table {



        width: 100%;



        border-collapse: collapse;



        min-width: 980px;



    }



    .qa-report-table th {



        padding: 11px 12px;



        border-bottom: 1px solid #e5e7eb;



        background: #f8fafc;



        color: #64748b;



        font-size: 9px;



        font-weight: 750;



        letter-spacing: .5px;



        text-align: left;



        text-transform: uppercase;



    }



    .qa-report-table td {



        padding: 12px;



        border-bottom: 1px solid #f1f5f9;



        color: #334155;



        font-size: 11px;



        vertical-align: middle;



    }



    .qa-report-table tr:last-child td {



        border-bottom: none;



    }



    .qa-counsellor-name {



        color: #0f172a;



        font-weight: 750;



    }



    .qa-counsellor-team {



        margin-top: 3px;



        color: #64748b;



        font-size: 10px;



    }



    .qa-count-badge {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        min-width: 28px;



        min-height: 26px;



        padding: 0 8px;



        border-radius: 999px;



        background: #f1f5f9;



        color: #334155;



        font-size: 10px;



        font-weight: 750;



    }



    .qa-count-green {



        background: #ecfdf3;



        color: #15803d;



    }



    .qa-count-amber {



        background: #fff7ed;



        color: #b45309;



    }



    .qa-count-red {



        background: #fef2f2;



        color: #dc2626;



    }



    .qa-aqs-value {



        font-weight: 800;



        color: #0f172a;



    }



    .qa-view-audits {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        min-height: 31px;



        padding: 0 10px;



        border: 1px solid #dbe3ec;



        border-radius: 8px;



        background: #ffffff;



        color: #2563eb;



        font-size: 10px;



        font-weight: 750;



        font-family: inherit;



        cursor: pointer;



        text-decoration: none;



    }



    .qa-view-audits:hover {



        background: #f7faff;



    }



    .qa-report-details-row[hidden] {



        display: none !important;



    }



    .qa-report-details-row td {



        padding: 0;



        background: #f8fafc;



    }



    .qa-report-details {



        padding: 14px;



        border-top: 1px solid #eef2f7;



    }



    .qa-report-details-head {



        display: flex;



        justify-content: space-between;



        align-items: center;



        gap: 12px;



        margin-bottom: 10px;



    }



    .qa-report-details-title {



        color: #334155;



        font-size: 11px;



        font-weight: 750;



    }



    .qa-report-detail-count {



        color: #94a3b8;



        font-size: 10px;



    }



    .qa-individual-table-wrap {



        overflow-x: auto;



        border: 1px solid #e5e7eb;



        border-radius: 10px;



        background: #ffffff;



    }



    .qa-individual-table {



        width: 100%;



        border-collapse: collapse;



        min-width: 860px;



    }



    .qa-individual-table th {



        padding: 9px 10px;



        border-bottom: 1px solid #e5e7eb;



        background: #ffffff;



        color: #94a3b8;



        font-size: 8px;



        font-weight: 750;



        letter-spacing: .45px;



        text-align: left;



        text-transform: uppercase;



    }



    .qa-individual-table td {



        padding: 10px;



        border-bottom: 1px solid #f1f5f9;



        color: #475569;



        font-size: 10px;



        vertical-align: middle;



    }



    .qa-individual-table tr:last-child td {



        border-bottom: none;



    }



    .qa-status-badge {



        display: inline-flex;



        align-items: center;



        justify-content: center;



        min-height: 24px;



        padding: 0 8px;



        border-radius: 999px;



        font-size: 9px;



        font-weight: 750;



        text-transform: capitalize;



    }



    .qa-status-green {



        background: #ecfdf3;



        color: #15803d;



    }



    .qa-status-amber {



        background: #fff7ed;



        color: #b45309;



    }



    .qa-status-red {



        background: #fef2f2;



        color: #dc2626;



    }



    .qa-audit-link {



        color: #2563eb;



        font-size: 10px;



        font-weight: 750;



        text-decoration: none;



    }



    .qa-audit-link:hover {



        text-decoration: underline;



    }



    .qa-report-empty {



        padding: 40px 20px;



        text-align: center;



        color: #64748b;



        font-size: 12px;



    }



    @media (max-width: 1050px) {



        .qa-report-filter-grid {



            grid-template-columns: repeat(2, minmax(0, 1fr));



        }



        .qa-summary-grid {



            grid-template-columns: repeat(3, minmax(0, 1fr));



        }



    }



    @media (max-width: 700px) {



        .qa-reports-header {



            flex-direction: column;



        }



        .qa-report-filter-grid {



            grid-template-columns: 1fr;



        }



        .qa-summary-grid {



            grid-template-columns: repeat(2, minmax(0, 1fr));



        }



        .qa-report-period-card {



            align-items: flex-start;



            flex-direction: column;



        }



        .qa-report-filter-actions {



            justify-content: stretch;



        }



        .qa-report-filter-submit,



        .qa-report-filter-reset {



            flex: 1;



        }



        .qa-report-custom-dates {



            grid-column: span 2;



        }



    }



    @media (max-width: 450px) {



        .qa-summary-grid {



            grid-template-columns: 1fr;



        }



        .qa-report-custom-dates {



            grid-column: span 1;



            grid-template-columns: 1fr;



        }



    }







    /* ==============================================================

       COMPACT NAVY HEADER — MATCHES THE SUPER ADMIN DASHBOARD

       Header-only styling; report controls and data remain unchanged.

       ============================================================== */

    .qa-reports-page {

        width: 100%;

    }



    .qa-reports-page .qa-reports-header {

        position: relative;

        isolation: isolate;

        overflow: hidden;

        align-items: center;

        gap: 18px;

        min-height: 110px;

        margin: 0 0 18px;

        padding: 20px 24px;

        border: 1px solid rgba(255, 255, 255, .12);

        border-radius: 15px;

        color: #ffffff;

        background: linear-gradient(112deg, #172f53 0%, #1d477c 58%, #28558d 100%);

        box-shadow: 0 10px 25px rgba(25, 57, 99, .13);

    }



    .qa-reports-page .qa-reports-header::before,

    .qa-reports-page .qa-reports-header::after {

        content: "";

        position: absolute;

        z-index: -1;

        pointer-events: none;

        border: 1px solid rgba(255, 255, 255, .075);

        border-radius: 50%;

    }



    .qa-reports-page .qa-reports-header::before {

        width: 270px;

        height: 270px;

        right: 12%;

        top: -180px;

    }



    .qa-reports-page .qa-reports-header::after {

        width: 185px;

        height: 185px;

        right: 5%;

        top: -120px;

        background: rgba(255, 255, 255, .025);

    }



    .qa-reports-page .qa-reports-header > div:first-child {

        position: relative;

        z-index: 1;

        flex: 1 1 340px;

        min-width: 0;

    }



    .qa-reports-page .qa-reports-kicker {

        margin-bottom: 6px;

        color: #b9d5ff;

        font-size: 9px;

        font-weight: 800;

        letter-spacing: .15em;

    }



    .qa-reports-page .qa-reports-title {

        color: #ffffff;

        font-size: clamp(24px, 2.2vw, 30px);

        font-weight: 800;

        letter-spacing: -.035em;

        line-height: 1.15;

    }



    .qa-reports-page .qa-reports-subtitle {

        max-width: 620px;

        margin: 7px 0 0;

        color: #d7e6fb;

        font-size: 12px;

        line-height: 1.5;

    }



    .qa-reports-page .qa-reports-header-actions {

        position: relative;

        z-index: 1;

        display: flex;

        align-items: center;

        justify-content: flex-end;

        gap: 7px;

        flex: 0 1 auto;

    }



    .qa-reports-page .qa-reports-header-actions .qa-report-button {

        min-height: 35px;

        padding: 0 11px;

        border: 1px solid rgba(255, 255, 255, .25);

        border-radius: 8px;

        background: rgba(255, 255, 255, .10);

        color: #f7fbff;

        font-size: 10px;

        font-weight: 750;

        line-height: 1.25;

        white-space: nowrap;

        backdrop-filter: blur(7px);

        transition: background .18s ease, border-color .18s ease, transform .18s ease;

    }



    .qa-reports-page .qa-reports-header-actions .qa-report-button:hover {

        border-color: rgba(255, 255, 255, .38);

        background: rgba(255, 255, 255, .18);

        color: #ffffff;

        transform: translateY(-1px);

    }



    .qa-reports-page .qa-report-role-badge {

        min-height: 35px;

        padding: 0 11px;

        border: 1px solid rgba(255, 255, 255, .22);

        background: rgba(255, 255, 255, .10);

        color: #ffffff;

        font-size: 9px;

        white-space: nowrap;

    }



    .qa-reports-page .qa-report-role-dot {

        background: #59d6a0;

        box-shadow: 0 0 0 4px rgba(89, 214, 160, .15);

    }



    @media (max-width: 900px) {

        .qa-reports-page .qa-reports-header {

            align-items: flex-start;

        }



        .qa-reports-page .qa-reports-header-actions {

            justify-content: flex-start;

        }

    }



    @media (max-width: 700px) {

        .qa-reports-page .qa-reports-header {

            min-height: 0;

            align-items: flex-start;

            flex-direction: column;

            gap: 14px;

            padding: 19px;

            border-radius: 13px;

        }



        .qa-reports-page .qa-reports-header-actions {

            width: 100%;

            justify-content: flex-start;

            gap: 7px;

        }



        .qa-reports-page .qa-reports-header-actions .qa-report-button,

        .qa-reports-page .qa-report-role-badge {

            min-height: 34px;

        }

    }



    @media (max-width: 450px) {

        .qa-reports-page .qa-reports-header-actions .qa-report-button {

            padding: 0 9px;

            font-size: 9px;

            white-space: normal;

            text-align: center;

        }

    }





    /* ==============================================================
       QA REPORTS — MAIN DASHBOARD VISUAL THEME
       Visual-only overrides. Report data, routes and scripts remain intact.
       ============================================================== */
    .qa-reports-page {
        width: 100% !important;
        max-width: 1600px !important;
        margin: 0 auto !important;
        padding: 10px 10px 34px !important;
        border-radius: 18px !important;
        color: #172b49 !important;
        background: linear-gradient(180deg, #f7f9ff 0%, #f1f5fc 100%) !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
    }

    .qa-reports-page * {
        box-sizing: border-box;
        font-weight: 400 !important;
    }

    /* Main page banner: navy-to-blue with subtle circular detailing. */
    .qa-reports-page .qa-reports-header {
        position: relative !important;
        isolation: isolate !important;
        overflow: hidden !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 20px !important;
        min-height: 112px !important;
        margin: 0 0 18px !important;
        padding: 21px 26px !important;
        border: 1px solid #294d80 !important;
        border-radius: 15px !important;
        color: #fff !important;
        background: linear-gradient(110deg, #172f52 0%, #21477f 57%, #315efb 100%) !important;
        box-shadow: 0 9px 24px rgba(23, 45, 80, .13) !important;
    }

    .qa-reports-page .qa-reports-header::before,
    .qa-reports-page .qa-reports-header::after {
        content: "" !important;
        position: absolute !important;
        z-index: -1 !important;
        border: 1px solid rgba(255,255,255,.10) !important;
        border-radius: 50% !important;
        pointer-events: none !important;
    }

    .qa-reports-page .qa-reports-header::before {
        width: 270px !important;
        height: 270px !important;
        top: -170px !important;
        right: 11% !important;
        box-shadow: 0 0 0 24px rgba(255,255,255,.025), 0 0 0 48px rgba(255,255,255,.018) !important;
    }

    .qa-reports-page .qa-reports-header::after {
        width: 185px !important;
        height: 185px !important;
        top: -112px !important;
        right: 5% !important;
        background: rgba(255,255,255,.025) !important;
    }

    .qa-reports-page .qa-reports-header > div:first-child {
        position: relative !important;
        z-index: 1 !important;
        flex: 1 1 360px !important;
        min-width: 0 !important;
    }

    .qa-reports-page .qa-reports-title {
        margin: 0 !important;
        color: #fff !important;
        font-size: clamp(24px, 2.2vw, 30px) !important;
        font-weight: 500 !important;
        line-height: 1.18 !important;
        letter-spacing: -.025em !important;
    }

    .qa-reports-page .qa-reports-subtitle {
        max-width: 680px !important;
        margin: 7px 0 0 !important;
        color: #dce8f8 !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 1.5 !important;
    }

    .qa-reports-page .qa-reports-header-actions {
        position: relative !important;
        z-index: 2 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 7px !important;
        flex: 0 1 auto !important;
    }

    .qa-reports-page .qa-reports-header-actions .qa-report-button,
    .qa-reports-page .qa-reports-header-actions .qa-report-role-badge {
        min-height: 35px !important;
        padding: 0 11px !important;
        border: 1px solid rgba(255,255,255,.24) !important;
        border-radius: 8px !important;
        background: rgba(255,255,255,.10) !important;
        color: #f7fbff !important;
        font-size: 10px !important;
        font-weight: 400 !important;
        line-height: 1.25 !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        box-shadow: none !important;
        backdrop-filter: blur(7px);
        transition: background .18s ease, border-color .18s ease, transform .18s ease !important;
    }

    .qa-reports-page .qa-reports-header-actions .qa-report-button:hover {
        border-color: rgba(255,255,255,.42) !important;
        background: rgba(255,255,255,.19) !important;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .qa-reports-page .qa-report-role-badge {
        display: inline-flex !important;
        align-items: center !important;
        gap: 7px !important;
        border-radius: 999px !important;
    }

    .qa-reports-page .qa-report-role-dot {
        background: #59d6a0 !important;
        box-shadow: 0 0 0 4px rgba(89,214,160,.15) !important;
    }

    /* Filters: soft blue wash fading into white. */
    .qa-reports-page .qa-report-filter-card {
        margin-bottom: 17px !important;
        padding: 16px !important;
        border: 1px solid #d8e5f8 !important;
        border-radius: 14px !important;
        background: linear-gradient(115deg, #edf4ff 0%, #f7faff 48%, #fff 100%) !important;
        box-shadow: 0 6px 18px rgba(37,99,235,.045) !important;
    }

    .qa-reports-page .qa-report-filter-grid {
        gap: 12px !important;
    }

    .qa-reports-page .qa-report-filter-field label {
        color: #617895 !important;
        font-size: 8px !important;
        font-weight: 500 !important;
        letter-spacing: .07em !important;
    }

    .qa-reports-page .qa-report-filter-field select,
    .qa-reports-page .qa-report-filter-field input[type="date"] {
        min-height: 40px !important;
        padding: 8px 11px !important;
        border: 1px solid #d5e1f2 !important;
        border-radius: 8px !important;
        background: #fff !important;
        color: #263b59 !important;
        font-size: 11px !important;
        font-weight: 400 !important;
        box-shadow: 0 1px 3px rgba(37,99,235,.025) !important;
    }

    .qa-reports-page .qa-report-filter-field select:focus,
    .qa-reports-page .qa-report-filter-field input[type="date"]:focus {
        border-color: #7fa7ec !important;
        box-shadow: 0 0 0 3px rgba(49,94,251,.10) !important;
    }

    .qa-reports-page .qa-report-custom-dates {
        border-color: #d5e4f8 !important;
        border-radius: 10px !important;
        background: linear-gradient(110deg, #edf4ff, #fff) !important;
    }

    .qa-reports-page .qa-report-filter-submit,
    .qa-reports-page .qa-report-filter-reset {
        min-height: 37px !important;
        border-radius: 8px !important;
        font-size: 10px !important;
        font-weight: 400 !important;
        transition: background .16s ease, transform .16s ease !important;
    }

    .qa-reports-page .qa-report-filter-submit {
        border: 1px solid #315efb !important;
        background: linear-gradient(135deg, #3978f6, #2454d9) !important;
        color: #fff !important;
        box-shadow: 0 4px 11px rgba(49,94,251,.14) !important;
    }

    .qa-reports-page .qa-report-filter-reset {
        border: 1px solid #d8e3f2 !important;
        background: #fff !important;
        color: #526783 !important;
    }

    /* Reporting period summary card. */
    .qa-reports-page .qa-report-period-card {
        margin-bottom: 17px !important;
        padding: 15px 18px !important;
        border: 1px solid #dce7f7 !important;
        border-radius: 13px !important;
        background: linear-gradient(110deg, #eaf2ff 0%, #f7faff 52%, #fff 100%) !important;
        box-shadow: 0 4px 14px rgba(37,99,235,.035) !important;
    }

    .qa-reports-page .qa-report-period-label {
        color: #6e87aa !important;
        font-size: 8px !important;
        font-weight: 500 !important;
        letter-spacing: .08em !important;
    }

    .qa-reports-page .qa-report-period-name {
        margin-top: 4px !important;
        color: #173b75 !important;
        font-size: 16px !important;
        font-weight: 500 !important;
    }

    .qa-reports-page .qa-report-period-date {
        color: #7186a5 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    /* KPI cards: distinct accents, with RAG colours preserved. */
    .qa-reports-page .qa-summary-grid {
        gap: 12px !important;
        margin-bottom: 19px !important;
    }

    .qa-reports-page .qa-summary-card {
        position: relative !important;
        overflow: hidden !important;
        min-height: 102px !important;
        padding: 15px 16px !important;
        border: 1px solid #e0e8f4 !important;
        border-radius: 12px !important;
        background: linear-gradient(145deg, #fff 0%, #f8fbff 100%) !important;
        box-shadow: 0 4px 14px rgba(31,65,120,.045) !important;
    }

    .qa-reports-page .qa-summary-card::before {
        content: "" !important;
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        height: 3px !important;
        background: #3975f6 !important;
    }

    .qa-reports-page .qa-summary-card:nth-child(2)::before { background: #16a36a !important; }
    .qa-reports-page .qa-summary-card:nth-child(3)::before { background: #e6a23c !important; }
    .qa-reports-page .qa-summary-card:nth-child(4)::before { background: #e05252 !important; }
    .qa-reports-page .qa-summary-card:nth-child(5)::before { background: #8066d8 !important; }

    .qa-reports-page .qa-summary-label {
        color: #7186a5 !important;
        font-size: 8px !important;
        font-weight: 500 !important;
        letter-spacing: .07em !important;
    }

    .qa-reports-page .qa-summary-value {
        margin-top: 7px !important;
        color: #173b75 !important;
        font-size: 23px !important;
        font-weight: 500 !important;
        letter-spacing: -.02em !important;
    }

    .qa-reports-page .qa-summary-green .qa-summary-value { color: #16834f !important; }
    .qa-reports-page .qa-summary-amber .qa-summary-value { color: #b7791f !important; }
    .qa-reports-page .qa-summary-red .qa-summary-value { color: #d33c3c !important; }

    .qa-reports-page .qa-summary-meta {
        color: #8293aa !important;
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    /* Report heading and primary table. */
    .qa-reports-page .qa-reports-section-head {
        align-items: center !important;
        margin-bottom: 10px !important;
    }

    .qa-reports-page .qa-reports-section-title {
        color: #173b75 !important;
        font-size: 15px !important;
        font-weight: 500 !important;
    }

    .qa-reports-page .qa-reports-section-subtitle {
        color: #7d90ab !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .qa-reports-page .qa-report-table-wrap,
    .qa-reports-page .qa-individual-table-wrap {
        border: 1px solid #dce7f7 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 5px 15px rgba(37,99,235,.035) !important;
        overflow: hidden !important;
    }

    .qa-reports-page .qa-report-table th,
    .qa-reports-page .qa-individual-table th {
        padding: 11px 12px !important;
        border-bottom: 1px solid #dce7f7 !important;
        background: linear-gradient(110deg, #eaf2ff, #f5f8ff) !important;
        color: #55739b !important;
        font-size: 8px !important;
        font-weight: 500 !important;
        letter-spacing: .055em !important;
    }

    .qa-reports-page .qa-report-table td,
    .qa-reports-page .qa-individual-table td {
        padding: 11px 12px !important;
        border-bottom: 1px solid #edf2f8 !important;
        color: #405572 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .qa-reports-page .qa-report-table tbody tr:nth-child(even),
    .qa-reports-page .qa-individual-table tbody tr:nth-child(even) {
        background: #f8fbff !important;
    }

    .qa-reports-page .qa-report-table tbody tr:hover,
    .qa-reports-page .qa-individual-table tbody tr:hover {
        background: #edf4ff !important;
    }

    .qa-reports-page .qa-counsellor-name {
        color: #203c65 !important;
        font-weight: 500 !important;
    }

    .qa-reports-page .qa-counsellor-team {
        color: #8293aa !important;
        font-size: 9px !important;
    }

    .qa-reports-page .qa-count-badge {
        border: 1px solid #e0e8f3 !important;
        background: #f1f5fb !important;
        color: #526783 !important;
        font-weight: 400 !important;
    }

    .qa-reports-page .qa-count-green { border-color: #ccebd9 !important; background: #edf9f2 !important; color: #16834f !important; }
    .qa-reports-page .qa-count-amber { border-color: #f3e1bf !important; background: #fff8eb !important; color: #a96a13 !important; }
    .qa-reports-page .qa-count-red { border-color: #f2d3d3 !important; background: #fff1f1 !important; color: #c63c3c !important; }

    .qa-reports-page .qa-aqs-value {
        color: #173b75 !important;
        font-weight: 500 !important;
    }

    .qa-reports-page .qa-view-audits,
    .qa-reports-page .qa-audit-link {
        border-radius: 8px !important;
        color: #2458c6 !important;
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .qa-reports-page .qa-view-audits {
        min-height: 30px !important;
        border: 1px solid #cbdcf5 !important;
        background: #eff5ff !important;
    }

    .qa-reports-page .qa-view-audits:hover { background: #e2edff !important; }

    .qa-reports-page .qa-report-details-row td {
        background: #f3f7ff !important;
    }

    .qa-reports-page .qa-report-details {
        border-top: 1px solid #dce7f7 !important;
    }

    .qa-reports-page .qa-report-details-title {
        color: #38577f !important;
        font-weight: 500 !important;
    }

    .qa-reports-page .qa-status-badge {
        font-weight: 400 !important;
    }

    .qa-reports-page .qa-report-empty {
        min-height: 100px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 30px 18px !important;
        color: #7186a5 !important;
        font-size: 11px !important;
    }

    .qa-reports-page .qa-report-range-error {
        border-color: #f2d3d3 !important;
        background: #fff4f4 !important;
        font-weight: 400 !important;
    }

    @media (max-width: 900px) {
        .qa-reports-page .qa-reports-header { align-items: flex-start !important; }
        .qa-reports-page .qa-reports-header-actions { justify-content: flex-start !important; }
    }

    @media (max-width: 700px) {
        .qa-reports-page { padding: 7px 5px 25px !important; }
        .qa-reports-page .qa-reports-header {
            min-height: 0 !important;
            align-items: flex-start !important;
            flex-direction: column !important;
            gap: 14px !important;
            padding: 18px !important;
        }
        .qa-reports-page .qa-reports-header-actions {
            width: 100% !important;
            justify-content: flex-start !important;
            flex-wrap: wrap !important;
        }
        .qa-reports-page .qa-summary-grid { grid-template-columns: repeat(2, minmax(0,1fr)) !important; }
        .qa-reports-page .qa-report-period-card { align-items: flex-start !important; flex-direction: column !important; }
    }

    @media (max-width: 450px) {
        .qa-reports-page .qa-summary-grid { grid-template-columns: 1fr !important; }
        .qa-reports-page .qa-reports-header-actions .qa-report-button { white-space: normal !important; }
    }

</style>



<div class="qa-reports-page">



    {{-- =========================================================



         HEADER



    ========================================================== --}}



    <div class="qa-reports-header">



        <div>
<h1 class="qa-reports-title">



                QA Reports



            </h1>



            <p class="qa-reports-subtitle">



                Review consolidated counsellor performance across all QA audits in the selected reporting period.



            </p>



        </div>



        <div class="qa-reports-header-actions">



        <a



    href="{{ route(



        'qa.reports',



        array_merge(



            request()->query(),



            ['export' => 1]



        )



    ) }}"



    class="qa-report-button"



\>



    📥 Download Excel



</a>



            <a

                href="{{ ($isSuperAdmin ?? false) ? route('dashboard.super-admin') : route('qa.dashboard') }}"

                class="qa-report-button"

            >

                ← {{ ($isSuperAdmin ?? false) ? 'Super Admin Dashboard' : 'QA Dashboard' }}

            </a>



            @if(!($isSuperAdmin ?? false))

                <a

                    href="{{ route('qa.audit.history') }}"

                    class="qa-report-button"

                >

                    📋 Audit History

                </a>

            @endif



            <div class="qa-report-role-badge">

                <span class="qa-report-role-dot"></span>

                {{ ($isSuperAdmin ?? false) ? 'Super Admin' : 'QA' }}

            </div>



        </div>



    </div>



    {{-- =========================================================



         FILTERS



    ========================================================== --}}



    <section class="qa-report-filter-card">



        <form



            method="GET"



            action="{{ route('qa.reports') }}"



        >



            <div class="qa-report-filter-grid">



                {{-- Academic Year --}}



                <div class="qa-report-filter-field">



                    <label for="qa-report-academic-year">



                        Academic Year



                    </label>



                    <select



                        id="qa-report-academic-year"



                        name="academic_year"



                    >



                        @foreach($academicYears as $academicYear)



                            <option



                                value="{{ $academicYear->id }}"



                                data-start-date="{{ $academicYear->start_date }}"



                                data-end-date="{{ $academicYear->end_date }}"



                                @selected(



                                    (int) $selectedAcademicYearId ===



                                    (int) $academicYear->id



                                )



                            >



                                {{ $academicYear->name }}



                            </option>



                        @endforeach



                    </select>



                </div>



                {{-- Report Type --}}



                <div class="qa-report-filter-field">



                    <label for="qa-report-type">



                        Report Type



                    </label>



                    <select



                        id="qa-report-type"



                        name="report_type"



                    >



                        <option



                            value="weekly"



                            @selected($reportType === 'weekly')



                        >



                            Weekly Report



                        </option>



                        <option



                            value="15_day"



                            @selected($reportType === '15_day')



                        >



                            15-Day Report



                        </option>



                        <option



                            value="custom"



                            @selected($reportType === 'custom')



                        >



                            Custom Range



                        </option>



                    </select>



                </div>



                {{-- Custom Date Range --}}



                <div



                    id="qa-report-custom-dates"



                    class="qa-report-custom-dates {{ $reportType === 'custom' ? 'is-visible' : '' }}"



                >



                    <div class="qa-report-filter-field">



                        <label for="qa-report-start-date">Start Date</label>



                        <input



                            type="date"



                            id="qa-report-start-date"



                            name="start_date"



                            value="{{ $customStartInput ?? request('start_date', '') }}"



                            autocomplete="off"



                        >



                    </div>



                    <div class="qa-report-filter-field">



                        <label for="qa-report-end-date">End Date</label>



                        <input



                            type="date"



                            id="qa-report-end-date"



                            name="end_date"



                            value="{{ $customEndInput ?? request('end_date', '') }}"



                            autocomplete="off"



                        >



                    </div>



                    <div class="qa-report-custom-note">



                        Choose dates within the selected academic year. The same range will be used for the on-screen report and Excel download.



                    </div>



                </div>



                {{-- Team --}}



                <div class="qa-report-filter-field">



                    <label for="qa-report-team">



                        Team



                    </label>



                    <select



                        id="qa-report-team"



                        name="team"



                    >



                        <option value="">



                            All Teams



                        </option>



                        @foreach($teams as $team)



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



                </div>



                {{-- Counsellor --}}



                <div class="qa-report-filter-field">



                    <label for="qa-report-counsellor">



                        Counsellor



                    </label>



                    <select



    id="qa-report-counsellor"



    name="counsellor"



\>



    <option value="">



        All Counsellors



    </option>



    @foreach($filterCounsellors as $counsellor)



        <option



            value="{{ $counsellor->id }}"



            data-team-id="{{ $counsellor->team_id }}"



            @selected(



                (string) $selectedCounsellorId ===



                (string) $counsellor->id



            )



        >



            {{ $counsellor->name }}



        </option>



    @endforeach



</select>



                </div>



            </div>



            <div class="qa-report-filter-actions">



                <a



                    href="{{ route('qa.reports') }}"



                    class="qa-report-filter-reset"



                >



                    Reset



                </a>



                <button



                    type="submit"



                    class="qa-report-filter-submit"



                >



                    Apply Filters



                </button>



            </div>



        </form>



    </section>



    {{-- =========================================================



         REPORT PERIOD



    ========================================================== --}}



    <section class="qa-report-period-card">



        <div>



            <div class="qa-report-period-label">



                Reporting Period



            </div>



            <div class="qa-report-period-name">



                {{ $reportLabel }}



            </div>



            <div class="qa-report-period-date">



    @if($reportType === 'custom' && !empty($customRangeMessage))



        <div class="qa-report-range-error">



            {{ $customRangeMessage }}



        </div>



    @elseif($reportPeriodActive)



        {{ $periodStart->format('d M Y') }}



        →



        {{ $periodEnd->format('d M Y') }}



    @else



        Report period has not started yet.



        Academic year begins



        {{ $periodStart->format('d M Y') }}.



    @endif



</div>



        </div>



        <div class="qa-report-period-date">



            Academic Year:



            <strong>



                {{ $academicYears->firstWhere(



                    'id',



                    (int) $selectedAcademicYearId



                )?->name ?? '—' }}



            </strong>



        </div>



    </section>



    {{-- =========================================================



         SUMMARY



    ========================================================== --}}



    <div class="qa-summary-grid">



        <div class="qa-summary-card">



            <div class="qa-summary-label">



                Total Audits



            </div>



            <div class="qa-summary-value">



                {{ $totalAudits }}



            </div>



            <div class="qa-summary-meta">



                All audits in period



            </div>



        </div>



        <div class="qa-summary-card qa-summary-green">



            <div class="qa-summary-label">



                Green



            </div>



            <div class="qa-summary-value">



                {{ $greenAudits }}



            </div>



            <div class="qa-summary-meta">



                AQS = 100%



            </div>



        </div>



        <div class="qa-summary-card qa-summary-amber">



            <div class="qa-summary-label">



                Amber



            </div>



            <div class="qa-summary-value">



                {{ $amberAudits }}



            </div>



            <div class="qa-summary-meta">



                AQS 88–99%



            </div>



        </div>



        <div class="qa-summary-card qa-summary-red">



            <div class="qa-summary-label">



                Red



            </div>



            <div class="qa-summary-value">



                {{ $redAudits }}



            </div>



            <div class="qa-summary-meta">



                AQS below 88%



            </div>



        </div>



        <div class="qa-summary-card">



            <div class="qa-summary-label">



                Average AQS



            </div>



            <div class="qa-summary-value">



                {{ $overallAverageAqs !== null



                    ? $overallAverageAqs . '%'



                    : '—' }}



            </div>



            <div class="qa-summary-meta">



                Across all audits



            </div>



        </div>



    </div>



    {{-- =========================================================



         COUNSELLOR REPORT



    ========================================================== --}}



    <section class="qa-reports-section">



        <div class="qa-reports-section-head">



            <div>



                <h2 class="qa-reports-section-title">



                    Counsellor Report



                </h2>



                <p class="qa-reports-section-subtitle">



                    Counsellors with multiple audits are consolidated here. Individual audits remain available underneath each counsellor.



                </p>



            </div>



        </div>



        @if($reports->isEmpty())



            <div class="qa-report-table-wrap">



                <div class="qa-report-empty">



                    No QA audits were found for the selected reporting period and filters.



                </div>



            </div>



        @else



            <div class="qa-report-table-wrap">



                <table class="qa-report-table">



                    <thead>



                        <tr>



                            <th>Counsellor</th>



                            <th>Audits</th>



                            <th>Green</th>



                            <th>Amber</th>



                            <th>Red</th>



                            <th>Average AQS</th>



                            <th>Details</th>



                        </tr>



                    </thead>



                    <tbody>



                        @foreach($reports as $report)



                            <tr>



                                <td>



                                    <div class="qa-counsellor-name">



                                        {{ $report['counsellor_name'] }}



                                    </div>



                                    <div class="qa-counsellor-team">



                                        {{ $report['team_name'] }}



                                    </div>



                                </td>



                                <td>



                                    <span class="qa-count-badge">



                                        {{ $report['total_audits'] }}



                                    </span>



                                </td>



                                <td>



                                    <span class="qa-count-badge qa-count-green">



                                        {{ $report['green_count'] }}



                                    </span>



                                </td>



                                <td>



                                    <span class="qa-count-badge qa-count-amber">



                                        {{ $report['amber_count'] }}



                                    </span>



                                </td>



                                <td>



                                    <span class="qa-count-badge qa-count-red">



                                        {{ $report['red_count'] }}



                                    </span>



                                </td>



                                <td>



                                    <span class="qa-aqs-value">



                                        {{ $report['average_aqs'] !== null



                                            ? $report['average_aqs'] . '%'



                                            : '—' }}



                                    </span>



                                </td>



                                <td>



                                    <button



                                        type="button"



                                        class="qa-view-audits"



                                        aria-expanded="false"



                                        aria-controls="qa-details-{{ $report['counsellor_id'] }}"



                                        data-qa-audits-toggle



                                    >



                                        View Audits



                                    </button>



                                </td>



                            </tr>



                            <tr



                                class="qa-report-details-row"



                                id="qa-details-{{ $report['counsellor_id'] }}"



                                hidden



                            >



                                <td colspan="7">



                                    <div class="qa-report-details">



                                        <div class="qa-report-details-head">



                                            <div class="qa-report-details-title">



                                                Individual Audit Records



                                            </div>



                                            <div class="qa-report-detail-count">



                                                {{ $report['audits']->count() }}



                                                audit(s)



                                            </div>



                                        </div>



                                        <div class="qa-individual-table-wrap">



                                            <table class="qa-individual-table">



                                                <thead>



                                                    <tr>



                                                        <th>Date</th>



                                                        <th>Audit Type</th>



                                                        <th>QA</th>



                                                        <th>Student / Lead Phone Number</th>



                                                        <th>AQS</th>



                                                        <th>Status</th>



                                                        <th>Result</th>



                                                    </tr>



                                                </thead>



                                                <tbody>



                                                    @foreach($report['audits'] as $audit)



                                                        <tr>



                                                            <td>



                                                                {{ $audit->audited_at



                                                                    ? \Carbon\Carbon::parse(



                                                                        $audit->audited_at



                                                                    )->format('d M Y, h:i A')



                                                                    : '—' }}



                                                            </td>



                                                            <td>



                                                                {{ ucfirst(



                                                                    str_replace(



                                                                        '_',



                                                                        ' ',



                                                                        $audit->audit_type



                                                                    )



                                                                ) }}



                                                            </td>



                                                            <td>



                                                                {{ $audit->qa_name ?? '—' }}



                                                            </td>



                                                            <td>



                                                                {{ $audit->phone_number ?? '—' }}



                                                            </td>



                                                            <td>



                                                                {{ $audit->aqs_percentage !== null



                                                                    ? $audit->aqs_percentage . '%'



                                                                    : '—' }}



                                                            </td>



                                                            <td>



                                                                <span



                                                                    class="



                                                                        qa-status-badge



                                                                        qa-status-{{ strtolower(



                                                                            (string) $audit->qa_status



                                                                        ) }}



                                                                    "



                                                                >



                                                                    {{ ucfirst(



                                                                        (string) $audit->qa_status



                                                                    ) }}



                                                                </span>



                                                            </td>



                                                            <td>



                                                                <a



                                                                    href="{{ route(



                                                                        'qa.audit.result',



                                                                        $audit->id



                                                                    ) }}"



                                                                    class="qa-audit-link"



                                                                >



                                                                    View Result



                                                                </a>



                                                            </td>



                                                        </tr>



                                                    @endforeach



                                                </tbody>



                                            </table>



                                        </div>



                                    </div>



                                </td>



                            </tr>



                        @endforeach



                    </tbody>



                </table>



            </div>



        @endif



    </section>



</div>



<script>



document.addEventListener('DOMContentLoaded', function () {



    const reportTypeSelect = document.getElementById('qa-report-type');



    const customDates = document.getElementById('qa-report-custom-dates');



    const academicYearSelect = document.getElementById('qa-report-academic-year');



    const startDateInput = document.getElementById('qa-report-start-date');



    const endDateInput = document.getElementById('qa-report-end-date');



    if (!reportTypeSelect || !customDates || !startDateInput || !endDateInput) {



        return;



    }



    function updateCustomDateControls() {



        const isCustom = reportTypeSelect.value === 'custom';



        customDates.classList.toggle('is-visible', isCustom);



        startDateInput.required = isCustom;



        endDateInput.required = isCustom;



        // Keep the date picker aligned with the selected academic year.



        const selectedYear = academicYearSelect



            ? academicYearSelect.options[academicYearSelect.selectedIndex]



            : null;



        const academicStart = selectedYear ? selectedYear.dataset.startDate : '';



        const academicEnd = selectedYear ? selectedYear.dataset.endDate : '';



        startDateInput.min = academicStart || '';



        startDateInput.max = academicEnd || '';



        endDateInput.min = academicStart || '';



        endDateInput.max = academicEnd || '';



        if (startDateInput.value) {



            endDateInput.min = startDateInput.value > academicStart



                ? startDateInput.value



                : (academicStart || startDateInput.value);



        }



        if (endDateInput.value) {



            startDateInput.max = endDateInput.value < academicEnd



                ? endDateInput.value



                : (academicEnd || endDateInput.value);



        }



    }



    reportTypeSelect.addEventListener('change', updateCustomDateControls);



    if (academicYearSelect) {



        academicYearSelect.addEventListener('change', updateCustomDateControls);



    }



    startDateInput.addEventListener('change', updateCustomDateControls);



    endDateInput.addEventListener('change', updateCustomDateControls);



    updateCustomDateControls();



});



</script>



<script>



document.addEventListener('DOMContentLoaded', function () {



    document.querySelectorAll('[data-qa-audits-toggle]').forEach(function (button) {



        button.addEventListener('click', function () {



            const targetId = button.getAttribute('aria-controls');



            const detailsRow = targetId ? document.getElementById(targetId) : null;



            if (!detailsRow) {



                return;



            }



            const isExpanded = button.getAttribute('aria-expanded') === 'true';



            detailsRow.hidden = isExpanded;



            button.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');



            button.textContent = isExpanded ? 'View Audits' : 'Hide Audits';



            if (!isExpanded) {



                detailsRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });



            }



        });



    });



});



</script>



<script>



document.addEventListener('DOMContentLoaded', function () {



    const teamSelect =



        document.getElementById('qa-report-team');



    const counsellorSelect =



        document.getElementById('qa-report-counsellor');



    if (!teamSelect || !counsellorSelect) {



        return;



    }



    /*



    |--------------------------------------------------------------------------



    | SAVE ORIGINAL COUNSELLOR OPTIONS



    |--------------------------------------------------------------------------



    */



    const allCounsellors = Array.from(



        counsellorSelect.options



    )



        .filter(function (option) {



            return option.value !== '';



        })



        .map(function (option) {



            return {



                value: option.value,



                text: option.textContent.trim(),



                teamId: option.dataset.teamId



            };



        });



    /*



    |--------------------------------------------------------------------------



    | APPLY TEAM FILTER



    |--------------------------------------------------------------------------



    */



    function updateCounsellors() {



        const selectedTeamId =



            teamSelect.value;



        const previousCounsellor =



            counsellorSelect.value;



        /*



        |--------------------------------------------------------------------------



        | CLEAR EXISTING OPTIONS



        |--------------------------------------------------------------------------



        */



        counsellorSelect.innerHTML = '';



        /*



        |--------------------------------------------------------------------------



        | ALL COUNSELLORS OPTION



        |--------------------------------------------------------------------------



        */



        const allOption =



            new Option(



                'All Counsellors',



                ''



            );



        counsellorSelect.appendChild(



            allOption



        );



        /*



        |--------------------------------------------------------------------------



        | ADD MATCHING COUNSELLORS



        |--------------------------------------------------------------------------



        */



        allCounsellors.forEach(function (counsellor) {



            if (



                ! selectedTeamId ||



                counsellor.teamId === selectedTeamId



            ) {



                const option =



                    new Option(



                        counsellor.text,



                        counsellor.value



                    );



                option.dataset.teamId =



                    counsellor.teamId;



                counsellorSelect.appendChild(



                    option



                );



            }



        });



        /*



        |--------------------------------------------------------------------------



        | KEEP PREVIOUS COUNSELLOR ONLY IF STILL VALID



        |--------------------------------------------------------------------------



        */



        const matchingOption =



            Array.from(



                counsellorSelect.options



            ).find(function (option) {



                return option.value ===



                    previousCounsellor;



            });



        if (matchingOption) {



            counsellorSelect.value =



                previousCounsellor;



        } else {



            counsellorSelect.value = '';



        }



    }



    /*



    |--------------------------------------------------------------------------



    | INITIAL LOAD



    |--------------------------------------------------------------------------



    */



    updateCounsellors();



    /*



    |--------------------------------------------------------------------------



    | TEAM CHANGE



    |--------------------------------------------------------------------------



    */



    teamSelect.addEventListener(



        'change',



        function () {



            updateCounsellors();



        }



    );



});



</script>



@endsection