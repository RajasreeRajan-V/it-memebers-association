{{-- resources/views/mentor/workshops/index.blade.php --}}
@extends('layouts.app')

@section('content')

@php
    $search       = request('q', '');
    $activeStatus = in_array(request('status'), ['published', 'completed', 'cancelled'], true) ? request('status') : null;

    $pageItems = $workshops->getCollection();

    // If the controller passes $stats it is used; otherwise we fall back to totals / current-page counts.
    $stats = $stats ?? [
        'total'     => $workshops->total(),
        'published' => $pageItems->where('status', 'published')->count(),
        'completed' => $pageItems->where('status', 'completed')->count(),
        'cancelled' => $pageItems->where('status', 'cancelled')->count(),
    ];

    // Upcoming sessions for hero + sidebar (taken from the loaded page)
    $upcoming = $upcoming ?? $pageItems
        ->filter(fn ($w) => $w->status === 'published' && $w->workshop_date && $w->workshop_date->gte(now()->startOfDay()))
        ->sortBy('workshop_date')
        ->values();

    $heroWorkshops = collect($upcoming)->take(3);

    $tabsList = [
        ['label' => 'All',       'status' => null,        'count' => $stats['total']],
        ['label' => 'Published', 'status' => 'published', 'count' => $stats['published']],
        ['label' => 'Completed', 'status' => 'completed', 'count' => $stats['completed']],
        ['label' => 'Cancelled', 'status' => 'cancelled', 'count' => $stats['cancelled']],
    ];

    $tabClasses = [
        null        => 'all',
        'published' => 'published',
        'completed' => 'completed',
        'cancelled' => 'rejected',
    ];

    $statusMap = [
        'published' => ['label' => 'Published', 'class' => 'published'],
        'completed' => ['label' => 'Completed', 'class' => 'approved'],
        'cancelled' => ['label' => 'Cancelled', 'class' => 'rejected'],
    ];

    $iconPalette = ['blue', 'purple', 'green'];
@endphp

