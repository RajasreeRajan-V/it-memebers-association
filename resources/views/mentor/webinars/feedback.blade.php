@extends('layouts.app')

@section('title', 'Feedback — ' . $webinar->title)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/mentor-theme.css') }}">

<style>
.mx {
    --mx-primary:#2f6fed; --mx-primary-dark:#1f5bd6; --mx-primary-soft:#eff4ff; --mx-primary-ring:rgba(47,111,237,.18);
    --mx-text:#111827; --mx-text-2:#374151; --mx-muted:#6b7280;
    --mx-border:#e5e7eb; --mx-border-soft:#f3f4f6;
    --mx-surface:#fff; --mx-subtle:#f9fafb;
    --mx-star:#f59e0b;
    --mx-radius:14px; --mx-radius-sm:10px;
    --mx-shadow:0 1px 2px rgba(17,24,39,.05);

    color:var(--mx-text); width:100%; max-width:1080px; margin:0 auto; padding:28px 24px 64px;
}
.mx *, .mx *::before, .mx *::after { box-sizing:border-box; min-width:0; }
.mx a { text-decoration:none; }
.mx [hidden] { display:none !important; }

/* ---------- Buttons ---------- */
.mx-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; height:40px; padding:0 16px;
          border-radius:var(--mx-radius-sm); font-size:.85rem; font-weight:600; line-height:1; white-space:nowrap;
          border:1px solid var(--mx-primary); background:var(--mx-primary); color:#fff; cursor:pointer;
          box-shadow:0 1px 2px rgba(47,111,237,.3); transition:background .15s, border-color .15s; }
