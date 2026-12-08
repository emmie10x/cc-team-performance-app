@extends('layouts.app')

@section('title', 'Bulk Counsellor Upload')

@section('content')

<style>
    .bulk-page {
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 22px 48px;
    }

    .bulk-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 24px;
    }

    .bulk-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.16em;
        color: var(--muted, #6b7280);
        margin-bottom: 7px;
    }

    .bulk-title {
        margin: 0;
        font-size: 30px;
        line-height: 1.15;
        font-weight: 760;
    }

    .bulk-subtitle {
        margin: 9px 0 0;
        color: var(--muted, #6b7280);
        font-size: 14px;
        line-height: 1.6;
    }

    .bulk-header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .bulk-button {
        min-height: 40px;
        padding: 0 15px;
        border-radius: 9px;
        border: 1px solid var(--border, #d9dee7);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }

    .bulk-button-secondary {
        background: transparent;
        color: inherit;
    }

    .bulk-button-primary {
        background: var(--primary, #111827);
        border-color: var(--primary, #111827);
        color: #fff;
    }

    .bulk-alert {
        border-radius: 10px;
        padding: 14px 16px;
        margin-bottom: 18px;
        font-size: 13px;
        line-height: 1.55;
    }

    .bulk-alert-success {
        background: rgba(16, 185, 129, 0.10);
        border: 1px solid rgba(16, 185, 129, 0.25);
    }

    .bulk-alert-error {
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.22);
    }

    .bulk-card {
        border: 1px solid var(--border, #d9dee7);
        border-radius: 14px;
        background: var(--card, #fff);
        padding: 22px;
        margin-bottom: 18px;
    }

    .bulk-card-header {
        margin-bottom: 18px;
    }

    .bulk-section-kicker {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.14em;
        color: var(--muted, #6b7280);
        margin-bottom: 6px;
    }

    .bulk-card-title {
        margin: 0;
        font-size: 18px;
        font-weight: 750;
    }

    .bulk-card-help {
        margin: 6px 0 0;
        color: var(--muted, #6b7280);
        font-size: 13px;
        line-height: 1.55;
    }

    .bulk-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .bulk-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .bulk-field-full {
        grid-column: 1 / -1;
    }

    .bulk-field label {
        font-size: 12px;
        font-weight: 700;
    }

    .bulk-field select,
    .bulk-field input[type="file"] {
        width: 100%;
        box-sizing: border-box;
        min-height: 42px;
        border: 1px solid var(--border, #d9dee7);
        border-radius: 9px;
        background: transparent;
        padding: 9px 11px;
        font-family: inherit;
        font-size: 13px;
    }

    .bulk-field input[type="file"] {
        padding: 8px 10px;
    }

    .bulk-help {
        font-size: 11px;
        line-height: 1.55;
        color: var(--muted, #6b7280);
    }

    .bulk-rules {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 22px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .bulk-rule {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 12px;
        line-height: 1.5;
    }

    .bulk-rule-mark {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        margin-top: 6px;
        flex: 0 0 auto;
        background: currentColor;
    }

    .bulk-preview {
        overflow-x: auto;
        border: 1px solid var(--border, #d9dee7);
        border-radius: 10px;
    }

    .bulk-preview table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        font-size: 11px;
    }

    .bulk-preview th,
    .bulk-preview td {
        padding: 10px 11px;
        border-bottom: 1px solid var(--border, #d9dee7);
        text-align: left;
        white-space: nowrap;
    }

    .bulk-preview th {
        font-weight: 750;
        background: rgba(127, 127, 127, 0.05);
    }

    .bulk-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 16px;
    }

    .bulk-summary-item {
        border: 1px solid var(--border, #d9dee7);
        border-radius: 10px;
        padding: 13px;
    }

    .bulk-summary-label {
        display: block;
        font-size: 11px;
        color: var(--muted, #6b7280);
        margin-bottom: 5px;
    }

    .bulk-summary-value {
        display: block;
        font-size: 20px;
        font-weight: 760;
    }

    .bulk-submit-row {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 20px;
    }

    .bulk-note {
        padding: 12px 14px;
        border-radius: 9px;
        background: rgba(127, 127, 127, 0.07);
        font-size: 12px;
        line-height: 1.55;
    }

    @media (max-width: 800px) {
        .bulk-header {
            flex-direction: column;
        }

        .bulk-form-grid,
        .bulk-rules,
        .bulk-summary-grid {
            grid-template-columns: 1fr;
        }

        .bulk-field-full {
            grid-column: auto;
        }
    }
</style>

<div class="bulk-page">

    {{-- =========================================================
         HEADER
    ========================================================== --}}

    <header class="bulk-header">

        <div>
            <div class="bulk-eyebrow">
                ACCESS MANAGEMENT
            </div>

            <h1 class="bulk-title">
                Bulk Counsellor Upload
            </h1>

            <p class="bulk-subtitle">
                Create or update counsellor profiles, login accounts,
                and monthly management targets from one Excel file.
            </p>
        </div>

        <div class="bulk-header-actions">

            <a
                href="{{ route('users') }}"
                class="bulk-button bulk-button-secondary"
            >
                ← Users
            </a>

            <a
                href="{{ route('users.bulk-upload.template') }}"
                class="bulk-button bulk-button-primary"
            >
                Download Template
            </a>

        </div>

    </header>


    {{-- =========================================================
         SUCCESS
    ========================================================== --}}

    @if(session('success'))

        <div class="bulk-alert bulk-alert-success">
            {{ session('success') }}
        </div>

    @endif


    {{-- =========================================================
         ERRORS
    ========================================================== --}}

    @if($errors->any())

        <div class="bulk-alert bulk-alert-error">

            <strong>
                Bulk upload failed.
            </strong>

            <div style="margin-top: 7px;">

                @foreach($errors->all() as $error)

                    <div style="margin-bottom: 4px;">
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        </div>

    @endif


    {{-- =========================================================
         IMPORT SUMMARY
    ========================================================== --}}

    @if(session('bulk_import_summary'))

        @php
            $summary = session('bulk_import_summary');
        @endphp

        <section class="bulk-card">

            <div class="bulk-card-header">

                <div class="bulk-section-kicker">
                    IMPORT COMPLETE
                </div>

                <h2 class="bulk-card-title">
                    Upload Summary
                </h2>

                <p class="bulk-card-help">
                    The Excel file was processed successfully.
                </p>

            </div>

            <div class="bulk-summary-grid">

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Rows Processed
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['rows'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Counsellors Created
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['counsellors_created'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Counsellors Updated
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['counsellors_updated'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Logins Created
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['users_created'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Passwords Updated
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['passwords_updated'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Targets Created
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['targets_created'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Targets Updated
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['targets_updated'] ?? 0 }}
                    </strong>
                </div>

                <div class="bulk-summary-item">
                    <span class="bulk-summary-label">
                        Targets Unchanged
                    </span>

                    <strong class="bulk-summary-value">
                        {{ $summary['targets_unchanged'] ?? 0 }}
                    </strong>
                </div>

            </div>
                   
            @if(!empty($summary['generated_credentials']))

    <div style="margin-top: 22px;">

        <div class="bulk-section-kicker">
            NEW LOGIN CREDENTIALS
        </div>

        <h3 style="margin: 0 0 6px; font-size: 15px;">
            Save These Credentials
        </h3>

        <p class="bulk-card-help">
            These temporary passwords were generated automatically.
            Save them now and share them securely with the respective
            counsellors.
        </p>
                   
        <div style="margin-top: 12px;">

            <a
                href="{{ route('users.bulk-upload.credentials') }}"
                class="bulk-button bulk-button-primary"
            >
                Download Credentials
            </a>

        </div>

        <div class="bulk-preview" style="margin-top: 12px;">

            <table>

                <thead>
                    <tr>
                        <th>Counsellor</th>
                        <th>Email</th>
                        <th>Temporary Password</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($summary['generated_credentials'] as $credential)

                        <tr>
                            <td>
                                {{ $credential['name'] }}
                            </td>

                            <td>
                                {{ $credential['email'] }}
                            </td>

                            <td>
                                <strong>
                                    {{ $credential['password'] }}
                                </strong>
                            </td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

@endif

        </section>

    @endif


    {{-- =========================================================
         UPLOAD FORM
    ========================================================== --}}

    <section class="bulk-card">

        <div class="bulk-card-header">

            <div class="bulk-section-kicker">
                BULK ONBOARDING
            </div>

            <h2 class="bulk-card-title">
                Upload Counsellors & Targets
            </h2>

            <p class="bulk-card-help">
                Select the academic year first, then upload the completed
                Excel template.
            </p>

        </div>


        <form
            method="POST"
            action="{{ route('users.bulk-upload.store') }}"
            enctype="multipart/form-data"
        >

            @csrf

            <div class="bulk-form-grid">
                   
          <div class="bulk-field">

    <label for="mode">
        Upload Type
    </label>

    <select
        id="mode"
        name="mode"
        required
    >
        <option
            value="full"
            @selected(old('mode', 'full') === 'full')
        >
            Counsellors + Targets
        </option>

        <option
            value="targets_only"
            @selected(old('mode') === 'targets_only')
        >
            Targets Only
        </option>
    </select>

    <span class="bulk-help">
        Choose Targets Only when you only want to create or revise
        monthly targets for existing counsellors.
    </span>

</div>

                {{-- Academic Year --}}

                <div class="bulk-field">

                    <label for="academic_year_id">
                        Academic Year
                    </label>

                    <select
                        id="academic_year_id"
                        name="academic_year_id"
                        required
                    >

                        @foreach($academicYears as $year)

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

                    <span class="bulk-help">
                        Targets from October through September will be
                        assigned to this academic year.
                    </span>

                </div>


                {{-- Excel File --}}

                <div class="bulk-field">

                    <label for="excel_file">
                        Excel File
                    </label>

                    <input
                        type="file"
                        id="excel_file"
                        name="excel_file"
                        accept=".xlsx,.xls"
                        required
                    >

                    <span class="bulk-help">
                        Maximum file size: 10 MB.
                        Accepted formats: .xlsx and .xls.
                    </span>

                </div>

            </div>


            <div class="bulk-note" style="margin-top: 18px;">

                <strong>Password rule:</strong>
In Counsellors + Targets mode, entering a password of at least
8 characters updates an existing counsellor's login password.
Leave it blank to preserve an existing password. For a new login,
leaving it blank generates a secure temporary password automatically.
In Targets Only mode, the Password column is ignored.

            </div>


            <div class="bulk-submit-row">

                <a
                    href="{{ route('users') }}"
                    class="bulk-button bulk-button-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="bulk-button bulk-button-primary"
                >
                    Upload & Process
                </button>

            </div>

        </form>

    </section>


    {{-- =========================================================
         RULES
    ========================================================== --}}

    <section class="bulk-card">

        <div class="bulk-card-header">

            <div class="bulk-section-kicker">
                IMPORT RULES
            </div>

            <h2 class="bulk-card-title">
                Before You Upload
            </h2>

        </div>

        <ul class="bulk-rules">

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    Email ID is the primary identifier for an existing
                    counsellor.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    CC Team must match an active team in the dashboard.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    Monthly targets must be numeric values of zero or more.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    Blank monthly target cells are left unchanged for
                    existing targets.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    Changed existing targets are recorded in revision history.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    Inactive counsellors are not automatically reactivated.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    Do not rename or reorder the Excel column headers.
                </span>
            </li>

            <li class="bulk-rule">
                <span class="bulk-rule-mark"></span>
                <span>
                    The existing monthly performance upload is not affected.
                </span>
            </li>

        </ul>

    </section>


    {{-- =========================================================
         TEMPLATE PREVIEW
    ========================================================== --}}

    <section class="bulk-card">

        <div class="bulk-card-header">

            <div class="bulk-section-kicker">
                EXCEL FORMAT
            </div>

            <h2 class="bulk-card-title">
                Required Columns
            </h2>

            <p class="bulk-card-help">
                The uploaded workbook must follow this exact order.
            </p>

        </div>

        <div class="bulk-preview">

            <table>

                <thead>

                    <tr>

                        <th>Counsellor Name</th>
                        <th>Agency Name</th>
                        <th>DOJ</th>
                        <th>Email ID</th>
                        <th>Acknowledgment</th>
                        <th>CC Team</th>
                        <th>Password</th>
                        <th>October</th>
                        <th>November</th>
                        <th>December</th>
                        <th>January</th>
                        <th>February</th>
                        <th>March</th>
                        <th>April</th>
                        <th>May</th>
                        <th>June</th>
                        <th>July</th>
                        <th>August</th>
                        <th>September</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>Example Counsellor</td>
                        <td>Example Agency</td>
                        <td>01-10-2026</td>
                        <td>example@example.com</td>
                        <td>Acknowledged</td>
                        <td>Engineering</td>
                        <td>Example@123</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>
                        <td>50</td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection