{{-- resources/views/mentor/trainings/index.blade.php --}}
@extends('layouts.app')
@section('title', 'My Trainings')

@section('content')

@php
    $S = \App\Models\Training::class;

    $viewTrainings = $trainings->getCollection();
    $heroTrainings = $viewTrainings->take(3);

    // label, status, stats key, css class
    $tabsList = [
        ['label' => 'All',       'status' => null,                 'key' => 'total',     'class' => 'all'],
        ['label' => 'Published', 'status' => $S::STATUS_PUBLISHED, 'key' => 'published', 'class' => 'published'],
        ['label' => 'Draft',     'status' => $S::STATUS_DRAFT,     'key' => 'draft',     'class' => 'draft'],
    ];

    $statusMap = [
        $S::STATUS_PUBLISHED => ['label' => 'Published', 'class' => 'published'],
        $S::STATUS_DRAFT     => ['label' => 'Draft',     'class' => 'draft'],
    ];

    $iconPalette = ['blue', 'purple', 'green'];
@endphp

<div class="wb-page">
    <div class="wb-container">

        {{-- ===================== ALERTS ===================== --}}
        @if (session('success'))
            <div class="wb-alert wb-alert-success">
                <div class="wb-alert-icon"><i class="fa-solid fa-check"></i></div>
                <span>{{ session('success') }}</span>
                <button type="button" class="wb-alert-close" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="wb-alert wb-alert-error">
                <div class="wb-alert-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <span>{{ session('error') }}</span>
                <button type="button" class="wb-alert-close" onclick="this.parentElement.remove()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif


        {{-- ===================== HERO ===================== --}}
        <section class="wb-hero">

            <div class="wb-hero-content">

                <span class="wb-hero-eyebrow">
                    <i class="fa-solid fa-graduation-cap"></i>
                    Mentor Programmes
                </span>

                <h1 class="wb-hero-title">
                    My <span class="blue">Trainings</span>
                </h1>

                <div class="wb-hero-description">
                    <p>Create structured learning programmes and share your expertise with learners,</p>
                    <p>Manage sessions, enrolments, and learner performance easily,</p>
                    <p>Guide your mentees step by step and make every training meaningful.</p>
                </div>

                <div class="wb-hero-actions">
                    <a href="{{ route('mentor.trainings.create') }}" class="wb-primary-btn">
                        Create Training
                    </a>
                </div>

                <div class="wb-hero-stats">

                    <div class="wb-mini-stat">
                        <div class="wb-mini-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div>
                            <p class="wb-mini-value">{{ $stats['total'] ?? 0 }}</p>
                            <p class="wb-mini-label">Total Trainings</p>
                        </div>
                    </div>

                    <div class="wb-mini-stat orange">
                        <div class="wb-mini-icon"><i class="fa-regular fa-file-lines"></i></div>
                        <div>
                            <p class="wb-mini-value">{{ $stats['draft'] ?? 0 }}</p>
                            <p class="wb-mini-label">Drafts</p>
                        </div>
                    </div>

                    <div class="wb-mini-stat green">
                        <div class="wb-mini-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div>
                            <p class="wb-mini-value">{{ $stats['published'] ?? 0 }}</p>
                            <p class="wb-mini-label">Published</p>
                        </div>
                    </div>

                </div>
            </div>


            <aside class="wb-hero-panel">

                <div class="wb-hero-panel-head">
                    <span><i class="fa-solid fa-layer-group"></i> Latest Trainings</span>
                    <small>Recent</small>
                </div>

                @forelse ($heroTrainings as $heroIndex => $heroTraining)
                    <a href="{{ route('mentor.trainings.manage', $heroTraining) }}" class="wb-hero-top-item">
                        <span class="wb-hero-rank">{{ $heroIndex + 1 }}</span>
                        <div class="wb-hero-top-text">
                            <p>{{ $heroTraining->title }}</p>
                            <small>
                                {{ $heroTraining->learners_count ?? 0 }} enrolled
                                ¡¤
                                {{ ucfirst($heroTraining->training_type) }}
                            </small>
                        </div>
                    </a>
                @empty
                    <p class="wb-hero-panel-empty">No trainings yet.</p>
                @endforelse

            </aside>

        </section>


        {{-- ===================== STATUS TABS ===================== --}}
        <div class="wb-tabs">
            <div class="wb-tabs-inner">
                @foreach ($tabsList as $tab)
                    <a href="{{ route('mentor.trainings.index', array_filter([
                            'status' => $tab['status'],
                            'q'      => $search,
                       ])) }}#training-list"
                       class="wb-tab {{ $activeStatus === $tab['status'] ? 'active' : '' }}">
                        <span>{{ $tab['label'] }}</span>
                        <b class="wb-tab-count {{ $tab['class'] }}">{{ $stats[$tab['key']] ?? 0 }}</b>
                    </a>
                @endforeach
            </div>
        </div>


        {{-- ===================== THREE COLUMN LAYOUT ===================== --}}
        <div class="wb-layout">

            {{-- ============ LEFT SIDEBAR ============ --}}
            <aside class="wb-left-sidebar">

                <div class="wb-card wb-side-card wb-left-nav-card">
                    <div class="wb-side-accent"></div>
                    <div class="wb-side-body">

                        <div class="wb-side-heading">
                            <div class="wb-side-heading-icon blue">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h3>Training Center</h3>
                                <p>Manage your programmes</p>
                            </div>
                        </div>

                        <div class="wb-left-nav">

                            <a href="{{ route('mentor.trainings.index', array_filter(['q' => $search])) }}#training-list"
                               class="wb-left-nav-item {{ !$activeStatus ? 'active' : '' }}">
                                <span class="wb-left-nav-icon blue"><i class="fa-solid fa-table-cells-large"></i></span>
                                <span>
                                    <strong>All Trainings</strong>
                                    <small>{{ $stats['total'] ?? 0 }} programmes</small>
                                </span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                            <a href="{{ route('mentor.trainings.index', array_filter(['status' => $S::STATUS_PUBLISHED, 'q' => $search])) }}#training-list"
                               class="wb-left-nav-item {{ $activeStatus === $S::STATUS_PUBLISHED ? 'active' : '' }}">
                                <span class="wb-left-nav-icon green"><i class="fa-solid fa-circle-check"></i></span>
                                <span>
                                    <strong>Published</strong>
                                    <small>{{ $stats['published'] ?? 0 }} programmes</small>
                                </span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                            <a href="{{ route('mentor.trainings.index', array_filter(['status' => $S::STATUS_DRAFT, 'q' => $search])) }}#training-list"
                               class="wb-left-nav-item {{ $activeStatus === $S::STATUS_DRAFT ? 'active' : '' }}">
                                <span class="wb-left-nav-icon purple"><i class="fa-solid fa-pen-ruler"></i></span>
                                <span>
                                    <strong>Draft</strong>
                                    <small>{{ $stats['draft'] ?? 0 }} programmes</small>
                                </span>
                                <i class="fa-solid fa-chevron-right"></i>
                            </a>

                        </div>
                    </div>
                </div>


                <div class="wb-card wb-create-side-card">
                    <div class="wb-create-side-icon"><i class="fa-solid fa-plus"></i></div>
                    <h3>Create a New Training</h3>
                    <p>Build a structured programme and guide mentees through every session.</p>
                    <a href="{{ route('mentor.trainings.create') }}" class="wb-primary-btn wb-full-btn">
                        <i class="fa-solid fa-plus"></i>
                        Create Training
                    </a>
                </div>

            </aside>


            {{-- ============ MAIN COLUMN ============ --}}
            <main class="wb-main">

                <div class="wb-card wb-list-card" id="training-list">

                    <div class="wb-list-header">

                        <div>
                            <span class="wb-section-kicker">YOUR TRAININGS</span>
                            <h2>Trainings</h2>
                            <p>Manage your learning programmes and track learner performance.</p>
                        </div>

                        <form method="GET"
                              action="{{ route('mentor.trainings.index') }}#training-list"
                              class="wb-search-form">

                            @if ($activeStatus)
                                <input type="hidden" name="status" value="{{ $activeStatus }}">
                            @endif

                            <div class="wb-search">
                                <i class="fa-solid fa-magnifying-glass"></i>

                                <input type="text"
                                       name="q"
                                       value="{{ $search }}"
                                       placeholder="Search trainings...">

                                @if ($search)
                                    <a href="{{ route('mentor.trainings.index', $activeStatus ? ['status' => $activeStatus] : []) }}#training-list"
                                       class="wb-search-clear">
                                        <i class="fa-solid fa-xmark"></i>
                                    </a>
                                @endif
                            </div>
                        </form>

                    </div>


                    <div class="wb-list">

                        @forelse ($trainings as $index => $training)

                            @php
                                $accent = $iconPalette[$index % count($iconPalette)];

                                $statusInfo = $statusMap[$training->status] ?? [
                                    'label' => ucwords(str_replace('_', ' ', $training->status)),
                                    'class' => 'approved',
                                ];

                                $thumb = $training->thumbnail_url ?: '';
                                $desc  = $training->short_description ?? $training->description ?? '';
                            @endphp

                            <article class="wb-item"
                                     data-title="{{ $training->title }}"
                                     data-description="{{ $desc ?: 'No description provided.' }}"
                                     data-category="{{ $training->category ?? '¡ª' }}"
                                     data-type="{{ strtoupper($training->training_type ?? 'TRAINING') }}"
                                     data-status="{{ $statusInfo['label'] }}"
                                     data-status-class="{{ $statusInfo['class'] }}"
                                     data-duration="{{ $training->duration ?: '¡ª' }}"
                                     data-sessions="{{ $training->sessions_count ?? $training->total_sessions ?: 0 }}"
                                     data-enrolled="{{ $training->learners_count ?? 0 }}"
                                     data-banner="{{ $thumb }}"
                                     data-manage-url="{{ route('mentor.trainings.manage', $training) }}">

                                {{-- Thumbnail --}}
                                <div class="wb-item-image">
                                    @if ($thumb)
                                        <img src="{{ $thumb }}"
                                             alt="{{ $training->title }}"
                                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                        <div class="wb-item-image-fallback {{ $accent }}" style="display:none;">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                        </div>
                                    @else
                                        <div class="wb-item-image-fallback {{ $accent }}">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                        </div>
                                    @endif
                                </div>


                                {{-- Main information --}}
                                <div class="wb-item-content">

                                    <div class="wb-item-top">
                                        <div class="wb-item-title-area">
                                            <h3>{{ $training->title }}</h3>
                                            <p>{{ \Illuminate\Support\Str::limit($desc, 110) }}</p>
                                        </div>
                                    </div>


                                    <div class="wb-tags">
                                        @if (!empty($training->category))
                                            <span class="wb-tag category">
                                                <i class="fa-solid fa-layer-group"></i>
                                                {{ strtoupper($training->category) }}
                                            </span>
                                        @endif

                                        <span class="wb-tag type">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                            {{ strtoupper($training->training_type ?? 'TRAINING') }}
                                        </span>

                                        <span class="wb-status {{ $statusInfo['class'] }}">
                                            <span></span>
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </div>


                                    <div class="wb-meta">
                                        <span>
                                            <i class="fa-solid fa-list-check"></i>
                                            {{ $training->sessions_count ?? $training->total_sessions ?: 0 }} sessions
                                        </span>

                                        <span>
                                            <i class="fa-solid fa-users"></i>
                                            {{ $training->learners_count ?? 0 }} enrolled
                                        </span>
                                    </div>

                                </div>


                                {{-- Actions --}}
                                <div class="wb-actions" onclick="event.stopPropagation();">

                                    <button type="button"
                                            class="wb-actions-btn"
                                            aria-label="More actions"
                                            onclick="wbToggleActions(this, event)">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>

                                    <div class="wb-actions-menu">

                                        <div class="wb-menu-header">
                                            <span>Manage Training</span>
                                            <button type="button" onclick="wbCloseAllMenus()">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </div>

                                        <a href="{{ route('mentor.trainings.show', $training) }}" class="wb-menu-item">
                                            <span class="wb-menu-icon blue"><i class="fa-regular fa-eye"></i></span>
                                            <span>
                                                <strong>View Training</strong>
                                                <small>See full training details</small>
                                            </span>
                                        </a>

                                        <a href="{{ route('mentor.trainings.manage', $training) }}" class="wb-menu-item">
                                            <span class="wb-menu-icon green"><i class="fa-solid fa-chart-line"></i></span>
                                            <span>
                                                <strong>Learners &amp; Performance</strong>
                                                <small>Track enrolments and progress</small>
                                            </span>
                                        </a>

                                        <a href="{{ route('mentor.trainings.edit', $training) }}" class="wb-menu-item">
                                            <span class="wb-menu-icon purple"><i class="fa-solid fa-pen"></i></span>
                                            <span>
                                                <strong>Edit Training</strong>
                                                <small>Update programme details</small>
                                            </span>
                                        </a>

                                        @if ($training->status === $S::STATUS_DRAFT)
                                            <form action="{{ route('mentor.trainings.submit', $training) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="wb-menu-item">
                                                    <span class="wb-menu-icon orange"><i class="fa-regular fa-paper-plane"></i></span>
                                                    <span>
                                                        <strong>Publish Training</strong>
                                                        <small>Make it visible to learners</small>
                                                    </span>
                                                </button>
                                            </form>
                                        @endif

                                        <div class="wb-menu-divider"></div>

                                        <form action="{{ route('mentor.trainings.destroy', $training) }}"
                                              method="POST"
                                              onsubmit="return confirm('Delete this training and all its content? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="wb-menu-item danger">
                                                <span class="wb-menu-icon red"><i class="fa-regular fa-trash-can"></i></span>
                                                <span>
                                                    <strong>Delete Training</strong>
                                                    <small>This action cannot be undone</small>
                                                </span>
                                            </button>
                                        </form>

                                    </div>
                                </div>


                                {{-- Clickable details layer --}}
                                <button type="button"
                                        class="wb-item-click"
                                        onclick="wbOpenDetailsModal(this.closest('.wb-item'))"
                                        aria-label="View training details">
                                </button>

                            </article>

                        @empty

                            <div class="wb-empty">
                                <div class="wb-empty-icon"><i class="fa-solid fa-book-open"></i></div>
                                <h3>No trainings found</h3>
                                <p>No trainings match this filter. Create a programme to get started.</p>
                            </div>

                        @endforelse

                    </div>

                    @if ($trainings->total() > 0)
                        <div class="wb-results-footer">
                            <span>
                                Showing <strong>{{ $trainings->firstItem() }}</strong>
                                to <strong>{{ $trainings->lastItem() }}</strong>
                                of <strong>{{ $trainings->total() }}</strong> trainings
                            </span>
                            @if ($search)
                                <span class="wb-results-query">Results for ¡È{{ $search }}¡É</span>
                            @endif
                        </div>
                    @endif

                    {{-- Pagination --}}
                    @if ($trainings->hasPages())

                        @php
                            $pgCurrent = $trainings->currentPage();
                            $pgLast    = $trainings->lastPage();

                            $pgPages = collect([1, $pgLast, $pgCurrent - 1, $pgCurrent, $pgCurrent + 1])
                                ->filter(fn ($p) => $p >= 1 && $p <= $pgLast)
                                ->unique()
                                ->sort()
                                ->values();

                            $pgPrevShown = null;
                        @endphp

                        <div class="wb-pagination" id="training-pagination">
                            <nav class="wb-pager" role="navigation" aria-label="Pagination">

                                @if ($trainings->onFirstPage())
                                    <span class="wb-pager-btn disabled" aria-disabled="true" aria-label="Previous page">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </span>
                                @else
                                    <a href="{{ $trainings->appends(request()->query())->previousPageUrl() }}#training-pagination" class="wb-pager-btn" rel="prev" aria-label="Previous page">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach ($pgPages as $pgPage)
                                    @if ($pgPrevShown !== null && $pgPage - $pgPrevShown > 1)
                                        <span class="wb-pager-dots">&hellip;</span>
                                    @endif

                                    @if ($pgPage === $pgCurrent)
                                        <span class="wb-pager-btn active" aria-current="page">{{ $pgPage }}</span>
                                    @else
                                        <a href="{{ $trainings->appends(request()->query())->url($pgPage) }}#training-pagination" class="wb-pager-btn" aria-label="Go to page {{ $pgPage }}">{{ $pgPage }}</a>
                                    @endif

                                    @php $pgPrevShown = $pgPage; @endphp
                                @endforeach

                                @if ($trainings->hasMorePages())
                                    <a href="{{ $trainings->appends(request()->query())->nextPageUrl() }}#training-pagination" class="wb-pager-btn" rel="next" aria-label="Next page">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="wb-pager-btn disabled" aria-disabled="true" aria-label="Next page">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </span>
                                @endif

                            </nav>
                        </div>

                    @endif

                </div>
            </main>


            {{-- ============ RIGHT SIDEBAR ============ --}}
            <aside class="wb-sidebar">

                {{-- Quick Actions --}}
                <div class="wb-card wb-side-card">
                    <div class="wb-side-accent"></div>
                    <div class="wb-side-body">

                        <div class="wb-side-heading">
                            <div class="wb-side-heading-icon blue"><i class="fa-solid fa-bolt"></i></div>
                            <div>
                                <h3>Quick Actions</h3>
                                <p>Manage your programmes</p>
                            </div>
                        </div>

                        <a href="{{ route('mentor.trainings.create') }}" class="wb-quick">
                            <span class="wb-quick-icon blue"><i class="fa-solid fa-graduation-cap"></i></span>
                            <span>
                                <strong>Create a Training</strong>
                                <small>Build a new programme</small>
                            </span>
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>

                    </div>
                </div>


                {{-- Overview --}}
                <div class="wb-card wb-side-card">
                    <div class="wb-side-accent purple"></div>
                    <div class="wb-side-body">

                        <div class="wb-side-heading">
                            <div class="wb-side-heading-icon purple"><i class="fa-solid fa-chart-pie"></i></div>
                            <div>
                                <h3>Training Overview</h3>
                                <p>Your programme statistics</p>
                            </div>
                        </div>

                        <div class="wb-overview">
                            <div class="wb-overview-row">
                                <span><i class="dot blue"></i> Total Trainings</span>
                                <strong>{{ $stats['total'] ?? 0 }}</strong>
                            </div>
                            <div class="wb-overview-row">
                                <span><i class="dot green"></i> Published</span>
                                <strong>{{ $stats['published'] ?? 0 }}</strong>
                            </div>
                            <div class="wb-overview-row">
                                <span><i class="dot orange"></i> Draft</span>
                                <strong>{{ $stats['draft'] ?? 0 }}</strong>
                            </div>
                        </div>

                    </div>
                </div>


                {{-- Tips --}}
                <div class="wb-card wb-tip-card">
                    <div class="wb-tip-icon"><i class="fa-regular fa-lightbulb"></i></div>
                    <div>
                        <h3>Tips for a Successful Training</h3>
                        <ul>
                            <li>Define clear learning outcomes</li>
                            <li>Break content into short sessions</li>
                            <li>Add a clear, appealing thumbnail</li>
                            <li>Track learner progress regularly</li>
                            <li>Keep your content up to date</li>
                        </ul>
                    </div>
                </div>

            </aside>

        </div>
    </div>
