@extends('layouts.app')

@php($portal = 'employee')

@section('title', $mentor->name . ' - Mentor Profile')

@section('content')

<style>
/* ============================================================
   MENTOR PROFILE — MODERN UI
   Unique prefix: mpx-
   Fully mobile responsive + iOS input-zoom fix
============================================================ */

html {
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

.mpx-page {
    --mpx-blue: #3376F2;
    --mpx-blue-dark: #245ED1;
    --mpx-blue-light: #EEF4FF;

    --mpx-purple: #7657E8;
    --mpx-purple-light: #F2EEFF;

    --mpx-green: #18A957;
    --mpx-green-light: #EAF9F0;

    --mpx-orange: #D99000;
    --mpx-orange-light: #FFF6E5;

    --mpx-red: #D13B40;
    --mpx-red-light: #FFF0F0;

    --mpx-bg: #F6F8FC;
    --mpx-white: #FFFFFF;

    --mpx-title: #172033;
    --mpx-text: #46536A;
    --mpx-muted: #8A94A8;

    --mpx-border: #E5EAF2;

    --mpx-shadow: 0 5px 24px rgba(31, 52, 91, 0.055);

    --mpx-radius: 16px;
}

.mpx-page,
.mpx-page *,
.mpx-page *::before,
.mpx-page *::after {
    box-sizing: border-box;
}


/* ============================================================
   iOS / MOBILE ZOOM FIX (text fields, search field, select)
   iOS Safari zooms in when a focused field is < 16px.
   This also covers the header search bar from layouts.app.
============================================================ */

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


/* ============================================================
   PAGE
============================================================ */

.mpx-page {
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 120px);
    padding: 24px 0 60px;
    background: var(--mpx-bg);
    color: var(--mpx-title);
    font-family: 'Inter', sans-serif;
    overflow-x: clip;
}

.mpx-container {
    width: min(1220px, calc(100% - 40px));
    margin: 0 auto;
}


/* ============================================================
   HERO
============================================================ */

.mpx-hero {
    width: 100%;
    background: var(--mpx-white);
    border: 1px solid var(--mpx-border);
    border-radius: var(--mpx-radius);
    box-shadow: var(--mpx-shadow);
    overflow: hidden;
    margin-bottom: 18px;
}

.mpx-hero-inner {
    min-height: 300px;
    display: grid;
    grid-template-columns: minmax(0, 1.5fr) minmax(280px, .8fr);
    gap: 50px;
    align-items: center;
    padding: 42px 48px;
}


/* ============================================================
   HERO LEFT
============================================================ */

.mpx-hero-content {
    min-width: 0;
}

.mpx-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 7px 13px;
    margin-bottom: 16px;
    background: var(--mpx-blue-light);
    color: var(--mpx-blue);
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
}

.mpx-hero-badge i {
    font-size: 10px;
}

.mpx-hero-title {
    margin: 0 0 8px;
    color: var(--mpx-title);
    font-size: clamp(26px, 3vw, 38px);
    line-height: 1.15;
    font-weight: 700;
    letter-spacing: -0.8px;
    overflow-wrap: anywhere;
}

.mpx-hero-role {
    display: block;
    margin-bottom: 14px;
    color: var(--mpx-blue);
    font-size: 14px;
    font-weight: 700;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.mpx-hero-description {
    max-width: 610px;
    margin: 0 0 24px;
    color: var(--mpx-text);
    font-size: 13px;
    line-height: 1.75;
}


/* ============================================================
   HERO BUTTONS
============================================================ */

.mpx-hero-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.mpx-btn {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 0 17px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    transition:
        transform .2s ease,
        background .2s ease,
        border-color .2s ease,
        color .2s ease;
    -webkit-tap-highlight-color: transparent;
}

.mpx-btn-primary {
    background: var(--mpx-blue);
    color: #fff;
    box-shadow: 0 6px 16px rgba(51, 118, 242, .18);
}

.mpx-btn-primary:hover {
    background: var(--mpx-blue-dark);
    color: #fff;
    transform: translateY(-1px);
}

.mpx-btn-secondary {
    background: #fff;
    color: var(--mpx-text);
    border: 1px solid #DCE3EE;
}

.mpx-btn-secondary:hover {
    background: var(--mpx-blue-light);
    border-color: #D2E0FA;
    color: var(--mpx-blue);
}

.mpx-btn-disabled {
    cursor: default;
}


/* ============================================================
   HERO STATS
============================================================ */

.mpx-hero-stats {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 10px;
    min-width: 0;
}

.mpx-hero-stat {
    min-width: 0;
    min-height: 66px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    background: #FAFBFD;
    border: 1px solid #EDF0F5;
    border-radius: 12px;
    transition: .2s ease;
}

.mpx-hero-stat:hover {
    background: #fff;
    border-color: #DCE4F2;
    transform: translateX(-2px);
}

.mpx-hero-stat-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    font-size: 12px;
}

