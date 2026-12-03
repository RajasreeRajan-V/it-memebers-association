@extends('layouts.app')

@php
    $portal = 'employee';

    // Always define this before the days checkbox loop.
    $selectedDays = old('preferred_days', []);

    // Make sure it is always an array.
    if (!is_array($selectedDays)) {
        $selectedDays = [];
    }
@endphp

@section('title', 'Request Mentorship')

@section('content')

<style>
    /* =========================================================
       REQUEST MENTORSHIP
       Fully mobile responsive + iOS input-zoom fix.
       Everything is scoped under .request-page so these styles
       can no longer leak into the header / search bar.
    ========================================================= */

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .request-page {
        --mr-primary: #3376F2;
        --mr-primary-dark: #245ED1;
        --mr-purple: #7C4DFF;
        --mr-bg: #F6F8FC;
        --mr-card: #FFFFFF;
        --mr-text: #172033;
        --mr-muted: #6B7280;
        --mr-border: #E6EAF0;
        --mr-success: #16A34A;
        --mr-danger: #EF4444;
        --mr-shadow: 0 8px 28px rgba(31, 41, 55, 0.07);
    }

    .request-page,
    .request-page *,
    .request-page *::before,
    .request-page *::after {
        box-sizing: border-box;
    }

    /* =========================================================
       iOS / MOBILE ZOOM FIX (text fields, search field, select)
       iOS Safari zooms in when a focused field is < 16px.
       Applies to every field on touch-size screens, including
       the search bar in layouts.app.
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

    .request-page {
        width: 100%;
        max-width: 100%;
        min-height: 100vh;
        background: var(--mr-bg);
        padding: 34px 0 60px;
        overflow-x: clip;
    }

    .request-page-container {
        width: min(1320px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* =========================
       HERO
    ========================= */

    .request-page .request-hero {
        background: #FFFFFF;
        border: 1px solid var(--mr-border);
        border-radius: 24px;
        padding: 44px 46px;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: var(--mr-shadow);
    }

    .request-page .hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: minmax(0, 1.15fr) auto minmax(0, 1fr);
        gap: 30px;
        align-items: center;
    }

    .request-page .hero-left {
        min-width: 0;
    }

    .request-page .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #EAF1FF;
        color: var(--mr-primary);
        border: 1px solid #D9E6FF;
        padding: 7px 15px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .request-page .hero-title {
        font-size: clamp(26px, 3.4vw, 36px);
        line-height: 1.18;
        font-weight: 800;
        margin: 0 0 14px;
        letter-spacing: -0.6px;
        color: var(--mr-text);
        overflow-wrap: anywhere;
    }

    .request-page .hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--mr-primary), var(--mr-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        -webkit-text-fill-color: transparent;
    }

    .request-page .hero-text {
        margin: 0 0 26px;
        font-size: 15px;
        line-height: 1.75;
        color: var(--mr-muted);
        max-width: 480px;
    }

    .request-page .hero-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .request-page .hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 46px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        padding: 12px 22px;
        border-radius: 12px;
        transition: 0.2s ease;
        border: 1px solid transparent;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
    }

    .request-page .hero-btn-primary {
        background: var(--mr-primary);
        color: #fff;
        box-shadow: 0 10px 22px rgba(51,118,242,0.24);
    }

    .request-page .hero-btn-primary:hover {
        background: var(--mr-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .request-page .hero-btn-outline {
        background: #fff;
        color: var(--mr-text);
        border-color: #DDE3EC;
    }

    .request-page .hero-btn-outline:hover {
        border-color: var(--mr-primary);
        color: var(--mr-primary);
    }

    /* -- illustration -- */

    .request-page .hero-visual {
        position: relative;
        width: 170px;
        height: 190px;
        flex-shrink: 0;
        margin: 0 auto;
    }

    .request-page .hero-visual-circle {
        position: absolute;
        top: 0;
        left: 10px;
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, #EAF1FF, #F3EEFF);
    }

    .request-page .hero-visual-card {
        position: absolute;
        left: 34px;
        top: 46px;
        width: 108px;
        height: 130px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 14px 30px rgba(31,41,55,0.13);
        padding: 16px 14px;
    }

    .request-page .hero-visual-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #DCE8FF;
        margin-bottom: 12px;
    }

    .request-page .hero-visual-line {
        height: 6px;
        border-radius: 4px;
        background: #EEF1F6;
        margin-bottom: 8px;
    }

    .request-page .hero-visual-line.w-80 { width: 80%; }
    .request-page .hero-visual-line.w-60 { width: 60%; }
    .request-page .hero-visual-line.w-40 { width: 40%; }

    .request-page .hero-visual-badge {
        position: absolute;
        right: -8px;
        bottom: 6px;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--mr-primary);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        border: 4px solid #fff;
        box-shadow: 0 8px 16px rgba(51,118,242,0.30);
    }

    .request-page .hero-visual-check {
        position: absolute;
        top: -6px;
        right: 10px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #E9FBF0;
        border: 1px solid #CFF5DC;
        color: var(--mr-success);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .request-page .hero-features {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .request-page .hero-feature-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 0;
    }

    .request-page .hero-feature-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .request-page .hero-feature-icon.icon-blue { background: #EAF1FF; color: var(--mr-primary); }
    .request-page .hero-feature-icon.icon-purple { background: #F3EEFF; color: var(--mr-purple); }
    .request-page .hero-feature-icon.icon-green { background: #E9FBF0; color: var(--mr-success); }

    .request-page .hero-feature-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--mr-text);
        margin-bottom: 2px;
    }

    .request-page .hero-feature-text {
        font-size: 12px;
        color: var(--mr-muted);
        line-height: 1.5;
    }

    /* =========================
       MAIN LAYOUT
    ========================= */

    .request-page .request-layout {
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }

    .request-page .request-layout > * {
        min-width: 0;
    }

    /* =========================
       MENTOR CARD
    ========================= */

    .request-page .mentor-card {
        background: #fff;
        border: 1px solid var(--mr-border);
        border-radius: 18px;
        padding: 22px;
        box-shadow: var(--mr-shadow);
        position: sticky;
        top: 20px;
    }

    .request-page .mentor-card-label {
        color: var(--mr-muted);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .request-page .mentor-profile {
        text-align: center;
    }

    .request-page .mentor-avatar-large {
        width: 78px;
        height: 78px;
        margin: 0 auto 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 22px;
        background: linear-gradient(135deg, #3376F2, #7C4DFF);
        color: #fff;
        font-size: 28px;
        font-weight: 800;
        box-shadow: 0 10px 25px rgba(51,118,242,.2);
    }

    .request-page .mentor-name-large {
        color: var(--mr-text);
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .request-page .mentor-designation {
        color: var(--mr-muted);
        font-size: 12px;
        line-height: 1.5;
        margin-bottom: 14px;
    }

    .request-page .mentor-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #ECFDF3;
        color: var(--mr-success);
        border: 1px solid #CFF5DC;
        font-size: 10px;
        font-weight: 700;
    }

    .request-page .mentor-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .request-page .mentor-divider {
        height: 1px;
        background: var(--mr-border);
        margin: 20px 0;
    }

    .request-page .mentor-info {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
    }

    .request-page .mentor-info:last-of-type {
        margin-bottom: 0;
    }

    .request-page .mentor-info-icon {
        width: 32px;
        height: 32px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #EEF4FF;
        color: var(--mr-primary);
        font-size: 12px;
    }

    .request-page .mentor-info-title {
        color: var(--mr-text);
        font-size: 11.5px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .request-page .mentor-info-text {
        color: var(--mr-muted);
        font-size: 11.5px;
        line-height: 1.5;
    }

    .request-page .mentor-profile-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        min-height: 44px;
        margin-top: 18px;
        padding: 10px;
        border-radius: 10px;
        background: #EEF4FF;
        border: 1px solid #DCE8FF;
        color: var(--mr-primary);
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .request-page .mentor-profile-link:hover {
        background: var(--mr-primary);
        color: #fff;
    }

    /* =========================
       FORM CARD
    ========================= */

    .request-page .request-form-card {
        background: #fff;
        border: 1px solid var(--mr-border);
        border-radius: 20px;
        box-shadow: var(--mr-shadow);
        overflow: hidden;
        scroll-margin-top: 16px;
    }

    .request-page .form-header {
        padding: 22px;
        border-bottom: 1px solid var(--mr-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .request-page .form-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .request-page .form-header-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #EEF4FF;
        color: var(--mr-primary);
        font-size: 15px;
        flex-shrink: 0;
    }

    .request-page .form-header-title {
        color: var(--mr-text);
        font-size: 16px;
        font-weight: 700;
    }

    .request-page .form-header-subtitle {
        color: var(--mr-muted);
        font-size: 12px;
        margin-top: 3px;
        line-height: 1.5;
    }

    .request-page .form-step {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 999px;
        background: #EEF4FF;
        color: var(--mr-primary);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* =========================
       FORM
    ========================= */

    .request-page .request-form {
        padding: 25px;
    }

    .request-page .form-section {
        margin-bottom: 27px;
    }

    .request-page .form-section:last-of-type {
        margin-bottom: 0;
    }

    .request-page .section-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-bottom: 13px;
        margin-bottom: 17px;
        border-bottom: 1px solid #F0F2F7;
    }

    .request-page .section-number {
        width: 27px;
        height: 27px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: linear-gradient(135deg, #3376F2, #7C4DFF);
        color: #fff;
        font-size: 10px;
        font-weight: 800;
    }

    .request-page .section-title {
        color: var(--mr-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .request-page .section-description {
        color: var(--mr-muted);
        font-size: 11.5px;
        margin-top: 2px;
        line-height: 1.5;
    }

    .request-page .form-group {
        margin-bottom: 17px;
        min-width: 0;
    }

    .request-page .form-group:last-child {
        margin-bottom: 0;
    }

    .request-page .form-group > label {
        display: block;
        color: #354157;
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .request-page .optional-label {
        color: #9AA4B5;
        font-weight: 500;
        font-size: 10.5px;
        margin-left: 4px;
    }

    .request-page .form-control {
        display: block;
        width: 100%;
        max-width: 100%;
        min-height: 46px;
        padding: 12px 13px;
        border: 1px solid var(--mr-border);
        border-radius: 10px;
        background: #FBFCFE;
        color: var(--mr-text);
        font-family: inherit;
        font-size: 14px;
        line-height: 1.4;
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
        -webkit-appearance: none;
        appearance: none;
    }

    .request-page .form-control::placeholder {
        color: #A8B0BF;
    }

    .request-page .form-control:hover {
        border-color: #CBD5E6;
    }

    .request-page .form-control:focus {
        border-color: var(--mr-primary);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(51,118,242,.10);
    }

    .request-page textarea.form-control {
        min-height: 110px;
        resize: vertical;
        line-height: 1.6;
    }

    .request-page .form-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 15px;
    }

    /* =========================
       DAYS
    ========================= */

    .request-page .days-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .request-page .day-option {
        position: relative;
    }

    .request-page .day-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .request-page .day-option label {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 48px;
        min-height: 40px;
        padding: 9px 11px;
        border: 1px solid var(--mr-border);
        border-radius: 9px;
        background: #FBFCFE;
        color: #647086;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
        -webkit-tap-highlight-color: transparent;
        user-select: none;
    }

    .request-page .day-option label:hover {
        border-color: #B8CAEE;
        color: var(--mr-primary);
    }

    .request-page .day-option input:checked + label {
        background: #EEF4FF;
        border-color: var(--mr-primary);
        color: var(--mr-primary);
        box-shadow: 0 3px 10px rgba(51,118,242,.10);
    }

    .request-page .day-option input:focus-visible + label,
    .request-page .frequency-option input:focus-visible + label {
        outline: 2px solid var(--mr-primary);
        outline-offset: 2px;
    }

    /* =========================
       FREQUENCY
    ========================= */

    .request-page .frequency-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 9px;
    }

    .request-page .frequency-option {
        position: relative;
    }

    .request-page .frequency-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .request-page .frequency-option label {
        display: block;
        height: 100%;
        padding: 12px;
        border: 1px solid var(--mr-border);
        border-radius: 10px;
        background: #FBFCFE;
        cursor: pointer;
        transition: .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .request-page .frequency-option label:hover {
        border-color: #B8CAEE;
    }

    .request-page .frequency-name {
        display: block;
        color: #4A566B;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .request-page .frequency-description {
        display: block;
        color: #929BAA;
        font-size: 10.5px;
    }

    .request-page .frequency-option input:checked + label {
        background: #EEF4FF;
        border-color: var(--mr-primary);
    }

    .request-page .frequency-option input:checked + label .frequency-name {
        color: var(--mr-primary);
    }

    /* =========================
       HELPERS / ERRORS
    ========================= */

    .request-page .field-helper {
        color: #8C96A7;
        font-size: 11px;
        line-height: 1.5;
        margin-top: 5px;
    }

    .request-page .field-error {
        color: var(--mr-danger);
        font-size: 11px;
        margin-top: 5px;
    }

    .request-page .form-control.is-error {
        border-color: var(--mr-danger);
    }

    .request-page .request-alert {
        margin: 20px 25px 0;
        padding: 13px 15px;
        border-radius: 11px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #B42318;
        font-size: 12px;
        line-height: 1.5;
    }

    .request-page .request-alert ul {
        margin: 6px 0 0 18px;
        padding: 0;
    }

    /* =========================
       FOOTER
    ========================= */

    .request-page .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding-top: 21px;
        margin-top: 25px;
        border-top: 1px solid var(--mr-border);
    }

    .request-page .privacy-note {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        color: #8A94A6;
        font-size: 11px;
        line-height: 1.5;
        max-width: 320px;
    }

    .request-page .privacy-note i {
        color: var(--mr-success);
        margin-top: 2px;
    }

    .request-page .form-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .request-page .btn-request,
    .request-page .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        border-radius: 10px;
        text-decoration: none;
        font-family: inherit;
        cursor: pointer;
        transition: .2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .request-page .btn-request {
        padding: 12px 18px;
        border: 0;
        background: var(--mr-primary);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .request-page .btn-request:hover {
        background: var(--mr-primary-dark);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(51,118,242,.20);
    }

    .request-page .btn-cancel {
        padding: 11px 16px;
        border: 1px solid var(--mr-border);
        background: #fff;
        color: #647086;
        font-size: 12px;
        font-weight: 700;
    }

    .request-page .btn-cancel:hover {
        background: #F7F9FC;
        color: var(--mr-text);
    }

    /* =========================================================
       RESPONSIVE — SMALL LAPTOP / TABLET LANDSCAPE
    ========================================================= */

    @media (max-width: 1100px) {

        .request-page .request-hero {
            padding: 36px 34px;
        }

        .request-page .hero-grid {
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 28px;
        }

        /* feature list drops to its own full-width row, 3 across */
        .request-page .hero-features {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            padding-top: 24px;
            border-top: 1px solid var(--mr-border);
        }
    }

    /* =========================================================
       RESPONSIVE — TABLET
    ========================================================= */

    @media (max-width: 900px) {

        .request-page .request-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .request-page .mentor-card {
            position: static;
        }

        .request-page .mentor-profile {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            text-align: left;
            align-items: center;
            column-gap: 15px;
        }

        .request-page .mentor-avatar-large {
            grid-row: span 3;
            margin: 0;
        }

        .request-page .mentor-designation {
            margin-bottom: 8px;
        }

        .request-page .mentor-status {
            justify-self: start;
        }

        /* the 3 benefit blocks sit side by side */
        .request-page .mentor-divider {
            margin: 18px 0;
        }

        .request-page .mentor-info {
            display: inline-flex;
            width: calc(33.333% - 8px);
            vertical-align: top;
            margin-bottom: 0;
        }
    }

    /* =========================================================
       RESPONSIVE — LARGE PHONES / SMALL TABLETS
    ========================================================= */

    @media (max-width: 768px) {

        .request-page {
            padding: 20px 0 calc(40px + env(safe-area-inset-bottom));
        }

        .request-page-container {
            width: calc(100% - 24px);
            padding-left: env(safe-area-inset-left);
            padding-right: env(safe-area-inset-right);
        }

        .request-page .request-hero {
            padding: 28px 22px;
            border-radius: 19px;
            margin-bottom: 20px;
        }

        .request-page .hero-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 22px;
        }

        .request-page .hero-visual {
            margin: 0;
        }

        .request-page .hero-text {
            font-size: 14px;
            margin-bottom: 22px;
        }

        .request-page .hero-features {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            padding-top: 20px;
        }

        /* mentor benefits stack, since the card is narrow now */
        .request-page .mentor-info {
            display: flex;
            width: 100%;
            margin-bottom: 14px;
        }

        .request-page .mentor-info:last-of-type {
            margin-bottom: 0;
        }
    }

    /* =========================================================
       RESPONSIVE — PHONES
    ========================================================= */

    @media (max-width: 650px) {

        .request-page .request-hero {
            padding: 24px 18px;
        }

        .request-page .hero-badge {
            font-size: 12px;
            padding: 6px 13px;
            margin-bottom: 14px;
        }

        .request-page .hero-actions {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
        }

        .request-page .hero-btn {
            width: 100%;
        }

        /* hero feature list + mentor benefit blocks repeat the same
           messages, so they're dropped on phones to get you to the
           form faster */
        .request-page .hero-features,
        .request-page .mentor-divider,
        .request-page .mentor-info {
            display: none;
        }

        .request-page .mentor-card {
            padding: 18px;
            border-radius: 16px;
        }

        .request-page .mentor-avatar-large {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            font-size: 24px;
        }

        .request-page .mentor-name-large {
            font-size: 16px;
        }

        .request-page .request-form-card {
            border-radius: 16px;
        }

        .request-page .form-header {
            padding: 17px;
            flex-direction: column;
            align-items: flex-start;
        }

        .request-page .form-step {
            display: none;
        }

        .request-page .request-alert {
            margin: 16px 17px 0;
        }

        .request-page .request-form {
            padding: 18px 17px 22px;
        }

        .request-page .form-section {
            margin-bottom: 24px;
        }

        .request-page .form-row {
            grid-template-columns: minmax(0, 1fr);
            gap: 0;
        }

        .request-page .form-row > .form-group {
            margin-bottom: 17px;
        }

        .request-page .form-row > .form-group:last-child {
            margin-bottom: 0;
        }

        .request-page .form-control {
            min-height: 50px;
            padding: 13px 14px;
        }

        /* frequency options become a stacked list */
        .request-page .frequency-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .request-page .frequency-option label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px;
            min-height: 52px;
        }

        .request-page .frequency-name {
            font-size: 13px;
            margin-bottom: 0;
        }

        .request-page .frequency-description {
            font-size: 11.5px;
            text-align: right;
        }

        /* days: even tiles that fill the row */
        .request-page .days-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
        }

        .request-page .day-option label {
            width: 100%;
            min-height: 46px;
            font-size: 13px;
        }

        /* footer: stacked, send button first */
        .request-page .form-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 16px;
        }

        .request-page .privacy-note {
            max-width: none;
            order: 2;
        }

        .request-page .form-actions {
            order: 1;
            width: 100%;
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .request-page .btn-request,
        .request-page .btn-cancel {
            width: 100%;
            min-height: 50px;
            font-size: 13.5px;
        }
    }

    /* =========================================================
       RESPONSIVE — SMALL PHONES
    ========================================================= */

    @media (max-width: 420px) {

        .request-page-container {
            width: calc(100% - 20px);
        }

        .request-page .request-hero {
            padding: 22px 16px;
        }

        .request-page .hero-title {
            font-size: 25px;
        }

        .request-page .hero-visual {
            display: none;
        }

        .request-page .form-header-icon {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }

        .request-page .form-header-title {
            font-size: 15px;
        }

        .request-page .days-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 6px;
        }

        .request-page .section-description {
            font-size: 11px;
        }
    }

    /* =========================================================
       TOUCH DEVICES — no sticky hover lift
    ========================================================= */

    @media (hover: none) {

        .request-page .hero-btn-primary:hover,
        .request-page .btn-request:hover {
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .request-page * {
            transition: none !important;
        }
    }
</style>


<div class="request-page">

    <div class="request-page-container">

        {{-- =====================================================
             HERO
        ====================================================== --}}
        <div class="request-hero">

            <div class="hero-grid">

                {{-- LEFT: copy + actions --}}
                <div class="hero-left">

                    <div class="hero-badge">
                        <i class="fa-solid fa-user-graduate"></i>
                        Employee Mentorship
                    </div>

                    <h1 class="hero-title">
                        Start Your
                        <span>Mentorship Journey</span>
                    </h1>

                    <p class="hero-text">
                        Tell your mentor about your goals, current skills and
                        preferred schedule. A clear request helps your mentor
                        understand how they can support your growth.
                    </p>

                    <div class="hero-actions">

                        <a href="#request-form" class="hero-btn hero-btn-primary">
                            <i class="fa-solid fa-paper-plane"></i>
                            Send Request
                        </a>

                        <a href="{{ route('employee.mentors.show', $mentor) }}" class="hero-btn hero-btn-outline">
                            <i class="fa-solid fa-user"></i>
                            View Mentor Profile
                        </a>

                    </div>

                </div>

                {{-- CENTER: illustration --}}
                <div class="hero-visual">
                    <div class="hero-visual-circle"></div>

                    <div class="hero-visual-card">
                        <div class="hero-visual-dot"></div>
                        <div class="hero-visual-line w-80"></div>
                        <div class="hero-visual-line w-60"></div>
                        <div class="hero-visual-line w-40"></div>
                    </div>

                    <div class="hero-visual-badge">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>

                    <div class="hero-visual-check">
                        <i class="fa-solid fa-check"></i>
                    </div>
                </div>

                {{-- RIGHT: feature list --}}
                <div class="hero-features">

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon icon-blue">
                            <i class="fa-solid fa-bullseye"></i>
                        </div>
                        <div>
                            <div class="hero-feature-title">Personalized Guidance</div>
                            <div class="hero-feature-text">Based on your goals and interests</div>
                        </div>
                    </div>

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon icon-purple">
                            <i class="fa-regular fa-calendar"></i>
                        </div>
                        <div>
                            <div class="hero-feature-title">Flexible Sessions</div>
                            <div class="hero-feature-text">Share your preferred days and frequency</div>
                        </div>
                    </div>

                    <div class="hero-feature-item">
                        <div class="hero-feature-icon icon-green">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div>
                            <div class="hero-feature-title">Meaningful Conversations</div>
                            <div class="hero-feature-text">Discuss challenges, questions and plans</div>
                        </div>
                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             MAIN LAYOUT
        ====================================================== --}}
        <div class="request-layout">

            {{-- =========================
                 MENTOR INFORMATION
            ========================== --}}

            <aside class="mentor-card">

                <div class="mentor-card-label">
                    You're requesting mentorship from
                </div>

                <div class="mentor-profile">

                    <div class="mentor-avatar-large">
                        {{ strtoupper(substr($mentor->name ?? 'M', 0, 1)) }}
                    </div>

                    <div class="mentor-name-large">
                        {{ $mentor->name }}
                    </div>

                    <div class="mentor-designation">
                        {{ $mentor->mentorRegistration->designation ?? 'Mentor' }}
                    </div>

                    <div class="mentor-status">
                        <span class="mentor-status-dot"></span>
                        Available for Mentorship
                    </div>

                </div>

                <div class="mentor-divider"></div>

                <div class="mentor-info">

                    <div class="mentor-info-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <div>
                        <div class="mentor-info-title">
                            Personalized Guidance
                        </div>

                        <div class="mentor-info-text">
                            Get guidance based on your goals and career interests.
                        </div>
                    </div>

                </div>

                <div class="mentor-info">

                    <div class="mentor-info-icon">
                        <i class="fa-regular fa-calendar"></i>
                    </div>

                    <div>
                        <div class="mentor-info-title">
                            Flexible Sessions
                        </div>

                        <div class="mentor-info-text">
                            Share your preferred days and frequency.
                        </div>
                    </div>

                </div>

                <div class="mentor-info">

                    <div class="mentor-info-icon">
                        <i class="fa-solid fa-comments"></i>
                    </div>

                    <div>
                        <div class="mentor-info-title">
                            Meaningful Conversations
                        </div>

                        <div class="mentor-info-text">
                            Discuss your challenges, questions and career plans.
                        </div>
                    </div>

                </div>

                <a href="{{ route('employee.mentors.show', $mentor) }}"
                   class="mentor-profile-link">

                    View Mentor Profile

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </aside>


            {{-- =========================
                 REQUEST FORM
            ========================== --}}

            <div class="request-form-card" id="request-form">

                <div class="form-header">

                    <div class="form-header-left">

                        <div class="form-header-icon">
                            <i class="fa-solid fa-paper-plane"></i>
                        </div>

                        <div>

                            <div class="form-header-title">
                                Mentorship Request
                            </div>

                            <div class="form-header-subtitle">
                                Share a few details so your mentor can understand your needs
                            </div>

                        </div>

                    </div>

                    <div class="form-step">
                        <i class="fa-solid fa-list-check"></i>
                        Request Form
                    </div>

                </div>


                {{-- Validation error --}}

                @if($errors->any())

                    <div class="request-alert">

                        <strong>Please check the following:</strong>

                        <ul>

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form
                    method="POST"
                    action="{{ route('employee.mentors.request.store', $mentor) }}"
                    class="request-form"
                >

                    @csrf


                    {{-- =========================
                         SECTION 01
                    ========================== --}}

                    <div class="form-section">

                        <div class="section-heading">

                            <div class="section-number">
                                01
                            </div>

                            <div>

                                <div class="section-title">
                                    Your Career Goal
                                </div>

                                <div class="section-description">
                                    Tell your mentor what you want to achieve.
                                </div>

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="career_goal">
                                Career Goal
                            </label>

                            <input
                                type="text"
                                id="career_goal"
                                name="career_goal"
                                class="form-control @error('career_goal') is-error @enderror"
                                placeholder="e.g. Become a backend engineer"
                                value="{{ old('career_goal') }}"
                                required
                            >

                            @error('career_goal')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="field-helper">
                                Be specific about the career direction you're working toward.
                            </div>

                        </div>


                        <div class="form-group">

                            <label for="goal">
                                Purpose / What do you want guidance on?
                            </label>

                            <textarea
                                id="goal"
                                name="goal"
                                class="form-control @error('goal') is-error @enderror"
                                placeholder="Describe what you're hoping to get out of this mentorship..."
                                required
                            >{{ old('goal') }}</textarea>

                            @error('goal')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- =========================
                         SECTION 02
                    ========================== --}}

                    <div class="form-section">

                        <div class="section-heading">

                            <div class="section-number">
                                02
                            </div>

                            <div>

                                <div class="section-title">
                                    Your Current Skills
                                </div>

                                <div class="section-description">
                                    Help your mentor understand your current level.
                                </div>

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="current_skills">

                                Current Skills

                                <span class="optional-label">
                                    Optional
                                </span>

                            </label>

                            <input
                                type="text"
                                id="current_skills"
                                name="current_skills"
                                class="form-control"
                                placeholder="e.g. PHP, Laravel, MySQL, REST APIs"
                                value="{{ old('current_skills') }}"
                            >

                            <div class="field-helper">
                                Add technologies, tools, certifications or other relevant skills.
                            </div>

                        </div>

                    </div>


                    {{-- =========================
                         SECTION 03
                    ========================== --}}

                    <div class="form-section">

                        <div class="section-heading">

                            <div class="section-number">
                                03
                            </div>

                            <div>

                                <div class="section-title">
                                    Preferred Schedule
                                </div>

                                <div class="section-description">
                                    Let your mentor know when you prefer to connect.
                                </div>

                            </div>

                        </div>


                        {{-- FREQUENCY --}}

                        <div class="form-group">

                            <label>
                                Preferred Frequency
                            </label>

                            <div class="frequency-grid">

                                <div class="frequency-option">

                                    <input
                                        type="radio"
                                        id="frequency_weekly"
                                        name="frequency"
                                        value="weekly"
                                        {{ old('frequency', 'weekly') === 'weekly' ? 'checked' : '' }}
                                        required
                                    >

                                    <label for="frequency_weekly">

                                        <span class="frequency-name">
                                            Weekly
                                        </span>

                                        <span class="frequency-description">
                                            Once every week
                                        </span>

                                    </label>

                                </div>


                                <div class="frequency-option">

                                    <input
                                        type="radio"
                                        id="frequency_biweekly"
                                        name="frequency"
                                        value="biweekly"
                                        {{ old('frequency') === 'biweekly' ? 'checked' : '' }}
                                    >

                                    <label for="frequency_biweekly">

                                        <span class="frequency-name">
                                            Biweekly
                                        </span>

                                        <span class="frequency-description">
                                            Every two weeks
                                        </span>

                                    </label>

                                </div>


                                <div class="frequency-option">

                                    <input
                                        type="radio"
                                        id="frequency_monthly"
                                        name="frequency"
                                        value="monthly"
                                        {{ old('frequency') === 'monthly' ? 'checked' : '' }}
                                    >

                                    <label for="frequency_monthly">

                                        <span class="frequency-name">
                                            Monthly
                                        </span>

                                        <span class="frequency-description">
                                            Once every month
                                        </span>

                                    </label>

                                </div>

                            </div>

                            @error('frequency')
                                <div class="field-error">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        <div class="form-row">

                            {{-- PREFERRED TIME --}}

                            <div class="form-group">

                                <label for="preferred_time">

                                    Preferred Time

                                    <span class="optional-label">
                                        Optional
                                    </span>

                                </label>

                                <input
                                    type="text"
                                    id="preferred_time"
                                    name="preferred_time"
                                    class="form-control"
                                    placeholder="e.g. Weekday evenings"
                                    value="{{ old('preferred_time') }}"
                                >

                            </div>


                            {{-- PREFERRED DAYS --}}

                            <div class="form-group">

                                <label>
                                    Preferred Days

                                    <span class="optional-label">
                                        Optional
                                    </span>
                                </label>

                                <div class="days-grid">

                                    @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)

                                        <div class="day-option">

                                            <input
                                                type="checkbox"
                                                id="day_{{ strtolower($day) }}"
                                                name="preferred_days[]"
                                                value="{{ $day }}"
                                                {{ in_array($day, $selectedDays, true) ? 'checked' : '' }}
                                            >

                                            <label for="day_{{ strtolower($day) }}">
                                                {{ $day }}
                                            </label>

                                        </div>

                                    @endforeach

                                </div>

                                @error('preferred_days')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @error('preferred_days.*')
                                    <div class="field-error">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- =========================
                         SECTION 04
                    ========================== --}}

                    <div class="form-section">

                        <div class="section-heading">

                            <div class="section-number">
                                04
                            </div>

                            <div>

                                <div class="section-title">
                                    Message to Your Mentor
                                </div>

                                <div class="section-description">
                                    Introduce yourself and tell your mentor anything else they should know.
                                </div>

                            </div>

                        </div>


                        <div class="form-group">

                            <label for="message">

                                Personal Message

                                <span class="optional-label">
                                    Optional
                                </span>

                            </label>

                            <textarea
                                id="message"
                                name="message"
                                class="form-control"
                                placeholder="Hi {{ $mentor->name }}, I'm interested in mentorship because..."
                            >{{ old('message') }}</textarea>

                        </div>

                    </div>


                    {{-- =========================
                         FOOTER
                    ========================== --}}

                    <div class="form-footer">

                        <div class="privacy-note">

                            <i class="fa-solid fa-shield-halved"></i>

                            <span>
                                Your information will be shared with
                                <strong>{{ $mentor->name }}</strong>
                                to help them understand your mentorship needs.
                            </span>

                        </div>


                        <div class="form-actions">

                            <a
                                href="{{ route('employee.mentors.show', $mentor) }}"
                                class="btn-cancel"
                            >
                                <i class="fa-solid fa-arrow-left"></i>
                                Cancel
                            </a>


                            <button
                                type="submit"
                                class="btn-request"
                            >
                                <i class="fa-solid fa-paper-plane"></i>
                                Send Mentorship Request
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection