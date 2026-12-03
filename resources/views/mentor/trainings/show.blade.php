@extends('layouts.app')
@section('title', $training->title)

@push('styles')
<style>
:root{
    --tp-primary:#3376F2;
    --tp-primary-dark:#245FD0;
    --tp-primary-soft:#EEF4FF;
    --tp-purple:#7257E8;
    --tp-green:#20B77A;
    --tp-orange:#F5A623;
    --tp-red:#EF5350;
    --tp-text:#17213A;
    --tp-text-2:#344054;
    --tp-muted:#667085;
    --tp-light:#F7F9FC;
    --tp-border:#E6EAF0;
    --tp-radius:16px;
    --tp-shadow:0 8px 28px rgba(31,41,55,.055);
    --tp-shadow-hover:0 14px 36px rgba(51,118,242,.10);
}

.tp-page{
    width:100%;
    max-width:1320px;
    margin:0 auto;
    padding:24px 22px 48px;
    color:var(--tp-text);
}

.tp-hero{
    position:relative;
    min-height:390px;
    border:1px solid #DCE6F7;
    border-radius:24px;
    overflow:hidden;
    margin-bottom:22px;
    background:#17213A;
    box-shadow:0 12px 38px rgba(31,41,55,.10);
}

.tp-hero img{
    width:100%;
    height:390px;
    object-fit:cover;
    display:block;
}

.tp-hero-overlay{
    position:absolute;
    inset:0;
    background:
        linear-gradient(90deg,rgba(9,20,45,.92) 0%,rgba(15,35,75,.72) 42%,rgba(15,23,42,.18) 100%),
        linear-gradient(0deg,rgba(8,18,38,.88) 0%,rgba(8,18,38,.05) 65%);
}

.tp-hero-fallback{
    height:390px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:rgba(255,255,255,.25);
    font-size:78px;
    background:linear-gradient(135deg,#315FE8,#7257E8);
}

.tp-hero-top{
    position:absolute;
    top:20px;
    right:20px;
    z-index:3;
}

.tp-hero-content{
    position:absolute;
    left:0;
    right:0;
    bottom:0;
    z-index:2;
    padding:34px 38px;
    color:#fff;
    max-width:850px;
}

.tp-chips{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-bottom:15px;
}

.tp-chip{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:7px 12px;
    border-radius:999px;
    background:rgba(255,255,255,.13);
    border:1px solid rgba(255,255,255,.20);
    backdrop-filter:blur(10px);
    color:#fff;
    font-size:11.5px;
    font-weight:600;
}

.tp-hero h1{
    margin:0 0 9px;
    font-size:34px;
    line-height:1.16;
    font-weight:750;
    letter-spacing:-.5px;
    color:#fff;
}

.tp-hero p{
    max-width:760px;
    margin:0;
    color:rgba(255,255,255,.84);
    font-size:14px;
    line-height:1.7;
}

.tp-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) 340px;
    gap:22px;
    align-items:start;
}

.tp-side{
    position:sticky;
    top:20px;
}

.tp-card{
    position:relative;
    background:#fff;
    border:1px solid var(--tp-border);
    border-radius:var(--tp-radius);
    box-shadow:var(--tp-shadow);
    padding:22px;
    margin-bottom:18px;
    transition:border-color .2s ease,box-shadow .2s ease,transform .2s ease;
}

.tp-card:hover{
    border-color:#D9E2F2;
    box-shadow:var(--tp-shadow-hover);
}

.tp-card h5{
    display:flex;
    align-items:center;
    gap:9px;
    font-size:16px;
    font-weight:700;
    color:var(--tp-text);
    margin:0 0 16px;
}

.tp-card h5 i{
    width:34px;
    height:34px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    border-radius:10px;
    background:var(--tp-primary-soft);
    color:var(--tp-primary);
    font-size:15px;
}

.tp-desc{
    color:#475467;
    font-size:14px;
    line-height:1.8;
    white-space:pre-line;
    margin:0;
}

.tp-list{
    list-style:none;
    margin:0;
    padding:0;
    display:grid;
    gap:11px;
}

.tp-list.two-col{
    grid-template-columns:1fr 1fr;
    gap:12px 24px;
}

