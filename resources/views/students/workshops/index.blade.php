@extends('layouts.app')

@section('title', 'Workshops')

@section('content')

@php
    $registeredIds   = $registeredIds ?? [];
    $registeredCount = count($registeredIds);
    $certCount       = collect($workshops->items())->filter(fn ($w) => $w->certificate_available)->count();
    $activeMode      = request('mode', '');
    $activeCategory  = request('category', '');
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
    .training-actions { display: flex; align-items: center; flex-wrap: nowrap; gap: 10px; }
    .training-btn-primary, .training-btn-outline { display: inline-flex; align-items: center; justify-content: center; flex: 0 1 auto; min-width: 0; gap: 7px; padding: 11px 16px; border: 1px solid transparent; border-radius: 10px; font-size: 13px; font-weight: 700; white-space: nowrap; text-decoration: none; transition: .2s ease; }
    .training-btn-primary { background: var(--training-primary); color: #fff !important; box-shadow: 0 10px 22px rgba(51, 118, 242, 0.24); }
    .training-btn-primary:hover { background: var(--training-primary-dark); transform: translateY(-1px); }
    .training-btn-outline { background: #fff; border-color: #CFDCF5; color: var(--training-text) !important; }
    .training-btn-outline:hover { border-color: var(--training-primary); color: var(--training-primary) !important; }
    .training-hero-visual { position: relative; display: flex; justify-content: center; align-items: center; align-self: center; }
    .training-hero-photo { position: relative; z-index: 2; display: block; height: 220px; width: auto; max-width: 100%; object-fit: cover; }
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
    .training-showing { color: var(--training-muted); font-size: 12px; white-space: nowrap; }

    /* CARDS */
    .training-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
    .training-card { display: flex; flex-direction: column; min-width: 0; padding: 10px 10px 12px; border: 1px solid var(--training-border); border-radius: 14px; background: #fff; box-shadow: 0 3px 12px rgba(25, 45, 80, .03); transition: .2s ease; }
    .training-card:hover { transform: translateY(-3px); border-color: #D5E1FA; box-shadow: 0 12px 30px rgba(31, 65, 114, .09); }
    .training-card-media { position: relative; }
    .training-card-image { display: block; width: 100%; height: 130px; border-radius: 9px; object-fit: cover; object-position: center top; background: #F1F5F9; }
    .training-card-placeholder { display: flex; align-items: center; justify-content: center; width: 100%; height: 130px; border-radius: 9px; background: linear-gradient(135deg, #EAF1FF, #F3EEFF); color: var(--training-primary); font-size: 38px; }
    .training-date-chip { position: absolute; top: 10px; left: 10px; padding: 5px 11px; border-radius: 10px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,.12); text-align: center; line-height: 1.1; }
    .training-date-chip b { display: block; color: var(--training-primary); font-size: 17px; font-weight: 800; }
    .training-date-chip small { color: var(--training-muted); font-size: 9.5px; font-weight: 600; text-transform: uppercase; }
    .training-card-content { display: flex; flex: 1; flex-direction: column; padding: 12px 4px 0; }
    .training-card-badges { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-bottom: 10px; }
    .training-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 999px; font-size: 9.5px; font-weight: 600; white-space: nowrap; }
    .training-badge.type-workshop { background: #E4EEFF; color: #2F6BE0; }
    .training-badge.category      { background: #FFF4DD; color: var(--training-amber); }
    .training-badge.cert          { background: #DDF5E6; color: var(--training-green); }
    .training-card-title { display: -webkit-box; margin: 0 0 8px; overflow: hidden; color: var(--training-text); font-size: 14.5px; line-height: 1.4; font-weight: 700; word-break: break-word; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .training-meta { display: flex; flex: 1; flex-direction: column; gap: 6px; margin-bottom: 12px; color: #7A8394; font-size: 12px; }
    .training-meta div { display: flex; align-items: center; gap: 7px; }
    .training-meta i { flex-shrink: 0; color: var(--training-primary); font-size: 13px; }
    .training-meta strong { color: var(--training-text); font-weight: 600; }

    .training-seats { margin-bottom: 12px; }
    .training-seats-bar { height: 6px; margin-bottom: 5px; overflow: hidden; border-radius: 6px; background: #E8EDF5; }
    .training-seats-bar i { display: block; height: 100%; border-radius: 6px; background: linear-gradient(90deg, var(--training-primary), var(--training-purple)); }
    .training-seats-text { color: var(--training-muted); font-size: 11.5px; }

    .training-card-actions { display: flex; gap: 8px; }
    .training-card-actions > * { flex: 1; }
    .training-card-actions form { display: contents; }
    .training-card-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 38px; padding: 0 12px; border: 1px solid transparent; border-radius: 9px; font-family: inherit; font-size: 12.5px; font-weight: 700; text-decoration: none; cursor: pointer; transition: .2s ease; }
    .training-card-btn.ghost { background: #fff; border-color: #CFDCF5; color: var(--training-text); }
    .training-card-btn.ghost:hover { border-color: var(--training-primary); color: var(--training-primary); }
    .training-card-btn.solid { background: var(--training-primary); color: #fff; }
    .training-card-btn.solid:hover { background: var(--training-primary-dark); }
    .training-card-btn.done { background: #DDF5E6; color: var(--training-green); cursor: default; }
    .training-card-btn.off { background: #EEF1F6; color: #98A2B3; cursor: not-allowed; }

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
        .training-filter-input { font-size: 16px !important; }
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
    }

    @media (max-width: 600px) {
        .training-actions { flex-direction: row; flex-wrap: nowrap; align-items: stretch; gap: 10px; }
        .training-btn-primary, .training-btn-outline { flex: 1 1 0; min-width: 0; padding: 12px 10px; font-size: 13px; white-space: nowrap; }
        .training-features { grid-template-columns: 1fr; gap: 10px; }
        .training-feature { padding: 14px 16px; }
        .training-hero-visual { display: none; }
        .training-section-title { font-size: 18px; }
        .training-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 480px) {
        .training-hero { padding: 24px 18px; }
        .training-hero-title { font-size: 24px; }
        .training-hero-description { font-size: 13px; margin-bottom: 20px; }
        .training-btn-primary, .training-btn-outline { font-size: 12px; gap: 6px; padding: 12px 6px; }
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

    @if($errors->any())
        <div class="training-alert err">{{ $errors->first() }}</div>
    @endif

    {{-- HERO --}}
    <div class="training-hero">
        <div class="hero-grid">

            <div class="training-hero-content">
                <div class="training-label">
                    <i class="bi bi-tools"></i>
                    Hands-on Workshops &amp; Learning
                </div>

                <h1 class="training-hero-title">
                    Learn By Doing
                    <span>Workshops</span>
                </h1>

                <p class="training-hero-description">
                    Build real projects with experienced mentors, practise new skills
                    in live sessions and earn certificates to boost your profile.
                </p>

                <div class="training-actions">
                    <a href="#workshops-grid" class="training-btn-primary">
                        <i class="bi bi-grid-fill"></i>
                        Explore Workshops
                    </a>

                    <a href="{{ route($routePrefix.'.my') }}" class="training-btn-outline">
                        <i class="bi bi-bookmark-check"></i>
                        My Workshops
                    </a>
                </div>
            </div>

            <div class="training-hero-visual">
                <img src="{{ asset('assets/img/jkl.webp') }}" alt="Workshops"
                     class="training-hero-photo" onerror="this.style.display='none'">
            </div>

            <div class="training-features">
                <div class="training-feature">
                    <div class="training-feature-icon blue"><i class="bi bi-person-workspace"></i></div>
                    <div>
                        <div class="training-feature-title">Mentor-Led Sessions</div>
                        <div class="training-feature-text">Learn directly from industry professionals</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon purple"><i class="bi bi-laptop"></i></div>
                    <div>
                        <div class="training-feature-title">Real Projects</div>
                        <div class="training-feature-text">Build skills through hands-on practice</div>
                    </div>
                </div>

                <div class="training-feature">
                    <div class="training-feature-icon green"><i class="bi bi-award-fill"></i></div>
                    <div>
                        <div class="training-feature-title">Get Certified</div>
                        <div class="training-feature-text">Earn certificates on completion</div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    {{-- STATS --}}
    <div class="training-stats">

        <div class="training-stat">
            <div class="training-stat-icon"><i class="bi bi-tools"></i></div>
            <div>
                <div class="training-stat-value">{{ $workshops->total() }}</div>
                <div class="training-stat-label">Available Workshops</div>
            </div>
        </div>

        <div class="training-stat">
            <div class="training-stat-icon purple"><i class="bi bi-bookmark-check"></i></div>
            <div>
                <div class="training-stat-value">{{ $registeredCount }}</div>
                <div class="training-stat-label">My Registrations</div>
            </div>
        </div>

        <div class="training-stat">
            <div class="training-stat-icon green"><i class="bi bi-award"></i></div>
            <div>
                <div class="training-stat-value">{{ $certCount }}</div>
                <div class="training-stat-label">With Certificate (this page)</div>
            </div>
        </div>

    </div>


    {{-- BODY --}}
    <div class="training-body" id="workshops-grid">

        {{-- SIDEBAR --}}
        <div class="training-sidebar">

            <aside class="training-filter">

                <div class="training-filter-header">
                    <h3 class="training-filter-title">
                        <i class="bi bi-sliders"></i>
                        Filters
                    </h3>
                    <a href="{{ route($routePrefix.'.index') }}" class="training-clear">Clear all</a>
                </div>

                <form method="GET" action="{{ route($routePrefix.'.index') }}" id="workshops-filter-form">

                    <div class="training-filter-section">
                        <label class="training-filter-label">Search Workshops</label>

                        <div class="training-input-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" name="q" value="{{ request('q') }}"
                                   placeholder="e.g. Laravel, Python, Resume"
                                   class="training-filter-input"
                                   autocomplete="off" autocorrect="off" autocapitalize="off"
                                   spellcheck="false" enterkeyhint="search">
                        </div>
                    </div>

                    <div class="training-filter-section">
                        <label class="training-filter-label">Mode</label>

                        <ul class="training-level-list">
                            @foreach ([
                                ''        => 'Any Mode',
                                'online'  => 'Online',
                                'offline' => 'Offline',
                                'hybrid'  => 'Hybrid',
                            ] as $value => $label)
                                <li>
                                    <label class="training-level-label {{ (string) $activeMode === (string) $value ? 'active' : '' }}">
                                        <input type="radio" name="mode" value="{{ $value }}"
                                               {{ (string) $activeMode === (string) $value ? 'checked' : '' }}
                                               onchange="this.form.submit()">
                                        {{ $label }}
                                    </label>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="training-filter-section">
                        <label class="training-filter-label">Category</label>

                        <ul class="training-level-list">
                            <li>
                                <label class="training-level-label {{ $activeCategory === '' ? 'active' : '' }}">
                                    <input type="radio" name="category" value=""
                                           {{ $activeCategory === '' ? 'checked' : '' }}
                                           onchange="this.form.submit()">
                                    All Categories
                                </label>
                            </li>
                            @foreach ($categories as $c)
                                <li>
                                    <label class="training-level-label {{ $activeCategory === $c ? 'active' : '' }}">
                                        <input type="radio" name="category" value="{{ $c }}"
                                               {{ $activeCategory === $c ? 'checked' : '' }}
                                               onchange="this.form.submit()">
                                        {{ $c }}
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
                        <span>Register early, <strong>seats</strong> are limited.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Look for the <strong>Certificate</strong> badge to earn a completion certificate.</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Tap <strong>Details</strong> to see the mentor, schedule and more.</span>
                    </li>
                </ul>
            </div>

        </div>


        {{-- WORKSHOP LIST --}}
        <main>

            <div class="training-section-header">

                <div>
                    <h2 class="training-section-title">Available Workshops</h2>
                    <div class="training-section-subtitle">
                        @if($activeCategory !== '')
                            Showing {{ $activeCategory }} workshops
                        @else
                            Browse all workshops
                        @endif
                    </div>
                </div>

                @if ($workshops->total() > 0)
                    <span class="training-showing">
                        Showing {{ $workshops->firstItem() }}–{{ $workshops->lastItem() }}
                        of {{ $workshops->total() }} workshops
                    </span>
                @endif

            </div>


            @if ($workshops->count() > 0)

                <div class="training-grid">

                    @foreach ($workshops as $w)

                        @php
                            $registered = in_array($w->id, $registeredIds);
                            $pct        = min(100, round(($w->registrations_count / max(1, $w->max_participants)) * 100));
                            $startLabel = $w->start_time ? substr($w->start_time, 0, 5) : null;
                            $endLabel   = $w->end_time ? substr($w->end_time, 0, 5) : null;
                        @endphp

                        <article class="training-card">

                            <div class="training-card-media">
                                @if ($w->banner_image)
                                    <img loading="lazy" decoding="async" src="{{ tln_media_url($w->banner_image) }}" class="training-card-image"
                                         alt="{{ $w->title }}" onerror="this.style.display='none'">
                                @else
                                    <div class="training-card-placeholder">
                                        <i class="bi bi-laptop"></i>
                                    </div>
                                @endif

                                @if ($w->workshop_date)
                                    <div class="training-date-chip">
                                        <b>{{ $w->workshop_date->format('d') }}</b>
                                        <small>{{ $w->workshop_date->format('M Y') }}</small>
                                    </div>
                                @endif
                            </div>

                            <div class="training-card-content">

                                <div class="training-card-badges">
                                    <span class="training-badge type-workshop">{{ ucfirst($w->mode) }}</span>

                                    @if ($w->category)
                                        <span class="training-badge category">{{ $w->category }}</span>
                                    @endif

                                    @if ($w->certificate_available)
                                        <span class="training-badge cert"><i class="bi bi-award" style="margin-right:4px"></i>Certificate</span>
                                    @endif
                                </div>

                                <h3 class="training-card-title">{{ $w->title }}</h3>

                                <div class="training-meta">

                                    @if ($w->workshop_date)
                                        <div>
                                            <i class="bi bi-calendar3"></i>
                                            {{ $w->workshop_date->format('d M, Y') }}
                                        </div>
                                    @endif

                                    @if ($startLabel)
                                        <div>
                                            <i class="bi bi-clock"></i>
                                            {{ $startLabel }}@if($endLabel) – {{ $endLabel }}@endif
                                        </div>
                                    @endif

                                    <div>
                                        <i class="bi bi-person-badge"></i>
                                        Mentor: <strong>{{ $w->mentor->name ?? 'Mentor' }}</strong>
                                    </div>

                                </div>

                                <div class="training-seats">
                                    <div class="training-seats-bar"><i style="width: {{ $pct }}%"></i></div>
                                    <div class="training-seats-text">{{ $w->seats_left }} of {{ $w->max_participants }} seats left</div>
                                </div>

                                <div class="training-card-actions">
                                    <a href="{{ route($routePrefix.'.show', $w) }}" class="training-card-btn ghost">
                                        <i class="bi bi-eye"></i> Details
                                    </a>

                                    @if ($registered)
                                        <span class="training-card-btn done">
                                            <i class="bi bi-check-circle-fill"></i> Registered
                                        </span>
                                    @elseif ($w->registrationOpen())
                                        <form method="POST" action="{{ route($routePrefix.'.register', $w) }}">
                                            @csrf
                                            <button type="submit" class="training-card-btn solid">
                                                <i class="bi bi-person-plus"></i> Register
                                            </button>
                                        </form>
                                    @else
                                        <span class="training-card-btn off">{{ $w->isFull() ? 'Full' : 'Closed' }}</span>
                                    @endif
                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

                @if ($workshops->hasPages())
                    <div class="training-pagination">
                        {{ $workshops->onEachSide(1)->links() }}
                    </div>
                @endif

            @else

                <div class="training-empty">
                    <div class="training-empty-icon"><i class="bi bi-calendar-x"></i></div>
                    <h5>No workshops found</h5>
                    <p>We couldn't find any workshops matching your search.</p>
                </div>

            @endif

        </main>

    </div>

</div>

@endsection