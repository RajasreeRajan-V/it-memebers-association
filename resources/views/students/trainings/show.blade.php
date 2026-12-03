@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', $training->title)

@section('content')

@php
    $isEnrolled   = !empty($enrollment);
    $progress     = $isEnrolled ? (int) $enrollment->progress : 0;
    $moduleCount  = $training->modules->count();
    $sessionCount = $training->modules->sum(fn ($m) => $m->sessions->count());
    $isFull       = $training->isFull();
    $mentorName   = $training->mentor->name ?? 'Mentor';
    $fmtDate      = fn ($d) => $d ? \Carbon\Carbon::parse($d)->format('d M Y') : null;
@endphp

<style>
    :root {
        --ts-primary: #3376F2;
        --ts-primary-dark: #245ED1;
        --ts-purple: #7C4DFF;
        --ts-green: #16A34A;
        --ts-orange: #F59E0B;
        --ts-bg: #F6F8FC;
        --ts-text: #172033;
        --ts-muted: #667085;
        --ts-border: #E5EAF2;
        --ts-shadow: 0 8px 28px rgba(31, 41, 55, 0.07);
    }

    .ts-page,
    .ts-page * { box-sizing: border-box; -webkit-text-size-adjust: 100%; }

    .ts-page {
        background: var(--ts-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
        color: var(--ts-text);
    }

    .ts-wrap { max-width: 1280px; margin: 0 auto; }

    .ts-back {
        display: inline-flex; align-items: center; gap: 8px;
        color: var(--ts-muted); text-decoration: none;
        font-size: 13.5px; font-weight: 600; margin-bottom: 16px;
    }
    .ts-back:hover { color: var(--ts-primary); }

    /* alerts */
    .ts-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 13px 16px; border-radius: 12px; margin-bottom: 16px;
        font-size: 14px; font-weight: 600;
    }
    .ts-alert.success { background: #EAF9F1; color: #16764C; border: 1px solid #CBEEDC; }
    .ts-alert.error   { background: #FEF3F2; color: #B42318; border: 1px solid #FECDCA; }

    /* layout */
    .ts-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 24px;
        align-items: stretch;
    }

    .ts-main { display: flex; flex-direction: column; gap: 22px; min-width: 0; }
    .ts-main > .ts-card,
    .ts-main > .ts-locked { margin: 0; }

    .ts-card {
        background: #fff;
        border: 1px solid var(--ts-border);
        border-radius: 18px;
        box-shadow: var(--ts-shadow);
        overflow: hidden;
        margin-bottom: 22px;
    }
    .ts-card-body { padding: 26px; }

    /* hero */
    .ts-cover { position: relative; height: 320px; background: #E9EEF7; }
    .ts-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .ts-cover::after {
        content: ""; position: absolute; inset: 0;
        background: linear-gradient(180deg, rgba(23,32,51,0) 45%, rgba(23,32,51,.55) 100%);
    }
    .ts-cover-badges {
        position: absolute; left: 22px; bottom: 18px; z-index: 2;
        display: flex; flex-wrap: wrap; gap: 8px;
    }
    .ts-chip {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 999px;
        background: rgba(255,255,255,.95); color: var(--ts-primary);
        font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase;
    }
    .ts-chip.dark { background: rgba(23,32,51,.75); color: #fff; }

    .ts-title {
        font-size: 30px; line-height: 1.25; font-weight: 800;
        letter-spacing: -.4px; margin: 0 0 12px;
    }

    .ts-mentor { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
    .ts-mentor-avatar {
        width: 42px; height: 42px; border-radius: 50%;
        background: linear-gradient(135deg, var(--ts-primary), var(--ts-purple));
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 16px; flex-shrink: 0;
    }
    .ts-mentor small { display: block; color: var(--ts-muted); font-size: 12px; }
    .ts-mentor strong { font-size: 14.5px; }

    .ts-short { font-size: 15.5px; line-height: 1.75; color: #3B4558; margin: 0; }

    /* stats */
    .ts-stats {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px; margin-top: 22px;
    }
    .ts-stat {
        background: #F8FAFE; border: 1px solid #E9EEF7; border-radius: 14px;
        padding: 14px 10px; text-align: center;
    }
    .ts-stat i { color: var(--ts-primary); font-size: 18px; display: block; margin-bottom: 6px; }
    .ts-stat strong { display: block; font-size: 14px; word-break: break-word; }
    .ts-stat span { font-size: 11.5px; color: var(--ts-muted); }

    /* section headings */
    .ts-h {
        display: flex; align-items: center; gap: 10px;
        font-size: 18px; font-weight: 800; margin: 0 0 16px;
    }
    .ts-h-icon {
        width: 34px; height: 34px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 15px; flex-shrink: 0;
    }
    .ts-h-icon.blue   { background: #EAF1FF; color: var(--ts-primary); }
    .ts-h-icon.green  { background: #E9FBF0; color: var(--ts-green); }
    .ts-h-icon.purple { background: #F3EEFF; color: var(--ts-purple); }
    .ts-h-icon.orange { background: #FFF6E7; color: var(--ts-orange); }

    .ts-text { color: #4B5563; font-size: 14.5px; line-height: 1.85; margin: 0; }

    /* outcomes & requirements */
    .ts-list { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; }
    .ts-list.two-col { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .ts-list li {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 12px 14px; border-radius: 12px;
        background: #F8FAFE; border: 1px solid #EEF2F9;
        font-size: 13.5px; line-height: 1.55; color: #374151;
    }
    .ts-list li i { margin-top: 2px; flex-shrink: 0; }
    .ts-list.outcomes li i { color: var(--ts-green); }
    .ts-list.reqs li i { color: var(--ts-primary); }

    /* curriculum */
    .ts-module {
        border: 1px solid var(--ts-border); border-radius: 14px;
        margin-bottom: 10px; overflow: hidden; background: #fff;
    }
    .ts-module-head {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        width: 100%; padding: 15px 18px; border: 0; background: #F8FAFE;
        cursor: pointer; text-align: left; font-family: inherit; color: var(--ts-text);
    }
    .ts-module-head:hover { background: #F1F6FF; }
    .ts-module-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .ts-module-num {
        width: 30px; height: 30px; border-radius: 9px; flex-shrink: 0;
        background: linear-gradient(135deg, var(--ts-primary), var(--ts-purple));
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 800;
    }
    .ts-module-title { font-size: 14.5px; font-weight: 700; word-break: break-word; }
    .ts-module-count { font-size: 11.5px; color: var(--ts-muted); font-weight: 600; white-space: nowrap; }
    .ts-module-arrow { color: var(--ts-muted); transition: transform .2s ease; flex-shrink: 0; }
    .ts-module.open .ts-module-arrow { transform: rotate(180deg); }
    .ts-module-body { display: none; padding: 6px 18px 16px; }
    .ts-module.open .ts-module-body { display: block; }

    .ts-session {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 12px 0; border-bottom: 1px dashed #E7ECF4;
    }
    .ts-session:last-child { border-bottom: 0; }
    .ts-session-icon {
        width: 30px; height: 30px; border-radius: 50%;
        background: #EAF1FF; color: var(--ts-primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .ts-session-title { font-size: 13.5px; font-weight: 700; margin-bottom: 2px; }
    .ts-session-desc { font-size: 12.5px; color: var(--ts-muted); line-height: 1.55; }
    .ts-session-tags { margin-top: 6px; display: flex; gap: 6px; flex-wrap: wrap; }
    .ts-tag {
        font-size: 10.5px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: #F3EEFF; color: var(--ts-purple);
    }
    .ts-tag.red { background: #FFF0F2; color: #EF5350; }

    /* resources */
    .ts-resource {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 14px; border: 1px solid var(--ts-border);
        border-radius: 12px; margin-bottom: 10px;
        text-decoration: none; color: var(--ts-text); transition: .15s ease;
    }
    .ts-resource:hover { border-color: #BFD3FA; background: #F8FAFF; color: var(--ts-primary); }
    .ts-resource-icon {
        width: 38px; height: 38px; border-radius: 10px; background: #FFF0F2; color: #EF5350;
        display: flex; align-items: center; justify-content: center; font-size: 17px; flex-shrink: 0;
    }
    .ts-resource-name { flex: 1; min-width: 0; font-size: 13.5px; font-weight: 600; word-break: break-word; }

    /* live details */
    .ts-info-grid { display: grid; grid-template-columns: 1fr; gap: 10px; }
    .ts-info {
        padding: 14px; border-radius: 12px; background: #F8FAFE; border: 1px solid #EEF2F9;
    }
    .ts-info small { display: block; color: var(--ts-muted); font-size: 11.5px; margin-bottom: 3px; }
    .ts-info strong { font-size: 13.5px; word-break: break-word; }
    .ts-info a { color: var(--ts-primary); text-decoration: none; }

    /* locked teaser */
    .ts-locked {
        position: relative; text-align: center;
        padding: 38px 24px;
        background: linear-gradient(135deg, #F4F8FF, #F7F3FF);
        border: 1px dashed #C9D8F6; border-radius: 18px;
        margin-bottom: 22px;
    }
    .ts-locked-icon {
        width: 58px; height: 58px; border-radius: 50%; margin: 0 auto 14px;
        background: #fff; color: var(--ts-primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 24px; box-shadow: 0 8px 20px rgba(51,118,242,.15);
    }
    .ts-locked h4 { margin: 0 0 6px; font-size: 18px; font-weight: 800; }
    .ts-locked p { margin: 0 auto 16px; max-width: 460px; font-size: 13.5px; color: var(--ts-muted); line-height: 1.65; }
    .ts-locked-points {
        display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 4px;
    }
    .ts-locked-points span {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 13px; border-radius: 999px; background: #fff;
        border: 1px solid #DCE6F7; font-size: 12px; font-weight: 600; color: #4B5563;
    }
    .ts-locked-points i { color: var(--ts-primary); }

    /* side card */
    .ts-side { display: flex; flex-direction: column; gap: 22px; min-width: 0; }
    .ts-side > .ts-card, .ts-side > .ts-cert { margin: 0; }
    .ts-side > .ts-card:last-child { flex: 1; }
    .ts-main > :last-child { flex: 1; }
    .ts-side-heading {
        display: flex; align-items: center; gap: 10px;
        font-size: 15px; font-weight: 800; margin: 0 0 14px;
    }
    .ts-side-heading i { color: var(--ts-primary); }
    .ts-side-accent { height: 4px; background: linear-gradient(90deg, var(--ts-primary), var(--ts-purple)); }
    .ts-side-body { padding: 22px; }
    .ts-side .ts-card-body { padding: 22px; }
    .ts-side .ts-h { font-size: 15px; }
    .ts-side-title { font-size: 16px; font-weight: 800; margin: 0 0 4px; }
    .ts-side-sub { font-size: 12.5px; color: var(--ts-muted); margin: 0 0 18px; line-height: 1.55; }

    .ts-btn {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        width: 100%; height: 48px; border: 0; border-radius: 12px;
        font-family: inherit; font-size: 14.5px; font-weight: 700;
        text-decoration: none; cursor: pointer; transition: .2s ease;
    }
    .ts-btn.primary {
        background: var(--ts-primary); color: #fff !important;
        box-shadow: 0 10px 22px rgba(51,118,242,.25);
    }
    .ts-btn.primary:hover { background: var(--ts-primary-dark); transform: translateY(-1px); }
    .ts-btn.success {
        background: var(--ts-green); color: #fff !important;
        box-shadow: 0 10px 22px rgba(22,163,74,.22);
    }
    .ts-btn.success:hover { background: #12853D; transform: translateY(-1px); }
    .ts-btn:disabled { background: #CBD2DE; box-shadow: none; cursor: not-allowed; transform: none; }

    .ts-full-note {
        display: flex; align-items: center; gap: 8px;
        background: #FEF3F2; color: #B42318; border-radius: 10px;
        padding: 10px 12px; font-size: 12.5px; font-weight: 600; margin-bottom: 12px;
    }

    .ts-progress-top { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px; }
    .ts-progress-top span { font-size: 12.5px; color: var(--ts-muted); }
    .ts-progress-top strong { font-size: 22px; font-weight: 800; color: var(--ts-primary); }
    .ts-progress-bar { height: 9px; border-radius: 99px; background: #EAF0FB; overflow: hidden; margin-bottom: 18px; }
    .ts-progress-bar div { height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--ts-primary), var(--ts-purple)); }

    .ts-enrolled-pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 999px; margin-bottom: 14px;
        background: #E9FBF0; color: var(--ts-green); font-size: 12px; font-weight: 700;
    }

    .ts-side-list {
        list-style: none; margin: 0; padding: 0;
        display: flex; flex-direction: column;
    }
    .ts-side-list li {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 0; border-bottom: 1px dashed #E7ECF4;
        font-size: 13px; color: #4B5563;
    }
    .ts-side-list li:last-child { border-bottom: 0; }
    .ts-side-list .ts-li-icon {
        width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
        background: #EAF1FF; color: var(--ts-primary);
        display: flex; align-items: center; justify-content: center; font-size: 14px;
    }
    .ts-side-list small { display: block; font-size: 11px; color: var(--ts-muted); }
    .ts-side-list strong { font-size: 13px; color: var(--ts-text); font-weight: 700; word-break: break-word; }

    .ts-cert {
        display: flex; align-items: center; gap: 12px;
        padding: 14px 16px; border-radius: 14px;
        background: linear-gradient(135deg, #E9FBF0, #F2FCF6);
        border: 1px solid #CFF5DC;
    }
    .ts-cert i { font-size: 26px; color: var(--ts-green); }
    .ts-cert strong { display: block; font-size: 14px; }
    .ts-cert small { color: #4B6B58; font-size: 12px; }

    /* responsive */
    @media (max-width: 1000px) {
        .ts-layout { grid-template-columns: 1fr; }
        .ts-side { order: -1; }
        .ts-side > .ts-card:last-child, .ts-main > :last-child { flex: none; }
    }

    @media (max-width: 768px) {
        .ts-page { padding: 16px 12px 32px; }
        .ts-card-body { padding: 20px 18px; }
        .ts-cover { height: 220px; }
        .ts-title { font-size: 24px; }
        .ts-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .ts-list.two-col, .ts-info-grid { grid-template-columns: 1fr; }
        .ts-btn:hover { transform: none; }
    }

    @media (max-width: 480px) {
        .ts-page { padding: 14px 8px 28px; }
        .ts-title { font-size: 21px; }
        .ts-cover { height: 190px; }
        .ts-cover-badges { left: 14px; bottom: 12px; }
    }
</style>

<div class="ts-page">
<div class="ts-wrap">

    <a href="{{ route($portal . '.trainings.index') }}" class="ts-back">
        <i class="bi bi-arrow-left"></i> Back to Trainings
    </a>

    @if (session('error'))
        <div class="ts-alert error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="ts-alert success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    <div class="ts-layout">

        {{-- =====================================================
             LEFT: CONTENT
        ====================================================== --}}
        <div class="ts-main">

            {{-- OVERVIEW (always visible) --}}
            <div class="ts-card">

                <div class="ts-cover">
                    <img src="{{ $training->thumbnail_url }}" alt="{{ $training->title }}">

                    <div class="ts-cover-badges">
                        @if ($training->level)
                            <span class="ts-chip">{{ ucfirst($training->level) }}</span>
                        @endif
                        @if ($training->category)
                            <span class="ts-chip dark">{{ $training->category }}</span>
                        @endif
                        @if ($training->technology)
                            <span class="ts-chip dark">{{ $training->technology }}</span>
                        @endif
                    </div>
                </div>

                <div class="ts-card-body">

                    <h1 class="ts-title">{{ $training->title }}</h1>

                    <div class="ts-mentor">
                        <div class="ts-mentor-avatar">{{ strtoupper(mb_substr($mentorName, 0, 1)) }}</div>
                        <div>
                            <small>Mentor</small>
                            <strong>{{ $mentorName }}</strong>
                        </div>
                    </div>

                    @if ($training->short_description)
                        <p class="ts-short">{{ $training->short_description }}</p>
                    @endif

                    <div class="ts-stats">
                        <div class="ts-stat">
                            <i class="bi bi-clock-history"></i>
                            <strong>{{ $training->duration ?: 'N/A' }}</strong>
                            <span>Duration</span>
                        </div>
                        <div class="ts-stat">
                            <i class="bi bi-collection-play"></i>
                            <strong>{{ $training->total_sessions ?: ($sessionCount ?: 0) }}</strong>
                            <span>Sessions</span>
                        </div>
                        <div class="ts-stat">
                            <i class="bi bi-broadcast"></i>
                            <strong>{{ $training->training_type ? ucfirst($training->training_type) : 'N/A' }}</strong>
                            <span>Type</span>
                        </div>
                        <div class="ts-stat">
                            <i class="bi bi-translate"></i>
                            <strong>{{ $training->language ?: 'N/A' }}</strong>
                            <span>Language</span>
                        </div>
                    </div>

                </div>
            </div>


            {{-- PUBLIC INFO (visible before enrolling) --}}
            <div class="ts-card">
                <div class="ts-card-body">
                    <h2 class="ts-h"><span class="ts-h-icon blue"><i class="bi bi-clipboard-data-fill"></i></span> Training Details</h2>
                    <div class="ts-stats" style="margin-bottom:14px;">
                        <div class="ts-stat"><i class="bi bi-journal-bookmark"></i><strong>{{ $moduleCount }}</strong><span>Modules</span></div>
                        <div class="ts-stat"><i class="bi bi-collection-play"></i><strong>{{ $sessionCount }}</strong><span>Sessions</span></div>
                        <div class="ts-stat"><i class="bi bi-people"></i><strong>{{ $enrolledCount ?? 0 }}</strong><span>Enrolled</span></div>
                        <div class="ts-stat"><i class="bi bi-patch-check"></i><strong>{{ $training->certificate_enabled ? 'Yes' : 'No' }}</strong><span>Certificate</span></div>
                    </div>
                    <ul class="ts-list reqs">
                        @if ($training->mode)<li><i class="bi bi-geo-alt-fill"></i> Mode: {{ ucfirst($training->mode) }}</li>@endif
                        @if ($training->start_date || $training->end_date)
                            <li><i class="bi bi-calendar-event-fill"></i> {{ $fmtDate($training->start_date) ?: 'TBA' }} to {{ $fmtDate($training->end_date) ?: 'TBA' }}</li>
                        @endif
                        @if ($training->registration_deadline)
                            <li><i class="bi bi-hourglass-split"></i> Register by {{ $fmtDate($training->registration_deadline) }}</li>
                        @endif
                        @if ($training->schedule)<li><i class="bi bi-clock-fill"></i> {{ $training->schedule }}</li>@endif
                        @if ($training->max_participants)
                            <li><i class="bi bi-person-check-fill"></i> {{ max(0, $training->max_participants - ($enrolledCount ?? 0)) }} of {{ $training->max_participants }} seats left</li>
                        @endif
                        @if ($training->certificate_enabled && (int) $training->certificate_min_progress < 100)
                            <li><i class="bi bi-award-fill"></i> Certificate needs {{ $training->certificate_min_progress }}% completion</li>
                        @endif
                        @if (!empty($avgRating))
                            <li><i class="bi bi-star-fill"></i> {{ number_format($avgRating, 1) }} / 5 average rating</li>
                        @endif
                    </ul>
                </div>
            </div>

            @if ($training->outcomes->count())
                <div class="ts-card">
                    <div class="ts-card-body">
                        <h2 class="ts-h"><span class="ts-h-icon green"><i class="bi bi-bullseye"></i></span> What You'll Learn</h2>
                        <ul class="ts-list outcomes two-col">
                            @foreach ($training->outcomes as $outcome)
                                <li><i class="bi bi-check-circle-fill"></i> {{ $outcome->outcome }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if ($training->required_software || $training->required_tools || $training->prior_knowledge || $training->equipment_needed || $training->preparation_instructions)
                <div class="ts-card">
                    <div class="ts-card-body">
                        <h2 class="ts-h"><span class="ts-h-icon purple"><i class="bi bi-tools"></i></span> Prerequisites &amp; Tools</h2>
                        <ul class="ts-list reqs">
                            @if ($training->prior_knowledge)<li><i class="bi bi-arrow-right-circle-fill"></i> Prior knowledge: {{ $training->prior_knowledge }}</li>@endif
                            @if ($training->required_software)<li><i class="bi bi-arrow-right-circle-fill"></i> Software: {{ $training->required_software }}</li>@endif
                            @if ($training->required_tools)<li><i class="bi bi-arrow-right-circle-fill"></i> Tools: {{ $training->required_tools }}</li>@endif
                            @if ($training->equipment_needed)<li><i class="bi bi-arrow-right-circle-fill"></i> Equipment: {{ $training->equipment_needed }}</li>@endif
                            @if ($training->preparation_instructions)<li><i class="bi bi-arrow-right-circle-fill"></i> {{ $training->preparation_instructions }}</li>@endif
                        </ul>
                    </div>
                </div>
            @endif

            @if (($resources ?? collect())->where('visibility', 'all')->count())
                <div class="ts-card">
                    <div class="ts-card-body">
                        <h2 class="ts-h"><span class="ts-h-icon blue"><i class="bi bi-folder-fill"></i></span> Free Resources</h2>
                        <ul class="ts-list reqs">
                            @foreach ($resources->where('visibility', 'all') as $r)
                                <li><i class="bi bi-paperclip"></i>
                                    <a href="{{ $r->file_path ? asset('storage/' . $r->file_path) : $r->external_url }}" target="_blank" rel="noopener">{{ $r->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (($reviews ?? collect())->count())
                <div class="ts-card">
                    <div class="ts-card-body">
                        <h2 class="ts-h"><span class="ts-h-icon orange"><i class="bi bi-star-fill"></i></span> Learner Reviews</h2>
                        @foreach ($reviews as $rv)
                            <div style="padding:10px 0;border-top:1px solid #EEF2F8;">
                                <strong>{{ $rv->name }}</strong> <span style="color:#F5A623;">{{ str_repeat('¡ï', $rv->rating) }}{{ str_repeat('¡î', 5 - $rv->rating) }}</span>
                                @if ($rv->comment)<p class="ts-text" style="margin:4px 0 0;">{{ $rv->comment }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (!$isEnrolled)

                {{-- =============================================
                     NOT ENROLLED: LOCKED TEASER
                ============================================== --}}
                <div class="ts-locked">
                    <div class="ts-locked-icon"><i class="bi bi-lock-fill"></i></div>

                    <h4>Register to unlock full details</h4>

                    <p>
                        Enroll in this training to see the complete description,
                        full curriculum, session materials and resources.
                    </p>

                    <div class="ts-locked-points">
                        <span><i class="bi bi-bullseye"></i> What you'll learn</span>
                        <span><i class="bi bi-list-check"></i> Requirements</span>
                        <span>
                            <i class="bi bi-journal-bookmark"></i>
                            Curriculum{{ $moduleCount ? ' (' . $moduleCount . ' ' . \Illuminate\Support\Str::plural('module', $moduleCount) . ')' : '' }}
                        </span>
                        <span><i class="bi bi-file-earmark-arrow-down"></i> Resources</span>
                    </div>
                </div>

            @else

                {{-- =============================================
                     ENROLLED: FULL DETAILS
                ============================================== --}}

                {{-- ABOUT --}}
                @if ($training->full_description)
                    <div class="ts-card">
                        <div class="ts-card-body">
                            <h2 class="ts-h">
                                <span class="ts-h-icon blue"><i class="bi bi-info-circle-fill"></i></span>
                                About This Training
                            </h2>
                            <p class="ts-text">{!! nl2br(e($training->full_description)) !!}</p>
                        </div>
                    </div>
                @endif

                {{-- REQUIREMENTS --}}
                @if ($training->requirements->count())
                    <div class="ts-card">
                        <div class="ts-card-body">
                            <h2 class="ts-h">
                                <span class="ts-h-icon purple"><i class="bi bi-list-check"></i></span>
                                Requirements
                            </h2>
                            <ul class="ts-list reqs">
                                @foreach ($training->requirements as $requirement)
                                    <li><i class="bi bi-arrow-right-circle-fill"></i> {{ $requirement->requirement }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- CURRICULUM --}}
                @if ($moduleCount)
                    <div class="ts-card">
                        <div class="ts-card-body">
                            <h2 class="ts-h">
                                <span class="ts-h-icon blue"><i class="bi bi-journal-bookmark-fill"></i></span>
                                Curriculum
                            </h2>

                            @foreach ($training->modules as $mi => $module)
                                <div class="ts-module {{ $mi === 0 ? 'open' : '' }}">
                                    <button type="button" class="ts-module-head" onclick="this.parentElement.classList.toggle('open')">
                                        <span class="ts-module-left">
                                            <span class="ts-module-num">{{ $mi + 1 }}</span>
                                            <span class="ts-module-title">{{ $module->title }}</span>
                                        </span>
                                        <span class="d-flex align-items-center gap-2" style="display:flex;align-items:center;gap:10px;">
                                            <span class="ts-module-count">
                                                {{ $module->sessions->count() }}
                                                {{ \Illuminate\Support\Str::plural('session', $module->sessions->count()) }}
                                            </span>
                                            <i class="bi bi-chevron-down ts-module-arrow"></i>
                                        </span>
                                    </button>

                                    <div class="ts-module-body">
                                        @forelse ($module->sessions as $si => $session)
                                            <div class="ts-session">
                                                <span class="ts-session-icon"><i class="bi bi-play-fill"></i></span>
                                                <div>
                                                    <div class="ts-session-title">{{ $si + 1 }}. {{ $session->title }}</div>
                                                    @if ($session->description)
                                                        <div class="ts-session-desc">{{ \Illuminate\Support\Str::limit($session->description, 160) }}</div>
                                                    @endif
                                                    @if ($session->video_path || $session->pdf_path)
                                                        <div class="ts-session-tags">
                                                            @if ($session->video_path)
                                                                <span class="ts-tag"><i class="bi bi-camera-video-fill"></i> Video</span>
                                                            @endif
                                                            @if ($session->pdf_path)
                                                                <span class="ts-tag red"><i class="bi bi-file-earmark-pdf-fill"></i> PDF</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @empty
                                            <p class="ts-text" style="padding:10px 0;">No sessions available.</p>
                                        @endforelse
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            @endif

        </div>


        {{-- =====================================================
             RIGHT: ENROLL / PROGRESS CARD
        ====================================================== --}}
        <aside class="ts-side">

            {{-- ENROLL / PROGRESS --}}
            <div class="ts-card">
                <div class="ts-side-accent"></div>
                <div class="ts-side-body">

                    @if ($isEnrolled)

                        <span class="ts-enrolled-pill"><i class="bi bi-check-circle-fill"></i> You're enrolled</span>

                        <div class="ts-progress-top">
                            <span>Your Progress</span>
                            <strong>{{ $progress }}%</strong>
                        </div>
                        <div class="ts-progress-bar"><div style="width: {{ $progress }}%;"></div></div>

                        <a href="{{ route($portal . '.trainings.learn', $training) }}" class="ts-btn success">
                            <i class="bi bi-play-circle-fill"></i>
                            {{ $progress > 0 ? 'Continue Learning' : 'Start Learning' }}
                        </a>

                    @else

                        <h3 class="ts-side-title">Ready to start?</h3>
                        <p class="ts-side-sub">Register now to get full access to this training.</p>

                        @if ($isFull)
                            <div class="ts-full-note">
                                <i class="bi bi-exclamation-circle-fill"></i> This training is currently full.
                            </div>
                        @endif

                        <form action="{{ route($portal . '.trainings.enroll', $training) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="ts-btn primary" {{ $isFull ? 'disabled' : '' }}>
                                <i class="bi bi-journal-plus"></i>
                                {{ $isFull ? 'Training Full' : 'Register / Enroll' }}
                            </button>
                        </form>

                    @endif

                </div>
            </div>

            {{-- TRAINING SUMMARY (grows to match left column height) --}}
            <div class="ts-card">
                <div class="ts-side-accent"></div>
                <div class="ts-side-body">

                    <h3 class="ts-side-heading"><i class="bi bi-stars"></i> This Training Includes</h3>

                    <ul class="ts-side-list">
                        <li>
                            <span class="ts-li-icon"><i class="bi bi-person-workspace"></i></span>
                            <div><small>Mentor</small><strong>{{ $mentorName }}</strong></div>
                        </li>
                        <li>
                            <span class="ts-li-icon"><i class="bi bi-bar-chart-fill"></i></span>
                            <div><small>Level</small><strong>{{ $training->level ? ucfirst($training->level) : 'All levels' }}</strong></div>
                        </li>
                        <li>
                            <span class="ts-li-icon"><i class="bi bi-clock-history"></i></span>
                            <div><small>Duration</small><strong>{{ $training->duration ?: 'N/A' }}</strong></div>
                        </li>
                        <li>
                            <span class="ts-li-icon"><i class="bi bi-journal-bookmark"></i></span>
                            <div>
                                <small>Curriculum</small>
                                <strong>
                                    {{ $moduleCount }} {{ \Illuminate\Support\Str::plural('module', $moduleCount) }}
                                    ¡¤ {{ $sessionCount }} {{ \Illuminate\Support\Str::plural('session', $sessionCount) }}
                                </strong>
                            </div>
                        </li>
                        <li>
                            <span class="ts-li-icon"><i class="bi bi-broadcast"></i></span>
                            <div><small>Type</small><strong>{{ $training->training_type ? ucfirst($training->training_type) : 'N/A' }}</strong></div>
                        </li>
                        <li>
                            <span class="ts-li-icon"><i class="bi bi-translate"></i></span>
                            <div><small>Language</small><strong>{{ $training->language ?: 'N/A' }}</strong></div>
                        </li>
                        @if ($training->max_participants)
                            <li>
                                <span class="ts-li-icon"><i class="bi bi-people-fill"></i></span>
                                <div><small>Max Participants</small><strong>{{ $training->max_participants }}</strong></div>
                            </li>
                        @endif
                    </ul>

                    @if ($training->certificate_enabled)
                        <div class="ts-cert" style="margin-top:16px;">
                            <i class="bi bi-patch-check-fill"></i>
                            <div>
                                <strong>Certificate Available</strong>
                                <small>Awarded on successful completion.</small>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

            @if ($isEnrolled)

                    {{-- SCHEDULE & LIVE DETAILS (enrolled only) --}}
            @if ($training->platform || $training->meeting_link || $training->schedule || $training->start_date || $training->end_date || $training->session_duration)
                <div class="ts-card">
                <div class="ts-side-accent"></div>
                    <div class="ts-card-body">
                        <h2 class="ts-h">
                            <span class="ts-h-icon orange"><i class="bi bi-calendar-event-fill"></i></span>
                            Schedule &amp; Live Details
                        </h2>

                        <div class="ts-info-grid">
                            @if ($training->start_date)
                                <div class="ts-info"><small>Start Date</small><strong>{{ $fmtDate($training->start_date) }}</strong></div>
                            @endif
                            @if ($training->end_date)
                                <div class="ts-info"><small>End Date</small><strong>{{ $fmtDate($training->end_date) }}</strong></div>
                            @endif
                            @if ($training->session_duration)
                                <div class="ts-info"><small>Session Duration</small><strong>{{ $training->session_duration }}</strong></div>
                            @endif
                            @if ($training->schedule)
                                <div class="ts-info"><small>Schedule</small><strong>{{ $training->schedule }}</strong></div>
                            @endif
                            @if ($training->platform)
                                <div class="ts-info"><small>Platform</small><strong>{{ $training->platform }}</strong></div>
                            @endif
                            @if ($training->meeting_link)
                                <div class="ts-info">
                                    <small>Meeting Link</small>
                                    <strong>
                                        <a href="{{ $training->meeting_link }}" target="_blank" rel="noopener">
                                            Join Meeting <i class="bi bi-box-arrow-up-right"></i>
                                        </a>
                                    </strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

                    {{-- RESOURCES (enrolled only) --}}
            @if ($training->resources->count())
                <div class="ts-card">
                <div class="ts-side-accent"></div>
                    <div class="ts-card-body">
                        <h2 class="ts-h">
                            <span class="ts-h-icon orange"><i class="bi bi-folder-fill"></i></span>
                            Resources
                        </h2>

                        @foreach ($training->resources as $resource)
                            <a href="{{ asset('storage/' . $resource->file_path) }}" target="_blank" rel="noopener" class="ts-resource">
                                <span class="ts-resource-icon">
                                    <i class="bi {{ $resource->type === 'pdf' ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-text-fill' }}"></i>
                                </span>
                                <span class="ts-resource-name">{{ $resource->title }}</span>
                                <i class="bi bi-download"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            @endif
        </aside>

    </div>

</div>
</div>

@endsection