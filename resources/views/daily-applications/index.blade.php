@extends('layouts.app')

@section('title', 'Total Applications')

@section('content')

<div class="daily-applications-page" data-unassigned-daily-base="{{ (int) $unassignedDailyTotal }}">

    {{-- Page Header --}}

    <div class="page-header daily-applications-header">

        <div>


            <h1>Total Applications</h1>

            <p>

                Record counsellor applications and separately track applications that are not assigned to any counsellor.

            </p>

        </div>

        <div class="daily-total-card">

            <span class="daily-total-label">Daily Applications Total</span>

            <strong id="dailyTotalValue">{{ number_format($dailyTotal) }}</strong>

            <span class="daily-total-date">

                {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}

            </span>

        </div>

    </div>

    {{-- Success Message --}}

    @if(session('success'))

        <div class="alert alert-success daily-alert">

            {{ session('success') }}

        </div>

    @endif

    {{-- Validation Errors --}}

    @if($errors->any())

        <div class="alert alert-danger daily-alert">

            <strong>Please fix the following:</strong>

            <ul class="daily-error-list">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- Filters --}}

    <div class="card daily-filter-card">

        <form

            method="GET"

            action="{{ route('daily-applications.index') }}"

            class="daily-filter-form"

        >

            <div class="daily-filter-field">

                <label for="application-date">Date</label>

                <input

                    id="application-date"

                    type="date"

                    name="date"

                    value="{{ $selectedDate }}"

                    required

                >

            </div>

            <div class="daily-filter-field">

                <label for="team-id">CC Team</label>

                <select

                    id="team-id"

                    name="team_id"

                >

                    <option value="">All Accessible Teams</option>

                    @foreach($teams as $team)

                        <option

                            value="{{ $team->id }}"

                            @selected($selectedTeamId === $team->id)

                        >

                            {{ $team->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="daily-filter-actions">

                <button type="submit" class="btn btn-primary">

                    Check Date

                </button>

            </div>

        </form>

    </div>

    {{-- Unassigned daily applications: deliberately separate from counsellor entries. --}}
    <section class="card daily-unassigned-card">
        <div class="daily-unassigned-heading">
            <div>
                <h2>Unassigned Applications</h2>
                <p>Enter daily applications received by a CC Team but not assigned to any counsellor.</p>
            </div>
            <div class="daily-unassigned-total">
                <span>Saved unassigned total</span>
                <strong id="unassignedDailySavedTotal">{{ number_format($unassignedDailyTotal) }}</strong>
            </div>
        </div>

        <form method="POST" action="{{ route('daily-applications.unassigned.store') }}" class="daily-unassigned-form">
            @csrf
            <input type="hidden" name="application_date" value="{{ $selectedDate }}">
            @if($selectedTeamId)
                <input type="hidden" name="team_id" value="{{ $selectedTeamId }}">
            @endif

            @php
                $unassignedEntryTeams = $selectedTeamId !== null
                    ? $teams->filter(fn ($team) => (int) $team->id === (int) $selectedTeamId)
                    : $teams;
            @endphp

            @if($unassignedEntryTeams->isEmpty())
                <p class="daily-unassigned-empty">No accessible CC Teams are available for unassigned entry.</p>
            @else
                <div class="daily-unassigned-grid">
                    @foreach($unassignedEntryTeams as $team)
                        @php
                            $savedUnassigned = $unassignedCounts->get($team->id);
                            $unassignedInputValue = old(
                                'unassigned_daily_counts.' . $team->id,
                                $savedUnassigned?->daily_applications
                            );
                        @endphp
                        <label class="daily-unassigned-field" for="unassigned-daily-{{ $team->id }}">
                            <span class="daily-unassigned-team">{{ $team->name }}</span>
                            <div class="daily-unassigned-input-wrap">
                                <input
                                    id="unassigned-daily-{{ $team->id }}"
                                    type="number"
                                    name="unassigned_daily_counts[{{ $team->id }}]"
                                    data-unassigned-team-id="{{ $team->id }}"
                                    data-saved-value="{{ (int) ($savedUnassigned?->daily_applications ?? 0) }}"
                                    min="0"
                                    step="1"
                                    inputmode="numeric"
                                    placeholder="0"
                                    value="{{ $unassignedInputValue }}"
                                >
                                <span
                                    class="daily-unassigned-save-status"
                                    data-unassigned-status="{{ $team->id }}"
                                    data-state="{{ $savedUnassigned ? 'saved' : 'empty' }}"
                                >{{ $savedUnassigned ? 'Saved' : 'Not entered' }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
                <div class="daily-unassigned-footer">
                    <div class="daily-unassigned-footer-note">
                        <span>Auto-saves after you stop typing. Use 0 to clear a saved count; blank fields remain unchanged.</span>
                        <span id="dailyUnassignedAutoSaveStatus" class="daily-unassigned-global-status" role="status" aria-live="polite">Auto-save ready</span>
                        <button type="button" id="retryUnassignedAutosaves" class="daily-unassigned-retry" hidden>Retry failed saves</button>
                    </div>
                    <button type="submit" class="btn btn-primary">Save All Unassigned</button>
                </div>
            @endif
        </form>
    </section>

    {{-- Entry Form --}}

    <div class="card daily-entry-card">

        <div class="daily-entry-header">

            <div>

                <h2>Application Entry</h2>

                <p>

                    {{ \Carbon\Carbon::parse($selectedDate)->format('l, d F Y') }}

                    @if($selectedTeamId)

                        @php

                            $selectedTeam = $teams->firstWhere('id', $selectedTeamId);

                        @endphp

                        @if($selectedTeam)

                            <span class="daily-team-label">

                                • {{ $selectedTeam->name }}

                            </span>

                        @endif

                    @endif

                </p>

            </div>

            <div class="daily-entry-info">

                {{ $counsellors->count() }}

                {{ \Illuminate\Support\Str::plural('Counsellor', $counsellors->count()) }}

            </div>

        </div>

        <div class="daily-search-toolbar">

            <div class="daily-search-box">

                <span class="daily-search-icon" aria-hidden="true">⌕</span>

                <input

                    type="search"

                    id="counsellorSearch"

                    placeholder="Search counsellor by name, email or agency..."

                    autocomplete="off"

                    aria-label="Search counsellors"

                >

                <span id="counsellorSearchCount" class="daily-search-count">

                    {{ $counsellors->count() }} shown

                </span>

            </div>

        </div>

        @if($counsellors->isEmpty())

            <div class="daily-empty-state">

                <div class="daily-empty-icon">

                    0

                </div>

                <h3>No counsellors found</h3>

                <p>

                    Select another team or check that active counsellors

                    are assigned to the selected team.

                </p>

            </div>

        @else

            <form

                method="POST"

                action="{{ route('daily-applications.store') }}"

                id="dailyApplicationForm"

            >

                @csrf

                <input

                    type="hidden"

                    name="application_date"

                    value="{{ $selectedDate }}"

                >

                @if($selectedTeamId)

                    <input

                        type="hidden"

                        name="team_id"

                        value="{{ $selectedTeamId }}"

                    >

                @endif

                <div class="daily-table-wrapper">

                    <table class="daily-applications-table">

                        <thead>

                            <tr>

                                <th style="width: 60px;">#</th>

                                <th>Counsellor</th>

                                <th>Agency</th>

                                <th class="daily-count-heading">

                                    Daily Applications

                                </th>

                                <th class="daily-count-heading incentive-count-heading">

                                    Incentive Applications

                                </th>

                                <th class="daily-status-heading">

                                    Status

                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($counsellors as $index => $counsellor)

                                @php

                                    $existing = $existingCounts->get(

                                        $counsellor->id

                                    );

                                    $currentCount = old(

                                        "counts.{$counsellor->id}",

                                        $existing?->application_count

                                    );

                                    $currentIncentiveCount = old(

                                        "incentive_counts.{$counsellor->id}",

                                        $existing?->incentive_application_count

                                    );

                                    $hasDailyEntry = (int) ($currentCount ?? 0) > 0;

                                    $hasIncentiveEntry = (int) ($currentIncentiveCount ?? 0) > 0;

                                @endphp

                                <tr class="daily-counsellor-row"

                                    data-search="{{ strtolower($counsellor->name . ' ' . ($counsellor->email ?? '') . ' ' . ($counsellor->agency_name ?? '')) }}">

                                    <td class="daily-index-cell">

                                        {{ $index + 1 }}

                                    </td>

                                    <td>

                                        <div class="daily-counsellor">

                                            <div class="daily-counsellor-avatar">

                                                {{ strtoupper(

                                                    substr($counsellor->name, 0, 1)

                                                ) }}

                                            </div>

                                            <div>

                                                <div class="daily-counsellor-name">

                                                    {{ $counsellor->name }}

                                                </div>

                                                @if($counsellor->email)

                                                    <div class="daily-counsellor-email">

                                                        {{ $counsellor->email }}

                                                    </div>

                                                @endif

                                            </div>

                                        </div>

                                    </td>

                                    <td>

                                        <span class="daily-agency-name">

                                            {{ $counsellor->agency_name ?: '—' }}

                                        </span>

                                    </td>

                                    <td class="daily-count-cell">

                                        <input

                                            type="number"

                                            name="counts[{{ $counsellor->id }}]"

                                            data-counsellor-id="{{ $counsellor->id }}"

                                            data-save-key="daily-{{ $counsellor->id }}"

                                            value="{{ $currentCount }}"

                                            min="0"

                                            step="1"

                                            inputmode="numeric"

                                            class="daily-count-input"

                                            placeholder="0"

                                        >

                                    </td>

                                    <td class="daily-count-cell incentive-count-cell">

                                        <input

                                            type="number"

                                            name="incentive_counts[{{ $counsellor->id }}]"

                                            data-counsellor-id="{{ $counsellor->id }}"

                                            data-save-key="incentive-{{ $counsellor->id }}"

                                            value="{{ $currentIncentiveCount }}"

                                            min="0"

                                            step="1"

                                            inputmode="numeric"

                                            class="daily-count-input incentive-count-input"

                                            placeholder="0"

                                            aria-label="Incentive applications for {{ $counsellor->name }}"

                                        >

                                    </td>

                                    <td class="daily-status-cell">

                                        <div class="daily-status-stack">

                                            <div class="daily-status-line">

                                                <span class="daily-status-label">Daily</span>

                                                <span

                                                    class="daily-status-badge {{ $hasDailyEntry ? 'saved' : 'empty' }}"

                                                    data-save-status="daily-{{ $counsellor->id }}"

                                                >{{ $hasDailyEntry ? 'Saved' : 'Not Entered' }}</span>

                                            </div>

                                            <div class="daily-status-line">

                                                <span class="daily-status-label">Incentive</span>

                                                <span

                                                    class="daily-status-badge {{ $hasIncentiveEntry ? 'saved' : 'empty' }}"

                                                    data-save-status="incentive-{{ $counsellor->id }}"

                                                >{{ $hasIncentiveEntry ? 'Saved' : 'Not Entered' }}</span>

                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <p class="incentive-entry-note">

                    Enter only incentive-eligible applications in the adjacent field. These counts are used only by Incentive Intelligence.

                </p>

                {{-- Bottom Save Bar --}}

                <div class="daily-save-bar">

                    <div class="daily-save-summary">

                        <div class="daily-save-total">

                            <span>Daily Applications Total</span>

                            <strong id="liveDailyTotal">{{ number_format($dailyTotal) }}</strong>

                        </div>

                    </div>

                    <div

    style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;"

>

    <span

        id="dailyAutoSaveStatus"

        role="status"

        aria-live="polite"

        style="font-size:12px;color:#64748b;font-weight:600;"

    >

        AutoSave ready

    </span>

    <button

        id="retryFailedAutosaves"

        type="button"

        hidden

        style="

            padding:8px 12px;

            border:1px solid #fecaca;

            border-radius:7px;

            background:#fef2f2;

            color:#991b1b;

            font-weight:700;

            cursor:pointer;

        "

    >

        Retry failed saves

    </button>

</div>

                    <button

                        type="submit"

                        class="btn btn-primary daily-save-button"

                    >

                        Save All Counts

                    </button>

                </div>

            </form>

        @endif

    </div>

    {{-- Simple Instruction --}}

    <div class="daily-help-card">

        <div class="daily-help-icon">

            i

        </div>

        <div>

            <strong>How MIS should use this</strong>

            <p>

                Enter each counsellor's daily and incentive-eligible applications as before. Record unassigned daily applications separately above; they count toward actual team and MIS application totals but never toward individual counsellor, TL or incentive achievement.

            </p>

        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('counsellorSearch');

    const searchCount = document.getElementById('counsellorSearchCount');

    const counsellorRows = Array.from(document.querySelectorAll('.daily-counsellor-row'));



    if (searchInput) {

        searchInput.addEventListener('input', function () {

            const query = this.value.trim().toLocaleLowerCase();

            let visible = 0;



            counsellorRows.forEach(function (row) {

                const matches = (row.dataset.search || '').includes(query);

                row.hidden = !matches;

                if (matches) visible++;

            });



            if (searchCount) {

                searchCount.textContent = visible + ' of ' + counsellorRows.length + ' shown';

            }

        });

    }



    const form = document.getElementById('dailyApplicationForm');

    const dailyInputs = Array.from(

        document.querySelectorAll('.daily-count-input:not(.incentive-count-input)')

    );

    const incentiveInputs = Array.from(

        document.querySelectorAll('.incentive-count-input')

    );

    const allInputs = dailyInputs.concat(incentiveInputs);

    const liveDailyTotal = document.getElementById('liveDailyTotal');

    const topDailyTotal = document.getElementById('dailyTotalValue');
    let unassignedDailyBase = Number(
        document.querySelector('.daily-applications-page')?.dataset.unassignedDailyBase || 0
    );

    const globalStatus = document.getElementById('dailyAutoSaveStatus');

    const retryButton = document.getElementById('retryFailedAutosaves');



    if (!form || allInputs.length === 0) {

        return;

    }



    // The key includes the field name, so the two counts for one counsellor

    // can be queued, saved and retried independently.

    const pendingInputs = new Map();

    const failedInputs = new Map();

    let debounceTimer = null;

    let isFlushing = false;

    let flushingPromise = null;

    let allowManualSubmit = false;



    function setGlobalStatus(message, state) {

        if (!globalStatus) return;



        globalStatus.textContent = message;

        const colors = {

            neutral: '#64748b',

            pending: '#92400e',

            saving: '#1d4ed8',

            saved: '#166534',

            failed: '#b91c1c'

        };

        globalStatus.style.color = colors[state] || colors.neutral;

    }



    function setRowStatus(input, state, label) {

        const saveKey = input.dataset.saveKey;

        if (!saveKey) return;



        const badge = form.querySelector(

            '.daily-status-badge[data-save-status="' + saveKey + '"]'

        );

        if (!badge) return;



        badge.textContent = label;

        badge.dataset.state = state;



        const styles = {

            saved: {

                backgroundColor: '#dcfce7',

                color: '#166534',

                borderColor: '#bbf7d0'

            },

            empty: {

                backgroundColor: '#f1f5f9',

                color: '#64748b',

                borderColor: '#e2e8f0'

            },

            pending: {

                backgroundColor: '#fef3c7',

                color: '#92400e',

                borderColor: '#fde68a'

            },

            saving: {

                backgroundColor: '#dbeafe',

                color: '#1d4ed8',

                borderColor: '#bfdbfe'

            },

            failed: {

                backgroundColor: '#fee2e2',

                color: '#991b1b',

                borderColor: '#fecaca'

            }

        };



        Object.assign(badge.style, styles[state] || styles.pending);

    }



    function updateRetryButton() {

        if (!retryButton) return;



        retryButton.hidden = failedInputs.size === 0;

        retryButton.textContent = failedInputs.size > 0

            ? 'Retry failed saves (' + failedInputs.size + ')'

            : 'Retry failed saves';

    }



    function sumInputs(inputs) {

        return inputs.reduce(function (total, input) {

            const value = input.value.trim();

            if (value === '') return total;



            const number = Number(value);

            return Number.isInteger(number) && number >= 0 ? total + number : total;

        }, 0);

    }



    function updateTotals() {

        const dailyTotal = sumInputs(dailyInputs) + unassignedDailyBase;

        const dailyFormatted = dailyTotal.toLocaleString('en-IN');



        if (liveDailyTotal) liveDailyTotal.textContent = dailyFormatted;

        if (topDailyTotal) topDailyTotal.textContent = dailyFormatted;

    }

    // The independent unassigned autosave uses this hook after the server
    // confirms a write, so counsellor-entry edits keep the combined total in sync.
    window.updateUnassignedDailyBase = function (value) {
        unassignedDailyBase = Math.max(0, Number(value) || 0);
        updateTotals();
    };



    async function saveOne(input, valueToSave) {

        const counsellorId = input.dataset.counsellorId;

        const isIncentive = input.classList.contains('incentive-count-input');

        const fieldName = isIncentive ? 'incentive_counts' : 'counts';

        const csrfToken = form.querySelector('input[name="_token"]');

        const dateInput = form.querySelector('input[name="application_date"]');

        const teamInput = form.querySelector('input[name="team_id"]');



        if (!csrfToken || !dateInput || !counsellorId) {

            throw new Error('Required save information is missing.');

        }



        const payload = new URLSearchParams();

        payload.set('_token', csrfToken.value);

        payload.set('application_date', dateInput.value);

        if (teamInput) payload.set('team_id', teamInput.value);



        // Submit only the changed field. The controller leaves the other

        // count untouched and stores an empty value as numeric zero.

        payload.set(fieldName + '[' + counsellorId + ']', valueToSave);



        const response = await fetch(form.action, {

            method: 'POST',

            credentials: 'same-origin',

            cache: 'no-store',

            headers: {

                'Accept': 'application/json',

                'X-Requested-With': 'XMLHttpRequest',

                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'

            },

            body: payload.toString()

        });



        let data = null;

        try {

            data = await response.json();

        } catch (error) {

            // A non-JSON response is treated as an unsuccessful save.

        }



        if (!response.ok || !data || data.success !== true) {

            throw new Error(

                data && data.message ? data.message : 'The server could not confirm this save.'

            );

        }



        return data;

    }



    async function flushPending() {

        if (isFlushing) return flushingPromise;

        if (pendingInputs.size === 0) return;



        isFlushing = true;

        flushingPromise = (async function () {

            while (pendingInputs.size > 0) {

                const entry = pendingInputs.entries().next().value;

                const saveKey = entry[0];

                const input = entry[1];

                pendingInputs.delete(saveKey);



                const valueToSave = input.value.trim();

                const counsellorName = input.closest('tr')

                    ?.querySelector('.daily-counsellor-name')

                    ?.textContent.trim() || 'counsellor';

                const fieldLabel = input.classList.contains('incentive-count-input')

                    ? 'incentive applications'

                    : 'daily applications';



                setRowStatus(input, 'saving', 'Saving…');

                setGlobalStatus('Saving ' + fieldLabel + ' for ' + counsellorName + '…', 'saving');



                try {

                    await saveOne(input, valueToSave);



                    if (pendingInputs.has(saveKey)) {

                        setRowStatus(input, 'pending', 'Unsaved');

                    } else {

                        failedInputs.delete(saveKey);

                        const isEntered = valueToSave !== '' && Number(valueToSave) > 0;

                        setRowStatus(input, isEntered ? 'saved' : 'empty', isEntered ? 'Saved' : 'Not Entered');

                    }

                } catch (error) {

                    console.error('AutoSave failed for ' + saveKey + ':', error);



                    if (pendingInputs.has(saveKey)) {

                        setRowStatus(input, 'pending', 'Unsaved');

                    } else {

                        failedInputs.set(saveKey, input);

                        setRowStatus(input, 'failed', 'Save failed');

                    }

                }



                updateRetryButton();

            }



            if (failedInputs.size > 0) {

                setGlobalStatus(

                    failedInputs.size + ' save(s) failed. Retry or use Save All Counts.',

                    'failed'

                );

            } else {

                setGlobalStatus('All changes saved', 'saved');

            }

        })();



        try {

            await flushingPromise;

        } finally {

            isFlushing = false;

            flushingPromise = null;

            if (pendingInputs.size > 0) {

                void flushPending();

            }

        }

    }



    function scheduleAutosave(input) {

        const saveKey = input.dataset.saveKey;

        if (!saveKey) return;



        if (!input.checkValidity()) {

            setRowStatus(input, 'failed', 'Check value');

            setGlobalStatus('Enter a whole number of zero or greater.', 'failed');

            return;

        }



        failedInputs.delete(saveKey);

        pendingInputs.set(saveKey, input);

        setRowStatus(input, 'pending', 'Unsaved');

        setGlobalStatus('Unsaved changes — saving shortly…', 'pending');

        updateRetryButton();



        if (debounceTimer) clearTimeout(debounceTimer);

        debounceTimer = setTimeout(function () {

            debounceTimer = null;

            void flushPending();

        }, 700);

    }



    allInputs.forEach(function (input) {

        input.addEventListener('input', function () {

            updateTotals();

            scheduleAutosave(input);

        });



        input.addEventListener('blur', function () {

            const saveKey = input.dataset.saveKey;

            if (saveKey && pendingInputs.has(saveKey)) {

                if (debounceTimer) {

                    clearTimeout(debounceTimer);

                    debounceTimer = null;

                }

                void flushPending();

            }

        });

    });



    if (retryButton) {

        retryButton.addEventListener('click', function () {

            failedInputs.forEach(function (input, saveKey) {

                pendingInputs.set(saveKey, input);

                setRowStatus(input, 'pending', 'Retrying…');

            });

            failedInputs.clear();

            updateRetryButton();



            if (debounceTimer) {

                clearTimeout(debounceTimer);

                debounceTimer = null;

            }



            setGlobalStatus('Retrying failed saves…', 'saving');

            void flushPending();

        });

    }



    // Keep the all-fields form submission as a manual fallback. It waits for

    // pending autosaves and submits both arrays together.

    form.addEventListener('submit', async function (event) {

        if (allowManualSubmit) return;



        event.preventDefault();

        if (debounceTimer) {

            clearTimeout(debounceTimer);

            debounceTimer = null;

        }



        await flushPending();

        allowManualSubmit = true;

        form.submit();

    });



    updateTotals();

    updateRetryButton();

    setGlobalStatus('AutoSave ready', 'neutral');

});

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const form = document.querySelector('.daily-unassigned-form');
    if (!form) return;

    const page = document.querySelector('.daily-applications-page');
    const inputs = Array.from(form.querySelectorAll('[data-unassigned-team-id]'));
    const statusLine = document.getElementById('dailyUnassignedAutoSaveStatus');
    const retryButton = document.getElementById('retryUnassignedAutosaves');
    const savedTotalElement = document.getElementById('unassignedDailySavedTotal');
    const dateInput = form.querySelector('input[name="application_date"]');
    const teamInput = form.querySelector('input[name="team_id"]');
    const csrfInput = form.querySelector('input[name="_token"]');

    if (!inputs.length || !dateInput || !csrfInput) return;

    let savedAggregate = Math.max(0, Number(page?.dataset.unassignedDailyBase || 0));
    let manualSubmitAllowed = false;
    const states = new Map();

    function setGlobalStatus(message, state) {
        if (!statusLine) return;
        statusLine.textContent = message;
        const colors = {
            neutral: '#64748b', pending: '#92400e', saving: '#1d4ed8',
            saved: '#166534', failed: '#b91c1c'
        };
        statusLine.style.color = colors[state] || colors.neutral;
    }

    function setInputStatus(input, state, label) {
        const teamId = input.dataset.unassignedTeamId;
        const badge = form.querySelector('[data-unassigned-status="' + teamId + '"]');
        if (!badge) return;
        badge.textContent = label;
        badge.dataset.state = state;
        const styles = {
            saved: { color: '#166534', background: '#dcfce7', borderColor: '#bbf7d0' },
            empty: { color: '#64748b', background: '#f1f5f9', borderColor: '#e2e8f0' },
            pending: { color: '#92400e', background: '#fef3c7', borderColor: '#fde68a' },
            saving: { color: '#1d4ed8', background: '#dbeafe', borderColor: '#bfdbfe' },
            failed: { color: '#991b1b', background: '#fee2e2', borderColor: '#fecaca' }
        };
        Object.assign(badge.style, styles[state] || styles.empty);
    }

    function updateTotals() {
        if (savedTotalElement) {
            savedTotalElement.textContent = savedAggregate.toLocaleString('en-IN');
        }
        if (page) page.dataset.unassignedDailyBase = String(savedAggregate);
        if (typeof window.updateUnassignedDailyBase === 'function') {
            window.updateUnassignedDailyBase(savedAggregate);
            return;
        }
        const assignedInputs = Array.from(document.querySelectorAll(
            '.daily-count-input:not(.incentive-count-input)'
        ));
        const assignedTotal = assignedInputs.reduce(function (sum, input) {
            const value = input.value.trim();
            const number = Number(value);
            return value !== '' && Number.isInteger(number) && number >= 0 ? sum + number : sum;
        }, 0);
        const combined = (assignedTotal + savedAggregate).toLocaleString('en-IN');
        const top = document.getElementById('dailyTotalValue');
        const live = document.getElementById('liveDailyTotal');
        if (top) top.textContent = combined;
        if (live) live.textContent = combined;
    }

    function updateRetryButton() {
        const failed = inputs.filter(input => states.get(input)?.failed);
        if (!retryButton) return;
        retryButton.hidden = failed.length === 0;
        retryButton.textContent = failed.length
            ? 'Retry failed saves (' + failed.length + ')'
            : 'Retry failed saves';
    }

    async function sendSave(input, value) {
        const payload = new URLSearchParams();
        payload.set('_token', csrfInput.value);
        payload.set('application_date', dateInput.value);
        if (teamInput) payload.set('team_id', teamInput.value);
        payload.set('unassigned_daily_counts[' + input.dataset.unassignedTeamId + ']', value);

        const response = await fetch(form.action, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
            },
            body: payload.toString()
        });

        let data = null;
        try { data = await response.json(); } catch (error) { /* handled below */ }
        if (!response.ok || !data || data.success !== true) {
            const validationMessage = data?.message
                || (data?.errors ? Object.values(data.errors).flat()[0] : null);
            throw new Error(validationMessage || 'The server could not confirm this save.');
        }
        return data;
    }

    async function runSave(input) {
        const state = states.get(input);
        if (!state) return;
        if (state.timer) {
            clearTimeout(state.timer);
            state.timer = null;
        }
        if (state.running) {
            state.needsAnother = true;
            return state.promise;
        }

        state.running = true;
        state.promise = (async function () {
            do {
                state.needsAnother = false;
                const value = input.value.trim();

                if (value === '') {
                    state.failed = false;
                    setInputStatus(input, 'empty', state.savedValue > 0
                        ? 'Use 0 to clear' : 'Not entered');
                    break;
                }
                if (!input.checkValidity() || !/^\d+$/.test(value)) {
                    state.failed = true;
                    setInputStatus(input, 'failed', 'Check value');
                    setGlobalStatus('Enter a whole number of zero or greater.', 'failed');
                    break;
                }

                const valueToSave = Number(value);
                setInputStatus(input, 'saving', 'Saving…');
                setGlobalStatus('Saving ' + (input.closest('label')?.querySelector('.daily-unassigned-team')?.textContent.trim() || 'team') + '…', 'saving');

                try {
                    await sendSave(input, String(valueToSave));
                    const difference = valueToSave - state.savedValue;
                    state.savedValue = valueToSave;
                    input.dataset.savedValue = String(valueToSave);
                    savedAggregate = Math.max(0, savedAggregate + difference);
                    state.failed = false;
                    updateTotals();

                    if (input.value.trim() !== String(valueToSave)) {
                        state.needsAnother = true;
                    } else {
                        setInputStatus(input, 'saved', 'Saved');
                    }
                } catch (error) {
                    console.error('Unassigned application auto-save failed for team ' + input.dataset.unassignedTeamId + ':', error);
                    state.failed = true;
                    setInputStatus(input, 'failed', 'Save failed');
                    setGlobalStatus(error.message || 'A save failed. Please retry.', 'failed');
                    if (state.needsAnother) {
                        state.failed = false;
                    }
                }
            } while (state.needsAnother && !state.failed);
        })();

        try {
            await state.promise;
        } finally {
            state.running = false;
            state.promise = null;
            updateRetryButton();
            if (inputs.every(input => !states.get(input)?.failed && !states.get(input)?.timer && !states.get(input)?.running)) {
                setGlobalStatus('All unassigned changes saved', 'saved');
            }
        }
    }

    function scheduleSave(input, immediate) {
        const state = states.get(input);
        if (!state) return;
        if (state.timer) clearTimeout(state.timer);
        state.failed = false;

        if (input.value.trim() === '') {
            setInputStatus(input, 'empty', state.savedValue > 0 ? 'Use 0 to clear' : 'Not entered');
            setGlobalStatus('Blank fields stay unchanged. Enter 0 to clear a saved count.', 'neutral');
            updateRetryButton();
            return;
        }
        if (!input.checkValidity() || !/^\d+$/.test(input.value.trim())) {
            state.failed = true;
            setInputStatus(input, 'failed', 'Check value');
            setGlobalStatus('Enter a whole number of zero or greater.', 'failed');
            updateRetryButton();
            return;
        }

        setInputStatus(input, 'pending', 'Unsaved');
        setGlobalStatus('Unassigned changes will save automatically…', 'pending');
        updateRetryButton();

        if (immediate) {
            void runSave(input);
        } else {
            state.timer = setTimeout(function () {
                state.timer = null;
                void runSave(input);
            }, 700);
        }
    }

    inputs.forEach(function (input) {
        const initialSaved = Math.max(0, Number(input.dataset.savedValue || 0));
        states.set(input, {
            savedValue: initialSaved,
            timer: null,
            running: false,
            promise: null,
            needsAnother: false,
            failed: false
        });
        input.addEventListener('input', function () { scheduleSave(input, false); });
        input.addEventListener('blur', function () { scheduleSave(input, true); });
    });

    if (retryButton) {
        retryButton.addEventListener('click', function () {
            inputs.forEach(function (input) {
                if (states.get(input)?.failed) scheduleSave(input, true);
            });
            setGlobalStatus('Retrying failed unassigned saves…', 'saving');
        });
    }

    // Preserve Save All as a manual fallback. The form itself writes every
    // non-blank field, so only wait for requests already in flight; do not
    // send every field through AJAX and then submit it a second time.
    form.addEventListener('submit', async function (event) {
        if (manualSubmitAllowed) return;
        event.preventDefault();
        const waits = inputs.map(function (input) {
            const state = states.get(input);
            if (!state) return Promise.resolve();
            if (state.timer) clearTimeout(state.timer);
            state.timer = null;
            return state.running && state.promise ? state.promise : Promise.resolve();
        });
        await Promise.all(waits);
        manualSubmitAllowed = true;
        form.submit();
    });

    setGlobalStatus('Auto-save ready', 'neutral');
});
</script>

