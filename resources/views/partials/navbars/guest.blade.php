<header class="guest-site-header">

    {{-- ========================================================
         TOP BAR: LOGO + ACTIONS
    ========================================================= --}}
    <div class="guest-header-top">
        <div class="guest-container guest-top-inner">

            <a href="{{ route('home') }}" class="guest-logo" aria-label="Tech Leaders Network - Home">
                <img
                    src="{{ asset('assets/img/logo1.webp') }}"
                    alt="Tech Leaders Network"
                    class="guest-logo-image"
                >
            </a>

            <div class="guest-header-actions">

                <a href="{{ route('registration') }}" class="guest-membership-btn">
                    <i class="fa-solid fa-crown"></i>
                    <span>Membership</span>
                </a>

                <button type="button" id="loginBtn" class="guest-login-btn">
                    <i class="fa-regular fa-user"></i>
                    <span>Login</span>
                </button>

                <button
                    type="button"
                    class="guest-nav-toggle"
                    id="guestNavToggle"
                    aria-label="Toggle navigation"
                    aria-expanded="false"
                    aria-controls="guestHeaderBottom"
                >
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>

        </div>
    </div>


    {{-- ========================================================
         MAIN NAVIGATION
    ========================================================= --}}
    <div class="guest-header-bottom" id="guestHeaderBottom">
        <div class="guest-container">

            <nav class="guest-main-nav" id="guestMainNav" aria-label="Primary Navigation">

                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>

                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>About</span>
                </a>

                <a href="{{ route('FAQs') }}" class="{{ request()->routeIs('FAQs') ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-question"></i>
                    <span>FAQs</span>
                </a>

                <a href="{{ route('members') }}" class="{{ request()->routeIs('members') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>How to be a Member</span>
                </a>

                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">
                    <i class="fa-solid fa-envelope"></i>
                    <span>Contact</span>
                </a>

            </nav>

        </div>
    </div>

</header>


{{-- ============================================================
     LOGIN MODAL
============================================================ --}}
<div class="login-modal-overlay" id="loginModal">

    <div class="login-modal" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">

        <button type="button" class="modal-close" id="modalCloseBtn" aria-label="Close login">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="login-modal-container">

            {{-- LEFT: BRANDING --}}
            <div class="login-modal-branding">
                <div class="branding-scrim" aria-hidden="true"></div>

                <div class="branding-content">
                    <div class="branding-body">
                        <span class="branding-kicker">Member Portal</span>
                        <h2>Welcome Back</h2>

                        <p class="branding-subtitle">
                            Sign in to continue your professional journey and unlock exclusive opportunities.
                        </p>
                    </div>
                </div>
            </div>


            {{-- RIGHT: FORM --}}
            <div class="login-modal-form">
                <div class="login-form-wrapper">

                    <div class="login-form-brand">
                        <img
                            src="{{ asset('assets/img/logo1.webp') }}"
                            alt="Tech Leaders Network"
                            class="login-form-logo"
                        >
                    </div>

                    <div class="form-header-login">
                        <span class="form-header-pill">Account Access</span>
                        <h3 id="loginModalTitle">Sign In</h3>
                        <p>Enter your credentials to access your TLN portal</p>
                    </div>

                    {{-- SUCCESS --}}
                    @if (session('status'))
                        <div class="login-alert login-alert-success" role="status">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- VALIDATION ERRORS --}}
                   @if ($errors->login->any())
                    <div class="login-alert login-alert-error" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul>
                                @foreach ($errors->login->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                    {{-- SESSION ERROR --}}
                    @if (session('error'))
                        <div class="login-alert login-alert-error" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif


                    <form method="POST" action="{{ route('do_login') }}" class="login-form">

                        @csrf

                        {{-- EMAIL --}}
                        <div class="form-group-login">
                            <label class="form-label-login" for="loginEmail">Email Address</label>

                            <div class="input-wrapper-login">
                                <i class="fa-regular fa-envelope input-icon-login"></i>
                                <input
                                    type="email"
                                    name="email"
                                    id="loginEmail"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="your@email.com"
                                >
                            </div>

                            @error('email', 'login')
                                <span class="error-message-login">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- PASSWORD --}}
                        <div class="form-group-login">
                            <label class="form-label-login" for="loginPassword">Password</label>

                            <div class="input-wrapper-login">
                                <i class="fa-solid fa-lock input-icon-login"></i>
                                <input
                                    type="password"
                                    name="password"
                                    id="loginPassword"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Enter your password"
                                >
                                <button
                                    type="button"
                                    class="password-toggle"
                                    id="passwordToggle"
                                    aria-label="Show password"
                                >
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>

                            @error('password', 'login')
                                <span class="error-message-login">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- OPTIONS --}}
                        <div class="login-options-login">

                            <label class="checkbox-label-login">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span class="checkbox-custom-login"><i class="fa-solid fa-check"></i></span>
                                <span class="checkbox-text-login">Remember me</span>
                            </label>

                            <a href="{{ route('password.request') }}" class="forgot-link-login">
    Forgot Password?
