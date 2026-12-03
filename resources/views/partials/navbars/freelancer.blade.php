<!-- resources/views/components/navbar.blade.php -->
<header class="site-header">

    <!-- =========================================================
         ROW 1: LOGO / ICON ACTIONS
    ========================================================== -->
    <div class="container header-top">

        <!-- LOGO -->
        <a href="{{ route('dashboard') }}" class="logo" aria-label="Tech Leaders Network Home">
            <span class="logo-mark" aria-hidden="true">
                <img src="{{ asset('assets/img/logo1.webp') }}" alt="Tech Leaders Network Logo">
            </span>
        </a>

        <!-- HEADER ACTIONS (icon-only circles) -->
        <div class="header-actions">

            <!-- View Articles -->
            <a href="{{ route('freelancer.articles.index') }}" class="icon-btn" title="View Articles"
                aria-label="View Articles">
                <i class="fa-solid fa-file-lines"></i>
            </a>

           <!-- Notifications -->
@php
    $unreadCount = \App\Models\FreelancerNotification::where('user_id', auth()->id())->unread()->count();
    $latest = \App\Models\FreelancerNotification::where('user_id', auth()->id())->unread()->latest()->take(5)->get();
@endphp

<div class="notif-wrap dropdown">
    <a href="#" class="icon-btn" data-bs-toggle="dropdown" aria-label="Notifications" title="Notifications">
        <i class="fa-solid fa-bell"></i>
        @if($unreadCount)
            <span class="pill-badge">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
        @endif
    </a>
    <ul class="dropdown-menu dropdown-menu-end notif-menu">
        @forelse($latest as $n)
            <li>
                <a class="dropdown-item" href="{{ route('freelancer.notifications.read', $n->id) }}">
                    <strong>{{ $n->title }}</strong><br>
                    <small class="text-muted">{{ $n->message }}</small><br>
                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                </a>
            </li>
        @empty
            <li class="dropdown-item text-muted">No new notifications</li>
        @endforelse
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-center" href="{{ route('freelancer.notifications.index') }}">View all</a></li>
    </ul>
</div>

            <!-- ACCOUNT MENU -->
            <div class="settings-menu-wrap">

                <button class="settings-top-btn" id="accountBtn" type="button" aria-expanded="false"
                    aria-haspopup="true" aria-controls="accountDropdown" aria-label="Account menu"
                    title="{{ Auth::user()->name ?? 'Account' }}">
                    <span class="settings-icon-circle">
                        <i class="fa-solid fa-user" aria-hidden="true"></i>
                    </span>
                    <i class="fa-solid fa-chevron-down arrow" id="accountArrow" aria-hidden="true"></i>
                </button>

                <!-- ACCOUNT DROPDOWN -->
                <div class="settings-top-dropdown" id="accountDropdown" role="menu">

                    <div class="dropdown-body">
                        <a href="{{ route('profile') }}" class="dropdown-item" role="menuitem">
                            <i class="fa-solid fa-user"></i>
                            <span>My Profile</span>
                        </a>

                        <a href="{{ Route::has('password.change') ? route('password.change') : url('/change-password') }}" class="dropdown-item" role="menuitem">
                            <i class="fa-solid fa-key"></i>
                            <span>Change Password</span>
                        </a>
                    </div>

                    <form method="POST" action="{{ route('membership-logout') }}" class="dropdown-footer">
                        @csrf
                        <button type="submit" class="dropdown-item logout-item" role="menuitem">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Logout</span>
                        </button>
                    </form>

                </div>
            </div>

            <!-- MOBILE MENU BUTTON -->
            <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle navigation"
                aria-expanded="false" aria-controls="mainNav">
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </div>


    <!-- =========================================================
         ROW 2: MAIN NAVIGATION
    ========================================================== -->
    <div class="header-bottom">
        <div class="container header-bottom-inner">

            <nav class="main-nav" id="mainNav" aria-label="Primary">

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>

                <a href="{{ route('freelancer.job') }}"
                    class="{{ request()->routeIs('freelancer.job') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>Jobs</span>
                </a>

                {{-- My Services (with dropdown) --}}
                <div class="dropdown">
                    <a href="{{ route('freelancer.services.index') }}"
                        class="{{ request()->routeIs('freelancer.services.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-handshake"></i>
                        <span>My Services</span>
                        <i class="fa-solid fa-chevron-down dd-arrow" aria-hidden="true"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="{{ route('freelancer.services.index') }}">
                                <i class="fa-solid fa-list"></i> Services
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('freelancer.inquiries.index') }}">
                                <i class="fa-solid fa-plus"></i> Inquiries
                            </a>
                        </li>
                    </ul>
                </div>

                <a href="{{ route('freelancer.signed-jobs') }}"
                    class="{{ request()->routeIs('freelancer.signed-jobs') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase"></i>
                    <span>My Jobs</span>
                </a>
                
                <a href="{{ route('freelancer.events.index') }}"
   class="{{ request()->routeIs('freelancer.events.*') ? 'active' : '' }}">
    <i class="fa-solid fa-calendar-days"></i>
    <span>Events</span>
