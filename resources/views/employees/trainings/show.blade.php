
@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', $training->title)

@section('content')

@php
    $isEnrolled = !empty($enrollment);
    $progress = $isEnrolled ? min(100, max(0, (int) $enrollment->progress)) : 0;

    $moduleCount = $training->modules->count();
    $sessionCount = $training->modules->sum(fn($m) => $m->sessions->count());

    $isFull = $training->isFull();
    $mentorName = $training->mentor->name ?? 'Mentor';

    $enrolledCount = $enrolledCount ?? 0;

    $fmtDate = fn($date) => $date
        ? \Carbon\Carbon::parse($date)->format('d M Y')
        : null;

    $freeResources = ($resources ?? collect())->where('visibility', 'all');

    $hasPrerequisites = $training->required_software
        || $training->required_tools
        || $training->prior_knowledge
        || $training->equipment_needed
        || $training->preparation_instructions;

    $hasSchedule = $training->platform
        || $training->meeting_link
        || $training->schedule
        || $training->start_date
        || $training->end_date
        || $training->session_duration;
@endphp

<style>
/* =========================================================
   EMPLOYEE TRAINING DETAILS
========================================================= */

.ts-page,
.ts-page * {
    box-sizing: border-box;
}

.ts-page {
    --ts-blue: #3376F2;
    --ts-blue-dark: #245ED1;
    --ts-blue-light: #EEF4FF;
    --ts-green: #159957;
    --ts-purple: #7755D9;
    --ts-orange: #E99A28;
    --ts-text: #172033;
    --ts-muted: #748096;
    --ts-border: #E8EDF4;
    --ts-bg: #F6F8FC;

    min-height: 100vh;
    padding: 28px 24px 55px;
    background: var(--ts-bg);
    color: var(--ts-text);
    font-family: inherit;
    overflow-x: hidden;
}

.ts-wrap {
    width: 100%;
    max-width: 1320px;
    margin: 0 auto;
}

/* Back navigation */

.ts-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 10px 17px;
    background: #3376F2;
    color: #fff !important;
    border: 1px solid #3376F2;
    border-radius: 8px;
    text-decoration: none !important;
    font-size: 13px;
    font-weight: 650;
    margin-bottom: 20px;
    transition: all .2s ease;
    box-shadow: 0 3px 9px rgba(51, 118, 242, .15);
}

.ts-back:hover {
    background: #245ED1;
    border-color: #245ED1;
    color: #fff !important;
    transform: translateY(-1px);
    box-shadow: 0 5px 13px rgba(51, 118, 242, .22);
}

.ts-back i {
    font-size: 14px;
}

/* Alerts */

.ts-alert {
    padding: 13px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-radius: 10px;
    margin-bottom: 18px;
    font-size: 13px;
    font-weight: 600;
}

.ts-alert.success {
    background: #EAF8F0;
    border: 1px solid #CBEBD8;
    color: #16804B;
}

.ts-alert.error {
    background: #FFF0EF;
    border: 1px solid #F5D1CE;
    color: #BC3535;
}

/* Main layout */

.ts-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 335px;
    gap: 23px;
    align-items: start;
}

.ts-main,
.ts-side {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.ts-card {
    background: #fff;
    border: 1px solid var(--ts-border);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 3px 14px rgba(20, 40, 80, .035);
    min-width: 0;
}

.ts-card-body {
    padding: 25px;
}

/* HERO */

.ts-cover {
    height: 310px;
    position: relative;
    background: #E8EEF8;
    overflow: hidden;
}

.ts-cover img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.ts-cover::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        transparent 40%,
        rgba(13, 24, 45, .68) 100%
    );
    pointer-events: none;
}

.ts-cover-badges {
    position: absolute;
    bottom: 20px;
    left: 24px;
    z-index: 2;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.ts-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    border-radius: 6px;
    background: #fff;
    color: #2865D8;
    font-size: 10px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: .45px;
}

.ts-chip.dark {
    background: rgba(20, 32, 55, .82);
    color: #fff;
}

.ts-hero-content {
    padding: 27px;
}

.ts-title {
    font-size: 27px;
    line-height: 1.35;
    font-weight: 800;
    letter-spacing: -.55px;
    color: #172033;
    margin: 0 0 18px;
    overflow-wrap: anywhere;
}

.ts-mentor {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 17px;
}

.ts-mentor-avatar {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #EAF1FF;
    color: var(--ts-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    font-weight: 800;
}

.ts-mentor-info small {
    display: block;
    color: var(--ts-muted);
    font-size: 11px;
    margin-bottom: 3px;
}

.ts-mentor-info strong {
    font-size: 13.5px;
    font-weight: 750;
}

.ts-short {
    margin: 0;
    color: #566176;
    font-size: 14px;
    line-height: 1.8;
}

/* Hero statistics */

.ts-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 11px;
    margin-top: 23px;
}

.ts-stat {
    padding: 15px 10px;
    text-align: center;
    background: #F8FAFD;
    border: 1px solid #EDF1F6;
    border-radius: 10px;
    min-width: 0;
}

