<!-- Tech Leaders Network Site Header (Student Portal) -->

<header class="site-header">

    <!-- ROW 1: LOGO + ACTIONS -->
    <div class="header-top">
        <div class="header-wrap">

            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="logo"
               aria-label="Tech Leaders Network - Home">
                <img src="{{ asset('assets/img/logo1.webp') }}"
                     alt="Tech Leaders Network Logo">
            </a>

            <!-- Header Actions -->
            <div class="header-actions">

                <!-- Articles -->
                <a href="{{ route('student.articles.index') }}"
                   class="round-btn {{ request()->routeIs('student.articles.*') ? 'action-active' : '' }}"
                   aria-label="Articles"
                   title="Articles">
                    <i class="fa-regular fa-file-lines"></i>
                </a>

                <!-- Notifications -->
                <a href="{{ route('student.notifications.index') }}"
                   class="round-btn"
                   id="studentBell"
                   aria-label="Notifications"
                   title="Notifications">

                    <svg width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>

                    @if(($unreadNotificationCount ?? 0) > 0)
                        <span class="pill-badge" id="studentBellCount">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                <!-- Profile Dropdown -->
                <div class="menu-wrap">

                    <button class="profile-btn menu-trigger"
                            id="profileBtn"
                            type="button"
                            aria-label="Profile"
                            title="Profile"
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

                        <div class="dropdown-divider" role="separator"></div>

                        <form method="POST"
                              action="{{ route('membership-logout') }}">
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

                <!-- Mobile Menu Button -->
                <button class="nav-toggle"
                        id="navToggle"
                        type="button"
                        aria-label="Toggle navigation"
                        aria-expanded="false"
                        aria-controls="mainNav">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>
        </div>
    </div>

    <!-- ROW 2: BLUE NAVIGATION -->
    <div class="header-bottom" id="headerBottom">
        <div class="header-wrap">

            <nav class="main-nav" id="mainNav" aria-label="Primary">

                <!-- HOME -->
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>

                <!-- MENTOR DROPDOWN -->
                <div class="nav-dropdown">

                    <button type="button"
                            class="nav-dropdown-toggle {{
                                request()->routeIs('student.mentorship.*')
                                || request()->routeIs('student.mentors.*')
                                || request()->routeIs('student.sessions.*')
                                || request()->routeIs('student.resume-review.*')
                                || request()->routeIs('student.mock-interviews.*')
                                ? 'active' : ''
                            }}"
                            aria-haspopup="true"
                            aria-expanded="false">

                        <i class="fa-solid fa-user-group"></i>
                        <span>Mentor</span>
                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                    </button>

                    <div class="nav-dropdown-menu">

                        <!-- My Mentorship -->
                        <a href="{{ route('student.mentorship.index') }}"
                           class="{{
                                request()->routeIs('student.mentorship.*')
                                || request()->routeIs('student.mentors.*')
                                ? 'active' : ''
                           }}">
                            <i class="fa-solid fa-user-group"></i>
                            <span>My Mentorship</span>
                        </a>

                        <!-- My Sessions -->
                        <a href="{{ route('student.sessions.upcoming') }}"
                           class="{{ request()->routeIs('student.sessions.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-calendar-days"></i>
                            <span>My Sessions</span>
                        </a>

                        <!-- Resume Reviews -->
                        <a href="{{ route('student.resume-review.index') }}"
                           class="{{ request()->routeIs('student.resume-review.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-file-lines"></i>
                            <span>Resume Reviews</span>
                        </a>

                        <!-- Mock Interviews -->
                        <a href="{{ route('student.mock-interviews.index') }}"
                           class="{{ request()->routeIs('student.mock-interviews.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-comments"></i>
                            <span>Mock Interviews</span>
                        </a>

                    </div>
                </div>

                <!-- ALL EVENTS -->
                <a href="{{ route('student.events.index') }}"
                   class="{{ request()->routeIs('student.events.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Events</span>
                </a>

                <!-- TRAININGS & WORKSHOPS -->
                <div class="nav-dropdown">

                    <button type="button"
                            class="nav-dropdown-toggle {{
                                request()->routeIs('student.trainings.*')
                                || request()->routeIs('student.webinars.*')
                                ? 'active' : ''
                            }}"
                            aria-haspopup="true"
                            aria-expanded="false">

                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Learning &amp; Development</span>
                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                    </button>

                    <div class="nav-dropdown-menu">

                        <a href="{{ route('student.trainings.index') }}"
                           class="{{ request()->routeIs('student.trainings.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <span>Trainings</span>
                        </a>

                        <a href="{{ route('student.webinars.index') }}"
                           class="{{ request()->routeIs('student.webinars.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-video"></i>
                            <span>Webinars</span>
                        </a>
                        
                        <a href="{{ route('student.workshops.index') }}"
   class="{{ request()->routeIs('student.workshops.*') ? 'active' : '' }}">
    <i class="fa-solid fa-screwdriver-wrench"></i>
    <span>Workshops</span>
