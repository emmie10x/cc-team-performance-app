<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CC Team Performance Report</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    :root {
        --bg: #f5f7fb;
        --surface: #ffffff;
        --surface-soft: #f8fafc;
        --surface-muted: #f1f5f9;

        --border: #e5eaf1;
        --border-strong: #d8e0ea;

        --text: #172033;
        --text-secondary: #536176;
        --text-muted: #7a8799;

        --primary: #2563eb;
        --primary-soft: #eff6ff;
        --primary-border: #bfdbfe;

        --success: #16a34a;
        --success-soft: #f0fdf4;
        --success-border: #bbf7d0;

        --warning: #d97706;
        --warning-soft: #fffbeb;
        --warning-border: #fde68a;

        --danger: #dc2626;
        --danger-soft: #fef2f2;
        --danger-border: #fecaca;

        --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
        --shadow-md: 0 8px 24px rgba(15, 23, 42, 0.06);
        --shadow-lg: 0 14px 35px rgba(15, 23, 42, 0.08);

        --radius: 14px;
        --radius-sm: 10px;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family:
            Inter,
            ui-sans-serif,
            system-ui,
            -apple-system,
            BlinkMacSystemFont,
            "Segoe UI",
            sans-serif;

        background: var(--bg);
        color: var(--text);
        min-height: 100vh;
        -webkit-font-smoothing: antialiased;
    }

    .app {
        display: flex;
        min-height: 100vh;
    }

    /* =========================================================
       SIDEBAR
       ========================================================= */

    /* =========================================================
   SIDEBAR
   ========================================================= */



/* Sidebar header */

.sidebar-header {
    min-height: 58px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 0 6px 16px;

    flex-shrink: 0;
}

.logo {
    min-width: 0;
    padding: 0 8px;

    overflow: hidden;
    white-space: nowrap;
}

.logo h1 {
    margin: 0;

    font-size: 18px;
    font-weight: 800;
    letter-spacing: 1px;

    color: #172033;
}

.logo span {
    display: block;

    margin-top: 5px;

    font-size: 9px;
    font-weight: 600;
    letter-spacing: 1.5px;

    color: #94a3b8;
}

/* Collapse button */

.sidebar-toggle {
    width: 34px;
    height: 34px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border: 1px solid #e2e8f0;
    border-radius: 9px;

    background: #f8fafc;
    color: #64748b;

    cursor: pointer;

    transition:
        background 0.2s ease,
        color 0.2s ease,
        border-color 0.2s ease,
        transform 0.2s ease;
}

.sidebar-toggle:hover {
    background: #eff6ff;
    color: #2563eb;
    border-color: #bfdbfe;
}

.sidebar-toggle svg {
    width: 17px;
    height: 17px;

    transition: transform 0.25s ease;
}

/* Scrollable navigation */

.sidebar-nav {
    flex: 1;

    min-height: 0;

    overflow-y: auto;
    overflow-x: hidden;

    padding: 4px 0 12px;

    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}

.sidebar-nav::-webkit-scrollbar {
    width: 5px;
}

.sidebar-nav::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-nav::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 20px;
}

.sidebar-nav::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Navigation section title */

.nav-title {
    margin: 18px 10px 9px;

    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;

    color: #94a3b8;

    white-space: nowrap;

    transition:
        opacity 0.2s ease,
        transform 0.2s ease;
}

/* Navigation item */

.nav-item {
    position: relative;

    display: flex;
    align-items: center;

    width: 100%;
    min-height: 44px;

    padding: 10px 12px;
    margin-bottom: 4px;

    border-radius: 10px;

    color: #64748b;

    text-decoration: none;

    font-size: 13px;
    font-weight: 600;

    white-space: nowrap;

    transition:
        background 0.2s ease,
        color 0.2s ease,
        transform 0.2s ease;
}

.nav-item:hover {
    background: #f1f5f9;
    color: #2563eb;

    transform: translateX(2px);
}

.nav-item.active {
    background: #eff6ff;
    color: #2563eb;

    box-shadow: inset 3px 0 #2563eb;
}

/* Navigation icons */

.nav-icon {
    width: 20px;
    height: 20px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    margin-right: 12px;
}

.nav-icon svg {
    width: 18px;
    height: 18px;

    stroke: currentColor;

    transition: transform 0.2s ease;
}

.nav-item:hover .nav-icon svg {
    transform: scale(1.08);
}

