<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <title>Admin Login | Tech Leaders Network</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        /* =======================================================
           TECH LEADERS NETWORK — STANDARD ENTERPRISE LOGIN
        ======================================================= */

        :root {
            --tln-blue: #2563EB;
            --tln-blue-hover: #1D4ED8;
            --tln-blue-active: #1E40AF;
            --tln-blue-soft: #EFF6FF;
            --tln-navy: #0F172A;
            --tln-slate-dark: #1E293B;
            --tln-slate: #334155;
            --tln-muted: #64748B;
            --tln-border: #E2E8F0;
            --tln-border-focus: #2563EB;
            --tln-surface: #F8FAFC;
            --tln-card-bg: #FFFFFF;
            --tln-danger: #EF4444;
            --tln-success: #10B981;
            --tln-radius: 12px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            min-height: 100%;
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--tln-slate-dark);
            background: #F1F5F9;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        input, button, select, textarea {
            font-family: inherit;
        }

        /* ===== WRAPPER ===== */
        .tln-login-page {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            padding-top: max(32px, env(safe-area-inset-top));
            padding-bottom: max(32px, env(safe-area-inset-bottom));
            background:
                radial-gradient(ellipse 70% 60% at 20% 10%, rgba(37, 99, 235, 0.05), transparent 70%),
                #F1F5F9;
        }

        /* ===== MAIN CARD CONTAINER ===== */
        .tln-login-card {
            width: 100%;
            max-width: 1080px;
            min-height: 640px;
            display: grid;
            grid-template-columns: 1.12fr 1fr;
            background: var(--tln-card-bg);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 20px 45px -12px rgba(15, 23, 42, 0.10),
                0 0 0 1px rgba(226, 232, 240, 0.9);
            position: relative;
        }

        /* =======================================================
           LEFT SIDE: CRISP PHOTO SHOWCASE (MINIMAL NATURAL OVERLAY)
        ======================================================= */
        .tln-showcase-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 38px 38px 34px;
            background: url("{{ asset('assets/img/login-panel-bg.jpg') }}") center center / cover no-repeat;
            overflow: hidden;
        }

        /* Subtle single natural vignette: keeps the image clear, vibrant, and visible! */
        .tln-showcase-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(15, 23, 42, 0.40) 0%,
                rgba(15, 23, 42, 0.02) 28%,
                rgba(15, 23, 42, 0.15) 55%,
                rgba(15, 23, 42, 0.82) 100%
            );
            pointer-events: none;
            z-index: 1;
        }

        .tln-showcase-top,
        .tln-showcase-bottom {
            position: relative;
            z-index: 2;
        }

        /* Showcase Top Bar: Logo & Admin Pill */
        .tln-showcase-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .tln-showcase-logo-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
        }

        .tln-showcase-logo-img {
            height: 38px;
            width: auto;
            max-width: 240px;
            object-fit: contain;
            filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.35));
        }

        .tln-showcase-fallback-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 15px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4);
        }

        .tln-showcase-fallback-logo img {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #FFFFFF;
            padding: 4px;
        }

        .tln-showcase-portal-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #F8FAFC;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .tln-portal-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--tln-success);
            box-shadow: 0 0 8px var(--tln-success);
        }

        /* Showcase Bottom Caption Card: Elegant, Translucent & Legible */
        .tln-showcase-card {
            padding: 24px 26px;
            border-radius: 16px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            color: #FFFFFF;
        }

        .tln-card-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #38BDF8;
            margin-bottom: 8px;
        }

        .tln-card-title {
            font-size: 22px;
            font-weight: 700;
            line-height: 1.3;
            letter-spacing: -0.5px;
            color: #FFFFFF;
            margin-bottom: 8px;
        }

        .tln-card-text {
            font-size: 13px;
            line-height: 1.6;
            color: #CBD5E1;
            margin-bottom: 16px;
        }

        .tln-card-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .tln-card-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.14);
            font-size: 11.5px;
            font-weight: 600;
            color: #F1F5F9;
        }

        .tln-card-pill i {
            color: #38BDF8;
            font-size: 11px;
        }

        /* =======================================================
           RIGHT SIDE: CLEAN, STANDARD ENTERPRISE LOGIN FORM
        ======================================================= */
        .tln-form-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 54px 50px 42px;
            background: #FFFFFF;
        }

        .tln-form-inner {
            width: 100%;
            max-width: 410px;
            margin: 0 auto;
        }

        /* Header */
        .tln-form-header {
            margin-bottom: 28px;
        }

        .tln-badge-admin {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            background: var(--tln-blue-soft);
            border: 1px solid #DBEAFE;
            color: var(--tln-blue);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .tln-form-header h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--tln-navy);
            letter-spacing: -0.8px;
            line-height: 1.25;
            margin-bottom: 8px;
        }

        .tln-form-header p {
            font-size: 14px;
            line-height: 1.55;
            color: var(--tln-muted);
        }

        /* Alert error */
        .tln-alert-error {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            color: #991B1B;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        .tln-alert-error i {
            color: var(--tln-danger);
            font-size: 15px;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* Form elements */
        .tln-form-group {
            margin-bottom: 20px;
        }

        .tln-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .tln-label {
            font-size: 13px;
            font-weight: 600;
            color: #1E293B;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .tln-required {
            color: var(--tln-danger);
        }

        .tln-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .tln-input-icon {
            position: absolute;
            left: 15px;
            color: #94A3B8;
            font-size: 15px;
            pointer-events: none;
            transition: color 0.15s ease;
        }

        .tln-input {
            width: 100%;
            height: 48px;
            padding: 0 44px 0 44px;
            border: 1.5px solid var(--tln-border);
            border-radius: 10px;
            background: #FFFFFF;
            color: var(--tln-navy);
            font-size: 14.5px;
            font-weight: 500;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .tln-input::placeholder {
            color: #94A3B8;
            font-weight: 400;
        }

        .tln-input:hover {
            border-color: #CBD5E1;
        }

        .tln-input:focus {
            border-color: var(--tln-border-focus);
            box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.12);
        }

        .tln-input:focus ~ .tln-input-icon {
            color: var(--tln-blue);
        }

        .tln-input.is-invalid {
            border-color: var(--tln-danger);
            background: #FFFDFD;
        }

        .tln-input.is-invalid:focus {
            box-shadow: 0 0 0 3.5px rgba(239, 68, 68, 0.12);
        }

        .tln-error-text {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-top: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--tln-danger);
        }

        /* Password toggle */
        .tln-eye-toggle {
            position: absolute;
            right: 12px;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: none;
            border-radius: 6px;
            color: #94A3B8;
            cursor: pointer;
            font-size: 15px;
            transition: color 0.15s ease, background 0.15s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .tln-eye-toggle:hover {
            color: var(--tln-blue);
            background: #F1F5F9;
        }

        /* Remember & Forgot */
        .tln-options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin: 4px 0 22px;
        }

        .tln-checkbox-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }

        .tln-checkbox-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            accent-color: var(--tln-blue);
            cursor: pointer;
        }

        .tln-forgot-link {
            font-size: 13px;
            font-weight: 600;
            color: var(--tln-blue);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .tln-forgot-link:hover {
            color: var(--tln-blue-hover);
            text-decoration: underline;
        }

        /* Submit Button: Standard Solid Blue */
        .tln-submit-button {
            width: 100%;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: var(--tln-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.24);
            transition: background 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .tln-submit-button:hover {
            background: var(--tln-blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.32);
        }

        .tln-submit-button:active {
            background: var(--tln-blue-active);
            transform: translateY(0);
        }

        .tln-submit-button i {
            font-size: 13px;
            transition: transform 0.15s ease;
        }

        .tln-submit-button:hover i {
            transform: translateX(3px);
        }

        /* Security Note */
        .tln-security-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 22px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #F8FAFC;
            border: 1px solid #EDF2F7;
            font-size: 11.5px;
            color: #64748B;
        }

        .tln-security-note i {
            color: var(--tln-success);
            font-size: 13px;
            flex-shrink: 0;
        }

        /* Footer Return Link */
        .tln-footer-link-wrap {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #F1F5F9;
            text-align: center;
            font-size: 12px;
        }

        .tln-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #64748B;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .tln-back-link:hover {
            color: var(--tln-blue);
        }

        /* Mobile-only brand banner */
        .tln-mobile-brand-bar {
            display: none;
        }

        /* =======================================================
           RESPONSIVENESS (TABLETS & SMARTPHONES)
        ======================================================= */
        @media (max-width: 960px) {
            .tln-login-card {
                grid-template-columns: 1fr;
                max-width: 580px;
                min-height: auto;
            }

            .tln-showcase-panel {
                min-height: 320px;
                padding: 28px 28px 24px;
            }

            .tln-card-title {
                font-size: 20px;
            }

            .tln-form-section {
                padding: 42px 34px 32px;
            }
        }

        @media (max-width: 560px) {
            .tln-login-page {
                padding: 16px 12px;
                padding-top: max(16px, env(safe-area-inset-top));
                padding-bottom: max(16px, env(safe-area-inset-bottom));
            }

            .tln-login-card {
                border-radius: 16px;
            }

            .tln-showcase-panel {
                min-height: 250px;
                padding: 22px 18px 20px;
            }

            .tln-showcase-logo-img {
                height: 32px;
                max-width: 190px;
            }

            .tln-showcase-portal-pill {
                padding: 4px 10px;
                font-size: 10px;
            }

            .tln-showcase-card {
                padding: 16px 16px;
                border-radius: 12px;
            }

            .tln-card-title {
                font-size: 18px;
                margin-bottom: 6px;
            }

            .tln-card-text {
                font-size: 12px;
                margin-bottom: 12px;
                line-height: 1.5;
            }

            .tln-card-pill {
                font-size: 10.5px;
                padding: 4px 8px;
            }

            .tln-form-section {
                padding: 30px 20px 24px;
            }

            .tln-form-header {
                margin-bottom: 22px;
            }

            .tln-form-header h1 {
                font-size: 24px;
            }

            /* CRITICAL: Keep inputs at 16px font-size to prevent automatic Safari iPhone zoom */
            .tln-input,
            .tln-input::placeholder {
                font-size: 16px !important;
            }

            .tln-input {
                height: 48px;
            }

            .tln-submit-button {
                height: 48px;
            }
        }
    </style>
