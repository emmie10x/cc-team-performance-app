<x-guest-layout>



    <div class="login-form">



        {{-- =========================================================

             HEADER

        ========================================================== --}}



        <div class="login-header">



            <span class="login-eyebrow">

                SECURE SIGN IN

            </span>



            <h2>

                Welcome back

            </h2>



            <p>

                Sign in to access your CC Performance workspace.

            </p>



        </div>





        {{-- =========================================================

             SESSION STATUS

        ========================================================== --}}



        <x-auth-session-status

            class="login-session-status"

            :status="session('status')"

        />





        {{-- =========================================================

             LOGIN FORM

        ========================================================== --}}



        <form

            method="POST"

            action="{{ route('login') }}"

            class="login-form-content"

        >



            @csrf





            {{-- =====================================================

                 EMAIL

            ====================================================== --}}



            <div class="login-field">



                <label

                    for="email"

                    class="login-label"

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

                    autocomplete="username"

                    class="login-input"

                    placeholder="Enter your email address"

                >



                @error('email')

                    <p class="login-error">

                        {{ $message }}

                    </p>

                @enderror



            </div>





            {{-- =====================================================

                 PASSWORD

            ====================================================== --}}



            <div class="login-field">



                <div class="login-label-row">



                    <label

                        for="password"

                        class="login-label"

                    >

                        Password

                    </label>



                </div>





                <div class="password-wrapper">



                    <input

                        id="password"

                        name="password"

                        type="password"

                        required

                        autocomplete="current-password"

                        class="login-input password-input"

                        placeholder="Enter your password"

                    >





                    {{-- Eye Button --}}

                    <button

                        type="button"

                        id="password-toggle"

                        class="password-toggle"

                        aria-label="Show password"

                        title="Show password"

                    >



                        <svg

                            id="eye-open"

                            viewBox="0 0 24 24"

                            fill="none"

                            stroke="currentColor"

                            stroke-width="1.8"

                            stroke-linecap="round"

                            stroke-linejoin="round"

                            aria-hidden="true"

                        >

                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>

                            <circle cx="12" cy="12" r="2.5"/>

                        </svg>





                        <svg

                            id="eye-closed"

                            viewBox="0 0 24 24"

                            fill="none"

                            stroke="currentColor"

                            stroke-width="1.8"

                            stroke-linecap="round"

                            stroke-linejoin="round"

                            aria-hidden="true"

                            style="display: none;"

                        >

                            <path d="M3 3l18 18"/>

                            <path d="M10.6 6.1A10.5 10.5 0 0 1 12 6c6 0 9.5 6 9.5 6a15 15 0 0 1-3.1 3.6"/>

                            <path d="M6.2 6.3C3.7 8.1 2.5 12 2.5 12s3.5 6 9.5 6c1 0 2-.2 2.8-.5"/>

                            <path d="M9.9 9.9a2.5 2.5 0 0 0 3.5 3.5"/>

                        </svg>



                    </button>



                </div>





                @error('password')

                    <p class="login-error">

                        {{ $message }}

                    </p>

                @enderror



            </div>





            {{-- =====================================================

                 REMEMBER ME

            ====================================================== --}}



            <div class="login-options">



                <label

                    for="remember_me"

                    class="remember-label"

                >



                    <input

                        id="remember_me"

                        type="checkbox"

                        name="remember"

                        class="remember-checkbox"

                    >



                    <span>

                        Remember me

                    </span>



                </label>





                @if (Route::has('password.request'))



                    <a

                        href="{{ route('password.request') }}"

                        class="forgot-link"

                    >

                        Forgot password?

                    </a>



                @endif



            </div>





            {{-- =====================================================

                 LOGIN BUTTON

            ====================================================== --}}



            <button

                type="submit"

                class="login-button"

            >

                <span>

                    Log in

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

                    <path d="M5 12h14"/>

                    <path d="M13 6l6 6-6 6"/>

                </svg>

            </button>



        </form>



    </div>





    {{-- =============================================================

         LOGIN PAGE STYLES

    ============================================================= --}}



    <style>
    .login-form { width: 100%; }

    .login-header { margin-bottom: 30px; }

    .login-eyebrow {
        display: inline-flex;
        align-items: center;
        padding: 7px 10px;
        border: 1px solid #d8e5ff;
        border-radius: 7px;
        background: #eff5ff;
        color: #245fe8;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .9px;
    }

    .login-header h2 {
        margin: 18px 0 0;
        color: #111827;
        font-size: clamp(27px, 3vw, 32px);
        font-weight: 750;
        line-height: 1.12;
        letter-spacing: -.035em;
    }

    .login-header p {
        margin: 9px 0 0;
        color: #718096;
        font-size: 13px;
        line-height: 1.6;
    }

    .login-session-status { margin-bottom: 18px; }

    .login-form-content {
        display: flex;
        flex-direction: column;
        gap: 19px;
    }

    .login-field { width: 100%; }

    .login-label-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .login-label {
        display: block;
        margin-bottom: 8px;
        color: #34445b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .45px;
        text-transform: uppercase;
    }

    .login-input {
        box-sizing: border-box;
        width: 100%;
        min-height: 50px;
        padding: 0 15px;
        border: 1px solid #dce4ef;
        border-radius: 10px;
        background: #f8fafc;
        color: #17243a;
        font-size: 13px;
        outline: none;
        transition: border-color .18s ease, background .18s ease, box-shadow .18s ease;
    }

    .login-input::placeholder { color: #9aa9bd; }
    .login-input:hover { border-color: #c5d2e3; background: #fff; }
    .login-input:focus {
        border-color: #8db4ff;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .09);
    }

    .password-wrapper { position: relative; }
    .password-input { padding-right: 48px; }

    .password-toggle {
        position: absolute;
        top: 50%;
        right: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        min-width: 32px;
        min-height: 32px;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 7px;
        background: transparent;
        color: #8b9bb1;
        cursor: pointer;
        box-shadow: none;
        transform: translateY(-50%);
        transition: background .18s ease, color .18s ease;
    }

    .password-toggle:hover {
        background: #eff5ff;
        color: #245fe8;
        transform: translateY(-50%);
        box-shadow: none;
    }

    .password-toggle:focus-visible {
        outline: 2px solid rgba(37, 99, 235, .35);
        outline-offset: 1px;
        box-shadow: none;
    }

    .password-toggle svg { width: 18px; height: 18px; }

    .login-error {
        margin: 7px 0 0;
        color: #dc2626;
        font-size: 11px;
        line-height: 1.45;
    }

    .login-options {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: -1px;
    }

    .remember-label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #53647c;
        font-size: 12px;
        cursor: pointer;
        user-select: none;
    }

    .remember-checkbox {
        appearance: none;
        -webkit-appearance: none;
        display: inline-grid;
        place-content: center;
        width: 17px;
        height: 17px;
        min-width: 17px;
        min-height: 17px;
        margin: 0;
        padding: 0;
        border: 1px solid #cbd6e5;
        border-radius: 5px;
        background: #fff;
        cursor: pointer;
        transition: background .18s ease, border-color .18s ease, box-shadow .18s ease;
    }

    .remember-checkbox::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 2px;
        background: #fff;
        transform: scale(0);
        transition: transform .12s ease;
    }

    .remember-checkbox:checked { background: #2563eb; border-color: #2563eb; }
    .remember-checkbox:checked::before { transform: scale(1); }
    .remember-checkbox:focus-visible { outline: none; box-shadow: 0 0 0 3px rgba(37, 99, 235, .11); }

    .forgot-link {
        color: #245fe8;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
        text-decoration: none;
        transition: color .18s ease;
    }
    .forgot-link:hover { color: #1749bc; text-decoration: none; }

    .login-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        min-height: 50px;
        margin-top: 2px;
        padding: 0 18px;
        border: 0;
        border-radius: 10px;
        background: #2563eb;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 7px 18px rgba(37, 99, 235, .16);
        transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
    }

    .login-button:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 9px 22px rgba(37, 99, 235, .20);
    }

    .login-button:focus-visible {
        outline: none;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .15), 0 8px 20px rgba(37, 99, 235, .18);
    }

    .login-button svg { width: 17px; height: 17px; }

    @media (max-width: 560px) {
        .login-header { margin-bottom: 24px; }
        .login-header h2 { font-size: 27px; }
        .login-header p { font-size: 12px; }
        .login-form-content { gap: 17px; }
        .login-options { align-items: center; }
        .forgot-link { font-size: 10px; }
    }
</style>





    {{-- =============================================================

         PASSWORD VISIBILITY

    ============================================================= --}}



    <script>



        document.addEventListener('DOMContentLoaded', function () {



            const passwordInput =

                document.getElementById('password');



            const passwordToggle =

                document.getElementById('password-toggle');



            const eyeOpen =

                document.getElementById('eye-open');



            const eyeClosed =

                document.getElementById('eye-closed');





            if (

                !passwordInput ||

                !passwordToggle ||

                !eyeOpen ||

                !eyeClosed

            ) {

                return;

            }





            passwordToggle.addEventListener('click', function () {



                const isPassword =

                    passwordInput.type === 'password';





                passwordInput.type =

                    isPassword

                        ? 'text'

                        : 'password';





                eyeOpen.style.display =

                    isPassword

                        ? 'none'

                        : 'block';





                eyeClosed.style.display =

                    isPassword

                        ? 'block'

                        : 'none';





                passwordToggle.setAttribute(

                    'aria-label',

                    isPassword

                        ? 'Hide password'

                        : 'Show password'

                );





                passwordToggle.setAttribute(

                    'title',

                    isPassword

                        ? 'Hide password'

                        : 'Show password'

                );



            });



        });



    </script>



</x-guest-layout>
