@extends('layouts.app')

@section('content')
    {{-- ================= PAGE STYLES ================= --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }

        .inquiry-card { transition: transform .2s ease, box-shadow .2s ease; }
        .inquiry-card:hover { transform: translateY(-2px); }

        .btn-primary { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 18px -6px rgba(60, 118, 248, .45); }

        .hero-glow::before {
            content: ''; position: absolute; right: -40px; top: -60px; width: 360px; height: 360px;
            background: radial-gradient(circle, rgba(147, 180, 255, .35), transparent 70%); pointer-events: none;
        }
        ::selection { background: rgba(60, 118, 248, .18); }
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
                        ink: '#0F1B3D',
                        slate2: '#64708A',
                        brand: '#3C76F8',
                        surface: '#F3F6FC',
                        line: '#E6EAF4',
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(15,27,61,0.04), 0 6px 20px -10px rgba(15,27,61,0.10)',
                        cardHover: '0 4px 10px rgba(15,27,61,0.06), 0 16px 32px -14px rgba(60,118,248,0.20)',
                    }
                }
            }
        }
    </script>

    @php
        // Avatar colour sets (soft background + letter colour)
        $avatarStyles = [
            ['bg-blue-500', 'text-white'],
            ['bg-purple-100', 'text-purple-600'],
            ['bg-emerald-100', 'text-emerald-600'],
            ['bg-pink-100', 'text-pink-500'],
        ];

        // Status badge styles
        $statusStyles = [
            'new' => ['New', 'bg-blue-100 text-blue-600'],
            'replied' => ['Replied', 'bg-green-100 text-green-600'],
            'in_progress' => ['In Progress', 'bg-blue-100 text-blue-600'],
            'closed' => ['Closed', 'bg-gray-100 text-gray-500'],
        ];
    @endphp

    <div class="bg-[#F7F9FD] min-h-screen">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

            {{-- ================= HERO ================= --}}
            <section
                class="hero-glow relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#EEF3FF] via-[#F4F7FF] to-[#EAF1FF] ring-1 ring-black/[0.03]">
                <div class="relative z-10 grid lg:grid-cols-[1fr_1fr] gap-6 items-center px-6 sm:px-10 py-8 sm:py-10">

                    {{-- LEFT --}}
                    <div>
                        <span
                            class="inline-flex items-center gap-1.5 text-[10px] font-bold tracking-wider uppercase text-brand bg-brand/10 px-3 py-1.5 rounded-full">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Freelancer Dashboard
                        </span>

                        <h1 class="font-display text-4xl sm:text-5xl font-extrabold leading-[1.1] tracking-tight text-ink mt-4">
                            Service <span class="text-brand">Inquiries</span>
                        </h1>
                        <p class="mt-3 text-slate2 text-sm sm:text-[15px]">
                            Employer messages about your listed services.
                        </p>
                    </div>

                    {{-- RIGHT: YOUR IMAGE + FLOATING ITEMS --}}
                    <div class="hidden lg:block relative h-[230px]">
                        {{-- Replace this path with your own image --}}
                        <img src="{{ asset('assets/img/op.webp') }}" alt="Service inquiries"
                            class="absolute right-24 bottom-[-40px] h-[calc(100%+40px)] w-auto max-w-full object-contain select-none pointer-events-none"
                            onerror="this.style.display='none'">

                        {{-- Chat bubble --}}
                        <div class="absolute top-2 left-6 z-20 w-12 h-10 rounded-xl bg-blue-100 shadow-md flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><circle cx="7" cy="12" r="1.6" /><circle cx="12" cy="12" r="1.6" /><circle cx="17" cy="12" r="1.6" /></svg>
                        </div>

                        {{-- Total inquiries card --}}
                        <div class="absolute top-0 right-0 z-20 bg-white rounded-2xl shadow-lg ring-1 ring-black/[0.04] px-5 py-4 flex items-center gap-4 min-w-[170px]">
                            <span class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </span>
                            <div class="leading-tight">
                                <p class="font-display font-extrabold text-xl text-ink">{{ $inquiries->total() }}</p>
                                <p class="text-[11px] text-slate2">Total {{ Str::plural('Inquiry', $inquiries->total()) === 'Inquiry' ? 'Inquiry' : 'Inquiries' }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Mobile total --}}
                    <div class="lg:hidden inline-flex items-center gap-3 bg-white rounded-2xl shadow-card px-4 py-3 w-fit">
                        <span class="font-display font-extrabold text-xl text-ink">{{ $inquiries->total() }}</span>
                        <span class="text-xs text-slate2">Total {{ Str::plural('Inquiry', $inquiries->total()) === 'Inquiry' ? 'Inquiry' : 'Inquiries' }}</span>
                    </div>
                </div>
            </section>

            {{-- ================= INQUIRY LIST ================= --}}
            <div class="mt-5 space-y-3.5">
                @forelse ($inquiries as $inquiry)
                    @php
                        $avatar = $avatarStyles[$loop->index % count($avatarStyles)];
                        $senderName = $inquiry->user->name ?? 'Unknown employer';
                        $senderEmail = $inquiry->user?->email;

                        $statusKey = strtolower(str_replace(' ', '_', $inquiry->status ?? 'new'));
                        $status = $statusStyles[$statusKey] ?? $statusStyles['new'];
                        $isClosed = $statusKey === 'closed';
                    @endphp

                    <article class="inquiry-card bg-white rounded-2xl shadow-card ring-1 ring-black/[0.04] px-5 py-4 hover:shadow-cardHover">
                        <div class="grid grid-cols-1 lg:grid-cols-[1.15fr_1.6fr_0.7fr_auto] gap-4 lg:gap-6 items-center">

                            {{-- Sender + service --}}
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-12 h-12 rounded-full {{ $avatar[0] }} {{ $avatar[1] }} font-display font-bold text-lg flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($senderName, 0, 1)) }}
                                </div>
                                <div class="min-w-0 leading-snug">
                                    <p class="font-display font-bold text-sm text-ink truncate">{{ $senderName }}</p>

                                    @if ($senderEmail)
                                        <p class="flex items-center gap-1.5 text-[11px] text-slate2 mt-0.5 truncate">
                                            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                            {{ $senderEmail }}
                                        </p>
                                    @endif

                                    <p class="flex items-center gap-1.5 text-[11px] text-slate2 mt-1.5">
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        Regarding service
                                    </p>
                                    <a href="{{ route('freelancer.services.edit', $inquiry->service) }}"
                                        class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-brand hover:underline mt-0.5 max-w-full">
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                        <span class="truncate">{{ $inquiry->service->title }}</span>
                                        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                    </a>
                                </div>
                            </div>

                            {{-- Message --}}
                            <div class="bg-[#F1F6FF] border border-blue-100/60 rounded-xl px-4 py-3.5 text-[12.5px] text-ink/75 leading-relaxed break-words">
                                {!! nl2br(e($inquiry->message)) !!}
                            </div>

                            {{-- Time + status --}}
                            <div class="flex lg:flex-col items-center lg:items-start gap-3 lg:gap-2.5">
                                <time datetime="{{ $inquiry->created_at->toIso8601String() }}"
                                    class="inline-flex items-center gap-1.5 text-[11px] text-slate2 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3" /></svg>
                                    {{ $inquiry->created_at->diffForHumans() }}
                                </time>
                                <span class="text-[10px] font-semibold px-3 py-1 rounded-full {{ $status[1] }}">{{ $status[0] }}</span>
                            </div>

                            {{-- Action --}}
                            <div>
                                @if ($senderEmail)
                                    <a href="mailto:{{ $senderEmail }}?subject={{ rawurlencode('Re: ' . $inquiry->service->title) }}"
                                        class="btn-primary inline-flex items-center justify-center gap-2 text-xs font-semibold px-6 py-3 rounded-lg w-full lg:w-auto whitespace-nowrap
                                        {{ $isClosed ? 'bg-white text-slate2 border border-line hover:bg-surface' : 'bg-brand hover:bg-brand/90 text-white shadow-md shadow-brand/20' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" /></svg>
                                        Reply by Email
                                    </a>
                                @else
                                    <span class="text-xs italic text-slate2/70 whitespace-nowrap">No email on file</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    {{-- Empty state --}}
                    <div class="bg-white rounded-2xl shadow-card ring-1 ring-black/[0.04] py-14 px-6 text-center">
                        <div class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-brand" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                            </svg>
                        </div>
                        <h3 class="font-display font-bold text-base text-ink">No inquiries yet</h3>
                        <p class="text-xs text-slate2 mt-1 max-w-sm mx-auto leading-relaxed">
                            When an employer reaches out about one of your services, you'll see their message here.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- ================= PAGINATION ================= --}}
            @if ($inquiries->hasPages())
                <nav class="mt-7 flex items-center justify-center gap-2" aria-label="Pagination">
                    @if ($inquiries->onFirstPage())
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-slate2/40 bg-white">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                        </span>
                    @else
                        <a href="{{ $inquiries->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-slate2 bg-white hover:border-brand hover:text-brand">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                        </a>
                    @endif

                    @foreach ($inquiries->getUrlRange(max(1, $inquiries->currentPage() - 2), min($inquiries->lastPage(), $inquiries->currentPage() + 2)) as $page => $url)
                        @if ($page == $inquiries->currentPage())
                            <span class="w-8 h-8 flex items-center justify-center rounded-lg bg-brand text-white text-xs font-semibold shadow-md shadow-brand/30">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-line text-ink/70 text-xs font-semibold hover:border-brand hover:text-brand">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($inquiries->hasMorePages())
                        <a href="{{ $inquiries->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-slate2 bg-white hover:border-brand hover:text-brand">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    @else
                        <span class="w-8 h-8 flex items-center justify-center rounded-lg border border-line text-slate2/40 bg-white">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                        </span>
                    @endif
                </nav>
            @endif
        </div>
    </div>
@endsection