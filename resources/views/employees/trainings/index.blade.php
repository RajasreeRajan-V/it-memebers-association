@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', 'Browse Trainings')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - EMPLOYEE TRAININGS
       Hero + Filter + Training Cards
    ========================================================== */

    :root {
        --training-primary: #3376F2;
        --training-primary-dark: #245ED1;
        --training-purple: #7C4DFF;
        --training-green: #16A34A;
        --training-bg: #F6F8FC;
        --training-card: #FFFFFF;
        --training-text: #172033f3;
        --training-muted: #667085;
        --training-border: #E5EAF2;
        --training-shadow: 0 8px 28px rgba(31, 41, 55, 0.07);
    }

    /* Prevent horizontal scroll / iOS text auto-resize on this page */
    .training-page,
    .training-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .training-page {
        background: var(--training-bg);
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Remove iOS default styling from form fields */
    .training-page input[type="text"],
    .training-page input[type="search"],
    .training-page select {
        -webkit-appearance: none;
        appearance: none;
    }




    /* =========================================================
       SECTION HEADER
    ========================================================== */

    .training-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 0 0 17px;
    }

    .training-section-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--training-text);
        margin: 0;
    }

    .training-section-subtitle {
        font-size: 13px;
        color: var(--training-muted);
        margin-top: 4px;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .training-body {
        max-width: 1320px;
        margin: 0 auto;
        padding: 28px 28px 50px;
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        scroll-margin-top: 80px;
    }

    #training-search {
        scroll-margin-top: 80px;
    }

    /* =========================================================
       FILTER SIDEBAR
    ========================================================== */

    .training-filter {
        background: #fff;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        padding: 20px;
        box-shadow: var(--training-shadow);
        position: sticky;
        top: 20px;
    }

    .training-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 16px;
        border-bottom: 1px solid #F1F5F9;
    }

    .training-filter-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: var(--training-text);
        font-size: 15px;
        font-weight: 700;
    }

    .training-filter-title i {
        color: var(--training-muted);
        font-size: 14px;
    }

    .training-clear {
        color: var(--training-primary);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .training-clear:hover {
        text-decoration: underline;
    }

    .training-filter-section {
        padding: 17px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .training-filter-section:last-of-type {
        border-bottom: none;
        padding-bottom: 4px;
    }

    .training-filter-label {
        display: block;
        margin-bottom: 10px;
        color: #9AA3B2;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .training-filter-input {
        display: block;
        width: 100%;
        height: 40px;
        padding: 0 12px;
        margin: 0;
        border: 1px solid #DDE3EC;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: var(--training-text);
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
        -webkit-appearance: none;
        appearance: none;
    }

    .training-filter-input:focus {
        border-color: var(--training-primary);
        box-shadow: 0 0 0 3px rgba(51,118,242,.10);
    }

    /* =========================================================
       LEVEL LIST
    ========================================================== */

    .training-level-list {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .training-level-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 9px;
        border-radius: 8px;
        color: #4B5563;
        font-size: 13px;
        cursor: pointer;
        transition: .15s ease;
    }

    .training-level-label:hover {
        background: #F6F8FC;
    }

    .training-level-label.active {
        background: #EAF1FF;
        color: var(--training-primary);
        font-weight: 600;
    }

    .training-level-label input {
        accent-color: var(--training-primary);
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .training-apply-button {
        width: 100%;
        height: 42px;
        margin-top: 8px;
        border: 0;
        border-radius: 9px;
        background: var(--training-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .training-apply-button:hover {
        background: var(--training-primary-dark);
        transform: translateY(-1px);
    }

    /* =========================================================
       TRAINING CARDS
    ========================================================== */

    .training-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .training-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        background: #fff;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .025);
        transition: .2s ease;
    }

    .training-card:hover {
        transform: translateY(-3px);
        border-color: #D5E1FA;
        box-shadow: 0 12px 30px rgba(31, 65, 114, .09);
    }

    .training-card-image {
        width: 100%;
        height: 160px;
        display: block;
        object-fit: cover;
        background: #F1F5F9;
    }

    .training-card-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 16px;
    }

    .training-card-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
    }

    .training-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        background: #EFF6FF;
        color: var(--training-primary);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }

    .training-card-title {
        margin: 0 0 7px;
        color: var(--training-text);
        font-size: 15px;
        line-height: 1.45;
        font-weight: 700;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        word-break: break-word;
    }

    .training-description {
        flex: 1;
        margin: 0 0 16px;
        color: var(--training-muted);
        font-size: 13px;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .training-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 40px;
        border-radius: 8px;
        background: var(--training-primary);
        color: #fff !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-top: auto;
        transition: .2s ease;
    }

    .training-view-btn:hover {
        background: var(--training-primary-dark);
        color: #fff !important;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .training-empty {
        background: #fff;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        padding: 45px 20px;
        text-align: center;
    }

    .training-empty-icon {
        width: 60px;
        height: 60px;
        background: #EEF4FF;
        color: var(--training-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 25px;
    }

    .training-empty h5 {
        font-size: 17px;
        font-weight: 700;
        color: var(--training-text);
        margin-bottom: 7px;
    }

    .training-empty p {
        font-size: 13px;
        color: var(--training-muted);
        margin: 0;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .training-pagination {
        margin-top: 26px;
        display: flex;
        justify-content: center;
    }

    .training-pagination ul {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    /* square box */
    .training-page-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border: 1px solid #E0E6F0;
        border-radius: 8px;
        background: #fff;
        color: #4B5563;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .15s ease;
    }

    a.training-page-box:hover {
        background: var(--training-primary);
        border-color: var(--training-primary);
        color: #fff;
    }

    /* current page = solid blue square */
    .training-page-box.is-active {
        background: var(--training-primary);
        border-color: var(--training-primary);
        color: #fff;
        box-shadow: 0 4px 10px rgba(51, 118, 242, .28);
    }

    .training-page-box.is-disabled {
        background: #F8FAFC;
        color: #CBD2DD;
        cursor: not-allowed;
    }

    .training-page-dots {
        width: 30px;
        text-align: center;
        color: #9AA3B2;
        font-weight: 700;
    }

    .training-page-box svg {
        width: 16px;
        height: 16px;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .training-body {
            grid-template-columns: 1fr;
        }

        .training-filter {
            position: static;
        }

        .training-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }


    @media (max-width: 768px) {

        /* iOS Safari zooms in on any form field under 16px */
        .training-page input:not([type="radio"]):not([type="checkbox"]),
        .training-page select,
        .training-page textarea,
        .training-filter-input {
            font-size: 16px !important;
        }

        .training-filter-input {
            height: 44px;
            border-radius: 10px;
        }

        .training-body {
            padding: 18px 12px 32px;
            gap: 18px;
        }

        .training-grid {
            gap: 16px;
        }

        .training-section-header {
            margin-bottom: 14px;
        }

        .training-filter {
            padding: 16px;
            border-radius: 14px;
        }

        .training-filter-header {
            padding-bottom: 14px;
        }

        .training-filter-section {
            padding: 14px 0;
        }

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
            font-size: 13px;
        }

        .training-level-label.active {
            border-color: #BFD3FA;
            background: #EAF1FF;
        }

        .training-apply-button {
            height: 46px;
            margin-top: 6px;
            border-radius: 11px;
            font-size: 14px;
        }

        .training-apply-button:hover {
            transform: none;
        }

        .training-card:hover {
            transform: none;
        }

        .training-card-image {
            height: 170px;
        }

        .training-view-btn {
            height: 44px;
            font-size: 13.5px;
        }

        .training-pagination {
            margin-top: 22px;
        }
    }

    @media (max-width: 640px) {
    }

    @media (max-width: 600px) {

        .training-section-title {
            font-size: 18px;
        }

        .training-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 380px) {

        .training-body {
            padding: 14px 8px 28px;
        }
    }


</style>


@php
    $activeLevel  = $activeLevel  ?? request('level');
    $activeSearch = $activeSearch ?? request('search');

    $levels = [
        ['value' => '',             'label' => 'All Levels'],
        ['value' => 'beginner',     'label' => 'Beginner'],
        ['value' => 'intermediate', 'label' => 'Intermediate'],
        ['value' => 'advanced',     'label' => 'Advanced'],
    ];
@endphp


<div class="training-page">

    {{-- ============ HERO ============ --}}
    <div class="bg-gradient-to-b from-[#F5F8FF] to-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">

            {{-- Left: text content --}}
            <div class="flex flex-col items-start text-left min-w-0">
                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-semibold text-blue-700 bg-blue-100/70 px-3 sm:px-3.5 py-1.5 rounded-full mb-4 sm:mb-5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3 2 8l10 5 10-5-10-5z"/>
                        <path d="M2 12l10 5 10-5M2 16l10 5 10-5"/>
                    </svg>
                    {{ number_format(method_exists($trainings, 'total') ? $trainings->total() : count($trainings)) }}+ TRAININGS AVAILABLE
                </span>

                <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-3 sm:mb-4">
                    Level Up Your Career,<br>
                    <span class="text-blue-600">Train. Grow. Succeed.</span>
                </h1>

                <p class="text-slate-500 text-[15px] sm:text-base mb-6 sm:mb-7 max-w-md">
                    Browse hands-on trainings and courses curated for your team — from beginner fundamentals to advanced specializations.
                </p>

                {{-- SLIM SEARCH BAR --}}
                <form action="{{ route($portal . '.trainings.index') }}#available-trainings" method="GET"
                      class="w-full flex flex-col sm:flex-row sm:items-center bg-white rounded-lg border border-slate-200 shadow-sm p-1 mb-4 gap-1">

                    <div class="relative sm:flex-[1.3] border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                        </svg>
                        <input type="text" name="search" value="{{ $activeSearch }}" placeholder="Training title or keyword..."
                               class="w-full pl-8 pr-3 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                    <div class="relative sm:flex-1 border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        <select name="level" class="w-full appearance-none pl-8 pr-7 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                            @foreach ($levels as $lvl)
                                <option value="{{ $lvl['value'] }}" @selected($activeLevel === $lvl['value'])>{{ $lvl['label'] }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-5 py-2 sm:py-1.5 rounded-md bg-blue-600 text-white text-[13px] font-semibold hover:bg-blue-700 transition shrink-0">
                        Search
                    </button>
                </form>

                {{-- Hero buttons --}}
                <div class="flex flex-wrap items-center gap-3 w-full">
                    <a href="#available-trainings"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                        Browse Trainings
                    </a>
                    <a href="{{ route('employee.trainings.my-trainings') }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm font-semibold hover:border-blue-400 hover:text-blue-600 transition">
                        My Trainings
                    </a>
                </div>
            </div>

            {{-- Right: hero image with floating badge cards --}}
            <div class="relative flex justify-center lg:justify-end">
                <div class="relative w-full max-w-[300px] sm:max-w-md lg:contents">
                    <img
                        src="{{ asset('assets/img/iou.webp') }}"
                        alt="Trainings hero"
                        class="w-full max-w-md h-auto rounded-xl object-contain"
                        fetchpriority="high"
                        decoding="async"
                        onerror="this.style.display='none'"
                    >

                    <div class="absolute top-3 sm:top-6 left-0 lg:left-4 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3 2 8l10 5 10-5-10-5z"/>
                            </svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Guided Courses</span>
                    </div>

                    <div class="absolute bottom-3 sm:bottom-6 left-0 lg:-left-6 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Track Your Progress</span>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- =====================================================
         BODY: SIDEBAR FILTER + TRAINING GRID
    ====================================================== --}}

    <div class="training-body" id="available-trainings">

        {{-- =================================================
             LEFT: FILTER SIDEBAR
        ================================================== --}}

        <aside class="training-filter" id="training-search">

            <div class="training-filter-header">

                <h3 class="training-filter-title">
                    <i class="bi bi-sliders"></i>
                    Filters
                </h3>

                <a href="{{ url()->current() }}" class="training-clear">
                    Clear all
                </a>

            </div>


            <form method="GET" action="{{ url()->current() }}">

                {{-- SEARCH --}}
                <div class="training-filter-section">

                    <label class="training-filter-label">
                        Search
                    </label>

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


                {{-- CATEGORY --}}
                <div class="training-filter-section">

                    <label class="training-filter-label">
                        Category
                    </label>

                    <select name="category" class="training-filter-input" style="padding-left:12px;" onchange="this.form.submit()">
                                <option value="">All categories</option>
                                @foreach (($filterOptions['categories'] ?? []) as $cat)
                                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>

                </div>


                {{-- LEVEL --}}
                <div class="training-filter-section">

                    <label class="training-filter-label">
                        Level
                    </label>

                    <ul class="training-level-list">

                        {{-- ALL LEVELS --}}
                        <li>

                            <label class="training-level-label {{ request('level', '') === '' ? 'active' : '' }}">

                                <input
                                    type="radio"
                                    name="level"
                                    value=""
                                    {{ request('level', '') === '' ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                >

                                All Levels

                            </label>

                        </li>


                        {{-- BEGINNER --}}
                        <li>

                            <label class="training-level-label {{ request('level') === 'beginner' ? 'active' : '' }}">

                                <input
                                    type="radio"
                                    name="level"
                                    value="beginner"
                                    {{ request('level') === 'beginner' ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                >

                                Beginner

                            </label>

                        </li>


                        {{-- INTERMEDIATE --}}
                        <li>

                            <label class="training-level-label {{ request('level') === 'intermediate' ? 'active' : '' }}">

                                <input
                                    type="radio"
                                    name="level"
                                    value="intermediate"
                                    {{ request('level') === 'intermediate' ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                >

                                Intermediate

                            </label>

                        </li>


                        {{-- ADVANCED --}}
                        <li>

                            <label class="training-level-label {{ request('level') === 'advanced' ? 'active' : '' }}">

                                <input
                                    type="radio"
                                    name="level"
                                    value="advanced"
                                    {{ request('level') === 'advanced' ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                >

                                Advanced

                            </label>

                        </li>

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

                    <i class="bi bi-search me-1"></i>

                    Apply Filters

                </button>

            </form>

        </aside>


        {{-- =================================================
             RIGHT: TRAINING LIST
        ================================================== --}}

        <main>

            <div class="training-section-header">

                <div>

                    <h2 class="training-section-title">
                        Available Trainings
                    </h2>

                    <div class="training-section-subtitle">
                        Choose a training and start building your skills
                    </div>

                </div>

            </div>


            {{-- TRAINING GRID --}}
            @if ($trainings->isNotEmpty())

                <div class="training-grid">

                    @foreach ($trainings as $training)

                        <article class="training-card">

                            {{-- TRAINING IMAGE --}}
                          <img
    src="{{ $training->thumbnail_url }}"
    class="training-card-image"
    alt="{{ $training->title }}"
>

                            <div class="training-card-content">

                                {{-- BADGES --}}
                                <div class="training-card-badges">

                                    @if ($training->level)

                                        <span class="training-badge">
                                            {{ ucfirst($training->level) }}
                                        </span>

                                    @endif


                                    @if ($training->category)

                                        <span class="training-badge">
                                            {{ $training->category }}
                                        </span>

                                    @endif


                                    @if ($training->duration)

                                        <span class="training-badge">
                                            {{ $training->duration }}
                                        </span>

                                    @endif

                                </div>


                                {{-- TITLE --}}
                                <h3 class="training-card-title">
                                    {{ $training->title }}
                                </h3>


                                {{-- DESCRIPTION --}}
                                <p class="training-description">

                                    {{ Str::limit(
                                        $training->short_description ?? '',
                                        100
                                    ) }}

                                </p>


                                {{-- DETAILS BUTTON --}}
                                <a
                                    href="{{ route($portal . '.trainings.show', $training) }}"
                                    class="training-view-btn"
                                >

                                    View Training Details

                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="training-empty">

                    <div class="training-empty-icon">
                        <i class="bi bi-collection"></i>
                    </div>

                    <h5>
                        No Trainings Available
                    </h5>

                    <p>
                        No trainings match your search right now.
                        Please check back soon!
                    </p>

                </div>

            @endif


            {{-- PAGINATION (blue square boxes) --}}
            @if ($trainings->hasPages())

                @php
                    $trainings->withQueryString();
                    $tpCurrent = $trainings->currentPage();
                    $tpLast    = $trainings->lastPage();

                    // window: current +/- 1, always show first & last
                    $tpPages = collect([1, $tpLast])
                        ->merge(range(max(1, $tpCurrent - 1), min($tpLast, $tpCurrent + 1)))
                        ->unique()->sort()->values();
                @endphp

                <nav class="training-pagination" role="navigation" aria-label="Pagination Navigation">
                    <ul>

                        {{-- Previous --}}
                        <li>
                            @if ($trainings->onFirstPage())
                                <span class="training-page-box is-disabled" aria-disabled="true">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                </span>
                            @else
                                <a href="{{ $trainings->previousPageUrl() }}#available-trainings" rel="prev" aria-label="Previous page" class="training-page-box">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                </a>
                            @endif
                        </li>

                        {{-- Page numbers --}}
                        @foreach ($tpPages as $i => $page)
                            @if ($i > 0 && $page - $tpPages[$i - 1] > 1)
                                <li><span class="training-page-dots">&hellip;</span></li>
                            @endif
                            <li>
                                @if ($page === $tpCurrent)
                                    <span class="training-page-box is-active" aria-current="page">{{ $page }}</span>
                                @else
                                    <a href="{{ $trainings->url($page) }}#available-trainings" aria-label="Go to page {{ $page }}" class="training-page-box">{{ $page }}</a>
                                @endif
                            </li>
                        @endforeach

                        {{-- Next --}}
                        <li>
                            @if ($trainings->hasMorePages())
                                <a href="{{ $trainings->nextPageUrl() }}#available-trainings" rel="next" aria-label="Next page" class="training-page-box">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </a>
                            @else
                                <span class="training-page-box is-disabled" aria-disabled="true">
                                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </span>
                            @endif
                        </li>

                    </ul>
                </nav>

            @endif

        </main>

    </div>

</div>

@endsection