</div>


{{-- ===================== DETAILS MODAL ===================== --}}
<div class="wb-modal-overlay" id="wbModalOverlay" onclick="wbCloseDetailsModal(event)">
    <div class="wb-modal" onclick="event.stopPropagation()">

        <button type="button" class="wb-modal-close" onclick="wbCloseDetailsModal()">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div id="wbModalCover" class="wb-modal-cover" style="display:none;"></div>

        <div class="wb-modal-body">

            <span id="wbModalStatus" class="wb-status mb-3"></span>

            <h2 id="wbModalTitle"></h2>

            <div class="wb-modal-tags">
                <span id="wbModalCategory" class="wb-tag category"></span>
                <span id="wbModalType" class="wb-tag type"></span>
            </div>

            <p id="wbModalDescription" class="wb-modal-description"></p>

            <div class="wb-modal-info">
                <div>
                    <span class="icon"><i class="fa-regular fa-clock"></i></span>
                    <span><small>Duration</small><strong id="wbModalDuration"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-solid fa-list-check"></i></span>
                    <span><small>Sessions</small><strong id="wbModalSessions"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-solid fa-users"></i></span>
                    <span><small>Enrolled</small><strong id="wbModalEnrolled"></strong></span>
                </div>
                <div>
                    <span class="icon"><i class="fa-solid fa-circle-info"></i></span>
                    <span><small>Status</small><strong id="wbModalStatusText"></strong></span>
                </div>
            </div>

            <a href="#" id="wbModalManageBtn" class="wb-primary-btn wb-modal-meeting">
                <i class="fa-solid fa-chart-line"></i>
                Learners &amp; Performance
            </a>

        </div>
    </div>
