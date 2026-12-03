@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', 'Learn: ' . $training->title)

@section('content')

@php
    $progress     = max(0, min(100, (int) $enrollment->progress));
    $isCompleted  = $enrollment->status === 'completed';
    $moduleCount  = $training->modules->count();
    $sessionCount = $training->modules->sum(fn ($m) => $m->sessions->count());
    $showLive     = $training->training_type !== 'recorded' && $training->meeting_link;
    $completedIds = $completedIds ?? [];
    $blockers     = $blockers ?? [];
    $sessionNo    = 0;
@endphp

<style>
    :root {
        --tl-primary: #3376F2;
        --tl-primary-dark: #245ED1;
        --tl-purple: #7C4DFF;
        --tl-green: #16A34A;
        --tl-orange: #F59E0B;
        --tl-red: #EF5350;
        --tl-bg: #F6F8FC;
        --tl-text: #172033;
        --tl-muted: #667085;
        --tl-border: #E5EAF2;
        --tl-shadow: 0 8px 28px rgba(31, 41, 55, 0.07);
    }

    .tl-page,
    .tl-page * { box-sizing: border-box; -webkit-text-size-adjust: 100%; }

    .tl-page {
        background: var(--tl-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
        color: var(--tl-text);
    }

    .tl-wrap { max-width: 1320px; margin: 0 auto; }

    .tl-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 13px 16px; border-radius: 12px; margin-bottom: 16px;
        font-size: 14px; font-weight: 600;
        background: #EAF9F1; color: #16764C; border: 1px solid #CBEEDC;
    }

    /* ---------- header ---------- */
    .tl-header {
        position: relative; overflow: hidden;
        background: #fff; border: 1px solid var(--tl-border);
        border-radius: 22px; box-shadow: var(--tl-shadow);
        padding: 30px 34px; margin-bottom: 24px;
        display: flex; align-items: center; justify-content: space-between; gap: 24px;
    }
    .tl-header::after {
        content: ""; position: absolute; width: 320px; height: 320px;
        right: -110px; top: -150px; border-radius: 50%;
        background: rgba(143,180,255,.25); pointer-events: none;
    }
    .tl-header-main { position: relative; z-index: 2; min-width: 0; flex: 1; }

    .tl-back {
        display: inline-flex; align-items: center; gap: 8px;
        color: var(--tl-muted); text-decoration: none;
        font-size: 13px; font-weight: 600; margin-bottom: 12px;
    }
    .tl-back:hover { color: var(--tl-primary); }

    .tl-label {
        display: inline-flex; align-items: center; gap: 7px;
        background: #EAF1FF; color: var(--tl-primary); border: 1px solid #D9E6FF;
        padding: 5px 13px; border-radius: 999px;
        font-size: 11.5px; font-weight: 700; letter-spacing: .4px;
        text-transform: uppercase; margin-bottom: 12px;
    }
    .tl-title {
        font-size: 28px; line-height: 1.25; font-weight: 800;
        letter-spacing: -.4px; margin: 0 0 10px; word-break: break-word;
    }
    .tl-meta { display: flex; flex-wrap: wrap; gap: 8px; }
    .tl-meta span {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 999px; background: #F4F7FD;
        border: 1px solid #E6ECF7; font-size: 12px; font-weight: 600; color: #4B5563;
    }
    .tl-meta i { color: var(--tl-primary); }

    .tl-ring-wrap { position: relative; z-index: 2; text-align: center; flex-shrink: 0; }
    .tl-ring {
        width: 110px; height: 110px; border-radius: 50%;
        background: conic-gradient(var(--tl-primary) calc(var(--p) * 1%), #E9EEF8 0);
        display: flex; align-items: center; justify-content: center;
    }
    .tl-ring.done { background: conic-gradient(var(--tl-green) 100%, #E9EEF8 0); }
    .tl-ring-inner {
        width: 84px; height: 84px; border-radius: 50%; background: #fff;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .tl-ring-inner strong { font-size: 22px; font-weight: 800; line-height: 1; }
    .tl-ring-inner span { font-size: 10.5px; color: var(--tl-muted); margin-top: 3px; }

    /* ---------- layout ---------- */
    .tl-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 340px;
        gap: 24px;
        align-items: start;
    }
    .tl-main { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
    .tl-side { display: flex; flex-direction: column; gap: 20px; position: sticky; top: 20px; min-width: 0; }

    .tl-card {
        background: #fff; border: 1px solid var(--tl-border);
        border-radius: 18px; box-shadow: var(--tl-shadow); overflow: hidden;
    }
    .tl-card-body { padding: 22px; }
    .tl-accent { height: 4px; background: linear-gradient(90deg, var(--tl-primary), var(--tl-purple)); }

    .tl-h {
        display: flex; align-items: center; gap: 10px;
        font-size: 16px; font-weight: 800; margin: 0 0 14px;
    }
    .tl-h-icon {
        width: 32px; height: 32px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 14px; flex-shrink: 0;
    }
    .tl-h-icon.blue   { background: #EAF1FF; color: var(--tl-primary); }
    .tl-h-icon.orange { background: #FFF6E7; color: var(--tl-orange); }
    .tl-h-icon.green  { background: #E9FBF0; color: var(--tl-green); }

    /* ---------- live banner ---------- */
    .tl-live {
        display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
        padding: 18px 22px; border-radius: 18px;
        background: linear-gradient(135deg, #EEF4FF, #F5F0FF);
        border: 1px solid #D5E2FA;
    }
    .tl-live-left { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .tl-live-icon {
        width: 46px; height: 46px; border-radius: 13px; flex-shrink: 0;
        background: #fff; color: var(--tl-red);
        display: flex; align-items: center; justify-content: center; font-size: 20px;
        box-shadow: 0 6px 16px rgba(51,118,242,.15);
    }
    .tl-live strong { display: block; font-size: 14.5px; }
    .tl-live small { color: var(--tl-muted); font-size: 12.5px; }

    /* ---------- buttons ---------- */
    .tl-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        height: 44px; padding: 0 20px; border: 0; border-radius: 11px;
        font-family: inherit; font-size: 13.5px; font-weight: 700;
        text-decoration: none; cursor: pointer; transition: .2s ease; white-space: nowrap;
    }
    .tl-btn.block { width: 100%; height: 48px; font-size: 14.5px; }
    .tl-btn.primary { background: var(--tl-primary); color: #fff !important; box-shadow: 0 8px 18px rgba(51,118,242,.24); }
    .tl-btn.primary:hover { background: var(--tl-primary-dark); transform: translateY(-1px); }
    .tl-btn.success { background: var(--tl-green); color: #fff !important; box-shadow: 0 8px 18px rgba(22,163,74,.22); }
    .tl-btn.success:hover { background: #12853D; transform: translateY(-1px); }
    .tl-btn.outline { background: #fff; color: var(--tl-text) !important; border: 1px solid #DDE3EC; }
    .tl-btn.outline:hover { border-color: var(--tl-primary); color: var(--tl-primary) !important; }

    /* ---------- modules ---------- */
    .tl-module { background: #fff; border: 1px solid var(--tl-border); border-radius: 18px; box-shadow: var(--tl-shadow); overflow: hidden; }
    .tl-module-head {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        width: 100%; padding: 18px 22px; border: 0; background: #fff;
        cursor: pointer; text-align: left; font-family: inherit; color: var(--tl-text);
    }
    .tl-module-head:hover { background: #FAFBFF; }
    .tl-module-left { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .tl-module-num {
        width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
        background: linear-gradient(135deg, var(--tl-primary), var(--tl-purple));
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-size: 15px; font-weight: 800;
    }
    .tl-module-title { font-size: 15.5px; font-weight: 800; word-break: break-word; }
    .tl-module-sub { font-size: 12px; color: var(--tl-muted); margin-top: 2px; }
    .tl-module-arrow { color: var(--tl-muted); transition: transform .2s ease; flex-shrink: 0; }
    .tl-module.open .tl-module-arrow { transform: rotate(180deg); }
    .tl-module-body { display: none; padding: 4px 22px 22px; border-top: 1px solid #F1F5F9; }
    .tl-module.open .tl-module-body { display: block; }

    .tl-session {
        margin-top: 16px; border: 1px solid #E9EEF7; border-radius: 16px;
        background: #FAFBFE; padding: 18px;
    }
    .tl-session-top { display: flex; align-items: flex-start; gap: 12px; }
    .tl-session-no {
        width: 30px; height: 30px; border-radius: 50%; flex-shrink: 0;
        background: #EAF1FF; color: var(--tl-primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 12.5px; font-weight: 800;
    }
    .tl-session-title { font-size: 14.5px; font-weight: 700; margin: 4px 0 0; word-break: break-word; }
    .tl-session-desc { font-size: 13px; color: var(--tl-muted); line-height: 1.7; margin: 10px 0 0 42px; }

    .tl-video {
        margin: 14px 0 0 42px; border-radius: 14px; overflow: hidden;
        background: #0F172A; box-shadow: 0 10px 24px rgba(15,23,42,.18);
    }
    .tl-video video { display: block; width: 100%; max-height: 440px; background: #0F172A; }

    .tl-session-actions { margin: 14px 0 0 42px; display: flex; gap: 10px; flex-wrap: wrap; }
    .tl-pdf {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 9px 16px; border-radius: 10px; text-decoration: none;
        background: #FFF0F2; color: var(--tl-red); border: 1px solid #FFD9DE;
        font-size: 12.5px; font-weight: 700; transition: .15s ease;
    }
    .tl-pdf:hover { background: #FFE3E7; color: var(--tl-red); }

    .tl-empty {
        text-align: center; padding: 38px 20px; background: #fff;
        border: 1px dashed #D5DEEC; border-radius: 18px;
    }
    .tl-empty i { font-size: 30px; color: var(--tl-primary); }
    .tl-empty p { margin: 8px 0 0; color: var(--tl-muted); font-size: 13.5px; }

    /* ---------- sidebar ---------- */
    .tl-status-pill {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 999px; margin-bottom: 14px;
        font-size: 12px; font-weight: 700;
        background: #EAF1FF; color: var(--tl-primary);
    }
    .tl-status-pill.done { background: #E9FBF0; color: var(--tl-green); }

    .tl-bar { height: 9px; border-radius: 99px; background: #EAF0FB; overflow: hidden; margin: 8px 0 18px; }
    .tl-bar div { height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--tl-primary), var(--tl-purple)); }
    .tl-bar.done div { background: var(--tl-green); }
    .tl-bar-top { display: flex; justify-content: space-between; align-items: baseline; }
    .tl-bar-top span { font-size: 12.5px; color: var(--tl-muted); }
    .tl-bar-top strong { font-size: 22px; font-weight: 800; color: var(--tl-primary); }

    .tl-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
    .tl-stat { background: #F8FAFE; border: 1px solid #E9EEF7; border-radius: 12px; padding: 12px; text-align: center; }
    .tl-stat strong { display: block; font-size: 18px; font-weight: 800; }
    .tl-stat span { font-size: 11.5px; color: var(--tl-muted); }

    .tl-completed-note {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        padding: 13px; border-radius: 12px; background: #E9FBF0; color: var(--tl-green);
        font-size: 14px; font-weight: 800;
    }

    .tl-stack { display: grid; gap: 10px; }
    .tl-stack form { margin: 0; }

    .tl-res {
        display: flex; align-items: center; gap: 12px;
        padding: 11px 13px; border: 1px solid var(--tl-border); border-radius: 12px;
        margin-bottom: 10px; text-decoration: none; color: var(--tl-text); transition: .15s ease;
    }
    .tl-res:last-child { margin-bottom: 0; }
    .tl-res:hover { border-color: #BFD3FA; background: #F8FAFF; color: var(--tl-primary); }
    .tl-res-icon {
        width: 36px; height: 36px; border-radius: 10px; background: #FFF6E7; color: var(--tl-orange);
        display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0;
    }
    .tl-res-name { flex: 1; min-width: 0; font-size: 13px; font-weight: 600; word-break: break-word; }

    /* ---------- responsive ---------- */
    @media (max-width: 1000px) {
        .tl-layout { grid-template-columns: 1fr; }
        .tl-side { position: static; order: -1; }
    }

    @media (max-width: 768px) {
        .tl-page { padding: 16px 12px 32px; }
        .tl-header { padding: 22px 20px; border-radius: 18px; flex-direction: column; align-items: flex-start; }
        .tl-ring-wrap { align-self: center; }
        .tl-title { font-size: 22px; }
        .tl-module-head { padding: 15px 16px; }
        .tl-module-body { padding: 2px 14px 16px; }
        .tl-session { padding: 14px; }
        .tl-session-desc, .tl-video, .tl-session-actions { margin-left: 0; }
        .tl-btn:hover { transform: none; }
        .tl-live { padding: 16px; }
    }

    @media (max-width: 480px) {
        .tl-page { padding: 14px 8px 28px; }
        .tl-title { font-size: 20px; }
        .tl-ring { width: 96px; height: 96px; }
        .tl-ring-inner { width: 72px; height: 72px; }
        .tl-ring-inner strong { font-size: 19px; }
        .tl-live .tl-btn { width: 100%; }
    }

    .tl-session.is-done { border-color:#BBE5C9; background:#F4FBF7; }
    .tl-done-badge { margin-left:auto; color:#16A34A; font-size:12.5px; font-weight:700; white-space:nowrap; }
    .tl-live-mini { margin:10px 0 0 42px; font-size:13px; color:var(--tl-muted); display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
    .tl-nav { display:flex; justify-content:space-between; gap:10px; margin-top:14px; }
    .tl-blockers { background:#FFF7E6; border:1px solid #F5D9A6; color:#8A5A00; border-radius:12px; padding:10px 12px; font-size:13px; margin-bottom:12px; }
    .tl-review select, .tl-review textarea { width:100%; border:1px solid #DDE3EC; border-radius:10px; padding:8px 10px; font-size:14px; margin-bottom:8px; }
    .tl-review label { font-size:12.5px; font-weight:700; margin-bottom:3px; display:block; }
    .tl-alert.err { background:#FEF2F2; color:#B91C1C; border-color:#FECACA; }
    @media (max-width:768px){ .tl-live-mini, .tl-nav { margin-left:0; } }
</style>

<div class="tl-page">
<div class="tl-wrap">

    @if (session('error'))
        <div class="tl-alert err"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif
    @if (session('success'))
        <div class="tl-alert"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="tl-header">

        <div class="tl-header-main">
            <a href="{{ route($portal . '.trainings.my-trainings') }}" class="tl-back">
                <i class="bi bi-arrow-left"></i> Back to My Trainings
            </a>

            <div><span class="tl-label"><i class="bi bi-play-circle-fill"></i> Learning Mode</span></div>

            <h1 class="tl-title">{{ $training->title }}</h1>

            <div class="tl-meta">
                <span><i class="bi bi-journal-bookmark"></i> {{ $moduleCount }} {{ \Illuminate\Support\Str::plural('module', $moduleCount) }}</span>
                <span><i class="bi bi-collection-play"></i> {{ $sessionCount }} {{ \Illuminate\Support\Str::plural('session', $sessionCount) }}</span>
                @if ($training->duration)
                    <span><i class="bi bi-clock-history"></i> {{ $training->duration }}</span>
                @endif
                @if ($training->level)
                    <span><i class="bi bi-bar-chart-fill"></i> {{ ucfirst($training->level) }}</span>
                @endif
            </div>
        </div>

        <div class="tl-ring-wrap">
            <div class="tl-ring {{ $isCompleted ? 'done' : '' }}" style="--p: {{ $progress }};">
                <div class="tl-ring-inner">
                    <strong>{{ $isCompleted ? '100' : $progress }}%</strong>
                    <span>{{ $isCompleted ? 'Completed' : 'Complete' }}</span>
                </div>
            </div>
        </div>

    </div>


    <div class="tl-layout">

        {{-- =====================================================
             LEFT: LIVE BANNER + CURRICULUM
        ====================================================== --}}
        <div class="tl-main">

            @if ($showLive)
                <div class="tl-live">
                    <div class="tl-live-left">
                        <span class="tl-live-icon"><i class="bi bi-camera-video-fill"></i></span>
                        <div>
                            <strong>Live session{{ $training->platform ? ' on ' . $training->platform : '' }}</strong>
                            <small>{{ $training->schedule ?: 'Join using the meeting link' }}</small>
                        </div>
                    </div>

                    <a href="{{ $training->meeting_link }}" target="_blank" rel="noopener" class="tl-btn primary">
                        <i class="bi bi-box-arrow-up-right"></i> Join Live Session
                    </a>
                </div>
            @endif

            @forelse ($training->modules as $mi => $module)
                <div class="tl-module {{ $mi === 0 ? 'open' : '' }}">

                    <button type="button" class="tl-module-head" onclick="this.parentElement.classList.toggle('open')">
                        <span class="tl-module-left">
                            <span class="tl-module-num">{{ $mi + 1 }}</span>
                            <span>
                                <span class="tl-module-title">{{ $module->title }}</span>
                                <span class="tl-module-sub" style="display:block;">
                                    {{ $module->sessions->count() }}
                                    {{ \Illuminate\Support\Str::plural('session', $module->sessions->count()) }}
                                </span>
                            </span>
                        </span>
                        <i class="bi bi-chevron-down tl-module-arrow"></i>
                    </button>

                    <div class="tl-module-body">
                        @forelse ($module->sessions as $session)
                            @php $sessionNo++; $isDone = in_array($session->id, $completedIds); @endphp
                            <div class="tl-session {{ $isDone ? 'is-done' : '' }}" id="session-{{ $session->id }}">

                                <div class="tl-session-top">
                                    <span class="tl-session-no">{{ $sessionNo }}</span>
                                    <h3 class="tl-session-title">{{ $session->title }}</h3>
                                    @if ($session->duration_minutes)
                                        <small class="text-muted" style="margin-top:6px;">{{ $session->duration_minutes }} min</small>
                                    @endif
                                    @if ($isDone)
                                        <span class="tl-done-badge"><i class="bi bi-check-circle-fill"></i> Completed</span>
                                    @endif
                                </div>

                                @if ($session->description)
                                    <div class="tl-session-desc">{!! nl2br(e($session->description)) !!}</div>
                                @endif

                                @if ($session->video_path)
                                    <div class="tl-video">
                                        <video controls preload="metadata" controlsList="nodownload">
                                            <source src="{{ asset('storage/' . $session->video_path) }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                @endif

                                @if ($session->pdf_path)
                                    <div class="tl-session-actions">
                                        <a href="{{ asset('storage/' . $session->pdf_path) }}" target="_blank" rel="noopener" class="tl-pdf">
                                            <i class="bi bi-file-earmark-pdf-fill"></i> View PDF
                                        </a>
                                    </div>
                                @endif

                                @if ($training->training_type !== 'recorded' && ($session->scheduled_at || $session->meeting_link))
                                    <div class="tl-live-mini">
                                        @if ($session->scheduled_at)
                                            <span><i class="bi bi-calendar-event"></i> {{ \Carbon\Carbon::parse($session->scheduled_at)->format('d M Y, h:i A') }} {{ $training->timezone === 'Asia/Kolkata' ? 'IST' : $training->timezone }}</span>
                                        @endif
                                        @if ($session->meeting_link)
                                            <a href="{{ $session->meeting_link }}" target="_blank" rel="noopener" class="tl-btn primary" style="height:36px;">
                                                <i class="bi bi-camera-video-fill"></i> Join this session
                                            </a>
                                        @endif
                                    </div>
                                @endif

                                @if (! $isCompleted)
                                    <div class="tl-session-actions">
                                        <form action="{{ route($portal . '.trainings.session.toggle', [$training, $session->id]) }}" method="POST" style="margin:0;">
                                            @csrf
                                            <input type="hidden" name="completed" value="{{ $isDone ? 0 : 1 }}">
                                            <button type="submit" class="tl-btn {{ $isDone ? 'outline' : 'success' }}">
                                                <i class="bi {{ $isDone ? 'bi-arrow-counterclockwise' : 'bi-check2' }}"></i>
                                                {{ $isDone ? 'Mark as not done' : 'Mark as complete' }}
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p style="margin:16px 0 0; color:var(--tl-muted); font-size:13.5px;">
                                No sessions in this module yet.
                            </p>
                        @endforelse
                    </div>

                </div>
            @empty
                <div class="tl-empty">
                    <i class="bi bi-journal-x"></i>
                    <p>No curriculum content added yet.</p>
                </div>
            @endforelse

        </div>


        {{-- =====================================================
             RIGHT: PROGRESS, RESOURCES, ACTIONS
        ====================================================== --}}
        <aside class="tl-side">

            {{-- PROGRESS --}}
            <div class="tl-card">
                <div class="tl-accent"></div>
                <div class="tl-card-body">

                    <span class="tl-status-pill {{ $isCompleted ? 'done' : '' }}">
                        <i class="bi {{ $isCompleted ? 'bi-check-circle-fill' : 'bi-hourglass-split' }}"></i>
                        {{ $isCompleted ? 'Completed' : 'In Progress' }}
                    </span>

                    <div class="tl-bar-top">
                        <span>Your Progress</span>
                        <strong>{{ $isCompleted ? 100 : $progress }}%</strong>
                    </div>
                    <div class="tl-bar {{ $isCompleted ? 'done' : '' }}">
                        <div style="width: {{ $isCompleted ? 100 : $progress }}%;"></div>
                    </div>

                    <div class="tl-stats">
                        <div class="tl-stat"><strong>{{ $moduleCount }}</strong><span>Modules</span></div>
                        <div class="tl-stat"><strong>{{ $sessionCount }}</strong><span>Sessions</span></div>
                    </div>

                    <div class="tl-stack">
                        @if (! $isCompleted && count($blockers))
                            <div class="tl-blockers">
                                <strong>To finish this training:</strong>
                                <ul style="margin:6px 0 0 18px; padding:0;">
                                    @foreach ($blockers as $b)<li>{{ $b }}</li>@endforeach
                                </ul>
                            </div>
                        @endif
                        @if (! $isCompleted)
                            <form action="{{ route($portal . '.trainings.complete', $training) }}" method="POST"
                                  onsubmit="return confirm('Mark this training as completed?');">
                                @csrf
                                <button type="submit" class="tl-btn success block" {{ count($blockers) ? 'disabled style=opacity:.55;cursor:not-allowed;' : '' }}>
                                    <i class="bi bi-check2-circle"></i> Complete Training
                                </button>
                            </form>
                        @else
                            <div class="tl-completed-note">
                                <i class="bi bi-check-circle-fill"></i> Training Completed
                            </div>
                        @endif

                        <a href="{{ route($portal . '.trainings.my-trainings') }}" class="tl-btn outline block">
                            <i class="bi bi-arrow-left"></i> Back to My Trainings
                        </a>
                    </div>

                </div>
            </div>

            {{-- FEEDBACK --}}
            @if ($isCompleted)
                <div class="tl-card">
                    <div class="tl-accent"></div>
                    <div class="tl-card-body tl-review">
                        <h2 class="tl-h">Rate this training</h2>
                        @if (!empty($review))
                            <p class="text-muted" style="font-size:13px;">You rated this {{ $review->rating }}/5. Thank you! You can update your feedback below.</p>
                        @endif
                        <form action="{{ route($portal . '.trainings.review', $training) }}" method="POST">
                            @csrf
                            @foreach (['rating' => 'Overall rating', 'content_rating' => 'Content quality', 'mentor_rating' => 'Mentor teaching', 'usefulness_rating' => 'Usefulness'] as $f => $label)
                                <label>{{ $label }}</label>
                                <select name="{{ $f }}" {{ $f === 'rating' ? 'required' : '' }}>
                                    <option value="">{{ $f === 'rating' ? 'Select' : 'Skip' }}</option>
                                    @for ($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" {{ (int) old($f, $review->{$f} ?? 0) === $i ? 'selected' : '' }}>{{ $i }} / 5</option>
                                    @endfor
                                </select>
                            @endforeach
                            <label>Comments</label>
                            <textarea name="comment" rows="3" maxlength="2000">{{ old('comment', $review->comment ?? '') }}</textarea>
                            <button type="submit" class="tl-btn primary block">Submit feedback</button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- RESOURCES --}}
            @if ($training->resources->count())
                <div class="tl-card">
                    <div class="tl-accent"></div>
                    <div class="tl-card-body">
                        <h2 class="tl-h">
                            <span class="tl-h-icon orange"><i class="bi bi-folder-fill"></i></span>
                            Additional Resources
                        </h2>

                        @foreach ($training->resources as $resource)
                            <a href="{{ $resource->file_path ? asset('storage/' . $resource->file_path) : $resource->external_url }}" target="_blank" rel="noopener" class="tl-res">
                                <span class="tl-res-icon">
                                    <i class="bi {{ $resource->type === 'pdf' ? 'bi-file-earmark-pdf-fill' : ($resource->type === 'link' ? 'bi-link-45deg' : 'bi-file-earmark-text-fill') }}"></i>
                                </span>
                                <span class="tl-res-name">{{ $resource->title }}</span>
                                <i class="bi {{ $resource->type === 'link' ? 'bi-box-arrow-up-right' : 'bi-download' }}"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </aside>

    </div>

</div>
</div>

@endsection