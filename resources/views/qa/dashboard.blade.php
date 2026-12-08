@extends('layouts.app')



@section('title', 'QA Dashboard')



@section('content')



<style>
/* ================================================================
   QA DASHBOARD — SUPER ADMIN / MIS VISUAL THEME
   UI-only styling. Existing Blade data, routes and JavaScript remain.
   ================================================================ */
.qa-dashboard {
    --qa-navy: #172b4d;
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
    box-shadow:
        0 0 0 23px rgba(255, 255, 255, .035),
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

.qa-dashboard-header a[href*="audit/history"] {
    min-height: 36px !important;
    padding: 0 12px !important;
    border: 1px solid rgba(255, 255, 255, .28) !important;
    border-radius: 8px !important;
    background: rgba(255, 255, 255, .11) !important;
    color: #f4f8ff !important;
    font-size: 10px !important;
    font-weight: 500 !important;
    text-decoration: none;
    box-shadow: none;
    transition: background .18s ease, border-color .18s ease;
}

.qa-dashboard-header a[href*="audit/history"]:hover {
    border-color: rgba(255, 255, 255, .48) !important;
    background: rgba(255, 255, 255, .19) !important;
}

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

.qa-filter-field {
    min-width: 0;
}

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
.qa-filter-input:hover {
    border-color: #a9c2eb;
}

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

.qa-filter-reset:hover {
    background: #f4f8ff;
}

.qa-custom-dates {
    display: none;
    grid-column: span 2;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 2px;
    padding-top: 12px;
    border-top: 1px solid #e4edf9;
}

.qa-custom-dates.is-visible {
    display: grid;
}

/* KPI cards — same soft blue treatment as the main dashboards. */
.qa-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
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

/* Distinct, coordinated accent colours for the four KPI cards. */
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

.qa-table-wrap {
    width: 100%;
    overflow-x: auto;
    background: #fff;
}

.qa-table {
    width: 100%;
    min-width: 760px;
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

.qa-table tbody tr {
    background: #fff;
    transition: background .15s ease;
}

.qa-table tbody tr:nth-child(even) {
    background: #f9fbff;
}

.qa-table tbody tr:hover {
    background: #eef4ff;
}

.qa-table tbody tr:last-child td {
    border-bottom: 0;
}

.qa-table td strong,
.qa-table td b {
    color: #203754;
    font-weight: 500;
}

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

.qa-status-pending {
    border-color: #e2eaf4;
    background: #f1f5fa;
    color: #667b96;
}

.qa-status-green {
    border-color: #d0efdf;
    background: #e9f8f0;
    color: #16734d;
}

.qa-status-amber {
    border-color: #f6e5be;
    background: #fff6e5;
    color: #9b6815;
}

.qa-status-red {
    border-color: #f3d6d6;
    background: #fff0f0;
    color: #b53b3b;
}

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

.qa-table td a[href*="/result"]:hover {
    background: #e5f6ec !important;
}

.qa-table td a[href*="/create"] {
    border-color: #c9dcff !important;
    background: #eff5ff !important;
    color: #2458c6 !important;
}

.qa-table td a[href*="/create"]:hover {
    background: #e4efff !important;
}

/* Empty state. */
.qa-empty {
    padding: 34px 18px;
    text-align: center;
}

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

.qa-empty-title {
    color: #263d5c;
    font-size: 12px;
    font-weight: 500;
}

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

.qa-info-title {
    margin: 0;
    color: #1d3556;
    font-size: 13px;
    font-weight: 500;
}

.qa-info-list {
    display: grid;
    gap: 9px;
    margin-top: 13px;
}

.qa-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding-bottom: 9px;
    border-bottom: 1px solid #eaf0f8;
}

.qa-info-row:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.qa-info-label {
    color: #7185a5;
    font-size: 10px;
    font-weight: 400;
}

.qa-info-value {
    color: #203754;
    font-size: 10px;
    font-weight: 500;
    text-align: right;
}

/* Keep all typography calm and consistent, including inline markup. */
.qa-dashboard strong,
.qa-dashboard b {
    font-weight: 500 !important;
}

@media (max-width: 1050px) {
    .qa-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .qa-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .qa-dashboard {
        padding: 7px 5px 24px;
    }

    .qa-dashboard-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
        padding: 18px;
    }

    .qa-dashboard-header > div:last-child {
        width: 100%;
        justify-content: flex-start;
    }

    .qa-filter-grid,
    .qa-kpis,
    .qa-bottom-grid {
        grid-template-columns: 1fr;
    }

    .qa-filter-card {
        padding: 13px;
    }

    .qa-custom-dates {
        grid-column: span 1;
        grid-template-columns: 1fr;
    }

    .qa-filter-actions {
        align-items: stretch;
    }

    .qa-filter-button,
    .qa-filter-reset {
        flex: 1;
    }

    .qa-kpi-card {
        min-height: 96px;
    }

    .qa-card-header {
        align-items: flex-start;
        padding: 13px 14px;
    }

    .qa-table {
        min-width: 720px;
    }
}
</style>



