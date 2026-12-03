@extends('investment.layout')

@section('title', 'Notifications')

@section('content')

<style>
    /* ==========================================
       INVESTOR NOTIFICATIONS — PROFESSIONAL UI
    ========================================== */

    .inv-notify {
        --in-blue: #2563eb;
        --in-blue-dark: #1d4ed8;
        --in-ink: #111827;
        --in-muted: #64748b;
        --in-border: #e5eaf2;
        --in-soft: #f5f8ff;
        font-family: inherit;
        color: var(--in-ink);
        font-size: 14px;
        line-height: 1.55;
        padding: 30px 20px 50px;
    }

    .inv-notify *,
    .inv-notify *::before,
    .inv-notify *::after {
        box-sizing: border-box;
    }

    .inv-notify a {
        text-decoration: none;
    }

    .inv-notify button,
    .inv-notify input {
        font-family: inherit;
    }

    .inv-notify-wrap {
        max-width: 1100px;
        margin: 0 auto;
    }

    /* ---------- HERO ---------- */

    .inv-notify-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        padding: 34px 38px;
        margin-bottom: 24px;
        border: 1px solid #dce7ff;
        border-radius: 24px;
        background:
            radial-gradient(circle at 92% 10%, rgba(147,180,255,.32), transparent 35%),
            linear-gradient(120deg, #f7f9ff 0%, #edf3ff 55%, #e3edff 100%);
    }

    .inv-notify-hero::after {
        content: '';
        position: absolute;
        width: 230px;
        height: 230px;
        right: -85px;
        bottom: -135px;
        border: 30px solid rgba(37,99,235,.06);
        border-radius: 50%;
        pointer-events: none;
    }

    .inv-notify-hero-content {
        position: relative;
        z-index: 1;
    }

    .inv-notify-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding: 6px 12px;
        border: 1px solid #d6e3ff;
        border-radius: 30px;
        background: #fff;
        color: var(--in-blue);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    .inv-notify-eyebrow i {
        font-size: 11px;
    }

    .inv-notify-hero h1 {
        margin: 0 0 9px;
        color: var(--in-ink);
        font-size: clamp(27px, 3vw, 36px);
        font-weight: 750;
        letter-spacing: -.8px;
        line-height: 1.2;
    }

    .inv-notify-hero h1 span {
        color: var(--in-blue);
    }

    .inv-notify-hero p {
        max-width: 520px;
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.8;
    }

    .inv-notify-hero-icon {
        position: relative;
        z-index: 1;
        display: grid;
        place-items: center;
        width: 92px;
        height: 92px;
        flex: 0 0 92px;
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 25px;
        background: rgba(255,255,255,.8);
        color: var(--in-blue);
        font-size: 35px;
        box-shadow: 0 14px 35px -20px rgba(37,99,235,.45);
    }

    /* ---------- SUMMARY ---------- */

    .inv-notify-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .inv-notify-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 100px;
        padding: 20px 22px;
        border: 1px solid var(--in-border);
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 3px 12px rgba(15,23,42,.025);
    }

    .inv-notify-stat-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 14px;
        background: #edf3ff;
        color: var(--in-blue);
        font-size: 18px;
    }

    .inv-notify-stat-icon.is-unread {
        background: #fff4df;
        color: #c47b08;
    }

    .inv-notify-stat-label {
        margin-bottom: 3px;
        color: var(--in-muted);
        font-size: 12px;
        font-weight: 500;
    }

    .inv-notify-stat-value {
        color: var(--in-ink);
        font-size: 25px;
        font-weight: 750;
        line-height: 1.2;
    }

    /* ---------- SUCCESS MESSAGE ---------- */

    .inv-notify-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
    }

    .inv-notify-alert i {
        font-size: 16px;
    }

    /* ---------- MAIN PANEL ---------- */

    .inv-notify-panel {
        overflow: hidden;
        border: 1px solid var(--in-border);
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 4px 20px rgba(15,23,42,.035);
    }

    .inv-notify-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 22px 25px;
        border-bottom: 1px solid var(--in-border);
    }

    .inv-notify-panel-head h2 {
        margin: 0 0 4px;
        color: var(--in-ink);
        font-size: 18px;
        font-weight: 700;
    }

    .inv-notify-panel-head p {
        margin: 0;
        color: var(--in-muted);
        font-size: 12px;
    }

    .inv-notify-readall {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 15px;
        border: 1px solid #cbd9f5;
        border-radius: 10px;
        background: #fff;
        color: var(--in-blue);
        font-size: 12px;
        font-weight: 650;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s, border-color .2s, color .2s;
    }

    .inv-notify-readall:hover {
        border-color: var(--in-blue);
        background: #eff5ff;
        color: var(--in-blue-dark);
    }

    /* ---------- CATEGORY FILTERS ---------- */

    .inv-notify-filter-area {
        padding: 20px 25px 17px;
        border-bottom: 1px solid var(--in-border);
        background: #fcfdff;
    }

    .inv-notify-filter-label {
        margin-bottom: 11px;
        color: #64748b;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: .09em;
        text-transform: uppercase;
    }

    .inv-notify-categories {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .inv-notify-category {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 36px;
        padding: 8px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        transition: .18s ease;
    }

    .inv-notify-category:hover {
        border-color: #b9cdfa;
        background: #f4f7ff;
        color: var(--in-blue);
    }

    .inv-notify-category.active {
        border-color: var(--in-blue);
        background: var(--in-blue);
        color: #fff;
        box-shadow: 0 5px 12px -8px rgba(37,99,235,.8);
    }

    /* ---------- STATUS FILTERS ---------- */

    .inv-notify-statusbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 16px 25px;
        border-bottom: 1px solid var(--in-border);
    }

    .inv-notify-status {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }

    .inv-notify-status a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 32px;
        padding: 6px 12px;
        border-radius: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        transition: .18s ease;
    }

    .inv-notify-status a:hover {
        background: #f1f5f9;
        color: var(--in-ink);
    }

    .inv-notify-status a.active {
        background: #eaf1ff;
        color: var(--in-blue);
    }

    .inv-notify-status-note {
        color: #94a3b8;
        font-size: 11px;
        white-space: nowrap;
    }

    /* ---------- NOTIFICATION ITEMS ---------- */

    .inv-notify-list {
        display: flex;
        flex-direction: column;
    }

    .inv-notify-item {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 21px 25px;
        border-bottom: 1px solid #edf0f5;
        background: #fff;
        transition: background .18s ease;
    }

    .inv-notify-item:last-child {
        border-bottom: 0;
    }

    .inv-notify-item:hover {
        background: #fafcff;
    }

    .inv-notify-item.is-unread {
        background: #f8faff;
    }

    .inv-notify-item.is-unread:hover {
        background: #f1f6ff;
    }

    .inv-notify-item-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        border: 1px solid #e0e9ff;
        border-radius: 13px;
        background: #edf3ff;
        color: var(--in-blue);
        font-size: 16px;
    }

    .inv-notify-item.is-unread .inv-notify-item-icon {
        background: #e5edff;
        border-color: #d4e1ff;
    }

    .inv-notify-item-content {
        flex: 1;
        min-width: 0;
    }

    .inv-notify-item-link {
        display: block;
        color: inherit;
    }

    .inv-notify-item-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }

    .inv-notify-item-title {
        color: #1e293b;
        font-size: 13.5px;
        font-weight: 700;
        line-height: 1.5;
    }

    .inv-notify-item.is-unread .inv-notify-item-title {
        color: #0f1e4a;
    }

    .inv-notify-badge {
        display: inline-flex;
        align-items: center;
        min-height: 22px;
        padding: 3px 8px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #f8fafc;
        color: #64748b;
        font-size: 10px;
        font-weight: 650;
    }

    .inv-notify-item-message {
        margin: 0 0 10px;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .inv-notify-item-footer {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        color: #94a3b8;
        font-size: 11px;
    }

    .inv-notify-item-footer span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .inv-notify-unread-dot {
        width: 8px;
        height: 8px;
        flex: 0 0 8px;
        border-radius: 50%;
        background: var(--in-blue);
        box-shadow: 0 0 0 3px #e5edff;
    }

    .inv-notify-item-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex: 0 0 auto;
        padding-top: 3px;
    }

    .inv-notify-markread {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 10px;
        border: 1px solid transparent;
        border-radius: 8px;
        background: transparent;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: .18s ease;
    }

    .inv-notify-markread:hover {
        border-color: #dbe5fa;
        background: #fff;
        color: var(--in-blue);
    }

    /* ---------- EMPTY STATE ---------- */

    .inv-notify-empty {
        padding: 60px 25px;
        text-align: center;
    }

    .inv-notify-empty-icon {
        display: grid;
        place-items: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 18px;
        border-radius: 22px;
        background: #f1f5ff;
        color: #8aa8ed;
        font-size: 27px;
    }

    .inv-notify-empty h3 {
        margin: 0 0 8px;
        color: #1e293b;
        font-size: 17px;
        font-weight: 700;
    }

    .inv-notify-empty p {
        max-width: 340px;
        margin: 0 auto;
        color: #94a3b8;
        font-size: 12.5px;
        line-height: 1.7;
    }

    /* ---------- PAGINATION ---------- */

    .inv-notify-pagination {
        display: flex;
        justify-content: center;
        margin-top: 22px;
    }

    .inv-notify-pagination nav {
        max-width: 100%;
    }

    .inv-notify-pagination nav > div:first-child {
        display: none;
    }

    .inv-notify-pagination svg {
        width: 16px;
        height: 16px;
    }

    /* ---------- RESPONSIVE ---------- */

    @media (max-width: 700px) {
        .inv-notify {
            padding: 20px 13px 35px;
        }

        .inv-notify-hero {
            padding: 27px 23px;
            border-radius: 19px;
        }

        .inv-notify-hero-icon {
            width: 66px;
            height: 66px;
            flex-basis: 66px;
            border-radius: 19px;
            font-size: 26px;
        }

        .inv-notify-hero h1 {
            font-size: 29px;
        }

        .inv-notify-summary {
            gap: 10px;
        }

        .inv-notify-stat {
            gap: 10px;
            min-height: 86px;
            padding: 14px;
        }

        .inv-notify-stat-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
            font-size: 15px;
        }

        .inv-notify-stat-value {
            font-size: 22px;
        }

        .inv-notify-panel-head {
            align-items: flex-start;
            padding: 19px;
        }

        .inv-notify-filter-area {
            padding: 18px 19px;
        }

        .inv-notify-statusbar {
            align-items: flex-start;
            padding: 14px 19px;
        }

        .inv-notify-item {
            gap: 12px;
            padding: 18px 19px;
        }

        .inv-notify-item-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
            font-size: 14px;
        }

        .inv-notify-item-actions {
            align-self: flex-start;
        }

        .inv-notify-markread {
            padding: 7px;
            font-size: 0;
        }

        .inv-notify-markread i {
            font-size: 13px;
        }
    }

    @media (max-width: 460px) {
        .inv-notify-hero {
            padding: 24px 20px;
        }

        .inv-notify-hero-icon {
            display: none;
        }

        .inv-notify-hero h1 {
            font-size: 27px;
        }

        .inv-notify-summary {
            grid-template-columns: 1fr;
        }

        .inv-notify-panel-head {
            flex-direction: column;
            align-items: stretch;
        }

        .inv-notify-readall {
            width: 100%;
        }

        .inv-notify-statusbar {
            flex-direction: column;
            gap: 8px;
        }

        .inv-notify-item {
            gap: 10px;
            padding: 16px 13px;
        }

        .inv-notify-item-title {
            font-size: 12.5px;
        }

        .inv-notify-badge {
            font-size: 9px;
        }
    }
