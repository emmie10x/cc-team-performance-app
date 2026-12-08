@extends('layouts.app')



@section('title', 'Incentive Intelligence')



@section('content')



<div class="incentive-page">



    {{-- =========================================================

         PAGE HEADER

    ========================================================== --}}



    <div class="page-header incentive-page-header">



        <div class="incentive-page-heading">



            



            <h1>Incentive Intelligence</h1>



            <p>

                Track incentive-eligible applications, team qualification and counsellor payouts.

            </p>



        </div>



        <div class="live incentive-header-live" role="status" aria-label="Live data">



            <div class="live-dot"></div>



            LIVE DATA



        </div>



    </div>





    {{-- =========================================================

         FILTERS

    ========================================================== --}}



    <form

        method="GET"

        action="{{ route('performance') }}"

        class="filters incentive-filters"

    >



        {{-- ACADEMIC YEAR --}}

        <div class="filter">



            <label>Academic Year</label>



            <select

                name="academic_year"

                onchange="this.form.submit()"

            >







                @foreach($academicYears as $year)



                    <option

                        value="{{ $year->id }}"

                        {{ (string)$selectedAcademicYear === (string)$year->id ? 'selected' : '' }}

                    >

                        {{ $year->name }}

                    </option>



                @endforeach



            </select>



        </div>





        {{-- MONTH --}}

        <div class="filter">



            <label>Month</label>



            <select

                name="month"

                onchange="this.form.submit()"

            >

            <option

    value="overall"

    {{ $selectedMonth === 'overall' ? 'selected' : '' }}

>

    Overall Academic Year

</option>



                @foreach($availableMonths as $month)



                    <option

                        value="{{ $month }}"

                        {{ $selectedMonth === $month ? 'selected' : '' }}

                    >

                        {{ \Carbon\Carbon::createFromFormat(

                            'Y-m',

                            $month

                        )->format('F Y') }}

                    </option>



                @endforeach



            </select>



        </div>





        {{-- TEAM --}}

        <div class="filter">



            <label>CC Team</label>



            <select

                name="team"

                onchange="this.form.submit()"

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





        {{-- COUNSELLOR --}}

        <div class="filter">



            <label>Counsellor</label>



            <select

                name="counsellor"

                onchange="this.form.submit()"

            >



                <option value="">

                    All Counsellors

                </option>



                @foreach($counsellors as $counsellor)



                    <option

                        value="{{ $counsellor->id }}"

                        {{ $selectedCounsellor && (int)$selectedCounsellor->id === (int)$counsellor->id ? 'selected' : '' }}

                    >

                        {{ $counsellor->name }}

                    </option>



                @endforeach



            </select>



        </div>



    </form>





    {{-- =========================================================

         INCENTIVE PERIOD BANNER

    ========================================================== --}}



    <div class="incentive-period-banner">



        <div>



            <span class="incentive-eyebrow">

                INCENTIVE PERIOD

            </span>



            <strong>

    @if($selectedMonth === 'overall')

        Overall Academic Year

    @else

        {{ $selectedMonthLabel }}

    @endif

</strong>



        </div>





        <div class="incentive-period-meta">



            @if($academicYearRecord)



                Academic Year:

                <strong>

                    {{ $academicYearRecord->name }}

                </strong>



            @endif



        </div>



    </div>





    {{-- =========================================================

         SUMMARY CARDS

    ========================================================== --}}



    <div class="kpis incentive-kpis">



        <div class="card">



            <div class="card-label">

                TEAMS

            </div>



            <div class="card-value">

                {{ $teamsConfigured }}

            </div>



            <div class="card-meta">

                Incentive configured

            </div>



        </div>





        <div class="card">



            <div class="card-label">

                TARGET MET

            </div>



            <div class="card-value">

                {{ $teamsTargetMet }}

            </div>



            <div class="card-meta">

                Teams at 100%+

            </div>



        </div>





        <div class="card">



            <div class="card-label">

                PREMIUM

            </div>



            <div class="card-value">

                {{ $teamsPremium }}

            </div>



            <div class="card-meta">

                Teams at 110%+

            </div>



        </div>





        <div class="card">



            <div class="card-label">

                ELIGIBLE COUNSELLORS

            </div>



            <div class="card-value">

                {{ $counsellorsEligible }}

            </div>



            <div class="card-meta">

                Current roster

            </div>



        </div>



    </div>





    {{-- =========================================================

         TEAM INCENTIVE STATUS

    ========================================================== --}}



    <div class="section-card incentive-team-card">



        <div class="section-header">



            <div>



                <h3>

                    Team Incentive Status

                </h3>



                <div class="incentive-section-subtitle">

                    Team incentive applications are compared with the official monthly target to determine the payout slab.

                </div>



            </div>





            <div class="incentive-legend">



    <span class="incentive-legend-item">

        <span class="incentive-dot incentive-dot-none"></span>

        No Payout

    </span>



    <span class="incentive-legend-item">

        <span class="incentive-dot incentive-dot-base"></span>

        Base

    </span>



    <span class="incentive-legend-item">

        <span class="incentive-dot incentive-dot-premium"></span>

        Premium

    </span>



