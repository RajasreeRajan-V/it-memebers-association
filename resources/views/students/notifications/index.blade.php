@extends('layouts.app')

@section('title', 'Notifications')

@push('styles')
<link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
@endpush

@section('content')
@php
    $iconFor = function ($key) {
        return match(strtolower($key ?? '')) {
            'job', 'jobs' => 'bi-briefcase-fill',
            'internship', 'internships' => 'bi-mortarboard-fill',
            'mentorship' => 'bi-people-fill',
            'session', 'sessions' => 'bi-calendar-check-fill',
            'event', 'events' => 'bi-calendar-event-fill',
            'training', 'trainings' => 'bi-journal-code',
            'resume', 'resume_review', 'resume_reviews' => 'bi-file-earmark-person-fill',
            'webinar', 'webinars' => 'bi-camera-video-fill',
            'mock_interview', 'mock_interviews' => 'bi-person-video3',
            'article', 'articles' => 'bi-file-text-fill',
            default => 'bi-bell-fill',
        };
    };

    $catTheme = function ($key) {
        return match(strtolower($key ?? '')) {
            'job', 'jobs' => 'sn-theme-job',
            'internship', 'internships' => 'sn-theme-internship',
            'mentorship' => 'sn-theme-mentorship',
            'session', 'sessions' => 'sn-theme-session',
            'event', 'events' => 'sn-theme-event',
            'training', 'trainings' => 'sn-theme-training',
            'resume', 'resume_review', 'resume_reviews' => 'sn-theme-resume',
            'webinar', 'webinars' => 'sn-theme-webinar',
            'mock_interview', 'mock_interviews' => 'sn-theme-mock',
            'article', 'articles' => 'sn-theme-article',
            default => 'sn-theme-default',
        };
    };
@endphp

