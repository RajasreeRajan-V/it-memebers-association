@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', 'Mock Interviews')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT MOCK INTERVIEWS
    ========================================================== */

    :root {
        --mi-primary: #3376F2;
        --mi-primary-dark: #245ED1;
        --mi-purple: #7C4DFF;
        --mi-green: #16A34A;
        --mi-amber: #B77908;
        --mi-red: #DC2626;
        --mi-bg: #F6F8FC;
        --mi-text: #172033;
        --mi-muted: #667085;
        --mi-border: #E5EAF2;
        --mi-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    html { scroll-behavior: smooth; }

    .mi-page,
    .mi-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .mi-page {
        background: var(--mi-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    /* ---------- flash ---------- */

    .mi-flash {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 18px;
        padding: 13px 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        background: #ECFDF5;
        color: #047857;
        border: 1px solid #D1FAE5;
    }

    /* =========================================================
       HERO
    ========================================================== */

    .mi-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--mi-shadow);
    }

    .mi-hero::after {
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

    .mi-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .mi-hero-content { min-width: 0; }

    .mi-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--mi-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .mi-hero-title {
        margin: 0 0 14px;
        color: var(--mi-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .mi-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--mi-primary), var(--mi-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .mi-hero-description {
        max-width: 460px;
        margin: 0 0 22px;
        color: var(--mi-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* hero actions */
    .mi-hero-actions {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .mi-hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .mi-hero-btn.primary {
        background: var(--mi-primary);
        color: #fff;
        box-shadow: 0 10px 22px rgba(51, 118, 242, .24);
    }

    .mi-hero-btn.primary:hover {
        background: var(--mi-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* View My Interviews - blue (not black) */
    .mi-hero-btn.outline {
        background: #fff;
        border-color: var(--mi-primary);
        color: var(--mi-primary);
    }

    .mi-hero-btn.outline i { color: var(--mi-primary); }

    .mi-hero-btn.outline:hover {
        background: var(--mi-primary);
        border-color: var(--mi-primary);
        color: #fff;
        transform: translateY(-1px);
    }

    .mi-hero-btn.outline:hover i { color: #fff; }

    /* ---------- hero image ---------- */

    .mi-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
        transform: translateX(70px);
    }

    .mi-hero-photo {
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

    .mi-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .mi-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .mi-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        font-size: 17px;
    }

    .mi-feature-icon.blue   { background: #DDE9FF; color: var(--mi-primary); }
    .mi-feature-icon.purple { background: #E9E1FF; color: var(--mi-purple); }
    .mi-feature-icon.green  { background: #D9F5E5; color: var(--mi-green); }

    .mi-feature-title {
        margin-bottom: 2px;
        color: var(--mi-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .mi-feature-text {
        color: var(--mi-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       STATS
    ========================================================== */

    .mi-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .mi-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid var(--mi-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--mi-shadow);
    }

    .mi-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF1FF;
        color: var(--mi-primary);
        font-size: 18px;
    }

    .mi-stat-icon.purple { background: #EEE8FF; color: var(--mi-purple); }
    .mi-stat-icon.green  { background: #DDF5E6; color: var(--mi-green); }

    .mi-stat-value {
        margin-bottom: 3px;
        color: var(--mi-text);
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .mi-stat-label {
        color: var(--mi-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .mi-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* =========================================================
       SIDEBAR
    ========================================================== */

    .mi-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .mi-request-card {
        padding: 20px;
        border: 1px solid var(--mi-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--mi-shadow);
    }

    .mi-request-card h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 8px;
        color: var(--mi-text);
        font-size: 15px;
        font-weight: 700;
    }

    .mi-request-card h3 i { color: var(--mi-primary); }

    .mi-request-card p {
        margin: 0 0 14px;
        color: var(--mi-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    .mi-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 10px;
        background: var(--mi-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .mi-apply-button:hover {
        background: var(--mi-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ---------- quick links ---------- */

    .mi-quick {
        padding: 10px;
        border: 1px solid var(--mi-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--mi-shadow);
    }

    .mi-quick-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px;
        border-radius: 10px;
        text-decoration: none;
        transition: .15s ease;
    }

    .mi-quick-link:hover { background: #F6F8FC; }

    .mi-quick-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 14px;
    }

    .mi-quick-icon.blue  { background: #EAF1FF; color: var(--mi-primary); }
    .mi-quick-icon.green { background: #DDF5E6; color: var(--mi-green); }

    .mi-quick-title {
        display: block;
        color: var(--mi-text);
        font-size: 12.5px;
        font-weight: 600;
    }

    .mi-quick-text {
        display: block;
        margin-top: 2px;
        color: #98A2B3;
        font-size: 11px;
    }

    /* ---------- tips ---------- */

    .mi-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .mi-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .mi-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--mi-purple);
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .mi-tips-title {
        margin: 0;
        color: var(--mi-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .mi-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .mi-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--mi-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .mi-tips-list li i {
        flex-shrink: 0;
        margin-top: 3px;
        color: var(--mi-green);
        font-size: 12px;
    }

    .mi-tips-list strong { color: var(--mi-text); font-weight: 600; }

    /* =========================================================
       SECTION HEADER
    ========================================================== */

    .mi-main {
        min-width: 0;
        scroll-margin-top: 20px;
    }

    .mi-section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        margin: 0 0 16px;
    }

    .mi-section-title {
        margin: 0;
        color: var(--mi-text);
        font-size: 19px;
        font-weight: 700;
    }

    .mi-section-subtitle {
        margin-top: 3px;
        color: var(--mi-muted);
        font-size: 12.5px;
    }

    .mi-showing {
        color: var(--mi-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    /* =========================================================
       INTERVIEW CARDS
    ========================================================== */

    .mi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .mi-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 16px;
        border: 1px solid var(--mi-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .03);
        transition: .2s ease;
    }

    .mi-card:hover {
        transform: translateY(-3px);
        border-color: #D5E1FA;
        box-shadow: 0 12px 30px rgba(31, 65, 114, .09);
    }

    .mi-card-top {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    /* ---------- mentor avatar (photo, falls back to icon) ---------- */

    .mi-avatar {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 12px;
        background: linear-gradient(135deg, #3376F2, #7C4DFF);
        color: #fff;
        font-size: 18px;
    }

    .mi-avatar img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        background: #fff;
    }

    .mi-card-mentor {
        min-width: 0;
        color: var(--mi-muted);
        font-size: 12px;
        line-height: 1.4;
    }

    .mi-card-mentor strong {
        display: block;
        overflow: hidden;
        color: var(--mi-text);
        font-size: 12.5px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mi-card-time {
        margin-left: auto;
        flex-shrink: 0;
        color: #98A2B3;
        font-size: 10.5px;
        white-space: nowrap;
    }

    .mi-card-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    .mi-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .mi-badge.pending   { background: #FFF7E8; color: #B77908; }
    .mi-badge.scheduled { background: #E4EEFF; color: #2F6BE0; }
    .mi-badge.completed { background: #ECFDF5; color: #047857; }
    .mi-badge.cancelled { background: #F4F5F7; color: #6B7280; }

    .mi-card-title {
        display: -webkit-box;
        margin: 0 0 10px;
        overflow: hidden;
        color: var(--mi-text);
        font-size: 14.5px;
        line-height: 1.4;
        font-weight: 700;
        word-break: break-word;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .mi-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 14px;
        color: #7A8394;
        font-size: 12px;
    }

    .mi-meta div {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .mi-meta i {
        flex-shrink: 0;
        width: 14px;
        color: var(--mi-primary);
        font-size: 12px;
        text-align: center;
    }

    .mi-meta a {
        overflow: hidden;
        color: var(--mi-green);
        font-weight: 600;
        text-decoration: none;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mi-meta a:hover { text-decoration: underline; }

    .mi-meta .mi-locked-text { color: #98A2B3; }

    .mi-card-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: auto;
        padding-top: 4px;
    }

    .mi-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        height: 38px;
        border: 0;
        border-radius: 8px;
        background: var(--mi-primary);
        color: #fff !important;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .mi-view-btn:hover { background: var(--mi-primary-dark); }

    /* ---------- join button ---------- */

    .mi-join-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        height: 38px;
        border: 1px solid #CFF5DC;
        border-radius: 8px;
        background: #ECFDF5;
        color: #047857 !important;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .mi-join-btn:hover { background: #DDF5E6; }

    .mi-join-btn.is-locked,
    .mi-join-btn:disabled {
        background: #F2F4F7;
        border-color: #E4E7EC;
        color: #98A2B3 !important;
        cursor: not-allowed;
        opacity: .9;
    }

    .mi-join-btn.is-locked:hover { background: #F2F4F7; }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .mi-empty {
        padding: 45px 20px;
        border: 1px solid var(--mi-border);
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .mi-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--mi-primary);
        font-size: 24px;
    }

    .mi-empty h5 {
        margin-bottom: 7px;
        color: var(--mi-text);
        font-size: 17px;
        font-weight: 700;
    }

    .mi-empty p {
        max-width: 420px;
        margin: 0 auto 16px;
        color: var(--mi-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .mi-empty .mi-view-btn {
        display: inline-flex;
        width: auto;
        padding: 0 20px;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .mi-pagination {
        display: flex;
        justify-content: center;
        margin-top: 26px;
        overflow-x: auto;
    }

    .mi-pagination nav { max-width: 100%; }

    .mi-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .mi-pagination .page-link {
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
        color: var(--mi-text);
        font-size: 13px;
        box-shadow: none;
    }

    .mi-pagination .page-item.active .page-link {
        background: var(--mi-primary);
        border-color: var(--mi-primary) !important;
        color: #fff;
    }

    .mi-pagination .page-item.disabled .page-link {
        color: #B5BDCB;
        background: #fff;
    }

    /* =========================================================
       MODAL
    ========================================================== */

    .mi-modal {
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

    .mi-modal.active { display: flex; }

    .mi-modal-box {
        position: relative;
        width: 100%;
        max-width: 560px;
        max-height: 88vh;
        padding: 26px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior: contain;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 25px 70px rgba(15, 23, 42, .22);
    }

    .mi-modal-close {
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

    .mi-modal-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-right: 45px;
    }

    .mi-modal-avatar {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 13px;
        background: linear-gradient(135deg, #3376F2, #7C4DFF);
        color: #fff;
        font-size: 22px;
    }

    .mi-modal-avatar img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        background: #fff;
    }

    .mi-modal-header > div:last-child { min-width: 0; }

    .mi-modal-header h2 {
        margin: 0;
        color: var(--mi-text);
        font-size: 20px;
        line-height: 1.3;
        font-weight: 700;
        word-break: break-word;
    }

    .mi-modal-header p {
        margin: 5px 0 0;
        color: var(--mi-muted);
        font-size: 12px;
    }

    .mi-modal-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 22px;
    }

    .mi-info-box {
        min-width: 0;
        padding: 13px;
        border: 1px solid #EEF1F5;
        border-radius: 11px;
        background: #F7F9FC;
    }

    .mi-info-box.full { grid-column: 1 / -1; }

    .mi-info-box span {
        display: block;
        margin-bottom: 5px;
        color: #98A2B3;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .mi-info-box strong {
        display: block;
        color: #334155;
        font-size: 12.5px;
        line-height: 1.5;
        word-break: break-word;
    }

    .mi-info-box strong a {
        color: var(--mi-green);
        text-decoration: none;
    }

    .mi-info-box strong a:hover { text-decoration: underline; }

    .mi-info-box .mi-locked-text { color: #98A2B3; font-weight: 600; }

    .mi-modal-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 23px;
        padding-top: 16px;
        border-top: 1px solid #EEF1F5;
    }

    .mi-modal-posted { color: #98A2B3; font-size: 11px; }

    .mi-modal-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mi-modal-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 18px;
        border: 0;
        border-radius: 9px;
        background: var(--mi-primary);
        color: #fff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .mi-modal-btn:hover { background: var(--mi-primary-dark); color: #fff; }

    .mi-modal-btn.secondary {
        border: 1px solid #DDE3EC;
        background: #fff;
        color: #64748B;
    }

    .mi-modal-btn.secondary:hover { background: #F6F8FC; color: var(--mi-text); }

    .mi-modal-btn.join {
        border: 1px solid #CFF5DC;
        background: #ECFDF5;
        color: #047857;
    }

    .mi-modal-btn.join:hover { background: #DDF5E6; color: #047857; }

    .mi-modal-btn.is-locked,
    .mi-modal-btn:disabled {
        border: 1px solid #E4E7EC;
        background: #F2F4F7;
        color: #98A2B3;
        cursor: not-allowed;
    }

    .mi-modal-btn.is-locked:hover { background: #F2F4F7; color: #98A2B3; }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .mi-hero { padding: 34px 28px; }

        .mi-hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .mi-hero-description { margin-left: auto; margin-right: auto; }

        .mi-hero-actions { justify-content: center; }

        .mi-hero-visual { order: 3; margin-top: 6px; transform: none; }

        .mi-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .mi-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .mi-body { grid-template-columns: 1fr; }

        .mi-sidebar { position: static; }

        .mi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {

        .mi-page { padding: 16px 12px 32px; }

        .mi-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .mi-hero-title { font-size: 27px; }

        .mi-hero-description { font-size: 14px; }

        .mi-hero-photo { height: 240px; }

        .mi-stats { grid-template-columns: 1fr; gap: 12px; }

        .mi-body { gap: 18px; }

        .mi-grid { gap: 16px; }

        .mi-apply-button:hover,
        .mi-card:hover { transform: none; }

        .mi-apply-button { height: 46px; }

        .mi-view-btn,
        .mi-join-btn { height: 44px; }
    }

    @media (max-width: 640px) {

        /* Stack hero buttons cleanly full-width on mobile */
        .mi-hero-actions {
            flex-direction: column;
            flex-wrap: nowrap;
            align-items: stretch;
            width: 100%;
            gap: 10px;
        }

        .mi-hero-btn {
            display: flex;
            width: 100%;
            flex: none;
            min-width: 0;
            padding: 13px 18px;
            gap: 8px;
            font-size: 13.5px;
            text-align: center;
            justify-content: center;
            white-space: normal;
            border-radius: 12px;
        }

        .mi-features { grid-template-columns: 1fr; gap: 10px; }

        .mi-feature { padding: 14px 16px; }

        .mi-hero-visual { display: none; }

        .mi-section-title { font-size: 18px; }

        .mi-grid { grid-template-columns: 1fr; }

        /* modal */
        .mi-modal {
            padding: 12px;
            padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
        }

        .mi-modal-box {
            max-height: 92vh;
            max-height: 92dvh;
            padding: 21px 17px;
            border-radius: 16px;
        }

        .mi-modal-close { width: 40px; height: 40px; top: 12px; right: 12px; }

        .mi-modal-header { gap: 11px; }

        .mi-modal-avatar { width: 46px; height: 46px; font-size: 18px; }

        .mi-modal-header h2 { font-size: 17px; }

        .mi-modal-info-grid { grid-template-columns: 1fr; }

        .mi-info-box.full { grid-column: auto; }

        .mi-modal-footer { align-items: stretch; flex-direction: column; }

        .mi-modal-actions {
            width: 100%;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .mi-modal-btn { width: 100%; min-height: 44px; font-size: 13px; }
    }

    @media (max-width: 480px) {

        .mi-hero { padding: 24px 18px; }

        .mi-hero-title { font-size: 24px; }

        .mi-hero-description { font-size: 13px; margin-bottom: 20px; }

        .mi-hero-btn { font-size: 13px; padding: 12px 16px; }
    }

    @media (max-width: 360px) {

        .mi-page { padding: 14px 10px 28px; }

        .mi-hero { padding: 20px 14px; }

        .mi-hero-btn { font-size: 12.5px; padding: 11px 12px; gap: 6px; }
    }
</style>


<div class="mi-page">

    {{-- =====================================================
         FLASH MESSAGE
    ====================================================== --}}
    @if (session('success'))
        <div class="mi-flash">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif


    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="mi-hero">

        <div class="mi-hero-grid">

            {{-- CONTENT --}}
            <div class="mi-hero-content">

                <div class="mi-label">
                    <i class="fa-solid fa-user-tie"></i>
                    Student Mock Interviews
                </div>

                <h1 class="mi-hero-title">
                    Practice &amp;
                    <span>Ace Your Interview</span>
                </h1>

                <p class="mi-hero-description">
                    Request mock interviews with experienced mentors,
                    get real feedback on your answers, and walk into
                    your next real interview with confidence.
                </p>

                <div class="mi-hero-actions">

                    <a href="{{ route('student.mock-interviews.create') }}" class="mi-hero-btn primary">
                        <i class="fa-solid fa-user-tie"></i>
                        Request Mock Interview
                    </a>

                    <a href="#my-interviews" class="mi-hero-btn outline">
                        <i class="fa-solid fa-list-check"></i>
                        View My Interviews
                    </a>

                </div>

            </div>


            {{-- HERO IMAGE --}}
            <div class="mi-hero-visual">
                <img
                    src="{{ asset('assets/img/ft.webp') }}"
                    alt="Mock interviews"
                    class="mi-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="mi-features">

                <div class="mi-feature">
                    <div class="mi-feature-icon blue">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div>
                        <div class="mi-feature-title">Expert Feedback</div>
                        <div class="mi-feature-text">Get honest input from real mentors</div>
                    </div>
                </div>

                <div class="mi-feature">
                    <div class="mi-feature-icon purple">
                        <i class="fa-solid fa-clipboard-question"></i>
                    </div>
                    <div>
                        <div class="mi-feature-title">Real Scenarios</div>
                        <div class="mi-feature-text">Practice questions used in real interviews</div>
                    </div>
                </div>

                <div class="mi-feature">
                    <div class="mi-feature-icon green">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                    <div>
                        <div class="mi-feature-title">Boost Confidence</div>
                        <div class="mi-feature-text">Walk in prepared and self-assured</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="mi-stats">

        <div class="mi-stat">
            <div class="mi-stat-icon">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <div>
                <div class="mi-stat-value">{{ number_format($interviews->total()) }}</div>
                <div class="mi-stat-label">Total Requests</div>
            </div>
        </div>

        <div class="mi-stat">
            <div class="mi-stat-icon purple">
                <i class="fa-regular fa-calendar-check"></i>
            </div>
            <div>
                <div class="mi-stat-value">{{ $interviews->getCollection()->where('status', 'scheduled')->count() }}</div>
                <div class="mi-stat-label">Scheduled (this page)</div>
            </div>
        </div>

        <div class="mi-stat">
            <div class="mi-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div class="mi-stat-value">{{ $interviews->getCollection()->where('status', 'completed')->count() }}</div>
                <div class="mi-stat-label">Completed (this page)</div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + GRID
    ====================================================== --}}
    <div class="mi-body">

        {{-- ================= SIDEBAR ================= --}}
        <div class="mi-sidebar">

            {{-- REQUEST CARD --}}
            <aside class="mi-request-card">

                <h3>
                    <i class="fa-solid fa-user-tie"></i>
                    Need Practice?
                </h3>

                <p>
                    Pick a mentor and a topic, and we'll set up a
                    mock interview for you.
                </p>

                <a href="{{ route('student.mock-interviews.create') }}" class="mi-apply-button">
                    <i class="fa-solid fa-plus"></i>
                    Request Mock Interview
                </a>

            </aside>


            {{-- QUICK LINKS --}}
            <div class="mi-quick">

                {{-- stays on this page and jumps to "My Mock Interviews" --}}
                <a href="#my-interviews" class="mi-quick-link">
                    <span class="mi-quick-icon blue"><i class="fa-solid fa-table-cells-large"></i></span>
                    <span>
                        <span class="mi-quick-title">My Interviews</span>
                        <span class="mi-quick-text">All your requests</span>
                    </span>
                </a>

                <a href="{{ route('student.mock-interviews.create') }}" class="mi-quick-link">
                    <span class="mi-quick-icon green"><i class="fa-solid fa-plus"></i></span>
                    <span>
                        <span class="mi-quick-title">New Request</span>
                        <span class="mi-quick-text">Book a new mock interview</span>
                    </span>
                </a>

            </div>


            {{-- TIPS --}}
            <div class="mi-tips">

                <div class="mi-tips-header">
                    <span class="mi-tips-icon"><i class="fa-solid fa-lightbulb"></i></span>
                    <h4 class="mi-tips-title">Quick Tips</h4>
                </div>

                <ul class="mi-tips-list">
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Choose a <strong>topic</strong> you want to improve.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>The <strong>Join</strong> button unlocks <strong>10 minutes</strong> before the interview starts.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Join on time and <strong>test your setup</strong> first.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Take notes on the mentor's <strong>feedback</strong>.</span>
                    </li>
                </ul>

            </div>

        </div>


        {{-- ================= INTERVIEW LIST ================= --}}
        <main class="mi-main" id="my-interviews">

            <div class="mi-section-header">

                <div>
                    <h2 class="mi-section-title">My Mock Interviews</h2>
                    <div class="mi-section-subtitle">
                        Track your requested and scheduled interviews
                    </div>
                </div>

                @if ($interviews->total() > 0)
                    <span class="mi-showing">
                        Showing {{ $interviews->firstItem() }}–{{ $interviews->lastItem() }}
                        of {{ $interviews->total() }} {{ Str::plural('interview', $interviews->total()) }}
                    </span>
                @endif

            </div>


            {{-- =====================================================
                 MENTOR PHOTOS
                 Photos live on MentorRegistration.profile_photo
                 (keyed by user_id). Loaded in ONE query for the page.
            ====================================================== --}}
            @php
                $mentorIds = $interviews->getCollection()
                    ->map(fn ($i) => $i->mentor?->id)
                    ->filter()
                    ->unique()
                    ->values();

                $mentorPhotos = $mentorIds->isNotEmpty()
                    ? \App\Models\MentorRegistration::whereIn('user_id', $mentorIds)->pluck('profile_photo', 'user_id')
                    : collect();
            @endphp


            @if ($interviews->count() > 0)

                <div class="mi-grid">

                    @foreach ($interviews as $interview)

                        @php

                            $mentor = $interview->mentor;

                            $mentorName = $mentor->name ?? 'Mentor';

                            /*
                             * Mentor profile photo from MentorRegistration.profile_photo.
                             * - Full URLs and absolute paths are used as they are.
                             * - Otherwise it is treated as a file on the "public" disk
                             *   (needs: php artisan storage:link).
                             * If your photos are saved directly inside /public instead,
                             * change asset('storage/' . ...) to asset(ltrim($photoPath, '/')).
                             */
                            $photoPath = $mentorPhotos[$mentor?->id] ?? null;

                            $mentorPhoto = null;

                            if ($photoPath) {
                                $mentorPhoto = Str::startsWith($photoPath, ['http://', 'https://', '/'])
                                    ? $photoPath
                                    : tln_media_url($photoPath);
                            }

                            $when = $interview->scheduled_at ?? $interview->requested_at;

                            $whenLabel = $when?->format('d M Y, h:i A') ?? 'Not set';

                            $isScheduled = $interview->scheduled_at !== null;

                            $statusIcons = [
                                'pending'   => 'fa-hourglass-half',
                                'scheduled' => 'fa-calendar-check',
                                'completed' => 'fa-circle-check',
                                'cancelled' => 'fa-circle-xmark',
                            ];

                            $statusIcon = $statusIcons[$interview->status] ?? 'fa-circle';

                            /*
                             * Meeting link + Join rule:
                             * Join is enabled only from 10 minutes before the scheduled time.
                             */
                            $hasLink = $interview->status === 'scheduled'
                                && !empty($interview->meeting_link);

                            $joinOpensAt = $interview->scheduled_at
                                ? $interview->scheduled_at->copy()->subMinutes(10)
                                : null;

                            $canJoin = $hasLink && $joinOpensAt && now()->gte($joinOpensAt);

                            $opensLabel = $joinOpensAt ? $joinOpensAt->format('h:i A') : 'soon';

                        @endphp


                        {{-- =============================================
                             INTERVIEW CARD
                        ============================================== --}}
                        <article class="mi-card">

                            <div class="mi-card-top">

                                <div class="mi-avatar">
                                    <i class="fa-solid fa-user"></i>
                                    @if ($mentorPhoto)
                                        <img
                                            src="{{ $mentorPhoto }}"
                                            alt="{{ $mentorName }}"
                                            loading="lazy"
                                            onerror="this.remove()"
                                        >
                                    @endif
                                </div>

                                <div class="mi-card-mentor">
                                    <strong>{{ $mentorName }}</strong>
                                    Mentor
                                </div>

                                <span class="mi-card-time">
                                    {{ $interview->created_at?->diffForHumans() }}
                                </span>

                            </div>


                            <div class="mi-card-badges">
                                <span class="mi-badge {{ $interview->status }}">
                                    <i class="fa-solid {{ $statusIcon }}"></i>
                                    {{ ucfirst($interview->status) }}
                                </span>
                            </div>


                            <h3 class="mi-card-title">{{ $interview->topic }}</h3>


                            <div class="mi-meta">

                                <div>
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $isScheduled ? 'Scheduled:' : 'Requested:' }} {{ $whenLabel }}
                                </div>

                                {{-- MEETING LINK (only when available) --}}
                                @if ($hasLink)
                                    <div>
                                        <i class="fa-solid fa-video"></i>

                                        @if ($canJoin)
                                            <a
                                                href="{{ $interview->meeting_link }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                title="{{ $interview->meeting_link }}"
                                            >
                                                {{ Str::limit($interview->meeting_link, 34) }}
                                            </a>
                                        @else
                                            <span class="mi-locked-text">
                                                Meeting link opens at {{ $opensLabel }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                            </div>


                            <div class="mi-card-actions">

                                {{-- JOIN (enabled only 10 minutes before start) --}}
                                @if ($hasLink)

                                    @if ($canJoin)

                                        <a
                                            href="{{ $interview->meeting_link }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="mi-join-btn"
                                        >
                                            <i class="fa-solid fa-video"></i>
                                            Join Meeting
                                        </a>

                                    @else

                                        <button
                                            type="button"
                                            class="mi-join-btn is-locked"
                                            disabled
                                            data-opens-at="{{ $joinOpensAt ? $joinOpensAt->getTimestampMs() : '' }}"
                                            title="Join opens 10 minutes before the interview starts"
                                        >
                                            <i class="fa-solid fa-lock"></i>
                                            Join opens {{ $opensLabel }}
                                        </button>

                                    @endif

                                @endif


                                <button
                                    type="button"
                                    class="mi-view-btn"
                                    onclick="openMockModal('mock-{{ $interview->id }}')"
                                >
                                    Quick View
                                    <i class="fa-solid fa-chevron-right"></i>
                                </button>

                            </div>

                        </article>


                        {{-- =============================================
                             INTERVIEW MODAL
                        ============================================== --}}
                        <div class="mi-modal" id="mock-{{ $interview->id }}">

                            <div class="mi-modal-box">

                                {{-- CLOSE --}}
                                <button
                                    type="button"
                                    class="mi-modal-close"
                                    onclick="closeMockModal('mock-{{ $interview->id }}')"
                                    aria-label="Close"
                                >
                                    <i class="fa-solid fa-xmark"></i>
                                </button>


                                {{-- HEADER --}}
                                <div class="mi-modal-header">

                                    <div class="mi-modal-avatar">
                                        <i class="fa-solid fa-user"></i>
                                        @if ($mentorPhoto)
                                            <img
                                                src="{{ $mentorPhoto }}"
                                                alt="{{ $mentorName }}"
                                                loading="lazy"
                                                onerror="this.remove()"
                                            >
                                        @endif
                                    </div>

                                    <div>
                                        <h2>{{ $interview->topic }}</h2>
                                        <p>with {{ $mentorName }}</p>
                                    </div>

                                </div>


                                {{-- STATUS --}}
                                <div style="margin-top:18px;">
                                    <span class="mi-badge {{ $interview->status }}" style="font-size:10.5px; padding:6px 10px;">
                                        <i class="fa-solid {{ $statusIcon }}"></i>
                                        {{ ucfirst($interview->status) }}
                                    </span>
                                </div>


                                {{-- INFORMATION --}}
                                <div class="mi-modal-info-grid">

                                    <div class="mi-info-box">
                                        <span>Mentor</span>
                                        <strong>{{ $mentorName }}</strong>
                                    </div>

                                    <div class="mi-info-box">
                                        <span>Status</span>
                                        <strong>{{ ucfirst($interview->status) }}</strong>
                                    </div>

                                    <div class="mi-info-box full">
                                        <span>Topic</span>
                                        <strong>{{ $interview->topic }}</strong>
                                    </div>

                                    @if ($interview->requested_at)
                                        <div class="mi-info-box">
                                            <span>Requested On</span>
                                            <strong>{{ $interview->requested_at->format('d M Y, h:i A') }}</strong>
                                        </div>
                                    @endif

                                    @if ($interview->scheduled_at)
                                        <div class="mi-info-box">
                                            <span>Scheduled For</span>
                                            <strong>{{ $interview->scheduled_at->format('d M Y, h:i A') }}</strong>
                                        </div>
                                    @endif

                                    {{-- MEETING LINK (only when available) --}}
                                    @if ($hasLink)
                                        <div class="mi-info-box full">
                                            <span>Meeting Link</span>
                                            <strong>
                                                @if ($canJoin)
                                                    <a
                                                        href="{{ $interview->meeting_link }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                    >
                                                        {{ $interview->meeting_link }}
                                                    </a>
                                                @else
                                                    <span class="mi-locked-text">
                                                        <i class="fa-solid fa-lock"></i>
                                                        Available at {{ $opensLabel }}
                                                        (10 minutes before the interview)
                                                    </span>
                                                @endif
                                            </strong>
                                        </div>
                                    @endif

                                </div>


                                {{-- FOOTER --}}
                                <div class="mi-modal-footer">

                                    <span class="mi-modal-posted">
                                        Created {{ $interview->created_at?->diffForHumans() }}
                                    </span>

                                    <div class="mi-modal-actions">

                                        <button
                                            type="button"
                                            class="mi-modal-btn secondary"
                                            onclick="closeMockModal('mock-{{ $interview->id }}')"
                                        >
                                            Close
                                        </button>

                                        {{-- JOIN (enabled only 10 minutes before start) --}}
                                        @if ($hasLink)

                                            @if ($canJoin)

                                                <a
                                                    href="{{ $interview->meeting_link }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="mi-modal-btn join"
                                                >
                                                    <i class="fa-solid fa-video"></i>
                                                    Join Meeting
                                                </a>

                                            @else

                                                <button
                                                    type="button"
                                                    class="mi-modal-btn is-locked"
                                                    disabled
                                                    data-opens-at="{{ $joinOpensAt ? $joinOpensAt->getTimestampMs() : '' }}"
                                                >
                                                    <i class="fa-solid fa-lock"></i>
                                                    Join opens {{ $opensLabel }}
                                                </button>

                                            @endif

                                        @endif

                                        <a
                                            href="{{ route('student.mock-interviews.show', $interview) }}"
                                            class="mi-modal-btn"
                                        >
                                            <i class="fa-solid fa-arrow-right"></i>
                                            Open Full Details
                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="mi-empty">

                    <div class="mi-empty-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>

                    <h5>No Mock Interview Requests Yet</h5>

                    <p>
                        Request a mock interview with a mentor to practice
                        your answers and get real feedback before your
                        next real interview.
                    </p>

                    <a href="{{ route('student.mock-interviews.create') }}" class="mi-view-btn">
                        <i class="fa-solid fa-plus"></i>
                        Request Mock Interview
                    </a>

                </div>

            @endif


            {{-- PAGINATION --}}
            @if ($interviews->hasPages())
                <div class="mi-pagination">
                   {{ $interviews->onEachSide(1)->links('vendor.pagination.tl') }}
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
    function openMockModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // CLOSE MODAL
    function closeMockModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // CLICK OUTSIDE MODAL
    document.querySelectorAll('.mi-modal').forEach(function (modal) {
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
            document.querySelectorAll('.mi-modal.active').forEach(function (modal) {
                modal.classList.remove('active');
            });
            document.body.style.overflow = '';
        }
    });


    // JOIN UNLOCK
    // When a locked Join button reaches its opening time (10 minutes before
    // the interview), reload the page so the server renders the real link.
    // Server time is used so a wrong device clock can't unlock it early.
    (function () {
        var offset = {{ now()->getTimestampMs() }} - Date.now();
        var reloaded = false;

        function check() {
            if (reloaded) return;

            var now = Date.now() + offset;
            var locked = document.querySelectorAll('[data-opens-at]');

            for (var i = 0; i < locked.length; i++) {
                var opensAt = parseInt(locked[i].getAttribute('data-opens-at'), 10);

                if (opensAt && now >= opensAt) {
                    reloaded = true;
                    window.location.reload();
                    return;
                }
            }
        }

        setInterval(check, 15000);
    })();

</script>

@endsection