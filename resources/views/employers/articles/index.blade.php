@extends('layouts.app')

@section('content')

@push('styles')
@endpush

<style>
    :root {
        --blue: #3376f2;
        --blue-dark: #245fd0;
        --blue-light: #eef4ff;
        --text: #172033;
        --muted: #7b8498;
        --border: #e8edf5;
        --bg: #f8fafc;
        --green: #059669;
        --green-light: #ecfdf5;
        --amber: #b45309;
        --amber-light: #fff7ed;
    }

    .articles-page {
        font-family: Inter, Poppins, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .article-card {
        position: relative;
        border: 1px solid var(--border) !important;
        border-radius: 16px !important;
        padding: 18px 20px !important;
        margin-bottom: 14px !important;
        background: #fff;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .025) !important;
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .article-card:hover {
        transform: translateY(-1px);
        border-color: #d5e1f7 !important;
        box-shadow: 0 10px 24px rgba(37, 99, 235, .07) !important;
    }

    .article-card-inner { display: flex; align-items: flex-start; gap: 14px !important; }

    .article-thumb {
        position: relative;
        width: 48px !important;
        height: 48px !important;
        min-width: 48px;
        border-radius: 12px !important;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e7ecf4;
        box-shadow: 0 3px 9px rgba(15, 23, 42, .035);
        padding: 0;
    }

    .article-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .article-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px !important; }
    .article-row + .article-row { margin-top: 4px !important; }

    .article-title-line { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; min-width: 0; }

    .article-title {
        font-size: 15.5px !important;
        line-height: 1.35 !important;
        font-weight: 700;
        color: var(--text);
        letter-spacing: -.01em;
        margin: 0;
    }

    .article-title:hover { color: var(--blue); }

    .article-category-badge {
        flex-shrink: 0;
        font-size: 9.5px !important;
        font-weight: 700;
        letter-spacing: .03em;
        text-transform: uppercase;
        padding: 3px 9px !important;
        border-radius: 999px;
        background: var(--amber-light);
        color: var(--amber);
        white-space: nowrap;
    }

    .article-views {
        flex-shrink: 0;
        font-size: 13.5px !important;
        font-weight: 700;
        color: var(--green);
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .article-subline { font-size: 11.5px !important; color: var(--muted); line-height: 1.5; min-width: 0; }
    .article-subline strong { color: var(--text); font-weight: 600; }
    .article-subline .dot { margin: 0 5px; color: #c7cedb; }

    .posted-text { flex-shrink: 0; font-size: 10.5px !important; color: #9aa3b2; font-weight: 500; white-space: nowrap; }

    .article-tags-row { display: flex; flex-wrap: wrap; align-items: center; gap: 7px !important; margin-top: 11px !important; }

    .tag-pill { font-size: 11px !important; font-weight: 600; line-height: 1.5; padding: 4px 11px !important; border-radius: 999px; white-space: nowrap; }
    .tag-pill.tag-mode { background: var(--blue-light); color: var(--blue); }

    .article-footer-right { margin-left: auto; display: flex; align-items: center; gap: 14px; }

    .footer-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12.5px !important;
        font-weight: 600;
        color: #9aa3b2;
        transition: color .16s ease;
        cursor: pointer;
    }

    .footer-action-btn:hover { color: var(--blue); }
    .footer-action-btn.is-liked { color: #ef4444; }

    .hero-title { letter-spacing: -.035em !important; }
    .hero-search-bar { box-shadow: 0 9px 22px rgba(51, 118, 242, .10) !important; }
    .hero-image { border: 0 !important; margin: 0 !important; box-shadow: none !important; filter: none !important; }
    .hero-float-card { box-shadow: 0 12px 26px rgba(15, 23, 42, .10); }

    .listing-sidebar-card {
        border-color: var(--border) !important;
        border-radius: 16px !important;
        box-shadow: 0 3px 13px rgba(15, 23, 42, .03) !important;
    }

    .empty-state { border-color: var(--border) !important; border-radius: 16px !important; }
    .comment-textarea:focus { outline: none; }

    /* COMMENT DELETE */
    .comment-delete-btn {
        margin-left: auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #b6bfcd;
        cursor: pointer;
        transition: background .16s ease, color .16s ease, opacity .16s ease;
    }

    .comment-delete-btn:hover { background: #fee2e2; color: #ef4444; }
    .comment-delete-btn:disabled { opacity: .5; cursor: wait; }

    .comment-item { transition: opacity .2s ease, transform .2s ease; }
    .comment-item.is-removing { opacity: 0; transform: translateX(10px); }

    /* ==================== PAGINATION (small blue squares) ==================== */
    .pg-nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 24px;
    }

    .pg-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        border-radius: 6px;
        border: 1px solid #dbe7ff;
        background: #fff;
        color: var(--blue);
        font-size: 13px;
        font-weight: 600;
        line-height: 1;
        text-decoration: none;
        transition: all .16s ease;
    }

    a.pg-box:hover {
        background: var(--blue-light);
        border-color: var(--blue);
    }

    .pg-box.is-active {
        background: var(--blue);
        border-color: var(--blue);
        color: #fff;
        box-shadow: 0 4px 10px rgba(51, 118, 242, .28);
        cursor: default;
    }

    .pg-box.is-disabled {
        color: #b6bfcd;
        background: #f8fafc;
        border-color: var(--border);
        cursor: not-allowed;
    }

    .pg-dots {
        color: #9aa3b2;
        font-size: 13px;
        padding: 0 2px;
    }

    @media (max-width: 575px) {
        .pg-box { min-width: 32px; height: 32px; font-size: 12px; }
    }

    /* ==========================================================
       ARTICLE POPUP  (sits ABOVE the navbar)
       ========================================================== */

    .am-overlay {
        position: fixed;
        top: 0; right: 0; bottom: 0; left: 0;
        z-index: 2147483000;          /* higher than any navbar */
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .62);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
    }

    .am-overlay.is-open { display: flex; animation: amFade .22s ease; }

    .am-card {
        position: relative;
        width: 100%;
        max-width: 780px;
        max-height: calc(100vh - 40px);
        display: flex;
        flex-direction: column;
        background: #fff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 30px 80px rgba(2, 6, 23, .45), 0 0 0 1px rgba(255, 255, 255, .06);
        animation: amPop .3s cubic-bezier(.2, .85, .25, 1);
    }

    @keyframes amFade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes amPop { from { opacity: 0; transform: translateY(18px) scale(.97); } to { opacity: 1; transform: none; } }

    .am-close {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 10;
        width: 38px;
        height: 38px;
        border-radius: 999px;
        border: 0;
        background: rgba(255, 255, 255, .92);
        color: #334155;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .22);
        transition: transform .18s ease, background .18s ease, color .18s ease;
    }

    .am-close:hover { background: #fff; color: #ef4444; transform: rotate(90deg); }

    .am-scroll { overflow-y: auto; flex: 1; overscroll-behavior: contain; }
    .am-scroll::-webkit-scrollbar { width: 8px; }
    .am-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }

    .am-loading { padding: 90px 20px; text-align: center; color: #94a3b8; font-size: 14px; }

    .am-spinner {
        width: 34px; height: 34px;
        margin: 0 auto 14px;
        border: 3px solid #e2e8f0;
        border-top-color: var(--blue);
        border-radius: 50%;
        animation: amSpin .8s linear infinite;
    }

    @keyframes amSpin { to { transform: rotate(360deg); } }

    .am-hero { position: relative; height: 270px; background: linear-gradient(135deg, #dbe7ff, #ede9fe); }
    .am-hero img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .am-hero::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, .12) 0%, rgba(15, 23, 42, 0) 40%, rgba(15, 23, 42, .55) 100%);
        pointer-events: none;
    }

    .am-badge {
        position: absolute;
        left: 28px;
        bottom: 18px;
        z-index: 2;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: #fff;
        background: linear-gradient(135deg, #3376f2, #7c3aed);
        padding: 6px 14px;
        border-radius: 999px;
        box-shadow: 0 6px 16px rgba(51, 118, 242, .45);
    }

    .am-body-wrap { padding: 26px 30px 30px; }

    .am-title {
        font-size: 26px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -.02em;
        color: var(--text);
        margin: 0 0 16px;
    }

    .am-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px 16px;
        padding: 14px 0;
        border-top: 1px solid #eef2f7;
        border-bottom: 1px solid #eef2f7;
        margin-bottom: 22px;
        font-size: 13px;
        color: #64748b;
    }

    .am-author { display: flex; align-items: center; gap: 10px; font-weight: 600; color: var(--text); }

    .am-avatar {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3376f2, #7c3aed);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .am-stats { margin-left: auto; display: flex; align-items: center; gap: 8px; }

    .am-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 600;
        border: 0;
        transition: background .16s ease, color .16s ease;
    }

    button.am-pill { cursor: pointer; }
    button.am-pill:hover { background: #fee2e2; color: #ef4444; }
    .am-pill.is-liked { background: #fee2e2; color: #ef4444; }

    .am-text { font-size: 16px; line-height: 1.8; color: #334155; white-space: pre-line; margin-bottom: 28px; }

    .am-comments { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 18px; padding: 20px; }

    .am-comments-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
        color: #94a3b8;
        margin: 0 0 14px;
    }

    .am-comments .comment-textarea { background: #fff; border-radius: 12px; }
    .am-comments .comment-form > button[type="submit"] { border-radius: 12px; padding: 10px 18px; }

    @media (max-width: 767px) {
        .article-card { padding: 14px !important; border-radius: 14px !important; }
        .article-card-inner { gap: 10px !important; }
        .article-thumb { width: 43px !important; height: 43px !important; min-width: 43px !important; }
        .article-row { flex-wrap: wrap; }
        .article-views { font-size: 12.5px !important; }
        .article-title { font-size: 14px !important; }
        .article-subline { width: 100%; }
        .posted-text { width: 100%; margin-top: 2px; }
        .hero-title { font-size: 34px !important; }
    }

    @media (max-width: 640px) {
        .am-overlay { padding: 0; align-items: flex-end; }
        .am-card { max-width: 100%; max-height: 94vh; border-radius: 24px 24px 0 0; }
        .am-hero { height: 190px; }
        .am-body-wrap { padding: 20px 18px 24px; }
        .am-title { font-size: 21px; }
        .am-stats { margin-left: 0; width: 100%; }
        .am-badge { left: 18px; }
    }

    @media (max-width: 575px) {
        .article-tags-row { gap: 6px !important; }
    }

    @media (max-width: 1023px) {
        .articles-page .hero-title { font-size: 42px !important; }
    }
</style>


@php
    $appBaseUrl = rtrim(url('/'), '/');

    $employerArticlesUrl = $appBaseUrl . '/employer/articles';

    $articlePlaceholder = asset('assets/img/logo1.webp');

    $storageBaseUrl = $appBaseUrl . '/storage';

    $articleImageUrl = function ($image) use ($articlePlaceholder) {
        return tln_media_url($image) ?? $articlePlaceholder;
    };


    /* CATEGORIES (slug => label) */
    $categoryMap = [
        'software-development'    => 'Software Development',
        'web-development'         => 'Web Development',
        'mobile-development'      => 'Mobile Development',
        'ui-ux-design'            => 'UI/UX Design',
        'qa-testing'              => 'QA & Testing',
        'devops-cloud'            => 'DevOps & Cloud',
        'data-science'            => 'Data Science',
        'data-analytics'          => 'Data Analytics',
        'artificial-intelligence' => 'Artificial Intelligence',
        'machine-learning'        => 'Machine Learning',
        'cybersecurity'           => 'Cybersecurity',
        'database'                => 'Database Administration',
        'networking'              => 'Networking',
        'system-administration'   => 'System Administration',
        'it-support'              => 'IT Support & Help Desk',
        'project-management'      => 'Project Management',
        'product-management'      => 'Product Management',
        'business-analysis'       => 'Business Analysis',
        'erp-crm'                 => 'ERP & CRM',
        'blockchain'              => 'Blockchain',
        'game-development'        => 'Game Development',
        'iot-embedded'            => 'Embedded Systems & IoT',
        'technical-writing'       => 'Technical Writing',
        'programming-languages'   => 'Programming Languages',
        'frameworks'              => 'Frameworks',
        'apis'                    => 'API Development',
        'open-source'             => 'Open Source',
        'software-architecture'   => 'Software Architecture',
        'career-advice'           => 'Career Advice',
        'interview-preparation'   => 'Interview Preparation',
    ];

    if (!isset($categories)) {
        $categories = [['slug' => null, 'label' => 'All Articles', 'count' => 0]];

        foreach ($categoryMap as $slug => $label) {
            $categories[] = ['slug' => $slug, 'label' => $label, 'count' => 0];
        }
    }


    /* DEMO ARTICLES */
    $demoArticles = collect([

        (object) [
            'id' => 1,
            'title' => 'Building Scalable Web Apps with React.js and TypeScript',
            'excerpt' => 'Learn how to build and structure large-scale web applications using React and TypeScript, with performance and maintainability best practices baked in from the start.',
            'category' => 'Web Development',
            'category_slug' => 'web-development',
            'author' => 'John Doe',
            'published_at' => now()->subDays(2),
            'read_minutes' => 8,
            'views_count' => 3200,
            'likes_count' => 128,
            'comments_count' => 24,
            'image' => 'https://picsum.photos/seed/article1/480/280',
            'comments' => collect(),
        ],

        (object) [
            'id' => 2,
            'title' => '10 Soft Skills That Make You Stand Out at Work',
            'excerpt' => "Technical skills get you the interview, but soft skills get you the promotion. Here's what actually moves the needle on your team.",
            'category' => 'Career Advice',
            'category_slug' => 'career-advice',
            'author' => 'Sarah Wilson',
            'published_at' => now()->subDays(4),
            'read_minutes' => 6,
            'views_count' => 2100,
            'likes_count' => 96,
            'comments_count' => 18,
            'image' => 'https://picsum.photos/seed/article2/480/280',
            'comments' => collect(),
        ],

        (object) [
            'id' => 3,
            'title' => "A Beginner's Guide to Machine Learning",
            'excerpt' => 'New to ML? This guide covers the basics: types of ML, real-world examples, and everything you need to get started this weekend.',
            'category' => 'AI / Machine Learning',
            'category_slug' => 'ai-ml',
            'author' => 'Michael Chen',
            'published_at' => now()->subDays(7),
            'read_minutes' => 10,
            'views_count' => 4300,
            'likes_count' => 210,
            'comments_count' => 41,
            'image' => 'https://picsum.photos/seed/article3/480/280',
            'comments' => collect(),
        ],

        (object) [
            'id' => 4,
            'title' => 'How to Validate Your Startup Idea in 7 Simple Steps',
            'excerpt' => "Validate early, build faster. Radhika shares how 7 simple steps saved her startup months of wasted time and effort.",
            'category' => 'Startup Advice',
            'category_slug' => 'startup-advice',
            'author' => 'Radhika Rao',
            'published_at' => now()->subDays(9),
            'read_minutes' => 7,
            'views_count' => 1800,
            'likes_count' => 74,
            'comments_count' => 12,
            'image' => 'https://picsum.photos/seed/article4/480/280',
            'comments' => collect(),
        ],

    ]);

    $articles = $articles ?? $demoArticles;

    $trendingArticles = $trendingArticles ?? $demoArticles->sortByDesc('views_count')->values();

    $activeTab = $activeTab ?? 'all';
    $activeCategory = $activeCategory ?? null;
    $sort = $sort ?? 'latest';

    $emojiList = ['😀','😂','😍','😊','👍','🙌','🎉','🔥','😢','😮','❤️','👏','🤔','😎','🙏','💯','😅','🥳'];
@endphp


<div class="articles-page bg-slate-50 min-h-screen">

    {{-- HERO --}}
    <div class="bg-gradient-to-b from-[#F5F8FF] via-[#F5F8FF] to-white border-b border-slate-100">

        <div class="max-w-6xl mx-auto px-6 py-11 md:py-13 grid md:grid-cols-2 gap-7 lg:gap-9 items-center">

            <div class="flex flex-col items-start text-left">

                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 bg-blue-100/70 px-3.5 py-1.5 rounded-full mb-4">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                    </svg>
                    {{ ($categories[0]['count'] ?? 48) }}+ NEW ARTICLES THIS WEEK
                </span>

                <h1 class="hero-title text-4xl sm:text-5xl font-bold text-slate-900 leading-[1.12] tracking-tight mb-4 max-w-lg">
                    Discover. Learn.
                    <span class="text-blue-600 block">Grow.</span>
                </h1>

                <p class="text-slate-500 text-base mb-6 max-w-md leading-relaxed">
                    Explore expert insights, tutorials, career advice & industry trends
                    published by employers & professionals like you.
                </p>

                <form action="{{ route('employer.articles.index') }}#browse-articles" method="GET"
                      class="hero-search-bar w-full flex items-stretch bg-white rounded-xl border border-slate-100 p-1.5 mb-6 gap-1">

                    @if ($sort !== 'latest')
                        <input type="hidden" name="sort" value="{{ $sort }}">
                    @endif

                    <div class="relative flex-[1.4]">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                        </svg>

                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles, topics..."
                               class="w-full h-full pl-9 pr-3 py-2.5 rounded-lg text-sm text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    <div class="w-px bg-slate-200 my-1.5"></div>

                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>

                        <select name="category"
                                class="w-full h-full appearance-none pl-9 pr-6 py-2.5 rounded-lg text-sm text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                            <option value="">All Categories</option>

                            @foreach ($categories as $cat)
                                @if ($cat['slug'])
                                    <option value="{{ $cat['slug'] }}" {{ $activeCategory === $cat['slug'] ? 'selected' : '' }}>
                                        {{ $cat['label'] }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        <svg class="absolute right-2 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>

                    <button type="submit"
                            class="px-6 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shrink-0">
                        Search
                    </button>
                </form>

                <div class="flex flex-nowrap items-center justify-start gap-2 text-sm w-full overflow-x-auto">
                    <span class="text-slate-400 font-medium mr-1 shrink-0">Popular:</span>

                    @foreach (['Career Advice', 'Web Dev', 'AIML', 'Productivity'] as $tag)
                        <a href="{{ route('employer.articles.index', ['q' => strip_tags($tag)]) }}#browse-articles"
                           class="shrink-0 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-slate-600 hover:border-blue-400 hover:text-blue-600 transition whitespace-nowrap">
                            {!! $tag !!}
                        </a>
                    @endforeach
                </div>

            </div>

            <div class="relative flex justify-center md:justify-end">

                <img src="{{ asset('assets/img/0113.webp') }}" alt="Articles hero"
                     class="hero-image w-full max-w-sm lg:max-w-[420px] h-auto object-contain"
                     onerror="this.style.display='none'">

                <div class="hero-float-card absolute top-4 left-0 md:-left-4 flex items-center gap-2 bg-white rounded-xl px-3.5 py-2">
                    <span class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center shrink-0 text-blue-600 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 4h16v16H4z"/>
                            <path d="M8 8h8M8 12h8M8 16h5"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold text-slate-800 leading-tight">Tutorials</p>
                        <p class="text-[10px] text-slate-400 leading-tight">Guides & how-tos</p>
                    </div>
                </div>

                <div class="hero-float-card absolute top-24 right-0 md:right-4 flex items-center gap-2 bg-white rounded-xl px-3.5 py-2">
                    <span class="w-7 h-7 rounded-lg bg-violet-100 flex items-center justify-center shrink-0 text-violet-600 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path d="M20 6 9 17l-5-5"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-xs font-semibold text-slate-800 leading-tight">Browse Articles</p>
                        <p class="text-[10px] text-slate-400 leading-tight">Curated for you</p>
                    </div>
                </div>

                <div class="hero-float-card absolute bottom-6 left-0 md:-left-6 flex items-center gap-2 bg-white rounded-xl px-3.5 py-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0 text-emerald-600 text-sm">⚡</span>
                    <div>
                        <p class="text-xs font-semibold text-slate-800 leading-tight">Trending Now</p>
                        <p class="text-[10px] text-slate-400 leading-tight">What people are reading</p>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- MAIN --}}
    <div class="max-w-7xl mx-auto px-4 py-7 md:py-8">

        <div class="grid lg:grid-cols-[260px_minmax(0,1fr)_290px] gap-5 lg:gap-6">

            {{-- LEFT FILTERS --}}
            <aside class="listing-sidebar-card bg-white border p-5 h-fit lg:sticky lg:top-6">

                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="flex items-center gap-2 text-base font-semibold text-slate-800">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        Filters
                    </h3>

                    <a href="{{ route('employer.articles.index') }}#browse-articles" class="text-sm font-medium text-blue-600 hover:underline">
                        Clear all
                    </a>
                </div>

                <div class="py-4 border-b border-slate-100">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Categories</h4>

                    <ul class="space-y-1 max-h-72 overflow-y-auto pr-1">
                        @foreach ($categories as $cat)
                            @php
                                $isActive = $activeCategory === $cat['slug'];
                                // keep the current search + sort, change only the category, reset the page
                                $catUrl = route('employer.articles.index', array_filter(array_merge(
                                    request()->except(['page', 'category', 'article']),
                                    ['category' => $cat['slug']]
                                ))) . '#browse-articles';
                            @endphp

                            <li>
                                <a href="{{ $catUrl }}"
                                   class="flex items-center justify-between px-2.5 py-1.5 rounded-md text-sm transition
                                   {{ $isActive ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                                    <span>{{ $cat['label'] }}</span>
                                    <span class="text-xs {{ $isActive ? 'text-blue-500' : 'text-slate-400' }}">{{ $cat['count'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <form action="{{ route('employer.articles.index') }}#browse-articles" method="GET">

                    <input type="hidden" name="category" value="{{ $activeCategory }}">

                    @if (request()->filled('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif

                    <div class="py-4">
                        <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Sort By</h4>

                        <select name="sort"
                                class="w-full border border-slate-200 rounded-md text-sm py-1.5 px-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="most-viewed" {{ $sort === 'most-viewed' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="most-liked" {{ $sort === 'most-liked' ? 'selected' : '' }}>Most Liked</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-blue-600 text-white text-sm font-semibold py-2.5 hover:bg-blue-700 transition">
                        Apply Filters
                    </button>

                </form>

            </aside>


            {{-- CENTER --}}
            <section id="browse-articles" class="min-w-0">

                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-2 mb-5">

                    <h2 class="pb-2 -mb-[9px] border-b-2 border-blue-600 text-blue-600 font-semibold tracking-tight text-[15px]">
                        All Articles
                    </h2>

                    <label class="flex items-center gap-2 text-sm font-medium text-slate-500">
                        Sort by:

                        <select onchange="updateSort(this.value)"
                                class="border border-slate-200 rounded-md text-sm font-medium py-1.5 px-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="most-viewed" {{ $sort === 'most-viewed' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="most-liked" {{ $sort === 'most-liked' ? 'selected' : '' }}>Most Liked</option>
                        </select>
                    </label>

                </div>


                {{-- RESULT SUMMARY (shown while a search / category filter is active) --}}
                @php
                    $hasFilters     = request()->filled('q') || $activeCategory;
                    $activeCatLabel = collect($categories)->firstWhere('slug', $activeCategory)['label'] ?? null;
                    $totalResults   = method_exists($articles, 'total') ? $articles->total() : $articles->count();
                @endphp

                @if ($hasFilters)
                    <div class="flex flex-wrap items-center gap-2 mb-4 text-sm text-slate-500">

                        <span>
                            <strong class="text-slate-800">{{ $totalResults }}</strong>
                            {{ \Illuminate\Support\Str::plural('article', $totalResults) }} found
                        </span>

                        @if (request()->filled('q'))
                            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 text-xs font-semibold">
                                Search: “{{ request('q') }}”
                            </span>
                        @endif

                        @if ($activeCatLabel && $activeCategory)
                            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                {{ $activeCatLabel }}
                            </span>
                        @endif

                        <a href="{{ route('employer.articles.index') }}#browse-articles"
                           class="text-xs font-semibold text-blue-600 hover:underline ml-1">
                            Clear
                        </a>

                    </div>
                @endif


                @forelse ($articles as $article)

                    @php
                        $authorName = is_string($article->author ?? null)
                            ? $article->author
                            : ($article->author->name ?? 'Unknown Author');

                        $isLiked = in_array($article->id, $likedArticleIds ?? []);

                        $imageUrl = $articleImageUrl($article->image ?? null);
                    @endphp

                    <article class="article-card" data-article-card="{{ $article->id }}">

                        <div class="article-card-inner">

                            <button type="button" class="article-open-btn article-thumb shrink-0"
                                    data-article-id="{{ $article->id }}">
                                <img src="{{ $imageUrl }}" alt="{{ $article->title }}" loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ $articlePlaceholder }}';">
                            </button>

                            <div class="flex-1 min-w-0">

                                <div class="article-row">

                                    <div class="article-title-line">
                                        <button type="button" class="article-open-btn text-left"
                                                data-article-id="{{ $article->id }}">
                                            <h2 class="article-title">{{ $article->title }}</h2>
                                        </button>

                                        <span class="article-category-badge">{{ $article->category }}</span>
                                    </div>

                                    <span class="article-views">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        {{ number_format($article->views_count ?? 0) }}
                                    </span>

                                </div>

                                <div class="article-row">

                                    <p class="article-subline">
                                        <strong>{{ $authorName }}</strong>
                                        <span class="dot">·</span>
                                        {{ $article->read_minutes ?? 5 }} min read
                                    </p>

                                    <span class="posted-text">
                                        {{ optional($article->published_at)->diffForHumans() ?? 'Draft' }}
                                    </span>

                                </div>

                                <div class="article-tags-row">

                                    <span class="tag-pill tag-mode">{{ $article->category }}</span>

                                    <span class="article-footer-right">

                                        <button type="button"
                                                class="like-btn footer-action-btn {{ $isLiked ? 'is-liked' : '' }}"
                                                data-article-id="{{ $article->id }}"
                                                data-liked="{{ $isLiked ? '1' : '0' }}">
                                            <svg class="like-icon w-3.5 h-3.5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                                 fill="{{ $isLiked ? 'currentColor' : 'none' }}">
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                                            </svg>
                                            <span class="like-count">{{ $article->likes_count ?? 0 }}</span>
                                        </button>

                                        <button type="button" class="comment-toggle-btn footer-action-btn"
                                                data-article-id="{{ $article->id }}">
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


                        <div id="comments-panel-{{ $article->id }}" class="hidden mt-4 pt-4 border-t border-slate-100">

                            <form class="comment-form flex items-start gap-2 mb-4" data-article-id="{{ $article->id }}">

                                @csrf

                                <div class="relative flex-1">

                                    <textarea name="body" rows="2" required maxlength="1000" placeholder="Write a comment..."
                                              class="comment-textarea w-full rounded-md border border-slate-200 pl-3 pr-9 py-2 text-sm text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-blue-500/40 focus:border-blue-400"></textarea>

                                    <button type="button"
                                            class="emoji-toggle-btn absolute right-2 bottom-2 text-slate-400 hover:text-amber-500 transition">😊</button>

                                    <div class="emoji-picker hidden absolute bottom-10 right-0 z-30 bg-white border border-slate-200 rounded-lg shadow-lg p-2 grid grid-cols-6 gap-1 w-56">
                                        @foreach ($emojiList as $emoji)
                                            <button type="button" class="emoji-option text-lg leading-none hover:bg-slate-100 rounded p-1">{{ $emoji }}</button>
                                        @endforeach
                                    </div>

                                </div>

                                <button type="submit"
                                        class="rounded-md bg-blue-600 text-white text-sm font-semibold px-4 py-2 hover:bg-blue-700 transition shrink-0">
                                    Post
                                </button>

                            </form>

                            <div class="comment-list space-y-3">

                                @foreach (($article->comments ?? collect())->sortByDesc('created_at') as $comment)
                                    <div class="comment-item flex gap-2.5" data-comment-id="{{ $comment->id }}">

                                        <x-comment-avatar :user="$comment->user" size-class="w-7 h-7 text-xs" />

                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2">
                                                <p class="text-sm font-semibold text-slate-700">{{ $comment->user->name ?? 'Unknown User' }}</p>
                                                <p class="text-xs font-medium text-slate-400">{{ $comment->created_at->diffForHumans() }}</p>

                                                @if (auth()->check() && (int) $comment->user_id === (int) auth()->id())
                                                    <button type="button" class="comment-delete-btn" data-comment-id="{{ $comment->id }}"
                                                            data-article-id="{{ $article->id }}" title="Delete comment" aria-label="Delete comment">
                                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v6M14 11v6" stroke-linecap="round" stroke-linejoin="round"/>
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>

                                            <p class="text-sm text-slate-600 mt-0.5 leading-relaxed">{{ $comment->body }}</p>
                                        </div>

                                    </div>
                                @endforeach

                                @if (($article->comments ?? collect())->isEmpty())
                                    <p class="no-comments-msg text-sm text-slate-400">
                                        No comments yet — be the first to share your thoughts.
                                    </p>
                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty-state bg-white border border-slate-200 py-14 px-6 text-center">
                        <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center">📄</div>
                        <h3 class="text-lg font-semibold text-slate-800 mb-1.5">No articles found</h3>
                        <p class="text-sm text-slate-400">Try a different search or filter.</p>
                    </div>

                @endforelse


                {{-- PAGINATION (small blue square boxes) --}}
                @if (isset($articles) && method_exists($articles, 'hasPages') && $articles->hasPages())
                    @php
                        $pager   = $articles->appends(request()->except('page'))->fragment('browse-articles');
                        $current = $articles->currentPage();
                        $last    = $articles->lastPage();
                        $start   = max(1, $current - 2);
                        $end     = min($last, $current + 2);
                    @endphp

                    <nav class="pg-nav" aria-label="Pagination">

                        {{-- Previous --}}
                        @if ($articles->onFirstPage())
                            <span class="pg-box is-disabled" aria-disabled="true">&lsaquo;</span>
                        @else
                            <a href="{{ $pager->url($current - 1) }}" class="pg-box" rel="prev" aria-label="Previous page">&lsaquo;</a>
                        @endif

                        {{-- First page + dots --}}
                        @if ($start > 1)
                            <a href="{{ $pager->url(1) }}" class="pg-box">1</a>
                            @if ($start > 2)
                                <span class="pg-dots">&hellip;</span>
                            @endif
                        @endif

                        {{-- Page numbers --}}
                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i === $current)
                                <span class="pg-box is-active" aria-current="page">{{ $i }}</span>
                            @else
                                <a href="{{ $pager->url($i) }}" class="pg-box">{{ $i }}</a>
                            @endif
                        @endfor

                        {{-- Last page + dots --}}
                        @if ($end < $last)
                            @if ($end < $last - 1)
                                <span class="pg-dots">&hellip;</span>
                            @endif
                            <a href="{{ $pager->url($last) }}" class="pg-box">{{ $last }}</a>
                        @endif

                        {{-- Next --}}
                        @if ($articles->hasMorePages())
                            <a href="{{ $pager->url($current + 1) }}" class="pg-box" rel="next" aria-label="Next page">&rsaquo;</a>
                        @else
                            <span class="pg-box is-disabled" aria-disabled="true">&rsaquo;</span>
                        @endif

                    </nav>
                @endif

            </section>


            {{-- RIGHT SIDEBAR --}}
            <aside class="space-y-4">

                <div class="listing-sidebar-card bg-white border p-5">

                    <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Trending Articles</h3>

                    <ul class="space-y-4">
                        @foreach ($trendingArticles->take(4) as $t)
                            @php $trendingImage = $articleImageUrl($t->image ?? null); @endphp

                            <li>
                                <button type="button" class="article-open-btn flex gap-3 group text-left w-full"
                                        data-article-id="{{ $t->id }}">

                                    <img src="{{ $trendingImage }}" alt="{{ $t->title }}"
                                         class="w-14 h-14 rounded-md object-cover shrink-0 bg-slate-100" loading="lazy"
                                         onerror="this.onerror=null;this.src='{{ $articlePlaceholder }}';">

                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-800 group-hover:text-blue-600 leading-snug line-clamp-2">
                                            {{ $t->title }}
                                        </p>

                                        <p class="text-xs text-slate-400 mt-1">{{ $t->read_minutes ?? 5 }} min read</p>
                                    </div>

                                </button>
                            </li>
                        @endforeach
                    </ul>

                </div>

                <div class="listing-sidebar-card relative overflow-hidden bg-gradient-to-br from-blue-600 to-violet-600 text-white p-5">

                    <div class="absolute w-28 h-28 rounded-full bg-white/10 -right-8 -bottom-8"></div>
                    <div class="absolute w-16 h-16 rounded-full bg-white/10 right-10 -top-6"></div>

                    <h3 class="relative font-bold text-[16px] mb-2">Explore the Latest Tech Insights</h3>

                    <p class="relative text-[13px] text-white/85 leading-relaxed mb-4">
                        Expert-written guides on development, AI, cybersecurity, cloud, and more —
                        stay sharp and grow your career.
                    </p>

                    <ul class="relative space-y-2 text-[13px]">
                        <li class="flex items-center gap-2"><span>📘</span> Expert Technical Articles</li>
                        <li class="flex items-center gap-2"><span>💡</span> Programming Tips & Tutorials</li>
                        <li class="flex items-center gap-2"><span>🚀</span> Latest Technology Trends</li>
                        <li class="flex items-center gap-2"><span>🎯</span> Career Growth & Best Practices</li>
                    </ul>

                </div>

            </aside>

        </div>

    </div>

</div>


{{-- ============================================================
     ARTICLE POPUP  (moved to <body> by JS so it overlaps navbar)
============================================================ --}}

<div id="article-modal-overlay" class="am-overlay" aria-hidden="true">

    <div class="am-card" role="dialog" aria-modal="true" aria-labelledby="modal-title">

        <button id="modal-close-btn" type="button" class="am-close" aria-label="Close">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
            </svg>
        </button>

        <div class="am-scroll">

            <div id="modal-loading" class="am-loading">
                <div class="am-spinner"></div>
                <span id="modal-loading-text">Loading article...</span>
            </div>

            <div id="modal-content" style="display:none;">

                {{-- IMAGE HERO --}}
                <div id="modal-image-wrapper" class="am-hero">
                    <img id="modal-image" src="{{ $articlePlaceholder }}" alt="Article image">
                    <span id="modal-category" class="am-badge"></span>
                </div>

                <div class="am-body-wrap">

                    <h2 id="modal-title" class="am-title"></h2>

                    <div class="am-meta">

                        <span class="am-author">
                            <span id="modal-author-initial" class="am-avatar"></span>
                            <span id="modal-author-name"></span>
                        </span>

                        <span id="modal-date"></span>
                        <span id="modal-read-minutes"></span>

                        <span class="am-stats">

                            <span class="am-pill">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <span id="modal-views-count"></span>
                            </span>

                            <button type="button" id="modal-like-btn" class="like-btn am-pill">
                                <svg class="like-icon" width="15" height="15" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
                                    <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                                </svg>
                                <span class="like-count" id="modal-like-count"></span>
                            </button>

                            <span class="am-pill">
                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 1 1 8.5-8.5z"/>
                                    <path d="M8 10h8M8 14h5" stroke-linecap="round"/>
                                </svg>
                                <span id="modal-comments-count"></span>
                            </span>

                        </span>

                    </div>

                    <div id="modal-body" class="am-text"></div>

                    <div class="am-comments">

                        <h3 class="am-comments-title">Comments</h3>

                        <form class="comment-form flex items-start gap-2 mb-4" id="modal-comment-form" data-article-id="">

                            @csrf

                            <div class="relative flex-1">

                                <textarea name="body" rows="2" required maxlength="1000" placeholder="Write a comment..."
                                          class="comment-textarea w-full border border-slate-200 pl-3 pr-9 py-2 text-sm text-slate-800 placeholder-slate-400 focus:ring-2 focus:ring-blue-500/40 focus:border-blue-400"></textarea>

                                <button type="button"
                                        class="emoji-toggle-btn absolute right-2 bottom-2 text-slate-400 hover:text-amber-500 transition">😊</button>

                                <div class="emoji-picker hidden absolute bottom-10 right-0 z-30 bg-white border border-slate-200 rounded-lg shadow-lg p-2 grid grid-cols-6 gap-1 w-56">
                                    @foreach ($emojiList as $emoji)
                                        <button type="button" class="emoji-option text-lg leading-none hover:bg-slate-100 rounded p-1">{{ $emoji }}</button>
                                    @endforeach
                                </div>

                            </div>

                            <button type="submit"
                                    class="bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition shrink-0">
                                Post
                            </button>

                        </form>

                        <div class="comment-list space-y-3" id="modal-comment-list"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const APP_BASE_URL         = @json($appBaseUrl);
    const ARTICLES_BASE_URL    = @json($employerArticlesUrl);
    const STORAGE_BASE_URL     = @json($storageBaseUrl);
    const ARTICLE_PLACEHOLDER  = @json($articlePlaceholder);
    const APP_PREFIX           = '/it-memebers-association/public';

    const csrfMeta  = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : null;

    const articleShowUrl    = (id) => `${ARTICLES_BASE_URL}/${id}`;
    const articleLikeUrl    = (id) => `${ARTICLES_BASE_URL}/${id}/like`;
    const articleCommentUrl = (id) => `${ARTICLES_BASE_URL}/${id}/comments`;

    // DELETE  /employer/articles/comments/{comment}
    const commentDeleteUrl  = (id) => `${ARTICLES_BASE_URL}/comments/${id}`;


    /* ------------------------------------------------------------
       IMAGE URL BUILDER
    ------------------------------------------------------------ */
    function buildArticleImageUrl(image) {

        if (image === null || image === undefined) return ARTICLE_PLACEHOLDER;

        if (typeof image === 'object') {
            image = image.url ?? image.image_url ?? image.path ?? image.src ?? '';
        }

        let p = String(image).trim();

        if (!p) return ARTICLE_PLACEHOLDER;

        if (/^(https?:)?\/\//i.test(p)) return p;

        if (p.startsWith(APP_PREFIX)) p = p.substring(APP_PREFIX.length);

        if (p.startsWith('/storage/') || p.startsWith('/assets/') || p.startsWith('/uploads/')) {
            return APP_BASE_URL + p;
        }

        if (p.startsWith('storage/') || p.startsWith('assets/') || p.startsWith('uploads/')) {
            return APP_BASE_URL + '/' + p;
        }

        p = p.replace(/^\/+/, '').replace(/^storage\//i, '');

        return STORAGE_BASE_URL + '/' + p;
    }


    /* ------------------------------------------------------------
       COMMENT ELEMENT
    ------------------------------------------------------------ */
    function buildCommentEl(c) {

        const el = document.createElement('div');
        el.className = 'comment-item flex gap-2.5';
        el.dataset.commentId = c.id;

        const avatar = document.createElement('span');
        avatar.className = 'w-7 h-7 rounded-full bg-slate-200 inline-flex items-center justify-center text-xs font-semibold text-slate-500 shrink-0';
        if (c.profile_image) {
            avatar.innerHTML = '';
            const avImg = document.createElement('img');
            avImg.src = c.profile_image;
            avImg.alt = c.user_name || c.user?.name || 'Member';
            avImg.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:9999px;';
            avImg.onerror = function () { avatar.textContent = (c.user_name || c.user?.name || 'U').charAt(0).toUpperCase(); };
            avatar.appendChild(avImg);
        } else {
            avatar.textContent = (c.user_name || c.user?.name || 'U').charAt(0).toUpperCase();
        }

        const wrap = document.createElement('div');
        wrap.className = 'min-w-0 flex-1';
        wrap.innerHTML = `
            <div class="flex items-center gap-2">
                <p class="text-sm font-semibold text-slate-700"></p>
                <p class="text-xs text-slate-400"></p>
            </div>
            <p class="text-sm text-slate-600 mt-0.5"></p>
        `;

        const ps = wrap.querySelectorAll('p');
        ps[0].textContent = c.user_name ?? c.user?.name ?? 'Unknown User';
        ps[1].textContent = c.created_at ?? '';
        ps[2].textContent = c.body ?? '';

        // delete button — only for the comment's owner
        if (c.is_owner) {
            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'comment-delete-btn';
            del.dataset.commentId = c.id;
            del.dataset.articleId = c.article_id ?? '';
            del.title = 'Delete comment';
            del.setAttribute('aria-label', 'Delete comment');
            del.innerHTML = '<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14M10 11v6M14 11v6" stroke-linecap="round" stroke-linejoin="round"/></svg>';
            wrap.firstElementChild.appendChild(del);
        }

        el.appendChild(avatar);
        el.appendChild(wrap);

        return el;
    }


    /* ------------------------------------------------------------
       SORT
    ------------------------------------------------------------ */
    window.updateSort = function (value) {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', value);
        url.searchParams.delete('page');          // a new sort starts from page 1
        url.hash = 'browse-articles';
        window.location.href = url.toString();
    };


    /* ------------------------------------------------------------
       MODAL ELEMENTS
       IMPORTANT: move overlay to <body> so no parent stacking
       context / navbar z-index can ever sit above it.
    ------------------------------------------------------------ */
    const overlay    = document.getElementById('article-modal-overlay');
    const loadingEl  = document.getElementById('modal-loading');
    const loadingTxt = document.getElementById('modal-loading-text');
    const contentEl  = document.getElementById('modal-content');
    const modalImage = document.getElementById('modal-image');

    document.body.appendChild(overlay);

    const setText = (id, value) => { document.getElementById(id).textContent = value; };

    function setLikeState(btn, liked) {
        const icon = btn.querySelector('.like-icon');

        btn.classList.toggle('is-liked', !!liked);
        btn.dataset.liked = liked ? '1' : '0';

        if (icon) icon.setAttribute('fill', liked ? 'currentColor' : 'none');
    }


    /* ------------------------------------------------------------
       OPEN
    ------------------------------------------------------------ */
    async function openArticleModal(articleId) {

        overlay.classList.add('is-open');
        overlay.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';

        loadingEl.style.display = '';
        loadingTxt.textContent = 'Loading article...';
        loadingEl.querySelector('.am-spinner').style.display = '';
        contentEl.style.display = 'none';

        overlay.querySelector('.am-scroll').scrollTop = 0;

        modalImage.onerror = null;
        modalImage.src = ARTICLE_PLACEHOLDER;

        try {

            const response = await fetch(articleShowUrl(articleId), {
                method: 'GET',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error(`Article request failed: ${response.status}`);

            const responseData = await response.json();
            const a = responseData.data ?? responseData.article ?? responseData;

            const imageValue =
                a.image_url ?? a.image ?? a.featured_image_url ?? a.featured_image ??
                a.cover_image_url ?? a.cover_image ?? a.thumbnail_url ?? a.thumbnail ??
                a.photo_url ?? a.photo ?? '';

            modalImage.onerror = function () {
                this.onerror = null;
                this.src = ARTICLE_PLACEHOLDER;
            };

            modalImage.src = buildArticleImageUrl(imageValue);
            modalImage.alt = a.title ? `${a.title} image` : 'Article image';

            setText('modal-category', a.category ?? a.category_name ?? '');
            setText('modal-title', a.title ?? '');

            const authorName = a.author_name ?? a.author?.name ?? a.user_name ?? a.user?.name ?? '';

            setText('modal-author-initial', authorName.charAt(0).toUpperCase() || 'U');
            setText('modal-author-name', authorName);
            setText('modal-date', a.published_at ?? a.created_at ?? '');
            setText('modal-read-minutes', `${a.read_minutes ?? 5} min read`);
            setText('modal-views-count', a.views_count ?? a.views ?? 0);
            setText('modal-body', a.body ?? a.content ?? a.excerpt ?? '');

            const likeBtn = document.getElementById('modal-like-btn');
            likeBtn.dataset.articleId = a.id;
            setText('modal-like-count', a.likes_count ?? a.likes ?? 0);
            setLikeState(likeBtn, a.liked ?? false);

            setText('modal-comments-count', a.comments_count ?? a.comments?.length ?? 0);

            const commentForm = document.getElementById('modal-comment-form');
            commentForm.dataset.articleId = a.id;
            commentForm.querySelector('textarea').value = '';

            const list = document.getElementById('modal-comment-list');
            list.innerHTML = '';

            const comments = Array.isArray(a.comments) ? a.comments : [];

            if (comments.length) {
                comments.forEach((c) => list.appendChild(buildCommentEl(c)));
            } else {
                const p = document.createElement('p');
                p.className = 'no-comments-msg text-sm text-slate-400';
                p.textContent = 'No comments yet — be the first to share your thoughts.';
                list.appendChild(p);
            }

            loadingEl.style.display = 'none';
            contentEl.style.display = '';

        } catch (error) {

            console.error('OPEN ARTICLE ERROR:', error);

            loadingEl.querySelector('.am-spinner').style.display = 'none';
            loadingTxt.textContent = 'Could not load this article. Please try again.';

        }
    }


    /* ------------------------------------------------------------
       CLOSE
    ------------------------------------------------------------ */
    function closeArticleModal() {
        overlay.classList.remove('is-open');
        overlay.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.article-open-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            openArticleModal(button.dataset.articleId);
        });
    });

    document.getElementById('modal-close-btn').addEventListener('click', closeArticleModal);

    overlay.addEventListener('click', function (event) {
        if (event.target === overlay) closeArticleModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && overlay.classList.contains('is-open')) closeArticleModal();
    });


    /* ------------------------------------------------------------
       LIKE
    ------------------------------------------------------------ */
    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.like-btn');

        if (!button) return;

        const articleId = button.dataset.articleId;

        if (!articleId) return;

        if (!csrfToken) {
            alert('Missing CSRF token.');
            return;
        }

        button.disabled = true;

        try {

            const response = await fetch(articleLikeUrl(articleId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error(`Like request failed: ${response.status}`);

            const responseData = await response.json();
            const data = responseData.data ?? responseData;

            document.querySelectorAll(`.like-btn[data-article-id="${articleId}"]`).forEach(function (btn) {

                const count = btn.querySelector('.like-count');

                if (count) count.textContent = data.likes_count ?? 0;

                setLikeState(btn, data.liked ?? false);

            });

        } catch (error) {

            console.error('LIKE ERROR:', error);
            alert('Unable to update like.');

        } finally {

            button.disabled = false;

        }
    });


    /* ------------------------------------------------------------
       COMMENT PANEL TOGGLE
    ------------------------------------------------------------ */
    document.addEventListener('click', function (event) {

        const button = event.target.closest('.comment-toggle-btn');

        if (!button) return;

        const panel = document.getElementById(`comments-panel-${button.dataset.articleId}`);

        if (panel) panel.classList.toggle('hidden');

    });


    /* ------------------------------------------------------------
       COMMENT SUBMIT
    ------------------------------------------------------------ */
    document.addEventListener('submit', async function (event) {

        const form = event.target.closest('.comment-form');

        if (!form) return;

        event.preventDefault();

        const articleId    = form.dataset.articleId;
        const textarea     = form.querySelector('textarea[name="body"]');
        const submitButton = form.querySelector('button[type="submit"]');
        const body         = textarea.value.trim();

        if (!body || !articleId) return;

        submitButton.disabled = true;

        try {

            const formData = new FormData();
            formData.append('body', body);

            const response = await fetch(articleCommentUrl(articleId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: formData
            });

            if (!response.ok) throw new Error(`Comment failed: ${response.status}`);

            const responseData = await response.json();
            const data = responseData.data ?? responseData;

            let list;

            if (form.id === 'modal-comment-form') {
                list = document.getElementById('modal-comment-list');
            } else {
                const panel = document.getElementById(`comments-panel-${articleId}`);
                if (!panel) return;
                list = panel.querySelector('.comment-list');
            }

            const emptyMessage = list.querySelector('.no-comments-msg');

            if (emptyMessage) emptyMessage.remove();

            list.prepend(buildCommentEl(data));   // newest comment goes on top

            textarea.value = '';

        } catch (error) {

            console.error('COMMENT ERROR:', error);
            alert('Unable to post comment.');

        } finally {

            submitButton.disabled = false;

        }
    });


    /* ------------------------------------------------------------
       COMMENT DELETE
    ------------------------------------------------------------ */
    document.addEventListener('click', async function (event) {

        const button = event.target.closest('.comment-delete-btn');

        if (!button) return;

        const commentId = button.dataset.commentId;

        if (!commentId) return;

        if (!window.confirm('Delete this comment? This cannot be undone.')) return;

        if (!csrfToken) {
            alert('Missing CSRF token.');
            return;
        }

        // article id: from the button, or from the modal form / card panel it lives in
        let articleId = button.dataset.articleId;

        if (!articleId) {
            const modalForm = document.getElementById('modal-comment-form');
            articleId = button.closest('#article-modal-overlay') ? modalForm.dataset.articleId : '';
        }

        button.disabled = true;

        try {

            const response = await fetch(commentDeleteUrl(commentId), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'X-HTTP-Method-Override': 'DELETE',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                credentials: 'same-origin',
                body: new URLSearchParams({ _method: 'DELETE' })
            });

            if (!response.ok) throw new Error(`Delete failed: ${response.status}`);

            const data = await response.json();
            const count = data.comments_count;

            // remove the comment everywhere it is rendered (card panel + popup)
            document.querySelectorAll(`.comment-item[data-comment-id="${commentId}"]`).forEach(function (item) {

                const list = item.parentElement;

                item.classList.add('is-removing');

                setTimeout(function () {

                    item.remove();

                    if (list && !list.querySelector('.comment-item') && !list.querySelector('.no-comments-msg')) {
                        const p = document.createElement('p');
                        p.className = 'no-comments-msg text-sm text-slate-400';
                        p.textContent = 'No comments yet — be the first to share your thoughts.';
                        list.appendChild(p);
                    }

                }, 200);

            });

            // update the counters
            if (count !== undefined && articleId) {

                const modalCount = document.getElementById('modal-comments-count');
                const modalForm  = document.getElementById('modal-comment-form');

                if (modalCount && modalForm.dataset.articleId === String(articleId)) {
                    modalCount.textContent = count;
                }

                document
                    .querySelectorAll(`.comment-toggle-btn[data-article-id="${articleId}"] .comment-count`)
                    .forEach((el) => { el.textContent = count; });
            }

        } catch (error) {

            console.error('COMMENT DELETE ERROR:', error);
            alert('Unable to delete comment.');
            button.disabled = false;

        }
    });


    /* ------------------------------------------------------------
       EMOJI
    ------------------------------------------------------------ */
    document.addEventListener('click', function (event) {

        const toggle = event.target.closest('.emoji-toggle-btn');

        if (toggle) {
            const picker = toggle.parentElement.querySelector('.emoji-picker');
            if (picker) picker.classList.toggle('hidden');
            return;
        }

        const emoji = event.target.closest('.emoji-option');

        if (emoji) {
            const picker   = emoji.closest('.emoji-picker');
            const textarea = picker.parentElement.querySelector('.comment-textarea');

            if (textarea) {
                textarea.value += emoji.textContent.trim();
                textarea.focus();
            }

            picker.classList.add('hidden');
        }

    });


    /* ------------------------------------------------------------
       AUTO OPEN  (?article=ID)
    ------------------------------------------------------------ */
    const pageParams = new URLSearchParams(window.location.search);
    const autoId     = pageParams.get('article');

    if (autoId) openArticleModal(autoId);


    /* ------------------------------------------------------------
       SCROLL TO THE ARTICLE LIST after search / filter / sort / page
       The hero image loads late and pushes the page down, so the
       browser's own #anchor jump lands in the wrong place. We align
       the list again after layout settles, below any fixed navbar.
    ------------------------------------------------------------ */
    const listEl = document.getElementById('browse-articles');

    const listStateActive =
        ['q', 'category', 'sort', 'page', 'tab'].some((k) => pageParams.has(k)) ||
        window.location.hash === '#browse-articles';

    if (listEl && listStateActive && !autoId) {

        const headerOffset = function () {
            const bar = document.querySelector('header, nav');

            if (!bar) return 16;

            const pos = window.getComputedStyle(bar).position;

            return (pos === 'fixed' || pos === 'sticky') ? bar.offsetHeight + 16 : 16;
        };

        const goToList = function () {
            const top = listEl.getBoundingClientRect().top + window.pageYOffset - headerOffset();
            window.scrollTo(0, Math.max(top, 0));
        };

        goToList();
        window.addEventListener('load', goToList);    // re-align once images are loaded
        setTimeout(goToList, 350);                    // and once more after late layout shifts
    }

});
</script>

@endsection