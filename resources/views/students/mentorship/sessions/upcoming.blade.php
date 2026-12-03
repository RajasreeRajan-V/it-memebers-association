@extends('layouts.app')

@php($portal = 'student')

@section('title', 'Upcoming Sessions')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT UPCOMING SESSIONS
    ========================================================== */

    :root {
        --us-primary: #3376F2;
        --us-primary-dark: #245ED1;
        --us-purple: #7C4DFF;
        --us-green: #16A34A;
        --us-amber: #B77908;
        --us-red: #DC2626;
        --us-bg: #F6F8FC;
        --us-text: #172033;
        --us-muted: #667085;
        --us-border: #E5EAF2;
        --us-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    html { scroll-behavior: smooth; }

    .us-page,
    .us-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .us-page {
        background: var(--us-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    /* =========================================================
       HERO
    ========================================================== */

    .us-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--us-shadow);
    }

    .us-hero::after {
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

    .us-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .us-hero-content { min-width: 0; }

    .us-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--us-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .us-hero-title {
        margin: 0 0 14px;
        color: var(--us-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .us-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--us-primary), var(--us-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .us-hero-description {
        max-width: 460px;
        margin: 0 0 22px;
        color: var(--us-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* buttons always stay in ONE row */
    .us-hero-actions {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: nowrap;
        gap: 12px;
    }

    .us-hero-btn {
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

    .us-hero-btn.primary {
        background: var(--us-primary);
        color: #fff;
        box-shadow: 0 10px 22px rgba(51, 118, 242, .24);
    }

    .us-hero-btn.primary:hover {
        background: var(--us-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .us-hero-btn.outline {
        background: #fff;
        border-color: var(--us-primary);
        color: var(--us-primary);
    }

    .us-hero-btn.outline i { color: var(--us-primary); }

    .us-hero-btn.outline:hover {
        background: var(--us-primary);
        border-color: var(--us-primary);
        color: #fff;
        transform: translateY(-1px);
    }

    .us-hero-btn.outline:hover i { color: #fff; }

    /* ---------- hero image ---------- */

    .us-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
        transform: translateX(70px);
    }

    .us-hero-photo {
        position: relative;
        z-index: 2;
        display: block;
        height: 248px;
        width: auto;
        max-width: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        object-fit: cover;
    }

    /* ---------- hero features ---------- */

    .us-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .us-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .us-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        font-size: 17px;
    }

    .us-feature-icon.blue   { background: #DDE9FF; color: var(--us-primary); }
    .us-feature-icon.purple { background: #E9E1FF; color: var(--us-purple); }
    .us-feature-icon.green  { background: #D9F5E5; color: var(--us-green); }

    .us-feature-title {
        margin-bottom: 2px;
        color: var(--us-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .us-feature-text {
        color: var(--us-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       STATS
    ========================================================== */

    .us-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .us-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid var(--us-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--us-shadow);
    }

    .us-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF1FF;
        color: var(--us-primary);
        font-size: 18px;
    }

    .us-stat-icon.green { background: #DDF5E6; color: var(--us-green); }
    .us-stat-icon.amber { background: #FFF7E8; color: var(--us-amber); }

    .us-stat-value {
        margin-bottom: 3px;
        color: var(--us-text);
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .us-stat-label {
        color: var(--us-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .us-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* =========================================================
       SIDEBAR
    ========================================================== */

    .us-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .us-request-card {
        padding: 20px;
        border: 1px solid var(--us-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--us-shadow);
    }

    .us-request-card h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 8px;
        color: var(--us-text);
        font-size: 15px;
        font-weight: 700;
    }

    .us-request-card h3 i { color: var(--us-primary); }

    .us-request-card p {
        margin: 0 0 14px;
        color: var(--us-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    .us-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 10px;
        background: var(--us-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .us-apply-button:hover {
        background: var(--us-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ---------- quick links ---------- */

    .us-quick {
        padding: 10px;
        border: 1px solid var(--us-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--us-shadow);
    }

    .us-quick-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px;
        border-radius: 10px;
        text-decoration: none;
        transition: .15s ease;
    }

    .us-quick-link:hover { background: #F6F8FC; }

    .us-quick-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 14px;
    }

    .us-quick-icon.blue   { background: #EAF1FF; color: var(--us-primary); }
    .us-quick-icon.green  { background: #DDF5E6; color: var(--us-green); }
    .us-quick-icon.purple { background: #EEE8FF; color: var(--us-purple); }

    .us-quick-title {
        display: block;
        color: var(--us-text);
        font-size: 12.5px;
        font-weight: 600;
    }

    .us-quick-text {
        display: block;
        margin-top: 2px;
        color: #98A2B3;
        font-size: 11px;
    }

    /* ---------- tips ---------- */

    .us-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .us-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .us-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--us-purple);
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .us-tips-title {
        margin: 0;
        color: var(--us-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .us-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .us-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--us-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .us-tips-list li i {
        flex-shrink: 0;
        margin-top: 3px;
        color: var(--us-green);
        font-size: 12px;
    }

    .us-tips-list strong { color: var(--us-text); font-weight: 600; }

    /* =========================================================
       MAIN + SECTION HEADER
    ========================================================== */

    .us-main {
        min-width: 0;
        scroll-margin-top: 20px;
    }

    .us-section-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0 0 16px;
        text-align: center;
    }

    .us-section-title {
        margin: 0;
        color: var(--us-text);
        font-size: 19px;
        font-weight: 700;
    }

    .us-section-subtitle {
        margin-top: 3px;
        color: var(--us-muted);
        font-size: 12.5px;
    }

    .us-showing {
        color: var(--us-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    /* =========================================================
       TABLE CARD
    ========================================================== */

    .us-table-card {
        overflow: hidden;
        border: 1px solid var(--us-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--us-shadow);
    }

    .us-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 22px;
        border-bottom: 1px solid var(--us-border);
    }

    .us-table-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--us-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .us-table-title i { color: var(--us-primary); }

    .us-completed-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border: 1px solid #D5E1FA;
        border-radius: 10px;
        background: #EEF4FF;
        color: var(--us-primary);
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .us-completed-link:hover {
        background: var(--us-primary);
        border-color: var(--us-primary);
        color: #fff;
    }

    .us-table-wrap { width: 100%; overflow-x: auto; }

    .us-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
    }

    .us-table th {
        padding: 13px 18px;
        border-bottom: 1px solid var(--us-border);
        background: #FAFBFE;
        color: #8490A5;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: left;
        text-transform: uppercase;
    }

    .us-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #F0F2F7;
        color: #566176;
        font-size: 12px;
        vertical-align: middle;
    }

    .us-table tbody tr { transition: .18s ease; }
    .us-table tbody tr:hover { background: #FBFCFF; }
    .us-table tbody tr:last-child td { border-bottom: 0; }

    /* topic */
    .us-topic-cell { display: flex; align-items: center; gap: 10px; }

    .us-topic-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #EEF4FF, #F1ECFF);
        color: var(--us-primary);
        font-size: 13px;
    }

    .us-topic-name {
        max-width: 210px;
        color: var(--us-text);
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.4;
        word-break: break-word;
    }

    /* mentor */
    .us-mentor-cell { display: flex; align-items: center; gap: 9px; }

    .us-mentor-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border-radius: 10px;
        background: linear-gradient(135deg, #3376F2, #7C4DFF);
        color: #fff;
        font-size: 13px;
        font-weight: 800;
    }

    .us-mentor-name {
        color: #354157;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* date / time */
    .us-date-cell,
    .us-time-cell {
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        color: #748096;
    }

    .us-date-cell i { color: var(--us-primary); font-size: 11px; }
    .us-time-cell i { color: var(--us-purple); font-size: 11px; }

    /* status */
    .us-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .us-badge.confirmed { background: #ECFDF5; color: #047857; }
    .us-badge.scheduled { background: #FFF7E8; color: #B77908; }

    .us-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* actions */
    .us-actions-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .us-actions-cell form { margin: 0; }

    .us-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 0 13px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .us-btn.primary {
        background: var(--us-primary);
        color: #fff !important;
    }

    .us-btn.primary:hover { background: var(--us-primary-dark); }

    .us-btn.join {
        background: #ECFDF5;
        border-color: #CFF5DC;
        color: #047857 !important;
    }

    .us-btn.join:hover { background: #DDF5E6; }

    /* join button locked (before the 10-minute window opens) */
    .us-btn.join.is-locked,
    .us-btn:disabled {
        background: #F2F4F7;
        border-color: #E4E7EC;
        color: #98A2B3 !important;
        cursor: not-allowed;
        opacity: .85;
    }

    .us-btn.join.is-locked:hover { background: #F2F4F7; }

    .us-btn.details {
        background: #EEF4FF;
        border-color: #DCE8FF;
        color: var(--us-primary) !important;
    }

    .us-btn.details:hover {
        background: var(--us-primary);
        border-color: var(--us-primary);
        color: #fff !important;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .us-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .us-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--us-primary);
        font-size: 24px;
    }

    .us-empty h5 {
        margin: 0 0 7px;
        color: var(--us-text);
        font-size: 17px;
        font-weight: 700;
    }

    .us-empty p {
        max-width: 430px;
        margin: 0 auto 16px;
        color: var(--us-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .us-empty-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0 20px;
        border-radius: 9px;
        background: var(--us-primary);
        color: #fff !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .us-empty-btn:hover { background: var(--us-primary-dark); }

    /* =========================================================
       READY TIP
    ========================================================== */

    .us-ready {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 22px;
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .us-ready-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border-radius: 50%;
        background: #fff;
        color: var(--us-purple);
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .us-ready-title {
        margin-bottom: 3px;
        color: var(--us-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .us-ready-text {
        color: var(--us-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    /* =========================================================
       PAGINATION (only shown if the controller paginates)
    ========================================================== */

    .us-pagination {
        display: flex;
        justify-content: center;
        padding: 18px 16px;
        border-top: 1px solid var(--us-border);
        overflow-x: auto;
    }

    .us-pagination nav { max-width: 100%; }

    .us-pagination nav > div:first-child { display: none; }

    .us-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .us-pagination .page-link {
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
        color: var(--us-text);
        font-size: 13px;
        box-shadow: none;
    }

    .us-pagination .page-item.active .page-link {
        background: var(--us-primary);
        border-color: var(--us-primary) !important;
        color: #fff;
    }

    .us-pagination .page-item.disabled .page-link {
        color: #B5BDCB;
        background: #fff;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .us-hero { padding: 34px 28px; }

        .us-hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .us-hero-description { margin-left: auto; margin-right: auto; }

        .us-hero-actions { justify-content: center; }

        .us-hero-visual { order: 3; margin-top: 6px; transform: none; }

        .us-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .us-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .us-body { grid-template-columns: 1fr; }

        .us-sidebar { position: static; }
    }

    @media (max-width: 768px) {

        .us-page { padding: 16px 12px 32px; }

        .us-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .us-hero-title { font-size: 27px; }

        .us-hero-description { font-size: 14px; }

        .us-hero-photo { height: 240px; }

        .us-stats { grid-template-columns: 1fr; gap: 12px; }

        .us-body { gap: 18px; }

        .us-apply-button:hover { transform: none; }

        .us-apply-button { height: 46px; }

        .us-table-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .us-completed-link {
            width: 100%;
            justify-content: center;
            min-height: 42px;
        }

        /* ---- table becomes stacked cards ---- */

        .us-table-wrap { overflow: visible; }

        .us-table {
            display: block;
            min-width: 0;
        }

        .us-table thead { display: none; }

        .us-table tbody {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 16px;
        }

        .us-table tbody tr {
            display: block;
            padding: 4px 16px 16px;
            border: 1px solid var(--us-border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(31, 41, 55, 0.06);
        }

        .us-table tbody tr:hover { background: #fff; }

        .us-table tbody tr td,
        .us-table tbody tr:last-child td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px dashed #E9EDF4;
            font-size: 13px;
        }

        .us-table tbody tr td::before {
            content: attr(data-label);
            flex-shrink: 0;
            color: #8792A7;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
        }

        /* topic = card title, no label */
        .us-table tbody tr td.us-topic-td,
        .us-table tbody tr:last-child td.us-topic-td {
            padding-top: 14px;
            border-bottom: 1px solid #EEF1F6;
        }

        .us-table tbody tr td.us-topic-td::before { display: none; }

        .us-topic-name { max-width: none; font-size: 14px; }

        /* actions = full-width button row, no label */
        .us-table tbody tr td.us-actions-td,
        .us-table tbody tr:last-child td.us-actions-td {
            display: block;
            padding: 14px 0 0;
            border-bottom: 0;
        }

        .us-table tbody tr td.us-actions-td::before { display: none; }

        .us-actions-cell { flex-wrap: wrap; width: 100%; }

        .us-actions-cell form { flex: 1 1 100%; }

        .us-actions-cell form .us-btn { width: 100%; }

        .us-actions-cell > .us-btn { flex: 1 1 calc(50% - 8px); }

        .us-btn { min-height: 42px; font-size: 12px; border-radius: 10px; }

        .us-ready { align-items: flex-start; }
    }

    @media (max-width: 600px) {

        .us-hero-actions {
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: stretch;
            gap: 8px;
        }

        .us-hero-btn {
            flex: 1 1 0;
            min-width: 0;
            padding: 12px 8px;
            gap: 6px;
            font-size: 12px;
        }

        .us-features { grid-template-columns: 1fr; gap: 10px; }

        .us-feature { padding: 14px 16px; }

        .us-hero-visual { display: none; }

        .us-section-title { font-size: 18px; }

        .us-table tbody { padding: 14px; }

        .us-empty { padding: 45px 18px; }

        .us-empty-btn { width: 100%; }
    }

    @media (max-width: 480px) {

        .us-hero { padding: 24px 18px; }

        .us-hero-title { font-size: 24px; }

        .us-hero-description { font-size: 13px; margin-bottom: 20px; }

        .us-hero-btn { font-size: 11.5px; padding: 11px 6px; }

        .us-ready { padding: 16px; gap: 12px; }
    }

    @media (max-width: 360px) {

        .us-page { padding: 14px 8px 28px; }

        .us-hero-btn { font-size: 10.5px; gap: 4px; }

        .us-actions-cell > .us-btn { flex: 1 1 100%; }
    }
</style>


<div class="us-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="us-hero">

        <div class="us-hero-grid">

            {{-- CONTENT --}}
            <div class="us-hero-content">

                <div class="us-label">
                    <i class="fa-regular fa-calendar-days"></i>
                    Student Mentorship
                </div>

                <h1 class="us-hero-title">
                    Your Upcoming
                    <span>Mentor Sessions</span>
                </h1>

                <p class="us-hero-description">
                    Stay on top of your mentorship journey. View your
                    scheduled sessions, confirm your attendance and
                    join your mentor when it's time.
                </p>

                <div class="us-hero-actions">

                    <a href="#upcoming-sessions" class="us-hero-btn primary">
                        <i class="fa-regular fa-calendar-check"></i>
                        View Sessions
                    </a>

                    <a href="{{ route('student.mentors.index') }}" class="us-hero-btn outline">
                        <i class="fa-solid fa-user-plus"></i>
                        Find a Mentor
                    </a>

                </div>

            </div>


            {{-- HERO IMAGE --}}
            <div class="us-hero-visual">
                <img
                    src="{{ asset('assets/img/vfi.webp') }}"
                    alt="Upcoming mentor sessions"
                    class="us-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="us-features">

                <div class="us-feature">
                    <div class="us-feature-icon blue">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div>
                        <div class="us-feature-title">Expert Mentors</div>
                        <div class="us-feature-text">Verified professionals</div>
                    </div>
                </div>

                <div class="us-feature">
                    <div class="us-feature-icon purple">
                        <i class="fa-regular fa-comments"></i>
                    </div>
                    <div>
                        <div class="us-feature-title">Personal Guidance</div>
                        <div class="us-feature-text">Learn directly from experts</div>
                    </div>
                </div>

                <div class="us-feature">
                    <div class="us-feature-icon green">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                    <div>
                        <div class="us-feature-title">Career Growth</div>
                        <div class="us-feature-text">Build skills and confidence</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="us-stats">

        <div class="us-stat">
            <div class="us-stat-icon">
                <i class="fa-regular fa-calendar"></i>
            </div>
            <div>
                <div class="us-stat-value">{{ $totalUpcoming }}</div>
                <div class="us-stat-label">Upcoming Sessions</div>
            </div>
        </div>

        <div class="us-stat">
            <div class="us-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div class="us-stat-value">{{ $confirmedCount }}</div>
                <div class="us-stat-label">Confirmed Sessions</div>
            </div>
        </div>

        <div class="us-stat">
            <div class="us-stat-icon amber">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div>
                <div class="us-stat-value">{{ $scheduledCount }}</div>
                <div class="us-stat-label">Awaiting Confirmation</div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + MAIN
    ====================================================== --}}
    <div class="us-body">

        {{-- ================= SIDEBAR ================= --}}
        <div class="us-sidebar">

            {{-- REQUEST CARD --}}
            <aside class="us-request-card">

                <h3>
                    <i class="fa-regular fa-calendar-check"></i>
                    Your Sessions
                </h3>

                <p>
                    Review sessions scheduled with your mentor, confirm
                    attendance and join on time.
                </p>

                <a href="{{ route('student.sessions.completed') }}" class="us-apply-button">
                    <i class="fa-solid fa-circle-check"></i>
                    Completed Sessions
                </a>

            </aside>


            {{-- QUICK LINKS --}}
            <div class="us-quick">

                {{-- stays on this page and jumps to "Upcoming Sessions" --}}
                <a href="#upcoming-sessions" class="us-quick-link">
                    <span class="us-quick-icon blue"><i class="fa-solid fa-table-cells-large"></i></span>
                    <span>
                        <span class="us-quick-title">Upcoming Sessions</span>
                        <span class="us-quick-text">All scheduled sessions</span>
                    </span>
                </a>

                <a href="{{ route('student.sessions.completed') }}" class="us-quick-link">
                    <span class="us-quick-icon green"><i class="fa-solid fa-circle-check"></i></span>
                    <span>
                        <span class="us-quick-title">Completed Sessions</span>
                        <span class="us-quick-text">Your session history</span>
                    </span>
                </a>

                <a href="{{ route('student.mentors.index') }}" class="us-quick-link">
                    <span class="us-quick-icon purple"><i class="fa-solid fa-user-plus"></i></span>
                    <span>
                        <span class="us-quick-title">Find Mentors</span>
                        <span class="us-quick-text">Browse all mentors</span>
                    </span>
                </a>

            </div>


            {{-- TIPS --}}
            <div class="us-tips">

                <div class="us-tips-header">
                    <span class="us-tips-icon"><i class="fa-solid fa-lightbulb"></i></span>
                    <h4 class="us-tips-title">Quick Tips</h4>
                </div>

                <ul class="us-tips-list">
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span><strong>Confirm attendance</strong> as soon as a session is scheduled.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>The <strong>Join</strong> button unlocks <strong>10 minutes</strong> before the session starts.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Join <strong>on time</strong> and test your audio and camera first.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Prepare your <strong>questions</strong> before the session.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Take <strong>notes</strong> and review them afterwards.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Finish the <strong>tasks</strong> your mentor gives you.</span>
                    </li>
                </ul>

            </div>

        </div>


        {{-- ================= MAIN ================= --}}
        <main class="us-main" id="upcoming-sessions">

            <div class="us-section-header">

                <div>
                    <h2 class="us-section-title">Upcoming Sessions</h2>
                    <div class="us-section-subtitle">
                        Sessions scheduled with your mentor
                    </div>
                </div>

            </div>


            <div class="us-table-card">

                <div class="us-table-header">

                    <div class="us-table-title">
                        <i class="fa-regular fa-calendar-days"></i>
                        Your Upcoming Sessions
                    </div>

                    <a href="{{ route('student.sessions.completed') }}" class="us-completed-link">
                        <i class="fa-solid fa-circle-check"></i>
                        Completed Sessions
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </div>


                @if($sessions->count() > 0)

                    <div class="us-table-wrap">

                        <table class="us-table">

                            <thead>
                                <tr>
                                    <th>Topic</th>
                                    <th>Mentor</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($sessions as $s)

                                    <?php
                                        // Session start moment (same precedence as the Date / Time columns)
                                        if ($s->session_date && $s->start_time) {
                                            $startAt = \Carbon\Carbon::parse(
                                                $s->session_date->format('Y-m-d') . ' ' . $s->start_time
                                            );
                                        } elseif ($s->starts_at) {
                                            $startAt = \Carbon\Carbon::parse($s->starts_at);
                                        } else {
                                            $startAt = null;
                                        }

                                        // Join unlocks 10 minutes before start
                                        $joinOpensAt = $startAt ? $startAt->copy()->subMinutes(10) : null;
                                        $canJoin     = $joinOpensAt && now()->gte($joinOpensAt);
                                    ?>

                                    <tr>

                                        {{-- TOPIC --}}
                                        <td class="us-topic-td" data-label="Topic">

                                            <div class="us-topic-cell">

                                                <div class="us-topic-icon">
                                                    <i class="fa-solid fa-comments"></i>
                                                </div>

                                                <div class="us-topic-name">
                                                    {{ $s->topic }}
                                                </div>

                                            </div>

                                        </td>


                                        {{-- MENTOR --}}
                                        <td data-label="Mentor">

                                            <div class="us-mentor-cell">

                                                <div class="us-mentor-avatar">
                                                    {{ strtoupper(substr($s->mentor->name ?? 'M', 0, 1)) }}
                                                </div>

                                                <div class="us-mentor-name">
                                                    {{ $s->mentor->name ?? 'Mentor' }}
                                                </div>

                                            </div>

                                        </td>


                                        {{-- DATE --}}
                                        <td data-label="Date">

                                            <div class="us-date-cell">

                                                <i class="fa-regular fa-calendar"></i>

                                                {{ $s->session_date
                                                    ? $s->session_date->format('d M Y')
                                                    : \Carbon\Carbon::parse($s->starts_at)->format('d M Y')
                                                }}

                                            </div>

                                        </td>


                                        {{-- TIME --}}
                                        <td data-label="Time">

                                            <div class="us-time-cell">

                                                <i class="fa-regular fa-clock"></i>

                                                @if($s->start_time)

                                                    {{ \Carbon\Carbon::parse($s->start_time)->format('h:i A') }}

                                                @elseif($s->starts_at)

                                                    {{ \Carbon\Carbon::parse($s->starts_at)->format('h:i A') }}

                                                @else

                                                    —

                                                @endif

                                            </div>

                                        </td>


                                        {{-- STATUS --}}
                                        <td data-label="Status">

                                            @if($s->status === 'confirmed')

                                                <span class="us-badge confirmed">
                                                    <span class="us-status-dot"></span>
                                                    Confirmed
                                                </span>

                                            @else

                                                <span class="us-badge scheduled">
                                                    <span class="us-status-dot"></span>
                                                    Scheduled
                                                </span>

                                            @endif

                                        </td>


                                        {{-- ACTIONS --}}
                                        <td class="us-actions-td" data-label="Actions">

                                            <div class="us-actions-cell">

                                                {{-- CONFIRM --}}
                                                @if($s->status === 'scheduled')

                                                    <form
                                                        method="POST"
                                                        action="{{ route('student.sessions.confirm', $s) }}"
                                                    >

                                                        @csrf

                                                        <button type="submit" class="us-btn primary">
                                                            <i class="fa-solid fa-check"></i>
                                                            Confirm
                                                        </button>

                                                    </form>

                                                @endif


                                                {{-- JOIN (enabled only 10 minutes before start) --}}
                                                @if($s->meeting_link && $s->status === 'confirmed')

                                                    @if($canJoin)

                                                        <a
                                                            href="{{ $s->meeting_link }}"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            class="us-btn join"
                                                        >
                                                            <i class="fa-solid fa-video"></i>
                                                            Join
                                                        </a>

                                                    @else

                                                        <button
                                                            type="button"
                                                            class="us-btn join is-locked"
                                                            disabled
                                                            data-join-url="{{ $s->meeting_link }}"
                                                            data-opens-at="{{ $joinOpensAt ? $joinOpensAt->getTimestampMs() : '' }}"
                                                            title="Join opens 10 minutes before the session starts"
                                                        >
                                                            <i class="fa-solid fa-lock"></i>
                                                            <span>Join opens {{ $joinOpensAt ? $joinOpensAt->format('h:i A') : 'soon' }}</span>
                                                        </button>

                                                    @endif

                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>


                    {{-- PAGINATION (only when the controller paginates) --}}
                    @if(method_exists($sessions, 'hasPages') && $sessions->hasPages())
                        <div class="us-pagination">
                            {{ $sessions->onEachSide(1)->links() }}
                        </div>
                    @endif

                @else

                    <div class="us-empty">

                        <div class="us-empty-icon">
                            <i class="fa-regular fa-calendar"></i>
                        </div>

                        <h5>No Upcoming Sessions</h5>

                        <p>
                            You don't have any sessions scheduled at the moment.
                            Find a mentor and start your mentorship journey to
                            schedule your first session.
                        </p>

                        <a href="{{ route('student.mentors.index') }}" class="us-empty-btn">
                            <i class="fa-solid fa-user-plus"></i>
                            Find a Mentor
                        </a>

                    </div>

                @endif

            </div>


            {{-- READY TIP --}}
            <div class="us-ready">

                <div class="us-ready-icon">
                    <i class="fa-solid fa-lightbulb"></i>
                </div>

                <div>

                    <div class="us-ready-title">
                        Get ready for your next session
                    </div>

                    <div class="us-ready-text">
                        Review your previous session notes, prepare your questions
                        and make sure you're ready before joining your upcoming
                        mentorship meeting. The Join button unlocks 10 minutes
                        before the session starts.
                    </div>

                </div>

            </div>

        </main>

    </div>

</div>


{{-- =====================================================
     JOIN BUTTON UNLOCK (no page refresh needed)
====================================================== --}}
<script>
(function () {
    // Use server time so a wrong device clock can't unlock the button early
    var offset = {{ now()->getTimestampMs() }} - Date.now();

    function refresh() {
        var now = Date.now() + offset;

        document.querySelectorAll('.us-btn.join.is-locked').forEach(function (btn) {
            var opensAt = parseInt(btn.dataset.opensAt, 10);
            if (!opensAt || now < opensAt) return;

            var a = document.createElement('a');
            a.href = btn.dataset.joinUrl;
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
            a.className = 'us-btn join';
            a.innerHTML = '<i class="fa-solid fa-video"></i> Join';
            btn.replaceWith(a);
        });
    }

    refresh();
    setInterval(refresh, 15000);
})();
</script>

@endsection