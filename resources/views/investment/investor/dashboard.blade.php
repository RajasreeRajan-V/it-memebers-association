@extends('investment.layout')

@section('title', 'Investor Dashboard')

@section('content')
@php
    // Route helper: falls back to "#" if a route name doesn't exist yet
    $r = fn ($name, $params = []) => \Illuminate\Support\Facades\Route::has($name) ? route($name, $params) : '#';

    // Counts: pass a $stats array from the controller (saved, interests, requests, connections, meetings)
    $stats = $stats ?? [];

    // Optional collections from the controller (sections show an empty state if missing)
    $recommended      = collect($recommended ?? []);       // InvestmentOpportunity models (optionally with ->match)
    $upcomingMeetings = collect($upcomingMeetings ?? []);  // meeting request models
    $recentActivity   = collect($recentActivity ?? []);    // arrays: ['icon' => 'fa-heart', 'text' => '...', 'time' => Carbon]

    $statTiles = [
        ['Saved',        $stats['saved']       ?? 0, 'fa-bookmark',       $r('investor.saved'),       'violet'],
        ['Interests',    $stats['interests']   ?? 0, 'fa-heart',          $r('investor.interests'),   'rose'],
        ['Requests',     $stats['requests']    ?? 0, 'fa-file-lines',     $r('investor.requests'),    'amber'],
        ['Connections',  $stats['connections'] ?? 0, 'fa-handshake',      $r('investor.connections'), 'green'],
        ['Meetings',     $stats['meetings']    ?? 0, 'fa-calendar-check', $r('investor.meetings'),    'teal'],
    ];

    $actions = [
        ['Explore opportunities', 'Browse approved projects and startups seeking funding.', 'fa-compass',        $r('investor.explore.index'), 'blue'],
        ['Saved opportunities',   'Revisit the opportunities you bookmarked.',              'fa-bookmark',       $r('investor.saved'),         'violet'],
        ['My interests',          'Track interests you sent and the owner’s response.',     'fa-heart',          $r('investor.interests'),     'rose'],
        ['Document requests',     'Check pitch deck and document access requests.',         'fa-file-lines',     $r('investor.requests'),      'amber'],
        ['Connections',           'Founders and owners who approved an introduction.',      'fa-handshake',      $r('investor.connections'),   'green'],
        ['Meetings',              'See requested and confirmed meetings.',                  'fa-calendar-check', $r('investor.meetings'),      'teal'],
        ['Investment preferences','Update your preferences for better matches.',            'fa-sliders',        $r('investor.profile'),       'blue'],
    ];
@endphp

