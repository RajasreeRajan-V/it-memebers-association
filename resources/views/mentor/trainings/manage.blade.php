{{-- resources/views/mentor/trainings/manage.blade.php --}}
@extends('layouts.app')

@section('title', 'Manage Training: ' . $training->title)

@section('content')

<style>
/* =========================================
   TRAINING MANAGEMENT - PROFESSIONAL UI
========================================= */
.mg-page {
    --mg-primary: #3376F2;
    --mg-primary-dark: #245CC5;
    --mg-text: #172033;
    --mg-muted: #718096;
    --mg-border: #E7ECF3;
    --mg-bg: #F7F9FC;
    --mg-green: #16A36A;
    --mg-shadow: 0 2px 12px rgba(23, 32, 51, .05);

    /* Side spacing: gives breathing room on the left and right */
    max-width: 1240px;
    margin: 0 auto;
    padding: 40px 60px 70px;
    color: var(--mg-text);
    font-family: inherit;
}

.mg-page * {
    box-sizing: border-box;
}

/* ---------- PAGE HEADER (card style) ---------- */
.mg-page .mg-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    background: #fff;
    border: 1px solid var(--mg-border);
    border-radius: 16px;
    padding: 26px 30px;
    margin-bottom: 28px;
    box-shadow: var(--mg-shadow);
    position: relative;
    overflow: hidden;
}

.mg-page .mg-top::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 5px;
    background: linear-gradient(180deg, var(--mg-primary), #6FA0FF);
}

.mg-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #64748B;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 12px;
    transition: .2s;
}

.mg-back:hover {
    color: var(--mg-primary);
}

.mg-heading {
    min-width: 0;
    flex: 1;
}

.mg-heading h1 {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: -.6px;
    margin: 0 0 8px;
    color: var(--mg-text);
    overflow-wrap: anywhere;
}

.mg-heading p {
    font-size: 13px;
    color: var(--mg-muted);
    margin: 0;
}

.mg-edit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 11px 20px;
    background: var(--mg-primary);
    border: 1px solid var(--mg-primary);
    color: #fff;
    border-radius: 9px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: .2s;
    box-shadow: 0 4px 12px rgba(51, 118, 242, .22);
}

.mg-edit-btn:hover {
    background: var(--mg-primary-dark);
    border-color: var(--mg-primary-dark);
    color: #fff;
    transform: translateY(-1px);
}

/* ALERTS */
.mg-page .alert {
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 22px;
}

/* SECTION HEADINGS */
.mg-section-title {
    font-size: 17px;
    font-weight: 800;
    margin: 0;
    color: var(--mg-text);
}

.mg-section-subtitle {
    color: var(--mg-muted);
    font-size: 12.5px;
    margin: 6px 0 0;
}

/* ---------- KPI CARDS ---------- */
.mg-kpis {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 28px;
}

.mg-kpi {
    background: #fff;
    border: 1px solid var(--mg-border);
    border-radius: 14px;
    padding: 22px 20px;
    min-width: 0;
    transition: .2s;
    box-shadow: var(--mg-shadow);
}

.mg-kpi:hover {
    border-color: #C9D9FA;
    box-shadow: 0 8px 22px rgba(35, 77, 140, .09);
    transform: translateY(-2px);
}

.mg-kpi-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
}

.mg-kpi-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #EEF4FF;
    color: var(--mg-primary);
    font-size: 18px;
}

