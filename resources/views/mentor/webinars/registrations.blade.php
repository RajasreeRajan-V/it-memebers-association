@extends('layouts.app')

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
            --mx-shadow-lg:0 20px 50px rgba(17,24,39,.22);
            color:var(--mx-text); width:100%; max-width:1180px; margin:0 auto; padding:28px 24px 64px;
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
        .mx-btn--primary { background:var(--mx-primary); border-color:var(--mx-primary); color:#fff; }
        .mx-btn--primary:hover { background:var(--mx-primary-dark); border-color:var(--mx-primary-dark); color:#fff; }
        .mx-btn--sm { height:34px; padding:0 12px; font-size:.8rem; box-shadow:none; }

        /* ---------- Top bar ---------- */
        .mx-topbar { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:20px; }

        /* ---------- Hero ---------- */
        .mx-hero { display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap;
                   padding:28px 32px; margin-bottom:20px; background:var(--mx-surface); border:1px solid var(--mx-border);
                   border-radius:var(--mx-radius); box-shadow:var(--mx-shadow); position:relative; overflow:hidden; }
        .mx-hero::before { content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:var(--mx-primary); }
        .mx-hero-text { flex:1 1 360px; }
        .mx-eyebrow { display:inline-flex; align-items:center; gap:8px; color:var(--mx-primary); font-size:.74rem; font-weight:700;
                      letter-spacing:.06em; text-transform:uppercase; margin-bottom:8px; }
        .mx-title { font-size:1.6rem; font-weight:800; letter-spacing:-.02em; line-height:1.25; margin:0; overflow-wrap:anywhere; }
        .mx-sub { color:var(--mx-muted); font-size:.92rem; margin:6px 0 0; }
        .mx-hero-actions { display:flex; gap:10px; flex-wrap:wrap; }

        /* ---------- Stats strip ---------- */
        .mx-stats { display:grid; grid-template-columns:repeat(4,1fr); margin-bottom:20px; background:var(--mx-surface);
                    border:1px solid var(--mx-border); border-radius:var(--mx-radius); box-shadow:var(--mx-shadow); overflow:hidden; }
        .mx-stat { display:flex; align-items:center; gap:16px; padding:22px 26px; border-right:1px solid var(--mx-border); }
        .mx-stat:last-child { border-right:0; }
        .mx-stat-icon { width:44px; height:44px; flex-shrink:0; border-radius:12px; display:flex; align-items:center;
                        justify-content:center; font-size:1.05rem; }
        .mx-stat-icon--blue   { background:#eff4ff; color:#2f6fed; }
        .mx-stat-icon--purple { background:#f5f3ff; color:#7c3aed; }
        .mx-stat-icon--green  { background:#ecfdf5; color:#059669; }
        .mx-stat-icon--amber  { background:#fffbeb; color:#d97706; }
        .mx-stat-body { flex:1; }
        .mx-stat-value { display:block; font-size:1.55rem; font-weight:800; line-height:1.1; letter-spacing:-.02em; }
        .mx-stat-label { display:block; margin-top:4px; color:var(--mx-muted); font-size:.8rem; font-weight:500; }
        .mx-meter-track { height:6px; margin-top:10px; background:#eceff3; border-radius:99px; overflow:hidden; }
        .mx-meter-fill { height:100%; background:var(--mx-primary); border-radius:99px; }
        .mx-meter-fill--full { background:#dc2626; }

        /* ---------- Main card ---------- */
        .mx-card { background:var(--mx-surface); border:1px solid var(--mx-border); border-radius:var(--mx-radius);
                   box-shadow:var(--mx-shadow); overflow:hidden; }
        .mx-card-head { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; padding:22px 28px; }
        .mx-card-title { display:flex; align-items:center; gap:12px; }
        .mx-card-title h3 { margin:0; font-size:1.05rem; font-weight:700; }
        .mx-count-badge { padding:3px 11px; border-radius:99px; background:var(--mx-primary-soft); color:var(--mx-primary);
                          font-size:.74rem; font-weight:700; }
        .mx-filter-result { color:var(--mx-muted); font-size:.8rem; }

        /* ---------- Tabs ---------- */
        .mx-tabs { display:inline-flex; gap:4px; padding:4px; background:#f3f4f6; border-radius:12px; }
        .mx-tab { height:34px; padding:0 16px; border:0; border-radius:9px; background:transparent; color:var(--mx-muted);
                  font:inherit; font-size:.82rem; font-weight:600; cursor:pointer; transition:background .15s, color .15s; }
        .mx-tab:hover { color:var(--mx-text); }
        .mx-tab.is-active { background:#fff; color:var(--mx-primary); box-shadow:0 1px 3px rgba(17,24,39,.12); }
        .mx-tab:focus-visible { outline:2px solid var(--mx-primary); outline-offset:1px; }

        /* ---------- Toolbar ---------- */
        .mx-toolbar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; padding:14px 28px;
                      background:var(--mx-subtle); border-top:1px solid var(--mx-border); border-bottom:1px solid var(--mx-border); }
        .mx-search { position:relative; flex:1 1 280px; }
        .mx-search i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#9ca3af; font-size:.85rem; pointer-events:none; }
        .mx-filter-control { width:100%; height:40px; padding:0 14px; border:1px solid var(--mx-border); border-radius:var(--mx-radius-sm);
                             background:#fff; color:var(--mx-text); font:inherit; font-size:.88rem; outline:none;
                             transition:border-color .15s, box-shadow .15s; }
        .mx-search .mx-filter-control { padding-left:40px; }
        .mx-filter-control::placeholder { color:#9ca3af; }
        .mx-filter-control:focus { border-color:var(--mx-primary); box-shadow:0 0 0 4px var(--mx-primary-ring); }
        select.mx-filter-control { appearance:none; -webkit-appearance:none; padding-right:36px; cursor:pointer;
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat:no-repeat; background-position:right 14px center; }
        .mx-select { flex:0 1 200px; }

        /* ---------- Table ---------- */
        .mx-table-wrap { width:100%; overflow-x:auto; -webkit-overflow-scrolling:touch; }
        .mx-table { width:100%; min-width:760px; border-collapse:collapse; font-size:.9rem; }
        .mx-table th { text-align:left; padding:14px 28px; font-size:.72rem; font-weight:700; color:var(--mx-muted);
                       text-transform:uppercase; letter-spacing:.06em; border-bottom:1px solid var(--mx-border); white-space:nowrap; }
        .mx-table th:last-child, .mx-table td:last-child { text-align:right; }
        .mx-table td { padding:18px 28px; border-bottom:1px solid var(--mx-border-soft); vertical-align:middle; }
        .mx-table tbody tr { transition:background .15s; }
        .mx-table tbody tr:last-child td { border-bottom:0; }
        .mx-table tbody tr:hover td { background:#fafbff; }

        .mx-person { display:flex; align-items:center; gap:14px; text-align:left; }
        .mx-avatar { width:42px; height:42px; border-radius:50%; background:var(--mx-primary-soft); color:var(--mx-primary);
                     display:inline-flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem; flex-shrink:0; }
        .mx-avatar--lg { width:64px; height:64px; font-size:1.5rem; }
        .mx-name { font-weight:600; line-height:1.3; }
        .mx-email { color:var(--mx-muted); font-size:.82rem; margin-top:3px; overflow-wrap:anywhere; }

        .mx-pill { display:inline-flex; align-items:center; gap:7px; padding:5px 12px; border-radius:99px; font-size:.77rem;
                   font-weight:600; white-space:nowrap; }
        .mx-pill::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
        .mx-pill--approved   { background:#ecfdf5; color:#047857; }
        .mx-pill--waitlist   { background:#fffbeb; color:#b45309; }
        .mx-pill--other      { background:#f3f4f6; color:#4b5563; }
        .mx-pill--attended   { background:#ecfdf5; color:#047857; }
        .mx-pill--absent     { background:#fef2f2; color:#b91c1c; }
        .mx-pill--joined     { background:#eff4ff; color:#2f6fed; }
        .mx-pill--registered { background:#f3f4f6; color:#4b5563; }

        .mx-date { display:inline-flex; align-items:center; gap:8px; color:var(--mx-text-2); font-size:.86rem; white-space:nowrap; }
        .mx-date i { color:#9ca3af; }

        .mx-empty { padding:72px 20px; text-align:center; color:var(--mx-muted); font-size:.9rem; }
        .mx-empty i { font-size:2.2rem; color:#d1d5db; display:block; margin-bottom:14px; }
        .mx-empty strong { display:block; color:var(--mx-text); margin-bottom:6px; font-size:1rem; }

        .mx-pagination { padding:16px 28px; border-top:1px solid var(--mx-border); background:var(--mx-subtle); }

        /* ---------- Modal ---------- */
        .mx-modal { --mx-primary:#2f6fed; --mx-primary-dark:#1f5bd6; --mx-primary-soft:#eff4ff; --mx-primary-ring:rgba(47,111,237,.18);
                    --mx-text:#111827; --mx-text-2:#374151; --mx-muted:#6b7280;
                    --mx-border:#e5e7eb; --mx-border-soft:#f3f4f6; --mx-surface:#fff; --mx-subtle:#f9fafb;
                    --mx-radius:14px; --mx-radius-sm:10px; --mx-shadow:0 1px 2px rgba(17,24,39,.05);
                    --mx-shadow-lg:0 20px 50px rgba(17,24,39,.22);
                    color:var(--mx-text);
                    position:fixed; inset:0; z-index:1080; display:none; align-items:center; justify-content:center; padding:20px; }
        .mx-modal *, .mx-modal *::before, .mx-modal *::after { box-sizing:border-box; min-width:0; }
        .mx-modal a { text-decoration:none; }
        .mx-modal.is-open { display:flex; }
        .mx-modal-backdrop { position:absolute; inset:0; background:rgba(17,24,39,.55); backdrop-filter:blur(2px); animation:mxFade .18s ease; }
        .mx-modal-dialog { position:relative; width:100%; max-width:460px; max-height:calc(100vh - 40px); overflow:auto;
                           background:#fff; border-radius:18px; box-shadow:var(--mx-shadow-lg); animation:mxPop .2s ease; }
        .mx-modal-close { position:absolute; top:14px; right:14px; width:36px; height:36px; border:0; border-radius:50%;
                          background:#f3f4f6; color:var(--mx-muted); cursor:pointer; display:flex; align-items:center; justify-content:center;
                          transition:background .15s, color .15s; }
        .mx-modal-close:hover { background:#e5e7eb; color:var(--mx-text); }
        .mx-modal-hero { display:flex; flex-direction:column; align-items:center; text-align:center; padding:36px 28px 22px; }
        .mx-modal-name { margin:14px 0 0; font-size:1.2rem; font-weight:800; letter-spacing:-.01em; overflow-wrap:anywhere; }
        .mx-modal-email { margin:4px 0 0; color:var(--mx-muted); font-size:.88rem; overflow-wrap:anywhere; }
        .mx-detail-list { margin:0; padding:0 28px 8px; list-style:none; }
        .mx-detail-list li { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:14px 0;
                             border-top:1px solid var(--mx-border-soft); font-size:.88rem; }
        .mx-detail-list .k { color:var(--mx-muted); font-weight:500; display:flex; align-items:center; gap:10px; }
        .mx-detail-list .k i { width:16px; text-align:center; color:#9ca3af; }
        .mx-detail-list .v { font-weight:600; text-align:right; }
        .mx-modal-foot { display:flex; gap:10px; justify-content:flex-end; padding:18px 28px 24px; }
        body.mx-modal-open { overflow:hidden; }

        @keyframes mxFade { from { opacity:0; } to { opacity:1; } }
        @keyframes mxPop { from { opacity:0; transform:translateY(10px) scale(.97); } to { opacity:1; transform:none; } }

        /* ---------- Responsive ---------- */
        html { -webkit-text-size-adjust:100%; text-size-adjust:100%; }

        @media (max-width: 1100px) {
            .mx-stats { grid-template-columns:repeat(2,1fr); }
            .mx-stat:nth-child(2) { border-right:0; }
            .mx-stat:nth-child(-n+2) { border-bottom:1px solid var(--mx-border); }
        }

        @media (max-width: 991px) {
            .mx { padding:22px 16px 48px; }
            .mx-card-head, .mx-toolbar { padding-left:20px; padding-right:20px; }
            .mx-table th, .mx-table td { padding-left:20px; padding-right:20px; }
        }

        @media (max-width: 700px) {
            .mx-hero { padding:22px 20px 22px 24px; flex-direction:column; align-items:stretch; }
            .mx-title { font-size:1.35rem; }
            .mx-hero-actions { display:grid; grid-template-columns:1fr 1fr; }
            .mx-hero-actions .mx-btn { width:100%; height:44px; }
            .mx-hero-actions .mx-btn--primary { grid-column:1 / -1; }
            .mx-tabs { width:100%; overflow-x:auto; }
            .mx-tab { flex:1 0 auto; }
            .mx-select { flex:1 1 calc(50% - 6px); }
        }

        @media (max-width: 575px) {
            .mx { padding:14px 10px 40px; }
            .mx-topbar .mx-btn { flex:1 1 auto; height:44px; }
            .mx-stats { grid-template-columns:1fr; }
            .mx-stat { border-right:0 !important; border-bottom:1px solid var(--mx-border); padding:16px 20px; }
            .mx-stat:last-child { border-bottom:0; }
            .mx-select { flex:1 1 100%; }

            /* iPhone Safari: prevent zoom on focus */
            .mx input, .mx select, .mx textarea, .mx button { font-size:16px !important; }

            .mx-table-wrap { overflow:visible; }
            .mx-table, .mx-table tbody, .mx-table tr, .mx-table td { display:block; width:100%; }
            .mx-table { min-width:0; }
            .mx-table thead { display:none; }
            .mx-table tbody { padding:14px; background:var(--mx-subtle); }
            .mx-table tbody tr { margin-bottom:12px; padding:14px 16px; border:1px solid var(--mx-border);
                                 border-radius:12px; background:#fff; box-shadow:var(--mx-shadow); }
            .mx-table tbody tr:last-child { margin-bottom:0; }
            .mx-table tbody tr:hover td { background:transparent; }
            .mx-table td, .mx-table td:last-child { display:flex; align-items:center; justify-content:space-between; gap:12px;
                           padding:12px 0; border-bottom:1px solid var(--mx-border-soft); text-align:right; white-space:normal !important; }
            .mx-table td:last-child { border-bottom:0; padding-bottom:0; }
            .mx-table td::before { content:attr(data-label); flex:0 0 auto; color:var(--mx-muted); font-size:.74rem;
                                   font-weight:600; text-align:left; }
            .mx-table td:first-child { display:block; padding-top:2px; }
            .mx-table td:first-child::before { display:none; }
            .mx-table td.mx-actions-cell::before { display:none; }
            .mx-table td.mx-actions-cell .mx-btn { width:100%; height:42px; }

            .mx-empty-row, .mx-empty-row td { display:block !important; border:0 !important; padding:0 !important; }
            .mx-empty-row td::before { display:none !important; }
            .mx-empty { padding:48px 16px; background:#fff; border-radius:12px; }
            .mx-pagination { overflow-x:auto; padding:12px; }

            .mx-modal { align-items:flex-end; padding:0; }
            .mx-modal-dialog { max-width:none; border-radius:18px 18px 0 0; }
            .mx-modal-foot .mx-btn { flex:1; height:44px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .mx *, .mx-modal * { scroll-behavior:auto !important; transition:none !important; animation:none !important; }
        }
    </style>
@endpush

@section('content')
@php
    $total = $registrations->total();
    $cap   = $webinar->capacity;
    $pct   = $cap ? min(100, round(($total / $cap) * 100)) : 0;
    $left  = $cap ? max(0, $cap - $total) : null;
@endphp

<div class="mentor-shell mx">

    {{-- Top bar --}}
    <div class="mx-topbar">
        <a href="{{ url('mentor/mentor/webinars') }}" class="mx-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to webinars
        </a>
        <a href="{{ route('mentor.webinars.registrations.export', $webinar) }}" class="mx-btn">
            <i class="fa-solid fa-download"></i> Export CSV
        </a>
    </div>

    {{-- Hero --}}
    <div class="mx-hero">
        <div class="mx-hero-text">
            <span class="mx-eyebrow"><i class="fa-solid fa-users"></i> Registrations</span>
            <h2 class="mx-title">{{ $webinar->title }}</h2>
            <p class="mx-sub">Manage students, attendance and feedback for this webinar.</p>
        </div>

        <div class="mx-hero-actions">
            <a href="{{ route('mentor.webinars.feedback', $webinar) }}" class="mx-btn">
                <i class="fa-solid fa-star"></i> Student feedback
            </a>
            <a href="{{ route('mentor.webinars.attendance', $webinar) }}" class="mx-btn mx-btn--primary">
                <i class="fa-solid fa-clipboard-check"></i> Mark attendance
            </a>
        </div>
    </div>

    {{-- Stats strip --}}
    <div class="mx-stats">
        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--blue"><i class="fa-solid fa-user-group"></i></span>
            <div class="mx-stat-body">
                <span class="mx-stat-value">{{ $total }}</span>
                <span class="mx-stat-label">{{ \Illuminate\Support\Str::plural('Student', $total) }} registered</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--purple"><i class="fa-solid fa-chair"></i></span>
            <div class="mx-stat-body">
                <span class="mx-stat-value">{{ $cap ?: '∞' }}</span>
                <span class="mx-stat-label">Total seats</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--green"><i class="fa-solid fa-circle-check"></i></span>
            <div class="mx-stat-body">
                <span class="mx-stat-value">{{ $left !== null ? $left : '—' }}</span>
                <span class="mx-stat-label">Seats remaining</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--amber"><i class="fa-solid fa-chart-pie"></i></span>
            <div class="mx-stat-body">
                <span class="mx-stat-value">{{ $cap ? $pct . '%' : '—' }}</span>
                <span class="mx-stat-label">Capacity filled</span>
                @if($cap)
                    <div class="mx-meter-track" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Seat capacity filled">
                        <div class="mx-meter-fill {{ $pct >= 100 ? 'mx-meter-fill--full' : '' }}" style="width:{{ $pct }}%;"></div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Registrations card --}}
    <div class="mx-card">
        <div class="mx-card-head">
            <div class="mx-card-title">
                <h3>Registered students</h3>
                <span class="mx-count-badge">{{ $total }} total</span>
            </div>

            <div class="mx-tabs" id="mxStatusTabs" role="tablist" aria-label="Filter by status">
                <button type="button" class="mx-tab is-active" data-status="" role="tab" aria-selected="true">All</button>
                <button type="button" class="mx-tab" data-status="approved" role="tab" aria-selected="false">Approved</button>
                <button type="button" class="mx-tab" data-status="pending" role="tab" aria-selected="false">Waitlisted</button>
                <button type="button" class="mx-tab" data-status="rejected" role="tab" aria-selected="false">Rejected</button>
            </div>
        </div>

        {{-- Toolbar --}}
        <div class="mx-toolbar" id="mxRegistrationFilters">
            <div class="mx-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    id="mxSearch"
                    class="mx-filter-control"
                    placeholder="Search by name or email"
                    aria-label="Search students"
                    autocomplete="off"
                    inputmode="search"
                >
            </div>

            <div class="mx-select">
                <select id="mxAttendance" class="mx-filter-control" aria-label="Filter by attendance">
                    <option value="">All attendance</option>
                    <option value="registered">Registered</option>
                    <option value="joined">Joined</option>
                    <option value="attended">Attended</option>
                    <option value="absent">Absent</option>
                </select>
            </div>

            <button type="button" class="mx-btn mx-btn--primary" id="mxResetFilters">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </button>

            <span class="mx-filter-result" id="mxFilterResult" aria-live="polite"></span>
        </div>

        {{-- Table --}}
        <div class="mx-table-wrap mx-scroll">
            <table class="mx-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Status</th>
                        <th>Attendance</th>
                        <th>Registered at</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $registration)
                        @php
                            $att = $registration->attendance_status ?? 'registered';
                            $name = $registration->student->name ?? null;
                            $email = $registration->student->email ?? null;
                            $statusLabel = $registration->status === 'pending' ? 'Waitlisted' : ucfirst($registration->status);
                            $statusClass = $registration->status === 'approved' ? 'approved'
                                         : ($registration->status === 'pending' ? 'waitlist' : 'other');
                            $registeredAt = optional($registration->registered_at)->format('d M Y, h:i A');
                        @endphp
                        <tr data-status="{{ $registration->status }}" data-attendance="{{ $att }}">
                            <td data-label="Student">
                                <div class="mx-person">
                                    <span class="mx-avatar">{{ $name ? mb_strtoupper(mb_substr($name, 0, 1)) : '?' }}</span>
                                    <div>
                                        <div class="mx-name">{{ $name ?? '—' }}</div>
                                        <div class="mx-email">{{ $email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Status">
                                <span class="mx-pill mx-pill--{{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td data-label="Attendance">
                                <span class="mx-pill mx-pill--{{ $att }}">{{ ucfirst($att) }}</span>
                            </td>
                            <td data-label="Registered">
                                <span class="mx-date">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $registeredAt ?: '—' }}
                                </span>
                            </td>
                            <td class="mx-actions-cell" data-label="Action">
                                <button type="button" class="mx-btn mx-btn--primary mx-btn--sm mx-view-btn"
                                    data-name="{{ $name ?? '—' }}"
                                    data-email="{{ $email ?? '—' }}"
                                    data-initial="{{ $name ? mb_strtoupper(mb_substr($name, 0, 1)) : '?' }}"
                                    data-status-label="{{ $statusLabel }}"
                                    data-status-class="{{ $statusClass }}"
                                    data-attendance-label="{{ ucfirst($att) }}"
                                    data-attendance-class="{{ $att }}"
                                    data-registered="{{ $registeredAt ?: '—' }}">
                                    <i class="fa-regular fa-eye"></i> View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr class="mx-empty-row">
                            <td colspan="5" style="padding:0;">
                                <div class="mx-empty">
                                    <i class="fa-regular fa-user"></i>
                                    <strong>No registrations yet</strong>
                                    Students will appear here as soon as they register.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
            <div class="mentor-pagination mx-pagination">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>

</div>

{{-- Student details modal --}}
<div class="mx-modal" id="mxStudentModal" role="dialog" aria-modal="true" aria-labelledby="mxModalName" aria-hidden="true">
    <div class="mx-modal-backdrop" data-close-modal></div>
    <div class="mx-modal-dialog">
        <button type="button" class="mx-modal-close" data-close-modal aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="mx-modal-hero">
            <span class="mx-avatar mx-avatar--lg" id="mxModalAvatar">?</span>
            <h4 class="mx-modal-name" id="mxModalName">Student</h4>
            <p class="mx-modal-email" id="mxModalEmail">—</p>
        </div>

        <ul class="mx-detail-list">
            <li>
                <span class="k"><i class="fa-solid fa-circle-check"></i> Registration status</span>
                <span class="v"><span class="mx-pill" id="mxModalStatus">—</span></span>
            </li>
            <li>
                <span class="k"><i class="fa-solid fa-clipboard-check"></i> Attendance</span>
                <span class="v"><span class="mx-pill" id="mxModalAttendance">—</span></span>
            </li>
            <li>
                <span class="k"><i class="fa-regular fa-calendar"></i> Registered at</span>
                <span class="v" id="mxModalRegistered">—</span>
            </li>
            <li>
                <span class="k"><i class="fa-solid fa-video"></i> Webinar</span>
                <span class="v">{{ $webinar->title }}</span>
            </li>
        </ul>

        <div class="mx-modal-foot">
            <a href="{{ route('mentor.webinars.attendance', $webinar) }}" class="mx-btn">
                <i class="fa-solid fa-clipboard-check"></i> Mark attendance
            </a>
            <button type="button" class="mx-btn mx-btn--primary" data-close-modal>Close</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    /* ---------------- Filters ---------------- */
    const search = document.getElementById('mxSearch');
    const attendance = document.getElementById('mxAttendance');
    const reset = document.getElementById('mxResetFilters');
    const result = document.getElementById('mxFilterResult');
    const tabs = Array.from(document.querySelectorAll('#mxStatusTabs .mx-tab'));
    const table = document.querySelector('.mx-table');

    let activeStatus = '';

    if (table && search && attendance) {
        const rows = Array.from(table.querySelectorAll('tbody tr')).filter(r => !r.classList.contains('mx-empty-row'));
        const emptyRow = table.querySelector('.mx-empty-row');
        const normalize = v => String(v || '').trim().toLowerCase();

        const data = rows.map(row => ({
            row,
            text: normalize(row.querySelector('td')?.textContent),
            status: normalize(row.dataset.status),
            attendance: normalize(row.dataset.attendance),
        }));

        function applyFilters() {
            const q = normalize(search.value);
            const wantedAttendance = normalize(attendance.value);
            let visible = 0;

            data.forEach(item => {
                const show = (!q || item.text.includes(q))
                          && (!activeStatus || item.status === activeStatus)
                          && (!wantedAttendance || item.attendance === wantedAttendance);
                item.row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (emptyRow && data.length > 0) {
                emptyRow.style.display = visible === 0 ? '' : 'none';
                const box = emptyRow.querySelector('.mx-empty');
                if (box) {
                    box.innerHTML = '<i class="fa-solid fa-filter-circle-xmark"></i><strong>No matching registrations</strong>Try changing or clearing your filters.';
                }
            }

            if (result) {
                result.textContent = (q || activeStatus || wantedAttendance)
                    ? `${visible} of ${data.length} shown` : '';
            }
        }

        tabs.forEach(tab => tab.addEventListener('click', function () {
            activeStatus = this.dataset.status;
            tabs.forEach(t => {
                const on = t === this;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            applyFilters();
        }));

        search.addEventListener('input', applyFilters);
        attendance.addEventListener('change', applyFilters);

        reset.addEventListener('click', function () {
            search.value = '';
            attendance.value = '';
            activeStatus = '';
            tabs.forEach((t, i) => {
                t.classList.toggle('is-active', i === 0);
                t.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
            });
            applyFilters();
            search.focus();
        });

        applyFilters();
    }

    /* ---------------- Student modal ---------------- */
    const modal = document.getElementById('mxStudentModal');
    if (!modal) return;

    const el = id => document.getElementById(id);
    let lastTrigger = null;

    function openModal(btn) {
        lastTrigger = btn;
        el('mxModalAvatar').textContent = btn.dataset.initial || '?';
        el('mxModalName').textContent = btn.dataset.name;
        el('mxModalEmail').textContent = btn.dataset.email;
        el('mxModalRegistered').textContent = btn.dataset.registered;

        const st = el('mxModalStatus');
        st.textContent = btn.dataset.statusLabel;
        st.className = 'mx-pill mx-pill--' + btn.dataset.statusClass;

        const at = el('mxModalAttendance');
        at.textContent = btn.dataset.attendanceLabel;
        at.className = 'mx-pill mx-pill--' + btn.dataset.attendanceClass;

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('mx-modal-open');
        modal.querySelector('.mx-modal-close').focus();
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('mx-modal-open');
        if (lastTrigger) lastTrigger.focus();
    }

    document.querySelectorAll('.mx-view-btn').forEach(btn => {
        btn.addEventListener('click', () => openModal(btn));
    });

    modal.querySelectorAll('[data-close-modal]').forEach(node => node.addEventListener('click', closeModal));

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
});
</script>
@endpush

@endsection