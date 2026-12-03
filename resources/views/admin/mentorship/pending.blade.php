@extends('admin.layout.app')

@section('title', 'Pending Mentorship Verification')
@section('page-title', 'Pending Mentorship')

@section('content')
<div class="pmv-page">

    {{-- Header --}}
    <div class="pmv-header">
        <div>
            <a href="{{ route('admin.mentorship.active') }}" class="pmv-back">
                <i class="bi bi-arrow-left"></i>
                Active Mentorships
            </a>

            <div class="pmv-title-row">
                <div class="pmv-title-icon">
                    <i class="bi bi-shield-check"></i>
                </div>

                <div>
                    <h1>Pending Mentorship Verification</h1>
                    <p>Review and verify mentorship requests accepted by mentors.</p>
                </div>
            </div>
        </div>

        <div class="pmv-header-count">
            <span class="pmv-count-icon">
                <i class="bi bi-hourglass-split"></i>
            </span>
            <div>
                <strong>{{ $requests->count() }}</strong>
                <span>Pending requests</span>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="pmv-alert pmv-alert-success">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="pmv-alert pmv-alert-danger">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="pmv-alert pmv-alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Request List --}}
    @forelse($requests as $request)
        @php
            $studentName = $request->student?->name ?? 'Student unavailable';
            $mentorName = $request->mentor?->name ?? 'Mentor unavailable';

            $studentInitials = collect(explode(' ', trim($studentName)))
                ->filter()
                ->take(2)
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->implode('');

            $mentorInitials = collect(explode(' ', trim($mentorName)))
                ->filter()
                ->take(2)
                ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                ->implode('');
        @endphp

        <article class="pmv-request-card">

            {{-- Request Card Header --}}
            <div class="pmv-card-header">
                <div class="pmv-request-label">
                    <span class="pmv-request-icon">
                        <i class="bi bi-people"></i>
                    </span>

                    <div>
                        <h2>Mentorship Request #{{ $request->id }}</h2>
                        <p>Review the information before making a decision.</p>
                    </div>
                </div>

                <span class="pmv-status">
                    <span class="pmv-status-dot"></span>
                    Pending verification
                </span>
            </div>

            {{-- Student and Mentor --}}
            <div class="pmv-people-grid">

                {{-- Student --}}
                <div class="pmv-person-card">
                    <div class="pmv-person-top">
                        <div class="pmv-avatar pmv-avatar-student">
                            {{ $studentInitials ?: 'S' }}
                        </div>

                        <div class="pmv-person-info">
                            <span class="pmv-role">STUDENT</span>
                            <h3>{{ $studentName }}</h3>
                            <p>{{ $request->student?->email ?? 'No email available' }}</p>
                        </div>
                    </div>

                    <div class="pmv-person-footer">
                        <span><i class="bi bi-mortarboard"></i> Student applicant</span>
                    </div>
                </div>

                {{-- Connection --}}
                <div class="pmv-connection">
                    <div class="pmv-connection-icon">
                        <i class="bi bi-arrow-left-right"></i>
                    </div>
                    <span>MENTORSHIP</span>
                </div>

                {{-- Mentor --}}
                <div class="pmv-person-card">
                    <div class="pmv-person-top">
                        <div class="pmv-avatar pmv-avatar-mentor">
                            {{ $mentorInitials ?: 'M' }}
                        </div>

                        <div class="pmv-person-info">
                            <span class="pmv-role">MENTOR</span>
                            <h3>{{ $mentorName }}</h3>
                            <p>{{ $request->mentor?->email ?? 'No email available' }}</p>
                        </div>
                    </div>

                    <div class="pmv-person-footer">
                        <span>
                            <i class="bi bi-people"></i>
                            Active mentees:
                            <strong>{{ $request->mentor_active_count ?? 0 }}</strong>
                        </span>
                    </div>
                </div>

            </div>

            {{-- Request Details --}}
            <div class="pmv-details-section">
                <div class="pmv-section-heading">
                    <div class="pmv-section-icon">
                        <i class="bi bi-clipboard-check"></i>
                    </div>
                    <div>
                        <h3>Request Information</h3>
                        <p>Career objectives and mentorship preferences</p>
                    </div>
                </div>

                <div class="pmv-details-grid">

                    <div class="pmv-detail-item pmv-detail-wide">
                        <span class="pmv-detail-label">
                            <i class="bi bi-bullseye"></i>
                            Career Goal
                        </span>
                        <p>{{ $request->career_goal ?: 'Not provided' }}</p>
                    </div>

                    <div class="pmv-detail-item">
                        <span class="pmv-detail-label">
                            <i class="bi bi-lightbulb"></i>
                            Goal
                        </span>
                        <p>{{ $request->goal ?: 'Not provided' }}</p>
                    </div>

                    <div class="pmv-detail-item">
                        <span class="pmv-detail-label">
                            <i class="bi bi-tools"></i>
                            Current Skills
                        </span>
                        <p>{{ $request->current_skills ?: 'Not provided' }}</p>
                    </div>

                    <div class="pmv-detail-item">
                        <span class="pmv-detail-label">
                            <i class="bi bi-calendar-week"></i>
                            Preferred Frequency
                        </span>
                        <p>{{ $request->frequency ? ucfirst(str_replace('_', ' ', $request->frequency)) : 'Not specified' }}</p>
                    </div>

                    <div class="pmv-detail-item">
                        <span class="pmv-detail-label">
                            <i class="bi bi-clock-history"></i>
                            Accepted At
                        </span>
                        <p>
                            {{ $request->accepted_at?->format('d M Y, h:i A') ?? 'Not available' }}
                        </p>
                    </div>

                </div>

                {{-- Student Message --}}
                @if($request->message)
                    <div class="pmv-message">
                        <div class="pmv-message-icon">
                            <i class="bi bi-chat-left-text"></i>
                        </div>
                        <div>
                            <strong>Student's Message</strong>
                            <p>{{ $request->message }}</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Actions --}}
            <div class="pmv-card-actions">
                <div class="pmv-action-note">
                    <i class="bi bi-info-circle"></i>
                    Verify the request before approving it.
                </div>

                <div class="pmv-action-buttons">

                    <a href="{{ route('admin.mentorship.pending.show', $request) }}"
                       class="pmv-btn pmv-btn-view">
                        <i class="bi bi-eye"></i>
                        View Details
                    </a>

                    <form method="POST"
                          action="{{ route('admin.mentorship.approve', $request) }}"
                          onsubmit="return confirm('Are you sure you want to approve this mentorship request?');">
                        @csrf

                        <button type="submit" class="pmv-btn pmv-btn-approve">
                            <i class="bi bi-check2-circle"></i>
                            Approve
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.mentorship.reject', $request) }}"
                          onsubmit="return confirm('Are you sure you want to reject this mentorship request?');">
                        @csrf

                        <button type="submit" class="pmv-btn pmv-btn-reject">
                            <i class="bi bi-x-circle"></i>
                            Reject
                        </button>
                    </form>

                </div>
            </div>

        </article>

    @empty
        <div class="pmv-empty">
            <div class="pmv-empty-icon">
                <i class="bi bi-shield-check"></i>
            </div>

            <h2>No Pending Verifications</h2>

            <p>
                All caught up! There are currently no mentorship requests
                waiting for admin verification.
            </p>

            <a href="{{ route('admin.mentorship.active') }}" class="pmv-btn pmv-btn-view">
                <i class="bi bi-people"></i>
                View Active Mentorships
            </a>
        </div>
    @endforelse

