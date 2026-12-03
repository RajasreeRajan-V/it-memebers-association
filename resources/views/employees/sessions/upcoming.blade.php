@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', 'Upcoming Sessions')

@section('content')

{{-- =========================================================
UPCOMING SESSIONS PAGE
Fully mobile responsive + iOS input-zoom fix
Unique CSS prefix: ups-
========================================================= --}}

<style>
    /* =========================================================
       BASE / VARIABLES (scoped to this page)
    ========================================================= */

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .ups-page {
        --ups-blue: #2563EB;
        --ups-blue-dark: #1D4ED8;
        --ups-purple: #7C3AED;
        --ups-border: #E2E8F0;
        --ups-title: #0F172A;
        --ups-green: #16A34A;
        --ups-orange: #D97706;
    }

    .ups-page,
    .ups-page *,
    .ups-page *::before,
    .ups-page *::after {
        box-sizing: border-box;
    }

    .ups-page {
        width: 100%;
        max-width: 100%;
        min-height: 100vh;
        background: #fff;
        color: var(--ups-title);
        overflow-x: clip;
    }

    .ups-page img {
        max-width: 100%;
    }

    /* =========================================================
       iOS / MOBILE ZOOM FIX (text fields, search field, select)
       iOS Safari zooms in when a focused field is < 16px.
       This covers the header search bar from layouts.app too.
    ========================================================= */

    @media (max-width: 1024px) {
        input,
        input[type="text"],
        input[type="search"],
        input[type="email"],
        input[type="number"],
        input[type="tel"],
        input[type="url"],
        input[type="password"],
        select,
        textarea {
            font-size: 16px !important;
        }
    }

    .ups-container {
        width: min(1320px, calc(100% - 32px));
        margin: 0 auto;
    }


    /* =========================================================
       HERO
    ========================================================= */

    .ups-hero {
        background: linear-gradient(to bottom, #F5F8FF 0%, #FFFFFF 100%);
        border-bottom: 1px solid #EEF2F7;
    }

    .ups-hero-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 58px 24px 55px;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 55px;
        align-items: center;
    }

    .ups-hero-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
    }

    .ups-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        background: #DBEAFE;
        color: #1D4ED8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .03em;
        margin-bottom: 18px;
    }

    .ups-hero-badge i { font-size: 11px; }

    .ups-hero-title {
        margin: 0 0 15px;
        color: #0F172A;
        font-size: clamp(29px, 4.4vw, 44px);
        line-height: 1.12;
        font-weight: 700;
        letter-spacing: -1.2px;
        overflow-wrap: anywhere;
    }

    .ups-hero-title span { color: var(--ups-blue); }

    .ups-hero-description {
        max-width: 520px;
        margin: 0 0 26px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.75;
    }

    .ups-hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ups-hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 0 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .ups-hero-btn-primary {
        background: var(--ups-blue);
        color: #fff;
        box-shadow: 0 8px 18px rgba(37, 99, 235, .18);
    }

    .ups-hero-btn-primary:hover {
        background: var(--ups-blue-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .ups-hero-btn-outline {
        background: #fff;
        color: #334155;
        border: 1px solid #CBD5E1;
    }

    .ups-hero-btn-outline:hover {
        border-color: var(--ups-blue);
        color: var(--ups-blue);
        background: #fff;
    }


    /* =========================================================
       HERO IMAGE + FLOATING CARDS
    ========================================================= */

    .ups-hero-visual {
        position: relative;
        min-height: 350px;
        min-width: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .ups-hero-image {
        width: 100%;
        max-width: 500px;
        height: 350px;
        object-fit: contain;
        display: block;
        border-radius: 16px;
    }

    .ups-floating-card {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 9px;
        max-width: calc(100% - 8px);
        padding: 10px 14px;
        background: #fff;
        border: 1px solid #E8EDF5;
        border-radius: 11px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .09);
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .ups-floating-card-left   { left: 0;   top: 60px; }
    .ups-floating-card-bottom { left: 5px; bottom: 35px; }

    .ups-floating-icon {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ups-floating-blue  { background: #DBEAFE; color: #2563EB; }
    .ups-floating-green { background: #DCFCE7; color: #16A34A; }


    /* =========================================================
       MAIN GRID
    ========================================================= */

    .ups-main {
        display: grid;
        grid-template-columns: 250px minmax(0, 1fr) 250px;
        gap: 28px;
        padding: 35px 0 60px;
        align-items: stretch;
    }

    .ups-main > * {
        min-width: 0;
    }


    /* =========================================================
       LEFT SIDEBAR
    ========================================================= */

    .ups-sidebar {
        height: auto;
        align-self: stretch;
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--ups-border);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
    }

    .ups-sidebar-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 15px;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .ups-sidebar-heading i {
        color: var(--ups-blue);
        font-size: 13px;
    }

    .ups-side-block {
        padding: 17px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .ups-side-title {
        margin-bottom: 10px;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
    }

    .ups-side-link {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        padding: 8px 9px;
        margin-bottom: 2px;
        border-radius: 7px;
        color: #64748B;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: .18s ease;
    }

    .ups-side-link:hover {
        background: #F8FAFC;
        color: var(--ups-blue);
    }

    .ups-side-link.active {
        background: #EFF6FF;
        color: var(--ups-blue);
        font-weight: 600;
    }

    .ups-side-link i {
        width: 15px;
        text-align: center;
    }

    .ups-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .ups-stat {
        padding: 12px 10px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        text-align: center;
    }

    .ups-stat.wide { grid-column: 1 / -1; }

    .ups-stat-number {
        color: var(--ups-blue);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.2;
    }

    .ups-stat.green .ups-stat-number  { color: var(--ups-green); }
    .ups-stat.orange .ups-stat-number { color: var(--ups-orange); }

    .ups-stat-label {
        margin-top: 3px;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 500;
    }

    .ups-tip {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 7px 0;
        color: #64748B;
        font-size: 11.5px;
        line-height: 1.55;
    }

    .ups-tip i {
        margin-top: 3px;
        color: var(--ups-green);
        font-size: 11px;
        flex-shrink: 0;
    }

    .ups-help-card {
        margin-top: auto;
        padding: 16px;
        border-radius: 11px;
        background: linear-gradient(135deg, #EFF6FF, #F5F3FF);
        border: 1px solid #DBEAFE;
    }

    .ups-help-icon {
        width: 34px;
        height: 34px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #fff;
        color: var(--ups-blue);
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, .12);
    }

    .ups-help-title {
        color: #1E293B;
        font-size: 13px;
        font-weight: 700;
    }

    .ups-help-text {
        margin: 5px 0 0;
        color: #64748B;
        font-size: 11px;
        line-height: 1.6;
    }


    /* =========================================================
       CENTER
    ========================================================= */

    .ups-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 16px;
    }

    .ups-results-title {
        margin: 0;
        color: #64748B;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
    }

    .ups-results-title span {
        color: #94A3B8;
        font-weight: 500;
        text-transform: none;
        letter-spacing: normal;
    }

    .ups-tabs {
        display: flex;
        align-items: center;
        gap: 22px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 17px;
        overflow-x: auto;
        scrollbar-width: none;
        -webkit-overflow-scrolling: touch;
    }

    .ups-tabs::-webkit-scrollbar { display: none; }

    .ups-tab {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 0 0 11px;
        color: #64748B;
        border-bottom: 2px solid transparent;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .ups-tab:hover { color: var(--ups-blue); }

    .ups-tab.active {
        color: var(--ups-blue);
        border-bottom-color: var(--ups-blue);
    }


    /* =========================================================
       SESSION CARD
    ========================================================= */

    .ups-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ups-card {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        min-height: 150px;
        padding: 17px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        transition: .18s ease;
    }

    .ups-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 7px 22px rgba(15, 23, 42, .06);
        transform: translateY(-1px);
    }

    .ups-avatar {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563EB, #7C3AED);
        color: #fff;
        font-size: 18px;
        font-weight: 700;
    }

    .ups-card-body {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .ups-card-top {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .ups-card-top > div:first-child {
        min-width: 0;
    }

    .ups-topic {
        margin: 0;
        color: #0F172A;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .ups-mentor-line {
        margin-top: 3px;
        color: #64748B;
        font-size: 11.5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ups-mentor-line i {
        margin-right: 4px;
        color: #94A3B8;
        font-size: 10px;
    }

    .ups-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
        height: fit-content;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 9.5px;
        font-weight: 700;
    }

    .ups-status.confirmed {
        background: #ECFDF5;
        border: 1px solid #D1FAE5;
        color: #16A34A;
    }

    .ups-status.scheduled {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #B45309;
    }

    .ups-status-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
    }

    .ups-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 13px;
    }

    .ups-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 7px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        color: #64748B;
        font-size: 11px;
        white-space: nowrap;
    }

    .ups-meta-item i { color: var(--ups-blue); font-size: 10px; }
    .ups-meta-item.time i { color: var(--ups-purple); }

    .ups-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: auto;
        padding-top: 14px;
    }

    .ups-guidance {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #94A3B8;
        font-size: 10px;
    }

    .ups-guidance i { color: var(--ups-blue); }

    .ups-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .ups-actions form { margin: 0; }

    .ups-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        height: 36px;
        padding: 0 13px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: .18s ease;
        white-space: nowrap;
        -webkit-tap-highlight-color: transparent;
    }

    .ups-btn-primary {
        background: var(--ups-blue);
        color: #fff !important;
    }

    .ups-btn-primary:hover { background: var(--ups-blue-dark); }

    .ups-btn-join {
        background: #ECFDF5;
        border-color: #D1FAE5;
        color: #15803D !important;
    }

    .ups-btn-join:hover { background: #DCFCE7; }

    .ups-btn-details {
        background: #EFF6FF;
        border-color: #DBEAFE;
        color: var(--ups-blue) !important;
    }

    .ups-btn-details:hover {
        background: var(--ups-blue);
        color: #fff !important;
    }


    /* =========================================================
       EMPTY
    ========================================================= */

    .ups-empty {
        padding: 65px 20px;
        text-align: center;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
    }

    .ups-empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #EFF6FF;
        color: var(--ups-blue);
        font-size: 21px;
    }

    .ups-empty-title {
        margin-bottom: 6px;
        color: #334155;
        font-size: 16px;
        font-weight: 700;
    }

    .ups-empty-text {
        max-width: 420px;
        margin: 0 auto 18px;
        color: #94A3B8;
        font-size: 12px;
        line-height: 1.7;
    }


    /* =========================================================
       CENTER TIP BANNER
    ========================================================= */

    .ups-tip-banner {
        margin-top: 22px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        border-radius: 12px;
        background: linear-gradient(135deg, #EFF6FF, #F5F3FF);
        border: 1px solid #DBEAFE;
    }

    .ups-tip-banner > div:last-child {
        min-width: 0;
    }

    .ups-tip-banner-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fff;
        color: var(--ups-blue);
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .12);
    }

    .ups-tip-banner-title {
        color: #1E293B;
        font-size: 14px;
        font-weight: 700;
    }

    .ups-tip-banner-text {
        margin: 4px 0 0;
        color: #64748B;
        font-size: 12px;
        line-height: 1.65;
    }


    /* =========================================================
       RIGHT SIDEBAR
    ========================================================= */

    .ups-right-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .ups-right-box {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        padding: 18px;
    }

    .ups-right-title {
        margin: 0 0 14px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .ups-benefit {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .ups-benefit:first-of-type { padding-top: 0; }

    .ups-benefit:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .ups-benefit-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF6FF;
        color: var(--ups-blue);
        font-size: 11px;
    }

    .ups-benefit-title {
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
    }

    .ups-benefit-text {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 10px;
        line-height: 1.5;
    }

    .ups-promo {
        background: linear-gradient(135deg, #2563EB, #3B82F6);
        border-radius: 11px;
        padding: 20px;
        color: #fff;
    }

    .ups-promo-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255,255,255,.15);
        margin-bottom: 13px;
    }

    .ups-promo-title {
        margin: 0 0 7px;
        font-size: 16px;
        font-weight: 700;
    }

    .ups-promo-text {
        margin: 0;
        color: #DBEAFE;
        font-size: 11px;
        line-height: 1.65;
    }

    .ups-process {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ups-process-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .ups-process-number {
        width: 23px;
        height: 23px;
        border-radius: 7px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF6FF;
        color: var(--ups-blue);
        font-size: 10px;
        font-weight: 700;
    }

    .ups-process-title {
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    .ups-process-text {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 9.5px;
        line-height: 1.45;
    }

    .ups-past-text {
        margin: 0 0 13px;
        color: #94A3B8;
        font-size: 11px;
        line-height: 1.6;
    }

    .ups-past-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 32px;
        color: #2563EB;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    /* ---------- Laptop / small desktop ---------- */
    @media (max-width: 1150px) {

        .ups-main {
            grid-template-columns: 220px minmax(0, 1fr);
        }

        /* right column moves BELOW, full width, as a tidy grid */
        .ups-right-column {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            align-items: start;
        }

        .ups-hero-inner { gap: 35px; }
    }

    /* ---------- Tablet ---------- */
    @media (max-width: 900px) {

        .ups-hero-inner {
            grid-template-columns: minmax(0, 1fr);
            padding-top: 45px;
        }

        .ups-hero-visual { min-height: 300px; }

        .ups-main {
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        /* Sidebar becomes a compact strip: menu chips + stats.
           (Tips + help card are hidden to save space.) */
        .ups-sidebar {
            padding: 16px;
        }

        .ups-sidebar-heading,
        .ups-side-tips,
        .ups-help-card {
            display: none;
        }

        .ups-side-block {
            padding: 0 0 16px;
            margin-bottom: 16px;
        }

        .ups-side-block:last-of-type {
            border-bottom: 0;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .ups-side-menu .ups-side-title,
        .ups-side-overview .ups-side-title {
            margin-bottom: 9px;
        }

        .ups-side-menu-links {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
        }

        .ups-side-menu-links::-webkit-scrollbar { display: none; }

        .ups-side-menu-links .ups-side-link {
            width: auto;
            flex-shrink: 0;
            margin: 0;
            padding: 10px 14px;
            min-height: 42px;
            border: 1px solid #E2E8F0;
            border-radius: 999px;
            white-space: nowrap;
        }

        .ups-side-menu-links .ups-side-link.active {
            border-color: #BFDBFE;
        }

        .ups-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .ups-stat.wide { grid-column: auto; }
    }

    /* ---------- Large phones ---------- */
    @media (max-width: 650px) {

        .ups-container {
            width: calc(100% - 24px);
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
        }

        .ups-hero-inner { padding: 32px 16px 36px; gap: 24px; }

        .ups-hero-description { font-size: 14px; margin-bottom: 22px; }

        .ups-hero-visual { min-height: 240px; }

        .ups-hero-image { height: 250px; }

        .ups-floating-card-left { left: 0; top: 14px; }

        .ups-floating-card-bottom { left: 0; bottom: 8px; }

        .ups-main { padding: 22px 0 calc(40px + env(safe-area-inset-bottom)); }

        .ups-right-column {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
        }

        .ups-promo { display: none; }

        .ups-empty { padding: 46px 18px; }

        .ups-tip-banner { padding: 16px; gap: 13px; }

        .ups-tip-banner-icon { width: 40px; height: 40px; font-size: 16px; }
    }

    /* ---------- Phones ---------- */
    @media (max-width: 500px) {

        .ups-hero-title { letter-spacing: -.8px; }

        .ups-hero-actions { width: 100%; }

        .ups-hero-btn { flex: 1 1 100%; }

        .ups-hero-visual { min-height: 200px; }

        .ups-hero-image { height: 210px; }

        .ups-floating-card { padding: 8px 10px; font-size: 10.5px; }

        .ups-floating-icon { width: 27px; height: 27px; }

        .ups-stats { gap: 8px; }

        .ups-stat { padding: 10px 6px; }

        .ups-card {
            min-height: 0;
            padding: 14px;
            gap: 12px;
        }

        .ups-avatar {
            width: 44px;
            height: 44px;
            border-radius: 9px;
            font-size: 16px;
        }

        .ups-card-top {
            flex-direction: column;
            gap: 7px;
        }

        .ups-status { align-self: flex-start; }

        .ups-meta { gap: 6px; margin-top: 11px; }

        .ups-card-footer {
            align-items: stretch;
            flex-direction: column;
            padding-top: 13px;
        }

        .ups-guidance { display: none; }

        .ups-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
            justify-content: stretch;
        }

        .ups-actions > * { min-width: 0; }

        .ups-actions form { display: block; }

        .ups-btn {
            height: 44px;
            width: 100%;
            font-size: 12px;
        }

        /* if only one button shows, let it span the row;
           if three show, Details spans full width */
        .ups-actions > :only-child,
        .ups-actions > :last-child:nth-child(odd) {
            grid-column: 1 / -1;
        }
    }

    /* ---------- Small phones ---------- */
    @media (max-width: 380px) {

        .ups-container { width: calc(100% - 16px); }

        .ups-hero-inner { padding: 26px 12px 30px; }

        .ups-hero-title { font-size: 27px; }

        .ups-card { padding: 12px; gap: 10px; }

        .ups-avatar { display: none; }

        .ups-stat-number { font-size: 16px; }

        .ups-stat-label { font-size: 9.5px; }
    }

    /* ---------- Touch devices: no sticky hover lift ---------- */
    @media (hover: none) {

        .ups-card:hover,
        .ups-hero-btn-primary:hover {
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .ups-page * { transition: none !important; }
    }
</style>

<div class="ups-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="ups-hero">

    <div class="ups-hero-inner">

        {{-- LEFT --}}
        <div class="ups-hero-left">

            <div class="ups-hero-badge">
                <i class="fa-regular fa-calendar-days"></i>
                EMPLOYEE MENTORSHIP
            </div>

            <h1 class="ups-hero-title">
                Your Upcoming<br>
                <span>Mentor Sessions</span>
            </h1>

            <p class="ups-hero-description">
                Stay on top of your mentorship journey. View your
                scheduled sessions, confirm your attendance and
                join your mentor when it's time.
            </p>

            <div class="ups-hero-actions">

                <a href="#sessions" class="ups-hero-btn ups-hero-btn-primary">

                    <i class="fa-regular fa-calendar-check"></i>

                    View Sessions

                </a>

                <a href="{{ route('employee.mentors.index') }}"
                   class="ups-hero-btn ups-hero-btn-outline">

                    <i class="fa-solid fa-user-plus"></i>

                    Find a Mentor

                </a>

            </div>

        </div>


        {{-- RIGHT IMAGE --}}
        <div class="ups-hero-visual">

            <img
                src="{{ asset('assets/img/3.webp') }}"
                alt="Upcoming Sessions"
                class="ups-hero-image"
                onerror="this.style.display='none'"
            >


            {{-- FLOATING CARD 1 --}}

            <div class="ups-floating-card ups-floating-card-left">

                <span class="ups-floating-icon ups-floating-blue">

                    <i class="fa-solid fa-user-check"></i>

                </span>

                <span>
                    Expert Mentors
                </span>

            </div>


            {{-- FLOATING CARD 2 --}}

            <div class="ups-floating-card ups-floating-card-bottom">

                <span class="ups-floating-icon ups-floating-green">

                    <i class="fa-solid fa-arrow-trend-up"></i>

                </span>

                <span>
                    Career Growth
                </span>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     MAIN
====================================================== --}}

<div class="ups-container">

    <div class="ups-main">


        {{-- =================================================
             LEFT SIDEBAR
        ================================================== --}}

        <aside class="ups-sidebar">

            <div class="ups-sidebar-heading">

                <i class="fa-regular fa-calendar-check"></i>

                My Sessions

            </div>


            {{-- MENU --}}

            <div class="ups-side-block ups-side-menu">

                <div class="ups-side-title">
                    Menu
                </div>

                <div class="ups-side-menu-links">

                    <a href="{{ url()->current() }}" class="ups-side-link active">

                        <i class="fa-regular fa-calendar"></i>

                        Upcoming Sessions

                    </a>

                    <a href="{{ route('employee.sessions.completed') }}" class="ups-side-link">

                        <i class="fa-solid fa-circle-check"></i>

                        Completed Sessions

                    </a>

                    <a href="{{ route('employee.mentors.index') }}" class="ups-side-link">

                        <i class="fa-solid fa-user-group"></i>

                        Find a Mentor

                    </a>

                    @if (Route::has('employee.mentorship.index'))

                        <a href="{{ route('employee.mentorship.index') }}" class="ups-side-link">

                            <i class="fa-solid fa-handshake"></i>

                            My Mentorship

                        </a>

                    @endif

                </div>

            </div>


            {{-- OVERVIEW --}}

            <div class="ups-side-block ups-side-overview">

                <div class="ups-side-title">
                    Overview
                </div>

                <div class="ups-stats">

                    <div class="ups-stat wide">
                        <div class="ups-stat-number">{{ $totalUpcoming }}</div>
                        <div class="ups-stat-label">Upcoming Sessions</div>
                    </div>

                    <div class="ups-stat green">
                        <div class="ups-stat-number">{{ $confirmedCount }}</div>
                        <div class="ups-stat-label">Confirmed</div>
                    </div>

                    <div class="ups-stat orange">
                        <div class="ups-stat-number">{{ $scheduledCount }}</div>
                        <div class="ups-stat-label">Awaiting</div>
                    </div>

                </div>

            </div>


            {{-- TIPS --}}

            <div class="ups-side-block ups-side-tips">

                <div class="ups-side-title">
                    Session Tips
                </div>

                <div class="ups-tip">
                    <i class="fa-solid fa-circle-check"></i>
                    Confirm your attendance in advance.
                </div>

                <div class="ups-tip">
                    <i class="fa-solid fa-circle-check"></i>
                    Prepare your questions before joining.
                </div>

                <div class="ups-tip">
                    <i class="fa-solid fa-circle-check"></i>
                    Review your previous session notes.
                </div>

            </div>


            {{-- HELP CARD (sticks to bottom) --}}

            <div class="ups-help-card">

                <div class="ups-help-icon">
                    <i class="fa-solid fa-circle-question"></i>
                </div>

                <div class="ups-help-title">
                    Need Another Mentor?
                </div>

                <p class="ups-help-text">
                    Search by skill or technology to find a mentor
                    who matches your career goals.
                </p>

            </div>

        </aside>


        {{-- =================================================
             CENTER
        ================================================== --}}

        <main id="sessions">

            <div class="ups-results-header">

                <h2 class="ups-results-title">

                    Upcoming Sessions

                    <span>
                        · {{ number_format($totalUpcoming) }}
                        {{ Str::plural('session', $totalUpcoming) }}
                    </span>

                </h2>

            </div>


            {{-- TABS --}}

            <div class="ups-tabs">

                <span class="ups-tab active">
                    <i class="fa-regular fa-calendar"></i>
                    Upcoming
                </span>

                <a href="{{ route('employee.sessions.completed') }}" class="ups-tab">
                    <i class="fa-solid fa-circle-check"></i>
                    Completed
                </a>

            </div>


            {{-- SESSION LIST --}}

            @if($sessions->count() > 0)

                <div class="ups-list">

                    @foreach($sessions as $s)

                        @php
                            $dateText = $s->session_date
                                ? $s->session_date->format('d M Y')
                                : \Carbon\Carbon::parse($s->starts_at)->format('d M Y');

                            if ($s->start_time) {
                                $timeText = \Carbon\Carbon::parse($s->start_time)->format('h:i A');
                            } elseif ($s->starts_at) {
                                $timeText = \Carbon\Carbon::parse($s->starts_at)->format('h:i A');
                            } else {
                                $timeText = '—';
                            }

                            $mentorName = $s->mentor->name ?? 'Mentor';
                        @endphp

                        <article class="ups-card">

                            {{-- AVATAR --}}
                            <div class="ups-avatar">
                                {{ strtoupper(substr($mentorName, 0, 1)) }}
                            </div>


                            {{-- BODY --}}
                            <div class="ups-card-body">

                                <div class="ups-card-top">

                                    <div>

                                        <h3 class="ups-topic">
                                            {{ $s->topic }}
                                        </h3>

                                        <div class="ups-mentor-line">
                                            <i class="fa-solid fa-user-tie"></i>
                                            with {{ $mentorName }}
                                        </div>

                                    </div>


                                    @if($s->status === 'confirmed')

                                        <span class="ups-status confirmed">
                                            <span class="ups-status-dot"></span>
                                            Confirmed
                                        </span>

                                    @else

                                        <span class="ups-status scheduled">
                                            <span class="ups-status-dot"></span>
                                            Scheduled
                                        </span>

                                    @endif

                                </div>


                                {{-- META --}}
                                <div class="ups-meta">

                                    <span class="ups-meta-item">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $dateText }}
                                    </span>

                                    <span class="ups-meta-item time">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ $timeText }}
                                    </span>

                                </div>


                                {{-- FOOTER --}}
                                <div class="ups-card-footer">

                                    <span class="ups-guidance">
                                        <i class="fa-solid fa-comments"></i>
                                        1:1 professional guidance
                                    </span>


                                    <div class="ups-actions">

                                        {{-- CONFIRM --}}
                                        @if($s->status === 'scheduled')

                                            <form method="POST"
                                                  action="{{ route('employee.sessions.confirm', $s) }}">

                                                @csrf

                                                <button type="submit" class="ups-btn ups-btn-primary">
                                                    <i class="fa-solid fa-check"></i>
                                                    Confirm
                                                </button>

                                            </form>

                                        @endif


                                        {{-- JOIN --}}
                                        @if($s->meeting_link)

                                            <a href="{{ $s->meeting_link }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="ups-btn ups-btn-join">

                                                <i class="fa-solid fa-video"></i>

                                                Join

                                            </a>

                                        @endif


                                        {{-- DETAILS --}}
                                        <a href="{{ route('employee.sessions.show', $s) }}"
                                           class="ups-btn ups-btn-details">

                                            Details

                                            <i class="fa-solid fa-arrow-right"></i>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="ups-empty">

                    <div class="ups-empty-icon">

                        <i class="fa-regular fa-calendar"></i>

                    </div>

                    <div class="ups-empty-title">

                        No Upcoming Sessions

                    </div>

                    <p class="ups-empty-text">

                        You don't have any sessions scheduled at the moment.
                        Find a mentor and start your mentorship journey to
                        schedule your first session.

                    </p>

                    <a href="{{ route('employee.mentors.index') }}"
                       class="ups-hero-btn ups-hero-btn-primary">

                        <i class="fa-solid fa-user-plus"></i>

                        Find a Mentor

                    </a>

                </div>

            @endif


            {{-- TIP BANNER --}}

            <div class="ups-tip-banner">

                <div class="ups-tip-banner-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <div>

                    <div class="ups-tip-banner-title">
                        Get ready for your next session
                    </div>

                    <p class="ups-tip-banner-text">
                        Review your previous session notes, prepare your questions
                        and make sure you're ready before joining your upcoming
                        mentorship meeting.
                    </p>

                </div>

            </div>

        </main>


        {{-- =================================================
             RIGHT SIDEBAR
        ================================================== --}}

        <aside class="ups-right-column">


            {{-- WHY --}}

            <div class="ups-right-box">

                <h3 class="ups-right-title">
                    Why Attend Sessions?
                </h3>

                <div class="ups-benefit">

                    <div class="ups-benefit-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <div>
                        <div class="ups-benefit-title">Clear Direction</div>
                        <div class="ups-benefit-text">Get guidance based on your goals.</div>
                    </div>

                </div>

                <div class="ups-benefit">

                    <div class="ups-benefit-icon">
                        <i class="fa-regular fa-comments"></i>
                    </div>

                    <div>
                        <div class="ups-benefit-title">Personal Guidance</div>
                        <div class="ups-benefit-text">Discuss your challenges 1:1.</div>
                    </div>

                </div>

                <div class="ups-benefit">

                    <div class="ups-benefit-icon">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>

                    <div>
                        <div class="ups-benefit-title">Career Growth</div>
                        <div class="ups-benefit-text">Build skills and confidence.</div>
                    </div>

                </div>

            </div>


            {{-- PROMO --}}

            <div class="ups-promo">

                <div class="ups-promo-icon">

                    <i class="fa-solid fa-handshake"></i>

                </div>

                <h3 class="ups-promo-title">
                    Make Every Session Count
                </h3>

                <p class="ups-promo-text">
                    Stay consistent with your sessions and apply the
                    guidance you receive to reach your career goals.
                </p>

            </div>


            {{-- PROCESS --}}

            <div class="ups-right-box">

                <h3 class="ups-right-title">
                    How It Works
                </h3>

                <div class="ups-process">

                    <div class="ups-process-item">

                        <div class="ups-process-number">1</div>

                        <div>
                            <div class="ups-process-title">Session Scheduled</div>
                            <div class="ups-process-text">Your mentor sets a date and time.</div>
                        </div>

                    </div>

                    <div class="ups-process-item">

                        <div class="ups-process-number">2</div>

                        <div>
                            <div class="ups-process-title">Confirm Attendance</div>
                            <div class="ups-process-text">Let your mentor know you'll join.</div>
                        </div>

                    </div>

                    <div class="ups-process-item">

                        <div class="ups-process-number">3</div>

                        <div>
                            <div class="ups-process-title">Join the Meeting</div>
                            <div class="ups-process-text">Use the Join button at session time.</div>
                        </div>

                    </div>

                </div>

            </div>


            {{-- COMPLETED --}}

            <div class="ups-right-box">

                <h3 class="ups-right-title">
                    Past Sessions
                </h3>

                <p class="ups-past-text">
                    Review your completed mentorship sessions
                    and revisit what you've learned.
                </p>

                <a href="{{ route('employee.sessions.completed') }}" class="ups-past-link">

                    Completed Sessions

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </aside>

    </div>

</div>


</div>

@endsection