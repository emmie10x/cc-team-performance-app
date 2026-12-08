<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Profile Information') }}</h2>
        <p class="mt-1 text-sm text-gray-600">{{ __("Update your account's profile information and email address.") }}</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        @if ($user->email_verified_at === null)
            <div class="space-y-3 rounded-md border border-amber-200 bg-amber-50 p-4">
                <p class="text-sm text-amber-800">Your email address is not verified.</p>
                @if (session('email_verification_status') === 'verification-code-sent')
                    <p class="text-sm font-medium text-green-700">Verification code sent. Check your inbox.</p>
                @endif
                @error('email_verification')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
                @error('verification_code')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <x-primary-button>{{ __('Send verification code') }}</x-primary-button>
                </form>
                <form method="POST" action="{{ route('verification.code.verify') }}" class="space-y-2">
                    @csrf
                    <x-input-label for="verification_code_partial" :value="__('Six-digit code')" />
                    <x-text-input id="verification_code_partial" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" minlength="6" maxlength="6" required />
                    <x-primary-button>{{ __('Verify email') }}</x-primary-button>
                </form>
            </div>
        @else
            <p class="text-sm font-medium text-green-700">Email verified.</p>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