</a>

                        </div>

                        {{-- SUBMIT --}}
                        <button type="submit" class="login-submit-btn-login">
                            <span>Sign In</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </button>

                        <p class="signup-text-login">
                            Don't have an account?
                            <a href="{{ route('registration') }}" class="signup-link-login">Create one now</a>
                        </p>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>


{{-- ============================================================
     CSS
============================================================ --}}
<style>

/* ------------------------------------------------------------
   DESIGN TOKENS
------------------------------------------------------------ */
.guest-site-header,
.login-modal-overlay {
    --tl-navy-900: #0f1d4a;
    --tl-navy-700: #1e3a8a;
    --tl-blue-600: #2f57c9;
    --tl-blue-500: #3b6be0;
    --tl-indigo:   #4f46e5;
    --tl-indigo-d: #4338ca;
    --tl-ink:      #111827;
    --tl-text:     #374151;
    --tl-muted:    #6b7280;
    --tl-line:     #e5e9f0;
    --tl-soft:     #f5f7fb;
    --tl-ring:     rgba(79, 70, 229, 0.18);
    font-family: 'Poppins', sans-serif;
}

.guest-site-header *,
.guest-site-header *::before,
.guest-site-header *::after,
.login-modal-overlay *,
.login-modal-overlay *::before,
.login-modal-overlay *::after {
    box-sizing: border-box;
}

.guest-site-header a:focus-visible,
.guest-site-header button:focus-visible,
.login-modal-overlay a:focus-visible,
.login-modal-overlay button:focus-visible {
    outline: 2px solid var(--tl-indigo);
    outline-offset: 2px;
}


/* ------------------------------------------------------------
   HEADER SHELL
------------------------------------------------------------ */
.guest-site-header {
    width: 100%;
    position: sticky;
    top: 0;
    z-index: 5000;
    background: #ffffff;
    box-shadow: 0 1px 0 var(--tl-line), 0 8px 24px rgba(15, 23, 42, 0.06);
}

.guest-container {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
    padding-left: 32px;
    padding-right: 32px;
}


/* ------------------------------------------------------------
   TOP BAR
------------------------------------------------------------ */
.guest-header-top {
    background: #ffffff;
}

.guest-top-inner {
    min-height: 96px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
}

.guest-logo {
    display: flex;
    align-items: center;
    flex: 0 1 auto;
    min-width: 0;
    text-decoration: none;
}

/* LOGO SIZE (increased) */
.guest-logo-image {
    width: 330px;
    max-width: 100%;
    height: auto;
    max-height: 82px;
    object-fit: contain;
    object-position: left center;
    display: block;
}

.guest-header-actions {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 12px;
    margin-left: auto;
}


/* BUTTONS */
.guest-membership-btn,
.guest-login-btn {
    min-height: 42px;
    padding: 0 22px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 999px;
    font-family: 'Poppins', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    letter-spacing: 0.1px;
    text-decoration: none;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease,
                border-color 0.2s ease, color 0.2s ease;
}

