{{-- Tech Leaders Network Site Header (Employer Portal) --}}

<header class="site-header">

    {{-- ROW 1: LOGO + ACTIONS --}}
    <div class="header-top">
        <div class="header-wrap">

            <a href="{{ route('dashboard') }}" class="logo"
               aria-label="Tech Leaders Network - Home">
                <img src="{{ asset('assets/img/logo1.webp') }}"
                     alt="Tech Leaders Network Logo">
            </a>

            <div class="header-actions">

                {{-- Notifications --}}
                @php
                    $unreadNotificationsCount = auth()->check()
                        ? \App\Models\EmployerPortalNotification::where('employer_id', auth()->id())
                            ->where('is_read', false)
                            ->count()
                        : 0;
                @endphp

                <a href="{{ route('employer.notifications.index') }}"
                   class="round-btn"
                   aria-label="Notifications"
                   title="Notifications">
                    <i class="fa-solid fa-bell"></i>

                    @if($unreadNotificationsCount > 0)
                        <span class="pill-badge">
                            {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>

                {{-- Profile Dropdown --}}
                <div class="menu-wrap">
                    <button class="profile-btn menu-trigger"
                            id="profileBtn"
                            type="button"
                            aria-label="Profile"
                            aria-haspopup="menu"
                            aria-expanded="false"
                            aria-controls="profileDropdown">

                        <span class="round-btn avatar">
                            <i class="fa-solid fa-user"></i>
                        </span>

                        <i class="fa-solid fa-chevron-down arrow"></i>
                    </button>

                    <div class="menu-dropdown"
                         id="profileDropdown"
                         role="menu">

                        <a href="{{ route('profile') }}"
                           class="dropdown-item"
                           role="menuitem">
                            <i class="fa-solid fa-user"></i>
                            <span>My Profile</span>
                        </a>

                        <a href="{{ Route::has('password.change') ? route('password.change') : url('/change-password') }}"
                           class="dropdown-item"
                           role="menuitem">
                            <i class="fa-solid fa-key"></i>
                            <span>Change Password</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <form method="POST" action="{{ route('membership-logout') }}">
                            @csrf
                            <button type="submit"
                                    class="dropdown-item logout"
                                    role="menuitem">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Mobile Menu Button --}}
                <button class="nav-toggle"
                        id="navToggle"
                        type="button"
                        aria-label="Toggle navigation"
                        aria-expanded="false"
                        aria-controls="headerBottom">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>
        </div>
    </div>

    {{-- ROW 2: NAVIGATION --}}
    <div class="header-bottom" id="headerBottom">
        <div class="header-wrap">

            <nav class="main-nav" id="mainNav" aria-label="Primary">

                {{-- Home --}}
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>

                {{-- OPPORTUNITIES DROPDOWN --}}
                @php
                    $opportunitiesActive =
                        request()->routeIs('employer.jobs.*') ||
                        request()->routeIs('employer.internships.*') ||
                        request()->routeIs('employer.startup-profile.*') ||
                        request()->routeIs('employer.projects.*');
                @endphp

                <div class="nav-dd {{ $opportunitiesActive ? 'current-section' : '' }}">

                    <button type="button"
                            class="nav-dd-trigger {{ $opportunitiesActive ? 'active' : '' }}"
                            aria-haspopup="true"
                            aria-expanded="false">

                        <i class="fa-solid fa-layer-group"></i>
                        <span>Opportunities</span>
                        <i class="fa-solid fa-chevron-down dd-arrow"></i>
                    </button>

                    <ul class="nav-dd-menu">

                        <li>
                            <a href="{{ route('employer.jobs.index') }}"
                               class="{{ request()->routeIs('employer.jobs.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-briefcase"></i>
                                <span>Jobs</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('employer.internships.index') }}"
                               class="{{ request()->routeIs('employer.internships.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-user-graduate"></i>
                                <span>Internships</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('employer.startup-profile.index') }}"
                               class="{{ request()->routeIs('employer.startup-profile.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-rocket"></i>
                                <span>Startup</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('employer.projects.index') }}"
                               class="{{ request()->routeIs('employer.projects.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-diagram-project"></i>
                                <span>Projects</span>
                            </a>
                        </li>

                    </ul>
                </div>

                {{-- Applicants --}}
                <a href="{{ route('employer.applicants.index') }}"
                   class="{{ request()->routeIs('employer.applicants.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>Applicants</span>
                </a>
                
                <a href="{{ route('employer.events.index') }}"
   class="{{ request()->routeIs('employer.events.*') ? 'active' : '' }}">
    <i class="fa-solid fa-calendar-days"></i>
    <span>Events</span>
</a>

                {{-- FREELANCER BIDS DROPDOWN --}}
                @php
                    $freelancerActive =
                        request()->routeIs('employer.freelancer.bids.*') ||
                        request()->routeIs('employer.work-reports.*') ||
                        request()->routeIs('employer.marketplace.*');
                @endphp

                <div class="nav-dd {{ $freelancerActive ? 'current-section' : '' }}">

                    <button type="button"
                            class="nav-dd-trigger {{ $freelancerActive ? 'active' : '' }}"
                            aria-haspopup="true"
                            aria-expanded="false">

                        <i class="fa-solid fa-user-check"></i>
                        <span>Freelancer Bids</span>
                        <i class="fa-solid fa-chevron-down dd-arrow"></i>
                    </button>

                    <ul class="nav-dd-menu">

                        <li>
                            <a href="{{ route('employer.freelancer.bids.index') }}"
                               class="{{ request()->routeIs('employer.freelancer.bids.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-list"></i>
                                <span>View Bids</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('employer.work-reports.index') }}"
                               class="{{ request()->routeIs('employer.work-reports.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-chart-line"></i>
                                <span>Work Reports</span>
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('employer.marketplace.index') }}"
                               class="{{ request()->routeIs('employer.marketplace.*') ? 'active' : '' }}">
                                <i class="fa-solid fa-handshake"></i>
                                <span>Freelancer Services</span>
                            </a>
                        </li>

                    </ul>
                </div>

                {{-- Investor & Funding --}}
                @if(Route::has('employer.investments.index'))
                    <a href="{{ route('employer.investments.index') }}"
                       class="{{ request()->routeIs('employer.investments.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                        <span>Investor &amp; Funding</span>
                    </a>
                @endif

                {{-- Find Investors (send your project to an investor) --}}
                @if(Route::has('employer.investors.index'))
                    <a href="{{ route('employer.investors.index') }}"
                       class="{{ request()->routeIs('employer.investors.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-tie"></i>
                        <span>Find Investors</span>
                    </a>
                @endif

            </nav>
        </div>
    </div>

</header>


<style>
/* =====================================================
   TECH LEADERS NETWORK - EMPLOYER HEADER
===================================================== */

.site-header {
    --brand: #3364d7;
    --brand-dark: #2f57c9;
    --soft-blue: #e9f0ff;
    --soft-blue-hover: #dbe7ff;
    --ink: #111827;
    --ink-soft: #64748b;
    --line: rgba(17, 24, 39, .08);

    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fff;
    border-bottom: 1px solid var(--line);
    box-shadow: 0 2px 16px rgba(17, 24, 39, .06);
    font-family: "Inter", "Segoe UI", system-ui, sans-serif;
}

.site-header *,
.site-header *::before,
.site-header *::after {
    box-sizing: border-box;
}

.site-header a,
.site-header button {
    -webkit-tap-highlight-color: transparent;
}

.header-wrap {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 32px;
    display: flex;
    align-items: center;
}

/* TOP HEADER */

.header-top {
    height: 76px;
}

.header-top .header-wrap {
    height: 100%;
    justify-content: space-between;
    gap: 24px;
}

.logo {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    height: 100%;
    text-decoration: none;
}

.logo img {
    display: block;
    width: auto;
    height: 70px;
    max-width: 260px;
    object-fit: contain;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-left: auto;
}

/* ICON BUTTONS */

.round-btn {
    position: relative;
    width: 38px;
    height: 38px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: var(--soft-blue);
    color: var(--brand);
    font-size: 15px;
    text-decoration: none;
    transition: background .2s ease;
}

