{{-- Investor Portal Header — Tech Leaders Network --}}

<header class="site-header inv-site-header">

    {{-- TOP HEADER --}}
    <div class="ih-top">
        <div class="ih-wrap">

            <a href="{{ route('dashboard') }}"
               class="ih-logo"
               aria-label="Tech Leaders Network Home">
                <img src="{{ asset('assets/img/logo1.webp') }}"
                     alt="Tech Leaders Network Logo">
            </a>

            <div class="ih-actions">
                {{-- VIEW ARTICLES (pill with label) --}}
                    <a href="{{ route('investor.articles.index') }}"
                       class="ih-action-pill"
                       aria-label="View Articles">
                        <i class="fa-solid fa-file-lines"></i>
                        <!--<span>View Articles</span>-->
                    </a>
                {{-- NOTIFICATIONS (live count) --}}
                @php
                    $ihUnread = $unreadNotificationCount
                        ?? (auth()->check()
                            ? \App\Models\EmployeeNotification::where('user_id', auth()->id())->whereNull('read_at')->count()
                            : 0);
                @endphp
                <a href="{{ route('investor.notifications.index') }}"
                   class="ih-notification {{ request()->routeIs('investor.notifications.*') ? 'active' : '' }}"
                   id="ihBell"
                   title="Notifications"
                   aria-label="Notifications">
                    <i class="fa-solid fa-bell"></i>
                    @if($ihUnread > 0)
                        <span class="ih-notification-count" id="ihBellCount">{{ $ihUnread > 99 ? '99+' : $ihUnread }}</span>
                    @endif
                </a>

                {{-- PROFILE DROPDOWN --}}
                <div class="ih-profile-dropdown">

                    <button type="button"
                            class="ih-profile-toggle"
                            id="ihProfileToggle"
                            aria-label="Profile menu"
                            aria-expanded="false">

                        <span class="ih-profile-circle">
                            <i class="fa-solid fa-user"></i>
                        </span>

                        <i class="fa-solid fa-chevron-up ih-profile-chevron"></i>
                    </button>

                    <div class="ih-profile-menu" id="ihProfileMenu">

                        <a href="{{ route('profile') }}"
                           class="ih-profile-menu-item">
                            <i class="fa-solid fa-user"></i>
                            <span>My Profile</span>
                        </a>

                        <a href="{{ Route::has('password.change') ? route('password.change') : url('/change-password') }}"
                           class="ih-profile-menu-item">
                            <i class="fa-solid fa-key"></i>
                            <span>Change Password</span>
                        </a>

                        <div class="ih-profile-divider"></div>

                        <form method="POST"
                              action="{{ route('membership-logout') }}"
                              class="ih-profile-logout-form">
                            @csrf

                            <button type="submit"
                                    class="ih-profile-menu-item ih-logout-item">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span>Logout</span>
                            </button>
                        </form>

                    </div>
                </div>

                {{-- MOBILE MENU --}}
                <button class="ih-toggle"
                        id="ihToggle"
                        type="button"
                        aria-label="Toggle navigation"
                        aria-expanded="false">
                    <i class="fa-solid fa-bars"></i>
                </button>

            </div>
        </div>
    </div>

    {{-- NAVIGATION BAR --}}
    <div class="ih-bottom" id="ihBottom">
        <div class="ih-wrap">

            <nav class="ih-nav" aria-label="Investor navigation">

                {{-- HOME --}}
                <a href="{{ route('dashboard') }}"
                   class="ih-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Home</span>
                </a>

                {{-- EXPLORE OPPORTUNITIES --}}
                <a href="{{ route('investor.explore.index') }}"
                   class="ih-link {{ request()->routeIs('investor.explore.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-compass"></i>
                    <span>Explore Opportunities</span>
                </a>

                {{-- MY INVESTMENT HUB --}}
                <div class="ih-dropdown {{ request()->routeIs(
                    'investor.saved',
                    'investor.interests',
                    'investor.connections',
                    'investor.requests',
                    'investor.pitches.*'
                ) ? 'dropdown-active' : '' }}">

                    <button type="button"
                            class="ih-dropdown-toggle"
                            aria-expanded="false"
                            aria-haspopup="true">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>My Investment Hub</span>
                        <i class="fa-solid fa-chevron-down ih-chevron"></i>
                    </button>

                    <div class="ih-dropdown-menu">

                        <div class="ih-dropdown-heading">
                            <span>INVESTOR WORKSPACE</span>
                            <small>Manage your investment activity</small>
                        </div>

                        {{-- SAVED OPPORTUNITIES --}}
                        <a href="{{ route('investor.saved') }}"
                           class="{{ request()->routeIs('investor.saved') ? 'active' : '' }}">
                            <span class="ih-menu-icon">
                                <i class="fa-solid fa-bookmark"></i>
                            </span>
                            <span class="ih-menu-text">
                                <strong>Saved Opportunities</strong>
                                <small>View saved projects and startups</small>
                            </span>
                        </a>

                        {{-- MY INTERESTS --}}
                        <a href="{{ route('investor.interests') }}"
                           class="{{ request()->routeIs('investor.interests') ? 'active' : '' }}">
                            <span class="ih-menu-icon">
                                <i class="fa-solid fa-heart"></i>
                            </span>
                            <span class="ih-menu-text">
                                <strong>My Interests</strong>
                                <small>View opportunities you are interested in</small>
                            </span>
                        </a>

                        {{-- CONNECTIONS --}}
                        <a href="{{ route('investor.connections') }}"
                           class="{{ request()->routeIs('investor.connections') ? 'active' : '' }}">
                            <span class="ih-menu-icon">
                                <i class="fa-solid fa-handshake"></i>
                            </span>
                            <span class="ih-menu-text">
                                <strong>Connections</strong>
                                <small>Connect with founders and project owners</small>
                            </span>
                        </a>

                        {{-- DOCUMENT REQUESTS --}}
                        <a href="{{ route('investor.requests') }}"
                           class="{{ request()->routeIs('investor.requests') ? 'active' : '' }}">
                            <span class="ih-menu-icon">
                                <i class="fa-solid fa-file-circle-question"></i>
                            </span>
                            <span class="ih-menu-text">
                                <strong>Document Requests</strong>
                                <small>Manage pitch deck and document access</small>
                            </span>
                        </a>

                        {{-- REQUESTS FROM PROJECT OWNERS --}}
                        <a href="{{ route('investor.pitches.index') }}"
                           class="{{ request()->routeIs('investor.pitches.*') ? 'active' : '' }}">
                            <span class="ih-menu-icon">
                                <i class="fa-solid fa-inbox"></i>
                            </span>
                            <span class="ih-menu-text">
                                <strong>Owner Requests</strong>
                                <small>Projects that owners sent to you</small>
                            </span>
                        </a>

                    </div>
                </div>

                {{-- MEETINGS --}}
                <a href="{{ route('investor.meetings') }}"
                   class="ih-link {{ request()->routeIs('investor.meetings') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Meetings</span>
                </a>