</a>

                    </div>
                </div>

                <!-- CAREERS -->
                <div class="nav-dropdown">

                    <button type="button"
                            class="nav-dropdown-toggle {{
                                request()->routeIs('student.internships.*')
                                || request()->routeIs('student.jobs.*')
                                ? 'active' : ''
                            }}"
                            aria-haspopup="true"
                            aria-expanded="false">

                        <i class="fa-solid fa-briefcase"></i>
                        <span>Careers</span>
                        <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                    </button>

                    <div class="nav-dropdown-menu">

                        <a href="{{ route('student.internships.index') }}"
                           class="{{ request()->routeIs('student.internships.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-graduate"></i>
                            <span>Internships</span>
                        </a>

                        <a href="{{ route('student.jobs.index') }}"
                           class="{{ request()->routeIs('student.jobs.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-briefcase"></i>
                            <span>Jobs</span>
                        </a>
                            <a href="{{ route('student.projects.index') }}"
                           class="{{ request()->routeIs('student.projects.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-briefcase"></i>
                            <span>Freelance Job</span>
                        </a>
                    </div>
                </div>

                <!-- INVESTMENT -->
                @if(Route::has('student.investments.index'))

                    <div class="nav-dropdown">

                        <button type="button"
                                class="nav-dropdown-toggle {{
                                    request()->routeIs('student.investments.*')
                                    || request()->routeIs('student.investors.*')
                                    ? 'active' : ''
                                }}"
                                aria-haspopup="true"
                                aria-expanded="false">

                            <i class="fa-solid fa-seedling"></i>
                            <span>Investment</span>
                            <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
                        </button>

                        <div class="nav-dropdown-menu">

                            <a href="{{ route('student.investments.index') }}"
                               class="{{
                                    request()->routeIs('student.investments.*')
                                    && !request()->routeIs('student.investments.create')
                                    ? 'active' : ''
                               }}">
                                <i class="fa-solid fa-seedling"></i>
                                <span>My Projects</span>
                            </a>

                            @if(Route::has('student.investments.create'))
                                <a href="{{ route('student.investments.create') }}"
                                   class="{{ request()->routeIs('student.investments.create') ? 'active' : '' }}">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    <span>Submit a Project</span>
                                </a>
                            @endif

                            @if(Route::has('student.investors.index'))
                                <a href="{{ route('student.investors.index') }}"
                                   class="{{ request()->routeIs('student.investors.*') ? 'active' : '' }}">
                                    <i class="fa-solid fa-user-tie"></i>
                                    <span>Find Investors</span>
                                </a>
                            @endif

                        </div>
                    </div>

                @endif

            </nav>
        </div>
    </div>

</header>

<style>
/* =========================================================
   TECH LEADERS NETWORK - STUDENT HEADER
========================================================= */

.site-header {
    --brand: #3364d7;
    --brand-dark: #2f57c9;
    --soft-blue: #e9f0ff;
    --soft-blue-hover: #dbe7ff;
    --ink: #111827;
    --ink-soft: #4b5563;
    --line: rgba(17, 24, 39, .08);

    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fff;
    border-bottom: 1px solid var(--line);
    box-shadow: 0 2px 16px rgba(17, 24, 39, .06);
    font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
}

.site-header *,
.site-header *::before,
.site-header *::after {
    box-sizing: border-box;
}

.header-wrap {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 32px;
    display: flex;
    align-items: center;
}

/* ROW 1 */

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
    transition: background .2s ease, color .2s ease;
}

a.round-btn:hover,
.profile-btn:hover .round-btn,
.profile-btn[aria-expanded="true"] .round-btn {
    background: var(--soft-blue-hover);
}

