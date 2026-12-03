@extends('layouts.app')

@section('title', 'Webinars')

@section('content')

@push('styles')

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 639px) {
        input[type="text"],
        input[type="search"],
        input[type="email"],
        select,
        textarea {
            font-size: 16px !important;
        }

        .event-actions a,
        .event-actions button {
            white-space: nowrap;
            padding-top: 10px;
            padding-bottom: 10px;
            min-height: 40px;
        }
    }
</style>
@endpush

@php
    // An event stays visible until its END time.
    $hasEnded = fn ($event) => $event->has_ended;

    $visibleEvents = $events->getCollection()->reject($hasEnded);

    // "all" (default) or "upcoming". The old value "newest" counts as "all".
    $activeSort = ($activeSort ?? request('sort', 'all')) === 'upcoming' ? 'upcoming' : 'all';
@endphp

<div class="bg-white min-h-screen overflow-x-hidden">

    @if(session('success'))
        <div class="max-w-6xl mx-auto px-6 pt-6">
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 font-semibold text-sm px-5 py-3.5">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-6xl mx-auto px-6 pt-6">
            <div class="rounded-xl border border-red-200 bg-red-50 text-red-700 font-semibold text-sm px-5 py-3.5">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- ============ HERO ============ --}}
    <div class="bg-gradient-to-b from-[#F5F8FF] to-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">

            {{-- Left: text content --}}
            <div class="flex flex-col items-start text-left min-w-0">
                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-semibold text-blue-700 bg-blue-100/70 px-3 sm:px-3.5 py-1.5 rounded-full mb-4 sm:mb-5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/></svg>
                    {{ number_format($events->total() ?? ($counts['all'] ?? 0)) }}+ WEBINARS AVAILABLE
                </span>

                <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-3 sm:mb-4">
                    Learn Live,<br>
                    <span class="text-blue-600">Connect & Excel</span>
                </h1>

                <p class="text-slate-500 text-[15px] sm:text-base mb-6 sm:mb-7 max-w-md">
                    Join live interactive sessions with industry mentors, ask questions in real time, and sharpen your skills for what's next.
                </p>

                {{-- SLIM SEARCH BAR --}}
                <form action="{{ route('employee.webinars') }}#event-list" method="GET"
                      class="w-full flex flex-col sm:flex-row sm:items-center bg-white rounded-lg border border-slate-200 shadow-sm p-1 mb-4 gap-1">

                    <div class="relative sm:flex-[1.3] border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                        </svg>
                        <input type="text" name="q" value="{{ $search }}" placeholder="Webinar title or keyword"
                               class="w-full pl-8 pr-3 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                    <div class="relative sm:flex-1 border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x1="16" y1="2" y2="6"/><line x1="8" x1="8" y1="2" y2="6"/><line x1="3" x1="21" y1="10" y2="10"/>
                        </svg>
                        <select name="date" class="w-full appearance-none pl-8 pr-7 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                            <option value="" @selected(!$activeDate)>All Dates</option>
                            <option value="today" @selected($activeDate === 'today')>Today</option>
                            <option value="week" @selected($activeDate === 'week')>This Week</option>
                            <option value="month" @selected($activeDate === 'month')>This Month</option>
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-5 py-2 sm:py-1.5 rounded-md bg-blue-600 text-white text-[13px] font-semibold hover:bg-blue-700 transition shrink-0">
                        Search
                    </button>
                </form>

                {{-- Hero buttons --}}
                <div class="flex flex-wrap items-center gap-3 w-full">
                    <a href="#event-list"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                        Browse Webinars
                    </a>
                    <a href="{{ route('employee.webinars.my') }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm font-semibold hover:border-blue-400 hover:text-blue-600 transition">
                        My Webinars
                    </a>
                </div>
            </div>

            {{-- Right: hero image with floating badge cards --}}
            <div class="relative flex justify-center lg:justify-end">
                <div class="relative w-full max-w-[290px] sm:max-w-[432px] lg:contents">
                    <img
                        src="{{ asset('assets/img/vfrty.webp') }}"
                        alt="Live interactive webinars"
                        class="w-full max-w-[432px] h-auto rounded-xl object-contain"
                        fetchpriority="high"
                        decoding="async"
                        onerror="this.style.display='none'"
                    >

                    <div class="absolute top-3 sm:top-6 left-0 lg:left-4 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m15 10 4.553-2.276A1 1 0 0 1 21 8.618v6.764a1 1 0 0 1-1.447.894L15 14M5 18h8a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2Z"/>
                            </svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Live Webinars</span>
                    </div>

                    <div class="absolute bottom-3 sm:bottom-6 left-0 lg:-left-6 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Mentor-Led</span>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- BODY --}}
    <div class="max-w-7xl mx-auto px-4 py-8 grid lg:grid-cols-[260px_1fr_300px] gap-6" id="event-list">

        {{-- LEFT: FILTERS --}}
        <aside class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 h-fit lg:sticky lg:top-6">

            <form method="GET" action="{{ route('employee.webinars') }}">

                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h3 class="flex items-center gap-2 text-base font-semibold text-slate-800">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        Filters
                    </h3>
                    <a href="{{ route('employee.webinars') }}" class="text-sm font-medium text-blue-600 hover:underline whitespace-nowrap">
                        Clear all
                    </a>
                </div>

                <div class="py-4 border-b border-slate-100">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Search Webinars</h4>
                    <input type="text" id="q" name="q" value="{{ $search }}" placeholder="Search webinars..."
                           class="w-full border border-slate-200 rounded-md text-base sm:text-sm py-1.5 px-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                </div>

                <div class="py-4">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Date</h4>

                    <ul class="space-y-1">
                        @foreach(['' => 'All', 'today' => 'Today', 'week' => 'This Week', 'month' => 'This Month'] as $value => $label)
                            @php
                                $isActive = $activeDate === $value || (!$activeDate && $value === '');
                            @endphp
                            <li>
                                <label class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-md text-sm cursor-pointer transition
                                    {{ $isActive ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                                    <input type="radio" name="date" value="{{ $value }}" {{ $isActive ? 'checked' : '' }}
                                           class="accent-blue-600" onchange="this.form.submit()">
                                    {{ $label }}
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <button type="submit"
                        class="w-full whitespace-nowrap rounded-lg bg-blue-600 text-white text-sm font-medium py-2.5 sm:py-2 hover:bg-blue-700 transition">
                    Apply Filters
                </button>

            </form>

        </aside>


        {{-- CENTER: EVENT LIST --}}
        <main>

            <div class="flex items-center justify-between gap-4 mb-5">

                <div>
                    <h2 class="text-[13px] font-bold text-slate-500 uppercase tracking-[0.12em]">
                        {{ $activeSort === 'upcoming' ? 'Upcoming Webinars' : 'All Webinars' }}
                    </h2>
                    <p class="text-sm text-slate-400 mt-1">
                        {{ $events->total() }}
                        {{ \Illuminate\Support\Str::plural('webinar', $events->total()) }}
                        found
                        &middot;
                        {{ $activeSort === 'upcoming' ? 'soonest first' : 'newest first' }}
                    </p>
                </div>

                <form method="GET" action="{{ route('employee.webinars') }}" class="flex items-center gap-2 shrink-0">

                    @foreach(request()->except(['sort', 'page']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach

                    <label class="text-sm font-medium text-slate-500 whitespace-nowrap">Show:</label>

                    <select name="sort" onchange="this.form.submit()"
                            class="border border-slate-200 rounded-md text-base sm:text-sm font-medium py-1.5 px-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                        <option value="all" {{ $activeSort === 'all' ? 'selected' : '' }}>All</option>
                        <option value="upcoming" {{ $activeSort === 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    </select>

                </form>

            </div>


            @if($visibleEvents->isEmpty())

                <div class="bg-white border border-slate-200 rounded-xl text-center text-slate-400 py-14 text-base font-medium">
                    No webinars match your filters right now.
                    Try clearing filters or check back soon.
                </div>

            @else

                <div class="space-y-3">

                    @foreach($visibleEvents as $event)

                        @php
                            $isWorkshop = $event->type === 'workshop';

                            $scheduledDate = \Illuminate\Support\Carbon::parse($event->scheduled_date);

                            $startLabel = $event->scheduled_time && $event->starts_at ? $event->starts_at->format('h:i A') : null;
                            $endLabel   = $event->scheduled_time && $event->ends_at ? $event->ends_at->format('h:i A') : null;

                            $speaker   = $event->speaker_display_name;
                            $bannerUrl = $event->speaker_photo_url;   // card shows the SPEAKER photo; the banner is inside the popup
                        @endphp

                        <article class="bg-white border border-slate-200 rounded-xl px-4 py-3.5 hover:shadow-sm hover:border-slate-300 transition">

                            <div class="flex items-start gap-3">

                                {{-- BANNER --}}
                                @if($bannerUrl)

                                    <img loading="lazy" decoding="async" src="{{ $bannerUrl }}"
                                         alt="{{ $event->title }}"
                                         class="w-14 h-14 object-cover object-top rounded-lg bg-slate-100 shrink-0"
                                         onerror="this.onerror=null; this.style.display='none';">

                                @else

                                    <span class="w-14 h-14 rounded-lg flex items-center justify-center shrink-0
                                        {{ $isWorkshop ? 'bg-emerald-50 text-emerald-600' : 'bg-blue-50 text-blue-600' }}">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                            @if($isWorkshop)
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-2.72a.75.75 0 011.125.65v8.14a.75.75 0 01-1.125.65L15.75 15M4.5 18.75h9a1.5 1.5 0 001.5-1.5v-7.5a1.5 1.5 0 00-1.5-1.5h-9a1.5 1.5 0 00-1.5 1.5v7.5a1.5 1.5 0 001.5 1.5z"/>
                                            @endif
                                        </svg>
                                    </span>

                                @endif


                                <div class="flex-1 min-w-0">

                                    {{-- TITLE + BADGES --}}
                                    <div class="flex items-center flex-wrap gap-2">

                                        <h3 class="text-[14.5px] font-bold text-slate-900 leading-snug tracking-tight">
                                            {{ $event->title }}
                                        </h3>

                                        @if($event->category)
                                            <span class="inline-flex items-center text-[10px] font-bold tracking-wide text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full uppercase shrink-0">
                                                {{ $event->category }}
                                            </span>
                                        @endif

                                        <span class="inline-flex items-center text-[10px] font-bold tracking-wide
                                            {{ $isWorkshop ? 'text-emerald-700 bg-emerald-50' : 'text-blue-700 bg-blue-50' }}
                                            px-2 py-0.5 rounded-full uppercase shrink-0">
                                            {{ $event->type }}
                                        </span>

                                    </div>

                                    {{-- DATE / START&ndash;END / SPEAKER only --}}
                                    <div class="mt-2 space-y-1 text-[12.5px] text-slate-500 font-medium">

                                        <p>
                                            &#128197; {{ $scheduledDate->format('d M, Y') }}
                                        </p>

                                        @if($startLabel)
                                            <p>
                                                &#128338; {{ $startLabel }}@if($endLabel) &ndash; {{ $endLabel }}@endif
                                            </p>
                                        @endif

                                        @if($speaker)
                                            <p>
                                                &#127908; Speaker: <span class="text-slate-700 font-semibold">{{ $speaker }}</span>
                                            </p>
                                        @endif

                                    </div>

                                    {{-- DETAILS POPUP BUTTON + JOIN LINK --}}
                                    <div class="mt-3 event-actions">

                                        @include('webinars.partials._details-button', [
                                            'event' => $event,
                                            'myRegistrations' => $myRegistrations,
                                            'routePrefix' => 'employee',
                                        ])

                                        @include('webinars.partials._join-link', [
                                            'event' => $event,
                                            'myRegistrations' => $myRegistrations
                                        ])

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

                {{-- PAGINATION (blue square boxes) --}}
                @if($events->hasPages())
                    @php
                        $events->withQueryString();
                        $current = $events->currentPage();
                        $last    = $events->lastPage();

                        // window: current +/- 1, always show first & last
                        $pages = collect([1, $last])
                            ->merge(range(max(1, $current - 1), min($last, $current + 1)))
                            ->unique()->sort()->values();

                        $boxBase   = 'inline-flex items-center justify-center w-9 h-9 rounded-md border text-sm font-semibold transition';
                        $boxIdle   = 'border-slate-200 bg-white text-slate-600 hover:bg-blue-600 hover:border-blue-600 hover:text-white';
                        $boxActive = 'border-blue-600 bg-blue-600 text-white shadow-sm shadow-blue-600/30';
                        $boxOff    = 'border-slate-200 bg-slate-50 text-slate-300 cursor-not-allowed';
                    @endphp

                    <nav role="navigation" aria-label="Pagination Navigation" class="mt-6 flex justify-center">
                        <ul class="inline-flex flex-wrap items-center justify-center gap-1.5">

                            {{-- Previous --}}
                            <li>
                                @if($events->onFirstPage())
                                    <span class="{{ $boxBase }} {{ $boxOff }}" aria-disabled="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                    </span>
                                @else
                                    <a href="{{ $events->previousPageUrl() }}#event-list" rel="prev" aria-label="Previous page" class="{{ $boxBase }} {{ $boxIdle }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                    </a>
                                @endif
                            </li>

                            {{-- Page numbers --}}
                            @foreach($pages as $i => $page)
                                @if($i > 0 && $page - $pages[$i - 1] > 1)
                                    <li><span class="inline-flex items-center justify-center w-9 h-9 text-sm font-semibold text-slate-400">&hellip;</span></li>
                                @endif
                                <li>
                                    @if($page === $current)
                                        <span class="{{ $boxBase }} {{ $boxActive }}" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a href="{{ $events->url($page) }}#event-list" aria-label="Go to page {{ $page }}" class="{{ $boxBase }} {{ $boxIdle }}">{{ $page }}</a>
                                    @endif
                                </li>
                            @endforeach

                            {{-- Next --}}
                            <li>
                                @if($events->hasMorePages())
                                    <a href="{{ $events->nextPageUrl() }}#event-list" rel="next" aria-label="Next page" class="{{ $boxBase }} {{ $boxIdle }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                    </a>
                                @else
                                    <span class="{{ $boxBase }} {{ $boxOff }}" aria-disabled="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                    </span>
                                @endif
                            </li>

                        </ul>
                    </nav>
                @endif

            @endif

        </main>


        {{-- RIGHT: CATEGORIES + TIPS --}}
        <aside class="space-y-6">

            {{-- CATEGORIES --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">

                <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Webinar Categories</h3>

                @php
                    $dotColors = ['bg-blue-500','bg-emerald-500','bg-pink-500','bg-amber-500','bg-purple-500','bg-cyan-500'];
                @endphp

                <a href="{{ route('employee.webinars') }}"
                   class="flex items-center justify-between px-2.5 py-1.5 rounded-md text-sm transition
                   {{ !$activeType ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                        All Categories
                    </span>
                    <span class="text-xs {{ !$activeType ? 'text-blue-500' : 'text-slate-400' }}">{{ $counts['all'] }}</span>
                </a>

                @foreach($categories as $i => $cat)
                    <a href="{{ route('employee.webinars', ['q' => $cat->category]) }}"
                       class="flex items-center justify-between px-2.5 py-1.5 rounded-md text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                        <span class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $dotColors[$i % count($dotColors)] }}"></span>
                            {{ $cat->category }}
                        </span>
                        <span class="text-xs text-slate-400">{{ $cat->total }}</span>
                    </a>
                @endforeach

            </div>

            {{-- TIPS --}}
            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5">
                <ul class="space-y-2.5 text-[12.5px] text-slate-600 leading-relaxed">
                    <li>&#10003; Register early, seats can fill up fast.</li>
                    <li>&#10003; The <strong class="text-slate-800">Join Now</strong> button unlocks {{ \App\Models\Webinar::JOIN_MINUTES_BEFORE }} minutes before the session starts.</li>
                    <li>&#10003; Tap <strong class="text-slate-800">View Details</strong> to see the speaker, outcomes and more.</li>
                </ul>
            </div>

        </aside>

    </div>

</div>

{{-- DETAILS POPUP (shared) --}}
@include('webinars.partials._details-modal')

@endsection