</a>

                {{-- Investment (Seek Investment) --}}
                @if(Route::has('freelancer.investments.index'))
                    <a href="{{ route('freelancer.investments.index') }}"
                       class="{{ request()->routeIs('freelancer.investments.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                        <span>Funding Opportunities</span>
                    </a>
                @endif

                {{-- Find Investors (send your project to an investor) --}}
                @if(Route::has('freelancer.investors.index'))
                    <a href="{{ route('freelancer.investors.index') }}"
                       class="{{ request()->routeIs('freelancer.investors.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-tie"></i>
                        <span>Find Investors</span>
                    </a>
                @endif

            </nav>

        </div>
    </div>

</header>


<style>
    /* =========================================================
       TECH LEADERS NETWORK - HEADER (TWO-ROW STYLE)
    ========================================================= */

    :root {
        --tln-primary: #3364d7;
        --tln-primary-dark: #2f57c9;
        --tln-primary-light: #eaf0ff;
        --tln-text-dark: #111827;
        --tln-text-mid: #374151;
        --tln-text-muted: #6b7280;
        --tln-border: rgba(0, 0, 0, 0.07);
        --tln-surface: #F7F9FF;
        --tln-white: #ffffff;
        --tln-radius: 12px;
        --tln-radius-sm: 8px;
        --tln-shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
        --tln-shadow-md: 0 8px 28px rgba(17, 24, 39, 0.10);
        --tln-shadow-lg: 0 20px 50px rgba(17, 24, 39, 0.18);
        --tln-transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .site-header {
        background: var(--tln-surface);
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 0;
        z-index: 1000;
        font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
        border-bottom: 1px solid var(--tln-border);
        backdrop-filter: saturate(180%) blur(6px);
    }

    .site-header .container {
        max-width: 1440px;
        width: 100%;
        margin: 0 auto;
        padding: 0 32px;
        box-sizing: border-box;
    }

    /* ---------- Header top ---------- */
    .header-top {
        max-width: 1650px;
        width: 100%;
        height: 76px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 36px;
        padding: 8px 40px;
        box-sizing: border-box;
    }

    /* ---------- Logo ---------- */
    .logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        flex-shrink: 0;
        height: 60px;
        transition: transform var(--tln-transition);
    }

    .logo:hover {
        transform: translateY(-1px);
    }

    .logo-mark {
        width: 175px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-shrink: 0;
        overflow: visible;
        border-radius: var(--tln-radius-sm);
    }

    .logo-mark img {
        width: 175px;
        height: 82px;
        object-fit: contain;
        display: block;
    }

    /* ---------- Header actions ---------- */
    .header-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-shrink: 0;
        margin-left: auto;
        position: relative;
        z-index: 2;
    }

    /* Round icon button (articles, notifications) */
    .icon-btn {
        position: relative;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--tln-primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        flex-shrink: 0;
        transition: background var(--tln-transition), transform var(--tln-transition), box-shadow var(--tln-transition);
    }

    .icon-btn i {
        font-size: 15px;
        color: var(--tln-primary);
        transition: color var(--tln-transition);
    }

    .icon-btn:hover {
        background: #dbe6ff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(51, 100, 215, 0.2);
    }

    .icon-btn:focus-visible {
        outline: 2px solid var(--tln-primary);
        outline-offset: 2px;
    }

    .pill-badge {
        position: absolute;
        top: -3px;
        right: -3px;
        background: #ef4444;
        color: #ffffff;
        font-size: 0.58rem;
        font-weight: 700;
        min-width: 15px;
        height: 15px;
        line-height: 1;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        box-shadow: 0 0 0 2px var(--tln-surface);
    }

    /* ---------- Account button (avatar circle + chevron) ---------- */
    .settings-menu-wrap {
        position: relative;
        z-index: 1001;
    }

    .settings-top-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 2px solid transparent;
        background: transparent;
        cursor: pointer;
        padding: 3px 8px 3px 3px;
        border-radius: 6px;
        font-family: inherit;
        pointer-events: auto;
        position: relative;
        z-index: 1;
        transition: background var(--tln-transition), border-color var(--tln-transition);
    }

    .settings-top-btn:hover {
        background: rgba(51, 100, 215, 0.06);
    }

    .settings-top-btn:focus-visible,
    .settings-top-btn.open {
        outline: none;
        border-color: var(--tln-primary);
    }

    .settings-icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--tln-primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--tln-primary);
        font-size: 15px;
        flex-shrink: 0;
        transition: background var(--tln-transition), transform var(--tln-transition);
    }

    .settings-top-btn:hover .settings-icon-circle {
        background: #dbe6ff;
    }

    .settings-top-btn .arrow {
        font-size: 11px;
        color: var(--tln-primary);
        transition: transform var(--tln-transition);
    }

    .settings-top-btn.open .arrow {
        transform: rotate(180deg);
    }

    /* ---------- Account dropdown ---------- */
    .settings-top-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 14px);
        width: 260px;
        background: var(--tln-white);
        border-radius: 20px;
        box-shadow: var(--tln-shadow-lg);
        display: none;
        overflow: hidden;
        z-index: 999;
        border: 1px solid var(--tln-border);
        transform-origin: top right;
        padding: 8px 0;
    }

    .settings-top-dropdown.show {
        display: block;
        animation: dropdownIn 0.22s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes dropdownIn {
        from {
            opacity: 0;
            transform: translateY(-10px) scale(0.97);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .dropdown-body {
        padding: 4px 0;
    }

    .dropdown-footer {
        border-top: 1px solid rgba(0, 0, 0, 0.1);
        padding: 4px 0 0;
        margin: 4px 22px 0;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 16px;
        width: 100%;
        padding: 14px 24px;
        text-decoration: none;
        color: var(--tln-text-dark);
        background: none;
        border: none;
        text-align: left;
        cursor: pointer;
        font-size: 1.05rem;
        font-weight: 600;
        font-family: inherit;
        box-sizing: border-box;
        transition: background var(--tln-transition), color var(--tln-transition);
    }

    .dropdown-footer .dropdown-item {
        padding-left: 2px;
        padding-right: 2px;
    }

    .dropdown-item i {
        width: 20px;
        text-align: center;
        color: #4b5563;
        font-size: 18px;
    }

    .dropdown-body .dropdown-item:hover {
        background: rgba(51, 100, 215, 0.07);
        color: var(--tln-primary);
    }

    .dropdown-body .dropdown-item:hover i {
        color: var(--tln-primary);
    }

    .logout-item {
        color: #e11d1d;
    }

    .logout-item i {
        color: #e11d1d;
    }

    .logout-item:hover {
        color: #b91c1c;
    }

    .logout-item:hover i {
        color: #b91c1c;
    }

    /* ---------- Blue navigation bar ---------- */
    .header-bottom {
        width: 100%;
        background: linear-gradient(90deg, #2f57c9 0%, #3364d7 50%, #3a6ee0 100%);
        padding: 0;
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.08), 0 4px 20px rgba(47, 87, 201, 0.15);
        position: relative;
        display: block;
    }

    .header-bottom::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at top, rgba(255, 255, 255, 0.06), transparent 60%);
        pointer-events: none;
    }

    .header-bottom-inner {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 54px;
        position: relative;
        z-index: 1;
    }

    .main-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        width: 100%;
    }

    .main-nav>a,
    .dropdown>a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.85rem;
        color: rgba(255, 255, 255, 0.82);
        padding: 10px 18px;
        margin: 5px 0;
        white-space: nowrap;
        position: relative;
        border-radius: 10px;
        cursor: pointer;
        transition: background var(--tln-transition), color var(--tln-transition), transform var(--tln-transition);
    }

    .main-nav>a i,
    .dropdown>a>i {
        font-size: 13px;
        color: rgba(255, 255, 255, 0.65);
        transition: color var(--tln-transition), transform var(--tln-transition);
    }

    .main-nav>a:hover,
    .dropdown>a:hover,
    .dropdown:hover>a {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.14);
        transform: translateY(-1px);
    }

    .main-nav>a:hover i,
    .dropdown>a:hover i,
    .dropdown:hover>a i {
        color: #ffffff;
        transform: scale(1.08);
    }

    .main-nav>a:focus-visible,
    .dropdown>a:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .main-nav>a.active,
    .dropdown>a.active {
        color: #1f2937;
        font-weight: 600;
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12), 0 1px 3px rgba(0, 0, 0, 0.08);
    }

    .main-nav>a.active i,
    .dropdown>a.active i {
        color: var(--tln-primary);
    }

    /* ---------- Small dropdown arrow (right of label) ---------- */
    .dropdown>a>i.dd-arrow {
        font-size: 10px;
        margin-left: 2px;
        color: rgba(255, 255, 255, 0.85);
        transition: transform var(--tln-transition), color var(--tln-transition);
    }

    .dropdown:hover>a>i.dd-arrow,
    .dropdown.open>a>i.dd-arrow {
        color: #ffffff;
        transform: rotate(180deg);
    }

    .dropdown>a.active>i.dd-arrow {
        color: var(--tln-primary);
    }

    /* ---------- Nav dropdown menus ---------- */
    .dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%);
        min-width: 200px;
        background: #ffffff;
        border: 1px solid #eef0f3;
        border-radius: 10px;
        padding: 6px;
        list-style: none;
        margin: 0;
        box-shadow: 0 12px 28px rgba(17, 24, 39, 0.18);
        z-index: 1200;
    }

    .dropdown-menu::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: -12px;
        height: 12px;
    }

    .dropdown-menu li {
        margin: 0;
    }

    .dropdown-menu li a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        color: #1f2937;
        white-space: nowrap;
        transition: background var(--tln-transition), color var(--tln-transition);
    }

    .dropdown-menu li a i {
        width: 14px;
        text-align: center;
        font-size: 12px;
        color: #9ca3af;
    }

    .dropdown-menu li a:hover {
        background: #eef2ff;
        color: var(--tln-primary);
    }

    .dropdown-menu li a:hover i {
        color: var(--tln-primary);
    }

    @media (hover: hover) and (pointer: fine) {
        .dropdown:hover>.dropdown-menu {
            display: block;
        }
    }

    .dropdown.open>.dropdown-menu {
        display: block;
    }

    /* ---------- Mobile toggle ---------- */
    .nav-toggle {
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 6px;
        width: 40px;
        height: 40px;
        border-radius: var(--tln-radius-sm);
        transition: background var(--tln-transition);
    }

    .nav-toggle:hover {
        background: rgba(51, 100, 215, 0.08);
    }

    .nav-toggle span {
        display: block;
        width: 22px;
        height: 2px;
        background: var(--tln-text-mid);
        border-radius: 2px;
        transition: transform var(--tln-transition), opacity var(--tln-transition), background var(--tln-transition);
    }

    .nav-toggle[aria-expanded="true"] span:nth-child(1) {
        transform: translateY(7px) rotate(45deg);
    }

    .nav-toggle[aria-expanded="true"] span:nth-child(2) {
        opacity: 0;
        transform: scaleX(0);
    }

    .nav-toggle[aria-expanded="true"] span:nth-child(3) {
        transform: translateY(-7px) rotate(-45deg);
    }

    /* ---------- Tablet ---------- */
    @media (max-width: 1100px) {
        .main-nav {
            gap: 4px;
        }

        .main-nav>a,
        .dropdown>a {
            padding: 10px 13px;
            font-size: 0.82rem;
        }
    }

    @media (max-width: 900px) {
        .header-actions {
            gap: 12px;
        }

        .logo-mark,
        .logo-mark img {
            width: 150px;
        }

        .main-nav {
            gap: 2px;
        }

        .main-nav>a,
        .dropdown>a {
            padding: 10px 11px;
            font-size: 0.78rem;
        }
    }

    /* ---------- Mobile ---------- */
    @media (max-width: 768px) {
        .header-top {
            height: 70px;
            gap: 16px;
            padding: 8px 32px;
        }

        .logo {
            height: 54px;
        }

        .logo-mark {
            width: 140px;
            height: 54px;
        }

        .logo-mark img {
            width: 140px;
            height: 68px;
        }

        .nav-toggle {
            display: flex;
        }

        .header-bottom {
            display: none;
            animation: slideDown 0.25s ease;
        }

        .header-bottom.open {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-bottom-inner {
            display: block;
            min-height: auto;
            padding: 10px 32px 14px;
        }

        .main-nav {
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            gap: 4px;
            padding: 0;
        }

        .main-nav>a,
        .dropdown>a {
            width: 100%;
            margin: 2px 0;
            padding: 13px 16px;
            justify-content: flex-start;
            box-sizing: border-box;
            border-radius: var(--tln-radius-sm);
        }

        .dropdown {
            display: block;
            width: 100%;
        }

        /* arrow sits at the far right of the row on mobile */
        .dropdown>a>i.dd-arrow {
            margin-left: auto;
        }

        .dropdown-menu,
        .dropdown:hover>.dropdown-menu {
            position: static;
            transform: none;
            box-shadow: none;
            border: none;
            background: #274ea3;
            margin: 4px 0 6px;
            min-width: 0;
            width: 100%;
            padding: 4px 6px;
            box-sizing: border-box;
            display: none;
        }

        .dropdown.open>.dropdown-menu {
            display: block;
        }

        .dropdown-menu::before {
            display: none;
        }

        .dropdown-menu li a {
            color: #ffffff;
        }

        .dropdown-menu li a i {
            color: rgba(255, 255, 255, 0.7);
        }

        .dropdown-menu li a:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .dropdown-menu li a:hover i {
            color: #ffffff;
        }
    }

    @media (max-width: 480px) {
        .site-header .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .header-top {
            height: 64px;
            padding: 8px 16px;
            gap: 12px;
        }

        .logo {
            height: 50px;
        }

        .logo-mark {
            width: 125px;
            height: 50px;
        }

        .logo-mark img {
            width: 125px;
            height: 62px;
        }

        .header-actions {
            gap: 8px;
        }

        .icon-btn,
        .settings-icon-circle {
            width: 34px;
            height: 34px;
        }

        .icon-btn i,
        .settings-icon-circle {
            font-size: 13px;
        }

        .settings-top-dropdown {
            width: 230px;
        }

        .header-bottom-inner {
            padding: 10px 16px 14px;
        }

        .main-nav>a,
        .dropdown>a {
            padding: 12px 14px;
            font-size: 0.84rem;
        }
    }

    @media (max-width: 360px) {

        .logo-mark,
        .logo-mark img {
            width: 110px;
        }

        .header-actions {
            gap: 6px;
        }

        .nav-toggle {
            width: 36px;
            height: 36px;
        }
    }

    /* ---------- Reduced motion ---------- */
    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.01ms !important;
        }
    }
    /* ---------- Notification bell (header top, not part of blue nav) ---------- */
