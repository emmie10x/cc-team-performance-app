<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">
            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 13l9-5.5M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>
        </div>
        <h1 class="text-xl font-semibold text-gray-900">Verify your email address</h1>
        <p class="mt-2 text-sm text-gray-600">Email verification is required once before you can access CC Performance.</p>
    </div>

    @if (session('email_verification_status') === 'verification-code-sent')
        <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">A verification code has been sent to your registered email address.</div>
    @elseif (session('email_verification_status') === 'email-verified')
        <div class="mb-4 rounded-md bg-green-50 p-3 text-sm text-green-700">Your email has been verified. You can now access your dashboard.</div>
    @endif
    @if (session('email_change_status') === 'verification-code-sent')
        <div class="mb-4 rounded-md bg-blue-50 p-3 text-sm text-blue-700">A code has been sent to your new email address. Your current email remains active until verification.</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    <div class="mb-4 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm">
        <div class="text-gray-500">Current registered email</div>
        <div class="mt-1 break-all font-medium text-gray-900">{{ $user->email }}</div>
        @if ($pendingEmailChange)
            <div class="mt-3 text-gray-500">New email awaiting verification</div>
            <div class="mt-1 break-all font-medium text-indigo-700">{{ $pendingEmailChange->new_email }}</div>
        @endif
    </div>

    @if ($pendingEmailChange)
        <form method="POST" action="{{ route('profile.email-change.verify') }}" class="space-y-3">
            @csrf
            <label for="code" class="block text-sm font-medium text-gray-700">Enter the six-digit code sent to your new email</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required class="block w-full rounded-md border-gray-300 text-center text-xl tracking-[0.4em] shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Verify new email</button>
        </form>
        <form method="POST" action="{{ route('profile.email-change.resend') }}" class="mt-3 text-center">@csrf<button class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Resend code to new email</button></form>
    @else
        <form method="POST" action="{{ route('verification.code.verify') }}" class="space-y-3">
            @csrf
            <label for="code" class="block text-sm font-medium text-gray-700">Enter your six-digit verification code</label>
            <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" pattern="[0-9]{6}" required class="block w-full rounded-md border-gray-300 text-center text-xl tracking-[0.4em] shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
            <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Verify email address</button>
        </form>
        <form method="POST" action="{{ route('verification.send') }}" class="mt-3 text-center">@csrf<button class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Send / resend verification code</button></form>
    @endif

    <div class="my-5 border-t border-gray-200"></div>
    <details class="rounded-md border border-gray-200 p-3">
        <summary class="cursor-pointer text-sm font-medium text-gray-700">Can't access this email? Change email address</summary>
        <p class="mt-2 text-xs text-gray-500">Confirm your account password. A code will be sent to the new address; it will not become your login email until verified.</p>
        <form method="POST" action="{{ route('profile.update') }}" class="mt-3 space-y-3">
            @csrf
            @method('PATCH')
            <input type="hidden" name="name" value="{{ $user->name }}">
            <div><label for="new_email" class="block text-sm font-medium text-gray-700">New email address</label><input id="new_email" name="email" type="email" required autocomplete="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></div>
            <div><label for="current_password" class="block text-sm font-medium text-gray-700">Current account password</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></div>
            <button type="submit" class="w-full rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Send verification code to new email</button>
        </form>
    </details>

    <form method="POST" action="{{ route('logout') }}" class="mt-5 text-center">@csrf<button type="submit" class="text-sm text-gray-500 underline hover:text-gray-800">Log out</button></form>
</x-guest-layout>