.mpx-icon-blue {
    background: var(--mpx-blue-light);
    color: var(--mpx-blue);
}

.mpx-icon-purple {
    background: var(--mpx-purple-light);
    color: var(--mpx-purple);
}

.mpx-icon-green {
    background: var(--mpx-green-light);
    color: var(--mpx-green);
}

.mpx-hero-stat-text {
    min-width: 0;
}

.mpx-hero-stat-value {
    display: block;
    margin-bottom: 3px;
    color: var(--mpx-title);
    font-size: 12.5px;
    font-weight: 700;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.mpx-hero-stat-label {
    display: block;
    color: var(--mpx-muted);
    font-size: 10.5px;
}


/* ============================================================
   STATUS BAR
============================================================ */

.mpx-status {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 18px;
    padding: 14px 17px;
    background: #fff;
    border: 1px solid var(--mpx-border);
    border-radius: 13px;
    box-shadow: var(--mpx-shadow);
}

.mpx-status-left {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.mpx-status-icon {
    width: 35px;
    height: 35px;
    flex: 0 0 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    font-size: 11px;
}

.mpx-status-green {
    background: var(--mpx-green-light);
    color: var(--mpx-green);
}

.mpx-status-orange {
    background: var(--mpx-orange-light);
    color: var(--mpx-orange);
}

.mpx-status-content {
    min-width: 0;
}

.mpx-status-title {
    display: block;
    margin-bottom: 2px;
    color: var(--mpx-title);
    font-size: 11.5px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.mpx-status-description {
    display: block;
    color: var(--mpx-muted);
    font-size: 10.5px;
    line-height: 1.5;
}

.mpx-status-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
    min-height: 40px;
    color: var(--mpx-blue);
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    -webkit-tap-highlight-color: transparent;
}

.mpx-status-link:hover {
    color: var(--mpx-blue-dark);
}


/* ============================================================
   MAIN GRID
   BOTH CARDS SAME HEIGHT ON DESKTOP
============================================================ */

.mpx-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 18px;
    align-items: stretch;
}

.mpx-main-grid > * {
    min-width: 0;
}


/* ============================================================
   CARD
============================================================ */

.mpx-card {
    height: 100%;
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid var(--mpx-border);
    border-radius: var(--mpx-radius);
    box-shadow: var(--mpx-shadow);
    overflow: hidden;
}

.mpx-card-header {
    padding: 19px 20px 16px;
    border-bottom: 1px solid var(--mpx-border);
}

.mpx-card-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #263752;
    font-size: 14px;
    font-weight: 700;
}

.mpx-card-heading-icon {
    width: 29px;
    height: 29px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 29px;
    border-radius: 8px;
    background: var(--mpx-blue-light);
    color: var(--mpx-blue);
    font-size: 11px;
}

.mpx-card-heading-icon-purple {
    background: var(--mpx-purple-light);
    color: var(--mpx-purple);
}

.mpx-card-subtitle {
    margin: 7px 0 0;
    color: var(--mpx-muted);
    font-size: 11px;
    line-height: 1.55;
}

.mpx-card-body {
    flex: 1;
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
}


/* ============================================================
   STAT CARD GRID
============================================================ */

.mpx-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
    align-items: stretch;
}

.mpx-stat-card {
    min-width: 0;
    height: 125px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 14px;
    background: #F9FAFD;
    border: 1px solid var(--mpx-border);
    border-radius: 11px;
    transition: .2s ease;
}