.header-actions .notif-wrap {
    position: relative;
    display: block;
}

/* Undo the blue-nav link styling that leaks into the bell */
.header-actions .notif-wrap > a.icon-btn {
    padding: 0;
    margin: 0;
    background: var(--tln-primary-light);
    color: var(--tln-primary);
    border-radius: 50%;
}

.header-actions .notif-wrap > a.icon-btn i {
    color: var(--tln-primary);
    font-size: 15px;
}

.header-actions .notif-wrap > a.icon-btn:hover,
.header-actions .notif-wrap:hover > a.icon-btn {
    background: #dbe6ff;
    transform: translateY(-1px);
}

.header-actions .notif-wrap > a.icon-btn:hover i,
.header-actions .notif-wrap:hover > a.icon-btn i {
    color: var(--tln-primary);
    transform: none;
}

/* Dropdown panel: open under the bell, aligned right */
.notif-menu {
    left: auto;
    right: 0;
    transform: none;
    min-width: 320px;
    max-height: 420px;
    overflow-y: auto;
}

.notif-menu .dropdown-item {
    display: block;
    padding: 10px 14px;
    font-size: 0.85rem;
    font-weight: 500;
    white-space: normal;
}

.notif-menu .dropdown-item:hover {
    background: #eef2ff;
    color: var(--tln-primary);
}

