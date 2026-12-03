@extends('layouts.app')

@php($portal = 'student')

@section('title', $session->topic)

@section('content')

<style>
    /* =========================================================
       STUDENT SESSION DETAIL ¡ª SCOPED STYLES
       Everything lives under .session-page so nothing leaks
       into the rest of the app.
    ========================================================= */

    .session-page {
        --sp-primary: #2f6fed;
        --sp-primary-dark: #2159c9;
        --sp-primary-soft: #eef4ff;
        --sp-purple: #7c4dff;
        --sp-purple-soft: #f3efff;
        --sp-green: #16a05a;
        --sp-green-soft: #eaf8f0;
        --sp-amber: #b4690e;
        --sp-amber-soft: #fff4e5;
        --sp-star: #f5a524;
        --sp-text: #1b2a41;
        --sp-text-2: #4a5a73;
        --sp-muted: #7b879b;
        --sp-border: #e6eaf1;
        --sp-bg: #f6f8fb;

        width: 100%;
        min-height: calc(100vh - 130px);
        padding: 28px 0 64px;
        background: var(--sp-bg);
        color: var(--sp-text);
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        font-size: 15px;
        -webkit-text-size-adjust: 100%;
    }

    .session-page *,
    .session-page *::before,
    .session-page *::after {
        box-sizing: border-box;
    }

    .session-page .sp-container {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ---------- Back link ---------- */

    .session-page .sp-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        color: var(--sp-muted);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: color .15s, transform .15s;
    }

    .session-page .sp-back:hover {
        color: var(--sp-primary);
        transform: translateX(-2px);
    }

    /* ---------- Cards ---------- */

    .session-page .sp-card {
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid var(--sp-border);
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(20, 40, 80, .04), 0 8px 24px rgba(20, 40, 80, .04);
    }

    .session-page .sp-card:last-child {
        margin-bottom: 0;
    }

    .session-page .sp-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 28px;
        border-bottom: 1px solid var(--sp-border);
    }

    .session-page .sp-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        font-size: 16px;
    }

    .session-page .sp-card-icon.amber {
        background: var(--sp-amber-soft);
        color: var(--sp-star);
    }

    .session-page .sp-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        line-height: 1.3;
    }

    .session-page .sp-card-subtitle {
        margin: 3px 0 0;
        color: var(--sp-muted);
        font-size: 13.5px;
        line-height: 1.5;
    }

    .session-page .sp-card-body {
        padding: 28px;
    }

    /* =========================================================
       HERO
    ========================================================= */

    .session-page .sp-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid var(--sp-border);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(20, 40, 80, .04), 0 12px 32px rgba(20, 40, 80, .06);
    }

    .session-page .sp-hero::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 4px;
        background: linear-gradient(90deg, var(--sp-primary), var(--sp-purple));
    }

    .session-page .sp-hero.is-completed::before {
        background: linear-gradient(90deg, #16a05a, #3cc884);
    }

    .session-page .sp-hero-main {
        padding: 40px 40px 34px;
    }

    .session-page .sp-hero-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px;
    }

    .session-page .sp-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        font-size: 13px;
        font-weight: 600;
    }

    .session-page .sp-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }

    .session-page .sp-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .session-page .sp-status.completed {
        background: var(--sp-green-soft);
        color: var(--sp-green);
    }

    .session-page .sp-status.scheduled {
        background: var(--sp-purple-soft);
        color: var(--sp-purple);
    }

    .session-page .sp-status.other {
        background: var(--sp-amber-soft);
        color: var(--sp-amber);
    }

    .session-page .sp-hero-title {
        max-width: 760px;
        margin: 0 0 20px;
        font-size: clamp(26px, 3.4vw, 36px);
        font-weight: 800;
        line-height: 1.22;
        letter-spacing: -.6px;
        overflow-wrap: anywhere;
    }

    .session-page .sp-hero-mentor {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--sp-text-2);
        font-size: 15px;
    }

    .session-page .sp-avatar-sm {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--sp-primary), var(--sp-purple));
        color: #fff;
        font-size: 15px;
        font-weight: 700;
    }

    .session-page .sp-hero-mentor strong {
        color: var(--sp-text);
        font-weight: 700;
    }

    /* info strip */

    .session-page .sp-info-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        border-top: 1px solid var(--sp-border);
        background: #fbfcfe;
    }

    .session-page .sp-info {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 28px;
        border-right: 1px solid var(--sp-border);
    }

    .session-page .sp-info:last-child {
        border-right: 0;
    }

    .session-page .sp-info-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #fff;
        border: 1px solid var(--sp-border);
        color: var(--sp-primary);
        font-size: 15px;
    }

    .session-page .sp-info-label {
        margin-bottom: 2px;
        color: var(--sp-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    .session-page .sp-info-value {
        font-size: 15px;
        font-weight: 700;
        line-height: 1.3;
    }

    /* =========================================================
       LAYOUT
    ========================================================= */

    .session-page .sp-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }

    .session-page .sp-sidebar {
        position: sticky;
        top: 24px;
    }

    /* ---------- Agenda ---------- */

    .session-page .sp-text-block {
        margin: 0;
        color: var(--sp-text-2);
        font-size: 15px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* ---------- Takeaways ---------- */

    .session-page .sp-note {
        display: flex;
        gap: 16px;
        padding: 24px 0;
        border-bottom: 1px solid var(--sp-border);
    }

    .session-page .sp-note:first-child {
        padding-top: 0;
    }

    .session-page .sp-note:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .session-page .sp-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        font-size: 14px;
    }

    .session-page .sp-note-icon.amber {
        background: var(--sp-amber-soft);
        color: var(--sp-amber);
    }

    .session-page .sp-note-icon.purple {
        background: var(--sp-purple-soft);
        color: var(--sp-purple);
    }

    .session-page .sp-note-content {
        flex: 1;
        min-width: 0;
    }

    .session-page .sp-note-title {
        margin: 0 0 8px;
        font-size: 15px;
        font-weight: 700;
    }

    /* =========================================================
       FEEDBACK FORM
    ========================================================= */

    .session-page .sp-field {
        margin-bottom: 24px;
    }

    .session-page .sp-label {
        display: block;
        margin-bottom: 10px;
        color: var(--sp-text);
        font-size: 14px;
        font-weight: 600;
    }

    .session-page .sp-label .optional {
        color: var(--sp-muted);
        font-weight: 400;
    }

    /* star picker (CSS only, radios stay in the form) */

    .session-page .sp-stars {
        display: inline-flex;
        flex-direction: row-reverse;
        gap: 6px;
    }

    .session-page .sp-stars input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
        pointer-events: none;
    }

    .session-page .sp-stars label {
        margin: 0;
        color: #d5dbe6;
        font-size: 32px;
        line-height: 1;
        cursor: pointer;
        transition: color .15s, transform .15s;
    }

    .session-page .sp-stars label:hover {
        transform: scale(1.12);
    }

    .session-page .sp-stars input:checked ~ label,
    .session-page .sp-stars label:hover,
    .session-page .sp-stars label:hover ~ label {
        color: var(--sp-star);
    }

    .session-page .sp-stars input:focus-visible + label {
        outline: 3px solid rgba(47, 111, 237, .3);
        outline-offset: 3px;
        border-radius: 4px;
    }

    .session-page .sp-textarea {
        width: 100%;
        min-height: 140px;
        padding: 14px 16px;
        border: 1px solid #d9e0ec;
        border-radius: 12px;
        background: #fff;
        color: var(--sp-text);
        font-family: inherit;
        font-size: 15px;
        line-height: 1.7;
        resize: vertical;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
    }

    .session-page .sp-textarea::placeholder {
        color: #a3adbd;
    }

    .session-page .sp-textarea:hover {
        border-color: #c4cfe0;
    }

    .session-page .sp-textarea:focus {
        border-color: var(--sp-primary);
        box-shadow: 0 0 0 4px rgba(47, 111, 237, .1);
    }

    .session-page .sp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 48px;
        padding: 0 26px;
        border: 0;
        border-radius: 12px;
        background: var(--sp-primary);
        color: #fff;
        font-family: inherit;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(47, 111, 237, .22);
        transition: background .15s, transform .15s, box-shadow .15s;
    }

    .session-page .sp-btn:hover {
        background: var(--sp-primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(47, 111, 237, .28);
    }

    .session-page .sp-btn:focus-visible {
        outline: 3px solid rgba(47, 111, 237, .35);
        outline-offset: 3px;
    }

    /* =========================================================
       SIDEBAR
    ========================================================= */

    .session-page .sp-mentor {
        padding: 32px 24px;
        text-align: center;
    }

    .session-page .sp-avatar-lg {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--sp-primary), var(--sp-purple));
        color: #fff;
        font-size: 30px;
        font-weight: 700;
        box-shadow: 0 10px 24px rgba(47, 111, 237, .25);
    }

    .session-page .sp-mentor-name {
        margin: 0 0 4px;
        font-size: 18px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .session-page .sp-mentor-role {
        margin: 0 0 16px;
        color: var(--sp-muted);
        font-size: 14px;
    }

    .session-page .sp-mentor-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: var(--sp-green-soft);
        color: var(--sp-green);
        font-size: 13px;
        font-weight: 600;
    }

    .session-page .sp-mentor-badge::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .session-page .sp-side-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 18px;
        font-size: 15px;
        font-weight: 700;
    }

    .session-page .sp-side-title i {
        color: var(--sp-star);
    }

    .session-page .sp-score {
        text-align: center;
    }

    .session-page .sp-score-number {
        margin-bottom: 8px;
        font-size: 36px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -1px;
    }

    .session-page .sp-score-number span {
        color: var(--sp-muted);
        font-size: 18px;
        font-weight: 600;
    }

    .session-page .sp-score-stars {
        display: flex;
        justify-content: center;
        gap: 4px;
        margin-bottom: 14px;
        font-size: 18px;
    }

    .session-page .sp-score-stars .on {
        color: var(--sp-star);
    }

    .session-page .sp-score-stars .off {
        color: #dde2eb;
    }

    .session-page .sp-submitted {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--sp-green);
        font-size: 14px;
        font-weight: 600;
    }

    .session-page .sp-empty {
        padding: 6px 0;
        color: var(--sp-muted);
        font-size: 14px;
        line-height: 1.7;
        text-align: center;
    }

    .session-page .sp-empty i {
        display: block;
        margin-bottom: 10px;
        color: var(--sp-star);
        font-size: 28px;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1024px) {
        .session-page .sp-layout {
            grid-template-columns: 1fr;
        }

        .session-page .sp-sidebar {
            position: static;
        }

        .session-page .sp-info-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .session-page .sp-info:nth-child(2) {
            border-right: 0;
        }

        .session-page .sp-info:nth-child(-n+2) {
            border-bottom: 1px solid var(--sp-border);
        }
    }

    @media (max-width: 768px) {
        /* 16px stops iOS Safari from zooming into fields */
        .session-page .sp-textarea {
            font-size: 16px;
        }

        .session-page .sp-container {
            padding: 0 16px;
        }

        .session-page .sp-hero-main {
            padding: 30px 22px 26px;
        }

        .session-page .sp-card-header {
            padding: 18px 20px;
        }

        .session-page .sp-card-body {
            padding: 22px 20px;
        }
    }

    @media (max-width: 560px) {
        .session-page {
            padding: 20px 0 40px;
        }

        .session-page .sp-hero-title {
            font-size: 24px;
        }

        .session-page .sp-info {
            padding: 16px 18px;
            gap: 12px;
        }

        .session-page .sp-info-icon {
            flex-basis: 36px;
            width: 36px;
            height: 36px;
        }

        .session-page .sp-info-value {
            font-size: 14px;
        }

        .session-page .sp-note {
            gap: 12px;
        }

        .session-page .sp-stars label {
            font-size: 36px;
        }

        .session-page .sp-btn {
            width: 100%;
        }
    }
