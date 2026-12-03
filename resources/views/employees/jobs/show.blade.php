@extends('layouts.app')

@section('title', $job->title ?? 'Job Details')

@section('content')

@php
    /* ---------- Employer ---------- */
    $employerName = null;

    if (isset($job->employer)) {
        $employerName =
            $job->employer->company_name
            ?? $job->employer->full_name
            ?? $job->employer->name
            ?? null;
    }

    /* ---------- Salary (numeric => ₹ formatted, text => shown as-is) ---------- */
    $salaryDisplay = null;

    if (!empty($job->salary)) {
        $salaryDisplay = is_numeric($job->salary)
            ? '₹' . number_format((float) $job->salary)
            : $job->salary;
    }

    /* ---------- Location ---------- */
    $locationParts = array_filter([
        $job->city ?? null,
        $job->district ?? null,
        $job->state ?? null,
    ]);

    $locationText = !empty($locationParts)
        ? implode(', ', $locationParts)
        : 'Not specified';

    $hasLocationDetails =
        !empty($job->city) || !empty($job->district)
        || !empty($job->state) || !empty($job->country);

    /* ---------- Types ---------- */
    $employmentTypeText = !empty($job->employment_type)
        ? ucfirst(str_replace('_', ' ', $job->employment_type))
        : 'Not specified';

    $workModeText = !empty($job->work_mode)
        ? ucfirst(str_replace('_', ' ', $job->work_mode))
        : 'Not specified';

    /* ---------- Skills ---------- */
    $skills = $job->skills ?? [];

    if (is_string($skills)) {
        $decodedSkills = json_decode($skills, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decodedSkills)) {
            $skills = $decodedSkills;
        } else {
            $skills = array_filter(
                array_map('trim', preg_split('/[,|]/', $skills))
            );
        }
    }

    if (!is_array($skills)) {
        $skills = [];
    }

    $skills = array_values(array_filter($skills, function ($skill) {
        return is_string($skill) && trim($skill) !== '';
    }));

    /* ---------- Routes ---------- */
    $canApply = \Illuminate\Support\Facades\Route::has('employee.jobs.apply');
    $canSave  = \Illuminate\Support\Facades\Route::has('employee.jobs.save');
@endphp

