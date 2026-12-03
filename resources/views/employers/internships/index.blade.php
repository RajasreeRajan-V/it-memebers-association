@extends('layouts.app')

@section('title', 'My Internships')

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

    .internships-page {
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

    .internships-page *,
    .internships-page button,
    .internships-page input,
    .internships-page select,
    .internships-page textarea {
        font-family: var(--font-sans);
    }

    .internships-page h1,
    .internships-page h2,
    .internships-page h3,
    .internships-page p {
        margin-top: 0;
    }

    /* =========================================================
       HERO
    ========================================================= */

    .internships-hero {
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

    .internships-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 36px 24px 64px;
    }

    .internships-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 28px;
        align-items: start;
    }

    .internships-main {
        min-width: 0;
    }

    #internship-list {
        scroll-margin-top: 20px;
    }

    /* =========================================================
       SUCCESS BANNER
    ========================================================= */

    .internships-success {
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

    .internships-list-header {
        position: relative;
        min-height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 22px;
    }

    .internships-list-header > div {
        text-align: center;
    }

    .internships-list-title {
        margin: 0;
        color: #0f172a;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.015em;
    }

    .internships-list-subtitle {
        margin: 6px 0 0;
        color: #94a3b8;
        font-size: var(--fs-sm);
        line-height: 1.5;
    }

    .internships-count {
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

    .internships-search-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        margin-bottom: 20px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .03);
    }

    .internships-search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 170px auto auto;
        gap: 10px;
        align-items: center;
    }

    .internships-search-input-wrap {
        position: relative;
        min-width: 0;
    }

    .internships-search-input-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: var(--fs-base);
        pointer-events: none;
    }

    .internships-search-input,
    .internships-search-select {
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

    .internships-search-input {
        padding: 0 12px 0 38px;
    }

    .internships-search-input::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    .internships-search-select {
        padding: 0 32px 0 12px;
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        text-overflow: ellipsis;
    }

    .internships-search-input:focus,
    .internships-search-select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    }

    .internships-search-btn,
    .internships-clear-btn {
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

    .internships-search-btn {
        padding: 0 20px;
        border: 0;
        background: #3376f2;
        color: #fff;
        cursor: pointer;
    }

    .internships-search-btn:hover {
        background: #245fd0;
    }

    .internships-clear-btn {
        padding: 0 16px;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        text-decoration: none;
    }

    .internships-clear-btn:hover {
        background: #f8fafc;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .internships-search-result {
        margin-top: 10px;
        padding: 0 4px;
        color: #94a3b8;
        font-size: var(--fs-sm);
        overflow-wrap: anywhere;
    }

    .internships-search-result strong {
        color: #64748b;
        font-weight: var(--fw-semibold);
    }

    /* =========================================================
       ACTIVE FILTER BADGE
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
       INTERNSHIP CARD
    ========================================================= */

    .employer-internship-card {
        position: relative;
        z-index: 1;
        background: #fff;
        border: 1px solid #dfe6ef;
        border-radius: 16px;
        margin-bottom: 16px;
        overflow: visible;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    /* The card whose menu is open sits above every other card */
    .employer-internship-card.menu-open {
        z-index: 1000 !important;
    }

    .employer-internship-card:hover {
        border-color: #cbd9ee;
        box-shadow: 0 8px 25px rgba(15, 23, 42, .06);
    }

    .employer-internship-card-inner {
        padding: 22px 24px 20px;
    }

    .internship-card-top {
        position: relative;
        display: flex;
        justify-content: space-between;
        gap: 16px;
    }

    .internship-main-info {
        min-width: 0;
        flex: 1;
    }

    .internship-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
        padding-right: 52px;
    }

    .internship-card-title {
        margin: 0;
        color: #111827;
        font-size: var(--fs-lg);
        line-height: 1.35;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
        word-break: break-word;
    }

    /* =========================================================
       INTERNSHIP TYPE
    ========================================================= */

    .internship-type {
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

    .internship-type-paid {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .internship-type-unpaid {
        background: #f1f5f9;
        color: #475569;
        border-color: #e2e8f0;
    }

    .internship-type-summer {
        background: #fff7ed;
        color: #c2410c;
        border-color: #fed7aa;
    }

    .internship-type-winter {
        background: #f5f3ff;
        color: #7c3aed;
        border-color: #ddd6fe;
    }

    .internship-type-full_time {
        background: #eaf2ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .internship-type-part_time {
        background: #fdf4ff;
        color: #a21caf;
        border-color: #f5d0fe;
    }

    .internship-type-default {
        background: #eaf2ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    /* =========================================================
       COMPANY / LOCATION
    ========================================================= */

    .internship-company-location {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        color: #64748b;
        font-size: var(--fs-base);
        margin-bottom: 10px;
    }

    .internship-company-location i {
        color: #64748b;
        font-size: var(--fs-base);
    }

    .internship-company-name {
        font-weight: var(--fw-semibold);
        color: #475569;
        overflow-wrap: anywhere;
    }

    .startup-internship-badge {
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

    .startup-internship-badge i {
        color: #2563eb;
        font-size: var(--fs-xs);
    }

    .internship-separator {
        color: #cbd5e1;
    }

    .internship-location {
        color: #64748b;
        font-weight: var(--fw-medium);
        overflow-wrap: anywhere;
    }

    .internship-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 18px;
        color: #64748b;
        font-size: var(--fs-sm);
    }

    .internship-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .internship-meta-item i {
        color: #94a3b8;
        font-size: var(--fs-sm);
    }

    /* =========================================================
       THREE DOT MENU
    ========================================================= */

    .internship-menu-wrap {
        position: absolute;
        top: 0;
        right: 0;
        z-index: 50;
    }

    .internship-menu-toggle {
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

    .internship-menu-toggle:hover,
    .internship-menu-toggle:focus {
        background: #dbeafe;
        border-color: #60a5fa;
        color: #1d4ed8;
        outline: none;
        transform: translateY(-1px);
    }

    .internship-menu {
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

    .internship-menu.show {
        display: block;
    }

    .internship-menu-item {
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

    .internship-menu-item:hover {
        background: #f8fafc;
        color: #2563eb;
    }

    .internship-menu-item i {
        width: 18px;
        color: #64748b;
        font-size: var(--fs-md);
    }

    .internship-menu-item:hover i {
        color: #2563eb;
    }

    .internship-menu-divider {
        height: 1px;
        background: #eef2f7;
        margin: 6px 2px;
    }

    .internship-menu-item.danger,
    .internship-menu-item.danger i {
        color: #dc2626;
    }

    .internship-menu-item.danger:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    /* =========================================================
       INTERNSHIP STATS
    ========================================================= */

    .internship-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .internship-stat {
        min-height: 64px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f8fafc;
        min-width: 0;
    }

    .internship-stat > div {
        min-width: 0;
    }

    .internship-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: var(--fs-md);
    }

    .internship-stat-blue .internship-stat-icon {
        background: #eaf2ff;
        color: #2563eb;
    }

    .internship-stat-green .internship-stat-icon {
        background: #ecfdf5;
        color: #059669;
    }

    .internship-stat-orange .internship-stat-icon {
        background: #fff7ed;
        color: #ea580c;
    }

    .internship-stat-number {
        display: block;
        color: #172033;
        font-size: var(--fs-lg);
        line-height: 1.1;
        font-weight: var(--fw-bold);
        overflow-wrap: anywhere;
    }

    .internship-stat-label {
        display: block;
        margin-top: 4px;
        color: #94a3b8;
        font-size: var(--fs-xs);
        line-height: 1.2;
    }

    /* =========================================================
       CARD FOOTER
    ========================================================= */

    .internship-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-top: 18px;
    }

    .internship-status-area {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .internship-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
    }

    .internship-status-active {
        color: #047857;
        background: #ecfdf5;
    }

    .internship-status-closed {
        color: #64748b;
        background: #f1f5f9;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .internship-posted-time {
        color: #94a3b8;
        font-size: var(--fs-sm);
    }

    .internship-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .internship-action-btn {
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
        -webkit-tap-highlight-color: transparent;
    }

    .internship-view-btn {
        color: #2563eb;
        background: #eef4ff;
        border: 1px solid #dbeafe;
    }

    .internship-view-btn:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .internship-modules-btn {
        color: #6d28d9;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
    }

    .internship-modules-btn:hover {
        background: #ede9fe;
        border-color: #c4b5fd;
        color: #5b21b6;
    }

    .internship-applications-btn {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .internship-applications-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       EMPTY
    ========================================================= */

    .internships-empty {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 56px 24px;
        text-align: center;
    }

    .internships-empty-icon {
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

    .internships-empty h3 {
        margin: 0 0 8px;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        color: #172033;
    }

    .internships-empty p {
        margin: 0 auto 22px;
        max-width: 420px;
        color: #94a3b8;
        font-size: var(--fs-base);
        line-height: 1.7;
    }

    .internships-primary-btn {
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

    .internships-primary-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .internships-pagination {
        margin-top: 22px;
    }

    .internships-pager {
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

    .internships-pager-info {
        margin: 0;
        color: #64748b;
        font-size: var(--fs-base);
    }

    .internships-pager-info strong {
        color: #172033;
        font-weight: var(--fw-bold);
    }

    .internships-pager-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .internships-page-link {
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

    a.internships-page-link:hover {
        background: #eef4ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    a.internships-page-link:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 2px;
    }

    .internships-page-link.is-active {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .28);
    }

    .internships-page-link.is-disabled {
        opacity: .45;
        cursor: not-allowed;
        background: #f8fafc;
    }

    .internships-page-link.is-dots {
        border-color: transparent;
        background: transparent;
        min-width: 24px;
        padding: 0 4px;
    }

    /* =========================================================
       SIDEBAR
    ========================================================= */

    .internships-sidebar {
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
       MODAL
    ========================================================= */

    .internship-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        font-family: var(--font-sans);
    }

    .internship-modal.is-open {
        display: flex;
    }

    .internship-modal-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, .58);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .internship-modal-card {
        position: relative;
        z-index: 2;
        width: min(720px, 100%);
        max-height: 88vh;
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
        animation: internshipModalIn .18s ease;
    }

    .internship-modal-card *,
    .internship-modal-card button {
        font-family: var(--font-sans);
    }

    @keyframes internshipModalIn {
        from {
            opacity: 0;
            transform: translateY(10px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    body.internship-modal-open {
        overflow: hidden;
    }

    .internship-modal-close {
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

    .internship-modal-close:hover {
        background: #f8fafc;
        color: #ef4444;
        border-color: #fecaca;
    }

    .internship-modal-header {
        display: flex;
        gap: 16px;
        padding: 26px 60px 20px 26px;
        border-bottom: 1px solid #f1f5f9;
    }

    .internship-modal-icon {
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

    .internship-modal-header-content {
        min-width: 0;
    }

    .internship-modal-title {
        margin: 8px 0 6px;
        color: #111827;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
        word-break: break-word;
    }

    .internship-modal-company {
        margin: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        color: #64748b;
        font-size: var(--fs-base);
    }

    .internship-modal-company i {
        margin-right: 0;
    }

    .internship-modal-body {
        padding: 22px 26px 24px;
    }

    .internship-modal-meta-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .internship-modal-meta {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        background: #f8fafc;
        min-width: 0;
    }

    .internship-modal-meta > i {
        color: #3376f2;
        font-size: var(--fs-md);
        width: 18px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .internship-modal-meta > div {
        min-width: 0;
    }

    .internship-modal-meta-label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.2;
        font-weight: var(--fw-semibold);
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .internship-modal-meta-value {
        display: block;
        margin-top: 5px;
        color: #172033;
        font-size: var(--fs-base);
        line-height: 1.45;
        font-weight: var(--fw-semibold);
        word-break: break-word;
    }

    .internship-modal-section {
        margin-top: 24px;
    }

    .internship-modal-section-title {
        margin: 0 0 10px;
        color: #172033;
        font-size: var(--fs-md);
        line-height: 1.3;
        font-weight: var(--fw-bold);
    }

    .internship-modal-description {
        color: #64748b;
        font-size: var(--fs-base);
        line-height: 1.75;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .internship-modal-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .internship-modal-skill {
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

    .internship-modal-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 24px;
    }

    .internship-modal-stat {
        padding: 14px;
        border-radius: 12px;
        background: #f8fafc;
        text-align: center;
        border: 1px solid #eef2f7;
        min-width: 0;
    }

    .internship-modal-stat strong {
        display: block;
        color: #172033;
        font-size: var(--fs-lg);
        line-height: 1.1;
        font-weight: var(--fw-bold);
        overflow-wrap: anywhere;
    }

    .internship-modal-stat span {
        display: block;
        margin-top: 5px;
        color: #94a3b8;
        font-size: var(--fs-xs);
    }

    .internship-modal-footer {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        padding: 16px 26px 22px;
        border-top: 1px solid #f1f5f9;
    }

    .internship-modal-secondary,
    .internship-modal-primary {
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

    .internship-modal-secondary {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
    }

    .internship-modal-secondary:hover {
        background: #f8fafc;
        color: #334155;
    }

    .internship-modal-primary {
        border: 1px solid #2563eb;
        background: #2563eb;
        color: #fff;
    }

    .internship-modal-primary:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1080px) {

        .internships-layout {
            grid-template-columns: 1fr;
        }

        .internships-sidebar {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .sidebar-cta {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 1000px) {

        .internships-search-form {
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

        .internships-search-form {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        }

        .internships-search-input-wrap {
            grid-column: 1 / -1;
        }

        .internships-search-btn,
        .internships-clear-btn {
            width: 100%;
        }
    }

    /* iOS Safari zooms into any field whose font-size is under 16px.
       Forcing 16px on phones/tablets stops the zoom-in on focus. */
    @media (max-width: 991px) {

        .internships-search-input,
        .internships-search-select,
        .internships-page input,
        .internships-page select,
        .internships-page textarea,
        .internships-page input[type="text"],
        .internships-page input[type="search"] {
            font-size: 16px !important;
        }

        .internships-search-input,
        .internships-search-select,
        .internships-search-btn,
        .internships-clear-btn {
            height: 46px;
        }

        .internships-search-input {
            padding-left: 38px;
        }

        .internships-search-input-wrap i {
            left: 14px;
            font-size: var(--fs-md);
        }

        .internships-search-card {
            padding: 12px;
        }
    }

    @media (max-width: 700px) {

        .internships-container {
            padding: 26px 16px 44px;
        }

        .hero-inner {
            padding: 34px 18px 32px;
        }

        .hero-title {
            font-size: 34px;
        }

        .internships-sidebar {
            grid-template-columns: 1fr;
        }

        .internships-list-header {
            padding: 0 48px;
            min-height: 54px;
        }

        .internships-list-title {
            font-size: 20px;
        }

        .employer-internship-card-inner {
            padding: 18px;
        }

        /* Stats as a compact 3-column row instead of a tall stack */
        .internship-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .internship-stat {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            padding: 12px;
        }

        .internship-card-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        /* Actions: 3 equal buttons in one row where they fit */
        .internship-actions {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            justify-content: stretch;
        }

        .internship-action-btn {
            width: 100%;
            min-height: 44px;
            padding: 0 6px;
        }

        /* Bigger tap targets */
        .internship-menu-toggle {
            width: 44px;
            height: 44px;
        }

        .internship-menu {
            width: 240px;
            top: 52px;
        }

        .internship-menu-item {
            min-height: 46px;
            padding: 10px 14px;
        }

        .sidebar-cta-btn {
            min-height: 44px;
            padding: 0 20px;
            font-size: var(--fs-base);
        }

        .internships-primary-btn {
            min-height: 46px;
            padding: 0 22px;
        }

        .internships-empty {
            padding: 40px 18px;
        }

        /* Modal */
        .internship-modal-card {
            max-height: 90vh;
            max-height: 90dvh;
        }

        .internship-modal-close {
            width: 40px;
            height: 40px;
            top: 12px;
            right: 12px;
        }

        .internship-modal-secondary,
        .internship-modal-primary {
            min-height: 46px;
        }

        /* Pagination */
        .internships-pager {
            flex-direction: column;
            align-items: center;
        }

        .internships-page-text {
            display: none;
        }

        .internships-page-link {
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

        .internships-container {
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

        .internships-search-form {
            grid-template-columns: 1fr;
        }

        .internships-search-input-wrap {
            grid-column: auto;
        }

        .internships-search-btn,
        .internships-clear-btn {
            width: 100%;
        }

        .internship-modal {
            padding: 10px;
        }

        .internship-modal-card {
            max-height: 92vh;
            max-height: 92dvh;
            border-radius: 16px;
        }

        .internship-modal-header {
            padding: 20px 56px 16px 18px;
        }

        .internship-modal-body {
            padding: 18px;
        }

        .internship-modal-meta-grid {
            grid-template-columns: 1fr;
        }

        .internship-modal-stats {
            grid-template-columns: 1fr;
        }

        .internship-modal-footer {
            padding: 14px 18px calc(18px + env(safe-area-inset-bottom, 0px));
            flex-direction: column;
        }

        .internship-modal-primary,
        .internship-modal-secondary {
            width: 100%;
        }
    }

    @media (max-width: 450px) {

        .employer-internship-card {
            border-radius: 14px;
        }

        .employer-internship-card-inner {
            padding: 16px;
        }

        .internship-card-title {
            font-size: var(--fs-md);
        }

        /* Actions: stack vertically on very small screens */
        .internship-actions {
            grid-template-columns: 1fr;
        }

        .internship-modal-title {
            font-size: var(--fs-lg);
        }

        .sidebar-card {
            padding: 20px;
        }

        .sidebar-cta {
            padding: 22px;
        }

        .internships-list-header {
            padding: 0 40px;
        }
    }

    @media (max-width: 360px) {

        .hero-title {
            font-size: 27px;
        }

        .internship-stats {
            grid-template-columns: 1fr;
        }

        .internship-stat {
            flex-direction: row;
            align-items: center;
        }
    }

    /* Touch devices: no sticky hover lift */
    @media (hover: none) {
        .hero-primary-btn:hover,
        .internship-menu-toggle:hover,
        .internship-menu-toggle:focus {
            transform: none;
        }
    }
</style>


<div class="internships-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="internships-hero">

    <div class="hero-inner">

        <div class="hero-left">

            <span class="hero-badge">

                <svg fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                </svg>

                BUILD YOUR NEXT GENERATION

            </span>


            <h1 class="hero-title">

                Discover Talent,

                <span>
                    Build Your Future
                </span>

            </h1>


            <p class="hero-description">

                Post internships, connect with emerging talent, review applications,
                create learning modules, assign practical tasks, and build a pipeline
                of future hires with confidence.

            </p>


            <div class="hero-buttons">

                <a
                    href="{{ route('employer.internships.create') }}"
                    class="hero-primary-btn"
                >

                    <i class="bi bi-plus-lg"></i>

                    Post an Internship

                </a>


                <a
                    href="#internship-list"
                    class="hero-secondary-btn"
                >

                    View My Internships

                </a>

            </div>

        </div>


        <div class="hero-image-wrap">

            <img
                src="{{ asset('assets/img/ppp.webp') }}"
                alt="Discover emerging talent"
                class="hero-image"
                onerror="this.style.display='none'"
            >


            <div class="floating-card floating-card-one">

                <span class="floating-icon floating-icon-blue">
                    <i class="bi bi-check-lg"></i>
                </span>

                <div>
                    <p class="floating-title">Verified Students</p>
                    <p class="floating-subtitle">Genuine profiles</p>
                </div>

            </div>


            <div class="floating-card floating-card-two">

                <span class="floating-icon floating-icon-purple">
                    <i class="bi bi-stars"></i>
                </span>

                <div>
                    <p class="floating-title">Smart Matching</p>
                    <p class="floating-subtitle">Find relevant talent</p>
                </div>

            </div>


            <div class="floating-card floating-card-three">

                <span class="floating-icon floating-icon-green">
                    <i class="bi bi-lightning-charge-fill"></i>
                </span>

                <div>
                    <p class="floating-title">Faster Onboarding</p>
                    <p class="floating-subtitle">Build your talent pipeline</p>
                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     MAIN
====================================================== --}}

<div class="internships-container" id="internship-list">


    {{-- SUCCESS --}}

    @if(session('success'))

        <div class="internships-success" id="flash-message">

            <i class="bi bi-check-circle-fill"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- ERROR --}}

    @if(session('error'))

        <div
            class="internships-success"
            id="flash-message"
            style="background:#fef2f2;border-color:#fecaca;color:#b91c1c;"
        >

            <i class="bi bi-exclamation-circle-fill"></i>

            {{ session('error') }}

        </div>

    @endif


    @if($errors->any())

        <div
            class="internships-success"
            id="flash-message"
            style="background:#fef2f2;border-color:#fecaca;color:#b91c1c;"
        >

            <i class="bi bi-exclamation-circle-fill"></i>

            {{ $errors->first() }}

        </div>

    @endif


    <div class="internships-layout">


        {{-- =================================================
             INTERNSHIP LIST
        ================================================== --}}

        <main class="internships-main">


            {{-- HEADER --}}

            <div class="internships-list-header">

                <div>

                    <h2 class="internships-list-title">
                        My Internships
                    </h2>

                    <p class="internships-list-subtitle">

                        Manage your internships, applications and learning modules

                        @if(request()->hasAny(['search', 'status']))

                            <span class="active-filter-badge">

                                <i class="bi bi-funnel-fill"></i>

                                Filtered Results

                            </span>

                        @endif

                    </p>

                </div>


                <span class="internships-count">
                    {{ $internships->total() ?? $internships->count() }}
                </span>

            </div>



            {{-- =================================================
                 SEARCH / FILTER
            ================================================== --}}

            <div class="internships-search-card">

                <form
                    action="{{ route('employer.internships.index') }}"
                    method="GET"
                    class="internships-search-form"
                    id="internshipSearchForm"
                >

                    {{-- SEARCH --}}

                    <div class="internships-search-input-wrap">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            name="search"
                            class="internships-search-input"
                            value="{{ request('search') }}"
                            placeholder="Search internships by title..."
                            enterkeyhint="search"
                            autocomplete="off"
                            autocapitalize="off"
                            spellcheck="false"
                        >

                    </div>


                    {{-- STATUS --}}

                    <select
                        name="status"
                        class="internships-search-select"
                    >

                        <option value="">
                            All Status
                        </option>

                        <option
                            value="active"
                            {{ request('status') === 'active' ? 'selected' : '' }}
                        >
                            Active
                        </option>

                        <option
                            value="closed"
                            {{ request('status') === 'closed' ? 'selected' : '' }}
                        >
                            Closed
                        </option>

                    </select>


                    {{-- SEARCH BUTTON --}}

                    <button
                        type="submit"
                        class="internships-search-btn"
                    >

                        <i class="bi bi-search"></i>

                        Search

                    </button>


                    {{-- CLEAR BUTTON --}}

                    @if(request()->hasAny(['search', 'status']))

                        <a
                            href="{{ route('employer.internships.index') }}"
                            class="internships-clear-btn"
                        >

                            <i class="bi bi-x-lg"></i>

                            Clear

                        </a>

                    @endif

                </form>


                {{-- RESULT TEXT --}}

                @if(request()->hasAny(['search', 'status']))

                    <div class="internships-search-result">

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
                 INTERNSHIP CARDS
            ================================================== --}}

            @forelse($internships as $internship)

                @php

                    /* TITLE */

                    $internshipTitle = $internship->title ?? 'Untitled Internship';


                    /* TYPE */

                    $internshipTypeRaw = $internship->internship_type ?? 'internship';

                    $internshipTypeKey = strtolower(
                        str_replace(
                            [' ', '-'],
                            '_',
                            trim((string) $internshipTypeRaw)
                        )
                    );

                    $internshipTypeLabel = ucwords(
                        str_replace('_', ' ', $internshipTypeKey)
                    );

                    $internshipTypeClass = match ($internshipTypeKey) {

                        'paid'      => 'internship-type-paid',
                        'unpaid'    => 'internship-type-unpaid',
                        'stipend'   => 'internship-type-summer',
                        'summer'    => 'internship-type-summer',
                        'winter'    => 'internship-type-winter',
                        'full_time' => 'internship-type-full_time',
                        'part_time' => 'internship-type-part_time',
                        default     => 'internship-type-default',

                    };


                    /* LOCATION */

                    $city     = $internship->city ?? '';
                    $state    = $internship->state ?? '';
                    $district = $internship->district ?? '';
                    $country  = $internship->country ?? '';

                    $location = implode(', ', array_filter([$city, $state]));

                    $modalLocation = implode(
                        ', ',
                        array_filter([$city, $district, $state, $country])
                    );


                    /* COMPANY / STARTUP */

                    $employerRegistration =
                        optional($internship->employer)->employerRegistration
                        ?? null;

                    $startupProfile = $internship->startupProfile ?? null;

                    $isStartupInternship =
                        !empty($internship->startup_profile_id)
                        && $startupProfile;

                    if ($isStartupInternship) {

                        $companyName = $startupProfile->startup_name ?? 'Startup';

                    } else {

                        $companyName =
                            optional($employerRegistration)->company_name
                            ?? $internship->company_name
                            ?? 'Your Company';

                    }


                    /* WORK MODE */

                    $workMode = $internship->work_mode ?? '';

                    $workModeLabel = $workMode
                        ? ucwords(
                            str_replace(
                                ['_', '-'],
                                ' ',
                                strtolower((string) $workMode)
                            )
                        )
                        : 'Not specified';


                    /* DURATION */

                    $duration = trim((string) ($internship->duration ?? ''));

                    if ($duration === '') {
                        $duration = 'Not specified';
                    }


                    /* STIPEND */

                    $stipend = trim((string) ($internship->stipend ?? ''));

                    if ($stipend === '') {
                        $stipend = 'Unpaid / Not specified';
                    }


                    /* SKILLS */

                    $skillsRaw = $internship->skills ?? null;

                    $skillsArray = [];

                    if (is_array($skillsRaw)) {

                        $skillsArray = collect($skillsRaw)
                            ->flatten()
                            ->map(fn ($skill) => trim((string) $skill))
                            ->filter()
                            ->values()
                            ->all();

                    } elseif (is_string($skillsRaw) && trim($skillsRaw) !== '') {

                        $decodedSkills = json_decode($skillsRaw, true);

                        if (
                            json_last_error() === JSON_ERROR_NONE
                            && is_array($decodedSkills)
                        ) {

                            $skillsArray = collect($decodedSkills)
                                ->flatten()
                                ->map(fn ($skill) => trim((string) $skill))
                                ->filter()
                                ->values()
                                ->all();

                        } else {

                            $skillsArray = array_values(
                                array_filter(
                                    array_map(
                                        'trim',
                                        preg_split(
                                            '/[,;\n]+/',
                                            $skillsRaw,
                                            -1,
                                            PREG_SPLIT_NO_EMPTY
                                        )
                                    )
                                )
                            );

                        }

                    }


                    /* DESCRIPTION */

                    $description = trim((string) ($internship->description ?? ''));

                    if ($description === '') {
                        $description = 'No description provided.';
                    }


                    /* COUNTS */

                    $applicationCount = $internship->applications_count ?? 0;

                    $positions = $internship->positions ?? 1;


                    /* STATUS */

                    $isActive = ($internship->status ?? 'active') === 'active';

                    $statusText = $isActive ? 'Active' : 'Closed';

                    $internshipStatusClass = $isActive
                        ? 'internship-status-active'
                        : 'internship-status-closed';


                    /* POSTED TIME */

                    $postedText = 'Recently';

                    if ($internship->created_at) {
                        $postedText = $internship->created_at->diffForHumans();
                    }

                @endphp



                {{-- =================================================
                     INTERNSHIP CARD
                ================================================== --}}

                <article class="employer-internship-card">

                    <div class="employer-internship-card-inner">


                        <div class="internship-card-top">


                            <div class="internship-main-info">


                                <div class="internship-title-row">

                                    <h3 class="internship-card-title">
                                        {{ $internshipTitle }}
                                    </h3>

                                    <span class="internship-type {{ $internshipTypeClass }}">
                                        {{ $internshipTypeLabel }}
                                    </span>

                                </div>


                                {{-- COMPANY / STARTUP --}}

                                <div class="internship-company-location">

                                    @if($isStartupInternship)

                                        <i class="bi bi-rocket-takeoff"></i>

                                        <span class="internship-company-name">
                                            {{ $companyName }}
                                        </span>

                                        <span class="startup-internship-badge">
                                            <i class="bi bi-rocket-takeoff"></i>
                                            Startup
                                        </span>

                                    @else

                                        <i class="bi bi-building"></i>

                                        <span class="internship-company-name">
                                            {{ $companyName }}
                                        </span>

                                    @endif


                                    @if($location)

                                        <span class="internship-separator">&bull;</span>

                                        <i class="bi bi-geo-alt"></i>

                                        <span class="internship-location">
                                            {{ $location }}
                                        </span>

                                    @endif

                                </div>


                                {{-- META --}}

                                <div class="internship-meta-row">

                                    @if($workModeLabel !== 'Not specified')

                                        <span class="internship-meta-item">
                                            <i class="bi bi-laptop"></i>
                                            {{ $workModeLabel }}
                                        </span>

                                    @endif


                                    @if($duration !== 'Not specified')

                                        <span class="internship-meta-item">
                                            <i class="bi bi-clock-history"></i>
                                            {{ $duration }}
                                        </span>

                                    @endif


                                    @if($applicationCount > 0)

                                        <span class="internship-meta-item">
                                            <i class="bi bi-people"></i>
                                            {{ $applicationCount }}
                                        </span>

                                    @endif


                                    @if($stipend !== 'Unpaid / Not specified')

                                        <span class="internship-meta-item">
                                            <i class="bi bi-cash"></i>
                                            {{ $stipend }}
                                        </span>

                                    @endif

                                </div>

                            </div>


                            {{-- =================================================
                                 THREE DOT MENU
                            ================================================== --}}

                            <div class="internship-menu-wrap">

                                <button
                                    type="button"
                                    class="internship-menu-toggle"
                                    onclick="toggleInternshipMenu({{ $internship->id }})"
                                    aria-label="Internship actions"
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>


                                <div
                                    id="internship-menu-{{ $internship->id }}"
                                    class="internship-menu"
                                >

                                    {{-- VIEW --}}

                                    <button
                                        type="button"
                                        class="internship-menu-item"
                                        onclick="openInternshipModal({{ $internship->id }})"
                                    >
                                        <i class="bi bi-eye"></i>
                                        <span>View</span>
                                    </button>


                                    {{-- EDIT --}}

                                    <a
                                        href="{{ route('employer.internships.edit', $internship) }}"
                                        class="internship-menu-item"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        <span>Edit</span>
                                    </a>


                                    {{-- APPLICANTS --}}

                                    <a
                                        href="{{ route('employer.internship-applicants.index', ['internship' => $internship->id]) }}"
                                        class="internship-menu-item"
                                    >
                                        <i class="bi bi-people"></i>
                                        <span>Applicants</span>
                                    </a>


                                    {{-- MANAGE MODULES --}}

                                    <a
                                        href="{{ route('employer.internships.modules.index', $internship) }}"
                                        class="internship-menu-item"
                                    >
                                        <i class="bi bi-journal-text"></i>
                                        <span>Manage Modules</span>
                                    </a>


                                    <div class="internship-menu-divider"></div>


                                    {{-- ACTIVATE / DEACTIVATE --}}

                                    <form
                                        action="{{ route('employer.internships.toggle-status', $internship) }}"
                                        method="POST"
                                        style="margin:0;"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="internship-menu-item"
                                        >

                                            <i class="bi bi-{{ $isActive ? 'pause-circle' : 'play-circle' }}"></i>

                                            <span>
                                                {{ $isActive ? 'Close Internship' : 'Reopen Internship' }}
                                            </span>

                                        </button>

                                    </form>


                                    <div class="internship-menu-divider"></div>


                                    {{-- DELETE --}}

                                    <form
                                        action="{{ route('employer.internships.destroy', $internship) }}"
                                        method="POST"
                                        style="margin:0;"
                                        onsubmit="return confirm('Are you sure you want to delete this internship posting? This action cannot be undone.');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="internship-menu-item danger"
                                        >
                                            <i class="bi bi-trash3"></i>
                                            <span>Delete Internship</span>
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             STATS
                        ================================================== --}}

                        <div class="internship-stats">

                            <div class="internship-stat internship-stat-blue">

                                <span class="internship-stat-icon">
                                    <i class="bi bi-people"></i>
                                </span>

                                <div>
                                    <span class="internship-stat-number">{{ $applicationCount }}</span>
                                    <span class="internship-stat-label">Applications</span>
                                </div>

                            </div>


                            <div class="internship-stat internship-stat-green">

                                <span class="internship-stat-icon">
                                    <i class="bi bi-person-check"></i>
                                </span>

                                <div>
                                    <span class="internship-stat-number">{{ $positions }}</span>
                                    <span class="internship-stat-label">Positions</span>
                                </div>

                            </div>


                            <div class="internship-stat internship-stat-orange">

                                <span class="internship-stat-icon">
                                    <i class="bi bi-clock-history"></i>
                                </span>

                                <div>
                                    <span class="internship-stat-number">{{ $duration }}</span>
                                    <span class="internship-stat-label">Duration</span>
                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             FOOTER
                        ================================================== --}}

                        <div class="internship-card-footer">

                            <div class="internship-status-area">

                                <span class="internship-status {{ $internshipStatusClass }}">

                                    <span class="status-dot"></span>

                                    {{ $statusText }}

                                </span>

                                <span class="internship-posted-time">
                                    Posted {{ $postedText }}
                                </span>

                            </div>


                            <div class="internship-actions">

                                <button
                                    type="button"
                                    class="internship-action-btn internship-view-btn"
                                    onclick="openInternshipModal({{ $internship->id }})"
                                >
                                    <i class="bi bi-eye"></i>
                                    View
                                </button>


                                <a
                                    href="{{ route('employer.internships.modules.index', $internship) }}"
                                    class="internship-action-btn internship-modules-btn"
                                >
                                    <i class="bi bi-journal-text"></i>
                                    Modules
                                </a>


                                <a
                                    href="{{ route('employer.internship-applicants.index', ['internship' => $internship->id]) }}"
                                    class="internship-action-btn internship-applications-btn"
                                >
                                    <i class="bi bi-people"></i>
                                    Applicants
                                </a>

                            </div>

                        </div>

                    </div>

                </article>



                {{-- =================================================
                     INTERNSHIP MODAL
                ================================================== --}}

                <div
                    id="internshipModal-{{ $internship->id }}"
                    class="internship-modal"
                    aria-hidden="true"
                >

                    <div
                        class="internship-modal-overlay"
                        onclick="closeInternshipModal({{ $internship->id }})"
                    ></div>


                    <div
                        class="internship-modal-card"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="internship-modal-title-{{ $internship->id }}"
                    >

                        <button
                            type="button"
                            class="internship-modal-close"
                            onclick="closeInternshipModal({{ $internship->id }})"
                            aria-label="Close"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>


                        {{-- MODAL HEADER --}}

                        <div class="internship-modal-header">

                            <div class="internship-modal-icon">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>

                            <div class="internship-modal-header-content">

                                <span class="internship-type {{ $internshipTypeClass }}">
                                    {{ $internshipTypeLabel }}
                                </span>

                                <h2
                                    id="internship-modal-title-{{ $internship->id }}"
                                    class="internship-modal-title"
                                >
                                    {{ $internshipTitle }}
                                </h2>

                                <p class="internship-modal-company">

                                    @if($isStartupInternship)
                                        <i class="bi bi-rocket-takeoff"></i>
                                    @else
                                        <i class="bi bi-building"></i>
                                    @endif

                                    {{ $companyName }}

                                    @if($isStartupInternship)
                                        <span class="startup-internship-badge">
                                            Startup
                                        </span>
                                    @endif

                                </p>

                            </div>

                        </div>


                        {{-- MODAL BODY --}}

                        <div class="internship-modal-body">

                            <div class="internship-modal-meta-grid">

                                {{-- LOCATION --}}

                                <div class="internship-modal-meta">
                                    <i class="bi bi-geo-alt"></i>
                                    <div>
                                        <span class="internship-modal-meta-label">Location</span>
                                        <strong class="internship-modal-meta-value">
                                            {{ $modalLocation ?: 'Not specified' }}
                                        </strong>
                                    </div>
                                </div>


                                {{-- WORK MODE --}}

                                <div class="internship-modal-meta">
                                    <i class="bi bi-laptop"></i>
                                    <div>
                                        <span class="internship-modal-meta-label">Work Mode</span>
                                        <strong class="internship-modal-meta-value">
                                            {{ $workModeLabel }}
                                        </strong>
                                    </div>
                                </div>


                                {{-- DURATION --}}

                                <div class="internship-modal-meta">
                                    <i class="bi bi-clock-history"></i>
                                    <div>
                                        <span class="internship-modal-meta-label">Duration</span>
                                        <strong class="internship-modal-meta-value">
                                            {{ $duration }}
                                        </strong>
                                    </div>
                                </div>


                                {{-- STIPEND --}}

                                <div class="internship-modal-meta">
                                    <i class="bi bi-cash-stack"></i>
                                    <div>
                                        <span class="internship-modal-meta-label">Stipend</span>
                                        <strong class="internship-modal-meta-value">
                                            {{ $stipend }}
                                        </strong>
                                    </div>
                                </div>


                                {{-- POSITIONS --}}

                                <div class="internship-modal-meta">
                                    <i class="bi bi-people"></i>
                                    <div>
                                        <span class="internship-modal-meta-label">Positions</span>
                                        <strong class="internship-modal-meta-value">
                                            {{ $positions }}
                                        </strong>
                                    </div>
                                </div>


                                {{-- STATUS --}}

                                <div class="internship-modal-meta">
                                    <i class="bi bi-activity"></i>
                                    <div>
                                        <span class="internship-modal-meta-label">Status</span>
                                        <strong class="internship-modal-meta-value">
                                            {{ $statusText }}
                                        </strong>
                                    </div>
                                </div>

                            </div>


                            {{-- SKILLS --}}

                            <div class="internship-modal-section">

                                <h3 class="internship-modal-section-title">
                                    Skills
                                </h3>

                                @if(count($skillsArray) > 0)

                                    <div class="internship-modal-skills">

                                        @foreach($skillsArray as $skill)

                                            <span class="internship-modal-skill">
                                                {{ $skill }}
                                            </span>

                                        @endforeach

                                    </div>

                                @else

                                    <div class="internship-modal-description">
                                        Not specified
                                    </div>

                                @endif

                            </div>


                            {{-- DESCRIPTION --}}

                            <div class="internship-modal-section">

                                <h3 class="internship-modal-section-title">
                                    Internship Description
                                </h3>

                                <div class="internship-modal-description">
                                    {{ $description }}
                                </div>

                            </div>


                            {{-- STATS --}}

                            <div class="internship-modal-stats">

                                <div class="internship-modal-stat">
                                    <strong>{{ $applicationCount }}</strong>
                                    <span>Applications</span>
                                </div>

                                <div class="internship-modal-stat">
                                    <strong>{{ $positions }}</strong>
                                    <span>Positions</span>
                                </div>

                                <div class="internship-modal-stat">
                                    <strong>{{ $duration }}</strong>
                                    <span>Duration</span>
                                </div>

                            </div>

                        </div>


                        {{-- MODAL FOOTER --}}

                        <div class="internship-modal-footer">

                            <button
                                type="button"
                                class="internship-modal-secondary"
                                onclick="closeInternshipModal({{ $internship->id }})"
                            >
                                Close
                            </button>


                            <a
                                href="{{ route('employer.internships.modules.index', $internship) }}"
                                class="internship-modal-primary"
                            >
                                <i class="bi bi-journal-text"></i>
                                Manage Modules
                            </a>


                            <a
                                href="{{ route('employer.internship-applicants.index', ['internship' => $internship->id]) }}"
                                class="internship-modal-primary"
                            >
                                <i class="bi bi-people"></i>
                                View Applicants
                            </a>

                        </div>

                    </div>

                </div>


            @empty


                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="internships-empty">

                    <div class="internships-empty-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>

                    <h3>

                        @if(request()->hasAny(['search', 'status']))
                            No Matching Internships Found
                        @else
                            No Internship Postings Yet
                        @endif

                    </h3>

                    <p>

                        @if(request()->hasAny(['search', 'status']))

                            Try changing your search or filters to find
                            another internship posting.

                        @else

                            Attract emerging talent by posting your first
                            internship opportunity.

                        @endif

                    </p>

                    @if(request()->hasAny(['search', 'status']))

                        <a
                            href="{{ route('employer.internships.index') }}"
                            class="internships-primary-btn"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Clear Filters
                        </a>

                    @else

                        <a
                            href="{{ route('employer.internships.create') }}"
                            class="internships-primary-btn"
                        >
                            <i class="bi bi-plus-lg"></i>
                            Post Your First Internship
                        </a>

                    @endif

                </div>

            @endforelse



            {{-- =================================================
                 PAGINATION
            ================================================== --}}

            @if(method_exists($internships, 'hasPages') && $internships->hasPages())

                @php
                    $internships->withQueryString()->fragment('internship-list');

                    $current = $internships->currentPage();
                    $last    = $internships->lastPage();
                    $start   = max(1, $current - 1);
                    $end     = min($last, $current + 1);
                @endphp

                <div class="internships-pagination">
                    <nav class="internships-pager" role="navigation" aria-label="Internships pagination">

                        <p class="internships-pager-info">
                            Showing
                            <strong>{{ $internships->firstItem() }}</strong>
                            –
                            <strong>{{ $internships->lastItem() }}</strong>
                            of
                            <strong>{{ $internships->total() }}</strong>
                            internships
                        </p>

                        <ul class="internships-pager-list">

                            {{-- Previous --}}
                            <li>
                                @if($internships->onFirstPage())
                                    <span class="internships-page-link is-disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="internships-page-text">Prev</span>
                                    </span>
                                @else
                                    <a class="internships-page-link" href="{{ $internships->previousPageUrl() }}" rel="prev" aria-label="Previous page">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="internships-page-text">Prev</span>
                                    </a>
                                @endif
                            </li>

                            {{-- First page + dots --}}
                            @if($start > 1)
                                <li><a class="internships-page-link" href="{{ $internships->url(1) }}" aria-label="Go to page 1">1</a></li>
                                @if($start > 2)
                                    <li><span class="internships-page-link is-dots">…</span></li>
                                @endif
                            @endif

                            {{-- Page window --}}
                            @for($page = $start; $page <= $end; $page++)
                                <li>
                                    @if($page === $current)
                                        <span class="internships-page-link is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a class="internships-page-link" href="{{ $internships->url($page) }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                    @endif
                                </li>
                            @endfor

                            {{-- Dots + last page --}}
                            @if($end < $last)
                                @if($end < $last - 1)
                                    <li><span class="internships-page-link is-dots">…</span></li>
                                @endif
                                <li><a class="internships-page-link" href="{{ $internships->url($last) }}" aria-label="Go to page {{ $last }}">{{ $last }}</a></li>
                            @endif

                            {{-- Next --}}
                            <li>
                                @if($internships->hasMorePages())
                                    <a class="internships-page-link" href="{{ $internships->nextPageUrl() }}" rel="next" aria-label="Next page">
                                        <span class="internships-page-text">Next</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="internships-page-link is-disabled" aria-disabled="true">
                                        <span class="internships-page-text">Next</span>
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

        <aside class="internships-sidebar">

            {{-- CTA --}}

            <div class="sidebar-cta">

                <div class="sidebar-cta-content">

                    <h3>Need Fresh Talent?</h3>

                    <p>
                        Post an internship and connect with
                        motivated students ready to learn.
                    </p>

                    <a
                        href="{{ route('employer.internships.create') }}"
                        class="sidebar-cta-btn"
                    >
                        Post Internship
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>


            {{-- OVERVIEW --}}

            <div class="sidebar-card">

                <h3 class="sidebar-card-title">
                    Internship Overview
                </h3>

                <div class="sidebar-overview">

                    <div class="sidebar-overview-row">
                        <span class="sidebar-overview-label">Total Internships</span>
                        <span class="sidebar-overview-value">
                            {{ $internships->total() ?? $internships->count() }}
                        </span>
                    </div>

                    <div class="sidebar-overview-row">
                        <span class="sidebar-overview-label">On This Page</span>
                        <span class="sidebar-overview-value">
                            {{ $internships->count() }}
                        </span>
                    </div>

                </div>

            </div>


            {{-- INTERNSHIP TIPS --}}

            <div class="sidebar-card">

                <h3 class="sidebar-card-title">
                    Internship Tips
                </h3>

                <div class="sidebar-list">

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Keep the internship title clear and specific.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Mention the duration and start date.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Specify remote, hybrid, or on-site work mode.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>List required skills and learning outcomes.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Create modules and practical tasks for selected students.</span>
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

    /* CLOSE ALL MENUS */

    function closeAllInternshipMenus()
    {
        document
            .querySelectorAll('.internship-menu.show')
            .forEach(function (menu) {
                menu.classList.remove('show');
            });

        document
            .querySelectorAll('.employer-internship-card.menu-open')
            .forEach(function (card) {
                card.classList.remove('menu-open');
            });
    }


    /* THREE DOT MENU */

    function toggleInternshipMenu(internshipId)
    {
        const menu = document.getElementById('internship-menu-' + internshipId);

        if (!menu) {
            return;
        }

        const isOpen = menu.classList.contains('show');

        closeAllInternshipMenus();

        if (!isOpen) {
            menu.classList.add('show');

            const card = menu.closest('.employer-internship-card');

            if (card) {
                card.classList.add('menu-open');
            }
        }
    }


    /* CLOSE MENUS WHEN CLICKING OUTSIDE */

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.internship-menu-wrap')) {
            closeAllInternshipMenus();
        }

    });


    /* OPEN MODAL */

    function openInternshipModal(internshipId)
    {
        const modal = document.getElementById('internshipModal-' + internshipId);

        if (!modal) {
            return;
        }

        closeAllInternshipMenus();

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('internship-modal-open');
    }


    /* CLOSE MODAL */

    function closeInternshipModal(internshipId)
    {
        const modal = document.getElementById('internshipModal-' + internshipId);

        if (!modal) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('internship-modal-open');
    }


    /* ESCAPE KEY CLOSES MODAL */

    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') {
            return;
        }

        document
            .querySelectorAll('.internship-modal.is-open')
            .forEach(function (modal) {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            });

        document.body.classList.remove('internship-modal-open');

        closeAllInternshipMenus();

    });


    /* KEEP FILTERED RESULTS / PAGINATION AT LIST SECTION */

    document.addEventListener('DOMContentLoaded', function () {

        /* If a success/error message exists, scroll it into view */

        const flash = document.getElementById('flash-message');

        if (flash) {
            setTimeout(function () {
                flash.scrollIntoView({ behavior: 'auto', block: 'center' });
            }, 50);
            return;
        }

        const params = new URLSearchParams(window.location.search);

        const hasFilters = params.has('search') || params.has('status');

        const internshipList = document.getElementById('internship-list');

        if (!internshipList) {
            return;
        }

        if (hasFilters) {
            setTimeout(function () {
                internshipList.scrollIntoView({ behavior: 'auto', block: 'start' });
            }, 50);
        }

        if (window.location.hash === '#internship-list') {
            setTimeout(function () {
                internshipList.scrollIntoView({ behavior: 'auto', block: 'start' });
            }, 100);
        }

    });

</script>

@endsection