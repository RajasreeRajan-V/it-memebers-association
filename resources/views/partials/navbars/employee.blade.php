{{-- Tech Leaders Network Site Header (Employee Portal) --}}

{{-- Safety net: makes media queries work on phones if the layout has no viewport meta.
     Best practice is still to keep this in layouts/app.blade.php <head>. --}}
<script>
(function () {
    if (!document.querySelector('meta[name="viewport"]')) {
        var m = document.createElement('meta');
        m.name = 'viewport';
        m.content = 'width=device-width, initial-scale=1, viewport-fit=cover';
        document.head.appendChild(m);
    }
})();
</script>

<header class="site-header">

    {{-- ROW 1: LOGO + ACTIONS --}}
    <div class="header-top">
        <div class="header-wrap">

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="logo"
               aria-label="Tech Leaders Network - Home">
                <img src="{{ asset('assets/img/logo1.webp') }}"
                     alt="Tech Leaders Network Logo">
            </a>

            {{-- Header Actions --}}
            <div class="header-actions">

                {{-- Articles Icon --}}
                <a href="{{ route('employee.articles.index') }}"
                   class="round-btn {{ request()->routeIs('employee.articles.*') ? 'action-active' : '' }}"
                   aria-label="Articles"
                   title="Articles">
                    <i class="fa-solid fa-file-lines"></i>
                </a>

                {{-- Legal Help --}}
                <a href="{{ route('employee.legal-help.index') }}#messages-section"
                   class="round-btn legal-btn"
                   aria-label="Legal help"
                   title="Legal help">
                    <i class="fa-regular fa-comment-dots"></i>
                </a>

                {{-- Notifications --}}
                <a href="{{ route('employee.notifications.index') }}"
                   class="round-btn"
                   aria-label="Notifications ({{ $unreadNotificationCount ?? 0 }} unread)"
                   title="Notifications">

                    <i class="fa-solid fa-bell"></i>

                    @if(($unreadNotificationCount ?? 0) > 0)
                        <span class="pill-badge">
                            {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                {{-- Profile Dropdown --}}
                <div class="menu-wrap">

                    <button
                        class="profile-btn menu-trigger"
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

                        <a href="{{ route('employee.freelance-job.my-jobs') }}"
                           class="dropdown-item"
                           role="menuitem">
                            <i class="fa-solid fa-briefcase"></i>
                            <span>My Jobs</span>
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

                {{-- Mobile Menu Button (Hamburger) --}}
                <button
                    class="nav-toggle"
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


    {{-- ROW 2: BLUE NAVIGATION --}}
    <div class="header-bottom" id="headerBottom">
        <div class="header-wrap">

            <nav class="main-nav" id="mainNav" aria-label="Primary">

                {{-- Dashboard --}}
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge"></i>
                    <span>Home</span>
                </a>


                {{-- Jobs Dropdown --}}
                <div class="nav-dropdown" id="jobsDropdown">

                    <button type="button"
                        class="nav-dropdown-toggle {{
                            request()->routeIs('employee.jobs.*') ||
                            request()->routeIs('employee.freelance-jobs.*')
                                ? 'active' : ''
                        }}"
                        aria-expanded="false"
                        aria-haspopup="true">

                        <i class="fa-solid fa-briefcase"></i>
                        <span>Jobs</span>
                        <i class="fa-solid fa-chevron-down nav-dropdown-arrow"></i>
                    </button>

                    <div class="nav-dropdown-menu">

                        {{-- Regular Jobs --}}
                        <a href="{{ route('employee.jobs.index') }}"
                           class="{{ request()->routeIs('employee.jobs.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-briefcase"></i>
                            <span>Jobs</span>
                        </a>

                        {{-- Freelance Jobs --}}
                        <a href="{{ route('employee.freelance-jobs.index') }}"
                           class="{{ request()->routeIs('employee.freelance-jobs.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-laptop-code"></i>
                            <span>Freelance Jobs</span>
                        </a>

                    </div>
                </div>


                {{-- Training & Workshop Dropdown --}}
                <div class="nav-dropdown" id="trainingDropdown">

                    <button type="button"
                        class="nav-dropdown-toggle {{
                            request()->routeIs('employee.trainings.*') ||
                            request()->routeIs('employee.webinars*') ||
                            request()->routeIs('employee.workshops.*')
                                ? 'active' : ''
                        }}"
                        aria-expanded="false"
                        aria-haspopup="true">

                        <i class="fa-solid fa-graduation-cap"></i>
                        <span>Learning &amp; Development</span>
                        <i class="fa-solid fa-chevron-down nav-dropdown-arrow"></i>
                    </button>

                    <div class="nav-dropdown-menu">

                        {{-- Training --}}
                        <a href="{{ route('employee.trainings.index') }}"
                           class="{{ request()->routeIs('employee.trainings.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <span>Training</span>
                        </a>

                        {{-- Webinar --}}
                        <a href="{{ route('employee.webinars') }}"
                           class="{{ request()->routeIs('employee.webinars*') ? 'active' : '' }}">
                            <i class="fa-solid fa-video"></i>
                            <span>Webinar</span>
                        </a>

                        {{-- Workshops --}}
                        <a href="{{ route('employee.workshops.index') }}"
                           class="{{ request()->routeIs('employee.workshops.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span>Workshops</span>
                        </a>

                    </div>
                </div>


                {{-- Events --}}
                <a href="{{ route('employee.events.index') }}"
                   class="{{ request()->routeIs('employee.events.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Events</span>
                </a>


                {{-- Workplace Support --}}
                <a href="{{ route('employee.legal-help.index') }}"
                   class="{{ request()->routeIs('employee.legal-help.*') ? 'active' : '' }}">
                    <i class="fa-regular fa-comment-dots"></i>
                    <span>Workplace Support</span>
                </a>


                {{-- Investment --}}
                @if(Route::has('employee.investments.index'))
                    <a href="{{ route('employee.investments.index') }}"
                       class="{{ request()->routeIs('employee.investments.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-seedling"></i>
                        <span>My Investment Projects</span>
                    </a>
                @endif


                {{-- Find Investors --}}
                @if(Route::has('employee.investors.index'))
                    <a href="{{ route('employee.investors.index') }}"
                       class="{{ request()->routeIs('employee.investors.*') ? 'active' : '' }}">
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
   TECH LEADERS NETWORK - EMPLOYEE HEADER
   Hamburger menu appears at 1100px and below
   (phones + tablets). Desktop nav above 1100px.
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
    width: 100%;
    background: #fff;
    border-bottom: 1px solid var(--line);
    box-shadow: 0 2px 16px rgba(17, 24, 39, .06);
    font-family: "Inter", "Segoe UI", system-ui, -apple-system, sans-serif;
    -webkit-tap-highlight-color: transparent;
}

