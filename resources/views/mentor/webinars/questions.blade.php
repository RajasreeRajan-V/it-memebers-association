@extends('layouts.app')

@section('title', 'Webinar Q&A')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/mentor-theme.css') }}">

<style>
.mx {
    --mx-primary:#2f6fed; --mx-primary-dark:#1f5bd6; --mx-primary-soft:#eff4ff; --mx-primary-ring:rgba(47,111,237,.18);
    --mx-text:#111827; --mx-text-2:#374151; --mx-muted:#6b7280;
    --mx-border:#e5e7eb; --mx-border-soft:#f3f4f6;
    --mx-surface:#fff; --mx-subtle:#f9fafb;
    --mx-radius:14px; --mx-radius-sm:10px;
    --mx-shadow:0 1px 2px rgba(17,24,39,.05);

    color:var(--mx-text); width:100%; max-width:980px; margin:0 auto; padding:28px 24px 64px;
}
.mx *, .mx *::before, .mx *::after { box-sizing:border-box; min-width:0; }
.mx a { text-decoration:none; }
.mx [hidden] { display:none !important; }

/* ---------- Buttons ---------- */
.mx-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:40px; padding:0 18px;
          border-radius:var(--mx-radius-sm); font-size:.85rem; font-weight:600; line-height:1; white-space:nowrap;
          border:1px solid var(--mx-primary); background:var(--mx-primary); color:#fff; cursor:pointer;
          box-shadow:0 1px 2px rgba(47,111,237,.3); transition:background .15s, border-color .15s; }
