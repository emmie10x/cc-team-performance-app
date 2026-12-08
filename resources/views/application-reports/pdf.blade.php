<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Application Report</title>
<style>
body{font-family:DejaVu Sans,sans-serif;color:#172033;font-size:10px}h1{font-size:20px;color:#17365e;margin:0 0 4px}.muted{color:#64748b;margin-bottom:18px}.summary{width:100%;margin-bottom:16px;border-collapse:collapse}.summary td{border:1px solid #dbe3ee;padding:9px;font-size:10px}.summary strong{font-size:16px;color:#17365e}h2{font-size:13px;color:#17365e;margin:18px 0 8px}table.data{width:100%;border-collapse:collapse}table.data th{background:#eef3f9;color:#42566f;text-align:left;font-size:9px}table.data th,table.data td{border:1px solid #dbe3ee;padding:6px}td.num{text-align:right}tfoot td{font-weight:bold;background:#f7f9fc}
</style>
</head>
<body>
<h1>Application Reports</h1>
<div class="muted">Period: {{ \Carbon\Carbon::parse($fromDate)->format('d M Y') }} to {{ \Carbon\Carbon::parse($toDate)->format('d M Y') }}</div>
<table class="summary"><tr><td>Total Applications<br><strong>{{ number_format($totalApplications) }}</strong></td><td>CC Teams<br><strong>{{ number_format($uniqueTeamCount) }}</strong></td><td>Counsellors<br><strong>{{ number_format($uniqueCounsellorCount) }}</strong></td><td>Daily Records<br><strong>{{ number_format($entryCount) }}</strong></td></tr></table>
<h2>Team-wise Applications</h2>
<table class="data"><thead><tr><th>CC Team</th><th>Counsellors</th><th>Records</th><th>Applications</th></tr></thead><tbody>
@forelse($teamSummary as $row)<tr><td>{{ $row['team_name'] }}</td><td>{{ $row['counsellors'] }}</td><td>{{ $row['entries'] }}</td><td class="num">{{ number_format($row['applications']) }}</td></tr>@empty<tr><td colspan="4">No data for selected filters.</td></tr>@endforelse
</tbody></table>
<h2>Counsellor-wise Applications</h2>
<table class="data"><thead><tr><th>Counsellor</th><th>CC Team</th><th>Records</th><th>Applications</th></tr></thead><tbody>
@forelse($counsellorSummary as $row)<tr><td>{{ $row['counsellor_name'] }}</td><td>{{ $row['team_name'] }}</td><td>{{ $row['entries'] }}</td><td class="num">{{ number_format($row['applications']) }}</td></tr>@empty<tr><td colspan="4">No data for selected filters.</td></tr>@endforelse
</tbody></table>
<h2>Daily Application Records</h2>
<table class="data"><thead><tr><th>Date</th><th>CC Team</th><th>Counsellor</th><th>Applications</th></tr></thead><tbody>
@forelse($rows as $row)<tr><td>{{ \Carbon\Carbon::parse($row->application_date)->format('d M Y') }}</td><td>{{ $row->team_name }}</td><td>{{ $row->counsellor_name }}</td><td class="num">{{ number_format($row->application_count) }}</td></tr>@empty<tr><td colspan="4">No data for selected filters.</td></tr>@endforelse
</tbody><tfoot><tr><td colspan="3">Total Applications</td><td class="num">{{ number_format($totalApplications) }}</td></tr></tfoot></table>
</body></html>
