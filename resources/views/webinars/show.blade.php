@extends('layouts.app')

@section('title', $webinar->title)

@section('content')

@if(session('success'))
    <div class="registration-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="registration-error">{{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="registration-error">{{ $errors->first() }}</div>
@endif

@php
    $scheduledDate = \Illuminate\Support\Carbon::parse($webinar->scheduled_date);

    $scheduledTime = $webinar->scheduled_time
        ? \Illuminate\Support\Carbon::parse($webinar->scheduled_time)->format('h:i A')
        : null;

    $certUrl = route($routePrefix . '.webinars.certificate', $webinar);
@endphp


<div class="webinar-page">

    <div class="container webinar-container">

        <a href="{{ route($indexRoute) }}" class="back-link">
            &larr; Back to Events
        </a>


        <div class="sidebar-card webinar-card">

            {{-- Tags --}}
            <div class="material-card-tags webinar-tags">

                @if($webinar->category)
                    <span class="tag-pill category-pill">
                        {{ strtoupper($webinar->category) }}
                    </span>
                @endif

                <span class="tag-pill">
                    {{ strtoupper($webinar->type) }}
                </span>

            </div>


            {{-- Title --}}
            <h1 class="webinar-title">
                {{ $webinar->title }}
            </h1>


            {{-- Description --}}
            <p class="webinar-description">
                {{ $webinar->description }}
            </p>


            {{-- Webinar Information --}}
            <div class="webinar-info">

                {{-- Mentor --}}
                <div class="info-row">

                    <div class="info-label">
                        Mentor
                    </div>

                    <div class="info-value">
                        {{ $webinar->mentor->name ?? '—' }}
                    </div>

                </div>


                {{-- Date --}}
                <div class="info-row">

                    <div class="info-label">
                        Date
                    </div>

                    <div class="info-value">
                        {{ $scheduledDate->format('d M, Y') }}
                    </div>

                </div>


                {{-- Time --}}
                @if($scheduledTime)

                    <div class="info-row">

                        <div class="info-label">
                            Time
                        </div>

                        <div class="info-value">
                            {{ $scheduledTime }}
                        </div>

                    </div>

                @endif


                {{-- Platform --}}
                <div class="info-row">

                    <div class="info-label">
                        Platform
                    </div>

                    <div class="info-value">
                        {{ $webinar->platform ?? '—' }}
                    </div>

                </div>


                {{-- Seats --}}
                <div class="info-row">

                    <div class="info-label">
                        Seats
                    </div>

                    <div class="info-value">

                        {{ $webinar->confirmedRegistrationsCount() }}

                        @if($webinar->capacity)
                            /{{ $webinar->capacity }}
                        @endif

                    </div>

                </div>

            </div>


            {{-- Learning Outcomes --}}
            @if($webinar->learning_outcomes)

                <div class="learning-section">

                    <h3 class="section-heading">
                        What you'll learn
                    </h3>

                    <ul class="learning-list">

                        @foreach($webinar->learning_outcomes as $point)

                            <li>
                                {{ $point }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- Actions / Status --}}
            <div class="webinar-actions">


                {{-- Not registered, still open --}}
                @if($state === 'none')

                    <form method="POST"
                          action="{{ route($routePrefix . '.webinars.register', $webinar) }}">

                        @csrf

                        <button type="submit"
                                class="btn btn-primary btn-lg responsive-button">
                            Register Now
                        </button>

                    </form>


                {{-- Not registered, session over --}}
                @elseif($state === 'closed')

                    <span class="status-badge status-completed">
                        Registration closed
                    </span>


                {{-- Seats full --}}
                @elseif($state === 'full')

                    <span class="status-badge status-absent">
                        🚫 Seats Full
                    </span>

                    <p class="state-description">
                        All seats for this {{ $webinar->type }} are taken,
                        so registration is closed.
                    </p>


                {{-- Waitlisted --}}
                @elseif($state === 'waitlisted')

                    <span class="status-badge status-pending">
                        ⏳ You're on the waitlist
                    </span>


                {{-- Registered --}}
                @elseif($state === 'registered')

                    <span class="status-badge status-registered">
                        ✓ Registered
                    </span>

                    @if($webinar->meeting_link)

                        <a href="{{ $webinar->meeting_link }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-primary join-button">

                            🎥 Join Webinar

                        </a>

                    @endif


                {{-- Awaiting attendance --}}
                @elseif($state === 'awaiting')

                    <span class="status-badge status-pending">
                        ⏳ Attendance not marked yet
                    </span>

                    <p class="state-description">
                        This session has ended. Once the mentor marks you as attended,
                        it moves to Completed and your certificate becomes available.
                    </p>


                {{-- Absent --}}
                @elseif($state === 'absent')

                    <span class="status-badge status-absent">
                        ✗ Marked absent
                    </span>

                    <p class="state-description">
                        The mentor marked you absent for this session,
                        so no certificate is issued.
                    </p>


                {{-- Completed --}}
                @elseif($state === 'completed')

                    <span class="status-badge status-completed-ok">
                        ✓ Completed — Attended
                    </span>


                    {{-- Certificate buttons --}}
