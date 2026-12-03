@extends('layouts.app')

@section('content')

<style>
    :root {
        --mr-primary: #3376F2;
        --mr-primary-dark: #245FD0;
        --mr-purple: #7257E8;
        --mr-text: #17213A;
        --mr-border: #E8EDF5;
        --mr-bg: #F7F9FD;
        --mr-green: #22B573;
        --mr-orange: #F5A623;
        --mr-red: #EF5350;
        --mr-list-height: 470px; /* equal height for Active Mentees + Upcoming Sessions (fits 5 rows + pager) */
    }

    html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }

    /* Scoped so it never leaks into the rest of the app layout */
    .mentorship-page,
    .mentorship-page *,
    .mentorship-page *::before,
    .mentorship-page *::after { box-sizing: border-box; }

    .mentorship-page {
        width: 100%;
        min-height: 100vh;
        background: var(--mr-bg);
        color: var(--mr-text);
        font-family: inherit;
        padding: 24px 28px 50px;
        font-size: 15px;
    }

    .mentorship-container { width: 100%; max-width: 1450px; margin: 0 auto; }

    /* ---------- Alerts ---------- */
    .mr-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 13px 17px; border-radius: 10px; margin-bottom: 16px;
        font-size: 14px; font-weight: 600;
    }
    .mr-alert.success { color: #16764C; background: #EAF9F1; border: 1px solid #CBEEDC; }
    .mr-alert.error   { color: #B4233E; background: #FFF0F2; border: 1px solid #FFD4DB; }

    /* ---------- Hero ---------- */
    .mr-hero {
        position: relative; overflow: hidden;
        display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, .7fr);
        gap: 36px; align-items: center;
        padding: 44px 46px; margin-bottom: 20px;
        border-radius: 22px; border: 1px solid #DCE6F7; background: #fff;
        box-shadow: 0 8px 26px rgba(51, 118, 242, .08);
    }
    .mr-hero::after {
        content: ""; position: absolute; width: 400px; height: 400px;
        right: -120px; top: -170px; border-radius: 50%;
        background: rgba(143, 180, 255, .3); pointer-events: none;
    }
    .mr-hero-content, .mr-hero-panel { position: relative; z-index: 2; min-width: 0; }

    .mr-hero-eyebrow {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 6px 13px; margin-bottom: 14px; border-radius: 999px;
        background: #fff; border: 1px solid #D6E3FB; color: var(--mr-primary);
        font-size: 12px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
    }
    .mr-hero-title { margin: 0; font-size: 44px; line-height: 1.12; font-weight: 800; letter-spacing: -1px; color: #17213A; }
    .mr-hero-title .blue {
        background: linear-gradient(90deg, #3376F2, #7257E8);
        -webkit-background-clip: text; background-clip: text;
        -webkit-text-fill-color: transparent; color: transparent;
    }
    .mr-hero-description { max-width: 560px; margin: 14px 0 22px; color: #6B7689; font-size: 15px; line-height: 1.7; }

    .mr-hero-stats { display: flex; flex-wrap: wrap; gap: 12px; }
    .mr-mini-stat {
        display: flex; align-items: center; gap: 11px; min-width: 150px;
        padding: 11px 15px; border-radius: 12px; background: #fff;
        border: 1px solid #E3EAF6; box-shadow: 0 5px 14px rgba(35, 61, 105, .05);
    }
    .mr-mini-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 9px; background: #EEF4FF; color: var(--mr-primary); font-size: 14px;
    }
    .mr-mini-stat.green  .mr-mini-icon { background: #EAF9F2; color: var(--mr-green); }
    .mr-mini-stat.purple .mr-mini-icon { background: #F2EDFF; color: var(--mr-purple); }
    .mr-mini-value { margin: 0; font-size: 21px; line-height: 1; font-weight: 800; color: #25304A; }
    .mr-mini-label { margin: 4px 0 0; font-size: 12px; color: #8993A4; }

    .mr-hero-panel {
        padding: 18px; border-radius: 16px; background: rgba(255,255,255,.85);
        border: 1px solid #DCE6F7; box-shadow: 0 10px 26px rgba(51, 118, 242, .12);
    }
    .mr-hero-panel-head {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 12px; font-size: 14px; font-weight: 700; color: #1F2937;
    }
    .mr-hero-panel-head i { color: var(--mr-orange); margin-right: 7px; }
    .mr-hero-panel-head small { font-size: 11px; font-weight: 600; color: #8993A4; }
    .mr-hero-top-item {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 12px; margin-top: 8px; border-radius: 11px;
        background: #F5F8FF; text-decoration: none;
        transition: background .15s ease, transform .15s ease;
    }
    .mr-hero-top-item:hover { background: #E8F0FF; transform: translateX(3px); }
    .mr-hero-rank {
        width: 28px; height: 28px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 8px; background: linear-gradient(145deg, #5C8DFF, #7A5CF0);
        color: #fff; font-size: 13px; font-weight: 800;
    }
    .mr-hero-top-text { min-width: 0; }
    .mr-hero-top-text p {
        margin: 0; font-size: 13px; font-weight: 700; color: #1F2937;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .mr-hero-top-text small { display: block; margin-top: 2px; font-size: 11.5px; color: #8993A4; }
    .mr-hero-panel-empty { margin: 0; padding: 10px 0; font-size: 12.5px; color: #8993A4; }

    /* ---------- Main layout ---------- */
    .mr-main-layout {
        display: grid; grid-template-columns: 220px minmax(0, 1fr) 240px;
        gap: 16px; align-items: stretch; /* Filters, Requests and How It Works share the same height */
    }
    .mr-panel {
        background: #fff; border: 1px solid var(--mr-border);
        border-radius: 13px; box-shadow: 0 4px 15px rgba(35, 61, 105, .035);
    }

    /* ---------- Filters ---------- */
    .mr-filter { padding: 18px; }
    .mr-filter-title { display: flex; align-items: center; gap: 8px; margin: 0 0 17px; font-size: 15px; font-weight: 800; color: #26314A; }
    .mr-filter-title i { color: var(--mr-primary); font-size: 14px; }
    .mr-filter-label { display: block; margin: 0 0 9px; color: #6F7A8D; font-size: 12px; font-weight: 700; }
    .mr-filter-group { margin-bottom: 18px; }
    .mr-check { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #697487; font-size: 13px; cursor: pointer; }
    .mr-check input { width: 14px; height: 14px; margin: 0; accent-color: var(--mr-primary); }
    .mr-select {
        width: 100%; height: 38px; padding: 0 10px; border: 1px solid #E2E7EF;
        border-radius: 7px; background: #fff; color: #687487; font-size: 13px; outline: none;
    }
    .mr-select:focus, .mr-search input:focus, .mr-sort:focus { border-color: var(--mr-primary); box-shadow: 0 0 0 3px rgba(51,118,242,.12); }
    .mr-filter-btn {
        width: 100%; min-height: 38px; border: 1px solid #D8E3F8; border-radius: 7px;
        background: #F5F8FF; color: var(--mr-primary); font-size: 13px; font-weight: 800; cursor: pointer;
    }
    .mr-filter-btn:hover { background: #EAF1FF; }

    /* ---------- Request list ---------- */
    .mr-requests-panel { overflow: hidden; display: flex; flex-direction: column; }
    .mr-requests-panel > .mr-request-header { flex-shrink: 0; }
    .mr-requests-panel > .mr-request-row { flex-shrink: 0; }
    /* Pager stays pinned to the bottom of the panel */
    .mr-requests-panel > .mr-pagination { margin-top: auto; flex-shrink: 0; }
    /* Empty / no-match messages fill the remaining height and stay centered */
    .mr-requests-panel > .mr-empty {
        flex: 1; display: flex; flex-direction: column;
        align-items: center; justify-content: center;
    }
    .mr-request-header {
        display: flex; align-items: center; justify-content: space-between;
        gap: 12px; padding: 16px 18px; border-bottom: 1px solid #EDF0F5;
    }
    .mr-request-heading h2 { margin: 0 0 4px; color: #202B43; font-size: 18px; font-weight: 800; }
    .mr-request-heading p  { margin: 0; color: #929BAB; font-size: 12px; }
    .mr-search-sort { display: flex; align-items: center; gap: 8px; }
    .mr-search { position: relative; }
    .mr-search input {
        width: 210px; height: 38px; padding: 0 34px 0 12px; border: 1px solid #E2E7EF;
        border-radius: 7px; outline: none; font-size: 13px; color: #526075;
    }
    .mr-search i { position: absolute; right: 11px; top: 12px; color: #A0A8B6; font-size: 13px; pointer-events: none; }
    .mr-sort { height: 38px; padding: 0 9px; border: 1px solid #E2E7EF; border-radius: 7px; color: #667286; background: #fff; font-size: 13px; outline: none; }

    .mr-request-row {
        display: grid; grid-template-columns: 210px minmax(200px, 1fr) 170px 110px;
        gap: 14px; align-items: center; min-height: 110px; padding: 15px 18px;
        border-bottom: 1px solid #EEF1F5; transition: background .15s ease;
    }
    .mr-request-row:hover { background: #FBFCFF; }
    .mr-request-row > * { min-width: 0; }

    .mr-student { display: flex; align-items: flex-start; gap: 10px; min-width: 0; }
    .mr-avatar {
        width: 46px; height: 46px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 50%; background: linear-gradient(145deg, #EEF4FF, #E5ECFF);
        color: var(--mr-primary); font-size: 14px; font-weight: 800; overflow: hidden;
    }
    .mr-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .mr-student-info { min-width: 0; }
    .mr-student-name { margin: 0 0 3px; color: #25304A; font-size: 14px; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .mr-student-role { margin: 0 0 5px; color: #7D8798; font-size: 12px; }
    .mr-student-location { color: #98A1AF; font-size: 12px; word-break: break-word; }
    .mr-student-location i { color: var(--mr-primary); margin-right: 4px; }

    .mr-goal { min-width: 0; }
    .mr-goal-text {
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        overflow: hidden; margin: 0 0 8px; color: #586376; font-size: 13px; line-height: 1.5;
    }
    .mr-tags { display: flex; flex-wrap: wrap; gap: 5px; }
    .mr-tag { display: inline-flex; align-items: center; padding: 4px 7px; border-radius: 4px; background: #F1F5FF; color: #6682BF; font-size: 11px; font-weight: 700; }
    .mr-tag.purple { background: #F3EFFF; color: #806AD1; }
    .mr-tag.green  { background: #EAF9F2; color: #39966D; }

    .mr-details { display: flex; flex-direction: column; gap: 8px; }
    .mr-detail { display: flex; align-items: center; gap: 6px; color: #788396; font-size: 12px; }
    .mr-detail i { width: 13px; color: #6B8FDE; text-align: center; }

    .mr-actions { display: flex; flex-direction: column; gap: 7px; }
    .mr-actions form { margin: 0; width: 100%; }
    .mr-action-btn {
        width: 100%; min-height: 34px; border-radius: 6px; font-size: 12px; font-weight: 800;
        cursor: pointer; text-align: center; text-decoration: none;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        transition: .15s ease; font-family: inherit;
    }
    .mr-action-btn.accept { border: 1px solid var(--mr-primary); background: var(--mr-primary); color: #fff; }
    .mr-action-btn.accept:hover { background: var(--mr-primary-dark); }
    .mr-action-btn.accept:disabled { opacity: .65; cursor: not-allowed; }
    .mr-action-btn.view { border: 1px solid #CBDCFF; background: #fff; color: var(--mr-primary); }
    .mr-action-btn.view:hover { background: #EEF4FF; }

    /* ---------- Empty ---------- */
    .mr-empty { padding: 55px 20px; text-align: center; }
    .mr-empty-icon {
        width: 54px; height: 54px; margin: 0 auto 12px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 13px; background: #F2F5F9; color: #9BA5B5; font-size: 20px;
    }
    .mr-empty h3 { margin: 0 0 6px; color: #394459; font-size: 16px; font-weight: 800; }
    .mr-empty p  { margin: 0; color: #929BAB; font-size: 13px; }

    /* ---------- Pagination ---------- */
    .mr-pagination { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 6px; padding: 14px; border-top: 1px solid #EDF0F5; }
    .mr-page-btn {
        min-width: 32px; height: 32px; padding: 0 8px;
        display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #E4E8F0; border-radius: 5px; background: #fff; color: #7D8797;
        font-size: 12px; font-weight: 700; cursor: pointer; font-family: inherit;
    }
    .mr-page-btn:hover:not(:disabled):not(.active) { background: #F5F8FF; border-color: #CBDCFF; }
    .mr-page-btn.active { border-color: var(--mr-primary); background: var(--mr-primary); color: #fff; cursor: default; }
    .mr-page-btn:disabled,
    .mr-page-btn.disabled { opacity: .45; cursor: not-allowed; }
    a.mr-page-btn { text-decoration: none; }

    /* Compact blue square pagination (used by all four sections) */
    .mr-pagination { gap: 5px; padding: 10px; }
    .mr-page-btn {
        min-width: 28px; height: 28px; padding: 0 6px;
        border: 1px solid #CBDCFF; border-radius: 4px;
        background: #EEF4FF; color: var(--mr-primary); font-size: 11px; font-weight: 800;
    }
    .mr-page-btn i { font-size: 10px; }
    .mr-page-btn:hover:not(:disabled):not(.disabled):not(.active) { background: #DCE8FF; border-color: var(--mr-primary); }
    .mr-page-btn.active { background: var(--mr-primary); border-color: var(--mr-primary); color: #fff; }
    .mr-page-dots { height: 28px; }
    .mr-page-dots { display: inline-flex; align-items: center; height: 32px; padding: 0 2px; color: #98A1AF; font-size: 12px; font-weight: 700; }

    /* Pager inside Active Mentees / Upcoming Sessions boxes stays pinned at the bottom */
    .mr-list-box > .mr-pagination { flex-shrink: 0; margin-top: auto; }
    .mr-secondary .mr-pagination { margin-top: 14px; border: 1px solid var(--mr-border); border-radius: 11px; background: #fff; }

    /* Section anchors (used by pagination links so the page jumps back to the right section) */
    .mr-section-title h2[id] { scroll-margin-top: 90px; }
    .mr-request-heading h2[id] { scroll-margin-top: 90px; }

    /* ---------- How it works ---------- */
    .mr-how-panel { padding: 18px; }
    .mr-how-title { margin: 0 0 16px; color: #26314A; font-size: 15px; font-weight: 800; }
    .mr-how-item { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 18px; }
    .mr-how-item:last-child { margin-bottom: 0; }
    .mr-how-icon {
        width: 34px; height: 34px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 8px; background: #EEF4FF; color: var(--mr-primary); font-size: 13px;
    }
    .mr-how-item.purple .mr-how-icon { background: #F3EFFF; color: var(--mr-purple); }
    .mr-how-item.green  .mr-how-icon { background: #EAF9F2; color: var(--mr-green); }
    .mr-how-item.orange .mr-how-icon { background: #FFF6E7; color: var(--mr-orange); }
    .mr-how-item.red    .mr-how-icon { background: #FFF0F2; color: var(--mr-red); }
    .mr-how-content h4 { margin: 0 0 4px; color: #394459; font-size: 13px; font-weight: 800; }
    .mr-how-content p  { margin: 0; color: #929BAB; font-size: 12px; line-height: 1.5; }

    /* ---------- Secondary sections ---------- */
    .mr-secondary { margin-top: 24px; }

    /* Active Mentees + Upcoming Sessions: both columns stretch to the same height */
    .mr-secondary-row {
        display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
        align-items: stretch; margin-top: 24px;
    }
    .mr-secondary-col { min-width: 0; display: flex; flex-direction: column; }

    .mr-section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .mr-section-title { display: flex; align-items: center; gap: 9px; min-width: 0; }
    .mr-section-icon {
        width: 36px; height: 36px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 8px; background: #EEF4FF; color: var(--mr-primary); font-size: 14px;
    }
    .mr-section-title h2 { margin: 0; color: #25304A; font-size: 18px; font-weight: 800; }
    .mr-section-count {
        min-width: 27px; height: 26px; padding: 0 9px; flex-shrink: 0;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 20px; background: #EEF4FF; color: var(--mr-primary); font-size: 12px; font-weight: 800;
    }

    /* Shared fixed-height list box (same for mentees and sessions) */
    .mr-list-box {
        display: flex; flex-direction: column;
        height: var(--mr-list-height);
        overflow: hidden;
    }
    .mr-list-scroll { flex: 1; min-height: 0; overflow-y: auto; }
    .mr-list-box > .mr-empty {
        flex: 1; display: flex; flex-direction: column;
        align-items: center; justify-content: center; padding: 20px;
    }

    /* ---------- Active Mentees (table style) ---------- */
    .mr-mentee-head,
    .mr-mentee-row {
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) 84px 76px 78px 112px;
        gap: 12px; align-items: center; padding: 0 18px;
    }
    .mr-mentee-head {
        min-height: 40px; background: #F8FAFD; border-bottom: 1px solid #EDF0F5;
        color: #98A1AF; font-size: 11px; font-weight: 800;
        text-transform: uppercase; letter-spacing: .04em;
    }
    .mr-mentee-head .center, .mr-mentee-row .center { text-align: center; justify-self: center; }
    .mr-mentee-row { min-height: 68px; padding-top: 10px; padding-bottom: 10px; border-bottom: 1px solid #EDF0F5; transition: background .15s ease; }
    .mr-mentee-row:last-child { border-bottom: none; }
    .mr-mentee-row:hover { background: #FBFCFF; }
    .mr-mentee-row > * { min-width: 0; }

    .mr-mentee-cell { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .mr-mentee-avatar {
        width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        border-radius: 50%; background: linear-gradient(145deg,#EEF4FF,#F2EDFF);
        color: var(--mr-primary); font-size: 13px; font-weight: 800;
    }
    .mr-mentee-name { margin: 0; color: #303A50; font-size: 14px; font-weight: 800; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .mr-mentee-role { margin: 2px 0 0; color: #929BAB; font-size: 12px; }
    .mr-mentee-cell > div:last-child { min-width: 0; }

    .mr-active { display: inline-block; padding: 5px 9px; border-radius: 20px; background: #EAF9F2; color: #299568; font-size: 11px; font-weight: 800; }
    .mr-cell-value { color: #465167; font-size: 13px; font-weight: 700; white-space: nowrap; }
    .mr-cell-value i { color: var(--mr-orange); margin-right: 3px; }
    .mr-cell-label { display: none; }

    .mr-view-mentee {
        width: 100%; min-height: 34px; padding: 0 10px;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        border-radius: 7px; background: #EEF4FF; color: var(--mr-primary);
        text-decoration: none; font-size: 12px; font-weight: 800; white-space: nowrap;
    }
    .mr-view-mentee:hover { background: #E2ECFF; }

    /* ---------- Upcoming Sessions ---------- */
    .mr-session-row { display: grid; grid-template-columns: 66px minmax(0, 1fr) auto; gap: 14px; align-items: center; min-height: 68px; padding: 10px 18px; border-bottom: 1px solid #EDF0F5; }
    .mr-session-row:last-child { border-bottom: none; }
    .mr-date-box {
        width: 54px; height: 52px; display: flex; flex-direction: column;
        align-items: center; justify-content: center; border-radius: 9px; background: #EEF4FF; color: var(--mr-primary);
    }
    .mr-date-month { font-size: 11px; font-weight: 800; text-transform: uppercase; }
    .mr-date-day { font-size: 20px; line-height: 1.2; font-weight: 800; }
    .mr-session-title { margin: 0 0 5px; color: #344057; font-size: 14px; font-weight: 800; }
    .mr-session-meta { display: flex; flex-wrap: wrap; gap: 11px; color: #8993A3; font-size: 12px; }
    .mr-session-action {
        min-height: 34px; padding: 0 13px; display: inline-flex; align-items: center; justify-content: center;
        border-radius: 6px; background: #EEF4FF; color: var(--mr-primary); text-decoration: none; font-size: 12px; font-weight: 800;
    }
    .mr-session-action:hover { background: #E2ECFF; }

    /* ---------- Completed ---------- */
    .mr-completed-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .mr-completed-card { padding: 15px; background: #fff; border: 1px solid var(--mr-border); border-radius: 11px; }
    .mr-completed-top { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .mr-completed-top > div:nth-child(2) { min-width: 0; flex: 1; }
    .mr-completed-avatar {
        width: 40px; height: 40px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; background: #EAF9F2; color: var(--mr-green); font-size: 12px; font-weight: 800;
    }
    .mr-completed-name { margin: 0 0 3px; color: #344057; font-size: 14px; font-weight: 800; overflow-wrap: anywhere; }
    .mr-completed-date { margin: 0; color: #929BAB; font-size: 12px; }
    .mr-completed-reason { display: flex; align-items: center; gap: 7px; margin-top: 12px; color: #788396; font-size: 12px; }
    .mr-completed-reason i { color: var(--mr-green); }
    .mr-completed-view {
        margin-top: 12px; min-height: 34px; padding: 0 10px; width: 100%;
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        border-radius: 7px; background: #EEF4FF; color: var(--mr-primary);
        text-decoration: none; font-size: 12px; font-weight: 800;
    }
    .mr-completed-view:hover { background: #E2ECFF; }
    .mr-completed-status { margin-left: auto; flex-shrink: 0; padding: 5px 8px; border-radius: 20px; background: #EAF9F2; color: var(--mr-green); font-size: 11px; font-weight: 800; }

    /* =========================================================
       RESPONSIVE
    ========================================================= */
    @media (max-width: 1200px) {
        .mr-main-layout { grid-template-columns: 200px minmax(0, 1fr); }
        .mr-how-panel-wrap { grid-column: 1 / -1; }
        .mr-request-row { grid-template-columns: 180px minmax(170px, 1fr) 140px 95px; }
        .mr-hero { padding: 36px 34px; gap: 26px; }
        .mr-hero-title { font-size: 36px; }

        .mr-mentee-head, .mr-mentee-row { grid-template-columns: minmax(0, 1.5fr) 78px 64px 68px 100px; gap: 8px; padding-left: 14px; padding-right: 14px; }
    }

    @media (max-width: 900px) {
        .mentorship-page { padding: 18px; }
        .mr-hero { grid-template-columns: 1fr; padding: 30px 26px; }
        .mr-hero-description { max-width: 100%; }
        .mr-main-layout { grid-template-columns: 1fr; }
        .mr-filter { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px 16px; align-items: end; }
        .mr-filter-title { grid-column: 1 / -1; margin-bottom: 0; }
        .mr-filter-group { margin: 0; }
        .mr-filter-btn { grid-column: 1 / -1; }
        .mr-request-row { grid-template-columns: 170px minmax(0, 1fr) 120px; }
        .mr-details { display: none; }
        .mr-completed-grid { grid-template-columns: repeat(2, 1fr); }
        .mr-secondary-row { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        :root { --mr-list-height: 380px; }

        .mentorship-page { padding: 14px 10px 32px; overflow-x: hidden; }
        .mr-alert { padding: 11px 12px; font-size: 13px; }

        .mr-hero { gap: 18px; padding: 22px 18px; margin-bottom: 14px; border-radius: 16px; }
        .mr-hero::after { width: 230px; height: 230px; right: -100px; top: -105px; }
        .mr-hero-eyebrow { margin-bottom: 10px; padding: 5px 10px; font-size: 10px; }
        .mr-hero-title { font-size: clamp(24px, 7vw, 32px); line-height: 1.18; letter-spacing: -.4px; }
        .mr-hero-description { margin: 11px 0 16px; font-size: 13px; line-height: 1.6; }
        .mr-hero-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 7px; }
        .mr-mini-stat { min-width: 0; padding: 9px 8px; gap: 7px; border-radius: 10px; }
        .mr-mini-icon { width: 30px; height: 30px; border-radius: 8px; font-size: 12px; }
        .mr-mini-value { font-size: 17px; }
        .mr-mini-label { margin-top: 3px; font-size: 10px; line-height: 1.25; }
        .mr-hero-panel { padding: 13px; border-radius: 12px; }
        .mr-hero-top-item { padding: 9px; gap: 9px; }

        .mr-main-layout { gap: 12px; }
        .mr-filter { display: block; padding: 14px; }
        .mr-filter-title { margin-bottom: 13px; }
        .mr-filter-group { margin-bottom: 13px; }
        .mr-check { min-height: 34px; margin-bottom: 5px; }
        .mr-select, .mr-filter-btn { min-height: 42px; height: 42px; }

        .mr-request-header { flex-direction: column; align-items: stretch; padding: 14px; }
        .mr-request-heading h2 { font-size: 16px; }
        .mr-request-heading p { font-size: 11px; line-height: 1.45; }
        .mr-search-sort { display: grid; grid-template-columns: minmax(0, 1fr) minmax(105px, auto); gap: 7px; }
        .mr-search, .mr-search input, .mr-sort { width: 100%; min-width: 0; }

        /* 16px prevents iOS Safari from zooming on focus */
        .mr-search input, .mr-sort, .mr-select { font-size: 16px; }
        .mr-search input { height: 42px; padding-right: 38px; -webkit-appearance: none; appearance: none; }
        .mr-search i { top: 14px; right: 12px; }
        .mr-sort { height: 42px; padding: 0 8px; }

        .mr-request-row { display: block; padding: 15px; min-height: 0; }
        .mr-student { margin-bottom: 12px; }
        .mr-student-info { flex: 1; }
        .mr-student-name { white-space: normal; }
        .mr-goal { margin-bottom: 12px; }
        .mr-goal-text { -webkit-line-clamp: 4; }
        .mr-details { display: grid; grid-template-columns: 1fr; gap: 6px; margin-bottom: 12px; }
        .mr-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; }
        .mr-action-btn { min-height: 40px; }

        .mr-page-btn { min-width: 30px; height: 30px; }

        .mr-secondary-row { gap: 16px; margin-top: 16px; }
        .mr-secondary { margin-top: 16px; }
        .mr-section-header { margin-bottom: 9px; }
        .mr-section-title { gap: 7px; }
        .mr-section-icon { width: 32px; height: 32px; }
        .mr-section-title h2 { font-size: 16px; }
        .mr-section-count { min-width: 24px; height: 23px; padding: 0 7px; }
        .mr-completed-grid { grid-template-columns: 1fr; gap: 10px; }
        .mr-completed-card { padding: 14px; }

        /* Mentee table collapses into stacked rows on phones */
        .mr-mentee-head { display: none; }
        .mr-mentee-row {
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px 8px; padding: 13px 14px;
        }
        .mr-mentee-row .mr-mentee-cell { grid-column: 1 / -1; }
        .mr-mentee-row .center { text-align: left; justify-self: start; }
        .mr-cell-label {
            display: block; margin: 0 0 3px; color: #98A1AF;
            font-size: 10px; font-weight: 700; text-transform: uppercase;
        }
        .mr-mentee-row .mr-view-mentee { grid-column: 1 / -1; min-height: 40px; }

        .mr-session-row { grid-template-columns: 54px minmax(0, 1fr); gap: 10px; padding: 13px 14px; }
        .mr-date-box { width: 50px; height: 54px; }
        .mr-session-title { font-size: 13px; line-height: 1.4; }
        .mr-session-meta { flex-direction: column; align-items: flex-start; gap: 5px; font-size: 11px; }
        .mr-session-action { grid-column: 2; width: 100%; min-height: 40px; }

        .mr-empty { padding: 38px 15px; }
        .mr-how-panel { padding: 14px; }
        .mr-how-item { margin-bottom: 14px; }
    }

    @media (max-width: 520px) {
        .mentorship-page { padding: 10px 8px 28px; }
        .mr-hero { padding: 19px 15px; border-radius: 14px; }
        .mr-hero-title { font-size: 24px; }
        .mr-hero-description { font-size: 12.5px; }
        .mr-hero-stats { grid-template-columns: 1fr; }
        .mr-mini-stat { width: 100%; min-height: 48px; }
        .mr-hero-panel { display: none; }
        .mr-search-sort { grid-template-columns: 1fr; }
        .mr-actions { grid-template-columns: 1fr; }
        .mr-section-title h2 { font-size: 15px; }
    }
</style>


<div class="mentorship-page">
    <div class="mentorship-container">

        {{-- ALERTS --}}
        @if(session('success'))
            <div class="mr-alert success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mr-alert error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mr-alert error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif


        @php
            $upcomingSessions = $upcomingSessions ?? collect();

            $activeCount    = $stats['active_count'] ?? 0;
            $pendingCount   = $stats['pending_count'] ?? $pendingRequests->count();
            $completedCount = $stats['completed_count'] ?? 0;
        @endphp


        {{-- HERO --}}
        <section class="mr-hero">

            <div class="mr-hero-content">

                <span class="mr-hero-eyebrow">
                    <i class="fas fa-handshake"></i>
                    Mentor Hub
                </span>

                <h1 class="mr-hero-title">
                    Mentorship Requests <span class="blue">Waiting for Your Guidance</span>
                </h1>

                <p class="mr-hero-description">
                    Review and respond to mentorship requests from students and
                    professionals eager to learn from your expertise.
                </p>

                <div class="mr-hero-stats">

                    <div class="mr-mini-stat">
                        <div class="mr-mini-icon"><i class="fas fa-user-clock"></i></div>
                        <div>
                            <p class="mr-mini-value">{{ $pendingCount }}</p>
                            <p class="mr-mini-label">Pending Requests</p>
                        </div>
                    </div>

                    <div class="mr-mini-stat green">
                        <div class="mr-mini-icon"><i class="fas fa-users"></i></div>
                        <div>
                            <p class="mr-mini-value">{{ $activeCount }}</p>
                            <p class="mr-mini-label">Active Mentees</p>
                        </div>
                    </div>

                    <div class="mr-mini-stat purple">
                        <div class="mr-mini-icon"><i class="fas fa-star"></i></div>
                        <div>
                            <p class="mr-mini-value">{{ $completedCount }}</p>
                            <p class="mr-mini-label">Completed</p>
                        </div>
                    </div>

                </div>
            </div>

            <aside class="mr-hero-panel">

                <div class="mr-hero-panel-head">
                    <span><i class="fas fa-user-clock"></i> Latest Requests</span>
                    <small>Pending</small>
                </div>

                @forelse ($latestRequests as $heroIndex => $heroRequest)

                    <a href="{{ route('mentor.mentees.show', $heroRequest) }}" class="mr-hero-top-item">
                        <span class="mr-hero-rank">{{ $heroIndex + 1 }}</span>
                        <div class="mr-hero-top-text">
                            <p>{{ $heroRequest->student->name ?? 'Student' }}</p>
                            <small>{{ $heroRequest->request_type ?? 'Career Guidance' }}</small>
                        </div>
                    </a>

                @empty

                    <p class="mr-hero-panel-empty">No pending requests right now.</p>

                @endforelse

            </aside>

        </section>


        {{-- MAIN CONTENT --}}
        <div class="mr-main-layout">

            {{-- FILTERS --}}
            <aside class="mr-panel mr-filter">

                <h3 class="mr-filter-title">
                    <i class="fas fa-filter"></i>
                    Filter Requests
                </h3>

                <div class="mr-filter-group">
                    <label class="mr-filter-label" for="filter-type">Request Type</label>
                    <select class="mr-select" id="filter-type" name="type" form="mr-filter-form" onchange="this.form.submit()">
                        <option value="" {{ (string) request('type') === '' ? 'selected' : '' }}>All Types</option>
                        <option value="Career Guidance" {{ (string) request('type') === 'Career Guidance' ? 'selected' : '' }}>Career Guidance</option>
                        <option value="Technical" {{ (string) request('type') === 'Technical' ? 'selected' : '' }}>Technical</option>
                        <option value="Interview Preparation" {{ (string) request('type') === 'Interview Preparation' ? 'selected' : '' }}>Interview Preparation</option>
                        <option value="Resume Review" {{ (string) request('type') === 'Resume Review' ? 'selected' : '' }}>Resume Review</option>
                    </select>
                </div>

                <div class="mr-filter-group">
                    <label class="mr-filter-label" for="filter-level">Experience Level</label>
                    <select class="mr-select" id="filter-level" name="level" form="mr-filter-form" onchange="this.form.submit()">
                        <option value="" {{ (string) request('level') === '' ? 'selected' : '' }}>All Levels</option>
                        <option value="Student" {{ (string) request('level') === 'Student' ? 'selected' : '' }}>Student</option>
                        <option value="Fresher" {{ (string) request('level') === 'Fresher' ? 'selected' : '' }}>Fresher</option>
                        <option value="Junior" {{ (string) request('level') === 'Junior' ? 'selected' : '' }}>Junior</option>
                        <option value="Experienced" {{ (string) request('level') === 'Experienced' ? 'selected' : '' }}>Experienced</option>
                    </select>
                </div>

                <div class="mr-filter-group">
                    <label class="mr-filter-label" for="filter-availability">Availability</label>
                    <select class="mr-select" id="filter-availability" name="availability" form="mr-filter-form" onchange="this.form.submit()">
                        <option value="" {{ (string) request('availability') === '' ? 'selected' : '' }}>All Availability</option>
                        <option value="Available Now" {{ (string) request('availability') === 'Available Now' ? 'selected' : '' }}>Available Now</option>
                        <option value="This Week" {{ (string) request('availability') === 'This Week' ? 'selected' : '' }}>This Week</option>
                        <option value="Weekend" {{ (string) request('availability') === 'Weekend' ? 'selected' : '' }}>Weekend</option>
                    </select>
                </div>

                <a href="{{ route('mentor.mentees.index') }}#all-requests" class="mr-filter-btn" id="clear-filters-btn" style="display:flex;align-items:center;justify-content:center;gap:6px;text-decoration:none;">
                    <i class="fas fa-sync-alt"></i>
                    Clear Filters
                </a>

            </aside>


            {{-- REQUEST LIST --}}
            <main class="mr-panel mr-requests-panel">

                <form id="mr-filter-form" method="GET" action="{{ route('mentor.mentees.index') }}#all-requests" style="display:none;">
                    <button type="submit" hidden>Search</button>
                </form>

                <div class="mr-request-header">

                    <div class="mr-request-heading">
                        <h2 id="all-requests">All Mentorship Requests</h2>
                        <p>Review and respond to students looking for your guidance.</p>
                    </div>

                    <div class="mr-search-sort">
                        <div class="mr-search">
                            <input
                                type="text"
                                id="filter-search"
                                name="q"
                                form="mr-filter-form"
                                value="{{ request('q') }}"
                                placeholder="Search by name, skills or topic..."
                                autocomplete="off"
                            >
                            <i class="fas fa-search"></i>
                        </div>

                        <select class="mr-sort" id="filter-sort" name="sort" form="mr-filter-form" onchange="this.form.submit()" aria-label="Sort requests">
                            <option value="recent" {{ request('sort', 'recent') === 'recent' ? 'selected' : '' }}>Sort: Recent</option>
                            <option value="oldest" {{ request('sort', 'recent') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="az" {{ request('sort', 'recent') === 'az' ? 'selected' : '' }}>Name A-Z</option>
                            <option value="za" {{ request('sort', 'recent') === 'za' ? 'selected' : '' }}>Name Z-A</option>
                        </select>
                    </div>

                </div>


                @if($pendingRequests->count() > 0)

                    @foreach($pendingRequests as $requestItem)

                        @php
                            $student      = $requestItem->student;
                            $studentName  = $student->name ?? 'Student';
                            $studentEmail = $student->email ?? '';

                            $studentInitials = collect(preg_split('/\s+/', trim($studentName)))
                                ->filter()
                                ->take(2)
                                ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                ->implode('');

                            $careerGoal      = $requestItem->career_goal ?? 'Mentorship support requested.';
                            $requestType     = $requestItem->request_type ?? 'Career Guidance';
                            $experienceLevel = $requestItem->experience_level ?? 'Student';
                            $availability    = $requestItem->availability ?? $requestItem->preferred_availability ?? '';
                            $location        = $student->city ?? $student->location ?? '';
                            $createdAt       = $requestItem->created_at ?? null;
                        @endphp

                        <div
                            class="mr-request-row"
                            data-status="pending"
                            data-type="{{ $requestType }}"
                            data-level="{{ $experienceLevel }}"
                            data-availability="{{ $availability }}"
                            data-name="{{ strtolower($studentName) }}"
                            data-goal="{{ strtolower($careerGoal) }}"
                            data-created="{{ $createdAt ? \Carbon\Carbon::parse($createdAt)->timestamp : 0 }}"
                        >

                            {{-- STUDENT --}}
                            <div class="mr-student">

                                <div class="mr-avatar">
                                    @if(!empty($student->profile_image))
                                        <img src="{{ tln_media_url($student->profile_image) }}" alt="{{ $studentName }}" loading="lazy">
                                    @else
                                        {{ $studentInitials ?: 'S' }}
                                    @endif
                                </div>

                                <div class="mr-student-info">
                                    <h3 class="mr-student-name">{{ $studentName }}</h3>
                                    <p class="mr-student-role">{{ $requestType }}</p>

                                    @if($location)
                                        <div class="mr-student-location">
                                            <i class="fas fa-map-marker-alt"></i>{{ $location }}
                                        </div>
                                    @elseif($studentEmail)
                                        <div class="mr-student-location">
                                            <i class="fas fa-envelope"></i>{{ $studentEmail }}
                                        </div>
                                    @endif
                                </div>

                            </div>

                            {{-- GOAL --}}
                            <div class="mr-goal">
                                <p class="mr-goal-text">{{ $careerGoal }}</p>

                                <div class="mr-tags">
                                    <span class="mr-tag">{{ $requestType }}</span>
                                    <span class="mr-tag purple">{{ $experienceLevel }}</span>
                                    @if($studentEmail)
                                        <span class="mr-tag green">Profile Verified</span>
                                    @endif
                                </div>
                            </div>

                            {{-- DETAILS --}}
                            <div class="mr-details">
                                @if($createdAt)
                                    <div class="mr-detail">
                                        <i class="fas fa-calendar"></i>
                                        <span>Requested {{ \Carbon\Carbon::parse($createdAt)->format('M d, Y') }}</span>
                                    </div>
                                @endif

                                <div class="mr-detail">
                                    <i class="fas fa-clock"></i>
                                    <span>Pending Request</span>
                                </div>

                                <div class="mr-detail">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>{{ $experienceLevel }}</span>
                                </div>
                            </div>

                            {{-- ACTIONS --}}
                            <div class="mr-actions">

                                <form action="{{ route('mentor.requests.accept', $requestItem) }}" method="POST" class="js-accept-form">
                                    @csrf
                                    <button type="submit" class="mr-action-btn accept">Accept</button>
                                </form>

                                <a href="{{ route('mentor.mentees.show', $requestItem) }}" class="mr-action-btn view">
                                    View Profile
                                </a>

                            </div>

                        </div>

                    @endforeach


                    @if($pendingRequests->hasPages())
                        @php
                            $pg      = $pendingRequests;
                            $pgCur   = $pg->currentPage();
                            $pgLast  = $pg->lastPage();
                            $pgList  = collect([1, $pgLast])
                                ->merge(range(max(1, $pgCur - 1), min($pgLast, $pgCur + 1)))
                                ->unique()->sort()->values();
                            $pgPrev  = null;
                        @endphp
                        <nav class="mr-pagination" aria-label="Mentorship requests pagination">
                            @if($pg->onFirstPage())
                                <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-left"></i></span>
                            @else
                                <a href="{{ $pg->previousPageUrl() }}" class="mr-page-btn" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a>
                            @endif

                            @foreach($pgList as $pgNum)
                                @if($pgPrev !== null && $pgNum - $pgPrev > 1)
                                    <span class="mr-page-dots">…</span>
                                @endif
                                @if($pgNum === $pgCur)
                                    <span class="mr-page-btn active" aria-current="page">{{ $pgNum }}</span>
                                @else
                                    <a href="{{ $pg->url($pgNum) }}" class="mr-page-btn">{{ $pgNum }}</a>
                                @endif
                                @php $pgPrev = $pgNum; @endphp
                            @endforeach

                            @if($pg->hasMorePages())
                                <a href="{{ $pg->nextPageUrl() }}" class="mr-page-btn" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
                            @else
                                <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-right"></i></span>
                            @endif
                        </nav>
                    @endif

                @else

                    <div class="mr-empty">
                        <div class="mr-empty-icon"><i class="fas fa-user-check"></i></div>
                        @if(request()->hasAny(['type', 'level', 'availability', 'q']))
                            <h3>No Matching Requests</h3>
                            <p>Try adjusting or clearing your filters.</p>
                        @else
                            <h3>No Pending Requests</h3>
                            <p>New mentorship requests from students will appear here.</p>
                        @endif
                    </div>

                @endif

            </main>


            {{-- HOW IT WORKS --}}
            <aside class="mr-panel mr-how-panel-wrap">
                <div class="mr-how-panel">

                    <h3 class="mr-how-title">How It Works</h3>

                    <div class="mr-how-item">
                        <div class="mr-how-icon"><i class="fas fa-user-plus"></i></div>
                        <div class="mr-how-content">
                            <h4>Review Request</h4>
                            <p>Review the student's profile and mentorship goals.</p>
                        </div>
                    </div>

                    <div class="mr-how-item purple">
                        <div class="mr-how-icon"><i class="fas fa-eye"></i></div>
                        <div class="mr-how-content">
                            <h4>View Profile</h4>
                            <p>Learn about their experience and career interests.</p>
                        </div>
                    </div>

                    <div class="mr-how-item green">
                        <div class="mr-how-icon"><i class="fas fa-user-check"></i></div>
                        <div class="mr-how-content">
                            <h4>Accept Mentee</h4>
                            <p>Accept the request when you are ready to guide them.</p>
                        </div>
                    </div>

                    <div class="mr-how-item orange">
                        <div class="mr-how-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div class="mr-how-content">
                            <h4>Schedule Session</h4>
                            <p>Plan sessions and connect with your mentee.</p>
                        </div>
                    </div>

                    <div class="mr-how-item red">
                        <div class="mr-how-icon"><i class="fas fa-flag-checkered"></i></div>
                        <div class="mr-how-content">
                            <h4>Complete Mentorship</h4>
                            <p>Track progress and close the mentorship once goals are achieved.</p>
                        </div>
                    </div>

                </div>
            </aside>

        </div>{{-- /.mr-main-layout --}}


        {{-- ACTIVE MENTEES + UPCOMING SESSIONS (equal height) --}}
        <div class="mr-secondary-row">

            {{-- ACTIVE MENTEES --}}
            <section class="mr-secondary-col">

                <div class="mr-section-header">
                    <div class="mr-section-title">
                        <div class="mr-section-icon"><i class="fas fa-users"></i></div>
                        <h2 id="active-mentees">Active Mentees</h2>
                        @if($activeMentees->count() > 0)
                            <span class="mr-section-count">{{ $activeMentees->total() }}</span>
                        @endif
                    </div>
                </div>

                <div class="mr-panel mr-list-box">

                    @if($activeMentees->count() > 0)

                        <div class="mr-mentee-head">
                            <span>Mentee</span>
                            <span class="center">Status</span>
                            <span class="center">Rating</span>
                            <span class="center">Sessions</span>
                            <span class="center">Action</span>
                        </div>

                        <div class="mr-list-scroll">

                            @foreach($activeMentees as $mentorship)

                                @php
                                    $student     = $mentorship->student;
                                    $studentName = $student->name ?? 'Student';

                                    $initials = collect(preg_split('/\s+/', trim($studentName)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                        ->implode('');

                                    $rating = is_numeric($mentorship->avg_rating)
                                        ? number_format((float) $mentorship->avg_rating, 1)
                                        : '—';

                                    $sessionsTotal = $mentorship->sessions_count ?? $mentorship->sessions->count();
                                @endphp

                                <div class="mr-mentee-row">

                                    <div class="mr-mentee-cell">
                                        <div class="mr-mentee-avatar">{{ $initials ?: 'S' }}</div>
                                        <div>
                                            <h3 class="mr-mentee-name" title="{{ $studentName }}">{{ $studentName }}</h3>
                                            <p class="mr-mentee-role">Active Mentee</p>
                                        </div>
                                    </div>

                                    <div class="center">
                                        <span class="mr-cell-label">Status</span>
                                        <span class="mr-active">ACTIVE</span>
                                    </div>

                                    <div class="center">
                                        <span class="mr-cell-label">Rating</span>
                                        <span class="mr-cell-value">
                                            @if($rating !== '—')
                                                <i class="fas fa-star"></i>
                                            @endif
                                            {{ $rating }}
                                        </span>
                                    </div>

                                    <div class="center">
                                        <span class="mr-cell-label">Sessions</span>
                                        <span class="mr-cell-value">{{ $sessionsTotal }}</span>
                                    </div>

                                    <div class="center" style="width:100%;">
                                        <a href="{{ route('mentor.mentees.show', $mentorship) }}" class="mr-view-mentee">
                                            View Mentee
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        @if($activeMentees->hasPages())
                            @php
                                $pg      = $activeMentees;
                                $pgCur   = $pg->currentPage();
                                $pgLast  = $pg->lastPage();
                                $pgList  = collect([1, $pgLast])
                                    ->merge(range(max(1, $pgCur - 1), min($pgLast, $pgCur + 1)))
                                    ->unique()->sort()->values();
                                $pgPrev  = null;
                            @endphp
                            <nav class="mr-pagination" aria-label="Active mentees pagination">
                                @if($pg->onFirstPage())
                                    <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-left"></i></span>
                                @else
                                    <a href="{{ $pg->previousPageUrl() }}" class="mr-page-btn" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a>
                                @endif

                                @foreach($pgList as $pgNum)
                                    @if($pgPrev !== null && $pgNum - $pgPrev > 1)
                                        <span class="mr-page-dots">…</span>
                                    @endif
                                    @if($pgNum === $pgCur)
                                        <span class="mr-page-btn active" aria-current="page">{{ $pgNum }}</span>
                                    @else
                                        <a href="{{ $pg->url($pgNum) }}" class="mr-page-btn">{{ $pgNum }}</a>
                                    @endif
                                    @php $pgPrev = $pgNum; @endphp
                                @endforeach

                                @if($pg->hasMorePages())
                                    <a href="{{ $pg->nextPageUrl() }}" class="mr-page-btn" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
                                @else
                                    <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-right"></i></span>
                                @endif
                            </nav>
                        @endif

                    @else

                        <div class="mr-empty">
                            <div class="mr-empty-icon"><i class="fas fa-users"></i></div>
                            <h3>No Active Mentees Yet</h3>
                            <p>Once you accept a mentorship request, the student will appear here.</p>
                        </div>

                    @endif

                </div>

            </section>


            {{-- UPCOMING SESSIONS --}}
            <section class="mr-secondary-col">

                <div class="mr-section-header">
                    <div class="mr-section-title">
                        <div class="mr-section-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h2 id="upcoming-sessions">Upcoming Sessions</h2>
                        @if($upcomingSessions->count() > 0)
                            <span class="mr-section-count">{{ $upcomingSessions->total() }}</span>
                        @endif
                    </div>
                </div>

                <div class="mr-panel mr-list-box">

                    @if($upcomingSessions->count() > 0)

                        <div class="mr-list-scroll">

                            @foreach($upcomingSessions as $item)

                                @php
                                    $session     = $item['session'];
                                    $mentee      = $item['mentee'];
                                    $student     = $mentee->student ?? null;
                                    $studentName = $student->name ?? 'Mentee';

                                    $sessionDate = null;
                                    if (!empty($session->starts_at)) {
                                        try {
                                            $sessionDate = \Carbon\Carbon::parse($session->starts_at);
                                        } catch (\Exception $e) {
                                            $sessionDate = null;
                                        }
                                    }

                                    $sessionTitle = $session->title ?? $session->topic ?? 'Mentorship Session';
                                    $sessionMode  = $session->meeting_type ?? $session->mode ?? 'Online';
                                    $meetingUrl   = $session->meeting_url ?? $session->join_url ?? null;
                                @endphp

                                <div class="mr-session-row">

                                    <div class="mr-date-box">
                                        @if($sessionDate)
                                            <span class="mr-date-month">{{ $sessionDate->format('M') }}</span>
                                            <span class="mr-date-day">{{ $sessionDate->format('d') }}</span>
                                        @else
                                            <span class="mr-date-month">Date</span>
                                            <span class="mr-date-day">—</span>
                                        @endif
                                    </div>

                                    <div>
                                        <h3 class="mr-session-title">{{ $sessionTitle }}</h3>

                                        <div class="mr-session-meta">
                                            <span><i class="fas fa-user"></i> {{ $studentName }}</span>

                                            @if($sessionDate)
                                                <span><i class="fas fa-clock"></i> {{ $sessionDate->format('h:i A') }}</span>
                                            @endif

                                            <span><i class="fas fa-video"></i> {{ ucfirst($sessionMode) }}</span>
                                        </div>
                                    </div>

                                    <div>
                                        @if($meetingUrl)
                                            <a href="{{ $meetingUrl }}" target="_blank" rel="noopener noreferrer" class="mr-session-action">
                                                Join Session
                                            </a>
                                        @else
                                            <a href="{{ route('mentor.mentees.show', $mentee) }}" class="mr-session-action">
                                                View Session
                                            </a>
                                        @endif
                                    </div>

                                </div>

                            @endforeach

                        </div>

                        @if($upcomingSessions->hasPages())
                            @php
                                $pg      = $upcomingSessions;
                                $pgCur   = $pg->currentPage();
                                $pgLast  = $pg->lastPage();
                                $pgList  = collect([1, $pgLast])
                                    ->merge(range(max(1, $pgCur - 1), min($pgLast, $pgCur + 1)))
                                    ->unique()->sort()->values();
                                $pgPrev  = null;
                            @endphp
                            <nav class="mr-pagination" aria-label="Upcoming sessions pagination">
                                @if($pg->onFirstPage())
                                    <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-left"></i></span>
                                @else
                                    <a href="{{ $pg->previousPageUrl() }}" class="mr-page-btn" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a>
                                @endif

                                @foreach($pgList as $pgNum)
                                    @if($pgPrev !== null && $pgNum - $pgPrev > 1)
                                        <span class="mr-page-dots">…</span>
                                    @endif
                                    @if($pgNum === $pgCur)
                                        <span class="mr-page-btn active" aria-current="page">{{ $pgNum }}</span>
                                    @else
                                        <a href="{{ $pg->url($pgNum) }}" class="mr-page-btn">{{ $pgNum }}</a>
                                    @endif
                                    @php $pgPrev = $pgNum; @endphp
                                @endforeach

                                @if($pg->hasMorePages())
                                    <a href="{{ $pg->nextPageUrl() }}" class="mr-page-btn" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
                                @else
                                    <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-right"></i></span>
                                @endif
                            </nav>
                        @endif

                    @else

                        <div class="mr-empty">
                            <div class="mr-empty-icon"><i class="fas fa-calendar-day"></i></div>
                            <h3>No Upcoming Sessions</h3>
                            <p>Your scheduled mentorship sessions will appear here.</p>
                        </div>

                    @endif

                </div>

            </section>

        </div>{{-- /.mr-secondary-row --}}


        {{-- COMPLETED MENTORSHIPS --}}
        <section class="mr-secondary">

            <div class="mr-section-header">
                <div class="mr-section-title">
                    <div class="mr-section-icon"><i class="fas fa-check-double"></i></div>
                    <h2 id="completed-mentorships">Completed Mentorships</h2>
                    @if($completed->count() > 0)
                        <span class="mr-section-count">{{ $completed->total() }}</span>
                    @endif
                </div>
            </div>

            @if($completed->count() > 0)

                <div class="mr-completed-grid">

                    @foreach($completed as $mentorship)

                        @php
                            $student     = $mentorship->student;
                            $studentName = $student->name ?? 'Student';

                            $initials = collect(preg_split('/\s+/', trim($studentName)))
                                ->filter()
                                ->take(2)
                                ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                ->implode('');

                            $completedDate = $mentorship->completed_at ?? $mentorship->updated_at;
                        @endphp

                        <div class="mr-completed-card">
                            <div class="mr-completed-top">

                                <div class="mr-completed-avatar">{{ $initials ?: 'S' }}</div>

                                <div>
                                    <h3 class="mr-completed-name">{{ $studentName }}</h3>
                                    <p class="mr-completed-date">
                                        @if($completedDate)
                                            Completed {{ \Carbon\Carbon::parse($completedDate)->format('M d, Y') }}
                                        @else
                                            Mentorship completed
                                        @endif
                                    </p>
                                </div>

                                <span class="mr-completed-status">COMPLETED</span>

                            </div>

                            @if(!empty($mentorship->completion_reason))
                                <div class="mr-completed-reason">
                                    <i class="fas fa-flag-checkered"></i>
                                    {{ ucfirst(str_replace('_', ' ', $mentorship->completion_reason)) }}
                                </div>
                            @endif

                            <a href="{{ route('mentor.mentees.show', $mentorship) }}" class="mr-completed-view">
                                View Details &amp; Feedback
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>

                    @endforeach

                </div>

                @if($completed->hasPages())
                    @php
                        $pg      = $completed;
                        $pgCur   = $pg->currentPage();
                        $pgLast  = $pg->lastPage();
                        $pgList  = collect([1, $pgLast])
                            ->merge(range(max(1, $pgCur - 1), min($pgLast, $pgCur + 1)))
                            ->unique()->sort()->values();
                        $pgPrev  = null;
                    @endphp
                    <nav class="mr-pagination" aria-label="Completed mentorships pagination">
                        @if($pg->onFirstPage())
                            <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $pg->previousPageUrl() }}" class="mr-page-btn" aria-label="Previous page"><i class="fas fa-chevron-left"></i></a>
                        @endif

                        @foreach($pgList as $pgNum)
                            @if($pgPrev !== null && $pgNum - $pgPrev > 1)
                                <span class="mr-page-dots">…</span>
                            @endif
                            @if($pgNum === $pgCur)
                                <span class="mr-page-btn active" aria-current="page">{{ $pgNum }}</span>
                            @else
                                <a href="{{ $pg->url($pgNum) }}" class="mr-page-btn">{{ $pgNum }}</a>
                            @endif
                            @php $pgPrev = $pgNum; @endphp
                        @endforeach

                        @if($pg->hasMorePages())
                            <a href="{{ $pg->nextPageUrl() }}" class="mr-page-btn" aria-label="Next page"><i class="fas fa-chevron-right"></i></a>
                        @else
                            <span class="mr-page-btn disabled" aria-disabled="true"><i class="fas fa-chevron-right"></i></span>
                        @endif
                    </nav>
                @endif

            @else

                <div class="mr-panel mr-empty">
                    <div class="mr-empty-icon"><i class="fas fa-history"></i></div>
                    <h3>No Completed Mentorships</h3>
                    <p>Completed mentorship relationships will appear here.</p>
                </div>

            @endif

        </section>

    </div>{{-- /.mentorship-container --}}
</div>{{-- /.mentorship-page --}}


<script>
document.addEventListener('DOMContentLoaded', function () {

    // Prevent double submits on Accept (a repeated POST is what causes
    // the "Request already handled" / duplicate-notification problems).
    Array.prototype.forEach.call(document.querySelectorAll('.js-accept-form'), function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            var btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Accepting...';
            }
        });
    });
});
</script>

@endsection