</style>

<div class="session-page">
    <div class="sp-container">

        {{-- BACK --}}
        <a href="{{ route('student.sessions.upcoming') }}" class="sp-back">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Sessions
        </a>


        {{-- HERO --}}
        <section class="sp-hero {{ $session->status === 'completed' ? 'is-completed' : '' }}">

            <div class="sp-hero-main">

                <div class="sp-hero-tags">
                    <span class="sp-tag">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Mentorship Session
                    </span>

                    @if($session->status === 'completed')
                        <span class="sp-status completed">Completed</span>
                    @elseif(in_array($session->status, ['scheduled', 'confirmed']))
                        <span class="sp-status scheduled">{{ ucfirst($session->status) }}</span>
                    @else
                        <span class="sp-status other">{{ ucfirst($session->status) }}</span>
                    @endif
                </div>

                <h1 class="sp-hero-title">{{ $session->topic }}</h1>

                <div class="sp-hero-mentor">
                    <span class="sp-avatar-sm">
                        {{ strtoupper(substr($session->mentor->name, 0, 1)) }}
                    </span>
                    <span>
                        Session with <strong>{{ $session->mentor->name }}</strong>
                    </span>
                </div>

            </div>

            <div class="sp-info-strip">

                <div class="sp-info">
                    <span class="sp-info-icon"><i class="fa-regular fa-calendar"></i></span>
                    <div>
                        <div class="sp-info-label">Date</div>
                        <div class="sp-info-value">{{ $session->session_date->format('d M Y') }}</div>
                    </div>
                </div>

                <div class="sp-info">
                    <span class="sp-info-icon"><i class="fa-regular fa-clock"></i></span>
                    <div>
                        <div class="sp-info-label">Start time</div>
                        <div class="sp-info-value">
                            {{ \Carbon\Carbon::parse($session->start_time)->format('h:i A') }}
                        </div>
                    </div>
                </div>

                <div class="sp-info">
                    <span class="sp-info-icon"><i class="fa-regular fa-hourglass-half"></i></span>
                    <div>
                        <div class="sp-info-label">Duration</div>
                        <div class="sp-info-value">{{ $session->duration_minutes }} minutes</div>
                    </div>
                </div>

                <div class="sp-info">
                    <span class="sp-info-icon"><i class="fa-solid fa-video"></i></span>
                    <div>
                        <div class="sp-info-label">Meeting type</div>
                        <div class="sp-info-value">{{ ucfirst($session->meeting_type) }}</div>
                    </div>
                </div>

            </div>

        </section>


        {{-- MAIN LAYOUT --}}
        <div class="sp-layout">

            {{-- LEFT CONTENT --}}
            <div>

                {{-- AGENDA --}}
                @if($session->agenda)
                    <div class="sp-card">
                        <div class="sp-card-header">
                            <span class="sp-card-icon"><i class="fa-solid fa-list-check"></i></span>
                            <div>
                                <h2 class="sp-card-title">Session Agenda</h2>
                                <p class="sp-card-subtitle">Topics covered during this session</p>
                            </div>
                        </div>

                        <div class="sp-card-body">
                            <p class="sp-text-block">{{ $session->agenda }}</p>
                        </div>
                    </div>
                @endif


                {{-- COMPLETED SESSION CONTENT --}}
                @if($session->status === 'completed')

                    @if($session->mentor_notes || $session->homework || $session->resources)
                        <div class="sp-card">
                            <div class="sp-card-header">
                                <span class="sp-card-icon"><i class="fa-solid fa-file-lines"></i></span>
                                <div>
                                    <h2 class="sp-card-title">Session Takeaways</h2>
                                    <p class="sp-card-subtitle">Notes and resources shared by your mentor</p>
                                </div>
                            </div>

                            <div class="sp-card-body">

                                @if($session->mentor_notes)
                                    <div class="sp-note">
                                        <span class="sp-note-icon"><i class="fa-solid fa-note-sticky"></i></span>
                                        <div class="sp-note-content">
                                            <h3 class="sp-note-title">Mentor Notes</h3>
                                            <p class="sp-text-block">{{ $session->mentor_notes }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($session->homework)
                                    <div class="sp-note">
                                        <span class="sp-note-icon amber"><i class="fa-solid fa-list-check"></i></span>
                                        <div class="sp-note-content">
                                            <h3 class="sp-note-title">Homework / Action Items</h3>
                                            <p class="sp-text-block">{{ $session->homework }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($session->resources)
                                    <div class="sp-note">
                                        <span class="sp-note-icon purple"><i class="fa-solid fa-book-open"></i></span>
                                        <div class="sp-note-content">
                                            <h3 class="sp-note-title">Resources</h3>
                                            <p class="sp-text-block">{{ $session->resources }}</p>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>
                    @endif


                    {{-- FEEDBACK --}}
                    <div class="sp-card">
                        <div class="sp-card-header">
                            <span class="sp-card-icon amber"><i class="fa-solid fa-star"></i></span>
                            <div>
                                <h2 class="sp-card-title">
                                    {{ $session->feedback ? 'Your Feedback' : 'Give Session Feedback' }}
                                </h2>
                                <p class="sp-card-subtitle">
                                    {{ $session->feedback
                                        ? 'You can update your feedback anytime.'
                                        : 'Tell us how your mentorship session went.' }}
                                </p>
                            </div>
                        </div>

                        <div class="sp-card-body">
                            <form method="POST" action="{{ route('student.sessions.feedback', $session) }}">
                                @csrf

                                <div class="sp-field">
                                    <span class="sp-label" id="rating-label">Rate your mentor</span>

                                    <div class="sp-stars" role="radiogroup" aria-labelledby="rating-label">
                                        @for($i = 5; $i >= 1; $i--)
                                            <input type="radio"
                                                   name="rating"
                                                   id="rating-{{ $i }}"
                                                   value="{{ $i }}"
                                                   required
                                                   {{ optional($session->feedback)->rating == $i ? 'checked' : '' }}>
                                            <label for="rating-{{ $i }}"
                                                   title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                                                <i class="fa-solid fa-star"></i>
                                                <span class="visually-hidden">{{ $i }} star{{ $i > 1 ? 's' : '' }}</span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>

                                <div class="sp-field">
                                    <label class="sp-label" for="comment">
                                        Comments <span class="optional">(optional)</span>
                                    </label>

                                    <textarea id="comment"
                                              name="comment"
                                              class="sp-textarea"
                                              placeholder="How was this session? Share your experience or feedback...">{{ optional($session->feedback)->comment }}</textarea>
                                </div>

                                <button type="submit" class="sp-btn">
                                    @if($session->feedback)
                                        <i class="fa-solid fa-rotate"></i>
                                        Update Feedback
                                    @else
                                        <i class="fa-solid fa-paper-plane"></i>
                                        Submit Feedback
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>

                @endif

            </div>


            {{-- RIGHT SIDEBAR --}}
            <aside class="sp-sidebar">

                {{-- MENTOR --}}
                <div class="sp-card">
                    <div class="sp-mentor">
                        <div class="sp-avatar-lg">
                            {{ strtoupper(substr($session->mentor->name, 0, 1)) }}
                        </div>

                        <h2 class="sp-mentor-name">{{ $session->mentor->name }}</h2>
                        <p class="sp-mentor-role">Professional Mentor</p>

                        <span class="sp-mentor-badge">Mentor</span>
                    </div>
                </div>


                {{-- FEEDBACK STATUS --}}
                @if($session->status === 'completed')
                    <div class="sp-card">
                        <div class="sp-card-body">

                            <h2 class="sp-side-title">
                                <i class="fa-solid fa-star"></i>
                                Feedback Status
                            </h2>

                            @if($session->feedback)
                                <div class="sp-score">
                                    <div class="sp-score-number">
                                        {{ $session->feedback->rating }}<span>/5</span>
                                    </div>

                                    <div class="sp-score-stars" aria-label="{{ $session->feedback->rating }} out of 5 stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star {{ $i <= $session->feedback->rating ? 'on' : 'off' }}"></i>
                                        @endfor
                                    </div>

                                    <div class="sp-submitted">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Feedback Submitted
                                    </div>
                                </div>
                            @else
                                <div class="sp-empty">
                                    <i class="fa-regular fa-star"></i>
                                    You haven't rated this session yet.
                                </div>
                            @endif

                        </div>
                    </div>
                @endif

            </aside>

        </div>

    </div>
</div>

@endsection