.guest-membership-btn i,
.guest-login-btn i {
    font-size: 13px;
}

.guest-membership-btn {
    color: #ffffff;
    border: 1px solid transparent;
    background: linear-gradient(135deg, var(--tl-indigo) 0%, var(--tl-blue-600) 100%);
    box-shadow: 0 6px 16px rgba(79, 70, 229, 0.25);
}

.guest-membership-btn:hover {
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 10px 22px rgba(79, 70, 229, 0.32);
}

.guest-login-btn {
    color: var(--tl-ink);
    background: #ffffff;
    border: 1.5px solid #d5dbe6;
}

.guest-login-btn:hover {
    color: var(--tl-indigo);
    border-color: var(--tl-indigo);
    background: #f7f6ff;
    transform: translateY(-1px);
}


/* ------------------------------------------------------------
   MAIN NAV BAR
------------------------------------------------------------ */
.guest-header-bottom {
    width: 100%;
    background: linear-gradient(90deg, var(--tl-navy-700) 0%, var(--tl-blue-600) 50%, var(--tl-navy-700) 100%);
    border-top: 1px solid rgba(255, 255, 255, 0.08);
}

.guest-main-nav {
    min-height: 56px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

.guest-main-nav a {
    position: relative;
    min-height: 40px;
    padding: 8px 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border-radius: 10px;
    color: rgba(255, 255, 255, 0.86);
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    white-space: nowrap;
    transition: background 0.2s ease, color 0.2s ease;
}

.guest-main-nav a i {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.65);
    transition: color 0.2s ease;
}

.guest-main-nav a:hover {
    color: #ffffff;
    background: rgba(255, 255, 255, 0.13);
}

.guest-main-nav a:hover i {
    color: #ffffff;
}

.guest-main-nav a.active {
    color: var(--tl-navy-900);
    background: #ffffff;
    font-weight: 600;
    box-shadow: 0 4px 14px rgba(8, 18, 60, 0.22);
}

.guest-main-nav a.active i {
    color: var(--tl-indigo);
}


/* ------------------------------------------------------------
   MOBILE TOGGLE
------------------------------------------------------------ */
.guest-nav-toggle {
    display: none;
    width: 42px;
    height: 42px;
    padding: 0;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border: 1.5px solid #d5dbe6;
    border-radius: 10px;
    background: #ffffff;
    cursor: pointer;
}

.guest-nav-toggle span {
    display: block;
    width: 20px;
    height: 2px;
    border-radius: 3px;
    background: var(--tl-text);
    transition: transform 0.25s ease, opacity 0.2s ease;
}

.guest-nav-toggle[aria-expanded="true"] span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.guest-nav-toggle[aria-expanded="true"] span:nth-child(2) { opacity: 0; }
.guest-nav-toggle[aria-expanded="true"] span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }


/* ------------------------------------------------------------
   LOGIN MODAL: OVERLAY + SHELL
------------------------------------------------------------ */
.login-modal-overlay {
    --tl-indigo: #2563eb;
    --tl-indigo-d: #1d4ed8;
    --tl-ring: rgba(37, 99, 235, 0.14);

    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(10, 18, 48, 0.66);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 99999;
}

.login-modal-overlay.visible {
    display: flex;
}

.login-modal {
    position: relative;
    width: 100%;
    max-width: 960px;
    max-height: calc(100vh - 32px);
    overflow-y: auto;
    background: #ffffff;
    border-radius: 24px;
    border: 1px solid rgba(255, 255, 255, 0.16);
    box-shadow: 0 36px 90px -16px rgba(10, 18, 48, 0.48);
    animation: loginModalOpen 0.35s ease;
}

