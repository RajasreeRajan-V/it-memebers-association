@extends('layouts.app')

@section('title', 'Events | Tech Leaders Network')

@section('content')
@php
    use Illuminate\Support\Str;
    use Illuminate\Support\Carbon;

    $tab = $tab ?? request('tab', 'upcoming');
    $currentCategory = request('category', request('type', ''));

    $hasFilters = request()->filled('q')
        || request()->filled('category')
        || request()->filled('type')
        || request()->filled('date');

    $categories = [
        'conference' => 'Conference',
        'networking' => 'Networking Meet',
        'job_fair' => 'Job Fair',
        'hackathon' => 'Hackathon',
        'investor_meetup' => 'Investor Meetup',
        'panel_discussion' => 'Panel Discussion',
        'seminar' => 'Seminar',
        'community_meetup' => 'Community Meetup',
        'technology' => 'Technology',
        'career_development' => 'Career Development',
        'other' => 'Other',
    ];

    $categoryIcons = [
        'conference' => 'fa-building-columns',
        'networking' => 'fa-people-group',
        'job_fair' => 'fa-briefcase',
        'hackathon' => 'fa-laptop-code',
        'investor_meetup' => 'fa-handshake',
        'panel_discussion' => 'fa-comments',
        'seminar' => 'fa-chalkboard-user',
        'training' => 'fa-laptop',
        'webinar' => 'fa-video',
        'workshop' => 'fa-puzzle-piece',
        'community_meetup' => 'fa-users',
        'technology' => 'fa-microchip',
        'career_development' => 'fa-graduation-cap',
        'other' => 'fa-calendar-check',
    ];

    $fallbackImageFor = function ($cat) {
        $cat = strtolower((string) $cat);
        if (in_array($cat, ['hackathon', 'workshop', 'training', 'technology'])) {
            return asset('assets/img/events-networking-summit.webp');
        }
        if (in_array($cat, ['networking', 'community_meetup', 'panel_discussion', 'investor_meetup', 'career_development', 'job_fair'])) {
            return asset('assets/img/events-networking-summit.webp');
        }
        return asset('assets/img/events-hero-conference.jpg');
    };

    $catSvg = function ($cat) {
        return match(strtolower((string)$cat)) {
            'conference' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M12 6h.01M12 10h.01M12 14h.01M16 10h.01M16 14h.01M8 10h.01M8 14h.01"/></svg>',
            'networking' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            'job_fair' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
            'hackathon' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
            'investor_meetup' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><line x1="12" y1="6" x2="12" y2="8"/><line x1="12" y1="16" x2="12" y2="18"/></svg>',
            'panel_discussion' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
            'seminar', 'training' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/></svg>',
            'technology' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/><line x1="9" y1="20" x2="9" y2="23"/><line x1="15" y1="20" x2="15" y2="23"/><line x1="20" y1="9" x2="23" y2="9"/><line x1="20" y1="14" x2="23" y2="14"/><line x1="1" y1="9" x2="4" y2="9"/><line x1="1" y1="14" x2="4" y2="14"/></svg>',
            'career_development' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>',
            default => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        };
    };
@endphp

