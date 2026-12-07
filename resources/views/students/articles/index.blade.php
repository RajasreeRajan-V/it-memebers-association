@extends('layouts.app')

@section('title', 'Articles')

@section('content')

@php
    // Fallback demo data so this view also renders when the controller
    // variables aren't wired up yet.
    $categories = $categories ?? [
        ['slug' => null, 'label' => 'All Articles', 'count' => 0],
        ['slug' => 'software-development', 'label' => 'Software Development', 'count' => 0],
        ['slug' => 'web-development', 'label' => 'Web Development', 'count' => 0],
        ['slug' => 'mobile-development', 'label' => 'Mobile Development', 'count' => 0],
        ['slug' => 'ui-ux-design', 'label' => 'UI/UX Design', 'count' => 0],
        ['slug' => 'qa-testing', 'label' => 'QA & Testing', 'count' => 0],
        ['slug' => 'devops-cloud', 'label' => 'DevOps & Cloud', 'count' => 0],
        ['slug' => 'data-science', 'label' => 'Data Science', 'count' => 0],
        ['slug' => 'data-analytics', 'label' => 'Data Analytics', 'count' => 0],
        ['slug' => 'artificial-intelligence', 'label' => 'Artificial Intelligence', 'count' => 0],
        ['slug' => 'machine-learning', 'label' => 'Machine Learning', 'count' => 0],
        ['slug' => 'cybersecurity', 'label' => 'Cybersecurity', 'count' => 0],
        ['slug' => 'database', 'label' => 'Database Administration', 'count' => 0],
        ['slug' => 'networking', 'label' => 'Networking', 'count' => 0],
        ['slug' => 'system-administration', 'label' => 'System Administration', 'count' => 0],
        ['slug' => 'it-support', 'label' => 'IT Support & Help Desk', 'count' => 0],
        ['slug' => 'project-management', 'label' => 'Project Management', 'count' => 0],
        ['slug' => 'product-management', 'label' => 'Product Management', 'count' => 0],
        ['slug' => 'business-analysis', 'label' => 'Business Analysis', 'count' => 0],
        ['slug' => 'erp-crm', 'label' => 'ERP & CRM', 'count' => 0],
        ['slug' => 'blockchain', 'label' => 'Blockchain', 'count' => 0],
        ['slug' => 'game-development', 'label' => 'Game Development', 'count' => 0],
        ['slug' => 'iot-embedded', 'label' => 'Embedded Systems & IoT', 'count' => 0],
        ['slug' => 'technical-writing', 'label' => 'Technical Writing', 'count' => 0],
        ['slug' => 'programming-languages', 'label' => 'Programming Languages', 'count' => 0],
        ['slug' => 'frameworks', 'label' => 'Frameworks', 'count' => 0],
        ['slug' => 'apis', 'label' => 'API Development', 'count' => 0],
        ['slug' => 'open-source', 'label' => 'Open Source', 'count' => 0],
        ['slug' => 'software-architecture', 'label' => 'Software Architecture', 'count' => 0],
        ['slug' => 'career-advice', 'label' => 'Career Advice', 'count' => 0],
        ['slug' => 'interview-preparation', 'label' => 'Interview Preparation', 'count' => 0],
    ];

    $demoArticles = collect([
        (object)[
            'id' => 1, 'title' => 'Building Scalable Web Apps with React.js and TypeScript',
            'excerpt' => 'Learn how to build and structure large-scale web applications using React and TypeScript.',
            'category' => 'Web Development', 'category_slug' => 'web-development',
            'author' => 'John Doe', 'published_at' => now()->subDays(2), 'read_minutes' => 8,
            'views_count' => 3200, 'likes_count' => 128, 'comments_count' => 24,
            'image' => 'https://picsum.photos/seed/article1/480/280', 'comments' => collect(),
        ],
        (object)[
            'id' => 2, 'title' => '10 Soft Skills That Make You Stand Out at Work',
            'excerpt' => "Technical skills get you the interview, but soft skills get you the promotion.",
            'category' => 'Career Advice', 'category_slug' => 'career-advice',
            'author' => 'Sarah Wilson', 'published_at' => now()->subDays(4), 'read_minutes' => 6,
            'views_count' => 2100, 'likes_count' => 96, 'comments_count' => 18,
            'image' => 'https://picsum.photos/seed/article2/480/280', 'comments' => collect(),
        ],
        (object)[
            'id' => 3, 'title' => "A Beginner's Guide to Machine Learning",
            'excerpt' => 'New to ML? This guide covers the basics.',
            'category' => 'AI / Machine Learning', 'category_slug' => 'ai-ml',
            'author' => 'Michael Chen', 'published_at' => now()->subDays(7), 'read_minutes' => 10,
            'views_count' => 4300, 'likes_count' => 210, 'comments_count' => 41,
            'image' => 'https://picsum.photos/seed/article3/480/280', 'comments' => collect(),
        ],
        (object)[
            'id' => 4, 'title' => 'How to Validate Your Startup Idea in 7 Simple Steps',
            'excerpt' => "Validate early, build faster.",
            'category' => 'Startup Advice', 'category_slug' => 'startup-advice',
            'author' => 'Radhika Rao', 'published_at' => now()->subDays(9), 'read_minutes' => 7,
            'views_count' => 1800, 'likes_count' => 74, 'comments_count' => 12,
            'image' => 'https://picsum.photos/seed/article4/480/280', 'comments' => collect(),
        ],
    ]);

    $articles         = $articles ?? $demoArticles;
    $trendingArticles = $trendingArticles ?? $demoArticles->sortByDesc('views_count')->values();
    $totalViews       = $totalViews ?? $trendingArticles->sum('views_count');
    $activeTab        = $activeTab ?? 'all';
    $activeCategory   = $activeCategory ?? null;
    $sort             = $sort ?? 'latest';
    $likedArticleIds  = $likedArticleIds ?? [];
@endphp