@keyframes loginModalOpen {
    from { opacity: 0; transform: translateY(24px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

.modal-close {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e2e8f0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(6px);
    color: var(--tl-text);
    font-size: 16px;
    cursor: pointer;
    z-index: 20;
    transition: background 0.2s ease, transform 0.25s ease, color 0.2s ease, border-color 0.2s ease;
}

.modal-close:hover {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: var(--tl-indigo);
    transform: rotate(90deg);
}

.login-modal-container {
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    min-height: 500px;
}


/* ------------------------------------------------------------
   BRANDING PANEL (IMAGE SIDEBAR)
------------------------------------------------------------ */
.login-modal-branding {
    position: relative;
    padding: 36px 32px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    overflow: hidden;
    background:
        #0f172a
        url("{{ asset('assets/img/login-panel-bg.jpg') }}")
        center right / cover no-repeat;
    border-radius: 24px 0 0 24px;
}

.branding-scrim {
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(
        90deg,
        rgba(10, 17, 36, 0.88) 0%,
        rgba(10, 17, 36, 0.72) 42%,
        rgba(10, 17, 36, 0.20) 75%,
        rgba(10, 17, 36, 0.25) 100%
    ),
    linear-gradient(
        180deg,
        rgba(10, 17, 36, 0.35) 0%,
        transparent 35%,
        transparent 65%,
        rgba(10, 17, 36, 0.55) 100%
    );
}

.branding-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    max-width: 235px;
}

.branding-body {
    display: flex;
    flex-direction: column;
}

.branding-kicker {
    display: inline-flex;
    align-items: center;
    align-self: flex-start;
    margin-bottom: 12px;
    padding: 4px 11px;
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.40);
    border: 1px solid rgba(147, 197, 253, 0.45);
    color: #dbeafe;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.login-modal-branding h2 {
    margin: 0 0 10px;
    color: #ffffff;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.18;
    letter-spacing: -0.4px;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.5);
}

.branding-subtitle {
    max-width: 230px;
    margin: 0;
    color: rgba(241, 245, 249, 0.92);
    font-size: 13px;
    line-height: 1.6;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
}


/* ------------------------------------------------------------
   FORM PANEL
------------------------------------------------------------ */
.login-modal-form {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 24px 36px;
    background: #ffffff;
    border-radius: 0 24px 24px 0;
}

.login-form-wrapper {
    width: 100%;
    max-width: 365px;
}

.login-form-brand {
    display: flex;
    align-items: center;
    margin-bottom: 12px;
}

.login-form-logo {
    display: block;
    width: auto;
    height: 44px;
    max-width: 220px;
    object-fit: contain;
}

.form-header-login {
    margin-bottom: 16px;
}

