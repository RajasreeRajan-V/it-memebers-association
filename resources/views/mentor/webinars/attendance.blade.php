@extends('layouts.app')

@section('title', 'Attendance — ' . $webinar->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mentor-theme.css') }}">
    <style>
        .mx {
            --mx-primary:#2f6fed; --mx-primary-dark:#1f5bd6; --mx-primary-soft:#eff4ff; --mx-primary-ring:rgba(47,111,237,.18);
            --mx-text:#111827; --mx-text-2:#374151; --mx-muted:#6b7280;
            --mx-border:#e5e7eb; --mx-border-soft:#f3f4f6;
            --mx-surface:#fff; --mx-subtle:#f9fafb;
            --mx-radius:14px; --mx-radius-sm:10px;
            --mx-shadow:0 1px 2px rgba(17,24,39,.05);
            color:var(--mx-text); width:100%; max-width:1080px; margin:0 auto; padding:28px 24px 64px;
        }
        .mx *, .mx *::before, .mx *::after { box-sizing:border-box; min-width:0; }
        .mx a { text-decoration:none; }

        /* ---------- Buttons ---------- */
        .mx-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:40px; padding:0 16px;
                  border-radius:var(--mx-radius-sm); font-size:.85rem; font-weight:600; line-height:1; white-space:nowrap;
                  border:1px solid var(--mx-border); background:var(--mx-surface); color:var(--mx-text-2); cursor:pointer;
                  box-shadow:var(--mx-shadow); transition:background .15s, border-color .15s, color .15s; }
        .mx-btn i { font-size:.8rem; }
        .mx-btn:hover { background:var(--mx-subtle); border-color:#d1d5db; color:var(--mx-text); }
        .mx-btn:focus-visible { outline:2px solid var(--mx-primary); outline-offset:2px; }
        .mx-btn:disabled { opacity:.55; cursor:not-allowed; }
        .mx-btn--primary { background:var(--mx-primary); border-color:var(--mx-primary); color:#fff; }
        .mx-btn--primary:hover { background:var(--mx-primary-dark); border-color:var(--mx-primary-dark); color:#fff; }
        .mx-btn--primary:disabled { background:#a9c3f7; border-color:#a9c3f7; color:#fff; opacity:1; }
        .mx-btn--lg { height:44px; padding:0 22px; font-size:.9rem; }

        /* ---------- Top bar ---------- */
        .mx-topbar { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:20px; }

        /* ---------- Alerts ---------- */
        .mx-alert { display:flex; gap:12px; align-items:flex-start; padding:14px 18px; border-radius:12px; font-size:.88rem;
                    font-weight:500; line-height:1.5; margin:0 0 20px; border:1px solid; }
        .mx-alert i { margin-top:3px; }
        .mx-alert strong { font-weight:700; }
        .mx-alert--success { background:#ecfdf5; border-color:#a7f3d0; color:#047857; }
        .mx-alert--error   { background:#fef2f2; border-color:#fecaca; color:#b91c1c; }
        .mx-alert--warn    { background:#fffbeb; border-color:#fde68a; color:#b45309; }
        .mx-alert--info    { background:#eff4ff; border-color:#c7dafc; color:#1f5bd6; }

        /* ---------- Hero ---------- */
        .mx-hero { padding:28px 32px; margin-bottom:20px; background:var(--mx-surface); border:1px solid var(--mx-border);
                   border-radius:var(--mx-radius); box-shadow:var(--mx-shadow); position:relative; overflow:hidden; }
        .mx-hero::before { content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:var(--mx-primary); }
        .mx-eyebrow { display:inline-flex; align-items:center; gap:8px; color:var(--mx-primary); font-size:.74rem; font-weight:700;
                      letter-spacing:.06em; text-transform:uppercase; margin-bottom:8px; }
        .mx-title { font-size:1.6rem; font-weight:800; letter-spacing:-.02em; line-height:1.25; margin:0; overflow-wrap:anywhere; }
        .mx-chips { display:flex; gap:10px; flex-wrap:wrap; margin-top:14px; }
        .mx-chip { display:inline-flex; align-items:center; gap:8px; padding:6px 14px; border-radius:99px; background:var(--mx-subtle);
                   border:1px solid var(--mx-border); color:var(--mx-text-2); font-size:.82rem; font-weight:500; }
        .mx-chip i { color:var(--mx-primary); }

        /* ---------- Stats strip ---------- */
        .mx-stats { display:grid; grid-template-columns:repeat(4,1fr); margin-bottom:20px; background:var(--mx-surface);
                    border:1px solid var(--mx-border); border-radius:var(--mx-radius); box-shadow:var(--mx-shadow); overflow:hidden; }
        .mx-stat { display:flex; align-items:center; gap:16px; padding:20px 24px; border-right:1px solid var(--mx-border); }
        .mx-stat:last-child { border-right:0; }
        .mx-stat-icon { width:44px; height:44px; flex-shrink:0; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.05rem; }
        .mx-stat-icon--blue  { background:#eff4ff; color:#2f6fed; }
        .mx-stat-icon--green { background:#ecfdf5; color:#059669; }
        .mx-stat-icon--red   { background:#fef2f2; color:#dc2626; }
        .mx-stat-icon--gray  { background:#f3f4f6; color:#6b7280; }
        .mx-stat-value { display:block; font-size:1.55rem; font-weight:800; line-height:1.1; letter-spacing:-.02em; }
        .mx-stat-label { display:block; margin-top:4px; color:var(--mx-muted); font-size:.8rem; font-weight:500; }

        /* ---------- Cards ---------- */
        .mx-card { background:var(--mx-surface); border:1px solid var(--mx-border); border-radius:var(--mx-radius);
                   box-shadow:var(--mx-shadow); margin-bottom:20px; overflow:hidden; }
        .mx-card-head { padding:22px 28px 18px; }
        .mx-card-head h3 { margin:0; font-size:1.05rem; font-weight:700; }
        .mx-card-head p { margin:6px 0 0; font-size:.86rem; color:var(--mx-muted); line-height:1.55; max-width:70ch; }
        .mx-card-body { padding:0 28px 28px; }
        .mx-card-body--flush { padding:0; }

        .mx-toolbar { display:flex; align-items:center; gap:10px; flex-wrap:wrap; padding:14px 28px;
                      background:var(--mx-subtle); border-top:1px solid var(--mx-border); border-bottom:1px solid var(--mx-border); }
        .mx-toolbar-note { margin-left:auto; color:var(--mx-muted); font-size:.8rem; }

        .mx-card-foot { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; padding:18px 28px;
                        border-top:1px solid var(--mx-border); background:var(--mx-subtle); }
        .mx-card-foot span { color:var(--mx-muted); font-size:.82rem; }

        /* ---------- Attendance table ---------- */
        .mx-scroll { width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
        .mx-table { width:100%; min-width:760px; border-collapse:collapse; font-size:.9rem; }
        .mx-table th { text-align:left; padding:14px 28px; font-size:.72rem; font-weight:700; color:var(--mx-muted);
                       text-transform:uppercase; letter-spacing:.06em; border-bottom:1px solid var(--mx-border); white-space:nowrap; }
        .mx-table td { padding:18px 28px; border-bottom:1px solid var(--mx-border-soft); vertical-align:top; }
        .mx-table tbody tr:last-child td { border-bottom:0; }
        .mx-table tbody tr:hover td { background:#fafbff; }
        .mx-col-student { width:32%; }
        .mx-col-status  { width:200px; }

        .mx-person { display:flex; align-items:center; gap:14px; padding-top:4px; }
        .mx-avatar { width:42px; height:42px; border-radius:50%; background:var(--mx-primary-soft); color:var(--mx-primary);
                     display:inline-flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem; flex-shrink:0; }
        .mx-name { font-weight:600; line-height:1.3; overflow-wrap:anywhere; }
        .mx-email { color:var(--mx-muted); font-size:.82rem; margin-top:3px; overflow-wrap:anywhere; }

        .mx-field { width:100%; padding:0 14px; height:42px; font-size:.88rem; color:var(--mx-text); background:#fff;
                    border:1px solid var(--mx-border); border-radius:var(--mx-radius-sm); font-family:inherit; outline:none;
                    transition:border-color .15s, box-shadow .15s, background .15s; }
        .mx-field::placeholder { color:#9ca3af; }
        .mx-field:focus { border-color:var(--mx-primary); box-shadow:0 0 0 4px var(--mx-primary-ring); }
        .mx-field:disabled { background:#f3f4f6; cursor:not-allowed; }
        textarea.mx-field { height:auto; min-height:64px; padding:11px 14px; resize:vertical; line-height:1.5; }
        select.mx-field { appearance:none; -webkit-appearance:none; padding-right:36px; cursor:pointer;
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat:no-repeat; background-position:right 14px center; }
        input[type="file"].mx-field { padding:8px 12px; height:auto; min-height:42px; line-height:1.6; }

        .mx-select[data-status="attended"] { background-color:#ecfdf5; border-color:#a7f3d0; color:#047857; font-weight:600; }
        .mx-select[data-status="absent"]   { background-color:#fef2f2; border-color:#fecaca; color:#b91c1c; font-weight:600; }
        .mx-select[data-status="joined"]   { background-color:#eff4ff; border-color:#c7dafc; color:#2f6fed; font-weight:600; }

        .mx-empty { padding:64px 20px; text-align:center; color:var(--mx-muted); font-size:.9rem; }
        .mx-empty i { font-size:2.2rem; color:#d1d5db; display:block; margin-bottom:14px; }
        .mx-empty strong { display:block; color:var(--mx-text); margin-bottom:6px; font-size:1rem; }

        /* ---------- Resources ---------- */
        .mx-res-list { list-style:none; margin:0 0 24px; padding:0; border:1px solid var(--mx-border); border-radius:12px; overflow:hidden; }
        .mx-res-list li { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:14px 18px;
                          border-bottom:1px solid var(--mx-border-soft); background:#fff; }
        .mx-res-list li:last-child { border-bottom:0; }
        .mx-res-info { display:flex; align-items:center; gap:14px; flex:1 1 auto; }
        .mx-res-icon { width:40px; height:40px; flex-shrink:0; border-radius:10px; background:var(--mx-primary-soft); color:var(--mx-primary);
                       display:flex; align-items:center; justify-content:center; }
        .mx-res-text { flex:1 1 auto; }
        .mx-res-title { font-weight:600; font-size:.9rem; overflow-wrap:anywhere; line-height:1.35; }
        .mx-type { display:inline-block; margin-top:4px; padding:2px 10px; border-radius:99px; background:#f3f4f6; color:#4b5563;
                   font-size:.72rem; font-weight:600; }
        .mx-res-actions { display:flex; align-items:center; gap:8px; flex-shrink:0; }
        .mx-link { display:inline-flex; align-items:center; gap:6px; height:34px; padding:0 12px; border-radius:var(--mx-radius-sm);
                   background:var(--mx-primary-soft); color:var(--mx-primary); font-size:.8rem; font-weight:600; transition:background .15s; }
        .mx-link:hover { background:#dce8ff; color:var(--mx-primary-dark); }
        .mx-remove { display:inline-flex; align-items:center; gap:6px; height:34px; padding:0 12px; border:1px solid #fecaca;
                     background:#fff; border-radius:var(--mx-radius-sm); font-size:.8rem; font-weight:600; color:#b91c1c; cursor:pointer;
                     transition:background .15s; }
        .mx-remove:hover { background:#fef2f2; }

        .mx-add { padding:22px; background:var(--mx-subtle); border:1px solid var(--mx-border); border-radius:12px; }
        .mx-form-subtitle { display:flex; align-items:center; gap:10px; font-size:.95rem; font-weight:700; margin:0 0 16px; }
        .mx-form-subtitle i { color:var(--mx-primary); }
        .mx-form-grid { display:grid; gap:14px; margin-bottom:14px; }
        .mx-form-grid--a { grid-template-columns:200px 1fr; }
        .mx-form-grid--b { grid-template-columns:1fr 1fr; }
        .mx-form-label { display:block; margin:0 0 6px; color:var(--mx-muted); font-size:.76rem; font-weight:600; }

        /* ---------- Responsive ---------- */
        html { -webkit-text-size-adjust:100%; text-size-adjust:100%; }

        @media (max-width: 991px) {
            .mx { padding:22px 16px 48px; }
            .mx-stats { grid-template-columns:repeat(2,1fr); }
            .mx-stat:nth-child(2) { border-right:0; }
            .mx-stat:nth-child(-n+2) { border-bottom:1px solid var(--mx-border); }
            .mx-card-head { padding:20px 20px 16px; }
            .mx-card-body { padding:0 20px 22px; }
            .mx-toolbar, .mx-card-foot { padding-left:20px; padding-right:20px; }
            .mx-table th, .mx-table td { padding-left:20px; padding-right:20px; }
        }

        @media (max-width: 700px) {
            .mx-hero { padding:22px 20px 22px 24px; }
            .mx-title { font-size:1.35rem; }
            .mx-topbar .mx-btn { flex:1 1 auto; height:44px; }
            .mx-toolbar .mx-btn { flex:1 1 calc(50% - 5px); height:44px; }
            .mx-toolbar-note { display:none; }
            .mx-card-foot { flex-direction:column-reverse; align-items:stretch; }
            .mx-card-foot .mx-btn { width:100%; }
            .mx-form-grid--a, .mx-form-grid--b { grid-template-columns:1fr; }
            .mx-add { padding:16px; }
            .mx-res-list li { flex-wrap:wrap; align-items:flex-start; }
            .mx-res-actions { width:100%; }
            .mx-res-actions > * { flex:1; }
            .mx-res-actions form { display:flex; }
            .mx-res-actions .mx-link, .mx-res-actions .mx-remove { width:100%; justify-content:center; height:40px; }
            .mx .mx-btn--primary.mx-add-btn { width:100%; height:44px; }
        }

        @media (max-width: 640px) {
            .mx-scroll { overflow:visible; }
            .mx-table, .mx-table tbody, .mx-table tr, .mx-table td { display:block; width:100%; }
            .mx-table { min-width:0; }
            .mx-table thead { display:none; }
            .mx-table tbody { padding:14px; background:var(--mx-subtle); }
            .mx-table tbody tr { margin-bottom:12px; padding:16px; border:1px solid var(--mx-border); border-radius:12px;
                                 background:#fff; box-shadow:var(--mx-shadow); }
            .mx-table tbody tr:last-child { margin-bottom:0; }
            .mx-table tbody tr:hover td { background:transparent; }
            .mx-table td { padding:0; border-bottom:0; }
            .mx-table td + td { margin-top:14px; }
            .mx-table td[data-label]::before { content:attr(data-label); display:block; margin-bottom:6px; color:var(--mx-muted);
                                               font-size:.74rem; font-weight:600; }
            .mx-person { padding-top:0; }
        }

        @media (max-width: 575px) {
            .mx { padding:14px 10px 40px; }
            .mx-stats { grid-template-columns:1fr; }
            .mx-stat { border-right:0 !important; border-bottom:1px solid var(--mx-border); padding:16px 20px; }
            .mx-stat:last-child { border-bottom:0; }
            .mx-toolbar .mx-btn { flex:1 1 100%; }

            /* iPhone Safari: prevent zoom on focus */
            .mx input, .mx select, .mx textarea, .mx button { font-size:16px !important; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mx * { scroll-behavior:auto !important; transition:none !important; }
        }
    </style>
@endpush

@section('content')

@php
    $totalCount    = $registrations->count();
    $attendedCount = $registrations->where('attendance_status', 'attended')->count();
    $absentCount   = $registrations->where('attendance_status', 'absent')->count();
    $pendingCount  = $totalCount - $attendedCount - $absentCount;

    $startsAt = $webinar->starts_at;
    $endsAt   = $webinar->ends_at;

    $resIcons = [
        'recording' => 'fa-video',
        'pdf'       => 'fa-file-pdf',
        'ppt'       => 'fa-file-powerpoint',
        'code'      => 'fa-code',
        'other'     => 'fa-file',
    ];
@endphp

<div class="mx">

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mx-alert mx-alert--success">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="mx-alert mx-alert--error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mx-alert mx-alert--error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Top bar --}}
    <div class="mx-topbar">
        <a href="{{ url('mentor/mentor/webinars') }}" class="mx-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to webinars
        </a>

        @if($canMark)
            <a href="{{ route('mentor.webinars.feedback', $webinar) }}" class="mx-btn">
                <i class="fa-solid fa-star"></i> View student feedback
            </a>
        @endif
    </div>

    {{-- Hero --}}
    <div class="mx-hero">
        <span class="mx-eyebrow"><i class="fa-solid fa-clipboard-check"></i> Attendance</span>
        <h1 class="mx-title">{{ $webinar->title }}</h1>

        <div class="mx-chips">
            <span class="mx-chip">
                <i class="fa-regular fa-calendar"></i>
                {{ $webinar->scheduled_date->format('d M Y') }}
            </span>

            @if($startsAt && $endsAt)
                <span class="mx-chip">
                    <i class="fa-regular fa-clock"></i>
                    {{ $startsAt->format('h:i A') }} – {{ $endsAt->format('h:i A') }}
                </span>
            @endif
        </div>
    </div>

    {{-- ===== Attendance ===== --}}
    <section class="mx-card">

        <div class="mx-card-head">
            <h3>Mark attendance</h3>
            <p>
                Students marked <strong>Attended</strong> will see this session under
                <strong>Completed</strong>, can download their certificate and can leave feedback.
            </p>
        </div>

        <div class="mx-card-body">

            {{-- Locked until the end time --}}
            @unless($canMark)
                <div class="mx-alert mx-alert--warn" id="wbLockedNotice" style="margin-bottom:0;">
                    <i class="fa-solid fa-lock"></i>

                    <span>
                        This session is on
                        <strong>{{ $webinar->scheduled_date->format('d M Y') }}</strong>
                        @if($endsAt)
                            and ends at <strong>{{ $endsAt->format('h:i A') }}</strong>.
                        @else
                            .
                        @endif
                        You can mark attendance <strong>only after the session ends</strong>.
                        <span id="wbCountdown"></span>
                    </span>
                </div>
            @else
                <div class="mx-alert mx-alert--info" style="margin-bottom:0;">
                    <i class="fa-solid fa-circle-info"></i>

                    <span>
                        This session ended
                        @if($endsAt)
                            on {{ $endsAt->format('d M Y') }} at <strong>{{ $endsAt->format('h:i A') }}</strong>.
                        @else
                            .
                        @endif
                        You can mark attendance now.
                    </span>
                </div>
            @endunless

        </div>

        @if($registrations->isEmpty())

            <div class="mx-empty" style="border-top:1px solid var(--mx-border); margin-top:22px;">
                <i class="fa-regular fa-user"></i>
                <strong>No approved registrations yet</strong>
                Approved students will appear here once they register.
            </div>

        @else

            {{-- Stats strip --}}
            <div class="mx-stats" style="margin:22px 28px 22px; box-shadow:none;">
                <div class="mx-stat">
                    <span class="mx-stat-icon mx-stat-icon--blue"><i class="fa-solid fa-user-group"></i></span>
                    <div>
                        <span class="mx-stat-value">{{ $totalCount }}</span>
                        <span class="mx-stat-label">Approved students</span>
                    </div>
                </div>

                <div class="mx-stat">
                    <span class="mx-stat-icon mx-stat-icon--green"><i class="fa-solid fa-circle-check"></i></span>
                    <div>
                        <span class="mx-stat-value" style="color:#047857;">{{ $attendedCount }}</span>
                        <span class="mx-stat-label">Attended</span>
                    </div>
                </div>

                <div class="mx-stat">
                    <span class="mx-stat-icon mx-stat-icon--red"><i class="fa-solid fa-circle-xmark"></i></span>
                    <div>
                        <span class="mx-stat-value" style="color:#b91c1c;">{{ $absentCount }}</span>
                        <span class="mx-stat-label">Absent</span>
                    </div>
                </div>

                <div class="mx-stat">
                    <span class="mx-stat-icon mx-stat-icon--gray"><i class="fa-solid fa-hourglass-half"></i></span>
                    <div>
                        <span class="mx-stat-value">{{ $pendingCount }}</span>
                        <span class="mx-stat-label">Not marked</span>
                    </div>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('mentor.webinars.attendance.update', $webinar) }}"
            >
                @csrf
                @method('PUT')

                <div class="mx-toolbar">
                    <button
                        type="button"
                        class="mx-btn"
                        onclick="wbSetAll('attended')"
                        {{ $canMark ? '' : 'disabled' }}
                    >
                        <i class="fa-solid fa-check"></i> Mark all attended
                    </button>

                    <button
                        type="button"
                        class="mx-btn"
                        onclick="wbSetAll('absent')"
                        {{ $canMark ? '' : 'disabled' }}
                    >
                        <i class="fa-solid fa-xmark"></i> Mark all absent
                    </button>

                    <span class="mx-toolbar-note">Remember to save after making changes.</span>
                </div>

                <div class="mx-scroll">
                    <table class="mx-table">
                        <thead>
                            <tr>
                                <th class="mx-col-student">Student</th>
                                <th class="mx-col-status">Status</th>
                                <th>Feedback for student</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($registrations as $reg)

                                @php
                                    $name = $reg->student->name ?? null;
                                    $current = $reg->attendance_status ?? 'registered';
                                @endphp

                                <tr>
                                    <td data-label="Student">
                                        <div class="mx-person">
                                            <span class="mx-avatar">
                                                {{ $name ? mb_strtoupper(mb_substr($name, 0, 1)) : '?' }}
                                            </span>

                                            <div>
                                                <div class="mx-name">{{ $name ?? '—' }}</div>
                                                <div class="mx-email">{{ $reg->student->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td data-label="Status">
                                        <select
                                            class="mx-field mx-select wb-att-status"
                                            data-status="{{ $current }}"
                                            name="attendance[{{ $reg->id }}][status]"
                                            aria-label="Attendance status for {{ $name ?? 'student' }}"
                                            {{ $canMark ? '' : 'disabled' }}
                                        >
                                            @foreach([
                                                'registered' => 'Registered',
                                                'joined'     => 'Joined',
                                                'attended'   => 'Attended',
                                                'absent'     => 'Absent'
                                            ] as $val => $label)
                                                <option value="{{ $val }}" {{ $current === $val ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    <td data-label="Feedback">
                                        <textarea
                                            class="mx-field"
                                            name="attendance[{{ $reg->id }}][mentor_feedback]"
                                            rows="2"
                                            maxlength="1000"
                                            placeholder="Optional — the student will see this"
                                            aria-label="Feedback for {{ $name ?? 'this student' }}"
                                            {{ $canMark ? '' : 'disabled' }}
                                        >{{ old('attendance.' . $reg->id . '.mentor_feedback', $reg->mentor_feedback) }}</textarea>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mx-card-foot">
                    <span>{{ $totalCount }} {{ \Illuminate\Support\Str::plural('student', $totalCount) }} in this session</span>

                    <button
                        type="submit"
                        class="mx-btn mx-btn--primary mx-btn--lg"
                        {{ $canMark ? '' : 'disabled' }}
                    >
                        <i class="fa-solid fa-floppy-disk"></i> Save attendance
                    </button>
                </div>

            </form>

        @endif

    </section>

    {{-- ===== Resources ===== --}}
    @if($webinar->recording_enabled)
        <section class="mx-card">

            <div class="mx-card-head">
                <h3>Recording and resources</h3>
                <p>Share the session recording, slides or source code with attendees.</p>
            </div>

            <div class="mx-card-body">

                @if($resources->isNotEmpty())
                    <ul class="mx-res-list">
                        @foreach($resources as $res)
                            <li>
                                <div class="mx-res-info">
                                    <span class="mx-res-icon">
                                        <i class="fa-solid {{ $resIcons[$res->type] ?? 'fa-file' }}"></i>
                                    </span>

                                    <div class="mx-res-text">
                                        <div class="mx-res-title">{{ $res->title }}</div>
                                        <span class="mx-type">{{ ucfirst($res->type) }}</span>
                                    </div>
                                </div>

                                <div class="mx-res-actions">
                                    <a
                                        href="{{ $res->link }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="mx-link"
                                    >
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Open
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('mentor.webinar-resources.destroy', $res) }}"
                                        onsubmit="return confirm('Remove this resource?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="mx-remove">
                                            <i class="fa-regular fa-trash-can"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mx-add">
                    <p class="mx-form-subtitle"><i class="fa-solid fa-circle-plus"></i> Add a resource</p>

                    <form
                        method="POST"
                        action="{{ route('mentor.webinars.resources.store', $webinar) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div class="mx-form-grid mx-form-grid--a">
                            <div>
                                <label class="mx-form-label" for="mxResType">Type</label>
                                <select id="mxResType" name="type" class="mx-field">
                                    <option value="recording">Recording (link)</option>
                                    <option value="pdf">PDF</option>
                                    <option value="ppt">Presentation</option>
                                    <option value="code">Source code</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="mx-form-label" for="mxResTitle">Title</label>
                                <input
                                    type="text"
                                    id="mxResTitle"
                                    name="title"
                                    class="mx-field"
                                    placeholder="Title (e.g. Session recording)"
                                >
                            </div>
                        </div>

                        <div class="mx-form-grid mx-form-grid--b">
                            <div>
                                <label class="mx-form-label" for="mxResUrl">External link</label>
                                <input
                                    type="url"
                                    id="mxResUrl"
                                    name="url"
                                    class="mx-field"
                                    placeholder="External link (for recordings)"
                                >
                            </div>

                            <div>
                                <label class="mx-form-label" for="mxResFile">Or upload a file</label>
                                <input
                                    type="file"
                                    id="mxResFile"
                                    name="file"
                                    class="mx-field"
                                >
                            </div>
                        </div>

                        <button type="submit" class="mx-btn mx-btn--primary mx-add-btn">
                            <i class="fa-solid fa-plus"></i> Add resource
                        </button>
                    </form>
                </div>

            </div>

        </section>
    @endif

</div>

<script>
    function wbSetAll(value) {
        document.querySelectorAll('.wb-att-status').forEach(function (select) {
            if (select.disabled) {
                return;
            }

            select.value = value;
            select.dataset.status = value;
        });
    }

    document.querySelectorAll('.wb-att-status').forEach(function (select) {
        select.addEventListener('change', function () {
            select.dataset.status = select.value;
        });
    });
</script>

@unless($canMark)
    @if($endsAt)
        {{-- Counts down to the end time and reloads the page so attendance unlocks by itself --}}
        <script>
            (function () {
                var offset = {{ now()->timestamp * 1000 }} - Date.now();
                var endMs  = Date.parse('{{ $endsAt->toIso8601String() }}');
                var label  = document.getElementById('wbCountdown');

                function pad(n) { return n < 10 ? '0' + n : n; }

                function tick() {
                    var left = endMs - (Date.now() + offset);

                    if (left <= 0) {
                        location.reload();
                        return;
                    }

                    if (label) {
                        var s = Math.floor(left / 1000);
                        var h = Math.floor(s / 3600);
                        var m = Math.floor((s % 3600) / 60);
                        var sec = s % 60;
                        label.textContent = 'Opens in ' + (h ? h + 'h ' : '') + pad(m) + 'm ' + pad(sec) + 's.';
                    }
                }

                tick();
                setInterval(tick, 1000);
            })();
        </script>
    @endif
@endunless

@endsection