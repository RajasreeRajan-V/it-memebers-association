@extends('layouts.app')

@section('content')

@include('employees.jobs._styles')
@include('employees.jobs._scripts')

{{-- ================= FLASH / GLITCH FIX (must run before first paint) ================= --}}
<style>
    html.jobs-booting #jobs-page{opacity:0}
    #jobs-page{transition:opacity .18s ease}
</style>
<script>document.documentElement.classList.add('jobs-booting');</script>

{{-- Holds the CSRF token for the AJAX apply/save calls below --}}
<div id="csrf-holder" data-token="{{ csrf_token() }}" class="hidden"></div>

@php
    use Illuminate\Support\Str;

    // Mobile "My Job Activity" tiles (same destinations as the desktop sidebar)
    $activityTiles = [
        [
            'label' => 'Saved Jobs', 'desc' => 'Jobs you bookmarked',
            'route' => 'employee.jobs.saved', 'count' => $savedJobsCount ?? 0,
            'tint'  => 'bg-blue-50 text-blue-600', 'badge' => 'bg-blue-600 text-white',
            'icon'  => 'M5 5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16l-7-4-7 4V5Z',
        ],
        [
            'label' => 'Applied Jobs', 'desc' => 'Applications you sent',
            'route' => 'employee.jobs.applied', 'count' => $appliedJobsCount ?? 0,
            'tint'  => 'bg-emerald-50 text-emerald-600', 'badge' => 'bg-emerald-600 text-white',
            'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        ],
        [
            'label' => 'My Proposals', 'desc' => 'Bids on contract projects',
            'route' => 'employee.projects.proposals', 'count' => $proposalsCount ?? 0,
            'tint'  => 'bg-amber-50 text-amber-600', 'badge' => 'bg-amber-500 text-white',
            'icon'  => 'M9 5H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m0 0h2a2 2 0 0 1 2 2v3m-6 4h6m-6 4h6',
        ],
        [
            'label' => 'Interviews', 'desc' => 'Scheduled interviews',
            'route' => 'employee.jobs.interviews', 'count' => $interviewsCount ?? 0,
            'tint'  => 'bg-violet-50 text-violet-600', 'badge' => 'bg-violet-600 text-white',
            'icon'  => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z',
        ],
        [
            'label' => 'In Progress', 'desc' => 'Being reviewed by employer',
            'route' => 'employee.jobs.inProgress', 'count' => $inprogress ?? 0,
            'tint'  => 'bg-orange-50 text-orange-600', 'badge' => 'bg-orange-500 text-white',
            'icon'  => 'M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        ],
        [
            'label' => 'Hired', 'desc' => 'Jobs you got selected for',
            'route' => 'employee.jobs.hired', 'count' => $hiredJobsCount ?? 0,
            'tint'  => 'bg-emerald-50 text-emerald-600', 'badge' => 'bg-emerald-600 text-white',
            'icon'  => 'M9 6V5a3 3 0 0 1 3-3 3 3 0 0 1 3 3v1m-9 3h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Zm6 4 2 2 4-4',
        ],
    ];

    // Number of active filters (shown on the mobile "Filters" button)
    $activeFilterCount = collect(['category', 'employment_type', 'work_mode'])
        ->filter(fn ($k) => !empty($filters[$k] ?? null))
        ->count();
@endphp

{{-- ================= PAGE STYLES ================= --}}
<style>
    .line-clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .job-card{transition:box-shadow .15s ease,border-color .15s ease}

    .no-scrollbar{-ms-overflow-style:none;scrollbar-width:none}
    .no-scrollbar::-webkit-scrollbar{display:none}

    /* Safety net: nothing explodes in size if Tailwind is late */
    :where(#jobs-page svg){width:1rem;height:1rem;flex-shrink:0}
    :where(#jobs-page img){max-width:100%;height:auto}

    #job-modal.hidden{display:none !important}
    #csrf-holder{display:none}
    @media (max-width:1023px){
        #filters-panel.hidden{display:none}
    }

    .activity-summary{list-style:none}
    .activity-summary::-webkit-details-marker{display:none}
    .activity-summary::marker{content:''}

    #jobs-page{overflow-x:clip}

    #hero-img-wrap{min-height:220px}
    @media (min-width:640px){#hero-img-wrap{min-height:320px}}

    /* iOS Safari: stop zoom on focus */
    @media (max-width:1023px){
        input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):not([type="submit"]):not([type="button"]),
        select,
        textarea{
            font-size:16px !important;
        }
    }

    /* ===== Job modal: always sits BELOW the navbar, never runs under it ===== */
    #job-modal{
        overscroll-behavior:contain;
    }
    /* Centered in the viewport with equal space on top and bottom.
       The dark overlay (z-9999) covers the navbar, so no navbar offset is needed. */
    #job-modal-sheet{
        max-height:calc(100vh - 2rem);
    }
    @supports (height:100dvh){
        #job-modal-sheet{
            max-height:calc(100dvh - 2rem);
        }
    }
    @media (max-width:639px){
        #job-modal-sheet{max-height:92vh}
        @supports (height:100dvh){
            #job-modal-sheet{max-height:92dvh}
        }
    }
    #job-modal-content{overscroll-behavior:contain;-webkit-overflow-scrolling:touch}
    @media (max-width:639px){
        #job-modal-content{padding-bottom:calc(1.25rem + env(safe-area-inset-bottom))}
    }

    /* ---------- Pagination ---------- */
    .pg-wrap{display:flex;flex-direction:column;align-items:center;gap:12px}
    @media (min-width:640px){
        .pg-wrap{flex-direction:row;justify-content:space-between}
    }
    .pg-info{font-size:14px;font-weight:500;color:#94a3b8}
    .pg-list{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:center}
    .pg-btn{
        display:inline-flex;align-items:center;justify-content:center;
        min-width:40px;height:40px;padding:0 12px;
        border-radius:6px;border:1px solid #e2e8f0;background:#fff;
        font-size:15px;font-weight:600;color:#334155;line-height:1;
        transition:background-color .15s ease,border-color .15s ease,color .15s ease,box-shadow .15s ease;
    }
    a.pg-btn:hover{border-color:#93c5fd;color:#2563eb;background:#f8fbff}
    .pg-btn.is-active{background:#2563eb;border-color:#2563eb;color:#fff;cursor:default;box-shadow:0 1px 2px rgba(37,99,235,.35)}
    .pg-btn.is-disabled{background:#f8fafc;border-color:#eef2f7;color:#cbd5e1;cursor:default}
    .pg-btn svg{width:16px;height:16px}

    @media (prefers-reduced-motion:reduce){
        #jobs-page,.job-card,.pg-btn{transition:none}
    }
</style>

<div id="jobs-page" class="bg-white min-h-screen">

    {{-- ============ HERO (content left, image right) ============ --}}
    <div class="bg-gradient-to-b from-[#F5F8FF] to-white border-b border-slate-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid lg:grid-cols-2 gap-8 lg:gap-10 items-center">

            {{-- Left: text content --}}
            <div class="flex flex-col items-start text-left min-w-0">
                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs font-semibold text-blue-700 bg-blue-100/70 px-3 sm:px-3.5 py-1.5 rounded-full mb-4 sm:mb-5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2 3 14h7l-1 8 11-14h-7l0-6z"/></svg>
                    {{ number_format($jobsCount) }}+ OPEN ROLES THIS WEEK
                </span>

                <h1 class="text-3xl sm:text-5xl font-bold text-slate-900 leading-tight mb-3 sm:mb-4">
                    Find the Right Job,<br>
                    <span class="text-blue-600">Build Your Future</span>
                </h1>

                <p class="text-slate-500 text-[15px] sm:text-base mb-6 sm:mb-7 max-w-md">
                    Explore thousands of opportunities from vetted employers and take the
                    next step in your career journey.
                </p>

                {{-- SLIM SEARCH BAR --}}
                <form action="{{ route('employee.jobs.index') }}#jobs-list" method="GET"
                      class="w-full flex flex-col sm:flex-row sm:items-center bg-white rounded-lg border border-slate-200 shadow-sm p-1 mb-4 gap-1">

                    <div class="relative sm:flex-[1.3] border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/>
                        </svg>
                        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="100"
                               placeholder="Job title, keywords or company"
                               class="w-full pl-8 pr-3 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                    <div class="relative sm:flex-1 border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.828 0l-4.243-4.243a8 8 0 1 1 11.314 0Z"/>
                            <circle cx="12" cy="11" r="3"/>
                        </svg>
                        <input type="text" name="location" value="{{ $filters['location'] ?? '' }}" maxlength="100"
                               placeholder="Location"
                               class="w-full pl-8 pr-3 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 placeholder-slate-400 focus:outline-none">
                    </div>

                    <div class="hidden sm:block w-px h-5 bg-slate-200"></div>

                    <div class="relative sm:flex-1 border border-slate-200 sm:border-0 rounded-md">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 6h16M7 12h10M10 18h4"/>
                        </svg>
                        <select name="category" class="w-full appearance-none pl-8 pr-7 py-2 sm:py-1.5 rounded-md text-[13px] text-slate-700 bg-transparent focus:outline-none cursor-pointer">
                            <option value="">All Categories</option>
                            @foreach (config('job_categories') as $value => $category)
                                <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $category['label'] }}</option>
                            @endforeach
                        </select>
                        <svg class="absolute right-2.5 top-1/2 -translate-y-1/2 w-3 h-3 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>

                    <input type="hidden" name="employment_type" value="{{ $filters['employment_type'] ?? '' }}">
                    <input type="hidden" name="work_mode" value="{{ $filters['work_mode'] ?? '' }}">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? '' }}">

                    <button type="submit" class="w-full sm:w-auto px-5 py-2 sm:py-1.5 rounded-md bg-blue-600 text-white text-[13px] font-semibold hover:bg-blue-700 transition shrink-0">
                        Search
                    </button>
                </form>

                {{-- Popular tags --}}
                <div class="flex flex-wrap items-center justify-start gap-2 text-sm w-full">
                    <span class="text-slate-400 font-medium mr-1 shrink-0">Popular:</span>
                    @foreach (['Web Developer','Flutter Developer', 'Data Analyst'] as $tag)
                        <a href="{{ route('employee.jobs.index', ['q' => $tag]) }}"
                           class="shrink-0 px-3 sm:px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-slate-600 hover:border-blue-400 hover:text-blue-600 transition whitespace-nowrap">
                            {{ $tag }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Right: hero image with floating badge cards --}}
            <div class="relative flex justify-center lg:justify-end">
                <div id="hero-img-wrap" class="relative w-full max-w-[300px] sm:max-w-md lg:contents">
                    <img
                        src="{{ asset('assets/img/bagg.webp') }}"
                        alt="Find your next job"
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
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Applications</span>
                    </div>

                    <div class="absolute bottom-3 sm:bottom-6 left-0 lg:-left-6 flex items-center gap-2 bg-white rounded-xl shadow-lg shadow-blue-900/10 px-3 sm:px-4 py-2 sm:py-2.5">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-slate-800 whitespace-nowrap">Browse The Jobs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ BODY ============ --}}
    <div class="max-w-7xl mx-auto px-4 py-6 sm:py-8 grid lg:grid-cols-[280px_1fr_300px] gap-6">

        {{-- ---------- MOBILE ONLY: "My Job Activity" card + Filters toggle ---------- --}}
        <div class="lg:hidden space-y-3 min-w-0">

            <details open class="group bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <summary class="activity-summary flex items-center justify-between gap-3 px-4 py-3.5 cursor-pointer select-none">
                    <span class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 6V5a3 3 0 0 1 3-3 3 3 0 0 1 3 3v1m-9 3h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Z"/>
                            </svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-[15px] font-bold text-slate-900 leading-tight">My Job Activity</span>
                            <span class="block text-xs text-slate-500 mt-0.5 leading-snug">Track saved jobs, applications &amp; offers</span>
                        </span>
                    </span>
                    <span class="w-8 h-8 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-slate-500 transition-transform duration-200 group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                </summary>

                <div class="px-3 pb-3 pt-0.5">
                    <div class="grid grid-cols-2 gap-2.5">
                        @foreach ($activityTiles as $tile)
                            <a href="{{ route($tile['route']) }}"
                               class="relative flex items-center gap-2.5 rounded-xl border border-slate-100 bg-slate-50/70 p-3 active:bg-slate-100 hover:border-slate-200 transition {{ !empty($tile['wide']) ? 'col-span-2' : '' }}">
                                <span class="w-9 h-9 rounded-lg {{ $tile['tint'] }} flex items-center justify-center shrink-0">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="{{ $tile['icon'] }}"/>
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1 {{ ($tile['count'] > 0 && empty($tile['wide'])) ? 'pr-4' : '' }}">
                                    <span class="block text-[13px] font-semibold text-slate-800 leading-tight">{{ $tile['label'] }}</span>
                                    <span class="block text-[11px] text-slate-500 leading-snug mt-0.5">{{ $tile['desc'] }}</span>
                                </span>
                                @if ($tile['count'] > 0)
                                    <span class="{{ !empty($tile['wide']) ? '' : 'absolute top-2 right-2' }} min-w-[20px] h-5 px-1.5 rounded-full {{ $tile['badge'] }} text-[11px] font-bold flex items-center justify-center shrink-0">
                                        {{ $tile['count'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </details>

            <button type="button" id="filters-toggle" aria-expanded="false" aria-controls="filters-panel"
                    class="w-full flex items-center justify-between gap-2 bg-white border border-slate-200 rounded-xl shadow-sm px-4 py-3 text-sm font-semibold text-slate-700">
                <span class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M7 12h10M10 18h4"/>
                    </svg>
                    Filter Jobs
                    @if ($activeFilterCount > 0)
                        <span class="text-xs font-semibold text-white bg-blue-600 rounded-full px-2 py-0.5">{{ $activeFilterCount }}</span>
                    @endif
                </span>
                <svg data-chevron class="w-4 h-4 text-slate-400 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>

        {{-- ---------- LEFT: Filters (collapsible on mobile) ---------- --}}
        <aside id="filters-panel" class="hidden lg:block bg-white rounded-xl border border-slate-200 shadow-sm p-5 h-fit lg:sticky lg:top-6 min-w-0">

            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="flex items-center gap-2 text-base font-semibold text-slate-800">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M7 12h10M10 18h4"/>
                    </svg>
                    Filters
                </h3>
                <a href="{{ route('employee.jobs.index') }}" class="text-sm font-medium text-blue-600 hover:underline">Clear all</a>
            </div>

            {{-- Categories --}}
            <div class="py-4 border-b border-slate-100">
                <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Categories</h4>
                <ul class="space-y-1 max-h-72 overflow-y-auto pr-1">
                    @php $activeCategory = $filters['category'] ?? ''; @endphp
                    <li>
                        <a href="{{ route('employee.jobs.index') }}#jobs-list"
                           class="flex items-center px-2.5 py-2 lg:py-1.5 rounded-md text-sm transition
                                  {{ $activeCategory === '' ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                            All Categories
                        </a>
                    </li>
                    @foreach (config('job_categories') as $value => $category)
                        @php $isActive = $activeCategory === $value; @endphp
                        <li>
                            <a href="{{ route('employee.jobs.index', array_filter(['category' => $value])) }}#jobs-list"
                               class="flex items-center px-2.5 py-2 lg:py-1.5 rounded-md text-sm transition
                                      {{ $isActive ? 'bg-blue-50 text-blue-600 font-medium' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-800' }}">
                                {{ $category['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <form action="{{ route('employee.jobs.index') }}#jobs-list" method="GET">
                <input type="hidden" name="q" value="{{ $filters['q'] ?? '' }}">
                <input type="hidden" name="category" value="{{ $filters['category'] ?? '' }}">

                {{-- Job Type --}}
                <div class="py-4 border-b border-slate-100">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Job Type</h4>
                    <select name="employment_type" class="w-full border border-slate-200 rounded-md text-sm py-2 lg:py-1.5 px-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                        <option value="" {{ ($filters['employment_type'] ?? '') === '' ? 'selected' : '' }}>All Job Types</option>
                        <option value="full-time" {{ ($filters['employment_type'] ?? '') === 'full-time' ? 'selected' : '' }}>Full Time</option>
                        <option value="part-time" {{ ($filters['employment_type'] ?? '') === 'part-time' ? 'selected' : '' }}>Part Time</option>
                        <option value="contract" {{ ($filters['employment_type'] ?? '') === 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="freelance" {{ ($filters['employment_type'] ?? '') === 'freelance' ? 'selected' : '' }}>Freelance</option>
                    </select>
                </div>

                {{-- Work Mode --}}
                <div class="py-4 border-b border-slate-100">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Work Mode</h4>
                    <select name="work_mode" class="w-full border border-slate-200 rounded-md text-sm py-2 lg:py-1.5 px-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                        <option value="" {{ ($filters['work_mode'] ?? '') === '' ? 'selected' : '' }}>All Modes</option>
                        <option value="onsite" {{ ($filters['work_mode'] ?? '') === 'onsite' ? 'selected' : '' }}>Onsite</option>
                        <option value="hybrid" {{ ($filters['work_mode'] ?? '') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="remote" {{ ($filters['work_mode'] ?? '') === 'remote' ? 'selected' : '' }}>Remote</option>
                    </select>
                </div>

                {{-- Sort By --}}
                <div class="py-4">
                    <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Sort By</h4>
                    <select name="sort" class="w-full border border-slate-200 rounded-md text-sm py-2 lg:py-1.5 px-2 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                        <option value="relevant" {{ ($filters['sort'] ?? 'relevant') === 'relevant' ? 'selected' : '' }}>Most Relevant</option>
                        <option value="newest" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest</option>
                    </select>
                </div>

                <button type="submit" class="w-full rounded-lg bg-blue-600 text-white text-sm font-medium py-2.5 lg:py-2 hover:bg-blue-700 transition">
                    Apply Filters
                </button>
            </form>

            {{-- ---------- SAVED / APPLIED / etc NAV ---------- --}}
            <div class="pt-5 mt-5 border-t border-slate-100 space-y-1">
                <a href="{{ route('employee.jobs.saved') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16l-7-4-7 4V5Z"/></svg>
                        Saved Jobs
                    </span>
                    @if (($savedJobsCount ?? 0) > 0)
                        <span class="text-xs font-semibold text-blue-500 bg-blue-50 rounded-full px-2 py-0.5">{{ $savedJobsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('employee.jobs.applied') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Applied Jobs
                    </span>
                    @if (($appliedJobsCount ?? 0) > 0)
                        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 rounded-full px-2 py-0.5">{{ $appliedJobsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('employee.projects.proposals') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m0 0h2a2 2 0 0 1 2 2v3m-6 4h6m-6 4h6"/></svg>
                        My Proposals
                    </span>
                    @if (($proposalsCount ?? 0) > 0)
                        <span class="text-xs font-semibold text-amber-600 bg-amber-50 rounded-full px-2 py-0.5">{{ $proposalsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('employee.jobs.interviews') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z"/></svg>
                        Interviews
                    </span>
                    @if (($interviewsCount ?? 0) > 0)
                        <span class="text-xs font-semibold text-blue-500 bg-blue-50 rounded-full px-2 py-0.5">{{ $interviewsCount }}</span>
                    @endif
                </a>
                <a href="{{ route('employee.jobs.inProgress') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        In Progress
                    </span>
                    @if (($inprogress ?? 0) > 0)
                        <span class="text-xs font-semibold text-amber-600 bg-amber-50 rounded-full px-2 py-0.5">{{ $inprogress }}</span>
                    @endif
                </a>
                <a href="{{ route('employee.jobs.hired') }}"
                   class="flex items-center justify-between gap-2 rounded-md px-2.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition">
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6V5a3 3 0 0 1 3-3 3 3 0 0 1 3 3v1m-9 3h12a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2Zm6 4 2 2 4-4"/></svg>
                        Hired
                    </span>
                    @if (($hiredJobsCount ?? 0) > 0)
                        <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 rounded-full px-2 py-0.5">{{ $hiredJobsCount }}</span>
                    @endif
                </a>
            </div>
        </aside>

        {{-- ---------- CENTER: Tabs + Job list ---------- --}}
        <main id="jobs-list" class="min-w-0 scroll-mt-4">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-rose-50 text-rose-700 text-sm px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif

            @error('email')
                <div class="mb-4 rounded-lg bg-rose-50 text-rose-700 text-sm px-4 py-3">
                    {{ $message }}
                </div>
            @enderror

            <div class="flex items-center justify-between gap-4 mb-4 sm:mb-5">
                <h2 class="text-[12px] sm:text-[13px] font-bold text-slate-500 uppercase tracking-[0.12em] leading-relaxed">
                    Jobs For You <span class="text-slate-400 font-medium normal-case tracking-normal">&middot; {{ number_format($jobsCount) }} {{ Str::plural('job', $jobsCount) }} found</span>
                </h2>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-2 mb-4 sm:mb-5">
                <div class="flex items-center gap-6 text-[15px]">
                    <span class="pb-2 -mb-[9px] border-b-2 border-blue-600 text-blue-600 font-semibold tracking-tight">
                        All Jobs
                    </span>
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-slate-500">
                    Sort by:
                    <select name="sort" onchange="updateSort(this.value)" class="border border-slate-200 rounded-md text-sm font-medium py-1.5 px-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                        <option value="relevant" {{ ($filters['sort'] ?? 'relevant') === 'relevant' ? 'selected' : '' }}>Most Relevant</option>
                        <option value="newest" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest</option>
                    </select>
                </label>
            </div>

            <div class="space-y-3">
                @forelse ($jobs as $job)
                    @php
                        // FIX: listing_type can be null for normal jobs -> always fall back to "job"
                        $lt = $job->listing_type ?: 'job';
                        $isProject = $lt === 'project';

                        $companyName = $job->employer?->displayCompanyName('Company') ?? 'Company';

                        $companyLogo = $job->employer->employerRegistration->company_logo ?? null;

                        $location = collect([$job->city, $job->state, $job->country])
                            ->filter()
                            ->implode(', ') ?: 'Location not specified';

                        if ($isProject) {
                            $employmentType = $job->project_type === 'hourly' ? 'Hourly Contract' : 'Fixed-Price Contract';
                            $payDisplay = $job->budget ?: 'Budget not disclosed';
                            $experienceDisplay = $job->experience_level ? ucfirst($job->experience_level) : null;
                            $extraMeta = $job->duration ?: null;
                        } else {
                            $employmentType = $job->employment_type
                                ? ucfirst(str_replace('-', ' ', $job->employment_type))
                                : null;
                            $payDisplay = $job->salary ?: 'Not disclosed';
                            $experienceDisplay = $job->experience;
                            $extraMeta = null;
                        }

                        $skills = is_array($job->skills) ? $job->skills : [];

                        $palette = ['bg-blue-50 text-blue-600', 'bg-orange-50 text-orange-600', 'bg-violet-50 text-violet-600', 'bg-emerald-50 text-emerald-600', 'bg-rose-50 text-rose-600'];
                        $avatarClass = $palette[crc32($companyName) % count($palette)];

                        $isSaved = !$isProject && in_array($job->id, $savedJobIds ?? []);
                        $hasApplied = !$isProject && in_array($job->id, $appliedJobIds ?? []);
                        $hasProposed = $isProject && in_array($job->id, $appliedProjectIds ?? []);
                    @endphp

                    <article data-job-open="{{ $lt }}-{{ $job->id }}"
                             class="job-card bg-white border rounded-xl px-3.5 sm:px-4 py-3.5 hover:shadow-sm hover:border-slate-300 transition cursor-pointer {{ $isProject ? 'border-amber-200 bg-amber-50/30' : 'border-slate-200' }}">
                        <div class="flex items-start gap-3">
                            @if ($companyLogo)
                                <img src="{{ tln_media_url($companyLogo) }}" alt="{{ $companyName }}"
                                     width="48" height="48" loading="lazy" decoding="async"
                                     class="w-11 h-11 sm:w-12 sm:h-12 object-cover rounded-lg bg-slate-100 shrink-0">
                            @else
                                <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-lg {{ $avatarClass }} flex items-center justify-center shrink-0">
                                    <span class="font-bold text-lg">{{ strtoupper(substr($companyName, 0, 1)) }}</span>
                                </div>
                            @endif

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1.5 sm:gap-3">
                                    <div class="min-w-0">
                                        <div class="flex items-center flex-wrap gap-2">
                                            <h2 class="text-[14.5px] font-bold text-slate-900 hover:text-blue-600 transition leading-snug tracking-tight">
                                                {{ $job->title }}
                                            </h2>
                                            @if ($isProject)
                                                <span title="Contract project posted specifically for employees, not a regular job listing."
                                                      class="inline-flex items-center gap-1 text-[10px] font-bold tracking-wide text-amber-700 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded-full uppercase shrink-0">
                                                    Contract Project
                                                </span>
                                            @elseif ($employmentType)
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold tracking-wide text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full uppercase shrink-0">
                                                    {{ $employmentType }}
                                                </span>
                                            @endif
                                        </div>

                                        <p class="text-[12.5px] text-slate-500 font-medium mt-1 sm:truncate">
                                            {{ $companyName }} &middot; {{ $location }}
                                        </p>

                                        @if ($experienceDisplay || $extraMeta)
                                            <p class="text-[12.5px] text-slate-500 font-medium mt-0.5 flex flex-wrap items-center gap-x-3 gap-y-0.5">
                                                @if ($experienceDisplay)
                                                    <span>Experience: {{ $experienceDisplay }}</span>
                                                @endif
                                                @if ($extraMeta)
                                                    <span>{{ $extraMeta }}</span>
                                                @endif
                                            </p>
                                        @endif
                                    </div>

                                    <div class="flex items-center justify-between gap-3 sm:block sm:text-right shrink-0">
                                        <p class="text-emerald-600 font-bold text-[13.5px]">
                                            {{ $payDisplay }}
                                        </p>
                                        <p class="text-[11.5px] text-slate-400 font-medium sm:mt-1">
                                            {{ $job->created_at?->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5 mt-2.5 flex-wrap">
                                    @if ($job->work_mode)
                                        <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-blue-50 text-blue-600 capitalize">{{ $job->work_mode }}</span>
                                    @endif
                                    @foreach (array_slice($skills, 0, 4) as $tag)
                                        <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-slate-50 text-slate-500 border border-slate-100">{{ $tag }}</span>
                                    @endforeach

                                    <span id="job-tags-{{ $lt }}-{{ $job->id }}" class="contents">
                                        @if ($hasApplied)
                                            <span class="applied-chip-{{ $job->id }} text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 inline-flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                Applied
                                            </span>
                                        @endif
                                        @if ($hasProposed)
                                            <span class="proposal-chip-{{ $job->id }} text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600">Proposal Sent</span>
                                        @endif
                                    </span>

                                    @if (!$isProject)
                                        <button type="button"
                                                class="job-save-btn ml-auto flex items-center gap-1 text-[12.5px] font-medium transition py-1 pl-2 {{ $isSaved ? 'text-blue-600' : 'text-slate-400 hover:text-blue-500' }}"
                                                data-context="card" data-job-id="{{ $job->id }}"
                                                data-save-url="{{ route('employee.jobs.save', $job->id) }}"
                                                data-saved="{{ $isSaved ? '1' : '0' }}"
                                                aria-label="{{ $isSaved ? 'Unsave job' : 'Save job' }}">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="{{ $isSaved ? 'currentColor' : 'none' }}">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16l-7-4-7 4V5Z"/>
                                            </svg>
                                            {{ $isSaved ? 'Saved' : 'Save' }}
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>

                    {{-- Hidden template with FULL details. JS copies this into the modal. --}}
                    <template id="job-template-{{ $lt }}-{{ $job->id }}">

                        {{-- Header --}}
                        <div class="flex items-start gap-3 sm:gap-4 mb-5 sm:mb-6 pr-12">
                            @if ($companyLogo)
                                <img src="{{ tln_media_url($companyLogo) }}" alt="{{ $companyName }}"
                                     width="48" height="48"
                                     class="w-12 h-12 rounded-xl object-cover shrink-0 border border-slate-100">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg shrink-0">
                                    {{ strtoupper(substr($companyName, 0, 1)) }}
                                </div>
                            @endif

                            <div class="min-w-0">
                                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-tight break-words">{{ $job->title }}</h2>
                                <span class="inline-block text-[11px] font-semibold tracking-wide text-blue-600 bg-blue-50 px-2.5 py-1 rounded-full mt-1.5 uppercase">
                                    {{ $isProject ? 'Contract Project' : ($employmentType ?: 'Job') }}
                                </span>
                            </div>
                        </div>

                        {{-- Meta tiles --}}
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3 mb-5 sm:mb-6">

                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Company</span>
                                <span class="font-semibold text-slate-800 text-sm block break-words">{{ $companyName }}</span>
                            </div>

                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Location</span>
                                <span class="font-semibold text-slate-800 text-sm block break-words">{{ $location }}</span>
                            </div>

                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">{{ $isProject ? 'Budget' : 'Salary' }}</span>
                                <span class="font-semibold text-slate-800 text-sm block break-words">{{ $payDisplay }}</span>
                            </div>

                            <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Posted</span>
                                <span class="font-semibold text-slate-800 text-sm block">{{ $job->created_at?->format('M d, Y') ?? '-' }}</span>
                            </div>

                            @if ($employmentType)
                                <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">{{ $isProject ? 'Contract Type' : 'Employment Type' }}</span>
                                    <span class="font-semibold text-slate-800 text-sm block">{{ $employmentType }}</span>
                                </div>
                            @endif

                            @if ($job->work_mode)
                                <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Work Mode</span>
                                    <span class="font-semibold text-slate-800 text-sm block capitalize">{{ $job->work_mode }}</span>
                                </div>
                            @endif

                            @if ($experienceDisplay)
                                <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Experience</span>
                                    <span class="font-semibold text-slate-800 text-sm block">{{ $experienceDisplay }}</span>
                                </div>
                            @endif

                            @if ($isProject && $extraMeta)
                                <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Duration</span>
                                    <span class="font-semibold text-slate-800 text-sm block">{{ $extraMeta }}</span>
                                </div>
                            @endif

                            @if (!$isProject && $job->qualification)
                                <div class="bg-slate-50 rounded-xl px-3.5 sm:px-4 py-3">
                                    <span class="block text-[11px] font-semibold tracking-wide text-slate-400 uppercase mb-1">Qualification</span>
                                    <span class="font-semibold text-slate-800 text-sm block break-words">{{ $job->qualification }}</span>
                                </div>
                            @endif

                        </div>

                        {{-- Skills --}}
                        @if (count($skills))
                            <div class="mb-5 sm:mb-6">
                                <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Skills</h3>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($skills as $tag)
                                        <span class="text-[11px] font-medium px-2.5 py-1 rounded-full bg-slate-50 text-slate-600 border border-slate-200">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        {{-- Description --}}
                        <div class="mb-5 sm:mb-6">
                            <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">Description</h3>
                            <p class="text-[15px] sm:text-base text-slate-700 leading-relaxed whitespace-pre-line break-words">{{ $job->description }}</p>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-3 pt-5 sm:pt-6 border-t border-slate-100">
                            @if ($isProject)
                                @if ($hasProposed)
                                    <div class="w-full flex items-center gap-2 text-xs text-emerald-600 bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Proposal submitted &mdash; the employer will be in touch if you're shortlisted.
                                    </div>
                                @else
                                    <form class="project-proposal-form w-full" data-project-id="{{ $job->id }}" data-apply-url="{{ route('employee.projects.apply', $job->id) }}">
                                        <div class="space-y-3">
                                            <div>
                                                <label class="text-xs font-semibold text-slate-700 block mb-1">Cover Note</label>
                                                <textarea name="cover_note" rows="3" required minlength="10" maxlength="2000"
                                                          class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2 outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30"
                                                          placeholder="Briefly explain why you're a good fit for this project..."></textarea>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="text-xs font-semibold text-slate-700 block mb-1">Proposed Rate</label>
                                                    <input type="text" name="proposed_rate" required maxlength="100"
                                                           class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2.5 sm:py-2 outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30"
                                                           placeholder="e.g. &#8377;800/hr or &#8377;40,000 fixed">
                                                </div>
                                                <div>
                                                    <label class="text-xs font-semibold text-slate-700 block mb-1">Estimated Timeline</label>
                                                    <input type="text" name="estimated_timeline" required maxlength="100"
                                                           class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2.5 sm:py-2 outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30"
                                                           placeholder="e.g. 3 weeks">
                                                </div>
                                            </div>
                                            <p class="proposal-error text-xs text-rose-600 hidden"></p>
                                            <button type="submit" class="proposal-submit-btn bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-xl transition-colors w-full sm:w-auto">
                                                Submit Proposal
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            @else
                                <button type="button"
                                        class="job-apply-btn flex-1 sm:flex-none text-center {{ $hasApplied ? 'bg-emerald-50 text-emerald-600 cursor-default' : 'bg-blue-600 hover:bg-blue-700 text-white' }} text-sm font-semibold px-6 py-3 rounded-xl transition-colors"
                                        data-job-id="{{ $job->id }}" data-apply-url="{{ route('employee.jobs.apply', $job->id) }}"
                                        {{ $hasApplied ? 'disabled' : '' }}>
                                    {{ $hasApplied ? 'Applied' : 'Apply Now' }}
                                </button>

                                <button type="button"
                                        class="job-save-btn flex-1 sm:flex-none text-center {{ $isSaved ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-500 hover:text-blue-600' }} text-sm font-semibold px-6 py-3 rounded-xl transition-colors"
                                        data-context="modal" data-job-id="{{ $job->id }}"
                                        data-save-url="{{ route('employee.jobs.save', $job->id) }}"
                                        data-saved="{{ $isSaved ? '1' : '0' }}">
                                    {{ $isSaved ? 'Saved' : 'Save Job' }}
                                </button>
                            @endif
                        </div>
                    </template>
                @empty
                    <div class="text-center text-slate-400 py-14 text-base font-medium">
                        No jobs found. Try a different search or filter.
                    </div>
                @endforelse
            </div>

            {{-- ================= Pagination ================= --}}
            @if ($jobs->total() > 0)
                @php
                    $jobs->withQueryString();

                    $pgCurrent = $jobs->currentPage();
                    $pgLast    = $jobs->lastPage();

                    $pgPages = collect([1, $pgLast, $pgCurrent - 1, $pgCurrent, $pgCurrent + 1])
                        ->filter(fn ($p) => $p >= 1 && $p <= $pgLast)
                        ->unique()
                        ->sort()
                        ->values();

                    $pgItems = [];
                    $pgPrev  = 0;
                    foreach ($pgPages as $p) {
                        if ($p - $pgPrev === 2) {
                            $pgItems[] = $pgPrev + 1;
                        } elseif ($p - $pgPrev > 2) {
                            $pgItems[] = '...';
                        }
                        $pgItems[] = $p;
                        $pgPrev = $p;
                    }
                @endphp

                <nav class="mt-6 pg-wrap" role="navigation" aria-label="Pagination">
                    <p class="pg-info">
                        {{ number_format($jobs->firstItem()) }}&ndash;{{ number_format($jobs->lastItem()) }} of {{ number_format($jobs->total()) }}
                    </p>

                    @if ($jobs->hasPages())
                        <ul class="pg-list">
                            <li>
                                @if ($jobs->onFirstPage())
                                    <span class="pg-btn is-disabled" aria-disabled="true" aria-label="Previous page">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                    </span>
                                @else
                                    <a href="{{ $jobs->previousPageUrl() }}#jobs-list" rel="prev" class="pg-btn" aria-label="Previous page">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                    </a>
                                @endif
                            </li>

                            @foreach ($pgItems as $item)
                                <li>
                                    @if ($item === '...')
                                        <span class="pg-btn is-disabled" aria-hidden="true">&hellip;</span>
                                    @elseif ($item === $pgCurrent)
                                        <span class="pg-btn is-active" aria-current="page">{{ $item }}</span>
                                    @else
                                        <a href="{{ $jobs->url($item) }}#jobs-list" class="pg-btn" aria-label="Go to page {{ $item }}">{{ $item }}</a>
                                    @endif
                                </li>
                            @endforeach

                            <li>
                                @if ($jobs->hasMorePages())
                                    <a href="{{ $jobs->nextPageUrl() }}#jobs-list" rel="next" class="pg-btn" aria-label="Next page">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                    </a>
                                @else
                                    <span class="pg-btn is-disabled" aria-disabled="true" aria-label="Next page">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                    </span>
                                @endif
                            </li>
                        </ul>
                    @endif
                </nav>
            @endif
        </main>

        {{-- ---------- RIGHT: Companies + Promo ---------- --}}
        <aside class="grid gap-6 sm:grid-cols-2 lg:grid-cols-1 content-start min-w-0">
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-xs font-semibold tracking-widest text-slate-400 uppercase">Top Companies Hiring</h3>
                </div>
                <ul class="space-y-3">
                   @forelse (collect($topCompanies ?? [])->take(5) as $company)
                        <li>
                            <a href="#" class="flex items-center gap-3 group">
                                <span class="w-11 h-11 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-center text-sm font-bold text-blue-600 shrink-0">
                                    {{ strtoupper(substr($company['name'], 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-800 group-hover:text-blue-600 leading-snug truncate">
                                        {{ $company['name'] }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $company['openings'] }} {{ Str::plural('opening', $company['openings']) }}</p>
                                </div>
                            </a>
                        </li>
                    @empty
                        <p class="text-sm text-slate-400">No active listings yet.</p>
                    @endforelse
                </ul>
            </div>

            <div class="rounded-xl bg-gradient-to-br from-blue-600 to-blue-500 p-5 sm:p-6 text-white">
                <h3 class="font-semibold text-lg mb-3">Boost Your Profile</h3>

                <p class="text-sm text-blue-100 leading-6 mb-5">
                    Add your skills and experience so employers can find you faster, and get
                    job recommendations tailored to what you're looking for.
                </p>

                <div class="space-y-2 text-sm mb-5">
                    <div class="flex items-center gap-2"><span>&#128196;</span><span>Complete Profile</span></div>
                    <div class="flex items-center gap-2"><span>&#127919;</span><span>Personalized Matches</span></div>
                    <div class="flex items-center gap-2"><span>&#128640;</span><span>Faster Applications</span></div>
                </div>

                <a href="{{ route('profile') }}" class="inline-block bg-white text-blue-600 text-sm font-semibold px-4 py-2.5 rounded-lg hover:bg-white/90 transition">
                    Create Profile
                </a>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-sm text-slate-800 mb-1.5">Work From Anywhere</h3>
                <p class="text-xs text-slate-500 leading-relaxed mb-4">Explore remote jobs from top companies hiring globally.</p>
                <a href="{{ route('employee.jobs.index', ['work_mode' => 'remote']) }}"
                   class="inline-flex items-center gap-1.5 text-blue-600 text-sm font-semibold hover:underline">
                    Explore Remote Jobs
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="rounded-xl border border-slate-200 p-5">
                <h3 class="font-semibold text-sm text-slate-800">Get Job Alerts</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed mb-3.5">Subscribe and never miss an opportunity that matches your profile.</p>
                <form action="{{ route('employee.jobs.subscribe') }}#jobs-list" method="POST" class="flex flex-col gap-2">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your email" required maxlength="255"
                           class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500/30 transition">
                    <button type="submit" class="rounded-lg bg-blue-600 text-white text-xs font-semibold px-4 py-2.5 hover:bg-blue-700 transition">
                        Subscribe
                    </button>
                </form>
            </div>
        </aside>
    </div>
</div>


{{-- ================= RESPONSIVE LAYOUT + TOUCH-FRIENDLY CONTROLS ================= --}}
<style>
    /* Keep the job page inside the viewport at every breakpoint. */
    #jobs-page, #jobs-page * { box-sizing: border-box; }
    #jobs-page { width: 100%; min-width: 0; }
    #jobs-page .max-w-7xl,
    #jobs-page .max-w-6xl { min-width: 0; }

    /* Desktop: reserve sidebars only when there is enough room. */
    @media (min-width: 1280px) {
        #jobs-page .max-w-7xl {
            grid-template-columns: 260px minmax(0, 1fr) 280px;
            column-gap: 24px;
        }
    }
    @media (min-width: 1024px) and (max-width: 1279px) {
        #jobs-page .max-w-7xl {
            grid-template-columns: 230px minmax(0, 1fr) 240px;
            column-gap: 16px;
            padding-left: 18px;
            padding-right: 18px;
        }
        #jobs-page .max-w-7xl > aside { padding: 16px; }
    }

    /* Tablet and mobile: one readable column, no squeezed three-column layout. */
    @media (max-width: 1023px) {
        #jobs-page .max-w-7xl {
            display: flex;
            flex-direction: column;
            gap: 18px;
            padding-left: 16px;
            padding-right: 16px;
        }
        #jobs-page .max-w-7xl > main,
        #jobs-page .max-w-7xl > aside { width: 100%; min-width: 0; }
        #jobs-page #filters-panel { width: 100%; }
        #jobs-page .max-w-7xl > aside:last-child {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: start;
            gap: 14px;
        }
    }

    /* Hero/search area */
    @media (max-width: 639px) {
        #jobs-page .max-w-6xl {
            padding: 28px 16px 30px;
            gap: 22px;
        }
        #jobs-page h1 {
            font-size: clamp(27px, 8vw, 36px);
            line-height: 1.13;
            letter-spacing: -0.035em;
        }
        #jobs-page #hero-img-wrap { min-height: 190px; max-width: 270px; }
        #jobs-page #hero-img-wrap > img { max-height: 220px; object-fit: contain; }
        #jobs-page form[action*="employee.jobs.index"] { padding: 7px; gap: 7px; }
        #jobs-page form[action*="employee.jobs.index"] > div { min-height: 42px; }
        #jobs-page form[action*="employee.jobs.index"] input,
        #jobs-page form[action*="employee.jobs.index"] select { min-height: 42px; font-size: 16px !important; }
        #jobs-page form[action*="employee.jobs.index"] button { min-height: 44px; }
        #jobs-page .max-w-7xl { padding-top: 18px; padding-bottom: 28px; }
        #jobs-page .job-card { padding: 13px; border-radius: 13px; }
        #jobs-page .job-card > div { gap: 10px; }
        #jobs-page .job-card h2 { overflow-wrap: anywhere; }
        #jobs-page .job-card p { overflow-wrap: anywhere; }
        #jobs-page .job-card .job-save-btn {
            min-height: 36px;
            padding: 7px 9px;
            margin-left: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
        }
        #jobs-page .pg-wrap { gap: 10px; }
        #jobs-page .pg-list { gap: 5px; max-width: 100%; }
        #jobs-page .pg-btn { min-width: 36px; height: 38px; padding: 0 9px; }
        #jobs-page .max-w-7xl > aside:last-child { grid-template-columns: minmax(0, 1fr); }
    }

    /* Job details modal: full-height sheet on narrow phones, usable action buttons. */
    @media (max-width: 639px) {
        #job-modal { padding: 0; align-items: flex-end; }
        #job-modal-sheet {
            width: 100%;
            max-width: none;
            max-height: 94dvh;
            border-radius: 18px 18px 0 0;
        }
        #job-modal-content { padding: 22px 16px calc(20px + env(safe-area-inset-bottom)); }
        #job-modal-content > div:first-child { padding-right: 42px; }
        #job-modal-content .grid.grid-cols-2 { grid-template-columns: minmax(0, 1fr); }
        #job-modal-content textarea,
        #job-modal-content input { min-height: 44px; font-size: 16px !important; }
        #job-modal-content textarea { min-height: 96px; }
        #job-modal-content > div:last-child {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }
        #job-modal-content .job-apply-btn,
        #job-modal-content .job-save-btn,
        #job-modal-content .proposal-submit-btn {
            width: 100%;
            min-height: 46px;
            justify-content: center;
        }
        #job-modal-close { top: 12px; right: 12px; }
    }

    /* Mobile My Job Activity: stack icon above text so each tile has usable width. */
    @media (max-width: 767px) {
        #jobs-page details .grid.grid-cols-2 > a {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            gap: 10px;
            min-width: 0;
            min-height: 132px;
            padding: 13px;
            border-radius: 15px;
            position: relative;
        }

        #jobs-page details .grid.grid-cols-2 > a > span:first-child {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
        }

        #jobs-page details .grid.grid-cols-2 > a > span:first-child svg {
            width: 18px;
            height: 18px;
        }

        #jobs-page details .grid.grid-cols-2 > a > span.flex-1 {
            display: block;
            width: 100%;
            min-width: 0;
            padding-right: 0;
        }

        #jobs-page details .grid.grid-cols-2 > a > span.flex-1 > span:first-child {
            font-size: 13px;
            line-height: 1.25;
            overflow-wrap: normal;
            word-break: normal;
        }

        #jobs-page details .grid.grid-cols-2 > a > span.flex-1 > span:last-child {
            margin-top: 4px;
            font-size: 11.5px;
            line-height: 1.35;
            overflow-wrap: break-word;
            word-break: normal;
        }

        #jobs-page details .grid.grid-cols-2 > a > span.absolute {
            top: 10px;
            right: 10px;
            min-width: 20px;
            height: 20px;
            padding-inline: 6px;
            font-size: 11px;
        }
    }

    @media (max-width: 380px) {
        #jobs-page details .grid.grid-cols-2 { gap: 8px; }
        #jobs-page details .grid.grid-cols-2 > a {
            min-height: 126px;
            padding: 11px;
        }
    }

    /* All interactive controls: comfortable tap targets and visible keyboard focus. */
    #jobs-page button,
    #jobs-page a.pg-btn,
    #job-modal button {
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
    }
    #jobs-page button:focus-visible,
    #jobs-page a:focus-visible,
    #jobs-page select:focus-visible,
    #jobs-page input:focus-visible,
    #jobs-page textarea:focus-visible,
    #job-modal button:focus-visible,
    #job-modal input:focus-visible,
    #job-modal textarea:focus-visible {
        outline: 3px solid rgba(37, 99, 235, .28);
        outline-offset: 2px;
    }
    #jobs-page button:disabled,
    #job-modal button:disabled {
        opacity: .7;
        cursor: not-allowed;
    }
    @media (max-width: 767px) {
        #jobs-page button,
        #job-modal button { min-height: 42px; }
        #jobs-page .activity-summary { min-height: 58px; }
        #jobs-page #filters-toggle { min-height: 46px; }
        #jobs-page .max-w-7xl > aside:last-child > * { min-width: 0; }
    }
    @media (prefers-reduced-motion: reduce) {
        #jobs-page *, #job-modal * { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
</style>


{{-- ================= JOB DETAILS MODAL =================
     Moved to <body> by the script so no parent can clip it. Sits below the navbar. --}}
<div id="job-modal"
     class="hidden fixed inset-0 z-[9999] bg-black/50 backdrop-blur-sm flex items-end sm:items-center justify-center p-0 sm:p-4"
     role="dialog" aria-modal="true">
    <div id="job-modal-sheet"
         class="bg-white rounded-t-2xl sm:rounded-2xl w-full max-w-2xl relative shadow-2xl flex flex-col">
        <button id="job-modal-close" type="button" aria-label="Close"
                class="absolute top-4 right-4 sm:top-5 sm:right-5 w-9 h-9 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 flex items-center justify-center text-slate-500 hover:text-slate-800 shadow-sm z-20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>

        <div id="job-modal-content" class="p-5 pt-6 sm:p-8 overflow-y-auto min-h-0"></div>
    </div>
</div>

<script>
(function() {
    // ---------- Reveal page once styles are ready ----------
    var root = document.documentElement;
    var revealed = false;
    function reveal() {
        if (revealed) return;
        revealed = true;
        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                root.classList.remove('jobs-booting');
            });
        });
    }
    if (document.readyState === 'complete') {
        setTimeout(reveal, 30);
    } else {
        window.addEventListener('load', function() { setTimeout(reveal, 30); });
    }
    setTimeout(reveal, 2000);

    // ---------- Elements ----------
    var modal = document.getElementById('job-modal');
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }
    var content = document.getElementById('job-modal-content');
    var csrfHolder = document.getElementById('csrf-holder');
    var csrfToken = csrfHolder ? csrfHolder.dataset.token : '';
    var savePending = {};
    var scrollY = 0;
    var locked = false;

    // ---------- Navbar offset: modal never goes under the navbar ----------
    function updateModalTop() {
        var nav = document.querySelector('header, .navbar, .main-nav, nav');
        var h = 96;
        if (nav) {
            var r = nav.getBoundingClientRect();
            if (r.bottom > 0 && r.top <= 5) h = Math.ceil(r.bottom);
        }
        document.documentElement.style.setProperty('--modal-top', h + 'px');
    }
    updateModalTop();
    window.addEventListener('resize', updateModalTop);

    // ---------- Mobile filters toggle ----------
    var filtersToggle = document.getElementById('filters-toggle');
    var filtersPanel = document.getElementById('filters-panel');
    if (filtersToggle && filtersPanel) {
        filtersToggle.addEventListener('click', function() {
            var isHidden = filtersPanel.classList.toggle('hidden');
            filtersToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            var chevron = filtersToggle.querySelector('[data-chevron]');
            if (chevron) chevron.classList.toggle('rotate-180', !isHidden);
        });
    }

    window.updateSort = function (value) {
        var url = new URL(window.location.href);
        url.searchParams.set('sort', value);
        url.hash = 'jobs-list';
        window.location.href = url.toString();
    };

    // ---------- Scroll lock (safe against double lock / unlock) ----------
    function lockScroll() {
        if (locked) return;
        locked = true;
        scrollY = window.scrollY || window.pageYOffset || 0;
        var s = document.body.style;
        s.position = 'fixed';
        s.top = '-' + scrollY + 'px';
        s.left = '0';
        s.right = '0';
        s.width = '100%';
    }
    function unlockScroll() {
        if (!locked) return;
        locked = false;
        var s = document.body.style;
        s.position = '';
        s.top = '';
        s.left = '';
        s.right = '';
        s.width = '';
        window.scrollTo(0, scrollY);
    }

    // Back/forward cache restore must never leave page hidden or locked
    window.addEventListener('pageshow', function(e) {
        if (e.persisted) {
            revealed = false;
            reveal();
            if (modal.classList.contains('hidden')) { locked = true; unlockScroll(); }
        }
    });

    // ---------- Modal ----------
    function openModal(jobId) {
        var tpl = document.getElementById('job-template-' + jobId);
        if (!tpl) return;

        updateModalTop();
        content.innerHTML = '';
        content.appendChild(tpl.content.cloneNode(true));

        // Templates are static, so re-sync saved/applied state from the card
        var numId = String(jobId).split('-').pop();
        var card = document.querySelector('[data-job-open="' + jobId + '"]');
        if (card) {
            var cardSave = card.querySelector('.job-save-btn');
            if (cardSave) setSaved(numId, cardSave.dataset.saved === '1');
            if (card.querySelector('.applied-chip-' + numId)) setApplied(numId);
        }

        lockScroll();
        modal.classList.remove('hidden');
        content.scrollTop = 0;
    }

    function closeModal() {
        if (modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        content.innerHTML = '';
        unlockScroll();
    }

    function postAction(url) {
        return fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
    }

    function setApplied(jobId) {
        document.querySelectorAll('.job-apply-btn[data-job-id="' + jobId + '"]').forEach(function(btn) {
            btn.disabled = true;
            btn.textContent = 'Applied';
            btn.classList.remove('bg-blue-600', 'hover:bg-blue-700', 'text-white');
            btn.classList.add('bg-emerald-50', 'text-emerald-600', 'cursor-default');
        });

        var tagWrap = document.getElementById('job-tags-job-' + jobId);
        if (tagWrap && !tagWrap.querySelector('.applied-chip-' + jobId)) {
            var chip = document.createElement('span');
            chip.className = 'applied-chip-' + jobId + ' text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600 inline-flex items-center gap-1';
            chip.innerHTML = '<svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Applied';
            tagWrap.appendChild(chip);
        }
    }

    function setSaved(jobId, saved) {
        document.querySelectorAll('.job-save-btn[data-job-id="' + jobId + '"]').forEach(function(btn) {
            btn.dataset.saved = saved ? '1' : '0';

            if (btn.dataset.context === 'modal') {
                btn.textContent = saved ? 'Saved' : 'Save Job';
                btn.classList.toggle('bg-blue-50', saved);
                btn.classList.toggle('text-blue-600', saved);
                btn.classList.toggle('bg-slate-50', !saved);
                btn.classList.toggle('text-slate-500', !saved);
            } else {
                // Card button: keep the SVG, only change the text node
                var svg = btn.querySelector('svg');
                btn.setAttribute('aria-label', saved ? 'Unsave job' : 'Save job');
                btn.classList.toggle('text-blue-600', saved);
                btn.classList.toggle('text-slate-400', !saved);
                if (svg) svg.setAttribute('fill', saved ? 'currentColor' : 'none');

                var textNode = null;
                btn.childNodes.forEach(function(n) {
                    if (n.nodeType === 3 && n.nodeValue.trim() !== '') textNode = n;
                });
                if (textNode) {
                    textNode.nodeValue = saved ? ' Saved' : ' Save';
                } else {
                    btn.appendChild(document.createTextNode(saved ? ' Saved' : ' Save'));
                }
            }
        });
    }

    // ---------- Clicks ----------
    document.addEventListener('click', function(e) {
        var applyBtn = e.target.closest('.job-apply-btn');
        if (applyBtn) {
            e.stopPropagation();
            if (applyBtn.disabled) return;
            var jobId = applyBtn.dataset.jobId;
            setApplied(jobId);
            postAction(applyBtn.dataset.applyUrl).catch(function() {});
            return;
        }

        var saveBtn = e.target.closest('.job-save-btn');
        if (saveBtn) {
            e.stopPropagation();
            var jobId2 = saveBtn.dataset.jobId;
            if (savePending[jobId2]) return;
            savePending[jobId2] = true;

            var nowSaved = saveBtn.dataset.saved !== '1';
            setSaved(jobId2, nowSaved);

            postAction(saveBtn.dataset.saveUrl)
                .then(function(res) {
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    return res.json().catch(function() { return null; });
                })
                .then(function(data) {
                    if (data && typeof data.saved === 'boolean') setSaved(jobId2, data.saved);
                })
                .catch(function(err) {
                    console.error('Save job failed:', err);
                    setSaved(jobId2, !nowSaved);
                    alert('Could not save this job. Please try again.');
                })
                .finally(function() { savePending[jobId2] = false; });
            return;
        }

        // Close handlers BEFORE the card-open check so they always win
        if (e.target.closest('#job-modal-close') || e.target.id === 'job-modal') {
            closeModal();
            return;
        }

        var trigger = e.target.closest('[data-job-open]');
        if (trigger) {
            openModal(trigger.getAttribute('data-job-open'));
            return;
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

    // Auto-open from ?open_job=ID (dashboard invitations / job alert emails)
    var openJobId = new URLSearchParams(window.location.search).get('open_job');
    if (openJobId) {
        var jobTpl = document.getElementById('job-template-job-' + openJobId)
            || document.querySelector('template[id^="job-template-"][id$="-' + openJobId + '"]');
        if (jobTpl) {
            openModal(jobTpl.id.replace('job-template-', ''));
        }
    }

    // ---------- Project proposal form ----------
    document.addEventListener('submit', function(e) {
        var form = e.target.closest('.project-proposal-form');
        if (!form) return;
        e.preventDefault();

        var btn = form.querySelector('.proposal-submit-btn');
        var errorEl = form.querySelector('.proposal-error');
        var projectId = form.dataset.projectId;
        var url = form.dataset.applyUrl;
        var originalText = btn.textContent;

        errorEl.classList.add('hidden');
        btn.disabled = true;
        btn.textContent = 'Submitting...';

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                cover_note: form.cover_note.value,
                proposed_rate: form.proposed_rate.value,
                estimated_timeline: form.estimated_timeline.value
            })
        })
        .then(function(res) {
            return res.json().then(function(data) { return { ok: res.ok, data: data }; });
        })
        .then(function(result) {
            if (!result.ok) {
                var msg = result.data.message || 'Something went wrong. Please try again.';
                if (result.data.errors) msg = Object.values(result.data.errors).flat().join(' ');
                errorEl.textContent = msg;
                errorEl.classList.remove('hidden');
                btn.disabled = false;
                btn.textContent = originalText;
                return;
            }

            form.outerHTML = '<div class="w-full flex items-center gap-2 text-xs text-emerald-600 bg-emerald-50 border border-emerald-100 rounded-xl px-4 py-3">' +
                '<svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>' +
                'Proposal submitted \u2014 the employer will be in touch if you\'re shortlisted.</div>';

            var tagWrap = document.getElementById('job-tags-project-' + projectId);
            if (tagWrap && !tagWrap.querySelector('.proposal-chip-' + projectId)) {
                var chip = document.createElement('span');
                chip.className = 'proposal-chip-' + projectId + ' text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-600';
                chip.textContent = 'Proposal Sent';
                tagWrap.appendChild(chip);
            }
        })
        .catch(function() {
            errorEl.textContent = 'Network error. Please try again.';
            errorEl.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = originalText;
        });
    });
})();
</script>

@endsection