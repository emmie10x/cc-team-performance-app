@extends('layouts.app')







@section('title', 'Performance & Target Management')







@section('content')







@php



    use Illuminate\Support\Carbon;







    $selectedYear = $academicYears->firstWhere(



        'id',



        $selectedAcademicYearId



    );







    $targetCount = $seasonalTargets->count();







    $totalSeasonalTarget = $seasonalTargets->sum(



        fn ($target) => (int) $target->target



    );







    $approvedCount = $seasonalTargets



        ->where('status', 'approved')



        ->count();







    /*



     * Build the 12-month academic-year cycle.



     *



     * Example:



     * 2026-27



     * = Oct 2025 -> Sep 2026



     */



    $academicMonths = collect();







    if ($selectedYear) {



        $monthStart = Carbon::parse(



            $selectedYear->start_date



        )->startOfMonth();







        for ($i = 0; $i < 12; $i++) {



            $month = $monthStart->copy()->addMonths($i);







            $academicMonths->push([



                'value' => $month->format('Y-m'),



                'label' => $month->format('F Y'),



            ]);



        }



    }







    $selectedMonthValue = $selectedMonth



        ?? $academicMonths->first()['value']



        ?? null;







    /*



     * Monthly target summary for the selected month.



     */



    $selectedMonthTargets = $monthlyTargets->filter(function ($target) use ($selectedMonthValue) {



        return $selectedMonthValue



            && Carbon::parse($target->target_month)->format('Y-m')



                === $selectedMonthValue;



    });







    $monthlyTargetCount = $selectedMonthTargets->count();







    $monthlyTargetTotal = $selectedMonthTargets->sum(



        fn ($target) => (int) $target->target



    );







    /*



     * Team totals for the selected month.



     *



     * These are calculated from counsellor targets.



     * There is no separately entered monthly team target.



     */



    $monthlyTeamTotals = $selectedMonthTargets



        ->groupBy('team_id')



        ->map(function ($teamTargets) {



            $firstTarget = $teamTargets->first();







            return [



                'team' => $firstTarget?->team?->name ?? 'Unknown Team',



                'target' => $teamTargets->sum(



                    fn ($target) => (int) $target->target



                ),



                'counsellors' => $teamTargets->count(),



            ];



        })



        ->sortBy('team')



        ->values();



@endphp











