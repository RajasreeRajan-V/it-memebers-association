@extends('layouts.app')

@php
    $portal = 'student';

    /*
     * Default avatar (inline SVG, no extra file needed).
     * Used whenever a mentor has no profile photo or the photo fails to load.
     */
    $defaultAvatarSvg =
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
        . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        . '<stop offset="0" stop-color="#E6EFFF"/><stop offset="1" stop-color="#EFE8FF"/>'
        . '</linearGradient></defs>'
        . '<rect width="100" height="100" fill="url(#g)"/>'
        . '<circle cx="50" cy="38" r="17" fill="#8AA9E6"/>'
        . '<path d="M15 100c0-20 15-34 35-34s35 14 35 34z" fill="#8AA9E6"/>'
        . '</svg>';

    $defaultAvatar = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($defaultAvatarSvg);
@endphp

@section('title', 'Find a Mentor')

@section('content')

<style>
/* =========================================================
   TECH LEADERS NETWORK - STUDENT MENTORSHIP
   Modern Mentor Discovery UI
========================================================= */

:root {
    --mentor-primary: #3376F2;
    --mentor-primary-dark: #245ED1;
    --mentor-purple: #7C4DFF;
    --mentor-bg: #F3F7FD;
    --mentor-card: #FFFFFF;
    --mentor-text: #102044;
    --mentor-muted: #64748B;
    --mentor-border: #E2EAF5;
    --mentor-success: #16A34A;
    --mentor-shadow: 0 8px 28px rgba(31,41,55,.055);
}

/* BASE */
.mentor-page,
.mentor-page *,
.mm-overlay,
.mm-overlay * {
    box-sizing: border-box;
    -webkit-text-size-adjust: 100%;
}

.mentor-page {
    min-height: 100vh;
    padding: 30px 0 55px;
    background:
        radial-gradient(circle at 8% 5%, rgba(51,118,242,.055), transparent 28%),
        var(--mentor-bg);
    overflow-x: hidden;
}

.mentor-page-container {
    width: min(1440px, calc(100% - 40px));
    margin: 0 auto;
}

.mentor-page a { text-decoration: none; }
.mentor-page button,
.mentor-page input { font-family: inherit; }

/* HERO (no illustration) */
.mentor-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 24px;
    padding: 34px 38px;
    border: 1px solid #E6EDF8;
    border-radius: 23px;
    background:
        radial-gradient(circle at 40% 50%, rgba(51,118,242,.055), transparent 40%),
        linear-gradient(135deg, #FFFFFF 0%, #F8FBFF 100%);
    box-shadow: var(--mentor-shadow);
}

.hero-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1.35fr .85fr;
    gap: 48px;
    align-items: center;
}

.hero-left { min-width: 0; }

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 18px;
    padding: 8px 14px;
    border: 1px solid #DCE8FF;
    border-radius: 999px;
    background: #EAF1FF;
    color: var(--mentor-primary);
    font-size: 12px;
    font-weight: 700;
}

.hero-badge i { font-size: 13px; }

.hero-title {
    margin: 0 0 15px;
    color: var(--mentor-text);
    font-size: clamp(28px, 3vw, 40px);
    font-weight: 800;
    line-height: 1.18;
    letter-spacing: -1px;
}

.hero-title span { color: var(--mentor-primary); }

.hero-text {
    max-width: 560px;
    margin: 0 0 25px;
    color: #64748B;
    font-size: 14px;
    line-height: 1.85;
}

.hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.hero-btn {
    min-height: 48px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 21px;
    border: 1px solid transparent;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    transition: .2s ease;
}

.hero-btn-primary {
    background: var(--mentor-primary);
    color: #fff !important;
    box-shadow: 0 8px 20px rgba(51,118,242,.22);
}

.hero-btn-primary:hover {
    background: var(--mentor-primary-dark);
    color: #fff !important;
    transform: translateY(-2px);
}

.hero-btn-outline {
    background: #fff;
    color: var(--mentor-primary) !important;
    border-color: #C8DAFA;
}

.hero-btn-outline:hover {
    background: #F2F7FF;
    border-color: var(--mentor-primary);
}

/* HERO FEATURES */
.hero-features {
    display: flex;
    flex-direction: column;
    border-left: 1px solid #E2EAF5;
    padding-left: 32px;
}

.hero-feature-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 17px 0;
    border-bottom: 1px solid #E7EDF6;
}

.hero-feature-item:first-child { padding-top: 0; }
.hero-feature-item:last-child { padding-bottom: 0; border-bottom: 0; }

.hero-feature-icon {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: 17px;
}