.form-header-pill {
    display: inline-block;
    margin-bottom: 10px;
    padding: 4px 11px;
    border-radius: 999px;
    background: #eff6ff;
    border: 1px solid rgba(37, 99, 235, 0.18);
    color: #1d4ed8;
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.form-header-login h3 {
    margin: 0 0 6px;
    color: #0f172a;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: -0.3px;
}

.form-header-login p {
    margin: 0;
    color: var(--tl-muted);
    font-size: 13.5px;
}

.form-group-login {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 14px;
}

.form-label-login {
    color: #1f2937;
    font-size: 13px;
    font-weight: 600;
}

.input-wrapper-login {
    position: relative;
}

.input-icon-login {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #9aa3b5;
    font-size: 14px;
    pointer-events: none;
    transition: color 0.2s ease;
}

.input-wrapper-login:focus-within .input-icon-login {
    color: var(--tl-indigo);
}

.input-wrapper-login input {
    width: 100%;
    height: 44px;
    padding: 0 44px;
    border: 1.5px solid var(--tl-line);
    border-radius: 11px;
    outline: none;
    background: #fafbfd;
    color: var(--tl-ink);
    font-family: 'Poppins', sans-serif;
    font-size: 13.5px;
    transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
}

.input-wrapper-login input::placeholder {
    color: #a3abbb;
}

.input-wrapper-login input:focus {
    border-color: var(--tl-indigo);
    background: #ffffff;
    box-shadow: 0 0 0 4px var(--tl-ring);
}

.password-toggle {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 8px;
    background: transparent;
    color: #9aa3b5;
    font-size: 14px;
    cursor: pointer;
    transition: color 0.2s ease, background 0.2s ease;
}

.password-toggle:hover {
    color: var(--tl-indigo);
    background: #f1f0ff;
}

.error-message-login {
    color: #dc2626;
    font-size: 11.5px;
}


/* OPTIONS */
.login-options-login {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 2px 0 22px;
}

.checkbox-label-login {
    display: flex;
    align-items: center;
    gap: 9px;
    cursor: pointer;
}

.checkbox-label-login input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.checkbox-custom-login {
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid #cbd2df;
    border-radius: 5px;
    background: #ffffff;
    color: #ffffff;
    font-size: 10px;
    transition: background 0.2s ease, border-color 0.2s ease;
}

.checkbox-custom-login i {
    opacity: 0;
    transition: opacity 0.15s ease;
}

.checkbox-label-login input:checked + .checkbox-custom-login {
    background: var(--tl-indigo);
    border-color: var(--tl-indigo);
}

.checkbox-label-login input:checked + .checkbox-custom-login i {
    opacity: 1;
}

.checkbox-label-login input:focus-visible + .checkbox-custom-login {
    box-shadow: 0 0 0 4px var(--tl-ring);
}

.checkbox-text-login {
    color: var(--tl-muted);
    font-size: 12.5px;
}

.forgot-link-login {
    color: var(--tl-indigo);
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
}

.forgot-link-login:hover {
    color: var(--tl-indigo-d);
    text-decoration: underline;
}


/* SUBMIT */
.login-submit-btn-login {
    width: 100%;
    min-height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: none;
    border-radius: 12px;
    background: #2563eb;
    color: #ffffff;
    font-family: 'Poppins', sans-serif;
    font-size: 14.5px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.45);
    transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}

.login-submit-btn-login i {
    font-size: 13px;
    transition: transform 0.2s ease;
}

.login-submit-btn-login:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 14px 28px -6px rgba(37, 99, 235, 0.55);
}

.login-submit-btn-login:hover i {
    transform: translateX(3px);
}


/* SIGN UP */
.signup-text-login {
    margin: 16px 0 0;
    text-align: center;
    color: var(--tl-muted);
    font-size: 12.5px;
}

.signup-link-login {
    color: var(--tl-indigo);
    font-weight: 700;
    text-decoration: none;
}

.signup-link-login:hover {
    text-decoration: underline;
}


/* ALERTS */
.login-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    margin-bottom: 18px;
    border-radius: 10px;
    font-size: 12.5px;
    line-height: 1.5;
}

.login-alert > i {
    margin-top: 3px;
}

.login-alert-success {
    color: #166534;
    background: #ecf8f0;
    border: 1px solid #c3e6cf;
}

.login-alert-error {
    color: #b4233e;
    background: #fff1f3;
    border: 1px solid #f4cbd3;
}

.login-alert ul {
    margin: 4px 0 0;
    padding-left: 16px;
}


/* ------------------------------------------------------------
   RESPONSIVE: TABLET
------------------------------------------------------------ */
@media (max-width: 1100px) {

    .guest-container {
        padding-left: 24px;
        padding-right: 24px;
    }

    .guest-logo-image {
        width: 280px;
        max-height: 74px;
    }

    .guest-main-nav a {
        padding-left: 13px;
        padding-right: 13px;
        font-size: 12.5px;
    }
}