<a href="{{ route('investor.events.index') }}"
   class="ih-link {{ request()->routeIs('investor.events.*') ? 'active' : '' }}">
    <i class="fa-solid fa-calendar-days"></i>
    <span>Events</span>
</a>
                {{-- PREFERENCES --}}
                <a href="{{ route('investor.profile') }}"
                   class="ih-link {{ request()->routeIs('investor.profile') ? 'active' : '' }}">
                    <i class="fa-solid fa-sliders"></i>
                    <span>Preferences</span>
                </a>

            </nav>
        </div>
    </div>

</header>

<style>
/* =========================================
   INVESTOR HEADER
========================================= */

.inv-site-header {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fff;
    border-bottom: 1px solid rgba(17, 24, 39, .08);
    box-shadow: 0 2px 16px rgba(17, 24, 39, .06);
    font-family: "Inter", "Segoe UI", system-ui, sans-serif;
}

.inv-site-header * {
    box-sizing: border-box;
}

.ih-wrap {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    padding: 0 32px;
    display: flex;
    align-items: center;
}

/* TOP HEADER */

.ih-top {
    height: 76px;
    background: #fff;
}

.ih-top .ih-wrap {
    height: 100%;
    justify-content: space-between;
}

.ih-logo {
    display: inline-flex;
    align-items: center;
    flex-shrink: 0;
}