<div class="qa-dashboard">



    {{-- =========================================================

         HEADER

    ========================================================== --}}



    <div class="qa-dashboard-header">



        <div>

            <h1 class="qa-title">

                QA Dashboard

            </h1>



            <p class="qa-subtitle">

                Monitor counsellor audits, quality scores and weekly audit coverage.

            </p>

        </div>



        <div

    style="

        display:flex;

        align-items:center;

        gap:8px;

        flex-wrap:wrap;

    "

>



    @include('application-rules.partials.shortcut', ['appearance' => 'dark'])

    <a

        href="{{ route('qa.audit.history') }}"

        style="

            display:inline-flex;

            align-items:center;

            justify-content:center;

            min-height:38px;

            padding:0 13px;

            border:1px solid #dbe3ec;

            border-radius:9px;

            background:#ffffff;

            color:#334155;

            font-size:10px;

            font-weight:750;

            text-decoration:none;

            white-space:nowrap;

        "

    >

        📋 Audit History

    </a>



    <div class="qa-role-badge">

        <span class="qa-role-dot"></span>

        QA

    </div>



</div>



    </div>



    {{-- =========================================================

         QA FILTERS

    ========================================================== --}}



    <section class="qa-filter-card">



        <form

            method="GET"

            action="{{ route('qa.dashboard') }}"

        >



            <div class="qa-filter-grid">



                {{-- Academic Year --}}

                <div class="qa-filter-field">



                    <label

                        for="qa-academic-year"

                        class="qa-filter-label"

                    >

                        Academic Year

                    </label>



                    <select

                        id="qa-academic-year"

                        name="academic_year"

                        class="qa-filter-select"

                    >

                        @foreach($academicYears as $academicYear)



                            <option

                                value="{{ $academicYear->id }}"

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



                {{-- Period --}}

                <div class="qa-filter-field">



                    <label

                        for="qa-period"

                        class="qa-filter-label"

                    >

                        Period

                    </label>



                    <select

                        id="qa-period"

                        name="period"

                        class="qa-filter-select"

                    >



                        <option

                            value="this_week"

                            @selected($selectedPeriod === 'this_week')

                        >

                            This Week

                        </option>



                        <option

                            value="last_7_days"

                            @selected($selectedPeriod === 'last_7_days')

                        >

                            Last 7 Days

                        </option>



                        <option

                            value="current_15_days"

                            @selected($selectedPeriod === 'current_15_days')

                        >

                            Current 15 Days

                        </option>



                        <option

                            value="custom"

                            @selected($selectedPeriod === 'custom')

                        >

                            Custom Range

                        </option>



                    </select>



                </div>



                {{-- Team --}}

                <div class="qa-filter-field">



                    <label

                        for="qa-team"

                        class="qa-filter-label"

                    >

                        Team

                    </label>



                    <select

                        id="qa-team"

                        name="team"

                        class="qa-filter-select"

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

                <div class="qa-filter-field">



                    <label

                        for="qa-counsellor"

                        class="qa-filter-label"

                    >

                        Counsellor

                    </label>



                    <select

                        id="qa-counsellor"

                        name="counsellor"

                        class="qa-filter-select"

                    >



                        <option value="">

                            All Counsellors

                        </option>



                        @foreach($filterCounsellors as $filterCounsellor)



                            <option

                                value="{{ $filterCounsellor->id }}"

                                data-team-id="{{ $filterCounsellor->team_id }}"

                                @selected(

                                    (string) $selectedCounsellorId ===

                                    (string) $filterCounsellor->id

                                )

                            >

                                {{ $filterCounsellor->name }}

                            </option>



                        @endforeach



                    </select>



                </div>



                {{-- Audit Coverage --}}

                <div class="qa-filter-field">



                    <label

                        for="qa-coverage"

                        class="qa-filter-label"

                    >

                        Audit Coverage

                    </label>



                    <select

                        id="qa-coverage"

                        name="coverage"

                        class="qa-filter-select"

                    >



                        <option

                            value="all"

                            @selected($selectedCoverage === 'all')

                        >

                            All

                        </option>



                        <option

                            value="pending"

                            @selected($selectedCoverage === 'pending')

                        >

                            Pending

                        </option>



                        <option

                            value="audited"

                            @selected($selectedCoverage === 'audited')

                        >

                            Audited

                        </option>



                    </select>



                </div>



                {{-- AQS Status --}}

                <div class="qa-filter-field">



                    <label

                        for="qa-aqs-status"

                        class="qa-filter-label"

                    >

                        AQS Status

                    </label>



                    <select

                        id="qa-aqs-status"

                        name="aqs_status"

                        class="qa-filter-select"

                    >



                        <option

                            value="all"

                            @selected($selectedAqsStatus === 'all')

                        >

                            All

                        </option>



                        <option

                            value="green"

                            @selected($selectedAqsStatus === 'green')

                        >

                            Green

                        </option>



                        <option

                            value="amber"

                            @selected($selectedAqsStatus === 'amber')

                        >

                            Amber

                        </option>



                        <option

                            value="red"

                            @selected($selectedAqsStatus === 'red')

                        >

                            Red

                        </option>



                    </select>



                </div>



                {{-- Audit Type --}}

                <div class="qa-filter-field">



                    <label

                        for="qa-audit-type"

                        class="qa-filter-label"

                    >

                        Audit Type

                    </label>



                    <select

                        id="qa-audit-type"

                        name="audit_type"

                        class="qa-filter-select"

                    >



                        <option

                            value="all"

                            @selected($selectedAuditType === 'all')

                        >

                            All

                        </option>



                        <option

                            value="regular"

                            @selected($selectedAuditType === 'regular')

                        >

                            Regular

                        </option>



                        <option

                            value="live"

                            @selected($selectedAuditType === 'live')

                        >

                            Live

                        </option>



                    </select>



                </div>



                {{-- Actions --}}

                <div class="qa-filter-actions">



                    <button

                        type="submit"

                        class="qa-filter-button"

                    >

                        Apply Filters

                    </button>



                    <a

                        href="{{ route('qa.dashboard') }}"

                        class="qa-filter-reset"

                    >

                        Reset

                    </a>



                </div>



                {{-- Custom Date Range --}}

                <div

                    id="qa-custom-dates"

                    class="qa-custom-dates"

                >



                    <div class="qa-filter-field">



                        <label

                            for="qa-start-date"

                            class="qa-filter-label"

                        >

                            Start Date

                        </label>



                        <input

                            id="qa-start-date"

                            type="date"

                            name="start_date"

                            class="qa-filter-input"

                            value="{{ request('start_date') }}"

                        >



                    </div>



                    <div class="qa-filter-field">



                        <label

                            for="qa-end-date"

                            class="qa-filter-label"

                        >

                            End Date

                        </label>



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



    </section>

    {{-- =========================================================

         KPI SUMMARY

    ========================================================== --}}



    <div class="qa-kpis">



        <div class="qa-kpi-card qa-kpi-card--today">



            <div class="qa-kpi-label">

                Audits Today

            </div>



            <div class="qa-kpi-value">

                {{ $auditsToday }}

            </div>



            <div class="qa-kpi-note">

                Daily QA activity

            </div>



        </div>



        <div class="qa-kpi-card qa-kpi-card--weekly">



            <div class="qa-kpi-label">

                Weekly Audits

            </div>



            <div class="qa-kpi-value">

                {{ $auditsInPeriod }}

            </div>



            <div class="qa-kpi-note">

                {{ $auditPeriodLabel }}

            </div>



        </div>



        <div class="qa-kpi-card qa-kpi-card--passed">



            <div class="qa-kpi-label">

                Audits Passed

            </div>



            <div class="qa-kpi-value">

                {{ $auditsPassed }}

            </div>



            <div class="qa-kpi-note">

                Based on AQS status

            </div>



        </div>



        <div class="qa-kpi-card qa-kpi-card--aqs">



            <div class="qa-kpi-label">

                Average AQS

            </div>



            <div class="qa-kpi-value">

                {{ $averageAqs !== null ? $averageAqs . '%' : '—' }}

            </div>



            <div class="qa-kpi-note">

                {{ $averageAqs !== null ? 'Selected audit scope' : 'No audits recorded yet' }}

            </div>



        </div>



    </div>



    {{-- =========================================================

         COUNSELLOR AUDIT TRACKING

    ========================================================== --}}



    <section class="qa-main-card">



        <div class="qa-card-header">



            <div>

                <h2 class="qa-card-title">

                    Counsellor Audit Tracking

                </h2>



                <div class="qa-card-caption">

                    Weekly audit coverage and latest quality status.

                </div>

            </div>



        </div>



        <div class="qa-table-wrap">



            <table class="qa-table">



                <thead>

                    <tr>

                        <th>Counsellor</th>

                        <th>Team</th>

                        <th>Audits in Period</th>

                        <th>Latest AQS</th>

                        <th>Status</th>

                        <th>Last Audit</th>

                        <th>Actions</th>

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



            {{-- Counsellor --}}

            <td>

                <strong>

                    {{ $counsellor->name }}

                </strong>

            </td>



            {{-- Team --}}

            <td>

                {{ $counsellor->team?->name ?? '—' }}

            </td>



            {{-- Audits in Period --}}