<div class="container py-4 py-md-5 student-notifications-page">

    {{-- Page Header --}}
    <header class="sn-header sn-header-centered">
        <div class="sn-badge-pill">
            <i class="bi bi-bell-fill"></i>
            <span>Notification Hub</span>
        </div>
        <h1 class="sn-title">Notifications</h1>
        <p class="sn-subtitle">Stay on top of mock interviews, sessions, course updates, and community alerts.</p>

        @if($unreadCount > 0)
            <div class="sn-header-actions">
                <form method="POST" action="{{ route('student.notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="sn-btn-read-all">
                        <i class="bi bi-check2-all"></i>
                        <span>Mark all as read</span>
                    </button>
                </form>
            </div>
        @endif
    </header>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="sn-alert sn-alert-success" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <div class="sn-alert-content">
                <strong>Success!</strong> {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- Main Notifications Card --}}
    <section class="sn-card">

        {{-- Toolbar: status segmented control + unread summary --}}
        <div class="sn-toolbar">
            <nav class="sn-tabs" aria-label="Filter by status">
                <a href="{{ route('student.notifications.index', array_filter(['category' => $category])) }}"
                   class="sn-tab {{ !$status ? 'is-active' : '' }}">
                   <span>All</span>
                </a>

                <a href="{{ route('student.notifications.index', array_filter(['category' => $category, 'status' => 'unread'])) }}"
                   class="sn-tab {{ $status === 'unread' ? 'is-active' : '' }}">
                    <span>Unread</span>
                    @if($unreadCount > 0)
                        <span class="sn-tab-badge">{{ $unreadCount }}</span>
                    @endif
                </a>

                <a href="{{ route('student.notifications.index', array_filter(['category' => $category, 'status' => 'read'])) }}"
                   class="sn-tab {{ $status === 'read' ? 'is-active' : '' }}">
                   <span>Read</span>
                </a>
            </nav>

            <div class="sn-unread-status">
                @if($unreadCount > 0)
                    <span class="sn-unread-pill">
                        <span class="sn-pulse-dot"></span>
                        <strong>{{ $unreadCount }}</strong> unread {{ $unreadCount === 1 ? 'notification' : 'notifications' }}
                    </span>
                @else
                    <span class="sn-all-read-pill">
                        <i class="bi bi-check2"></i> All caught up
                    </span>
                @endif
            </div>
        </div>

        {{-- Category filter chips --}}
        <div class="sn-categories-wrap">
            <div class="sn-categories" aria-label="Filter by category">
                <a href="{{ route('student.notifications.index', array_filter(['status' => $status])) }}"
                   class="sn-chip {{ !$category ? 'is-active' : '' }}">
                    <i class="bi bi-grid-fill"></i>
                    <span>All categories</span>
                </a>

                @foreach($categories as $key => $label)
                    @php $theme = $catTheme($key); @endphp
                    <a href="{{ route('student.notifications.index', array_filter(['category' => $key, 'status' => $status])) }}"
                       class="sn-chip {{ $category === $key ? 'is-active' : '' }} {{ $theme }}">
                        <i class="bi {{ $iconFor($key) }}"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Notification Stream --}}
        <div class="sn-list">
            @forelse($notifications as $n)
                @php
                    $isUnread = !$n->read_at;
                    $themeClass = $catTheme($n->category);
                    $iconClass = $iconFor($n->category);
                    $categoryLabel = $categories[$n->category] ?? ucfirst(str_replace('_', ' ', $n->category ?? 'General'));
                @endphp

                <article class="sn-item {{ $isUnread ? 'is-unread' : 'is-read' }}">

                    {{-- Category Themed Icon --}}
                    <div class="sn-icon-box {{ $themeClass }}" aria-hidden="true">
                        <i class="bi {{ $iconClass }}"></i>
                    </div>

                    {{-- Notification Main Content (Clickable) --}}
                    <a href="{{ route('student.notifications.open', $n) }}"
                       class="sn-body"
                       aria-label="Open notification: {{ $n->title }}">

                        <div class="sn-item-header">
                            <h2 class="sn-item-title">{{ $n->title }}</h2>

                            <div class="sn-item-badges">
                                @if($isUnread)
                                    <span class="sn-badge-new">
                                        <span class="sn-dot-ping"></span>
                                        NEW
                                    </span>
                                @endif
                                <span class="sn-badge-category {{ $themeClass }}">
                                    {{ $categoryLabel }}
                                </span>
                            </div>
                        </div>

                        <p class="sn-message">{{ $n->message }}</p>

                        <div class="sn-meta">
                            <span class="sn-time">
                                <i class="bi bi-clock"></i>
                                {{ $n->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </a>

                    {{-- Actions: Mark Read & Open Link --}}
                    <div class="sn-actions">
                        @if($isUnread)
                            <form method="POST" action="{{ route('student.notifications.read', $n) }}" class="sn-read-form">
                                @csrf
                                <button type="submit"
                                        class="sn-action-mark-btn"
                                        title="Mark as read"
                                        aria-label="Mark '{{ $n->title }}' as read">
                                    <i class="bi bi-check2"></i>
                                    <span>Mark read</span>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('student.notifications.open', $n) }}"
                           class="sn-action-arrow-btn"
                           aria-label="View details for {{ $n->title }}"
                           title="View notification">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>
                </article>

            @empty
                {{-- Modern Empty State --}}
                <div class="sn-empty">
                    <div class="sn-empty-graphic">
                        <div class="sn-empty-circle-outer">
                            <div class="sn-empty-circle-inner">
                                <i class="bi bi-bell-slash-fill"></i>
                            </div>
                        </div>
                    </div>

                    <h3 class="sn-empty-title">
                        @if($status === 'unread')
                            You're all caught up!
                        @elseif($status === 'read')
                            No read notifications found
                        @elseif($category)
                            No notifications in this category
                        @else
                            No notifications yet
                        @endif
                    </h3>

                    <p class="sn-empty-desc">
                        @if($status === 'unread')
                            Great job staying on top of things. You don't have any unread notifications right now.
                        @elseif($status === 'read')
                            You don't have any archived or read notifications in this view.
                        @elseif($category)
                            There are currently no announcements or updates filed under this category.
                        @else
                            When mentors, recruiters, courses, or events send you updates, they will appear here.
                        @endif
                    </p>

                    @if($category || $status)
                        <div class="sn-empty-action">
                            <a href="{{ route('student.notifications.index') }}" class="sn-btn-reset">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                <span>Reset filters & view all</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($notifications->hasPages())
            <div class="sn-pagination">
                {{ $notifications->withQueryString()->links('vendor.pagination.tl') }}
            </div>
        @endif

        {{-- Footer count summary --}}
        @if($notifications->total() > 0)
            <div class="sn-footer">
                Showing <strong>{{ $notifications->firstItem() }}</strong>–<strong>{{ $notifications->lastItem() }}</strong>
                of <strong>{{ $notifications->total() }}</strong> total notifications
            </div>
        @endif
    </section>
