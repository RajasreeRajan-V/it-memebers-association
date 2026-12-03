@extends('layouts.app')

@section('title', 'My Projects')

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

        /* Typography scale (standard) */
        --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;

        --fs-xs: 12px;
        --fs-sm: 13px;
        --fs-base: 14px;
        --fs-md: 16px;
        --fs-lg: 18px;
        --fs-xl: 22px;
        --fs-hero: 40px;

        --fw-regular: 400;
        --fw-medium: 500;
        --fw-semibold: 600;
        --fw-bold: 700;

        --shadow-sm: 0 1px 2px rgba(15, 23, 42, .04), 0 2px 8px rgba(15, 23, 42, .04);
        --shadow-md: 0 6px 18px rgba(15, 23, 42, .07), 0 14px 32px rgba(15, 23, 42, .05);
    }

    * {
        box-sizing: border-box;
    }

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .projects-page {
        background: #f5f7fb;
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
        -webkit-tap-highlight-color: transparent;
    }

    .projects-page *,
    .projects-page button,
    .projects-page input,
    .projects-page select,
    .projects-page textarea {
        font-family: var(--font-sans);
    }

    .projects-page h1,
    .projects-page h2,
    .projects-page h3,
    .projects-page p {
        margin-top: 0;
    }

    .projects-page a,
    .projects-page button {
        touch-action: manipulation;
    }

    /* =========================================================
       HERO
    ========================================================= */

    .projects-hero {
        background:
            radial-gradient(circle at 12% 0%, rgba(191, 219, 254, .45), transparent 35%),
            linear-gradient(180deg, #f3f7ff 0%, #f5f8ff 55%, #ffffff 100%);
        border-bottom: 1px solid #e9eef6;
        overflow: hidden;
    }

    .hero-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 48px 24px 44px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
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
        gap: 7px;
        background: rgba(219, 234, 254, .8);
        color: #1d4ed8;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        font-weight: var(--fw-semibold);
        letter-spacing: .05em;
        line-height: 1;
        margin-bottom: 18px;
    }

    .hero-badge svg {
        width: 14px;
        height: 14px;
    }

    .hero-title {
        margin: 0 0 16px;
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
        margin: 0 0 26px;
        color: #5b6b80;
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
        transition: all .2s ease;
    }

    .hero-primary-btn {
        color: #fff;
        background: #2563eb;
        box-shadow: 0 8px 20px rgba(37, 99, 235, .22);
    }

    .hero-primary-btn:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    .hero-secondary-btn {
        color: #475569;
        background: #fff;
        border: 1px solid #dfe6ef;
    }

    .hero-secondary-btn:hover {
        color: #2563eb;
        border-color: #93c5fd;
    }

    .hero-image-wrap {
        position: relative;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        min-height: 285px;
        min-width: 0;
    }

    .hero-image {
        width: 100%;
        max-width: 415px;
        height: auto;
        object-fit: contain;
        border-radius: 15px;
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
        box-shadow: var(--shadow-md);
        border: 1px solid #eef2f7;
    }

    .floating-card-one {
        top: 12px;
        left: 0;
    }

    .floating-card-two {
        top: 88px;
        right: 0;
    }

    .floating-card-three {
        bottom: 15px;
        left: -5px;
    }

    .floating-icon {
        width: 32px;
        height: 32px;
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
        font-size: var(--fs-xs);
        line-height: 1.3;
        font-weight: var(--fw-semibold);
    }

    .floating-subtitle {
        margin: 2px 0 0;
        color: #94a3b8;
        font-size: 11px;
        line-height: 1.3;
    }

    /* =========================================================
       MAIN
    ========================================================= */

    .projects-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 32px 24px 56px;
    }

    .projects-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 24px;
        align-items: start;
    }

    .projects-main {
        min-width: 0;
    }

    #project-list {
        scroll-margin-top: 20px;
    }

    /* =========================================================
       FLASH MESSAGES
    ========================================================= */

    .projects-success {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ecfdf5;
        border: 1px solid #bbf0d9;
        color: #047857;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
        border-radius: 12px;
        padding: 13px 16px;
        margin-bottom: 18px;
    }

    .projects-success.is-error {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }

    /* =========================================================
       LIST HEADER
    ========================================================= */

    .projects-list-header {
        position: relative;
        min-height: 58px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }

    .projects-list-header > div {
        text-align: center;
    }

    .projects-list-title {
        margin: 0;
        color: #0f172a;
        font-size: var(--fs-xl);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.02em;
    }

    .projects-list-subtitle {
        margin: 4px 0 0;
        color: #8391a5;
        font-size: var(--fs-sm);
        line-height: 1.5;
    }

    .projects-count {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 30px;
        padding: 0 10px;
        border-radius: 999px;
        background: #eef4ff;
        border: 1px solid #dbeafe;
        color: #2563eb;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
    }

    .active-filter-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-left: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        background: #eef4ff;
        color: #2563eb;
        font-size: var(--fs-xs);
        font-weight: var(--fw-semibold);
        line-height: 1.2;
    }

    /* =========================================================
       TABS
    ========================================================= */

    .projects-tabs {
        display: flex;
        gap: 4px;
        padding: 5px;
        margin-bottom: 14px;
        background: #fff;
        border: 1px solid var(--job-border);
        border-radius: 14px;
        box-shadow: var(--shadow-sm);
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .projects-tabs::-webkit-scrollbar {
        display: none;
    }

    .projects-tab {
        flex: 1 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
        line-height: 1.2;
        color: #64748b;
        text-decoration: none;
        white-space: nowrap;
        transition: all .18s ease;
    }

    .projects-tab:hover {
        color: #2563eb;
        background: #f5f9ff;
    }

    .projects-tab .count {
        min-width: 22px;
        padding: 2px 8px;
        border-radius: 999px;
        background: #eef4ff;
        color: #2563eb;
        font-size: var(--fs-xs);
        font-weight: var(--fw-semibold);
        text-align: center;
    }

    .projects-tab.active {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .25);
    }

    .projects-tab.active .count {
        background: rgba(255, 255, 255, .22);
        color: #fff;
    }

    /* =========================================================
       SEARCH
    ========================================================= */

    .projects-search-card {
        background: #fff;
        border: 1px solid var(--job-border);
        border-radius: 14px;
        padding: 10px;
        margin-bottom: 18px;
        box-shadow: var(--shadow-sm);
    }

    .projects-search-form {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 160px auto auto;
        gap: 8px;
        align-items: center;
    }

    .projects-search-input-wrap {
        position: relative;
        min-width: 0;
    }

    .projects-search-input-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: var(--fs-base);
        pointer-events: none;
    }

    .projects-search-input,
    .projects-search-select {
        width: 100%;
        height: 42px;
        border: 1px solid #dbe3ee;
        border-radius: 10px;
        background: #fff;
        color: var(--job-text);
        font-family: inherit;
        font-size: var(--fs-base);
        outline: none;
        transition: all .2s ease;
    }

    .projects-search-input {
        padding: 0 12px 0 38px;
    }

    .projects-search-input::placeholder {
        color: #94a3b8;
    }

    .projects-search-select {
        padding: 0 12px;
        cursor: pointer;
    }

    .projects-search-input:focus,
    .projects-search-select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    }

    .projects-search-btn,
    .projects-clear-btn {
        height: 42px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        font-family: inherit;
        line-height: 1;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .projects-search-btn {
        padding: 0 20px;
        border: 0;
        background: #3376f2;
        color: #fff;
        cursor: pointer;
    }

    .projects-search-btn:hover {
        background: #245fd0;
    }

    .projects-clear-btn {
        padding: 0 16px;
        border: 1px solid var(--job-border);
        background: #fff;
        color: #64748b;
        text-decoration: none;
    }

    .projects-clear-btn:hover {
        background: #f8fafc;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .projects-search-result {
        margin-top: 8px;
        padding: 0 4px;
        color: #8391a5;
        font-size: var(--fs-sm);
        overflow-wrap: anywhere;
    }

    .projects-search-result strong {
        color: #475569;
        font-weight: var(--fw-semibold);
    }

    /* =========================================================
       PROJECT CARD
    ========================================================= */

    .employer-project-card {
        position: relative;
        z-index: 1;
        background: #fff;
        border: 1px solid #e3e9f1;
        border-radius: 16px;
        margin-bottom: 14px;
        overflow: visible;
        box-shadow: var(--shadow-sm);
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .employer-project-card:hover {
        border-color: #cbd9ee;
        box-shadow: var(--shadow-md);
    }

    /* the card with an open menu must sit above the cards below it */
    .employer-project-card.menu-open {
        z-index: 300;
    }

    .employer-project-card-inner {
        padding: 20px 22px 18px;
    }

    .project-card-top {
        position: relative;
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .project-main-info {
        min-width: 0;
        flex: 1;
    }

    .project-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 9px;
        padding-right: 52px;
    }

    .project-card-title {
        margin: 0;
        color: #0f172a;
        font-size: var(--fs-lg);
        line-height: 1.35;
        font-weight: var(--fw-bold);
        letter-spacing: -.015em;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    /* TYPE / VISIBILITY TAGS */

    .project-type,
    .visibility-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 26px;
        padding: 0 11px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .project-type {
        background: #eaf2ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .project-type-freelancer {
        background: #eaf2ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .project-type-employee {
        background: #fff7ed;
        color: #c2410c;
        border-color: #fed7aa;
    }

    .project-type-student {
        background: #ecfdf5;
        color: #047857;
        border-color: #a7f3d0;
    }

    .visibility-tag {
        background: #f5f3ff;
        color: #7c3aed;
        border-color: #ddd6fe;
    }

    .project-meta-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 16px;
        color: #64748b;
        font-size: var(--fs-sm);
        line-height: 1.5;
    }

    .project-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        overflow-wrap: anywhere;
    }

    .project-meta-item i {
        color: #94a3b8;
        font-size: var(--fs-sm);
    }

    .project-meta-budget {
        color: #059669;
        font-weight: var(--fw-semibold);
    }

    .project-meta-budget i {
        color: #059669;
    }

    /* =========================================================
       THREE DOT MENU
    ========================================================= */

    .project-menu-wrap {
        position: absolute;
        top: 0;
        right: 0;
        z-index: 50;
    }

    .project-menu-toggle {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        border: 1px solid #cfe0fb;
        background: #eef4ff;
        color: #2563eb;
        cursor: pointer;
        font-size: var(--fs-md);
        transition: all .2s ease;
    }

    .project-menu-toggle:hover,
    .project-menu-toggle:focus {
        background: #dbeafe;
        border-color: #93c5fd;
        color: #1d4ed8;
        outline: none;
        transform: translateY(-1px);
    }

    .project-menu {
        position: absolute;
        top: 48px;
        right: 0;
        width: 224px;
        max-width: calc(100vw - 40px);
        padding: 6px;
        background: #fff;
        border: 1px solid var(--job-border);
        border-radius: 14px;
        box-shadow: 0 18px 44px rgba(15, 23, 42, .14);
        display: none;
        z-index: 100;
    }

    .project-menu.show {
        display: block;
    }

    .project-menu-item {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 0;
        border-radius: 9px;
        background: transparent;
        color: #475569;
        text-decoration: none;
        font-family: inherit;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
        line-height: 1.3;
        cursor: pointer;
        text-align: left;
        transition: all .15s ease;
    }

    .project-menu-item:hover {
        background: #f5f8fd;
        color: #2563eb;
    }

    .project-menu-item i {
        width: 18px;
        color: #64748b;
        font-size: var(--fs-md);
        text-align: center;
    }

    .project-menu-item:hover i {
        color: #2563eb;
    }

    .project-menu-badge {
        margin-left: auto;
        padding: 2px 8px;
        border-radius: 999px;
        background: #eef4ff;
        color: #2563eb;
        font-size: var(--fs-xs);
        font-weight: var(--fw-semibold);
    }

    .project-menu-divider {
        height: 1px;
        background: #eef2f7;
        margin: 5px 2px;
    }

    .project-menu-item.danger,
    .project-menu-item.danger i {
        color: #dc2626;
    }

    .project-menu-item.danger:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    /* =========================================================
       PROJECT STATS
    ========================================================= */

    .project-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .project-stat {
        min-height: 60px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        min-width: 0;
    }

    .project-stat > div {
        min-width: 0;
    }

    .project-stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: var(--fs-base);
    }

    .project-stat-blue .project-stat-icon {
        background: #eaf2ff;
        color: #2563eb;
    }

    .project-stat-green .project-stat-icon {
        background: #ecfdf5;
        color: #059669;
    }

    .project-stat-orange .project-stat-icon {
        background: #fff7ed;
        color: #ea580c;
    }

    .project-stat-number {
        display: block;
        color: var(--job-text);
        font-size: var(--fs-md);
        line-height: 1.25;
        font-weight: var(--fw-bold);
        overflow-wrap: anywhere;
    }

    .project-stat-label {
        display: block;
        margin-top: 2px;
        color: #8391a5;
        font-size: var(--fs-xs);
        line-height: 1.3;
        font-weight: var(--fw-medium);
    }

    /* =========================================================
       CARD FOOTER
    ========================================================= */

    .project-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 15px;
    }

    .project-status-area {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .project-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
    }

    .project-status-active {
        color: #047857;
        background: #ecfdf5;
    }

    .project-status-closed {
        color: #64748b;
        background: #f1f5f9;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .project-posted-time {
        color: #8391a5;
        font-size: var(--fs-xs);
    }

    .project-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .project-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 0 14px;
        border-radius: 9px;
        font-family: inherit;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
        line-height: 1;
        text-decoration: none;
        cursor: pointer;
        transition: all .18s ease;
    }

    .project-view-btn {
        color: #2563eb;
        background: #eef4ff;
        border: 1px solid #dbeafe;
    }

    .project-view-btn:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .project-edit-btn {
        color: #6d28d9;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
    }

    .project-edit-btn:hover {
        background: #ede9fe;
        border-color: #c4b5fd;
        color: #5b21b6;
    }

    .project-proposals-btn {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .18);
    }

    .project-proposals-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       EMPTY
    ========================================================= */

    .projects-empty {
        background: #fff;
        border: 1px solid var(--job-border);
        border-radius: 16px;
        padding: 52px 24px;
        text-align: center;
        box-shadow: var(--shadow-sm);
    }

    .projects-empty-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #eef4ff;
        color: #3376f2;
        font-size: 24px;
    }

    .projects-empty h3 {
        margin: 0 0 6px;
        font-size: var(--fs-lg);
        font-weight: var(--fw-bold);
        color: var(--job-text);
    }

    .projects-empty p {
        margin: 0 auto 20px;
        max-width: 400px;
        color: #8391a5;
        font-size: var(--fs-base);
        line-height: 1.65;
    }

    .projects-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 20px;
        border-radius: 10px;
        background: #2563eb;
        color: #fff;
        text-decoration: none;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        line-height: 1;
        box-shadow: 0 6px 16px rgba(37, 99, 235, .2);
        transition: all .2s ease;
    }

    .projects-primary-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* =========================================================
       PAGINATION
    ========================================================= */

    .projects-pagination {
        margin-top: 20px;
    }

    .projects-pager {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 12px 16px;
        background: #fff;
        border: 1px solid var(--job-border);
        border-radius: 14px;
        box-shadow: var(--shadow-sm);
    }

    .projects-pager-info {
        margin: 0;
        color: #64748b;
        font-size: var(--fs-sm);
    }

    .projects-pager-info strong {
        color: var(--job-text);
        font-weight: var(--fw-semibold);
    }

    .projects-pager-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .projects-page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid var(--job-border);
        background: #fff;
        color: #64748b;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
        text-decoration: none;
        transition: all .18s ease;
    }

    a.projects-page-link:hover {
        background: #eef4ff;
        border-color: #bfdbfe;
        color: #2563eb;
    }

    a.projects-page-link:focus-visible {
        outline: 2px solid #2563eb;
        outline-offset: 2px;
    }

    .projects-page-link.is-active {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .28);
    }

    .projects-page-link.is-disabled {
        opacity: .45;
        cursor: not-allowed;
        background: #f8fafc;
    }

    .projects-page-link.is-dots {
        border-color: transparent;
        background: transparent;
        min-width: 24px;
        padding: 0 4px;
    }

    /* =========================================================
       SIDEBAR
    ========================================================= */

    .projects-sidebar {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .sidebar-cta {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #3376f2 0%, #5366df 100%);
        border-radius: 18px;
        padding: 26px;
        color: #fff;
        min-height: 184px;
        box-shadow: 0 12px 28px rgba(51, 118, 242, .24);
    }

    .sidebar-cta::before {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        right: -35px;
        bottom: -55px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .10);
    }

    .sidebar-cta::after {
        content: "";
        position: absolute;
        width: 95px;
        height: 95px;
        right: -20px;
        top: 20px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .sidebar-cta-content {
        position: relative;
        z-index: 2;
    }

    .sidebar-cta h3 {
        margin: 0 0 8px;
        font-size: var(--fs-lg);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        color: #fff;
    }

    .sidebar-cta p {
        margin: 0 0 18px;
        max-width: 250px;
        font-size: var(--fs-base);
        line-height: 1.65;
        color: rgba(255, 255, 255, .88);
    }

    .sidebar-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        color: #2563eb;
        border-radius: 10px;
        min-height: 40px;
        padding: 0 16px;
        text-decoration: none;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
        line-height: 1;
        transition: all .2s ease;
    }

    .sidebar-cta-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, .15);
    }

    .sidebar-card {
        background: #fff;
        border: 1px solid var(--job-border);
        border-radius: 16px;
        padding: 22px;
        box-shadow: var(--shadow-sm);
    }

    .sidebar-card-title {
        margin: 0 0 16px;
        color: var(--job-text);
        font-size: var(--fs-lg);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
    }

    .sidebar-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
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
        gap: 4px;
    }

    .sidebar-overview-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .sidebar-overview-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .sidebar-overview-row:first-child {
        padding-top: 0;
    }

    .sidebar-overview-label {
        color: #64748b;
        font-size: var(--fs-base);
        font-weight: var(--fw-regular);
    }

    .sidebar-overview-value {
        color: var(--job-text);
        font-size: var(--fs-md);
        font-weight: var(--fw-bold);
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1080px) {

        .projects-layout {
            grid-template-columns: 1fr;
        }

        .projects-sidebar {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            align-items: start;
        }

        .sidebar-cta {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 1000px) {

        .projects-search-form {
            grid-template-columns: minmax(0, 1fr) 150px auto auto;
        }
    }

    @media (max-width: 900px) {

        .hero-inner {
            grid-template-columns: 1fr;
        }

        .hero-image-wrap {
            justify-content: center;
            min-height: 250px;
        }

        .hero-left {
            align-items: center;
            text-align: center;
        }

        .hero-description {
            text-align: center;
        }

        .hero-buttons {
            justify-content: center;
        }

        .projects-search-form {
            grid-template-columns: minmax(0, 1fr) 1fr;
        }

        .projects-search-input-wrap {
            grid-column: 1 / -1;
        }

        .projects-search-btn,
        .projects-clear-btn {
            width: 100%;
        }
    }

    /* iOS Safari zooms into any field under 16px, so force 16px on touch screens */
    @media (max-width: 991px) {

        .projects-page input,
        .projects-page select,
        .projects-page textarea,
        .projects-search-input,
        .projects-search-select {
            font-size: 16px !important;
        }

        .projects-search-input,
        .projects-search-select {
            height: 46px;
            -webkit-appearance: none;
            appearance: none;
        }

        .projects-search-input {
            padding-left: 40px;
        }

        .projects-search-input-wrap i {
            left: 14px;
            font-size: var(--fs-md);
        }

        .projects-search-select {
            padding-right: 34px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
        }

        .projects-search-btn,
        .projects-clear-btn {
            height: 46px;
        }

        .projects-search-card {
            padding: 10px;
        }
    }

    @media (max-width: 700px) {

        .projects-container {
            padding: 22px 16px 40px;
        }

        .hero-inner {
            padding: 32px 18px 30px;
        }

        :root {
            --fs-hero: 32px;
            --fs-xl: 20px;
        }

        .projects-sidebar {
            grid-template-columns: 1fr;
        }

        .projects-list-header {
            padding: 0 44px;
            min-height: 52px;
        }

        .projects-tab {
            padding: 11px 14px;
        }

        /* bigger tap targets */
        .project-menu-toggle {
            width: 42px;
            height: 42px;
        }

        .project-menu {
            width: 240px;
            top: 50px;
        }

        .project-menu-item {
            min-height: 44px;
        }

        .project-action-btn {
            min-height: 44px;
            padding: 0 8px;
        }

        /* compact 3-column stats */
        .project-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .project-stat {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            padding: 12px;
        }

        .project-card-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .project-actions {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .project-action-btn {
            width: 100%;
        }

        .sidebar-card,
        .sidebar-cta {
            padding: 20px;
        }

        .sidebar-cta p {
            max-width: none;
        }

        .sidebar-cta-btn {
            min-height: 44px;
        }

        .projects-empty {
            padding: 38px 18px;
        }

        .projects-primary-btn {
            min-height: 46px;
        }

        /* pagination */
        .projects-pager {
            flex-direction: column;
            align-items: center;
        }

        .projects-page-text {
            display: none;
        }

        .projects-page-link {
            min-width: 40px;
            height: 40px;
            padding: 0 8px;
        }
    }

    @media (max-width: 575px) {

        .hero-inner {
            padding-top: 28px;
            padding-bottom: 26px;
            gap: 24px;
        }

        :root {
            --fs-hero: 28px;
        }

        .hero-buttons {
            width: 100%;
            flex-direction: column;
        }

        .hero-primary-btn,
        .hero-secondary-btn {
            width: 100%;
            min-height: 48px;
        }

        .hero-image {
            max-width: 320px;
        }

        .hero-image-wrap {
            min-height: 210px;
            overflow: hidden;
        }

        .floating-card-two,
        .floating-card-three {
            display: none;
        }

        .floating-card-one {
            left: 4px;
            top: 8px;
        }

        .projects-container {
            padding-bottom: calc(40px + env(safe-area-inset-bottom));
        }

        .projects-search-form {
            grid-template-columns: 1fr;
        }

        .projects-search-input-wrap {
            grid-column: auto;
        }

        .projects-search-btn,
        .projects-clear-btn {
            width: 100%;
        }
    }

    @media (max-width: 450px) {

        .employer-project-card {
            border-radius: 14px;
        }

        .employer-project-card-inner {
            padding: 16px;
        }

        .project-card-title {
            font-size: var(--fs-md);
        }

        .project-stats {
            gap: 6px;
        }

        .project-actions {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 360px) {

        :root {
            --fs-hero: 26px;
        }

        .project-stats {
            grid-template-columns: 1fr;
        }

        .project-stat {
            flex-direction: row;
            align-items: center;
        }
    }

    @media (hover: none) {

        .hero-primary-btn:hover,
        .project-menu-toggle:hover,
        .project-menu-toggle:focus,
        .sidebar-cta-btn:hover {
            transform: none;
        }
    }
</style>


<div class="projects-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="projects-hero">

    <div class="hero-inner">

        <div class="hero-left">

            <span class="hero-badge">

                <svg fill="currentColor" viewBox="0 0 24 24">
                    <path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/>
                </svg>

                HIRE TOP FREELANCERS

            </span>


            <h1 class="hero-title">

                Get Projects Done,

                <span>
                    Hire Top Talent
                </span>

            </h1>


            <p class="hero-description">

                Post your project, review proposals, and work with skilled
                freelancers who deliver quality on time.

            </p>


            <div class="hero-buttons">

                <a href="{{ route('employer.projects.create') }}" class="hero-primary-btn">

                    <i class="bi bi-plus-lg"></i>

                    Post a Project

                </a>


                <a href="#project-list" class="hero-secondary-btn">

                    Browse Projects

                </a>

            </div>

        </div>


        <div class="hero-image-wrap">

            <img
                src="{{ asset('assets/img/ooo.webp') }}"
                alt="Find the right freelancer"
                class="hero-image"
                onerror="this.style.display='none'"
            >


            <div class="floating-card floating-card-one">

                <span class="floating-icon floating-icon-blue">
                    <i class="bi bi-check-lg"></i>
                </span>

                <div>
                    <p class="floating-title">Verified Freelancers</p>
                    <p class="floating-subtitle">100% genuine profiles</p>
                </div>

            </div>


            <div class="floating-card floating-card-two">

                <span class="floating-icon floating-icon-purple">
                    <i class="bi bi-stars"></i>
                </span>

                <div>
                    <p class="floating-title">Smart Matching</p>
                    <p class="floating-subtitle">AI-powered recommendations</p>
                </div>

            </div>


            <div class="floating-card floating-card-three">

                <span class="floating-icon floating-icon-green">
                    <i class="bi bi-lightning-charge-fill"></i>
                </span>

                <div>
                    <p class="floating-title">Faster Delivery</p>
                    <p class="floating-subtitle">Close projects in days</p>
                </div>

            </div>

        </div>

    </div>

</section>



{{-- =====================================================
     MAIN
====================================================== --}}

<div class="projects-container" id="project-list">


    {{-- SUCCESS --}}

    @if(session('success'))

        <div class="projects-success" id="flash-message">

            <i class="bi bi-check-circle-fill"></i>

            {{ session('success') }}

        </div>

    @endif


    {{-- ERROR --}}

    @if(session('error'))

        <div class="projects-success is-error" id="flash-message">

            <i class="bi bi-exclamation-circle-fill"></i>

            {{ session('error') }}

        </div>

    @endif


    @if($errors->any())

        <div class="projects-success is-error" id="flash-message">

            <i class="bi bi-exclamation-circle-fill"></i>

            {{ $errors->first() }}

        </div>

    @endif


    <div class="projects-layout">


        {{-- =================================================
             PROJECT LIST
        ================================================== --}}

        <main class="projects-main">


            {{-- HEADER --}}

            <div class="projects-list-header">

                <div>

                    <h2 class="projects-list-title">
                        My Projects
                    </h2>

                    <p class="projects-list-subtitle">

                        Manage your projects, proposals and hiring activity

                        @if(request()->hasAny(['search', 'status']))

                            <span class="active-filter-badge">

                                <i class="bi bi-funnel-fill"></i>

                                Filtered Results

                            </span>

                        @endif

                    </p>

                </div>


                <span class="projects-count">
                    {{ $projects->total() ?? $projects->count() }}
                </span>

            </div>



            {{-- TABS: ALL / FREELANCE / EMPLOYEE / STUDENT --}}

            <div class="projects-tabs">

                <a
                    href="{{ route('employer.projects.index', request()->except('type', 'page')) }}"
                    class="projects-tab {{ !$type ? 'active' : '' }}"
                >
                    All
                    <span class="count">{{ $total }}</span>
                </a>

                <a
                    href="{{ route('employer.projects.index', array_merge(request()->except('page'), ['type' => 'freelancer'])) }}"
                    class="projects-tab {{ $type === 'freelancer' ? 'active' : '' }}"
                >
                    Freelance Projects
                    <span class="count">{{ $counts['freelancer'] ?? 0 }}</span>
                </a>

                <a
                    href="{{ route('employer.projects.index', array_merge(request()->except('page'), ['type' => 'employee'])) }}"
                    class="projects-tab {{ $type === 'employee' ? 'active' : '' }}"
                >
                    Employee Jobs
                    <span class="count">{{ $counts['employee'] ?? 0 }}</span>
                </a>

                <a
                    href="{{ route('employer.projects.index', array_merge(request()->except('page'), ['type' => 'student'])) }}"
                    class="projects-tab {{ $type === 'student' ? 'active' : '' }}"
                >
                    Student Projects
                    <span class="count">{{ $counts['student'] ?? 0 }}</span>
                </a>

            </div>



            {{-- =================================================
                 SEARCH / FILTER
            ================================================== --}}

            <div class="projects-search-card">

                <form
                    action="{{ route('employer.projects.index') }}"
                    method="GET"
                    class="projects-search-form"
                    id="projectSearchForm"
                >

                    @if($type)
                        <input type="hidden" name="type" value="{{ $type }}">
                    @endif


                    {{-- SEARCH --}}

                    <div class="projects-search-input-wrap">

                        <i class="bi bi-search"></i>

                        <input
                            type="search"
                            name="search"
                            class="projects-search-input"
                            value="{{ request('search') }}"
                            placeholder="Search projects by title..."
                            enterkeyhint="search"
                            autocomplete="off"
                            autocapitalize="off"
                            spellcheck="false"
                        >

                    </div>


                    {{-- STATUS --}}

                    <select name="status" class="projects-search-select">

                        <option value="">All Status</option>

                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="deactive" {{ request('status') === 'deactive' ? 'selected' : '' }}>
                            Deactivated
                        </option>

                    </select>


                    {{-- SEARCH BUTTON --}}

                    <button type="submit" class="projects-search-btn">

                        <i class="bi bi-search"></i>

                        Search

                    </button>


                    {{-- CLEAR BUTTON --}}

                    @if(request()->hasAny(['search', 'status']))

                        <a
                            href="{{ route('employer.projects.index', $type ? ['type' => $type] : []) }}"
                            class="projects-clear-btn"
                        >

                            <i class="bi bi-x-lg"></i>

                            Clear

                        </a>

                    @endif

                </form>


                {{-- RESULT TEXT --}}

                @if(request()->hasAny(['search', 'status']))

                    <div class="projects-search-result">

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
                 PROJECT CARDS
            ================================================== --}}

            @forelse($projects as $project)

                @php

                    /* LOCATION */

                    $location = trim(
                        ($project->city ?: '')
                        . ($project->city && $project->state ? ', ' : '')
                        . ($project->state ?: '')
                    );


                    /* TYPE */

                    $projectTypeKey   = strtolower(trim((string) ($project->project_type ?? '')));
                    $projectTypeLabel = $projectTypeKey !== '' ? ucfirst($projectTypeKey) : 'Project';

                    $projectTypeClass = match ($projectTypeKey) {
                        'freelancer', 'freelance' => 'project-type-freelancer',
                        'employee'                => 'project-type-employee',
                        'student'                 => 'project-type-student',
                        default                   => '',
                    };


                    /* VISIBILITY */

                    $visibilityList = array_filter((array) ($project->visibility ?? []));


                    /* STATUS */

                    $isActive = $project->status === 'active';

                    $statusText = ucfirst((string) $project->status);

                    $projectStatusClass = $isActive
                        ? 'project-status-active'
                        : 'project-status-closed';


                    /* VALUES */

                    $budget = trim((string) ($project->budget ?? ''));

                    if ($budget === '') {
                        $budget = 'Not specified';
                    }

                    $duration = trim((string) ($project->duration ?? ''));

                    if ($duration === '') {
                        $duration = 'Not specified';
                    }

                    $proposalsCount = $project->proposals_count ?? 0;


                    /* POSTED TIME */

                    $postedText = optional($project->created_at)->diffForHumans() ?? 'Recently';

                @endphp



                {{-- =================================================
                     PROJECT CARD
                ================================================== --}}

                <article class="employer-project-card" id="project-card-{{ $project->id }}">

                    <div class="employer-project-card-inner">


                        <div class="project-card-top">


                            <div class="project-main-info">


                                <div class="project-title-row">

                                    <h3 class="project-card-title">
                                        {{ $project->title }}
                                    </h3>

                                    <span class="project-type {{ $projectTypeClass }}">
                                        {{ $projectTypeLabel }} Project
                                    </span>

                                    @foreach($visibilityList as $visibility)

                                        <span class="visibility-tag">
                                            {{ ucfirst($visibility) }}
                                        </span>

                                    @endforeach

                                </div>


                                {{-- META --}}

                                <div class="project-meta-row">

                                    @if($budget !== 'Not specified')

                                        <span class="project-meta-item project-meta-budget">
                                            <i class="bi bi-cash-stack"></i>
                                            {{ $budget }}
                                        </span>

                                    @endif


                                    @if($duration !== 'Not specified')

                                        <span class="project-meta-item">
                                            <i class="bi bi-clock-history"></i>
                                            {{ $duration }}
                                        </span>

                                    @endif


                                    @if($location)

                                        <span class="project-meta-item">
                                            <i class="bi bi-geo-alt"></i>
                                            {{ $location }}
                                        </span>

                                    @endif

                                </div>

                            </div>


                            {{-- =================================================
                                 THREE DOT MENU
                            ================================================== --}}

                            <div class="project-menu-wrap">

                                <button
                                    type="button"
                                    class="project-menu-toggle"
                                    onclick="toggleProjectMenu({{ $project->id }})"
                                    aria-label="Project actions"
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>


                                <div id="project-menu-{{ $project->id }}" class="project-menu">

                                    {{-- VIEW --}}

                                    <a
                                        href="{{ route('employer.projects.show', $project) }}"
                                        class="project-menu-item"
                                    >
                                        <i class="bi bi-eye"></i>
                                        <span>View Project</span>
                                    </a>


                                    {{-- EDIT --}}

                                    <a
                                        href="{{ route('employer.projects.edit', $project) }}"
                                        class="project-menu-item"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        <span>Edit Project</span>
                                    </a>


                                    {{-- PROPOSALS --}}

                                    <a
                                        href="{{ route('employer.projects.proposals.index', $project) }}"
                                        class="project-menu-item"
                                    >
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>View Proposals</span>

                                        @if($proposalsCount > 0)
                                            <span class="project-menu-badge">{{ $proposalsCount }}</span>
                                        @endif
                                    </a>


                                    <div class="project-menu-divider"></div>


                                    {{-- TOGGLE STATUS --}}

                                    <form
                                        action="{{ route('employer.projects.toggle-status', $project) }}"
                                        method="POST"
                                        style="margin:0;"
                                    >

                                        @csrf

                                        @method('PATCH')

                                        <button type="submit" class="project-menu-item">

                                            <i class="bi bi-{{ $isActive ? 'pause-circle' : 'play-circle' }}"></i>

                                            <span>{{ $isActive ? 'Deactivate' : 'Activate' }}</span>

                                        </button>

                                    </form>


                                    <div class="project-menu-divider"></div>


                                    {{-- DELETE --}}

                                    <form
                                        action="{{ route('employer.projects.destroy', $project) }}"
                                        method="POST"
                                        style="margin:0;"
                                        onsubmit="return confirm('Delete this project? This cannot be undone.');"
                                    >

                                        @csrf

                                        @method('DELETE')

                                        <button type="submit" class="project-menu-item danger">
                                            <i class="bi bi-trash3"></i>
                                            <span>Delete Project</span>
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             STATS
                        ================================================== --}}

                        <div class="project-stats">

                            <div class="project-stat project-stat-blue">

                                <span class="project-stat-icon">
                                    <i class="bi bi-file-earmark-text"></i>
                                </span>

                                <div>
                                    <span class="project-stat-number">{{ $proposalsCount }}</span>
                                    <span class="project-stat-label">Proposals</span>
                                </div>

                            </div>


                            <div class="project-stat project-stat-green">

                                <span class="project-stat-icon">
                                    <i class="bi bi-cash-stack"></i>
                                </span>

                                <div>
                                    <span class="project-stat-number">{{ $budget }}</span>
                                    <span class="project-stat-label">Budget</span>
                                </div>

                            </div>


                            <div class="project-stat project-stat-orange">

                                <span class="project-stat-icon">
                                    <i class="bi bi-clock-history"></i>
                                </span>

                                <div>
                                    <span class="project-stat-number">{{ $duration }}</span>
                                    <span class="project-stat-label">Duration</span>
                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                             FOOTER
                        ================================================== --}}

                        <div class="project-card-footer">

                            <div class="project-status-area">

                                <span class="project-status {{ $projectStatusClass }}">

                                    <span class="status-dot"></span>

                                    {{ $statusText }}

                                </span>

                                <span class="project-posted-time">
                                    Posted {{ $postedText }}
                                </span>

                            </div>


                            <div class="project-actions">

                                <a
                                    href="{{ route('employer.projects.show', $project) }}"
                                    class="project-action-btn project-view-btn"
                                >
                                    <i class="bi bi-eye"></i>
                                    View
                                </a>


                                <a
                                    href="{{ route('employer.projects.edit', $project) }}"
                                    class="project-action-btn project-edit-btn"
                                >
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </a>


                                <a
                                    href="{{ route('employer.projects.proposals.index', $project) }}"
                                    class="project-action-btn project-proposals-btn"
                                >
                                    <i class="bi bi-file-earmark-text"></i>
                                    Proposals
                                </a>

                            </div>

                        </div>

                    </div>

                </article>


            @empty


                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}

                <div class="projects-empty">

                    <div class="projects-empty-icon">
                        <i class="bi bi-kanban"></i>
                    </div>

                    <h3>

                        @if(request()->hasAny(['search', 'status']))
                            No Matching Projects Found
                        @else
                            No Projects Posted Yet
                        @endif

                    </h3>

                    <p>

                        @if(request()->hasAny(['search', 'status']))

                            Try changing your search or filters to find
                            another project.

                        @else

                            Start attracting skilled freelancers by posting
                            your first project.

                        @endif

                    </p>

                    @if(request()->hasAny(['search', 'status']))

                        <a
                            href="{{ route('employer.projects.index', $type ? ['type' => $type] : []) }}"
                            class="projects-primary-btn"
                        >
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Clear Filters
                        </a>

                    @else

                        <a
                            href="{{ route('employer.projects.create') }}"
                            class="projects-primary-btn"
                        >
                            <i class="bi bi-plus-lg"></i>
                            Post a Project
                        </a>

                    @endif

                </div>

            @endforelse



            {{-- =================================================
                 PAGINATION
            ================================================== --}}

            @if(method_exists($projects, 'hasPages') && $projects->hasPages())

                @php
                    $projects->withQueryString()->fragment('project-list');

                    $current = $projects->currentPage();
                    $last    = $projects->lastPage();
                    $start   = max(1, $current - 1);
                    $end     = min($last, $current + 1);
                @endphp

                <div class="projects-pagination">
                    <nav class="projects-pager" role="navigation" aria-label="Projects pagination">

                        <p class="projects-pager-info">
                            Showing
                            <strong>{{ $projects->firstItem() }}</strong>
                            –
                            <strong>{{ $projects->lastItem() }}</strong>
                            of
                            <strong>{{ $projects->total() }}</strong>
                            projects
                        </p>

                        <ul class="projects-pager-list">

                            {{-- Previous --}}
                            <li>
                                @if($projects->onFirstPage())
                                    <span class="projects-page-link is-disabled" aria-disabled="true">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="projects-page-text">Prev</span>
                                    </span>
                                @else
                                    <a class="projects-page-link" href="{{ $projects->previousPageUrl() }}" rel="prev" aria-label="Previous page">
                                        <i class="bi bi-chevron-left"></i>
                                        <span class="projects-page-text">Prev</span>
                                    </a>
                                @endif
                            </li>

                            {{-- First page + dots --}}
                            @if($start > 1)
                                <li><a class="projects-page-link" href="{{ $projects->url(1) }}" aria-label="Go to page 1">1</a></li>
                                @if($start > 2)
                                    <li><span class="projects-page-link is-dots">…</span></li>
                                @endif
                            @endif

                            {{-- Page window --}}
                            @for($page = $start; $page <= $end; $page++)
                                <li>
                                    @if($page === $current)
                                        <span class="projects-page-link is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a class="projects-page-link" href="{{ $projects->url($page) }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                    @endif
                                </li>
                            @endfor

                            {{-- Dots + last page --}}
                            @if($end < $last)
                                @if($end < $last - 1)
                                    <li><span class="projects-page-link is-dots">…</span></li>
                                @endif
                                <li><a class="projects-page-link" href="{{ $projects->url($last) }}" aria-label="Go to page {{ $last }}">{{ $last }}</a></li>
                            @endif

                            {{-- Next --}}
                            <li>
                                @if($projects->hasMorePages())
                                    <a class="projects-page-link" href="{{ $projects->nextPageUrl() }}" rel="next" aria-label="Next page">
                                        <span class="projects-page-text">Next</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="projects-page-link is-disabled" aria-disabled="true">
                                        <span class="projects-page-text">Next</span>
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

        <aside class="projects-sidebar">

            {{-- CTA --}}

            <div class="sidebar-cta">

                <div class="sidebar-cta-content">

                    <h3>Need it done right?</h3>

                    <p>
                        Post your project and connect with skilled
                        freelancers ready to deliver quality work.
                    </p>

                    <a href="{{ route('employer.projects.create') }}" class="sidebar-cta-btn">
                        Create Project
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>

            </div>


            {{-- OVERVIEW --}}

            <div class="sidebar-card">

                <h3 class="sidebar-card-title">
                    Project Overview
                </h3>

                <div class="sidebar-overview">

                    <div class="sidebar-overview-row">
                        <span class="sidebar-overview-label">Total Projects</span>
                        <span class="sidebar-overview-value">{{ $total }}</span>
                    </div>

                    <div class="sidebar-overview-row">
                        <span class="sidebar-overview-label">Freelance Projects</span>
                        <span class="sidebar-overview-value">{{ $counts['freelancer'] ?? 0 }}</span>
                    </div>

                    <div class="sidebar-overview-row">
                        <span class="sidebar-overview-label">Employee Jobs</span>
                        <span class="sidebar-overview-value">{{ $counts['employee'] ?? 0 }}</span>
                    </div>

                    <div class="sidebar-overview-row">
                        <span class="sidebar-overview-label">Student Projects</span>
                        <span class="sidebar-overview-value">{{ $counts['student'] ?? 0 }}</span>
                    </div>

                </div>

            </div>


            {{-- PROJECT TIPS --}}

            <div class="sidebar-card">

                <h3 class="sidebar-card-title">
                    Project Tips
                </h3>

                <div class="sidebar-list">

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Keep your title clear.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Set a realistic budget.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Mention the expected duration.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>List the required skills.</span>
                    </div>

                    <div class="sidebar-list-item">
                        <span class="sidebar-check"><i class="bi bi-check-lg"></i></span>
                        <span>Keep your description concise.</span>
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

    /* CLOSE EVERY OPEN 3-DOT MENU (and drop the raised card layer) */

    function closeAllProjectMenus() {

        document.querySelectorAll('.project-menu.show').forEach(function (menu) {
            menu.classList.remove('show');
        });

        document.querySelectorAll('.employer-project-card.menu-open').forEach(function (card) {
            card.classList.remove('menu-open');
        });
    }


    /* THREE DOT MENU */

    function toggleProjectMenu(projectId) {

        const menu = document.getElementById('project-menu-' + projectId);

        if (!menu) {
            return;
        }

        const isOpen = menu.classList.contains('show');

        closeAllProjectMenus();

        if (!isOpen) {

            menu.classList.add('show');

            /* raise this card above the cards below it */
            const card = menu.closest('.employer-project-card');

            if (card) {
                card.classList.add('menu-open');
            }
        }
    }


    /* CLOSE MENUS WHEN TAPPING / CLICKING OUTSIDE */

    document.addEventListener('click', function (event) {

        if (!event.target.closest('.project-menu-wrap')) {
            closeAllProjectMenus();
        }

    });


    /* ESCAPE KEY CLOSES MENUS */

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeAllProjectMenus();
        }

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

        const hasFilters = params.has('search') || params.has('status') || params.has('type');

        const projectList = document.getElementById('project-list');

        if (!projectList) {
            return;
        }

        if (hasFilters) {
            setTimeout(function () {
                projectList.scrollIntoView({ behavior: 'auto', block: 'start' });
            }, 50);
        }

        if (window.location.hash === '#project-list') {
            setTimeout(function () {
                projectList.scrollIntoView({ behavior: 'auto', block: 'start' });
            }, 100);
        }

    });

</script>

@endsection