</div>



        </div>





        <div class="incentive-team-list">



            @forelse($teamIncentivePerformance as $team)



                @php



                    $teamPercentage =

                        (float) $team['percentage'];



                    $teamSlab =

                        $team['slab'];



                    if ($teamSlab === 'slab_2') {



                        $teamStatusClass =

                            'incentive-status-premium';



                        $teamStatusLabel =

                            'Slab-2';



                    } elseif (

                        $teamSlab === 'slab_1'

                    ) {



                        $teamStatusClass =

                            'incentive-status-base';



                        $teamStatusLabel =

                            'Slab-1';



                    } else {



                        $teamStatusClass =

                            'incentive-status-none';



                        $teamStatusLabel =

                            'No Payout';



                    }



                    $barWidth =

                        min(

                            max(

                                $teamPercentage,

                                0

                            ),

                            110

                        );



                    $displayBarWidth =

                        ($barWidth / 110) * 100;



                @endphp





                <div

                    class="

                        incentive-team-row

                        {{ $teamStatusClass }}

                    "

                >



                    <div class="incentive-team-main">



                        <div class="incentive-team-name">



                            {{ $team['team'] }}



                        </div>





                        <div class="incentive-team-target">



                            <span>

                                {{ number_format(

                                    $team['achieved']

                                ) }}

                            </span>



                            <span class="incentive-muted">

                                /

                                {{ number_format(

                                    $team['target']

                                ) }}

                            </span>



                        </div>



                    </div>





                    <div class="incentive-team-progress">



                        <div class="incentive-team-progress-track">



                            <div

                                class="incentive-team-progress-fill"

                                style="

                                    width:

                                    {{ $displayBarWidth }}%;

                                "

                            ></div>



                            <div class="incentive-premium-marker"></div>



                        </div>



                    </div>





                    <div class="incentive-team-percent">



                        {{ number_format(

                            $teamPercentage,

                            1

                        ) }}%



                    </div>





                    <div class="incentive-team-slab">



                        {{ $teamStatusLabel }}



                    </div>



                </div>



            @empty



                <div class="chart-empty">



                    No incentive configuration is available

                    for this month.



                </div>



            @endforelse



        </div>



    </div>





    {{-- =========================================================

         COUNSELLOR INCENTIVE

    ========================================================== --}}



    <div class="section-card incentive-counsellor-card">



        <div class="section-header">



            <div>



                <h3>

                    Counsellor Incentive

                </h3>



                <div class="incentive-section-subtitle">



                    Active counsellors only. Their incentive-eligible applications determine individual payouts after team qualification.



                </div>



            </div>





            <div class="incentive-total">



                <span>

                    TOTAL INCENTIVE

                </span>



                <strong>

                    ₹{{ number_format(

                        $totalIncentive,

                        0

                    ) }}

                </strong>



            </div>



        </div>





        <div class="table-wrap">



            <table class="incentive-table">



                <thead>



                    <tr>



                        <th>

                            COUNSELLOR

                        </th>



                        <th>

                            TEAM

                        </th>



                        <th class="text-right">

                            INCENTIVE APPLICATIONS

                        </th>



                        <th class="text-right">

                            TEAM %

                        </th>



                        <th>

                            SLAB

                        </th>



                        <th class="text-right">

                            RATE / APP

                        </th>



                        <th class="text-right">

                            INCENTIVE

                        </th>



                    </tr>



                </thead>





                <tbody>



                    @forelse($counsellorIncentives as $row)



                        @php



                            $statusClass =

                                match ($row['status']) {



                                    'Premium' =>

                                        'incentive-row-premium',



                                    'Base' =>

                                        'incentive-row-base',



                                    default =>

                                        'incentive-row-none',



                                };



                            $slabLabel =

        $selectedMonth === 'overall'

            ? 'Month-wise'

            : match ($row['team_slab']) {



                'slab_2' =>

                    'Slab-2',



                'slab_1' =>

                    'Slab-1',



                default =>

                    'No Payout',



            };



                        @endphp





                        <tr class="{{ $statusClass }}">



                            <td>



                                <div class="incentive-counsellor-name">



                                    {{ $row['counsellor'] }}



                                </div>



                            </td>





                            <td>



                                <span class="incentive-team-label">



                                    {{ $row['team'] }}



                                </span>



                            </td>





                            <td class="text-right">



                                {{ number_format(

                                    $row['applications']

                                ) }}



                            </td>





                            <td class="text-right">



                                <span

                                    class="

                                        incentive-team-percentage

                                        {{ $statusClass }}

                                    "

                                >



                                    {{ number_format(

                                        $row['team_percentage'],

                                        1

                                    ) }}%



                                </span>



                            </td>





                            <td>



                                <span

                                    class="

                                        incentive-slab-badge

                                        {{ $statusClass }}

                                    "

                                >



                                    {{ $slabLabel }}



                                </span>



                            </td>





                            <td class="text-right">



                                @if($row['rate'] > 0)



                                    ₹{{ number_format(

                                        $row['rate']

                                    ) }}



                                @else



                                    —



                                @endif



                            </td>





                            <td class="text-right">



                                @if($row['incentive'] > 0)



                                    <strong

                                        class="

                                            incentive-amount

                                            {{ $statusClass }}

                                        "

                                    >

                                        ₹{{ number_format(

                                            $row['incentive']

                                        ) }}

                                    </strong>



                                @else



                                    <span class="incentive-zero">

                                        —

                                    </span>



                                @endif



                            </td>



                        </tr>



                    @empty



                        <tr>



                            <td

                                colspan="7"

                                class="table-empty"

                            >



                                No current counsellor data available.



                            </td>



                        </tr>



                    @endforelse



                </tbody>



            </table>



        </div>



    </div>





    {{-- =========================================================

         INCENTIVE RULES

    ========================================================== --}}



    <div class="dashboard-bottom-grid incentive-info-grid">



        <div class="section-card incentive-rules-card">



            <div class="section-header">



                <div>



                    <h3>

                        Incentive Rules

                    </h3>



                    <div class="incentive-section-subtitle">

                        Core payout conditions

                    </div>



                </div>



            </div>





            <div class="incentive-rules-list">



                <div class="incentive-rule">



                    <div class="incentive-rule-number">

                        01

                    </div>



                    <div>



                        <strong>

                            Team must hit 100%

                        </strong>



                        <p>

                            Below the base target,

                            counsellor incentive is zero.

                        </p>



                    </div>



                </div>





                <div class="incentive-rule">



                    <div class="incentive-rule-number">

                        02

                    </div>



                    <div>



                        <strong>

                            110% unlocks premium

                        </strong>



                        <p>

                            Reaching 110% moves the team

                            to Slab-2.

                        </p>



                    </div>



                </div>





                <div class="incentive-rule">



                    <div class="incentive-rule-number">

                        03

                    </div>



                    <div>



                        <strong>

                            Payout follows team slab

                        </strong>



                        <p>

                            Incentive-eligible applications are

                            multiplied by the applicable

                            team rate.

                        </p>



                    </div>



                </div>





                <div class="incentive-rule">



                    <div class="incentive-rule-number">

                        04

                    </div>



                    <div>



                        <strong>

                            Active counsellors only

                        </strong>



                        <p>

                            Only active counsellors can receive current incentive payouts.

                            Historical application records remain preserved.

                        </p>



                    </div>



                </div>



            </div>



        </div>





        <div class="section-card incentive-rate-card">



            <div class="section-header">



                <div>



                    <h3>

                        Payout Rates

                    </h3>



                    <div class="incentive-section-subtitle">

                        Per-application rates from the playbook

                    </div>



                </div>



            </div>





            <div class="incentive-rate-list">



                @foreach($incentiveRates as $teamName => $rates)



                    <div class="incentive-rate-row">



                        <span>

                            {{ $teamName }}

                        </span>



                        <span>

                            ₹{{ number_format(

                                $rates['slab_1']

                            ) }}



                            <span class="incentive-rate-arrow">

                                →

                            </span>



                            ₹{{ number_format(

                                $rates['slab_2']

                            ) }}

                        </span>



                    </div>



                @endforeach



            </div>





            <div class="incentive-rate-footer">



                Slab-1 → Base payout



                <span>·</span>



                Slab-2 → Premium payout



            </div>



        </div>



    </div>