<td>

    {{ $stats['audit_count'] }}

</td>



            {{-- Latest AQS --}}

<td>

    {{ $stats['latest_aqs'] !== null

        ? $stats['latest_aqs'] . '%'

        : '—'

    }}

</td>



            {{-- Status --}}

<td>



    @if($stats['status'] === 'green')



        <span class="qa-status qa-status-green">

            Green

        </span>



    @elseif($stats['status'] === 'amber')



        <span class="qa-status qa-status-amber">

            Amber

        </span>



    @elseif($stats['status'] === 'red')



        <span class="qa-status qa-status-red">

            Red

        </span>



    @else



        <span class="qa-status qa-status-pending">

            Pending Audit

        </span>



    @endif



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

                <div

                    style="

                        display:flex;

                        gap:7px;

                        flex-wrap:wrap;

                    "

                >



        @if($stats['latest_audit_id'])



            <a

                href="{{ route('qa.audit.result', $stats['latest_audit_id']) }}"

                style="

                    display:inline-flex;

                    align-items:center;

                    justify-content:center;

                    min-height:32px;

                    padding:0 10px;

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

                View Result

            </a>



        @endif



        <a

            href="{{ route('qa.audit.create', $counsellor) }}"

            style="

                display:inline-flex;

                align-items:center;

                justify-content:center;

                min-height:32px;

                padding:0 11px;

                border:1px solid #2563eb;

                border-radius:8px;

                background:#eff6ff;

                color:#1d4ed8;

                font-size:10px;

                font-weight:750;

                text-decoration:none;

                white-space:nowrap;

            "

        >

            Start Audit

        </a>



    </div>



