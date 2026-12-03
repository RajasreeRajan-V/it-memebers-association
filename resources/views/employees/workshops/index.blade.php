@extends('layouts.app')

@section('content')

{{-- Hide page until Tailwind/CSS is applied (prevents unstyled flash) --}}
<style>
    html.ws-booting #ws-page{opacity:0}
    #ws-page{transition:opacity .18s ease}
</style>
<script>document.documentElement.classList.add('ws-booting');</script>

@php
    $categoryFilter = request('category', '');
    $modeFilter     = request('mode', '');
    $searchQuery    = request('q', '');
    $registeredIds  = $registeredIds ?? [];
    $activeFilterCount = collect([$categoryFilter, $modeFilter])->filter()->count();
    $palette = ['bg-blue-50 text-blue-600', 'bg-orange-50 text-orange-600', 'bg-violet-50 text-violet-600', 'bg-emerald-50 text-emerald-600', 'bg-rose-50 text-rose-600'];
@endphp

<style>
    .line-clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .ws-card{transition:box-shadow .15s ease,border-color .15s ease}

    /* Safety net: icons never explode in size if Tailwind is late */
    :where(#ws-page svg){width:1rem;height:1rem;flex-shrink:0}
    :where(#ws-page img){max-width:100%;height:auto}

    #ws-modal.hidden{display:none}
    @media (max-width:1023px){ #ws-filters-panel.hidden{display:none} }

    #ws-page{overflow-x:clip}

    /* Reserve space for the hero image so layout doesn't jump */
    #ws-hero-img-wrap{min-height:220px}
    @media (min-width:640px){#ws-hero-img-wrap{min-height:320px}}
    @media (min-width:1024px){#ws-hero-img-wrap{min-height:0}}

    /* Stop iOS zoom on focused inputs */
    @media (max-width:1023px){
        input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
        select,textarea{font-size:16px !important}
    }

    #ws-modal{overscroll-behavior:contain}
    #ws-modal-content{overscroll-behavior:contain;-webkit-overflow-scrolling:touch}
    @media (max-width:639px){
        #ws-modal-content{padding-bottom:calc(1.25rem + env(safe-area-inset-bottom))}
    }
    @supports (height:100dvh){
        @media (max-width:639px){ #ws-modal-sheet{max-height:92dvh} }
    }
    @media (prefers-reduced-motion:reduce){ #ws-page,.ws-card{transition:none} }
</style>

<div id="ws-page" class="bg-white min-h-screen">

    {{-- ============ HERO ============ --}}
    <div class="bg-gradient-to-b from-[#F5F8FF] to-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">

            {{-- Left: text content --}}
            <div class="flex flex-col items-start text-left min-w-0">
                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-semibold text-blue-700 bg-blue-100/70 px-3 sm:px-3.5 py-1.5 rounded-full mb-4 sm:mb-5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/></svg>
                    {{ number_format($workshops->total()) }}+ WORKSHOPS AVAILABLE
                </span>

                <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-3 sm:mb-4">
                    Learn Hands-On,<br>
                    <span class="text-blue-600">Grow Your Skills</span>
                </h1>

                <p class="text-slate-500 text-[15px] sm:text-base mb-6 sm:mb-7 max-w-md">
                    Practical, hands-on sessions led by expert mentors to help you build skills alongside your work.
                </p>

                {{-- SLIM SEARCH BAR --}}
                <form action="{{ route($routePrefix.'.index') }}#ws-list" method="GET"
                      class="w-full flex flex-col sm:flex-row sm:items-center bg-white rounded-lg border border-slate-200 shadow-sm p-1 mb-4 gap-1">

                    <div class="relative sm:flex-[1.3] border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                        </svg>
                        <input type="text" name="q" value="{{ $searchQuery }}" placeholder="Workshop title or keyword"
                               class="w-full pl-8 pr-3 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                    <div class="relative sm:flex-1 border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        <select name="category" class="w-full appearance-none pl-8 pr-7 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                            <option value="">All Categories</option>
                            @foreach ($categories as $c)
                                <option value="{{ $c }}" @selected($categoryFilter === $c)>{{ $c }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>

                    <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                    <div class="relative sm:flex-1 border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                            <circle cx="12" cy="11" r="3"/>
                        </svg>
                        <select name="mode" class="w-full appearance-none pl-8 pr-7 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                            <option value="">Any Mode</option>
                            @foreach (['online','offline','hybrid'] as $m)
                                <option value="{{ $m }}" @selected($modeFilter === $m)>{{ ucfirst($m) }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>

                    <button type="submit" class="w-full sm:w-auto px-5 py-2 sm:py-1.5 rounded-md bg-blue-600 text-white text-[13px] font-semibold hover:bg-blue-700 transition shrink-0">
                        Search
                    </button>
                </form>

                {{-- Hero buttons --}}
                <div class="flex flex-wrap items-center gap-3 w-full">
                    <a href="{{ route($routePrefix.'.index') }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
                        Browse Workshops
                    </a>
                    <a href="{{ route($routePrefix.'.my') }}"
                       class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-white border border-slate-200 text-slate-700 text-sm font-semibold hover:border-blue-400 hover:text-blue-600 transition">
                        My Workshops
                    </a>
                </div>
            </div>

            {{-- Right: hero image with floating badge cards --}}
            <div class="relative flex justify-center lg:justify-end">
                <div id="ws-hero-img-wrap" class="relative w-full max-w-[300px] sm:max-w-md lg:contents">
                    <img
                        src="{{ asset('assets/img/lop.webp') }}"
                        alt="Join hands-on workshops"
                        class="w-full max-w-md h-auto rounded-xl object-contain"
                        fetchpriority="high"
                        decoding="async"
                        onerror="this.style.display='none'"
                    >

                    <div class="absolute top-3 sm:top-6 left-0 lg:left-4 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 12h6m-6 4h6M9 8h1M5 21h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"/>
                            </svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Live Workshops</span>
                    </div>

                    <div class="absolute bottom-3 sm:bottom-6 left-0 lg:-left-6 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Get Certified</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ BODY ============ --}}
    <div class="max-w-7xl mx-auto px-4 py-6 sm:py-8 grid lg:grid-cols-[280px_1fr_300px] gap-6">

        {{-- ---------- MOBILE ONLY: Filters toggle ---------- --}}
        <div class="lg:hidden space-y-3 min-w-0">
            <button type="button" id="ws-filters-toggle" aria-expanded="false" aria-controls="ws-filters-panel"
                    class="w-full flex items-center justify-between gap-2 bg-white border border-slate-200 rounded-xl shadow-sm px-4 py-3 text-sm font-semibold text-slate-700">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M7 12h10M10 18h4"/>
                    </svg>
                    Filter Workshops
                    @if ($activeFilterCount > 0)
                        <span class="text-xs font-semibold text-white bg-blue-600 rounded-full px-2 py-0.5">{{ $activeFilterCount }}</span>
                    @endif
                </span>
                <svg data-chevron class="w-4 h-4 text-slate-400 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>

        {{-- ---------- LEFT: Filters ---------- --}}
        <aside id="ws-filters-panel" class="hidden lg:block bg-white rounded-xl border border-slate-200 shadow-sm p-5 h-fit lg:sticky lg:top-6 min-w-0">

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="flex items-center gap-2 text-base font-semibold text-slate-800">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M7 12h10M10 18h4"/>
                    </svg>
                    Filters
                </h3>
                <a href="{{ route($routePrefix.'.index') }}" class="text-sm font-medium text-blue-600 hover:underline">Clear all</a>
            </div>

            {{-- Categories --}}
            <div class="py-4 border-b border-slate-100">
                <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Categories</h4>
                <ul class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    <li>
                        <a href="{{ route($routePrefix.'.index', array_filter(['mode' => $modeFilter, 'q' => $searchQuery])) }}#ws-list"
                           class="flex items-center px-2.5 py-2 lg:py-1.5 rounded-md text-sm transition
                                  {{ $categoryFilter === '' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                            All Categories
                        </a>
                    </li>
                    @foreach ($categories as $c)
                        <li>
                            <a href="{{ route($routePrefix.'.index', array_filter(['category' => $c, 'mode' => $modeFilter, 'q' => $searchQuery])) }}#ws-list"
                               class="flex items-center px-2.5 py-2 lg:py-1.5 rounded-md text-sm transition
                                      {{ $categoryFilter === $c ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                                {{ $c }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <form action="{{ route($routePrefix.'.index') }}#ws-list" method="GET">
                <input type="hidden" name="q" value="{{ $searchQuery }}">
                <input type="hidden" name="category" value="{{ $categoryFilter }}">

                <div class="py-4 border-b border-slate-100">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Mode</h4>
                    <select name="mode" class="w-full border border-slate-200 rounded-md text-sm py-2 lg:py-1.5 px-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                        <option value="">Any Mode</option>
                        @foreach (['online','offline','hybrid'] as $m)
                            <option value="{{ $m }}" @selected($modeFilter === $m)>{{ ucfirst($m) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full rounded-lg bg-blue-600 text-white text-sm font-medium py-2.5 lg:py-2 hover:bg-blue-700 transition">
                        Apply Filters
                    </button>
                </div>
            </form>

            {{-- NAV --}}
            <div class="pt-5 mt-5 border-t border-slate-100 space-y-1">
                <a href="{{ route($routePrefix.'.index') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium bg-blue-50 text-blue-600">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7"/></svg>
                        Browse Workshops
                    </span>
                </a>
                <a href="{{ route($routePrefix.'.my') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        My Workshops
                    </span>
                    @if (count($registeredIds) > 0)
                        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 rounded-full px-2 py-0.5">{{ count($registeredIds) }}</span>
                    @endif
                </a>
            </div>
        </aside>

        {{-- ---------- CENTER: Workshop list ---------- --}}
        <main id="ws-list" class="min-w-0 scroll-mt-4">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm px-4 py-3">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-lg bg-rose-50 text-rose-700 text-sm px-4 py-3">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-rose-50 text-rose-700 text-sm px-4 py-3">{{ $errors->first() }}</div>
            @endif

            <div class="flex items-center justify-between gap-4 mb-4 sm:mb-5">
                <h2 class="text-[12px] sm:text-[13px] font-bold text-slate-500 uppercase tracking-[0.12em] leading-relaxed">
                    Workshops For You <span class="text-slate-400 font-medium normal-case tracking-normal">&middot; {{ number_format($workshops->total()) }} {{ \Illuminate\Support\Str::plural('workshop', $workshops->total()) }} found</span>
                </h2>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-2 mb-4 sm:mb-5">
                <div class="flex items-center gap-6 text-[15px]">
                    <span class="pb-2 -mb-[9px] border-b-2 border-blue-600 text-blue-600 font-semibold tracking-tight">Browse</span>
                    <a href="{{ route($routePrefix.'.my') }}" class="pb-2 -mb-[9px] border-b-2 border-transparent text-slate-500 hover:text-blue-600 font-semibold tracking-tight transition">My Workshops</a>
                </div>
            </div>

            <div class="space-y-3">
                @forelse ($workshops as $w)
                    @php
                        $registered  = in_array($w->id, $registeredIds);
                        $mentorName  = $w->mentor->name ?? 'Mentor';
                        $avatarClass = $palette[crc32($mentorName) % count($palette)];
                        $timeRange   = substr($w->start_time, 0, 5) . ' - ' . substr($w->end_time, 0, 5);
                        $canRegister = !$registered && $w->registrationOpen();
                        $statusLabel = $w->isFull() ? 'Full' : 'Closed';
                    @endphp

                    <article data-ws-open="{{ $w->id }}"
                             class="ws-card bg-white border border-slate-200 rounded-xl px-3.5 sm:px-4 py-3.5 hover:shadow-sm hover:border-slate-300 transition cursor-pointer">
                        <div class="flex items-start gap-3">

                            {{-- Date block --}}
                            <div class="w-12 sm:w-14 shrink-0 rounded-lg bg-blue-50 text-blue-600 text-center py-1.5 leading-tight">
                                <span class="block text-[10px] font-bold uppercase">{{ $w->workshop_date->format('D') }}</span>
                                <span class="block text-xl font-extrabold">{{ $w->workshop_date->format('d') }}</span>
                                <span class="block text-[10px] font-bold uppercase">{{ $w->workshop_date->format('M') }}</span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1.5 sm:gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center flex-wrap gap-2">
                                            <h2 class="text-[14.5px] font-bold text-slate-900 hover:text-blue-600 transition leading-snug tracking-tight">
                                                {{ $w->title }}
                                            </h2>
                                            <span class="inline-flex items-center text-[10px] font-bold tracking-wide text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full uppercase shrink-0">
                                                {{ $w->category }}
                                            </span>
                                        </div>

                                        <p class="text-[12.5px] text-slate-500 font-medium mt-1 sm:truncate">
                                            {{ $mentorName }} &middot; {{ $timeRange }} &middot; {{ ucfirst($w->mode) }}
                                            @if ($w->language) &middot; {{ $w->language }} @endif
                                        </p>

                                        @if ($w->short_description)
                                            <p class="text-[13px] text-slate-500 mt-1.5 line-clamp-2">
                                                {{ \Illuminate\Support\Str::limit($w->short_description, 140) }}
                                            </p>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between gap-3 sm:block sm:text-right shrink-0">
                                        <p class="text-emerald-600 font-bold text-[13.5px]">{{ $w->seats_left }} seats left</p>
                                        <p class="text-[11.5px] text-slate-400 font-medium sm:mt-1">{{ $w->workshop_date->format('M d, Y') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5 mt-2.5 flex-wrap">
                                    <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 capitalize">{{ $w->mode }}</span>
                                    @if ($w->submission_required)
                                        <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-slate-50 text-slate-500 border border-slate-100">Submission required</span>
                                    @endif
                                    @if ($w->certificate_available)
                                        <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-slate-50 text-slate-500 border border-slate-100">Certificate</span>
                                    @endif

                                    @if ($registered)
                                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 inline-flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            Registered
                                        </span>
                                    @elseif (!$canRegister)
                                        <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-500">{{ $statusLabel }}</span>
                                    @endif

                                    <span class="ml-auto text-[12.5px] font-medium text-blue-600 hover:underline py-1 pl-2">View details</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    {{-- Hidden template with full details for the modal --}}
                    <template id="ws-template-{{ $w->id }}">

                        <div class="flex items-start gap-3 sm:gap-4 mb-5 sm:mb-6 pr-12">
                            <div class="w-12 h-12 rounded-xl {{ $avatarClass }} flex items-center justify-center font-bold text-lg shrink-0">
                                {{ strtoupper(substr($mentorName, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-tight break-words">{{ $w->title }}</h2>
                                <span class="inline-block text-[11px] font-semibold tracking-wide text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full mt-1.5 uppercase">
                                    {{ $w->category }}
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3 mb-5 sm:mb-6">
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Mentor</span>
                                <span class="font-semibold text-slate-800 text-sm block break-words">{{ $mentorName }}</span>
                            </div>
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Date</span>
                                <span class="font-semibold text-slate-800 text-sm block">{{ $w->workshop_date->format('M d, Y') }}</span>
                            </div>
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Time</span>
                                <span class="font-semibold text-slate-800 text-sm block">{{ $timeRange }}</span>
                            </div>
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Mode</span>
                                <span class="font-semibold text-slate-800 text-sm block capitalize">{{ $w->mode }}</span>
                            </div>
                            @if ($w->language)
                                <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Language</span>
                                    <span class="font-semibold text-slate-800 text-sm block">{{ $w->language }}</span>
                                </div>
                            @endif
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Seats Left</span>
                                <span class="font-semibold text-slate-800 text-sm block">{{ $w->seats_left }}</span>
                            </div>
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Submission</span>
                                <span class="font-semibold text-slate-800 text-sm block">{{ $w->submission_required ? 'Required' : 'Not required' }}</span>
                            </div>
                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Certificate</span>
                                <span class="font-semibold text-slate-800 text-sm block">{{ $w->certificate_available ? 'Available' : 'Not available' }}</span>
                            </div>
                        </div>

                        @if ($w->short_description)
                            <div class="mb-5 sm:mb-6">
                                <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">About</h3>
                                <p class="text-[15px] sm:text-base text-slate-700 leading-relaxed whitespace-pre-line break-words">{{ $w->short_description }}</p>
                            </div>
                        @endif

                        <div class="flex items-center gap-3 pt-5 sm:pt-6 border-t border-slate-100">
                            @if ($registered)
                                <div class="flex-1 flex items-center gap-2 text-sm font-semibold text-emerald-600 bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    You are registered
                                </div>
                            @elseif ($canRegister)
                                <form method="POST" action="{{ route($routePrefix.'.register', $w) }}" class="flex-1 sm:flex-none">
                                    @csrf
                                    <button type="submit" class="w-full text-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-xl transition-colors">
                                        Register Now
                                    </button>
                                </form>
                            @else
                                <span class="flex-1 sm:flex-none text-center bg-slate-100 text-slate-500 text-sm font-semibold px-6 py-3 rounded-xl cursor-default">
                                    {{ $statusLabel }}
                                </span>
                            @endif

                            <a href="{{ route($routePrefix.'.show', $w) }}"
                               class="flex-1 sm:flex-none text-center bg-slate-50 text-slate-600 hover:text-blue-600 text-sm font-semibold px-6 py-3 rounded-xl transition-colors">
                                Full Details
                            </a>
                        </div>
                    </template>
                @empty
                    <div class="text-center text-slate-400 py-14 text-base font-medium">
                        No workshops match your filters.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">{{ $workshops->onEachSide(1)->fragment('ws-list')->links() }}</div>
        </main>

        {{-- ---------- RIGHT: Promo cards ---------- --}}
        <aside class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1 content-start min-w-0">

            <div class="rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 p-5 sm:p-6 text-white">
                <h3 class="font-semibold text-lg mb-3">Level Up Your Skills</h3>
                <p class="text-sm text-blue-100 leading-6 mb-5">
                    Join live workshops, learn from experienced mentors and earn certificates to showcase your growth.
                </p>
                <div class="space-y-2 text-sm mb-5">
                    <div class="flex items-center gap-2"><span>&#127891;</span><span>Expert Mentors</span></div>
                    <div class="flex items-center gap-2"><span>&#128196;</span><span>Certificates</span></div>
                    <div class="flex items-center gap-2"><span>&#128640;</span><span>Hands-On Practice</span></div>
                </div>
                <a href="{{ route($routePrefix.'.my') }}" class="inline-block bg-white text-blue-600 text-sm font-semibold px-4 py-2.5 rounded-lg hover:bg-white/90 transition">
                    My Workshops
                </a>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-sm text-slate-800 mb-1.5">Learn From Anywhere</h3>
                <p class="text-xs text-slate-500 leading-relaxed mb-4">Explore online workshops you can join from home.</p>
                <a href="{{ route($routePrefix.'.index', ['mode' => 'online']) }}#ws-list"
                   class="inline-flex items-center gap-1.5 text-blue-600 text-sm font-semibold hover:underline">
                    Explore Online Workshops
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-sm text-slate-800 mb-1.5">Hands-On Sessions</h3>
                <p class="text-xs text-slate-500 leading-relaxed mb-4">Prefer learning in person? Browse offline workshops near you.</p>
                <a href="{{ route($routePrefix.'.index', ['mode' => 'offline']) }}#ws-list"
                   class="inline-flex items-center gap-1.5 text-blue-600 text-sm font-semibold hover:underline">
                    Explore Offline Workshops
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </aside>
    </div>
</div>

{{-- ================= WORKSHOP DETAILS MODAL ================= --}}
<div id="ws-modal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-end sm:items-center justify-center p-0 sm:p-4 sm:pt-20 overflow-y-auto">
    <div id="ws-modal-sheet" class="bg-white rounded-t-2xl sm:rounded-2xl max-w-2xl w-full my-0 sm:my-8 relative shadow-2xl max-h-[90vh] flex flex-col">
        <button id="ws-modal-close" type="button" aria-label="Close"
                class="absolute top-4 right-4 sm:top-5 sm:right-5 w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-500 hover:text-slate-800 shadow-sm z-20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
        <div id="ws-modal-content" class="p-5 pt-6 sm:p-8 overflow-y-auto"></div>
    </div>
</div>

<script>
(function () {
    // ---------- Reveal page once styles are ready ----------
    var root = document.documentElement;
    var revealed = false;
    function reveal() {
        if (revealed) return;
        revealed = true;
        requestAnimationFrame(function () {
            requestAnimationFrame(function () { root.classList.remove('ws-booting'); });
        });
    }
    if (document.readyState === 'complete') {
        setTimeout(reveal, 30);
    } else {
        window.addEventListener('load', function () { setTimeout(reveal, 30); });
    }
    setTimeout(reveal, 2000);
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { revealed = false; reveal(); }
    });

    // ---------- Mobile filters toggle ----------
    var toggle = document.getElementById('ws-filters-toggle');
    var panel  = document.getElementById('ws-filters-panel');
    if (toggle && panel) {
        toggle.addEventListener('click', function () {
            var isHidden = panel.classList.toggle('hidden');
            toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            var chevron = toggle.querySelector('[data-chevron]');
            if (chevron) chevron.classList.toggle('rotate-180', !isHidden);
        });
    }

    // ---------- Modal ----------
    var modal   = document.getElementById('ws-modal');
    var content = document.getElementById('ws-modal-content');
    var scrollY = 0;

    function lockScroll() {
        scrollY = window.scrollY || window.pageYOffset || 0;
        document.body.style.position = 'fixed';
        document.body.style.top = '-' + scrollY + 'px';
        document.body.style.left = '0';
        document.body.style.right = '0';
        document.body.style.width = '100%';
    }
    function unlockScroll() {
        document.body.style.position = '';
        document.body.style.top = '';
        document.body.style.left = '';
        document.body.style.right = '';
        document.body.style.width = '';
        window.scrollTo(0, scrollY);
    }

    function openModal(id) {
        var tpl = document.getElementById('ws-template-' + id);
        if (!tpl) return;
        content.innerHTML = '';
        content.appendChild(tpl.content.cloneNode(true));
        if (modal.classList.contains('hidden')) lockScroll();
        modal.classList.remove('hidden');
        content.scrollTop = 0;
    }

    function closeModal() {
        if (modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        content.innerHTML = '';
        unlockScroll();
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#ws-modal-close') || e.target.id === 'ws-modal') {
            closeModal();
            return;
        }
        var trigger = e.target.closest('[data-ws-open]');
        if (trigger) openModal(trigger.getAttribute('data-ws-open'));
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    // Auto-open via ?open_workshop=ID
    var openId = new URLSearchParams(window.location.search).get('open_workshop');
    if (openId && document.getElementById('ws-template-' + openId)) openModal(openId);
})();
</script>

@endsection