<!-- Tech Leaders Network Site Header (Mentor Portal) -->

<header class="site-header">

    <!-- ROW 1: LOGO + ACTIONS -->
    <div class="header-top">
        <div class="header-wrap">

            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="logo" aria-label="Tech Leaders Network - Home">
                <img src="{{ asset('assets/img/logo1.webp') }}" alt="Tech Leaders Network Logo">
            </a>

            <!-- Actions: Articles, Notifications, Profile -->
            <div class="header-actions">

                <!-- Articles -->
                <a href="{{ route('mentor.articles.index') }}"
                   class="round-btn {{ request()->routeIs('mentor.articles.*') ? 'active' : '' }}"
                   aria-label="Articles"
                   title="Articles">
                    <i class="fa-solid fa-newspaper"></i>
                </a>

                <!-- Notifications -->
                <a href="{{ route('mentor.notifications.index') }}" class="round-btn" id="mentorBell" aria-label="Notifications" title="Notifications">
                    <i class="fa-solid fa-bell"></i>
                    @if(($unreadNotificationCount ?? 0) > 0)
                        <span class="pill-badge" id="mentorBellCount">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                    @endif
                </a>

                <!-- Profile dropdown -->
                <div class="menu-wrap">
                    <button
                        class="profile-btn menu-trigger"
                        id="profileBtn"
                        type="button"
                        aria-label="Profile"
                        title="Profile"
                        aria-haspopup="menu"
                        aria-expanded="false"
                        aria-controls="profileDropdown"
                    >
                        <span class="round-btn avatar">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <i class="fa-solid fa-chevron-down arrow"></i>
                    </button>

                    <div class="menu-dropdown" id="profileDropdown" role="menu">

                        <a href="{{ route('profile') }}" class="dropdown-item" role="menuitem">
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

                        <form method="POST" action="{{ route('membership-logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item logout" role="menuitem">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Logout</span>
                            </button>
                        </form>

                    </div>
                </div>

                <!-- Mobile menu button -->
                <button
                    class="nav-toggle"
                    id="navToggle"
                    type="button"
                    aria-label="Toggle navigation"
                    aria-expanded="false"
                    aria-controls="mainNav"
                >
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

                <a href="{{ route('mentor.dashboard') }}"
                   class="{{ request()->routeIs('mentor.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>

                <a href="{{ route('mentor.mentees.index') }}"
                   class="{{ request()->routeIs('mentor.mentees.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>My Mentees</span>
                </a>

                <a href="{{ route('mentor.resume-reviews.index') }}"
                   class="{{ request()->routeIs('mentor.resume-reviews.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Resume Reviews</span>
                </a>

                <!-- Combined learning menu -->
                <div class="nav-dropdown {{ request()->routeIs('mentor.webinars.*', 'mentor.workshops.*', 'mentor.trainings.*') ? 'active' : '' }}" id="learningNavDropdown">

                    <button class="nav-dropdown-trigger {{ request()->routeIs('mentor.webinars.*', 'mentor.workshops.*', 'mentor.trainings.*') ? 'active' : '' }}"
                            type="button"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="learningNavMenu">

                        <i class="fa-solid fa-book-open"></i>
                        <span>Learning &amp; Development</span>
                        <i class="fa-solid fa-chevron-down nav-dropdown-arrow"></i>
                    </button>

                    <div class="nav-dropdown-menu" id="learningNavMenu">

                        <a href="{{ route('mentor.webinars.index') }}"
                           class="nav-dropdown-item {{ request()->routeIs('mentor.webinars.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-video"></i>
                            <span>
                                <strong>Webinars</strong>
                                <small>Live and recorded online sessions</small>
                            </span>
                        </a>

                        <a href="{{ route('mentor.workshops.index') }}"
                           class="nav-dropdown-item {{ request()->routeIs('mentor.workshops.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span>
                                <strong>Workshops</strong>
                                <small>Practical, hands-on learning</small>
                            </span>
                        </a>

                        <a href="{{ route('mentor.trainings.index') }}"
                           class="nav-dropdown-item {{ request()->routeIs('mentor.trainings.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-graduation-cap"></i>
                            <span>
                                <strong>Training Programs</strong>
                                <small>Structured skill development</small>
                            </span>
                        </a>

                    </div>
                </div>

                <a href="{{ route('mentor.mock-interviews.index') }}"
                   class="{{ request()->routeIs('mentor.mock-interviews.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-comments"></i>
                    <span>Mock Interviews</span>
                </a>

                <!-- Events -->
                <a href="{{ route('mentor.events.index') }}"
                   class="{{ request()->routeIs('mentor.events.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-days"></i>
                    <span>Events</span>
                </a>

            </nav>

        </div>
    </div>

</header>


<style>

/* =========================================================
   TECH LEADERS NETWORK - MENTOR HEADER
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


/* =========================================================
   ROW 1: LOGO + ACTIONS
========================================================= */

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