.site-header *,
.site-header *::before,
.site-header *::after {
    box-sizing: border-box;
}

.site-header button,
.site-header a {
    touch-action: manipulation;
}

.header-wrap {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 32px;
    display: flex;
    align-items: center;
}


/* ROW 1: LOGO + ACTIONS */

.header-top {
    height: 76px;
}

.header-top .header-wrap {
    height: 100%;
    justify-content: space-between;
    gap: 16px;
}

.header-top .header-wrap > * {
    min-width: 0;
}

.logo {
    display: flex;
    align-items: center;
    flex: 1 1 auto;
    min-width: 0;
    height: 100%;
    overflow: hidden;
    text-decoration: none;
}

.logo img {
    display: block;
    width: auto;
    height: 70px;
    min-width: 0;
    max-width: 100%;
    object-fit: contain;
    object-position: left center;
}

.header-actions {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    gap: 12px;
    margin-left: auto;
}


/* ROUND ICON BUTTONS */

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

a.round-btn:hover,
a.round-btn.action-active,
.profile-btn:hover .round-btn,
.profile-btn[aria-expanded="true"] .round-btn {
    background: var(--soft-blue-hover);
}

.round-btn.avatar {
    width: 40px;
    height: 40px;
    font-size: 16px;
}

.round-btn:focus-visible,
.profile-btn:focus-visible,
.dropdown-item:focus-visible,
.nav-toggle:focus-visible {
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
    max-width: calc(100vw - 24px);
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


/* ROW 2: BLUE NAVIGATION (DESKTOP) */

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
.nav-dropdown-toggle:hover i,
.nav-dropdown.open .nav-dropdown-toggle i {
    color: #fff;
}

.main-nav > a.active,
.nav-dropdown-toggle.active {
    background: #fff;
    color: var(--brand);
    font-weight: 600;
}

.main-nav > a.active i,
.nav-dropdown-toggle.active i {
    color: var(--brand);
}


/* NAV DROPDOWNS (DESKTOP) */

.nav-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.nav-dropdown-arrow {
    font-size: 10px;
    margin-left: 2px;
    transition: transform .25s ease;
}

.nav-dropdown.open .nav-dropdown-arrow {
    transform: rotate(180deg);
}

.nav-dropdown-menu {
    position: absolute;
    top: 100%;
    left: 50%;
    min-width: 210px;
    margin-top: 8px;
    padding: 6px;
    display: flex;
    flex-direction: column;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    box-shadow: 0 18px 40px rgba(17, 24, 39, .16);
    z-index: 1001;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateX(-50%) translateY(-6px);
    transition: opacity .2s ease, transform .2s ease, visibility .2s;
}

/* Invisible bridge for hover */

.nav-dropdown-menu::before {
    content: "";
    position: absolute;
    top: -10px;
    left: 0;
    right: 0;
    height: 10px;
}

.nav-dropdown.open .nav-dropdown-menu {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0);
}

