@extends('layouts.app')



@section('title', 'Unassigned Balance History')



@section('content')

<div class="ubh-page">

    <style>

        .ubh-page {

            --ubh-ink: #172033;

            --ubh-muted: #667085;

            --ubh-line: #e5eaf1;

            --ubh-soft: #f7f9fc;

            --ubh-primary: #2457a7;

            --ubh-green: #087a55;

            color: var(--ubh-ink);

            padding: 8px 0 28px;

        }

        .ubh-page  { box-sizing*: border-box; }

        .ubh-header {

            display: flex;

            align-items: flex-start;

            justify-content: space-between;

            gap: 16px;

            margin-bottom: 20px;

        }

        .ubh-eyebrow {

            color: var(--ubh-primary);

            font-size: 11px;

            font-weight: 800;

            letter-spacing: .12em;

            text-transform: uppercase;

            margin-bottom: 7px;

        }

        .ubh-title {

            color: var(--ubh-ink);

            font-size: clamp(23px, 3vw, 30px);

            font-weight: 800;

            line-height: 1.2;

            margin: 0;

        }

        .ubh-subtitle {

            color: var(--ubh-muted);

            font-size: 13px;

            line-height: 1.6;

            margin: 7px 0 0;

            max-width: 760px;

        }

        .ubh-btn {

            align-items: center;

            background: var(--ubh-primary);

            border: 1px solid transparent;

            border-radius: 9px;

            color: #fff;

            display: inline-flex;

            font-size: 12px;

            font-weight: 800;

            justify-content: center;

            min-height: 39px;

            padding: 8px 13px;

            text-decoration: none;

            white-space: nowrap;

        }

        .ubh-btn:hover { background: #19457f; color: #fff; }

        .ubh-card {

            background: #fff;

            border: 1px solid var(--ubh-line);

            border-radius: 15px;

            box-shadow: 0 3px 12px rgba(16, 24, 40, .035);

            margin-bottom: 17px;

            overflow: hidden;

        }

        .ubh-card-heading {

            background: #f8fafd;

            border-bottom: 1px solid var(--ubh-line);

            color: var(--ubh-ink);

            font-size: 14px;

            font-weight: 800;

            margin: 0;

            padding: 14px 17px;

        }

        .ubh-metrics {

            display: grid;

            grid-template-columns: repeat(3, minmax(0, 1fr));

            gap: 12px;

            margin-bottom: 17px;

        }

        .ubh-metric {

            background: #fff;

            border: 1px solid var(--ubh-line);

            border-radius: 14px;

            min-width: 0;

            padding: 15px 17px;

        }

        .ubh-metric.released { border-top: 3px solid #3971b9; }

        .ubh-metric.allocated { border-top: 3px solid #8a6ab7; }

        .ubh-metric.available { border-top: 3px solid #15936b; }

        .ubh-metric-label { color: var(--ubh-muted); font-size: 11px; font-weight: 700; }

        .ubh-metric-value { color: var(--ubh-ink); font-size: 24px; font-weight: 800; line-height: 1.25; margin-top: 8px; }

        .ubh-grid {

            display: grid;

            grid-template-columns: repeat(2, minmax(0, 1fr));

            gap: 0;

        }

        .ubh-detail {

            border-bottom: 1px solid #edf0f5;

            min-width: 0;

            padding: 13px 17px;

        }

        .ubh-detail:nth-child(odd) { border-right: 1px solid #edf0f5; }

        .ubh-detail-label {

            color: #748096;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: .045em;

            margin-bottom: 5px;

            text-transform: uppercase;

        }

        .ubh-detail-value { color: var(--ubh-ink); font-size: 12px; font-weight: 700; overflow-wrap: anywhere; }

        .ubh-detail-note { color: var(--ubh-muted); font-size: 11px; line-height: 1.55; margin-top: 4px; }

        .ubh-badge {

            border-radius: 999px;

            display: inline-block;

            font-size: 10px;

            font-weight: 800;

            padding: 5px 8px;

            text-transform: uppercase;

        }

        .ubh-badge-target { background: #edf4ff; color: #285b9d; }

        .ubh-badge-achievement { background: #eaf8f1; color: #087a55; }

        .ubh-table-wrap { overflow-x: auto; width: 100%; }

        .ubh-table { border-collapse: collapse; min-width: 760px; width: 100%; }

        .ubh-table th {

            background: #fff;

            color: #748096;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: .045em;

            padding: 11px 13px;

            text-align: left;

            text-transform: uppercase;

            white-space: nowrap;

        }

        .ubh-table td {

            border-top: 1px solid #edf0f5;

            color: #344054;

            font-size: 12px;

            line-height: 1.5;

            padding: 13px;

            vertical-align: top;

        }

        .ubh-table tbody tr:hover { background: #fbfcfe; }

        .ubh-primary-text { color: var(--ubh-ink); font-weight: 800; }

        .ubh-secondary-text { color: var(--ubh-muted); font-size: 10px; margin-top: 3px; }

        .ubh-amount { color: var(--ubh-ink); font-variant-numeric: tabular-nums; font-weight: 800; white-space: nowrap; }

        .ubh-empty {

            color: var(--ubh-muted);

            font-size: 12px;

            padding: 28px 17px;

            text-align: center;

        }

        .ubh-empty strong { color: var(--ubh-ink); display: block; font-size: 13px; margin-bottom: 5px; }

        .ubh-note {

            background: #f7f9fc;

            border: 1px solid var(--ubh-line);

            border-radius: 11px;

            color: #586579;

            font-size: 11px;

            line-height: 1.6;

            margin-top: 14px;

            padding: 12px 14px;

        }

        @media (max-width: 700px) {

            .ubh-header { display: block; }

            .ubh-header .ubh-btn { margin-top: 13px; }

            .ubh-metrics { grid-template-columns: 1fr; }

        }

        @media (max-width: 560px) {

            .ubh-grid { grid-template-columns: 1fr; }

            .ubh-detail:nth-child(odd) { border-right: 0; }

        }

    </style>



    @php

        $releasedAmount = (int) $balance->released_amount;

        $allocatedAmount = (int) $allocations->sum('amount');

        $availableAmount = max(0, $releasedAmount - $allocatedAmount);

        $isTarget = $balance->balance_type === \App\Models\CounsellorUnassignedBalance::TYPE_TARGET;

        $periodLabel = $balance->period_month

            ? $balance->period_month->format('F Y')

            : 'Not specified';

    @endphp



    <header class="ubh-header">

        <div>

            <div class="ubh-eyebrow">CC Team Performance</div>

            <h1 class="ubh-title">Balance Allocation History</h1>

            <p class="ubh-subtitle">

                Review the original release and every allocation made from this source balance. The history is read-only.

            </p>

        </div>

        <a href="{{ route('unassigned-balances.index') }}" class="ubh-btn">Back to unassigned balances</a>

    </header>



    <section class="ubh-metrics" aria-label="Balance totals">

        <article class="ubh-metric released">

            <div class="ubh-metric-label">Original released amount</div>

            <div class="ubh-metric-value">{{ number_format($releasedAmount) }}</div>

        </article>

        <article class="ubh-metric allocated">

            <div class="ubh-metric-label">Total allocated</div>

            <div class="ubh-metric-value">{{ number_format($allocatedAmount) }}</div>

        </article>

        <article class="ubh-metric available">

            <div class="ubh-metric-label">Still available</div>

            <div class="ubh-metric-value">{{ number_format($availableAmount) }}</div>

        </article>

    </section>



    <section class="ubh-card">

        <h2 class="ubh-card-heading">Original release details</h2>

        <div class="ubh-grid">

            <div class="ubh-detail">

                <div class="ubh-detail-label">Balance type</div>

                <div class="ubh-detail-value">

                    <span class="ubh-badge {{ $isTarget ? 'ubh-badge-target' : 'ubh-badge-achievement' }}">

                        {{ $isTarget ? 'Target' : 'Achievement' }}

                    </span>

                </div>

            </div>

            <div class="ubh-detail">

                <div class="ubh-detail-label">Period</div>

                <div class="ubh-detail-value">{{ $periodLabel }}</div>

            </div>

            <div class="ubh-detail">

                <div class="ubh-detail-label">Academic year</div>

                <div class="ubh-detail-value">{{ $balance->academicYear?->name ?? '—' }}</div>

                @if($balance->academicYear && !$balance->academicYear->name)

                    <div class="ubh-detail-note">{{ $balance->academicYear->start_date }} – {{ $balance->academicYear->end_date }}</div>

                @endif

            </div>

            <div class="ubh-detail">

                <div class="ubh-detail-label">Original source team</div>

                <div class="ubh-detail-value">{{ $balance->sourceTeam?->name ?? 'Team no longer available' }}</div>

            </div>

            <div class="ubh-detail">

                <div class="ubh-detail-label">Released from counsellor</div>

                <div class="ubh-detail-value">{{ $balance->sourceCounsellor?->name ?? 'Counsellor record unavailable' }}</div>

            </div>

            <div class="ubh-detail">

                <div class="ubh-detail-label">Source amount</div>

                <div class="ubh-detail-value">{{ number_format((int) $balance->source_amount) }}</div>

            </div>

            @if($balance->achievement_at_release !== null)

                <div class="ubh-detail">

                    <div class="ubh-detail-label">Achievement at release</div>

                    <div class="ubh-detail-value">{{ number_format((int) $balance->achievement_at_release) }}</div>

                </div>

            @endif

            <div class="ubh-detail">

                <div class="ubh-detail-label">Released by</div>

                <div class="ubh-detail-value">{{ $balance->releasedBy?->name ?? 'User no longer available' }}</div>

            </div>

            <div class="ubh-detail">

                <div class="ubh-detail-label">Release recorded on</div>

                <div class="ubh-detail-value">{{ $balance->created_at?->format('d M Y, h:i A') ?? '—' }}</div>

            </div>

            @if($balance->release_reason)

                <div class="ubh-detail">

                    <div class="ubh-detail-label">Release reason</div>

                    <div class="ubh-detail-value">{{ $balance->release_reason }}</div>

                </div>

            @endif

        </div>

    </section>



    <section class="ubh-card">

        <h2 class="ubh-card-heading">Allocation history ({{ $allocations->count() }})</h2>

        @if($allocations->isEmpty())

            <div class="ubh-empty">

                <strong>No allocations recorded yet</strong>

                The full released amount is still available for allocation.

            </div>

        @else

            <div class="ubh-table-wrap">

                <table class="ubh-table">

                    <thead>

                        <tr>

                            <th>Allocated on</th>

                            <th>Destination counsellor</th>

                            <th>Destination team</th>

                            <th>Amount allocated</th>

                            <th>Allocated by</th>

                            <th>Notes</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($allocations as $allocation)

                            <tr>

                                <td>

                                    <div class="ubh-primary-text">{{ $allocation->created_at?->format('d M Y') ?? '—' }}</div>

                                    <div class="ubh-secondary-text">{{ $allocation->created_at?->format('h:i A') ?? '' }}</div>

                                </td>

                                <td>

                                    <div class="ubh-primary-text">{{ $allocation->destinationCounsellor?->name ?? 'Counsellor record unavailable' }}</div>

                                </td>

                                <td>{{ $allocation->destinationTeam?->name ?? 'Team no longer available' }}</td>

                                <td><span class="ubh-amount">{{ number_format((int) $allocation->amount) }}</span></td>

                                <td>{{ $allocation->allocatedBy?->name ?? 'User no longer available' }}</td>

                                <td>{{ $allocation->notes ?: '—' }}</td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </section>



    <p class="ubh-note">

        This page records the allocation history for this balance. The original counsellor target and daily application records are not edited here. Any remaining amount stays available in the original source-team balance until it is allocated.

    </p>

</div>

@endsection