.ts-stat i {
    display: block;
    color: var(--ts-blue);
    font-size: 18px;
    margin-bottom: 8px;
}

.ts-stat strong {
    display: block;
    color: #263249;
    font-size: 13px;
    font-weight: 750;
    overflow-wrap: anywhere;
    margin-bottom: 4px;
}

.ts-stat span {
    display: block;
    font-size: 10.5px;
    color: var(--ts-muted);
}

/* SECTION HEADINGS */

.ts-h {
    display: flex;
    align-items: center;
    gap: 11px;
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 20px;
    color: #1D293D;
}

.ts-h-icon {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 9px;
    font-size: 15px;
}

.ts-h-icon.blue {
    background: #EAF1FF;
    color: #3376F2;
}

.ts-h-icon.green {
    background: #E9F8EF;
    color: #159957;
}

.ts-h-icon.purple {
    background: #F2EEFF;
    color: #7755D9;
}

.ts-h-icon.orange {
    background: #FFF5E7;
    color: #E99A28;
}

/* TRAINING DETAILS */

.ts-detail-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 11px;
    margin-bottom: 19px;
}

.ts-detail-box {
    padding: 14px 10px;
    background: #F8FAFD;
    border: 1px solid #EDF1F6;
    border-radius: 10px;
    text-align: center;
}

.ts-detail-box i {
    display: block;
    font-size: 18px;
    color: var(--ts-blue);
    margin-bottom: 7px;
}

.ts-detail-box strong {
    display: block;
    font-size: 17px;
    font-weight: 800;
    margin-bottom: 3px;
}

.ts-detail-box span {
    color: var(--ts-muted);
    font-size: 10.5px;
}

/* Information list */

.ts-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    gap: 9px;
}