</td>



        </tr>



    @empty



        <tr>



            <td colspan="7">



                <div class="qa-empty">



                    <div class="qa-empty-icon">

                        QA

                    </div>



                    <div class="qa-empty-title">

                        No counsellors available

                    </div>



                    <div class="qa-empty-text">

                        There are currently no active counsellors

                        assigned to your QA team access.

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



            <h3 class="qa-info-title">

                Audit Rules

            </h3>



            <div class="qa-info-list">



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Parameters

                    </span>



                    <span class="qa-info-value">

                        8

                    </span>

                </div>



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Rating Options

                    </span>



                    <span class="qa-info-value">

                        Pass / Fail / NA

                    </span>

                </div>



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        NA Treatment

                    </span>



                    <span class="qa-info-value">

                        Same as Pass

                    </span>

                </div>



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Weekly Audit Target

                    </span>



                    <span class="qa-info-value">

                        1 per counsellor

                    </span>

                </div>



            </div>



        </div>



        <div class="qa-info-card">



            <h3 class="qa-info-title">

                AQS Status

            </h3>



            <div class="qa-info-list">



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Green

                    </span>



                    <span class="qa-info-value">

                        100%

                    </span>

                </div>



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Amber

                    </span>



                    <span class="qa-info-value">

                        88–99%

                    </span>

                </div>



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Red

                    </span>



                    <span class="qa-info-value">

                        Below 88%

                    </span>

                </div>



                <div class="qa-info-row">

                    <span class="qa-info-label">

                        Live Audit

                    </span>



                    <span class="qa-info-value">

                        Optional

                    </span>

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



    const periodSelect =

        document.getElementById('qa-period');



    const customDates =

        document.getElementById('qa-custom-dates');



    const teamSelect =

        document.getElementById('qa-team');



    const counsellorSelect =

        document.getElementById('qa-counsellor');



    /*

    |--------------------------------------------------------------------------

    | CUSTOM DATE RANGE

    |--------------------------------------------------------------------------

    */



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



        periodSelect.addEventListener(

            'change',

            updateCustomDates

        );



        updateCustomDates();

    }



    /*

    |--------------------------------------------------------------------------

    | TEAM → COUNSELLOR DEPENDENCY

    |--------------------------------------------------------------------------

    */



    function updateCounsellorOptions() {



        if (!teamSelect || !counsellorSelect) {

            return;

        }



        const selectedTeamId =

            teamSelect.value;



        const options =

            counsellorSelect.querySelectorAll(

                'option[data-team-id]'

            );



        options.forEach(function (option) {



            const optionTeamId =

                option.getAttribute('data-team-id');



            /*

            | All Teams selected

            */



            if (selectedTeamId === '') {



                option.hidden = false;

                option.disabled = false;



                return;

            }



            /*

            | Specific Team selected

            */



            const matches =

                optionTeamId === selectedTeamId;



            option.hidden = !matches;

            option.disabled = !matches;



        });



        /*

        |--------------------------------------------------------------------------

        | RESET INVALID COUNSELLOR SELECTION

        |--------------------------------------------------------------------------

        */



        const selectedOption =

            counsellorSelect.options[

                counsellorSelect.selectedIndex

            ];



        if (

            selectedOption

            &&

            selectedOption.dataset.teamId

            &&

            selectedTeamId !== ''

            &&

            selectedOption.dataset.teamId !== selectedTeamId

        ) {



            counsellorSelect.value = '';

        }

    }



    if (teamSelect) {



        teamSelect.addEventListener(

            'change',

            updateCounsellorOptions

        );



        /*

        | Run once when the page loads.

        */



        updateCounsellorOptions();

    }



});

</script>



@endsection