<div class="wk-page">
    <div class="wk-container">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="wk-alert wk-alert-success">
                <div class="wk-alert-icon"><i class="fa-solid fa-check"></i></div>
                <span>{{ session('success') }}</span>
                <button type="button" class="wk-alert-close" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="wk-alert wk-alert-error">
                <div class="wk-alert-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <span>{{ $errors->first() }}</span>
                <button type="button" class="wk-alert-close" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        {{-- HERO --}}
        <section class="wk-hero">
            <div class="wk-hero-content">

                <span class="wk-hero-eyebrow">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    Mentor Events
                </span>

                <h1 class="wk-hero-title">My <span class="blue">Workshops</span></h1>

                <div class="wk-hero-description">
                    <p>Run hands-on sessions where participants practise, build and submit work,</p>
                    <p>Manage registrations, schedules, participants and submissions easily,</p>
                    <p>Guide your mentees step by step and make every workshop count.</p>
                </div>

                <div class="wk-hero-actions">
                    <a href="{{ route('mentor.workshops.create') }}" class="wk-primary-btn">Create Workshop</a>
                </div>

                <div class="wk-hero-stats">
                    <div class="wk-mini-stat">
                        <div class="wk-mini-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                        <div>
                            <p class="wk-mini-value">{{ $stats['total'] }}</p>
                            <p class="wk-mini-label">Total Workshops</p>
                        </div>
                    </div>

                    <div class="wk-mini-stat green">
                        <div class="wk-mini-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <p class="wk-mini-value">{{ $stats['published'] }}</p>
                            <p class="wk-mini-label">Published</p>
                        </div>
                    </div>

                    <div class="wk-mini-stat orange">
                        <div class="wk-mini-icon"><i class="fa-solid fa-flag-checkered"></i></div>
                        <div>
                            <p class="wk-mini-value">{{ $stats['completed'] }}</p>
                            <p class="wk-mini-label">Completed</p>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="wk-hero-panel">
                <div class="wk-hero-panel-head">
                    <span><i class="fa-regular fa-calendar-check"></i> Upcoming Sessions</span>
                    <small>Next up</small>
                </div>

                @forelse ($heroWorkshops as $heroIndex => $heroWorkshop)
                    <a href="{{ route('mentor.workshops.show', $heroWorkshop) }}" class="wk-hero-top-item">
                        <span class="wk-hero-rank">{{ $heroIndex + 1 }}</span>
                        <div class="wk-hero-top-text">
                            <p>{{ $heroWorkshop->title }}</p>
                            <small>
                                {{ $heroWorkshop->workshop_date?->format('d M Y') ?? 'Not scheduled' }}
                                · {{ ucfirst($heroWorkshop->mode) }}
                            </small>
                        </div>
                    </a>
                @empty
                    <p class="wk-hero-panel-empty">No upcoming sessions yet.</p>
                @endforelse
            </aside>
        </section>


        {{-- STATUS TABS --}}
        <div class="wk-tabs">
            <div class="wk-tabs-inner">
                @foreach ($tabsList as $tab)
                    <a href="{{ route('mentor.workshops.index', array_filter(['status' => $tab['status'], 'q' => $search])) }}#workshop-list"
                       class="wk-tab {{ $activeStatus === $tab['status'] ? 'active' : '' }}">
                        <span>{{ $tab['label'] }}</span>
                        <b class="wk-tab-count {{ $tabClasses[$tab['status']] }}">{{ $tab['count'] }}</b>
                    </a>
                @endforeach
            </div>
        </div>


        {{-- THREE COLUMN MAIN CONTENT --}}
        <div class="wk-layout">

            {{-- LEFT SIDEBAR --}}
            <aside class="wk-left-sidebar">

                <div class="wk-card wk-side-card wk-left-nav-card">
                    <div class="wk-side-accent"></div>
                    <div class="wk-side-body">

                        <div class="wk-side-heading">
                            <div class="wk-side-heading-icon blue"><i class="fa-solid fa-calendar-days"></i></div>
                            <div>
                                <h3>Workshop Center</h3>
                                <p>Manage your sessions</p>
                            </div>
                        </div>

                        <div class="wk-left-nav">

                            <a href="{{ route('mentor.workshops.index', array_filter(['q' => $search])) . '#workshop-list' }}"
                               class="wk-left-nav-item {{ !$activeStatus ? 'active' : '' }}">
                                <span class="wk-left-nav-icon blue"><i class="fa-solid fa-grip"></i></span>
                                <span><strong>All Workshops</strong><small>{{ $stats['total'] }} events</small></span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                            <a href="{{ route('mentor.workshops.index', ['status' => 'published']) }}"
                               class="wk-left-nav-item {{ $activeStatus === 'published' ? 'active' : '' }}">
                                <span class="wk-left-nav-icon green"><i class="fa-solid fa-circle-check"></i></span>
                                <span><strong>Published</strong><small>{{ $stats['published'] }} events</small></span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                            <a href="{{ route('mentor.workshops.index', ['status' => 'completed']) }}"
                               class="wk-left-nav-item {{ $activeStatus === 'completed' ? 'active' : '' }}">
                                <span class="wk-left-nav-icon orange"><i class="fa-solid fa-flag-checkered"></i></span>
                                <span><strong>Completed</strong><small>{{ $stats['completed'] }} events</small></span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                            <a href="{{ route('mentor.workshops.index', ['status' => 'cancelled']) }}"
                               class="wk-left-nav-item {{ $activeStatus === 'cancelled' ? 'active' : '' }}">
                                <span class="wk-left-nav-icon red"><i class="fa-solid fa-xmark"></i></span>
                                <span><strong>Cancelled</strong><small>{{ $stats['cancelled'] }} events</small></span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                        </div>
                    </div>
                </div>

                {{-- Create card --}}
                <div class="wk-card wk-create-side-card">
                    <div class="wk-create-side-icon"><i class="fa-solid fa-plus"></i></div>
                    <h3>Create a New Workshop</h3>
                    <p>Host a hands-on session where mentees practise and submit work.</p>
                    <a href="{{ route('mentor.workshops.create') }}" class="wk-primary-btn wk-full-btn">
                        <i class="fa-solid fa-plus"></i> Create Workshop
                    </a>
                </div>

                {{-- Event types --}}
                <div class="wk-card wk-side-card">
                    <div class="wk-side-body">
                        <div class="wk-side-heading">
                            <div class="wk-side-heading-icon purple"><i class="fa-solid fa-shapes"></i></div>
                            <div>
                                <h3>Event Types</h3>
                                <p>Choose your format</p>
                            </div>
                        </div>

                        <a href="{{ route('mentor.workshops.create') }}" class="wk-left-type">
                            <span class="wk-left-type-icon blue"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                            <span><strong>Workshop</strong><small>Hands-on session</small></span>
                        </a>
                    </div>
                </div>

            </aside>


            {{-- CENTER --}}
            <main class="wk-main">
                <div class="wk-card wk-list-card" id="workshop-list">

                    <div class="wk-list-header">
                        <div>
                            <span class="wk-section-kicker">YOUR WORKSHOPS</span>
                            <h2>Workshops</h2>
                            <p>Manage your upcoming and previous hands-on sessions.</p>
                        </div>

                        <form method="GET" action="{{ route('mentor.workshops.index') }}#workshop-list" class="wk-search-form">
                            @if($activeStatus)
                                <input type="hidden" name="status" value="{{ $activeStatus }}">
                            @endif

                            <div class="wk-search">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <input type="text" name="q" value="{{ $search }}" placeholder="Search workshops...">

                                @if($search)
                                    <a href="{{ route('mentor.workshops.index', array_filter(['status' => $activeStatus, 'q' => null])) . '#workshop-list' }}"
                                       class="wk-search-clear">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>


                    <div class="wk-list">

                        @forelse ($workshops as $index => $w)

                            @php
                                $accent     = $iconPalette[$index % count($iconPalette)];
                                $statusInfo = $statusMap[$w->status] ?? ['label' => ucfirst($w->status), 'class' => 'approved'];
                                $dateText   = $w->workshop_date?->format('d M Y') ?? 'Not scheduled';
                                $timeText   = substr($w->start_time, 0, 5) . ' - ' . substr($w->end_time, 0, 5);
                                $submissions = $w->submission_required ? $w->submissions_count : null;
                            @endphp

                            <article class="wk-item"
                                     role="button"
                                     tabindex="0"
                                     onclick="if (!event.target.closest('.wk-actions, a, button, form')) { wkOpenDetailsModal(this); }"
                                     onkeydown="if ((event.key === 'Enter' || event.key === ' ') && !event.target.closest('.wk-actions, a, button, form')) { event.preventDefault(); wkOpenDetailsModal(this); }"
                                     data-title="{{ $w->title }}"
                                     data-description="{{ $w->description ?? 'No description provided.' }}"
                                     data-category="{{ $w->category ?: '—' }}"
                                     data-mode="{{ strtoupper($w->mode) }}"
                                     data-status="{{ $statusInfo['label'] }}"
                                     data-status-class="{{ $statusInfo['class'] }}"
                                     data-date="{{ $dateText }}"
                                     data-time="{{ $timeText }}"
                                     data-registrations="{{ $w->registrations_count }}"
                                     data-capacity="{{ $w->max_participants ?: '—' }}"
                                     data-submissions="{{ $submissions === null ? 'Not required' : $submissions }}"
                                     data-manage-url="{{ route('mentor.workshops.show', $w) }}">

                                {{-- Thumbnail --}}
                                <div class="wk-item-image">
                                    <div class="wk-item-image-fallback {{ $accent }}">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </div>
                                </div>

                                {{-- Main info --}}
                                <div class="wk-item-content">
                                    <div class="wk-item-top">
                                        <div class="wk-item-title-area">
                                            <h3>{{ $w->title }}</h3>
                                            @if(!empty($w->description))
                                                <p>{{ \Illuminate\Support\Str::limit($w->description, 110) }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="wk-tags">
                                        @if($w->category)
                                            <span class="wk-tag category">
                                                <i class="fa-solid fa-layer-group"></i>
                                                {{ strtoupper($w->category) }}
                                            </span>
                                        @endif

                                        <span class="wk-tag type">
                                            <i class="fa-solid fa-location-dot"></i>
                                            {{ strtoupper($w->mode) }}
                                        </span>

                                        <span class="wk-status {{ $statusInfo['class'] }}">
                                            <span></span>
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </div>

                                    <div class="wk-meta">
                                        <span><i class="fa-regular fa-calendar"></i> {{ $dateText }}</span>
                                        <span><i class="fa-regular fa-clock"></i> {{ $timeText }}</span>
                                        <span>
                                            <i class="fa-solid fa-users"></i>
                                            {{ $w->registrations_count }}
                                            @if($w->max_participants) / {{ $w->max_participants }} @endif
                                        </span>
                                        @if($submissions !== null)
                                            <span><i class="fa-solid fa-file-arrow-up"></i> {{ $submissions }} submissions</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="wk-actions" onclick="event.stopPropagation();">
                                    <button type="button" class="wk-actions-btn" aria-label="More actions"
                                            onclick="wkToggleActions(this, event)">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>

                                    <div class="wk-actions-menu">
                                        <div class="wk-menu-header">
                                            <span>Manage Workshop</span>
                                            <button type="button" onclick="wkCloseAllMenus()">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </div>

                                        <a href="{{ route('mentor.workshops.show', $w) }}" class="wk-menu-item">
                                            <span class="wk-menu-icon blue"><i class="fa-solid fa-sliders"></i></span>
                                            <span>
                                                <strong>Manage Workshop</strong>
                                                <small>Details, tasks and submissions</small>
                                            </span>
                                        </a>

                                        <a href="{{ route('mentor.workshops.participants', $w) }}" class="wk-menu-item">
                                            <span class="wk-menu-icon green"><i class="fa-solid fa-users"></i></span>
                                            <span>
                                                <strong>Participants</strong>
                                                <small>See registered participants</small>
                                            </span>
                                        </a>

                                        <a href="{{ route('mentor.workshops.edit', $w) }}" class="wk-menu-item">
                                            <span class="wk-menu-icon purple"><i class="fa-solid fa-pen"></i></span>
                                            <span>
                                                <strong>Edit Workshop</strong>
                                                <small>Update event details</small>
                                            </span>
                                        </a>

                                        {{-- Delete workshop --}}
                                        <form method="POST" action="{{ route('mentor.workshops.destroy', $w) }}" class="wk-menu-form"
                                              onsubmit="return confirm('Delete this workshop? This cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="wk-menu-item danger">
                                                <span class="wk-menu-icon red"><i class="fa-solid fa-trash"></i></span>
                                                <span>
                                                    <strong>Delete Workshop</strong>
                                                    <small>Permanently remove this event</small>
                                                </span>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                {{-- Clickable details layer --}}
                                <button type="button" class="wk-item-click"
                                        aria-label="View workshop details"></button>

                            </article>

                        @empty

                            <div class="wk-empty">
                                <div class="wk-empty-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                                <h3>No workshops found</h3>
                                <p>No workshops match this filter. Try changing your search or status filter.</p>
                            </div>

                        @endforelse

                    </div>


                    {{-- Pagination --}}
                    @if ($workshops->hasPages())

                        @php
                            $pgCurrent = $workshops->currentPage();
                            $pgLast    = $workshops->lastPage();

                            $pgPages = collect([1, $pgLast, $pgCurrent - 1, $pgCurrent, $pgCurrent + 1])
                                ->filter(fn ($p) => $p >= 1 && $p <= $pgLast)
                                ->unique()->sort()->values();

                            $pgPrevShown = null;
                        @endphp

                        <div class="wk-pagination">
                            <nav class="wk-pager" role="navigation" aria-label="Pagination">

                                @if ($workshops->onFirstPage())
                                    <span class="wk-pager-btn disabled" aria-disabled="true"><i class="fa-solid fa-chevron-left"></i></span>
                                @else
                                    <a href="{{ $workshops->appends(request()->query())->previousPageUrl() . '#workshop-list' }}" class="wk-pager-btn" rel="prev" aria-label="Previous page">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach ($pgPages as $pgPage)
                                    @if ($pgPrevShown !== null && $pgPage - $pgPrevShown > 1)
                                        <span class="wk-pager-dots">&hellip;</span>
                                    @endif

                                    @if ($pgPage === $pgCurrent)
                                        <span class="wk-pager-btn active" aria-current="page">{{ $pgPage }}</span>
                                    @else
                                        <a href="{{ $workshops->appends(request()->query())->url($pgPage) . '#workshop-list' }}" class="wk-pager-btn" aria-label="Go to page {{ $pgPage }}">{{ $pgPage }}</a>
                                    @endif

                                    @php $pgPrevShown = $pgPage; @endphp
                                @endforeach

                                @if ($workshops->hasMorePages())
                                    <a href="{{ $workshops->appends(request()->query())->nextPageUrl() . '#workshop-list' }}" class="wk-pager-btn" rel="next" aria-label="Next page">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="wk-pager-btn disabled" aria-disabled="true"><i class="fa-solid fa-chevron-right"></i></span>
                                @endif

                            </nav>
                        </div>

                    @endif

                </div>
            </main>


            {{-- RIGHT SIDEBAR --}}
            <aside class="wk-sidebar">

                {{-- Quick actions --}}
                <div class="wk-card wk-side-card">
                    <div class="wk-side-accent"></div>
                    <div class="wk-side-body">
                        <div class="wk-side-heading">
                            <div class="wk-side-heading-icon blue"><i class="fa-solid fa-bolt"></i></div>
                            <div>
                                <h3>Quick Actions</h3>
                                <p>Manage your events</p>
                            </div>
                        </div>

                        <a href="{{ route('mentor.workshops.create') }}" class="wk-quick">
                            <span class="wk-quick-icon blue"><i class="fa-solid fa-screwdriver-wrench"></i></span>
                            <span><strong>Host a Workshop</strong><small>Hands-on session</small></span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Overview --}}
                <div class="wk-card wk-side-card">
                    <div class="wk-side-accent purple"></div>
                    <div class="wk-side-body">
                        <div class="wk-side-heading">
                            <div class="wk-side-heading-icon purple"><i class="fa-solid fa-chart-pie"></i></div>
                            <div>
                                <h3>Workshop Overview</h3>
                                <p>Your event statistics</p>
                            </div>
                        </div>

                        <div class="wk-overview">
                            <div class="wk-overview-row">
                                <span><i class="dot blue"></i> Total Workshops</span>
                                <strong>{{ $stats['total'] }}</strong>
                            </div>
                            <div class="wk-overview-row">
                                <span><i class="dot green"></i> Published</span>
                                <strong>{{ $stats['published'] }}</strong>
                            </div>
                            <div class="wk-overview-row">
                                <span><i class="dot orange"></i> Completed</span>
                                <strong>{{ $stats['completed'] }}</strong>
                            </div>
                            <div class="wk-overview-row">
                                <span><i class="dot red"></i> Cancelled</span>
                                <strong>{{ $stats['cancelled'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Latest --}}
                <div class="wk-card wk-side-card">
                    <div class="wk-side-body no-bottom">
                        <div class="wk-side-title-row">
                            <div class="wk-side-heading">
                                <div class="wk-side-heading-icon blue"><i class="fa-solid fa-clock-rotate-left"></i></div>
                                <div>
                                    <h3>Upcoming Workshops</h3>
                                    <p>Next scheduled events</p>
                                </div>
                            </div>
                            <a href="{{ route('mentor.workshops.index') }}" class="wk-view-all">View All</a>
                        </div>
                    </div>

                    <div class="wk-latest-list">
                        @forelse (collect($upcoming)->take(5) as $item)
                            <a href="{{ route('mentor.workshops.show', $item) }}" class="wk-latest-item">
                                <span class="wk-latest-fallback"><i class="fa-solid fa-screwdriver-wrench"></i></span>

                                <div class="wk-latest-content">
                                    <strong>{{ \Illuminate\Support\Str::limit($item->title, 28) }}</strong>
                                    <small>
                                        {{ $item->workshop_date?->format('d M Y') ?? 'Not scheduled' }}
                                        · {{ ucfirst($item->mode) }}
                                    </small>
                                </div>

                                <span class="wk-mini-status {{ $statusMap[$item->status]['class'] ?? 'approved' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </a>
                        @empty
                            <div class="wk-no-latest">
                                <i class="fa-regular fa-calendar"></i>
                                <span>No upcoming workshops.</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tips --}}
                <div class="wk-card wk-tip-card">
                    <div class="wk-tip-icon"><i class="fa-regular fa-lightbulb"></i></div>
                    <div>
                        <h3>Tips for a Great Workshop</h3>
                        <ul>
                            <li>Pick a practical, hands-on topic</li>
                            <li>Define what participants will build</li>
                            <li>Set clear submission guidelines</li>
                            <li>Keep the group size manageable</li>
                            <li>Give feedback on submissions</li>
                        </ul>
                    </div>
                </div>

            </aside>

        </div>
    </div>