</head>

<body>

<div class="tln-login-page">

    <main class="tln-login-card">

        {{-- ===================================================
             LEFT PANEL: HIGH-RESOLUTION PHOTOGRAPHIC SHOWCASE
        =================================================== --}}
        <section class="tln-showcase-panel" aria-label="Tech Leaders Network Showcase">

            {{-- Top: Official Logo & Portal Badge --}}
            <div class="tln-showcase-top">
                <a href="{{ url('/') }}" class="tln-showcase-logo-link" title="Tech Leaders Network">
                    <img src="{{ asset('assets/img/logo-light.webp') }}"
                         alt="Tech Leaders Network"
                         class="tln-showcase-logo-img"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <div class="tln-showcase-fallback-logo" style="display: none;">
                        <img src="{{ asset('assets/img/logo.webp') }}" alt="TLN">
                        <span>Tech Leaders Network</span>
                    </div>
                </a>

                <div class="tln-showcase-portal-pill">
                    <span class="tln-portal-status-dot"></span>
                    <span>Admin Portal</span>
                </div>
            </div>

            {{-- Center space remains open so the corporate photograph is naturally visible! --}}

            {{-- Bottom: Clean Frosted Glass Summary Card --}}
            <div class="tln-showcase-bottom">
                <div class="tln-showcase-card">
                    <div class="tln-card-eyebrow">
                        <i class="fa-solid fa-shield-halved"></i>
                        Executive Administration
                    </div>

                    <h2 class="tln-card-title">
                        Connecting People. Creating Possibilities.
                    </h2>

                    <p class="tln-card-text">
                        Centralized governance, member operations, mentorship oversight, and community analytics unified in real time.
                    </p>

                    <div class="tln-card-pills">
                        <span class="tln-card-pill">
                            <i class="fa-solid fa-users"></i>
                            Member Management
                        </span>
                        <span class="tln-card-pill">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            Mentorship Hub
                        </span>
                        <span class="tln-card-pill">
                            <i class="fa-solid fa-chart-line"></i>
                            Operations
                        </span>
                    </div>
                </div>
            </div>

        </section>


        {{-- ===================================================
             RIGHT PANEL: CLEAN, STANDARD ENTERPRISE LOGIN FORM
        =================================================== --}}
        <section class="tln-form-section" aria-label="Administrator Sign In">

            <div class="tln-form-inner">

                <div class="tln-form-header">
                    <span class="tln-badge-admin">
                        <i class="fa-solid fa-user-shield"></i>
                        Administrator Access
                    </span>

                    <h1>Welcome back</h1>

                    <p>
                        Please enter your administrator credentials to access the management portal.
                    </p>
                </div>

                {{-- Validation Errors Alert --}}
                @if ($errors->any())
                    <div class="tln-alert-error" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.do.login') }}" novalidate>
                    @csrf

                    {{-- EMAIL FIELD --}}
                    <div class="tln-form-group">
                        <div class="tln-label-row">
                            <label for="email" class="tln-label">
                                Email Address <span class="tln-required">*</span>
                            </label>
                        </div>

                        <div class="tln-input-wrapper">
                            <i class="fa-regular fa-envelope tln-input-icon"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="tln-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="admin@example.com"
                                autocomplete="username"
                                autocapitalize="none"
                                spellcheck="false"
                                required
                                autofocus
                                aria-describedby="email-error"
                            >
                        </div>

                        @error('email')
                            <div class="tln-error-text" id="email-error">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- PASSWORD FIELD --}}
                    <div class="tln-form-group">
                        <div class="tln-label-row">
                            <label for="password" class="tln-label">
                                Password <span class="tln-required">*</span>
                            </label>
                        </div>

                        <div class="tln-input-wrapper">
                            <i class="fa-solid fa-lock tln-input-icon"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="tln-input @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                                aria-describedby="password-error"
                            >

                            <button
                                type="button"
                                class="tln-eye-toggle"
                                id="tlnLoginPasswordToggle"
                                aria-label="Toggle password visibility"
                                aria-pressed="false"
                                tabindex="0"
                            >
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>

                        @error('password')
                            <div class="tln-error-text" id="password-error">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    {{-- REMEMBER ME & FORGOT PASSWORD --}}
                    <div class="tln-options-row">
                        <label class="tln-checkbox-label">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >
                            <span>Remember my session</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="tln-forgot-link">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    {{-- SUBMIT BUTTON --}}
                    <button type="submit" class="tln-submit-button">
                        <span>Sign In to Dashboard</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                {{-- SECURITY NOTICE --}}
                <div class="tln-security-note">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>256-Bit SSL Encrypted Connection &bull; Authorized Admin Personnel Only</span>
                </div>

                {{-- FOOTER BACK LINK --}}
                <div class="tln-footer-link-wrap">
                    <a href="{{ url('/') }}" class="tln-back-link">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Return to main website</span>
                    </a>
                </div>

            </div>

        </section>

    </main>

</div>

{{-- SCRIPT: PASSWORD TOGGLE --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('tlnLoginPasswordToggle');

        if (passwordInput && toggleButton) {
            toggleButton.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';

                toggleButton.innerHTML = isPassword
                    ? '<i class="fa-regular fa-eye-slash"></i>'
                    : '<i class="fa-regular fa-eye"></i>';

                toggleButton.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                toggleButton.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            });
        }
    });
</script>

</body>
</html>
