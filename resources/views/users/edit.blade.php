@extends('layouts.app')

<!-- updated file -->

@section('title', 'Edit User')

@section('content')
<div class="user-form-page">

    <div class="user-form-header">

        <div>
            <div class="users-eyebrow">
                ACCESS MANAGEMENT
            </div>

            <h1 class="users-title">
                Edit User
            </h1>

            <p class="users-subtitle">
                Update this user's role, access and password.
            </p>
        </div>

        <a
            href="{{ route('users') }}"
            class="users-secondary-button"
        >
            ← Users
        </a>

    </div>


    @if(session('success'))
        <div class="users-alert users-alert-success">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="users-alert users-alert-danger">
            {{ $errors->first() }}
        </div>
    @endif


    <form
        method="POST"
        action="{{ route('users.update', $user) }}"
        class="user-form-card"
        id="userForm"
    >

        @csrf
        @method('PUT')

        <div class="user-form-grid">

            <div class="user-form-field">
                <label for="name">Full Name</label>

                <input
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>


            <div class="user-form-field">
                <label for="email">Email</label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    required
                    readonly
                >
                <small>Email changes must be requested by the account owner from their profile and verified using a code sent to the new address.</small>
                @error('email')
                    <div class="user-form-error">{{ $message }}</div>
                @enderror
            </div>


            <div class="user-form-field">

    <label for="password">
        New Password
    </label>

    <div class="password-input-wrap">

        <input
            id="password"
            name="password"
            type="password"
            minlength="8"
            placeholder="Leave blank to keep current"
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

    <small>
        Use this field to change/reset the password.
    </small>

</div>


            <div class="user-form-field">
                <label for="role">Role</label>

                <select
                    id="role"
                    name="role"
                    required
                >

                    <option value="super_admin"
                        @selected(
                            old('role', $user->role)
                            === 'super_admin'
                        )>
                        Manager
                    </option>

                    <option value="admin"
                        @selected(
                            old('role', $user->role)
                            === 'admin'
                        )>
                        Admin / TL
                    </option>

                    <option value="mis"
                        @selected(
                            old('role', $user->role)
                            === 'mis'
                        )>
                        MIS
                    </option>

                    <option value="qa"
                        @selected(
                            old('role', $user->role)
                            === 'qa'
                        )>
                        QA
                    </option>

                    <option value="counsellor"
                        @selected(
                            old('role', $user->role)
                            === 'counsellor'
                        )>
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

                @php
                    $selectedTeamIds = old(
                        'team_ids',
                        $user->teams->pluck('id')->all()
                    );
                @endphp

                @foreach($teams as $team)

                    <label class="user-team-option">

                        <input
                            type="checkbox"
                            name="team_ids[]"
                            value="{{ $team->id }}"
                            @checked(
                                in_array(
                                    $team->id,
                                    $selectedTeamIds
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
                Link this login to an existing counsellor profile.
            </div>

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
                            (string) old(
                                'counsellor_id',
                                $user->counsellor_id
                            )
                            ===
                            (string) $counsellor->id
                        )
                    >
                        {{ $counsellor->name }}
                        — {{ $counsellor->team?->name ?? 'No Team' }}
                    </option>

                @endforeach

            </select>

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
                Save Changes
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

    function updateRolePanels() {

        const selectedRole = role.value;

        teamPanel.style.display =
            ['admin', 'mis', 'qa'].includes(selectedRole)
                ? 'block'
                : 'none';

        counsellorPanel.style.display =
            selectedRole === 'counsellor'
                ? 'block'
                : 'none';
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

    updateRolePanels();

});
</script>
@endpush