<div class="target-page">







    {{-- =========================================================



         PAGE HEADER



    ========================================================== --}}



    <div class="target-page-header">







        <div>



            <div class="target-eyebrow">



                MANAGEMENT CONTROL



            </div>







            <h1 class="target-page-title">



                Performance & Target Management



            </h1>







            <p class="target-page-subtitle">



                Manage seasonal planning and monthly counsellor targets.



            </p>



        </div>







        <div class="target-page-meta">



            <span class="target-role-badge">



                Super Admin



            </span>



        </div>







    </div>











    {{-- =========================================================



         ALERTS



    ========================================================== --}}



    @if (session('success'))



        <div class="target-alert target-alert-success">







            <span class="target-alert-icon">



                <svg



                    viewBox="0 0 24 24"



                    fill="none"



                    stroke="currentColor"



                    stroke-width="2"



                    stroke-linecap="round"



                    stroke-linejoin="round"



                >



                    <path d="M20 6L9 17l-5-5"/>



                </svg>



            </span>







            <span>



                {{ session('success') }}



            </span>







        </div>



    @endif











    @if ($errors->any())



        <div class="target-alert target-alert-error">







            <div>



                <strong>



                    Please correct the following:



                </strong>







                <ul>



                    @foreach ($errors->all() as $error)



                        <li>{{ $error }}</li>



                    @endforeach



                </ul>



            </div>







        </div>



    @endif











    {{-- =========================================================



         ACADEMIC YEAR FILTER



    ========================================================== --}}



    <section class="target-filter-card">







        <div class="target-filter-copy">







            <div class="target-section-kicker">



                REPORTING PERIOD



            </div>







            <h2>



                Academic Year



            </h2>







            <p>



                Select the academic year you want to manage.



            </p>







        </div>







        <form



            method="GET"



            action="{{ route('target-management') }}"



            class="target-filter-form"



        >







            <div class="target-form-group">







                <label for="academic_year">



                    Academic Year



                </label>







                <select



                    id="academic_year"



                    name="academic_year"



                    onchange="this.form.submit()"



                >







                    @foreach ($academicYears as $year)







                        <option



                            value="{{ $year->id }}"



                            @selected(



                                (int) $selectedAcademicYearId === (int) $year->id



                            )



                        >



                            {{ $year->name }}



                        </option>







                    @endforeach







                </select>







            </div>







        </form>







    </section>











    {{-- =========================================================



         SUMMARY



    ========================================================== --}}



    <section class="target-summary-grid">







        <div class="target-summary-card">







            <div class="target-summary-icon target-summary-icon-blue">



                <svg



                    viewBox="0 0 24 24"



                    fill="none"



                    stroke="currentColor"



                    stroke-width="1.8"



                >



                    <rect x="3" y="4" width="18" height="17" rx="2"/>



                    <path d="M16 2v4"/>



                    <path d="M8 2v4"/>



                    <path d="M3 10h18"/>



                </svg>



            </div>







            <div>



                <span class="target-summary-label">



                    Academic Year



                </span>







                <strong class="target-summary-value target-summary-value-text">



                    {{ $selectedYear?->name ?? '—' }}



                </strong>



            </div>







        </div>











        <div class="target-summary-card">







            <div class="target-summary-icon target-summary-icon-purple">



                <svg



                    viewBox="0 0 24 24"



                    fill="none"



                    stroke="currentColor"



                    stroke-width="1.8"



                >



                    <circle cx="12" cy="12" r="8"/>



                    <path d="M8.5 12h7"/>



                    <path d="M12 8.5v7"/>



                </svg>



            </div>







            <div>



                <span class="target-summary-label">



                    Seasonal Team Targets



                </span>







                <strong class="target-summary-value">



                    {{ $targetCount }}



                </strong>



            </div>







        </div>











        <div class="target-summary-card">







            <div class="target-summary-icon target-summary-icon-green">



                <svg



                    viewBox="0 0 24 24"



                    fill="none"



                    stroke="currentColor"



                    stroke-width="1.8"



                >



                    <path d="M4 19V5"/>



                    <path d="M4 19h16"/>



                    <path d="M8 16v-4"/>



                    <path d="M12 16V8"/>



                    <path d="M16 16V6"/>



                </svg>



            </div>







            <div>



                <span class="target-summary-label">



                    Seasonal Target



                </span>







                <strong class="target-summary-value">



                    {{ number_format($totalSeasonalTarget) }}



                </strong>



            </div>







        </div>











        <div class="target-summary-card">







            <div class="target-summary-icon target-summary-icon-amber">



                <svg



                    viewBox="0 0 24 24"



                    fill="none"



                    stroke="currentColor"



                    stroke-width="1.8"



                >



                    <path d="M20 7L10 17l-5-5"/>



                </svg>



            </div>







            <div>



                <span class="target-summary-label">



                    Monthly Target



                </span>







                <strong class="target-summary-value">



                    {{ number_format($monthlyTargetTotal) }}



                </strong>



            </div>







        </div>







    </section>











    {{-- =========================================================



         SEASONAL TARGET + MONTHLY TARGET



    ========================================================== --}}



    <section class="target-main-grid">







        {{-- =====================================================



             SEASONAL TEAM TARGET



        ====================================================== --}}



        <div class="target-card target-form-card">







            <div class="target-card-header">







                <div>







                    <div class="target-section-kicker">



                        SEASONAL PLANNING



                    </div>







                    <h2>



                        Set Seasonal Team Target



                    </h2>







                    <p>



                        Create or revise the official team planning target



                        for the selected academic year.



                    </p>







                </div>







            </div>











            <form



                method="POST"



                action="{{ route('target-management.store') }}"



                class="target-form"



            >







                @csrf







                <input



                    type="hidden"



                    name="target_scope"



                    value="season_team"



                >











                {{-- Academic Year --}}



                <div class="target-form-group">







                    <label for="seasonal_academic_year">



                        Academic Year



                    </label>







                    <select



                        id="seasonal_academic_year"



                        name="academic_year_id"



                        required



                    >







                        @foreach ($academicYears as $year)







                            <option



                                value="{{ $year->id }}"



                                @selected(



                                    (int) old(



                                        'academic_year_id',



                                        $selectedAcademicYearId



                                    ) === (int) $year->id



                                )



                            >



                                {{ $year->name }}



                            </option>







                        @endforeach







                    </select>







                </div>











                {{-- Team --}}



                <div class="target-form-group">







                    <label for="seasonal_team">



                        CC Team



                    </label>







                    <select



                        id="seasonal_team"



                        name="team_id"



                        required



                    >







                        <option value="">



                            Select team



                        </option>







                        @foreach ($teams as $team)







                            <option



                                value="{{ $team->id }}"



                                @selected(



                                    (string) old('team_id')



                                    === (string) $team->id



                                )



                            >



                                {{ $team->name }}



                            </option>







                        @endforeach







                    </select>







                </div>











                {{-- Target --}}



                <div class="target-form-group">







                    <label for="seasonal_target">



                        Seasonal Target



                    </label>







                    <div class="target-input-wrap">







                        <input



                            type="number"



                            id="seasonal_target"



                            name="target"



                            value="{{ old('target') }}"



                            min="0"



                            step="1"



                            inputmode="numeric"



                            placeholder="Enter target count"



                            required



                        >







                        <span class="target-input-suffix">



                            Applications



                        </span>







                    </div>







                    <span class="target-form-help">



                        Management planning target for the complete



                        academic year.



                    </span>







                </div>











                {{-- Notes --}}



                <div class="target-form-group">







                    <label for="seasonal_notes">



                        Management Notes



                        <span class="target-optional">



                            Optional



                        </span>



                    </label>







                    <textarea



                        id="seasonal_notes"



                        name="notes"



                        rows="4"



                        maxlength="2000"



                        placeholder="Add planning context or revision reason..."



                    >{{ old('notes') }}</textarea>







                </div>











                <div class="target-form-footer">







                    <div class="target-form-authority">







                        <span class="target-authority-dot"></span>







                        <span>



                            Target changes are recorded with revision history.



                        </span>







                    </div>







                    <button



                        type="submit"



                        class="target-primary-button"



                    >



                        <svg



                            viewBox="0 0 24 24"



                            fill="none"



                            stroke="currentColor"



                            stroke-width="1.9"



                        >



                            <path d="M12 5v14"/>



                            <path d="M5 12h14"/>



                        </svg>







                        Save Seasonal Target



                    </button>







                </div>







            </form>







        </div>











        {{-- =====================================================



             MONTHLY COUNSELLOR TARGET



        ====================================================== --}}



        <div class="target-card target-form-card">







            <div class="target-card-header">







                <div>







                    <div class="target-section-kicker">



                        MONTHLY TARGETING



                    </div>







                    <h2>



                        Assign Counsellor Target



                    </h2>







                    <p>



                        Set or revise the monthly target for an individual



                        counsellor.



                    </p>







                </div>







            </div>











            <form



                method="POST"



                action="{{ route('target-management.store') }}"



                class="target-form"



            >







                @csrf







                <input



                    type="hidden"



                    name="target_scope"



                    value="monthly_counsellor"



                >











                {{-- Academic Year --}}



                <div class="target-form-group">







                    <label for="monthly_academic_year">



                        Academic Year



                    </label>







                    <select



                        id="monthly_academic_year"



                        name="academic_year_id"



                        onchange="this.form.submit()"



                        required



                    >







                        @foreach ($academicYears as $year)







                            <option



                                value="{{ $year->id }}"



                                @selected(



                                    (int) $selectedAcademicYearId === (int) $year->id



                                )



                            >



                                {{ $year->name }}



                            </option>







                        @endforeach







                    </select>







                </div>











                {{-- Month --}}



                <div class="target-form-group">







                    <label for="target_month">



                        Month



                    </label>







                    <select



                        id="target_month"



                        name="target_month"



                        required



                    >







                        @foreach ($academicMonths as $month)







                            <option



                                value="{{ $month['value'] }}"



                                @selected(



                                    $selectedMonthValue === $month['value']



                                )



                            >



                                {{ $month['label'] }}



                            </option>







                        @endforeach







                    </select>







                    <span class="target-form-help">



                        You can revise targets for any month when management



                        needs to make a change.



                    </span>







                </div>











                {{-- Counsellor --}}



                <div class="target-form-group">







                    <label for="target_counsellor">



                        Counsellor



                    </label>







                    <select



                        id="target_counsellor"



                        name="counsellor_id"



                        required



                    >







                        <option value="">



                            Select counsellor



                        </option>







                        @foreach ($counsellors as $counsellor)







                            <option



                                value="{{ $counsellor->id }}"



                                @selected(



                                    (string) old('counsellor_id')



                                    === (string) $counsellor->id



                                )



                            >



                                {{ $counsellor->name }}



                                —



                                {{ $counsellor->team?->name ?? 'No Team' }}



                            </option>







                        @endforeach







                    </select>







                    <span class="target-form-help">



                        The counsellor's current team is automatically



                        captured when the target is saved.



                    </span>







                </div>











                {{-- Target --}}



                <div class="target-form-group">







                    <label for="monthly_target">



                        Monthly Target



                    </label>







                    <div class="target-input-wrap">







                        <input



                            type="number"



                            id="monthly_target"



                            name="target"



                            value="{{ old('target') }}"



                            min="0"



                            step="1"



                            inputmode="numeric"



                            placeholder="Enter monthly target"



                            required



                        >







                        <span class="target-input-suffix">



                            Applications



                        </span>







                    </div>







                </div>











                {{-- Notes --}}



                <div class="target-form-group">







                    <label for="monthly_notes">



                        Management Notes



                        <span class="target-optional">



                            Optional



                        </span>



                    </label>







                    <textarea



                        id="monthly_notes"



                        name="notes"



                        rows="3"



                        maxlength="2000"



                        placeholder="Add review notes or reason for change..."



                    >{{ old('notes') }}</textarea>







                </div>











                <div class="target-form-footer">







                    <div class="target-form-authority">







                        <span class="target-authority-dot"></span>







                        <span>



                            Previous values remain in target revision history.



                        </span>







                    </div>







                    <button



                        type="submit"



                        class="target-primary-button"



                    >



                        <svg



                            viewBox="0 0 24 24"



                            fill="none"



                            stroke="currentColor"



                            stroke-width="1.9"



                        >



                            <path d="M12 5v14"/>



                            <path d="M5 12h14"/>



                        </svg>







                        Save Monthly Target



                    </button>







                </div>







            </form>







        </div>







    </section>











    {{-- =========================================================



         MONTHLY TEAM SUMMARY



    ========================================================== --}}



    <section class="target-card target-table-card">







        <div class="target-card-header target-table-header">







            <div>







                <div class="target-section-kicker">



                    MONTHLY PLAN



                </div>







                <h2>



                    Monthly Team Target Summary



                </h2>







                <p>



                    {{ $selectedMonthValue



                        ? Carbon::createFromFormat(



                            'Y-m',



                            $selectedMonthValue



                        )->format('F Y')



                        : 'Selected month'



                    }}



                </p>







            </div>







            <div class="target-record-count">



                {{ $monthlyTargetCount }}



                {{ \Illuminate\Support\Str::plural('counsellor', $monthlyTargetCount) }}



            </div>







        </div>











        @if ($monthlyTeamTotals->isNotEmpty())







            <div class="target-table-wrap">







                <table class="target-table">







                    <thead>







                        <tr>







                            <th>



                                CC Team



                            </th>







                            <th>



                                Counsellors



                            </th>







                            <th>



                                Monthly Team Target



                            </th>







                        </tr>







                    </thead>







                    <tbody>







                        @foreach ($monthlyTeamTotals as $teamSummary)







                            <tr>







                                <td>







                                    <div class="target-team-cell">







                                        @php
                                            $teamLogoName = strtolower($teamSummary['team'] ?? '');
                                            $teamLogoInitials = strtoupper(substr(trim($teamSummary['team'] ?? '?'), 0, 2));
                                        @endphp
                                        <span class="target-team-avatar target-team-logo" aria-hidden="true">
                                            @if (str_contains($teamLogoName, 'design'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/><path d="m14.5 7.5 3 3"/><path d="M4 20h16"/></svg>
                                            @elseif (str_contains($teamLogoName, 'engineer'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/></svg>
                                            @elseif (str_contains($teamLogoName, 'inbound'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="M4 13h4l2 3h4l2-3h4"/><path d="M12 3v7m-3-3 3 3 3-3"/></svg>
                                            @elseif (str_contains($teamLogoName, 'law'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v17M6 7h12M4 20h16"/><path d="m6 7-3 6h6L6 7Zm12 0-3 6h6l-3-6Z"/></svg>
                                            @elseif (str_contains($teamLogoName, 'management'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"/></svg>
                                            @elseif (str_contains($teamLogoName, 'media') || str_contains($teamLogoName, 'liberal'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10v4h4l8 4V6l-8 4H4Z"/><path d="m8 14 2 6h3l-2-5M19 9a4 4 0 0 1 0 6"/></svg>
                                            @else
                                                <span class="target-team-fallback">{{ $teamLogoInitials }}</span>
                                            @endif
                                        </span>







                                        <div>







                                            <strong>



                                                {{ $teamSummary['team'] }}



                                            </strong>







                                            <span>



                                                Calculated from counsellor targets



                                            </span>







                                        </div>







                                    </div>







                                </td>











                                <td>



                                    <span class="target-number">



                                        {{ $teamSummary['counsellors'] }}



                                    </span>







                                    <span class="target-unit">



                                        counsellors



                                    </span>



                                </td>











                                <td>







                                    <span class="target-number">



                                        {{ number_format($teamSummary['target']) }}



                                    </span>







                                    <span class="target-unit">



                                        applications



                                    </span>







                                </td>







                            </tr>







                        @endforeach







                    </tbody>







                </table>







            </div>







        @else







            <div class="target-empty-state">







                <div class="target-empty-icon">



                    <svg



                        viewBox="0 0 24 24"



                        fill="none"



                        stroke="currentColor"



                        stroke-width="1.7"



                    >



                        <path d="M12 3v18"/>



                        <path d="M5 12h14"/>



                    </svg>



                </div>







                <h3>



                    No monthly counsellor targets yet



                </h3>







                <p>



                    Assign counsellor targets above and the team target



                    will be calculated automatically.



                </p>







            </div>







        @endif







    </section>











    {{-- =========================================================



         MONTHLY COUNSELLOR TARGETS



    ========================================================== --}}



    <section class="target-card target-table-card">







        <div class="target-card-header target-table-header">







            <div>







                <div class="target-section-kicker">



                    COUNSELLOR TARGETS



                </div>







                <h2>



                    Monthly Counsellor Targets



                </h2>







                <p>



                    Current official targets for the selected month.



                </p>







            </div>







            <div class="target-record-count">



                {{ $monthlyTargetCount }}



                {{ \Illuminate\Support\Str::plural('target', $monthlyTargetCount) }}



            </div>







        </div>











        @if ($selectedMonthTargets->isNotEmpty())







            <div class="target-table-wrap">







                <table class="target-table">







                    <thead>







                        <tr>







                            <th>



                                Counsellor



                            </th>







                            <th>



                                Team



                            </th>







                            <th>



                                Month



                            </th>







                            <th>



                                Current Target



                            </th>







                            <th>



                                Set By



                            </th>







                            <th>



                                History



                            </th>







                            <th>



                                Last Updated



                            </th>







                        </tr>







                    </thead>











                    <tbody>







                        @foreach ($selectedMonthTargets as $target)







                            <tr>







                                <td>







                                    <div class="target-team-cell">







                                        <span class="target-team-avatar">



                                            {{ strtoupper(



                                                substr(



                                                    $target->counsellor?->name ?? '?',



                                                    0,



                                                    1



                                                )



                                            ) }}



                                        </span>







                                        <div>







                                            <strong>



                                                {{ $target->counsellor?->name ?? 'Unknown Counsellor' }}



                                            </strong>







                                            <span>



                                                Individual monthly target



                                            </span>







                                        </div>







                                    </div>







                                </td>











                                <td>



                                    {{ $target->team?->name ?? '—' }}



                                </td>











                                <td>







                                    <span class="target-date">



                                        {{ $target->target_month?->format('M Y') ?? '—' }}



                                    </span>







                                </td>











                                <td>







                                    <span class="target-number">



                                        {{ number_format($target->target) }}



                                    </span>







                                    <span class="target-unit">



                                        applications



                                    </span>







                                </td>











                                <td>







                                    <div class="target-user-cell">







                                        <strong>



                                            {{ $target->setBy?->name ?? '—' }}



                                        </strong>







                                        <span>



                                            Management



                                        </span>







                                    </div>







                                </td>











                                <td>







                                    @if ($target->revisions->isNotEmpty())







                                        <span class="target-status target-status-approved">



                                            <span></span>



                                            {{ $target->revisions->count() }}



                                            {{ \Illuminate\Support\Str::plural('revision', $target->revisions->count()) }}



                                        </span>







                                    @else







                                        <span class="target-empty">



                                            No revisions



                                        </span>







                                    @endif







                                </td>











                                <td>







                                    <span class="target-date">



                                        {{ $target->updated_at?->format('d M Y') ?? '—' }}



                                    </span>







                                    <span class="target-date-time">



                                        {{ $target->updated_at?->format('h:i A') ?? '' }}



                                    </span>







                                </td>







                            </tr>







                        @endforeach







                    </tbody>







                </table>







            </div>







        @else







            <div class="target-empty-state">







                <div class="target-empty-icon">



                    <svg



                        viewBox="0 0 24 24"



                        fill="none"



                        stroke="currentColor"



                        stroke-width="1.7"



                    >



                        <path d="M12 3v18"/>



                        <path d="M5 12h14"/>



                    </svg>



                </div>







                <h3>



                    No counsellor targets for this month



                </h3>







                <p>



                    Assign the first monthly target using the form above.



                </p>







            </div>







        @endif







    </section>











    {{-- =========================================================



         SEASONAL TEAM TARGETS



    ========================================================== --}}



    <section class="target-card target-table-card">







        <div class="target-card-header target-table-header">







            <div>







                <div class="target-section-kicker">



                    SEASONAL PLAN



                </div>







                <h2>



                    Seasonal Team Targets



                </h2>







                <p>



                    Official planning targets for



                    {{ $selectedYear?->name ?? 'the selected academic year' }}.



                </p>







            </div>







            <div class="target-record-count">



                {{ $targetCount }}



                {{ \Illuminate\Support\Str::plural('team', $targetCount) }}



            </div>







        </div>











        @if ($seasonalTargets->isNotEmpty())







            <div class="target-table-wrap">







                <table class="target-table">







                    <thead>







                        <tr>







                            <th>



                                Team



                            </th>







                            <th>



                                Seasonal Target



                            </th>







                            <th>



                                Status



                            </th>







                            <th>



                                Set By



                            </th>







                            <th>



                                Last Updated



                            </th>







                            <th>



                                Revisions



                            </th>







                        </tr>







                    </thead>











                    <tbody>







                        @foreach ($seasonalTargets as $target)







                            <tr>







                                <td>







                                    <div class="target-team-cell">







                                        @php
                                            $teamLogoName = strtolower($target->team?->name ?? '');
                                            $teamLogoInitials = strtoupper(substr(trim($target->team?->name ?? '?'), 0, 2));
                                        @endphp
                                        <span class="target-team-avatar target-team-logo" aria-hidden="true">
                                            @if (str_contains($teamLogoName, 'design'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/><path d="m14.5 7.5 3 3"/><path d="M4 20h16"/></svg>
                                            @elseif (str_contains($teamLogoName, 'engineer'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="5" width="14" height="14" rx="2"/><path d="M9 9h6v6H9zM9 2v3m6-3v3M9 19v3m6-3v3M2 9h3m-3 6h3m14-6h3m-3 6h3"/></svg>
                                            @elseif (str_contains($teamLogoName, 'inbound'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="M4 13h4l2 3h4l2-3h4"/><path d="M12 3v7m-3-3 3 3 3-3"/></svg>
                                            @elseif (str_contains($teamLogoName, 'law'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v17M6 7h12M4 20h16"/><path d="m6 7-3 6h6L6 7Zm12 0-3 6h6l-3-6Z"/></svg>
                                            @elseif (str_contains($teamLogoName, 'management'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"/></svg>
                                            @elseif (str_contains($teamLogoName, 'media') || str_contains($teamLogoName, 'liberal'))
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10v4h4l8 4V6l-8 4H4Z"/><path d="m8 14 2 6h3l-2-5M19 9a4 4 0 0 1 0 6"/></svg>
                                            @else
                                                <span class="target-team-fallback">{{ $teamLogoInitials }}</span>
                                            @endif
                                        </span>







                                        <div>







                                            <strong>



                                                {{ $target->team?->name ?? 'Unknown Team' }}



                                            </strong>







                                            <span>



                                                {{ $target->academicYear?->name ?? '—' }}



                                            </span>







                                        </div>







                                    </div>







                                </td>











                                <td>







                                    <span class="target-number">



                                        {{ number_format($target->target) }}



                                    </span>







                                    <span class="target-unit">



                                        applications



                                    </span>







                                </td>











                                <td>







                                    @if ($target->status === 'approved')







                                        <span class="target-status target-status-approved">



                                            <span></span>



                                            Approved



                                        </span>







                                    @else







                                        <span class="target-status target-status-draft">



                                            <span></span>



                                            Draft



                                        </span>







                                    @endif







                                </td>











                                <td>







                                    <div class="target-user-cell">







                                        <strong>



                                            {{ $target->setBy?->name ?? '—' }}



                                        </strong>







                                        <span>



                                            Management



                                        </span>







                                    </div>







                                </td>











                                <td>







                                    <span class="target-date">



                                        {{ $target->updated_at?->format('d M Y') ?? '—' }}



                                    </span>







                                    <span class="target-date-time">



                                        {{ $target->updated_at?->format('h:i A') ?? '' }}



                                    </span>







                                </td>











                                <td>







                                    @if ($target->revisions->isNotEmpty())







                                        <span class="target-status target-status-approved">



                                            <span></span>



                                            {{ $target->revisions->count() }}



                                            {{ \Illuminate\Support\Str::plural('revision', $target->revisions->count()) }}



                                        </span>







                                    @else







                                        <span class="target-empty">



                                            No revisions



                                        </span>







                                    @endif







                                </td>







                            </tr>







                        @endforeach







                    </tbody>







                </table>







            </div>







        @else







            <div class="target-empty-state">







                <div class="target-empty-icon">



                    <svg



                        viewBox="0 0 24 24"



                        fill="none"



                        stroke="currentColor"



                        stroke-width="1.7"



                    >



                        <path d="M12 3v18"/>



                        <path d="M5 12h14"/>



                    </svg>



                </div>







                <h3>



                    No seasonal targets yet



                </h3>







                <p>



                    Create the first seasonal team target for



                    {{ $selectedYear?->name ?? 'this academic year' }}.



                </p>







            </div>







        @endif







    </section>











    {{-- =========================================================



         MANAGEMENT RULES



    ========================================================== --}}



    <section class="target-card target-info-card">







        <div class="target-card-header">







            <div>







                <div class="target-section-kicker">



                    TARGET MODEL



                </div>







                <h2>



                    How Targets Work



                </h2>







                <p>



                    Management targets and actual performance are separate.



                </p>







            </div>







        </div>











        <div class="target-info-list">







            <div class="target-info-item">







                <span class="target-info-number">



                    01



                </span>







                <div>







                    <strong>



                        Seasonal target



                    </strong>







                    <p>



                        Management can set or revise the overall planning



                        target for each CC team for the academic year.



                    </p>







                </div>







            </div>











            <div class="target-info-item">







                <span class="target-info-number">



                    02



                </span>







                <div>







                    <strong>



                        Monthly counsellor target



                    </strong>







                    <p>



                        Managers assign the next or required monthly target



                        to each counsellor individually.



                    </p>







                </div>







            </div>











            <div class="target-info-item">







                <span class="target-info-number">



                    03



                </span>







                <div>







                    <strong>



                        Team target is calculated



                    </strong>







                    <p>



                        A team's monthly target is the sum of its counsellor



                        targets. There is no separate manually entered team



                        target for the month.



                    </p>







                </div>







            </div>











            <div class="target-info-item">







                <span class="target-info-number">



                    04



                </span>







                <div>







                    <strong>



                        Changes are allowed



                    </strong>







                    <p>



                        Management can revise an existing target whenever



                        required. Previous values remain in revision history.



                    </p>







                </div>







            </div>











            <div class="target-info-item">







                <span class="target-info-number">



                    05



                </span>







                <div>







                    <strong>



                        Actual performance stays separate



                    </strong>







                    <p>



                        Actual applications come from the performance upload



                        process and do not overwrite management targets.



                    </p>







                </div>







            </div>







        </div>







    </section>







</div>







@endsection



@push('head')

<style>

.target-page{--tn:#17345f;--tb:#2459a6;--ti:#142b4d;--tm:#647b9b;--tl:#dce7f6;color:var(--ti);font-family:inherit;padding-bottom:28px}.target-page,.target-page *{box-sizing:border-box}

.target-page-header{position:relative;isolation:isolate;overflow:hidden;display:flex;align-items:center;justify-content:space-between;gap:24px;min-height:142px;margin:0 0 20px;padding:28px 32px;border:1px solid #ffffff20;border-radius:16px;color:#fff;background:linear-gradient(112deg,#172f55,#1d477b 56%,#28558e);box-shadow:0 12px 28px #1b3b6724}

.target-page-header:before,.target-page-header:after{content:"";position:absolute;z-index:-1;pointer-events:none;border:1px solid #c5dcff1a;border-radius:50%}.target-page-header:before{width:310px;height:310px;right:10%;top:-190px;box-shadow:0 0 0 28px #ffffff05,0 0 0 58px #ffffff04}.target-page-header:after{width:190px;height:190px;right:-35px;bottom:-145px;background:#ffffff09}.target-page-header>*{position:relative;z-index:1}

.target-page .target-eyebrow{color:#bcd6ff;font-size:10px;font-weight:800;letter-spacing:.16em;margin-bottom:9px}.target-page-title{color:#fff!important;font-size:clamp(25px,2.3vw,32px)!important;font-weight:800!important;letter-spacing:-.035em;line-height:1.15;margin:0 0 8px!important}.target-page-subtitle{color:#eef6ffdc!important;font-size:13px;line-height:1.6;margin:0!important}.target-role-badge{display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border:1px solid #cde2ff57;border-radius:999px;color:#edf5ff;background:#ffffff17;font-size:11px;font-weight:750;white-space:nowrap}.target-role-badge:before{content:"";width:7px;height:7px;border-radius:50%;background:#59d6a0;box-shadow:0 0 0 4px #59d6a022}

.target-alert{display:flex;align-items:flex-start;gap:12px;padding:14px 16px;margin:0 0 16px;border:1px solid var(--tl);border-radius:12px;font-size:13px;line-height:1.55}.target-alert-success{color:#176345;background:#effbf5;border-color:#c9f0dc}.target-alert-error{color:#9b2933;background:#fff4f4;border-color:#f5d0d3}.target-alert-icon svg{width:19px;height:19px}

.target-filter-card,.target-summary-card,.target-card{border:1px solid var(--tl);border-radius:15px;background:#fff;box-shadow:0 5px 18px #1837600b}.target-filter-card{display:flex;align-items:center;justify-content:space-between;gap:24px;padding:20px 22px;margin-bottom:18px;background:linear-gradient(120deg,#fff,#f8fbff)}.target-section-kicker{color:#53739f;font-size:9px;font-weight:850;letter-spacing:.16em;line-height:1.4;margin-bottom:7px}.target-filter-copy h2,.target-card-header h2{color:var(--ti);font-size:17px;font-weight:800;letter-spacing:-.02em;line-height:1.3;margin:0 0 5px}.target-filter-copy p,.target-card-header p{color:var(--tm);font-size:12px;line-height:1.55;margin:0}.target-filter-form{width:min(260px,100%)}.target-form-group{min-width:0}.target-form-group label{display:block;color:#344f73;font-size:11px;font-weight:750;margin:0 0 7px}

.target-page input:not([type=hidden]),.target-page select,.target-page textarea{width:100%;min-height:42px;padding:10px 12px;border:1px solid #d6e2f2;border-radius:9px;outline:none;color:#1b3558;background:#f8faff;font:inherit;font-size:12px;transition:border-color .18s,box-shadow .18s,background .18s}.target-page textarea{min-height:94px;resize:vertical;line-height:1.55}.target-page input::placeholder,.target-page textarea::placeholder{color:#9aabc2}.target-page input:focus,.target-page select:focus,.target-page textarea:focus{border-color:#75a4ed;background:#fff;box-shadow:0 0 0 3px #3478dc1c}.target-form-help{display:block;color:#8497b2;font-size:10px;line-height:1.5;margin-top:6px}.target-optional{color:#91a3bb;font-size:10px;font-weight:500;margin-left:4px}

.target-summary-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:18px}.target-summary-card{position:relative;display:flex;align-items:center;gap:13px;min-height:86px;padding:16px;overflow:hidden;transition:transform .18s,box-shadow .18s}.target-summary-card:after{content:"";position:absolute;width:78px;height:78px;right:-28px;top:-43px;border-radius:50%;background:#edf4ff}.target-summary-card:hover{transform:translateY(-2px);box-shadow:0 10px 22px #18376014}.target-summary-icon{position:relative;z-index:1;display:grid;place-items:center;flex:0 0 40px;width:40px;height:40px;border-radius:12px}.target-summary-icon svg{width:20px;height:20px}.target-summary-icon-blue{color:#2868d9;background:#edf4ff}.target-summary-icon-purple{color:#8252d7;background:#f4efff}.target-summary-icon-green{color:#159b67;background:#edfbf4}.target-summary-icon-amber{color:#c88712;background:#fff8e8}.target-summary-label{display:block;color:#6d83a2;font-size:9px;font-weight:800;letter-spacing:.1em;line-height:1.4;text-transform:uppercase;margin-bottom:5px}.target-summary-value{display:block;color:#17345f;font-size:23px;font-weight:850;letter-spacing:-.035em;line-height:1.1}.target-summary-value-text{font-size:19px}

.target-main-grid{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(320px,.95fr);align-items:start;gap:16px;margin-bottom:18px}.target-card{min-width:0;overflow:hidden}.target-form-card{padding:20px}.target-card-header{margin-bottom:17px}.target-card-header h2{font-size:16px;margin-bottom:5px}.target-form{display:grid;gap:14px}.target-input-wrap{position:relative}.target-input-wrap input{padding-right:104px!important}.target-input-suffix{position:absolute;top:50%;right:13px;transform:translateY(-50%);color:#8296b2;font-size:10px;pointer-events:none}.target-form-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding-top:14px;border-top:1px solid #eaf0f8}.target-form-authority{display:flex;align-items:center;gap:8px;color:#7187a5;font-size:10px;line-height:1.5}.target-authority-dot{width:7px;height:7px;flex:0 0 7px;border-radius:50%;background:#2ab47c;box-shadow:0 0 0 4px #eaf9f1}.target-primary-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:10px 16px;border:1px solid #245fc2;border-radius:9px;color:#fff;background:linear-gradient(110deg,#2868d9,#1f55b1);box-shadow:0 5px 12px #2664cf2e;font-size:11px;font-weight:800;cursor:pointer;transition:transform .18s,box-shadow .18s}.target-primary-button:hover{transform:translateY(-1px);box-shadow:0 8px 16px #2664cf3d}.target-primary-button svg{width:16px;height:16px}

.target-table-card{margin-bottom:18px}.target-table-header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:19px 21px;margin:0;border-bottom:1px solid #e8eef7;background:linear-gradient(110deg,#fff,#f7faff)}.target-record-count{flex:0 0 auto;padding:7px 11px;border:1px solid #dce8f9;border-radius:999px;color:#315d9a;background:#f1f6ff;font-size:10px;font-weight:800}.target-table-wrap{width:100%;overflow-x:auto}.target-table{width:100%;border-collapse:separate;border-spacing:0;min-width:690px}.target-table th{padding:12px 16px;color:#617a9d;background:#f5f8fd;border-bottom:1px solid #e4ecf7;font-size:9px;font-weight:850;letter-spacing:.09em;text-align:left;text-transform:uppercase;white-space:nowrap}.target-table td{padding:13px 16px;color:#3d5575;border-bottom:1px solid #edf1f7;font-size:11px;vertical-align:middle}.target-table tbody tr{transition:background .15s}.target-table tbody tr:hover{background:#f7faff}.target-table tbody tr:last-child td{border-bottom:0}.target-team-cell{display:flex;align-items:center;gap:10px;min-width:155px}.target-team-avatar{position:relative;display:grid;place-items:center;flex:0 0 38px;width:38px;height:38px;border:1px solid #cfe0fb;border-radius:12px;color:#fff;background:linear-gradient(145deg,#397ee8 0%,#2459b7 100%);box-shadow:0 4px 10px rgba(37,94,190,.18),inset 0 1px 0 rgba(255,255,255,.28);font-size:10px;font-weight:900;letter-spacing:.04em;text-transform:uppercase;line-height:1;overflow:hidden}
.target-team-avatar:before{content:"";position:absolute;inset:3px;border:1px solid rgba(255,255,255,.24);border-radius:9px;pointer-events:none}
.target-team-avatar:after{content:"";position:absolute;width:6px;height:6px;right:3px;bottom:3px;border:1.5px solid #fff;border-radius:50%;background:#45d39a;box-shadow:0 1px 3px rgba(15,45,90,.18)}
.target-table tbody tr:hover .target-team-avatar{transform:translateY(-1px);box-shadow:0 6px 14px rgba(37,94,190,.24)}
.target-team-avatar{transition:transform .18s ease,box-shadow .18s ease}.target-team-cell strong,.target-user-cell strong{display:block;color:#1d3556;font-size:11px;font-weight:800;line-height:1.4}.target-team-cell span:not(.target-team-avatar),.target-user-cell span{display:block;color:#8799b2;font-size:9px;line-height:1.45;margin-top:2px}.target-user-cell{min-width:100px}.target-number{display:inline-block;color:#173b6d;font-size:13px;font-weight:850;font-variant-numeric:tabular-nums}.target-unit{display:block;color:#8a9bb2;font-size:9px;margin-top:2px}.target-date{display:block;color:#435d7e;font-size:10px;font-weight:700;white-space:nowrap}.target-date-time{display:block;color:#91a1b6;font-size:9px;margin-top:3px}.target-status{display:inline-flex;align-items:center;gap:6px;padding:6px 9px;border-radius:999px;font-size:9px;font-weight:800;white-space:nowrap}.target-status>span{width:6px;height:6px;border-radius:50%;background:currentColor}.target-status-approved{color:#168454;background:#eaf9f1}.target-status-draft{color:#a36a0d;background:#fff6e5}.target-empty{color:#91a0b4;font-size:10px}

.target-empty-state{display:grid;justify-items:center;padding:34px 18px;text-align:center}.target-empty-icon{display:grid;place-items:center;width:44px;height:44px;margin-bottom:12px;border-radius:13px;color:#3473d0;background:#edf4ff}.target-empty-icon svg{width:21px;height:21px}.target-empty-state h3{color:#203b60;font-size:14px;font-weight:800;margin:0 0 5px}.target-empty-state p{max-width:430px;color:#8294ad;font-size:11px;line-height:1.6;margin:0}.target-info-card{padding:20px}.target-info-card>.target-card-header{margin-bottom:15px}.target-info-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.target-info-item{display:flex;align-items:flex-start;gap:12px;padding:14px;border:1px solid #e5edf8;border-radius:11px;background:#f9fbff}.target-info-number{display:grid;place-items:center;flex:0 0 30px;width:30px;height:30px;border-radius:9px;color:#2864c2;background:#eaf2ff;font-size:10px;font-weight:850}.target-info-item strong{display:block;color:#254263;font-size:11px;font-weight:800;margin:1px 0 5px}.target-info-item p{color:#7b8fa9;font-size:10px;line-height:1.55;margin:0}

@media(max-width:1100px){.target-summary-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.target-main-grid{grid-template-columns:1fr}}@media(max-width:700px){.target-page-header{align-items:flex-start;flex-direction:column;min-height:0;padding:23px 20px}.target-page-header .target-page-meta{align-self:flex-start}.target-filter-card{align-items:stretch;flex-direction:column;gap:14px;padding:17px}.target-filter-form{width:100%}.target-summary-grid{grid-template-columns:1fr 1fr;gap:10px}.target-summary-card{min-height:78px;padding:12px;gap:9px}.target-summary-icon{flex-basis:34px;width:34px;height:34px}.target-summary-value{font-size:19px}.target-summary-value-text{font-size:16px}.target-form-card,.target-info-card{padding:16px}.target-table-header{align-items:flex-start;padding:16px}.target-info-list{grid-template-columns:1fr}.target-form-footer{align-items:stretch;flex-direction:column}.target-primary-button{width:100%}}@media(max-width:420px){.target-summary-grid{grid-template-columns:1fr}}



/* Minimal team identity marks: white surface, thin outline, no gradients or 3D effects. */
.target-page .target-team-avatar {
    display: inline-grid;
    place-items: center;
    flex: 0 0 36px;
    width: 36px;
    height: 36px;
    border: 1px solid #e2eaf5;
    border-radius: 10px;
    color: #315f9f;
    background: #ffffff;
    box-shadow: none;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: .02em;
    line-height: 1;
    overflow: hidden;
    transition: border-color .16s ease, color .16s ease, background .16s ease;
}
.target-page .target-team-avatar::before,
.target-page .target-team-avatar::after { content: none; }
.target-page .target-team-logo svg {
    display: block;
    width: 19px;
    height: 19px;
}
.target-page .target-team-fallback {
    color: #315f9f;
    font-size: 10px;
    font-weight: 800;
}
.target-page .target-table tbody tr:hover .target-team-avatar {
    transform: none;
    border-color: #c8d9f0;
    color: #2459a6;
    background: #fbfdff;
    box-shadow: none;
}
@media (max-width: 700px) {
    .target-page .target-team-avatar { flex-basis: 34px; width: 34px; height: 34px; border-radius: 9px; }
    .target-page .target-team-logo svg { width: 18px; height: 18px; }
}



/* Final team identity treatment: restrained icons on a clean white surface. */
.target-page .target-team-cell .target-team-avatar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 36px;
    width: 36px;
    height: 36px;
    min-width: 36px;
    padding: 0;
    border: 1px solid #e5ebf3;
    border-radius: 10px;
    color: #315f9f;
    background: #fff;
    box-shadow: none;
    font-size: 10px;
    font-weight: 750;
    line-height: 1;
    overflow: hidden;
    transition: border-color .16s ease, background .16s ease;
}
.target-page .target-team-cell .target-team-avatar::before,
.target-page .target-team-cell .target-team-avatar::after {
    content: none !important;
    display: none !important;
}
.target-page .target-team-cell .target-team-logo svg {
    display: block;
    width: 18px;
    height: 18px;
    stroke: currentColor;
}
.target-page .target-team-cell .target-team-fallback {
    color: #315f9f;
    font-size: 10px;
    font-weight: 800;
}
.target-page .target-table tbody tr:hover .target-team-cell .target-team-avatar {
    transform: none;
    border-color: #cbd9eb;
    color: #2459a6;
    background: #fbfdff;
    box-shadow: none;
}
@media (max-width: 700px) {
    .target-page .target-team-cell .target-team-avatar {
        flex-basis: 34px;
        width: 34px;
        min-width: 34px;
        height: 34px;
    }
    .target-page .target-team-cell .target-team-logo svg {
        width: 17px;
        height: 17px;
    }
}

/* Compact page header aligned with the Super Admin dashboard */
.target-page .target-page-header {
    align-items: center;
    gap: 18px;
    min-height: 0;
    margin: 0 0 18px;
    padding: 18px 24px;
    border: 1px solid #dfe7f2;
    border-radius: 14px;
    background: linear-gradient(110deg, #172b4d 0%, #244a82 100%);
    box-shadow: 0 7px 20px rgba(23, 43, 77, .10);
}
.target-page .target-page-header::before,
.target-page .target-page-header::after {
    opacity: .35;
}
.target-page .target-eyebrow {
    margin-bottom: 5px;
    font-size: 10px;
    letter-spacing: .11em;
    line-height: 1.4;
}
.target-page .target-page-title {
    font-size: clamp(23px, 2.2vw, 29px) !important;
    font-weight: 750 !important;
    letter-spacing: -.035em;
    line-height: 1.15;
    margin: 0 0 6px !important;
}
.target-page .target-page-subtitle {
    font-size: 12px;
    line-height: 1.5;
}
.target-page .target-role-badge {
    gap: 8px;
    padding: 8px 11px;
    border-color: rgba(167, 243, 208, .45);
    background: rgba(7, 35, 73, .28);
    color: #d1fae5;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .02em;
    box-shadow: none;
}

@media (max-width: 700px) {
    .target-page .target-page-header {
        align-items: flex-start;
        flex-direction: column;
        min-height: 0;
        gap: 13px;
        padding: 17px;
    }
    .target-page .target-page-header .target-page-meta {
        align-self: flex-start;
    }
}

/* ==============================================================
   COUNSELLORS-PAGE VISUAL MATCH — PERFORMANCE & TARGET MANAGEMENT
   Visual-only overrides. Keep all Blade data, routes and JS intact.
   Typography uses regular (400) and medium (500) only.
   ============================================================== */
.target-page {
    --tn: #172b49;
    --tb: #315efb;
    --ti: #172b49;
    --tm: #71839d;
    --tl: #dce7f7;
    max-width: 1600px !important;
    margin: 0 auto !important;
    padding: 10px 10px 30px !important;
    border-radius: 20px !important;
    color: #172b49 !important;
    background: linear-gradient(180deg, #f7f9ff 0%, #f0f5ff 100%) !important;
    font-family: inherit !important;
    font-size: 12px !important;
    line-height: 1.45 !important;
}
.target-page,
.target-page * {
    box-sizing: border-box;
    font-weight: 400 !important;
}

/* Main page banner */
.target-page .target-page-header {
    position: relative !important;
    isolation: isolate !important;
    overflow: hidden !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 20px !important;
    min-height: 116px !important;
    margin: 0 0 18px !important;
    padding: 21px 26px !important;
    border: 1px solid #294d80 !important;
    border-radius: 15px !important;
    color: #fff !important;
    background: linear-gradient(110deg, #172f52 0%, #21477f 57%, #315efb 100%) !important;
    box-shadow: 0 9px 24px rgba(23, 45, 80, .13) !important;
}
.target-page .target-page-header::before,
.target-page .target-page-header::after {
    opacity: .35 !important;
}
.target-page .target-page-header > * {
    position: relative;
    z-index: 1;
}
.target-page .target-eyebrow {
    margin: 0 0 5px !important;
    color: #bcd6ff !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .11em !important;
    line-height: 1.4 !important;
}
.target-page .target-page-title {
    margin: 0 0 6px !important;
    color: #fff !important;
    font-size: clamp(25px, 2.1vw, 29px) !important;
    font-weight: 500 !important;
    letter-spacing: -.025em !important;
    line-height: 1.2 !important;
}
.target-page .target-page-subtitle {
    margin: 7px 0 0 !important;
    color: #e2ebf8 !important;
    font-size: 12px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}
.target-page .target-role-badge {
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 8px 11px !important;
    border: 1px solid rgba(167, 243, 208, .38) !important;
    border-radius: 999px !important;
    color: #e7f3ff !important;
    background: rgba(7, 35, 73, .24) !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    letter-spacing: .01em !important;
    box-shadow: none !important;
}
.target-page .target-role-badge::before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 0 4px rgba(52, 211, 153, .15);
    content: "";
}

/* Alerts and reporting-period filter */
.target-page .target-alert {
    gap: 10px !important;
    margin: 0 0 14px !important;
    padding: 11px 14px !important;
    border-radius: 10px !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}
.target-page .target-alert strong {
    font-weight: 500 !important;
}
.target-page .target-filter-card {
    gap: 18px !important;
    margin-bottom: 17px !important;
    padding: 15px 17px !important;
    border: 1px solid #dce7f7 !important;
    border-radius: 13px !important;
    background: linear-gradient(110deg, #f4f8ff 0%, #fff 74%) !important;
    box-shadow: 0 5px 15px rgba(37, 99, 235, .045) !important;
}
.target-page .target-section-kicker {
    margin-bottom: 5px !important;
    color: #617895 !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .09em !important;
    line-height: 1.4 !important;
}
.target-page .target-filter-copy h2,
.target-page .target-card-header h2 {
    margin: 0 0 5px !important;
    color: #172b49 !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    letter-spacing: -.01em !important;
    line-height: 1.35 !important;
}
.target-page .target-filter-copy p,
.target-page .target-card-header p {
    margin: 0 !important;
    color: #8191a8 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}
.target-page .target-filter-form {
    width: min(260px, 100%) !important;
}
.target-page .target-form-group label {
    display: block !important;
    margin: 0 0 5px !important;
    color: #617895 !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .035em !important;
}
.target-page input:not([type="hidden"]),
.target-page select,
.target-page textarea {
    min-height: 38px !important;
    padding: 8px 10px !important;
    border: 1px solid #dce5f2 !important;
    border-radius: 8px !important;
    color: #263b59 !important;
    background: #fff !important;
    font-family: inherit !important;
    font-size: 10px !important;
    font-weight: 400 !important;
    line-height: 1.45 !important;
}
.target-page textarea {
    min-height: 82px !important;
    line-height: 1.5 !important;
}
.target-page input::placeholder,
.target-page textarea::placeholder {
    color: #9aa9bf !important;
    opacity: 1;
}
.target-page input:focus,
.target-page select:focus,
.target-page textarea:focus {
    border-color: #86a1ff !important;
    background: #fff !important;
    box-shadow: 0 0 0 3px rgba(49, 94, 251, .11) !important;
    outline: none !important;
}
.target-page .target-form-help {
    margin-top: 5px !important;
    color: #8594aa !important;
    font-size: 8px !important;
    font-weight: 400 !important;
    line-height: 1.45 !important;
}
.target-page .target-optional {
    color: #91a3bb !important;
    font-size: 8px !important;
    font-weight: 400 !important;
}

/* Summary metrics */
.target-page .target-summary-grid {
    gap: 10px !important;
    margin-bottom: 17px !important;
}
.target-page .target-summary-card {
    min-height: 78px !important;
    gap: 10px !important;
    padding: 13px 14px !important;
    border: 1px solid #e2eaf5 !important;
    border-radius: 11px !important;
    background: linear-gradient(130deg, #f7faff 0%, #fff 78%) !important;
    box-shadow: 0 3px 10px rgba(37, 99, 235, .035) !important;
}
.target-page .target-summary-card:after {
    background: #edf4ff !important;
}
.target-page .target-summary-icon {
    flex-basis: 34px !important;
    width: 34px !important;
    height: 34px !important;
    border-radius: 10px !important;
}
.target-page .target-summary-icon svg {
    width: 17px !important;
    height: 17px !important;
}
.target-page .target-summary-label {
    margin-bottom: 4px !important;
    color: #637d9f !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .07em !important;
    line-height: 1.4 !important;
}
.target-page .target-summary-value {
    color: #173b75 !important;
    font-size: clamp(20px, 1.8vw, 24px) !important;
    font-weight: 500 !important;
    letter-spacing: -.025em !important;
    line-height: 1.15 !important;
}
.target-page .target-summary-value-text {
    font-size: 16px !important;
}

/* Seasonal and monthly target forms */
.target-page .target-main-grid {
    gap: 14px !important;
    margin-bottom: 17px !important;
}
.target-page .target-card {
    border: 1px solid #dce7f7 !important;
    border-radius: 13px !important;
    background: #fff !important;
    box-shadow: 0 5px 15px rgba(27, 48, 87, .035) !important;
}
.target-page .target-form-card,
.target-page .target-info-card {
    padding: 16px !important;
}
.target-page .target-card-header {
    margin-bottom: 14px !important;
}
.target-page .target-card-header h2 {
    font-size: 14px !important;
    font-weight: 500 !important;
}
.target-page .target-card-header p {
    font-size: 9px !important;
}
.target-page .target-form {
    gap: 11px !important;
}
.target-page .target-input-wrap input {
    padding-right: 94px !important;
}
.target-page .target-input-suffix {
    right: 11px !important;
    color: #8296b2 !important;
    font-size: 8px !important;
    font-weight: 400 !important;
}
.target-page .target-form-footer {
    gap: 10px !important;
    padding-top: 12px !important;
    border-top-color: #eaf0f8 !important;
}
.target-page .target-form-authority {
    gap: 7px !important;
    color: #7187a5 !important;
    font-size: 8px !important;
    font-weight: 400 !important;
}
.target-page .target-authority-dot {
    width: 6px !important;
    height: 6px !important;
    flex-basis: 6px !important;
}
.target-page .target-primary-button {
    min-height: 36px !important;
    gap: 7px !important;
    padding: 8px 12px !important;
    border: 1px solid #2563eb !important;
    border-radius: 8px !important;
    color: #fff !important;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important;
    box-shadow: 0 4px 10px rgba(37, 99, 235, .14) !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.target-page .target-primary-button:hover {
    background: linear-gradient(135deg, #2563eb, #173fae) !important;
}
.target-page .target-primary-button svg {
    width: 14px !important;
    height: 14px !important;
}

/* Target summary tables */
.target-page .target-table-card {
    margin-bottom: 17px !important;
    overflow: hidden !important;
}
.target-page .target-table-header {
    gap: 12px !important;
    padding: 14px 17px !important;
    border-bottom: 1px solid #e1ebfa !important;
    background: linear-gradient(110deg, #f2f6ff 0%, #fff 100%) !important;
}
.target-page .target-record-count {
    padding: 5px 9px !important;
    border-color: #dce7f7 !important;
    border-radius: 999px !important;
    color: #315d9a !important;
    background: #f1f6ff !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.target-page .target-table-wrap {
    width: 100% !important;
    overflow-x: auto !important;
}
.target-page .target-table {
    font-size: 9px !important;
}
.target-page .target-table th {
    padding: 10px 12px !important;
    color: #647895 !important;
    background: #f3f7fd !important;
    border-bottom: 1px solid #e1e9f4 !important;
    font-size: 8px !important;
    font-weight: 500 !important;
    letter-spacing: .055em !important;
}
.target-page .target-table td {
    padding: 10px 12px !important;
    color: #405572 !important;
    border-bottom-color: #edf1f7 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}
.target-page .target-table tbody tr:hover {
    background: #f4f8ff !important;
}
.target-page .target-team-cell {
    gap: 8px !important;
    min-width: 145px !important;
}
.target-page .target-team-avatar {
    flex-basis: 34px !important;
    width: 34px !important;
    min-width: 34px !important;
    height: 34px !important;
    border-radius: 9px !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.target-page .target-team-cell strong,
.target-page .target-user-cell strong {
    color: #1d3556 !important;
    font-size: 9px !important;
    font-weight: 500 !important;
    line-height: 1.4 !important;
}
.target-page .target-team-cell span:not(.target-team-avatar),
.target-page .target-user-cell span {
    color: #8799b2 !important;
    font-size: 8px !important;
    font-weight: 400 !important;
}
.target-page .target-number {
    color: #173b75 !important;
    font-size: 11px !important;
    font-weight: 500 !important;
}
.target-page .target-unit,
.target-page .target-date-time {
    color: #8799b2 !important;
    font-size: 8px !important;
    font-weight: 400 !important;
}
.target-page .target-date {
    color: #435d7e !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.target-page .target-status {
    gap: 5px !important;
    padding: 4px 7px !important;
    font-size: 8px !important;
    font-weight: 500 !important;
}
.target-page .target-status > span {
    width: 5px !important;
    height: 5px !important;
}
.target-page .target-empty {
    color: #91a0b4 !important;
    font-size: 9px !important;
    font-weight: 400 !important;
}

/* Empty states and management guidance */
.target-page .target-empty-state {
    padding: 27px 16px !important;
}
.target-page .target-empty-icon {
    width: 40px !important;
    height: 40px !important;
    margin-bottom: 10px !important;
    border-radius: 11px !important;
}
.target-page .target-empty-icon svg {
    width: 19px !important;
    height: 19px !important;
}
.target-page .target-empty-state h3 {
    margin: 0 0 5px !important;
    color: #203b60 !important;
    font-size: 12px !important;
    font-weight: 500 !important;
}
.target-page .target-empty-state p {
    color: #8294ad !important;
    font-size: 9px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}
.target-page .target-info-card > .target-card-header {
    margin-bottom: 13px !important;
}
.target-page .target-info-list {
    gap: 9px !important;
}
.target-page .target-info-item {
    gap: 10px !important;
    padding: 11px !important;
    border-color: #e2eaf5 !important;
    border-radius: 10px !important;
    background: #f7faff !important;
}
.target-page .target-info-number {
    flex-basis: 27px !important;
    width: 27px !important;
    height: 27px !important;
    border-radius: 8px !important;
    color: #2864c2 !important;
    background: #eaf2ff !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.target-page .target-info-item strong {
    margin: 1px 0 4px !important;
    color: #254263 !important;
    font-size: 9px !important;
    font-weight: 500 !important;
}
.target-page .target-info-item p {
    margin: 0 !important;
    color: #7b8fa9 !important;
    font-size: 8px !important;
    font-weight: 400 !important;
    line-height: 1.5 !important;
}

@media (max-width: 1100px) {
    .target-page .target-summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
    .target-page .target-main-grid {
        grid-template-columns: 1fr !important;
    }
}
@media (max-width: 700px) {
    .target-page {
        padding: 7px 5px 25px !important;
        border-radius: 14px !important;
    }
    .target-page .target-page-header {
        align-items: flex-start !important;
        flex-direction: column !important;
        gap: 13px !important;
        min-height: 0 !important;
        padding: 17px !important;
    }
    .target-page .target-page-header .target-page-meta {
        align-self: flex-start !important;
    }
    .target-page .target-filter-card {
        align-items: stretch !important;
        flex-direction: column !important;
        gap: 14px !important;
        padding: 14px !important;
    }
    .target-page .target-filter-form {
        width: 100% !important;
    }
    .target-page .target-summary-grid {
        grid-template-columns: 1fr 1fr !important;
        gap: 9px !important;
    }
    .target-page .target-summary-card {
        min-height: 74px !important;
        padding: 11px !important;
        gap: 8px !important;
    }
    .target-page .target-summary-value {
        font-size: 18px !important;
    }
    .target-page .target-summary-value-text {
        font-size: 15px !important;
    }
    .target-page .target-form-card,
    .target-page .target-info-card {
        padding: 14px !important;
    }
    .target-page .target-table-header {
        align-items: flex-start !important;
        padding: 14px !important;
    }
    .target-page .target-info-list {
        grid-template-columns: 1fr !important;
    }
    .target-page .target-form-footer {
        align-items: stretch !important;
        flex-direction: column !important;
    }
    .target-page .target-primary-button {
        width: 100% !important;
    }
}
@media (max-width: 420px) {
    .target-page .target-summary-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

@endpush


