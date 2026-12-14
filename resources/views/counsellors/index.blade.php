<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Counsellors | CC Team Performance
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: #f8fafc;
            color: #0f172a;
            font-family:
                Inter,
                ui-sans-serif,
                system-ui,
                -apple-system,
                BlinkMacSystemFont,
                "Segoe UI",
                sans-serif;
        }

        a {
            color: inherit;
        }

        .page {
            width: 100%;
            max-width: 1480px;
            margin: 0 auto;
            padding: 34px;
        }

        /* =========================================================
           HEADER
        ========================================================= */

        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 24px;
        }

        .eyebrow {
            margin-bottom: 7px;
            color: #2563eb;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .page-title {
            margin: 0;
            color: #0f172a;
            font-size: 30px;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -.7px;
        }

        .page-subtitle {
            margin: 8px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            min-height: 38px;
            padding: 0 13px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                transform .2s ease;
        }

        .back-link:hover {
            border-color: #cbd5e1;
            box-shadow: 0 5px 18px rgba(15, 23, 42, .06);
            transform: translateY(-1px);
        }

        /* =========================================================
           FILTERS
        ========================================================= */

        .filter-box {
            margin-bottom: 22px;
            padding: 18px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .filter-grid {
            display: grid;
            grid-template-columns:
                repeat(4, minmax(0, 1fr))
                auto;
            gap: 13px;
            align-items: end;
        }

        .field label {
            display: block;
            margin-bottom: 7px;
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .75px;
            text-transform: uppercase;
        }

        .field select {
            width: 100%;
            min-height: 40px;
            padding: 9px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
            font-family: inherit;
            font-size: 12px;
            cursor: pointer;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .field select:hover {
            border-color: #cbd5e1;
            background: #fff;
        }

        .field select:focus {
            border-color: #93c5fd;
            background: #fff;
            box-shadow:
                0 0 0 3px rgba(37, 99, 235, .08);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .button {
            min-height: 40px;
            padding: 0 17px;
            border: 0;
            border-radius: 9px;
            background: #2563eb;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition:
                background .2s ease,
                transform .2s ease,
                box-shadow .2s ease;
        }

        .button:hover {
            background: #1d4ed8;
            box-shadow: 0 7px 18px rgba(37, 99, 235, .18);
            transform: translateY(-1px);
        }

        .reset-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 13px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
        }

        .reset-button:hover {
            border-color: #cbd5e1;
            color: #334155;
        }

        /* =========================================================
           SECTION
        ========================================================= */

        .section-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin: 25px 0 12px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: -.15px;
        }

        .section-heading p {
            margin: 4px 0 0;
            color: #94a3b8;
            font-size: 11px;
        }

        .section-meta {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
        }

        /* =========================================================
           CURRENT COUNSELLOR TABLE
        ========================================================= */

        .table-box {
            overflow: hidden;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 12px 15px;
            border-bottom: 1px solid #e5e7eb;
            background: #f8fafc;
            color: #64748b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .65px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        td {
            padding: 13px 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 11px;
            vertical-align: middle;
            white-space: nowrap;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr {
            transition: background .18s ease;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .rank {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 600;
        }

        .counsellor-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #0f172a;
            font-weight: 650;
            text-decoration: none;
        }

        .counsellor-link:hover {
            color: #2563eb;
        }

        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 29px;
            height: 29px;
            flex: 0 0 29px;
            border: 1px solid #dbeafe;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 10px;
            font-weight: 700;
        }

        .team-text {
            color: #64748b;
            font-size: 10px;
        }

        .number {
            font-variant-numeric: tabular-nums;
        }

        .achievement {
            font-weight: 700;
        }

        .green {
            color: #16a34a;
        }

        .orange {
            color: #d97706;
        }

        .red {
            color: #dc2626;
        }

        .blue {
            color: #2563eb;
        }

        .status {
            display: inline-flex;
            align-items: center;
            min-height: 25px;
            padding: 0 9px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-top {
            background: #ecfdf5;
            color: #15803d;
        }

        .status-improvement {
            background: #fffbeb;
            color: #b45309;
        }

        .status-risk {
            background: #fef2f2;
            color: #dc2626;
        }

        /* =========================================================
           PROFILE
        ========================================================= */

        .profile-box {
            margin-top: 22px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .profile-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            padding: 21px;
            border-bottom: 1px solid #eef2f7;
        }

        .profile-identity {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .profile-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            flex: 0 0 50px;
            border: 1px solid #dbeafe;
            border-radius: 13px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 16px;
            font-weight: 750;
        }

        .profile-name {
            margin: 0;
            color: #0f172a;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -.3px;
        }

        .profile-team {
            margin-top: 5px;
            color: #64748b;
            font-size: 11px;
        }

        .active-badge {
            display: inline-flex;
            align-items: center;
            min-height: 27px;
            padding: 0 10px;
            border-radius: 999px;
            background: #ecfdf5;
            color: #15803d;
            font-size: 9px;
            font-weight: 700;
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 11px;
            padding: 17px 21px 21px;
        }

        .detail {
            min-width: 0;
            padding: 13px;
            border: 1px solid #eef2f7;
            border-radius: 10px;
            background: #f8fafc;
        }

        .detail-label {
            color: #94a3b8;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
        }

        .detail-value {
            margin-top: 6px;
            overflow: hidden;
            color: #334155;
            font-size: 11px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* =========================================================
           KPI CARDS
        ========================================================= */

        .kpis {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 13px;
        }

        .card {
            position: relative;
            overflow: hidden;
            min-height: 105px;
            padding: 17px;
            border: 1px solid #e5e7eb;
            border-radius: 13px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: #2563eb;
            opacity: .9;
        }

        .card-label {
            color: #64748b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .75px;
            text-transform: uppercase;
        }

        .card-value {
            margin-top: 10px;
            color: #0f172a;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -.4px;
        }

        /* =========================================================
           EMPTY
        ========================================================= */

        .empty {
            padding: 55px 25px;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            text-align: center;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .empty-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin: 0 auto 12px;
            border-radius: 11px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 17px;
            font-weight: 700;
        }

        .empty h3 {
            margin: 0;
            color: #0f172a;
            font-size: 16px;
            font-weight: 700;
        }

        .empty p {
            max-width: 520px;
            margin: 7px auto 0;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.5;
        }

        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1200px) {

            .filter-grid {
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                grid-column: span 2;
            }

            .kpis {
                grid-template-columns:
                    repeat(3, 1fr);
            }

            .profile-details {
                grid-template-columns:
                    repeat(2, 1fr);
            }

        }

        @media (max-width: 800px) {

            .page {
                padding: 20px;
            }

            .topbar {
                flex-direction: column;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                grid-column: auto;
            }

            .kpis {
                grid-template-columns:
                    repeat(2, 1fr);
            }

            .profile-top {
                flex-direction: column;
            }

        }

        @media (max-width: 560px) {

            .page {
                padding: 15px;
            }

            .page-title {
                font-size: 25px;
            }

            .kpis {
                grid-template-columns: 1fr;
            }

            .profile-details {
                grid-template-columns: 1fr;
            }

            .filter-actions {
                flex-direction: column;
            }

            .button,
            .reset-button {
                width: 100%;
            }

        }

    </style>

</head>

<body>

<div class="page">

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <div class="topbar">

        <div>

            <div class="eyebrow">
                CC Team Performance
            </div>

            <h1 class="page-title">
                Counsellors
            </h1>

            <p class="page-subtitle">
                Current counsellor roster, individual profiles and performance analytics.
            </p>

        </div>

        <a
            href="{{ route('dashboard') }}"
            class="back-link"
        >
            ← Dashboard
        </a>

    </div>


    {{-- =========================================================
         FILTERS
    ========================================================== --}}

    <div class="filter-box">

        <form
            method="GET"
            action="{{ route('counsellors') }}"
        >

            <div class="filter-grid">

                {{-- Academic Year --}}

                <div class="field">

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
                                @selected(
                                    $selectedAcademicYearId &&
                                    (int) $selectedAcademicYearId === (int) $year->id
                                )
                            >
                                {{ $year->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Month --}}

                <div class="field">

                    <label for="month">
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

                            @php
                                $monthLabel = \Carbon\Carbon::createFromFormat(
                                    'Y-m',
                                    $month
                                )->format('F Y');
                            @endphp

                            <option
                                value="{{ $month }}"
                                @selected($selectedMonth === $month)
                            >
                                {{ $monthLabel }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- CC Team --}}

                <div class="field">

                    <label for="team">
                        CC Team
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
                                @selected(
                                    $selectedTeamId &&
                                    (int) $selectedTeamId === (int) $team->id
                                )
                            >
                                {{ $team->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Counsellor --}}

                <div class="field">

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

                        @foreach($counsellors as $counsellor)

                            <option
                                value="{{ $counsellor->id }}"
                                @selected(
                                    $selectedCounsellorId &&
                                    (int) $selectedCounsellorId === (int) $counsellor->id
                                )
                            >
                                {{ $counsellor->name }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Actions --}}

                <div class="filter-actions">

                    <button
                        type="submit"
                        class="button"
                    >
                        Apply
                    </button>

                    <a
                        href="{{ route('counsellors') }}"
                        class="reset-button"
                    >
                        Reset
                    </a>

                </div>

            </div>

        </form>

    </div>


    {{-- =========================================================
         CURRENT COUNSELLOR TABLE
    ========================================================== --}}

    <div class="section-heading">

        <div>

            <h2>
                Current Counsellors
            </h2>

            <p>
                Only active counsellors from the latest available roster are shown.
            </p>

        </div>

        <div class="section-meta">

            {{ $tableCounsellorCount }}
            {{ $tableCounsellorCount === 1 ? 'Counsellor' : 'Counsellors' }}

        </div>

    </div>


    @if($counsellorRows->isNotEmpty())

        <div class="table-box">

            <div class="table-scroll">

                <table>

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Counsellor
                            </th>

                            <th>
                                CC Team
                            </th>

                            <th>
                                Target
                            </th>

                            <th>
                                Achieved
                            </th>

                            <th>
                                Pending
                            </th>

                            <th>
                                Applications
                            </th>

                            <th>
                                Achievement
                            </th>

                            <th>
                                Status
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($counsellorRows as $index => $row)

                            @php
                                $person = $row['counsellor'];

                                $initials = collect(
                                    preg_split('/\s+/', trim($person->name))
                                )
                                ->filter()
                                ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                ->take(2)
                                ->implode('');
                            @endphp

                            <tr>

                                <td>

                                    <span class="rank">
                                        {{ $index + 1 }}
                                    </span>

                                </td>


                                <td>

                                    <a
                                        class="counsellor-link"
                                        href="{{ route('counsellors', [
                                            'academic_year' => $selectedAcademicYearId,
                                            'month' => $selectedMonth,
                                            'team' => $selectedTeamId,
                                            'counsellor' => $person->id,
                                        ]) }}"
                                    >

                                        <span class="avatar">
                                            {{ $initials ?: '?' }}
                                        </span>

                                        <span>
                                            {{ $person->name }}
                                        </span>

                                    </a>

                                </td>


                                <td>

                                    <span class="team-text">
                                        {{ $row['team']?->name ?? '—' }}
                                    </span>

                                </td>


                                <td class="number">
                                    {{ number_format($row['target']) }}
                                </td>


                                <td class="number">

                                    <strong>
                                        {{ number_format($row['achieved']) }}
                                    </strong>

                                </td>


                                <td class="number">
                                    {{ number_format($row['pending']) }}
                                </td>


                                <td class="number blue">
                                    {{ number_format($row['applications']) }}
                                </td>


                                <td>

                                    <span
                                        class="achievement
                                        @if($row['percentage'] >= 90)
                                            green
                                        @elseif($row['percentage'] >= 60)
                                            orange
                                        @else
                                            red
                                        @endif
                                        "
                                    >
                                        {{ number_format($row['percentage'], 1) }}%
                                    </span>

                                </td>


                                <td>

                                    @if($row['status'] === 'Top')

                                        <span class="status status-top">
                                            Top
                                        </span>

                                    @elseif($row['status'] === 'Needs Improvement')

                                        <span class="status status-improvement">
                                            Needs Improvement
                                        </span>

                                    @else

                                        <span class="status status-risk">
                                            At Risk
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @else

        <div class="empty">

            <div class="empty-icon">
                !
            </div>

            <h3>
                No Counsellor Data
            </h3>

            <p>
                No current counsellor performance records match the selected
                Academic Year, Month and CC Team filters.
            </p>

        </div>

    @endif


    {{-- =========================================================
         SELECTED PROFILE
    ========================================================== --}}

    @if($selectedCounsellor)

        <div
            class="section-heading"
            id="profile"
        >

            <div>

                <h2>
                    Counsellor Profile
                </h2>

                <p>
                    Individual details and performance history.
                </p>

            </div>

        </div>


        <div class="profile-box">

            <div class="profile-top">

                <div class="profile-identity">

                    @php
                        $profileInitials = collect(
                            preg_split(
                                '/\s+/',
                                trim($selectedCounsellor->name)
                            )
                        )
                        ->filter()
                        ->map(
                            fn($word) =>
                            strtoupper(
                                substr($word, 0, 1)
                            )
                        )
                        ->take(2)
                        ->implode('');
                    @endphp

                    <div class="profile-avatar">
                        {{ $profileInitials ?: '?' }}
                    </div>

                    <div>

                        <h2 class="profile-name">
                            {{ $selectedCounsellor->name }}
                        </h2>

                        <div class="profile-team">
                            {{ $selectedCounsellor->team?->name ?? 'No Team Assigned' }}
                        </div>

                    </div>

                </div>


                <span class="active-badge">
                    Active
                </span>

            </div>


            <div class="profile-details">

                <div class="detail">

                    <div class="detail-label">
                        Agency
                    </div>

                    <div class="detail-value">
                        {{ $selectedCounsellor->agency_name ?: '—' }}
                    </div>

                </div>


                <div class="detail">

                    <div class="detail-label">
                        DOJ
                    </div>

                    <div class="detail-value">

                        @if($selectedCounsellor->doj)

                            {{ $selectedCounsellor->doj->format('d M Y') }}

                        @else

                            —

                        @endif

                    </div>

                </div>


                <div class="detail">

                    <div class="detail-label">
                        Email
                    </div>

                    <div class="detail-value">
                        {{ $selectedCounsellor->email ?: '—' }}
                    </div>

                </div>


                <div class="detail">

                    <div class="detail-label">
                        Acknowledgment
                    </div>

                    <div class="detail-value">
                        {{ $selectedCounsellor->acknowledgment ?: '—' }}
                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             PERFORMANCE SUMMARY
        ====================================================== --}}

        <div class="section-heading">

            <div>

                <h2>
                    Performance Summary
                </h2>

                <p>
                    {{ $selectedMonth === 'overall'
                        ? 'All available months'
                        : \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y')
                    }}
                </p>

            </div>

        </div>


        <div class="kpis">

            <div class="card">

                <div class="card-label">
                    Total Target
                </div>

                <div class="card-value">
                    {{ number_format($totalTarget) }}
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Achieved
                </div>

                <div class="card-value green">
                    {{ number_format($totalAchieved) }}
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Pending
                </div>

                <div class="card-value orange">
                    {{ number_format($totalPending) }}
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Applications
                </div>

                <div class="card-value blue">
                    {{ number_format($totalApplications) }}
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Achievement
                </div>

                <div
                    class="card-value
                    @if($achievementPercentage >= 90)
                        green
                    @elseif($achievementPercentage >= 60)
                        orange
                    @else
                        red
                    @endif
                    "
                >
                    {{ number_format($achievementPercentage, 1) }}%
                </div>

            </div>

        </div>


        {{-- =====================================================
             MONTHLY PERFORMANCE
        ====================================================== --}}

        <div class="section-heading">

            <div>

                <h2>
                    Monthly Performance
                </h2>

                <p>
                    Performance records available for the selected counsellor.
                </p>

            </div>

        </div>


        @if($performance->isNotEmpty())

            <div class="table-box">

                <div class="table-scroll">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Month
                                </th>

                                <th>
                                    Target
                                </th>

                                <th>
                                    Achieved
                                </th>

                                <th>
                                    Pending
                                </th>

                                <th>
                                    Applications
                                </th>

                                <th>
                                    Achievement
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($performance as $index => $row)

                                <tr>

                                    <td>
                                        <span class="rank">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>


                                    <td>

                                        <strong>
                                            {{ $row['month'] }}
                                        </strong>

                                    </td>


                                    <td class="number">
                                        {{ number_format($row['target']) }}
                                    </td>


                                    <td class="number">

                                        <strong>
                                            {{ number_format($row['achieved']) }}
                                        </strong>

                                    </td>


                                    <td class="number">
                                        {{ number_format($row['pending']) }}
                                    </td>


                                    <td class="number blue">
                                        {{ number_format($row['applications']) }}
                                    </td>


                                    <td>

                                        <span
                                            class="achievement
                                            @if($row['achievement_percentage'] >= 90)
                                                green
                                            @elseif($row['achievement_percentage'] >= 60)
                                                orange
                                            @else
                                                red
                                            @endif
                                            "
                                        >
                                            {{ number_format($row['achievement_percentage'], 1) }}%
                                        </span>

                                    </td>


                                    <td>

                                        @if($row['status'] === 'Top')

                                            <span class="status status-top">
                                                Top
                                            </span>

                                        @elseif($row['status'] === 'Needs Improvement')

                                            <span class="status status-improvement">
                                                Needs Improvement
                                            </span>

                                        @else

                                            <span class="status status-risk">
                                                At Risk
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        @else

            <div class="empty">

                <div class="empty-icon">
                    —
                </div>

                <h3>
                    No Performance Data
                </h3>

                <p>
                    No performance records were found for this counsellor
                    using the selected Academic Year, Month and Team filters.
                </p>

            </div>

        @endif

    @else

        {{-- =====================================================
             NO PROFILE SELECTED
        ====================================================== --}}

        <div class="section-heading">

            <div>

                <h2>
                    Counsellor Profile
                </h2>

                <p>
                    Select a counsellor from the table to open their profile.
                </p>

            </div>

        </div>


        <div class="empty">

            <div class="empty-icon">
                →
            </div>

            <h3>
                Select a Counsellor
            </h3>

            <p>
                Click any counsellor's name above to view their profile,
                employee details, performance summary and monthly history.
            </p>

        </div>

    @endif

</div>



    @auth
        @include('notes.widget')
    @endauth

</body>

</html>