/* ------------------------------------------------------------
   RESPONSIVE: MOBILE
------------------------------------------------------------ */
@media (max-width: 768px) {

    .guest-top-inner {
        min-height: 80px;
        gap: 10px;
    }

    .guest-logo-image {
        width: 210px;
        max-height: 66px;
    }

    .guest-header-actions {
        gap: 8px;
    }

    .guest-membership-btn,
    .guest-login-btn {
        min-height: 38px;
        padding: 0 14px;
        font-size: 12px;
    }

    .guest-nav-toggle {
        display: flex;
    }

    .guest-header-bottom {
        display: none;
    }

    .guest-header-bottom.mobile-open {
        display: block;
    }

    .guest-main-nav {
        flex-direction: column;
        align-items: stretch;
        justify-content: flex-start;
        gap: 4px;
        padding: 12px 0 14px;
    }

    .guest-main-nav a {
        width: 100%;
        justify-content: flex-start;
        padding: 12px 16px;
        font-size: 13.5px;
    }

    /* modal */
    .login-modal {
        max-width: 520px;
    }

    .login-modal-container {
        grid-template-columns: 1fr;
        min-height: 0;
    }

    .login-modal-branding {
        min-height: auto;
        padding: 24px 24px 22px;
        border-radius: 24px 24px 0 0;
        justify-content: flex-start;
    }

    .branding-content {
        max-width: 100%;
    }

    .login-modal-form {
        padding: 24px 26px;
        border-radius: 0 0 24px 24px;
    }

    .login-form-brand {
        margin-bottom: 14px;
    }

    .login-form-logo {
        height: 46px;
        max-width: 215px;
    }

    /* Prevents iOS/Android from auto-zooming when a field is focused */
    .input-wrapper-login input {
        font-size: 16px;
    }
}


/* ------------------------------------------------------------
   RESPONSIVE: SMALL MOBILE
------------------------------------------------------------ */
@media (max-width: 560px) {

    .guest-container {
        padding-left: 14px;
        padding-right: 14px;
    }

    .guest-top-inner {
        min-height: 68px;
        gap: 8px;
    }

    .guest-logo-image {
        width: clamp(118px, 34vw, 160px);
        max-height: 48px;
    }

    .guest-membership-btn i,
    .guest-login-btn i {
        display: none;
    }

    .guest-header-actions {
        gap: 6px;
    }

    .guest-membership-btn,
    .guest-login-btn {
        min-height: 36px;
        padding: 0 11px;
        font-size: 11.5px;
        white-space: nowrap;
    }

    .guest-nav-toggle {
        width: 36px;
        height: 36px;
    }

    .login-modal-overlay {
        padding: 10px;
    }

    .login-modal {
        border-radius: 18px;
        max-height: 96vh;
    }

    .login-modal-branding {
        padding: 20px 20px 22px;
        min-height: auto;
        border-radius: 18px 18px 0 0;
    }

    .branding-content {
        gap: 8px;
    }

    .branding-kicker {
        display: none;
    }

    .login-modal-branding h2 {
        font-size: 22px;
        margin-bottom: 4px;
    }

    .branding-subtitle {
        margin-bottom: 0;
        font-size: 12px;
    }

    .login-modal-form {
        padding: 20px 18px 24px;
        border-radius: 0 0 18px 18px;
    }

    .login-form-brand {
        margin-bottom: 12px;
    }

    .login-form-logo {
        height: 38px;
        max-width: 185px;
    }

}


