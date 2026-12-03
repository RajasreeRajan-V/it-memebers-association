@extends('layouts.app')

@section('title', 'Articles')

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .modal-body-text {
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* ------------------------------------------------------------
       Base / overflow protection
       (overflow-x: clip keeps position: sticky working)
    ------------------------------------------------------------ */
    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .articles-page {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
        overflow-x: clip;
    }

    .article-main-grid,
    .article-main-column,
    .article-card,
    .trending-list {
        min-width: 0;
    }

    .article-main-column,
    .article-card {
        width: 100%;
    }

    .article-card img {
        display: block;
        max-width: 100%;
    }

    .trending-list button {
        min-width: 0;
        width: 100%;
    }

    .trending-list img {
        flex-shrink: 0;
    }

    #browse-articles {
        scroll-margin-top: 1rem;
    }

    /* Side spacing (same look as the Jobs page).
       Change 6vw / 7.5rem to increase or decrease the left & right space. */
    .articles-container {
        width: 100%;
        max-width: 1920px;
        margin-left: auto;
        margin-right: auto;
        padding-left: clamp(1rem, 6vw, 7.5rem);
        padding-right: clamp(1rem, 6vw, 7.5rem);
        box-sizing: border-box;
    }

    .hide-scrollbar {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    /* Category scrollbar */
    .category-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .category-scroll::-webkit-scrollbar-track {
        background: transparent;
    }

    .category-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 20px;
    }

    /* Remove iOS default styling on form fields */
    input[type="text"],
    input[type="search"],
    select,
    textarea {
        -webkit-appearance: none;
        appearance: none;
        border-radius: 0.5rem;
    }

    /* ------------------------------------------------------------
       iPHONE / TOUCH DEVICES — STOP AUTO-ZOOM ON FOCUS
       iOS Safari zooms any field with font-size under 16px.
    ------------------------------------------------------------ */
    @media (hover: none) and (pointer: coarse) {
        input,
        select,
        textarea {
            font-size: 16px !important;
        }

        .like-btn,
        .comment-toggle-btn {
            padding: 0.4rem 0.35rem;
            min-height: 36px;
        }

        .emoji-toggle-btn {
            padding: 0.25rem;
        }
    }

    /* ------------------------------------------------------------
       Article modal (bottom sheet on mobile, centered on desktop)
    ------------------------------------------------------------ */
    #article-modal-overlay {
        padding: 0;
        align-items: flex-end;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
    }

    .article-modal-panel {
        margin: 0;
        border-radius: 1rem 1rem 0 0;
        max-height: 92vh;
        max-height: 92dvh;
        min-height: 0;
    }

    #modal-content {
        min-height: 0;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        padding-bottom: calc(1.25rem + env(safe-area-inset-bottom, 0px));
    }

    @media (min-width: 640px) {
        #article-modal-overlay {
            padding: 5rem 1rem 1rem;
            align-items: center;
        }

        .article-modal-panel {
            margin: 2rem 0;
            border-radius: 1rem;
            max-height: 90vh;
            max-height: 90dvh;
        }
    }

    /* ------------------------------------------------------------
       Tablet & below
    ------------------------------------------------------------ */
    @media (max-width: 1023px) {
        .article-main-grid {
            grid-template-columns: 1fr !important;
        }
    }

    /* ------------------------------------------------------------
       Mobile
    ------------------------------------------------------------ */
    @media (max-width: 767px) {
        .article-hero-grid {
            grid-template-columns: 1fr !important;
        }

        /* Search form: stacked fields */
        .article-search-form {
            flex-direction: column;
            padding: 0.5rem;
            gap: 0.5rem;
        }

        .article-search-form .search-divider {
            display: none;
        }

        .article-search-form .search-field {
            width: 100%;
            flex: none;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
        }

        .article-search-form .search-field input,
        .article-search-form .search-field select {
            min-height: 44px;
        }

        .article-search-form button[type="submit"] {
            width: 100%;
            min-height: 44px;
        }

        /* Card: image left, content right, meta moves under title */
        .article-card-head {
            flex-direction: column;
            gap: 0.4rem;
        }

        .article-card-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.25rem 0.75rem;
            text-align: left !important;
        }

        .article-card-meta p {
            justify-content: flex-start !important;
            margin-top: 0 !important;
        }

        .article-heading-row .article-new-btn span.label-long {
            display: none;
        }
    }

    @media (max-width: 380px) {
        .comment-form {
            flex-direction: column;
        }

        .comment-form > button[type="submit"] {
            width: 100%;
        }
    }

    /* ============================================================
       PAGINATION - BLUE SMALL SQUARE BOX
    ============================================================ */
    .article-pagination-wrap {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }

    .article-pagination-wrap .tl-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        margin: 0;
    }

    .article-pagination-wrap .tl-pagination-inner {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
        padding: 6px 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    /* Small Square Box styling for numbers & arrows */
    .article-pagination-wrap .tl-page-number,
    .article-pagination-wrap .tl-page-arrow {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 35px !important;
        min-width: 35px !important;
        height: 35px !important;
        padding: 0 !important;
        border: 1.5px solid #dbeafe !important;
        border-radius: 6px !important;
        background: #ffffff !important;
        color: #1e293b !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        box-sizing: border-box !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        transition: all 0.18s ease !important;
        cursor: pointer !important;
    }

    .article-pagination-wrap .tl-page-arrow svg {
        width: 14px !important;
        height: 14px !important;
        stroke-width: 2.5 !important;
        flex-shrink: 0 !important;
    }

    /* Inactive Hover: Soft blue background, primary blue border & text, subtle lift */
    .article-pagination-wrap .tl-page-number:not(.active):hover,
    .article-pagination-wrap .tl-page-arrow:not(.disabled):hover {
        background: #eff6ff !important;
        border-color: #2563eb !important;
        color: #2563eb !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.16) !important;
    }

    /* Active: Vibrant Blue Small Square Box */
    .article-pagination-wrap .tl-page-number.active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.35) !important;
        cursor: default !important;
        transform: none !important;
    }

    /* Disabled arrow: clean muted square */
    .article-pagination-wrap .tl-page-arrow.disabled {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        opacity: 0.5 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
        box-shadow: none !important;
        transform: none !important;
    }

    .article-pagination-wrap .tl-page-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 35px;
        color: #94a3b8;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    /* ------------------------------------------------------------
       Fallback support for standard Laravel Tailwind / Bootstrap pagination
    ------------------------------------------------------------ */
    .article-pagination-wrap nav {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
    }

    .article-pagination-wrap nav > div:first-child:not(:only-child) {
        display: none !important;
    }

    .article-pagination-wrap nav > div:last-child {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        width: 100% !important;
    }

    .article-pagination-wrap nav span.relative.z-0.inline-flex,
    .article-pagination-wrap ul.pagination {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        padding: 6px 10px !important;
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04) !important;
    }

    .article-pagination-wrap nav a,
    .article-pagination-wrap nav span[aria-current="page"],
    .article-pagination-wrap nav span[aria-disabled="true"],
    .article-pagination-wrap ul.pagination li > a,
    .article-pagination-wrap ul.pagination li > span {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 35px !important;
        min-width: 35px !important;
        height: 35px !important;
        padding: 0 !important;
        border: 1.5px solid #dbeafe !important;
        border-radius: 6px !important;
        background: #ffffff !important;
        color: #1e293b !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        transition: all 0.18s ease !important;
        text-decoration: none !important;
    }

    .article-pagination-wrap nav a:hover,
    .article-pagination-wrap ul.pagination li > a:hover {
        background: #eff6ff !important;
        border-color: #2563eb !important;
        color: #2563eb !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.16) !important;
    }

    .article-pagination-wrap nav span[aria-current="page"],
    .article-pagination-wrap ul.pagination li.active > span,
    .article-pagination-wrap ul.pagination li.active > a {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.35) !important;
    }

    .article-pagination-wrap nav span[aria-disabled="true"],
    .article-pagination-wrap ul.pagination li.disabled > span {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        opacity: 0.5 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }

    .article-pagination-wrap svg {
        width: 14px !important;
        height: 14px !important;
    }
