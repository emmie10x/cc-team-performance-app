<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'CC Team Performance') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <div class="auth-shell">
        <section class="auth-brand" aria-label="CC Performance">
            <div class="auth-brand-inner">
                <a href="{{ route('login') }}" class="auth-logo" aria-label="CC Performance home">
                    <span class="auth-logo-mark-wrap">
                        <img
                            src="{{ asset('images/cc-performance-logo.png') }}"
                            class="auth-logo-mark"
                            alt="CC Performance logo"
                        >
                    </span>
                    <span class="auth-logo-text">
                        <span class="auth-brand-title">CC Performance</span>
                        <!-- <span class="auth-brand-subtitle">Team Management Platform</span> -->
                    </span>
                </a>

                <div class="auth-brand-content">
                    <span class="auth-eyebrow">CC TEAM PERFORMANCE</span>
                    <h1>Performance,<br><span>made clearer.</span></h1>
                    <p>
                        One secure workspace to manage counsellor performance,
                        team targets and operational reporting.
                    </p>
                </div>

                <div class="auth-brand-footer">
                    INTERNAL PERFORMANCE MANAGEMENT SYSTEM
                </div>
            </div>
        </section>

        <main class="auth-content">
            <div class="auth-card">
                {{ $slot }}
            </div>
            <p class="auth-footer">© {{ now()->year }} CC Performance</p>
        </main>
    </div>

    <style>
        .auth-page {
            min-height: 100vh;
            margin: 0;
            background: #f6f8fc;
            color: #14233b;
            font-family: var(--font-sans, Inter, ui-sans-serif, system-ui, sans-serif);
        }

        .auth-shell {
            display: grid;
            grid-template-columns: minmax(380px, 46%) minmax(0, 54%);
            min-height: 100vh;
        }

        .auth-brand {
            display: flex;
            min-height: 100vh;
            overflow: hidden;
            background: linear-gradient(145deg, #f7faff 0%, #edf4ff 100%);
            border-right: 1px solid #e2e9f3;
        }

        .auth-brand-inner {
            display: flex;
            flex-direction: column;
            width: 100%;
            min-height: 100vh;
            padding: clamp(28px, 4.2vw, 64px);
            box-sizing: border-box;
        }

        .auth-logo {
            display: inline-flex;
            align-items: center;
            align-self: flex-start;
            gap: 13px;
            color: inherit;
            text-decoration: none;
        }

        .auth-logo-mark-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            min-width: 60px;
            overflow: hidden;
            border: 1px solid #e4ebf5;
            border-radius: 15px;
            background: #fff;
        }

        .auth-logo-mark {
            display: block;
            width: 48px;
            height: 42px;
            object-fit: contain;
        }

        .auth-logo-text {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .auth-brand-title {
            color: #14233b;
            font-size: 18px;
            font-weight: 750;
            line-height: 1.15;
            letter-spacing: -.025em;
        }

        .auth-brand-subtitle {
            color: #7b8ba3;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .35px;
        }

        .auth-brand-content {
            max-width: 520px;
            margin: auto 0;
            padding: 70px 0;
        }

        .auth-eyebrow {
            display: inline-flex;
            align-items: center;
            padding: 7px 10px;
            border: 1px solid #d8e5ff;
            border-radius: 7px;
            background: #f0f5ff;
            color: #245fe8;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .auth-brand-content h1 {
            margin: 23px 0 0;
            color: #14233b;
            font-size: clamp(38px, 4.1vw, 56px);
            font-weight: 760;
            line-height: 1.06;
            letter-spacing: -.055em;
        }

        .auth-brand-content h1 span { color: #2563eb; }

        .auth-brand-content p {
            max-width: 440px;
            margin: 20px 0 0;
            color: #5f7088;
            font-size: 15px;
            line-height: 1.75;
        }

        .auth-brand-footer {
            color: #8797ad;
            font-size: 10px;
            font-weight: 650;
            letter-spacing: .8px;
        }

        .auth-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            box-sizing: border-box;
            padding: clamp(24px, 5vw, 72px);
            background: #f8fafc;
        }

        .auth-card {
            width: 100%;
            max-width: 470px;
            box-sizing: border-box;
            padding: clamp(28px, 3.2vw, 42px);
            border: 1px solid #e3e9f2;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 16px 42px rgba(15, 35, 65, .055);
        }

        .auth-card input,
        .auth-card select,
        .auth-card textarea { box-sizing: border-box; }

        .auth-card label { color: #34445b; }

        /* Only the actual form submit controls receive primary button styling. */
        .auth-card .login-button,
        .auth-card .reset-button {
            min-height: 50px;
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

        .auth-card .login-button:hover,
        .auth-card .reset-button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 9px 22px rgba(37, 99, 235, .20);
        }

        .auth-footer {
            margin: 18px 0 0;
            color: #91a0b4;
            font-size: 10px;
            font-weight: 500;
            text-align: center;
        }

        @media (max-width: 900px) {
            .auth-shell { grid-template-columns: 1fr; }
            .auth-brand {
                min-height: auto;
                border-right: 0;
                border-bottom: 1px solid #e2e9f3;
            }
            .auth-brand-inner { min-height: auto; padding: 25px 30px 18px; }
            .auth-logo-mark-wrap { width: 52px; height: 52px; min-width: 52px; }
            .auth-logo-mark { width: 42px; height: 36px; }
            .auth-brand-content { margin: 34px 0 28px; padding: 0; }
            .auth-brand-content h1 { margin-top: 16px; font-size: 38px; }
            .auth-brand-content p { margin-top: 12px; font-size: 13px; }
            .auth-brand-footer { display: none; }
            .auth-content { min-height: auto; padding: 30px 20px 36px; }
            .auth-card { max-width: 490px; }
        }

        @media (max-width: 560px) {
            .auth-brand-inner { padding: 20px 20px 16px; }
            .auth-logo-mark-wrap { width: 46px; height: 46px; min-width: 46px; border-radius: 12px; }
            .auth-logo-mark { width: 38px; height: 32px; }
            .auth-brand-title { font-size: 16px; }
            .auth-brand-subtitle { font-size: 10px; }
            .auth-brand-content { margin: 27px 0 22px; }
            .auth-brand-content h1 { font-size: 32px; }
            .auth-brand-content p { max-width: 100%; font-size: 12px; line-height: 1.6; }
            .auth-eyebrow { font-size: 8px; }
            .auth-content { padding: 22px 14px 28px; }
            .auth-card { padding: 25px 20px; border-radius: 14px; }
        }
    </style>
</body>
</html>
