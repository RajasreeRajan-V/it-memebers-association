@extends('layouts.app')

@php($portal = 'employee')

@section('title', 'Find a Mentor')

@section('content')

{{-- =========================================================
FIND A MENTOR PAGE
Job-style UI  |  Fully mobile responsive
Unique CSS prefix: fmn-
========================================================= --}}

<style>
    /* =========================================================
       VARIABLES
    ========================================================= */

    :root {
        --fmn-blue: #2563EB;
        --fmn-blue-dark: #1D4ED8;
        --fmn-blue-soft: #EFF6FF;
        --fmn-purple: #7C3AED;

        --fmn-bg: #FFFFFF;
        --fmn-soft-bg: #F8FAFC;
        --fmn-border: #E2E8F0;

        --fmn-title: #0F172A;
        --fmn-text: #475569;
        --fmn-muted: #94A3B8;

        --fmn-green: #16A34A;
        --fmn-orange: #D97706;

        --fmn-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }


    /* =========================================================
       BASE / MOBILE SAFETY
    ========================================================= */

    .fmn-page,
    .fmn-page *,
    .fmn-page *::before,
    .fmn-page *::after {
        box-sizing: border-box;
    }

    .fmn-page {
        min-height: 100vh;
        background: #fff;
        color: var(--fmn-title);
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    /* Stops double-tap zoom delay on interactive elements */
    .fmn-page a,
    .fmn-page button,
    .fmn-page input {
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
    }

    .fmn-page img {
        max-width: 100%;
    }

    .fmn-container {
        width: min(1320px, calc(100% - 32px));
        margin: 0 auto;
    }


    /* =========================================================
       HERO
    ========================================================= */

    .fmn-hero {
        background: linear-gradient(to bottom, #F5F8FF 0%, #FFFFFF 100%);
        border-bottom: 1px solid #EEF2F7;
        overflow: hidden;
    }

    .fmn-hero-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 58px 24px 55px;

        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 55px;
        align-items: center;
    }

    .fmn-hero-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
    }

    .fmn-hero-badge {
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

    .fmn-hero-badge i {
        font-size: 11px;
    }

    .fmn-hero-title {
        margin: 0 0 15px;
        color: #0F172A;
        font-size: 44px;
        line-height: 1.12;
        font-weight: 700;
        letter-spacing: -1.2px;
        word-break: break-word;
    }

    .fmn-hero-title span {
        color: var(--fmn-blue);
    }

    .fmn-hero-description {
        max-width: 520px;
        margin: 0 0 26px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.75;
    }


    /* =========================================================
       HERO ACTIONS
    ========================================================= */

    .fmn-hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .fmn-hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .fmn-hero-btn-primary {
        background: var(--fmn-blue);
        color: #fff;
        box-shadow: 0 8px 18px rgba(37, 99, 235, .18);
    }

    .fmn-hero-btn-primary:hover {
        background: var(--fmn-blue-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .fmn-hero-btn-outline {
        background: #fff;
        color: #334155;
        border: 1px solid #CBD5E1;
    }

    .fmn-hero-btn-outline:hover {
        border-color: var(--fmn-blue);
        color: var(--fmn-blue);
        background: #fff;
    }


    /* =========================================================
       HERO IMAGE
    ========================================================= */

    .fmn-hero-visual {
        position: relative;
        min-height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
    }

    .fmn-hero-image {
        width: 100%;
        max-width: 500px;
        height: 350px;
        object-fit: contain;
        display: block;
        border-radius: 16px;
    }


    /* =========================================================
       FLOATING HERO CARDS
    ========================================================= */

    .fmn-floating-card {
        position: absolute;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 14px;
        background: #fff;
        border: 1px solid #E8EDF5;
        border-radius: 11px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .09);
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        max-width: calc(100% - 10px);
    }

    .fmn-floating-card-left {
        left: 0;
        top: 60px;
    }

    .fmn-floating-card-bottom {
        left: 5px;
        bottom: 35px;
    }

    .fmn-floating-icon {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .fmn-floating-blue {
        background: #DBEAFE;
        color: #2563EB;
    }

    .fmn-floating-green {
        background: #DCFCE7;
        color: #16A34A;
    }


    /* =========================================================
       MAIN CONTENT
    ========================================================= */

    .fmn-main {
        display: grid;
        grid-template-columns: 250px minmax(0, 1fr) 250px;
        gap: 28px;
        padding: 35px 0 60px;
        align-items: stretch;
    }

    .fmn-center {
        min-width: 0;
    }


    /* =========================================================
       LEFT SIDEBAR  (FULL HEIGHT)
    ========================================================= */

    .fmn-sidebar {
        height: auto;
        align-self: stretch;
        min-width: 0;

        display: flex;
        flex-direction: column;

        background: #fff;
        border: 1px solid var(--fmn-border);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
    }

    .fmn-sidebar-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 15px;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .fmn-sidebar-heading i {
        color: var(--fmn-blue);
        font-size: 13px;
    }


    /* =========================================================
       FILTER SECTION
    ========================================================= */

    .fmn-filter-section {
        padding: 17px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .fmn-filter-title {
        margin-bottom: 10px;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
    }

    .fmn-filter-link {
        display: flex;
        align-items: center;
        gap: 9px;
        width: 100%;
        padding: 8px 9px;
        border-radius: 7px;
        color: #64748B;
        font-size: 12.5px;
        font-weight: 500;
        text-decoration: none;
        transition: .18s ease;
    }

    .fmn-filter-link:hover {
        background: #F8FAFC;
        color: var(--fmn-blue);
    }

    .fmn-filter-link.active {
        background: #EFF6FF;
        color: var(--fmn-blue);
        font-weight: 600;
    }

    .fmn-filter-link i {
        width: 15px;
        text-align: center;
    }


    /* =========================================================
       SIDEBAR SEARCH
    ========================================================= */

    .fmn-side-search {
        position: relative;
    }

    .fmn-side-search i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 11px;
        pointer-events: none;
    }

    .fmn-side-search input {
        width: 100%;
        height: 38px;
        padding: 0 10px 0 31px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        outline: none;
        color: #334155;
        font-size: 12px;
        background: #fff;
        -webkit-appearance: none;
        appearance: none;
    }

    .fmn-side-search input:focus {
        border-color: var(--fmn-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
    }


    /* =========================================================
       SIDEBAR LINKS
    ========================================================= */

    .fmn-side-links {
        padding-top: 17px;
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .fmn-side-link {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px;
        border-radius: 7px;
        text-decoration: none;
        color: #64748B;
        font-size: 12px;
        font-weight: 500;
    }

    .fmn-side-link:hover {
        background: #F8FAFC;
        color: var(--fmn-blue);
    }

    .fmn-side-link i {
        width: 15px;
        color: #94A3B8;
    }


    /* =========================================================
       CENTER HEADER
    ========================================================= */

    .fmn-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 16px;
    }

    .fmn-results-title {
        margin: 0;
        color: #64748B;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
    }

    .fmn-results-title span {
        color: #94A3B8;
        font-weight: 500;
        text-transform: none;
        letter-spacing: normal;
    }


    /* =========================================================
       SEARCH BAR
    ========================================================= */

    .fmn-search-wrapper {
        margin-bottom: 17px;
        padding: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .035);
    }

    .fmn-search-inner {
        position: relative;
        flex: 1;
        min-width: 0;
    }

    .fmn-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 12px;
        pointer-events: none;
    }

    .fmn-search-input {
        width: 100%;
        height: 40px;
        padding: 0 12px 0 36px;
        border: 0;
        outline: none;
        color: #334155;
        font-size: 13px;
        background: transparent;
        -webkit-appearance: none;
        appearance: none;
        border-radius: 8px;
        text-overflow: ellipsis;
    }

    .fmn-search-input::placeholder {
        color: #94A3B8;
    }

    .fmn-search-btn {
        height: 40px;
        padding: 0 19px;
        border: 0;
        border-radius: 8px;
        background: var(--fmn-blue);
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
        flex-shrink: 0;
    }

    .fmn-search-btn:hover {
        background: var(--fmn-blue-dark);
    }


    /* =========================================================
       MOBILE QUICK FILTERS (shown only on small screens)
    ========================================================= */

    .fmn-mobile-filters {
        display: none;
        gap: 8px;
        margin: 0 0 16px;
        padding: 2px 2px 6px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .fmn-mobile-filters::-webkit-scrollbar {
        display: none;
    }

    .fmn-mobile-filters .fmn-chip {
        flex-shrink: 0;
        white-space: nowrap;
        padding: 8px 14px;
        font-size: 12px;
    }

    .fmn-mobile-filters .fmn-chip.active {
        background: var(--fmn-blue);
        border-color: var(--fmn-blue);
        color: #fff;
    }


    /* =========================================================
       TABS
    ========================================================= */

    .fmn-tabs {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 17px;
    }

    .fmn-tab {
        display: inline-flex;
        padding: 0 0 11px;
        color: var(--fmn-blue);
        border-bottom: 2px solid var(--fmn-blue);
        font-size: 13px;
        font-weight: 600;
    }


    /* =========================================================
       MENTOR CARD
    ========================================================= */

    .fmn-mentor-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .fmn-mentor-card {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        min-height: 176px;
        padding: 17px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        transition: .18s ease;
        cursor: pointer;
    }

    .fmn-mentor-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 7px 22px rgba(15, 23, 42, .06);
        transform: translateY(-1px);
    }


    /* =========================================================
       AVATAR
    ========================================================= */

    .fmn-avatar {
        width: 54px;
        height: 54px;
        flex-shrink: 0;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background: linear-gradient(135deg, #2563EB, #7C3AED);
        color: #fff;
        font-size: 18px;
        font-weight: 700;
    }

    .fmn-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }


    /* =========================================================
       MENTOR BODY
    ========================================================= */

    .fmn-mentor-body {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .fmn-mentor-top {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .fmn-mentor-top > div:first-child {
        min-width: 0;
    }

    .fmn-mentor-name {
        margin: 0;
        color: #0F172A;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .fmn-mentor-role {
        margin-top: 3px;
        color: #64748B;
        font-size: 11.5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }


    /* =========================================================
       AVAILABLE BADGE
    ========================================================= */

    .fmn-available {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        gap: 5px;
        flex-shrink: 0;
        padding: 4px 8px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #D1FAE5;
        color: #16A34A;
        font-size: 9.5px;
        font-weight: 700;
    }

    .fmn-available-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #16A34A;
    }


    /* =========================================================
       MENTOR META
    ========================================================= */

    .fmn-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px 14px;
        margin-top: 12px;
        color: #64748B;
        font-size: 11px;
    }

    .fmn-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .fmn-meta-item i {
        color: #94A3B8;
        font-size: 10px;
    }


    /* =========================================================
       EXPERTISE
    ========================================================= */

    .fmn-expertise {
        margin-top: 11px;
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .fmn-expertise-label {
        color: #94A3B8;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        flex-shrink: 0;
    }

    .fmn-expertise-text {
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        min-width: 0;
    }


    /* =========================================================
       CARD FOOTER
    ========================================================= */

    .fmn-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: auto;
        padding-top: 13px;
    }

    .fmn-guidance {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #94A3B8;
        font-size: 10px;
    }

    .fmn-guidance i {
        color: var(--fmn-blue);
    }

    .fmn-profile-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 125px;
        height: 36px;
        padding: 0 13px;
        border-radius: 8px;
        background: var(--fmn-blue);
        color: #fff !important;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        transition: .18s ease;
    }

    .fmn-profile-btn:hover {
        background: var(--fmn-blue-dark);
        color: #fff !important;
    }


    /* =========================================================
       SIDEBAR EXTRA SECTIONS
    ========================================================= */

    .fmn-chip-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .fmn-chip {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 999px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        text-decoration: none;
        transition: .18s ease;
    }

    .fmn-chip:hover {
        background: #EFF6FF;
        border-color: #BFDBFE;
        color: var(--fmn-blue);
    }

    .fmn-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .fmn-stat {
        padding: 12px 10px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        text-align: center;
    }

    .fmn-stat-number {
        color: var(--fmn-blue);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.2;
    }

    .fmn-stat-label {
        margin-top: 3px;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 500;
    }

    .fmn-tip {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 7px 0;
        color: #64748B;
        font-size: 11.5px;
        line-height: 1.55;
    }

    .fmn-tip i {
        margin-top: 3px;
        color: var(--fmn-green);
        font-size: 11px;
        flex-shrink: 0;
    }

    .fmn-help-card {
        margin-top: auto;
        padding: 16px;
        border-radius: 11px;
        background: linear-gradient(135deg, #EFF6FF, #F5F3FF);
        border: 1px solid #DBEAFE;
    }

    .fmn-help-card-icon {
        width: 34px;
        height: 34px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #fff;
        color: var(--fmn-blue);
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, .12);
    }

    .fmn-help-card-title {
        color: #1E293B;
        font-size: 13px;
        font-weight: 700;
    }

    .fmn-help-card-text {
        margin: 5px 0 0;
        color: #64748B;
        font-size: 11px;
        line-height: 1.6;
    }

    .fmn-sidebar-block {
        padding: 17px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .fmn-sidebar-block:last-of-type {
        border-bottom: 0;
    }


    /* =========================================================
       CENTER TIP BANNER
    ========================================================= */

    .fmn-tip-banner {
        margin-top: 22px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        border-radius: 12px;
        background: linear-gradient(135deg, #EFF6FF, #F5F3FF);
        border: 1px solid #DBEAFE;
    }

    .fmn-tip-banner-icon {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fff;
        color: var(--fmn-blue);
        font-size: 18px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, .12);
    }

    .fmn-tip-banner-title {
        color: #1E293B;
        font-size: 14px;
        font-weight: 700;
    }

    .fmn-tip-banner-text {
        margin: 4px 0 0;
        color: #64748B;
        font-size: 12px;
        line-height: 1.65;
    }


    /* =========================================================
       RIGHT SIDEBAR
    ========================================================= */

    .fmn-right-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

    .fmn-right-box {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        padding: 18px;
    }

    .fmn-right-title {
        margin: 0 0 14px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .fmn-right-note {
        margin: 0 0 13px;
        color: #94A3B8;
        font-size: 11px;
        line-height: 1.6;
    }

    .fmn-right-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #2563EB;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
    }


    /* =========================================================
       BENEFITS
    ========================================================= */

    .fmn-benefit {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .fmn-benefit:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .fmn-benefit:first-child {
        padding-top: 0;
    }

    .fmn-benefit-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF6FF;
        color: var(--fmn-blue);
        font-size: 11px;
    }

    .fmn-benefit-title {
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
    }

    .fmn-benefit-text {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 10px;
        line-height: 1.5;
    }


    /* =========================================================
       BLUE PROMO
    ========================================================= */

    .fmn-promo {
        background: linear-gradient(135deg, #2563EB, #3B82F6);
        border-radius: 11px;
        padding: 20px;
        color: #fff;
    }

    .fmn-promo-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255,255,255,.15);
        margin-bottom: 13px;
    }

    .fmn-promo-title {
        margin: 0 0 7px;
        font-size: 16px;
        font-weight: 700;
    }

    .fmn-promo-text {
        margin: 0;
        color: #DBEAFE;
        font-size: 11px;
        line-height: 1.65;
    }


    /* =========================================================
       PROCESS
    ========================================================= */

    .fmn-process {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .fmn-process-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .fmn-process-number {
        width: 23px;
        height: 23px;
        border-radius: 7px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF6FF;
        color: var(--fmn-blue);
        font-size: 10px;
        font-weight: 700;
    }

    .fmn-process-title {
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    .fmn-process-text {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 9.5px;
        line-height: 1.45;
    }


    /* =========================================================
       PAGINATION
    ========================================================= */

    .fmn-pagination {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        overflow-x: auto;
        max-width: 100%;
    }


    /* =========================================================
       EMPTY
    ========================================================= */

    .fmn-empty {
        padding: 65px 20px;
        text-align: center;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
    }

    .fmn-empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #EFF6FF;
        color: var(--fmn-blue);
        font-size: 21px;
    }

    .fmn-empty-title {
        margin-bottom: 6px;
        color: #334155;
        font-size: 16px;
        font-weight: 700;
    }

    .fmn-empty-text {
        max-width: 400px;
        margin: 0 auto;
        color: #94A3B8;
        font-size: 12px;
        line-height: 1.7;
    }


    /* =========================================================
       RESPONSIVE ¡ª LARGE TABLET / SMALL LAPTOP
    ========================================================= */

    @media (max-width: 1150px) {

        .fmn-main {
            grid-template-columns: 220px minmax(0, 1fr);
        }

        .fmn-right-column {
            display: none;
        }

        .fmn-hero-inner {
            gap: 35px;
        }
    }


    /* =========================================================
       RESPONSIVE ¡ª TABLET / MOBILE
       NOTE: inputs use 16px here so iOS Safari / Android Chrome
       do NOT auto-zoom the page when a field is focused.
    ========================================================= */

    @media (max-width: 900px) {

        .fmn-hero-inner {
            grid-template-columns: 1fr;
            padding: 45px 20px 40px;
            gap: 28px;
        }

        .fmn-hero-visual {
            min-height: 300px;
        }

        .fmn-hero-image {
            margin: 0 auto;
        }

        .fmn-main {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .fmn-sidebar {
            display: none;
        }

        .fmn-mobile-filters {
            display: flex;
        }

        /* --- ZOOM FIX: 16px minimum on every input --- */
        .fmn-search-input,
        .fmn-side-search input {
            font-size: 16px;
        }

        .fmn-search-input {
            height: 44px;
        }

        .fmn-search-btn {
            height: 44px;
            font-size: 13px;
        }

        .fmn-search-wrapper {
            border-radius: 12px;
        }
    }


    /* =========================================================
       RESPONSIVE ¡ª MOBILE
    ========================================================= */

    @media (max-width: 650px) {

        .fmn-container {
            width: calc(100% - 24px);
        }

        .fmn-hero-inner {
            padding: 34px 16px 32px;
        }

        .fmn-hero-title {
            font-size: 32px;
            letter-spacing: -0.8px;
        }

        .fmn-hero-title br {
            display: none;
        }

        .fmn-hero-description {
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .fmn-hero-visual {
            min-height: 240px;
        }

        .fmn-hero-image {
            height: 250px;
        }

        .fmn-floating-card-left {
            left: 0;
            top: 20px;
        }

        .fmn-floating-card-bottom {
            left: 0;
            bottom: 10px;
        }

        .fmn-main {
            padding: 22px 0 40px;
        }

        .fmn-results-header {
            margin-bottom: 12px;
        }

        .fmn-search-wrapper {
            width: 100%;
            padding: 5px;
        }

        .fmn-search-btn {
            padding: 0 16px;
        }

        .fmn-tip-banner {
            padding: 16px;
            gap: 12px;
            align-items: flex-start;
        }

        .fmn-tip-banner-icon {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .fmn-empty {
            padding: 45px 16px;
        }
    }


    /* =========================================================
       RESPONSIVE ¡ª SMALL MOBILE
    ========================================================= */

    @media (max-width: 500px) {

        .fmn-hero-title {
            font-size: 28px;
        }

        .fmn-hero-actions {
            width: 100%;
        }

        .fmn-hero-btn {
            flex: 1;
            padding: 0 12px;
        }

        .fmn-hero-visual {
            min-height: 200px;
        }

        .fmn-hero-image {
            height: 210px;
        }

        .fmn-floating-card {
            padding: 8px 10px;
            font-size: 10px;
        }

        .fmn-floating-icon {
            width: 27px;
            height: 27px;
        }

        /* Mentor card: avatar + name on one row, rest full width */
        .fmn-mentor-card {
            flex-direction: column;
            min-height: 0;
            padding: 14px;
            gap: 12px;
        }

        .fmn-mentor-card:hover {
            transform: none;
        }

        .fmn-avatar {
            width: 46px;
            height: 46px;
            border-radius: 9px;
        }

        .fmn-mentor-body {
            width: 100%;
        }

        .fmn-mentor-top {
            flex-direction: column;
            gap: 8px;
        }

        .fmn-mentor-role {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            line-height: 1.5;
        }

        .fmn-meta {
            gap: 6px 12px;
            font-size: 11.5px;
        }

        .fmn-expertise {
            align-items: flex-start;
            flex-direction: column;
            gap: 3px;
        }

        .fmn-expertise-text {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            line-height: 1.55;
            font-size: 12px;
        }

        .fmn-card-footer {
            align-items: stretch;
            flex-direction: column;
            padding-top: 14px;
        }

        .fmn-profile-btn {
            width: 100%;
            height: 42px;
            font-size: 12px;
        }

        .fmn-guidance {
            display: none;
        }

        .fmn-tip-banner-title {
            font-size: 13px;
        }
    }


    /* =========================================================
       RESPONSIVE ¡ª VERY SMALL PHONES
    ========================================================= */

    @media (max-width: 360px) {

        .fmn-hero-title {
            font-size: 25px;
        }

        .fmn-hero-btn {
            font-size: 12px;
        }

        .fmn-search-btn {
            padding: 0 12px;
        }

        .fmn-tip-banner {
            flex-direction: column;
        }
    }
</style>

<div class="fmn-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="fmn-hero">

    <div class="fmn-hero-inner">

        {{-- LEFT --}}
        <div class="fmn-hero-left">

            <div class="fmn-hero-badge">
                <i class="fa-solid fa-user-group"></i>
                EMPLOYEE MENTORSHIP
            </div>

            <h1 class="fmn-hero-title">
                Find the Right Mentor,<br>
                <span>Grow Your Career</span>
            </h1>

            <p class="fmn-hero-description">
                Connect with experienced professionals who can guide you
                through career growth, technical skills, projects,
                interviews and your professional journey.
            </p>

            <div class="fmn-hero-actions">

                <a href="#fmn-mentors"
                   class="fmn-hero-btn fmn-hero-btn-primary">

                    <i class="fa-solid fa-user-group"></i>

                    Browse Mentors

                </a>

                @if (Route::has('employee.sessions.upcoming'))

                    <a href="{{ route('employee.sessions.upcoming') }}"
                       class="fmn-hero-btn fmn-hero-btn-outline">

                        <i class="fa-regular fa-calendar-check"></i>

                        My Sessions

                    </a>

                @endif

            </div>

        </div>


        {{-- RIGHT IMAGE --}}
        <div class="fmn-hero-visual">

            {{-- Change 1.png to your image filename --}}

            <img
                src="{{ asset('assets/img/1.webp') }}"
                alt="Find a Mentor"
                class="fmn-hero-image"
                onerror="this.style.display='none'"
            >


            {{-- FLOATING CARD 1 --}}

            <div class="fmn-floating-card fmn-floating-card-left">

                <span class="fmn-floating-icon fmn-floating-blue">

                    <i class="fa-solid fa-user-check"></i>

                </span>

                <span>
                    Experienced Mentors
                </span>

            </div>


            {{-- FLOATING CARD 2 --}}

            <div class="fmn-floating-card fmn-floating-card-bottom">

                <span class="fmn-floating-icon fmn-floating-green">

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

<div class="fmn-container">

    <div class="fmn-main">


        {{-- =================================================
             LEFT FILTER SIDEBAR (desktop / tablet only)
        ================================================== --}}

        <aside class="fmn-sidebar">

            <div class="fmn-sidebar-heading">

                <i class="fa-solid fa-sliders"></i>

                Mentor Filters

            </div>


            {{-- SEARCH --}}

            <div class="fmn-filter-section">

                <div class="fmn-filter-title">
                    Search
                </div>

                <form method="GET"
                      action="{{ url()->current() }}#fmn-mentors">

                    <div class="fmn-side-search">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="skill"
                            value="{{ request('skill') }}"
                            placeholder="Search skills..."
                        >

                    </div>

                </form>

            </div>


            {{-- QUICK FILTERS --}}

            <div class="fmn-filter-section">

                <div class="fmn-filter-title">
                    Explore
                </div>

                <a href="{{ url()->current() }}#fmn-mentors"
                   class="fmn-filter-link {{ !request('skill') ? 'active' : '' }}">

                    <i class="fa-solid fa-users"></i>

                    All Mentors

                </a>

                <a href="{{ url()->current() }}?skill=Laravel#fmn-mentors"
                   class="fmn-filter-link {{ request('skill') === 'Laravel' ? 'active' : '' }}">

                    <i class="fa-brands fa-laravel"></i>

                    Laravel

                </a>

                <a href="{{ url()->current() }}?skill=React#fmn-mentors"
                   class="fmn-filter-link {{ request('skill') === 'React' ? 'active' : '' }}">

                    <i class="fa-brands fa-react"></i>

                    React

                </a>

                <a href="{{ url()->current() }}?skill=PHP#fmn-mentors"
                   class="fmn-filter-link {{ request('skill') === 'PHP' ? 'active' : '' }}">

                    <i class="fa-brands fa-php"></i>

                    PHP

                </a>

                <a href="{{ url()->current() }}?skill=Data Analytics#fmn-mentors"
                   class="fmn-filter-link {{ request('skill') === 'Data Analytics' ? 'active' : '' }}">

                    <i class="fa-solid fa-chart-line"></i>

                    Data Analytics

                </a>

            </div>


            {{-- NAVIGATION --}}

            <div class="fmn-side-links">

                @if (Route::has('employee.sessions.upcoming'))

                    <a href="{{ route('employee.sessions.upcoming') }}"
                       class="fmn-side-link">

                        <i class="fa-regular fa-calendar-check"></i>

                        My Sessions

                    </a>

                @endif


                @if (Route::has('employee.mentorship.index'))

                    <a href="{{ route('employee.mentorship.index') }}"
                       class="fmn-side-link">

                        <i class="fa-solid fa-handshake"></i>

                        My Mentorship

                    </a>

                @endif

            </div>


            {{-- POPULAR SKILLS --}}

            <div class="fmn-sidebar-block">

                <div class="fmn-filter-title">
                    Popular Skills
                </div>

                <div class="fmn-chip-wrap">
                    <a href="{{ url()->current() }}?skill=Python#fmn-mentors" class="fmn-chip">Python</a>
                    <a href="{{ url()->current() }}?skill=JavaScript#fmn-mentors" class="fmn-chip">JavaScript</a>
                    <a href="{{ url()->current() }}?skill=Node.js#fmn-mentors" class="fmn-chip">Node.js</a>
                    <a href="{{ url()->current() }}?skill=Java#fmn-mentors" class="fmn-chip">Java</a>
                    <a href="{{ url()->current() }}?skill=UI/UX#fmn-mentors" class="fmn-chip">UI/UX</a>
                    <a href="{{ url()->current() }}?skill=DevOps#fmn-mentors" class="fmn-chip">DevOps</a>
                    <a href="{{ url()->current() }}?skill=Developer#fmn-mentors" class="fmn-chip">Developer</a>
                </div>

            </div>


            {{-- QUICK STATS --}}

            <div class="fmn-sidebar-block">

                <div class="fmn-filter-title">
                    Quick Stats
                </div>

                <div class="fmn-stats">

                    <div class="fmn-stat">
                        <div class="fmn-stat-number">{{ number_format($mentors->total()) }}</div>
                        <div class="fmn-stat-label">Mentors</div>
                    </div>

                    <div class="fmn-stat">
                        <div class="fmn-stat-number">1:1</div>
                        <div class="fmn-stat-label">Guidance</div>
                    </div>

                </div>

            </div>


            {{-- HELP CARD (sticks to bottom) --}}

            <div class="fmn-help-card">

                <div class="fmn-help-card-icon">
                    <i class="fa-solid fa-circle-question"></i>
                </div>

                <div class="fmn-help-card-title">
                    Need Help Choosing?
                </div>

                <p class="fmn-help-card-text">
                    Search by skill or technology to quickly find a mentor
                    who matches your career goals.
                </p>

            </div>

        </aside>


        {{-- =================================================
             CENTER
        ================================================== --}}

        <main id="fmn-mentors" class="fmn-center">

            <div class="fmn-results-header">

                <h2 class="fmn-results-title">

                    Available Mentors

                    <span>
                        &middot; {{ number_format($mentors->total()) }}
                        {{ Str::plural('mentor', $mentors->total()) }}
                    </span>

                </h2>

            </div>


            {{-- SEARCH BAR --}}

            <form
                method="GET"
                action="{{ url()->current() }}#fmn-mentors"
                class="fmn-search-wrapper"
            >

                <div class="fmn-search-inner">

                    <i class="fa-solid fa-magnifying-glass fmn-search-icon"></i>

                    <input
                        type="search"
                        name="skill"
                        value="{{ request('skill') }}"
                        placeholder="Search by skill or expertise..."
                        class="fmn-search-input"
                        autocomplete="off"
                        enterkeyhint="search"
                    >

                </div>

                <button type="submit"
                        class="fmn-search-btn">

                    Search

                </button>

            </form>


            {{-- MOBILE QUICK FILTERS (swipe left / right) --}}

            <div class="fmn-mobile-filters">

                <a href="{{ url()->current() }}#fmn-mentors"
                   class="fmn-chip {{ !request('skill') ? 'active' : '' }}">All</a>

                @foreach (['Laravel', 'React', 'PHP', 'Data Analytics', 'Python', 'JavaScript', 'Node.js', 'Java', 'UI/UX', 'DevOps'] as $fmnSkill)

                    <a href="{{ url()->current() }}?skill={{ urlencode($fmnSkill) }}#fmn-mentors"
                       class="fmn-chip {{ request('skill') === $fmnSkill ? 'active' : '' }}">{{ $fmnSkill }}</a>

                @endforeach

            </div>


            {{-- TABS --}}

            <div class="fmn-tabs">

                <div class="fmn-tab">
                    All Mentors
                </div>

            </div>


            {{-- MENTOR LIST --}}

            @if($mentors->count())

                <div class="fmn-mentor-list">

                    @foreach($mentors as $mentor)

                        <article class="fmn-mentor-card">


                            {{-- AVATAR --}}

                            <div class="fmn-avatar">

                                @if($mentor->mentorRegistration->profile_photo ?? null)

                                    <img
                                        src="{{ tln_media_url($mentor->mentorRegistration->profile_photo) }}"
                                        alt="{{ $mentor->name }}"
                                        loading="lazy"
                                    >

                                @else

                                    {{ strtoupper(substr($mentor->name, 0, 1)) }}

                                @endif

                            </div>


                            {{-- BODY --}}

                            <div class="fmn-mentor-body">

                                <div class="fmn-mentor-top">

                                    <div>

                                        <h3 class="fmn-mentor-name">
                                            {{ $mentor->name }}
                                        </h3>

                                        <div class="fmn-mentor-role">

                                            {{ $mentor->mentorRegistration->designation ?? 'Mentor' }}

                                            @if($mentor->mentorRegistration->company ?? null)

                                                &middot; {{ $mentor->mentorRegistration->company }}

                                            @endif

                                        </div>

                                    </div>


                                    <span class="fmn-available">

                                        <span class="fmn-available-dot"></span>

                                        Available

                                    </span>

                                </div>


                                {{-- META --}}

                                <div class="fmn-meta">

                                    <span class="fmn-meta-item">

                                        <i class="fa-solid fa-clock"></i>

                                        {{ $mentor->mentorRegistration->years_of_experience ?? 0 }}
                                        years experience

                                    </span>


                                    <span class="fmn-meta-item">

                                        <i class="fa-solid fa-users"></i>

                                        {{ $mentor->active_mentees_count ?? 0 }}
                                        active mentees

                                    </span>


                                    <span class="fmn-meta-item">

                                        <i class="fa-solid fa-circle-check"></i>

                                        Verified mentor

                                    </span>

                                </div>


                                {{-- EXPERTISE --}}

                                <div class="fmn-expertise">

                                    <span class="fmn-expertise-label">
                                        Expertise
                                    </span>

                                    <span class="fmn-expertise-text">

                                        {{ $mentor->mentorRegistration->expertise ?? 'General career guidance' }}

                                    </span>

                                </div>


                                {{-- FOOTER --}}

                                <div class="fmn-card-footer">

                                    <span class="fmn-guidance">

                                        <i class="fa-solid fa-comments"></i>

                                        1:1 professional guidance

                                    </span>


                                    <a
                                        href="{{ route('employee.mentors.show', $mentor) }}"
                                        class="fmn-profile-btn"
                                    >

                                        View Profile

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>


                {{-- PAGINATION --}}

                @if($mentors->hasPages())

                    <div class="fmn-pagination">

                        {{ $mentors->links() }}

                    </div>

                @endif


            @else

                <div class="fmn-empty">

                    <div class="fmn-empty-icon">

                        <i class="fa-solid fa-user-group"></i>

                    </div>

                    <div class="fmn-empty-title">

                        No Mentors Found

                    </div>

                    <p class="fmn-empty-text">

                        We couldn't find any mentors matching your search.
                        Try another skill or clear the search to explore
                        all available mentors.

                    </p>

                </div>

            @endif



            {{-- TIP BANNER --}}

            <div class="fmn-tip-banner">

                <div class="fmn-tip-banner-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <div>

                    <div class="fmn-tip-banner-title">
                        Get the most from your mentorship
                    </div>

                    <p class="fmn-tip-banner-text">
                        Be clear about what you want to learn, come prepared
                        to every session, and apply the advice you receive.
                        Consistent 1:1 guidance is the fastest way to grow.
                    </p>

                </div>

            </div>

        </main>


        {{-- =================================================
             RIGHT SIDEBAR
        ================================================== --}}

        <aside class="fmn-right-column">


            {{-- BENEFITS --}}

            <div class="fmn-right-box">

                <h3 class="fmn-right-title">
                    Why Find a Mentor?
                </h3>


                <div class="fmn-benefit">

                    <div class="fmn-benefit-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <div>

                        <div class="fmn-benefit-title">
                            Clear Career Direction
                        </div>

                        <div class="fmn-benefit-text">
                            Get guidance based on your goals.
                        </div>

                    </div>

                </div>


                <div class="fmn-benefit">

                    <div class="fmn-benefit-icon">
                        <i class="fa-solid fa-code"></i>
                    </div>

                    <div>

                        <div class="fmn-benefit-title">
                            Build Technical Skills
                        </div>

                        <div class="fmn-benefit-text">
                            Learn from practical professional experience.
                        </div>

                    </div>

                </div>


                <div class="fmn-benefit">

                    <div class="fmn-benefit-icon">
                        <i class="fa-solid fa-comments"></i>
                    </div>

                    <div>

                        <div class="fmn-benefit-title">
                            Personal Guidance
                        </div>

                        <div class="fmn-benefit-text">
                            Discuss your challenges through 1:1 sessions.
                        </div>

                    </div>

                </div>


                <div class="fmn-benefit">

                    <div class="fmn-benefit-icon">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>

                    <div>

                        <div class="fmn-benefit-title">
                            Career Growth
                        </div>

                        <div class="fmn-benefit-text">
                            Work towards your professional goals.
                        </div>

                    </div>

                </div>

            </div>


            {{-- PROMO --}}

            <div class="fmn-promo">

                <div class="fmn-promo-icon">

                    <i class="fa-solid fa-handshake"></i>

                </div>

                <h3 class="fmn-promo-title">
                    Start Your Mentorship
                </h3>

                <p class="fmn-promo-text">
                    Find a mentor whose experience matches your interests
                    and start building a meaningful professional connection.
                </p>

            </div>


            {{-- PROCESS --}}

            <div class="fmn-right-box">

                <h3 class="fmn-right-title">
                    How It Works
                </h3>


                <div class="fmn-process">

                    <div class="fmn-process-item">

                        <div class="fmn-process-number">
                            1
                        </div>

                        <div>

                            <div class="fmn-process-title">
                                Find a Mentor
                            </div>

                            <div class="fmn-process-text">
                                Search mentors by expertise.
                            </div>

                        </div>

                    </div>


                    <div class="fmn-process-item">

                        <div class="fmn-process-number">
                            2
                        </div>

                        <div>

                            <div class="fmn-process-title">
                                View Profile
                            </div>

                            <div class="fmn-process-text">
                                Review experience and expertise.
                            </div>

                        </div>

                    </div>


                    <div class="fmn-process-item">

                        <div class="fmn-process-number">
                            3
                        </div>

                        <div>

                            <div class="fmn-process-title">
                                Request Mentorship
                            </div>

                            <div class="fmn-process-text">
                                Connect and start your mentorship journey.
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- SESSIONS --}}

            @if (Route::has('employee.sessions.upcoming'))

                <div class="fmn-right-box">

                    <h3 class="fmn-right-title">
                        Already Have a Mentor?
                    </h3>

                    <p class="fmn-right-note">
                        Manage your upcoming mentorship sessions
                        and continue your learning journey.
                    </p>

                    <a
                        href="{{ route('employee.sessions.upcoming') }}"
                        class="fmn-right-link"
                    >

                        View My Sessions

                        <i class="fa-solid fa-arrow-right"></i>

                    </a>

                </div>

            @endif

        </aside>

    </div>

</div>


</div>

@endsection