</style>
@endpush


@section('content')

@php
    $categories = $categories ?? [
        [
            'slug' => null,
            'label' => 'All Articles',
            'count' => 0,
        ],
    ];

    $articles = $articles ?? collect();
    $trendingArticles = $trendingArticles ?? collect();
    $activeTab = $activeTab ?? 'all';
    $activeCategory = $activeCategory ?? null;
    $sort = $sort ?? 'latest';
    $search = $search ?? request('q', '');
@endphp


<div class="articles-page bg-white min-h-screen">

    {{-- =========================================================
         HERO
    ========================================================== --}}
    <section class="bg-gradient-to-b from-[#F5F8FF] to-white border-b border-slate-100">

        {{-- Hero vertical spacing reduced (was py-8 sm:py-10 lg:py-14) --}}
        <div class="articles-container py-6 sm:py-8 lg:py-10">

            <div class="article-hero-grid grid md:grid-cols-2 gap-8 lg:gap-14 items-center">

                {{-- LEFT --}}
                <div class="min-w-0">

                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 bg-blue-100/70 px-3.5 py-1.5 rounded-full mb-4 sm:mb-5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                        </svg>
                        {{ $categories[0]['count'] ?? 0 }} ARTICLES
                    </span>

                    <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-3 sm:mb-4">
                        Discover.<br>
                        <span class="text-blue-600">Learn. Grow.</span>
                    </h1>

                    <p class="text-slate-500 text-sm sm:text-base mb-6 sm:mb-7 max-w-xl">
                        Explore expert insights, tutorials, career advice
                        & industry trends published by employers &
                        professionals like you.
                    </p>

                    {{-- SEARCH --}}
                    <form
                        action="{{ route('employee.articles.index') }}"
                        method="GET"
                        class="article-search-form w-full flex items-stretch bg-white rounded-xl shadow-lg shadow-blue-900/5 border border-slate-100 p-1.5 mb-5 sm:mb-6 gap-1"
                    >

                        {{-- Search --}}
                        <div class="search-field relative flex-[1.4] min-w-0">
                            <svg
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                            >
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                            </svg>

                            <input
                                type="text"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Search articles, topics..."
                                enterkeyhint="search"
                                autocomplete="off"
                                class="w-full h-full pl-9 pr-3 py-2.5 rounded-lg text-sm text-slate-700 placeholder-slate-400 bg-transparent focus:outline-none"
                            >
                        </div>

                        <div class="search-divider w-px bg-slate-200 my-1.5"></div>

                        {{-- Category --}}
                        <div class="search-field search-category relative flex-1 min-w-0">
                            <svg
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                            >
                                <path d="M4 6h16M7 12h10M10 18h4"/>
                            </svg>

                            <select
                                name="category"
                                class="w-full h-full appearance-none pl-9 pr-8 py-2.5 rounded-lg text-sm text-slate-700 bg-transparent focus:outline-none cursor-pointer"
                            >
                                <option value="">All Categories</option>

                                @foreach ($categories as $cat)
                                    @if ($cat['slug'])
                                        <option
                                            value="{{ $cat['slug'] }}"
                                            {{ $activeCategory === $cat['slug'] ? 'selected' : '' }}
                                        >
                                            {{ $cat['label'] }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>

                            <svg
                                class="absolute right-2 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none"
                                fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                            >
                                <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>

                        <button
                            type="submit"
                            class="px-6 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shrink-0"
                        >
                            Search
                        </button>

                    </form>

                    {{-- POPULAR --}}
                    <div class="hide-scrollbar flex flex-nowrap items-center gap-2 text-sm w-full overflow-x-auto pb-1">

                        <span class="text-slate-400 font-medium mr-1 shrink-0">Popular:</span>

                        @foreach ([
                            'Career Advice' => 'career-advice',
                            'Web Dev' => 'web-development',
                            'AIML' => 'artificial-intelligence',
                            'Productivity' => 'productivity'
                        ] as $label => $slug)
                            <a
                                href="{{ route('employee.articles.index', ['category' => $slug]) }}#browse-articles"
                                class="shrink-0 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-slate-600 hover:border-blue-400 hover:text-blue-600 transition whitespace-nowrap"
                            >
                                {{ $label }}
                            </a>
                        @endforeach

                    </div>

                </div>

                {{-- RIGHT HERO IMAGE (hidden on phones to get to content faster) --}}
                <div class="relative hidden md:flex justify-center md:justify-end min-w-0">

                    {{-- Image size (was max-w-lg). Change max-w-sm / lg:max-w-[440px] to adjust. --}}
                    <div class="relative w-full max-w-sm lg:max-w-[440px]">

                        <img
                            src="{{ asset('assets/img/0113.webp') }}"
                            alt="Articles"
                            class="block w-full max-w-full h-auto rounded-xl object-cover"
                            onerror="this.style.display='none'"
                        >

                       

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         MAIN CONTENT
    ========================================================== --}}
    <div class="article-main-grid articles-container py-6 sm:py-8 grid lg:grid-cols-[280px_minmax(0,1fr)_300px] gap-5 lg:gap-6">

        {{-- Mobile filter toggle --}}
        <div class="lg:hidden">
            <button
                type="button"
                id="filters-toggle"
                aria-expanded="false"
                aria-controls="filters-aside"
                class="w-full flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm"
            >
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 6h16M7 12h10M10 18h4"/>
                    </svg>
                    Filters & Categories
                </span>

                <svg id="filters-chevron" class="w-4 h-4 text-slate-400 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>


        {{-- =====================================================
             LEFT FILTERS
        ====================================================== --}}
        <aside
            id="filters-aside"
            class="hidden lg:block bg-white rounded-xl border border-slate-200 shadow-sm p-5 h-fit lg:sticky lg:top-6"
        >

            {{-- Header --}}
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">

                <h3 class="flex items-center gap-2 text-base font-semibold text-slate-800">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 6h16M7 12h10M10 18h4"/>
                    </svg>
                    Filters
                </h3>

                <a href="{{ route('employee.articles.index') }}" class="text-sm font-medium text-blue-600 hover:underline">
                    Clear all
                </a>

            </div>


            {{-- Categories --}}
            <div class="py-4 border-b border-slate-100">

                <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Categories</h4>

                <ul class="category-scroll space-y-1 max-h-60 lg:max-h-72 overflow-y-auto pr-1">

                    @foreach ($categories as $cat)

                        @php
                            $isActive = $activeCategory === $cat['slug'];

                            $params = [];

                            if ($cat['slug']) {
                                $params['category'] = $cat['slug'];
                            }

                            if ($search !== '') {
                                $params['q'] = $search;
                            }

                            if ($sort !== 'latest') {
                                $params['sort'] = $sort;
                            }

                            $catUrl = route('employee.articles.index', $params) . '#browse-articles';
                        @endphp

                        <li>
                            <a
                                href="{{ $catUrl }}"
                                class="flex items-center justify-between gap-3 px-2.5 py-2 lg:py-1.5 rounded-md text-sm transition
                                {{ $isActive
                                    ? 'bg-blue-50 text-blue-600 font-medium'
                                    : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800'
                                }}"
                            >
                                <span class="truncate">{{ $cat['label'] }}</span>

                                <span class="text-xs shrink-0 {{ $isActive ? 'text-blue-500' : 'text-slate-400' }}">
                                    {{ $cat['count'] }}
                                </span>
                            </a>
                        </li>

                    @endforeach

                </ul>

            </div>


            {{-- Sort Filter --}}
            <form action="{{ route('employee.articles.index') }}#browse-articles" method="GET">

                @if ($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                @endif

                @if ($search !== '')
                    <input type="hidden" name="q" value="{{ $search }}">
                @endif

                <div class="py-4">

                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Sort By</h4>

                    <select
                        name="sort"
                        class="w-full border border-slate-200 rounded-md text-sm py-2 lg:py-1.5 px-2 text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/40"
                    >
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="most-viewed" {{ $sort === 'most-viewed' ? 'selected' : '' }}>Most Viewed</option>
                        <option value="most-liked" {{ $sort === 'most-liked' ? 'selected' : '' }}>Most Liked</option>
                    </select>

                </div>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-blue-600 text-white text-sm font-medium py-2.5 lg:py-2 hover:bg-blue-700 transition"
                >
                    Apply Filters
                </button>

            </form>

        </aside>


        {{-- =====================================================
             CENTER
        ====================================================== --}}
        <main id="browse-articles" class="article-main-column">

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Heading --}}
            <div class="article-heading-row flex items-center justify-between gap-3 mb-4 sm:mb-5">

                <h2 class="text-[13px] font-bold text-slate-500 uppercase tracking-[0.12em]">Browse Articles</h2>

                <div class="flex items-center gap-2 shrink-0">
                    <a
                        href="{{ route('employee.articles.my') }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white text-slate-700 text-sm font-semibold px-3.5 py-2 hover:bg-slate-50 transition"
                    >
                        <span>My Articles</span>
                    </a>

                    <a
                        href="{{ route('employee.articles.create') }}"
                        class="article-new-btn inline-flex items-center gap-1.5 rounded-lg bg-blue-600 text-white text-sm font-semibold px-3.5 sm:px-4 py-2 hover:bg-blue-700 transition shrink-0"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 5v14M5 12h14"/>
                        </svg>
                        <span>New Article</span>
                    </a>
                </div>

            </div>


            {{-- Tabs + Sort --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-2 mb-4 sm:mb-5">

                <div class="flex items-center gap-6 text-[15px]">

                    <a
                        href="{{ route('employee.articles.index', array_filter([
                            'q' => $search,
                            'category' => $activeCategory
                        ])) }}#browse-articles"
                        class="pb-2 -mb-[9px] border-b-2 font-semibold tracking-tight transition
                        {{ $activeTab === 'all'
                            ? 'border-blue-600 text-blue-600'
                            : 'border-transparent text-slate-500 hover:text-slate-700'
                        }}"
                    >
                        All Articles
                    </a>

                    <a
                        href="{{ route('employee.articles.index', array_filter([
                            'tab' => 'trending',
                            'q' => $search,
                            'category' => $activeCategory
                        ])) }}#browse-articles"
                        class="pb-2 -mb-[9px] border-b-2 font-semibold tracking-tight transition
                        {{ $activeTab === 'trending'
                            ? 'border-blue-600 text-blue-600'
                            : 'border-transparent text-slate-500 hover:text-slate-700'
                        }}"
                    >
                        Trending
                    </a>

                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-slate-500">

                    Sort by:

                    <select
                        onchange="updateSort(this.value)"
                        class="border border-slate-200 rounded-md text-sm font-medium py-1.5 px-2.5 text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/40"
                    >
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="most-viewed" {{ $sort === 'most-viewed' ? 'selected' : '' }}>Most Viewed</option>
                        <option value="most-liked" {{ $sort === 'most-liked' ? 'selected' : '' }}>Most Liked</option>
                    </select>

                </label>

            </div>


            {{-- =================================================
                 ARTICLE CARDS
            ================================================== --}}
            <div class="space-y-3">

                @forelse ($articles as $article)

                    @php
                        $articleImage = tln_media_url($article->image);

                        $authorName = is_string($article->author ?? null)
                            ? $article->author
                            : ($article->author->name ?? 'Unknown Author');

                        $isLiked = in_array($article->id, $likedArticleIds ?? []);
                    @endphp


                    <article class="article-card bg-white border border-slate-200 rounded-xl px-3 sm:px-4 py-3 sm:py-3.5 hover:shadow-sm hover:border-slate-300 transition">

                        <div class="article-card-top flex items-start gap-3">

                            {{-- ARTICLE IMAGE --}}
                            <button type="button" class="article-open-btn shrink-0" data-article-id="{{ $article->id }}">

                                @if ($articleImage)
                                    <img
                                        src="{{ $articleImage }}"
                                        alt="{{ $article->title }}"
                                        loading="lazy"
                                        class="block w-14 h-14 sm:w-16 sm:h-16 object-cover rounded-lg bg-slate-100"
                                    >
                                @else
                                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 font-bold text-lg">
                                        {{ strtoupper(substr($article->title, 0, 1)) }}
                                    </div>
                                @endif

                            </button>


                            {{-- ARTICLE CONTENT --}}
                            <div class="flex-1 min-w-0">

                                <div class="article-card-head flex items-start justify-between gap-3">

                                    <div class="min-w-0">

                                        <div class="flex items-center flex-wrap gap-2">

                                            <button type="button" class="article-open-btn text-left min-w-0" data-article-id="{{ $article->id }}">
                                                <h2 class="text-[14.5px] font-bold text-slate-900 hover:text-blue-600 transition leading-snug tracking-tight break-words">
                                                    {{ $article->title }}
                                                </h2>
                                            </button>

                                            <span class="inline-flex items-center text-[10px] font-bold tracking-wide text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full uppercase shrink-0">
                                                {{ $article->category }}
                                            </span>

                                        </div>

                                        <p class="text-[12.5px] text-slate-500 font-medium mt-1 truncate">
                                            {{ $authorName }} · {{ $article->read_minutes ?? 5 }} min read
                                        </p>

                                    </div>


                                    {{-- Views --}}
                                    <div class="article-card-meta text-right shrink-0">

                                        <p class="text-emerald-600 font-bold text-[13.5px] flex items-center justify-end gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            {{ number_format($article->views_count ?? 0) }}
                                        </p>

                                        <p class="text-[11.5px] text-slate-400 font-medium mt-1">
                                            {{ optional($article->published_at)->diffForHumans() ?? 'Pending' }}
                                        </p>

                                    </div>

                                </div>


                                {{-- LIKE / COMMENT --}}
                                <div class="flex items-center gap-2 mt-2">

                                    <span class="ml-auto flex items-center gap-2 sm:gap-3">

                                        {{-- LIKE --}}
                                        <button
                                            type="button"
                                            class="like-btn flex items-center gap-1 text-[12.5px] font-medium transition
                                            {{ $isLiked ? 'text-red-500' : 'text-slate-400 hover:text-red-400' }}"
                                            data-article-id="{{ $article->id }}"
                                            data-liked="{{ $isLiked ? '1' : '0' }}"
                                        >
                                            <svg
                                                class="like-icon w-3.5 h-3.5"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                fill="{{ $isLiked ? 'currentColor' : 'none' }}"
                                            >
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                                            </svg>

                                            <span class="like-count">{{ $article->likes_count ?? 0 }}</span>
                                        </button>

                                        {{-- COMMENT --}}
                                        <button
                                            type="button"
                                            class="comment-toggle-btn flex items-center gap-1 text-[12.5px] font-medium text-slate-400 hover:text-blue-600"
                                            data-article-id="{{ $article->id }}"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 1 1 8.5-8.5z"/>
                                                <path d="M8 10h8M8 14h5" stroke-linecap="round"/>
                                            </svg>

                                            <span class="comment-count">{{ $article->comments_count ?? 0 }}</span>
                                        </button>

                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             COMMENT PANEL
                        ================================================== --}}
                        <div id="comments-panel-{{ $article->id }}" class="hidden mt-4 pt-4 border-t border-slate-100">

                            <form class="comment-form flex items-start gap-2 mb-4" data-article-id="{{ $article->id }}">

                                @csrf

                                <div class="relative flex-1 min-w-0">

                                    <textarea
                                        name="body"
                                        rows="2"
                                        required
                                        maxlength="1000"
                                        placeholder="Write a comment..."
                                        class="comment-textarea w-full rounded-md border border-slate-200 pl-3 pr-10 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-400"
                                    ></textarea>

                                    <button
                                        type="button"
                                        class="emoji-toggle-btn absolute right-2 bottom-2 text-slate-400 hover:text-amber-500 transition"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="9"/>
                                            <path d="M8.5 14s1.2 2 3.5 2 3.5-2 3.5-2" stroke-linecap="round"/>
                                            <path d="M9 9h.01M15 9h.01" stroke-linecap="round"/>
                                        </svg>
                                    </button>

                                    <div class="emoji-picker hidden absolute bottom-10 right-0 z-30 bg-white border border-slate-200 rounded-lg shadow-lg p-2 grid grid-cols-6 gap-1 w-56 max-w-[calc(100vw-3rem)]">
                                        @foreach ([
                                            '😀','😂','😍','😊','👍','🙌',
                                            '🎉','🔥','😢','😮','❤️','👏',
                                            '🤔','😎','🙏','💯','😅','🥳'
                                        ] as $emoji)
                                            <button type="button" class="emoji-option text-lg leading-none hover:bg-slate-100 rounded p-1">{{ $emoji }}</button>
                                        @endforeach
                                    </div>

                                </div>

                                <button
                                    type="submit"
                                    class="rounded-md bg-blue-600 text-white text-sm font-semibold px-4 py-2 hover:bg-blue-700 transition shrink-0"
                                >
                                    Post
                                </button>

                            </form>

                            <div class="comment-list space-y-3">

                                @foreach ($article->comments as $comment)
                                    @php
                                        $commentUser = $comment->user;
                                        $commentImage = $commentUser && !empty($commentUser->profile_image)
                                            ? tln_media_url($commentUser->profile_image)
                                            : null;

                                        $commentRole = ucfirst(strtolower($commentUser->role ?? 'member'));
                                    @endphp

                                    <div class="flex gap-2.5" data-comment-id="{{ $comment->id }}">

                                        @if ($commentImage)
                                            <img
                                                src="{{ $commentImage }}"
                                                alt="{{ $commentUser->name ?? 'User' }}"
                                                class="w-8 h-8 rounded-full object-cover shrink-0 border border-slate-200"
                                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                            >
                                            <span class="hidden w-8 h-8 rounded-full bg-slate-200 items-center justify-center text-xs font-bold text-slate-500 shrink-0">
                                                {{ strtoupper(substr($commentUser->name ?? 'U', 0, 1)) }}
                                            </span>
                                        @else
                                            <span class="w-8 h-8 rounded-full bg-slate-200 inline-flex items-center justify-center text-xs font-bold text-slate-500 shrink-0">
                                                {{ strtoupper(substr($commentUser->name ?? 'U', 0, 1)) }}
                                            </span>
                                        @endif

                                        <div class="min-w-0 flex-1">

                                            <div class="flex items-center flex-wrap gap-x-2 gap-y-1">
                                                <p class="text-sm font-semibold text-slate-700">{{ $commentUser->name ?? 'Unknown User' }}</p>

                                                <span class="inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700">
                                                    {{ $commentRole }}
                                                </span>

                                                <p class="text-xs font-medium text-slate-400">{{ $comment->created_at->diffForHumans() }}</p>

                                                @if ((int) auth()->id() === (int) $comment->user_id)
                                                    <button
                                                        type="button"
                                                        class="comment-delete-btn ml-auto text-xs font-semibold text-rose-500 hover:text-rose-700"
                                                        data-comment-id="{{ $comment->id }}"
                                                        data-article-id="{{ $article->id }}"
                                                        data-delete-url="{{ route('employee.articles.comments.destroy', $comment->id) }}"
                                                        title="Delete comment"
                                                        aria-label="Delete comment"
                                                    >
                                                        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                                                    </button>
                                                @endif
                                            </div>

                                            <p class="text-sm text-slate-600 mt-0.5 leading-relaxed break-words">{{ $comment->body }}</p>

                                        </div>

                                    </div>
                                @endforeach

                                @if ($article->comments->isEmpty())
                                    <p class="no-comments-msg text-sm text-slate-400">
                                        No comments yet — be the first to share your thoughts.
                                    </p>
                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="text-center border border-slate-200 rounded-xl py-14 px-5">

                        <div class="w-14 h-14 mx-auto rounded-full bg-blue-50 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m20 20-3.5-3.5"/>
                            </svg>
                        </div>

                        <h3 class="text-lg font-semibold text-slate-700">No articles found</h3>

                        <p class="text-sm text-slate-400 mt-1">Try a different search or filter.</p>

                    </div>

                @endforelse

            </div>


            {{-- Pagination --}}
            @if (isset($articles) && method_exists($articles, 'links') && $articles->hasPages())
                <div class="article-pagination-wrap mt-8">
                    {{ $articles->withQueryString()->links('vendor.pagination.tl') }}
                </div>
            @endif

        </main>


        {{-- =====================================================
             RIGHT TRENDING
        ====================================================== --}}
        <aside class="space-y-6 min-w-0">

            <div>

                <div class="flex items-center justify-between mb-3">

                    <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase">Trending Articles</h3>

                    <a
                        href="{{ route('employee.articles.index', ['tab' => 'trending']) }}#browse-articles"
                        class="text-sm font-medium text-blue-600 hover:underline"
                    >
                        View All
                    </a>

                </div>

                <ul class="trending-list space-y-4">

                    @forelse ($trendingArticles->take(4) as $t)

                        @php
                            $trendingImage = tln_media_url($t->image);
                        @endphp

                        <li>

                            <button type="button" class="article-open-btn flex gap-3 group text-left" data-article-id="{{ $t->id }}">

                                @if ($trendingImage)
                                    <img
                                        src="{{ $trendingImage }}"
                                        alt="{{ $t->title }}"
                                        loading="lazy"
                                        class="w-14 h-14 rounded-md object-cover shrink-0 bg-slate-100"
                                    >
                                @else
                                    <div class="w-14 h-14 rounded-md bg-blue-50 flex items-center justify-center text-blue-600 font-bold shrink-0">
                                        {{ strtoupper(substr($t->title, 0, 1)) }}
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-medium text-slate-800 group-hover:text-blue-600 leading-snug line-clamp-2">
                                        {{ $t->title }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">{{ $t->read_minutes ?? 5 }} min read</p>

                                </div>

                            </button>

                        </li>

                    @empty

                        <li class="text-sm text-slate-400">No trending articles yet.</li>

                    @endforelse

                </ul>

            </div>


            {{-- INFO CARD --}}
            <div class="rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 p-5 sm:p-6 text-white">

                <h3 class="font-semibold text-lg mb-3">Explore the Latest Tech Insights</h3>

                <p class="text-sm text-blue-100 leading-6 mb-5">
                    Discover expert-written articles on software development,
                    AI, cybersecurity, cloud computing, data science, DevOps,
                    mobile development, UI/UX, and many more IT topics.
                </p>

                <div class="space-y-2 text-sm">
                    <div class="flex items-center gap-2"><span>📘</span><span>Expert Technical Articles</span></div>
                    <div class="flex items-center gap-2"><span>💡</span><span>Programming Tips & Tutorials</span></div>
                    <div class="flex items-center gap-2"><span>🚀</span><span>Latest Technology Trends</span></div>
                    <div class="flex items-center gap-2"><span>🎯</span><span>Career Growth & Best Practices</span></div>
                </div>

            </div>

        </aside>

    </div>

</div>


{{-- =============================================================
     ARTICLE MODAL
============================================================= --}}
<div
    id="article-modal-overlay"
    class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex justify-center overflow-y-auto"
>

    <div class="article-modal-panel bg-white max-w-2xl w-full relative shadow-2xl flex flex-col">

        <button
            id="modal-close-btn"
            type="button"
            aria-label="Close"
            class="absolute top-4 right-4 sm:top-5 sm:right-5 w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-500 hover:text-slate-800 shadow-sm z-20"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
            </svg>
        </button>

        <div id="modal-loading" class="p-16 text-center text-slate-400 text-sm">Loading article...</div>

        <div id="modal-content" class="hidden p-5 sm:p-8 overflow-y-auto">

            {{-- Header --}}
            <div class="flex items-start gap-3 sm:gap-4 mb-5 sm:mb-6 pr-10 sm:pr-8">

                <div
                    id="modal-author-initial"
                    class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg shrink-0"
                ></div>

                <div class="min-w-0">

                    <h2 id="modal-title" class="text-lg sm:text-xl font-extrabold text-slate-900 leading-tight break-words"></h2>

                    <span
                        id="modal-category"
                        class="inline-block text-[11px] font-semibold tracking-wide text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full mt-1.5 uppercase"
                    ></span>

                </div>

            </div>

            <img id="modal-image" alt="" class="w-full h-44 sm:h-56 object-cover rounded-xl bg-slate-100 mb-5 sm:mb-6 hidden">

            {{-- Meta --}}
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3 mb-5 sm:mb-6">

                <div class="bg-slate-50 rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Author</span>
                    <span id="modal-author-name" class="font-semibold text-slate-800 text-sm block truncate"></span>
                </div>

                <div class="bg-slate-50 rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Published</span>
                    <span id="modal-date" class="font-semibold text-slate-800 text-sm block truncate"></span>
                </div>

                <div class="bg-slate-50 rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Read Time</span>
                    <span id="modal-read-minutes" class="font-semibold text-slate-800 text-sm block truncate"></span>
                </div>

                <div class="bg-slate-50 rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Views</span>
                    <span id="modal-views-count" class="font-semibold text-slate-800 text-sm block truncate"></span>
                </div>

                <div class="bg-slate-50 rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Likes</span>

                    <button
                        type="button"
                        id="modal-like-btn"
                        class="like-btn inline-flex items-center gap-1.5 text-sm font-semibold transition text-slate-500 hover:text-red-400"
                    >
                        <svg class="like-icon w-4 h-4" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                        </svg>

                        <span class="like-count" id="modal-like-count"></span>
                    </button>
                </div>

                <div class="bg-slate-50 rounded-xl px-3 sm:px-4 py-3 min-w-0">
                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Comments</span>

                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-800">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 1 1 8.5-8.5z"/>
                            <path d="M8 10h8M8 14h5" stroke-linecap="round"/>
                        </svg>

                        <span class="comment-count" id="modal-comments-count"></span>
                    </span>
                </div>

            </div>

            {{-- Body --}}
            <div id="modal-body" class="modal-body-text text-[15px] sm:text-base text-slate-700 leading-relaxed mb-6"></div>

            {{-- Comments --}}
            <div class="pt-1">

                <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Comments</h3>

                <form class="comment-form flex items-start gap-2 mb-4" id="modal-comment-form" data-article-id="">

                    @csrf

                    <div class="relative flex-1 min-w-0">

                        <textarea
                            name="body"
                            rows="2"
                            required
                            maxlength="1000"
                            placeholder="Write a comment..."
                            class="comment-textarea w-full rounded-md border border-slate-200 pl-3 pr-10 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:border-blue-400"
                        ></textarea>

                        <button
                            type="button"
                            class="emoji-toggle-btn absolute right-2 bottom-2 text-slate-400 hover:text-amber-500 transition"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M8.5 14s1.2 2 3.5 2 3.5-2 3.5-2" stroke-linecap="round"/>
                                <path d="M9 9h.01M15 9h.01" stroke-linecap="round"/>
                            </svg>
                        </button>

                        <div class="emoji-picker hidden absolute bottom-10 right-0 z-30 bg-white border border-slate-200 rounded-lg shadow-lg p-2 grid grid-cols-6 gap-1 w-56 max-w-[calc(100vw-3rem)]">
                            @foreach ([
                                '😀','😂','😍','😊','👍','🙌',
                                '🎉','🔥','😢','😮','❤️','👏',
                                '🤔','😎','🙏','💯','😅','🥳'
                            ] as $emoji)
                                <button type="button" class="emoji-option text-lg leading-none hover:bg-slate-100 rounded p-1">{{ $emoji }}</button>
                            @endforeach
                        </div>

                    </div>

                    <button
                        type="submit"
                        class="rounded-md bg-blue-600 text-white text-sm font-medium px-4 py-2 hover:bg-blue-700 transition shrink-0"
                    >
                        Post
                    </button>

                </form>

                <div class="comment-list space-y-3" id="modal-comment-list"></div>

            </div>

        </div>

    </div>

</div>


{{-- =============================================================
     JAVASCRIPT
============================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------------- CSRF ---------------- */
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

    /* ---------------- Base URL ----------------
       Built from the named route so it always matches routes/web.php,
       whatever prefix the route group uses. */
    const articleBaseUrl = "{{ rtrim(route('employee.articles.index'), '/') }}";

    /* ---------------- Mobile filters toggle ---------------- */
    const filtersToggle = document.getElementById('filters-toggle');
    const filtersAside = document.getElementById('filters-aside');
    const filtersChevron = document.getElementById('filters-chevron');

    if (filtersToggle && filtersAside) {
        filtersToggle.addEventListener('click', function () {
            const isOpen = !filtersAside.classList.contains('hidden');

            filtersAside.classList.toggle('hidden', isOpen);
            filtersToggle.setAttribute('aria-expanded', isOpen ? 'false' : 'true');

            if (filtersChevron) {
                filtersChevron.style.transform = isOpen ? '' : 'rotate(180deg)';
            }
        });
    }

    /* ---------------- Comment element ---------------- */
    function buildCommentEl(comment) {

        const el = document.createElement('div');
        el.className = 'flex gap-2.5';
        el.dataset.commentId = comment.id;

        const name = comment.user_name || 'Unknown User';
        const initial = name.charAt(0).toUpperCase();

        if (comment.profile_image) {
            const avatar = document.createElement('img');
            avatar.src = comment.profile_image;
            avatar.alt = name;
            avatar.className = 'w-8 h-8 rounded-full object-cover shrink-0 border border-slate-200';

            avatar.onerror = function () {
                const fallback = document.createElement('span');
                fallback.className = 'w-8 h-8 rounded-full bg-slate-200 inline-flex items-center justify-center text-xs font-bold text-slate-500 shrink-0';
                fallback.textContent = initial;
                avatar.replaceWith(fallback);
            };

            el.appendChild(avatar);
        } else {
            const avatar = document.createElement('span');
            avatar.className = 'w-8 h-8 rounded-full bg-slate-200 inline-flex items-center justify-center text-xs font-bold text-slate-500 shrink-0';
            avatar.textContent = initial;
            el.appendChild(avatar);
        }

        const wrap = document.createElement('div');
        wrap.className = 'min-w-0 flex-1';

        const header = document.createElement('div');
        header.className = 'flex items-center flex-wrap gap-x-2 gap-y-1';

        const userName = document.createElement('p');
        userName.className = 'text-sm font-semibold text-slate-700';
        userName.textContent = name;

        const role = document.createElement('span');
        role.className = 'inline-flex items-center rounded-full bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700';
        role.textContent = comment.user_role || 'Member';

        const date = document.createElement('p');
        date.className = 'text-xs font-medium text-slate-400';
        date.textContent = comment.created_at || '';

        header.appendChild(userName);
        header.appendChild(role);
        header.appendChild(date);

        if (comment.is_owner) {
            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'comment-delete-btn ml-auto text-xs font-semibold text-rose-500 hover:text-rose-700';
            deleteButton.dataset.commentId = comment.id;
            deleteButton.dataset.articleId = comment.article_id || '';
            deleteButton.dataset.deleteUrl = comment.delete_url || `${articleBaseUrl}/comments/${comment.id}`;
            deleteButton.title = 'Delete comment';
            deleteButton.setAttribute('aria-label', 'Delete comment');
            deleteButton.innerHTML = '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
            header.appendChild(deleteButton);
        }

        const body = document.createElement('p');
        body.className = 'text-sm text-slate-600 mt-0.5 leading-relaxed break-words';
        body.textContent = comment.body || '';

        wrap.appendChild(header);
        wrap.appendChild(body);
        el.appendChild(wrap);

        return el;
    }

    /* ---------------- SORT ---------------- */
    window.updateSort = function (value) {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', value);
        url.hash = 'browse-articles';
        window.location.href = url.toString();
    };

    /* ---------------- Scroll to Articles ---------------- */
    function scrollToBrowseArticles() {
        if (window.location.hash === '#browse-articles') {
            const target = document.getElementById('browse-articles');

            if (target) {
                setTimeout(function () {
                    target.scrollIntoView({ block: 'start', behavior: 'smooth' });
                }, 100);
            }
        }
    }

    if (document.readyState === 'complete') {
        scrollToBrowseArticles();
    } else {
        window.addEventListener('load', scrollToBrowseArticles);
    }

    /* ---------------- ARTICLE MODAL ---------------- */
    const overlay = document.getElementById('article-modal-overlay');
    const loadingEl = document.getElementById('modal-loading');
    const contentEl = document.getElementById('modal-content');

    async function openArticleModal(articleId) {

        if (!overlay) {
            return;
        }

        overlay.classList.remove('hidden');
        loadingEl.classList.remove('hidden');
        loadingEl.textContent = 'Loading article...';
        contentEl.classList.add('hidden');
        document.body.style.overflow = 'hidden';

        try {

            const response = await fetch(`${articleBaseUrl}/${articleId}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Failed to load article (HTTP ' + response.status + ')');
            }

            const article = await response.json();

            document.getElementById('modal-category').textContent = article.category ?? '';
            document.getElementById('modal-title').textContent = article.title ?? '';
            document.getElementById('modal-author-initial').textContent =
                (article.author_name || 'U').charAt(0).toUpperCase();
            document.getElementById('modal-author-name').textContent = article.author_name ?? '';
            document.getElementById('modal-date').textContent = article.published_at ?? '';
            document.getElementById('modal-read-minutes').textContent = `${article.read_minutes ?? 5} min read`;
            document.getElementById('modal-views-count').textContent = article.views_count ?? 0;

            const modalImage = document.getElementById('modal-image');

            if (article.image) {
                modalImage.src = article.image;
                modalImage.classList.remove('hidden');
            } else {
                modalImage.src = '';
                modalImage.classList.add('hidden');
            }

            document.getElementById('modal-body').textContent = article.body ?? '';

            /* Like */
            const likeBtn = document.getElementById('modal-like-btn');
            likeBtn.dataset.articleId = article.id;

            document.getElementById('modal-like-count').textContent = article.likes_count ?? 0;

            const likeIcon = likeBtn.querySelector('.like-icon');

            if (article.liked) {
                likeBtn.classList.remove('text-slate-400', 'text-slate-500', 'hover:text-red-400');
                likeBtn.classList.add('text-red-500');
                likeIcon.setAttribute('fill', 'currentColor');
            } else {
                likeBtn.classList.remove('text-red-500');
                likeBtn.classList.add('text-slate-400', 'hover:text-red-400');
                likeIcon.setAttribute('fill', 'none');
            }

            /* Comments */
            document.getElementById('modal-comments-count').textContent = article.comments_count ?? 0;

            const commentForm = document.getElementById('modal-comment-form');
            commentForm.dataset.articleId = article.id;
            commentForm.querySelector('textarea').value = '';

            const list = document.getElementById('modal-comment-list');
            list.innerHTML = '';

            if (article.comments && article.comments.length) {
                article.comments.forEach(function (comment) {
                    list.appendChild(buildCommentEl(comment));
                });
            } else {
                const empty = document.createElement('p');
                empty.className = 'no-comments-msg text-sm text-slate-400';
                empty.textContent = 'No comments yet — be the first to share your thoughts.';
                list.appendChild(empty);
            }

            loadingEl.classList.add('hidden');
            contentEl.classList.remove('hidden');
            contentEl.scrollTop = 0;

        } catch (error) {

            console.error('Failed to open article:', error);
            loadingEl.textContent = 'Could not load this article. Please try again.';

        }

    }

    /* ---------------- Close Modal ---------------- */
    function closeArticleModal() {

        if (!overlay) {
            return;
        }

        overlay.classList.add('hidden');
        document.body.style.overflow = '';

    }

    document.querySelectorAll('.article-open-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            openArticleModal(button.dataset.articleId);
        });
    });

    const modalCloseBtn = document.getElementById('modal-close-btn');

    if (modalCloseBtn) {
        modalCloseBtn.addEventListener('click', closeArticleModal);
    }

    if (overlay) {
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeArticleModal();
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && overlay && !overlay.classList.contains('hidden')) {
            closeArticleModal();
        }
    });

    /* ---------------- LIKE ---------------- */
    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.like-btn');

        if (!button) {
            return;
        }

        const articleId = button.dataset.articleId;

        if (!articleId) {
            return;
        }

        if (!csrfToken) {
            alert('CSRF token is missing.');
            return;
        }

        try {

            const response = await fetch(`${articleBaseUrl}/${articleId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Like request failed');
            }

            const data = await response.json();

            document.querySelectorAll(`.like-btn[data-article-id="${articleId}"]`).forEach(function (btn) {

                const icon = btn.querySelector('.like-icon');
                const count = btn.querySelector('.like-count');

                if (count) {
                    count.textContent = data.likes_count;
                }

                if (data.liked) {
                    btn.classList.remove('text-slate-400', 'text-slate-500', 'hover:text-red-400');
                    btn.classList.add('text-red-500');

                    if (icon) {
                        icon.setAttribute('fill', 'currentColor');
                    }
                } else {
                    btn.classList.remove('text-red-500');
                    btn.classList.add('text-slate-400', 'hover:text-red-400');

                    if (icon) {
                        icon.setAttribute('fill', 'none');
                    }
                }

            });

        } catch (error) {

            console.error('Like failed:', error);

        }

    });

    /* ---------------- COMMENT TOGGLE ---------------- */
    document.addEventListener('click', function (event) {

        const button = event.target.closest('.comment-toggle-btn');

        if (!button) {
            return;
        }

        const panel = document.getElementById(`comments-panel-${button.dataset.articleId}`);

        if (panel) {
            panel.classList.toggle('hidden');
        }

    });

    /* ---------------- COMMENT SUBMIT ---------------- */
    document.addEventListener('submit', async function (event) {

        const form = event.target.closest('.comment-form');

        if (!form) {
            return;
        }

        event.preventDefault();

        const articleId = form.dataset.articleId;
        const textarea = form.querySelector('textarea[name="body"]');
        const submitBtn = form.querySelector('button[type="submit"]');
        const body = textarea.value.trim();

        if (!body || !articleId) {
            return;
        }

        if (!csrfToken) {
            alert('CSRF token is missing.');
            return;
        }

        submitBtn.disabled = true;

        try {

            const formData = new FormData();
            formData.append('body', body);

            const response = await fetch(`${articleBaseUrl}/${articleId}/comments`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: formData
            });

            if (response.status === 419) {
                alert('Session expired. Please refresh the page.');
                return;
            }

            if (response.status === 422) {
                const errorData = await response.json();
                alert('Could not post comment.');
                console.error(errorData);
                return;
            }

            if (!response.ok) {
                throw new Error(`Server returned ${response.status}`);
            }

            const data = await response.json();

            const isModal = form.id === 'modal-comment-form';

            const list = isModal
                ? document.getElementById('modal-comment-list')
                : document.getElementById(`comments-panel-${articleId}`).querySelector('.comment-list');

            const emptyMessage = list.querySelector('.no-comments-msg');

            if (emptyMessage) {
                emptyMessage.remove();
            }

            list.prepend(buildCommentEl({
                id: data.id,
                article_id: data.article_id,
                user_name: data.user_name,
                user_role: data.user_role,
                profile_image: data.profile_image,
                created_at: data.created_at,
                body: data.body,
                is_owner: data.is_owner,
                delete_url: data.delete_url
            }));

            document.querySelectorAll(
                `.comment-toggle-btn[data-article-id="${articleId}"] .comment-count`
            ).forEach(function (counter) {
                counter.textContent = data.comments_count;
            });

            const modalCounter = document.getElementById('modal-comments-count');

            if (isModal && modalCounter) {
                modalCounter.textContent = data.comments_count;
            }

            textarea.value = '';

        } catch (error) {

            console.error('Comment failed:', error);
            alert('Something went wrong while posting the comment.');

        } finally {

            submitBtn.disabled = false;

        }

    });

    /* ---------------- DELETE COMMENT ---------------- */
    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.comment-delete-btn');

        if (!button) {
            return;
        }

        const commentId = button.dataset.commentId;
        const deleteUrl = button.dataset.deleteUrl || `${articleBaseUrl}/comments/${commentId}`;

        if (!commentId || !csrfToken) {
            alert('Unable to delete this comment. Please refresh the page.');
            return;
        }

        if (!confirm('Are you sure you want to delete this comment?')) {
            return;
        }

        button.disabled = true;
        button.textContent = 'Deleting...';

        try {
            const response = await fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (response.status === 403) {
                alert('You can delete only your own comments.');
                button.disabled = false;
                button.innerHTML = '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
                return;
            }

            if (response.status === 419) {
                alert('Session expired. Please refresh the page.');
                button.disabled = false;
                button.innerHTML = '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
                return;
            }

            if (!response.ok) {
                throw new Error(`Delete failed: ${response.status}`);
            }

            const data = await response.json();

            // Remove this comment from both the article card and the modal.
            document.querySelectorAll(`[data-comment-id="${commentId}"]`).forEach(function (item) {
                item.remove();
            });

            // Update all counters for this article.
            const modalForm = document.getElementById('modal-comment-form');
            const modalArticleId = button.dataset.articleId || (modalForm ? modalForm.dataset.articleId : null);

            if (modalArticleId) {
                document.querySelectorAll(
                    `.comment-toggle-btn[data-article-id="${modalArticleId}"] .comment-count`
                ).forEach(function (counter) {
                    counter.textContent = data.comments_count;
                });

                const modalCounter = document.getElementById('modal-comments-count');
                if (modalCounter && modalForm && modalForm.dataset.articleId === String(modalArticleId)) {
                    modalCounter.textContent = data.comments_count;
                }
            }

            // Show an empty-state message when a list has no comments left.
            document.querySelectorAll('.comment-list, #modal-comment-list').forEach(function (list) {
                if (!list.querySelector('[data-comment-id]')) {
                    if (!list.querySelector('.no-comments-msg')) {
                        const empty = document.createElement('p');
                        empty.className = 'no-comments-msg text-sm text-slate-400';
                        empty.textContent = 'No comments yet — be the first to share your thoughts.';
                        list.appendChild(empty);
                    }
                }
            });

        } catch (error) {
            console.error('Comment delete failed:', error);
            alert('Something went wrong while deleting the comment.');
            button.disabled = false;
            button.innerHTML = '<i class="fa-solid fa-trash-can" aria-hidden="true"></i>';
            button.setAttribute('aria-label', 'Delete comment');
        }

    });

    /* ---------------- EMOJI PICKER ---------------- */
    document.addEventListener('click', function (event) {

        const toggle = event.target.closest('.emoji-toggle-btn');

        if (toggle) {

            const picker = toggle.parentElement.querySelector('.emoji-picker');

            document.querySelectorAll('.emoji-picker').forEach(function (item) {
                if (item !== picker) {
                    item.classList.add('hidden');
                }
            });

            if (picker) {
                picker.classList.toggle('hidden');
            }

            return;

        }

        const emoji = event.target.closest('.emoji-option');

        if (emoji) {

            const picker = emoji.closest('.emoji-picker');
            const textarea = picker.parentElement.querySelector('.comment-textarea');

            if (textarea) {

                const start = textarea.selectionStart ?? textarea.value.length;
                const end = textarea.selectionEnd ?? textarea.value.length;
                const emojiText = emoji.textContent.trim();

                textarea.value =
                    textarea.value.slice(0, start) +
                    emojiText +
                    textarea.value.slice(end);

                const newPosition = start + emojiText.length;

                textarea.focus();
                textarea.setSelectionRange(newPosition, newPosition);

            }

            picker.classList.add('hidden');

            return;

        }

        if (!event.target.closest('.emoji-picker')) {
            document.querySelectorAll('.emoji-picker').forEach(function (picker) {
                picker.classList.add('hidden');
            });
        }

    });

    /* ---------------- AUTO OPEN ARTICLE ---------------- */
    const params = new URLSearchParams(window.location.search);
    const openId = params.get('article');

    if (openId) {
        openArticleModal(openId);
    }

});
</script>

@endsection