<style>
    :root {
        --job-primary: #3376F2;
        --job-primary-dark: #245FD0;
        --job-text: #17213A;
        --job-body: #4B5A70;
        --job-muted: #718096;
        --job-border: #E7ECF4;
        --job-bg: #F5F7FC;
        --job-white: #FFFFFF;
        --job-green: #16A66A;
        --job-orange: #F59E0B;
        --job-red: #EF4444;
        --job-purple: #7257E8;
        --job-shadow: 0 8px 30px rgba(36, 61, 105, .07);
        --job-shadow-sm: 0 2px 10px rgba(36, 61, 105, .06);
    }

    * {
        box-sizing: border-box;
    }

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .job-details-page {
        background: var(--job-bg);
        min-height: calc(100vh - 80px);
        padding: 32px 0 64px;
        color: var(--job-text);
        overflow-x: hidden;
    }

    .job-details-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* =========================
       FLASH MESSAGES
    ========================= */

    .job-flash {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .job-flash.success {
        background: #ECFDF5;
        color: #047857;
        border: 1px solid #C9F3DE;
    }

    .job-flash.error {
        background: #FEF2F2;
        color: #B42318;
        border: 1px solid #FECACA;
    }

    /* =========================
       BREADCRUMB
    ========================= */

    .job-breadcrumb {
        display: flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 20px;
        font-size: 13.5px;
        color: var(--job-muted);
        flex-wrap: wrap;
    }

    .job-breadcrumb a {
        color: var(--job-primary);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .job-breadcrumb a:hover {
        text-decoration: underline;
    }

    .job-breadcrumb .crumb-sep {
        font-size: 10px;
        color: #A4AEC0;
    }

    /* =========================
       HERO
    ========================= */

    .job-header {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 92% 12%, rgba(51,118,242,.12), transparent 30%),
            radial-gradient(circle at 78% 105%, rgba(114,87,232,.09), transparent 32%),
            #fff;
        border: 1px solid var(--job-border);
        border-radius: 24px;
        padding: 34px;
        margin-bottom: 24px;
        box-shadow: var(--job-shadow);
    }

    .job-header::before {
        content: "";
        position: absolute;
        width: 240px;
        height: 240px;
        border-radius: 50%;
        background: rgba(51,118,242,.04);
        right: -100px;
        top: -110px;
    }

    .job-header-content {
        position: relative;
        z-index: 2;
    }

    .job-status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .job-badges {
        display: flex;
        align-items: center;
        gap: 9px;
        flex-wrap: wrap;
    }

    .job-status,
    .job-mode,
    .job-type-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
    }

    .job-status {
        background: #ECFDF5;
        color: #087443;
        border: 1px solid #C9F3DE;
    }

    .job-status.inactive {
        background: #FEF2F2;
        color: #B42318;
        border-color: #FECACA;
    }

    .job-status i {
        font-size: 7px;
    }

    .job-mode {
        background: #EEF4FF;
        color: var(--job-primary);
        border: 1px solid #D8E5FF;
    }

    .job-type-badge {
        background: #F3EFFF;
        color: var(--job-purple);
        border: 1px solid #E3DAFF;
    }

    .share-button {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        border: 1px solid var(--job-border);
        background: #fff;
        color: #5B6980;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: .2s ease;
        font-size: 14px;
    }

    .share-button:hover {
        color: var(--job-primary);
        border-color: #C9D9FF;
        background: #F8FAFF;
    }

    .job-identity {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 26px;
    }

    .job-company-logo {
        width: 68px;
        height: 68px;
        flex: 0 0 68px;
        border-radius: 18px;
        background: linear-gradient(135deg, #3376F2, #7257E8);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 800;
        box-shadow: 0 10px 22px rgba(51,118,242,.25);
    }

    .job-identity-text {
        min-width: 0;
    }

    .job-title {
        margin: 0 0 8px;
        color: var(--job-text);
        font-size: clamp(24px, 4vw, 34px);
        line-height: 1.2;
        font-weight: 800;
        letter-spacing: -.5px;
        word-break: break-word;
    }

    .job-company {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px 14px;
        color: var(--job-muted);
        font-size: 14.5px;
    }

    .job-company span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .job-company i {
        color: var(--job-primary);
        font-size: 13px;
    }

    /* =========================
       QUICK INFO
    ========================= */

    .job-quick-info {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        position: relative;
        z-index: 2;
    }

    .quick-info-item {
        min-height: 80px;
        background: rgba(255,255,255,.88);
        border: 1px solid var(--job-border);
        border-radius: 14px;
        padding: 14px 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .quick-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EEF4FF;
        color: var(--job-primary);
        font-size: 15px;
    }

    .quick-info-item:nth-child(2) .quick-icon { background: #F3EFFF; color: var(--job-purple); }
    .quick-info-item:nth-child(3) .quick-icon { background: #ECFDF5; color: var(--job-green); }
    .quick-info-item:nth-child(4) .quick-icon { background: #FFF7E8; color: var(--job-orange); }

    .quick-info-item > div:last-child {
        min-width: 0;
    }

    .quick-label {
        display: block;
        color: var(--job-muted);
        font-size: 11px;
        margin-bottom: 3px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .quick-value {
        display: block;
        color: var(--job-text);
        font-size: 14px;
        font-weight: 700;
        line-height: 1.35;
        word-break: break-word;
    }

    /* =========================
       MAIN GRID
    ========================= */

    .job-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 24px;
        align-items: start;
    }

    .job-main-grid > main,
    .job-main-grid > aside {
        min-width: 0;
    }

    .job-card {
        background: var(--job-white);
        border: 1px solid var(--job-border);
        border-radius: 20px;
        box-shadow: var(--job-shadow);
    }

    .job-card + .job-card {
        margin-top: 20px;
    }

    .job-card-header {
        padding: 20px 26px;
        border-bottom: 1px solid var(--job-border);
    }

    .job-card-title {
        margin: 0;
        color: var(--job-text);
        font-size: 17px;
        font-weight: 750;
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .job-card-title i {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: #EEF4FF;
        color: var(--job-primary);
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .job-card-body {
        padding: 26px;
    }

    .job-description {
        color: var(--job-body);
        font-size: 14.5px;
        line-height: 1.85;
        white-space: pre-line;
        word-break: break-word;
    }

    .job-empty-note {
        color: var(--job-muted);
        font-size: 13px;
    }

    /* =========================
       SKILLS
    ========================= */

    .skills-list {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .skill-tag {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        border-radius: 999px;
        background: #EEF4FF;
        color: #2865D5;
        border: 1px solid #DCE8FF;
        font-size: 12.5px;
        font-weight: 650;
        word-break: break-word;
    }

    /* =========================
       DETAILS GRID (tiles)
    ========================= */

    .details-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .detail-row {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 15px;
        background: #F9FAFD;
        border: 1px solid #EEF1F6;
        border-radius: 14px;
        min-width: 0;
    }

    .detail-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid var(--job-border);
        color: var(--job-primary);
        font-size: 14px;
    }

    .detail-row > div:last-child {
        min-width: 0;
    }

    .detail-label {
        display: block;
        font-size: 11px;
        color: var(--job-muted);
        margin-bottom: 4px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .detail-value {
        display: block;
        color: var(--job-text);
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.4;
        word-break: break-word;
    }

    /* =========================
       SIDEBAR
    ========================= */

    .job-sidebar {
        position: sticky;
        top: 25px;
    }

    .apply-card {
        padding: 24px;
    }

    .apply-card-title {
        margin: 0 0 7px;
        color: var(--job-text);
        font-size: 18px;
        font-weight: 750;
    }

    .apply-card-text {
        color: var(--job-muted);
        font-size: 13px;
        line-height: 1.65;
        margin: 0 0 20px;
    }

    .apply-button {
        width: 100%;
        border: 0;
        border-radius: 12px;
        min-height: 48px;
        padding: 12px 16px;
        background: linear-gradient(135deg, var(--job-primary), #4E8CFF);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s ease;
        box-shadow: 0 8px 18px rgba(51,118,242,.24);
    }

    .apply-button:hover {
        background: linear-gradient(135deg, var(--job-primary-dark), var(--job-primary));
        color: #fff;
        transform: translateY(-1px);
    }

    .applied-button {
        width: 100%;
        border-radius: 12px;
        min-height: 48px;
        padding: 12px 16px;
        background: #ECFDF5;
        color: #087443;
        border: 1px solid #C9F3DE;
        font-size: 14px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .save-button {
        width: 100%;
        margin-top: 10px;
        min-height: 46px;
        border-radius: 12px;
        border: 1px solid #DCE3EF;
        background: #fff;
        color: #4D5A70;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: .2s ease;
    }

    .save-button:hover {
        border-color: var(--job-primary);
        color: var(--job-primary);
        background: #F8FAFF;
    }

    .save-button.saved {
        color: var(--job-primary);
        border-color: #C9D9FF;
        background: #EEF4FF;
    }

    .sidebar-divider {
        height: 1px;
        background: var(--job-border);
        margin: 22px 0;
    }

    .sidebar-meta {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .sidebar-meta-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .sidebar-meta-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #F2F6FC;
        color: var(--job-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        font-size: 13px;
    }

    .sidebar-meta-item > div:last-child {
        min-width: 0;
    }

    .sidebar-meta-label {
        color: var(--job-muted);
        font-size: 11px;
        margin-bottom: 3px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .sidebar-meta-value {
        color: var(--job-text);
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.4;
        word-break: break-word;
    }

    /* =========================
       EMPLOYER CARD
    ========================= */

    .employer-card {
        padding: 22px;
    }

    .employer-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .employer-avatar {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border-radius: 13px;
        background: linear-gradient(135deg, #3376F2, #7257E8);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 800;
    }

    .employer-name {
        color: var(--job-text);
        font-size: 15px;
        font-weight: 750;
        margin: 0;
        word-break: break-word;
    }

    .employer-sub {
        color: var(--job-muted);
        font-size: 11.5px;
        margin-top: 3px;
    }

    .employer-note {
        font-size: 12.5px;
        line-height: 1.7;
        color: var(--job-muted);
    }

    /* =========================
       BACK BUTTON
    ========================= */

    .back-area {
        margin-top: 26px;
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 11px;
        border: 1px solid var(--job-border);
        background: #fff;
        color: #536176;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
        transition: .2s ease;
        box-shadow: var(--job-shadow-sm);
    }

    .back-button:hover {
        color: var(--job-primary);
        border-color: #C9D9FF;
        background: #F8FAFF;
    }

    /* =========================
       MOBILE STICKY ACTION BAR
    ========================= */

    .mobile-action-bar {
        display: none;
    }

    /* =========================
       TOAST
    ========================= */

    .job-toast {
        position: fixed;
        left: 50%;
        bottom: 90px;
        transform: translate(-50%, 20px);
        background: #17213A;
        color: #fff;
        padding: 11px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        opacity: 0;
        pointer-events: none;
        transition: .25s ease;
        z-index: 10000;
        white-space: nowrap;
    }

    .job-toast.show {
        opacity: 1;
        transform: translate(-50%, 0);
    }

    /* =========================
       ENTRANCE ANIMATION
    ========================= */

    @keyframes jobFadeUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .job-header,
    .job-main-grid > main .job-card,
    .job-sidebar .job-card {
        animation: jobFadeUp .5s ease both;
    }

    @media (prefers-reduced-motion: reduce) {
        .job-header,
        .job-main-grid > main .job-card,
        .job-sidebar .job-card {
            animation: none;
        }

        .apply-button:hover {
            transform: none;
        }
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 1000px) {

        .job-main-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .job-sidebar {
            position: static;
        }

        .job-quick-info {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        /* Actions move to the sticky bar on tablets/phones */
        .apply-actions-block {
            display: none;
        }

        .apply-card {
            padding: 22px;
        }

        .apply-card .sidebar-divider:first-child {
            display: none;
        }

        .job-details-page {
            padding-bottom: calc(96px + env(safe-area-inset-bottom, 0px));
        }

        .mobile-action-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 999;
            padding: 12px 16px calc(12px + env(safe-area-inset-bottom, 0px));
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-top: 1px solid var(--job-border);
            box-shadow: 0 -8px 24px rgba(36,61,105,.10);
        }

        .mobile-action-bar form {
            margin: 0;
        }

        .mobile-action-bar .mobile-apply-form {
            flex: 1;
            min-width: 0;
        }

        .mobile-action-bar .apply-button,
        .mobile-action-bar .applied-button {
            min-height: 50px;
        }

        .mobile-save-btn {
            width: 50px;
            height: 50px;
            flex: 0 0 50px;
            border-radius: 12px;
            border: 1px solid #DCE3EF;
            background: #fff;
            color: #4D5A70;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            cursor: pointer;
            padding: 0;
        }

        .mobile-save-btn.saved {
            color: var(--job-primary);
            border-color: #C9D9FF;
            background: #EEF4FF;
        }

        .job-toast {
            bottom: calc(96px + env(safe-area-inset-bottom, 0px));
        }
    }

    @media (max-width: 650px) {

        .job-details-page {
            padding-top: 20px;
        }

        .job-details-container {
            width: min(100% - 24px, 1180px);
        }

        .job-breadcrumb {
            font-size: 12.5px;
            margin-bottom: 14px;
        }

        .job-header {
            padding: 22px 18px;
            border-radius: 18px;
            margin-bottom: 18px;
        }

        .job-status-row {
            margin-bottom: 16px;
        }

        .job-status,
        .job-mode,
        .job-type-badge {
            padding: 6px 11px;
            font-size: 11.5px;
        }

        .job-identity {
            gap: 14px;
            margin-bottom: 20px;
            align-items: flex-start;
        }

        .job-company-logo {
            width: 54px;
            height: 54px;
            flex-basis: 54px;
            border-radius: 15px;
            font-size: 21px;
        }

        .job-company {
            font-size: 13px;
        }

        .job-quick-info {
            gap: 10px;
        }

        .quick-info-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            padding: 13px;
            min-height: 0;
        }

        .quick-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
        }

        .quick-value {
            font-size: 13px;
        }

        .job-main-grid {
            gap: 18px;
        }

        .job-card {
            border-radius: 16px;
        }

        .job-card + .job-card {
            margin-top: 16px;
        }

        .job-card-header {
            padding: 16px 18px;
        }

        .job-card-title {
            font-size: 16px;
        }

        .job-card-body {
            padding: 18px;
        }

        .job-description {
            font-size: 14px;
            line-height: 1.8;
        }

        .details-list {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        .employer-card {
            padding: 18px;
        }

        .back-button {
            width: 100%;
            justify-content: center;
            min-height: 46px;
        }

        .job-toast {
            max-width: calc(100% - 32px);
            white-space: normal;
            text-align: center;
        }
    }

    @media (max-width: 380px) {

        .job-quick-info {
            grid-template-columns: minmax(0, 1fr);
        }

        .quick-info-item {
            flex-direction: row;
            align-items: center;
        }
    }
</style>


<div class="job-details-page">

    <div class="job-details-container">

        {{-- =========================
             FLASH MESSAGES
        ========================== --}}
        @if(session('success'))
            <div class="job-flash success">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="job-flash error">
                <i class="fas fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif


        {{-- =========================
             BREADCRUMB
        ========================== --}}
        <nav class="job-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('employee.jobs.index') }}">
                <i class="fas fa-briefcase"></i>
                Jobs
            </a>

            <i class="fas fa-chevron-right crumb-sep"></i>

            <span>Job Details</span>
        </nav>


        {{-- =========================
             JOB HEADER
        ========================== --}}
        <section class="job-header">

            <div class="job-header-content">

                <div class="job-status-row">

                    <div class="job-badges">

                        @if($job->is_active)
                            <span class="job-status">
                                <i class="fas fa-circle"></i>
                                Active Job
                            </span>
                        @else
                            <span class="job-status inactive">
                                <i class="fas fa-circle"></i>
                                Inactive
                            </span>
                        @endif

                        @if(!empty($job->work_mode))
                            <span class="job-mode">
                                <i class="fas fa-laptop-house"></i>
                                {{ $workModeText }}
                            </span>
                        @endif

                        @if(!empty($job->employment_type))
                            <span class="job-type-badge">
                                <i class="fas fa-clock"></i>
                                {{ $employmentTypeText }}
                            </span>
                        @endif

                    </div>

                    <button
                        type="button"
                        class="share-button"
                        onclick="shareJob()"
                        aria-label="Share this job"
                        title="Share"
                    >
                        <i class="fas fa-share-nodes"></i>
                    </button>

                </div>


                <div class="job-identity">

                    <div class="job-company-logo">
                        {{ strtoupper(substr($employerName ?: ($job->title ?? 'J'), 0, 1)) }}
                    </div>

                    <div class="job-identity-text">

                        <h1 class="job-title">
                            {{ $job->title ?? 'Job Opportunity' }}
                        </h1>

                        <div class="job-company">

                            @if($employerName)
                                <span>
                                    <i class="fas fa-building"></i>
                                    {{ $employerName }}
                                </span>
                            @endif

                            @if($locationText !== 'Not specified')
                                <span>
                                    <i class="fas fa-map-marker-alt"></i>
                                    {{ $locationText }}
                                </span>
                            @endif

                            @if($job->created_at)
                                <span>
                                    <i class="far fa-clock"></i>
                                    Posted {{ $job->created_at->diffForHumans() }}
                                </span>
                            @endif

                        </div>

                    </div>

                </div>


                {{-- Quick Information --}}
                <div class="job-quick-info">

                    <div class="quick-info-item">
                        <div class="quick-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>

                        <div>
                            <span class="quick-label">Salary</span>
                            <span class="quick-value">
                                {{ $salaryDisplay ?: 'Not specified' }}
                            </span>
                        </div>
                    </div>


                    <div class="quick-info-item">
                        <div class="quick-icon">
                            <i class="fas fa-clock"></i>
                        </div>

                        <div>
                            <span class="quick-label">Employment Type</span>
                            <span class="quick-value">
                                {{ $employmentTypeText }}
                            </span>
                        </div>
                    </div>


                    <div class="quick-info-item">
                        <div class="quick-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>

                        <div>
                            <span class="quick-label">Experience</span>
                            <span class="quick-value">
                                {{ $job->experience ?: 'Not specified' }}
                            </span>
                        </div>
                    </div>


                    <div class="quick-info-item">
                        <div class="quick-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>

                        <div>
                            <span class="quick-label">Location</span>
                            <span class="quick-value">
                                {{ $locationText }}
                            </span>
                        </div>
                    </div>

                </div>

            </div>

        </section>


        {{-- =========================
             MAIN CONTENT
        ========================== --}}
        <div class="job-main-grid">

            {{-- LEFT CONTENT --}}
            <main>

                {{-- Job Description --}}
                <section class="job-card">

                    <div class="job-card-header">
                        <h2 class="job-card-title">
                            <i class="fas fa-align-left"></i>
                            Job Description
                        </h2>
                    </div>

                    <div class="job-card-body">

                        @if(!empty($job->description))

                            <div class="job-description">{{ $job->description }}</div>

                        @else

                            <div class="job-empty-note">
                                No job description has been provided.
                            </div>

                        @endif

                    </div>

                </section>


                {{-- Job Requirements --}}
                <section class="job-card">

                    <div class="job-card-header">
                        <h2 class="job-card-title">
                            <i class="fas fa-clipboard-check"></i>
                            Job Requirements
                        </h2>
                    </div>

                    <div class="job-card-body">

                        <div class="details-list">

                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <div>
                                    <span class="detail-label">Qualification</span>
                                    <span class="detail-value">
                                        {{ $job->qualification ?: 'Not specified' }}
                                    </span>
                                </div>
                            </div>


                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <div>
                                    <span class="detail-label">Experience</span>
                                    <span class="detail-value">
                                        {{ $job->experience ?: 'Not specified' }}
                                    </span>
                                </div>
                            </div>


                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-laptop-house"></i>
                                </div>
                                <div>
                                    <span class="detail-label">Work Mode</span>
                                    <span class="detail-value">
                                        {{ $workModeText }}
                                    </span>
                                </div>
                            </div>


                            <div class="detail-row">
                                <div class="detail-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div>
                                    <span class="detail-label">Posted</span>
                                    <span class="detail-value">
                                        {{ $job->created_at
                                            ? $job->created_at->format('d M Y')
                                            : 'Not available'
                                        }}
                                    </span>
                                </div>
                            </div>

                        </div>

                    </div>

                </section>


                {{-- Skills --}}
                <section class="job-card">

                    <div class="job-card-header">
                        <h2 class="job-card-title">
                            <i class="fas fa-code"></i>
                            Required Skills
                        </h2>
                    </div>

                    <div class="job-card-body">

                        @if(count($skills))

                            <div class="skills-list">

                                @foreach($skills as $skill)
                                    <span class="skill-tag">
                                        {{ trim($skill) }}
                                    </span>
                                @endforeach

                            </div>

                        @else

                            <div class="job-empty-note">
                                No specific skills were listed for this position.
                            </div>

                        @endif

                    </div>

                </section>


                {{-- Location Details --}}
                <section class="job-card">

                    <div class="job-card-header">
                        <h2 class="job-card-title">
                            <i class="fas fa-map-marker-alt"></i>
                            Location Details
                        </h2>
                    </div>

                    <div class="job-card-body">

                        @if($hasLocationDetails)

                            <div class="details-list">

                                @if(!empty($job->city))
                                    <div class="detail-row">
                                        <div class="detail-icon">
                                            <i class="fas fa-city"></i>
                                        </div>
                                        <div>
                                            <span class="detail-label">City</span>
                                            <span class="detail-value">{{ ucfirst($job->city) }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($job->district))
                                    <div class="detail-row">
                                        <div class="detail-icon">
                                            <i class="fas fa-map"></i>
                                        </div>
                                        <div>
                                            <span class="detail-label">District</span>
                                            <span class="detail-value">{{ ucfirst($job->district) }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($job->state))
                                    <div class="detail-row">
                                        <div class="detail-icon">
                                            <i class="fas fa-location-dot"></i>
                                        </div>
                                        <div>
                                            <span class="detail-label">State</span>
                                            <span class="detail-value">{{ ucfirst($job->state) }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if(!empty($job->country))
                                    <div class="detail-row">
                                        <div class="detail-icon">
                                            <i class="fas fa-globe"></i>
                                        </div>
                                        <div>
                                            <span class="detail-label">Country</span>
                                            <span class="detail-value">{{ ucfirst($job->country) }}</span>
                                        </div>
                                    </div>
                                @endif

                            </div>

                        @else

                            <div class="job-empty-note">
                                No location details have been provided.
                            </div>

                        @endif

                    </div>

                </section>

            </main>


            {{-- =========================
                 RIGHT SIDEBAR
            ========================== --}}
            <aside class="job-sidebar">


                {{-- Apply Card --}}
                <section class="job-card apply-card">

                    <div class="apply-actions-block">

                        <h2 class="apply-card-title">
                            Interested in this job?
                        </h2>

                        <p class="apply-card-text">
                            Take the next step and apply for this opportunity.
                        </p>


                        @if($hasApplied)

                            <div class="applied-button">
                                <i class="fas fa-circle-check"></i>
                                Application Submitted
                            </div>

                        @else

                            {{-- Change this route name only if your application route differs. --}}
                            @if($canApply)

                                <form method="POST"
                                      action="{{ route('employee.jobs.apply', $job->id) }}">

                                    @csrf

                                    <button type="submit" class="apply-button">
                                        <i class="fas fa-paper-plane"></i>
                                        Apply Now
                                    </button>

                                </form>

                            @else

                                <button type="button"
                                        class="apply-button"
                                        onclick="alert('Application route is not configured yet.')">
                                    <i class="fas fa-paper-plane"></i>
                                    Apply Now
                                </button>

                            @endif

                        @endif


                        @if($isSaved)

                            <div class="save-button saved">
                                <i class="fas fa-bookmark"></i>
                                Job Saved
                            </div>

                        @else

                            @if($canSave)

                                <form method="POST"
                                      action="{{ route('employee.jobs.save', $job->id) }}">

                                    @csrf

                                    <button type="submit" class="save-button">
                                        <i class="far fa-bookmark"></i>
                                        Save Job
                                    </button>

                                </form>

                            @else

                                <button type="button"
                                        class="save-button"
                                        onclick="alert('Save job route is not configured yet.')">
                                    <i class="far fa-bookmark"></i>
                                    Save Job
                                </button>

                            @endif

                        @endif


                        <div class="sidebar-divider"></div>

                    </div>


                    <div class="sidebar-meta">

                        <div class="sidebar-meta-item">
                            <div class="sidebar-meta-icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <div class="sidebar-meta-label">Salary</div>
                                <div class="sidebar-meta-value">
                                    {{ $salaryDisplay ?: 'Not specified' }}
                                </div>
                            </div>
                        </div>


                        <div class="sidebar-meta-item">
                            <div class="sidebar-meta-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div>
                                <div class="sidebar-meta-label">Employment Type</div>
                                <div class="sidebar-meta-value">
                                    {{ $employmentTypeText }}
                                </div>
                            </div>
                        </div>


                        <div class="sidebar-meta-item">
                            <div class="sidebar-meta-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div>
                                <div class="sidebar-meta-label">Experience</div>
                                <div class="sidebar-meta-value">
                                    {{ $job->experience ?: 'Not specified' }}
                                </div>
                            </div>
                        </div>


                        <div class="sidebar-meta-item">
                            <div class="sidebar-meta-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div>
                                <div class="sidebar-meta-label">Posted On</div>
                                <div class="sidebar-meta-value">
                                    {{ $job->created_at
                                        ? $job->created_at->format('d M Y')
                                        : 'Not available'
                                    }}
                                </div>
                            </div>
                        </div>

                    </div>

                </section>


                {{-- Employer --}}
                @if($employerName)

                    <section class="job-card employer-card">

                        <div class="employer-heading">

                            <div class="employer-avatar">
                                {{ strtoupper(substr($employerName, 0, 1)) }}
                            </div>

                            <div>
                                <h3 class="employer-name">{{ $employerName }}</h3>
                                <div class="employer-sub">Hiring Employer</div>
                            </div>

                        </div>

                        <div class="employer-note">
                            Review the job details and submit your application
                            if this opportunity matches your profile.
                        </div>

                    </section>

                @endif

            </aside>

        </div>


        {{-- =========================
             BACK
        ========================== --}}
        <div class="back-area">

            <a href="{{ route('employee.jobs.index') }}" class="back-button">
                <i class="fas fa-arrow-left"></i>
                Back to Jobs
            </a>

        </div>

    </div>

</div>


{{-- =========================
     MOBILE STICKY ACTION BAR
     (shown on tablets / phones only)
========================== --}}
<div class="mobile-action-bar">

    {{-- Save --}}
    @if($isSaved)

        <span class="mobile-save-btn saved" title="Job saved">
            <i class="fas fa-bookmark"></i>
        </span>

    @elseif($canSave)

        <form method="POST" action="{{ route('employee.jobs.save', $job->id) }}">
            @csrf
            <button type="submit" class="mobile-save-btn" aria-label="Save job">
                <i class="far fa-bookmark"></i>
            </button>
        </form>

    @else

        <button type="button"
                class="mobile-save-btn"
                aria-label="Save job"
                onclick="alert('Save job route is not configured yet.')">
            <i class="far fa-bookmark"></i>
        </button>

    @endif


    {{-- Apply --}}
    <div class="mobile-apply-form">

        @if($hasApplied)

            <div class="applied-button">
                <i class="fas fa-circle-check"></i>
                Application Submitted
            </div>

        @elseif($canApply)

            <form method="POST" action="{{ route('employee.jobs.apply', $job->id) }}">
                @csrf
                <button type="submit" class="apply-button">
                    <i class="fas fa-paper-plane"></i>
                    Apply Now
                </button>
            </form>

        @else

            <button type="button"
                    class="apply-button"
                    onclick="alert('Application route is not configured yet.')">
                <i class="fas fa-paper-plane"></i>
                Apply Now
            </button>

        @endif

    </div>

</div>


<div class="job-toast" id="job-toast" role="status" aria-live="polite"></div>


<script>

    function showJobToast(message) {

        const toast = document.getElementById('job-toast');

        if (!toast) {
            return;
        }

        toast.textContent = message;
        toast.classList.add('show');

        clearTimeout(window.__jobToastTimer);

        window.__jobToastTimer = setTimeout(function () {
            toast.classList.remove('show');
        }, 2200);
    }


    function shareJob() {

        const shareData = {
            title: document.title,
            url: window.location.href
        };

        if (navigator.share) {

            navigator.share(shareData).catch(function () {});

            return;
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {

            navigator.clipboard
                .writeText(shareData.url)
                .then(function () {
                    showJobToast('Link copied to clipboard');
                })
                .catch(function () {
                    showJobToast('Could not copy the link');
                });

            return;
        }

        showJobToast('Sharing is not supported on this device');
    }

</script>

@endsection