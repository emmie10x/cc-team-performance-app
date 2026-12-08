@extends('layouts.app')

@section('title', 'User Management')

@section('content')
<style>
    /* User Management — compact dashboard styling */
    /* Shared dashboard typography: regular/normal weight throughout. */
    .users-page {
        --users-navy: #172b4d;
        --users-navy-2: #244a82;
        --users-blue: #2563eb;
        --users-blue-soft: #eff6ff;
        --users-border: #e2eaf4;
        --users-text: #243b59;
        --users-muted: #7b8da6;
        color: var(--users-text);
        font-family: inherit;
        font-size: 11px;
        font-weight: 400;
        font-synthesis: none;
    }

    .users-page,
    .users-page *,
    .users-page *::before,
    .users-page *::after {
        box-sizing: border-box;
    }

    /* Hard override: prevent bold styles inherited from the application layout.
       Keep every text element at normal 400 weight without changing font sizes. */
    .users-page,
    .users-page *,
    .users-page *::before,
    .users-page *::after {
        font-weight: 400 !important;
        font-synthesis: none !important;
    }

    .users-page b,
    .users-page strong,
    .users-page th,
    .users-page h1,
    .users-page h2,
    .users-page h3,
    .users-page h4,
    .users-page h5,
    .users-page h6,
    .users-page label,
    .users-page button {
        font-weight: 400 !important;
    }

    /* Page heading */
    .users-page .users-header {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin: 0 0 18px;
        padding: 19px 24px;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 14px;
        background: linear-gradient(110deg, var(--users-navy) 0%, var(--users-navy-2) 100%);
        box-shadow: 0 7px 20px rgba(23, 43, 77, .10);
    }

    .users-page .users-header::before,
    .users-page .users-header::after {
        content: "";
        position: absolute;
        z-index: -1;
        border: 1px solid rgba(255, 255, 255, .10);
        border-radius: 50%;
        pointer-events: none;
    }

    .users-page .users-header::before {
        width: 260px;
        height: 260px;
        top: -178px;
        right: 95px;
    }

    .users-page .users-header::after {
        width: 185px;
        height: 185px;
        top: -135px;
        right: 132px;
    }

    .users-page .users-header-copy {
        position: relative;
        z-index: 1;
        min-width: 220px;
    }

    .users-page .users-eyebrow {
        margin: 0 0 5px;
        color: #c2dcff;
        font-size: 10px;
        font-weight: 400;
        letter-spacing: .12em;
        line-height: 1.4;
        text-transform: uppercase;
    }

    .users-page .users-title {
        margin: 0;
        color: #fff;
        font-size: clamp(22px, 2.2vw, 28px);
        font-weight: 400;
        letter-spacing: -.025em;
        line-height: 1.2;
    }

    .users-page .users-subtitle {
        margin: 6px 0 0;
        color: rgba(239, 246, 255, .86);
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
    }

    .users-page .users-header-actions {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }

    .users-page .users-header-actions a {
        min-height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 12px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 400;
        text-decoration: none;
        white-space: nowrap;
        transition: background .18s ease, border-color .18s ease, transform .18s ease;
    }

    .users-page .users-header-actions a:hover {
        transform: translateY(-1px);
    }

    .users-page .users-header-actions .users-secondary-button {
        color: #f7fbff;
        background: rgba(255, 255, 255, .09);
        border-color: rgba(255, 255, 255, .25);
    }

    .users-page .users-header-actions .users-secondary-button:hover {
        background: rgba(255, 255, 255, .17);
        border-color: rgba(255, 255, 255, .38);
    }

    .users-page .users-header-actions .users-primary-button {
        color: #183d70;
        background: #fff;
        border-color: #fff;
        box-shadow: 0 3px 9px rgba(5, 25, 55, .12);
    }

    .users-page .users-header-actions .users-primary-button:hover {
        background: #edf5ff;
    }

    .users-page .users-header-actions .users-primary-button span {
        font-size: 16px;
        font-weight: 400;
        line-height: 1;
    }

    /* Summary cards */
    .users-page .users-summary {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 12px;
        margin: 0 0 16px;
    }

    .users-page .users-summary-item {
        position: relative;
        overflow: hidden;
        min-height: 82px;
        padding: 14px 16px;
        border: 1px solid var(--users-border);
        border-radius: 12px;
        background: linear-gradient(145deg, #fff 0%, #f8fbff 100%);
        box-shadow: 0 3px 12px rgba(28, 65, 110, .035);
    }

    .users-page .users-summary-item::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        width: 100%;
        height: 3px;
        background: linear-gradient(90deg, #2563eb, #9bc8ff);
        pointer-events: none;
    }

    .users-page .users-summary-label {
        color: var(--users-muted);
        font-size: 9px;
        font-weight: 400;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    .users-page .users-summary-value {
        margin-top: 8px;
        color: var(--users-navy);
        font-size: 25px;
        font-weight: 400;
        line-height: 1;
        font-variant-numeric: tabular-nums;
    }

    .users-page .users-value-success {
        color: #168653;
    }

    /* Alerts */
    .users-page .users-alert {
        margin: 0 0 14px;
        padding: 11px 14px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 400;
        line-height: 1.5;
    }

    .users-page .users-alert-success {
        color: #176b45;
        border-color: #bfe8d1;
        background: #f0fbf5;
    }

    .users-page .users-alert-danger {
        color: #a63232;
        border-color: #f3caca;
        background: #fff5f5;
    }

    /* Search and filters */
    .users-page .users-control-card,
    .users-page .users-directory-card {
        border: 1px solid var(--users-border);
        border-radius: 13px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(28, 65, 110, .035);
    }

    .users-page .users-control-card {
        margin-bottom: 16px;
        padding: 15px;
    }

    .users-page .users-filter-form {
        display: grid;
        grid-template-columns: minmax(220px, 1.8fr) minmax(145px, .8fr) minmax(145px, .8fr) auto auto;
        align-items: end;
        gap: 11px;
    }

    .users-page .users-search-wrap,
    .users-page .users-filter-field {
        min-width: 0;
    }

    .users-page .users-search-wrap label,
    .users-page .users-filter-field label {
        display: block;
        margin: 0 0 6px;
        color: #60748e;
        font-size: 9px;
        font-weight: 400;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .users-page .users-search-wrap input,
    .users-page .users-filter-field select {
        width: 100%;
        min-height: 40px;
        padding: 0 12px;
        border: 1px solid #dce5f0;
        border-radius: 8px;
        outline: none;
        background: #fbfdff;
        color: #243b59;
        font-family: inherit;
        font-size: 11px;
        font-weight: 400;
        transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
    }

    .users-page .users-search-wrap input:focus,
    .users-page .users-filter-field select:focus {
        border-color: #78a8f7;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .users-page .users-filter-button,
    .users-page .users-reset-button {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 16px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 400;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease, transform .18s ease;
    }

    .users-page .users-filter-button {
        color: #fff;
        border: 1px solid #2563eb;
        background: #2563eb;
    }

    .users-page .users-filter-button:hover {
        border-color: #1d4ed8;
        background: #1d4ed8;
        transform: translateY(-1px);
    }

    .users-page .users-reset-button {
        color: #46617f;
        border: 1px solid #dce5f0;
        background: #f8fbff;
    }

    .users-page .users-reset-button:hover {
        border-color: #bfd0e5;
        background: #f0f6fd;
        transform: translateY(-1px);
    }

    /* Directory and table */
    .users-page .users-directory-card {
        overflow: hidden;
    }

    .users-page .users-directory-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 19px;
        border-bottom: 1px solid #e8eef6;
        background: linear-gradient(110deg, #fff 0%, #f7faff 100%);
    }

    .users-page .users-directory-head h2 {
        margin: 0;
        color: #1d3658;
        font-size: 15px;
        font-weight: 400;
        letter-spacing: -.01em;
    }

    .users-page .users-directory-head p {
        margin: 4px 0 0;
        color: #8192a8;
        font-size: 10px;
        font-weight: 400;
    }

    .users-page .users-directory-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd8e8 #f5f8fc;
    }

    .users-page .users-directory-table {
        width: 100%;
        min-width: 1180px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .users-page .users-directory-table thead th {
        padding: 12px 14px;
        color: #627790;
        background: #f4f7fc;
        border-bottom: 1px solid #e3ebf5;
        font-size: 9px;
        font-weight: 400;
        letter-spacing: .075em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .users-page .users-directory-table tbody td {
        padding: 12px 14px;
        color: #3b506b;
        border-bottom: 1px solid #edf1f6;
        font-size: 10px;
        font-weight: 400;
        line-height: 1.45;
        vertical-align: middle;
    }

    .users-page .users-directory-table tbody tr {
        transition: background .15s ease;
    }

    .users-page .users-directory-table tbody tr:hover {
        background: #f8fbff;
    }

    .users-page .users-directory-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .users-page .users-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 190px;
    }

    .users-page .users-avatar {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: grid;
        place-items: center;
        border: 1px solid #d4e3fb;
        border-radius: 10px;
        background: linear-gradient(145deg, #f1f6ff, #e2edff);
        color: #285db6;
        font-size: 11px;
        font-weight: 400;
    }

    .users-page .users-person-name {
        color: #213c5e;
        font-size: 10px;
        font-weight: 400;
    }

    .users-page .users-person-email {
        margin-top: 3px;
        color: #8a9bb0;
        font-size: 9px;
        font-weight: 400;
    }

    .users-page .users-role-badge,
    .users-page .users-access-all,
    .users-page .users-access-team,
    .users-page .users-team-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 8px;
        border: 1px solid #d8e6fb;
        border-radius: 999px;
        background: #f0f6ff;
        color: #315f9f;
        font-size: 9px;
        font-weight: 400;
        line-height: 1.35;
        white-space: nowrap;
    }

    .users-page .users-team-list {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        min-width: 110px;
    }

    .users-page .users-team-chip {
        border-color: #e3eaf3;
        background: #f6f8fc;
        color: #5b6f87;
    }

    .users-page .users-counsellor-link {
        color: #285db6;
        font-weight: 400;
    }

    .users-page .users-empty {
        color: #98a7b9;
        font-weight: 400;
    }

    .users-page .users-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 9px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 9px;
        font-weight: 400;
        line-height: 1.35;
        white-space: nowrap;
    }

    .users-page .users-status-active {
        color: #18764b;
        border-color: #c5ead5;
        background: #f0fbf5;
    }

    .users-page .users-status-inactive {
        color: #a65b17;
        border-color: #f5dfc4;
        background: #fff8ef;
    }

    /* Row actions */
    .users-page .users-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        min-width: 205px;
    }

    .users-page .users-actions form {
        display: inline-flex;
        margin: 0;
    }

    .users-page .users-actions a,
    .users-page .users-actions button {
        min-height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 9px;
        border-radius: 7px;
        font-family: inherit;
        font-size: 9px;
        font-weight: 400;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }

    .users-page .users-actions a:hover,
    .users-page .users-actions button:hover {
        transform: translateY(-1px);
    }

    .users-page .users-action-edit {
        color: #285db6;
        border: 1px solid #d1e1fb;
        background: #f1f6ff;
    }

    .users-page .users-action-edit:hover {
        background: #e6f0ff;
    }

    .users-page .users-action-offboard {
        color: #9a4b17;
        border: 1px solid #f2d2b2;
        background: #fff8f0;
    }

    .users-page .users-action-offboard:hover {
        background: #ffefdc;
    }

    .users-page .users-action-deactivate {
        color: #a65b17;
        border: 1px solid #f2d9b9;
        background: #fff8ef;
    }

    .users-page .users-action-activate {
        color: #18764b;
        border: 1px solid #c5ead5;
        background: #f0fbf5;
    }

    .users-page .users-action-delete {
        color: #b33b42;
        border: 1px solid #f1cbd0;
        background: #fff7f8;
    }

    .users-page .users-action-delete:hover {
        background: #ffedef;
    }

    /* Empty state */
    .users-page .users-empty-state {
        padding: 40px 20px;
        text-align: center;
    }

    .users-page .users-empty-state-title {
        color: #29415f;
        font-size: 13px;
        font-weight: 400;
    }

    .users-page .users-empty-state-text {
        margin-top: 6px;
        color: #8798ad;
        font-size: 10px;
        font-weight: 400;
    }

    .users-page a:focus-visible,
    .users-page button:focus-visible,
    .users-page input:focus-visible,
    .users-page select:focus-visible {
        outline: 3px solid rgba(37, 99, 235, .18);
        outline-offset: 2px;
    }

    /* Responsive layout */
    @media (max-width: 1150px) {
        .users-page .users-summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .users-page .users-filter-form {
            grid-template-columns: minmax(190px, 1.5fr) repeat(2, minmax(130px, 1fr)) auto auto;
        }
    }

    @media (max-width: 850px) {
        .users-page .users-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 14px;
        }

        .users-page .users-header-actions {
            justify-content: flex-start;
        }

        .users-page .users-filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .users-page .users-search-wrap {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 560px) {
        .users-page .users-header {
            padding: 17px;
        }

        .users-page .users-header-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .users-page .users-header-actions a {
            flex: 1 1 auto;
        }

        .users-page .users-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .users-page .users-summary-item {
            min-height: 75px;
            padding: 12px 13px;
        }

        .users-page .users-summary-value {
            font-size: 22px;
        }

        .users-page .users-control-card {
            padding: 12px;
        }

        .users-page .users-filter-form {
            grid-template-columns: 1fr;
        }

        .users-page .users-search-wrap {
            grid-column: auto;
        }

        .users-page .users-filter-button,
        .users-page .users-reset-button {
            width: 100%;
        }

        .users-page .users-directory-head {
            padding: 14px;
        }
    }


    /* Typography scale matched to TL Performance Overview,
       Performance & Target Management and Academic Year Management.
       Keep all text at normal weight (400); hierarchy comes from size and colour. */
    .users-page {
        font-size: 12px !important;
        font-weight: 400 !important;
    }

    /* Main page banner */
    .users-page .users-eyebrow {
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .users-page .users-title {
        font-size: clamp(25px, 2.1vw, 29px) !important;
        line-height: 1.2 !important;
        font-weight: 400 !important;
    }

    .users-page .users-subtitle {
        font-size: 12px !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    /* Summary cards */
    .users-page .users-summary-label {
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .users-page .users-summary-value {
        font-size: 25px !important;
        line-height: 1.1 !important;
        font-weight: 400 !important;
    }

    /* Filters and action controls */
    .users-page .users-filter-field label,
    .users-page .users-search-wrap label {
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .users-page .users-search-wrap input,
    .users-page .users-filter-field select {
        font-size: 12px !important;
        font-weight: 400 !important;
    }

    .users-page .users-filter-button,
    .users-page .users-reset-button,
    .users-page .users-header-actions a {
        font-size: 11px !important;
        font-weight: 400 !important;
    }

    /* Directory heading and compact table typography */
    .users-page .users-directory-head h2 {
        font-size: 14px !important;
        line-height: 1.35 !important;
        font-weight: 400 !important;
    }

    .users-page .users-directory-head p {
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .users-page .users-directory-table thead th {
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .users-page .users-directory-table tbody td {
        font-size: 10px !important;
        line-height: 1.45 !important;
        font-weight: 400 !important;
    }

    .users-page .users-person-name,
    .users-page .users-counsellor-link {
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .users-page .users-person-email,
    .users-page .users-team-chip,
    .users-page .users-role-badge,
    .users-page .users-access-all,
    .users-page .users-access-team,
    .users-page .users-status {
        font-size: 9px !important;
        font-weight: 400 !important;
    }

    .users-page .users-actions a,
    .users-page .users-actions button {
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .users-page .users-empty-state-title {
        font-size: 14px !important;
        font-weight: 400 !important;
    }

    .users-page .users-empty-state-text,
    .users-page .users-alert {
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    /* Final unified dashboard typography.
       Use the same compact hierarchy as the main dashboard and regular 400
       weight throughout. Colour and size provide hierarchy; text is not bold. */
    #users-page {
        font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        font-synthesis: none !important;
    }

    #users-page,
    #users-page *,
    #users-page *::before,
    #users-page *::after {
        font-family: inherit !important;
        font-weight: 400 !important;
        font-style: normal !important;
        font-synthesis: none !important;
        -webkit-text-stroke: 0 !important;
        text-shadow: none !important;
    }

    /* Keep the main dashboard's clear, compact type scale. */
    #users-page .users-title {
        font-size: clamp(25px, 2.1vw, 29px) !important;
        line-height: 1.2 !important;
    }

    #users-page .users-summary-value {
        font-size: 25px !important;
        line-height: 1.1 !important;
    }

    #users-page .users-directory-head h2,
    #users-page .users-empty-state-title {
        font-size: 14px !important;
        line-height: 1.35 !important;
    }

    #users-page .users-subtitle,
    #users-page .users-search-wrap input,
    #users-page .users-filter-field select {
        font-size: 12px !important;
        line-height: 1.5 !important;
    }

    #users-page .users-directory-table tbody td,
    #users-page .users-person-name,
    #users-page .users-counsellor-link {
        font-size: 10px !important;
        line-height: 1.45 !important;
    }

    #users-page .users-eyebrow,
    #users-page .users-summary-label,
    #users-page .users-filter-field label,
    #users-page .users-search-wrap label,
    #users-page .users-directory-table thead th,
    #users-page .users-person-email,
    #users-page .users-role-badge,
    #users-page .users-access-all,
    #users-page .users-access-team,
    #users-page .users-team-chip,
    #users-page .users-status {
        font-size: 9px !important;
        line-height: 1.4 !important;
    }

</style>

<div id="users-page" class="users-page">
    <header class="users-header">
        <div class="users-header-copy">
            <div class="users-eyebrow">ACCESS MANAGEMENT</div>
            <h1 class="users-title">User Management</h1>
            <p class="users-subtitle">Control application access, roles and team assignments.</p>
        </div>

        <div class="users-header-actions">
            <a href="{{ route('users.export-counsellors') }}" class="users-secondary-button">
                Download Counsellors
            </a>
            <a href="{{ route('users.bulk-upload') }}" class="users-secondary-button">
                Bulk Upload
            </a>
            <a href="{{ route('users.create') }}" class="users-primary-button">
                <span>+</span>
                Add User
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="users-alert users-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('status'))
        <div class="users-alert users-alert-danger">
            {{ $errors->first('status') }}
        </div>
    @endif

    {{-- Summary --}}
    <section class="users-summary" aria-label="User summary">
        <div class="users-summary-item">
            <div class="users-summary-label">Total</div>
            <div class="users-summary-value">
                {{ \App\Models\User::count() }}
            </div>
        </div>

        <div class="users-summary-item">
            <div class="users-summary-label">Active</div>
            <div class="users-summary-value users-value-success">
                {{ \App\Models\User::where('is_active', true)->count() }}
            </div>
        </div>

        <div class="users-summary-item">
            <div class="users-summary-label">Admin / TL</div>
            <div class="users-summary-value">
                {{ \App\Models\User::where('role', 'admin')->count() }}
            </div>
        </div>

        <div class="users-summary-item">
            <div class="users-summary-label">MIS</div>
            <div class="users-summary-value">
                {{ \App\Models\User::where('role', 'mis')->count() }}
            </div>
        </div>

        <div class="users-summary-item">
            <div class="users-summary-label">QA</div>
            <div class="users-summary-value">
                {{ \App\Models\User::where('role', 'qa')->count() }}
            </div>
        </div>

        <div class="users-summary-item">
            <div class="users-summary-label">Counsellors</div>
            <div class="users-summary-value">
                {{ \App\Models\User::where('role', 'counsellor')->count() }}
            </div>
        </div>
    </section>

    {{-- Search and filters --}}
    <section class="users-control-card" aria-label="Filter users">
        <form method="GET" action="{{ route('users') }}" class="users-filter-form">
            <div class="users-search-wrap">
                <label for="user-search">Search</label>
                <input
                    id="user-search"
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search name or email..."
                >
            </div>

            <div class="users-filter-field">
                <label for="user-role">Role</label>
                <select id="user-role" name="role">
                    <option value="all" @selected($selectedRole === 'all')>All Roles</option>
                    <option value="super_admin" @selected($selectedRole === 'super_admin')>Super Admin</option>
                    <option value="admin" @selected($selectedRole === 'admin')>Admin / TL</option>
                    <option value="mis" @selected($selectedRole === 'mis')>MIS</option>
                    <option value="qa" @selected($selectedRole === 'qa')>QA</option>
                    <option value="counsellor" @selected($selectedRole === 'counsellor')>Counsellor</option>
                </select>
            </div>

            <div class="users-filter-field">
                <label for="user-status">Status</label>
                <select id="user-status" name="status">
                    <option value="active" @selected($selectedStatus === 'active')>Active</option>
                    <option value="inactive" @selected($selectedStatus === 'inactive')>Inactive</option>
                    <option value="all" @selected($selectedStatus === 'all')>All</option>
                </select>
            </div>

            <button type="submit" class="users-filter-button">Apply</button>
            <a href="{{ route('users') }}" class="users-reset-button">Reset</a>
        </form>
    </section>

    {{-- User directory --}}
    <section class="users-directory-card">
        <div class="users-directory-head">
            <div>
                <h2>User Directory</h2>
                <p>
                    {{ $users->count() }}
                    user{{ $users->count() === 1 ? '' : 's' }} shown
                </p>
            </div>
        </div>

        <div class="users-directory-table-wrap">
            <table class="users-directory-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Access</th>
                        <th>Counsellor Profile</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Active Today</th>
                        <th class="users-action-column">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        @php
                            $roleValue = $user->role?->value;

                            $roleLabel = match ($roleValue) {
                                'super_admin' => 'Super Admin',
                                'admin' => 'Admin / TL',
                                'mis' => 'MIS',
                                'qa' => 'QA',
                                'counsellor' => 'Counsellor',
                                default => ucwords(str_replace('_', ' ', $roleValue ?? '')),
                            };

                            $initial = strtoupper(substr(trim($user->name), 0, 1));
                            $todaySeconds = (int) ($user->active_seconds_today ?? 0);
                            $isCounsellorAccount = $roleValue === 'counsellor' || $user->counsellor_id !== null;
                        @endphp

                        <tr>
                            <td>
                                <div class="users-person">
                                    <div class="users-avatar">{{ $initial ?: 'U' }}</div>
                                    <div>
                                        <div class="users-person-name">{{ $user->name }}</div>
                                        <div class="users-person-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="users-role-badge">{{ $roleLabel }}</span>
                            </td>

                            <td>
                                @if($roleValue === 'super_admin')
                                    <span class="users-access-all">All Teams</span>
                                @elseif($roleValue === 'counsellor')
                                    <span class="users-access-team">
                                        {{ $user->counsellor?->team?->name ?? 'No Team' }}
                                    </span>
                                @elseif($user->teams->isNotEmpty())
                                    <div class="users-team-list">
                                        @foreach($user->teams as $team)
                                            <span class="users-team-chip">{{ $team->name }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="users-empty">No teams assigned</span>
                                @endif
                            </td>

                            <td>
                                @if($user->counsellor)
                                    <span class="users-counsellor-link">{{ $user->counsellor->name }}</span>
                                @else
                                    <span class="users-empty">—</span>
                                @endif
                            </td>

                            <td>
                                @if($user->is_active)
                                    <span class="users-status users-status-active">Active</span>
                                @else
                                    <span class="users-status users-status-inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                @if($user->last_login_at)
                                    <span title="{{ \Illuminate\Support\Carbon::parse($user->last_login_at)->timezone(config('app.timezone', 'Asia/Kolkata'))->format('d M Y, h:i:s A') }}">
                                        {{ \Illuminate\Support\Carbon::parse($user->last_login_at)->timezone(config('app.timezone', 'Asia/Kolkata'))->format('d M Y, h:i A') }}
                                    </span>
                                @else
                                    <span class="users-empty">Never</span>
                                @endif
                            </td>

                            <td>
                                <span class="users-person-name">
                                    {{ intdiv($todaySeconds, 3600) }}h {{ intdiv($todaySeconds % 3600, 60) }}m
                                </span>
                            </td>

                            <td class="users-action-column">
                                <div class="users-actions">
                                    <a href="{{ route('users.edit', $user) }}" class="users-action-edit">Edit</a>

                                    @if($user->id !== auth()->id())
                                        @if($isCounsellorAccount)
                                            {{-- Counsellors can only be removed through Offboarding. --}}
                                            @if($user->counsellor && $user->counsellor->is_active)
                                                <form
                                                    method="POST"
                                                    action="{{ route('counsellors.offboard', $user->counsellor) }}"
                                                    onsubmit="return confirm('Offboard this counsellor? Eligible targets and achievements will move to the unassigned balances, their full history will remain, and all linked logins will be disabled.');"
                                                >
                                                    @csrf
                                                    <button type="submit" class="users-action-offboard">Offboard</button>
                                                </form>
                                            @elseif($user->counsellor && !$user->counsellor->is_active)
                                                <span class="users-status users-status-inactive">Offboarded</span>
                                            @else
                                                <span class="users-empty">Counsellor profile not linked</span>
                                            @endif
                                        @else
                                            {{-- Non-counsellor staff accounts retain normal login controls. --}}
                                            <form method="POST" action="{{ route('users.toggle-status', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="users-action-status {{ $user->is_active ? 'users-action-deactivate' : 'users-action-activate' }}"
                                                >
                                                    {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('users.destroy', $user) }}"
                                                onsubmit="return confirm('Delete this staff user account permanently?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="users-action-delete">Delete</button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="users-empty-state">
                                    <div class="users-empty-state-title">No users found</div>
                                    <div class="users-empty-state-text">
                                        Try changing the filters or create a new user.
                                    </div>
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
