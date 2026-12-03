@extends('layouts.app')

@section('content')
    {{-- ================= PAGE STYLES ================= --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .job-card {
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        }

        .job-card:hover {
            transform: translateY(-3px);
            border-color: #cfd8f7;
        }

        .shadow-card {
            box-shadow: 0 1px 3px rgba(16, 24, 40, .06), 0 1px 2px rgba(16, 24, 40, .04);
        }

        .shadow-cardHover {
            box-shadow: 0 12px 24px -8px rgba(16, 24, 40, .14), 0 4px 8px -4px rgba(16, 24, 40, .08);
        }

        .btn-primary {
            transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -6px rgba(59, 91, 219, .45);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .job-card:hover .arrow-move {
            transform: translateX(3px);
        }

        .arrow-move {
            transition: transform .2s ease;
        }

        ::selection {
            background: rgba(59, 91, 219, .18);
        }

        .status-badge {
            font-size: 10px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 9999px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .status-approved {
            background: #dcfce7;
            color: #166534;
        }

        .bar-fill {
            background: linear-gradient(90deg, #3457D5 0%, #7B8FF7 100%);
        }

        /* ---------- Hero ---------- */
        .hero-bg {
            background:
                radial-gradient(900px 400px at 85% 10%, rgba(123, 143, 247, .22), transparent 60%),
                radial-gradient(700px 360px at 0% 100%, rgba(255, 107, 74, .07), transparent 60%),
                linear-gradient(135deg, #EAF0FF 0%, #F3F6FF 55%, #F7F9FF 100%);
        }

        .float-card {
            animation: floaty 5s ease-in-out infinite;
        }

        .float-card.delay-1 {
            animation-delay: 1.2s;
        }

        .float-card.delay-2 {
            animation-delay: 2.4s;
        }

        @keyframes floaty {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }
    </style>

    {{-- ================= TAILWIND CONFIG ================= --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['"Plus Jakarta Sans"', 'sans-serif'],
                        body: ['"Inter"', 'sans-serif'],
                    },
                    colors: {
                        ink: '#12203D',
                        slate2: '#5B6478',
                        brand: '#3457D5',
                        brand2: '#7B8FF7',
                        coral: '#FF6B4A',
                        surface: '#F5F7FC',
                        line: '#E8EAF3',
                        mint: '#16A34A',
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(18,32,61,0.04), 0 8px 24px -12px rgba(18,32,61,0.10)',
                        cardHover: '0 4px 10px rgba(18,32,61,0.06), 0 16px 32px -14px rgba(52,87,213,0.18)',
                    }
                }
            }
        }
    </script>

    @php
        $signedTotal = method_exists($signedJobs, 'total') ? $signedJobs->total() : $signedJobs->count();
    @endphp

    {{-- ================= HERO / SEARCH ================= --}}
    <div class="bg-[#F5F7FC] min-h-screen">
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6">
            <div class="relative overflow-hidden rounded-2xl hero-bg ring-1 ring-black/[0.03]">
                <div class="px-5 sm:px-8 lg:px-10 py-10 sm:py-12 relative z-10">
                    <div class="grid lg:grid-cols-[1fr_1fr] gap-6 items-center">

                        {{-- LEFT: COPY + SEARCH --}}
                        <div class="flex flex-col items-start text-left">
                            <div class="max-w-xl">
                                <span
                                    class="inline-flex items-center text-[10px] font-bold tracking-wider uppercase text-brand bg-brand/10 px-2.5 py-1 rounded-md">
                                    Signed Contracts
                                </span>

                                <h1
                                    class="font-display text-3xl sm:text-4xl lg:text-[42px] whitespace-nowrap font-extrabold leading-[1.12] tracking-tight text-ink mt-4">
                                    Manage Your<br>
                                    <span class="text-brand">Signed Jobs</span>
                                </h1>
                                <p class="mt-4 text-slate2 max-w-md text-sm sm:text-[15px] leading-relaxed">
                                    Select a job to open its work reports. Track your progress, stay on schedule and keep
                                    every signed contract in one place.
                                </p>
                            </div>

                            {{-- Quick search (filters the jobs on this page) --}}
                            <form id="sj-search-form" onsubmit="return false;"
                                class="mt-5 bg-white rounded-xl shadow-card ring-1 ring-black/[0.04] p-1.5 flex gap-1.5 max-w-md w-full">
                                <label class="flex items-center gap-2 px-3.5 py-2 flex-1 min-w-0">
                                    <svg class="w-4 h-4 text-slate2 shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    <input type="text" id="sj-search" placeholder="Search signed jobs or employer..."
                                        class="w-full text-[13px] text-ink outline-none placeholder:text-slate2/70">
                                </label>
                                <button type="submit"
                                    class="btn-primary bg-brand hover:bg-brand/90 focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 text-white text-[13px] font-semibold px-6 py-2.5 rounded-lg whitespace-nowrap">
                                    Search
                                </button>
                            </form>

                            <div class="mt-3.5 flex flex-wrap items-center justify-start gap-2 text-xs">
                                <span
                                    class="px-3 py-1.5 rounded-lg bg-white/90 border border-line text-slate2 font-medium">{{ $signedTotal }}
                                    signed {{ $signedTotal === 1 ? 'job' : 'jobs' }}</span>
                                <span
                                    class="px-3 py-1.5 rounded-lg bg-white/90 border border-line text-slate2 font-medium">Work
                                    Reports</span>
                                <span
                                    class="px-3 py-1.5 rounded-lg bg-white/90 border border-line text-slate2 font-medium">Progress
                                    Tracking</span>
                            </div>
                        </div>

                        {{-- RIGHT: HERO IMAGE (replace the path with your own image) --}}
                        <div class="hidden lg:flex justify-center items-center relative min-h-[320px]">
                            <img src="{{ asset('assets/img/345.webp') }}" alt="Signed jobs"
                                class="relative z-10 w-full max-w-lg max-h-80 h-auto object-contain border-0 m-0 select-none pointer-events-none"
                                onerror="this.style.display='none'">

                            {{-- Floating card: Signed Contracts --}}
                            <div
                                class="float-card absolute top-0 right-0 z-20 bg-white/95 rounded-xl shadow-lg ring-1 ring-black/[0.04] p-2 pr-4 flex items-center gap-2">
                                <span class="w-9 h-9 rounded-lg bg-brand/10 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6M9 8h1M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-ink leading-tight">Signed Contracts</p>
                                    <p class="text-[10px] text-slate2 leading-tight">Verified &amp; ready</p>
                                </div>
                            </div>

                            {{-- Floating card: Work Reports --}}
                            <div
                                class="float-card delay-1 absolute top-[36%] right-[-4px] z-20 bg-white/95 rounded-xl shadow-lg ring-1 ring-black/[0.04] p-2 pr-4 flex items-center gap-2">
                                <span class="w-9 h-9 rounded-lg bg-brand/10 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-ink leading-tight">Work Reports</p>
                                    <p class="text-[10px] text-slate2 leading-tight">Submit daily updates</p>
                                </div>
                            </div>

                            {{-- Floating card: Track Progress --}}
                            <div
                                class="float-card delay-2 absolute bottom-2 right-6 z-20 bg-white/95 rounded-xl shadow-lg ring-1 ring-black/[0.04] p-2 pr-4 flex items-center gap-2">
                                <span class="w-9 h-9 rounded-lg bg-brand/10 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold text-ink leading-tight">Track Progress</p>
                                    <p class="text-[10px] text-slate2 leading-tight">Stay on schedule</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ================= MAIN CONTENT ================= --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-6 relative z-10 pb-24">

            <div class="grid grid-cols-1 lg:grid-cols-[250px_1fr] gap-6 items-start">

                {{-- WORK NAVIGATION SIDEBAR --}}
                <aside class="bg-white rounded-2xl shadow-card ring-1 ring-black/[0.04] p-5 h-fit lg:sticky lg:top-6">
                    <div class="flex items-center justify-between mb-4 pb-4 border-b border-line">
                        <h3 class="font-display font-bold text-sm text-ink flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            My Work
                        </h3>
                    </div>

                    <div class="space-y-1.5">

                        {{-- Browse Jobs --}}
                        <a href="{{ route('freelancer.job') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <span>Browse Jobs</span>
                        </a>

                        {{-- Saved Jobs --}}
                        <a href="{{ route('freelancer.saved-jobs') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-slate2" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z" />
                            </svg>
                            <span>Saved Jobs</span>
                        </a>

                        {{-- Applied Jobs --}}
                        <a href="{{ route('freelancer.applied') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-slate2" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Applied Jobs</span>
                        </a>

                        {{-- My Proposals --}}
                        <a href="{{ route('freelancer.proposals') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m-6 4h6m-6 4h6" />
                            </svg>
                            <span>My Proposals</span>
                        </a>

                        {{-- In Progress --}}
                        <a href="{{ route('freelancer.in-progress') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>In Progress</span>
                        </a>

                        {{-- Hired --}}
                        <a href="{{ route('freelancer.hired') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 6V5a3 3 0 013-3h0a3 3 0 013 3v1m-9 3h12a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2v-7a2 2 0 012-2zm6 4l2 2 4-4" />
                            </svg>
                            <span>Hired</span>
                        </a>

                        {{-- Archived --}}
                        <a href="{{ route('freelancer.archived') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-ink hover:bg-surface transition-colors">
                            <svg class="w-4 h-4 text-slate2" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.54 5.23l-1.39-2.09A1 1 0 0018.32 2H5.68a1 1 0 00-.83.45L3.46 5.23A2 2 0 003 6.34V8a2 2 0 002 2h14a2 2 0 002-2V6.34a2 2 0 00-.46-1.11zM5 10v8a2 2 0 002 2h10a2 2 0 002-2v-8M9 14h6" />
                            </svg>
                            <span>Archived</span>
                        </a>

                        {{-- Signed Jobs (current page) --}}
                        <div
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold bg-brand/10 text-brand">
                            <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h6m-6 4h6M9 8h1M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span>Signed Jobs</span>
                        </div>
                    </div>
                </aside>

                {{-- SIGNED JOBS LIST --}}
                <div id="jobs-list" class="scroll-mt-24 min-w-0">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div class="flex items-baseline gap-2 flex-wrap">
                            <h2 class="font-display font-bold text-lg sm:text-xl text-ink">Signed Jobs</h2>
                            <span class="text-[11px] text-slate2">{{ $signedTotal }} jobs found</span>
                        </div>
                        <p class="text-[11px] text-slate2 font-medium">Select a job to open its work reports.</p>
                    </div>

                    <div class="space-y-4">
                        @forelse ($signedJobs as $job)
                            @php
                                $total   = $job->estimatedWorkingDays();
                                $done    = $job->work_reports_count;
                                $percent = $total > 0 ? min(100, (int) round(($done / $total) * 100)) : 0;
                                $title   = $job->project?->title ?? ('Project #' . $job->project_id);

                                // Opens /freelancer/work-reports?bid=ID
                                $reportsUrl = route('freelancer.work-reports.index', ['bid' => $job->id]);

                                $employerName = $job->project?->employer?->name ?? 'Employer';

                                $avatarPalette = [
                                    'bg-blue-50 text-blue-600',
                                    'bg-purple-50 text-purple-600',
                                    'bg-green-50 text-green-600',
                                ];
                                $avatarClass = $avatarPalette[$loop->index % 3];
                            @endphp

                            <a href="{{ $reportsUrl }}" data-sj-card
                                data-search="{{ strtolower($title . ' ' . $employerName) }}"
                                class="job-card block bg-white rounded-2xl shadow-card ring-1 ring-black/[0.04] border border-transparent p-5 sm:p-6 hover:shadow-cardHover">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">

                                    <div class="flex items-start gap-4 min-w-0 flex-1">

                                        {{-- Avatar --}}
                                        <div
                                            class="hidden sm:flex w-12 h-12 rounded-xl {{ $avatarClass }} items-center justify-center font-bold text-xl shrink-0">
                                            {{ strtoupper(mb_substr($title, 0, 1)) }}
                                        </div>

                                        <div class="min-w-0 flex-1">

                                            <div class="flex items-center gap-1.5 flex-wrap mb-1.5">
                                                <span class="status-badge status-approved">Signed</span>
                                            </div>

                                            <h3
                                                class="font-display font-bold text-[15px] sm:text-base text-ink leading-snug truncate">
                                                {{ $title }}
                                            </h3>

                                            <p class="flex items-center gap-1.5 text-xs text-slate2 mt-1.5">
                                                <svg class="w-3.5 h-3.5 text-brand shrink-0" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5" />
                                                </svg>
                                                <span class="font-semibold text-ink">{{ $employerName }}</span>
                                            </p>

                                            <div
                                                class="flex flex-wrap gap-x-5 gap-y-2 mt-3 text-[11px] font-medium text-slate2">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    Signed: {{ $job->signed_contract_received_at?->format('M j, Y') ?? '-' }}
                                                </span>
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                    </svg>
                                                    Started: {{ $job->work_started_at?->format('M j, Y') ?? '-' }}
                                                </span>
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor"
                                                        stroke-width="2" viewBox="0 0 24 24">
                                                        <circle cx="12" cy="12" r="9" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 7v5l3 3" />
                                                    </svg>
                                                    {{ $total }} working days
                                                </span>
                                            </div>

                                            <div class="mt-4 max-w-sm">
                                                <div
                                                    class="flex justify-between text-[11px] font-semibold text-slate2 mb-1.5">
                                                    <span>{{ $done }}/{{ $total }} reports submitted</span>
                                                    <span class="text-brand">{{ $percent }}%</span>
                                                </div>
                                                <div class="bg-surface rounded-full h-2 overflow-hidden">
                                                    <div class="bar-fill h-2 rounded-full"
                                                        style="width: {{ $percent }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <span
                                        class="btn-primary shrink-0 inline-flex items-center justify-center gap-2 bg-brand text-white text-xs font-semibold px-5 py-2.5 rounded-lg">
                                        Open Work Reports
                                        <span class="arrow-move">→</span>
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="bg-white rounded-2xl shadow-card ring-1 ring-black/[0.04] p-8 sm:p-14 text-center">
                                <div class="w-12 h-12 rounded-full bg-surface flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-5 h-5 text-slate2" fill="none" stroke="currentColor"
                                        stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M9 12h6m-6 4h6M9 8h1M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <h2 class="font-display font-bold text-sm text-ink mb-1">No signed jobs yet</h2>
                                <p class="text-xs text-slate2">Upload a signed contract on an accepted project and it will
                                    appear here.</p>
                            </div>
                        @endforelse

                        {{-- No search match message (shown by the quick search) --}}
                        <div id="sj-no-match"
                            class="hidden bg-white rounded-2xl shadow-card ring-1 ring-black/[0.04] p-8 text-center">
                            <p class="font-display font-bold text-sm text-ink">No signed jobs match your search</p>
                            <p class="text-xs text-slate2 mt-1">Try a different keyword.</p>
                        </div>
                    </div>

                    <div class="mt-8 overflow-x-auto flex justify-center">
                        {{ $signedJobs->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function() {
            var input = document.getElementById('sj-search');
            var cards = document.querySelectorAll('[data-sj-card]');
            var noMatch = document.getElementById('sj-no-match');
            if (!input) return;

            function filter() {
                var q = input.value.trim().toLowerCase();
                var visible = 0;
                cards.forEach(function(card) {
                    var show = !q || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
                    card.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                if (noMatch) {
                    noMatch.classList.toggle('hidden', visible > 0 || cards.length === 0);
                }
            }

            input.addEventListener('input', filter);
            document.getElementById('sj-search-form').addEventListener('submit', filter);
        })();
    </script>
@endsection