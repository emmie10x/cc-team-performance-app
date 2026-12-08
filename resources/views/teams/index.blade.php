@extends('layouts.app')



@section('title', 'CC Teams')



@section('content')



@php

    $canManageTeams = auth()->user()->isSuperAdmin();



    $totalTeams = $teams->count();

    $activeTeams = $teams->where('is_active', true)->count();

    $inactiveTeams = $teams->where('is_active', false)->count();

    $totalCounsellors = $teams->sum('counsellors_count');

@endphp



<style>

    .teams-page {

        --teams-blue: #2563eb;

        --teams-blue-soft: #eff6ff;

        --teams-green: #15803d;

        --teams-green-soft: #ecfdf3;

        --teams-red: #b91c1c;

        --teams-red-soft: #fef2f2;

        --teams-border: #e5eaf0;

        --teams-muted: #64748b;

        --teams-text: #0f172a;

        --teams-bg: #f7f9fc;

        padding: 28px 30px 40px;

        background: var(--teams-bg);

    }



    .teams-shell {

        max-width: 1480px;

        margin: 0 auto;

    }



    .teams-topbar {

        position: relative;

        isolation: isolate;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 24px;

        min-height: 0;

        margin-bottom: 18px;

        padding: 21px 25px;

        overflow: hidden;

        border: 1px solid rgba(147, 197, 253, .22);

        border-radius: 18px;

        background: linear-gradient(112deg, #142f55 0%, #1d4778 58%, #285b96 100%);

        box-shadow: 0 14px 30px rgba(23, 59, 105, .16);

    }



    .teams-topbar::before,

    .teams-topbar::after {

        position: absolute;

        z-index: -1;

        content: "";

        pointer-events: none;

        border: 1px solid rgba(191, 219, 254, .13);

        border-radius: 50%;

    }



    .teams-topbar::before {

        width: 290px;

        height: 290px;

        top: -178px;

        right: 10%;

    }



    .teams-topbar::after {

        width: 205px;

        height: 205px;

        top: -120px;

        right: 17%;

        background: rgba(147, 197, 253, .035);

    }



    .teams-kicker {

        margin: 0 0 6px;

        color: #bfdbfe;

        font-size: 9px;

        font-weight: 800;

        letter-spacing: .13em;

        text-transform: uppercase;

    }



    .teams-title {

        margin: 0;

        color: #fff;

        font-size: clamp(24px, 2.5vw, 30px);

        line-height: 1.15;

        font-weight: 800;

        letter-spacing: -.035em;

    }



    .teams-description {

        margin: 6px 0 0;

        color: #dbeafe;

        font-size: 12px;

        line-height: 1.45;

    }



    .teams-dashboard-link {

        position: relative;

        z-index: 1;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 8px;

        min-height: 36px;

        padding: 0 13px;

        border: 1px solid rgba(219, 234, 254, .34);

        border-radius: 999px;

        background: rgba(255, 255, 255, .10);

        color: #fff;

        font-size: 10px;

        font-weight: 750;

        text-decoration: none;

        white-space: nowrap;

        box-shadow: 0 4px 14px rgba(7, 24, 48, .10);

        backdrop-filter: blur(8px);

        transition: background .2s ease, border-color .2s ease, transform .2s ease;

    }



    .teams-dashboard-link:hover {

        background: rgba(255, 255, 255, .18);

        border-color: rgba(219, 234, 254, .55);

        transform: translateY(-1px);

    }



    .teams-alert {

        margin-bottom: 16px;

        padding: 11px 14px;

        border-radius: 10px;

        border: 1px solid;

        font-size: 10px;

        font-weight: 650;

    }



    .teams-alert.success {

        color: #166534;

        background: #f0fdf4;

        border-color: #bbf7d0;

    }



    .teams-alert.error {

        color: #991b1b;

        background: #fef2f2;

        border-color: #fecaca;

    }



    .teams-summary {

        display: grid;

        grid-template-columns: repeat(4, minmax(0, 1fr));

        gap: 12px;

        margin-bottom: 18px;

    }



    .teams-summary-card {

        padding: 16px 17px;

        border: 1px solid var(--teams-border);

        border-radius: 14px;

        background: #fff;

        box-shadow: 0 6px 20px rgba(15,23,42,.035);

    }



    .teams-summary-label {

        color: #94a3b8;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .08em;

        text-transform: uppercase;

    }



    .teams-summary-value {

        margin-top: 6px;

        color: var(--teams-text);

        font-size: 23px;

        line-height: 1;

        font-weight: 780;

    }



    .teams-summary-note {

        margin-top: 6px;

        color: var(--teams-muted);

        font-size: 9px;

    }



    .teams-layout {

        display: grid;

        grid-template-columns: minmax(0, 1.65fr) minmax(320px, .85fr);

        gap: 18px;

        align-items: start;

    }



    .teams-card {

        border: 1px solid var(--teams-border);

        border-radius: 16px;

        background: #fff;

        box-shadow: 0 8px 24px rgba(15,23,42,.035);

        overflow: hidden;

    }



    .teams-card-header {

        padding: 17px 18px 14px;

        border-bottom: 1px solid #edf1f5;

    }



    .teams-card-header-row {

        display: flex;

        align-items: flex-start;

        justify-content: space-between;

        gap: 14px;

    }



    .teams-card-title {

        margin: 0;

        color: var(--teams-text);

        font-size: 13px;

        font-weight: 750;

    }



    .teams-card-subtitle {

        margin-top: 4px;

        color: var(--teams-muted);

        font-size: 9px;

    }



    .teams-card-tools {

        display: flex;

        flex-wrap: wrap;

        justify-content: flex-end;

        gap: 8px;

    }



    .teams-search {

        width: min(240px, 46vw);

        height: 34px;

        padding: 0 11px;

        border: 1px solid #dfe5ec;

        border-radius: 9px;

        outline: none;

        background: #fff;

        color: var(--teams-text);

        font: inherit;

        font-size: 10px;

    }



    .teams-search:focus {

        border-color: #93c5fd;

        box-shadow: 0 0 0 3px rgba(37,99,235,.08);

    }



    .teams-filter {

        height: 34px;

        padding: 0 10px;

        border: 1px solid #dfe5ec;

        border-radius: 9px;

        background: #fff;

        color: #475569;

        font-size: 9px;

        font-weight: 650;

        outline: none;

    }



    .teams-list {

        padding: 4px 18px 14px;

    }



    .team-row {

        display: grid;

        grid-template-columns: 44px minmax(0, 1fr) auto;

        gap: 13px;

        align-items: center;

        min-height: 76px;

        padding: 12px 0;

        border-bottom: 1px solid #eef2f6;

    }



    .team-row:last-child {

        border-bottom: 0;

    }



    .team-avatar {

        width: 42px;

        height: 42px;

        display: flex;

        align-items: center;

        justify-content: center;

        border-radius: 12px;

        background: var(--teams-blue-soft);

        color: var(--teams-blue);

        font-size: 12px;

        font-weight: 800;

    }



    .team-main {

        min-width: 0;

    }



    .team-name {

        color: var(--teams-text);

        font-size: 11px;

        font-weight: 750;

        line-height: 1.3;

        word-break: break-word;

    }



    .team-meta {

        display: flex;

        flex-wrap: wrap;

        gap: 8px;

        margin-top: 5px;

        color: var(--teams-muted);

        font-size: 8px;

    }



    .team-status {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 4px 7px;

        border-radius: 999px;

        font-size: 8px;

        font-weight: 750;

    }



    .team-status.active {

        color: var(--teams-green);

        background: var(--teams-green-soft);

        border: 1px solid #bbf7d0;

    }



    .team-status.inactive {

        color: var(--teams-red);

        background: var(--teams-red-soft);

        border: 1px solid #fecaca;

    }



    .team-actions {

        display: flex;

        align-items: center;

        justify-content: flex-end;

        flex-wrap: wrap;

        gap: 7px;

    }



    .team-action,

    .team-action-button {

        min-height: 31px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 0 10px;

        border-radius: 8px;

        font-family: inherit;

        font-size: 8px;

        font-weight: 750;

        text-decoration: none;

        cursor: pointer;

        background: #fff;

    }



    .team-action.edit {

        color: var(--teams-blue);

        border: 1px solid #bfdbfe;

    }



    .team-action.edit:hover {

        background: var(--teams-blue-soft);

    }



    .team-action.deactivate {

        color: var(--teams-red);

        border: 1px solid #fecaca;

    }



    .team-action.activate {

        color: var(--teams-green);

        border: 1px solid #bbf7d0;

    }



    .team-action.deactivate:hover {

        background: var(--teams-red-soft);

    }



    .team-action.activate:hover {

        background: var(--teams-green-soft);

    }



    .teams-empty {

        padding: 55px 20px;

        text-align: center;

        color: var(--teams-muted);

        font-size: 10px;

    }



    .teams-empty strong {

        display: block;

        margin-bottom: 5px;

        color: #334155;

        font-size: 11px;

    }



    .create-team-panel {

        padding: 18px;

    }



    .create-team-heading {

        margin: 0;

        color: var(--teams-text);

        font-size: 15px;

        font-weight: 750;

    }



    .create-team-copy {

        margin: 5px 0 15px;

        color: var(--teams-muted);

        font-size: 9px;

        line-height: 1.45;

    }



    .teams-label {

        display: block;

        margin-bottom: 6px;

        color: #475569;

        font-size: 8px;

        font-weight: 750;

        letter-spacing: .05em;

        text-transform: uppercase;

    }



    .teams-input {

        width: 100%;

        height: 38px;

        padding: 0 11px;

        border: 1px solid #dfe5ec;

        border-radius: 9px;

        outline: none;

        background: #fff;

        color: var(--teams-text);

        font: inherit;

        font-size: 10px;

    }



    .teams-input:focus {

        border-color: #93c5fd;

        box-shadow: 0 0 0 3px rgba(37,99,235,.08);

    }



    .teams-primary-button {

        width: 100%;

        height: 38px;

        margin-top: 10px;

        border: 0;

        border-radius: 9px;

        background: var(--teams-blue);

        color: #fff;

        font-family: inherit;

        font-size: 10px;

        font-weight: 750;

        cursor: pointer;

        box-shadow: 0 6px 14px rgba(37,99,235,.18);

    }



    .teams-primary-button:hover {

        filter: brightness(.97);

    }



    .teams-note {

        margin-top: 12px;

        padding: 10px 11px;

        border: 1px solid #e8eef5;

        border-radius: 9px;

        background: #f8fafc;

        color: var(--teams-muted);

        font-size: 8px;

        line-height: 1.5;

    }



    .teams-modal {

        position: fixed;

        inset: 0;

        z-index: 9999;

        display: flex;

        align-items: center;

        justify-content: center;

        padding: 20px;

        background: rgba(15,23,42,.54);

        backdrop-filter: blur(6px);

    }



    .teams-modal[hidden] {

        display: none;

    }



    .teams-modal-dialog {

        width: min(500px, calc(100vw - 36px));

        overflow: hidden;

        border: 1px solid var(--teams-border);

        border-radius: 16px;

        background: #fff;

        box-shadow: 0 28px 72px rgba(15,23,42,.24);

    }



    .teams-modal-header {

        display: flex;

        align-items: flex-start;

        justify-content: space-between;

        gap: 14px;

        padding: 18px 19px 14px;

        border-bottom: 1px solid #edf1f5;

    }



    .teams-modal-title {

        margin: 0;

        color: var(--teams-text);

        font-size: 15px;

        font-weight: 750;

    }



    .teams-modal-subtitle {

        margin-top: 4px;

        color: var(--teams-muted);

        font-size: 9px;

    }



    .teams-modal-close {

        width: 34px;

        height: 34px;

        border: 1px solid #dfe5ec;

        border-radius: 9px;

        background: #fff;

        color: #64748b;

        font-size: 17px;

        line-height: 1;

        cursor: pointer;

    }



    .teams-modal-body {

        padding: 18px 19px 19px;

    }



    .teams-edit-meta {

        margin-bottom: 14px;

        padding: 10px 11px;

        border: 1px solid #e8eef5;

        border-radius: 9px;

        background: #f8fafc;

        color: #64748b;

        font-size: 9px;

    }



    .teams-modal-actions {

        display: flex;

        justify-content: flex-end;

        gap: 8px;

        margin-top: 15px;

    }



    .teams-secondary-button,

    .teams-save-button {

        min-height: 34px;

        padding: 0 12px;

        border-radius: 9px;

        font-family: inherit;

        font-size: 9px;

        font-weight: 750;

        cursor: pointer;

    }



    .teams-secondary-button {

        border: 1px solid #dfe5ec;

        background: #fff;

        color: #475569;

    }



    .teams-save-button {

        border: 0;

        background: var(--teams-blue);

        color: #fff;

    }



    body.teams-modal-open {

        overflow: hidden;

    }



    @media (max-width: 1050px) {

        .teams-layout {

            grid-template-columns: 1fr;

        }

    }



    @media (max-width: 760px) {

        .teams-page {

            padding: 20px 16px 28px;

        }



        .teams-topbar {

            min-height: 0;

            align-items: flex-start;

            flex-direction: column;
            gap: 13px;

            padding: 18px 19px;

        }



        .teams-dashboard-link {

            align-self: flex-start;

        }



        .teams-summary {

            grid-template-columns: repeat(2, minmax(0, 1fr));

        }



        .teams-card-header-row {

            flex-direction: column;

        }



        .teams-card-tools {

            width: 100%;

            justify-content: stretch;

        }



        .teams-search {

            width: 100%;

            flex: 1;

        }



        .team-row {

            grid-template-columns: 42px minmax(0, 1fr);

        }



        .team-actions {

            grid-column: 2;

            justify-content: flex-start;

        }

    }



    @media (max-width: 500px) {

        .teams-summary {

            grid-template-columns: 1fr;

        }

    }



    /* ==============================================================
       CC TEAMS — MATCH COUNSELLORS PAGE UI
       Visual-only overrides. Blade permissions, routes and JS intact.
       ============================================================== */

    .teams-page {
        --teams-blue: #315efb !important;
        --teams-blue-soft: #edf4ff !important;
        --teams-green: #15845a !important;
        --teams-green-soft: #e9f8f0 !important;
        --teams-red: #c24141 !important;
        --teams-red-soft: #fff0f0 !important;
        --teams-border: #dce7f7 !important;
        --teams-muted: #7185a5 !important;
        --teams-text: #172b49 !important;
        --teams-bg: #f3f6fc !important;
        width: 100% !important;
        max-width: 1600px !important;
        margin: 0 auto !important;
        padding: 10px 10px 30px !important;
        color: #172b49 !important;
        background: linear-gradient(180deg, #f3f6fc 0%, #f7f9fd 48%, #f1f5fb 100%) !important;
        font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif !important;
        font-size: 12px !important;
        line-height: 1.45 !important;
        font-weight: 400 !important;
    }

    .teams-page,
    .teams-page * {
        box-sizing: border-box;
        font-weight: 400 !important;
    }

    .teams-shell {
        max-width: 1600px !important;
    }

    /* Compact navy-to-blue page banner. */
    .teams-topbar {
        position: relative !important;
        isolation: isolate !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 20px !important;
        min-height: 116px !important;
        margin: 0 0 18px !important;
        padding: 21px 26px !important;
        overflow: hidden !important;
        border: 1px solid #294d80 !important;
        border-radius: 15px !important;
        background: linear-gradient(110deg, #172f52 0%, #21477f 56%, #315efb 100%) !important;
        box-shadow: 0 9px 24px rgba(23,45,80,.13) !important;
    }

    .teams-topbar::before,
    .teams-topbar::after {
        z-index: -1 !important;
        border-color: rgba(255,255,255,.13) !important;
        pointer-events: none !important;
    }

    .teams-topbar::before {
        width: 250px !important;
        height: 250px !important;
        top: -142px !important;
        right: 10% !important;
    }

    .teams-topbar::after {
        width: 205px !important;
        height: 205px !important;
        top: -120px !important;
        right: 17% !important;
        background: rgba(255,255,255,.025) !important;
        box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 46px rgba(255,255,255,.022) !important;
    }

    .teams-kicker {
        margin: 0 0 5px !important;
        color: #a9caff !important;
        font-size: 9px !important;
        font-weight: 500 !important;
        letter-spacing: .11em !important;
    }

    .teams-title {
        margin: 0 !important;
        color: #fff !important;
        font-size: clamp(25px, 2.1vw, 29px) !important;
        line-height: 1.2 !important;
        font-weight: 500 !important;
        letter-spacing: -.025em !important;
    }

    .teams-description {
        margin: 7px 0 0 !important;
        color: #e2ebf8 !important;
        font-size: 11px !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    .teams-dashboard-link {
        position: relative !important;
        z-index: 2 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 7px !important;
        min-height: 33px !important;
        padding: 0 12px !important;
        border: 1px solid rgba(219,234,254,.38) !important;
        border-radius: 8px !important;
        background: rgba(255,255,255,.10) !important;
        color: #f8fbff !important;
        font-size: 9px !important;
        font-weight: 500 !important;
        text-decoration: none !important;
        box-shadow: 0 4px 12px rgba(7,24,48,.08) !important;
        backdrop-filter: blur(8px);
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .teams-dashboard-link:hover {
        background: rgba(255,255,255,.18) !important;
        border-color: rgba(219,234,254,.58) !important;
        color: #fff !important;
        transform: translateY(-1px);
    }

    /* Flash messages. */
    .teams-alert {
        margin-bottom: 14px !important;
        padding: 10px 13px !important;
        border-radius: 9px !important;
        font-size: 10px !important;
        line-height: 1.45 !important;
        font-weight: 400 !important;
    }

    .teams-alert.success {
        color: #166534 !important;
        background: #ecfdf4 !important;
        border-color: #bbf7d0 !important;
    }

    .teams-alert.error {
        color: #9a3412 !important;
        background: #fff7ed !important;
        border-color: #fed7aa !important;
    }

    /* Four compact dashboard summary cards. */
    .teams-summary {
        grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
        gap: 10px !important;
        margin-bottom: 17px !important;
    }

    .teams-summary-card {
        min-width: 0 !important;
        padding: 13px 14px !important;
        border: 1px solid #e2eaf5 !important;
        border-radius: 11px !important;
        background: linear-gradient(130deg, #f7faff 0%, #fff 78%) !important;
        box-shadow: 0 3px 10px rgba(37,99,235,.035) !important;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .teams-summary-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(37,99,235,.075) !important;
    }

    .teams-summary-label {
        color: #55739e !important;
        font-size: 7px !important;
        font-weight: 500 !important;
        letter-spacing: .07em !important;
    }

    .teams-summary-value {
        margin-top: 6px !important;
        color: #173b75 !important;
        font-size: clamp(20px, 1.8vw, 24px) !important;
        line-height: 1.15 !important;
        font-weight: 500 !important;
        letter-spacing: -.025em !important;
    }

    .teams-summary-note {
        margin-top: 4px !important;
        color: #8191a8 !important;
        font-size: 8px !important;
        font-weight: 400 !important;
    }

    /* Directory and create-team cards. */
    .teams-layout {
        grid-template-columns: minmax(0, 1.65fr) minmax(300px, .85fr) !important;
        gap: 15px !important;
        align-items: start !important;
    }

    .teams-card {
        border: 1px solid #e0e8f3 !important;
        border-radius: 13px !important;
        background: #fff !important;
        box-shadow: 0 5px 15px rgba(27,48,87,.035) !important;
        overflow: hidden !important;
    }

    .teams-card-header {
        padding: 14px 17px !important;
        border-bottom: 1px solid #e5edf8 !important;
        background: linear-gradient(110deg, #f2f6ff 0%, #fff 100%) !important;
    }

    .teams-card-header-row {
        align-items: center !important;
        gap: 12px !important;
    }

    .teams-card-title,
    .create-team-heading,
    .teams-modal-title {
        margin: 0 !important;
        color: #172b49 !important;
        font-size: 14px !important;
        line-height: 1.35 !important;
        font-weight: 500 !important;
        letter-spacing: -.01em !important;
    }

    .teams-card-subtitle {
        margin-top: 4px !important;
        color: #8191a8 !important;
        font-size: 9px !important;
        line-height: 1.45 !important;
        font-weight: 400 !important;
    }

    .teams-card-tools {
        gap: 8px !important;
    }

    .teams-search,
    .teams-filter,
    .teams-input {
        min-height: 38px !important;
        height: 38px !important;
        padding: 0 10px !important;
        border: 1px solid #d6e2f2 !important;
        border-radius: 8px !important;
        outline: none !important;
        background: #fff !important;
        color: #263b59 !important;
        font-family: inherit !important;
        font-size: 10px !important;
        font-weight: 400 !important;
        line-height: 1.4 !important;
        box-shadow: none !important;
    }

    .teams-search {
        width: min(240px, 46vw) !important;
    }

    .teams-filter {
        color: #526b91 !important;
    }

    .teams-search:focus,
    .teams-filter:focus,
    .teams-input:focus {
        border-color: #86a1ff !important;
        box-shadow: 0 0 0 3px rgba(49,94,251,.10) !important;
        outline: none !important;
    }

    /* Team rows and initials. */
    .teams-list {
        padding: 4px 17px 13px !important;
    }

    .team-row {
        grid-template-columns: 40px minmax(0, 1fr) auto !important;
        gap: 12px !important;
        min-height: 70px !important;
        padding: 11px 0 !important;
        border-bottom-color: #edf2f8 !important;
    }

    .team-avatar {
        width: 38px !important;
        height: 38px !important;
        border: 1px solid #c9dcff !important;
        border-radius: 10px !important;
        background: linear-gradient(135deg, #e4efff, #cfe0ff) !important;
        color: #1d4ed8 !important;
        font-size: 11px !important;
        font-weight: 500 !important;
    }

    .team-name {
        color: #172b49 !important;
        font-size: 11px !important;
        line-height: 1.35 !important;
        font-weight: 500 !important;
    }

    .team-meta {
        gap: 8px !important;
        margin-top: 5px !important;
        color: #8191a8 !important;
        font-size: 8px !important;
        line-height: 1.4 !important;
        font-weight: 400 !important;
    }

    .team-status {
        gap: 5px !important;
        padding: 4px 7px !important;
        border-radius: 999px !important;
        font-size: 8px !important;
        font-weight: 500 !important;
    }

    .team-status.active {
        color: #16734d !important;
        background: #e9f8f0 !important;
        border: 1px solid #d0efdf !important;
    }

    .team-status.inactive {
        color: #b53b3b !important;
        background: #fff0f0 !important;
        border: 1px solid #f5dada !important;
    }

    .team-actions {
        gap: 6px !important;
    }

    .team-action,
    .team-action-button {
        min-height: 30px !important;
        padding: 0 9px !important;
        border-radius: 7px !important;
        font-family: inherit !important;
        font-size: 8px !important;
        line-height: 1.2 !important;
        font-weight: 500 !important;
        box-shadow: none !important;
        transition: background .15s ease, border-color .15s ease, transform .15s ease;
    }

    .team-action.edit {
        color: #2458c6 !important;
        border: 1px solid #cbdcff !important;
        background: #f4f8ff !important;
    }

    .team-action.edit:hover {
        background: #eaf2ff !important;
    }

    .team-action.deactivate {
        color: #b53b3b !important;
        border: 1px solid #f2d5d5 !important;
        background: #fffafa !important;
    }

    .team-action.activate {
        color: #16734d !important;
        border: 1px solid #d0efdf !important;
        background: #f7fdf9 !important;
    }

    .team-action.deactivate:hover {
        background: #fff0f0 !important;
    }

    .team-action.activate:hover {
        background: #e9f8f0 !important;
    }

    .teams-empty {
        padding: 28px 18px !important;
        color: #7185a5 !important;
        font-size: 10px !important;
        font-weight: 400 !important;
    }

    .teams-empty strong {
        display: block !important;
        margin-bottom: 5px !important;
        color: #263b59 !important;
        font-size: 11px !important;
        font-weight: 500 !important;
    }

    /* Create-team panel and form controls. */
    .create-team-panel {
        padding: 16px !important;
    }

    .create-team-copy {
        margin: 5px 0 14px !important;
        color: #8191a8 !important;
        font-size: 9px !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    .teams-label {
        display: block !important;
        margin-bottom: 5px !important;
        color: #617895 !important;
        font-size: 8px !important;
        font-weight: 500 !important;
        letter-spacing: .06em !important;
    }

    .teams-input {
        width: 100% !important;
        padding: 0 10px !important;
    }

    .teams-primary-button,
    .teams-save-button,
    .teams-secondary-button {
        min-height: 34px !important;
        padding: 0 12px !important;
        border-radius: 8px !important;
        font-family: inherit !important;
        font-size: 9px !important;
        font-weight: 500 !important;
        cursor: pointer !important;
        transition: background .15s ease, transform .15s ease, box-shadow .15s ease;
    }

    .teams-primary-button,
    .teams-save-button {
        border: 1px solid #2563eb !important;
        background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important;
        color: #fff !important;
        box-shadow: 0 4px 10px rgba(37,99,235,.13) !important;
    }

    .teams-primary-button {
        width: 100% !important;
        height: 36px !important;
        margin-top: 9px !important;
    }

    .teams-primary-button:hover,
    .teams-save-button:hover {
        background: linear-gradient(135deg, #2563eb, #173fae) !important;
        color: #fff !important;
    }

    .teams-secondary-button {
        border: 1px solid #d6e2f2 !important;
        background: #fff !important;
        color: #526b91 !important;
    }

    .teams-note,
    .teams-edit-meta {
        border: 1px solid #dce7f7 !important;
        border-radius: 9px !important;
        background: linear-gradient(110deg, #f1f6ff, #fff) !important;
        color: #647895 !important;
        font-size: 8px !important;
        line-height: 1.5 !important;
        font-weight: 400 !important;
    }

    .teams-note {
        margin-top: 11px !important;
        padding: 10px 11px !important;
    }

    /* Edit modal. */
    .teams-modal {
        padding: 18px !important;
        background: rgba(15,23,42,.52) !important;
        backdrop-filter: blur(6px);
    }

    .teams-modal-dialog {
        border: 1px solid #dce7f7 !important;
        border-radius: 14px !important;
        background: #fff !important;
        box-shadow: 0 24px 60px rgba(15,23,42,.20) !important;
    }

    .teams-modal-header {
        padding: 15px 17px 13px !important;
        border-bottom: 1px solid #e5edf8 !important;
        background: linear-gradient(110deg, #f2f6ff 0%, #fff 100%) !important;
    }

    .teams-modal-subtitle {
        margin-top: 4px !important;
        color: #8191a8 !important;
        font-size: 9px !important;
        line-height: 1.45 !important;
        font-weight: 400 !important;
    }

    .teams-modal-close {
        width: 31px !important;
        height: 31px !important;
        border: 1px solid #dce5f2 !important;
        border-radius: 8px !important;
        background: #fff !important;
        color: #647895 !important;
        font-size: 16px !important;
        font-weight: 400 !important;
    }

    .teams-modal-body {
        padding: 16px 17px 17px !important;
    }

    .teams-edit-meta {
        margin-bottom: 13px !important;
        padding: 9px 10px !important;
        font-size: 9px !important;
    }

    .teams-modal-actions {
        gap: 8px !important;
        margin-top: 14px !important;
    }

    /* Semantic green / red states stay distinguishable. */
    .teams-page strong,
    .teams-page b {
        font-weight: 500 !important;
    }

    /* Responsive layout retains the existing mobile behaviour. */
    @media (max-width: 1050px) {
        .teams-layout {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 760px) {
        .teams-page {
            padding: 7px 5px 24px !important;
        }

        .teams-topbar {
            align-items: flex-start !important;
            flex-direction: column !important;
            gap: 12px !important;
            min-height: 0 !important;
            padding: 18px !important;
            border-radius: 14px !important;
        }

        .teams-dashboard-link {
            align-self: flex-start !important;
        }

        .teams-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .teams-card-header-row {
            align-items: stretch !important;
            flex-direction: column !important;
        }

        .teams-card-tools {
            width: 100% !important;
            justify-content: stretch !important;
        }

        .teams-search {
            width: 100% !important;
            flex: 1 1 auto !important;
        }

        .team-row {
            grid-template-columns: 38px minmax(0, 1fr) !important;
        }

        .team-actions {
            grid-column: 2 !important;
            justify-content: flex-start !important;
        }
    }

    @media (max-width: 500px) {
        .teams-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .teams-card-header,
        .create-team-panel {
            padding: 13px !important;
        }
    }

</style>



<div class="teams-page">



    <div class="teams-shell">



        <div class="teams-topbar">



            <div>

                <p class="teams-kicker">Team Management</p>

                <h1 class="teams-title">CC Teams</h1>

                <p class="teams-description">

                    Manage CC teams and view their current counsellor strength.

                </p>

            </div>



            <a

                href="{{ route('dashboard') }}"

                class="teams-dashboard-link"

            >

                ← Dashboard

            </a>



        </div>





        @if(session('success'))

            <div class="teams-alert success">

                {{ session('success') }}

            </div>

        @endif



        @if($errors->any())

            <div class="teams-alert error">

                {{ $errors->first() }}

            </div>

        @endif





        <div class="teams-summary">



            <div class="teams-summary-card">

                <div class="teams-summary-label">Teams</div>

                <div class="teams-summary-value">

                    {{ number_format($totalTeams) }}

                </div>

                <div class="teams-summary-note">

                    Configured teams

                </div>

            </div>



            <div class="teams-summary-card">

                <div class="teams-summary-label">Counsellors</div>

                <div class="teams-summary-value">

                    {{ number_format($totalCounsellors) }}

                </div>

                <div class="teams-summary-note">

                    Current team strength

                </div>

            </div>



            <div class="teams-summary-card">

                <div class="teams-summary-label">Active</div>

                <div class="teams-summary-value">

                    {{ number_format($activeTeams) }}

                </div>

                <div class="teams-summary-note">

                    Available teams

                </div>

            </div>



            <div class="teams-summary-card">

                <div class="teams-summary-label">Inactive</div>

                <div class="teams-summary-value">

                    {{ number_format($inactiveTeams) }}

                </div>

                <div class="teams-summary-note">

                    Disabled teams

                </div>

            </div>



        </div>





        <div class="teams-layout">



            <section class="teams-card">



                <div class="teams-card-header">



                    <div class="teams-card-header-row">



                        <div>

                            <h2 class="teams-card-title">

                                Team Directory

                            </h2>



                            <div class="teams-card-subtitle">

                                {{ number_format($totalTeams) }}

                                {{ $totalTeams === 1 ? 'team' : 'teams' }}

                                configured

                            </div>

                        </div>



                        <div class="teams-card-tools">



                            <input

                                type="search"

                                id="teamSearch"

                                class="teams-search"

                                placeholder="Search teams..."

                                autocomplete="off"

                            >



                            <select

                                id="teamStatusFilter"

                                class="teams-filter"

                            >

                                <option value="all">

                                    All

                                </option>

                                <option value="active">

                                    Active

                                </option>

                                <option value="inactive">

                                    Inactive

                                </option>

                            </select>



                        </div>



                    </div>



                </div>





                <div

                    class="teams-list"

                    id="teamList"

                >



                    @forelse($teams as $team)



                        @php

                            $teamInitials = collect(

                                preg_split(

                                    '/\s+/',

                                    trim($team->name)

                                )

                            )

                                ->filter()

                                ->take(2)

                                ->map(fn ($part) =>

                                    strtoupper(substr($part, 0, 1))

                                )

                                ->implode('');

                        @endphp



                        <div

                            class="team-row"

                            data-team-name="{{ strtolower($team->name) }}"

                            data-team-status="{{ $team->is_active ? 'active' : 'inactive' }}"

                        >



                            <div class="team-avatar">

                                {{ $teamInitials ?: '?' }}

                            </div>



                            <div class="team-main">



                                <div class="team-name">

                                    {{ $team->name }}

                                </div>



                                <div class="team-meta">



                                    <span>

                                        {{ number_format($team->counsellors_count) }}

                                        {{ $team->counsellors_count === 1 ? 'counsellor' : 'counsellors' }}

                                    </span>



                                    <span

                                        class="team-status {{ $team->is_active ? 'active' : 'inactive' }}"

                                    >

                                        <span>

                                            ●

                                        </span>



                                        {{ $team->is_active ? 'Active' : 'Inactive' }}

                                    </span>



                                </div>



                            </div>





                            <div class="team-actions">



                                @if($canManageTeams)



                                    <button

                                        type="button"

                                        class="team-action edit"

                                        onclick="openTeamEditModal(

                                            {{ $team->id }},

                                            @js($team->name),

                                            {{ (int) $team->counsellors_count }}

                                        )"

                                    >

                                        Edit

                                    </button>



                                    <form

                                        method="POST"

                                        action="{{ route('teams.toggle-status', $team) }}"

                                        style="margin:0;"

                                    >

                                        @csrf

                                        @method('PATCH')



                                        <button

                                            type="submit"

                                            class="team-action {{ $team->is_active ? 'deactivate' : 'activate' }}"

                                        >

                                            {{ $team->is_active ? 'Deactivate' : 'Activate' }}

                                        </button>

                                    </form>



                                @endif



                            </div>



                        </div>



                    @empty



                        <div class="teams-empty">

                            <strong>No teams found</strong>

                            There are no teams available for this account.

                        </div>



                    @endforelse



                    <div

                        class="teams-empty"

                        id="teamSearchEmpty"

                        hidden

                    >

                        <strong>No matching teams</strong>

                        Try a different search or status filter.

                    </div>



                </div>



            </section>





            @if($canManageTeams)



                <aside class="teams-card">



                    <div class="create-team-panel">



                        <h2 class="create-team-heading">

                            Create New Team

                        </h2>



                        <p class="create-team-copy">

                            Add a new CC team without affecting existing teams

                            or historical performance records.

                        </p>



                        <form

                            method="POST"

                            action="{{ route('teams.store') }}"

                        >

                            @csrf



                            <label

                                for="teamName"

                                class="teams-label"

                            >

                                Team Name

                            </label>



                            <input

                                type="text"

                                name="name"

                                id="teamName"

                                class="teams-input"

                                value="{{ old('name') }}"

                                maxlength="100"

                                placeholder="e.g. Engineering"

                                required

                            >



                            <button

                                type="submit"

                                class="teams-primary-button"

                            >

                                + Create Team

                            </button>

                        </form>



                        <div class="teams-note">

                            Existing teams are preserved to maintain historical

                            performance data. Editing a name updates the

                            existing team record.

                        </div>



                    </div>



                </aside>



            @endif



        </div>



    </div>





    @if($canManageTeams)



        <div

            class="teams-modal"

            id="teamEditModal"

            hidden

            aria-hidden="true"

        >



            <div

                class="teams-modal-dialog"

                role="dialog"

                aria-modal="true"

                aria-labelledby="teamEditModalTitle"

            >



                <div class="teams-modal-header">



                    <div>



                        <h3

                            class="teams-modal-title"

                            id="teamEditModalTitle"

                        >

                            Edit Team

                        </h3>



                        <div class="teams-modal-subtitle">

                            Rename the existing team without creating a new

                            team record.

                        </div>



                    </div>



                    <button

                        type="button"

                        class="teams-modal-close"

                        onclick="closeTeamEditModal()"

                        aria-label="Close edit team modal"

                    >

                        ×

                    </button>



                </div>





                <div class="teams-modal-body">



                    <div

                        class="teams-edit-meta"

                        id="teamEditMeta"

                    >

                        Current counsellors: 0

                    </div>



                    <form

                        method="POST"

                        id="teamEditForm"

                    >

                        @csrf

                        @method('PATCH')



                        <label

                            for="teamEditName"

                            class="teams-label"

                        >

                            Team Name

                        </label>



                        <input

                            type="text"

                            name="name"

                            id="teamEditName"

                            class="teams-input"

                            maxlength="100"

                            required

                        >



                        <div class="teams-modal-actions">



                            <button

                                type="button"

                                class="teams-secondary-button"

                                onclick="closeTeamEditModal()"

                            >

                                Cancel

                            </button>



                            <button

                                type="submit"

                                class="teams-save-button"

                            >

                                Save Changes

                            </button>



                        </div>



                    </form>



                </div>



            </div>



        </div>





        <script>

            function openTeamEditModal(

                teamId,

                teamName,

                counsellorCount

            ) {



                const modal =

                    document.getElementById(

                        'teamEditModal'

                    );



                const form =

                    document.getElementById(

                        'teamEditForm'

                    );



                const input =

                    document.getElementById(

                        'teamEditName'

                    );



                const meta =

                    document.getElementById(

                        'teamEditMeta'

                    );



                if (!modal || !form || !input || !meta) {

                    return;

                }



                form.action =

                    "{{ url('/teams') }}/" +

                    teamId;



                input.value = teamName;



                meta.textContent =

                    'Current counsellors: ' +

                    Number(

                        counsellorCount || 0

                    ).toLocaleString();



                modal.hidden = false;



                modal.setAttribute(

                    'aria-hidden',

                    'false'

                );



                document.body.classList.add(

                    'teams-modal-open'

                );



                input.focus();



                input.select();

            }



            function closeTeamEditModal() {



                const modal =

                    document.getElementById(

                        'teamEditModal'

                    );



                if (!modal) {

                    return;

                }



                modal.hidden = true;



                modal.setAttribute(

                    'aria-hidden',

                    'true'

                );



                document.body.classList.remove(

                    'teams-modal-open'

                );

            }



            document.addEventListener(

                'keydown',

                function (event) {



                    if (

                        event.key === 'Escape'

                    ) {



                        const modal =

                            document.getElementById(

                                'teamEditModal'

                            );



                        if (

                            modal &&

                            !modal.hidden

                        ) {

                            closeTeamEditModal();

                        }

                    }

                }

            );



            document.getElementById(

                'teamEditModal'

            )?.addEventListener(

                'click',

                function (event) {



                    if (

                        event.target === this

                    ) {

                        closeTeamEditModal();

                    }

                }

            );



            const teamSearch =

                document.getElementById(

                    'teamSearch'

                );



            const teamStatusFilter =

                document.getElementById(

                    'teamStatusFilter'

                );



            const teamRows =

                Array.from(

                    document.querySelectorAll(

                        '.team-row'

                    )

                );



            const teamSearchEmpty =

                document.getElementById(

                    'teamSearchEmpty'

                );



            function filterTeams() {



                const search =

                    (

                        teamSearch?.value ||

                        ''

                    )

                        .trim()

                        .toLowerCase();



                const status =

                    teamStatusFilter?.value ||

                    'all';



                let visibleCount = 0;



                teamRows.forEach(

                    function (row) {



                        const name =

                            row.dataset.teamName ||

                            '';



                        const rowStatus =

                            row.dataset.teamStatus ||

                            '';



                        const matchesSearch =

                            !search ||

                            name.includes(search);



                        const matchesStatus =

                            status === 'all' ||

                            rowStatus === status;



                        const visible =

                            matchesSearch &&

                            matchesStatus;



                        row.style.display =

                            visible

                                ? ''

                                : 'none';



                        if (visible) {

                            visibleCount++;

                        }

                    }

                );



                if (teamSearchEmpty) {

                    teamSearchEmpty.hidden =

                        teamRows.length === 0 ||

                        visibleCount !== 0;

                }

            }



            teamSearch?.addEventListener(

                'input',

                filterTeams

            );



            teamStatusFilter?.addEventListener(

                'change',

                filterTeams

            );

        </script>



    @endif



</div>



@endsection