@if($webinar->certificate_enabled)
                    <div class="certificate-actions">

                        <a href="{{ $certUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-primary">

                            🏆 View Certificate

                        </a>


                        @if($pdfAvailable)

                            <a href="{{ $certUrl }}?download=1"
                               class="btn btn-primary">

                                ⬇ Download PDF

                            </a>

                        @endif

                    </div>
@endif


                    {{-- Mentor Feedback --}}
                    @if($registration->mentor_feedback)

                        <div class="mentor-feedback">

                            <strong>
                                Feedback from
                                {{ $webinar->mentor->name ?? 'your mentor' }}
                            </strong>

                            <p>
                                {{ $registration->mentor_feedback }}
                            </p>

                        </div>

                    @endif


                    {{-- Resources --}}
                    @if($webinar->recording_enabled && $webinar->resources->isNotEmpty())

                        <div class="resources-section">

                            <h3 class="section-heading">
                                Recording & Resources
                            </h3>


                            @foreach($webinar->resources as $res)

                                <div class="resource-item">

                                    <a href="{{ $res->link }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-primary resource-button">

                                        @if($res->type === 'recording')
                                            🎬
                                        @else
                                            📄
                                        @endif

                                        {{ $res->title }}

                                    </a>

                                </div>

                            @endforeach

                        </div>

                    @endif


                    {{-- Feedback --}}
                    <div class="feedback-section">

                        <h3 class="section-heading feedback-heading">
                            How was this {{ $webinar->type }}?
                        </h3>


                        <form method="POST"
                              action="{{ route($routePrefix . '.webinars.feedback', $webinar) }}"
                              onsubmit="return wbCheckRating();">

                            @csrf


                            {{-- Star Rating --}}
                            <div id="star-rating"
                                 class="star-rating">

                                @for($i = 1; $i <= 5; $i++)

                                    <span
                                        class="star"
                                        data-value="{{ $i }}"
                                        style="color:{{ $myFeedback && $i <= $myFeedback->rating ? '#f59e0b' : '#d1d5db' }};">
                                        ★
                                    </span>

                                @endfor

                            </div>


                            <input
                                type="hidden"
                                name="rating"
                                id="rating-input"
                                value="{{ $myFeedback->rating ?? '' }}">


                            {{-- Review --}}
                            <textarea
                                name="review"
                                placeholder="What did you think? (optional)"
                                rows="3"
                                class="feedback-textarea">{{ $myFeedback->review ?? '' }}</textarea>


                            {{-- Submit --}}
                            <button type="submit"
                                    class="btn btn-primary feedback-submit">

                                {{ $myFeedback ? 'Update Feedback' : 'Submit Feedback' }}

                            </button>

                        </form>

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>


<style>

/* =========================================================
   PAGE
========================================================= */

.webinar-page {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
}


.webinar-container {
    max-width: 800px;
    padding: 48px 0;
    box-sizing: border-box;
}