@push('head')

<style>

.daily-applications-page {

    --daily-blue-900: #17345f;

    --daily-blue-800: #204b82;

    --daily-border: #dce6f5;

}

.daily-applications-page .daily-applications-header {

    padding: 28px 30px;

    border: 1px solid #d9e6f8;

    border-radius: 18px;

    background: linear-gradient(112deg, #17345f 0%, #214d83 58%, #2d5f9d 100%);

    color: #fff;

    box-shadow: 0 12px 28px rgba(23, 52, 95, .12);

}

.daily-applications-page .daily-applications-header .page-eyebrow {

    color: #c8dcff;

    letter-spacing: .13em;

    font-weight: 800;

}

.daily-applications-page .daily-applications-header h1,

.daily-applications-page .daily-applications-header p {

    color: #fff;

}

.daily-applications-page .daily-total-card {

    min-width: 190px;

    padding: 17px 20px;

    border: 1px solid rgba(255,255,255,.22);

    border-radius: 15px;

    background: rgba(255,255,255,.12);

    color: #fff;

    backdrop-filter: blur(8px);

}

.daily-applications-page .daily-total-card strong,

.daily-applications-page .daily-total-label,

.daily-applications-page .daily-total-date {

    color: #fff;

}

.daily-applications-page .daily-filter-card,

.daily-applications-page .daily-entry-card,

.daily-applications-page .daily-help-card {

    border: 1px solid var(--daily-border);

    border-radius: 16px;

    box-shadow: 0 8px 22px rgba(25, 55, 95, .045);

}

.daily-applications-page .daily-entry-header {

    padding: 22px 24px;

    border-bottom: 1px solid #e7eef8;

    background: linear-gradient(180deg, #fff 0%, #f8fbff 100%);

}

.daily-applications-page .daily-entry-header h2 {

    color: var(--daily-blue-900);

    font-size: 21px;

    font-weight: 800;

}

.daily-applications-page .daily-entry-info {

    padding: 8px 13px;

    border: 1px solid #d8e6ff;

    border-radius: 999px;

    background: #f5f8ff;

    color: var(--daily-blue-800);

    font-weight: 700;

}

.daily-applications-page .daily-table-wrapper {

    width: 100%;

    overflow-x: hidden;

}

.daily-applications-page .daily-applications-table {

    width: 100%;

    table-layout: fixed;

    border-collapse: separate;

    border-spacing: 0;

}

.daily-applications-page .daily-applications-table th:nth-child(1),

.daily-applications-page .daily-applications-table td:nth-child(1) { width: 4%; }

.daily-applications-page .daily-applications-table th:nth-child(2),

.daily-applications-page .daily-applications-table td:nth-child(2) { width: 28%; }

.daily-applications-page .daily-applications-table th:nth-child(3),

.daily-applications-page .daily-applications-table td:nth-child(3) { width: 14%; }

.daily-applications-page .daily-applications-table th:nth-child(4),

.daily-applications-page .daily-applications-table td:nth-child(4),

.daily-applications-page .daily-applications-table th:nth-child(5),

.daily-applications-page .daily-applications-table td:nth-child(5) { width: 19%; }

.daily-applications-page .daily-applications-table th:nth-child(6),

.daily-applications-page .daily-applications-table td:nth-child(6) { width: 16%; }

.daily-applications-page .daily-applications-table thead th,

.daily-applications-page .daily-applications-table tbody td {

    padding-left: 9px;

    padding-right: 9px;

    overflow-wrap: anywhere;

}

.daily-applications-page .daily-count-input {

    width: min(100%, 100px);

    min-width: 0;

}

.daily-applications-page .daily-applications-table thead th {

    padding: 14px 18px;

    background: #f3f7fd;

    color: #607895;

    font-size: 11px;

    font-weight: 800;

    letter-spacing: .09em;

    text-transform: uppercase;

    white-space: nowrap;

    border-bottom: 1px solid #e1eaf6;

}

.daily-applications-page .daily-applications-table tbody td {

    padding: 13px 18px;

    border-bottom: 1px solid #edf1f7;

    background: #fff;

    vertical-align: middle;

}

.daily-applications-page .daily-applications-table tbody tr:hover td { background: #f8fbff; }

.daily-applications-page .daily-counsellor-avatar {

    display: grid;

    place-items: center;

    width: 42px;

    height: 42px;

    flex: 0 0 42px;

    border: 1px solid #d7e6ff;

    border-radius: 12px;

    background: #edf4ff;

    color: #245bb3;

    font-weight: 800;

}

.daily-applications-page .daily-counsellor-name {

    color: #172f50;

    font-size: 14px;

    font-weight: 750;

}

.daily-applications-page .daily-counsellor-email,

.daily-applications-page .daily-agency-name {

    color: #7186a2;

    font-size: 12px;

}

.daily-applications-page .daily-count-input {

    width: 112px;

    min-height: 42px;

    border: 1px solid #d9e4f2;

    border-radius: 10px;

    background: #fff;

    color: #17345f;

    text-align: center;

    font-size: 14px;

    font-weight: 750;

    transition: border-color .18s ease, box-shadow .18s ease;

}

.daily-applications-page .daily-count-input:focus {

    outline: none;

    border-color: #4d86e8;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);

}

.daily-applications-page .incentive-count-input {

    background: #f8fbff;

    border-color: #cbdcf5;

}

.daily-applications-page .daily-save-bar {

    padding: 16px 22px;

    border-top: 1px solid #e4edf8;

    background: #f8fbff;

}

.daily-applications-page .daily-save-button {

    border-radius: 10px;

    background: linear-gradient(110deg, #2563eb, #1e4f9b);

    box-shadow: 0 7px 16px rgba(37, 99, 235, .18);

}

.daily-applications-page .incentive-entry-note {

    margin: 12px 22px 0;

    color: #6d83a0;

    font-size: 12px;

}

.daily-applications-page .daily-help-card { background: #f8fbff; }

 .daily-applications-page .daily-search-toolbar {

    padding: 13px 20px;

    border-bottom: 1px solid #e7eef8;

    background: #fff;

}

.daily-applications-page .daily-search-box {

    display: flex;

    align-items: center;

    gap: 10px;

    max-width: 520px;

    min-height: 42px;

    padding: 0 12px;

    border: 1px solid #dce6f5;

    border-radius: 10px;

    background: #f9fbff;

}

.daily-applications-page .daily-search-icon {

    color: #52719a;

    font-size: 21px;

    line-height: 1;

}

.daily-applications-page .daily-search-box input {

    flex: 1;

    min-width: 0;

    border: 0;

    outline: 0;

    background: transparent;

    color: #17345f;

    font-size: 13px;

}

.daily-applications-page .daily-search-count {

    flex: 0 0 auto;

    color: #7186a2;

    font-size: 11px;

    white-space: nowrap;

}

.daily-applications-page .daily-counsellor {

    min-width: 0;

    gap: 8px;

}

.daily-applications-page .daily-counsellor-name,

.daily-applications-page .daily-counsellor-email,

.daily-applications-page .daily-agency-name {

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

}

.daily-applications-page .daily-counsellor-avatar {

    width: 34px;

    height: 34px;

    flex-basis: 34px;

}

.daily-applications-page .daily-applications-table thead th {

    white-space: normal;

    line-height: 1.35;

}

.daily-applications-page .daily-applications-table tbody tr[hidden] {

    display: none !important;

}

@media (max-width: 760px) {

    .daily-applications-page .daily-applications-header {

        padding: 22px 18px;

        align-items: flex-start;

        flex-direction: column;

    }

    .daily-applications-page .daily-total-card { width: 100%; }

    .daily-applications-page .daily-applications-table { min-width: 0; }

    .daily-applications-page .daily-applications-table thead th { font-size: 9px; }

    .daily-applications-page .daily-applications-table tbody td { padding: 9px 5px; }

    .daily-applications-page .daily-counsellor-email { display: none; }

    .daily-applications-page .daily-counsellor-name { font-size: 12px; }

    .daily-applications-page .daily-count-input { font-size: 12px; min-height: 36px; }

}

/* Compact dashboard-matched header — visual-only override */

.daily-applications-page .daily-applications-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 16px;

    min-height: 0;

    padding: 17px 22px;

    margin-bottom: 18px;

    border-radius: 15px;

    box-shadow: 0 8px 20px rgba(23, 52, 95, .10);

}

.daily-applications-page .daily-applications-header .page-eyebrow {

    margin-bottom: 5px;

    font-size: 10px;

}

.daily-applications-page .daily-applications-header h1 {

    margin: 0;

    color: #fff;

    font-size: clamp(24px, 2.2vw, 30px);

    line-height: 1.15;

    font-weight: 800;

    letter-spacing: -.035em;

}

.daily-applications-page .daily-applications-header p {

    margin: 5px 0 0;

    color: #fff;

    font-size: 12px;

    line-height: 1.5;

}

.daily-applications-page .daily-total-card {

    min-width: 172px;

    padding: 11px 14px;

    border-radius: 12px;

}

.daily-applications-page .daily-total-label {

    display: block;

    font-size: 9px;

    font-weight: 800;

    letter-spacing: .07em;

    text-transform: uppercase;

}

.daily-applications-page .daily-total-card strong {

    display: block;

    margin-top: 4px;

    font-size: 24px;

    line-height: 1.1;

}

.daily-applications-page .daily-total-date {

    display: block;

    margin-top: 4px;

    font-size: 10px;

}

@media (max-width: 760px) {

    .daily-applications-page .daily-applications-header {

        align-items: stretch;

        flex-direction: column;

        gap: 12px;

        padding: 16px;

    }

    .daily-applications-page .daily-total-card {

        width: 100%;

        min-width: 0;

    }

}





/* Separate live totals and per-field save states. */

.daily-applications-page .daily-save-summary {

    display: flex;

    align-items: center;

    gap: 24px;

    flex-wrap: wrap;

}

.daily-applications-page .daily-save-total {

    display: flex;

    flex-direction: column;

    gap: 4px;

}

.daily-applications-page .daily-save-total span {

    color: #7186a2;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: .04em;

    text-transform: uppercase;

}

.daily-applications-page .daily-save-total strong {

    color: #17345f;

    font-size: 21px;

    font-weight: 800;

    font-variant-numeric: tabular-nums;

}

.daily-applications-page .daily-status-stack {

    display: flex;

    flex-direction: column;

    gap: 6px;

    min-width: 112px;

}

.daily-applications-page .daily-status-line {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 7px;

}

.daily-applications-page .daily-status-label {

    color: #7186a2;

    font-size: 9px;

    font-weight: 700;

}

.daily-applications-page .daily-status-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 76px;

    padding: 4px 7px;

    border: 1px solid transparent;

    border-radius: 999px;

    font-size: 9px;

    font-weight: 700;

    white-space: nowrap;

}

.daily-applications-page .daily-status-badge.saved {

    background: #dcfce7;

    color: #166534;

    border-color: #bbf7d0;

}

.daily-applications-page .daily-status-badge.empty {

    background: #f1f5f9;

    color: #64748b;

    border-color: #e2e8f0;

}

@media (max-width: 760px) {

    .daily-applications-page .daily-save-summary {

        width: 100%;

        justify-content: space-between;

        gap: 12px;

    }

    .daily-applications-page .daily-save-total strong {

        font-size: 18px;

    }

}




/* Separate unassigned application entry; visually consistent with the daily-entry card. */
.daily-applications-page .daily-unassigned-card {
    margin: 14px 0 18px;
    padding: 18px 20px;
    border: 1px solid #dce6f5;
    border-radius: 14px;
    background: linear-gradient(115deg, #ffffff 0%, #f8fbff 100%);
}
.daily-applications-page .daily-unassigned-heading,
.daily-applications-page .daily-unassigned-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}
.daily-applications-page .daily-unassigned-heading h2 {
    margin: 0;
    color: #17345f;
    font-size: 15px;
}
.daily-applications-page .daily-unassigned-heading p {
    margin: 5px 0 0;
    color: #718096;
    font-size: 11px;
    line-height: 1.45;
}
.daily-applications-page .daily-unassigned-total {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    white-space: nowrap;
    color: #64748b;
    font-size: 10px;
}
.daily-applications-page .daily-unassigned-total strong {
    margin-top: 3px;
    color: #17345f;
    font-size: 20px;
    font-variant-numeric: tabular-nums;
}
.daily-applications-page .daily-unassigned-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 10px;
    margin-top: 15px;
}
.daily-applications-page .daily-unassigned-field {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    min-width: 0;
    padding: 9px 11px;
    border: 1px solid #e2eaf4;
    border-radius: 10px;
    background: #ffffff;
}
.daily-applications-page .daily-unassigned-team {
    overflow: hidden;
    color: #38516f;
    font-size: 11px;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.daily-applications-page .daily-unassigned-field input {
    width: 78px;
    min-height: 36px;
    flex: 0 0 78px;
    padding: 5px 8px;
    border: 1px solid #d7e2f0;
    border-radius: 8px;
    background: #fbfdff;
    color: #17345f;
    font: inherit;
    font-size: 12px;
    text-align: center;
}
.daily-applications-page .daily-unassigned-field input:focus {
    outline: none;
    border-color: #5794f5;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}
.daily-applications-page .daily-unassigned-footer {
    margin-top: 13px;
}
.daily-applications-page .daily-unassigned-footer > span,
.daily-applications-page .daily-unassigned-empty {
    color: #8494a8;
    font-size: 10px;
    line-height: 1.5;
}
.daily-applications-page .daily-unassigned-empty {
    margin: 12px 0 0;
}
@media (max-width: 650px) {
    .daily-applications-page .daily-unassigned-heading,
    .daily-applications-page .daily-unassigned-footer {
        align-items: flex-start;
        flex-direction: column;
    }
    .daily-applications-page .daily-unassigned-total { align-items: flex-start; }
    .daily-applications-page .daily-unassigned-footer .btn { width: 100%; }
}

/* Per-team unassigned auto-save feedback. */
.daily-applications-page .daily-unassigned-input-wrap {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 5px;
    flex: 0 0 92px;
    width: 92px;
}
.daily-applications-page .daily-unassigned-input-wrap input {
    width: 100%;
    flex: 0 0 auto;
}
.daily-applications-page .daily-unassigned-save-status {
    display: inline-flex;
    justify-content: center;
    padding: 3px 5px;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 8px;
    line-height: 1.2;
    white-space: nowrap;
}
.daily-applications-page .daily-unassigned-footer-note {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}
.daily-applications-page .daily-unassigned-global-status {
    color: #64748b;
    font-size: 9px;
}
.daily-applications-page .daily-unassigned-retry {
    align-self: flex-start;
    padding: 4px 8px;
    border: 1px solid #fecaca;
    border-radius: 7px;
    background: #fff7f7;
    color: #991b1b;
    font-size: 9px;
    cursor: pointer;
}
.daily-applications-page .daily-unassigned-retry[hidden] { display: none !important; }

/* Use regular-weight typography throughout the Daily Applications page. */
.daily-applications-page,
.daily-applications-page * {
    font-weight: 400 !important;
}

</style>

@endpush

@endsection