</style>

<div class="inv-notify">
    <div class="inv-notify-wrap">

        {{-- PAGE HERO --}}
        <section class="inv-notify-hero">
            <div class="inv-notify-hero-content">
                <div class="inv-notify-eyebrow">
                    <i class="fa-solid fa-bell"></i>
                    Investor Centre
                </div>

                <h1>Stay <span>Updated.</span></h1>

                <p>
                    Keep track of important updates, investment activity,
                    founder connections, and other notifications from your network.
                </p>
            </div>

            <div class="inv-notify-hero-icon" aria-hidden="true">
                <i class="fa-regular fa-bell"></i>
            </div>
        </section>

        {{-- SUMMARY CARDS --}}
        <div class="inv-notify-summary">
            <div class="inv-notify-stat">
                <div class="inv-notify-stat-icon">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div>
                    <div class="inv-notify-stat-label">Total notifications</div>
                    <div class="inv-notify-stat-value">{{ $notifications->total() }}</div>
                </div>
            </div>

            <div class="inv-notify-stat">
                <div class="inv-notify-stat-icon is-unread">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <div>
                    <div class="inv-notify-stat-label">Unread notifications</div>
                    <div class="inv-notify-stat-value">{{ $unreadCount }}</div>
                </div>
            </div>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="inv-notify-alert">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- NOTIFICATIONS PANEL --}}
        <section class="inv-notify-panel">

            {{-- PANEL HEADER --}}
            <div class="inv-notify-panel-head">
                <div>
                    <h2>Your Notifications</h2>
                    <p>Review your latest updates and activity.</p>
                </div>

                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('investor.notifications.readAll') }}">
                        @csrf
                        <button type="submit" class="inv-notify-readall">
                            <i class="fa-solid fa-check-double"></i>
                            Mark all as read
                        </button>
                    </form>
                @endif
            </div>

            {{-- CATEGORY FILTERS --}}
            <div class="inv-notify-filter-area">
                <div class="inv-notify-filter-label">Filter by category</div>

                <div class="inv-notify-categories">
                    <a
                        href="{{ route('investor.notifications.index') }}"
                        class="inv-notify-category {{ !$category ? 'active' : '' }}"
                    >
                        All categories
                    </a>

                    @foreach($categories as $key => $label)
                        <a
                            href="{{ route('investor.notifications.index', ['category' => $key, 'status' => $status]) }}"
                            class="inv-notify-category {{ $category === $key ? 'active' : '' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- STATUS FILTERS --}}
            <div class="inv-notify-statusbar">
                <div class="inv-notify-status">
                    @foreach([null => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $s => $label)
                        <a
                            href="{{ route('investor.notifications.index', array_filter(['category' => $category, 'status' => $s])) }}"
                            class="{{ $status === $s ? 'active' : '' }}"
                        >
                            @if($s === 'unread')
                                <i class="fa-regular fa-envelope me-1"></i>
                            @elseif($s === 'read')
                                <i class="fa-regular fa-envelope-open me-1"></i>
                            @endif

                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="inv-notify-status-note">
                    <i class="fa-solid fa-shield-halved me-1"></i>
                    Your investor updates
                </div>
            </div>

            {{-- NOTIFICATION LIST --}}
            <div class="inv-notify-list">
                @forelse($notifications as $n)
                    <article class="inv-notify-item {{ $n->read_at ? '' : 'is-unread' }}">

                        <div class="inv-notify-item-icon">
                            @if(!$n->read_at)
                                <i class="fa-solid fa-bell"></i>
                            @else
                                <i class="fa-regular fa-bell"></i>
                            @endif
                        </div>

                        <div class="inv-notify-item-content">
                            <a
                                href="{{ route('investor.notifications.open', $n) }}"
                                class="inv-notify-item-link"
                            >
                                <div class="inv-notify-item-title-row">
                                    @unless($n->read_at)
                                        <span class="inv-notify-unread-dot"></span>
                                    @endunless

                                    <span class="inv-notify-item-title">
                                        {{ $n->title }}
                                    </span>

                                    <span class="inv-notify-badge">
                                        {{ $categories[$n->category] ?? ucfirst($n->category) }}
                                    </span>
                                </div>

                                <p class="inv-notify-item-message">
                                    {{ $n->message }}
                                </p>
                            </a>

                            <div class="inv-notify-item-footer">
                                <span>
                                    <i class="fa-regular fa-clock"></i>
                                    {{ $n->created_at->diffForHumans() }}
                                </span>

                                @if(!$n->read_at)
                                    <span>
                                        <i class="fa-solid fa-circle" style="font-size:6px;color:#2563eb"></i>
                                        New notification
                                    </span>
                                @else
                                    <span>
                                        <i class="fa-solid fa-check"></i>
                                        Read
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- MARK INDIVIDUAL NOTIFICATION AS READ --}}
                        @unless($n->read_at)
                            <div class="inv-notify-item-actions">
                                <form
                                    method="POST"
                                    action="{{ route('investor.notifications.read', $n) }}"
                                >
                                    @csrf

                                    <button
                                        type="submit"
                                        class="inv-notify-markread"
                                        title="Mark as read"
                                        aria-label="Mark {{ $n->title }} as read"
                                    >
                                        <i class="fa-solid fa-check"></i>
                                        Mark read
                                    </button>
                                </form>
                            </div>
                        @endunless

                    </article>
                @empty
                    <div class="inv-notify-empty">
                        <div class="inv-notify-empty-icon">
                            <i class="fa-regular fa-bell-slash"></i>
                        </div>

                        <h3>No notifications found</h3>

                        <p>
                            There are no notifications matching your current filters.
                            New updates will appear here when they become available.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- PAGINATION --}}
        @if($notifications->hasPages())
            <div class="inv-notify-pagination">
                {{ $notifications->links() }}
            </div>
        @endif

    </div>
</div>

@endsection
