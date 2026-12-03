@extends('layouts.app')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

    .wr-page { font-family: 'Inter', sans-serif; }
    .wr-display { font-family: 'Plus Jakarta Sans', sans-serif; }

    .wr-hero {
        background:
            radial-gradient(700px 320px at 92% 0%, rgba(123, 160, 255, .30), transparent 60%),
            radial-gradient(500px 260px at 0% 100%, rgba(60, 118, 248, .08), transparent 60%),
            linear-gradient(135deg, #EAF0FF 0%, #F3F6FF 55%, #F7F9FF 100%);
    }

    .wr-card {
        box-shadow: 0 1px 2px rgba(15, 27, 61, .04), 0 10px 28px -14px rgba(15, 27, 61, .12);
    }

    .wr-day { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease; }
    a.wr-day:hover { transform: translateY(-2px); box-shadow: 0 10px 18px -8px rgba(15, 27, 61, .45); }

    .wr-bar-fill { background: linear-gradient(90deg, #2A47B8 0%, #3C76F8 100%); }

    .wr-btn { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease; }
    .wr-btn:hover { transform: translateY(-1px); box-shadow: 0 10px 20px -8px rgba(60, 118, 248, .6); }
    .wr-btn:active { transform: translateY(0); }

    .wr-input { transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease; }

    ::selection { background: rgba(60, 118, 248, .18); }
</style>

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    ink: '#0F1B3D',
                    slate2: '#64708A',
                    brand: '#3C76F8',
                    surface: '#F3F6FC',
                    line: '#E6EAF4',
                }
            }
        }
    }
</script>

