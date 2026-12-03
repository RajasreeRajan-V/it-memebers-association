{{-- resources/views/students/resume/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Resume Feedback')

@section('content')

<style>
    /* =========================================================
       TECH LEADERS NETWORK - STUDENT RESUME FEEDBACK
    ========================================================== */

    :root {
        --rf-primary: #3376F2;
        --rf-primary-dark: #245ED1;
        --rf-purple: #7C4DFF;
        --rf-green: #16A34A;
        --rf-amber: #B77908;
        --rf-red: #DC2626;
        --rf-bg: #F6F8FC;
        --rf-text: #172033;
        --rf-muted: #667085;
        --rf-border: #E5EAF2;
        --rf-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    html { scroll-behavior: smooth; }

    .rf-page,
    .rf-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .rf-page {
        background: var(--rf-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
    }

    .rf-page a { text-decoration: none; }
    .rf-page button { font-family: inherit; }

    /* =========================================================
       HERO
    ========================================================== */

    .rf-hero {
        position: relative;
        overflow: hidden;
        margin-bottom: 22px;
        padding: 40px 46px;
        border: 1px solid #DCE7FB;
        border-radius: 24px;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%);
        box-shadow: var(--rf-shadow);
    }

    .rf-hero::after {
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

    .rf-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        gap: 40px;
        align-items: center;
    }

    .rf-hero-content { min-width: 0; }

    .rf-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        padding: 6px 14px;
        border: 1px solid #D9E6FF;
        border-radius: 999px;
        background: #fff;
        color: var(--rf-primary);
        font-size: 12px;
        font-weight: 700;
    }

    .rf-hero-title {
        margin: 0 0 14px;
        color: var(--rf-text);
        font-size: 38px;
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.6px;
    }

    .rf-hero-title span {
        display: block;
        background: linear-gradient(90deg, var(--rf-primary), var(--rf-purple));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .rf-hero-description {
        max-width: 460px;
        margin: 0 0 22px;
        color: var(--rf-muted);
        font-size: 14.5px;
        line-height: 1.75;
    }

    /* buttons always stay in ONE row */
    .rf-hero-actions {
        display: flex;
        flex-direction: row;
        align-items: center;
        flex-wrap: nowrap;
        gap: 12px;
    }

    .rf-hero-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: 13.5px;
        font-weight: 700;
        white-space: nowrap;
        transition: .2s ease;
    }

    .rf-hero-btn.primary {
        background: var(--rf-primary);
        color: #fff;
        box-shadow: 0 10px 22px rgba(51, 118, 242, .24);
    }

    .rf-hero-btn.primary:hover {
        background: var(--rf-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .rf-hero-btn.outline {
        background: #fff;
        border-color: var(--rf-primary);
        color: var(--rf-primary);
    }

    .rf-hero-btn.outline i { color: var(--rf-primary); }

    .rf-hero-btn.outline:hover {
        background: var(--rf-primary);
        border-color: var(--rf-primary);
        color: #fff;
        transform: translateY(-1px);
    }

    .rf-hero-btn.outline:hover i { color: #fff; }

    /* ---------- hero image ---------- */

    .rf-hero-visual {
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
        align-self: center;
        transform: translateX(70px);
    }

    .rf-hero-photo {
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

    .rf-features {
        justify-self: end;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .rf-feature {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .rf-feature-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex-shrink: 0;
        border-radius: 50%;
        font-size: 17px;
    }

    .rf-feature-icon.blue   { background: #DDE9FF; color: var(--rf-primary); }
    .rf-feature-icon.purple { background: #E9E1FF; color: var(--rf-purple); }
    .rf-feature-icon.amber  { background: #FFF2DF; color: #EC9A31; }

    .rf-feature-title {
        margin-bottom: 2px;
        color: var(--rf-text);
        font-size: 13.5px;
        font-weight: 700;
    }

    .rf-feature-text {
        color: var(--rf-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       STATS
    ========================================================== */

    .rf-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .rf-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border: 1px solid var(--rf-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--rf-shadow);
    }

    .rf-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #EAF1FF;
        color: var(--rf-primary);
        font-size: 18px;
    }

    .rf-stat-icon.amber  { background: #FFF7E8; color: var(--rf-amber); }
    .rf-stat-icon.purple { background: #EEE8FF; color: var(--rf-purple); }
    .rf-stat-icon.green  { background: #DDF5E6; color: var(--rf-green); }

    .rf-stat-value {
        margin-bottom: 3px;
        color: var(--rf-text);
        font-size: 22px;
        line-height: 1;
        font-weight: 700;
    }

    .rf-stat-label {
        color: var(--rf-muted);
        font-size: 12.5px;
        font-weight: 500;
    }

    /* =========================================================
       BODY LAYOUT
    ========================================================== */

    .rf-body {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* =========================================================
       SIDEBAR
    ========================================================== */

    .rf-sidebar {
        position: sticky;
        top: 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .rf-request-card {
        padding: 20px;
        border: 1px solid var(--rf-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--rf-shadow);
    }

    .rf-request-card h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 8px;
        color: var(--rf-text);
        font-size: 15px;
        font-weight: 700;
    }

    .rf-request-card h3 i { color: var(--rf-primary); }

    .rf-request-card p {
        margin: 0 0 14px;
        color: var(--rf-muted);
        font-size: 12.5px;
        line-height: 1.6;
    }

    .rf-apply-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 10px;
        background: var(--rf-primary);
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s ease;
    }

    .rf-apply-button:hover {
        background: var(--rf-primary-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    /* ---------- quick links ---------- */

    .rf-quick {
        padding: 10px;
        border: 1px solid var(--rf-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--rf-shadow);
    }

    .rf-quick-link {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px;
        border-radius: 10px;
        transition: .15s ease;
    }

    .rf-quick-link:hover { background: #F6F8FC; }

    .rf-quick-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 9px;
        font-size: 14px;
    }

    .rf-quick-icon.blue   { background: #EAF1FF; color: var(--rf-primary); }
    .rf-quick-icon.green  { background: #DDF5E6; color: var(--rf-green); }
    .rf-quick-icon.purple { background: #EEE8FF; color: var(--rf-purple); }
    .rf-quick-icon.amber  { background: #FFF2DF; color: #EC9A31; }

    .rf-quick-title {
        display: block;
        color: var(--rf-text);
        font-size: 12.5px;
        font-weight: 600;
    }

    .rf-quick-text {
        display: block;
        margin-top: 2px;
        color: #98A2B3;
        font-size: 11px;
    }

    /* ---------- how it works (sidebar) ---------- */

    .rf-how {
        padding: 20px;
        border: 1px solid var(--rf-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--rf-shadow);
        scroll-margin-top: 20px;
    }

    .rf-how-title {
        margin: 0 0 4px;
        color: var(--rf-text);
        font-size: 15px;
        font-weight: 700;
    }

    .rf-how-subtitle {
        margin: 0 0 16px;
        color: var(--rf-muted);
        font-size: 12.5px;
    }

    .rf-how-steps {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    /* vertical connector line */
    .rf-how-steps::before {
        content: "";
        position: absolute;
        left: 17px;
        top: 18px;
        bottom: 18px;
        width: 2px;
        background: #E5EAF2;
    }

    .rf-how-step {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .rf-how-step .step-icon {
        width: 36px;
        height: 36px;
        margin: 0;
        flex-shrink: 0;
        font-size: 13px;
        border: 3px solid #fff;
    }

    .rf-how-step strong {
        display: block;
        color: #344258;
        font-size: 13px;
        font-weight: 700;
    }

    .rf-how-step p {
        margin: 3px 0 0;
        color: #8A95A4;
        font-size: 12px;
        line-height: 1.5;
    }

    .step-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .step-blue   { color: #3679DD; background: #E9F2FF; }
    .step-purple { color: #8762DC; background: #F0EAFF; }
    .step-green  { color: #18A36A; background: #E8F8F0; }
    .step-orange { color: #E4942B; background: #FFF2DF; }

    /* ---------- tips ---------- */

    .rf-tips {
        padding: 18px 20px;
        border: 1px solid #DCE7FB;
        border-radius: 14px;
        background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%);
    }

    .rf-tips-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .rf-tips-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        color: var(--rf-purple);
        font-size: 14px;
        box-shadow: 0 4px 10px rgba(124, 77, 255, .15);
    }

    .rf-tips-title {
        margin: 0;
        color: var(--rf-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .rf-tips-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .rf-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: var(--rf-muted);
        font-size: 12.5px;
        line-height: 1.55;
    }

    .rf-tips-list li i {
        flex-shrink: 0;
        margin-top: 3px;
        color: var(--rf-green);
        font-size: 12px;
    }

    .rf-tips-list strong { color: var(--rf-text); font-weight: 600; }

    /* =========================================================
       MAIN + SECTION HEADERS
    ========================================================== */

    .rf-main { min-width: 0; }

    .rf-section {
        margin-bottom: 28px;
        scroll-margin-top: 20px;
    }

    .rf-section-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin: 0 0 16px;
        text-align: center;
    }

    .rf-section-title {
        margin: 0;
        color: var(--rf-text);
        font-size: 19px;
        font-weight: 700;
    }

    .rf-section-subtitle {
        margin-top: 3px;
        color: var(--rf-muted);
        font-size: 12.5px;
    }

    .rf-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--rf-primary);
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .rf-link:hover { color: var(--rf-primary-dark); }

    /* =========================================================
       CARDS
    ========================================================== */

    .rf-card {
        min-width: 0;
        overflow: hidden;
        border: 1px solid var(--rf-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: var(--rf-shadow);
    }

    .rf-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 16px 22px;
        border-bottom: 1px solid var(--rf-border);
    }

    .rf-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--rf-text);
        font-size: 14.5px;
        font-weight: 700;
    }

    .rf-card-title i { color: var(--rf-primary); }

    /* two equal cards side by side */
    .rf-two-col {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
        margin-bottom: 28px;
    }

    .rf-col {
        display: flex;
        flex-direction: column;
        min-width: 0;
        scroll-margin-top: 20px;
    }

    .rf-col .rf-card {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    /* =========================================================
       ALERTS
    ========================================================== */

    .rf-alert {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 16px 22px 0;
        padding: 12px 14px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.5;
    }

    .rf-alert.success { background: #ECFDF5; color: #047857; border: 1px solid #D1FAE5; }
    .rf-alert.error   { background: #FFF0F0; color: #D13B40; border: 1px solid #FFD9DA; }

    /* =========================================================
       FORM
    ========================================================== */

    .rf-form { padding: 22px; }

    .rf-form .form-group { margin-bottom: 20px; }

    .rf-form .form-group > label {
        display: block;
        margin-bottom: 8px;
        color: #344258;
        font-size: 12.5px;
        font-weight: 700;
    }

    .rf-form .required { color: #EF5350; }

    .rf-form input[type="text"],
    .rf-form select {
        width: 100%;
        height: 44px;
        padding: 0 14px;
        border: 1px solid #E0E6F0;
        border-radius: 10px;
        outline: none;
        background: #fff;
        color: #4A586D;
        font-family: inherit;
        font-size: 13.5px;
        transition: .15s;
    }

    .rf-form input[type="text"]:focus,
    .rf-form select:focus {
        border-color: #79A7E8;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .1);
    }

    .rf-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    /* upload */
    .resume-upload-box {
        position: relative;
        overflow: hidden;
        border: 1.5px dashed #C9D8F0;
        border-radius: 12px;
        background: #F8FBFF;
        transition: .2s;
    }

    .resume-upload-box:hover,
    .resume-upload-box.drag-over {
        border-color: var(--rf-primary);
        background: #F2F7FF;
    }

    .rf-form .upload-label {
        display: flex !important;
        align-items: center;
        gap: 14px;
        margin: 0 !important;
        padding: 20px 18px;
        cursor: pointer;
    }

    .upload-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border-radius: 11px;
        background: #E8F2FF;
        color: var(--rf-primary);
        font-size: 17px;
    }

    .upload-content { min-width: 0; }
    .upload-content strong,
    .upload-content span { display: block; }
    .upload-content strong { color: #405069; font-size: 13px; font-weight: 700; }
    .upload-content span { margin-top: 4px; color: #9AA4B3; font-size: 11.5px; }

    .selected-file {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-top: 1px solid #E7EDF6;
        background: #fff;
    }

    .selected-file-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 9px;
        background: #FFF0F0;
        color: #E74C3C;
        font-size: 15px;
    }

    .selected-file-info { min-width: 0; flex: 1; }
    .selected-file-info strong,
    .selected-file-info span { display: block; }

    .selected-file-info strong {
        overflow: hidden;
        color: #39475C;
        font-size: 13px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .selected-file-info span { margin-top: 3px; color: #929BAA; font-size: 11px; }

    .remove-file {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        padding: 0;
        border: 0;
        border-radius: 8px;
        background: #FFF2F2;
        color: #E25454;
        font-size: 14px;
        cursor: pointer;
    }

    /* focus checkboxes */
    .feedback-select { display: flex; flex-wrap: wrap; gap: 9px; }

    .checkbox-option {
        display: inline-flex !important;
        align-items: center;
        gap: 7px;
        margin: 0 !important;
        padding: 9px 14px;
        border: 1px solid #E0E6EF;
        border-radius: 999px;
        background: #FAFBFD;
        color: #667386 !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        cursor: pointer;
        transition: .15s;
    }

    .checkbox-option:hover { border-color: #C9D8F0; background: #F2F7FF; }

    .checkbox-option input {
        width: 15px;
        height: 15px;
        margin: 0;
        accent-color: var(--rf-primary);
    }

    /* submit */
    .submit-request-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        width: 100%;
        height: 46px;
        padding: 0 12px;
        border: 0;
        border-radius: 10px;
        background: var(--rf-primary);
        color: #fff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(51, 118, 242, .22);
        transition: .2s;
    }

    .submit-request-btn:hover { background: var(--rf-primary-dark); transform: translateY(-1px); }
    .submit-request-btn:disabled { opacity: .65; cursor: not-allowed; transform: none; }

    .secure-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 12px;
        color: #8994A3;
        font-size: 12px;
    }

    .secure-note i { color: #35A66F; font-size: 14px; }

    .form-error { display: block; margin-top: 6px; color: #E05252; font-size: 12px; }

    /* =========================================================
       MENTORS LIST + REQUESTS LIST (same fixed height)
    ========================================================== */

    .rf-list {
        height: 430px;
        padding: 8px 14px;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }

    .mentor-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 10px;
        border: 2px solid transparent;
        border-bottom: 1px solid #F0F2F6;
        border-radius: 10px;
        transition: .2s ease;
    }

    .mentor-item:last-child { border-bottom-color: transparent; }

    .mentor-item.is-selected {
        border-color: var(--rf-primary);
        background: #F6F9FF;
    }

    .mentor-avatar {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border: 2px solid #EDF4FF;
        border-radius: 12px;
        object-fit: cover;
    }

    .mentor-info { min-width: 0; flex: 1; }
    .mentor-info strong,
    .mentor-info span,
    .mentor-info small { display: block; }

    .mentor-info strong {
        overflow: hidden;
        color: #2E3D53;
        font-size: 13.5px;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mentor-info span {
        overflow: hidden;
        margin-top: 3px;
        color: #7E8999;
        font-size: 12px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mentor-info small { margin-top: 4px; color: #1B9A67; font-size: 11px; font-weight: 600; }

    .select-mentor-btn {
        flex-shrink: 0;
        min-height: 36px;
        padding: 0 16px;
        border: 1px solid #D5E1FA;
        border-radius: 9px;
        background: #EEF4FF;
        color: var(--rf-primary);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .15s;
    }

    .select-mentor-btn:hover {
        border-color: var(--rf-primary);
        background: var(--rf-primary);
        color: #fff;
    }

    .mentor-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 10px 16px 16px;
        padding: 12px 14px;
        border-radius: 10px;
        background: #F6F9FD;
        color: #7D8999;
        font-size: 12px;
        line-height: 1.55;
    }

    .mentor-note i { margin-top: 2px; color: var(--rf-primary); }

    .empty-mentor { padding: 40px 20px; text-align: center; color: #9AA4B2; font-size: 13.5px; }
    .empty-mentor i { display: block; margin-bottom: 10px; color: #C8D3E7; font-size: 26px; }

    /* =========================================================
       REQUESTS LIST
    ========================================================== */

    .request-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px 10px;
        border-bottom: 1px solid #F1F3F7;
        border-radius: 10px;
        background: transparent;
        text-align: left;
        cursor: pointer;
        transition: .15s;
    }

    .request-item:last-child { border-bottom: 0; }
    .request-item:hover { background: #F7FAFF; }
    .request-item:focus-visible { outline: 2px solid var(--rf-primary); outline-offset: -2px; }

    .request-item-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 11px;
        background: #EDF4FF;
        color: #3979DC;
        font-size: 15px;
    }

    .request-item-content { min-width: 0; flex: 1; }

    .request-title-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
    .request-title-row strong { color: #314057; font-size: 13.5px; font-weight: 700; }

    .request-meta {
        display: flex;
        gap: 9px;
        margin-top: 5px;
        color: #98A1AF;
        font-size: 12px;
    }

    .request-meta span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    .request-arrow { flex-shrink: 0; color: #BBC3CE; font-size: 12px; }

    .rf-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .rf-badge.completed { background: #ECFDF5; color: #047857; }
    .rf-badge.progress  { background: #E4EEFF; color: #2F6BE0; }
    .rf-badge.pending   { background: #FFF7E8; color: #B77908; }

    .empty-request {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 42px 20px;
        text-align: center;
    }

    .empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--rf-primary);
        font-size: 24px;
    }

    .empty-request h3 { margin: 0 0 6px; color: var(--rf-text); font-size: 16px; font-weight: 700; }

    .empty-request p {
        max-width: 260px;
        margin: 0 auto 16px;
        color: var(--rf-muted);
        font-size: 13px;
        line-height: 1.65;
    }

    .small-primary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 0 18px;
        border-radius: 9px;
        background: var(--rf-primary);
        color: #fff !important;
        font-size: 12.5px;
        font-weight: 600;
        transition: .2s;
    }

    .small-primary-btn:hover { background: var(--rf-primary-dark); }

    /* =========================================================
       PAGINATION
    ========================================================== */

    .rf-pagination {
        display: flex;
        justify-content: center;
        padding: 14px 16px;
        border-top: 1px solid var(--rf-border);
        overflow-x: auto;
    }

    .rf-pagination nav { max-width: 100%; }
    .rf-pagination nav > div:first-child { display: none; }

    .rf-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        margin-bottom: 0;
    }

    .rf-pagination .page-link {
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
        color: var(--rf-text);
        font-size: 13px;
        box-shadow: none;
    }

    .rf-pagination .page-item.active .page-link {
        background: var(--rf-primary);
        border-color: var(--rf-primary) !important;
        color: #fff;
    }

    .rf-pagination .page-item.disabled .page-link { color: #B5BDCB; background: #fff; }

    /* =========================================================
       REQUEST DETAIL MODAL
    ========================================================== */

    .modern-modal {
        overflow: hidden;
        border: 0;
        border-radius: 18px;
        box-shadow: 0 24px 64px rgba(25, 49, 83, .18);
    }

    .modern-modal .modal-header {
        align-items: flex-start;
        padding: 24px 26px;
        border-bottom: 1px solid #EDF0F5;
        background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 100%);
    }

    .modal-label {
        display: block;
        margin-bottom: 5px;
        color: var(--rf-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .8px;
    }

    .modern-modal .modal-title {
        margin-bottom: 9px;
        color: #26364D;
        font-size: 21px;
        font-weight: 800;
    }

    .modern-modal .modal-body { padding: 26px; }

    .modal-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 22px;
    }

    .modal-info-grid > div {
        min-width: 0;
        padding: 13px;
        border: 1px solid #EEF1F5;
        border-radius: 11px;
        background: #F7F9FC;
    }

    .modal-info-grid span,
    .modal-content-block > span {
        display: block;
        margin-bottom: 6px;
        color: #98A2B3;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .modal-info-grid strong,
    .modal-info-grid a {
        color: #344258;
        font-size: 13.5px;
        font-weight: 600;
        word-break: break-word;
    }

    .modal-info-grid a { color: var(--rf-primary); }

    .modal-content-block { margin-bottom: 20px; }

    .modal-content-block p {
        margin: 0;
        color: #59677B;
        font-size: 13.5px;
        line-height: 1.65;
        word-break: break-word;
    }

    .focus-tags { display: flex; flex-wrap: wrap; gap: 7px; }

    .focus-tags span {
        display: inline-flex;
        padding: 7px 13px;
        border: 1px solid #DCE8FF;
        border-radius: 999px;
        background: #EEF4FF;
        color: var(--rf-primary);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0;
        text-transform: none;
    }

    .feedback-heading h5 { margin: 0 0 16px; color: #334258; font-size: 18px; font-weight: 800; }

    .rating-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .rating-box {
        padding: 14px 12px;
        border: 1px solid #EDF0F5;
        border-radius: 11px;
        background: #FAFBFD;
    }

    .rating-box span { display: block; color: #8B96A5; font-size: 12px; }
    .rating-box strong { display: block; margin-top: 6px; color: #334258; font-size: 17px; }
    .rating-box i { color: #F5B52E; font-size: 14px; }

    .feedback-block {
        display: flex;
        gap: 12px;
        margin-bottom: 14px;
        padding: 16px 18px;
        border-radius: 12px;
        background: #F7F9FC;
    }

    .feedback-block.success { background: #EFFAF5; }
    .feedback-block.warning { background: #FFF8EB; }

    .feedback-icon { color: #4380D9; font-size: 17px; }
    .feedback-block.success .feedback-icon { color: #18A167; }
    .feedback-block.warning .feedback-icon { color: #DC941F; }

    .feedback-block > div:last-child { min-width: 0; }
    .feedback-block strong { display: block; margin-bottom: 5px; color: #39475B; font-size: 14px; }
    .feedback-block p { margin: 0; color: #697689; font-size: 13px; line-height: 1.65; word-break: break-word; }

    .waiting-feedback { padding: 42px 20px; text-align: center; }

    .waiting-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin: 0 auto 14px;
        border-radius: 50%;
        background: #FFF4DF;
        color: #D89426;
        font-size: 24px;
    }

    .waiting-feedback h4 { margin-bottom: 8px; color: #344258; font-size: 18px; font-weight: 700; }
    .waiting-feedback p { max-width: 400px; margin: auto; color: #8A95A4; font-size: 13px; line-height: 1.6; }

    .modern-modal .modal-footer { padding: 16px 26px; border-top: 1px solid #EDF0F5; }

    .modal-close-btn {
        padding: 10px 20px;
        border: 1px solid #DDE3EC;
        border-radius: 9px;
        background: #fff;
        color: #64748B;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .modal-close-btn:hover { background: #F6F8FC; color: var(--rf-text); }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 1100px) {

        .rf-hero { padding: 34px 28px; }

        .rf-hero-grid {
            grid-template-columns: 1fr;
            gap: 20px;
            text-align: center;
        }

        .rf-hero-description { margin-left: auto; margin-right: auto; }

        .rf-hero-actions { justify-content: center; }

        .rf-hero-visual { order: 3; margin-top: 6px; transform: none; }

        .rf-features {
            order: 2;
            justify-self: stretch;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .rf-feature {
            flex-direction: column;
            justify-content: flex-start;
            gap: 10px;
            padding: 16px 12px;
            border: 1px solid #E1EAFA;
            border-radius: 16px;
            background: rgba(255, 255, 255, .7);
            text-align: center;
        }

        .rf-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }

        .rf-body { grid-template-columns: 1fr; }

        .rf-sidebar { position: static; }

        .rf-two-col { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {

        /* stop iOS zoom on form fields */
        .rf-page input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .rf-page select {
            font-size: 16px !important;
        }

        .rf-page { padding: 16px 12px 32px; }

        .rf-hero {
            padding: 28px 20px;
            border-radius: 19px;
            margin-bottom: 18px;
        }

        .rf-hero-title { font-size: 27px; }

        .rf-hero-description { font-size: 14px; }

        .rf-hero-photo { height: 240px; }

        .rf-stats { gap: 12px; }

        .rf-body { gap: 18px; }

        .rf-apply-button:hover,
        .submit-request-btn:hover { transform: none; }

        .rf-apply-button { height: 46px; }

        .rf-form { padding: 16px; }

        .rf-form-row { grid-template-columns: 1fr; gap: 0; }

        .rf-alert { margin: 14px 16px 0; }

        .rf-card-header { padding: 14px 16px; }

        .rf-list { height: 380px; padding: 6px 10px; }

        .modern-modal { border-radius: 14px; }
        .modern-modal .modal-header,
        .modern-modal .modal-body { padding: 18px; }
        .modern-modal .modal-footer { padding: 14px 18px; }
        .rating-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .waiting-feedback { padding: 32px 12px; }
    }

    @media (max-width: 600px) {

        /* keep both hero buttons side by side on mobile */
        .rf-hero-actions {
            flex-direction: row;
            flex-wrap: nowrap;
            align-items: stretch;
            gap: 8px;
        }

        .rf-hero-btn {
            flex: 1 1 0;
            min-width: 0;
            padding: 12px 8px;
            gap: 6px;
            font-size: 12px;
        }

        .rf-features { grid-template-columns: 1fr; gap: 10px; }

        .rf-feature { padding: 14px 16px; }

        .rf-hero-visual { display: none; }

        .rf-section-title { font-size: 18px; }

        .rf-stats { grid-template-columns: 1fr; }

        .modal-info-grid { grid-template-columns: 1fr; }

        .request-item { padding: 13px 8px; gap: 11px; }

        .request-meta { flex-wrap: wrap; }
    }

    @media (max-width: 480px) {

        .rf-hero { padding: 24px 18px; }

        .rf-hero-title { font-size: 24px; }

        .rf-hero-description { font-size: 13px; margin-bottom: 20px; }

        .rf-hero-btn { font-size: 11.5px; padding: 11px 6px; }

        .request-meta { flex-direction: column; gap: 3px; }
        .request-meta span:nth-child(2) { display: none; }

        .mentor-item { gap: 10px; padding: 12px 6px; }
        .select-mentor-btn { padding: 0 12px; }

        .rf-form .upload-label { padding: 14px 12px; }
        .upload-icon { width: 38px; height: 38px; flex: 0 0 38px; font-size: 14px; }

        .modern-modal .modal-title { font-size: 18px; }
        .rating-grid { gap: 8px; }
        .feedback-block { padding: 14px; }
    }

    @media (max-width: 360px) {

        .rf-page { padding: 14px 8px 28px; }

        .rf-hero-btn { font-size: 10.5px; gap: 4px; }

        .rating-grid { grid-template-columns: 1fr; }
    }
</style>


<div class="rf-page resume-feedback-page">

    {{-- =====================================================
         HERO
    ====================================================== --}}
    <div class="rf-hero">

        <div class="rf-hero-grid">

            {{-- CONTENT --}}
            <div class="rf-hero-content">

                <div class="rf-label">
                    <i class="fa-solid fa-graduation-cap"></i>
                    {{ $counts['pending'] ?? 0 }}+ Awaiting Review
                </div>

                <h1 class="rf-hero-title">
                    Resume Reviews
                    <span>Built By Mentors, For Mentees</span>
                </h1>

                <p class="rf-hero-description">
                    Upload your resume, pick a mentor and get constructive
                    feedback to help you improve, stand out and land the
                    roles you're aiming for.
                </p>

                <div class="rf-hero-actions">

                    <a href="#submit-resume-request" class="rf-hero-btn primary">
                        <i class="fa-solid fa-file-arrow-up"></i>
                        Submit a Resume
                    </a>

                    <a href="#recent-requests" class="rf-hero-btn outline">
                        <i class="fa-solid fa-file-lines"></i>
                        Resume Reviews
                    </a>

                </div>

            </div>


            {{-- HERO IMAGE --}}
            <div class="rf-hero-visual">
                <img
                    src="{{ asset('assets/img/i89.webp') }}"
                    alt="Resume feedback"
                    class="rf-hero-photo"
                    onerror="this.style.display='none'"
                >
            </div>


            {{-- FEATURES --}}
            <div class="rf-features">

                <div class="rf-feature">
                    <div class="rf-feature-icon blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="rf-feature-title">Expert Mentors</div>
                        <div class="rf-feature-text">Verified professionals</div>
                    </div>
                </div>

                <div class="rf-feature">
                    <div class="rf-feature-icon purple">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div class="rf-feature-title">Quick Turnaround</div>
                        <div class="rf-feature-text">Feedback within days</div>
                    </div>
                </div>

                <div class="rf-feature">
                    <div class="rf-feature-icon amber">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <div>
                        <div class="rf-feature-title">Quality Feedback</div>
                        <div class="rf-feature-text">Actionable insights</div>
                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="rf-stats">

        <div class="rf-stat">
            <div class="rf-stat-icon">
                <i class="fa-solid fa-file-lines"></i>
            </div>
            <div>
                <div class="rf-stat-value">{{ $requestCounts['total'] ?? 0 }}</div>
                <div class="rf-stat-label">Total Requests</div>
            </div>
        </div>

        <div class="rf-stat">
            <div class="rf-stat-icon amber">
                <i class="fa-regular fa-clock"></i>
            </div>
            <div>
                <div class="rf-stat-value">{{ $requestCounts['pending'] ?? 0 }}</div>
                <div class="rf-stat-label">Awaiting Mentor</div>
            </div>
        </div>

        <div class="rf-stat">
            <div class="rf-stat-icon purple">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <div>
                <div class="rf-stat-value">{{ $requestCounts['in_review'] ?? 0 }}</div>
                <div class="rf-stat-label">In Progress</div>
            </div>
        </div>

        <div class="rf-stat">
            <div class="rf-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div class="rf-stat-value">{{ $requestCounts['completed'] ?? 0 }}</div>
                <div class="rf-stat-label">Reviewed</div>
            </div>
        </div>

    </div>


    {{-- =====================================================
         BODY: SIDEBAR + MAIN
    ====================================================== --}}
    <div class="rf-body">

        {{-- ================= SIDEBAR ================= --}}
        <div class="rf-sidebar">

            {{-- REQUEST CARD --}}
            <aside class="rf-request-card">

                <h3>
                    <i class="fa-solid fa-file-circle-check"></i>
                    Need a Review?
                </h3>

                <p>
                    Upload your resume and a verified mentor will send you
                    detailed, actionable feedback.
                </p>

                <a href="#submit-resume-request" class="rf-apply-button">
                    <i class="fa-solid fa-file-arrow-up"></i>
                    Submit a Resume
                </a>

            </aside>


            {{-- QUICK LINKS --}}
            <div class="rf-quick">

                <a href="#submit-resume-request" class="rf-quick-link">
                    <span class="rf-quick-icon blue"><i class="fa-solid fa-paper-plane"></i></span>
                    <span>
                        <span class="rf-quick-title">Submit Request</span>
                        <span class="rf-quick-text">Send your resume</span>
                    </span>
                </a>

                <a href="#select-mentor" class="rf-quick-link">
                    <span class="rf-quick-icon green"><i class="fa-solid fa-user-tie"></i></span>
                    <span>
                        <span class="rf-quick-title">Select a Mentor</span>
                        <span class="rf-quick-text">Choose your reviewer</span>
                    </span>
                </a>

                <a href="#recent-requests" class="rf-quick-link">
                    <span class="rf-quick-icon purple"><i class="fa-solid fa-file-lines"></i></span>
                    <span>
                        <span class="rf-quick-title">My Requests</span>
                        <span class="rf-quick-text">Track your reviews</span>
                    </span>
                </a>

                <a href="#how-it-works" class="rf-quick-link">
                    <span class="rf-quick-icon amber"><i class="fa-regular fa-lightbulb"></i></span>
                    <span>
                        <span class="rf-quick-title">How It Works</span>
                        <span class="rf-quick-text">Four simple steps</span>
                    </span>
                </a>

            </div>


            {{-- HOW IT WORKS --}}
            <div class="rf-how" id="how-it-works">

                <h3 class="rf-how-title">How It Works</h3>
                <p class="rf-how-subtitle">Get better feedback in four simple steps.</p>

                <div class="rf-how-steps">

                    <div class="rf-how-step">
                        <span class="step-icon step-blue"><i class="fa-solid fa-file-arrow-up"></i></span>
                        <div>
                            <strong>Submit Request</strong>
                            <p>Upload your resume and tell us what you want to improve.</p>
                        </div>
                    </div>

                    <div class="rf-how-step">
                        <span class="step-icon step-purple"><i class="fa-solid fa-user-check"></i></span>
                        <div>
                            <strong>Choose a Mentor</strong>
                            <p>Select a mentor based on their expertise and experience.</p>
                        </div>
                    </div>

                    <div class="rf-how-step">
                        <span class="step-icon step-green"><i class="fa-solid fa-comments"></i></span>
                        <div>
                            <strong>Get Feedback</strong>
                            <p>Your mentor reviews your resume and provides useful suggestions.</p>
                        </div>
                    </div>

                    <div class="rf-how-step">
                        <span class="step-icon step-orange"><i class="fa-solid fa-arrow-up-right-dots"></i></span>
                        <div>
                            <strong>Improve &amp; Apply</strong>
                            <p>Update your resume and apply confidently for opportunities.</p>
                        </div>
                    </div>

                </div>

            </div>


            {{-- TIPS --}}
            <div class="rf-tips">

                <div class="rf-tips-header">
                    <span class="rf-tips-icon"><i class="fa-solid fa-lightbulb"></i></span>
                    <h4 class="rf-tips-title">Quick Tips</h4>
                </div>

                <ul class="rf-tips-list">
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Upload a clean <strong>PDF</strong> so formatting stays intact.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>State a clear <strong>goal</strong> so the mentor can tailor feedback.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Pick the <strong>focus areas</strong> you most want reviewed.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Choose a mentor with <strong>relevant experience</strong>.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Keep your resume to <strong>one or two pages</strong>.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Use <strong>action verbs</strong> and measurable results.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Apply the feedback and <strong>resubmit</strong> for another look.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Tailor your resume with <strong>keywords</strong> from the job description.</span>
                    </li>
                    <li>
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Proofread for <strong>typos and consistent formatting</strong> before uploading.</span>
                    </li>
                </ul>

            </div>

        </div>


        {{-- ================= MAIN ================= --}}
        <main class="rf-main">

            {{-- ---------- SUBMIT RESUME REQUEST ---------- --}}
            <section class="rf-section" id="submit-resume-request">

                <div class="rf-section-header">
                    <div>
                        <h2 class="rf-section-title">Submit Resume Request</h2>
                        <div class="rf-section-subtitle">
                            Fill in the details below to request a resume review
                        </div>
                    </div>
                </div>


                <div class="rf-card">

                    @if(session('success'))
                        <div class="rf-alert success">
                            <i class="fa-solid fa-circle-check"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rf-alert error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Please fix the errors below.
                        </div>
                    @endif


                    <form
                        action="{{ route('student.resume-review.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="resumeReviewForm"
                        class="rf-form resume-request-form"
                        novalidate
                    >
                        @csrf

                        {{-- MENTOR SELECTION --}}
                        <div class="form-group">
                            <label for="mentor_id">Select Mentor <span class="required">*</span></label>

                            <select name="mentor_id" id="mentor_id" required>
                                <option value="">Choose a mentor</option>
                                @foreach($mentors as $mentor)
                                    <option value="{{ $mentor->id }}" {{ old('mentor_id') == $mentor->id ? 'selected' : '' }}>
                                        {{ $mentor->name }} - {{ $mentor->title ?? 'Resume Mentor' }}
                                    </option>
                                @endforeach
                            </select>

                            @error('mentor_id')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- RESUME UPLOAD --}}
                        <div class="form-group">
                            <label for="resume">Upload Your Resume <span class="required">*</span></label>

                            <div class="resume-upload-box" id="resumeUploadBox">

                                <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" hidden>

                                <label for="resume" class="upload-label" id="uploadLabel">
                                    <div class="upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                    <div class="upload-content">
                                        <strong>Click to upload or drag and drop</strong>
                                        <span>PDF, DOC, DOCX (Max. 5MB)</span>
                                    </div>
                                </label>

                                <div class="selected-file" id="selectedFile" style="display:none;">
                                    <div class="selected-file-icon"><i class="fa-solid fa-file-pdf"></i></div>
                                    <div class="selected-file-info">
                                        <strong id="fileName">Resume.pdf</strong>
                                        <span id="fileSize">0 KB</span>
                                    </div>
                                    <button type="button" class="remove-file" id="removeFile" aria-label="Remove resume">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>

                            </div>

                            @error('resume')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- REVIEW TYPE --}}
                        <div class="form-group">
                            <label for="review_type">What type of review do you need? <span class="required">*</span></label>

                            <select name="review_type" id="review_type" required>
                                <option value="">Select review type</option>
                                @foreach (['General Resume Review', 'ATS Optimization', 'Job Specific Review', 'Career Change', 'Experienced Professional', 'Fresher Resume'] as $type)
                                    <option value="{{ $type }}" {{ old('review_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>

                            @error('review_type')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- GOAL --}}
                        <div class="form-group">
                            <label for="goal">What is your goal? <span class="required">*</span></label>

                            <input
                                type="text"
                                name="goal"
                                id="goal"
                                value="{{ old('goal') }}"
                                placeholder="I want to improve my resume for job applications in software development."
                                required
                            >

                            @error('goal')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- FEEDBACK FOCUS --}}
                        <div class="form-group">
                            <label>What specific areas would you like feedback on? <span class="required">*</span></label>

                            <div class="feedback-select">
                                @foreach (['Overall Structure', 'Skills Section', 'Experience', 'Projects'] as $focus)
                                    <label class="checkbox-option">
                                        <input
                                            type="checkbox"
                                            name="feedback_focus[]"
                                            value="{{ $focus }}"
                                            {{ in_array($focus, old('feedback_focus', [])) ? 'checked' : '' }}
                                        >
                                        <span>{{ $focus }}</span>
                                    </label>
                                @endforeach
                            </div>

                            @error('feedback_focus')
                                <small class="form-error">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- PREFERRED TIME + NOTES --}}
                        <div class="rf-form-row">

                            <div class="form-group">
                                <label for="preferred_completion_time">Preferred Completion Time</label>

                                <select name="preferred_completion_time" id="preferred_completion_time">
                                    <option value="">Select time</option>
                                    @foreach (['Within 1 day', 'Within 3 days', 'Within 5 days', 'Within 7 days'] as $time)
                                        <option value="{{ $time }}" {{ old('preferred_completion_time') === $time ? 'selected' : '' }}>{{ $time }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="additional_instructions">Additional Notes</label>

                                <input
                                    type="text"
                                    name="additional_instructions"
                                    id="additional_instructions"
                                    value="{{ old('additional_instructions') }}"
                                    placeholder="Any specific instructions for the mentor..."
                                >
                            </div>

                        </div>


                        {{-- SUBMIT --}}
                        <button type="submit" class="submit-request-btn" id="submitRequestBtn">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Submit Request</span>
                        </button>

                        <div class="secure-note">
                            <i class="fa-solid fa-shield-halved"></i>
                            Your resume will be sent to the mentor after submission.
                        </div>

                    </form>

                </div>

            </section>


            {{-- ---------- MENTORS + REQUESTS (two equal cards) ---------- --}}
            <div class="rf-two-col">

                {{-- SELECT A MENTOR --}}
                <section class="rf-col" id="select-mentor">

                    <div class="rf-section-header">
                        <div>
                            <h2 class="rf-section-title">Select a Mentor</h2>
                            <div class="rf-section-subtitle">Choose the right mentor for your resume</div>
                        </div>
                    </div>


                    <div class="rf-card">

                        <div class="rf-card-header">
                            <div class="rf-card-title">
                                <i class="fa-solid fa-user-tie"></i>
                                Verified Mentors
                            </div>

                            <a href="{{ route('student.mentors.index') }}" class="rf-link">
                                View All Mentors
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="rf-list">

                            @forelse ($mentors as $mentor)

                                <div class="mentor-item">

                                    <img
                                        src="{{ $mentor->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($mentor->name) . '&background=random' }}"
                                        alt="{{ $mentor->name }}"
                                        class="mentor-avatar"
                                    >

                                    <div class="mentor-info">
                                        <strong>{{ $mentor->name }}</strong>
                                        <span>{{ $mentor->title ?? 'Resume Mentor' }}</span>
                                        <small>
                                            <i class="fa-solid fa-circle-check"></i>
                                            Verified Mentor
                                        </small>
                                    </div>

                                    <button
                                        type="button"
                                        class="select-mentor-btn"
                                        data-mentor-id="{{ $mentor->id }}"
                                        data-mentor-name="{{ $mentor->name }}"
                                    >
                                        Select
                                    </button>

                                </div>

                            @empty

                                <div class="empty-mentor">
                                    <i class="fa-solid fa-user-slash"></i>
                                    <p>No mentors available right now.</p>
                                </div>

                            @endforelse

                        </div>

                        @if(method_exists($mentors, 'hasPages') && $mentors->hasPages())
                            <div class="rf-pagination">
                                {{ $mentors->fragment('select-mentor')->links() }}
                            </div>
                        @endif

                        <div class="mentor-note">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>
                                All mentors are verified professionals with
                                experience in resume development and career guidance.
                            </span>
                        </div>

                    </div>

                </section>


                {{-- YOUR RECENT REQUESTS --}}
                <section class="rf-col" id="recent-requests">

                    <div class="rf-section-header">
                        <div>
                            <h2 class="rf-section-title">Your Recent Requests</h2>
                            <div class="rf-section-subtitle">Track the status of your submissions</div>
                        </div>
                    </div>


                    <div class="rf-card">

                        <div class="rf-card-header">
                            <div class="rf-card-title">
                                <i class="fa-solid fa-file-lines"></i>
                                My Resume Reviews
                            </div>
                        </div>

                        @if($myRequests->count() > 0)

                            <div class="rf-list">

                                @foreach($myRequests as $request)

                                    @php
                                        $badge = match ($request->status) {
                                            'completed' => ['label' => 'Reviewed', 'class' => 'completed'],
                                            'in_review' => ['label' => 'In Progress', 'class' => 'progress'],
                                            default     => ['label' => 'Pending', 'class' => 'pending'],
                                        };
                                    @endphp

                                    <div
                                        class="request-item"
                                        data-modal-target="#requestModal{{ $request->id }}"
                                        role="button"
                                        tabindex="0"
                                    >

                                        <div class="request-item-icon">
                                            <i class="fa-solid fa-file-lines"></i>
                                        </div>

                                        <div class="request-item-content">

                                            <div class="request-title-row">
                                                <strong>{{ $request->review_type }}</strong>
                                                <span class="rf-badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                                            </div>

                                            <div class="request-meta">
                                                <span>{{ $request->created_at ? $request->created_at->format('d M Y') : '—' }}</span>
                                                <span>•</span>
                                                <span>{{ $request->mentor->name ?? 'Unassigned' }}</span>
                                            </div>

                                        </div>

                                        <div class="request-arrow">
                                            <i class="fa-solid fa-chevron-right"></i>
                                        </div>

                                    </div>

                                @endforeach

                            </div>

                            @if($myRequests->hasPages())
                                <div class="rf-pagination">
                                    {{ $myRequests->fragment('recent-requests')->links() }}
                                </div>
                            @endif

                        @else

                            <div class="empty-request">

                                <div class="empty-icon">
                                    <i class="fa-solid fa-file-circle-plus"></i>
                                </div>

                                <h3>No Requests Yet</h3>

                                <p>Submit your resume to get feedback from a mentor.</p>

                                <a href="#submit-resume-request" class="small-primary-btn">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    Submit Request
                                </a>

                            </div>

                        @endif

                    </div>

                </section>

            </div>

        </main>

    </div>


    {{-- =====================================================
         REQUEST DETAIL MODALS
    ====================================================== --}}
    @foreach ($myRequests as $request)

        @php
            $badge = match ($request->status) {
                'completed' => ['label' => 'Reviewed', 'class' => 'completed'],
                'in_review' => ['label' => 'In Progress', 'class' => 'progress'],
                default     => ['label' => 'Pending', 'class' => 'pending'],
            };

            $ratings = [
                'Overall Rating' => $request->overall_rating,
                'Resume Quality' => $request->resume_quality,
                'Relevance'      => $request->relevance,
                'Presentation'   => $request->presentation,
            ];
        @endphp

        <div
            class="modal fade"
            id="requestModal{{ $request->id }}"
            tabindex="-1"
            aria-labelledby="requestModalLabel{{ $request->id }}"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content modern-modal">

                    <div class="modal-header">
                        <div>
                            <span class="modal-label">RESUME REVIEW</span>
                            <h5 class="modal-title" id="requestModalLabel{{ $request->id }}">{{ $request->review_type }}</h5>
                            <span class="rf-badge {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <div class="modal-info-grid">

                            <div>
                                <span>Mentor</span>
                                <strong>
                                    @if ($request->mentor)
                                        <img
                                            src="https://ui-avatars.com/api/?name={{ urlencode($request->mentor->name) }}&background=random"
                                            width="28" height="28" class="rounded-circle me-1" alt=""
                                        >
                                        {{ $request->mentor->name }}
                                    @else
                                        Unassigned
                                    @endif
                                </strong>
                            </div>

                            <div>
                                <span>Requested</span>
                                <strong>{{ $request->created_at ? $request->created_at->format('d M Y, h:i A') : '—' }}</strong>
                            </div>

                            <div>
                                <span>Preferred Completion</span>
                                <strong>{{ $request->preferred_completion_time ?? '—' }}</strong>
                            </div>

                            <div>
                                <span>Resume</span>

                                @if ($request->resume_path)
                                    <a href="{{ Storage::url($request->resume_path) }}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa-solid fa-file-arrow-down"></i>
                                        {{ $request->resume_original_name ?? 'View Resume' }}
                                    </a>
                                @else
                                    <strong>Resume unavailable</strong>
                                @endif
                            </div>

                        </div>

                        @if ($request->goal)
                            <div class="modal-content-block">
                                <span>Goal</span>
                                <p>{{ $request->goal }}</p>
                            </div>
                        @endif

                        @if (!empty($request->feedback_focus))
                            <div class="modal-content-block">
                                <span>Feedback Focus</span>
                                <div class="focus-tags">
                                    @foreach ($request->feedback_focus as $focus)
                                        <span>{{ $focus }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <hr>

                        @if ($request->status === 'completed')

                            <div class="feedback-heading">
                                <div>
                                    <span class="modal-label">MENTOR FEEDBACK</span>
                                    <h5>Your Resume Evaluation</h5>
                                </div>
                            </div>

                            <div class="rating-grid">
                                @foreach ($ratings as $label => $value)
                                    <div class="rating-box">
                                        <span>{{ $label }}</span>
                                        <strong>
                                            @if ($value !== null)
                                                {{ $value }}/5 <i class="fa-solid fa-star"></i>
                                            @else
                                                —
                                            @endif
                                        </strong>
                                    </div>
                                @endforeach
                            </div>

                            @if ($request->strengths)
                                <div class="feedback-block success">
                                    <div class="feedback-icon"><i class="fa-solid fa-circle-check"></i></div>
                                    <div>
                                        <strong>Strengths</strong>
                                        <p>{{ $request->strengths }}</p>
                                    </div>
                                </div>
                            @endif

                            @if ($request->areas_to_improve)
                                <div class="feedback-block warning">
                                    <div class="feedback-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                    <div>
                                        <strong>Areas to Improve</strong>
                                        <p>{{ $request->areas_to_improve }}</p>
                                    </div>
                                </div>
                            @endif

                            @if ($request->additional_comments)
                                <div class="feedback-block">
                                    <div class="feedback-icon"><i class="fa-solid fa-message"></i></div>
                                    <div>
                                        <strong>Additional Comments</strong>
                                        <p>{{ $request->additional_comments }}</p>
                                    </div>
                                </div>
                            @endif

                        @else

                            <div class="waiting-feedback">
                                <div class="waiting-icon"><i class="fa-regular fa-clock"></i></div>
                                <h4>Feedback Is On The Way</h4>
                                <p>
                                    Your mentor hasn't submitted feedback yet.
                                    We'll update this request once the review is complete.
                                </p>
                            </div>

                        @endif

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="modal-close-btn" data-bs-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>

    @endforeach

</div>


{{-- =============================================================
     JAVASCRIPT
============================================================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ============ 1. FILE UPLOAD ============
    const fileInput = document.getElementById('resume');
    const uploadBox = document.getElementById('resumeUploadBox');
    const uploadLabel = document.getElementById('uploadLabel');
    const selectedFile = document.getElementById('selectedFile');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeFileBtn = document.getElementById('removeFile');

    if (fileInput) {

        fileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const ext = file.name.split('.').pop().toLowerCase();

                if (!['pdf', 'doc', 'docx'].includes(ext)) {
                    alert('Please upload a PDF, DOC, or DOCX file.');
                    this.value = '';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB.');
                    this.value = '';
                    return;
                }

                fileName.textContent = file.name;

                const sizeInKB = file.size / 1024;
                fileSize.textContent = sizeInKB >= 1024
                    ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                    : sizeInKB.toFixed(1) + ' KB';

                uploadLabel.style.display = 'none';
                selectedFile.style.display = 'flex';
            }
        });

        if (removeFileBtn) {
            removeFileBtn.addEventListener('click', function (e) {
                e.preventDefault();
                fileInput.value = '';
                uploadLabel.style.display = 'flex';
                selectedFile.style.display = 'none';
            });
        }

        if (uploadBox) {
            uploadBox.addEventListener('dragover', function (e) {
                e.preventDefault();
                this.classList.add('drag-over');
            });

            uploadBox.addEventListener('dragleave', function (e) {
                e.preventDefault();
                this.classList.remove('drag-over');
            });

            uploadBox.addEventListener('drop', function (e) {
                e.preventDefault();
                this.classList.remove('drag-over');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    fileInput.dispatchEvent(new Event('change'));
                }
            });
        }
    }

    // ============ 2. MENTOR SELECT BUTTONS ============
    document.querySelectorAll('.select-mentor-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const selectElement = document.getElementById('mentor_id');
            if (!selectElement) return;

            selectElement.value = this.getAttribute('data-mentor-id');
            selectElement.dispatchEvent(new Event('change'));

            const submitPanel = document.getElementById('submit-resume-request');
            if (submitPanel) {
                submitPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            document.querySelectorAll('.mentor-item').forEach(function (item) {
                item.classList.remove('is-selected');
            });

            const parentItem = this.closest('.mentor-item');
            if (parentItem) {
                parentItem.classList.add('is-selected');
            }
        });
    });

    // ============ 3. FORM SUBMISSION ============
    const form = document.getElementById('resumeReviewForm');
    const submitBtn = document.getElementById('submitRequestBtn');

    if (form) {
        form.addEventListener('submit', function (e) {

            const resumeInput = document.getElementById('resume');
            if (!resumeInput || !resumeInput.files || resumeInput.files.length === 0) {
                e.preventDefault();
                alert('Please upload your resume.');
                return false;
            }

            const mentorSelect = document.getElementById('mentor_id');
            if (!mentorSelect || !mentorSelect.value) {
                e.preventDefault();
                alert('Please select a mentor.');
                if (mentorSelect) mentorSelect.focus();
                return false;
            }

            const reviewType = document.getElementById('review_type');
            if (!reviewType || !reviewType.value) {
                e.preventDefault();
                alert('Please select a review type.');
                if (reviewType) reviewType.focus();
                return false;
            }

            const goal = document.getElementById('goal');
            if (!goal || !goal.value.trim()) {
                e.preventDefault();
                alert('Please describe your goal.');
                if (goal) goal.focus();
                return false;
            }

            if (form.querySelectorAll('input[name="feedback_focus[]"]:checked').length === 0) {
                e.preventDefault();
                alert('Please select at least one feedback area.');
                return false;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Submitting...</span>';
            }

            return true;
        });
    }

    // ============ 4. MODAL HANDLING ============
    function openModal(item) {
        const target = item.getAttribute('data-modal-target');
        if (!target) return;

        const modal = document.querySelector(target);
        if (!modal) return;

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
            return;
        }

        // Fallback when Bootstrap JS is not loaded
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');

        let backdrop = document.querySelector('.modal-backdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            document.body.appendChild(backdrop);
        }

        const closeModal = function () {
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
            const bd = document.querySelector('.modal-backdrop');
            if (bd) bd.remove();
        };

        modal.querySelectorAll('.btn-close, .modal-close-btn').forEach(function (b) {
            b.addEventListener('click', closeModal, { once: true });
        });
    }

    document.querySelectorAll('.request-item').forEach(function (item) {
        item.addEventListener('click', function () { openModal(this); });
        item.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openModal(this);
            }
        });
    });

});
</script>

@endsection