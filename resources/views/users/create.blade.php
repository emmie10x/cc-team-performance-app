@extends('layouts.app')

@section('title', 'Create User')

@section('content')
<div class="user-form-page">

    <div class="user-form-header">

        <div>
            <div class="users-eyebrow">
                ACCESS MANAGEMENT
            </div>

            <h1 class="users-title">
                Create User
            </h1>

            <p class="users-subtitle">
                Create an application account and assign access.
            </p>
        </div>

        <a
            href="{{ route('users') }}"
            class="users-secondary-button"
        >
            ← Users
        </a>

    </div>


    @if($errors->any())
        <div class="users-alert users-alert-danger">
            {{ $errors->first() }}
        </div>
    @endif


    <form
        method="POST"
        action="{{ route('users.store') }}"
        class="user-form-card"
        id="userForm"
    >

        <div class="user-form-section-heading">
            <div class="user-form-section-title">
                Basic Information
            </div>

            <div class="user-form-section-help">
                Enter the login details and select the user's role.
            </div>
        </div>

        @csrf

        <div class="user-form-grid">

            <div class="user-form-field">
                <label for="name">Full Name</label>
                <input
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                >
            </div>


            <div class="user-form-field">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                >
            </div>


            <div class="user-form-field">

                <label for="password">Password</label>

                <div class="password-input-wrap">

                    <input
                        id="password"
                        name="password"
                        type="password"
                        minlength="8"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="passwordToggle"
                        aria-label="Show password"
                        title="Show password"
                    >
                        <svg
                            id="passwordEyeIcon"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"/>
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </button>

                </div>

                <small>Minimum 8 characters.</small>

            </div>


            <div class="user-form-field">
                <label for="role">Role</label>

                <select
                    id="role"
                    name="role"
                    required
                >

                    <option value="">Select role</option>

                    <option value="super_admin"
                        @selected(old('role') === 'super_admin')>
                        Super Admin
                    </option>

                    <option value="admin"
                        @selected(old('role') === 'admin')>
                        Admin / TL
                    </option>

                    <option value="mis"
                        @selected(old('role') === 'mis')>
                        MIS
                    </option>

                    <option value="qa"
                        @selected(old('role') === 'qa')>
                        QA
                    </option>

                    <option value="counsellor"
                        @selected(old('role') === 'counsellor')>
                        Counsellor
                    </option>

                </select>

            </div>

        </div>


        <div
            class="user-role-panel"
            id="teamAccessPanel"
        >

            <div class="user-form-section-title">
                Team Access
            </div>

            <div class="user-form-section-help">
                Select one or more teams for Admin / TL, MIS and QA users.
            </div>

            <div class="user-team-select-grid">

                @foreach($teams as $team)

                    <label class="user-team-option">

                        <input
                            type="checkbox"
                            name="team_ids[]"
                            value="{{ $team->id }}"
                            @checked(
                                in_array(
                                    $team->id,
                                    old('team_ids', [])
                                )
                            )
                        >

                        <span>
                            {{ $team->name }}
                        </span>

                    </label>

                @endforeach

            </div>

        </div>


        <div
            class="user-role-panel"
            id="counsellorPanel"
        >

            <div class="user-form-section-title">
                Counsellor Profile
            </div>

            <div class="user-form-section-help">
                Create a new counsellor profile and login together, or link the login to an existing profile.
            </div>

            <div class="user-form-grid" style="margin-top: 14px;">

                <div class="user-form-field" id="counsellorAgencyField">
                    <label for="agency_name">Agency Name</label>
                    <input
                        id="agency_name"
                        name="agency_name"
                        value="{{ old('agency_name') }}"
                    >
                </div>


                <div class="user-form-field" id="counsellorDojField">
                    <label for="doj">DOJ</label>
                    <input
                        id="doj"
                        name="doj"
                        type="date"
                        value="{{ old('doj') }}"
                    >
                </div>


                <div class="user-form-field" id="counsellorAcknowledgmentField">
                    <label for="acknowledgment">Acknowledgment</label>
                    <input
                        id="acknowledgment"
                        name="acknowledgment"
                        value="{{ old('acknowledgment') }}"
                    >
                </div>


                <div class="user-form-field">
                    <label for="counsellor_mode">Profile Option</label>

                    <select
                        name="counsellor_mode"
                        id="counsellor_mode"
                    >
                        <option value="new"
                            @selected(old('counsellor_mode', 'new') === 'new')>
                            Create New Counsellor
                        </option>

                        <option value="existing"
                            @selected(old('counsellor_mode') === 'existing')>
                            Use Existing Counsellor
                        </option>
                    </select>
                </div>


                <div class="user-form-field" id="newCounsellorTeamField">
                    <label for="team_id">CC Team</label>

                    <select
                        name="team_id"
                        id="team_id"
                    >
                        <option value="">Select CC Team</option>

                        @foreach($teams as $team)
                            <option
                                value="{{ $team->id }}"
                                @selected(
                                    (string) old('team_id') ===
                                    (string) $team->id
                                )
                            >
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>

                    <small>
                        The new counsellor profile will be created under this team.
                    </small>
                </div>

            </div>


            <div id="existingCounsellorField" style="margin-top: 14px;">

                <div class="user-form-field">
                    <label for="counsellor_id">Existing Counsellor</label>

                    <select
                        name="counsellor_id"
                        id="counsellor_id"
                    >

                        <option value="">
                            Select counsellor
                        </option>

                        @foreach($counsellors as $counsellor)

                            <option
                                value="{{ $counsellor->id }}"
                                @selected(
                                    (string) old('counsellor_id')
                                    ===
                                    (string) $counsellor->id
                                )
                            >
                                {{ $counsellor->name }}
                                — {{ $counsellor->team?->name ?? 'No Team' }}
                            </option>

                        @endforeach

                    </select>

                    <small>
                        Use this option when the counsellor profile already exists.
                    </small>
                </div>

            </div>

        </div>


        <div class="user-form-footer">

            <a
                href="{{ route('users') }}"
                class="users-secondary-button"
            >
                Cancel
            </a>

            <button
                type="submit"
                class="users-primary-button"
            >
                Create User
            </button>

        </div>

    </form>