</div>

<style>
/* =========================================================
   STUDENT NOTIFICATIONS — MODERN PROFESSIONAL UI
   ========================================================= */
.student-notifications-page {
    --sn-font: "Plus Jakarta Sans", "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    --sn-primary: #2563eb;
    --sn-primary-hover: #1d4ed8;
    --sn-primary-soft: #eff6ff;
    --sn-primary-ring: rgba(37, 99, 235, 0.16);

    --sn-text-dark: #0f172a;
    --sn-text-main: #1e293b;
    --sn-text-muted: #64748b;
    --sn-text-subtle: #94a3b8;

    --sn-border: #e2e8f0;
    --sn-border-light: #f1f5f9;
    --sn-bg-page: #f8fafc;
    --sn-bg-card: #ffffff;
    --sn-bg-unread: #f8faff;

    --sn-shadow-card: 0 1px 3px rgba(15, 23, 42, 0.04), 0 10px 25px -5px rgba(15, 23, 42, 0.05);
    --sn-shadow-hover: 0 4px 14px rgba(15, 23, 42, 0.06);

    width: 100%;
    max-width: 980px;
    min-width: 0;
    margin: 0 auto;
    font-family: var(--sn-font);
    color: var(--sn-text-main);
    font-size: 15px;
    line-height: 1.5;
}

.student-notifications-page *,
.student-notifications-page *::before,
.student-notifications-page *::after {
    box-sizing: border-box;
}

/* =========================================================
   PAGE HEADER (CENTERED)
   ========================================================= */
.student-notifications-page .sn-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    margin-bottom: 26px;
    width: 100%;
}

.student-notifications-page .sn-badge-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    margin: 0 auto 10px;
    border-radius: 999px;
    background: #e0e7ff;
    color: #3730a3;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.3px;
    text-transform: uppercase;
}

.student-notifications-page .sn-badge-pill i {
    font-size: 12px;
    color: #4f46e5;
}

.student-notifications-page .sn-title {
    margin: 0 auto 6px;
    color: var(--sn-text-dark);
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -0.6px;
    line-height: 1.2;
    text-align: center;
}

.student-notifications-page .sn-subtitle {
    margin: 0 auto;
    color: var(--sn-text-muted);
    font-size: 14.5px;
    max-width: 620px;
    line-height: 1.55;
    text-align: center;
}

.student-notifications-page .sn-header-actions {
    margin-top: 14px;
    display: flex;
    justify-content: center;
    width: 100%;
}

.student-notifications-page .sn-btn-read-all {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 18px;
    border: 1px solid var(--sn-primary);
    border-radius: 11px;
    background: var(--sn-primary);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 650;
    line-height: 1.3;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
    transition: all 0.18s ease;
}

.student-notifications-page .sn-btn-read-all:hover {
    border-color: var(--sn-primary-hover);
    background: var(--sn-primary-hover);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
}

.student-notifications-page .sn-btn-read-all i {
    font-size: 16px;
    color: #ffffff;
}

/* =========================================================
   SUCCESS ALERT
   ========================================================= */
.student-notifications-page .sn-alert {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    padding: 13px 18px;
    border-radius: 12px;
    font-size: 14px;
}

