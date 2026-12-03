@extends('investment.layout')
@section('title', 'Explore Investment Opportunities')

@section('content')
@php
    $types = [
        ''           => ['All opportunities', 'fa-table-cells-large'],
        'student'    => ['Student projects',  'fa-graduation-cap'],
        'employee'   => ['Employee projects', 'fa-user'],
        'employer'   => ['Startups',          'fa-building'],
        'freelancer' => ['Freelancer projects','fa-laptop'],
    ];

    $current = request('type', '');
@endphp

<style>
    .xp{
        --blue:#2563eb;--blue-d:#1d4ed8;--ink:#0f172a;--text:#334155;--muted:#64748b;
        --line:#e8edf5;--soft:#f5f8ff;--card:#fff;
        --shadow:0 1px 2px rgba(15,23,42,.04),0 4px 14px -6px rgba(15,23,42,.07);
        --shadow-h:0 2px 4px rgba(15,23,42,.04),0 20px 36px -18px rgba(15,23,42,.25);
        font-family:inherit;font-size:14px;color:var(--ink);line-height:1.55;
    }
    .xp, .xp input, .xp select, .xp button, .xp textarea{font-family:inherit}
    .xp *{box-sizing:border-box}
    .xp a{text-decoration:none}

    /* ---------- hero ---------- */
    .xp-hero{
        position:relative;overflow:hidden;border-radius:28px;padding:48px 56px;min-height:320px;
        display:flex;justify-content:space-between;align-items:center;gap:28px;
        background:
            radial-gradient(560px 300px at 100% 0%,rgba(96,165,250,.30),transparent 65%),
            radial-gradient(440px 240px at 0% 100%,rgba(99,102,241,.10),transparent 60%),
            linear-gradient(115deg,#f4f7ff 0%,#eaf1ff 60%,#dfeaff 100%);
        border:1px solid #dde7fb;box-shadow:0 24px 48px -32px rgba(37,99,235,.45);
    }
    .xp-hero-l{max-width:580px;position:relative;z-index:2}
    .xp-tag{
        display:inline-flex;align-items:center;gap:8px;font-size:11px;letter-spacing:.09em;font-weight:600;
        color:var(--blue);background:rgba(255,255,255,.85);border:1px solid #cfdcfb;padding:6px 14px;
        border-radius:999px;text-transform:uppercase;backdrop-filter:blur(6px)
    }
    .xp-tag::before{content:'';width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 4px rgba(34,197,94,.18)}
    .xp-hero h1{font-size:40px;line-height:1.12;margin:18px 0 14px;font-weight:700;color:var(--ink);letter-spacing:-.025em}
    .xp-hero h1 .xp-heading-blue{color:var(--blue)}
    .xp-hero p{margin:0 0 24px;color:var(--text);font-size:15px;line-height:1.7;max-width:490px}

    .xp-feats{display:flex;gap:12px;flex-wrap:wrap}
    .xp-feat{
        display:flex;gap:10px;align-items:center;background:rgba(255,255,255,.8);backdrop-filter:blur(6px);
        border:1px solid rgba(15,23,42,.06);border-radius:14px;padding:9px 16px 9px 10px
    }
    .xp-feat i{width:34px;height:34px;border-radius:10px;background:#e3edff;color:var(--blue);display:grid;place-items:center;font-size:14px;flex:none}
    .xp-feat b{display:block;font-size:12.5px;font-weight:600;color:var(--ink)}
    .xp-feat span{font-size:11px;color:var(--muted)}

    /* hero image: no border, no box, blends into background */
    .xp-hero-art{position:relative;z-index:1;flex:1 1 0;max-width:460px;display:flex;justify-content:center;align-items:center}
    .xp-hero-art::before{
        content:'';position:absolute;width:80%;aspect-ratio:1;border-radius:50%;
        background:radial-gradient(circle,rgba(255,255,255,.75) 0%,rgba(191,212,255,.35) 55%,transparent 72%);
        filter:blur(6px)
    }
    .xp-hero-img{
        position:relative;display:block;width:auto;height:auto;max-width:100%;max-height:300px;object-fit:contain;
        border:0;outline:0;border-radius:0;background:transparent;box-shadow:none;
        mix-blend-mode:multiply;
        -webkit-mask-image:radial-gradient(ellipse at center,#000 62%,transparent 100%);
        mask-image:radial-gradient(ellipse at center,#000 62%,transparent 100%);
        filter:drop-shadow(0 22px 28px rgba(37,99,235,.22));
        animation:xp-float 6s ease-in-out infinite;
    }
    @keyframes xp-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}
    @media (prefers-reduced-motion:reduce){.xp-hero-img{animation:none}}

    /* ---------- alert ---------- */
    .xp-alert{
        margin:20px 0 0;display:flex;gap:12px;align-items:center;justify-content:center;text-align:center;background:#f5f8ff;border:1px solid #d9e5ff;
        color:var(--text);border-radius:14px;padding:13px 18px;font-size:13px
    }
    .xp-alert > i{color:var(--blue);font-size:16px}
    .xp-alert a{color:var(--blue);font-weight:600;margin-left:6px}

    /* ---------- pills ---------- */
    .xp-pills{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:22px}
    .xp-pill{
        display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:999px;background:var(--card);
        border:1px solid var(--line);color:var(--ink);font-size:13px;font-weight:500;box-shadow:var(--shadow);
        transition:transform .15s,border-color .15s,box-shadow .15s,color .15s
    }
    .xp-pill:hover{transform:translateY(-1px);border-color:#c7d7f7;color:var(--blue)}
    .xp-pill i{color:var(--muted)}
    .xp-pill:hover i{color:var(--blue)}
    .xp-pill.active{background:var(--blue);border-color:var(--blue);color:#fff;box-shadow:0 10px 22px -10px rgba(37,99,235,.7)}
    .xp-pill.active i{color:#fff}

    /* ---------- layout ---------- */
    .xp-wrap{display:grid;grid-template-columns:260px 1fr;gap:22px;align-items:start}
    .xp-side{background:var(--card);border:1px solid var(--line);border-radius:20px;padding:22px;position:sticky;top:16px;box-shadow:var(--shadow)}
    .xp-side h3{margin:0 0 18px;font-size:16px;font-weight:600;display:flex;align-items:center;gap:10px}
    .xp-side h3::before{content:'';width:4px;height:16px;border-radius:4px;background:linear-gradient(180deg,var(--blue),#93b4ff)}
    .xp-field{margin-bottom:14px}
    .xp-field label{display:block;font-size:12px;font-weight:600;margin-bottom:6px;color:var(--ink)}
    .xp-input,.xp-select{
        width:100%;height:40px;border:1px solid var(--line);border-radius:11px;padding:0 12px;font-size:13px;
        color:var(--ink);background:#f9fbff;transition:border-color .15s,box-shadow .15s,background-color .15s
    }
    .xp-input:focus,.xp-select:focus{outline:none;border-color:var(--blue);background:#fff;box-shadow:0 0 0 3px rgba(37,99,235,.15)}
    .xp-search{position:relative}
    .xp-search i{position:absolute;left:13px;top:14px;font-size:12px;color:var(--muted)}
    .xp-search .xp-input{padding-left:34px}
    .xp-apply{
        width:100%;height:42px;border:0;border-radius:11px;background:var(--blue);color:#fff;font-weight:600;font-size:13px;
        cursor:pointer;box-shadow:0 10px 20px -10px rgba(37,99,235,.7);transition:transform .15s,background-color .15s
    }
    .xp-apply:hover{background:var(--blue-d);transform:translateY(-1px)}
    .xp-clear{display:inline-flex;gap:6px;align-items:center;margin-top:12px;font-size:12px;color:var(--blue);font-weight:500}
    .xp-clear:hover{text-decoration:underline}
    .xp-better{margin-top:20px;background:#f5f8ff;border:1px solid #d9e5ff;border-radius:16px;padding:16px}
    .xp-better .ic{width:36px;height:36px;border-radius:50%;background:#fff;color:var(--blue);display:grid;place-items:center;margin-bottom:10px;box-shadow:var(--shadow)}
    .xp-better b{font-size:13px;font-weight:600;display:block;margin-bottom:4px}
    .xp-better p{font-size:12px;color:var(--muted);margin:0 0 12px;line-height:1.55}
    .xp-better a{display:block;text-align:center;background:var(--blue);color:#fff;font-weight:600;font-size:12.5px;padding:10px;border-radius:11px;transition:background-color .15s}
    .xp-better a:hover{background:var(--blue-d)}

    /* ---------- cards: plain & professional ---------- */
    .xp-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .xp-card{
        background:var(--card);border:1px solid var(--line);border-radius:16px;overflow:hidden;box-shadow:var(--shadow);
        display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s,border-color .2s
    }
    .xp-card:hover{transform:translateY(-3px);border-color:#d3dcec;box-shadow:var(--shadow-h)}

    .xp-top{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:14px}
    .xp-type{
        background:#f1f5f9;color:var(--text);font-size:11px;font-weight:600;
        padding:4px 11px;border-radius:999px;border:1px solid var(--line)
    }
    .xp-match{
        background:#eaf1ff;color:var(--blue);font-size:11px;font-weight:600;
        padding:4px 11px;border-radius:999px;border:1px solid #d3e1ff
    }

    .xp-body{padding:18px;display:flex;flex-direction:column;flex:1}
    .xp-body h4{margin:0 0 4px;font-size:15px;line-height:1.35;font-weight:600;color:var(--ink)}
    .xp-by{font-size:12px;color:var(--muted);margin-bottom:10px}
    .xp-sum{font-size:12.5px;color:var(--text);line-height:1.6;margin:0 0 16px}
    .xp-meta{display:flex;justify-content:space-between;align-items:center;gap:8px;padding-top:14px;border-top:1px solid var(--line);margin-bottom:16px;margin-top:auto}
    .xp-m{display:flex;gap:10px;align-items:center;font-size:14px;font-weight:700;color:var(--ink)}
    .xp-m i{width:32px;height:32px;border-radius:10px;background:var(--soft);color:var(--blue);display:grid;place-items:center;font-size:12px;flex:none}
    .xp-m small{display:block;font-size:10.5px;color:var(--muted);font-weight:500}
    .xp-stage{font-size:11px;font-weight:600;padding:4px 11px;border-radius:999px;background:#f1f5f9;color:var(--text);border:1px solid var(--line)}

    .xp-act{display:flex;gap:8px}
    .xp-act .view{
        flex:1;text-align:center;background:var(--blue);color:#fff;font-size:12.5px;font-weight:600;padding:10px;
        border-radius:11px;box-shadow:0 8px 16px -10px rgba(37,99,235,.7);transition:background-color .15s,transform .15s
    }
    .xp-act .view:hover{background:var(--blue-d);transform:translateY(-1px)}
    .xp-act form{margin:0}
    .xp-save{
        width:42px;height:100%;min-height:38px;border:1px solid var(--line);background:#fff;border-radius:11px;
        color:var(--muted);cursor:pointer;transition:background-color .15s,border-color .15s,color .15s
    }
    .xp-save:hover{background:var(--soft);border-color:#c7d7f7;color:var(--blue)}
    .xp-save.on{background:var(--blue);border-color:var(--blue);color:#fff;box-shadow:0 8px 16px -10px rgba(37,99,235,.7)}
    .xp-save.on:hover{background:var(--blue-d);border-color:var(--blue-d);color:#fff}

    .xp-empty{background:var(--card);border:1px dashed #cfd9ee;border-radius:18px;padding:52px 24px;text-align:center;color:var(--muted)}
    /* ---------- pagination: small square boxes ---------- */
    .xp-pager{margin-top:28px;display:flex;justify-content:center}
    .xp-pager nav{display:flex;flex-direction:column;align-items:center;gap:12px}
    .xp-pager nav > div:first-child{display:none}
    .xp-pager nav > div{display:flex;flex-direction:column;align-items:center;gap:12px}
    .xp-pager nav p{margin:0;font-size:12px;color:var(--muted)}
    .xp-pager nav p span{font-weight:600;color:var(--ink)}
    .xp-pager nav span.relative,.xp-pager ul.pagination{
        display:inline-flex;flex-wrap:wrap;justify-content:center;gap:6px;box-shadow:none !important;
        border-radius:0 !important;list-style:none;padding:0;margin:0
    }
    .xp-pager nav a,
    .xp-pager .page-link,
    .xp-pager nav span[aria-current] > span,
    .xp-pager nav span[aria-disabled] > span{
        display:inline-flex !important;align-items:center;justify-content:center;
        width:36px;min-width:36px;height:36px;padding:0 !important;margin:0 !important;
        border:1px solid var(--line) !important;border-radius:8px !important;background:#fff !important;
        color:var(--text) !important;font-size:13px;font-weight:600;line-height:1;box-shadow:var(--shadow);
        transition:background-color .15s,border-color .15s,color .15s,transform .15s
    }
    .xp-pager nav a:hover,.xp-pager .page-link:hover{
        border-color:var(--blue) !important;color:var(--blue) !important;background:var(--soft) !important;transform:translateY(-1px)
    }
    .xp-pager nav span[aria-current] > span,
    .xp-pager .active .page-link{
        background:var(--blue) !important;border-color:var(--blue) !important;color:#fff !important;
        box-shadow:0 8px 16px -10px rgba(37,99,235,.7)
    }
    .xp-pager nav span[aria-disabled] > span,
    .xp-pager .disabled .page-link{opacity:.45;cursor:not-allowed;box-shadow:none}
    .xp-pager svg{width:14px;height:14px}
    .xp-pager .pagination li{display:inline-flex}

    @media(max-width:1100px){.xp-grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:860px){
        .xp-wrap{grid-template-columns:1fr}
        .xp-side{position:static}
        .xp-hero-art{display:none}
        .xp-hero{padding:30px 26px;min-height:0}
        .xp-hero h1{font-size:30px}
    }
    @media(max-width:560px){.xp-grid{grid-template-columns:1fr}.xp-hero{padding:24px}}
</style>

<div class="xp">

    {{-- Hero --}}
    <section class="xp-hero">
        <div class="xp-hero-l">
            <span class="xp-tag">Investment Opportunities</span>

            <h1>
                Explore Investment<br>
                <span class="xp-heading-blue">Opportunities</span>
            </h1>

            <p>
                Discover projects and startups seeking funding across Tech Leaders Network.
                Find the right opportunities that match your interests and investment goals.
            </p>

            <div class="xp-feats">
                <div class="xp-feat">
                    <i class="fa-solid fa-shield-halved"></i>
                    <div><b>Verified Projects</b><span>Real &amp; transparent</span></div>
                </div>
                <div class="xp-feat">
                    <i class="fa-solid fa-layer-group"></i>
                    <div><b>Wide Categories</b><span>From students to startups</span></div>
                </div>
                <div class="xp-feat">
                    <i class="fa-solid fa-lock"></i>
                    <div><b>Secure Platform</b><span>Safe &amp; trusted</span></div>
                </div>
            </div>
        </div>

        <div class="xp-hero-art">
            {{-- Replace this path with your own image (transparent PNG/WebP looks best) --}}
            <img class="xp-hero-img" src="{{ asset('assets/img/plan.webp') }}" alt="Investment opportunities" onerror="this.style.display='none'">
        </div>
    </section>

    @unless($profile)
        <div class="xp-alert">
            <i class="fa-solid fa-circle-info"></i>
            <span>
                Set your investment preferences to see opportunities ranked by how well they match you.
                <a href="{{ route('investor.profile') }}">Set preferences <i class="fa-solid fa-arrow-right"></i></a>
            </span>
        </div>
    @endunless

    {{-- Type pills --}}
    <div class="xp-pills" style="margin-top:{{ $profile ? '22px' : '18px' }}">
        @foreach($types as $k => [$label, $icon])
            <a
                class="xp-pill {{ $current === (string) $k ? 'active' : '' }}"
                href="{{ route('investor.explore.index', array_filter(array_merge(request()->except('page', 'type'), ['type' => $k]))) }}"
            >
                <i class="fa-solid {{ $icon }}"></i> {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="xp-wrap">

        {{-- Sidebar filters --}}
        <aside class="xp-side">
            <h3>Filters</h3>

            <form method="GET">
                @if(request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif

                <div class="xp-field xp-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input class="xp-input" type="text" name="q" value="{{ request('q') }}" placeholder="Search projects, startups...">
                </div>

                <div class="xp-field">
                    <label>Industry</label>
                    <select class="xp-select" name="industry">
                        <option value="">All industries</option>
                        @foreach(config('investment.industries') as $i)
                            <option value="{{ $i }}" @selected(request('industry') === $i)>{{ $i }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="xp-field">
                    <label>Stage</label>
                    <select class="xp-select" name="stage">
                        <option value="">All stages</option>
                        @foreach(\App\Models\InvestmentOpportunity::STAGES as $k => $l)
                            <option value="{{ $k }}" @selected(request('stage') === $k)>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="xp-field">
                    <label>Funding Amount</label>
                    <select class="xp-select" name="amount_range">
                        <option value="">Any amount</option>
                        <option value="0-500000" @selected(request('amount_range') === '0-500000')>Up to ₹5 L</option>
                        <option value="500000-2500000" @selected(request('amount_range') === '500000-2500000')>₹5 L – ₹25 L</option>
                        <option value="2500000-10000000" @selected(request('amount_range') === '2500000-10000000')>₹25 L – ₹1 Cr</option>
                        <option value="10000000-" @selected(request('amount_range') === '10000000-')>Above ₹1 Cr</option>
                    </select>
                </div>

                <div class="xp-field">
                    <label>Sort by</label>
                    <select class="xp-select" name="sort">
                        @if($profile)
                            <option value="match" @selected($sort === 'match')>Best match</option>
                        @endif
                        <option value="latest" @selected($sort === 'latest')>Newest</option>
                        <option value="amount_low" @selected($sort === 'amount_low')>Funding: low to high</option>
                        <option value="amount_high" @selected($sort === 'amount_high')>Funding: high to low</option>
                    </select>
                </div>

                <button class="xp-apply">Apply filters</button>

                <a class="xp-clear" href="{{ route('investor.explore.index', array_filter(['type' => request('type')])) }}">
                    <i class="fa-solid fa-xmark"></i> Clear all filters
                </a>
            </form>

            <div class="xp-better">
                <div class="ic"><i class="fa-solid fa-bullseye"></i></div>
                <b>Get Better Matches</b>
                <p>Set your investment preferences for personalized recommendations.</p>
                <a href="{{ route('investor.profile') }}">Set Preferences</a>
            </div>
        </aside>

        {{-- Results --}}
        <div>
            @if($opportunities->isEmpty())
                <div class="xp-empty">No opportunities match your search right now.</div>
            @else
                <div class="xp-grid">
                    @foreach($opportunities as $o)
                        @php
                            $saved = in_array($o->id, $savedIds);
                        @endphp

                        <div class="xp-card">
                            <div class="xp-body">
                                <div class="xp-top">
                                    <span class="xp-type">
                                        {{ $o->owner_type === 'employer' ? 'Startup' : $o->owner_type_label }}
                                    </span>

                                    @if($o->match && $o->match['considered'])
                                        <span class="xp-match" title="{{ implode(' • ', $o->match['reasons']) }}">
                                            {{ $o->match['score'] }}% match
                                        </span>
                                    @endif
                                </div>

                                <h4>{{ $o->title }}</h4>

                                <div class="xp-by">
                                    {{ $o->owner_display }}{{ !empty($o->location) ? ' · ' . $o->location : '' }}
                                </div>

                                <p class="xp-sum">{{ \Illuminate\Support\Str::limit($o->summary, 110) }}</p>

                                <div class="xp-meta">
                                    <div class="xp-m">
                                        <i class="fa-solid fa-indian-rupee-sign"></i>
                                        <div>
                                            {{ $o->formatted_amount }}
                                            <small>Funding Requested</small>
                                        </div>
                                    </div>
                                    <span class="xp-stage">{{ $o->stage_label }}</span>
                                </div>

                                <div class="xp-act">
                                    <a class="view" href="{{ route('investor.explore.show', $o) }}">View Details</a>

                                    <form method="POST" action="{{ route('investor.explore.save', $o) }}">
                                        @csrf
                                        <button class="xp-save {{ $saved ? 'on' : '' }}" title="{{ $saved ? 'Saved' : 'Save' }}">
                                            <i class="fa-{{ $saved ? 'solid' : 'regular' }} fa-bookmark"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="xp-pager">
                    {{ $opportunities->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection