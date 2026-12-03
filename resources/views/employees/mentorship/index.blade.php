@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', 'My Mentorship')



@section('content')

@php
    /* status => [css class, short label, long label, icon] */
    $statusMap = [
        'pending'        => ['pending',  'Pending',  'Pending',            'fa-solid fa-hourglass-half'],
        'accepted'       => ['accepted', 'Accepted', 'Accepted',           'fa-solid fa-check'],
        'rejected'       => ['rejected', 'Rejected', 'Rejected',           'fa-solid fa-xmark'],
        'time_suggested' => ['time',     'New Time', 'New Time Suggested', 'fa-regular fa-clock'],
        'cancelled'      => ['cancelled','Cancelled','Cancelled',          'fa-solid fa-ban'],
    ];

    $totalRequests   = $requests->count();
    $pendingRequests = $requests->where('status', 'pending')->count();
    $sessionsCount   = ($sessionHistory ?? null) ? $sessionHistory->count() : 0;
@endphp

{{-- =========================================================
MY MENTORSHIP PAGE
Same UI as "Find a Mentor" page  |  Fully mobile responsive
Unique CSS prefix: mym-
========================================================= --}}

<style>
    /* =========================================================
       VARIABLES
    ========================================================= */

    :root {
        --mym-blue: #2563EB;
        --mym-blue-dark: #1D4ED8;
        --mym-blue-soft: #EFF6FF;
        --mym-purple: #7C3AED;
        --mym-border: #E2E8F0;
        --mym-title: #0F172A;
        --mym-green: #16A34A;
        --mym-red: #DC2626;
        --mym-orange: #D97706;
    }


    /* =========================================================
       BASE / MOBILE SAFETY
    ========================================================= */

    .mym-page,
    .mym-page *,
    .mym-page *::before,
    .mym-page *::after {
        box-sizing: border-box;
    }

    .mym-page {
        min-height: 100vh;
        background: #fff;
        color: var(--mym-title);
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .mym-page a,
    .mym-page button {
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
    }

    .mym-page img {
        max-width: 100%;
    }

    .mym-container {
        width: min(1320px, calc(100% - 32px));
        margin: 0 auto;
    }


    /* =========================================================
       HERO
    ========================================================= */

    .mym-hero {
        background: linear-gradient(to bottom, #F5F8FF 0%, #FFFFFF 100%);
        border-bottom: 1px solid #EEF2F7;
        overflow: hidden;
    }

    .mym-hero-inner {
        max-width: 1180px;
        margin: 0 auto;
        padding: 58px 24px 55px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 55px;
        align-items: center;
    }

    .mym-hero-left {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        min-width: 0;
    }

    .mym-hero-badge {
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

    .mym-hero-badge i { font-size: 11px; }

    .mym-hero-title {
        margin: 0 0 15px;
        color: #0F172A;
        font-size: 44px;
        line-height: 1.12;
        font-weight: 700;
        letter-spacing: -1.2px;
        word-break: break-word;
    }

    .mym-hero-title span { color: var(--mym-blue); }

    .mym-hero-description {
        max-width: 520px;
        margin: 0 0 26px;
        color: #64748B;
        font-size: 15px;
        line-height: 1.75;
    }

    .mym-hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .mym-hero-btn {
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

    .mym-hero-btn-primary {
        background: var(--mym-blue);
        color: #fff;
        box-shadow: 0 8px 18px rgba(37, 99, 235, .18);
    }

    .mym-hero-btn-primary:hover {
        background: var(--mym-blue-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .mym-hero-btn-outline {
        background: #fff;
        color: #334155;
        border: 1px solid #CBD5E1;
    }

    .mym-hero-btn-outline:hover {
        border-color: var(--mym-blue);
        color: var(--mym-blue);
        background: #fff;
    }


    /* =========================================================
       HERO IMAGE + FLOATING CARDS
    ========================================================= */

    .mym-hero-visual {
        position: relative;
        min-height: 350px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
    }

    .mym-hero-image {
        width: 100%;
        max-width: 500px;
        height: 350px;
        object-fit: contain;
        display: block;
        border-radius: 16px;
    }

    .mym-floating-card {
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

    .mym-floating-card-left   { left: 0;   top: 60px; }
    .mym-floating-card-bottom { left: 5px; bottom: 35px; }

    .mym-floating-icon {
        width: 31px;
        height: 31px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mym-floating-blue  { background: #DBEAFE; color: #2563EB; }
    .mym-floating-green { background: #DCFCE7; color: #16A34A; }


    /* =========================================================
       MAIN GRID (all columns equal height)
    ========================================================= */

    .mym-main {
        display: grid;
        grid-template-columns: 250px minmax(0, 1fr) 250px;
        gap: 28px;
        padding: 35px 0 60px;
        align-items: stretch;
    }

    .mym-center { min-width: 0; }


    /* =========================================================
       LEFT SIDEBAR (full height)
    ========================================================= */

    .mym-sidebar {
        height: auto;
        align-self: stretch;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid var(--mym-border);
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .025);
    }

    .mym-sidebar-heading {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 15px;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        font-size: 14px;
        font-weight: 700;
    }

    .mym-sidebar-heading i {
        color: var(--mym-blue);
        font-size: 13px;
    }

    .mym-side-block {
        padding: 17px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .mym-side-title {
        margin-bottom: 10px;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .1em;
    }

    .mym-side-link {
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

    .mym-side-link:hover {
        background: #F8FAFC;
        color: var(--mym-blue);
    }

    .mym-side-link.active {
        background: #EFF6FF;
        color: var(--mym-blue);
        font-weight: 600;
    }

    .mym-side-link i {
        width: 15px;
        text-align: center;
    }

    .mym-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .mym-stat {
        padding: 12px 10px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        text-align: center;
    }

    .mym-stat-number {
        color: var(--mym-blue);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.2;
    }

    .mym-stat-label {
        margin-top: 3px;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 500;
    }

    .mym-tip {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 7px 0;
        color: #64748B;
        font-size: 11.5px;
        line-height: 1.55;
    }

    .mym-tip i {
        margin-top: 3px;
        color: var(--mym-green);
        font-size: 11px;
        flex-shrink: 0;
    }

    .mym-help-card {
        margin-top: auto;
        padding: 16px;
        border-radius: 11px;
        background: linear-gradient(135deg, #EFF6FF, #F5F3FF);
        border: 1px solid #DBEAFE;
    }

    .mym-help-icon {
        width: 34px;
        height: 34px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #fff;
        color: var(--mym-blue);
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, .12);
    }

    .mym-help-title {
        color: #1E293B;
        font-size: 13px;
        font-weight: 700;
    }

    .mym-help-text {
        margin: 5px 0 0;
        color: #64748B;
        font-size: 11px;
        line-height: 1.6;
    }


    /* =========================================================
       MOBILE MENU (replaces hidden sidebar on small screens)
    ========================================================= */

    .mym-mobile-menu {
        display: none;
        gap: 8px;
        margin: 0 0 16px;
        padding: 2px 2px 6px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .mym-mobile-menu::-webkit-scrollbar { display: none; }

    .mym-mobile-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-shrink: 0;
        white-space: nowrap;
        padding: 9px 14px;
        border-radius: 999px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .mym-mobile-chip.active {
        background: var(--mym-blue);
        border-color: var(--mym-blue);
        color: #fff;
    }

    .mym-mobile-stats {
        display: none;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 18px;
    }

    .mym-mobile-stats .mym-stat {
        padding: 10px 4px;
    }


    /* =========================================================
       CENTER
    ========================================================= */

    .mym-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 16px;
    }

    .mym-results-title {
        margin: 0;
        color: #64748B;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
    }

    .mym-results-title span {
        color: #94A3B8;
        font-weight: 500;
        text-transform: none;
        letter-spacing: normal;
    }

    .mym-section { margin-bottom: 26px; }

    .mym-section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 14px;
        padding-bottom: 11px;
        border-bottom: 1px solid #F1F5F9;
    }

    .mym-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--mym-blue);
        font-size: 13px;
        font-weight: 600;
    }

    .mym-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--mym-blue);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .mym-link:hover { color: var(--mym-blue-dark); }


    /* =========================================================
       ACTIVE MENTOR BAR
    ========================================================= */

    .mym-active-bar {
        margin-bottom: 14px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        background: #ECFDF5;
        border: 1px solid #D1FAE5;
        border-radius: 11px;
    }

    .mym-active-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .mym-active-check {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: #fff;
        color: var(--mym-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .mym-active-text strong {
        display: block;
        color: #166534;
        font-size: 13px;
        margin-bottom: 2px;
    }

    .mym-active-text span {
        color: #4D7C5F;
        font-size: 11.5px;
    }


    /* =========================================================
       MENTOR CARD
    ========================================================= */

    .mym-mentor-card {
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

    .mym-mentor-card:hover {
        border-color: #CBD5E1;
        box-shadow: 0 7px 22px rgba(15, 23, 42, .06);
    }

    .mym-avatar {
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

    .mym-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mym-mentor-body {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    .mym-mentor-top {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .mym-mentor-top > div:first-child { min-width: 0; }

    .mym-mentor-name {
        margin: 0;
        color: #0F172A;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .mym-mentor-role {
        margin-top: 3px;
        color: #64748B;
        font-size: 11.5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mym-available {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
        height: fit-content;
        padding: 4px 8px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #D1FAE5;
        color: #16A34A;
        font-size: 9.5px;
        font-weight: 700;
    }

    .mym-available-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #16A34A;
    }

    .mym-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px 14px;
        margin-top: 12px;
        color: #64748B;
        font-size: 11px;
    }

    .mym-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .mym-meta-item i {
        color: #94A3B8;
        font-size: 10px;
    }

    .mym-expertise {
        margin-top: 11px;
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
    }

    .mym-expertise-label {
        color: #94A3B8;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        flex-shrink: 0;
    }

    .mym-expertise-text {
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
        min-width: 0;
    }

    .mym-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: auto;
        padding-top: 13px;
    }

    .mym-guidance {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #94A3B8;
        font-size: 10px;
    }

    .mym-guidance i { color: var(--mym-blue); }

    .mym-profile-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 125px;
        height: 36px;
        padding: 0 13px;
        border-radius: 8px;
        background: var(--mym-blue);
        color: #fff !important;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        transition: .18s ease;
    }

    .mym-profile-btn:hover {
        background: var(--mym-blue-dark);
        color: #fff !important;
    }


    /* =========================================================
       EMPTY / START CARD
    ========================================================= */

    .mym-empty {
        padding: 55px 20px;
        text-align: center;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
    }

    .mym-empty-sm { padding: 40px 20px; }

    .mym-empty-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        background: #EFF6FF;
        color: var(--mym-blue);
        font-size: 21px;
    }

    .mym-empty-title {
        margin-bottom: 6px;
        color: #334155;
        font-size: 16px;
        font-weight: 700;
    }

    .mym-empty-sm .mym-empty-title { font-size: 14px; }

    .mym-empty-text {
        max-width: 400px;
        margin: 0 auto 18px;
        color: #94A3B8;
        font-size: 12px;
        line-height: 1.7;
    }

    .mym-empty-sm .mym-empty-text { margin-bottom: 0; }


    /* =========================================================
       UPCOMING SESSION
    ========================================================= */

    .mym-session-card {
        position: relative;
        overflow: hidden;
        padding: 20px 22px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
    }

    .mym-session-card::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: var(--mym-blue);
    }

    .mym-session-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }

    .mym-session-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 999px;
        background: #EFF6FF;
        color: var(--mym-blue);
        font-size: 10px;
        font-weight: 700;
    }

    .mym-session-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .mym-session-next {
        color: #94A3B8;
        font-size: 11px;
    }

    .mym-session-topic {
        margin-bottom: 14px;
        color: #0F172A;
        font-size: 16px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .mym-session-meta {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .mym-session-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 7px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        color: #64748B;
        font-size: 11.5px;
    }

    .mym-session-meta-item i { color: var(--mym-blue); }

    .mym-session-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 18px;
    }

    .mym-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        transition: .18s ease;
    }

    .mym-btn-primary { background: var(--mym-blue); color: #fff; }
    .mym-btn-primary:hover { background: var(--mym-blue-dark); color: #fff; }

    .mym-btn-outline {
        background: #fff;
        border: 1px solid #CBD5E1;
        color: #475569;
    }

    .mym-btn-outline:hover { border-color: var(--mym-blue); color: var(--mym-blue); }


    /* =========================================================
       TABLES
    ========================================================= */

    .mym-table-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        overflow: hidden;
    }

    .mym-table-header {
        padding: 15px 20px;
        border-bottom: 1px solid #F1F5F9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .mym-table-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .mym-table-title i { color: var(--mym-blue); }

    .mym-table-count {
        color: #94A3B8;
        font-size: 11px;
        white-space: nowrap;
    }

    .mym-table-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .mym-table {
        width: 100%;
        min-width: 620px;
        border-collapse: collapse;
    }

    .mym-table-wide { min-width: 760px; }

    .mym-table th {
        padding: 11px 20px;
        background: #F8FAFC;
        color: #94A3B8;
        font-size: 10px;
        font-weight: 700;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .08em;
        border-bottom: 1px solid #F1F5F9;
    }

    .mym-table td {
        padding: 14px 20px;
        border-bottom: 1px solid #F1F5F9;
        color: #64748B;
        font-size: 12px;
        vertical-align: middle;
    }

    .mym-table tbody tr:last-child td { border-bottom: 0; }
    .mym-table tbody tr:hover { background: #FBFDFF; }

    .mym-topic-cell { color: #334155; font-weight: 700; }
    .mym-date-cell { white-space: nowrap; }
    .mym-date-cell i { margin-right: 5px; }

    .mym-person {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mym-person-avatar {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: #EFF6FF;
        color: var(--mym-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .mym-person-name {
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .mym-goal {
        max-width: 220px;
        color: #64748B;
        font-size: 12px;
        line-height: 1.55;
    }

    .mym-suggestion {
        margin-bottom: 8px;
        padding: 9px 11px;
        background: #F8FAFF;
        border: 1px solid #E5EBF8;
        border-radius: 8px;
        color: #657188;
        font-size: 11px;
        line-height: 1.6;
    }

    .mym-cancel-btn,
    .mym-accept-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .mym-cancel-btn {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: var(--mym-red);
    }

    .mym-cancel-btn:hover { background: #FEE2E2; }

    .mym-accept-btn {
        background: var(--mym-blue);
        border: 0;
        color: #fff;
    }

    .mym-accept-btn:hover { background: var(--mym-blue-dark); }

    .mym-no-action {
        color: #A0A8B8;
        font-size: 11px;
    }

    .mym-table-empty {
        padding: 50px 20px;
        text-align: center;
    }

    .mym-table-empty i {
        display: block;
        margin-bottom: 12px;
        color: #CBD5E1;
        font-size: 26px;
    }

    .mym-table-empty strong {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 13px;
    }

    .mym-table-empty span {
        display: block;
        color: #94A3B8;
        font-size: 11.5px;
        line-height: 1.6;
    }

    .mym-table-empty-action { margin-top: 16px; }


    /* =========================================================
       STATUS PILLS
    ========================================================= */

    .mym-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .mym-pill.pending   { color: #B45309; background: #FFFBEB; }
    .mym-pill.accepted  { color: #15803D; background: #ECFDF5; }
    .mym-pill.rejected,
    .mym-pill.cancelled { color: var(--mym-red); background: #FEF2F2; }
    .mym-pill.time      { color: var(--mym-blue); background: #EFF6FF; }


    /* =========================================================
       RIGHT SIDEBAR
    ========================================================= */

    .mym-right-column {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

    .mym-right-box {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 11px;
        padding: 18px;
    }

    .mym-right-title {
        margin: 0 0 14px;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
    }

    .mym-recent-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .mym-recent-item:first-of-type { padding-top: 0; }

    .mym-recent-item:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .mym-recent-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        border-radius: 8px;
        background: #EFF6FF;
        color: var(--mym-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
    }

    .mym-recent-content {
        min-width: 0;
        flex: 1;
    }

    .mym-recent-name {
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mym-recent-date {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 10px;
    }

    .mym-recent-empty {
        text-align: center;
        padding: 10px 0 4px;
        color: #94A3B8;
        font-size: 11px;
        line-height: 1.6;
    }

    .mym-recent-empty i {
        display: block;
        margin-bottom: 8px;
        color: #CBD5E1;
        font-size: 22px;
    }

    .mym-benefit {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .mym-benefit:first-of-type { padding-top: 0; }

    .mym-benefit:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .mym-benefit-icon {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF6FF;
        color: var(--mym-blue);
        font-size: 11px;
    }

    .mym-benefit-title {
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
    }

    .mym-benefit-text {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 10px;
        line-height: 1.5;
    }

    .mym-promo {
        background: linear-gradient(135deg, #2563EB, #3B82F6);
        border-radius: 11px;
        padding: 20px;
        color: #fff;
    }

    .mym-promo-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(255,255,255,.15);
        margin-bottom: 13px;
    }

    .mym-promo-title {
        margin: 0 0 7px;
        font-size: 16px;
        font-weight: 700;
    }

    .mym-promo-text {
        margin: 0;
        color: #DBEAFE;
        font-size: 11px;
        line-height: 1.65;
    }

    .mym-process {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .mym-process-item {
        display: flex;
        align-items: flex-start;
        gap: 9px;
    }

    .mym-process-number {
        width: 23px;
        height: 23px;
        border-radius: 7px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EFF6FF;
        color: var(--mym-blue);
        font-size: 10px;
        font-weight: 700;
    }

    .mym-process-title {
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    .mym-process-text {
        margin-top: 2px;
        color: #94A3B8;
        font-size: 9.5px;
        line-height: 1.45;
    }


    /* =========================================================
       RESPONSIVE ¡ª LARGE TABLET / SMALL LAPTOP
    ========================================================= */

    @media (max-width: 1150px) {

        .mym-main { grid-template-columns: 220px minmax(0, 1fr); }

        .mym-right-column { display: none; }

        .mym-hero-inner { gap: 35px; }
    }


    /* =========================================================
       RESPONSIVE ¡ª TABLET / MOBILE
    ========================================================= */

    @media (max-width: 900px) {

        .mym-hero-inner {
            grid-template-columns: 1fr;
            padding: 45px 20px 40px;
            gap: 28px;
        }

        .mym-hero-visual { min-height: 300px; }

        .mym-hero-image { margin: 0 auto; }

        .mym-main {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .mym-sidebar { display: none; }

        .mym-mobile-menu { display: flex; }

        .mym-mobile-stats { display: grid; }
    }


    /* =========================================================
       RESPONSIVE ¡ª MOBILE
    ========================================================= */

    @media (max-width: 650px) {

        .mym-container { width: calc(100% - 24px); }

        .mym-hero-inner { padding: 34px 16px 32px; }

        .mym-hero-title {
            font-size: 32px;
            letter-spacing: -0.8px;
        }

        .mym-hero-title br { display: none; }

        .mym-hero-description {
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .mym-hero-visual { min-height: 240px; }

        .mym-hero-image { height: 250px; }

        .mym-floating-card-left { left: 0; top: 20px; }

        .mym-floating-card-bottom { left: 0; bottom: 10px; }

        .mym-main { padding: 22px 0 40px; }

        .mym-results-header { margin-bottom: 12px; }

        .mym-empty { padding: 42px 16px; }

        .mym-empty-sm { padding: 32px 16px; }

        /* Session card */
        .mym-session-card { padding: 18px 16px 18px 20px; }

        .mym-session-topic { font-size: 15px; }

        .mym-session-meta-item {
            padding: 7px 10px;
            font-size: 11px;
        }

        .mym-session-actions form,
        .mym-session-actions .mym-btn { width: 100%; }

        .mym-session-actions .mym-btn {
            min-height: 42px;
            font-size: 13px;
        }

        /* Section heading */
        .mym-section-heading { gap: 10px; }

        /* ---------- TABLES -> STACKED CARDS ---------- */
        .mym-table-header { padding: 14px 16px; }

        .mym-table-wrap { overflow-x: visible; }

        .mym-table,
        .mym-table-wide {
            min-width: 0;
            display: block;
        }

        .mym-table thead { display: none; }

        .mym-table tbody {
            display: flex;
            flex-direction: column;
        }

        .mym-table tbody tr {
            display: block;
            padding: 14px 16px;
            border-bottom: 1px solid #F1F5F9;
        }

        .mym-table tbody tr:last-child { border-bottom: 0; }

        .mym-table tbody tr:hover { background: #fff; }

        .mym-table td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 7px 0;
            border-bottom: 0;
            text-align: right;
        }

        .mym-table td::before {
            content: attr(data-label);
            flex-shrink: 0;
            padding-top: 2px;
            color: #94A3B8;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            text-align: left;
        }

        .mym-table td > * { max-width: 100%; }

        .mym-person { justify-content: flex-end; }

        .mym-goal {
            max-width: none;
            text-align: right;
        }

        .mym-suggestion { text-align: left; }

        .mym-table td form { display: flex; justify-content: flex-end; }

        .mym-table td[data-label="Action"] {
            flex-direction: column;
            align-items: stretch;
            text-align: left;
            padding-top: 10px;
        }

        .mym-table td[data-label="Action"]::before { display: none; }

        .mym-table td[data-label="Action"] form { display: block; }

        .mym-table td[data-label="Action"] .mym-accept-btn,
        .mym-table td[data-label="Action"] .mym-cancel-btn {
            width: 100%;
            min-height: 40px;
            font-size: 12px;
        }

        .mym-table td[data-label="Action"] .mym-link,
        .mym-table td[data-label="Action"] .mym-no-action {
            justify-content: center;
            text-align: center;
        }

        .mym-table-empty { padding: 40px 16px; }
    }


    /* =========================================================
       RESPONSIVE ¡ª SMALL MOBILE
    ========================================================= */

    @media (max-width: 500px) {

        .mym-hero-title { font-size: 28px; }

        .mym-hero-actions { width: 100%; }

        .mym-hero-btn {
            flex: 1;
            padding: 0 12px;
        }

        .mym-hero-visual { min-height: 200px; }

        .mym-hero-image { height: 210px; }

        .mym-floating-card { padding: 8px 10px; font-size: 10px; }

        .mym-floating-icon { width: 27px; height: 27px; }

        .mym-active-bar {
            align-items: flex-start;
            flex-direction: column;
            padding: 14px;
        }

        .mym-mentor-card {
            flex-direction: column;
            min-height: 0;
            padding: 14px;
            gap: 12px;
        }

        .mym-avatar { width: 46px; height: 46px; border-radius: 9px; }

        .mym-mentor-body { width: 100%; }

        .mym-mentor-top {
            flex-direction: column;
            gap: 8px;
        }

        .mym-mentor-role {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            line-height: 1.5;
        }

        .mym-meta { font-size: 11.5px; }

        .mym-expertise {
            align-items: flex-start;
            flex-direction: column;
            gap: 3px;
        }

        .mym-expertise-text {
            white-space: normal;
            overflow: visible;
            text-overflow: clip;
            line-height: 1.55;
            font-size: 12px;
        }

        .mym-card-footer {
            align-items: stretch;
            flex-direction: column;
            padding-top: 14px;
        }

        .mym-profile-btn {
            width: 100%;
            height: 42px;
            font-size: 12px;
        }

        .mym-guidance { display: none; }

        .mym-session-top {
            flex-wrap: wrap;
        }
    }


    /* =========================================================
       RESPONSIVE ¡ª VERY SMALL PHONES
    ========================================================= */

    @media (max-width: 380px) {

        .mym-hero-title { font-size: 25px; }

        .mym-hero-btn { font-size: 12px; }

        .mym-mobile-stats { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<div class="mym-page">


{{-- =====================================================
     HERO
====================================================== --}}

<section class="mym-hero">

    <div class="mym-hero-inner">

        {{-- LEFT --}}
        <div class="mym-hero-left">

            <div class="mym-hero-badge">
                <i class="fa-solid fa-graduation-cap"></i>
                EMPLOYEE MENTORSHIP
            </div>

            <h1 class="mym-hero-title">
                Grow Your Career<br>
                <span>With the Right Mentor</span>
            </h1>

            <p class="mym-hero-description">
                Get personalized guidance, build your skills, prepare for
                your career and learn directly from experienced industry
                professionals.
            </p>

            <div class="mym-hero-actions">

                @if($activeMentorship)

                    <a href="{{ route('employee.mentors.show', $activeMentorship->mentor) }}"
                       class="mym-hero-btn mym-hero-btn-primary">

                        <i class="fa-solid fa-user-tie"></i>

                        View My Mentor

                    </a>

                    <a href="{{ route('employee.sessions.upcoming') }}"
                       class="mym-hero-btn mym-hero-btn-outline">

                        <i class="fa-regular fa-calendar"></i>

                        View Sessions

                    </a>

                @else

                    <a href="{{ route('employee.mentors.index') }}"
                       class="mym-hero-btn mym-hero-btn-primary">

                        <i class="fa-solid fa-user-plus"></i>

                        Find a Mentor

                    </a>

                    <a href="#request-history"
                       class="mym-hero-btn mym-hero-btn-outline">

                        <i class="fa-solid fa-clock-rotate-left"></i>

                        View Requests

                    </a>

                @endif

            </div>

        </div>


        {{-- RIGHT IMAGE --}}
        <div class="mym-hero-visual">

            {{-- Change 2.png to your image filename --}}

            <img
                src="{{ asset('assets/img/2.webp') }}"
                alt="My Mentorship"
                class="mym-hero-image"
                onerror="this.style.display='none'"
            >


            {{-- FLOATING CARD 1 --}}

            <div class="mym-floating-card mym-floating-card-left">

                <span class="mym-floating-icon mym-floating-blue">

                    <i class="fa-solid fa-user-check"></i>

                </span>

                <span>
                    Expert Mentors
                </span>

            </div>


            {{-- FLOATING CARD 2 --}}

            <div class="mym-floating-card mym-floating-card-bottom">

                <span class="mym-floating-icon mym-floating-green">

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

<div class="mym-container">

    <div class="mym-main">


        {{-- =================================================
             LEFT SIDEBAR (desktop / tablet only)
        ================================================== --}}

        <aside class="mym-sidebar">

            <div class="mym-sidebar-heading">

                <i class="fa-solid fa-handshake"></i>

                My Mentorship

            </div>


            {{-- MENU --}}

            <div class="mym-side-block">

                <div class="mym-side-title">
                    Menu
                </div>

                <a href="{{ url()->current() }}" class="mym-side-link active">

                    <i class="fa-solid fa-handshake"></i>

                    My Mentorship

                </a>

                <a href="{{ route('employee.mentors.index') }}" class="mym-side-link">

                    <i class="fa-solid fa-user-group"></i>

                    Find a Mentor

                </a>

                @if (Route::has('employee.sessions.upcoming'))

                    <a href="{{ route('employee.sessions.upcoming') }}" class="mym-side-link">

                        <i class="fa-regular fa-calendar-check"></i>

                        My Sessions

                    </a>

                @endif

                <a href="#request-history" class="mym-side-link">

                    <i class="fa-solid fa-clock-rotate-left"></i>

                    Request History

                </a>

            </div>


            {{-- OVERVIEW --}}

            <div class="mym-side-block">

                <div class="mym-side-title">
                    Overview
                </div>

                <div class="mym-stats">

                    <div class="mym-stat">
                        <div class="mym-stat-number">{{ $totalRequests }}</div>
                        <div class="mym-stat-label">Requests</div>
                    </div>

                    <div class="mym-stat">
                        <div class="mym-stat-number">{{ $pendingRequests }}</div>
                        <div class="mym-stat-label">Pending</div>
                    </div>

                    <div class="mym-stat">
                        <div class="mym-stat-number">{{ $sessionsCount }}</div>
                        <div class="mym-stat-label">Sessions</div>
                    </div>

                    <div class="mym-stat">
                        <div class="mym-stat-number">{{ $activeMentorship ? 1 : 0 }}</div>
                        <div class="mym-stat-label">Active Mentor</div>
                    </div>

                </div>

            </div>


            {{-- TIPS --}}

            <div class="mym-side-block">

                <div class="mym-side-title">
                    Mentorship Tips
                </div>

                <div class="mym-tip">
                    <i class="fa-solid fa-circle-check"></i>
                    Set a clear goal before you reach out.
                </div>

                <div class="mym-tip">
                    <i class="fa-solid fa-circle-check"></i>
                    Prepare questions for each session.
                </div>

                <div class="mym-tip">
                    <i class="fa-solid fa-circle-check"></i>
                    Confirm your attendance on time.
                </div>

            </div>


            {{-- HELP CARD (sticks to bottom) --}}

            <div class="mym-help-card">

                <div class="mym-help-icon">
                    <i class="fa-solid fa-circle-question"></i>
                </div>

                <div class="mym-help-title">
                    Need a Mentor?
                </div>

                <p class="mym-help-text">
                    Search by skill or technology to quickly find a mentor
                    who matches your career goals.
                </p>

            </div>

        </aside>


        {{-- =================================================
             CENTER
        ================================================== --}}

        <main class="mym-center">

            <div class="mym-results-header">

                <h2 class="mym-results-title">

                    My Mentorship

                    <span>
                        &middot; {{ $activeMentorship ? 'Active' : 'No active mentor' }}
                    </span>

                </h2>

            </div>


            {{-- MOBILE MENU (swipe left / right) --}}

            <div class="mym-mobile-menu">

                <a href="{{ url()->current() }}" class="mym-mobile-chip active">
                    <i class="fa-solid fa-handshake"></i>
                    My Mentorship
                </a>

                <a href="{{ route('employee.mentors.index') }}" class="mym-mobile-chip">
                    <i class="fa-solid fa-user-group"></i>
                    Find a Mentor
                </a>

                @if (Route::has('employee.sessions.upcoming'))

                    <a href="{{ route('employee.sessions.upcoming') }}" class="mym-mobile-chip">
                        <i class="fa-regular fa-calendar-check"></i>
                        My Sessions
                    </a>

                @endif

                <a href="#request-history" class="mym-mobile-chip">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    Request History
                </a>

            </div>


            {{-- MOBILE STATS --}}

            <div class="mym-mobile-stats">

                <div class="mym-stat">
                    <div class="mym-stat-number">{{ $totalRequests }}</div>
                    <div class="mym-stat-label">Requests</div>
                </div>

                <div class="mym-stat">
                    <div class="mym-stat-number">{{ $pendingRequests }}</div>
                    <div class="mym-stat-label">Pending</div>
                </div>

                <div class="mym-stat">
                    <div class="mym-stat-number">{{ $sessionsCount }}</div>
                    <div class="mym-stat-label">Sessions</div>
                </div>

                <div class="mym-stat">
                    <div class="mym-stat-number">{{ $activeMentorship ? 1 : 0 }}</div>
                    <div class="mym-stat-label">Mentor</div>
                </div>

            </div>


            {{-- =========================
                 ACTIVE MENTOR
            ========================== --}}

            <div class="mym-section">

                @if($activeMentorship)

                    @php
                        $mentorUser = $activeMentorship->mentor;
                        $reg = $mentorUser->mentorRegistration ?? null;
                    @endphp

                    <div class="mym-active-bar">

                        <div class="mym-active-left">

                            <div class="mym-active-check">
                                <i class="fa-solid fa-check"></i>
                            </div>

                            <div class="mym-active-text">
                                <strong>Your mentorship is currently active</strong>
                                <span>You are connected with {{ $mentorUser->name }}</span>
                            </div>

                        </div>

                    </div>


                    <article class="mym-mentor-card">

                        {{-- AVATAR --}}
                        <div class="mym-avatar">

                            @if($reg->profile_photo ?? null)

                                <img
                                    src="{{ tln_media_url($reg->profile_photo) }}"
                                    alt="{{ $mentorUser->name }}"
                                    loading="lazy"
                                >

                            @else

                                {{ strtoupper(substr($mentorUser->name, 0, 1)) }}

                            @endif

                        </div>


                        {{-- BODY --}}
                        <div class="mym-mentor-body">

                            <div class="mym-mentor-top">

                                <div>

                                    <h3 class="mym-mentor-name">
                                        {{ $mentorUser->name }}
                                    </h3>

                                    <div class="mym-mentor-role">

                                        {{ $reg->designation ?? 'Professional Mentor' }}

                                        @if($reg->company ?? null)
                                            &middot; {{ $reg->company }}
                                        @endif

                                    </div>

                                </div>

                                <span class="mym-available">
                                    <span class="mym-available-dot"></span>
                                    Active
                                </span>

                            </div>


                            <div class="mym-meta">

                                <span class="mym-meta-item">
                                    <i class="fa-solid fa-clock"></i>
                                    {{ $reg->years_of_experience ?? 0 }} years experience
                                </span>

                                <span class="mym-meta-item">
                                    <i class="fa-solid fa-circle-check"></i>
                                    Verified mentor
                                </span>

                            </div>


                            <div class="mym-expertise">

                                <span class="mym-expertise-label">
                                    Expertise
                                </span>

                                <span class="mym-expertise-text">
                                    {{ $reg->expertise ?? 'General career guidance' }}
                                </span>

                            </div>


                            <div class="mym-card-footer">

                                <span class="mym-guidance">
                                    <i class="fa-solid fa-comments"></i>
                                    1:1 professional guidance
                                </span>

                                <a href="{{ route('employee.mentors.show', $mentorUser) }}"
                                   class="mym-profile-btn">

                                    View Profile

                                    <i class="fa-solid fa-arrow-right"></i>

                                </a>

                            </div>

                        </div>

                    </article>

                @else

                    <div class="mym-empty">

                        <div class="mym-empty-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>

                        <div class="mym-empty-title">
                            Start Your Mentorship Journey
                        </div>

                        <p class="mym-empty-text">
                            You don't have an active mentor yet. Explore experienced
                            professionals and find someone who can guide you toward
                            your career goals.
                        </p>

                        <a href="{{ route('employee.mentors.index') }}"
                           class="mym-hero-btn mym-hero-btn-primary">

                            <i class="fa-solid fa-user-plus"></i>

                            Find a Mentor

                        </a>

                    </div>

                @endif

            </div>


            {{-- =========================
                 UPCOMING SESSION
            ========================== --}}

            @if($activeMentorship)

                <div class="mym-section">

                    <div class="mym-section-heading">

                        <div class="mym-section-title">
                            <i class="fa-solid fa-video"></i>
                            Upcoming Session
                        </div>

                        <a href="{{ route('employee.sessions.upcoming') }}" class="mym-link">
                            View All
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>


                    @if($upcomingSession)

                        <div class="mym-session-card">

                            <div class="mym-session-top">

                                <span class="mym-session-status">
                                    <span class="mym-session-dot"></span>
                                    {{ ucfirst($upcomingSession->status) }}
                                </span>

                                <span class="mym-session-next">Next Session</span>

                            </div>


                            <div class="mym-session-topic">
                                {{ $upcomingSession->topic }}
                            </div>


                            <div class="mym-session-meta">

                                <div class="mym-session-meta-item">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $upcomingSession->session_date->format('d M Y') }}
                                </div>

                                <div class="mym-session-meta-item">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($upcomingSession->start_time)->format('h:i A') }}
                                </div>

                                <div class="mym-session-meta-item">
                                    <i class="fa-solid fa-video"></i>
                                    {{ ucfirst($upcomingSession->meeting_type) }}
                                </div>

                            </div>


                            <div class="mym-session-actions">

                                @if($upcomingSession->status === 'scheduled')

                                    <form method="POST"
                                          action="{{ route('employee.sessions.confirm', $upcomingSession) }}">

                                        @csrf

                                        <button type="submit" class="mym-btn mym-btn-primary">
                                            <i class="fa-solid fa-check"></i>
                                            Confirm Attendance
                                        </button>

                                    </form>

                                @endif


                                @if($upcomingSession->meeting_link)

                                    <a href="{{ $upcomingSession->meeting_link }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="mym-btn mym-btn-outline">

                                        <i class="fa-solid fa-video"></i>

                                        Join Session

                                    </a>

                                @endif

                            </div>

                        </div>

                    @else

                        <div class="mym-empty mym-empty-sm">

                            <div class="mym-empty-icon">
                                <i class="fa-regular fa-calendar-xmark"></i>
                            </div>

                            <div class="mym-empty-title">
                                No Upcoming Sessions
                            </div>

                            <p class="mym-empty-text">
                                Your scheduled mentorship sessions will appear here.
                            </p>

                        </div>

                    @endif

                </div>


                {{-- =========================
                     SESSION HISTORY
                ========================== --}}

                @if($sessionHistory && $sessionHistory->count())

                    <div class="mym-section">

                        <div class="mym-table-card">

                            <div class="mym-table-header">

                                <div class="mym-table-title">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                    Session History
                                </div>

                                <span class="mym-table-count">
                                    {{ $sessionHistory->count() }} Sessions
                                </span>

                            </div>


                            <div class="mym-table-wrap">

                                <table class="mym-table">

                                    <thead>
                                        <tr>
                                            <th>Topic</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($sessionHistory as $s)

                                            <tr>

                                                <td data-label="Topic">
                                                    <span class="mym-topic-cell">{{ $s->topic }}</span>
                                                </td>

                                                <td data-label="Date">
                                                    <span class="mym-date-cell">
                                                        <i class="fa-regular fa-calendar"></i>
                                                        {{ $s->session_date->format('d M Y') }}
                                                    </span>
                                                </td>

                                                <td data-label="Status">

                                                    @if($s->status === 'completed')

                                                        <span class="mym-pill accepted">
                                                            <i class="fa-solid fa-check"></i>
                                                            Completed
                                                        </span>

                                                    @elseif(in_array($s->status, ['scheduled', 'confirmed']))

                                                        <span class="mym-pill time">
                                                            <i class="fa-regular fa-calendar"></i>
                                                            Upcoming
                                                        </span>

                                                    @else

                                                        <span class="mym-pill rejected">
                                                            {{ ucfirst($s->status) }}
                                                        </span>

                                                    @endif

                                                </td>

                                                <td data-label="Action">
                                                    <a href="{{ route('employee.sessions.show', $s) }}" class="mym-link">
                                                        View
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </a>
                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                @endif

            @endif


            {{-- =========================
                 REQUEST HISTORY
            ========================== --}}

            <div class="mym-section" id="request-history">

                <div class="mym-table-card">

                    <div class="mym-table-header">

                        <div class="mym-table-title">
                            <i class="fa-solid fa-paper-plane"></i>
                            Request History
                        </div>

                        <span class="mym-table-count">
                            {{ $totalRequests }} Requests
                        </span>

                    </div>


                    @if($requests->count())

                        <div class="mym-table-wrap">

                            <table class="mym-table mym-table-wide">

                                <thead>
                                    <tr>
                                        <th>Mentor</th>
                                        <th>Career Goal</th>
                                        <th>Status</th>
                                        <th>Requested</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($requests as $r)

                                        @php
                                            $st = $statusMap[$r->status] ?? ['time', ucfirst($r->status), ucfirst($r->status), null];
                                        @endphp

                                        <tr>

                                            {{-- MENTOR --}}
                                            <td data-label="Mentor">
                                                <div class="mym-person">

                                                    <div class="mym-person-avatar">
                                                        {{ strtoupper(substr($r->mentor->name, 0, 1)) }}
                                                    </div>

                                                    <div class="mym-person-name">
                                                        {{ $r->mentor->name }}
                                                    </div>

                                                </div>
                                            </td>


                                            {{-- CAREER GOAL --}}
                                            <td data-label="Goal">
                                                <div class="mym-goal">
                                                    {{ $r->career_goal }}
                                                </div>
                                            </td>


                                            {{-- STATUS --}}
                                            <td data-label="Status">

                                                <span class="mym-pill {{ $st[0] }}">

                                                    @if($st[3])
                                                        <i class="{{ $st[3] }}"></i>
                                                    @endif

                                                    {{ $st[2] }}

                                                </span>

                                            </td>


                                            {{-- DATE --}}
                                            <td data-label="Requested">
                                                <span class="mym-date-cell">
                                                    {{ $r->created_at->format('d M Y') }}
                                                </span>
                                            </td>


                                            {{-- ACTION --}}
                                            <td data-label="Action">

                                                @if($r->status === 'time_suggested')

                                                    <div class="mym-suggestion">

                                                        <strong>
                                                            <i class="fa-regular fa-calendar"></i>
                                                            Suggested Time
                                                        </strong>

                                                        <br>

                                                        {{ optional($r->suggested_date)->format('d M Y') }}

                                                        @if($r->suggested_time)
                                                            at {{ $r->suggested_time }}
                                                        @endif

                                                        @if($r->suggestion_note)
                                                            <br>
                                                            <em>"{{ $r->suggestion_note }}"</em>
                                                        @endif

                                                    </div>


                                                    <form method="POST"
                                                          action="{{ route('employee.mentorship.accept-suggestion', $r) }}">

                                                        @csrf

                                                        <button type="submit" class="mym-accept-btn">
                                                            <i class="fa-solid fa-check"></i>
                                                            Accept Time
                                                        </button>

                                                    </form>


                                                @elseif($r->status === 'pending')

                                                    <form method="POST"
                                                          action="{{ route('employee.mentorship.cancel', $r) }}"
                                                          onsubmit="return confirm('Cancel this mentorship request?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="mym-cancel-btn">
                                                            <i class="fa-solid fa-xmark"></i>
                                                            Cancel
                                                        </button>

                                                    </form>


                                                @else

                                                    <span class="mym-no-action">
                                                        No action
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="mym-table-empty">

                            <i class="fa-solid fa-inbox"></i>

                            <strong>No Mentorship Requests Yet</strong>

                            <span>
                                Find a mentor and send your first request
                                to start your professional growth journey.
                            </span>

                            <div class="mym-table-empty-action">

                                <a href="{{ route('employee.mentors.index') }}"
                                   class="mym-btn mym-btn-outline">

                                    <i class="fa-solid fa-user-plus"></i>

                                    Explore Mentors

                                </a>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </main>


        {{-- =================================================
             RIGHT SIDEBAR
        ================================================== --}}

        <aside class="mym-right-column">


            {{-- RECENT REQUESTS --}}

            <div class="mym-right-box">

                <h3 class="mym-right-title">
                    Recent Requests
                </h3>

                @if($requests->count())

                    @foreach($requests->take(4) as $r)

                        @php
                            $st = $statusMap[$r->status] ?? ['time', ucfirst($r->status), ucfirst($r->status), null];
                        @endphp

                        <div class="mym-recent-item">

                            <div class="mym-recent-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>

                            <div class="mym-recent-content">

                                <div class="mym-recent-name">
                                    {{ $r->mentor->name }}
                                </div>

                                <div class="mym-recent-date">
                                    {{ $r->created_at->format('d M Y') }}
                                </div>

                            </div>

                            <span class="mym-pill {{ $st[0] }}">
                                {{ $st[1] }}
                            </span>

                        </div>

                    @endforeach

                @else

                    <div class="mym-recent-empty">

                        <i class="fa-solid fa-inbox"></i>

                        Your mentorship requests will appear here.

                    </div>

                @endif

            </div>


            {{-- PROMO --}}

            <div class="mym-promo">

                <div class="mym-promo-icon">

                    <i class="fa-solid fa-handshake"></i>

                </div>

                <h3 class="mym-promo-title">
                    {{ $activeMentorship ? 'Keep Growing' : 'Start Your Mentorship' }}
                </h3>

                <p class="mym-promo-text">
                    @if($activeMentorship)
                        Stay consistent with your sessions and apply the
                        guidance you receive to reach your career goals.
                    @else
                        Find a mentor whose experience matches your interests
                        and start building a meaningful professional connection.
                    @endif
                </p>

            </div>


            {{-- WHY --}}

            <div class="mym-right-box">

                <h3 class="mym-right-title">
                    Why Mentorship?
                </h3>

                <div class="mym-benefit">

                    <div class="mym-benefit-icon">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>

                    <div>
                        <div class="mym-benefit-title">Expert Mentors</div>
                        <div class="mym-benefit-text">Verified professionals.</div>
                    </div>

                </div>

                <div class="mym-benefit">

                    <div class="mym-benefit-icon">
                        <i class="fa-solid fa-comments"></i>
                    </div>

                    <div>
                        <div class="mym-benefit-title">Personal Guidance</div>
                        <div class="mym-benefit-text">Learn directly from experts.</div>
                    </div>

                </div>

                <div class="mym-benefit">

                    <div class="mym-benefit-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <div>
                        <div class="mym-benefit-title">Career Growth</div>
                        <div class="mym-benefit-text">Build skills and confidence.</div>
                    </div>

                </div>

            </div>


            {{-- HOW IT WORKS --}}

            <div class="mym-right-box">

                <h3 class="mym-right-title">
                    How It Works
                </h3>

                <div class="mym-process">

                    <div class="mym-process-item">

                        <div class="mym-process-number">1</div>

                        <div>
                            <div class="mym-process-title">Request Mentorship</div>
                            <div class="mym-process-text">Send a request to a mentor.</div>
                        </div>

                    </div>

                    <div class="mym-process-item">

                        <div class="mym-process-number">2</div>

                        <div>
                            <div class="mym-process-title">Get Accepted</div>
                            <div class="mym-process-text">Mentor reviews and accepts.</div>
                        </div>

                    </div>

                    <div class="mym-process-item">

                        <div class="mym-process-number">3</div>

                        <div>
                            <div class="mym-process-title">Start Sessions</div>
                            <div class="mym-process-text">Join 1:1 mentorship sessions.</div>
                        </div>

                    </div>

                </div>

            </div>

        </aside>

    </div>

</div>


</div>

@endsection