.student-notifications-page .sn-alert-success {
    border: 1px solid #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.student-notifications-page .sn-alert i {
    font-size: 18px;
    flex-shrink: 0;
}

/* =========================================================
   MAIN CARD CONTAINER
   ========================================================= */
.student-notifications-page .sn-card {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow: hidden;
    border: 1px solid var(--sn-border);
    border-radius: 18px;
    background: var(--sn-bg-card);
    box-shadow: var(--sn-shadow-card);
}

/* =========================================================
   TOOLBAR & STATUS TABS
   ========================================================= */
.student-notifications-page .sn-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    padding: 16px 24px;
    border-bottom: 1px solid var(--sn-border);
    background: #ffffff;
    width: 100%;
}

.student-notifications-page .sn-tabs {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    padding: 4px;
    border-radius: 12px;
    background: #f1f5f9;
}

.student-notifications-page .sn-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 16px;
    border-radius: 9px;
    color: var(--sn-text-muted);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.16s ease;
}

.student-notifications-page .sn-tab:hover {
    color: var(--sn-text-dark);
}

.student-notifications-page .sn-tab.is-active {
    background: #ffffff;
    color: var(--sn-primary);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
}

.student-notifications-page .sn-tab-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 6px;
    border-radius: 999px;
    background: var(--sn-primary);
    color: #ffffff;
    font-size: 11px;
    font-weight: 750;
    line-height: 1;
}

.student-notifications-page .sn-unread-status {
    display: flex;
    align-items: center;
    font-size: 13px;
}

.student-notifications-page .sn-unread-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border-radius: 999px;
    background: #eff6ff;
    color: #1e40af;
    font-weight: 600;
}

.student-notifications-page .sn-pulse-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
    animation: sn-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes sn-pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.55; transform: scale(1.15); }
}

.student-notifications-page .sn-all-read-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    background: #f0fdf4;
    color: #166534;
    font-weight: 600;
}

/* =========================================================
   CATEGORY FILTER CHIPS
   ========================================================= */
.student-notifications-page .sn-categories-wrap {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    overflow: hidden;
    padding: 12px 24px;
    border-bottom: 1px solid var(--sn-border-light);
    background: #fafbfc;
}

.student-notifications-page .sn-categories {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    width: 100%;
}

.student-notifications-page .sn-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 13px;
    border: 1px solid var(--sn-border);
    border-radius: 999px;
    background: #ffffff;
    color: var(--sn-text-muted);
    font-size: 13px;
    font-weight: 550;
    text-decoration: none;
    white-space: nowrap;
    transition: all 0.16s ease;
}

.student-notifications-page .sn-chip i {
    font-size: 13px;
    color: var(--sn-text-subtle);
    transition: color 0.16s ease;
}