.icon-blue { background: #E8F0FF; color: var(--mentor-primary); }
.icon-purple { background: #F0E9FF; color: var(--mentor-purple); }
.icon-green { background: #E3F9EF; color: #16A34A; }

.hero-feature-title {
    margin-bottom: 4px;
    color: var(--mentor-text);
    font-size: 13px;
    font-weight: 800;
}

.hero-feature-text {
    color: #64748B;
    font-size: 11.5px;
    line-height: 1.6;
}

/* MAIN CONTAINER */
.mentor-container {
    overflow: hidden;
    border: 1px solid #E5EDF7;
    border-radius: 22px;
    background: #fff;
    box-shadow: var(--mentor-shadow);
}

/* HEADER */
.mentor-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 23px 25px;
}

.mentor-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.mentor-heading-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #EAF1FF;
    color: var(--mentor-primary);
    font-size: 19px;
}

.mentor-heading-title {
    color: var(--mentor-text);
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -.3px;
}

.mentor-heading-subtitle {
    margin-top: 4px;
    color: #64748B;
    font-size: 12.5px;
    line-height: 1.6;
}

/* SEARCH */
.mentor-search {
    margin: 0 24px;
    padding: 14px;
    border: 1px solid #DDEAFF;
    border-radius: 13px;
    background: #F4F8FF;
}

.mentor-search-form {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
}

.mentor-search-field {
    position: relative;
    flex: 1;
    min-width: 0;
}

.mentor-search-icon {
    position: absolute;
    left: 17px;
    top: 50%;
    transform: translateY(-50%);
    color: #5B7FB9;
    font-size: 15px;
    pointer-events: none;
}

.mentor-search-input {
    display: block;
    width: 100%;
    height: 46px;
    margin: 0;
    padding: 0 42px;
    border: 1px solid #D1E0F8;
    border-radius: 11px;
    outline: none;
    background: #fff;
    color: #172033;
    font-size: 13px;
    font-weight: 500;
    line-height: normal;
    appearance: none;
    -webkit-appearance: none;
    transition: .2s ease;
}

.mentor-search-input::placeholder { color: #94A3B8; font-weight: 400; }
.mentor-search-input:hover { border-color: #AFC9F6; }
.mentor-search-input:focus,
.mentor-search-input:focus-visible {
    border-color: var(--mentor-primary) !important;
    box-shadow: 0 0 0 3px rgba(51,118,242,.16) !important;
    outline: none !important;
}

/* Blue border + glow always visible (same as the focused look) */
.mentor-search-input,
.mentor-search-input:hover {
    border-color: var(--mentor-primary) !important;
    box-shadow: 0 0 0 3px rgba(51,118,242,.16) !important;
}

.mentor-search-icon { color: var(--mentor-primary); }

.mentor-search,
.mentor-search-field { cursor: text; }

.mentor-search-btn { cursor: pointer; }

.mentor-search-field:focus-within .mentor-search-icon {
    color: var(--mentor-primary);
}

.mentor-search-input::-webkit-search-cancel-button,
.mentor-search-input::-webkit-search-decoration {
    appearance: none;
    -webkit-appearance: none;
}

.mentor-search-clear {
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #EDF2F8;
    color: #64748B;
    font-size: 11px;
    transition: .2s ease;
}

.mentor-search-clear:hover { background: #DDE7F4; color: #172033; }

.mentor-search-btn {
    height: 46px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 24px;
    border: 0;
    border-radius: 11px;
    background: var(--mentor-primary);
    color: #fff;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    box-shadow: 0 5px 13px rgba(51,118,242,.19);
    transition: .2s ease;
}

.mentor-search-btn:hover { background: var(--mentor-primary-dark); transform: translateY(-1px); }
.mentor-search-btn i { font-size: 13px; }

/* MENTOR GRID */
.mentor-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    padding: 22px 24px;
}

/* MENTOR CARD */
.mentor-card {
    min-width: 0;
    display: flex;
    flex-direction: column;
    padding: 17px;
    border: 1px solid #E1EAF6;
    border-radius: 15px;
    background: #fff;
    transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
}

.mentor-card:hover {
    transform: translateY(-3px);
    border-color: #C9DCF9;
    box-shadow: 0 12px 28px rgba(31,41,55,.07);
}

.mentor-top {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    margin-bottom: 18px;
}

/* AVATAR (photo or default avatar) */
.mentor-avatar {
    width: 66px;
    height: 66px;
    flex-shrink: 0;
    display: block;
    overflow: hidden;
    border-radius: 50%;
    border: 3px solid #F0F5FF;
    background: #EAF1FF;
}

.mentor-avatar img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.mentor-person { min-width: 0; flex: 1; }

.mentor-name {
    overflow: hidden;
    color: #102044;
    font-size: 14px;
    font-weight: 800;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.mentor-role {
    margin: 4px 0 7px;
    overflow: hidden;
    color: #64748B;
    font-size: 11.5px;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.mentor-available {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 9px;
    border: 1px solid #D2F3E2;
    border-radius: 999px;
    background: #E9FBF2;
    color: #159451;
    font-size: 9.5px;
    font-weight: 700;
    white-space: nowrap;
}

.available-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

/* META */
.mentor-meta-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
    margin-bottom: 18px;
}

.mentor-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    color: #50617C;
    font-size: 11.5px;
}

.mentor-meta i {
    width: 15px;
    flex-shrink: 0;
    text-align: center;
    color: #4776C4;
    font-size: 12px;
}

.mentor-meta-text {
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}

/* EXPERTISE */
.mentor-expertise {
    margin-top: auto;
    margin-bottom: 15px;
    padding: 11px;
    border: 1px solid #E6EDF7;
    border-radius: 11px;
    background: #F6F9FE;
}

.expertise-label {
    margin-bottom: 8px;
    color: #64748B;
    font-size: 9.5px;
    font-weight: 800;
    letter-spacing: .35px;
    text-transform: uppercase;
}

.chip-row { display: flex; flex-wrap: wrap; gap: 5px; }

.chip {
    max-width: 100%;
    overflow: hidden;
    padding: 5px 9px;
    border: 1px solid #E0EAF8;
    border-radius: 999px;
    background: #fff;
    color: #35517C;
    font-size: 9.5px;
    font-weight: 600;
    white-space: nowrap;
    text-overflow: ellipsis;
}

.chip.more {
    border-color: #D5E4FF;
    background: #EAF2FF;
    color: var(--mentor-primary);
}

/* PROFILE BUTTON */
.mentor-profile-btn {
    width: 100%;
    min-height: 42px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 12px;
    border: 0;
    border-radius: 9px;
    background: var(--mentor-primary);
    color: #fff !important;
    font-size: 11.5px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.mentor-profile-btn:hover {
    background: var(--mentor-primary-dark);
    color: #fff !important;
    transform: translateY(-1px);
}

.mentor-profile-btn i { font-size: 10px; }

/* PAGINATION */
.mentor-pagination {
    display: flex;
    justify-content: center;
    padding: 4px 24px 26px;
    overflow-x: auto;
}

.mentor-pager {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
}

.pager-item {
    min-width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
    border: 1px solid #E0E9F6;
    border-radius: 9px;
    background: #fff;
    color: #52647F;
    font-size: 11.5px;
    font-weight: 700;
    transition: .2s ease;
}

a.pager-item:hover {
    border-color: #BBD3FA;
    background: #F2F7FF;
    color: var(--mentor-primary);
}

.pager-item.is-active {
    border-color: var(--mentor-primary);
    background: var(--mentor-primary);
    color: #fff;
    box-shadow: 0 5px 12px rgba(51,118,242,.22);
}

.pager-item.is-disabled { opacity: .45; cursor: not-allowed; }
.pager-item i { font-size: 10px; }

/* EMPTY STATE */
.mentor-empty { padding: 75px 25px; text-align: center; }

.mentor-empty-icon {
    width: 74px;
    height: 74px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    border: 1px solid #DCE8FF;
    border-radius: 22px;
    background: #EEF4FF;
    color: var(--mentor-primary);
    font-size: 27px;
}

.mentor-empty-title {
    margin-bottom: 8px;
    color: var(--mentor-text);
    font-size: 19px;
    font-weight: 800;
}

.mentor-empty-text {
    max-width: 440px;
    margin: 0 auto;
    color: #64748B;
    font-size: 13px;
    line-height: 1.8;
}

/* MENTOR PROFILE MODAL */
.mm-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15,23,42,.58);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

.mm-overlay.is-open { display: flex; animation: mmFade .2s ease; }

@keyframes mmFade { from { opacity: 0; } to { opacity: 1; } }
@keyframes mmPop {
    from { opacity: 0; transform: translateY(15px) scale(.98); }
    to { opacity: 1; transform: none; }
}

.mm-dialog {
    position: relative;
    width: 100%;
    max-width: 650px;
    max-height: calc(100vh - 40px);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #E4EAF3;
    border-radius: 22px;
    background: #fff;
    box-shadow: 0 30px 80px rgba(15,23,42,.3);
    animation: mmPop .25s ease;
}

.mm-close {
    position: absolute;
    top: 15px;
    right: 15px;
    z-index: 5;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #E3EAF4;
    border-radius: 50%;
    background: #fff;
    color: #526078;
    font-size: 13px;
    cursor: pointer;
    transition: .2s ease;
}

.mm-close:hover { background: #F2F6FC; color: #172033; }

.mm-scroll { overflow-y: auto; -webkit-overflow-scrolling: touch; }

.mm-head {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 32px;
    background: linear-gradient(135deg, #EAF2FF, #F4EEFF);
}

.mm-avatar {
    width: 92px;
    height: 92px;
    flex: 0 0 92px;
    display: block;
    overflow: hidden;
    border: 4px solid #fff;
    border-radius: 50%;
    background: #EAF1FF;
    box-shadow: 0 8px 20px rgba(51,118,242,.18);
}

.mm-avatar img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.mm-head-info { min-width: 0; padding-right: 30px; }

.mm-name {
    margin: 0 0 6px;
    color: #102044;
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -.4px;
    overflow-wrap: anywhere;
}

.mm-role {
    margin: 0 0 11px;
    color: var(--mentor-primary);
    font-size: 13px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.mm-body { padding: 25px 30px 8px; }

.mm-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 12px;
    margin-bottom: 25px;
}

.mm-stat {
    min-width: 0;
    padding: 15px 10px;
    border: 1px solid #E4EAF4;
    border-radius: 13px;
    background: #F8FAFD;
    text-align: center;
}

.mm-stat i { display: block; margin-bottom: 9px; font-size: 16px; }
.mm-stat:nth-child(1) i { color: var(--mentor-primary); }
.mm-stat:nth-child(2) i { color: var(--mentor-purple); }
.mm-stat:nth-child(3) i { color: var(--mentor-success); }

.mm-stat-value {
    color: #172033;
    font-size: 13px;
    font-weight: 800;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.mm-stat-label { margin-top: 4px; color: #64748B; font-size: 10.5px; }

.mm-section { margin-bottom: 23px; }

.mm-section-title {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 10px;
    color: #172033;
    font-size: 14px;
    font-weight: 800;
}

.mm-section-title i { color: var(--mentor-primary); font-size: 13px; }

.mm-text {
    margin: 0;
    color: #526078;
    font-size: 13px;
    line-height: 1.85;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.mm-skills { display: flex; flex-wrap: wrap; gap: 8px; }

.mm-skill {
    padding: 7px 13px;
    border: 1px solid #D9E6FF;
    border-radius: 999px;
    background: #EEF4FF;
    color: #245ED1;
    font-size: 11.5px;
    font-weight: 600;
}

/* MODAL FOOTER */
.mm-foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
    padding: 17px 30px;
    border-top: 1px solid #E5EBF4;
    background: #fff;
}

.mm-btn {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 20px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 12.5px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
}

.mm-btn-light { border-color: #DDE5F0; background: #fff; color: #526078; }
.mm-btn-light:hover { border-color: var(--mentor-primary); color: var(--mentor-primary); }

.mm-btn-primary {
    background: var(--mentor-primary);
    color: #fff !important;
    box-shadow: 0 6px 16px rgba(51,118,242,.20);
}

.mm-btn-primary:hover { background: var(--mentor-primary-dark); color: #fff !important; }

.mm-state {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 15px;
    border-radius: 11px;
    font-size: 11.5px;
    font-weight: 800;
}

.mm-state.accepted { background: #E9F9F0; color: #159451; }
.mm-state.pending { background: #FFF5E6; color: #B4690E; }

body.mm-lock { overflow: hidden; }

/* RESPONSIVE */
@media (max-width: 1250px) {
    .mentor-grid { grid-template-columns: repeat(3, minmax(0,1fr)); }
    .hero-grid { grid-template-columns: 1fr; gap: 26px; }

    .hero-features {
        display: grid;
        grid-template-columns: repeat(3,minmax(0,1fr));
        gap: 15px;
        padding: 22px 0 0;
        border-top: 1px solid #E2EAF5;
        border-left: 0;
    }

    .hero-feature-item { padding: 0; border-bottom: 0; }
    .hero-feature-item:first-child,
    .hero-feature-item:last-child { padding-top: 0; padding-bottom: 0; }
}

@media (max-width: 950px) {
    .mentor-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
    .hero-title { font-size: 32px; }
}

@media (max-width: 768px) {
    .mentor-page { padding: 20px 0 40px; }
    .mentor-page-container { width: calc(100% - 24px); }
    .mentor-hero { padding: 26px 22px; border-radius: 19px; }
    .hero-grid { gap: 20px; }
    .hero-left { text-align: center; }
    .hero-badge { margin-left: auto; margin-right: auto; }
    .hero-title { font-size: 29px; }
    .hero-text { margin-left: auto; margin-right: auto; font-size: 13.5px; }
    .hero-actions { justify-content: center; }

    .hero-features { grid-template-columns: 1fr; gap: 0; padding-top: 18px; }
    .hero-feature-item { padding: 12px 0; border-bottom: 1px solid #E7EDF6; }
    .hero-feature-item:last-child { border-bottom: 0; }

    .mentor-header { padding: 19px; }
    .mentor-search { margin: 0 18px; }
    .mentor-grid { padding: 18px; gap: 14px; }
    .mentor-search-input { font-size: 16px !important; }
}

@media (max-width: 600px) {
    .mentor-grid { grid-template-columns: 1fr; padding: 16px; gap: 14px; }
    .mentor-card { padding: 17px; }
    .mentor-card:hover { transform: none; }
    .mentor-header { align-items: flex-start; padding: 17px; }
    .mentor-heading-icon { width: 42px; height: 42px; }
    .mentor-heading-title { font-size: 15px; }
    .mentor-heading-subtitle { font-size: 11.5px; }
    .mentor-search { margin: 0 14px; padding: 10px; }
    .mentor-search-form { gap: 8px; }
    .mentor-search-input { height: 44px; padding-left: 39px; }
    .mentor-search-btn { width: 44px; height: 44px; padding: 0; }
    .mentor-search-btn span { display: none; }
    .mentor-search-btn i { font-size: 14px; }
    .mentor-pagination { padding: 0 15px 18px; }

    .hero-actions { flex-direction: column; align-items: stretch; }
    .hero-btn { width: 100%; }
    .hero-feature-item { gap: 11px; }
    .mentor-empty { padding: 50px 18px; }

    /* Mobile bottom sheet */
    .mm-overlay { padding: 0; align-items: flex-end; }
    .mm-dialog { max-width: 100%; max-height: 92vh; border-radius: 22px 22px 0 0; }
    .mm-head { flex-direction: column; text-align: center; padding: 28px 20px 22px; }
    .mm-head-info { padding-right: 0; }
    .mm-body { padding: 20px 18px 5px; }
    .mm-stats { gap: 8px; }
    .mm-stat { padding: 12px 5px; }
    .mm-stat-value { font-size: 11.5px; }
    .mm-stat-label { font-size: 10px; }
    .mm-foot { padding: 14px 18px; flex-direction: column-reverse; }
    .mm-btn, .mm-state { width: 100%; }
}

@media (max-width: 380px) {
    .mentor-page-container { width: calc(100% - 16px); }
    .mentor-hero { padding: 22px 15px; }
    .hero-title { font-size: 25px; }
    .mentor-available { font-size: 9px; }
    .mentor-avatar { width: 56px; height: 56px; }
    .mentor-name { font-size: 13px; }
}
</style>

<div class="mentor-page">

    <div class="mentor-page-container">

        {{-- ================= HERO (no illustration) ================= --}}
        <section class="mentor-hero">

            <div class="hero-grid">

                {{-- LEFT --}}
                <div class="hero-left">

                    <div class="hero-badge">
                        <i class="fa-solid fa-user-group"></i>
                        Student Mentorship
                    </div>

                    <h1 class="hero-title">
                        Find Your Perfect
                        <span>Mentor</span>
                    </h1>

                    <p class="hero-text">
                        Connect with experienced professionals who can guide
                        you with career growth, technical skills, projects,
                        interviews and your professional journey.
                    </p>

                    <div class="hero-actions">

                        <a href="#mentors" class="hero-btn hero-btn-primary">
                            <i class="fa-solid fa-user-group"></i>
                            Browse Mentors
                        </a>

                        @if(Route::has('student.sessions.upcoming'))
                            <a href="{{ route('student.sessions.upcoming') }}" class="hero-btn hero-btn-outline">
                                <i class="fa-regular fa-calendar-check"></i>
                                My Sessions
                            </a>
                        @endif

                    </div>

                </div>

                {{-- RIGHT --}}
                <div class="hero-features">

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon icon-blue">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <div>
                            <div class="hero-feature-title">Verified Mentors</div>
                            <div class="hero-feature-text">Experienced, screened professionals</div>
                        </div>
                    </div>

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon icon-purple">
                            <i class="fa-regular fa-comments"></i>
                        </div>
                        <div>
                            <div class="hero-feature-title">Personal Guidance</div>
                            <div class="hero-feature-text">1:1 support tailored to your goals</div>
                        </div>
                    </div>

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon icon-green">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                        <div>
                            <div class="hero-feature-title">Career Growth</div>
                            <div class="hero-feature-text">Build skills and confidence</div>
                        </div>
                    </div>

                </div>

            </div>

        </section>


        {{-- ================= MAIN CONTAINER ================= --}}
        <section class="mentor-container" id="mentors">

            {{-- HEADER --}}
            <div class="mentor-header">
                <div class="mentor-heading">
                    <div class="mentor-heading-icon">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div>
                        <div class="mentor-heading-title">Select a Mentor</div>
                        <div class="mentor-heading-subtitle">
                            Browse mentors by skill, experience and availability
                        </div>
                    </div>
                </div>
            </div>

            {{-- SEARCH --}}
            <div class="mentor-search">

                <form method="GET" action="{{ url()->current() }}" class="mentor-search-form" role="search">

                    <div class="mentor-search-field">

                        <i class="fa-solid fa-magnifying-glass mentor-search-icon"></i>

                        <input
                            type="search"
                            name="skill"
                            class="mentor-search-input"
                            placeholder="Search by skill, e.g. Laravel, React..."
                            value="{{ request('skill') }}"
                            autocomplete="off"
                            autocapitalize="off"
                            autocorrect="off"
                            spellcheck="false"
                            enterkeyhint="search"
                            aria-label="Search mentors by skill"
                        >

                        @if(request('skill'))
                            <a href="{{ url()->current() }}#mentors"
                               class="mentor-search-clear"
                               aria-label="Clear search"
                               title="Clear search">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif

                    </div>

                    <button type="submit" class="mentor-search-btn">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <span>Search</span>
                    </button>

                </form>

            </div>

            {{-- MENTOR CARDS --}}
            @if($mentors->count())

                <div class="mentor-grid">

                    @foreach($mentors as $mentor)

                        @php
                            // MentorRegistration model (mentor_registrations table)
                            $reg = $mentor->mentorRegistration;

                            $skills = collect(
                                preg_split('/[,\n]+/', $reg?->expertise ?? '', -1, PREG_SPLIT_NO_EMPTY)
                            )
                            ->map(fn ($skill) => trim($skill))
                            ->filter()
                            ->values();

                            /*
                             * Profile photo:
                             *  - uses mentor_registrations.profile_photo first
                             *  - then users.profile_photo (if that column exists)
                             *  - falls back to the default avatar when empty
                             */
                            $rawPhoto = $reg?->profile_photo ?: ($mentor->profile_photo ?? null);
                            $photo = $defaultAvatar;

                            if (!empty($rawPhoto)) {
                                if (\Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://', '/'])) {
                                    $photo = $rawPhoto;
                                } else {
                                    $cleanPath = preg_replace('#^(public/|storage/)#', '', ltrim($rawPhoto, '/'));
                                    $photo = tln_media_url($cleanPath);
                                }
                            }

                            $isActive = in_array($mentor->id, $activeMentorIds ?? []);
                            $isPending = in_array($mentor->id, $pendingMentorIds ?? []);

                            $modalData = [
                                'name' => $mentor->name,
                                'photo' => $photo,
                                'designation' => $reg?->designation ?? 'Mentor',
                                'company' => $reg?->company ?? 'Independent Mentor',
                                'experience' => ($reg?->years_of_experience ?? 0) . ' Years',
                                'mentees' => ($mentor->active_mentees_count ?? 0) . ' Mentees',
                                'availability' => $reg?->availability ?? 'Not specified',
                                'bio' => $reg?->bio ?: 'This mentor has not added a bio yet.',
                                'skills' => $skills->all(),
                                'requestUrl' => route('student.mentors.request', $mentor),
                                'state' => $isActive ? 'active' : ($isPending ? 'pending' : 'none'),
                            ];
                        @endphp

                        <article class="mentor-card">

                            {{-- PROFILE TOP --}}
                            <div class="mentor-top">

                                <div class="mentor-avatar">
                                    <img
                                        src="{{ $photo }}"
                                        alt="{{ $mentor->name }}"
                                        loading="lazy"
                                        onerror="this.onerror=null; this.src='{{ $defaultAvatar }}';"
                                    >
                                </div>

                                <div class="mentor-person">
                                    <div class="mentor-name">{{ $mentor->name }}</div>
                                    <div class="mentor-role">{{ $reg?->designation ?? 'Mentor' }}</div>
                                    <span class="mentor-available">
                                        <span class="available-dot"></span>
                                        Available
                                    </span>
                                </div>

                            </div>

                            {{-- META --}}
                            <div class="mentor-meta-list">

                                <div class="mentor-meta">
                                    <i class="fa-solid fa-briefcase"></i>
                                    <span class="mentor-meta-text">{{ $reg?->company ?? 'Independent Mentor' }}</span>
                                </div>

                                <div class="mentor-meta">
                                    <i class="fa-regular fa-clock"></i>
                                    <span class="mentor-meta-text">
                                        {{ $reg?->years_of_experience ?? 0 }} years experience
                                    </span>
                                </div>

                                <div class="mentor-meta">
                                    <i class="fa-solid fa-user-graduate"></i>
                                    <span class="mentor-meta-text">
                                        {{ $mentor->active_mentees_count ?? 0 }} active mentees
                                    </span>
                                </div>

                            </div>

                            {{-- EXPERTISE --}}
                            <div class="mentor-expertise">

                                <div class="expertise-label">Expertise</div>

                                <div class="chip-row">

                                    @forelse($skills->take(3) as $skill)
                                        <span class="chip">{{ $skill }}</span>
                                    @empty
                                        <span class="chip">General guidance</span>
                                    @endforelse

                                    @if($skills->count() > 3)
                                        <span class="chip more">+{{ $skills->count() - 3 }}</span>
                                    @endif

                                </div>

                            </div>

                            {{-- VIEW PROFILE --}}
                            <button
                                type="button"
                                class="mentor-profile-btn js-open-mentor"
                                data-mentor="{{ json_encode($modalData) }}"
                            >
                                View Mentor Profile
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>

                        </article>

                    @endforeach

                </div>

                {{-- PAGINATION --}}
                @if($mentors->hasPages())

                    @php
                        $current = $mentors->currentPage();
                        $last = $mentors->lastPage();
                        $start = max(1, $current - 2);
                        $end = min($last, $current + 2);
                        $paginator = $mentors->appends(request()->query());
                    @endphp

                    <div class="mentor-pagination">

                        <nav class="mentor-pager" role="navigation" aria-label="Pagination">

                            {{-- PREVIOUS --}}
                            @if($mentors->onFirstPage())
                                <span class="pager-item is-disabled" aria-disabled="true">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $paginator->previousPageUrl() }}#mentors" class="pager-item" rel="prev" aria-label="Previous page">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </a>
                            @endif

                            {{-- FIRST --}}
                            @if($start > 1)
                                <a href="{{ $paginator->url(1) }}#mentors" class="pager-item">1</a>
                                @if($start > 2)
                                    <span class="pager-item is-disabled">…</span>
                                @endif
                            @endif

                            {{-- NUMBERS --}}
                            @for($page = $start; $page <= $end; $page++)
                                @if($page === $current)
                                    <span class="pager-item is-active" aria-current="page">{{ $page }}</span>
                                @else
                                    <a href="{{ $paginator->url($page) }}#mentors" class="pager-item">{{ $page }}</a>
                                @endif
                            @endfor

                            {{-- LAST --}}
                            @if($end < $last)
                                @if($end < $last - 1)
                                    <span class="pager-item is-disabled">…</span>
                                @endif
                                <a href="{{ $paginator->url($last) }}#mentors" class="pager-item">{{ $last }}</a>
                            @endif

                            {{-- NEXT --}}
                            @if($mentors->hasMorePages())
                                <a href="{{ $paginator->nextPageUrl() }}#mentors" class="pager-item" rel="next" aria-label="Next page">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                            @else
                                <span class="pager-item is-disabled" aria-disabled="true">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </span>
                            @endif

                        </nav>

                    </div>

                @endif

            @else

                {{-- EMPTY STATE --}}
                <div class="mentor-empty">

                    <div class="mentor-empty-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <div class="mentor-empty-title">No Mentors Found</div>

                    <p class="mentor-empty-text">
                        We couldn't find any mentors matching your search.
                        Try another skill or remove the search filter to
                        explore all available mentors.
                    </p>

                </div>

            @endif

        </section>

    </div>

</div>


{{-- ================= MENTOR PROFILE MODAL ================= --}}
<div class="mm-overlay" id="mentorModal" aria-hidden="true">

    <div class="mm-dialog" role="dialog" aria-modal="true" aria-labelledby="mmName">

        <button type="button" class="mm-close js-close-mentor" aria-label="Close mentor profile">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="mm-scroll">

            {{-- HEADER --}}
            <div class="mm-head">

                <div class="mm-avatar">
                    <img id="mmAvatarImg" src="{{ $defaultAvatar }}" alt="Mentor photo">
                </div>

                <div class="mm-head-info">
                    <h2 class="mm-name" id="mmName"></h2>
                    <p class="mm-role" id="mmRole"></p>
                    <span class="mentor-available">
                        <span class="available-dot"></span>
                        Available for mentoring
                    </span>
                </div>

            </div>

            {{-- BODY --}}
            <div class="mm-body">

                <div class="mm-stats">

                    <div class="mm-stat">
                        <i class="fa-solid fa-briefcase"></i>
                        <div class="mm-stat-value" id="mmExperience"></div>
                        <div class="mm-stat-label">Experience</div>
                    </div>

                    <div class="mm-stat">
                        <i class="fa-solid fa-users"></i>
                        <div class="mm-stat-value" id="mmMentees"></div>
                        <div class="mm-stat-label">Mentoring now</div>
                    </div>

                    <div class="mm-stat">
                        <i class="fa-regular fa-clock"></i>
                        <div class="mm-stat-value" id="mmAvailability"></div>
                        <div class="mm-stat-label">Availability</div>
                    </div>

                </div>

                <div class="mm-section">
                    <h3 class="mm-section-title">
                        <i class="fa-regular fa-building"></i>
                        Company
                    </h3>
                    <p class="mm-text" id="mmCompany"></p>
                </div>

                <div class="mm-section">
                    <h3 class="mm-section-title">
                        <i class="fa-regular fa-user"></i>
                        About
                    </h3>
                    <p class="mm-text" id="mmBio"></p>
                </div>

                <div class="mm-section">
                    <h3 class="mm-section-title">
                        <i class="fa-solid fa-code"></i>
                        Skills &amp; Expertise
                    </h3>
                    <div class="mm-skills" id="mmSkills"></div>
                </div>

            </div>

        </div>

        {{-- FOOTER --}}
        <div class="mm-foot">

            <button type="button" class="mm-btn mm-btn-light js-close-mentor">
                Close
            </button>

            <span class="mm-state accepted" id="mmActive" style="display:none;">
                <i class="fa-solid fa-circle-check"></i>
                Your Active Mentor
            </span>

            <span class="mm-state pending" id="mmPending" style="display:none;">
                <i class="fa-solid fa-hourglass-half"></i>
                Request Pending
            </span>

            <a href="#" class="mm-btn mm-btn-primary" id="mmRequest">
                <i class="fa-solid fa-paper-plane"></i>
                Request Mentorship
            </a>

        </div>

    </div>

</div>


{{-- ================= MODAL JAVASCRIPT ================= --}}
<script>
(function () {

    'use strict';

    var modal = document.getElementById('mentorModal');

    if (!modal) {
        return;
    }

    var DEFAULT_AVATAR = @json($defaultAvatar);
    var lastFocus = null;

    var el = {
        avatar: document.getElementById('mmAvatarImg'),
        name: document.getElementById('mmName'),
        role: document.getElementById('mmRole'),
        exp: document.getElementById('mmExperience'),
        mentees: document.getElementById('mmMentees'),
        avail: document.getElementById('mmAvailability'),
        company: document.getElementById('mmCompany'),
        bio: document.getElementById('mmBio'),
        skills: document.getElementById('mmSkills'),
        request: document.getElementById('mmRequest'),
        active: document.getElementById('mmActive'),
        pending: document.getElementById('mmPending')
    };

    function openModal(data, trigger) {

        lastFocus = trigger;

        /* PHOTO (falls back to default avatar) */
        el.avatar.onerror = function () {
            el.avatar.onerror = null;
            el.avatar.src = DEFAULT_AVATAR;
        };
        el.avatar.alt = data.name || 'Mentor';
        el.avatar.src = data.photo || DEFAULT_AVATAR;

        /* DETAILS */
        el.name.textContent = data.name || 'Mentor';
        el.role.textContent = (data.designation || 'Mentor') + (data.company ? ' · ' + data.company : '');
        el.exp.textContent = data.experience || 'Not specified';
        el.mentees.textContent = data.mentees || '0 Mentees';
        el.avail.textContent = data.availability || 'Not specified';
        el.company.textContent = data.company || 'Not specified';
        el.bio.textContent = data.bio || 'No bio available.';

        /* SKILLS */
        el.skills.innerHTML = '';

        if (data.skills && data.skills.length) {
            data.skills.forEach(function (skill) {
                var span = document.createElement('span');
                span.className = 'mm-skill';
                span.textContent = skill;
                el.skills.appendChild(span);
            });
        } else {
            var paragraph = document.createElement('p');
            paragraph.className = 'mm-text';
            paragraph.textContent = 'Not specified.';
            el.skills.appendChild(paragraph);
        }

        /* STATE */
        el.request.href = data.requestUrl || '#';
        el.request.style.display = data.state === 'none' ? '' : 'none';
        el.active.style.display = data.state === 'active' ? '' : 'none';
        el.pending.style.display = data.state === 'pending' ? '' : 'none';

        /* OPEN */
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('mm-lock');

        var scrollArea = modal.querySelector('.mm-scroll');
        if (scrollArea) {
            scrollArea.scrollTop = 0;
        }

        modal.querySelector('.mm-close').focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('mm-lock');

        if (lastFocus) {
            lastFocus.focus();
        }
    }

    document.querySelectorAll('.js-open-mentor').forEach(function (button) {
        button.addEventListener('click', function () {
            try {
                var data = JSON.parse(button.dataset.mentor);
                openModal(data, button);
            } catch (error) {
                console.error('Could not read mentor data', error);
            }
        });
    });

    modal.querySelectorAll('.js-close-mentor').forEach(function (button) {
        button.addEventListener('click', closeModal);
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

})();
</script>

{{-- Clicking anywhere on the search field (icon / empty area) focuses the input --}}
<script>
(function () {
    var box = document.querySelector('.mentor-search');
    if (!box) return;
    var input = box.querySelector('.mentor-search-input');
    box.addEventListener('mousedown', function (event) {
        if (
            event.target === input ||
            event.target.closest('.mentor-search-clear') ||
            event.target.closest('.mentor-search-btn')
        ) return;
        event.preventDefault();
        input.focus();
    });
})();
</script>

@endsection