.ts-list.two-col {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.ts-list li {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 13px;
    border: 1px solid #EDF1F6;
    background: #FAFBFD;
    border-radius: 9px;
    color: #4C596D;
    font-size: 12.5px;
    line-height: 1.65;
    min-width: 0;
    overflow-wrap: anywhere;
}

.ts-list li > i {
    flex-shrink: 0;
    margin-top: 3px;
}

.ts-list.outcomes li > i {
    color: var(--ts-green);
}

.ts-list.reqs li > i {
    color: var(--ts-blue);
}

.ts-list a {
    color: var(--ts-blue);
    text-decoration: none;
    font-weight: 650;
}

.ts-list a:hover {
    text-decoration: underline;
}

/* DESCRIPTION */

.ts-text {
    font-size: 13.5px;
    color: #586579;
    line-height: 1.85;
    margin: 0;
    overflow-wrap: anywhere;
}

/* CURRICULUM */

.ts-module {
    border: 1px solid #E6EBF3;
    border-radius: 11px;
    overflow: hidden;
    margin-bottom: 11px;
    background: #fff;
}

.ts-module:last-child {
    margin-bottom: 0;
}

.ts-module-head {
    width: 100%;
    border: none;
    background: #F8FAFD;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 15px 16px;
    cursor: pointer;
    text-align: left;
    color: #263249;
    font-family: inherit;
    transition: background .2s;
}

.ts-module-head:hover {
    background: #F0F5FF;
}

.ts-module-left {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.ts-module-num {
    width: 31px;
    height: 31px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #EAF1FF;
    color: var(--ts-blue);
    border-radius: 8px;
    font-size: 12px;
    font-weight: 800;
}

.ts-module-title {
    font-size: 13px;
    font-weight: 750;
    overflow-wrap: anywhere;
}

.ts-module-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.ts-module-count {
    color: var(--ts-muted);
    font-size: 11px;
    font-weight: 600;
}

.ts-module-arrow {
    color: #738097;
    transition: transform .2s;
}

.ts-module.open .ts-module-arrow {
    transform: rotate(180deg);
}

.ts-module-body {
    display: none;
    padding: 5px 17px 12px;
}

.ts-module.open .ts-module-body {
    display: block;
}

.ts-session {
    display: flex;
    gap: 12px;
    padding: 13px 0;
    border-bottom: 1px solid #EEF1F5;
}

.ts-session:last-child {
    border-bottom: none;
}

.ts-session-icon {
    width: 31px;
    height: 31px;
    border-radius: 50%;
    background: #EAF1FF;
    color: var(--ts-blue);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-shrink: 0;
    font-size: 12px;
}

.ts-session-content {
    min-width: 0;
}

.ts-session-title {
    color: #27344A;
    font-size: 12.5px;
    font-weight: 750;
    margin-bottom: 4px;
}

.ts-session-desc {
    color: var(--ts-muted);
    font-size: 11.5px;
    line-height: 1.65;
}

.ts-session-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 7px;
}

.ts-tag {
    padding: 4px 8px;
    border-radius: 5px;
    background: #EEF3FF;
    color: #356BD1;
    font-size: 10px;
    font-weight: 700;
}

.ts-tag.red {
    background: #FFF0EF;
    color: #D64A4A;
}

/* RESOURCES */

.ts-resource {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border: 1px solid var(--ts-border);
    border-radius: 10px;
    text-decoration: none;
    color: var(--ts-text);
    margin-bottom: 9px;
    transition: .2s;
}

.ts-resource:last-child {
    margin-bottom: 0;
}

.ts-resource:hover {
    background: #F7FAFF;
    border-color: #C6D9FF;
    color: var(--ts-blue);
}

.ts-resource-icon {
    width: 37px;
    height: 37px;
    border-radius: 9px;
    background: #FFF0EF;
    color: #D84D4D;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 16px;
}

.ts-resource-name {
    flex: 1;
    min-width: 0;
    font-size: 12.5px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.ts-resource > i {
    color: var(--ts-muted);
    font-size: 13px;
}

/* REVIEWS */

.ts-review {
    padding: 15px 0;
    border-top: 1px solid #EDF0F5;
}

.ts-review:first-of-type {
    padding-top: 0;
    border-top: 0;
}

.ts-review-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.ts-review-name {
    font-size: 13px;
    font-weight: 750;
    color: #27344A;
}

.ts-review-stars {
    color: #F1A72E;
    font-size: 13px;
    letter-spacing: 1px;
}

/* LOCKED CONTENT */

.ts-locked {
    padding: 35px 25px;
    text-align: center;
    border: 1px dashed #BFD2F5;
    border-radius: 14px;
    background: linear-gradient(135deg, #F1F6FF, #F8F7FF);
}

.ts-locked-icon {
    width: 53px;
    height: 53px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    color: var(--ts-blue);
    font-size: 21px;
    margin: 0 auto 15px;
    box-shadow: 0 5px 15px rgba(51,118,242,.12);
}

.ts-locked h4 {
    font-size: 17px;
    font-weight: 800;
    margin: 0 0 8px;
}

.ts-locked p {
    max-width: 470px;
    margin: 0 auto 18px;
    color: var(--ts-muted);
    font-size: 12.5px;
    line-height: 1.75;
}

.ts-locked-points {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
}

.ts-locked-points span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid #DFE7F5;
    border-radius: 7px;
    padding: 7px 11px;
    font-size: 11px;
    font-weight: 650;
    color: #536176;
}

.ts-locked-points i {
    color: var(--ts-blue);
}

/* SIDEBAR */

.ts-side {
    position: sticky;
    top: 20px;
}

.ts-side-accent {
    height: 4px;
    background: linear-gradient(90deg, #3376F2, #6999F5);
}

.ts-side-body {
    padding: 22px;
}

.ts-side-title {
    font-size: 17px;
    font-weight: 800;
    color: #1C2940;
    margin: 0 0 7px;
}

.ts-side-sub {
    color: var(--ts-muted);
    font-size: 12.5px;
    line-height: 1.7;
    margin: 0 0 17px;
}

/* Buttons */

.ts-btn {
    width: 100%;
    min-height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 15px;
    border: 0;
    border-radius: 9px;
    text-decoration: none;
    font-family: inherit;
    font-size: 13px;
    font-weight: 750;
    cursor: pointer;
    transition: .2s;
}

.ts-btn.primary {
    background: var(--ts-blue);
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(51,118,242,.18);
}

.ts-btn.primary:hover {
    background: var(--ts-blue-dark);
    color: #fff;
    transform: translateY(-1px);
}

.ts-btn.success {
    background: #159957;
    color: #fff !important;
}

.ts-btn.success:hover {
    background: #117B46;
    color: #fff;
    transform: translateY(-1px);
}

.ts-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
    box-shadow: none;
    transform: none;
}

/* Enrolled status */

.ts-enrolled-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    border-radius: 6px;
    background: #EAF8F0;
    color: #16804B;
    font-size: 11px;
    font-weight: 750;
    margin-bottom: 19px;
}

/* Progress */

.ts-progress-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 9px;
}

.ts-progress-top span {
    color: #657187;
    font-size: 12px;
    font-weight: 650;
}

.ts-progress-top strong {
    font-size: 20px;
    color: var(--ts-blue);
    font-weight: 800;
}

.ts-progress-bar {
    height: 8px;
    border-radius: 50px;
    overflow: hidden;
    background: #EAF0FA;
    margin-bottom: 20px;
}

.ts-progress-bar div {
    height: 100%;
    border-radius: 50px;
    background: linear-gradient(90deg, #3376F2, #709BF5);
    transition: width .3s;
}

/* Full message */

.ts-full-note {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #FFF1EF;
    color: #BB4141;
    padding: 11px;
    border-radius: 8px;
    font-size: 11.5px;
    font-weight: 650;
    margin-bottom: 12px;
}

/* Sidebar list */

.ts-side-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #26334A;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 16px;
}

.ts-side-heading i {
    color: var(--ts-blue);
    font-size: 17px;
}

.ts-side-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ts-side-list li {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 0;
    border-bottom: 1px solid #EDF0F5;
}

.ts-side-list li:last-child {
    border-bottom: 0;
}

.ts-li-icon {
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #EEF4FF;
    color: var(--ts-blue);
    font-size: 14px;
}

.ts-li-content {
    min-width: 0;
}