</div>





@push('head')

<style>

/* Dashboard-matched blue header. This is a visual-only change;

   filters, incentive values, payout rules and Blade data bindings are unchanged. */

.incentive-page .incentive-page-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    min-height: 0;

    padding: 17px 22px;

    margin-bottom: 18px;

    border: 1px solid #d9e6f8;

    border-radius: 15px;

    background: linear-gradient(112deg, #17345f 0%, #214d83 58%, #2d5f9d 100%);

    color: #fff;

    box-shadow: 0 8px 20px rgba(23, 52, 95, .10);

}



.incentive-page .incentive-page-header .page-eyebrow {

    margin-bottom: 5px;

    color: #c8dcff;

    font-size: 10px;

    font-weight: 800;

    letter-spacing: .13em;

    text-transform: uppercase;

}



.incentive-page .incentive-page-header h1 {

    margin: 0;

    color: #fff;

    font-size: clamp(24px, 2.2vw, 30px);

    font-weight: 800;

    line-height: 1.15;

    letter-spacing: -.035em;

}



.incentive-page .incentive-page-header p {

    margin: 5px 0 0;

    color: #fff;

    font-size: 12px;

    line-height: 1.5;

}



.incentive-page .incentive-page-header .incentive-header-live {

    flex-shrink: 0;

    padding: 9px 13px;

    border: 1px solid rgba(255, 255, 255, .24);

    border-radius: 999px;

    background: rgba(255, 255, 255, .12);

    color: #fff;

    font-size: 10px;

    font-weight: 800;

    letter-spacing: .07em;

    backdrop-filter: blur(8px);

    -webkit-backdrop-filter: blur(8px);

}