<style>
    .tln-events,
    .tln-events * {
        box-sizing: border-box;
    }

    .tln-events {
        --ev-blue: #2563eb;
        --ev-blue-dark: #1d4ed8;
        --ev-blue-light: #eff6ff;
        --ev-navy: #0f172a;
        --ev-slate: #334155;
        --ev-muted: #64748b;
        --ev-border: #e2e8f0;
        --ev-bg: #f8fafc;
        --ev-card-bg: #ffffff;
        width: 100%;
        padding: 24px 0 70px;
        background: var(--ev-bg);
        color: var(--ev-navy);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .tln-events a {
        text-decoration: none;
    }

    .tln-events-container {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 32px;
    }

    /* ==========================================
       HERO SECTION - EDITORIAL TECH SUMMIT
    ========================================== */
    .tln-events .ev-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 36px;
        border: 1px solid #dce6f8;
        border-radius: 24px;
        background: linear-gradient(135deg, #ffffff 0%, #f4f8ff 45%, #e8f1ff 100%);
        box-shadow: 0 12px 36px -10px rgba(37, 99, 235, 0.09);
        padding: 42px 46px;
    }

    .tln-events .ev-hero::before {
        content: "";
        position: absolute;
        top: -120px;
        right: -80px;
        width: 380px;
        height: 380px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, rgba(37, 99, 235, 0) 70%);
        pointer-events: none;
        z-index: 1;
    }

    .tln-events .ev-hero-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr);
        gap: 40px;
        align-items: center;
    }

    .tln-events .ev-hero-copy {
        position: relative;
        z-index: 2;
    }

    .tln-events .ev-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border: 1px solid #bfdbfe;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .06em;
        text-transform: uppercase;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.06);
    }

    .tln-events .ev-eyebrow svg,
    .tln-events .ev-eyebrow i {
        color: #2563eb;
    }

    .tln-events .ev-hero h1 {
        margin: 18px 0 14px;
        color: var(--ev-navy);
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 800;
        line-height: 1.22;
        letter-spacing: -.03em;
    }

    .tln-events .ev-hero h1 .ev-highlight {
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .tln-events .ev-hero p {
        max-width: 560px;
        margin: 0 0 22px;
        color: var(--ev-muted);
        font-size: 14px;
        line-height: 1.75;
    }

    .tln-events .ev-hero-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 26px;
    }

    .tln-events .ev-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: var(--ev-slate);
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .tln-events .ev-hero-pill svg,
    .tln-events .ev-hero-pill i {
        color: var(--ev-blue);
    }

    .tln-events .ev-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .tln-events .ev-hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 44px;
        padding: 0 20px;
        border-radius: 11px;
        font-size: 13.5px;
        font-weight: 700;
        transition: all .2s ease;
        cursor: pointer;
    }

    .tln-events .ev-hero-btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
        border: none;
    }

    .tln-events .ev-hero-btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(37, 99, 235, 0.32);
    }

    .tln-events .ev-hero-btn-ghost {
        background: #ffffff;
        color: var(--ev-navy);
        border: 1px solid #cbd5e1;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }

    .tln-events .ev-hero-btn-ghost:hover {
        background: #f8fafc;
        border-color: #94a3b8;
        color: var(--ev-blue);
        transform: translateY(-2px);
    }

    /* HERO MEDIA SHOWCASE */
    .tln-events .ev-hero-media-wrap {
        position: relative;
        display: flex;
        justify-content: center;
    }

    .tln-events .ev-hero-media-card {
        position: relative;
        width: 100%;
        max-width: 560px;
        background: transparent;
    }

    .tln-events .ev-hero-media-card img {
        width: 100%;
        height: auto;
        object-fit: contain;
        display: block;
        user-select: none;
        pointer-events: none;
    }

    .tln-events .ev-hero-overlay-shade {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.25) 0%, transparent 40%);
        pointer-events: none;
    }

    /* Floating badges inside hero media */
    .tln-events .ev-hero-badge-top {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(8px);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .tln-events .ev-live-pulse {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10b981;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: evPulse 1.8s infinite;
    }

    @keyframes evPulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 7px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    .tln-events .ev-hero-badge-bottom {
        position: absolute;
        bottom: 14px;
        left: 14px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.82);
        backdrop-filter: blur(10px);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    }

    .tln-events .ev-hero-badge-bottom svg {
        color: #60a5fa;
    }

    /* ==========================================
       MAIN PAGE LAYOUT
    ========================================== */
    .tln-events .ev-main-layout {
        display: grid;
        grid-template-columns: 285px minmax(0, 1fr);
        gap: 32px;
        align-items: start;
    }

    /* SIDEBAR */
    .tln-events .ev-sidebar {
        min-width: 0;
    }

    .tln-events .ev-sidebar-card {
        margin-bottom: 20px;
        padding: 22px;
        border: 1px solid var(--ev-border);
        border-radius: 18px;
        background: var(--ev-card-bg);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.035);
    }

    .tln-events .ev-sidebar-title {
        margin: 0 0 6px;
        color: var(--ev-navy);
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .tln-events .ev-sidebar-description {
        margin: 0;
        color: var(--ev-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    /* TAB SWITCHER */
    .tln-events .ev-sidebar-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        margin-top: 16px;
        padding: 5px;
        border-radius: 12px;
        background: #f1f5f9;
    }

    .tln-events .ev-sidebar-tabs a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 8px;
        border-radius: 9px;
        color: var(--ev-muted);
        font-size: 12px;
        font-weight: 750;
        text-align: center;
        transition: all .15s ease;
    }

    .tln-events .ev-sidebar-tabs a.active {
        background: var(--ev-blue);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
    }

    .tln-events .ev-sidebar-tabs a.active svg {
        color: #ffffff;
    }

    /* FILTERS CARD */
    .tln-events .ev-filter-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }

    .tln-events .ev-filter-heading h3 {
        margin: 0;
        font-size: 14.5px;
        font-weight: 800;
        color: var(--ev-navy);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tln-events .ev-filter-heading h3 i,
    .tln-events .ev-filter-heading h3 svg {
        color: var(--ev-blue);
    }

    .tln-events .ev-filter-heading a {
        color: var(--ev-blue);
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 6px;
        background: #eff6ff;
    }

    .tln-events .ev-filter-heading a:hover {
        background: #dbeafe;
    }

    .tln-events .ev-label {
        display: block;
        margin: 14px 0 6px;
        color: #475569;
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .tln-events .ev-field {
        position: relative;
    }

    .tln-events .ev-field > i,
    .tln-events .ev-field > svg {
        position: absolute;
        top: 50%;
        left: 12px;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13px;
        pointer-events: none;
    }

    .tln-events .ev-field input,
    .tln-events .ev-field select {
        display: block;
        width: 100%;
        height: 42px;
        padding: 0 12px 0 34px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        outline: none;
        background: #ffffff;
        color: #1e293b;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 500;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .tln-events .ev-field input:focus,
    .tln-events .ev-field select:focus {
        border-color: var(--ev-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .tln-events .ev-filter-submit {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 42px;
        margin-top: 18px;
        border: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        font-size: 13px;
        font-weight: 750;
        cursor: pointer;
        transition: all .15s ease;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }

    .tln-events .ev-filter-submit:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
    }

    /* CATEGORIES QUICK LIST */
    .tln-events .ev-cat-list {
        display: grid;
        gap: 4px;
        margin-top: 12px;
    }

    .tln-events .ev-cat-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 9px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        transition: background .15s, color .15s;
    }

    .tln-events .ev-cat-item i,
    .tln-events .ev-cat-item svg {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        flex: 0 0 26px;
        border-radius: 7px;
        background: #f1f5f9;
        color: var(--ev-blue);
        font-size: 11.5px;
    }

    .tln-events .ev-cat-item:hover {
        background: #eff6ff;
        color: var(--ev-blue-dark);
    }

    .tln-events .ev-cat-item.active {
        background: #eff6ff;
        color: var(--ev-blue-dark);
        font-weight: 750;
    }

    .tln-events .ev-cat-item.active i,
    .tln-events .ev-cat-item.active svg {
        background: var(--ev-blue);
        color: #ffffff;
    }

    /* ==========================================
       RIGHT MAIN CONTENT
    ========================================== */
    .tln-events .ev-main-content {
        min-width: 0;
    }

    .tln-events .ev-content-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 22px;
    }

    .tln-events .ev-section-eyebrow {
        display: block;
        margin-bottom: 4px;
        color: var(--ev-blue);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .tln-events .ev-content-heading h2 {
        margin: 0;
        color: var(--ev-navy);
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .tln-events .ev-content-heading p {
        margin: 4px 0 0;
        color: var(--ev-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .tln-events .ev-results-count {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #ffffff;
        border: 1px solid var(--ev-border);
        color: var(--ev-muted);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .tln-events .ev-results-count strong {
        color: var(--ev-navy);
    }

    /* ==========================================
       EVENT CARDS GRID
    ========================================== */
    .tln-events .ev-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 22px;
    }

    .tln-events .ev-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--ev-border);
        border-radius: 16px;
        background: var(--ev-card-bg);
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        transition: transform .25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow .25s ease, border-color .25s ease;
        cursor: pointer;
    }

    .tln-events .ev-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 34px -8px rgba(37, 99, 235, 0.15), 0 4px 12px rgba(15, 23, 42, 0.05);
        border-color: #bfdbfe;
    }

    .tln-events .ev-card:focus-visible {
        outline: 3px solid var(--ev-blue);
        outline-offset: 3px;
    }

    /* CARD BANNER */
    .tln-events .ev-banner {
        position: relative;
        overflow: hidden;
        height: 175px;
        background: linear-gradient(135deg, #1e293b, #0f172a);
    }

    .tln-events .ev-banner img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .45s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .tln-events .ev-card:hover .ev-banner img {
        transform: scale(1.04);
    }

    .tln-events .ev-banner-shade {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.45) 0%, transparent 60%);
        pointer-events: none;
    }

    /* CARD FLOATING DATE BADGE */
    .tln-events .ev-date-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        z-index: 2;
        width: 44px;
        border-radius: 9px;
        background: #ffffff;
        text-align: center;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18);
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.9);
    }

    .tln-events .ev-date-badge small {
        display: block;
        padding: 2px 0;
        background: var(--ev-blue);
        color: #ffffff;
        font-size: 8.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .tln-events .ev-date-badge strong {
        display: block;
        padding: 2px 0 0;
        color: var(--ev-navy);
        font-size: 17px;
        font-weight: 800;
        line-height: 1.1;
    }

    .tln-events .ev-date-badge span {
        display: block;
        padding-bottom: 2px;
        color: var(--ev-muted);
        font-size: 8px;
        font-weight: 750;
    }

    /* CARD TOP BADGES */
    .tln-events .ev-top-badges {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 5px;
        max-width: 75%;
    }

    .tln-events .ev-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(8px);
        color: #334155;
        font-size: 9.5px;
        font-weight: 750;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.6);
    }

    .tln-events .ev-badge.category {
        background: rgba(239, 246, 255, 0.95);
        color: #1d4ed8;
        border-color: #bfdbfe;
    }

    .tln-events .ev-badge.free {
        background: rgba(209, 250, 229, 0.95);
        color: #047857;
        border-color: #a7f3d0;
    }

    /* CARD BODY */
    .tln-events .ev-card-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        gap: 10px;
        padding: 15px 16px;
    }

    .tln-events .ev-card h3 {
        display: -webkit-box;
        overflow: hidden;
        margin: 0;
        color: var(--ev-navy);
        font-size: 15px;
        font-weight: 750;
        line-height: 1.35;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        transition: color .2s ease;
    }

    .tln-events .ev-card:hover h3 {
        color: var(--ev-blue);
    }

    .tln-events .ev-description {
        display: -webkit-box;
        overflow: hidden;
        margin: 0;
        color: var(--ev-muted);
        font-size: 12px;
        line-height: 1.6;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* CARD META GRID */
    .tln-events .ev-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }

    .tln-events .ev-meta-item {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        min-width: 0;
        padding: 6px 9px;
        border: 1px solid #edf2f7;
        border-radius: 8px;
        background: #f8fafc;
    }

    .tln-events .ev-meta-item > i,
    .tln-events .ev-meta-item > svg {
        flex: 0 0 13px;
        margin-top: 2px;
        color: var(--ev-blue);
        font-size: 11px;
    }

    .tln-events .ev-meta-item small {
        display: block;
        margin-bottom: 1px;
        color: #94a3b8;
        font-size: 9px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .tln-events .ev-meta-item strong {
        display: block;
        overflow-wrap: anywhere;
        color: #1e293b;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.35;
    }

    /* CARD FOOTER */
    .tln-events .ev-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
    }

    .tln-events .ev-format {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #475569;
        font-size: 10.5px;
        font-weight: 700;
    }

    .tln-events .ev-format i,
    .tln-events .ev-format svg {
        color: var(--ev-blue);
    }

    .tln-events .ev-status {
        padding: 3px 7px;
        border-radius: 5px;
        background: #d1fae5;
        color: #047857;
        font-size: 9.5px;
        font-weight: 800;
        text-transform: capitalize;
    }

    .tln-events .ev-status.cancelled {
        background: #fee2e2;
        color: #b91c1c;
    }

    .tln-events .ev-cta-link {
        display: flex;
        align-items: center;
        gap: 4px;
        color: var(--ev-blue);
        font-size: 11px;
        font-weight: 750;
        transition: transform .2s ease, color .2s ease;
    }

    .tln-events .ev-card:hover .ev-cta-link {
        color: var(--ev-blue-dark);
        transform: translateX(3px);
    }

    /* EMPTY STATE */
    .tln-events .ev-empty {
        padding: 56px 24px;
        border: 2px dashed #cbd5e1;
        border-radius: 20px;
        background: #ffffff;
        text-align: center;
    }

    .tln-events .ev-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto 16px;
        border-radius: 18px;
        background: #eff6ff;
        color: var(--ev-blue);
        font-size: 26px;
    }

    .tln-events .ev-empty h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 800;
        color: var(--ev-navy);
    }

    .tln-events .ev-empty p {
        max-width: 440px;
        margin: 0 auto;
        color: var(--ev-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    /* ==========================================
       PAGINATION - BLUE SMALL SQUARE BOX
    ========================================== */
    .tln-events .ev-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 38px 0 16px;
        width: 100%;
    }

    .tln-events .ev-pagination .tl-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        margin: 0;
    }

    .tln-events .ev-pagination .tl-pagination-inner {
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
    .tln-events .ev-pagination .tl-page-number,
    .tln-events .ev-pagination .tl-page-arrow {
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
        font-family: inherit !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        box-sizing: border-box !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        transition: all .16s ease !important;
        cursor: pointer !important;
    }

    .tln-events .ev-pagination .tl-page-arrow svg {
        width: 14px !important;
        height: 14px !important;
        stroke-width: 2.5 !important;
        flex-shrink: 0 !important;
    }

    /* Inactive Hover: Soft blue background, primary blue border & text, subtle lift */
    .tln-events .ev-pagination .tl-page-number:not(.active):hover,
    .tln-events .ev-pagination .tl-page-arrow:not(.disabled):hover {
        background: #eff6ff !important;
        border-color: #2563eb !important;
        color: #2563eb !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.16) !important;
    }

    /* Active Page: Blue Small Square Box */
    .tln-events .ev-pagination .tl-page-number.active {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.35) !important;
        cursor: default !important;
        transform: none !important;
    }

    /* Disabled Arrow: Clean muted square box */
    .tln-events .ev-pagination .tl-page-arrow.disabled {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        opacity: 0.5 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
        box-shadow: none !important;
        transform: none !important;
    }

    .tln-events .ev-pagination .tl-page-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 35px;
        color: #94a3b8;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 1.5px;
    }

    /* Universal fallback: handles standard Laravel Tailwind / Bootstrap pagination */
    .tln-events .ev-pagination nav {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .tln-events .ev-pagination nav > div:first-child {
        display: none !important;
    }

    .tln-events .ev-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .tln-events .ev-pagination nav a,
    .tln-events .ev-pagination nav span[aria-current="page"],
    .tln-events .ev-pagination nav span[aria-disabled="true"],
    .tln-events .ev-pagination ul.pagination li > a,
    .tln-events .ev-pagination ul.pagination li > span {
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
        transition: all .16s ease !important;
    }

    .tln-events .ev-pagination nav a:hover,
    .tln-events .ev-pagination ul.pagination li > a:hover {
        background: #eff6ff !important;
        border-color: #2563eb !important;
        color: #2563eb !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.16) !important;
    }

    .tln-events .ev-pagination nav span[aria-current="page"],
    .tln-events .ev-pagination ul.pagination li.active > span,
    .tln-events .ev-pagination ul.pagination li.active > a {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.35) !important;
    }

    .tln-events .ev-pagination nav span[aria-disabled="true"],
    .tln-events .ev-pagination ul.pagination li.disabled > span {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
        color: #94a3b8 !important;
        opacity: 0.5 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }

    .tln-events .ev-pagination svg {
        width: 14px !important;
        height: 14px !important;
    }

    /* ==========================================
       EVENT DETAILS POPUP MODAL
    ========================================== */
    .ev-details-modal,
    .ev-details-modal * {
        box-sizing: border-box;
    }

    .ev-details-modal {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.72);
        backdrop-filter: blur(6px);
    }

    .ev-details-modal.is-open {
        display: flex;
    }

    .ev-details-dialog {
        position: relative;
        width: 100%;
        max-width: 780px;
        max-height: 90vh;
        overflow-y: auto;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 25px 80px rgba(15, 23, 42, 0.35);
        animation: evModalIn .22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes evModalIn {
        from {
            opacity: 0;
            transform: translateY(16px) scale(.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .ev-details-close {
        position: absolute;
        top: 16px;
        right: 16px;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border: 0;
        border-radius: 50%;
        background: #ffffff;
        color: #0f172a;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
        transition: all .15s ease;
    }

    .ev-details-close:hover {
        background: #eff6ff;
        color: var(--ev-blue);
        transform: scale(1.08);
    }

    .ev-details-banner {
        position: relative;
        height: 280px;
        overflow: hidden;
        background: linear-gradient(135deg, #1e293b, #0f172a);
    }

    .ev-details-banner img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ev-details-content {
        padding: 30px;
    }

    .ev-details-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .ev-details-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 750;
        border: 1px solid #bfdbfe;
    }

    .ev-details-free {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #d1fae5;
        color: #047857;
        font-size: 11px;
        font-weight: 750;
        border: 1px solid #a7f3d0;
    }

    .ev-details-content h2 {
        margin: 0 0 12px;
        color: #0f172a;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.35;
    }

    .ev-details-description {
        margin: 0 0 24px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.85;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    /* GOOGLE MEET HIGHLIGHT BOX */
    .ev-meet-callout {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        padding: 16px 20px;
        border-radius: 14px;
        background: linear-gradient(135deg, #eff6ff 0%, #e0edff 100%);
        border: 1px solid #bfdbfe;
    }

    .ev-meet-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ev-meet-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #2563eb;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .ev-meet-text strong {
        display: block;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 800;
    }

    .ev-meet-text span {
        display: block;
        color: #475569;
        font-size: 11.5px;
    }

    .ev-meet-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 10px;
        background: #2563eb;
        color: #ffffff;
        font-size: 13px;
        font-weight: 750;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        transition: all .15s ease;
    }

    .ev-meet-btn:hover {
        background: #1d4ed8;
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
    }

    /* DETAILS GRID */
    .ev-details-section-title {
        margin: 24px 0 14px;
        color: #0f172a;
        font-size: 16px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ev-details-section-title i,
    .ev-details-section-title svg {
        color: var(--ev-blue);
    }

    .ev-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .ev-details-item {
        min-width: 0;
        padding: 14px 16px;
        border: 1px solid #e5eaf2;
        border-radius: 12px;
        background: #f8fafc;
    }

    .ev-details-item small {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 10px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .ev-details-item strong {
        display: block;
        color: #0f172a;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.6;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .ev-details-full-description {
        padding: 18px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e5eaf2;
        color: #334155;
        font-size: 13.5px;
        line-height: 1.85;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .ev-details-hint {
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid #e5eaf2;
        color: #64748b;
        font-size: 11.5px;
        text-align: center;
    }

    /* ==========================================
       RESPONSIVE BREAKPOINTS
    ========================================== */
    @media (max-width: 1100px) {
        .tln-events-container {
            padding: 0 24px;
        }

        .tln-events .ev-hero {
            padding: 32px 28px;
        }

        .tln-events .ev-main-layout {
            grid-template-columns: 250px minmax(0, 1fr);
            gap: 24px;
        }
    }

    @media (max-width: 900px) {
        .tln-events .ev-hero-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .tln-events .ev-hero-media-card {
            max-width: 100%;
        }

        .tln-events .ev-main-layout {
            grid-template-columns: 1fr;
            gap: 24px;
        }

        .tln-events .ev-sidebar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .tln-events .ev-sidebar-card {
            margin-bottom: 0;
        }

        .tln-events .ev-sidebar-card:first-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 680px) {
        .tln-events {
            padding-top: 16px;
        }

        .tln-events-container {
            padding: 0 16px;
        }

        .tln-events .ev-hero {
            padding: 24px 18px;
            border-radius: 18px;
            margin-bottom: 24px;
        }

        .tln-events .ev-hero h1 {
            font-size: 26px;
        }

        .tln-events .ev-hero-actions {
            flex-direction: column;
            width: 100%;
        }

        .tln-events .ev-hero-btn {
            width: 100%;
        }

        .tln-events .ev-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .tln-events .ev-banner {
            height: 150px;
        }

        .tln-events .ev-sidebar {
            grid-template-columns: 1fr;
        }

        .tln-events .ev-sidebar-card:first-child {
            grid-column: auto;
        }

        .tln-events .ev-meta {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
        }

        .ev-details-modal {
            padding: 10px;
        }

        .ev-details-dialog {
            border-radius: 16px;
        }

        .ev-details-banner {
            height: 190px;
        }

        .ev-details-content {
            padding: 20px 16px;
        }

        .ev-details-content h2 {
            font-size: 21px;
        }

        .ev-details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="tln-events">

    {{-- HERO SECTION --}}
    <div class="tln-events-container">
        <section class="ev-hero">
            <div class="ev-hero-grid">

                {{-- Left Text Column --}}
                <div class="ev-hero-copy">
                    <span class="ev-eyebrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                        <span>Tech Leaders Network • Summits &amp; Community</span>
                    </span>

                    <h1>
                        Connect, Learn &amp; Lead at
                        <span class="ev-highlight">Premier Tech Summits</span>
                    </h1>

                    <p>
                        Explore industry conferences, expert-led workshops, hackathons, and executive networking sessions designed for technology leaders, founders, and professionals worldwide.
                    </p>

                    <div class="ev-hero-pills">
                        <span class="ev-hero-pill">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M7 8h10M7 12h10M7 16h10"/></svg>
                            <span>Major Summits</span>
                        </span>
                        <span class="ev-hero-pill">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            <span>Hands-on Workshops</span>
                        </span>
                        <span class="ev-hero-pill">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <span>Executive Meets</span>
                        </span>
                       
                    </div>

                    <div class="ev-hero-actions">
                        <a href="#events-list" class="ev-hero-btn ev-hero-btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                            <span>Explore All Events</span>
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['tab' => 'upcoming']) }}" class="ev-hero-btn ev-hero-btn-ghost">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>View Upcoming Schedule</span>
                        </a>
                    </div>
                </div>

                {{-- Right Media Column with Generated Conference Visual --}}
                <div class="ev-hero-media-wrap">
                    <div class="ev-hero-media-card">
                        <img
                            src="{{ asset('assets/img/opop.webp') }}"
                            alt="Tech Leaders Network Global Innovation Summit"
                            loading="eager"
                        >
                    </div>
                </div>

            </div>
        </section>
    </div>

    {{-- MAIN CONTENT AREA --}}
    <div class="tln-events-container">
        <div class="ev-main-layout">

            {{-- LEFT SIDEBAR --}}
            <aside class="ev-sidebar">

                {{-- Tab Switcher --}}
                <section class="ev-sidebar-card">
                    <h2 class="ev-sidebar-title">
                        {{ $tab === 'past' ? 'Past Events' : 'Upcoming Events' }}
                    </h2>

                    <p class="ev-sidebar-description">
                        Discover experiences that help you learn, connect, and advance.
                    </p>

                    <div class="ev-sidebar-tabs">
                        <a
                            href="{{ request()->fullUrlWithQuery(['tab' => 'upcoming', 'page' => null]) }}"
                            class="{{ $tab !== 'past' ? 'active' : '' }}"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>Upcoming</span>
                        </a>

                        <a
                            href="{{ request()->fullUrlWithQuery(['tab' => 'past', 'page' => null]) }}"
                            class="{{ $tab === 'past' ? 'active' : '' }}"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span>Past Events</span>
                        </a>
                    </div>
                </section>

                {{-- Search and Filters --}}
                <section class="ev-sidebar-card">
                    <div class="ev-filter-heading">
                        <h3>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/><line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/></svg>
                            <span>Filters</span>
                        </h3>

                        @if($hasFilters)
                            <a href="{{ url()->current() }}?tab={{ $tab }}">Reset</a>
                        @endif
                    </div>

                    <form method="GET" action="{{ url()->current() }}">
                        <input type="hidden" name="tab" value="{{ $tab }}">

                        <label class="ev-label" for="ev-search">Search events</label>
                        <div class="ev-field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input
                                id="ev-search"
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Search by name, topic..."
                            >
                        </div>

                        <label class="ev-label" for="ev-filter-category">Category</label>
                        <div class="ev-field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            <select id="ev-filter-category" name="category">
                                <option value="">All categories</option>
                                @foreach($categories as $key => $label)
                                    <option
                                        value="{{ $key }}"
                                        @selected($currentCategory === $key)
                                    >
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <label class="ev-label" for="ev-filter-date">Date Range</label>
                        <div class="ev-field">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <select id="ev-filter-date" name="date">
                                <option value="">Any date</option>
                                <option value="today" @selected(request('date') === 'today')>
                                    Today
                                </option>
                                <option value="week" @selected(request('date') === 'week')>
                                    This week
                                </option>
                                <option value="month" @selected(request('date') === 'month')>
                                    This month
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="ev-filter-submit">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:15px;height:15px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <span>Apply Filters</span>
                        </button>
                    </form>
                </section>

                {{-- Quick Category Browser --}}
                <section class="ev-sidebar-card">
                    <h3 class="ev-sidebar-title" style="font-size:14.5px;">Browse by Category</h3>
                    <div class="ev-cat-list">
                        <a
                            href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}"
                            class="ev-cat-item {{ empty($currentCategory) ? 'active' : '' }}"
                        >
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>All Categories</span>
                        </a>
                        @foreach(array_slice($categories, 0, 7) as $catKey => $catName)
                            <a
                                href="{{ request()->fullUrlWithQuery(['category' => $catKey, 'page' => null]) }}"
                                class="ev-cat-item {{ $currentCategory === $catKey ? 'active' : '' }}"
                            >
                                {!! $catSvg($catKey) !!}
                                <span>{{ $catName }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>

            </aside>

            {{-- RIGHT CONTENT --}}
            <main class="ev-main-content">
                <div class="ev-content-heading">
                    <div>
                        <span class="ev-section-eyebrow">COMMUNITY &amp; INDUSTRY</span>
                        <h2>
                            {{ $tab === 'past' ? 'Past Events' : 'Upcoming Events' }}
                        </h2>
                        <p>
                            Discover experiences that help you learn, connect, and grow.
                        </p>
                    </div>

                    @if($events->count())
                        <div class="ev-results-count">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <span>Showing <strong>{{ $events->count() }}</strong> {{ Str::plural('event', $events->count()) }}</span>
                        </div>
                    @endif
                </div>

                @if($events->count())
                    <div class="ev-grid" id="events-list">
                        @foreach($events as $event)
                            @php
                                $categoryKey = $event->category ?? '';

                                $categoryLabel = $categories[$categoryKey]
                                    ?? Str::headline($categoryKey ?: 'Event');

                                $formatKey = $event->format ?? 'offline';

                                $formatLabel = [
                                    'online' => 'Online event',
                                    'offline' => 'In-person event',
                                    'hybrid' => 'Hybrid event',
                                ][$formatKey] ?? Str::headline($formatKey);

                                /*
                                 * GOOGLE MEET SUPPORT:
                                 * Read the saved meeting URL from the event.
                                 */
                                $meetingUrl = trim((string) ($event->meeting_link ?? ''));

                                $eventLocation = $formatKey === 'online'
                                    ? (
                                        !empty($event->online_platform)
                                            ? Str::headline($event->online_platform)
                                            : 'Online Event'
                                    )
                                    : ($event->location ?: (
                                        $formatKey === 'hybrid'
                                            ? 'Online and in-person'
                                            : 'Location to be announced'
                                    ));

                                $statusLabel = $event->status ?: 'published';

                                $startDate = $event->start_date
                                    ? Carbon::parse($event->start_date)
                                    : null;

                                $endDate = $event->end_date
                                    ? Carbon::parse($event->end_date)
                                    : null;

                                $startTime = $event->start_time
                                    ? Carbon::parse($event->start_time)
                                    : null;

                                $endTime = $event->end_time
                                    ? Carbon::parse($event->end_time)
                                    : null;

                                $description = $event->short_description
                                    ?: Str::limit(
                                        strip_tags($event->description ?? ''),
                                        160
                                    );

                                $cardBanner = $event->banner_url ?: $fallbackImageFor($categoryKey);

                                $registrationDeadline = $event->registration_deadline ?? null;
                                $maxParticipants = $event->max_participants ?? null;
                                $organizerName = $event->organizer_name ?? null;
                                $organizerType = $event->organizer_type ?? null;
                                $certificateAvailable = $event->certificate_available ?? null;

                                $certificateText = in_array(
                                    strtolower((string) $certificateAvailable),
                                    ['1', 'yes', 'true', 'available'],
                                    true
                                ) ? 'Available' : 'Not specified / unavailable';
                            @endphp

                            <article
                                class="ev-card"
                                role="button"
                                tabindex="0"
                                aria-label="View full details for {{ $event->name }}"
                                data-ev-card
                            >
                                {{-- EVENT BANNER --}}
                                <div class="ev-banner">
                                    <img
                                        src="{{ $cardBanner }}"
                                        alt="{{ $event->name }}"
                                        loading="lazy"
                                    >

                                    <div class="ev-banner-shade"></div>

                                    @if($startDate)
                                        <div class="ev-date-badge">
                                            <small>{{ $startDate->format('M') }}</small>
                                            <strong>{{ $startDate->format('d') }}</strong>
                                            <span>{{ $startDate->format('Y') }}</span>
                                        </div>
                                    @endif

                                    <div class="ev-top-badges">
                                        <span class="ev-badge category">
                                            {!! $catSvg($categoryKey) !!}
                                            <span>{{ $categoryLabel }}</span>
                                        </span>

                                        <span class="ev-badge free">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:11px;height:11px"><polyline points="20 6 9 17 4 12"/></svg>
                                            <span>Free</span>
                                        </span>
                                    </div>
                                </div>

                                {{-- CARD SUMMARY --}}
                                <div class="ev-card-body">
                                    <h3>{{ $event->name }}</h3>

                                    @if($description)
                                        <p class="ev-description">{{ $description }}</p>
                                    @endif

                                    <div class="ev-meta">
                                        <div class="ev-meta-item">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            <div>
                                                <small>Start date</small>
                                                <strong>
                                                    {{ $startDate ? $startDate->format('d M Y') : 'To be announced' }}
                                                </strong>
                                            </div>
                                        </div>

                                        <div class="ev-meta-item">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            <div>
                                                <small>Start time</small>
                                                <strong>
                                                    {{ $startTime ? $startTime->format('h:i A') : 'To be announced' }}
                                                </strong>
                                            </div>
                                        </div>

                                        <div class="ev-meta-item">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            <div>
                                                <small>Location</small>
                                                <strong>{{ $eventLocation }}</strong>
                                            </div>
                                        </div>

                                        <div class="ev-meta-item">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                            <div>
                                                <small>Ends</small>
                                                <strong>
                                                    @if($endDate)
                                                        {{ $endDate->format('d M Y') }}
                                                        @if($endTime)
                                                            - {{ $endTime->format('h:i A') }}
                                                        @endif
                                                    @else
                                                        To be announced
                                                    @endif
                                                </strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ev-card-footer">
                                        <span class="ev-format">
                                            @if($formatKey === 'online')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2" ry="2"/></svg>
                                            @elseif($formatKey === 'hybrid')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                                            @else
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            @endif
                                            <span>{{ $formatLabel }}</span>
                                        </span>

                                        <span class="ev-status {{ strtolower($statusLabel) === 'cancelled' ? 'cancelled' : '' }}">
                                            {{ Str::headline($statusLabel) }}
                                        </span>

                                        <span class="ev-cta-link">
                                            <span>Details</span>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </span>
                                    </div>
                                </div>

                                {{-- FULL DETAILS SOURCE FOR POPUP --}}
                                <div class="ev-modal-content-source" hidden>
                                    <div class="ev-details-banner">
                                        <img loading="lazy" decoding="async" src="{{ $cardBanner }}" alt="{{ $event->name }}">
                                    </div>

                                    <div class="ev-details-content">
                                        <div class="ev-details-badges">
                                            <span class="ev-details-label">
                                                {!! $catSvg($categoryKey) !!}
                                                <span>{{ $categoryLabel }}</span>
                                            </span>

                                            <span class="ev-details-free">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:12px;height:12px"><polyline points="20 6 9 17 4 12"/></svg>
                                                <span>Free Event</span>
                                            </span>
                                        </div>

                                        <h2>{{ $event->name }}</h2>

                                        <p class="ev-details-description">
                                            {{ $event->short_description ?: 'No short description provided.' }}
                                        </p>

                                        {{-- GOOGLE MEET CALLOUT BANNER --}}
                                        @if(in_array($formatKey, ['online', 'hybrid']) && $meetingUrl !== '')
                                            <div class="ev-meet-callout">
                                                <div class="ev-meet-info">
                                                    <div class="ev-meet-icon">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:20px;height:20px"><path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2" ry="2"/></svg>
                                                    </div>
                                                    <div class="ev-meet-text">
                                                        <strong>Google Meet Session</strong>
                                                        <span>Live interactive video meeting</span>
                                                    </div>
                                                </div>

                                                <a
                                                    href="{{ $meetingUrl }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="ev-meet-btn"
                                                    aria-label="Join Google Meet in a new tab"
                                                >
                                                    <span>Join Google Meet</span>
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px"><path d="M7 17 17 7M7 7h10v10"/></svg>
                                                </a>
                                            </div>
                                        @endif

                                        <h3 class="ev-details-section-title">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                            <span>Event Information</span>
                                        </h3>

                                        <div class="ev-details-grid">
                                            <div class="ev-details-item">
                                                <small>Start Date</small>
                                                <strong>{{ $startDate ? $startDate->format('l, d F Y') : 'To be announced' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>End Date</small>
                                                <strong>{{ $endDate ? $endDate->format('l, d F Y') : 'To be announced' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Start Time</small>
                                                <strong>{{ $startTime ? $startTime->format('h:i A') : 'To be announced' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>End Time</small>
                                                <strong>{{ $endTime ? $endTime->format('h:i A') : 'To be announced' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Event Format</small>
                                                <strong>{{ $formatLabel }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Location / Venue</small>
                                                <strong>{{ $eventLocation }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Registration Deadline</small>
                                                <strong>
                                                    @if($registrationDeadline)
                                                        {{ Carbon::parse($registrationDeadline)->format('d M Y, h:i A') }}
                                                    @else
                                                        Not specified
                                                    @endif
                                                </strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Maximum Participants</small>
                                                <strong>{{ $maxParticipants ?: 'Not specified' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Organizer</small>
                                                <strong>{{ $organizerName ?: 'Tech Leaders Network' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Organizer Type</small>
                                                <strong>{{ $organizerType ? Str::headline($organizerType) : 'Not specified' }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Certificate</small>
                                                <strong>{{ $certificateText }}</strong>
                                            </div>

                                            <div class="ev-details-item">
                                                <small>Event Status</small>
                                                <strong>{{ Str::headline($statusLabel) }}</strong>
                                            </div>
                                        </div>

                                        <h3 class="ev-details-section-title">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><line x1="21" y1="10" x2="3" y2="10"/><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="14" x2="3" y2="14"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
                                            <span>Full Event Description</span>
                                        </h3>

                                        <div class="ev-details-full-description">{{ trim(strip_tags($event->description ?? '')) ?: 'No additional description provided.' }}</div>

                                        @if($event->short_description)
                                            <h3 class="ev-details-section-title">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:16px;height:16px"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                                <span>Summary</span>
                                            </h3>
                                            <div class="ev-details-full-description">{{ $event->short_description }}</div>
                                        @endif

                                        <div class="ev-details-hint">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:13px;height:13px;display:inline-block;vertical-align:middle;margin-right:4px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                            Click outside this window or press Escape to close.
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($events->hasPages())
                        <div class="ev-pagination">
                            {{ $events->withQueryString()->links('vendor.pagination.tl') }}
                        </div>
                    @endif

                @else
                    <div class="ev-empty">
                        <div class="ev-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:28px;height:28px"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/><line x1="10" y1="14" x2="14" y2="18"/><line x1="14" y1="14" x2="10" y2="18"/></svg>
                        </div>

                        <h3>
                            {{ $tab === 'past' ? 'No past events found' : 'No events found' }}
                        </h3>

                        <p>
                            @if($hasFilters)
                                Try changing your search or filters to find other events.
                            @else
                                There are no {{ $tab === 'past' ? 'past' : 'upcoming' }}
                                events available for your portal right now.
                                Please check back soon.
                            @endif
                        </p>

                        @if($hasFilters)
                            <div style="margin-top: 18px;">
                                <a href="{{ url()->current() }}?tab={{ $tab }}" class="ev-hero-btn ev-hero-btn-primary" style="height: 38px; padding: 0 18px; font-size: 12.5px; display: inline-flex;">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:14px;height:14px"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                                    <span>Reset Filters</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>

{{-- SHARED EVENT DETAILS POPUP --}}
<div
    class="ev-details-modal"
    id="ev-details-modal"
    aria-hidden="true"
>
    <div
        class="ev-details-dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="ev-modal-title"
    >
        <button
            type="button"
            class="ev-details-close"
            id="ev-details-close"
            aria-label="Close event details"
        >
            &times;
        </button>

        <div id="ev-details-modal-body"></div>
    </div>
</div>

<script>
(function () {
    'use strict';

    function initializeEventPopup() {
        const modal = document.getElementById('ev-details-modal');
        const modalBody = document.getElementById('ev-details-modal-body');
        const closeButton = document.getElementById('ev-details-close');

        if (!modal || !modalBody || !closeButton) {
            return;
        }

        if (modal.dataset.initialized === 'true') {
            return;
        }
        modal.dataset.initialized = 'true';

        // Move the modal to <body> so parent containers cannot clip or hide it
        if (modal.parentElement !== document.body) {
            document.body.appendChild(modal);
        }

        let previousBodyOverflow = '';
        let activeCard = null;

        function openEventCard(card) {
            if (!card) {
                return;
            }

            const source = card.querySelector('.ev-modal-content-source');

            if (!source) {
                console.warn('Event popup content was not found for this card.');
                return;
            }

            activeCard = card;

            // Copy only the children, not the hidden source container
            const fragment = document.createDocumentFragment();

            Array.from(source.children).forEach(function (child) {
                const copy = child.cloneNode(true);
                copy.hidden = false;
                copy.removeAttribute('hidden');
                fragment.appendChild(copy);
            });

            modalBody.replaceChildren(fragment);

            const title = modalBody.querySelector('h2');

            if (title) {
                title.id = 'ev-modal-title';

                modal.querySelector('.ev-details-dialog')
                    .setAttribute('aria-labelledby', 'ev-modal-title');
            }

            // Always start at the top of the popup
            const dialog = modal.querySelector('.ev-details-dialog');

            if (dialog) {
                dialog.scrollTop = 0;
            }

            previousBodyOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');

            closeButton.focus();
        }

        function closeEventModal() {
            if (!modal.classList.contains('is-open')) {
                return;
            }

            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = previousBodyOverflow;
            modalBody.replaceChildren();

            const focusTarget = activeCard;
            activeCard = null;

            if (focusTarget && document.contains(focusTarget)) {
                focusTarget.focus();
            }
        }

        // Open popup when a card is clicked
        document.querySelectorAll('[data-ev-card]').forEach(function (card) {
            if (card.dataset.popupBound === 'true') {
                return;
            }

            card.dataset.popupBound = 'true';

            card.addEventListener('click', function (event) {
                if (
                    event.target instanceof Element &&
                    event.target.closest('a, button, input, select, textarea, label')
                ) {
                    return;
                }

                openEventCard(card);
            });

            card.addEventListener('keydown', function (event) {
                if (event.target !== card) {
                    return;
                }

                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    openEventCard(card);
                }
            });
        });

        closeButton.addEventListener('click', function (event) {
            event.preventDefault();
            closeEventModal();
        });

        // Close when clicking the dark backdrop only
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeEventModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (!modal.classList.contains('is-open')) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeEventModal();
                return;
            }

            // Keep Tab focus inside the popup
            if (event.key === 'Tab') {
                const items = Array.from(
                    modal.querySelectorAll(
                        'button:not([disabled]), a[href], input:not([disabled]), ' +
                        'select:not([disabled]), textarea:not([disabled]), ' +
                        '[tabindex]:not([tabindex="-1"])'
                    )
                );

                if (items.length === 0) {
                    event.preventDefault();
                    closeButton.focus();
                    return;
                }

                const first = items[0];
                const last = items[items.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeEventPopup,
            { once: true }
        );
    } else {
        initializeEventPopup();
    }
})();
</script>
@endsection