/* =========================================================
   ROUND ICON BUTTONS (Articles, Bell, Avatar)
========================================================= */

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

/* Articles active state */
.header-actions a.round-btn.active {
    background: var(--brand);
    color: #fff;
}

.header-actions a.round-btn.active:hover {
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
.nav-toggle:focus-visible {
    outline: 2px solid var(--brand);
    outline-offset: 3px;
}

.main-nav > a:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
}


/* Notification badge */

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


/* =========================================================
   PROFILE DROPDOWN
========================================================= */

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


/* =========================================================
   ROW 2: BLUE NAV
========================================================= */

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

.main-nav > a {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 9px 16px;
    border-radius: 9px;
    color: rgba(255, 255, 255, .88);
    font-size: .86rem;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    transition: background .2s ease, color .2s ease;
}

.main-nav > a i {
    font-size: 13px;
    color: rgba(255, 255, 255, .7);
}

.main-nav > a:hover {
    background: rgba(255, 255, 255, .15);
    color: #fff;
}

.main-nav > a:hover i {
    color: #fff;
}

.main-nav > a.active {
    background: #fff;
    color: var(--brand);
    font-weight: 600;
}

.main-nav > a.active i {
    color: var(--brand);
}


/* =========================================================
   LEARNING & DEVELOPMENT DROPDOWN
========================================================= */

.nav-dropdown {
    position: relative;
    display: flex;
    align-items: center;
}

.nav-dropdown-trigger {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 38px;
    padding: 9px 15px;
    border: 0;
    border-radius: 9px;
    background: transparent;
    color: rgba(255, 255, 255, .9);
    font-family: inherit;
    font-size: .86rem;
    font-weight: 500;
    white-space: nowrap;
    cursor: pointer;
    transition: background .2s ease, color .2s ease;
}

.nav-dropdown-trigger > i:first-child {
    color: rgba(255, 255, 255, .75);
    font-size: 13px;
}

.nav-dropdown-trigger:hover,
.nav-dropdown-trigger[aria-expanded="true"] {
    background: rgba(255, 255, 255, .15);
    color: #fff;
}

.nav-dropdown-trigger.active {
    background: #fff;
    color: var(--brand);
    font-weight: 600;
}

.nav-dropdown-trigger.active > i:first-child {
    color: var(--brand);
}

.nav-dropdown-arrow {
    margin-left: 1px;
    font-size: 9px !important;
    transition: transform .2s ease;
}

.nav-dropdown-trigger[aria-expanded="true"] .nav-dropdown-arrow {
    transform: rotate(180deg);
}

.nav-dropdown-menu {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    z-index: 1100;
    display: none;
    width: 320px;
    padding: 10px;
    border: 1px solid #e3eaf5;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 16px 38px rgba(15, 35, 75, .18);
}

.nav-dropdown.open .nav-dropdown-menu {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.nav-dropdown-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px;
    border: 0;
    border-radius: 11px;
    color: #334155 !important;
    text-decoration: none !important;
    transition: background .15s ease, color .15s ease;
}

.nav-dropdown-item > i {
    display: flex;
    flex: 0 0 40px;
    width: 40px;
    height: 40px;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #eff5ff;
    color: var(--brand);
    font-size: 15px;
}

.nav-dropdown-item span {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.nav-dropdown-item strong {
    color: #24344d;
    font-size: .88rem;
    font-weight: 700;
    line-height: 1.3;
}

.nav-dropdown-item small {
    color: #8491a5;
    font-size: .75rem;
    line-height: 1.45;
}

.nav-dropdown-item:hover,
.nav-dropdown-item.active {
    background: #f1f6ff;
}

.nav-dropdown-item.active strong {
    color: var(--brand);
}

.nav-dropdown-item:focus-visible,
.nav-dropdown-trigger:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 2px;
}


/* =========================================================
   MOBILE MENU BUTTON
========================================================= */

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


/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1100px) {

    .main-nav {
        gap: 2px;
    }

    .main-nav > a,
    .nav-dropdown-trigger {
        padding: 9px 11px;
        font-size: .82rem;
    }

}