.mpx-stat-card:hover {
    background: #fff;
    border-color: #D7E1F3;
    box-shadow: 0 7px 20px rgba(40, 64, 120, .06);
    transform: translateY(-2px);
}

.mpx-stat-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: var(--mpx-blue-light);
    color: var(--mpx-blue);
    font-size: 11px;
}

.mpx-stat-card:nth-child(2) .mpx-stat-icon {
    background: var(--mpx-purple-light);
    color: var(--mpx-purple);
}

.mpx-stat-card:nth-child(3) .mpx-stat-icon {
    background: var(--mpx-green-light);
    color: var(--mpx-green);
}

.mpx-stat-number {
    color: var(--mpx-title);
    font-size: 19px;
    line-height: 1.2;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.mpx-stat-number-text {
    font-size: 13px;
}

.mpx-stat-label {
    color: var(--mpx-muted);
    font-size: 10.5px;
    font-weight: 600;
}


/* ============================================================
   INFORMATION CARDS
============================================================ */

.mpx-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
    align-items: stretch;
}

.mpx-info-card {
    min-width: 0;
    min-height: 145px;
    height: 145px;
    display: flex;
    flex-direction: column;
    padding: 15px;
    background: #F9FAFD;
    border: 1px solid #EAF0FA;
    border-radius: 11px;
}

.mpx-info-title {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-shrink: 0;
    margin-bottom: 9px;
    color: #3D4A60;
    font-size: 11.5px;
    font-weight: 700;
}

.mpx-info-title i {
    color: var(--mpx-blue);
    font-size: 10px;
}

.mpx-info-text {
    flex: 1;
    overflow: auto;
    color: var(--mpx-muted);
    font-size: 11px;
    line-height: 1.7;
    white-space: pre-line;
    overflow-wrap: anywhere;
    scrollbar-width: thin;
    -webkit-overflow-scrolling: touch;
}


/* ============================================================
   CTA
============================================================ */

.mpx-cta {
    margin-top: auto;
    padding: 16px;
    background: linear-gradient(135deg, #F0F5FF 0%, #F8F5FF 100%);
    border: 1px solid #E0E8F7;
    border-radius: 11px;
}

.mpx-cta-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
}

.mpx-cta-copy {
    min-width: 0;
}

.mpx-cta-title {
    margin-bottom: 4px;
    color: #263752;
    font-size: 12px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.mpx-cta-text {
    color: var(--mpx-muted);
    font-size: 10.5px;
    line-height: 1.6;
}

.mpx-cta-action {
    flex-shrink: 0;
}

.mpx-cta-button {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 16px;
    background: var(--mpx-blue);
    color: #fff;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s ease;
    -webkit-tap-highlight-color: transparent;
}

.mpx-cta-button:hover {
    background: var(--mpx-blue-dark);
    color: #fff;
    transform: translateY(-1px);
}

.mpx-cta-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 10.5px;
    font-weight: 700;
    white-space: nowrap;
}

.mpx-accepted {
    color: #148548;
    background: var(--mpx-green-light);
}

.mpx-time {
    color: var(--mpx-blue);
    background: var(--mpx-blue-light);
}

.mpx-pending {
    color: #B77700;
    background: var(--mpx-orange-light);
}


/* ============================================================
   ACTION BUTTONS
============================================================ */

.mpx-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 14px;
}

.mpx-action {
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 0 16px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
    transition: .2s ease;
    -webkit-tap-highlight-color: transparent;
}

.mpx-action-primary {
    background: var(--mpx-blue);
    color: #fff;
}

.mpx-action-primary:hover {
    background: var(--mpx-blue-dark);
    color: #fff;
}

.mpx-action-secondary {
    background: #fff;
    color: #526077;
    border: 1px solid #DCE3EE;
}

.mpx-action-secondary:hover {
    background: var(--mpx-blue-light);
    border-color: #D5E1F7;
    color: var(--mpx-blue);
}


/* ============================================================
   SIDEBAR
============================================================ */

