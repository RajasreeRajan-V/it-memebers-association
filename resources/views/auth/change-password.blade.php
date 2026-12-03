@extends('layouts.app') {{-- change to your layout --}}

@section('content')
<div class="cp-page">
    <div class="cp-card">

        <div class="cp-head">
            <span class="cp-head-icon"><i class="fa-solid fa-shield-halved"></i></span>
            <h1>Change Password</h1>
            <p>Use a strong password you don't use anywhere else.</p>
        </div>

        @if (session('status'))
            <div class="cp-alert cp-alert-success" role="status">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="cp-alert cp-alert-error" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>
                    <strong>Please fix the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}">
            @csrf
            @method('PUT')

            <div class="cp-field">
                <label for="current_password">Current Password</label>
                <div class="cp-input @error('current_password') has-error @enderror">
                    <i class="fa-solid fa-key cp-lead"></i>
                    <input type="password" id="current_password" name="current_password"
                           placeholder="Current password" required autocomplete="current-password">
                    <button type="button" class="cp-eye" data-target="current_password" aria-label="Show password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="cp-field">
                <label for="password">New Password</label>
                <div class="cp-input @error('password') has-error @enderror">
                    <i class="fa-solid fa-lock cp-lead"></i>
                    <input type="password" id="password" name="password"
                           placeholder="New password" required minlength="8" autocomplete="new-password">
                    <button type="button" class="cp-eye" data-target="password" aria-label="Show password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                <div class="cp-meter" aria-hidden="true"><span id="cpBar"></span></div>
                <small id="cpHint" class="cp-hint" aria-live="polite">Use at least 8 characters with letters and numbers.</small>
            </div>

            <div class="cp-field">
                <label for="password_confirmation">Confirm New Password</label>
                <div class="cp-input">
                    <i class="fa-solid fa-lock cp-lead"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Re-enter new password" required autocomplete="new-password">
                    <button type="button" class="cp-eye" data-target="password_confirmation" aria-label="Show password">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
                <small id="cpMatch" class="cp-hint" aria-live="polite"></small>
            </div>

            <div class="cp-actions">
                <a href="{{ url()->previous() }}" class="cp-btn cp-btn-ghost">Cancel</a>
                <button type="submit" class="cp-btn cp-btn-primary">Update Password</button>
            </div>
        </form>
    </div>
</div>

<style>
    .cp-page, .cp-page * { box-sizing: border-box; }
    .cp-page {
        --blue: #2563eb; --blue-dark: #1d4ed8; --ink: #111827; --muted: #6b7280; --line: #e5e7eb;
        width: 100%; max-width: 480px; margin: 0 auto; padding: 48px 16px 64px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }
    .cp-card {
        background: #fff; border: 1px solid var(--line); border-radius: 16px; padding: 32px;
        box-shadow: 0 12px 32px -12px rgba(17,24,39,.12);
    }
    .cp-head { text-align: center; margin-bottom: 28px; }
    .cp-head-icon {
        display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px;
        border-radius: 50%; background: #eff6ff; color: var(--blue); font-size: 22px; margin-bottom: 14px;
    }
    .cp-head h1 { margin: 0; font-size: 1.375rem; font-weight: 700; color: var(--ink); }
    .cp-head p { margin: 6px 0 0; font-size: .875rem; line-height: 1.5; color: var(--muted); }

    .cp-alert { display: flex; gap: 10px; padding: 12px 14px; border-radius: 10px; font-size: .8125rem; margin-bottom: 20px; }
    .cp-alert i { margin-top: 2px; }
    .cp-alert ul { margin: 4px 0 0; padding-left: 16px; list-style: disc; }
    .cp-alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; }
    .cp-alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

    .cp-field { margin-bottom: 20px; }
    .cp-field label { display: block; margin-bottom: 7px; font-size: .8125rem; font-weight: 600; color: #374151; }
    .cp-input {
        position: relative; display: flex; align-items: center; background: #fff;
        border: 1px solid #d1d5db; border-radius: 10px; transition: border-color .15s, box-shadow .15s;
    }
    .cp-input:focus-within { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
    .cp-input.has-error { border-color: #dc2626; }
    .cp-lead { position: absolute; left: 14px; color: #9ca3af; font-size: 14px; pointer-events: none; }
    .cp-input input {
        flex: 1; width: 100%; min-width: 0; height: 46px; border: 0; outline: 0; box-shadow: none; background: transparent;
        padding: 0 52px 0 40px; font-family: inherit; font-size: .875rem; color: var(--ink); text-overflow: ellipsis;
    }
    .cp-input input:focus { outline: 0; box-shadow: none; }
    .cp-input input::placeholder { color: #9ca3af; }
    .cp-eye {
        position: absolute; right: 6px; width: 34px; height: 34px; padding: 0; border: 0; border-radius: 8px;
        background: transparent; color: #6b7280; cursor: pointer;
    }
    .cp-eye:hover { background: #f3f4f6; color: var(--blue); }
    .cp-eye:focus-visible, .cp-btn:focus-visible { outline: 2px solid var(--blue); outline-offset: 2px; }

    .cp-meter { height: 4px; margin-top: 10px; border-radius: 99px; background: var(--line); overflow: hidden; }
    .cp-meter span { display: block; width: 0; height: 100%; transition: width .25s, background .25s; }
    .cp-hint { display: block; margin-top: 6px; font-size: .75rem; color: var(--muted); }
    .cp-hint:empty { display: none; }

    .cp-actions { display: flex; gap: 12px; margin-top: 28px; }
    .cp-btn {
        flex: 1; display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 16px;
        border-radius: 10px; font-family: inherit; font-size: .875rem; font-weight: 600; text-decoration: none; cursor: pointer;
        transition: background .15s;
    }
    .cp-btn-ghost { background: #fff; color: #374151; border: 1px solid #d1d5db; }
    .cp-btn-ghost:hover { background: #f9fafb; }
    .cp-btn-primary { background: var(--blue); color: #fff; border: 1px solid var(--blue); }
    .cp-btn-primary:hover { background: var(--blue-dark); }

    @media (max-width: 480px) {
        .cp-page { padding: 20px 12px 40px; }
        .cp-card { padding: 24px 16px; }
        .cp-input input { font-size: 16px; }
        .cp-input input::placeholder { font-size: 14px; }
        .cp-actions { flex-direction: column-reverse; }
        .cp-btn { flex: none; width: 100%; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.cp-eye').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    var pw = document.getElementById('password');
    var confirmPw = document.getElementById('password_confirmation');
    var bar = document.getElementById('cpBar');
    var hint = document.getElementById('cpHint');
    var match = document.getElementById('cpMatch');

    function checkStrength() {
        var v = pw.value, score = 0;
        if (v.length >= 8) score++;
        if (/[a-z]/.test(v) && /[A-Z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;

        var colors = ['#dc2626', '#dc2626', '#d97706', '#2563eb', '#16a34a'];
        var texts = ['Weak password', 'Weak password', 'Fair password', 'Good password', 'Strong password'];
        bar.style.width = v ? (score * 25) + '%' : '0';
        bar.style.background = colors[score];
        hint.textContent = v ? texts[score] : 'Use at least 8 characters with letters and numbers.';
    }

    function checkMatch() {
        if (!confirmPw.value) { match.textContent = ''; return; }
        var same = pw.value === confirmPw.value;
        match.textContent = same ? 'Passwords match' : 'Passwords do not match';
        match.style.color = same ? '#16a34a' : '#dc2626';
    }

    pw.addEventListener('input', function () { checkStrength(); checkMatch(); });
    confirmPw.addEventListener('input', checkMatch);
});
</script>
@endsection