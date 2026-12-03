@extends('layouts.app')

@php($portal = 'student')

@section('title', 'Browse Trainings')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT TRAININGS
    ========================================================== */

    :root {
        --training-primary: #3376F2;
        --training-primary-dark: #245ED1;
        --training-purple: #7C4DFF;
        --training-green: #16A34A;
        --training-bg: #F6F8FC;
        --training-text: #172033;
        --training-muted: #667085;
        --training-border: #E5EAF2;
        --training-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    .training-page,
    .training-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .training-page {
        background: var(--training-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    /* =========================================================
       HERO
    ========================================================== */

    .training-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 26px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--training-shadow);
    }

    .training-hero::after {
        content: "";
        position: absolute;
        right: -90px;
        top: 40px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(124, 77, 255, 0.07);
        z-index: 0;
    }

    .hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .training-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--training-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .training-hero-title {
        margin: 0 0 14px;
        color: var(--training-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .training-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--training-primary), var(--training-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .training-hero-description {
        max-width: 460px;
        margin: 0 0 24px;
        color: var(--training-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    .training-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .training-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: var(--training-primary);
        color: #fff !important;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 22px rgba(51, 118, 242, 0.24);
        transition: .2s ease;
    }

    .training-btn-primary:hover {
        background: var(--training-primary-dark);
        transform: translateY(-1px);
    }

    /* ---------- hero image (centered, no border) ---------- */

    .training-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
    }

    .training-hero-photo {
        position: relative;
        z-index: 2;
        display: block;
        height: 258px;
        width: auto;
        max-width: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        object-fit: cover;
    }

    /* ---------- hero features ---------- */

    .training-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .training-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .training-feature-icon {
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .training-feature-icon.blue { background: #DDE9FF; color: var(--training-primary); }
    .training-feature-icon.purple { background: #E9E1FF; color: var(--training-purple); }
    .training-feature-icon.green { background: #D9F5E5; color: var(--training-green); }

    .training-feature-title {
        margin-bottom: 2px;
        color: var(--training-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .training-feature-text {
        color: var(--training-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .training-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        scroll-margin-top: 80px;
    }

    #training-search { scroll-margin-top: 80px; }

    /* =========================================================
       SIDEBAR (filter + tips)
    ========================================================== */

    .training-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .training-filter {
        padding: 20px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--training-shadow);
    }

    .training-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 16px;
        border-bottom: 1px solid #EEF2F7;
    }

    .training-filter-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: var(--training-text);
        font-size: 15px;
        font-weight: 700;
    }

    .training-filter-title i {
        color: var(--training-primary);
        font-size: 15px;
    }

    .training-clear {
        color: var(--training-primary);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .training-clear:hover { text-decoration: underline; }

    .training-filter-section {
        padding: 16px 0;
        border-bottom: 1px solid #EEF2F7;
    }

    .training-filter-section:last-of-type {
        border-bottom: none;
        padding-bottom: 4px;
    }

    .training-filter-label {
        display: block;
        margin-bottom: 10px;
        color: var(--training-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .training-input-wrap { position: relative; }

    .training-input-wrap > i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #98A2B3;
        font-size: 14px;
        pointer-events: none;
    }

    .training-filter-input {
        display: block;
        width: 100%;
        height: 42px;
        margin: 0;
        padding: 0 12px 0 36px;
        border: 1px solid #DDE3EC;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: var(--training-text);
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
        -webkit-appearance: none;
        appearance: none;
    }

    .training-filter-input::placeholder { color: #98A2B3; }

    .training-filter-input:focus {
        border-color: var(--training-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
    }

    /* ---------- level ---------- */

    .training-level-list {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .training-level-label {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 11px;
        border-radius: 9px;
        color: #4B5563;
        font-size: 13px;
        cursor: pointer;
        transition: .15s ease;
    }

    .training-level-label:hover { background: #F6F8FC; }

    .training-level-label.active {
        background: #EAF1FF;
        color: var(--training-text);
        font-weight: 600;
    }

    .training-level-label input {
        flex-shrink: 0;
        width: 16px;
        height: 16px;
        margin: 0;
        accent-color: var(--training-primary);
    }

    .training-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        margin-top: 10px;
        border: 0;
        border-radius: 10px;
        background: var(--training-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .training-apply-button:hover {
        background: var(--training-primary-dark);
        transform: translateY(-1px);
    }

    /* ---------- tips box ---------- */

    .training-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .training-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .training-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--training-purple);
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .training-tips-title {
        margin: 0;
        color: var(--training-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .training-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .training-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--training-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .training-tips-list li i {
        flex-shrink: 0;
        margin-top: 2px;
        color: var(--training-green);
        font-size: 13px;
    }

    .training-tips-list strong {
        color: var(--training-text);
        font-weight: 600;
    }

    /* =========================================================
       SECTION HEADER
    ========================================================== */

    .training-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin: 0 0 16px;
    }

    .training-section-title {
        margin: 0;
        color: var(--training-text);
        font-size: 19px;
        font-weight: 700;
    }

    .training-section-subtitle {
        margin-top: 3px;
        color: var(--training-muted);
        font-size: 12.5px;
    }

    .training-header-tools {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .training-showing {
        color: var(--training-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    .training-sort {
        position: relative;
        display: flex;
        align-items: center;
        gap: 6px;
        height: 38px;
        margin: 0;
        padding: 0 12px;
        border: 1px solid #DDE3EC;
        border-radius: 9px;
        background: #fff;
        color: var(--training-muted);
        font-size: 12.5px;
    }

    .training-sort select {
        border: 0;
        outline: none;
        background: transparent;
        color: var(--training-text);
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        padding-right: 4px;
    }

    /* =========================================================
       TRAINING CARDS
    ========================================================== */

    .training-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .training-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 10px 10px 12px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .03);
        transition: .2s ease;
    }

    .training-card:hover {
        transform: translateY(-3px);
        border-color: #D5E1FA;
        box-shadow: 0 12px 30px rgba(31, 65, 114, .09);
    }

    .training-card-image {
        display: block;
        width: 100%;
        height: 130px;
        border-radius: 9px;
        object-fit: cover;
        background: #F1F5F9;
    }

    .training-card-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 12px 4px 0;
    }

    .training-card-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    .training-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .training-badge.level-beginner     { background: #E4EEFF; color: #2F6BE0; }
    .training-badge.level-intermediate { background: #EEE8FF; color: #6D3FE0; }
    .training-badge.level-advanced     { background: #DDF5E6; color: #15803D; }
    .training-badge.category           { background: #F1EBFF; color: #7447E6; }
    .training-badge.duration           { background: #F1F4F9; color: #667085; }

    .training-card-title {
        display: -webkit-box;
        margin: 0 0 6px;
        overflow: hidden;
        color: var(--training-text);
        font-size: 14.5px;
        line-height: 1.4;
        font-weight: 700;
        word-break: break-word;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .training-description {
        display: -webkit-box;
        flex: 1;
        margin: 0 0 14px;
        overflow: hidden;
        color: var(--training-muted);
        font-size: 12.5px;
        line-height: 1.6;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }

    .training-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        margin-top: auto;
        border-radius: 8px;
        background: var(--training-primary);
        color: #fff !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .training-view-btn:hover { background: var(--training-primary-dark); }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .training-empty {
        padding: 45px 20px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .training-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--training-primary);
        font-size: 25px;
    }

    .training-empty h5 {
        margin-bottom: 7px;
        color: var(--training-text);
        font-size: 17px;
        font-weight: 700;
    }

    .training-empty p {
        margin: 0;
        color: var(--training-muted);
        font-size: 13px;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .training-pagination {
        display: flex;
        justify-content: center;
        margin-top: 26px;
        overflow-x: auto;
    }

    .training-pagination nav { max-width: 100%; }

    .training-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .training-pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        margin: 0;
        border: 1px solid #E0E6F0 !important;
        border-radius: 8px !important;
        background: #fff;
        color: var(--training-text);
        font-size: 13px;
        box-shadow: none;
    }

    .training-pagination .page-item.active .page-link {
        background: var(--training-primary);
        border-color: var(--training-primary) !important;
        color: #fff;
    }

    .training-pagination .page-item.disabled .page-link {
        color: #B5BDCB;
        background: #fff;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .training-hero { padding: 34px 28px; }

        .hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .training-hero-description { margin-left: auto; margin-right: auto; }

        .training-actions { justify-content: center; }

        .training-hero-visual { order: 3; margin-top: 6px; }

        .training-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .training-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .training-body { grid-template-columns: 1fr; }

        .training-sidebar { position: static; }

        .training-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {

        .training-page input:not([type="radio"]):not([type="checkbox"]),
        .training-page select,
        .training-page textarea,
        .training-filter-input,
        .training-sort select {
            font-size: 16px !important;
        }

        .training-page { padding: 16px 12px 32px; }

        .training-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .training-hero-title { font-size: 27px; }

        .training-hero-description { font-size: 14px; }

        .training-hero-photo { height: 240px; }

        .training-body { gap: 18px; }

        .training-grid { gap: 16px; }

        .training-filter { padding: 16px; }

        .training-level-list {
            flex-direction: row;
            flex-wrap: wrap;
            gap: 8px;
        }

        .training-level-label {
            padding: 9px 13px;
            border: 1px solid var(--training-border);
            border-radius: 999px;
            background: #fff;
        }

        .training-level-label.active { border-color: #BFD3FA; }

        .training-filter-input { height: 44px; }

        .training-apply-button { height: 46px; }

        .training-apply-button:hover,
        .training-btn-primary:hover,
        .training-card:hover { transform: none; }

        .training-card-image { height: 170px; }

        .training-view-btn { height: 44px; }

        .training-sort { height: 42px; }
    }

    @media (max-width: 600px) {

        .training-actions { flex-direction: column; align-items: stretch; }

        .training-btn-primary { justify-content: center; width: 100%; }

        .training-features { grid-template-columns: 1fr; gap: 10px; }

        .training-feature { padding: 14px 16px; }

        .training-hero-visual { display: none; }

        .training-section-title { font-size: 18px; }

        .training-header-tools {
            width: 100%;
            justify-content: space-between;
        }

        .training-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {

        .training-hero { padding: 24px 18px; }

        .training-hero-title { font-size: 24px; }

        .training-hero-description { font-size: 13px; margin-bottom: 20px; }

        .training-btn-primary { font-size: 13px; padding: 12px 20px; }
    }

    @media (max-width: 360px) {

        .training-page { padding: 14px 8px 28px; }
    }
</style>


<div class="training-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="training-hero">

        <div class="hero-grid">

            {{-- CONTENT --}}
            <div class="training-hero-content">

                <div class="training-label">
                    <i class="bi bi-mortarboard-fill"></i>
                    Student Training
                </div>

                <h1 class="training-hero-title">
                    Learn New Skills
                    <span>Build Your Future</span>
                </h1>

                <p class="training-hero-description">
                    Explore expert-led training programs, strengthen your technical
                    skills, and prepare yourself for real-world career opportunities
                    with industry-focused learning.
                </p>

                <div class="training-actions">
                    <a href="#available-trainings" class="training-btn-primary">
                        <i class="bi bi-grid-fill"></i>
                        Explore Trainings
                    </a>
                </div>

            </div>


            {{-- HERO IMAGE --}}
            <div class="training-hero-visual">
                <img
                    src="{{ asset('assets/img/po.webp') }}"
                    alt="Student training"
                    class="training-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="training-features">

                <div class="training-feature">
                    <div class="training-feature-icon blue">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                    <div>
                        <div class="training-feature-title">Expert-Led Training</div>
                        <div class="training-feature-text">Learn directly from professionals</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon purple">
                        <i class="bi bi-lightbulb-fill"></i>
                    </div>
                    <div>
                        <div class="training-feature-title">Practical Learning</div>
                        <div class="training-feature-text">Build skills through real projects</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon green">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="training-feature-title">Career Growth</div>
                        <div class="training-feature-text">Improve your skills and confidence</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + GRID
    ====================================================== --}}
    <div class="training-body" id="available-trainings">

        {{-- ================= SIDEBAR ================= --}}
        <div class="training-sidebar">

            {{-- FILTER --}}
            <aside class="training-filter" id="training-search">

                <div class="training-filter-header">

                    <h3 class="training-filter-title">
                        <i class="bi bi-sliders"></i>
                        Filters
                    </h3>

                    <a href="{{ url()->current() }}" class="training-clear">Clear all</a>

                </div>

                <form method="GET" action="{{ url()->current() }}" id="training-filter-form">

                    {{-- SEARCH --}}
                    <div class="training-filter-section">
                        <label class="training-filter-label">Search</label>

                        <div class="training-input-wrap">
                            <i class="bi bi-search"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search', '') }}"
                                placeholder="Title, technology, category..."
                                class="training-filter-input"
                                autocomplete="off"
                                enterkeyhint="search"
                            >
                        </div>
                    </div>

                    {{-- CATEGORY --}}
                    <div class="training-filter-section">
                        <label class="training-filter-label">Category</label>

                        <div class="training-input-wrap">
                            <i class="bi bi-tag"></i>
                            <select name="category" class="training-filter-input" style="padding-left:12px;" onchange="this.form.submit()">
                                <option value="">All categories</option>
                                @foreach (($filterOptions['categories'] ?? []) as $cat)
                                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- LEVEL --}}
                    <div class="training-filter-section">
                        <label class="training-filter-label">Level</label>

                        <ul class="training-level-list">

                            @foreach ([
                                ''             => 'All Levels',
                                'beginner'     => 'Beginner',
                                'intermediate' => 'Intermediate',
                                'advanced'     => 'Advanced',
                            ] as $value => $label)

                                <li>
                                    <label class="training-level-label {{ (string) request('level', '') === (string) $value ? 'active' : '' }}">
                                        <input
                                            type="radio"
                                            name="level"
                                            value="{{ $value }}"
                                            {{ (string) request('level', '') === (string) $value ? 'checked' : '' }}
                                            onchange="this.form.submit()"
                                        >
                                        {{ $label }}
                                    </label>
                                </li>

                            @endforeach

                        </ul>
                    </div>

                                        {{-- EXTRA FILTERS --}}
                    @foreach ([
                        'training_type' => ['Delivery', ['recorded' => 'Recorded', 'live' => 'Live', 'hybrid' => 'Hybrid']],
                        'mode'          => ['Mode', ['online' => 'Online', 'offline' => 'Offline', 'hybrid' => 'Online + Offline']],
                    ] as $field => [$flabel, $fopts])
                        <div class="training-filter-section">
                            <label class="training-filter-label">{{ $flabel }}</label>
                            <select name="{{ $field }}" class="training-filter-input" style="padding-left:12px;" onchange="this.form.submit()">
                                <option value="">All</option>
                                @foreach ($fopts as $v => $l)
                                    <option value="{{ $v }}" {{ request($field) === $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <div class="training-filter-section">
                        <label class="training-filter-label">Language</label>
                        <select name="language" class="training-filter-input" style="padding-left:12px;" onchange="this.form.submit()">
                            <option value="">All</option>
                            @foreach (($filterOptions['languages'] ?? []) as $lang)
                                <option value="{{ $lang }}" {{ request('language') === $lang ? 'selected' : '' }}>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="training-filter-section">
                        <label class="training-level-label" style="cursor:pointer;">
                            <input type="checkbox" name="available" value="1" {{ request()->boolean('available') ? 'checked' : '' }} onchange="this.form.submit()">
                            Seats available only
                        </label>
                    </div>
{{-- APPLY --}}
                    <button type="submit" class="training-apply-button">
                        <i class="bi bi-search"></i>
                        Apply Filters
                    </button>

                </form>

            </aside>


            {{-- TIPS BOX --}}
            <div class="training-tips">

                <ul class="training-tips-list">
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Start with <strong>Beginner</strong> level if you're new to a topic.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Search by technology, like <strong>Laravel</strong> or <strong>Python</strong>.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Check the duration to pick a training that fits your schedule.</span>
                    </li>
                </ul>

            </div>

        </div>


        {{-- ================= TRAINING LIST ================= --}}
        <main>

            <div class="training-section-header">

                <div>
                    <h2 class="training-section-title">Available Trainings</h2>
                    <div class="training-section-subtitle">
                        Choose a training and start building your skills
                    </div>
                </div>

                <div class="training-header-tools">

                    @if ($trainings->total() > 0)
                        <span class="training-showing">
                            Showing {{ $trainings->firstItem() }}–{{ $trainings->lastItem() }}
                            of {{ $trainings->total() }} trainings
                        </span>
                    @endif

                    <label class="training-sort">
                        Sort by:
                        <select name="sort" form="training-filter-form" onchange="this.form.submit()">
                            <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most popular</option>
                            <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Highest rated</option>
                            <option value="title"  {{ request('sort') === 'title' ? 'selected' : '' }}>Title (A–Z)</option>
                        </select>
                    </label>

                </div>

            </div>


            @if ($trainings->isNotEmpty())

                <div class="training-grid">

                    @foreach ($trainings as $training)

                        <article class="training-card">

                            <img
                                src="{{ $training->thumbnail_url }}"
                                class="training-card-image"
                                alt="{{ $training->title }}"
                            >

                            <div class="training-card-content">

                                <div class="training-card-badges">

                                    @if ($training->level)
                                        <span class="training-badge level-{{ strtolower($training->level) }}">
                                            {{ ucfirst($training->level) }}
                                        </span>
                                    @endif

                                    @if ($training->category)
                                        <span class="training-badge category">
                                            {{ $training->category }}
                                        </span>
                                    @endif

                                    @if ($training->duration)
                                        <span class="training-badge duration">
                                            {{ $training->duration }}
                                        </span>
                                    @endif

                                </div>

                                <h3 class="training-card-title">{{ $training->title }}</h3>

                                <p class="training-description">
                                    {{ Str::limit($training->short_description ?? '', 120) }}
                                </p>

                                <a
                                    href="{{ route($portal . '.trainings.show', $training) }}"
                                    class="training-view-btn"
                                >
                                    View Training Details
                                    <i class="bi bi-chevron-right"></i>
                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="training-empty">
                    <div class="training-empty-icon">
                        <i class="bi bi-collection"></i>
                    </div>
                    <h5>No Trainings Available</h5>
                    <p>No trainings match your search right now. Please check back soon!</p>
                </div>

            @endif


            @if ($trainings->hasPages())
                <div class="training-pagination">
                    	{{ $trainings->withQueryString()->onEachSide(1)->links('vendor.pagination.tl') }}
                </div>
            @endif

        </main>

    </div>

</div>

@endsection