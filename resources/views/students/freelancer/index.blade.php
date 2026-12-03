@extends('layouts.app')

@section('content')
    {{-- ================= PAGE STYLES ================= --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }

        .job-card { transition: transform .2s ease, box-shadow .2s ease; }
        .job-card:hover { transform: translateY(-3px); }

        .btn-primary { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 18px -6px rgba(59, 91, 219, .45); }
        .btn-primary:active { transform: translateY(0); }

        .sidebar-card { transition: box-shadow .2s ease, transform .2s ease; }
        .sidebar-card:hover { box-shadow: 0 10px 20px -6px rgba(16, 24, 40, .10); }

        ::selection { background: rgba(59, 91, 219, .18); }

        .status-badge { font-size: 10px; font-weight: 600; padding: 3px 10px; border-radius: 9999px; text-transform: uppercase; letter-spacing: 0.025em; }
        .status-active, .status-approved { background: #dcfce7; color: #166534; }
        .status-in_progress { background: #dbeafe; color: #1e40af; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        .status-closed, .status-completed, .status-deactive { background: #e5e7eb; color: #374151; }

        .verified-badge { display: inline-flex; align-items: center; gap: 4px; background: #dcfce7; color: #166534; font-size: 10px; font-weight: 600; padding: 2px 8px; border-radius: 9999px; }
        .verified-badge svg { width: 12px; height: 12px; }
        .status-active, .status-approved, .status-hired { background: #dcfce7; color: #166534; }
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
                        ink: '#12203D', slate2: '#5B6478', brand: '#3457D5', brand2: '#7B8FF7',
                        coral: '#FF6B4A', surface: '#F5F7FC', line: '#E8EAF3', mint: '#16A34A',
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(18,32,61,0.04), 0 8px 24px -12px rgba(18,32,61,0.10)',
                        cardHover: '0 4px 10px rgba(18,32,61,0.06), 0 16px 32px -14px rgba(52,87,213,0.18)',
                    }
                }
            }
        }
    </script>

    {{-- Flash messages --}}
    @if (session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-4">
            <div class="rounded-xl px-4 py-3 text-sm font-medium {{ session('success') ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200' }}">
                {{ session('success') ?? session('error') }}
            </div>
        </div>
    @endif

    {{-- ================= HERO / SEARCH ================= --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#EAF0FF] via-[#F3F6FF] to-[#FBF4EF]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-10 sm:pt-16 pb-20 sm:pb-28 relative z-10">
            <div class="grid lg:grid-cols-[1.15fr_0.85fr] gap-10 items-center">

                <div class="flex flex-col items-center text-center">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold tracking-wide uppercase text-brand bg-brand/10 px-3 py-1.5 rounded-full">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            {{ $projects->total() }} student projects
                        </span>

                        <h1 class="font-display text-3xl sm:text-4xl md:text-5xl font-extrabold leading-[1.1] tracking-tight text-ink mt-4 sm:mt-5">
                            Learn by Doing,<br>
                            <span class="text-brand">Build Real Experience</span>
                        </h1>
                        <p class="mt-3 sm:mt-4 text-slate2 max-w-md mx-auto text-sm md:text-base leading-relaxed">
                            Discover internships and projects from vetted employers made for students, and start building your portfolio today.
                        </p>
                    </div>

                    <form action="{{ route('student.projects.index') }}" method="GET"
                        class="mt-6 sm:mt-8 bg-white rounded-xl shadow-card ring-1 ring-black/[0.03] p-1 flex flex-col md:flex-row gap-1 max-w-2xl w-full">
                        <label class="flex items-center gap-2 px-3 py-2.5 md:py-2 flex-1 border-b md:border-b-0 md:border-r border-line">
                            <svg class="w-3.5 h-3.5 text-slate2 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="q" placeholder="Project title, skills or company" value="{{ request('q') }}"
                                class="w-full text-xs sm:text-sm text-ink outline-none placeholder:text-slate2/70">
                        </label>
                        <label class="flex items-center gap-2 px-3 py-2.5 md:py-2 flex-1 border-b md:border-b-0 md:border-r border-line">
                            <svg class="w-3.5 h-3.5 text-slate2 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <input type="text" name="location" placeholder="City, State, or Country" value="{{ request('location') }}"
                                class="w-full text-xs sm:text-sm text-ink outline-none placeholder:text-slate2/70">
                        </label>
                        <button type="submit"
                            class="btn-primary bg-brand hover:bg-brand/90 focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 text-white text-xs sm:text-sm font-semibold px-5 py-2.5 md:py-2 rounded-lg whitespace-nowrap self-center">
                            Search Projects
                        </button>
                    </form>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs px-2">
                        <span class="font-semibold text-ink/70 mr-1">Popular:</span>
                        @foreach (['Web Developer', 'UI/UX Designer', 'Flutter Developer', 'Data Analyst'] as $tag)
                            <a href="?q={{ urlencode($tag) }}"
                                class="px-3 py-1.5 rounded-full bg-white/80 hover:bg-white hover:text-brand hover:shadow-sm transition-all border border-line text-slate2 font-medium">{{ $tag }}</a>
                        @endforeach
                    </div>
                </div>

                {{-- RIGHT: HERO IMAGE --}}
                <div class="hidden lg:flex justify-center items-center relative max-h-72">
                    <div class="absolute -top-2 left-2 z-20 bg-white rounded-2xl shadow-xl p-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-brand/10 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m-6-4.5V12" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-semibold text-ink pr-1">{{ $projects->total() }} Projects</span>
                    </div>

                    <div class="absolute bottom-6 left-0 z-20 bg-white rounded-2xl shadow-xl p-2.5 flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-mint/10 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 text-mint" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span class="text-[11px] font-semibold text-ink pr-1">Student Friendly</span>
                    </div>

                    <img src="{{ asset('assets/img/bagg.webp') }}" alt="Find your next project"
                        class="relative z-10 w-full max-w-md max-h-72 h-auto object-contain border-0 m-0 select-none pointer-events-none"
                        onerror="this.style.display='none'">
                </div>
            </div>
        </div>
    </section>

    {{-- ================= MAIN CONTENT ================= --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 -mt-8 sm:-mt-12 relative z-10 pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-[248px_1fr_300px] gap-6">

            {{-- FILTERS SIDEBAR --}}
            <aside class="bg-white rounded-2xl shadow-card ring-1 ring-black/[0.03] p-5 h-fit lg:sticky lg:top-6">
                <input type="checkbox" id="mobile-filters-toggle" class="peer hidden">

                <div class="flex items-center justify-between mb-5 pb-4 border-b border-line">
                    <h3 class="font-display font-bold text-sm text-ink flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 9h12M10 14h4M11 19h2" />
                        </svg>
                        Filters
                    </h3>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('student.projects.index') }}" class="text-xs text-brand font-semibold hover:underline">Clear all</a>
                        <label for="mobile-filters-toggle"
                            class="lg:hidden flex items-center justify-center w-7 h-7 rounded-lg border border-line text-slate2 cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </label>
                    </div>
                </div>

                <div class="hidden peer-checked:block lg:block">
                    <form id="filter-form" method="GET" action="{{ route('student.projects.index') }}">
                        <input type="hidden" name="q" value="{{ request('q') }}">
                        <input type="hidden" name="location" value="{{ request('location') }}">
                        <input type="hidden" name="sort" id="sort-hidden" value="{{ request('sort', 'newest') }}">

                        {{-- Radio groups --}}
                        @php
                            $radioGroups = [
                                'project_type' => ['Project Type', ['' => 'All Types', 'fixed' => 'Fixed Price', 'hourly' => 'Hourly']],
                                'work_mode' => ['Work Mode', ['' => 'All Modes', 'onsite' => 'Onsite', 'hybrid' => 'Hybrid', 'remote' => 'Remote']],
                                'experience_level' => ['Experience Level', ['' => 'Any Level', 'entry' => 'Entry', 'intermediate' => 'Intermediate', 'expert' => 'Expert']],
                            ];
                        @endphp

                        @foreach ($radioGroups as $name => [$heading, $options])
                            <div class="mb-6 pb-6 border-b border-line">
                                <h4 class="text-[11px] font-bold text-slate2 uppercase tracking-wider mb-3">{{ $heading }}</h4>
                                <div class="space-y-2.5 text-sm">
                                    @foreach ($options as $value => $label)
                                        <label class="group flex items-center gap-2.5 cursor-pointer">
                                            <span class="relative flex items-center justify-center w-4 h-4 shrink-0 rounded-full border-2 border-line group-hover:border-brand/60 has-[:checked]:border-brand transition-colors">
                                                <input type="radio" name="{{ $name }}" value="{{ $value }}"
                                                    {{ (string) request($name) === (string) $value ? 'checked' : '' }}
                                                    class="peer appearance-none absolute inset-0 w-full h-full cursor-pointer">
                                                <span class="w-2 h-2 rounded-full bg-brand scale-0 peer-checked:scale-100 transition-transform"></span>
                                            </span>
                                            <span class="text-ink/80 group-hover:text-ink transition-colors">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        {{-- Duration --}}
                        <div class="mb-6 pb-6 border-b border-line">
                            <h4 class="text-[11px] font-bold text-slate2 uppercase tracking-wider mb-3">Duration</h4>
                            <select name="duration" onchange="this.form.submit()"
                                class="w-full text-xs border border-line rounded-lg px-3 py-2 outline-none focus:border-brand focus:ring-1 focus:ring-brand/30 bg-white">
                                <option value="">Any Duration</option>
                                @foreach (['less_than_1_week' => 'Less than 1 week', '1_4_weeks' => '1-4 weeks', '1_3_months' => '1-3 months', '3_6_months' => '3-6 months', 'more_than_6_months' => 'More than 6 months'] as $v => $l)
                                    <option value="{{ $v }}" {{ request('duration') == $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- STUDENT WORK NAVIGATION --}}
                        <div class="pt-5 border-t border-line space-y-2">
                            @php
                                $navItems = [
                                    ['student.saved-projects', 'Saved Projects', 'text-slate2', 'M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z'],
                                    ['student.applied', 'Applied Projects', 'text-slate2', 'M5 13l4 4L19 7'],
                                    ['student.in-progress', 'In Progress', 'text-amber-500', 'M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z'],
                                    ['student.hired', 'Hired', 'text-green-600', 'M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                                    ['student.archived', 'Archived', 'text-slate2', 'M20.54 5.23l-1.39-2.09A1 1 0 0018.32 2H5.68a1 1 0 00-.83.45L3.46 5.23A2 2 0 003 6.34V8a2 2 0 002 2h14a2 2 0 002-2V6.34a2 2 0 00-.46-1.11zM5 10v8a2 2 0 002 2h10a2 2 0 002-2v-8M9 14h6'],
                                ];
                            @endphp
                            @foreach ($navItems as [$routeName, $label, $iconColor, $path])
                                <a href="{{ route($routeName) }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors {{ request()->routeIs($routeName) ? 'bg-brand/10 text-brand' : 'text-ink hover:bg-surface' }}">
                                    <svg class="w-4 h-4 {{ request()->routeIs($routeName) ? 'text-brand' : $iconColor }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                                    </svg>
                                    <span>{{ $label }}</span>
                                </a>
                            @endforeach
                        </div>
                    </form>
                </div>
            </aside>

            {{-- PROJECT LIST --}}
            <div id="jobs-list" class="scroll-mt-24">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                    <div class="flex items-baseline gap-2 flex-wrap">
                        <h2 class="font-display font-bold text-lg sm:text-xl text-ink">PROJECTS FOR STUDENTS</h2>
                        <span class="text-xs text-slate2">{{ $projects->total() }} projects found</span>
                    </div>

                    <label class="text-xs text-slate2 flex items-center gap-2 bg-white border border-line rounded-lg px-3 py-2">
                        Sort by
                        <select id="sort-select" class="text-ink font-semibold outline-none bg-transparent">
                            <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="deadline_soon" {{ request('sort') == 'deadline_soon' ? 'selected' : '' }}>Deadline: Soonest</option>
                        </select>
                    </label>
                </div>

                <div class="space-y-4">
                    @forelse ($projects as $project)
                        @php
                            $reg = optional($project->employer)->employerRegistration;
                            $companyName = $reg->company_name ?? 'Company Not Available';
                            $isVerified = $reg->is_verified ?? false;
                            $companyLogo = $reg->profile_photo ?? null;
                            $companyLogoUrl = $companyLogo ? tln_media_url($companyLogo) : null;
                            $contactPerson = optional($project->employer)->name ?? 'N/A';

                            $requiredPeople = $project->requiredPeople();
                            $acceptedCount = (int) ($project->accepted_count ?? 0);
                            $openPositions = max(0, $requiredPeople - $acceptedCount);
                            $isFull = $openPositions === 0;

                            $isSaved = in_array($project->id, $savedProjectIds ?? []);
                            $hasApplied = in_array($project->id, $appliedProjectIds ?? []);
                            $isArchived = in_array($project->id, $archivedProjectIds ?? []);
                            
                            $isInProgress = in_array($project->id, $inProgressProjectIds ?? []);
                            
                            $contractUrl = $contractUrls[$project->id] ?? null;
                            
                            $isHired = in_array($project->id, $hiredProjectIds ?? []);
                        @endphp

                        {{-- ================= PROJECT CARD ================= --}}
                        <div class="job-card bg-white rounded-2xl shadow-card ring-1 ring-black/[0.03] p-5 sm:p-6 cursor-pointer transition-all hover:shadow-cardHover"
                            onclick="openJobModal({{ $project->id }})">

                            {{-- TOP ROW --}}
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start gap-2 flex-wrap">
                                        <h3 class="font-display font-bold text-base sm:text-lg text-ink leading-snug">{{ $project->title }}</h3>
                                        @if ($project->status)
                                            @php $badgeStatus = $isHired ? 'hired' : $project->status; @endphp
                                            <span class="status-badge status-{{ $badgeStatus }}">{{ strtoupper(str_replace('_', ' ', $badgeStatus)) }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0" onclick="event.stopPropagation()">
                                    @if ($project->project_type)
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-indigo-50 text-indigo-600 text-xs font-semibold whitespace-nowrap">
                                            {{ ucfirst($project->project_type) }}
                                        </span>
                                    @endif

                                    {{-- Save / Unsave --}}
                                    @if ($isSaved)
                                        <form action="{{ route('student.unsave-project', ['project' => $project->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Remove from saved"
                                                class="w-9 h-9 flex items-center justify-center rounded-full border border-green-200 bg-green-50 shadow-sm hover:bg-green-100 transition-all">
                                                <svg class="w-5 h-5 text-green-600" fill="currentColor" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18l-6-4-6 4V3z" />
                                                </svg>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('student.save-project', ['project' => $project->id]) }}" method="POST">
                                            @csrf
                                            <button type="submit" title="Save project"
                                                class="w-9 h-9 flex items-center justify-center rounded-full border border-gray-200 bg-white shadow-sm hover:border-brand hover:bg-brand/5 transition-all">
                                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18l-6-4-6 4V3z" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Archive --}}
                                {{-- Archive / Unarchive --}}
@if ($isArchived)
    <form action="{{ route('student.unarchive-project', ['project' => $project->id]) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" title="Restore project"
            class="w-9 h-9 flex items-center justify-center rounded-full border border-amber-300 bg-amber-50 shadow-sm hover:bg-amber-100 transition-all">
            <svg class="w-5 h-5 text-amber-600" fill="currentColor" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.54 5.23l-1.39-2.09A1 1 0 0018.32 2H5.68a1 1 0 00-.83.45L3.46 5.23A2 2 0 003 6.34V8a2 2 0 002 2h14a2 2 0 002-2V6.34a2 2 0 00-.46-1.11zM5 10v8a2 2 0 002 2h10a2 2 0 002-2v-8M9 14h6" />
            </svg>
        </button>
    </form>
@else
    <form action="{{ route('student.archive-project', ['project' => $project->id]) }}" method="POST">
        @csrf
        <button type="submit" title="Archive project"
            class="w-9 h-9 flex items-center justify-center rounded-full border border-gray-200 bg-white shadow-sm hover:border-amber-400 hover:bg-amber-50 transition-all">
            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.54 5.23l-1.39-2.09A1 1 0 0018.32 2H5.68a1 1 0 00-.83.45L3.46 5.23A2 2 0 003 6.34V8a2 2 0 002 2h14a2 2 0 002-2V6.34a2 2 0 00-.46-1.11zM5 10v8a2 2 0 002 2h10a2 2 0 002-2v-8M9 14h6" />
            </svg>
        </button>
    </form>
@endif
                                </div>
                            </div>

                            {{-- EMPLOYER INFO --}}
                            <div class="flex items-center gap-2 mt-2 flex-wrap">
                                <div class="w-10 h-10 rounded-xl bg-gray-100 border border-line flex items-center justify-center overflow-hidden shrink-0">
                                    @if ($companyLogoUrl)
                                        <img src="{{ $companyLogoUrl }}" alt="{{ $companyName }}" class="w-full h-full object-cover"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="w-full h-full items-center justify-center bg-brand/10 text-brand font-bold text-sm" style="display:none;">
                                            {{ strtoupper(substr($companyName, 0, 1)) }}
                                        </div>
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-brand/10 text-brand font-bold text-sm">
                                            {{ strtoupper(substr($companyName, 0, 1)) }}
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-semibold text-ink">{{ $companyName }}</span>
                                    @if ($isVerified)
                                        <span class="verified-badge">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.603 3.799A4.49 4.49 0 0112 2.25c1.357 0 2.573.6 3.397 1.549a4.49 4.49 0 013.498 1.307 4.491 4.491 0 011.307 3.497A4.49 4.49 0 0121.75 12a4.49 4.49 0 01-1.549 3.397 4.49 4.49 0 01-1.307 3.497A4.49 4.49 0 0115.603 20.2 4.49 4.49 0 0112 21.75a4.49 4.49 0 01-3.397-1.549 4.49 4.49 0 01-3.498-1.306 4.491 4.491 0 01-1.307-3.498A4.49 4.49 0 012.25 12c0-1.357.6-2.573 1.549-3.397a4.49 4.49 0 011.307-3.497 4.49 4.49 0 013.497-1.307z" clip-rule="evenodd" />
                                                <path d="M16.5 9.5l-5 6-3-3" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            Verified Employer
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- CONTACT + POSTED --}}
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1">
                                <span class="text-xs text-slate2">Contact Person: <span class="font-medium text-ink">{{ $contactPerson }}</span></span>
                                <span class="text-xs text-slate2">Posted: <span class="font-medium">{{ $project->created_at->diffForHumans() }}</span></span>
                            </div>

                            {{-- LOCATION + WORK MODE --}}
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-2 text-xs text-slate2">
                                @if ($project->work_mode === 'remote')
                                    <span class="flex items-center gap-1 text-blue-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 0c2.5 2.5 4 6 4 10s-1.5 7.5-4 10m0-20c-2.5 2.5-4 6-4 10s1.5 7.5 4 10M2 12h20" />
                                        </svg>
                                        Remote
                                    </span>
                                @elseif ($project->work_mode === 'hybrid')
                                    <span class="flex items-center gap-1 text-indigo-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 9h.01M9 13h.01M15 9h.01M15 13h.01" />
                                        </svg>
                                        Hybrid{{ collect([$project->city, $project->state])->filter()->isNotEmpty() ? ' · ' . collect([$project->city, $project->state])->filter()->implode(', ') : '' }}
                                    </span>
                                @else
                                    <span class="flex items-center gap-1 text-red-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.33-6-10a6 6 0 1112 0c0 4.67-6 10-6 10z" />
                                            <circle cx="12" cy="11" r="2" />
                                        </svg>
                                        {{ collect([$project->city, $project->state, $project->country])->filter()->implode(', ') ?: 'Onsite' }}
                                    </span>
                                @endif

                                @if ($project->experience_level)
                                    <span class="flex items-center gap-1 text-slate2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.1-1.34 2-3 2s-3-.9-3-2 1.34-2 3-2 3 .9 3 2zm12-3c0 1.1-1.34 2-3 2s-3-.9-3-2 1.34-2 3-2 3 .9 3 2z" />
                                        </svg>
                                        {{ ucfirst($project->experience_level) }} level
                                    </span>
                                @endif
                            </div>

                            {{-- DESCRIPTION --}}
                            <p class="text-xs text-slate2 mt-3 line-clamp-2">{{ Str::limit($project->description, 140) }}</p>

                            {{-- SKILLS --}}
                            @php
                                $skillsList = is_array($project->skills)
                                    ? $project->skills
                                    : array_filter(array_map('trim', explode(',', (string) $project->skills)));
                            @endphp
                            @if (count($skillsList))
                                <div class="flex flex-wrap gap-1.5 mt-3">
                                    @foreach (array_slice($skillsList, 0, 5) as $skill)
                                        <span class="text-[11px] font-medium text-ink/70 bg-surface px-2.5 py-1 rounded-full">{{ $skill }}</span>
                                    @endforeach
                                    @if (count($skillsList) > 5)
                                        <span class="text-[11px] font-medium text-slate2 bg-surface px-2.5 py-1 rounded-full">+{{ count($skillsList) - 5 }} more</span>
                                    @endif
                                </div>
                            @endif

                            {{-- BOTTOM ROW --}}
                            <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-4 border-t border-line">
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                    <span class="text-sm font-bold text-brand">{{ $project->budget }}</span>

                                    @if ($project->duration)
                                        <span class="flex items-center gap-1 text-xs text-slate2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="9" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3" />
                                            </svg>
                                            {{ $project->duration }}
                                        </span>
                                    @endif

                                    @if ($project->deadline)
                                        <span class="flex items-center gap-1 text-xs text-slate2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            {{ $project->deadline->format('M d, Y') }}
                                        </span>
                                    @endif

                                    {{-- Positions --}}
                                    <span class="text-xs text-slate2">
                                        <span class="font-semibold text-ink">{{ $project->applications_count }}</span> Applied •
                                        <span class="font-semibold {{ $isFull ? 'text-red-600' : 'text-green-600' }}">{{ $openPositions }}</span>
                                        of <span class="font-semibold text-ink">{{ $requiredPeople }}</span> Positions Open
                                    </span>
                                </div>

                               {{-- APPLY / STATUS BUTTONS --}}
                              <div class="flex items-center gap-2">
                                    @if ($isHired)
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Hired</span>
                                    @elseif ($isInProgress)
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-100 text-blue-700 text-xs font-semibold">In Progress</span>
                                    @elseif ($hasApplied)
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Application Submitted</span>
                                    @elseif ($isFull)
                                        <span class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-500 text-xs font-semibold">Positions Filled</span>
                                    @else
                                        <button type="button" onclick="event.stopPropagation(); openApplyModal({{ $project->id }})"
                                            class="btn-primary bg-brand hover:bg-brand/90 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors flex items-center gap-1.5">
                                            Apply Now
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white rounded-2xl shadow-card p-8 sm:p-14 text-center">
                            <div class="w-12 h-12 rounded-full bg-surface flex items-center justify-center mx-auto mb-4">
                                <svg class="w-5 h-5 text-slate2" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <p class="font-display font-bold text-sm text-ink">No projects match your filters</p>
                            <p class="text-xs text-slate2 mt-1">Try adjusting your filters or check back soon for new student projects.</p>
                            <a href="{{ route('student.projects.index') }}" class="inline-block mt-4 text-brand text-xs font-semibold hover:underline">Clear Filters</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8 overflow-x-auto">
                    {{ $projects->appends(request()->query())->links() }}
                </div>
            </div>

            {{-- RIGHT SIDEBAR --}}
            <aside class="space-y-5 h-fit lg:sticky lg:top-6">
                @php $hasResume = !empty($studentResume ?? null); @endphp

                <div class="sidebar-card bg-gradient-to-br from-brand to-brand2 rounded-2xl p-5 text-white relative overflow-hidden">
                    <svg class="w-8 h-8 mb-3 relative z-10" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>

                    @if ($hasResume)
                        <h4 class="font-display font-bold text-sm relative z-10 flex items-center gap-1.5">
                            Resume Uploaded
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </h4>
                        <p class="text-xs text-white/85 mt-1.5 relative z-10 leading-relaxed">Your resume is on file and will be attached to new applications.</p>
                        <div class="flex items-center gap-2 mt-4 relative z-10">
                            <a href="{{ asset('storage/' . $studentResume) }}" target="_blank"
                                    class="inline-block bg-white text-brand text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-white/90 transition-colors">View Resume</a>
                            <form action="{{ route('student.resume.upload') }}" method="POST" enctype="multipart/form-data" class="inline">
                                @csrf
                                <label class="cursor-pointer inline-block bg-white/15 text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-white/25 transition-colors">
                                    Replace
                                    <input type="file" name="resume" accept=".pdf,.doc,.docx" required onchange="this.form.submit()" class="hidden">
                                </label>
                            </form>
                        </div>
                    @else
                        <h4 class="font-display font-bold text-sm relative z-10">Upload Your Resume</h4>
                        <p class="text-xs text-white/85 mt-1.5 relative z-10 leading-relaxed">Add a resume so you don't have to upload one for every application.</p>
                        <form action="{{ route('student.resume.upload') }}" method="POST" enctype="multipart/form-data" class="mt-4 relative z-10">
                            @csrf
                            <label class="block cursor-pointer">
                                <input type="file" name="resume" accept=".pdf,.doc,.docx" required onchange="this.form.submit()" class="hidden">
                                <span class="inline-block bg-white text-brand text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-white/90 transition-colors">Upload Resume</span>
                            </label>
                        </form>
                    @endif

                    <div class="absolute -right-6 -bottom-8 w-28 h-28 rounded-full bg-white/10"></div>
                    <div class="absolute right-8 -top-6 w-16 h-16 rounded-full bg-white/10"></div>
                </div>

                <div class="sidebar-card bg-white rounded-2xl shadow-card ring-1 ring-black/[0.03] p-5">
                    <h4 class="font-display font-bold text-sm text-ink mb-4">Top Companies Hiring</h4>
                    <p class="text-xs text-slate2">No active listings yet.</p>
                </div>

                <div class="sidebar-card bg-[#E7F1FF] rounded-2xl p-5 relative overflow-hidden">
                    <div class="flex items-start justify-between gap-3 relative z-10">
                        <div class="min-w-0">
                            <h4 class="font-display font-bold text-sm text-ink">Work From Anywhere</h4>
                            <p class="text-xs text-slate2 mt-1.5 leading-relaxed max-w-[150px]">Explore remote projects from top companies hiring globally.</p>
                        </div>
                        <img src="{{ asset('images/earth-icon.png') }}" alt="Globe" class="w-16 h-16 object-contain shrink-0 -mt-1 -mr-1" onerror="this.style.display='none'">
                    </div>
                    <a href="{{ route('student.projects.index', ['work_mode' => 'remote']) }}"
                        class="btn-primary inline-flex items-center gap-1.5 mt-4 bg-brand text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-brand/90 relative z-10">
                        Explore Remote Projects
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    <div class="absolute -right-8 -bottom-10 w-32 h-32 rounded-full bg-brand/10"></div>
                </div>

                <div class="sidebar-card bg-white rounded-2xl shadow-card ring-1 ring-black/[0.03] p-5">
                    <h4 class="font-display font-bold text-sm text-ink">Get Project Alerts</h4>
                    <p class="text-xs text-slate2 mt-1.5 leading-relaxed">Subscribe and never miss a project that matches your profile.</p>
                    <form action="#" method="POST" class="mt-3.5 flex flex-col gap-2">
                        <input type="email" name="email" placeholder="Enter your email" required
                            class="w-full text-xs border border-line rounded-lg px-3 py-2.5 outline-none focus:border-brand focus:ring-1 focus:ring-brand/30 transition-colors">
                        <button type="submit"
                            class="btn-primary bg-brand text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-brand/90 focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">Subscribe</button>
                    </form>
                </div>
            </aside>
        </div>
    </section>

    {{-- ================= PROJECT DETAILS MODAL ================= --}}
    <div id="job-modal" class="hidden fixed inset-0 z-[1100]">
        <div id="job-modal-backdrop" class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
        <div class="relative min-h-full flex items-start justify-center p-4 sm:p-6 pt-12 sm:pt-28">
            <div class="bg-white rounded-2xl shadow-lg ring-1 ring-black/[0.03] w-full max-w-2xl max-h-[75vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-gray-100 shrink-0">
                    <h2 class="font-display font-bold text-base sm:text-lg text-ink">Project Details</h2>
                    <button type="button" id="job-modal-close" aria-label="Close"
                        class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div id="job-modal-content" class="overflow-y-auto p-4 sm:p-6"></div>
            </div>
        </div>
    </div>

    {{-- ================= APPLY MODAL ================= --}}
    <div id="apply-modal" class="hidden fixed inset-0 z-[1200]">
        <div id="apply-modal-backdrop" class="absolute inset-0 bg-black/40 backdrop-blur-sm"></div>
        <div class="relative min-h-full flex items-start justify-center p-4 sm:p-6 pt-12 sm:pt-20">
            <div class="bg-white rounded-2xl shadow-xl ring-1 ring-black/[0.03] w-full max-w-2xl max-h-[80vh] flex flex-col overflow-hidden">
                <div class="flex items-center justify-between px-4 sm:px-6 py-4 border-b border-gray-100 shrink-0">
                    <div>
                        <h2 class="font-display font-bold text-base sm:text-lg text-ink">Apply for this Project</h2>
                        <p class="text-xs text-slate2 mt-0.5" id="apply-project-title">For: Project Name</p>
                    </div>
                    <button type="button" id="apply-modal-close" aria-label="Close"
                        class="w-9 h-9 flex items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:text-gray-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="overflow-y-auto p-4 sm:p-6">
                    <form id="apply-form" method="POST" action="{{ route('student.projects.apply') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="project_id" id="apply-project-id" value="">

                        <div class="space-y-5">
                            <div class="bg-surface rounded-lg p-4 flex items-center justify-between">
                                <div>
                                    <p class="text-[10px] text-slate2 uppercase tracking-wider">Project Budget</p>
                                    <p class="text-lg font-bold text-brand" id="apply-project-budget">—</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] text-slate2 uppercase tracking-wider">Type</p>
                                    <p class="text-sm font-semibold text-ink" id="apply-project-type">Fixed</p>
                                </div>
                            </div>

                            {{-- Cover Letter --}}
                            <div>
                                <label for="cover-letter" class="block text-xs font-semibold text-ink mb-1.5">Cover Letter <span class="text-red-500">*</span></label>
                                <textarea name="cover_letter" id="cover-letter" rows="4" required minlength="50"
                                    placeholder="Tell the employer about your course, relevant skills or projects, and why you're excited about this opportunity..."
                                    class="w-full text-sm border border-line rounded-lg px-3 py-2.5 outline-none focus:border-brand focus:ring-1 focus:ring-brand/30 transition-colors resize-y min-h-[100px]">{{ old('cover_letter') }}</textarea>
                                <p class="text-[10px] text-slate2 mt-1">Minimum 50 characters</p>
                                @error('cover_letter') <p class="text-[10px] text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Resume --}}
                            <div>
                                <label for="resume" class="block text-xs font-semibold text-ink mb-1.5">
                                    Resume @if (!$hasResume)<span class="text-red-500">*</span>@else<span class="text-slate2 font-normal">(optional — your saved resume is used by default)</span>@endif
                                </label>
                                <div class="flex items-center gap-3">
                                    <label class="flex-1 cursor-pointer">
                                        <div class="border-2 border-dashed border-line hover:border-brand rounded-lg px-4 py-3 text-center transition-colors">
                                            <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" {{ $hasResume ? '' : 'required' }} class="hidden">
                                            <div class="flex items-center justify-center gap-2 text-xs text-slate2">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                                </svg>
                                                <span>Upload Resume</span>
                                            </div>
                                        </div>
                                    </label>
                                    <span class="text-[10px] text-slate2 shrink-0">PDF, DOC, DOCX (Max 5MB)</span>
                                </div>
                                <p id="resume-file-name" class="text-[10px] text-brand mt-1 hidden"></p>
                            </div>

                            {{-- GitHub --}}
                            <div>
                                <label for="github" class="block text-xs font-semibold text-ink mb-1.5">GitHub Profile (Optional)</label>
                                <input type="url" name="github" id="github" placeholder="https://github.com/yourusername"
                                    class="w-full text-sm border border-line rounded-lg px-3 py-2.5 outline-none focus:border-brand focus:ring-1 focus:ring-brand/30 transition-colors"
                                    value="{{ old('github', $student->github ?? '') }}">
                            </div>

                            {{-- LinkedIn --}}
                            <div>
                                <label for="linkedin" class="block text-xs font-semibold text-ink mb-1.5">LinkedIn Profile (Optional)</label>
                                <input type="url" name="linkedin" id="linkedin" placeholder="https://linkedin.com/in/yourusername"
                                    class="w-full text-sm border border-line rounded-lg px-3 py-2.5 outline-none focus:border-brand focus:ring-1 focus:ring-brand/30 transition-colors"
                                    value="{{ old('linkedin', $student->linkedin ?? '') }}">
                            </div>

                            {{-- Availability --}}
                            <div>
                                <label class="block text-xs font-semibold text-ink mb-2">Availability <span class="text-red-500">*</span></label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @foreach (['full_time' => 'Full Time', 'part_time' => 'Part Time', 'flexible' => 'Flexible'] as $value => $label)
                                        <label class="flex items-center gap-2.5 p-3 border border-line rounded-lg cursor-pointer hover:border-brand/60 transition-colors has-[:checked]:border-brand has-[:checked]:bg-brand/5">
                                            <input type="radio" name="availability" value="{{ $value }}"
                                                {{ old('availability', $student->availability ?? '') == $value ? 'checked' : '' }}
                                                required class="w-4 h-4 text-brand border-line focus:ring-brand/30">
                                            <span class="text-sm font-medium text-ink">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="pt-4 border-t border-line">
                                <div class="flex items-start gap-2.5 mb-4">
                                    <input type="checkbox" name="terms" id="terms" required class="mt-0.5 w-4 h-4 text-brand border-line rounded focus:ring-brand/30">
                                    <label for="terms" class="text-xs text-slate2">
                                        I confirm that the information provided is accurate and I agree to the
                                        <a href="#" class="text-brand hover:underline">Terms of Service</a> and
                                        <a href="#" class="text-brand hover:underline">Privacy Policy</a>.
                                    </label>
                                </div>
                                <button type="submit"
                                    class="w-full btn-primary bg-brand hover:bg-brand/90 text-white text-sm font-semibold px-6 py-3 rounded-lg transition-colors flex items-center justify-center gap-2">
                                    Submit Application
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= PROJECT DATA FOR JS ================= --}}
    @php
    $contractMeta = $contractMeta ?? [];
    $hiredProjectIds = $hiredProjectIds ?? [];
    $isInProgressPage = ($mode ?? null) === 'in_progress';
        $projectsData = $projects->mapWithKeys(function ($p) use ($appliedProjectIds, $inProgressProjectIds, $hiredProjectIds, $contractUrls, $contractMeta, $isInProgressPage) {
            $reg = optional($p->employer)->employerRegistration;
            $required = $p->requiredPeople();
            $accepted = (int) ($p->accepted_count ?? 0);
            
            return [
                $p->id => [
                    'id' => $p->id,
                    'title' => $p->title,
                    'description' => $p->description,
                    'project_type' => $p->project_type,
                    'experience_level' => $p->experience_level,
                    'budget' => $p->budget,
                    'duration' => $p->duration,
                    'skills' => is_array($p->skills) ? $p->skills : array_filter(array_map('trim', explode(',', (string) $p->skills))),
                    'deadline' => optional($p->deadline)->format('M d, Y'),
                    'created_at' => optional($p->created_at)->format('M d, Y'),
                    'status' => $p->status,
                    'work_mode' => $p->work_mode,
                    'location' => collect([$p->city, $p->district, $p->state, $p->country])->filter()->implode(', '),
                    'company_name' => $reg->company_name ?? 'Company Not Available',
                    'is_verified' => (bool) ($reg->is_verified ?? false),
                    'contact_person' => optional($p->employer)->name ?? 'N/A',
                    'applications_count' => (int) $p->applications_count,
                    'required_people' => $required,
                    'open_positions' => max(0, $required - $accepted),
                    'already_applied' => in_array($p->id, $appliedProjectIds ?? []),
                     'in_progress'     => in_array($p->id, $inProgressProjectIds ?? []),
                     'hired'           => in_array($p->id, $hiredProjectIds ?? []),
                     'contract_url' => $contractUrls[$p->id] ?? null,
                    'signed'       => $contractMeta[$p->id] ?? null,
                    
                ],
            ];
        });
    @endphp
    <script>
        window.projectsData = @json($projectsData);
        window.csrfToken = @json(csrf_token());
    </script>

    <script>
        (function() {
            var modal = document.getElementById('job-modal');
            var content = document.getElementById('job-modal-content');
            var applyModal = document.getElementById('apply-modal');

            // Escape user-provided strings before injecting into innerHTML
            function esc(v) {
                return String(v == null ? '' : v)
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
            }

            function closeModal() {
                modal.classList.add('hidden');
                content.innerHTML = '';
                document.body.style.overflow = '';
            }
            window.closeModal = closeModal;

            function closeApplyModal() {
                applyModal.classList.add('hidden');
                document.body.style.overflow = '';
            }

            window.openApplyModal = function(projectId) {
                var p = window.projectsData[projectId];
                if (!p) return;
                closeModal();
                document.getElementById('apply-project-id').value = p.id;
                document.getElementById('apply-project-title').textContent = 'For: ' + (p.title || 'Project');
                document.getElementById('apply-project-budget').textContent = p.budget || 'Not specified';
                document.getElementById('apply-project-type').textContent = p.project_type ?
                    p.project_type.charAt(0).toUpperCase() + p.project_type.slice(1) : 'N/A';
                applyModal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            };

            window.openJobModal = function(projectId) {
                var p = window.projectsData[projectId];
                if (!p) {
                    content.innerHTML = '<div class="text-center py-8"><p class="text-sm text-red-600 font-medium">Project data not available</p>' +
                        '<p class="text-xs text-slate2 mt-1">Please try refreshing the page</p></div>';
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                    return;
                }

                var statusKey   = p.hired ? 'hired' : (p.status || 'pending');
                var statusLabel = p.hired ? 'hired' : (p.status ? p.status.replace('_', ' ') : 'pending');
                
                var skills = (p.skills || []).map(function(s) {
                    return '<span class="text-[11px] font-medium text-ink/70 bg-surface px-2.5 py-1 rounded-full">' + esc(s) + '</span>';
                }).join('');

                var verified = p.is_verified ?
                    '<span class="verified-badge"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M12 2.25a4.5 4.5 0 013.4 1.55 4.5 4.5 0 013.5 1.3 4.5 4.5 0 011.3 3.5A4.5 4.5 0 0121.75 12a4.5 4.5 0 01-1.55 3.4 4.5 4.5 0 01-1.3 3.5 4.5 4.5 0 01-3.5 1.3A4.5 4.5 0 0112 21.75a4.5 4.5 0 01-3.4-1.55 4.5 4.5 0 01-3.5-1.3 4.5 4.5 0 01-1.3-3.5A4.5 4.5 0 012.25 12a4.5 4.5 0 011.55-3.4 4.5 4.5 0 011.3-3.5 4.5 4.5 0 013.5-1.3A4.5 4.5 0 0112 2.25z" clip-rule="evenodd"/></svg>Verified</span>' : '';

                var action;
                    if (p.hired) {
                        action = '<span class="inline-flex items-center px-4 py-2 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Hired</span>';
                    } else if (p.in_progress) {
                        action = '<span class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-100 text-blue-700 text-xs font-semibold">In Progress</span>';
                    } else if (p.already_applied) {
                        action = '<span class="inline-flex items-center px-4 py-2 rounded-lg bg-green-100 text-green-700 text-xs font-semibold">Application Submitted</span>';
                    } else if (p.open_positions < 1) {
                        action = '<span class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-500 text-xs font-semibold">Positions Filled</span>';
                    } else {
                        action = '<button type="button" onclick="openApplyModal(' + Number(p.id) + ')" class="btn-primary bg-brand hover:bg-brand/90 text-white text-xs font-semibold px-4 py-2 rounded-lg transition-colors">Apply Now</button>';
                    }
                    
                    if (p.contract_url) {
                        action = '<a href="' + esc(p.contract_url) + '" target="_blank" rel="noopener" ' +
                            'class="inline-flex items-center px-4 py-2 rounded-lg border border-brand text-brand text-xs font-semibold hover:bg-brand/5 mr-2">View Contract</a>' + action;
                    }
                 var signedBlock = '';

if (p.signed && p.signed.upload_url) {
    if (p.signed.signed_url) {
        // Already uploaded: show read-only info, no form
        signedBlock =
            '<div class="rounded-xl border border-green-200 bg-green-50 p-4">' +
                '<h4 class="font-display font-semibold text-sm text-ink">Signed Contract</h4>' +
                '<p class="text-xs text-green-700 mt-2">' +
                    'Signed contract uploaded' +
                    (p.signed.signed_at ? ' on ' + esc(p.signed.signed_at) : '') +
                    ' · <a href="' + esc(p.signed.signed_url) +
                    '" target="_blank" rel="noopener" class="font-semibold underline">View signed copy</a>' +
                '</p>' +
                '<p class="text-[11px] text-slate2 mt-1">This upload is final and cannot be replaced.</p>' +
            '</div>';
    } else {
        // Not uploaded yet: show upload form
        signedBlock =
            '<div class="rounded-xl border border-brand/20 bg-brand/5 p-4">' +
                '<h4 class="font-display font-semibold text-sm text-ink">Signed Contract</h4>' +
                '<p class="text-xs text-slate2 mt-1">' +
                    'The employer has sent you a contract. Download and review it, then upload your signed copy. ' +
                    'You can only upload once, so please check the file before submitting.' +
                '</p>' +
                '<p class="text-xs text-amber-600 mt-2">You have not uploaded your signed contract yet.</p>' +
                '<form method="POST" action="' + esc(p.signed.upload_url) +
                    '" enctype="multipart/form-data" class="mt-3 flex flex-col sm:flex-row gap-3 sm:items-center"' +
                    ' onsubmit="return confirm(\'Once uploaded, the signed contract cannot be replaced. Continue?\');">' +
                    '<input type="hidden" name="_token" value="' + esc(window.csrfToken) + '">' +
                    '<input type="file" name="signed_contract" accept=".pdf,.jpg,.jpeg,.png" required ' +
                        'class="flex-1 text-xs text-slate2 file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:text-xs file:font-semibold file:text-brand">' +
                    '<button type="submit" class="btn-primary bg-brand text-white text-xs font-semibold px-4 py-2.5 rounded-lg">Upload Signed Contract</button>' +
                '</form>' +
            '</div>';
    }
}
                function detail(label, value, cls) {
                    return '<div><p class="text-[10px] text-slate2 uppercase tracking-wider">' + label +
                        '</p><p class="text-sm font-semibold ' + (cls || 'text-ink') + '">' + esc(value) + '</p></div>';
                }

               content.innerHTML =
    '<div class="space-y-5">' +

    '<div class="flex items-start justify-between gap-4 flex-wrap">' +
        '<div class="flex-1 min-w-[200px]">' +
            '<h3 class="font-display font-bold text-lg sm:text-xl text-ink">' +
                esc(p.title || 'Untitled Project') +
            '</h3>' +

            '<div class="flex items-center gap-2 mt-1.5 flex-wrap">' +
                '<span class="text-sm font-semibold text-ink">' +
                    esc(p.company_name) +
                '</span>' + verified +
            '</div>' +

            '<p class="text-xs text-slate2 mt-1">' +
                '<span class="font-medium">Contact Person:</span> ' +
                esc(p.contact_person) +
            '</p>' +

            '<p class="text-xs text-slate2">' +
                '<span class="font-medium">Posted:</span> ' +
                esc(p.created_at) +
            '</p>' +
        '</div>' +

        '<span class="status-badge status-' + esc(statusKey) + ' shrink-0">' +
            esc(statusLabel) +
        '</span>' +
    '</div>' +

    '<div class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-3 bg-surface rounded-lg">' +
        detail(
            'Type',
            p.project_type
                ? p.project_type.charAt(0).toUpperCase() + p.project_type.slice(1)
                : 'N/A'
        ) +
        detail('Budget', p.budget || 'Not specified', 'text-brand') +
        (p.duration ? detail('Duration', p.duration) : '') +
        (p.deadline ? detail('Deadline', p.deadline) : '') +
        (p.experience_level
            ? detail('Experience', p.experience_level.charAt(0).toUpperCase() + p.experience_level.slice(1))
            : '') +
        detail('Positions', p.open_positions + ' open of ' + p.required_people) +
    '</div>' +

    '<div class="flex flex-wrap gap-2">' +
        (p.work_mode
            ? '<span class="text-xs font-medium px-3 py-1 rounded-full bg-brand/10 text-brand capitalize">' +
                esc(p.work_mode) +
              '</span>'
            : '') +
        '<span class="text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-600">' +
            esc(p.applications_count) + ' applied' +
        '</span>' +
    '</div>' +

    (p.location
        ? '<div>' +
            '<h4 class="font-display font-semibold text-sm text-ink mb-1">Location</h4>' +
            '<p class="text-sm text-slate2">' + esc(p.location) + '</p>' +
          '</div>'
        : '') +

    (p.description
        ? '<div>' +
            '<h4 class="font-display font-semibold text-sm text-ink mb-1">Description</h4>' +
            '<p class="text-sm text-slate2 leading-relaxed whitespace-pre-line">' +
                esc(p.description) +
            '</p>' +
          '</div>'
        : '') +

    (skills
        ? '<div>' +
            '<h4 class="font-display font-semibold text-sm text-ink mb-1">Required Skills</h4>' +
            '<div class="flex flex-wrap gap-1.5">' + skills + '</div>' +
          '</div>'
        : '') +

    // Signed contract upload section
    signedBlock +

    '<div class="flex items-center justify-between pt-4 border-t border-line">' +
        '<span class="text-xs text-slate2">Posted ' + esc(p.created_at) + '</span>' +
        action +
    '</div>' +

    '</div>';

modal.classList.remove('hidden');
document.body.style.overflow = 'hidden';
            };

            document.addEventListener('click', function(e) {
                if (e.target.closest('#job-modal-close') || e.target.id === 'job-modal-backdrop') closeModal();
                if (e.target.closest('#apply-modal-close') || e.target.id === 'apply-modal-backdrop') closeApplyModal();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') { closeModal(); closeApplyModal(); }
            });

            // Show chosen resume file name
            var resumeInput = document.getElementById('resume');
            if (resumeInput) {
                resumeInput.addEventListener('change', function() {
                    var label = document.getElementById('resume-file-name');
                    if (resumeInput.files.length) {
                        label.textContent = 'Selected: ' + resumeInput.files[0].name;
                        label.classList.remove('hidden');
                    }
                });
            }

            // Auto-submit filters when radio buttons change
            var filterForm = document.getElementById('filter-form');
            filterForm.querySelectorAll('input[type="radio"]').forEach(function(input) {
                input.addEventListener('change', function() { filterForm.submit(); });
            });

            // Sort dropdown lives outside the filter form, so copy its value into the form
            document.getElementById('sort-select').addEventListener('change', function() {
                document.getElementById('sort-hidden').value = this.value;
                filterForm.submit();
            });
        })();
    </script>
@endsection