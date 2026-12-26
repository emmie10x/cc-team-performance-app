@extends('layouts.app')

@section('title', 'My Profile')

@section('content')

<div class="profile-page">

    {{-- =========================================================
         PAGE HEADER
    ========================================================== --}}
    <div class="profile-page-header">

        <div>
            <div class="profile-eyebrow">
                ACCOUNT
            </div>

            <h1 class="profile-page-title">
                My Profile
            </h1>

            <p class="profile-page-subtitle">
                Manage your account information and security settings.
            </p>
        </div>

        <div class="profile-role-badge">
            <span class="profile-role-dot"></span>

            @switch($user->role)

                @case(\App\UserRole::SUPER_ADMIN)
                    Manager
                    @break

                @case(\App\UserRole::ADMIN)
                    Admin / TL
                    @break

                @case(\App\UserRole::MIS)
                    MIS
                    @break

                @case(\App\UserRole::COUNSELLOR)
                    Counsellor
                    @break

                @default
                    User

            @endswitch
        </div>

    </div>


    {{-- =========================================================
         PROFILE SUMMARY
    ========================================================== --}}
    <div class="profile-summary-card">

        <div class="profile-summary-avatar">
            {{ strtoupper(substr($user->name, 0, 1)) }}
        </div>

        <div class="profile-summary-content">

            <div class="profile-summary-name">
                {{ $user->name }}
            </div>

            <div class="profile-summary-email">
                {{ $user->email }}
            </div>

        </div>

        <div class="profile-summary-status">
            <span class="profile-status-dot"></span>
            Active Account
        </div>

    </div>


    {{-- =========================================================
         PROFILE INFORMATION
    ========================================================== --}}
    <div class="profile-section">

        <div class="profile-section-header">

            <div>
                <h2>
                    Profile Information
                </h2>

                <p>
                    Update your name and email address.
                </p>
            </div>

        </div>


        <div class="profile-section-body">

            <form
                method="POST"
                action="{{ route('profile.update') }}"
                class="profile-form"
            >

                @csrf
                @method('PATCH')


                {{-- Name --}}
                <div class="profile-form-group">

                    <label for="name">
                        Full Name
                    </label>

                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name', $user->name) }}"
                        required
                        autocomplete="name"
                    >

                    @error('name')
                        <div class="profile-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Email --}}
                <div class="profile-form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        autocomplete="username"
                    >

                    @error('email')
                        <div class="profile-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                    @if ($user->email_verified_at === null)

                        <div class="profile-email-warning">
                            Your email address is not verified.
                        </div>

                    @endif

                </div>

                {{-- Reauthentication is required only when the email address changes. --}}
                <div class="profile-form-group">
                    <label for="email_change_current_password">Current Password (required for email changes)</label>
                    <input
                        id="email_change_current_password"
                        name="current_password"
                        type="password"
                        autocomplete="current-password"
                        value=""
                    >
                    <div class="profile-field-help">
                        Your current login email stays active until the new address is verified.
                    </div>
                    @error('current_password')
                        <div class="profile-field-error">{{ $message }}</div>
                    @enderror
                    @error('email_change')
                        <div class="profile-field-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="profile-form-group">

                    <label>
                        Role
                    </label>

                    <input
                        type="text"
                        value="@switch($user->role)
                            @case(\App\UserRole::SUPER_ADMIN)
                                Manager
                                @break
                            @case(\App\UserRole::ADMIN)
                                Admin / TL
                                @break
                            @case(\App\UserRole::MIS)
                                MIS
                                @break
                            @case(\App\UserRole::COUNSELLOR)
                                Counsellor
                                @break
                            @default
                                User
                        @endswitch"
                        disabled
                    >

                    <div class="profile-field-help">
                        Role is managed by the Manager.
                    </div>

                </div>


                {{-- Team --}}
                @if ($user->counsellor && $user->counsellor->team)

                    <div class="profile-form-group">

                        <label>
                            CC Team
                        </label>

                        <input
                            type="text"
                            value="{{ $user->counsellor->team->name }}"
                            disabled
                        >

                        <div class="profile-field-help">
                            Your assigned CC team.
                        </div>

                    </div>

                @endif


                {{-- Actions --}}
                <div class="profile-form-actions">

                    @if (session('status') === 'profile-updated')

                        <span class="profile-success-message">
                            Profile updated successfully.
                        </span>

                    @endif

                    <button
                        type="submit"
                        class="profile-primary-button"
                    >
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- =========================================================
         PENDING EMAIL CHANGE VERIFICATION
    ========================================================== --}}
    @if ($pendingEmailChange || session('email_change_status') === 'email-changed')
        <div class="profile-section">
            <div class="profile-section-header">
                <div>
                    <h2>Email Address Change</h2>
                    <p>Verify ownership of the new address before it becomes your account login email.</p>
                </div>
            </div>
            <div class="profile-section-body">
                @if (session('email_change_status') === 'email-changed')
                    <div class="profile-success-message">
                        Your email address has been changed and verified successfully. Other active sessions have been revoked.
                    </div>
                @elseif ($pendingEmailChange)
                    <p class="profile-field-help">
                        Pending address: <strong>{{ $pendingEmailChange->pending_email }}</strong>.
                        Your current login email <strong>{{ $user->email }}</strong> remains active until verification.
                        The code expires at {{ $pendingEmailChange->expires_at->timezone(config('app.timezone', 'Asia/Kolkata'))->format('d M Y, h:i A') }}.
                    </p>

                    @if (session('email_change_status') === 'verification-code-sent')
                        <div class="profile-success-message" style="margin: 12px 0;">A verification code was sent to the pending email address.</div>
                    @endif

                    @error('email_change_code')
                        <div class="profile-field-error" style="margin: 12px 0;">{{ $message }}</div>
                    @enderror
                    @error('email_change')
                        <div class="profile-field-error" style="margin: 12px 0;">{{ $message }}</div>
                    @enderror

                    <form method="POST" action="{{ route('profile.email-change.verify') }}" class="profile-form" style="margin-top: 16px;">
                        @csrf
                        <div class="profile-form-group">
                            <label for="email_change_code">Enter 6-digit verification code</label>
                            <input
                                id="email_change_code"
                                name="code"
                                type="text"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                pattern="[0-9]{6}"
                                minlength="6"
                                maxlength="6"
                                required
                            >
                        </div>
                        <div class="profile-form-actions">
                            <button type="submit" class="profile-primary-button">Verify New Email</button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('profile.email-change.resend') }}" style="margin-top: 10px;">
                        @csrf
                        <button type="submit" class="profile-primary-button">Resend Verification Code</button>
                    </form>
                @endif
            </div>
        </div>
    @endif


    {{-- =========================================================
         EMAIL VERIFICATION
    ========================================================== --}}
    <div class="profile-section">

        <div class="profile-section-header">
            <div>
                <h2>Email Verification</h2>
                <p>Verify the email address linked to your account using a one-time code.</p>
            </div>
        </div>

        <div class="profile-section-body">
            @if ($user->email_verified_at !== null)
                <div class="profile-success-message">
                    Email verified on {{ $user->email_verified_at->format('d M Y, h:i A') }}.
                </div>
            @else
                <p class="profile-field-help">
                    We will send a six-digit code to <strong>{{ $user->email }}</strong>.
                    The code expires after 10 minutes and can be used only once.
                </p>

                @if (session('email_verification_status') === 'verification-code-sent')
                    <div class="profile-success-message" style="margin: 12px 0;">
                        Verification code sent. Check your inbox and spam folder.
                    </div>
                @elseif (session('email_verification_status') === 'email-verified')
                    <div class="profile-success-message" style="margin: 12px 0;">
                        Your email address has been verified successfully.
                    </div>
                @elseif (session('email_verification_status') === 'already-verified')
                    <div class="profile-success-message" style="margin: 12px 0;">
                        Your email address is already verified.
                    </div>
                @endif

                @error('email_verification')
                    <div class="profile-field-error" style="margin: 12px 0;">{{ $message }}</div>
                @enderror

                @error('verification_code')
                    <div class="profile-field-error" style="margin: 12px 0;">{{ $message }}</div>
                @enderror

                <div class="profile-form-actions" style="margin-top: 16px;">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="profile-primary-button">
                            Send Verification Code
                        </button>
                    </form>
                </div>

                <form method="POST" action="{{ route('verification.code.verify') }}" class="profile-form" style="margin-top: 18px;">
                    @csrf
                    <div class="profile-form-group">
                        <label for="verification_code">Enter 6-digit code</label>
                        <input
                            id="verification_code"
                            name="code"
                            type="text"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            pattern="[0-9]{6}"
                            minlength="6"
                            maxlength="6"
                            value="{{ old('code') }}"
                            placeholder="000000"
                            required
                        >
                        @error('code')
                            <div class="profile-field-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="profile-form-actions">
                        <button type="submit" class="profile-primary-button">
                            Verify Email Address
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>


    {{-- =========================================================
         PASSWORD
    ========================================================== --}}
    <div class="profile-section">

        <div class="profile-section-header">

            <div>
                <h2>
                    Change Password
                </h2>

                <p>
                    Use a strong password that you do not use elsewhere.
                </p>
            </div>

        </div>


        <div class="profile-section-body">

            <form
                method="POST"
                action="{{ route('password.update') }}"
                class="profile-form"
            >

                @csrf
                @method('PUT')


                <div class="profile-form-group">

                    <label for="current_password">
                        Current Password
                    </label>

                    <input
                        id="current_password"
                        name="current_password"
                        type="password"
                        required
                        autocomplete="current-password"
                    >

                    @error('current_password', 'updatePassword')
                        <div class="profile-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="profile-form-group">

                    <label for="password">
                        New Password
                    </label>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                    >

                    @error('password', 'updatePassword')
                        <div class="profile-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="profile-form-group">

                    <label for="password_confirmation">
                        Confirm New Password
                    </label>

                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                    >

                    @error('password_confirmation', 'updatePassword')
                        <div class="profile-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="profile-form-actions">

                    @if (session('status') === 'password-updated')

                        <span class="profile-success-message">
                            Password updated successfully.
                        </span>

                    @endif

                    <button
                        type="submit"
                        class="profile-primary-button"
                    >
                        Update Password
                    </button>

                </div>

            </form>

        </div>

    </div>


    @if ($user->role === \App\UserRole::SUPER_ADMIN)
        {{-- =========================================================
             DANGER ZONE — SUPER ADMIN ONLY
        ========================================================== --}}
        <div class="profile-danger-section">

        <div class="profile-section-header profile-danger-header">

            <div>

                <h2>
                    Delete Account
                </h2>

                <p>
                    Permanently delete your account and all associated access.
                </p>

            </div>

        </div>


        <div class="profile-danger-body">

            <p>
                This action cannot be undone. Please confirm your password
                before deleting your account.
            </p>

            <form
                method="POST"
                action="{{ route('profile.destroy') }}"
                class="profile-delete-form"
                onsubmit="return confirm('Are you sure you want to permanently delete your account? This action cannot be undone.');"
            >

                @csrf
                @method('DELETE')


                <div class="profile-form-group">

                    <label for="delete_password">
                        Current Password
                    </label>

                    <input
                        id="delete_password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                    >

                    @error('password', 'userDeletion')
                        <div class="profile-field-error">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <button
                    type="submit"
                    class="profile-danger-button"
                >
                    Delete My Account
                </button>

            </form>

        </div>

    </div>
    @endif

</div>

@endsection
