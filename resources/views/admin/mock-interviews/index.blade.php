@extends('admin.layout.app')

@section('title', 'Mock Interview Management')
@section('page-title', 'Mock Interview')
@section('content')

<style>
    /* =========================================
       MOCK INTERVIEWS - MINIMAL ADMIN UI
    ========================================= */

    .mi-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .mi-page * {
        box-sizing: border-box;
    }

    /* Header */

    .mi-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
        text-align: center;
    }

    .mi-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
    }

    .mi-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .mi-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }

    .mi-count-number {
        color: #2563eb;
        font-weight: 600;
    }

    /* Alerts */

    .mi-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        line-height: 1.6;
    }

    .mi-alert i {
        margin-top: 3px;
    }

    .mi-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Cards */

    .mi-card {
        overflow: hidden;
        margin-bottom: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .mi-card-header {
        padding: 19px 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .mi-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #1e293b;
        font-size: 15px;
        font-weight: 600;
    }

    .mi-card-title i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        border: 1px solid #dbeafe;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
    }

    .mi-card-description {
        margin: 7px 0 0 40px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.6;
    }

    /* Assignment Form */

    .mi-form {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr)) auto;
        align-items: end;
        gap: 18px;
        padding: 22px 20px;
    }

    .mi-form-group {
        min-width: 0;
    }

    .mi-label {
        display: block;
        margin-bottom: 8px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    .mi-required {
        color: #ef4444;
    }

    .mi-select {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 9px 35px 9px 12px;
        border: 1px solid #dbe2ea;
        border-radius: 7px;
        outline: none;
        background-color: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .mi-select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.10);
    }

    .mi-select option {
        color: #334155;
    }

    .mi-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 42px;
        padding: 10px 17px;
        border: 1px solid #3376f2;
        border-radius: 7px;
        background: #3376f2;
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.15s, border-color 0.15s;
    }

    .mi-btn:hover {
        border-color: #2563eb;
        background: #2563eb;
        color: #ffffff;
    }

    .mi-btn:focus-visible,
    .mi-view-btn:focus-visible {
        outline: 3px solid rgba(51, 118, 242, 0.25);
        outline-offset: 2px;
    }

    /* Table */

    .mi-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .mi-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .mi-table thead {
        background: #f8fafc;
    }

    .mi-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .mi-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
    }

    .mi-table tbody tr {
        transition: background 0.15s ease;
    }

    .mi-table tbody tr:hover {
        background: #fbfdff;
    }

    .mi-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* People */

    .mi-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .mi-avatar {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid #dbeafe;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .mi-person-name {
        color: #334155;
        font-size: 13px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .mi-muted {
        color: #94a3b8;
    }

    /* Schedule */

    .mi-schedule {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        min-width: 155px;
    }

    .mi-schedule-icon {
        margin-top: 2px;
        color: #94a3b8;
        font-size: 13px;
    }

    .mi-schedule-date {
        color: #475569;
        font-size: 12px;
        line-height: 1.6;
        white-space: nowrap;
    }

    /* Status */

    .mi-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .mi-status-scheduled,
    .mi-status-assigned,
    .mi-status-pending {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .mi-status-completed {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .mi-status-cancelled,
    .mi-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .mi-status-in_progress,
    .mi-status-accepted {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .mi-status-unknown {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    /* View Button */

    .mi-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 7px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #2563eb;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.15s, border-color 0.15s;
    }

    .mi-view-btn:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    /* Empty State */

    .mi-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .mi-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 16px;
        border: 1px solid #e2e8f0;
        border-radius: 50%;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 20px;
    }

    .mi-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .mi-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Pagination */

    .mi-pagination {
        margin-top: 20px;
    }

    .mi-pagination nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .mi-pagination nav > div {
        margin: 0;
    }

    .mi-pagination svg {
        width: 16px;
        height: 16px;
    }

    .mi-pagination a,
    .mi-pagination span[aria-current],
    .mi-pagination nav button {
        border-radius: 6px;
    }

    /* Responsive */

    @media (max-width: 900px) {
        .mi-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mi-form .mi-btn {
            width: fit-content;
        }
    }

    @media (max-width: 768px) {
        .mi-page {
            padding: 20px 14px;
        }

        .mi-heading {
            font-size: 21px;
        }

        .mi-table th,
        .mi-table td {
            padding: 13px 14px;
        }

        .mi-pagination nav {
            justify-content: center;
        }
    }

    @media (max-width: 520px) {
        .mi-page {
            padding: 16px 10px;
        }

        .mi-heading {
            font-size: 19px;
        }

        .mi-form {
            grid-template-columns: minmax(0, 1fr);
            gap: 16px;
            padding: 18px 15px;
        }

        .mi-form .mi-btn {
            width: 100%;
        }

        .mi-card-header {
            padding: 16px 15px;
        }

        .mi-card-description {
            margin-left: 0;
        }
    }
</style>

@php
    $interviewCount = method_exists($interviews, 'total')
        ? $interviews->total()
        : count($interviews);
@endphp

<div class="mi-page">

    {{-- Page Header --}}
    <div class="mi-header">
        <div>
            <h1 class="mi-heading">Mock Interview Management</h1>
            <p class="mi-subtitle">
                Assign interviews to mentors, monitor schedules, and review interview feedback.
            </p>
        </div>

        <div class="mi-count">
            <i class="fa-solid fa-comments"></i>
            <span class="mi-count-number">{{ $interviewCount }}</span>
            <span>Mock Interviews</span>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mi-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="mi-alert mi-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mi-alert mi-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Assign Interview --}}
    <section class="mi-card">

        <div class="mi-card-header">
            <h2 class="mi-card-title">
                <i class="fa-solid fa-user-plus"></i>
                Assign an Interview
            </h2>

            <p class="mi-card-description">
                Select a mentor and student to create a mock interview assignment.
            </p>
        </div>

        <form
            method="POST"
            action="{{ route('admin.mock-interviews.assign') }}"
            class="mi-form"
        >
            @csrf

            <div class="mi-form-group">
                <label for="mi-mentor" class="mi-label">
                    Mentor <span class="mi-required">*</span>
                </label>

                <select
                    id="mi-mentor"
                    name="mentor_id"
                    class="mi-select"
                    required
                >
                    <option value="">Select mentor</option>

                    @foreach($mentors as $mentor)
                        <option
                            value="{{ $mentor->id }}"
                            {{ (string) old('mentor_id') === (string) $mentor->id ? 'selected' : '' }}
                        >
                            {{ $mentor->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mi-form-group">
                <label for="mi-student" class="mi-label">
                    Student <span class="mi-required">*</span>
                </label>

                <select
                    id="mi-student"
                    name="student_id"
                    class="mi-select"
                    required
                >
                    <option value="">Select student</option>

                    @foreach($students as $student)
                        <option
                            value="{{ $student->id }}"
                            {{ (string) old('student_id') === (string) $student->id ? 'selected' : '' }}
                        >
                            {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="mi-btn">
                <i class="fa-solid fa-plus"></i>
                Assign Interview
            </button>

        </form>
    </section>

    {{-- Interview List --}}
    <section class="mi-card">

        <div class="mi-card-header">
            <h2 class="mi-card-title">
                <i class="fa-solid fa-calendar-check"></i>
                Assigned Interviews
            </h2>

            <p class="mi-card-description">
                View assigned students, their mentors, schedules, and interview status.
            </p>
        </div>

        <div class="mi-table-wrapper">
            <table class="mi-table">

                <thead>
                    <tr>
                        <th scope="col">Student</th>
                        <th scope="col">Mentor</th>
                        <th scope="col">Scheduled</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="text-align: right;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($interviews as $interview)

                        @php
                            $studentName = $interview->student->name ?? null;
                            $mentorName = $interview->mentor->name ?? null;

                            $rawStatus = strtolower(trim($interview->status ?? 'unknown'));
                            $statusKey = preg_replace('/[^a-z0-9_-]/', '', $rawStatus);

                            $statusLabel = ucfirst(
                                str_replace('_', ' ', $rawStatus)
                            );

                            $knownStatuses = [
                                'scheduled',
                                'assigned',
                                'pending',
                                'completed',
                                'cancelled',
                                'rejected',
                                'in_progress',
                                'accepted',
                            ];

                            $statusClass = in_array($statusKey, $knownStatuses, true)
                                ? $statusKey
                                : 'unknown';
                        @endphp

                        <tr>
                            {{-- Student --}}
                            <td>
                                @if($studentName)
                                    <div class="mi-person">
                                        <span class="mi-avatar">
                                            {{ strtoupper(substr($studentName, 0, 1)) }}
                                        </span>

                                        <span class="mi-person-name">
                                            {{ $studentName }}
                                        </span>
                                    </div>
                                @else
                                    <span class="mi-muted">Student unavailable</span>
                                @endif
                            </td>

                            {{-- Mentor --}}
                            <td>
                                @if($mentorName)
                                    <div class="mi-person">
                                        <span class="mi-avatar">
                                            {{ strtoupper(substr($mentorName, 0, 1)) }}
                                        </span>

                                        <span class="mi-person-name">
                                            {{ $mentorName }}
                                        </span>
                                    </div>
                                @else
                                    <span class="mi-muted">Mentor unavailable</span>
                                @endif
                            </td>

                            {{-- Schedule --}}
                            <td>
                                @if($interview->scheduled_at)
                                    <div class="mi-schedule">
                                        <i class="fa-regular fa-calendar mi-schedule-icon"></i>

                                        <span class="mi-schedule-date">
                                            {{ $interview->scheduled_at->format('d M Y') }}
                                            <br>
                                            <span class="mi-muted">
                                                {{ $interview->scheduled_at->format('h:i A') }}
                                            </span>
                                        </span>
                                    </div>
                                @else
                                    <span class="mi-muted">
                                        Not scheduled
                                    </span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                <span class="mi-status mi-status-{{ $statusClass }}">
                                    @if($statusClass === 'completed')
                                        <i class="fa-solid fa-circle-check"></i>
                                    @elseif($statusClass === 'scheduled')
                                        <i class="fa-regular fa-calendar-check"></i>
                                    @elseif(in_array($statusClass, ['pending', 'assigned']))
                                        <i class="fa-regular fa-clock"></i>
                                    @elseif($statusClass === 'cancelled' || $statusClass === 'rejected')
                                        <i class="fa-solid fa-circle-xmark"></i>
                                    @else
                                        <i class="fa-solid fa-circle-info"></i>
                                    @endif

                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div style="display:flex;justify-content:flex-end;">
                                    <a
                                        href="{{ route('admin.mock-interviews.show', $interview) }}"
                                        class="mi-view-btn"
                                    >
                                        <i class="fa-regular fa-eye"></i>
                                        View Details
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="mi-empty">
                                    <div class="mi-empty-icon">
                                        <i class="fa-solid fa-comments"></i>
                                    </div>

                                    <h3 class="mi-empty-title">
                                        No interviews assigned yet
                                    </h3>

                                    <p class="mi-empty-text">
                                        Assign a mentor and student using the form above.
                                        Their interviews will appear here.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </section>

    {{-- Pagination --}}
    @if(method_exists($interviews, 'hasPages') && $interviews->hasPages())
        <div class="mi-pagination">
            {{ $interviews->withQueryString()->links('vendor.pagination.admin') }}
        </div>
    @endif

</div>

@endsection
