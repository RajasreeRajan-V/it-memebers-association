@extends('layouts.app')

@php($portal = 'student')

@section('title', 'Completed Sessions')

@section('content')

<style>
    /* =========================================================
       COMPLETED SESSIONS
       Scoped styles - avoids collision with global app styles
    ========================================================= */

    .cs-page {
        --cs-primary: #3376F2;
        --cs-primary-dark: #245FD1;
        --cs-primary-light: #EEF4FF;
        --cs-primary-lighter: #F6F9FF;

        --cs-green: #16A34A;
        --cs-green-light: #ECFDF3;

        --cs-orange: #F59E0B;
        --cs-orange-light: #FFF7E6;

        --cs-heading: #172033;
        --cs-text: #475569;
        --cs-muted: #94A3B8;

        --cs-border: #E8EDF5;
        --cs-bg: #F7F9FD;
        --cs-white: #FFFFFF;

        width: 100%;
        min-height: calc(100vh - 80px);
        padding: 28px 0 55px;
        background: var(--cs-bg);
        color: var(--cs-text);
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
    }

    .cs-page *,
    .cs-page *::before,
    .cs-page *::after {
        box-sizing: border-box;
    }

    .cs-page a {
        text-decoration: none !important;
    }

    .cs-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }


    /* =========================================================
       HEADER
    ========================================================= */

    .cs-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 26px;
        text-align: center;
    }

    .cs-header-left {
        min-width: 0;
        text-align: center;
    }

    .cs-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 8px;
        color: var(--cs-primary);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .cs-eyebrow i {
        font-size: 11px;
    }

    .cs-header h1 {
        margin: 0 0 7px;
        color: var(--cs-heading);
        font-size: 28px;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .cs-header p {
        margin: 0 auto;
        max-width: 520px;
        color: var(--cs-muted);
        font-size: 14px;
        line-height: 1.6;
    }


    /* =========================================================
       STATS
    ========================================================= */

    .cs-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .cs-stat {
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 94px;
        padding: 18px 20px;
        background: var(--cs-white);
        border: 1px solid var(--cs-border);
        border-radius: 16px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .025);
        transition:
            transform .2s ease,
            box-shadow .2s ease,
            border-color .2s ease;
    }

    .cs-stat:hover {
        transform: translateY(-2px);
        border-color: #DCE5F4;
        box-shadow: 0 9px 25px rgba(15, 23, 42, .06);
    }

    .cs-stat-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: var(--cs-primary-light);
        color: var(--cs-primary);
        font-size: 17px;
    }

    .cs-stat-icon.green {
        background: var(--cs-green-light);
        color: var(--cs-green);
    }

    .cs-stat-icon.amber {
        background: var(--cs-orange-light);
        color: var(--cs-orange);
    }

    .cs-stat-content {
        min-width: 0;
    }

    .cs-stat-num {
        margin-bottom: 3px;
        color: var(--cs-heading);
        font-size: 22px;
        line-height: 1.15;
        font-weight: 700;
    }

    .cs-stat-label {
        color: var(--cs-muted);
        font-size: 12.5px;
        line-height: 1.4;
    }


    /* =========================================================
       MAIN CARD
    ========================================================= */

    .cs-card {
        overflow: hidden;
        background: var(--cs-white);
        border: 1px solid var(--cs-border);
        border-radius: 17px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, .025);
    }

    .cs-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 19px 22px;
        border-bottom: 1px solid var(--cs-border);
    }

    .cs-card-title {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .cs-card-title-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: var(--cs-primary-light);
        color: var(--cs-primary);
        font-size: 14px;
    }

    .cs-card-head h2 {
        margin: 0;
        color: var(--cs-heading);
        font-size: 16px;
        line-height: 1.3;
        font-weight: 700;
    }

    .cs-card-head p {
        margin: 3px 0 0;
        color: var(--cs-muted);
        font-size: 12px;
    }

    .cs-link-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 36px;
        padding: 8px 13px;
        border: 1px solid var(--cs-border);
        border-radius: 9px;
        background: #fff;
        color: var(--cs-primary);
        font-size: 12.5px;
        font-weight: 600;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .cs-link-btn:hover {
        background: var(--cs-primary-light);
        border-color: #D7E3FF;
        color: var(--cs-primary-dark);
    }


    /* =========================================================
       TABLE
    ========================================================= */

    .cs-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cs-table {
        width: 100%;
        min-width: 780px;
        border-collapse: separate;
        border-spacing: 0;
    }

    .cs-table th {
        padding: 12px 22px;
        background: #FBFCFE;
        border-bottom: 1px solid var(--cs-border);
        color: #8B98AA;
        text-align: left;
        font-size: 11px;
        line-height: 1.3;
        font-weight: 700;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .cs-table td {
        padding: 15px 22px;
        border-bottom: 1px solid #EEF1F6;
        color: var(--cs-text);
        font-size: 13px;
        vertical-align: middle;
    }

    .cs-table tbody tr {
        transition: background .18s ease;
    }

    .cs-table tbody tr:hover {
        background: #FAFCFF;
    }

    .cs-table tbody tr:last-child td {
        border-bottom: 0;
    }


    /* =========================================================
       TOPIC
    ========================================================= */

    .cs-topic {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 190px;
    }

    .cs-topic-icon {
        width: 39px;
        height: 39px;
        flex: 0 0 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: var(--cs-primary-light);
        color: var(--cs-primary);
        font-size: 14px;
    }

    .cs-topic-info {
        min-width: 0;
    }

    .cs-topic-name {
        max-width: 220px;
        overflow: hidden;
        color: var(--cs-heading);
        font-size: 13px;
        font-weight: 600;
        line-height: 1.4;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .cs-topic-sub {
        margin-top: 3px;
        color: var(--cs-muted);
        font-size: 11px;
    }


    /* =========================================================
       MENTOR
    ========================================================= */

    .cs-mentor {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 150px;
    }

    .cs-avatar {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 50%;
        background: var(--cs-primary-light);
        color: var(--cs-primary);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .cs-mentor-name {
        color: var(--cs-heading);
        font-size: 13px;
        font-weight: 600;
    }

    .cs-mentor-role {
        margin-top: 2px;
        color: var(--cs-muted);
        font-size: 10.5px;
    }


    /* =========================================================
       DATE
    ========================================================= */

    .cs-date {
        white-space: nowrap;
        color: var(--cs-text);
        font-size: 12.5px;
        font-weight: 500;
    }

    .cs-date i {
        margin-right: 6px;
        color: var(--cs-muted);
        font-size: 12px;
    }


    /* =========================================================
       RATING
    ========================================================= */

    .cs-rating {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .cs-stars {
        display: inline-flex;
        align-items: center;
        gap: 2px;
    }

    .cs-stars i {
        font-size: 11px;
    }

    .cs-stars .on {
        color: var(--cs-orange);
    }

    .cs-stars .off {
        color: #E1E7EF;
    }

    .cs-rating-num {
        color: var(--cs-text);
        font-size: 11.5px;
        font-weight: 600;
    }

    .cs-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid #E9EDF3;
        border-radius: 999px;
        background: #F8FAFC;
        color: #8B98AA;
        font-size: 11px;
        font-weight: 500;
        white-space: nowrap;
    }


    /* =========================================================
       VIEW BUTTON
    ========================================================= */

    .cs-action {
        text-align: right !important;
    }

    .cs-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 33px;
        padding: 7px 12px;
        border: 1px solid #DCE7FF;
        border-radius: 8px;
        background: var(--cs-primary-light);
        color: var(--cs-primary);
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: all .2s ease;
    }

    .cs-view i {
        font-size: 10px;
        transition: transform .2s ease;
    }

    .cs-view:hover {
        background: var(--cs-primary);
        border-color: var(--cs-primary);
        color: #fff;
    }

    .cs-view:hover i {
        transform: translateX(2px);
    }


    /* =========================================================
       PAGINATION
    ========================================================= */

    .cs-pagination {
        display: flex;
        justify-content: center;
        padding: 16px 22px;
        border-top: 1px solid var(--cs-border);
    }

    .cs-pagination nav {
        width: auto;
    }

    .cs-pagination .pagination {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .cs-pagination .page-item {
        margin: 0;
    }

    .cs-pagination .page-link {
        min-width: 33px;
        height: 33px;
        padding: 0 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid var(--cs-border);
        border-radius: 8px !important;
        background: #fff;
        color: var(--cs-text);
        font-size: 12px;
        box-shadow: none;
        transition: all .2s ease;
    }

    .cs-pagination .page-link:hover {
        background: var(--cs-primary-light);
        border-color: #D7E3FF;
        color: var(--cs-primary);
    }

    .cs-pagination .page-item.active .page-link {
        background: var(--cs-primary);
        border-color: var(--cs-primary);
        color: #fff;
    }

    .cs-pagination .page-item.disabled .page-link {
        opacity: .45;
        pointer-events: none;
    }


    /* =========================================================
       EMPTY STATE
    ========================================================= */

    .cs-empty {
        padding: 64px 25px 70px;
        text-align: center;
    }

    .cs-empty-icon {
        width: 68px;
        height: 68px;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 8px solid #F6F8FF;
        border-radius: 50%;
        background: var(--cs-primary-light);
        color: var(--cs-primary);
        font-size: 23px;
    }

    .cs-empty h3 {
        margin: 0 0 7px;
        color: var(--cs-heading);
        font-size: 18px;
        line-height: 1.4;
        font-weight: 700;
    }

    .cs-empty p {
        max-width: 420px;
        margin: 0 auto 20px;
        color: var(--cs-muted);
        font-size: 13px;
        line-height: 1.65;
    }

    .cs-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 17px;
        border-radius: 9px;
        background: var(--cs-primary);
        color: #fff !important;
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: 0 5px 13px rgba(51, 118, 242, .18);
        transition: all .2s ease;
    }

    .cs-btn:hover {
        background: var(--cs-primary-dark);
        color: #fff !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(51, 118, 242, .23);
    }


    /* =========================================================
       TIP
    ========================================================= */

    .cs-tip {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 18px;
        padding: 15px 18px;
        border: 1px solid #DCE7FF;
        border-radius: 12px;
        background: #F4F8FF;
        color: #64748B;
        font-size: 12px;
        line-height: 1.6;
    }

    .cs-tip-icon {
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #E5EEFF;
        color: var(--cs-primary);
        font-size: 12px;
    }

    .cs-tip strong {
        color: var(--cs-heading);
        font-weight: 650;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 900px) {

        .cs-container {
            width: min(100% - 30px, 1180px);
        }

        .cs-stats {
            grid-template-columns: 1fr;
        }

        .cs-stat {
            min-height: 82px;
        }

    }


    @media (max-width: 768px) {

        /* iPhone / iOS Safari zooms in on any form field under 16px.
           16px keeps the page from zooming when a field is tapped. */
        .cs-page input,
        .cs-page select,
        .cs-page textarea {
            font-size: 16px !important;
        }

        /* ---- table becomes stacked cards ---- */

        .cs-table-wrap {
            overflow: visible;
        }

        .cs-table {
            display: block;
            min-width: 0;
        }

        .cs-table thead {
            display: none;
        }

        .cs-table tbody {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 16px;
        }

        .cs-table tbody tr {
            display: block;
            padding: 4px 16px 16px;
            border: 1px solid var(--cs-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 6px 18px rgba(15, 23, 42, .05);
        }

        .cs-table tbody tr:hover {
            background: #fff;
        }

        .cs-table tbody tr td,
        .cs-table tbody tr:last-child td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px dashed #E9EDF4;
            font-size: 13px;
            text-align: left;
        }

        .cs-table tbody tr td::before {
            content: attr(data-label);
            flex-shrink: 0;
            color: #8B98AA;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        /* topic = card title, no label */
        .cs-table tbody tr td.cs-topic-td,
        .cs-table tbody tr:last-child td.cs-topic-td {
            padding-top: 14px;
            border-bottom: 1px solid #EEF1F6;
        }

        .cs-table tbody tr td.cs-topic-td::before {
            display: none;
        }

        .cs-topic {
            min-width: 0;
        }

        .cs-topic-name {
            max-width: none;
            font-size: 14px;
            white-space: normal;
        }

        .cs-mentor {
            min-width: 0;
        }

        .cs-date-val {
            display: inline-flex;
            align-items: center;
        }

        /* action = full-width button, no label */
        .cs-table tbody tr td.cs-action,
        .cs-table tbody tr:last-child td.cs-action {
            display: block;
            padding: 14px 0 0;
            border-bottom: 0;
            text-align: center !important;
        }

        .cs-table tbody tr td.cs-action::before {
            display: none;
        }

        .cs-view {
            width: 100%;
            min-height: 42px;
            border-radius: 11px;
            font-size: 12.5px;
        }
    }


    @media (max-width: 640px) {

        .cs-page {
            padding: 20px 0 40px;
        }

        .cs-container {
            width: calc(100% - 24px);
        }

        .cs-header {
            margin-bottom: 20px;
        }

        .cs-header h1 {
            font-size: 23px;
        }

        .cs-header p {
            font-size: 13px;
        }

        .cs-stats {
            gap: 11px;
            margin-bottom: 18px;
        }

        .cs-stat {
            padding: 15px;
            border-radius: 13px;
        }

        .cs-stat:hover {
            transform: none;
        }

        .cs-card {
            border-radius: 14px;
        }

        .cs-card-head {
            align-items: flex-start;
            flex-direction: column;
            padding: 16px;
        }

        .cs-link-btn {
            width: 100%;
            min-height: 42px;
        }

        .cs-table tbody {
            padding: 14px;
        }

        .cs-pagination {
            padding: 14px;
        }

        .cs-tip {
            padding: 13px;
        }

        .cs-empty {
            padding: 50px 18px 55px;
        }

        .cs-btn {
            width: 100%;
            min-height: 42px;
        }
    }


    @media (max-width: 360px) {

        .cs-container {
            width: calc(100% - 16px);
        }

        .cs-table tbody tr {
            padding: 4px 13px 14px;
        }
    }
</style>

<div class="cs-page">


<div class="cs-container">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="cs-header">

        <div class="cs-header-left">

            <div class="cs-eyebrow">
                <i class="fa-solid fa-clock-rotate-left"></i>
                Session History
            </div>

            <h1>Completed Sessions</h1>

            <p>
                Review your past mentoring sessions and the ratings you gave.
            </p>

        </div>

    </div>


    {{-- =====================================================
         STATS
    ====================================================== --}}
    <div class="cs-stats">

        {{-- Completed --}}
        <div class="cs-stat">

            <div class="cs-stat-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="cs-stat-content">

                <div class="cs-stat-num">
                    {{ $totalSessions }}
                </div>

                <div class="cs-stat-label">
                    Completed sessions
                </div>

            </div>

        </div>


        {{-- Rated --}}
        <div class="cs-stat">

            <div class="cs-stat-icon">
                <i class="fa-solid fa-star"></i>
            </div>

            <div class="cs-stat-content">

                <div class="cs-stat-num">
                    {{ $ratedSessions }}
                </div>

                <div class="cs-stat-label">
                    Sessions rated
                </div>

            </div>

        </div>


        {{-- Average --}}
        <div class="cs-stat">

            <div class="cs-stat-icon amber">
                <i class="fa-solid fa-chart-simple"></i>
            </div>

            <div class="cs-stat-content">

                <div class="cs-stat-num">

                    @if($averageRating !== null)

                        {{ number_format($averageRating, 1) }}

                        <span style="
                            color:#F59E0B;
                            font-size:15px;
                            margin-left:2px;
                        ">★</span>

                    @else

                        —

                    @endif

                </div>

                <div class="cs-stat-label">
                    Average rating
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         SESSIONS CARD
    ====================================================== --}}
    <div class="cs-card">

        {{-- Card Header --}}
        <div class="cs-card-head">

            <div class="cs-card-title">

                <div class="cs-card-title-icon">
                    <i class="fa-solid fa-comments"></i>
                </div>

                <div>

                    <h2>Your sessions</h2>

                    <p>
                        Your completed mentoring history
                    </p>

                </div>

            </div>


            <a
                href="{{ route('student.sessions.upcoming') }}"
                class="cs-link-btn"
            >
                <i class="fa-regular fa-calendar"></i>
                Upcoming sessions
                <i class="fa-solid fa-arrow-right" style="font-size:10px;"></i>
            </a>

        </div>


        {{-- =================================================
             SESSIONS AVAILABLE
        ================================================== --}}
        @if($sessions->count())

            <div class="cs-table-wrap">

                <table class="cs-table">

                    <thead>

                        <tr>

                            <th>Topic</th>

                            <th>Mentor</th>

                            <th>Date</th>

                            <th>Your rating</th>

                            <th style="text-align:right;">Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($sessions as $s)

                            <tr>

                                {{-- Topic --}}
                                <td class="cs-topic-td" data-label="Topic">

                                    <div class="cs-topic">

                                        <div class="cs-topic-icon">
                                            <i class="fa-solid fa-comments"></i>
                                        </div>

                                        <div class="cs-topic-info">

                                            <div class="cs-topic-name">
                                                {{ $s->topic ?? 'Mentorship Session' }}
                                            </div>

                                            <div class="cs-topic-sub">
                                                Mentoring session
                                            </div>

                                        </div>

                                    </div>

                                </td>


                                {{-- Mentor --}}
                                <td data-label="Mentor">

                                    @if($s->mentor)

                                        <div class="cs-mentor">

                                            <div class="cs-avatar">
                                                {{ strtoupper(substr($s->mentor->name ?? 'M', 0, 1)) }}
                                            </div>

                                            <div>

                                                <div class="cs-mentor-name">
                                                    {{ $s->mentor->name ?? 'Mentor' }}
                                                </div>

                                                <div class="cs-mentor-role">
                                                    Mentor
                                                </div>

                                            </div>

                                        </div>

                                    @else

                                        <span class="cs-chip">
                                            <i class="fa-regular fa-user"></i>
                                            Mentor unavailable
                                        </span>

                                    @endif

                                </td>


                                {{-- Date --}}
                                <td class="cs-date" data-label="Date">

                                    <span class="cs-date-val">

                                        <i class="fa-regular fa-calendar"></i>

                                        {{ $s->session_date
                                            ? $s->session_date->format('d M Y')
                                            : '—'
                                        }}

                                    </span>

                                </td>


                                {{-- Rating --}}
                                <td data-label="Your rating">

                                    @if($s->feedback)

                                        <div class="cs-rating">

                                            <div class="cs-stars">

                                                @for($i = 1; $i <= 5; $i++)

                                                    <i class="
                                                        fa-solid
                                                        fa-star
                                                        {{ $i <= (int) $s->feedback->rating ? 'on' : 'off' }}
                                                    "></i>

                                                @endfor

                                            </div>

                                            <span class="cs-rating-num">
                                                {{ $s->feedback->rating }}/5
                                            </span>

                                        </div>

                                    @else

                                        <span class="cs-chip">

                                            <i class="fa-regular fa-star"></i>

                                            Not rated

                                        </span>

                                    @endif

                                </td>


                                {{-- Action --}}
                                <td class="cs-action" data-label="Action">

                                    <a
                                        href="{{ route('student.sessions.show', $s) }}"
                                        class="cs-view"
                                    >

                                        View details

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            {{-- =================================================
                 PAGINATION
            ================================================== --}}
            @if($sessions->hasPages())

                <div class="cs-pagination">

                    {{ $sessions->links() }}

                </div>

            @endif


        {{-- =================================================
             EMPTY STATE
        ================================================== --}}
        @else

            <div class="cs-empty">

                <div class="cs-empty-icon">

                    <i class="fa-regular fa-circle-check"></i>

                </div>

                <h3>
                    No completed sessions yet
                </h3>

                <p>
                    Sessions you finish with a mentor will appear here.
                    Find a mentor and start your first mentoring session.
                </p>

                <a
                    href="{{ route('student.mentors.index') }}"
                    class="cs-btn"
                >

                    <i class="fa-solid fa-user-plus"></i>

                    Find a mentor

                </a>

            </div>

        @endif

    </div>


    {{-- =====================================================
         TIP
    ====================================================== --}}
    <div class="cs-tip">

        <div class="cs-tip-icon">
            <i class="fa-solid fa-lightbulb"></i>
        </div>

        <div>

            <strong>Learn from every session.</strong>

            Go back through your past sessions and mentor feedback
            to understand what you're doing well and what you can
            work on next.

        </div>

    </div>

</div>


</div>

@endsection