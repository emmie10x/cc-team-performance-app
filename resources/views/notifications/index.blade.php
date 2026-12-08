@extends('layouts.app')



@section('title', 'Notifications Center')



@section('content')

<style>

    .nc-page{max-width:1440px;margin:0 auto;padding:8px 0 36px;color:#101828}

    .nc-header{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:24px}

    .nc-eyebrow{margin:0 0 7px;color:#667085;font-size:10px;font-weight:800;letter-spacing:.11em;text-transform:uppercase}

    .nc-title{margin:0;font-size:29px;line-height:1.2;font-weight:800;letter-spacing:-.035em}

    .nc-subtitle{margin:8px 0 0;color:#667085;font-size:13px;line-height:1.6}

    .nc-role{display:inline-flex;align-items:center;gap:7px;padding:8px 11px;border:1px solid #e4e7ec;border-radius:9px;background:#fff;color:#475467;font-size:11px;font-weight:750}

    .nc-dot{width:7px;height:7px;border-radius:50%;background:#2563eb}

    .nc-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:22px}

    .nc-stat{padding:17px 19px;border:1px solid #e4e7ec;border-radius:13px;background:#fff;box-shadow:0 2px 8px rgba(16,24,40,.025)}

    .nc-stat-label{color:#667085;font-size:11px;font-weight:650}

    .nc-stat-value{margin-top:8px;font-size:25px;line-height:1.1;font-weight:800;letter-spacing:-.025em}

    .nc-stat-foot{margin-top:6px;color:#98a2b3;font-size:10px}

    .nc-workspace{overflow:hidden;border:1px solid #e4e7ec;border-radius:14px;background:#fff;box-shadow:0 3px 12px rgba(16,24,40,.03)}

    .nc-workspace-head{display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap;padding:18px 20px;border-bottom:1px solid #eaecf0}

    .nc-workspace-title{margin:0;font-size:16px;font-weight:800}

    .nc-workspace-count{color:#667085;font-size:11px}

    .nc-filters{display:flex;align-items:center;gap:6px;flex-wrap:wrap;padding:12px 18px;border-bottom:1px solid #eaecf0;background:#fcfcfd}

    .nc-filter{display:inline-flex;align-items:center;gap:7px;padding:8px 11px;border:1px solid transparent;border-radius:8px;color:#475467;text-decoration:none;font-size:11px;font-weight:750}

    .nc-filter:hover{background:#f2f4f7}

    .nc-filter.active{border-color:#d1e0ff;background:#eff4ff;color:#1849a9}

    .nc-filter-count{display:inline-flex;align-items:center;justify-content:center;min-width:17px;height:17px;padding:0 4px;border-radius:99px;background:#f2f4f7;color:#475467;font-size:9px;font-weight:800}

    .nc-filter.active .nc-filter-count{background:#dbeafe;color:#1849a9}

    .nc-notice{margin:16px 20px 0;padding:12px 14px;border:1px solid #abefc6;border-radius:9px;background:#ecfdf3;color:#067647;font-size:12px;line-height:1.6}

    .nc-notice-error{border-color:#fecdca;background:#fef3f2;color:#b42318}

    .nc-list{display:flex;flex-direction:column}

    .nc-item{padding:19px 20px;border-bottom:1px solid #eaecf0}

    .nc-item:last-child{border-bottom:0}

    .nc-item-unread{background:#fffdf7;box-shadow:inset 3px 0 #f79009}

    .nc-item-pending{box-shadow:inset 3px 0 #f79009}

    .nc-item-head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap}

    .nc-item-main{display:flex;align-items:flex-start;gap:13px;min-width:0;flex:1}

    .nc-item-icon{display:flex;align-items:center;justify-content:center;flex:0 0 40px;width:40px;height:40px;border-radius:10px;background:#f2f4f7;color:#475467}

    .nc-item-icon svg{width:19px;height:19px}

    .nc-icon-blue{background:#eff4ff;color:#3538cd}

    .nc-icon-amber{background:#fffaeb;color:#b54708}

    .nc-icon-red{background:#fef3f2;color:#b42318}

    .nc-item-title{margin:1px 0 5px;font-size:14px;font-weight:800;line-height:1.4}

    .nc-item-subtitle{color:#667085;font-size:11px;line-height:1.6;overflow-wrap:anywhere}

    .nc-statuses{display:flex;justify-content:flex-end;align-items:center;gap:6px;flex-wrap:wrap}

    .nc-badge{display:inline-flex;align-items:center;padding:5px 8px;border-radius:999px;background:#f2f4f7;color:#475467;font-size:9px;font-weight:800;white-space:nowrap}

    .nc-badge-unread,.nc-badge-pending{background:#fef0c7;color:#93370d}

    .nc-badge-success{background:#dcfae6;color:#067647}

    .nc-badge-danger{background:#fee4e2;color:#b42318}

    .nc-badge-info{background:#eff8ff;color:#175cd3}

    .nc-description{margin:14px 0 0;padding:13px 14px;border:1px solid #eaecf0;border-radius:9px;background:#fcfcfd;color:#344054;font-size:12px;line-height:1.7;white-space:pre-line;overflow-wrap:anywhere}

    .nc-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;margin-top:13px}

    .nc-detail{padding:12px 13px;border:1px solid #eaecf0;border-radius:9px;background:#fff}

    .nc-detail-label{margin-bottom:6px;color:#667085;font-size:9px;font-weight:800;letter-spacing:.06em;text-transform:uppercase}

    .nc-detail-value{color:#344054;font-size:12px;line-height:1.65;overflow-wrap:anywhere}

    .nc-meta{display:flex;flex-wrap:wrap;gap:7px 16px;margin-top:11px;color:#667085;font-size:10px;line-height:1.6}

    .nc-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:14px}

    .nc-button{display:inline-flex;align-items:center;justify-content:center;min-height:36px;padding:8px 12px;border:1px solid #d0d5dd;border-radius:8px;background:#fff;color:#344054;font:inherit;font-size:11px;font-weight:800;text-decoration:none;cursor:pointer}

    .nc-button:hover{background:#f9fafb}

    .nc-button-primary{border-color:#2563eb;background:#2563eb;color:#fff}

    .nc-button-primary:hover{background:#1d4ed8;color:#fff}

    .nc-button-success{border-color:#12b76a;background:#ecfdf3;color:#067647}

    .nc-button-success:hover{background:#d1fadf}

    .nc-button-call{border-color:#84adff;background:#eff8ff;color:#175cd3}

    .nc-button-danger{border-color:#fda29b;background:#fff;color:#b42318}

    .nc-button-danger:hover{background:#fef3f2}

    .nc-inline-form{display:inline-flex;margin:0}

    .nc-form-panel{margin-top:14px;padding:16px;border:1px solid #e4e7ec;border-radius:10px;background:#fcfcfd}

    .nc-form-title{margin:0 0 12px;font-size:12px;font-weight:800}

    .nc-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}

    .nc-field{display:flex;flex-direction:column;gap:6px}

    .nc-field label{color:#475467;font-size:10px;font-weight:750;line-height:1.5}

    .nc-field input,.nc-field textarea{width:100%;box-sizing:border-box;min-height:38px;padding:9px 10px;border:1px solid #d0d5dd;border-radius:8px;background:#fff;color:#101828;font:inherit;font-size:11px}

    .nc-field textarea{min-height:72px;resize:vertical}

    .nc-field input:focus,.nc-field textarea:focus{outline:none;border-color:#84adff;box-shadow:0 0 0 3px rgba(37,99,235,.09)}

    .nc-helper{margin:0 0 12px;color:#667085;font-size:10px;line-height:1.6}

    .nc-empty{padding:52px 20px;text-align:center}

    .nc-empty-icon{display:inline-flex;align-items:center;justify-content:center;width:48px;height:48px;margin-bottom:12px;border:1px solid #e4e7ec;border-radius:14px;background:#fcfcfd;color:#667085}

    .nc-empty-icon svg{width:22px;height:22px}

    .nc-empty-title{margin:0 0 7px;font-size:15px;font-weight:800}

    .nc-empty-copy{margin:0;color:#667085;font-size:12px;line-height:1.6}

    .nc-pagination{padding:16px 20px;border-top:1px solid #eaecf0}

    .nc-pagination nav{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}

    .nc-footer-note{padding:12px 20px;border-top:1px solid #eaecf0;background:#fcfcfd;color:#667085;font-size:10px;line-height:1.6}

    @media(max-width:760px){.nc-title{font-size:24px}.nc-stats{gap:8px}.nc-stat{padding:13px}.nc-stat-value{font-size:21px}.nc-detail-grid,.nc-form-grid{grid-template-columns:1fr}.nc-item{padding:15px}.nc-item-icon{flex-basis:36px;width:36px;height:36px}.nc-statuses{justify-content:flex-start;margin-left:49px}.nc-actions{align-items:stretch}.nc-actions form,.nc-actions button{max-width:100%}.nc-actions .nc-button{width:100%}.nc-inline-form{display:flex;flex:1}}



    /* Main dashboard navy banner */
    .nc-page {
        max-width: 1500px;
        margin: 0 auto;
        padding: 8px 0 36px;
        color: #172033;
    }

    .nc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        min-height: 112px;
        margin-bottom: 20px;
        padding: 22px 28px;
        border: 1px solid #24466f;
        border-radius: 17px;
        color: #fff;
        background: linear-gradient(110deg, #183153 0%, #21436d 58%, #2b527f 100%);
        box-shadow: 0 10px 24px rgba(15, 38, 67, .11);
        position: relative;
        overflow: hidden;
    }

    .nc-header::after {
        content: "";
        position: absolute;
        width: 410px;
        height: 410px;
        right: 8%;
        top: -255px;
        border: 1px solid rgba(255,255,255,.07);
        border-radius: 50%;
        box-shadow: 0 0 0 34px rgba(255,255,255,.025),
                    0 0 0 78px rgba(255,255,255,.02);
        pointer-events: none;
    }

    .nc-header > div {
        position: relative;
        z-index: 1;
    }

    .nc-title {
        margin: 0;
        color: #fff;
        font-size: 29px;
        line-height: 1.2;
        font-weight: 600;
        letter-spacing: -.025em;
    }

    .nc-subtitle {
        margin: 8px 0 0;
        color: rgba(255,255,255,.82);
        font-size: 13px;
        font-weight: 400;
        line-height: 1.6;
    }

    .nc-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0,1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .nc-stat {
        position: relative;
        padding: 17px 19px;
        border: 1px solid #dce7f5;
        border-radius: 14px;
        background: linear-gradient(145deg, #fff 0%, #f7faff 100%);
        box-shadow: 0 4px 14px rgba(15,38,67,.045);
        overflow: hidden;
    }

    .nc-stat::before {
        content: "";
        position: absolute;
        inset: 0 0 auto;
        height: 3px;
        background: linear-gradient(90deg, #2563eb 0%, #60a5fa 60%, #dbeafe 100%);
    }

    .nc-stat-label {
        color: #57708f;
        font-size: 11px;
        font-weight: 500;
    }

    .nc-stat-value {
        margin-top: 8px;
        color: #183153;
        font-size: 25px;
        line-height: 1.1;
        font-weight: 400 !important;
        letter-spacing: -.015em;
        font-variant-numeric: tabular-nums;
    }

    .nc-stat-foot {
        margin-top: 6px;
        color: #8294ad;
        font-size: 10px;
        font-weight: 400;
    }

    .nc-workspace {
        overflow: hidden;
        border: 1px solid #dce7f5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(15,38,67,.045);
    }

    .nc-workspace-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
        padding: 18px 20px;
        border-bottom: 1px solid #e5edf8;
        background: linear-gradient(100deg, #f1f6ff 0%, #fff 76%);
    }

    .nc-workspace-title {
        margin: 0;
        color: #183153;
        font-size: 16px;
        font-weight: 600;
    }

    .nc-workspace-count {
        color: #7186a3;
        font-size: 11px;
        font-weight: 400;
        font-variant-numeric: tabular-nums;
    }

    .nc-filters {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        padding: 12px 18px;
        border-bottom: 1px solid #e5edf8;
        background: #f8fbff;
    }

    .nc-filter {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 11px;
        border: 1px solid transparent;
        border-radius: 8px;
        color: #526986;
        text-decoration: none;
        font-size: 11px;
        font-weight: 500;
    }

    .nc-filter:hover {
        background: #edf4ff;
        color: #244d82;
    }

    .nc-filter.active {
        border-color: #cfe0ff;
        background: #eaf2ff;
        color: #1d4ed8;
    }

    .nc-filter-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 17px;
        height: 17px;
        padding: 0 4px;
        border-radius: 99px;
        background: #edf2f8;
        color: #526986;
        font-size: 9px;
        font-weight: 400;
        font-variant-numeric: tabular-nums;
    }

    .nc-filter.active .nc-filter-count {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .nc-item {
        padding: 19px 20px;
        border-bottom: 1px solid #e7eef8;
        background: #fff;
    }

    .nc-item:last-child {
        border-bottom: 0;
    }

    .nc-item-unread {
        background: linear-gradient(90deg, #edf4ff 0%, #f8fbff 32%, #fff 80%);
        box-shadow: inset 3px 0 #3b82f6;
    }

    .nc-item-pending {
        box-shadow: inset 3px 0 #60a5fa;
    }

    .nc-item-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #eaf2ff;
        color: #2856a6;
    }

    .nc-item-icon svg {
        width: 19px;
        height: 19px;
    }

    .nc-icon-blue { background: #eaf2ff; color: #2856a6; }
    .nc-icon-amber { background: #fff4df; color: #a46b17; }
    .nc-icon-red { background: #ffeded; color: #b54747; }

    .nc-item-title {
        margin: 1px 0 5px;
        color: #183153;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.4;
    }

    .nc-item-subtitle {
        color: #7186a3;
        font-size: 11px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .nc-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 8px;
        border-radius: 999px;
        background: #edf2f8;
        color: #526986;
        font-size: 9px;
        font-weight: 500;
        white-space: nowrap;
    }

    .nc-badge-unread, .nc-badge-pending { background: #fff4df; color: #956314; }
    .nc-badge-success { background: #e4f6eb; color: #207548; }
    .nc-badge-danger { background: #ffeded; color: #b54747; }
    .nc-badge-info { background: #eaf2ff; color: #2856a6; }

    .nc-description {
        margin: 14px 0 0;
        padding: 13px 14px;
        border: 1px solid #e3ecf8;
        border-radius: 10px;
        background: linear-gradient(100deg, #f6f9ff 0%, #fff 100%);
        color: #465b76;
        font-size: 12px;
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .nc-detail {
        padding: 12px 13px;
        border: 1px solid #e3ecf8;
        border-radius: 9px;
        background: #f8fbff;
    }

    .nc-detail-label {
        margin-bottom: 6px;
        color: #7186a3;
        font-size: 9px;
        font-weight: 600;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .nc-detail-value {
        color: #465b76;
        font-size: 12px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .nc-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 16px;
        margin-top: 11px;
        color: #8294ad;
        font-size: 10px;
        line-height: 1.6;
    }

    .nc-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 12px;
        border: 1px solid #d2e1f5;
        border-radius: 8px;
        background: #fff;
        color: #355678;
        font: inherit;
        font-size: 11px;
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
    }

    .nc-button:hover { background: #f5f9ff; }
    .nc-button-primary { border-color: #2563eb; background: #2563eb; color: #fff; }
    .nc-button-primary:hover { background: #1d4ed8; color: #fff; }
    .nc-button-success { border-color: #b7e4c7; background: #eaf7ef; color: #207548; }
    .nc-button-success:hover { background: #dff2e6; }
    .nc-button-call { border-color: #cfe0ff; background: #edf4ff; color: #2856a6; }
    .nc-button-danger { border-color: #f5c5c5; background: #fff; color: #b54747; }
    .nc-button-danger:hover { background: #fff3f3; }

    .nc-form-panel {
        margin-top: 14px;
        padding: 16px;
        border: 1px solid #dce7f5;
        border-radius: 10px;
        background: #f8fbff;
    }

    .nc-form-title {
        margin: 0 0 12px;
        color: #29476b;
        font-size: 12px;
        font-weight: 600;
    }

    .nc-field label {
        color: #526986;
        font-size: 10px;
        font-weight: 500;
        line-height: 1.5;
    }

    .nc-field input, .nc-field textarea {
        width: 100%;
        box-sizing: border-box;
        min-height: 38px;
        padding: 9px 10px;
        border: 1px solid #d3dfed;
        border-radius: 8px;
        background: #fff;
        color: #183153;
        font: inherit;
        font-size: 11px;
    }

    .nc-field textarea { min-height: 72px; resize: vertical; }

    .nc-field input:focus, .nc-field textarea:focus {
        outline: none;
        border-color: #84adff;
        box-shadow: 0 0 0 3px rgba(37,99,235,.09);
    }

    .nc-helper {
        margin: 0 0 12px;
        color: #7186a3;
        font-size: 10px;
        line-height: 1.6;
    }

    .nc-notice {
        margin: 16px 20px 0;
        padding: 12px 14px;
        border: 1px solid #c9dcff;
        border-radius: 9px;
        background: #eff6ff;
        color: #2856a6;
        font-size: 12px;
        line-height: 1.6;
    }

    .nc-notice-error {
        border-color: #fecdca;
        background: #fef3f2;
        color: #b42318;
    }

    .nc-empty {
        padding: 52px 20px;
        text-align: center;
        background: linear-gradient(180deg, #fff 0%, #f7faff 100%);
    }

    .nc-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        margin-bottom: 12px;
        border: 1px solid #dce7f5;
        border-radius: 14px;
        background: #eaf2ff;
        color: #2856a6;
    }

    .nc-empty-icon svg { width: 22px; height: 22px; }

    .nc-empty-title {
        margin: 0 0 7px;
        color: #29476b;
        font-size: 15px;
        font-weight: 500;
    }

    .nc-empty-copy {
        margin: 0;
        color: #7186a3;
        font-size: 12px;
        line-height: 1.6;
    }

    .nc-pagination {
        padding: 16px 20px;
        border-top: 1px solid #e5edf8;
        background: #fbfdff;
    }

    .nc-pagination nav {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .nc-footer-note {
        padding: 12px 20px;
        border-top: 1px solid #e5edf8;
        background: #f8fbff;
        color: #7186a3;
        font-size: 10px;
        line-height: 1.6;
    }

    @media(max-width:760px) {
        .nc-title { font-size: 24px; }
        .nc-header { min-height: 0; padding: 18px 20px; }
        .nc-stats { grid-template-columns: 1fr; gap: 8px; }
        .nc-stat { padding: 13px; }
        .nc-stat-value { font-size: 21px; }
        .nc-detail-grid, .nc-form-grid { grid-template-columns: 1fr; }
        .nc-item { padding: 15px; }
        .nc-item-icon { flex-basis: 36px; width: 36px; height: 36px; }
        .nc-statuses { justify-content: flex-start; margin-left: 49px; }
        .nc-actions { align-items: stretch; }
        .nc-actions form, .nc-actions button { max-width: 100%; }
        .nc-actions .nc-button { width: 100%; }
        .nc-inline-form { display: flex; flex: 1; }
    }

</style>



@php

    $filterLabels = [

        'all' => 'All notifications',

        'needs_action' => 'Needs action',

        'reschedules' => 'Reschedules',

        'escalations' => 'Escalations',

        'history' => 'History',

    ];
$filterCounts = [

        'all' => $notifications->total(),

        'needs_action' => $summary['needs_action'],

        'reschedules' => $notifications->total(),

        'escalations' => $notifications->total(),

        'history' => $summary['resolved'],

    ];

@endphp



<div class="nc-page">

    <header class="nc-header">

        <div>

<h1 class="nc-title">Notifications</h1>

            <p class="nc-subtitle">

                Requests, reminders, rescheduling decisions and escalation alerts in one place.

            </p>

        </div>
</header>



    @if (session('success'))

        <div class="nc-notice" role="status">{{ session('success') }}</div>

    @endif



    @if (session('info'))

        <div class="nc-notice" role="status" style="border-color:#b2ddff;background:#eff8ff;color:#175cd3;">

            {{ session('info') }}

        </div>

    @endif



    @if ($errors->any())

        <div class="nc-notice nc-notice-error" role="alert">

            <strong>Please review the following:</strong>

            <ul style="margin:8px 0 0;padding-left:20px;">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif



    <section class="nc-stats" aria-label="Notification summary">

        <div class="nc-stat">

            <div class="nc-stat-label">Needs action</div>

            <div class="nc-stat-value">{{ $summary['needs_action'] }}</div>

            <div class="nc-stat-foot">Requests and alerts awaiting your action</div>

        </div>



        <div class="nc-stat">

            <div class="nc-stat-label">Unread</div>

            <div class="nc-stat-value">{{ $summary['unread'] }}</div>

            <div class="nc-stat-foot">Unread notifications in your workspace</div>

        </div>



        <div class="nc-stat">

            <div class="nc-stat-label">No action required</div>

            <div class="nc-stat-value">{{ $summary['resolved'] }}</div>

            <div class="nc-stat-foot">Items that do not currently need an action</div>

        </div>

    </section>



    <section class="nc-workspace">

        <div class="nc-workspace-head">

            <h2 class="nc-workspace-title">

                {{ $filterLabels[$filter] ?? 'All notifications' }}

            </h2>

            <span class="nc-workspace-count">

                {{ $notifications->total() }}

                {{ $notifications->total() === 1 ? 'item' : 'items' }}

            </span>

        </div>



        <nav class="nc-filters" aria-label="Notification filters">

            @foreach ($filterLabels as $filterKey => $filterLabel)

                <a

                    href="{{ route('notifications.center.index', ['filter' => $filterKey]) }}"

                    class="nc-filter {{ $filter === $filterKey ? 'active' : '' }}"

                    @if ($filter === $filterKey) aria-current="page" @endif

                >

                    {{ $filterLabel }}



                    @if ($filterKey === 'needs_action' && $summary['needs_action'] > 0)

                        <span class="nc-filter-count">{{ $summary['needs_action'] }}</span>

                    @elseif ($filterKey === 'history')

                        <span class="nc-filter-count">{{ $summary['resolved'] }}</span>

                    @endif

                </a>

            @endforeach

        </nav>



        @if ($notifications->count())

            <div class="nc-list">

                @foreach ($notifications as $item)

                    @php

                        $isCounsellorNotification = $item->kind === 'counsellor_notification';

                        $isReschedule = $item->kind === 'reschedule';

                        $isEscalation = $item->kind === 'escalation';

                        $isDeskCallResponse = $item->kind === 'desk_call_response';



                        $iconClass = $isEscalation

                            ? 'nc-icon-red'

                            : (($item->needs_action || $item->category === 'reschedules')

                                ? 'nc-icon-amber'

                                : 'nc-icon-blue');



                        $statusClass = match (true) {

                            $item->status_label === 'Pending review',

                            $item->status_label === 'Awaiting QA review',

                            $item->status_label === 'Awaiting response' => 'nc-badge-pending',

                            $item->status_label === 'Coming',

                            $item->status_label === 'On Call',

                            $item->status_label === 'Ready for audit',

                            $item->status_label === 'Approved' => 'nc-badge-success',

                            $item->status_label === 'Declined',

                            $item->status_label === 'Escalated' => 'nc-badge-danger',

                            $item->unread => 'nc-badge-unread',

                            $item->status_label === 'New' => 'nc-badge-pending',

                            $item->status_label === 'In progress' => 'nc-badge-info',

                            $item->status_label === 'Resolved' => 'nc-badge-success',

                            default => '',

                        };

                    @endphp



                    <article class="nc-item {{ $item->unread ? 'nc-item-unread' : '' }} {{ $item->needs_action ? 'nc-item-pending' : '' }}">

                        <div class="nc-item-head">

                            <div class="nc-item-main">

                                <div class="nc-item-icon {{ $iconClass }}">

                                    @if ($isEscalation)

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                                            <path d="M12 3 2.8 20h18.4L12 3Z"/>

                                            <path d="M12 9v5M12 17h.01"/>

                                        </svg>

                                    @elseif ($item->category === 'reschedules')

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                                            <rect x="3" y="5" width="18" height="16" rx="2"/>

                                            <path d="M16 3v4M8 3v4M3 10h18M8 14h3M8 17h6"/>

                                        </svg>

                                    @else

                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>

                                            <path d="M10 21h4"/>

                                        </svg>

                                    @endif

                                </div>



                                <div style="min-width:0;flex:1;">

                                    <h3 class="nc-item-title">{{ $item->title }}</h3>



                                    <div class="nc-item-subtitle">

                                        @if ($isCounsellorNotification)

                                            From {{ $item->sender_name }}

                                            @if ($item->team_name)

                                                · {{ $item->team_name }}

                                            @endif

                                        @elseif ($isReschedule)

                                            {{ $item->counsellor_name }} · {{ $item->team_name }}

                                        @elseif ($isEscalation)

                                            {{ $item->counsellor_name }} · {{ $item->team_name }}

                                            @if ($item->qa_name)

                                                · QA: {{ $item->qa_name }}

                                            @endif

                                            @elseif ($isDeskCallResponse)

                                            {{ $item->counsellor_name }}



                                            @if ($item->team_name)

                                                · {{ $item->team_name }}

                                            @endif

                                        @endif

                                    </div>

                                </div>

                            </div>



                            <div class="nc-statuses">

                                <span class="nc-badge {{ $statusClass }}">

                                    {{ $item->status_label }}

                                </span>



                                @if ($item->unread && $item->status_label !== 'Unread')

    <span class="nc-badge nc-badge-unread">Unread</span>

@endif

                            </div>

                        </div>



                        @if ($isReschedule)

                            <div class="nc-description">{{ $item->message }}</div>



                            <div class="nc-detail-grid">

                                <div class="nc-detail">

                                    <div class="nc-detail-label">Original slot</div>

                                    <div class="nc-detail-value">

                                        {{ \Carbon\Carbon::parse($item->scheduled_start_at)->format('d M Y, h:i A') }}

                                        – {{ \Carbon\Carbon::parse($item->scheduled_end_at)->format('h:i A') }}

                                    </div>

                                </div>



                                <div class="nc-detail">

                                    <div class="nc-detail-label">Preferred slot</div>

                                    <div class="nc-detail-value">

                                        @if ($item->proposed_start_at && $item->proposed_end_at)

                                            {{ \Carbon\Carbon::parse($item->proposed_start_at)->format('d M Y, h:i A') }}

                                            – {{ \Carbon\Carbon::parse($item->proposed_end_at)->format('h:i A') }}

                                        @else

                                            No preferred time supplied

                                        @endif

                                    </div>

                                </div>

                                @if ($item->replacement_scheduled_start_at && $item->replacement_scheduled_end_at)

    <div class="nc-detail" style="grid-column:1 / -1;">

        <div class="nc-detail-label">Confirmed replacement slot</div>

        <div class="nc-detail-value">

            {{ \Carbon\Carbon::parse($item->replacement_scheduled_start_at)->format('d M Y, h:i A') }}

            – {{ \Carbon\Carbon::parse($item->replacement_scheduled_end_at)->format('h:i A') }}



            @if ($item->replacement_status)

                <div style="margin-top:6px;color:#067647;font-size:10px;font-weight:800;">

                    {{ ucfirst($item->replacement_status) }}

                </div>

            @endif

        </div>

    </div>

@endif

                            </div>











                            @if ($item->status_label === 'Pending review')

                                <details style="margin-top:14px;">

                                    <summary style="cursor:pointer;color:#2563eb;font-size:11px;font-weight:800;">

                                        Review reschedule request

                                    </summary>



                                    <form

                                        method="POST"

                                        action="{{ route('qa.live-audit-reschedules.review', $item->reschedule_id) }}"

                                        class="nc-form-panel"

                                    >

                                        @csrf



                                        <div class="nc-form-grid">

                                            <div class="nc-field">

                                                <label for="approved-start-{{ $item->reschedule_id }}">Confirmed start (required to approve)</label>

                                                <input

                                                    id="approved-start-{{ $item->reschedule_id }}"

                                                    type="datetime-local"

                                                    name="approved_start_at"

                                                    value="{{ old('approved_start_at', $item->proposed_start_at ? \Carbon\Carbon::parse($item->proposed_start_at)->format('Y-m-d\TH:i') : '') }}"

                                                >

                                            </div>



                                            <div class="nc-field">

                                                <label for="approved-end-{{ $item->reschedule_id }}">Confirmed end (required to approve)</label>

                                                <input

                                                    id="approved-end-{{ $item->reschedule_id }}"

                                                    type="datetime-local"

                                                    name="approved_end_at"

                                                    value="{{ old('approved_end_at', $item->proposed_end_at ? \Carbon\Carbon::parse($item->proposed_end_at)->format('Y-m-d\TH:i') : '') }}"

                                                >

                                            </div>



                                            <div class="nc-field" style="grid-column:1/-1;">

                                                <label for="review-note-{{ $item->reschedule_id }}">Decision note (required when declining)</label>

                                                <textarea

                                                    id="review-note-{{ $item->reschedule_id }}"

                                                    name="review_note"

                                                    maxlength="2000"

                                                    placeholder="Explain the decision to the counsellor..."

                                                >{{ old('review_note') }}</textarea>

                                            </div>

                                        </div>



                                        <div class="nc-actions">

                                            <button class="nc-button nc-button-primary" type="submit" name="decision" value="approve">

                                                Approve reschedule

                                            </button>

                                            <button class="nc-button nc-button-danger" type="submit" name="decision" value="decline">

                                                Decline request

                                            </button>

                                        </div>

                                    </form>

                                </details>

                            @elseif ($item->review_note)

                                <div class="nc-meta">

                                    <span>Decision note: {{ $item->review_note }}</span>

                                    @if ($item->reviewer_name)

                                        <span>Reviewed by {{ $item->reviewer_name }}</span>

                                    @endif

                                </div>

                            @endif



                        @elseif ($isEscalation)

                            <div class="nc-description">{{ $item->message }}</div>



                            <div class="nc-detail-grid">

                                <div class="nc-detail">

                                    <div class="nc-detail-label">Scheduled slot</div>

                                    <div class="nc-detail-value">

                                        {{ \Carbon\Carbon::parse($item->scheduled_start_at)->format('d M Y, h:i A') }}

                                        – {{ \Carbon\Carbon::parse($item->scheduled_end_at)->format('h:i A') }}

                                    </div>

                                </div>



                                <div class="nc-detail">

                                    <div class="nc-detail-label">Escalation type</div>

                                    <div class="nc-detail-value">

                                        {{ $item->alert_type === 'live_audit_ignored_auto' ? 'Automatic' : 'Manual' }}

                                    </div>

                                </div>

                            </div>



                            <div class="nc-meta">

                                <span>Received: {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') : 'Time unavailable' }}</span>

                                @if ($item->read_at)

                                    <span>Read: {{ \Carbon\Carbon::parse($item->read_at)->format('d M Y, h:i A') }}</span>

                                @endif

                            </div>





{{-- Acknowledge a new escalation --}}

@if ($item->can_acknowledge)

    <div class="nc-actions">

        <form

            method="POST"

            action="{{ route('notifications.escalations.acknowledge', $item->alert_id) }}"

            class="nc-inline-form"

        >

            @csrf

            <button type="submit" class="nc-button nc-button-primary">

                Acknowledge escalation

            </button>

        </form>

    </div>

@endif



{{-- Resolve an escalation after follow-up --}}

@if ($item->can_resolve)

    <details style="margin-top:14px;">

        <summary style="cursor:pointer;color:#2563eb;font-size:11px;font-weight:800;">

            Resolve escalation

        </summary>



        <form

            method="POST"

            action="{{ route('notifications.escalations.resolve', $item->alert_id) }}"

            class="nc-form-panel"

        >

            @csrf



            <div class="nc-field">

                <label for="resolution-note-{{ $item->alert_id }}">

                    Resolution summary (required)

                </label>

                <textarea

                    id="resolution-note-{{ $item->alert_id }}"

                    name="resolution_note"

                    required

                    minlength="5"

                    maxlength="2000"

                    placeholder="Describe the follow-up and outcome..."

                >{{ old('resolution_note') }}</textarea>

            </div>



            <div class="nc-actions">

                <button type="submit" class="nc-button nc-button-success">

                    Confirm resolution

                </button>

            </div>

        </form>

    </details>

@endif



{{-- Keep reading separate from handling the case --}}

@if ($item->unread)

    <div class="nc-actions">

        <form

            method="POST"

            action="{{ route('qa.live-audit-schedules.alerts.read', $item->alert_id) }}"

            class="nc-inline-form"

        >

            @csrf

            <button type="submit" class="nc-button">

                Mark notification as read

            </button>

        </form>

    </div>

@endif



{{-- Display who handled or resolved the escalation --}}

@if ($item->handler_name || $item->resolved_at)

    <div class="nc-meta">

        @if ($item->handler_name)

            <span>

                Handled by: {{ $item->handler_name }}

                @if ($item->acknowledged_at)

                    · {{ \Carbon\Carbon::parse($item->acknowledged_at)->format('d M Y, h:i A') }}

                @endif

            </span>

        @endif



        @if ($item->resolver_name && $item->resolved_at)

            <span>

                Resolved by: {{ $item->resolver_name }}

                · {{ \Carbon\Carbon::parse($item->resolved_at)->format('d M Y, h:i A') }}

            </span>

        @endif

    </div>

@endif



@if ($item->resolution_note)

    <div class="nc-description">

        <strong>Resolution summary</strong>

        <p style="margin:6px 0 0;">{{ $item->resolution_note }}</p>

    </div>

@endif



@elseif ($isDeskCallResponse)



    <div class="nc-description">

        {{ $item->message }}

    </div>



    <div class="nc-detail-grid">

        <div class="nc-detail">

            <div class="nc-detail-label">Response</div>

            <div class="nc-detail-value">

                {{ $item->response_label }}

            </div>

        </div>



        <div class="nc-detail">

            <div class="nc-detail-label">Response time</div>

            <div class="nc-detail-value">

                {{ $item->responded_at

                    ? \Carbon\Carbon::parse($item->responded_at)->format('d M Y, h:i A')

                    : 'Time unavailable'

                }}

            </div>

        </div>

    </div>



    @if ($item->unread)

        <div class="nc-actions">

            <form

                method="POST"

                action="{{ route('notifications.desk-call-response.read', $item->desk_call_response_alert_id) }}"

                class="nc-inline-form"

            >

                @csrf



                <button

                    type="submit"

                    class="nc-button nc-button-primary"

                >

                    Mark as read

                </button>

            </form>

        </div>

    @endif





                        @elseif ($isCounsellorNotification)



@if (!empty($item->pending_reschedule_id))

    <div class="nc-description">

        {{ $item->reschedule_reason ?: 'You requested a different time for this Live Audit.' }}

    </div>



    <div class="nc-detail-grid">

        <div class="nc-detail">

            <div class="nc-detail-label">Original slot</div>

            <div class="nc-detail-value">

                {{ \Carbon\Carbon::parse($item->scheduled_start_at)->format('d M Y, h:i A') }}

                – {{ \Carbon\Carbon::parse($item->scheduled_end_at)->format('h:i A') }}

            </div>

        </div>



        <div class="nc-detail">

            <div class="nc-detail-label">Preferred slot</div>

            <div class="nc-detail-value">

                @if ($item->proposed_start_at && $item->proposed_end_at)

                    {{ \Carbon\Carbon::parse($item->proposed_start_at)->format('d M Y, h:i A') }}

                    – {{ \Carbon\Carbon::parse($item->proposed_end_at)->format('h:i A') }}

                @else

                    No preferred time supplied. QA will suggest a suitable slot.

                @endif

            </div>

        </div>

    </div>

@else

    <div class="nc-description">{{ $item->message }}</div>



    @if ($item->scheduled_start_at && $item->scheduled_end_at)

        <div class="nc-detail-grid">

            <div class="nc-detail">

                <div class="nc-detail-label">Scheduled slot</div>

                <div class="nc-detail-value">

                    {{ \Carbon\Carbon::parse($item->scheduled_start_at)->format('d M Y, h:i A') }}

                    – {{ \Carbon\Carbon::parse($item->scheduled_end_at)->format('h:i A') }}

                </div>

            </div>



            <div class="nc-detail">

                <div class="nc-detail-label">Response</div>

                <div class="nc-detail-value">

                    {{ $item->response_label ?: 'No response recorded' }}

                    @if ($item->responded_at)

                        <br>

                        {{ \Carbon\Carbon::parse($item->responded_at)->format('d M Y, h:i A') }}

                    @endif

                </div>

            </div>

        </div>

    @endif

@endif





                            <div class="nc-meta">

                                <span>

                                    Received:

                                    {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d M Y, h:i A') : 'Time unavailable' }}

                                </span>

                                @if ($item->reminder_sent_at)

                                    <span>

                                        Reminder sent:

                                        {{ \Carbon\Carbon::parse($item->reminder_sent_at)->format('d M Y, h:i A') }}

                                    </span>

                                @endif

                            </div>



                            @if ($item->live_audit_status === 'reschedule_pending' || $item->pending_reschedule_id)

                                <div class="nc-notice" style="margin:14px 0 0;">

                                    Your reschedule request is awaiting QA review. The original slot remains recorded until a decision is made.

                                </div>

                            @endif



                            @if ($item->needs_action)

                                <div class="nc-actions">

                                    <form method="POST" action="{{ route('counsellor.qa.notification.acknowledge', $item->notification_id) }}" class="nc-inline-form">

                                        @csrf

                                        <input type="hidden" name="response_status" value="{{ str_contains(strtolower($item->title), 'reminder') ? 'ready' : 'coming' }}">

                                        <button class="nc-button nc-button-success" type="submit">

                                            {{ str_contains(strtolower($item->title), 'reminder') ? "OK, I'll be ready" : "I'm Coming" }}

                                        </button>

                                    </form>



                                    @if (! str_contains(strtolower($item->title), 'reminder'))

                                        <form method="POST" action="{{ route('counsellor.qa.notification.acknowledge', $item->notification_id) }}" class="nc-inline-form">

                                            @csrf

                                            <input type="hidden" name="response_status" value="on_call">

                                            <button class="nc-button nc-button-call" type="submit">I'm On Call</button>

                                        </form>

                                    @endif

                                </div>

                            @elseif ($item->unread)

                                <div class="nc-actions">

                                    <form method="POST" action="{{ route('counsellor.notifications.read', $item->notification_id) }}" class="nc-inline-form">

                                        @csrf

                                        <button class="nc-button" type="submit">Mark as read</button>

                                    </form>

                                </div>

                            @endif



                            @if ($item->can_reschedule)

                                <details style="margin-top:14px;">

                                    <summary style="cursor:pointer;color:#2563eb;font-size:11px;font-weight:800;">

                                        Request Reschedule

                                    </summary>



                                    <form

                                        method="POST"

                                        action="{{ route('counsellor.notifications.reschedule', $item->notification_id) }}"

                                        class="nc-form-panel"

                                    >

                                        @csrf



                                        <h4 class="nc-form-title">Request a different time</h4>



                                        <div class="nc-field" style="margin-bottom:12px;">

                                            <label for="reason-{{ $item->notification_id }}">Reason for rescheduling</label>

                                            <textarea

                                                id="reason-{{ $item->notification_id }}"

                                                name="reason"

                                                required

                                                minlength="5"

                                                maxlength="1000"

                                                placeholder="Briefly explain the scheduling conflict..."

                                            >{{ old('reason') }}</textarea>

                                        </div>



                                        <p class="nc-helper">

                                            Preferred timing is optional. If you leave both fields blank, QA can suggest a suitable slot.

                                        </p>



                                        <div class="nc-form-grid">

                                            <div class="nc-field">

                                                <label for="proposed-start-{{ $item->notification_id }}">Preferred start</label>

                                                <input

                                                    id="proposed-start-{{ $item->notification_id }}"

                                                    type="datetime-local"

                                                    name="proposed_start_at"

                                                    value="{{ old('proposed_start_at') }}"

                                                >

                                            </div>



                                            <div class="nc-field">

                                                <label for="proposed-end-{{ $item->notification_id }}">Preferred end</label>

                                                <input

                                                    id="proposed-end-{{ $item->notification_id }}"

                                                    type="datetime-local"

                                                    name="proposed_end_at"

                                                    value="{{ old('proposed_end_at') }}"

                                                >

                                            </div>

                                        </div>



                                        <div class="nc-actions">

                                            <button class="nc-button nc-button-primary" type="submit">

                                                Submit Reschedule Request

                                            </button>

                                        </div>

                                    </form>

                                </details>

                            @endif

                        @endif

                    </article>

                @endforeach

            </div>



            @if ($notifications->hasPages())

                <div class="nc-pagination">

                    {{ $notifications->links() }}

                </div>

            @endif

        @else

            <div class="nc-empty">

                <div class="nc-empty-icon">

                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>

                        <path d="M10 21h4"/>

                    </svg>

                </div>

                <h3 class="nc-empty-title">You're all caught up</h3>

                <p class="nc-empty-copy">

                    There are no notifications in this view. New updates will appear here when they arrive.

                </p>

            </div>

        @endif



        <div class="nc-footer-note">

            Items and actions are limited to your role and assigned records. Reading an item does not count as acknowledging a Live Audit request.

        </div>

    </section>

</div>

@endsection