.tp-list li{
    display:flex;
    gap:10px;
    align-items:flex-start;
    padding:11px 12px;
    border:1px solid #EEF1F5;
    border-radius:11px;
    background:#FBFCFE;
    font-size:13.5px;
    color:#475467;
    line-height:1.55;
}

.tp-list li i{
    margin-top:2px;
    flex-shrink:0;
}

.tp-list.outcomes li i{color:var(--tp-green)}
.tp-list.reqs li i{color:var(--tp-primary)}

.tp-cur-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:12px;
    margin-bottom:16px;
}

.tp-cur-head h5{margin:0}

.tp-cur-meta{
    margin-top:4px;
    font-size:12px;
    color:var(--tp-muted);
}

.tp-cur-actions{
    display:flex;
    gap:4px;
    padding:4px;
    border:1px solid var(--tp-border);
    border-radius:9px;
    background:#F8FAFC;
}

.tp-cur-actions button{
    border:0;
    border-radius:7px;
    padding:6px 9px;
    color:var(--tp-primary);
    background:transparent;
    font-size:11.5px;
    font-weight:600;
    cursor:pointer;
}

.tp-cur-actions button:hover{
    background:#fff;
    box-shadow:0 1px 4px rgba(0,0,0,.06);
}

.tp-module{
    border:1px solid var(--tp-border);
    border-radius:13px;
    margin-bottom:11px;
    overflow:hidden;
    background:#fff;
    transition:box-shadow .2s ease,border-color .2s ease;
}

.tp-module[open]{
    border-color:#D6E2FA;
    box-shadow:0 5px 18px rgba(51,118,242,.07);
}

.tp-module summary{
    list-style:none;
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 15px;
    background:#FAFBFD;
    user-select:none;
}