/* =========================================================
   BACK LINK
========================================================= */

.back-link {
    display: inline-block;
    font-size: 0.85rem;
    color: var(--muted);
    text-decoration: none;
}


.back-link:hover {
    text-decoration: underline;
}


/* =========================================================
   MAIN CARD
========================================================= */

.webinar-card {
    padding: 28px;
    margin-top: 16px;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    overflow: hidden;
}


/* =========================================================
   TAGS
========================================================= */

.webinar-tags {
    margin-bottom: 10px;
}


/* =========================================================
   TITLE
========================================================= */

.webinar-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--primary);
    font-family: var(--font-display);
    margin: 0;
    line-height: 1.35;
    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   DESCRIPTION
========================================================= */

.webinar-description {
    color: var(--muted);
    margin: 14px 0;
    line-height: 1.6;
    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   WEBINAR INFORMATION
========================================================= */

.webinar-info {
    width: 100%;
    margin: 20px 0;
    box-sizing: border-box;
}


/*
 * IMPORTANT:
 * Explicit text colors are used here so values cannot
 * become invisible because of global .info-value styles.
 */

.info-row {
    display: flex !important;
    align-items: flex-start;
    width: 100%;
    padding: 6px 0;
    font-size: 0.9rem;
    line-height: 1.5;
    box-sizing: border-box;
}


.info-label {
    width: 140px;
    min-width: 140px;
    flex-shrink: 0;

    color: #64748b !important;

    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;

    padding-right: 10px;
    box-sizing: border-box;
}


.info-value {
    flex: 1;
    min-width: 0;

    color: #111827 !important;

    font-weight: 500;

    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;

    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   LEARNING
========================================================= */

.learning-section {
    margin-top: 20px;
}


.section-heading {
    font-size: 1rem;
    margin: 0 0 10px;
}


.learning-list {
    margin: 0 0 20px;
    padding-left: 20px;
    color: var(--muted);
}


.learning-list li {
    margin-bottom: 4px;
    line-height: 1.5;
    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   ACTIONS
========================================================= */

.webinar-actions {
    margin-top: 24px;
    width: 100%;
    box-sizing: border-box;
}


.responsive-button {
    max-width: 100%;
}


.join-button {
    margin-left: 10px;
}


.certificate-actions {
    margin-top: 14px;

    display: flex;
    gap: 10px;
    flex-wrap: wrap;

    width: 100%;
}


.resource-item {
    margin-bottom: 8px;
    max-width: 100%;
}


.resource-button {
    padding: 8px 16px;
    font-size: 0.82rem;
    max-width: 100%;
    white-space: normal;
    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   STATUS BADGES
========================================================= */

.status-badge {
    display: inline-block;

    padding: 9px 18px;

    border-radius: 8px;

    font-size: 0.85rem;
    font-weight: 600;

    max-width: 100%;
    box-sizing: border-box;

    overflow-wrap: anywhere;
    word-break: break-word;
}


.status-registered {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #10b981;
}


.status-pending {
    background: #fffbeb;
    color: #b45309;
    border: 1px solid #f59e0b;
}


.status-completed {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}


.status-completed-ok {
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #10b981;
}


.status-absent {
    background: #fef2f2;
    color: #b91c1c;
    border: 1px solid #ef4444;
}


.state-description {
    margin-top: 10px;

    color: var(--muted);

    font-size: 0.85rem;
    line-height: 1.6;

    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   MENTOR FEEDBACK
========================================================= */

.mentor-feedback {
    margin-top: 20px;

    background: #f5f8ff;
    border: 1px solid #d6e3fb;

    border-radius: 10px;

    padding: 14px 16px;

    box-sizing: border-box;

    width: 100%;
}


.mentor-feedback strong {
    font-size: 0.9rem;

    display: block;

    overflow-wrap: anywhere;
    word-break: break-word;
}


.mentor-feedback p {
    margin: 6px 0 0;

    color: #374151;

    font-size: 0.88rem;
    line-height: 1.6;

    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   RESOURCES
========================================================= */

.resources-section {
    margin-top: 20px;
}


.resource-item {
    width: 100%;
}


/* =========================================================
   FEEDBACK
========================================================= */

.feedback-section {
    margin-top: 24px;

    padding-top: 20px;

    border-top: 1px solid #e5e7eb;

    width: 100%;
    box-sizing: border-box;
}


.feedback-heading {
    margin-bottom: 12px;
}


.star-rating {
    font-size: 28px;

    letter-spacing: 4px;

    cursor: pointer;

    margin-bottom: 10px;

    line-height: 1.2;

    white-space: nowrap;
}


.star {
    display: inline-block;

    user-select: none;
    -webkit-user-select: none;

    transition: transform 0.15s ease;
}


.star:active {
    transform: scale(0.95);
}


.feedback-textarea {
    display: block;

    width: 100%;
    max-width: 100%;

    min-height: 90px;

    box-sizing: border-box;

    padding: 10px;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    font-size: 0.85rem;

    margin-bottom: 10px;

    resize: vertical;

    font-family: inherit;

    line-height: 1.5;

    color: #111827;

    background: #ffffff;
}


.feedback-submit {
    max-width: 100%;
}


/* =========================================================
   ALERTS
========================================================= */

.registration-success {
    max-width: 800px;

    margin: 20px auto;

    padding: 14px 20px;

    background: #ecfdf5;

    border: 1px solid #10b981;

    color: #047857;

    border-radius: 10px;

    font-weight: 600;

    box-sizing: border-box;

    overflow-wrap: anywhere;
    word-break: break-word;
}


.registration-error {
    max-width: 800px;

    margin: 20px auto;

    padding: 14px 20px;

    background: #fef2f2;

    border: 1px solid #ef4444;

    color: #b91c1c;

    border-radius: 10px;

    font-weight: 600;

    box-sizing: border-box;

    overflow-wrap: anywhere;
    word-break: break-word;
}


/* =========================================================
   GENERAL FORM ELEMENTS
========================================================= */

input,
textarea,
select,
button {
    max-width: 100%;
    box-sizing: border-box;
}


/* =========================================================
   IPHONE / IOS SAFARI ZOOM FIX
========================================================= */

/*
 * iPhone Safari zooms the page when a form field has
 * a font-size below 16px.
 *
 * Therefore all interactive form fields become 16px
 * on mobile.
 */

@media screen and (max-width: 767px) {

    input,
    textarea,
    select {
        font-size: 16px !important;
    }

    .feedback-textarea {
        font-size: 16px !important;
    }

}


/* =========================================================
   TABLET
========================================================= */

@media screen and (max-width: 900px) {

    .webinar-container {
        width: 100%;
        max-width: 100%;

        padding: 40px 20px;

        box-sizing: border-box;
    }


    .registration-success,
    .registration-error {
        margin-left: 20px;
        margin-right: 20px;
    }

}


/* =========================================================
   MOBILE
========================================================= */

@media screen and (max-width: 600px) {

    .webinar-container {
        width: 100%;
        max-width: 100%;

        padding: 24px 14px 35px;

        box-sizing: border-box;
    }


    .webinar-card {
        width: 100%;

        padding: 20px 16px;

        margin-top: 14px;

        border-radius: 12px;

        box-sizing: border-box;
    }


    .webinar-title {
        font-size: 1.35rem;

        line-height: 1.35;
    }


    .webinar-description {
        font-size: 0.9rem;

        line-height: 1.6;

        margin: 12px 0;
    }


    /* -----------------------------------------------------
       MOBILE INFORMATION
    ----------------------------------------------------- */

    .webinar-info {
        margin: 18px 0;
    }


    .info-row {
        display: flex !important;

        align-items: flex-start;

        width: 100%;

        padding: 7px 0;

        font-size: 0.88rem;
    }


    .info-label {
        width: 105px !important;
        min-width: 105px !important;

        padding-right: 10px;

        color: #64748b !important;

        display: block !important;

        visibility: visible !important;
        opacity: 1 !important;
    }


    .info-value {
        flex: 1;

        min-width: 0;

        color: #111827 !important;

        font-weight: 500;

        display: block !important;

        visibility: visible !important;
        opacity: 1 !important;

        overflow-wrap: anywhere;
        word-break: break-word;
    }


    /* -----------------------------------------------------
       LEARNING
    ----------------------------------------------------- */

    .learning-section {
        margin-top: 18px;
    }


    .learning-list {
        padding-left: 19px;

        font-size: 0.88rem;
    }


    /* -----------------------------------------------------
       ACTIONS
    ----------------------------------------------------- */

    .webinar-actions {
        margin-top: 20px;
    }


    .status-badge {
        padding: 8px 13px;

        font-size: 0.82rem;
    }


    .join-button {
        display: block;

        width: 100%;

        margin: 10px 0 0;

        text-align: center;

        box-sizing: border-box;
    }


    .certificate-actions {
        display: flex;

        flex-direction: column;

        gap: 9px;
    }


    .certificate-actions .btn {
        width: 100%;

        text-align: center;

        box-sizing: border-box;
    }


    .resource-button {
        width: 100%;

        text-align: left;

        box-sizing: border-box;

        white-space: normal;

        overflow-wrap: anywhere;
    }


    /* -----------------------------------------------------
       MENTOR FEEDBACK
    ----------------------------------------------------- */

    .mentor-feedback {
        padding: 13px 14px;
    }


    /* -----------------------------------------------------
       FEEDBACK
    ----------------------------------------------------- */

    .feedback-section {
        margin-top: 20px;

        padding-top: 18px;
    }


    .star-rating {
        font-size: 27px;

        letter-spacing: 3px;

        white-space: nowrap;
    }


    .feedback-textarea {
        width: 100%;

        max-width: 100%;

        min-height: 100px;

        font-size: 16px !important;

        padding: 11px;

        border-radius: 8px;

        box-sizing: border-box;
    }


    .feedback-submit {
        width: 100%;

        text-align: center;

        box-sizing: border-box;
    }


    /* -----------------------------------------------------
       ALERTS
    ----------------------------------------------------- */

    .registration-success,
    .registration-error {
        width: calc(100% - 28px);

        margin: 15px auto;

        padding: 12px 14px;

        font-size: 0.88rem;

        line-height: 1.5;
    }


    /* -----------------------------------------------------
       LONG TEXT PROTECTION
    ----------------------------------------------------- */

    a,
    p,
    span,
    strong,
    div {
        overflow-wrap: anywhere;
    }

}


/* =========================================================
   VERY SMALL PHONES
========================================================= */

@media screen and (max-width: 380px) {

    .webinar-container {
        padding-left: 10px;
        padding-right: 10px;
    }


    .webinar-card {
        padding: 18px 13px;
    }


    .webinar-title {
        font-size: 1.25rem;
    }


    .info-label {
        width: 92px !important;
        min-width: 92px !important;

        font-size: 0.82rem;
    }


    .info-value {
        font-size: 0.84rem;
    }


    .star-rating {
        font-size: 24px;

        letter-spacing: 2px;
    }

}

</style>


<script>

function wbCheckRating() {

    const ratingInput = document.getElementById('rating-input');

    if (!ratingInput || ratingInput.value === '') {

        alert('Please select a star rating.');

        return false;
    }

    return true;
}


document.addEventListener('DOMContentLoaded', function () {

    const stars = document.querySelectorAll('#star-rating .star');

    const ratingInput = document.getElementById('rating-input');


    stars.forEach(function (star) {

        star.addEventListener('click', function () {

            const value = this.dataset.value;

            if (!ratingInput) {
                return;
            }

            ratingInput.value = value;


            stars.forEach(function (s) {

                s.style.color =
                    Number(s.dataset.value) <= Number(value)
                        ? '#f59e0b'
                        : '#d1d5db';

            });

        });

    });

});

</script>

@endsection