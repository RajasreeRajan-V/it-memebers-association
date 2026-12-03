@extends('layouts.app')

@section('content')
    {{-- ================= PAGE STYLES ================= --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap');

        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }

        .service-card { transition: transform .2s ease, box-shadow .2s ease; }
        .service-card:hover { transform: translateY(-3px); }

        .btn-primary { transition: transform .15s ease, box-shadow .15s ease, background-color .15s ease; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 18px -6px rgba(60, 118, 248, .45); }
        .btn-primary:active { transform: translateY(0); }

        .hero-glow::before {
            content: ''; position: absolute; right: -40px; top: -40px; width: 340px; height: 340px;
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
        // Icon + colour sets that cycle across service cards
        $tileStyles = [
            ['bg-blue-50', 'text-blue-600', 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4'],
            ['bg-purple-50', 'text-purple-600', 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z'],
            ['bg-emerald-50', 'text-emerald-600', 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z'],
            ['bg-indigo-50', 'text-indigo-600', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z'],
            ['bg-orange-50', 'text-orange-500', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['bg-sky-50', 'text-sky-600', 'M13 10V3L4 14h7v7l9-11h-7z'],
        ];
    @endphp

    <div class="bg-[#F7F9FD] min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">

            {{-- ================= HERO ================= --}}
            <section
                class="hero-glow relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#EEF3FF] via-[#F4F7FF] to-[#EAF1FF] ring-1 ring-black/[0.03]">
                <div class="relative z-10 grid lg:grid-cols-[1.1fr_0.9fr] gap-6 items-center px-6 sm:px-10 pt-8 sm:pt-10 pb-8">

                    {{-- LEFT --}}
                    <div>
                        <span
                            class="inline-flex items-center text-[10px] font-bold tracking-wider uppercase text-brand bg-brand/10 px-3 py-1.5 rounded-full">
                            Professional Services
                        </span>

                        <h1 class="font-display text-3xl sm:text-4xl lg:text-[40px] font-extrabold leading-[1.15] tracking-tight text-ink mt-4">
                            My Services<br>
                            <span class="text-brand">Turn Your Skills Into Value</span>
                        </h1>
                        <p class="mt-3 text-slate2 max-w-md text-sm leading-relaxed">
                            Offer your professional services, showcase your expertise, and connect with clients who need
                            your skills.
                        </p>

                        {{-- Search bar --}}
                        <form id="service-search-form" onsubmit="return false;"
                            class="mt-6 bg-white rounded-xl shadow-card ring-1 ring-black/[0.04] p-1.5 flex items-center gap-2 max-w-xl">
                            <label class="flex items-center gap-2 px-3 flex-1 min-w-0">
                                <svg class="w-4 h-4 text-slate2 shrink-0" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35M17 10a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                <input type="text" id="service-search" placeholder="Search services, skills or keywords..."
                                    class="w-full text-sm text-ink outline-none placeholder:text-slate2/70 py-2">
                            </label>
                            <button type="submit"
                                class="btn-primary bg-brand hover:bg-brand/90 text-white text-sm font-semibold px-7 py-2.5 rounded-lg whitespace-nowrap">
                                Search
                            </button>
                        </form>

                        {{-- Popular tags --}}
                        <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px]">
                            @foreach (['Web Development', 'Graphic Design', 'Content Writing', 'Mobile App', 'UI/UX Design'] as $tag)
                                <button type="button" data-tag="{{ $tag }}"
                                    class="service-tag px-3 py-1.5 rounded-full bg-white/80 hover:bg-white hover:text-brand border border-line text-slate2 font-medium transition-all">{{ $tag }}</button>
                            @endforeach
                        </div>

                        {{-- Feature mini items --}}
                        
                    </div>

                    {{-- RIGHT: YOUR IMAGE + FLOATING CARDS --}}
                    <div class="hidden lg:block relative h-[260px]">
                        {{-- Replace this path with your own image --}}
                        <img src="{{ asset('assets/img/ui.webp') }}" alt="My services"
                            class="absolute right-0 bottom-0 h-full w-auto max-w-full object-contain select-none pointer-events-none"
                            onerror="this.style.display='none'">

                        <div class="absolute top-6 left-4 z-20 bg-white rounded-xl shadow-lg ring-1 ring-black/[0.04] px-3 py-2.5 flex items-center gap-2.5 w-[170px]">
                            <span class="w-8 h-8 rounded-lg bg-brand flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-[11px] font-bold text-ink">Create Service</p>
                                <p class="text-[9px] text-slate2">Share what you do</p>
                            </div>
                        </div>

                        <div class="absolute top-2 right-0 z-20 bg-white rounded-xl shadow-lg ring-1 ring-black/[0.04] px-3 py-2.5 flex items-center gap-2.5 w-[150px]">
                            <span class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-[11px] font-bold text-ink">Get Clients</p>
                                <p class="text-[9px] text-slate2">More visibility</p>
                            </div>
                        </div>

                        <div class="absolute bottom-4 right-0 z-20 bg-white rounded-xl shadow-lg ring-1 ring-black/[0.04] px-3 py-2.5 flex items-center gap-2.5 w-[165px]">
                            <span class="w-8 h-8 rounded-lg bg-brand/10 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-[11px] font-bold text-ink">Earn &amp; Grow</p>
                                <p class="text-[9px] text-slate2">Build your success</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ================= SUCCESS MESSAGE ================= --}}
            @if (session('status'))
                <div class="mt-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center shadow-sm text-sm">
                    <svg class="h-5 w-5 mr-2 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- ================= SECTION HEADER ================= --}}
            <div class="mt-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <h2 class="font-display font-bold text-lg sm:text-xl text-ink">Available Services</h2>
                    <p class="text-xs text-slate2 mt-0.5">Discover a range of professional services from skilled freelancers.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('freelancer.services.create') }}"
                        class="btn-primary inline-flex items-center gap-1.5 bg-brand hover:bg-brand/90 text-white text-xs font-semibold px-4 py-2.5 rounded-lg whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Add New Service
                    </a>
                </div>
            </div>

            {{-- ================= SERVICES GRID ================= --}}
            <div id="services-grid" class="mt-5 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 lg:gap-5">
                @forelse ($services as $s)
                    @php
                        $tile = $tileStyles[$loop->index % count($tileStyles)];

                        $tags = [];
                        if (!empty($s->skills ?? null)) {
                            $tags = is_array($s->skills) ? $s->skills : array_map('trim', explode(',', $s->skills));
                        } elseif (!empty($s->tags ?? null)) {
                            $tags = is_array($s->tags) ? $s->tags : array_map('trim', explode(',', $s->tags));
                        } elseif (!empty($s->category)) {
                            $tags = [$s->category];
                        }
                        $tags = array_values(array_filter($tags));

                        $rating = $s->average_rating ?? ($s->rating ?? null);
                        $reviews = (int) ($s->reviews_count ?? 0);

                        $statusClass = match ($s->status) {
                            'approved' => 'bg-green-500 text-white',
                            'rejected' => 'bg-red-100 text-red-700',
                            default => 'bg-amber-100 text-amber-700',
                        };
                        $statusLabel = $s->status === 'approved' ? 'Active' : ucfirst($s->status);
                    @endphp

                    <div class="service-card group relative bg-white rounded-2xl shadow-card ring-1 ring-black/[0.05] flex flex-col overflow-hidden hover:shadow-cardHover transition-all duration-200"
                        data-search="{{ strtolower($s->title . ' ' . $s->category . ' ' . implode(' ', $tags)) }}">

                        {{-- Service Image / Header --}}
                        @if (!empty($s->portfolio_image))
                            <div class="relative w-full h-44 overflow-hidden bg-surface shrink-0">
                                <img src="{{ tln_media_url($s->portfolio_image) }}" alt="{{ $s->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    loading="lazy" decoding="async"
                                    onerror="this.parentElement.style.display='none'">
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 text-[10px] font-semibold px-2.5 py-1 rounded-full shadow-sm backdrop-blur-md {{ $statusClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80"></span>
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        @else
                            {{-- Fallback Header when no image is uploaded --}}
                            <div class="relative w-full h-24 overflow-hidden {{ $tile[0] }} flex items-center justify-between px-5 shrink-0">
                                <div class="w-10 h-10 rounded-xl bg-white/80 shadow-sm flex items-center justify-center {{ $tile[1] }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $tile[2] }}" />
                                    </svg>
                                </div>
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold px-2.5 py-1 rounded-full {{ $statusClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80"></span>
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        @endif

                        {{-- Body --}}
                        <div class="flex flex-col flex-1 min-h-0 px-5 pt-4 pb-5">
                            <h3 class="font-display font-bold text-base text-ink leading-snug line-clamp-1 shrink-0">{{ $s->title }}</h3>

                            <p class="text-xs text-slate2 mt-1.5 leading-relaxed line-clamp-2 min-h-[2.5rem] shrink-0">
                                {{ \Illuminate\Support\Str::limit($s->description ?? '', 110) }}
                            </p>

                            <div class="flex flex-wrap gap-1.5 mt-3 min-h-[1.75rem] max-h-[1.75rem] overflow-hidden shrink-0">
                                @foreach (array_slice($tags, 0, 3) as $tag)
                                    <span class="text-[10px] font-medium text-brand bg-brand/10 px-2.5 py-1 rounded-full">{{ $tag }}</span>
                                @endforeach
                            </div>

                            @if ($s->status === 'rejected' && $s->rejection_reason)
                                <div class="mt-3 p-2.5 bg-red-50 rounded-xl border border-red-100">
                                    <p class="text-[11px] text-red-700 line-clamp-2"><strong>Reason:</strong> {{ $s->rejection_reason }}</p>
                                </div>
                            @endif

                            {{-- Footer pinned to bottom --}}
                            <div class="mt-auto pt-4">
                                <div class="flex items-end justify-between gap-3 pb-3 border-b border-dashed border-line">
                                    <div>
                                        <p class="text-[10px] text-slate2 uppercase tracking-wider font-semibold">Starting at</p>
                                        <p class="font-display font-extrabold text-xl text-ink leading-tight">₹{{ number_format($s->price, 0) }}</p>
                                    </div>
                                    <div class="text-right space-y-1">
                                        <p class="flex items-center justify-end gap-1 text-[11px] text-slate2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 3" /></svg>
                                            {{ $s->delivery_days }} days
                                        </p>
                                        <p class="flex items-center justify-end gap-1 text-[11px] text-slate2">
                                            <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                            @if ($rating)
                                                {{ number_format($rating, 1) }} ({{ $reviews }})
                                            @else
                                                No reviews yet
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 mt-3">
                                    <a href="{{ route('freelancer.services.edit', $s) }}"
                                        class="btn-primary flex-1 text-center bg-brand hover:bg-brand/90 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-brand/20">
                                        Edit Service
                                    </a>

                                    <div class="relative">
                                        <button type="button" onclick="toggleServiceMenu({{ $s->id }})"
                                            class="w-9 h-9 flex items-center justify-center rounded-xl border border-line text-slate2 hover:bg-surface transition-colors"
                                            aria-label="More options">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <circle cx="5" cy="12" r="1.6" /><circle cx="12" cy="12" r="1.6" /><circle cx="19" cy="12" r="1.6" />
                                            </svg>
                                        </button>
                                        <div id="service-menu-{{ $s->id }}"
                                            class="service-menu hidden absolute right-0 bottom-11 z-30 w-36 bg-white rounded-xl shadow-lg ring-1 ring-black/[0.06] py-1">
                                            <form method="POST" action="{{ route('freelancer.services.destroy', $s) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this service?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full text-left text-xs font-medium text-red-600 px-3 py-2 hover:bg-red-50 flex items-center gap-2">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl shadow-card p-12 text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-blue-50 mb-4">
                            <svg class="h-7 w-7 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        </div>
                        <h3 class="font-display font-bold text-base text-ink mb-1">No services found</h3>
                        <p class="text-xs text-slate2 mb-5">You haven't posted any services yet. Start showcasing your skills to clients.</p>
                        <a href="{{ route('freelancer.services.create') }}"
                            class="btn-primary inline-flex items-center bg-brand hover:bg-brand/90 text-white text-xs font-semibold px-5 py-2.5 rounded-lg">
                            Create your first service
                        </a>
                    </div>
                @endforelse
            </div>

            {{-- ================= PAGINATION ================= --}}
            @if ($services->hasPages())
                @php
                    $current = $services->currentPage();
                    $last = $services->lastPage();
                    $pages = collect(range(1, $last))
                        ->filter(fn ($p) => $p === 1 || $p === $last || abs($p - $current) <= 1)
                        ->values();
                    $prevPage = null;
                    $box = 'w-8 h-8 inline-flex items-center justify-center rounded-md text-xs font-semibold transition-colors';
                @endphp
                <nav class="mt-8 flex items-center justify-center gap-1.5" aria-label="Pagination">
                    {{-- Previous --}}
                    @if ($services->onFirstPage())
                        <span class="{{ $box }} bg-white border border-line text-slate2/40 cursor-not-allowed">&lsaquo;</span>
                    @else
                        <a href="{{ $services->previousPageUrl() }}" rel="prev"
                            class="{{ $box }} bg-white border border-line text-slate2 hover:bg-brand hover:text-white hover:border-brand">&lsaquo;</a>
                    @endif

                    {{-- Page numbers --}}
                    @foreach ($pages as $p)
                        @if ($prevPage && $p - $prevPage > 1)
                            <span class="{{ $box }} text-slate2">&hellip;</span>
                        @endif

                        @if ($p === $current)
                            <span aria-current="page" class="{{ $box }} bg-brand text-white shadow-md shadow-brand/25">{{ $p }}</span>
                        @else
                            <a href="{{ $services->url($p) }}"
                                class="{{ $box }} bg-white border border-line text-slate2 hover:bg-brand hover:text-white hover:border-brand">{{ $p }}</a>
                        @endif
                        @php $prevPage = $p; @endphp
                    @endforeach

                    {{-- Next --}}
                    @if ($services->hasMorePages())
                        <a href="{{ $services->nextPageUrl() }}" rel="next"
                            class="{{ $box }} bg-white border border-line text-slate2 hover:bg-brand hover:text-white hover:border-brand">&rsaquo;</a>
                    @else
                        <span class="{{ $box }} bg-white border border-line text-slate2/40 cursor-not-allowed">&rsaquo;</span>
                    @endif
                </nav>
            @endif

            {{-- No search match message --}}
            <div id="no-match" class="hidden mt-5 bg-white rounded-2xl shadow-card p-10 text-center text-xs text-slate2">
                No services match your search.
            </div>

            {{-- ================= WHY CHOOSE BANNER ================= --}}
            <section class="mt-8 rounded-2xl bg-gradient-to-r from-[#EAF1FF] to-[#F3F7FF] ring-1 ring-black/[0.03] p-5 sm:p-6 grid lg:grid-cols-[1.1fr_2fr] gap-6 items-center">
                <div class="flex items-center gap-4">
                    <span class="w-14 h-14 rounded-2xl bg-white shadow-sm ring-1 ring-black/[0.04] flex items-center justify-center shrink-0">
                        <svg class="w-7 h-7 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" /><circle cx="12" cy="12" r="5" /><circle cx="12" cy="12" r="1.5" fill="currentColor" />
                        </svg>
                    </span>
                    <div>
                        <p class="text-[9px] font-bold tracking-wider uppercase text-brand">Why choose our services?</p>
                        <h3 class="font-display font-extrabold text-lg text-ink leading-tight mt-0.5">Your Skills. Real Opportunities.</h3>
                        <p class="text-[11px] text-slate2 mt-1">Get noticed, build your brand and connect with clients looking for your expertise.</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 lg:border-l lg:border-white/70 lg:pl-6">
                    @foreach ([
                        ['Secure Payments', 'Safe and trusted transactions', 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                        ['Verified Clients', 'Work with genuine clients', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['Flexible Work', 'Set your own rates and schedule', 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
                        ['Career Growth', 'Build your profile and earnings', 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                    ] as [$t, $d, $path])
                        <div class="flex flex-col items-center text-center sm:items-start sm:text-left gap-1.5">
                            <span class="w-8 h-8 rounded-lg bg-white shadow-sm flex items-center justify-center">
                                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                                </svg>
                            </span>
                            <p class="text-[11px] font-bold text-ink">{{ $t }}</p>
                            <p class="text-[10px] text-slate2 leading-snug">{{ $d }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <script>
        (function() {
            // Three-dot menu
            window.toggleServiceMenu = function(id) {
                document.querySelectorAll('.service-menu').forEach(function(m) {
                    if (m.id !== 'service-menu-' + id) m.classList.add('hidden');
                });
                document.getElementById('service-menu-' + id).classList.toggle('hidden');
            };
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.service-menu') && !e.target.closest('[onclick^="toggleServiceMenu"]')) {
                    document.querySelectorAll('.service-menu').forEach(function(m) { m.classList.add('hidden'); });
                }
            });

            // Live search filter
            var input = document.getElementById('service-search');
            var cards = document.querySelectorAll('#services-grid [data-search]');
            var noMatch = document.getElementById('no-match');

            function applyFilter() {
                var q = input.value.trim().toLowerCase();
                var visible = 0;
                cards.forEach(function(card) {
                    var show = !q || card.dataset.search.indexOf(q) !== -1;
                    card.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                noMatch.classList.toggle('hidden', visible > 0 || cards.length === 0);
            }
            function scrollToGrid() {
                document.getElementById('services-grid').scrollIntoView({behavior: 'smooth', block: 'start'});
            }

            input.addEventListener('input', applyFilter);

            // Search button / Enter -> filter and scroll to results
            document.getElementById('service-search-form').addEventListener('submit', function(e) {
                e.preventDefault();
                applyFilter();
                scrollToGrid();
            });

            // Popular tags
            document.querySelectorAll('.service-tag').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    input.value = btn.dataset.tag;
                    applyFilter();
                    scrollToGrid();
                });
            });
        })();
    </script>
@endsection