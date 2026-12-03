@extends('investment.layout')
@section('title', $opportunity->title)

@section('content')
@php
    $o = $opportunity;
    $deckReq = $docRequests['pitch_deck'] ?? null;
    $confReq = $docRequests['confidential_documents'] ?? null;
    $infoReq = $docRequests['more_info'] ?? null;
@endphp

<style>
    .xs{--blue:#2563eb;--blue-d:#1d4ed8;--ink:#0f1e4a;--muted:#64748b;--line:#e5eaf5;--soft:#f3f6ff;font-family:inherit;color:var(--ink)}
    .xs *{box-sizing:border-box}
    .xs a{text-decoration:none}
    .xs input,.xs select,.xs button,.xs textarea{font-family:inherit}

    /* header */
    .xs-hero{border-radius:22px;padding:28px 34px;background:linear-gradient(120deg,#eef2ff 0%,#e6efff 55%,#dbe8ff 100%);border:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
    .xs-tags{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:12px}
    .xs-tag{display:inline-block;font-size:10px;letter-spacing:.06em;font-weight:600;color:var(--blue);background:#e0e7ff;border:1px solid #c7d2fe;padding:5px 12px;border-radius:999px;text-transform:uppercase}
    .xs-hero h1{font-size:30px;line-height:1.2;margin:0;font-weight:600;color:var(--blue-d);letter-spacing:-.01em}
    .xs-hero-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
    .xs-hero-actions form{margin:0}

    /* alert */
    .xs-why{margin:18px 0 0;display:flex;gap:10px;align-items:flex-start;background:#eaf1ff;border:1px solid #d4e1ff;color:#334155;border-radius:12px;padding:12px 16px;font-size:13px}
    .xs-why i{color:var(--blue);margin-top:3px}

    /* stat tiles */
    .xs-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin:18px 0}
    .xs-stat{background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 18px;display:flex;gap:12px;align-items:center;box-shadow:0 2px 8px rgba(15,30,74,.04);min-height:84px}
    .xs-stat i{width:40px;height:40px;border-radius:11px;background:var(--soft);color:var(--blue);display:grid;place-items:center;font-size:16px;flex:none}
    .xs-stat small{display:block;font-size:11px;color:var(--muted);margin-bottom:2px}
    .xs-stat b{display:block;font-size:15px;font-weight:600;color:var(--ink);line-height:1.3}

    /* cards: equal height inside grids */
    .xs-grid-2{display:grid;grid-template-columns:repeat(2,1fr);gap:18px;align-items:stretch}
    .xs-grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;align-items:stretch}
    .xs-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px;box-shadow:0 2px 8px rgba(15,30,74,.04);display:flex;flex-direction:column;height:100%;min-width:0}
    .xs-card h2{margin:0 0 16px;font-size:16px;font-weight:600;color:var(--ink);display:flex;align-items:center;gap:10px}
    .xs-card h2 i{width:32px;height:32px;border-radius:9px;background:var(--soft);color:var(--blue);display:grid;place-items:center;font-size:13px;flex:none}
    .xs-section-title{margin:26px 0 14px;font-size:18px;font-weight:600;color:var(--ink)}
    .xs-grid-2 + .xs-section-title,.xs-stats + .xs-grid-2{margin-top:0}
    .xs-grid-2{margin-bottom:0}

    .xs-kv{display:grid;grid-template-columns:130px 1fr;gap:12px 14px;margin:0}
    .xs-kv dt{color:var(--muted);font-weight:500;font-size:13px}
    .xs-kv dd{margin:0;white-space:pre-line;font-size:14px;line-height:1.55;word-break:break-word}
    .xs-kv a{color:var(--blue)}
    .xs-note{margin:auto 0 0;padding-top:14px;font-size:12px;color:var(--muted)}

    /* documents */
    .xs-doc{display:flex;gap:12px;align-items:flex-start;padding:14px 0;border-top:1px solid var(--line)}
    .xs-doc:first-of-type{border-top:0;padding-top:0}
    .xs-doc > i{width:36px;height:36px;border-radius:10px;background:var(--soft);color:var(--blue);display:grid;place-items:center;flex:none}
    .xs-doc-body{flex:1;min-width:0}
    .xs-doc-body strong{display:block;font-size:14px;font-weight:600;margin-bottom:6px}
    .xs-doc-body form{margin:0;display:flex;gap:8px;flex-wrap:wrap}
    .xs-doc-body input[type=text]{flex:1;min-width:140px}

    /* action cards */
    .xs-card form{margin:0}
    .xs-card .xs-form{display:flex;flex-direction:column;flex:1}
    .xs-card .xs-form textarea{flex:1;min-height:110px}
    .xs-card .xs-form .btn{margin-top:12px;align-self:flex-start}
    .xs-lead{margin:0 0 14px;font-size:13px;color:var(--muted)}
    .xs-status{margin:0}
    .xs-status .meta{display:block;margin-top:8px;font-size:13px}
    .xs-card .field{margin-bottom:12px}

    /* meetings */
    .xs-meet{padding:12px 0;border-top:1px solid var(--line);font-size:14px}
    .xs-meet:first-of-type{border-top:0;padding-top:0}

    .xs-disc{margin-top:22px;font-size:11px;color:var(--muted);text-align:center}

    @media(max-width:1000px){.xs-stats{grid-template-columns:repeat(2,1fr)}.xs-grid-3{grid-template-columns:1fr}}
    @media(max-width:860px){.xs-grid-2{grid-template-columns:1fr}.xs-hero{padding:22px}.xs-hero h1{font-size:24px}}
    @media(max-width:560px){.xs-stats{grid-template-columns:1fr}.xs-kv{grid-template-columns:1fr;gap:4px 0}.xs-kv dd{margin-bottom:10px}}
</style>

<div class="xs">

    {{-- Header --}}
    <section class="xs-hero">
        <div>
            <div class="xs-tags">
                <span class="xs-tag">{{ $o->owner_type_label }}</span>
                <span class="xs-tag">{{ $o->stage_label }}</span>
                @if($match && $match['considered'])<span class="badge b-match">{{ $match['score'] }}% match</span>@endif
            </div>
            <h1>{{ $o->title }}</h1>
        </div>
        <div class="xs-hero-actions">
            <a class="btn btn-ghost" href="{{ route('investor.explore.index') }}"><i class="fa-solid fa-arrow-left"></i> Back</a>
            <form method="POST" action="{{ route('investor.explore.save', $o) }}">@csrf
                <button class="btn btn-ghost"><i class="fa-{{ $saved ? 'solid' : 'regular' }} fa-bookmark"></i> {{ $saved ? 'Saved' : 'Save Opportunity' }}</button>
            </form>
        </div>
    </section>

    @if($match && $match['reasons'])
        <div class="xs-why"><i class="fa-solid fa-circle-info"></i><span><strong>Why this was suggested:</strong> {{ implode(' · ', $match['reasons']) }}</span></div>
    @endif

    {{-- Quick facts --}}
    <div class="xs-stats">
        <div class="xs-stat"><i class="fa-solid fa-indian-rupee-sign"></i><div><small>Funding requested</small><b>{{ $o->formatted_amount }}</b></div></div>
        <div class="xs-stat"><i class="fa-solid fa-seedling"></i><div><small>Stage</small><b>{{ $o->stage_label }}</b></div></div>
        <div class="xs-stat"><i class="fa-solid fa-industry"></i><div><small>Industry</small><b>{{ $o->industry }}</b></div></div>
        <div class="xs-stat"><i class="fa-solid fa-user-tie"></i><div><small>Owner type</small><b>{{ $o->owner_type_label }}</b></div></div>
    </div>

    {{-- Details: equal-height boxes --}}
    <div class="xs-grid-2">
        <div class="xs-card">
            <h2><i class="fa-solid fa-lightbulb"></i> Project overview</h2>
            <dl class="xs-kv">
                <dt>What it does</dt><dd>{{ $o->summary }}</dd>
                @if($o->problem)<dt>Problem solved</dt><dd>{{ $o->problem }}</dd>@endif
                @if($o->target_customers)<dt>Target customers</dt><dd>{{ $o->target_customers }}</dd>@endif
                @if($o->business_model)<dt>Business model</dt><dd>{{ $o->business_model }}</dd>@endif
                @if($o->website)<dt>Website</dt><dd><a href="{{ $o->website }}" target="_blank" rel="noopener nofollow">{{ $o->website }}</a></dd>@endif
            </dl>
        </div>

        <div class="xs-card">
            <h2><i class="fa-solid fa-chart-line"></i> Funding &amp; progress</h2>
            <dl class="xs-kv">
                <dt>Funding requested</dt><dd><strong>{{ $o->formatted_amount }}</strong></dd>
                <dt>Use of funds</dt><dd>{{ $o->funds_purpose }}</dd>
                <dt>Stage</dt><dd>{{ $o->stage_label }}</dd>
                @if($o->traction)<dt>Progress &amp; traction</dt><dd>{{ $o->traction }}</dd>@endif
            </dl>
        </div>

        <div class="xs-card">
            <h2><i class="fa-solid fa-id-badge"></i> Owner</h2>
            <dl class="xs-kv">
                <dt>Type</dt><dd>{{ $o->owner_type_label }}</dd>
                <dt>Name</dt><dd>{{ $o->owner_display }}</dd>
                @if($o->startupProfile?->location)<dt>Location</dt><dd>{{ $o->startupProfile->location }}</dd>@endif
            </dl>
            <p class="xs-note">Direct contact details are shared only after the owner approves an introduction.</p>
        </div>

        <div class="xs-card">
            <h2><i class="fa-solid fa-folder-open"></i> Supporting documents</h2>
            @foreach([
                ['pitch_deck', 'Pitch deck', $o->pitch_deck_path, $deckReq, 'fa-file-powerpoint'],
                ['confidential_documents', 'Confidential documents', $o->confidential_document_path, $confReq, 'fa-file-shield'],
            ] as [$type, $label, $path, $req, $icon])
                <div class="xs-doc">
                    <i class="fa-solid {{ $icon }}"></i>
                    <div class="xs-doc-body">
                        <strong>{{ $label }}</strong>
                        @if(! $path)
                            <span class="meta">Not provided by the owner</span>
                        @elseif($req && $req->status === 'approved')
                            <a class="btn btn-sm btn-ok" href="{{ route('investor.documents.download', [$o, $type === 'pitch_deck' ? 'pitch_deck' : 'confidential']) }}"><i class="fa-solid fa-download"></i> Download</a>
                        @elseif($req)
                            <span class="badge b-{{ $req->status }}">{{ ucfirst($req->status) }}</span>
                        @else
                            <form method="POST" action="{{ route('investor.explore.request', $o) }}">
                                @csrf
                                <input type="hidden" name="document_type" value="{{ $type }}">
                                <input type="text" name="message" placeholder="Optional note to the owner">
                                <button class="btn btn-ghost btn-sm">Request access</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Actions: equal-height boxes --}}
    <h2 class="xs-section-title">Take action</h2>
    <div class="xs-grid-3">

        <div class="xs-card">
            <h2><i class="fa-solid fa-heart"></i> Express interest</h2>
            @if($interest)
                <p class="xs-status"><span class="badge b-{{ $interest->status }}">{{ ucfirst($interest->status) }}</span>
                    @if($interest->status === 'accepted')<span class="meta">The owner approved an introduction. See <a href="{{ route('investor.connections') }}">Connections</a>.</span>@endif
                    @if($interest->owner_response)<span class="meta">Owner: {{ $interest->owner_response }}</span>@endif
                </p>
            @else
                <p class="xs-lead">Let the owner know you're interested in this opportunity.</p>
                <form method="POST" action="{{ route('investor.explore.interest', $o) }}" class="xs-form">
                    @csrf
                    <textarea name="message" placeholder="Introduce yourself (optional)" maxlength="1000"></textarea>
                    <button class="btn"><i class="fa-solid fa-heart"></i> Express Interest</button>
                </form>
            @endif
        </div>

        <div class="xs-card">
            <h2><i class="fa-solid fa-circle-question"></i> Request more information</h2>
            @if($infoReq)
                <p class="xs-status"><span class="badge b-{{ $infoReq->status }}">{{ ucfirst($infoReq->status) }}</span>
                    @if($infoReq->owner_response)<span class="meta">Owner: {{ $infoReq->owner_response }}</span>@endif</p>
            @else
                <p class="xs-lead">Ask the owner anything you'd like to know before deciding.</p>
                <form method="POST" action="{{ route('investor.explore.request', $o) }}" class="xs-form">
                    @csrf
                    <input type="hidden" name="document_type" value="more_info">
                    <textarea name="message" placeholder="What would you like to know?" maxlength="1000" required></textarea>
                    <button class="btn btn-ghost">Send request</button>
                </form>
            @endif
        </div>

        <div class="xs-card">
            <h2><i class="fa-solid fa-calendar-check"></i> Request a meeting</h2>
            @if(! $interest || $interest->status === 'declined')
                <p class="xs-lead">Express interest first to request a meeting.</p>
            @else
                <form method="POST" action="{{ route('investor.explore.meeting', $o) }}" class="xs-form">
                    @csrf
                    <div class="field"><label>Proposed date &amp; time</label><input type="datetime-local" name="proposed_at" required></div>
                    <div class="field"><label>Mode</label>
                        <select name="mode"><option value="online">Online</option><option value="in_person">In person</option></select></div>
                    <div class="field"><label>Note</label><textarea name="note" maxlength="1000" style="min-height:70px"></textarea></div>
                    <button class="btn btn-ghost">Request meeting</button>
                </form>
            @endif
        </div>
    </div>

    @if($meetings->isNotEmpty())
        <div class="xs-card" style="margin-top:18px;height:auto">
            <h2><i class="fa-solid fa-clock"></i> Your meeting requests</h2>
            @foreach($meetings as $m)
                <div class="xs-meet">
                    {{ $m->proposed_at->format('d M Y, h:i A') }} · {{ $m->mode === 'online' ? 'Online' : 'In person' }}
                    <span class="badge b-{{ $m->status }}">{{ ucfirst($m->status) }}</span>
                    @if($m->status === 'confirmed' && $m->meeting_link)<div class="meta">Link / venue: {{ $m->meeting_link }}</div>@endif
                    @if($m->owner_note)<div class="meta">Owner: {{ $m->owner_note }}</div>@endif
                </div>
            @endforeach
        </div>
    @endif

    <p class="xs-disc">This listing was reviewed by Tech Leaders Network for completeness, not for financial merit. It is not investment advice; do your own due diligence.</p>
</div>
@endsection