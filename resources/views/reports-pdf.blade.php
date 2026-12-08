<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CC Performance Intelligence Report</title>
    <style>
        @page { margin: 22px 24px; }
        body { font-family: DejaVu Sans, sans-serif; color:#172033; font-size:10px; margin:0; }
        h1,h2,h3,p { margin:0; }
        .header { border-bottom:2px solid #1e5eff; padding-bottom:12px; margin-bottom:14px; }
        .brand { font-size:9px; letter-spacing:2px; color:#5d6b82; font-weight:bold; }
        .title { font-size:22px; margin-top:4px; }
        .period { color:#5d6b82; margin-top:4px; }
        .filters { width:100%; border-collapse:collapse; margin:10px 0 16px; }
        .filters td { border:1px solid #dce3ec; padding:7px; }
        .filters b { display:block; font-size:8px; color:#66758c; text-transform:uppercase; margin-bottom:3px; }
        .section { margin-top:16px; }
        .section h2 { font-size:13px; margin-bottom:8px; }
        .kpis { width:100%; border-collapse:separate; border-spacing:6px; margin-left:-6px; }
        .kpis td { width:25%; border:1px solid #dce3ec; padding:10px; vertical-align:top; }
        .label { font-size:8px; color:#66758c; text-transform:uppercase; }
        .value { font-size:19px; font-weight:bold; margin-top:5px; }
        .sub { font-size:8px; color:#718096; margin-top:3px; }
        .good { color:#159b67; } .amber { color:#b27600; } .risk { color:#d33c4d; }
        .panel { border:1px solid #dce3ec; padding:10px; margin-bottom:10px; }
        table.data { width:100%; border-collapse:collapse; }
        table.data th { background:#f3f6fa; color:#526176; font-size:8px; text-transform:uppercase; text-align:left; padding:7px; border:1px solid #dce3ec; }
        table.data td { padding:7px; border:1px solid #e3e8ef; }
        .two { width:100%; border-collapse:collapse; }
        .two td { width:50%; vertical-align:top; padding-right:5px; }
        .two td:last-child { padding-right:0; padding-left:5px; }
        .movement { margin-bottom:5px; padding-bottom:5px; border-bottom:1px solid #edf1f5; }
        .movement:last-child { border-bottom:0; }
        .small { font-size:8px; color:#718096; }
        .heat { font-size:7px; text-align:center; padding:5px 2px !important; }
        .heat-good { background:#dff7ec; color:#147a55; }
        .heat-amber { background:#fff1cf; color:#956500; }
        .heat-risk { background:#ffe1e5; color:#b33142; }
        .footer { margin-top:16px; border-top:1px solid #dce3ec; padding-top:7px; font-size:8px; color:#718096; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">CC PERFORMANCE</div>
        <div class="title">Performance Intelligence Report</div>
        <div class="period">{{ $periodLabel }}</div>
    </div>

    <table class="filters">
        <tr>
            <td><b>Academic Year</b>{{ $academicYearRecord?->name ?? 'All Academic Years' }}</td>
            <td><b>Month</b>{{ $periodLabel }}</td>
            <td><b>CC Team</b>{{ $selectedTeam ? ($teams->firstWhere('id', $selectedTeam)?->name ?? 'Selected Team') : 'All CC Teams' }}</td>
            <td><b>Counsellor</b>{{ $selectedCounsellor ? ($counsellors->firstWhere('id', $selectedCounsellor)?->name ?? 'Selected Counsellor') : 'All Counsellors' }}</td>
        </tr>
    </table>

    <div class="section">
        <h2>Intelligence Summary</h2>
        <table class="kpis">
            <tr>
                <td>
                    <div class="label">Overall Achievement</div>
                    <div class="value {{ $currentSummary['percentage'] >= 90 ? 'good' : ($currentSummary['percentage'] >= 60 ? 'amber' : 'risk') }}">{{ number_format($currentSummary['percentage'],1) }}%</div>
                    <div class="sub">Achieved against target</div>
                </td>
                <td><div class="label">Target</div><div class="value">{{ number_format($currentSummary['target']) }}</div><div class="sub">Assigned target</div></td>
                <td><div class="label">Achieved</div><div class="value">{{ number_format($currentSummary['achieved']) }}</div><div class="sub">Completed applications</div></td>
                <td><div class="label">Target Gap</div><div class="value amber">{{ number_format($currentSummary['gap']) }}</div><div class="sub">Applications remaining</div></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Monthly Result</h2>
        <div class="panel">
            <table class="data">
                <tr><th>Month Target</th><th>Monthly Achieved</th><th>Achievement</th><th>Applications Remaining</th><th>Status</th></tr>
                <tr>
                    <td>{{ number_format($currentSummary['target']) }}</td>
                    <td>{{ number_format($currentSummary['achieved']) }}</td>
                    <td>{{ number_format($currentSummary['percentage'],1) }}%</td>
                    <td>{{ number_format($currentSummary['gap']) }}</td>
                    <td>{{ $projection['status_text'] }}</td>
                </tr>
            </table>
            @if(!$projection['available'])
                <p class="small" style="margin-top:7px;">Projection is not shown because this report is based on completed monthly snapshots rather than intra-month pace data.</p>
            @endif
        </div>
    </div>

    <div class="section">
        <h2>What Changed?</h2>
        <table class="two">
            <tr>
                <td>
                    <div class="panel">
                        <h3 style="font-size:11px;margin-bottom:8px;">Biggest Improvements</h3>
                        @forelse($movement['improvements'] as $row)
                            <div class="movement"><b>{{ $row['name'] }}</b> <span class="small">{{ $row['team'] }}</span><br>{{ number_format($row['previous'],1) }}% → {{ number_format($row['current'],1) }}% <span class="good">+{{ number_format($row['movement'],1) }} pp</span></div>
                        @empty <div class="small">No previous-period comparison available.</div> @endforelse
                    </div>
                </td>
                <td>
                    <div class="panel">
                        <h3 style="font-size:11px;margin-bottom:8px;">Biggest Declines</h3>
                        @forelse($movement['declines'] as $row)
                            <div class="movement"><b>{{ $row['name'] }}</b> <span class="small">{{ $row['team'] }}</span><br>{{ number_format($row['previous'],1) }}% → {{ number_format($row['current'],1) }}% <span class="risk">{{ number_format($row['movement'],1) }} pp</span></div>
                        @empty <div class="small">No previous-period comparison available.</div> @endforelse
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <h2>Performance League</h2>
        <div class="panel">
            <table class="data">
                <tr><th>Rank</th><th>Counsellor</th><th>Team</th><th>Achievement</th><th>Status</th></tr>
                @forelse($performanceLeague->take(15) as $row)
                    <tr><td>#{{ $row['rank'] }}</td><td>{{ $row['name'] }}</td><td>{{ $row['team'] }}</td><td>{{ number_format($row['percentage'],1) }}%</td><td>{{ $row['status_text'] }}</td></tr>
                @empty <tr><td colspan="5">No performance data available.</td></tr> @endforelse
            </table>
        </div>
    </div>

    <div class="section">
        <h2>Performance Distribution</h2>
        <div class="panel">
            <table class="data"><tr><th>Category</th><th>Counsellors</th></tr><tr><td>Top Performers (90%+)</td><td>{{ $currentSummary['top'] }}</td></tr><tr><td>Needs Improvement (60–89.99%)</td><td>{{ $currentSummary['improvement'] }}</td></tr><tr><td>At Risk (&lt;60%)</td><td>{{ $currentSummary['risk'] }}</td></tr></table>
        </div>
    </div>

    @if($heatmap['rows']->isNotEmpty())
    <div class="section">
        <h2>Academic Year Performance Heatmap</h2>
        <div class="panel">
            <table class="data">
                <tr><th>Counsellor</th>@foreach($heatmap['months'] as $month)<th class="heat">{{ $month['label'] }}</th>@endforeach</tr>
                @foreach($heatmap['rows'] as $row)
                    <tr><td><b>{{ $row['name'] }}</b><br><span class="small">{{ $row['team'] }}</span></td>
                        @foreach($heatmap['months'] as $month)
                            @php $cell=$row['cells'][$month['key']]??null; $cls=!$cell?'':($cell['percentage']>=90?'heat-good':($cell['percentage']>=60?'heat-amber':'heat-risk')); @endphp
                            <td class="heat {{ $cls }}">{{ $cell ? number_format($cell['percentage'],0).'%' : '—' }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </table>
        </div>
    </div>
    @endif

    <div class="footer">CC Performance Intelligence System • Generated from completed monthly performance records • Confidential Management Report</div>
</body>
</html>
