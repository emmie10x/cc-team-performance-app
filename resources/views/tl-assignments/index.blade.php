@extends('layouts.app')

@section('title', 'TL Assignments')

@section('content')
<style>
/* ==============================================================
   COUNSELLOR–TL ASSIGNMENTS — MATCH COUNSELLORS PAGE UI
   Visual-only styling. Existing Blade data, routes and JavaScript
   are preserved. Blue/white theme with regular + medium text only.
   ============================================================== */
.tla-page {
    --tla-ink: #172b49;
    --tla-muted: #8191a8;
    --tla-line: #dce7f7;
    --tla-blue: #315efb;
    --tla-blue-dark: #1d45c7;
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 10px 10px 30px;
    color: var(--tla-ink);
    background: linear-gradient(180deg, #f3f6fc 0%, #f7f9fd 48%, #f1f5fb 100%);
    border-radius: 20px;
    font-family: Inter, "Segoe UI", Roboto, Arial, sans-serif;
    font-size: 12px;
    line-height: 1.45;
}

.tla-page,
.tla-page * {
    box-sizing: border-box;
}

.tla-page strong,
.tla-page b {
    font-weight: 500 !important;
}

/* Main page header — same navy-to-blue dashboard banner. */
.tla-page .tla-header {
    position: relative;
    isolation: isolate;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 116px;
    margin: 0 0 18px;
    padding: 21px 26px;
    border: 1px solid #294d80;
    border-radius: 15px;
    background: linear-gradient(110deg, #172f52 0%, #21477f 56%, #315efb 100%);
    color: #fff;
    box-shadow: 0 9px 24px rgba(23, 45, 80, .13);
}

.tla-page .tla-header::after {
    content: "";
    position: absolute;
    z-index: -1;
    width: 250px;
    height: 250px;
    top: -142px;
    right: 10%;
    border: 1px solid rgba(255,255,255,.13);
    border-radius: 50%;
    background: rgba(255,255,255,.025);
    box-shadow: 0 0 0 22px rgba(255,255,255,.035),
                0 0 0 46px rgba(255,255,255,.022);
    pointer-events: none;
}

.tla-page .tla-header > div {
    position: relative;
    z-index: 1;
    min-width: 0;
}

.tla-page .tla-header h1 {
    margin: 0;
    color: #fff;
    font-size: clamp(25px, 2.1vw, 29px);
    font-weight: 500;
    line-height: 1.2;
    letter-spacing: -.025em;
}

.tla-page .tla-header p {
    margin: 7px 0 0;
    color: #e2ebf8;
    font-size: 12px;
    font-weight: 400;
    line-height: 1.5;
}

.tla-page .tla-header > .tla-chip {
    position: relative;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    flex: 0 0 auto;
    margin: 0;
    padding: 0 !important;
    border: 0 !important;
    border-radius: 0;
    background: transparent !important;
    color: #eff6ff !important;
    font-size: 11px;
    font-weight: 500 !important;
    letter-spacing: .01em;
    box-shadow: none;
    white-space: nowrap;
}

/* Section cards and pale-blue section headings. */
.tla-page .tla-card {
    margin: 0 0 17px;
    overflow: hidden;
    border: 1px solid #e0e8f3;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 5px 15px rgba(27, 48, 87, .035);
}

.tla-page .tla-card-head {
    padding: 14px 17px;
    border-bottom: 1px solid #e1ebfa;
    background: linear-gradient(110deg, #f2f6ff 0%, #fff 100%);
}

.tla-page .tla-card-head h2 {
    margin: 0;
    color: #172b49;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.35;
    letter-spacing: -.01em;
}

.tla-page .tla-card-head p {
    margin: 4px 0 0;
    color: #8191a8;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.5;
}

/* Search toolbar. */
.tla-page .tla-toolbar {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    padding: 12px 14px;
    border-bottom: 1px solid #edf1f6;
    background: linear-gradient(110deg, #f1f6ff 0%, #fff 78%);
}

.tla-page .tla-toolbar input {
    width: min(100%, 360px);
    min-width: 250px;
    min-height: 40px;
    height: 40px;
    padding: 9px 12px;
    border: 1px solid #d6e2f2;
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: #263b59;
    font-family: inherit;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.4;
    box-shadow: none;
    transition: border-color .16s ease, box-shadow .16s ease;
}

.tla-page .tla-toolbar input:focus,
.tla-page .tla-form select:focus,
.tla-page .tla-form input:focus,
.tla-page .tla-bulk-field select:focus,
.tla-page .tla-bulk-field input:focus {
    border-color: #86a1ff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(49, 94, 251, .10);
}

/* Buttons: compact, medium-weight and dashboard blue. */
.tla-page .tla-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 33px;
    padding: 7px 11px;
    border: 1px solid #2563eb;
    border-radius: 8px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: #fff;
    font-family: inherit;
    font-size: 9px;
    font-weight: 500;
    line-height: 1.3;
    text-decoration: none;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(37, 99, 235, .12);
    transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
}

.tla-page .tla-btn:hover {
    transform: translateY(-1px);
    background: linear-gradient(135deg, #2563eb, #173fae);
    color: #fff;
    box-shadow: 0 6px 13px rgba(37, 99, 235, .16);
}

.tla-page .tla-btn:focus-visible {
    outline: 3px solid rgba(49, 94, 251, .20);
    outline-offset: 2px;
}

/* Bulk assignment forms. */
.tla-page .tla-bulk-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1.25fr 1.3fr auto;
    align-items: end;
    gap: 10px;
    padding: 15px 17px;
}

.tla-page .tla-bulk-counsellor-grid {
    display: grid;
    grid-template-columns: 1.2fr 1.2fr 1.6fr auto;
    align-items: end;
    gap: 10px;
    padding: 15px 17px;
}

.tla-page .tla-bulk-field {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.tla-page .tla-bulk-field label {
    color: #617895;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .065em;
    line-height: 1.4;
    text-transform: uppercase;
}

.tla-page .tla-bulk-field select,
.tla-page .tla-bulk-field input,
.tla-page .tla-form select,
.tla-page .tla-form input {
    width: 100%;
    min-width: 0;
    min-height: 38px;
    height: 38px;
    padding: 8px 10px;
    border: 1px solid #dce5f2;
    border-radius: 8px;
    background: #fff;
    color: #263b59;
    font-family: inherit;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.4;
}

.tla-page .tla-bulk-counsellor-grid .tla-btn {
    min-height: 38px;
}

.tla-page .tla-selection-note {
    padding: 0 17px 14px;
    color: #8191a8;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.5;
}

/* Assignment roster and history tables. */
.tla-page .tla-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid #e1e9f4;
    border-radius: 10px;
    background: #fff;
    box-shadow: none;
}

.tla-page .tla-table {
    width: 100%;
    min-width: 1000px;
    border-collapse: separate;
    border-spacing: 0;
    color: #405572;
    font-size: 10px;
}

.tla-page .tla-table th {
    padding: 10px 11px;
    border-bottom: 1px solid #dce7f7;
    background: #f3f7fd;
    color: #647895;
    font-size: 8px;
    font-weight: 500;
    letter-spacing: .055em;
    line-height: 1.4;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.tla-page .tla-table td {
    padding: 10px 11px;
    border-top: 1px solid #edf1f6;
    color: #405572;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.45;
    vertical-align: middle;
}

.tla-page .tla-table tbody tr:nth-child(even) {
    background: #f9fbff;
}

.tla-page .tla-table tbody tr {
    transition: background .15s ease;
}

.tla-page .tla-table tbody tr:hover {
    background: #edf4ff;
}

.tla-page .tla-table tbody tr:first-child td {
    border-top: 0;
}

.tla-page .tla-person {
    color: #172b49;
    font-weight: 500;
}

.tla-page .tla-sub {
    margin-top: 3px;
    color: #8191a8;
    font-size: 8px;
    font-weight: 400;
    line-height: 1.4;
}

.tla-page .tla-muted {
    color: #8191a8;
    font-size: 9px;
    font-weight: 400;
}

/* TL chips and assignment states. */
.tla-page .tla-chip {
    display: inline-flex;
    align-items: center;
    padding: 4px 8px;
    border: 1px solid #dce7f7;
    border-radius: 999px;
    background: #edf4ff;
    color: #3153b9;
    font-size: 9px;
    font-weight: 500;
    line-height: 1.35;
    white-space: nowrap;
}

.tla-page .tla-chip-none {
    border-color: #e4eaf2;
    background: #f3f5f8;
    color: #718096;
}

.tla-page .tla-row-check {
    width: 15px;
    height: 15px;
    accent-color: #315efb;
    cursor: pointer;
    vertical-align: middle;
}

.tla-page .tla-form {
    display: flex;
    align-items: center;
    gap: 6px;
    min-width: 350px;
}

.tla-page .tla-form select {
    min-width: 145px;
    width: auto;
    flex: 1 1 145px;
    height: 36px;
    min-height: 36px;
    padding: 7px 8px;
}

.tla-page .tla-form input {
    min-width: 125px;
    width: 125px;
    height: 36px;
    min-height: 36px;
    padding: 7px 8px;
    font-size: 9px;
}

.tla-page .tla-form .tla-btn {
    flex: 0 0 auto;
}

.tla-page .tla-history-status {
    font-size: 9px;
    font-weight: 500;
}

/* Explanatory information and warning panels. */
.tla-page .tla-info {
    margin: 13px 17px 15px;
    padding: 11px 13px;
    border: 1px solid #d8e5f6;
    border-radius: 10px;
    background: linear-gradient(110deg, #f1f6ff, #fff);
    color: #587093;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.55;
}

.tla-page .tla-info strong {
    color: #31558d;
    font-weight: 500;
}

.tla-page .tla-warn {
    margin: 0 17px 16px;
    padding: 10px 12px;
    border: 1px solid #f0dfbd;
    border-radius: 9px;
    background: linear-gradient(110deg, #fff9ed, #fffdf8);
    color: #89652a;
    font-size: 9px;
    font-weight: 400;
    line-height: 1.5;
}

/* Success/error messages and empty states. */
.tla-page .tla-alert {
    margin: 0 0 14px;
    padding: 10px 13px;
    border-radius: 9px;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.5;
}

.tla-page .tla-success {
    border: 1px solid #ccebd9;
    background: #effaf4;
    color: #28734f;
}

.tla-page .tla-error {
    border: 1px solid #f3d8d1;
    background: #fff5f2;
    color: #a34b3b;
}

.tla-page .tla-empty {
    padding: 25px 18px;
    color: #8191a8;
    font-size: 10px;
    font-weight: 400;
    line-height: 1.5;
    text-align: center;
}

/* Responsive behaviour — preserve all existing form actions. */
@media (max-width: 1100px) {
    .tla-page .tla-bulk-grid,
    .tla-page .tla-bulk-counsellor-grid {
        grid-template-columns: 1fr 1fr;
    }

    .tla-page .tla-bulk-grid .tla-btn,
    .tla-page .tla-bulk-counsellor-grid .tla-btn {
        width: 100%;
    }
}

@media (max-width: 700px) {
    .tla-page {
        padding: 7px 5px 24px;
    }

    .tla-page .tla-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
        min-height: 0;
        padding: 18px;
    }

    .tla-page .tla-header h1 {
        font-size: 24px;
    }

    .tla-page .tla-header p {
        font-size: 10px;
    }

    .tla-page .tla-toolbar {
        align-items: stretch;
        flex-direction: column;
    }

    .tla-page .tla-toolbar input {
        width: 100%;
        min-width: 0;
    }

    .tla-page .tla-toolbar .tla-btn {
        width: 100%;
    }

    .tla-page .tla-bulk-grid,
    .tla-page .tla-bulk-counsellor-grid {
        grid-template-columns: 1fr;
        padding: 14px;
    }

    .tla-page .tla-card-head {
        padding: 13px;
    }

    .tla-page .tla-form {
        min-width: 330px;
    }

    .tla-page .tla-info,
    .tla-page .tla-warn {
        margin-left: 13px;
        margin-right: 13px;
    }
}
</style>
<div class="tla-page">
    <header class="tla-header">
        <div>
            <h1>Counsellor–TL Assignments</h1>
            <p>Assign each active counsellor to one TL. Choose a scheduled next-month transfer or an immediate retroactive transfer of all recorded performance history.</p>
        </div>
    </header>

    @if(session('success'))<div class="tla-alert tla-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="tla-alert tla-error">{{ $errors->first() }}</div>@endif

    <section class="tla-card">
        <div class="tla-card-head">
            <h2>Bulk Assign / Transfer Counsellors</h2>
            <p>Select multiple counsellors from the roster below and assign or transfer all of them to one Admin / TL in a single operation.</p>
        </div>
        @if($activeTls->isEmpty())
            <div class="tla-empty">Create an active Admin / TL account before assigning counsellors.</div>
        @else
            <form id="bulkAssignmentForm" method="POST" action="{{ route('tl-assignments.store') }}" class="tla-bulk-counsellor-grid">
                @csrf
                <input type="hidden" name="search" value="{{ $search }}">
                <div class="tla-bulk-field">
                    <label for="bulk_tl_user_id">New Admin / TL</label>
                    <select name="tl_user_id" id="bulk_tl_user_id" required>
                        <option value="">Select TL</option>
                        @foreach($activeTls as $tl)
                            <option value="{{ $tl->id }}" @selected((string) old('tl_user_id') === (string) $tl->id)>{{ $tl->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tla-bulk-field">
                    <label for="bulk_transfer_mode">Transfer timing</label>
                    <select name="transfer_mode" id="bulk_transfer_mode" required>
                        <option value="next_month" @selected(old('transfer_mode', 'next_month') === 'next_month')>Scheduled · from {{ $nextMonthLabel }}</option>
                        <option value="immediate" @selected(old('transfer_mode') === 'immediate')>Immediate · move all history + current month</option>
                    </select>
                </div>
                <div class="tla-bulk-field">
                    <label for="bulk_assignment_notes">Reason / Notes (optional)</label>
                    <input type="text" name="notes" id="bulk_assignment_notes" maxlength="2000" placeholder="Reason for bulk assignment / transfer">
                </div>
                <button type="submit" class="tla-btn" id="bulkAssignmentSubmit">Assign Selected</button>
            </form>
            <div class="tla-selection-note">Use the checkboxes in the counsellor roster below. You can select unassigned counsellors or transfer several currently assigned counsellors together. The whole batch succeeds or rolls back as one transaction.</div>
        @endif
    </section>

    <section class="tla-card">
        <div class="tla-card-head">
            <h2>Active Counsellor Roster</h2>
            <p>Choose whether the new TL receives all recorded historical targets and achievements plus the complete current month, or starts from {{ \Carbon\Carbon::parse($nextMonthStart)->format('d F Y') }}.</p>
        </div>
        <form method="GET" action="{{ route('tl-assignments.index') }}" class="tla-toolbar">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search counsellor, email or team">
            <button type="submit" class="tla-btn">Search</button>
            <a href="{{ route('tl-assignments.index') }}" class="tla-btn" style="background:#edf3fa;color:#35516f">Reset</a>
        </form>
        <div class="tla-table-wrap">
            <table class="tla-table">
                <thead><tr><th><input type="checkbox" class="tla-row-check" id="selectAllTlaCounsellors" aria-label="Select all visible counsellors" title="Select all visible counsellors"></th><th>Counsellor</th><th>Team</th><th>Current TL · {{ $currentMonthLabel }}</th><th>Next-month TL · from {{ $nextMonthLabel }}</th><th>Assign / Transfer</th></tr></thead>
                <tbody>
                @forelse($rows as $row)
                    @php($counsellor = $row['counsellor'])
                    <tr>
                        <td><input type="checkbox" class="tla-row-check tla-counsellor-select" form="bulkAssignmentForm" name="counsellor_ids[]" value="{{ $counsellor->id }}" aria-label="Select {{ $counsellor->name }} for bulk assignment"></td>
                        <td><div class="tla-person">{{ $counsellor->name }}</div><div class="tla-sub">{{ $counsellor->email ?: 'No email recorded' }}</div></td>
                        <td>{{ $counsellor->team?->name ?? '—' }}</td>
                        <td>
                            @if($row['current']?->tl)
                                <span class="tla-chip">{{ $row['current']->tl->name }}</span>
                            @else
                                <span class="tla-chip tla-chip-none">Unassigned</span>
                            @endif
                        </td>
                        <td>
                            @if($row['next']?->tl)
                                <span class="tla-chip">{{ $row['next']->tl->name }}</span>
                            @else
                                <span class="tla-chip tla-chip-none">No change scheduled</span>
                            @endif
                        </td>
                        <td>
                            @if($activeTls->isEmpty())
                                <span class="tla-muted">Create an active Admin / TL account first.</span>
                            @else
                                <form method="POST" action="{{ route('tl-assignments.store') }}" class="tla-form">
                                    @csrf
                                    <input type="hidden" name="counsellor_id" value="{{ $counsellor->id }}">
                                    <input type="hidden" name="search" value="{{ $search }}">
                                    <select name="tl_user_id" required aria-label="New Admin / TL">
                                        <option value="">Select TL</option>
                                        @foreach($activeTls as $tl)
                                            <option value="{{ $tl->id }}" @selected((int) old('tl_user_id') === (int) $tl->id && (int) old('counsellor_id') === (int) $counsellor->id)>
                                                {{ $tl->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <select name="transfer_mode" required aria-label="Transfer timing">
                                        <option value="next_month" @selected(old('transfer_mode', 'next_month') === 'next_month')>From {{ $nextMonthLabel }}</option>
                                        <option value="immediate" @selected(old('transfer_mode') === 'immediate')>Immediate · move all history</option>
                                    </select>
                                    <input type="text" name="notes" maxlength="2000" placeholder="Optional note">
                                    <button type="submit" class="tla-btn" onclick="return this.form.elements['transfer_mode'].value !== 'immediate' || confirm('Immediate transfer reattributes this counsellor’s complete recorded target and achievement history, including previous months and the current month, to the selected TL. The outgoing TL will no longer receive those historical portfolio figures. Continue?');">Apply</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="tla-empty">No active counsellors match this search.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="tla-info">
            <strong>Scheduled:</strong> the current TL keeps all of {{ $currentMonthLabel }}; the replacement TL starts on {{ \Carbon\Carbon::parse($nextMonthStart)->format('d M Y') }}.
            <br><strong>Immediate:</strong> the receiving TL receives all recorded historical monthly targets and achievements, as well as the complete {{ $currentMonthLabel }} target and achievement attribution. Original application and target records remain unchanged; only TL portfolio attribution changes.
        </div>
    </section>

    <section class="tla-card">
        <div class="tla-card-head">
            <h2>Transfer an Entire TL Portfolio</h2>
            <p>Use this when a TL leaves the organisation. All active counsellors with current-month attribution or an upcoming assignment under that TL are processed in one transaction. Immediate mode reattributes all recorded history for counsellors moved immediately; upcoming-only assignments remain scheduled from next month.</p>
        </div>
        @if($sourceTls->isEmpty() || $activeTls->isEmpty())
            <div class="tla-empty">No transferable TL portfolio or active receiving TL is available.</div>
        @else
            <form method="POST" action="{{ route('tl-assignments.portfolio') }}" class="tla-bulk-grid">
                @csrf
                <input type="hidden" name="search" value="{{ $search }}">
                <div class="tla-bulk-field">
                    <label for="from_tl_user_id">Outgoing TL</label>
                    <select name="from_tl_user_id" id="from_tl_user_id" required>
                        <option value="">Select outgoing TL</option>
                        @foreach($sourceTls as $sourceTl)
                            <option value="{{ $sourceTl->id }}">{{ $sourceTl->name }}{{ $sourceTl->is_active ? '' : ' · Inactive' }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tla-bulk-field">
                    <label for="to_tl_user_id">Replacement TL</label>
                    <select name="to_tl_user_id" id="to_tl_user_id" required>
                        <option value="">Select replacement TL</option>
                        @foreach($activeTls as $tl)
                            <option value="{{ $tl->id }}">{{ $tl->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tla-bulk-field">
                    <label for="portfolio_transfer_mode">Transfer timing</label>
                    <select name="transfer_mode" id="portfolio_transfer_mode" required>
                        <option value="immediate">Immediate · move full history</option>
                        <option value="next_month">Scheduled · from {{ $nextMonthLabel }}</option>
                    </select>
                </div>
                <div class="tla-bulk-field">
                    <label for="portfolio_notes">Reason / Notes</label>
                    <input type="text" name="notes" id="portfolio_notes" maxlength="2000" placeholder="e.g. TL left the organisation">
                </div>
                <button type="submit" class="tla-btn" onclick="return confirm('Transfer the entire active counsellor portfolio from the outgoing TL to the replacement TL? The selected effective-date rule will apply to every counsellor.');">Transfer Portfolio</button>
            </form>
            <div class="tla-warn">
                Immediate portfolio handover reattributes all recorded historical targets and achievements for every counsellor moved immediately, including the complete current month. Upcoming-only assignments remain scheduled from the first day of next month so another TL's current-month attribution is not taken over accidentally. Scheduled portfolio transfer retains the existing next-month rule.
            </div>
        @endif
    </section>

    <section class="tla-card">
        <div class="tla-card-head"><h2>Assignment History</h2><p>Historical rows are retained; ended and cancelled assignments are not deleted. Immediate transfers record the reassignment reason in the history notes.</p></div>
        <div class="tla-table-wrap">
            <table class="tla-table" style="min-width:1050px">
                <thead><tr><th>Counsellor</th><th>Team</th><th>TL</th><th>Effective from</th><th>Effective to</th><th>Assigned by</th><th>Status</th><th>Notes / Reason</th></tr></thead>
                <tbody>
                @forelse($historyRows as $assignment)
                    <tr>
                        <td class="tla-person">{{ $assignment->counsellor?->name ?? 'Counsellor unavailable' }}</td>
                        <td>{{ $assignment->counsellor?->team?->name ?? '—' }}</td>
                        <td>{{ $assignment->tl?->name ?? 'TL account unavailable' }}</td>
                        <td>{{ \Carbon\Carbon::parse($assignment->effective_from)->format('d M Y') }}</td>
                        <td>{{ $assignment->effective_to ? \Carbon\Carbon::parse($assignment->effective_to)->format('d M Y') : '—' }}</td>
                        <td>{{ $assignment->assignedBy?->name ?? '—' }}</td>
                        <td>
                            @if($assignment->cancelled_at)
                                <span class="tla-history-status" style="color:#b45309">Cancelled</span>
                            @elseif($assignment->effective_to)
                                <span class="tla-history-status" style="color:#64748b">Ended</span>
                            @else
                                <span class="tla-history-status" style="color:#15803d">Open / Scheduled</span>
                            @endif
                        </td>
                        <td>{{ $assignment->notes ?: ($assignment->cancellation_reason ?: '—') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="tla-empty">No assignment history yet. New assignments will appear here.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAllTlaCounsellors');
        const individualChecks = Array.from(document.querySelectorAll('.tla-counsellor-select'));
        const bulkForm = document.getElementById('bulkAssignmentForm');
        const modeSelect = document.getElementById('bulk_transfer_mode');

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                individualChecks.forEach((checkbox) => { checkbox.checked = selectAll.checked; });
            });
        }

        individualChecks.forEach((checkbox) => {
            checkbox.addEventListener('change', function () {
                if (selectAll) {
                    selectAll.checked = individualChecks.length > 0 && individualChecks.every((item) => item.checked);
                }
            });
        });

        if (bulkForm) {
            bulkForm.addEventListener('submit', function (event) {
                const selectedCount = individualChecks.filter((checkbox) => checkbox.checked).length;
                if (selectedCount === 0) {
                    event.preventDefault();
                    alert('Select at least one counsellor from the roster below.');
                    return;
                }

                if (modeSelect && modeSelect.value === 'immediate') {
                    const confirmed = confirm(
                        'Immediate bulk assignment reattributes every selected counsellor’s recorded historical targets and achievements, including the current month, to the selected TL. The original target and application rows remain unchanged. Continue?'
                    );
                    if (!confirmed) event.preventDefault();
                }
            });
        }
    });
    </script>
</div>
@endsection
