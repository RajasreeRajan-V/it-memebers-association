{{-- resources/views/admin/settings/index.blade.php --}}
@extends('admin.layout.app')

@section('title', 'Settings')

@section('content')
@php
    // Open the tab that has errors / a success message, otherwise the first one
    $activeTab = 'username';

    if ($errors->getBag('email')->any() || session('email_success')) {
        $activeTab = 'email';
    } elseif ($errors->getBag('password')->any() || session('password_success')) {
        $activeTab = 'password';
    }

    $displayName = $admin->{$usernameColumn} ?? 'Admin';
    $initials = collect(preg_split('/\s+/', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp

<style>
    .st-page { --st-blue: #3376f2; --st-blue-dark: #2563eb; --st-blue-soft: #eef4ff; --st-border: #e5e7eb; --st-text: #0f172a; --st-muted: #64748b; --st-faint: #94a3b8; }
    .st-page, .st-page * { box-sizing: border-box; }
    .st-page { max-width: 1040px; font-family: 'Inter', 'Segoe UI', Arial, sans-serif; color: var(--st-text); }

    /* Header */
    .st-header { margin-bottom: 24px; }
    .st-crumbs { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: 12.5px; color: var(--st-faint); }
    .st-crumbs a { color: var(--st-muted); text-decoration: none; }
    .st-crumbs a:hover { color: var(--st-blue-dark); }
    .st-crumbs i { font-size: 9px; }
    .st-title { margin: 0 0 4px; font-size: 22px; font-weight: 700; letter-spacing: -.2px; }
    .st-sub { margin: 0; font-size: 13.5px; color: var(--st-muted); }

    /* Layout */
    .st-layout { display: grid; grid-template-columns: 290px minmax(0, 1fr); gap: 22px; align-items: start; }

    /* Profile card */
    .st-profile { background: #fff; border: 1px solid var(--st-border); border-radius: 14px; overflow: hidden; }
    .st-profile-top { padding: 28px 20px 22px; text-align: center; background: linear-gradient(180deg, var(--st-blue-soft) 0%, #fff 100%); }
    .st-avatar { display: inline-flex; align-items: center; justify-content: center; width: 76px; height: 76px; margin-bottom: 14px; color: #fff; font-size: 26px; font-weight: 700; background: linear-gradient(135deg, #3376f2, #2563eb); border: 4px solid #fff; border-radius: 50%; box-shadow: 0 6px 16px rgba(51, 118, 242, .28); }
    .st-profile-name { margin: 0 0 3px; font-size: 16px; font-weight: 700; word-break: break-word; }
    .st-profile-email { margin: 0 0 12px; font-size: 12.5px; color: var(--st-muted); word-break: break-all; }
    .st-role { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; font-size: 11.5px; font-weight: 600; color: var(--st-blue-dark); background: #fff; border: 1px solid #cfe0ff; border-radius: 20px; }
    .st-profile-meta { padding: 6px 20px 8px; border-top: 1px solid var(--st-border); }
    .st-meta-row { display: flex; align-items: center; gap: 10px; padding: 11px 0; font-size: 12.5px; color: var(--st-muted); }
    .st-meta-row + .st-meta-row { border-top: 1px dashed var(--st-border); }
    .st-meta-row i { width: 16px; color: var(--st-faint); text-align: center; }
    .st-meta-row strong { margin-left: auto; color: var(--st-text); font-weight: 600; }

    /* Panel */
    .st-panel { background: #fff; border: 1px solid var(--st-border); border-radius: 14px; overflow: hidden; }

    /* Tabs */
    .st-tabs { display: flex; gap: 4px; padding: 0 14px; overflow-x: auto; border-bottom: 1px solid var(--st-border); background: #fafbfd; scrollbar-width: none; }
    .st-tabs::-webkit-scrollbar { display: none; }
    .st-tab { display: inline-flex; align-items: center; gap: 8px; flex-shrink: 0; padding: 15px 14px; margin-bottom: -1px; color: var(--st-muted); font-family: inherit; font-size: 13px; font-weight: 600; white-space: nowrap; background: none; border: none; border-bottom: 2px solid transparent; cursor: pointer; transition: color .15s, border-color .15s; }
    .st-tab i { font-size: 13px; color: var(--st-faint); transition: color .15s; }
    .st-tab:hover { color: var(--st-blue-dark); }
    .st-tab.active { color: var(--st-blue-dark); border-bottom-color: var(--st-blue); }
    .st-tab.active i, .st-tab:hover i { color: var(--st-blue); }

    .st-pane { display: none; padding: 26px; }
    .st-pane.active { display: block; animation: stFade .2s ease; }
    @keyframes stFade { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: none; } }

    .st-pane-head { margin-bottom: 22px; padding-bottom: 18px; border-bottom: 1px solid #f1f5f9; }
    .st-pane-head h2 { margin: 0 0 4px; font-size: 16px; font-weight: 700; }
    .st-pane-head p { margin: 0; font-size: 13px; color: var(--st-muted); line-height: 1.5; }

    /* Alerts */
    .st-alert { display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; margin-bottom: 20px; font-size: 13px; line-height: 1.45; border-radius: 10px; }
    .st-alert i { margin-top: 2px; }
    .st-alert-success { color: #047857; background: #ecfdf5; border: 1px solid #a7f3d0; }

    /* Form */
    .st-form { max-width: 480px; }
    .st-field { margin-bottom: 18px; }
    .st-label { display: block; margin-bottom: 7px; color: #334155; font-size: 12.5px; font-weight: 600; }
    .st-control { position: relative; }
    .st-control > .st-icon { position: absolute; top: 50%; left: 13px; color: var(--st-faint); font-size: 13px; transform: translateY(-50%); pointer-events: none; transition: color .15s; }
    .st-input { width: 100%; height: 44px; padding: 0 42px 0 38px; color: var(--st-text); font-family: inherit; font-size: 13.5px; background: #fff; border: 1px solid #d9dee7; border-radius: 9px; outline: none; transition: border-color .15s, box-shadow .15s; }
    .st-input::placeholder { color: #b6c0cd; }
    .st-input:focus { border-color: var(--st-blue); box-shadow: 0 0 0 4px rgba(51, 118, 242, .12); }
    .st-control:focus-within > .st-icon { color: var(--st-blue); }
    .st-input.is-invalid { border-color: #f87171; }
    .st-input.is-invalid:focus { box-shadow: 0 0 0 4px rgba(239, 68, 68, .12); }
    .st-eye { position: absolute; top: 50%; right: 6px; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; color: var(--st-faint); background: none; border: none; border-radius: 7px; transform: translateY(-50%); cursor: pointer; transition: color .15s, background .15s; }
    .st-eye:hover { color: var(--st-blue-dark); background: var(--st-blue-soft); }
    .st-help { margin-top: 6px; font-size: 12px; color: var(--st-faint); }
    .st-error { display: flex; align-items: center; gap: 6px; margin-top: 6px; color: #dc2626; font-size: 12px; }

    .st-divider { height: 1px; margin: 24px 0; background: #f1f5f9; }

    /* Password strength */
    .st-strength { margin-top: 10px; }
    .st-strength-bars { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; }
    .st-strength-bars span { height: 5px; background: #e5e7eb; border-radius: 4px; transition: background .2s; }
    .st-strength-text { display: flex; justify-content: space-between; margin-top: 6px; font-size: 12px; color: var(--st-faint); }
    .st-strength-text b { font-weight: 600; }
    .st-rules { display: grid; grid-template-columns: 1fr 1fr; gap: 6px 14px; margin: 12px 0 0; padding: 0; list-style: none; }
    .st-rules li { display: flex; align-items: center; gap: 7px; font-size: 12px; color: var(--st-faint); transition: color .15s; }
    .st-rules li i { font-size: 11px; }
    .st-rules li.ok { color: #059669; }
    .st-match { margin-top: 6px; font-size: 12px; }

    /* Buttons */
    .st-actions { display: flex; align-items: center; gap: 12px; margin-top: 6px; }
    .st-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 42px; padding: 0 22px; color: #fff; font-family: inherit; font-size: 13.5px; font-weight: 600; background: var(--st-blue); border: none; border-radius: 9px; cursor: pointer; box-shadow: 0 1px 2px rgba(37, 99, 235, .25); transition: background .15s, transform .1s, box-shadow .15s; }
    .st-btn:hover { background: var(--st-blue-dark); box-shadow: 0 4px 12px rgba(37, 99, 235, .28); }
    .st-btn:active { transform: translateY(1px); }
    .st-btn[disabled] { opacity: .7; cursor: not-allowed; }
    .st-reset { height: 42px; padding: 0 18px; color: var(--st-muted); font-family: inherit; font-size: 13.5px; font-weight: 600; background: #fff; border: 1px solid #d9dee7; border-radius: 9px; cursor: pointer; transition: background .15s, color .15s; }
    .st-reset:hover { color: var(--st-text); background: #f8fafc; }

    /* Security note */
    .st-note { display: flex; gap: 12px; margin-top: 22px; padding: 14px 16px; font-size: 12.5px; line-height: 1.55; color: #475569; background: #f8fafc; border: 1px solid var(--st-border); border-radius: 10px; }
    .st-note i { margin-top: 2px; color: var(--st-blue); }

    @media (max-width: 991.98px) {
        .st-layout { grid-template-columns: 1fr; }
        .st-profile-top { padding: 22px 18px 18px; }
    }

    @media (max-width: 575.98px) {
        .st-pane { padding: 20px 16px; }
        .st-rules { grid-template-columns: 1fr; }
        .st-actions { flex-direction: column-reverse; align-items: stretch; }
        .st-btn, .st-reset { width: 100%; }
    }
</style>

<div class="st-page">

    {{-- Header --}}
    <div class="st-header">
        <div class="st-crumbs">
            <a href="{{ route('admin.admin-dashboard') }}">Dashboard</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Settings</span>
        </div>
        <h1 class="st-title">Account Settings</h1>
        <p class="st-sub">Manage your admin profile and keep your account secure.</p>
    </div>

    <div class="st-layout">

        {{-- Profile summary --}}
        <aside class="st-profile">
            <div class="st-profile-top">
                <div class="st-avatar">{{ $initials ?: 'A' }}</div>
                <h3 class="st-profile-name">{{ $displayName }}</h3>
                <p class="st-profile-email">{{ $admin->{$emailColumn} }}</p>
                <span class="st-role"><i class="fa-solid fa-shield-halved"></i> Administrator</span>
            </div>

            <div class="st-profile-meta">
                <div class="st-meta-row">
                    <i class="fa-regular fa-calendar"></i>
                    <span>Member since</span>
                    <strong>{{ optional($admin->created_at)->format('M Y') ?? '—' }}</strong>
                </div>
                <div class="st-meta-row">
                    <i class="fa-regular fa-clock"></i>
                    <span>Last updated</span>
                    <strong>{{ optional($admin->updated_at)->diffForHumans() ?? '—' }}</strong>
                </div>
            </div>
        </aside>

        {{-- Settings panel --}}
        <section class="st-panel">

            <div class="st-tabs" role="tablist">
                <button type="button" class="st-tab {{ $activeTab === 'username' ? 'active' : '' }}" data-tab="username" role="tab">
                    <i class="fa-regular fa-user"></i> User Name
                </button>
                <button type="button" class="st-tab {{ $activeTab === 'email' ? 'active' : '' }}" data-tab="email" role="tab">
                    <i class="fa-regular fa-envelope"></i> Email Address
                </button>
                <button type="button" class="st-tab {{ $activeTab === 'password' ? 'active' : '' }}" data-tab="password" role="tab">
                    <i class="fa-solid fa-lock"></i> Password
                </button>
            </div>

            {{-- User name --}}
            <div class="st-pane {{ $activeTab === 'username' ? 'active' : '' }}" id="pane-username" role="tabpanel">
                <div class="st-pane-head">
                    <h2>Change User Name</h2>
                    <p>This name is shown across the admin panel.</p>
                </div>

                @if(session('username_success'))
                    <div class="st-alert st-alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('username_success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.settings.username') }}" class="st-form" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="st-field">
                        <label class="st-label" for="username">New user name</label>
                        <div class="st-control">
                            <i class="fa-regular fa-user st-icon"></i>
                            <input type="text" id="username" name="username"
                                   class="st-input {{ $errors->getBag('username')->has('username') ? 'is-invalid' : '' }}"
                                   value="{{ old('username', $admin->{$usernameColumn}) }}"
                                   placeholder="Enter new user name" required>
                        </div>
                        @error('username', 'username')
                            <div class="st-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
                        @enderror
                        <div class="st-help">3–50 characters. Must be unique.</div>
                    </div>

                    <div class="st-field">
                        <label class="st-label" for="un_current_password">Current password</label>
                        <div class="st-control">
                            <i class="fa-solid fa-lock st-icon"></i>
                            <input type="password" id="un_current_password" name="current_password"
                                   class="st-input {{ $errors->getBag('username')->has('current_password') ? 'is-invalid' : '' }}"
                                   placeholder="Confirm with your password" autocomplete="current-password" required>
                            <button type="button" class="st-eye" data-toggle-pw="un_current_password" aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password', 'username')
                            <div class="st-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="st-actions">
                        <button type="submit" class="st-btn"><i class="fa-solid fa-check"></i> Save Changes</button>
                        <button type="reset" class="st-reset">Reset</button>
                    </div>
                </form>
            </div>

            {{-- Email --}}
            <div class="st-pane {{ $activeTab === 'email' ? 'active' : '' }}" id="pane-email" role="tabpanel">
                <div class="st-pane-head">
                    <h2>Change Email Address</h2>
                    <p>Use an address you can access. It may be used to sign in and for notifications.</p>
                </div>

                @if(session('email_success'))
                    <div class="st-alert st-alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('email_success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.settings.email') }}" class="st-form" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="st-field">
                        <label class="st-label" for="email">New email address</label>
                        <div class="st-control">
                            <i class="fa-regular fa-envelope st-icon"></i>
                            <input type="email" id="email" name="email"
                                   class="st-input {{ $errors->getBag('email')->has('email') ? 'is-invalid' : '' }}"
                                   value="{{ old('email', $admin->{$emailColumn}) }}"
                                   placeholder="name@example.com" autocomplete="email" required>
                        </div>
                        @error('email', 'email')
                            <div class="st-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="st-field">
                        <label class="st-label" for="em_current_password">Current password</label>
                        <div class="st-control">
                            <i class="fa-solid fa-lock st-icon"></i>
                            <input type="password" id="em_current_password" name="current_password"
                                   class="st-input {{ $errors->getBag('email')->has('current_password') ? 'is-invalid' : '' }}"
                                   placeholder="Confirm with your password" autocomplete="current-password" required>
                            <button type="button" class="st-eye" data-toggle-pw="em_current_password" aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password', 'email')
                            <div class="st-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="st-actions">
                        <button type="submit" class="st-btn"><i class="fa-solid fa-check"></i> Save Changes</button>
                        <button type="reset" class="st-reset">Reset</button>
                    </div>
                </form>
            </div>

            {{-- Password --}}
            <div class="st-pane {{ $activeTab === 'password' ? 'active' : '' }}" id="pane-password" role="tabpanel">
                <div class="st-pane-head">
                    <h2>Change Password</h2>
                    <p>Choose a strong password that you don't use on other websites.</p>
                </div>

                @if(session('password_success'))
                    <div class="st-alert st-alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('password_success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.settings.password') }}" class="st-form" id="passwordForm" autocomplete="off">
                    @csrf
                    @method('PUT')

                    <div class="st-field">
                        <label class="st-label" for="pw_current">Current password</label>
                        <div class="st-control">
                            <i class="fa-solid fa-lock st-icon"></i>
                            <input type="password" id="pw_current" name="current_password"
                                   class="st-input {{ $errors->getBag('password')->has('current_password') ? 'is-invalid' : '' }}"
                                   placeholder="Enter current password" autocomplete="current-password" required>
                            <button type="button" class="st-eye" data-toggle-pw="pw_current" aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password', 'password')
                            <div class="st-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="st-divider"></div>

                    <div class="st-field">
                        <label class="st-label" for="pw_new">New password</label>
                        <div class="st-control">
                            <i class="fa-solid fa-key st-icon"></i>
                            <input type="password" id="pw_new" name="password"
                                   class="st-input {{ $errors->getBag('password')->has('password') ? 'is-invalid' : '' }}"
                                   placeholder="Enter new password" autocomplete="new-password" required>
                            <button type="button" class="st-eye" data-toggle-pw="pw_new" aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        @error('password', 'password')
                            <div class="st-error"><i class="fa-solid fa-circle-exclamation"></i>{{ $message }}</div>
                        @enderror

                        <div class="st-strength">
                            <div class="st-strength-bars" id="strengthBars">
                                <span></span><span></span><span></span><span></span>
                            </div>
                            <div class="st-strength-text">
                                <span>Password strength</span>
                                <b id="strengthLabel">—</b>
                            </div>
                            <ul class="st-rules" id="pwRules">
                                <li data-rule="length"><i class="fa-regular fa-circle"></i> At least 8 characters</li>
                                <li data-rule="letter"><i class="fa-regular fa-circle"></i> Contains a letter</li>
                                <li data-rule="number"><i class="fa-regular fa-circle"></i> Contains a number</li>
                                <li data-rule="mixed"><i class="fa-regular fa-circle"></i> Upper &amp; lower case</li>
                            </ul>
                        </div>
                    </div>

                    <div class="st-field">
                        <label class="st-label" for="pw_confirm">Confirm new password</label>
                        <div class="st-control">
                            <i class="fa-solid fa-key st-icon"></i>
                            <input type="password" id="pw_confirm" name="password_confirmation"
                                   class="st-input" placeholder="Re-enter new password"
                                   autocomplete="new-password" required>
                            <button type="button" class="st-eye" data-toggle-pw="pw_confirm" aria-label="Show password">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                        <div class="st-match" id="pwMatch"></div>
                    </div>

                    <div class="st-actions">
                        <button type="submit" class="st-btn"><i class="fa-solid fa-shield-halved"></i> Update Password</button>
                        <button type="reset" class="st-reset" id="pwReset">Reset</button>
                    </div>

                    <div class="st-note">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>After changing your password, your other signed-in devices will be logged out. This device stays signed in.</span>
                    </div>
                </form>
            </div>

        </section>
    </div>
</div>

<script>
(function () {
    // Tabs
    var tabs  = document.querySelectorAll('.st-tab');
    var panes = document.querySelectorAll('.st-pane');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            var target = tab.dataset.tab;
            tabs.forEach(function (t) { t.classList.toggle('active', t === tab); });
            panes.forEach(function (p) { p.classList.toggle('active', p.id === 'pane-' + target); });
        });
    });

    // Show / hide password
    document.querySelectorAll('[data-toggle-pw]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePw);
            var show  = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    });

    // Password strength + match
    var pw      = document.getElementById('pw_new');
    var confirm = document.getElementById('pw_confirm');
    var bars    = document.querySelectorAll('#strengthBars span');
    var label   = document.getElementById('strengthLabel');
    var rules   = document.querySelectorAll('#pwRules li');
    var matchEl = document.getElementById('pwMatch');

    var levels = [
        { text: '—',      color: '#e5e7eb' },
        { text: 'Weak',   color: '#ef4444' },
        { text: 'Fair',   color: '#f59e0b' },
        { text: 'Good',   color: '#3b82f6' },
        { text: 'Strong', color: '#10b981' }
    ];

    function checkStrength() {
        var v = pw.value;
        var results = {
            length: v.length >= 8,
            letter: /[A-Za-z]/.test(v),
            number: /\d/.test(v),
            mixed:  /[a-z]/.test(v) && /[A-Z]/.test(v)
        };

        var score = 0;
        rules.forEach(function (li) {
            var ok = results[li.dataset.rule];
            li.classList.toggle('ok', ok);
            li.querySelector('i').className = ok ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle';
            if (ok) score++;
        });

        if (!v) score = 0;
        var level = levels[score];

        bars.forEach(function (bar, i) {
            bar.style.background = i < score ? level.color : '#e5e7eb';
        });

        label.textContent = level.text;
        label.style.color = score ? level.color : '';
        checkMatch();
    }

    function checkMatch() {
        if (!confirm.value) { matchEl.textContent = ''; return; }
        var ok = pw.value === confirm.value;
        matchEl.innerHTML = ok
            ? '<i class="fa-solid fa-circle-check"></i> Passwords match'
            : '<i class="fa-solid fa-circle-xmark"></i> Passwords do not match';
        matchEl.style.color = ok ? '#059669' : '#dc2626';
    }

    if (pw && confirm) {
        pw.addEventListener('input', checkStrength);
        confirm.addEventListener('input', checkMatch);

        document.getElementById('pwReset').addEventListener('click', function () {
            setTimeout(checkStrength, 0);
        });
    }

    // Prevent double submit
    document.querySelectorAll('.st-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            var btn = form.querySelector('.st-btn');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';
            }
        });
    });
})();
</script>
@endsection