</div>


<style>

/* ============================ VARIABLES ============================ */
:root {
    --wb-primary: #3376F2;
    --wb-primary-dark: #245FD0;
    --wb-purple: #7257E8;
    --wb-green: #22B573;
    --wb-orange: #F5A623;
    --wb-red: #EF5350;
    --wb-bg: #F7F9FD;
    --wb-text: #17213A;
    --wb-muted: #7B879A;
    --wb-border: #E7ECF4;
    --wb-radius: 15px;
    --wb-shadow: 0 6px 24px rgba(35, 61, 105, .055);
}

/* ============================ PAGE ============================ */
.wb-page {
    width: 100%;
    min-height: 100vh;
    background: var(--wb-bg);
    color: var(--wb-text);
    padding: 30px 28px 60px;
    font-family: inherit;
    font-size: 13px;
}

.wb-container { width: 100%; max-width: 1800px; margin: 0 auto; }

/* ============================ ALERT ============================ */
.wb-alert {
    display: flex; align-items: center; gap: 12px;
    padding: 13px 16px; margin-bottom: 18px;
    border-radius: 11px; font-size: 14px; font-weight: 600;
}
.wb-alert-success { background: #ECFBF3; color: #168052; border: 1px solid #CDEEDC; }
.wb-alert-error   { background: #FFF0F1; color: #C62F2B; border: 1px solid #F8D0D2; }
.wb-alert-icon {
    width: 30px; height: 30px; flex: 0 0 30px;
    display: flex; align-items: center; justify-content: center;
    background: #D8F5E6; border-radius: 50%;
}
.wb-alert-error .wb-alert-icon { background: #FBDADB; }
.wb-alert-close { margin-left: auto; border: 0; background: transparent; color: inherit; cursor: pointer; }

/* ============================ HERO ============================ */
.wb-hero {
    position: relative; overflow: hidden;
    display: grid;
    grid-template-columns: minmax(0, 1.3fr) minmax(0, .7fr);
    gap: 36px; align-items: center;
    padding: 44px 46px; margin-bottom: 20px;
    border-radius: 22px; color: var(--wb-text);
    border: 1px solid #DCE6F7; background: #FFFFFF;
    box-shadow: 0 8px 26px rgba(51, 118, 242, .08);
}
.wb-hero::after {
    content: ""; position: absolute;
    width: 400px; height: 400px; right: -120px; top: -170px;
    border-radius: 50%; background: rgba(143, 180, 255, .3);
    pointer-events: none;
}
.wb-hero-content, .wb-hero-panel { position: relative; z-index: 2; min-width: 0; }

.wb-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 7px 14px; margin-bottom: 15px;
    border-radius: 999px; background: #fff; border: 1px solid #D6E3FB;
    color: var(--wb-primary); font-size: 13px; font-weight: 700;
    letter-spacing: .04em; text-transform: uppercase;
}
.wb-hero-title {
    margin: 0; font-size: 46px; line-height: 1.12;
    font-weight: 800; letter-spacing: -1px; color: #17213A;
}
.wb-hero-title .blue {
    background: linear-gradient(90deg, #3376F2, #7257E8);
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent; color: transparent;
}
.wb-hero-description {
    max-width: 600px; margin: 12px 0 23px;
    color: #64748b; font-size: 14px; line-height: 1.7;
}
.wb-hero-description p { margin: 0; }
.wb-hero-actions { margin-bottom: 24px; }
.wb-hero-stats { display: flex; flex-wrap: wrap; gap: 12px; }

.wb-mini-stat {
    display: flex; align-items: center; gap: 11px;
    min-width: 155px; padding: 12px 16px;
    border-radius: 12px; background: #fff; border: 1px solid #E3EAF6;
    box-shadow: 0 5px 14px rgba(35, 61, 105, .05);
}
.wb-mini-icon {
    width: 38px; height: 38px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 9px; background: #EEF4FF; color: var(--wb-primary); font-size: 15px;
}
.wb-mini-stat.orange .wb-mini-icon { background: #FFF6E7; color: var(--wb-orange); }
.wb-mini-stat.green .wb-mini-icon  { background: #EAF9F2; color: var(--wb-green); }
.wb-mini-value { margin: 0; font-size: 22px; line-height: 1; font-weight: 800; color: #25304A; }
.wb-mini-label { margin: 4px 0 0; font-size: 12px; color: #8993A4; }

.wb-hero-panel {
    padding: 19px; border-radius: 16px;
    background: rgba(255,255,255,.85); border: 1px solid #DCE6F7;
    box-shadow: 0 10px 26px rgba(51, 118, 242, .12);
}
.wb-hero-panel-head {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 12px; font-size: 14px; font-weight: 700; color: #1F2937;
}
.wb-hero-panel-head i { color: var(--wb-orange); margin-right: 7px; }
.wb-hero-panel-head small { font-size: 12px; font-weight: 600; color: #8993A4; }

.wb-hero-top-item {
    display: flex; align-items: center; gap: 12px;
    padding: 12px; margin-top: 8px; border-radius: 11px;
    background: #F5F8FF; text-decoration: none;
    transition: background .15s ease, transform .15s ease;
}
.wb-hero-top-item:hover { background: #E8F0FF; transform: translateX(3px); }
.wb-hero-rank {
    width: 30px; height: 30px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px; background: linear-gradient(145deg, #5C8DFF, #7A5CF0);
    color: #fff; font-size: 13px; font-weight: 800;
}
.wb-hero-top-text { min-width: 0; }
.wb-hero-top-text p {
    margin: 0; font-size: 13px; font-weight: 700; color: #1F2937;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.wb-hero-top-text small { display: block; margin-top: 3px; font-size: 12px; color: #8993A4; }
.wb-hero-panel-empty { margin: 0; padding: 10px 0; font-size: 13px; color: #8993A4; }

/* ============================ PRIMARY BUTTON ============================ */
.wb-primary-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 9px;
    padding: 12px 19px; border: 0; border-radius: 9px;
    background: var(--wb-primary); color: #fff;
    font-size: 14px; font-weight: 700; text-decoration: none;
    box-shadow: 0 6px 15px rgba(51,118,242,.22);
    transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
}
.wb-primary-btn:hover {
    color: #fff; background: var(--wb-primary-dark);
    transform: translateY(-1px); box-shadow: 0 9px 20px rgba(51,118,242,.28);
}
.wb-full-btn { width: 100%; margin-bottom: 12px; }

/* ============================ TABS ============================ */
.wb-tabs {
    width: 100%; margin-bottom: 18px;
    border-bottom: 1px solid #DDE3EC; display: flex; justify-content: center;
}
.wb-tabs-inner {
    display: flex; align-items: center; justify-content: center; gap: 30px;
    width: 100%; overflow-x: auto; scrollbar-width: none;
}
.wb-tabs-inner::-webkit-scrollbar { display: none; }
.wb-tab {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 2px 13px; color: #687386; font-size: 14px; font-weight: 600;
    text-decoration: none; white-space: nowrap;
    border-bottom: 2px solid transparent; flex-shrink: 0;
}
.wb-tab:hover { color: var(--wb-primary); }
.wb-tab.active { color: var(--wb-primary); border-bottom-color: var(--wb-primary); }
.wb-tab-count {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 24px; height: 23px; padding: 0 7px; border-radius: 99px; font-size: 11px;
}
.wb-tab-count.all       { background: #F1EEFF; color: var(--wb-purple); }
.wb-tab-count.draft     { background: #F1F3F7; color: #5B6577; }
.wb-tab-count.pending   { background: #FFF4E1; color: #C27A00; }
.wb-tab-count.approved  { background: #EEF4FF; color: var(--wb-primary); }
.wb-tab-count.rejected  { background: #FFF0F1; color: var(--wb-red); }
.wb-tab-count.published { background: #EAF9F2; color: var(--wb-green); }

/* ============================ LAYOUT ============================ */
.wb-layout {
    display: grid;
    grid-template-columns: 255px minmax(0,1fr) 315px;
    gap: 20px; align-items: start;
}
.wb-main, .wb-sidebar, .wb-left-sidebar { min-width: 0; }

.wb-card {
    background: #fff; border: 1px solid var(--wb-border);
    border-radius: var(--wb-radius); box-shadow: var(--wb-shadow);
}
.wb-list-card { overflow: hidden; }

/* ============================ LEFT SIDEBAR ============================ */
.wb-left-sidebar { display: flex; flex-direction: column; gap: 18px; position: sticky; top: 20px; }
.wb-left-nav { margin-top: 17px; }
.wb-left-nav-item {
    display: flex; align-items: center; gap: 10px;
    padding: 10px; margin-bottom: 5px; border-radius: 10px; text-decoration: none;
    transition: background .15s ease, transform .15s ease;
}
.wb-left-nav-item:hover { background: #F7F9FF; transform: translateX(2px); }
.wb-left-nav-item.active { background: #EEF4FF; }
.wb-left-nav-item > span:nth-child(2) { display: flex; flex-direction: column; flex: 1; min-width: 0; }
.wb-left-nav-item strong { color: #374151; font-size: 12px; font-weight: 700; }
.wb-left-nav-item small { margin-top: 2px; color: #9AA3B2; font-size: 10px; }
.wb-left-nav-item > i { color: #AAB2C0; font-size: 9px; }
.wb-left-nav-icon {
    width: 35px; height: 35px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 9px; font-size: 12px;
}
.wb-left-nav-icon.blue   { background: #EEF4FF; color: var(--wb-primary); }
.wb-left-nav-icon.green  { background: #EAF9F2; color: var(--wb-green); }
.wb-left-nav-icon.orange { background: #FFF5E5; color: var(--wb-orange); }
.wb-left-nav-icon.red    { background: #FFF0F1; color: var(--wb-red); }
.wb-left-nav-icon.purple { background: #F3EFFF; color: var(--wb-purple); }

.wb-create-side-card {
    padding: 20px; text-align: center;
    background: linear-gradient(145deg, #FFFFFF, #F7FAFF);
}
.wb-create-side-icon {
    width: 43px; height: 43px; margin: 0 auto 11px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 12px; background: #EEF4FF; color: var(--wb-primary); font-size: 16px;
}
.wb-create-side-card h3 { margin: 0 0 6px; color: #26314A; font-size: 14px; font-weight: 700; }
.wb-create-side-card p { margin: 0 0 16px; color: #8993A4; font-size: 11px; line-height: 1.55; }

/* ============================ LIST HEADER ============================ */
.wb-list-header {
    display: flex; align-items: flex-end; justify-content: space-between; gap: 20px;
    padding: 21px 20px 18px; border-bottom: 1px solid #EEF1F5;
}
.wb-section-kicker {
    display: block; margin-bottom: 5px; color: var(--wb-primary);
    font-size: 11px; font-weight: 800; letter-spacing: .09em;
}
.wb-list-header h2 { margin: 0; font-size: 19px; font-weight: 700; color: #1F2937; }
.wb-list-header p { margin: 5px 0 0; color: #8A94A6; font-size: 12px; }

.wb-search-form { width: 290px; flex-shrink: 0; min-width: 0; }
.wb-search {
    position: relative; display: flex; align-items: center;
    width: 100%; max-width: 100%; height: 43px;
    border: 1px solid #E0E5ED; border-radius: 9px; background: #fff;
}
.wb-search > i { margin-left: 12px; color: #8D98AA; font-size: 13px; }
.wb-search input {
    width: 100%; height: 100%; min-width: 0; padding: 0 10px;
    border: 0; outline: 0; background: transparent; color: #374151;
    -webkit-appearance: none; appearance: none;
    font-size: 16px !important; line-height: 1.35;
}
.wb-search input::placeholder { color: #9CA3AF; }
.wb-search-clear { margin-right: 10px; color: #9CA3AF; text-decoration: none; }

/* ============================ LIST + CARD ============================ */
.wb-list {
    position: relative; display: flex; flex-direction: column;
    gap: 14px; padding: 16px; background: #F7F9FD;
}
.wb-item {
    position: relative; display: flex; align-items: center; gap: 15px;
    width: 100%; min-height: 118px; padding: 17px;
    border: 1px solid #E4E9F1; border-radius: 15px; background: #FFFFFF;
    box-shadow: 0 4px 15px rgba(35, 61, 105, .045);
    transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
}
.wb-item:hover {
    border-color: #D3DFF4;
    box-shadow: 0 9px 25px rgba(35, 61, 105, .085);
    transform: translateY(-2px);
}
.wb-item-image {
    position: relative; width: 75px; height: 75px; flex-shrink: 0;
    border-radius: 12px; overflow: hidden;
}
.wb-item-image img { width: 100%; height: 100%; object-fit: cover; }
.wb-item-image-fallback {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    border-radius: 12px; font-size: 22px;
}
.wb-item-image-fallback.blue   { background: #EEF4FF; color: var(--wb-primary); }
.wb-item-image-fallback.purple { background: #F3EFFF; color: var(--wb-purple); }
.wb-item-image-fallback.green  { background: #EAF9F2; color: var(--wb-green); }

.wb-item-content { position: relative; z-index: 2; min-width: 0; flex: 1; }
.wb-item-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.wb-item-title-area { min-width: 0; }
.wb-item-title-area h3 {
    margin: 0 0 5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    color: #1F2937; font-size: 16px; font-weight: 700;
}
.wb-item-title-area p {
    max-width: 650px; margin: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    color: #7B8799; font-size: 13px;
}
.wb-tags { display: flex; align-items: center; flex-wrap: wrap; gap: 6px; margin-top: 10px; }
.wb-tag {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 8px; border-radius: 6px;
    font-size: 10px; font-weight: 700; letter-spacing: .02em;
}
.wb-tag.category { background: #EAF9F2; color: #14925D; }
.wb-tag.type     { background: #EEF4FF; color: var(--wb-primary); }

.wb-status {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 8px; border-radius: 99px; font-size: 10px; font-weight: 700;
}
.wb-status > span { width: 5px; height: 5px; border-radius: 50%; }
.wb-status.published { background: #EAF9F2; color: #14925D; }
.wb-status.published > span { background: var(--wb-green); }
.wb-status.approved { background: #EEF4FF; color: var(--wb-primary); }
.wb-status.approved > span { background: var(--wb-primary); }
.wb-status.pending { background: #FFF5E5; color: #B97800; }
.wb-status.pending > span { background: var(--wb-orange); }
.wb-status.rejected { background: #FFF0F1; color: var(--wb-red); }
.wb-status.rejected > span { background: var(--wb-red); }
.wb-status.draft { background: #F1F3F7; color: #5B6577; }
.wb-status.draft > span { background: #98A1B2; }

.wb-meta {
    display: flex; align-items: center; flex-wrap: wrap; gap: 15px;
    margin-top: 9px; color: #8A94A6; font-size: 11px;
}
.wb-meta span { display: inline-flex; align-items: center; gap: 5px; }
.wb-meta i { color: #8995A8; }

/* ============================ ACTION MENU ============================ */
.wb-actions { position: relative; z-index: 50; align-self: flex-start; flex-shrink: 0; }
.wb-actions-btn {
    width: 35px; height: 35px;
    display: flex; align-items: center; justify-content: center;
    border: 1px solid #E7EAF0; border-radius: 8px;
    background: #F8F9FB; color: #667085; cursor: pointer; transition: all .15s ease;
}
.wb-actions-btn:hover, .wb-actions-btn.active {
    background: #EEF4FF; border-color: #D5E2FF; color: var(--wb-primary);
}
.wb-actions-menu {
    display: none; position: fixed; width: 255px; max-width: calc(100vw - 16px);
    background: #fff; border: 1px solid #E3E8F0; border-radius: 12px;
    box-shadow: 0 16px 45px rgba(20,35,65,.16), 0 3px 10px rgba(20,35,65,.06);
    z-index: 999999; overflow: hidden;
}
.wb-actions-menu.open { display: block; animation: wbMenuIn .15s ease; }
@keyframes wbMenuIn {
    from { opacity: 0; transform: translateY(-4px) scale(.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
.wb-menu-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 11px 12px; background: #FAFBFD; border-bottom: 1px solid #EEF1F5;
}
.wb-menu-header span {
    color: #6B7280; font-size: 10px; font-weight: 800;
    text-transform: uppercase; letter-spacing: .06em;
}
.wb-menu-header button {
    width: 25px; height: 25px; display: flex; align-items: center; justify-content: center;
    border: 0; border-radius: 6px; background: transparent; color: #9CA3AF; cursor: pointer;
}
.wb-menu-header button:hover { background: #EEF1F5; color: #374151; }
.wb-menu-item {
    display: flex; align-items: center; gap: 10px; width: 100%;
    padding: 10px 12px; border: 0; background: #fff;
    text-align: left; text-decoration: none; cursor: pointer;
}
.wb-menu-item:hover { background: #F8FAFF; }
.wb-menu-item > span:last-child { display: flex; flex-direction: column; min-width: 0; }
.wb-menu-item strong { color: #374151; font-size: 12px; font-weight: 700; }
.wb-menu-item small { margin-top: 2px; color: #98A1B2; font-size: 10px; }
.wb-menu-icon {
    width: 32px; height: 32px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px; font-size: 11px;
}
.wb-menu-icon.blue,   .wb-side-heading-icon.blue,   .wb-quick-icon.blue   { background: #EEF4FF; color: var(--wb-primary); }
.wb-menu-icon.green,  .wb-quick-icon.green  { background: #EAF9F2; color: var(--wb-green); }
.wb-menu-icon.purple, .wb-side-heading-icon.purple, .wb-quick-icon.purple { background: #F3EFFF; color: var(--wb-purple); }
.wb-menu-icon.orange { background: #FFF5E5; color: var(--wb-orange); }
.wb-menu-icon.red    { background: #FFF0F1; color: var(--wb-red); }
.wb-menu-divider { height: 1px; margin: 3px 12px; background: #EEF1F5; }
.wb-menu-item.danger strong { color: var(--wb-red); }
.wb-menu-item.danger:hover { background: #FFF8F8; }

.wb-item-click {
    position: absolute; inset: 0; width: 100%; height: 100%;
    border: 0; background: transparent; cursor: pointer; z-index: 1;
}
.wb-item-image, .wb-item-content, .wb-actions { position: relative; }
.wb-item-image, .wb-item-content { z-index: 2; }

/* ============================ EMPTY ============================ */
.wb-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 70px 25px; text-align: center; background: #FFFFFF; border-radius: 14px;
}
.wb-empty-icon {
    width: 65px; height: 65px; margin-bottom: 14px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 18px; background: #EEF4FF; color: var(--wb-primary); font-size: 24px;
}
.wb-empty h3 { margin: 0 0 7px; color: #26314A; font-size: 17px; }
.wb-empty p { margin: 0 0 18px; color: #8A94A6; font-size: 13px; }
.wb-live-no-results { width: 100%; }

/* ============================ PAGINATION ============================ */
.wb-pagination {
    display: flex; justify-content: center; max-width: 100%;
    padding: 16px 15px; border-top: 1px solid #EEF1F5; background: #FFFFFF;
}
.wb-pager { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 7px; }
.wb-pager-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 34px; height: 34px; border: 1px solid #E7ECF4; border-radius: 9px;
    background: #FFFFFF; color: #35405C; font-size: 13px; font-weight: 600; line-height: 1;
    text-decoration: none; box-shadow: 0 1px 2px rgba(35, 61, 105, .04);
    transition: background .15s ease, border-color .15s ease, color .15s ease, transform .15s ease;
}
.wb-pager-btn i { font-size: 10px; }
a.wb-pager-btn:hover { background: #F3F7FF; border-color: #B9CFFB; color: var(--wb-primary); transform: translateY(-1px); }
.wb-pager-btn.active {
    background: var(--wb-primary); border-color: var(--wb-primary); color: #FFFFFF;
    box-shadow: 0 4px 10px rgba(51, 118, 242, .25);
}
.wb-pager-btn.disabled {
    background: #F4F6FB; border-color: #EBEFF6; color: #C2CBDA; box-shadow: none; cursor: not-allowed;
}
.wb-pager-dots {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 18px; height: 34px; color: #98A2B3; font-weight: 700;
}

/* ============================ RIGHT SIDEBAR ============================ */
.wb-sidebar { display: flex; flex-direction: column; gap: 18px; }
.wb-side-card { overflow: hidden; }
.wb-side-accent { height: 3px; width: 100%; background: var(--wb-primary); }
.wb-side-accent.purple { background: var(--wb-purple); }
.wb-side-body { padding: 18px; }
.wb-side-heading { display: flex; align-items: center; gap: 10px; }
.wb-side-heading-icon {
    width: 35px; height: 35px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 9px; font-size: 12px;
}
.wb-side-heading h3 { margin: 0; color: #26314A; font-size: 14px; font-weight: 700; }
.wb-side-heading p { margin: 3px 0 0; color: #9AA3B2; font-size: 10px; }

.wb-quick {
    display: flex; align-items: center; gap: 10px;
    padding: 10px; margin-top: 6px; border-radius: 9px; text-decoration: none;
    transition: background .15s ease;
}
.wb-quick:hover { background: #F8FAFF; }
.wb-quick-icon {
    width: 35px; height: 35px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px; font-size: 12px;
}
.wb-quick > span:nth-child(2) { display: flex; flex-direction: column; flex: 1; }
.wb-quick strong { color: #374151; font-size: 12px; }
.wb-quick small { margin-top: 2px; color: #9AA3B2; font-size: 10px; }
.wb-quick > i { color: #AAB2C0; font-size: 9px; }

.wb-overview { margin-top: 17px; }
.wb-overview-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 0; border-bottom: 1px solid #F1F3F6; color: #586273; font-size: 12px;
}
.wb-overview-row:last-child { border-bottom: 0; }
.wb-overview-row span { display: flex; align-items: center; gap: 8px; }
.wb-overview-row strong { color: #26314A; font-size: 13px; }
.dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
.dot.blue { background: var(--wb-primary); }
.dot.green { background: var(--wb-green); }
.dot.orange { background: var(--wb-orange); }
.dot.red { background: var(--wb-red); }

.wb-tip-card {
    display: flex; gap: 12px; padding: 18px;
    background: linear-gradient(135deg, #FFFFFF, #FAF9FF);
}
.wb-tip-icon {
    width: 35px; height: 35px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    border-radius: 9px; background: #FFF6E7; color: var(--wb-orange);
}
.wb-tip-card h3 { margin: 0 0 8px; color: #374151; font-size: 13px; }
.wb-tip-card ul { margin: 0; padding-left: 16px; }
.wb-tip-card li { margin-bottom: 5px; color: #7B8799; font-size: 10px; line-height: 1.45; }

/* ============================ MODAL ============================ */
.wb-modal-overlay {
    position: fixed; inset: 0; z-index: 1000000; display: none;
    align-items: center; justify-content: center; padding: 20px;
    background: rgba(17,24,39,.55); backdrop-filter: blur(3px);
    overflow-y: auto; -webkit-overflow-scrolling: touch;
}
.wb-modal-overlay.open { display: flex; }
.wb-modal {
    position: relative; width: min(550px, calc(100vw - 24px)); max-width: 100%;
    max-height: 90vh; overflow-y: auto; border-radius: 17px; background: #fff;
    box-shadow: 0 25px 70px rgba(0,0,0,.22); animation: wbModalIn .2s ease;
}
@keyframes wbModalIn {
    from { opacity: 0; transform: translateY(15px) scale(.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
.wb-modal-close {
    position: absolute; top: 12px; right: 12px; z-index: 5;
    width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
    border: 0; border-radius: 50%; background: rgba(255,255,255,.94);
    color: #4B5563; cursor: pointer; box-shadow: 0 3px 10px rgba(0,0,0,.1);
}
.wb-modal-cover { width: 100%; height: 210px; overflow: hidden; }
.wb-modal-cover img { display: block; width: 100%; height: 100%; object-fit: cover; }
.wb-modal-body { padding: 25px; }
.wb-modal-body h2 { margin: 0 0 12px; color: #1F2937; font-size: 22px; font-weight: 700; }
.wb-modal-tags { display: flex; gap: 7px; flex-wrap: wrap; }
.wb-modal-description { margin: 16px 0 20px; color: #727D8E; font-size: 14px; line-height: 1.7; }
.wb-modal-info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px; }
.wb-modal-info > div {
    display: flex; align-items: center; gap: 10px;
    padding: 11px; border: 1px solid #EDF0F4; border-radius: 9px;
}
.wb-modal-info .icon {
    width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;
    border-radius: 8px; background: #EEF4FF; color: var(--wb-primary); font-size: 11px;
}
.wb-modal-info small { display: block; color: #9AA3B2; font-size: 10px; }
.wb-modal-info strong { display: block; margin-top: 2px; color: #374151; font-size: 12px; }
.wb-modal-meeting { width: 100%; }

/* ============================ SAFETY / iOS ============================ */
html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
body { overflow-x: hidden; }
.wb-page, .wb-page *, .wb-container, .wb-layout, .wb-hero, .wb-card, .wb-item, .wb-modal { box-sizing: border-box; }
.wb-page img { max-width: 100%; }
.wb-item-title-area h3, .wb-item-title-area p, .wb-list-header h2, .wb-list-header p,
.wb-side-heading h3, .wb-side-heading p, .wb-create-side-card h3, .wb-create-side-card p,
.wb-hero-title, .wb-hero-description { overflow-wrap: anywhere; word-break: break-word; }

/* ============================ RESPONSIVE ============================ */
@media (max-width: 1350px) {
    .wb-layout { grid-template-columns: 225px minmax(0,1fr) 285px; gap: 16px; }
    .wb-page { padding-left: 20px; padding-right: 20px; }
    .wb-hero { gap: 25px; padding: 38px 35px; }
    .wb-hero-title { font-size: 40px; }
}

@media (max-width: 1150px) {
    .wb-layout { grid-template-columns: 220px minmax(0,1fr); }
    .wb-sidebar { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); align-items: start; }
    .wb-tip-card { grid-column: 1 / -1; }
    .wb-left-sidebar { position: static; }
    .wb-hero { grid-template-columns: 1fr; }
    .wb-hero-panel { width: 100%; max-width: none; }
    .wb-search-form { width: 100%; max-width: 420px; }
}

@media (max-width: 900px) {
    .wb-page { padding-left: 15px; padding-right: 15px; }
    .wb-layout { grid-template-columns: 1fr; }
    .wb-left-sidebar { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); align-items: start; }
    .wb-sidebar { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .wb-left-nav-card { grid-column: span 2; }
    .wb-tip-card { grid-column: span 2; }
    .wb-hero { gap: 20px; }
    .wb-hero-title { font-size: 36px; }
    .wb-mini-stat { min-width: 0; flex: 1 1 0; }
    .wb-item { align-items: flex-start; }
    .wb-item-content { overflow: hidden; }
}

@media (max-width: 700px) {
    .wb-page { padding: 12px 10px 35px; overflow-x: hidden; }
    .wb-hero { padding: 24px 18px; margin-bottom: 16px; border-radius: 16px; gap: 18px; }
    .wb-hero-title { font-size: clamp(25px, 7vw, 32px); line-height: 1.16; letter-spacing: -.5px; }
    .wb-hero-description { max-width: 100%; font-size: 13px; line-height: 1.65; }
    .wb-hero-actions .wb-primary-btn { width: 100%; }
    .wb-hero-panel { display: block; padding: 13px; overflow: hidden; }
    .wb-hero-stats { display: grid; grid-template-columns: 1fr; gap: 8px; }
    .wb-mini-stat { width: 100%; min-width: 0; padding: 10px 12px; }

    .wb-tabs { overflow: hidden; justify-content: flex-start; }
    .wb-tabs-inner { width: max-content; min-width: 100%; justify-content: flex-start; gap: 20px; overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .wb-tab { flex: 0 0 auto; font-size: 12px; }

    .wb-layout { gap: 14px; }
    .wb-left-sidebar, .wb-sidebar { display: flex; flex-direction: column; gap: 12px; width: 100%; }
    .wb-left-nav-card, .wb-create-side-card, .wb-tip-card { width: 100%; grid-column: auto; }
    .wb-list-card { overflow: visible; }

    .wb-list-header { flex-direction: column; align-items: stretch; gap: 13px; padding: 17px 14px 14px; }
    .wb-search-form { width: 100%; max-width: none; }
    .wb-search { height: 46px; }

    .wb-list { padding: 9px; gap: 9px; }
    .wb-item {
        display: grid; grid-template-columns: 52px minmax(0, 1fr) 32px;
        align-items: start; gap: 9px; padding: 12px 9px; min-height: 0; border-radius: 13px;
    }
    .wb-item-image { width: 52px; height: 52px; }
    .wb-item-top { display: block; }
    .wb-item-title-area h3 { font-size: 13px; line-height: 1.35; }
    .wb-item-title-area p { font-size: 10px; line-height: 1.45; margin-top: 4px; }
    .wb-meta { gap: 9px; font-size: 10px; }
    .wb-actions-btn { width: 32px; height: 32px; }

    .wb-empty { padding: 35px 18px; }
    .wb-empty .wb-primary-btn { width: 100%; }

    .wb-modal-overlay { padding: 8px; align-items: flex-start; }
    .wb-modal { width: 100%; max-height: calc(100vh - 16px); border-radius: 14px; }
    .wb-modal-body { padding: 17px; }
    .wb-modal-body h2 { font-size: 18px; line-height: 1.3; }
    .wb-modal-description { font-size: 13px; line-height: 1.6; }
    .wb-modal-info { grid-template-columns: 1fr; gap: 9px; }
}

@media (max-width: 480px) {
    .wb-page { padding: 9px 7px 28px; }
    .wb-hero { padding: 20px 14px; }
    .wb-hero-eyebrow { font-size: 10px; padding: 6px 10px; }
    .wb-hero-title { font-size: 24px; }
    .wb-hero-description { font-size: 12px; }
    .wb-primary-btn { width: 100%; font-size: 12px; padding: 11px 14px; }
    .wb-list { padding: 7px; }
    .wb-list-header { padding: 15px 11px 12px; }
    .wb-item { grid-template-columns: 46px minmax(0, 1fr) 30px; gap: 7px; padding: 10px 7px; }
    .wb-item-image { width: 46px; height: 46px; }
    .wb-item-image-fallback { font-size: 16px; }
    .wb-item-title-area h3 { font-size: 12px; }
    .wb-item-title-area p { font-size: 9px; }
    .wb-tag, .wb-status { font-size: 8px; padding: 3px 5px; }
    .wb-meta { gap: 6px; }
    .wb-meta span { font-size: 9px; }
    .wb-actions-btn { width: 30px; height: 30px; }
    .wb-actions-menu { width: min(255px, calc(100vw - 16px)); }
    .wb-modal-overlay { padding: 10px; }
    .wb-modal-cover { height: 170px; }
    .wb-pager { gap: 6px; }
    .wb-pager-btn { width: 30px; height: 30px; border-radius: 8px; font-size: 12px; }
    .wb-pager-dots { min-width: 14px; height: 30px; }
}



/* =========================================================
   TRAINING PAGE LAYOUT FIXES
   Stable Training Center navigation, search and pagination
========================================================= */
.wb-page,
.wb-page * {
    box-sizing: border-box;
}

.wb-container {
    width: 100%;
    max-width: 1800px;
    margin-inline: auto;
}

.wb-layout {
    grid-template-columns: minmax(210px, 235px) minmax(0, 1fr) minmax(245px, 275px);
    gap: 18px;
    align-items: start;
}

.wb-left-sidebar {
    position: sticky;
    top: 96px;
    align-self: start;
    min-width: 0;
    z-index: 2;
}

.wb-left-nav-card,
.wb-side-card,
.wb-create-side-card,
.wb-tip-card,
.wb-list-card {
    min-width: 0;
}

.wb-left-nav-card .wb-side-body {
    padding: 17px 14px;
}

.wb-side-heading {
    min-width: 0;
}

.wb-side-heading > div:last-child {
    min-width: 0;
}

.wb-left-nav-item {
    min-width: 0;
    width: 100%;
}

.wb-left-nav-item > span:nth-child(2) {
    overflow: hidden;
}

.wb-left-nav-item strong,
.wb-left-nav-item small {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.wb-main {
    min-width: 0;
    width: 100%;
}

.wb-list-card {
    overflow: hidden;
}

#training-list,
#training-pagination {
    scroll-margin-top: 105px;
}

.wb-list-header {
    align-items: center;
}

.wb-list-header > div:first-child {
    min-width: 0;
}

.wb-search-form {
    width: min(300px, 42%);
    max-width: 100%;
}

.wb-search {
    min-width: 0;
}

.wb-search input {
    min-width: 0;
}

.wb-pagination {
    width: 100%;
    min-width: 0;
    overflow: hidden;
}

.wb-pager {
    max-width: 100%;
}

.wb-results-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px 14px;
    padding: 11px 18px;
    border-top: 1px solid #EEF1F5;
    background: #FFFFFF;
    color: #8792A4;
    font-size: 11px;
}

.wb-results-footer strong {
    color: #34415B;
    font-weight: 700;
}

.wb-results-query {
    color: #3376F2;
    font-weight: 600;
    overflow-wrap: anywhere;
}

@media (max-width: 1250px) {
    .wb-layout {
        grid-template-columns: 220px minmax(0, 1fr);
    }

    .wb-sidebar {
        grid-column: 1 / -1;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: start;
    }

    .wb-tip-card {
        grid-column: 1 / -1;
    }

    .wb-left-sidebar {
        top: 90px;
    }
}

@media (max-width: 900px) {
    .wb-layout {
        grid-template-columns: minmax(0, 1fr);
    }

    .wb-left-sidebar {
        position: static;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 12px;
    }

    .wb-left-nav-card {
        grid-column: 1 / -1;
    }

    .wb-sidebar {
        grid-column: auto;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .wb-list-header {
        align-items: stretch;
    }

    .wb-search-form {
        width: 100%;
        max-width: none;
    }
}

@media (max-width: 600px) {
    .wb-left-sidebar,
    .wb-sidebar {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    .wb-left-nav-card,
    .wb-create-side-card,
    .wb-tip-card,
    .wb-sidebar > * {
        width: 100%;
        grid-column: auto;
    }

    .wb-left-nav-card .wb-side-body {
        padding: 15px 12px;
    }

    .wb-left-nav {
        margin-top: 12px;
    }

    .wb-left-nav-item {
        padding: 10px 8px;
    }

    .wb-pagination {
        padding: 13px 8px;
    }

    .wb-pager {
        gap: 5px;
    }

    .wb-results-footer {
        padding: 10px 12px;
    }
}

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    /* ======================= ACTION MENU ======================= */

    let activeMenu = null;
    let activeButton = null;
    let activeWrapper = null;

    window.wbToggleActions = function (button, event) {

        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }

        const wrapper = button.closest('.wb-actions');
        const menu = wrapper.querySelector('.wb-actions-menu');

        if (activeMenu === menu) {
            wbCloseAllMenus();
            return;
        }

        wbCloseAllMenus();

        activeMenu = menu;
        activeButton = button;
        activeWrapper = wrapper;

        document.body.appendChild(menu);
        menu.classList.add('open');
        button.classList.add('active');

        wbPositionMenu(button, menu);
    };

    window.wbPositionMenu = function (button, menu) {

        const rect = button.getBoundingClientRect();
        const menuWidth = Math.min(255, window.innerWidth - 16);
        const menuHeight = Math.min(menu.scrollHeight || 280, 360);
        const gap = 7;

        let left = rect.right - menuWidth;
        let top = rect.bottom + gap;

        if (left < 8) left = 8;

        if (left + menuWidth > window.innerWidth - 8) {
            left = window.innerWidth - menuWidth - 8;
        }

        if (top + menuHeight > window.innerHeight - 8) {
            top = rect.top - menuHeight - gap;
        }

        if (top < 8) top = 8;

        menu.style.left = Math.round(left) + 'px';
        menu.style.top = Math.round(top) + 'px';
    };

    window.wbCloseAllMenus = function () {

        if (!activeMenu) return;

        activeMenu.classList.remove('open');
        activeMenu.style.left = '';
        activeMenu.style.top = '';

        if (activeWrapper) activeWrapper.appendChild(activeMenu);
        if (activeButton) activeButton.classList.remove('active');

        activeMenu = null;
        activeButton = null;
        activeWrapper = null;
    };

    document.addEventListener('click', function (event) {
        if (
            activeMenu &&
            !activeMenu.contains(event.target) &&
            !event.target.closest('.wb-actions-btn')
        ) {
            wbCloseAllMenus();
        }
    });

    window.addEventListener('scroll', function () {
        if (activeMenu && activeButton) wbPositionMenu(activeButton, activeMenu);
    }, true);

    window.addEventListener('resize', function () {
        if (activeMenu && activeButton) wbPositionMenu(activeButton, activeMenu);
    });


    /* ======================= AUTOMATIC SEARCH ======================= */

    const wbSearchInput = document.querySelector('.wb-search input[name="q"]');
    const wbSearchForm = wbSearchInput ? wbSearchInput.closest('form') : null;
    let wbSearchTimer = null;

    function wbNormalizeSearch(value) {
        return String(value || '').toLowerCase().trim().replace(/\s+/g, ' ');
    }

    function wbFilterCardsLive(query) {

        const normalizedQuery = wbNormalizeSearch(query);
        const cards = Array.from(document.querySelectorAll('.wb-list .wb-item'));

        if (!cards.length) return;

        let visibleCount = 0;

        cards.forEach(function (card) {

            const searchableText = wbNormalizeSearch([
                card.dataset.title,
                card.dataset.description,
                card.dataset.category,
                card.dataset.type,
                card.dataset.status,
                card.dataset.duration
            ].join(' '));

            const matches = !normalizedQuery || searchableText.includes(normalizedQuery);

            card.style.display = matches ? '' : 'none';

            if (matches) visibleCount++;
        });

        let noResults = document.getElementById('wbLiveNoResults');

        if (normalizedQuery && visibleCount === 0) {

            if (!noResults) {
                noResults = document.createElement('div');
                noResults.id = 'wbLiveNoResults';
                noResults.className = 'wb-empty wb-live-no-results';
                noResults.innerHTML =
                    '<div class="wb-empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>' +
                    '<h3>No matching trainings found</h3>' +
                    '<p>Try a different title, category, type, or status.</p>';

                const list = document.querySelector('.wb-list');
                if (list) list.appendChild(noResults);
            }

            noResults.style.display = '';

        } else if (noResults) {
            noResults.style.display = 'none';
        }
    }

    if (wbSearchInput && wbSearchForm) {

        wbSearchInput.addEventListener('input', function () {

            const query = this.value;

            wbFilterCardsLive(query);

            clearTimeout(wbSearchTimer);

            const currentServerSearch = wbNormalizeSearch(@json($search ?? ''));
            const newSearch = wbNormalizeSearch(query);

            if (newSearch === currentServerSearch) return;

            wbSearchTimer = setTimeout(function () {
                if (wbNormalizeSearch(wbSearchInput.value) !== wbNormalizeSearch(query)) return;
                wbSearchForm.submit();
            }, 550);
        });

        wbSearchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(wbSearchTimer);
                wbSearchForm.submit();
            }
        });

        wbFilterCardsLive(wbSearchInput.value);
    }


    /* ======================= DETAILS MODAL ======================= */

    window.wbOpenDetailsModal = function (card) {

        if (!card) return;

        const data = card.dataset;

        document.getElementById('wbModalTitle').textContent = data.title || 'Training';
        document.getElementById('wbModalDescription').textContent = data.description || 'No description provided.';
        document.getElementById('wbModalCategory').textContent = data.category || '¡ª';
        document.getElementById('wbModalType').textContent = data.type || 'TRAINING';
        document.getElementById('wbModalDuration').textContent = data.duration || '¡ª';
        document.getElementById('wbModalSessions').textContent = data.sessions || '0';
        document.getElementById('wbModalEnrolled').textContent = data.enrolled || '0';
        document.getElementById('wbModalStatusText').textContent = data.status || '¡ª';

        const status = document.getElementById('wbModalStatus');
        status.innerHTML = '<span></span>';
        status.appendChild(document.createTextNode(data.status || 'Published'));
        status.className = 'wb-status mb-3 ' + (data.statusClass || 'published');

        const manageBtn = document.getElementById('wbModalManageBtn');
        if (data.manageUrl) {
            manageBtn.href = data.manageUrl;
            manageBtn.style.display = 'inline-flex';
        } else {
            manageBtn.style.display = 'none';
        }

        const cover = document.getElementById('wbModalCover');
        cover.innerHTML = '';

        if (data.banner) {

            cover.style.display = 'block';

            const image = document.createElement('img');
            image.src = data.banner;
            image.alt = data.title || '';
            image.onerror = function () { cover.style.display = 'none'; };

            cover.appendChild(image);

        } else {
            cover.style.display = 'none';
        }

        wbCloseAllMenus();

        document.getElementById('wbModalOverlay').classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    window.wbCloseDetailsModal = function (event) {

        if (event && event.target && event.currentTarget !== event.target) return;

        const overlay = document.getElementById('wbModalOverlay');
        if (overlay) overlay.classList.remove('open');

        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            wbCloseAllMenus();
            wbCloseDetailsModal();
        }
    });

});

</script>

@endsection