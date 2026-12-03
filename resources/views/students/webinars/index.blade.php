@extends('layouts.app')

@php
    $portal = 'student';
@endphp

@section('title', 'Events & Webinars')

@section('content')

@php
    // An event stays visible until its END time, so students can still join while it runs.
    $isStillAvailable = fn ($event) => ! $event->has_ended;

    $visibleEvents = collect($events->items())->filter($isStillAvailable)->values();
@endphp

<style>
    :root {
        --training-primary: #3376F2;
        --training-primary-dark: #245ED1;
        --training-purple: #7C4DFF;
        --training-green: #16A34A;
        --training-amber: #B77908;
        --training-bg: #F6F8FC;
        --training-text: #172033;
        --training-muted: #667085;
        --training-border: #E5EAF2;
        --training-shadow: 0 8px 28px rgba(31, 41, 55, 0.06);
    }

    .training-page,
    .training-page * { box-sizing: border-box; -webkit-text-size-adjust: 100%; }

    .training-page { background: var(--training-bg); min-height: 100vh; padding: 25px 28px 50px; overflow-x: hidden; }

    .training-alert { margin-bottom: 16px; padding: 13px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; }
    .training-alert.ok  { background: #ECFDF5; border: 1px solid #A7F3D0; color: #047857; }
    .training-alert.err { background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C; }

    /* HERO */
    .training-hero { position: relative; overflow: hidden; margin-bottom: 22px; padding: 40px 46px; border: 1px solid #DCE7FB; border-radius: 24px; background: linear-gradient(120deg, #EAF1FF 0%, #F4F7FF 55%, #EEF3FF 100%); box-shadow: var(--training-shadow); }
    .training-hero::after { content: ""; position: absolute; right: -90px; top: 40px; width: 260px; height: 260px; border-radius: 50%; background: rgba(124, 77, 255, 0.07); z-index: 0; }
    .hero-grid { position: relative; z-index: 2; display: grid; grid-template-columns: 1fr auto 1fr; gap: 40px; align-items: center; }
    .training-label { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 18px; padding: 6px 14px; border: 1px solid #D9E6FF; border-radius: 999px; background: #fff; color: var(--training-primary); font-size: 12px; font-weight: 700; }
    .training-hero-title { margin: 0 0 14px; color: var(--training-text); font-size: 38px; line-height: 1.15; font-weight: 800; letter-spacing: -0.6px; }
    .training-hero-title span { display: block; background: linear-gradient(90deg, var(--training-primary), var(--training-purple)); -webkit-background-clip: text; background-clip: text; color: transparent; }
    .training-hero-description { max-width: 460px; margin: 0 0 24px; color: var(--training-muted); font-size: 14.5px; line-height: 1.75; }
    .training-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; }
    .training-btn-primary, .training-btn-outline { display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border: 1px solid transparent; border-radius: 10px; font-size: 13.5px; font-weight: 700; text-decoration: none; transition: .2s ease; }
    .training-btn-primary { background: var(--training-primary); color: #fff !important; box-shadow: 0 10px 22px rgba(51, 118, 242, 0.24); }
    .training-btn-primary:hover { background: var(--training-primary-dark); transform: translateY(-1px); }
    .training-btn-outline { background: #fff; border-color: #CFDCF5; color: var(--training-text) !important; }
    .training-btn-outline:hover { border-color: var(--training-primary); color: var(--training-primary) !important; }
    .training-hero-visual { position: relative; display: flex; justify-content: center; align-items: center; align-self: center; }
    .training-hero-photo { position: relative; z-index: 2; display: block; height: 220px; width: auto; max-width: 100%; border: 0; border-radius: 0; box-shadow: none; object-fit: cover; }
    .training-features { justify-self: end; display: flex; flex-direction: column; gap: 22px; }
    .training-feature { display: flex; align-items: center; gap: 14px; }
    .training-feature-icon { width: 44px; height: 44px; flex-shrink: 0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 19px; }
    .training-feature-icon.blue { background: #DDE9FF; color: var(--training-primary); }
    .training-feature-icon.purple { background: #E9E1FF; color: var(--training-purple); }
    .training-feature-icon.green { background: #D9F5E5; color: var(--training-green); }
    .training-feature-title { margin-bottom: 2px; color: var(--training-text); font-size: 13.5px; font-weight: 700; }
    .training-feature-text { color: var(--training-muted); font-size: 12px; line-height: 1.5; }

    /* STATS */
    .training-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; margin-bottom: 24px; }
    .training-stat { display: flex; align-items: center; gap: 14px; padding: 18px 20px; border: 1px solid var(--training-border); border-radius: 14px; background: #fff; box-shadow: var(--training-shadow); }
    .training-stat-icon { display: flex; align-items: center; justify-content: center; width: 46px; height: 46px; flex-shrink: 0; border-radius: 12px; background: #EAF1FF; color: var(--training-primary); font-size: 20px; }
    .training-stat-icon.purple { background: #EEE8FF; color: var(--training-purple); }
    .training-stat-icon.green  { background: #DDF5E6; color: var(--training-green); }
    .training-stat-value { margin-bottom: 3px; color: var(--training-text); font-size: 22px; line-height: 1; font-weight: 700; }
    .training-stat-label { color: var(--training-muted); font-size: 12.5px; font-weight: 500; }

    /* BODY */
    .training-body { display: grid; grid-template-columns: 260px minmax(0, 1fr); gap: 24px; align-items: start; scroll-margin-top: 80px; }

    /* SIDEBAR */
    .training-sidebar { position: sticky; top: 20px; display: flex; flex-direction: column; gap: 18px; }
    .training-filter { padding: 20px; border: 1px solid var(--training-border); border-radius: 14px; background: #fff; box-shadow: var(--training-shadow); }
    .training-filter-header { display: flex; align-items: center; justify-content: space-between; padding-bottom: 16px; border-bottom: 1px solid #EEF2F7; }
    .training-filter-title { display: flex; align-items: center; gap: 9px; margin: 0; color: var(--training-text); font-size: 15px; font-weight: 700; }
    .training-filter-title i { color: var(--training-primary); font-size: 15px; }
    .training-clear { color: var(--training-primary); font-size: 12.5px; font-weight: 600; text-decoration: none; }
    .training-clear:hover { text-decoration: underline; }
    .training-filter-section { padding: 16px 0; border-bottom: 1px solid #EEF2F7; }
    .training-filter-section:last-of-type { border-bottom: none; padding-bottom: 4px; }
    .training-filter-label { display: block; margin-bottom: 10px; color: var(--training-text); font-size: 13.5px; font-weight: 700; }
    .training-input-wrap { position: relative; }
    .training-input-wrap > i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #98A2B3; font-size: 14px; pointer-events: none; }
    .training-filter-input { display: block; width: 100%; height: 42px; margin: 0; padding: 0 12px 0 36px; border: 1px solid #DDE3EC; border-radius: 9px; outline: none; background: #fff; color: var(--training-text); font-family: inherit; font-size: 13px; transition: .2s ease; -webkit-appearance: none; appearance: none; }
    .training-filter-input::placeholder { color: #98A2B3; }
    .training-filter-input:focus { border-color: var(--training-primary); box-shadow: 0 0 0 3px rgba(51, 118, 242, .10); }
    .training-level-list { margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 3px; }
    .training-level-label { display: flex; align-items: center; gap: 11px; padding: 10px 11px; border-radius: 9px; color: #4B5563; font-size: 13px; cursor: pointer; transition: .15s ease; }
    .training-level-label:hover { background: #F6F8FC; }
    .training-level-label.active { background: #EAF1FF; color: var(--training-text); font-weight: 600; }
    .training-level-label input { flex-shrink: 0; width: 16px; height: 16px; margin: 0; accent-color: var(--training-primary); }
    .training-apply-button { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; height: 44px; margin-top: 10px; border: 0; border-radius: 10px; background: var(--training-primary); color: #fff; font-family: inherit; font-size: 13.5px; font-weight: 700; cursor: pointer; box-shadow: 0 8px 18px rgba(51, 118, 242, .22); transition: .2s ease; }
    .training-apply-button:hover { background: var(--training-primary-dark); transform: translateY(-1px); }

    /* TIPS */
    .training-tips { padding: 18px 20px; border: 1px solid #DCE7FB; border-radius: 14px; background: linear-gradient(135deg, #EAF1FF 0%, #F4F0FF 100%); }
    .training-tips-list { display: flex; flex-direction: column; gap: 11px; margin: 0; padding: 0; list-style: none; }
    .training-tips-list li { display: flex; align-items: flex-start; gap: 9px; color: var(--training-muted); font-size: 12.5px; line-height: 1.55; }
    .training-tips-list li i { flex-shrink: 0; margin-top: 2px; color: var(--training-green); font-size: 13px; }
    .training-tips-list strong { color: var(--training-text); font-weight: 600; }

    /* SECTION HEADER */
    .training-section-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin: 0 0 16px; }
    .training-section-title { margin: 0; color: var(--training-text); font-size: 19px; font-weight: 700; }
    .training-section-subtitle { margin-top: 3px; color: var(--training-muted); font-size: 12.5px; }
    .training-header-tools { display: flex; align-items: center; gap: 16px; }
    .training-showing { color: var(--training-muted); font-size: 12px; white-space: nowrap; }
    .training-sort { position: relative; display: flex; align-items: center; gap: 6px; height: 38px; margin: 0; padding: 0 12px; border: 1px solid #DDE3EC; border-radius: 9px; background: #fff; color: var(--training-muted); font-size: 12.5px; }
    .training-sort select { border: 0; outline: none; background: transparent; color: var(--training-text); font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer; padding-right: 4px; }

    /* CARDS */
    .training-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .training-card { display: flex; flex-direction: column; min-width: 0; padding: 10px 10px 12px; border: 1px solid var(--training-border); border-radius: 14px; background: #fff; box-shadow: 0 3px 12px rgba(25, 45, 80, .03); transition: .2s ease; }
    .training-card:hover { transform: translateY(-3px); border-color: #D5E1FA; box-shadow: 0 12px 30px rgba(31, 65, 114, .09); }
    .training-card-image { display: block; width: 100%; height: 130px; border-radius: 9px; object-fit: cover; object-position: center top; background: #F1F5F9; }
    .training-card-placeholder { display: flex; align-items: center; justify-content: center; width: 100%; height: 130px; border-radius: 9px; background: linear-gradient(135deg, #EAF1FF, #F3EEFF); color: var(--training-primary); font-size: 38px; }
    .training-card-content { display: flex; flex: 1; flex-direction: column; padding: 12px 4px 0; }
    .training-card-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 10px; }
    .training-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 9.5px; font-weight: 600; white-space: nowrap; }
    .training-badge.type-webinar  { background: #E4EEFF; color: #2F6BE0; }
    .training-badge.category      { background: #FFF4DD; color: var(--training-amber); }
    .training-card-title { display: -webkit-box; margin: 0 0 8px; overflow: hidden; color: var(--training-text); font-size: 14.5px; line-height: 1.4; font-weight: 700; word-break: break-word; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .training-meta { display: flex; flex: 1; flex-direction: column; gap: 6px; margin-bottom: 14px; color: #7A8394; font-size: 12px; }
    .training-meta div { display: flex; align-items: center; gap: 7px; }
    .training-meta i { flex-shrink: 0; color: var(--training-primary); font-size: 13px; }
    .training-meta strong { color: var(--training-text); font-weight: 600; }

    /* EMPTY */
    .training-empty { padding: 45px 20px; border: 1px solid var(--training-border); border-radius: 14px; background: #fff; text-align: center; }
    .training-empty-icon { display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; margin: 0 auto 15px; border-radius: 50%; background: #EEF4FF; color: var(--training-primary); font-size: 25px; }
    .training-empty h5 { margin-bottom: 7px; color: var(--training-text); font-size: 17px; font-weight: 700; }
    .training-empty p { margin: 0; color: var(--training-muted); font-size: 13px; }

    /* PAGINATION */
    .training-pagination { display: flex; justify-content: center; margin-top: 26px; overflow-x: auto; }
    .training-pagination nav { max-width: 100%; }
    .training-pagination .pagination { flex-wrap: wrap; justify-content: center; gap: 6px; margin-bottom: 0; }
    .training-pagination .page-link { display: flex; align-items: center; justify-content: center; min-width: 34px; height: 34px; padding: 0 8px; margin: 0; border: 1px solid #E0E6F0 !important; border-radius: 8px !important; background: #fff; color: var(--training-text); font-size: 13px; box-shadow: none; }
    .training-pagination .page-item.active .page-link { background: var(--training-primary); border-color: var(--training-primary) !important; color: #fff; }
    .training-pagination .page-item.disabled .page-link { color: #B5BDCB; background: #fff; }

    /* RESPONSIVE */
    @media (max-width: 1100px) {
        .training-hero { padding: 34px 28px; }
        .hero-grid { grid-template-columns: 1fr; gap: 20px; text-align: center; }
        .training-hero-description { margin-left: auto; margin-right: auto; }
        .training-actions { justify-content: center; }
        .training-hero-visual { order: 3; margin-top: 6px; }
        .training-features { order: 2; justify-self: stretch; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .training-feature { flex-direction: column; justify-content: flex-start; gap: 10px; padding: 16px 12px; border: 1px solid #E1EAFA; border-radius: 16px; background: rgba(255, 255, 255, .7); text-align: center; }
        .training-body { grid-template-columns: 1fr; }
        .training-sidebar { position: static; }
        .training-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 768px) {
        .training-page input:not([type="radio"]):not([type="checkbox"]),
        .training-page select,
        .training-page textarea,
        .training-filter-input,
        .training-sort select { font-size: 16px !important; }
        .training-page { padding: 16px 12px 32px; }
        .training-hero { padding: 28px 20px; border-radius: 19px; margin-bottom: 18px; }
        .training-hero-title { font-size: 27px; }
        .training-hero-description { font-size: 14px; }
        .training-hero-photo { height: 240px; }
        .training-stats { grid-template-columns: 1fr; gap: 12px; }
        .training-body { gap: 18px; }
        .training-grid { gap: 16px; }
        .training-filter { padding: 16px; }
        .training-level-list { flex-direction: row; flex-wrap: wrap; gap: 8px; }
        .training-level-label { padding: 9px 13px; border: 1px solid var(--training-border); border-radius: 999px; background: #fff; }
        .training-level-label.active { border-color: #BFD3FA; }
        .training-filter-input { height: 44px; }
        .training-apply-button { height: 46px; }
        .training-apply-button:hover, .training-btn-primary:hover, .training-card:hover { transform: none; }
        .training-card-image, .training-card-placeholder { height: 170px; }
        .training-sort { height: 42px; }
    }

    @media (max-width: 600px) {
        .training-actions { flex-direction: column; align-items: stretch; }
        .training-btn-primary, .training-btn-outline { justify-content: center; width: 100%; }
        .training-features { grid-template-columns: 1fr; gap: 10px; }
        .training-feature { padding: 14px 16px; }
        .training-hero-visual { display: none; }
        .training-section-title { font-size: 18px; }
        .training-header-tools { width: 100%; justify-content: space-between; }
        .training-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {
        .training-hero { padding: 24px 18px; }
        .training-hero-title { font-size: 24px; }
        .training-hero-description { font-size: 13px; margin-bottom: 20px; }
        .training-btn-primary, .training-btn-outline { font-size: 13px; padding: 12px 20px; }
    }

    @media (max-width: 360px) {
        .training-page { padding: 14px 8px 28px; }
    }
</style>


<div class="training-page">

    @if(session('success'))
        <div class="training-alert ok">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="training-alert err">{{ session('error') }}</div>
    @endif

    {{-- HERO --}}
    <div class="training-hero">
        <div class="hero-grid">

            <div class="training-hero-content">
                <div class="training-label">
                    <i class="bi bi-calendar-event"></i>
                    Student Webinars &amp; Learning
                </div>

                <h1 class="training-hero-title">
                    Live Learning 
                    <span>Sessions</span>
                </h1>

                <p class="training-hero-description">
                    Join live webinars conducted by
                    experienced mentors. Learn new skills, connect with experts,
                    and grow your professional network.
                </p>

                <div class="training-actions">
                    <a href="#events-grid" class="training-btn-primary">
                        <i class="bi bi-grid-fill"></i>
                        Explore Webinars
                    </a>

                    @if (Route::has('student.webinars.my'))
                        <a href="{{ route('student.webinars.my') }}" class="training-btn-outline">
                            <i class="bi bi-bookmark-check"></i>
                            My Webinars
                        </a>
                    @endif
                </div>
            </div>

            <div class="training-hero-visual">
                <img src="{{ asset('assets/img/pi.webp') }}" alt="Events and webinars"
                     class="training-hero-photo" onerror="this.style.display='none'">
            </div>

            <div class="training-features">
                <div class="training-feature">
                    <div class="training-feature-icon blue"><i class="bi bi-camera-video-fill"></i></div>
                    <div>
                        <div class="training-feature-title">Expert-Led Sessions</div>
                        <div class="training-feature-text">Learn directly from industry professionals</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon purple"><i class="bi bi-lightbulb-fill"></i></div>
                    <div>
                        <div class="training-feature-title">Practical Learning</div>
                        <div class="training-feature-text">Build skills through hands-on projects</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon green"><i class="bi bi-graph-up-arrow"></i></div>
                    <div>
                        <div class="training-feature-title">Career Growth</div>
                        <div class="training-feature-text">Improve your skills and confidence</div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    {{-- STATS --}}
    @php
        // $myRegistrations: webinar_id => 'completed' (attended) | 'approved' | 'pending'
        $myRegCollection = collect($myRegistrations ?? []);
        $myRegisteredCount = $myRegCollection->count();
        $myCompletedCount  = $myRegCollection->filter(fn ($state) => $state === 'completed')->count();
    @endphp

    <div class="training-stats">

        <div class="training-stat">
            <div class="training-stat-icon"><i class="bi bi-camera-video"></i></div>
            <div>
                <div class="training-stat-value">{{ $counts['all'] ?? 0 }}</div>
                <div class="training-stat-label">Available Webinars</div>
            </div>
        </div>

        <div class="training-stat">
            <div class="training-stat-icon purple"><i class="bi bi-bookmark-check"></i></div>
            <div>
                <div class="training-stat-value">{{ $myRegisteredCount }}</div>
                <div class="training-stat-label">My Registrations</div>
            </div>
        </div>

        <div class="training-stat">
            <div class="training-stat-icon green"><i class="bi bi-patch-check"></i></div>
            <div>
                <div class="training-stat-value">{{ $myCompletedCount }}</div>
                <div class="training-stat-label">Completed &amp; Attended</div>
            </div>
        </div>

    </div>


    {{-- BODY --}}
    <div class="training-body" id="events-grid">

        {{-- SIDEBAR --}}
        <div class="training-sidebar">

            <aside class="training-filter">

                <div class="training-filter-header">
                    <h3 class="training-filter-title">
                        <i class="bi bi-sliders"></i>
                        Filters
                    </h3>
                    <a href="{{ route('student.webinars.index') }}" class="training-clear">Clear all</a>
                </div>

                <form method="GET" action="{{ route('student.webinars.index') }}" id="events-filter-form">

                    @php
                        $activeDateVal = $activeDate ?? request('date');

                        // "all" (default) or "upcoming". The old value "newest" counts as "all".
                        $activeSortVal = ($activeSort ?? request('sort', 'all')) === 'upcoming' ? 'upcoming' : 'all';
                    @endphp

                    <div class="training-filter-section">
                        <label class="training-filter-label">Search Webinars</label>

                        <div class="training-input-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" id="event-search" name="q"
                                   value="{{ $search ?? request('q') }}"
                                   placeholder="Search webinars..."
                                   class="training-filter-input"
                                   autocomplete="off" autocorrect="off" autocapitalize="off"
                                   spellcheck="false" enterkeyhint="search">
                        </div>
                    </div>

                    <div class="training-filter-section">
                        <label class="training-filter-label">Date</label>

                        <ul class="training-level-list">
                            @foreach ([
                                ''      => 'Any Date',
                                'today' => 'Today',
                                'week'  => 'This Week',
                                'month' => 'This Month',
                            ] as $value => $label)
                                <li>
                                    <label class="training-level-label {{ (string) $activeDateVal === (string) $value ? 'active' : '' }}">
                                        <input type="radio" name="date" value="{{ $value }}"
                                               {{ (string) $activeDateVal === (string) $value ? 'checked' : '' }}
                                               onchange="this.form.submit()">
                                        {{ $label }}
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <button type="submit" class="training-apply-button">
                        <i class="bi bi-search"></i>
                        Apply Filters
                    </button>

                </form>

            </aside>

            <div class="training-tips">
                <ul class="training-tips-list">
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Register early, <strong>seats</strong> can fill up fast.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>The <strong>Join Now</strong> button unlocks {{ \App\Models\Webinar::JOIN_MINUTES_BEFORE }} minutes before the session starts.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Tap <strong>View Details</strong> to see the speaker, outcomes and more.</span>
                    </li>
                </ul>
            </div>

        </div>


        {{-- EVENT LIST (one list only) --}}
        <main>

            <div class="training-section-header">

                <div>
                    <h2 class="training-section-title">Available Webinars</h2>
                    <div class="training-section-subtitle">
                        @if ($activeSortVal === 'upcoming')
                            Upcoming webinars, soonest first
                        @else
                            All available webinars, newest first
                        @endif
                    </div>
                </div>

                <div class="training-header-tools">

                    @if ($events->total() > 0)
                        <span class="training-showing">
                            Showing {{ $events->firstItem() }}–{{ $events->lastItem() }}
                            of {{ $events->total() }} webinars
                        </span>
                    @endif

                    <label class="training-sort">
                        Show:
                        <select name="sort" form="events-filter-form" onchange="this.form.submit()">
                            <option value="all" {{ $activeSortVal === 'all' ? 'selected' : '' }}>All</option>
                            <option value="upcoming" {{ $activeSortVal === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        </select>
                    </label>

                </div>

            </div>


            @if ($visibleEvents->count() > 0)

                <div class="training-grid">

                    @foreach ($visibleEvents as $event)

                        @php
                            $eventDate = null;
                            if ($event->scheduled_date) {
                                try {
                                    $eventDate = \Carbon\Carbon::parse($event->scheduled_date);
                                } catch (\Throwable $e) {
                                    $eventDate = null;
                                }
                            }

                            $startLabel = $event->scheduled_time && $event->starts_at ? $event->starts_at->format('h:i A') : null;
                            $endLabel   = $event->scheduled_time && $event->ends_at ? $event->ends_at->format('h:i A') : null;

                            $speaker    = $event->speaker_display_name;
                            $image      = $event->speaker_photo_url;   // card shows the SPEAKER photo; the banner is inside the popup
                        @endphp

                        <article class="training-card">

                            @if ($image)
                                <img src="{{ $image }}" class="training-card-image" alt="{{ $event->title }}"
                                     onerror="this.style.display='none'">
                            @else
                                <div class="training-card-placeholder">
                                    <i class="bi bi-camera-video"></i>
                                </div>
                            @endif

                            <div class="training-card-content">

                                <div class="training-card-badges">

                                    <span class="training-badge type-webinar">Webinar</span>

                                    @if ($event->category)
                                        <span class="training-badge category">
                                            {{ ucwords(str_replace('_', ' ', $event->category)) }}
                                        </span>
                                    @endif

                                </div>

                                <h3 class="training-card-title">{{ $event->title }}</h3>

                                {{-- Only: date, start–end time, speaker --}}
                                <div class="training-meta">

                                    @if ($eventDate)
                                        <div>
                                            <i class="bi bi-calendar3"></i>
                                            {{ $eventDate->format('d M, Y') }}
                                        </div>
                                    @endif

                                    @if ($startLabel)
                                        <div>
                                            <i class="bi bi-clock"></i>
                                            {{ $startLabel }}@if($endLabel) – {{ $endLabel }}@endif
                                        </div>
                                    @endif

                                    @if ($speaker)
                                        <div>
                                            <i class="bi bi-mic"></i>
                                            Speaker: <strong>{{ $speaker }}</strong>
                                        </div>
                                    @endif

                                </div>

                                {{-- Opens the details popup --}}
                                @include('webinars.partials._details-button', [
                                    'event' => $event,
                                    'myRegistrations' => $myRegistrations,
                                    'routePrefix' => 'student',
                                ])

                                {{-- Join: locked (with a short explanation) until the join window opens --}}
                                @include('webinars.partials._join-link', [
                                    'event' => $event,
                                    'myRegistrations' => $myRegistrations
                                ])

                            </div>

                        </article>

                    @endforeach

                </div>

                @if ($events->hasPages())
                    <div class="training-pagination">
                        {{ $events->onEachSide(1)->links() }}
                    </div>
                @endif

            @else

                <div class="training-empty">
                    <div class="training-empty-icon"><i class="bi bi-calendar-x"></i></div>
                    <h5>No webinars found</h5>
                    <p>We couldn't find any webinars matching your search.</p>
                </div>

            @endif

        </main>

    </div>

</div>

{{-- DETAILS POPUP (shared) --}}
@include('webinars.partials._details-modal')

@endsection