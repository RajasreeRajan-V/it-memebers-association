@extends('layouts.app')

@php($portal = 'employee')

@section('title', 'Completed Sessions')

@section('content')

<style>
    /* =========================================================
       EMPLOYEE COMPLETED SESSIONS
       Fully mobile responsive + iOS input-zoom fix
       All classes are uniquely prefixed with ecs-
    ========================================================= */

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .ecs-page {
        --ecs-blue: #2563eb;
        --ecs-blue-dark: #1d4ed8;
        --ecs-blue-soft: #eff6ff;
        --ecs-purple: #7c3aed;
        --ecs-green: #16a34a;
        --ecs-green-soft: #ecfdf3;
        --ecs-orange: #f59e0b;
        --ecs-orange-soft: #fff7ed;

        --ecs-bg: #f6f8fc;
        --ecs-white: #ffffff;
        --ecs-text: #172033;
        --ecs-muted: #7a8498;
        --ecs-border: #e8ebf2;

        --ecs-radius: 18px;
        --ecs-shadow: 0 8px 30px rgba(31, 45, 72, 0.06);
    }

    .ecs-page,
    .ecs-page *,
    .ecs-page *::before,
    .ecs-page *::after {
        box-sizing: border-box;
    }

    /* =========================================================
       iOS / MOBILE ZOOM FIX (text fields, search field, select)
       iOS Safari zooms in when a focused field is < 16px.
       This also covers the header search bar from layouts.app.
    ========================================================= */

    @media (max-width: 1024px) {
        input,
        input[type="text"],
        input[type="search"],
        input[type="email"],
        input[type="number"],
        input[type="tel"],
        input[type="url"],
        input[type="password"],
        select,
        textarea {
            font-size: 16px !important;
        }
    }

    /* =========================================================
       PAGE
    ========================================================= */

    .ecs-page {
        width: 100%;
        max-width: 100%;
        min-height: 100vh;
        background: var(--ecs-bg);
        padding: 28px 0 60px;
        overflow-x: clip;
    }

    .ecs-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* =========================================================
       TOP HEADER
    ========================================================= */

    .ecs-topbar {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 25px;
        margin-bottom: 25px;
    }

    .ecs-heading-area {
        min-width: 0;
    }

    .ecs-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--ecs-blue);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .ecs-kicker i {
        font-size: 10px;
    }

    .ecs-main-title {
        margin: 0;
        color: var(--ecs-text);
        font-size: clamp(23px, 3.4vw, 30px);
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -.6px;
        overflow-wrap: anywhere;
    }

    .ecs-main-description {
        margin: 8px 0 0;
        max-width: 650px;
        color: var(--ecs-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .ecs-upcoming-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        flex-shrink: 0;
        min-height: 44px;
        padding: 11px 16px;
        border: 1px solid #dce6fb;
        border-radius: 11px;
        background: #fff;
        color: var(--ecs-blue);
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(37, 99, 235, .05);
        transition: all .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .ecs-upcoming-btn:hover {
        color: #fff;
        background: var(--ecs-blue);
        border-color: var(--ecs-blue);
        transform: translateY(-1px);
    }

    /* =========================================================
       STATISTICS
    ========================================================= */

    .ecs-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .ecs-stat-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        min-height: 100px;
        padding: 18px;
        overflow: hidden;
        background: var(--ecs-white);
        border: 1px solid var(--ecs-border);
        border-radius: 16px;
        box-shadow: var(--ecs-shadow);
    }

    .ecs-stat-card::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -48px;
        top: -48px;
        border-radius: 50%;
        background: var(--ecs-blue-soft);
    }

    .ecs-stat-card.ecs-stat-green::after {
        background: var(--ecs-green-soft);
    }

    .ecs-stat-card.ecs-stat-orange::after {
        background: var(--ecs-orange-soft);
    }

    .ecs-stat-icon {
        position: relative;
        z-index: 2;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: var(--ecs-blue-soft);
        color: var(--ecs-blue);
        font-size: 17px;
    }

    .ecs-stat-green .ecs-stat-icon {
        background: var(--ecs-green-soft);
        color: var(--ecs-green);
    }

    .ecs-stat-orange .ecs-stat-icon {
        background: var(--ecs-orange-soft);
        color: var(--ecs-orange);
    }

    .ecs-stat-content {
        position: relative;
        z-index: 2;
        min-width: 0;
    }

    .ecs-stat-number {
        color: var(--ecs-text);
        font-size: 25px;
        line-height: 1;
        font-weight: 700;
        letter-spacing: -.5px;
    }

    .ecs-stat-number span {
        font-size: 13px;
        color: var(--ecs-orange);
        margin-left: 2px;
    }

    .ecs-stat-label {
        margin-top: 6px;
        color: var(--ecs-muted);
        font-size: 11px;
        font-weight: 500;
    }

    /* =========================================================
       MAIN CONTENT CARD
    ========================================================= */

    .ecs-content-card {
        background: var(--ecs-white);
        border: 1px solid var(--ecs-border);
        border-radius: var(--ecs-radius);
        box-shadow: var(--ecs-shadow);
        overflow: hidden;
    }

    .ecs-content-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 20px 22px;
        border-bottom: 1px solid var(--ecs-border);
    }

    .ecs-section-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .ecs-section-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 11px;
        background: var(--ecs-blue-soft);
        color: var(--ecs-blue);
        font-size: 14px;
    }

    .ecs-section-title {
        margin: 0;
        color: var(--ecs-text);
        font-size: 15px;
        line-height: 1.3;
        font-weight: 700;
    }

    .ecs-section-subtitle {
        margin: 4px 0 0;
        color: var(--ecs-muted);
        font-size: 10.5px;
    }

    .ecs-session-count {
        padding: 6px 10px;
        border-radius: 50px;
        background: #f5f7fb;
        color: #68748a;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================================================
       SESSION LIST
    ========================================================= */

    .ecs-session-list {
        display: flex;
        flex-direction: column;
    }

    .ecs-session-item {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(0, 1fr) minmax(0, .9fr) minmax(0, 1fr) auto;
        align-items: center;
        gap: 20px;
        padding: 20px 22px;
        border-bottom: 1px solid #eef0f5;
        transition: background .2s ease;
    }

    .ecs-session-item:last-child {
        border-bottom: 0;
    }

    .ecs-session-item:hover {
        background: #fbfcff;
    }

    /* =========================================================
       SESSION TOPIC
    ========================================================= */

    .ecs-topic {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .ecs-topic-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #eff6ff, #f5f3ff);
        color: var(--ecs-blue);
        font-size: 15px;
    }

    .ecs-topic-info {
        min-width: 0;
    }

    .ecs-topic-label {
        margin-bottom: 4px;
        color: #98a1b2;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .ecs-topic-name {
        color: var(--ecs-text);
        font-size: 12px;
        line-height: 1.45;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* =========================================================
       MENTOR
    ========================================================= */

    .ecs-mentor {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .ecs-mentor-avatar {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .18);
    }

    .ecs-mentor-info {
        min-width: 0;
    }

    .ecs-field-label {
        margin-bottom: 4px;
        color: #98a1b2;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .ecs-mentor-name {
        color: #354157;
        font-size: 11px;
        font-weight: 600;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* =========================================================
       DATE
    ========================================================= */

    .ecs-date {
        min-width: 0;
    }

    .ecs-date-value {
        display: flex;
        align-items: center;
        gap: 7px;
        color: #4b566a;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .ecs-date-value i {
        color: var(--ecs-blue);
        font-size: 11px;
    }

    /* =========================================================
       RATING
    ========================================================= */

    .ecs-rating {
        min-width: 0;
    }

    .ecs-stars {
        display: flex;
        align-items: center;
        gap: 2px;
        margin-bottom: 4px;
    }

    .ecs-stars i {
        font-size: 10px;
    }

    .ecs-star-filled {
        color: #f59e0b;
    }

    .ecs-star-empty {
        color: #e2e6ed;
    }

    .ecs-rating-value {
        color: #7e889b;
        font-size: 9px;
        font-weight: 600;
    }

    .ecs-not-rated {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border-radius: 50px;
        background: #f7f8fa;
        color: #929bab;
        font-size: 9px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* =========================================================
       ACTION
    ========================================================= */

    .ecs-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 12px;
        border: 1px solid #dbe5fa;
        border-radius: 9px;
        background: #f7faff;
        color: var(--ecs-blue);
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        transition: all .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .ecs-view-btn i {
        font-size: 9px;
        transition: transform .2s ease;
    }

    .ecs-view-btn:hover {
        color: #fff;
        background: var(--ecs-blue);
        border-color: var(--ecs-blue);
    }

    .ecs-view-btn:hover i {
        transform: translateX(2px);
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .ecs-pagination {
        display: flex;
        justify-content: center;
        padding: 18px 20px;
        border-top: 1px solid var(--ecs-border);
        background: #fcfdff;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .ecs-pagination nav {
        margin: 0;
        max-width: 100%;
    }

    .ecs-pagination nav > div {
        max-width: 100%;
    }

    .ecs-pagination .pagination {
        margin: 0;
        gap: 5px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .ecs-pagination .page-link {
        min-width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        border: 1px solid #e1e6ef;
        border-radius: 8px !important;
        color: #667187;
        background: #fff;
        font-size: 11px;
        font-weight: 600;
    }

    .ecs-pagination .page-item.active .page-link {
        color: #fff;
        background: var(--ecs-blue);
        border-color: var(--ecs-blue);
    }

    .ecs-pagination .page-link:hover {
        color: var(--ecs-blue);
        background: var(--ecs-blue-soft);
    }

    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .ecs-empty {
        padding: 70px 25px;
        text-align: center;
    }

    .ecs-empty-icon {
        width: 74px;
        height: 74px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 22px;
        background: linear-gradient(145deg, #eff6ff, #f5f3ff);
        color: var(--ecs-blue);
        font-size: 28px;
    }

    .ecs-empty-title {
        margin: 0 0 7px;
        color: var(--ecs-text);
        font-size: 17px;
        font-weight: 700;
    }

    .ecs-empty-description {
        max-width: 460px;
        margin: 0 auto 20px;
        color: var(--ecs-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .ecs-find-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 18px;
        border-radius: 9px;
        background: var(--ecs-blue);
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: all .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .ecs-find-btn:hover {
        background: var(--ecs-blue-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* =========================================================
       INFORMATION STRIP
    ========================================================= */

    .ecs-info {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-top: 18px;
        padding: 15px 17px;
        border: 1px solid #e4e9f3;
        border-radius: 14px;
        background: #fff;
    }

    .ecs-info > div:last-child {
        min-width: 0;
    }

    .ecs-info-icon {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fff7e6;
        color: #f59e0b;
        font-size: 13px;
    }

    .ecs-info-title {
        margin-bottom: 3px;
        color: var(--ecs-text);
        font-size: 11.5px;
        font-weight: 700;
    }

    .ecs-info-text {
        color: var(--ecs-muted);
        font-size: 10.5px;
        line-height: 1.55;
    }

    /* =========================================================
       RESPONSIVE — SMALL LAPTOP / TABLET LANDSCAPE
    ========================================================= */

    @media (max-width: 1000px) {

        /* Two-row card: topic on top, details + action below.
           (Date is kept visible instead of being hidden.) */
        .ecs-session-item {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px 20px;
            padding: 18px 20px;
        }

        .ecs-topic {
            grid-column: 1 / -1;
        }

        .ecs-action {
            grid-column: 1 / -1;
        }

        .ecs-view-btn {
            width: 100%;
            min-height: 42px;
            font-size: 11px;
        }
    }

    /* =========================================================
       RESPONSIVE — TABLET PORTRAIT
    ========================================================= */

    @media (max-width: 800px) {

        .ecs-container {
            width: calc(100% - 32px);
        }

        .ecs-stat-card {
            padding: 16px;
            gap: 12px;
        }

        .ecs-stat-icon {
            width: 44px;
            height: 44px;
            font-size: 15px;
        }
    }

    /* =========================================================
       RESPONSIVE — MOBILE
    ========================================================= */

    @media (max-width: 700px) {

        .ecs-page {
            padding: 18px 0 calc(45px + env(safe-area-inset-bottom));
        }

        .ecs-container {
            width: calc(100% - 24px);
            max-width: 640px;
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
        }

        .ecs-topbar {
            display: block;
            margin-bottom: 20px;
        }

        .ecs-main-description {
            font-size: 13px;
        }

        .ecs-upcoming-btn {
            width: 100%;
            margin-top: 15px;
            font-size: 13px;
        }

        .ecs-stat-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }

        .ecs-stat-card {
            min-height: 82px;
        }

        .ecs-stat-label {
            font-size: 12px;
        }

        .ecs-content-head {
            align-items: flex-start;
            padding: 16px;
        }

        .ecs-section-subtitle {
            font-size: 11.5px;
        }

        .ecs-session-count {
            display: none;
        }

        /* Mobile card layout:
           topic (full) / mentor (full) / date | rating / button (full) */
        .ecs-session-item {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 16px;
            padding: 16px;
        }

        .ecs-topic,
        .ecs-mentor,
        .ecs-action {
            grid-column: 1 / -1;
        }

        .ecs-topic-name {
            white-space: normal;
            font-size: 13.5px;
            overflow: visible;
        }

        .ecs-topic-label,
        .ecs-field-label {
            font-size: 10px;
        }

        .ecs-mentor {
            padding: 10px 12px;
            border-radius: 11px;
            background: #f8fafd;
            border: 1px solid #eef1f7;
        }

        .ecs-mentor-name {
            font-size: 12.5px;
        }

        .ecs-date-value {
            font-size: 12.5px;
        }

        .ecs-stars i {
            font-size: 12px;
        }

        .ecs-rating-value {
            font-size: 11px;
        }

        .ecs-not-rated {
            font-size: 11px;
            padding: 6px 10px;
        }

        .ecs-view-btn {
            min-height: 46px;
            font-size: 12.5px;
        }

        .ecs-pagination {
            padding: 14px 10px;
        }

        .ecs-empty {
            padding: 48px 20px;
        }

        .ecs-find-btn {
            width: 100%;
            max-width: 320px;
        }

        .ecs-info {
            align-items: flex-start;
            padding: 14px;
        }

        .ecs-info-title {
            font-size: 12.5px;
        }

        .ecs-info-text {
            font-size: 11.5px;
        }
    }

    /* =========================================================
       RESPONSIVE — VERY SMALL SCREENS
    ========================================================= */

    @media (max-width: 420px) {

        .ecs-container {
            width: calc(100% - 20px);
        }

        .ecs-main-title {
            font-size: 23px;
        }

        .ecs-stat-number {
            font-size: 22px;
        }

        .ecs-content-card {
            border-radius: 14px;
        }

        .ecs-section-title {
            font-size: 14px;
        }

        .ecs-section-icon {
            width: 34px;
            height: 34px;
            font-size: 13px;
        }

        .ecs-session-item {
            padding: 14px;
        }

        .ecs-topic-icon {
            width: 38px;
            height: 38px;
            font-size: 14px;
        }

        /* rating and date stack if too narrow for two columns */
        .ecs-date,
        .ecs-rating {
            grid-column: 1 / -1;
        }
    }

    /* =========================================================
       TOUCH DEVICES — no sticky hover lift
    ========================================================= */

    @media (hover: none) {

        .ecs-upcoming-btn:hover,
        .ecs-find-btn:hover {
            transform: none;
        }

        .ecs-view-btn:hover i {
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .ecs-page * {
            transition: none !important;
        }
    }
</style>

<div class="ecs-page">


<div class="ecs-container">

    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="ecs-topbar">

        <div class="ecs-heading-area">

            <div class="ecs-kicker">
                <i class="fa-solid fa-graduation-cap"></i>
                Employee Mentorship
            </div>

            <h1 class="ecs-main-title">
                Completed Sessions
            </h1>

            <p class="ecs-main-description">
                Keep track of your completed mentorship sessions,
                mentor feedback and ratings from your learning journey.
            </p>

        </div>

        <a
            href="{{ route('employee.sessions.upcoming') }}"
            class="ecs-upcoming-btn"
        >
            <i class="fa-regular fa-calendar"></i>
            Upcoming Sessions
            <i class="fa-solid fa-arrow-right"></i>
        </a>

    </div>


    {{-- =====================================================
         STATISTICS
    ====================================================== --}}

    <div class="ecs-stat-grid">

        {{-- TOTAL --}}

        <div class="ecs-stat-card">

            <div class="ecs-stat-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="ecs-stat-content">

                <div class="ecs-stat-number">
                    {{ $totalSessions }}
                </div>

                <div class="ecs-stat-label">
                    Completed Sessions
                </div>

            </div>

        </div>


        {{-- RATED --}}

        <div class="ecs-stat-card ecs-stat-green">

            <div class="ecs-stat-icon">
                <i class="fa-solid fa-star"></i>
            </div>

            <div class="ecs-stat-content">

                <div class="ecs-stat-number">
                    {{ $ratedSessions }}
                </div>

                <div class="ecs-stat-label">
                    Sessions Rated
                </div>

            </div>

        </div>


        {{-- AVERAGE --}}

        <div class="ecs-stat-card ecs-stat-orange">

            <div class="ecs-stat-icon">
                <i class="fa-solid fa-chart-simple"></i>
            </div>

            <div class="ecs-stat-content">

                <div class="ecs-stat-number">

                    @if($averageRating !== null)

                        {{ number_format($averageRating, 1) }}

                        <span>★</span>

                    @else

                        —

                    @endif

                </div>

                <div class="ecs-stat-label">
                    Average Rating
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         COMPLETED SESSIONS
    ====================================================== --}}

    <div class="ecs-content-card">

        <div class="ecs-content-head">

            <div class="ecs-section-title-wrap">

                <div class="ecs-section-icon">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>

                <div>

                    <h2 class="ecs-section-title">
                        Your Completed Sessions
                    </h2>

                    <p class="ecs-section-subtitle">
                        Your mentorship history and feedback
                    </p>

                </div>

            </div>

            @if($sessions->count())

                <div class="ecs-session-count">
                    {{ $totalSessions }} Total
                </div>

            @endif

        </div>


        {{-- =================================================
             SESSION LIST
        ================================================== --}}

        @if($sessions->count())

            <div class="ecs-session-list">

                @foreach($sessions as $s)

                    <div class="ecs-session-item">

                        {{-- TOPIC --}}

                        <div class="ecs-topic">

                            <div class="ecs-topic-icon">
                                <i class="fa-solid fa-comments"></i>
                            </div>

                            <div class="ecs-topic-info">

                                <div class="ecs-topic-label">
                                    Session Topic
                                </div>

                                <div class="ecs-topic-name">
                                    {{ $s->topic ?? 'Mentorship Session' }}
                                </div>

                            </div>

                        </div>


                        {{-- MENTOR --}}

                        <div class="ecs-mentor">

                            @if($s->mentor)

                                <div class="ecs-mentor-avatar">

                                    {{ strtoupper(
                                        substr(
                                            $s->mentor->name ?? 'M',
                                            0,
                                            1
                                        )
                                    ) }}

                                </div>

                                <div class="ecs-mentor-info">

                                    <div class="ecs-field-label">
                                        Mentor
                                    </div>

                                    <div class="ecs-mentor-name">
                                        {{ $s->mentor->name ?? 'Mentor' }}
                                    </div>

                                </div>

                            @else

                                <span class="ecs-not-rated">
                                    Mentor unavailable
                                </span>

                            @endif

                        </div>


                        {{-- DATE --}}

                        <div class="ecs-date">

                            <div class="ecs-field-label">
                                Completed On
                            </div>

                            <div class="ecs-date-value">

                                <i class="fa-regular fa-calendar"></i>

                                @if($s->session_date)

                                    {{ $s->session_date->format('d M Y') }}

                                @else

                                    —

                                @endif

                            </div>

                        </div>


                        {{-- RATING --}}

                        <div class="ecs-rating">

                            <div class="ecs-field-label">
                                Your Rating
                            </div>

                            @if($s->feedback)

                                <div class="ecs-stars">

                                    @for($i = 1; $i <= 5; $i++)

                                        @if($i <= (int) $s->feedback->rating)

                                            <i class="fa-solid fa-star ecs-star-filled"></i>

                                        @else

                                            <i class="fa-solid fa-star ecs-star-empty"></i>

                                        @endif

                                    @endfor

                                </div>

                                <div class="ecs-rating-value">
                                    {{ $s->feedback->rating }}/5
                                </div>

                            @else

                                <span class="ecs-not-rated">

                                    <i class="fa-regular fa-star"></i>

                                    Not rated

                                </span>

                            @endif

                        </div>


                        {{-- ACTION --}}

                        <div class="ecs-action">

                            <a
                                href="{{ route('employee.sessions.show', $s) }}"
                                class="ecs-view-btn"
                            >

                                View Details

                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- =================================================
                 PAGINATION
            ================================================== --}}

            @if($sessions->hasPages())

                <div class="ecs-pagination">

                    {{ $sessions->links() }}

                </div>

            @endif


        @else

            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="ecs-empty">

                <div class="ecs-empty-icon">
                    <i class="fa-regular fa-circle-check"></i>
                </div>

                <h3 class="ecs-empty-title">
                    No Completed Sessions Yet
                </h3>

                <p class="ecs-empty-description">
                    Your completed mentorship sessions will appear
                    here after you finish your first session with a
                    mentor. Start your journey by exploring available
                    mentors.
                </p>

                <a
                    href="{{ route('employee.mentors.index') }}"
                    class="ecs-find-btn"
                >

                    <i class="fa-solid fa-user-plus"></i>

                    Find a Mentor

                </a>

            </div>

        @endif

    </div>


    {{-- =====================================================
         INFORMATION
    ====================================================== --}}

    <div class="ecs-info">

        <div class="ecs-info-icon">
            <i class="fa-solid fa-lightbulb"></i>
        </div>

        <div>

            <div class="ecs-info-title">
                Keep learning from every session
            </div>

            <div class="ecs-info-text">
                Review your completed sessions and mentor feedback
                to identify your strengths, improve your skills and
                prepare better for your next mentorship session.
            </div>

        </div>

    </div>

</div>


</div>

@endsection