<style>
    .xd{
        --blue:#2563eb;--blue-d:#1d4ed8;--ink:#0f172a;--text:#334155;--muted:#64748b;
        --line:#e8edf5;--soft:#f5f8ff;--card:#fff;
        --shadow:0 1px 2px rgba(15,23,42,.04),0 4px 14px -6px rgba(15,23,42,.07);
        --shadow-h:0 2px 4px rgba(15,23,42,.04),0 20px 36px -18px rgba(37,99,235,.35);
        font-family:inherit;font-size:14px;color:var(--ink);line-height:1.55;
    }
    .xd *{box-sizing:border-box}
    .xd a{text-decoration:none}

    /* ---------- hero ---------- */
    .xd-hero{
        position:relative;overflow:hidden;border-radius:28px;padding:56px 64px;min-height:400px;
        display:flex;justify-content:space-between;align-items:center;gap:32px;
        background:
            radial-gradient(600px 320px at 100% 0%,rgba(96,165,250,.32),transparent 65%),
            radial-gradient(480px 260px at 0% 100%,rgba(99,102,241,.12),transparent 60%),
            linear-gradient(115deg,#f4f7ff 0%,#eaf1ff 60%,#dfeaff 100%);
        border:1px solid #dde7fb;
        box-shadow:0 24px 48px -32px rgba(37,99,235,.45);
    }
    .xd-hero::after{
        content:'';position:absolute;left:36px;bottom:26px;width:96px;height:96px;
        background-image:radial-gradient(rgba(37,99,235,.28) 1.5px,transparent 1.5px);
        background-size:14px 14px;pointer-events:none;
    }
    .xd-hero-l{max-width:600px;position:relative;z-index:2}
    .xd-tag{
        display:inline-flex;align-items:center;gap:8px;font-size:11px;letter-spacing:.09em;font-weight:600;
        color:var(--blue);background:rgba(255,255,255,.85);border:1px solid #cfdcfb;padding:6px 14px;
        border-radius:999px;text-transform:uppercase;backdrop-filter:blur(6px)
    }
    .xd-tag::before{content:'';width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 4px rgba(34,197,94,.18)}
    .xd-hero h1{font-size:44px;line-height:1.12;margin:20px 0 14px;font-weight:700;color:var(--ink);letter-spacing:-.025em}
    .xd-hero h1 span{background:linear-gradient(90deg,#2563eb,#6366f1);-webkit-background-clip:text;background-clip:text;color:transparent}
    .xd-hero p{margin:0 0 28px;color:var(--text);font-size:16px;line-height:1.7;max-width:520px}
    .xd-hero-btns{display:flex;gap:12px;flex-wrap:wrap}

    /* hero image: no border, no box, blends into the background */
    .xd-hero-art{position:relative;z-index:1;flex:1 1 0;max-width:520px;display:flex;justify-content:center;align-items:center}
    .xd-hero-art::before{
        content:'';position:absolute;width:78%;aspect-ratio:1;border-radius:50%;
        background:radial-gradient(circle,rgba(255,255,255,.75) 0%,rgba(191,212,255,.35) 55%,transparent 72%);
        filter:blur(6px);
    }
    .xd-hero-img{
        position:relative;display:block;width:auto;height:auto;max-width:100%;max-height:330px;object-fit:contain;
        border:0;outline:0;border-radius:0;background:transparent;box-shadow:none;
        mix-blend-mode:multiply;                         /* hides white image backgrounds */
        -webkit-mask-image:radial-gradient(ellipse at center,#000 62%,transparent 100%);
        mask-image:radial-gradient(ellipse at center,#000 62%,transparent 100%);
        filter:drop-shadow(0 22px 28px rgba(37,99,235,.22));
        animation:xd-float 6s ease-in-out infinite;
    }
    @keyframes xd-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
    @media (prefers-reduced-motion:reduce){.xd-hero-img{animation:none}}

    /* ---------- stats ---------- */
    .xd-stats{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin:22px 0 0}
    .xd-stat{
        background:var(--card);border:1px solid var(--line);border-radius:18px;padding:18px;
        display:flex;gap:14px;align-items:center;box-shadow:var(--shadow);color:inherit;min-height:88px;
        transition:transform .2s,box-shadow .2s,border-color .2s
    }
    .xd-stat:hover{transform:translateY(-3px);border-color:#c7d7f7;box-shadow:var(--shadow-h)}
    .xd-stat i{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:17px;flex:none}
    .xd-stat b{display:block;font-size:26px;line-height:1;font-weight:700;color:var(--ink);letter-spacing:-.02em}
    .xd-stat small{display:block;margin-top:6px;font-size:12px;color:var(--muted);font-weight:500}

    /* ---------- section title ---------- */
    .xd-title{display:flex;justify-content:space-between;align-items:center;margin:40px 0 16px}
    .xd-title h2{margin:0;font-size:19px;font-weight:700;letter-spacing:-.01em;display:flex;align-items:center;gap:10px;color:var(--ink)}
    .xd-title h2::before{content:'';width:4px;height:20px;border-radius:4px;background:linear-gradient(180deg,var(--blue),#93b4ff)}
    .xd-title span{font-size:13px;color:var(--muted)}
    .xd-title .more{font-size:13px;font-weight:600;color:var(--blue);display:inline-flex;align-items:center;gap:6px}
    .xd-title .more:hover{color:var(--blue-d)}

    /* ---------- quick actions ---------- */
    .xd-actions{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:stretch}
    .xd-act{
        position:relative;overflow:hidden;background:var(--card);border:1px solid var(--line);border-radius:18px;
        padding:22px;display:flex;flex-direction:column;box-shadow:var(--shadow);color:inherit;min-height:176px;
        transition:transform .2s,box-shadow .2s,border-color .2s
    }
    .xd-act::before{content:'';position:absolute;left:0;right:0;top:0;height:3px;background:linear-gradient(90deg,var(--blue),#93b4ff);opacity:0;transition:opacity .2s}
    .xd-act:hover{transform:translateY(-4px);border-color:#c7d7f7;box-shadow:var(--shadow-h)}
    .xd-act:hover::before{opacity:1}
    .xd-act .ic{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:18px;margin-bottom:14px;flex:none}
    .xd-act h3{margin:0 0 6px;font-size:15px;font-weight:600;color:var(--ink)}
    .xd-act p{margin:0;font-size:12.5px;line-height:1.6;color:var(--muted);flex:1}
    .xd-act .go{margin-top:14px;font-size:12.5px;font-weight:600;color:var(--blue);display:flex;align-items:center;gap:6px}
    .xd-act .go i{transition:transform .15s}
    .xd-act:hover .go i{transform:translateX(4px)}

    .c-blue{background:#e3edff;color:#2563eb}
    .c-violet{background:#efeaff;color:#7c3aed}
    .c-rose{background:#ffe6ee;color:#e11d48}
    .c-amber{background:#fef1cc;color:#d97706}
    .c-green{background:#dcf8e6;color:#16a34a}
    .c-teal{background:#d3f8f1;color:#0d9488}

    /* ---------- recommended ---------- */
    .xd-rec{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;align-items:stretch}
    .xd-rcard{
        background:var(--card);border:1px solid var(--line);border-radius:18px;padding:22px;display:flex;flex-direction:column;
        box-shadow:var(--shadow);color:inherit;min-height:190px;transition:transform .2s,box-shadow .2s,border-color .2s
    }
    .xd-rcard:hover{transform:translateY(-3px);border-color:#c7d7f7;box-shadow:var(--shadow-h)}
    .xd-rtop{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:12px}
    .xd-rtype{font-size:11.5px;color:var(--muted);font-weight:500}
    .xd-rcard h3{margin:0 0 4px;font-size:16px;font-weight:600;color:var(--ink);line-height:1.35}
    .xd-rcard .by{font-size:12.5px;color:var(--muted);margin-bottom:auto;padding-bottom:14px}
    .xd-rfoot{display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid var(--line);font-size:13px}
    .xd-rfoot b{font-weight:700;color:var(--blue-d);font-size:15px}
    .xd-stage{font-size:11px;font-weight:600;padding:4px 11px;border-radius:999px;background:#dcf8e6;color:#15803d}

    .xd-empty{background:var(--card);border:1px dashed #cfd9ee;border-radius:18px;padding:36px 20px;text-align:center;color:var(--muted);font-size:14px}
    .xd-empty i{width:54px;height:54px;border-radius:50%;background:var(--soft);color:var(--blue);display:grid;place-items:center;font-size:20px;margin:0 auto 12px}
    .xd-empty .btn{margin-top:14px}

    /* ---------- two-column panels ---------- */
    .xd-two{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;align-items:stretch}
    .xd-panel{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:24px;box-shadow:var(--shadow);display:flex;flex-direction:column;min-height:270px}
    .xd-panel h2{margin:0 0 18px;font-size:16px;font-weight:600;display:flex;align-items:center;gap:10px}
    .xd-panel h2 i{width:36px;height:36px;border-radius:11px;background:#e3edff;color:var(--blue);display:grid;place-items:center;font-size:14px;flex:none}
    .xd-panel h2 a{margin-left:auto;font-size:12.5px;font-weight:600;color:var(--blue)}
    .xd-panel.green h2 i,.xd-panel.green .xd-row .ic{background:#dcf8e6;color:#16a34a}
    .xd-row{display:flex;gap:12px;align-items:center;padding:13px 0;border-top:1px solid var(--line)}
    .xd-row:first-of-type{border-top:0;padding-top:0}
    .xd-row .ic{width:40px;height:40px;border-radius:12px;background:#e3edff;color:var(--blue);display:grid;place-items:center;flex:none;font-size:14px}
    .xd-row .tx{flex:1;min-width:0;font-size:13.5px;line-height:1.45;color:var(--ink);font-weight:500}
    .xd-row .tx small{display:block;color:var(--muted);font-size:12px;margin-top:2px;font-weight:400}
    .xd-panel .xd-empty{flex:1;display:flex;flex-direction:column;justify-content:center;border:0;background:transparent}

    /* ---------- how it works ---------- */
    .xd-steps{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;align-items:stretch}
    .xd-step{background:var(--card);border:1px solid var(--line);border-radius:18px;padding:26px 24px;box-shadow:var(--shadow);position:relative;min-height:160px;overflow:hidden}
    .xd-step::after{content:'';position:absolute;left:0;right:0;bottom:0;height:3px;background:var(--accent,#2563eb)}
    .xd-step .n{width:38px;height:38px;border-radius:12px;background:var(--accent,#2563eb);color:#fff;display:grid;place-items:center;font-size:15px;font-weight:700;margin-bottom:16px;box-shadow:0 10px 18px -10px var(--accent,#2563eb)}
    .xd-step h3{margin:0 0 6px;font-size:15.5px;font-weight:600}
    .xd-step p{margin:0;font-size:13px;line-height:1.65;color:var(--muted)}
    .xd-step.s1{--accent:#ef4444}
    .xd-step.s2{--accent:#2563eb}
    .xd-step.s3{--accent:#16a34a}

    .xd-note{margin:28px 0 8px;background:linear-gradient(135deg,#f5f8ff,#ecf2ff);border:1px solid #d9e5ff;border-radius:16px;padding:16px 22px;font-size:13px;color:var(--text);display:flex;gap:12px;align-items:center}
    .xd-note i{color:var(--blue);font-size:16px}

    /* ---------- responsive ---------- */
    @media(max-width:1200px){
        .xd-stats{grid-template-columns:repeat(3,1fr)}
        .xd-actions{grid-template-columns:repeat(3,1fr)}
        .xd-hero{padding:48px 40px}
    }
    @media(max-width:900px){
        .xd-rec,.xd-steps,.xd-two{grid-template-columns:1fr}
        .xd-actions{grid-template-columns:repeat(2,1fr)}
        .xd-hero-art{display:none}
        .xd-hero::after{display:none}
        .xd-hero{padding:34px 26px;min-height:0}
        .xd-hero h1{font-size:30px}
        .xd-hero p{font-size:14.5px}
    }
    @media(max-width:600px){
        .xd-stats{grid-template-columns:repeat(2,1fr)}
        .xd-actions{grid-template-columns:1fr}
    }
</style>

<div class="xd">

    {{-- 1. Hero --}}
    <section class="xd-hero">
        <div class="xd-hero-l">
            <span class="xd-tag">Investor Dashboard</span>
            <h1>Welcome back, <span>{{ auth()->user()->name }}</span></h1>
            <p>Browse approved projects in Explore, or track your saved items, interests, requests and meetings — all in one place.</p>
            <div class="xd-hero-btns">
                <a class="btn" href="{{ $r('investor.explore.index') }}"><i class="fa-solid fa-compass"></i> Explore opportunities</a>
                <a class="btn btn-ghost" href="{{ $r('investor.profile') }}"><i class="fa-solid fa-sliders"></i> My preferences</a>
            </div>
        </div>
        <div class="xd-hero-art">
            {{-- Replace this path with your own image (transparent PNG/WebP looks best) --}}
            <img class="xd-hero-img" src="{{ asset('assets/img/qw.webp') }}" alt="Investor dashboard" onerror="this.style.display='none'">
        </div>
    </section>

    {{-- 2. Stats --}}
    <div class="xd-stats">
        @foreach($statTiles as [$label, $count, $icon, $url, $tint])
            <a class="xd-stat" href="{{ $url }}">
                <i class="fa-solid {{ $icon }} c-{{ $tint }}"></i>
                <div><b>{{ $count }}</b><small>{{ $label }}</small></div>
            </a>
        @endforeach
    </div>

    {{-- 3. Quick actions --}}
    <div class="xd-title">
        <h2>Quick actions</h2>
        <span>Jump straight to what you need</span>
    </div>
    <div class="xd-actions">
        @foreach($actions as [$name, $desc, $icon, $url, $color])
            <a class="xd-act" href="{{ $url }}">
                <div class="ic c-{{ $color }}"><i class="fa-solid {{ $icon }}"></i></div>
                <h3>{{ $name }}</h3>
                <p>{{ $desc }}</p>
                <span class="go">Open <i class="fa-solid fa-arrow-right"></i></span>
            </a>
        @endforeach
    </div>

    {{-- 4. Recommended for you --}}
    <div class="xd-title">
        <h2>Recommended for you</h2>
        <a class="more" href="{{ $r('investor.explore.index') }}">View all <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @if($recommended->isEmpty())
        <div class="xd-empty">
            <i class="fa-solid fa-bullseye"></i>
            No recommendations yet. Set your preferences to get matched opportunities.
            <div><a class="btn" href="{{ $r('investor.profile') }}">Set preferences</a></div>
        </div>
    @else
        <div class="xd-rec">
            @foreach($recommended->take(3) as $o)
                @php $score = $o->match['score'] ?? null; @endphp
                <a class="xd-rcard" href="{{ $r('investor.explore.show', $o) }}">
                    <div class="xd-rtop">
                        <span class="xd-rtype">{{ $o->owner_type_label }} · {{ $o->industry }}</span>
                        @if($score !== null)<span class="badge b-match">{{ $score }}% match</span>@endif
                    </div>
                    <h3>{{ $o->title }}</h3>
                    <div class="by">{{ $o->owner_display }}</div>
                    <div class="xd-rfoot">
                        <b>{{ $o->formatted_amount }}</b>
                        <span class="xd-stage">{{ $o->stage_label }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    {{-- 5. Upcoming meetings + Recent activity --}}
    <div class="xd-title"><h2>Your activity</h2><span>Meetings and latest updates</span></div>
    <div class="xd-two">
        <div class="xd-panel">
            <h2><i class="fa-solid fa-calendar-check"></i> Upcoming meetings <a href="{{ $r('investor.meetings') }}">View all</a></h2>
            @forelse($upcomingMeetings->take(4) as $m)
                <div class="xd-row">
                    <div class="ic"><i class="fa-solid {{ $m->mode === 'online' ? 'fa-video' : 'fa-location-dot' }}"></i></div>
                    <div class="tx">
                        {{ $m->opportunity?->title ?? 'Meeting' }}
                        <small>{{ $m->proposed_at->format('d M Y, h:i A') }} · {{ $m->mode === 'online' ? 'Online' : 'In person' }}</small>
                    </div>
                    <span class="badge b-{{ $m->status }}">{{ ucfirst($m->status) }}</span>
                </div>
            @empty
                <div class="xd-empty">
                    <i class="fa-regular fa-calendar"></i>
                    No upcoming meetings.
                </div>
            @endforelse
        </div>

        <div class="xd-panel green">
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Recent activity</h2>
            @forelse($recentActivity->take(5) as $a)
                <div class="xd-row">
                    <div class="ic"><i class="fa-solid {{ $a['icon'] ?? 'fa-bell' }}"></i></div>
                    <div class="tx">
                        {{ $a['text'] ?? '' }}
                        @if(!empty($a['time']))<small>{{ $a['time']->diffForHumans() }}</small>@endif
                    </div>
                </div>
            @empty
                <div class="xd-empty">
                    <i class="fa-regular fa-bell"></i>
                    Nothing new yet. Your latest updates will appear here.
                </div>
            @endforelse
        </div>
    </div>

    {{-- 6. How it works --}}
    <div class="xd-title"><h2>How it works</h2><span>Three simple steps</span></div>
    <div class="xd-steps">
        <div class="xd-step s1">
            <div class="n">1</div>
            <h3>Set your preferences</h3>
            <p>Choose industries, stages and your investment range so we can rank opportunities for you.</p>
        </div>
        <div class="xd-step s2">
            <div class="n">2</div>
            <h3>Explore &amp; express interest</h3>
            <p>Browse approved projects, save the ones you like and request documents or more information.</p>
        </div>
        <div class="xd-step s3">
            <div class="n">3</div>
            <h3>Connect &amp; meet</h3>
            <p>Once an owner approves an introduction, request a meeting and take the conversation forward.</p>
        </div>
    </div>

    <div class="xd-note">
        <i class="fa-solid fa-circle-info"></i>
        <span>Match scores are suggestions based on your stated preferences. Every investment decision is yours.</span>
    </div>
</div>
@endsection