.round-btn:hover,
.profile-btn:hover .round-btn,
.profile-btn[aria-expanded="true"] .round-btn {
    background: var(--soft-blue-hover);
}

.round-btn:focus-visible,
.profile-btn:focus-visible,
.nav-toggle:focus-visible,
.nav-dd-trigger:focus-visible,
.dropdown-item:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 3px;
}

.pill-badge {
    position: absolute;
    top: -5px;
    right: -6px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    border: 2px solid #fff;
    background: #ef4444;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
}

/* PROFILE MENU */

.menu-wrap {
    position: relative;
}

.profile-btn {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0;
    border: none;
    background: transparent;
    cursor: pointer;
    font-family: inherit;
}

.round-btn.avatar {
    width: 40px;
    height: 40px;
    font-size: 16px;
}

.profile-btn .arrow {
    font-size: 10px;
    color: var(--brand);
    transition: transform .25s ease;
}

.profile-btn[aria-expanded="true"] .arrow {
    transform: rotate(180deg);
}

.menu-dropdown {
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    width: 190px;
    padding: 6px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 18px 40px rgba(17, 24, 39, .16);
    z-index: 1005;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(-6px);
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
}

.menu-dropdown.show {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 10px 12px;
    border: none;
    border-radius: 9px;
    background: transparent;
    color: var(--ink);
    font-family: inherit;
    font-size: .88rem;
    font-weight: 500;
    text-align: left;
    text-decoration: none;
    cursor: pointer;
}

.dropdown-item i {
    width: 16px;
    text-align: center;
    color: var(--ink-soft);
}

.dropdown-item:hover {
    background: #f3f6fc;
}

.dropdown-item.logout,
.dropdown-item.logout i {
    color: #dc2626;
}

.dropdown-item.logout:hover {
    background: #fef2f2;
}

.dropdown-divider {
    height: 1px;
    margin: 4px 6px;
    background: var(--line);
}

/* BLUE NAVIGATION */

.header-bottom {
    background: linear-gradient(90deg, var(--brand-dark), var(--brand));
}

.header-bottom .header-wrap {
    min-height: 52px;
    justify-content: center;
}

.main-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px;
    width: 100%;
    padding: 6px 0;
}

.main-nav > a,
.main-nav > .nav-dd > .nav-dd-trigger {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 38px;
    padding: 9px 15px;
    border: none;
    border-radius: 9px;
    background: transparent;
    color: rgba(255, 255, 255, .9);
    font-family: inherit;
    font-size: .86rem;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background .2s ease, color .2s ease;
}

.main-nav > a > i,
.main-nav > .nav-dd > .nav-dd-trigger > i {
    font-size: 13px;
    color: rgba(255, 255, 255, .78);
}

.main-nav > a:hover,
.main-nav > .nav-dd:hover > .nav-dd-trigger,
.main-nav > .nav-dd.open > .nav-dd-trigger,
.main-nav > .nav-dd:focus-within > .nav-dd-trigger {
    background: rgba(255, 255, 255, .15);
    color: #fff;
}

.main-nav > a.active,
.main-nav > .nav-dd > .nav-dd-trigger.active {
    background: #fff;
    color: var(--brand);
    font-weight: 600;
}

.main-nav > a.active > i,
.main-nav > .nav-dd > .nav-dd-trigger.active > i {
    color: var(--brand);
}

.main-nav .dd-arrow {
    font-size: 10px !important;
    transition: transform .25s ease;
}

.nav-dd:hover .dd-arrow,
.nav-dd.open .dd-arrow,
.nav-dd:focus-within .dd-arrow {
    transform: rotate(180deg);
}

/* NAV DROPDOWNS */

.main-nav > .nav-dd {
    position: relative;
}

.nav-dd-menu {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    min-width: 225px;
    margin: 0;
    padding: 6px;
    list-style: none;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 18px 40px rgba(17, 24, 39, .16);
    z-index: 1003;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(-6px);
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
}

.nav-dd-menu::before {
    content: "";
    position: absolute;
    top: -10px;
    left: 0;
    right: 0;
    height: 10px;
}