.tp-module summary::-webkit-details-marker{display:none}
.tp-module summary:hover{background:#F5F8FF}
.tp-module[open] summary{
    background:linear-gradient(90deg,#EEF4FF,#F7F8FF);
    border-bottom:1px solid var(--tp-border);
}

.tp-mod-num{
    width:31px;
    height:31px;
    border-radius:9px;
    background:linear-gradient(135deg,#3376F2,#7257E8);
    color:#fff;
    font-weight:700;
    font-size:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.tp-mod-title{
    flex:1;
    font-weight:650;
    font-size:13.5px;
    color:var(--tp-text);
}

.tp-mod-count{
    font-size:11px;
    color:var(--tp-muted);
    white-space:nowrap;
}

.tp-chevron{
    color:#98A2B3;
    transition:transform .2s ease;
}

.tp-module[open] .tp-chevron{
    transform:rotate(180deg);
    color:var(--tp-primary);
}

.tp-sessions{
    padding:7px 16px 13px;
}

.tp-session{
    display:flex;
    gap:12px;
    padding:13px 0;
    border-bottom:1px dashed #E8ECF2;
}

.tp-session:last-child{border-bottom:0}

.tp-session-icon{
    width:31px;
    height:31px;
    border-radius:9px;
    background:#F1F4F8;
    color:#667085;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
    font-weight:700;
    flex-shrink:0;
}

.tp-session-title{
    font-weight:650;
    font-size:13.5px;
    color:var(--tp-text);
}

.tp-session-desc{
    font-size:12.5px;
    color:var(--tp-muted);
    margin:3px 0 7px;
    line-height:1.55;
}

.tp-badges{
    display:flex;
    gap:6px;
    flex-wrap:wrap;
}

.tp-file{
    font-size:11px;
    font-weight:650;
    padding:5px 9px;
    border-radius:7px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:5px;
}

.tp-file.video{
    background:#EEF4FF;
    color:var(--tp-primary);
}

.tp-file.pdf{
    background:#FFF1F2;
    color:#DC2626;
}

.tp-file:hover{
    transform:translateY(-1px);
    filter:brightness(.97);
}

.tp-info{
    display:flex;
    justify-content:space-between;
    gap:14px;
    padding:11px 0;
    border-bottom:1px solid #F0F2F5;
    font-size:12.5px;
}

.tp-info:last-child{border-bottom:0}

.tp-info span:first-child{
    color:var(--tp-muted);
    display:flex;
    align-items:center;
    gap:7px;
}

.tp-info span:first-child i{color:var(--tp-primary)}

.tp-info span:last-child{
    font-weight:650;
    color:var(--tp-text);
    text-align:right;
}

.tp-level{
    padding:4px 9px;
    border-radius:999px;
    font-size:10.5px;
    font-weight:700;
}

.tp-level.beginner{background:#DCFCE7;color:#166534}
.tp-level.intermediate{background:#FEF3C7;color:#92400E}
.tp-level.advanced{background:#FEE2E2;color:#991B1B}

.tp-res{
    display:flex;
    align-items:center;
    gap:10px;
    padding:11px 12px;
    border:1px solid var(--tp-border);
    border-radius:10px;
    margin-bottom:8px;
    text-decoration:none;
    color:var(--tp-text);
    font-size:12.5px;
    background:#FCFDFE;
    transition:.18s ease;
}

.tp-res:hover{
    background:#F5F8FF;
    border-color:#D7E3FA;
    transform:translateY(-1px);
}

.tp-res i:first-child{
    width:32px;
    height:32px;
    display:flex;
    align-items:center;
    justify-content:center;
    border-radius:8px;
    background:var(--tp-primary-soft);
    color:var(--tp-primary);
    font-size:15px;
}

.tp-res span{
    flex:1;
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
}

.tp-actions{
    display:grid;
    gap:9px;
}

.tp-actions .btn{
    min-height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    font-size:13px;
    font-weight:650;
    border-radius:9px;
    padding:9px 12px;
}

.tp-reject{
    border:1px solid #FECACA;
    border-left:4px solid #DC2626;
    background:#FFF7F7;
    border-radius:12px;
    padding:15px 17px;
    margin-bottom:20px;
    font-size:13.5px;
    color:#7F1D1D;
}

.tp-reject strong{
    display:block;
    margin-bottom:4px;
}

@media(max-width:1100px){
    .tp-grid{grid-template-columns:minmax(0,1fr) 300px}
    .tp-page{padding-left:16px;padding-right:16px}
}

@media(max-width:991px){
    .tp-grid{grid-template-columns:1fr}
    .tp-side{position:static;order:2}
    .tp-hero,.tp-hero img,.tp-hero-fallback{min-height:330px;height:330px}
    .tp-hero h1{font-size:27px}
}

@media(max-width:767px){
    .tp-page{padding:14px 11px 35px}
    .tp-hero,.tp-hero img,.tp-hero-fallback{min-height:300px;height:300px;border-radius:18px}
    .tp-hero-content{padding:23px 19px}
    .tp-hero-top{top:14px;right:14px}
    .tp-hero h1{font-size:23px}
    .tp-hero p{font-size:12.5px}
    .tp-chip{font-size:10.5px;padding:6px 9px}
    .tp-card{padding:17px;border-radius:13px}
    .tp-list.two-col{grid-template-columns:1fr}
    .tp-cur-head{align-items:flex-start}
    .tp-cur-actions{width:100%;justify-content:flex-end}
}

@media(max-width:480px){
    .tp-hero,.tp-hero img,.tp-hero-fallback{min-height:275px;height:275px}
    .tp-hero-content{padding:18px 15px}
    .tp-hero h1{font-size:20px}
    .tp-hero p{font-size:11.5px}
    .tp-chips{gap:5px;margin-bottom:10px}
    .tp-chip{font-size:9.5px;padding:5px 8px}
    .tp-card{padding:15px}
    .tp-card h5{font-size:14px}
    .tp-card h5 i{width:30px;height:30px}
    .tp-module summary{padding:12px}
    .tp-mod-title{font-size:12.5px}
    .tp-mod-count{display:none}
    .tp-sessions{padding-left:12px;padding-right:12px}
}

</style>
@endpush

@section('content')
@php
    $totalSessions = $training->modules->sum(fn ($m) => $m->sessions->count());
    $isLive        = in_array($training->training_type, ['live', 'hybrid']);
    $fmtDate       = fn ($d) => $d ? \Carbon\Carbon::parse($d)->format('d M Y') : null;
@endphp

<div class="tp-page">

    {{-- HERO --}}
    <div class="tp-hero">
        @if ($training->thumbnail)
            <img src="{{ tln_media_url($training->thumbnail) }}" alt="{{ $training->title }}">
        @else
            <div class="tp-hero-fallback"><i class="bi bi-mortarboard"></i></div>
        @endif
        <div class="tp-hero-overlay"></div>

        <div class="tp-hero-top">
            @include('partials.status-badge', ['status' => $training->status])
        </div>

        <div class="tp-hero-content">
            <div class="tp-chips">
                <span class="tp-chip"><i class="bi bi-tag"></i> {{ $training->category }}</span>
                <span class="tp-chip"><i class="bi bi-cpu"></i> {{ $training->technology }}</span>
                <span class="tp-chip"><i class="bi bi-broadcast"></i> {{ ucfirst($training->training_type) }}</span>
            </div>
            <h1>{{ $training->title }}</h1>
            <p>{{ $training->short_description }}</p>
        </div>
    </div>

    @if ($training->status === 'rejected' && $training->rejection_reason)
        <div class="tp-reject">
            <strong><i class="bi bi-exclamation-triangle"></i> Rejection reason:</strong>
            {{ $training->rejection_reason }}
        </div>
    @endif

    <div class="tp-grid">

        {{-- MAIN COLUMN --}}
        <div>

            <div class="tp-card tp-about-card">
                <h5><i class="bi bi-card-text"></i> About this training</h5>
                <p class="tp-desc">{{ $training->full_description }}</p>
            </div>

            @if ($training->outcomes->count())
                <div class="tp-card">
                    <h5><i class="bi bi-lightbulb"></i> What you'll learn</h5>
                    <ul class="tp-list outcomes two-col">
                        @foreach ($training->outcomes as $o)
                            <li><i class="bi bi-check-circle-fill"></i> <span>{{ $o->outcome }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($training->requirements->count())
                <div class="tp-card">
                    <h5><i class="bi bi-list-check"></i> Requirements</h5>
                    <ul class="tp-list reqs">
                        @foreach ($training->requirements as $r)
                            <li><i class="bi bi-dot fs-4" style="margin-top:-6px"></i> <span>{{ $r->requirement }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($training->modules->count())
                <div class="tp-card">
                    <div class="tp-cur-head">
                        <div>
                            <h5><i class="bi bi-diagram-3"></i> Curriculum</h5>
                            <div class="tp-cur-meta">
                                {{ $training->modules->count() }} {{ \Illuminate\Support\Str::plural('module', $training->modules->count()) }}
                                &bull; {{ $totalSessions }} {{ \Illuminate\Support\Str::plural('session', $totalSessions) }}
                            </div>
                        </div>
                        <div class="tp-cur-actions">
                            <button type="button" id="expand-all">Expand all</button>
                            <button type="button" id="collapse-all">Collapse all</button>
                        </div>
                    </div>

                    @foreach ($training->modules as $mi => $module)
                        <details class="tp-module" {{ $mi === 0 ? 'open' : '' }}>
                            <summary>
                                <span class="tp-mod-num">{{ $mi + 1 }}</span>
                                <span class="tp-mod-title">{{ $module->title }}</span>
                                <span class="tp-mod-count">{{ $module->sessions->count() }} {{ \Illuminate\Support\Str::plural('session', $module->sessions->count()) }}</span>
                                <i class="bi bi-chevron-down tp-chevron"></i>
                            </summary>

                            <div class="tp-sessions">
                                @forelse ($module->sessions as $si => $session)
                                    <div class="tp-session">
                                        <div class="tp-session-icon">{{ $si + 1 }}</div>
                                        <div>
                                            <div class="tp-session-title">{{ $session->title }}</div>
                                            @if ($session->description)
                                                <div class="tp-session-desc">{{ $session->description }}</div>
                                            @endif
                                            <div class="tp-badges">
                                                @if ($session->video_path)
                                                    <a class="tp-file video" target="_blank" href="{{ asset('storage/' . $session->video_path) }}">
                                                        <i class="bi bi-play-circle-fill"></i> Video
                                                    </a>
                                                @endif
                                                @if ($session->pdf_path)
                                                    <a class="tp-file pdf" target="_blank" href="{{ asset('storage/' . $session->pdf_path) }}">
                                                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-muted small py-2">No sessions added yet.</div>
                                @endforelse
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif

        </div>

        {{-- SIDEBAR --}}
        <div class="tp-side">

            <div class="tp-card">
                <h5><i class="bi bi-info-circle"></i> Training details</h5>

                <div class="tp-info">
                    <span><i class="bi bi-bar-chart"></i> Level</span>
                    <span><span class="tp-level {{ $training->level }}">{{ ucfirst($training->level) }}</span></span>
                </div>
                <div class="tp-info"><span><i class="bi bi-clock"></i> Duration</span><span>{{ $training->duration ?: '—' }}</span></div>
                <div class="tp-info"><span><i class="bi bi-collection-play"></i> Sessions</span><span>{{ $training->total_sessions ?: $totalSessions }}</span></div>
                <div class="tp-info"><span><i class="bi bi-hourglass-split"></i> Per session</span><span>{{ $training->session_duration ?: '—' }}</span></div>
                <div class="tp-info"><span><i class="bi bi-translate"></i> Language</span><span>{{ $training->language }}</span></div>
                <div class="tp-info"><span><i class="bi bi-people"></i> Max participants</span><span>{{ $training->max_participants ?? 'Unlimited' }}</span></div>

                @if ($training->start_date)
                    <div class="tp-info"><span><i class="bi bi-calendar-event"></i> Starts</span><span>{{ $fmtDate($training->start_date) }}</span></div>
                @endif
                @if ($training->end_date)
                    <div class="tp-info"><span><i class="bi bi-calendar-check"></i> Ends</span><span>{{ $fmtDate($training->end_date) }}</span></div>
                @endif

                <div class="tp-info">
                    <span><i class="bi bi-patch-check"></i> Certificate</span>
                    <span>{{ $training->certificate_enabled ? 'Included' : 'Not included' }}</span>
                </div>
            </div>

            @if ($isLive && ($training->platform || $training->meeting_link || $training->schedule))
                <div class="tp-card">
                    <h5><i class="bi bi-camera-video"></i> Live details</h5>
                    @if ($training->platform)
                        <div class="tp-info"><span>Platform</span><span>{{ $training->platform }}</span></div>
                    @endif
                    @if ($training->schedule)
                        <div class="tp-info"><span>Schedule</span><span>{{ $training->schedule }}</span></div>
                    @endif
                    @if ($training->meeting_link)
                        <a href="{{ $training->meeting_link }}" target="_blank" rel="noopener"
                           class="btn btn-sm btn-outline-primary w-100 mt-2">
                            <i class="bi bi-box-arrow-up-right"></i> Open meeting link
                        </a>
                    @endif
                </div>
            @endif

            @if ($training->resources->count())
                <div class="tp-card">
                    <h5><i class="bi bi-folder2-open"></i> Resources</h5>
                    @foreach ($training->resources as $resource)
                        <a class="tp-res" target="_blank" href="{{ asset('storage/' . $resource->file_path) }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>{{ $resource->title }}</span>
                            <i class="bi bi-download" style="font-size:14px"></i>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="tp-card">
                <div class="tp-actions">
                    <a href="{{ route('mentor.trainings.edit', $training) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i> Edit training
                    </a>

                    <form action="{{ route('mentor.trainings.destroy', $training) }}" method="POST"
                          onsubmit="return confirm('Delete this training? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="bi bi-trash"></i> Delete training
                        </button>
                    </form>
                    <a href="{{ route('mentor.trainings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to trainings
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modules = document.querySelectorAll('.tp-module');
    const setAll = open => modules.forEach(d => { d.open = open; });

    const expand   = document.getElementById('expand-all');
    const collapse = document.getElementById('collapse-all');
    if (expand)   expand.addEventListener('click',   () => setAll(true));
    if (collapse) collapse.addEventListener('click', () => setAll(false));
});
</script>
@endpush