.incentive-page .incentive-page-header .live-dot {

    background: #4ade80;

    box-shadow: 0 0 0 4px rgba(74, 222, 128, .16);

}



@media (max-width: 760px) {

    .incentive-page .incentive-page-header {

        align-items: flex-start;

        flex-direction: column;

        gap: 12px;

        padding: 16px 18px;

    }



    .incentive-page .incentive-page-header .incentive-header-live {

        align-self: flex-start;

    }

}


/* =========================================================
   INCENTIVE INTELLIGENCE — MATCH MAIN DASHBOARD TYPOGRAPHY
   Visual-only typography overrides. Existing calculations,
   Blade bindings, filters and payout logic remain unchanged.
   ========================================================= */

.incentive-page {
    font-family: inherit !important;
    font-size: 12px !important;
    font-weight: 400 !important;
    color: #243650;
    -webkit-font-smoothing: antialiased;
    text-rendering: optimizeLegibility;
}

.incentive-page,
.incentive-page * {
    font-family: inherit;
}

/* Page heading */
.incentive-page .incentive-page-header {
    padding: 17px 22px;
}

.incentive-page .incentive-page-header .page-eyebrow {
    margin-bottom: 5px;
    font-size: 9px !important;
    font-weight: 600 !important;
    letter-spacing: .09em !important;
}

.incentive-page .incentive-page-header h1 {
    font-size: clamp(23px, 2vw, 27px) !important;
    font-weight: 500 !important;
    line-height: 1.2 !important;
    letter-spacing: -.025em !important;
}

