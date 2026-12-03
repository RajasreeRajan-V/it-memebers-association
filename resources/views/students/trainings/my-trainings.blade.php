{{-- resources/views/students/trainings/my-trainings.blade.php --}}
@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', 'My Trainings')

@section('content')

<style>
    :root {
        --mt-primary: #3376F2;
        --mt-primary-dark: #245ED1;
        --mt-purple: #7C4DFF;
        --mt-green: #16A34A;
        --mt-orange: #F59E0B;
        --mt-bg: #F6F8FC;
        --mt-text: #172033;
        --mt-muted: #667085;
        --mt-border: #E5EAF2;
        --mt-shadow: 0 8px 28px rgba(31, 41, 55, 0.07);
    }

    .mt-page,
    .mt-page * { box-sizing: border-box; -webkit-text-size-adjust: 100%; }

    .mt-page {
        background: var(--mt-bg);
        min-height: 100vh;
        padding: 25px 28px 50px;
        overflow-x: hidden;
        color: var(--mt-text);
    }

    .mt-wrap { max-width: 1320px; margin: 0 auto; }

    /* alerts */
    .mt-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 13px 16px; border-radius: 12px; margin-bottom: 16px;
        font-size: 14px; font-weight: 600;
    }
    .mt-alert.success { background: #EAF9F1; color: #16764C; border: 1px solid #CBEEDC; }
    .mt-alert.error   { background: #FEF3F2; color: #B42318; border: 1px solid #FECDCA; }

    /* header */
    .mt-header {
        position: relative; overflow: hidden;
        background: #fff; border: 1px solid var(--mt-border);
        border-radius: 22px; box-shadow: var(--mt-shadow);
        padding: 32px 36px; margin-bottom: 26px;
        display: flex; align-items: center; justify-content: space-between; gap: 24px;
    }
    .mt-header::after {
        content: ""; position: absolute; width: 320px; height: 320px;
        right: -110px; top: -150px; border-radius: 50%;
        background: rgba(143,180,255,.25); pointer-events: none;
    }
    .mt-header-main { position: relative; z-index: 2; min-width: 0; }

    .mt-label {
        display: inline-flex; align-items: center; gap: 7px;
        background: #EAF1FF; color: var(--mt-primary); border: 1px solid #D9E6FF;
        padding: 6px 14px; border-radius: 999px;
        font-size: 12px; font-weight: 700; margin-bottom: 14px;
    }
    .mt-title {
        font-size: 32px; line-height: 1.2; font-weight: 800;
        letter-spacing: -.5px; margin: 0 0 8px;
    }
    .mt-title span {
        background: linear-gradient(90deg, var(--mt-primary), var(--mt-purple));
        -webkit-background-clip: text; background-clip: text; color: transparent;
    }
    .mt-sub { margin: 0; font-size: 14.5px; color: var(--mt-muted); line-height: 1.7; max-width: 520px; }

    .mt-header-side { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; flex-shrink: 0; }
    .mt-count {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 18px; border-radius: 14px; background: #F8FAFE; border: 1px solid #E6ECF7;
    }
    .mt-count-icon {
        width: 40px; height: 40px; border-radius: 11px; background: #EAF1FF; color: var(--mt-primary);
        display: flex; align-items: center; justify-content: center; font-size: 18px;
    }
    .mt-count strong { display: block; font-size: 22px; font-weight: 800; line-height: 1; }
    .mt-count span { font-size: 12px; color: var(--mt-muted); }

    .mt-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        height: 42px; padding: 0 18px; border-radius: 10px; border: 1.5px solid transparent;
        font-family: inherit; font-size: 13.5px; font-weight: 700;
        text-decoration: none; transition: .2s ease; white-space: nowrap; cursor: pointer;
    }
    .mt-btn.primary { background: var(--mt-primary); color: #fff !important; box-shadow: 0 6px 16px rgba(51,118,242,.22); }
    .mt-btn.primary:hover { background: var(--mt-primary-dark); transform: translateY(-1px); }
    .mt-btn.outline { background: #fff; color: var(--mt-text) !important; border-color: #D1D9E6; }
    .mt-btn.outline:hover { border-color: var(--mt-primary); color: var(--mt-primary) !important; }
    .mt-btn.success { background: var(--mt-green); color: #fff !important; box-shadow: 0 6px 16px rgba(22,163,74,.2); }
    .mt-btn.success:hover { background: #12853D; transform: translateY(-1px); }

    /* section header */
    .mt-section-head { margin: 0 0 16px; }
    .mt-section-title { font-size: 20px; font-weight: 800; margin: 0; }
    .mt-section-sub { font-size: 13px; color: var(--mt-muted); margin-top: 4px; }

    /* grid + card */
    .mt-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }

    .mt-card {
        display: flex; flex-direction: column; min-width: 0;
        background: #fff; border: 1px solid var(--mt-border);
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 3px 12px rgba(25,45,80,.03); transition: .2s ease;
    }
    .mt-card:hover {
        transform: translateY(-3px); border-color: #D5E1FA;
        box-shadow: 0 12px 30px rgba(31,65,114,.09);
    }

    .mt-thumb-wrap { position: relative; height: 170px; background: #F1F5F9; }
    .mt-thumb { width: 100%; height: 100%; object-fit: cover; display: block; }

    .mt-status {
        position: absolute; top: 12px; left: 12px;
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 999px;
        background: rgba(255,255,255,.96); color: var(--mt-primary);
        font-size: 11px; font-weight: 700; letter-spacing: .3px;
        box-shadow: 0 4px 12px rgba(23,32,51,.12);
    }
    .mt-status.completed { color: var(--mt-green); }
    .mt-status.enrolled  { color: var(--mt-orange); }

    .mt-body { display: flex; flex: 1; flex-direction: column; padding: 18px; }

    .mt-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .mt-chip {
        display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px;
        background: #EFF6FF; color: var(--mt-primary);
        font-size: 9.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
    }

    .mt-card-title {
        margin: 0 0 8px; font-size: 16px; line-height: 1.4; font-weight: 800;
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;
        overflow: hidden; word-break: break-word;
    }

    .mt-mentor { display: flex; align-items: center; gap: 9px; margin-bottom: 16px; }
    .mt-mentor-avatar {
        width: 26px; height: 26px; border-radius: 50%;
        background: linear-gradient(135deg, var(--mt-primary), var(--mt-purple));
        color: #fff; display: flex; align-items: center; justify-content: center;
        font-size: 11px; font-weight: 800; flex-shrink: 0;
    }
    .mt-mentor span { font-size: 12.5px; color: var(--mt-muted); min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

    .mt-progress-top { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 7px; }
    .mt-progress-top span { font-size: 12px; color: var(--mt-muted); font-weight: 600; }
    .mt-progress-top strong { font-size: 14px; font-weight: 800; color: var(--mt-primary); }
    .mt-bar { height: 8px; border-radius: 99px; background: #EAF0FB; overflow: hidden; margin-bottom: 18px; }
    .mt-bar div { height: 100%; border-radius: 99px; background: linear-gradient(90deg, var(--mt-primary), var(--mt-purple)); }
    .mt-bar.done div { background: var(--mt-green); }
    .mt-progress-top.done strong { color: var(--mt-green); }

    .mt-actions {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
    }
    .mt-actions .mt-btn {
        flex: 1 1 0;
        min-width: 0;
        height: 40px;
        font-size: 13px;
        padding: 0 12px;
        gap: 6px;
        border-radius: 10px;
    }

    /* empty */
    .mt-empty {
        background: #fff; border: 1px solid var(--mt-border); border-radius: 18px;
        padding: 55px 20px; text-align: center; box-shadow: var(--mt-shadow);
    }
    .mt-empty-icon {
        width: 66px; height: 66px; border-radius: 50%; margin: 0 auto 16px;
        background: #EEF4FF; color: var(--mt-primary);
        display: flex; align-items: center; justify-content: center; font-size: 28px;
    }
    .mt-empty h5 { font-size: 18px; font-weight: 800; margin: 0 0 7px; }
    .mt-empty p { font-size: 13.5px; color: var(--mt-muted); margin: 0 0 20px; }

    /* pagination */
    .mt-pagination { margin-top: 28px; display: flex; justify-content: center; overflow-x: auto; }
    .mt-pagination .pagination { margin-bottom: 0; flex-wrap: wrap; justify-content: center; }
    .mt-pagination .page-link {
        border: 1px solid #E0E6F0; color: var(--mt-primary);
        border-radius: 7px; margin: 0 3px; font-size: 13px;
    }
    .mt-pagination .page-item.active .page-link {
        background: var(--mt-primary); border-color: var(--mt-primary); color: #fff;
    }

    /* responsive */
    @media (max-width: 1100px) {
        .mt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {
        .mt-page { padding: 16px 12px 32px; }
        .mt-header { padding: 22px 18px; border-radius: 18px; flex-direction: column; align-items: stretch; margin-bottom: 20px; gap: 16px; }
        .mt-title { font-size: 25px; }
        .mt-header-side { flex-direction: column; align-items: stretch; gap: 10px; }
        .mt-count { justify-content: center; }
        .mt-btn:hover { transform: none; }
        .mt-card:hover { transform: none; }
        .mt-grid { gap: 16px; }
        .mt-thumb-wrap { height: 175px; }
        .mt-actions { gap: 8px; }
        .mt-actions .mt-btn { height: 39px; font-size: 12.8px; padding: 0 10px; gap: 6px; }
        .mt-pagination { justify-content: flex-start; }
        .mt-pagination .pagination { flex-wrap: nowrap; white-space: nowrap; }
    }

    @media (max-width: 600px) {
        .mt-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {
        .mt-page { padding: 14px 10px 28px; }
        .mt-header { padding: 18px 14px; border-radius: 16px; }
        .mt-title { font-size: 22px; }
        .mt-sub { font-size: 13px; }
        .mt-header-side .mt-btn { height: 40px; font-size: 13px; }
        .mt-body { padding: 14px; }
        .mt-card-title { font-size: 15px; }
        .mt-actions { gap: 7px; flex-direction: row; }
        .mt-actions .mt-btn {
            height: 38px;
            font-size: 12.5px;
            padding: 0 8px;
            gap: 5px;
            border-radius: 9px;
        }
        .mt-filters { gap: 6px; margin: 0 0 14px; }
        .mt-filter { padding: 6px 12px; font-size: 12px; }
    }

    @media (max-width: 360px) {
        .mt-page { padding: 12px 8px 24px; }
        .mt-body { padding: 12px; }
        .mt-actions { gap: 5px; }
        .mt-actions .mt-btn {
            height: 37px;
            font-size: 11.8px;
            padding: 0 6px;
            gap: 4px;
            border-radius: 8px;
        }
    }

    .mt-filters { display:flex; gap:8px; flex-wrap:wrap; margin:0 0 18px; }
    .mt-filter { padding:8px 14px; border-radius:999px; border:1px solid #DDE3EC; background:#fff; color:#4B5563 !important; font-size:13px; font-weight:700; text-decoration:none !important; }
    .mt-filter.active { background:#3376F2; border-color:#3376F2; color:#fff !important; }
    .mt-filter em { font-style:normal; opacity:.75; margin-left:4px; }
    .mt-sessions { font-size:12.5px; color:#6B7280; margin:-4px 0 8px; }
</style>

<div class="mt-page">
<div class="mt-wrap">

    @if (session('success'))
        <div class="mt-alert success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="mt-alert error"><i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}</div>
    @endif

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="mt-header">

        <div class="mt-header-main">
            <div class="mt-label"><i class="bi bi-journal-bookmark-fill"></i> My Learning</div>

            <h1 class="mt-title">My <span>Trainings</span></h1>

            <p class="mt-sub">
                Continue where you left off, track your progress and collect
                certificates for the trainings you complete.
            </p>
        </div>

        <div class="mt-header-side">
            <div class="mt-count">
                <span class="mt-count-icon"><i class="bi bi-mortarboard-fill"></i></span>
                <div>
                    <strong>{{ $enrollments->total() }}</strong>
                    <span>Enrolled {{ \Illuminate\Support\Str::plural('Training', $enrollments->total()) }}</span>
                </div>
            </div>

            <a href="{{ route($portal . '.trainings.index') }}" class="mt-btn primary">
                <i class="bi bi-search"></i> Browse Trainings
            </a>
        </div>

    </div>


    {{-- =====================================================
         TRAININGS
    ====================================================== --}}
    <div class="mt-section-head">
        <h2 class="mt-section-title">Enrolled Trainings</h2>
        <div class="mt-section-sub">Pick a training to continue learning</div>
    </div>

    <div class="mt-filters">
        @foreach (['all' => 'All', 'not_started' => 'Not Started', 'in_progress' => 'In Progress', 'completed' => 'Completed'] as $key => $label)
            <a href="{{ route($portal . '.trainings.my-trainings', ['filter' => $key]) }}" class="mt-filter {{ $filter === $key ? 'active' : '' }}">
                {{ $label }}<em>{{ $counts[$key] ?? 0 }}</em>
            </a>
        @endforeach
    </div>

    @if ($enrollments->count())

        <div class="mt-grid">

            @foreach ($enrollments as $enrollment)

                @continue(! $enrollment->training)

                @php
                    $training    = $enrollment->training;
                    $progress    = max(0, min(100, (int) $enrollment->progress));
                    $isCompleted = $enrollment->status === 'completed';
                    $mentorName  = $training->mentor->name ?? 'Mentor';
                    $statusText  = ucfirst(str_replace('_', ' ', $enrollment->status));
                @endphp

                <article class="mt-card">

                    <div class="mt-thumb-wrap">
                        <img loading="lazy" decoding="async" src="{{ $training->thumbnail_url }}" class="mt-thumb" alt="{{ $training->title }}">

                        <span class="mt-status {{ $isCompleted ? 'completed' : ($enrollment->status === 'enrolled' ? 'enrolled' : '') }}">
                            <i class="bi {{ $isCompleted ? 'bi-check-circle-fill' : ($enrollment->status === 'enrolled' ? 'bi-bookmark-star-fill' : 'bi-play-circle-fill') }}"></i>
                            {{ $statusText }}
                        </span>
                    </div>

                    <div class="mt-body">

                        <div class="mt-chips">
                            @if ($training->level)
                                <span class="mt-chip">{{ ucfirst($training->level) }}</span>
                            @endif
                            @if ($training->category)
                                <span class="mt-chip">{{ $training->category }}</span>
                            @endif
                            @if ($training->duration)
                                <span class="mt-chip">{{ $training->duration }}</span>
                            @endif
                        </div>

                        <h3 class="mt-card-title">{{ $training->title }}</h3>

                        <div class="mt-mentor">
                            <span class="mt-mentor-avatar">{{ strtoupper(mb_substr($mentorName, 0, 1)) }}</span>
                            <span>by {{ $mentorName }}</span>
                        </div>

                        <div class="mt-progress-top {{ $isCompleted ? 'done' : '' }}">
                            <span>{{ $isCompleted ? 'Completed' : 'Progress' }}</span>
                            <strong>{{ $isCompleted ? 100 : $progress }}%</strong>
                        </div>
                        @php
                            $totalSess = $training->modules->sum(fn ($m) => $m->sessions->count());
                            $doneSess  = $isCompleted ? $totalSess : (int) ($doneCounts[$enrollment->id] ?? 0);
                        @endphp
                        @if ($totalSess)
                            <div class="mt-sessions">{{ $doneSess }} of {{ $totalSess }} sessions completed</div>
                        @endif
                        <div class="mt-bar {{ $isCompleted ? 'done' : '' }}">
                            <div style="width: {{ $isCompleted ? 100 : $progress }}%;"></div>
                        </div>

                        <div class="mt-actions">
                            @if (! $isCompleted)

                                <a href="{{ route($portal . '.trainings.learn', $training) }}" class="mt-btn primary">
                                    <i class="bi bi-play-circle-fill"></i>
                                    {{ $progress > 0 ? 'Continue' : 'Start' }}
                                </a>

                            @else

                                <a href="{{ route($portal . '.trainings.learn', $training) }}" class="mt-btn outline">
                                    <i class="bi bi-arrow-repeat"></i> Review
                                </a>

                                @if ($enrollment->certificate)
                                    <a href="{{ route($portal . '.trainings.certificate', $training) }}" class="mt-btn success">
                                        <i class="bi bi-patch-check-fill"></i> Certificate
                                    </a>
                                @endif

                            @endif
                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div class="mt-empty">
            <div class="mt-empty-icon"><i class="bi bi-journal-x"></i></div>
            <h5>No Trainings Yet</h5>
            <p>You haven't enrolled in any trainings yet. Browse the catalogue and start learning.</p>
            <a href="{{ route($portal . '.trainings.index') }}" class="mt-btn primary">
                <i class="bi bi-grid-fill"></i> Browse Trainings
            </a>
        </div>

    @endif


    {{-- PAGINATION --}}
    @if ($enrollments->hasPages())
        <div class="mt-pagination">
            {{ $enrollments->links() }}
        </div>
    @endif

</div>
</div>

@endsection