</div>

<style>
    .pmv-page {
        --pmv-primary: #3376f2;
        --pmv-primary-dark: #245bd0;
        --pmv-text: #17243a;
        --pmv-muted: #718096;
        --pmv-border: #e8edf5;
        --pmv-green: #159b69;
        --pmv-red: #d94848;

        width: 100%;
        max-width: 1450px;
        margin: 0 auto;
        padding: 26px;
        color: var(--pmv-text);
        font-family: inherit;
    }

    .pmv-page *,
    .pmv-page *::before,
    .pmv-page *::after {
        box-sizing: border-box;
    }

    .pmv-header,
    .pmv-title-row,
    .pmv-request-label,
    .pmv-person-top,
    .pmv-section-heading,
    .pmv-card-header,
    .pmv-card-actions,
    .pmv-action-buttons {
        display: flex;
        align-items: center;
    }

    .pmv-header {
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 26px;
    }

    .pmv-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        color: var(--pmv-primary);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .pmv-back:hover {
        color: var(--pmv-primary-dark);
    }

    .pmv-title-row {
        gap: 14px;
    }

    .pmv-title-icon,
    .pmv-request-icon,
    .pmv-section-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 13px;
    }

    .pmv-title-icon {
        width: 52px;
        height: 52px;
        background: #eaf1ff;
        color: var(--pmv-primary);
        font-size: 23px;
    }

    .pmv-page .pmv-header h1 {
        margin: 0 0 6px;
        font-size: 25px;
        font-weight: 700;
        letter-spacing: -.5px;
    }

    .pmv-page .pmv-header p {
        margin: 0;
        color: var(--pmv-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .pmv-header-count {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 17px;
        border: 1px solid var(--pmv-border);
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20, 40, 80, .035);
    }

    .pmv-count-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #fff5e5;
        color: #d58a16;
        font-size: 19px;
    }

    .pmv-header-count strong,
    .pmv-header-count span:not(.pmv-count-icon) {
        display: block;
    }

    .pmv-header-count strong {
        font-size: 21px;
        line-height: 1.3;
    }

    .pmv-header-count div span {
        color: var(--pmv-muted);
        font-size: 11px;
    }

    .pmv-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 16px;
        margin-bottom: 18px;
        border: 1px solid transparent;
        border-radius: 12px;
        font-size: 13px;
    }

    .pmv-alert-success {
        border-color: #bcebd6;
        background: #edfcf5;
        color: #11764f;
    }

    .pmv-alert-danger {
        border-color: #f5cccc;
        background: #fff2f2;
        color: #b83232;
    }

    .pmv-request-card {
        margin-bottom: 22px;
        overflow: hidden;
        border: 1px solid var(--pmv-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20, 40, 80, .035);
    }

    .pmv-card-header {
        justify-content: space-between;
        gap: 15px;
        padding: 22px 24px;
        border-bottom: 1px solid var(--pmv-border);
    }

    .pmv-request-label {
        gap: 13px;
        min-width: 0;
    }

    .pmv-request-icon {
        width: 45px;
        height: 45px;
        background: #edf3ff;
        color: var(--pmv-primary);
        font-size: 20px;
    }

    .pmv-page .pmv-card-header h2 {
        margin: 0 0 5px;
        font-size: 16px;
        font-weight: 700;
    }

    .pmv-page .pmv-card-header p {
        margin: 0;
        color: var(--pmv-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .pmv-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 9px 12px;
        border: 1px solid #f3dfb1;
        border-radius: 30px;
        background: #fff8e8;
        color: #a56b0b;
        font-size: 11px;
        font-weight: 700;
    }

    .pmv-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #e6a12b;
    }

    .pmv-people-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 80px minmax(0, 1fr);
        align-items: center;
        gap: 14px;
        padding: 22px 24px;
        border-bottom: 1px solid var(--pmv-border);
    }

    .pmv-person-card {
        min-width: 0;
        padding: 18px;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        background: #fcfdff;
    }

    .pmv-person-top {
        gap: 13px;
        min-width: 0;
    }

    .pmv-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 53px;
        height: 53px;
        border-radius: 15px;
        font-size: 18px;
        font-weight: 700;
    }

    .pmv-avatar-student {
        background: #eaf1ff;
        color: #3376f2;
    }

    .pmv-avatar-mentor {
        background: #e7faf2;
        color: #159b69;
    }

    .pmv-person-info {
        min-width: 0;
    }

    .pmv-role {
        display: block;
        margin-bottom: 5px;
        color: var(--pmv-muted);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .pmv-page .pmv-person-info h3 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .pmv-person-info p {
        margin: 0;
        color: var(--pmv-muted);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .pmv-person-footer {
        margin-top: 17px;
        padding-top: 13px;
        border-top: 1px solid #e8edf5;
        color: #718096;
        font-size: 11px;
    }

    .pmv-person-footer span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .pmv-person-footer strong {
        color: var(--pmv-text);
    }

    .pmv-connection {
        display: flex;
        align-items: center;
        flex-direction: column;
        gap: 8px;
        color: #8b98ab;
        text-align: center;
    }

    .pmv-connection-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: 1px solid #dce7ff;
        border-radius: 50%;
        background: #f0f5ff;
        color: var(--pmv-primary);
    }

    .pmv-connection span {
        font-size: 8px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .pmv-details-section {
        padding: 23px 24px;
    }

    .pmv-section-heading {
        gap: 12px;
        margin-bottom: 21px;
    }

    .pmv-section-icon {
        width: 42px;
        height: 42px;
        background: #edf3ff;
        color: var(--pmv-primary);
        font-size: 18px;
    }

    .pmv-page .pmv-section-heading h3 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 700;
    }

    .pmv-section-heading p {
        margin: 0;
        color: var(--pmv-muted);
        font-size: 12px;
    }

    .pmv-details-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .pmv-detail-item {
        min-width: 0;
        padding: 16px;
        border: 1px solid #edf0f7;
        border-radius: 12px;
        background: #fff;
    }

    .pmv-detail-wide {
        grid-column: 1 / -1;
    }

    .pmv-detail-label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: var(--pmv-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .pmv-detail-label i {
        color: var(--pmv-primary);
        font-size: 14px;
    }

    .pmv-detail-item p {
        margin: 0;
        color: #34435b;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .pmv-message {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-top: 15px;
        padding: 17px;
        border: 1px solid #e4eaff;
        border-radius: 12px;
        background: #f7f9ff;
    }

    .pmv-message-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 37px;
        height: 37px;
        border-radius: 11px;
        background: #e8efff;
        color: var(--pmv-primary);
    }

    .pmv-message strong {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
    }

    .pmv-message p {
        margin: 0;
        color: #526078;
        font-size: 12px;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .pmv-card-actions {
        justify-content: space-between;
        gap: 18px;
        padding: 17px 24px;
        border-top: 1px solid var(--pmv-border);
        background: #fafbfe;
    }

    .pmv-action-note {
        display: flex;
        align-items: center;
        gap: 8px;
        color: var(--pmv-muted);
        font-size: 11px;
        line-height: 1.6;
    }

    .pmv-action-note i {
        color: var(--pmv-primary);
    }

    .pmv-action-buttons {
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
    }

    .pmv-action-buttons form {
        margin: 0;
    }

    .pmv-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 10px 14px;
        border: 1px solid transparent;
        border-radius: 9px;
        cursor: pointer;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        transition: background .2s ease, border-color .2s ease, color .2s ease;
        white-space: nowrap;
    }

    .pmv-btn-view {
        border-color: #d8e4ff;
        background: #fff;
        color: var(--pmv-primary);
    }

    .pmv-btn-view:hover {
        border-color: var(--pmv-primary);
        background: #edf3ff;
        color: var(--pmv-primary-dark);
    }

    .pmv-btn-approve {
        background: #159b69;
        color: #fff;
    }

    .pmv-btn-approve:hover {
        background: #107c53;
    }

    .pmv-btn-reject {
        border-color: #f0caca;
        background: #fff;
        color: var(--pmv-red);
    }

    .pmv-btn-reject:hover {
        border-color: var(--pmv-red);
        background: #fff1f1;
        color: #b83232;
    }

    .pmv-empty {
        padding: 55px 24px;
        border: 1px solid var(--pmv-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 4px 18px rgba(20, 40, 80, .035);
        text-align: center;
    }

    .pmv-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 68px;
        height: 68px;
        margin: 0 auto 18px;
        border-radius: 20px;
        background: #e9fbf2;
        color: #159b69;
        font-size: 29px;
    }

    .pmv-page .pmv-empty h2 {
        margin: 0 0 10px;
        font-size: 19px;
        font-weight: 700;
    }

    .pmv-empty p {
        max-width: 480px;
        margin: 0 auto 21px;
        color: var(--pmv-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    @media (max-width: 1050px) {
        .pmv-people-grid {
            grid-template-columns: minmax(0, 1fr) 55px minmax(0, 1fr);
            padding: 18px;
        }

        .pmv-person-card {
            padding: 14px;
        }

        .pmv-card-actions {
            align-items: flex-start;
            flex-direction: column;
        }

        .pmv-action-buttons {
            justify-content: flex-start;
        }
    }

    @media (max-width: 768px) {
        .pmv-page {
            padding: 16px;
        }

        .pmv-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .pmv-page .pmv-header h1 {
            font-size: 21px;
        }

        .pmv-header-count {
            width: 100%;
        }

        .pmv-card-header {
            align-items: flex-start;
            flex-direction: column;
            padding: 18px;
        }

        .pmv-people-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 11px;
            padding: 17px;
        }

        .pmv-connection {
            flex-direction: row;
            justify-content: center;
        }

        .pmv-connection-icon {
            width: 33px;
            height: 33px;
        }

        .pmv-details-section {
            padding: 18px;
        }

        .pmv-card-actions {
            padding: 17px 18px;
        }

        .pmv-action-buttons {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .pmv-page {
            padding: 12px;
        }

        .pmv-title-icon {
            width: 44px;
            height: 44px;
            font-size: 20px;
        }

        .pmv-page .pmv-header h1 {
            font-size: 19px;
        }

        .pmv-title-row {
            align-items: flex-start;
            gap: 11px;
        }

        .pmv-details-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .pmv-detail-wide {
            grid-column: auto;
        }

        .pmv-action-buttons {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        }

        .pmv-action-buttons .pmv-btn {
            width: 100%;
            padding: 10px 8px;
            font-size: 11px;
        }

        .pmv-action-buttons form {
            width: 100%;
        }

        .pmv-action-buttons form:last-child {
            grid-column: 1 / -1;
        }

        .pmv-action-buttons form:last-child .pmv-btn {
            width: 100%;
        }

        .pmv-empty {
            padding: 40px 18px;
        }
    }
</style>
@endsection
