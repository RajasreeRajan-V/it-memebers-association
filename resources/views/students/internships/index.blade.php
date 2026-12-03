@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', 'Internship Opportunities')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT INTERNSHIPS
    ========================================================== */

    :root {
        --training-primary: #3376F2;
        --training-primary-dark: #245ED1;
        --training-purple: #7C4DFF;
        --training-green: #16A34A;
        --training-amber: #B77908;
        --training-red: #DC2626;
        --training-bg: #F6F8FC;
        --training-text: #172033;
        --training-muted: #667085;
        --training-border: #E5EAF2;
        --training-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    .training-page,
    .training-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .training-page {
        background: var(--training-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    /* =========================================================
       FLASH
    ========================================================== */

    .training-flash {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
    }

    .training-flash.success { background: #ECFDF5; color: #047857; border: 1px solid #D1FAE5; }
    .training-flash.error   { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }

    /* =========================================================
       HERO
    ========================================================== */

    .training-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--training-shadow);
    }

    .training-hero::after {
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

    .hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .training-hero-content { min-width: 0; }

    .training-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--training-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .training-hero-title {
        margin: 0 0 14px;
        color: var(--training-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .training-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--training-primary), var(--training-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .training-hero-description {
        max-width: 460px;
        margin: 0 0 22px;
        color: var(--training-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* ---------- hero search ---------- */

    .training-hero-search {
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

    .training-search-field {
        display: flex;
        flex: 1;
        align-items: center;
        gap: 8px;
        min-width: 0;
        padding: 0 10px;
    }

    .training-search-field i {
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 15px;
    }

    .training-search-field input {
        width: 100%;
        min-width: 0;
        padding: 11px 0;
        border: 0;
        border-radius: 0;
        outline: none;
        background: transparent;
        color: var(--training-text);
        font-family: inherit;
        font-size: 13px;
        -webkit-appearance: none;
        appearance: none;
    }

    .training-search-field input::placeholder { color: #98A2B3; }

    .training-search-divider {
        width: 1px;
        margin: 8px 0;
        background: #E7EBF1;
    }

    .training-hero-search button {
        flex-shrink: 0;
        padding: 0 20px;
        border: 0;
        border-radius: 9px;
        background: var(--training-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s ease;
    }

    .training-hero-search button:hover { background: var(--training-primary-dark); }

    .training-popular {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }

    .training-popular::-webkit-scrollbar { display: none; }

    .training-popular > span {
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 12px;
        font-weight: 600;
    }

    .training-popular a {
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

    .training-popular a:hover {
        border-color: var(--training-primary);
        color: var(--training-primary);
    }

    /* ---------- hero image (centered, no border) ---------- */

    .training-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
    }

    .training-hero-photo {
        position: relative;
        z-index: 2;
        display: block;
        height: 220px;
        width: auto;
        max-width: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        object-fit: cover;
    }

    /* ---------- hero features ---------- */

    .training-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .training-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .training-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        font-size: 19px;
    }

    .training-feature-icon.blue   { background: #DDE9FF; color: var(--training-primary); }
    .training-feature-icon.purple { background: #E9E1FF; color: var(--training-purple); }
    .training-feature-icon.green  { background: #D9F5E5; color: var(--training-green); }

    .training-feature-title {
        margin-bottom: 2px;
        color: var(--training-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .training-feature-text {
        color: var(--training-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       STATS
    ========================================================== */

    .training-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .training-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--training-shadow);
    }

    .training-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF1FF;
        color: var(--training-primary);
        font-size: 20px;
    }

    .training-stat-icon.purple { background: #EEE8FF; color: var(--training-purple); }
    .training-stat-icon.green  { background: #DDF5E6; color: var(--training-green); }

    .training-stat-value {
        margin-bottom: 3px;
        color: var(--training-text);
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .training-stat-label {
        color: var(--training-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .training-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
        scroll-margin-top: 80px;
    }

    /* =========================================================
       SIDEBAR
    ========================================================== */

    .training-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .training-filter {
        padding: 20px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--training-shadow);
    }

    .training-filter-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 16px;
        border-bottom: 1px solid #EEF2F7;
    }

    .training-filter-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: var(--training-text);
        font-size: 15px;
        font-weight: 700;
    }

    .training-filter-title i { color: var(--training-primary); font-size: 15px; }

    .training-clear {
        color: var(--training-primary);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
    }

    .training-clear:hover { text-decoration: underline; }

    .training-filter-section {
        padding: 16px 0;
        border-bottom: 1px solid #EEF2F7;
    }

    .training-filter-section:last-of-type {
        border-bottom: none;
        padding-bottom: 4px;
    }

    .training-filter-label {
        display: block;
        margin-bottom: 10px;
        color: var(--training-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .training-input-wrap { position: relative; }

    .training-input-wrap > i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #98A2B3;
        font-size: 14px;
        pointer-events: none;
    }

    .training-filter-input {
        display: block;
        width: 100%;
        height: 42px;
        margin: 0;
        padding: 0 12px 0 36px;
        border: 1px solid #DDE3EC;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: var(--training-text);
        font-family: inherit;
        font-size: 13px;
        transition: .2s ease;
        -webkit-appearance: none;
        appearance: none;
    }

    .training-filter-input::placeholder { color: #98A2B3; }

    .training-filter-input:focus {
        border-color: var(--training-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
    }

    .training-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        margin-top: 10px;
        border: 0;
        border-radius: 10px;
        background: var(--training-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .training-apply-button:hover {
        background: var(--training-primary-dark);
        transform: translateY(-1px);
    }

    /* ---------- quick links ---------- */

    .training-quick {
        padding: 10px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--training-shadow);
    }

    .training-quick-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px;
        border-radius: 10px;
        text-decoration: none;
        transition: .15s ease;
    }

    .training-quick-link:hover { background: #F6F8FC; }

    .training-quick-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 15px;
    }

    .training-quick-icon.blue  { background: #EAF1FF; color: var(--training-primary); }
    .training-quick-icon.green { background: #DDF5E6; color: var(--training-green); }

    .training-quick-title {
        display: block;
        color: var(--training-text);
        font-size: 12.5px;
        font-weight: 600;
    }

    .training-quick-text {
        display: block;
        margin-top: 2px;
        color: #98A2B3;
        font-size: 11px;
    }

    /* ---------- tips box ---------- */

    .training-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .training-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .training-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--training-purple);
        font-size: 15px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .training-tips-title {
        margin: 0;
        color: var(--training-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .training-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .training-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--training-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .training-tips-list li i {
        flex-shrink: 0;
        margin-top: 2px;
        color: var(--training-green);
        font-size: 13px;
    }

    .training-tips-list strong { color: var(--training-text); font-weight: 600; }

    /* =========================================================
       SECTION HEADER
    ========================================================== */

    .training-main { min-width: 0; }

    .training-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin: 0 0 16px;
    }

    .training-section-title {
        margin: 0;
        color: var(--training-text);
        font-size: 19px;
        font-weight: 700;
    }

    .training-section-subtitle {
        margin-top: 3px;
        color: var(--training-muted);
        font-size: 12.5px;
    }

    .training-showing {
        color: var(--training-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    /* =========================================================
       INTERNSHIP CARDS
    ========================================================== */

    .training-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .training-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 16px;
        overflow: hidden;                 /* FIX: safety net so nothing spills outside the card */
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .03);
        transition: .2s ease;
    }

    .training-card:hover {
        transform: translateY(-3px);
        border-color: #D5E1FA;
        box-shadow: 0 12px 30px rgba(31, 65, 114, .09);
    }

    .training-card-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .training-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #EAF1FF, #F3EEFF);
        color: var(--training-primary);
        font-size: 18px;
        font-weight: 800;
    }

    .training-card-company {
        min-width: 0;
        color: var(--training-muted);
        font-size: 12px;
        line-height: 1.4;
    }

    .training-card-company strong {
        display: block;
        overflow: hidden;
        color: var(--training-text);
        font-size: 12.5px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .training-card-time {
        margin-left: auto;
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 10.5px;
        white-space: nowrap;
    }

    .training-card-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    .training-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .training-badge.type      { background: #E4EEFF; color: #2F6BE0; }
    .training-badge.applied   { background: #ECFDF5; color: #047857; }
    .training-badge.selected  { background: #E4EEFF; color: #2F6BE0; }
    .training-badge.rejected  { background: #FEF2F2; color: #B91C1C; }
    .training-badge.completed { background: #EEE8FF; color: #6D3FE0; }

    .training-card-title {
        display: -webkit-box;
        margin: 0 0 10px;
        overflow: hidden;
        color: var(--training-text);
        font-size: 14.5px;
        line-height: 1.4;
        font-weight: 700;
        word-break: break-word;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .training-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 12px;
        min-width: 0;
        color: #7A8394;
        font-size: 12px;
    }

    .training-meta div {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;                     /* FIX: lets the row shrink to the card width */
    }

    .training-meta i {
        flex-shrink: 0;
        color: var(--training-primary);
        font-size: 13px;
    }

    /* FIX: long values (no spaces) are cut with "..." instead of overflowing */
    .training-meta .meta-text {
        min-width: 0;
        flex: 1;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .training-meta .is-stipend { color: var(--training-green); font-weight: 700; }
    .training-meta .is-stipend i { color: var(--training-green); }
    .training-meta .is-full { color: var(--training-red); font-weight: 600; }
    .training-meta .is-full i { color: var(--training-red); }
    .training-meta .is-open { color: var(--training-green); font-weight: 600; }
    .training-meta .is-open i { color: var(--training-green); }

    .training-seat-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 12px;
        padding: 9px 11px;
        border: 1px solid #FED7AA;
        border-radius: 9px;
        background: #FFF7ED;
        color: #9A3412;
        font-size: 11px;
        line-height: 1.5;
    }

    .training-seat-note i { flex-shrink: 0; margin-top: 1px; }

    .training-card-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: auto;
        padding-top: 4px;
    }

    .training-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        height: 38px;
        border: 0;
        border-radius: 8px;
        background: var(--training-primary);
        color: #fff !important;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .training-view-btn:hover { background: var(--training-primary-dark); }

    .training-view-btn.is-purple { background: var(--training-purple); }
    .training-view-btn.is-purple:hover { background: #6639E8; }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .training-empty {
        padding: 45px 20px;
        border: 1px solid var(--training-border);
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .training-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--training-primary);
        font-size: 25px;
    }

    .training-empty h5 {
        margin-bottom: 7px;
        color: var(--training-text);
        font-size: 17px;
        font-weight: 700;
    }

    .training-empty p {
        margin: 0 0 16px;
        color: var(--training-muted);
        font-size: 13px;
    }

    .training-empty .training-view-btn {
        display: inline-flex;
        width: auto;
        padding: 0 20px;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .training-pagination {
        display: flex;
        justify-content: center;
        margin-top: 26px;
        overflow-x: auto;
    }

    .training-pagination nav { max-width: 100%; }

    .training-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .training-pagination .page-link {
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
        color: var(--training-text);
        font-size: 13px;
        box-shadow: none;
    }

    .training-pagination .page-item.active .page-link {
        background: var(--training-primary);
        border-color: var(--training-primary) !important;
        color: #fff;
    }

    .training-pagination .page-item.disabled .page-link {
        color: #B5BDCB;
        background: #fff;
    }

    /* =========================================================
       MODAL
    ========================================================== */

    .internship-modal {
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

    .internship-modal.active { display: flex; }

    .intern-modal-box {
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

    .intern-modal-close {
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

    .intern-modal-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-right: 45px;
    }

    .intern-modal-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #EAF1FF, #F3EEFF);
        color: var(--training-primary);
        font-size: 21px;
        font-weight: 800;
    }

    .intern-modal-header > div:last-child { min-width: 0; }

    .intern-modal-header h2 {
        margin: 0;
        color: var(--training-text);
        font-size: 20px;
        line-height: 1.3;
        font-weight: 700;
        word-break: break-word;
    }

    .intern-modal-header p {
        margin: 5px 0 0;
        color: var(--training-muted);
        font-size: 12px;
    }

    .intern-modal-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 22px;
    }

    .intern-info-box {
        min-width: 0;
        padding: 13px;
        border: 1px solid #EEF1F5;
        border-radius: 11px;
        background: #F7F9FC;
    }

    .intern-info-box.full { grid-column: 1 / -1; }

    .intern-info-box span {
        display: block;
        margin-bottom: 5px;
        color: #98A2B3;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .intern-info-box strong {
        display: block;
        color: #334155;
        font-size: 12.5px;
        line-height: 1.5;
        word-break: break-word;
        overflow-wrap: anywhere;
    }

    .intern-modal-section { margin-top: 21px; }

    .intern-modal-section h4 {
        margin: 0 0 10px;
        color: var(--training-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .intern-modal-section > p {
        margin: 0;
        color: var(--training-muted);
        font-size: 12.5px;
        line-height: 1.75;
        white-space: pre-line;
        word-break: break-word;
    }

    .intern-cover-textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #E6EAF0;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: var(--training-text);
        font-family: inherit;
        font-size: 12.5px;
        resize: vertical;
        -webkit-appearance: none;
        appearance: none;
    }

    .intern-cover-textarea:focus {
        border-color: var(--training-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
    }

    .intern-modal-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
    }

    .intern-modal-status.applied   { background: #ECFDF5; color: #047857; }
    .intern-modal-status.selected  { background: #E4EEFF; color: #2F6BE0; }
    .intern-modal-status.rejected  { background: #FEF2F2; color: #B91C1C; }
    .intern-modal-status.completed { background: #EEE8FF; color: #6D3FE0; }

    .intern-modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 23px;
        padding-top: 16px;
        border-top: 1px solid #EEF1F5;
    }

    .intern-modal-posted { color: #98A2B3; font-size: 11px; }

    .intern-modal-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .intern-modal-actions form { margin: 0; }

    .intern-modal-close-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border: 0;
        border-radius: 9px;
        background: var(--training-primary);
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .intern-modal-close-btn:hover {
        background: var(--training-primary-dark);
        color: #fff;
    }

    .intern-modal-close-btn.secondary {
        border: 1px solid #DDE3EC;
        background: #fff;
        color: #64748B;
    }

    .intern-modal-close-btn.is-purple { background: var(--training-purple); }

    .intern-modal-applied-pill,
    .intern-modal-completed-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
    }

    .intern-modal-applied-pill { background: #ECFDF5; color: #047857; }
    .intern-modal-applied-pill.seats-full { background: #FEF2F2; color: var(--training-red); }
    .intern-modal-completed-pill { background: #EEE8FF; color: #6D3FE0; }

    .intern-modal-full-message {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 18px;
        padding: 14px;
        border: 1px solid #FED7AA;
        border-radius: 12px;
        background: #FFF7ED;
        color: #9A3412;
        font-size: 12px;
        line-height: 1.6;
    }

    .intern-modal-full-message i { flex-shrink: 0; margin-top: 1px; font-size: 16px; }

    .intern-modal-full-message strong {
        display: block;
        margin-bottom: 2px;
        color: #7C2D12;
    }

    .intern-modal-highlight {
        padding: 14px;
        border: 1px solid #E9E1FF;
        border-radius: 12px;
        background: #F5F3FF;
    }

    .intern-modal-highlight h4 { color: #6639E8; }
    .intern-modal-highlight > p { margin-bottom: 12px; }
    .intern-modal-highlight .intern-modal-close-btn { background: var(--training-purple); }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .training-hero { padding: 34px 28px; }

        .hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .training-hero-description,
        .training-hero-search { margin-left: auto; margin-right: auto; }

        .training-popular { justify-content: center; }

        .training-hero-visual { order: 3; margin-top: 6px; }

        .training-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .training-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .training-body { grid-template-columns: 1fr; }

        .training-sidebar { position: static; }

        .training-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {

        .training-page input:not([type="radio"]):not([type="checkbox"]),
        .training-page select,
        .training-page textarea,
        .training-filter-input,
        .training-search-field input,
        .intern-cover-textarea {
            font-size: 16px !important;
        }

        .training-page { padding: 16px 12px 32px; }

        .training-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .training-hero-title { font-size: 27px; }

        .training-hero-description { font-size: 14px; }

        .training-hero-photo { height: 240px; }

        .training-stats { grid-template-columns: 1fr; gap: 12px; }

        .training-body { gap: 18px; }

        .training-grid { gap: 16px; }

        .training-filter { padding: 16px; }

        .training-filter-input { height: 44px; }

        .training-apply-button { height: 46px; }

        .training-apply-button:hover,
        .training-card:hover { transform: none; }

        .training-view-btn { height: 44px; }
    }

    @media (max-width: 600px) {

        .training-hero-search {
            flex-direction: column;
            gap: 2px;
        }

        .training-search-divider { display: none; }

        .training-search-field { border-bottom: 1px solid #F0F2F6; }

        .training-hero-search button { height: 46px; margin-top: 4px; }

        .training-features { grid-template-columns: 1fr; gap: 10px; }

        .training-feature { padding: 14px 16px; }

        .training-hero-visual { display: none; }

        .training-section-title { font-size: 18px; }

        .training-grid { grid-template-columns: 1fr; }

        /* modal */
        .internship-modal {
            padding: 12px;
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        }

        .intern-modal-box {
            max-height: 92vh;
            max-height: 92dvh;
            padding: 21px 17px;
            border-radius: 16px;
        }

        .intern-modal-close { width: 40px; height: 40px; top: 12px; right: 12px; }

        .intern-modal-header { gap: 11px; }

        .intern-modal-avatar { width: 46px; height: 46px; font-size: 17px; }

        .intern-modal-header h2 { font-size: 17px; }

        .intern-modal-info-grid { grid-template-columns: 1fr; }

        .intern-info-box.full { grid-column: auto; }

        .intern-modal-footer { align-items: stretch; flex-direction: column; }

        .intern-modal-actions {
            width: 100%;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .intern-modal-actions form { width: 100%; }

        .intern-modal-close-btn,
        .intern-modal-applied-pill,
        .intern-modal-completed-pill {
            width: 100%;
            justify-content: center;
            min-height: 44px;
            font-size: 13px;
        }
    }

    @media (max-width: 480px) {

        .training-hero { padding: 24px 18px; }

        .training-hero-title { font-size: 24px; }

        .training-hero-description { font-size: 13px; margin-bottom: 20px; }
    }

    @media (max-width: 360px) {

        .training-page { padding: 14px 8px 28px; }
    }
</style>


<div class="training-page">

    {{-- =====================================================
         FLASH MESSAGES
    ====================================================== --}}
    @if(session('success'))
        <div class="training-flash success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="training-flash error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="training-hero">

        <div class="hero-grid">

            {{-- CONTENT --}}
            <div class="training-hero-content">

                <div class="training-label">
                    <i class="bi bi-mortarboard-fill"></i>
                    {{ number_format($internships->total()) }}+ Internship Opportunities
                </div>

                <h1 class="training-hero-title">
                    Start Your Career With
                    <span>Real-World Experience</span>
                </h1>

                <p class="training-hero-description">
                    Discover internship opportunities from companies looking for
                    talented students. Build your skills, gain experience and take
                    the first step toward your career.
                </p>

                {{-- SEARCH --}}
                <form
                    method="GET"
                    action="{{ route('student.internships.index') }}"
                    class="training-hero-search"
                >

                    <div class="training-search-field">
                        <i class="bi bi-search"></i>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Title or keywords..."
                            autocomplete="off"
                            enterkeyhint="search"
                        >
                    </div>

                    <div class="training-search-divider"></div>

                    <div class="training-search-field">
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


            </div>


            {{-- HERO IMAGE --}}
            <div class="training-hero-visual">
                <img
                    src="{{ asset('assets/img/ere.webp') }}"
                    alt="Internship opportunities"
                    class="training-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="training-features">

                <div class="training-feature">
                    <div class="training-feature-icon blue">
                        <i class="bi bi-search"></i>
                    </div>
                    <div>
                        <div class="training-feature-title">Find the Right Internship</div>
                        <div class="training-feature-text">Match your skills and interests</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon purple">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <div class="training-feature-title">Learn From Employers</div>
                        <div class="training-feature-text">Gain practical experience from real teams</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon green">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div>
                        <div class="training-feature-title">Build Your Career</div>
                        <div class="training-feature-text">Develop skills for your future</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="training-stats">

        <div class="training-stat">
            <div class="training-stat-icon">
                <i class="bi bi-mortarboard"></i>
            </div>
            <div>
                <div class="training-stat-value">{{ number_format($internships->total()) }}</div>
                <div class="training-stat-label">Available Internships</div>
            </div>
        </div>

        <div class="training-stat">
            <div class="training-stat-icon purple">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <div class="training-stat-value">{{ $internships->count() }}</div>
                <div class="training-stat-label">Internships Showing</div>
            </div>
        </div>

        <div class="training-stat">
            <div class="training-stat-icon green">
                <i class="bi bi-geo-alt"></i>
            </div>
            <div>
                <div class="training-stat-value">{{ request('city') ? '1' : 'All' }}</div>
                <div class="training-stat-label">Location Search</div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + GRID
    ====================================================== --}}
    <div class="training-body" id="available-internships">

        {{-- ================= SIDEBAR ================= --}}
        <div class="training-sidebar">

            {{-- FILTER --}}
            <aside class="training-filter">

                <div class="training-filter-header">

                    <h3 class="training-filter-title">
                        <i class="bi bi-sliders"></i>
                        Filters
                    </h3>

                    @if(request()->hasAny(['search', 'city']))
                        <a href="{{ route('student.internships.index') }}" class="training-clear">Clear all</a>
                    @endif

                </div>

                <form method="GET" action="{{ route('student.internships.index') }}">

                    {{-- SEARCH --}}
                    <div class="training-filter-section">
                        <label class="training-filter-label">Search Internships</label>

                        <div class="training-input-wrap">
                            <i class="bi bi-search"></i>
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Title or keyword..."
                                class="training-filter-input"
                                autocomplete="off"
                                enterkeyhint="search"
                            >
                        </div>
                    </div>

                    {{-- LOCATION --}}
                    <div class="training-filter-section">
                        <label class="training-filter-label">Location</label>

                        <div class="training-input-wrap">
                            <i class="bi bi-geo-alt"></i>
                            <input
                                type="text"
                                name="city"
                                value="{{ request('city') }}"
                                placeholder="City..."
                                class="training-filter-input"
                                autocomplete="off"
                                enterkeyhint="search"
                            >
                        </div>
                    </div>

                    {{-- APPLY --}}
                    <button type="submit" class="training-apply-button">
                        <i class="bi bi-search"></i>
                        Apply Filters
                    </button>

                </form>

            </aside>


            {{-- QUICK LINKS --}}
            <div class="training-quick">

                <a href="{{ route('student.internships.index') }}" class="training-quick-link">
                    <span class="training-quick-icon blue"><i class="bi bi-grid"></i></span>
                    <span>
                        <span class="training-quick-title">All Internships</span>
                        <span class="training-quick-text">Browse all opportunities</span>
                    </span>
                </a>

                <a href="{{ route('student.internships.applications') }}" class="training-quick-link">
                    <span class="training-quick-icon green"><i class="bi bi-file-earmark-text"></i></span>
                    <span>
                        <span class="training-quick-title">My Applications</span>
                        <span class="training-quick-text">Track what you've applied to</span>
                    </span>
                </a>

                <a href="{{ route('student.internships.my') }}" class="training-quick-link">
                    <span class="training-quick-icon blue"><i class="bi bi-briefcase"></i></span>
                    <span>
                        <span class="training-quick-title">My Internships</span>
                        <span class="training-quick-text">Ongoing and completed</span>
                    </span>
                </a>

                <a href="{{ route('student.internships.certificates') }}" class="training-quick-link">
                    <span class="training-quick-icon green"><i class="bi bi-patch-check-fill"></i></span>
                    <span>
                        <span class="training-quick-title">Certificates</span>
                        <span class="training-quick-text">Download what you've earned</span>
                    </span>
                </a>

            </div>


            {{-- TIPS BOX --}}
            <div class="training-tips">

                <div class="training-tips-header">
                    <span class="training-tips-icon"><i class="bi bi-lightbulb-fill"></i></span>
                    <h4 class="training-tips-title">Quick Tips</h4>
                </div>

                <ul class="training-tips-list">
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Write a short <strong>cover letter</strong> to stand out.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Apply early, <strong>seats</strong> are limited.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Search by role, like <strong>Web Developer</strong> or <strong>Data Analyst</strong>.</span>
                    </li>
                </ul>

            </div>

        </div>


        {{-- ================= INTERNSHIP LIST ================= --}}
        <main class="training-main">

            <div class="training-section-header">

                <div>
                    <h2 class="training-section-title">Available Internships</h2>
                    <div class="training-section-subtitle">
                        Explore internships that can help you gain valuable experience
                    </div>
                </div>

                @if ($internships->total() > 0)
                    <span class="training-showing">
                        Showing {{ $internships->firstItem() }}–{{ $internships->lastItem() }}
                        of {{ $internships->total() }} {{ Str::plural('internship', $internships->total()) }}
                    </span>
                @endif

            </div>


            @if ($internships->isNotEmpty())

                <div class="training-grid">

                    @foreach ($internships as $internship)

                        @php

                            // COMPANY
                            $companyName = $internship->employer?->displayCompanyName('Company') ?? 'Company';

                            // LOCATION
                            $location = collect([
                                $internship->city,
                                $internship->state
                            ])
                            ->filter()
                            ->implode(', ');

                            $location = $location ?: 'Location not specified';

                            // INTERNSHIP TYPE
                            $internshipType =
                                $internship->internship_type
                                ? ucfirst(str_replace('-', ' ', $internship->internship_type))
                                : null;

                            // CURRENT STUDENT APPLICATION
                            $application = $studentApplications[$internship->id] ?? null;
                            $hasApplied = $application !== null;
                            $applicationStatus = $application?->status;

                            // CERTIFICATE
                            $hasCertificate = $application?->certificate !== null;

                            // COMPLETED
                            $isInternshipCompleted =
                                $applicationStatus === \App\Models\InternshipApplication::STATUS_COMPLETED
                                || $hasCertificate;

                            // SEATS (filled_seats is calculated in the controller
                            // using SELECTED + COMPLETED applications)
                            $totalSeats = (int) ($internship->positions ?? 0);
                            $filledSeats = (int) ($internship->filled_seats ?? 0);

                            if ($totalSeats > 0) {
                                $filledSeats = min($filledSeats, $totalSeats);
                            }

                            // FULL
                            $isInternshipFull = $totalSeats > 0 && $filledSeats >= $totalSeats;

                            // AVAILABLE SEATS
                            $availableSeats =
                                $totalSeats > 0
                                ? max(0, $totalSeats - $filledSeats)
                                : null;

                            // APPLICATION STATUS DISPLAY
                            $statusLabel = null;
                            $statusClass = null;
                            $statusIcon = null;

                            if ($isInternshipCompleted) {

                                $statusLabel = 'Completed';
                                $statusClass = 'completed';
                                $statusIcon = 'bi-patch-check-fill';

                            } elseif ($applicationStatus === \App\Models\InternshipApplication::STATUS_APPLIED) {

                                $statusLabel = 'Applied';
                                $statusClass = 'applied';
                                $statusIcon = 'bi-check-circle-fill';

                            } elseif ($applicationStatus === \App\Models\InternshipApplication::STATUS_SELECTED) {

                                $statusLabel = 'Selected';
                                $statusClass = 'selected';
                                $statusIcon = 'bi-person-check-fill';

                            } elseif ($applicationStatus === \App\Models\InternshipApplication::STATUS_REJECTED) {

                                $statusLabel = 'Rejected';
                                $statusClass = 'rejected';
                                $statusIcon = 'bi-x-circle-fill';

                            }

                            $isSelectedOnly =
                                $applicationStatus === \App\Models\InternshipApplication::STATUS_SELECTED
                                && !$isInternshipCompleted;

                        @endphp


                        {{-- =============================================
                             INTERNSHIP CARD
                        ============================================== --}}
                        <article class="training-card">

                            <div class="training-card-top">

                                <div class="training-avatar">
                                    {{ strtoupper(substr($companyName, 0, 1)) }}
                                </div>

                                <div class="training-card-company">
                                    <strong>{{ $companyName }}</strong>
                                    {{ $location }}
                                </div>

                                <span class="training-card-time">
                                    {{ $internship->created_at?->diffForHumans() }}
                                </span>

                            </div>


                            <div class="training-card-badges">

                                @if ($internshipType)
                                    <span class="training-badge type">{{ $internshipType }}</span>
                                @endif

                                @if ($statusLabel)
                                    <span class="training-badge {{ $statusClass }}">
                                        <i class="bi {{ $statusIcon }}"></i>
                                        {{ $statusLabel }}
                                    </span>
                                @endif

                            </div>


                            <h3 class="training-card-title">{{ $internship->title }}</h3>


                            <div class="training-meta">

                                @if ($internship->duration)
                                    <div title="{{ $internship->duration }}">
                                        <i class="bi bi-calendar3"></i>
                                        <span class="meta-text">{{ $internship->duration }}</span>
                                    </div>
                                @endif

                                @if ($internship->stipend)
                                    <div class="is-stipend" title="{{ $internship->stipend }}">
                                        <i class="bi bi-cash-stack"></i>
                                        <span class="meta-text">{{ $internship->stipend }}</span>
                                    </div>
                                @else
                                    <div>
                                        <i class="bi bi-dash-circle"></i>
                                        <span class="meta-text">Stipend not disclosed</span>
                                    </div>
                                @endif

                                @if ($totalSeats > 0)
                                    @if ($isInternshipFull)
                                        <div class="is-full">
                                            <i class="bi bi-people-fill"></i>
                                            <span class="meta-text">{{ $filledSeats }} / {{ $totalSeats }} Seats Filled</span>
                                        </div>
                                    @else
                                        <div class="is-open">
                                            <i class="bi bi-people-fill"></i>
                                            <span class="meta-text">{{ $availableSeats }} {{ Str::plural('seat', $availableSeats) }} still available</span>
                                        </div>
                                    @endif
                                @endif

                            </div>


                            @if ($isInternshipFull)
                                <div class="training-seat-note">
                                    <i class="bi bi-info-circle-fill"></i>
                                    <span>
                                        Maximum capacity of {{ $totalSeats }} {{ Str::plural('seat', $totalSeats) }} reached.
                                        New applications are no longer being accepted.
                                    </span>
                                </div>
                            @endif


                            <div class="training-card-actions">

                                {{-- SELECTED STUDENT --}}
                                @if ($isSelectedOnly)
                                    <a
                                        href="{{ route('student.internships.modules.index', ['internship' => $internship->id]) }}"
                                        class="training-view-btn is-purple"
                                    >
                                        <i class="bi bi-journal-text"></i>
                                        Learning Modules
                                    </a>
                                @endif

                                {{-- VIEW BUTTON --}}
                                <button
                                    type="button"
                                    class="training-view-btn {{ $isInternshipCompleted ? 'is-purple' : '' }}"
                                    onclick="openInternshipModal('internship-{{ $internship->id }}')"
                                >
                                    @if ($isInternshipCompleted)
                                        View Internship
                                    @elseif ($hasApplied)
                                        View Application
                                    @else
                                        View Details
                                    @endif

                                    <i class="bi bi-chevron-right"></i>
                                </button>

                            </div>

                        </article>


                        {{-- =============================================
                             INTERNSHIP MODAL
                        ============================================== --}}
                        <div class="internship-modal" id="internship-{{ $internship->id }}">

                            <div class="intern-modal-box">

                                {{-- CLOSE --}}
                                <button
                                    type="button"
                                    class="intern-modal-close"
                                    onclick="closeInternshipModal('internship-{{ $internship->id }}')"
                                    aria-label="Close"
                                >
                                    <i class="bi bi-x-lg"></i>
                                </button>


                                {{-- HEADER --}}
                                <div class="intern-modal-header">

                                    <div class="intern-modal-avatar">
                                        {{ strtoupper(substr($companyName, 0, 1)) }}
                                    </div>

                                    <div>
                                        <h2>{{ $internship->title }}</h2>
                                        <p>
                                            {{ $companyName }}
                                            <span style="margin:0 5px;">&middot;</span>
                                            {{ $location }}
                                        </p>
                                    </div>

                                </div>


                                {{-- APPLICATION STATUS --}}
                                @if ($application && $statusLabel)
                                    <div style="margin-top:18px;">
                                        <span class="intern-modal-status {{ $isInternshipCompleted ? 'completed' : $applicationStatus }}">
                                            <i class="bi {{ $statusIcon }}"></i>
                                            Application {{ $statusLabel }}
                                        </span>
                                    </div>
                                @endif


                                {{-- INFORMATION --}}
                                <div class="intern-modal-info-grid">

                                    @if ($internshipType)
                                        <div class="intern-info-box">
                                            <span>Internship Type</span>
                                            <strong>{{ $internshipType }}</strong>
                                        </div>
                                    @endif

                                    @if ($internship->duration)
                                        <div class="intern-info-box">
                                            <span>Duration</span>
                                            <strong>{{ $internship->duration }}</strong>
                                        </div>
                                    @endif

                                    @if ($internship->stipend)
                                        <div class="intern-info-box">
                                            <span>Stipend</span>
                                            <strong>{{ $internship->stipend }}</strong>
                                        </div>
                                    @endif

                                    @if ($internship->city || $internship->state)
                                        <div class="intern-info-box">
                                            <span>Location</span>
                                            <strong>{{ $location }}</strong>
                                        </div>
                                    @endif

                                    @if ($totalSeats > 0)
                                        <div class="intern-info-box">
                                            <span>Internship Seats</span>
                                            <strong style="color: {{ $isInternshipFull ? '#DC2626' : '#16A34A' }};">
                                                {{ $filledSeats }} / {{ $totalSeats }} Seats Filled
                                            </strong>
                                        </div>
                                    @endif

                                    <div class="intern-info-box full">
                                        <span>Company</span>
                                        <strong>{{ $companyName }}</strong>
                                    </div>

                                </div>


                                {{-- FULL CAPACITY MESSAGE --}}
                                @if ($isInternshipFull)

                                    <div class="intern-modal-full-message">

                                        <i class="bi bi-info-circle-fill"></i>

                                        <div>
                                            <strong>Internship capacity reached</strong>

                                            All {{ $totalSeats }} {{ Str::plural('seat', $totalSeats) }}
                                            have already been allocated to selected students.
                                            New applications are no longer being accepted for this internship.
                                        </div>

                                    </div>

                                @endif


                                {{-- DESCRIPTION --}}
                                @if ($internship->description)
                                    <div class="intern-modal-section">
                                        <h4>Internship Description</h4>
                                        <p>{{ $internship->description }}</p>
                                    </div>
                                @endif


                                {{-- COVER LETTER --}}
                                @if (!$hasApplied)

                                    <div class="intern-modal-section">

                                        <h4>
                                            Cover Letter
                                            <span style="font-weight:400; color:#98A2B3;">(optional)</span>
                                        </h4>

                                        <textarea
                                            form="apply-form-{{ $internship->id }}"
                                            name="cover_letter"
                                            rows="3"
                                            class="intern-cover-textarea"
                                            placeholder="Tell the employer why you're a good fit for this internship..."
                                        ></textarea>

                                    </div>

                                @elseif ($application?->cover_letter)

                                    <div class="intern-modal-section">
                                        <h4>Your Cover Letter</h4>
                                        <p>{{ $application->cover_letter }}</p>
                                    </div>

                                @endif


                                {{-- APPLICATION DATES --}}
                                @if ($application)

                                    <div class="intern-modal-info-grid">

                                        <div class="intern-info-box">
                                            <span>Applied On</span>
                                            <strong>{{ $application->applied_at?->format('d M Y') }}</strong>
                                        </div>

                                        @if ($application->selected_at)
                                            <div class="intern-info-box">
                                                <span>Selected On</span>
                                                <strong>{{ $application->selected_at?->format('d M Y') }}</strong>
                                            </div>
                                        @endif

                                        @if ($application->completed_at)
                                            <div class="intern-info-box">
                                                <span>Completed On</span>
                                                <strong>{{ $application->completed_at?->format('d M Y') }}</strong>
                                            </div>
                                        @endif

                                        @if ($hasCertificate && $application->certificate?->issued_at)
                                            <div class="intern-info-box">
                                                <span>Certificate Issued</span>
                                                <strong>{{ $application->certificate->issued_at->format('d M Y') }}</strong>
                                            </div>
                                        @endif

                                    </div>

                                @endif


                                {{-- COMPLETED AREA --}}
                                @if ($isInternshipCompleted)

                                    <div class="intern-modal-section intern-modal-highlight">

                                        <h4>
                                            <i class="bi bi-patch-check-fill"></i>
                                            Internship Completed
                                        </h4>

                                        <p>
                                            Congratulations! You have completed this internship.

                                            @if ($hasCertificate)
                                                Your certificate has been issued by the employer.
                                            @else
                                                Your internship has been marked as completed.
                                            @endif
                                        </p>

                                        @if ($hasCertificate)
                                            <a
                                                href="{{ route('student.internships.certificates.show', $application) }}"
                                                class="intern-modal-close-btn"
                                            >
                                                <i class="bi bi-patch-check-fill"></i>
                                                View Certificate
                                            </a>
                                        @endif

                                    </div>

                                @endif


                                {{-- SELECTED LEARNING AREA --}}
                                @if ($isSelectedOnly)

                                    <div class="intern-modal-section intern-modal-highlight">

                                        <h4>
                                            <i class="bi bi-journal-text"></i>
                                            Your Learning Program
                                        </h4>

                                        <p>
                                            You have been selected for this internship. Your employer may
                                            provide learning modules and practical tasks for you to complete
                                            during the internship.
                                        </p>

                                        <a
                                            href="{{ route('student.internships.modules.index', ['internship' => $internship->id]) }}"
                                            class="intern-modal-close-btn"
                                        >
                                            <i class="bi bi-journal-text"></i>
                                            Open Learning Modules
                                        </a>

                                    </div>

                                @endif


                                {{-- FOOTER --}}
                                <div class="intern-modal-footer">

                                    <span class="intern-modal-posted">
                                        Posted {{ $internship->created_at?->diffForHumans() }}
                                    </span>

                                    <div class="intern-modal-actions">

                                        {{-- CLOSE --}}
                                        <button
                                            type="button"
                                            class="intern-modal-close-btn secondary"
                                            onclick="closeInternshipModal('internship-{{ $internship->id }}')"
                                        >
                                            Close
                                        </button>


                                        {{-- NO APPLICATION --}}
                                        @if (!$hasApplied)

                                            @if ($isInternshipFull)

                                                <span class="intern-modal-applied-pill seats-full">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                    Seats Full
                                                </span>

                                            @else

                                                <form
                                                    id="apply-form-{{ $internship->id }}"
                                                    action="{{ route('student.internships.apply', $internship) }}"
                                                    method="POST"
                                                >
                                                    @csrf

                                                    <button type="submit" class="intern-modal-close-btn">
                                                        <i class="bi bi-send"></i>
                                                        Apply Now
                                                    </button>
                                                </form>

                                            @endif


                                        {{-- COMPLETED --}}
                                        @elseif ($isInternshipCompleted)

                                            @if ($hasCertificate)

                                                <a
                                                    href="{{ route('student.internships.certificates.show', $application) }}"
                                                    class="intern-modal-close-btn"
                                                >
                                                    <i class="bi bi-patch-check-fill"></i>
                                                    View Certificate
                                                </a>

                                            @else

                                                <span class="intern-modal-completed-pill">
                                                    <i class="bi bi-patch-check-fill"></i>
                                                    Internship Completed
                                                </span>

                                            @endif


                                        {{-- SELECTED --}}
                                        @elseif ($applicationStatus === \App\Models\InternshipApplication::STATUS_SELECTED)

                                            <a
                                                href="{{ route('student.internships.modules.index', ['internship' => $internship->id]) }}"
                                                class="intern-modal-close-btn is-purple"
                                            >
                                                <i class="bi bi-journal-text"></i>
                                                Open Modules
                                            </a>


                                        {{-- OTHER APPLICATION STATUS --}}
                                        @else

                                            <span class="intern-modal-applied-pill">
                                                @if ($statusIcon)
                                                    <i class="bi {{ $statusIcon }}"></i>
                                                @endif

                                                {{ $statusLabel ?? 'Application Submitted' }}
                                            </span>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="training-empty">

                    <div class="training-empty-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>

                    <h5>No internships found</h5>

                    <p>We couldn't find any internships matching your search criteria.</p>

                    <a href="{{ route('student.internships.index') }}" class="training-view-btn">
                        <i class="bi bi-grid"></i>
                        View All Internships
                    </a>

                </div>

            @endif


            {{-- PAGINATION --}}
            @if ($internships->hasPages())
                <div class="training-pagination">
                    {{ $internships->onEachSide(1)->appends(request()->query())->links('vendor.pagination.tl') }}
                </div>
            @endif

        </main>

    </div>

</div>


{{-- =============================================================
     JAVASCRIPT
============================================================= --}}
<script>

    // OPEN MODAL
    function openInternshipModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // CLOSE MODAL
    function closeInternshipModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // CLICK OUTSIDE MODAL
    document.querySelectorAll('.internship-modal').forEach(function (modal) {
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
            document.querySelectorAll('.internship-modal.active').forEach(function (modal) {
                modal.classList.remove('active');
            });
            document.body.style.overflow = '';
        }
    });

</script>

@endsection