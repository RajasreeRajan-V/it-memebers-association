
@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', 'Learn: ' . $training->title)

@section('content')

@php
    $progress     = max(0, min(100, (int) $enrollment->progress));
    $isCompleted  = $enrollment->status === 'completed';
    $moduleCount  = $training->modules->count();
    $sessionCount = $training->modules->sum(fn ($m) => $m->sessions->count());
    $showLive     = $training->training_type !== 'recorded' && $training->meeting_link;
    $completedIds = $completedIds ?? [];
    $blockers     = $blockers ?? [];
    $sessionNo    = 0;
@endphp

<style>
    :root {
        --tl-primary: #3376F2;
        --tl-primary-dark: #245ED1;
        --tl-primary-light: #EEF4FF;
        --tl-green: #16A34A;
        --tl-orange: #F59E0B;
        --tl-red: #DC5050;
        --tl-bg: #F7F9FC;
        --tl-text: #172033;
        --tl-muted: #667085;
        --tl-border: #E5EAF2;
        --tl-shadow: 0 4px 18px rgba(15, 23, 42, .045);
    }

    .tl-page,
    .tl-page * {
        box-sizing: border-box;
        -webkit-text-size-adjust: 100%;
    }

    .tl-page {
        background: var(--tl-bg);
        min-height: 100vh;
        padding: 28px 24px 50px;
        color: var(--tl-text);
        overflow-x: hidden;
    }

    .tl-wrap {
        max-width: 1280px;
        margin: 0 auto;
    }

    /* Alerts */
    .tl-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 13.5px;
        font-weight: 600;
        background: #EAF8F0;
        color: #16764C;
        border: 1px solid #CBEEDC;
    }

    .tl-alert.err {
        background: #FEF2F2;
        color: #B91C1C;
        border-color: #FECACA;
    }

    /* Header */
    .tl-header {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--tl-border);
        border-radius: 16px;
        padding: 27px 30px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        box-shadow: var(--tl-shadow);
    }

    .tl-header::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        right: -100px;
        top: -145px;
        border-radius: 50%;
        background: rgba(51, 118, 242, .055);
        pointer-events: none;
    }

    .tl-header-main {
        position: relative;
        z-index: 1;
        min-width: 0;
        flex: 1;
    }

    .tl-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: var(--tl-primary);
        color: #fff !important;
        padding: 9px 15px;
        border-radius: 8px;
        text-decoration: none !important;
        font-size: 12.5px;
        font-weight: 650;
        margin-bottom: 18px;
        transition: .2s ease;
    }

    .tl-back:hover {
        background: var(--tl-primary-dark);
        transform: translateY(-1px);
    }

    .tl-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: var(--tl-primary-light);
        color: var(--tl-primary);
        border: 1px solid #DCE8FF;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 750;
        letter-spacing: .45px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .tl-title {
        font-size: 26px;
        line-height: 1.35;
        font-weight: 750;
        letter-spacing: -.5px;
        margin: 0 0 13px;
        color: #172033;
        word-break: break-word;
    }

    .tl-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tl-meta span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 7px;
        background: #F8FAFD;
        border: 1px solid #E9EEF5;
        font-size: 11.5px;
        font-weight: 600;
        color: #596579;
    }

    .tl-meta i {
        color: var(--tl-primary);
    }

    /* Progress ring */
    .tl-ring-wrap {
        position: relative;
        z-index: 1;
        text-align: center;
        flex-shrink: 0;
    }

    .tl-ring {
        width: 108px;
        height: 108px;
        border-radius: 50%;
        background: conic-gradient(
            var(--tl-primary) calc(var(--p) * 1%),
            #E9EEF7 0
        );
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .tl-ring.done {
        background: conic-gradient(var(--tl-green) 100%, #E9EEF7 0);
    }

    .tl-ring-inner {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .tl-ring-inner strong {
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
    }

    .tl-ring-inner span {
        font-size: 10px;
        color: var(--tl-muted);
        margin-top: 5px;
    }

    /* Main layout */
    .tl-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 22px;
        align-items: start;
    }

    .tl-main,
    .tl-side {
        display: flex;
        flex-direction: column;
        gap: 17px;
        min-width: 0;
    }

    .tl-side {
        position: sticky;
        top: 18px;
    }

    .tl-card {
        background: #fff;
        border: 1px solid var(--tl-border);
        border-radius: 13px;
        box-shadow: var(--tl-shadow);
        overflow: hidden;
    }

    .tl-card-body {
        padding: 20px;
    }

    .tl-accent {
        height: 3px;
        background: var(--tl-primary);
    }

    .tl-h {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 17px;
        color: var(--tl-text);
    }

    .tl-h-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .tl-h-icon.blue {
        background: #EAF1FF;
        color: var(--tl-primary);
    }

    .tl-h-icon.orange {
        background: #FFF5E5;
        color: var(--tl-orange);
    }

    .tl-h-icon.green {
        background: #E9F8EF;
        color: var(--tl-green);
    }

    /* Live session banner */
    .tl-live {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        padding: 18px 20px;
        border-radius: 13px;
        background: #EFF5FF;
        border: 1px solid #D8E6FF;
    }

    .tl-live-left {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .tl-live-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        flex-shrink: 0;
        background: #fff;
        color: var(--tl-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .tl-live strong {
        display: block;
        font-size: 13.5px;
        font-weight: 750;
        margin-bottom: 3px;
    }

    .tl-live small {
        color: var(--tl-muted);
        font-size: 12px;
    }

    /* Buttons */
    .tl-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 16px;
        border: 0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
        transition: .2s ease;
        white-space: nowrap;
    }

    .tl-btn.block {
        width: 100%;
        min-height: 44px;
        font-size: 13px;
    }

    .tl-btn.primary {
        background: var(--tl-primary);
        color: #fff !important;
    }

    .tl-btn.primary:hover {
        background: var(--tl-primary-dark);
        color: #fff !important;
        transform: translateY(-1px);
    }

    .tl-btn.success {
        background: #16A34A;
        color: #fff !important;
    }

    .tl-btn.success:hover {
        background: #12853D;
        transform: translateY(-1px);
    }

    .tl-btn.outline {
        background: #fff;
        color: #475467 !important;
        border: 1px solid #DCE2EB;
    }

    .tl-btn.outline:hover {
        border-color: var(--tl-primary);
        color: var(--tl-primary) !important;
        background: #F8FAFF;
    }

    .tl-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
        transform: none;
    }

    /* Module accordion */
    .tl-module {
        background: #fff;
        border: 1px solid var(--tl-border);
        border-radius: 13px;
        box-shadow: var(--tl-shadow);
        overflow: hidden;
    }

    .tl-module-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        width: 100%;
        padding: 17px 19px;
        border: 0;
        background: #fff;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        color: var(--tl-text);
    }

    .tl-module-head:hover {
        background: #F9FBFF;
    }

    .tl-module-left {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .tl-module-num {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        flex-shrink: 0;
        background: #EAF1FF;
        color: var(--tl-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
    }

    .tl-module-title {
        display: block;
        font-size: 14px;
        font-weight: 750;
        word-break: break-word;
    }

    .tl-module-sub {
        font-size: 11.5px;
        color: var(--tl-muted);
        margin-top: 4px;
    }

    .tl-module-arrow {
        color: #7B8798;
        transition: transform .2s ease;
        flex-shrink: 0;
    }

    .tl-module.open .tl-module-arrow {
        transform: rotate(180deg);
    }

    .tl-module-body {
        display: none;
        padding: 2px 18px 18px;
        border-top: 1px solid #EEF1F5;
    }

    .tl-module.open .tl-module-body {
        display: block;
    }

    /* Session cards */
    .tl-session {
        margin-top: 14px;
        border: 1px solid #E8EDF4;
        border-radius: 11px;
        background: #FAFBFD;
        padding: 16px;
        transition: border-color .2s ease;
    }

    .tl-session:hover {
        border-color: #CCD9EF;
    }

    .tl-session.is-done {
        border-color: #BBE5C9;
        background: #F5FBF7;
    }

    .tl-session-top {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        min-width: 0;
    }

    .tl-session-no {
        width: 29px;
        height: 29px;
        border-radius: 8px;
        flex-shrink: 0;
        background: #EAF1FF;
        color: var(--tl-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        font-weight: 800;
    }

    .tl-session-title {
        flex: 1;
        min-width: 0;
        font-size: 13.5px;
        font-weight: 750;
        margin: 5px 0 0;
        color: #253047;
        word-break: break-word;
    }

    .tl-session-duration {
        font-size: 11.5px;
        color: var(--tl-muted);
        margin-top: 7px;
        white-space: nowrap;
    }

    .tl-done-badge {
        color: var(--tl-green);
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        margin-top: 6px;
    }

    .tl-session-desc {
        font-size: 12.5px;
        color: #667085;
        line-height: 1.75;
        margin: 11px 0 0 40px;
    }

    .tl-video {
        margin: 14px 0 0 40px;
        border-radius: 10px;
        overflow: hidden;
        background: #0F172A;
    }

    .tl-video video {
        display: block;
        width: 100%;
        max-height: 420px;
        background: #0F172A;
    }

    .tl-session-actions {
        margin: 13px 0 0 40px;
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .tl-pdf {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 13px;
        border-radius: 8px;
        text-decoration: none !important;
        background: #FFF1F2;
        color: #D14350 !important;
        border: 1px solid #FFDDE1;
        font-size: 12px;
        font-weight: 700;
        transition: .2s ease;
    }

    .tl-pdf:hover {
        background: #FFE5E8;
    }

    .tl-live-mini {
        margin: 12px 0 0 40px;
        font-size: 12px;
        color: var(--tl-muted);
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }

    .tl-nav {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-top: 14px;
    }

    /* Empty state */
    .tl-empty {
        text-align: center;
        padding: 42px 20px;
        background: #fff;
        border: 1px dashed #D5DEEC;
        border-radius: 13px;
    }

    .tl-empty i {
        font-size: 32px;
        color: var(--tl-primary);
    }

    .tl-empty p {
        margin: 10px 0 0;
        color: var(--tl-muted);
        font-size: 13px;
    }

    /* Sidebar progress */
    .tl-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 6px;
        margin-bottom: 17px;
        font-size: 11.5px;
        font-weight: 750;
        background: #EAF1FF;
        color: var(--tl-primary);
    }

    .tl-status-pill.done {
        background: #E9F8EF;
        color: var(--tl-green);
    }

    .tl-bar-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
    }

    .tl-bar-top span {
        font-size: 12px;
        color: var(--tl-muted);
        font-weight: 600;
    }

    .tl-bar-top strong {
        font-size: 21px;
        font-weight: 800;
        color: var(--tl-primary);
    }

    .tl-bar {
        height: 8px;
        border-radius: 99px;
        background: #EAF0FB;
        overflow: hidden;
        margin: 9px 0 18px;
    }

    .tl-bar div {
        height: 100%;
        border-radius: 99px;
        background: var(--tl-primary);
        transition: width .3s ease;
    }

    .tl-bar.done div {
        background: var(--tl-green);
    }

    .tl-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
        margin-bottom: 17px;
    }

    .tl-stat {
        background: #F8FAFD;
        border: 1px solid #E9EEF5;
        border-radius: 9px;
        padding: 13px 8px;
        text-align: center;
    }

    .tl-stat strong {
        display: block;
        font-size: 19px;
        font-weight: 800;
        color: #253047;
    }

    .tl-stat span {
        font-size: 11px;
        color: var(--tl-muted);
    }

    .tl-completed-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px;
        border-radius: 9px;
        background: #E9F8EF;
        color: var(--tl-green);
        font-size: 12.5px;
        font-weight: 750;
    }

    .tl-stack {
        display: grid;
        gap: 10px;
    }

    .tl-stack form {
        margin: 0;
    }

    .tl-blockers {
        background: #FFF8E9;
        border: 1px solid #F3DDAF;
        color: #875A08;
        border-radius: 9px;
        padding: 11px 12px;
        font-size: 12px;
        margin-bottom: 2px;
    }

    .tl-blockers ul {
        margin: 6px 0 0 18px;
        padding: 0;
        line-height: 1.7;
    }

    /* Feedback */
    .tl-review label {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
        display: block;
        color: #475467;
    }

    .tl-review select,
    .tl-review textarea {
        width: 100%;
        border: 1px solid #DDE3EC;
        border-radius: 8px;
        padding: 10px 11px;
        font-size: 13px;
        margin-bottom: 13px;
        background: #fff;
        color: var(--tl-text);
        outline: none;
        transition: border-color .2s ease;
    }

    .tl-review select:focus,
    .tl-review textarea:focus {
        border-color: var(--tl-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .09);
    }

    .tl-review textarea {
        resize: vertical;
        min-height: 85px;
    }

    /* Resources */
    .tl-res {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 10px 11px;
        border: 1px solid var(--tl-border);
        border-radius: 9px;
        margin-bottom: 9px;
        text-decoration: none !important;
        color: var(--tl-text) !important;
        transition: .2s ease;
    }

    .tl-res:last-child {
        margin-bottom: 0;
    }

    .tl-res:hover {
        border-color: #BFD3FA;
        background: #F8FAFF;
        color: var(--tl-primary) !important;
    }

    .tl-res-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        background: #FFF5E5;
        color: var(--tl-orange);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .tl-res-name {
        flex: 1;
        min-width: 0;
        font-size: 12px;
        font-weight: 650;
        word-break: break-word;
    }

    .tl-res > i:last-child {
        color: #98A2B3;
        font-size: 12px;
    }

    /* Responsive */
    @media (max-width: 1050px) {
        .tl-layout {
            grid-template-columns: minmax(0, 1fr) 280px;
            gap: 16px;
        }
    }

    @media (max-width: 850px) {
        .tl-layout {
            grid-template-columns: 1fr;
        }

        .tl-side {
            position: static;
            order: -1;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
        }

        .tl-side > .tl-card:first-child {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 600px) {
        .tl-page {
            padding: 15px 11px 30px;
        }

        .tl-header {
            padding: 19px 16px;
            border-radius: 12px;
            flex-direction: column;
            align-items: flex-start;
            gap: 18px;
        }

        .tl-title {
            font-size: 21px;
        }

        .tl-ring-wrap {
            align-self: flex-start;
        }

        .tl-ring {
            width: 91px;
            height: 91px;
        }

        .tl-ring-inner {
            width: 71px;
            height: 71px;
        }

        .tl-ring-inner strong {
            font-size: 19px;
        }

        .tl-side {
            display: flex;
        }

        .tl-card-body {
            padding: 16px;
        }

        .tl-module-head {
            padding: 14px;
        }

        .tl-module-body {
            padding: 2px 12px 14px;
        }

        .tl-session {
            padding: 13px;
        }

        .tl-session-desc,
        .tl-video,
        .tl-session-actions,
        .tl-live-mini {
            margin-left: 0;
        }

        .tl-live {
            padding: 14px;
        }

        .tl-live .tl-btn {
            width: 100%;
        }

        .tl-session-top {
            flex-wrap: wrap;
        }

        .tl-done-badge {
            margin-left: 40px;
        }

        .tl-session-duration {
            margin-left: 40px;
        }

        .tl-nav {
            flex-direction: column;
        }

        .tl-nav .tl-btn {
            width: 100%;
        }
    }

    @media (max-width: 380px) {
        .tl-page {
            padding-left: 8px;
            padding-right: 8px;
        }

        .tl-meta span {
            font-size: 10.5px;
            padding: 6px 8px;
        }

        .tl-btn {
            white-space: normal;
            text-align: center;
        }
    }
</style>

<div class="tl-page">
<div class="tl-wrap">

    @if (session('error'))
        <div class="tl-alert err">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="tl-alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="tl-header">

        <div class="tl-header-main">

            <a href="{{ route($portal . '.trainings.my-trainings') }}" class="tl-back">
                <i class="bi bi-arrow-left"></i>
                Back to My Trainings
            </a>

            <div>
                <span class="tl-label">
                    <i class="bi bi-play-circle-fill"></i>
                    Learning Mode
                </span>
            </div>

            <h1 class="tl-title">{{ $training->title }}</h1>

            <div class="tl-meta">
                <span>
                    <i class="bi bi-journal-bookmark"></i>
                    {{ $moduleCount }} {{ \Illuminate\Support\Str::plural('module', $moduleCount) }}
                </span>

                <span>
                    <i class="bi bi-collection-play"></i>
                    {{ $sessionCount }} {{ \Illuminate\Support\Str::plural('session', $sessionCount) }}
                </span>

                @if ($training->duration)
                    <span>
                        <i class="bi bi-clock-history"></i>
                        {{ $training->duration }}
                    </span>
                @endif

                @if ($training->level)
                    <span>
                        <i class="bi bi-bar-chart-fill"></i>
                        {{ ucfirst($training->level) }}
                    </span>
                @endif
            </div>
        </div>

        <div class="tl-ring-wrap">
            <div class="tl-ring {{ $isCompleted ? 'done' : '' }}" style="--p: {{ $progress }};">
                <div class="tl-ring-inner">
                    <strong>{{ $isCompleted ? '100' : $progress }}%</strong>
                    <span>{{ $isCompleted ? 'Completed' : 'Complete' }}</span>
                </div>
            </div>
        </div>

    </div>

    <div class="tl-layout">

        {{-- LEFT: LIVE SESSION + CURRICULUM --}}
        <div class="tl-main">

            @if ($showLive)
                <div class="tl-live">
                    <div class="tl-live-left">
                        <span class="tl-live-icon">
                            <i class="bi bi-camera-video-fill"></i>
                        </span>

                        <div>
                            <strong>
                                Live session{{ $training->platform ? ' on ' . $training->platform : '' }}
                            </strong>
                            <small>{{ $training->schedule ?: 'Join using the meeting link' }}</small>
                        </div>
                    </div>

                    <a href="{{ $training->meeting_link }}"
                       target="_blank"
                       rel="noopener"
                       class="tl-btn primary">
                        <i class="bi bi-box-arrow-up-right"></i>
                        Join Live Session
                    </a>
                </div>
            @endif

            @forelse ($training->modules as $mi => $module)

                <div class="tl-module {{ $mi === 0 ? 'open' : '' }}">

                    <button type="button"
                            class="tl-module-head"
                            onclick="this.parentElement.classList.toggle('open')">

                        <span class="tl-module-left">
                            <span class="tl-module-num">{{ $mi + 1 }}</span>

                            <span>
                                <span class="tl-module-title">{{ $module->title }}</span>

                                <span class="tl-module-sub">
                                    {{ $module->sessions->count() }}
                                    {{ \Illuminate\Support\Str::plural('session', $module->sessions->count()) }}
                                </span>
                            </span>
                        </span>

                        <i class="bi bi-chevron-down tl-module-arrow"></i>
                    </button>

                    <div class="tl-module-body">

                        @forelse ($module->sessions as $session)

                            @php
                                $sessionNo++;
                                $isDone = in_array($session->id, $completedIds);
                            @endphp

                            <div class="tl-session {{ $isDone ? 'is-done' : '' }}"
                                 id="session-{{ $session->id }}">

                                <div class="tl-session-top">

                                    <span class="tl-session-no">{{ $sessionNo }}</span>

                                    <h3 class="tl-session-title">{{ $session->title }}</h3>

                                    @if ($session->duration_minutes)
                                        <span class="tl-session-duration">
                                            <i class="bi bi-clock"></i>
                                            {{ $session->duration_minutes }} min
                                        </span>
                                    @endif

                                    @if ($isDone)
                                        <span class="tl-done-badge">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Completed
                                        </span>
                                    @endif

                                </div>

                                @if ($session->description)
                                    <div class="tl-session-desc">
                                        {!! nl2br(e($session->description)) !!}
                                    </div>
                                @endif

                                @if ($session->video_path)
                                    <div class="tl-video">
                                        <video controls
                                               preload="metadata"
                                               controlsList="nodownload">
                                            <source src="{{ asset('storage/' . $session->video_path) }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @endif

                                @if ($session->pdf_path)
                                    <div class="tl-session-actions">
                                        <a href="{{ asset('storage/' . $session->pdf_path) }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="tl-pdf">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                            View PDF
                                        </a>
                                    </div>
                                @endif

                                @if ($training->training_type !== 'recorded' && ($session->scheduled_at || $session->meeting_link))

                                    <div class="tl-live-mini">

                                        @if ($session->scheduled_at)
                                            <span>
                                                <i class="bi bi-calendar-event"></i>
                                                {{ \Carbon\Carbon::parse($session->scheduled_at)->format('d M Y, h:i A') }}
                                                {{ $training->timezone === 'Asia/Kolkata' ? 'IST' : $training->timezone }}
                                            </span>
                                        @endif

                                        @if ($session->meeting_link)
                                            <a href="{{ $session->meeting_link }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="tl-btn primary">
                                                <i class="bi bi-camera-video-fill"></i>
                                                Join this session
                                            </a>
                                        @endif

                                    </div>
                                @endif

                                @if (! $isCompleted)
                                    <div class="tl-session-actions">

                                        <form action="{{ route($portal . '.trainings.session.toggle', [$training, $session->id]) }}"
                                              method="POST"
                                              style="margin:0;">
                                            @csrf

                                            <input type="hidden"
                                                   name="completed"
                                                   value="{{ $isDone ? 0 : 1 }}">

                                            <button type="submit"
                                                    class="tl-btn {{ $isDone ? 'outline' : 'success' }}">
                                                <i class="bi {{ $isDone ? 'bi-arrow-counterclockwise' : 'bi-check2' }}"></i>

                                                {{ $isDone ? 'Mark as not done' : 'Mark as complete' }}
                                            </button>
                                        </form>

                                    </div>
                                @endif

                            </div>

                        @empty

                            <p style="margin:16px 0 0; color:var(--tl-muted); font-size:13px;">
                                No sessions in this module yet.
                            </p>

                        @endforelse

                    </div>
                </div>

            @empty

                <div class="tl-empty">
                    <i class="bi bi-journal-x"></i>
                    <p>No curriculum content added yet.</p>
                </div>

            @endforelse

        </div>

        {{-- RIGHT: PROGRESS, FEEDBACK AND RESOURCES --}}
        <aside class="tl-side">

            {{-- PROGRESS --}}
            <div class="tl-card">
                <div class="tl-accent"></div>

                <div class="tl-card-body">

                    <span class="tl-status-pill {{ $isCompleted ? 'done' : '' }}">
                        <i class="bi {{ $isCompleted ? 'bi-check-circle-fill' : 'bi-hourglass-split' }}"></i>
                        {{ $isCompleted ? 'Completed' : 'In Progress' }}
                    </span>

                    <div class="tl-bar-top">
                        <span>Your Progress</span>
                        <strong>{{ $isCompleted ? 100 : $progress }}%</strong>
                    </div>

                    <div class="tl-bar {{ $isCompleted ? 'done' : '' }}">
                        <div style="width: {{ $isCompleted ? 100 : $progress }}%;"></div>
                    </div>

                    <div class="tl-stats">
                        <div class="tl-stat">
                            <strong>{{ $moduleCount }}</strong>
                            <span>Modules</span>
                        </div>

                        <div class="tl-stat">
                            <strong>{{ $sessionCount }}</strong>
                            <span>Sessions</span>
                        </div>
                    </div>

                    <div class="tl-stack">

                        @if (! $isCompleted && count($blockers))
                            <div class="tl-blockers">
                                <strong>To finish this training:</strong>

                                <ul>
                                    @foreach ($blockers as $b)
                                        <li>{{ $b }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (! $isCompleted)

                            <form action="{{ route($portal . '.trainings.complete', $training) }}"
                                  method="POST"
                                  onsubmit="return confirm('Mark this training as completed?');">
                                @csrf

                                <button type="submit"
                                        class="tl-btn success block"
                                        {{ count($blockers) ? 'disabled' : '' }}>
                                    <i class="bi bi-check2-circle"></i>
                                    Complete Training
                                </button>
                            </form>

                        @else

                            <div class="tl-completed-note">
                                <i class="bi bi-check-circle-fill"></i>
                                Training Completed
                            </div>

                        @endif

                        <a href="{{ route($portal . '.trainings.my-trainings') }}"
                           class="tl-btn outline block">
                            <i class="bi bi-arrow-left"></i>
                            Back to My Trainings
                        </a>

                    </div>
                </div>
            </div>

            {{-- FEEDBACK --}}
            @if ($isCompleted)

                <div class="tl-card">
                    <div class="tl-accent"></div>

                    <div class="tl-card-body tl-review">

                        <h2 class="tl-h">
                            <span class="tl-h-icon blue">
                                <i class="bi bi-star-fill"></i>
                            </span>
                            Rate this training
                        </h2>

                        @if (!empty($review))
                            <p class="text-muted" style="font-size:12px; line-height:1.6;">
                                You rated this {{ $review->rating }}/5. Thank you!
                                You can update your feedback below.
                            </p>
                        @endif

                        <form action="{{ route($portal . '.trainings.review', $training) }}"
                              method="POST">
                            @csrf

                            @foreach ([
                                'rating' => 'Overall rating',
                                'content_rating' => 'Content quality',
                                'mentor_rating' => 'Mentor teaching',
                                'usefulness_rating' => 'Usefulness'
                            ] as $f => $label)

                                <label>{{ $label }}</label>

                                <select name="{{ $f }}"
                                        {{ $f === 'rating' ? 'required' : '' }}>
                                    <option value="">
                                        {{ $f === 'rating' ? 'Select rating' : 'Skip' }}
                                    </option>

                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}"
                                            {{ (int) old($f, $review->{$f} ?? 0) === $i ? 'selected' : '' }}>
                                            {{ $i }} / 5
                                        </option>
                                    @endfor
                                </select>

                            @endforeach

                            <label>Comments</label>

                            <textarea name="comment"
                                      rows="3"
                                      maxlength="2000"
                                      placeholder="Share your experience with this training...">{{ old('comment', $review->comment ?? '') }}</textarea>

                            <button type="submit" class="tl-btn primary block">
                                <i class="bi bi-send"></i>
                                Submit Feedback
                            </button>
                        </form>

                    </div>
                </div>

            @endif

            {{-- ADDITIONAL RESOURCES --}}
            @if ($training->resources->count())

                <div class="tl-card">
                    <div class="tl-accent"></div>

                    <div class="tl-card-body">

                        <h2 class="tl-h">
                            <span class="tl-h-icon orange">
                                <i class="bi bi-folder-fill"></i>
                            </span>
                            Additional Resources
                        </h2>

                        @foreach ($training->resources as $resource)

                            <a href="{{ $resource->file_path
                                ? asset('storage/' . $resource->file_path)
                                : $resource->external_url }}"
                               target="_blank"
                               rel="noopener"
                               class="tl-res">

                                <span class="tl-res-icon">
                                    <i class="bi {{ $resource->type === 'pdf'
                                        ? 'bi-file-earmark-pdf-fill'
                                        : ($resource->type === 'link'
                                            ? 'bi-link-45deg'
                                            : 'bi-file-earmark-text-fill') }}">
                                    </i>
                                </span>

                                <span class="tl-res-name">
                                    {{ $resource->title }}
                                </span>

                                <i class="bi {{ $resource->type === 'link'
                                    ? 'bi-box-arrow-up-right'
                                    : 'bi-download' }}">
                                </i>

                            </a>

                        @endforeach

                    </div>
                </div>

            @endif

        </aside>

    </div>

</div>
</div>

@endsection
