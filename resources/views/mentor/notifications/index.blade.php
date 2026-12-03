@extends('layouts.app')

@section('title', 'Mentor Notifications')

@section('content')
@php
    $mentorCategoryIcons = [
        'mentorship'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'sessions'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'resume'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
        'trainings'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'webinars'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2" ry="2"/></svg>',
        'mock_interviews' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>',
        'articles'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/></svg>',
        'workshops'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
        'events'          => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
    ];

    $categoryThemes = [
        'mentorship'      => ['bg' => '#eef2ff', 'color' => '#4f46e5', 'badge_bg' => '#e0e7ff', 'badge_color' => '#3730a3'],
        'sessions'        => ['bg' => '#e0f2fe', 'color' => '#0284c7', 'badge_bg' => '#e0f2fe', 'badge_color' => '#0369a1'],
        'resume'          => ['bg' => '#fef3c7', 'color' => '#d97706', 'badge_bg' => '#fef3c7', 'badge_color' => '#b45309'],
        'trainings'       => ['bg' => '#f0fdf4', 'color' => '#16a34a', 'badge_bg' => '#dcfce7', 'badge_color' => '#15803d'],
        'webinars'        => ['bg' => '#f5f3ff', 'color' => '#7c3aed', 'badge_bg' => '#ede9fe', 'badge_color' => '#6d28d9'],
        'mock_interviews' => ['bg' => '#fff1f2', 'color' => '#e11d48', 'badge_bg' => '#ffe4e6', 'badge_color' => '#be123c'],
        'articles'        => ['bg' => '#ecfeff', 'color' => '#0891b2', 'badge_bg' => '#cffafe', 'badge_color' => '#0e7490'],
        'workshops'       => ['bg' => '#fae8ff', 'color' => '#c026d3', 'badge_bg' => '#f5d0fe', 'badge_color' => '#a21caf'],
        'events'          => ['bg' => '#eff6ff', 'color' => '#2563eb', 'badge_bg' => '#dbeafe', 'badge_color' => '#1d4ed8'],
    ];

    $iconForCategory = function ($cat) use ($mentorCategoryIcons) {
        $key = strtolower((string) $cat);
        return $mentorCategoryIcons[$key]
            ?? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>';
    };

    $themeForCategory = function ($cat) use ($categoryThemes) {
        $key = strtolower((string) $cat);
        return $categoryThemes[$key] ?? ['bg' => '#eff6ff', 'color' => '#2563eb', 'badge_bg' => '#dbeafe', 'badge_color' => '#1d4ed8'];
    };
@endphp

