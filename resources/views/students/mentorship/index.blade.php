@extends('layouts.app')

@php($portal = 'student')

@section('title', 'My Mentorship')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT MENTORSHIP
    ========================================================== */

    :root {
        --ms-primary: #3376F2;
        --ms-primary-dark: #245ED1;
        --ms-purple: #7C4DFF;
        --ms-green: #16A34A;
        --ms-amber: #B77908;
        --ms-red: #DC2626;
        --ms-bg: #F6F8FC;
        --ms-text: #172033;
        --ms-muted: #667085;
        --ms-border: #E5EAF2;
        --ms-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    html { scroll-behavior: smooth; }

    .ms-page,
    .ms-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .ms-page {
        background: var(--ms-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    /* =========================================================
       HERO
    ========================================================== */

    .ms-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--ms-shadow);
    }

    .ms-hero::after {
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

    .ms-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .ms-hero-content { min-width: 0; }

    .ms-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--ms-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .ms-hero-title {
        margin: 0 0 14px;
        color: var(--ms-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .ms-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--ms-primary), var(--ms-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .ms-hero-description {
        max-width: 460px;
        margin: 0 0 22px;
        color: var(--ms-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* buttons always stay in ONE row */
    .ms-hero-actions {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: nowrap;
        gap: 12px;
    }

    .ms-hero-btn {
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

    .ms-hero-btn.primary {
        background: var(--ms-primary);
        color: #fff;
        box-shadow: 0 10px 22px rgba(51, 118, 242, .24);
    }

    .ms-hero-btn.primary:hover {
        background: var(--ms-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .ms-hero-btn.outline {
        background: #fff;
        border-color: var(--ms-primary);
        color: var(--ms-primary);
    }

    .ms-hero-btn.outline i { color: var(--ms-primary); }

    .ms-hero-btn.outline:hover {
        background: var(--ms-primary);
        border-color: var(--ms-primary);
        color: #fff;
        transform: translateY(-1px);
    }

    .ms-hero-btn.outline:hover i { color: #fff; }

    /* ---------- hero image ---------- */

    .ms-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
        transform: translateX(70px);
    }

    .ms-hero-photo {
        position: relative;
        z-index: 2;
        display: block;
        height: 268px;
        width: auto;
        max-width: 100%;
        border: 0;
        border-radius: 0;
        box-shadow: none;
        object-fit: cover;
    }

    /* ---------- hero features ---------- */

    .ms-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .ms-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .ms-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        font-size: 17px;
    }

    .ms-feature-icon.blue   { background: #DDE9FF; color: var(--ms-primary); }
    .ms-feature-icon.purple { background: #E9E1FF; color: var(--ms-purple); }
    .ms-feature-icon.green  { background: #D9F5E5; color: var(--ms-green); }

    .ms-feature-title {
        margin-bottom: 2px;
        color: var(--ms-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .ms-feature-text {
        color: var(--ms-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       STATS
    ========================================================== */

    .ms-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .ms-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--ms-shadow);
    }

    .ms-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF1FF;
        color: var(--ms-primary);
        font-size: 18px;
    }

    .ms-stat-icon.purple { background: #EEE8FF; color: var(--ms-purple); }
    .ms-stat-icon.green  { background: #DDF5E6; color: var(--ms-green); }

    .ms-stat-value {
        margin-bottom: 3px;
        color: var(--ms-text);
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .ms-stat-label {
        color: var(--ms-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .ms-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* =========================================================
       SIDEBAR
    ========================================================== */

    .ms-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .ms-request-card {
        padding: 20px;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--ms-shadow);
    }

    .ms-request-card h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 8px;
        color: var(--ms-text);
        font-size: 15px;
        font-weight: 700;
    }

    .ms-request-card h3 i { color: var(--ms-primary); }

    .ms-request-card p {
        margin: 0 0 14px;
        color: var(--ms-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    .ms-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 10px;
        background: var(--ms-primary);
        color: #fff;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .ms-apply-button:hover {
        background: var(--ms-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ---------- quick links ---------- */

    .ms-quick {
        padding: 10px;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--ms-shadow);
    }

    .ms-quick-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px;
        border-radius: 10px;
        text-decoration: none;
        transition: .15s ease;
    }

    .ms-quick-link:hover { background: #F6F8FC; }

    .ms-quick-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 14px;
    }

    .ms-quick-icon.blue   { background: #EAF1FF; color: var(--ms-primary); }
    .ms-quick-icon.green  { background: #DDF5E6; color: var(--ms-green); }
    .ms-quick-icon.purple { background: #EEE8FF; color: var(--ms-purple); }

    .ms-quick-title {
        display: block;
        color: var(--ms-text);
        font-size: 12.5px;
        font-weight: 600;
    }

    .ms-quick-text {
        display: block;
        margin-top: 2px;
        color: #98A2B3;
        font-size: 11px;
    }

    /* ---------- tips ---------- */

    .ms-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .ms-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .ms-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--ms-purple);
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .ms-tips-title {
        margin: 0;
        color: var(--ms-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .ms-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .ms-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--ms-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .ms-tips-list li i {
        flex-shrink: 0;
        margin-top: 3px;
        color: var(--ms-green);
        font-size: 12px;
    }

    .ms-tips-list strong { color: var(--ms-text); font-weight: 600; }

    /* =========================================================
       MAIN + SECTION HEADERS
    ========================================================== */

    .ms-main {
        min-width: 0;
        scroll-margin-top: 20px;
    }

    .ms-section { margin-bottom: 28px; scroll-margin-top: 20px; }

    .ms-section.ms-full { width: 100%; margin: 28px 0 0; }

    .ms-section-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0 0 16px;
        text-align: center;
    }

    .ms-section-title {
        margin: 0;
        color: var(--ms-text);
        font-size: 19px;
        font-weight: 700;
    }

    .ms-section-subtitle {
        margin-top: 3px;
        color: var(--ms-muted);
        font-size: 12.5px;
    }

    .ms-showing {
        color: var(--ms-muted);
        font-size: 12px;
        white-space: nowrap;
    }

    .ms-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--ms-primary);
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .ms-link:hover { color: var(--ms-primary-dark); }

    /* =========================================================
       ACTIVE MENTOR CARD
    ========================================================== */

    .ms-mentor-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 20px 22px;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--ms-shadow);
    }

    .ms-mentor-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .ms-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        flex-shrink: 0;
        border-radius: 13px;
        background: linear-gradient(135deg, #3376F2, #7C4DFF);
        color: #fff;
        font-size: 19px;
        font-weight: 800;
    }

    .ms-mentor-info { min-width: 0; }

    .ms-mentor-info strong {
        display: block;
        overflow: hidden;
        color: var(--ms-text);
        font-size: 15px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ms-mentor-info span {
        display: block;
        margin-top: 3px;
        color: var(--ms-muted);
        font-size: 12.5px;
    }

    .ms-mentor-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    /* =========================================================
       BADGES
    ========================================================== */

    .ms-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .ms-badge.pending   { background: #FFF7E8; color: #B77908; }
    .ms-badge.accepted,
    .ms-badge.completed,
    .ms-badge.active    { background: #ECFDF5; color: #047857; }
    .ms-badge.rejected,
    .ms-badge.cancelled { background: #FFF0F0; color: #D13B40; }
    .ms-badge.time,
    .ms-badge.scheduled { background: #E4EEFF; color: #2F6BE0; }

    .ms-online-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    /* =========================================================
       BUTTONS
    ========================================================== */

    .ms-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0 18px;
        border: 0;
        border-radius: 9px;
        background: var(--ms-primary);
        color: #fff !important;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .ms-btn:hover { background: var(--ms-primary-dark); }

    .ms-btn.secondary {
        border: 1px solid #D5E1FA;
        background: #fff;
        color: var(--ms-primary) !important;
    }

    .ms-btn.secondary:hover { background: #EEF4FF; }

    .ms-btn.danger {
        border: 1px solid #FFD9DA;
        background: #FFF0F0;
        color: #D13B40 !important;
        min-height: 36px;
        padding: 0 13px;
        font-size: 11.5px;
    }

    .ms-btn.danger:hover { background: #FFE5E5; }

    .ms-btn.small {
        min-height: 36px;
        padding: 0 13px;
        font-size: 11.5px;
    }

    /* =========================================================
       SESSION CARD
    ========================================================== */

    .ms-session-card {
        position: relative;
        overflow: hidden;
        padding: 22px 24px;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--ms-shadow);
    }

    .ms-session-card::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: var(--ms-primary);
    }

    .ms-session-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .ms-session-next { color: #A0A8B8; font-size: 11px; }

    .ms-session-topic {
        margin-bottom: 14px;
        color: var(--ms-text);
        font-size: 18px;
        font-weight: 700;
        word-break: break-word;
    }

    .ms-session-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ms-session-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #EDF0F6;
        border-radius: 8px;
        background: #F8FAFD;
        color: #748096;
        font-size: 12px;
    }

    .ms-session-meta-item i { color: var(--ms-primary); }

    .ms-session-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    /* =========================================================
       TABLE CARDS
    ========================================================== */

    .ms-table-card {
        overflow: hidden;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--ms-shadow);
    }

    .ms-table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 22px;
        border-bottom: 1px solid var(--ms-border);
    }

    .ms-table-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--ms-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .ms-table-title i { color: var(--ms-primary); }

    .ms-table-count { color: #98A2B3; font-size: 11.5px; }

    .ms-table-wrap { overflow-x: auto; }

    .ms-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
    }

    .ms-table th {
        padding: 13px 22px;
        border-bottom: 1px solid var(--ms-border);
        background: #FAFBFE;
        color: #8490A5;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: left;
        text-transform: uppercase;
    }

    .ms-table td {
        padding: 16px 22px;
        border-bottom: 1px solid #F0F2F7;
        color: #566176;
        font-size: 12px;
        vertical-align: middle;
    }

    .ms-table tbody tr:last-child td { border-bottom: 0; }
    .ms-table tbody tr:hover { background: #FBFCFF; }

    .ms-topic-cell { color: #354157; font-weight: 700; }

    .ms-date-cell {
        color: #748096;
        font-size: 12px;
        white-space: nowrap;
    }

    .ms-person-cell {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .ms-person-avatar {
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

    .ms-person-name {
        color: #354157;
        font-size: 12.5px;
        font-weight: 700;
    }

    .ms-career-goal {
        max-width: 240px;
        color: #68758B;
        font-size: 12px;
        line-height: 1.55;
    }

    .ms-suggestion-box {
        margin-bottom: 9px;
        padding: 10px 12px;
        border: 1px solid #E5EBF8;
        border-radius: 8px;
        background: #F7F9FF;
        color: #657188;
        font-size: 11px;
        line-height: 1.6;
    }

    .ms-no-action { color: #A0A8B8; font-size: 11px; }

    /* =========================================================
       EMPTY STATES
    ========================================================== */

    .ms-empty {
        padding: 45px 20px;
        border: 1px solid var(--ms-border);
        border-radius: 14px;
        background: #fff;
        text-align: center;
    }

    .ms-empty.flat {
        padding: 48px 20px;
        border: 0;
        border-radius: 0;
    }

    .ms-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 15px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--ms-primary);
        font-size: 24px;
    }

    .ms-empty h5 {
        margin: 0 0 7px;
        color: var(--ms-text);
        font-size: 17px;
        font-weight: 700;
    }

    .ms-empty p {
        max-width: 420px;
        margin: 0 auto 16px;
        color: var(--ms-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    /* =========================================================
       PAGINATION
    ========================================================== */

   .ms-pagination {
    display: flex !important;
    justify-content: center;
    align-items: center;
    width: 100%;
    padding: 20px;
    margin: 0;
    visibility: visible;
}

    .ms-pagination nav { max-width: 100%; }

    .ms-pagination nav > div:first-child { display: none; }

    .ms-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .ms-pagination .page-link {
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
        color: var(--ms-text);
        font-size: 13px;
        box-shadow: none;
    }

    .ms-pagination .page-item.active .page-link {
        background: var(--ms-primary);
        border-color: var(--ms-primary) !important;
        color: #fff;
    }

    .ms-pagination .page-item.disabled .page-link {
        color: #B5BDCB;
        background: #fff;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .ms-hero { padding: 34px 28px; }

        .ms-hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .ms-hero-description { margin-left: auto; margin-right: auto; }

        .ms-hero-actions { justify-content: center; }

        .ms-hero-visual { order: 3; margin-top: 6px; transform: none; }

        .ms-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .ms-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .ms-body { grid-template-columns: 1fr; }

        .ms-sidebar { position: static; }
    }

    @media (max-width: 768px) {

        .ms-page { padding: 16px 12px 32px; }

        .ms-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .ms-hero-title { font-size: 27px; }

        .ms-hero-description { font-size: 14px; }

        .ms-hero-photo { height: 240px; }

        .ms-stats { grid-template-columns: 1fr; gap: 12px; }

        .ms-body { gap: 18px; }

        .ms-apply-button:hover { transform: none; }

        .ms-apply-button { height: 46px; }

        .ms-mentor-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .ms-mentor-right {
            width: 100%;
            justify-content: space-between;
        }
    }

    @media (max-width: 600px) {

        /* keep both hero buttons side by side on mobile */
        .ms-hero-actions {
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: stretch;
            gap: 8px;
        }

        .ms-hero-btn {
            flex: 1 1 0;
            min-width: 0;
            padding: 12px 8px;
            gap: 6px;
            font-size: 12px;
        }

        .ms-features { grid-template-columns: 1fr; gap: 10px; }

        .ms-feature { padding: 14px 16px; }

        .ms-hero-visual { display: none; }

        .ms-section-title { font-size: 18px; }

        .ms-session-card { padding: 20px 18px; }

        .ms-session-actions .ms-btn { width: 100%; }

        .ms-session-actions form { width: 100%; }
    }

    @media (max-width: 480px) {

        .ms-hero { padding: 24px 18px; }

        .ms-hero-title { font-size: 24px; }

        .ms-hero-description { font-size: 13px; margin-bottom: 20px; }

        .ms-hero-btn { font-size: 11.5px; padding: 11px 6px; }
    }

    @media (max-width: 360px) {

        .ms-page { padding: 14px 8px 28px; }

        .ms-hero-btn { font-size: 10.5px; gap: 4px; }
    }
</style>


<div class="ms-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="ms-hero">

        <div class="ms-hero-grid">

            {{-- CONTENT --}}
            <div class="ms-hero-content">

                <div class="ms-label">
                    <i class="fa-solid fa-graduation-cap"></i>
                    Student Mentorship
                </div>

                <h1 class="ms-hero-title">
                    Grow Your Career
                    <span>With the Right Mentor</span>
                </h1>

                <p class="ms-hero-description">
                    Get personalized guidance, build your skills, prepare for
                    your career and learn directly from experienced industry
                    professionals.
                </p>

                <div class="ms-hero-actions">

                    @if($activeMentorship)

                        <a href="{{ route('student.mentors.show', $activeMentorship->mentor) }}"
                           class="ms-hero-btn primary">
                            <i class="fa-solid fa-user-tie"></i>
                            View My Mentor
                        </a>

                        <a href="{{ route('student.sessions.upcoming') }}"
                           class="ms-hero-btn outline">
                            <i class="fa-regular fa-calendar"></i>
                            View Sessions
                        </a>

                    @else

                        <a href="{{ route('student.mentors.index') }}"
                           class="ms-hero-btn primary">
                            <i class="fa-solid fa-user-plus"></i>
                            Find a Mentor
                        </a>

                        <a href="#request-history"
                           class="ms-hero-btn outline">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            View Requests
                        </a>

                    @endif

                </div>

            </div>


            {{-- HERO IMAGE --}}
            <div class="ms-hero-visual">
                <img
                    src="{{ asset('assets/img/gttt.webp') }}"
                    alt="Student mentorship"
                    class="ms-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="ms-features">

                <div class="ms-feature">
                    <div class="ms-feature-icon blue">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div>
                        <div class="ms-feature-title">Expert Mentors</div>
                        <div class="ms-feature-text">Verified professionals</div>
                    </div>
                </div>

                <div class="ms-feature">
                    <div class="ms-feature-icon purple">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <div>
                        <div class="ms-feature-title">Personal Guidance</div>
                        <div class="ms-feature-text">Learn directly from experts</div>
                    </div>
                </div>

                <div class="ms-feature">
                    <div class="ms-feature-icon green">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="ms-feature-title">Career Growth</div>
                        <div class="ms-feature-text">Build skills and confidence</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="ms-stats">

        <div class="ms-stat">
            <div class="ms-stat-icon">
                <i class="fa-solid fa-paper-plane"></i>
            </div>
            <div>
                <div class="ms-stat-value">{{ number_format($requestStats['total']) }}</div>
                <div class="ms-stat-label">Total Requests</div>
            </div>
        </div>

        <div class="ms-stat">
            <div class="ms-stat-icon purple">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <div class="ms-stat-value">{{ $requestStats['pending'] }}</div>
                <div class="ms-stat-label">Pending Requests</div>
            </div>
        </div>

        <div class="ms-stat">
            <div class="ms-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div class="ms-stat-value">{{ $requestStats['accepted'] }}</div>
                <div class="ms-stat-label">Accepted Requests</div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + MAIN
    ====================================================== --}}
    <div class="ms-body">

        {{-- ================= SIDEBAR ================= --}}
        <div class="ms-sidebar">

            {{-- REQUEST CARD --}}
            <aside class="ms-request-card">

                <h3>
                    <i class="fa-solid fa-user-tie"></i>
                    {{ $activeMentorship ? 'Your Mentor' : 'Need a Mentor?' }}
                </h3>

                @if($activeMentorship)

                    <p>
                        You are connected with
                        <strong>{{ $activeMentorship->mentor->name }}</strong>.
                        View the profile or check your sessions.
                    </p>

                    <a href="{{ route('student.mentors.show', $activeMentorship->mentor) }}"
                       class="ms-apply-button">
                        <i class="fa-solid fa-user"></i>
                        View Mentor Profile
                    </a>

                @else

                    <p>
                        Explore experienced professionals and send a
                        personalized mentorship request.
                    </p>

                    <a href="{{ route('student.mentors.index') }}" class="ms-apply-button">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Explore Mentors
                    </a>

                @endif

            </aside>


            {{-- QUICK LINKS --}}
            <div class="ms-quick">

                {{-- stays on this page and jumps to "My Mentorship" --}}
                <a href="#my-mentorship" class="ms-quick-link">
                    <span class="ms-quick-icon blue"><i class="fa-solid fa-table-cells-large"></i></span>
                    <span>
                        <span class="ms-quick-title">My Mentorship</span>
                        <span class="ms-quick-text">Mentor and sessions</span>
                    </span>
                </a>

                <a href="{{ route('student.mentors.index') }}" class="ms-quick-link">
                    <span class="ms-quick-icon green"><i class="fa-solid fa-user-plus"></i></span>
                    <span>
                        <span class="ms-quick-title">Find Mentors</span>
                        <span class="ms-quick-text">Browse all mentors</span>
                    </span>
                </a>

                <a href="#request-history" class="ms-quick-link">
                    <span class="ms-quick-icon purple"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    <span>
                        <span class="ms-quick-title">Request History</span>
                        <span class="ms-quick-text">All your requests</span>
                    </span>
                </a>

            </div>


            {{-- TIPS --}}
            <div class="ms-tips">

                <div class="ms-tips-header">
                    <span class="ms-tips-icon"><i class="fa-solid fa-lightbulb"></i></span>
                    <h4 class="ms-tips-title">Quick Tips</h4>
                </div>

                <ul class="ms-tips-list">
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Share a clear <strong>career goal</strong> in your request.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span><strong>Confirm attendance</strong> before every session.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Come prepared with <strong>questions</strong> for your mentor.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Join sessions <strong>on time</strong> and test your audio and camera first.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Take <strong>notes</strong> during the session and review them afterwards.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Finish the <strong>tasks</strong> your mentor gives you before the next session.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Be <strong>open to feedback</strong> and ask for examples when unsure.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Reply quickly to a <strong>suggested time</strong> so your session isn't delayed.</span>
                    </li>
                </ul>

            </div>

        </div>


        {{-- ================= MAIN ================= --}}
        <main class="ms-main" id="my-mentorship">

            {{-- ---------- HEADER ---------- --}}
            <div class="ms-section-header">

                <div>
                    <h2 class="ms-section-title">My Mentorship</h2>
                    <div class="ms-section-subtitle">
                        Track your mentor, sessions and mentorship requests
                    </div>
                </div>

            </div>


            @if($activeMentorship)

                {{-- ---------- ACTIVE MENTOR ---------- --}}
                <div class="ms-section">

                    <div class="ms-mentor-card">

                        <div class="ms-mentor-left">

                            <div class="ms-avatar">
                                {{ strtoupper(substr($activeMentorship->mentor->name, 0, 1)) }}
                            </div>

                            <div class="ms-mentor-info">
                                <strong>{{ $activeMentorship->mentor->name }}</strong>
                                <span>
                                    {{ $activeMentorship->mentor->mentorRegistration->designation
                                        ?? 'Professional Mentor' }}
                                </span>
                            </div>

                        </div>

                        <div class="ms-mentor-right">

                            <span class="ms-badge active">
                                <span class="ms-online-dot"></span>
                                Mentorship Active
                            </span>

                            <a href="{{ route('student.mentors.show', $activeMentorship->mentor) }}"
                               class="ms-btn">
                                <i class="fa-solid fa-user"></i>
                                View Profile
                            </a>

                        </div>

                    </div>

                </div>


                {{-- ---------- UPCOMING SESSION ---------- --}}
                <div class="ms-section">

                    <div class="ms-section-header">

                        <div>
                            <h2 class="ms-section-title">Upcoming Session</h2>
                            <div class="ms-section-subtitle">Your next mentorship session</div>
                        </div>

                        <a href="{{ route('student.sessions.upcoming') }}" class="ms-link">
                            View All
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                    </div>


                    @if($upcomingSession)

                        <div class="ms-session-card">

                            <div class="ms-session-top">

                                <span class="ms-badge scheduled">
                                    <span class="ms-online-dot"></span>
                                    {{ ucfirst($upcomingSession->status) }}
                                </span>

                                <span class="ms-session-next">Next Session</span>

                            </div>


                            <div class="ms-session-topic">
                                {{ $upcomingSession->topic }}
                            </div>


                            <div class="ms-session-meta">

                                <div class="ms-session-meta-item">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $upcomingSession->session_date->format('d M Y') }}
                                </div>

                                <div class="ms-session-meta-item">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($upcomingSession->start_time)->format('h:i A') }}
                                </div>

                                <div class="ms-session-meta-item">
                                    <i class="fa-solid fa-video"></i>
                                    {{ ucfirst($upcomingSession->meeting_type) }}
                                </div>

                            </div>


                            <div class="ms-session-actions">

                                @if($upcomingSession->status === 'scheduled')

                                    <form method="POST"
                                          action="{{ route('student.sessions.confirm', $upcomingSession) }}">

                                        @csrf

                                        <button type="submit" class="ms-btn">
                                            <i class="fa-solid fa-check"></i>
                                            Confirm Attendance
                                        </button>

                                    </form>

                                @endif


                                @if($upcomingSession->meeting_link)

                                    <a href="{{ $upcomingSession->meeting_link }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="ms-btn secondary">
                                        <i class="fa-solid fa-video"></i>
                                        Join Session
                                    </a>

                                @endif

                            </div>

                        </div>

                    @else

                        <div class="ms-empty">

                            <div class="ms-empty-icon">
                                <i class="fa-regular fa-calendar-xmark"></i>
                            </div>

                            <h5>No Upcoming Sessions</h5>

                            <p>Your scheduled mentorship sessions will appear here.</p>

                        </div>

                    @endif

                </div>


                {{-- ---------- SESSION HISTORY ---------- --}}
                @if($sessionHistory && $sessionHistory->total() > 0)

                    <div class="ms-section" id="session-history">

                        <div class="ms-section-header">

                            <div>
                                <h2 class="ms-section-title">Session History</h2>
                                <div class="ms-section-subtitle">Your previous mentorship sessions</div>
                            </div>

                        </div>


                        <div class="ms-table-card">

                            <div class="ms-table-header">

                                <div class="ms-table-title">
                                    <i class="fa-solid fa-list-check"></i>
                                    Previous Sessions
                                </div>

                                <span class="ms-table-count">
                                    Showing {{ $sessionHistory->firstItem() }}–{{ $sessionHistory->lastItem() }}
                                    of {{ $sessionHistory->total() }} {{ Str::plural('Session', $sessionHistory->total()) }}
                                </span>

                            </div>


                            <div class="ms-table-wrap">

                                <table class="ms-table">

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

                                                <td>
                                                    <span class="ms-topic-cell">{{ $s->topic }}</span>
                                                </td>

                                                <td>
                                                    <span class="ms-date-cell">
                                                        <i class="fa-regular fa-calendar" style="margin-right:5px;"></i>
                                                        {{ $s->session_date->format('d M Y') }}
                                                    </span>
                                                </td>

                                                <td>

                                                    @if($s->status === 'completed')

                                                        <span class="ms-badge completed">
                                                            <i class="fa-solid fa-check"></i>
                                                            Completed
                                                        </span>

                                                    @elseif(in_array($s->status, ['scheduled', 'confirmed']))

                                                        <span class="ms-badge scheduled">
                                                            <i class="fa-regular fa-calendar"></i>
                                                            Upcoming
                                                        </span>

                                                    @else

                                                        <span class="ms-badge rejected">
                                                            {{ ucfirst($s->status) }}
                                                        </span>

                                                    @endif

                                                </td>

                                                <td>
                                                    <a href="{{ route('student.sessions.show', $s) }}" class="ms-link">
                                                        View
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </a>
                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            @if($sessionHistory->hasPages())
                                <div class="ms-pagination">
                                    {{ $sessionHistory->onEachSide(1)->links() }}
                                </div>
                            @endif

                        </div>

                    </div>

                @endif

            @else

                {{-- ---------- NO ACTIVE MENTOR ---------- --}}
                <div class="ms-section">

                    <div class="ms-empty">

                        <div class="ms-empty-icon">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>

                        <h5>Start Your Mentorship Journey</h5>

                        <p>
                            You don't have an active mentor yet. Explore experienced
                            professionals and find someone who can guide you toward
                            your career goals.
                        </p>

                        <a href="{{ route('student.mentors.index') }}" class="ms-btn">
                            <i class="fa-solid fa-user-plus"></i>
                            Find a Mentor
                        </a>

                    </div>

                </div>

            @endif

        </main>

    </div>


    {{-- =====================================================
         REQUEST HISTORY (FULL WIDTH)
    ====================================================== --}}
    {{-- ---------- REQUEST HISTORY ---------- --}}
    <div class="ms-section ms-full" id="request-history">

        <div class="ms-section-header">

            <div>
                <h2 class="ms-section-title">Request History</h2>
                <div class="ms-section-subtitle">
                    Track the status of your mentorship requests
                </div>
            </div>

            <span class="ms-showing">
                @if($requests->total() > 0)
                    Showing {{ $requests->firstItem() }}–{{ $requests->lastItem() }}
                    of {{ $requests->total() }} {{ Str::plural('request', $requests->total()) }}
                @endif
            </span>

        </div>


        <div class="ms-table-card">

            @if($requests->count())

                <div class="ms-table-wrap">

                    <table class="ms-table" style="min-width:760px;">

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

                                <tr>

                                    {{-- MENTOR --}}
                                    <td>
                                        <div class="ms-person-cell">

                                            <div class="ms-person-avatar">
                                                {{ strtoupper(substr($r->mentor->name, 0, 1)) }}
                                            </div>

                                            <div class="ms-person-name">
                                                {{ $r->mentor->name }}
                                            </div>

                                        </div>
                                    </td>


                                    {{-- CAREER GOAL --}}
                                    <td>
                                        <div class="ms-career-goal">
                                            {{ $r->career_goal }}
                                        </div>
                                    </td>


                                    {{-- STATUS --}}
                                    <td>

                                        @switch($r->status)

                                            @case('pending')
                                                <span class="ms-badge pending">
                                                    <i class="fa-solid fa-hourglass-half"></i>
                                                    Pending
                                                </span>
                                                @break

                                            @case('accepted')
                                                <span class="ms-badge accepted">
                                                    <i class="fa-solid fa-check"></i>
                                                    Accepted
                                                </span>
                                                @break

                                            @case('rejected')
                                                <span class="ms-badge rejected">
                                                    <i class="fa-solid fa-xmark"></i>
                                                    Rejected
                                                </span>
                                                @break

                                            @case('time_suggested')
                                                <span class="ms-badge time">
                                                    <i class="fa-regular fa-clock"></i>
                                                    New Time Suggested
                                                </span>
                                                @break

                                            @case('cancelled')
                                                <span class="ms-badge cancelled">
                                                    <i class="fa-solid fa-ban"></i>
                                                    Cancelled
                                                </span>
                                                @break

                                            @default
                                                <span class="ms-badge time">
                                                    {{ ucfirst($r->status) }}
                                                </span>

                                        @endswitch

                                    </td>


                                    {{-- DATE --}}
                                    <td>
                                        <span class="ms-date-cell">
                                            {{ $r->created_at->format('d M Y') }}
                                        </span>
                                    </td>


                                    {{-- ACTION --}}
                                    <td>

                                        @if($r->status === 'time_suggested')

                                            <div class="ms-suggestion-box">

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
                                                  action="{{ route('student.mentorship.accept-suggestion', $r) }}">

                                                @csrf

                                                <button type="submit" class="ms-btn small">
                                                    <i class="fa-solid fa-check"></i>
                                                    Accept Time
                                                </button>

                                            </form>


                                        @elseif($r->status === 'pending')

                                            <form method="POST"
                                                  action="{{ route('student.mentorship.cancel', $r) }}"
                                                  onsubmit="return confirm('Cancel this mentorship request?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="ms-btn danger">
                                                    <i class="fa-solid fa-xmark"></i>
                                                    Cancel
                                                </button>

                                            </form>


                                        @else

                                            <span class="ms-no-action">No action</span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                @if($requests->hasPages())
                    <div class="ms-pagination">
                        {{ $requests->onEachSide(1)->links() }}
                    </div>
                @endif

            @else

                <div class="ms-empty flat">

                    <div class="ms-empty-icon">
                        <i class="fa-solid fa-inbox"></i>
                    </div>

                    <h5>No Mentorship Requests Yet</h5>

                    <p>
                        Find a mentor and send your first request
                        to start your professional growth journey.
                    </p>

                    <a href="{{ route('student.mentors.index') }}" class="ms-btn">
                        <i class="fa-solid fa-user-plus"></i>
                        Explore Mentors
                    </a>

                </div>

            @endif

        </div>

    </div>


</div>

@endsection