/* Category chip colored icons */
.student-notifications-page .sn-chip.sn-theme-job i { color: #4338ca; }
.student-notifications-page .sn-chip.sn-theme-internship i { color: #0f766e; }
.student-notifications-page .sn-chip.sn-theme-mentorship i { color: #b45309; }
.student-notifications-page .sn-chip.sn-theme-session i { color: #1d4ed8; }
.student-notifications-page .sn-chip.sn-theme-event i { color: #a16207; }
.student-notifications-page .sn-chip.sn-theme-training i { color: #047857; }
.student-notifications-page .sn-chip.sn-theme-resume i { color: #be123c; }
.student-notifications-page .sn-chip.sn-theme-webinar i { color: #7e22ce; }
.student-notifications-page .sn-chip.sn-theme-mock i { color: #6d28d9; }
.student-notifications-page .sn-chip.sn-theme-article i { color: #475569; }

.student-notifications-page .sn-chip:hover {
    border-color: #cbd5e1;
    color: var(--sn-text-dark);
    background: #f8fafc;
    transform: translateY(-1px);
}

.student-notifications-page .sn-chip.is-active {
    border-color: var(--sn-primary);
    background: var(--sn-primary);
    color: #ffffff !important;
    font-weight: 650;
    box-shadow: 0 2px 7px rgba(37, 99, 235, 0.28);
}

.student-notifications-page .sn-chip.is-active i {
    color: #ffffff !important;
}

/* =========================================================
   NOTIFICATION STREAM ITEMS
   ========================================================= */
.student-notifications-page .sn-list {
    position: relative;
    background: #ffffff;
    width: 100%;
}

.student-notifications-page .sn-item {
    position: relative;
    display: flex;
    align-items: flex-start;
    gap: 18px;
    padding: 20px 24px;
    border-bottom: 1px solid var(--sn-border-light);
    background: #ffffff;
    width: 100%;
    transition: background 0.16s ease;
}

.student-notifications-page .sn-item:last-child {
    border-bottom: none;
}

.student-notifications-page .sn-item:hover {
    background: #fbfcfe;
}

/* Unread item emphasis */
.student-notifications-page .sn-item.is-unread {
    background: var(--sn-bg-unread);
}

.student-notifications-page .sn-item.is-unread:hover {
    background: #f4f8ff;
}

.student-notifications-page .sn-item.is-unread::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: var(--sn-primary);
    border-top-right-radius: 2px;
    border-bottom-right-radius: 2px;
}

/* Category Themed Icon Box */
.student-notifications-page .sn-icon-box {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 46px;
    width: 46px;
    height: 46px;
    border-radius: 13px;
    font-size: 20px;
    border: 1px solid transparent;
    transition: transform 0.18s ease;
}

.student-notifications-page .sn-item:hover .sn-icon-box {
    transform: scale(1.05);
}

/* Palette variations for category themes */
.student-notifications-page .sn-theme-job {
    background: #eef2ff !important;
    color: #4338ca !important;
    border-color: #e0e7ff !important;
}
.student-notifications-page .sn-theme-internship {
    background: #f0fdfa !important;
    color: #0f766e !important;
    border-color: #ccfbf1 !important;
}
.student-notifications-page .sn-theme-mentorship {
    background: #fffbeb !important;
    color: #b45309 !important;
    border-color: #fef3c7 !important;
}
.student-notifications-page .sn-theme-session {
    background: #eff6ff !important;
    color: #1d4ed8 !important;
    border-color: #dbeafe !important;
}
.student-notifications-page .sn-theme-event {
    background: #fefce8 !important;
    color: #a16207 !important;
    border-color: #fef08a !important;
}
.student-notifications-page .sn-theme-training {
    background: #ecfdf5 !important;
    color: #047857 !important;
    border-color: #d1fae5 !important;
}
.student-notifications-page .sn-theme-resume {
    background: #fff1f2 !important;
    color: #be123c !important;
    border-color: #ffe4e6 !important;
}
.student-notifications-page .sn-theme-webinar {
    background: #faf5ff !important;
    color: #7e22ce !important;
    border-color: #f3e8ff !important;
}
.student-notifications-page .sn-theme-mock {
    background: #f5f3ff !important;
    color: #6d28d9 !important;
    border-color: #ede9fe !important;
}
.student-notifications-page .sn-theme-article {
    background: #f1f5f9 !important;
    color: #334155 !important;
    border-color: #e2e8f0 !important;
}
.student-notifications-page .sn-theme-default {
    background: #eff6ff !important;
    color: #2563eb !important;
    border-color: #dbeafe !important;
}

/* Body / Content Area */
.student-notifications-page .sn-body {
    flex: 1 1 auto;
    min-width: 0;
    color: inherit;
    text-decoration: none;
    display: block;
}

.student-notifications-page .sn-item-header {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px 10px;
    margin-bottom: 6px;
}

.student-notifications-page .sn-item-title {
    margin: 0;
    color: var(--sn-text-dark);
    font-size: 15.5px;
    font-weight: 700;
    line-height: 1.35;
    letter-spacing: -0.25px;
    overflow-wrap: anywhere;
}

.student-notifications-page .is-read .sn-item-title {
    color: #334155;
    font-weight: 650;
}

.student-notifications-page .sn-item-badges {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.student-notifications-page .sn-badge-new {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 2px 8px;
    border-radius: 999px;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 10.5px;
    font-weight: 750;
    letter-spacing: 0.4px;
    text-transform: uppercase;
}

.student-notifications-page .sn-dot-ping {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #2563eb;
}

.student-notifications-page .sn-badge-category {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 650;
    letter-spacing: 0.2px;
}

.student-notifications-page .sn-message {
    display: -webkit-box;
    margin: 0 0 9px;
    overflow: hidden;
    color: var(--sn-text-muted);
    font-size: 14px;
    line-height: 1.6;
    overflow-wrap: anywhere;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
}

.student-notifications-page .is-unread .sn-message {
    color: #475569;
}

.student-notifications-page .sn-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 12.5px;
    color: var(--sn-text-subtle);
}

.student-notifications-page .sn-time {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.student-notifications-page .sn-time i {
    font-size: 12px;
}

/* =========================================================
   ACTIONS (Mark Read & Arrow)
   ========================================================= */
.student-notifications-page .sn-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 0 0 auto;
    margin-top: 2px;
}

.student-notifications-page .sn-read-form {
    margin: 0;
}

.student-notifications-page .sn-action-mark-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border: 1px solid var(--sn-primary);
    border-radius: 8px;
    background: var(--sn-primary);
    color: #ffffff;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 650;
    line-height: 1.2;
    cursor: pointer;
    white-space: nowrap;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
    transition: all 0.16s ease;
}

.student-notifications-page .sn-action-mark-btn:hover {
    border-color: var(--sn-primary-hover);
    background: var(--sn-primary-hover);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.32);
}

.student-notifications-page .sn-action-mark-btn i {
    font-size: 14px;
    color: #ffffff;
}

.student-notifications-page .sn-action-arrow-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    border: 1px solid var(--sn-border);
    color: var(--sn-text-muted);
    background: #ffffff;
    text-decoration: none;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    transition: all 0.16s ease;
}

.student-notifications-page .sn-action-arrow-btn:hover {
    background: #eff6ff;
    color: var(--sn-primary);
    border-color: #bfdbfe;
    transform: translateX(2px);
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.15);
}

.student-notifications-page .sn-action-arrow-btn i {
    font-size: 13px;
    font-weight: 700;
}

/* =========================================================
   EMPTY STATE
   ========================================================= */
.student-notifications-page .sn-empty {
    padding: 68px 24px;
    text-align: center;
}

.student-notifications-page .sn-empty-graphic {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
}

.student-notifications-page .sn-empty-circle-outer {
    width: 82px;
    height: 82px;
    border-radius: 50%;
    background: #eff6ff;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: inset 0 0 0 1px #dbeafe;
}

.student-notifications-page .sn-empty-circle-inner {
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: #ffffff;
    color: var(--sn-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
}

.student-notifications-page .sn-empty-title {
    margin: 0 0 8px;
    color: var(--sn-text-dark);
    font-size: 19px;
    font-weight: 750;
    letter-spacing: -0.3px;
}

.student-notifications-page .sn-empty-desc {
    max-width: 440px;
    margin: 0 auto 22px;
    color: var(--sn-text-muted);
    font-size: 14.5px;
    line-height: 1.6;
}

.student-notifications-page .sn-btn-reset {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 10px;
    background: var(--sn-primary);
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 650;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
    transition: all 0.18s ease;
}

.student-notifications-page .sn-btn-reset:hover {
    background: var(--sn-primary-hover);
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
}

/* =========================================================
   PAGINATION & FOOTER
   ========================================================= */
.student-notifications-page .sn-pagination {
    padding: 16px 24px;
    border-top: 1px solid var(--sn-border);
    background: #ffffff;
}

.student-notifications-page .sn-footer {
    padding: 14px 24px 18px;
    border-top: 1px solid var(--sn-border-light);
    color: var(--sn-text-subtle);
    text-align: center;
    font-size: 13px;
    background: #fafbfc;
}

.student-notifications-page .sn-footer strong {
    color: var(--sn-text-muted);
}

/* Focus styles for keyboard accessibility */
.student-notifications-page a:focus-visible,
.student-notifications-page button:focus-visible {
    outline: 2px solid var(--sn-primary);
    outline-offset: 2px;
}

/* =========================================================
   RESPONSIVE DESIGN
   ========================================================= */
@media (max-width: 768px) {
    .student-notifications-page .sn-toolbar,
    .student-notifications-page .sn-categories-wrap {
        padding-left: 18px;
        padding-right: 18px;
    }

    .student-notifications-page .sn-item {
        padding: 18px;
        gap: 14px;
    }
}

@media (max-width: 576px) {
    .student-notifications-page {
        padding-left: 14px;
        padding-right: 14px;
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .student-notifications-page .sn-header {
        margin-bottom: 20px;
        flex-direction: column;
        align-items: center;
        text-align: center;
        width: 100%;
    }

    .student-notifications-page .sn-title {
        font-size: 22px;
        text-align: center;
    }

    .student-notifications-page .sn-subtitle {
        font-size: 13.5px;
        text-align: center;
    }

    .student-notifications-page .sn-header-actions {
        width: 100%;
        margin-top: 12px;
        display: flex;
        justify-content: center;
    }

    .student-notifications-page .sn-btn-read-all {
        width: auto;
        min-width: 170px;
        justify-content: center;
        padding: 8px 18px;
        font-size: 13px;
    }

    .student-notifications-page .sn-card {
        border-radius: 14px;
        width: 100%;
    }

    .student-notifications-page .sn-toolbar {
        padding: 12px 14px;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
        width: 100%;
    }

    .student-notifications-page .sn-tabs {
        width: 100%;
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        gap: 4px;
        padding: 4px;
    }

    .student-notifications-page .sn-tab {
        flex: 1 1 0;
        min-width: 0;
        justify-content: center;
        padding: 7px 6px;
        font-size: 13px;
        text-align: center;
    }

    .student-notifications-page .sn-unread-status {
        justify-content: center;
        width: 100%;
    }

    .student-notifications-page .sn-categories-wrap {
        padding: 10px 14px;
        width: 100%;
    }

    .student-notifications-page .sn-categories {
        display: flex;
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 4px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        width: 100%;
    }

    .student-notifications-page .sn-categories::-webkit-scrollbar {
        display: none;
    }

    .student-notifications-page .sn-chip {
        flex: 0 0 auto;
        padding: 5px 12px;
        font-size: 12px;
    }

    /* Notification Item Mobile Flow */
    .student-notifications-page .sn-item {
        display: grid;
        grid-template-columns: 40px minmax(0, 1fr);
        gap: 6px 12px;
        padding: 14px 14px;
        width: 100%;
    }

    .student-notifications-page .sn-icon-box {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        font-size: 17px;
    }

    .student-notifications-page .sn-body {
        min-width: 0;
        width: 100%;
    }

    .student-notifications-page .sn-item-title {
        font-size: 14.5px;
        line-height: 1.35;
    }

    .student-notifications-page .sn-message {
        font-size: 13px;
        margin-bottom: 6px;
        line-height: 1.55;
    }

    .student-notifications-page .sn-meta {
        font-size: 12px;
    }

    .student-notifications-page .sn-actions {
        grid-column: 1 / -1;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: 6px;
        padding-top: 8px;
        border-top: 1px dashed var(--sn-border-light);
        width: 100%;
    }

    .student-notifications-page .sn-read-form {
        flex: 1 1 auto;
        margin: 0;
    }

    .student-notifications-page .sn-action-mark-btn {
        width: 100%;
        justify-content: center;
        padding: 7px 12px;
        font-size: 12px;
    }

    .student-notifications-page .sn-action-arrow-btn {
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
    }

    .student-notifications-page .sn-empty {
        padding: 44px 14px;
    }

    .student-notifications-page .sn-empty-title {
        font-size: 17.5px;
    }

    .student-notifications-page .sn-empty-desc {
        font-size: 13.5px;
    }
}
</style>
@endsection