.ts-side-list small {
    display: block;
    color: var(--ts-muted);
    font-size: 10.5px;
    margin-bottom: 3px;
}

.ts-side-list strong {
    display: block;
    color: #29364B;
    font-size: 12px;
    font-weight: 750;
    overflow-wrap: anywhere;
    line-height: 1.5;
}

/* Certificate */

.ts-cert {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    margin-top: 16px;
    background: #ECF9F1;
    border: 1px solid #D1EFDC;
    border-radius: 10px;
}

.ts-cert > i {
    font-size: 23px;
    color: #159957;
    flex-shrink: 0;
}

.ts-cert strong {
    display: block;
    color: #176A43;
    font-size: 12.5px;
    margin-bottom: 3px;
}

.ts-cert small {
    display: block;
    color: #5B806B;
    font-size: 10.5px;
    line-height: 1.5;
}

/* Schedule */

.ts-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.ts-info {
    padding: 12px;
    background: #F8FAFD;
    border: 1px solid #EDF1F6;
    border-radius: 9px;
    min-width: 0;
}

.ts-info small {
    display: block;
    color: var(--ts-muted);
    font-size: 10.5px;
    margin-bottom: 5px;
}

.ts-info strong {
    display: block;
    color: #29364B;
    font-size: 12px;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

.ts-info a {
    color: var(--ts-blue);
    text-decoration: none;
}

.ts-info a:hover {
    text-decoration: underline;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .ts-layout {
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 16px;
    }

    .ts-side-body {
        padding: 18px;
    }
}

@media (max-width: 900px) {
    .ts-layout {
        grid-template-columns: 1fr;
    }

    .ts-side {
        position: static;
        order: -1;
    }

    .ts-side {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
    }

    .ts-side > .ts-card:last-child {
        grid-column: 1 / -1;
    }
}

@media (max-width: 650px) {
    .ts-page {
        padding: 17px 12px 35px;
    }

    .ts-layout {
        gap: 15px;
    }

    .ts-main,
    .ts-side {
        gap: 15px;
    }

    .ts-side {
        display: flex;
    }

    .ts-card-body,
    .ts-hero-content {
        padding: 19px 16px;
    }

    .ts-cover {
        height: 210px;
    }

    .ts-title {
        font-size: 22px;
    }

    .ts-stats,
    .ts-detail-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .ts-list.two-col {
        grid-template-columns: 1fr;
    }

    .ts-h {
        font-size: 15px;
        margin-bottom: 16px;
    }

    .ts-locked {
        padding: 28px 16px;
    }

    .ts-module-head {
        padding: 13px 11px;
    }

    .ts-module-count {
        font-size: 10px;
    }

    .ts-module-left {
        gap: 8px;
    }
}

@media (max-width: 380px) {
    .ts-page {
        padding-left: 8px;
        padding-right: 8px;
    }

    .ts-cover {
        height: 180px;
    }

    .ts-title {
        font-size: 20px;
    }

    .ts-info-grid {
        grid-template-columns: 1fr;
    }

    .ts-module-right {
        gap: 6px;
    }
}
</style>

<div class="ts-page">
<div class="ts-wrap">

    {{-- BACK --}}
    <a href="{{ route($portal . '.trainings.index') }}" class="ts-back">
        <i class="bi bi-arrow-left"></i>
        Back to Trainings
    </a>

    {{-- ALERTS --}}
    @if(session('error'))
        <div class="ts-alert error">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="ts-alert success">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="ts-layout">

        {{-- MAIN CONTENT --}}
        <main class="ts-main">

            {{-- HERO / OVERVIEW --}}
            <section class="ts-card">

                <div class="ts-cover">
                    <img
                        src="{{ $training->thumbnail_url }}"
                        alt="{{ $training->title }}"
                        onerror="this.style.display='none';"
                    >

                    <div class="ts-cover-badges">

                        @if($training->level)
                            <span class="ts-chip">
                                <i class="bi bi-bar-chart"></i>
                                {{ ucfirst($training->level) }}
                            </span>
                        @endif

                        @if($training->category)
                            <span class="ts-chip dark">
                                {{ $training->category }}
                            </span>
                        @endif

                        @if($training->technology)
                            <span class="ts-chip dark">
                                {{ $training->technology }}
                            </span>
                        @endif

                    </div>
                </div>

                <div class="ts-hero-content">

                    <h1 class="ts-title">
                        {{ $training->title }}
                    </h1>

                    <div class="ts-mentor">

                        <div class="ts-mentor-avatar">
                            {{ strtoupper(mb_substr($mentorName, 0, 1)) }}
                        </div>

                        <div class="ts-mentor-info">
                            <small>Created and conducted by</small>
                            <strong>{{ $mentorName }}</strong>
                        </div>

                    </div>

                    @if($training->short_description)
                        <p class="ts-short">
                            {{ $training->short_description }}
                        </p>
                    @endif

                    <div class="ts-stats">

                        <div class="ts-stat">
                            <i class="bi bi-clock-history"></i>
                            <strong>{{ $training->duration ?: 'N/A' }}</strong>
                            <span>Duration</span>
                        </div>

                        <div class="ts-stat">
                            <i class="bi bi-play-circle"></i>
                            <strong>{{ $training->total_sessions ?: $sessionCount }}</strong>
                            <span>Total Sessions</span>
                        </div>

                        <div class="ts-stat">
                            <i class="bi bi-broadcast"></i>
                            <strong>{{ $training->training_type ? ucfirst($training->training_type) : 'N/A' }}</strong>
                            <span>Training Type</span>
                        </div>

                        <div class="ts-stat">
                            <i class="bi bi-translate"></i>
                            <strong>{{ $training->language ?: 'N/A' }}</strong>
                            <span>Language</span>
                        </div>

                    </div>

                </div>
            </section>

            {{-- TRAINING OVERVIEW --}}
            <section class="ts-card">
                <div class="ts-card-body">

                    <h2 class="ts-h">
                        <span class="ts-h-icon blue">
                            <i class="bi bi-info-circle"></i>
                        </span>
                        Training Overview
                    </h2>

                    <div class="ts-detail-grid">

                        <div class="ts-detail-box">
                            <i class="bi bi-journal-bookmark"></i>
                            <strong>{{ $moduleCount }}</strong>
                            <span>Modules</span>
                        </div>

                        <div class="ts-detail-box">
                            <i class="bi bi-play-btn"></i>
                            <strong>{{ $sessionCount }}</strong>
                            <span>Sessions</span>
                        </div>

                        <div class="ts-detail-box">
                            <i class="bi bi-people"></i>
                            <strong>{{ $enrolledCount }}</strong>
                            <span>Enrolled</span>
                        </div>

                        <div class="ts-detail-box">
                            <i class="bi bi-award"></i>
                            <strong>{{ $training->certificate_enabled ? 'Yes' : 'No' }}</strong>
                            <span>Certificate</span>
                        </div>

                    </div>

                    <ul class="ts-list reqs">

                        @if($training->mode)
                            <li>
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Mode: {{ ucfirst($training->mode) }}</span>
                            </li>
                        @endif

                        @if($training->start_date || $training->end_date)
                            <li>
                                <i class="bi bi-calendar-event"></i>
                                <span>
                                    {{ $fmtDate($training->start_date) ?: 'TBA' }}
                                    to
                                    {{ $fmtDate($training->end_date) ?: 'TBA' }}
                                </span>
                            </li>
                        @endif

                        @if($training->registration_deadline)
                            <li>
                                <i class="bi bi-hourglass-split"></i>
                                <span>
                                    Registration Deadline:
                                    {{ $fmtDate($training->registration_deadline) }}
                                </span>
                            </li>
                        @endif

                        @if($training->schedule)
                            <li>
                                <i class="bi bi-clock"></i>
                                <span>{{ $training->schedule }}</span>
                            </li>
                        @endif

                        @if($training->max_participants)
                            <li>
                                <i class="bi bi-person-check"></i>
                                <span>
                                    {{ max(0, $training->max_participants - $enrolledCount) }}
                                    of {{ $training->max_participants }} seats available
                                </span>
                            </li>
                        @endif

                        @if($training->certificate_enabled && (int) $training->certificate_min_progress < 100)
                            <li>
                                <i class="bi bi-patch-check"></i>
                                <span>
                                    Certificate requires
                                    {{ $training->certificate_min_progress }}% completion
                                </span>
                            </li>
                        @endif

                        @if(!empty($avgRating))
                            <li>
                                <i class="bi bi-star-fill"></i>
                                <span>{{ number_format($avgRating, 1) }} / 5 average learner rating</span>
                            </li>
                        @endif

                    </ul>

                </div>
            </section>

            {{-- ABOUT THIS TRAINING - MOVED TO LEFT COLUMN --}}
            @if($training->full_description)
                <section class="ts-card">
                    <div class="ts-card-body">

                        <h2 class="ts-h">
                            <span class="ts-h-icon blue">
                                <i class="bi bi-file-text"></i>
                            </span>
                            About This Training
                        </h2>

                        <p class="ts-text">
                            {!! nl2br(e($training->full_description)) !!}
                        </p>

                    </div>
                </section>
            @endif

            {{-- LEARNING OUTCOMES --}}
            @if($training->outcomes->count())
                <section class="ts-card">
                    <div class="ts-card-body">

                        <h2 class="ts-h">
                            <span class="ts-h-icon green">
                                <i class="bi bi-bullseye"></i>
                            </span>
                            What You'll Learn
                        </h2>

                        <ul class="ts-list outcomes two-col">

                            @foreach($training->outcomes as $outcome)
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>{{ $outcome->outcome }}</span>
                                </li>
                            @endforeach

                        </ul>

                    </div>
                </section>
            @endif

            {{-- PREREQUISITES --}}
            @if($hasPrerequisites)
                <section class="ts-card">
                    <div class="ts-card-body">

                        <h2 class="ts-h">
                            <span class="ts-h-icon purple">
                                <i class="bi bi-tools"></i>
                            </span>
                            Prerequisites & Tools
                        </h2>

                        <ul class="ts-list reqs">

                            @if($training->prior_knowledge)
                                <li>
                                    <i class="bi bi-check2-circle"></i>
                                    <span>Prior Knowledge: {{ $training->prior_knowledge }}</span>
                                </li>
                            @endif

                            @if($training->required_software)
                                <li>
                                    <i class="bi bi-laptop"></i>
                                    <span>Required Software: {{ $training->required_software }}</span>
                                </li>
                            @endif

                            @if($training->required_tools)
                                <li>
                                    <i class="bi bi-wrench-adjustable"></i>
                                    <span>Required Tools: {{ $training->required_tools }}</span>
                                </li>
                            @endif

                            @if($training->equipment_needed)
                                <li>
                                    <i class="bi bi-pc-display"></i>
                                    <span>Equipment: {{ $training->equipment_needed }}</span>
                                </li>
                            @endif

                            @if($training->preparation_instructions)
                                <li>
                                    <i class="bi bi-clipboard-check"></i>
                                    <span>{{ $training->preparation_instructions }}</span>
                                </li>
                            @endif

                        </ul>

                    </div>
                </section>
            @endif

            {{-- FREE RESOURCES --}}
            @if($freeResources->count())
                <section class="ts-card">
                    <div class="ts-card-body">

                        <h2 class="ts-h">
                            <span class="ts-h-icon blue">
                                <i class="bi bi-folder2-open"></i>
                            </span>
                            Free Learning Resources
                        </h2>

                        @foreach($freeResources as $resource)

                            <a
                                href="{{ $resource->file_path ? asset('storage/' . $resource->file_path) : $resource->external_url }}"
                                target="_blank"
                                rel="noopener"
                                class="ts-resource"
                            >

                                <span class="ts-resource-icon">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </span>

                                <span class="ts-resource-name">
                                    {{ $resource->title }}
                                </span>

                                <i class="bi bi-box-arrow-up-right"></i>

                            </a>

                        @endforeach

                    </div>
                </section>
            @endif

            {{-- LEARNER REVIEWS --}}
            @if(($reviews ?? collect())->count())
                <section class="ts-card">
                    <div class="ts-card-body">

                        <h2 class="ts-h">
                            <span class="ts-h-icon orange">
                                <i class="bi bi-star-fill"></i>
                            </span>
                            Learner Reviews
                        </h2>

                        @foreach($reviews as $rv)

                            <div class="ts-review">

                                <div class="ts-review-head">

                                    <strong class="ts-review-name">
                                        {{ $rv->name }}
                                    </strong>

                                    <span class="ts-review-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= (int) $rv->rating ? '★' : '☆' }}
                                        @endfor
                                    </span>

                                </div>

                                @if($rv->comment)
                                    <p class="ts-text" style="margin-top:7px;">
                                        {{ $rv->comment }}
                                    </p>
                                @endif

                            </div>

                        @endforeach

                    </div>
                </section>
            @endif

            {{-- NOT ENROLLED --}}
            @if(!$isEnrolled)

                <section class="ts-locked">

                    <div class="ts-locked-icon">
                        <i class="bi bi-lock-fill"></i>
                    </div>

                    <h4>Unlock the Complete Training</h4>

                    <p>
                        Register for this training to access the complete
                        curriculum, detailed lessons, session materials,
                        learning resources and live training information.
                    </p>

                    <div class="ts-locked-points">

                        <span>
                            <i class="bi bi-bullseye"></i>
                            Learning Outcomes
                        </span>

                        <span>
                            <i class="bi bi-list-check"></i>
                            Requirements
                        </span>

                        <span>
                            <i class="bi bi-journal-bookmark"></i>
                            Full Curriculum
                        </span>

                        <span>
                            <i class="bi bi-file-earmark-pdf"></i>
                            Learning Materials
                        </span>

                    </div>

                </section>

            @else

                {{-- REQUIREMENTS --}}
                @if($training->requirements->count())
                    <section class="ts-card">
                        <div class="ts-card-body">

                            <h2 class="ts-h">
                                <span class="ts-h-icon purple">
                                    <i class="bi bi-list-check"></i>
                                </span>
                                Training Requirements
                            </h2>

                            <ul class="ts-list reqs">

                                @foreach($training->requirements as $requirement)
                                    <li>
                                        <i class="bi bi-check-circle-fill"></i>
                                        <span>{{ $requirement->requirement }}</span>
                                    </li>
                                @endforeach

                            </ul>

                        </div>
                    </section>
                @endif

                {{-- CURRICULUM --}}
                @if($moduleCount)
                    <section class="ts-card">
                        <div class="ts-card-body">

                            <h2 class="ts-h">
                                <span class="ts-h-icon blue">
                                    <i class="bi bi-journal-bookmark-fill"></i>
                                </span>
                                Training Curriculum
                            </h2>

                            @foreach($training->modules as $mi => $module)

                                <div class="ts-module {{ $mi === 0 ? 'open' : '' }}">

                                    <button
                                        type="button"
                                        class="ts-module-head"
                                        aria-expanded="{{ $mi === 0 ? 'true' : 'false' }}"
                                        onclick="
                                            const module = this.closest('.ts-module');
                                            module.classList.toggle('open');
                                            this.setAttribute('aria-expanded', module.classList.contains('open'));
                                        "
                                    >

                                        <span class="ts-module-left">

                                            <span class="ts-module-num">
                                                {{ str_pad($mi + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>

                                            <span class="ts-module-title">
                                                {{ $module->title }}
                                            </span>

                                        </span>

                                        <span class="ts-module-right">

                                            <span class="ts-module-count">
                                                {{ $module->sessions->count() }}
                                                {{ \Illuminate\Support\Str::plural('session', $module->sessions->count()) }}
                                            </span>

                                            <i class="bi bi-chevron-down ts-module-arrow"></i>

                                        </span>

                                    </button>

                                    <div class="ts-module-body">

                                        @forelse($module->sessions as $si => $session)

                                            <div class="ts-session">

                                                <span class="ts-session-icon">
                                                    <i class="bi bi-play-fill"></i>
                                                </span>

                                                <div class="ts-session-content">

                                                    <div class="ts-session-title">
                                                        {{ $si + 1 }}. {{ $session->title }}
                                                    </div>

                                                    @if($session->description)
                                                        <div class="ts-session-desc">
                                                            {{ \Illuminate\Support\Str::limit($session->description, 160) }}
                                                        </div>
                                                    @endif

                                                    @if($session->video_path || $session->pdf_path)

                                                        <div class="ts-session-tags">

                                                            @if($session->video_path)
                                                                <span class="ts-tag">
                                                                    <i class="bi bi-camera-video"></i>
                                                                    Video Lesson
                                                                </span>
                                                            @endif

                                                            @if($session->pdf_path)
                                                                <span class="ts-tag red">
                                                                    <i class="bi bi-file-earmark-pdf"></i>
                                                                    PDF Material
                                                                </span>
                                                            @endif

                                                        </div>

                                                    @endif

                                                </div>

                                            </div>

                                        @empty

                                            <p class="ts-text" style="padding:12px 0;">
                                                No sessions available in this module yet.
                                            </p>

                                        @endforelse

                                    </div>

                                </div>

                            @endforeach

                        </div>
                    </section>
                @endif

            @endif

        </main>

        {{-- SIDEBAR --}}
        <aside class="ts-side">

            {{-- ENROLLMENT / PROGRESS CARD --}}
            <section class="ts-card">

                <div class="ts-side-accent"></div>

                <div class="ts-side-body">

                    @if($isEnrolled)

                        <span class="ts-enrolled-pill">
                            <i class="bi bi-check-circle-fill"></i>
                            Successfully Enrolled
                        </span>

                        <div class="ts-progress-top">
                            <span>Your Learning Progress</span>
                            <strong>{{ $progress }}%</strong>
                        </div>

                        <div
                            class="ts-progress-bar"
                            role="progressbar"
                            aria-valuenow="{{ $progress }}"
                            aria-valuemin="0"
                            aria-valuemax="100"
                        >
                            <div style="width: {{ $progress }}%;"></div>
                        </div>

                        <a
                            href="{{ route($portal . '.trainings.learn', $training) }}"
                            class="ts-btn success"
                        >
                            <i class="bi bi-play-circle-fill"></i>

                            {{ $progress > 0 ? 'Continue Learning' : 'Start Learning' }}
                        </a>

                    @else

                        <h3 class="ts-side-title">
                            Ready to Start Learning?
                        </h3>

                        <p class="ts-side-sub">
                            Join this training and take the next step
                            in developing your professional skills.
                        </p>

                        @if($isFull)
                            <div class="ts-full-note">
                                <i class="bi bi-exclamation-circle-fill"></i>
                                This training has reached its maximum capacity.
                            </div>
                        @endif

                        <form
                            action="{{ route($portal . '.trainings.enroll', $training) }}"
                            method="POST"
                            style="margin:0;"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="ts-btn primary"
                                {{ $isFull ? 'disabled' : '' }}
                            >
                                <i class="bi bi-journal-plus"></i>

                                {{ $isFull ? 'Training Full' : 'Register for Training' }}
                            </button>

                        </form>

                    @endif

                </div>

            </section>

            {{-- TRAINING INFORMATION --}}
            <section class="ts-card">

                <div class="ts-side-accent"></div>

                <div class="ts-side-body">

                    <h3 class="ts-side-heading">
                        <i class="bi bi-stars"></i>
                        Training Information
                    </h3>

                    <ul class="ts-side-list">

                        <li>
                            <span class="ts-li-icon">
                                <i class="bi bi-person-workspace"></i>
                            </span>

                            <div class="ts-li-content">
                                <small>Instructor / Mentor</small>
                                <strong>{{ $mentorName }}</strong>
                            </div>
                        </li>

                        <li>
                            <span class="ts-li-icon">
                                <i class="bi bi-bar-chart"></i>
                            </span>

                            <div class="ts-li-content">
                                <small>Difficulty Level</small>
                                <strong>
                                    {{ $training->level ? ucfirst($training->level) : 'All Levels' }}
                                </strong>
                            </div>
                        </li>

                        <li>
                            <span class="ts-li-icon">
                                <i class="bi bi-clock-history"></i>
                            </span>

                            <div class="ts-li-content">
                                <small>Total Duration</small>
                                <strong>{{ $training->duration ?: 'Not specified' }}</strong>
                            </div>
                        </li>

                        <li>
                            <span class="ts-li-icon">
                                <i class="bi bi-journal-bookmark"></i>
                            </span>

                            <div class="ts-li-content">
                                <small>Curriculum</small>
                                <strong>
                                    {{ $moduleCount }}
                                    {{ \Illuminate\Support\Str::plural('module', $moduleCount) }}
                                    ·
                                    {{ $sessionCount }}
                                    {{ \Illuminate\Support\Str::plural('session', $sessionCount) }}
                                </strong>
                            </div>
                        </li>

                        <li>
                            <span class="ts-li-icon">
                                <i class="bi bi-broadcast"></i>
                            </span>

                            <div class="ts-li-content">
                                <small>Training Type</small>
                                <strong>
                                    {{ $training->training_type ? ucfirst($training->training_type) : 'Not specified' }}
                                </strong>
                            </div>
                        </li>

                        <li>
                            <span class="ts-li-icon">
                                <i class="bi bi-translate"></i>
                            </span>

                            <div class="ts-li-content">
                                <small>Language</small>
                                <strong>{{ $training->language ?: 'Not specified' }}</strong>
                            </div>
                        </li>

                        @if($training->max_participants)
                            <li>
                                <span class="ts-li-icon">
                                    <i class="bi bi-people"></i>
                                </span>

                                <div class="ts-li-content">
                                    <small>Maximum Participants</small>
                                    <strong>{{ $training->max_participants }}</strong>
                                </div>
                            </li>
                        @endif

                    </ul>

                    @if($training->certificate_enabled)

                        <div class="ts-cert">

                            <i class="bi bi-patch-check-fill"></i>

                            <div>
                                <strong>Certificate Available</strong>
                                <small>
                                    Earn your certificate after meeting
                                    the training completion requirements.
                                </small>
                            </div>

                        </div>

                    @endif

                </div>

            </section>

            {{-- ENROLLED ONLY: SCHEDULE AND LIVE DETAILS --}}
            @if($isEnrolled && $hasSchedule)

                <section class="ts-card">

                    <div class="ts-side-accent"></div>

                    <div class="ts-side-body">

                        <h3 class="ts-side-heading">
                            <i class="bi bi-calendar-event"></i>
                            Schedule & Live Details
                        </h3>

                        <div class="ts-info-grid">

                            @if($training->start_date)
                                <div class="ts-info">
                                    <small>Start Date</small>
                                    <strong>{{ $fmtDate($training->start_date) }}</strong>
                                </div>
                            @endif

                            @if($training->end_date)
                                <div class="ts-info">
                                    <small>End Date</small>
                                    <strong>{{ $fmtDate($training->end_date) }}</strong>
                                </div>
                            @endif

                            @if($training->session_duration)
                                <div class="ts-info">
                                    <small>Session Duration</small>
                                    <strong>{{ $training->session_duration }}</strong>
                                </div>
                            @endif

                            @if($training->schedule)
                                <div class="ts-info">
                                    <small>Schedule</small>
                                    <strong>{{ $training->schedule }}</strong>
                                </div>
                            @endif

                            @if($training->platform)
                                <div class="ts-info">
                                    <small>Platform</small>
                                    <strong>{{ $training->platform }}</strong>
                                </div>
                            @endif

                            @if($training->meeting_link)
                                <div class="ts-info">
                                    <small>Live Meeting</small>
                                    <strong>
                                        <a
                                            href="{{ $training->meeting_link }}"
                                            target="_blank"
                                            rel="noopener"
                                        >
                                            Join Meeting
                                            <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </strong>
                                </div>
                            @endif

                        </div>

                    </div>

                </section>

            @endif

            {{-- ENROLLED ONLY: PRIVATE RESOURCES --}}
            @if($isEnrolled && $training->resources->count())

                <section class="ts-card">

                    <div class="ts-side-accent"></div>

                    <div class="ts-side-body">

                        <h3 class="ts-side-heading">
                            <i class="bi bi-folder2-open"></i>
                            Training Resources
                        </h3>

                        @foreach($training->resources as $resource)

                            <a
                                href="{{ asset('storage/' . $resource->file_path) }}"
                                target="_blank"
                                rel="noopener"
                                class="ts-resource"
                            >

                                <span class="ts-resource-icon">

                                    <i class="bi {{
                                        $resource->type === 'pdf'
                                            ? 'bi-file-earmark-pdf'
                                            : 'bi-file-earmark-text'
                                    }}"></i>

                                </span>

                                <span class="ts-resource-name">
                                    {{ $resource->title }}
                                </span>

                                <i class="bi bi-download"></i>

                            </a>

                        @endforeach

                    </div>

                </section>

            @endif

        </aside>

    </div>

</div>
</div>

@endsection