.nav-dd:hover > .nav-dd-menu,
.nav-dd:focus-within > .nav-dd-menu,
.nav-dd.open > .nav-dd-menu {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

.nav-dd-menu li {
    margin: 0;
    padding: 0;
}

.nav-dd-menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 42px;
    padding: 10px 12px;
    border-radius: 9px;
    color: var(--ink);
    font-size: .88rem;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    transition: background .15s ease, color .15s ease;
}

.nav-dd-menu a i {
    width: 17px;
    text-align: center;
    font-size: 14px;
    color: var(--ink-soft);
}

.nav-dd-menu a:hover,
.nav-dd-menu a:focus-visible,
.nav-dd-menu a.active {
    background: var(--soft-blue);
    color: var(--brand);
    outline: none;
}

.nav-dd-menu a:hover i,
.nav-dd-menu a.active i {
    color: var(--brand);
}

.nav-dd-menu a.active {
    font-weight: 600;
}

/* MOBILE TOGGLE */

.nav-toggle {
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    width: 38px;
    height: 38px;
    border: none;
    border-radius: 50%;
    background: var(--soft-blue);
    cursor: pointer;
}

.nav-toggle span {
    display: block;
    width: 16px;
    height: 2px;
    border-radius: 2px;
    background: var(--brand);
    transition: transform .25s ease, opacity .2s ease;
}

.nav-toggle[aria-expanded="true"] span:nth-child(1) {
    transform: translateY(7px) rotate(45deg);
}

.nav-toggle[aria-expanded="true"] span:nth-child(2) {
    opacity: 0;
}

.nav-toggle[aria-expanded="true"] span:nth-child(3) {
    transform: translateY(-7px) rotate(-45deg);
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .header-wrap {
        padding-left: 22px;
        padding-right: 22px;
    }

    .main-nav {
        gap: 3px;
    }

    .main-nav > a,
    .main-nav > .nav-dd > .nav-dd-trigger {
        padding-left: 10px;
        padding-right: 10px;
        font-size: .81rem;
        gap: 6px;
    }
}

@media (max-width: 900px) {
    .header-wrap {
        padding-left: 18px;
        padding-right: 18px;
    }

    .main-nav > a,
    .main-nav > .nav-dd > .nav-dd-trigger {
        padding-left: 8px;
        padding-right: 8px;
        font-size: .77rem;
    }
}