/* Navigation text */

.nav-label {
    overflow: hidden;

    opacity: 1;

    transition:
        opacity 0.15s ease,
        width 0.25s ease;
}

/* =========================================================
   COLLAPSED SIDEBAR
   ========================================================= */

body.sidebar-collapsed .sidebar {
    width: 76px;
}

body.sidebar-collapsed .main {
    margin-left: 76px;
    width: calc(100% - 76px);
}

body.sidebar-collapsed .logo {
    opacity: 0;
    width: 0;
    padding: 0;
}

body.sidebar-collapsed .sidebar-header {
    justify-content: center;
}

body.sidebar-collapsed .sidebar-toggle svg {
    transform: rotate(180deg);
}

body.sidebar-collapsed .nav-title {
    opacity: 0;
    height: 8px;
    margin: 10px 0;
    transform: translateX(-10px);
}

body.sidebar-collapsed .nav-item {
    justify-content: center;
    padding-left: 0;
    padding-right: 0;
}

body.sidebar-collapsed .nav-icon {
    margin-right: 0;
}

body.sidebar-collapsed .nav-label {
    width: 0;
    opacity: 0;
}

/* =========================================================
   HOVER EXPANSION WHEN COLLAPSED
   ========================================================= */

body.sidebar-collapsed .sidebar:hover {
    width: 250px;

    box-shadow:
        8px 0 30px rgba(15, 23, 42, 0.10);
}

body.sidebar-collapsed .sidebar:hover .sidebar-header {
    justify-content: space-between;
}

body.sidebar-collapsed .sidebar:hover .logo {
    width: auto;
    opacity: 1;
    padding: 0 8px;
}

body.sidebar-collapsed .sidebar:hover .nav-title {
    opacity: 1;
    height: auto;
    margin: 18px 10px 9px;
    transform: none;
}

body.sidebar-collapsed .sidebar:hover .nav-item {
    justify-content: flex-start;
    padding-left: 12px;
    padding-right: 12px;
}

body.sidebar-collapsed .sidebar:hover .nav-icon {
    margin-right: 12px;
}

body.sidebar-collapsed .sidebar:hover .nav-label {
    width: auto;
    opacity: 1;
}

