<x-guest-layout>

    <div class="reset-form">

        {{-- =========================================================
             HEADER
        ========================================================== --}}

        <div class="reset-header">

            <span class="reset-eyebrow">
                ACCOUNT RECOVERY
            </span>

            <h2>
                Forgot your password?
            </h2>

            <p>
                Enter your registered email address and we'll send you
                a secure link to create a new password.
            </p>

        </div>


        {{-- =========================================================
             SESSION STATUS
        ========================================================== --}}

        <x-auth-session-status
            class="reset-session-status"
            :status="session('status')"
        />


        {{-- =========================================================
             FORM
        ========================================================== --}}

        <form
            method="POST"
            action="{{ route('password.email') }}"
            class="reset-form-content"
        >

            @csrf


            {{-- =====================================================
                 EMAIL
            ====================================================== --}}

            <div class="reset-field">

                <label
                    for="email"
                    class="reset-label"
                >
                    Email address
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="email"
                    class="reset-input"
                    placeholder="Enter your email address"
                >

                @error('email')
                    <p class="reset-error">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            {{-- =====================================================
                 BUTTON
            ====================================================== --}}

            <button
                type="submit"
                class="reset-button"
            >

                <span>
                    Email Password Reset Link
                </span>

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M4 12h14"/>
                    <path d="M12 6l6 6-6 6"/>
                </svg>

            </button>


            {{-- =====================================================
                 BACK TO LOGIN
            ====================================================== --}}

            <div class="reset-back">

                <a
                    href="{{ route('login') }}"
                >
                    ← Back to login
                </a>

            </div>

        </form>

    </div>


    <style>

        /* ---------------------------------------------------------
           ROOT
        --------------------------------------------------------- */

        .reset-form {
            width: 100%;
        }


        /* ---------------------------------------------------------
           HEADER
        --------------------------------------------------------- */

        .reset-header {
            margin-bottom: 28px;
        }

        .reset-eyebrow {
            display: inline-flex;
            align-items: center;

            padding: 6px 9px;

            border: 1px solid var(--primary-border);

            border-radius: 7px;

            background: var(--primary-soft);

            color: var(--primary);

            font-size: 8px;
            font-weight: 800;

            letter-spacing: .9px;
        }

        .reset-header h2 {
            margin: 16px 0 0;

            color: var(--text);

            font-size: 25px;
            font-weight: 750;

            line-height: 1.15;

            letter-spacing: -.03em;
        }

        .reset-header p {
            margin: 9px 0 0;

            color: var(--text-muted);

            font-size: 11px;

            line-height: 1.6;
        }


        /* ---------------------------------------------------------
           SESSION STATUS
        --------------------------------------------------------- */

        .reset-session-status {
            margin-bottom: 18px;
        }


        /* ---------------------------------------------------------
           FORM
        --------------------------------------------------------- */

        .reset-form-content {
            display: flex;
            flex-direction: column;

            gap: 18px;
        }


        /* ---------------------------------------------------------
           FIELD
        --------------------------------------------------------- */

        .reset-field {
            width: 100%;
        }

        .reset-label {
            display: block;

            margin-bottom: 7px;

            color: var(--text-secondary);

            font-size: 10px;
            font-weight: 700;

            letter-spacing: .65px;

            text-transform: uppercase;
        }


        /* ---------------------------------------------------------
           INPUT
        --------------------------------------------------------- */

        .reset-input {
            width: 100%;

            min-height: 44px;

            padding: 0 13px;

            border: 1px solid #dbe2ea;

            border-radius: 9px;

            background: #f8fafc;

            color: var(--text);

            font-size: 12px;

            outline: none;

            transition:
                border-color .18s ease,
                background .18s ease,
                box-shadow .18s ease;
        }

        .reset-input::placeholder {
            color: #a8b2c1;
        }

        .reset-input:hover {
            border-color: #cbd5e1;

            background: #fff;
        }

        .reset-input:focus {
            border-color: #93c5fd;

            background: #fff;

            box-shadow:
                0 0 0 3px rgba(37, 99, 235, .08);
        }


        /* ---------------------------------------------------------
           ERROR
        --------------------------------------------------------- */

        .reset-error {
            margin: 6px 0 0;

            color: var(--danger);

            font-size: 10px;

            line-height: 1.4;
        }


        /* ---------------------------------------------------------
           BUTTON
        --------------------------------------------------------- */

        .reset-button {
            width: 100%;

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 8px;
        }

        .reset-button svg {
            width: 16px;
            height: 16px;
        }


        /* ---------------------------------------------------------
           BACK LINK
        --------------------------------------------------------- */

        .reset-back {
            display: flex;

            justify-content: center;

            margin-top: -3px;
        }

        .reset-back a {
            color: var(--text-secondary);

            font-size: 10px;
            font-weight: 600;

            text-decoration: none;

            transition:
                color .18s ease;
        }

        .reset-back a:hover {
            color: var(--primary);

            text-decoration: none;
        }


        /* ---------------------------------------------------------
           MOBILE
        --------------------------------------------------------- */

        @media (max-width: 560px) {

            .reset-header {
                margin-bottom: 22px;
            }

            .reset-header h2 {
                font-size: 23px;
            }

        }

    </style>

</x-guest-layout>