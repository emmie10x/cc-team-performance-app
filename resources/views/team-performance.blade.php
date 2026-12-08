@extends('layouts.app')



@php

    /*

    |--------------------------------------------------------------------------

    | Safe incentive defaults

    |--------------------------------------------------------------------------

    | Keeps this page from failing if the Controller is from an older

    | deployed version.

    */



    $teamIncentiveStatus =

        $teamIncentiveStatus

        ?? $teamIncentiveLabel

        ?? 'Not Eligible';



    $teamIncentiveClass =

        $teamIncentiveClass

        ?? match ($teamIncentiveStatus) {

            'Premium' => 'incentive-status-premium',

            'Base' => 'incentive-status-base',

            'Target Pending' => 'incentive-status-none',

            default => 'incentive-status-none',

        };



    $teamIncentiveLabel =

        $teamIncentiveLabel

        ?? $teamIncentiveStatus;



    $teamIncentiveSlab =

        $teamIncentiveSlab

        ?? match ($teamIncentiveStatus) {

            'Premium' => 'slab_2',

            'Base' => 'slab_1',

            default => 'none',

        };



    $teamIncentiveEligible =

        $teamIncentiveEligible

        ?? in_array(

            $teamIncentiveSlab,

            ['slab_1', 'slab_2'],

            true

        );


    $teamGaugeColor = $teamPercentage >= 100
        ? '#16a34a'
        : ($teamPercentage >= 80 ? '#f59e0b' : '#ef4444');

@endphp



@section('title', 'Team Performance')



@section('content')

