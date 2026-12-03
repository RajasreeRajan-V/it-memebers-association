@extends('layouts.app')

@section('title', $profile->startup_name . ' - Startup Profile')

@section('content')

<style>
    :root {
        --sp-primary: #2563eb;
        --sp-primary-hover: #1d4ed8;
        --sp-primary-soft: #eff4ff;
        --sp-primary-border: #d6e2fd;

        --sp-cyan: #0891b2;
        --sp-cyan-soft: #ecfeff;
        --sp-purple: #7c6ff0;
        --sp-purple-soft: #f4f2ff;
        --sp-green: #059669;
        --sp-green-soft: #ecfdf5;
        --sp-orange: #d97706;
        --sp-orange-soft: #fff7e6;
        --sp-red: #dc2626;
        --sp-red-soft: #fef2f2;

        --sp-text: #334155;
        --sp-heading: #0f172a;
        --sp-muted: #64748b;
        --sp-light-muted: #94a3b8;

        --sp-border: #e5eaf2;
        --sp-border-light: #eef2f7;
        --sp-bg: #f5f7fb;
        --sp-white: #ffffff;

        --sp-shadow-sm: 0 1px 2px rgba(15, 23, 42, .04), 0 2px 8px rgba(15, 23, 42, .04);
        --sp-shadow-md: 0 4px 14px rgba(15, 23, 42, .06), 0 12px 32px rgba(15, 23, 42, .05);

        --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;

        --fs-xs: 12px;
        --fs-sm: 13px;
        --fs-base: 14px;
        --fs-md: 16px;
        --fs-lg: 17px;
        --fs-xl: 22px;
        --fs-2xl: 26px;
        --fs-title: 28px;

        --fw-regular: 400;
        --fw-medium: 500;
        --fw-semibold: 600;
        --fw-bold: 700;
    }

    * { box-sizing: border-box; }

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    body { background: var(--sp-bg); }

    /* =========================================================
       PAGE
    ========================================================= */

    .sp-show-page {
        min-height: 100vh;
        background:
            radial-gradient(circle at 8% 0%, rgba(191, 219, 254, .35), transparent 30%),
            radial-gradient(circle at 100% 10%, rgba(221, 214, 254, .28), transparent 26%),
            var(--sp-bg);
        padding-bottom: 72px;
        color: var(--sp-text);
        font-family: var(--font-sans);
        font-size: var(--fs-base);
        line-height: 1.6;
        font-weight: var(--fw-regular);
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
    }

    .sp-show-page *,
    .sp-show-page button,
    .sp-show-page input,
    .sp-show-page select,
    .sp-show-page textarea {
        font-family: var(--font-sans);
    }

    .sp-show-page h1,
    .sp-show-page h2,
    .sp-show-page h3,
    .sp-show-page p { margin-top: 0; }

    .sp-container {
        width: min(1180px, calc(100% - 32px));
        margin: 0 auto;
    }

    /* =========================================================
       TOP BAR
    ========================================================= */

    .sp-topbar { padding: 28px 0 20px; }

    .sp-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--sp-muted);
        text-decoration: none;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        transition: color .2s ease, gap .2s ease;
    }

    .sp-back:hover { color: var(--sp-primary); gap: 10px; }
    .sp-back i { font-size: var(--fs-xs); }

    .sp-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-top: 18px;
    }

    .sp-page-heading-left { min-width: 0; }

    .sp-page-heading h1 {
        margin: 0;
        color: var(--sp-heading);
        font-size: var(--fs-2xl);
        line-height: 1.25;
        font-weight: var(--fw-bold);
        letter-spacing: -.025em;
    }

    .sp-page-heading p {
        margin: 6px 0 0;
        color: var(--sp-muted);
        font-size: var(--fs-base);
    }

    .sp-actions-right {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .sp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        padding: 0 18px;
        border-radius: 10px;
        text-decoration: none;
        border: 1px solid transparent;
        font-family: inherit;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        line-height: 1;
        cursor: pointer;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .sp-btn-primary {
        background: var(--sp-primary);
        color: #fff;
        border-color: var(--sp-primary);
        box-shadow: 0 6px 16px rgba(37, 99, 235, .22);
    }

    .sp-btn-primary:hover {
        background: var(--sp-primary-hover);
        border-color: var(--sp-primary-hover);
        color: #fff;
        transform: translateY(-1px);
    }

    .sp-btn-soft {
        background: #fff;
        color: #5f6f84;
        border-color: var(--sp-border);
    }

    .sp-btn-soft:hover {
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        border-color: var(--sp-primary-border);
    }

    .sp-btn-danger {
        background: #fff;
        color: var(--sp-red);
        border-color: #fecaca;
    }

    .sp-btn-danger:hover {
        background: var(--sp-red-soft);
        color: #b91c1c;
    }

    /* =========================================================
       QUICK ACTIONS
    ========================================================= */

    .sp-quick-actions {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .sp-quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 16px;
        background: var(--sp-white);
        border: 1px solid var(--sp-border);
        border-radius: 14px;
        text-decoration: none;
        box-shadow: var(--sp-shadow-sm);
        transition: all .2s ease;
    }

    .sp-quick-action:hover {
        transform: translateY(-2px);
        border-color: var(--sp-primary-border);
        box-shadow: var(--sp-shadow-md);
    }

    .sp-quick-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .sp-quick-action:nth-child(1) .sp-quick-icon { background: var(--sp-primary-soft); color: var(--sp-primary); }
    .sp-quick-action:nth-child(2) .sp-quick-icon { background: var(--sp-cyan-soft); color: var(--sp-cyan); }
    .sp-quick-action:nth-child(3) .sp-quick-icon { background: var(--sp-purple-soft); color: var(--sp-purple); }
    .sp-quick-action:nth-child(4) .sp-quick-icon { background: var(--sp-green-soft); color: var(--sp-green); }

    .sp-quick-action-text { min-width: 0; }

    .sp-quick-action-title {
        display: block;
        color: var(--sp-heading);
        font-size: var(--fs-base);
        line-height: 1.3;
        font-weight: var(--fw-semibold);
    }

    .sp-quick-action-subtitle {
        display: block;
        margin-top: 3px;
        color: var(--sp-light-muted);
        font-size: var(--fs-xs);
        line-height: 1.3;
    }

    /* =========================================================
       ALERTS
    ========================================================= */

    .sp-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 14px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: var(--fs-base);
        line-height: 1.5;
    }

    .sp-alert-success { background: var(--sp-green-soft); color: #047857; border: 1px solid #a7f3d0; }
    .sp-alert-error { background: var(--sp-red-soft); color: #b91c1c; border: 1px solid #fecaca; }

    /* =========================================================
       MAIN PROFILE CARD
    ========================================================= */

    .sp-profile-card {
        background: var(--sp-white);
        border: 1px solid var(--sp-border);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--sp-shadow-md);
    }

    /* =========================================================
       COVER  (reduced height)
    ========================================================= */

    .sp-cover {
        height: 150px;
        position: relative;
        background:
            radial-gradient(circle at 15% 20%, rgba(255, 255, 255, .22), transparent 28%),
            radial-gradient(circle at 85% 80%, rgba(147, 197, 253, .35), transparent 30%),
            linear-gradient(125deg, #1e3a8a 0%, #2563eb 55%, #60a5fa 100%);
        background-size: cover;
        background-position: center;
        overflow: hidden;
    }

    .sp-cover::before {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        right: -70px;
        top: -150px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .10);
    }

    .sp-cover::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        left: 14%;
        bottom: -120px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .08);
    }

    .sp-cover.has-image::before,
    .sp-cover.has-image::after { display: none; }

    .sp-cover-image-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(15, 23, 42, .04), rgba(15, 23, 42, .22));
    }

    /* =========================================================
       PROFILE MAIN
    ========================================================= */

    .sp-profile-main {
        position: relative;
        padding: 0 32px 30px;
    }

    .sp-profile-header {
        position: relative;
        z-index: 4;
        display: flex;
        align-items: flex-start;
        gap: 22px;
    }

    .sp-logo {
        width: 112px;
        height: 112px;
        flex: 0 0 112px;
        margin-top: -52px;
        padding: 6px;
        border-radius: 22px;
        background: #fff;
        border: 1px solid var(--sp-border);
        box-shadow: 0 10px 28px rgba(15, 23, 42, .14);
    }

    .sp-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 16px;
        background: #f8fbff;
    }

    .sp-logo-placeholder {
        width: 100%;
        height: 100%;
        border-radius: 16px;
        background: linear-gradient(135deg, #e8f0ff, #f3f0ff);
        color: var(--sp-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
    }

    .sp-profile-title {
        min-width: 0;
        padding-top: 18px;
    }

    .sp-badges {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }

    .sp-status,
    .sp-published {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
        white-space: nowrap;
    }

    .sp-approved { background: var(--sp-green-soft); color: #047857; border: 1px solid #bbf0d9; }
    .sp-pending { background: var(--sp-orange-soft); color: #b45309; border: 1px solid #fde4b0; }
    .sp-rejected { background: var(--sp-red-soft); color: #b91c1c; border: 1px solid #fecaca; }
    .sp-draft { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
    .sp-published { background: var(--sp-primary-soft); color: var(--sp-primary); border: 1px solid var(--sp-primary-border); }

    .sp-profile-title h2 {
        margin: 0;
        color: var(--sp-heading);
        font-size: var(--fs-title);
        line-height: 1.2;
        font-weight: var(--fw-bold);
        letter-spacing: -.03em;
        word-break: break-word;
    }

    .sp-tagline {
        margin: 8px 0 0;
        color: var(--sp-muted);
        font-size: var(--fs-md);
        line-height: 1.6;
        max-width: 760px;
    }

    /* =========================================================
       META
    ========================================================= */

    .sp-meta-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-top: 26px;
    }

    .sp-meta-box {
        min-width: 0;
        padding: 14px 16px;
        background: #fafbfd;
        border: 1px solid var(--sp-border-light);
        border-radius: 12px;
        transition: border-color .2s ease, background .2s ease;
    }

    .sp-meta-box:hover {
        background: #fff;
        border-color: var(--sp-primary-border);
    }

    .sp-meta-box-label {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--sp-light-muted);
        font-size: var(--fs-xs);
        line-height: 1.2;
        font-weight: var(--fw-medium);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 7px;
    }

    .sp-meta-box-label i { color: var(--sp-primary); font-size: var(--fs-xs); }

    .sp-meta-box-value {
        color: var(--sp-heading);
        font-size: var(--fs-base);
        line-height: 1.45;
        font-weight: var(--fw-semibold);
        word-break: break-word;
    }

    .sp-website-value { color: var(--sp-primary); }

    /* =========================================================
       BODY
    ========================================================= */

    .sp-body-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 20px;
        margin-top: 20px;
        align-items: start;
    }

    .sp-main-column { min-width: 0; }

    .sp-sidebar {
        display: grid;
        gap: 16px;
        align-content: start;
        min-width: 0;
    }

    /* =========================================================
       CONTENT SECTIONS
    ========================================================= */

    .sp-section {
        background: #fff;
        border: 1px solid var(--sp-border);
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 16px;
        box-shadow: var(--sp-shadow-sm);
    }

    .sp-section:last-child { margin-bottom: 0; }

    .sp-section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--sp-border-light);
    }

    .sp-section-header-icon {
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        font-size: var(--fs-base);
    }

    .sp-section h3 {
        margin: 0;
        color: var(--sp-heading);
        font-size: var(--fs-lg);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
    }

    .sp-section-text {
        margin: 0;
        color: #5b6b80;
        font-size: var(--fs-base);
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       MISSION / VISION
    ========================================================= */

    .sp-two-column {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    .sp-info-box {
        background: #fff;
        border: 1px solid var(--sp-border);
        border-radius: 16px;
        padding: 24px;
        box-shadow: var(--sp-shadow-sm);
        position: relative;
        overflow: hidden;
    }

    .sp-info-box::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: linear-gradient(180deg, var(--sp-primary), #60a5fa);
    }

    .sp-info-box h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 12px;
        color: var(--sp-heading);
        font-size: var(--fs-lg);
        line-height: 1.3;
        font-weight: var(--fw-bold);
    }

    .sp-info-box h3 i { color: var(--sp-primary); font-size: var(--fs-md); }

    .sp-info-box p {
        margin: 0;
        color: #5b6b80;
        font-size: var(--fs-base);
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       TAGS
    ========================================================= */

    .sp-tags { display: flex; flex-wrap: wrap; gap: 8px; }

    .sp-tag {
        display: inline-flex;
        align-items: center;
        min-height: 32px;
        padding: 0 14px;
        background: var(--sp-primary-soft);
        border: 1px solid var(--sp-primary-border);
        color: #2f5fc4;
        border-radius: 999px;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
    }

    .sp-opportunity-tag {
        background: var(--sp-purple-soft);
        border-color: #e4defd;
        color: #6556d0;
    }

    /* =========================================================
       FUNDING
    ========================================================= */

    .sp-funding-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .sp-funding-box {
        padding: 16px;
        border-radius: 12px;
        background: #fafbfd;
        border: 1px solid var(--sp-border-light);
        min-width: 0;
    }

    .sp-funding-label {
        display: block;
        color: var(--sp-light-muted);
        font-size: var(--fs-xs);
        line-height: 1.2;
        font-weight: var(--fw-medium);
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: 7px;
    }

    .sp-funding-value {
        display: block;
        color: var(--sp-heading);
        font-size: var(--fs-md);
        line-height: 1.4;
        font-weight: var(--fw-semibold);
        overflow-wrap: anywhere;
    }

    .sp-raising-yes { color: var(--sp-green) !important; }

    /* =========================================================
       SIDEBAR CARDS
    ========================================================= */

    .sp-side-card {
        background: #fff;
        border: 1px solid var(--sp-border);
        border-radius: 16px;
        padding: 22px;
        box-shadow: var(--sp-shadow-sm);
    }

    .sp-side-card h3 {
        margin: 0 0 16px;
        color: var(--sp-heading);
        font-size: var(--fs-lg);
        line-height: 1.3;
        font-weight: var(--fw-bold);
        letter-spacing: -.01em;
    }

    /* =========================================================
       CONTACT
    ========================================================= */

    .sp-contact-list { display: grid; gap: 10px; }

    .sp-contact-item {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        background: #fafbfd;
        border: 1px solid var(--sp-border-light);
        border-radius: 11px;
        color: var(--sp-text);
        text-decoration: none;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
        transition: all .18s ease;
    }

    .sp-contact-item:hover {
        background: var(--sp-primary-soft);
        border-color: var(--sp-primary-border);
        color: var(--sp-primary);
    }

    .sp-contact-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 9px;
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: var(--fs-base);
    }

    .sp-contact-item span {
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* =========================================================
       SIDE ROW
    ========================================================= */

    .sp-side-row {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .sp-side-row:last-child { border-bottom: 0; padding-bottom: 0; }
    .sp-side-row:first-child { padding-top: 0; }

    .sp-side-row-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border-radius: 9px;
        background: var(--sp-primary-soft);
        color: var(--sp-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: var(--fs-base);
    }

    .sp-side-row-content { min-width: 0; }

    .sp-side-row-content span {
        display: block;
        color: var(--sp-light-muted);
        font-size: var(--fs-xs);
        line-height: 1.2;
        font-weight: var(--fw-medium);
        margin-bottom: 4px;
    }

    .sp-side-row-content strong {
        display: block;
        color: var(--sp-heading);
        font-size: var(--fs-base);
        line-height: 1.45;
        font-weight: var(--fw-semibold);
        word-break: break-word;
    }

    /* =========================================================
       STATUS PILLS
    ========================================================= */

    .sp-side-row-content .sp-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: var(--fs-xs);
        line-height: 1;
        font-weight: var(--fw-semibold);
        margin-bottom: 0;
    }

    .sp-status-pill-approved { background: var(--sp-green-soft); color: #047857; }
    .sp-status-pill-pending { background: var(--sp-orange-soft); color: #b45309; }
    .sp-status-pill-rejected { background: var(--sp-red-soft); color: #b91c1c; }
    .sp-status-pill-draft { background: #f1f5f9; color: #64748b; }

    /* =========================================================
       REJECTION
    ========================================================= */

    .sp-rejection {
        padding: 18px 20px;
        background: var(--sp-red-soft);
        border: 1px solid #fecaca;
        border-left: 4px solid var(--sp-red);
        border-radius: 14px;
        margin-bottom: 16px;
    }

    .sp-rejection-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--sp-red);
        font-size: var(--fs-md);
        font-weight: var(--fw-bold);
        margin-bottom: 8px;
    }

    .sp-rejection-text {
        margin: 0;
        color: #991b1b;
        font-size: var(--fs-base);
        line-height: 1.7;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       ACTIVITY
    ========================================================= */

    .sp-activity-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .sp-activity-row:last-child { border-bottom: 0; padding-bottom: 0; }
    .sp-activity-row:first-child { padding-top: 0; }

    .sp-activity-label {
        color: var(--sp-light-muted);
        font-size: var(--fs-sm);
        font-weight: var(--fw-medium);
    }

    .sp-activity-value {
        color: var(--sp-heading);
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        text-align: right;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1100px) {
        .sp-meta-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .sp-body-grid { grid-template-columns: minmax(0, 1fr) 280px; }
        .sp-quick-actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 850px) {
        .sp-page-heading { flex-direction: column; align-items: flex-start; }
        .sp-actions-right { width: 100%; }
        .sp-actions-right .sp-btn { flex: 1; }
        .sp-actions-right form { flex: 1; }
        .sp-actions-right form .sp-btn { width: 100%; }

        .sp-profile-header { flex-direction: column; gap: 0; }
        .sp-profile-title { padding-top: 14px; }

        .sp-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .sp-body-grid { grid-template-columns: 1fr; }
        .sp-sidebar { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; }
    }

    @media (max-width: 650px) {
        .sp-show-page { padding-bottom: 44px; }
        .sp-container { width: calc(100% - 24px); }
        .sp-topbar { padding-top: 20px; }
        .sp-page-heading h1 { font-size: var(--fs-xl); }

        .sp-actions-right { flex-direction: column; align-items: stretch; }
        .sp-actions-right .sp-btn { width: 100%; flex: none; min-height: 46px; }
        .sp-actions-right form { width: 100%; flex: none; }

        .sp-quick-actions { grid-template-columns: 1fr; }

        .sp-cover { height: 110px; }
        .sp-cover::before { width: 180px; height: 180px; top: -110px; right: -60px; }
        .sp-cover::after { width: 130px; height: 130px; bottom: -90px; }

        .sp-profile-main { padding: 0 18px 24px; }

        .sp-logo {
            width: 88px;
            height: 88px;
            flex-basis: 88px;
            margin-top: -40px;
            border-radius: 17px;
        }

        .sp-logo img,
        .sp-logo-placeholder { border-radius: 12px; }
        .sp-logo-placeholder { font-size: 26px; }

        .sp-profile-title h2 { font-size: var(--fs-2xl); }
        .sp-tagline { font-size: var(--fs-base); }

        .sp-meta-grid,
        .sp-two-column,
        .sp-funding-grid,
        .sp-sidebar { grid-template-columns: 1fr; }

        .sp-section,
        .sp-info-box,
        .sp-side-card { padding: 20px; }
    }

    @media (max-width: 430px) {
        .sp-profile-title h2 { font-size: var(--fs-xl); }

        .sp-section h3,
        .sp-info-box h3,
        .sp-side-card h3 { font-size: var(--fs-md); }

        .sp-actions-right { gap: 8px; }
    }

    /* Touch devices: no sticky hover lift */
    @media (hover: none) {
        .sp-btn-primary:hover,
        .sp-quick-action:hover { transform: none; }
    }
</style>


<div class="sp-show-page">

    <div class="sp-container">


        {{-- =====================================================
             TOP BAR
        ====================================================== --}}

        <div class="sp-topbar">

            <a href="{{ route('employer.startup-profile.index') }}" class="sp-back">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Startup Profiles
            </a>

            <div class="sp-page-heading">

                <div class="sp-page-heading-left">
                    <h1>Startup Profile</h1>
                    <p>View and manage your startup showcase.</p>
                </div>

                <div class="sp-actions-right">

                    <a
                        href="{{ route('employer.startup-profile.edit', ['startupProfile' => $profile->id]) }}"
                        class="sp-btn sp-btn-primary"
                    >
                        <i class="fa-regular fa-pen-to-square"></i>
                        Edit Profile
                    </a>

                    <form
                        action="{{ route('employer.startup-profile.destroy', ['startupProfile' => $profile->id]) }}"
                        method="POST"
                        onsubmit="return confirm('Delete this startup profile? This action cannot be undone.');"
                        style="margin:0;"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="sp-btn sp-btn-danger">
                            <i class="fa-regular fa-trash-can"></i>
                            Delete
                        </button>
                    </form>

                </div>

            </div>

        </div>


        {{-- =====================================================
             ALERTS
        ====================================================== --}}

        @if(session('success'))
            <div class="sp-alert sp-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="sp-alert sp-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif


        {{-- =====================================================
             QUICK ACTIONS
        ====================================================== --}}

        <div class="sp-quick-actions">

            <a href="{{ route('employer.startup-profile.index') }}" class="sp-quick-action">
                <span class="sp-quick-icon"><i class="fa-solid fa-layer-group"></i></span>
                <span class="sp-quick-action-text">
                    <span class="sp-quick-action-title">My Profiles</span>
                    <span class="sp-quick-action-subtitle">Manage startups</span>
                </span>
            </a>

            <a href="{{ route('employer.startup-profile.jobs', $profile) }}" class="sp-quick-action">
                <span class="sp-quick-icon"><i class="fa-solid fa-briefcase"></i></span>
                <span class="sp-quick-action-text">
                    <span class="sp-quick-action-title">Startup Jobs</span>
                    <span class="sp-quick-action-subtitle">View job openings</span>
                </span>
            </a>

            <a href="{{ route('employer.startup-profile.internships', $profile) }}" class="sp-quick-action">
                <span class="sp-quick-icon"><i class="fa-solid fa-user-graduate"></i></span>
                <span class="sp-quick-action-text">
                    <span class="sp-quick-action-title">Internships</span>
                    <span class="sp-quick-action-subtitle">View opportunities</span>
                </span>
            </a>

            <a href="{{ route('employer.jobs.create', ['startup_profile_id' => $profile->id]) }}" class="sp-quick-action">
                <span class="sp-quick-icon"><i class="fa-solid fa-plus"></i></span>
                <span class="sp-quick-action-text">
                    <span class="sp-quick-action-title">Create Job</span>
                    <span class="sp-quick-action-subtitle">Add a new opening</span>
                </span>
            </a>

        </div>


        {{-- =====================================================
             PROFILE CARD
        ====================================================== --}}

        <div class="sp-profile-card">


            {{-- COVER --}}

            @if($profile->cover_image)

                <div
                    class="sp-cover has-image"
                    style="background-image: url('{{ tln_media_url($profile->cover_image) }}');"
                >
                    <div class="sp-cover-image-overlay"></div>
                </div>

            @else

                <div class="sp-cover"></div>

            @endif


            <div class="sp-profile-main">


                {{-- PROFILE HEADER --}}

                <div class="sp-profile-header">


                    {{-- LOGO --}}

                    <div class="sp-logo">

                        @if($profile->logo)

                            <img
                                src="{{ tln_media_url($profile->logo) }}"
                                alt="{{ $profile->startup_name }}"
                            >

                        @else

                            <div class="sp-logo-placeholder">
                                <i class="fa-solid fa-rocket"></i>
                            </div>

                        @endif

                    </div>


                    {{-- TITLE --}}

                    <div class="sp-profile-title">

                        <div class="sp-badges">

                            @php
                                $status = strtolower((string) ($profile->status ?? 'draft'));
                            @endphp

                            @if($status === 'approved')

                                <span class="sp-status sp-approved">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Approved
                                </span>

                            @elseif($status === 'pending')

                                <span class="sp-status sp-pending">
                                    <i class="fa-solid fa-clock"></i>
                                    Pending Approval
                                </span>

                            @elseif($status === 'rejected')

                                <span class="sp-status sp-rejected">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    Rejected
                                </span>

                            @else

                                <span class="sp-status sp-draft">
                                    <i class="fa-regular fa-file"></i>
                                    Draft
                                </span>

                            @endif

                            @if($profile->is_published)
                                <span class="sp-published">
                                    <i class="fa-solid fa-globe"></i>
                                    Published
                                </span>
                            @endif

                        </div>

                        <h2>{{ $profile->startup_name }}</h2>

                        @if($profile->tagline)
                            <p class="sp-tagline">{{ $profile->tagline }}</p>
                        @elseif($profile->short_description)
                            <p class="sp-tagline">{{ $profile->short_description }}</p>
                        @endif

                    </div>

                </div>


                {{-- META GRID --}}

                <div class="sp-meta-grid">

                    @if($profile->category)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-shapes"></i> Category</div>
                            <div class="sp-meta-box-value">{{ $profile->category }}</div>
                        </div>
                    @endif

                    @if($profile->industry)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-layer-group"></i> Industry</div>
                            <div class="sp-meta-box-value">{{ $profile->industry }}</div>
                        </div>
                    @endif

                    @if($profile->startup_type)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-building"></i> Startup Type</div>
                            <div class="sp-meta-box-value">{{ $profile->startup_type }}</div>
                        </div>
                    @endif

                    @if($profile->startup_stage)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-chart-line"></i> Startup Stage</div>
                            <div class="sp-meta-box-value">{{ $profile->startup_stage }}</div>
                        </div>
                    @endif

                    @if($profile->founded_year)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-regular fa-calendar"></i> Founded</div>
                            <div class="sp-meta-box-value">{{ $profile->founded_year }}</div>
                        </div>
                    @endif

                    @if($profile->team_size)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-users"></i> Team Size</div>
                            <div class="sp-meta-box-value">{{ $profile->team_size }}</div>
                        </div>
                    @endif

                    @if($profile->location)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-location-dot"></i> Location</div>
                            <div class="sp-meta-box-value">{{ $profile->location }}</div>
                        </div>
                    @endif

                    @if($profile->website)
                        <div class="sp-meta-box">
                            <div class="sp-meta-box-label"><i class="fa-solid fa-globe"></i> Website</div>
                            <div class="sp-meta-box-value sp-website-value">
                                {{ parse_url($profile->website, PHP_URL_HOST) ?: 'Website Available' }}
                            </div>
                        </div>
                    @endif

                </div>

            </div>

        </div>


        {{-- =====================================================
             BODY GRID
        ====================================================== --}}

        <div class="sp-body-grid">


            {{-- MAIN COLUMN --}}

            <div class="sp-main-column">


                {{-- REJECTION --}}

                @if($status === 'rejected' && $profile->rejection_reason)

                    <div class="sp-rejection">

                        <div class="sp-rejection-title">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Admin Feedback
                        </div>

                        <p class="sp-rejection-text">{{ $profile->rejection_reason }}</p>

                    </div>

                @endif


                {{-- SHORT DESCRIPTION --}}

                @if($profile->short_description)

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-solid fa-align-left"></i></div>
                            <h3>About the Startup</h3>
                        </div>

                        <p class="sp-section-text">{{ $profile->short_description }}</p>

                    </section>

                @endif


                {{-- ABOUT --}}

                @if($profile->about)

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-regular fa-building"></i></div>
                            <h3>About</h3>
                        </div>

                        <p class="sp-section-text">{{ $profile->about }}</p>

                    </section>

                @endif


                {{-- MISSION + VISION --}}

                @if($profile->mission || $profile->vision)

                    <div class="sp-two-column">

                        @if($profile->mission)
                            <div class="sp-info-box">
                                <h3><i class="fa-solid fa-bullseye"></i> Mission</h3>
                                <p>{{ $profile->mission }}</p>
                            </div>
                        @endif

                        @if($profile->vision)
                            <div class="sp-info-box">
                                <h3><i class="fa-regular fa-eye"></i> Vision</h3>
                                <p>{{ $profile->vision }}</p>
                            </div>
                        @endif

                    </div>

                @endif


                {{-- PRODUCTS / SERVICES --}}

                @if($profile->products_services)

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-solid fa-cubes"></i></div>
                            <h3>Products & Services</h3>
                        </div>

                        <p class="sp-section-text">{{ $profile->products_services }}</p>

                    </section>

                @endif


                {{-- TECHNOLOGIES --}}

                @if($profile->technologies)

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-solid fa-code"></i></div>
                            <h3>Technologies</h3>
                        </div>

                        <p class="sp-section-text">{{ $profile->technologies }}</p>

                    </section>

                @endif


                {{-- LOOKING FOR --}}

                @php

                    $lookingFor = $profile->looking_for;

                    if (is_string($lookingFor)) {
                        $lookingFor = json_decode($lookingFor, true);
                    }

                    $lookingFor = is_array($lookingFor) ? $lookingFor : [];

                    $lookingForLabels = [
                        'employee' => 'Employees',
                        'freelancer' => 'Freelancers',
                        'investor' => 'Investors',
                        'mentor' => 'Mentors',
                        'student' => 'Students',
                        'business_partner' => 'Business Partners',
                    ];

                @endphp

                @if(count($lookingFor))

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-solid fa-users"></i></div>
                            <h3>Looking For</h3>
                        </div>

                        <div class="sp-tags">
                            @foreach($lookingFor as $item)
                                <span class="sp-tag">{{ $lookingForLabels[$item] ?? $item }}</span>
                            @endforeach
                        </div>

                    </section>

                @endif


                {{-- OPPORTUNITIES --}}

                @php

                    $opportunities = $profile->opportunities;

                    if (is_string($opportunities)) {
                        $opportunities = json_decode($opportunities, true);
                    }

                    $opportunities = is_array($opportunities) ? $opportunities : [];

                    $opportunityLabels = [
                        'jobs' => 'Jobs',
                        'internships' => 'Internships',
                        'freelance_projects' => 'Freelance Projects',
                        'student_projects' => 'Student Projects',
                        'mentorship' => 'Mentorship',
                        'business_partnerships' => 'Business Partnerships',
                        'investment' => 'Investment',
                    ];

                @endphp

                @if(count($opportunities))

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-solid fa-bullhorn"></i></div>
                            <h3>Opportunities</h3>
                        </div>

                        <div class="sp-tags">
                            @foreach($opportunities as $item)
                                <span class="sp-tag sp-opportunity-tag">{{ $opportunityLabels[$item] ?? $item }}</span>
                            @endforeach
                        </div>

                    </section>

                @endif


                {{-- FUNDING --}}

                @if($profile->funding_stage || $profile->currently_raising || $profile->funding_requirement)

                    <section class="sp-section">

                        <div class="sp-section-header">
                            <div class="sp-section-header-icon"><i class="fa-solid fa-chart-pie"></i></div>
                            <h3>Funding</h3>
                        </div>

                        <div class="sp-funding-grid">

                            <div class="sp-funding-box">
                                <span class="sp-funding-label">Funding Stage</span>
                                <strong class="sp-funding-value">{{ $profile->funding_stage ?: 'Not specified' }}</strong>
                            </div>

                            <div class="sp-funding-box">
                                <span class="sp-funding-label">Currently Raising</span>

                                <strong
                                    class="sp-funding-value {{ $profile->currently_raising === 'yes' ? 'sp-raising-yes' : '' }}"
                                >
                                    @if($profile->currently_raising === 'yes')
                                        Yes
                                    @elseif($profile->currently_raising === 'no')
                                        No
                                    @else
                                        Not specified
                                    @endif
                                </strong>
                            </div>

                            @if($profile->funding_requirement)
                                <div class="sp-funding-box">
                                    <span class="sp-funding-label">Funding Requirement</span>
                                    <strong class="sp-funding-value">
                                        ₹{{ number_format((float) $profile->funding_requirement, 2) }}
                                    </strong>
                                </div>
                            @endif

                        </div>

                    </section>

                @endif

            </div>


            {{-- SIDEBAR --}}

            <aside class="sp-sidebar">


                {{-- CONTACT --}}

                @if($profile->website || $profile->linkedin || $profile->startup_email || $profile->startup_phone)

                    <div class="sp-side-card">

                        <h3>Contact & Links</h3>

                        <div class="sp-contact-list">

                            @if($profile->website)
                                <a href="{{ $profile->website }}" target="_blank" rel="noopener noreferrer" class="sp-contact-item">
                                    <div class="sp-contact-icon"><i class="fa-solid fa-globe"></i></div>
                                    <span>Visit Website</span>
                                </a>
                            @endif

                            @if($profile->linkedin)
                                <a href="{{ $profile->linkedin }}" target="_blank" rel="noopener noreferrer" class="sp-contact-item">
                                    <div class="sp-contact-icon"><i class="fa-brands fa-linkedin-in"></i></div>
                                    <span>LinkedIn</span>
                                </a>
                            @endif

                            @if($profile->startup_email)
                                <a href="mailto:{{ $profile->startup_email }}" class="sp-contact-item">
                                    <div class="sp-contact-icon"><i class="fa-regular fa-envelope"></i></div>
                                    <span>{{ $profile->startup_email }}</span>
                                </a>
                            @endif

                            @if($profile->startup_phone)
                                <a href="tel:{{ $profile->startup_phone }}" class="sp-contact-item">
                                    <div class="sp-contact-icon"><i class="fa-solid fa-phone"></i></div>
                                    <span>{{ $profile->startup_phone }}</span>
                                </a>
                            @endif

                        </div>

                    </div>

                @endif


                {{-- STARTUP INFORMATION --}}

                <div class="sp-side-card">

                    <h3>Startup Information</h3>

                    @if($profile->startup_name)
                        <div class="sp-side-row">
                            <div class="sp-side-row-icon"><i class="fa-solid fa-building"></i></div>
                            <div class="sp-side-row-content">
                                <span>Startup</span>
                                <strong>{{ $profile->startup_name }}</strong>
                            </div>
                        </div>
                    @endif

                    @if($profile->category)
                        <div class="sp-side-row">
                            <div class="sp-side-row-icon"><i class="fa-solid fa-shapes"></i></div>
                            <div class="sp-side-row-content">
                                <span>Category</span>
                                <strong>{{ $profile->category }}</strong>
                            </div>
                        </div>
                    @endif

                    @if($profile->industry)
                        <div class="sp-side-row">
                            <div class="sp-side-row-icon"><i class="fa-solid fa-layer-group"></i></div>
                            <div class="sp-side-row-content">
                                <span>Industry</span>
                                <strong>{{ $profile->industry }}</strong>
                            </div>
                        </div>
                    @endif

                    @if($profile->founded_year)
                        <div class="sp-side-row">
                            <div class="sp-side-row-icon"><i class="fa-regular fa-calendar"></i></div>
                            <div class="sp-side-row-content">
                                <span>Founded</span>
                                <strong>{{ $profile->founded_year }}</strong>
                            </div>
                        </div>
                    @endif

                    @if($profile->team_size)
                        <div class="sp-side-row">
                            <div class="sp-side-row-icon"><i class="fa-solid fa-users"></i></div>
                            <div class="sp-side-row-content">
                                <span>Team Size</span>
                                <strong>{{ $profile->team_size }}</strong>
                            </div>
                        </div>
                    @endif

                    @if($profile->location)
                        <div class="sp-side-row">
                            <div class="sp-side-row-icon"><i class="fa-solid fa-location-dot"></i></div>
                            <div class="sp-side-row-content">
                                <span>Location</span>
                                <strong>{{ $profile->location }}</strong>
                            </div>
                        </div>
                    @endif

                </div>


                {{-- PROFILE STATUS --}}

                <div class="sp-side-card">

                    <h3>Profile Status</h3>

                    <div class="sp-side-row">

                        <div class="sp-side-row-icon"><i class="fa-solid fa-shield-halved"></i></div>

                        <div class="sp-side-row-content">

                            <span>Approval Status</span>

                            <strong>

                                @if($status === 'approved')

                                    <span class="sp-status-pill sp-status-pill-approved">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Approved
                                    </span>

                                @elseif($status === 'pending')

                                    <span class="sp-status-pill sp-status-pill-pending">
                                        <i class="fa-solid fa-clock"></i>
                                        Pending
                                    </span>

                                @elseif($status === 'rejected')

                                    <span class="sp-status-pill sp-status-pill-rejected">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Rejected
                                    </span>

                                @else

                                    <span class="sp-status-pill sp-status-pill-draft">
                                        <i class="fa-regular fa-file"></i>
                                        Draft
                                    </span>

                                @endif

                            </strong>

                        </div>

                    </div>

                    <div class="sp-side-row">

                        <div class="sp-side-row-icon"><i class="fa-solid fa-globe"></i></div>

                        <div class="sp-side-row-content">

                            <span>Visibility</span>

                            <strong>
                                @if($profile->is_published)
                                    Published
                                @else
                                    Unpublished
                                @endif
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- PROFILE ACTIVITY --}}

                <div class="sp-side-card">

                    <h3>Profile Activity</h3>

                    @if($profile->created_at)
                        <div class="sp-activity-row">
                            <span class="sp-activity-label">Created</span>
                            <span class="sp-activity-value">{{ $profile->created_at->format('d M Y') }}</span>
                        </div>
                    @endif

                    @if($profile->updated_at)
                        <div class="sp-activity-row">
                            <span class="sp-activity-label">Last Updated</span>
                            <span class="sp-activity-value">{{ $profile->updated_at->format('d M Y') }}</span>
                        </div>
                    @endif

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection