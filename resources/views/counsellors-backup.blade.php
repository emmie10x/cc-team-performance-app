<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Counsellors | CC Team Performance</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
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

        body {
            overflow-x: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button,
        select {
            font: inherit;
        }

        /* ============================================================
           LAYOUT
        ============================================================ */

        .app-shell {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 236px;
            min-width: 236px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            height: 72px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid #eef2f7;
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
        }

        .brand-text {
            min-width: 0;
        }

        .brand-title {
            margin: 0;
            color: #0f172a;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.15;
        }

        .brand-subtitle {
            margin-top: 3px;
            color: #94a3b8;
            font-size: 9px;
            line-height: 1.2;
        }

        .sidebar-nav {
            padding: 18px 12px;
            overflow-y: auto;
        }

        .nav-section-title {
            padding: 0 10px;
            margin: 0 0 8px;
            color: #94a3b8;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .9px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            min-height: 40px;
            padding: 9px 10px;
            margin-bottom: 4px;
            border-radius: 9px;
            color: #64748b;
            font-size: 11px;
            font-weight: 500;
            transition:
                background .18s ease,
                color .18s ease,
                transform .18s ease;
        }

        .nav-item:hover {
            background: #f8fafc;
            color: #334155;
        }

        .nav-item.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 650;
        }

        .nav-icon {
            width: 18px;
            min-width: 18px;
            display: grid;
            place-items: center;
            font-size: 13px;
            line-height: 1;
        }

        .nav-label {
            white-space: nowrap;
        }

        .main {
            width: calc(100% - 236px);
            margin-left: 236px;
            min-height: 100vh;
            padding: 28px;
        }

        .page-shell {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
        }

        /* ============================================================
           HEADER
        ============================================================ */

        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .page-heading {
            min-width: 0;
        }

        .eyebrow {
            margin-bottom: 6px;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .page-title {
            margin: 0;
            color: #0f172a;
            font-size: 28px;
            font-weight: 650;
            line-height: 1.15;
            letter-spacing: -0.03em;
        }

        .page-subtitle {
            margin: 7px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.5;
        }

        .current-roster-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, .08);
        }

        /* ============================================================
           FILTERS
        ============================================================ */

        .filters {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .filter {
            min-width: 0;
        }

        .filter label {
            display: block;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .8px;
            margin-bottom: 7px;
        }

        .filter select {
            width: 100%;
            min-height: 40px;
            background: #f8fafc;
            color: #0f172a;
            border: 1px solid #e2e8f0;
            padding: 10px 12px;
            border-radius: 9px;
            outline: none;
            font-size: 12px;
            font-weight: 400;
            cursor: pointer;
            transition:
                border-color .2s ease,
                box-shadow .2s ease,
                background .2s ease;
        }

        .filter select:hover {
            border-color: #cbd5e1;
            background: #fff;
        }

        .filter select:focus {
            border-color: #93c5fd;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
        }

        .filter-help {
            margin-top: 6px;
            color: #94a3b8;
            font-size: 10px;
        }

        .filter-actions {
            display: flex;
            align-items: flex-end;
        }

        .clear-filters {
            width: 100%;
            min-height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            transition:
                border-color .18s ease,
                color .18s ease,
                background .18s ease;
        }

        .clear-filters:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }

        /* ============================================================
           PROFILE
        ============================================================ */

        .profile-card {
            background: #fff;
            border: 1px solid #dbe3ef;
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .05);
        }

        .profile-top {
            padding: 20px;
            border-bottom: 1px solid #eef2f7;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }

        .profile-identity {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .avatar {
            width: 52px;
            height: 52px;
            flex: 0 0 52px;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 17px;
            font-weight: 700;
            border: 1px solid #dbeafe;
        }

        .profile-name {
            margin: 0;
            color: #0f172a;
            font-size: 19px;
            font-weight: 650;
            line-height: 1.2;
        }

        .profile-team {
            margin-top: 5px;
            color: #64748b;
            font-size: 11px;
        }

        .profile-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 9px;
            border-radius: 8px;
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #15803d;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }

        .profile-detail {
            padding: 16px 20px;
            border-right: 1px solid #eef2f7;
        }

        .profile-detail:last-child {
            border-right: none;
        }

        .detail-label {
            color: #94a3b8;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            margin-bottom: 6px;
        }

        .detail-value {
            color: #334155;
            font-size: 12px;
            line-height: 1.4;
            word-break: break-word;
        }

        /* ============================================================
           SECTION HEADERS
        ============================================================ */

        .section-title-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 12px;
        }

        .section-title {
            margin: 0;
            color: #0f172a;
            font-size: 14px;
            font-weight: 650;
        }

        .section-caption {
            margin-top: 4px;
            color: #94a3b8;
            font-size: 10px;
        }

        /* ============================================================
           KPI CARDS
        ============================================================ */

        .kpis {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .card {
            position: relative;
            overflow: hidden;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
            transition:
                transform .22s ease,
                box-shadow .22s ease,
                border-color .22s ease;
        }

        .card:hover {
            transform: translateY(-1px);
            border-color: #dbe3ef;
            box-shadow: 0 8px 20px rgba(15, 23, 42, .06);
        }

        .card::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 3px;
            background: #2563eb;
            opacity: .9;
        }

        .card-label {
            color: #64748b;
            font-size: 9px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .card-value {
            margin-top: 9px;
            color: #0f172a;
            font-size: 25px;
            font-weight: 650;
            line-height: 1.1;
            letter-spacing: -.03em;
        }

        .card-small {
            margin-top: 6px;
            color: #94a3b8;
            font-size: 10px;
            line-height: 1.4;
        }

        /* ============================================================
           CONSOLIDATED PERFORMANCE
        ============================================================ */

        .consolidation-card {
            background: #fff;
            border: 1px solid #dbe3ef;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .consolidation-header {
            padding: 16px 18px;
            border-bottom: 1px solid #eef2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .consolidation-heading {
            min-width: 0;
        }

        .consolidation-selector {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .consolidation-selector label {
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .7px;
            white-space: nowrap;
        }

        .consolidation-selector select {
            min-width: 125px;
            min-height: 36px;
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
            color: #334155;
            font-size: 11px;
            outline: none;
        }

        .consolidation-period {
            padding: 12px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #eef2f7;
            color: #64748b;
            font-size: 10px;
        }

        .consolidation-period strong {
            color: #334155;
            font-weight: 650;
        }

        .consolidation-kpis {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 0;
            border-bottom: 1px solid #eef2f7;
        }

        .consolidation-kpi {
            padding: 17px 18px;
            border-right: 1px solid #eef2f7;
        }

        .consolidation-kpi:last-child {
            border-right: none;
        }

        .consolidation-kpi-label {
            color: #94a3b8;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
        }

        .consolidation-kpi-value {
            margin-top: 7px;
            color: #0f172a;
            font-size: 19px;
            font-weight: 650;
            line-height: 1.15;
            font-variant-numeric: tabular-nums;
        }

        .consolidation-table-wrap {
            overflow-x: auto;
        }

        /* ============================================================
           TABLE CARD
        ============================================================ */

        .section-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
            margin-bottom: 20px;
        }

        .section-card-header {
            padding: 16px 18px;
            border-bottom: 1px solid #eef2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .summary-pills {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .summary-pill {
            padding: 5px 8px;
            border-radius: 7px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 9px;
            font-weight: 600;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 11px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            color: #64748b;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .65px;
            text-align: left;
            white-space: nowrap;
        }

        td {
            padding: 13px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 11px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr {
            transition: background .16s ease;
        }

        tbody tr:hover {
            background: #fafcff;
        }

        .rank {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 600;
        }

        .counsellor-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #0f172a;
            font-size: 11px;
            font-weight: 650;
            cursor: pointer;
            text-align: left;
        }

        .counsellor-link:hover {
            color: #2563eb;
        }

        .mini-avatar {
            width: 28px;
            height: 28px;
            display: grid;
            place-items: center;
            flex: 0 0 28px;
            border-radius: 8px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #2563eb;
            font-size: 9px;
            font-weight: 700;
        }

        .team-name {
            color: #475569;
            font-size: 10px;
        }

        .number {
            color: #334155;
            font-variant-numeric: tabular-nums;
        }

        .percentage {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 84px;
            padding: 5px 8px;
            border-radius: 7px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-top {
            background: #f0fdf4;
            border: 1px solid #dcfce7;
            color: #15803d;
        }

        .status-improvement {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            color: #b45309;
        }

        .status-risk {
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #b91c1c;
        }

        .status-none {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #64748b;
        }

        /* ============================================================
           EMPTY STATES
        ============================================================ */

        .empty-state {
            padding: 42px 24px;
            text-align: center;
        }

        .empty-title {
            margin: 0;
            color: #334155;
            font-size: 13px;
            font-weight: 650;
        }

        .empty-text {
            margin: 6px auto 0;
            max-width: 520px;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.5;
        }

        /* ============================================================
           MOBILE
        ============================================================ */

        .mobile-menu {
            display: none;
        }

        @media (max-width: 1250px) {
            .filters {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .kpis {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .consolidation-kpis {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .consolidation-kpi:nth-child(3) {
                border-right: none;
            }

            .profile-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .profile-detail:nth-child(3) {
                border-right: none;
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
                min-width: 210px;
            }

            .main {
                width: calc(100% - 210px);
                margin-left: 210px;
                padding: 20px;
            }

            .filters {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                display: none;
            }

            .main {
                width: 100%;
                margin-left: 0;
                padding: 14px;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .kpis {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .profile-top {
                flex-direction: column;
            }

            .profile-grid {
                grid-template-columns: 1fr 1fr;
            }

            .profile-detail {
                border-right: none;
                border-bottom: 1px solid #eef2f7;
            }

            .profile-detail:last-child {
                border-bottom: none;
            }

            .consolidation-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .consolidation-kpis {
                grid-template-columns: 1fr 1fr;
            }

            .consolidation-kpi {
                border-right: none;
                border-bottom: 1px solid #eef2f7;
            }

            .consolidation-kpi:last-child {
                border-bottom: none;
            }

            .section-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .summary-pills {
                justify-content: flex-start;
            }
        }

        @media (max-width: 460px) {
            .kpis {
                grid-template-columns: 1fr;
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

            .consolidation-kpis {
                grid-template-columns: 1fr;
            }

            .page-title {
                font-size: 23px;
            }
        }
        /* ============================================================
   COUNSELLORS SIDEBAR — GLOBAL HOVER BEHAVIOUR
============================================================ */

.sidebar {
    width: 76px !important;
    min-width: 76px !important;
    transition:
        width 0.25s ease,
        box-shadow 0.25s ease;
}

.sidebar:hover {
    width: 250px !important;
    box-shadow:
        10px 0 34px rgba(15, 23, 42, 0.09);
}

.sidebar .brand-text,
.sidebar .nav-label,
.sidebar .nav-section-title {
    width: 0;
    opacity: 0;
    overflow: hidden;

    transition:
        opacity 0.15s ease,
        width 0.25s ease;
}

.sidebar:hover .brand-text,
.sidebar:hover .nav-label,
.sidebar:hover .nav-section-title {
    width: auto;
    opacity: 1;
}

.sidebar .sidebar-header {
    justify-content: center;
}

.sidebar:hover .sidebar-header {
    justify-content: flex-start;
}

.sidebar .nav-item {
    justify-content: center;
}

.sidebar:hover .nav-item {
    justify-content: flex-start;
}

.sidebar .nav-icon {
    margin-right: 0;
}

.sidebar:hover .nav-icon {
    margin-right: 12px;
}

.main {
    margin-left: 76px !important;
    width: calc(100% - 76px) !important;

    transition:
        margin-left 0.25s ease,
        width 0.25s ease;
}
    </style>
</head>

<body class="sidebar-collapsed">

<div class="app-shell">

    {{-- ============================================================
         SIDEBAR
    ============================================================= --}}
    <aside class="sidebar">

        <div class="sidebar-header">

            <div class="brand-mark">
                CC
            </div>

            <div class="brand-text">
                <div class="brand-title">
                    CC Performance
                </div>

                <div class="brand-subtitle">
                    Team Management
                </div>
            </div>

        </div>


        <nav class="sidebar-nav">

            <div class="nav-section-title">
                Main
            </div>

            <a
                href="{{ url('/dashboard') }}"
                class="nav-item"
            >
                <span class="nav-icon">⌂</span>
                <span class="nav-label">Dashboard</span>
            </a>

            <a
                href="{{ url('/performance') }}"
                class="nav-item"
            >
                <span class="nav-icon">▦</span>
                <span class="nav-label">Performance</span>
            </a>

            <a
                href="{{ url('/counsellors') }}"
                class="nav-item active"
            >
                <span class="nav-icon">◉</span>
                <span class="nav-label">Counsellors</span>
            </a>

            <a
                href="{{ url('/teams') }}"
                class="nav-item"
            >
                <span class="nav-icon">◫</span>
                <span class="nav-label">CC Teams</span>
            </a>

            <a
                href="{{ url('/reports') }}"
                class="nav-item"
            >
                <span class="nav-icon">▤</span>
                <span class="nav-label">Reports</span>
            </a>


            <div class="nav-section-title" style="margin-top: 22px;">
                Data
            </div>

            <a
                href="{{ url('/upload') }}"
                class="nav-item"
            >
                <span class="nav-icon">↑</span>
                <span class="nav-label">Upload Excel</span>
            </a>

            <a
                href="{{ url('/upload-history') }}"
                class="nav-item"
            >
                <span class="nav-icon">◷</span>
                <span class="nav-label">Upload History</span>
            </a>

        </nav>

    </aside>


    {{-- ============================================================
         MAIN
    ============================================================= --}}
    <main class="main">

        <div class="page-shell">

            {{-- ====================================================
                 PAGE HEADER
            ===================================================== --}}
            <header class="page-header">

                <div class="page-heading">

                    <div class="eyebrow">
                        CC Team Performance
                    </div>

                    <h1 class="page-title">
                        Counsellors
                    </h1>

                    <p class="page-subtitle">
                        Manage the current counsellor roster and review individual performance.
                    </p>

                </div>

                <div class="current-roster-badge">
                    <span class="status-dot"></span>
                    Current Roster
                    <strong>{{ $tableCounsellorCount }}</strong>
                </div>

            </header>


            {{-- ====================================================
                 FILTERS
            ===================================================== --}}
            <form
                method="GET"
                action="{{ route('counsellors') }}"
                id="counsellorFilters"
            >

                <div class="filters">

                    {{-- Academic Year --}}
                    <div class="filter">

                        <label for="academic_year">
                            Academic Year
                        </label>

                        <select
                            id="academic_year"
                            name="academic_year"
                            onchange="submitParentFilter('academic_year')"
                        >

                            @foreach($academicYears as $year)

                                <option
                                    value="{{ $year->id }}"
                                    @selected((string) $selectedAcademicYearId === (string) $year->id)
                                >
                                    {{ $year->name ?? ($year->start_date . ' - ' . $year->end_date) }}
                                </option>

                            @endforeach

                        </select>

                        <div class="filter-help">
                            Controls the available months and teams.
                        </div>

                    </div>


                    {{-- Month --}}
                    <div class="filter">

                        <label for="month">
                            Month
                        </label>

                        <select
                            id="month"
                            name="month"
                            onchange="submitParentFilter('month')"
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

                        <div class="filter-help">
                            Months are limited to the selected academic year.
                        </div>

                    </div>


                    {{-- Team --}}
                    <div class="filter">

                        <label for="team">
                            CC Team
                        </label>

                        <select
                            id="team"
                            name="team"
                            onchange="submitParentFilter('team')"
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
                                    @selected((string) $selectedTeamId === (string) $team->id)
                                >
                                    {{ $team->name }}
                                </option>

                            @endforeach

                        </select>

                        <div class="filter-help">
                            Teams are based on available performance data.
                        </div>

                    </div>


                    {{-- Counsellor --}}
                    <div class="filter">

                        <label for="counsellor">
                            Counsellor
                        </label>

                        <select
                            id="counsellor"
                            name="counsellor"
                            onchange="submitParentFilter('counsellor')"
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
                                    @selected((string) $selectedCounsellorId === (string) $counsellor->id)
                                >
                                    {{ $counsellor->name }}
                                </option>

                            @endforeach

                        </select>

                        <div class="filter-help">
                            Counsellors follow the selected year, month and team.
                        </div>

                    </div>


                    {{-- Reset --}}
                    <div class="filter">

                        <label>
                            Filter Control
                        </label>

                        <div class="filter-actions">

                            <a
                                href="{{ route('counsellors') }}"
                                class="clear-filters"
                            >
                                Clear Filters
                            </a>

                        </div>

                    </div>

                </div>

            </form>


            {{-- ====================================================
                 SELECTED COUNSELLOR PROFILE
            ===================================================== --}}
            @if($selectedCounsellor)

                @php

                    $profileName = trim(
                        $selectedCounsellor->name ?? ''
                    );

                    $profileInitials = collect(
                        preg_split('/\s+/', $profileName)
                    )
                    ->filter()
                    ->take(2)
                    ->map(
                        fn($part) =>
                            strtoupper(substr($part, 0, 1))
                    )
                    ->implode('');

                    if ($profileInitials === '') {
                        $profileInitials = 'C';
                    }

                @endphp


                <div class="profile-card">

                    <div class="profile-top">

                        <div class="profile-identity">

                            <div class="avatar">
                                {{ $profileInitials }}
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


                        <div class="profile-status">
                            <span class="status-dot"></span>
                            Current Counsellor
                        </div>

                    </div>


                    <div class="profile-grid">

                        <div class="profile-detail">

                            <div class="detail-label">
                                Email
                            </div>

                            <div class="detail-value">
                                {{ $selectedCounsellor->email ?: '—' }}
                            </div>

                        </div>


                        <div class="profile-detail">

                            <div class="detail-label">
                                Agency
                            </div>

                            <div class="detail-value">
                                {{ $selectedCounsellor->agency_name ?: '—' }}
                            </div>

                        </div>


                        <div class="profile-detail">

                            <div class="detail-label">
                                Date of Joining
                            </div>

                            <div class="detail-value">

                                @if($selectedCounsellor->doj)

                                    {{ \Carbon\Carbon::parse($selectedCounsellor->doj)->format('d M Y') }}

                                @else

                                    —

                                @endif

                            </div>

                        </div>


                        <div class="profile-detail">

                            <div class="detail-label">
                                Acknowledgment
                            </div>

                            <div class="detail-value">
                                {{ $selectedCounsellor->acknowledgment ?: '—' }}
                            </div>

                        </div>


                        <div class="profile-detail">

                            <div class="detail-label">
                                Status
                            </div>

                            <div class="detail-value">
                                Active / Current Roster
                            </div>

                        </div>

                    </div>

                </div>

            @endif


            {{-- ====================================================
                 SELECTED COUNSELLOR OVERVIEW
            ===================================================== --}}
            @if($selectedCounsellor)

                <div class="section-title-row">

                    <div>

                        <h3 class="section-title">
                            Performance Overview
                        </h3>

                        <div class="section-caption">
                            Performance based on the selected filters
                        </div>

                    </div>

                </div>


                <div class="kpis">

                    <div class="card">

                        <div class="card-label">
                            Target
                        </div>

                        <div class="card-value">
                            {{ number_format($totalTarget, 0) }}
                        </div>

                        <div class="card-small">
                            Total target
                        </div>

                    </div>


                    <div class="card">

                        <div class="card-label">
                            Achieved
                        </div>

                        <div class="card-value">
                            {{ number_format($totalAchieved, 0) }}
                        </div>

                        <div class="card-small">
                            Actual achievement
                        </div>

                    </div>


                    <div class="card">

                        <div class="card-label">
                            Pending
                        </div>

                        <div class="card-value">
                            {{ number_format($totalPending, 0) }}
                        </div>

                        <div class="card-small">
                            Target remaining
                        </div>

                    </div>


                    <div class="card">

                        <div class="card-label">
                            Achievement
                        </div>

                        <div
                            class="card-value percentage"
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

                        <div class="card-small">
                            Achievement percentage
                        </div>

                    </div>


                    <div class="card">

                        <div class="card-label">
                            Applications
                        </div>

                        <div class="card-value">
                            {{ number_format($totalApplications, 0) }}
                        </div>

                        <div class="card-small">
                            Applications achieved
                        </div>

                    </div>

                </div>


                {{-- =================================================
                     CONSOLIDATED 3/4 MONTH PERFORMANCE
                ================================================== --}}
                <div class="consolidation-card">

                    <div class="consolidation-header">

                        <div class="consolidation-heading">

                            <h3 class="section-title">
                                Consolidated Performance
                            </h3>

                            <div class="section-caption">
                                Review the counsellor's recent 3 or 4 month performance together.
                            </div>

                        </div>


                        <div class="consolidation-selector">

                            <label for="consolidation_period">
                                Period
                            </label>

                            <select
                                id="consolidation_period"
                                onchange="changeConsolidationPeriod(this.value)"
                            >

                                <option
                                    value="3"
                                    @selected($selectedConsolidationMonths === 3)
                                >
                                    Last 3 Months
                                </option>

                                <option
                                    value="4"
                                    @selected($selectedConsolidationMonths === 4)
                                >
                                    Last 4 Months
                                </option>

                            </select>

                        </div>

                    </div>


                    @if(
                        $selectedCounsellor &&
                        $consolidationStartMonthLabel &&
                        $consolidationEndMonthLabel
                    )

                        <div class="consolidation-period">

                            Showing consolidated performance from
                            <strong>
                                {{ $consolidationStartMonthLabel }}
                            </strong>

                            to

                            <strong>
                                {{ $consolidationEndMonthLabel }}
                            </strong>

                        </div>


                        <div class="consolidation-kpis">

                            <div class="consolidation-kpi">

                                <div class="consolidation-kpi-label">
                                    Total Target
                                </div>

                                <div class="consolidation-kpi-value">
                                    {{ number_format($consolidatedTarget, 0) }}
                                </div>

                            </div>


                            <div class="consolidation-kpi">

                                <div class="consolidation-kpi-label">
                                    Total Achieved
                                </div>

                                <div class="consolidation-kpi-value">
                                    {{ number_format($consolidatedAchieved, 0) }}
                                </div>

                            </div>


                            <div class="consolidation-kpi">

                                <div class="consolidation-kpi-label">
                                    Pending
                                </div>

                                <div class="consolidation-kpi-value">
                                    {{ number_format($consolidatedPending, 0) }}
                                </div>

                            </div>


                            <div class="consolidation-kpi">

                                <div class="consolidation-kpi-label">
                                    Applications
                                </div>

                                <div class="consolidation-kpi-value">
                                    {{ number_format($consolidatedApplications, 0) }}
                                </div>

                            </div>


                            <div class="consolidation-kpi">

                                <div class="consolidation-kpi-label">
                                    Consolidated %
                                </div>

                                <div
                                    class="consolidation-kpi-value"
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


                            <div class="consolidation-kpi">

                                <div class="consolidation-kpi-label">
                                    Monthly Avg %
                                </div>

                                <div
                                    class="consolidation-kpi-value"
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


                        @if($consolidatedPerformance->isNotEmpty())

                            <div class="consolidation-table-wrap">

                                <table>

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
                                                    'Top' => 'status-top',
                                                    'Needs Improvement' => 'status-improvement',
                                                    'At Risk' => 'status-risk',
                                                    default => 'status-none',
                                                };

                                                $percentage =
                                                    (float) $row['achievement_percentage'];

                                            @endphp


                                            <tr>

                                                <td>
                                                    <strong>
                                                        {{ $row['month'] }}
                                                    </strong>
                                                </td>

                                                <td class="number">
                                                    {{ number_format($row['target'], 0) }}
                                                </td>

                                                <td class="number">
                                                    {{ number_format($row['target_90'], 0) }}
                                                </td>

                                                <td class="number">
                                                    {{ number_format($row['achieved'], 0) }}
                                                </td>

                                                <td class="number">
                                                    {{ number_format($row['pending'], 0) }}
                                                </td>

                                                <td class="number">
                                                    {{ number_format($row['applications'], 0) }}
                                                </td>

                                                <td>

                                                    <span
                                                        class="percentage"
                                                        style="
                                                            color:
                                                            {{ $percentage >= 90
                                                                ? '#16a34a'
                                                                : ($percentage >= 60
                                                                    ? '#d97706'
                                                                    : '#dc2626') }};
                                                        "
                                                    >
                                                        {{ number_format($percentage, 1) }}%
                                                    </span>

                                                </td>

                                                <td>

                                                    <span class="status-badge {{ $statusClass }}">
                                                        {{ $row['status'] }}
                                                    </span>

                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        @else

                            <div class="empty-state">

                                <h3 class="empty-title">
                                    No recent performance data
                                </h3>

                                <p class="empty-text">
                                    There are no performance records for this counsellor
                                    in the selected consolidation period.
                                </p>

                            </div>

                        @endif

                    @else

                        <div class="empty-state">

                            <h3 class="empty-title">
                                Select a counsellor
                            </h3>

                            <p class="empty-text">
                                Choose a counsellor from the filter or click a counsellor
                                name below to view consolidated performance.
                            </p>

                        </div>

                    @endif

                </div>


                {{-- =================================================
                     SELECTED COUNSELLOR MONTHLY HISTORY
                ================================================== --}}
                <div class="section-card">

                    <div class="section-card-header">

                        <div>

                            <h3 class="section-title">
                                Performance History
                            </h3>

                            <div class="section-caption">
                                Monthly historical performance for the selected counsellor.
                            </div>

                        </div>

                    </div>


                    @if($performance->isNotEmpty())

                        <div class="table-wrap">

                            <table>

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

                                    @foreach($performance as $row)

                                        @php

                                            $statusClass = match($row['status']) {
                                                'Top' => 'status-top',
                                                'Needs Improvement' => 'status-improvement',
                                                'At Risk' => 'status-risk',
                                                default => 'status-none',
                                            };

                                            $percentage =
                                                (float) $row['achievement_percentage'];

                                        @endphp


                                        <tr>

                                            <td>
                                                <strong>
                                                    {{ $row['month'] }}
                                                </strong>
                                            </td>

                                            <td class="number">
                                                {{ number_format($row['target'], 0) }}
                                            </td>

                                            <td class="number">
                                                {{ number_format($row['target_90'], 0) }}
                                            </td>

                                            <td class="number">
                                                {{ number_format($row['achieved'], 0) }}
                                            </td>

                                            <td class="number">
                                                {{ number_format($row['pending'], 0) }}
                                            </td>

                                            <td class="number">
                                                {{ number_format($row['applications'], 0) }}
                                            </td>

                                            <td>

                                                <span
                                                    class="percentage"
                                                    style="
                                                        color:
                                                        {{ $percentage >= 90
                                                            ? '#16a34a'
                                                            : ($percentage >= 60
                                                                ? '#d97706'
                                                                : '#dc2626') }};
                                                    "
                                                >
                                                    {{ number_format($percentage, 1) }}%
                                                </span>

                                            </td>

                                            <td>

                                                <span class="status-badge {{ $statusClass }}">
                                                    {{ $row['status'] }}
                                                </span>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="empty-state">

                            <h3 class="empty-title">
                                No performance data
                            </h3>

                            <p class="empty-text">
                                No historical performance records were found
                                for this counsellor using the selected filters.
                            </p>

                        </div>

                    @endif

                </div>

            @endif


            {{-- ====================================================
                 CURRENT COUNSELLORS
            ===================================================== --}}
            <div class="section-card">

                <div class="section-card-header">

                    <div>

                        <h3 class="section-title">
                            Current Counsellors
                        </h3>

                        <div class="section-caption">
                            Current roster performance for the selected filters.
                        </div>

                    </div>


                    <div class="summary-pills">

                        <span class="summary-pill">
                            {{ $tableCounsellorCount }} Counsellors
                        </span>

                        <span class="summary-pill">
                            {{ $topCount }} Top
                        </span>

                        <span class="summary-pill">
                            {{ $improvementCount }} Improving
                        </span>

                        <span class="summary-pill">
                            {{ $riskCount }} At Risk
                        </span>

                    </div>

                </div>


                @if($counsellorRows->isNotEmpty())

                    <div class="table-wrap">

                        <table>

                            <thead>

                                <tr>
                                    <th>#</th>
                                    <th>Counsellor</th>
                                    <th>CC Team</th>
                                    <th>Target</th>
                                    <th>Achieved</th>
                                    <th>Pending</th>
                                    <th>Applications</th>
                                    <th>Achievement</th>
                                    <th>Status</th>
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
                                            preg_split(
                                                '/\s+/',
                                                $name
                                            )
                                        )
                                        ->filter()
                                        ->take(2)
                                        ->map(
                                            fn($part) =>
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
                                            'Top' => 'status-top',
                                            'Needs Improvement' => 'status-improvement',
                                            'At Risk' => 'status-risk',
                                            default => 'status-none',
                                        };

                                        $percentage =
                                            (float) $row['percentage'];

                                        $detailUrl =
                                            route(
                                                'counsellors',
                                                [
                                                    'academic_year' =>
                                                        $selectedAcademicYearId,

                                                    'month' =>
                                                        $selectedMonth,

                                                    'team' =>
                                                        $selectedTeamId,

                                                    'counsellor' =>
                                                        $tableCounsellor->id,

                                                    'consolidation_period' =>
                                                        $selectedConsolidationMonths,
                                                ]
                                            );

                                    @endphp


                                    <tr>

                                        <td>

                                            <span class="rank">
                                                {{ $index + 1 }}
                                            </span>

                                        </td>


                                        <td>

                                            <a
                                                href="{{ $detailUrl }}"
                                                class="counsellor-link"
                                            >

                                                <span class="mini-avatar">
                                                    {{ $initials }}
                                                </span>

                                                <span>
                                                    {{ $tableCounsellor->name }}
                                                </span>

                                            </a>

                                        </td>


                                        <td>

                                            <span class="team-name">
                                                {{ $row['team']?->name ?? '—' }}
                                            </span>

                                        </td>


                                        <td class="number">
                                            {{ number_format($row['target'], 0) }}
                                        </td>


                                        <td class="number">
                                            {{ number_format($row['achieved'], 0) }}
                                        </td>


                                        <td class="number">
                                            {{ number_format($row['pending'], 0) }}
                                        </td>


                                        <td class="number">
                                            {{ number_format($row['applications'], 0) }}
                                        </td>


                                        <td>

                                            <span
                                                class="percentage"
                                                style="
                                                    color:
                                                    {{ $percentage >= 90
                                                        ? '#16a34a'
                                                        : ($percentage >= 60
                                                            ? '#d97706'
                                                            : ($row['status'] === 'No Data'
                                                                ? '#64748b'
                                                                : '#dc2626')) }};
                                                "
                                            >
                                                {{ number_format($percentage, 1) }}%
                                            </span>

                                        </td>


                                        <td>

                                            <span class="status-badge {{ $statusClass }}">
                                                {{ $row['status'] }}
                                            </span>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                @else

                    <div class="empty-state">

                        <h3 class="empty-title">
                            No counsellors found
                        </h3>

                        <p class="empty-text">
                            No current counsellors match the selected filters.
                            Try changing the academic year, month, or CC team.
                        </p>

                    </div>

                @endif

            </div>

        </div>

    </main>

</div>


<script>
    /*
    |--------------------------------------------------------------------------
    | FILTER SUBMISSION
    |--------------------------------------------------------------------------
    |
    | Every filter submits the complete current filter state.
    | The Controller then recalculates the dependent options.
    |
    */

    function submitParentFilter() {
        const form = document.getElementById('counsellorFilters');

        if (!form) {
            return;
        }

        form.submit();
    }


    /*
    |--------------------------------------------------------------------------
    | CONSOLIDATION PERIOD
    |--------------------------------------------------------------------------
    |
    | Preserve all current filters while changing only the selected
    | 3/4-month consolidation period.
    |
    */

    function changeConsolidationPeriod(period) {
        const url = new URL(
            window.location.href
        );

        url.searchParams.set(
            'consolidation_period',
            period
        );

        window.location.href = url.toString();
    }


    /*
    |--------------------------------------------------------------------------
    | SCROLL SELECTED COUNSELLOR INTO VIEW
    |--------------------------------------------------------------------------
    |
    | When a counsellor is clicked, the Controller returns the page with
    | the profile card directly above the table. This small scroll ensures
    | the user sees the selected profile immediately.
    |
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const profileCard =
                document.querySelector('.profile-card');

            const selectedCounsellor =
                new URLSearchParams(
                    window.location.search
                ).get('counsellor');

            if (
                profileCard &&
                selectedCounsellor
            ) {
                window.requestAnimationFrame(
                    function () {

                        const top =
                            profileCard.getBoundingClientRect().top
                            + window.scrollY
                            - 20;

                        window.scrollTo({
                            top: top,
                            behavior: 'smooth'
                        });

                    }
                );
            }

        }
    );
</script>

</body>
</html>