<div class="ctp-page">



    <style>

        .ctp-page {

            max-width: 1500px;

            margin: 0 auto;

            color: #0f172a;

        }



        .ctp-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            min-height: 122px;
            margin-bottom: 20px;
            padding: 26px 30px;
            border: 1px solid #24466f;
            border-radius: 18px;
            background: linear-gradient(110deg, #183153 0%, #21436d 58%, #2b527f 100%);
            color: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 38, 67, .12);
            position: relative;
            overflow: hidden;
        }



        .ctp-header::after {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            right: 8%;
            top: -245px;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 50%;
            box-shadow: 0 0 0 34px rgba(255,255,255,.025),
                        0 0 0 78px rgba(255,255,255,.02);
            pointer-events: none;
        }

        .ctp-header > div {
            position: relative;
            z-index: 1;
        }

        .ctp-eyebrow {

            color: #64748b;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: .08em;

            text-transform: uppercase;

        }



        .ctp-title {
            margin: 0;
            color: #ffffff;
            font-size: 30px;
            line-height: 1.15;
            font-weight: 600;
            letter-spacing: -.03em;
        }



        .ctp-subtitle {
            margin: 8px 0 0;
            color: rgba(255,255,255,.82);
            font-size: 13px;
            line-height: 1.55;
        }



        .ctp-team-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-width: 150px;
            padding: 6px 10px;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            flex-shrink: 0;
            color: #ffffff;
            text-align: center;
            backdrop-filter: none;
        }



        .ctp-team-icon {
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(255,255,255,.14);
            color: #ffffff;
            font-weight: 500;
            font-size: 12px;
        }



        .ctp-team-name {
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }



        .ctp-team-meta {
            margin-top: 2px;
            color: rgba(255,255,255,.72);
            font-size: 11px;
            font-weight: 400;
            text-align: center;
        }



        .ctp-filter-bar {

            display: grid;

            grid-template-columns: 1fr 1fr auto;

            align-items: end;

            gap: 12px;

            margin-bottom: 14px;

            padding: 13px;

            border: 1px solid #e6ebf2;

            border-radius: 12px;

            background: #fff;

            box-shadow: 0 4px 14px rgba(15, 23, 42, .035);

        }



        .ctp-filter-group label {

            display: block;

            margin-bottom: 6px;

            color: #64748b;

            font-size: 8px;

            font-weight: 800;

            letter-spacing: .07em;

            text-transform: uppercase;

        }



        .ctp-filter-group select {

            width: 100%;

            min-height: 38px;

            padding: 8px 10px;

            border: 1px solid #dfe5ec;

            border-radius: 8px;

            background: #f8fafc;

            color: #0f172a;

            font-family: inherit;

            font-size: 11px;

            outline: none;

        }



        .ctp-filter-group select:focus {

            border-color: #93c5fd;

            background: #fff;

            box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);

        }



        .ctp-view-button {

            min-height: 38px;

            padding: 0 14px;

            border: 0;

            border-radius: 8px;

            background: #2563eb;

            color: #fff;

            font-family: inherit;

            font-size: 10px;

            font-weight: 750;

            cursor: pointer;

        }



        .ctp-view-button:hover {

            background: #1d4ed8;

        }



        .ctp-grid-4 {

            display: grid;

            grid-template-columns: repeat(4, minmax(0, 1fr));

            gap: 12px;

            margin-bottom: 14px;

        }



        .ctp-stat-card {

            position: relative;

            overflow: hidden;

            min-height: 104px;

            padding: 16px;

            border: 1px solid #e6ebf2;

            border-radius: 12px;

            background: #fff;

            box-shadow: 0 4px 14px rgba(15, 23, 42, .035);

        }



        .ctp-stat-card::before {

            content: "";

            position: absolute;

            inset: 0 0 auto;

            height: 3px;

            background: #2563eb;

        }



        .ctp-stat-label {

            color: #64748b;

            font-size: 8px;

            font-weight: 800;

            letter-spacing: .07em;

            text-transform: uppercase;

        }



        .ctp-stat-value {

            margin-top: 9px;

            font-size: 25px;

            line-height: 1;

            font-weight: 750;

            letter-spacing: -.025em;

        }




        .ctp-stat-value,
        .ctp-gauge-value,
        .ctp-progress-number,
        .ctp-rank-number,
        .ctp-mini-value,
        .ctp-incentive-metric-value,
        .ctp-member-achieved,
        .ctp-member-percentage {
            font-weight: 500;
        }

        .ctp-table td strong {
            font-weight: 500;
        }


        /* Numeric values: regular weight, as requested */
        .ctp-stat-value,
        .ctp-gauge-value,
        .ctp-progress-number,
        .ctp-rank-number,
        .ctp-mini-value,
        .ctp-incentive-metric-value,
        .ctp-member-achieved,
        .ctp-member-percentage,
        .ctp-table td strong {
            font-weight: 400 !important;
        }

        .ctp-stat-note {

            margin-top: 7px;

            color: #94a3b8;

            font-size: 9px;

        }



        .ctp-main-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 14px;
        }



        .ctp-card {

            border: 1px solid #e6ebf2;

            border-radius: 12px;

            background: #fff;

            box-shadow: 0 4px 14px rgba(15, 23, 42, .035);

        }



        .ctp-card-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 10px;

            padding: 13px 14px;

            border-bottom: 1px solid #edf1f5;

        }



        .ctp-card-title {

            margin: 0;

            font-size: 13px;

            font-weight: 750;

        }



        .ctp-card-caption {

            color: #94a3b8;

            font-size: 9px;

        }



        .ctp-team-performance-body {

            display: grid;

            grid-template-columns: 210px minmax(0, 1fr);

            align-items: center;

            gap: 16px;

            padding: 18px;

        }



        .ctp-gauge {

            width: 185px;

            height: 185px;

            margin: 0 auto;

            border-radius: 50%;

            display: grid;

            place-items: center;

            background:

                conic-gradient({{ $teamGaugeColor }} 0 {{ min(max($teamPercentage, 0), 100) }}%,

                    #e9eef5 {{ min(max($teamPercentage, 0), 100) }}% 100%

                );

            position: relative;

        }



        .ctp-gauge::before {

            content: "";

            position: absolute;

            inset: 8px;

            border-radius: inherit;

            background: #fff;

        }



        .ctp-gauge-inner {

            position: relative;

            z-index: 1;

            text-align: center;

        }



        .ctp-gauge-value {

            font-size: 31px;

            font-weight: 800;

            letter-spacing: -.035em;

        }



        .ctp-gauge-label {

            margin-top: 5px;

            color: #64748b;

            font-size: 9px;

            font-weight: 800;

            letter-spacing: .07em;

            text-transform: uppercase;

        }



        .ctp-progress-stack {

            display: grid;

            gap: 12px;

        }



        .ctp-progress-row {

            padding: 11px 12px;

            border: 1px solid #edf1f5;

            border-radius: 9px;

            background: #fafbfc;

        }



        .ctp-progress-top {

            display: flex;

            justify-content: space-between;

            gap: 12px;

            align-items: center;

        }



        .ctp-progress-name {

            color: #64748b;

            font-size: 8px;

            font-weight: 800;

            letter-spacing: .07em;

            text-transform: uppercase;

        }



        .ctp-progress-number {

            font-size: 13px;

            font-weight: 750;

        }



        .ctp-progress-track {

            height: 5px;

            margin-top: 8px;

            overflow: hidden;

            border-radius: 999px;

            background: #e9eef5;

        }



        .ctp-progress-fill {

            height: 100%;

            border-radius: inherit;

            background: #2563eb;

            min-width: 0;

        }



        .ctp-progress-note {

            margin-top: 5px;

            color: #94a3b8;

            font-size: 8px;

        }



        .ctp-standing-body {

            padding: 16px;

        }



        .ctp-rank-panel {

            display: grid;

            grid-template-columns: 96px minmax(0, 1fr);

            gap: 14px;

            align-items: center;

            margin-bottom: 14px;

        }



        .ctp-rank-badge {

            min-height: 96px;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            border: 1px solid #dbeafe;

            border-radius: 14px;

            background: #eff6ff;

        }



        .ctp-rank-number {

            font-size: 28px;

            line-height: 1;

            font-weight: 800;

            color: #1d4ed8;

        }



        .ctp-rank-caption {

            margin-top: 5px;

            color: #64748b;

            font-size: 8px;

            font-weight: 800;

            text-transform: uppercase;

            letter-spacing: .06em;

        }



        .ctp-standing-title {

            font-size: 15px;

            font-weight: 750;

        }



        .ctp-standing-subtitle {

            margin-top: 5px;

            color: #64748b;

            font-size: 10px;

            line-height: 1.5;

        }



        .ctp-stats-2 {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 8px;

        }



        .ctp-mini-stat {

            padding: 10px;

            border: 1px solid #edf1f5;

            border-radius: 9px;

            background: #fafbfc;

        }



        .ctp-mini-label {

            color: #94a3b8;

            font-size: 7px;

            font-weight: 800;

            letter-spacing: .06em;

            text-transform: uppercase;

        }



        .ctp-mini-value {

            margin-top: 4px;

            font-size: 15px;

            font-weight: 750;

        }



        .ctp-note {

            margin-top: 11px;

            padding: 9px 10px;

            border-radius: 9px;

            background: #f8fafc;

            color: #64748b;

            font-size: 8px;

            line-height: 1.5;

        }



        .ctp-incentive-card {

            margin-bottom: 14px;

        }



        .ctp-incentive-body {

            display: grid;

            grid-template-columns: minmax(0, 1fr) 180px;

            gap: 18px;

            align-items: center;

            padding: 16px;

        }



        .ctp-incentive-main {

            display: flex;

            align-items: center;

            gap: 12px;

        }



        .ctp-incentive-icon {

            width: 42px;

            height: 42px;

            flex: 0 0 42px;

            display: grid;

            place-items: center;

            border-radius: 12px;

            background: #f8fafc;

            border: 1px solid #e2e8f0;

            color: #64748b;

            font-weight: 800;

            font-size: 16px;

        }



        .ctp-incentive-title {
            font-size: 15px;
            font-weight: 400;
        }



        .ctp-incentive-subtitle {

            margin-top: 3px;

            color: #64748b;

            font-size: 9px;

            line-height: 1.45;

        }



        .ctp-incentive-pill {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-height: 34px;

            padding: 0 11px;

            border-radius: 999px;

            font-size: 8px;

            font-weight: 800;

            letter-spacing: .05em;

            text-transform: uppercase;

            border: 1px solid #e2e8f0;

            background: #f8fafc;

            color: #64748b;

        }



        .ctp-incentive-pill.base {

            background: #fffbeb;

            border-color: #fde68a;

            color: #b45309;

        }



        .ctp-incentive-pill.premium {

            background: #ecfdf3;

            border-color: #bbf7d0;

            color: #15803d;

        }



        .ctp-incentive-pill.not-eligible {

            background: #fff1f2;

            border-color: #fecdd3;

            color: #dc2626;

        }



        .ctp-incentive-pill.none {

            background: #f8fafc;

            border-color: #e2e8f0;

            color: #64748b;

        }



        .ctp-incentive-metrics {

            display: grid;

            gap: 6px;

            text-align: right;

        }



        .ctp-incentive-metric-label {

            color: #94a3b8;

            font-size: 7px;

            font-weight: 800;

            letter-spacing: .06em;

            text-transform: uppercase;

        }



        .ctp-incentive-metric-value {

            font-size: 16px;

            font-weight: 800;

        }




        .ctp-members-card {
            margin-bottom: 14px;
            overflow: hidden;
        }

        .ctp-member-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .ctp-member-table {
            width: 100%;
            min-width: 1080px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .ctp-member-table thead th {
            padding: 13px 12px;
            background: linear-gradient(90deg, #dbeafe 0%, #eff6ff 38%, #ffffff 100%);
            color: #29476b;
            border-bottom: 1px solid #dce8f7;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: .07em;
            text-align: right;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .ctp-member-table thead th:nth-child(1),
        .ctp-member-table thead th:nth-child(2) {
            text-align: left;
        }

        .ctp-member-table thead th:nth-child(1) { width: 58px; }
        .ctp-member-table thead th:nth-child(2) { width: 34%; }
        .ctp-member-table thead th:nth-child(3) { width: 12%; }
        .ctp-member-table thead th:nth-child(4) { width: 12%; }
        .ctp-member-table thead th:nth-child(5) { width: 12%; }
        .ctp-member-table thead th:nth-child(6) { width: 10%; }
        .ctp-member-table thead th:nth-child(7) { width: 12%; }

        .ctp-member-table tbody tr {
            border-bottom: 1px solid #e2e8f0;
            background: #fff;
            transition: background .15s ease;
        }

        .ctp-member-table tbody tr:hover {
            background: #fafcff;
        }

        /* Soft RAG row treatment: the colour fades into white, like the monthly breakdown. */
        .ctp-member-table tbody tr.ctp-member-row-good {
            background: linear-gradient(90deg, #e8f7ed 0%, #f5fbf7 34%, #ffffff 78%);
        }

        .ctp-member-table tbody tr.ctp-member-row-amber {
            background: linear-gradient(90deg, #fff3dc 0%, #fffbf2 34%, #ffffff 78%);
        }

        .ctp-member-table tbody tr.ctp-member-row-risk {
            background: linear-gradient(90deg, #fde8e8 0%, #fff5f5 34%, #ffffff 78%);
        }

        .ctp-member-table tbody tr.ctp-member-row-good td,
        .ctp-member-table tbody tr.ctp-member-row-amber td,
        .ctp-member-table tbody tr.ctp-member-row-risk td {
            background: transparent;
        }

        .ctp-member-table tbody tr.ctp-member-row-good:hover {
            background: linear-gradient(90deg, #e1f4e8 0%, #f2faf5 34%, #ffffff 78%);
        }

        .ctp-member-table tbody tr.ctp-member-row-amber:hover {
            background: linear-gradient(90deg, #ffedce 0%, #fff9ed 34%, #ffffff 78%);
        }

        .ctp-member-table tbody tr.ctp-member-row-risk:hover {
            background: linear-gradient(90deg, #fbdede 0%, #fff1f1 34%, #ffffff 78%);
        }

        .ctp-member-avatar.good {
            background: #dcfce7;
            color: #15803d;
        }

        .ctp-member-avatar.amber {
            background: #fef3c7;
            color: #b45309;
        }

        .ctp-member-avatar.risk {
            background: #ffe4e6;
            color: #be123c;
        }


        .ctp-member-table tbody tr:last-child {
            border-bottom: 0;
        }

        .ctp-member-table tbody td {
            padding: 11px 12px;
            color: #111827;
            font-size: 12px;
            text-align: right;
            vertical-align: middle;
            white-space: nowrap;
        }

        .ctp-member-table tbody td:nth-child(1),
        .ctp-member-table tbody td:nth-child(2) {
            text-align: left;
        }

        .ctp-member-rank-badge {
            width: 28px;
            height: 28px;
            display: inline-grid;
            place-items: center;
            border-radius: 8px;
            background: #eef2f7;
            color: #475569;
            font-size: 10px;
            font-weight: 600;
        }

        .ctp-member-person {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .ctp-member-avatar {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e9efff;
            color: #2856c7;
            font-size: 11px;
            font-weight: 600;
        }

        .ctp-member-person-details {
            min-width: 0;
        }

        .ctp-member-person-name {
            overflow: hidden;
            color: #111827;
            font-size: 12px;
            font-weight: 500;
            text-overflow: ellipsis;
        }

        .ctp-member-person-team {
            margin-top: 2px;
            color: #8290a5;
            font-size: 11px;
        }

.ctp-member-number {
            font-size: 12px !important;
            font-weight: 400 !important;
            font-variant-numeric: tabular-nums;
        }

        .ctp-member-gap-positive {
            color: #15803d !important;
        }

        .ctp-member-gap-negative {
            color: #b45309 !important;
        }

        .ctp-member-achievement {
            font-size: 12px !important;
            font-weight: 700 !important;
            font-variant-numeric: tabular-nums;
        }

        .ctp-member-achievement.good {
            color: #15803d !important;
        }

        .ctp-member-achievement.amber {
            color: #b45309 !important;
        }

        .ctp-member-achievement.risk {
            color: #dc2626 !important;
        }

.ctp-member-empty {
            padding: 36px 18px !important;
            color: #94a3b8 !important;
            text-align: center !important;
            font-size: 11px !important;
        }

        .ctp-trend-body {

            padding: 16px;

            overflow-x: auto;

        }



        .ctp-trend-grid {

            display: grid;

            grid-template-columns: repeat(12, minmax(58px, 1fr));

            align-items: end;

            gap: 8px;

            min-width: 760px;

            height: 220px;

        }



        .ctp-month {

            height: 100%;

            display: grid;

            grid-template-rows: 1fr auto;

            gap: 8px;

        }



        .ctp-bars {

            display: flex;

            align-items: end;

            justify-content: center;

            gap: 4px;

            padding: 0 4px;

            border-bottom: 1px solid #edf1f5;

        }



        .ctp-bar {

            width: 13px;

            min-height: 2px;

            border-radius: 5px 5px 0 0;

        }



        .ctp-bar.target {

            background: #cbd5e1;

        }



        .ctp-bar.achieved {

            background: #2563eb;

        }



        .ctp-month-name {

            text-align: center;

            color: #64748b;

            font-size: 8px;

            font-weight: 750;

        }



        .ctp-legend {

            display: flex;

            align-items: center;

            gap: 14px;

            margin-top: 10px;

            color: #94a3b8;

            font-size: 8px;

        }



        .ctp-legend span {

            display: inline-flex;

            align-items: center;

            gap: 5px;

        }



        .ctp-legend i {

            width: 7px;

            height: 7px;

            display: inline-block;

            border-radius: 2px;

        }



        .ctp-table-wrap {

            overflow-x: auto;

        }



        .ctp-table {

            width: 100%;

            border-collapse: collapse;

        }



        .ctp-table th {

            padding: 10px 12px;

            background: #f8fafc;

            color: #94a3b8;

            font-size: 8px;

            font-weight: 800;

            letter-spacing: .06em;

            text-align: left;

            text-transform: uppercase;

        }



        .ctp-table td {

            padding: 11px 12px;

            border-top: 1px solid #f0f2f5;

            color: #475467;

            font-size: 9px;

        }



        .ctp-pill {

            display: inline-flex;

            align-items: center;

            min-height: 22px;

            padding: 0 8px;

            border-radius: 999px;

            background: #f2f4f7;

            color: #667085;

            font-size: 7px;

            font-weight: 800;

            letter-spacing: .04em;

            text-transform: uppercase;

        }



        .ctp-empty {

            padding: 36px 18px;

            text-align: center;

            color: #94a3b8;

            font-size: 10px;

        }



        @media (max-width: 1050px) {

            .ctp-grid-4 {

                grid-template-columns: repeat(2, minmax(0, 1fr));

            }



            .ctp-main-grid {

                grid-template-columns: 1fr;

            }

        }




        @media (max-width: 720px) {
            .ctp-header {
                align-items: flex-start;
                padding: 22px 20px;
                min-height: 0;
            }

            .ctp-title {
                font-size: 25px;
            }

            .ctp-team-badge {
                width: auto;
            }


            .ctp-incentive-body {

                grid-template-columns: 1fr;

            }



            .ctp-incentive-metrics {

                text-align: left;

            }



            .ctp-member-table {
                min-width: 1000px;
            }



            .ctp-header {

                flex-direction: column;

            }



            .ctp-team-badge {

                width: 100%;

            }



            .ctp-filter-bar {

                grid-template-columns: 1fr;

            }



            .ctp-grid-4 {

                grid-template-columns: 1fr;

            }



            .ctp-team-performance-body {

                grid-template-columns: 1fr;

            }



            .ctp-rank-panel {

                grid-template-columns: 82px minmax(0, 1fr);

            }

        }

    </style>



    <header class="ctp-header">

        <div>
<h1 class="ctp-title">My Team Performance</h1>

            <p class="ctp-subtitle">

                See how your team is performing and where you currently stand within the team.

                Individual team-member details are not shown.

            </p>

        </div>



        <div class="ctp-team-badge">
<div>

                <div class="ctp-team-name">{{ $team->name ?? 'My Team' }}</div>

                <div class="ctp-team-meta">{{ $academicYear->name }}</div>

            </div>

        </div>

    </header>



    <form method="GET" action="{{ route('counsellor.team-performance') }}" class="ctp-filter-bar">

        <div class="ctp-filter-group">

            <label for="ctp-academic-year">Academic Year</label>

            <select id="ctp-academic-year" name="academic_year" onchange="this.form.submit()">

                @foreach($academicYears as $year)

                    <option

                        value="{{ $year->id }}"

                        @selected((int) $selectedAcademicYear === (int) $year->id)

                    >

                        {{ $year->name }}

                    </option>

                @endforeach

            </select>

        </div>



        <div class="ctp-filter-group">

            <label for="ctp-period">Reporting Period</label>

            <select id="ctp-period" name="period">

                @foreach($periodOptions as $option)

                    <option

                        value="{{ $option['value'] }}"

                        @selected($selectedPeriod === $option['value'])

                    >

                        {{ $option['label'] }}

                    </option>

                @endforeach

            </select>

        </div>



        <button type="submit" class="ctp-view-button">View Performance</button>

    </form>



    <div class="ctp-grid-4">

        <div class="ctp-stat-card">

            <div class="ctp-stat-label">Team Target</div>

            <div class="ctp-stat-value">{{ number_format($teamTarget) }}</div>

            <div class="ctp-stat-note">{{ $teamTargetSource }}</div>

        </div>



        <div class="ctp-stat-card">

            <div class="ctp-stat-label">Team Achieved</div>

            <div class="ctp-stat-value">{{ number_format($teamAchieved) }}</div>

            <div class="ctp-stat-note">Applications recorded</div>

        </div>



        <div class="ctp-stat-card">

            <div class="ctp-stat-label">Team Achievement</div>

            <div class="ctp-stat-value">{{ number_format($teamPercentage, 1) }}%</div>

            <div class="ctp-stat-note">Against selected target</div>

        </div>



        <div class="ctp-stat-card">

            <div class="ctp-stat-label">Team Members</div>

            <div class="ctp-stat-value">{{ number_format($activeTeamCount) }}</div>

            <div class="ctp-stat-note">Active counsellors in team</div>

        </div>

    </div>



    <section class="ctp-card ctp-incentive-card">

        <div class="ctp-card-header">

            <div>

                <h2 class="ctp-card-title">Team Incentive Status</h2>

                <div class="ctp-card-caption" style="margin-top:3px;">

                    Eligibility against the selected team target

                </div>

            </div>

            <span class="ctp-card-caption">100% Base · 110% Premium</span>

        </div>



        <div class="ctp-incentive-body">

            <div class="ctp-incentive-main">

                <div class="ctp-incentive-icon">

                    @if($teamIncentiveClass === 'premium') ✓ @elseif($teamIncentiveClass === 'base') ✓ @elseif($teamIncentiveClass === 'not-eligible') ! @else — @endif

                </div>



                <div>

                    <div class="ctp-incentive-title">

                        {{ $teamIncentiveStatus }}

                    </div>

                    <div class="ctp-incentive-subtitle">

                        @if($teamTarget > 0)

                            {{ number_format($teamAchieved) }} of {{ number_format($teamTarget) }} achieved for {{ $periodLabel }}.

                        @else

                            Incentive eligibility will be available once a team target is configured for this period.

                        @endif

                    </div>

                </div>

            </div>



            <div class="ctp-incentive-metrics">

                <div>

                    <div class="ctp-incentive-metric-label">Team Achievement</div>

                    <div class="ctp-incentive-metric-value">{{ number_format($teamPercentage, 1) }}%</div>

                </div>

            </div>

        </div>

    </section>



    <div class="ctp-main-grid">



        <section class="ctp-card">

            <div class="ctp-card-header">

                <h2 class="ctp-card-title">Team Performance</h2>

                <span class="ctp-card-caption">{{ $periodLabel }}</span>

            </div>



            <div class="ctp-team-performance-body">

                <div class="ctp-gauge">

                    <div class="ctp-gauge-inner">

                        <div class="ctp-gauge-value">{{ number_format($teamPercentage, 1) }}%</div>

                        <div class="ctp-gauge-label">Team achievement</div>

                    </div>

                </div>



                <div class="ctp-progress-stack">

                    <div class="ctp-progress-row">

                        <div class="ctp-progress-top">

                            <span class="ctp-progress-name">Achieved</span>

                            <span class="ctp-progress-number">{{ number_format($teamAchieved) }}</span>

                        </div>

                        <div class="ctp-progress-track">

                            <div

                                class="ctp-progress-fill"

                                style="width: {{ min(max($teamPercentage, 0), 100) }}%;"

                            ></div>

                        </div>

                        <div class="ctp-progress-note">{{ number_format($teamPercentage, 1) }}% of team target</div>

                    </div>



                    <div class="ctp-progress-row">

                        <div class="ctp-progress-top">

                            <span class="ctp-progress-name">Remaining</span>

                            <span class="ctp-progress-number">{{ number_format($teamRemaining) }}</span>

                        </div>

                        <div class="ctp-progress-track">

                            <div

                                class="ctp-progress-fill"

                                style="width: {{ $teamTarget > 0 ? min(($teamRemaining / $teamTarget) * 100, 100) : 0 }}%; background:#f59e0b;"

                            ></div>

                        </div>

                        <div class="ctp-progress-note">Units still required to reach target</div>

                    </div>

                </div>

            </div>

        </section>



        <section class="ctp-card">

            <div class="ctp-card-header">

                <h2 class="ctp-card-title">Your Team Standing</h2>

                <span class="ctp-card-caption">{{ $rankedTeamCount }} with assigned targets</span>

            </div>



            <div class="ctp-standing-body">

                @if($myRank !== null)

                    @php

                        $suffix = match (true) {

                            in_array($myRank % 100, [11, 12, 13], true) => 'th',

                            $myRank % 10 === 1 => 'st',

                            $myRank % 10 === 2 => 'nd',

                            $myRank % 10 === 3 => 'rd',

                            default => 'th',

                        };

                    @endphp



                    <div class="ctp-rank-panel">

                        <div class="ctp-rank-badge">

                            <div class="ctp-rank-number">#{{ $myRank }}</div>

                            <div class="ctp-rank-caption">{{ $myRank }}{{ $suffix }}</div>

                        </div>



                        <div>

                            <div class="ctp-standing-title">{{ $standingStatus }}</div>

                            <div class="ctp-standing-subtitle">

                                Your current achievement is {{ number_format($myPercentage, 1) }}% for {{ $periodLabel }}.

                            </div>

                        </div>

                    </div>



                    <div class="ctp-stats-2">

                        <div class="ctp-mini-stat">

                            <div class="ctp-mini-label">Your Achievement</div>

                            <div class="ctp-mini-value">{{ number_format($myPercentage, 1) }}%</div>

                        </div>



                        <div class="ctp-mini-stat">

                            <div class="ctp-mini-label">Team Average</div>

                            <div class="ctp-mini-value">{{ number_format($teamAveragePercentage, 1) }}%</div>

                        </div>

                    </div>



                    <div class="ctp-note">

                        @if($differenceFromTeamAverage > 0)

                            You are {{ number_format(abs($differenceFromTeamAverage), 1) }} percentage points above the average of counsellors with assigned targets.

                        @elseif($differenceFromTeamAverage < 0)

                            You are {{ number_format(abs($differenceFromTeamAverage), 1) }} percentage points below the average of counsellors with assigned targets.

                        @else

                            Your achievement is exactly at the average of counsellors with assigned targets.

                        @endif

                    </div>

                @else

                    <div class="ctp-empty">

                        Your ranking will appear once an individual target is assigned for this period.

                    </div>

                @endif

            </div>

        </section>

    </div>



    <section class="ctp-card ctp-members-card">

        <div class="ctp-card-header">
            <div>
                <h2 class="ctp-card-title">Team Members</h2>
                <div class="ctp-card-caption" style="margin-top:3px;">
                    Team performance ranking · target and achievement overview
                </div>
            </div>
            <span class="ctp-card-caption">{{ $activeTeamCount }} active counsellors</span>
        </div>

        <div class="ctp-member-table-wrap">
            <table class="ctp-member-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Counsellor</th>
                        <th>Target</th>
                        <th>Non-Neg</th>
                        <th>Achieved</th>
                        <th>Gap</th>
                        <th>Ach %</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($teamMembers as $index => $member)
                        @php
                            $memberName = $member['name'] ?? 'Counsellor';
                            $memberNameParts = preg_split('/\s+/', trim($memberName));
                            $memberInitials = '';
                            foreach (array_slice($memberNameParts, 0, 2) as $namePart) {
                                if ($namePart !== '') {
                                    $memberInitials .= strtoupper(substr($namePart, 0, 1));
                                }
                            }

                            // Prefer the actual monthly assigned target over annual/aggregate targets.
                            $memberTarget = $member['period_target']
                                ?? $member['target']
                                ?? $member['monthly_target']
                                ?? $member['assigned_monthly_target']
                                ?? $member['monthly_assigned_target']
                                ?? $member['target_monthly']
                                ?? null;

                            // For a specific selected month, the controller's period target is monthly.
                            if (!is_numeric($memberTarget) && ($selectedPeriod ?? 'overall') !== 'overall') {
                                $memberTarget = $member['target']
                                    ?? $member['assigned_target']
                                    ?? $member['target_value']
                                    ?? null;
                            }

                            // Prefer monthly achievement data when the controller provides it.
                            $memberAchievedValue = $member['period_achieved']
                                ?? $member['achieved']
                                ?? $member['monthly_achieved']
                                ?? $member['month_achieved']
                                ?? ($member['achieved'] ?? null);

                            $memberAchieved = is_numeric($memberAchievedValue)
                                ? (int) $memberAchievedValue
                                : null;

                            // Calculate monthly achievement percentage from the matched monthly values.
                            $memberPercentage = is_numeric($memberTarget) && (int) $memberTarget > 0 && $memberAchieved !== null
                                ? round(($memberAchieved / (int) $memberTarget) * 100, 1)
                                : (($selectedPeriod ?? 'overall') !== 'overall'
                                    ? ($member['percentage'] ?? null)
                                    : null);

                            // Non-Neg is always 10% below the assigned monthly target.
                            $memberNonNeg = is_numeric($memberTarget)
                                ? (int) round((float) $memberTarget * 0.90)
                                : null;

                            $memberGap = is_numeric($memberTarget) && $memberAchieved !== null
                                ? $memberAchieved - (int) $memberTarget
                                : null;

                            $memberRag = $memberPercentage !== null && $memberPercentage >= 90
                                ? 'good'
                                : ($memberPercentage !== null && $memberPercentage >= 80 ? 'amber' : 'risk');

                            $memberRagColor = $memberRag === 'good'
                                ? '#16a34a'
                                : ($memberRag === 'amber' ? '#d97706' : '#dc2626');
                        @endphp

                        <tr class="ctp-member-row-{{ $memberRag }}">
                            <td style="border-left:4px solid {{ $memberRagColor }};">
                                <span class="ctp-member-rank-badge">{{ $index + 1 }}</span>
                            </td>

                            <td>
                                <div class="ctp-member-person">
                                    <div class="ctp-member-avatar {{ $memberRag }}">{{ $memberInitials ?: 'C' }}</div>
                                    <div class="ctp-member-person-details">
                                        <div class="ctp-member-person-name">{{ $memberName }}</div>
                                        <div class="ctp-member-person-team">{{ $team->name ?? 'Team' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="ctp-member-number">
                                {{ is_numeric($memberTarget) ? number_format((int) $memberTarget) : '—' }}
                            </td>

                            <td class="ctp-member-number">
                                {{ is_numeric($memberNonNeg) ? number_format((int) $memberNonNeg) : '—' }}
                            </td>

                            <td class="ctp-member-number">
                                {{ $memberAchieved === null ? '—' : number_format($memberAchieved) }}
                            </td>

                            <td class="ctp-member-number {{ $memberGap !== null && $memberGap > 0 ? 'ctp-member-gap-positive' : ($memberGap !== null && $memberGap < 0 ? 'ctp-member-gap-negative' : '') }}">
                                @if($memberGap === null)
                                    —
                                @elseif($memberGap > 0)
                                    +{{ number_format($memberGap) }}
                                @else
                                    {{ number_format($memberGap) }}
                                @endif
                            </td>

                            <td class="ctp-member-achievement {{ $memberRag }}">
                                {{ $memberPercentage === null ? '—' : number_format($memberPercentage, 1) . '%' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ctp-member-empty">
                                No active counsellors are available in this team.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>



    <section class="ctp-card" style="margin-bottom:14px;">

        <div class="ctp-card-header">

            <div>

                <h2 class="ctp-card-title">Team Academic-Year Trend</h2>

                <div class="ctp-card-caption" style="margin-top:3px;">

                    Monthly target vs actual achievement · October to September

                </div>

            </div>

            <span class="ctp-card-caption">{{ $academicYear->name }}</span>

        </div>



        <div class="ctp-trend-body">

            @php

                $trendMax = max(

                    1,

                    (int) $teamTrend->max('target'),

                    (int) $teamTrend->max('achieved')

                );

            @endphp



            <div class="ctp-trend-grid">

                @foreach($teamTrend as $month)

                    <div class="ctp-month">

                        <div class="ctp-bars">

                            <div

                                class="ctp-bar target"

                                style="height: {{ $month['target'] > 0 ? max(($month['target'] / $trendMax) * 100, 2) : 2 }}%;"

                                title="Target: {{ number_format($month['target']) }}"

                            ></div>

                            <div

                                class="ctp-bar achieved"

                                style="height: {{ $month['achieved'] > 0 ? max(($month['achieved'] / $trendMax) * 100, 2) : 2 }}%;"

                                title="Achieved: {{ number_format($month['achieved']) }}"

                            ></div>

                        </div>

                        <div class="ctp-month-name">{{ $month['month'] }}</div>

                    </div>

                @endforeach

            </div>



            <div class="ctp-legend">

                <span><i style="background:#cbd5e1;"></i> Target</span>

                <span><i style="background:#2563eb;"></i> Achieved</span>

            </div>

        </div>

    </section>



    <section class="ctp-card">

        <div class="ctp-card-header">

            <h2 class="ctp-card-title">Performance Summary</h2>

            <span class="ctp-card-caption">No member details displayed</span>

        </div>



        <div class="ctp-table-wrap">

            <table class="ctp-table">

                <thead>

                    <tr>

                        <th>Metric</th>

                        <th>Value</th>

                        <th>Context</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Team Achievement</td>

                        <td><strong>{{ number_format($teamPercentage, 1) }}%</strong></td>

                        <td><span class="ctp-pill">{{ $periodLabel }}</span></td>

                    </tr>

                    <tr>

                        <td>Your Standing</td>

                        <td>

                            @if($myRank !== null)

                                <strong>#{{ $myRank }} of {{ $rankedTeamCount }}</strong>

                            @else

                                <strong>Pending</strong>

                            @endif

                        </td>

                        <td><span class="ctp-pill">Assigned targets only</span></td>

                    </tr>

                    <tr>

                        <td>Team Average</td>

                        <td><strong>{{ number_format($teamAveragePercentage, 1) }}%</strong></td>

                        <td><span class="ctp-pill">Performance %</span></td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>



</div>

@endsection