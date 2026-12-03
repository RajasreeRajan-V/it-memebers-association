@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', $mentor->name)

@section('content')

@php
    $reg = $mentor->mentorRegistration;
    $firstName = explode(' ', trim($mentor->name))[0];

    $skills = collect(preg_split('/[,\n]+/', $reg?->expertise ?? '', -1, PREG_SPLIT_NO_EMPTY))
        ->map(fn ($s) => trim($s))
        ->filter()
        ->values();

    /*
     * Default avatar (inline SVG) - used when the mentor has no photo
     * or the photo fails to load.
     */
    $defaultAvatarSvg =
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0" stop-color="#E6EFFF"/><stop offset="1" stop-color="#EFE8FF"/>'
        . '</linearGradient></defs>'
        . '<rect width="100" height="100" fill="url(#g)"/>'
        . '<circle cx="50" cy="38" r="17" fill="#8AA9E6"/>'
        . '<path d="M15 100c0-20 15-34 35-34s35 14 35 34z" fill="#8AA9E6"/>'
        . '</svg>';

    $defaultAvatar = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($defaultAvatarSvg);

    $rawPhoto = $reg?->profile_photo ?: ($mentor->profile_photo ?? null);
    $photo = $defaultAvatar;

    if (!empty($rawPhoto)) {
        if (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://', '/'])) {
            $photo = $rawPhoto;
        } else {
            $cleanPath = preg_replace('#^(public/|storage/)#', '', ltrim($rawPhoto, '/'));
            $photo = tln_media_url($cleanPath);
        }
    }

    $linkedin = $reg?->linkedin;
    if ($linkedin && !\Illuminate\Support\Str::startsWith($linkedin, ['http://', 'https://'])) {
        $linkedin = 'https://' . ltrim($linkedin, '/');
    }
@endphp