.mx-btn i { font-size:.8rem; }
.mx-btn:hover { background:var(--mx-primary-dark); border-color:var(--mx-primary-dark); color:#fff; }
.mx-btn:focus-visible { outline:2px solid var(--mx-primary); outline-offset:2px; }

/* ---------- Top bar ---------- */
.mx-topbar { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:20px; }

/* ---------- Alert ---------- */
.mx-alert { display:flex; align-items:flex-start; gap:12px; padding:14px 18px; margin-bottom:20px; border:1px solid #a7f3d0;
            border-radius:12px; background:#ecfdf5; color:#047857; font-size:.88rem; font-weight:500; line-height:1.5; }
.mx-alert i { margin-top:3px; }

/* ---------- Hero ---------- */
.mx-hero { padding:28px 32px; margin-bottom:20px; background:var(--mx-surface); border:1px solid var(--mx-border);
           border-radius:var(--mx-radius); box-shadow:var(--mx-shadow); position:relative; overflow:hidden; }
.mx-hero::before { content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:var(--mx-primary); }
.mx-eyebrow { display:inline-flex; align-items:center; gap:8px; color:var(--mx-primary); font-size:.74rem; font-weight:700;
              letter-spacing:.06em; text-transform:uppercase; margin-bottom:8px; }
.mx-title { font-size:1.6rem; font-weight:800; letter-spacing:-.02em; line-height:1.25; margin:0; overflow-wrap:anywhere; }
.mx-sub { color:var(--mx-muted); font-size:.92rem; margin:6px 0 0; }

/* ---------- Stats strip ---------- */
.mx-stats { display:grid; grid-template-columns:repeat(4,1fr); margin-bottom:20px; background:var(--mx-surface);
            border:1px solid var(--mx-border); border-radius:var(--mx-radius); box-shadow:var(--mx-shadow); overflow:hidden; }
.mx-stat { display:flex; align-items:center; gap:16px; padding:20px 24px; border-right:1px solid var(--mx-border); }
.mx-stat:last-child { border-right:0; }
.mx-stat-icon { width:44px; height:44px; flex-shrink:0; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.05rem; }
.mx-stat-icon--blue  { background:#eff4ff; color:#2f6fed; }
.mx-stat-icon--green { background:#ecfdf5; color:#059669; }
.mx-stat-icon--amber { background:#fffbeb; color:#d97706; }
.mx-stat-icon--gray  { background:#f3f4f6; color:#6b7280; }
.mx-stat-value { display:block; font-size:1.55rem; font-weight:800; line-height:1.1; letter-spacing:-.02em; }
.mx-stat-label { display:block; margin-top:4px; color:var(--mx-muted); font-size:.8rem; font-weight:500; }

/* ---------- Filter bar ---------- */
.mx-filterbar { display:flex; align-items:center; justify-content:space-between; gap:14px; flex-wrap:wrap; padding:16px 20px;
                margin-bottom:20px; background:var(--mx-surface); border:1px solid var(--mx-border); border-radius:var(--mx-radius);
                box-shadow:var(--mx-shadow); }
.mx-tabs { display:inline-flex; gap:4px; padding:4px; background:#f3f4f6; border-radius:12px; flex-wrap:wrap; }
.mx-tab { height:34px; padding:0 16px; border:0; border-radius:9px; background:transparent; color:var(--mx-muted);
          font:inherit; font-size:.82rem; font-weight:600; cursor:pointer; transition:background .15s, color .15s; }
.mx-tab:hover { color:var(--mx-text); }
.mx-tab.is-active { background:#fff; color:var(--mx-primary); box-shadow:0 1px 3px rgba(17,24,39,.12); }
.mx-tab:focus-visible { outline:2px solid var(--mx-primary); outline-offset:1px; }

.mx-search { position:relative; flex:1 1 240px; max-width:340px; }
.mx-search i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#9ca3af; font-size:.85rem; pointer-events:none; }
.mx-search input { width:100%; height:40px; padding:0 14px 0 40px; border:1px solid var(--mx-border); border-radius:var(--mx-radius-sm);
                   background:#fff; color:var(--mx-text); font:inherit; font-size:.88rem; outline:none;
                   transition:border-color .15s, box-shadow .15s; }
.mx-search input::placeholder { color:#9ca3af; }
.mx-search input:focus { border-color:var(--mx-primary); box-shadow:0 0 0 4px var(--mx-primary-ring); }

/* ---------- Question card ---------- */
.mx-card { background:var(--mx-surface); border:1px solid var(--mx-border); border-radius:var(--mx-radius);
           box-shadow:var(--mx-shadow); margin-bottom:16px; overflow:hidden; transition:box-shadow .2s, border-color .2s; }
.mx-card:hover { border-color:#dbe3ee; box-shadow:0 6px 20px rgba(17,24,39,.06); }
.mx-card.is-hidden { background:var(--mx-subtle); }
.mx-card.is-hidden .mx-card-body { opacity:.7; }

.mx-card-head { display:flex; align-items:center; gap:14px; padding:20px 26px 0; }
.mx-avatar { width:42px; height:42px; border-radius:50%; background:var(--mx-primary-soft); color:var(--mx-primary);
             display:inline-flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem; flex-shrink:0; text-transform:uppercase; }
.mx-who { flex:1 1 auto; }
.mx-name { font-weight:600; line-height:1.3; overflow-wrap:anywhere; }
.mx-time { display:inline-flex; align-items:center; gap:6px; margin-top:3px; color:#9ca3af; font-size:.78rem; }
.mx-badges { display:flex; gap:6px; flex-wrap:wrap; justify-content:flex-end; }

.mx-pill { display:inline-flex; align-items:center; gap:7px; padding:5px 12px; border-radius:99px; font-size:.77rem; font-weight:600; white-space:nowrap; }
.mx-pill::before { content:""; width:6px; height:6px; border-radius:50%; background:currentColor; }
.mx-pill--answered { background:#ecfdf5; color:#047857; }
.mx-pill--waiting  { background:#fffbeb; color:#b45309; }
.mx-pill--hidden   { background:#f3f4f6; color:#4b5563; }

.mx-card-body { padding:16px 26px 0; }
.mx-q-label, .mx-a-label { display:block; margin:0 0 8px; color:var(--mx-muted); font-size:.74rem; font-weight:700;
                           letter-spacing:.05em; text-transform:uppercase; }
.mx-question { margin:0 0 20px; padding:14px 18px; border-left:3px solid var(--mx-primary); border-radius:0 var(--mx-radius-sm) var(--mx-radius-sm) 0;
               background:var(--mx-primary-soft); color:#1f2937; font-size:.95rem; line-height:1.65; white-space:pre-line; overflow-wrap:anywhere; }

.mx-textarea { display:block; width:100%; min-height:96px; padding:12px 14px; border:1px solid var(--mx-border); border-radius:var(--mx-radius-sm);
               background:#fff; color:var(--mx-text); font:inherit; font-size:.9rem; line-height:1.6; resize:vertical; outline:none;
               transition:border-color .15s, box-shadow .15s; }
.mx-textarea::placeholder { color:#9ca3af; }
.mx-textarea:focus { border-color:var(--mx-primary); box-shadow:0 0 0 4px var(--mx-primary-ring); }

.mx-card-foot { display:flex; align-items:center; gap:10px; flex-wrap:wrap; padding:16px 26px 22px; }
.mx-card-foot form { margin:0; }
.mx-card-foot .mx-spacer { flex:1 1 auto; }

/* ---------- Empty ---------- */
.mx-empty { padding:64px 20px; text-align:center; color:var(--mx-muted); font-size:.9rem; background:var(--mx-surface);
            border:1px dashed #d1d5db; border-radius:var(--mx-radius); }
.mx-empty i { font-size:2.2rem; color:#d1d5db; display:block; margin-bottom:14px; }
.mx-empty strong { display:block; color:var(--mx-text); margin-bottom:6px; font-size:1rem; }

/* ---------- Responsive ---------- */
html { -webkit-text-size-adjust:100%; text-size-adjust:100%; }

@media (max-width: 991px) {
    .mx { padding:22px 16px 48px; }
    .mx-stats { grid-template-columns:repeat(2,1fr); }
    .mx-stat:nth-child(2) { border-right:0; }
    .mx-stat:nth-child(-n+2) { border-bottom:1px solid var(--mx-border); }
}

@media (max-width: 700px) {
    .mx-hero { padding:22px 20px 22px 24px; }
    .mx-title { font-size:1.35rem; }
    .mx-topbar .mx-btn { flex:1 1 auto; height:44px; }
    .mx-filterbar { padding:14px; }
    .mx-tabs { width:100%; }
    .mx-tab { flex:1 1 auto; padding:0 10px; }
    .mx-search { max-width:none; flex:1 1 100%; }
    .mx-card-head { padding:18px 18px 0; flex-wrap:wrap; }
    .mx-badges { width:100%; justify-content:flex-start; }
    .mx-card-body { padding:14px 18px 0; }
    .mx-card-foot { padding:14px 18px 18px; }
}

@media (max-width: 575px) {
    .mx { padding:14px 10px 40px; }
    .mx-stats { grid-template-columns:1fr; }
    .mx-stat { border-right:0 !important; border-bottom:1px solid var(--mx-border); padding:16px 20px; }
    .mx-stat:last-child { border-bottom:0; }
    .mx-card-foot form, .mx-card-foot .mx-btn { width:100%; }
    .mx-card-foot .mx-btn { height:44px; }
    .mx-card-foot .mx-spacer { display:none; }

    /* iPhone Safari: prevent zoom on focus */
    .mx input, .mx select, .mx textarea, .mx button { font-size:16px !important; }
}

@media (prefers-reduced-motion: reduce) {
    .mx *, .mx *::before, .mx *::after { transition:none !important; scroll-behavior:auto !important; }
}
</style>
@endpush


@section('content')
@php
    $totalCount    = $questions->count();
    $answeredCount = $questions->whereNotNull('answered_at')->count();
    $pendingCount  = $questions->whereNull('answered_at')->where('is_hidden', false)->count();
    $hiddenCount   = $questions->where('is_hidden', true)->count();
@endphp

<div class="mentor-shell mx">

    {{-- Top bar --}}
    <div class="mx-topbar">
        <a href="{{ url('mentor/mentor/webinars') }}" class="mx-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to webinars
        </a>
    </div>

    {{-- Flash message --}}
    @if (session('success'))
        <div class="mx-alert">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Hero --}}
    <div class="mx-hero">
        <span class="mx-eyebrow"><i class="fa-regular fa-comments"></i> Questions &amp; Answers</span>
        <h1 class="mx-title">{{ $webinar->title }}</h1>
        <p class="mx-sub">Answer participant questions or hide inappropriate ones.</p>
    </div>

    {{-- Stats strip --}}
    <div class="mx-stats">
        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--blue"><i class="fa-solid fa-comments"></i></span>
            <div>
                <span class="mx-stat-value">{{ $totalCount }}</span>
                <span class="mx-stat-label">Total questions</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--green"><i class="fa-solid fa-circle-check"></i></span>
            <div>
                <span class="mx-stat-value">{{ $answeredCount }}</span>
                <span class="mx-stat-label">Answered</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--amber"><i class="fa-solid fa-hourglass-half"></i></span>
            <div>
                <span class="mx-stat-value">{{ $pendingCount }}</span>
                <span class="mx-stat-label">Waiting for answer</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--gray"><i class="fa-regular fa-eye-slash"></i></span>
            <div>
                <span class="mx-stat-value">{{ $hiddenCount }}</span>
                <span class="mx-stat-label">Hidden</span>
            </div>
        </div>
    </div>

    {{-- Filter bar --}}
    @if ($questions->isNotEmpty())
        <div class="mx-filterbar">
            <div class="mx-tabs" id="mxQaTabs" role="tablist" aria-label="Filter questions">
                <button type="button" class="mx-tab is-active" data-filter="all" role="tab" aria-selected="true">All</button>
                <button type="button" class="mx-tab" data-filter="waiting" role="tab" aria-selected="false">Waiting</button>
                <button type="button" class="mx-tab" data-filter="answered" role="tab" aria-selected="false">Answered</button>
                <button type="button" class="mx-tab" data-filter="hidden" role="tab" aria-selected="false">Hidden</button>
            </div>

            <div class="mx-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input
                    type="search"
                    id="mxQaSearch"
                    placeholder="Search by name or question"
                    aria-label="Search questions"
                    autocomplete="off">
            </div>
        </div>
    @endif

    {{-- Questions --}}
    <div id="mxQaList">

        @forelse ($questions as $q)

            @php
                $askerName = $q->user->name ?? 'Participant';
            @endphp

            <article
                class="mx-card {{ $q->is_hidden ? 'is-hidden' : '' }}"
                data-question
                data-answered="{{ $q->answered_at ? '1' : '0' }}"
                data-hidden="{{ $q->is_hidden ? '1' : '0' }}"
                data-search="{{ strtolower($askerName . ' ' . $q->question) }}">

                <div class="mx-card-head">
                    <span class="mx-avatar">{{ \Illuminate\Support\Str::substr($askerName, 0, 1) }}</span>

                    <div class="mx-who">
                        <div class="mx-name">{{ $askerName }}</div>
                        <span class="mx-time">
                            <i class="fa-regular fa-clock"></i> {{ $q->created_at->diffForHumans() }}
                        </span>
                    </div>

                    <div class="mx-badges">
                        @if ($q->answered_at)
                            <span class="mx-pill mx-pill--answered">Answered</span>
                        @else
                            <span class="mx-pill mx-pill--waiting">Waiting</span>
                        @endif

                        @if ($q->is_hidden)
                            <span class="mx-pill mx-pill--hidden">Hidden</span>
                        @endif
                    </div>
                </div>

                <div class="mx-card-body">
                    <span class="mx-q-label">Question</span>
                    <p class="mx-question">{{ $q->question }}</p>

                    <label class="mx-a-label" for="mxAnswer{{ $q->id }}">Your answer</label>

                    <form method="POST"
                          id="mxAnswerForm{{ $q->id }}"
                          action="{{ route('mentor.webinars.questions.answer', [$webinar, $q]) }}">
                        @csrf

                        <textarea
                            id="mxAnswer{{ $q->id }}"
                            class="mx-textarea"
                            name="answer"
                            placeholder="Write your answer…"
                            maxlength="2000"
                            required>{{ old('answer', $q->answer) }}</textarea>
                    </form>
                </div>

                <div class="mx-card-foot">
                    <button type="submit" form="mxAnswerForm{{ $q->id }}" class="mx-btn">
                        <i class="fa-solid fa-paper-plane"></i>
                        {{ $q->answered_at ? 'Update answer' : 'Post answer' }}
                    </button>

                    <span class="mx-spacer"></span>

                    <form method="POST"
                          action="{{ route('mentor.webinars.questions.toggle', [$webinar, $q]) }}">
                        @csrf
                        <button type="submit" class="mx-btn">
                            <i class="fa-regular {{ $q->is_hidden ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                            {{ $q->is_hidden ? 'Unhide' : 'Hide' }}
                        </button>
                    </form>
                </div>

            </article>

        @empty

            <div class="mx-empty">
                <i class="fa-regular fa-comments"></i>
                <strong>No questions yet</strong>
                Questions from registered participants will appear here.
            </div>

        @endforelse

    </div>

    @if ($questions->isNotEmpty())
        <div class="mx-empty" id="mxQaNoResults" hidden>
            <i class="fa-solid fa-filter-circle-xmark"></i>
            <strong>No matching questions</strong>
            Try a different tab or search term.
        </div>
    @endif

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const list      = document.getElementById('mxQaList');
    const search    = document.getElementById('mxQaSearch');
    const tabs      = Array.from(document.querySelectorAll('#mxQaTabs .mx-tab'));
    const noResults = document.getElementById('mxQaNoResults');

    if (!list || !search || !tabs.length) {
        return;
    }

    const items = Array.from(list.querySelectorAll('[data-question]'));
    let activeFilter = 'all';

    function matchesFilter(item) {
        const answered = item.dataset.answered === '1';
        const hidden   = item.dataset.hidden === '1';

        switch (activeFilter) {
            case 'waiting':  return !answered && !hidden;
            case 'answered': return answered;
            case 'hidden':   return hidden;
            default:         return true;
        }
    }

    function applyFilters() {
        const q = (search.value || '').trim().toLowerCase();
        let visible = 0;

        items.forEach(function (item) {
            const text = (item.dataset.search || '').toLowerCase();
            const show = matchesFilter(item) && (!q || text.includes(q));

            item.hidden = !show;
            if (show) visible++;
        });

        if (noResults) {
            noResults.hidden = visible !== 0;
        }
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            activeFilter = this.dataset.filter;

            tabs.forEach(function (t) {
                const on = t === tab;
                t.classList.toggle('is-active', on);
                t.setAttribute('aria-selected', on ? 'true' : 'false');
            });

            applyFilters();
        });
    });

    search.addEventListener('input', applyFilters);

    applyFilters();
});
</script>
@endpush

@endsection