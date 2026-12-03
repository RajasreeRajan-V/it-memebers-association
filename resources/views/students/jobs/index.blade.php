@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', 'Job Opportunities')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT JOBS
    ========================================================== */

    :root {
        --jobs-primary: #3376F2;
        --jobs-primary-dark: #245ED1;
        --jobs-purple: #7C4DFF;
        --jobs-green: #16A34A;
        --jobs-amber: #B77908;
        --jobs-red: #DC2626;
        --jobs-bg: #F6F8FC;
        --jobs-text: #172033;
        --jobs-muted: #667085;
        --jobs-border: #E5EAF2;
        --jobs-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    .jobs-page,
    .jobs-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .jobs-page {
        background: var(--jobs-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    /* =========================================================
       FLASH
    ========================================================== */

    .jobs-flash {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .jobs-flash.success { background: #ECFDF5; color: #047857; border: 1px solid #D1FAE5; }
    .jobs-flash.error   { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }

    /* =========================================================
       TOAST (save / unsave feedback)
    ========================================================== */

    .jobs-toast {
        position: fixed;
        left: 50%;
        bottom: 28px;
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: calc(100vw - 32px);
        padding: 11px 18px;
        border-radius: 10px;
        background: #172033;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .25);
        opacity: 0;
        pointer-events: none;
        transform: translate(-50%, 12px);
        transition: opacity .25s ease, transform .25s ease;
    }

    .jobs-toast.show {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    .jobs-toast.error { background: #B91C1C; }

    /* =========================================================
       HERO
    ========================================================== */

    .jobs-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--jobs-shadow);
    }

    .jobs-hero::after {
        content: "";
        position: absolute;
        right: -90px;
        top: 40px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        background: rgba(124, 77, 255, 0.07);
        z-index: 0;
    }

    .jobs-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .jobs-hero-content { min-width: 0; }

    .jobs-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--jobs-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .jobs-hero-title {
        margin: 0 0 14px;
        color: var(--jobs-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .jobs-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--jobs-primary), var(--jobs-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .jobs-hero-description {
        max-width: 460px;
        margin: 0 0 22px;
        color: var(--jobs-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* ---------- hero search ---------- */

    .jobs-hero-search {
        display: flex;
        align-items: stretch;
        width: 100%;
        max-width: 520px;
        padding: 5px;
        border: 1px solid #D5E1FA;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 10px 24px rgba(31, 41, 55, .06);
    }

    .jobs-search-field {
        display: flex;
        flex: 1;
        align-items: center;
        gap: 8px;
        min-width: 0;
        padding: 0 10px;
    }

    .jobs-search-field i {
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 15px;
    }

    .jobs-search-field input {
        width: 100%;
        min-width: 0;
        padding: 11px 0;
        border: 0;
        border-radius: 0;
        outline: none;
        background: transparent;
        color: var(--jobs-text);
        font-family: inherit;
        font-size: 13px;
        -webkit-appearance: none;
        appearance: none;
    }

    .jobs-search-field input::placeholder { color: #98A2B3; }

    .jobs-search-divider {
        width: 1px;
        margin: 8px 0;
        background: #E7EBF1;
    }

    .jobs-hero-search button {
        flex-shrink: 0;
        padding: 0 20px;
        border: 0;
        border-radius: 9px;
        background: var(--jobs-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s ease;
    }

    .jobs-hero-search button:hover { background: var(--jobs-primary-dark); }

    .jobs-popular {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }

    .jobs-popular::-webkit-scrollbar { display: none; }

    .jobs-popular > span {
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 12px;
        font-weight: 600;
    }

    .jobs-popular a {
        flex-shrink: 0;
        padding: 5px 12px;
        border: 1px solid #D5E1FA;
        border-radius: 999px;
        background: #fff;
        color: #5F6877;
        font-size: 11.5px;
        text-decoration: none;
        transition: .2s ease;
    }

    .jobs-popular a:hover {
        border-color: var(--jobs-primary);
        color: var(--jobs-primary);
    }

    /* ---------- hero image ---------- */

    .jobs-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
    }

    .jobs-hero-photo {
        position: relative;
        z-index: 2;
        display: block;
        height: 258px;
        width: auto;
        max-width: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        object-fit: cover;
    }

    /* ---------- hero features ---------- */

    .jobs-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .jobs-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .jobs-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        font-size: 19px;
    }

    .jobs-feature-icon.blue   { background: #DDE9FF; color: var(--jobs-primary); }
    .jobs-feature-icon.purple { background: #E9E1FF; color: var(--jobs-purple); }
    .jobs-feature-icon.green  { background: #D9F5E5; color: var(--jobs-green); }

    .jobs-feature-title {
        margin-bottom: 2px;
        color: var(--jobs-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .jobs-feature-text {
        color: var(--jobs-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       STATS
    ========================================================== */

    .jobs-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .jobs-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid var(--jobs-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--jobs-shadow);
    }

    .jobs-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF1FF;
        color: var(--jobs-primary);
        font-size: 20px;
    }

    .jobs-stat-icon.purple { background: #EEE8FF; color: var(--jobs-purple); }
    .jobs-stat-icon.green  { background: #DDF5E6; color: var(--jobs-green); }

    .jobs-stat-value {
        margin-bottom: 3px;
        color: var(--jobs-text);
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .jobs-stat-label {
        color: var(--jobs-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .jobs-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        scroll-margin-top: 80px;
    }

    /* =========================================================
       SIDEBAR
    ========================================================== */

    .jobs-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .jobs-filter {
        padding: 20px;
        border: 1px solid var(--jobs-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--jobs-shadow);
    }

    .jobs-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 16px;
        border-bottom: 1px solid #EEF2F7;
    }

    .jobs-filter-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: var(--jobs-text);
        font-size: 15px;
        font-weight: 700;
    }

    .jobs-filter-title i { color: var(--jobs-primary); font-size: 15px; }

    .jobs-clear {
        color: var(--jobs-primary);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .jobs-clear:hover { text-decoration: underline; }

    .jobs-filter-section {
        padding: 16px 0;
        border-bottom: 1px solid #EEF2F7;
    }

    .jobs-filter-section:last-of-type {
        border-bottom: none;
        padding-bottom: 4px;
    }

    .jobs-filter-label {
        display: block;
        margin-bottom: 10px;
        color: var(--jobs-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .jobs-input-wrap { position: relative; }

    .jobs-input-wrap > i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #98A2B3;
        font-size: 14px;
        pointer-events: none;
    }

    .jobs-filter-input {
        display: block;
        width: 100%;
        height: 42px;
        margin: 0;
        padding: 0 12px 0 36px;
        border: 1px solid #DDE3EC;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: var(--jobs-text);
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
        -webkit-appearance: none;
        appearance: none;
    }

    .jobs-filter-input::placeholder { color: #98A2B3; }

    .jobs-filter-input:focus {
        border-color: var(--jobs-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
    }

    .jobs-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        margin-top: 10px;
        border: 0;
        border-radius: 10px;
        background: var(--jobs-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .jobs-apply-button:hover {
        background: var(--jobs-primary-dark);
        transform: translateY(-1px);
    }

    /* ---------- quick links ---------- */

    .jobs-quick {
        padding: 10px;
        border: 1px solid var(--jobs-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--jobs-shadow);
    }

    .jobs-quick-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px;
        border-radius: 10px;
        text-decoration: none;
        transition: .15s ease;
    }

    .jobs-quick-link:hover { background: #F6F8FC; }

    .jobs-quick-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 15px;
    }

    .jobs-quick-icon.blue   { background: #EAF1FF; color: var(--jobs-primary); }
    .jobs-quick-icon.green  { background: #DDF5E6; color: var(--jobs-green); }
    .jobs-quick-icon.purple { background: #EEE8FF; color: var(--jobs-purple); }
    .jobs-quick-icon.amber  { background: #FEF3E2; color: var(--jobs-amber); }

    .jobs-quick-text-wrap { min-width: 0; flex: 1; }

    .jobs-quick-title {
        display: block;
        color: var(--jobs-text);
        font-size: 12.5px;
        font-weight: 600;
    }

    .jobs-quick-text {
        display: block;
        margin-top: 2px;
        color: #98A2B3;
        font-size: 11px;
    }

    .jobs-quick-count {
        flex-shrink: 0;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.5;
    }

    .jobs-quick-count.blue  { background: #EAF1FF; color: var(--jobs-primary); }
    .jobs-quick-count.green { background: #DDF5E6; color: var(--jobs-green); }
    .jobs-quick-count.amber { background: #FEF3E2; color: var(--jobs-amber); }
    .jobs-quick-count.gray  { background: #F1F4F9; color: #6B7280; }

    /* ---------- tips box ---------- */

    .jobs-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .jobs-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .jobs-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--jobs-purple);
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .jobs-tips-title {
        margin: 0;
        color: var(--jobs-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .jobs-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .jobs-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--jobs-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .jobs-tips-list li i {
        flex-shrink: 0;
        margin-top: 2px;
        color: var(--jobs-green);
        font-size: 13px;
    }

    .jobs-tips-list strong { color: var(--jobs-text); font-weight: 600; }

    /* =========================================================
       SECTION HEADER
    ========================================================== */

    .jobs-main { min-width: 0; }

    .jobs-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin: 0 0 16px;
    }

    .jobs-section-title {
        margin: 0;
        color: var(--jobs-text);
        font-size: 19px;
        font-weight: 700;
    }

    .jobs-section-subtitle {
        margin-top: 3px;
        color: var(--jobs-muted);
        font-size: 12.5px;
    }

    .jobs-showing {
        color: var(--jobs-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    /* =========================================================
       JOB CARDS
    ========================================================== */

    .jobs-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .jobs-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 16px;
        border: 1px solid var(--jobs-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .03);
        transition: .2s ease;
    }

    .jobs-card:hover {
        transform: translateY(-3px);
        border-color: #D5E1FA;
        box-shadow: 0 12px 30px rgba(31, 65, 114, .09);
    }

    .jobs-card-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .jobs-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #EAF1FF, #F3EEFF);
        color: var(--jobs-primary);
        font-size: 18px;
        font-weight: 800;
    }

    .jobs-card-company {
        min-width: 0;
        color: var(--jobs-muted);
        font-size: 12px;
        line-height: 1.4;
    }

    .jobs-card-company strong {
        display: block;
        overflow: hidden;
        color: var(--jobs-text);
        font-size: 12.5px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .jobs-card-company span {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .jobs-card-time {
        margin-left: auto;
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 10.5px;
        white-space: nowrap;
    }

    .jobs-card-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    .jobs-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .jobs-badge.type    { background: #E4EEFF; color: #2F6BE0; }
    .jobs-badge.mode    { background: #EEE8FF; color: #6D3FE0; }
    .jobs-badge.applied { background: #ECFDF5; color: #047857; }

    .jobs-card-title {
        display: -webkit-box;
        margin: 0 0 10px;
        overflow: hidden;
        color: var(--jobs-text);
        font-size: 14.5px;
        line-height: 1.4;
        font-weight: 700;
        word-break: break-word;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .jobs-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 12px;
        color: #7A8394;
        font-size: 12px;
    }

    .jobs-meta div {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .jobs-meta i {
        flex-shrink: 0;
        color: var(--jobs-primary);
        font-size: 13px;
    }

    .jobs-meta .is-salary { color: var(--jobs-green); font-weight: 700; }
    .jobs-meta .is-salary i { color: var(--jobs-green); }

    .jobs-skill-row {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-bottom: 12px;
    }

    .jobs-skill {
        padding: 3px 9px;
        border: 1px solid #E7EBF1;
        border-radius: 999px;
        background: #F7F9FC;
        color: #626C7C;
        font-size: 10px;
        font-weight: 600;
    }

    /* ---------- card actions (view + save) ---------- */

    .jobs-card-actions {
        display: flex;
        flex-direction: row;
        align-items: stretch;
        gap: 8px;
        margin-top: auto;
        padding-top: 4px;
    }

    .jobs-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        flex: 1;
        min-width: 0;
        width: 100%;
        height: 38px;
        border: 0;
        border-radius: 8px;
        background: var(--jobs-primary);
        color: #fff !important;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .jobs-view-btn:hover { background: var(--jobs-primary-dark); }

    .jobs-view-btn.is-green { background: var(--jobs-green); }
    .jobs-view-btn.is-green:hover { background: #12853D; }

    /* ---------- save button ---------- */

    .jobs-save-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 38px;
        height: 38px;
        padding: 0;
        border: 1px solid #DDE3EC;
        border-radius: 8px;
        background: #fff;
        color: #667085;
        font-size: 16px;
        cursor: pointer;
        transition: .2s ease;
    }

    .jobs-save-btn:hover {
        border-color: var(--jobs-primary);
        background: #EAF1FF;
        color: var(--jobs-primary);
    }

    .jobs-save-btn.is-saved {
        border-color: #CFE0FF;
        background: #EAF1FF;
        color: var(--jobs-primary);
    }

    .jobs-save-btn.is-loading {
        opacity: .6;
        cursor: wait;
        pointer-events: none;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .jobs-empty {
        padding: 45px 20px;
        border: 1px solid var(--jobs-border);
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .jobs-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--jobs-primary);
        font-size: 25px;
    }

    .jobs-empty h5 {
        margin-bottom: 7px;
        color: var(--jobs-text);
        font-size: 17px;
        font-weight: 700;
    }

    .jobs-empty p {
        margin: 0 0 16px;
        color: var(--jobs-muted);
        font-size: 13px;
    }

    .jobs-empty .jobs-view-btn {
        display: inline-flex;
        width: auto;
        flex: none;
        padding: 0 20px;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .jobs-pagination {
        display: flex;
        justify-content: center;
        margin-top: 26px;
        overflow-x: auto;
    }

    .jobs-pagination nav { max-width: 100%; }

    .jobs-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .jobs-pagination .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        margin: 0;
        border: 1px solid #E0E6F0 !important;
        border-radius: 8px !important;
        background: #fff;
        color: var(--jobs-text);
        font-size: 13px;
        box-shadow: none;
    }

    .jobs-pagination .page-item.active .page-link {
        background: var(--jobs-primary);
        border-color: var(--jobs-primary) !important;
        color: #fff;
    }

    .jobs-pagination .page-item.disabled .page-link {
        color: #B5BDCB;
        background: #fff;
    }

    /* =========================================================
       MODAL
    ========================================================== */

    .job-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 23, 42, .55);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
    }

    .job-modal.active { display: flex; }

    .job-modal-box {
        position: relative;
        width: 100%;
        max-width: 680px;
        max-height: 88vh;
        padding: 26px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 25px 70px rgba(15, 23, 42, .22);
    }

    .job-modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border: 1px solid #DDE3EC;
        border-radius: 9px;
        background: #fff;
        color: #64748B;
        cursor: pointer;
    }

    .job-modal-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-right: 45px;
    }

    .job-modal-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #EAF1FF, #F3EEFF);
        color: var(--jobs-primary);
        font-size: 21px;
        font-weight: 800;
    }

    .job-modal-header > div:last-child { min-width: 0; }

    .job-modal-header h2 {
        margin: 0;
        color: var(--jobs-text);
        font-size: 20px;
        line-height: 1.3;
        font-weight: 700;
        word-break: break-word;
    }

    .job-modal-header p {
        margin: 5px 0 0;
        color: var(--jobs-muted);
        font-size: 12px;
    }

    .job-modal-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 22px;
    }

    .job-info-box {
        min-width: 0;
        padding: 13px;
        border: 1px solid #EEF1F5;
        border-radius: 11px;
        background: #F7F9FC;
    }

    .job-info-box.full { grid-column: 1 / -1; }

    .job-info-box span {
        display: block;
        margin-bottom: 5px;
        color: #98A2B3;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .job-info-box strong {
        display: block;
        color: #334155;
        font-size: 12.5px;
        line-height: 1.5;
        word-break: break-word;
    }

    .job-modal-section { margin-top: 21px; }

    .job-modal-section h4 {
        margin: 0 0 10px;
        color: var(--jobs-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .job-modal-section > p {
        margin: 0;
        color: var(--jobs-muted);
        font-size: 12.5px;
        line-height: 1.75;
        white-space: pre-line;
        word-break: break-word;
    }

    .job-modal-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .job-modal-skills span {
        padding: 6px 10px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #EAF1FF;
        color: var(--jobs-primary);
        font-size: 10.5px;
        font-weight: 600;
    }

    .job-modal-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        background: #ECFDF5;
        color: #047857;
    }

    .job-modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 23px;
        padding-top: 16px;
        border-top: 1px solid #EEF1F5;
    }

    .job-modal-posted { color: #98A2B3; font-size: 11px; }

    .job-modal-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .job-modal-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 18px;
        border: 0;
        border-radius: 9px;
        background: var(--jobs-primary);
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .job-modal-btn:hover:not(:disabled) {
        background: var(--jobs-primary-dark);
        color: #fff;
    }

    .job-modal-btn.secondary {
        border: 1px solid #DDE3EC;
        background: #fff;
        color: #64748B;
    }

    .job-modal-btn.secondary:hover { background: #F6F8FC; color: var(--jobs-text); }

    .job-modal-btn.loading { opacity: .7; cursor: wait; }

    .job-modal-btn.applied,
    .job-modal-btn:disabled.applied {
        background: #ECFDF5;
        color: #047857;
        cursor: default;
    }

    /* save button inside the modal footer */
    .job-modal-btn.save-btn.is-saved {
        border-color: #CFE0FF;
        background: #EAF1FF;
        color: var(--jobs-primary);
    }

    .job-modal-btn.save-btn.is-loading {
        opacity: .6;
        cursor: wait;
        pointer-events: none;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .jobs-hero { padding: 34px 28px; }

        .jobs-hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .jobs-hero-description,
        .jobs-hero-search { margin-left: auto; margin-right: auto; }

        .jobs-popular { justify-content: center; }

        .jobs-hero-visual { order: 3; margin-top: 6px; }

        .jobs-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .jobs-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .jobs-body { grid-template-columns: 1fr; }

        .jobs-sidebar { position: static; }

        .jobs-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {

        .jobs-page input:not([type="radio"]):not([type="checkbox"]),
        .jobs-page select,
        .jobs-page textarea,
        .jobs-filter-input,
        .jobs-search-field input {
            font-size: 16px !important;
        }

        .jobs-page { padding: 16px 12px 32px; }

        .jobs-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .jobs-hero-title { font-size: 27px; }

        .jobs-hero-description { font-size: 14px; }

        .jobs-hero-photo { height: 240px; }

        .jobs-stats { grid-template-columns: 1fr; gap: 12px; }

        .jobs-body { gap: 18px; }

        .jobs-grid { gap: 16px; }

        .jobs-filter { padding: 16px; }

        .jobs-filter-input { height: 44px; }

        .jobs-apply-button { height: 46px; }

        .jobs-apply-button:hover,
        .jobs-card:hover { transform: none; }

        .jobs-view-btn { height: 44px; }

        .jobs-save-btn { width: 44px; height: 44px; }
    }

    @media (max-width: 600px) {

        .jobs-hero-search {
            flex-direction: column;
            gap: 2px;
        }

        .jobs-search-divider { display: none; }

        .jobs-search-field { border-bottom: 1px solid #F0F2F6; }

        .jobs-hero-search button { height: 46px; margin-top: 4px; }

        .jobs-features { grid-template-columns: 1fr; gap: 10px; }

        .jobs-feature { padding: 14px 16px; }

        .jobs-hero-visual { display: none; }

        .jobs-section-title { font-size: 18px; }

        .jobs-grid { grid-template-columns: 1fr; }

        /* modal */
        .job-modal {
            padding: 12px;
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        }

        .job-modal-box {
            max-height: 92vh;
            max-height: 92dvh;
            padding: 21px 17px;
            border-radius: 16px;
        }

        .job-modal-close { width: 40px; height: 40px; top: 12px; right: 12px; }

        .job-modal-header { gap: 11px; }

        .job-modal-avatar { width: 46px; height: 46px; font-size: 17px; }

        .job-modal-header h2 { font-size: 17px; }

        .job-modal-info-grid { grid-template-columns: 1fr; }

        .job-info-box.full { grid-column: auto; }

        .job-modal-footer { align-items: stretch; flex-direction: column; }

        .job-modal-actions {
            width: 100%;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .job-modal-btn {
            width: 100%;
            min-height: 44px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {

        .jobs-hero { padding: 24px 18px; }

        .jobs-hero-title { font-size: 24px; }

        .jobs-hero-description { font-size: 13px; margin-bottom: 20px; }
    }

    @media (max-width: 360px) {

        .jobs-page { padding: 14px 8px 28px; }
    }
</style>

{{-- Holds the CSRF token for the AJAX calls below --}}
<div id="csrf-holder" data-token="{{ csrf_token() }}" style="display:none;"></div>

{{-- Toast for save / unsave feedback --}}
<div class="jobs-toast" id="jobs-toast" role="status" aria-live="polite">
    <i class="bi bi-bookmark-check-fill" id="jobs-toast-icon"></i>
    <span id="jobs-toast-text"></span>
</div>

<div class="jobs-page">

    {{-- =====================================================
         FLASH MESSAGES
    ====================================================== --}}
    @if(session('success'))
        <div class="jobs-flash success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="jobs-flash error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="jobs-hero">

        <div class="jobs-hero-grid">

            {{-- CONTENT --}}
            <div class="jobs-hero-content">

                <div class="jobs-label">
                    <i class="bi bi-briefcase-fill"></i>
                    {{ number_format($jobs->total()) }}+ Job Opportunities
                </div>

                <h1 class="jobs-hero-title">
                    Find Your Next Job,
                    <span>Build Your Future</span>
                </h1>

                <p class="jobs-hero-description">
                    Discover career opportunities from leading employers.
                    Find the right job for your skills, experience and
                    professional goals.
                </p>

                {{-- SEARCH --}}
                <form
                    method="GET"
                    action="{{ route('student.jobs.index') }}"
                    class="jobs-hero-search"
                >

                    <div class="jobs-search-field">
                        <i class="bi bi-search"></i>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Job title or keywords..."
                            autocomplete="off"
                            enterkeyhint="search"
                        >
                    </div>

                    <div class="jobs-search-divider"></div>

                    <div class="jobs-search-field">
                        <i class="bi bi-geo-alt"></i>
                        <input
                            type="text"
                            name="city"
                            value="{{ request('city') }}"
                            placeholder="City..."
                            autocomplete="off"
                            enterkeyhint="search"
                        >
                    </div>

                    <button type="submit">Search</button>

                </form>

                {{-- POPULAR --}}
                <div class="jobs-popular">
                    <span>Popular:</span>

                    @foreach(['Web Developer', 'Flutter Developer',] as $tag)
                        <a href="{{ route('student.jobs.index', ['search' => $tag]) }}">
                            {{ $tag }}
                        </a>
                    @endforeach
                </div>

            </div>


            {{-- HERO IMAGE --}}
            <div class="jobs-hero-visual">
                <img
                    src="{{ asset('assets/img/kipo.webp') }}"
                    alt="Job opportunities"
                    class="jobs-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="jobs-features">

                <div class="jobs-feature">
                    <div class="jobs-feature-icon blue">
                        <i class="bi bi-search"></i>
                    </div>
                    <div>
                        <div class="jobs-feature-title">Discover Opportunities</div>
                        <div class="jobs-feature-text">Find jobs that match your skills</div>
                    </div>
                </div>

                <div class="jobs-feature">
                    <div class="jobs-feature-icon purple">
                        <i class="bi bi-buildings"></i>
                    </div>
                    <div>
                        <div class="jobs-feature-title">Explore Employers</div>
                        <div class="jobs-feature-text">Discover companies and career paths</div>
                    </div>
                </div>

                <div class="jobs-feature">
                    <div class="jobs-feature-icon green">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="jobs-feature-title">Grow Your Career</div>
                        <div class="jobs-feature-text">Take the next step toward your goals</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="jobs-stats">

        <div class="jobs-stat">
            <div class="jobs-stat-icon">
                <i class="bi bi-briefcase"></i>
            </div>
            <div>
                <div class="jobs-stat-value">{{ number_format($jobs->total()) }}</div>
                <div class="jobs-stat-label">Available Jobs</div>
            </div>
        </div>

        <div class="jobs-stat">
            <div class="jobs-stat-icon purple">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="jobs-stat-value">{{ $jobs->count() }}</div>
                <div class="jobs-stat-label">Jobs Showing</div>
            </div>
        </div>

        <div class="jobs-stat">
            <div class="jobs-stat-icon green">
                <i class="bi bi-geo-alt"></i>
            </div>
            <div>
                <div class="jobs-stat-value">{{ request('city') ? '1' : 'All' }}</div>
                <div class="jobs-stat-label">Location Search</div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + GRID
    ====================================================== --}}
    <div class="jobs-body" id="available-jobs">

        {{-- ================= SIDEBAR ================= --}}
        <div class="jobs-sidebar">

            {{-- FILTER --}}
            <aside class="jobs-filter">

                <div class="jobs-filter-header">

                    <h3 class="jobs-filter-title">
                        <i class="bi bi-sliders"></i>
                        Filters
                    </h3>

                    @if(request()->hasAny(['search', 'city']))
                        <a href="{{ route('student.jobs.index') }}" class="jobs-clear">Clear all</a>
                    @endif

                </div>

                <form method="GET" action="{{ route('student.jobs.index') }}">

                    {{-- SEARCH --}}
                    <div class="jobs-filter-section">
                        <label class="jobs-filter-label">Search Jobs</label>

                        <div class="jobs-input-wrap">
                            <i class="bi bi-search"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Title or keyword..."
                                class="jobs-filter-input"
                                autocomplete="off"
                                enterkeyhint="search"
                            >
                        </div>
                    </div>

                    {{-- LOCATION --}}
                    <div class="jobs-filter-section">
                        <label class="jobs-filter-label">Location</label>

                        <div class="jobs-input-wrap">
                            <i class="bi bi-geo-alt"></i>
                            <input
                                type="text"
                                name="city"
                                value="{{ request('city') }}"
                                placeholder="City..."
                                class="jobs-filter-input"
                                autocomplete="off"
                                enterkeyhint="search"
                            >
                        </div>
                    </div>

                    {{-- APPLY --}}
                    <button type="submit" class="jobs-apply-button">
                        <i class="bi bi-search"></i>
                        Apply Filters
                    </button>

                </form>

            </aside>


            {{-- QUICK LINKS --}}
            <div class="jobs-quick">

                <a href="{{ route('student.jobs.index') }}" class="jobs-quick-link">
                    <span class="jobs-quick-icon blue"><i class="bi bi-grid"></i></span>
                    <span class="jobs-quick-text-wrap">
                        <span class="jobs-quick-title">All Jobs</span>
                        <span class="jobs-quick-text">Browse all opportunities</span>
                    </span>
                </a>

                <a href="{{ route('student.jobs.saved') }}" class="jobs-quick-link">
                    <span class="jobs-quick-icon blue"><i class="bi bi-bookmark"></i></span>
                    <span class="jobs-quick-text-wrap">
                        <span class="jobs-quick-title">Saved Jobs</span>
                        <span class="jobs-quick-text">Jobs you bookmarked</span>
                    </span>

                    {{-- Always rendered so JS can update it live; hidden when 0 --}}
                    <span
                        class="jobs-quick-count blue"
                        id="saved-count-badge"
                        data-count="{{ (int) ($savedJobsCount ?? 0) }}"
                        style="{{ ($savedJobsCount ?? 0) > 0 ? '' : 'display:none;' }}"
                    >{{ (int) ($savedJobsCount ?? 0) }}</span>
                </a>

                <a href="{{ route('student.jobs.applied') }}" class="jobs-quick-link">
                    <span class="jobs-quick-icon green"><i class="bi bi-check2-circle"></i></span>
                    <span class="jobs-quick-text-wrap">
                        <span class="jobs-quick-title">Applied Jobs</span>
                        <span class="jobs-quick-text">Track what you've applied to</span>
                    </span>
                    @if(($appliedJobsCount ?? 0) > 0)
                        <span class="jobs-quick-count green">{{ $appliedJobsCount }}</span>
                    @endif
                </a>

                {{-- Only shown if the route exists in your app --}}
                @if(\Illuminate\Support\Facades\Route::has('student.projects.proposals'))
                    <a href="{{ route('student.projects.proposals') }}" class="jobs-quick-link">
                        <span class="jobs-quick-icon amber"><i class="bi bi-file-earmark-text"></i></span>
                        <span class="jobs-quick-text-wrap">
                            <span class="jobs-quick-title">My Proposals</span>
                            <span class="jobs-quick-text">Proposals you've sent</span>
                        </span>
                        @if(($proposalsCount ?? 0) > 0)
                            <span class="jobs-quick-count amber">{{ $proposalsCount }}</span>
                        @endif
                    </a>
                @endif

                <a href="{{ route('student.jobs.interviews') }}" class="jobs-quick-link">
                    <span class="jobs-quick-icon purple"><i class="bi bi-calendar-event"></i></span>
                    <span class="jobs-quick-text-wrap">
                        <span class="jobs-quick-title">Interviews</span>
                        <span class="jobs-quick-text">Upcoming interviews</span>
                    </span>
                    @if(($interviewsCount ?? 0) > 0)
                        <span class="jobs-quick-count blue">{{ $interviewsCount }}</span>
                    @endif
                </a>

                <a href="{{ route('student.jobs.in-progress') }}" class="jobs-quick-link">
                    <span class="jobs-quick-icon amber"><i class="bi bi-hourglass-split"></i></span>
                    <span class="jobs-quick-text-wrap">
                        <span class="jobs-quick-title">In Progress</span>
                        <span class="jobs-quick-text">Ongoing hiring steps</span>
                    </span>
                    @if(($inprogress ?? 0) > 0)
                        <span class="jobs-quick-count amber">{{ $inprogress }}</span>
                    @endif
                </a>

                <a href="{{ route('student.jobs.hired') }}" class="jobs-quick-link">
                    <span class="jobs-quick-icon green"><i class="bi bi-patch-check-fill"></i></span>
                    <span class="jobs-quick-text-wrap">
                        <span class="jobs-quick-title">Hired</span>
                        <span class="jobs-quick-text">Jobs you were hired for</span>
                    </span>
                    @if(($hiredJobsCount ?? 0) > 0)
                        <span class="jobs-quick-count green">{{ $hiredJobsCount }}</span>
                    @endif
                </a>

                

            </div>



        </div>


        {{-- ================= JOB LIST ================= --}}
        <main class="jobs-main" id="jobs-list">

            <div class="jobs-section-header">

                <div>
                    <h2 class="jobs-section-title">Available Jobs</h2>
                    <div class="jobs-section-subtitle">
                        Explore opportunities that match your career goals
                    </div>
                </div>

                @if ($jobs->total() > 0)
                    <span class="jobs-showing">
                        Showing {{ $jobs->firstItem() }}–{{ $jobs->lastItem() }}
                        of {{ $jobs->total() }} {{ Str::plural('job', $jobs->total()) }}
                    </span>
                @endif

            </div>


            @if ($jobs->isNotEmpty())

                <div class="jobs-grid">

                    @foreach ($jobs as $job)

                        @php

                            // COMPANY
                            $companyName =
                                $job->employer->company_name
                                ?? $job->employer->name
                                ?? 'Company';

                            // LOCATION
                            $location = collect([
                                $job->city,
                                $job->district,
                                $job->state,
                                $job->country
                            ])
                            ->filter()
                            ->implode(', ');

                            $location = $location ?: 'Location not specified';

                            // SKILLS (array, JSON string, or comma separated string)
                            $skills = $job->skills;

                            if (is_string($skills)) {

                                $decodedSkills = json_decode($skills, true);

                                if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSkills)) {
                                    $skills = $decodedSkills;
                                } else {
                                    $skills = array_filter(array_map('trim', explode(',', $skills)));
                                }
                            }

                            if (!is_array($skills)) {
                                $skills = $skills ? [$skills] : [];
                            }

                            $skills = array_filter(
                                $skills,
                                function ($skill) {
                                    return $skill !== null && $skill !== '';
                                }
                            );

                            $skills = array_values(array_map(
                                function ($skill) {
                                    return is_array($skill) ? implode(', ', $skill) : (string) $skill;
                                },
                                $skills
                            ));

                            // EMPLOYMENT TYPE
                            $employmentType =
                                $job->employment_type
                                ? ucfirst(str_replace('-', ' ', $job->employment_type))
                                : null;

                            // APPLIED?
                            $hasApplied = in_array($job->id, $appliedJobIds ?? []);

                            // SAVED?
                            $isSaved = in_array($job->id, $savedJobIds ?? []);

                            // SAVE ENDPOINT (POST) -> JobController@toggleSave
                            $saveUrl = route('student.jobs.save', $job->id);

                        @endphp


                        {{-- =============================================
                             JOB CARD
                        ============================================== --}}
                        <article class="jobs-card" id="student-job-card-{{ $job->id }}">

                            <div class="jobs-card-top">

                                <div class="jobs-avatar">
                                    {{ strtoupper(substr($companyName, 0, 1)) }}
                                </div>

                                <div class="jobs-card-company">
                                    <strong>{{ $companyName }}</strong>
                                    <span>{{ $location }}</span>
                                </div>

                                <span class="jobs-card-time">
                                    {{ $job->created_at?->diffForHumans() }}
                                </span>

                            </div>


                            <div class="jobs-card-badges">

                                @if ($employmentType)
                                    <span class="jobs-badge type">{{ $employmentType }}</span>
                                @endif

                                @if ($job->work_mode)
                                    <span class="jobs-badge mode">
                                        <i class="bi bi-laptop"></i>
                                        {{ ucfirst($job->work_mode) }}
                                    </span>
                                @endif

                                {{-- Applied badge (filled by JS after applying) --}}
                                <span id="applied-badge-{{ $job->id }}">
                                    @if ($hasApplied)
                                        <span class="jobs-badge applied">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Applied
                                        </span>
                                    @endif
                                </span>

                            </div>


                            <h3 class="jobs-card-title">{{ $job->title }}</h3>


                            <div class="jobs-meta">

                                @if ($job->experience)
                                    <div><i class="bi bi-person-workspace"></i>{{ $job->experience }}</div>
                                @endif

                                @if ($job->salary)
                                    <div class="is-salary">
                                        <i class="bi bi-cash-stack"></i>{{ $job->salary }}
                                    </div>
                                @else
                                    <div><i class="bi bi-dash-circle"></i>Salary not disclosed</div>
                                @endif

                            </div>


                            @if (count($skills))
                                <div class="jobs-skill-row">
                                    @foreach (array_slice($skills, 0, 3) as $skill)
                                        <span class="jobs-skill">{{ $skill }}</span>
                                    @endforeach

                                    @if (count($skills) > 3)
                                        <span class="jobs-skill">+{{ count($skills) - 3 }}</span>
                                    @endif
                                </div>
                            @endif


                            <div class="jobs-card-actions">

                                <button
                                    type="button"
                                    class="jobs-view-btn {{ $hasApplied ? 'is-green' : '' }}"
                                    id="view-btn-{{ $job->id }}"
                                    onclick="openStudentJobModal('student-job-{{ $job->id }}')"
                                >
                                    <span id="view-btn-text-{{ $job->id }}">
                                        {{ $hasApplied ? 'View Application' : 'View Details' }}
                                    </span>

                                    <i class="bi bi-chevron-right"></i>
                                </button>

                                {{-- SAVE / UNSAVE (AJAX) --}}
                                <button
                                    type="button"
                                    class="jobs-save-btn {{ $isSaved ? 'is-saved' : '' }}"
                                    id="card-save-btn-{{ $job->id }}"
                                    data-job-id="{{ $job->id }}"
                                    data-save-url="{{ $saveUrl }}"
                                    data-saved="{{ $isSaved ? '1' : '0' }}"
                                    onclick="toggleStudentJobSave({{ $job->id }}, this)"
                                    title="{{ $isSaved ? 'Remove from saved' : 'Save job' }}"
                                    aria-label="{{ $isSaved ? 'Remove from saved jobs' : 'Save job' }}"
                                    aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
                                >
                                    <i class="bi {{ $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                                </button>

                            </div>

                        </article>


                        {{-- =============================================
                             JOB MODAL
                        ============================================== --}}
                        <div class="job-modal" id="student-job-{{ $job->id }}">

                            <div class="job-modal-box">

                                {{-- CLOSE --}}
                                <button
                                    type="button"
                                    class="job-modal-close"
                                    onclick="closeStudentJobModal('student-job-{{ $job->id }}')"
                                    aria-label="Close"
                                >
                                    <i class="bi bi-x-lg"></i>
                                </button>


                                {{-- HEADER --}}
                                <div class="job-modal-header">

                                    <div class="job-modal-avatar">
                                        {{ strtoupper(substr($companyName, 0, 1)) }}
                                    </div>

                                    <div>
                                        <h2>{{ $job->title }}</h2>
                                        <p>
                                            {{ $companyName }}
                                            <span style="margin:0 5px;">&middot;</span>
                                            {{ $location }}
                                        </p>
                                    </div>

                                </div>


                                {{-- APPLICATION STATUS --}}
                                <div style="margin-top:18px;" id="modal-status-{{ $job->id }}">
                                    @if ($hasApplied)
                                        <span class="job-modal-status">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Application Submitted
                                        </span>
                                    @endif
                                </div>


                                {{-- INFORMATION --}}
                                <div class="job-modal-info-grid">

                                    @if ($employmentType)
                                        <div class="job-info-box">
                                            <span>Employment Type</span>
                                            <strong>{{ $employmentType }}</strong>
                                        </div>
                                    @endif

                                    @if ($job->work_mode)
                                        <div class="job-info-box">
                                            <span>Work Mode</span>
                                            <strong>{{ ucfirst($job->work_mode) }}</strong>
                                        </div>
                                    @endif

                                    @if ($job->experience)
                                        <div class="job-info-box">
                                            <span>Experience</span>
                                            <strong>{{ $job->experience }}</strong>
                                        </div>
                                    @endif

                                    @if ($job->salary)
                                        <div class="job-info-box">
                                            <span>Salary</span>
                                            <strong style="color:#16A34A;">{{ $job->salary }}</strong>
                                        </div>
                                    @endif

                                    @if ($job->qualification)
                                        <div class="job-info-box full">
                                            <span>Qualification</span>
                                            <strong>{{ $job->qualification }}</strong>
                                        </div>
                                    @endif

                                    <div class="job-info-box">
                                        <span>Location</span>
                                        <strong>{{ $location }}</strong>
                                    </div>

                                    <div class="job-info-box">
                                        <span>Company</span>
                                        <strong>{{ $companyName }}</strong>
                                    </div>

                                </div>


                                {{-- SKILLS --}}
                                @if (count($skills))
                                    <div class="job-modal-section">
                                        <h4>Skills Required</h4>

                                        <div class="job-modal-skills">
                                            @foreach ($skills as $skill)
                                                <span>{{ $skill }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif


                                {{-- DESCRIPTION --}}
                                @if ($job->description)
                                    <div class="job-modal-section">
                                        <h4>Job Description</h4>
                                        <p>{{ $job->description }}</p>
                                    </div>
                                @endif


                                {{-- FOOTER --}}
                                <div class="job-modal-footer">

                                    <span class="job-modal-posted">
                                        Posted {{ $job->created_at?->diffForHumans() }}
                                    </span>

                                    <div class="job-modal-actions">

                                        {{-- CLOSE --}}
                                        <button
                                            type="button"
                                            class="job-modal-btn secondary"
                                            onclick="closeStudentJobModal('student-job-{{ $job->id }}')"
                                        >
                                            Close
                                        </button>

                                        {{-- SAVE / UNSAVE (AJAX) --}}
                                        <button
                                            type="button"
                                            class="job-modal-btn secondary save-btn {{ $isSaved ? 'is-saved' : '' }}"
                                            id="modal-save-btn-{{ $job->id }}"
                                            data-job-id="{{ $job->id }}"
                                            data-save-url="{{ $saveUrl }}"
                                            data-saved="{{ $isSaved ? '1' : '0' }}"
                                            onclick="toggleStudentJobSave({{ $job->id }}, this)"
                                        >
                                            <i class="bi {{ $isSaved ? 'bi-bookmark-fill' : 'bi-bookmark' }}"></i>
                                            <span class="modal-save-btn-text">{{ $isSaved ? 'Saved' : 'Save Job' }}</span>
                                        </button>

                                        {{-- APPLY (AJAX) --}}
                                        <button
                                            type="button"
                                            class="job-modal-btn {{ $hasApplied ? 'applied' : '' }}"
                                            id="modal-apply-btn-{{ $job->id }}"
                                            data-job-id="{{ $job->id }}"
                                            data-apply-url="{{ route('student.jobs.apply', $job->id) }}"
                                            onclick="applyToStudentJob({{ $job->id }}, this)"
                                            {{ $hasApplied ? 'disabled' : '' }}
                                        >
                                            <i class="bi {{ $hasApplied ? 'bi-check-circle-fill' : 'bi-send' }}"></i>

                                            <span class="modal-apply-btn-text">
                                                {{ $hasApplied ? 'Applied' : 'Apply Now' }}
                                            </span>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="jobs-empty">

                    <div class="jobs-empty-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <h5>No jobs found</h5>

                    <p>We couldn't find any jobs matching your search criteria.</p>

                    <a href="{{ route('student.jobs.index') }}" class="jobs-view-btn">
                        <i class="bi bi-grid"></i>
                        View All Jobs
                    </a>

                </div>

            @endif


            {{-- PAGINATION --}}
            @if ($jobs->hasPages())
                {{ $jobs->onEachSide(1)->appends(request()->query())->links('vendor.pagination.tl') }}
            @endif

        </main>

    </div>

</div>


{{-- =============================================================
     JAVASCRIPT
============================================================= --}}
<script>

    // OPEN MODAL
    function openStudentJobModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // CLOSE MODAL
    function closeStudentJobModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // CLICK OUTSIDE MODAL
    document.querySelectorAll('.job-modal').forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                modal.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    });

    // ESC KEY
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.job-modal.active').forEach(function (modal) {
                modal.classList.remove('active');
            });
            document.body.style.overflow = '';
        }
    });


    /*
     * ================================================
     * TOAST
     * ================================================
     */
    let jobsToastTimer = null;

    function showJobsToast(message, isError) {

        const toast = document.getElementById('jobs-toast');
        const text  = document.getElementById('jobs-toast-text');
        const icon  = document.getElementById('jobs-toast-icon');

        if (!toast || !text) return;

        text.textContent = message;
        toast.classList.toggle('error', !!isError);

        if (icon) {
            icon.className = isError
                ? 'bi bi-exclamation-circle-fill'
                : 'bi bi-bookmark-check-fill';
        }

        toast.classList.add('show');

        clearTimeout(jobsToastTimer);
        jobsToastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2400);
    }


    /*
     * ================================================
     * SAVE / UNSAVE JOB (AJAX)
     * ================================================
     * POSTs to data-save-url (JobController@toggleSave).
     * The server replies { saved: true|false, message }.
     * Both the card button and the modal button for the
     * same job are kept in sync, and the sidebar
     * "Saved Jobs" counter is updated live.
     */
    function toggleStudentJobSave(jobId, btn) {

        if (!btn || btn.classList.contains('is-loading')) return;

        const csrfHolder = document.getElementById('csrf-holder');
        const csrfToken  = csrfHolder ? csrfHolder.dataset.token : '';
        const saveUrl    = btn.dataset.saveUrl;

        btn.classList.add('is-loading');

        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        })
        .then(function (result) {

            btn.classList.remove('is-loading');

            if (!result.ok) {
                showJobsToast(
                    (result.data && result.data.message)
                        ? result.data.message
                        : 'Something went wrong. Please try again.',
                    true
                );
                return;
            }

            const saved = !!result.data.saved;

            setStudentJobSavedState(jobId, saved);
            updateSavedCountBadge(saved ? 1 : -1);

            showJobsToast(
                result.data.message || (saved ? 'Job saved.' : 'Job removed from saved list.'),
                false
            );
        })
        .catch(function () {
            btn.classList.remove('is-loading');
            showJobsToast('Network error. Please try again.', true);
        });
    }


    // Sync card + modal save buttons for one job
    function setStudentJobSavedState(jobId, saved) {

        // 1. Card icon button
        const cardBtn = document.getElementById('card-save-btn-' + jobId);

        if (cardBtn) {
            cardBtn.classList.toggle('is-saved', saved);
            cardBtn.dataset.saved = saved ? '1' : '0';
            cardBtn.title = saved ? 'Remove from saved' : 'Save job';
            cardBtn.setAttribute('aria-label', saved ? 'Remove from saved jobs' : 'Save job');
            cardBtn.setAttribute('aria-pressed', saved ? 'true' : 'false');

            const cardIcon = cardBtn.querySelector('i');
            if (cardIcon) {
                cardIcon.classList.remove('bi-bookmark', 'bi-bookmark-fill');
                cardIcon.classList.add(saved ? 'bi-bookmark-fill' : 'bi-bookmark');
            }
        }

        // 2. Modal button
        const modalBtn = document.getElementById('modal-save-btn-' + jobId);

        if (modalBtn) {
            modalBtn.classList.toggle('is-saved', saved);
            modalBtn.dataset.saved = saved ? '1' : '0';

            const modalIcon = modalBtn.querySelector('i');
            if (modalIcon) {
                modalIcon.classList.remove('bi-bookmark', 'bi-bookmark-fill');
                modalIcon.classList.add(saved ? 'bi-bookmark-fill' : 'bi-bookmark');
            }

            const modalText = modalBtn.querySelector('.modal-save-btn-text');
            if (modalText) modalText.textContent = saved ? 'Saved' : 'Save Job';
        }
    }


    // Live update of the sidebar "Saved Jobs" counter
    function updateSavedCountBadge(delta) {

        const badge = document.getElementById('saved-count-badge');
        if (!badge) return;

        const current = parseInt(badge.dataset.count || '0', 10) || 0;
        const next = Math.max(0, current + delta);

        badge.dataset.count = String(next);
        badge.textContent = next;
        badge.style.display = next > 0 ? '' : 'none';
    }


    /*
     * ================================================
     * APPLY TO JOB (AJAX)
     * ================================================
     * POSTs to the URL in data-apply-url on the modal's
     * apply button. On success it marks the button as
     * "Applied", adds the badge on the card, and changes
     * the card button to "View Application".
     */
    function applyToStudentJob(jobId, btn) {

        if (!btn || btn.disabled) return;

        const csrfHolder = document.getElementById('csrf-holder');
        const csrfToken = csrfHolder ? csrfHolder.dataset.token : '';
        const applyUrl = btn.dataset.applyUrl;
        const textEl = btn.querySelector('.modal-apply-btn-text');
        const originalText = textEl ? textEl.textContent : 'Apply Now';

        btn.disabled = true;
        btn.classList.add('loading');

        if (textEl) textEl.textContent = 'Applying...';

        fetch(applyUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(function (res) {
            return res.json().then(function (data) {
                return { ok: res.ok, data: data };
            });
        })
        .then(function (result) {

            btn.classList.remove('loading');

            if (!result.ok) {

                // Restore button so the student can try again
                btn.disabled = false;
                if (textEl) textEl.textContent = originalText;

                alert(
                    (result.data && result.data.message)
                        ? result.data.message
                        : 'Something went wrong. Please try again.'
                );

                return;
            }

            markStudentJobApplied(jobId);
        })
        .catch(function () {

            btn.disabled = false;
            btn.classList.remove('loading');

            if (textEl) textEl.textContent = originalText;

            alert('Network error. Please try again.');
        });
    }


    function markStudentJobApplied(jobId) {

        // 1. Modal apply button
        const modalBtn = document.getElementById('modal-apply-btn-' + jobId);

        if (modalBtn) {

            modalBtn.disabled = true;
            modalBtn.classList.add('applied');
            modalBtn.classList.remove('loading');

            const icon = modalBtn.querySelector('i');
            if (icon) {
                icon.classList.remove('bi-send');
                icon.classList.add('bi-check-circle-fill');
            }

            const textEl = modalBtn.querySelector('.modal-apply-btn-text');
            if (textEl) textEl.textContent = 'Applied';
        }

        // 2. Status pill inside the modal
        const modalStatus = document.getElementById('modal-status-' + jobId);

        if (modalStatus && !modalStatus.querySelector('.job-modal-status')) {
            modalStatus.innerHTML =
                '<span class="job-modal-status">' +
                '<i class="bi bi-check-circle-fill"></i> Application Submitted' +
                '</span>';
        }

        // 3. "Applied" badge on the card
        const badgeSlot = document.getElementById('applied-badge-' + jobId);

        if (badgeSlot && !badgeSlot.querySelector('.jobs-badge')) {
            badgeSlot.innerHTML =
                '<span class="jobs-badge applied">' +
                '<i class="bi bi-check-circle-fill"></i> Applied' +
                '</span>';
        }

        // 4. Card button -> "View Application"
        const viewBtn = document.getElementById('view-btn-' + jobId);
        const viewText = document.getElementById('view-btn-text-' + jobId);

        if (viewBtn) viewBtn.classList.add('is-green');
        if (viewText) viewText.textContent = 'View Application';
    }

</script>

@endsection