.mx-btn i { font-size:.8rem; }
.mx-btn:hover { background:var(--mx-primary-dark); border-color:var(--mx-primary-dark); color:#fff; }
.mx-btn:focus-visible { outline:2px solid var(--mx-primary); outline-offset:2px; }

/* ---------- Top bar ---------- */
.mx-topbar { display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap; margin-bottom:20px; }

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
.mx-stat-icon--amber  { background:#fffbeb; color:#d97706; }
.mx-stat-icon--blue   { background:#eff4ff; color:#2f6fed; }
.mx-stat-icon--green  { background:#ecfdf5; color:#059669; }
.mx-stat-icon--purple { background:#f5f3ff; color:#7c3aed; }
.mx-stat-value { display:block; font-size:1.55rem; font-weight:800; line-height:1.1; letter-spacing:-.02em; }
.mx-stat-label { display:block; margin-top:4px; color:var(--mx-muted); font-size:.8rem; font-weight:500; }

/* ---------- Cards ---------- */
.mx-card { background:var(--mx-surface); border:1px solid var(--mx-border); border-radius:var(--mx-radius);
           box-shadow:var(--mx-shadow); margin-bottom:20px; overflow:hidden; }
.mx-card-head { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:22px 28px; }
.mx-card-title { display:flex; align-items:center; gap:12px; }
.mx-card-title h3 { margin:0; font-size:1.05rem; font-weight:700; }
.mx-count-badge { padding:3px 11px; border-radius:99px; background:var(--mx-primary-soft); color:var(--mx-primary);
                  font-size:.74rem; font-weight:700; }

/* ---------- Rating summary ---------- */
.mx-summary { display:grid; grid-template-columns:260px minmax(0,1fr); }
.mx-score { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:32px 24px;
            border-right:1px solid var(--mx-border); text-align:center; background:var(--mx-subtle); }
.mx-score-num { font-size:3.2rem; font-weight:800; line-height:1; letter-spacing:-.04em; }
.mx-stars { margin:12px 0 6px; color:var(--mx-star); font-size:1.2rem; letter-spacing:2px; line-height:1; white-space:nowrap; }
.mx-stars .off, .mx-review-stars .off { color:#d9dee7; }
.mx-count { color:var(--mx-muted); font-size:.82rem; }

.mx-spread { padding:28px 32px; }
.mx-spread-title { margin:0 0 18px; font-size:.92rem; font-weight:700; color:var(--mx-text-2); }
.mx-bar { display:grid; grid-template-columns:44px minmax(0,1fr) 36px; align-items:center; gap:14px; margin-bottom:12px; }
.mx-bar:last-child { margin-bottom:0; }
.mx-bar-label { color:var(--mx-text-2); font-size:.82rem; font-weight:600; white-space:nowrap; }
.mx-bar-track { height:8px; background:#eef1f5; border-radius:99px; overflow:hidden; }
.mx-bar-fill { height:100%; background:var(--mx-star); border-radius:99px; transition:width .3s ease; }
.mx-bar-n { color:var(--mx-muted); font-size:.82rem; text-align:right; font-variant-numeric:tabular-nums; }

/* ---------- Toolbar ---------- */
.mx-toolbar { display:flex; align-items:center; gap:12px; flex-wrap:wrap; padding:14px 28px;
              background:var(--mx-subtle); border-top:1px solid var(--mx-border); border-bottom:1px solid var(--mx-border); }
.mx-search { position:relative; flex:1 1 280px; }
.mx-search i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#9ca3af; font-size:.85rem; pointer-events:none; }
.mx-filter-control { width:100%; height:40px; padding:0 14px; border:1px solid var(--mx-border); border-radius:var(--mx-radius-sm);
                     background:#fff; color:var(--mx-text); font:inherit; font-size:.88rem; outline:none;
                     transition:border-color .15s, box-shadow .15s; }
.mx-search .mx-filter-control { padding-left:40px; }
.mx-filter-control::placeholder { color:#9ca3af; }
.mx-filter-control:focus { border-color:var(--mx-primary); box-shadow:0 0 0 4px var(--mx-primary-ring); }
select.mx-filter-control { appearance:none; -webkit-appearance:none; padding-right:36px; cursor:pointer;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 14px center; }
.mx-select { flex:0 1 190px; }
.mx-filter-status { color:var(--mx-muted); font-size:.8rem; }

/* ---------- Review list ---------- */
.mx-review { padding:22px 28px; border-bottom:1px solid var(--mx-border-soft); transition:background .15s; }
.mx-review:last-child { border-bottom:0; }
.mx-review:hover { background:#fafbff; }
.mx-review-top { display:flex; align-items:center; justify-content:space-between; gap:16px; }
.mx-person { display:flex; align-items:center; gap:14px; }
.mx-avatar { width:42px; height:42px; border-radius:50%; background:var(--mx-primary-soft); color:var(--mx-primary);
             display:inline-flex; align-items:center; justify-content:center; font-weight:800; font-size:.95rem; flex-shrink:0; }
.mx-name { font-weight:600; line-height:1.3; overflow-wrap:anywhere; }
.mx-email { color:var(--mx-muted); font-size:.82rem; margin-top:3px; overflow-wrap:anywhere; }

.mx-review-meta { display:flex; flex-direction:column; align-items:flex-end; gap:4px; flex-shrink:0; }
.mx-review-stars { color:var(--mx-star); font-size:1rem; letter-spacing:1.5px; white-space:nowrap; line-height:1; }
.mx-date { display:inline-flex; align-items:center; gap:6px; color:#9ca3af; font-size:.76rem; white-space:nowrap; }

.mx-review-text { margin:14px 0 0 56px; max-width:78ch; color:var(--mx-text-2); font-size:.9rem; line-height:1.7; overflow-wrap:anywhere; }
.mx-review-text.is-empty { color:#9ca3af; font-style:italic; }

/* ---------- Empty ---------- */
.mx-empty { padding:64px 20px; text-align:center; color:var(--mx-muted); font-size:.9rem; }
.mx-empty i { font-size:2.2rem; color:#d1d5db; display:block; margin-bottom:14px; }
.mx-empty strong { display:block; color:var(--mx-text); margin-bottom:6px; font-size:1rem; }

/* ---------- Responsive ---------- */
html { -webkit-text-size-adjust:100%; text-size-adjust:100%; }

@media (max-width: 991px) {
    .mx { padding:22px 16px 48px; }
    .mx-stats { grid-template-columns:repeat(2,1fr); }
    .mx-stat:nth-child(2) { border-right:0; }
    .mx-stat:nth-child(-n+2) { border-bottom:1px solid var(--mx-border); }
    .mx-summary { grid-template-columns:220px minmax(0,1fr); }
    .mx-spread { padding:24px; }
    .mx-card-head, .mx-toolbar, .mx-review { padding-left:20px; padding-right:20px; }
    .mx-review-text { margin-left:56px; }
}

@media (max-width: 700px) {
    .mx-hero { padding:22px 20px 22px 24px; }
    .mx-title { font-size:1.35rem; }
    .mx-topbar .mx-btn { flex:1 1 auto; height:44px; }
    .mx-summary { grid-template-columns:1fr; }
    .mx-score { border-right:0; border-bottom:1px solid var(--mx-border); padding:26px 20px; }
    .mx-score-num { font-size:2.8rem; }
    .mx-spread { padding:22px 20px; }
    .mx-select { flex:1 1 calc(50% - 6px); }
    .mx-toolbar .mx-btn { flex:1 1 calc(50% - 6px); height:44px; }
}

@media (max-width: 575px) {
    .mx { padding:14px 10px 40px; }
    .mx-stats { grid-template-columns:1fr; }
    .mx-stat { border-right:0 !important; border-bottom:1px solid var(--mx-border); padding:16px 20px; }
    .mx-stat:last-child { border-bottom:0; }
    .mx-select, .mx-toolbar .mx-btn { flex:1 1 100%; }
    .mx-review { padding:18px 16px; }
    .mx-review-top { flex-direction:column; align-items:flex-start; gap:12px; }
    .mx-review-meta { flex-direction:row; align-items:center; justify-content:space-between; width:100%; }
    .mx-review-text { margin-left:0; }
    .mx-bar { grid-template-columns:40px minmax(0,1fr) 30px; gap:10px; }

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
    $positive = (int) ($spread[5] ?? 0) + (int) ($spread[4] ?? 0);
    $positivePct = $count ? round(($positive / $count) * 100) : null;
    $writtenCount = $feedbacks->filter(fn ($f) => filled($f->review))->count();
@endphp

<div class="mentor-shell mx">

    {{-- Top bar --}}
    <div class="mx-topbar">
        <a href="{{ url('mentor/mentor/webinars') }}" class="mx-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to webinars
        </a>

        <a href="{{ route('mentor.webinars.attendance', $webinar) }}" class="mx-btn">
            <i class="fa-solid fa-clipboard-check"></i> Attendance
        </a>
    </div>

    {{-- Hero --}}
    <div class="mx-hero">
        <span class="mx-eyebrow"><i class="fa-solid fa-star"></i> Student feedback</span>
        <h1 class="mx-title">{{ $webinar->title }}</h1>
        <p class="mx-sub">Student feedback, ratings and reviews from attendees.</p>
    </div>

    {{-- Stats strip --}}
    <div class="mx-stats">
        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--amber"><i class="fa-solid fa-star"></i></span>
            <div>
                <span class="mx-stat-value">{{ $count ? $average : '—' }}</span>
                <span class="mx-stat-label">Average rating</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--blue"><i class="fa-solid fa-comments"></i></span>
            <div>
                <span class="mx-stat-value">{{ $count }}</span>
                <span class="mx-stat-label">Total {{ \Illuminate\Support\Str::plural('review', $count) }}</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--green"><i class="fa-solid fa-thumbs-up"></i></span>
            <div>
                <span class="mx-stat-value">{{ $positivePct !== null ? $positivePct . '%' : '—' }}</span>
                <span class="mx-stat-label">Positive (4–5 stars)</span>
            </div>
        </div>

        <div class="mx-stat">
            <span class="mx-stat-icon mx-stat-icon--purple"><i class="fa-solid fa-pen-to-square"></i></span>
            <div>
                <span class="mx-stat-value">{{ $writtenCount }}</span>
                <span class="mx-stat-label">Written reviews</span>
            </div>
        </div>
    </div>

    {{-- Rating summary --}}
    <div class="mx-card mx-summary">

        <div class="mx-score">
            <div class="mx-score-num">{{ $count ? $average : '—' }}</div>

            <div class="mx-stars" aria-label="Average rating {{ $count ? $average : 'not available' }} out of 5">
                @for($i = 1; $i <= 5; $i++)
                    <span class="{{ $i <= round($average) ? '' : 'off' }}">★</span>
                @endfor
            </div>

            <div class="mx-count">
                Based on {{ $count }} {{ \Illuminate\Support\Str::plural('review', $count) }}
            </div>
        </div>

        <div class="mx-spread">
            <h4 class="mx-spread-title">Rating distribution</h4>

            @foreach($spread as $star => $n)
                <div class="mx-bar">
                    <span class="mx-bar-label">{{ $star }} ★</span>

                    <div class="mx-bar-track">
                        <div class="mx-bar-fill" style="width:{{ $count ? ($n / $count) * 100 : 0 }}%;"></div>
                    </div>

                    <span class="mx-bar-n">{{ $n }}</span>
                </div>
            @endforeach
        </div>

    </div>

    {{-- Reviews --}}
    <div class="mx-card">

        <div class="mx-card-head">
            <div class="mx-card-title">
                <h3>Student reviews</h3>
                <span class="mx-count-badge">{{ $feedbacks->count() }} total</span>
            </div>
        </div>

        @if($feedbacks->isNotEmpty())
            <div class="mx-toolbar" role="search" aria-label="Filter feedback">
                <div class="mx-search">
                    <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    <input
                        type="search"
                        id="mxReviewSearch"
                        class="mx-filter-control"
                        placeholder="Search by name, email or review"
                        aria-label="Search reviews"
                        autocomplete="off">
                </div>

                <div class="mx-select">
                    <select id="mxRatingFilter" class="mx-filter-control" aria-label="Filter by rating">
                        <option value="all">All ratings</option>
                        <option value="5">5 stars</option>
                        <option value="4">4 stars</option>
                        <option value="3">3 stars</option>
                        <option value="2">2 stars</option>
                        <option value="1">1 star</option>
                    </select>
                </div>

                <button type="button" class="mx-btn" id="mxResetReviewFilters">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>

                <span class="mx-filter-status" id="mxFilterStatus" aria-live="polite"></span>
            </div>
        @endif

        <div id="mxReviewList">

            @forelse($feedbacks as $fb)

                @php
                    $reg  = $students[$fb->student_id] ?? null;
                    $name = $reg->student->name ?? 'Student';
                @endphp

                <article
                    class="mx-review"
                    data-review
                    data-rating="{{ (int) $fb->rating }}"
                    data-search="{{ strtolower(trim(
                        ($name ?? '') . ' ' .
                        ($reg->student->email ?? '') . ' ' .
                        ($fb->review ?? '')
                    )) }}">

                    <div class="mx-review-top">

                        <div class="mx-person">
                            <span class="mx-avatar">{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</span>

                            <div>
                                <div class="mx-name">{{ $name }}</div>

                                @if(!empty($reg->student->email))
                                    <div class="mx-email">{{ $reg->student->email }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="mx-review-meta">
                            <div class="mx-review-stars" aria-label="{{ $fb->rating }} out of 5">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="{{ $i <= $fb->rating ? '' : 'off' }}">★</span>
                                @endfor
                            </div>

                            <span class="mx-date">
                                <i class="fa-regular fa-calendar"></i>
                                {{ $fb->created_at?->format('d M Y, h:i A') }}
                            </span>
                        </div>

                    </div>

                    <p class="mx-review-text {{ $fb->review ? '' : 'is-empty' }}">
                        {{ $fb->review ?: 'No written review.' }}
                    </p>

                </article>

            @empty

                <div class="mx-empty">
                    <i class="fa-regular fa-star"></i>
                    <strong>No feedback yet</strong>
                    Students can leave a review once you mark them as Attended.
                </div>

            @endforelse

        </div>

        @if($feedbacks->isNotEmpty())
            <div id="mxNoFilteredReviews" class="mx-empty" hidden>
                <i class="fa-solid fa-filter-circle-xmark"></i>
                <strong>No matching reviews</strong>
                Try changing the search text or rating filter.
            </div>
        @endif

    </div>

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const search    = document.getElementById('mxReviewSearch');
    const rating    = document.getElementById('mxRatingFilter');
    const reset     = document.getElementById('mxResetReviewFilters');
    const list      = document.getElementById('mxReviewList');
    const status    = document.getElementById('mxFilterStatus');
    const noResults = document.getElementById('mxNoFilteredReviews');

    if (!search || !rating || !list) {
        return;
    }

    const reviews = Array.from(list.querySelectorAll('[data-review]'));

    function applyReviewFilters() {
        const query = (search.value || '').trim().toLowerCase();
        const selectedRating = rating.value;
        let visible = 0;

        reviews.forEach(function (review) {
            const text = (review.dataset.search || review.textContent || '').toLowerCase();
            const reviewRating = review.dataset.rating || '';

            const show = (!query || text.includes(query))
                      && (selectedRating === 'all' || reviewRating === selectedRating);

            review.hidden = !show;
            if (show) visible++;
        });

        if (noResults) {
            noResults.hidden = visible !== 0;
        }

        if (status) {
            const hasFilter = query !== '' || selectedRating !== 'all';
            status.textContent = hasFilter
                ? visible + ' of ' + reviews.length + ' shown'
                : '';
        }
    }

    search.addEventListener('input', applyReviewFilters);
    rating.addEventListener('change', applyReviewFilters);

    if (reset) {
        reset.addEventListener('click', function () {
            search.value = '';
            rating.value = 'all';
            applyReviewFilters();
            search.focus();
        });
    }

    applyReviewFilters();
});
</script>
@endpush

@endsection