@media (max-width: 768px) {
    .header-top {
        height: 68px;
    }

    .logo img {
        height: 58px;
        max-width: 210px;
    }

    .nav-toggle {
        display: flex;
    }

    .header-bottom {
        display: none;
    }

    .header-bottom.open {
        display: block;
        max-height: calc(100vh - 68px);
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        border-top: 1px solid rgba(255, 255, 255, .15);
    }

    .header-bottom .header-wrap {
        min-height: 0;
    }

    .main-nav {
        flex-direction: column;
        align-items: stretch;
        flex-wrap: nowrap;
        gap: 3px;
        padding: 10px 0;
    }

    .main-nav > a,
    .main-nav > .nav-dd > .nav-dd-trigger {
        justify-content: flex-start;
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        gap: 12px;
        font-size: .92rem;
        text-align: left;
    }

    .main-nav > a > i,
    .main-nav > .nav-dd > .nav-dd-trigger > i {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    .main-nav > .nav-dd {
        width: 100%;
    }

    .main-nav > .nav-dd > .nav-dd-trigger .dd-arrow {
        width: auto;
        margin-left: auto;
        font-size: 11px !important;
    }

    /* Mobile dropdowns behave as accordions */
    .nav-dd-menu,
    .nav-dd:hover > .nav-dd-menu,
    .nav-dd:focus-within > .nav-dd-menu {
        position: static;
        display: none;
        min-width: 0;
        margin: 2px 0 5px 14px;
        padding: 4px;
        background: rgba(255, 255, 255, .12);
        border: none;
        border-radius: 10px;
        box-shadow: none;
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: none;
    }

    .nav-dd.open > .nav-dd-menu {
        display: block;
    }

    .nav-dd-menu::before {
        display: none;
    }

    .nav-dd-menu a {
        min-height: 42px;
        color: rgba(255, 255, 255, .94);
    }

    .nav-dd-menu a i {
        color: rgba(255, 255, 255, .75);
    }

    .nav-dd-menu a:hover,
    .nav-dd-menu a:focus-visible,
    .nav-dd-menu a.active {
        background: rgba(255, 255, 255, .2);
        color: #fff;
    }

    .nav-dd-menu a:hover i,
    .nav-dd-menu a.active i {
        color: #fff;
    }
}

@media (max-width: 480px) {
    .header-wrap {
        padding-left: 14px;
        padding-right: 14px;
    }

    .header-actions {
        gap: 8px;
    }

    .round-btn,
    .nav-toggle {
        width: 34px;
        height: 34px;
        font-size: 14px;
    }

    .round-btn.avatar {
        width: 36px;
        height: 36px;
    }

    .profile-btn {
        gap: 6px;
    }

    .menu-dropdown {
        width: 180px;
    }

    .logo img {
        height: 52px;
        max-width: 160px;
    }
}

@media (max-width: 360px) {
    .header-actions {
        gap: 6px;
    }

    .profile-btn .arrow {
        display: none;
    }

    .logo img {
        height: 46px;
        max-width: 120px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .site-header * {
        transition: none !important;
    }
}
</style>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* PROFILE DROPDOWN */

    var profileTriggers = document.querySelectorAll('.menu-trigger');

    function closeProfileMenus(except) {
        profileTriggers.forEach(function (btn) {
            if (btn === except) return;

            var menu = document.getElementById(
                btn.getAttribute('aria-controls')
            );

            if (menu) menu.classList.remove('show');

            btn.setAttribute('aria-expanded', 'false');
        });
    }

    profileTriggers.forEach(function (btn) {
        var menu = document.getElementById(
            btn.getAttribute('aria-controls')
        );

        if (!menu) return;

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            closeProfileMenus(btn);

            var isOpen = menu.classList.toggle('show');

            btn.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.menu-wrap')) {
            closeProfileMenus();
        }
    });

    /* MOBILE NAVIGATION */

    var navToggle = document.getElementById('navToggle');
    var headerBottom = document.getElementById('headerBottom');

    function closeMobileNav() {
        if (!headerBottom || !navToggle) return;

        headerBottom.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
        closeNavDropdowns();
    }

    if (navToggle && headerBottom) {
        navToggle.addEventListener('click', function () {
            var isOpen = headerBottom.classList.toggle('open');

            navToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });

        headerBottom.querySelectorAll('.main-nav > a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    closeMobileNav();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                headerBottom.classList.remove('open');
                navToggle.setAttribute('aria-expanded', 'false');
                closeNavDropdowns();
            }
        });

        document.addEventListener('click', function (e) {
            if (
                window.innerWidth <= 768 &&
                !e.target.closest('.site-header')
            ) {
                closeMobileNav();
            }
        });
    }

    /* NAV DROPDOWNS */

    var navDropdowns = document.querySelectorAll('.main-nav > .nav-dd');

    function closeNavDropdowns(except) {
        navDropdowns.forEach(function (dd) {
            if (dd === except) return;

            dd.classList.remove('open');

            var trigger = dd.querySelector('.nav-dd-trigger');

            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    navDropdowns.forEach(function (dd) {
        var trigger = dd.querySelector('.nav-dd-trigger');

        if (!trigger) return;

        trigger.addEventListener('click', function (e) {
            e.preventDefault();

            closeNavDropdowns(dd);

            var isOpen = dd.classList.toggle('open');

            trigger.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });

        dd.querySelectorAll('.nav-dd-menu a').forEach(function (link) {
            link.addEventListener('click', function () {
                closeNavDropdowns();

                if (window.innerWidth <= 768) {
                    closeMobileNav();
                }
            });
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.main-nav > .nav-dd')) {
            closeNavDropdowns();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeProfileMenus();
            closeNavDropdowns();
            closeMobileNav();
        }
    });

});
</script>