.round-btn.action-active {
    background: var(--brand);
    color: #fff;
}

.round-btn.action-active:hover {
    background: var(--brand-dark);
    color: #fff;
}

.round-btn.avatar {
    width: 40px;
    height: 40px;
    font-size: 16px;
}

.round-btn:focus-visible,
.profile-btn:focus-visible,
.dropdown-item:focus-visible,
.nav-toggle:focus-visible,
.nav-dropdown-menu > a:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 3px;
}

.main-nav > a:focus-visible,
.nav-dropdown-toggle:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
}

/* NOTIFICATION BADGE */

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
    font-size: .62rem;
    font-weight: 700;
    line-height: 1;
}

/* PROFILE DROPDOWN */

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
    z-index: 1001;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-6px);
    transition: opacity .18s ease, transform .18s ease, visibility .18s;
}

.menu-dropdown.show {
    opacity: 1;
    visibility: visible;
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
    background: none;
    color: var(--ink);
    font-family: inherit;
    font-size: .88rem;
    font-weight: 500;
    text-align: left;
    text-decoration: none;
    cursor: pointer;
    transition: background .15s ease;
}

.dropdown-item i {
    width: 16px;
    text-align: center;
    font-size: 14px;
    color: var(--ink-soft);
}

.dropdown-item:hover {
    background: #f3f4f6;
}

.dropdown-item.logout,
.dropdown-item.logout i {
    color: #dc2626;
}

.dropdown-item.logout:hover {
    background: rgba(220, 38, 38, .08);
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
.nav-dropdown-toggle {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border: none;
    border-radius: 9px;
    background: transparent;
    color: rgba(255, 255, 255, .88);
    font-family: inherit;
    font-size: .86rem;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background .2s ease, color .2s ease;
}

.main-nav > a i,
.nav-dropdown-toggle > i:first-child {
    font-size: 13px;
    color: rgba(255, 255, 255, .7);
}

.main-nav > a:hover,
.nav-dropdown-toggle:hover,
.nav-dropdown.open .nav-dropdown-toggle {
    background: rgba(255, 255, 255, .15);
    color: #fff;
}

.main-nav > a:hover i,
.nav-dropdown-toggle:hover > i,
.nav-dropdown.open .nav-dropdown-toggle > i {
    color: #fff;
}

.main-nav > a.active,
.nav-dropdown-toggle.active {
    background: #fff;
    color: var(--brand);
    font-weight: 600;
}

.main-nav > a.active i,
.nav-dropdown-toggle.active > i {
    color: var(--brand);
}

/* NAV DROPDOWNS */

.nav-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.nav-dropdown .dropdown-arrow {
    font-size: 9px;
    margin-left: 2px;
    transition: transform .25s ease;
}

.nav-dropdown.open .dropdown-arrow {
    transform: rotate(180deg);
}

.nav-dropdown-menu {
    position: absolute;
    top: calc(100% + 10px);
    left: 50%;
    width: 230px;
    padding: 6px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, .18);
    z-index: 1100;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateX(-50%) translateY(-8px);
    transition: opacity .2s ease, transform .2s ease, visibility .2s ease;
}

.nav-dropdown.open .nav-dropdown-menu {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0);
}

.nav-dropdown-menu > a {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 11px 12px;
    border-radius: 9px;
    color: #374151;
    font-size: .86rem;
    font-weight: 500;
    text-decoration: none;
    transition: background .2s ease, color .2s ease;
}

.nav-dropdown-menu > a i {
    width: 18px;
    text-align: center;
    font-size: 14px;
    color: #6b7280;
}

.nav-dropdown-menu > a:hover,
.nav-dropdown-menu > a.active {
    background: #eef3ff;
    color: var(--brand);
}

.nav-dropdown-menu > a:hover i,
.nav-dropdown-menu > a.active i {
    color: var(--brand);
}

.nav-dropdown-menu > a.active {
    font-weight: 600;
}

/* MOBILE MENU BUTTON */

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
    .main-nav {
        gap: 2px;
    }

    .main-nav > a,
    .nav-dropdown-toggle {
        padding: 9px 11px;
        font-size: .82rem;
    }
}

