
{{-- resources/views/employees/trainings/my-trainings.blade.php --}}
@extends('layouts.app')

@php
    $portal = 'employee';
@endphp

@section('title', 'My Trainings')

@section('content')

<style>
    .mt-page {
        --mt-primary: #3376F2;
        --mt-primary-dark: #245ED1;
        --mt-green: #16A34A;
        --mt-bg: #F5F7FB;
        --mt-text: #172033;
        --mt-muted: #667085;
        --mt-border: #E6EAF0;
        --mt-shadow: 0 5px 20px rgba(23, 32, 51, .045);

        min-height: 100vh;
        padding: 28px 24px 50px;
        background: var(--mt-bg);
        color: var(--mt-text);
        overflow-x: hidden;
        -webkit-text-size-adjust: 100%;
    }

    .mt-page *,
    .mt-page *::before,
    .mt-page *::after {
        box-sizing: border-box;
    }

    .mt-wrap {
        width: 100%;
        max-width: 1320px;
        margin: 0 auto;
    }

    /* Alerts */
    .mt-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .mt-alert.success {
        color: #16764C;
        background: #EAF9F1;
        border: 1px solid #CBEEDC;
    }

    .mt-alert.error {
        color: #B42318;
        background: #FEF3F2;
        border: 1px solid #FECDCA;
    }

    /* Header */
    .mt-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        padding: 30px 34px;
        margin-bottom: 30px;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--mt-border);
        border-radius: 17px;
        box-shadow: var(--mt-shadow);
    }

    .mt-header::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        right: -120px;
        top: -170px;
        border-radius: 50%;
        background: rgba(51, 118, 242, .07);
        pointer-events: none;
    }

    .mt-header-main {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .mt-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        margin-bottom: 13px;
        color: var(--mt-primary);
        background: #EEF4FF;
        border: 1px solid #DCE8FF;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .35px;
        text-transform: uppercase;
    }

    .mt-title {
        margin: 0 0 9px;
        color: var(--mt-text);
        font-size: 29px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -.6px;
    }

    .mt-title span {
        color: var(--mt-primary);
    }

    .mt-sub {
        max-width: 560px;
        margin: 0;
        color: var(--mt-muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .mt-header-side {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 13px;
        flex-shrink: 0;
    }

    .mt-count {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 165px;
        padding: 11px 14px;
        background: #F8FAFD;
        border: 1px solid var(--mt-border);
        border-radius: 11px;
    }

    .mt-count-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        color: var(--mt-primary);
        background: #EAF1FF;
        border-radius: 9px;
        font-size: 17px;
    }

    .mt-count strong {
        display: block;
        color: var(--mt-text);
        font-size: 21px;
        font-weight: 800;
        line-height: 1.2;
    }

    .mt-count span:last-child {
        display: block;
        margin-top: 3px;
        color: var(--mt-muted);
        font-size: 11.5px;
    }

    /* Buttons */
    .mt-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 17px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        white-space: nowrap;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease, color .2s ease, transform .2s ease;
    }

    .mt-btn.primary {
        color: #fff !important;
        background: var(--mt-primary);
        border-color: var(--mt-primary);
        box-shadow: 0 3px 8px rgba(51, 118, 242, .15);
    }

    .mt-btn.primary:hover {
        color: #fff !important;
        background: var(--mt-primary-dark);
        border-color: var(--mt-primary-dark);
        transform: translateY(-1px);
    }

    .mt-btn.outline {
        color: #344054 !important;
        background: #fff;
        border-color: #D9E0EA;
    }

    .mt-btn.outline:hover {
        color: var(--mt-primary) !important;
        background: #F5F8FF;
        border-color: var(--mt-primary);
    }

    .mt-btn.success {
        color: #fff !important;
        background: var(--mt-green);
        border-color: var(--mt-green);
    }

    .mt-btn.success:hover {
        color: #fff !important;
        background: #12853D;
        border-color: #12853D;
        transform: translateY(-1px);
    }

    /* Centered Enrolled Trainings section */
    .mt-section-head {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        margin: 0 auto 20px;
        text-align: center;
    }

    .mt-section-title {
        margin: 0;
        color: var(--mt-text);
        font-size: 21px;
        font-weight: 800;
        line-height: 1.4;
    }

    .mt-section-sub {
        margin: 0;
        color: var(--mt-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    /* Centered Filters */
    .mt-filters {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 9px;
        width: 100%;
        margin: 0 auto 25px;
    }

    .mt-filter {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 0 14px;
        color: #475467 !important;
        background: #fff;
        border: 1px solid #E0E5ED;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 650;
        text-decoration: none !important;
        transition: .2s ease;
    }

    .mt-filter:hover {
        color: var(--mt-primary) !important;
        border-color: #B9D0FF;
        background: #F7FAFF;
    }

    .mt-filter.active {
        color: #fff !important;
        background: var(--mt-primary);
        border-color: var(--mt-primary);
    }

    .mt-filter em {
        min-width: 20px;
        padding: 2px 5px;
        color: inherit;
        background: rgba(128, 128, 128, .10);
        border-radius: 5px;
        font-size: 10.5px;
        font-style: normal;
        text-align: center;
    }

    .mt-filter.active em {
        background: rgba(255, 255, 255, .18);
    }

    /* Training grid */
    .mt-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .mt-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--mt-border);
        border-radius: 13px;
        box-shadow: 0 2px 8px rgba(23, 32, 51, .025);
        transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }

    .mt-card:hover {
        border-color: #D2DFF8;
        box-shadow: 0 9px 24px rgba(31, 65, 114, .075);
        transform: translateY(-2px);
    }

    .mt-thumb-wrap {
        position: relative;
        height: 178px;
        overflow: hidden;
        background: #EDF2F8;
    }

    .mt-thumb {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .mt-card:hover .mt-thumb {
        transform: scale(1.025);
    }

    .mt-status {
        position: absolute;
        top: 12px;
        left: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        color: var(--mt-primary);
        background: rgba(255, 255, 255, .96);
        border: 1px solid rgba(230, 234, 240, .8);
        border-radius: 6px;
        box-shadow: 0 2px 7px rgba(23, 32, 51, .08);
        font-size: 10.5px;
        font-weight: 750;
        letter-spacing: .15px;
        text-transform: capitalize;
    }

    .mt-status.completed {
        color: #15803D;
    }

    .mt-status.enrolled {
        color: #B7791F;
    }

    .mt-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 18px;
    }

    .mt-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 11px;
    }

    .mt-chip {
        display: inline-flex;
        align-items: center;
        min-height: 23px;
        padding: 3px 8px;
        color: #475467;
        background: #F3F5F8;
        border: 1px solid #EBEEF3;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 650;
        line-height: 1.3;
    }

    .mt-card-title {
        display: -webkit-box;
        min-height: 45px;
        margin: 0 0 12px;
        overflow: hidden;
        color: var(--mt-text);
        font-size: 16px;
        font-weight: 750;
        line-height: 1.45;
        word-break: break-word;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    .mt-mentor {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        margin-bottom: 18px;
    }

    .mt-mentor-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        color: #fff;
        background: linear-gradient(135deg, #3376F2, #6D8FF5);
        border-radius: 50%;
        font-size: 11px;
        font-weight: 800;
    }

    .mt-mentor span:last-child {
        min-width: 0;
        overflow: hidden;
        color: var(--mt-muted);
        font-size: 12.5px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Progress */
    .mt-progress-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 7px;
    }

    .mt-progress-top span {
        color: var(--mt-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .mt-progress-top strong {
        color: var(--mt-primary);
        font-size: 13px;
        font-weight: 800;
    }

    .mt-progress-top.done strong {
        color: var(--mt-green);
    }

    .mt-sessions {
        margin: -1px 0 8px;
        color: #7A8494;
        font-size: 11.5px;
    }

    .mt-bar {
        height: 7px;
        margin-bottom: 19px;
        overflow: hidden;
        background: #EAF0F8;
        border-radius: 99px;
    }

    .mt-bar > div {
        height: 100%;
        background: var(--mt-primary);
        border-radius: 99px;
        transition: width .3s ease;
    }

    .mt-bar.done > div {
        background: var(--mt-green);
    }

    /* Card actions */
    .mt-actions {
        display: flex;
        gap: 9px;
        margin-top: auto;
    }

    .mt-actions .mt-btn {
        flex: 1;
        min-width: 0;
        min-height: 41px;
        padding: 0 10px;
        font-size: 12px;
    }

    /* Empty state */
    .mt-empty {
        padding: 58px 20px;
        background: #fff;
        border: 1px solid var(--mt-border);
        border-radius: 14px;
        box-shadow: var(--mt-shadow);
        text-align: center;
    }

    .mt-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto 17px;
        color: var(--mt-primary);
        background: #EEF4FF;
        border-radius: 16px;
        font-size: 25px;
    }

    .mt-empty h5 {
        margin: 0 0 8px;
        color: var(--mt-text);
        font-size: 18px;
        font-weight: 800;
    }

    .mt-empty p {
        max-width: 430px;
        margin: 0 auto 20px;
        color: var(--mt-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    /* Pagination */
    .mt-pagination {
        display: flex;
        justify-content: center;
        margin-top: 27px;
        overflow-x: auto;
    }

    .mt-pagination .pagination {
        flex-wrap: wrap;
        justify-content: center;
        margin-bottom: 0;
        gap: 4px;
    }

    .mt-pagination .page-link {
        color: var(--mt-primary);
        border: 1px solid #E0E6F0;
        border-radius: 7px !important;
        font-size: 12.5px;
        box-shadow: none;
    }

    .mt-pagination .page-link:hover {
        color: var(--mt-primary-dark);
        background: #F0F5FF;
        border-color: #C9D9FA;
    }

    .mt-pagination .page-item.active .page-link {
        color: #fff;
        background: var(--mt-primary);
        border-color: var(--mt-primary);
    }

    /* Responsive */
    @media (max-width: 1100px) {
        .mt-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mt-header {
            padding: 27px;
        }
    }

    @media (max-width: 768px) {
        .mt-page {
            padding: 18px 14px 35px;
        }

        .mt-header {
            flex-direction: column;
            align-items: stretch;
            gap: 20px;
            padding: 23px 21px;
            margin-bottom: 24px;
        }

        .mt-header-side {
            flex-wrap: wrap;
        }

        .mt-count {
            flex: 1;
        }

        .mt-header-side > .mt-btn {
            flex: 1;
        }

        .mt-title {
            font-size: 25px;
        }

        .mt-grid {
            gap: 15px;
        }

        .mt-thumb-wrap {
            height: 165px;
        }

        .mt-card:hover,
        .mt-card:hover .mt-thumb {
            transform: none;
        }
    }

    @media (max-width: 600px) {
        .mt-grid {
            grid-template-columns: 1fr;
        }

        .mt-thumb-wrap {
            height: 190px;
        }

        .mt-body {
            padding: 17px;
        }

        .mt-card-title {
            min-height: auto;
        }
    }

    @media (max-width: 480px) {
        .mt-page {
            padding: 14px 10px 28px;
        }

        .mt-header {
            padding: 20px 16px;
            border-radius: 13px;
        }

        .mt-title {
            font-size: 23px;
        }

        .mt-sub {
            font-size: 13px;
        }

        .mt-header-side {
            flex-direction: column;
            align-items: stretch;
        }

        .mt-count,
        .mt-header-side > .mt-btn {
            width: 100%;
        }

        .mt-section-title {
            font-size: 19px;
        }

        .mt-filters {
            gap: 7px;
        }

        .mt-filter {
            min-height: 35px;
            padding: 0 10px;
            font-size: 11.5px;
        }

        .mt-actions .mt-btn {
            min-height: 43px;
        }

        .mt-pagination {
            justify-content: flex-start;
        }

        .mt-pagination .pagination {
            flex-wrap: nowrap;
            white-space: nowrap;
        }
    }
</style>

<div class="mt-page">
    <div class="mt-wrap">

        {{-- Alerts --}}
        @if (session('success'))
            <div class="mt-alert success">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mt-alert error">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Page Header --}}
        <header class="mt-header">
            <div class="mt-header-main">
                <div class="mt-label">
                    <i class="bi bi-journal-bookmark-fill"></i>
                    My Learning
                </div>

                <h1 class="mt-title">
                    My <span>Trainings</span>
                </h1>

                <p class="mt-sub">
                    Continue your learning journey, monitor your progress and earn
                    certificates by completing your enrolled trainings.
                </p>
            </div>

            <div class="mt-header-side">
                <div class="mt-count">
                    <span class="mt-count-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </span>

                    <div>
                        <strong>{{ $enrollments->total() }}</strong>
                        <span>
                            Enrolled {{ \Illuminate\Support\Str::plural('Training', $enrollments->total()) }}
                        </span>
                    </div>
                </div>

                <a href="{{ route($portal . '.trainings.index') }}" class="mt-btn primary">
                    <i class="bi bi-search"></i>
                    Browse Trainings
                </a>
            </div>
        </header>

        {{-- Training Section --}}
        <section>

            {{-- Centered Heading --}}
            <div class="mt-section-head">
                <h2 class="mt-section-title">Enrolled Trainings</h2>
                <p class="mt-section-sub">
                    Manage your learning and continue from where you stopped.
                </p>
            </div>

            {{-- Centered Filters --}}
            <nav class="mt-filters" aria-label="Filter trainings">
                @foreach ([
                    'all' => 'All',
                    'not_started' => 'Not Started',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed'
                ] as $key => $label)
                    <a
                        href="{{ route($portal . '.trainings.my-trainings', ['filter' => $key]) }}"
                        class="mt-filter {{ $filter === $key ? 'active' : '' }}"
                        @if ($filter === $key) aria-current="page" @endif
                    >
                        {{ $label }}
                        <em>{{ $counts[$key] ?? 0 }}</em>
                    </a>
                @endforeach
            </nav>

            {{-- Training Cards --}}
            @if ($enrollments->count())

                <div class="mt-grid">

                    @foreach ($enrollments as $enrollment)

                        @continue(! $enrollment->training)

                        @php
                            $training = $enrollment->training;
                            $progress = max(0, min(100, (int) $enrollment->progress));
                            $isCompleted = $enrollment->status === 'completed';
                            $mentorName = $training->mentor->name ?? 'Mentor';
                            $statusText = ucfirst(str_replace('_', ' ', $enrollment->status));

                            $totalSess = $training->modules->sum(fn ($m) => $m->sessions->count());
                            $doneSess = $isCompleted
                                ? $totalSess
                                : (int) ($doneCounts[$enrollment->id] ?? 0);

                            $displayProgress = $isCompleted ? 100 : $progress;
                        @endphp

                        <article class="mt-card">

                            <div class="mt-thumb-wrap">
                                <img
                                    src="{{ $training->thumbnail_url }}"
                                    class="mt-thumb"
                                    alt="{{ $training->title }}"
                                    loading="lazy"
                                >

                                <span class="mt-status {{ $isCompleted ? 'completed' : ($enrollment->status === 'enrolled' ? 'enrolled' : '') }}">
                                    <i class="bi {{ $isCompleted ? 'bi-check-circle-fill' : ($enrollment->status === 'enrolled' ? 'bi-bookmark-star-fill' : 'bi-play-circle-fill') }}"></i>
                                    {{ $statusText }}
                                </span>
                            </div>

                            <div class="mt-body">

                                <div class="mt-chips">
                                    @if ($training->level)
                                        <span class="mt-chip">
                                            <i class="bi bi-bar-chart-line me-1"></i>
                                            {{ ucfirst($training->level) }}
                                        </span>
                                    @endif

                                    @if ($training->category)
                                        <span class="mt-chip">
                                            {{ $training->category }}
                                        </span>
                                    @endif

                                    @if ($training->duration)
                                        <span class="mt-chip">
                                            <i class="bi bi-clock me-1"></i>
                                            {{ $training->duration }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-card-title">
                                    {{ $training->title }}
                                </h3>

                                <div class="mt-mentor">
                                    <span class="mt-mentor-avatar">
                                        {{ strtoupper(mb_substr($mentorName, 0, 1)) }}
                                    </span>
                                    <span>by {{ $mentorName }}</span>
                                </div>

                                <div class="mt-progress-top {{ $isCompleted ? 'done' : '' }}">
                                    <span>
                                        {{ $isCompleted ? 'Training Completed' : 'Learning Progress' }}
                                    </span>
                                    <strong>{{ $displayProgress }}%</strong>
                                </div>

                                @if ($totalSess)
                                    <div class="mt-sessions">
                                        {{ $doneSess }} of {{ $totalSess }} sessions completed
                                    </div>
                                @endif

                                <div class="mt-bar {{ $isCompleted ? 'done' : '' }}">
                                    <div style="width: {{ $displayProgress }}%;"></div>
                                </div>

                                <div class="mt-actions">

                                    @if (! $isCompleted)

                                        <a
                                            href="{{ route($portal . '.trainings.learn', $training) }}"
                                            class="mt-btn primary"
                                        >
                                            <i class="bi bi-play-circle-fill"></i>
                                            {{ $progress > 0 ? 'Continue Learning' : 'Start Learning' }}
                                        </a>

                                    @else

                                        <a
                                            href="{{ route($portal . '.trainings.learn', $training) }}"
                                            class="mt-btn outline"
                                        >
                                            <i class="bi bi-arrow-repeat"></i>
                                            Review
                                        </a>

                                        @if ($enrollment->certificate)
                                            <a
                                                href="{{ route($portal . '.trainings.certificate', $training) }}"
                                                class="mt-btn success"
                                            >
                                                <i class="bi bi-patch-check-fill"></i>
                                                Certificate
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
                    <div class="mt-empty-icon">
                        <i class="bi bi-journal-x"></i>
                    </div>

                    <h5>
                        @if ($filter !== 'all')
                            No {{ str_replace('_', ' ', $filter) }} Trainings
                        @else
                            No Trainings Yet
                        @endif
                    </h5>

                    <p>
                        You haven't enrolled in any trainings here yet.
                        Browse the training catalogue and find opportunities to build your skills.
                    </p>

                    <a href="{{ route($portal . '.trainings.index') }}" class="mt-btn primary">
                        <i class="bi bi-grid-fill"></i>
                        Browse Trainings
                    </a>
                </div>

            @endif

        </section>

        {{-- Pagination --}}
        @if ($enrollments->hasPages())
            <div class="mt-pagination">
                {{ $enrollments->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