<style>
    /* =========================================================
       STUDENT - MENTOR PROFILE (scoped styles)
       Everything lives under .mentor-profile-page
    ========================================================= */

    .mentor-profile-page {
        --mp-primary: #3376F2;
        --mp-primary-dark: #245ED1;
        --mp-primary-soft: #EAF1FF;
        --mp-purple: #7C4DFF;
        --mp-purple-soft: #F0E9FF;
        --mp-green: #16A34A;
        --mp-green-soft: #E9FBF2;
        --mp-amber: #B4690E;
        --mp-amber-soft: #FFF5E6;
        --mp-text: #102044;
        --mp-text-2: #4A5B76;
        --mp-muted: #64748B;
        --mp-border: #E2EAF5;
        --mp-bg: #F3F7FD;
        --mp-shadow: 0 8px 28px rgba(31, 41, 55, .055);

        width: 100%;
        min-height: calc(100vh - 130px);
        padding: 30px 0 64px;
        background:
            radial-gradient(circle at 8% 4%, rgba(51,118,242,.06), transparent 28%),
            var(--mp-bg);
        color: var(--mp-text);
        font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
        font-size: 15px;
        -webkit-text-size-adjust: 100%;
    }

    .mentor-profile-page *,
    .mentor-profile-page *::before,
    .mentor-profile-page *::after {
        box-sizing: border-box;
    }

    .mentor-profile-page a { text-decoration: none; }

    .mentor-profile-page .mp-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* ---------- Back link ---------- */

    .mentor-profile-page .mp-back {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        padding: 9px 16px;
        border: 1px solid var(--mp-border);
        border-radius: 999px;
        background: #fff;
        color: var(--mp-text-2);
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(31, 41, 55, .04);
        transition: .2s ease;
    }

    .mentor-profile-page .mp-back:hover {
        border-color: var(--mp-primary);
        color: var(--mp-primary);
        transform: translateX(-2px);
    }

    /* ---------- Buttons ---------- */

    .mentor-profile-page .mp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 48px;
        padding: 0 24px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .mentor-profile-page .mp-btn:focus-visible {
        outline: 3px solid rgba(51, 118, 242, .35);
        outline-offset: 3px;
    }

    .mentor-profile-page .mp-btn-primary {
        background: var(--mp-primary);
        color: #fff !important;
        box-shadow: 0 8px 20px rgba(51, 118, 242, .24);
    }

    .mentor-profile-page .mp-btn-primary:hover {
        background: var(--mp-primary-dark);
        transform: translateY(-2px);
    }

    .mentor-profile-page .mp-btn-outline {
        background: #fff;
        border-color: #C8DAFA;
        color: var(--mp-primary) !important;
    }

    .mentor-profile-page .mp-btn-outline:hover {
        background: #F2F7FF;
        border-color: var(--mp-primary);
    }

    .mentor-profile-page .mp-state {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        padding: 0 20px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
    }

    .mentor-profile-page .mp-state.accepted { background: var(--mp-green-soft); color: var(--mp-green); }
    .mentor-profile-page .mp-state.pending { background: var(--mp-amber-soft); color: var(--mp-amber); }
    .mentor-profile-page .mp-state.time { background: var(--mp-primary-soft); color: var(--mp-primary); }

    /* ---------- Cards ---------- */

    .mentor-profile-page .mp-card {
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid var(--mp-border);
        border-radius: 20px;
        background: #fff;
        box-shadow: var(--mp-shadow);
    }

    .mentor-profile-page .mp-card:last-child { margin-bottom: 0; }

    .mentor-profile-page .mp-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 28px;
        border-bottom: 1px solid var(--mp-border);
    }

    .mentor-profile-page .mp-card-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 44px;
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: var(--mp-primary-soft);
        color: var(--mp-primary);
        font-size: 17px;
    }

    .mentor-profile-page .mp-card-icon.purple { background: var(--mp-purple-soft); color: var(--mp-purple); }
    .mentor-profile-page .mp-card-icon.green { background: var(--mp-green-soft); color: var(--mp-green); }

    .mentor-profile-page .mp-card-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.2px;
        line-height: 1.3;
    }

    .mentor-profile-page .mp-card-subtitle {
        margin: 3px 0 0;
        color: var(--mp-muted);
        font-size: 13px;
        line-height: 1.5;
    }

    .mentor-profile-page .mp-card-body { padding: 28px; }

    /* =========================================================
       HERO (no cover banner)
    ========================================================= */

    .mentor-profile-page .mp-hero {
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid var(--mp-border);
        border-radius: 24px;
        background: #fff;
        box-shadow: var(--mp-shadow);
    }

    .mentor-profile-page .mp-hero-main {
        display: flex;
        align-items: center;
        gap: 28px;
        padding: 36px 40px;
    }

    .mentor-profile-page .mp-avatar {
        flex: 0 0 136px;
        width: 136px;
        height: 136px;
        margin-top: 0;
        overflow: hidden;
        border: 4px solid #fff;
        border-radius: 50%;
        background: var(--mp-primary-soft);
        box-shadow: 0 10px 24px rgba(51, 118, 242, .18);
    }

    .mentor-profile-page .mp-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
    }

    .mentor-profile-page .mp-hero-content {
        flex: 1;
        min-width: 0;
        padding-top: 0;
    }

    .mentor-profile-page .mp-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }

    .mentor-profile-page .mp-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        border: 1px solid #DCE8FF;
        border-radius: 999px;
        background: var(--mp-primary-soft);
        color: var(--mp-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .mentor-profile-page .mp-tag.green {
        border-color: #D2F3E2;
        background: var(--mp-green-soft);
        color: #159451;
    }

    .mentor-profile-page .mp-tag .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .mentor-profile-page .mp-name {
        margin: 0 0 6px;
        font-size: clamp(26px, 3.2vw, 34px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.7px;
        overflow-wrap: anywhere;
    }

    .mentor-profile-page .mp-role {
        margin: 0;
        color: var(--mp-primary);
        font-size: 15.5px;
        font-weight: 700;
    }

    .mentor-profile-page .mp-hero-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 0;
    }

    /* stats strip */

    .mentor-profile-page .mp-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        border-top: 1px solid var(--mp-border);
        background: #FAFCFF;
    }

    .mentor-profile-page .mp-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 22px 30px;
        border-right: 1px solid var(--mp-border);
    }

    .mentor-profile-page .mp-stat:last-child { border-right: 0; }

    .mentor-profile-page .mp-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 46px;
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: var(--mp-primary-soft);
        color: var(--mp-primary);
        font-size: 17px;
    }

    .mentor-profile-page .mp-stat:nth-child(2) .mp-stat-icon { background: var(--mp-purple-soft); color: var(--mp-purple); }
    .mentor-profile-page .mp-stat:nth-child(3) .mp-stat-icon { background: var(--mp-green-soft); color: var(--mp-green); }

    .mentor-profile-page .mp-stat-value {
        font-size: 16px;
        font-weight: 800;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .mentor-profile-page .mp-stat-label {
        margin-top: 2px;
        color: var(--mp-muted);
        font-size: 12.5px;
    }

    /* =========================================================
       STATUS BANNER
    ========================================================= */

    .mentor-profile-page .mp-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        padding: 18px 24px;
        border: 1px solid var(--mp-border);
        border-left-width: 4px;
        border-radius: 16px;
        background: #fff;
        box-shadow: var(--mp-shadow);
    }

    .mentor-profile-page .mp-banner.green { border-left-color: var(--mp-green); }
    .mentor-profile-page .mp-banner.amber { border-left-color: #F5A524; }

    .mentor-profile-page .mp-banner-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .mentor-profile-page .mp-banner-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 42px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        font-size: 15px;
    }

    .mentor-profile-page .mp-banner.green .mp-banner-icon { background: var(--mp-green-soft); color: var(--mp-green); }
    .mentor-profile-page .mp-banner.amber .mp-banner-icon { background: var(--mp-amber-soft); color: var(--mp-amber); }

    .mentor-profile-page .mp-banner-title { margin: 0 0 2px; font-size: 15px; font-weight: 800; }
    .mentor-profile-page .mp-banner-text { margin: 0; color: var(--mp-muted); font-size: 13.5px; }

    .mentor-profile-page .mp-banner-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--mp-primary);
        font-size: 13.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .mentor-profile-page .mp-banner-link:hover { color: var(--mp-primary-dark); }

    /* =========================================================
       LAYOUT
    ========================================================= */

    .mentor-profile-page .mp-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 24px;
        align-items: start;
    }

    .mentor-profile-page .mp-sidebar {
        position: sticky;
        top: 24px;
    }

    /* About / skills */

    .mentor-profile-page .mp-section-label {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 14px;
        font-size: 15px;
        font-weight: 800;
    }

    .mentor-profile-page .mp-section-label i { color: var(--mp-primary); font-size: 14px; }

    .mentor-profile-page .mp-section + .mp-section {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid var(--mp-border);
    }

    .mentor-profile-page .mp-text {
        margin: 0;
        color: var(--mp-text-2);
        font-size: 14.5px;
        line-height: 1.85;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .mentor-profile-page .mp-skills { display: flex; flex-wrap: wrap; gap: 10px; }

    .mentor-profile-page .mp-skill {
        padding: 8px 16px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: var(--mp-primary-soft);
        color: var(--mp-primary-dark);
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .mentor-profile-page .mp-skill:hover {
        background: var(--mp-primary);
        border-color: var(--mp-primary);
        color: #fff;
    }

    /* CTA */

    .mentor-profile-page .mp-cta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
        padding: 30px 28px;
        background: linear-gradient(135deg, #EAF2FF, #F4EEFF);
    }

    .mentor-profile-page .mp-cta-title { margin: 0 0 6px; font-size: 19px; font-weight: 800; letter-spacing: -.3px; }

    .mentor-profile-page .mp-cta-text {
        max-width: 430px;
        margin: 0;
        color: var(--mp-text-2);
        font-size: 14px;
        line-height: 1.7;
    }

    /* Sidebar: detail rows */

    .mentor-profile-page .mp-details {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .mentor-profile-page .mp-details li {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px 0;
        border-bottom: 1px solid var(--mp-border);
    }

    .mentor-profile-page .mp-details li:first-child { padding-top: 0; }
    .mentor-profile-page .mp-details li:last-child { padding-bottom: 0; border-bottom: 0; }

    .mentor-profile-page .mp-detail-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--mp-primary-soft);
        color: var(--mp-primary);
        font-size: 14px;
    }

    .mentor-profile-page .mp-detail-label {
        display: block;
        margin-bottom: 2px;
        color: var(--mp-muted);
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: .3px;
        text-transform: uppercase;
    }

    .mentor-profile-page .mp-detail-value {
        display: block;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .mentor-profile-page .mp-linkedin {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        min-height: 44px;
        margin-top: 20px;
        border: 1px solid #C8DAFA;
        border-radius: 12px;
        background: #fff;
        color: var(--mp-primary) !important;
        font-size: 13.5px;
        font-weight: 700;
        transition: .2s ease;
    }

    .mentor-profile-page .mp-linkedin:hover {
        background: #F2F7FF;
        border-color: var(--mp-primary);
    }

    /* Mentorship process stepper */

    .mentor-profile-page .mp-steps { margin: 0; padding: 0; list-style: none; }

    .mentor-profile-page .mp-steps li {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding-bottom: 22px;
    }

    .mentor-profile-page .mp-steps li:last-child { padding-bottom: 0; }

    .mentor-profile-page .mp-steps li:not(:last-child)::before {
        content: "";
        position: absolute;
        left: 15px;
        top: 34px;
        bottom: 2px;
        width: 2px;
        background: var(--mp-border);
    }

    .mentor-profile-page .mp-step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 32px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--mp-purple-soft);
        color: var(--mp-purple);
        font-size: 13px;
        font-weight: 800;
    }

    .mentor-profile-page .mp-step-title {
        display: block;
        margin-bottom: 3px;
        font-size: 14px;
        font-weight: 700;
    }

    .mentor-profile-page .mp-step-text {
        display: block;
        color: var(--mp-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    /* horizontal version of the stepper (left column) */

    .mentor-profile-page .mp-steps-row {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
    }

    .mentor-profile-page .mp-steps-row li {
        flex-direction: column;
        gap: 12px;
        padding-bottom: 0;
    }

    .mentor-profile-page .mp-steps-row li:not(:last-child)::before {
        display: none;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1024px) {
        .mentor-profile-page .mp-layout { grid-template-columns: 1fr; }
        .mentor-profile-page .mp-sidebar { position: static; }
    }

    @media (max-width: 768px) {
        .mentor-profile-page .mp-container { width: calc(100% - 24px); }

        .mentor-profile-page .mp-hero-main {
            flex-direction: column;
            align-items: center;
            gap: 14px;
            padding: 28px 22px;
            text-align: center;
        }

        .mentor-profile-page .mp-avatar {
            flex-basis: 120px;
            width: 120px;
            height: 120px;
            margin-top: 0;
        }

        .mentor-profile-page .mp-hero-content { padding-top: 0; }
        .mentor-profile-page .mp-tags,
        .mentor-profile-page .mp-hero-actions { justify-content: center; }

        .mentor-profile-page .mp-card-header { padding: 18px 20px; }
        .mentor-profile-page .mp-card-body,
        .mentor-profile-page .mp-cta { padding: 22px 20px; }
    }

    @media (max-width: 640px) {
        .mentor-profile-page { padding: 20px 0 40px; }

        .mentor-profile-page .mp-stats { grid-template-columns: 1fr; }

        .mentor-profile-page .mp-stat {
            padding: 16px 22px;
            border-right: 0;
            border-bottom: 1px solid var(--mp-border);
        }

        .mentor-profile-page .mp-stat:last-child { border-bottom: 0; }

        .mentor-profile-page .mp-hero-actions {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
        }

        .mentor-profile-page .mp-btn,
        .mentor-profile-page .mp-state { width: 100%; justify-content: center; }

        .mentor-profile-page .mp-cta > div:last-child { width: 100%; }
        .mentor-profile-page .mp-banner { align-items: flex-start; flex-direction: column; }

        .mentor-profile-page .mp-steps-row { grid-template-columns: 1fr; gap: 20px; }
        .mentor-profile-page .mp-steps-row li { flex-direction: row; }
    }
</style>

<div class="mentor-profile-page">
    <div class="mp-container">

        {{-- BACK --}}
        <a href="{{ route('student.mentors.index') }}" class="mp-back">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Mentors
        </a>


        {{-- ================= HERO ================= --}}
        <section class="mp-hero">

            <div class="mp-hero-main">

                <div class="mp-avatar">
                    <img
                        src="{{ $photo }}"
                        alt="{{ $mentor->name }}"
                        onerror="this.onerror=null; this.src='{{ $defaultAvatar }}';"
                    >
                </div>

                <div class="mp-hero-content">

                    <div class="mp-tags">
                        <span class="mp-tag">
                            <i class="fa-solid fa-user-tie"></i>
                            SkillConnect Mentor
                        </span>

                        <span class="mp-tag green">
                            <span class="dot"></span>
                            Available for mentoring
                        </span>
                    </div>

                    <h1 class="mp-name">{{ $mentor->name }}</h1>

                    <p class="mp-role">
                        {{ $reg?->designation ?? 'Professional Mentor' }}
                        @if($reg?->company)
                            · {{ $reg->company }}
                        @endif
                    </p>

                </div>

                <div class="mp-hero-actions">

                    @if($activeMentorship)

                        <span class="mp-state accepted">
                            <i class="fa-solid fa-circle-check"></i>
                            Your Active Mentor
                        </span>

                    @elseif($existingRequest)

                        @if($existingRequest->status === 'time_suggested')
                            <span class="mp-state time">
                                <i class="fa-solid fa-clock"></i>
                                New time suggested
                            </span>
                        @else
                            <span class="mp-state pending">
                                <i class="fa-solid fa-hourglass-half"></i>
                                Request {{ ucfirst($existingRequest->status) }}
                            </span>
                        @endif

                    @else

                        <a href="{{ route('student.mentors.request', $mentor) }}" class="mp-btn mp-btn-primary">
                            <i class="fa-solid fa-paper-plane"></i>
                            Request Mentorship
                        </a>

                    @endif

                </div>

            </div>

            <div class="mp-stats">

                <div class="mp-stat">
                    <span class="mp-stat-icon"><i class="fa-solid fa-briefcase"></i></span>
                    <div>
                        <div class="mp-stat-value">{{ $reg?->years_of_experience ?? 0 }} Years</div>
                        <div class="mp-stat-label">Professional experience</div>
                    </div>
                </div>

                <div class="mp-stat">
                    <span class="mp-stat-icon"><i class="fa-solid fa-users"></i></span>
                    <div>
                        <div class="mp-stat-value">{{ $mentor->active_mentees_count ?? 0 }} Mentees</div>
                        <div class="mp-stat-label">Currently mentoring</div>
                    </div>
                </div>

                <div class="mp-stat">
                    <span class="mp-stat-icon"><i class="fa-regular fa-clock"></i></span>
                    <div>
                        <div class="mp-stat-value">{{ $reg?->availability ?? '—' }}</div>
                        <div class="mp-stat-label">Availability</div>
                    </div>
                </div>

            </div>

        </section>


        {{-- ================= STATUS BANNER ================= --}}
        @if($activeMentorship)

            <div class="mp-banner green">
                <div class="mp-banner-left">
                    <span class="mp-banner-icon"><i class="fa-solid fa-check"></i></span>
                    <div>
                        <h2 class="mp-banner-title">This mentor is your active mentor</h2>
                        <p class="mp-banner-text">You're currently connected and can schedule sessions together.</p>
                    </div>
                </div>

                <a href="{{ route('student.sessions.upcoming') }}" class="mp-banner-link">
                    View Sessions
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        @elseif($existingRequest && $existingRequest->status === 'time_suggested')

            <div class="mp-banner amber">
                <div class="mp-banner-left">
                    <span class="mp-banner-icon"><i class="fa-solid fa-clock"></i></span>
                    <div>
                        <h2 class="mp-banner-title">{{ $mentor->name }} suggested a new time</h2>
                        <p class="mp-banner-text">Review and accept the suggested time from "My Mentorship".</p>
                    </div>
                </div>

                <a href="{{ route('student.mentorship.index') }}" class="mp-banner-link">
                    Review Request
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

        @endif


        {{-- ================= MAIN + SIDEBAR ================= --}}
        <div class="mp-layout">

            {{-- LEFT --}}
            <div>

                {{-- OVERVIEW --}}
                <div class="mp-card">

                    <div class="mp-card-header">
                        <span class="mp-card-icon"><i class="fa-solid fa-user"></i></span>
                        <div>
                            <h2 class="mp-card-title">Mentor Overview</h2>
                            <p class="mp-card-subtitle">Get to know your potential mentor before sending a request.</p>
                        </div>
                    </div>

                    <div class="mp-card-body">

                        <div class="mp-section">
                            <h3 class="mp-section-label">
                                <i class="fa-regular fa-user"></i>
                                About {{ $firstName }}
                            </h3>

                            <p class="mp-text">{{ $reg?->bio ?: 'This mentor has not added a bio yet.' }}</p>
                        </div>

                        <div class="mp-section">
                            <h3 class="mp-section-label">
                                <i class="fa-solid fa-code"></i>
                                Skills &amp; Expertise
                            </h3>

                            @if($skills->isNotEmpty())
                                <div class="mp-skills">
                                    @foreach($skills as $skill)
                                        <span class="mp-skill">{{ $skill }}</span>
                                    @endforeach
                                </div>
                            @else
                                <p class="mp-text">Not specified.</p>
                            @endif
                        </div>

                    </div>

                </div>


                {{-- REQUEST CTA --}}
                <div class="mp-card">
                    <div class="mp-cta">

                        <div>
                            <h2 class="mp-cta-title">Ready to learn from {{ $mentor->name }}?</h2>
                            <p class="mp-cta-text">
                                Send a mentorship request and share your career goals,
                                skills and preferred schedule.
                            </p>
                        </div>

                        <div>
                            @if($activeMentorship)

                                <span class="mp-state accepted">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Already your active mentor
                                </span>

                            @elseif($existingRequest)

                                @if($existingRequest->status === 'time_suggested')
                                    <span class="mp-state time">
                                        <i class="fa-solid fa-clock"></i>
                                        New time suggested
                                    </span>
                                @else
                                    <span class="mp-state pending">
                                        <i class="fa-solid fa-hourglass-half"></i>
                                        Request {{ ucfirst($existingRequest->status) }}
                                    </span>
                                @endif

                            @else

                                <a href="{{ route('student.mentors.request', $mentor) }}" class="mp-btn mp-btn-primary">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    Request Mentorship
                                </a>

                            @endif
                        </div>

                    </div>
                </div>


                {{-- MENTORSHIP PROCESS (moved here to remove blank space) --}}
                <div class="mp-card">

                    <div class="mp-card-header">
                        <span class="mp-card-icon purple"><i class="fa-solid fa-route"></i></span>
                        <div>
                            <h2 class="mp-card-title">Mentorship Process</h2>
                            <p class="mp-card-subtitle">Three simple steps to get started.</p>
                        </div>
                    </div>

                    <div class="mp-card-body">
                        <ol class="mp-steps mp-steps-row">

                            <li>
                                <span class="mp-step-number">1</span>
                                <div>
                                    <span class="mp-step-title">Send Request</span>
                                    <span class="mp-step-text">Tell the mentor about your goals and expectations.</span>
                                </div>
                            </li>

                            <li>
                                <span class="mp-step-number">2</span>
                                <div>
                                    <span class="mp-step-title">Mentor Review</span>
                                    <span class="mp-step-text">The mentor reviews your request and responds.</span>
                                </div>
                            </li>

                            <li>
                                <span class="mp-step-number">3</span>
                                <div>
                                    <span class="mp-step-title">Start Mentoring</span>
                                    <span class="mp-step-text">Once accepted, schedule and attend your sessions.</span>
                                </div>
                            </li>

                        </ol>
                    </div>

                </div>

            </div>


            {{-- SIDEBAR --}}
            <aside class="mp-sidebar">

                {{-- MENTOR DETAILS --}}
                <div class="mp-card">

                    <div class="mp-card-header">
                        <span class="mp-card-icon green"><i class="fa-solid fa-id-card"></i></span>
                        <div>
                            <h2 class="mp-card-title">Mentor Details</h2>
                            <p class="mp-card-subtitle">Quick facts at a glance.</p>
                        </div>
                    </div>

                    <div class="mp-card-body">

                        <ul class="mp-details">

                            <li>
                                <span class="mp-detail-icon"><i class="fa-solid fa-user-tie"></i></span>
                                <div>
                                    <span class="mp-detail-label">Designation</span>
                                    <span class="mp-detail-value">{{ $reg?->designation ?? 'Professional Mentor' }}</span>
                                </div>
                            </li>

                            <li>
                                <span class="mp-detail-icon"><i class="fa-regular fa-building"></i></span>
                                <div>
                                    <span class="mp-detail-label">Company</span>
                                    <span class="mp-detail-value">{{ $reg?->company ?? 'Independent Mentor' }}</span>
                                </div>
                            </li>

                            <li>
                                <span class="mp-detail-icon"><i class="fa-solid fa-briefcase"></i></span>
                                <div>
                                    <span class="mp-detail-label">Experience</span>
                                    <span class="mp-detail-value">{{ $reg?->years_of_experience ?? 0 }} Years</span>
                                </div>
                            </li>

                            <li>
                                <span class="mp-detail-icon"><i class="fa-regular fa-clock"></i></span>
                                <div>
                                    <span class="mp-detail-label">Availability</span>
                                    <span class="mp-detail-value">{{ $reg?->availability ?? 'Not specified' }}</span>
                                </div>
                            </li>

                        </ul>

                        @if($linkedin)
                            <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer" class="mp-linkedin">
                                <i class="fa-brands fa-linkedin"></i>
                                View LinkedIn Profile
                            </a>
                        @endif

                    </div>

                </div>

            </aside>

        </div>

    </div>
</div>

@endsection