@media (max-width: 900px) {
    .header-wrap {
        padding: 0 20px;
    }

    .main-nav > a,
    .nav-dropdown-toggle {
        padding: 9px 9px;
        gap: 6px;
        font-size: .78rem;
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
        gap: 2px;
        padding: 10px 0;
    }

    .main-nav > a,
    .nav-dropdown-toggle {
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        gap: 12px;
        font-size: .92rem;
    }

    .main-nav > a i,
    .nav-dropdown-toggle > i:first-child {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    .nav-dropdown {
        display: block;
        width: 100%;
    }

    .nav-dropdown-toggle .dropdown-arrow {
        margin-left: auto;
    }

    .nav-dropdown-menu {
        position: static;
        width: 100%;
        max-height: 0;
        padding: 0 6px;
        margin: 0;
        overflow: hidden;
        border: none;
        box-shadow: none;
        transform: none;
        transition: max-height .25s ease, padding .25s ease, opacity .2s ease;
    }

    .nav-dropdown.open .nav-dropdown-menu {
        max-height: 500px;
        padding: 6px;
        margin-top: 4px;
        transform: none;
    }
}

@media (max-width: 480px) {
    .header-wrap {
        padding: 0 14px;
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

    var triggers = document.querySelectorAll('.menu-trigger');

    function closeAllMenus(except) {
        triggers.forEach(function (btn) {
            if (btn === except) return;

            var menu = document.getElementById(
                btn.getAttribute('aria-controls')
            );

            if (menu) {
                menu.classList.remove('show');
            }

            btn.setAttribute('aria-expanded', 'false');
        });
    }

    /* NAV DROPDOWNS */

    var navDropdowns = document.querySelectorAll('.nav-dropdown');

    function closeAllNavDropdowns(except) {
        navDropdowns.forEach(function (dd) {
            if (dd === except) return;

            dd.classList.remove('open');

            var toggle = dd.querySelector('.nav-dropdown-toggle');

            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* PROFILE BUTTON EVENTS */

    triggers.forEach(function (btn) {
        var menu = document.getElementById(
            btn.getAttribute('aria-controls')
        );

        if (!menu) return;

        btn.addEventListener('click', function (e) {
            e.stopPropagation();

            closeAllNavDropdowns();
            closeAllMenus(btn);

            var isOpen = menu.classList.toggle('show');

            btn.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });
    });

    /* NAV DROPDOWN EVENTS */

    navDropdowns.forEach(function (dd) {
        var toggle = dd.querySelector('.nav-dropdown-toggle');

        if (!toggle) return;

        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            closeAllMenus();
            closeAllNavDropdowns(dd);

            var isOpen = dd.classList.toggle('open');

            toggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });
    });

    /* LIVE NOTIFICATION COUNT */

    setInterval(function () {
        fetch("{{ route('student.notifications.count') }}", {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(function (response) {
            if (!response.ok) {
                throw new Error('Notification request failed');
            }

            return response.json();
        })
        .then(function (data) {
            var badge = document.getElementById('studentBellCount');
            var bell = document.getElementById('studentBell');
            var count = Number(data.count) || 0;

            if (count > 0) {
                if (!badge && bell) {
                    badge = document.createElement('span');
                    badge.className = 'pill-badge';
                    badge.id = 'studentBellCount';
                    bell.appendChild(badge);
                }

                if (badge) {
                    badge.textContent = count > 99 ? '99+' : count;
                }
            } else if (badge) {
                badge.remove();
            }
        })
        .catch(function () {});
    }, 60000);

    /* CLICK OUTSIDE */

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.menu-wrap')) {
            closeAllMenus();
        }

        if (!e.target.closest('.nav-dropdown')) {
            closeAllNavDropdowns();
        }
    });

    /* ESCAPE KEY */

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllMenus();
            closeAllNavDropdowns();
            closeMobileNav();
        }
    });

    /* MOBILE NAVIGATION */

    var navToggle = document.getElementById('navToggle');
    var headerBottom = document.getElementById('headerBottom');

    function closeMobileNav() {
        if (!headerBottom || !navToggle) return;

        headerBottom.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');

        closeAllNavDropdowns();
    }

    if (navToggle && headerBottom) {
        navToggle.addEventListener('click', function () {
            var isOpen = headerBottom.classList.toggle('open');

            navToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            if (!isOpen) {
                closeAllNavDropdowns();
            }
        });

        document.querySelectorAll(
            '.main-nav > a, .nav-dropdown-menu > a'
        ).forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    closeMobileNav();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeMobileNav();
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

});
</script>