@media (max-width: 480px) {
    .notif-menu { min-width: 280px; right: -60px; }
}
</style>

<script>
    (function() {
        function initNavbar() {
            /* ---------- Account dropdown (event delegation) ---------- */
            const accountDropdown = document.getElementById('accountDropdown');

            function closeAccountDropdown() {
                if (!accountDropdown) return;
                accountDropdown.classList.remove('show');
                const btn = document.getElementById('accountBtn');
                if (btn) {
                    btn.classList.remove('open');
                    btn.setAttribute('aria-expanded', 'false');
                }
            }

            function openAccountDropdown() {
                if (!accountDropdown) return;
                accountDropdown.classList.add('show');
                const btn = document.getElementById('accountBtn');
                if (btn) {
                    btn.classList.add('open');
                    btn.setAttribute('aria-expanded', 'true');
                }
            }

            document.addEventListener('click', function(e) {
                const btn = e.target.closest('#accountBtn');
                if (btn) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isOpen = accountDropdown && accountDropdown.classList.contains('show');
                    if (isOpen) closeAccountDropdown();
                    else openAccountDropdown();
                    return;
                }

                if (accountDropdown && accountDropdown.classList.contains('show')) {
                    if (!accountDropdown.contains(e.target)) {
                        closeAccountDropdown();
                    }
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAccountDropdown();
                }
            });

            /* ---------- Mobile navigation ---------- */
            document.addEventListener('click', function(e) {
                const toggle = e.target.closest('#navToggle');
                if (toggle) {
                    const headerBottom = document.querySelector('.header-bottom');
                    if (!headerBottom) return;
                    const isOpen = headerBottom.classList.toggle('open');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                }
            });

            document.addEventListener('click', function(e) {
                const link = e.target.closest('.main-nav > a, .main-nav .dropdown-menu a');
                if (link && window.innerWidth <= 768) {
                    const headerBottom = document.querySelector('.header-bottom');
                    const navToggle = document.getElementById('navToggle');
                    headerBottom?.classList.remove('open');
                    navToggle?.setAttribute('aria-expanded', 'false');
                }
            });

            /* ---------- Nav dropdowns (My Services) ---------- */
            const isHoverDevice = () =>
                window.matchMedia('(hover: hover) and (pointer: fine)').matches;

            function closeAllDropdowns(except = null) {
                document.querySelectorAll('.main-nav .dropdown.open').forEach(function(dd) {
                    if (dd !== except) dd.classList.remove('open');
                });
            }

            document.addEventListener('click', function(e) {
                const link = e.target.closest('.main-nav .dropdown > a');

                if (link) {
                    if (isHoverDevice() && window.innerWidth > 768) return;

                    e.preventDefault();
                    const parent = link.parentElement;
                    const willOpen = !parent.classList.contains('open');
                    closeAllDropdowns(parent);
                    parent.classList.toggle('open', willOpen);
                    return;
                }

                if (!e.target.closest('.dropdown')) closeAllDropdowns();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeAllDropdowns();
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 768) {
                    document.querySelector('.header-bottom')?.classList.remove('open');
                    document.getElementById('navToggle')?.setAttribute('aria-expanded', 'false');
                    closeAllDropdowns();
                }
            });

            /* ---------- Scroll shadow ---------- */
            const siteHeader = document.querySelector('.site-header');
            if (siteHeader) {
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 10) {
                        siteHeader.style.boxShadow = '0 6px 28px rgba(0, 0, 0, 0.10)';
                    } else {
                        siteHeader.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.05)';
                    }
                }, {
                    passive: true
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initNavbar);
        } else {
            initNavbar();
        }
    })();
</script>