.incentive-page .incentive-page-header p {
    margin-top: 6px !important;
    font-size: 11px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

.incentive-page .incentive-page-header .incentive-header-live {
    padding: 8px 12px !important;
    font-size: 9px !important;
    font-weight: 600 !important;
    letter-spacing: .045em !important;
}

/* Filter labels and controls */
.incentive-page .incentive-filters .filter label,
.incentive-page .incentive-filters label {
    display: block;
    margin-bottom: 6px;
    color: #647895;
    font-size: 8px !important;
    font-weight: 600 !important;
    letter-spacing: .065em !important;
    text-transform: uppercase;
}

.incentive-page .incentive-filters select,
.incentive-page .incentive-filters input {
    min-height: 39px;
    font-size: 11px !important;
    font-weight: 400 !important;
    letter-spacing: 0 !important;
}

/* Incentive period banner */
.incentive-page .incentive-period-banner {
    font-size: 11px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-period-banner .incentive-eyebrow {
    font-size: 8px !important;
    font-weight: 600 !important;
    letter-spacing: .08em !important;
}

.incentive-page .incentive-period-banner strong {
    font-size: 14px !important;
    font-weight: 600 !important;
    letter-spacing: -.01em !important;
}

.incentive-page .incentive-period-meta {
    font-size: 10px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-period-meta strong {
    font-size: 13px !important;
    font-weight: 600 !important;
}

/* Four KPI cards */
.incentive-page .incentive-kpis .card-label {
    font-size: 8px !important;
    font-weight: 600 !important;
    letter-spacing: .075em !important;
}

.incentive-page .incentive-kpis .card-value {
    font-size: 27px !important;
    font-weight: 500 !important;
    line-height: 1.15 !important;
    letter-spacing: -.025em !important;
}

.incentive-page .incentive-kpis .card-meta {
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.4 !important;
}

/* Section titles and descriptions */
.incentive-page .section-header h3,
.incentive-page .section-card .section-header h3 {
    font-size: 13px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    letter-spacing: -.01em !important;
}

.incentive-page .incentive-section-subtitle {
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

.incentive-page .incentive-legend,
.incentive-page .incentive-legend-item {
    font-size: 8px !important;
    font-weight: 400 !important;
}

/* Team incentive rows */
.incentive-page .incentive-team-name {
    font-size: 10px !important;
    font-weight: 550 !important;
}

.incentive-page .incentive-team-target,
.incentive-page .incentive-team-target span,
.incentive-page .incentive-muted {
    font-size: 9px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-team-percent {
    font-size: 10px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-team-slab {
    font-size: 8px !important;
    font-weight: 600 !important;
}

/* Counsellor incentive summary and table */
.incentive-page .incentive-total span {
    font-size: 8px !important;
    font-weight: 600 !important;
    letter-spacing: .065em !important;
}

.incentive-page .incentive-total strong {
    font-size: 20px !important;
    font-weight: 600 !important;
    letter-spacing: -.02em !important;
}

.incentive-page .incentive-table th {
    font-size: 8px !important;
    font-weight: 600 !important;
    letter-spacing: .055em !important;
}

.incentive-page .incentive-table td {
    font-size: 10px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-counsellor-name {
    font-size: 10px !important;
    font-weight: 550 !important;
}

.incentive-page .incentive-team-label {
    font-size: 9px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-team-percentage,
.incentive-page .incentive-slab-badge {
    font-size: 8px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-amount {
    font-size: 10px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-zero,
.incentive-page .table-empty {
    font-size: 9px !important;
    font-weight: 400 !important;
}

/* Incentive rules and rate cards */
.incentive-page .incentive-rule-number {
    font-size: 10px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-rule strong {
    font-size: 10px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-rule p {
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

.incentive-page .incentive-rate-row,
.incentive-page .incentive-rate-row > span {
    font-size: 10px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-rate-row > span:last-child {
    font-weight: 600 !important;
}

.incentive-page .incentive-rate-arrow {
    font-weight: 400 !important;
}

.incentive-page .incentive-rate-footer {
    font-size: 9px !important;
    font-weight: 400 !important;
}

/* Empty states and other small supporting text */
.incentive-page .chart-empty {
    font-size: 10px !important;
    font-weight: 400 !important;
}

@media (max-width: 760px) {
    .incentive-page .incentive-page-header h1 {
        font-size: 23px !important;
    }

    .incentive-page .incentive-kpis .card-value {
        font-size: 24px !important;
    }
}


/* =========================================================
   INCENTIVE INTELLIGENCE — MAIN DASHBOARD VISUAL THEME
   Soft colour washes fade into white, navy/blue brand header,
   balanced dashboard typography. Visual-only overrides.
   ========================================================= */

.incentive-page {
    color: #172b49 !important;
    font-size: 12px !important;
    font-weight: 400 !important;
    line-height: 1.45 !important;
}

/* Page header: same navy-to-blue identity as the main dashboard. */
.incentive-page .incentive-page-header {
    position: relative !important;
    isolation: isolate !important;
    overflow: hidden !important;
    min-height: 112px !important;
    padding: 22px 26px !important;
    border: 1px solid #dce6f7 !important;
    border-radius: 17px !important;
    background: linear-gradient(112deg,#172d50 0%,#21477f 57%,#315efb 100%) !important;
    box-shadow: 0 10px 25px rgba(23,45,80,.12) !important;
}

.incentive-page .incentive-page-header::before {
    content: "" !important;
    position: absolute !important;
    z-index: -1 !important;
    width: 260px !important;
    height: 260px !important;
    top: -176px !important;
    right: 11% !important;
    border: 1px solid rgba(255,255,255,.13) !important;
    border-radius: 50% !important;
    box-shadow:
        0 0 0 25px rgba(255,255,255,.035),
        0 0 0 52px rgba(255,255,255,.025) !important;
    pointer-events: none !important;
}

.incentive-page .incentive-page-heading {
    position: relative !important;
    z-index: 1 !important;
    min-width: 0 !important;
}

.incentive-page .incentive-page-header h1 {
    margin: 0 !important;
    color: #fff !important;
    font-size: clamp(25px,2.2vw,30px) !important;
    font-weight: 500 !important;
    line-height: 1.2 !important;
    letter-spacing: -.03em !important;
}

.incentive-page .incentive-page-header p {
    margin: 7px 0 0 !important;
    color: #e4ecf8 !important;
    font-size: 12px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

.incentive-page .incentive-page-header .incentive-header-live {
    position: relative !important;
    z-index: 1 !important;
    flex: 0 0 auto !important;
    padding: 8px 12px !important;
    border: 1px solid rgba(255,255,255,.26) !important;
    border-radius: 999px !important;
    background: rgba(255,255,255,.12) !important;
    color: #fff !important;
    font-size: 9px !important;
    font-weight: 650 !important;
    letter-spacing: .05em !important;
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}

/* Filters: white panel with a soft blue fade. */
.incentive-page .incentive-filters {
    padding: 15px 17px !important;
    border: 1px solid #e2eaf5 !important;
    border-radius: 13px !important;
    background: linear-gradient(110deg,#f3f7ff 0%,#fbfdff 38%,#fff 78%) !important;
    box-shadow: 0 5px 15px rgba(35,76,137,.045) !important;
}

.incentive-page .incentive-filters .filter label,
.incentive-page .incentive-filters label {
    color: #647895 !important;
    font-size: 9px !important;
    font-weight: 600 !important;
    letter-spacing: .06em !important;
}

.incentive-page .incentive-filters select,
.incentive-page .incentive-filters input {
    min-height: 40px !important;
    border: 1px solid #dce5f1 !important;
    border-radius: 8px !important;
    background: #fff !important;
    color: #263b59 !important;
    font-size: 11px !important;
    font-weight: 400 !important;
}

/* Incentive period banner. */
.incentive-page .incentive-period-banner {
    padding: 13px 17px !important;
    border: 1px solid #e0e9f6 !important;
    border-radius: 12px !important;
    background: linear-gradient(105deg,#edf4ff 0%,#f8fbff 35%,#fff 85%) !important;
    box-shadow: 0 4px 13px rgba(35,76,137,.04) !important;
    color: #314a6b !important;
    font-size: 11px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-period-banner .incentive-eyebrow {
    color: #7890b1 !important;
    font-size: 8px !important;
    font-weight: 650 !important;
    letter-spacing: .085em !important;
}

.incentive-page .incentive-period-banner strong {
    color: #172b49 !important;
    font-size: 14px !important;
    font-weight: 600 !important;
}

/* KPI row: four individually tinted cards fading smoothly into white. */
.incentive-page .incentive-kpis {
    display: grid !important;
    grid-template-columns: repeat(4,minmax(0,1fr)) !important;
    gap: 14px !important;
}

.incentive-page .incentive-kpis .card {
    position: relative !important;
    isolation: isolate !important;
    overflow: hidden !important;
    min-height: 112px !important;
    padding: 17px 18px !important;
    border: 1px solid #e3eaf4 !important;
    border-radius: 13px !important;
    background: linear-gradient(125deg,var(--incentive-kpi-wash,#f3f7ff) 0%,rgba(255,255,255,.97) 70%,#fff 100%) !important;
    box-shadow: 0 5px 16px var(--incentive-kpi-shadow,rgba(39,77,132,.045)) !important;
    transition: transform .18s ease,box-shadow .18s ease !important;
}

.incentive-page .incentive-kpis .card::before {
    content: "" !important;
    position: absolute !important;
    z-index: 0 !important;
    inset: 0 0 auto 0 !important;
    height: 3px !important;
    background: var(--incentive-kpi-accent,#3568ff) !important;
}

.incentive-page .incentive-kpis .card::after {
    content: "" !important;
    position: absolute !important;
    z-index: 0 !important;
    top: -43px !important;
    right: -43px !important;
    width: 100px !important;
    height: 100px !important;
    border-radius: 50% !important;
    background: var(--incentive-kpi-orb,#eaf1fc) !important;
    opacity: .88 !important;
    pointer-events: none !important;
}

.incentive-page .incentive-kpis .card:nth-child(1) {
    --incentive-kpi-accent:#64748b;
    --incentive-kpi-wash:#f1f5f9;
    --incentive-kpi-orb:#e8eef6;
    --incentive-kpi-shadow:rgba(71,85,105,.06);
}

.incentive-page .incentive-kpis .card:nth-child(2) {
    --incentive-kpi-accent:#159b63;
    --incentive-kpi-wash:#effaf3;
    --incentive-kpi-orb:#e0f4e7;
    --incentive-kpi-shadow:rgba(21,155,99,.06);
}

.incentive-page .incentive-kpis .card:nth-child(3) {
    --incentive-kpi-accent:#df9419;
    --incentive-kpi-wash:#fff8eb;
    --incentive-kpi-orb:#f9edcf;
    --incentive-kpi-shadow:rgba(223,148,25,.06);
}

.incentive-page .incentive-kpis .card:nth-child(4) {
    --incentive-kpi-accent:#3568ff;
    --incentive-kpi-wash:#eff5ff;
    --incentive-kpi-orb:#e2edff;
    --incentive-kpi-shadow:rgba(53,104,255,.06);
}

.incentive-page .incentive-kpis .card:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 9px 20px var(--incentive-kpi-shadow) !important;
}

.incentive-page .incentive-kpis .card-label,
.incentive-page .incentive-kpis .card-value,
.incentive-page .incentive-kpis .card-meta {
    position: relative !important;
    z-index: 1 !important;
}

.incentive-page .incentive-kpis .card-label {
    color: #647895 !important;
    font-size: 9px !important;
    font-weight: 600 !important;
    letter-spacing: .075em !important;
}

.incentive-page .incentive-kpis .card-value {
    margin-top: 9px !important;
    color: #172b49 !important;
    font-size: 28px !important;
    font-weight: 500 !important;
    line-height: 1.1 !important;
    letter-spacing: -.025em !important;
}

.incentive-page .incentive-kpis .card-meta {
    margin-top: 5px !important;
    color: #8292a9 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}

/* Major sections: soft tinted shadows fading to white. */
.incentive-page .section-card {
    position: relative !important;
    isolation: isolate !important;
    overflow: hidden !important;
    border: 1px solid #e3eaf4 !important;
    border-radius: 14px !important;
    background: #fff !important;
    box-shadow: 0 5px 17px rgba(36,72,126,.045) !important;
}

.incentive-page .incentive-team-card {
    background: linear-gradient(112deg,#f0f6ff 0%,#fbfdff 34%,#fff 78%) !important;
    border-color: #dfe8f5 !important;
    box-shadow: 0 8px 22px rgba(49,94,251,.055) !important;
}

.incentive-page .incentive-counsellor-card {
    background: linear-gradient(112deg,#f0f8ff 0%,#fbfdff 30%,#fff 78%) !important;
    border-color: #dfe8f5 !important;
    box-shadow: 0 8px 22px rgba(49,94,251,.05) !important;
}

.incentive-page .incentive-rules-card {
    background: linear-gradient(120deg,#f1f6ff 0%,#fbfdff 42%,#fff 88%) !important;
}

.incentive-page .incentive-rate-card {
    background: linear-gradient(120deg,#fff8ed 0%,#fffdf9 42%,#fff 88%) !important;
    border-color: #eee7da !important;
}

.incentive-page .section-header {
    align-items: center !important;
    gap: 14px !important;
}

.incentive-page .section-header h3 {
    color: #172b49 !important;
    font-size: 15px !important;
    font-weight: 600 !important;
    line-height: 1.3 !important;
    letter-spacing: -.015em !important;
}

.incentive-page .incentive-section-subtitle {
    margin-top: 4px !important;
    color: #7d8fa8 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

/* Team incentive status rows and payout slabs. */
.incentive-page .incentive-legend,
.incentive-page .incentive-legend-item {
    color: #6f829d !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-team-row {
    border-bottom: 1px solid #e8eef5 !important;
    transition: background .16s ease !important;
}

.incentive-page .incentive-team-row:last-child {
    border-bottom: 0 !important;
}

.incentive-page .incentive-team-row.incentive-status-none {
    background: linear-gradient(90deg,rgba(241,245,249,.55),rgba(255,255,255,.85) 65%) !important;
}

.incentive-page .incentive-team-row.incentive-status-base {
    background: linear-gradient(90deg,rgba(255,248,235,.72),rgba(255,255,255,.90) 65%) !important;
}

.incentive-page .incentive-team-row.incentive-status-premium {
    background: linear-gradient(90deg,rgba(236,253,243,.72),rgba(255,255,255,.90) 65%) !important;
}

.incentive-page .incentive-team-row:hover {
    background: #f7faff !important;
}

.incentive-page .incentive-team-name {
    color: #203754 !important;
    font-size: 11px !important;
    font-weight: 550 !important;
}

.incentive-page .incentive-team-target {
    color: #425875 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-team-percent {
    color: #203754 !important;
    font-size: 11px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-team-slab {
    font-size: 9px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-team-progress-track {
    overflow: hidden !important;
    border-radius: 999px !important;
    background: #eaf0f7 !important;
}

.incentive-page .incentive-team-progress-fill {
    border-radius: 999px !important;
}

.incentive-page .incentive-status-premium .incentive-team-progress-fill {
    background: linear-gradient(90deg,#159b63,#61c58c) !important;
}

.incentive-page .incentive-status-base .incentive-team-progress-fill {
    background: linear-gradient(90deg,#df9419,#f2bd59) !important;
}

.incentive-page .incentive-status-none .incentive-team-progress-fill {
    background: #94a3b8 !important;
}

/* Counsellor incentive total and table. */
.incentive-page .incentive-total {
    padding: 9px 13px !important;
    border: 1px solid #dce8f7 !important;
    border-radius: 10px !important;
    background: linear-gradient(110deg,#edf4ff,#fff 90%) !important;
}

.incentive-page .incentive-total span {
    color: #7589a6 !important;
    font-size: 8px !important;
    font-weight: 650 !important;
    letter-spacing: .07em !important;
}

.incentive-page .incentive-total strong {
    color: #1e4e9c !important;
    font-size: 21px !important;
    font-weight: 600 !important;
}

.incentive-page .table-wrap {
    overflow-x: auto !important;
    border: 1px solid #e5ebf4 !important;
    border-radius: 10px !important;
    background: rgba(255,255,255,.92) !important;
}

.incentive-page .incentive-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
}

.incentive-page .incentive-table thead th {
    padding: 11px 10px !important;
    background: #f3f7fd !important;
    border-bottom: 1px solid #e4ebf5 !important;
    color: #71839d !important;
    font-size: 9px !important;
    font-weight: 650 !important;
    letter-spacing: .055em !important;
}

.incentive-page .incentive-table tbody td {
    padding: 11px 10px !important;
    border-bottom: 1px solid #edf1f6 !important;
    color: #445a78 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    transition: background .14s ease !important;
}

.incentive-page .incentive-table tbody tr:last-child td {
    border-bottom: 0 !important;
}

.incentive-page .incentive-table tbody tr.incentive-row-premium {
    background: linear-gradient(90deg,rgba(236,253,243,.52),#fff 75%) !important;
}

.incentive-page .incentive-table tbody tr.incentive-row-base {
    background: linear-gradient(90deg,rgba(255,248,235,.60),#fff 75%) !important;
}

.incentive-page .incentive-table tbody tr.incentive-row-none {
    background: #fff !important;
}

.incentive-page .incentive-table tbody tr:hover td {
    background: rgba(239,245,255,.75) !important;
}

.incentive-page .incentive-counsellor-name {
    color: #1e3555 !important;
    font-size: 10px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-team-label {
    color: #647895 !important;
    font-size: 10px !important;
}

.incentive-page .incentive-team-percentage,
.incentive-page .incentive-slab-badge {
    padding: 4px 7px !important;
    border-radius: 999px !important;
    font-size: 8px !important;
    font-weight: 650 !important;
}

/* Rules and payout rates. */
.incentive-page .incentive-rule {
    padding: 11px 0 !important;
    border-bottom: 1px solid #e7edf5 !important;
}

.incentive-page .incentive-rule:last-child {
    border-bottom: 0 !important;
}

.incentive-page .incentive-rule-number {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 27px !important;
    height: 27px !important;
    border: 1px solid #d7e5fa !important;
    border-radius: 8px !important;
    background: #edf4ff !important;
    color: #315eaa !important;
    font-size: 9px !important;
    font-weight: 650 !important;
}

.incentive-page .incentive-rule strong {
    color: #203754 !important;
    font-size: 11px !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-rule p {
    color: #788ba5 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

.incentive-page .incentive-rate-row {
    padding: 10px 0 !important;
    border-bottom: 1px solid #eee9df !important;
    color: #405572 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}

.incentive-page .incentive-rate-row:last-child {
    border-bottom: 0 !important;
}

.incentive-page .incentive-rate-row > span:last-child {
    color: #1e3555 !important;
    font-weight: 600 !important;
}

.incentive-page .incentive-rate-footer {
    color: #8292a9 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}

.incentive-page .chart-empty,
.incentive-page .table-empty {
    color: #8292a9 !important;
    font-size: 10px !important;
    font-weight: 400 !important;
}

/* Consistent spacing / responsive layout. */
.incentive-page .section-card {
    padding: 18px !important;
}

.incentive-page .incentive-info-grid {
    gap: 14px !important;
}

@media (max-width: 900px) {
    .incentive-page .incentive-kpis {
        grid-template-columns: repeat(2,minmax(0,1fr)) !important;
    }
}

@media (max-width: 760px) {
    .incentive-page .incentive-page-header {
        align-items: flex-start !important;
        flex-direction: column !important;
        gap: 12px !important;
        padding: 18px 20px !important;
    }

    .incentive-page .incentive-header-live {
        align-self: flex-start !important;
    }

    .incentive-page .section-card {
        padding: 14px !important;
    }

    .incentive-page .section-header {
        align-items: flex-start !important;
        flex-direction: column !important;
    }
}

@media (max-width: 520px) {
    .incentive-page .incentive-kpis {
        grid-template-columns: 1fr 1fr !important;
        gap: 9px !important;
    }

    .incentive-page .incentive-kpis .card {
        min-height: 100px !important;
        padding: 13px !important;
    }

    .incentive-page .incentive-kpis .card-value {
        font-size: 24px !important;
    }

    .incentive-page .incentive-table {
        min-width: 720px;
    }
}

</style>

@endpush



@endsection