{{-- resources/views/mentor/mock-interviews/index.blade.php --}}
@extends('layouts.app')

@section('content')
    @php
        $stats = $stats ?? [];
        $totalRequestsCount = (int) ($stats['total'] ?? $interviews->total());
        $pendingRequestsCount = (int) ($stats['pending'] ?? 0);
        $scheduledRequestsCount = (int) ($stats['scheduled'] ?? 0);
        $completedRequestsCount = (int) ($stats['completed'] ?? 0);
        $cancelledRequestsCount = (int) ($stats['cancelled'] ?? 0);
    @endphp
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover">
<div class="rr-page">
    <div class="container-fluid px-3 px-md-4 py-4">

        @if (session('success'))
            <div class="rr-alert success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif


        {{-- ===================== HERO ===================== --}}

        @php
            $heroInterviews = collect($interviews->items())->take(3);
        @endphp

        <section class="rr-hero mb-4">

            <div class="rr-hero-content">

                

                <span class="rr-hero-eyebrow">
                    <i class="fa-solid fa-camera"></i>
                    Interview Hub
                </span>

                <h1 class="rr-hero-title">
                    Manage Your <span class="blue">Mock Interviews</span>
                </h1>

                <p class="rr-hero-description">
                    Review requests from students, track upcoming sessions and keep on top
                    of completed and cancelled interviews in one place.
                </p>

                <div class="rr-hero-actions">
                    <a href="#interviews-list" class="rr-hero-btn">
                        <i class="fa-regular fa-eye"></i>
                        View Interviews
                    </a>
                </div>

                <div class="rr-hero-stats">

                    <div class="rr-mini-stat">
                        <div class="rr-mini-icon">
                            <i class="fa-solid fa-camera"></i>
                        </div>

                        <div>
                            <p class="rr-mini-value">{{ $totalRequestsCount }}</p>
                            <p class="rr-mini-label">Total Requests</p>
                        </div>
                    </div>

                    <div class="rr-mini-stat orange">
                        <div class="rr-mini-icon">
                            <i class="fa-regular fa-hourglass-half"></i>
                        </div>

                        <div>
                            <p class="rr-mini-value">{{ $pendingRequestsCount }}</p>
                            <p class="rr-mini-label">Pending</p>
                        </div>
                    </div>

                    <div class="rr-mini-stat green">
                        <div class="rr-mini-icon">
                            <i class="fa-regular fa-calendar-check"></i>
                        </div>

                        <div>
                            <p class="rr-mini-value">{{ $scheduledRequestsCount }}</p>
                            <p class="rr-mini-label">Scheduled</p>
                        </div>
                    </div>

                    <div class="rr-mini-stat green">
                        <div class="rr-mini-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <p class="rr-mini-value">{{ $completedRequestsCount }}</p>
                            <p class="rr-mini-label">Completed</p>
                        </div>
                    </div>

                    <div class="rr-mini-stat red">
                        <div class="rr-mini-icon"><i class="fa-solid fa-ban"></i></div>
                        <div>
                            <p class="rr-mini-value">{{ $cancelledRequestsCount }}</p>
                            <p class="rr-mini-label">Cancelled</p>
                        </div>
                    </div>

                </div>

            </div>


            <aside class="rr-hero-panel">

                <div class="rr-hero-panel-head">
                    <span>
                        <i class="fa-regular fa-calendar-check"></i>
                        Latest Requests
                    </span>
                    <small>Recent</small>
                </div>

                @forelse ($heroInterviews as $heroIndex => $heroInterview)

                    <a
                        href="{{ route('mentor.mock-interviews.show', $heroInterview) }}"
                        class="rr-hero-top-item"
                    >
                        <span class="rr-hero-rank">{{ $heroIndex + 1 }}</span>

                        <div class="rr-hero-top-text">
                            <p>{{ $heroInterview->student->name ?? 'Student' }}</p>
                            <small>
                                {{ $heroInterview->topic }}
                                ¡¤
                                {{ ucfirst($heroInterview->status) }}
                            </small>
                        </div>
                    </a>

                @empty

                    <p class="rr-hero-panel-empty">
                        No requests yet. Check back soon.
                    </p>

                @endforelse

            </aside>

        </section>


        {{-- ===================== TABS (centered) ===================== --}}
        @php
            $tabsList = [
                ['label' => 'All',       'status' => '',          'count' => $totalRequestsCount],
                ['label' => 'Pending',   'status' => 'pending',   'count' => $pendingRequestsCount],
                ['label' => 'Scheduled', 'status' => 'scheduled', 'count' => $scheduledRequestsCount],
                ['label' => 'Completed', 'status' => 'completed', 'count' => $completedRequestsCount],
                ['label' => 'Cancelled', 'status' => 'cancelled', 'count' => $cancelledRequestsCount],
            ];
            $tabBadge = [
                ''          => 'rr-badge-purple',
                'pending'   => 'rr-badge-orange',
                'scheduled' => 'rr-badge-blue',
                'completed' => 'rr-badge-green',
                'cancelled' => 'rr-badge-red',
            ];
        @endphp
        <div class="rr-tabbar mb-4">
            @foreach ($tabsList as $t)
                <a href="{{ route('mentor.mock-interviews.index', array_filter(['status' => $t['status'] ?: null])) }}"
                   class="rr-tab auto-filter-link {{ request('status', '') === $t['status'] ? 'rr-tab-active' : '' }}"
                       data-filter-status="{{ $t['status'] }}">
                    {{ $t['label'] }}
                    <span class="rr-pill {{ $tabBadge[$t['status']] ?? 'rr-badge-blue' }}">{{ $t['count'] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Mobile-friendly automatic filter --}}
        <div class="rr-mobile-filter-wrap">
            <label for="statusAutoFilter" class="rr-mobile-filter-label">
                <i class="fa-solid fa-filter"></i> Filter interviews
            </label>
            <select id="statusAutoFilter" class="rr-mobile-filter" aria-label="Filter mock interviews by status">
                @foreach ($tabsList as $t)
                    <option value="{{ $t['status'] }}" {{ request('status', '') === $t['status'] ? 'selected' : '' }}>
                        {{ $t['label'] }} ({{ $t['count'] }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ===================== MAIN GRID (left sidebar | list | right sidebar) ===================== --}}
        @php
            $totalCount     = $totalRequestsCount;
            $completedCount = $completedRequestsCount;
            $completionRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;
        @endphp
        <div class="rr-row tr-row">

            {{-- ---- LEFT SIDEBAR ---- --}}
            <div class="tr-col-left">

                {{-- Browse by status --}}
                <div class="card rr-card rr-side-card border-0 mb-4">
                    <div class="rr-side-card-accent"></div>
                    <div class="card-body">
                        <p class="rr-side-label mb-3"><i class="fa-solid fa-layer-group"></i> Browse by Status</p>

                        <ul class="list-unstyled mb-0 tr-nav-list">
                            @foreach ($tabsList as $t)
                                <li>
                                    <a href="{{ route('mentor.mock-interviews.index', array_filter(['status' => $t['status'] ?: null])) }}"
                                       class="tr-nav-link auto-filter-link {{ request('status', '') === $t['status'] ? 'active' : '' }}"
                                           data-filter-status="{{ $t['status'] }}">
                                        <span class="tr-nav-label">{{ $t['label'] }}</span>
                                        <span class="rr-pill {{ $tabBadge[$t['status']] ?? 'rr-badge-blue' }}">{{ $t['count'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                {{-- Progress --}}
                <div class="card rr-card rr-side-card border-0">
                    <div class="rr-side-card-accent"></div>
                    <div class="card-body">
                        <p class="rr-side-label mb-3"><i class="fa-solid fa-chart-line"></i> Interview Progress</p>

                        <div class="tr-progress-head">
                            <span>Completion rate</span>
                            <strong>{{ $completionRate }}%</strong>
                        </div>
                        <div class="tr-progress-bar">
                            <div class="tr-progress-fill" style="width: {{ $completionRate }}%;"></div>
                        </div>
                        <p class="small text-muted mb-0 mt-2">
                            {{ $completedCount }} of {{ $totalCount }} requests completed
                        </p>
                    </div>
                </div>

            </div>

            {{-- ---- MAIN COLUMN: Interview cards (each separate) ---- --}}
            <div class="rr-col-left tr-col-main" id="interviews-list">

                <div class="tr-list-heading">
                    <h2 class="h6 fw-semibold mb-0">Mock Interview Requests</h2>
                    <span class="rr-pill rr-badge-blue">{{ $interviews->total() }}</span>
                </div>

                @php
                    $iconPalette = ['rr-tag-0', 'rr-tag-1', 'rr-tag-2'];
                    $statusMap = [
                        'pending'   => ['label' => 'Pending',   'class' => 'rr-badge-orange'],
                        'scheduled' => ['label' => 'Scheduled', 'class' => 'rr-badge-blue'],
                        'completed' => ['label' => 'Completed', 'class' => 'rr-badge-green'],
                        'cancelled' => ['label' => 'Cancelled', 'class' => 'rr-badge-red'],
                    ];
                @endphp

                @forelse ($interviews as $index => $interview)
                    @php
                        $accent = $iconPalette[$index % count($iconPalette)];
                        $statusInfo = $statusMap[$interview->status] ?? ['label' => ucfirst($interview->status), 'class' => 'rr-badge-blue'];
                        $dateLabel = $interview->scheduled_at?->format('d M Y, h:i A')
                            ?? $interview->requested_at?->format('d M Y, h:i A');
                    @endphp

                    <div class="card rr-card border-0 tr-interview-card tr-training-item" role="button" tabindex="0"
                         onclick="window.location='{{ route('mentor.mock-interviews.show', $interview) }}'"
                         onkeydown="if(event.key==='Enter'){window.location='{{ route('mentor.mock-interviews.show', $interview) }}'}">

                        <div class="d-flex align-items-start gap-3">
                            <div class="tr-item-thumb tr-item-icon {{ $accent }} flex-shrink-0">
                                <i class="fa-solid fa-camera"></i>
                            </div>

                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <p class="fw-semibold mb-0 text-truncate">{{ $interview->student->name }}</p>
                                </div>
                                <p class="small text-muted mb-2 text-truncate">
                                    {{ $interview->topic }}
                                </p>
                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                    <span class="rr-pill {{ $statusInfo['class'] }}">{{ $statusInfo['label'] }}</span>
                                    @if ($dateLabel)
                                        <span class="small text-muted">
                                            <i class="fa-regular fa-clock me-1"></i>{{ $dateLabel }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="row-actions-wrap flex-shrink-0" onclick="event.stopPropagation()">
                                <a href="{{ route('mentor.mock-interviews.show', $interview) }}" class="row-actions-btn" aria-label="View">
                                    <i class="fa-regular fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card rr-card border-0">
                        <div class="text-center text-muted py-5">
                            No mock interview requests found.
                        </div>
                    </div>
                @endforelse

                @if ($interviews->hasPages())
                    <div class="text-center mt-3">
                        {{ $interviews->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>

            {{-- ---- RIGHT COLUMN: Sidebar ---- --}}
            <div class="tr-col-side">

                {{-- Quick Filters --}}
                <div class="card rr-card rr-side-card border-0 mb-4">
                    <div class="rr-side-card-accent"></div>
                    <div class="card-body">
                        <p class="rr-side-label mb-3"><i class="fa-solid fa-bolt"></i> Quick Filters</p>

                        <a href="{{ route('mentor.mock-interviews.index', ['status' => 'pending']) }}" class="tr-quick-action">
                            <span class="tr-qa-icon rr-tag-0"><i class="fa-regular fa-hourglass-half"></i></span>
                            <span class="tr-qa-text">
                                Pending Requests
                                <small>Respond and schedule new requests</small>
                            </span>
                        </a>
                        <a href="{{ route('mentor.mock-interviews.index', ['status' => 'scheduled']) }}" class="tr-quick-action">
                            <span class="tr-qa-icon rr-tag-1"><i class="fa-regular fa-calendar-check"></i></span>
                            <span class="tr-qa-text">
                                Upcoming Sessions
                                <small>See what's coming up next</small>
                            </span>
                        </a>
                    </div>
                </div>

                {{-- Tips --}}
                <div class="card rr-card rr-side-card border-0">
                    <div class="rr-side-card-accent"></div>
                    <div class="card-body">
                        <p class="rr-side-label mb-3"><i class="fa-regular fa-lightbulb"></i> Tips for Great Mock Interviews</p>
                        <ul class="tr-tips-list small text-muted mb-0">
                            <li>Respond to pending requests promptly</li>
                            <li>Confirm topic and format before scheduling</li>
                            <li>Send a reminder ahead of each session</li>
                            <li>Give actionable feedback after each interview</li>
                            <li>Mark sessions completed to keep records tidy</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
:root{
    --rr-primary:#3376F2;--rr-primary-dark:#245FD0;--rr-purple:#7257E8;
    --rr-green:#22B573;--rr-orange:#F5A623;--rr-red:#EF5350;
    --rr-bg:#F7F9FD;--rr-white:#fff;--rr-text:#17213A;--rr-text-dark:#1F2937;
    --rr-muted:#7B879A;--rr-light-muted:#9CA3AF;--rr-border:#E8EDF5;
    --rr-radius:13px;--rr-shadow:0 4px 15px rgba(35,61,105,.035);
}
html{scroll-behavior:smooth}
#interviews-list{scroll-margin-top:100px}
.rr-page{width:100%;min-height:100vh;background:var(--rr-bg);color:var(--rr-text);font-family:inherit;padding:0 28px 40px;font-size:15px;overflow-x:hidden}
.rr-page .container-fluid{width:100%;max-width:1700px;margin:0 auto;padding:16px 0 0!important}
.rr-alert{display:flex;align-items:center;gap:10px;padding:13px 17px;border-radius:10px;margin-bottom:16px;font-size:14px;font-weight:600;color:#16764C;background:#EAF9F1;border:1px solid #CBEEDC}

/* Hero */
.rr-hero{position:relative;overflow:hidden;display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,.7fr);gap:36px;align-items:center;padding:44px 46px;margin-bottom:20px;border-radius:22px;color:var(--rr-text);border:1px solid #DCE6F7;background:#fff;box-shadow:0 8px 26px rgba(51,118,242,.08)}
.rr-hero:after{content:"";position:absolute;width:400px;height:400px;right:-120px;top:-170px;border-radius:50%;background:rgba(143,180,255,.3);pointer-events:none}
.rr-hero-content,.rr-hero-panel{position:relative;z-index:2;min-width:0}
.rr-hero-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:6px 13px;margin-bottom:14px;border-radius:999px;background:#fff;border:1px solid #D6E3FB;color:var(--rr-primary);font-size:12px;font-weight:700;letter-spacing:.04em;text-transform:uppercase}
.rr-hero-title{margin:0;font-size:44px;line-height:1.12;font-weight:800;letter-spacing:-1px;color:#17213A}
.rr-hero-title .blue{background:linear-gradient(90deg,#3376F2,#7257E8);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;color:transparent}
.rr-hero-description{max-width:560px;margin:14px 0 22px;color:#6B7689;font-size:15px;line-height:1.7}
.rr-hero-actions{display:flex;flex-wrap:wrap;gap:12px;margin:0 0 22px}
.rr-hero-btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:15px 28px;border:none;border-radius:14px;background:#3376F2;color:#fff;font-size:16px;font-weight:700;line-height:1;text-decoration:none;box-shadow:0 10px 24px rgba(51,118,242,.35);transition:.15s}
.rr-hero-btn:hover{color:#fff;background:#245FD0;transform:translateY(-2px)}
.rr-hero-stats{display:flex;flex-wrap:wrap;gap:12px}
.rr-mini-stat{display:flex;align-items:center;gap:11px;min-width:150px;padding:11px 15px;border-radius:12px;background:#fff;border:1px solid #E3EAF6;box-shadow:0 5px 14px rgba(35,61,105,.05)}
.rr-mini-icon{width:36px;height:36px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:9px;background:#EEF4FF;color:var(--rr-primary);font-size:14px}
.rr-mini-stat.orange .rr-mini-icon{background:#FFF6E7;color:var(--rr-orange)}
.rr-mini-stat.green .rr-mini-icon{background:#EAF9F2;color:var(--rr-green)}
.rr-mini-stat.red .rr-mini-icon{background:#FFF0F2;color:var(--rr-red)}
.rr-mini-value{margin:0;font-size:21px;line-height:1;font-weight:800;color:#25304A}
.rr-mini-label{margin:4px 0 0;font-size:12px;color:#8993A4}
.rr-hero-panel{padding:18px;border-radius:16px;background:rgba(255,255,255,.85);border:1px solid #DCE6F7;box-shadow:0 10px 26px rgba(51,118,242,.12)}
.rr-hero-panel-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;font-size:14px;font-weight:700;color:#1F2937}
.rr-hero-panel-head i{color:var(--rr-orange);margin-right:7px}
.rr-hero-panel-head small{font-size:11px;font-weight:600;color:#8993A4}
.rr-hero-top-item{display:flex;align-items:center;gap:12px;padding:11px 12px;margin-top:8px;border-radius:11px;background:#F5F8FF;text-decoration:none;transition:.15s}
.rr-hero-top-item:hover{background:#E8F0FF;transform:translateX(3px)}
.rr-hero-rank{width:28px;height:28px;flex-shrink:0;display:flex;align-items:center;justify-content:center;border-radius:8px;background:linear-gradient(145deg,#5C8DFF,#7A5CF0);color:#fff;font-size:13px;font-weight:800}
.rr-hero-top-text{min-width:0}
.rr-hero-top-text p{margin:0;font-size:13px;font-weight:700;color:#1F2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.rr-hero-top-text small{display:block;margin-top:2px;font-size:11.5px;color:#8993A4}
.rr-hero-panel-empty{margin:0;padding:10px 0;font-size:12.5px;color:#8993A4}

/* Tabs + automatic mobile filter */
.rr-tabbar{width:100%;display:flex;align-items:center;justify-content:center;gap:30px;border-bottom:1px solid #DDE2EA;margin-bottom:10px;padding:0 2px;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none}
.rr-tabbar::-webkit-scrollbar{display:none}
.rr-tab{display:inline-flex;align-items:center;gap:10px;padding:12px 2px 11px;color:#667085;font-size:15px;font-weight:600;text-decoration:none;border-bottom:2px solid transparent;white-space:nowrap;min-height:44px}
.rr-tab:hover{color:var(--rr-primary)}
.rr-tab-active{color:var(--rr-primary);font-weight:700;border-bottom-color:var(--rr-primary)}
.rr-pill{display:inline-flex;align-items:center;justify-content:center;min-width:24px;height:23px;padding:0 8px;border-radius:999px;font-size:12px;font-weight:700}
.rr-badge-blue{background:#EEF4FF;color:var(--rr-primary)}
.rr-badge-orange{background:#FFF6E7;color:var(--rr-orange)}
.rr-badge-green{background:#EAF9F2;color:var(--rr-green)}
.rr-badge-purple{background:#F3EFFF;color:var(--rr-purple)}
.rr-badge-red{background:#FFF0F2;color:var(--rr-red)}
.rr-mobile-filter-wrap{display:none}

/* Main 3-column layout */
.rr-row,.tr-row{display:grid;grid-template-columns:260px minmax(0,1fr) 340px;gap:20px;width:100%;align-items:start}
.tr-col-left,.tr-col-main,.tr-col-side{width:100%;min-width:0}
.tr-col-main{min-height:520px}
.tr-col-side>.card:not(:last-child),.tr-col-left>.card:not(:last-child){margin-bottom:18px!important}
@media(min-width:992px){.tr-col-left,.tr-col-side{position:sticky;top:90px;align-self:start}}

/* Cards */
.rr-card{background:#fff;border:1px solid var(--rr-border)!important;border-radius:var(--rr-radius);box-shadow:var(--rr-shadow);overflow:hidden}
.rr-side-card{width:100%;position:relative;overflow:hidden}
.rr-side-card-accent{height:3px;width:100%;background:var(--rr-primary)}
.rr-side-card .card-body{padding:18px!important}
.rr-side-label{display:flex;align-items:center;gap:8px;color:#374151;font-size:13px;font-weight:700;margin-bottom:15px!important}
.rr-side-label i{color:var(--rr-primary)}
.tr-nav-list li{margin-bottom:6px}
.tr-nav-list li:last-child{margin-bottom:0}
.tr-nav-link{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px;border-radius:10px;text-decoration:none;color:#374151;font-size:13.5px;font-weight:600;transition:.15s;min-height:42px}
.tr-nav-link:hover{background:#F8FAFF;color:var(--rr-primary)}
.tr-nav-link.active{background:#EEF4FF;color:var(--rr-primary);font-weight:700}
.tr-progress-head{display:flex;align-items:center;justify-content:space-between;font-size:13px;color:#374151;font-weight:600;margin-bottom:8px}
.tr-progress-head strong{color:#1F2937;font-weight:800}
.tr-progress-bar{width:100%;height:8px;border-radius:999px;background:#EEF2F9;overflow:hidden}
.tr-progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#3376F2,#7257E8)}
.tr-list-heading{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:2px 4px 14px}
.tr-list-heading h2{font-size:17px!important;color:#1F2937;font-weight:700!important}
.tr-interview-card{margin-bottom:14px}
.tr-training-item{padding:16px!important;transition:.15s;background:#fff;cursor:pointer}
.tr-training-item:hover{background:#F8FAFF;box-shadow:0 8px 22px rgba(35,61,105,.08);transform:translateY(-1px)}
.tr-training-item .fw-semibold{font-size:15px;color:#1F2937}
.tr-training-item .small{font-size:13px}
.tr-item-thumb,.tr-item-icon{width:56px;height:56px;object-fit:cover}
.tr-item-icon{display:flex;align-items:center;justify-content:center;border-radius:10px;font-size:20px}
.rr-tag-0{background:#EEF4FF;color:var(--rr-primary)}
.rr-tag-1{background:#EAF9F2;color:var(--rr-green)}
.rr-tag-2{background:#F3EFFF;color:var(--rr-purple)}
.row-actions-wrap{position:relative}
.row-actions-btn{width:34px;height:34px;border:none;background:#F3F4F6;border-radius:8px;color:#6B7280;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;text-decoration:none}
.row-actions-btn:hover{background:#EEF4FF;color:var(--rr-primary)}
.tr-quick-action{display:flex;align-items:center;gap:12px;padding:12px;border-radius:10px;text-decoration:none;margin-bottom:8px;transition:.15s;min-height:56px}
.tr-quick-action:last-child{margin-bottom:0}
.tr-quick-action:hover{background:#F8FAFF}
.tr-qa-icon{width:36px;height:36px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0}
.tr-qa-text{display:flex;flex-direction:column;font-size:13px;font-weight:600;color:#1F2937}
.tr-qa-text small{font-size:11.5px;font-weight:400;color:#6B7280}
.tr-tips-list{padding-left:18px;margin:0;line-height:1.7}
/* Pagination - separate blue square buttons */
.tr-col-main .pagination{
    display:flex;
    align-items:center;
    justify-content:center;
    flex-wrap:wrap;
    gap:7px;
    margin:16px 0 10px;
}
.tr-col-main .pagination .page-item{
    margin:0;
}
.tr-col-main .pagination .page-link{
    width:36px;
    height:36px;
    padding:0;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    margin:0 !important;
    border:1px solid var(--rr-primary) !important;
    border-radius:9px !important;
    background:#fff !important;
    color:var(--rr-primary) !important;
    font-size:14px;
    font-weight:600;
    line-height:1;
    text-decoration:none;
    box-shadow:none;
    transition:background .15s ease,border-color .15s ease,color .15s ease;
}
.tr-col-main .pagination .page-link:hover{
    background:#EEF4FF !important;
    border-color:var(--rr-primary) !important;
    color:var(--rr-primary-dark) !important;
}
.tr-col-main .pagination .page-item.active .page-link{
    background:var(--rr-primary) !important;
    border-color:var(--rr-primary) !important;
    color:#fff !important;
    box-shadow:0 5px 12px rgba(51,118,242,.18);
}
.tr-col-main .pagination .page-item.disabled .page-link{
    background:#fff !important;
    border-color:#E3EAF6 !important;
    color:#C9D6EC !important;
    opacity:1;
    cursor:not-allowed;
}
.tr-col-main .pagination .page-link svg{
    width:16px;
    height:16px;
}
.tr-col-main .pagination .page-link:focus{
    box-shadow:0 0 0 3px rgba(51,118,242,.12);
    outline:0;
}
@media(max-width:767px){
    .tr-col-main .pagination{gap:6px}
    .tr-col-main .pagination .page-link{
        width:32px;
        height:32px;
        border-radius:7px !important;
        font-size:12px;
    }
}

/* Responsive */
@media(min-width:1500px){
    .rr-row{grid-template-columns:280px minmax(0,1fr) 380px;gap:24px}
    .rr-hero-title{font-size:48px}
}
@media(max-width:1200px){
    .rr-page{padding-left:20px;padding-right:20px}
    .rr-row{grid-template-columns:220px minmax(0,1fr) 280px;gap:16px}
    .rr-hero{padding:36px 34px;gap:26px}
    .rr-hero-title{font-size:36px}
}
@media(max-width:991px){
    .rr-page{padding-left:14px;padding-right:14px}
    .rr-row,.tr-row{grid-template-columns:1fr;gap:14px}
    .tr-col-main{order:1;min-height:0}
    .tr-col-left{order:2}
    .tr-col-side{order:3}
    .tr-col-left,.tr-col-side{position:static}
    .rr-hero{grid-template-columns:1fr;padding:30px 26px}
    .rr-hero-description{max-width:100%}
}
@media(max-width:767px){
    .rr-page{font-size:14px;padding:0 10px 24px}
    .rr-page .container-fluid{padding-top:10px!important}
    .rr-hero{padding:22px 16px;border-radius:17px;margin-bottom:13px}
    .rr-hero-title{font-size:28px;letter-spacing:-.5px}
    .rr-hero-description{font-size:13px;line-height:1.55;margin:11px 0 17px}
    .rr-hero-actions{margin-bottom:16px}
    .rr-hero-btn{width:100%;min-height:46px;padding:12px 16px;font-size:14px}
    .rr-hero-stats{display:grid;grid-template-columns:1fr;gap:8px}
    .rr-mini-stat{min-width:0;width:100%;padding:10px 12px}
    .rr-hero-panel{display:none}
    .rr-tabbar{gap:18px;justify-content:flex-start;margin-bottom:8px}
    .rr-tab{font-size:13px;gap:7px;padding:10px 2px 9px}
    .rr-pill{font-size:11px;min-width:22px;height:21px;padding:0 7px}
    .rr-mobile-filter-wrap{display:block;background:#fff;border:1px solid var(--rr-border);border-radius:11px;padding:10px;margin:0 0 13px}
    .rr-mobile-filter-label{display:block;font-size:11px;font-weight:700;color:#4B5563;margin:0 0 5px}
    .rr-mobile-filter{display:block;width:100%;min-height:44px;border:1px solid #DDE3EC;border-radius:8px;background:#fff;padding:8px 10px;font-size:16px!important;color:#1F2937}
    .tr-list-heading{padding:1px 2px 10px}
    .tr-list-heading h2{font-size:15px!important}
    .tr-training-item{padding:12px!important}
    .tr-training-item .fw-semibold{font-size:14px}
    .tr-training-item .small{font-size:12px}
    .tr-item-thumb,.tr-item-icon{width:44px;height:44px}
    .tr-training-item>.d-flex{gap:9px!important}
    .tr-training-item .d-flex.justify-content-between{flex-wrap:wrap}
    .tr-training-item .row-actions-wrap{margin-left:auto}
    .rr-side-card .card-body{padding:13px!important}
    .tr-nav-link{font-size:13px;min-height:44px}
    .tr-quick-action{padding:10px}
}

/* iPhone / iOS Safari: 16px controls prevent automatic focus zoom. */
@supports (-webkit-touch-callout:none){
    .rr-page input,
    .rr-page select,
    .rr-page textarea,
    .rr-page button{
        font-size:16px!important;
    }
    .rr-page input[type="checkbox"],
    .rr-page input[type="radio"]{font-size:initial!important}
}
@media(max-width:480px){
    .rr-page{padding-left:7px;padding-right:7px}
    .rr-hero{padding:19px 13px;border-radius:15px}
    .rr-hero-title{font-size:23px}
    .rr-hero-description{font-size:12.5px}
    .rr-mini-value{font-size:19px}
    .rr-mini-label{font-size:11px}
    .rr-tab{font-size:12px}
    .tr-training-item{padding:11px!important}
    .tr-item-thumb,.tr-item-icon{width:40px;height:40px;font-size:15px}
}
@media(max-width:380px){
    .rr-hero-title{font-size:21px}
    .rr-tabbar{gap:14px}
}
@media(pointer:coarse){
    .rr-page a,.rr-page button,.rr-page select,.rr-page input,.rr-page textarea{touch-action:manipulation}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterSelect = document.getElementById('statusAutoFilter');

    // Mobile filter: changes are applied immediately.
    if (filterSelect) {
        filterSelect.addEventListener('change', function () {
            const url = new URL(window.location.href);
            if (this.value) {
                url.searchParams.set('status', this.value);
            } else {
                url.searchParams.delete('status');
            }
            url.searchParams.delete('page');
            window.location.assign(url.toString());
        });
    }

    // Desktop/mobile tabs and sidebar status links also apply immediately.
    document.querySelectorAll('.auto-filter-link').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();

            const status = this.dataset.filterStatus || '';
            const url = new URL(window.location.href);

            if (status) {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }

            // Start from page 1 after changing a filter.
            url.searchParams.delete('page');

            window.location.assign(url.toString());
        });
    });

    // Keep the active filter visible on small horizontal tab bars.
    const activeTab = document.querySelector('.rr-tab-active');
    if (activeTab && window.matchMedia('(max-width: 767px)').matches) {
        activeTab.scrollIntoView({behavior:'smooth', block:'nearest', inline:'center'});
    }
});
</script>

@endsection