<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT ARTICLES
       (UI matched to the Resume Feedback page)
    ========================================================== */
    :root {
        --job-primary: #3376F2;
        --job-primary-dark: #245ED1;
        --job-purple: #7C4DFF;
        --job-bg: #F6F8FC;
        --job-card: #FFFFFF;
        --job-text: #172033;
        --job-muted: #667085;
        --job-border: #E5EAF2;
        --job-success: #16A34A;
        --job-warning: #F59E0B;
        --job-danger: #EF4444;
        --job-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; scroll-behavior: smooth; }
    .student-articles-page, .student-articles-page * { box-sizing: border-box; }
    .student-articles-page a { text-decoration: none; }
    .student-articles-page button { font-family: inherit; }

    /* PAGE */
    .student-articles-page { background: var(--job-bg); min-height: 100vh; padding: 25px 28px 50px; color: var(--job-text); overflow-x: hidden; }
    .articles-page-container { width: 100%; margin: 0 auto; }

    /* HERO */
    .articles-hero { position: relative; overflow: hidden; margin-bottom: 22px; padding: 40px 46px; border: 1px solid #DCE7FB; border-radius: 24px; background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%); box-shadow: var(--job-shadow); }
    .articles-hero::after { content: ""; position: absolute; right: -90px; top: 40px; width: 260px; height: 260px; border-radius: 50%; background: rgba(124, 77, 255, .07); z-index: 0; }
    .articles-hero-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1.3fr auto .8fr; gap: 40px; align-items: center; }
    .articles-hero-left { min-width: 0; }
    .articles-hero-badge { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 18px; padding: 6px 14px; border: 1px solid #D9E6FF; border-radius: 999px; background: #fff; color: var(--job-primary); font-size: 12px; font-weight: 700; }
    .articles-hero-title { margin: 0 0 14px; color: var(--job-text); font-size: 38px; line-height: 1.15; font-weight: 800; letter-spacing: -0.6px; }
    .articles-hero-title span { display: block; background: linear-gradient(90deg, var(--job-primary), var(--job-purple)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .articles-hero-text { max-width: 480px; margin: 0 0 22px; color: var(--job-muted); font-size: 14.5px; line-height: 1.75; }

    /* SEARCH */
    .articles-hero-search { display: flex; align-items: stretch; width: 100%; max-width: 680px; background: #fff; border: 1px solid #E0E6F0; border-radius: 12px; padding: 5px; box-shadow: 0 10px 24px rgba(31, 41, 55, .06); }
    .articles-search-field { flex: 1.4; display: flex; align-items: center; gap: 9px; padding: 0 12px; min-width: 0; }
    .articles-search-field svg { color: #9AA3B2; flex-shrink: 0; }
    .articles-search-field input, .articles-search-field select { width: 100%; border: none; outline: none; background: transparent; color: var(--job-text); font-size: 13px; min-width: 0; padding: 11px 0; -webkit-appearance: none; appearance: none; border-radius: 0; }
    .articles-search-field input::placeholder { color: #9AA3B2; }
    .articles-search-divider { width: 1px; background: #E7EBF1; margin: 7px 0; }

    /* CUSTOM CATEGORY DROPDOWN */
    .cat-dd { flex: 1; min-width: 0; }
    .cat-dd-trigger { display: flex; align-items: center; justify-content: space-between; gap: 8px; width: 100%; padding: 11px 0; cursor: pointer; user-select: none; font-size: 13px; color: var(--job-text); outline: none; }
    .cat-dd-label { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cat-dd-caret { flex-shrink: 0; color: #9AA3B2; transition: transform .2s ease; }
    .cat-dd.open .cat-dd-caret { transform: rotate(180deg); }
    .cat-dd-panel { display: none; position: fixed; z-index: 10000; background: #fff; border: 1px solid var(--job-border); border-radius: 14px; box-shadow: 0 18px 44px rgba(31, 41, 55, .16); padding: 8px; overflow-y: auto; -webkit-overflow-scrolling: touch; }
    .cat-dd.open .cat-dd-panel { display: block; }
    .cat-dd-option { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 9px; font-size: 13.5px; line-height: 1.3; color: #3B4557; cursor: pointer; transition: background .12s ease; }
    .cat-dd-option + .cat-dd-option { margin-top: 2px; }
    .cat-dd-option:hover { background: #F3F6FC; }
    .cat-dd-option.selected { background: #EAF1FF; color: var(--job-primary); font-weight: 700; }
    .cat-dd-option.selected::after { content: "✓"; font-size: 12px; }
    .cat-dd-panel::-webkit-scrollbar { width: 8px; }
    .cat-dd-panel::-webkit-scrollbar-thumb { background: #D5DCE8; border-radius: 8px; }
    .articles-hero-search button { border: 0; background: var(--job-primary); color: #fff; border-radius: 9px; padding: 0 22px; font-size: 13px; font-weight: 700; cursor: pointer; transition: .2s ease; white-space: nowrap; box-shadow: 0 8px 18px rgba(51, 118, 242, .22); }
    .articles-hero-search button:hover { background: var(--job-primary-dark); transform: translateY(-1px); }

    /* POPULAR TAGS */
    .articles-popular { display: flex; align-items: center; gap: 8px; margin-top: 14px; overflow-x: auto; white-space: nowrap; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
    .articles-popular::-webkit-scrollbar { display: none; }
    .articles-popular > span { color: #9AA3B2; font-size: 12px; font-weight: 600; flex-shrink: 0; }
    .articles-popular a { color: #5F6877; border: 1px solid #DDE3EC; background: #fff; padding: 6px 12px; border-radius: 999px; font-size: 11px; transition: .2s ease; flex-shrink: 0; }
    .articles-popular a:hover { color: var(--job-primary); border-color: #BFD4FF; background: #F8FAFF; }

    /* HERO VISUAL */
    .articles-hero-visual { position: relative; width: 175px; height: 195px; flex-shrink: 0; }
    .articles-hero-visual-circle { position: absolute; top: 3px; left: 9px; width: 152px; height: 152px; border-radius: 50%; background: linear-gradient(135deg, #DDE9FF, #E9E1FF); }
    .articles-hero-visual-card { position: absolute; left: 34px; top: 45px; width: 108px; height: 132px; background: #fff; border-radius: 16px; box-shadow: 0 15px 32px rgba(31, 41, 55, .13); padding: 15px; }
    .articles-hero-card-top { display: flex; align-items: center; gap: 8px; margin-bottom: 13px; }
    .articles-hero-card-icon { width: 25px; height: 25px; border-radius: 7px; background: #EAF1FF; color: var(--job-primary); display: flex; align-items: center; justify-content: center; font-size: 12px; }
    .articles-hero-card-small { height: 5px; border-radius: 4px; background: #EEF1F6; flex: 1; }
    .articles-hero-visual-line { height: 6px; border-radius: 4px; background: #EEF1F6; margin-bottom: 9px; }
    .articles-hero-visual-line.w-85 { width: 85%; }
    .articles-hero-visual-line.w-70 { width: 70%; }
    .articles-hero-visual-line.w-50 { width: 50%; }
    .articles-hero-visual-tag { display: inline-block; width: 48px; height: 13px; border-radius: 20px; background: #EAF1FF; margin-top: 2px; }
    .articles-hero-visual-badge { position: absolute; right: -9px; bottom: 18px; width: 40px; height: 40px; border-radius: 12px; background: var(--job-primary); color: #fff; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 18px rgba(51,118,242,.30); }
    .articles-hero-visual-check { position: absolute; top: 8px; right: 3px; width: 30px; height: 30px; border-radius: 50%; background: #E9FBF0; border: 1px solid #CFF5DC; color: var(--job-success); display: flex; align-items: center; justify-content: center; }

    /* HERO FEATURES */
    .articles-hero-features { justify-self: end; display: flex; flex-direction: column; gap: 22px; min-width: 0; }
    .articles-hero-feature-item { display: flex; align-items: center; gap: 14px; }
    .articles-hero-feature-icon { width: 44px; height: 44px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .articles-hero-feature-icon.icon-blue { background: #DDE9FF; color: var(--job-primary); }
    .articles-hero-feature-icon.icon-purple { background: #E9E1FF; color: var(--job-purple); }
    .articles-hero-feature-icon.icon-green { background: #DDF5E6; color: var(--job-success); }
    .articles-hero-feature-title { font-size: 13.5px; font-weight: 700; color: var(--job-text); margin-bottom: 2px; }
    .articles-hero-feature-text { font-size: 12px; color: var(--job-muted); line-height: 1.5; }

    /* STATS */
    .articles-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
    .article-stat-card { display: flex; align-items: center; gap: 14px; padding: 18px 20px; border: 1px solid var(--job-border); border-radius: 14px; background: #fff; box-shadow: var(--job-shadow); min-width: 0; }
    .article-stat-icon { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #EAF1FF; color: var(--job-primary); flex-shrink: 0; }
    .article-stat-card:nth-child(2) .article-stat-icon { background: #EEE8FF; color: var(--job-purple); }
    .article-stat-card:nth-child(3) .article-stat-icon { background: #DDF5E6; color: var(--job-success); }
    .article-stat-value { font-size: 22px; line-height: 1; font-weight: 700; color: var(--job-text); margin-bottom: 3px; }
    .article-stat-label { font-size: 12.5px; color: var(--job-muted); font-weight: 500; }

    /* MAIN GRID */
    .articles-body-grid { display: grid; grid-template-columns: 260px minmax(0, 1fr) 300px; gap: 24px; align-items: start; }
    .articles-body-grid > main { min-width: 0; scroll-margin-top: 20px; }

    /* FILTER SIDEBAR */
    .articles-sidebar { background: #fff; border: 1px solid var(--job-border); border-radius: 14px; padding: 20px; box-shadow: var(--job-shadow); position: sticky; top: 20px; min-width: 0; }
    .articles-sidebar-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 14px; border-bottom: 1px solid var(--job-border); margin-bottom: 14px; }
    .articles-sidebar-title { display: flex; align-items: center; gap: 9px; font-size: 15px; font-weight: 700; color: var(--job-text); }
    .articles-sidebar-title svg { color: var(--job-primary); }
    .articles-clear-filters { font-size: 12.5px; font-weight: 700; color: var(--job-primary); }
    .articles-clear-filters:hover { color: var(--job-primary-dark); }
    .articles-filter-block { padding: 15px 0; border-bottom: 1px solid #F0F2F6; }
    .articles-filter-block:last-of-type { border-bottom: none; padding-bottom: 4px; }
    .articles-filter-label { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #98A2B3; margin-bottom: 10px; }
    .articles-category-list { list-style: none; margin: 0; padding: 0; max-height: 280px; overflow-y: auto; -webkit-overflow-scrolling: touch; }
    .articles-category-list li + li { margin-top: 2px; }
    .articles-category-list a { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 9px 10px; border-radius: 10px; font-size: 13px; color: #5F6877; transition: .15s ease; }
    .articles-category-list a:hover { background: #F6F8FC; color: var(--job-text); }
    .articles-category-list a.active { background: #EAF1FF; color: var(--job-primary); font-weight: 700; }
    .articles-category-list a .cat-count { font-size: 11px; color: #9AA3B2; flex-shrink: 0; }
    .articles-category-list a.active .cat-count { color: var(--job-primary); }
    .articles-filter-input { width: 100%; height: 44px; border: 1px solid #E0E6F0; border-radius: 10px; padding: 0 14px; font-size: 13.5px; color: #4A586D; outline: none; transition: .15s; background: #fff; -webkit-appearance: none; appearance: none; }
    .articles-filter-input:focus { border-color: #79A7E8; box-shadow: 0 0 0 3px rgba(51,118,242,.10); }
    .articles-filter-apply { width: 100%; height: 44px; border: 0; border-radius: 10px; background: var(--job-primary); color: #fff; font-size: 13.5px; font-weight: 700; cursor: pointer; margin-top: 8px; transition: .2s ease; box-shadow: 0 8px 18px rgba(51, 118, 242, .22); }
    .articles-filter-apply:hover { background: var(--job-primary-dark); transform: translateY(-1px); }

    /* SECTION HEADER / TABS */
    .articles-section-header { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; margin: 0 0 16px; text-align: center; }
    .articles-section-heading { margin: 0; font-size: 19px; font-weight: 700; letter-spacing: 0; text-transform: none; color: var(--job-text); }
    .articles-section-heading::after { content: "Read insights, tutorials and career advice from experts"; display: block; margin-top: 3px; color: var(--job-muted); font-size: 12.5px; font-weight: 400; }
    .articles-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 12px 18px; margin-bottom: 16px; border: 1px solid var(--job-border); border-radius: 14px; background: #fff; box-shadow: var(--job-shadow); }
    .articles-tabs { display: flex; align-items: center; gap: 22px; }
    .articles-tabs a { padding: 6px 0; border-bottom: 2px solid transparent; font-weight: 700; font-size: 13.5px; color: #667085; transition: .15s ease; }
    .articles-tabs a.active { border-color: var(--job-primary); color: var(--job-primary); }
    .articles-tabs a:hover { color: var(--job-text); }
    .articles-sort-label { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 600; color: var(--job-muted); }
    .articles-sort-label select { border: 1px solid #E0E6F0; border-radius: 10px; font-size: 13px; font-weight: 600; padding: 9px 12px; color: var(--job-text); outline: none; background: #fff; }
    .articles-sort-label select:focus { border-color: #79A7E8; box-shadow: 0 0 0 3px rgba(51,118,242,.10); }

    /* ARTICLE LIST */
    .articles-list { display: flex; flex-direction: column; gap: 14px; }
    .student-article-card { background: #fff; border: 1px solid var(--job-border); border-radius: 14px; padding: 18px 20px; box-shadow: var(--job-shadow); transition: .2s ease; }
    .student-article-card:hover { border-color: #C9D8F0; transform: translateY(-2px); box-shadow: 0 12px 28px rgba(31,41,55,.09); }
    .article-card-inner { display: flex; align-items: flex-start; gap: 14px; }
    .article-thumb-btn { flex-shrink: 0; border: 0; background: none; padding: 0; cursor: pointer; line-height: 0; }
    .article-thumb { width: 64px; height: 64px; border-radius: 12px; object-fit: cover; background: #EDF4FF; border: 2px solid #EDF4FF; }
    .article-thumb-fallback { width: 64px; height: 64px; border-radius: 12px; background: #EDF4FF; color: var(--job-primary); display: flex; align-items: center; justify-content: center; }
    .article-card-content { flex: 1; min-width: 0; }
    .article-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 14px; }
    .article-title-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; min-width: 0; }
    .article-open-title-btn { border: 0; background: none; padding: 0; cursor: pointer; text-align: left; max-width: 100%; }
    .article-title { margin: 0; color: #2E3D53; font-size: 15px; line-height: 1.4; font-weight: 700; transition: .15s ease; word-break: break-word; }
    .article-open-title-btn:hover .article-title { color: var(--job-primary); }
    .article-category-tag { display: inline-flex; align-items: center; background: #E4EEFF; color: #2F6BE0; border-radius: 999px; padding: 4px 10px; font-size: 10px; font-weight: 600; white-space: nowrap; }
    .article-meta-right { text-align: right; flex-shrink: 0; }
    .article-views { display: flex; align-items: center; justify-content: flex-end; gap: 5px; color: #1B9A67; font-size: 13px; font-weight: 700; margin: 0; }
    .article-posted-time { font-size: 11.5px; color: #98A1AF; margin: 4px 0 0; }
    .article-author-line { margin: 6px 0 0; font-size: 12px; color: #7E8999; line-height: 1.5; }
    .article-author-line strong { color: #4A586D; }

    .article-actions-row { display: flex; align-items: center; gap: 14px; margin-top: 14px; padding-top: 13px; border-top: 1px solid #F0F2F6; }
    .article-action-btn { display: inline-flex; align-items: center; gap: 6px; border: 0; background: none; cursor: pointer; font-size: 12.5px; font-weight: 600; color: #98A2B3; transition: .15s ease; padding: 0; }
    .article-action-btn:hover { color: var(--job-primary); }
    .article-action-btn.liked, .article-action-btn.liked:hover { color: var(--job-danger); }
    .article-actions-row .view-article-btn { margin-left: auto; display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 36px; padding: 0 16px; border: 1px solid #D5E1FA; border-radius: 9px; background: #EEF4FF; color: var(--job-primary); font-size: 12px; font-weight: 700; cursor: pointer; transition: .15s ease; }
    .article-actions-row .view-article-btn:hover { background: var(--job-primary); border-color: var(--job-primary); color: #fff; }

    /* inline comments panel */
    .article-comments-panel { margin-top: 14px; padding-top: 14px; border-top: 1px solid #F0F2F6; }
    .comment-form { display: flex; align-items: flex-start; gap: 8px; margin-bottom: 14px; }
    .comment-form > div { min-width: 0; }
    .comment-textarea { width: 100%; border: 1px solid #E0E6F0; border-radius: 10px; padding: 10px 34px 10px 14px; font-size: 13px; font-family: inherit; color: #4A586D; outline: none; resize: vertical; transition: .15s; background: #fff; -webkit-appearance: none; appearance: none; }
    .comment-textarea:focus { border-color: #79A7E8; box-shadow: 0 0 0 3px rgba(51,118,242,.10); }
    .comment-form button[type="submit"] { border: 0; background: var(--job-primary); color: #fff; border-radius: 10px; padding: 0 18px; height: 42px; font-size: 12.5px; font-weight: 700; cursor: pointer; flex-shrink: 0; transition: .2s ease; box-shadow: 0 8px 18px rgba(51, 118, 242, .22); }
    .comment-form button[type="submit"]:hover { background: var(--job-primary-dark); }
    .comment-form button[type="submit"]:disabled { opacity: .65; cursor: not-allowed; }
    .emoji-toggle-btn { border: 0; background: none; cursor: pointer; padding: 0; }
    .emoji-picker { border: 1px solid var(--job-border) !important; box-shadow: var(--job-shadow) !important; max-width: calc(100vw - 48px); }
    .emoji-option:hover { background: #F6F8FC !important; }
    .comment-list { display: flex; flex-direction: column; gap: 12px; }
    .no-comments-msg { font-size: 13px; color: #98A2B3; margin: 0; }
    .comment-delete-btn { margin-left: auto; display: inline-flex; align-items: center; gap: 5px; border: 1px solid #FFD9DA; background: #FFF0F0; color: #D13B40; border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600; cursor: pointer; transition: .15s ease; flex-shrink: 0; }
    .comment-delete-btn:hover { background: var(--job-danger); border-color: var(--job-danger); color: #fff; }
    .comment-delete-btn:disabled { opacity: .6; cursor: default; }

    /* EMPTY STATE */
    .empty-articles { background: #fff; border: 1px solid var(--job-border); border-radius: 14px; padding: 50px 20px; text-align: center; box-shadow: var(--job-shadow); }
    .empty-articles-icon { width: 60px; height: 60px; margin: 0 auto 14px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #EEF4FF; color: var(--job-primary); }
    .empty-articles h3 { font-size: 16px; color: var(--job-text); font-weight: 700; margin: 0 0 6px; }
    .empty-articles p { color: var(--job-muted); font-size: 13px; margin: 0; }

    /* PAGINATION (small blue boxes, rendered inline below) */
    .student-pagination { margin-top: 26px; display: flex; justify-content: center; overflow-x: auto; }
    .tln-pager { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 6px; margin: 0; padding: 0; list-style: none; }
    .tln-pager a, .tln-pager span { display: inline-flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; border: 1px solid #D5E1FA; border-radius: 8px; background: #EEF4FF; color: var(--job-primary); font-size: 13px; font-weight: 700; line-height: 1; transition: .15s ease; }
    .tln-pager a:hover { background: var(--job-primary); border-color: var(--job-primary); color: #fff; transform: translateY(-1px); }
    .tln-pager .is-active span { background: var(--job-primary); border-color: var(--job-primary); color: #fff; box-shadow: 0 6px 14px rgba(51, 118, 242, .25); }
    .tln-pager .is-disabled span { background: #F6F8FC; border-color: #E5EAF2; color: #B5BDCB; }
    .tln-pager .is-dots span { background: transparent; border-color: transparent; color: #98A2B3; min-width: 20px; padding: 0; }

    /* TRENDING / PROMO ASIDE */
    .articles-aside { display: flex; flex-direction: column; gap: 18px; min-width: 0; position: sticky; top: 20px; }
    .trending-card { background: #fff; border: 1px solid var(--job-border); border-radius: 14px; padding: 20px; box-shadow: var(--job-shadow); }
    .trending-card-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
    .trending-card-header h3 { font-size: 15px; font-weight: 700; color: var(--job-text); margin: 0; }
    .trending-card-header a { font-size: 12.5px; font-weight: 700; color: var(--job-primary); }
    .trending-card-header a:hover { color: var(--job-primary-dark); }
    .trending-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 6px; }
    .trending-item-btn { display: flex; gap: 11px; width: 100%; border: 0; background: none; padding: 8px; border-radius: 10px; text-align: left; cursor: pointer; transition: .15s; }
    .trending-item-btn:hover { background: #F7FAFF; }
    .trending-thumb { width: 52px; height: 52px; border-radius: 11px; object-fit: cover; background: #EDF4FF; flex-shrink: 0; }
    .trending-title { font-size: 13px; font-weight: 600; color: #2E3D53; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: .15s ease; margin: 0; }
    .trending-item-btn:hover .trending-title { color: var(--job-primary); }
    .trending-read-time { font-size: 11px; color: #98A2B3; margin: 4px 0 0; }
    .promo-card { border: 1px solid #DCE7FB; border-radius: 14px; padding: 20px; color: var(--job-text); background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%); }
    .promo-card h3 { font-size: 15px; font-weight: 700; margin: 0 0 10px; color: var(--job-text); }
    .promo-card p { font-size: 12.5px; line-height: 1.65; color: var(--job-muted); margin: 0 0 16px; }
    .promo-feature-list { display: flex; flex-direction: column; gap: 10px; font-size: 12.5px; color: var(--job-muted); }
    .promo-feature-list div { display: flex; align-items: center; gap: 8px; }

    /* ARTICLE MODAL */
    .student-article-modal { display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, .55); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 20px; }
    .student-article-modal.active { display: flex; }
    .article-modal-box { width: 100%; max-width: 720px; max-height: 88vh; overflow-y: auto; -webkit-overflow-scrolling: touch; overscroll-behavior: contain; background: #fff; border-radius: 18px; padding: 0 26px 26px; position: relative; box-shadow: 0 24px 64px rgba(25, 49, 83, .18); }
    .article-modal-close { position: absolute; top: 15px; right: 15px; width: 35px; height: 35px; border: 1px solid #DDE3EC; background: #fff; border-radius: 9px; display: flex; align-items: center; justify-content: center; color: #64748B; cursor: pointer; transition: .2s ease; z-index: 5; }
    .article-modal-close:hover { background: #F6F8FC; color: var(--job-text); }
    .article-modal-loading { padding: 70px 20px; text-align: center; color: #98A2B3; font-size: 13px; }
    .article-modal-header { display: flex; align-items: center; gap: 14px; margin: 0 -26px; padding: 24px 56px 24px 26px; border-bottom: 1px solid #EDF0F5; background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 100%); border-radius: 18px 18px 0 0; }
    .article-modal-header > div:last-child { min-width: 0; }
    .article-modal-avatar { width: 52px; height: 52px; border-radius: 12px; background: #fff; color: var(--job-primary); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 800; flex-shrink: 0; }
    .article-modal-header h2 { margin: 0; color: #26364D; font-size: 20px; line-height: 1.3; font-weight: 800; word-break: break-word; }
    .article-modal-category { display: inline-block; margin-top: 8px; color: #2F6BE0; background: #E4EEFF; border-radius: 999px; padding: 4px 11px; font-size: 10.5px; font-weight: 600; }
    .article-modal-image { width: 100%; height: 220px; object-fit: cover; border-radius: 12px; background: #EEF4FF; margin-top: 22px; display: block; }
    .article-modal-info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 22px; }
    .article-info-box { background: #F7F9FC; border: 1px solid #EEF1F5; border-radius: 11px; padding: 13px; min-width: 0; }
    .article-info-box span.lbl { display: block; color: #98A2B3; font-size: 10px; text-transform: uppercase; font-weight: 700; letter-spacing: .08em; margin-bottom: 6px; }
    .article-info-box strong { display: block; color: #344258; font-size: 13.5px; font-weight: 600; line-height: 1.5; word-break: break-word; }
    .article-info-box .like-btn { display: inline-flex; align-items: center; gap: 6px; border: 0; background: none; cursor: pointer; font-size: 13.5px; font-weight: 700; padding: 0; }
    .article-modal-section { margin-top: 22px; }
    .article-modal-section h4 { margin: 0 0 12px; color: #334258; font-size: 17px; font-weight: 800; }
    .article-modal-body-text { margin: 0; color: #59677B; font-size: 13.5px; line-height: 1.75; white-space: pre-line; word-break: break-word; }

    /* RESPONSIVE */
    @media (max-width: 1200px) {
        .articles-body-grid { grid-template-columns: 260px minmax(0, 1fr); }
        .articles-aside { grid-column: 1 / -1; flex-direction: row; flex-wrap: wrap; position: static; }
        .articles-aside > * { flex: 1 1 260px; min-width: 0; }
    }
    @media (max-width: 1100px) {
        .articles-hero { padding: 34px 28px; }
        .articles-hero-grid { grid-template-columns: minmax(0, 1fr); gap: 20px; text-align: center; }
        .articles-hero-text { margin-left: auto; margin-right: auto; }
        .articles-hero-search, .articles-popular { margin-left: auto; margin-right: auto; }
        .articles-popular { justify-content: center; }
        .articles-hero-visual { order: 3; margin: 6px auto 0; }
        .articles-hero-features { order: 2; justify-self: stretch; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .articles-hero-feature-item { flex-direction: column; justify-content: flex-start; gap: 10px; padding: 16px 12px; border: 1px solid #E1EAFA; border-radius: 16px; background: rgba(255,255,255,.7); text-align: center; }
    }
    @media (max-width: 1024px) {
        .articles-body-grid { grid-template-columns: minmax(0, 1fr); gap: 18px; }
        .articles-sidebar { position: static; }
    }
    @media (max-width: 768px) {
        .student-articles-page { padding: 16px 12px 32px; }
        .articles-hero { padding: 28px 20px; border-radius: 19px; margin-bottom: 18px; }
        .articles-hero-title { font-size: 27px; }
        .articles-hero-text { font-size: 14px; max-width: 100%; }
        .articles-stats { grid-template-columns: 1fr; gap: 12px; margin-bottom: 18px; }
        .articles-toolbar { flex-direction: column; align-items: flex-start; }
        .articles-sort-label { width: 100%; }
        .articles-sort-label select { flex: 1; }
        .article-category-tag { font-size: 10.5px; }
    }
    @media (max-width: 600px) {
        .articles-hero-search { flex-direction: column; gap: 2px; padding: 5px; }
        .articles-search-divider { display: none; }
        .articles-search-field { border-bottom: 1px solid #F0F2F6; padding: 0 10px; flex: none; }
        .articles-hero-search button { height: 46px; margin-top: 4px; }
        .articles-hero-visual { display: none; }
        .articles-hero-features { grid-template-columns: 1fr; gap: 10px; }
        .articles-hero-feature-item { padding: 14px 16px; }
        .articles-filter-apply { height: 46px; }
        .articles-category-list { max-height: 240px; }
        .articles-category-list a { padding: 11px 10px; }
        .student-article-card { padding: 15px; }
        .student-article-card:hover { transform: none; }
        .article-card-inner { gap: 11px; }
        .article-thumb, .article-thumb-fallback { width: 48px; height: 48px; border-radius: 11px; }
        .article-title { font-size: 14px; }
        .article-card-top { flex-direction: column; gap: 4px; }
        .article-meta-right { text-align: left; display: flex; align-items: center; gap: 12px; order: -1; }
        .article-views { justify-content: flex-start; font-size: 12px; }
        .article-posted-time { margin: 0; }
        .article-actions-row { flex-wrap: wrap; gap: 14px; }
        .article-action-btn { min-height: 36px; font-size: 13px; }
        .article-actions-row .view-article-btn { margin-left: 0; width: 100%; min-height: 44px; font-size: 13px; }
        .comment-form { flex-wrap: wrap; }
        .comment-form > div { flex: 1 1 100% !important; }
        .comment-form button[type="submit"] { width: 100%; height: 44px; }
        .emoji-picker { right: auto !important; left: 0; width: 224px; }
        .trending-card, .promo-card { padding: 18px; }
        .student-article-modal { padding: 12px; padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px)); }
        .article-modal-box { max-height: 92vh; max-height: 92dvh; padding: 0 17px 21px; border-radius: 14px; }
        .article-modal-close { width: 40px; height: 40px; top: 12px; right: 12px; }
        .article-modal-header { margin: 0 -17px; padding: 18px 56px 18px 17px; gap: 11px; border-radius: 14px 14px 0 0; }
        .article-modal-avatar { width: 46px; height: 46px; font-size: 17px; }
        .article-modal-header h2 { font-size: 17px; }
        .article-modal-image { height: 170px; margin-top: 16px; }
        .article-modal-info-grid { grid-template-columns: 1fr; }
        .tln-pager a, .tln-pager span { min-width: 36px; height: 36px; }
    }
    @media (max-width: 420px) {
        .articles-hero { padding: 24px 18px; }
        .articles-hero-title { font-size: 24px; }
        .articles-hero-badge { font-size: 11px; }
        .student-articles-page { padding: 14px 8px 28px; }
        .articles-sidebar { padding: 16px; }
    }

    /* iOS: stop auto-zoom on input focus */
    @media (hover: none) and (pointer: coarse), (max-width: 768px) {
        .articles-search-field input, .articles-search-field select, .articles-filter-input, .articles-sort-label select,
        .comment-textarea, .student-articles-page input[type="text"], .student-articles-page input[type="search"],
        .student-articles-page textarea, .student-articles-page select, .student-article-modal textarea { font-size: 16px !important; }
        .articles-search-field input, .articles-search-field select { padding: 13px 0; }
        .articles-filter-input { height: 46px; }
        .articles-sort-label select { padding: 10px 12px; }
    }
</style>

<div class="student-articles-page">

    <div class="articles-page-container">

        {{-- ===================== HERO ===================== --}}

        <section class="articles-hero">

            <div class="articles-hero-grid">

                <div class="articles-hero-left">

                    <div class="articles-hero-badge">
                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/></svg>
                        {{ $categories[0]['count'] ?? 48 }}+ New Articles This Week
                    </div>

                    <h1 class="articles-hero-title">
                        Discover.
                        <span>Learn. Grow.</span>
                    </h1>

                    <p class="articles-hero-text">
                        Explore expert insights, tutorials, career advice &amp; industry trends
                        published by employers &amp; professionals like you.
                    </p>

                    {{-- SEARCH --}}
                    <form action="{{ route('student.articles.index') }}#browse-articles" method="GET" class="articles-hero-search">
                        @if ($sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif

                        <div class="articles-search-field">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles, topics..." autocomplete="off" enterkeyhint="search">
                        </div>

                        <div class="articles-search-divider"></div>

                        <div class="articles-search-field" style="flex:1;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                            @php
                                $activeCatLabel = collect($categories)->firstWhere('slug', $activeCategory)['label'] ?? 'All Categories';
                                if (! $activeCategory) { $activeCatLabel = 'All Categories'; }
                            @endphp
                            <div class="cat-dd" id="catDd">
                                <input type="hidden" name="category" value="{{ $activeCategory }}">
                                <div class="cat-dd-trigger" tabindex="0" role="button" aria-haspopup="listbox" aria-expanded="false">
                                    <span class="cat-dd-label">{{ $activeCatLabel }}</span>
                                    <svg class="cat-dd-caret" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                                </div>
                                <div class="cat-dd-panel" role="listbox">
                                    <div class="cat-dd-option {{ ! $activeCategory ? 'selected' : '' }}" data-value="" role="option">All Categories</div>
                                    @foreach ($categories as $cat)
                                        @if ($cat['slug'])
                                            <div class="cat-dd-option {{ $activeCategory === $cat['slug'] ? 'selected' : '' }}" data-value="{{ $cat['slug'] }}" role="option">{{ $cat['label'] }}</div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <button type="submit">Search Articles</button>
                    </form>

                    {{-- POPULAR --}}
                    <div class="articles-popular">
                        <span>Popular:</span>
                        @foreach (['Career Advice', 'Web Dev', 'AIML', 'Productivity'] as $tag)
                            <a href="{{ route('student.articles.index', ['q' => strip_tags($tag)]) }}#browse-articles">{{ $tag }}</a>
                        @endforeach
                    </div>

                </div>

                {{-- HERO VISUAL --}}
                    <div class="articles-hero-visual">
                        <div class="articles-hero-visual-circle"></div>

                        <div class="articles-hero-visual-card">
                            <div class="articles-hero-card-top">
                                <div class="articles-hero-card-icon">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                                </div>
                                <div class="articles-hero-card-small"></div>
                            </div>
                            <div class="articles-hero-visual-line w-85"></div>
                            <div class="articles-hero-visual-line w-70"></div>
                            <div class="articles-hero-visual-line w-50"></div>
                            <span class="articles-hero-visual-tag"></span>
                        </div>

                        <div class="articles-hero-visual-badge">
                            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8"/></svg>
                        </div>

                        <div class="articles-hero-visual-check">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                    </div>

                {{-- HERO FEATURES --}}
                    <div class="articles-hero-features">

                        <div class="articles-hero-feature-item">
                            <div class="articles-hero-feature-icon icon-blue">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
                            </div>
                            <div>
                                <div class="articles-hero-feature-title">Expert Articles</div>
                                <div class="articles-hero-feature-text">Curated technical guides &amp; tutorials</div>
                            </div>
                        </div>

                        <div class="articles-hero-feature-item">
                            <div class="articles-hero-feature-icon icon-purple">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                            </div>
                            <div>
                                <div class="articles-hero-feature-title">Industry Trends</div>
                                <div class="articles-hero-feature-text">Stay current with what's changing</div>
                            </div>
                        </div>

                        <div class="articles-hero-feature-item">
                            <div class="articles-hero-feature-icon icon-green">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                            </div>
                            <div>
                                <div class="articles-hero-feature-title">Grow Your Career</div>
                                <div class="articles-hero-feature-text">Practical advice you can apply today</div>
                            </div>
                        </div>

                    </div>

            </div>

        </section>

        {{-- ===================== STATS ===================== --}}

        <div class="articles-stats">

            <div class="article-stat-card">
                <div class="article-stat-icon">
                    <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                </div>
                <div>
                    <div class="article-stat-value">{{ method_exists($articles, 'total') ? number_format($articles->total()) : $articles->count() }}</div>
                    <div class="article-stat-label">Available Articles</div>
                </div>
            </div>

            <div class="article-stat-card">
                <div class="article-stat-icon">
                    <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                </div>
                <div>
                    <div class="article-stat-value">{{ count($categories) - 1 }}</div>
                    <div class="article-stat-label">Categories</div>
                </div>
            </div>

            <div class="article-stat-card">
                <div class="article-stat-icon">
                    <svg width="21" height="21" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                </div>
                <div>
                    <div class="article-stat-value">{{ number_format($totalViews) }}</div>
                    <div class="article-stat-label">Total Views</div>
                </div>
            </div>

        </div>

        {{-- ===================== BODY ===================== --}}

        <div class="articles-body-grid">

            {{-- ---------- LEFT: Filters ---------- --}}

            <aside class="articles-sidebar">

                <div class="articles-sidebar-header">
                    <div class="articles-sidebar-title">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                        Filters
                    </div>
                    <a href="{{ route('student.articles.index') }}#browse-articles" class="articles-clear-filters">Clear all</a>
                </div>

                <div class="articles-filter-block">
                    <div class="articles-filter-label">Categories</div>
                    <ul class="articles-category-list">
                        @foreach ($categories as $cat)
                            @php
                                $isActive = $activeCategory === $cat['slug'];
                                $catUrl = route('student.articles.index', array_filter([
                                    'category' => $cat['slug'],
                                    'q'        => request('q'),
                                    'sort'     => $sort !== 'latest' ? $sort : null,
                                ])) . '#browse-articles';
                            @endphp
                            <li>
                                <a href="{{ $catUrl }}" class="{{ $isActive ? 'active' : '' }}">
                                    <span>{{ $cat['label'] }}</span>
                                    <span class="cat-count">{{ $cat['count'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <form action="{{ route('student.articles.index') }}#browse-articles" method="GET">
                    <input type="hidden" name="category" value="{{ $activeCategory }}">
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <div class="articles-filter-block">
                        <div class="articles-filter-label">Sort By</div>
                        <select name="sort" class="articles-filter-input">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="most-viewed" {{ $sort === 'most-viewed' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="most-liked" {{ $sort === 'most-liked' ? 'selected' : '' }}>Most Liked</option>
                        </select>
                    </div>

                    <button type="submit" class="articles-filter-apply">Apply Filters</button>
                </form>

            </aside>

            {{-- ---------- CENTER: Tabs + Article list ---------- --}}

            <main id="browse-articles">

                <div class="articles-section-header">
                    <h2 class="articles-section-heading">Browse Articles</h2>
                </div>

                <div class="articles-toolbar">
                    @php $tabs = ['all' => 'All Articles']; @endphp

                    <div class="articles-tabs">
                        @foreach ($tabs as $key => $label)
                            <a href="{{ route('student.articles.index', array_filter(['tab' => $key, 'category' => $activeCategory])) }}#browse-articles"
                               class="{{ $activeTab === $key ? 'active' : '' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <label class="articles-sort-label">
                        Sort by:
                        <select name="sort" onchange="updateSort(this.value)">
                            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="most-viewed" {{ $sort === 'most-viewed' ? 'selected' : '' }}>Most Viewed</option>
                            <option value="most-liked" {{ $sort === 'most-liked' ? 'selected' : '' }}>Most Liked</option>
                        </select>
                    </label>
                </div>

                <div class="articles-list">
                    @forelse ($articles as $article)
                        @php
                            $isLiked  = in_array($article->id, $likedArticleIds);
                            $comments = $article->comments ?? collect();
                            $authorName = is_string($article->author ?? null)
                                ? $article->author
                                : ($article->author->name ?? 'Unknown Author');
                        @endphp

                        <article class="student-article-card">
                            <div class="article-card-inner">

                                <button type="button" class="article-thumb-btn article-open-btn" data-article-id="{{ $article->id }}">
                                    @if (!empty($article->image))
                                        <img loading="lazy" decoding="async" src="{{ tln_media_url($article->image) }}" alt="{{ $article->title }}" class="article-thumb">
                                    @else
                                        <span class="article-thumb-fallback">
                                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                                        </span>
                                    @endif
                                </button>

                                <div class="article-card-content">

                                    <div class="article-card-top">
                                        <div style="min-width:0;">
                                            <div class="article-title-row">
                                                <button type="button" class="article-open-title-btn article-open-btn" data-article-id="{{ $article->id }}">
                                                    <h3 class="article-title">{{ $article->title }}</h3>
                                                </button>
                                                <span class="article-category-tag">{{ $article->category }}</span>
                                            </div>

                                            <p class="article-author-line">
                                                <strong>{{ $authorName }}</strong>
                                                <span style="margin:0 5px; color:#C7CEDB;">·</span>
                                                {{ $article->read_minutes ?? 5 }} min read
                                            </p>
                                        </div>

                                        <div class="article-meta-right">
                                            <p class="article-views">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                                                <span class="views-count" data-article-id="{{ $article->id }}">{{ number_format($article->views_count ?? 0) }}</span>
                                            </p>
                                            <p class="article-posted-time">
                                                {{ optional($article->published_at)->diffForHumans() ?? 'Draft' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="article-actions-row">
                                        <button
                                            type="button"
                                            class="article-action-btn like-btn {{ $isLiked ? 'liked' : '' }}"
                                            data-article-id="{{ $article->id }}"
                                            data-liked="{{ $isLiked ? '1' : '0' }}"
                                        >
                                            <svg class="like-icon" width="15" height="15" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                                 fill="{{ $isLiked ? 'currentColor' : 'none' }}">
                                                <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                                            </svg>
                                            <span class="like-count">{{ $article->likes_count ?? 0 }}</span>
                                        </button>

                                        <button type="button" class="article-action-btn comment-toggle-btn" data-article-id="{{ $article->id }}">
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 1 1 8.5-8.5z"/><path d="M8 10h8M8 14h5" stroke-linecap="round"/></svg>
                                            <span class="comment-count">{{ $article->comments_count ?? 0 }}</span>
                                        </button>

                                        <button type="button" class="view-article-btn article-open-btn" data-article-id="{{ $article->id }}">
                                            View Details
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                        </button>
                                    </div>

                                </div>
                            </div>

                            {{-- Inline comment panel — hidden until the comment icon is clicked --}}
                            <div id="comments-panel-{{ $article->id }}" class="article-comments-panel" style="display:none;">
                                <form class="comment-form" data-article-id="{{ $article->id }}">
                                    @csrf
                                    <div style="position:relative; flex:1;">
                                        <textarea
                                            name="body" rows="2" required maxlength="1000"
                                            placeholder="Write a comment..."
                                            class="comment-textarea"
                                        ></textarea>
                                        <button type="button" class="emoji-toggle-btn" style="position:absolute; right:8px; bottom:8px; color:#9AA3B2;" aria-label="Add emoji">
                                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8.5 14s1.2 2 3.5 2 3.5-2 3.5-2" stroke-linecap="round"/><path d="M9 9h.01M15 9h.01" stroke-linecap="round"/></svg>
                                        </button>
                                        <div class="emoji-picker" style="display:none; position:absolute; bottom:44px; right:0; z-index:30; background:#fff; border-radius:10px; padding:8px; grid-template-columns:repeat(6,1fr); gap:4px; width:224px;">
                                            @foreach (['😀','😂','😍','😊','👍','🙌','🎉','🔥','😢','😮','❤️','👏','🤔','😎','🙏','💯','😅','🥳'] as $emoji)
                                                <button type="button" class="emoji-option" style="border:0; background:none; font-size:18px; line-height:1; cursor:pointer; border-radius:6px; padding:4px;">{{ $emoji }}</button>
                                            @endforeach
                                        </div>
                                    </div>
                                    <button type="submit">Post</button>
                                </form>

                                <div class="comment-list">
                                    {{-- Newest comment first --}}
                                    @foreach ($comments->sortByDesc('created_at') as $comment)
                                        <div style="display:flex; gap:10px;" data-comment-id="{{ $comment->id }}">
                                            <x-comment-avatar :user="$comment->user" size-class="w-7 h-7 text-xs" />
                                            <div style="min-width:0; flex:1;">
                                                <div style="display:flex; align-items:center; gap:8px;">
                                                    <p style="margin:0; font-size:13px; font-weight:700; color:var(--job-text);">{{ $comment->user->name ?? 'Unknown User' }}</p>
                                                    <p style="margin:0; font-size:11px; color:#9AA3B2;">{{ $comment->created_at->diffForHumans() }}</p>
                                                    @if ((int) $comment->user_id === (int) auth()->id())
                                                        <button type="button" class="comment-delete-btn"
                                                                data-article-id="{{ $article->id }}" data-comment-id="{{ $comment->id }}">
                                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg>
                                                            
                                                        </button>
                                                    @endif
                                                </div>
                                                <p style="margin:3px 0 0; font-size:13px; color:var(--job-muted); line-height:1.6; word-break:break-word;">{{ $comment->body }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if ($comments->isEmpty())
                                        <p class="no-comments-msg">No comments yet — be the first to share your thoughts.</p>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-articles">
                            <div class="empty-articles-icon">
                                <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                            </div>
                            <h3>No articles found</h3>
                            <p>Try a different search or filter.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination (inline, small blue boxes) --}}
                @if (isset($articles) && method_exists($articles, 'lastPage') && $articles->lastPage() > 1)
                    @php
                        $pager   = $articles->withQueryString();
                        $current = $pager->currentPage();
                        $last    = $pager->lastPage();
                        $pageUrl = fn ($n) => $pager->url($n) . '#browse-articles';

                        // window of pages: 1 … (current-1) current (current+1) … last
                        $pages = collect([1, $last])
                            ->merge(range(max(1, $current - 1), min($last, $current + 1)))
                            ->unique()->sort()->values();
                    @endphp

                    <div class="student-pagination">
                        <ul class="tln-pager" role="navigation" aria-label="Pagination">
                            {{-- Prev --}}
                            @if ($current > 1)
                                <li><a href="{{ $pageUrl($current - 1) }}" rel="prev" aria-label="Previous page">&lsaquo;</a></li>
                            @else
                                <li class="is-disabled"><span aria-hidden="true">&lsaquo;</span></li>
                            @endif

                            {{-- Numbers --}}
                            @foreach ($pages as $i => $n)
                                @if ($i > 0 && $n - $pages[$i - 1] > 1)
                                    <li class="is-dots"><span>&hellip;</span></li>
                                @endif

                                @if ($n === $current)
                                    <li class="is-active"><span aria-current="page">{{ $n }}</span></li>
                                @else
                                    <li><a href="{{ $pageUrl($n) }}" aria-label="Page {{ $n }}">{{ $n }}</a></li>
                                @endif
                            @endforeach

                            {{-- Next --}}
                            @if ($current < $last)
                                <li><a href="{{ $pageUrl($current + 1) }}" rel="next" aria-label="Next page">&rsaquo;</a></li>
                            @else
                                <li class="is-disabled"><span aria-hidden="true">&rsaquo;</span></li>
                            @endif
                        </ul>
                    </div>
                @endif

            </main>

            {{-- ---------- RIGHT: Trending + Promo ---------- --}}

            <aside class="articles-aside">

                <div class="trending-card">
                    <div class="trending-card-header">
                        <h3>Trending Articles</h3>
                        <a href="{{ route('student.articles.index', ['tab' => 'trending']) }}#browse-articles">View All</a>
                    </div>
                    <ul class="trending-list">
                        @foreach ($trendingArticles->take(4) as $t)
                            <li>
                                <button type="button" class="trending-item-btn article-open-btn" data-article-id="{{ $t->id }}">
                                    @if (!empty($t->image))
                                        <img loading="lazy" decoding="async" src="{{ tln_media_url($t->image) }}" alt="{{ $t->title }}" class="trending-thumb">
                                    @else
                                        <span class="trending-thumb"></span>
                                    @endif
                                    <div style="min-width:0;">
                                        <p class="trending-title">{{ $t->title }}</p>
                                        <p class="trending-read-time">{{ $t->read_minutes ?? 5 }} min read</p>
                                    </div>
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="promo-card">
                    <h3>Explore the Latest Tech Insights</h3>
                    <p>
                        Discover expert-written articles on software development, AI, cybersecurity,
                        cloud computing, data science, DevOps, mobile development, UI/UX, and many
                        more IT topics. Stay informed with practical guides, industry trends, and
                        best practices to grow your technical knowledge and career.
                    </p>
                    <div class="promo-feature-list">
                        <div><span>📘</span><span>Expert Technical Articles</span></div>
                        <div><span>💡</span><span>Programming Tips &amp; Tutorials</span></div>
                        <div><span>🚀</span><span>Latest Technology Trends</span></div>
                        <div><span>🎯</span><span>Career Growth &amp; Best Practices</span></div>
                    </div>
                </div>

            </aside>

        </div>

    </div>

</div>

{{-- ============ ARTICLE DETAIL MODAL ============ --}}
<div id="article-modal-overlay" class="student-article-modal">
    <div class="article-modal-box">

        <button id="modal-close-btn" type="button" class="article-modal-close" aria-label="Close">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>

        <div id="modal-loading" class="article-modal-loading">
            Loading article...
        </div>

        <div id="modal-content" style="display:none;">

            <div class="article-modal-header">
                <div id="modal-author-initial" class="article-modal-avatar"></div>
                <div style="min-width:0;">
                    <h2 id="modal-title"></h2>
                    <span id="modal-category" class="article-modal-category"></span>
                </div>
            </div>

            <img id="modal-image" alt="" class="article-modal-image" style="display:none;">

            <div class="article-modal-info-grid">
                <div class="article-info-box">
                    <span class="lbl">Author</span>
                    <strong id="modal-author-name"></strong>
                </div>

                <div class="article-info-box">
                    <span class="lbl">Published</span>
                    <strong id="modal-date"></strong>
                </div>

                <div class="article-info-box">
                    <span class="lbl">Read Time</span>
                    <strong id="modal-read-minutes"></strong>
                </div>

                <div class="article-info-box">
                    <span class="lbl">Views</span>
                    <strong id="modal-views-count"></strong>
                </div>

                <div class="article-info-box">
                    <span class="lbl">Likes</span>
                    <button type="button" id="modal-like-btn" class="like-btn" data-article-id="" style="color:#9AA3B2;">
                        <svg class="like-icon" width="16" height="16" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none">
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                        </svg>
                        <span class="like-count" id="modal-like-count"></span>
                    </button>
                </div>

                <div class="article-info-box">
                    <span class="lbl">Comments</span>
                    <strong style="display:flex; align-items:center; gap:6px;">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-8.5 8.5 8.5 8.5 0 1 1 8.5-8.5z"/><path d="M8 10h8M8 14h5" stroke-linecap="round"/></svg>
                        <span id="modal-comments-count"></span>
                    </strong>
                </div>
            </div>

            <div class="article-modal-section">
                <div id="modal-body" class="article-modal-body-text"></div>
            </div>

            <div class="article-modal-section">
                <h4>Comments</h4>

                <form class="comment-form" id="modal-comment-form" data-article-id="">
                    @csrf
                    <div style="position:relative; flex:1;">
                        <textarea
                            name="body" rows="2" required maxlength="1000"
                            placeholder="Write a comment..."
                            class="comment-textarea"
                        ></textarea>
                        <button type="button" class="emoji-toggle-btn" style="position:absolute; right:8px; bottom:8px; color:#9AA3B2;" aria-label="Add emoji">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8.5 14s1.2 2 3.5 2 3.5-2 3.5-2" stroke-linecap="round"/><path d="M9 9h.01M15 9h.01" stroke-linecap="round"/></svg>
                        </button>
                        <div class="emoji-picker" style="display:none; position:absolute; bottom:44px; right:0; z-index:30; background:#fff; border-radius:10px; padding:8px; grid-template-columns:repeat(6,1fr); gap:4px; width:224px;">
                            @foreach (['😀','😂','😍','😊','👍','🙌','🎉','🔥','😢','😮','❤️','👏','🤔','😎','🙏','💯','😅','🥳'] as $emoji)
                                <button type="button" class="emoji-option" style="border:0; background:none; font-size:18px; line-height:1; cursor:pointer; border-radius:6px; padding:4px;">{{ $emoji }}</button>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit">Post</button>
                </form>

                <div class="comment-list" id="modal-comment-list"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ------------------------------------------------------------
       BASE URL — built by Laravel so it works in sub-folder installs
       (e.g. http://localhost/myapp/public/student/articles)
    ------------------------------------------------------------ */
    const ARTICLES_BASE = @json(route('student.articles.index')).split('?')[0].split('#')[0].replace(/\/+$/, '');

    /* ------------------------------------------------------------
       CSRF — meta tag first, hidden @csrf input as fallback
    ------------------------------------------------------------ */
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfInput = document.querySelector('input[name="_token"]');
    const csrfToken = (csrfMeta && csrfMeta.getAttribute('content')) || (csrfInput && csrfInput.value) || null;

    function baseHeaders() {
        const h = {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        };
        if (csrfToken) h['X-CSRF-TOKEN'] = csrfToken;
        return h;
    }

    /* Builds one comment row. `c.can_delete` controls the Delete button. */
    function buildCommentEl(c, articleId) {
        const el = document.createElement('div');
        el.style.display = 'flex';
        el.style.gap = '10px';
        el.dataset.commentId = c.id;

        const avatar = document.createElement('span');
        avatar.style.cssText = 'width:28px;height:28px;border-radius:50%;background:#EAF1FF;color:#3376F2;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0;';
        if (c.profile_image) {
            avatar.innerHTML = '';
            const avImg = document.createElement('img');
            avImg.src = c.profile_image;
            avImg.alt = c.user_name || 'Member';
            avImg.style.cssText = 'width:100%;height:100%;object-fit:cover;border-radius:9999px;';
            avImg.onerror = function () { avatar.textContent = (c.user_name || 'U').charAt(0).toUpperCase(); };
            avatar.appendChild(avImg);
        } else {
            avatar.textContent = (c.user_name || 'U').charAt(0).toUpperCase();
        }

        const wrap = document.createElement('div');
        wrap.style.cssText = 'min-width:0;flex:1;';
        wrap.innerHTML = `
            <div style="display:flex;align-items:center;gap:8px;">
                <p style="margin:0;font-size:13px;font-weight:700;color:#172033;"></p>
                <p style="margin:0;font-size:11px;color:#9AA3B2;"></p>
            </div>
            <p style="margin:3px 0 0;font-size:13px;color:#6B7280;line-height:1.6;word-break:break-word;"></p>
        `;
        const ps = wrap.querySelectorAll('p');
        ps[0].textContent = c.user_name || 'Unknown User';
        ps[1].textContent = c.created_at || '';
        ps[2].textContent = c.body || '';

        if (c.can_delete) {
            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'comment-delete-btn';
            del.dataset.articleId = articleId;
            del.dataset.commentId = c.id;
            del.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/></svg> Delete';
            wrap.firstElementChild.appendChild(del);
        }

        el.appendChild(avatar);
        el.appendChild(wrap);
        return el;
    }

    /* ---------- SORT BY ---------- */
    window.updateSort = function (value) {
        const url = new URL(window.location.href);
        url.searchParams.set('sort', value);
        url.hash = 'browse-articles';
        window.location.href = url.toString();
    };

    function scrollToBrowseArticles() {
        // scroll to the results after a search / filter / sort / page change
        const p = new URLSearchParams(window.location.search);
        const filtered = ['q', 'category', 'sort', 'tab', 'page'].some(k => p.has(k));
        if (window.location.hash === '#browse-articles' || (filtered && !p.has('article'))) {
            const target = document.getElementById('browse-articles');
            if (target) target.scrollIntoView({ block: 'start' });
        }
    }
    if (document.readyState === 'complete') {
        setTimeout(scrollToBrowseArticles, 150);
    } else {
        window.addEventListener('load', function () { setTimeout(scrollToBrowseArticles, 150); });
    }

    /* ---------- ARTICLE MODAL ---------- */
    const overlay   = document.getElementById('article-modal-overlay');
    const loadingEl = document.getElementById('modal-loading');
    const contentEl = document.getElementById('modal-content');

    async function openArticleModal(articleId) {
        overlay.classList.add('active');
        loadingEl.style.display = 'block';
        loadingEl.textContent = 'Loading article...';
        contentEl.style.display = 'none';
        document.body.style.overflow = 'hidden';

        try {
            const response = await fetch(ARTICLES_BASE + '/' + articleId, {
                method: 'GET',
                headers: baseHeaders(),
                credentials: 'same-origin',
            });

            if (!response.ok) throw new Error('Failed to load article (' + response.status + ')');

            const a = await response.json();

            document.getElementById('modal-category').textContent = a.category ?? '';
            document.getElementById('modal-title').textContent = a.title ?? '';
            document.getElementById('modal-author-initial').textContent = (a.author_name || 'U').charAt(0).toUpperCase();
            document.getElementById('modal-author-name').textContent = a.author_name ?? '';
            document.getElementById('modal-date').textContent = a.published_at ?? '';
            document.getElementById('modal-read-minutes').textContent = (a.read_minutes ?? 5) + ' min read';
            document.getElementById('modal-views-count').textContent = a.views_count ?? 0;

            // update the view count on the card(s) right away, no page refresh needed
            document.querySelectorAll('.views-count[data-article-id="' + a.id + '"]')
                .forEach(el => el.textContent = Number(a.views_count ?? 0).toLocaleString());
            document.getElementById('modal-body').textContent = a.body ?? '';

            const img = document.getElementById('modal-image');
            if (a.image) {
                img.onerror = function () { img.style.display = 'none'; };
                img.onload  = function () { img.style.display = 'block'; };
                img.src = a.image;
                img.style.display = 'block';
            } else {
                img.removeAttribute('src');
                img.style.display = 'none';
            }

            const likeBtn = document.getElementById('modal-like-btn');
            likeBtn.dataset.articleId = a.id;
            document.getElementById('modal-like-count').textContent = a.likes_count ?? 0;
            if (a.liked) {
                likeBtn.classList.add('liked');
                likeBtn.style.color = '#EF4444';
                likeBtn.querySelector('.like-icon').setAttribute('fill', 'currentColor');
            } else {
                likeBtn.classList.remove('liked');
                likeBtn.style.color = '#9AA3B2';
                likeBtn.querySelector('.like-icon').setAttribute('fill', 'none');
            }

            document.getElementById('modal-comments-count').textContent = a.comments_count ?? 0;
            const commentForm = document.getElementById('modal-comment-form');
            commentForm.dataset.articleId = a.id;
            commentForm.querySelector('textarea').value = '';

            const list = document.getElementById('modal-comment-list');
            list.innerHTML = '';
            if (a.comments && a.comments.length) {
                a.comments.forEach(c => list.appendChild(buildCommentEl(c, a.id)));
            } else {
                const p = document.createElement('p');
                p.className = 'no-comments-msg';
                p.textContent = 'No comments yet — be the first to share your thoughts.';
                list.appendChild(p);
            }

            // keep the card's counters in sync with the fresh numbers
            document.querySelectorAll('.like-btn[data-article-id="' + a.id + '"] .like-count')
                .forEach(el => el.textContent = a.likes_count ?? 0);

            loadingEl.style.display = 'none';
            contentEl.style.display = 'block';
        } catch (err) {
            console.error('Failed to open article:', err);
            loadingEl.textContent = 'Could not load this article. Please try again.';
        }
    }

    function closeArticleModal() {
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.article-open-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openArticleModal(btn.dataset.articleId);
        });
    });

    document.getElementById('modal-close-btn').addEventListener('click', closeArticleModal);
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) closeArticleModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && overlay.classList.contains('active')) closeArticleModal();
    });

    /* ---------- LIKE BUTTONS ---------- */
    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.like-btn');
        if (!btn) return;

        const articleId = btn.dataset.articleId;
        if (!articleId) return;
        if (btn.dataset.loading === '1') return;

        btn.dataset.loading = '1';

        try {
            const response = await fetch(ARTICLES_BASE + '/' + articleId + '/like', {
                method: 'POST',
                headers: baseHeaders(),
                credentials: 'same-origin',
            });

            if (response.status === 401 || response.status === 419) {
                alert('Your session has expired. Please refresh the page and log in again.');
                return;
            }
            if (!response.ok) throw new Error('Request failed (' + response.status + ')');

            const data = await response.json();

            document.querySelectorAll('.like-btn[data-article-id="' + articleId + '"]').forEach(function (b) {
                const i = b.querySelector('.like-icon');
                const c = b.querySelector('.like-count');
                if (c) c.textContent = data.likes_count;
                b.dataset.liked = data.liked ? '1' : '0';
                if (data.liked) {
                    b.classList.add('liked');
                    b.style.color = '#EF4444';
                    if (i) i.setAttribute('fill', 'currentColor');
                } else {
                    b.classList.remove('liked');
                    b.style.color = '#9AA3B2';
                    if (i) i.setAttribute('fill', 'none');
                }
            });
        } catch (err) {
            console.error('Failed to toggle like:', err);
            alert('Could not update like. Check the browser console for details.');
        } finally {
            btn.dataset.loading = '0';
        }
    });

    /* ---------- COMMENT TOGGLE (cards only) ---------- */
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.comment-toggle-btn');
        if (!btn) return;
        const panel = document.getElementById('comments-panel-' + btn.dataset.articleId);
        if (panel) panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
    });

    /* ---------- COMMENT SUBMIT ---------- */
    document.addEventListener('submit', async function (e) {
        const form = e.target.closest('.comment-form');
        if (!form) return;
        e.preventDefault();

        const articleId = form.dataset.articleId;
        const textarea  = form.querySelector('textarea[name="body"]');
        const submitBtn = form.querySelector('button[type="submit"]');
        const body      = textarea.value.trim();
        if (!body || !articleId) return;

        submitBtn.disabled = true;

        try {
            const formData = new FormData();
            formData.append('body', body);

            const response = await fetch(ARTICLES_BASE + '/' + articleId + '/comments', {
                method: 'POST',
                headers: baseHeaders(),
                credentials: 'same-origin',
                body: formData,
            });

            if (response.status === 419) {
                alert('Session expired (CSRF token mismatch). Please refresh the page and try again.');
                return;
            }
            if (response.status === 422) {
                const errorData = await response.json();
                alert('Could not post comment: ' + Object.values(errorData.errors || {}).flat().join(' '));
                return;
            }
            if (!response.ok) {
                alert('Could not post comment (server returned ' + response.status + ').');
                console.error('Comment post failed:', response.status, await response.text());
                return;
            }

            const data = await response.json();

            const isModalForm = form.id === 'modal-comment-form';
            const list = isModalForm
                ? document.getElementById('modal-comment-list')
                : document.getElementById('comments-panel-' + articleId).querySelector('.comment-list');

            const emptyMsg = list.querySelector('.no-comments-msg');
            if (emptyMsg) emptyMsg.remove();

            // newest comment goes to the top
            list.prepend(buildCommentEl({
                id: data.id,
                user_name: data.user_name,
                created_at: data.created_at,
                body: data.body,
                can_delete: true, // you just wrote it
            }, articleId));

            const cardCountEl = document.querySelector('.comment-toggle-btn[data-article-id="' + articleId + '"] .comment-count');
            if (cardCountEl) cardCountEl.textContent = data.comments_count;
            const modalCountEl = document.getElementById('modal-comments-count');
            if (isModalForm && modalCountEl) modalCountEl.textContent = data.comments_count;

            textarea.value = '';
        } catch (err) {
            console.error('Failed to post comment:', err);
            alert('Something went wrong posting your comment — check the browser console for details.');
        } finally {
            submitBtn.disabled = false;
        }
    });

    /* ---------- DELETE COMMENT ---------- */
    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.comment-delete-btn');
        if (!btn) return;
        if (btn.dataset.loading === '1') return;
        if (!confirm('Delete this comment?')) return;

        const articleId = btn.dataset.articleId;
        const commentId = btn.dataset.commentId;
        btn.dataset.loading = '1';

        try {
            const response = await fetch(ARTICLES_BASE + '/' + articleId + '/comments/' + commentId, {
                method: 'DELETE',
                headers: baseHeaders(),
                credentials: 'same-origin',
            });

            if (response.status === 403) { alert('You can only delete your own comments.'); return; }
            if (response.status === 419) { alert('Session expired. Please refresh the page and try again.'); return; }
            if (!response.ok) throw new Error('Request failed (' + response.status + ')');

            const data = await response.json();

            // remove from both the card panel and the modal
            const lists = new Set();
            document.querySelectorAll('[data-comment-id="' + commentId + '"]').forEach(function (el) {
                const list = el.closest('.comment-list');
                if (list) lists.add(list);
                el.remove();
            });

            lists.forEach(function (list) {
                if (!list.querySelector('[data-comment-id]') && !list.querySelector('.no-comments-msg')) {
                    const p = document.createElement('p');
                    p.className = 'no-comments-msg';
                    p.textContent = 'No comments yet — be the first to share your thoughts.';
                    list.appendChild(p);
                }
            });

            // update counters
            const cardCount = document.querySelector('.comment-toggle-btn[data-article-id="' + articleId + '"] .comment-count');
            if (cardCount) cardCount.textContent = data.comments_count;
            const modalForm = document.getElementById('modal-comment-form');
            if (modalForm && modalForm.dataset.articleId == articleId) {
                document.getElementById('modal-comments-count').textContent = data.comments_count;
            }
        } catch (err) {
            console.error('Failed to delete comment:', err);
            alert('Could not delete the comment. Check the browser console for details.');
        } finally {
            btn.dataset.loading = '0';
        }
    });

    /* ---------- EMOJI PICKER ---------- */
    document.addEventListener('click', function (e) {
        const toggleBtn = e.target.closest('.emoji-toggle-btn');
        if (toggleBtn) {
            const picker = toggleBtn.parentElement.querySelector('.emoji-picker');
            document.querySelectorAll('.emoji-picker').forEach(function (p) {
                if (p !== picker) p.style.display = 'none';
            });
            if (picker) picker.style.display = (picker.style.display === 'grid') ? 'none' : 'grid';
            return;
        }

        const emojiOption = e.target.closest('.emoji-option');
        if (emojiOption) {
            const picker = emojiOption.closest('.emoji-picker');
            const textarea = picker.parentElement.querySelector('.comment-textarea');
            if (textarea) {
                const start = textarea.selectionStart ?? textarea.value.length;
                const end = textarea.selectionEnd ?? textarea.value.length;
                const emoji = emojiOption.textContent;
                textarea.value = textarea.value.slice(0, start) + emoji + textarea.value.slice(end);
                const newPos = start + emoji.length;
                textarea.focus();
                textarea.setSelectionRange(newPos, newPos);
            }
            picker.style.display = 'none';
            return;
        }

        if (!e.target.closest('.emoji-picker')) {
            document.querySelectorAll('.emoji-picker').forEach(function (p) { p.style.display = 'none'; });
        }
    });

    /* ---------- CATEGORY DROPDOWN ---------- */
    (function () {
        const dd = document.getElementById('catDd');
        if (!dd) return;
        const trigger = dd.querySelector('.cat-dd-trigger');
        const panel   = dd.querySelector('.cat-dd-panel');
        const label   = dd.querySelector('.cat-dd-label');
        const input   = dd.querySelector('input[type="hidden"]');
        const field   = dd.closest('.articles-search-field');

        function place() {
            const r = field.getBoundingClientRect();
            const width = Math.max(r.width, 260);
            const left  = Math.max(12, Math.min(r.left, window.innerWidth - width - 12));
            const top   = r.bottom + 8;
            panel.style.width     = width + 'px';
            panel.style.left      = left + 'px';
            panel.style.top       = top + 'px';
            panel.style.maxHeight = Math.max(160, Math.min(320, window.innerHeight - top - 12)) + 'px';
        }
        function openDd()  { place(); dd.classList.add('open');  trigger.setAttribute('aria-expanded', 'true');
            const sel = panel.querySelector('.selected'); if (sel) sel.scrollIntoView({ block: 'nearest' }); }
        function closeDd() { dd.classList.remove('open'); trigger.setAttribute('aria-expanded', 'false'); }

        trigger.addEventListener('click', function () { dd.classList.contains('open') ? closeDd() : openDd(); });
        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); dd.classList.contains('open') ? closeDd() : openDd(); }
        });

        panel.addEventListener('click', function (e) {
            const opt = e.target.closest('.cat-dd-option');
            if (!opt) return;
            panel.querySelectorAll('.cat-dd-option').forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            input.value = opt.dataset.value;
            label.textContent = opt.textContent.trim();
            closeDd();
        });

        document.addEventListener('click', function (e) { if (!dd.contains(e.target)) closeDd(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeDd(); });
        window.addEventListener('resize', closeDd);
        window.addEventListener('scroll', function (e) { if (!panel.contains(e.target)) closeDd(); }, true);
    })();

    /* ---------- AUTO-OPEN MODAL if ?article=ID is present ---------- */
    const params = new URLSearchParams(window.location.search);
    const openId = params.get('article');
    if (openId) openArticleModal(openId);
});
</script>
@endsection