</div>


{{-- DETAILS MODAL --}}
<div class="wk-modal-overlay" id="wkModalOverlay" onclick="wkCloseDetailsModal(event)">
    <div class="wk-modal" onclick="event.stopPropagation()">

        <button type="button" class="wk-modal-close" onclick="wkCloseDetailsModal()">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="wk-modal-body">

            <span id="wkModalStatus" class="wk-status"></span>

            <h2 id="wkModalTitle"></h2>

            <div class="wk-modal-tags">
                <span id="wkModalCategory" class="wk-tag category"></span>
                <span id="wkModalMode" class="wk-tag type"></span>
            </div>

            <p id="wkModalDescription" class="wk-modal-description"></p>

            <div class="wk-modal-info">
                <div>
                    <span class="icon"><i class="fa-regular fa-calendar"></i></span>
                    <span><small>Date</small><strong id="wkModalDate"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-regular fa-clock"></i></span>
                    <span><small>Time</small><strong id="wkModalTime"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-solid fa-users"></i></span>
                    <span><small>Registrations</small><strong id="wkModalRegistrations"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-solid fa-chair"></i></span>
                    <span><small>Capacity</small><strong id="wkModalCapacity"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-solid fa-file-arrow-up"></i></span>
                    <span><small>Submissions</small><strong id="wkModalSubmissions"></strong></span>
                </div>
            </div>

            <a href="#" id="wkModalManageBtn" class="wk-primary-btn wk-modal-manage">
                <i class="fa-solid fa-sliders"></i> Manage Workshop
            </a>

        </div>
    </div>