<div class="wr-page min-h-screen bg-[#F7F9FD] text-slate-800 py-6 sm:py-8 px-4 sm:px-6 lg:px-8 flex justify-center">
    <div class="w-full max-w-7xl">

        @if (!$bid)
            <div class="wr-card bg-white ring-1 ring-black/[0.04] rounded-3xl p-10 sm:p-14 text-center">
                <div class="w-14 h-14 rounded-full bg-brand/10 flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-journal-text text-xl text-brand"></i>
                </div>
                <h1 class="wr-display text-xl font-bold text-ink mb-2">No active project yet</h1>
                <p class="text-sm text-slate2">Work reports become available after you upload the signed contract for an accepted project.</p>
            </div>
        @else

        @php
            $routeParams = fn ($extra = []) => array_merge(['bid' => $bid->id], $extra);

            $project = $bid->project;
            $projectTitle = $project?->title ?? ('Project #' . $bid->project_id);
            $employer = $project?->employer;
            $clientName = $employer?->employerRegistration?->company_name ?? ($employer?->name ?? null);
            $contactPerson = $employer?->name ?? null;
            $clientEmail = $employer?->email ?? null;
            $projectType = $project?->project_type ? ucfirst($project->project_type) : null;
            $workMode = $project?->work_mode ? ucfirst($project->work_mode) : null;
            $experience = $project?->experience_level ? ucfirst($project->experience_level) : null;
            $budget = $project?->budget ?? null;

            // Previous / next / today day links, derived from selectable calendar cells
            $selectableDates = collect($cells)->filter(fn ($c) => $c['in_month'] && $c['selectable'])
                ->map(fn ($c) => $c['date']->toDateString())->values();
            $selKey = $selected?->toDateString();
            $selIdx = $selKey ? $selectableDates->search($selKey) : false;
            $prevDay = ($selIdx !== false && $selIdx > 0) ? $selectableDates[$selIdx - 1] : null;
            $nextDay = ($selIdx !== false && $selIdx < $selectableDates->count() - 1) ? $selectableDates[$selIdx + 1] : null;
            $todayCell = collect($cells)->first(fn ($c) => $c['in_month'] && $c['today'] && $c['selectable']);
            $dayUrl = fn ($d) => route('freelancer.work-reports.index', $routeParams(['month' => $month->format('Y-m'), 'date' => $d]));
        @endphp

        {{-- ================= HEADER ================= --}}
        <div class="wr-hero relative overflow-hidden rounded-3xl ring-1 ring-black/[0.04] mb-6 px-6 sm:px-8 py-6 sm:py-7">
            <div class="absolute -right-10 -top-16 w-64 h-64 rounded-full bg-white/40 pointer-events-none"></div>

            {{-- Optional hero image (replace with your own) --}}
            <img src="{{ asset('assets/img/ve.webp') }}" alt=""
                class="hidden xl:block absolute right-0 bottom-0 h-full w-auto object-contain select-none pointer-events-none"
                onerror="this.style.display='none'">

            <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5">
                <div class="flex items-start gap-4 min-w-0">
                    <span class="hidden sm:flex w-14 h-14 rounded-2xl bg-white ring-1 ring-black/[0.04] shadow-md shadow-black/5 items-center justify-center shrink-0">
                        <i class="bi bi-briefcase-fill text-brand text-xl"></i>
                    </span>
                    <div class="min-w-0">
                        <h1 class="wr-display text-2xl sm:text-[28px] font-extrabold text-ink tracking-tight leading-tight">{{ $projectTitle }}</h1>

                        @if ($clientName)
                            <p class="flex items-center gap-1.5 text-sm text-ink/80 font-semibold mt-1.5">
                                <i class="bi bi-building text-slate2 text-[13px]"></i> {{ $clientName }}
                            </p>
                        @endif

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-3 text-xs text-slate2 font-medium">
                            <span class="flex items-center gap-1.5">
                                <i class="bi bi-calendar3"></i>
                                {{ $startDate->format('M j, Y') }} – {{ $endDate->format('M j, Y') }}
                            </span>
                            <span class="flex items-center gap-1.5">
                                <i class="bi bi-clock"></i> {{ $totalDays }} working days
                            </span>
                            @if ($projectType)
                                <span class="bg-white/80 ring-1 ring-black/[0.04] text-brand font-semibold px-3 py-1 rounded-full">{{ $projectType }}</span>
                            @endif
                        </div>

                        @if ($bids->count() > 1)
                            <select class="mt-3 text-sm text-ink font-medium border border-line rounded-xl px-3.5 py-2 bg-white shadow-sm focus:outline-none focus:ring-2 focus:ring-brand/20 focus:border-brand"
                                    onchange="window.location='{{ route('freelancer.work-reports.index') }}?bid='+this.value">
                                @foreach ($bids as $b)
                                    <option value="{{ $b->id }}" @selected($b->id === $bid->id)>
                                        {{ $b->project?->title ?? ('Project #' . $b->project_id) }}
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                </div>

                {{-- Progress card --}}
                <div class="flex items-center gap-4 bg-white/90 ring-1 ring-black/[0.04] shadow-md shadow-black/5 rounded-2xl px-5 py-4 w-full lg:w-[400px] xl:mr-40">
                    <div class="relative w-14 h-14 rounded-full flex items-center justify-center shrink-0"
                         style="background: conic-gradient(#3C76F8 {{ (int) $latestProgress }}%, #E6EAF4 0);">
                        <div class="w-[44px] h-[44px] rounded-full bg-white flex items-center justify-center">
                            <span class="wr-display text-[11px] font-extrabold text-ink">{{ $latestProgress }}%</span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-semibold text-ink">{{ $submittedCount }}/{{ $totalDays }} reports · {{ $latestProgress }}% done</p>
                            @if ($projectDone)
                                <span class="bg-slate-700 text-white text-[10px] font-bold px-3 py-1 rounded-full whitespace-nowrap">Period ended</span>
                            @else
                                <span class="bg-green-100 text-green-700 text-[10px] font-bold px-3 py-1 rounded-full whitespace-nowrap flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> In progress
                                </span>
                            @endif
                        </div>
                        <div class="mt-2.5 bg-blue-100 rounded-full h-1.5 overflow-hidden">
                            <div class="wr-bar-fill h-1.5 rounded-full" style="width: {{ (int) $latestProgress }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 text-sm bg-green-50 border border-green-200 text-green-800 font-medium rounded-xl px-4 py-3 shadow-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 text-sm bg-red-50 border border-red-200 text-red-800 font-medium rounded-xl px-4 py-3 shadow-sm">
                <ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        {{-- ================= 3 COLUMNS ================= --}}
        <div class="grid grid-cols-1 lg:grid-cols-[300px_minmax(0,1fr)] xl:grid-cols-[300px_minmax(0,1fr)_270px] gap-5 items-start">

            {{-- ========== LEFT: Project Calendar ========== --}}
            <div class="wr-card bg-white ring-1 ring-black/[0.04] rounded-2xl overflow-hidden">
                <div class="p-5">
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center">
                            <i class="bi bi-calendar-event-fill text-brand text-sm"></i>
                        </span>
                        <h2 class="wr-display text-ink font-bold text-base tracking-tight">Project Calendar</h2>
                    </div>

                    {{-- Month nav --}}
                    <div class="flex justify-between items-center mb-4">
                        @foreach ([['prev', $prevMonth, 'bi-chevron-left']] as [$k, $m, $icon])
                            @if ($m)
                                <a href="{{ route('freelancer.work-reports.index', $routeParams(['month' => $m->format('Y-m')] + ($selected ? ['date' => $selected->toDateString()] : []))) }}"
                                   class="w-7 h-7 flex items-center justify-center rounded-full text-ink hover:bg-brand hover:text-white transition-all">
                                    <i class="bi {{ $icon }} text-xs"></i>
                                </a>
                            @else
                                <span class="w-7 h-7 flex items-center justify-center rounded-full text-slate-300 cursor-not-allowed"><i class="bi {{ $icon }} text-xs"></i></span>
                            @endif
                        @endforeach

                        <h3 class="wr-display text-ink font-bold text-sm tracking-tight">{{ $month->format('F Y') }}</h3>

                        @foreach ([['next', $nextMonth, 'bi-chevron-right']] as [$k, $m, $icon])
                            @if ($m)
                                <a href="{{ route('freelancer.work-reports.index', $routeParams(['month' => $m->format('Y-m')] + ($selected ? ['date' => $selected->toDateString()] : []))) }}"
                                   class="w-7 h-7 flex items-center justify-center rounded-full text-ink hover:bg-brand hover:text-white transition-all">
                                    <i class="bi {{ $icon }} text-xs"></i>
                                </a>
                            @else
                                <span class="w-7 h-7 flex items-center justify-center rounded-full text-slate-300 cursor-not-allowed"><i class="bi {{ $icon }} text-xs"></i></span>
                            @endif
                        @endforeach
                    </div>

                    <div class="grid grid-cols-7 gap-y-1.5 gap-x-1 mb-5 text-center">
                        @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow)
                            <div class="text-[10px] font-semibold text-slate2 pb-1.5">{{ $dow }}</div>
                        @endforeach

                        @foreach ($cells as $c)
                            @php
                                if (!$c['in_month']) { echo '<div></div>'; continue; }

                                $base = 'wr-day w-full max-w-[34px] mx-auto aspect-square flex flex-col items-center justify-center rounded-full text-xs font-semibold ';
                                $style = match ($c['state']) {
                                    'submitted' => 'bg-[#2A47B8] text-white font-bold shadow-md shadow-[#2A47B8]/30 hover:bg-[#1F3794]',
                                    'due'       => 'bg-[#B45309] text-white font-bold shadow-md shadow-[#B45309]/30 hover:bg-[#92400E]',
                                    'missed'    => 'bg-[#BE123C] text-white font-bold shadow-md shadow-[#BE123C]/30 hover:bg-[#9F1239]',
                                    'upcoming'  => 'bg-white text-ink font-bold border-2 border-[#334155] hover:bg-[#F1F5F9]',
                                    default     => 'text-slate-300 bg-transparent cursor-not-allowed select-none',
                                };
                                $dot = match ($c['state']) {
                                    'submitted' => 'bg-white', 'due' => 'bg-white', 'missed' => 'bg-white', default => null,
                                };
                                $ring = $c['selected'] ? ' ring-2 ring-offset-1 ring-offset-white ' . ($c['state'] === 'due' ? 'ring-[#92400E]' : ($c['today'] ? 'ring-brand' : 'ring-ink')) : '';
                                $isSolid = in_array($c['state'], ['submitted', 'due', 'missed']);
                                $todayMark = $c['today'] && $c['state'] !== 'off' ? ' underline decoration-2 underline-offset-2 ' . ($isSolid ? 'decoration-white' : 'decoration-[#2A47B8]') : '';
                                $cls = $base . $style . $ring . $todayMark;
                            @endphp

                            @if ($c['selectable'])
                                <a href="{{ route('freelancer.work-reports.index', $routeParams(['month' => $month->format('Y-m'), 'date' => $c['date']->toDateString()])) }}" class="{{ $cls }} cursor-pointer">
                                    {{ $c['date']->day }}
                                    @if ($dot)<div class="w-1 h-1 rounded-full {{ $dot }} mt-px"></div>@endif
                                </a>
                            @else
                                <div class="{{ $cls }}">{{ $c['date']->day }}</div>
                            @endif
                        @endforeach
                    </div>

                    <div class="grid grid-cols-2 gap-x-3 gap-y-2 text-[11px] font-semibold text-ink border-t border-line pt-4">
                        <div class="flex items-center gap-1.5"><div class="w-2.5 h-2.5 rounded-full bg-[#2A47B8]"></div> Submitted</div>
                        <div class="flex items-center gap-1.5"><div class="w-2.5 h-2.5 rounded-full bg-[#B45309]"></div> Due today</div>
                        <div class="flex items-center gap-1.5"><div class="w-2.5 h-2.5 rounded-full bg-[#BE123C]"></div> Missed</div>
                        <div class="flex items-center gap-1.5"><div class="w-2.5 h-2.5 rounded-full bg-white border-2 border-[#334155]"></div> Upcoming</div>
                    </div>

                    <div class="mt-4 flex items-start gap-2.5 bg-[#F1F6FF] border border-blue-100/70 rounded-xl px-3.5 py-3 text-[11px] text-slate2 leading-snug">
                        <i class="bi bi-info-circle text-brand mt-0.5"></i>
                        Click on a date to view or add work reports for that day.
                    </div>
                </div>
            </div>

            {{-- ========== MIDDLE: Selected day + Form ========== --}}
            <div class="wr-card bg-white ring-1 ring-black/[0.04] rounded-2xl overflow-hidden min-w-0">
                <div class="p-5 sm:p-6 flex flex-col">
                    @if (!$selected)
                        <h3 class="wr-display text-ink font-bold text-lg mb-1">Work has not started yet</h3>
                        <p class="text-sm text-slate2">Reporting opens on {{ $startDate->format('F j, Y') }}.</p>
                    @else
                        {{-- Date header --}}
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="w-9 h-9 rounded-lg bg-brand/10 flex items-center justify-center">
                                    <i class="bi bi-calendar-check text-brand"></i>
                                </span>
                                <h3 class="wr-display text-ink font-bold text-lg tracking-tight">Selected date: {{ $selected->format('F j') }}</h3>
                                <span class="text-[11px] font-semibold text-brand bg-brand/10 px-3 py-1 rounded-full">Day {{ $selectedDayNo }} of {{ $totalDays }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                @if ($prevDay)
                                    <a href="{{ $dayUrl($prevDay) }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-ink hover:bg-brand hover:text-white hover:border-brand transition-all"><i class="bi bi-chevron-left text-xs"></i></a>
                                @else
                                    <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-slate-300 cursor-not-allowed"><i class="bi bi-chevron-left text-xs"></i></span>
                                @endif
                                @if ($nextDay)
                                    <a href="{{ $dayUrl($nextDay) }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-ink hover:bg-brand hover:text-white hover:border-brand transition-all"><i class="bi bi-chevron-right text-xs"></i></a>
                                @else
                                    <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-slate-300 cursor-not-allowed"><i class="bi bi-chevron-right text-xs"></i></span>
                                @endif
                                @if ($todayCell)
                                    <a href="{{ $dayUrl($todayCell['date']->toDateString()) }}" class="h-8 px-3.5 flex items-center justify-center rounded-lg border border-line text-xs font-semibold text-ink hover:bg-brand hover:text-white hover:border-brand transition-all">Today</a>
                                @endif
                            </div>
                        </div>

                        {{-- Status panel --}}
                        <div class="mt-5 flex items-center gap-4 bg-[#F1F6FF] border border-blue-100/70 rounded-2xl px-4 sm:px-5 py-4">
                            <span class="w-11 h-11 rounded-full bg-white shadow-sm flex items-center justify-center shrink-0">
                                <i class="bi bi-file-earmark-text text-brand text-lg"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-ink">{{ $selectedReport ? 'Report submitted' : 'Report not submitted' }}</p>
                                <p class="text-xs text-slate2 mt-0.5">{{ $selectedReport ? 'Report submitted — you can edit it' : 'Add your work report for this day.' }}</p>
                            </div>
                            <a href="#report-form" class="wr-btn shrink-0 bg-brand hover:bg-[#2F63D8] text-white text-xs font-semibold px-4 py-2.5 rounded-lg shadow-md shadow-brand/25 flex items-center gap-1.5">
                                <i class="bi {{ $selectedReport ? 'bi-pencil' : 'bi-plus-lg' }} text-[11px]"></i>
                                {{ $selectedReport ? 'Edit Report' : 'Add Report' }}
                            </a>
                        </div>

                        {{-- Form --}}
                        <div id="report-form" class="mt-6 pt-5 border-t border-line scroll-mt-6">
                            <form action="{{ route('freelancer.work-reports.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col">
                                @csrf
                                <input type="hidden" name="freelancer_bid_id" value="{{ $bid->id }}">
                                <input type="hidden" name="report_date" value="{{ $selected->toDateString() }}">

                                <div class="mb-4">
                                    <label class="block text-[11px] font-bold text-ink mb-1.5 uppercase tracking-wider">Report title</label>
                                    <input type="text" name="title" required maxlength="255" placeholder="e.g. Completed login page"
                                           value="{{ old('title', $selectedReport?->title) }}"
                                           class="wr-input w-full bg-surface border border-line text-ink text-sm rounded-xl px-4 py-3 focus:outline-none focus:bg-white focus:ring-2 focus:ring-brand/20 focus:border-brand placeholder-slate-400">
                                </div>

                                <div class="mb-4">
                                    <label class="block text-[11px] font-bold text-ink mb-1.5 uppercase tracking-wider">Work description</label>
                                    <textarea name="work_description" rows="4" required placeholder="Enter completed tasks..."
                                              class="wr-input w-full bg-surface border border-line text-ink text-sm rounded-xl px-4 py-3 focus:outline-none focus:bg-white focus:ring-2 focus:ring-brand/20 focus:border-brand placeholder-slate-400 resize-none">{{ old('work_description', $selectedReport?->work_description) }}</textarea>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                                    <div>
                                        <label class="block text-[11px] font-bold text-ink mb-1.5 uppercase tracking-wider">Challenges <span class="normal-case tracking-normal text-slate-400 font-medium">(optional)</span></label>
                                        <textarea name="challenges" rows="2" placeholder="Any blockers?"
                                                  class="wr-input w-full bg-surface border border-line text-ink text-sm rounded-xl px-4 py-3 focus:outline-none focus:bg-white focus:ring-2 focus:ring-brand/20 focus:border-brand placeholder-slate-400 resize-none">{{ old('challenges', $selectedReport?->challenges) }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-ink mb-1.5 uppercase tracking-wider">Next steps <span class="normal-case tracking-normal text-slate-400 font-medium">(optional)</span></label>
                                        <textarea name="next_steps" rows="2" placeholder="Plan for the next working day"
                                                  class="wr-input w-full bg-surface border border-line text-ink text-sm rounded-xl px-4 py-3 focus:outline-none focus:bg-white focus:ring-2 focus:ring-brand/20 focus:border-brand placeholder-slate-400 resize-none">{{ old('next_steps', $selectedReport?->next_steps) }}</textarea>
                                    </div>
                                </div>

                                @php $progress = (int) old('progress_percentage', $selectedReport?->progress_percentage ?? $latestProgress); @endphp
                                <div class="mb-5">
                                    <label class="block text-[11px] font-bold text-ink mb-2 uppercase tracking-wider">Overall project progress</label>
                                    <div class="flex items-center gap-3">
                                        <div class="flex-1 bg-blue-100 rounded-full h-2.5 cursor-pointer relative" id="progress-container">
                                            <div class="wr-bar-fill h-2.5 rounded-full transition-all duration-150" id="progress-bar" style="width: {{ $progress }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-brand bg-brand/10 rounded-lg px-2 py-1 w-12 text-center" id="progress-text">{{ $progress }}%</span>
                                    </div>
                                    <input type="hidden" name="progress_percentage" id="progress-input" value="{{ $progress }}">
                                </div>

                                <div class="mb-5">
                                    <input type="file" name="attachment" id="attachment" class="hidden" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.zip">
                                    <label for="attachment" class="w-full flex items-center justify-center gap-2 bg-surface border-2 border-dashed border-[#CBD5F0] hover:border-brand hover:bg-brand/5 text-ink text-sm font-semibold py-3 rounded-xl cursor-pointer transition-all">
                                        <i class="bi bi-paperclip text-brand"></i>
                                        <span id="attachment-label">Attach file (max 5 MB)</span>
                                    </label>
                                    @if ($selectedReport?->attachment_path)
                                        <a href="{{ route('freelancer.work-reports.attachment', $selectedReport) }}" target="_blank" class="block text-xs font-semibold text-brand hover:underline mt-2 text-center">View current attachment</a>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-line">
                                    <button type="submit" class="wr-btn w-full bg-brand hover:bg-[#2F63D8] text-white text-sm font-semibold py-3.5 rounded-xl shadow-md shadow-brand/30 focus:ring-4 focus:ring-brand/30">
                                        {{ $selectedReport ? 'Update Work Report' : 'Submit Work Report' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            {{-- ========== RIGHT: Project Info + Quick Actions ========== --}}
            <div class="space-y-5 lg:col-span-2 xl:col-span-1 grid lg:grid-cols-2 xl:block gap-5">

                <div class="wr-card bg-white ring-1 ring-black/[0.04] rounded-2xl p-5 xl:mb-5">
                    <div class="flex items-center gap-2.5 mb-4">
                        <span class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center">
                            <i class="bi bi-file-earmark-text text-brand text-sm"></i>
                        </span>
                        <h2 class="wr-display text-ink font-bold text-base tracking-tight">Project Info</h2>
                    </div>

                    <dl class="divide-y divide-line text-xs">
                        @if ($clientName)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <dt class="text-slate2">Client</dt>
                                <dd class="font-semibold text-ink text-right">{{ $clientName }}</dd>
                            </div>
                        @endif
                        @if ($contactPerson)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <dt class="text-slate2">Contact Person</dt>
                                <dd class="font-semibold text-ink text-right">{{ $contactPerson }}</dd>
                            </div>
                        @endif
                        @if ($budget)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <dt class="text-slate2">Budget</dt>
                                <dd class="font-semibold text-ink text-right">{{ $budget }}</dd>
                            </div>
                        @endif
                        @if ($workMode)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <dt class="text-slate2">Work Mode</dt>
                                <dd class="font-semibold text-ink text-right flex items-center gap-1.5"><i class="bi bi-geo-alt text-brand"></i>{{ $workMode }}</dd>
                            </div>
                        @endif
                        @if ($experience)
                            <div class="flex items-center justify-between gap-3 py-3">
                                <dt class="text-slate2">Experience Level</dt>
                                <dd class="font-semibold text-ink text-right flex items-center gap-1.5"><i class="bi bi-bar-chart-fill text-brand"></i>{{ $experience }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                @if ($clientEmail)
                    <div class="wr-card bg-white ring-1 ring-black/[0.04] rounded-2xl p-5">
                        <div class="flex items-center gap-2.5 mb-4">
                            <span class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center">
                                <i class="bi bi-lightning-charge-fill text-brand text-sm"></i>
                            </span>
                            <h2 class="wr-display text-ink font-bold text-base tracking-tight">Quick Actions</h2>
                        </div>
                        <a href="mailto:{{ $clientEmail }}?subject={{ rawurlencode('Re: ' . $projectTitle) }}"
                           class="wr-btn w-full flex items-center justify-center gap-2 bg-brand hover:bg-[#2F63D8] text-white text-xs font-semibold py-3 rounded-lg shadow-md shadow-brand/25">
                            <i class="bi bi-envelope"></i> Contact Client
                        </a>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Attachment filename
    const file = document.getElementById('attachment');
    if (file) file.addEventListener('change', () => {
        document.getElementById('attachment-label').textContent = file.files[0]?.name ?? 'Attach file (max 5 MB)';
    });

    // Draggable progress bar
    const container = document.getElementById('progress-container');
    if (!container) return;
    const bar = document.getElementById('progress-bar');
    const text = document.getElementById('progress-text');
    const input = document.getElementById('progress-input');
    let dragging = false;

    function update(e) {
        if (!dragging) return;
        const rect = container.getBoundingClientRect();
        const x = Math.min(Math.max(e.clientX - rect.left, 0), rect.width);
        const pct = Math.round((x / rect.width) * 100);
        bar.style.width = pct + '%';
        text.textContent = pct + '%';
        input.value = pct;
    }
    container.addEventListener('mousedown', e => { dragging = true; update(e); });
    window.addEventListener('mousemove', update);
    window.addEventListener('mouseup', () => dragging = false);
    container.addEventListener('touchstart', e => { dragging = true; update(e.touches[0]); }, {passive: true});
    window.addEventListener('touchmove', e => { if (dragging) update(e.touches[0]); }, {passive: true});
    window.addEventListener('touchend', () => dragging = false);
});
</script>
@endpush