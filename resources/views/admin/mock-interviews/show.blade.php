@extends('admin.layout.app')

@section('title', 'Mock Interview Details')

@section('content')

<style>
    /* =========================================
       MOCK INTERVIEW DETAILS - ADMIN UI
    ========================================= */

    .mid-page {
        width: 100%;
        max-width: 1100px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .mid-page * {
        box-sizing: border-box;
    }

    /* Header */

    .mid-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        margin-bottom: 26px;
        text-align: center;
    }

    .mid-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
        overflow-wrap: anywhere;
    }

    .mid-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
    }

    .mid-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 36px;
        padding: 8px 13px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: .15s ease;
    }

    .mid-back:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    /* Main card */

    .mid-card {
        overflow: hidden;
        margin-bottom: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        background: #fff;
    }

    .mid-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 20px 22px;
        border-bottom: 1px solid #f1f5f9;
    }

    .mid-header-icon {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border: 1px solid #dbeafe;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 17px;
    }

    .mid-card-title {
        margin: 0;
        color: #1e293b;
        font-size: 15px;
        font-weight: 600;
    }

    .mid-card-description {
        margin: 5px 0 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    .mid-card-body {
        padding: 22px;
    }

    /* Participants */

    .mid-participants {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .mid-participant {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 17px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #fbfdff;
    }

    .mid-avatar {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border: 1px solid #dbeafe;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        font-size: 16px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .mid-participant-label {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 500;
    }

    .mid-participant-name {
        display: block;
        color: #1e293b;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    /* Information grid */

    .mid-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .mid-info-item {
        min-width: 0;
        padding: 16px;
        border: 1px solid #e8edf4;
        border-radius: 8px;
        background: #f8fafc;
    }

    .mid-info-label {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 9px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    .mid-info-label i {
        color: #3376f2;
        font-size: 13px;
    }

    .mid-info-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .mid-muted {
        color: #94a3b8;
    }

    /* Status badges */

    .mid-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .mid-status-conducted,
    .mid-status-completed {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .mid-status-scheduled,
    .mid-status-assigned,
    .mid-status-pending {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .mid-status-cancelled,
    .mid-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .mid-status-accepted,
    .mid-status-in_progress {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    /* Ratings */

    .mid-ratings {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .mid-rating-card {
        padding: 17px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #fff;
    }

    .mid-rating-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 13px;
    }

    .mid-rating-label {
        color: #475569;
        font-size: 13px;
        font-weight: 500;
    }

    .mid-rating-score {
        color: #2563eb;
        font-size: 17px;
        font-weight: 600;
        white-space: nowrap;
    }

    .mid-rating-score small {
        color: #94a3b8;
        font-size: 11px;
        font-weight: 400;
    }

    .mid-rating-track {
        width: 100%;
        height: 6px;
        overflow: hidden;
        border-radius: 10px;
        background: #e2e8f0;
    }

    .mid-rating-fill {
        height: 100%;
        border-radius: inherit;
        background: #3376f2;
    }

    .mid-overall {
        border-color: #c7d9ff;
        background: #f5f8ff;
    }

    .mid-overall .mid-rating-score {
        color: #1d4ed8;
    }

    /* Feedback */

    .mid-feedback {
        padding: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        line-height: 1.9;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .mid-feedback-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        margin-bottom: 12px;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
    }

    .mid-feedback-empty {
        color: #94a3b8;
        font-style: italic;
    }

    /* Empty evaluation */

    .mid-empty {
        padding: 28px 18px;
        border: 1px dashed #cbd5e1;
        border-radius: 9px;
        background: #f8fafc;
        text-align: center;
    }

    .mid-empty i {
        margin-bottom: 10px;
        color: #94a3b8;
        font-size: 22px;
    }

    .mid-empty-title {
        margin: 0 0 5px;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
    }

    .mid-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.7;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .mid-page {
            padding: 20px 14px;
        }

        .mid-heading {
            font-size: 21px;
        }

        .mid-card-header,
        .mid-card-body {
            padding: 17px;
        }

        .mid-participants,
        .mid-info-grid,
        .mid-ratings {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 480px) {
        .mid-page {
            padding: 16px 10px;
        }

        .mid-heading {
            font-size: 19px;
        }

        .mid-card-header,
        .mid-card-body {
            padding: 14px;
        }

        .mid-participant {
            padding: 13px;
        }
    }
</style>

@php
    $studentName = $interview->student->name ?? 'Student unavailable';
    $mentorName = $interview->mentor->name ?? 'Mentor unavailable';

    $rawStatus = strtolower(trim($interview->status ?? 'unknown'));
    $statusKey = preg_replace('/[^a-z0-9_-]/', '', $rawStatus);

    $knownStatuses = [
        'conducted',
        'completed',
        'scheduled',
        'assigned',
        'pending',
        'cancelled',
        'rejected',
        'accepted',
        'in_progress',
    ];

    $statusClass = in_array($statusKey, $knownStatuses, true)
        ? $statusKey
        : 'unknown';

    $statusLabel = ucfirst(str_replace('_', ' ', $rawStatus));

    $ratings = [
        'Technical Skills' => $interview->technical_rating,
        'Communication' => $interview->communication_rating,
        'Confidence' => $interview->confidence_rating,
        'Overall Rating' => $interview->overall_rating,
    ];

    $hasEvaluation = collect($ratings)->contains(function ($rating) {
        return is_numeric($rating) && $rating >= 0 && $rating <= 10;
    });
@endphp

<div class="mid-page">

    {{-- Header --}}
    <div class="mid-header">
        <div>
            <h1 class="mid-heading">Mock Interview Details</h1>
            <p class="mid-subtitle">
                View participant information, interview schedule, evaluation, and feedback.
            </p>
        </div>

        <a href="{{ route('admin.mock-interviews.index') }}" class="mid-back">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Mock Interviews
        </a>
    </div>

    {{-- Participants --}}
    <section class="mid-card">
        <div class="mid-card-header">
            <div class="mid-header-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div>
                <h2 class="mid-card-title">Interview Participants</h2>
                <p class="mid-card-description">
                    Student and mentor assigned to this interview.
                </p>
            </div>
        </div>

        <div class="mid-card-body">
            <div class="mid-participants">

                <div class="mid-participant">
                    <div class="mid-avatar">
                        {{ strtoupper(substr($studentName, 0, 1)) }}
                    </div>

                    <div>
                        <span class="mid-participant-label">Student</span>
                        <span class="mid-participant-name">
                            {{ $studentName }}
                        </span>
                    </div>
                </div>

                <div class="mid-participant">
                    <div class="mid-avatar">
                        {{ strtoupper(substr($mentorName, 0, 1)) }}
                    </div>

                    <div>
                        <span class="mid-participant-label">Mentor</span>
                        <span class="mid-participant-name">
                            {{ $mentorName }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Interview Information --}}
    <section class="mid-card">
        <div class="mid-card-header">
            <div class="mid-header-icon">
                <i class="fa-regular fa-calendar-check"></i>
            </div>

            <div>
                <h2 class="mid-card-title">Interview Information</h2>
                <p class="mid-card-description">
                    Current interview status and scheduled date.
                </p>
            </div>
        </div>

        <div class="mid-card-body">
            <div class="mid-info-grid">

                <div class="mid-info-item">
                    <span class="mid-info-label">
                        <i class="fa-regular fa-calendar"></i>
                        Scheduled Date & Time
                    </span>

                    <div class="mid-info-value">
                        @if($interview->scheduled_at)
                            {{ $interview->scheduled_at->format('d M Y') }}
                            <br>
                            <span class="mid-muted">
                                {{ $interview->scheduled_at->format('h:i A') }}
                            </span>
                        @else
                            <span class="mid-muted">Not scheduled</span>
                        @endif
                    </div>
                </div>

                <div class="mid-info-item">
                    <span class="mid-info-label">
                        <i class="fa-solid fa-circle-info"></i>
                        Interview Status
                    </span>

                    <div class="mid-info-value">
                        <span class="mid-status mid-status-{{ $statusClass }}">
                            <i class="fa-solid fa-circle"></i>
                            {{ $statusLabel }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Evaluation --}}
    <section class="mid-card">
        <div class="mid-card-header">
            <div class="mid-header-icon">
                <i class="fa-solid fa-chart-simple"></i>
            </div>

            <div>
                <h2 class="mid-card-title">Interview Evaluation</h2>
                <p class="mid-card-description">
                    Ratings provided by the mentor, measured out of 10.
                </p>
            </div>
        </div>

        <div class="mid-card-body">

            @if($hasEvaluation)

                <div class="mid-ratings">
                    @foreach($ratings as $label => $rating)

                        @php
                            $validRating = is_numeric($rating)
                                && $rating >= 0
                                && $rating <= 10;

                            $score = $validRating ? (float) $rating : null;

                            $isOverall = $label === 'Overall Rating';
                        @endphp

                        <div class="mid-rating-card {{ $isOverall ? 'mid-overall' : '' }}">
                            <div class="mid-rating-top">
                                <span class="mid-rating-label">
                                    {{ $label }}
                                </span>

                                <span class="mid-rating-score">
                                    @if($validRating)
                                        {{ rtrim(rtrim(number_format($score, 1, '.', ''), '0'), '.') }}
                                        <small>/ 10</small>
                                    @else
                                        <small>Not provided</small>
                                    @endif
                                </span>
                            </div>

                            <div class="mid-rating-track">
                                <div
                                    class="mid-rating-fill"
                                    style="width: {{ $validRating ? ($score * 10) : 0 }}%;"
                                ></div>
                            </div>
                        </div>

                    @endforeach
                </div>

            @else

                <div class="mid-empty">
                    <i class="fa-solid fa-chart-column"></i>
                    <h3 class="mid-empty-title">Evaluation not available</h3>
                    <p class="mid-empty-text">
                        Ratings will appear here once the mentor submits an evaluation.
                    </p>
                </div>

            @endif

        </div>
    </section>

    {{-- Feedback --}}
    <section class="mid-card">
        <div class="mid-card-header">
            <div class="mid-header-icon">
                <i class="fa-regular fa-message"></i>
            </div>

            <div>
                <h2 class="mid-card-title">Mentor Feedback</h2>
                <p class="mid-card-description">
                    Comments and suggestions recorded for this interview.
                </p>
            </div>
        </div>

        <div class="mid-card-body">
            @if(filled($interview->feedback))
                <div class="mid-feedback">
                    <div class="mid-feedback-icon">
                        <i class="fa-solid fa-quote-left"></i>
                    </div>

                    {{ $interview->feedback }}
                </div>
            @else
                <div class="mid-empty">
                    <i class="fa-regular fa-comment-dots"></i>
                    <h3 class="mid-empty-title">No feedback available</h3>
                    <p class="mid-empty-text">
                        Mentor feedback will appear here when it has been submitted.
                    </p>
                </div>
            @endif
        </div>
    </section>

    {{-- Back Button --}}
    <div style="display:flex;justify-content:flex-start;margin-top:8px;">
        <a href="{{ route('admin.mock-interviews.index') }}" class="mid-back">
            <i class="fa-solid fa-arrow-left"></i>
            Back to Mock Interviews
        </a>
    </div>

</div>

@endsection