</div>


<style>

:root {
    --wk-primary: #3376F2;
    --wk-primary-dark: #245FD0;
    --wk-purple: #7257E8;
    --wk-green: #22B573;
    --wk-orange: #F5A623;
    --wk-red: #EF5350;
    --wk-bg: #F7F9FD;
    --wk-text: #17213A;
    --wk-muted: #7B879A;
    --wk-border: #E7ECF4;
    --wk-radius: 15px;
    --wk-shadow: 0 6px 24px rgba(35, 61, 105, .055);
}

html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
body { overflow-x: hidden; }

.wk-page, .wk-page *, .wk-modal, .wk-modal * { box-sizing: border-box; }

.wk-page {
    width: 100%;
    min-height: 100vh;
    background: var(--wk-bg);
    color: var(--wk-text);
    padding: 30px 28px 60px;
    font-family: inherit;
    font-size: 13px;
}

.wk-container { width: 100%; max-width: 1800px; margin: 0 auto; }
.wk-page img { max-width: 100%; }

/* ALERT */
.wk-alert { display: flex; align-items: center; gap: 12px; padding: 13px 16px; margin-bottom: 18px; border-radius: 11px; font-size: 14px; font-weight: 600; }
.wk-alert-success { background: #ECFBF3; color: #168052; border: 1px solid #CDEEDC; }
.wk-alert-error { background: #FFF3F3; color: #B8323B; border: 1px solid #F4D0D0; }
.wk-alert-icon { width: 30px; height: 30px; flex: 0 0 30px; display: flex; align-items: center; justify-content: center; background: #D8F5E6; border-radius: 50%; }
.wk-alert-error .wk-alert-icon { background: #FBDCDD; }
.wk-alert-close { margin-left: auto; border: 0; background: transparent; color: inherit; cursor: pointer; }

/* HERO */
.wk-hero {
    position: relative; overflow: hidden; display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(0, .7fr);
    gap: 36px; align-items: center; padding: 44px 46px; margin-bottom: 20px;
    border-radius: 22px; color: var(--wk-text); border: 1px solid #DCE6F7; background: #fff;
    box-shadow: 0 8px 26px rgba(51, 118, 242, .08);
}
.wk-hero::after {
    content: ""; position: absolute; width: 400px; height: 400px; right: -120px; top: -170px;
    border-radius: 50%; background: rgba(143, 180, 255, .3); pointer-events: none;
}
.wk-hero-content, .wk-hero-panel { position: relative; z-index: 2; min-width: 0; }

.wk-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; margin-bottom: 15px;
    border-radius: 999px; background: #fff; border: 1px solid #D6E3FB; color: var(--wk-primary);
    font-size: 13px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
}
.wk-hero-title { margin: 0; font-size: 46px; line-height: 1.12; font-weight: 800; letter-spacing: -1px; color: #17213A; }
.wk-hero-title .blue {
    background: linear-gradient(90deg, #3376F2, #7257E8);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
}
.wk-hero-description { margin: 12px 0 22px; max-width: 620px; color: #64748b; font-size: 14px; line-height: 1.7; }
.wk-hero-description p { margin: 0; }
.wk-hero-actions { margin-bottom: 24px; }
.wk-hero-stats { display: flex; flex-wrap: wrap; gap: 12px; }

.wk-mini-stat {
    display: flex; align-items: center; gap: 11px; min-width: 155px; padding: 12px 16px;
    border-radius: 12px; background: #fff; border: 1px solid #E3EAF6; box-shadow: 0 5px 14px rgba(35, 61, 105, .05);
}
.wk-mini-icon { width: 38px; height: 38px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 9px; background: #EEF4FF; color: var(--wk-primary); font-size: 15px; }
.wk-mini-stat.orange .wk-mini-icon { background: #FFF6E7; color: var(--wk-orange); }
.wk-mini-stat.green .wk-mini-icon { background: #EAF9F2; color: var(--wk-green); }
.wk-mini-value { margin: 0; font-size: 22px; line-height: 1; font-weight: 800; color: #25304A; }
.wk-mini-label { margin: 4px 0 0; font-size: 12px; color: #8993A4; }

.wk-hero-panel { padding: 19px; border-radius: 16px; background: rgba(255,255,255,.85); border: 1px solid #DCE6F7; box-shadow: 0 10px 26px rgba(51, 118, 242, .12); }
.wk-hero-panel-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; font-size: 14px; font-weight: 700; color: #1F2937; }
.wk-hero-panel-head i { color: var(--wk-orange); margin-right: 7px; }
.wk-hero-panel-head small { font-size: 12px; font-weight: 600; color: #8993A4; }
.wk-hero-top-item { display: flex; align-items: center; gap: 12px; padding: 12px; margin-top: 8px; border-radius: 11px; background: #F5F8FF; text-decoration: none; transition: background .15s ease, transform .15s ease; }
.wk-hero-top-item:hover { background: #E8F0FF; transform: translateX(3px); }
.wk-hero-rank { width: 30px; height: 30px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 8px; background: linear-gradient(145deg, #5C8DFF, #7A5CF0); color: #fff; font-size: 13px; font-weight: 800; }
.wk-hero-top-text { min-width: 0; }
.wk-hero-top-text p { margin: 0; font-size: 13px; font-weight: 700; color: #1F2937; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.wk-hero-top-text small { display: block; margin-top: 3px; font-size: 12px; color: #8993A4; }
.wk-hero-panel-empty { margin: 0; padding: 10px 0; font-size: 13px; color: #8993A4; }

/* BUTTON */
.wk-primary-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 12px 19px;
    border: 0; border-radius: 9px; background: var(--wk-primary); color: #fff; font-size: 14px; font-weight: 700;
    text-decoration: none; box-shadow: 0 6px 15px rgba(51,118,242,.22);
    transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
}
.wk-primary-btn:hover { color: #fff; background: var(--wk-primary-dark); transform: translateY(-1px); box-shadow: 0 9px 20px rgba(51,118,242,.28); }
.wk-full-btn { width: 100%; margin-bottom: 4px; }

/* TABS */
.wk-tabs { width: 100%; margin-bottom: 18px; border-bottom: 1px solid #DDE3EC; display: flex; justify-content: center; }
.wk-tabs-inner { display: flex; align-items: center; justify-content: center; gap: 30px; width: 100%; overflow-x: auto; scrollbar-width: none; }
.wk-tabs-inner::-webkit-scrollbar { display: none; }
.wk-tab { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 2px 13px; color: #687386; font-size: 14px; font-weight: 600; text-decoration: none; white-space: nowrap; border-bottom: 2px solid transparent; flex-shrink: 0; }
.wk-tab:hover { color: var(--wk-primary); }
.wk-tab.active { color: var(--wk-primary); border-bottom-color: var(--wk-primary); }
.wk-tab-count { display: inline-flex; align-items: center; justify-content: center; min-width: 24px; height: 23px; padding: 0 7px; border-radius: 99px; font-size: 11px; }
.wk-tab-count.all { background: #F1EEFF; color: var(--wk-purple); }
.wk-tab-count.published { background: #EAF9F2; color: var(--wk-green); }
.wk-tab-count.completed { background: #EEF4FF; color: var(--wk-primary); }
.wk-tab-count.rejected { background: #FFF0F1; color: var(--wk-red); }

/* LAYOUT */
.wk-layout { display: grid; grid-template-columns: 255px minmax(0,1fr) 315px; gap: 20px; align-items: start; }
.wk-main, .wk-sidebar, .wk-left-sidebar { min-width: 0; }

.wk-card { background: #fff; border: 1px solid var(--wk-border); border-radius: var(--wk-radius); box-shadow: var(--wk-shadow); }
.wk-list-card { overflow: hidden; }

/* LEFT SIDEBAR */
.wk-left-sidebar { display: flex; flex-direction: column; gap: 18px; position: sticky; top: 20px; }
.wk-left-nav { margin-top: 17px; }
.wk-left-nav-item { display: flex; align-items: center; gap: 10px; padding: 10px; margin-bottom: 5px; border-radius: 10px; text-decoration: none; transition: background .15s ease, transform .15s ease; }
.wk-left-nav-item:hover { background: #F7F9FF; transform: translateX(2px); }
.wk-left-nav-item.active { background: #EEF4FF; }
.wk-left-nav-item > span:nth-child(2) { display: flex; flex-direction: column; flex: 1; min-width: 0; }
.wk-left-nav-item strong { color: #374151; font-size: 12px; font-weight: 700; }
.wk-left-nav-item small { margin-top: 2px; color: #9AA3B2; font-size: 10px; }
.wk-left-nav-item > i { color: #AAB2C0; font-size: 9px; }
.wk-left-nav-icon { width: 35px; height: 35px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 9px; font-size: 12px; }
.wk-left-nav-icon.blue { background: #EEF4FF; color: var(--wk-primary); }
.wk-left-nav-icon.green { background: #EAF9F2; color: var(--wk-green); }
.wk-left-nav-icon.orange { background: #FFF5E5; color: var(--wk-orange); }
.wk-left-nav-icon.red { background: #FFF0F1; color: var(--wk-red); }

.wk-create-side-card { padding: 20px; background: linear-gradient(145deg, #FFFFFF, #F7FAFF); text-align: center; }
.wk-create-side-icon { width: 43px; height: 43px; display: flex; align-items: center; justify-content: center; margin: 0 auto 11px; border-radius: 12px; background: #EEF4FF; color: var(--wk-primary); font-size: 16px; }
.wk-create-side-card h3 { margin: 0 0 6px; color: #26314A; font-size: 14px; font-weight: 700; }
.wk-create-side-card p { margin: 0 0 16px; color: #8993A4; font-size: 11px; line-height: 1.55; }

.wk-left-type { display: flex; align-items: center; gap: 10px; padding: 10px; margin-top: 7px; border-radius: 9px; text-decoration: none; transition: background .15s ease; }
.wk-left-type:hover { background: #F8FAFF; }
.wk-left-type-icon { width: 34px; height: 34px; display: flex; align-items: center; justify-content: center; border-radius: 8px; flex-shrink: 0; font-size: 11px; }
.wk-left-type-icon.blue { background: #EEF4FF; color: var(--wk-primary); }
.wk-left-type > span:last-child { display: flex; flex-direction: column; }
.wk-left-type strong { color: #374151; font-size: 12px; }
.wk-left-type small { margin-top: 2px; color: #9AA3B2; font-size: 10px; }

/* LIST HEADER */
.wk-list-header { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; padding: 21px 20px 18px; border-bottom: 1px solid #EEF1F5; }
.wk-section-kicker { display: block; margin-bottom: 5px; color: var(--wk-primary); font-size: 11px; font-weight: 800; letter-spacing: .09em; }
.wk-list-header h2 { margin: 0; font-size: 19px; font-weight: 700; color: #1F2937; }
.wk-list-header p { margin: 5px 0 0; color: #8A94A6; font-size: 12px; }

.wk-search-form { width: 290px; flex-shrink: 0; min-width: 0; }
.wk-search { position: relative; display: flex; align-items: center; width: 100%; max-width: 100%; height: 43px; border: 1px solid #E0E5ED; border-radius: 9px; background: #fff; }
.wk-search > i { margin-left: 12px; color: #8D98AA; font-size: 13px; }
.wk-search input { width: 100%; height: 100%; min-width: 0; padding: 0 10px; border: 0; outline: 0; background: transparent; color: #374151; -webkit-appearance: none; appearance: none; font-size: 16px; }
.wk-search input::placeholder { color: #9CA3AF; }
.wk-search-clear { margin-right: 10px; color: #9CA3AF; text-decoration: none; }

/* LIST */
.wk-list { position: relative; display: flex; flex-direction: column; gap: 14px; padding: 16px; background: #F7F9FD; }

.wk-item {
    position: relative; display: flex; align-items: center; gap: 15px; width: 100%; min-height: 118px; padding: 17px;
    border: 1px solid #E4E9F1; border-radius: 15px; background: #fff; box-shadow: 0 4px 15px rgba(35, 61, 105, .045);
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
}
.wk-item:hover { border-color: #D3DFF4; box-shadow: 0 9px 25px rgba(35, 61, 105, .085); transform: translateY(-2px); }

.wk-item-image { position: relative; z-index: 2; width: 75px; height: 75px; flex-shrink: 0; border-radius: 12px; overflow: hidden; }
.wk-item-image-fallback { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 22px; }
.wk-item-image-fallback.blue { background: #EEF4FF; color: var(--wk-primary); }
.wk-item-image-fallback.purple { background: #F3EFFF; color: var(--wk-purple); }
.wk-item-image-fallback.green { background: #EAF9F2; color: var(--wk-green); }

.wk-item-content { position: relative; z-index: 2; min-width: 0; flex: 1; }
.wk-item-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.wk-item-title-area { min-width: 0; }
.wk-item-title-area h3 { margin: 0 0 5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #1F2937; font-size: 16px; font-weight: 700; }
.wk-item-title-area p { max-width: 650px; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #7B8799; font-size: 13px; }

.wk-tags { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
.wk-tag { display: inline-flex; align-items: center; gap: 5px; padding: 5px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; letter-spacing: .02em; }
.wk-tag.category { background: #EAF9F2; color: #14925D; }
.wk-tag.type { background: #EEF4FF; color: var(--wk-primary); }

.wk-status { display: inline-flex; align-items: center; gap: 5px; padding: 5px 8px; border-radius: 99px; font-size: 10px; font-weight: 700; }
.wk-status > span { width: 5px; height: 5px; border-radius: 50%; }
.wk-status.published { background: #EAF9F2; color: #14925D; }
.wk-status.published > span { background: var(--wk-green); }
.wk-status.approved { background: #EEF4FF; color: var(--wk-primary); }
.wk-status.approved > span { background: var(--wk-primary); }
.wk-status.pending { background: #FFF5E5; color: #B97800; }
.wk-status.pending > span { background: var(--wk-orange); }
.wk-status.rejected { background: #FFF0F1; color: var(--wk-red); }
.wk-status.rejected > span { background: var(--wk-red); }

.wk-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 15px; margin-top: 9px; color: #8A94A6; font-size: 11px; }
.wk-meta span { display: inline-flex; align-items: center; gap: 5px; }
.wk-meta i { color: #8995A8; }

/* ACTIONS */
.wk-actions { position: relative; z-index: 50; align-self: flex-start; flex-shrink: 0; }
.wk-actions-btn { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; border: 1px solid #E7EAF0; border-radius: 8px; background: #F8F9FB; color: #667085; cursor: pointer; transition: all .15s ease; }
.wk-actions-btn:hover, .wk-actions-btn.active { background: #EEF4FF; border-color: #D5E2FF; color: var(--wk-primary); }

.wk-actions-menu {
    display: none; position: fixed; width: 255px; max-width: calc(100vw - 16px); background: #fff;
    border: 1px solid #E3E8F0; border-radius: 12px; z-index: 999999; overflow: hidden;
    box-shadow: 0 16px 45px rgba(20,35,65,.16), 0 3px 10px rgba(20,35,65,.06);
}
.wk-actions-menu.open { display: block; animation: wkMenuIn .15s ease; }
@keyframes wkMenuIn { from { opacity: 0; transform: translateY(-4px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }

.wk-menu-header { display: flex; align-items: center; justify-content: space-between; padding: 11px 12px; background: #FAFBFD; border-bottom: 1px solid #EEF1F5; }
.wk-menu-header span { color: #6B7280; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; }
.wk-menu-header button { width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; border: 0; border-radius: 6px; background: transparent; color: #9CA3AF; cursor: pointer; }
.wk-menu-header button:hover { background: #EEF1F5; color: #374151; }

.wk-menu-item { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; border: 0; background: #fff; text-align: left; text-decoration: none; cursor: pointer; }
.wk-menu-item:hover { background: #F8FAFF; }
.wk-menu-item > span:last-child { display: flex; flex-direction: column; min-width: 0; }
.wk-menu-item strong { color: #374151; font-size: 12px; font-weight: 700; }
.wk-menu-item small { margin-top: 2px; color: #98A1B2; font-size: 10px; }

/* Delete item inside the menu */
.wk-menu-form { margin: 0; border-top: 1px solid #EEF1F5; }
.wk-menu-item.danger strong { color: var(--wk-red); }
.wk-menu-item.danger:hover { background: #FFF5F5; }

.wk-menu-icon { width: 32px; height: 32px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 8px; font-size: 11px; }
.wk-menu-icon.blue, .wk-side-heading-icon.blue, .wk-quick-icon.blue { background: #EEF4FF; color: var(--wk-primary); }
.wk-menu-icon.green { background: #EAF9F2; color: var(--wk-green); }
.wk-menu-icon.purple, .wk-side-heading-icon.purple { background: #F3EFFF; color: var(--wk-purple); }
.wk-menu-icon.red { background: #FFF0F1; color: var(--wk-red); }

.wk-item-click {
    display: none;
}

/* Keep the workshop card clickable without covering its content or action controls. */
.wk-item {
    cursor: pointer;
}

.wk-actions,
.wk-actions * {
    cursor: auto;
}

/* EMPTY */
.wk-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 70px 25px; text-align: center; background: #fff; border-radius: 14px; }
.wk-empty-icon { width: 65px; height: 65px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; border-radius: 18px; background: #EEF4FF; color: var(--wk-primary); font-size: 24px; }
.wk-empty h3 { margin: 0 0 7px; color: #26314A; font-size: 17px; }
.wk-empty p { margin: 0 0 18px; color: #8A94A6; font-size: 13px; }

/* PAGINATION */
.wk-pagination { display: flex; justify-content: center; max-width: 100%; padding: 16px 15px; border-top: 1px solid #EEF1F5; background: #fff; }
.wk-pager { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 7px; }
.wk-pager-btn { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 1px solid #E7ECF4; border-radius: 9px; background: #fff; color: #35405C; font-size: 13px; font-weight: 600; line-height: 1; text-decoration: none; box-shadow: 0 1px 2px rgba(35, 61, 105, .04); transition: all .15s ease; }
.wk-pager-btn i { font-size: 10px; }
a.wk-pager-btn:hover { background: #F3F7FF; border-color: #B9CFFB; color: var(--wk-primary); transform: translateY(-1px); }
.wk-pager-btn.active { background: var(--wk-primary); border-color: var(--wk-primary); color: #fff; box-shadow: 0 4px 10px rgba(51, 118, 242, .25); }
.wk-pager-btn.disabled { background: #F4F6FB; border-color: #EBEFF6; color: #C2CBDA; box-shadow: none; cursor: not-allowed; }
.wk-pager-dots { display: inline-flex; align-items: center; justify-content: center; min-width: 18px; height: 34px; color: #98A2B3; font-weight: 700; }

/* RIGHT SIDEBAR */
.wk-sidebar { display: flex; flex-direction: column; gap: 18px; }
.wk-side-card { overflow: hidden; }
.wk-side-accent { height: 3px; width: 100%; background: var(--wk-primary); }
.wk-side-accent.purple { background: var(--wk-purple); }
.wk-side-body { padding: 18px; }
.wk-side-body.no-bottom { padding-bottom: 14px; }
.wk-side-heading { display: flex; align-items: center; gap: 10px; }
.wk-side-heading-icon { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 9px; font-size: 12px; }
.wk-side-heading h3 { margin: 0; color: #26314A; font-size: 14px; font-weight: 700; }
.wk-side-heading p { margin: 3px 0 0; color: #9AA3B2; font-size: 10px; }

.wk-quick { display: flex; align-items: center; gap: 10px; padding: 10px; margin-top: 6px; border-radius: 9px; text-decoration: none; transition: background .15s ease; }
.wk-quick:hover { background: #F8FAFF; }
.wk-quick-icon { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 8px; font-size: 12px; }
.wk-quick > span:nth-child(2) { display: flex; flex-direction: column; flex: 1; }
.wk-quick strong { color: #374151; font-size: 12px; }
.wk-quick small { margin-top: 2px; color: #9AA3B2; font-size: 10px; }
.wk-quick > i { color: #AAB2C0; font-size: 9px; }

.wk-overview { margin-top: 17px; }
.wk-overview-row { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #F1F3F6; color: #586273; font-size: 12px; }
.wk-overview-row:last-child { border-bottom: 0; }
.wk-overview-row span { display: flex; align-items: center; gap: 8px; }
.wk-overview-row strong { color: #26314A; font-size: 13px; }
.dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
.dot.blue { background: var(--wk-primary); }
.dot.green { background: var(--wk-green); }
.dot.orange { background: var(--wk-orange); }
.dot.red { background: var(--wk-red); }

.wk-side-title-row { display: flex; align-items: center; justify-content: space-between; }
.wk-view-all { color: var(--wk-primary); font-size: 10px; font-weight: 700; text-decoration: none; }
.wk-latest-list { border-top: 1px solid #EEF1F5; }
.wk-latest-item { display: flex; align-items: center; gap: 9px; padding: 12px 15px; border-bottom: 1px solid #F0F2F5; text-decoration: none; }
.wk-latest-item:last-child { border-bottom: 0; }
.wk-latest-item:hover { background: #F8FAFF; }
.wk-latest-fallback { width: 38px; height: 38px; flex-shrink: 0; border-radius: 9px; display: flex; align-items: center; justify-content: center; background: #EEF4FF; color: var(--wk-primary); font-size: 11px; }
.wk-latest-content { min-width: 0; flex: 1; }
.wk-latest-content strong { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #374151; font-size: 11px; }
.wk-latest-content small { display: block; margin-top: 3px; color: #9AA3B2; font-size: 9px; }
.wk-mini-status { flex-shrink: 0; padding: 4px 7px; border-radius: 99px; font-size: 9px; font-weight: 700; }
.wk-mini-status.published { background: #EAF9F2; color: var(--wk-green); }
.wk-mini-status.approved { background: #EEF4FF; color: var(--wk-primary); }
.wk-mini-status.rejected { background: #FFF0F1; color: var(--wk-red); }
.wk-no-latest { display: flex; align-items: center; justify-content: center; gap: 7px; padding: 25px; color: #9AA3B2; font-size: 11px; }

.wk-tip-card { display: flex; gap: 12px; padding: 18px; background: linear-gradient(135deg, #FFFFFF, #FAF9FF); }
.wk-tip-icon { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; border-radius: 9px; background: #FFF6E7; color: var(--wk-orange); }
.wk-tip-card h3 { margin: 0 0 8px; color: #374151; font-size: 13px; }
.wk-tip-card ul { margin: 0; padding-left: 16px; }
.wk-tip-card li { margin-bottom: 5px; color: #7B8799; font-size: 10px; line-height: 1.45; }

/* MODAL */
.wk-modal-overlay { position: fixed; inset: 0; z-index: 1000000; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(17,24,39,.55); backdrop-filter: blur(3px); overflow-y: auto; -webkit-overflow-scrolling: touch; }
.wk-modal-overlay.open { display: flex; }
.wk-modal { position: relative; width: min(550px, calc(100vw - 24px)); max-height: 90vh; overflow-y: auto; border-radius: 17px; background: #fff; box-shadow: 0 25px 70px rgba(0,0,0,.22); animation: wkModalIn .2s ease; }
@keyframes wkModalIn { from { opacity: 0; transform: translateY(15px) scale(.98); } to { opacity: 1; transform: translateY(0) scale(1); } }
.wk-modal-close { position: absolute; top: 12px; right: 12px; z-index: 5; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border: 0; border-radius: 50%; background: #F3F5F9; color: #4B5563; cursor: pointer; }
.wk-modal-body { padding: 25px; }
.wk-modal-body h2 { margin: 12px 0; color: #1F2937; font-size: 22px; font-weight: 700; }
.wk-modal-tags { display: flex; gap: 7px; flex-wrap: wrap; }
.wk-modal-description { margin: 16px 0 20px; color: #727D8E; font-size: 14px; line-height: 1.7; }
.wk-modal-info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
.wk-modal-info > div { display: flex; align-items: center; gap: 10px; padding: 11px; border: 1px solid #EDF0F4; border-radius: 9px; }
.wk-modal-info .icon { width: 30px; height: 30px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; border-radius: 8px; background: #EEF4FF; color: var(--wk-primary); font-size: 11px; }
.wk-modal-info small { display: block; color: #9AA3B2; font-size: 10px; }
.wk-modal-info strong { display: block; margin-top: 2px; color: #374151; font-size: 12px; }
.wk-modal-manage { width: 100%; }

/* RESPONSIVE */
@media (max-width: 1350px) {
    .wk-layout { grid-template-columns: 225px minmax(0,1fr) 285px; gap: 16px; }
    .wk-page { padding-left: 20px; padding-right: 20px; }
    .wk-hero { gap: 25px; padding: 38px 35px; }
    .wk-hero-title { font-size: 40px; }
}

@media (max-width: 1150px) {
    .wk-layout { grid-template-columns: 220px minmax(0,1fr); }
    .wk-sidebar { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); align-items: start; }
    .wk-tip-card { grid-column: 1 / -1; }
    .wk-left-sidebar { position: static; }
    .wk-hero { grid-template-columns: 1fr; }
    .wk-hero-panel { width: 100%; max-width: none; }
    .wk-search-form { width: 100%; max-width: 420px; }
}

@media (max-width: 900px) {
    .wk-page { padding-left: 15px; padding-right: 15px; }
    .wk-layout { grid-template-columns: 1fr; }
    .wk-left-sidebar { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); align-items: start; }
    .wk-sidebar { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .wk-left-nav-card { grid-column: span 2; }
    .wk-tip-card { grid-column: span 2; }
    .wk-hero-title { font-size: 36px; }
    .wk-mini-stat { min-width: 0; flex: 1 1 0; }
}

@media (max-width: 700px) {
    .wk-page { padding: 12px 10px 35px; }
    .wk-hero { padding: 24px 18px; border-radius: 16px; gap: 18px; }
    .wk-hero-title { font-size: clamp(25px, 7vw, 32px); }
    .wk-hero-description { font-size: 13px; line-height: 1.65; }
    .wk-hero-actions .wk-primary-btn { width: 100%; }
    .wk-hero-panel { padding: 13px; }
    .wk-hero-stats { display: grid; grid-template-columns: 1fr; gap: 8px; }
    .wk-mini-stat { width: 100%; padding: 10px 12px; }

    .wk-tabs { justify-content: flex-start; overflow: hidden; }
    .wk-tabs-inner { width: max-content; min-width: 100%; justify-content: flex-start; gap: 20px; overflow-x: auto; }
    .wk-tab { font-size: 12px; }

    .wk-layout { gap: 14px; }
    .wk-left-sidebar, .wk-sidebar { display: flex; flex-direction: column; gap: 12px; }
    .wk-left-nav-card, .wk-tip-card { grid-column: auto; }

    .wk-list-card { overflow: visible; }
    .wk-list-header { flex-direction: column; align-items: stretch; gap: 13px; padding: 17px 14px 14px; }
    .wk-search-form { width: 100%; max-width: none; }
    .wk-search { height: 46px; }

    .wk-list { padding: 9px; gap: 9px; }
    .wk-item { display: grid; grid-template-columns: 52px minmax(0,1fr) 32px; align-items: start; gap: 9px; padding: 12px 9px; min-height: 0; }
    .wk-item-image { width: 52px; height: 52px; }
    .wk-item-top { display: block; }
    .wk-item-title-area h3 { font-size: 13px; }
    .wk-item-title-area p { font-size: 10px; margin-top: 4px; }
    .wk-meta { gap: 9px; font-size: 10px; }
    .wk-actions-btn { width: 32px; height: 32px; }

    .wk-empty { padding: 35px 18px; }
    .wk-empty .wk-primary-btn { width: 100%; }

    .wk-modal-overlay { padding: 8px; align-items: flex-start; }
    .wk-modal { width: 100%; max-height: calc(100vh - 16px); border-radius: 14px; }
    .wk-modal-body { padding: 17px; }
    .wk-modal-body h2 { font-size: 18px; }
    .wk-modal-description { font-size: 13px; }
    .wk-modal-info { grid-template-columns: 1fr; gap: 9px; }
}

@media (max-width: 480px) {
    .wk-page { padding: 9px 7px 28px; }
    .wk-hero { padding: 20px 14px; }
    .wk-hero-eyebrow { font-size: 10px; padding: 6px 10px; }
    .wk-hero-title { font-size: 24px; }
    .wk-hero-description { font-size: 12px; }
    .wk-primary-btn { font-size: 12px; padding: 11px 14px; }
    .wk-tab { font-size: 11px; }
    .wk-list { padding: 7px; }
    .wk-item { grid-template-columns: 46px minmax(0,1fr) 30px; gap: 7px; padding: 10px 7px; }
    .wk-item-image { width: 46px; height: 46px; }
    .wk-item-image-fallback { font-size: 16px; }
    .wk-item-title-area h3 { font-size: 12px; }
    .wk-item-title-area p { font-size: 9px; }
    .wk-tag, .wk-status { font-size: 8px; padding: 3px 5px; }
    .wk-meta span { font-size: 9px; }
    .wk-actions-btn { width: 30px; height: 30px; }
    .wk-pager { gap: 6px; }
    .wk-pager-btn { width: 30px; height: 30px; border-radius: 8px; font-size: 12px; }
    .wk-pager-dots { min-width: 14px; height: 30px; }
}

.wk-live-no-results { width: 100%; }

</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------------- ACTION MENU ---------------- */
    let activeMenu = null, activeButton = null, activeWrapper = null;

    window.wkToggleActions = function (button, event) {
        if (event) { event.preventDefault(); event.stopPropagation(); }

        const wrapper = button.closest('.wk-actions');
        const menu = wrapper.querySelector('.wk-actions-menu') || activeMenu;

        if (activeMenu === menu) { wkCloseAllMenus(); return; }

        wkCloseAllMenus();

        activeMenu = menu; activeButton = button; activeWrapper = wrapper;

        document.body.appendChild(menu);
        menu.classList.add('open');
        button.classList.add('active');
        wkPositionMenu(button, menu);
    };

    window.wkPositionMenu = function (button, menu) {
        const rect = button.getBoundingClientRect();
        const menuWidth = 255;
        const menuHeight = Math.min(menu.scrollHeight || 220, 360);
        const gap = 7;

        let left = rect.right - menuWidth;
        let top = rect.bottom + gap;

        if (left < 8) left = 8;
        if (left + menuWidth > window.innerWidth - 8) left = window.innerWidth - menuWidth - 8;
        if (top + menuHeight > window.innerHeight - 8) top = rect.top - menuHeight - gap;
        if (top < 8) top = 8;

        menu.style.left = Math.round(left) + 'px';
        menu.style.top = Math.round(top) + 'px';
    };

    window.wkCloseAllMenus = function () {
        if (!activeMenu) return;

        activeMenu.classList.remove('open');
        activeMenu.style.left = '';
        activeMenu.style.top = '';

        if (activeWrapper) activeWrapper.appendChild(activeMenu);
        if (activeButton) activeButton.classList.remove('active');

        activeMenu = activeButton = activeWrapper = null;
    };

    document.addEventListener('click', function (event) {
        if (activeMenu && !activeMenu.contains(event.target) && !event.target.closest('.wk-actions-btn')) {
            wkCloseAllMenus();
        }
    });

    window.addEventListener('scroll', function () {
        if (activeMenu && activeButton) wkPositionMenu(activeButton, activeMenu);
    }, true);

    window.addEventListener('resize', function () {
        if (activeMenu && activeButton) wkPositionMenu(activeButton, activeMenu);
    });


    /* ---------------- AUTOMATIC SEARCH FILTER ---------------- */
    const searchInput = document.querySelector('.wk-search input[name="q"]');
    const searchForm = searchInput ? searchInput.closest('form') : null;
    let searchTimer = null;

    const normalize = v => String(v || '').toLowerCase().trim().replace(/\s+/g, ' ');

    function filterCardsLive(query) {
        const q = normalize(query);
        const cards = Array.from(document.querySelectorAll('.wk-list .wk-item'));
        if (!cards.length) return;

        let visible = 0;

        cards.forEach(function (card) {
            const text = normalize([
                card.dataset.title, card.dataset.description, card.dataset.category,
                card.dataset.mode, card.dataset.status, card.dataset.date, card.dataset.time
            ].join(' '));

            const match = !q || text.includes(q);
            card.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        let noResults = document.getElementById('wkLiveNoResults');

        if (q && visible === 0) {
            if (!noResults) {
                noResults = document.createElement('div');
                noResults.id = 'wkLiveNoResults';
                noResults.className = 'wk-empty wk-live-no-results';
                noResults.innerHTML =
                    '<div class="wk-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>' +
                    '<h3>No matching workshops found</h3>' +
                    '<p>Try a different title, category, mode, or status.</p>';
                document.querySelector('.wk-list').appendChild(noResults);
            }
            noResults.style.display = '';
        } else if (noResults) {
            noResults.style.display = 'none';
        }
    }

    if (searchInput && searchForm) {
        const serverSearch = normalize(@json($search));

        searchInput.addEventListener('input', function () {
            const query = this.value;

            filterCardsLive(query);
            clearTimeout(searchTimer);

            if (normalize(query) === serverSearch) return;

            searchTimer = setTimeout(function () {
                if (normalize(searchInput.value) !== normalize(query)) return;
                searchForm.submit();
            }, 550);
        });

        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(searchTimer);
                searchForm.submit();
            }
        });

        filterCardsLive(searchInput.value);
    }


    /* ---------------- DETAILS MODAL ---------------- */
    window.wkOpenDetailsModal = function (card) {
        if (!card) return;

        const d = card.dataset;
        const set = (id, value) => { document.getElementById(id).textContent = value; };

        set('wkModalTitle', d.title || 'Workshop');
        set('wkModalDescription', d.description || 'No description provided.');
        set('wkModalCategory', d.category || '—');
        set('wkModalMode', d.mode || '—');
        set('wkModalDate', d.date || '—');
        set('wkModalTime', d.time || '—');
        set('wkModalRegistrations', d.registrations || '0');
        set('wkModalCapacity', d.capacity || '—');
        set('wkModalSubmissions', d.submissions || '—');

        const status = document.getElementById('wkModalStatus');
        status.innerHTML = '<span></span>' + (d.status || '');
        status.className = 'wk-status ' + (d.statusClass || 'approved');

        document.getElementById('wkModalManageBtn').href = d.manageUrl || '#';

        wkCloseAllMenus();

        document.getElementById('wkModalOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.wkCloseDetailsModal = function (event) {
        if (event && event.target && event.currentTarget !== event.target) return;

        const overlay = document.getElementById('wkModalOverlay');
        if (overlay) overlay.classList.remove('open');

        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            wkCloseAllMenus();
            wkCloseDetailsModal();
        }
    });

});
</script>

@endsection