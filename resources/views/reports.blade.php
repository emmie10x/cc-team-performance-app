<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports — CC Performance</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, Arial, sans-serif;
            background:
                radial-gradient(circle at top right, rgba(56, 122, 255, .08), transparent 30%),
                #07101c;
            color: #eaf3ff;
        }

        .app {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 245px;
            height: 100vh;
            padding: 28px 18px;
            background: rgba(5, 13, 24, .96);
            border-right: 1px solid rgba(86, 169, 255, .13);
        }

        .logo {
            padding: 5px 10px 30px;
        }

        .logo h1 {
            margin: 0;
            font-size: 18px;
            letter-spacing: 2px;
        }

        .logo span {
            display: block;
            margin-top: 7px;
            font-size: 10px;
            letter-spacing: 2px;
            color: #6d87a5;
        }

        .nav-title {
            margin: 18px 10px 8px;
            font-size: 9px;
            letter-spacing: 1.8px;
            color: #526982;
        }

        .nav-item {
            display: block;
            padding: 12px 13px;
            margin: 3px 0;
            border-radius: 9px;
            color: #8ea6c2;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .nav-item:hover {
            background: rgba(72, 142, 255, .08);
            color: #dcecff;
        }

        .nav-item.active {
            background: rgba(72, 142, 255, .13);
            color: #65adff;
            box-shadow: inset 2px 0 #4d9cff;
        }

        /* MAIN */

        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 30px 34px 60px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .page-title h2 {
            margin: 0;
            font-size: 28px;
            letter-spacing: -.5px;
        }

        .page-title p {
            margin: 7px 0 0;
            color: #7189a5;
            font-size: 13px;
        }

        .live {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #61dba8;
        }

        .live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #48d89a;
            box-shadow: 0 0 12px rgba(72, 216, 154, .7);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: .45;
                transform: scale(.85);
            }

            50% {
                opacity: 1;
                transform: scale(1.2);
            }
        }

        /* FILTERS */

        .filters {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            padding: 16px;
            margin-bottom: 20px;
            background: rgba(10, 22, 38, .75);
            border: 1px solid rgba(86, 169, 255, .12);
            border-radius: 13px;
        }

        .filter label {
            display: block;
            margin-bottom: 7px;
            color: #637c98;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.1px;
        }

        .filter select {
            width: 100%;
            border: 1px solid rgba(91, 145, 204, .18);
            background: #0a1727;
            color: #dcecff;
            border-radius: 8px;
            padding: 11px 12px;
            outline: none;
        }

        .filter select:focus {
            border-color: rgba(79, 158, 255, .55);
        }

        /* INTELLIGENCE */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 28px 0 12px;
        }

        .section-heading h3 {
            margin: 0;
            font-size: 15px;
        }

        .section-heading span {
            color: #607994;
            font-size: 11px;
        }

        .intelligence-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
        }

        .intel-card {
            position: relative;
            overflow: hidden;
            padding: 19px;
            min-height: 132px;
            border: 1px solid rgba(86, 169, 255, .13);
            border-radius: 13px;
            background:
                linear-gradient(
                    145deg,
                    rgba(16, 35, 57, .92),
                    rgba(8, 19, 33, .92)
                );
        }

        .intel-card::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: -30px;
            top: -30px;
            border-radius: 50%;
            background: rgba(76, 154, 255, .06);
        }

        .intel-label {
            color: #7088a3;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .intel-value {
            margin-top: 11px;
            font-size: 28px;
            font-weight: 700;
        }

        .intel-sub {
            margin-top: 7px;
            color: #607994;
            font-size: 11px;
        }

        .good {
            color: #4de0a1;
        }

        .amber {
            color: #ffc45b;
        }

        .risk {
            color: #ff6877;
        }

        /* WHAT CHANGED */

        .change-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .panel {
            background: rgba(10, 22, 38, .78);
            border: 1px solid rgba(86, 169, 255, .12);
            border-radius: 13px;
            overflow: hidden;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 17px 18px;
            border-bottom: 1px solid rgba(86, 169, 255, .09);
        }

        .panel-header h3 {
            margin: 0;
            font-size: 14px;
        }

        .panel-header span {
            font-size: 10px;
            color: #607994;
        }

        .movement-row {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 15px;
            align-items: center;
            padding: 13px 18px;
            border-bottom: 1px solid rgba(86, 169, 255, .06);
        }

        .movement-row:last-child {
            border-bottom: 0;
        }

        .person {
            font-size: 12px;
            font-weight: 600;
        }

        .person small {
            display: block;
            margin-top: 3px;
            color: #607994;
            font-weight: 400;
        }

        .movement-score {
            text-align: right;
            font-size: 12px;
        }

        .movement-arrow {
            min-width: 62px;
            text-align: right;
            font-size: 12px;
            font-weight: 700;
        }

        .up {
            color: #4de0a1;
        }

        .down {
            color: #ff6877;
        }

        .stable {
            color: #91a6bd;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #607994;
            font-size: 12px;
        }

        /* PROJECTION */

        .projection {
            margin-top: 14px;
            padding: 20px;
            border-radius: 13px;
            border: 1px solid rgba(86, 169, 255, .13);
            background:
                linear-gradient(
                    110deg,
                    rgba(19, 39, 63, .9),
                    rgba(8, 19, 33, .92)
                );
        }

        .projection-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .projection-title {
            font-size: 14px;
            font-weight: 600;
        }

        .projection-status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .projection-status.good {
            background: rgba(77, 224, 161, .09);
        }

        .projection-status.amber {
            background: rgba(255, 196, 91, .09);
        }

        .projection-status.risk {
            background: rgba(255, 104, 119, .09);
        }

        .projection-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        .projection-stat label {
            display: block;
            color: #607994;
            font-size: 10px;
        }

        .projection-stat strong {
            display: block;
            margin-top: 6px;
            font-size: 17px;
        }

        /* LEAGUE */

        .league {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .league-row {
            display: grid;
            grid-template-columns: 42px 1fr auto;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-bottom: 1px solid rgba(86, 169, 255, .06);
        }

        .league-row:last-child {
            border-bottom: 0;
        }

        .rank {
            color: #607994;
            font-size: 12px;
            font-weight: 700;
        }

        .rank.first {
            color: #ffd45e;
            font-size: 16px;
        }

        .league-name {
            font-size: 12px;
            font-weight: 600;
        }

        .league-name small {
            display: block;
            color: #607994;
            margin-top: 3px;
            font-weight: 400;
        }

        .league-score {
            text-align: right;
            font-weight: 700;
            font-size: 13px;
        }

        .status-pill {
            display: inline-block;
            margin-top: 5px;
            padding: 3px 7px;
            border-radius: 10px;
            font-size: 8px;
            letter-spacing: .4px;
        }

        .status-top {
            color: #4de0a1;
            background: rgba(77, 224, 161, .08);
        }

        .status-improvement {
            color: #ffc45b;
            background: rgba(255, 196, 91, .08);
        }

        .status-risk {
            color: #ff6877;
            background: rgba(255, 104, 119, .08);
        }

        /* HEATMAP */

        .heatmap-wrapper {
            overflow-x: auto;
            padding: 18px;
        }

        .heatmap {
            min-width: 850px;
        }

        .heat-row {
            display: grid;
            grid-template-columns: 210px repeat(12, 1fr);
            gap: 5px;
            margin-bottom: 5px;
        }

        .heat-name {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 7px;
            min-width: 0;
        }

        .heat-name strong {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 10px;
        }

        .heat-name span {
            margin-top: 2px;
            color: #607994;
            font-size: 8px;
        }

        .heat-month {
            padding: 8px 4px;
            text-align: center;
            color: #607994;
            font-size: 9px;
        }

        .heat-cell {
            min-height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            font-size: 9px;
            font-weight: 700;
            background: rgba(88, 108, 130, .08);
            color: #607994;
        }

        .heat-good {
            background: rgba(77, 224, 161, .15);
            color: #5ee6aa;
        }

        .heat-amber {
            background: rgba(255, 196, 91, .14);
            color: #ffc45b;
        }

        .heat-risk {
            background: rgba(255, 104, 119, .14);
            color: #ff6877;
        }

        /* FOOTER */

        .data-note {
            margin-top: 18px;
            color: #4f6680;
            font-size: 10px;
            text-align: right;
        }

        @media (max-width: 1200px) {
            .intelligence-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .filters {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                border-right: 0;
                border-bottom: 1px solid rgba(86, 169, 255, .13);
            }

            .app {
                display: block;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 22px;
            }

            .change-grid,
            .league {
                grid-template-columns: 1fr;
            }

            .projection-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 16px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .filters,
            .intelligence-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .live-dot {
                animation: none;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            <h1>CC PERFORMANCE</h1>
            <span>INTELLIGENCE SYSTEM</span>
        </div>

        <div class="nav-title">MAIN</div>

        <a href="{{ route('dashboard') }}" class="nav-item">
            Dashboard
        </a>

        <a href="{{ route('performance') }}" class="nav-item">
            Performance
        </a>

        <a href="{{ route('counsellors') }}" class="nav-item">
            Counsellors
        </a>

        <a href="{{ route('teams') }}" class="nav-item">
            CC Teams
        </a>

        <a href="{{ route('reports') }}" class="nav-item active">
            Reports
        </a>

        <div class="nav-title">DATA</div>

        <a href="{{ route('uploads') }}" class="nav-item">
            Upload Excel
        </a>

        <a href="{{ route('uploads') }}" class="nav-item">
            Upload History
        </a>

    </aside>


    <!-- MAIN -->

    <main class="main">

        <div class="topbar">

            <div class="page-title">
                <h2>Performance Intelligence</h2>
                <p>Management-level insights from your CC performance data.</p>
            </div>

            <div style="display:flex;align-items:center;gap:18px;">
                <a href="{{ route('reports.pdf', [
                    'academic_year' => $selectedAcademicYear,
                    'month' => $selectedMonth,
                    'team' => $selectedTeam,
                    'counsellor' => $selectedCounsellor,
                ]) }}" style="display:inline-flex;align-items:center;gap:8px;padding:9px 13px;border:1px solid rgba(86,169,255,.18);border-radius:9px;background:rgba(72,142,255,.08);color:#b9d8ff;text-decoration:none;font-size:11px;font-weight:700;letter-spacing:.3px;">
                    ↓ Download PDF
                </a>
                <div class="live">
                    <div class="live-dot"></div>
                    LIVE DATA
                </div>
            </div>

        </div>


        <!-- FILTERS -->

        <form
            method="GET"
            action="{{ route('reports') }}"
            class="filters"
        >

            <div class="filter">
                <label>Academic Year</label>

                <select
                    name="academic_year"
                    onchange="this.form.submit()"
                >

                <option value="">
                    All Academic Years
                </option>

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
                        All Available Months
                    </option>

                    @foreach($availableMonths as $month)

                        <option
                            value="{{ $month }}"
                            {{ $selectedMonth === $month ? 'selected' : '' }}
                        >
                            {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter">

                <label>CC Team</label>

                <select
                    name="team"
                    onchange="document.getElementById('report-counsellor').value=''; this.form.submit()"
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


            <div class="filter">

                <label>Counsellor</label>

                <select
                    id="report-counsellor"
                    name="counsellor"
                    onchange="this.form.submit()"
                >

                    <option value="">
                        All Counsellors
                    </option>

                    @foreach($counsellors as $counsellor)

                        <option
                            value="{{ $counsellor->id }}"
                            {{ (string)$selectedCounsellor === (string)$counsellor->id ? 'selected' : '' }}
                        >
                            {{ $counsellor->name }}
                        </option>

                    @endforeach

                </select>

            </div>

        </form>


        <!-- INTELLIGENCE SUMMARY -->

        <div class="section-heading">

            <h3>Intelligence Summary</h3>

            <span>
                {{ $periodLabel }}
            </span>

        </div>


        <div class="intelligence-grid">

            <div class="intel-card">

                <div class="intel-label">
                    Overall Achievement
                </div>

                <div class="intel-value
                    {{ $currentSummary['percentage'] >= 90
                        ? 'good'
                        : ($currentSummary['percentage'] >= 60
                            ? 'amber'
                            : 'risk') }}"
                >
                    {{ number_format($currentSummary['percentage'], 1) }}%
                </div>

                <div class="intel-sub">
                    Achieved against target
                </div>

            </div>


            <div class="intel-card">

                <div class="intel-label">
                    Target Gap
                </div>

                <div class="intel-value amber">
                    {{ number_format($currentSummary['gap']) }}
                </div>

                <div class="intel-sub">
                    Applications remaining
                </div>

            </div>


            <div class="intel-card">

                <div class="intel-label">
                    Projected Achievement
                </div>

                <div class="intel-value
                    {{ $projection['status'] === 'good'
                        ? 'good'
                        : ($projection['status'] === 'amber'
                            ? 'amber'
                            : ($projection['status'] === 'risk'
                                ? 'risk'
                                : '')) }}"
                >
                    @if($projection['available'])
                        {{ number_format($projection['projected'], 1) }}%
                    @else
                        —
                    @endif
                </div>

                <div class="intel-sub">
                    @if($projection['available'])
                        Completed monthly result
                    @else
                        Select a specific month
                    @endif
                </div>

            </div>


            <div class="intel-card">

                <div class="intel-label">
                    Counsellors Needing Attention
                </div>

                <div class="intel-value risk">
                    {{ number_format($currentSummary['risk']) }}
                </div>

                <div class="intel-sub">
                    Below 60% achievement
                </div>

            </div>

        </div>


        <!-- PROJECTION -->

        <div class="projection">

            <div class="projection-top">

                <div class="projection-title">
                    Target Projection
                </div>

                <div class="projection-status
                    {{ $projection['status'] }}"
                >
                    {{ $projection['status_text'] }}
                </div>

            </div>

            <div class="projection-stats">

                <div class="projection-stat">
                    <label>Current Achieved</label>
                    <strong>
                        {{ number_format($currentSummary['achieved']) }}
                    </strong>
                </div>

                <div class="projection-stat">
                    <label>Monthly Result</label>
                    <strong>
                        @if($projection['available'])
                            {{ number_format($projection['projected'], 1) }}%
                        @else
                            —
                        @endif
                    </strong>
                </div>

                <div class="projection-stat">
                    <label>Monthly Achieved</label>
                    <strong>
                        @if($projection['available'])
                            {{ number_format($projection['projected_achieved']) }}
                        @else
                            —
                        @endif
                    </strong>
                </div>

                <div class="projection-stat">
                    <label>Month Target</label>
                    <strong>
                        {{ number_format($projection['target']) }}
                    </strong>
                </div>

            </div>

        </div>


        <!-- WHAT CHANGED -->

        <div class="section-heading">

            <h3>What Changed?</h3>

            <span>
                @if($previousPeriodLabel)
                    {{ $previousPeriodLabel }} → {{ $periodLabel }}
                @else
                    No previous period available
                @endif
            </span>

        </div>


        <div class="change-grid">

            <!-- IMPROVEMENTS -->

            <div class="panel">

                <div class="panel-header">
                    <h3>↑ Biggest Improvements</h3>
                    <span>Performance movement</span>
                </div>

                @forelse($movement['improvements'] as $row)

                    <div class="movement-row">

                        <div class="person">
                            {{ $row['name'] }}

                            <small>
                                {{ $row['team'] }}
                            </small>
                        </div>

                        <div class="movement-score">

                            {{ number_format($row['previous'], 1) }}%
                            →
                            {{ number_format($row['current'], 1) }}%

                        </div>

                        <div class="movement-arrow up">

                            +{{ number_format($row['movement'], 1) }} pp

                        </div>

                    </div>

                @empty

                    <div class="empty">
                        No previous-period comparison available.
                    </div>

                @endforelse

            </div>


            <!-- DECLINES -->

            <div class="panel">

                <div class="panel-header">
                    <h3>↓ Biggest Declines</h3>
                    <span>Requires attention</span>
                </div>

                @forelse($movement['declines'] as $row)

                    <div class="movement-row">

                        <div class="person">
                            {{ $row['name'] }}

                            <small>
                                {{ $row['team'] }}
                            </small>
                        </div>

                        <div class="movement-score">

                            {{ number_format($row['previous'], 1) }}%
                            →
                            {{ number_format($row['current'], 1) }}%

                        </div>

                        <div class="movement-arrow down">

                            {{ number_format($row['movement'], 1) }} pp

                        </div>

                    </div>

                @empty

                    <div class="empty">
                        No previous-period comparison available.
                    </div>

                @endforelse

            </div>

        </div>


        <!-- PERFORMANCE LEAGUE -->

        <div class="section-heading">

            <h3>Performance League</h3>

            <span>
                Ranked by achievement
            </span>

        </div>


        <div class="league">

            <div class="panel">

                <div class="panel-header">

                    <h3>Current Rankings</h3>

                    <span>
                        {{ $performanceLeague->count() }} counsellors
                    </span>

                </div>


                @forelse($performanceLeague->take(10) as $row)

                    <div class="league-row">

                        <div class="rank
                            {{ $row['rank'] === 1 ? 'first' : '' }}"
                        >
                            #{{ $row['rank'] }}
                        </div>

                        <div class="league-name">

                            {{ $row['name'] }}

                            <small>
                                {{ $row['team'] }}

                                <span class="status-pill
                                    status-{{ $row['status'] }}"
                                >
                                    {{ $row['status_text'] }}
                                </span>
                            </small>

                        </div>

                        <div class="league-score
                            {{ $row['status'] === 'top'
                                ? 'good'
                                : ($row['status'] === 'improvement'
                                    ? 'amber'
                                    : 'risk') }}"
                        >
                            {{ number_format($row['percentage'], 1) }}%
                        </div>

                    </div>

                @empty

                    <div class="empty">
                        No performance data available.
                    </div>

                @endforelse

            </div>


            <div class="panel">

                <div class="panel-header">

                    <h3>Performance Distribution</h3>

                    <span>
                        Current period
                    </span>

                </div>


                <div style="padding: 22px;">

                    <div style="margin-bottom:20px;">

                        <div style="display:flex;justify-content:space-between;font-size:11px;">
                            <span>Top Performers</span>
                            <strong class="good">
                                {{ $currentSummary['top'] }}
                            </strong>
                        </div>

                        <div style="height:7px;background:rgba(255,255,255,.05);border-radius:10px;margin-top:8px;overflow:hidden;">
                            <div
                                style="
                                    height:100%;
                                    width:{{ $currentSummary['counsellors'] > 0
                                        ? min(($currentSummary['top'] / $currentSummary['counsellors']) * 100, 100)
                                        : 0 }}%;
                                    background:#4de0a1;
                                "
                            ></div>
                        </div>

                    </div>


                    <div style="margin-bottom:20px;">

                        <div style="display:flex;justify-content:space-between;font-size:11px;">
                            <span>Needs Improvement</span>
                            <strong class="amber">
                                {{ $currentSummary['improvement'] }}
                            </strong>
                        </div>

                        <div style="height:7px;background:rgba(255,255,255,.05);border-radius:10px;margin-top:8px;overflow:hidden;">
                            <div
                                style="
                                    height:100%;
                                    width:{{ $currentSummary['counsellors'] > 0
                                        ? min(($currentSummary['improvement'] / $currentSummary['counsellors']) * 100, 100)
                                        : 0 }}%;
                                    background:#ffc45b;
                                "
                            ></div>
                        </div>

                    </div>


                    <div>

                        <div style="display:flex;justify-content:space-between;font-size:11px;">
                            <span>At Risk</span>
                            <strong class="risk">
                                {{ $currentSummary['risk'] }}
                            </strong>
                        </div>

                        <div style="height:7px;background:rgba(255,255,255,.05);border-radius:10px;margin-top:8px;overflow:hidden;">
                            <div
                                style="
                                    height:100%;
                                    width:{{ $currentSummary['counsellors'] > 0
                                        ? min(($currentSummary['risk'] / $currentSummary['counsellors']) * 100, 100)
                                        : 0 }}%;
                                    background:#ff6877;
                                "
                            ></div>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- ACADEMIC YEAR HEATMAP -->

        <div class="section-heading">

            <h3>Academic Year Performance Heatmap</h3>

            <span>
                {{ $academicYearRecord?->name ?? 'Academic Year' }}
            </span>

        </div>


        <div class="panel">

            <div class="heatmap-wrapper">

                @if($heatmap['rows']->isEmpty())

                    <div class="empty">
                        No academic-year performance data available.
                    </div>

                @else

                    <div class="heatmap">

                        <!-- MONTH HEADERS -->

                        <div class="heat-row">

                            <div></div>

                            @foreach($heatmap['months'] as $month)

                                <div class="heat-month">
                                    {{ $month['label'] }}
                                </div>

                            @endforeach

                        </div>


                        <!-- COUNSELLORS -->

                        @foreach($heatmap['rows'] as $row)

                            <div class="heat-row">

                                <div class="heat-name">

                                    <strong>
                                        {{ $row['name'] }}
                                    </strong>

                                    <span>
                                        {{ $row['team'] }}
                                    </span>

                                </div>


                                @foreach($heatmap['months'] as $month)

                                    @php
                                        $cell = $row['cells'][$month['key']] ?? null;

                                        if (!$cell) {
                                            $heatClass = '';
                                            $heatText = '—';
                                        } elseif ($cell['percentage'] >= 90) {
                                            $heatClass = 'heat-good';
                                            $heatText = number_format($cell['percentage'], 0) . '%';
                                        } elseif ($cell['percentage'] >= 60) {
                                            $heatClass = 'heat-amber';
                                            $heatText = number_format($cell['percentage'], 0) . '%';
                                        } else {
                                            $heatClass = 'heat-risk';
                                            $heatText = number_format($cell['percentage'], 0) . '%';
                                        }
                                    @endphp

                                    <div
                                        class="heat-cell {{ $heatClass }}"
                                        title="{{ $month['full_label'] }} — {{ $row['name'] }}"
                                    >
                                        {{ $heatText }}
                                    </div>

                                @endforeach

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

        </div>


        <div class="data-note">
            Intelligence generated from uploaded CC performance records.
        </div>

    </main>

</div>

</body>
</html>