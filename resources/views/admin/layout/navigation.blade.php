{{-- resources/views/admin/layout/navigation.blade.php --}}

@php
    $membersActive =
        request()->routeIs('admin.members.index') ||
        request()->routeIs('admin.members.role') ||
        request()->routeIs('admin.members.show');

    $mentorshipActive =
        request()->routeIs('admin.mentorship.*') ||
        request()->routeIs('admin.resume-reviews.*') ||
        request()->routeIs('admin.webinars.*') ||
        request()->routeIs('admin.trainings.*') ||
        request()->routeIs('admin.mock-interviews.*');

    $freelanceActive =
        request()->routeIs('admin.services.*');

    $investmentActive =
        request()->routeIs('admin.investments.*');

    $settingsActive =
        request()->routeIs('admin.settings.*');

    // Unread contact messages
    $unreadContactMessages = 0;

    try {
        if (
            class_exists(\App\Models\ContactMessage::class) &&
            \Illuminate\Support\Facades\Schema::hasTable('contact_messages')
        ) {
            $unreadContactMessages = \App\Models\ContactMessage::where(
                'is_read',
                false
            )->count();
        }
    } catch (\Throwable $e) {
        $unreadContactMessages = 0;
    }

    // Current member role
    $currentMemberRole = request()->route('role');

    // Logged-in admin (footer card)
    $navAdmin = auth('admin')->user() ?? auth()->user();
    $navName  = $navAdmin->name ?? 'Admin';
    $navEmail = $navAdmin->email ?? '';
    $navInitials = collect(preg_split('/\s+/', trim($navName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'A';
@endphp

<aside class="adm-sidebar sidebar" id="adminSidebar" aria-label="Admin navigation">

    {{-- Brand Header --}}
    <div class="adm-brand">
        <div class="adm-brand-icon">
            <img src="{{ asset('assets/img/logo.webp') }}"
                 alt="Logo"
                 class="adm-brand-icon-img"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <i class="fa-solid fa-shapes" style="display: none;"></i>
        </div>

        <div class="adm-brand-text">
            <div class="adm-brand-head">
                <span class="adm-brand-title">Tech Leaders Network</span>
            </div>
            <div class="adm-brand-status">
                <small>Admin management portal</small>
            </div>
        </div>

        <button type="button"
                class="adm-close"
                id="sidebarClose"
                aria-label="Close menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- Scrollable Navigation (No Section Headings) --}}
    <nav class="adm-nav">

        {{-- Dashboard --}}
        <a href="{{ Route::has('admin.admin-dashboard') ? route('admin.admin-dashboard') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.admin-dashboard') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-gauge-high"></i>
            </span>
            <span class="adm-text">Dashboard</span>
        </a>

        {{-- Article Approvals --}}
        <a href="{{ Route::has('admin.articles.index') ? route('admin.articles.index') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-newspaper"></i>
            </span>
            <span class="adm-text">Article Approvals</span>

            @if(($pendingArticleApprovals ?? 0) > 0)
                <span class="adm-badge adm-badge-alert">{{ $pendingArticleApprovals }}</span>
            @endif
        </a>

        {{-- Registration Approvals --}}
        <a href="{{ Route::has('admin.registrations.index') ? route('admin.registrations.index') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-user-check"></i>
            </span>
            <span class="adm-text">Investor Reg Approvals</span>

            @if(($pendingApprovals ?? 0) > 0)
                <span class="adm-badge adm-badge-alert">{{ $pendingApprovals }}</span>
            @endif
        </a>

        {{-- Legal Help --}}
        <a href="{{ Route::has('admin.legal-help.index') ? route('admin.legal-help.index') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.legal-help.*') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-scale-balanced"></i>
            </span>
            <span class="adm-text">Legal Help</span>

            @if(($pendingLegalRequests ?? 0) > 0)
                <span class="adm-badge adm-badge-alert">{{ $pendingLegalRequests }}</span>
            @endif
        </a>

        {{-- Startup Approvals --}}
        <a href="{{ Route::has('admin.startups.index') ? route('admin.startups.index') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.startups.*') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-rocket"></i>
            </span>
            <span class="adm-text">Startup Approvals</span>

            @if(($pendingStartupApprovals ?? 0) > 0)
                <span class="adm-badge adm-badge-alert">{{ $pendingStartupApprovals }}</span>
            @endif
        </a>

        {{-- Contact Messages --}}
        <a href="{{ Route::has('admin.contact-messages.index') ? route('admin.contact-messages.index') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-envelope"></i>
            </span>
            <span class="adm-text">Contact Messages</span>

            @if($unreadContactMessages > 0)
                <span class="adm-badge adm-badge-alert">{{ $unreadContactMessages }}</span>
            @endif
        </a>

        {{-- Events --}}
        <a href="{{ Route::has('admin.events.index') ? route('admin.events.index') : '#' }}"
           class="adm-item {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-calendar-days"></i>
            </span>
            <span class="adm-text">Events</span>
        </a>

        {{-- Member Registrations Dropdown --}}
        <div class="adm-group {{ $membersActive ? 'open' : '' }}">

            <button type="button"
                    class="adm-item adm-toggle {{ $membersActive ? 'active' : '' }}"
                    aria-expanded="{{ $membersActive ? 'true' : 'false' }}"
                    data-target="membersSubmenu">

                <span class="adm-icon-box">
                    <i class="fa-solid fa-users"></i>
                </span>
                <span class="adm-text">Member Registrations</span>
                <i class="fa-solid fa-chevron-down adm-caret"></i>
            </button>

            <div class="adm-submenu"
                 id="membersSubmenu"
                 style="{{ $membersActive ? 'display:block;' : 'display:none;' }}">

                <a href="{{ Route::has('admin.members.index') ? route('admin.members.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.members.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span class="adm-text">All Members</span>
                </a>

                <a href="{{ Route::has('admin.members.role') ? route('admin.members.role', ['role' => 'employer']) : '#' }}"
                   class="adm-subitem {{ $currentMemberRole === 'employer' ? 'active' : '' }}">
                    <i class="fa-solid fa-building"></i>
                    <span class="adm-text">Employers</span>
                </a>

                <a href="{{ Route::has('admin.members.role') ? route('admin.members.role', ['role' => 'employee']) : '#' }}"
                   class="adm-subitem {{ $currentMemberRole === 'employee' ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase"></i>
                    <span class="adm-text">Employees</span>
                </a>

                <a href="{{ Route::has('admin.members.role') ? route('admin.members.role', ['role' => 'student']) : '#' }}"
                   class="adm-subitem {{ $currentMemberRole === 'student' ? 'active' : '' }}">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span class="adm-text">Students</span>
                </a>

                <a href="{{ Route::has('admin.members.role') ? route('admin.members.role', ['role' => 'freelancer']) : '#' }}"
                   class="adm-subitem {{ $currentMemberRole === 'freelancer' ? 'active' : '' }}">
                    <i class="fa-solid fa-laptop-code"></i>
                    <span class="adm-text">Freelancers</span>
                </a>

                <a href="{{ Route::has('admin.members.role') ? route('admin.members.role', ['role' => 'mentor']) : '#' }}"
                   class="adm-subitem {{ $currentMemberRole === 'mentor' ? 'active' : '' }}">
                    <i class="fa-solid fa-user-tie"></i>
                    <span class="adm-text">Mentors</span>
                </a>

                <a href="{{ Route::has('admin.members.role') ? route('admin.members.role', ['role' => 'investor']) : '#' }}"
                   class="adm-subitem {{ $currentMemberRole === 'investor' ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span class="adm-text">Investors</span>
                </a>

            </div>
        </div>

        {{-- Mentorship Dropdown --}}
        <div class="adm-group {{ $mentorshipActive ? 'open' : '' }}">

            <button type="button"
                    class="adm-item adm-toggle {{ $mentorshipActive ? 'active' : '' }}"
                    aria-expanded="{{ $mentorshipActive ? 'true' : 'false' }}"
                    data-target="mentorshipSubmenu">

                <span class="adm-icon-box">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </span>
                <span class="adm-text">Mentorship</span>

                @if(($pendingMentorTotal ?? 0) > 0)
                    <span class="adm-badge adm-badge-total" id="mentorshipTotalBadge"
                          style="{{ $mentorshipActive ? 'display:none;' : '' }}">
                        {{ $pendingMentorTotal }}
                    </span>
                @endif

                <i class="fa-solid fa-chevron-down adm-caret"></i>
            </button>

            <div class="adm-submenu"
                 id="mentorshipSubmenu"
                 style="{{ $mentorshipActive ? 'display:block;' : 'display:none;' }}">

                <a href="{{ Route::has('admin.mentorship.pending') ? route('admin.mentorship.pending') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.mentorship.pending', 'admin.mentorship.pending.show') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-clock"></i>
                    <span class="adm-text">Mentorship Verification</span>

                    @if(($pendingMentorshipVerificationCount ?? 0) > 0)
                        <span class="adm-badge adm-badge-alert">{{ $pendingMentorshipVerificationCount }}</span>
                    @endif
                </a>

                <a href="{{ Route::has('admin.mentorship.active') ? route('admin.mentorship.active') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.mentorship.active', 'admin.mentorship.active.show') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-check"></i>
                    <span class="adm-text">Active Mentorships</span>
                </a>

                <a href="{{ Route::has('admin.resume-reviews.index') ? route('admin.resume-reviews.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.resume-reviews.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-lines"></i>
                    <span class="adm-text">Resume Reviews</span>

                    @if(($pendingResumeReviews ?? 0) > 0)
                        <span class="adm-badge adm-badge-alert">{{ $pendingResumeReviews }}</span>
                    @endif
                </a>

                <a href="{{ Route::has('admin.webinars.index') ? route('admin.webinars.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.webinars.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-video"></i>
                    <span class="adm-text">Webinar Management</span>

                    @if(($pendingWebinars ?? 0) > 0)
                        <span class="adm-badge adm-badge-alert">{{ $pendingWebinars }}</span>
                    @endif
                </a>

                <a href="{{ Route::has('admin.trainings.index') ? route('admin.trainings.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.trainings.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <span class="adm-text">Training Management</span>

                    @if(($pendingTrainings ?? 0) > 0)
                        <span class="adm-badge adm-badge-alert">{{ $pendingTrainings }}</span>
                    @endif
                </a>

                <a href="{{ Route::has('admin.mock-interviews.index') ? route('admin.mock-interviews.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.mock-interviews.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-comments"></i>
                    <span class="adm-text">Mock Interviews</span>
                </a>

            </div>
        </div>

        {{-- Freelance Management Dropdown --}}
        <div class="adm-group {{ $freelanceActive ? 'open' : '' }}">

            <button type="button"
                    class="adm-item adm-toggle {{ $freelanceActive ? 'active' : '' }}"
                    aria-expanded="{{ $freelanceActive ? 'true' : 'false' }}"
                    data-target="freelanceSubmenu">

                <span class="adm-icon-box">
                    <i class="fa-solid fa-laptop-code"></i>
                </span>
                <span class="adm-text">Freelance Management</span>

                {{-- Total badge: visible only while the dropdown is collapsed --}}
                @if(($pendingFreelanceTotal ?? 0) > 0)
                    <span class="adm-badge adm-badge-total" id="freelanceTotalBadge"
                          style="{{ $freelanceActive ? 'display:none;' : '' }}">
                        {{ $pendingFreelanceTotal }}
                    </span>
                @endif

                <i class="fa-solid fa-chevron-down adm-caret"></i>
            </button>

            <div class="adm-submenu"
                 id="freelanceSubmenu"
                 style="{{ $freelanceActive ? 'display:block;' : 'display:none;' }}">

                <a href="{{ Route::has('admin.services.index') ? route('admin.services.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase"></i>
                    <span class="adm-text">Services Management</span>

                    @if(($pendingServices ?? 0) > 0)
                        <span class="adm-badge adm-badge-alert">{{ $pendingServices }}</span>
                    @endif
                </a>

            </div>
        </div>

        {{-- Investment Management Dropdown --}}
        <div class="adm-group {{ $investmentActive ? 'open' : '' }}">

            <button type="button"
                    class="adm-item adm-toggle {{ $investmentActive ? 'active' : '' }}"
                    aria-expanded="{{ $investmentActive ? 'true' : 'false' }}"
                    data-target="investmentSubmenu">

                <span class="adm-icon-box">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
                <span class="adm-text">Investment Management</span>

                @if(($pendingInvestments ?? 0) > 0)
                    <span class="adm-badge adm-badge-total"
                          style="{{ $investmentActive ? 'display:none;' : '' }}">
                        {{ $pendingInvestments }}
                    </span>
                @endif

                <i class="fa-solid fa-chevron-down adm-caret"></i>
            </button>

            <div class="adm-submenu"
                 id="investmentSubmenu"
                 style="{{ $investmentActive ? 'display:block;' : 'display:none;' }}">

                <a href="{{ Route::has('admin.investments.index') ? route('admin.investments.index') : '#' }}"
                   class="adm-subitem {{ request()->routeIs('admin.investments.index', 'admin.investments.show') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-check"></i>
                    <span class="adm-text">Project Reviews</span>

                    @if(($pendingInvestments ?? 0) > 0)
                        <span class="adm-badge adm-badge-alert">{{ $pendingInvestments }}</span>
                    @endif
                </a>

            </div>
        </div>

        {{-- Settings --}}
        <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"
           class="adm-item {{ $settingsActive ? 'active' : '' }}">
            <span class="adm-icon-box">
                <i class="fa-solid fa-gear"></i>
            </span>
            <span class="adm-text">Settings</span>
        </a>

    </nav>

    {{-- Footer: Admin Profile Card + Logout --}}
    <div class="adm-footer">
        <div class="adm-user">
            <a href="{{ Route::has('admin.settings.index') ? route('admin.settings.index') : '#' }}"
               class="adm-user-link"
               title="Account settings">
                <div class="adm-user-avatar-wrap">
                    <span class="adm-user-avatar">{{ $navInitials }}</span>
                    <span class="adm-avatar-status" title="Online"></span>
                </div>

                <div class="adm-user-info">
                    <strong title="{{ $navName }}">{{ $navName }}</strong>
                    <small title="{{ $navEmail ?: 'Administrator' }}">{{ $navEmail ?: 'Administrator' }}</small>
                </div>
            </a>

            <form action="{{ Route::has('admin.logout') ? route('admin.logout') : (Route::has('logout') ? route('logout') : '#') }}"
                  method="POST"
                  class="adm-user-logout">
                @csrf
                <button type="submit"
                        class="adm-logout-btn"
                        title="Sign Out"
                        aria-label="Sign Out">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>

</aside>

{{-- Mobile Overlay (Safe fallback) --}}
<div class="adm-overlay" id="admSidebarOverlay"></div>

<style>
    /* ============================================================
       STANDOUT PROFESSIONAL GRADIENT BLUE ADMIN SIDEBAR (Tech Leaders)
       Gradient Palette: Royal Blue (#1d4ed8) to Deep Dark Navy (#09132e)
    ============================================================ */
    aside.adm-sidebar {
        --adm-blue-start: #1e40af;       /* Vibrant Royal Blue */
        --adm-blue-mid:   #172e7a;       /* Deep Navy Blue */
        --adm-blue-end:   #09132e;       /* Dark Midnight Navy */
        --adm-bg-gradient: linear-gradient(180deg, #1d4ed8 0%, #1e3a8a 40%, #112255 75%, #09132e 100%);
        --adm-border: rgba(255, 255, 255, 0.14);
        --adm-text: #dbeafe;             /* Soft light ice blue */
        --adm-text-hover: #ffffff;
        --adm-text-bright: #ffffff;
        --adm-muted: #93c5fd;            /* Lighter ice blue */
        --adm-accent: #38bdf8;
        --adm-item-hover-bg: rgba(255, 255, 255, 0.12);
        --adm-item-active-bg: linear-gradient(90deg, rgba(255, 255, 255, 0.22) 0%, rgba(255, 255, 255, 0.08) 100%);
        --adm-alert-bg: #f59e0b;
        --adm-alert-color: #ffffff;

        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        bottom: 0 !important;
        width: 260px !important;
        height: 100vh !important;
        height: 100dvh !important;
        display: flex !important;
        flex-direction: column !important;
        margin: 0 !important;
        padding: 0 !important;
        background: var(--adm-bg-gradient) !important;   /* Gradient Dark Blue and Blue */
        color: var(--adm-text) !important;
        border-right: 1px solid var(--adm-border) !important;
        box-shadow: 4px 0 28px rgba(9, 19, 46, 0.4) !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        z-index: 1040 !important;
        overflow: hidden !important;
        box-sizing: border-box !important;
    }

    aside.adm-sidebar *,
    aside.adm-sidebar *::before,
    aside.adm-sidebar *::after {
        box-sizing: border-box;
    }

    /* ------------------------------------------------------------
       BRAND HEADER
    ------------------------------------------------------------ */
    .adm-sidebar .adm-brand {
        position: relative;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 12px;
        height: 70px;
        padding: 0 16px;
        background: rgba(9, 19, 46, 0.4);
        border-bottom: 1px solid var(--adm-border);
        backdrop-filter: blur(10px);
    }

    .adm-sidebar .adm-brand-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        color: #1e40af;
        font-size: 16px;
        background: #ffffff;
        border-radius: 11px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
        overflow: hidden;
        padding: 2px;
    }

    .adm-sidebar .adm-brand-icon-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.3);
        display: block;
    }

    .adm-sidebar .adm-brand-text {
        display: flex;
        flex-direction: column;
        gap: 2.5px;
        min-width: 0;
        line-height: 1.2;
    }

    .adm-sidebar .adm-brand-head {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .adm-sidebar .adm-brand-title {
        color: var(--adm-text-bright);
        font-size: 14.5px;
        font-weight: 700;
        letter-spacing: -0.3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .adm-sidebar .adm-brand-status {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .adm-sidebar .adm-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 8px #34d399;
        flex-shrink: 0;
    }

    .adm-sidebar .adm-brand-status small {
        color: var(--adm-muted);
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ------------------------------------------------------------
       SCROLLABLE NAVIGATION
    ------------------------------------------------------------ */
    .adm-sidebar .adm-nav {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding: 14px 12px;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, 0.25) transparent;
    }

    .adm-sidebar .adm-nav::-webkit-scrollbar {
        width: 4px;
    }

    .adm-sidebar .adm-nav::-webkit-scrollbar-track {
        background: transparent;
    }

    .adm-sidebar .adm-nav::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.22);
        border-radius: 4px;
    }

    .adm-sidebar .adm-nav::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.38);
    }

    /* ------------------------------------------------------------
       NAV ITEMS & BUTTONS
    ------------------------------------------------------------ */
    .adm-sidebar .adm-item {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        min-height: 40px;
        padding: 7px 10px;
        margin: 0 0 3px;
        color: var(--adm-text);
        background: transparent;
        border: 1px solid transparent;
        border-radius: 10px;
        box-shadow: none;
        text-decoration: none;
        text-align: left;
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.35;
        cursor: pointer;
        transition: all 0.18s cubic-bezier(0.4, 0, 0.2, 1);
        user-select: none;
    }

    /* Active Left Accent Bar */
    .adm-sidebar .adm-item::before {
        content: '';
        position: absolute;
        top: 50%;
        left: -12px;
        width: 3.5px;
        height: 0;
        background: #ffffff;
        border-radius: 0 4px 4px 0;
        transform: translateY(-50%);
        box-shadow: 0 0 10px rgba(255, 255, 255, 0.95);
        transition: height 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .adm-sidebar .adm-item.active::before {
        height: 22px;
    }

    /* Icon Box */
    .adm-sidebar .adm-icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        flex-shrink: 0;
        border-radius: 8px;
        color: var(--adm-text);
        font-size: 13.5px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        transition: all 0.18s ease;
    }

    .adm-sidebar .adm-text {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Hover States */
    .adm-sidebar .adm-item:hover {
        color: var(--adm-text-hover);
        background: var(--adm-item-hover-bg);
        border-color: rgba(255, 255, 255, 0.16);
    }

    .adm-sidebar .adm-item:hover .adm-icon-box {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.3);
    }

    /* Active State */
    .adm-sidebar .adm-item.active {
        color: var(--adm-text-bright);
        background: var(--adm-item-active-bg);
        border-color: rgba(255, 255, 255, 0.28);
        font-weight: 600;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
    }

    .adm-sidebar .adm-item.active .adm-icon-box {
        color: #1e40af;
        background: #ffffff;
        border-color: #ffffff;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .adm-sidebar .adm-item:focus-visible,
    .adm-sidebar .adm-subitem:focus-visible,
    .adm-sidebar .adm-logout-btn:focus-visible,
    .adm-sidebar .adm-user-link:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    /* ------------------------------------------------------------
       BADGES (Pending & Counters)
    ------------------------------------------------------------ */
    .adm-sidebar .adm-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        min-width: 20px;
        height: 19px;
        padding: 0 6px;
        border-radius: 20px;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1;
        letter-spacing: -0.2px;
    }

    /* Alert Badge: High-contrast warm amber/gold */
    .adm-sidebar .adm-badge-alert {
        background: var(--adm-alert-bg);
        color: var(--adm-alert-color);
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    /* Total / Counter Badge */
    .adm-sidebar .adm-badge-total {
        background: var(--adm-alert-bg);
        color: var(--adm-alert-color);
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    /* When parent item is active, active badge glows white with blue text */
    .adm-sidebar .adm-item.active .adm-badge,
    .adm-sidebar .adm-subitem.active .adm-badge {
        background: #ffffff;
        color: #1e3a8a;
        border-color: transparent;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    /* ------------------------------------------------------------
       DROPDOWNS & SUBMENUS
    ------------------------------------------------------------ */
    .adm-sidebar .adm-caret {
        width: auto;
        flex-shrink: 0;
        margin-left: auto;
        color: var(--adm-muted);
        font-size: 10.5px;
        transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1), color 0.18s ease;
    }

    .adm-sidebar .adm-toggle .adm-badge-total {
        margin-left: auto;
        margin-right: 6px;
    }

    .adm-group.open > .adm-toggle .adm-caret {
        transform: rotate(180deg);
        color: #ffffff;
    }

    .adm-sidebar .adm-submenu {
        position: relative;
        margin: 2px 0 6px 20px;
        padding: 3px 0 3px 12px;
        border-left: 1.5px solid rgba(255, 255, 255, 0.18);
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .adm-sidebar .adm-subitem {
        position: relative;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 6.5px 9px;
        color: var(--adm-text);
        font-size: 12.5px;
        font-weight: 500;
        line-height: 1.35;
        text-decoration: none;
        border-radius: 7px;
        border: 1px solid transparent;
        transition: all 0.18s ease;
    }

    /* Tree Connector Dot */
    .adm-sidebar .adm-subitem::before {
        content: '';
        position: absolute;
        top: 50%;
        left: -16px;
        width: 6px;
        height: 6px;
        background: #172554;
        border: 1.5px solid #93c5fd;
        border-radius: 50%;
        transform: translateY(-50%);
        transition: all 0.18s ease;
    }

    .adm-sidebar .adm-subitem > i {
        width: 15px;
        flex-shrink: 0;
        color: var(--adm-muted);
        font-size: 11.5px;
        text-align: center;
        transition: color 0.18s ease;
    }

    .adm-sidebar .adm-subitem:hover {
        color: var(--adm-text-hover);
        background: var(--adm-item-hover-bg);
        border-color: rgba(255, 255, 255, 0.12);
    }

    .adm-sidebar .adm-subitem:hover::before {
        border-color: #ffffff;
        background: #ffffff;
        box-shadow: 0 0 6px #ffffff;
    }

    .adm-sidebar .adm-subitem:hover > i {
        color: #ffffff;
    }

    .adm-sidebar .adm-subitem.active {
        color: var(--adm-text-bright);
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.3);
        font-weight: 600;
    }

    .adm-sidebar .adm-subitem.active::before {
        background: #ffffff;
        border-color: #ffffff;
        box-shadow: 0 0 8px #ffffff;
    }

    .adm-sidebar .adm-subitem.active > i {
        color: #ffffff;
    }

    /* ------------------------------------------------------------
       FOOTER: ADMIN PROFILE CARD + LOGOUT
    ------------------------------------------------------------ */
    .adm-sidebar .adm-footer {
        flex-shrink: 0;
        padding: 12px;
        background: rgba(9, 19, 46, 0.6);
        border-top: 1px solid var(--adm-border);
        backdrop-filter: blur(10px);
    }

    .adm-sidebar .adm-user {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 8px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        transition: all 0.18s ease;
    }

    .adm-sidebar .adm-user:hover {
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.24);
    }

    .adm-sidebar .adm-user-link {
        flex: 1;
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 9px;
        color: inherit;
        text-decoration: none;
        border-radius: 8px;
    }

    .adm-sidebar .adm-user-avatar-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .adm-sidebar .adm-user-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        color: #1e40af;
        font-size: 13px;
        font-weight: 800;
        background: #ffffff;
        border-radius: 50%;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.22);
    }

    .adm-sidebar .adm-avatar-status {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #34d399;
        border: 2px solid #09132e;
        box-shadow: 0 0 6px #34d399;
    }

    .adm-sidebar .adm-user-info {
        display: flex;
        flex-direction: column;
        gap: 1.5px;
        min-width: 0;
        line-height: 1.25;
    }

    .adm-sidebar .adm-user-info strong {
        overflow: hidden;
        color: var(--adm-text-bright);
        font-size: 12.5px;
        font-weight: 600;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .adm-sidebar .adm-user-info small {
        overflow: hidden;
        color: var(--adm-muted);
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .adm-sidebar .adm-user-logout {
        margin: 0;
        flex-shrink: 0;
    }

    .adm-sidebar .adm-logout-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        color: #ffffff;
        font-size: 13.5px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .adm-sidebar .adm-logout-btn:hover {
        color: #ffffff;
        background: #ef4444;
        border-color: #ef4444;
        box-shadow: 0 0 12px rgba(239, 68, 68, 0.45);
    }

    /* ------------------------------------------------------------
       MOBILE DRAWER & RESPONSIVE BEHAVIOR
    ------------------------------------------------------------ */
    .adm-close {
        display: none;
    }

    .adm-overlay {
        display: none;
    }

    @media (min-width: 769px) {
        aside.adm-sidebar {
            transform: translateX(0) !important;
            visibility: visible !important;
        }
    }

    @media (max-width: 768px) {
        aside.adm-sidebar {
            width: 275px !important;
            max-width: 86vw !important;
            transform: translateX(-100%) !important;
            visibility: hidden !important;
            box-shadow: none !important;
            transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.28s ease !important;
        }

        aside.adm-sidebar.sidebar-open {
            transform: translateX(0) !important;
            visibility: visible !important;
            box-shadow: 10px 0 40px rgba(0, 0, 0, 0.6) !important;
        }

        .adm-close {
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 50%;
            right: 14px;
            width: 32px;
            height: 32px;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 8px;
            transform: translateY(-50%);
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .adm-close:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.25);
        }

        .adm-overlay {
            display: block;
            position: fixed;
            inset: 0;
            z-index: 1039;
            background: rgba(9, 19, 46, 0.65);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.28s ease, visibility 0.28s ease;
        }

        .adm-overlay.is-visible,
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        body.sidebar-mobile-open {
            overflow: hidden;
        }
    }
</style>

<script>
(function () {
    function initSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const closeButton = document.getElementById('sidebarClose');
        const overlay = document.getElementById('admSidebarOverlay') || document.getElementById('sidebarOverlay');

        if (!sidebar || sidebar.dataset.initialized === 'true') {
            return;
        }

        sidebar.dataset.initialized = 'true';

        function closeSidebar() {
            sidebar.classList.remove('sidebar-open');
            if (overlay) {
                overlay.classList.remove('is-visible');
                overlay.classList.remove('active');
            }
            const fallbackOverlay = document.getElementById('sidebarOverlay');
            if (fallbackOverlay && fallbackOverlay !== overlay) {
                fallbackOverlay.classList.remove('active');
                fallbackOverlay.classList.remove('is-visible');
            }
            document.body.classList.remove('sidebar-mobile-open');
            document.body.style.overflow = '';
        }

        function openSidebar() {
            sidebar.classList.add('sidebar-open');
            if (overlay) {
                overlay.classList.add('is-visible');
                overlay.classList.add('active');
            }
            const fallbackOverlay = document.getElementById('sidebarOverlay');
            if (fallbackOverlay && fallbackOverlay !== overlay) {
                fallbackOverlay.classList.add('active');
                fallbackOverlay.classList.add('is-visible');
            }
            document.body.classList.add('sidebar-mobile-open');
            document.body.style.overflow = 'hidden';
        }

        // Dropdown menus accordion toggle
        sidebar.querySelectorAll('.adm-toggle').forEach(function (button) {
            button.addEventListener('click', function (e) {
                e.preventDefault();
                const group = button.closest('.adm-group');
                const targetId = button.getAttribute('data-target');
                const submenu = document.getElementById(targetId);

                if (!group || !submenu) {
                    return;
                }

                const isOpen = group.classList.contains('open');

                if (isOpen) {
                    group.classList.remove('open');
                    submenu.style.display = 'none';
                    button.setAttribute('aria-expanded', 'false');

                    const totalBadge = button.querySelector('.adm-badge-total');
                    if (totalBadge) {
                        totalBadge.style.display = '';
                    }
                } else {
                    group.classList.add('open');
                    submenu.style.display = 'block';
                    button.setAttribute('aria-expanded', 'true');

                    const totalBadge = button.querySelector('.adm-badge-total');
                    if (totalBadge) {
                        totalBadge.style.display = 'none';
                    }
                }
            });
        });

        // Close sidebar handlers
        closeButton?.addEventListener('click', closeSidebar);
        overlay?.addEventListener('click', closeSidebar);
        const fallbackOverlay = document.getElementById('sidebarOverlay');
        if (fallbackOverlay && fallbackOverlay !== overlay) {
            fallbackOverlay.addEventListener('click', closeSidebar);
        }

        // Toggle triggers (mobile menu buttons from topbar)
        document.querySelectorAll(
            '#sidebarToggle, #menuToggle, #mobileMenuToggle'
        ).forEach(function (button) {
            button.addEventListener('click', function (event) {
                if (window.innerWidth <= 768) {
                    event.preventDefault();
                    if (sidebar.classList.contains('sidebar-open')) {
                        closeSidebar();
                    } else {
                        openSidebar();
                    }
                }
            });
        });

        // Close after navigating on mobile
        sidebar.querySelectorAll('a.adm-item, a.adm-subitem, a.adm-user-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        // Reset mobile state on desktop resize
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // Escape key closes mobile sidebar
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && sidebar.classList.contains('sidebar-open')) {
                closeSidebar();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebar);
    } else {
        initSidebar();
    }
})();
</script>