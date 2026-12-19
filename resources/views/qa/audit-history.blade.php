@extends('layouts.app')



@section('title', 'QA Audit History')



@section('content')



<style>

    .qa-history-page {

        max-width: 1280px;

        margin: 0 auto;

    }



    .qa-history-header {

        display: flex;

        justify-content: space-between;

        align-items: flex-start;

        gap: 20px;

        margin-bottom: 20px;

    }



    .qa-history-kicker {

        color: #64748b;

        font-size: 10px;

        font-weight: 750;

        letter-spacing: 1px;

        text-transform: uppercase;

        margin-bottom: 7px;

    }



    .qa-history-title {

        margin: 0;

        color: #0f172a;

        font-size: 27px;

        font-weight: 750;

        line-height: 1.2;

    }



    .qa-history-subtitle {

        margin: 7px 0 0;

        color: #64748b;

        font-size: 13px;

    }



    .qa-history-back {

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



    .qa-history-back:hover {

        background: #f8fafc;

    }



    .qa-history-card {

        border: 1px solid #e5e7eb;

        border-radius: 14px;

        background: #ffffff;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

        overflow: hidden;

    }



    .qa-history-filter-head {

        padding: 16px 18px;

        border-bottom: 1px solid #eef2f7;

    }



    .qa-history-filter-title {

        margin: 0;

        color: #0f172a;

        font-size: 14px;

        font-weight: 750;

    }



    .qa-history-filter-text {

        margin-top: 4px;

        color: #94a3b8;

        font-size: 10px;

    }



    .qa-history-filters {

        display: grid;

        grid-template-columns:

            minmax(150px, 1fr)

            minmax(140px, 1fr)

            minmax(140px, 1fr)

            minmax(150px, 1fr)

            minmax(130px, 1fr)

            minmax(130px, 1fr);

        gap: 10px;

        padding: 15px;

        background: #f8fafc;

        border-bottom: 1px solid #eef2f7;

    }



    .qa-history-field label {

        display: block;

        margin-bottom: 6px;

        color: #64748b;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .6px;

        text-transform: uppercase;

    }



    .qa-history-field select,

    .qa-history-field input {

        width: 100%;

        min-height: 38px;

        padding: 8px 10px;

        border: 1px solid #dfe5ec;

        border-radius: 8px;

        background: #ffffff;

        color: #0f172a;

        font-family: inherit;

        font-size: 10px;

        outline: none;

        box-sizing: border-box;

    }



    .qa-history-field select:focus,

    .qa-history-field input:focus {

        border-color: #93c5fd;

        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);

    }



    .qa-history-custom-dates {

        display: none;

        grid-column: 1 / -1;

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 10px;

        padding-top: 2px;

    }



    .qa-history-filter-actions {

        display: flex;

        align-items: center;

        gap: 8px;

        grid-column: 1 / -1;

        padding-top: 2px;

    }



    .qa-history-apply,

    .qa-history-reset {

        min-height: 36px;

        padding: 0 13px;

        border-radius: 8px;

        font-family: inherit;

        font-size: 10px;

        font-weight: 750;

        text-decoration: none;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        cursor: pointer;

    }



    .qa-history-apply {

        border: 1px solid #2563eb;

        background: #2563eb;

        color: #ffffff;

    }



    .qa-history-reset {

        border: 1px solid #dbe3ec;

        background: #ffffff;

        color: #334155;

    }



    .qa-history-meta {

        display: flex;

        justify-content: space-between;

        align-items: center;

        gap: 15px;

        padding: 13px 16px;

        border-bottom: 1px solid #eef2f7;

        background: #ffffff;

    }



    .qa-history-count {

        color: #64748b;

        font-size: 10px;

    }



    .qa-history-count strong {

        color: #0f172a;

    }



    .qa-history-table-wrap {

        width: 100%;

        overflow-x: auto;

    }



    .qa-history-table {

        width: 100%;

        border-collapse: collapse;

        min-width: 1050px;

    }



    .qa-history-table th {

        padding: 11px 12px;

        border-bottom: 1px solid #e5e7eb;

        background: #f8fafc;

        color: #64748b;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .55px;

        text-transform: uppercase;

        text-align: left;

        white-space: nowrap;

    }



    .qa-history-table td {

        padding: 12px;

        border-bottom: 1px solid #eef2f7;

        color: #334155;

        font-size: 10px;

        vertical-align: middle;

    }



    .qa-history-table tbody tr:hover {

        background: #fbfdff;

    }



    .qa-history-primary {

        color: #0f172a;

        font-size: 10px;

        font-weight: 750;

    }



    .qa-history-secondary {

        margin-top: 3px;

        color: #94a3b8;

        font-size: 8px;

    }



    .qa-history-phone {

        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;

        font-size: 9px;

        color: #475569;

        white-space: nowrap;

    }



    .qa-history-type {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 24px;

        padding: 0 8px;

        border: 1px solid #dbe7ff;

        border-radius: 999px;

        background: #f7faff;

        color: #2563eb;

        font-size: 8px;

        font-weight: 750;

        text-transform: uppercase;

    }



    .qa-history-aqs {

        color: #0f172a;

        font-size: 11px;

        font-weight: 800;

    }



    .qa-history-status {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 24px;

        padding: 0 8px;

        border-radius: 999px;

        font-size: 8px;

        font-weight: 800;

        text-transform: uppercase;

    }



    .qa-history-green {

        border: 1px solid #bbf7d0;

        background: #f0fdf4;

        color: #15803d;

    }



    .qa-history-amber {

        border: 1px solid #fde68a;

        background: #fffbeb;

        color: #b45309;

    }



    .qa-history-red {

        border: 1px solid #fecaca;

        background: #fef2f2;

        color: #b91c1c;

    }



    .qa-history-action {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-height: 31px;

        padding: 0 10px;

        border: 1px solid #2563eb;

        border-radius: 8px;

        background: #eff6ff;

        color: #1d4ed8;

        font-size: 9px;

        font-weight: 750;

        text-decoration: none;

        white-space: nowrap;

    }



    .qa-history-action:hover {

        background: #dbeafe;

    }



    .qa-history-empty {

        padding: 45px 20px;

        text-align: center;

    }



    .qa-history-empty-icon {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        width: 42px;

        height: 42px;

        border-radius: 12px;

        background: #eff6ff;

        color: #2563eb;

        font-size: 10px;

        font-weight: 800;

    }



    .qa-history-empty-title {

        margin-top: 12px;

        color: #0f172a;

        font-size: 13px;

        font-weight: 750;

    }



    .qa-history-empty-text {

        margin-top: 5px;

        color: #94a3b8;

        font-size: 10px;

    }



    .qa-history-pagination {

        padding: 14px 16px;

        border-top: 1px solid #eef2f7;

    }



    .qa-history-pagination nav {

        display: flex;

        justify-content: center;

    }



    .qa-history-pagination svg {

        width: 14px;

        height: 14px;

    }



    .qa-history-pagination p {

        margin: 0;

        color: #64748b;

        font-size: 10px;

    }



    @media (max-width: 1100px) {

        .qa-history-filters {

            grid-template-columns:

                repeat(3, minmax(0, 1fr));

        }

    }



    @media (max-width: 700px) {

        .qa-history-header {

            flex-direction: column;

        }



        .qa-history-filters {

            grid-template-columns: 1fr;

        }



        .qa-history-custom-dates {

            grid-template-columns: 1fr;

        }

    }



    /* =========================================================
       QA AUDIT HISTORY — MAIN DASHBOARD VISUAL THEME
       Visual-only overrides. Existing filters, routes, data,
       export, result links and JavaScript remain unchanged.
       ========================================================= */

    .qa-history-page {
        width: 100%;
        max-width: 1600px;
        margin: 0 auto;
        padding: 10px 10px 34px;
        color: #172b49;
        font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
        font-size: 12px;
        line-height: 1.45;
    }

    /* Main dashboard navy-to-blue banner. */
    .qa-history-page .qa-history-header {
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
        border: 1px solid #294d80;
        border-radius: 15px;
        background: linear-gradient(110deg, #172b4d 0%, #244a82 56%, #315efb 100%);
        box-shadow: 0 9px 24px rgba(23, 45, 80, .13);
    }

    .qa-history-page .qa-history-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        top: -132px;
        right: 10%;
        width: 245px;
        height: 245px;
        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 50%;
        box-shadow: 0 0 0 23px rgba(255,255,255,.035),
                    0 0 0 48px rgba(255,255,255,.022);
        pointer-events: none;
    }

    .qa-history-page .qa-history-kicker {
        display: none !important;
    }

    .qa-history-page .qa-history-title {
        position: relative;
        z-index: 1;
        margin: 0;
        color: #ffffff;
        font-size: clamp(24px, 2.1vw, 29px);
        font-weight: 500;
        letter-spacing: -.025em;
        line-height: 1.2;
    }

    .qa-history-page .qa-history-subtitle {
        position: relative;
        z-index: 1;
        margin: 7px 0 0;
        color: #dce8fa;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
    }

    .qa-history-page .qa-history-back {
        position: relative;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 0 13px;
        border: 1px solid rgba(255,255,255,.32);
        border-radius: 9px;
        background: rgba(255,255,255,.12);
        color: #ffffff;
        font-size: 10px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
        transition: background .16s ease, border-color .16s ease;
    }

    .qa-history-page .qa-history-back:hover {
        border-color: rgba(255,255,255,.52);
        background: rgba(255,255,255,.20);
        color: #ffffff;
    }

    /* Filter panel and soft blue-to-white treatment. */
    .qa-history-page .qa-history-card {
        overflow: hidden;
        border: 1px solid #dce7f7;
        border-radius: 14px;
        background: #ffffff;
        box-shadow: 0 7px 20px rgba(30, 64, 120, .055);
    }

    .qa-history-page .qa-history-filter-head {
        padding: 15px 18px;
        border-bottom: 1px solid #e1ebfa;
        background: linear-gradient(110deg, #edf4ff 0%, #f8fbff 55%, #ffffff 100%);
    }

    .qa-history-page .qa-history-filter-title {
        margin: 0;
        color: #1b3d70;
        font-size: 14px;
        font-weight: 550;
    }

    .qa-history-page .qa-history-filter-text {
        margin-top: 4px;
        color: #8193ad;
        font-size: 10px;
        font-weight: 400;
    }

    .qa-history-page .qa-history-filters {
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 11px;
        padding: 15px 16px;
        border-bottom: 1px solid #e2ebf8;
        background: linear-gradient(110deg, #f1f6ff 0%, #f8fbff 52%, #ffffff 100%);
    }

    .qa-history-page .qa-history-field label {
        margin-bottom: 5px;
        color: #627b9e;
        font-size: 8px;
        font-weight: 550;
        letter-spacing: .065em;
    }

    .qa-history-page .qa-history-field select,
    .qa-history-page .qa-history-field input {
        min-height: 39px;
        padding: 8px 10px;
        border: 1px solid #d5e2f4;
        border-radius: 8px;
        background: #ffffff;
        color: #263b59;
        font-family: inherit;
        font-size: 10px;
        font-weight: 400;
        transition: border-color .16s ease, box-shadow .16s ease;
    }

    .qa-history-page .qa-history-field select:hover,
    .qa-history-page .qa-history-field input:hover {
        border-color: #a9c2e8;
    }

    .qa-history-page .qa-history-field select:focus,
    .qa-history-page .qa-history-field input:focus {
        border-color: #6f9cf5;
        outline: none;
        box-shadow: 0 0 0 3px rgba(49, 94, 251, .11);
    }

    .qa-history-page .qa-history-custom-dates {
        gap: 11px;
        padding-top: 10px;
        border-top: 1px solid #e2ebf8;
    }

    .qa-history-page .qa-history-filter-actions {
        gap: 8px;
        padding-top: 2px;
    }

    .qa-history-page .qa-history-apply,
    .qa-history-page .qa-history-reset {
        min-height: 36px;
        padding: 0 13px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 500;
        transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
    }

    .qa-history-page .qa-history-apply {
        border: 1px solid #315efb;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .14);
    }

    .qa-history-page .qa-history-apply:hover {
        background: linear-gradient(135deg, #2563eb, #173fae);
    }

    .qa-history-page .qa-history-reset {
        border: 1px solid #d8e4f3;
        background: #ffffff;
        color: #526985;
    }

    .qa-history-page .qa-history-reset:hover {
        background: #f2f7ff;
        color: #244a82;
    }

    /* Results summary and export action. */
    .qa-history-page .qa-history-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        border-bottom: 1px solid #e5edf8;
        background: #ffffff;
    }

    .qa-history-page .qa-history-count {
        color: #7185a1;
        font-size: 10px;
        font-weight: 400;
    }

    .qa-history-page .qa-history-count strong {
        color: #244a82;
        font-weight: 550;
    }

    .qa-history-page .qa-history-meta > a {
        min-height: 36px !important;
        padding: 0 13px !important;
        border: 1px solid #c8d9f3 !important;
        border-radius: 8px !important;
        background: #edf4ff !important;
        color: #2458c6 !important;
        font-size: 10px !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        transition: background .15s ease, border-color .15s ease;
    }

    .qa-history-page .qa-history-meta > a:hover {
        border-color: #9ebced !important;
        background: #e1edff !important;
    }

    /* Audit history table. */
    .qa-history-page .qa-history-table-wrap {
        width: 100%;
        overflow-x: auto;
        background: #ffffff;
    }

    .qa-history-page .qa-history-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: separate;
        border-spacing: 0;
        color: #405572;
        font-size: 10px;
    }

    .qa-history-page .qa-history-table th {
        padding: 11px 12px;
        border-bottom: 1px solid #dce7f7;
        background: linear-gradient(110deg, #eaf2ff 0%, #f4f8ff 100%);
        color: #5d7597;
        font-size: 8px;
        font-weight: 550;
        letter-spacing: .06em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .qa-history-page .qa-history-table td {
        padding: 12px;
        border-bottom: 1px solid #edf2f8;
        color: #405572;
        font-size: 10px;
        font-weight: 400;
        vertical-align: middle;
    }

    .qa-history-page .qa-history-table tbody tr:nth-child(even) {
        background: #f8fbff;
    }

    .qa-history-page .qa-history-table tbody tr:hover {
        background: #edf4ff;
    }

    .qa-history-page .qa-history-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .qa-history-page .qa-history-primary {
        color: #203b60;
        font-size: 10px;
        font-weight: 550;
    }

    .qa-history-page .qa-history-secondary {
        margin-top: 3px;
        color: #8799b1;
        font-size: 8px;
        font-weight: 400;
    }

    .qa-history-page .qa-history-phone {
        color: #5d718d;
        font-size: 9px;
        font-weight: 400;
    }

    .qa-history-page .qa-history-type {
        border: 1px solid #d7e5fa;
        background: #f0f6ff;
        color: #315db5;
        font-size: 8px;
        font-weight: 500;
    }

    .qa-history-page .qa-history-aqs {
        color: #203b60;
        font-size: 10px;
        font-weight: 550;
    }

    .qa-history-page .qa-history-status {
        min-height: 23px;
        padding: 0 8px;
        font-size: 8px;
        font-weight: 500;
    }

    .qa-history-page .qa-history-green {
        border: 1px solid #c8ecd8;
        background: #effaf4;
        color: #16734d;
    }

    .qa-history-page .qa-history-amber {
        border: 1px solid #f3e2bb;
        background: #fff8e9;
        color: #9b6815;
    }

    .qa-history-page .qa-history-red {
        border: 1px solid #f2d1d1;
        background: #fff2f2;
        color: #b53b3b;
    }

    .qa-history-page .qa-history-action {
        min-height: 30px;
        padding: 0 10px;
        border: 1px solid #c5d9fb;
        border-radius: 8px;
        background: #eff5ff;
        color: #2458c6;
        font-size: 9px;
        font-weight: 500;
        transition: background .15s ease, border-color .15s ease;
    }

    .qa-history-page .qa-history-action:hover {
        border-color: #9ebced;
        background: #e1edff;
        color: #173f9d;
    }

    .qa-history-page .qa-history-empty {
        min-height: 180px;
        padding: 42px 20px;
        text-align: center;
        background: #ffffff;
    }

    .qa-history-page .qa-history-empty-icon {
        width: 42px;
        height: 42px;
        border: 1px solid #d9e7fb;
        border-radius: 12px;
        background: #edf4ff;
        color: #315efb;
        font-size: 10px;
        font-weight: 500;
    }

    .qa-history-page .qa-history-empty-title {
        margin-top: 12px;
        color: #244269;
        font-size: 13px;
        font-weight: 550;
    }

    .qa-history-page .qa-history-empty-text {
        margin-top: 5px;
        color: #8799b1;
        font-size: 10px;
        font-weight: 400;
    }

    .qa-history-page .qa-history-pagination {
        padding: 13px 16px;
        border-top: 1px solid #e5edf8;
        background: #fbfdff;
    }

    .qa-history-page .qa-history-pagination nav {
        display: flex;
        justify-content: center;
    }

    .qa-history-page .qa-history-pagination a,
    .qa-history-page .qa-history-pagination span[aria-current="page"] span {
        border-color: #d7e5f8 !important;
        color: #315db5 !important;
    }

    @media (max-width: 1100px) {
        .qa-history-page .qa-history-filters {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .qa-history-page {
            padding: 7px 5px 25px;
        }

        .qa-history-page .qa-history-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 13px;
            padding: 18px;
        }

        .qa-history-page .qa-history-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .qa-history-page .qa-history-custom-dates {
            grid-template-columns: 1fr;
        }

        .qa-history-page .qa-history-meta {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 430px) {
        .qa-history-page .qa-history-filters {
            grid-template-columns: 1fr;
        }

        .qa-history-page .qa-history-filter-actions {
            flex-wrap: wrap;
        }
    }

</style>





<div class="qa-history-page">



    {{-- =========================================================

         HEADER

    ========================================================== --}}



    <div class="qa-history-header">



        <div>



            <div class="qa-history-kicker">

                Quality Assurance

            </div>



            <h1 class="qa-history-title">

                QA Audit History

            </h1>



            <p class="qa-history-subtitle">

                View every completed QA audit and open its detailed result.

            </p>



        </div>



        <a

            href="{{ route('qa.dashboard') }}"

            class="qa-history-back"

        >

            ← Back to QA Dashboard

        </a>



    </div>





    {{-- =========================================================

         MAIN CARD

    ========================================================== --}}



    <section class="qa-history-card">



        <div class="qa-history-filter-head">



            <h2 class="qa-history-filter-title">

                Audit History Filters

            </h2>



            <div class="qa-history-filter-text">

                Filter the audit records by period, team, counsellor,

                audit type and AQS status.

            </div>



        </div>





        {{-- =====================================================

             FILTER FORM

        ====================================================== --}}



        <form

            method="GET"

            action="{{ route('qa.audit.history') }}"

            class="qa-history-filters"

            id="qa-history-filter-form"

        >



            {{-- Academic Year --}}



            <div class="qa-history-field">



                <label for="academic_year">

                    Academic Year

                </label>



                <select

                    id="academic_year"

                    name="academic_year"

                >



                    @foreach($academicYears as $year)



                        <option

                            value="{{ $year->id }}"

                            {{ (int) $selectedAcademicYearId === (int) $year->id ? 'selected' : '' }}

                        >

                            {{ $year->name }}

                        </option>



                    @endforeach



                </select>



            </div>





            {{-- Period --}}



            <div class="qa-history-field">



                <label for="period">

                    Period

                </label>



                <select

                    id="period"

                    name="period"

                >



                    <option

                        value="this_week"

                        {{ $selectedPeriod === 'this_week' ? 'selected' : '' }}

                    >

                        This Week

                    </option>



                    <option

                        value="last_7_days"

                        {{ $selectedPeriod === 'last_7_days' ? 'selected' : '' }}

                    >

                        Last 7 Days

                    </option>



                    <option

                        value="current_15_days"

                        {{ $selectedPeriod === 'current_15_days' ? 'selected' : '' }}

                    >

                        Current 15 Days

                    </option>



                    <option

                        value="custom"

                        {{ $selectedPeriod === 'custom' ? 'selected' : '' }}

                    >

                        Custom Range

                    </option>



                </select>



            </div>





            {{-- Team --}}



            <div class="qa-history-field">



                <label for="team">

                    Team

                </label>



                <select

                    id="team"

                    name="team"

                >



                    <option value="">

                        All Teams

                    </option>



                    @foreach($teams as $team)



                        <option

                            value="{{ $team->id }}"

                            {{ (string) $selectedTeamId === (string) $team->id ? 'selected' : '' }}

                        >

                            {{ $team->name }}

                        </option>



                    @endforeach



                </select>



            </div>





            {{-- Counsellor --}}



            <div class="qa-history-field">



                <label for="counsellor">

                    Counsellor

                </label>



                <select

                    id="counsellor"

                    name="counsellor"

                >



                    <option value="">

                        All Counsellors

                    </option>



                    @foreach($filterCounsellors as $counsellor)



                        <option

                            value="{{ $counsellor->id }}"

                            data-team-id="{{ $counsellor->team_id }}"

                            {{ (string) $selectedCounsellorId === (string) $counsellor->id ? 'selected' : '' }}

                        >

                            {{ $counsellor->name }}

                        </option>



                    @endforeach



                </select>



            </div>





            {{-- Audit Type --}}



            <div class="qa-history-field">



                <label for="audit_type">

                    Audit Type

                </label>



                <select

                    id="audit_type"

                    name="audit_type"

                >



                    <option

                        value="all"

                        {{ $selectedAuditType === 'all' ? 'selected' : '' }}

                    >

                        All

                    </option>



                    <option

                        value="regular"

                        {{ $selectedAuditType === 'regular' ? 'selected' : '' }}

                    >

                        Regular

                    </option>



                    <option

                        value="live"

                        {{ $selectedAuditType === 'live' ? 'selected' : '' }}

                    >

                        Live

                    </option>

                    <option
                        value="extra"
                        {{ $selectedAuditType === 'extra' ? 'selected' : '' }}
                    >
                        Extra
                    </option>



                </select>



            </div>





            {{-- AQS Status --}}



            <div class="qa-history-field">



                <label for="aqs_status">

                    AQS Status

                </label>



                <select

                    id="aqs_status"

                    name="aqs_status"

                >



                    <option

                        value="all"

                        {{ $selectedAqsStatus === 'all' ? 'selected' : '' }}

                    >

                        All

                    </option>



                    <option

                        value="green"

                        {{ $selectedAqsStatus === 'green' ? 'selected' : '' }}

                    >

                        Green

                    </option>



                    <option

                        value="amber"

                        {{ $selectedAqsStatus === 'amber' ? 'selected' : '' }}

                    >

                        Amber

                    </option>



                    <option

                        value="red"

                        {{ $selectedAqsStatus === 'red' ? 'selected' : '' }}

                    >

                        Red

                    </option>



                </select>



            </div>





            {{-- Custom Dates --}}



            <div

                class="qa-history-custom-dates"

                id="qa-history-custom-dates"

                style="{{ $selectedPeriod === 'custom' ? 'display:grid;' : '' }}"

            >



                <div class="qa-history-field">



                    <label for="start_date">

                        Start Date

                    </label>



                    <input

                        type="date"

                        id="start_date"

                        name="start_date"

                        value="{{ request('start_date') }}"

                    >



                </div>





                <div class="qa-history-field">



                    <label for="end_date">

                        End Date

                    </label>



                    <input

                        type="date"

                        id="end_date"

                        name="end_date"

                        value="{{ request('end_date') }}"

                    >



                </div>



            </div>





            {{-- Filter Actions --}}



            <div class="qa-history-filter-actions">



                <button

                    type="submit"

                    class="qa-history-apply"

                >

                    Apply Filters

                </button>



                <a

                    href="{{ route('qa.audit.history') }}"

                    class="qa-history-reset"

                >

                    Reset

                </a>



            </div>



        </form>





        {{-- =====================================================

             META

        ====================================================== --}}



        <div class="qa-history-meta">



    <div class="qa-history-count">

        Showing

        <strong>{{ $audits->count() }}</strong>

        audit(s) on this page

        out of

        <strong>{{ $audits->total() }}</strong>

        matching record(s)

    </div>





    <a

        href="{{ route(

            'qa.audit.history.export',

            request()->except('page')

        ) }}"

        style="

            display:inline-flex;

            align-items:center;

            justify-content:center;

            min-height:36px;

            padding:0 13px;

            border:1px solid #16a34a;

            border-radius:8px;

            background:#f0fdf4;

            color:#15803d;

            font-size:10px;

            font-weight:750;

            text-decoration:none;

            white-space:nowrap;

        "

    >

        📥 Download Excel

    </a>



</div>





        {{-- =====================================================

             TABLE

        ====================================================== --}}



        <div class="qa-history-table-wrap">



            <table class="qa-history-table">



                <thead>



                    <tr>



                        <th>

                            Date

                        </th>



                        <th>

                            Counsellor

                        </th>



                        <th>

                            Team

                        </th>



                        <th>

                            QA

                        </th>



                        <th>

                            Audit Type

                        </th>



                        <th>

                            Student / Lead Phone Number

                        </th>



                        <th>

                            AQS

                        </th>



                        <th>

                            Status

                        </th>



                        <th>

                            Action

                        </th>



                    </tr>



                </thead>





                <tbody>



                    @forelse($audits as $audit)



                        @php



                            $statusClass = match(

                                strtolower((string) $audit->qa_status)

                            ) {

                                'green' => 'qa-history-green',

                                'amber' => 'qa-history-amber',

                                'red' => 'qa-history-red',

                                default => 'qa-history-amber',

                            };



                        @endphp





                        <tr>



                            {{-- Date --}}



                            <td>



                                <div class="qa-history-primary">



                                    {{ $audit->audited_at

                                        ? \Carbon\Carbon::parse($audit->audited_at)->format('d M Y')

                                        : '—'

                                    }}



                                </div>



                                <div class="qa-history-secondary">



                                    {{ $audit->audited_at

                                        ? \Carbon\Carbon::parse($audit->audited_at)->format('h:i A')

                                        : '—'

                                    }}



                                </div>



                            </td>





                            {{-- Counsellor --}}



                            <td>



                                <div class="qa-history-primary">

                                    {{ $audit->counsellor_name }}

                                </div>



                            </td>





                            {{-- Team --}}



                            <td>



                                {{ $audit->team_name ?? '—' }}



                            </td>





                            {{-- QA --}}



                            <td>



                                {{ $audit->qa_name ?? '—' }}



                            </td>





                            {{-- Audit Type --}}



                            <td>



                                <span class="qa-history-type">

                                    {{ ucfirst($audit->display_audit_type ?? $audit->audit_type ?? 'regular') }}

                                </span>



                            </td>





                            {{-- Phone Number --}}



                            <td>



                                <span class="qa-history-phone">

                                    {{ $audit->phone_number ?? '—' }}

                                </span>



                            </td>





                            {{-- AQS --}}



                            <td>



                                <span class="qa-history-aqs">

                                    {{ $audit->aqs_percentage ?? 0 }}%

                                </span>



                            </td>





                            {{-- Status --}}



                            <td>



                                <span

                                    class="qa-history-status {{ $statusClass }}"

                                >

                                    {{ ucfirst($audit->qa_status ?? 'Unknown') }}

                                </span>



                            </td>





                            {{-- Action --}}



                            <td>



                                <a

                                    href="{{ route('qa.audit.result', $audit->id) }}"

                                    class="qa-history-action"

                                >

                                    View Result

                                </a>



                            </td>



                        </tr>



                    @empty



                        <tr>



                            <td colspan="9">



                                <div class="qa-history-empty">



                                    <div class="qa-history-empty-icon">

                                        QA

                                    </div>



                                    <div class="qa-history-empty-title">

                                        No audit records found

                                    </div>



                                    <div class="qa-history-empty-text">

                                        No completed audits match the selected filters.

                                    </div>



                                </div>



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>





        {{-- =====================================================

             PAGINATION

        ====================================================== --}}



        @if($audits->hasPages())



            <div class="qa-history-pagination">

                {{ $audits->links() }}

            </div>



        @endif



    </section>



</div>





<script>

document.addEventListener('DOMContentLoaded', function () {



    const period =

        document.getElementById('period');



    const customDates =

        document.getElementById('qa-history-custom-dates');



    const team =

        document.getElementById('team');



    const counsellor =

        document.getElementById('counsellor');





    function updateCustomDates() {



        if (!period || !customDates) {

            return;

        }



        if (period.value === 'custom') {

            customDates.style.display = 'grid';

        } else {

            customDates.style.display = 'none';

        }

    }





    function updateCounsellors() {



        if (!team || !counsellor) {

            return;

        }



        const selectedTeam =

            team.value;



        const currentValue =

            counsellor.value;



        Array.from(

            counsellor.options

        ).forEach(function (option, index) {



            if (index === 0) {

                option.hidden = false;

                return;

            }



            const optionTeam =

                option.getAttribute('data-team-id');



            option.hidden =

                selectedTeam !== ''

                && optionTeam !== selectedTeam;

        });





        const selectedOption =

            counsellor.options[

                counsellor.selectedIndex

            ];



        if (

            selectedOption &&

            selectedOption.hidden

        ) {

            counsellor.value = '';

        }



        if (

            currentValue &&

            counsellor.value === ''

        ) {

            counsellor.dispatchEvent(

                new Event('change')

            );

        }

    }





    if (period) {

        period.addEventListener(

            'change',

            updateCustomDates

        );

    }





    if (team) {

        team.addEventListener(

            'change',

            updateCounsellors

        );

    }





    updateCustomDates();

    updateCounsellors();



});

</script>



@endsection