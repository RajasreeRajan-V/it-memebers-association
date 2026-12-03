@extends('layouts.app')

@section('title', 'Startup Profiles')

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
        --fs-hero: 44px;

        --fw-regular: 400;
        --fw-medium: 500;
        --fw-semibold: 600;
        --fw-bold: 700;
    }

    * {
        box-sizing: border-box;
    }

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .startups-page {
        background: #f8fafc;
        min-height: 100vh;
        color: var(--job-text);
        width: 100%;
        overflow-x: hidden;
        font-family: var(--font-sans);
        font-size: var(--fs-base);
        line-height: 1.6;
        font-weight: var(--fw-regular);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
    }

    .startups-page *,
    .startups-page button,
    .startups-page input,
    .startups-page select,
    .startups-page textarea {
        font-family: var(--font-sans);
    }

    .startups-page h1,
    .startups-page h2,
    .startups-page h3,
    .startups-page p {
        margin-top: 0;
    }

    /* =========================================================
       HERO
    ========================================================= */

    .startups-hero {
        background: linear-gradient(
            180deg,
            #f5f8ff 0%,
            #f5f8ff 55%,
            #ffffff 100%
        );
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

    .hero-badge svg {
        width: 14px;
        height: 14px;
    }

    .hero-title {
        margin: 0 0 18px;
        max-width: 540px;
        font-size: var(--fs-hero);
        line-height: 1.15;
        letter-spacing: -.03em;
        font-weight: var(--fw-bold);
        color: #0f172a;
    }

    .hero-title span {
        display: block;
        color: #2563eb;
    }

    .hero-description {
        max-width: 480px;
        margin: 0 0 28px;
        color: #64748b;
        font-size: var(--fs-md);
        line-height: 1.7;
    }

    .hero-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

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

    .hero-primary-btn:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    .hero-secondary-btn {
        color: #475569;
        background: #fff;
        border: 1px solid #e2e8f0;
    }

    .hero-secondary-btn:hover {
        color: #2563eb;
        border-color: #93c5fd;
    }

    .hero-image-wrap {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        max-width: 540px;
        margin-left: auto;
        min-height: 300px;
        min-width: 0;
    }

    .hero-image {
        width: 100%;
        max-width: 440px;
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

    .floating-card-one {
        top: 12px;
        left: 0;
    }

    .floating-card-two {
        top: 96px;
        right: 0;
    }

    .floating-card-three {
        bottom: 15px;
        left: -5px;
    }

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

    .floating-icon-blue {
        background: #eaf2ff;
        color: #2563eb;
    }

    .floating-icon-purple {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .floating-icon-green {
        background: #ecfdf5;
        color: #059669;
    }

    .floating-title {
        margin: 0;
        color: #1e293b;
        font-size: var(--fs-sm);
        line-height: 1.3;
        font-weight: var(--fw-semibold);
    }

    .floating-subtitle {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: var(--fs-xs);
        line-height: 1.3;
    }

    /* =========================================================
       MAIN
    ========================================================= */

    .startups-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 36px 24px 64px;
    }

    .startups-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 28px;
        align-items: start;
    }

    .startups-main {
        min-width: 0;
    }

    #startup-list {
        scroll-margin-top: 20px;
    }

    /* =========================================================
       SUCCESS BANNER
    ========================================================= */

    .startups-success {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ecfdf5;
        border: 1px solid #d1fae5;
        color: #047857;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
        line-height: 1.5;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 22px;
    }

    /* =========================================================
       LIST HEADER
    ========================================================= */

    .startups-list-header {
        position: relative;
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
    }

    .startups-list-header > div {
        text-align: center;
    }

    .startups-list-title {
        margin: 0;
        color: #0f172a;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.015em;
    }

    .startups-list-subtitle {
        margin: 6px 0 0;
        color: #94a3b8;
        font-size: var(--fs-sm);
        line-height: 1.5;
    }

    .startups-count {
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

    .startups-search-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
    }

    .startups-search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 170px auto auto;
        gap: 10px;
        align-items: center;
    }

    .startups-search-input-wrap {
        position: relative;
        min-width: 0;
    }

    .startups-search-input-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: var(--fs-base);
        pointer-events: none;
    }

    .startups-search-input,
    .startups-search-select {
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

    .startups-search-input {
        padding: 0 12px 0 38px;
    }

    .startups-search-input::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    .startups-search-select {
        padding: 0 32px 0 12px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        text-overflow: ellipsis;
    }

    .startups-search-input:focus,
    .startups-search-select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    }

    .startups-search-btn,
    .startups-clear-btn {
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        font-family: inherit;
        transition: .2s ease;
        white-space: nowrap;
    }

    .startups-search-btn {
        padding: 0 20px;
        border: 0;
        background: #3376f2;
        color: #fff;
        cursor: pointer;
    }

    .startups-search-btn:hover {
        background: #245fd0;
    }

    .startups-clear-btn {
        padding: 0 16px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        text-decoration: none;
    }

    .startups-clear-btn:hover {
        background: #f8fafc;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .startups-search-result {
        margin-top: 10px;
        padding: 0 4px;
        color: #94a3b8;
        font-size: var(--fs-sm);
        overflow-wrap: anywhere;
    }

    .startups-search-result strong {
        color: #64748b;
        font-weight: var(--fw-semibold);
    }

    /* =========================================================
       ACTIVE FILTER INFO
    ========================================================= */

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
       STARTUP CARD
    ========================================================= */

    .employer-startup-card {
        position: relative;
        z-index: 1;
        background: #fff;
        border: 1px solid #dfe6ef;
        border-radius: 16px;
        margin-bottom: 16px;
        overflow: visible;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    /* A card with an open 3-dot menu sits above the cards below it (CSS only) */
    .employer-startup-card:has(.startup-menu.show) {
        z-index: 300;
    }

    .employer-startup-card:hover {
        border-color: #cbd9ee;
        box-shadow: 0 8px 25px rgba(15, 23, 42, .06);
    }

    .employer-startup-card-inner {
        padding: 22px 24px 20px;
    }

    .startup-card-top {
        position: relative;
        display: flex;
        justify-content: space-between;
        gap: 16px;
    }

    .startup-card-main {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        min-width: 0;
        flex: 1;
    }

    .startup-card-logo {
        width: 56px;
        height: 56px;
        flex: 0 0 56px;
        border-radius: 14px;
        background: #eef4ff;
        border: 1px solid #dbeafe;
        color: #3376f2;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        font-size: 22px;
    }

    .startup-card-logo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .startup-main-info {
        min-width: 0;
        flex: 1;
    }

    .startup-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 8px;
        padding-right: 52px;
    }

    .startup-card-title {
        margin: 0;
        color: #111827;
        font-size: var(--fs-lg);
        line-height: 1.35;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
        word-break: break-word;
    }

    /* =========================================================
       STAGE BADGE
    ========================================================= */

    .startup-stage {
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
        background: #eaf2ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
    }

    /* =========================================================
       TAGLINE / META
    ========================================================= */

    .startup-tagline {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #64748b;
        font-size: var(--fs-base);
        margin-bottom: 10px;
    }

    .startup-tagline i {
        color: #64748b;
        font-size: var(--fs-base);
    }

    .startup-tagline-text {
        font-weight: var(--fw-semibold);
        color: #475569;
        overflow-wrap: anywhere;
    }

    .startup-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 18px;
        color: #64748b;
        font-size: var(--fs-sm);
    }

    .startup-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .startup-meta-item i {
        color: #94a3b8;
        font-size: var(--fs-sm);
    }

    .startup-description {
        margin: 14px 0 0;
        color: #64748b;
        font-size: var(--fs-base);
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       THREE DOT MENU
    ========================================================= */

    .startup-menu-wrap {
        position: absolute;
        top: 0;
        right: 0;
        z-index: 50;
    }

    .startup-menu-toggle {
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
        -webkit-tap-highlight-color: transparent;
    }

    .startup-menu-toggle:hover,
    .startup-menu-toggle:focus {
        background: #dbeafe;
        border-color: #60a5fa;
        color: #1d4ed8;
        outline: none;
        transform: translateY(-1px);
    }

    .startup-menu {
        position: absolute;
        top: 48px;
        right: 0;
        width: 230px;
        max-width: calc(100vw - 40px);
        padding: 8px;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 18px 40px rgba(15, 23, 42, .13);
        display: none;
        z-index: 100;
    }

    .startup-menu.show {
        display: block;
    }

    .startup-menu-item {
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

    .startup-menu-item:hover {
        background: #f8fafc;
        color: #2563eb;
    }

    .startup-menu-item i {
        width: 18px;
        color: #64748b;
        font-size: var(--fs-md);
        flex-shrink: 0;
    }

    .startup-menu-item:hover i {
        color: #2563eb;
    }

    .startup-menu-divider {
        height: 1px;
        background: #eef2f7;
        margin: 6px 2px;
    }

    .startup-menu-item.danger {
        color: #dc2626;
    }

    .startup-menu-item.danger i {
        color: #dc2626;
    }

    .startup-menu-item.danger:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    /* =========================================================
       STARTUP STATS
    ========================================================= */

    .startup-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .startup-stat {
        min-height: 64px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        min-width: 0;
    }

    .startup-stat > div {
        min-width: 0;
    }

    .startup-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: var(--fs-md);
    }

    .startup-stat-blue .startup-stat-icon {
        background: #eaf2ff;
        color: #2563eb;
    }

    .startup-stat-green .startup-stat-icon {
        background: #ecfdf5;
        color: #059669;
    }

    .startup-stat-orange .startup-stat-icon {
        background: #fff7ed;
        color: #ea580c;
    }

    .startup-stat-number {
        display: block;
        color: #172033;
        font-size: var(--fs-lg);
        line-height: 1.1;
        font-weight: var(--fw-bold);
        overflow-wrap: anywhere;
    }

    .startup-stat-label {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: var(--fs-xs);
        line-height: 1.2;
    }

    /* =========================================================
       CARD FOOTER
    ========================================================= */

    .startup-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-top: 18px;
    }

    .startup-status-area {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .startup-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
    }

    .startup-status-approved,
    .startup-status-live {
        color: #047857;
        background: #ecfdf5;
    }

    .startup-status-pending {
        color: #c2410c;
        background: #fff7ed;
    }

    .startup-status-rejected {
        color: #b91c1c;
        background: #fef2f2;
    }

    .startup-status-draft {
        color: #64748b;
        background: #f1f5f9;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .startup-posted-time {
        color: #94a3b8;
        font-size: var(--fs-sm);
    }

    .startup-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .startup-action-btn {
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

    .startup-view-btn {
        color: #2563eb;
        background: #eef4ff;
        border: 1px solid #dbeafe;
    }

    .startup-view-btn:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .startup-edit-btn {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .startup-edit-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       EMPTY
    ========================================================= */

    .startups-empty {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 56px 24px;
        text-align: center;
    }

    .startups-empty-icon {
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

    .startups-empty h3 {
        margin: 0 0 8px;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        color: #172033;
    }

    .startups-empty p {
        margin: 0 auto 22px;
        max-width: 420px;
        color: #94a3b8;
        font-size: var(--fs-base);
        line-height: 1.7;
    }

    .startups-primary-btn {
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

    .startups-primary-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .startups-pagination {
        margin-top: 22px;
    }

    .startups-pager {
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

    .startups-pager-info {
        margin: 0;
        color: #64748b;
        font-size: var(--fs-base);
    }

    .startups-pager-info strong {
        color: #172033;
        font-weight: var(--fw-bold);
    }

    .startups-pager-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .startups-page-link {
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

    a.startups-page-link:hover {
        background: #eef4ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    a.startups-page-link:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 2px;
    }

    .startups-page-link.is-active {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .28);
    }

    .startups-page-link.is-disabled {
        opacity: .45;
        cursor: not-allowed;
        background: #f8fafc;
    }

    .startups-page-link.is-dots {
        border-color: transparent;
        background: transparent;
        min-width: 24px;
        padding: 0 4px;
    }

    /* =========================================================
       SIDEBAR
    ========================================================= */

    .startups-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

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

    .sidebar-cta-content {
        position: relative;
        z-index: 2;
    }

    .sidebar-cta h3 {
        margin: 0 0 8px;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        color: #fff;
    }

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

    .sidebar-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
    }

    .sidebar-card-title {
        margin: 0 0 18px;
        color: #172033;
        font-size: var(--fs-lg);
        line-height: 1.3;
        font-weight: var(--fw-bold);
    }

    .sidebar-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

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

    .sidebar-overview {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .sidebar-overview-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .sidebar-overview-label {
        color: #64748b;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
    }

    .sidebar-overview-value {
        color: #172033;
        font-size: var(--fs-md);
        font-weight: var(--fw-bold);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1080px) {

        .startups-layout {
            grid-template-columns: 1fr;
        }

        .startups-sidebar {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            align-items: start;
        }

        .sidebar-cta {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 1000px) {

        .startups-search-form {
            grid-template-columns: minmax(0, 1fr) 160px auto auto;
        }
    }

    @media (max-width: 900px) {

        .hero-inner {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 44px 24px 40px;
        }

        .hero-image-wrap {
            justify-content: center;
            min-height: 250px;
            margin: 0 auto;
        }

        .hero-left {
            align-items: center;
            text-align: center;
        }

        .hero-title {
            max-width: 100%;
        }

        .hero-description {
            text-align: center;
            max-width: 520px;
        }

        .hero-buttons {
            justify-content: center;
        }

        .startups-search-form {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        }

        .startups-search-input-wrap {
            grid-column: 1 / -1;
        }

        .startups-search-btn,
        .startups-clear-btn {
            width: 100%;
        }
    }

    /* iOS Safari zooms into any field whose font-size is under 16px.
       Forcing 16px on phones/tablets stops the zoom-in on focus. */
    @media (max-width: 991px) {

        .startups-search-input,
        .startups-search-select,
        .startups-page input,
        .startups-page select,
        .startups-page textarea {
            font-size: 16px !important;
        }

        .startups-search-input,
        .startups-search-select,
        .startups-search-btn,
        .startups-clear-btn {
            height: 46px;
        }

        .startups-search-input {
            padding-left: 38px;
        }

        .startups-search-input-wrap i {
            left: 14px;
            font-size: var(--fs-md);
        }
    }

    @media (max-width: 700px) {

        .startups-container {
            padding: 26px 16px 44px;
        }

        .hero-inner {
            padding: 34px 18px 32px;
        }

        .hero-title {
            font-size: 34px;
        }

        .startups-sidebar {
            grid-template-columns: 1fr;
        }

        .startups-list-header {
            padding: 0 48px;
            min-height: 54px;
        }

        .startups-list-title {
            font-size: 20px;
        }

        .employer-startup-card-inner {
            padding: 18px;
        }

        /* Stats as a compact 3-column row instead of a tall stack */
        .startup-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .startup-stat {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            padding: 12px;
        }

        .startup-card-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .startup-actions {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            justify-content: stretch;
        }

        .startup-action-btn {
            width: 100%;
            min-height: 44px;
            padding: 0 10px;
        }

        /* Bigger tap targets */
        .startup-menu-toggle {
            width: 44px;
            height: 44px;
        }

        .startup-menu {
            width: 240px;
            top: 52px;
        }

        .startup-menu-item {
            min-height: 46px;
            padding: 10px 14px;
        }

        .sidebar-cta-btn {
            min-height: 44px;
            padding: 0 20px;
            font-size: var(--fs-base);
        }

        .startups-primary-btn {
            min-height: 46px;
            padding: 0 22px;
        }

        .startups-empty {
            padding: 40px 18px;
        }

        /* pagination */
        .startups-pager {
            flex-direction: column;
            align-items: center;
        }

        .startups-page-text {
            display: none;
        }

        .startups-page-link {
            min-width: 42px;
            height: 42px;
            padding: 0 8px;
        }
    }

    @media (max-width: 575px) {

        .hero-inner {
            padding-top: 28px;
            padding-bottom: 26px;
            gap: 24px;
        }

        .hero-title {
            font-size: 30px;
        }

        .hero-buttons {
            width: 100%;
            flex-direction: column;
        }

        .hero-primary-btn,
        .hero-secondary-btn {
            width: 100%;
            min-height: 48px;
            font-size: var(--fs-md);
        }

        .hero-image-wrap {
            min-height: 210px;
            overflow: hidden;
        }

        .hero-image {
            max-width: 320px;
        }

        .startups-container {
            padding-top: 22px;
            padding-bottom: calc(40px + env(safe-area-inset-bottom));
        }

        /* Hide the 2nd + 3rd floating cards so nothing is cut off on narrow screens */
        .floating-card-two,
        .floating-card-three {
            display: none;
        }

        .floating-card-one {
            left: 4px;
            top: 8px;
            transform: none;
        }

        .startups-search-form {
            grid-template-columns: 1fr;
        }

        .startups-search-input-wrap {
            grid-column: auto;
        }

        .startups-search-btn,
        .startups-clear-btn {
            width: 100%;
        }
    }

    @media (max-width: 450px) {

        .employer-startup-card {
            border-radius: 14px;
        }

        .employer-startup-card-inner {
            padding: 16px;
        }

        .startup-card-main {
            gap: 12px;
        }

        .startup-card-title {
            font-size: var(--fs-md);
        }

        .startup-card-logo {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            border-radius: 12px;
            font-size: 18px;
        }

        .startup-actions {
            grid-template-columns: 1fr;
        }

        .sidebar-card {
            padding: 20px;
        }

        .sidebar-cta {
            padding: 22px;
        }

        .startups-list-header {
            padding: 0 40px;
        }
    }

    @media (max-width: 360px) {

        .hero-title {
            font-size: 27px;
        }

        .startup-stats {
            grid-template-columns: 1fr;
        }

        .startup-stat {
            flex-direction: row;
            align-items: center;
        }
    }

    /* Touch devices: no sticky hover lift */
    @media (hover: none) {
        .hero-primary-btn:hover,
        .startup-menu-toggle:hover,
        .startup-menu-toggle:focus {
            transform: none;
        }
    }
</style>


<div class="startups-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="startups-hero">

    <div class="hero-inner">

        <div class="hero-left">

            <span class="hero-badge">

                <svg fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                </svg>

                SHOWCASE YOUR STARTUP

            </span>


            <h1 class="hero-title">

                Tell Your Story,

                <span>Grow Your Startup</span>

            </h1>


            <p class="hero-description">

                Build your public startup presence, showcase your company,
                products and team, and connect your open jobs and internships
                to attract the right talent.

            </p>


            <div class="hero-buttons">

                <a href="{{ route('employer.startup-profile.create') }}"
                   class="hero-primary-btn">

                    <i class="bi bi-plus-lg"></i>

                    Create Startup Profile

                </a>


                <a href="#startup-list"
                   class="hero-secondary-btn">

                    Browse Profiles

                </a>

            </div>

        </div>


        <div class="hero-image-wrap">

            <img src="{{ asset('assets/img/mnmn.webp') }}"
                 alt="Showcase your startup"
                 class="hero-image"
                 onerror="this.style.display='none'">


            <div class="floating-card floating-card-one">

                <span class="floating-icon floating-icon-blue">

                    <i class="bi bi-rocket-takeoff"></i>

                </span>

                <div>

                    <p class="floating-title">
                        Public Presence
                    </p>

                    <p class="floating-subtitle">
                        Showcase your brand
                    </p>

                </div>

            </div>


            <div class="floating-card floating-card-two">

                <span class="floating-icon floating-icon-purple">

                    <i class="bi bi-stars"></i>

                </span>

                <div>

                    <p class="floating-title">
                        Attract Talent
                    </p>

                    <p class="floating-subtitle">
                        Reach relevant candidates
                    </p>

                </div>

            </div>


            <div class="floating-card floating-card-three">

                <span class="floating-icon floating-icon-green">

                    <i class="bi bi-graph-up-arrow"></i>

                </span>

                <div>

                    <p class="floating-title">
                        Grow Faster
                    </p>

                    <p class="floating-subtitle">
                        Share your journey
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     MAIN
====================================================== --}}

<div class="startups-container" id="startup-list">

    {{-- SUCCESS --}}

    @if (session('success'))

        <div class="startups-success">

            <i class="bi bi-check-circle-fill"></i>

            {{ session('success') }}

        </div>

    @endif


    @php

        $isPaginated = method_exists($startupProfiles, 'links');

        $totalProfiles = method_exists($startupProfiles, 'total')
            ? $startupProfiles->total()
            : $startupProfiles->count();

        $hasFilters = request()->hasAny(['search', 'status']);

    @endphp


    <div class="startups-layout">


        {{-- =================================================
             STARTUP LIST
        ================================================== --}}

        <main class="startups-main">


            {{-- =================================================
                 LIST HEADER
            ================================================== --}}

            <div class="startups-list-header">

                <div>

                    <h2 class="startups-list-title">
                        My Startup Profiles
                    </h2>

                    <p class="startups-list-subtitle">

                        Manage your startup profiles, jobs,
                        internships and visibility

                        @if($hasFilters)

                            <span class="active-filter-badge">

                                <i class="bi bi-funnel-fill"></i>

                                Filtered Results

                            </span>

                        @endif

                    </p>

                </div>


                <span class="startups-count">
                    {{ $totalProfiles }}
                </span>

            </div>


            {{-- =================================================
                 COMPACT SEARCH / FILTER
            ================================================== --}}

            <div class="startups-search-card">

                <form action="{{ route('employer.startup-profile.index') }}"
                      method="GET"
                      class="startups-search-form"
                      id="startupSearchForm">


                    {{-- SEARCH --}}

                    <div class="startups-search-input-wrap">

                        <i class="bi bi-search"></i>

                        <input type="text"
                               name="search"
                               class="startups-search-input"
                               value="{{ request('search') }}"
                               placeholder="Search startups by name...">

                    </div>


                    {{-- STATUS --}}

                    <select name="status"
                            class="startups-search-select">

                        <option value="">
                            All Statuses
                        </option>

                        <option value="approved"
                            {{ request('status') === 'approved' ? 'selected' : '' }}>
                            Approved
                        </option>

                        <option value="pending"
                            {{ request('status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="rejected"
                            {{ request('status') === 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>

                    </select>


                    {{-- SEARCH BUTTON --}}

                    <button type="submit"
                            class="startups-search-btn">

                        <i class="bi bi-search"></i>

                        Search

                    </button>


                    {{-- CLEAR BUTTON --}}

                    @if($hasFilters)

                        <a href="{{ route('employer.startup-profile.index') }}"
                           class="startups-clear-btn">

                            <i class="bi bi-x-lg"></i>

                            Clear

                        </a>

                    @endif

                </form>


                {{-- RESULT TEXT --}}

                @if($hasFilters)

                    <div class="startups-search-result">

                        Showing filtered results

                        @if(request('search'))

                            for

                            "<strong>{{ request('search') }}</strong>"

                        @endif

                        @if(request('status'))

                            &middot;

                            {{ ucfirst(request('status')) }}

                        @endif

                    </div>

                @endif

            </div>


            {{-- =================================================
                 STARTUP CARDS
            ================================================== --}}

            @forelse ($startupProfiles as $startup)

                @php

                    /*
                    |--------------------------------------------------------------------------
                    | STATUS
                    |--------------------------------------------------------------------------
                    */

                    $startupStatus = strtolower((string) $startup->status);

                    $approvalClass = match ($startupStatus) {

                        'approved' => 'startup-status-approved',

                        'rejected' => 'startup-status-rejected',

                        default => 'startup-status-pending',

                    };

                    $approvalLabel = match ($startupStatus) {

                        'approved' => 'Approved',

                        'rejected' => 'Rejected',

                        default => 'Pending Review',

                    };


                    /*
                    |--------------------------------------------------------------------------
                    | DESCRIPTION
                    |--------------------------------------------------------------------------
                    */

                    $descriptionText = trim(
                        (string) (
                            $startup->short_description
                            ?: $startup->about
                        )
                    );

                @endphp


                {{-- =================================================
                     STARTUP CARD
                ================================================== --}}

                <article class="employer-startup-card">

                    <div class="employer-startup-card-inner">

                        <div class="startup-card-top">

                            <div class="startup-card-main">


                                {{-- LOGO --}}

                                <div class="startup-card-logo">

                                    @if($startup->logo)

                                        <img loading="lazy" decoding="async" src="{{ tln_media_url($startup->logo) }}"
                                             alt="{{ $startup->startup_name }}">

                                    @else

                                        <i class="bi bi-rocket-takeoff-fill"></i>

                                    @endif

                                </div>


                                {{-- INFO --}}

                                <div class="startup-main-info">

                                    <div class="startup-title-row">

                                        <h3 class="startup-card-title">

                                            {{ $startup->startup_name }}

                                        </h3>


                                        @if($startup->startup_stage)

                                            <span class="startup-stage">

                                                {{ $startup->startup_stage }}

                                            </span>

                                        @endif

                                    </div>


                                    @if($startup->tagline)

                                        <div class="startup-tagline">

                                            <i class="bi bi-lightbulb"></i>

                                            <span class="startup-tagline-text">

                                                {{ $startup->tagline }}

                                            </span>

                                        </div>

                                    @endif


                                    <div class="startup-meta-row">


                                        @if($startup->location)

                                            <span class="startup-meta-item">

                                                <i class="bi bi-geo-alt"></i>

                                                {{ $startup->location }}

                                            </span>

                                        @endif


                                        @if($startup->industry)

                                            <span class="startup-meta-item">

                                                <i class="bi bi-layers"></i>

                                                {{ $startup->industry }}

                                            </span>

                                        @endif


                                        @if($startup->funding_stage)

                                            <span class="startup-meta-item">

                                                <i class="bi bi-stack"></i>

                                                {{ $startup->funding_stage }}

                                            </span>

                                        @endif


                                        @if($startup->category)

                                            <span class="startup-meta-item">

                                                <i class="bi bi-grid"></i>

                                                {{ $startup->category }}

                                            </span>

                                        @endif

                                    </div>


                                    @if($descriptionText !== '')

                                        <p class="startup-description">

                                            {{ \Illuminate\Support\Str::limit(
                                                $descriptionText,
                                                220
                                            ) }}

                                        </p>

                                    @endif

                                </div>

                            </div>


                            {{-- =================================================
                                 THREE DOT MENU
                            ================================================== --}}

                            <div class="startup-menu-wrap">

                                <button type="button"
                                        class="startup-menu-toggle"
                                        onclick="toggleStartupMenu({{ $startup->id }})"
                                        aria-label="Startup actions">

                                    <i class="bi bi-three-dots-vertical"></i>

                                </button>


                                <div id="startup-menu-{{ $startup->id }}"
                                     class="startup-menu">


                                    {{-- VIEW PROFILE --}}

                                    <a href="{{ route('employer.startup-profile.show', [
                                                'startupProfile' => $startup->id
                                            ]) }}"
                                       class="startup-menu-item">

                                        <i class="bi bi-eye"></i>

                                        <span>
                                            View Profile
                                        </span>

                                    </a>


                                    {{-- EDIT PROFILE --}}

                                    <a href="{{ route('employer.startup-profile.edit', [
                                                'startupProfile' => $startup->id
                                            ]) }}"
                                       class="startup-menu-item">

                                        <i class="bi bi-pencil"></i>

                                        <span>
                                            Edit Profile
                                        </span>

                                    </a>


                                    <div class="startup-menu-divider"></div>


                                    {{-- =================================================
                                         JOB SECTION
                                    ================================================== --}}

                                    {{-- CREATE JOB --}}

                                    <a href="{{ route(
                                                'employer.jobs.create',
                                                [
                                                    'startup_profile_id' => $startup->id
                                                ]
                                            ) }}"
                                       class="startup-menu-item">

                                        <i class="bi bi-plus-circle"></i>

                                        <span>
                                            Create Job Post
                                        </span>

                                    </a>


                                    {{-- SHOW JOBS --}}

                                    <a href="{{ route('employer.startup-profile.jobs', [
                                                'startupProfile' => $startup->id
                                            ]) }}"
                                       class="startup-menu-item">

                                        <i class="bi bi-list-ul"></i>

                                        <span>
                                            Show Jobs
                                        </span>

                                    </a>


                                    <div class="startup-menu-divider"></div>


                                    {{-- =================================================
                                         INTERNSHIP SECTION
                                    ================================================== --}}

                                    {{-- CREATE INTERNSHIP --}}

                                    <a href="{{ route(
                                                'employer.internships.create',
                                                [
                                                    'startup_profile_id' => $startup->id
                                                ]
                                            ) }}"
                                       class="startup-menu-item">

                                        <i class="bi bi-mortarboard"></i>

                                        <span>
                                            Create Internship
                                        </span>

                                    </a>


                                    {{-- SHOW INTERNSHIPS --}}

                                    <a href="{{ route('employer.startup-profile.internships', [
                                                'startupProfile' => $startup->id
                                            ]) }}"
                                       class="startup-menu-item">

                                        <i class="bi bi-briefcase"></i>

                                        <span>
                                            Show Internships
                                        </span>

                                    </a>


                                    {{-- =================================================
                                         PUBLISH / UNPUBLISH
                                    ================================================== --}}

                                    @if($startupStatus === 'approved')

                                        <div class="startup-menu-divider"></div>

                                        <form action="{{ route('employer.startup-profile.toggle', [
                                                    'startupProfile' => $startup->id
                                                ]) }}"
                                              method="POST"
                                              style="margin:0;">

                                            @csrf

                                            <button type="submit"
                                                    class="startup-menu-item">

                                                <i class="bi bi-{{
                                                    $startup->is_published
                                                    ? 'eye-slash'
                                                    : 'globe2'
                                                }}"></i>

                                                <span>

                                                    {{
                                                        $startup->is_published
                                                        ? 'Unpublish'
                                                        : 'Publish'
                                                    }}

                                                </span>

                                            </button>

                                        </form>

                                    @endif


                                    <div class="startup-menu-divider"></div>


                                    {{-- =================================================
                                         DELETE
                                    ================================================== --}}

                                    <form action="{{ route('employer.startup-profile.destroy', [
                                                'startupProfile' => $startup->id
                                            ]) }}"
                                          method="POST"
                                          style="margin:0;"
                                          onsubmit="return confirm('Are you sure you want to delete this startup profile? This action cannot be undone.');">

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit"
                                                class="startup-menu-item danger">

                                            <i class="bi bi-trash3"></i>

                                            <span>
                                                Delete Profile
                                            </span>

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             STATS
                        ================================================== --}}

                        <div class="startup-stats">


                            {{-- TEAM SIZE --}}

                            <div class="startup-stat startup-stat-blue">

                                <span class="startup-stat-icon">

                                    <i class="bi bi-people"></i>

                                </span>

                                <div>

                                    <span class="startup-stat-number">

                                        {{ $startup->team_size ?: '—' }}

                                    </span>

                                    <span class="startup-stat-label">

                                        Team Size

                                    </span>

                                </div>

                            </div>


                            {{-- STAGE --}}

                            <div class="startup-stat startup-stat-green">

                                <span class="startup-stat-icon">

                                    <i class="bi bi-graph-up-arrow"></i>

                                </span>

                                <div>

                                    <span class="startup-stat-number">

                                        {{ $startup->startup_stage ?: '—' }}

                                    </span>

                                    <span class="startup-stat-label">

                                        Stage

                                    </span>

                                </div>

                            </div>


                            {{-- FOUNDED --}}

                            <div class="startup-stat startup-stat-orange">

                                <span class="startup-stat-icon">

                                    <i class="bi bi-calendar-event"></i>

                                </span>

                                <div>

                                    <span class="startup-stat-number">

                                        {{ $startup->founded_year ?: '—' }}

                                    </span>

                                    <span class="startup-stat-label">

                                        Founded

                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             FOOTER
                        ================================================== --}}

                        <div class="startup-card-footer">


                            <div class="startup-status-area">


                                {{-- APPROVAL STATUS --}}

                                <span class="startup-status {{ $approvalClass }}">

                                    <span class="status-dot"></span>

                                    {{ $approvalLabel }}

                                </span>


                                {{-- PUBLISHED STATUS --}}

                                @if($startup->is_published)

                                    <span class="startup-status startup-status-live">

                                        <span class="status-dot"></span>

                                        Live

                                    </span>

                                @else

                                    <span class="startup-status startup-status-draft">

                                        <span class="status-dot"></span>

                                        Not Published

                                    </span>

                                @endif


                                {{-- UPDATED --}}

                                @if($startup->updated_at)

                                    <span class="startup-posted-time">

                                        Updated
                                        {{ $startup->updated_at->diffForHumans() }}

                                    </span>

                                @endif

                            </div>


                            <div class="startup-actions">


                                {{-- VIEW --}}

                                <a href="{{ route('employer.startup-profile.show', [
                                            'startupProfile' => $startup->id
                                        ]) }}"
                                   class="startup-action-btn startup-view-btn">

                                    <i class="bi bi-eye"></i>

                                    View Profile

                                </a>


                                {{-- EDIT --}}

                                <a href="{{ route('employer.startup-profile.edit', [
                                            'startupProfile' => $startup->id
                                        ]) }}"
                                   class="startup-action-btn startup-edit-btn">

                                    <i class="bi bi-pencil-square"></i>

                                    Edit Profile

                                </a>

                            </div>

                        </div>

                    </div>

                </article>


            @empty


                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="startups-empty">

                    <div class="startups-empty-icon">

                        <i class="bi bi-rocket-takeoff"></i>

                    </div>


                    <h3>

                        @if($hasFilters)

                            No Matching Startup Profiles Found

                        @else

                            No Startup Profiles Yet

                        @endif

                    </h3>


                    <p>

                        @if($hasFilters)

                            Try changing your search or filters to find
                            another startup profile.

                        @else

                            Create your first startup profile and build
                            a professional public presence for your company.

                        @endif

                    </p>


                    @if($hasFilters)

                        <a href="{{ route(
                                    'employer.startup-profile.index'
                                ) }}"
                           class="startups-primary-btn">

                            <i class="bi bi-arrow-counterclockwise"></i>

                            Clear Filters

                        </a>

                    @else

                        <a href="{{ route(
                                    'employer.startup-profile.create'
                                ) }}"
                           class="startups-primary-btn">

                            <i class="bi bi-plus-lg"></i>

                            Create Your First Profile

                        </a>

                    @endif

                </div>

            @endforelse


            {{-- =================================================
                 PAGINATION
            ================================================== --}}

            @if($isPaginated && method_exists($startupProfiles, 'hasPages') && $startupProfiles->hasPages())

                @php
                    $startupProfiles->withQueryString()->fragment('startup-list');

                    $current = $startupProfiles->currentPage();
                    $last    = $startupProfiles->lastPage();
                    $start   = max(1, $current - 1);
                    $end     = min($last, $current + 1);
                @endphp

                <div class="startups-pagination">
                    <nav class="startups-pager" role="navigation" aria-label="Startup profiles pagination">

                        <p class="startups-pager-info">
                            Showing
                            <strong>{{ $startupProfiles->firstItem() }}</strong>
                            –
                            <strong>{{ $startupProfiles->lastItem() }}</strong>
                            of
                            <strong>{{ $startupProfiles->total() }}</strong>
                            startup profiles
                        </p>

                        <ul class="startups-pager-list">

                            {{-- Previous --}}
                            <li>
                                @if($startupProfiles->onFirstPage())
                                    <span class="startups-page-link is-disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="startups-page-text">Prev</span>
                                    </span>
                                @else
                                    <a class="startups-page-link" href="{{ $startupProfiles->previousPageUrl() }}" rel="prev" aria-label="Previous page">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="startups-page-text">Prev</span>
                                    </a>
                                @endif
                            </li>

                            {{-- First page + dots --}}
                            @if($start > 1)
                                <li><a class="startups-page-link" href="{{ $startupProfiles->url(1) }}" aria-label="Go to page 1">1</a></li>
                                @if($start > 2)
                                    <li><span class="startups-page-link is-dots">…</span></li>
                                @endif
                            @endif

                            {{-- Page window --}}
                            @for($page = $start; $page <= $end; $page++)
                                <li>
                                    @if($page === $current)
                                        <span class="startups-page-link is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a class="startups-page-link" href="{{ $startupProfiles->url($page) }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                    @endif
                                </li>
                            @endfor

                            {{-- Dots + last page --}}
                            @if($end < $last)
                                @if($end < $last - 1)
                                    <li><span class="startups-page-link is-dots">…</span></li>
                                @endif
                                <li><a class="startups-page-link" href="{{ $startupProfiles->url($last) }}" aria-label="Go to page {{ $last }}">{{ $last }}</a></li>
                            @endif

                            {{-- Next --}}
                            <li>
                                @if($startupProfiles->hasMorePages())
                                    <a class="startups-page-link" href="{{ $startupProfiles->nextPageUrl() }}" rel="next" aria-label="Next page">
                                        <span class="startups-page-text">Next</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="startups-page-link is-disabled" aria-disabled="true">
                                        <span class="startups-page-text">Next</span>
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

        <aside class="startups-sidebar">


            {{-- =================================================
                 CTA
            ================================================== --}}

            <div class="sidebar-cta">

                <div class="sidebar-cta-content">

                    <h3>
                        Ready to Be Discovered?
                    </h3>

                    <p>

                        Create a startup profile and show candidates
                        what makes your team worth joining.

                    </p>


                    <a href="{{ route(
                                'employer.startup-profile.create'
                            ) }}"
                       class="sidebar-cta-btn">

                        Create Profile

                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>


            {{-- =================================================
                 OVERVIEW
            ================================================== --}}

            <div class="sidebar-card">

                <h3 class="sidebar-card-title">
                    Profile Overview
                </h3>


                <div class="sidebar-overview">


                    <div class="sidebar-overview-row">

                        <span class="sidebar-overview-label">
                            Total Profiles
                        </span>

                        <span class="sidebar-overview-value">
                            {{ $totalProfiles }}
                        </span>

                    </div>


                    <div class="sidebar-overview-row">

                        <span class="sidebar-overview-label">
                            Approved
                        </span>

                        <span class="sidebar-overview-value">

                            {{
                                $startupProfiles->filter(function ($profile) {
                                    return strtolower((string) $profile->status)
                                        === 'approved';
                                })->count()
                            }}

                        </span>

                    </div>


                    <div class="sidebar-overview-row">

                        <span class="sidebar-overview-label">
                            Pending Review
                        </span>

                        <span class="sidebar-overview-value">

                            {{
                                $startupProfiles->filter(function ($profile) {
                                    return strtolower((string) $profile->status)
                                        === 'pending';
                                })->count()
                            }}

                        </span>

                    </div>


                    <div class="sidebar-overview-row">

                        <span class="sidebar-overview-label">
                            Live
                        </span>

                        <span class="sidebar-overview-value">

                            {{
                                $startupProfiles
                                    ->where('is_published', true)
                                    ->count()
                            }}

                        </span>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 PROFILE TIPS
            ================================================== --}}

            <div class="sidebar-card">

                <h3 class="sidebar-card-title">
                    Build a Strong Profile
                </h3>


                <div class="sidebar-list">


                    <div class="sidebar-list-item">

                        <span class="sidebar-check">

                            <i class="bi bi-check-lg"></i>

                        </span>

                        <span>

                            Use a clear logo and an attractive cover image.

                        </span>

                    </div>


                    <div class="sidebar-list-item">

                        <span class="sidebar-check">

                            <i class="bi bi-check-lg"></i>

                        </span>

                        <span>

                            Clearly explain your mission and what your
                            startup does.

                        </span>

                    </div>


                    <div class="sidebar-list-item">

                        <span class="sidebar-check">

                            <i class="bi bi-check-lg"></i>

                        </span>

                        <span>

                            Add your products, services and technologies.

                        </span>

                    </div>


                    <div class="sidebar-list-item">

                        <span class="sidebar-check">

                            <i class="bi bi-check-lg"></i>

                        </span>

                        <span>

                            Select the members and opportunities relevant
                            to your startup.

                        </span>

                    </div>


                    <div class="sidebar-list-item">

                        <span class="sidebar-check">

                            <i class="bi bi-check-lg"></i>

                        </span>

                        <span>

                            Connect relevant jobs and internships to your
                            startup profile.

                        </span>

                    </div>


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

    /* =========================================================
       THREE DOT MENU
    ========================================================= */

    function toggleStartupMenu(startupId) {

        const menu = document.getElementById(
            'startup-menu-' + startupId
        );

        if (!menu) {
            return;
        }

        const isOpen = menu.classList.contains('show');


        document
            .querySelectorAll('.startup-menu.show')
            .forEach(function (openMenu) {

                openMenu.classList.remove('show');

            });


        if (!isOpen) {

            menu.classList.add('show');

        }

    }


    /* =========================================================
       CLOSE MENUS WHEN CLICKING OUTSIDE
    ========================================================= */

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.startup-menu-wrap')) {

            document
                .querySelectorAll('.startup-menu.show')
                .forEach(function (menu) {

                    menu.classList.remove('show');

                });

        }

    });


    /* =========================================================
       ESCAPE KEY CLOSES MENUS
    ========================================================= */

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {
            return;
        }


        document
            .querySelectorAll('.startup-menu.show')
            .forEach(function (menu) {

                menu.classList.remove('show');

            });

    });


    /* =========================================================
       SEARCH / FILTER
       AFTER SUBMIT, STAY AT STARTUP SECTION
    ========================================================= */

    document.addEventListener('DOMContentLoaded', function () {

        const params = new URLSearchParams(
            window.location.search
        );

        const hasFilters =
            params.has('search') ||
            params.has('status');

        const startupList =
            document.getElementById('startup-list');


        /*
        |--------------------------------------------------------------------------
        | FILTERED SEARCH
        |--------------------------------------------------------------------------
        */

        if (hasFilters && startupList) {

            setTimeout(function () {

                startupList.scrollIntoView({
                    behavior: 'auto',
                    block: 'start'
                });

            }, 50);

        }


        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */

        if (
            window.location.hash === '#startup-list' &&
            startupList
        ) {

            setTimeout(function () {

                startupList.scrollIntoView({
                    behavior: 'auto',
                    block: 'start'
                });

            }, 100);

        }

    });

</script>

@endsection