.nav-dropdown-menu a {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 8px;
    color: #374151;
    font-size: .85rem;
    font-weight: 500;
    text-decoration: none;
    transition: background .2s ease, color .2s ease;
}

.nav-dropdown-menu a i {
    width: 16px;
    text-align: center;
    font-size: 13px;
    color: #6b7280;
}

.nav-dropdown-menu a:hover {
    background: rgba(51, 100, 215, .08);
    color: var(--brand);
}

.nav-dropdown-menu a:hover i {
    color: var(--brand);
}

.nav-dropdown-menu a.active {
    background: rgba(51, 100, 215, .10);
    color: var(--brand);
    font-weight: 600;
}

.nav-dropdown-menu a.active i {
    color: var(--brand);
}


/* HAMBURGER BUTTON (hidden on desktop) */

.nav-toggle {
    display: none;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 5px;
    width: 38px;
    height: 38px;
    padding: 0;
    border: none;
    border-radius: 50%;
    background: var(--soft-blue);
    cursor: pointer;
    flex-shrink: 0;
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


/* DESKTOP HOVER (only on real desktop widths) */

@media (min-width: 1101px) and (hover: hover) {

    .nav-dropdown:hover .nav-dropdown-menu {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(-50%) translateY(0);
    }

    .nav-dropdown:hover .nav-dropdown-toggle {
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .nav-dropdown:hover .nav-dropdown-toggle.active {
        background: #fff;
        color: var(--brand);
    }

    .nav-dropdown:hover .nav-dropdown-arrow {
        transform: rotate(180deg);
    }
}


/* SMALL DESKTOP: tighten nav so it stays on fewer rows */

@media (max-width: 1280px) and (min-width: 1101px) {

    .main-nav {
        gap: 2px;
    }

    .main-nav > a,
    .nav-dropdown-toggle {
        padding: 9px 11px;
        font-size: .82rem;
    }
}


/* =========================================================
   TABLET + MOBILE  (<= 1100px)  → HAMBURGER MENU
========================================================= */

@media (max-width: 1100px) {

    .header-wrap {
        padding: 0 20px;
    }

    .header-top {
        height: 68px;
    }

    .logo img {
        height: 58px;
    }

    /* Show hamburger — !important protects against other site CSS */
    .site-header .nav-toggle {
        display: flex !important;
    }

    /* Collapsed menu panel */
    .site-header .header-bottom {
        display: none;
    }

    .site-header .header-bottom.open {
        display: block;
        max-height: calc(100vh - 68px);
        max-height: calc(100dvh - 68px);
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
        border-top: 1px solid rgba(255, 255, 255, .15);
        padding-bottom: env(safe-area-inset-bottom, 0px);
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
        white-space: normal;
    }

    .main-nav > a i,
    .nav-dropdown-toggle > i:first-child {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    /* Dropdowns become inline accordions */
    .nav-dropdown {
        width: 100%;
        flex-direction: column;
        align-items: stretch;
    }

    .nav-dropdown-arrow {
        margin-left: auto;
    }

    .nav-dropdown-menu {
        position: static;
        display: none;
        min-width: 0;
        margin: 2px 0 4px;
        padding: 4px;
        background: rgba(0, 0, 0, .18);
        border: none;
        box-shadow: none;
        transform: none;
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    .nav-dropdown-menu::before {
        display: none;
    }

    .nav-dropdown.open .nav-dropdown-menu {
        display: flex;
        transform: none;
    }

    .nav-dropdown-menu a {
        min-height: 44px;
        color: rgba(255, 255, 255, .88);
    }

    .nav-dropdown-menu a i {
        color: rgba(255, 255, 255, .65);
    }

    .nav-dropdown-menu a:hover,
    .nav-dropdown-menu a.active {
        background: rgba(255, 255, 255, .14);
        color: #fff;
    }

    .nav-dropdown-menu a:hover i,
    .nav-dropdown-menu a.active i {
        color: #fff;
    }
}


/* PHONES / NARROW SCREENS
   (640px, not 480px, because the page container can be narrower than the screen) */

@media (max-width: 640px) {

    /* Workplace Support is already in the hamburger menu, so drop this icon
       and the profile arrow to guarantee the hamburger always fits. */
    .header-actions .legal-btn,
    .profile-btn .arrow {
        display: none;
    }

    .header-wrap {
        padding: 0 14px;
    }

    .header-top .header-wrap {
        gap: 8px;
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
        gap: 5px;
    }

    .menu-dropdown {
        width: 180px;
    }

    .logo img {
        height: 50px;
        max-width: 150px;
    }
}

@media (max-width: 380px) {

    .header-wrap {
        padding: 0 10px;
    }

    .header-actions {
        gap: 6px;
    }

    .round-btn,
    .nav-toggle {
        width: 32px;
        height: 32px;
        font-size: 13px;
    }

    .round-btn.avatar {
        width: 34px;
        height: 34px;
    }

    .profile-btn .arrow {
        display: none;
    }

    .logo img {
        height: 44px;
        max-width: 105px;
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

    /* Must match the CSS breakpoint above (max-width: 1100px) */
    var MOBILE_MAX = 1100;

    function isMobile() {
        return window.innerWidth <= MOBILE_MAX;
    }

    /* ---------------- PROFILE DROPDOWN ---------------- */

    var triggers = document.querySelectorAll('.menu-trigger');

    function closeAllMenus(except) {
        triggers.forEach(function (btn) {
            if (btn === except) return;

            var menu = document.getElementById(btn.getAttribute('aria-controls'));

            if (menu) {
                menu.classList.remove('show');
            }

            btn.setAttribute('aria-expanded', 'false');
        });
    }

    /* ---------------- NAV DROPDOWNS (Jobs, Learning) ---------------- */

    var navDropdowns = Array.prototype.slice.call(
        document.querySelectorAll('.site-header .nav-dropdown')
    );

    function closeNavDropdown(dropdown) {
        var toggle = dropdown.querySelector('.nav-dropdown-toggle');

        dropdown.classList.remove('open');

        if (toggle) {
            toggle.setAttribute('aria-expanded', 'false');
        }
    }

    function closeAllNavDropdowns(except) {
        navDropdowns.forEach(function (dropdown) {
            if (dropdown !== except) {
                closeNavDropdown(dropdown);
            }
        });
    }

    navDropdowns.forEach(function (dropdown) {

        var toggle = dropdown.querySelector('.nav-dropdown-toggle');

        if (!toggle) return;

        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            closeAllMenus();
            closeAllNavDropdowns(dropdown);

            var isOpen = dropdown.classList.toggle('open');

            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', function (e) {
        navDropdowns.forEach(function (dropdown) {
            if (!dropdown.contains(e.target)) {
                closeNavDropdown(dropdown);
            }
        });
    });

    /* ---------------- PROFILE DROPDOWN EVENTS ---------------- */

    triggers.forEach(function (btn) {

        var menu = document.getElementById(btn.getAttribute('aria-controls'));

        if (!menu) return;

        btn.addEventListener('click', function (e) {
            e.stopPropagation();

            closeAllNavDropdowns();
            closeAllMenus(btn);

            var isOpen = menu.classList.toggle('show');

            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.menu-wrap')) {
            closeAllMenus();
        }
    });

    /* ---------------- MOBILE NAVIGATION (HAMBURGER) ---------------- */

    var navToggle = document.getElementById('navToggle');
    var headerBottom = document.getElementById('headerBottom');

    function closeMobileNav() {
        if (!headerBottom || !navToggle) return;

        headerBottom.classList.remove('open');
        navToggle.setAttribute('aria-expanded', 'false');
    }

    if (navToggle && headerBottom) {

        navToggle.addEventListener('click', function (e) {
            e.stopPropagation();

            closeAllMenus();

            var isOpen = headerBottom.classList.toggle('open');

            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (!isOpen) {
                closeAllNavDropdowns();
            }
        });

        /* Close the mobile menu after tapping a real link */
        document.querySelectorAll(
            '.main-nav > a, .nav-dropdown-menu a'
        ).forEach(function (link) {
            link.addEventListener('click', function () {
                if (isMobile()) {
                    closeAllNavDropdowns();
                    closeMobileNav();
                }
            });
        });

        /* Reset state when resizing back to desktop */
        window.addEventListener('resize', function () {
            if (!isMobile()) {
                closeMobileNav();
                closeAllNavDropdowns();
            }
        });

        /* Tap outside the header closes the mobile menu */
        document.addEventListener('click', function (e) {
            if (isMobile() && !e.target.closest('.site-header')) {
                closeMobileNav();
            }
        });
    }

    /* ---------------- KEYBOARD ESCAPE ---------------- */

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeAllMenus();
            closeAllNavDropdowns();
            closeMobileNav();
        }
    });

});
</script>