@extends('layouts.app')

@section('title', 'My Jobs')

@section('content')

<style>
    :root {
        --job-blue: #3376F2;
        --job-blue-dark: #245fd0;
        --job-blue-light: #eef4ff;
        --job-text: #172033;
        --job-muted: #64748b;
        --job-border: #e2e8f0;
        --job-bg: #f8fafc;

        /* Typography */
        --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;

        --fs-xs: 12px;
        --fs-sm: 13px;
        --fs-base: 14px;
        --fs-md: 16px;
        --fs-lg: 18px;
        --fs-xl: 22px;
        --fs-2xl: 28px;
        --fs-hero: 44px;

        --fw-regular: 400;
        --fw-medium: 500;
        --fw-semibold: 600;
        --fw-bold: 700;
    }

    * { box-sizing: border-box; }

    /* Stop iOS from auto-resizing text and kill horizontal scroll */
    html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }

    .jobs-page {
        background: #f8fafc;
        min-height: 100vh;
        color: var(--job-text);
        overflow-x: hidden;
        font-family: var(--font-sans);
        font-size: var(--fs-base);
        line-height: 1.6;
        font-weight: var(--fw-regular);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
        -webkit-tap-highlight-color: transparent;
    }

    .jobs-page *,
    .jobs-page button,
    .jobs-page input,
    .jobs-page select,
    .jobs-page textarea {
        font-family: var(--font-sans);
    }

    .jobs-page h1,
    .jobs-page h2,
    .jobs-page h3,
    .jobs-page p { margin-top: 0; }

    .jobs-page a,
    .jobs-page button { touch-action: manipulation; }

    .jobs-page img { max-width: 100%; }

    /* =========================================================
       HERO
    ========================================================= */

    .jobs-hero {
        background: linear-gradient(180deg, #f5f8ff 0%, #f5f8ff 55%, #ffffff 100%);
        border-bottom: 1px solid #eef2f7;
        overflow: hidden;
    }

    .hero-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 56px 24px 52px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: center;
    }

    .hero-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        min-width: 0;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(219, 234, 254, .75);
        color: #1d4ed8;
        padding: 8px 16px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        font-weight: var(--fw-bold);
        line-height: 1;
        letter-spacing: .06em;
        margin-bottom: 20px;
    }

    .hero-badge svg { width: 14px; height: 14px; }

    .hero-title {
        margin: 0 0 18px;
        max-width: 540px;
        font-size: var(--fs-hero);
        line-height: 1.15;
        letter-spacing: -.03em;
        font-weight: var(--fw-bold);
        color: #0f172a;
    }

    .hero-title span { display: block; color: #2563eb; }

    .hero-description {
        max-width: 480px;
        margin: 0 0 28px;
        color: #64748b;
        font-size: var(--fs-md);
        line-height: 1.7;
    }

    .hero-buttons { display: flex; flex-wrap: wrap; gap: 12px; }

    .hero-primary-btn,
    .hero-secondary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 0 22px;
        border-radius: 10px;
        text-decoration: none;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        line-height: 1;
        transition: .2s ease;
    }

    .hero-primary-btn {
        color: #fff;
        background: #2563eb;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .18);
    }

    .hero-primary-btn:hover { background: #1d4ed8; color: #fff; transform: translateY(-1px); }

    .hero-secondary-btn { color: #475569; background: #fff; border: 1px solid #e2e8f0; }
    .hero-secondary-btn:hover { color: #2563eb; border-color: #93c5fd; }

    .hero-image-wrap {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        max-width: 540px;
        margin-left: auto;
        min-height: 260px;
    }

    /* ".jobs-page" prefix beats ".jobs-page img { max-width:100% }" */
    .jobs-page .hero-image {
        width: 100%;
        max-width: 480px;
        height: auto;
        object-fit: contain;
        border-radius: 16px;
        filter: drop-shadow(0 18px 35px rgba(51, 118, 242, .10));
    }

    .floating-card {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border-radius: 12px;
        padding: 10px 14px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .10);
        border: 1px solid #f1f5f9;
    }

    .floating-card-one   { top: 12px;    left: 0; }
    .floating-card-two   { top: 96px;    right: 0; }
    .floating-card-three { bottom: 15px; left: -5px; }

    .floating-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: var(--fs-base);
        flex-shrink: 0;
    }

    .floating-icon-blue   { background: #eaf2ff; color: #2563eb; }
    .floating-icon-purple { background: #f3e8ff; color: #7c3aed; }
    .floating-icon-green  { background: #ecfdf5; color: #059669; }

    .floating-title { margin: 0; color: #1e293b; font-size: var(--fs-sm); line-height: 1.3; font-weight: var(--fw-semibold); }
    .floating-subtitle { margin: 2px 0 0; color: #94a3b8; font-size: var(--fs-xs); line-height: 1.3; }

    /* =========================================================
       MAIN
    ========================================================= */

    .jobs-container { max-width: 1180px; margin: 0 auto; padding: 36px 24px 64px; }

    .jobs-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 28px;
        align-items: start;
    }

    .jobs-main { min-width: 0; }

    #job-list { scroll-margin-top: 20px; }

    /* =========================================================
       JOB SECTION HEADER
    ========================================================= */

    .jobs-list-header {
        position: relative;
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
    }

    .jobs-list-header > div { text-align: center; }

    .jobs-list-title {
        margin: 0;
        color: #0f172a;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.015em;
    }

    .jobs-list-subtitle { margin: 6px 0 0; color: #94a3b8; font-size: var(--fs-sm); line-height: 1.5; }

    .jobs-count {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 30px;
        padding: 0 12px;
        border-radius: 999px;
        background: #eef4ff;
        border: 1px solid #dbeafe;
        color: #2563eb;
        font-size: var(--fs-sm);
        font-weight: var(--fw-bold);
    }

    /* =========================================================
       SEARCH
    ========================================================= */

    .jobs-search-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
    }

    .jobs-search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 170px 150px auto auto;
        gap: 10px;
        align-items: center;
    }

    .jobs-search-input-wrap { position: relative; min-width: 0; }

    .jobs-search-input-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: var(--fs-base);
        pointer-events: none;
    }

    .jobs-search-input,
    .jobs-search-select {
        width: 100%;
        height: 42px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background-color: #fff;
        color: #172033;
        font-family: inherit;
        font-size: var(--fs-base);
        font-weight: var(--fw-regular);
        outline: none;
        transition: .2s ease;
        -webkit-appearance: none;
        appearance: none;
    }

    .jobs-search-input { padding: 0 12px 0 38px; }

    .jobs-search-input::placeholder { color: #94a3b8; opacity: 1; }

    .jobs-search-select {
        padding: 0 32px 0 12px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        text-overflow: ellipsis;
    }

    .jobs-search-input:focus,
    .jobs-search-select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    }

    .jobs-search-btn,
    .jobs-clear-btn {
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        transition: .2s ease;
        white-space: nowrap;
        font-family: inherit;
    }

    .jobs-search-btn { padding: 0 20px; border: 0; background: #3376f2; color: #fff; cursor: pointer; }
    .jobs-search-btn:hover { background: #245fd0; }

    .jobs-clear-btn {
        padding: 0 16px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        text-decoration: none;
    }

    .jobs-clear-btn:hover { background: #f8fafc; color: #2563eb; border-color: #bfdbfe; }

    .jobs-search-result { margin-top: 10px; padding: 0 4px; color: #94a3b8; font-size: var(--fs-sm); word-break: break-word; }
    .jobs-search-result strong { color: #64748b; font-weight: var(--fw-semibold); }

    .active-filter-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 6px;
        padding: 5px 10px;
        border-radius: 999px;
        background: #eef4ff;
        color: #2563eb;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
    }

    /* =========================================================
       JOB CARD
    ========================================================= */

    .employer-job-card {
        position: relative;
        z-index: 1;
        background: #fff;
        border: 1px solid #dfe6ef;
        border-radius: 16px;
        margin-bottom: 16px;
        overflow: visible;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .employer-job-card:hover { border-color: #cbd9ee; box-shadow: 0 8px 25px rgba(15, 23, 42, .06); }

    /* Card with an open 3-dot menu sits above the cards below it */
    .employer-job-card.menu-open { z-index: 300; }

    .employer-job-card-inner { padding: 22px 24px 20px; }

    .job-card-top { position: relative; display: flex; justify-content: space-between; gap: 16px; }

    .job-main-info { min-width: 0; flex: 1; }

    .job-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
        padding-right: 52px;
    }

    .job-card-title {
        margin: 0;
        color: #111827;
        font-size: var(--fs-lg);
        line-height: 1.35;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    /* EMPLOYMENT TYPE */

    .job-type {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 26px;
        padding: 0 12px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .job-type-full-time  { background: #eaf2ff; color: #2563eb; border-color: #bfdbfe; }
    .job-type-part-time  { background: #f5f3ff; color: #7c3aed; border-color: #ddd6fe; }
    .job-type-contract   { background: #fff7ed; color: #c2410c; border-color: #fed7aa; }
    .job-type-freelance  { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
    .job-type-internship { background: #fdf4ff; color: #a21caf; border-color: #f5d0fe; }
    .job-type-temporary  { background: #fffbeb; color: #b45309; border-color: #fde68a; }
    .job-type-default    { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }

    /* COMPANY / LOCATION */

    .job-company-location {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #64748b;
        font-size: var(--fs-base);
        margin-bottom: 10px;
    }

    .job-company-location i { color: #64748b; font-size: var(--fs-base); }

    .job-company-name { font-weight: var(--fw-semibold); color: #475569; word-break: break-word; }

    .startup-job-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        margin-left: 2px;
        border-radius: 999px;
        background: #eef4ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
    }

    .startup-job-badge i { color: #2563eb; font-size: var(--fs-xs); }

    .job-separator { color: #cbd5e1; }
    .job-location { color: #64748b; font-weight: var(--fw-medium); }

    .job-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 18px;
        color: #64748b;
        font-size: var(--fs-sm);
    }

    .job-meta-item { display: inline-flex; align-items: center; gap: 6px; }
    .job-meta-item i { color: #94a3b8; font-size: var(--fs-sm); }

    /* THREE DOT MENU */

    .job-menu-wrap { position: absolute; top: 0; right: 0; z-index: 50; }

    .job-menu-toggle {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        border: 1px solid #bfdbfe;
        background: #eef6ff;
        color: #2563eb;
        cursor: pointer;
        font-size: var(--fs-lg);
        transition: .2s ease;
    }

    .job-menu-toggle:hover,
    .job-menu-toggle:focus {
        background: #dbeafe;
        border-color: #60a5fa;
        color: #1d4ed8;
        outline: none;
        transform: translateY(-1px);
    }

    .job-menu {
        position: absolute;
        top: 48px;
        right: 0;
        width: 220px;
        max-width: calc(100vw - 40px);
        padding: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, .13);
        display: none;
        z-index: 100;
    }

    .job-menu.show { display: block; }

    .job-menu-item {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 40px;
        padding: 9px 12px;
        border: 0;
        border-radius: 9px;
        background: transparent;
        color: #475569;
        text-decoration: none;
        font-family: inherit;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
        cursor: pointer;
        text-align: left;
        transition: .15s ease;
    }

    .job-menu-item:hover { background: #f8fafc; color: #2563eb; }
    .job-menu-item i { width: 18px; color: #64748b; font-size: var(--fs-md); }
    .job-menu-item:hover i { color: #2563eb; }

    .job-menu-divider { height: 1px; background: #eef2f7; margin: 6px 2px; }

    .job-menu-item.danger { color: #dc2626; }
    .job-menu-item.danger i { color: #dc2626; }
    .job-menu-item.danger:hover { background: #fef2f2; color: #b91c1c; }

    /* JOB STATS */

    .job-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .job-stat {
        min-height: 64px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        min-width: 0;
    }

    .job-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: var(--fs-md);
    }

    .job-stat-blue .job-stat-icon   { background: #eaf2ff; color: #2563eb; }
    .job-stat-green .job-stat-icon  { background: #ecfdf5; color: #059669; }
    .job-stat-orange .job-stat-icon { background: #fff7ed; color: #ea580c; }

    .job-stat-number { display: block; color: #172033; font-size: var(--fs-lg); line-height: 1.1; font-weight: var(--fw-bold); }
    .job-stat-label { display: block; margin-top: 4px; color: #94a3b8; font-size: var(--fs-xs); line-height: 1.2; }

    /* CARD FOOTER */

    .job-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-top: 18px;
    }

    .job-status-area { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }

    .job-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
    }

    .job-status-active { color: #047857; background: #ecfdf5; }
    .job-status-closed { color: #64748b; background: #f1f5f9; }

    .status-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; }

    .job-posted-time { color: #94a3b8; font-size: var(--fs-sm); }

    .job-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }

    .job-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 16px;
        border-radius: 9px;
        font-family: inherit;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: .18s ease;
    }

    .job-view-btn { color: #2563eb; background: #eef4ff; border: 1px solid #dbeafe; }
    .job-view-btn:hover { background: #dbeafe; color: #1d4ed8; }

    .job-applicants-btn { color: #fff; background: #2563eb; border: 1px solid #2563eb; }
    .job-applicants-btn:hover { background: #1d4ed8; color: #fff; }

    /* EMPTY */

    .jobs-empty {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 56px 24px;
        text-align: center;
    }

    .jobs-empty-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #eef4ff;
        color: #3376f2;
        font-size: 24px;
    }

    .jobs-empty h3 { margin: 0 0 8px; font-size: var(--fs-xl); line-height: 1.3; font-weight: var(--fw-bold); color: #172033; }

    .jobs-empty p {
        margin: 0 auto 22px;
        max-width: 420px;
        color: #94a3b8;
        font-size: var(--fs-base);
        line-height: 1.7;
    }

    .jobs-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 22px;
        border-radius: 10px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
    }

    .jobs-primary-btn:hover { background: #1d4ed8; color: #fff; }

    /* PAGINATION */

    .jobs-pagination { margin-top: 22px; }

    .jobs-pager {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 14px 18px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
    }

    .jobs-pager-info { margin: 0; color: #64748b; font-size: var(--fs-base); }
    .jobs-pager-info strong { color: #172033; font-weight: var(--fw-bold); }

    .jobs-pager-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .jobs-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        text-decoration: none;
        transition: .18s ease;
    }

    a.jobs-page-link:hover { background: #eef4ff; border-color: #bfdbfe; color: #2563eb; }
    a.jobs-page-link:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }

    .jobs-page-link.is-active {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .28);
    }

    .jobs-page-link.is-disabled { opacity: .45; cursor: not-allowed; background: #f8fafc; }
    .jobs-page-link.is-dots { border-color: transparent; background: transparent; min-width: 24px; padding: 0 4px; }

    /* =========================================================
       SIDEBAR
    ========================================================= */

    .jobs-sidebar { display: flex; flex-direction: column; gap: 20px; min-width: 0; }

    .sidebar-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #3376f2 0%, #5366df 100%);
        border-radius: 18px;
        padding: 28px;
        color: #fff;
        min-height: 190px;
    }

    .sidebar-cta::before {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        right: -35px;
        bottom: -55px;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
    }

    .sidebar-cta::after {
        content: "";
        position: absolute;
        width: 95px;
        height: 95px;
        right: -20px;
        top: 20px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .sidebar-cta-content { position: relative; z-index: 2; }

    .sidebar-cta h3 { margin: 0 0 8px; font-size: var(--fs-xl); line-height: 1.3; font-weight: var(--fw-bold); color: #fff; }

    .sidebar-cta p {
        margin: 0 0 20px;
        max-width: 250px;
        font-size: var(--fs-base);
        line-height: 1.65;
        color: rgba(255,255,255,.88);
    }

    .sidebar-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        background: #fff;
        color: #2563eb;
        border-radius: 10px;
        padding: 0 18px;
        text-decoration: none;
        font-size: var(--fs-sm);
        font-weight: var(--fw-bold);
    }

    .sidebar-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; }

    .sidebar-card-title { margin: 0 0 18px; color: #172033; font-size: var(--fs-lg); line-height: 1.3; font-weight: var(--fw-bold); }

    .sidebar-list { display: flex; flex-direction: column; gap: 14px; }

    .sidebar-list-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #64748b;
        font-size: var(--fs-base);
        line-height: 1.5;
    }

    .sidebar-check {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #10b981;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .hiring-flow { display: flex; flex-direction: column; gap: 14px; }

    .hiring-step { display: flex; align-items: center; gap: 12px; color: #64748b; font-size: var(--fs-base); }

    .hiring-number {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 1px solid #86efac;
        color: #059669;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: var(--fs-xs);
        font-weight: var(--fw-bold);
        flex-shrink: 0;
    }

    /* =========================================================
       MODAL
    ========================================================= */

    .job-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        font-family: var(--font-sans);
    }

    .job-modal.is-open { display: flex; }

    .job-modal-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, .58);
        -webkit-backdrop-filter: blur(4px);
        backdrop-filter: blur(4px);
    }

    .job-modal-card {
        position: relative;
        z-index: 2;
        width: min(720px, 100%);
        max-height: 88vh;
        max-height: 88dvh;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 30px 80px rgba(15, 23, 42, .24);
        color: var(--job-text);
        font-size: var(--fs-base);
        line-height: 1.6;
        animation: jobModalIn .18s ease;
    }

    .job-modal-card *,
    .job-modal-card button { font-family: var(--font-sans); }

    @keyframes jobModalIn {
        from { opacity: 0; transform: translateY(10px) scale(.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes jobSheetIn {
        from { transform: translateY(100%); }
        to   { transform: translateY(0); }
    }

    body.job-modal-open { overflow: hidden; }

    .job-modal-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 36px;
        height: 36px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 5;
    }

    .job-modal-close:hover { background: #f8fafc; color: #ef4444; border-color: #fecaca; }

    .job-modal-header {
        display: flex;
        gap: 16px;
        padding: 26px 60px 20px 26px;
        border-bottom: 1px solid #f1f5f9;
    }

    .job-modal-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: #eaf2ff;
        color: #3376f2;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .job-modal-header-content { min-width: 0; }

    .job-modal-title {
        margin: 8px 0 6px;
        color: #111827;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
        word-break: break-word;
    }

    .job-modal-company {
        margin: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        color: #64748b;
        font-size: var(--fs-base);
    }
    .job-modal-company i { margin-right: 0; }

    .job-modal-body { padding: 22px 26px 24px; }

    .job-modal-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }

    .job-modal-meta {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        background: #f8fafc;
        min-width: 0;
    }

    .job-modal-meta > i { color: #3376f2; font-size: var(--fs-md); width: 18px; flex-shrink: 0; margin-top: 2px; }
    .job-modal-meta > div { min-width: 0; }

    .job-modal-meta-label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.2;
        font-weight: var(--fw-semibold);
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .job-modal-meta-value {
        display: block;
        margin-top: 5px;
        color: #172033;
        font-size: var(--fs-base);
        line-height: 1.45;
        font-weight: var(--fw-semibold);
        word-break: break-word;
    }

    .job-modal-section { margin-top: 24px; }

    .job-modal-section-title { margin: 0 0 10px; color: #172033; font-size: var(--fs-md); line-height: 1.3; font-weight: var(--fw-bold); }

    .job-modal-description {
        color: #64748b;
        font-size: var(--fs-base);
        line-height: 1.75;
        white-space: pre-line;
        word-break: break-word;
    }

    .job-modal-skills { display: flex; flex-wrap: wrap; gap: 8px; }

    .job-modal-skill {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        background: #eef4ff;
        color: #2563eb;
        font-size: var(--fs-xs);
        line-height: 1.2;
        font-weight: var(--fw-semibold);
        border: 1px solid #dbeafe;
    }

    .job-modal-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 24px; }

    .job-modal-stat {
        padding: 14px;
        border-radius: 12px;
        background: #f8fafc;
        text-align: center;
        border: 1px solid #eef2f7;
    }

    .job-modal-stat strong { display: block; color: #172033; font-size: var(--fs-lg); line-height: 1.1; font-weight: var(--fw-bold); }
    .job-modal-stat span { display: block; margin-top: 5px; color: #94a3b8; font-size: var(--fs-xs); }

    .job-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 26px 22px;
        border-top: 1px solid #f1f5f9;
    }

    .job-modal-secondary,
    .job-modal-primary {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 0 18px;
        border-radius: 10px;
        font-family: inherit;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        text-decoration: none;
        cursor: pointer;
    }

    .job-modal-secondary { border: 1px solid #e2e8f0; background: #fff; color: #64748b; }
    .job-modal-secondary:hover { background: #f8fafc; color: #334155; }

    .job-modal-primary { border: 1px solid #2563eb; background: #2563eb; color: #fff; }
    .job-modal-primary:hover { background: #1d4ed8; color: #fff; }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    /* ---------- Tablet landscape ---------- */
    @media (max-width: 1080px) {
        .jobs-layout { grid-template-columns: 1fr; }
        .jobs-sidebar { display: grid; grid-template-columns: repeat(2, 1fr); align-items: start; }
        .sidebar-cta { grid-column: 1 / -1; }
    }

    @media (max-width: 1000px) {
        .jobs-search-form { grid-template-columns: minmax(0, 1fr) 160px 140px auto auto; }
    }

    /* ---------- Tablet portrait ---------- */
    @media (max-width: 900px) {
        .hero-inner { grid-template-columns: 1fr; gap: 32px; padding: 44px 24px 40px; }

        .hero-image-wrap { justify-content: center; min-height: 200px; margin: 0 auto; }

        .hero-left { align-items: center; text-align: center; }
        .hero-title { max-width: 100%; }
        .hero-description { text-align: center; max-width: 520px; }
        .hero-buttons { justify-content: center; }

        .jobs-search-form { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
        .jobs-search-input-wrap { grid-column: 1 / -1; }
        .jobs-search-btn,
        .jobs-clear-btn { width: 100%; }
    }

    /* ---------- Phones & small tablets ---------- */
    @media (max-width: 768px) {

        /* iOS Safari zooms the page on focus when input font-size < 16px */
        .jobs-page input,
        .jobs-page select,
        .jobs-page textarea,
        .jobs-search-input,
        .jobs-search-select {
            font-size: 16px !important;
        }

        .jobs-search-input,
        .jobs-search-select,
        .jobs-search-btn,
        .jobs-clear-btn {
            height: 46px;
        }

        .jobs-search-input { padding-left: 38px; }
        .jobs-search-input-wrap i { left: 14px; font-size: var(--fs-md); }

        .jobs-search-card { padding: 12px; border-radius: 14px; }

        .job-action-btn { font-size: var(--fs-base); min-height: 44px; padding: 0 16px; }

        /* Bigger tap targets in the 3-dot menu */
        .job-menu-toggle { width: 44px; height: 44px; }
        .job-menu { top: 52px; width: 230px; }
        .job-menu-item { min-height: 46px; padding: 10px 14px; }

        .jobs-primary-btn { min-height: 46px; padding: 0 22px; }

        .sidebar-cta-btn { min-height: 44px; padding: 0 20px; font-size: var(--fs-base); }

        .job-modal-close { width: 40px; height: 40px; }
        .job-modal-secondary,
        .job-modal-primary { min-height: 46px; }
    }

    /* ---------- Phones ---------- */
    @media (max-width: 700px) {
        .jobs-container { padding: 26px 16px 44px; }
        .hero-inner { padding: 34px 18px 32px; }
        .hero-title { font-size: 34px; }

        .jobs-sidebar { grid-template-columns: 1fr; }

        .jobs-list-header { padding: 0 48px; min-height: 54px; }
        .jobs-list-title { font-size: 20px; }

        .employer-job-card-inner { padding: 18px; }

        .job-stats { gap: 8px; }

        .job-card-footer { align-items: flex-start; flex-direction: column; }
        .job-actions { width: 100%; justify-content: flex-start; }
        .job-action-btn { flex: 1 1 0; }

        /* Pagination */
        .jobs-pager { flex-direction: column; align-items: center; }
        .jobs-page-text { display: none; }
        .jobs-page-link { min-width: 42px; height: 42px; padding: 0 8px; }

        /* Modal becomes a bottom sheet on phones */
        .job-modal { padding: 0; align-items: flex-end; }

        .job-modal-card {
            width: 100%;
            max-height: 92vh;
            max-height: 92dvh;
            border-radius: 20px 20px 0 0;
            border-bottom: 0;
            animation: jobSheetIn .22s ease;
        }
    }

    @media (max-width: 575px) {
        .hero-buttons { width: 100%; flex-direction: column; }
        .hero-primary-btn,
        .hero-secondary-btn { width: 100%; min-height: 48px; font-size: var(--fs-md); }

        .hero-image-wrap { min-height: 0; flex-direction: column; gap: 12px; }

        .jobs-page .hero-image { max-width: 300px; }

        /* Floating cards leave the image and stack neatly below it */
        .floating-card {
            position: static;
            transform: none;
            width: 100%;
            max-width: 340px;
        }

        .floating-title { font-size: var(--fs-base); }
        .floating-subtitle { font-size: var(--fs-xs); }
        .floating-icon { width: 38px; height: 38px; font-size: var(--fs-md); }

        .jobs-search-form { grid-template-columns: 1fr; }
        .jobs-search-input-wrap { grid-column: auto; }
        .jobs-search-btn,
        .jobs-clear-btn { width: 100%; }

        .job-modal-header { padding: 20px 56px 16px 18px; }
        .job-modal-body { padding: 18px; }
        .job-modal-meta-grid { grid-template-columns: 1fr; }
        .job-modal-footer {
            padding: 14px 18px calc(18px + env(safe-area-inset-bottom, 0px));
            flex-direction: column-reverse;
        }
        .job-modal-primary,
        .job-modal-secondary { width: 100%; }
    }

    @media (max-width: 450px) {
        .hero-title { font-size: 30px; }

        .employer-job-card { border-radius: 14px; }
        .employer-job-card-inner { padding: 16px; }

        .job-card-title { font-size: var(--fs-md); }

        /* 3 compact stat tiles in a row, icon on top */
        .job-stats { grid-template-columns: repeat(3, 1fr); }

        .job-stat {
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 6px;
            padding: 12px 6px;
        }

        .job-actions { flex-direction: column; align-items: stretch; }
        .job-action-btn { width: 100%; flex: none; }

        .job-modal-title { font-size: var(--fs-lg); }
        .job-modal-stats { gap: 8px; }
        .job-modal-stat { padding: 12px 6px; }

        .sidebar-card { padding: 20px; }
        .sidebar-cta { padding: 22px; }
    }

    @media (max-width: 360px) {
        .jobs-container { padding-left: 12px; padding-right: 12px; }
        .hero-title { font-size: 27px; }
        .job-title-row { padding-right: 46px; }
    }

    /* Notched iPhones in landscape */
    @supports (padding: max(0px)) {
        .jobs-container,
        .hero-inner {
            padding-left: max(16px, env(safe-area-inset-left));
            padding-right: max(16px, env(safe-area-inset-right));
        }
    }
</style>


<div class="jobs-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="jobs-hero">

    <div class="hero-inner">

        <div class="hero-left">

            <span class="hero-badge">
                <svg fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                </svg>
                BUILD YOUR NEXT TEAM
            </span>

            <h1 class="hero-title">
                Find Great Talent,
                <span>Build Your Team</span>
            </h1>

            <p class="hero-description">
                Create job opportunities, connect with qualified professionals,
                review applications, and build your team with confidence.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('employer.jobs.create') }}" class="hero-primary-btn">
                    <i class="bi bi-plus-lg"></i>
                    Create a Job
                </a>

                <a href="#job-list" class="hero-secondary-btn">
                    View My Jobs
                </a>
            </div>

        </div>


        <div class="hero-image-wrap">

            <img
                src="{{ asset('assets/img/45.webp') }}"
                alt="Manage employer jobs"
                class="hero-image"
                onerror="this.style.display='none'"
            >

            <div class="floating-card floating-card-one">
                <span class="floating-icon floating-icon-blue"><i class="bi bi-check-lg"></i></span>
                <div>
                    <p class="floating-title">Active Job Posts</p>
                    <p class="floating-subtitle">Reach qualified candidates</p>
                </div>
            </div>

            <div class="floating-card floating-card-two">
                <span class="floating-icon floating-icon-purple"><i class="bi bi-stars"></i></span>
                <div>
                    <p class="floating-title">Candidate Matching</p>
                    <p class="floating-subtitle">Find suitable professionals</p>
                </div>
            </div>

            <div class="floating-card floating-card-three">
                <span class="floating-icon floating-icon-green"><i class="bi bi-lightning-charge-fill"></i></span>
                <div>
                    <p class="floating-title">Faster Hiring</p>
                    <p class="floating-subtitle">Manage your hiring pipeline</p>
                </div>
            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     MAIN
====================================================== --}}

<div class="jobs-container" id="job-list">

    <div class="jobs-layout">


        {{-- =================================================
             JOB LIST
        ================================================== --}}

        <main class="jobs-main">


            {{-- JOB HEADER --}}

            <div class="jobs-list-header">

                <div>

                    <h2 class="jobs-list-title">My Job Postings</h2>

                    <p class="jobs-list-subtitle">

                        Manage your vacancies and hiring activity

                        @if(request()->hasAny(['search', 'employment_type', 'status']))
                            <span class="active-filter-badge">
                                <i class="bi bi-funnel-fill"></i>
                                Filtered Results
                            </span>
                        @endif

                    </p>

                </div>

                <span class="jobs-count">
                    {{ $jobs->total() ?? $jobs->count() }}
                </span>

            </div>



            {{-- SEARCH / FILTER --}}

            <div class="jobs-search-card">

                <form
                    action="{{ route('employer.jobs.index') }}"
                    method="GET"
                    class="jobs-search-form"
                    id="jobSearchForm"
                >

                    {{-- SEARCH --}}
                    <div class="jobs-search-input-wrap">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            name="search"
                            class="jobs-search-input"
                            value="{{ request('search') }}"
                            placeholder="Search jobs, skills, location..."
                            autocomplete="off"
                            autocapitalize="none"
                            autocorrect="off"
                            spellcheck="false"
                            enterkeyhint="search"
                        >

                    </div>


                    {{-- EMPLOYMENT TYPE --}}
                    <select name="employment_type" class="jobs-search-select">

                        <option value="">Employment Types</option>

                        <option value="full-time" {{ request('employment_type') === 'full-time' ? 'selected' : '' }}>Full Time</option>
                        <option value="part-time" {{ request('employment_type') === 'part-time' ? 'selected' : '' }}>Part Time</option>
                        <option value="contract" {{ request('employment_type') === 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="internship" {{ request('employment_type') === 'internship' ? 'selected' : '' }}>Internship</option>
                        <option value="freelance" {{ request('employment_type') === 'freelance' ? 'selected' : '' }}>Freelance</option>

                    </select>


                    {{-- STATUS --}}
                    <select name="status" class="jobs-search-select">

                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>

                    </select>


                    {{-- SEARCH BUTTON --}}
                    <button type="submit" class="jobs-search-btn">
                        <i class="bi bi-search"></i>
                        Search
                    </button>


                    {{-- CLEAR BUTTON --}}
                    @if(request()->hasAny(['search', 'employment_type', 'status']))
                        <a href="{{ route('employer.jobs.index') }}" class="jobs-clear-btn">
                            <i class="bi bi-x-lg"></i>
                            Clear
                        </a>
                    @endif

                </form>


                {{-- RESULT TEXT --}}
                @if(request()->hasAny(['search', 'employment_type', 'status']))

                    <div class="jobs-search-result">

                        Showing filtered results

                        @if(request('search'))
                            for "<strong>{{ request('search') }}</strong>"
                        @endif

                        @if(request('employment_type'))
                            · {{ ucwords(str_replace(['-', '_'], ' ', request('employment_type'))) }}
                        @endif

                        @if(request('status'))
                            · {{ ucfirst(request('status')) }}
                        @endif

                    </div>

                @endif

            </div>



            {{-- =================================================
                 JOB CARDS
            ================================================== --}}

            @forelse ($jobs as $job)

                @php

                    /* Helper: array or scalar -> clean string */
                    $toText = function ($value, $glue = ', ') {
                        $text = is_array($value)
                            ? implode($glue, array_map('strval', $value))
                            : (string) $value;

                        return trim($text);
                    };

                    /* Helper: array or JSON or delimited string -> skills array */
                    $toSkills = function ($raw) {

                        $clean = fn ($list) => collect($list)
                            ->flatten()
                            ->map(fn ($skill) => trim((string) $skill))
                            ->filter()
                            ->values()
                            ->all();

                        if (is_array($raw)) {
                            return $clean($raw);
                        }

                        $string  = (string) $raw;
                        $decoded = json_decode($string, true);

                        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                            return $clean($decoded);
                        }

                        $parts = preg_split('/[,;\n]+/', $string, -1, PREG_SPLIT_NO_EMPTY);

                        return array_values(array_filter(array_map(fn ($s) => trim((string) $s), $parts)));
                    };


                    /* JOB TITLE */
                    $jobTitle = $job->title ?? $job->job_title ?? 'Untitled Job';


                    /* EMPLOYMENT TYPE */
                    $employmentType = $job->employment_type ?? $job->job_type ?? 'full-time';

                    $employmentKey = strtolower(str_replace([' ', '-'], '_', trim((string) $employmentType)));

                    $employmentKey = match ($employmentKey) {
                        'full_time'              => 'full_time',
                        'part_time'              => 'part_time',
                        'contract'               => 'contract',
                        'internship', 'intern'   => 'internship',
                        'freelance', 'freelancer' => 'freelance',
                        'temporary'              => 'temporary',
                        default                  => $employmentKey,
                    };

                    $employmentLabel = ucwords(str_replace('_', ' ', $employmentKey));

                    $employmentTagClass = match ($employmentKey) {
                        'full_time'  => 'job-type-full-time',
                        'part_time'  => 'job-type-part-time',
                        'contract'   => 'job-type-contract',
                        'freelance'  => 'job-type-freelance',
                        'internship' => 'job-type-internship',
                        'temporary'  => 'job-type-temporary',
                        default      => 'job-type-default',
                    };


                    /* LOCATION */
                    $city     = $job->city ?? '';
                    $state    = $job->state ?? '';
                    $district = $job->district ?? '';
                    $country  = $job->country ?? '';

                    $location      = implode(', ', array_filter([$city, $state]));
                    $modalLocation = implode(', ', array_filter([$city, $district, $state, $country]));


                    /*
                    | COMPANY / STARTUP PROFILE
                    | Normal job:  startup_profile_id = NULL  -> employer company name
                    | Startup job: startup_profile_id set     -> startup profile name
                    */
                    $employerRegistration = $job->employerRegistration ?? null;
                    $startupProfile       = $job->startupProfile ?? null;

                    $isStartupJob = !empty($job->startup_profile_id) && $startupProfile;

                    if ($isStartupJob) {
                        $companyName = $startupProfile->startup_name ?? 'Startup';
                    } else {
                        $companyName = optional($employerRegistration)->company_name
                            ?? $job->company_name
                            ?? 'Your Company';
                    }


                    /* WORK MODE */
                    $workMode = $job->work_mode ?? $job->location_type ?? '';

                    $workModeLabel = $workMode
                        ? ucwords(str_replace(['_', '-'], ' ', strtolower((string) $workMode)))
                        : 'Not specified';


                    /* EXPERIENCE */
                    $experience = $toText($job->experience ?? $job->experience_level ?? '');
                    if ($experience === '') { $experience = 'Not specified'; }


                    /* SALARY */
                    $salary = $toText($job->salary ?? '');
                    if ($salary === '') { $salary = 'Not specified'; }


                    /* QUALIFICATION */
                    $qualification = $toText($job->qualification ?? '');
                    if ($qualification === '') { $qualification = 'Not specified'; }


                    /* SKILLS */
                    $skillsArray = $toSkills($job->skills ?? '');

                    $skillsText = implode(', ', $skillsArray);
                    if ($skillsText === '') { $skillsText = 'Not specified'; }


                    /* DESCRIPTION */
                    $description = $toText($job->description ?? '', "\n");
                    if ($description === '') { $description = 'No description provided.'; }


                    /* COUNTS */
                    $applicationsCount = $job->applications_count ?? $job->applicants_count ?? 0;
                    $shortlistedCount  = $job->shortlisted_count ?? 0;
                    $interviewsCount   = $job->interviews_count ?? 0;


                    /* STATUS */
                    $isActive = (bool) ($job->is_active ?? false);

                    if (isset($job->status) && strtolower((string) $job->status) === 'closed') {
                        $isActive = false;
                    }

                    $statusText     = $isActive ? 'Active' : 'Closed';
                    $jobStatusClass = $isActive ? 'job-status-active' : 'job-status-closed';


                    /* POSTED TIME */
                    $postedText = $job->created_at ? $job->created_at->diffForHumans() : 'Recently';

                @endphp



                {{-- JOB CARD --}}

                <article class="employer-job-card" id="job-card-{{ $job->id }}">

                    <div class="employer-job-card-inner">

                        <div class="job-card-top">

                            <div class="job-main-info">

                                <div class="job-title-row">

                                    <h3 class="job-card-title">{{ $jobTitle }}</h3>

                                    <span class="job-type {{ $employmentTagClass }}">
                                        {{ $employmentLabel }}
                                    </span>

                                </div>


                                {{-- COMPANY / STARTUP --}}
                                <div class="job-company-location">

                                    @if($isStartupJob)

                                        <i class="bi bi-rocket-takeoff"></i>

                                        <span class="job-company-name">{{ $companyName }}</span>

                                        <span class="startup-job-badge">
                                            <i class="bi bi-rocket-takeoff"></i>
                                            Startup
                                        </span>

                                    @else

                                        <i class="bi bi-building"></i>

                                        <span class="job-company-name">{{ $companyName }}</span>

                                    @endif


                                    @if($location)

                                        <span class="job-separator">•</span>

                                        <i class="bi bi-geo-alt"></i>

                                        <span class="job-location">{{ $location }}</span>

                                    @endif

                                </div>


                                {{-- META --}}
                                <div class="job-meta-row">

                                    @if($workModeLabel !== 'Not specified')
                                        <span class="job-meta-item">
                                            <i class="bi bi-laptop"></i>
                                            {{ $workModeLabel }}
                                        </span>
                                    @endif

                                    @if($applicationsCount > 0)
                                        <span class="job-meta-item">
                                            <i class="bi bi-people"></i>
                                            {{ $applicationsCount }}
                                        </span>
                                    @endif

                                    @if($salary !== 'Not specified')
                                        <span class="job-meta-item">
                                            <i class="bi bi-cash"></i>
                                            {{ $salary }}
                                        </span>
                                    @endif

                                </div>

                            </div>


                            {{-- THREE DOT MENU --}}
                            <div class="job-menu-wrap">

                                <button
                                    type="button"
                                    class="job-menu-toggle"
                                    onclick="toggleJobMenu({{ $job->id }})"
                                    aria-label="Job actions"
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>

                                <div id="job-menu-{{ $job->id }}" class="job-menu">

                                    {{-- VIEW --}}
                                    <button type="button" class="job-menu-item" onclick="openJobModal({{ $job->id }})">
                                        <i class="bi bi-eye"></i>
                                        <span>View</span>
                                    </button>

                                    {{-- EDIT --}}
                                    <a href="{{ route('employer.jobs.edit', $job) }}" class="job-menu-item">
                                        <i class="bi bi-pencil"></i>
                                        <span>Edit</span>
                                    </a>

                                    {{-- APPLICANTS --}}
                                    <a href="{{ route('employer.applicants.index', ['job' => $job->id]) }}" class="job-menu-item">
                                        <i class="bi bi-people"></i>
                                        <span>Applicants</span>
                                    </a>

                                    <div class="job-menu-divider"></div>

                                    {{-- CLOSE / REOPEN --}}
                                    @if($isActive)

                                        <form action="{{ route('employer.jobs.close', $job) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="job-menu-item">
                                                <i class="bi bi-pause-circle"></i>
                                                <span>Close Job</span>
                                            </button>
                                        </form>

                                    @else

                                        <form action="{{ route('employer.jobs.reopen', $job) }}" method="POST" style="margin:0;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="job-menu-item">
                                                <i class="bi bi-play-circle"></i>
                                                <span>Reopen Job</span>
                                            </button>
                                        </form>

                                    @endif

                                    <div class="job-menu-divider"></div>

                                    {{-- DELETE --}}
                                    <form
                                        action="{{ route('employer.jobs.destroy', $job) }}"
                                        method="POST"
                                        style="margin:0;"
                                        onsubmit="return confirm('Are you sure you want to delete this job posting? This action cannot be undone.');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="job-menu-item danger">
                                            <i class="bi bi-trash3"></i>
                                            <span>Delete Job</span>
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>


                        {{-- STATS --}}
                        <div class="job-stats">

                            <div class="job-stat job-stat-blue">
                                <span class="job-stat-icon"><i class="bi bi-people"></i></span>
                                <div>
                                    <span class="job-stat-number">{{ $applicationsCount }}</span>
                                    <span class="job-stat-label">Applications</span>
                                </div>
                            </div>

                            <div class="job-stat job-stat-green">
                                <span class="job-stat-icon"><i class="bi bi-person-check"></i></span>
                                <div>
                                    <span class="job-stat-number">{{ $shortlistedCount }}</span>
                                    <span class="job-stat-label">Shortlisted</span>
                                </div>
                            </div>

                            <div class="job-stat job-stat-orange">
                                <span class="job-stat-icon"><i class="bi bi-calendar-check"></i></span>
                                <div>
                                    <span class="job-stat-number">{{ $interviewsCount }}</span>
                                    <span class="job-stat-label">Interviews</span>
                                </div>
                            </div>

                        </div>


                        {{-- FOOTER --}}
                        <div class="job-card-footer">

                            <div class="job-status-area">

                                <span class="job-status {{ $jobStatusClass }}">
                                    <span class="status-dot"></span>
                                    {{ $statusText }}
                                </span>

                                <span class="job-posted-time">Posted {{ $postedText }}</span>

                            </div>

                            <div class="job-actions">

                                <button
                                    type="button"
                                    class="job-action-btn job-view-btn"
                                    onclick="openJobModal({{ $job->id }})"
                                >
                                    <i class="bi bi-eye"></i>
                                    View Job
                                </button>

                                <a
                                    href="{{ route('employer.applicants.index', ['job' => $job->id]) }}"
                                    class="job-action-btn job-applicants-btn"
                                >
                                    <i class="bi bi-people"></i>
                                    Applicants
                                </a>

                            </div>

                        </div>

                    </div>

                </article>



                {{-- JOB MODAL --}}

                <div id="jobModal-{{ $job->id }}" class="job-modal" aria-hidden="true">

                    <div class="job-modal-overlay" onclick="closeJobModal({{ $job->id }})"></div>

                    <div
                        class="job-modal-card"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="job-modal-title-{{ $job->id }}"
                    >

                        <button
                            type="button"
                            class="job-modal-close"
                            onclick="closeJobModal({{ $job->id }})"
                            aria-label="Close"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>


                        {{-- MODAL HEADER --}}
                        <div class="job-modal-header">

                            <div class="job-modal-icon">
                                <i class="bi bi-briefcase-fill"></i>
                            </div>

                            <div class="job-modal-header-content">

                                <span class="job-type {{ $employmentTagClass }}">
                                    {{ $employmentLabel }}
                                </span>

                                <h2 id="job-modal-title-{{ $job->id }}" class="job-modal-title">
                                    {{ $jobTitle }}
                                </h2>

                                <p class="job-modal-company">

                                    @if($isStartupJob)
                                        <i class="bi bi-rocket-takeoff"></i>
                                    @else
                                        <i class="bi bi-building"></i>
                                    @endif

                                    {{ $companyName }}

                                    @if($isStartupJob)
                                        <span class="startup-job-badge">Startup</span>
                                    @endif

                                </p>

                            </div>

                        </div>


                        {{-- MODAL BODY --}}
                        <div class="job-modal-body">

                            <div class="job-modal-meta-grid">

                                <div class="job-modal-meta">
                                    <i class="bi bi-geo-alt"></i>
                                    <div>
                                        <span class="job-modal-meta-label">Location</span>
                                        <strong class="job-modal-meta-value">{{ $modalLocation ?: 'Not specified' }}</strong>
                                    </div>
                                </div>

                                <div class="job-modal-meta">
                                    <i class="bi bi-laptop"></i>
                                    <div>
                                        <span class="job-modal-meta-label">Work Mode</span>
                                        <strong class="job-modal-meta-value">{{ $workModeLabel }}</strong>
                                    </div>
                                </div>

                                <div class="job-modal-meta">
                                    <i class="bi bi-person-workspace"></i>
                                    <div>
                                        <span class="job-modal-meta-label">Experience</span>
                                        <strong class="job-modal-meta-value">{{ $experience }}</strong>
                                    </div>
                                </div>

                                <div class="job-modal-meta">
                                    <i class="bi bi-cash-stack"></i>
                                    <div>
                                        <span class="job-modal-meta-label">Salary</span>
                                        <strong class="job-modal-meta-value">{{ $salary }}</strong>
                                    </div>
                                </div>

                                <div class="job-modal-meta">
                                    <i class="bi bi-mortarboard"></i>
                                    <div>
                                        <span class="job-modal-meta-label">Qualification</span>
                                        <strong class="job-modal-meta-value">{{ $qualification }}</strong>
                                    </div>
                                </div>

                                <div class="job-modal-meta">
                                    <i class="bi bi-activity"></i>
                                    <div>
                                        <span class="job-modal-meta-label">Status</span>
                                        <strong class="job-modal-meta-value">{{ $statusText }}</strong>
                                    </div>
                                </div>

                            </div>


                            {{-- SKILLS --}}
                            <div class="job-modal-section">

                                <h3 class="job-modal-section-title">Skills</h3>

                                @if(count($skillsArray) > 0)

                                    <div class="job-modal-skills">
                                        @foreach($skillsArray as $skill)
                                            <span class="job-modal-skill">{{ $skill }}</span>
                                        @endforeach
                                    </div>

                                @else

                                    <div class="job-modal-description">Not specified</div>

                                @endif

                            </div>


                            {{-- DESCRIPTION --}}
                            <div class="job-modal-section">

                                <h3 class="job-modal-section-title">Job Description</h3>

                                <div class="job-modal-description">{{ $description }}</div>

                            </div>


                            {{-- STATS --}}
                            <div class="job-modal-stats">

                                <div class="job-modal-stat">
                                    <strong>{{ $applicationsCount }}</strong>
                                    <span>Applications</span>
                                </div>

                                <div class="job-modal-stat">
                                    <strong>{{ $shortlistedCount }}</strong>
                                    <span>Shortlisted</span>
                                </div>

                                <div class="job-modal-stat">
                                    <strong>{{ $interviewsCount }}</strong>
                                    <span>Interviews</span>
                                </div>

                            </div>

                        </div>


                        {{-- MODAL FOOTER --}}
                        <div class="job-modal-footer">

                            <button
                                type="button"
                                class="job-modal-secondary"
                                onclick="closeJobModal({{ $job->id }})"
                            >
                                Close
                            </button>

                            <a
                                href="{{ route('employer.applicants.index', ['job' => $job->id]) }}"
                                class="job-modal-primary"
                            >
                                <i class="bi bi-people"></i>
                                View Applicants
                            </a>

                        </div>

                    </div>

                </div>


            @empty


                {{-- EMPTY STATE --}}

                <div class="jobs-empty">

                    <div class="jobs-empty-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <h3>
                        @if(request()->hasAny(['search', 'employment_type', 'status']))
                            No Matching Jobs Found
                        @else
                            No Job Postings Yet
                        @endif
                    </h3>

                    <p>
                        @if(request()->hasAny(['search', 'employment_type', 'status']))
                            Try changing your search or filters to find
                            another job posting.
                        @else
                            Create your first job posting and start connecting
                            with qualified candidates.
                        @endif
                    </p>

                    @if(request()->hasAny(['search', 'employment_type', 'status']))

                        <a href="{{ route('employer.jobs.index') }}" class="jobs-primary-btn">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Clear Filters
                        </a>

                    @else

                        <a href="{{ route('employer.jobs.create') }}" class="jobs-primary-btn">
                            <i class="bi bi-plus-lg"></i>
                            Create Your First Job
                        </a>

                    @endif

                </div>

            @endforelse



            {{-- PAGINATION --}}

            @if(method_exists($jobs, 'hasPages') && $jobs->hasPages())

                @php
                    $jobs->withQueryString()->fragment('job-list');

                    $current = $jobs->currentPage();
                    $last    = $jobs->lastPage();
                    $start   = max(1, $current - 1);
                    $end     = min($last, $current + 1);
                @endphp

                <div class="jobs-pagination">
                    <nav class="jobs-pager" role="navigation" aria-label="Jobs pagination">

                        <p class="jobs-pager-info">
                            Showing
                            <strong>{{ $jobs->firstItem() }}</strong>
                            –
                            <strong>{{ $jobs->lastItem() }}</strong>
                            of
                            <strong>{{ $jobs->total() }}</strong>
                            jobs
                        </p>

                        <ul class="jobs-pager-list">

                            {{-- Previous --}}
                            <li>
                                @if($jobs->onFirstPage())
                                    <span class="jobs-page-link is-disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="jobs-page-text">Prev</span>
                                    </span>
                                @else
                                    <a class="jobs-page-link" href="{{ $jobs->previousPageUrl() }}" rel="prev" aria-label="Previous page">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="jobs-page-text">Prev</span>
                                    </a>
                                @endif
                            </li>

                            {{-- First page + dots --}}
                            @if($start > 1)
                                <li><a class="jobs-page-link" href="{{ $jobs->url(1) }}" aria-label="Go to page 1">1</a></li>
                                @if($start > 2)
                                    <li><span class="jobs-page-link is-dots">…</span></li>
                                @endif
                            @endif

                            {{-- Page window --}}
                            @for($page = $start; $page <= $end; $page++)
                                <li>
                                    @if($page === $current)
                                        <span class="jobs-page-link is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a class="jobs-page-link" href="{{ $jobs->url($page) }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                    @endif
                                </li>
                            @endfor

                            {{-- Dots + last page --}}
                            @if($end < $last)
                                @if($end < $last - 1)
                                    <li><span class="jobs-page-link is-dots">…</span></li>
                                @endif
                                <li><a class="jobs-page-link" href="{{ $jobs->url($last) }}" aria-label="Go to page {{ $last }}">{{ $last }}</a></li>
                            @endif

                            {{-- Next --}}
                            <li>
                                @if($jobs->hasMorePages())
                                    <a class="jobs-page-link" href="{{ $jobs->nextPageUrl() }}" rel="next" aria-label="Next page">
                                        <span class="jobs-page-text">Next</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="jobs-page-link is-disabled" aria-disabled="true">
                                        <span class="jobs-page-text">Next</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </span>
                                @endif
                            </li>

                        </ul>
                    </nav>
                </div>

            @endif

        </main>



        {{-- =====================================================
             SIDEBAR
        ====================================================== --}}

        <aside class="jobs-sidebar">

            {{-- CTA --}}
            <div class="sidebar-cta">
                <div class="sidebar-cta-content">

                    <h3>Grow Your Team</h3>

                    <p>
                        Create a new vacancy and connect with
                        qualified professionals.
                    </p>

                    <a href="{{ route('employer.jobs.create') }}" class="sidebar-cta-btn">
                        Create Job
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>


            {{-- JOB MANAGEMENT --}}
            <div class="sidebar-card">

                <h3 class="sidebar-card-title">Job Management</h3>

                <div class="sidebar-list">

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Keep job information up to date.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Review applications regularly.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Shortlist suitable candidates.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Schedule interviews for shortlisted candidates.</span>
                    </div>

                </div>

            </div>


            {{-- HIRING FLOW --}}
            <div class="sidebar-card">

                <h3 class="sidebar-card-title">Hiring Flow</h3>

                <div class="hiring-flow">

                    <div class="hiring-step"><span class="hiring-number">1</span><span>Receive applications</span></div>
                    <div class="hiring-step"><span class="hiring-number">2</span><span>Review candidates</span></div>
                    <div class="hiring-step"><span class="hiring-number">3</span><span>Shortlist candidates</span></div>
                    <div class="hiring-step"><span class="hiring-number">4</span><span>Schedule interviews</span></div>
                    <div class="hiring-step"><span class="hiring-number">5</span><span>Hire the right candidate</span></div>

                </div>

            </div>

        </aside>

    </div>

</div>

</div>


{{-- =============================================================
    JAVASCRIPT
============================================================= --}}

<script>

    /* CLOSE EVERY OPEN 3-DOT MENU (and drop the raised card layer) */

    function closeAllJobMenus() {

        document.querySelectorAll('.job-menu.show').forEach(function (menu) {
            menu.classList.remove('show');
        });

        document.querySelectorAll('.employer-job-card.menu-open').forEach(function (card) {
            card.classList.remove('menu-open');
        });
    }


    /* THREE DOT MENU */

    function toggleJobMenu(jobId) {

        const menu = document.getElementById('job-menu-' + jobId);

        if (!menu) {
            return;
        }

        const isOpen = menu.classList.contains('show');

        closeAllJobMenus();

        if (!isOpen) {

            menu.classList.add('show');

            /*
             * Raise this card above the cards below it, so the open menu
             * is never covered by the next card's 3-dot button.
             */
            const card = menu.closest('.employer-job-card');

            if (card) {
                card.classList.add('menu-open');
            }
        }
    }


    /* CLOSE MENUS WHEN TAPPING / CLICKING OUTSIDE */

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.job-menu-wrap')) {
            closeAllJobMenus();
        }

    });


    /* OPEN JOB MODAL */

    function openJobModal(jobId) {

        const modal = document.getElementById('jobModal-' + jobId);

        if (!modal) {
            return;
        }

        closeAllJobMenus();

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('job-modal-open');
    }


    /* CLOSE JOB MODAL */

    function closeJobModal(jobId) {

        const modal = document.getElementById('jobModal-' + jobId);

        if (!modal) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('job-modal-open');
    }


    /* ESCAPE KEY CLOSES MENU + MODAL */

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {
            return;
        }

        closeAllJobMenus();

        document.querySelectorAll('.job-modal.is-open').forEach(function (modal) {
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        });

        document.body.classList.remove('job-modal-open');

    });


    /* SEARCH / FILTER SCROLL */

    document.addEventListener('DOMContentLoaded', function () {

        const params = new URLSearchParams(window.location.search);

        const hasFilters = params.has('search')
            || params.has('employment_type')
            || params.has('status');

        const jobList = document.getElementById('job-list');

        /* Keep filtered results at the job section */
        if (hasFilters && jobList) {
            setTimeout(function () {
                jobList.scrollIntoView({ behavior: 'auto', block: 'start' });
            }, 50);
        }

        /* Pagination hash */
        if (window.location.hash === '#job-list' && jobList) {
            setTimeout(function () {
                jobList.scrollIntoView({ behavior: 'auto', block: 'start' });
            }, 100);
        }

    });

</script>

@endsection