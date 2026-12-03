@extends('layouts.app')

@section('title', 'Notifications')

@section('content')

@php
    $icons = [
        'bell'        => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
        'calendar'    => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'application' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6"/><path d="M22 11h-6"/>',
        'article'     => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/><line x1="8" y1="7" x2="16" y2="7"/><line x1="8" y1="11" x2="16" y2="11"/>',
        'interview'   => '<circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/>',
        'system'      => '<circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>',
        'check'       => '<polyline points="20 6 9 17 4 12"/>',
        'mail'        => '<path d="M4 4h16v16H4z"/><polyline points="22,6 12,13 2,6"/>',
        'trash'       => '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v5"/><path d="M14 11v5"/><path d="M9 6V4h6v2"/>',
    ];

    $interviewGroups = [
        ['title' => 'Today',    'date' => now()->format('D, d M'),           'items' => $todayInterviews,    'empty' => 'Nothing scheduled today.',    'tone' => 'a'],
        ['title' => 'Tomorrow', 'date' => now()->addDay()->format('D, d M'), 'items' => $tomorrowInterviews, 'empty' => 'Nothing scheduled tomorrow.', 'tone' => 'b'],
    ];
@endphp

<style>
    .nx {
        --ink: #0f172a;
        --ink-soft: #475569;
        --ink-mute: #94a3b8;
        --paper: #F0F2F5;
        --card: #ffffff;
        --line: #e8e3da;
        --accent: #4f46e5;
        --accent-soft: #eef2ff;
        --a1: #4f46e5;
        --a2: #0ea5e9;
        --b1: #f97316;
        --b2: #ec4899;
        --green: #10b981;
        --purple: #8b5cf6;
        --amber: #f59e0b;
        --red: #e11d48;
    }

    .nx, .nx *, .nx *::before, .nx *::after { box-sizing: border-box; }

    .nx {
        min-height: calc(100vh - 80px);
        background: var(--paper);
        padding: 32px 20px 64px;
        font-family: Inter, Poppins, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: var(--ink);
    }

    .nx-wrap { max-width: 920px; margin: 0 auto; }
    .nx form { margin: 0; }

    .nx svg.i {
        width: 18px; height: 18px; fill: none; stroke: currentColor;
        stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0;
    }

    /* ---------- HERO ---------- */
    .nx-hero {
        position: relative;
        display: flex; align-items: center; justify-content: space-between; gap: 20px;
        padding: 28px 32px;
        border-radius: 24px;
        background: linear-gradient(120deg, #1e1b4b 0%, #312e81 55%, #4338ca 100%);
        color: #fff;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .nx-hero::after {
        content: ""; position: absolute; right: -60px; top: -80px;
        width: 260px; height: 260px; border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,.18), transparent 70%);
    }
    .nx-hero h1 { margin: 0; font-size: 28px; font-weight: 800; letter-spacing: -.6px; display: flex; align-items: center; gap: 12px; }
    .nx-hero p { margin: 6px 0 0; font-size: 14px; color: rgba(255,255,255,.72); }
    .nx-pill {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 28px; height: 28px; padding: 0 9px; border-radius: 999px;
        background: #fff; color: #312e81; font-size: 13px; font-weight: 800;
    }
    .nx-hero-btn {
        position: relative; z-index: 1;
        display: inline-flex; align-items: center; gap: 8px;
        height: 42px; padding: 0 18px; border-radius: 999px; border: 0;
        background: rgba(255,255,255,.14); color: #fff;
        font: inherit; font-size: 13px; font-weight: 600; cursor: pointer;
        backdrop-filter: blur(6px); transition: background .15s;
    }
    .nx-hero-btn:hover { background: rgba(255,255,255,.26); }

    /* ---------- ALERT ---------- */
    .nx-alert {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 16px; margin-bottom: 20px; border-radius: 14px;
        background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0;
        font-size: 13px; font-weight: 500;
    }

    /* ---------- INTERVIEWS ---------- */
    .nx-label {
        font-size: 12px; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; color: var(--ink-soft); margin: 0 0 12px;
    }

    .nx-int-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 32px; }

    .nx-int {
        border-radius: 20px; background: var(--card); border: 1px solid var(--line);
        overflow: hidden;
    }
    .nx-int-head {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 16px 20px; color: #fff;
    }
    .nx-int.a .nx-int-head { background: linear-gradient(120deg, var(--a1), var(--a2)); }
    .nx-int.b .nx-int-head { background: linear-gradient(120deg, var(--b1), var(--b2)); }
    .nx-int-head h2 { margin: 0; font-size: 16px; font-weight: 700; }
    .nx-int-head span { font-size: 12px; opacity: .85; }
    .nx-int-count {
        min-width: 32px; height: 32px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        background: rgba(255,255,255,.22); font-weight: 800; font-size: 14px;
    }

    .nx-int-list { list-style: none; margin: 0; padding: 6px 20px 10px; }
    .nx-int-row {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        padding: 14px 0; border-bottom: 1px dashed var(--line);
    }
    .nx-int-row:last-child { border-bottom: 0; }

    .nx-who { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .nx-av {
        width: 38px; height: 38px; border-radius: 50%;
        background: var(--accent-soft); color: var(--accent);
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 14px; flex-shrink: 0;
    }
    .nx-who h3, .nx-who p { margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .nx-who h3 { font-size: 14px; font-weight: 600; }
    .nx-who p { font-size: 12px; color: var(--ink-soft); }
    .nx-time { text-align: right; flex-shrink: 0; }
    .nx-time strong { display: block; font-size: 13px; }
    .nx-time span {
        display: inline-block; margin-top: 2px; padding: 2px 8px; border-radius: 999px;
        background: #f1f5f9; color: var(--ink-soft); font-size: 11px; text-transform: capitalize;
    }
    .nx-none { padding: 32px 16px; text-align: center; color: var(--ink-soft); font-size: 13px; }

    /* ---------- TIMELINE ---------- */
    .nx-head { display: flex; align-items: baseline; justify-content: space-between; margin-bottom: 14px; }
    .nx-head h2 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -.3px; }
    .nx-head span { font-size: 12px; color: var(--ink-soft); }

    .nx-tl { list-style: none; margin: 0; padding: 0; position: relative; }
    .nx-tl::before {
        content: ""; position: absolute; left: 21px; top: 8px; bottom: 8px;
        width: 2px; background: var(--line);
    }

    .nx-row { position: relative; display: flex; gap: 16px; padding-bottom: 14px; }
    .nx-row:last-child { padding-bottom: 0; }

    .nx-node {
        position: relative; z-index: 1;
        width: 44px; height: 44px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        border: 4px solid var(--paper); flex-shrink: 0; color: #fff;
    }
    .nx-node.application { background: var(--accent); }
    .nx-node.article     { background: var(--purple); }
    .nx-node.interview   { background: var(--green); }
    .nx-node.system      { background: var(--amber); }

    .nx-note {
        flex: 1; min-width: 0;
        display: flex; align-items: flex-start; gap: 14px;
        background: var(--card); border: 1px solid var(--line); border-radius: 16px;
        padding: 14px 16px; transition: box-shadow .15s, transform .15s;
    }
    .nx-note:hover { box-shadow: 0 8px 24px rgba(15,23,42,.07); transform: translateY(-1px); }
    .nx-row.is-unread .nx-note { border-color: #c7d2fe; background: #fbfbff; }

    .nx-text { flex: 1; min-width: 0; }
    .nx-text h3 { margin: 0; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; }
    .nx-row.is-unread .nx-text h3 { font-weight: 800; }
    .nx-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--accent); flex-shrink: 0; }
    .nx-text p { margin: 4px 0 0; font-size: 13px; line-height: 1.6; color: var(--ink-soft); word-break: break-word; }
    .nx-text time { display: block; margin-top: 8px; font-size: 12px; color: var(--ink-mute); }

    .nx-acts { display: flex; gap: 6px; flex-shrink: 0; }
    .nx-btn {
        width: 34px; height: 34px; border-radius: 50%;
        border: 0; background: #f1f5f9; color: var(--ink-soft);
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: background .15s, color .15s;
    }
    .nx-btn svg.i { width: 15px; height: 15px; }
    .nx-btn:hover { background: var(--accent-soft); color: var(--accent); }
    .nx-btn.danger:hover { background: #ffe4e6; color: var(--red); }
    .nx-btn:focus-visible, .nx-hero-btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

    /* ---------- EMPTY ---------- */
    .nx-empty {
        padding: 56px 20px; text-align: center; background: var(--card);
        border: 2px dashed var(--line); border-radius: 20px;
    }
    .nx-empty-ic {
        width: 60px; height: 60px; margin: 0 auto 14px; border-radius: 50%;
        background: var(--accent-soft); color: var(--accent);
        display: flex; align-items: center; justify-content: center;
    }
    .nx-empty-ic svg.i { width: 26px; height: 26px; }
    .nx-empty h3 { margin: 0; font-size: 17px; font-weight: 700; }
    .nx-empty p { margin: 6px auto 0; max-width: 360px; font-size: 13px; color: var(--ink-soft); }

    /* ---------- PAGINATION ---------- */
    .nx-pg { margin-top: 24px; }

    .nx-pager {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        flex-wrap: wrap;
        padding: 12px 16px;
        background: var(--card); border: 1px solid var(--line); border-radius: 16px;
    }
    .nx-pager-info { margin: 0; font-size: 13px; color: var(--ink-soft); }
    .nx-pager-info strong { color: var(--ink); font-weight: 700; }

    .nx-pager-list {
        list-style: none; margin: 0; padding: 0;
        display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
    }

    .nx-page {
        display: inline-flex; align-items: center; justify-content: center; gap: 4px;
        min-width: 36px; height: 36px; padding: 0 12px;
        border-radius: 10px; border: 1px solid var(--line);
        background: var(--card); color: var(--ink-soft);
        font-size: 13px; font-weight: 600; text-decoration: none;
        transition: background .15s, color .15s, border-color .15s;
    }
    .nx-page svg.i { width: 15px; height: 15px; }
    a.nx-page:hover { background: var(--accent-soft); border-color: #c7d2fe; color: var(--accent); }
    a.nx-page:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
    .nx-page.is-active {
        background: var(--accent); border-color: var(--accent); color: #fff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, .3);
    }
    .nx-page.is-disabled { opacity: .45; cursor: not-allowed; background: #f8fafc; }
    .nx-page.is-dots { border-color: transparent; background: transparent; min-width: 24px; padding: 0 4px; }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 760px) { .nx-int-grid { grid-template-columns: 1fr; } }
    @media (max-width: 600px) {
        .nx { padding: 20px 14px 48px; }
        .nx-hero { flex-direction: column; align-items: flex-start; padding: 22px; border-radius: 20px; }
        .nx-hero h1 { font-size: 23px; }
        .nx-tl::before { left: 17px; }
        .nx-node { width: 36px; height: 36px; border-width: 3px; }
        .nx-row { gap: 10px; }
        .nx-note { flex-direction: column; }
        .nx-acts { align-self: flex-end; }
        .nx-pager { flex-direction: column; align-items: center; }
        .nx-page-text { display: none; }
        .nx-page { min-width: 34px; height: 34px; padding: 0 8px; }
    }
    @media (prefers-reduced-motion: reduce) { .nx * { transition: none !important; } }
</style>

<div class="nx">
    <div class="nx-wrap">

        {{-- HERO --}}
        <header class="nx-hero">
            <div style="position:relative;z-index:1">
                <h1>
                    Notifications
                    @if($unreadCount > 0)
                        <span class="nx-pill" aria-label="{{ $unreadCount }} unread">{{ $unreadCount }}</span>
                    @endif
                </h1>
                <p>Stay updated with applicants, articles and interviews.</p>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('employer.notifications.readAll') }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="nx-hero-btn">
                        <svg class="i" viewBox="0 0 24 24" aria-hidden="true">{!! $icons['check'] !!}</svg>
                        Mark all as read
                    </button>
                </form>
            @endif
        </header>

        @if(session('success'))
            <div class="nx-alert" role="status">
                <svg class="i" viewBox="0 0 24 24" aria-hidden="true">{!! $icons['check'] !!}</svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- INTERVIEWS --}}
        <h2 class="nx-label">Interview schedule</h2>
        <section class="nx-int-grid">
            @foreach($interviewGroups as $group)
                <article class="nx-int {{ $group['tone'] }}">
                    <div class="nx-int-head">
                        <div>
                            <h2>{{ $group['title'] }}</h2>
                            <span>{{ $group['date'] }}</span>
                        </div>
                        <div class="nx-int-count">{{ $group['items']->count() }}</div>
                    </div>

                    @if($group['items']->count())
                        <ul class="nx-int-list">
                            @foreach($group['items'] as $interview)
                                @php
                                    $candidate = $interview->application?->user?->name ?? 'Candidate';
                                    $jobTitle  = $interview->application?->jobPost?->title ?? 'Job Position';
                                    $initial   = strtoupper(substr(trim($candidate), 0, 1));
                                @endphp
                                <li class="nx-int-row">
                                    <div class="nx-who">
                                        <div class="nx-av" aria-hidden="true">{{ $initial }}</div>
                                        <div style="min-width:0">
                                            <h3>{{ $candidate }}</h3>
                                            <p>{{ $jobTitle }}</p>
                                        </div>
                                    </div>
                                    <div class="nx-time">
                                        <strong>{{ $interview->scheduled_at->format('h:i A') }}</strong>
                                        <span>{{ str_replace('_', ' ', $interview->mode) }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="nx-none">{{ $group['empty'] }}</div>
                    @endif
                </article>
            @endforeach
        </section>

        {{-- NOTIFICATIONS --}}
        <div class="nx-head">
            <h2>Recent activity</h2>
            <span>
                {{ $notifications->total() }}
                {{ $notifications->total() === 1 ? 'notification' : 'notifications' }}
            </span>
        </div>

        @if($notifications->count())

            <ol class="nx-tl">
                @foreach($notifications as $notification)

                    @php
                        $iconType = match($notification->type ?? 'system') {
                            'application' => 'application',
                            'article'     => 'article',
                            'interview'   => 'interview',
                            default       => 'system',
                        };
                    @endphp

                    <li class="nx-row {{ !$notification->is_read ? 'is-unread' : '' }}">

                        <div class="nx-node {{ $iconType }}" aria-hidden="true">
                            <svg class="i" viewBox="0 0 24 24">{!! $icons[$iconType] !!}</svg>
                        </div>

                        <div class="nx-note">

                            <div class="nx-text">
                                <h3>
                                    {{ $notification->title }}
                                    @if(!$notification->is_read)
                                        <span class="nx-dot" title="Unread"></span>
                                    @endif
                                </h3>
                                <p>{{ $notification->message }}</p>
                                <time datetime="{{ $notification->created_at?->toIso8601String() }}">
                                    {{ $notification->created_at?->diffForHumans() }}
                                </time>
                            </div>

                            <div class="nx-acts">
                                @if($notification->is_read)
                                    <form action="{{ route('employer.notifications.unread', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="nx-btn" title="Mark as unread" aria-label="Mark as unread">
                                            <svg class="i" viewBox="0 0 24 24">{!! $icons['mail'] !!}</svg>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('employer.notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="nx-btn" title="Mark as read" aria-label="Mark as read">
                                            <svg class="i" viewBox="0 0 24 24">{!! $icons['check'] !!}</svg>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('employer.notifications.destroy', $notification->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this notification?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="nx-btn danger" title="Delete" aria-label="Delete notification">
                                        <svg class="i" viewBox="0 0 24 24">{!! $icons['trash'] !!}</svg>
                                    </button>
                                </form>
                            </div>

                        </div>
                    </li>

                @endforeach
            </ol>

        @else

            <div class="nx-empty">
                <div class="nx-empty-ic" aria-hidden="true">
                    <svg class="i" viewBox="0 0 24 24">{!! $icons['bell'] !!}</svg>
                </div>
                <h3>No notifications yet</h3>
                <p>New applicants, published articles and other important employer updates will appear here.</p>
            </div>

        @endif

        {{-- PAGINATION --}}
        @if($notifications->hasPages())

            @php
                $current = $notifications->currentPage();
                $last    = $notifications->lastPage();
                $start   = max(1, $current - 1);
                $end     = min($last, $current + 1);
            @endphp

            <div class="nx-pg">
                <nav class="nx-pager" role="navigation" aria-label="Notifications pagination">

                    <p class="nx-pager-info">
                        Showing
                        <strong>{{ $notifications->firstItem() }}</strong>
                        –
                        <strong>{{ $notifications->lastItem() }}</strong>
                        of
                        <strong>{{ $notifications->total() }}</strong>
                    </p>

                    <ul class="nx-pager-list">

                        {{-- Previous --}}
                        <li>
                            @if($notifications->onFirstPage())
                                <span class="nx-page nx-page-nav is-disabled" aria-disabled="true">
                                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                                    <span class="nx-page-text">Prev</span>
                                </span>
                            @else
                                <a class="nx-page nx-page-nav" href="{{ $notifications->previousPageUrl() }}" rel="prev" aria-label="Previous page">
                                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                                    <span class="nx-page-text">Prev</span>
                                </a>
                            @endif
                        </li>

                        {{-- First page + dots --}}
                        @if($start > 1)
                            <li><a class="nx-page" href="{{ $notifications->url(1) }}" aria-label="Go to page 1">1</a></li>
                            @if($start > 2)
                                <li><span class="nx-page is-dots">…</span></li>
                            @endif
                        @endif

                        {{-- Page window --}}
                        @for($page = $start; $page <= $end; $page++)
                            <li>
                                @if($page === $current)
                                    <span class="nx-page is-active" aria-current="page">{{ $page }}</span>
                                @else
                                    <a class="nx-page" href="{{ $notifications->url($page) }}" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                @endif
                            </li>
                        @endfor

                        {{-- Dots + last page --}}
                        @if($end < $last)
                            @if($end < $last - 1)
                                <li><span class="nx-page is-dots">…</span></li>
                            @endif
                            <li><a class="nx-page" href="{{ $notifications->url($last) }}" aria-label="Go to page {{ $last }}">{{ $last }}</a></li>
                        @endif

                        {{-- Next --}}
                        <li>
                            @if($notifications->hasMorePages())
                                <a class="nx-page nx-page-nav" href="{{ $notifications->nextPageUrl() }}" rel="next" aria-label="Next page">
                                    <span class="nx-page-text">Next</span>
                                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                                </a>
                            @else
                                <span class="nx-page nx-page-nav is-disabled" aria-disabled="true">
                                    <span class="nx-page-text">Next</span>
                                    <svg class="i" viewBox="0 0 24 24" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                                </span>
                            @endif
                        </li>

                    </ul>
                </nav>
            </div>

        @endif

    </div>
</div>

@endsection