@media (max-width: 400px) {

    .guest-container {
        padding-left: 10px;
        padding-right: 10px;
    }

    .guest-top-inner {
        min-height: 64px;
        gap: 6px;
    }

    .guest-logo-image {
        width: clamp(102px, 31vw, 134px);
        max-height: 44px;
    }

    .guest-header-actions {
        gap: 5px;
    }

    .guest-membership-btn,
    .guest-login-btn {
        min-height: 34px;
        padding: 0 9px;
        font-size: 11px;
    }

    .guest-nav-toggle {
        width: 34px;
        height: 34px;
        gap: 4px;
    }

    .guest-nav-toggle span {
        width: 17px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .login-modal { animation: none; }
    .guest-site-header *,
    .login-modal-overlay * { transition: none !important; }
}

</style>


{{-- ============================================================
     JAVASCRIPT
============================================================ --}}
<script>

document.addEventListener('DOMContentLoaded', function () {

    /* ---------------- MOBILE NAVIGATION ---------------- */

    const guestSiteHeader   = document.querySelector('.guest-site-header');
    const guestNavToggle    = document.getElementById('guestNavToggle');
    const guestHeaderBottom = document.getElementById('guestHeaderBottom');

    function closeMobileNav() {
        if (guestHeaderBottom) guestHeaderBottom.classList.remove('mobile-open');
        if (guestNavToggle) guestNavToggle.setAttribute('aria-expanded', 'false');
    }

    if (guestNavToggle && guestHeaderBottom) {
        guestNavToggle.addEventListener('click', function () {
            const isOpen = guestHeaderBottom.classList.toggle('mobile-open');
            guestNavToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    document.querySelectorAll('.guest-main-nav a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                closeMobileNav();
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (window.innerWidth <= 768 && guestSiteHeader && guestHeaderBottom && guestHeaderBottom.classList.contains('mobile-open')) {
            if (!guestSiteHeader.contains(event.target)) {
                closeMobileNav();
            }
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeMobileNav();
        }
    });


    /* ---------------- LOGIN MODAL ---------------- */
    /* ---------------- LOGIN MODAL ---------------- */

    const loginBtn      = document.getElementById('loginBtn');
    const loginModal    = document.getElementById('loginModal');
    const modalCloseBtn = document.getElementById('modalCloseBtn');

    function showLoginModal() {
        if (!loginModal) return;

        loginModal.classList.add('visible');
        document.body.style.overflow = 'hidden';

        setTimeout(function () {
            const emailInput = loginModal.querySelector('input[name="email"]');
            if (emailInput) emailInput.focus();
        }, 300);
    }

    function clearLoginState() {
        if (!loginModal) return;

        // Remove server-rendered alerts (errors + status message)
        loginModal.querySelectorAll('.login-alert').forEach(function (el) {
            el.remove();
        });

        // Remove inline field errors
        loginModal.querySelectorAll('.error-message-login').forEach(function (el) {
            el.remove();
        });

        // Reset the form fields
        const form = loginModal.querySelector('form.login-form');
        if (form) {
            form.reset();

            const email    = form.querySelector('input[name="email"]');
            const pass     = form.querySelector('input[name="password"]');
            const remember = form.querySelector('input[name="remember"]');

            if (email) email.value = '';
            if (pass) {
                pass.value = '';
                pass.type = 'password';
            }
            if (remember) remember.checked = false;
        }

        // Reset the eye icon
        const toggle = document.getElementById('passwordToggle');
        if (toggle) {
            toggle.setAttribute('aria-label', 'Show password');
            const icon = toggle.querySelector('i');
            if (icon) icon.className = 'fa-regular fa-eye';
        }
    }

    function hideLoginModal() {
        if (!loginModal) return;

        loginModal.classList.remove('visible');
        document.body.style.overflow = '';

        clearLoginState();
    }

    if (loginBtn) {
        loginBtn.addEventListener('click', function (event) {
            event.preventDefault();
            showLoginModal();
        });
    }

    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', hideLoginModal);
    }

    if (loginModal) {
        loginModal.addEventListener('click', function (event) {
            if (event.target === loginModal) hideLoginModal();
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && loginModal && loginModal.classList.contains('visible')) {
            hideLoginModal();
        }
    });

    /* ---------------- PASSWORD SHOW / HIDE ---------------- */

    const passwordToggle = document.getElementById('passwordToggle');
    const loginPassword  = document.getElementById('loginPassword');

    if (passwordToggle && loginPassword) {
        passwordToggle.addEventListener('click', function () {
            const showing = loginPassword.type === 'text';
            const icon    = passwordToggle.querySelector('i');

            loginPassword.type = showing ? 'password' : 'text';
            passwordToggle.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');

            if (icon) {
                icon.className = showing ? 'fa-regular fa-eye' : 'fa-regular fa-eye-slash';
            }
        });
    }


    /* ---------------- OPEN LOGIN AFTER ERROR ---------------- */

    const shouldOpenLogin = @json(
        $errors->login->any() ||
        session('error') ||
        session('status') ||
        session('open_login_modal')
    );

    if (shouldOpenLogin) {
        showLoginModal();
    }

});

</script>