<style>
    .mentor-notifications {
        --mn-primary: #2563eb;
        --mn-primary-hover: #1d4ed8;
        --mn-primary-light: #eff6ff;
        --mn-primary-border: #bfdbfe;
        --mn-dark: #0f172a;
        --mn-body: #334155;
        --mn-muted: #64748b;
        --mn-subtle: #94a3b8;
        --mn-border: #e2e8f0;
        --mn-border-light: #f1f5f9;
        --mn-card-bg: #ffffff;
        --mn-bg: #f8fafc;
        max-width: 1060px;
        margin: 0 auto;
        padding: 36px 20px 60px;
        color: var(--mn-dark);
        font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .mentor-notifications * {
        box-sizing: border-box;
    }

    /* ==========================================
       CENTERED HERO HEADER
    ========================================== */
    .mn-header-centered {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        margin-bottom: 34px;
        width: 100%;
    }

    .mn-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        margin-bottom: 14px;
        border-radius: 999px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        color: var(--mn-primary);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.08);
    }

    .mn-badge-pill svg {
        color: var(--mn-primary);
    }

    .mn-header-centered h1 {
        margin: 0 0 10px;
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--mn-dark);
        line-height: 1.15;
    }

    .mn-header-centered p {
        margin: 0 0 18px;
        color: var(--mn-muted);
        font-size: 15px;
        max-width: 580px;
        line-height: 1.6;
    }

    .mn-header-actions {
        display: flex;
        justify-content: center;
    }

    .mn-btn-read-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 22px;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28);
        transition: all .2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .mn-btn-read-all:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(37, 99, 235, 0.36);
    }

    /* ALERTS */
    .mn-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 20px;
        margin-bottom: 26px;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13.5px;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(22, 101, 52, 0.05);
    }

    /* ==========================================
       SUMMARY STAT CARDS
    ========================================== */
    .mn-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 30px;
    }

    .mn-summary-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 22px;
        border: 1px solid var(--mn-border);
        border-radius: 18px;
        background: var(--mn-card-bg);
        box-shadow: 0 4px 18px -2px rgba(15, 23, 42, 0.04);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
    }

    .mn-summary-card:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
        box-shadow: 0 10px 24px -4px rgba(15, 23, 42, 0.08);
    }

    .mn-summary-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        flex-shrink: 0;
        border-radius: 14px;
        transition: transform .2s ease;
    }

    .mn-summary-card:hover .mn-summary-icon {
        transform: scale(1.05);
    }

    .mn-summary-icon.blue {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
    }

    .mn-summary-icon.orange {
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #ffedd5;
    }

    .mn-summary-icon.green {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #dcfce7;
    }

    .mn-summary-content {
        flex: 1;
        min-width: 0;
    }

    .mn-summary-label {
        margin-bottom: 4px;
        color: var(--mn-muted);
        font-size: 12.5px;
        font-weight: 650;
        letter-spacing: -0.01em;
    }

    .mn-summary-value {
        font-size: 26px;
        font-weight: 800;
        line-height: 1.1;
        color: var(--mn-dark);
        letter-spacing: -0.03em;
    }

    /* ==========================================
       MAIN NOTIFICATIONS PANEL
    ========================================== */
    .mn-panel {
        overflow: hidden;
        border: 1px solid var(--mn-border);
        border-radius: 22px;
        background: var(--mn-card-bg);
        box-shadow: 0 4px 24px -2px rgba(15, 23, 42, 0.05);
    }

    .mn-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 22px 26px 18px;
        border-bottom: 1px solid var(--mn-border-light);
    }

    .mn-panel-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mn-panel-title-wrap h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--mn-dark);
    }

    .mn-total-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
    }

    /* STATUS FILTER SEGMENTED CONTROLLER */
    .mn-status-tabs {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        border-radius: 12px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
    }

    .mn-status-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 9px;
        color: #64748b;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all .15s ease;
        line-height: 1.2;
    }

    .mn-status-tab:hover {
        color: var(--mn-dark);
    }

    .mn-status-tab.active {
        color: #2563eb;
        background: #ffffff;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .mn-status-tab .badge-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: 999px;
        background: #ef4444;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1;
    }

    /* CATEGORY CHIPS STRIP */
    .mn-category-strip {
        padding: 16px 26px;
        background: #fafcff;
        border-bottom: 1px solid var(--mn-border);
    }

    .mn-category-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .mn-category {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        color: #475569;
        font-size: 12.5px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        transition: all .15s ease;
    }

    .mn-category:hover {
        color: #2563eb;
        border-color: #bfdbfe;
        background: #f8faff;
        transform: translateY(-1px);
    }

    .mn-category.active {
        color: #ffffff;
        background: #2563eb;
        border-color: #2563eb;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.28);
    }

    .mn-category.active svg {
        color: #ffffff;
    }

    /* ==========================================
       NOTIFICATION LIST & ITEMS
    ========================================== */
    .mn-list {
        padding: 8px 16px;
    }

    .mn-item {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 18px 16px;
        margin: 6px 0;
        border-radius: 14px;
        border: 1px solid transparent;
        background: #ffffff;
        transition: all .18s ease;
    }

    .mn-item:hover {
        background: #f8fafc;
        border-color: #e2e8f0;
    }

    /* UNREAD HIGHLIGHT */
    .mn-item.unread {
        background: #f8fbff;
        border-color: #dbeafe;
        border-left: 4px solid #2563eb;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.04);
    }

    .mn-item.unread:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
        border-left-color: #1d4ed8;
    }

    .mn-item-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 13px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05);
        transition: transform .18s ease;
    }

    .mn-item:hover .mn-item-avatar {
        transform: scale(1.05);
    }

    .mn-item-avatar.read {
        background: #f1f5f9 !important;
        color: #94a3b8 !important;
        box-shadow: none;
    }

    .mn-item-main {
        flex: 1;
        min-width: 0;
    }

    .mn-item-header {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 5px;
    }

    .mn-item-title {
        color: var(--mn-dark);
        font-size: 14.5px;
        font-weight: 750;
        line-height: 1.4;
        text-decoration: none;
        overflow-wrap: anywhere;
        transition: color .15s ease;
    }

    .mn-item-title:hover {
        color: #2563eb;
    }

    .mn-category-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        line-height: 1.2;
    }

    .mn-new-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 6px;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        line-height: 1.2;
    }

    .mn-new-pill::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #2563eb;
    }

    .mn-message-body {
        margin: 0 0 8px;
        color: var(--mn-body);
        font-size: 13.5px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .mn-meta-footer {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--mn-subtle);
        font-size: 12px;
        font-weight: 600;
    }

    .mn-time-ago {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .mn-item-action {
        flex-shrink: 0;
        align-self: center;
    }

    .mn-btn-mark-read {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        background: #ffffff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all .15s ease;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.06);
    }

    .mn-btn-mark-read:hover {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
    }

    /* ==========================================
       EMPTY STATE
    ========================================== */
    .mn-empty-state {
        padding: 64px 24px;
        text-align: center;
    }

    .mn-empty-icon-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 18px;
        border-radius: 22px;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
    }

    .mn-empty-state h3 {
        margin: 0 0 8px;
        color: var(--mn-dark);
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .mn-empty-state p {
        max-width: 460px;
        margin: 0 auto;
        color: var(--mn-muted);
        font-size: 14px;
        line-height: 1.65;
    }

    .mn-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 24px;
        border-top: 1px solid var(--mn-border-light);
        background: #ffffff;
    }

    /* ==========================================
       RESPONSIVE ADAPTATION
    ========================================== */
    @media (max-width: 768px) {
        .mentor-notifications {
            padding: 24px 14px 44px;
        }

        .mn-header-centered h1 {
            font-size: 27px;
        }

        .mn-btn-read-all {
            width: 100%;
            justify-content: center;
        }

        .mn-summary {
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .mn-summary-card {
            padding: 16px 18px;
        }

        .mn-panel-header {
            padding: 18px 18px 14px;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }

        .mn-status-tabs {
            width: 100%;
            justify-content: center;
        }

        .mn-status-tab {
            flex: 1;
            justify-content: center;
            text-align: center;
        }

        .mn-category-strip {
            padding: 12px 16px;
        }

        .mn-item {
            gap: 12px;
            padding: 14px 12px;
            flex-direction: column;
        }

        .mn-item-avatar {
            width: 38px;
            height: 38px;
        }

        .mn-item-action {
            align-self: flex-start;
            margin-top: 6px;
        }
    }
</style>

<div class="mentor-notifications">

    {{-- Page Header (Centered) --}}
    <header class="mn-header-centered">
        <div class="mn-badge-pill">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            <span>Mentor Notification Hub</span>
        </div>

        <h1>Notifications</h1>

        <p>Stay on top of mock interviews, sessions, course updates, and community alerts.</p>

        @if($unreadCount > 0)
            <div class="mn-header-actions">
                <form method="POST" action="{{ route('mentor.notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="mn-btn-read-all">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><polyline points="18 6 7 17 2 12"/><polyline points="22 10 15.5 17 13 14.5"/></svg>
                        <span>Mark all as read</span>
                    </button>
                </form>
            </div>
        @endif
    </header>

    {{-- Success alert --}}
    @if(session('success'))
        <div class="mn-alert" role="status">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:18px;height:18px"><circle cx="12" cy="12" r="10"/><polyline points="16 12 12 8 8 12"/><line x1="12" y1="16" x2="12" y2="8"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="mn-summary">
        <div class="mn-summary-card">
            <div class="mn-summary-icon blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            </div>
            <div class="mn-summary-content">
                <div class="mn-summary-label">Total Notifications</div>
                <div class="mn-summary-value">{{ $totalCount ?? $notifications->total() }}</div>
            </div>
        </div>

        <div class="mn-summary-card">
            <div class="mn-summary-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            </div>
            <div class="mn-summary-content">
                <div class="mn-summary-label">Unread Notifications</div>
                <div class="mn-summary-value">{{ $unreadCount }}</div>
            </div>
        </div>

        <div class="mn-summary-card">
            <div class="mn-summary-icon green">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:22px;height:22px"><circle cx="12" cy="12" r="10"/><polyline points="16 9 10 15 8 13"/></svg>
            </div>
            <div class="mn-summary-content">
                <div class="mn-summary-label">Read Notifications</div>
                <div class="mn-summary-value">
                    {{ $readCount ?? max(0, ($totalCount ?? $notifications->total()) - $unreadCount) }}
                </div>
            </div>
        </div>
    </div>

    {{-- Main Activity Stream Panel --}}
    <div class="mn-panel">

        {{-- Panel Header with Title & Status Tabs --}}
        <div class="mn-panel-header">
            <div class="mn-panel-title-wrap">
                <h2>Activity Stream</h2>
                <span class="mn-total-badge">{{ $notifications->total() }} total</span>
            </div>

            {{-- Read / unread status segmented tabs --}}
            <div class="mn-status-tabs">
                @foreach([null => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $s => $label)
                    <a href="{{ route('mentor.notifications.index', array_filter(['category' => $category, 'status' => $s])) }}"
                       class="mn-status-tab {{ $status === $s ? 'active' : '' }}">
                        <span>{{ $label }}</span>
                        @if($s === 'unread' && $unreadCount > 0)
                            <span class="badge-count">{{ $unreadCount }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Horizontal Category Filters Strip --}}
        <div class="mn-category-strip">
            <div class="mn-category-list">
                <a href="{{ route('mentor.notifications.index', array_filter(['status' => $status])) }}"
                   class="mn-category {{ !$category ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>All</span>
                </a>

                @foreach($categories as $key => $label)
                    <a href="{{ route('mentor.notifications.index', array_filter(['category' => $key, 'status' => $status])) }}"
                       class="mn-category {{ $category === $key ? 'active' : '' }}">
                        {!! $iconForCategory($key) !!}
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Notification List Items --}}
        <div class="mn-list">
            @forelse($notifications as $n)
                @php
                    $isUnread = !$n->read_at;
                    $theme = $themeForCategory($n->category);
                @endphp
                <div class="mn-item {{ $isUnread ? 'unread' : 'read' }}">

                    {{-- Category Avatar Icon --}}
                    <div class="mn-item-avatar {{ $isUnread ? '' : 'read' }}"
                         style="{{ $isUnread ? 'background: ' . $theme['bg'] . '; color: ' . $theme['color'] . ';' : '' }}">
                        {!! $iconForCategory($n->category) !!}
                    </div>

                    {{-- Main Content --}}
                    <div class="mn-item-main">
                        <div class="mn-item-header">
                            <a href="{{ route('mentor.notifications.open', $n) }}"
                               class="mn-item-title"
                               title="Open related mentor page">
                                {{ $n->title }}
                            </a>

                            <span class="mn-category-pill" style="background: {{ $theme['badge_bg'] }}; color: {{ $theme['badge_color'] }};">
                                {{ $categories[$n->category] ?? ucfirst(str_replace('_', ' ', $n->category)) }}
                            </span>

                            @if($isUnread)
                                <span class="mn-new-pill">New</span>
                            @endif
                        </div>

                        <p class="mn-message-body">{{ $n->message }}</p>

                        <div class="mn-meta-footer">
                            <div class="mn-time-ago">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>{{ $n->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Action Button --}}
                    @if($isUnread)
                        <div class="mn-item-action">
                            <form method="POST" action="{{ route('mentor.notifications.read', $n) }}">
                                @csrf
                                <button type="submit" class="mn-btn-mark-read" title="Mark as read">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><polyline points="20 6 9 17 4 12"/></svg>
                                    <span>Mark read</span>
                                </button>
                            </form>
                        </div>
                    @endif

                </div>
            @empty
                {{-- Empty State --}}
                <div class="mn-empty-state">
                    <div class="mn-empty-icon-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:34px;height:34px"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/><line x1="2" y1="2" x2="22" y2="22"/></svg>
                    </div>

                    <h3>No notifications found</h3>

                    <p>
                        @if($category || $status)
                            There are no notifications matching your selected filters. Try switching or clearing your filters to see more activity.
                        @else
                            You're all caught up! New mentor requests, session updates, and student feedback will appear here.
                        @endif
                    </p>

                    @if($category || $status)
                        <a href="{{ route('mentor.notifications.index') }}"
                           class="mn-btn-read-all" style="margin: 20px auto 0; display: inline-flex;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                            <span>Clear all filters</span>
                        </a>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div class="mn-pagination">
                {{ $notifications->withQueryString()->links('vendor.pagination.tl') }}
            </div>
        @endif

    </div>
</div>
@endsection