</div>
@endsection


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const role = document.getElementById('role');
    const teamPanel = document.getElementById('teamAccessPanel');
    const counsellorPanel = document.getElementById('counsellorPanel');

    const counsellorMode =
        document.getElementById('counsellor_mode');

    const newCounsellorTeamField =
        document.getElementById('newCounsellorTeamField');

    const counsellorAgencyField =
        document.getElementById('counsellorAgencyField');

    const counsellorDojField =
        document.getElementById('counsellorDojField');

    const counsellorAcknowledgmentField =
        document.getElementById('counsellorAcknowledgmentField');

    const agencyName =
        document.getElementById('agency_name');

    const doj =
        document.getElementById('doj');

    const acknowledgment =
        document.getElementById('acknowledgment');

    const existingCounsellorField =
        document.getElementById('existingCounsellorField');

    const newTeam = document.getElementById('team_id');
    const existingCounsellor =
        document.getElementById('counsellor_id');

    function updateCounsellorMode() {

        const isNew =
            !counsellorMode || counsellorMode.value === 'new';

        if (newCounsellorTeamField) {
            newCounsellorTeamField.style.display =
                isNew ? 'block' : 'none';
        }

        if (existingCounsellorField) {
            existingCounsellorField.style.display =
                isNew ? 'none' : 'block';
        }

        if (newTeam) {
            newTeam.disabled = !isNew;
            newTeam.required = isNew;
        }

        if (counsellorAgencyField) {
            counsellorAgencyField.style.display = isNew ? 'block' : 'none';
        }

        if (counsellorDojField) {
            counsellorDojField.style.display = isNew ? 'block' : 'none';
        }

        if (counsellorAcknowledgmentField) {
            counsellorAcknowledgmentField.style.display = isNew ? 'block' : 'none';
        }

        if (agencyName) {
            agencyName.disabled = !isNew;
            agencyName.required = isNew;
        }

        if (doj) {
            doj.disabled = !isNew;
            doj.required = isNew;
        }

        if (acknowledgment) {
            acknowledgment.disabled = !isNew;
            acknowledgment.required = isNew;
        }

        if (existingCounsellor) {
            existingCounsellor.disabled = isNew;
            existingCounsellor.required = !isNew;
        }
    }

    function updateRolePanels() {

        const selectedRole = role.value;

        const teamVisible = ['admin', 'mis', 'qa'].includes(
            selectedRole
        );

        const counsellorVisible =
            selectedRole === 'counsellor';

        teamPanel.style.display =
            teamVisible ? 'block' : 'none';

        counsellorPanel.style.display =
            counsellorVisible ? 'block' : 'none';

        if (!counsellorVisible) {

    if (newTeam) {
        newTeam.disabled = true;
        newTeam.required = false;
    }

    if (existingCounsellor) {
        existingCounsellor.disabled = true;
        existingCounsellor.required = false;
    }

    if (agencyName) {
        agencyName.disabled = true;
        agencyName.required = false;
    }

    if (doj) {
        doj.disabled = true;
        doj.required = false;
    }

    if (acknowledgment) {
        acknowledgment.disabled = true;
        acknowledgment.required = false;
    }

} else {

    updateCounsellorMode();

}
    }

    const password = document.getElementById('password');
    const passwordToggle = document.getElementById('passwordToggle');

    if (password && passwordToggle) {

        passwordToggle.addEventListener('click', function () {

            const isHidden = password.type === 'password';

            password.type = isHidden
                ? 'text'
                : 'password';

            passwordToggle.setAttribute(
                'aria-label',
                isHidden
                    ? 'Hide password'
                    : 'Show password'
            );

            passwordToggle.setAttribute(
                'title',
                isHidden
                    ? 'Hide password'
                    : 'Show password'
            );

            passwordToggle.classList.toggle(
                'password-visible',
                isHidden
            );

        });

    }

    role.addEventListener('change', updateRolePanels);

    if (counsellorMode) {
        counsellorMode.addEventListener(
            'change',
            updateCounsellorMode
        );
    }

    updateCounsellorMode();
    updateRolePanels();

});
</script>
@endpush