.ih-logo img {
    display: block;
    height: 70px;
    max-width: 300px;
    object-fit: contain;
}

/* HEADER ACTIONS */

.ih-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* NOTIFICATION BUTTON */

.ih-notification {
    position: relative;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eaf0ff;
    color: #3364d7;
    font-size: 15px;
    text-decoration: none;
    transition: background .2s ease;
}

.ih-notification:hover {
    background: #dce7ff;
    color: #2450b5;
}

/* NOTIFICATION BADGE */

.ih-notification-count {
    position: absolute;
    top: -3px;
    right: -3px;
    min-width: 18px;
    height: 18px;
    padding: 0 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    border-radius: 20px;
    background: #f04444;
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    line-height: 1;
}

/* PROFILE BUTTON */

.ih-profile-dropdown {
    position: relative;
}

.ih-profile-toggle {
    min-width: 68px;
    height: 40px;
    padding: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    border: 0;
    outline: 0;
    background: #fff;
    cursor: pointer;
    transition: background .2s ease;
}

.ih-profile-toggle:hover {
    background: #f8faff;
}

.ih-profile-toggle[aria-expanded="true"] {
    outline: 2px solid #3364d7;
    outline-offset: -2px;
}

/* PROFILE ICON CIRCLE */

.ih-profile-circle {
    width: 32px;
    height: 32px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #e1eaff;
    color: #3364d7;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

.ih-profile-chevron {
    font-size: 10px;
    color: #3364d7;
    transition: transform .2s ease;
}

.ih-profile-toggle[aria-expanded="true"] .ih-profile-chevron {
    transform: rotate(180deg);
}

/* PROFILE DROPDOWN */

.ih-profile-menu {
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    width: 270px;
    padding: 9px 15px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 16px;
    box-shadow: 0 12px 35px rgba(15, 23, 42, .13);
    display: none;
    z-index: 1200;
}

.ih-profile-dropdown.open .ih-profile-menu {
    display: block;
    animation: ihProfileIn .16s ease-out;
}

@keyframes ihProfileIn {
    from {
        opacity: 0;
        transform: translateY(-5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.ih-profile-menu-item {
    width: 100%;
    min-height: 48px;
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 10px;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: #171f30;
    font-family: inherit;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    text-align: left;
    cursor: pointer;
    transition: background .2s ease;
}

.ih-profile-menu-item > i {
    width: 20px;
    text-align: center;
    color: #4b5563;
    font-size: 17px;
}

.ih-profile-menu-item:hover {
    background: #f5f7fb;
}

.ih-profile-divider {
    height: 1px;
    margin: 3px 0;
    background: #e5e7eb;
}

.ih-profile-logout-form {
    margin: 0;
}

.ih-logout-item,
.ih-logout-item > i {
    color: #f02020;
}

.ih-logout-item:hover {
    background: #fff1f1;
}

/* MOBILE TOGGLE */

.ih-toggle {
    display: none;
    width: 34px;
    height: 34px;
    border: 0;
    border-radius: 50%;
    background: #e9f0ff;
    color: #3364d7;
    cursor: pointer;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

/* NAVIGATION */

.ih-bottom {
    background: linear-gradient(90deg, #2f57c9, #3364d7);
}

.ih-bottom > .ih-wrap {
    min-height: 54px;
    justify-content: center;
}

.ih-nav {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 6px 0;
}

.ih-link,
.ih-dropdown-toggle {
    min-height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 15px;
    border: 0;
    border-radius: 8px;
    background: transparent;
    color: rgba(255, 255, 255, .94);
    font-family: inherit;
    font-size: .85rem;
    font-weight: 500;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: background .2s ease, color .2s ease;
}

.ih-link > i,
.ih-dropdown-toggle > i:first-child {
    font-size: 14px;
    opacity: .9;
}

.ih-link:hover,
.ih-dropdown-toggle:hover {
    background: rgba(255, 255, 255, .15);
    color: #fff;
}

.ih-link.active {
    background: #fff;
    color: #3364d7;
    font-weight: 600;
}

/* INVESTMENT HUB DROPDOWN */

.ih-dropdown {
    position: relative;
}

.ih-chevron {
    margin-left: 2px;
    font-size: 10px !important;
    transition: transform .2s ease;
}

.ih-dropdown.open .ih-chevron {
    transform: rotate(180deg);
}

.ih-dropdown.dropdown-active > .ih-dropdown-toggle {
    background: #fff;
    color: #3364d7;
    font-weight: 600;
}

.ih-dropdown-menu {
    position: absolute;
    top: calc(100% + 9px);
    left: 0;
    width: 320px;
    max-height: min(75vh, 560px);
    overflow-y: auto;
    padding: 8px;
    background: #fff;
    border: 1px solid #e7ebf3;
    border-radius: 13px;
    box-shadow: 0 14px 40px rgba(15, 23, 42, .17);
    display: none;
    z-index: 1100;
}

.ih-dropdown.open .ih-dropdown-menu {
    display: block;
}

.ih-dropdown-heading {
    padding: 12px 12px 14px;
    margin-bottom: 5px;
    border-bottom: 1px solid #edf0f5;
}

.ih-dropdown-heading > span {
    display: block;
    color: #64748b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

.ih-dropdown-heading small {
    display: block;
    margin-top: 5px;
    color: #94a3b8;
    font-size: 11px;
}

.ih-dropdown-menu > a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 11px 10px;
    border-radius: 9px;
    color: #334155;
    text-decoration: none;
    transition: background .18s ease;
}

.ih-dropdown-menu > a:hover {
    background: #f1f5ff;
}

.ih-dropdown-menu > a.active {
    background: #edf3ff;
    color: #2858c5;
}

.ih-menu-icon {
    width: 36px;
    height: 36px;
    min-width: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #edf3ff;
    color: #3364d7;
    font-size: 14px;
}

.ih-menu-text {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}

.ih-menu-text strong {
    color: #1e293b;
    font-size: 12px;
    font-weight: 650;
    line-height: 1.4;
}

.ih-dropdown-menu > a.active .ih-menu-text strong {
    color: #2858c5;
}

.ih-menu-text small {
    color: #8490a3;
    font-size: 10.5px;
    line-height: 1.4;
}

/* TABLET AND MOBILE */

@media (max-width: 900px) {
    .ih-wrap {
        padding: 0 16px;
    }

    .ih-top {
        height: 64px;
    }

    .ih-logo img {
        height: 48px;
        max-width: 200px;
    }

    .ih-actions {
        gap: 6px;
    }

    .ih-notification {
        width: 34px;
        height: 34px;
        font-size: 14px;
    }

    .ih-notification-count {
        min-width: 17px;
        height: 17px;
        font-size: 9px;
    }

    .ih-profile-toggle {
        min-width: 36px;
        height: 36px;
        gap: 3px;
    }

    .ih-profile-circle {
        width: 30px;
        height: 30px;
        font-size: 14px;
    }

    .ih-profile-chevron {
        display: none;
    }

    .ih-profile-menu {
        width: 250px;
    }

    .ih-toggle {
        display: inline-flex;
    }

    .ih-bottom {
        display: none;
    }

    .ih-bottom.open {
        display: block;
    }

    .ih-bottom > .ih-wrap {
        display: block;
        padding: 8px 16px 14px;
    }

    .ih-nav {
        flex-direction: column;
        align-items: stretch;
        gap: 5px;
        padding: 0;
    }

    .ih-link,
    .ih-dropdown-toggle {
        width: 100%;
        justify-content: flex-start;
        padding: 12px 14px;
    }

    .ih-dropdown-toggle .ih-chevron {
        margin-left: auto;
    }

    .ih-dropdown-menu {
        position: static;
        width: 100%;
        max-height: none;
        margin: 5px 0 8px;
        box-shadow: none;
        border: 1px solid #e7ebf3;
        border-radius: 10px;
    }
}

/* SMALL MOBILE */

@media (max-width: 480px) {
    .ih-wrap {
        padding-left: 12px;
        padding-right: 12px;
    }

    .ih-logo img {
        max-width: 135px;
        height: 40px;
    }

    .ih-actions {
        gap: 5px;
    }

    .ih-profile-menu {
        right: -5px;
        width: 235px;
    }
}
/* VIEW ARTICLES PILL */

.ih-action-pill {
    height: 38px;
    padding: 0 16px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border-radius: 999px;
    background: #eaf0ff;
    color: #3364d7;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: background .2s ease, color .2s ease;
}

.ih-action-pill:hover {
    background: #dce7ff;
    color: #2450b5;
}

.ih-action-pill > i {
    font-size: 14px;
}
@media (max-width: 900px) {
    .ih-action-pill {
        width: 34px;
        height: 34px;
        padding: 0;
        justify-content: center;
    }

    .ih-action-pill span {
        display: none;
    }
}

.ih-notification.active {
    background: #3364d7;
    color: #fff;
}
</style>

<script>
(function () {
    const toggle = document.getElementById('ihToggle');
    const bottom = document.getElementById('ihBottom');

    const profileDropdown = document.querySelector('.ih-profile-dropdown');
    const profileToggle = document.getElementById('ihProfileToggle');

    const investmentDropdown = document.querySelector('.ih-dropdown');
    const investmentToggle = document.querySelector('.ih-dropdown-toggle');

    // MOBILE NAVIGATION
    if (toggle && bottom) {
        toggle.addEventListener('click', function () {
            const isOpen = bottom.classList.toggle('open');

            toggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            const icon = toggle.querySelector('i');

            if (icon) {
                icon.classList.toggle('fa-bars', !isOpen);
                icon.classList.toggle('fa-xmark', isOpen);
            }
        });
    }

    // PROFILE DROPDOWN
    if (profileDropdown && profileToggle) {
        profileToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = profileDropdown.classList.toggle('open');

            profileToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            if (investmentDropdown && investmentToggle) {
                investmentDropdown.classList.remove('open');
                investmentToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // INVESTMENT HUB DROPDOWN
    if (investmentDropdown && investmentToggle) {
        investmentToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = investmentDropdown.classList.toggle('open');

            investmentToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            if (profileDropdown && profileToggle) {
                profileDropdown.classList.remove('open');
                profileToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // CLOSE DROPDOWNS WHEN CLICKING OUTSIDE
    document.addEventListener('click', function (event) {
        if (profileDropdown && !profileDropdown.contains(event.target)) {
            profileDropdown.classList.remove('open');

            if (profileToggle) {
                profileToggle.setAttribute('aria-expanded', 'false');
            }
        }

        if (investmentDropdown && !investmentDropdown.contains(event.target)) {
            investmentDropdown.classList.remove('open');

            if (investmentToggle) {
                investmentToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });

    // LIVE NOTIFICATION COUNT (refresh every 60s)
    const bell = document.getElementById('ihBell');
    if (bell) {
        setInterval(function () {
            fetch("{{ route('investor.notifications.count') }}", {headers: {'Accept': 'application/json'}})
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    let badge = document.getElementById('ihBellCount');
                    if (d.count > 0) {
                        if (!badge) {
                            badge = document.createElement('span');
                            badge.className = 'ih-notification-count';
                            badge.id = 'ihBellCount';
                            bell.appendChild(badge);
                        }
                        badge.textContent = d.count > 99 ? '99+' : d.count;
                    } else if (badge) {
                        badge.remove();
                    }
                }).catch(function () {});
        }, 60000);
    }

    // CLOSE DROPDOWNS WITH ESCAPE
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (profileDropdown) {
                profileDropdown.classList.remove('open');
            }

            if (investmentDropdown) {
                investmentDropdown.classList.remove('open');
            }

            if (profileToggle) {
                profileToggle.setAttribute('aria-expanded', 'false');
            }

            if (investmentToggle) {
                investmentToggle.setAttribute('aria-expanded', 'false');
            }
        }
    });
})();
</script>