@media (max-width: 900px) {

    .header-wrap {
        padding: 0 20px;
    }

    .main-nav > a,
    .nav-dropdown-trigger {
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
    .nav-dropdown-trigger {
        width: 100%;
        min-height: 46px;
        padding: 12px 14px;
        gap: 12px;
        font-size: .92rem;
        justify-content: flex-start;
    }

    .main-nav > a i,
    .nav-dropdown-trigger > i:first-child {
        width: 18px;
        text-align: center;
        font-size: 15px;
    }

    .nav-dropdown {
        display: block;
        width: 100%;
    }

    .nav-dropdown-trigger {
        display: flex;
    }

    .nav-dropdown-arrow {
        margin-left: auto;
    }

    .nav-dropdown-menu {
        position: static;
        width: 100%;
        margin: 4px 0 8px;
        padding: 8px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 12px;
        background: rgba(255, 255, 255, .10);
        box-shadow: none;
    }

    .nav-dropdown-item {
        padding: 12px;
    }

    .nav-dropdown-item strong {
        color: #fff;
    }

    .nav-dropdown-item small {
        color: rgba(255, 255, 255, .72);
    }

    .nav-dropdown-item:hover,
    .nav-dropdown-item.active {
        background: rgba(255, 255, 255, .16);
    }

    .nav-dropdown-item.active strong {
        color: #fff;
    }

    .nav-dropdown-item > i {
        background: rgba(255, 255, 255, .17);
        color: #fff;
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

    /* ---------------------------------------------
       PROFILE DROPDOWN
    --------------------------------------------- */

    var triggers = document.querySelectorAll('.menu-trigger');

    function closeAllMenus(except) {
        triggers.forEach(function (btn) {
            if (btn === except) return;

            var menu = document.getElementById(btn.getAttribute('aria-controls'));

            if (menu) menu.classList.remove('show');

            btn.setAttribute('aria-expanded', 'false');
        });
    }

    triggers.forEach(function (btn) {

        var menu = document.getElementById(btn.getAttribute('aria-controls'));

        if (!menu) return;

        btn.addEventListener('click', function (e) {

            e.stopPropagation();

            closeAllMenus(btn);

            var isOpen = menu.classList.toggle('show');

            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        });

    });

    // Click outside closes the dropdown
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.menu-wrap')) closeAllMenus();
    });

    // Escape closes the dropdown
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAllMenus();
    });


    /* ---------------------------------------------
       LEARNING & DEVELOPMENT DROPDOWN
    --------------------------------------------- */

    var learningDropdown = document.getElementById('learningNavDropdown');

    if (learningDropdown) {

        var learningTrigger = learningDropdown.querySelector('.nav-dropdown-trigger');

        if (learningTrigger) {

            learningTrigger.addEventListener('click', function (e) {

                e.stopPropagation();

                var isOpen = learningDropdown.classList.toggle('open');

                learningTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            });

            document.addEventListener('click', function (e) {

                if (!learningDropdown.contains(e.target)) {

                    learningDropdown.classList.remove('open');

                    learningTrigger.setAttribute('aria-expanded', 'false');

                }

            });

            document.addEventListener('keydown', function (e) {

                if (e.key === 'Escape') {

                    learningDropdown.classList.remove('open');

                    learningTrigger.setAttribute('aria-expanded', 'false');

                    learningTrigger.focus();

                }

            });

        }

    }


    /* ---------------------------------------------
       MOBILE NAVIGATION
    --------------------------------------------- */

    var navToggle = document.getElementById('navToggle');
    var headerBottom = document.getElementById('headerBottom');

    function closeMobileNav() {

        if (!headerBottom || !navToggle) return;

        headerBottom.classList.remove('open');

        navToggle.setAttribute('aria-expanded', 'false');

        var learningMenu = document.getElementById('learningNavDropdown');

        if (learningMenu) {

            learningMenu.classList.remove('open');

            var learningButton = learningMenu.querySelector('.nav-dropdown-trigger');

            if (learningButton) {
                learningButton.setAttribute('aria-expanded', 'false');
            }

        }

    }

    if (navToggle && headerBottom) {

        navToggle.addEventListener('click', function () {

            var isOpen = headerBottom.classList.toggle('open');

            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

        });

        document.querySelectorAll('.main-nav a').forEach(function (link) {

            link.addEventListener('click', function () {

                if (window.innerWidth <= 768) closeMobileNav();

            });

        });

        window.addEventListener('resize', function () {

            if (window.innerWidth > 768) closeMobileNav();

        });

        document.addEventListener('click', function (e) {

            if (window.innerWidth <= 768 && !e.target.closest('.site-header')) {
                closeMobileNav();
            }

        });

    }


    /* ---------------------------------------------
       LIVE NOTIFICATION COUNT (every 60s)
    --------------------------------------------- */

    setInterval(function () {

        fetch("{{ route('mentor.notifications.count') }}", {
            headers: {
                'Accept': 'application/json'
            }
        })

        .then(function (r) {
            return r.json();
        })

        .then(function (d) {

            var badge = document.getElementById('mentorBellCount');

            if (d.count > 0) {

                if (!badge) {

                    badge = document.createElement('span');

                    badge.className = 'pill-badge';

                    badge.id = 'mentorBellCount';

                    document.getElementById('mentorBell').appendChild(badge);

                }

                badge.textContent = d.count > 99 ? '99+' : d.count;

            } else if (badge) {

                badge.remove();

            }

        })

        .catch(function () {});

    }, 60000);

});

</script>