/* Main content transition */



    /* =========================================================
       MAIN
       ========================================================= */

    

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 26px;
    }

    .page-title h2 {
        color: var(--text);
        font-size: 27px;
        font-weight: 750;
        letter-spacing: -0.5px;
    }

    .page-title p {
        color: var(--text-muted);
        font-size: 13px;
        margin-top: 6px;
    }

    .live {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--success-soft);
        border: 1px solid var(--success-border);
        padding: 8px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.6px;
        color: var(--success);
        white-space: nowrap;
    }

    .live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.10);
    }

    @media (prefers-reduced-motion: no-preference) {
        .live-dot {
            animation: live-dot-pulse 1.8s ease-in-out infinite;
        }

        .card,
        .section-card,
        .team,
        .status-card {
            transition:
                transform 0.22s ease,
                box-shadow 0.22s ease,
                border-color 0.22s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .section-card:hover {
            box-shadow: var(--shadow-md);
        }
    }

    @keyframes live-dot-pulse {
        50% {
            box-shadow: 0 0 0 7px rgba(34, 197, 94, 0.04);
            transform: scale(0.82);
        }
    }

    /* =========================================================
   FILTERS
   ========================================================= */

.filters {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;
    padding: 18px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    transition: box-shadow .22s ease, border-color .22s ease;
}

.filters:focus-within {
    border-color: #dbe3ef;
    box-shadow: 0 8px 22px rgba(15, 23, 42, .06);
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
    font-family: inherit;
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

    /* =========================================================
       KPI CARDS
       ========================================================= */

    .kpis {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }

    /* =========================================================
   KPI CARDS
   ========================================================= */

.kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}

.card {
    position: relative;
    overflow: hidden;

    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 14px;

    padding: 20px;

    box-shadow:
        0 2px 8px rgba(15, 23, 42, 0.04);

    transition:
        transform 0.22s ease,
        box-shadow 0.22s ease,
        border-color 0.22s ease;
}

.card::before {
    content: "";

    position: absolute;
    left: 0;
    top: 0;

    width: 100%;
    height: 3px;

    background: #2563eb;

    opacity: 0.9;
}

.card::after {
    content: "";

    position: absolute;

    width: 100px;
    height: 100px;

    right: -50px;
    top: -50px;

    border-radius: 50%;

    background: #eff6ff;

    pointer-events: none;
}

.card:hover {
    transform: translateY(-2px);

    border-color: #dbe3ef;

    box-shadow:
        0 10px 28px rgba(15, 23, 42, 0.08);
}

.card-label {
    position: relative;
    z-index: 1;

    color: #64748b;

    font-size: 10px;
    font-weight: 600;

    text-transform: uppercase;
    letter-spacing: 0.9px;
}

.card-value {
    position: relative;
    z-index: 1;

    margin-top: 10px;

    color: #0f172a;

    font-size: 28px;
    font-weight: 650;

    line-height: 1.1;
    letter-spacing: -0.03em;
}

.card-small {
    position: relative;
    z-index: 1;

    margin-top: 7px;

    color: #94a3b8;

    font-size: 10px;
    font-weight: 400;
    line-height: 1.4;
}

/* KPI status colors */

.blue {
    color: #2563eb;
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

    /* =========================================================
       CHART / SECTION AREA
       ========================================================= */

    .grid-two {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 16px;
        margin-top: 16px;
    }

    .section-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 21px;
        box-shadow: var(--shadow-sm);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .section-header h3 {
        color: var(--text);
        font-size: 14px;
        font-weight: 700;
    }

    .section-header span {
        color: var(--text-muted);
        font-size: 10px;
        font-weight: 500;
    }

    .chart {
        height: 230px;
        display: flex;
        align-items: end;
        gap: 13px;
        padding: 10px 5px 0;
    }

    .bar-wrapper {
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
    }

    .bar-column {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: stretch;
        position: relative;
    }

    .bar {
        width: 100%;
        height: var(--bar-height);
        border-radius: 6px 6px 2px 2px;
        background: linear-gradient(to top, #2563eb, #60a5fa);
        min-height: 3px;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.12);
        position: relative;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        transition:
            height 0.5s ease,
            filter 0.25s ease;
    }

    .bar-value {
        position: absolute;
        top: -18px;
        color: var(--text-secondary);
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
        opacity: 0;
        transition: opacity 0.2s ease;
    }

    .bar:hover {
        filter: brightness(1.05);
    }

    .bar:hover .bar-value {
        opacity: 1;
    }

    .month {
        text-align: center;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 600;
        margin-top: 7px;
    }

    .chart-empty {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        font-size: 11px;
    }

    /* =========================================================
       TEAM PERFORMANCE
       ========================================================= */

    .teams {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .team {
        padding: 16px;
        background: var(--surface-soft);
        border: 1px solid var(--border);
        border-radius: 11px;
    }

    .team:hover {
        border-color: var(--primary-border);
        box-shadow: var(--shadow-sm);
    }

    .team-name {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-secondary);
    }

    .team-value {
        color: var(--text);
        font-size: 22px;
        font-weight: 750;
        margin-top: 8px;
    }

    .team-bar {
        height: 5px;
        background: #e8edf3;
        border-radius: 5px;
        margin-top: 12px;
        overflow: hidden;
    }

    .team-bar div {
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #60a5fa);
        border-radius: 5px;
    }

    /* =========================================================
       TABLE
       ========================================================= */

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        text-align: left;
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 11px 12px;
        border-bottom: 1px solid var(--border);
        background: var(--surface-soft);
    }

    th:first-child {
        border-radius: 8px 0 0 8px;
    }

    th:last-child {
        border-radius: 0 8px 8px 0;
    }

    td {
        padding: 13px 12px;
        font-size: 11px;
        color: var(--text-secondary);
        border-bottom: 1px solid #edf1f5;
    }

    tbody tr {
        transition: background 0.18s ease;
    }

    tbody tr:hover {
        background: #f8fafc;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    /* =========================================================
       BADGES
       ========================================================= */

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-good {
        background: var(--success-soft);
        color: var(--success);
        border: 1px solid var(--success-border);
    }

    .badge-risk {
        background: var(--danger-soft);
        color: var(--danger);
        border: 1px solid var(--danger-border);
    }

    .badge-amber {
        background: var(--warning-soft);
        color: var(--warning);
        border: 1px solid var(--warning-border);
    }

    /* =========================================================
       APPLICATION PROGRESS
       ========================================================= */

    .application-progress {
        min-height: 230px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 26px;
    }

    .progress-ring {
        width: 158px;
        height: 158px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: conic-gradient(
            var(--success) calc(var(--progress) * 1%),
            #e8edf3 0
        );
        box-shadow: 0 8px 24px rgba(22, 163, 74, 0.10);
        position: relative;
    }

    .progress-ring::before {
        content: "";
        position: absolute;
        inset: 12px;
        border-radius: inherit;
        background: var(--surface);
    }

    .progress-ring-content {
        position: relative;
        text-align: center;
    }

    .progress-ring-value {
        color: var(--success);
        font-size: 28px;
        font-weight: 750;
    }

    .progress-ring-label {
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        margin-top: 3px;
        text-transform: uppercase;
    }

    .progress-summary {
        display: grid;
        gap: 13px;
    }

    .progress-stat {
        border-left: 2px solid var(--primary);
        padding-left: 11px;
    }

    .progress-stat.remaining {
        border-left-color: var(--warning);
    }

    .progress-stat-label {
        color: var(--text-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .progress-stat-value {
        color: var(--text);
        font-size: 19px;
        font-weight: 750;
        margin-top: 4px;
    }

    /* =========================================================
       PERFORMANCE STATUS
       ========================================================= */

    .counsellor-dashboard-grid {
        display: grid;
        grid-template-columns: 1.35fr 2fr;
        gap: 16px;
        margin-top: 16px;
    }

    .status-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        height: 100%;
    }

    .status-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 340px;
        padding: 18px;
        border-radius: 13px;
        overflow: hidden;
        background: var(--surface);
    }

    .status-card-green {
        border: 1px solid var(--success-border);
        background: linear-gradient(
            145deg,
            #f0fdf4,
            #ffffff 70%
        );
    }

    .status-card-amber {
        border: 1px solid var(--warning-border);
        background: linear-gradient(
            145deg,
            #fffbeb,
            #ffffff 70%
        );
    }

    .status-card-red {
        border: 1px solid var(--danger-border);
        background: linear-gradient(
            145deg,
            #fef2f2,
            #ffffff 70%
        );
    }

    .status-card-header {
        position: relative;
        z-index: 1;
    }

    .status-card-title {
        font-size: 14px;
        font-weight: 700;
    }

    .status-card-green .status-card-title {
        color: var(--success);
    }

    .status-card-amber .status-card-title {
        color: var(--warning);
    }

    .status-card-red .status-card-title {
        color: var(--danger);
    }

    .status-card-subtitle {
        margin-top: 5px;
        color: var(--text-muted);
        font-size: 9px;
        line-height: 1.4;
    }

    .status-card-count {
        position: relative;
        z-index: 1;
        margin-top: 15px;
        color: var(--text);
        font-size: 31px;
        font-weight: 750;
    }

    .status-card-green .status-card-count {
        color: var(--success);
    }

    .status-card-amber .status-card-count {
        color: var(--warning);
    }

    .status-card-red .status-card-count {
        color: var(--danger);
    }

    .status-card-count-label {
        color: var(--text-muted);
        font-size: 9px;
        margin-top: 2px;
    }

    .status-list {
        position: relative;
        z-index: 1;
        margin-top: 18px;
        overflow: auto;
        flex: 1;
        scrollbar-width: thin;
    }

    .status-person {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
    }

    .status-person:last-child {
        border-bottom: none;
    }

    .status-person-info {
        min-width: 0;
    }

    .status-person-name {
        color: var(--text);
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .status-person-team {
        margin-top: 3px;
        color: var(--text-muted);
        font-size: 9px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .status-person-percentage {
        flex-shrink: 0;
        padding: 4px 7px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        background: var(--surface-muted);
        color: var(--text-secondary);
    }

    .status-card-green .status-person-percentage {
        background: var(--success-soft);
        color: var(--success);
    }

    .status-card-amber .status-person-percentage {
        background: var(--warning-soft);
        color: var(--warning);
    }

    .status-card-red .status-person-percentage {
        background: var(--danger-soft);
        color: var(--danger);
    }

    .status-empty {
        color: var(--text-muted);
        font-size: 10px;
        padding-top: 10px;
    }

    .status-view-all {
        position: relative;
        z-index: 1;
        padding-top: 12px;
        margin-top: 8px;
        border-top: 1px solid var(--border);
        text-align: center;
        font-size: 10px;
        font-weight: 600;
    }

    .status-card-green .status-view-all {
        color: var(--success);
    }

    .status-card-amber .status-view-all {
        color: var(--warning);
    }

    .status-card-red .status-view-all {
        color: var(--danger);
    }

    @media (prefers-reduced-motion: no-preference) {
        .status-card-green:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(22, 163, 74, 0.08);
        }

        .status-card-amber:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(217, 119, 6, 0.08);
        }

        .status-card-red:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(220, 38, 38, 0.08);
        }
    }

    /* =========================================================
       RESPONSIVE
       ========================================================= */

    @media (max-width: 1100px) {
        .counsellor-dashboard-grid {
            grid-template-columns: 1fr;
        }

        .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 1000px) {
        .sidebar {
            width: 210px;
        }

        .main {
            margin-left: 210px;
            width: calc(100% - 210px);
            padding: 24px;
        }

        .kpis {
            grid-template-columns: repeat(2, 1fr);
        }

        .filters {
            grid-template-columns: repeat(2, 1fr);
        }

        .grid-two {
            grid-template-columns: 1fr;
        }

        .counsellor-dashboard-grid {
            grid-template-columns: 1fr !important;
        }

        .status-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 750px) {
        .status-grid {
            grid-template-columns: 1fr;
        }

        .status-card {
            min-height: 280px;
        }
    }

    @media (max-width: 650px) {
        .sidebar {
            display: none;
        }

        .main {
            margin-left: 0;
            width: 100%;
            padding: 18px;
        }

        .topbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .kpis,
        .filters {
            grid-template-columns: 1fr;
        }

        .teams {
            grid-template-columns: 1fr 1fr;
        }

        .application-progress {
            align-items: flex-start;
            flex-direction: column;
        }

        .status-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body>

<div class="app">

    <aside class="sidebar">

    <div class="sidebar-header">

        <div class="logo">
            <h1>CC PERFORMANCE</h1>
            <span>INTELLIGENCE SYSTEM</span>
        </div>

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Collapse sidebar"
            title="Collapse sidebar"
        >
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
            >
                <path d="M15 18l-6-6 6-6"></path>
            </svg>
        </button>

    </div>


    <nav class="sidebar-nav">

        <div class="nav-title">
            MAIN
        </div>


        <a
            href="{{ route('dashboard') }}"
            class="nav-item active"
            title="Dashboard"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                </svg>
            </span>

            <span class="nav-label">
                Dashboard
            </span>
        </a>


        <a
            href="{{ route('performance') }}"
            class="nav-item"
            title="Performance"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <polyline points="3 17 9 11 13 15 21 7"></polyline>
                    <polyline points="14 7 21 7 21 14"></polyline>
                </svg>
            </span>

            <span class="nav-label">
                Performance
            </span>
        </a>


        <a
            href="{{ route('counsellors') }}"
            class="nav-item"
            title="Counsellors"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M20 21a8 8 0 0 0-16 0"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </span>

            <span class="nav-label">
                Counsellors
            </span>
        </a>


        <a
            href="{{ route('teams') }}"
            class="nav-item"
            title="CC Teams"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M3 21a6 6 0 0 1 12 0"></path>
                    <path d="M16 3.5a4 4 0 0 1 0 7"></path>
                    <path d="M18 14a6 6 0 0 1 3 5"></path>
                </svg>
            </span>

            <span class="nav-label">
                CC Teams
            </span>
        </a>


        <a
            href="{{ route('reports') }}"
            class="nav-item"
            title="Reports"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="8" y1="13" x2="16" y2="13"></line>
                    <line x1="8" y1="17" x2="16" y2="17"></line>
                    <line x1="8" y1="9" x2="10" y2="9"></line>
                </svg>
            </span>

            <span class="nav-label">
                Reports
            </span>
        </a>


        <div class="nav-title">
            DATA
        </div>


        <a
            href="{{ route('uploads') }}"
            class="nav-item"
            title="Upload Excel"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
            </span>

            <span class="nav-label">
                Upload Excel
            </span>
        </a>


        <a
            href="{{ route('uploads') }}"
            class="nav-item"
            title="Upload History"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"></circle>
                    <polyline points="12 7 12 12 15 14"></polyline>
                </svg>
            </span>

            <span class="nav-label">
                Upload History
            </span>
        </a>

    </nav>

</aside>


    <main class="main">

        <div class="topbar">

            <div class="page-title">

                <h2>
                    CC Team Performance
                </h2>

                <p>
                    Performance Intelligence Dashboard
                </p>

            </div>

            <div class="live">

                <div class="live-dot"></div>

                LIVE DATA

            </div>

        </div>


        <!-- FILTERS -->

        <form
            method="GET"
            action="{{ route('dashboard') }}"
            class="filters"
        >

            <div class="filter">

                <label>
                    Academic Year
                </label>

                <select
                    name="academic_year"
                    onchange="document.getElementById('selected-counsellor').value=''; this.form.submit();"
                >

                    <option value="">
                        All Academic Years
                    </option>

                    @foreach($academicYears as $year)

                        <option
                            value="{{ $year->id }}"
                            {{ (string) $selectedAcademicYear === (string) $year->id ? 'selected' : '' }}
                        >
                            {{ $year->name }}
                        </option>

                    @endforeach

                </select>

            </div>


            <div class="filter">

                <label>
                    Month
                </label>

                <select
                    name="month"
                    onchange="this.form.submit()"
                >

                    @if($selectedAcademicYear)

                        <option
                            value="overall"
                            {{ $selectedMonth === 'overall' ? 'selected' : '' }}
                        >
                            Overall Academic Year
                        </option>

                    @endif

                    @forelse($availableMonths as $availableMonth)

                        <option
                            value="{{ $availableMonth }}"
                            {{ $selectedMonth === $availableMonth ? 'selected' : '' }}
                        >
                            {{ date('F Y', strtotime($availableMonth . '-01')) }}
                        </option>

                    @empty

                        @if(!$selectedAcademicYear)

                            <option value="">
                                No months available
                            </option>

                        @endif

                    @endforelse

                </select>

            </div>


            <div class="filter">

                <label>
                    CC Team
                </label>

                <select
                    name="team"
                    onchange="document.getElementById('selected-counsellor').value=''; this.form.submit();"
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

                <label>
                    Counsellor
                </label>

                <select
                    id="selected-counsellor"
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


        <!-- KPI -->

        <div class="kpis">

            <div class="card">

                <div class="card-label">
                    Counsellors
                </div>

                <div class="card-value">
                    {{ number_format($counsellorCount) }}
                </div>

                <div class="card-small">
                    Active CC team
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Total Target
                </div>

                <div class="card-value blue">
                    {{ number_format($totalTarget) }}
                </div>

                <div class="card-small">

                    @if($selectedMonth === 'overall')
                        Overall academic year
                    @elseif($selectedMonth)
                        Current month
                    @else
                        Selected period
                    @endif

                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Achieved
                </div>

                <div class="card-value green">
                    {{ number_format($totalAchieved) }}
                </div>

                <div class="card-small">
                    {{ number_format($achievementPercentage, 1) }}% achievement
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Target Gap
                </div>

                <div class="card-value orange">
                    {{ number_format($targetGap) }}
                </div>

                <div class="card-small">
                    Units remaining
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Overall Application Percentage
                </div>

                <div class="card-value green">
                    {{ number_format($overallApplicationPercentage, 1) }}%
                </div>

                <div class="card-small">
                    Achieved against target
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    Remaining Overall Application Percentage
                </div>

                <div class="card-value orange">
                    {{ number_format($remainingOverallApplicationPercentage, 1) }}%
                </div>

                <div class="card-small">
                    Remaining to reach target
                </div>

            </div>


            <div class="card">

                <div class="card-label">
                    At Risk
                </div>

                <div class="card-value red">
                    {{ number_format($atRiskCount) }}
                </div>

                <div class="card-small">
                    Below 60% achievement
                </div>

            </div>

        </div>


        <!-- CHARTS -->

        <div class="grid-two">

            <div class="section-card">

                <div class="section-header">

                    <h3>
                        Academic Year Performance
                    </h3>

                    <span>
                        Target achievement %
                    </span>

                </div>


                <div class="chart">

                    @forelse($academicYearPerformance as $monthData)

                        <div class="bar-wrapper">

                            <div class="bar-column">

                                <div
                                    class="bar-value"
                                    data-value="{{ $monthData['percentage'] }}"
                                >
                                    {{ number_format($monthData['percentage'], 1) }}%
                                </div>

                                <div
                                    class="bar"
                                    style="--bar-height: {{ min(max($monthData['percentage'], 0), 100) }}%;"
                                    title="{{ $monthData['month_key'] }} — Target: {{ number_format($monthData['target']) }} | Achieved: {{ number_format($monthData['achieved']) }} | {{ number_format($monthData['percentage'], 1) }}%"
                                ></div>

                            </div>

                            <div class="month">
                                {{ strtoupper($monthData['month']) }}
                            </div>

                        </div>

                    @empty

                        <div class="chart-empty">
                            No academic year performance data available.
                        </div>

                    @endforelse

                </div>

            </div>


            <div class="section-card">

                <div class="section-header">

                    <h3>
                        Overall Application Progress
                    </h3>

                    <span>
                        @if($selectedMonth === 'overall')
                            Academic Year
                        @else
                            Current selection
                        @endif
                    </span>

                </div>


                <div class="application-progress">

                    <div
                        class="progress-ring"
                        style="--progress: {{ min(max($overallApplicationPercentage, 0), 100) }};"
                    >

                        <div class="progress-ring-content">

                            <div class="progress-ring-value">
                                {{ number_format($overallApplicationPercentage, 1) }}%
                            </div>

                            <div class="progress-ring-label">
                                Complete
                            </div>

                        </div>

                    </div>


                    <div class="progress-summary">

                        <div class="progress-stat">

                            <div class="progress-stat-label">
                                Achieved
                            </div>

                            <div class="progress-stat-value">
                                {{ number_format($totalAchieved) }}
                            </div>

                        </div>


                        <div class="progress-stat remaining">

                            <div class="progress-stat-label">
                                Remaining
                            </div>

                            <div class="progress-stat-value">
                                {{ number_format($targetGap) }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- TEAM PERFORMANCE -->

        <div
            class="section-card"
            style="margin-top:16px;"
        >

            <div class="section-header">

                <h3>
                    CC Team Performance
                </h3>

                <span>

                    @if($selectedMonth === 'overall')

                        Overall Academic Year

                    @elseif($selectedMonth)

                        {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}

                    @else

                        No month selected

                    @endif

                </span>

            </div>


            <div class="teams">

                @forelse($teamPerformance as $team)

                    <div class="team">

                        <div class="team-name">
                            {{ $team['team'] }}
                        </div>

                        <div class="team-value">
                            {{ number_format($team['percentage'], 1) }}%
                        </div>

                        <div class="team-bar">

                            <div
                                style="width: {{ min(max($team['percentage'], 0), 100) }}%"
                            ></div>

                        </div>

                    </div>

                @empty

                    <div style="color:#718198;">
                        No performance data available for this selection.
                    </div>

                @endforelse

            </div>

        </div>


        <!-- COUNSELLOR PERFORMANCE -->

        <div class="counsellor-dashboard-grid">

            <!-- TOP COUNSELLORS -->

            <div class="section-card">

                <div class="section-header">

                    <h3>
                        Top Counsellors
                    </h3>

                    <span>
                        Achievement %
                    </span>

                </div>


                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>

                                <th>
                                    Rank
                                </th>

                                <th>
                                    Counsellor
                                </th>

                                <th>
                                    Team
                                </th>

                                <th>
                                    Achievement
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($topCounsellors as $index => $record)

                                <tr>

                                    <td>
                                        #{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td>
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </td>

                                    <td>
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </td>

                                    <td>

                                        <span @class([

                                            'badge',

                                            'badge-good' =>
                                                $record->calculated_percentage >= 90,

                                            'badge-amber' =>
                                                $record->calculated_percentage >= 60
                                                &&
                                                $record->calculated_percentage < 90,

                                            'badge-risk' =>
                                                $record->calculated_percentage < 60,

                                        ])>

                                            {{ number_format($record->calculated_percentage, 1) }}%

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="4">
                                        No counsellor data available.
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- THREE STATUS CARDS -->

            <div class="status-grid">

                <!-- GREEN -->

                <div class="status-card status-card-green">

                    <div class="status-card-header">

                        <div class="status-card-title">
                            Top Performers
                        </div>

                        <div class="status-card-subtitle">
                            90% and above
                        </div>

                    </div>


                    <div class="status-card-count">
                        {{ number_format($topPerformers->count()) }}
                    </div>

                    <div class="status-card-count-label">
                        Counsellors
                    </div>


                    <div class="status-list">

                        @forelse($topPerformers->take(5) as $record)

                            <div class="status-person">

                                <div class="status-person-info">

                                    <div class="status-person-name">
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </div>

                                    <div class="status-person-team">
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </div>

                                </div>

                                <div class="status-person-percentage">
                                    {{ number_format($record->calculated_percentage, 1) }}%
                                </div>

                            </div>

                        @empty

                            <div class="status-empty">
                                No counsellors in this range.
                            </div>

                        @endforelse

                    </div>


                    @if($topPerformers->count() > 5)

                        <div class="status-view-all">
                            +{{ $topPerformers->count() - 5 }} more
                        </div>

                    @endif

                </div>


                <!-- AMBER -->

                <div class="status-card status-card-amber">

                    <div class="status-card-header">

                        <div class="status-card-title">
                            Needs Improvement
                        </div>

                        <div class="status-card-subtitle">
                            60% – 89.99%
                        </div>

                    </div>


                    <div class="status-card-count">
                        {{ number_format($needsImprovement->count()) }}
                    </div>

                    <div class="status-card-count-label">
                        Counsellors
                    </div>


                    <div class="status-list">

                        @forelse($needsImprovement->take(5) as $record)

                            <div class="status-person">

                                <div class="status-person-info">

                                    <div class="status-person-name">
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </div>

                                    <div class="status-person-team">
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </div>

                                </div>

                                <div class="status-person-percentage">
                                    {{ number_format($record->calculated_percentage, 1) }}%
                                </div>

                            </div>

                        @empty

                            <div class="status-empty">
                                No counsellors in this range.
                            </div>

                        @endforelse

                    </div>


                    @if($needsImprovement->count() > 5)

                        <div class="status-view-all">
                            +{{ $needsImprovement->count() - 5 }} more
                        </div>

                    @endif

                </div>


                <!-- RED -->

                <div class="status-card status-card-red">

                    <div class="status-card-header">

                        <div class="status-card-title">
                            At Risk
                        </div>

                        <div class="status-card-subtitle">
                            Below 60%
                        </div>

                    </div>


                    <div class="status-card-count">
                        {{ number_format($atRiskCounsellors->count()) }}
                    </div>

                    <div class="status-card-count-label">
                        Counsellors
                    </div>


                    <div class="status-list">

                        @forelse($atRiskCounsellors->take(5) as $record)

                            <div class="status-person">

                                <div class="status-person-info">

                                    <div class="status-person-name">
                                        {{ $record->counsellor?->name ?? 'Unknown' }}
                                    </div>

                                    <div class="status-person-team">
                                        {{ $record->team?->name ?? 'Unknown' }}
                                    </div>

                                </div>

                                <div class="status-person-percentage">
                                    {{ number_format($record->calculated_percentage, 1) }}%
                                </div>

                            </div>

                        @empty

                            <div class="status-empty">
                                No counsellors in this range.
                            </div>

                        @endforelse

                    </div>


                    @if($atRiskCounsellors->count() > 5)

                        <div class="status-view-all">
                            +{{ $atRiskCounsellors->count() - 5 }} more
                        </div>

                    @endif

                </div>

            </div>

        </div>

    </main>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

        /* =====================================================
       SIDEBAR
       ===================================================== */

    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    if (sidebar && sidebarToggle) {

        const savedState =
            localStorage.getItem('cc_sidebar_collapsed');

        if (savedState === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }

        sidebarToggle.addEventListener('click', function () {

            document.body.classList.toggle('sidebar-collapsed');

            const isCollapsed =
                document.body.classList.contains('sidebar-collapsed');

            localStorage.setItem(
                'cc_sidebar_collapsed',
                isCollapsed
            );

            sidebarToggle.setAttribute(
                'aria-label',
                isCollapsed
                    ? 'Expand sidebar'
                    : 'Collapse sidebar'
            );

            sidebarToggle.setAttribute(
                'title',
                isCollapsed
                    ? 'Expand sidebar'
                    : 'Collapse sidebar'
            );
        });
    }

    const filterForm =
        document.querySelector('.filters');

    if (!filterForm) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Prevent accidental double submission
    |--------------------------------------------------------------------------
    */

    filterForm.addEventListener('submit', function () {

        const button =
            filterForm.querySelector(
                'button[type="submit"]'
            );

        if (button) {

            button.disabled = true;

            button.textContent =
                'Loading...';
        }

    });

});
</script>

</body>
</html>