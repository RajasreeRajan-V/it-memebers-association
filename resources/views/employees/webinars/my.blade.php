@extends('layouts.app')

@section('title', 'My Webinars')

@section('content')

{{-- Icons (inline, no icon-font dependency) --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
        <symbol id="mw-i-cal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></symbol>
        <symbol id="mw-i-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
        <symbol id="mw-i-video" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></symbol>
        <symbol id="mw-i-user" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
        <symbol id="mw-i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></symbol>
        <symbol id="mw-i-award" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.5 13.5L17 22l-5-3-5 3 1.5-8.5"/></symbol>
        <symbol id="mw-i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></symbol>
        <symbol id="mw-i-lock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
    </defs>
</svg>

@php
    // One definition of the three lists, so the card markup is written only once.
    $sections = [
        'upcoming' => [
            [
                'kind'  => 'upcoming',
                'title' => null,
                'note'  => null,
                'items' => $upcoming,
            ],
            [
                'kind'  => 'missed',
                'title' => 'Not attended',
                'note'  => "These sessions have ended and the mentor hasn't marked you as attended.",
                'items' => $missed,
            ],
        ],
        'completed' => [
            [
                'kind'  => 'completed',
                'title' => null,
                'note'  => null,
                'items' => $completed,
            ],
        ],
    ];
@endphp

<div class="mw">

    @if(session('success'))
        <div class="mw-flash mw-flash--ok">
            <svg class="mw-ico"><use href="#mw-i-check"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mw-flash mw-flash--err">{{ session('error') }}</div>
    @endif

    {{-- ===== HEADER ===== --}}
    <header class="mw-head">
        <div class="mw-head-text">
            <span class="mw-eyebrow">Learning</span>
            <h1>My Webinars</h1>
            <p>Track the sessions you registered for, join them on time, and download your certificates.</p>
        </div>

        <a href="{{ route('employee.webinars') }}" class="mw-btn mw-btn--primary">
            Browse events
            <svg class="mw-ico"><use href="#mw-i-arrow"/></svg>
        </a>
    </header>

    {{-- ===== STATS ===== --}}
    <div class="mw-stats">
        <div class="mw-stat">
            <span class="mw-stat-ico mw-stat-ico--blue"><svg class="mw-ico"><use href="#mw-i-cal"/></svg></span>
            <div>
                <strong>{{ $upcoming->count() }}</strong>
                <span>Upcoming</span>
            </div>
        </div>
        <div class="mw-stat">
            <span class="mw-stat-ico mw-stat-ico--green"><svg class="mw-ico"><use href="#mw-i-check"/></svg></span>
            <div>
                <strong>{{ $completed->count() }}</strong>
                <span>Completed</span>
            </div>
        </div>
        <div class="mw-stat">
            <span class="mw-stat-ico mw-stat-ico--amber"><svg class="mw-ico"><use href="#mw-i-clock"/></svg></span>
            <div>
                <strong>{{ $missed->count() }}</strong>
                <span>Not attended</span>
            </div>
        </div>
    </div>

    {{-- ===== TABS ===== --}}
    <div class="mw-tabs" role="tablist" aria-label="My webinars">
        <button type="button" class="mw-tab is-active" role="tab" id="mw-tabbtn-upcoming"
                aria-selected="true" aria-controls="tab-upcoming" data-tab="upcoming" onclick="showTab('upcoming')">
            Upcoming <span class="mw-count">{{ $upcoming->count() + $missed->count() }}</span>
        </button>
        <button type="button" class="mw-tab" role="tab" id="mw-tabbtn-completed"
                aria-selected="false" aria-controls="tab-completed" data-tab="completed" onclick="showTab('completed')">
            Completed <span class="mw-count">{{ $completed->count() }}</span>
        </button>
    </div>

    {{-- ===== PANELS ===== --}}
    @foreach($sections as $tabKey => $groups)

        <div id="tab-{{ $tabKey }}" class="mw-panel" role="tabpanel"
             aria-labelledby="mw-tabbtn-{{ $tabKey }}" @if($tabKey !== 'upcoming') hidden @endif>

            @php $panelHasItems = collect($groups)->sum(fn ($g) => $g['items']->count()) > 0; @endphp

            @unless($panelHasItems)
                <div class="mw-empty">
                    <span class="mw-empty-ico"><svg class="mw-ico"><use href="#mw-i-{{ $tabKey === 'upcoming' ? 'cal' : 'award' }}"/></svg></span>
                    @if($tabKey === 'upcoming')
                        <h3>No upcoming registrations</h3>
                        <p>Find a session that interests you and register to see it here.</p>
                        <a href="{{ route('employee.webinars') }}" class="mw-btn mw-btn--primary">Browse events</a>
                    @else
                        <h3>No completed webinars yet</h3>
                        <p>Sessions appear here once the mentor marks your attendance.</p>
                    @endif
                </div>
            @endunless

            @foreach($groups as $group)

                @continue($group['items']->isEmpty())

                @if($group['title'])
                    <div class="mw-group-head">
                        <h2>{{ $group['title'] }}</h2>
                        @if($group['note'])<p>{{ $group['note'] }}</p>@endif
                    </div>
                @endif

                <div class="mw-list">
                    @foreach($group['items'] as $reg)

                        @php
                            $w      = $reg->webinar;
                            $kind   = $group['kind'];
                            $start  = $w->starts_at;
                            $end    = $w->ends_at;
                            $time   = ($w->scheduled_time && $start)
                                ? $start->format('h:i A') . (($w->end_time && $end) ? ' – ' . $end->format('h:i A') : '')
                                : null;
                            $waitlisted = $reg->status === 'pending';
                            $canJoin    = $kind === 'upcoming' && ! $waitlisted && $w->can_join;
                            $joinOpens  = $kind === 'upcoming' && ! $waitlisted && ! $canJoin ? $w->join_opens_at : null;
                        @endphp

                        <article class="mw-card mw-card--{{ $kind }}">

                            {{-- date block --}}
                            <div class="mw-date" aria-hidden="true">
                                @if($start)
                                    <span class="mw-date-mon">{{ $start->format('M') }}</span>
                                    <span class="mw-date-day">{{ $start->format('d') }}</span>
                                    <span class="mw-date-yr">{{ $start->format('Y') }}</span>
                                @else
                                    <span class="mw-date-day">—</span>
                                @endif
                            </div>

                            {{-- details --}}
                            <div class="mw-body">
                                <div class="mw-tags">
                                    @if($w->category)<span class="mw-tag mw-tag--cat">{{ $w->category }}</span>@endif
                                    <span class="mw-tag">{{ ucfirst($w->type) }}</span>

                                    @if($kind === 'completed')
                                        <span class="mw-badge mw-badge--ok"><svg class="mw-ico"><use href="#mw-i-check"/></svg> Attended</span>
                                    @elseif($kind === 'missed')
                                        <span class="mw-badge mw-badge--warn">Not marked attended</span>
                                    @elseif($waitlisted)
                                        <span class="mw-badge mw-badge--warn">Waitlisted</span>
                                    @else
                                        <span class="mw-badge mw-badge--info"><svg class="mw-ico"><use href="#mw-i-check"/></svg> Registered</span>
                                    @endif
                                </div>

                                <h3 class="mw-title">
                                    <a href="{{ route('employee.webinars.show', $w) }}">{{ $w->title }}</a>
                                </h3>

                                <ul class="mw-meta">
                                    @if($start)
                                        <li><svg class="mw-ico"><use href="#mw-i-cal"/></svg>{{ $start->format('D, d M Y') }}</li>
                                    @endif
                                    @if($time)
                                        <li><svg class="mw-ico"><use href="#mw-i-clock"/></svg>{{ $time }}</li>
                                    @endif
                                    @if($w->platform)
                                        <li><svg class="mw-ico"><use href="#mw-i-video"/></svg>{{ $w->platform }}</li>
                                    @endif
                                    @if($w->mentor?->name)
                                        <li><svg class="mw-ico"><use href="#mw-i-user"/></svg>{{ $w->mentor->name }}</li>
                                    @endif
                                </ul>

                                @if($joinOpens)
                                    <p class="mw-note">
                                        <svg class="mw-ico"><use href="#mw-i-lock"/></svg>
                                        Join link opens at {{ $joinOpens->format('h:i A') }}
                                    </p>
                                @endif
                            </div>

                            {{-- actions --}}
                            <div class="mw-actions">
                                @if($canJoin)
                                    <a href="{{ $w->meeting_link }}" target="_blank" rel="noopener" class="mw-btn mw-btn--success">
                                        <svg class="mw-ico"><use href="#mw-i-video"/></svg> Join webinar
                                    </a>
                                @endif

                                @if($kind === 'completed' && $w->certificate_enabled)
                                    <a href="{{ route('employee.webinars.certificate', $w) }}" class="mw-btn mw-btn--primary">
                                        <svg class="mw-ico"><use href="#mw-i-award"/></svg> Certificate
                                    </a>
                                @endif

                                <a href="{{ route('employee.webinars.show', $w) }}" class="mw-btn mw-btn--ghost">
                                    View details
                                    <svg class="mw-ico"><use href="#mw-i-arrow"/></svg>
                                </a>
                            </div>

                        </article>

                    @endforeach
                </div>

            @endforeach
        </div>

    @endforeach

</div>

<style>
.mw {
    --mw-accent:      var(--secondary, #2f6fed);
    --mw-accent-dark: #1f5bd6;
    --mw-accent-soft: #eff4ff;
    --mw-text:   #111827;
    --mw-text-2: #374151;
    --mw-muted:  #6b7280;
    --mw-border: #e5e7eb;
    --mw-surface:#ffffff;
    --mw-subtle: #f9fafb;
    --mw-radius: 14px;
    --mw-shadow: 0 1px 2px rgba(17,24,39,.05);

    width:100%; max-width:1100px; margin:0 auto; padding:40px 20px 72px; color:var(--mw-text);
}
.mw *, .mw *::before, .mw *::after { box-sizing:border-box; min-width:0; }
.mw a { text-decoration:none; }
.mw [hidden] { display:none !important; }
.mw-ico { width:1em; height:1em; flex-shrink:0; vertical-align:-.125em; }

/* ---------- Flash ---------- */
.mw-flash { display:flex; align-items:center; gap:10px; padding:13px 18px; margin-bottom:20px; border-radius:12px;
            font-size:.9rem; font-weight:600; }
.mw-flash--ok  { background:#ecfdf5; border:1px solid #a7f3d0; color:#047857; }
.mw-flash--err { background:#fef2f2; border:1px solid #fecaca; color:#b91c1c; }

/* ---------- Header ---------- */
.mw-head { display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;
           position:relative; overflow:hidden; padding:28px 32px; margin-bottom:20px;
           background:var(--mw-surface); border:1px solid var(--mw-border); border-radius:var(--mw-radius); box-shadow:var(--mw-shadow); }
.mw-head::before { content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:var(--mw-accent); }
.mw-head-text { flex:1 1 320px; }
.mw-eyebrow { display:block; margin-bottom:6px; color:var(--mw-accent); font-size:.72rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
.mw-head h1 { margin:0; font-size:1.7rem; font-weight:800; letter-spacing:-.02em; line-height:1.25; }
.mw-head p  { margin:6px 0 0; color:var(--mw-muted); font-size:.93rem; line-height:1.55; max-width:56ch; }

/* ---------- Buttons ---------- */
.mw-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:40px; padding:0 18px;
          border-radius:10px; border:1px solid transparent; font-family:inherit; font-size:.85rem; font-weight:600;
          line-height:1; white-space:nowrap; cursor:pointer; transition:background .15s, border-color .15s, color .15s, box-shadow .15s, transform .15s; }
.mw-btn:focus-visible { outline:2px solid var(--mw-accent); outline-offset:2px; }
.mw-btn--primary { background:var(--mw-accent); border-color:var(--mw-accent); color:#fff; box-shadow:0 1px 2px rgba(47,111,237,.3); }
.mw-btn--primary:hover { background:var(--mw-accent-dark); border-color:var(--mw-accent-dark); color:#fff; transform:translateY(-1px); }
.mw-btn--success { background:#059669; border-color:#059669; color:#fff; box-shadow:0 1px 2px rgba(5,150,105,.3); }
.mw-btn--success:hover { background:#047857; border-color:#047857; color:#fff; transform:translateY(-1px); }
.mw-btn--ghost { background:#fff; border-color:var(--mw-border); color:var(--mw-text-2); }
.mw-btn--ghost:hover { border-color:var(--mw-accent); color:var(--mw-accent); background:var(--mw-accent-soft); }

/* ---------- Stats ---------- */
.mw-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); margin-bottom:22px; background:var(--mw-surface);
            border:1px solid var(--mw-border); border-radius:var(--mw-radius); box-shadow:var(--mw-shadow); overflow:hidden; }
.mw-stat { display:flex; align-items:center; gap:14px; padding:18px 24px; border-right:1px solid var(--mw-border); }
.mw-stat:last-child { border-right:0; }
.mw-stat strong { display:block; font-size:1.45rem; font-weight:800; line-height:1.1; letter-spacing:-.02em; }
.mw-stat span:not(.mw-stat-ico) { display:block; margin-top:3px; color:var(--mw-muted); font-size:.8rem; font-weight:500; }
.mw-stat-ico { width:42px; height:42px; flex-shrink:0; display:flex; align-items:center; justify-content:center; border-radius:12px; font-size:1.05rem; }
.mw-stat-ico--blue  { background:#eff4ff; color:#2f6fed; }
.mw-stat-ico--green { background:#ecfdf5; color:#059669; }
.mw-stat-ico--amber { background:#fffbeb; color:#d97706; }

/* ---------- Tabs ---------- */
.mw-tabs { display:inline-flex; gap:4px; padding:5px; margin-bottom:22px; background:#f1f3f7; border-radius:12px; }
.mw-tab { display:inline-flex; align-items:center; gap:9px; padding:9px 18px; border:0; border-radius:9px; background:transparent;
          color:var(--mw-muted); font-family:inherit; font-size:.88rem; font-weight:600; cursor:pointer; transition:background .15s, color .15s, box-shadow .15s; }
.mw-tab:hover { color:var(--mw-text); }
.mw-tab:focus-visible { outline:2px solid var(--mw-accent); outline-offset:2px; }
.mw-tab.is-active { background:#fff; color:var(--mw-accent); box-shadow:0 1px 3px rgba(17,24,39,.1); }
.mw-count { display:inline-flex; align-items:center; justify-content:center; min-width:22px; height:22px; padding:0 7px; border-radius:99px;
            background:#e5e7eb; color:var(--mw-text-2); font-size:.72rem; font-weight:700; }
.mw-tab.is-active .mw-count { background:var(--mw-accent); color:#fff; }

/* ---------- Group heading ---------- */
.mw-group-head { margin:30px 0 14px; }
.mw-group-head h2 { margin:0; font-size:1.05rem; font-weight:700; }
.mw-group-head p  { margin:4px 0 0; color:var(--mw-muted); font-size:.85rem; }

/* ---------- Cards ---------- */
.mw-list { display:flex; flex-direction:column; gap:14px; }
.mw-card { display:flex; align-items:center; gap:22px; padding:20px 24px; position:relative;
           background:var(--mw-surface); border:1px solid var(--mw-border); border-radius:var(--mw-radius); box-shadow:var(--mw-shadow);
           transition:border-color .15s, box-shadow .15s, transform .15s; }
.mw-card:hover { border-color:#c9dbff; box-shadow:0 8px 24px rgba(35,61,105,.08); transform:translateY(-1px); }
.mw-card::before { content:""; position:absolute; left:0; top:16px; bottom:16px; width:4px; border-radius:0 4px 4px 0; background:var(--mw-accent); }
.mw-card--completed::before { background:#059669; }
.mw-card--missed::before    { background:#f59e0b; }

.mw-date { width:72px; flex-shrink:0; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:10px 0;
           background:var(--mw-subtle); border:1px solid var(--mw-border); border-radius:12px; text-align:center; }
.mw-date-mon { color:var(--mw-accent); font-size:.7rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
.mw-date-day { font-size:1.6rem; font-weight:800; line-height:1.1; }
.mw-date-yr  { color:var(--mw-muted); font-size:.68rem; font-weight:600; }

.mw-body { flex:1 1 auto; }
.mw-tags { display:flex; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px; }
.mw-tag { display:inline-flex; align-items:center; padding:4px 10px; border-radius:6px; background:#f1f3f7; color:var(--mw-text-2);
          font-size:.68rem; font-weight:700; letter-spacing:.03em; text-transform:uppercase; }
.mw-tag--cat { background:var(--mw-accent-soft); color:var(--mw-accent); }

.mw-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 11px; border-radius:99px; font-size:.72rem; font-weight:700; }
.mw-badge--ok   { background:#ecfdf5; color:#047857; }
.mw-badge--info { background:#eff4ff; color:#1f5bd6; }
.mw-badge--warn { background:#fffbeb; color:#b45309; }

.mw-title { margin:0 0 10px; font-size:1.08rem; font-weight:700; line-height:1.4; overflow-wrap:anywhere; }
.mw-title a { color:var(--mw-text); }
.mw-title a:hover { color:var(--mw-accent); }

.mw-meta { display:flex; flex-wrap:wrap; gap:8px 20px; margin:0; padding:0; list-style:none; color:var(--mw-muted); font-size:.84rem; }
.mw-meta li { display:inline-flex; align-items:center; gap:7px; }
.mw-meta .mw-ico { color:#9ca3af; }

.mw-note { display:inline-flex; align-items:center; gap:7px; margin:12px 0 0; padding:6px 12px; border-radius:8px;
           background:#fffbeb; color:#b45309; font-size:.8rem; font-weight:600; }

.mw-actions { display:flex; flex-direction:column; align-items:stretch; gap:8px; flex-shrink:0; min-width:158px; }

/* ---------- Empty ---------- */
.mw-empty { display:flex; flex-direction:column; align-items:center; text-align:center; padding:60px 24px;
            background:var(--mw-surface); border:1px dashed #cfd6e2; border-radius:var(--mw-radius); }
.mw-empty-ico { width:60px; height:60px; display:flex; align-items:center; justify-content:center; margin-bottom:16px;
                border-radius:16px; background:var(--mw-accent-soft); color:var(--mw-accent); font-size:1.5rem; }
.mw-empty h3 { margin:0 0 6px; font-size:1.1rem; font-weight:700; }
.mw-empty p  { margin:0 0 20px; color:var(--mw-muted); font-size:.9rem; max-width:44ch; }

/* ---------- Responsive ---------- */
@media (max-width: 800px) {
    .mw { padding:28px 16px 56px; }
    .mw-head { padding:22px 22px 22px 26px; }
    .mw-head h1 { font-size:1.45rem; }
    .mw-head .mw-btn { width:100%; }
    .mw-card { flex-wrap:wrap; align-items:flex-start; gap:16px; padding:18px; }
    .mw-body { flex:1 1 calc(100% - 90px); }
    .mw-actions { flex-direction:row; flex-wrap:wrap; width:100%; min-width:0; }
    .mw-actions .mw-btn { flex:1 1 calc(50% - 4px); }
}
@media (max-width: 560px) {
    .mw-stats { grid-template-columns:1fr; }
    .mw-stat { border-right:0; border-bottom:1px solid var(--mw-border); padding:14px 20px; }
    .mw-stat:last-child { border-bottom:0; }
    .mw-tabs { display:flex; }
    .mw-tab { flex:1; justify-content:center; padding:10px 12px; }
    .mw-date { width:60px; }
    .mw-body { flex:1 1 calc(100% - 76px); }
    .mw-actions .mw-btn { flex:1 1 100%; min-height:44px; }
}
@media (prefers-reduced-motion: reduce) {
    .mw *, .mw *::before, .mw *::after { transition:none !important; }
}
</style>

<script>
function showTab(tab) {
    document.querySelectorAll('.mw-panel').forEach(function (p) { p.hidden = true; });
    document.querySelectorAll('.mw-tab').forEach(function (b) {
        var on = b.dataset.tab === tab;
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-selected', on ? 'true' : 'false');
    });
    var panel = document.getElementById('tab-' + tab);
    if (panel) { panel.hidden = false; }
    try { history.replaceState(null, '', '#' + tab); } catch (e) {}
}

// Open the tab named in the URL (#completed), default to upcoming.
(function () {
    var hash = (location.hash || '').replace('#', '');
    if (hash === 'completed' || hash === 'upcoming') { showTab(hash); }
})();
</script>

@endsection