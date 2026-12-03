{{-- resources/views/admin/mentorship/active-show.blade.php --}}

@extends('admin.layout.app')

@section('title', 'Active Mentorship Details')

@section('content')
@php
    $mentor = $mentorship->mentor;
    $student = $mentorship->student;
    $sessions = $mentorship->sessions ?? collect();
    $feedbackItems = $mentorship->feedback ?? collect();

    $progress = max(0, min(100, (int) ($mentorship->progress_percent ?? 0)));

    $mentorName = $mentor->name ?? 'Mentor unavailable';
    $studentName = $student->name ?? 'Student unavailable';

    $mentorInitials = collect(explode(' ', trim($mentorName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $studentInitials = collect(explode(' ', trim($studentName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
@endphp

<div class="ams-page">

    {{-- Page Header --}}
    <div class="ams-header">
        <div class="ams-heading">
            <a href="{{ route('admin.mentorship.active') }}" class="ams-back">
                <i class="bi bi-arrow-left"></i>
                Back to Active Mentorships
            </a>

            <div class="ams-title-row">
                <div class="ams-title-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div>
                    <h1>Mentorship Details</h1>
                    <p>View the mentorship information, progress and sessions.</p>
                </div>
            </div>
        </div>

        <span class="ams-status">
            <span class="ams-status-dot"></span>
            {{ ucfirst($mentorship->status ?? 'active') }}
        </span>
    </div>

    {{-- Overview --}}
    <div class="ams-overview">

        <div class="ams-profile-card">
            <div class="ams-profile-top">
                <div class="ams-avatar ams-avatar-student">
                    {{ $studentInitials ?: 'S' }}
                </div>

                <div class="ams-profile-info">
                    <span class="ams-role">STUDENT</span>
                    <h2>{{ $studentName }}</h2>
                    <p>{{ $student->email ?? 'No email available' }}</p>
                </div>
            </div>

            <div class="ams-profile-divider"></div>

            <div class="ams-profile-detail">
                <span>Student ID</span>
                <strong>{{ $mentorship->student_id }}</strong>
            </div>
        </div>

        <div class="ams-connection">
            <div class="ams-connection-icon">
                <i class="bi bi-arrow-left-right"></i>
            </div>
            <span>MENTORSHIP</span>
        </div>

        <div class="ams-profile-card">
            <div class="ams-profile-top">
                <div class="ams-avatar ams-avatar-mentor">
                    {{ $mentorInitials ?: 'M' }}
                </div>

                <div class="ams-profile-info">
                    <span class="ams-role">MENTOR</span>
                    <h2>{{ $mentorName }}</h2>
                    <p>{{ $mentor->email ?? 'No email available' }}</p>
                </div>
            </div>

            <div class="ams-profile-divider"></div>

            <div class="ams-profile-detail">
                <span>Mentor ID</span>
                <strong>{{ $mentorship->mentor_id }}</strong>
            </div>
        </div>

    </div>

    {{-- Career Goal and Progress --}}
    <div class="ams-main-grid">

        <section class="ams-card">
            <div class="ams-card-heading">
                <div class="ams-section-icon ams-blue">
                    <i class="bi bi-bullseye"></i>
                </div>

                <div>
                    <h3>Career Goal</h3>
                    <p>The student's mentorship objective</p>
                </div>
            </div>

            <div class="ams-goal-content">
                {{ $mentorship->career_goal ?: 'No career goal has been provided.' }}
            </div>

            <div class="ams-info-list">
                <div class="ams-info-row">
                    <span><i class="bi bi-calendar-event"></i> Started on</span>
                    <strong>
                        {{ $mentorship->started_at
                            ? $mentorship->started_at->format('d M Y')
                            : 'Not specified' }}
                    </strong>
                </div>

                <div class="ams-info-row">
                    <span><i class="bi bi-hash"></i> Mentorship ID</span>
                    <strong>#{{ $mentorship->id }}</strong>
                </div>

                @if($mentorship->mentorship_request_id)
                    <div class="ams-info-row">
                        <span><i class="bi bi-link-45deg"></i> Request ID</span>
                        <strong>#{{ $mentorship->mentorship_request_id }}</strong>
                    </div>
                @endif
            </div>
        </section>

        <section class="ams-card ams-progress-card">
            <div class="ams-card-heading">
                <div class="ams-section-icon ams-green">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <div>
                    <h3>Mentorship Progress</h3>
                    <p>Overall completion progress</p>
                </div>
            </div>

            <div class="ams-progress-summary">
                <div>
                    <span class="ams-progress-label">Overall progress</span>
                    <h2>{{ $progress }}%</h2>
                </div>

                <div class="ams-progress-circle"
                     style="--ams-progress: {{ $progress }}%;">
                    <span>{{ $progress }}%</span>
                </div>
            </div>

            <div class="ams-progress-track">
                <div class="ams-progress-fill"
                     style="width: {{ $progress }}%;"></div>
            </div>

            <p class="ams-progress-note">
                @if($progress >= 100)
                    <i class="bi bi-check-circle-fill"></i>
                    Mentorship progress is complete.
                @elseif($progress > 0)
                    <i class="bi bi-hourglass-split"></i>
                    The mentorship is currently in progress.
                @else
                    <i class="bi bi-info-circle"></i>
                    Progress has not been recorded yet.
                @endif
            </p>
        </section>

    </div>

    {{-- Statistics --}}
    <div class="ams-stats">

        <div class="ams-stat-card">
            <div class="ams-stat-icon ams-blue">
                <i class="bi bi-calendar2-check"></i>
            </div>
            <div>
                <span>Total Sessions</span>
                <h3>{{ $sessions->count() }}</h3>
            </div>
        </div>

        <div class="ams-stat-card">
            <div class="ams-stat-icon ams-green">
                <i class="bi bi-check2-circle"></i>
            </div>
            <div>
                <span>Completed Sessions</span>
                <h3>{{ $sessions->where('status', 'completed')->count() }}</h3>
            </div>
        </div>

        <div class="ams-stat-card">
            <div class="ams-stat-icon ams-orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <span>Upcoming Sessions</span>
                <h3>
                    {{ $sessions->filter(function ($session) {
                        return in_array($session->status, ['scheduled', 'confirmed'])
                            && $session->session_date
                            && \Illuminate\Support\Carbon::parse($session->session_date)
                                ->toDateString() >= now()->toDateString();
                    })->count() }}
                </h3>
            </div>
        </div>

        <div class="ams-stat-card">
            <div class="ams-stat-icon ams-purple">
                <i class="bi bi-chat-square-text"></i>
            </div>
            <div>
                <span>Feedback Entries</span>
                <h3>{{ $feedbackItems->count() }}</h3>
            </div>
        </div>

    </div>

    {{-- Sessions --}}
    <section class="ams-card ams-table-card">
        <div class="ams-section-header">
            <div class="ams-card-heading">
                <div class="ams-section-icon ams-blue">
                    <i class="bi bi-calendar-week"></i>
                </div>

                <div>
                    <h3>Mentorship Sessions</h3>
                    <p>Sessions associated with this mentorship</p>
                </div>
            </div>

            <span class="ams-count">{{ $sessions->count() }} sessions</span>
        </div>

        @if($sessions->isNotEmpty())
            <div class="ams-table-wrap">
                <table class="ams-table">
                    <thead>
                        <tr>
                            <th>SESSION</th>
                            <th>DATE</th>
                            <th>TIME</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($sessions as $session)
                            @php
                                $sessionStatus = strtolower($session->status ?? 'scheduled');

                                $sessionDate = $session->session_date
                                    ? \Illuminate\Support\Carbon::parse($session->session_date)
                                    : null;

                                $startTime = $session->start_time ?? null;
                                $endTime = $session->end_time ?? null;
                            @endphp

                            <tr>
                                <td>
                                    <div class="ams-session-name">
                                        <span class="ams-session-icon">
                                            <i class="bi bi-camera-video"></i>
                                        </span>
                                        <div>
                                            <strong>
                                                {{ $session->title
                                                    ?? $session->topic
                                                    ?? 'Mentorship Session' }}
                                            </strong>
                                            <small>Session #{{ $session->id }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $sessionDate
                                        ? $sessionDate->format('d M Y')
                                        : 'Not scheduled' }}
                                </td>

                                <td>
                                    @if($startTime)
                                        {{ \Illuminate\Support\Carbon::parse($startTime)->format('h:i A') }}
                                        @if($endTime)
                                            – {{ \Illuminate\Support\Carbon::parse($endTime)->format('h:i A') }}
                                        @endif
                                    @else
                                        —
                                    @endif
                                </td>

                                <td>
                                    <span class="ams-session-status ams-session-{{ $sessionStatus }}">
                                        {{ ucfirst(str_replace('_', ' ', $sessionStatus)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="ams-empty">
                <div class="ams-empty-icon">
                    <i class="bi bi-calendar-x"></i>
                </div>
                <h4>No sessions yet</h4>
                <p>Sessions for this mentorship will appear here when available.</p>
            </div>
        @endif
    </section>

    {{-- Feedback --}}
    <section class="ams-card ams-feedback-card">
        <div class="ams-section-header">
            <div class="ams-card-heading">
                <div class="ams-section-icon ams-purple">
                    <i class="bi bi-chat-left-quote"></i>
                </div>

                <div>
                    <h3>Mentorship Feedback</h3>
                    <p>Feedback recorded for this mentorship</p>
                </div>
            </div>

            <span class="ams-count">{{ $feedbackItems->count() }} entries</span>
        </div>

        @if($feedbackItems->isNotEmpty())
            <div class="ams-feedback-list">
                @foreach($feedbackItems as $feedback)
                    <article class="ams-feedback-item">
                        <div class="ams-feedback-icon">
                            <i class="bi bi-chat-quote"></i>
                        </div>

                        <div class="ams-feedback-content">
                            <div class="ams-feedback-top">
                                <strong>
                                    {{ $feedback->title ?? 'Feedback' }}
                                </strong>

                                @if(isset($feedback->rating))
                                    <span class="ams-rating">
                                        <i class="bi bi-star-fill"></i>
                                        {{ $feedback->rating }}/5
                                    </span>
                                @endif
                            </div>

                            <p>
                                {{ $feedback->feedback
                                    ?? $feedback->comments
                                    ?? $feedback->message
                                    ?? $feedback->review
                                    ?? 'No written feedback available.' }}
                            </p>

                            <small>
                                {{ $feedback->created_at
                                    ? $feedback->created_at->format('d M Y, h:i A')
                                    : 'Date unavailable' }}
                            </small>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="ams-empty ams-empty-compact">
                <div class="ams-empty-icon">
                    <i class="bi bi-chat-square"></i>
                </div>
                <h4>No feedback available</h4>
                <p>Feedback entries will appear here when submitted.</p>
            </div>
        @endif
    </section>

    <div class="ams-footer">
        <a href="{{ route('admin.mentorship.active') }}" class="ams-back-button">
            <i class="bi bi-arrow-left"></i>
            Back to Active Mentorships
        </a>
    </div>

</div>

<style>
    .ams-page {
        --ams-primary: #3376f2;
        --ams-primary-dark: #245bd0;
        --ams-text: #17243a;
        --ams-muted: #718096;
        --ams-border: #e8edf5;
        --ams-bg: #f6f8fc;
        --ams-green: #159b69;
        --ams-orange: #e69a27;
        --ams-purple: #8659d8;

        width: 100%;
        max-width: 1450px;
        margin: 0 auto;
        padding: 26px;
        color: var(--ams-text);
        font-family: inherit;
    }

    .ams-page *,
    .ams-page *::before,
    .ams-page *::after {
        box-sizing: border-box;
    }

    .ams-header,
    .ams-title-row,
    .ams-profile-top,
    .ams-card-heading,
    .ams-section-header,
    .ams-progress-summary,
    .ams-stat-card,
    .ams-session-name,
    .ams-feedback-item,
    .ams-feedback-top {
        display: flex;
        align-items: center;
    }

    .ams-header {
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px;
    }

    .ams-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: var(--ams-primary);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .ams-back:hover {
        color: var(--ams-primary-dark);
    }

    .ams-title-row {
        gap: 14px;
    }

    .ams-title-icon,
    .ams-section-icon,
    .ams-stat-icon,
    .ams-connection-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
    }

    .ams-title-icon {
        width: 52px;
        height: 52px;
        background: #eaf1ff;
        color: var(--ams-primary);
        font-size: 23px;
    }

    .ams-page .ams-header h1 {
        margin: 0 0 5px;
        font-size: 25px;
        font-weight: 700;
        letter-spacing: -.5px;
    }

    .ams-page .ams-header p,
    .ams-card-heading p {
        margin: 0;
        color: var(--ams-muted);
        font-size: 13px;
    }

    .ams-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 9px 14px;
        border: 1px solid #bcebd6;
        border-radius: 30px;
        background: #edfcf5;
        color: #11764f;
        font-size: 12px;
        font-weight: 700;
    }

    .ams-status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #18a66d;
    }

    .ams-overview {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 90px minmax(0, 1fr);
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .ams-profile-card,
    .ams-card,
    .ams-stat-card {
        min-width: 0;
        border: 1px solid var(--ams-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20, 40, 80, .035);
    }

    .ams-profile-card {
        padding: 23px;
    }

    .ams-profile-top {
        gap: 15px;
        min-width: 0;
    }

    .ams-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 58px;
        height: 58px;
        border-radius: 17px;
        font-size: 19px;
        font-weight: 700;
    }

    .ams-avatar-student {
        background: #eaf1ff;
        color: #3376f2;
    }

    .ams-avatar-mentor {
        background: #e7faf2;
        color: #159b69;
    }

    .ams-profile-info {
        min-width: 0;
    }

    .ams-role {
        display: block;
        margin-bottom: 5px;
        color: var(--ams-muted);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.1px;
    }

    .ams-page .ams-profile-info h2 {
        overflow-wrap: anywhere;
        margin: 0 0 5px;
        font-size: 17px;
        font-weight: 700;
    }

    .ams-profile-info p {
        overflow-wrap: anywhere;
        margin: 0;
        color: var(--ams-muted);
        font-size: 12px;
    }

    .ams-profile-divider {
        height: 1px;
        margin: 20px 0 14px;
        background: var(--ams-border);
    }

    .ams-profile-detail,
    .ams-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .ams-profile-detail span,
    .ams-info-row span {
        color: var(--ams-muted);
        font-size: 12px;
    }

    .ams-profile-detail strong,
    .ams-info-row strong {
        overflow-wrap: anywhere;
        font-size: 12px;
        font-weight: 700;
    }

    .ams-connection {
        display: flex;
        align-items: center;
        flex-direction: column;
        gap: 9px;
        color: #8b98ab;
        text-align: center;
    }

    .ams-connection-icon {
        width: 43px;
        height: 43px;
        border: 1px solid #dce7ff;
        border-radius: 50%;
        background: #f0f5ff;
        color: var(--ams-primary);
        font-size: 17px;
    }

    .ams-connection span {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .7px;
    }

    .ams-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, .8fr);
        gap: 20px;
        margin-bottom: 22px;
    }

    .ams-card {
        padding: 24px;
        margin-bottom: 22px;
    }

    .ams-main-grid .ams-card {
        margin-bottom: 0;
    }

    .ams-card-heading {
        gap: 12px;
        min-width: 0;
    }

    .ams-section-icon {
        width: 43px;
        height: 43px;
        font-size: 19px;
    }

    .ams-blue {
        background: #edf3ff;
        color: #3376f2;
    }

    .ams-green {
        background: #e9fbf2;
        color: #159b69;
    }

    .ams-orange {
        background: #fff5e5;
        color: #d58a16;
    }

    .ams-purple {
        background: #f3edff;
        color: #8659d8;
    }

    .ams-page .ams-card-heading h3 {
        margin: 0 0 5px;
        font-size: 16px;
        font-weight: 700;
    }

    .ams-goal-content {
        margin-top: 23px;
        padding: 17px;
        border: 1px solid #e7edfb;
        border-radius: 12px;
        background: #f8faff;
        color: #43516a;
        font-size: 14px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .ams-info-list {
        display: grid;
        gap: 15px;
        margin-top: 22px;
    }

    .ams-info-row {
        padding-bottom: 13px;
        border-bottom: 1px solid #f0f2f7;
    }

    .ams-info-row:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .ams-info-row span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .ams-progress-summary {
        justify-content: space-between;
        gap: 15px;
        margin: 30px 0 23px;
    }

    .ams-progress-label {
        color: var(--ams-muted);
        font-size: 12px;
    }

    .ams-page .ams-progress-summary h2 {
        margin: 6px 0 0;
        color: var(--ams-primary);
        font-size: 34px;
        font-weight: 700;
    }

    .ams-progress-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        flex-shrink: 0;
        border-radius: 50%;
        background: conic-gradient(
            #3376f2 var(--ams-progress),
            #eaf0fa var(--ams-progress)
        );
        position: relative;
    }

    .ams-progress-circle::before {
        position: absolute;
        inset: 8px;
        border-radius: 50%;
        background: #fff;
        content: "";
    }

    .ams-progress-circle span {
        z-index: 1;
        font-size: 16px;
        font-weight: 700;
    }

    .ams-progress-track {
        height: 9px;
        overflow: hidden;
        border-radius: 20px;
        background: #edf1f8;
    }

    .ams-progress-fill {
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #3376f2, #54a0ff);
        transition: width .3s ease;
    }

    .ams-progress-note {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 17px 0 0;
        color: var(--ams-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .ams-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .ams-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 20px;
    }

    .ams-stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        font-size: 19px;
    }

    .ams-stat-card span {
        display: block;
        margin-bottom: 6px;
        color: var(--ams-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    .ams-page .ams-stat-card h3 {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
    }

    .ams-section-header {
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 22px;
    }

    .ams-count {
        flex-shrink: 0;
        padding: 7px 11px;
        border: 1px solid #e5ebf6;
        border-radius: 9px;
        background: #f8faff;
        color: #5b6a83;
        font-size: 11px;
        font-weight: 600;
    }

    .ams-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .ams-table {
        width: 100%;
        border-collapse: collapse;
        white-space: nowrap;
    }

    .ams-table thead th {
        padding: 13px 14px;
        border-bottom: 1px solid var(--ams-border);
        background: #f8faff;
        color: #728098;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
    }

    .ams-table tbody td {
        padding: 15px 14px;
        border-bottom: 1px solid #eff2f7;
        color: #526078;
        font-size: 12px;
    }

    .ams-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .ams-session-name {
        gap: 11px;
    }

    .ams-session-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #edf3ff;
        color: var(--ams-primary);
        font-size: 16px;
    }

    .ams-session-name strong {
        display: block;
        max-width: 240px;
        overflow: hidden;
        color: var(--ams-text);
        font-size: 12px;
        text-overflow: ellipsis;
    }

    .ams-session-name small {
        display: block;
        margin-top: 4px;
        color: var(--ams-muted);
        font-size: 10px;
    }

    .ams-session-status {
        display: inline-flex;
        padding: 6px 9px;
        border-radius: 20px;
        background: #edf3ff;
        color: #3376f2;
        font-size: 10px;
        font-weight: 700;
    }

    .ams-session-completed {
        background: #e9fbf2;
        color: #128354;
    }

    .ams-session-cancelled,
    .ams-session-rejected {
        background: #fff0f0;
        color: #cf4444;
    }

    .ams-session-confirmed {
        background: #f0eaff;
        color: #7650c9;
    }

    .ams-session-rescheduled {
        background: #fff5e5;
        color: #b77913;
    }

    .ams-empty {
        padding: 38px 18px;
        text-align: center;
    }

    .ams-empty-compact {
        padding: 26px 18px;
    }

    .ams-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        margin: 0 auto 13px;
        border-radius: 16px;
        background: #f0f4fb;
        color: #8795aa;
        font-size: 23px;
    }

    .ams-page .ams-empty h4 {
        margin: 0 0 7px;
        font-size: 14px;
        font-weight: 700;
    }

    .ams-empty p {
        margin: 0;
        color: var(--ams-muted);
        font-size: 12px;
        line-height: 1.7;
    }

    .ams-feedback-list {
        display: grid;
        gap: 15px;
    }

    .ams-feedback-item {
        align-items: flex-start;
        gap: 14px;
        padding: 17px;
        border: 1px solid #edf0f7;
        border-radius: 13px;
        background: #fcfdff;
    }

    .ams-feedback-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 12px;
        background: #f3edff;
        color: #8659d8;
    }

    .ams-feedback-content {
        flex: 1;
        min-width: 0;
    }

    .ams-feedback-top {
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ams-feedback-top strong {
        font-size: 13px;
    }

    .ams-rating {
        color: #d18a12;
        font-size: 12px;
        font-weight: 700;
    }

    .ams-feedback-content p {
        margin: 10px 0;
        color: #59677e;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .ams-feedback-content small {
        color: var(--ams-muted);
        font-size: 11px;
    }

    .ams-footer {
        display: flex;
        justify-content: flex-start;
        margin-top: 5px;
    }

    .ams-back-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 11px 16px;
        border: 1px solid #dfe6f2;
        border-radius: 10px;
        background: #fff;
        color: #42516a;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: .2s ease;
    }

    .ams-back-button:hover {
        border-color: #b9ceff;
        background: #f5f8ff;
        color: var(--ams-primary);
    }

    @media (max-width: 1100px) {
        .ams-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ams-overview {
            grid-template-columns: minmax(0, 1fr) 65px minmax(0, 1fr);
        }

        .ams-profile-card {
            padding: 18px;
        }
    }

    @media (max-width: 768px) {
        .ams-page {
            padding: 16px;
        }

        .ams-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .ams-page .ams-header h1 {
            font-size: 22px;
        }

        .ams-overview {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        .ams-connection {
            flex-direction: row;
            justify-content: center;
        }

        .ams-connection-icon {
            width: 34px;
            height: 34px;
        }

        .ams-main-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .ams-card {
            padding: 18px;
        }

        .ams-section-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .ams-count {
            align-self: flex-start;
        }
    }

    @media (max-width: 480px) {
        .ams-page {
            padding: 12px;
        }

        .ams-title-icon {
            width: 44px;
            height: 44px;
        }

        .ams-page .ams-header h1 {
            font-size: 20px;
        }

        .ams-page .ams-header p {
            font-size: 12px;
            line-height: 1.6;
        }

        .ams-profile-card {
            padding: 16px;
        }

        .ams-avatar {
            width: 49px;
            height: 49px;
            border-radius: 14px;
        }

        .ams-page .ams-profile-info h2 {
            font-size: 15px;
        }

        .ams-stats {
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }

        .ams-stat-card {
            padding: 15px;
        }

        .ams-stat-icon {
            width: 40px;
            height: 40px;
        }

        .ams-progress-circle {
            width: 75px;
            height: 75px;
        }

        .ams-progress-summary {
            margin-top: 24px;
        }

        .ams-feedback-item {
            padding: 13px;
        }
    }
</style>
@endsection