.mg-kpi:nth-child(2) .mg-kpi-icon { background: #EAF8F1; color: #16A36A; }
.mg-kpi:nth-child(3) .mg-kpi-icon { background: #FFF5E8; color: #D68A23; }
.mg-kpi:nth-child(4) .mg-kpi-icon { background: #F4EFFF; color: #8055C7; }
.mg-kpi:nth-child(5) .mg-kpi-icon { background: #E9F8FA; color: #1596A5; }

.mg-kpi strong {
    display: block;
    font-size: 28px;
    line-height: 1.2;
    font-weight: 800;
    color: var(--mg-text);
    letter-spacing: -.5px;
}

.mg-kpi span {
    display: block;
    color: var(--mg-muted);
    font-size: 12px;
    font-weight: 600;
    margin-top: 6px;
}

/* ---------- MAIN CARDS ---------- */
.mg-card {
    background: #fff;
    border: 1px solid var(--mg-border);
    border-radius: 16px;
    padding: 28px;
    margin-bottom: 26px;
    min-width: 0;
    box-shadow: var(--mg-shadow);
}

.mg-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 22px;
}

/* LEARNER FILTER */
.mg-filter {
    width: 165px;
}

.mg-page .form-select,
.mg-page .form-control {
    border: 1px solid #DCE3ED;
    border-radius: 9px;
    color: #334155;
    font-size: 13px;
    box-shadow: none;
    min-height: 41px;
    background-color: #fff;
}

.mg-page .form-select:focus,
.mg-page .form-control:focus {
    border-color: var(--mg-primary);
    box-shadow: 0 0 0 3px rgba(51,118,242,.10);
}

/* ---------- TABLE ---------- */
.mg-table-wrap {
    width: 100%;
    overflow-x: auto;
    border: 1px solid var(--mg-border);
    border-radius: 12px;
}

.mg-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin: 0;
    min-width: 850px;
}

.mg-table thead th {
    background: #F7F9FC;
    color: #64748B;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .45px;
    padding: 14px 18px;
    border-bottom: 1px solid var(--mg-border);
    white-space: nowrap;
}

.mg-table tbody td {
    padding: 17px 18px;
    border-bottom: 1px solid #EDF0F5;
    font-size: 13px;
    color: #475569;
    vertical-align: middle;
}

.mg-table tbody tr:last-child td {
    border-bottom: none;
}

.mg-table tbody tr:hover {
    background: #FAFBFE;
}

.mg-learner-name {
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 4px;
}

.mg-learner-email {
    font-size: 11px;
    color: #94A3B8;
}

.mg-role {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    background: #F1F5F9;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}

.mg-progress-cell {
    min-width: 160px;
}

.mg-progress-line {
    display: flex;
    align-items: center;
    gap: 10px;
}

.mg-bar {
    height: 8px;
    flex: 1;
    background: #EDF1F7;
    border-radius: 20px;
    overflow: hidden;
}

.mg-bar > div {
    height: 100%;
    background: var(--mg-primary);
    border-radius: 20px;
    transition: width .3s;
}

.mg-bar.done > div {
    background: var(--mg-green);
}

.mg-progress-value {
    min-width: 38px;
    text-align: right;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
}

.mg-status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    background: #F1F5F9;
    color: #64748B;
}

.mg-status.completed   { background: #E8F8EF; color: #16834F; }
.mg-status.in-progress { background: #EEF4FF; color: #3376F2; }
.mg-status.not-started { background: #FFF5E8; color: #B7791F; }

.mg-certificate-issued {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: #EAF8F0;
    color: #16834F;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}

.mg-verify-btn {
    background: #fff;
    color: #16834F;
    border: 1px solid #B7E5CB;
    border-radius: 7px;
    padding: 7px 11px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.mg-verify-btn:hover {
    background: #EAF8F0;
}

.mg-empty {
    text-align: center;
    padding: 44px 15px !important;
    color: #94A3B8 !important;
}

/* PAGINATION */
.mg-page nav {
    margin-top: 20px;
}

.mg-page .pagination {
    margin-bottom: 0;
    gap: 4px;
}

.mg-page .page-link {
    border-radius: 6px !important;
    color: var(--mg-primary);
    border-color: var(--mg-border);
    font-size: 12px;
}

.mg-page .page-item.active .page-link {
    background: var(--mg-primary);
    border-color: var(--mg-primary);
    color: #fff;
}

/* ---------- SESSION COMPLETION ---------- */
.mg-module {
    border: 1px solid var(--mg-border);
    border-radius: 12px;
    margin-bottom: 16px;
    overflow: hidden;
}

.mg-module:last-child {
    margin-bottom: 0;
}

.mg-module-title {
    padding: 14px 20px;
    background: #F7F9FC;
    font-size: 13px;
    font-weight: 800;
    color: #334155;
    border-bottom: 1px solid var(--mg-border);
}

.mg-session {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 14px 20px;
    border-bottom: 1px solid #F0F2F6;
}

.mg-session:last-child {
    border-bottom: none;
}

.mg-session-name {
    flex: 1;
    min-width: 0;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
}

.mg-preview {
    background: #EAF5FF;
    color: #2874C8;
    padding: 3px 7px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
    margin-left: 5px;
}

.mg-session-progress {
    width: 190px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.mg-session-count {
    min-width: 90px;
    text-align: right;
    font-size: 11px;
    color: #64748B;
}

/* ---------- RESOURCES ---------- */
.mg-resource-list {
    border: 1px solid var(--mg-border);
    border-radius: 12px;
    overflow: hidden;
    margin-bottom: 24px;
}

.mg-resource {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    padding: 15px 20px;
    border-bottom: 1px solid #EDF0F5;
}

.mg-resource:last-child {
    border-bottom: none;
}

.mg-resource-info {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.mg-resource-icon {
    width: 40px;
    height: 40px;
    flex-shrink: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 10px;
    background: #EEF4FF;
    color: var(--mg-primary);
    font-size: 17px;
}

.mg-resource-name {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
    overflow-wrap: anywhere;
}

.mg-resource-meta {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-top: 6px;
}

.mg-tag {
    font-size: 10px;
    padding: 4px 8px;
    border-radius: 5px;
    background: #F1F5F9;
    color: #64748B;
    font-weight: 700;
}

.mg-remove-btn {
    border: 1px solid #F2CACA;
    background: #fff;
    color: #D14A4A;
    padding: 7px 11px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.mg-remove-btn:hover {
    background: #FFF1F1;
}

/* ADD RESOURCE */
.mg-add-box {
    background: #F8FAFD;
    border: 1px solid var(--mg-border);
    border-radius: 12px;
    padding: 24px;
}

.mg-add-title {
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 18px;
    color: #334155;
}

.mg-field-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 7px;
}

.mg-add-btn {
    min-height: 41px;
    background: var(--mg-primary);
    border: 1px solid var(--mg-primary);
    color: #fff;
    font-size: 12px;
    font-weight: 700;
    border-radius: 9px;
}

.mg-add-btn:hover {
    background: var(--mg-primary-dark);
    color: #fff;
}

/* INFORMATION NOTE */
.mg-note {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    background: #F0F6FF;
    border: 1px solid #DCE9FF;
    border-radius: 12px;
    padding: 20px 22px;
    color: #45618A;
}

.mg-note-icon {
    font-size: 19px;
    color: var(--mg-primary);
}

.mg-note strong {
    display: block;
    color: #294B7A;
    font-size: 12.5px;
    margin-bottom: 4px;
}

.mg-note p {
    font-size: 12px;
    line-height: 1.6;
    margin: 0;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 1100px) {
    .mg-page {
        padding: 34px 36px 60px;
    }
}

@media (max-width: 1000px) {
    .mg-kpis {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 650px) {
    .mg-page {
        padding: 22px 16px 40px;
    }

    .mg-page .mg-top {
        padding: 20px 18px 20px 22px;
    }

    .mg-heading h1 {
        font-size: 21px;
    }

    .mg-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .mg-kpi {
        padding: 15px 13px;
    }

    .mg-kpi strong {
        font-size: 22px;
    }

    .mg-kpi span {
        font-size: 11px;
    }

    .mg-card {
        padding: 18px 14px;
    }

    .mg-filter {
        width: 100%;
    }

    .mg-session {
        flex-wrap: wrap;
        gap: 9px;
        padding: 13px 14px;
    }

    .mg-session-name {
        flex-basis: 100%;
    }

    .mg-session-progress {
        flex: 1;
        width: auto;
    }

    .mg-session-count {
        min-width: 75px;
    }

    .mg-resource {
        align-items: flex-start;
        padding: 14px;
    }

    .mg-add-box {
        padding: 16px;
    }
}
</style>

<div class="mg-page">

    {{-- ALERTS --}}
    @if (session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PAGE HEADER --}}
    <div class="mg-top">
        <div class="mg-heading">
            <a href="{{ route('mentor.trainings.index') }}" class="mg-back">
                <i class="bi bi-arrow-left"></i>
                My Trainings
            </a>

            <h1>{{ $training->title }}</h1>
            <p>Monitor learner performance, track sessions and manage training resources.</p>
        </div>

        <a href="{{ route('mentor.trainings.edit', $training) }}" class="mg-edit-btn">
            <i class="bi bi-pencil-square"></i>
            Edit Training
        </a>
    </div>

    {{-- PERFORMANCE OVERVIEW --}}
    <div class="mg-kpis">

        <div class="mg-kpi">
            <div class="mg-kpi-top">
                <div class="mg-kpi-icon"><i class="bi bi-people"></i></div>
            </div>
            <strong>{{ $performance['learners'] }}</strong>
            <span>Total Learners</span>
        </div>

        <div class="mg-kpi">
            <div class="mg-kpi-top">
                <div class="mg-kpi-icon"><i class="bi bi-check2-circle"></i></div>
            </div>
            <strong>{{ $performance['completion_rate'] }}%</strong>
            <span>Completion Rate</span>
        </div>

        <div class="mg-kpi">
            <div class="mg-kpi-top">
                <div class="mg-kpi-icon"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
            <strong>{{ $performance['avg_progress'] }}%</strong>
            <span>Average Progress</span>
        </div>

        <div class="mg-kpi">
            <div class="mg-kpi-top">
                <div class="mg-kpi-icon"><i class="bi bi-star"></i></div>
            </div>
            <strong>{{ $performance['avg_rating'] ?: '-' }}</strong>
            <span>Average Rating ({{ $performance['reviews'] }} reviews)</span>
        </div>

        <div class="mg-kpi">
            <div class="mg-kpi-top">
                <div class="mg-kpi-icon"><i class="bi bi-award"></i></div>
            </div>
            <strong>{{ $performance['certificates'] }}</strong>
            <span>Certificates Issued</span>
        </div>

    </div>

    {{-- LEARNERS --}}
    <div class="mg-card">

        <div class="mg-card-header">
            <div>
                <h2 class="mg-section-title">Learners &amp; Progress</h2>
                <p class="mg-section-subtitle">
                    View enrolled learners and monitor their training progress.
                </p>
            </div>

            <form method="GET" class="mg-filter">
                <select name="role" class="form-select" onchange="this.form.submit()">
                    <option value="">All Roles</option>
                    <option value="student" @selected($role === 'student')>Students</option>
                    <option value="employee" @selected($role === 'employee')>Employees</option>
                </select>
            </form>
        </div>

        <div class="mg-table-wrap">
            <table class="mg-table">
                <thead>
                    <tr>
                        <th>Learner</th>
                        <th>Role</th>
                        <th style="min-width:165px">Progress</th>
                        <th>Sessions</th>
                        <th>Status</th>
                        <th>Certificate</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($learners as $en)
                        @php
                            $done = (int) ($doneCounts[$en->id] ?? 0);
                            $isDone = $en->status === 'completed';

                            $statusClass = match($en->status) {
                                'completed' => 'completed',
                                'in_progress' => 'in-progress',
                                'not_started' => 'not-started',
                                default => '',
                            };
                        @endphp

                        <tr>
                            <td>
                                <div class="mg-learner-name">
                                    {{ $en->user->name ?? 'User #'.$en->student_id }}
                                </div>
                                <div class="mg-learner-email">
                                    {{ $en->user->email ?? '' }}
                                </div>
                            </td>

                            <td>
                                <span class="mg-role">
                                    {{ ucfirst($en->user->role ?? '-') }}
                                </span>
                            </td>

                            <td class="mg-progress-cell">
                                <div class="mg-progress-line">
                                    <div class="mg-bar {{ $isDone ? 'done' : '' }}">
                                        <div style="width:{{ min(100, max(0, (int) $en->progress)) }}%"></div>
                                    </div>
                                    <span class="mg-progress-value">
                                        {{ (int) $en->progress }}%
                                    </span>
                                </div>
                            </td>

                            <td>
                                <strong>{{ $done }}</strong>
                                <span class="text-muted">/ {{ $totalSessions }}</span>
                            </td>

                            <td>
                                <span class="mg-status {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $en->status)) }}
                                </span>
                            </td>

                            <td>
                                @if ($en->certificate)
                                    <span class="mg-certificate-issued">
                                        <i class="bi bi-patch-check-fill"></i>
                                        Issued
                                    </span>

                                @elseif ($isDone && $training->certificate_enabled)
                                    <form action="{{ route('mentor.trainings.learners.verify', [$training, $en]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Verify this learner and issue the certificate?');">
                                        @csrf
                                        <button type="submit" class="mg-verify-btn">
                                            <i class="bi bi-award me-1"></i>
                                            Verify &amp; Issue
                                        </button>
                                    </form>

                                @else
                                    <span class="text-muted small">Not available</span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="mg-empty">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                <strong>No learners enrolled yet</strong>
                                <div class="small mt-1">
                                    Learners will appear here once they enroll in this training.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $learners->links() }}

    </div>

    {{-- SESSION COMPLETION --}}
    <div class="mg-card">

        <div class="mg-card-header">
            <div>
                <h2 class="mg-section-title">Session Completion</h2>
                <p class="mg-section-subtitle">
                    Track how many enrolled learners have completed each session.
                </p>
            </div>
        </div>

        @forelse ($training->modules as $mi => $module)

            <div class="mg-module">

                <div class="mg-module-title">
                    <i class="bi bi-collection me-2" style="color:#3376F2"></i>
                    Module {{ $mi + 1 }}: {{ $module->title }}
                    <span class="text-muted fw-normal ms-1">
                        ({{ $module->sessions->count() }} sessions)
                    </span>
                </div>

                @forelse ($module->sessions as $si => $session)

                    @php
                        $c = (int) ($sessionCompletion[$session->id] ?? 0);
                        $pct = $performance['learners']
                            ? min(100, round($c / $performance['learners'] * 100))
                            : 0;
                    @endphp

                    <div class="mg-session">

                        <div class="mg-session-name">
                            {{ $si + 1 }}. {{ $session->title }}

                            @if ($session->is_preview)
                                <span class="mg-preview">PREVIEW</span>
                            @endif
                        </div>

                        <div class="mg-session-progress">
                            <div class="mg-bar">
                                <div style="width:{{ $pct }}%"></div>
                            </div>
                            <span class="mg-progress-value">{{ $pct }}%</span>
                        </div>

                        <div class="mg-session-count">
                            <strong>{{ $c }}</strong> learners
                        </div>

                    </div>

                @empty
                    <div class="text-muted small p-3">
                        No sessions added to this module.
                    </div>
                @endforelse

            </div>

        @empty
            <div class="mg-empty">
                <i class="bi bi-journal-text fs-3 d-block mb-2"></i>
                No modules or sessions added yet.
            </div>
        @endforelse

    </div>

    {{-- RESOURCES --}}
    <div class="mg-card">

        <div class="mg-card-header">
            <div>
                <h2 class="mg-section-title">Training Resources</h2>
                <p class="mg-section-subtitle">
                    Add and manage supporting files, documents and external learning links.
                </p>
            </div>
        </div>

        {{-- EXISTING RESOURCES --}}
        @if ($training->resources->isNotEmpty())

            <div class="mg-resource-list">

                @foreach ($training->resources as $r)

                    <div class="mg-resource">

                        <div class="mg-resource-info">

                            <div class="mg-resource-icon">
                                @if ($r->type === 'pdf')
                                    <i class="bi bi-file-earmark-pdf"></i>
                                @elseif ($r->type === 'link')
                                    <i class="bi bi-link-45deg"></i>
                                @elseif ($r->type === 'source_code')
                                    <i class="bi bi-code-slash"></i>
                                @else
                                    <i class="bi bi-file-earmark-text"></i>
                                @endif
                            </div>

                            <div>
                                <div class="mg-resource-name">{{ $r->title }}</div>

                                <div class="mg-resource-meta">
                                    <span class="mg-tag">
                                        {{ ucfirst(str_replace('_', ' ', $r->type)) }}
                                    </span>

                                    <span class="mg-tag">
                                        {{ ($r->visibility ?? 'enrolled') === 'all' ? 'Everyone' : 'Enrolled only' }}
                                    </span>
                                </div>
                            </div>

                        </div>

                        <form action="{{ route('mentor.trainings.resources.destroy', [$training, $r->id]) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to remove this resource?');">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="mg-remove-btn">
                                <i class="bi bi-trash3 me-1"></i>
                                Remove
                            </button>
                        </form>

                    </div>

                @endforeach

            </div>

        @else

            <div class="mg-empty mb-3">
                <i class="bi bi-folder2-open fs-3 d-block mb-2"></i>
                <strong>No resources added yet</strong>
                <div class="small mt-1">
                    Upload useful documents or share external learning links.
                </div>
            </div>

        @endif

        {{-- ADD RESOURCE FORM --}}
        <div class="mg-add-box">

            <h3 class="mg-add-title">
                <i class="bi bi-plus-circle me-2" style="color:#3376F2"></i>
                Add New Resource
            </h3>

            <form action="{{ route('mentor.trainings.resources.store', $training) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="row g-3">

                @csrf

                <div class="col-md-4">
                    <label class="mg-field-label">Resource Title</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Enter resource title"
                           value="{{ old('title') }}"
                           required>
                </div>

                <div class="col-md-2">
                    <label class="mg-field-label">Resource Type</label>
                    <select name="type" class="form-select" id="res-type">
                        <option value="pdf">PDF</option>
                        <option value="document">Document</option>
                        <option value="source_code">Source Code</option>
                        <option value="link">External Link</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="mg-field-label">Visibility</label>
                    <select name="visibility" class="form-select">
                        <option value="enrolled">Enrolled Learners Only</option>
                        <option value="all">Everyone</option>
                    </select>
                </div>

                <div class="col-md-3" id="res-file-box">
                    <label class="mg-field-label">Upload File</label>
                    <input type="file"
                           name="file"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.zip">
                </div>

                <div class="col-md-3" id="res-url-box" style="display:none">
                    <label class="mg-field-label">External URL</label>
                    <input type="url"
                           name="external_url"
                           class="form-control"
                           placeholder="https://example.com">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn mg-add-btn px-4">
                        <i class="bi bi-plus-lg me-1"></i>
                        Add Resource
                    </button>
                </div>

            </form>

        </div>

    </div>

    {{-- FUTURE FEATURES NOTE --}}
    <div class="mg-note">
        <div class="mg-note-icon">
            <i class="bi bi-info-circle"></i>
        </div>

        <div>
            <strong>Additional learning features</strong>
            <p>
                Assessments (quizzes and assignments) and live attendance tracking
                can be added to expand the training experience. Certificate eligibility
                settings are already available in the training configuration.
            </p>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const typeSelect = document.getElementById('res-type');
    const fileBox = document.getElementById('res-file-box');
    const urlBox = document.getElementById('res-url-box');

    if (!typeSelect || !fileBox || !urlBox) return;

    function updateResourceFields() {
        const isLink = typeSelect.value === 'link';

        fileBox.style.display = isLink ? 'none' : '';
        urlBox.style.display = isLink ? '' : 'none';

        const fileInput = fileBox.querySelector('input');
        const urlInput = urlBox.querySelector('input');

        fileInput.required = !isLink;
        urlInput.required = isLink;
    }

    typeSelect.addEventListener('change', updateResourceFields);

    updateResourceFields();
});
</script>

@endsection