.mpx-sidebar-body {
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.mpx-feature-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.mpx-feature {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    min-height: 50px;
}

.mpx-feature-icon {
    width: 31px;
    height: 31px;
    flex: 0 0 31px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: var(--mpx-blue-light);
    color: var(--mpx-blue);
    font-size: 10px;
}

.mpx-feature-content {
    min-width: 0;
}

.mpx-feature-title {
    display: block;
    margin-bottom: 3px;
    color: #263752;
    font-size: 11.5px;
    font-weight: 700;
}

.mpx-feature-text {
    display: block;
    color: var(--mpx-muted);
    font-size: 10.5px;
    line-height: 1.55;
}

.mpx-divider {
    width: 100%;
    height: 1px;
    background: var(--mpx-border);
    margin: 18px 0;
}

.mpx-process-title {
    margin-bottom: 13px;
    color: #263752;
    font-size: 12.5px;
    font-weight: 700;
}

.mpx-process-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.mpx-process {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.mpx-step {
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: var(--mpx-purple-light);
    color: var(--mpx-purple);
    font-size: 10px;
    font-weight: 800;
}

.mpx-process-copy {
    min-width: 0;
}

.mpx-process-name {
    display: block;
    margin-bottom: 3px;
    color: #263752;
    font-size: 11.5px;
    font-weight: 700;
}

.mpx-process-description {
    display: block;
    color: var(--mpx-muted);
    font-size: 10.5px;
    line-height: 1.55;
}


/* ============================================================
   RESPONSIVE — SMALL LAPTOP / TABLET LANDSCAPE
============================================================ */

@media (max-width: 1050px) {

    .mpx-main-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .mpx-card {
        height: auto;
    }

    .mpx-sidebar-body {
        display: block;
    }

    /* benefits go 2-across when the sidebar becomes full width */
    .mpx-feature-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 24px;
    }

    .mpx-hero-inner {
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 30px;
    }
}


/* ============================================================
   RESPONSIVE — TABLET
============================================================ */

@media (max-width: 850px) {

    .mpx-container {
        width: calc(100% - 28px);
        max-width: 720px;
    }

    .mpx-hero-inner {
        grid-template-columns: minmax(0, 1fr);
        min-height: 0;
        gap: 24px;
        padding: 32px;
    }

    .mpx-hero-stats {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .mpx-hero-stat {
        min-height: 72px;
    }

    .mpx-hero-stat:hover {
        transform: none;
    }

    /* info cards stack and grow to fit their text (no inner scrolling) */
    .mpx-info-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .mpx-info-card {
        height: auto;
        min-height: 0;
    }

    .mpx-info-text {
        overflow: visible;
    }
}


/* ============================================================
   RESPONSIVE — PHONES
============================================================ */

@media (max-width: 650px) {

    .mpx-page {
        padding-top: 14px;
        padding-bottom: calc(40px + env(safe-area-inset-bottom));
    }

    .mpx-container {
        width: calc(100% - 20px);
        padding-left: env(safe-area-inset-left);
        padding-right: env(safe-area-inset-right);
    }

    .mpx-hero {
        margin-bottom: 14px;
    }

    .mpx-hero-inner {
        padding: 24px 18px;
        gap: 20px;
    }

    .mpx-hero-badge {
        font-size: 12px;
        margin-bottom: 14px;
    }

    .mpx-hero-role {
        font-size: 14px;
    }

    .mpx-hero-description {
        font-size: 14px;
        margin-bottom: 20px;
    }

    .mpx-hero-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .mpx-btn {
        width: 100%;
        min-height: 48px;
        font-size: 13px;
    }

    .mpx-hero-stats {
        grid-template-columns: minmax(0, 1fr);
    }

    .mpx-hero-stat-value {
        font-size: 13.5px;
        white-space: normal;
        overflow: visible;
    }

    .mpx-hero-stat-label {
        font-size: 11.5px;
    }

    /* status bar stacks, link becomes a full-width button */
    .mpx-status {
        align-items: stretch;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 14px;
        padding: 14px;
    }

    .mpx-status-title {
        font-size: 13px;
    }

    .mpx-status-description {
        font-size: 12px;
    }

    .mpx-status-link {
        justify-content: center;
        min-height: 44px;
        padding: 0 14px;
        border-radius: 9px;
        background: var(--mpx-blue-light);
        font-size: 12.5px;
    }

    .mpx-main-grid {
        gap: 14px;
    }

    .mpx-card {
        border-radius: 14px;
    }

    .mpx-card-header {
        padding: 16px;
    }

    .mpx-card-heading {
        font-size: 14.5px;
    }

    .mpx-card-subtitle {
        font-size: 12px;
    }

    .mpx-card-body,
    .mpx-sidebar-body {
        padding: 16px;
    }

    /* stat tiles become compact rows: icon | number / label */
    .mpx-stat-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 10px;
    }

    .mpx-stat-card {
        height: auto;
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        grid-template-rows: auto auto;
        column-gap: 13px;
        row-gap: 2px;
        align-items: center;
        padding: 13px 14px;
    }

    .mpx-stat-card:hover {
        transform: none;
    }

    .mpx-stat-icon {
        grid-row: 1 / span 2;
        width: 38px;
        height: 38px;
        font-size: 13px;
    }

    .mpx-stat-number {
        font-size: 19px;
    }

    .mpx-stat-number-text {
        font-size: 14px;
    }

    .mpx-stat-label {
        font-size: 12px;
    }

    .mpx-info-card {
        padding: 14px;
    }

    .mpx-info-title {
        font-size: 12.5px;
    }

    .mpx-info-text {
        font-size: 12.5px;
    }

    .mpx-cta {
        padding: 15px;
    }

    .mpx-cta-content {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
    }

    .mpx-cta-action {
        width: 100%;
    }

    .mpx-cta-title {
        font-size: 13.5px;
    }

    .mpx-cta-text {
        font-size: 12px;
    }

    .mpx-cta-button,
    .mpx-cta-status {
        width: 100%;
        min-height: 46px;
        justify-content: center;
        font-size: 12.5px;
        white-space: normal;
        text-align: center;
    }

    .mpx-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .mpx-action {
        width: 100%;
        min-height: 48px;
        font-size: 12.5px;
    }

    /* sidebar content: single column, readable sizes */
    .mpx-feature-list {
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .mpx-feature-title,
    .mpx-process-name {
        font-size: 12.5px;
    }

    .mpx-feature-text,
    .mpx-process-description {
        font-size: 12px;
    }

    .mpx-process-title {
        font-size: 13.5px;
    }
}


/* ============================================================
   RESPONSIVE — SMALL PHONES
============================================================ */

@media (max-width: 420px) {

    .mpx-container {
        width: calc(100% - 16px);
    }

    .mpx-hero-inner {
        padding: 22px 16px;
    }

    .mpx-hero-title {
        font-size: 24px;
    }

    .mpx-card-header,
    .mpx-card-body,
    .mpx-sidebar-body {
        padding-left: 14px;
        padding-right: 14px;
    }
}


/* ============================================================
   TOUCH DEVICES — no sticky hover lift
============================================================ */

@media (hover: none) {

    .mpx-btn-primary:hover,
    .mpx-cta-button:hover,
    .mpx-hero-stat:hover,
    .mpx-stat-card:hover {
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {

    .mpx-page * {
        transition: none !important;
    }
}

</style>

<div class="mpx-page">


<div class="mpx-container">


    {{-- =====================================================
         HERO
    ====================================================== --}}

    <section class="mpx-hero">

        <div class="mpx-hero-inner">


            {{-- HERO CONTENT --}}

            <div class="mpx-hero-content">

                <div class="mpx-hero-badge">

                    <i class="fa-solid fa-user-tie"></i>

                    SkillConnect Mentor

                </div>


                <h1 class="mpx-hero-title">

                    {{ $mentor->name }}

                </h1>


                <span class="mpx-hero-role">

                    {{ $mentor->mentorRegistration->designation ?? 'Professional Mentor' }}

                    @if($mentor->mentorRegistration->company ?? null)

                        · {{ $mentor->mentorRegistration->company }}

                    @endif

                </span>


                <p class="mpx-hero-description">

                    Get to know {{ explode(' ', $mentor->name)[0] }}
                    before you reach out — their background,
                    focus areas and what it's like to work together.

                </p>


                <div class="mpx-hero-actions">


                    @if($activeMentorship)

                        <span class="mpx-btn mpx-btn-secondary mpx-btn-disabled">

                            <i class="fa-solid fa-circle-check"></i>

                            Your Active Mentor

                        </span>


                    @elseif($existingRequest)

                        <span class="mpx-btn mpx-btn-secondary mpx-btn-disabled">

                            <i class="fa-solid fa-hourglass-half"></i>

                            Request {{ ucfirst($existingRequest->status) }}

                        </span>


                    @else

                        <a
                            href="{{ route('employee.mentors.request', $mentor) }}"
                            class="mpx-btn mpx-btn-primary"
                        >

                            <i class="fa-solid fa-paper-plane"></i>

                            Request Mentorship

                        </a>

                    @endif


                    <a
                        href="{{ route('employee.mentors.index') }}"
                        class="mpx-btn mpx-btn-secondary"
                    >

                        <i class="fa-solid fa-arrow-left"></i>

                        Back to Mentors

                    </a>


                </div>

            </div>


            {{-- HERO STATISTICS --}}

            <div class="mpx-hero-stats">


                <div class="mpx-hero-stat">

                    <div class="mpx-hero-stat-icon mpx-icon-blue">

                        <i class="fa-solid fa-briefcase"></i>

                    </div>

                    <div class="mpx-hero-stat-text">

                        <span class="mpx-hero-stat-value">

                            {{ $mentor->mentorRegistration->years_of_experience ?? 0 }}
                            Years

                        </span>

                        <span class="mpx-hero-stat-label">

                            Professional experience

                        </span>

                    </div>

                </div>


                <div class="mpx-hero-stat">

                    <div class="mpx-hero-stat-icon mpx-icon-purple">

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div class="mpx-hero-stat-text">

                        <span class="mpx-hero-stat-value">

                            {{ $mentor->active_mentees_count }}
                            Mentees

                        </span>

                        <span class="mpx-hero-stat-label">

                            Currently mentoring

                        </span>

                    </div>

                </div>


                <div class="mpx-hero-stat">

                    <div class="mpx-hero-stat-icon mpx-icon-green">

                        <i class="fa-regular fa-clock"></i>

                    </div>

                    <div class="mpx-hero-stat-text">

                        <span class="mpx-hero-stat-value">

                            {{ $mentor->mentorRegistration->availability ?? '—' }}

                        </span>

                        <span class="mpx-hero-stat-label">

                            Availability

                        </span>

                    </div>

                </div>


            </div>

        </div>

    </section>


    {{-- =====================================================
         ACTIVE MENTOR STATUS
    ====================================================== --}}

    @if($activeMentorship)

        <div class="mpx-status">

            <div class="mpx-status-left">

                <div class="mpx-status-icon mpx-status-green">

                    <i class="fa-solid fa-check"></i>

                </div>

                <div class="mpx-status-content">

                    <span class="mpx-status-title">

                        This mentor is your active mentor

                    </span>

                    <span class="mpx-status-description">

                        You're currently connected and can schedule
                        sessions together.

                    </span>

                </div>

            </div>


            <a
                href="{{ route('employee.sessions.upcoming') }}"
                class="mpx-status-link"
            >

                View Sessions

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>


    @elseif($existingRequest && $existingRequest->status === 'time_suggested')

        <div class="mpx-status">

            <div class="mpx-status-left">

                <div class="mpx-status-icon mpx-status-orange">

                    <i class="fa-solid fa-clock"></i>

                </div>

                <div class="mpx-status-content">

                    <span class="mpx-status-title">

                        {{ $mentor->name }} suggested a new time

                    </span>

                    <span class="mpx-status-description">

                        Review and accept the suggested time from
                        "My Mentorship".

                    </span>

                </div>

            </div>


            <a
                href="{{ route('employee.mentorship.index') }}"
                class="mpx-status-link"
            >

                Review Request

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    @endif


    {{-- =====================================================
         MAIN GRID
    ====================================================== --}}

    <div class="mpx-main-grid">


        {{-- =================================================
             MAIN CARD
        ================================================== --}}

        <div class="mpx-card">


            <div class="mpx-card-header">

                <div class="mpx-card-heading">

                    <span class="mpx-card-heading-icon">

                        <i class="fa-solid fa-user"></i>

                    </span>

                    Mentor Overview

                </div>

                <p class="mpx-card-subtitle">

                    Get to know your potential mentor before
                    sending a request.

                </p>

            </div>


            <div class="mpx-card-body">


                {{-- =========================================
                     STATISTICS
                ========================================== --}}

                <div class="mpx-stat-grid">


                    <div class="mpx-stat-card">

                        <div class="mpx-stat-icon">

                            <i class="fa-solid fa-briefcase"></i>

                        </div>

                        <div class="mpx-stat-number">

                            {{ $mentor->mentorRegistration->years_of_experience ?? 0 }}

                        </div>

                        <div class="mpx-stat-label">

                            Years Experience

                        </div>

                    </div>


                    <div class="mpx-stat-card">

                        <div class="mpx-stat-icon">

                            <i class="fa-solid fa-users"></i>

                        </div>

                        <div class="mpx-stat-number">

                            {{ $mentor->active_mentees_count }}

                        </div>

                        <div class="mpx-stat-label">

                            Active Mentees

                        </div>

                    </div>


                    <div class="mpx-stat-card">

                        <div class="mpx-stat-icon">

                            <i class="fa-regular fa-clock"></i>

                        </div>

                        <div class="mpx-stat-number mpx-stat-number-text">

                            {{ $mentor->mentorRegistration->availability ?? '—' }}

                        </div>

                        <div class="mpx-stat-label">

                            Availability

                        </div>

                    </div>


                </div>


                {{-- =========================================
                     INFORMATION
                ========================================== --}}

                <div class="mpx-info-grid">


                    <div class="mpx-info-card">

                        <div class="mpx-info-title">

                            <i class="fa-solid fa-code"></i>

                            Skills & Expertise

                        </div>

                        <div class="mpx-info-text">

                            {{ $mentor->mentorRegistration->expertise ?? 'Not specified.' }}

                        </div>

                    </div>


                    <div class="mpx-info-card">

                        <div class="mpx-info-title">

                            <i class="fa-regular fa-user"></i>

                            About the Mentor

                        </div>

                        <div class="mpx-info-text">

                            {{ $mentor->mentorRegistration->bio ?? 'This mentor has not added a bio yet.' }}

                        </div>

                    </div>


                </div>


                {{-- =========================================
                     CTA
                ========================================== --}}

                <div class="mpx-cta">

                    <div class="mpx-cta-content">


                        <div class="mpx-cta-copy">

                            <div class="mpx-cta-title">

                                Ready to learn from {{ $mentor->name }}?

                            </div>

                            <div class="mpx-cta-text">

                                Send a mentorship request and share
                                your career goals, skills and
                                preferred schedule.

                            </div>

                        </div>


                        <div class="mpx-cta-action">


                            @if($activeMentorship)

                                <span class="mpx-cta-status mpx-accepted">

                                    <i class="fa-solid fa-circle-check"></i>

                                    Already your active mentor

                                </span>


                            @elseif($existingRequest)

                                @if($existingRequest->status === 'time_suggested')

                                    <span class="mpx-cta-status mpx-time">

                                        <i class="fa-solid fa-clock"></i>

                                        New time suggested

                                    </span>

                                @else

                                    <span class="mpx-cta-status mpx-pending">

                                        <i class="fa-solid fa-hourglass-half"></i>

                                        Request {{ ucfirst($existingRequest->status) }}

                                    </span>

                                @endif


                            @else

                                <a
                                    href="{{ route('employee.mentors.request', $mentor) }}"
                                    class="mpx-cta-button"
                                >

                                    <i class="fa-solid fa-paper-plane"></i>

                                    Request Mentorship

                                </a>

                            @endif


                        </div>

                    </div>

                </div>


                {{-- =========================================
                     ACTIONS
                ========================================== --}}

                <div class="mpx-actions">


                    @if(!$activeMentorship && !$existingRequest)

                        <a
                            href="{{ route('employee.mentors.request', $mentor) }}"
                            class="mpx-action mpx-action-primary"
                        >

                            <i class="fa-solid fa-paper-plane"></i>

                            Send Mentorship Request

                        </a>

                    @endif


                    <a
                        href="{{ route('employee.mentors.index') }}"
                        class="mpx-action mpx-action-secondary"
                    >

                        <i class="fa-solid fa-arrow-left"></i>

                        Back to Mentors

                    </a>


                </div>


            </div>

        </div>


        {{-- =================================================
             SIDEBAR CARD
        ================================================== --}}

        <div class="mpx-card">


            <div class="mpx-card-header">

                <div class="mpx-card-heading">

                    <span class="mpx-card-heading-icon mpx-card-heading-icon-purple">

                        <i class="fa-solid fa-star"></i>

                    </span>

                    Why Connect

                </div>

                <p class="mpx-card-subtitle">

                    What you'll get from this mentorship.

                </p>

            </div>


            <div class="mpx-sidebar-body">


                {{-- =========================================
                     BENEFITS
                ========================================== --}}

                <ul class="mpx-feature-list">


                    <li class="mpx-feature">

                        <div class="mpx-feature-icon">

                            <i class="fa-solid fa-bullseye"></i>

                        </div>

                        <div class="mpx-feature-content">

                            <span class="mpx-feature-title">

                                Goal-Based Guidance

                            </span>

                            <span class="mpx-feature-text">

                                Practical advice aligned with your
                                career goals and ambitions.

                            </span>

                        </div>

                    </li>


                    <li class="mpx-feature">

                        <div class="mpx-feature-icon">

                            <i class="fa-solid fa-laptop-code"></i>

                        </div>

                        <div class="mpx-feature-content">

                            <span class="mpx-feature-title">

                                Industry Experience

                            </span>

                            <span class="mpx-feature-text">

                                Learn from real-world technical
                                and industry experience.

                            </span>

                        </div>

                    </li>


                    <li class="mpx-feature">

                        <div class="mpx-feature-icon">

                            <i class="fa-solid fa-comments"></i>

                        </div>

                        <div class="mpx-feature-content">

                            <span class="mpx-feature-title">

                                Personal Mentoring

                            </span>

                            <span class="mpx-feature-text">

                                Discuss challenges, projects,
                                interviews and career decisions.

                            </span>

                        </div>

                    </li>


                    <li class="mpx-feature">

                        <div class="mpx-feature-icon">

                            <i class="fa-solid fa-chart-line"></i>

                        </div>

                        <div class="mpx-feature-content">

                            <span class="mpx-feature-title">

                                Career Growth

                            </span>

                            <span class="mpx-feature-text">

                                Build a clear action plan and
                                keep improving your skills.

                            </span>

                        </div>

                    </li>


                </ul>


                <div class="mpx-divider"></div>


                {{-- =========================================
                     PROCESS
                ========================================== --}}

                <div class="mpx-process-title">

                    Mentorship Process

                </div>


                <ul class="mpx-process-list">


                    <li class="mpx-process">

                        <div class="mpx-step">

                            1

                        </div>

                        <div class="mpx-process-copy">

                            <span class="mpx-process-name">

                                Send Request

                            </span>

                            <span class="mpx-process-description">

                                Tell the mentor about your goals
                                and expectations.

                            </span>

                        </div>

                    </li>


                    <li class="mpx-process">

                        <div class="mpx-step">

                            2

                        </div>

                        <div class="mpx-process-copy">

                            <span class="mpx-process-name">

                                Mentor Review

                            </span>

                            <span class="mpx-process-description">

                                The mentor reviews your request
                                and responds.

                            </span>

                        </div>

                    </li>


                    <li class="mpx-process">

                        <div class="mpx-step">

                            3

                        </div>

                        <div class="mpx-process-copy">

                            <span class="mpx-process-name">

                                Start Mentoring

                            </span>

                            <span class="mpx-process-description">

                                Once accepted, schedule and attend
                                your sessions.

                            </span>

                        </div>

                    </li>


                </ul>


            </div>

        </div>


    </div>


</div>


</div>

@endsection