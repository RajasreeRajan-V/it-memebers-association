<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tech Leaders Network — One Platform, Endless Opportunities</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com" defer></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Preload above-the-fold hero background --}}
    <link rel="preload" as="image" href="{{ asset('assets/img/121.webp') }}" fetchpriority="high">

    {{-- Main CSS --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Page-specific styles --}}
    @stack('styles')

    {{-- Global Responsive & Mobile Ergonomics --}}
    <link rel="stylesheet" href="{{ asset('css/tln-responsive.css') }}">
</head>

<body class="tln-public-page">

    {{-- Navbar --}}
    @include('partials.navbar')


<!-- =========================================================
     NETWORK HERO — COMPACT BACKGROUND DESIGN
========================================================= -->
<style>
    .network-hero {
        position: relative;
        isolation: isolate;
        display: flex;
        align-items: center;
        min-height: 500px;
        padding: 78px 0;
        overflow: hidden;
        background-color: #102b50;
        background-image: url("{{ asset('assets/img/121.webp') }}");
        background-size: cover;
        background-position: center 48%;
        background-repeat: no-repeat;
    }

    /* Navy tint like the reference design, while keeping the photo visible */
    .network-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: linear-gradient(90deg,
            rgba(7, 29, 62, .90) 0%,
            rgba(9, 35, 72, .78) 35%,
            rgba(10, 38, 75, .42) 62%,
            rgba(10, 38, 75, .18) 100%);
    }

    .network-hero-container {
        position: relative;
        z-index: 1;
        width: 100%;
        padding-left: 28px;
    }

    .network-hero-content {
        max-width: 550px;
        margin: 0;
    }

    .network-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 14px;
        padding: 7px 13px;
        color: #e6f2ff;
        background: rgba(255, 255, 255, .07);
        border: 1px solid rgba(190, 220, 255, .22);
        border-radius: 999px;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 500;
        letter-spacing: .1px;
    }

    .network-hero-eyebrow span:first-child {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 25px;
        height: 25px;
        border-radius: 50%;
        color: #8bdcff;
        background: rgba(47, 132, 255, .2);
    }

    .network-hero-eyebrow .network-hero-eyebrow-divider {
        width: 1px;
        height: 15px;
        background: rgba(255, 255, 255, .4);
    }

    .network-hero-title {
        margin: 0 0 5px;
        color: #ffffff;
        font-family: 'Poppins', sans-serif;
       font-size: clamp(32px, 3.6vw, 46px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.8px;
    }

    .network-hero-tagline {
        margin: 0 0 13px;
        color: #21c9f3;
        font-family: 'Poppins', sans-serif;
        font-size: clamp(16px, 1vw, 22px);
        font-weight: 500;
        line-height: 1.35;
        letter-spacing: 1.4px;
    }

    .network-hero-description {
        max-width: 470px;
        margin: 0 0 22px;
        color: #e4edf9;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.65;
    }

    .network-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .network-hero-primary-btn,
    .network-hero-secondary-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 40px;
        padding: 10px 22px;
        border-radius: 0;   /* square corners */
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: background .2s ease, border-color .2s ease, transform .2s ease;
    }

    .network-hero-primary-btn {
        color: #ffffff;
        background: #2678f9;
        border: 1px solid #2678f9;
    }

    .network-hero-primary-btn:hover {
        color: #ffffff;
        background: #1265e8;
        border-color: #1265e8;
        transform: translateY(-1px);
    }

    .network-hero-secondary-btn {
        color: #ffffff;
        background: rgba(7, 28, 58, .25);
        border: 1px solid #2685ff;
    }

    .network-hero-secondary-btn:hover {
        color: #ffffff;
        background: rgba(38, 120, 249, .2);
        border-color: #69b4ff;
        transform: translateY(-1px);
    }

    @media (min-width: 1400px) {
        .network-hero { min-height: 520px; }
    }

    @media (max-width: 767px) {
        .network-hero {
            min-height: 490px;
            padding: 52px 0;
            background-position: 62% center;
        }

        .network-hero::before {
            background: linear-gradient(90deg,
                rgba(7, 29, 62, .90) 0%,
                rgba(9, 35, 72, .78) 60%,
                rgba(10, 38, 75, .48) 100%);
        }

        .network-hero-container { padding-left: 18px; padding-right: 18px; }
        .network-hero-content { max-width: 100%; }
        .network-hero-title { font-size: clamp(29px, 8vw, 38px); }
        .network-hero-tagline { font-size: clamp(15px, 4vw, 20px); letter-spacing: .8px; }
        .network-hero-description { font-size: 12px; max-width: 420px; }
    }

    @media (max-width: 420px) {
        .network-hero-actions { gap: 9px; }
        .network-hero-primary-btn,
        .network-hero-secondary-btn { padding: 10px 17px; }
    }
</style>

<section class="network-hero" id="home">
    <div class="container network-hero-container ">
        <div class="network-hero-content md:pl-9 md:ml-9">
            <div class="network-hero-eyebrow">
                <span><i class="fa-solid fa-rocket" aria-hidden="true"></i></span>
                <span>Platform</span>
                <span class="network-hero-eyebrow-divider"></span>
                <span>Endless Opportunities</span>
            </div>

            <h1 class="network-hero-title">Endless Opportunities</h1>
            <p class="network-hero-tagline">CONNECT. LEARN. GROW. LEAD.</p>

            <p class="network-hero-description">
                A professional technology ecosystem created to connect, empower, and develop IT professionals, technology leaders, students, entrepreneurs, startups, employers, and industry experts.
            </p>

            <div class="network-hero-actions">
                <a href="#portals" class="network-hero-primary-btn">
                    Get Started <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="#portals" class="network-hero-secondary-btn">
                    Explore Platforms
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ===== Portals: 6 Modern Square Cards Grid (3-col Desktop, 2-col Tablet, 1-col Compact Square Mobile) ===== -->
<style>
    body.tln-public-page .portals {
        position: relative;
        padding: 84px 0 92px;
        background:
            radial-gradient(840px 380px at 8% 4%, rgba(51, 118, 242, 0.08), transparent 65%),
            radial-gradient(780px 380px at 94% 94%, rgba(114, 87, 232, 0.08), transparent 65%),
            linear-gradient(180deg, #f8fbff 0%, #ffffff 48%, #f7faff 100%);
        overflow-x: clip;
        overflow-y: visible;
        isolation: isolate;
    }

    body.tln-public-page .portals::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -2;
        pointer-events: none;
        background-image: radial-gradient(rgba(51, 118, 242, 0.13) 1px, transparent 1px);
        background-size: 28px 28px;
        mask-image: radial-gradient(ellipse 75% 70% at 50% 48%, #000 35%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 48%, #000 35%, transparent 100%);
        opacity: 0.45;
    }

    .portals__ambient {
        position: absolute;
        inset: 0;
        z-index: -1;
        overflow: hidden;
        pointer-events: none;
    }

    .portals__bg-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(72px);
        will-change: transform;
        animation: portalOrbFloat 16s ease-in-out infinite alternate;
    }

    .portals__bg-orb--one {
        width: 320px;
        height: 320px;
        top: -80px;
        left: -90px;
        background: rgba(51, 118, 242, 0.11);
    }

    .portals__bg-orb--two {
        width: 340px;
        height: 340px;
        bottom: -90px;
        right: -90px;
        background: rgba(114, 87, 232, 0.10);
        animation-delay: -6s;
    }

    @keyframes portalOrbFloat {
        0%   { transform: translate3d(0, 0, 0) scale(1); }
        100% { transform: translate3d(22px, 18px, 0) scale(1.06); }
    }

    body.tln-public-page .portals > .container {
        position: relative;
        z-index: 2;
        width: 100%;
        max-width: 1120px !important;
        margin-left: auto;
        margin-right: auto;
        padding-left: 24px;
        padding-right: 24px;
        box-sizing: border-box;
    }

    body.tln-public-page .portals__intro {
        max-width: 660px;
        margin: 0 auto 44px;
        text-align: center;
    }

    /* 3-Card Row Carousel Wrapper with Left & Right Small Arrows */
    body.tln-public-page .portals__wrap {
        position: relative;
        padding: 0 56px;
    }

    body.tln-public-page .portals__arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 6;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid rgba(37, 99, 235, 0.22);
        background: #ffffff;
        color: #1d4ed8;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        box-shadow: 0 10px 24px -8px rgba(15, 30, 61, 0.20);
        cursor: pointer;
        transition: transform 0.22s ease, background 0.22s ease, color 0.22s ease, box-shadow 0.22s ease, opacity 0.22s ease;
    }

    body.tln-public-page .portals__arrow--prev {
        left: 0;
    }

    body.tln-public-page .portals__arrow--next {
        right: 0;
    }

    body.tln-public-page .portals__arrow:hover:not(:disabled) {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.38);
    }

    body.tln-public-page .portals__arrow:disabled {
        opacity: 0.35;
        cursor: not-allowed;
        box-shadow: none;
    }

    /* Horizontal 3-up Track (Desktop 3-up, Tablet 2-up, Mobile 1-up) */
    body.tln-public-page .portals__grid {
        display: flex !important;
        flex-wrap: nowrap;
        align-items: stretch;
        gap: 24px;
        width: 100%;
        padding: 8px 0 16px;
        overflow-x: auto;
        overflow-y: visible;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    body.tln-public-page .portals__grid::-webkit-scrollbar {
        display: none;
    }

    .portals__dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: 10px;
    }

    .portals__dot {
        width: 8px;
        height: 8px;
        padding: 0;
        border: 0;
        border-radius: 999px;
        background: #cbd5e1;
        cursor: pointer;
        transition: width 0.25s ease, background 0.25s ease;
    }

    .portals__dot.is-active {
        width: 24px;
        background: #2563eb;
    }

    /* Modern SaaS Portal Card with Full-Bleed Rectangular Image */
    :root:root body.tln-public-page .portals .portal-card {
        --pc-accent: #3376f2;
        --pc-soft: rgba(51, 118, 242, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #f5f9ff 100%);
        --pc-border: rgba(51, 118, 242, 0.16);
        position: relative;
        flex: 0 0 calc((100% - 48px) / 3);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        width: auto;
        max-width: none;
        min-height: 0;
        height: auto;
        aspect-ratio: auto;
        margin: 0;
        padding: 14px 14px 20px;
        border-radius: 22px;
        background: var(--pc-surface);
        border: 1px solid var(--pc-border);
        box-shadow:
            0 12px 30px -14px rgba(15, 30, 61, 0.11),
            0 1px 0 rgba(255, 255, 255, 0.85) inset;
        overflow: hidden;
        scroll-snap-align: start;
        transition:
            transform 0.34s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.34s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.28s ease;
    }

    /* Subtle top accent bar matching each portal's identity */
    :root:root body.tln-public-page .portals .portal-card::before {
        content: "";
        position: absolute;
        left: 24px;
        right: 24px;
        top: 0;
        height: 3px;
        border-radius: 0 0 999px 999px;
        background: var(--pc-accent);
        opacity: 0.9;
    }

    :root:root body.tln-public-page .portals .portal-card--student {
        --pc-accent: #7c3aed;
        --pc-soft: rgba(124, 58, 237, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #f7f4ff 100%);
        --pc-border: rgba(124, 58, 237, 0.16);
    }

    :root:root body.tln-public-page .portals .portal-card--employee {
        --pc-accent: #0284c7;
        --pc-soft: rgba(2, 132, 199, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #f1faff 100%);
        --pc-border: rgba(2, 132, 199, 0.16);
    }

    :root:root body.tln-public-page .portals .portal-card--employer {
        --pc-accent: #2563eb;
        --pc-soft: rgba(37, 99, 235, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #f1f6ff 100%);
        --pc-border: rgba(37, 99, 235, 0.17);
    }

    :root:root body.tln-public-page .portals .portal-card--freelancer {
        --pc-accent: #d97706;
        --pc-soft: rgba(217, 119, 6, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #fffaf0 100%);
        --pc-border: rgba(217, 119, 6, 0.17);
    }

    :root:root body.tln-public-page .portals .portal-card--investor {
        --pc-accent: #4f46e5;
        --pc-soft: rgba(79, 70, 229, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #f4f5ff 100%);
        --pc-border: rgba(79, 70, 229, 0.17);
    }

    :root:root body.tln-public-page .portals .portal-card--mentor {
        --pc-accent: #0d9488;
        --pc-soft: rgba(13, 148, 136, 0.11);
        --pc-surface: linear-gradient(165deg, #ffffff 0%, #effdfa 100%);
        --pc-border: rgba(13, 148, 136, 0.17);
    }

    :root:root body.tln-public-page .portals .portal-card:hover {
        transform: translateY(-6px);
        box-shadow:
            0 22px 44px -16px rgba(15, 30, 61, 0.17),
            0 8px 20px -10px var(--pc-soft);
    }

    /* 1. Compact Portal Icon Top Bar */
    :root:root body.tln-public-page .portals .portal-card__top {
        width: 100%;
        min-height: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin: 0 0 8px;
        flex-shrink: 0;
    }

    :root:root body.tln-public-page .portals .portal-card__icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: var(--pc-soft);
        color: var(--pc-accent);
        font-size: 14px;
        box-shadow: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease, background 0.25s ease, color 0.25s ease;
    }

    :root:root body.tln-public-page .portals .portal-card:hover .portal-card__icon {
        background: var(--pc-accent);
        color: #ffffff;
        transform: scale(1.06);
    }

    .portal-card__step {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 24px;
        padding: 0 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid var(--pc-border);
        color: var(--pc-accent);
        font-family: 'Poppins', sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
    }

    /* 2. Full-Bleed Rectangular Image Stage inside Card */
    :root:root body.tln-public-page .portals .portal-card__art {
        position: relative;
        top: auto;
        right: auto;
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 10;
        margin: 0 0 14px;
        padding: 0;
        border-radius: 15px;
        background: #f1f5ff;
        border: 1px solid rgba(15, 30, 61, 0.08);
        box-shadow: 0 8px 20px -8px rgba(15, 30, 61, 0.12);
        display: block;
        overflow: hidden;
        flex-shrink: 0;
        pointer-events: auto;
    }

    :root:root body.tln-public-page .portals .portal-card__img {
        position: static;
        left: auto;
        top: auto;
        transform: none;
        display: block;
        width: 100%;
        height: 100%;
        max-width: 100%;
        max-height: 100%;
        object-fit: cover;
        object-position: center center;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    :root:root body.tln-public-page .portals .portal-card:hover .portal-card__img {
        transform: scale(1.04);
    }

    /* 3. Portal Title */
    :root:root body.tln-public-page .portals .portal-card__title {
        position: relative;
        z-index: 2;
        width: 100%;
        margin: 0 0 5px !important;
        padding: 0 !important;
        text-align: center !important;
        color: #0f1e3d !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 17px !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        flex-shrink: 0;
    }

    /* 4. Existing Description — readable, balanced, high contrast */
    :root:root body.tln-public-page .portals .portal-card__text {
        position: relative;
        z-index: 2;
        width: 100%;
        margin: 0 0 10px !important;
        padding: 0 2px !important;
        text-align: center !important;
        color: #475569 !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 12.2px !important;
        font-weight: 500 !important;
        line-height: 1.45 !important;
        flex: 1 1 auto;
    }

    /* 5. Pill Action Button anchored cleanly at bottom */
    :root:root body.tln-public-page .portals .portal-card__btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px !important;
        min-width: 132px;
        margin-top: auto;
        padding: 8px 20px !important;
        border-radius: 999px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        line-height: 1.1 !important;
        text-decoration: none;
        flex-shrink: 0;
    }

    :root:root body.tln-public-page .portals .portal-card__btn i {
        font-size: 11.5px !important;
        transition: transform 0.25s ease;
    }

    :root:root body.tln-public-page .portals .portal-card__btn:hover i {
        transform: translateX(4px);
    }

    /* Section Scroll-Reveal Animations */
    body.tln-public-page .portals.portals--ready .portals__eyebrow,
    body.tln-public-page .portals.portals--ready .portals__title,
    body.tln-public-page .portals.portals--ready .portals__desc,
    body.tln-public-page .portals.portals--ready .portal-card {
        opacity: 0;
    }

    body.tln-public-page .portals.portals--in .portals__eyebrow,
    body.tln-public-page .portals.portals--in .portals__title,
    body.tln-public-page .portals.portals--in .portals__desc {
        opacity: 1;
        animation: portalFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }

    body.tln-public-page .portals.portals--in .portals__eyebrow { animation-delay: 0s; }
    body.tln-public-page .portals.portals--in .portals__title   { animation-delay: 0.08s; }
    body.tln-public-page .portals.portals--in .portals__desc    { animation-delay: 0.14s; }

    body.tln-public-page .portals.portals--in .portal-card {
        opacity: 1;
        animation: portalCardIn 0.56s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }

    body.tln-public-page .portals.portals--in .portal-card:nth-child(1) { animation-delay: 0.08s; }
    body.tln-public-page .portals.portals--in .portal-card:nth-child(2) { animation-delay: 0.14s; }
    body.tln-public-page .portals.portals--in .portal-card:nth-child(3) { animation-delay: 0.20s; }
    body.tln-public-page .portals.portals--in .portal-card:nth-child(4) { animation-delay: 0.26s; }
    body.tln-public-page .portals.portals--in .portal-card:nth-child(5) { animation-delay: 0.32s; }
    body.tln-public-page .portals.portals--in .portal-card:nth-child(6) { animation-delay: 0.38s; }

    @keyframes portalFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes portalCardIn {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Compact Laptop Adjustments */
    @media (max-width: 1120px) {
        body.tln-public-page .portals__wrap {
            padding: 0 48px;
        }

        body.tln-public-page .portals__grid {
            gap: 18px;
        }

        :root:root body.tln-public-page .portals .portal-card {
            flex: 0 0 calc((100% - 36px) / 3);
            padding: 12px 12px 18px;
        }

        :root:root body.tln-public-page .portals .portal-card__title {
            font-size: 16px !important;
        }

        :root:root body.tln-public-page .portals .portal-card__text {
            font-size: 12px !important;
            line-height: 1.44 !important;
        }
    }

    /* Tablet (640px to 1023.98px): 2 Cards per Row Carousel */
    @media (max-width: 1023.98px) {
        body.tln-public-page .portals {
            padding: 64px 0 72px;
        }

        body.tln-public-page .portals__intro {
            margin-bottom: 32px;
        }

        body.tln-public-page .portals__wrap {
            padding: 0 48px;
        }

        body.tln-public-page .portals__grid {
            gap: 20px;
        }

        :root:root body.tln-public-page .portals .portal-card {
            flex: 0 0 calc((100% - 20px) / 2);
            padding: 14px 14px 18px;
        }
    }

    /* Mobile (< 640px): 1 Card per Slide with Flanking Arrows */
    @media (max-width: 639.98px) {
        body.tln-public-page .portals {
            padding: 52px 0 60px;
        }

        body.tln-public-page .portals > .container {
            padding-left: 14px;
            padding-right: 14px;
        }

        body.tln-public-page .portals__intro {
            margin-bottom: 26px;
        }

        body.tln-public-page .portals__wrap {
            padding: 0 40px;
        }

        body.tln-public-page .portals__arrow {
            width: 34px;
            height: 34px;
            font-size: 12px;
        }

        body.tln-public-page .portals__grid {
            gap: 14px;
        }

        :root:root body.tln-public-page .portals .portal-card {
            flex: 0 0 100%;
            padding: 14px 14px 18px;
            border-radius: 20px;
        }

        :root:root body.tln-public-page .portals .portal-card__btn {
            min-height: 38px !important;
            min-width: 128px;
            padding: 7px 18px !important;
            font-size: 12.5px !important;
        }
    }

    @media (max-width: 374.98px) {
        body.tln-public-page .portals > .container {
            padding-left: 10px;
            padding-right: 10px;
        }

        body.tln-public-page .portals__wrap {
            padding: 0 36px;
        }

        body.tln-public-page .portals__arrow {
            width: 30px;
            height: 30px;
            font-size: 11px;
        }

        :root:root body.tln-public-page .portals .portal-card {
            padding: 12px 12px 16px;
            border-radius: 18px;
        }
    }

    /* Respect reduced-motion accessibility */
    @media (prefers-reduced-motion: reduce) {
        .portals__bg-orb {
            animation: none !important;
        }

        body.tln-public-page .portals.portals--ready .portals__eyebrow,
        body.tln-public-page .portals.portals--ready .portals__title,
        body.tln-public-page .portals.portals--ready .portals__desc,
        body.tln-public-page .portals.portals--ready .portal-card {
            opacity: 1 !important;
            animation: none !important;
        }

        :root:root body.tln-public-page .portals .portal-card,
        :root:root body.tln-public-page .portals .portal-card__icon,
        :root:root body.tln-public-page .portals .portal-card__img,
        :root:root body.tln-public-page .portals .portal-card__btn i {
            transition: none !important;
        }
    }
</style>



<section class="portals" id="portals">

    <div class="portals__ambient" aria-hidden="true">
        <span class="portals__bg-orb portals__bg-orb--one"></span>
        <span class="portals__bg-orb portals__bg-orb--two"></span>
    </div>

    <div class="container">

        <div class="portals__intro">

            <div class="portals__eyebrow">Choose your portal</div>

            <h2 class="portals__title">
                Choose your
                <span class="portals__title-accent">portal</span>
            </h2>

            <p class="portals__desc">
                Every path onto Tech Leaders Network is purpose-built —
                pick the door that matches where you're headed.
            </p>

        </div>

        <div class="portals__wrap">

            <button type="button"
                    class="portals__arrow portals__arrow--prev"
                    aria-label="Previous portal">
                <i class="fa-solid fa-chevron-left"></i>
            </button>

            <button type="button"
                    class="portals__arrow portals__arrow--next"
                    aria-label="Next portal">
                <i class="fa-solid fa-chevron-right"></i>
            </button>

            <div class="portals__grid" id="portalsGrid">

                <!-- 01 STUDENT -->
                <article class="portal-card portal-card--student">

                    <div class="portal-card__top">
                        <div class="portal-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <span class="portal-card__step">01</span>
                    </div>

                    <div class="portal-card__art">
                        <img src="{{ asset('assets/img/portal-student-card.webp') }}"
                             alt="Student Portal"
                             class="portal-card__img" loading="lazy" decoding="async" width="1080" height="675">
                    </div>

                    <h3 class="portal-card__title">Student Portal</h3>

                    <p class="portal-card__text">
                        Find internships that give you real-world experience.
                        Explore courses to learn and strengthen your skills.
                        Discover scholarships to support your education and goals.
                    </p>

                    <a href="{{ route('registration', ['role' => 'student']) }}"
                       class="portal-card__btn">
                        Register <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>


                <!-- 02 EMPLOYEE -->
                <article class="portal-card portal-card--employee">

                    <div class="portal-card__top">
                        <div class="portal-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <span class="portal-card__step">02</span>
                    </div>

                    <div class="portal-card__art">
                        <img src="{{ asset('assets/img/portal-employee-card.webp') }}"
                             alt="Employee Portal"
                             class="portal-card__img" loading="lazy" decoding="async" width="1080" height="675">
                    </div>

                    <h3 class="portal-card__title">Employee Portal</h3>

                    <p class="portal-card__text">
                        Discover job opportunities that match your skills.
                        Learn, connect, and build valuable experience.
                        Grow your career and achieve your goals.
                    </p>

                    <a href="{{ route('registration', ['role' => 'employee']) }}"
                       class="portal-card__btn">
                        Register <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>


                <!-- 03 FREELANCER -->
                <article class="portal-card portal-card--freelancer">

                    <div class="portal-card__top">
                        <div class="portal-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <span class="portal-card__step">03</span>
                    </div>

                    <div class="portal-card__art">
                        <img src="{{ asset('assets/img/portal-freelancer-card.webp') }}"
                             alt="Freelancer Portal"
                             class="portal-card__img" loading="lazy" decoding="async" width="1080" height="675">
                    </div>

                    <h3 class="portal-card__title">Freelancer Portal</h3>

                    <p class="portal-card__text">
                        Discover projects that match your skills and expertise.
                        Showcase your work and connect with new opportunities.
                        Complete projects, grow your portfolio, and get paid.
                    </p>

                    <a href="{{ route('registration', ['role' => 'freelancer']) }}"
                       class="portal-card__btn">
                        Register <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>


                <!-- 04 MENTOR -->
                <article class="portal-card portal-card--mentor">

                    <div class="portal-card__top">
                        <div class="portal-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <span class="portal-card__step">04</span>
                    </div>

                    <div class="portal-card__art">
                        <img src="{{ asset('assets/img/portal-mentor-card.webp') }}"
                             alt="Mentor Portal"
                             class="portal-card__img" loading="lazy" decoding="async" width="1080" height="675">
                    </div>

                    <h3 class="portal-card__title">Mentor Portal</h3>

                    <p class="portal-card__text">
                        Share your knowledge and inspire future professionals.
                        Create trainings, sessions, workshops, and live webinars.
                        Support the next generation as they grow and succeed.
                    </p>

                    <a href="{{ route('registration', ['role' => 'mentor']) }}"
                       class="portal-card__btn">
                        Register <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>


                <!-- 05 EMPLOYER -->
                <article class="portal-card portal-card--employer">

                    <div class="portal-card__top">
                        <div class="portal-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <span class="portal-card__step">05</span>
                    </div>

                    <div class="portal-card__art">
                        <img src="{{ asset('assets/img/portal-employer-card.webp') }}"
                             alt="Employer Portal"
                             class="portal-card__img" loading="lazy" decoding="async" width="1080" height="675">
                    </div>

                    <h3 class="portal-card__title">Employer Portal</h3>

                    <p class="portal-card__text">
                        Post jobs and internships to reach skilled talent.
                        Screen applicants and find the right professionals.
                        Build a strong team for your organization.
                    </p>

                    <a href="{{ route('registration', ['role' => 'employer']) }}"
                       class="portal-card__btn">
                        Register <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>


                <!-- 06 INVESTOR -->
                <article class="portal-card portal-card--investor">

                    <div class="portal-card__top">
                        <div class="portal-card__icon" aria-hidden="true">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <span class="portal-card__step">06</span>
                    </div>

                    <div class="portal-card__art">
                        <img src="{{ asset('assets/img/portal-investor-card.webp') }}"
                             alt="Investor Portal"
                             class="portal-card__img" loading="lazy" decoding="async" width="1080" height="675">
                    </div>

                    <h3 class="portal-card__title">Investor Portal</h3>

                    <p class="portal-card__text">
                        Discover innovative startups and emerging ideas.
                        Connect with founders and explore new opportunities.
                        Support promising ventures and grow with them.
                    </p>

                    <a href="{{ route('registration', ['role' => 'investor']) }}"
                       class="portal-card__btn">
                        Register <i class="fa-solid fa-arrow-right"></i>
                    </a>

                </article>

            </div>

            <div class="portals__dots" id="portalsDots" aria-label="Portal slides navigation"></div>

        </div>{{-- /.portals__wrap --}}

    </div>

</section>


<!-- ===== Future / Modern Digital Solutions section ===== -->
<style>
    :root:root body.tln-public-page .future-section.tln-future-modern {
        position: relative;
        padding: 96px 0;
        background:
            radial-gradient(circle at 12% 18%, rgba(37, 99, 235, 0.06) 0%, transparent 45%),
            radial-gradient(circle at 88% 82%, rgba(79, 70, 229, 0.05) 0%, transparent 48%),
            linear-gradient(180deg, #ffffff 0%, #f5f8ff 100%);
        border-top: 1px solid rgba(226, 232, 240, 0.75);
        border-bottom: 1px solid rgba(226, 232, 240, 0.75);
        overflow: hidden;
    }

    :root:root body.tln-public-page .future-section.tln-future-modern > .container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
        box-sizing: border-box;
    }

    :root:root body.tln-public-page .future-section.tln-future-modern .tln-future-grid {
        display: grid;
        grid-template-columns: minmax(0, 0.94fr) minmax(0, 1.06fr);
        align-items: center;
        gap: 52px;
    }

    /* Left Media Stage */
    :root:root body.tln-public-page .tln-future-visual {
        position: relative;
        min-width: 0;
    }

    :root:root body.tln-public-page .tln-future-visual::before {
        content: "";
        position: absolute;
        inset: -16px -14px -16px -14px;
        border-radius: 30px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.09) 0%, rgba(99, 102, 241, 0.05) 100%);
        z-index: 0;
        pointer-events: none;
    }

    :root:root body.tln-public-page .tln-future-frame {
        position: relative;
        z-index: 1;
        padding: 10px;
        border-radius: 24px;
        background: #ffffff;
        border: 1px solid rgba(203, 213, 225, 0.85);
        box-shadow:
            0 24px 56px -12px rgba(15, 23, 42, 0.13),
            0 6px 18px rgba(37, 99, 235, 0.06);
    }

    :root:root body.tln-public-page .tln-future-media {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        background: #e2e8f0;
    }

    :root:root body.tln-public-page .tln-future-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 35%;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }

    :root:root body.tln-public-page .tln-future-frame:hover .tln-future-media img {
        transform: scale(1.025);
    }

    :root:root body.tln-public-page .tln-future-media::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.04) 0%, rgba(15, 23, 42, 0) 45%, rgba(11, 28, 61, 0.28) 100%);
        pointer-events: none;
    }

    :root:root body.tln-public-page .tln-future-float-top {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 13px;
        border-radius: 999px;
        background: rgba(11, 28, 61, 0.80);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-family: 'Inter', sans-serif !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        letter-spacing: 0.02em !important;
        line-height: 1.2 !important;
    }

    :root:root body.tln-public-page .tln-future-float-top .tln-live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.25);
    }

    :root:root body.tln-public-page .tln-future-float-card {
        position: absolute;
        right: 12px;
        bottom: 12px;
        left: 12px;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 13px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.96);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.14);
    }

    :root:root body.tln-public-page .tln-future-float-left {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    :root:root body.tln-public-page .tln-future-float-icon {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        color: #ffffff;
        font-size: 13px;
    }

    :root:root body.tln-public-page .tln-future-float-title {
        display: block;
        font-family: 'Poppins', sans-serif !important;
        font-size: 12.5px !important;
        font-weight: 700 !important;
        color: #0b1c3d;
        line-height: 1.25 !important;
    }

    :root:root body.tln-public-page .tln-future-float-sub {
        display: block;
        font-family: 'Inter', sans-serif !important;
        font-size: 11px !important;
        font-weight: 500 !important;
        color: #475569;
        line-height: 1.3 !important;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    :root:root body.tln-public-page .tln-future-float-pill {
        flex: 0 0 auto;
        padding: 4px 10px;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8;
        font-family: 'Inter', sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
    }

    /* Right Content Column */
    :root:root body.tln-public-page .tln-future-body {
        min-width: 0;
        text-align: left;
    }

    :root:root body.tln-public-page .tln-future-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 14px;
        padding: 6px 14px;
        border-radius: 999px;
        background: #eef4ff;
        border: 1px solid rgba(37, 99, 235, 0.22);
        color: #1d4ed8;
        font-family: 'Inter', sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em !important;
        text-transform: uppercase;
        line-height: 1.2 !important;
    }

    :root:root body.tln-public-page .future-section.tln-future-modern .tln-future-heading {
        margin: 0 0 16px;
        font-family: 'Poppins', sans-serif !important;
        font-size: clamp(28px, 3vw, 38px) !important;
        font-weight: 800 !important;
        line-height: 1.18 !important;
        letter-spacing: -0.025em !important;
        color: #0b1c3d;
    }

    :root:root body.tln-public-page .future-section.tln-future-modern .tln-future-heading span {
        display: block;
        font-family: inherit !important;
        font-size: inherit !important;
        font-weight: inherit !important;
        line-height: inherit !important;
        letter-spacing: inherit !important;
        background: linear-gradient(120deg, #2563eb 0%, #4f46e5 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        -webkit-text-fill-color: transparent;
    }

    :root:root body.tln-public-page .future-section.tln-future-modern .tln-future-lead {
        margin: 0 0 26px;
        max-width: 540px;
        font-family: 'Inter', sans-serif !important;
        font-size: 15.5px !important;
        font-weight: 400 !important;
        line-height: 1.7 !important;
        color: #475569;
    }

    /* Structured Capability Tiles */
    :root:root body.tln-public-page .tln-future-caps {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin: 0 0 30px;
    }

    :root:root body.tln-public-page .tln-future-cap {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
    }

    :root:root body.tln-public-page .tln-future-cap:hover {
        border-color: rgba(37, 99, 235, 0.35);
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.09);
        transform: translateY(-2px);
    }

    :root:root body.tln-public-page .tln-future-cap-icon {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13.5px;
    }

    :root:root body.tln-public-page .tln-future-cap-label {
        font-family: 'Inter', sans-serif !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        color: #0f172a;
        line-height: 1.3 !important;
    }

    /* Action Hierarchy */
    :root:root body.tln-public-page .tln-future-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
    }

    :root:root body.tln-public-page .tln-future-btn-primary,
    :root:root body.tln-public-page .tln-future-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 46px;
        padding: 11px 24px;
        border-radius: 999px;
        font-family: 'Inter', sans-serif !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        text-decoration: none;
        transition: transform 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease;
    }

    :root:root body.tln-public-page .tln-future-btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        border: 1px solid transparent;
        box-shadow: 0 10px 24px rgba(37, 99, 235, 0.26);
    }

    :root:root body.tln-public-page .tln-future-btn-primary:hover {
        color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 14px 30px rgba(37, 99, 235, 0.34);
    }

    :root:root body.tln-public-page .tln-future-btn-primary i {
        font-size: 12.5px;
        transition: transform 0.22s ease;
    }

    :root:root body.tln-public-page .tln-future-btn-primary:hover i {
        transform: translateX(3px);
    }

    :root:root body.tln-public-page .tln-future-btn-secondary {
        background: #ffffff;
        color: #0b1c3d;
        border: 1px solid #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }

    :root:root body.tln-public-page .tln-future-btn-secondary:hover {
        background: #eff6ff;
        border-color: #2563eb;
        color: #1d4ed8;
        transform: translateY(-2px);
    }

    /* Compact Desktop / Laptop */
    @media (max-width: 1140px) {
        :root:root body.tln-public-page .future-section.tln-future-modern {
            padding: 80px 0;
        }

        :root:root body.tln-public-page .future-section.tln-future-modern .tln-future-grid {
            gap: 36px;
        }

        :root:root body.tln-public-page .tln-future-cap {
            padding: 10px 11px;
            gap: 9px;
        }

        :root:root body.tln-public-page .tln-future-cap-label {
            font-size: 12.5px !important;
        }
    }

    /* Tablet Breakpoint */
    @media (max-width: 960px) {
        :root:root body.tln-public-page .future-section.tln-future-modern {
            padding: 72px 0;
        }

        :root:root body.tln-public-page .future-section.tln-future-modern .tln-future-grid {
            grid-template-columns: 1fr;
            gap: 40px;
            max-width: 680px;
            margin: 0 auto;
        }

        :root:root body.tln-public-page .tln-future-body {
            text-align: left;
        }
    }

    /* Mobile Breakpoint */
    @media (max-width: 600px) {
        :root:root body.tln-public-page .future-section.tln-future-modern {
            padding: 56px 0;
        }

        :root:root body.tln-public-page .future-section.tln-future-modern > .container {
            padding: 0 16px;
        }

        :root:root body.tln-public-page .tln-future-visual::before {
            inset: -8px;
            border-radius: 22px;
        }

        :root:root body.tln-public-page .tln-future-frame {
            padding: 7px;
            border-radius: 18px;
        }

        :root:root body.tln-public-page .tln-future-media {
            border-radius: 12px;
        }

        :root:root body.tln-public-page .tln-future-float-top {
            top: 10px;
            left: 10px;
            padding: 5px 10px;
            font-size: 10.5px;
        }

        :root:root body.tln-public-page .tln-future-float-card {
            left: 10px;
            right: 10px;
            bottom: 10px;
            padding: 9px 11px;
        }

        :root:root body.tln-public-page .tln-future-float-pill {
            display: none;
        }

        :root:root body.tln-public-page .tln-future-heading {
            font-size: 26px;
        }

        :root:root body.tln-public-page .tln-future-lead {
            font-size: 14.5px;
            margin-bottom: 22px;
        }

        :root:root body.tln-public-page .tln-future-caps {
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 24px;
        }

        :root:root body.tln-public-page .tln-future-actions {
            flex-direction: column;
            align-items: stretch;
            gap: 10px;
        }

        :root:root body.tln-public-page .tln-future-btn-primary,
        :root:root body.tln-public-page .tln-future-btn-secondary {
            width: 100%;
        }
    }
</style>

<section class="future-section tln-future-modern" id="digital-solutions">
    <div class="container">
        <div class="tln-future-grid">

            <div class="tln-future-visual">
                <div class="tln-future-frame">
                    <div class="tln-future-media">
                        <img src="{{ asset('assets/img/future-collaboration.webp') }}"
                             alt="Professionals collaborating on Tech Leaders Network"
                             loading="lazy" decoding="async" width="1200" height="896">

                        <span class="tln-future-float-top">
                            <span class="tln-live-dot" aria-hidden="true"></span>
                            Unified Tech Ecosystem
                        </span>

                        <div class="tln-future-float-card">
                            <div class="tln-future-float-left">
                                <span class="tln-future-float-icon" aria-hidden="true">
                                    <i class="fa-solid fa-layer-group"></i>
                                </span>
                                <div style="min-width:0;">
                                    <span class="tln-future-float-title">All-in-One Workspace</span>
                                    <span class="tln-future-float-sub">Hiring · Mentorship · Projects</span>
                                </div>
                            </div>
                            <span class="tln-future-float-pill">6 Portals</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tln-future-body">
                <span class="tln-future-eyebrow">
                    <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i>
                    Building The Future
                </span>

                <h2 class="tln-future-heading">
                    Empowering Professionals with
                    <span>Modern Digital Solutions</span>
                </h2>

                <p class="tln-future-lead">
                    We connect students, professionals, employers, freelancers, mentors,
                    and investors through one intelligent platform that simplifies
                    networking, hiring, learning, collaboration, and business growth.
                </p>

                <div class="tln-future-caps">
                    <div class="tln-future-cap">
                        <span class="tln-future-cap-icon" aria-hidden="true"><i class="fa-solid fa-people-group"></i></span>
                        <span class="tln-future-cap-label">Professional Networking</span>
                    </div>
                    <div class="tln-future-cap">
                        <span class="tln-future-cap-icon" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></span>
                        <span class="tln-future-cap-label">Job &amp; Internship Portal</span>
                    </div>
                    <div class="tln-future-cap">
                        <span class="tln-future-cap-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></span>
                        <span class="tln-future-cap-label">Startup Investment</span>
                    </div>
                    <div class="tln-future-cap">
                        <span class="tln-future-cap-icon" aria-hidden="true"><i class="fa-solid fa-chalkboard-user"></i></span>
                        <span class="tln-future-cap-label">Mentorship Programs</span>
                    </div>
                    <div class="tln-future-cap">
                        <span class="tln-future-cap-icon" aria-hidden="true"><i class="fa-solid fa-laptop-code"></i></span>
                        <span class="tln-future-cap-label">Freelancing Opportunities</span>
                    </div>
                    <div class="tln-future-cap">
                        <span class="tln-future-cap-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                        <span class="tln-future-cap-label">Verified Community</span>
                    </div>
                </div>

                <div class="tln-future-actions">
                    <a href="{{ route('membership') }}" class="tln-future-btn-primary">
                        <span>Join Our Community</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ route('about') }}" class="tln-future-btn-secondary">
                        <span>Learn More</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- =========================================================
     BUILT AROUND EVERY ROLE
========================================================= -->
<style>
    /* Keep container responsive on tablet (overrides legacy 1150px width in style.css) */
    .home-benefits-section .container {
        width: 100%;
        max-width: 1060px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 20px;
        padding-right: 20px;
        box-sizing: border-box;
    }

    /* Front card layout with inset role visual while keeping existing dimensions & pastel backgrounds */
    .home-benefits-section .home-flip-front {
        justify-content: flex-start;
        align-items: stretch;
        text-align: left;
        padding: 12px 12px 13px;
        gap: 11px;
    }

    .home-benefits-section .home-flip-media {
        position: relative;
        width: 100%;
        height: 158px;
        flex: 0 0 auto;
        border-radius: 16px;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.78);
        border: 1px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
    }

    .home-benefits-section .home-flip-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center center;
        transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .home-benefits-section .home-flip-card:hover .home-flip-media img {
        transform: scale(1.04);
    }

    .home-benefits-section .home-flip-meta {
        display: flex;
        align-items: center;
        gap: 11px;
        flex: 1 1 auto;
        min-width: 0;
        padding: 0 4px;
    }

    .home-benefits-section .home-flip-icon {
        width: 44px;
        height: 44px;
        margin-bottom: 0;
        border-radius: 13px;
        flex: 0 0 auto;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
    }

    .home-benefits-section .home-flip-icon svg {
        width: 24px;
        height: 24px;
    }

    .home-benefits-section .home-flip-titles {
        min-width: 0;
        flex: 1 1 auto;
    }

    :root:root .home-benefits-section .home-flip-front h3 {
        margin: 0 0 2px !important;
        color: #0b1c3d !important;
        line-height: 1.2 !important;
    }

    :root:root .home-benefits-section .home-flip-hint {
        display: block;
        color: #334155 !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        line-height: 1.3 !important;
        opacity: 1;
    }

    /* High-contrast back face typography */
    .home-benefits-section .home-flip-back {
        padding: 22px 24px;
    }

    :root:root .home-benefits-section .home-flip-back h3 {
        margin: 0 0 11px !important;
        color: #0b1c3d !important;
    }

    :root:root .home-benefits-section .home-flip-back li {
        color: #1e293b !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1.42 !important;
        margin-bottom: 8px;
        padding-left: 20px;
    }

    :root:root .home-benefits-section .home-flip-back li:last-child {
        margin-bottom: 0;
    }

    .home-benefits-section .home-flip-blue .home-flip-back li::before,
    .home-benefits-section .home-flip-back.home-flip-blue li::before   { color: #1d4ed8; }
    .home-benefits-section .home-flip-back.home-flip-green li::before  { color: #047857; }
    .home-benefits-section .home-flip-back.home-flip-purple li::before { color: #6d28d9; }
    .home-benefits-section .home-flip-back.home-flip-yellow li::before { color: #b45309; }
    .home-benefits-section .home-flip-back.home-flip-pink li::before   { color: #be185d; }
    .home-benefits-section .home-flip-back.home-flip-cyan li::before   { color: #0e7490; }

    @media (max-width: 900px) {
        .home-benefits-section .home-flip-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
    }

    @media (max-width: 600px) {
        .home-benefits-section .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .home-benefits-section .home-flip-grid {
            grid-template-columns: 1fr;
            max-width: 440px;
            margin-left: auto;
            margin-right: auto;
            gap: 16px;
        }

        .home-benefits-section .home-flip-media {
            height: 184px;
        }

        .home-benefits-section .home-flip-face {
            padding: 12px 12px 14px;
        }

        .home-benefits-section .home-flip-back {
            padding: 22px 20px;
        }
    }

    @media (max-width: 360px) {
        .home-benefits-section .container {
            padding-left: 12px;
            padding-right: 12px;
        }

        .home-benefits-section .home-flip-media {
            height: 152px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-benefits-section .home-flip-media img {
            transition: none;
        }
    }
</style>

<section class="home-benefits-section">

    <div class="container">

        <div class="home-benefits-head reveal">

            <div class="home-benefits-eyebrow">
                <span class="home-benefits-line"></span>
                ONE PLATFORM · EVERY ROLE
                <span class="home-benefits-line"></span>
            </div>

            <h2 class="home-benefits-title">
                Built Around
                <span>Every Role</span>
            </h2>

            <p class="home-benefits-subtitle">
                One platform, six ways in — here's what you unlock
                the moment you join.
            </p>

        </div>

        <div class="home-flip-grid">

            <!-- STUDENT -->
            <div class="home-flip-card reveal">
                <div class="home-flip-inner">
                    <div class="home-flip-face home-flip-front home-flip-blue">
                        <div class="home-flip-media">
                            <img src="{{ asset('assets/img/role-student.webp') }}"
                                 alt="Student learning, resume review, and internship match illustration"
                                 loading="lazy" decoding="async" width="1200" height="640">
                        </div>
                        <div class="home-flip-meta">
                            <div class="home-flip-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M22 10 12 5 2 10l10 5 10-5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M6 12v5c0 1.7 2.7 3 6 3s6-1.3 6-3v-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="home-flip-titles">
                                <h3>Student</h3>
                                <span class="home-flip-hint">Hover to see benefits</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-flip-face home-flip-back home-flip-blue">
                        <h3>Student</h3>
                        <ul>
                            <li>Apply to jobs &amp; internships</li>
                            <li>Enroll in courses &amp; trainings</li>
                            <li>Get free resume reviews</li>
                            <li>Request 1:1 mentorship</li>
                            <li>Join hackathons &amp; events</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- EMPLOYEE -->
            <div class="home-flip-card reveal reveal-delay-1">
                <div class="home-flip-inner">
                    <div class="home-flip-face home-flip-front home-flip-green">
                        <div class="home-flip-media">
                            <img src="{{ asset('assets/img/role-employee.webp') }}"
                                 alt="Employee career growth, paid side projects, and legal support illustration"
                                 loading="lazy" decoding="async" width="1200" height="640">
                        </div>
                        <div class="home-flip-meta">
                            <div class="home-flip-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="home-flip-titles">
                                <h3>Employee</h3>
                                <span class="home-flip-hint">Hover to see benefits</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-flip-face home-flip-back home-flip-green">
                        <h3>Employee</h3>
                        <ul>
                            <li>Explore new job switches</li>
                            <li>Take on paid side projects</li>
                            <li>Publish technical articles</li>
                            <li>Access legal support</li>
                            <li>Join workshops &amp; trainings</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- FREELANCER -->
            <div class="home-flip-card reveal reveal-delay-2">
                <div class="home-flip-inner">
                    <div class="home-flip-face home-flip-front home-flip-yellow">
                        <div class="home-flip-media">
                            <img src="{{ asset('assets/img/role-freelancer.webp') }}"
                                 alt="Freelancer public portfolio, live bids, and tracked payments illustration"
                                 loading="lazy" decoding="async" width="1200" height="640">
                        </div>
                        <div class="home-flip-meta">
                            <div class="home-flip-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="home-flip-titles">
                                <h3>Freelancer</h3>
                                <span class="home-flip-hint">Hover to see benefits</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-flip-face home-flip-back home-flip-yellow">
                        <h3>Freelancer</h3>
                        <ul>
                            <li>Bid on live projects</li>
                            <li>Post &amp; sell your services</li>
                            <li>Build a public portfolio</li>
                            <li>Get secure, tracked payments</li>
                            <li>Grow client relationships</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- MENTOR -->
            <div class="home-flip-card reveal">
                <div class="home-flip-inner">
                    <div class="home-flip-face home-flip-front home-flip-cyan">
                        <div class="home-flip-media">
                            <img src="{{ asset('assets/img/role-mentor.webp') }}"
                                 alt="Mentor hosting live workshops, resume reviews, and mock interviews illustration"
                                 loading="lazy" decoding="async" width="1200" height="640">
                        </div>
                        <div class="home-flip-meta">
                            <div class="home-flip-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 3 2 8l10 5 10-5-10-5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M6 10.5V16c0 1.9 2.7 3.5 6 3.5s6-1.6 6-3.5v-5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <path d="M22 8v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                            </div>
                            <div class="home-flip-titles">
                                <h3>Mentor</h3>
                                <span class="home-flip-hint">Hover to see benefits</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-flip-face home-flip-back home-flip-cyan">
                        <h3>Mentor</h3>
                        <ul>
                            <li>Accept mentee requests</li>
                            <li>Review student resumes</li>
                            <li>Host webinars &amp; workshops</li>
                            <li>Share training material</li>
                            <li>Conduct mock interviews</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- EMPLOYER -->
            <div class="home-flip-card reveal reveal-delay-1">
                <div class="home-flip-inner">
                    <div class="home-flip-face home-flip-front home-flip-purple">
                        <div class="home-flip-media">
                            <img src="{{ asset('assets/img/role-employer.webp') }}"
                                 alt="Employer hiring pipeline, startup pitch, and verified candidates illustration"
                                 loading="lazy" decoding="async" width="1200" height="640">
                        </div>
                        <div class="home-flip-meta">
                            <div class="home-flip-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M4 21V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 21V13h6v8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M9 6V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <div class="home-flip-titles">
                                <h3>Employer</h3>
                                <span class="home-flip-hint">Hover to see benefits</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-flip-face home-flip-back home-flip-purple">
                        <h3>Employer</h3>
                        <ul>
                            <li>Post jobs &amp; internships</li>
                            <li>Outsource projects easily</li>
                            <li>Showcase your startup pitch</li>
                            <li>Hire verified freelancers</li>
                            <li>Review applications in one place</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- INVESTOR -->
            <div class="home-flip-card reveal reveal-delay-2">
                <div class="home-flip-inner">
                    <div class="home-flip-face home-flip-front home-flip-pink">
                        <div class="home-flip-media">
                            <img src="{{ asset('assets/img/role-investor.webp') }}"
                                 alt="Investor startup deal flow, pitch deck access, and founder connect illustration"
                                 loading="lazy" decoding="async" width="1200" height="640">
                        </div>
                        <div class="home-flip-meta">
                            <div class="home-flip-icon">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2v4M12 18v4M4.9 4.9l2.8 2.8M16.3 16.3l2.8 2.8M2 12h4M18 12h4M4.9 19.1l2.8-2.8M16.3 7.7l2.8-2.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <circle cx="12" cy="12" r="3.2" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                            </div>
                            <div class="home-flip-titles">
                                <h3>Investor</h3>
                                <span class="home-flip-hint">Hover to see benefits</span>
                            </div>
                        </div>
                    </div>
                    <div class="home-flip-face home-flip-back home-flip-pink">
                        <h3>Investor</h3>
                        <ul>
                            <li>Browse curated startup profiles</li>
                            <li>Request full pitch deck access</li>
                            <li>Connect directly with founders</li>
                            <li>Post your investment criteria</li>
                            <li>Join exclusive pitch nights</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     HOW TLN WORKS (STANDARD INTERACTIVE WORKFLOW)
========================================================= -->
<section class="tln-journey-section" id="how-tln-works">

    <div class="container">

        <div class="tln-jrn-header reveal">
            <div class="tln-jrn-eyebrow">
                <span class="tln-jrn-eyebrow-dot" aria-hidden="true"></span>
                HOW TLN WORKS
            </div>
            <h2 class="tln-jrn-heading">
                A Structured Workflow Built for
                <span>Real Industry Results</span>
            </h2>
            <p class="tln-jrn-subtext">
                Join once, verify your credentials, and step directly into dedicated
                portals where every action leads to measurable progress.
            </p>
        </div>

        <div class="tln-jrn-shell reveal">

            <!-- LEFT: 4-STEP VERTICAL STEPPER -->
            <div class="tln-jrn-left">
                <div class="tln-jrn-steps" id="tlnJrnSteps" role="tablist" aria-label="How Tech Leaders Network works">

                    <button type="button" class="tln-jrn-step is-active" role="tab" aria-selected="true" data-jrn-step="0">
                        <span class="tln-jrn-num">01</span>
                        <span class="tln-jrn-step-body">
                            <strong>Create Your Verified Member Profile</strong>
                            <span>Register in your primary ecosystem role — Student, Employee, Freelancer, Mentor, Employer, or Investor — with profile verification for trust.</span>
                        </span>
                    </button>

                    <button type="button" class="tln-jrn-step" role="tab" aria-selected="false" data-jrn-step="1">
                        <span class="tln-jrn-num">02</span>
                        <span class="tln-jrn-step-body">
                            <strong>Access Role-Dedicated Workspaces</strong>
                            <span>Enter clean dashboards built around clear responsibilities: employers manage hiring, mentors author trainings and webinars, and members grow.</span>
                        </span>
                    </button>

                    <button type="button" class="tln-jrn-step" role="tab" aria-selected="false" data-jrn-step="2">
                        <span class="tln-jrn-num">03</span>
                        <span class="tln-jrn-step-body">
                            <strong>Engage Directly Without Gatekeepers</strong>
                            <span>Apply to employer-posted jobs and internships, join mentor-created workshops and sessions, scope project briefs, or evaluate startup pitches.</span>
                        </span>
                    </button>

                    <button type="button" class="tln-jrn-step" role="tab" aria-selected="false" data-jrn-step="3">
                        <span class="tln-jrn-num">04</span>
                        <span class="tln-jrn-step-body">
                            <strong>Track Milestones &amp; Build Standing</strong>
                            <span>Maintain verified participation records across workshops, track hiring or project progress, and strengthen your industry standing globally.</span>
                        </span>
                    </button>

                </div>

                <div class="tln-jrn-actions">
                    <a href="{{ route('membership') }}" class="tln-jrn-cta">
                        Start Your Membership
                        <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                    <a href="{{ route('members') }}" class="tln-jrn-ghost">
                        Read Member Guide
                    </a>
                </div>
            </div>

            <!-- RIGHT: INTERACTIVE PREVIEW WINDOW -->
            <div class="tln-jrn-stage" id="tlnJrnStage">

                <div class="tln-jrn-stage-bar">
                    <span class="tln-jrn-stage-pill" id="tlnJrnStageTag">STEP 01 · VERIFIED IDENTITY</span>
                    <div class="tln-jrn-stage-dots" aria-hidden="true">
                        <span class="is-active"></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>

                <div class="tln-jrn-stage-media">
                    <div class="tln-jrn-panel is-active" data-jrn-panel="0">
                        <img src="{{ asset('assets/img/tln-workflow-01-verify.webp') }}"
                             alt="TLN member identity and verified six-role onboarding screen"
                             loading="lazy" decoding="async" width="1120" height="840">
                    </div>
                    <div class="tln-jrn-panel" data-jrn-panel="1">
                        <img src="{{ asset('assets/img/tln-workflow-02-workspaces.webp') }}"
                             alt="TLN role-separated dashboards for Employer Portal, Mentor Studio, and Talent and Ventures"
                             loading="lazy" decoding="async" width="1120" height="840">
                    </div>
                    <div class="tln-jrn-panel" data-jrn-panel="2">
                        <img src="{{ asset('assets/img/tln-workflow-03-collaborate.webp') }}"
                             alt="Direct collaboration across employer job openings and mentor workshops"
                             loading="lazy" decoding="async" width="1120" height="840">
                    </div>
                    <div class="tln-jrn-panel" data-jrn-panel="3">
                        <img src="{{ asset('assets/img/tln-workflow-04-track.webp') }}"
                             alt="Verified records, participation logs, and project milestone tracking screen"
                             loading="lazy" decoding="async" width="1120" height="840">
                    </div>
                </div>

                <div class="tln-jrn-stage-foot">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <span id="tlnJrnStageNote">Single verified profile connecting all six technology industry roles</span>
                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     WHY CHOOSE TECH LEADERS NETWORK
========================================================= -->
<style>
    /* =====================================================
       SHARED TYPOGRAPHY — same fonts & sizes in every section
       (Portals, Future, Built Around, How TLN Works, Why TLN,
        Ecosystem Programs, FAQ, CTA). Change values here only.
    ===================================================== */
    :root {
        --tln-font-heading: 'Poppins', sans-serif;
        --tln-font-body: 'Inter', sans-serif;

        --tln-size-heading: clamp(28px, 3vw, 36px);    /* section headings */
        --tln-size-card-title: 18px;                    /* h3 / card titles */
        --tln-size-lead: 15px;                          /* sub-text under headings */
        --tln-size-body: 14px;                          /* all other text */
        --tln-size-eyebrow: 12px;                       /* small labels / tags */
    }

    /* 1. Base: one font family + one body size for all text */
    .portals *:not(i):not([class*="icon"]),
    .future-section *:not(i):not([class*="icon"]),
    .home-benefits-section *:not(i):not([class*="icon"]),
    .tln-journey-section *:not(i):not([class*="icon"]),
    .tln-programs-section *:not(i):not([class*="icon"]),
    .faq-wrap *:not(i):not([class*="icon"]),
    .cta-banner-section *:not(i):not([class*="icon"]) {
        font-family: var(--tln-font-body) !important;
        font-size: var(--tln-size-body) !important;
        line-height: 1.6 !important;
        letter-spacing: normal !important;
    }

    /* NOTE: every rule below starts with ":root:root" so it outranks
       the base rule above (this was why headings looked small). */

    /* 2. Eyebrows / small labels */
    :root:root .portals__eyebrow,
    :root:root .section-tag,
    :root:root .home-benefits-eyebrow,
    :root:root .tln-jrn-eyebrow,
    :root:root .tln-prog-eyebrow,
    :root:root .cta-banner-eyebrow,
    :root:root .tln-jrn-stage-pill,
    :root:root .tln-prog-tag,
    :root:root .faq-wrap > div:first-child > p:first-child {
        font-size: var(--tln-size-eyebrow) !important;
        font-weight: 600 !important;
        letter-spacing: .08em !important;
    }

    /* 3. Card titles (every h3) */
    :root:root .portals h3,
    :root:root .future-section h3,
    :root:root .home-benefits-section h3,
    :root:root .tln-programs-section h3,
    :root:root .cta-banner-section h3,
    :root:root .portals h3 *,
    :root:root .home-benefits-section h3 *,
    :root:root .tln-programs-section h3 * {
        font-family: var(--tln-font-heading) !important;
        font-size: var(--tln-size-card-title) !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
    }

    /* 4. Sub-text under section headings */
    :root:root .portals__desc,
    :root:root .home-benefits-subtitle,
    :root:root .tln-jrn-subtext,
    :root:root .tln-prog-subtext,
    :root:root .faq-wrap .desc {
        font-size: var(--tln-size-lead) !important;
    }

    /* 5. Section headings — same size everywhere */
    :root:root .portals__title,
    :root:root .future-content h2,
    :root:root .tln-future-heading,
    :root:root .home-benefits-title,
    :root:root .tln-jrn-heading,
    :root:root .tln-prog-heading,
    :root:root .faq-wrap .faq-heading,
    :root:root .cta-banner h2,
    :root:root .portals__title *,
    :root:root .future-content h2 *,
    :root:root .tln-future-heading *,
    :root:root .home-benefits-title *,
    :root:root .tln-jrn-heading *,
    :root:root .tln-prog-heading *,
    :root:root .faq-wrap .faq-heading *,
    :root:root .cta-banner h2 * {
        font-family: var(--tln-font-heading) !important;
        font-size: var(--tln-size-heading) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
    }

    /* =====================================================
       "BUILDING THE FUTURE" — white tick icons
    ===================================================== */
    :root:root .future-section .feature-item i {
        color: #ffffff !important;
    }

    /* =====================================================
       HOMEPAGE PILL BUTTONS — SCOPED STRICTLY TO PUBLIC HOMEPAGE
       Preserves existing button colors, functionality & dashboards untouched
    ===================================================== */
    :root {
        --tln-btn-blue: #2678f9;
        --tln-btn-blue-hover: #1265e8;
    }

    body.tln-public-page .guest-membership-btn,
    body.tln-public-page .guest-login-btn,
    body.tln-public-page .network-hero-primary-btn,
    body.tln-public-page .network-hero-secondary-btn,
    body.tln-public-page .portals .portal-card__btn,
    body.tln-public-page .future-section .btn-primary,
    body.tln-public-page .future-buttons a,
    body.tln-public-page .tln-journey-section .tln-jrn-cta,
    body.tln-public-page .tln-journey-section .tln-jrn-ghost,
    body.tln-public-page .tln-programs-section .tln-prog-btn,
    body.tln-public-page .tln-programs-section .tln-prog-link,
    body.tln-public-page .cta-banner-section .btn-cta-primary,
    body.tln-public-page .cta-banner-section .btn-cta-outline {
        border-radius: 999px !important;
        transition:
            transform 0.22s cubic-bezier(0.22, 1, 0.36, 1),
            background 0.22s ease,
            border-color 0.22s ease,
            box-shadow 0.22s ease,
            color 0.22s ease !important;
    }

    @media (min-width: 768px) {
        body.tln-public-page .guest-main-nav a {
            border-radius: 999px !important;
        }
    }

    /* Unified solid blue homepage primary actions (preserving original brand blue) */
    body.tln-public-page .future-section .btn-primary,
    body.tln-public-page .future-buttons a,
    body.tln-public-page .tln-journey-section .tln-jrn-cta,
    body.tln-public-page .portals .portal-card__btn,
    body.tln-public-page .tln-programs-section .tln-prog-btn,
    body.tln-public-page .tln-programs-section .tln-prog-link {
        background: linear-gradient(135deg, #2678f9 0%, #1c66e8 100%) !important;
        border: 1px solid #2678f9 !important;
        color: #ffffff !important;
        box-shadow: 0 8px 20px -6px rgba(38, 120, 249, 0.38) !important;
    }

    body.tln-public-page .future-section .btn-primary:hover,
    body.tln-public-page .future-buttons a:hover,
    body.tln-public-page .tln-journey-section .tln-jrn-cta:hover,
    body.tln-public-page .portals .portal-card__btn:hover,
    body.tln-public-page .tln-programs-section .tln-prog-btn:hover,
    body.tln-public-page .tln-programs-section .tln-prog-link:hover {
        background: linear-gradient(135deg, #1b6af0 0%, #1256d6 100%) !important;
        border-color: #1265e8 !important;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -6px rgba(18, 101, 232, 0.44) !important;
    }

    body.tln-public-page .network-hero-primary-btn,
    body.tln-public-page .network-hero-secondary-btn {
        min-height: 44px;
        padding: 10px 24px;
        font-size: 13px;
        font-weight: 600;
    }

    body.tln-public-page .network-hero-primary-btn {
        box-shadow: 0 10px 24px -8px rgba(38, 120, 249, 0.55);
    }

    body.tln-public-page .future-section .btn-primary,
    body.tln-public-page .future-buttons a {
        min-height: 46px;
        padding: 10px 24px;
        font-size: 14.5px;
    }

    /* Keep text & icons crisp inside dark-blue buttons */
    body.tln-public-page .tln-programs-section .tln-prog-btn *,
    body.tln-public-page .tln-programs-section .tln-prog-link *,
    body.tln-public-page .tln-journey-section .tln-jrn-cta *,
    body.tln-public-page .portals .portal-card__btn * {
        color: #ffffff !important;
    }

    /* =====================================================
       HOW TLN WORKS SECTION — STANDARD EXECUTIVE STEPPER
    ===================================================== */
    body.tln-public-page .tln-journey-section {
        --jrn-blue: #2563EB;
        --jrn-navy: #0F1E3D;
        --jrn-muted: #5C6C87;
        position: relative;
        padding: 78px 0 86px;
        background: linear-gradient(180deg, #FFFFFF 0%, #F6F9FF 100%);
        border-top: 1px solid #EEF2F8;
        border-bottom: 1px solid #EAF0FA;
        overflow-x: clip;
    }

    :root:root .tln-journey-section .tln-jrn-header {
        max-width: 740px;
        margin: 0 auto 44px;
        text-align: center;
    }

    :root:root .tln-journey-section .tln-jrn-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin: 0 auto 14px;
        padding: 7px 16px;
        border-radius: 999px;
        background: #F4F8FF;
        border: 1px solid rgba(37, 99, 235, 0.18);
        color: var(--jrn-blue) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.14em !important;
        text-transform: uppercase;
    }

    .tln-jrn-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563EB, #4F46E5);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        flex-shrink: 0;
    }

    :root:root .tln-journey-section .tln-jrn-heading {
        margin: 0 0 14px;
        color: var(--jrn-navy);
        font-weight: 700 !important;
        letter-spacing: -0.02em;
    }

    :root:root .tln-journey-section .tln-jrn-heading span {
        background: linear-gradient(125deg, #2563EB 0%, #4F46E5 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    @media (min-width: 560px) {
        :root:root .tln-journey-section .tln-jrn-heading span {
            display: inline-block;
        }
    }

    :root:root .tln-journey-section .tln-jrn-subtext {
        max-width: 600px;
        margin: 0 auto;
        color: var(--jrn-muted);
        font-weight: 500;
    }

    .tln-jrn-shell {
        max-width: 1080px;
        margin: 0 auto;
        padding: clamp(18px, 2.5vw, 28px);
        border-radius: 26px;
        background: #FFFFFF;
        border: 1px solid #DCE7FA;
        box-shadow: 0 28px 64px -30px rgba(15, 30, 61, 0.15);
        display: grid;
        grid-template-columns: minmax(0, 0.96fr) minmax(0, 1.04fr);
        align-items: center;
        gap: clamp(24px, 3.2vw, 40px);
    }

    .tln-jrn-left {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    .tln-jrn-steps {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .tln-jrn-step {
        width: 100%;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 15px 18px;
        border-radius: 16px;
        border: 1px solid #EEF2F8;
        background: #FAFBFD;
        text-align: left;
        cursor: pointer;
        transition: background 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
    }

    .tln-jrn-step:hover {
        background: #F4F8FF;
        border-color: #C9DCFC;
    }

    .tln-jrn-step.is-active {
        background: #F3F7FF;
        border-color: #2563EB;
        box-shadow: 0 12px 28px -18px rgba(37, 99, 235, 0.35);
    }

    .tln-jrn-num {
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #E8F0FE;
        color: #1D4ED8;
        font-family: 'Poppins', sans-serif !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        transition: background 0.22s ease, color 0.22s ease;
    }

    .tln-jrn-step.is-active .tln-jrn-num {
        background: linear-gradient(135deg, #2563EB, #4F46E5);
        color: #FFFFFF;
    }

    .tln-jrn-step-body {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    :root:root .tln-journey-section .tln-jrn-step-body strong {
        color: var(--jrn-navy);
        font-family: 'Poppins', sans-serif !important;
        font-size: 15.5px !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
    }

    :root:root .tln-journey-section .tln-jrn-step-body span {
        color: var(--jrn-muted);
        font-size: 13.5px !important;
        line-height: 1.55 !important;
        font-weight: 500;
    }

    .tln-jrn-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 4px;
    }

    :root:root .tln-journey-section .tln-jrn-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        padding: 8px 10px 8px 20px;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        text-decoration: none;
    }

    :root:root .tln-journey-section .tln-jrn-cta > span {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        transition: transform 0.22s ease;
    }

    :root:root .tln-journey-section .tln-jrn-cta:hover > span {
        transform: translateX(3px);
    }

    :root:root .tln-journey-section .tln-jrn-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 8px 20px;
        background: #F6F9FF;
        border: 1px solid #D5E3FA;
        color: #1D4ED8 !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        text-decoration: none;
    }

    :root:root .tln-journey-section .tln-jrn-ghost:hover {
        background: #EBF3FF;
        border-color: #93C5FD;
        transform: translateY(-2px);
    }

    /* Right Visual Showcase Frame */
    .tln-jrn-stage {
        min-width: 0;
        border-radius: 20px;
        padding: 14px;
        background: #F4F7FD;
        border: 1px solid #DFEAFA;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .tln-jrn-stage-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 2px 4px;
    }

    :root:root .tln-journey-section .tln-jrn-stage-pill {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #D9E5FA;
        color: #1D4ED8 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase;
    }

    .tln-jrn-stage-dots {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .tln-jrn-stage-dots span {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #CBD5E1;
        transition: width 0.22s ease, background 0.22s ease;
    }

    .tln-jrn-stage-dots span.is-active {
        width: 22px;
        background: #2563EB;
    }

    .tln-jrn-stage-media {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 15px;
        overflow: hidden;
        background: #FFFFFF;
        border: 1px solid #DCE7FC;
        box-shadow: 0 14px 32px -18px rgba(15, 30, 61, 0.16);
    }

    .tln-jrn-panel {
        display: none;
        width: 100%;
        height: 100%;
    }

    .tln-jrn-panel.is-active {
        display: block;
        animation: tlnJrnFade 0.28s ease;
    }

    @keyframes tlnJrnFade {
        from { opacity: 0.45; transform: translateY(4px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .tln-jrn-panel img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .tln-jrn-stage-foot {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 4px 6px 2px;
        color: #334155;
        font-weight: 600;
    }

    .tln-jrn-stage-foot i {
        color: #2563EB;
        font-size: 14px;
        flex-shrink: 0;
    }

    @media (prefers-reduced-motion: reduce) {
        .tln-jrn-panel.is-active {
            animation: none !important;
        }
    }

    /* =====================================================
       TLN ECOSYSTEM PROGRAMS SECTION
       ("TLN COMMUNITY INITIATIVES")
    ===================================================== */
    body.tln-public-page .tln-programs-section {
        --prog-blue: #2563EB;
        --prog-indigo: #4F46E5;
        --prog-teal: #0D9488;
        --prog-navy: #0F1E3D;
        --prog-muted: #5C6C87;
        position: relative;
        padding: 72px 0 80px;
        background:
            radial-gradient(900px 420px at 8% 4%, rgba(37, 99, 235, 0.06), transparent 64%),
            radial-gradient(840px 420px at 92% 94%, rgba(13, 148, 136, 0.06), transparent 64%),
            linear-gradient(180deg, #F5F8FE 0%, #F8FAFF 52%, #FFFFFF 100%);
        border-top: 1px solid #EAF0FA;
        border-bottom: 1px solid #EAF0FA;
        overflow-x: clip;
        isolation: isolate;
    }

    body.tln-public-page .tln-programs-section .tln-prog-inner {
        position: relative;
        z-index: 2;
    }

    :root:root .tln-programs-section .tln-prog-header {
        max-width: 780px;
        margin: 0 auto 38px;
        text-align: center;
    }

    :root:root .tln-programs-section .tln-prog-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin: 0 auto 14px;
        padding: 7px 16px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid rgba(37, 99, 235, 0.16);
        box-shadow: 0 6px 18px -6px rgba(37, 99, 235, 0.14);
        color: var(--prog-blue) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.14em !important;
        text-transform: uppercase;
    }

    .tln-prog-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563EB, #4F46E5);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
        flex-shrink: 0;
    }

    :root:root .tln-programs-section .tln-prog-heading {
        margin: 0 0 14px;
        color: var(--prog-navy);
        font-size: clamp(28px, 3.2vw, 38px) !important;
        font-weight: 700 !important;
        line-height: 1.22 !important;
        letter-spacing: -0.02em;
    }

    :root:root .tln-programs-section .tln-prog-heading span {
        background: linear-gradient(125deg, #2563EB 0%, #4F46E5 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    @media (min-width: 560px) {
        :root:root .tln-programs-section .tln-prog-heading span {
            display: inline-block;
        }
    }

    :root:root .tln-programs-section .tln-prog-subtext {
        max-width: 610px;
        margin: 0 auto;
        color: var(--prog-muted);
        font-size: 15.5px !important;
        line-height: 1.65 !important;
        font-weight: 500;
    }

    /* Featured Spotlight Split Card */
    .tln-prog-shell {
        max-width: 1000px;
        margin: 0 auto;
    }

    .tln-prog-spotlight {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        align-items: center;
        gap: clamp(20px, 3vw, 34px);
        padding: 14px;
        margin-bottom: 20px;
        border-radius: 22px;
        background: #FFFFFF;
        border: 1px solid #DFEAFA;
        box-shadow: 0 20px 48px -24px rgba(15, 30, 61, 0.13);
        transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease, border-color 0.28s ease;
    }

    .tln-prog-spotlight:hover {
        transform: translateY(-4px);
        border-color: rgba(37, 99, 235, 0.28);
        box-shadow: 0 28px 64px -24px rgba(15, 30, 61, 0.18);
    }

    .tln-prog-spotlight-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 15px;
        overflow: hidden;
        background: #0B162E;
        border: 1px solid #DCE6F7;
    }

    .tln-prog-spotlight-media img,
    .tln-prog-card-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tln-prog-spotlight:hover .tln-prog-spotlight-media img,
    .tln-prog-card:hover .tln-prog-card-media img {
        transform: scale(1.03);
    }

    .tln-prog-spotlight-body {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 10px 18px 10px 0;
        text-align: left;
    }

    :root:root .tln-programs-section .tln-prog-tag {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        margin-bottom: 14px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #D5E4FC;
        color: #1D4ED8 !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.08em !important;
        text-transform: uppercase;
    }

    .tln-prog-tag--indigo {
        background: #EEF2FF !important;
        border-color: #D4DCFC !important;
        color: #4338CA !important;
    }

    .tln-prog-tag--teal {
        background: #ECFDF5 !important;
        border-color: #BDEFE0 !important;
        color: #0F766E !important;
    }

    :root:root .tln-programs-section .tln-prog-spotlight h3 {
        margin: 0 0 12px !important;
        color: var(--prog-navy) !important;
        font-size: clamp(21px, 2.1vw, 25px) !important;
        font-weight: 700 !important;
        line-height: 1.28 !important;
    }

    :root:root .tln-programs-section .tln-prog-copy {
        margin: 0 0 14px;
        color: var(--prog-muted);
        font-size: 14px !important;
        line-height: 1.62 !important;
    }

    .tln-prog-bullets {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        width: 100%;
        margin: 0 0 20px;
        padding: 14px 0 0;
        border-top: 1px solid #EEF2F8;
        list-style: none;
    }

    .tln-prog-bullets li {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #243656;
        font-size: 13.5px !important;
        font-weight: 600;
    }

    .tln-prog-bullets li i {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #DBEAFE;
        color: #1D4ED8;
        font-size: 10px;
        flex-shrink: 0;
    }

    :root:root .tln-programs-section .tln-prog-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        padding: 9px 10px 9px 20px;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        text-decoration: none;
    }

    :root:root .tln-programs-section .tln-prog-btn > span {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.22);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        transition: transform 0.25s ease, background 0.25s ease;
    }

    :root:root .tln-programs-section .tln-prog-btn:hover > span {
        background: rgba(255, 255, 255, 0.34);
        transform: translateX(3px);
    }

    /* Two Equal Program Cards Below */
    .tln-prog-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .tln-prog-card {
        display: flex;
        flex-direction: column;
        padding: 12px 12px 18px;
        border-radius: 20px;
        background: #FFFFFF;
        border: 1px solid #DFEAFA;
        box-shadow: 0 16px 38px -22px rgba(15, 30, 61, 0.12);
        transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.32s ease, border-color 0.28s ease;
    }

    .tln-prog-card:hover {
        transform: translateY(-5px);
        border-color: rgba(37, 99, 235, 0.28);
        box-shadow: 0 24px 52px -22px rgba(15, 30, 61, 0.16);
    }

    .tln-prog-card-media {
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 14px;
        overflow: hidden;
        background: #F1F5FF;
        border: 1px solid #E3ECFA;
    }

    .tln-prog-card-body {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        flex: 1 1 auto;
        padding: 16px 8px 2px;
        text-align: left;
    }

    :root:root .tln-programs-section .tln-prog-card-body h3 {
        margin: 0 0 8px !important;
        color: var(--prog-navy) !important;
        font-size: 19px !important;
        font-weight: 700 !important;
        line-height: 1.3 !important;
    }

    .tln-prog-points {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 16px;
        padding-top: 12px;
        width: 100%;
        border-top: 1px solid #EEF2F8;
    }

    .tln-prog-point {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: #F6F9FE;
        border: 1px solid #E2EBF8;
        color: #243656;
        font-size: 12.5px !important;
        font-weight: 600;
    }

    .tln-prog-point i {
        color: #2563EB;
        font-size: 11px;
    }

    .tln-prog-card--teal .tln-prog-point i {
        color: #0D9488;
    }

    :root:root .tln-programs-section .tln-prog-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: auto;
        min-height: 40px;
        padding: 8px 18px;
        background: linear-gradient(135deg, #2678f9 0%, #1c66e8 100%);
        border: 1px solid #2678f9;
        color: #FFFFFF !important;
        font-size: 13.5px !important;
        font-weight: 700 !important;
        text-decoration: none;
        box-shadow: 0 8px 20px -6px rgba(38, 120, 249, 0.38);
    }

    :root:root .tln-programs-section .tln-prog-link:hover {
        background: linear-gradient(135deg, #1b6af0 0%, #1256d6 100%);
        border-color: #1265e8;
        color: #FFFFFF !important;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -6px rgba(18, 101, 232, 0.44);
    }

    :root:root .tln-programs-section .tln-prog-link:hover i {
        transform: translateX(3px);
        color: #FFFFFF !important;
    }

    :root:root .tln-programs-section .tln-prog-link i {
        font-size: 12px;
        color: #FFFFFF !important;
        transition: transform 0.22s ease;
    }

    /* Section Scroll-Reveal Animation */
    :root:root .tln-programs-section.tln-prog--ready .tln-prog-header,
    :root:root .tln-programs-section.tln-prog--ready .tln-prog-spotlight,
    :root:root .tln-programs-section.tln-prog--ready .tln-prog-card {
        opacity: 0;
    }

    :root:root .tln-programs-section.tln-prog--in .tln-prog-header {
        opacity: 1;
        animation: tlnProgIn 0.58s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }

    :root:root .tln-programs-section.tln-prog--in .tln-prog-spotlight {
        opacity: 1;
        animation: tlnProgIn 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.08s backwards;
    }

    :root:root .tln-programs-section.tln-prog--in .tln-prog-card {
        opacity: 1;
        animation: tlnProgIn 0.56s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }

    :root:root .tln-programs-section.tln-prog--in .tln-prog-card:nth-child(1) { animation-delay: 0.12s; }
    :root:root .tln-programs-section.tln-prog--in .tln-prog-card:nth-child(2) { animation-delay: 0.18s; }

    @keyframes tlnProgIn {
        from { opacity: 0; transform: translateY(22px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @media (prefers-reduced-motion: reduce) {
        :root:root .tln-programs-section.tln-prog--ready .tln-prog-header,
        :root:root .tln-programs-section.tln-prog--ready .tln-prog-spotlight,
        :root:root .tln-programs-section.tln-prog--ready .tln-prog-card {
            opacity: 1 !important;
            animation: none !important;
        }
        .tln-prog-spotlight,
        .tln-prog-card,
        .tln-prog-spotlight-media img,
        .tln-prog-card-media img {
            transition: none !important;
        }
    }

    /* =====================================================
       HOMEPAGE TABLET & MOBILE RESPONSIVENESS + COMPACT MOBILE BUTTONS
    ===================================================== */
    @media (max-width: 1199.98px) {
        body.tln-public-page .container {
            width: 100% !important;
            max-width: 1060px !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 24px !important;
            padding-right: 24px !important;
            box-sizing: border-box !important;
        }
    }

    @media (max-width: 991.98px) {
        body.tln-public-page .tln-programs-section {
            padding: 68px 0 76px;
        }

        .tln-prog-spotlight {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 16px;
        }

        .tln-prog-spotlight-body {
            padding: 4px 8px 8px;
        }

        .tln-prog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        :root:root .future-section .feature-grid {
            width: fit-content;
            max-width: 100%;
            margin-left: auto !important;
            margin-right: auto !important;
            justify-items: start !important;
            text-align: left;
        }

        :root:root .future-section .feature-item {
            width: 100%;
            justify-content: flex-start !important;
            text-align: left !important;
        }

        :root:root .future-section .feature-item i {
            flex-shrink: 0;
        }

        :root:root .future-section .feature-item span {
            text-align: left;
        }

        :root:root .future-section {
            padding: 56px 0 64px;
        }

        :root:root .future-section .future-images {
            min-height: 0 !important;
            height: auto !important;
            width: 100%;
            padding: 8px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        :root:root .future-section .image-box.main-image {
            position: relative !important;
            left: auto !important;
            top: auto !important;
            transform: none !important;
            width: min(400px, 100%) !important;
            max-width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin: 0 auto !important;
            border-radius: 22px;
            overflow: hidden;
            background: transparent !important;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
        }

        :root:root .future-section .image-box.main-image img {
            width: 100% !important;
            height: auto !important;
            display: block !important;
            object-fit: cover;
        }
    }

    @media (max-width: 900px) {
        body.tln-public-page .tln-journey-section {
            padding: 58px 0 66px;
        }

        .tln-jrn-shell {
            grid-template-columns: 1fr;
            gap: 24px;
            padding: 18px;
            border-radius: 22px;
        }

        .tln-jrn-stage {
            order: -1;
        }
    }

    @media (max-width: 767.98px) {
        body.tln-public-page .container {
            width: 100% !important;
            max-width: 100% !important;
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 16px !important;
            padding-right: 16px !important;
        }

        body.tln-public-page section {
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }

        /* Navbar mobile compact pills */
        body.tln-public-page .guest-membership-btn,
        body.tln-public-page .guest-login-btn {
            min-height: 36px !important;
            padding: 0 13px !important;
            font-size: 12px !important;
        }

        /* Center hero content & compact mobile pills */
        body.tln-public-page .network-hero {
            min-height: 410px;
            padding: 46px 0;
        }

        body.tln-public-page .network-hero-content {
            margin-left: auto !important;
            margin-right: auto !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            text-align: center;
        }

        body.tln-public-page .network-hero-eyebrow {
            margin-left: auto;
            margin-right: auto;
        }

        body.tln-public-page .network-hero-description {
            margin-left: auto;
            margin-right: auto;
            font-size: 13px;
        }

        body.tln-public-page .network-hero-actions {
            justify-content: center;
            gap: 10px;
        }

        body.tln-public-page .network-hero-primary-btn,
        body.tln-public-page .network-hero-secondary-btn {
            min-height: 40px !important;
            padding: 8px 18px !important;
            font-size: 12px !important;
        }

        /* Compact pill buttons inside sections on mobile (no giant walls!) */
        body.tln-public-page .portals .portal-card__btn {
            min-height: 38px !important;
            padding: 8px 18px !important;
            font-size: 12.5px !important;
        }

        body.tln-public-page .future-buttons {
            flex-direction: row !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 10px !important;
            width: 100%;
        }

        body.tln-public-page .future-buttons .btn-primary,
        body.tln-public-page .future-buttons a {
            width: auto !important;
            max-width: 100% !important;
            min-height: 40px !important;
            padding: 8px 18px !important;
            font-size: 12.5px !important;
        }

        .tln-jrn-step {
            padding: 13px 14px;
            gap: 11px;
            border-radius: 14px;
        }

        .tln-jrn-actions {
            justify-content: center;
        }

        :root:root .tln-journey-section .tln-jrn-cta,
        :root:root .tln-journey-section .tln-jrn-ghost {
            min-height: 40px !important;
            font-size: 13px !important;
        }

        :root:root .portals__intro,
        :root:root .home-benefits-head,
        :root:root .tln-jrn-header,
        :root:root .tln-prog-header {
            margin-left: auto !important;
            margin-right: auto !important;
            text-align: center !important;
        }

        :root:root .feature-grid {
            width: fit-content !important;
            max-width: 100% !important;
            margin-left: auto !important;
            margin-right: auto !important;
            justify-items: start !important;
        }

        /* Mobile FAQ centering */
        body.tln-public-page .faq-wrap {
            padding: 50px 16px;
            gap: 28px;
        }

        body.tln-public-page .faq-wrap > div:first-child {
            text-align: center;
        }

        body.tln-public-page .faq-wrap .desc {
            margin-left: auto;
            margin-right: auto;
        }

        /* Mobile TLN Programs Layout */
        body.tln-public-page .tln-programs-section {
            padding: 54px 0 64px;
        }

        :root:root .tln-programs-section .tln-prog-header {
            margin-bottom: 30px;
        }

        .tln-prog-spotlight {
            padding: 12px 12px 18px;
            border-radius: 20px;
            gap: 18px;
            margin-bottom: 18px;
        }

        .tln-prog-spotlight-media {
            border-radius: 14px;
        }

        .tln-prog-spotlight-body {
            padding: 2px 6px 4px;
        }

        .tln-prog-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .tln-prog-card {
            padding: 12px 12px 18px;
            border-radius: 20px;
        }

        .tln-prog-card-media {
            border-radius: 14px;
        }

        .tln-prog-card-body {
            padding: 16px 6px 2px;
        }

        :root:root .tln-programs-section .tln-prog-btn {
            min-height: 40px !important;
            padding: 7px 8px 7px 16px !important;
            font-size: 13px !important;
        }

        :root:root .tln-programs-section .tln-prog-link {
            min-height: 38px !important;
            padding: 7px 15px !important;
            font-size: 13px !important;
        }
    }

    @media (max-width: 430px) {
        body.tln-public-page .guest-membership-btn,
        body.tln-public-page .guest-login-btn {
            min-height: 34px !important;
            padding: 0 11px !important;
            font-size: 11.5px !important;
        }

        body.tln-public-page .network-hero-primary-btn,
        body.tln-public-page .network-hero-secondary-btn {
            min-height: 38px !important;
            padding: 7px 15px !important;
            font-size: 11.5px !important;
        }
    }

    @media (max-width: 374.98px) {
        body.tln-public-page .container {
            padding-left: 12px !important;
            padding-right: 12px !important;
        }

        .tln-jrn-shell {
            padding: 12px;
        }

        .tln-jrn-stage {
            padding: 10px;
        }
    }
</style>

<style>
    /* =========================================================
       WHY TECH LEADERS NETWORK — MODERN SAAS REDESIGN
       Framer & Linear inspired · Brand: #3376F2 / #7257E8 / #F7F9FD
    ========================================================= */
    .tl-feature-section {
        --tl-blue: #3376F2;
        --tl-purple: #7257E8;
        --tl-navy: #0F1E3D;
        --tl-muted: #5C6C87;
        --tl-surface: #F7F9FD;
        --tl-card: #FFFFFF;
        --tl-border: rgba(20, 38, 76, 0.08);
        --tl-gradient: linear-gradient(135deg, #3376F2 0%, #7257E8 100%);
        position: relative;
        padding: 96px 0 104px;
        background:
            radial-gradient(920px 440px at 8% -6%, rgba(51, 118, 242, 0.08), transparent 65%),
            radial-gradient(860px 440px at 94% 98%, rgba(114, 87, 232, 0.09), transparent 65%),
            linear-gradient(180deg, #F7F9FD 0%, #F4F7FC 52%, #F7F9FD 100%);
        overflow-x: clip;
        overflow-y: visible;
        isolation: isolate;
    }

    /* Subtle architectural dot grid */
    .tl-feature-section::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -2;
        pointer-events: none;
        background-image: radial-gradient(rgba(51, 118, 242, 0.14) 1px, transparent 1px);
        background-size: 28px 28px;
        mask-image: radial-gradient(ellipse 75% 70% at 50% 42%, #000 40%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 42%, #000 40%, transparent 100%);
        opacity: 0.55;
    }

    .tl-ambient-orbs {
        position: absolute;
        inset: 0;
        z-index: -1;
        overflow: hidden;
        pointer-events: none;
    }

    .tl-ambient-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(72px);
        will-change: transform;
        animation: tlOrbDrift 16s ease-in-out infinite alternate;
    }

    .tl-ambient-orb--one {
        width: 380px;
        height: 380px;
        top: -90px;
        left: -110px;
        background: rgba(51, 118, 242, 0.11);
    }

    .tl-ambient-orb--two {
        width: 420px;
        height: 420px;
        bottom: -120px;
        right: -110px;
        background: rgba(114, 87, 232, 0.11);
        animation-delay: -7s;
    }

    @keyframes tlOrbDrift {
        0%   { transform: translate3d(0, 0, 0) scale(1); }
        100% { transform: translate3d(28px, 20px, 0) scale(1.06); }
    }

    .tl-feature-section .tl-feature-container {
        width: 100%;
        max-width: 1180px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 24px;
        padding-right: 24px;
        box-sizing: border-box;
    }

    /* ---------- Section Header ---------- */
    .tl-feature-section .tl-feature-header {
        max-width: 780px;
        margin: 0 auto 52px;
        text-align: center;
    }

    .tl-feature-section .tl-feature-eyebrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin: 0 auto 16px;
        padding: 7px 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(51, 118, 242, 0.18);
        box-shadow: 0 6px 20px -6px rgba(51, 118, 242, 0.16);
        backdrop-filter: blur(8px);
        color: var(--tl-blue);
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .tl-eyebrow-pulse {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--tl-gradient);
        box-shadow: 0 0 0 4px rgba(51, 118, 242, 0.16);
        flex-shrink: 0;
        animation: tlPulseGlow 2.4s ease-in-out infinite;
    }

    @keyframes tlPulseGlow {
        0%, 100% { box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.18); }
        50%      { box-shadow: 0 0 0 7px rgba(114, 87, 232, 0.06); }
    }

    .tl-feature-section .tl-feature-header h2 {
        margin: 0 0 14px;
        color: var(--tl-navy);
        font-family: 'Poppins', sans-serif;
        font-size: clamp(28px, 3.2vw, 40px);
        font-weight: 600;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .tl-feature-section .tl-feature-header h2 span {
        background: linear-gradient(120deg, #3376F2 0%, #7257E8 55%, #3376F2 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        white-space: nowrap;
        animation: tlGradientFlow 7s ease-in-out infinite;
    }

    @keyframes tlGradientFlow {
        0%, 100% { background-position: 0% 50%; }
        50%      { background-position: 100% 50%; }
    }

    .tl-feature-section .tl-feature-header p {
        max-width: 560px;
        margin: 0 auto;
        color: var(--tl-muted);
        font-family: 'Inter', sans-serif;
        font-size: 15.5px;
        font-weight: 400;
        line-height: 1.68;
    }

    /* ---------- Three-Column Feature Grid ---------- */
    .tl-feature-section .tl-feature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px;
        max-width: none;
        margin: 0 auto;
        align-items: stretch;
    }

    .tl-feature-section .tl-feature-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 0;
        padding: 12px 12px 24px;
        border-radius: 24px;
        background: var(--tl-card);
        border: 1px solid var(--tl-border);
        box-shadow:
            0 1px 2px rgba(15, 30, 61, 0.03),
            0 14px 36px -14px rgba(15, 30, 61, 0.09);
        overflow: hidden;
        transition:
            transform 0.4s cubic-bezier(0.22, 1, 0.36, 1),
            box-shadow 0.4s cubic-bezier(0.22, 1, 0.36, 1),
            border-color 0.35s ease;
    }

    /* Gradient halo border on hover */
    .tl-feature-section .tl-feature-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 0;
        background: var(--tl-accent-grad, var(--tl-gradient));
        opacity: 0;
        transform: scaleX(0.45);
        transition: opacity 0.35s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        z-index: 3;
    }

    .tl-feature-section .tl-feature-card.tl-feature-blue {
        --tl-accent-grad: linear-gradient(90deg, #3376F2, #5A93FA);
        --tl-accent-tint: rgba(51, 118, 242, 0.09);
        --tl-accent-color: #3376F2;
    }

    .tl-feature-section .tl-feature-card.tl-feature-green {
        --tl-accent-grad: linear-gradient(90deg, #3376F2, #7257E8);
        --tl-accent-tint: rgba(92, 102, 236, 0.09);
        --tl-accent-color: #5464EC;
    }

    .tl-feature-section .tl-feature-card.tl-feature-pink {
        --tl-accent-grad: linear-gradient(90deg, #7257E8, #3376F2);
        --tl-accent-tint: rgba(114, 87, 232, 0.09);
        --tl-accent-color: #7257E8;
    }

    .tl-feature-section .tl-feature-card:hover {
        transform: translateY(-7px);
        border-color: rgba(51, 118, 242, 0.24);
        box-shadow:
            0 24px 48px -16px rgba(51, 118, 242, 0.16),
            0 12px 24px -12px rgba(114, 87, 232, 0.12);
    }

    .tl-feature-section .tl-feature-card:hover::before {
        opacity: 1;
        transform: scaleX(1);
    }

    /* Card Image Media Stage */
    .tl-card-media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 17px;
        overflow: hidden;
        background: #EEF3FC;
        border: 1px solid rgba(20, 38, 76, 0.05);
    }

    .tl-card-media img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tl-feature-card:hover .tl-card-media img {
        transform: scale(1.06);
    }

    .tl-card-media::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 30, 61, 0.12) 0%, rgba(15, 30, 61, 0) 45%, rgba(15, 30, 61, 0.22) 100%);
        pointer-events: none;
    }

    .tl-card-media-top {
        position: absolute;
        top: 12px;
        left: 12px;
        right: 12px;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: space-between;
        pointer-events: none;
    }

    .tl-feature-section .tl-card-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.8);
        color: var(--tl-accent-color);
        font-size: 16px;
        box-shadow: 0 8px 20px rgba(15, 30, 61, 0.12);
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), background 0.3s ease, color 0.3s ease;
    }

    .tl-feature-card:hover .tl-card-icon {
        transform: translateY(-2px) scale(1.06);
        background: var(--tl-accent-grad);
        color: #ffffff;
        border-color: transparent;
    }

    .tl-feature-section .tl-card-number {
        padding: 5px 11px;
        border-radius: 999px;
        background: rgba(15, 30, 61, 0.65);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        line-height: 1;
    }

    .tl-media-chip {
        position: absolute;
        left: 12px;
        bottom: 12px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.93);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 8px 20px rgba(15, 30, 61, 0.12);
        color: var(--tl-navy);
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.2;
        transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tl-feature-card:hover .tl-media-chip {
        transform: translateY(-2px);
    }

    .tl-chip-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--tl-accent-grad);
        flex-shrink: 0;
    }

    /* Card Content Body */
    .tl-card-body-inner {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        padding: 20px 12px 0;
    }

    .tl-feature-section .tl-card-content h3 {
        margin: 0 0 10px;
        color: var(--tl-navy);
        font-family: 'Poppins', sans-serif;
        font-size: 20px;
        font-weight: 700;
        line-height: 1.28;
        letter-spacing: -0.015em;
    }

    .tl-feature-section .tl-card-content h3 span {
        background: var(--tl-accent-grad);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .tl-feature-section .tl-card-content p {
        max-width: none;
        margin: 0 0 18px;
        color: var(--tl-muted);
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.65;
    }

    /* Small Visual Highlights Row */
    .tl-card-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: auto;
        padding-top: 16px;
        border-top: 1px solid rgba(20, 38, 76, 0.06);
    }

    .tl-highlight-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 8px;
        background: var(--tl-surface);
        border: 1px solid rgba(51, 118, 242, 0.11);
        color: #364B70;
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.25;
        transition: border-color 0.25s ease, background 0.25s ease;
    }

    .tl-highlight-tag i {
        color: var(--tl-accent-color);
        font-size: 11px;
    }

    .tl-feature-card:hover .tl-highlight-tag {
        background: var(--tl-accent-tint);
        border-color: rgba(51, 118, 242, 0.2);
    }

    /* =========================================================
       YOUR PROGRESS — TRACK YOUR GROWTH SHOWCASE
    ========================================================= */
    .tl-feature-section .tl-growth-card {
        position: relative;
        max-width: none;
        min-height: 0;
        margin: 28px auto 0;
        padding: 36px 40px;
        display: grid;
        grid-template-columns: 1.06fr 0.94fr;
        align-items: center;
        gap: 44px;
        border-radius: 28px;
        background: linear-gradient(135deg, #FFFFFF 0%, #F6F9FF 55%, #F5F2FF 100%);
        border: 1px solid rgba(114, 87, 232, 0.16);
        box-shadow:
            0 20px 52px -20px rgba(51, 118, 242, 0.16),
            0 8px 24px -10px rgba(15, 30, 61, 0.06);
        overflow: hidden;
    }

    .tl-feature-section .tl-growth-card::before {
        content: "";
        position: absolute;
        width: 360px;
        height: 360px;
        right: -120px;
        top: -120px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(114, 87, 232, 0.14) 0%, rgba(51, 118, 242, 0.04) 55%, transparent 72%);
        pointer-events: none;
    }

    .tl-feature-section .tl-growth-card::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        left: -90px;
        bottom: -110px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(51, 118, 242, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .tl-growth-content {
        position: relative;
        z-index: 2;
    }

    .tl-growth-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        padding: 6px 14px 6px 7px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(114, 87, 232, 0.18);
        box-shadow: 0 4px 14px rgba(114, 87, 232, 0.08);
    }

    .tl-feature-section .tl-growth-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--tl-gradient);
        color: #FFFFFF;
        font-size: 13px;
        box-shadow: 0 4px 12px rgba(51, 118, 242, 0.25);
        flex-shrink: 0;
    }

    .tl-feature-section .tl-growth-label {
        margin: 0;
        color: var(--tl-purple);
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.14em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .tl-growth-content h3 {
        margin: 0 0 10px;
        color: var(--tl-navy);
        font-family: 'Poppins', sans-serif;
        font-size: clamp(24px, 2.4vw, 31px);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
    }

    .tl-growth-content h3 span {
        background: var(--tl-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .tl-growth-content > p {
        max-width: 500px;
        margin: 0 0 24px;
        color: var(--tl-muted);
        font-family: 'Inter', sans-serif;
        font-size: 14.5px;
        font-weight: 400;
        line-height: 1.65;
    }

    /* Animated Progress Milestone Rows */
    .tl-feature-section .tl-growth-progress {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 0;
        border: 0;
        margin-bottom: 26px;
    }

    .tl-feature-section .tl-progress-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 13px 16px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(51, 118, 242, 0.11);
        box-shadow: 0 4px 16px -6px rgba(15, 30, 61, 0.06);
        transition: transform 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
    }

    .tl-feature-section .tl-progress-item:hover {
        transform: translateX(4px);
        background: #FFFFFF;
        border-color: rgba(114, 87, 232, 0.28);
        box-shadow: 0 10px 24px -10px rgba(51, 118, 242, 0.18);
    }

    .tl-feature-section .tl-progress-number {
        width: 36px;
        height: 36px;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: linear-gradient(135deg, rgba(51, 118, 242, 0.12), rgba(114, 87, 232, 0.14));
        color: var(--tl-purple);
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
        transition: background 0.3s ease, color 0.3s ease;
    }

    .tl-feature-section .tl-progress-item:hover .tl-progress-number {
        background: var(--tl-gradient);
        color: #FFFFFF;
    }

    .tl-feature-section .tl-progress-info {
        flex: 1 1 auto;
        min-width: 0;
    }

    .tl-feature-section .tl-progress-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 8px;
    }

    .tl-progress-title-wrap {
        display: flex;
        align-items: baseline;
        gap: 8px;
        min-width: 0;
        flex-wrap: wrap;
    }

    .tl-feature-section .tl-progress-head span.tl-progress-name {
        color: var(--tl-navy);
        font-family: 'Poppins', sans-serif;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.25;
    }

    .tl-feature-section .tl-progress-head span.tl-progress-sub {
        color: #7A89A3;
        font-family: 'Inter', sans-serif;
        font-size: 11.5px;
        font-weight: 500;
        line-height: 1.25;
    }

    .tl-feature-section .tl-progress-head strong.tl-progress-pct {
        padding: 3px 10px;
        border-radius: 999px;
        background: rgba(51, 118, 242, 0.1);
        color: var(--tl-blue);
        font-family: 'Poppins', sans-serif;
        font-size: 12.5px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        line-height: 1.3;
        flex-shrink: 0;
    }

    .tl-feature-section .tl-progress-bar {
        position: relative;
        height: 8px;
        border-radius: 999px;
        background: #E8EFFC;
        overflow: hidden;
    }

    .tl-feature-section .tl-progress-bar span {
        display: block;
        height: 100%;
        width: var(--tl-target-width, 0%);
        border-radius: 999px;
        background: linear-gradient(90deg, #3376F2 0%, #5866ED 52%, #7257E8 100%);
        position: relative;
        transition: width 1.15s cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* Animated bar starts at 0% with no downward flicker when JS marks section anim-ready */
    .tl-feature-section.tl-anim-ready:not(.tl-growth-in) .tl-progress-bar span {
        width: 0% !important;
        transition: none !important;
    }

    .tl-progress-bar span::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.38) 50%, transparent 100%);
        transform: translateX(-100%);
        animation: tlBarShine 3.2s ease-in-out infinite;
    }

    @keyframes tlBarShine {
        0%   { transform: translateX(-100%); }
        45%, 100% { transform: translateX(120%); }
    }

    /* Bottom status highlight */
    .tl-growth-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .tl-growth-meta-note {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.88);
        border: 1px solid rgba(16, 185, 129, 0.22);
        color: var(--tl-navy);
        font-family: 'Inter', sans-serif;
        font-size: 12.5px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(15, 30, 61, 0.04);
    }

    .tl-growth-meta-note i {
        color: #10B981;
        font-size: 13px;
    }

    /* Right Side: Career Growth Visual Stage */
    .tl-growth-visual {
        position: relative;
        z-index: 2;
    }

    .tl-growth-stage {
        position: relative;
        border-radius: 22px;
        padding: 12px;
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid rgba(51, 118, 242, 0.15);
        box-shadow:
            0 24px 48px -18px rgba(15, 30, 61, 0.14),
            0 0 0 1px rgba(255, 255, 255, 0.6) inset;
    }

    .tl-growth-img-wrap {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        aspect-ratio: 4 / 3;
        background: #EDF3FD;
    }

    .tl-growth-img-wrap img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tl-growth-card:hover .tl-growth-img-wrap img {
        transform: scale(1.04);
    }

    /* Subtle floating glass insight cards on the visual */
    .tl-float-card {
        position: absolute;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(51, 118, 242, 0.16);
        box-shadow: 0 14px 32px -8px rgba(15, 30, 61, 0.16);
        animation: tlFloatSoft 5.5s ease-in-out infinite;
    }

    .tl-float-card--top {
        top: 22px;
        left: 22px;
    }

    .tl-float-card--bottom {
        right: 22px;
        bottom: 22px;
        animation-delay: -2.6s;
    }

    @keyframes tlFloatSoft {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-6px); }
    }

    .tl-float-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(51, 118, 242, 0.14), rgba(114, 87, 232, 0.16));
        color: var(--tl-blue);
        font-size: 14px;
        flex-shrink: 0;
    }

    .tl-float-badge {
        padding: 5px 9px;
        border-radius: 9px;
        background: var(--tl-gradient);
        color: #FFFFFF;
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.1;
        flex-shrink: 0;
    }

    .tl-float-card > div > strong {
        display: block;
        color: var(--tl-navy);
        font-family: 'Poppins', sans-serif;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.25;
    }

    .tl-float-card > div > span {
        display: block;
        color: var(--tl-muted);
        font-family: 'Inter', sans-serif;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.25;
    }

    /* ---------- Scroll-Reveal Progressive Enhancement ---------- */
    .tl-feature-section.tl-anim-ready .tl-reveal-el {
        opacity: 0;
        transform: translateY(28px);
    }

    .tl-feature-section.tl-anim-ready .tl-reveal-el.tl-in-view {
        opacity: 1;
        transform: translateY(0);
        transition:
            opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1),
            transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .tl-feature-section.tl-anim-ready .tl-feature-card:nth-child(2).tl-reveal-el { transition-delay: 0.1s; }
    .tl-feature-section.tl-anim-ready .tl-feature-card:nth-child(3).tl-reveal-el { transition-delay: 0.2s; }

    /* =========================================================
       RESPONSIVE BREAKPOINTS
       Desktop (1280-1920), Tablet (600-1024), Mobile (320-430)
    ========================================================= */
    @media (max-width: 1199.98px) {
        .tl-feature-section .tl-growth-card {
            gap: 32px;
            padding: 32px;
        }
    }

    @media (max-width: 991.98px) {
        .tl-feature-section {
            padding: 72px 0 80px;
        }

        .tl-feature-section .tl-feature-header {
            margin-bottom: 40px;
        }

        .tl-feature-section .tl-feature-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .tl-feature-section .tl-feature-card:last-child {
            grid-column: 1 / -1;
            width: 100%;
            max-width: calc(50% - 10px);
            justify-self: center;
        }

        .tl-feature-section .tl-growth-card {
            grid-template-columns: 1fr;
            gap: 28px;
            padding: 28px;
        }

        .tl-growth-visual {
            max-width: 560px;
            width: 100%;
            margin: 0 auto;
        }
    }

    @media (max-width: 639.98px) {
        .tl-feature-section {
            padding: 58px 0 66px;
        }

        .tl-feature-section .tl-feature-container {
            padding-left: 16px;
            padding-right: 16px;
        }

        .tl-feature-section .tl-feature-header h2 span {
            white-space: normal;
        }

        .tl-feature-section .tl-feature-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .tl-feature-section .tl-feature-grid {
            grid-template-columns: 1fr;
            max-width: 460px;
            gap: 18px;
        }

        .tl-feature-section .tl-feature-card:last-child {
            grid-column: auto;
            max-width: 100%;
        }

        .tl-feature-section .tl-feature-card {
            padding: 10px 10px 20px;
            border-radius: 20px;
            text-align: center;
        }

        .tl-card-body-inner {
            padding: 18px 10px 0;
            align-items: center;
        }

        .tl-feature-section .tl-card-content h3,
        .tl-feature-section .tl-card-content p {
            text-align: center;
        }

        .tl-card-highlights {
            width: 100%;
            justify-content: center;
        }

        .tl-feature-section .tl-growth-card {
            max-width: 460px;
            margin-top: 22px;
            padding: 22px 18px;
            border-radius: 22px;
            gap: 24px;
        }

        .tl-growth-content {
            text-align: center;
        }

        .tl-growth-eyebrow {
            margin-left: auto;
            margin-right: auto;
        }

        .tl-growth-content > p {
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 20px;
        }

        .tl-feature-section .tl-progress-item {
            text-align: left;
            padding: 12px 13px;
            gap: 11px;
        }

        .tl-growth-actions {
            justify-content: center;
            flex-direction: column;
            gap: 10px;
        }

        .tl-growth-stage {
            padding: 8px;
            border-radius: 18px;
        }

        .tl-growth-img-wrap {
            border-radius: 13px;
        }

        .tl-float-card {
            padding: 7px 10px;
            gap: 8px;
            border-radius: 11px;
        }

        .tl-float-card--top {
            top: 12px;
            left: 12px;
        }

        .tl-float-card--bottom {
            right: 12px;
            bottom: 12px;
        }

        .tl-float-icon {
            width: 28px;
            height: 28px;
            font-size: 12px;
        }

        .tl-float-card > div > strong { font-size: 11px; }
        .tl-float-card > div > span   { font-size: 10px; }
    }

    @media (max-width: 374.98px) {
        .tl-feature-section .tl-feature-container {
            padding-left: 12px;
            padding-right: 12px;
        }
        .tl-feature-section .tl-feature-header h2 {
            font-size: 25px;
        }

        .tl-feature-section .tl-feature-eyebrow {
            font-size: 10.5px;
            letter-spacing: 0.1em;
            padding: 6px 12px;
        }

        .tl-feature-section .tl-growth-card {
            padding: 18px 14px;
        }

        .tl-feature-section .tl-progress-head span.tl-progress-sub {
            display: none;
        }

        .tl-float-card--top {
            display: none;
        }
    }

    /* ---------- Reduced Motion Accessibility ---------- */
    @media (prefers-reduced-motion: reduce) {
        .tl-ambient-orb,
        .tl-eyebrow-pulse,
        .tl-feature-section .tl-feature-header h2 span,
        .tl-progress-bar span::after,
        .tl-float-card {
            animation: none !important;
        }

        .tl-feature-section.tl-anim-ready .tl-reveal-el {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }

        .tl-feature-section.tl-anim-ready:not(.tl-growth-in) .tl-progress-bar span {
            width: var(--tl-target-width, 0%) !important;
        }

        .tl-feature-section .tl-progress-bar span,
        .tl-feature-section .tl-feature-card,
        .tl-card-media img,
        .tl-growth-img-wrap img {
            transition: none !important;
        }
    }
</style>

<section class="tl-feature-section" id="why-tech-leaders">

    <div class="tl-ambient-orbs" aria-hidden="true">
        <div class="tl-ambient-orb tl-ambient-orb--one"></div>
        <div class="tl-ambient-orb tl-ambient-orb--two"></div>
    </div>

    <div class="container tl-feature-container">

        <div class="tl-feature-header tl-reveal-el">
            <div class="tl-feature-eyebrow">
                <span class="tl-eyebrow-pulse" aria-hidden="true"></span>
                WHY TECH LEADERS NETWORK
            </div>
            <h2>Everything You Need to <span>Move Forward</span></h2>
            <p>
                Built for real people navigating real careers —
                not one-size-fits-all job boards.
            </p>
        </div>

        <div class="tl-feature-grid">

            <!-- FAST MATCHING -->
            <article class="tl-feature-card tl-feature-blue tl-reveal-el">
                <div class="tl-card-media">
                    <img src="{{ asset('assets/img/feature-fast-matching.webp') }}"
                         alt="Tech professional discovering smart opportunity matches"
                         loading="lazy" decoding="async" width="960" height="536">
                    <div class="tl-card-media-top">
                        <div class="tl-card-icon"><i class="fa-solid fa-bolt" aria-hidden="true"></i></div>
                        <span class="tl-card-number">01</span>
                    </div>
                    <span class="tl-media-chip">
                        <span class="tl-chip-dot" aria-hidden="true"></span>
                        Smart Role Matching
                    </span>
                </div>

                <div class="tl-card-body-inner">
                    <div class="tl-card-content">
                        <h3>Fast <span>Matching</span></h3>
                        <p>
                            Smart algorithms connect you to the right
                            opportunity in minutes, not weeks — no endless
                            scrolling through irrelevant listings.
                        </p>
                    </div>

                    <div class="tl-card-highlights">
                        <span class="tl-highlight-tag"><i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> Curated Fit</span>
                        <span class="tl-highlight-tag"><i class="fa-regular fa-clock" aria-hidden="true"></i> Minutes, Not Weeks</span>
                    </div>
                </div>
            </article>

            <!-- VERIFIED & SECURE -->
            <article class="tl-feature-card tl-feature-green tl-reveal-el">
                <div class="tl-card-media">
                    <img src="{{ asset('assets/img/feature-verified-secure-v2.webp') }}"
                         alt="IT professionals collaborating securely with verified digital trust shield"
                         loading="lazy" decoding="async" width="960" height="536">
                    <div class="tl-card-media-top">
                        <div class="tl-card-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
                        <span class="tl-card-number">02</span>
                    </div>
                    <span class="tl-media-chip">
                        <span class="tl-chip-dot" aria-hidden="true"></span>
                        Verified &amp; Protected
                    </span>
                </div>

                <div class="tl-card-body-inner">
                    <div class="tl-card-content">
                        <h3>Verified &amp; <span>Secure</span></h3>
                        <p>Every profile and payment is verified for safe, confident hiring.</p>
                    </div>

                    <div class="tl-card-highlights">
                        <span class="tl-highlight-tag"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Verified Profiles</span>
                        <span class="tl-highlight-tag"><i class="fa-solid fa-lock" aria-hidden="true"></i> Safe Payments</span>
                    </div>
                </div>
            </article>

            <!-- GLOBAL REACH -->
            <article class="tl-feature-card tl-feature-pink tl-reveal-el">
                <div class="tl-card-media">
                    <img src="{{ asset('assets/img/feature-global-reach.webp') }}"
                         alt="International tech professionals collaborating globally"
                         loading="lazy" decoding="async" width="960" height="536">
                    <div class="tl-card-media-top">
                        <div class="tl-card-icon"><i class="fa-solid fa-globe" aria-hidden="true"></i></div>
                        <span class="tl-card-number">03</span>
                    </div>
                    <span class="tl-media-chip">
                        <span class="tl-chip-dot" aria-hidden="true"></span>
                        Worldwide Ecosystem
                    </span>
                </div>

                <div class="tl-card-body-inner">
                    <div class="tl-card-content">
                        <h3>Global <span>Reach</span></h3>
                        <p>Access talent, mentors, and investors from anywhere in the world.</p>
                    </div>

                    <div class="tl-card-highlights">
                        <span class="tl-highlight-tag"><i class="fa-solid fa-earth-americas" aria-hidden="true"></i> Global Talent</span>
                        <span class="tl-highlight-tag"><i class="fa-solid fa-network-wired" aria-hidden="true"></i> Mentors &amp; Investors</span>
                    </div>
                </div>
            </article>

        </div>

        <!-- GROWTH FEATURE -->
        <div class="tl-growth-card tl-reveal-el">

            <div class="tl-growth-content">

                <div class="tl-growth-eyebrow">
                    <span class="tl-growth-icon"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i></span>
                    <span class="tl-growth-label">YOUR PROGRESS</span>
                </div>

                <h3>Track Your <span>Growth</span></h3>

                <p>
                    Dashboards and insights help you measure
                    progress across every portal you use, from
                    applications sent to earnings tracked.
                </p>

                <div class="tl-growth-progress">

                    <div class="tl-progress-item">
                        <div class="tl-progress-number">01</div>
                        <div class="tl-progress-info">
                            <div class="tl-progress-head">
                                <div class="tl-progress-title-wrap">
                                    <span class="tl-progress-name">Career</span>
                                    <span class="tl-progress-sub">Applications &amp; milestones</span>
                                </div>
                                <strong class="tl-progress-pct" data-target="85">85%</strong>
                            </div>
                            <div class="tl-progress-bar" role="progressbar" aria-label="Career progress" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100">
                                <span style="--tl-target-width: 85%;"></span>
                            </div>
                        </div>
                    </div>

                    <div class="tl-progress-item">
                        <div class="tl-progress-number">02</div>
                        <div class="tl-progress-info">
                            <div class="tl-progress-head">
                                <div class="tl-progress-title-wrap">
                                    <span class="tl-progress-name">Skills</span>
                                    <span class="tl-progress-sub">Courses &amp; certifications</span>
                                </div>
                                <strong class="tl-progress-pct" data-target="70">70%</strong>
                            </div>
                            <div class="tl-progress-bar" role="progressbar" aria-label="Skills progress" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100">
                                <span style="--tl-target-width: 70%;"></span>
                            </div>
                        </div>
                    </div>

                    <div class="tl-progress-item">
                        <div class="tl-progress-number">03</div>
                        <div class="tl-progress-info">
                            <div class="tl-progress-head">
                                <div class="tl-progress-title-wrap">
                                    <span class="tl-progress-name">Growth</span>
                                    <span class="tl-progress-sub">Mentorship &amp; earnings</span>
                                </div>
                                <strong class="tl-progress-pct" data-target="92">92%</strong>
                            </div>
                            <div class="tl-progress-bar" role="progressbar" aria-label="Growth progress" aria-valuenow="92" aria-valuemin="0" aria-valuemax="100">
                                <span style="--tl-target-width: 92%;"></span>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="tl-growth-actions">
                    <span class="tl-growth-meta-note">
                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        Unified cross-portal insights
                    </span>
                </div>

            </div>

            <div class="tl-growth-visual">
                <div class="tl-growth-stage">
                    <div class="tl-growth-img-wrap">
                        <img src="{{ asset('assets/img/feature-track-growth-v2.webp') }}"
                             alt="IT professionals tracking career analytics and upward growth trajectory on laptop"
                             loading="lazy" decoding="async" width="1040" height="777">
                    </div>

                    <div class="tl-float-card tl-float-card--top">
                        <span class="tl-float-icon"><i class="fa-solid fa-arrow-trend-up" aria-hidden="true"></i></span>
                        <div>
                            <strong>Career Velocity</strong>
                            <span>Every portal tracked</span>
                        </div>
                    </div>

                    <div class="tl-float-card tl-float-card--bottom">
                        <span class="tl-float-badge">92%</span>
                        <div>
                            <strong>Growth Score</strong>
                            <span>Skills &amp; earnings up</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     TLN ECOSYSTEM PROGRAMS SECTION
========================================================= -->
<section class="tln-programs-section" id="ecosystem-programs">

    <div class="container tln-prog-inner">

        <div class="tln-prog-header">
            <span class="tln-prog-eyebrow">
                <span class="tln-prog-eyebrow-dot" aria-hidden="true"></span>
                TLN COMMUNITY INITIATIVES
            </span>
            <h2 class="tln-prog-heading">
                Structured Programs Built to
                <span>Accelerate Your Journey</span>
            </h2>
            <p class="tln-prog-subtext">
                Beyond individual portals, Tech Leaders Network runs active programs
                that bring students, professionals, startups, and enterprises together
                for real-world outcomes.
            </p>
        </div>

        <div class="tln-prog-shell">

            <!-- FEATURED SPOTLIGHT PROGRAM (MENTOR-CREATED) -->
            <article class="tln-prog-spotlight">
                <div class="tln-prog-spotlight-media">
                    <img src="{{ asset('assets/img/tln-program-summits.webp') }}"
                         alt="Tech Leaders Network mentor-created trainings, sessions, workshops, and webinars hub"
                         loading="lazy" decoding="async" width="1200" height="800">
                </div>

                <div class="tln-prog-spotlight-body">
                    <span class="tln-prog-tag">
                        <i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i>
                        MENTOR-LED LEARNING HUB
                    </span>
                    <h3>Trainings, Sessions, Workshops &amp; Webinars by Mentors</h3>
                    <p class="tln-prog-copy">
                        All trainings, mentorship sessions, interactive workshops, and live webinars
                        on TLN are created directly by experienced technology mentors to build
                        real-world engineering and leadership readiness.
                    </p>
                    <ul class="tln-prog-bullets">
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Structured skill trainings &amp; interactive workshops</li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Live technical webinars &amp; expert Q&amp;A sessions</li>
                        <li><i class="fa-solid fa-check" aria-hidden="true"></i> Guided 1:1 and cohort coaching created by mentors</li>
                    </ul>
                    <a href="{{ route('members') }}" class="tln-prog-btn">
                        Explore Member Guide
                        <span><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                    </a>
                </div>
            </article>

            <!-- TWO PROGRAM CARDS -->
            <div class="tln-prog-grid">

                <article class="tln-prog-card">
                    <div class="tln-prog-card-media">
                        <img src="{{ asset('assets/img/tln-program-pathways.webp') }}"
                             alt="Tech Leaders Network employer-posted job openings and internships hub visual"
                             loading="lazy" decoding="async" width="1200" height="800">
                    </div>

                    <div class="tln-prog-card-body">
                        <span class="tln-prog-tag tln-prog-tag--indigo">
                            <i class="fa-solid fa-briefcase" aria-hidden="true"></i>
                            EMPLOYER CAREERS &amp; INTERNSHIPS
                        </span>
                        <h3>Employer-Posted Jobs &amp; Internship Openings</h3>
                        <p class="tln-prog-copy">
                            All job openings and structured internships on TLN are published directly
                            by verified employers — connecting candidates straight to active hiring
                            engineering teams.
                        </p>
                        <div class="tln-prog-points">
                            <span class="tln-prog-point"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Employer Job Postings</span>
                            <span class="tln-prog-point"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Employer Internships</span>
                        </div>
                        <a href="{{ route('membership') }}" class="tln-prog-link">
                            Explore Career Tracks
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

                <article class="tln-prog-card tln-prog-card--teal">
                    <div class="tln-prog-card-media">
                        <img src="{{ asset('assets/img/tln-program-ventures.webp') }}"
                             alt="Tech Leaders Network founder pitch rooms and team project collaboration visual"
                             loading="lazy" decoding="async" width="1200" height="800">
                    </div>

                    <div class="tln-prog-card-body">
                        <span class="tln-prog-tag tln-prog-tag--teal">
                            <i class="fa-solid fa-handshake" aria-hidden="true"></i>
                            VENTURES &amp; TEAMS
                        </span>
                        <h3>Founder Showcases &amp; Project Collaboration</h3>
                        <p class="tln-prog-copy">
                            Connect vetted startup founders with angel backers while helping IT
                            employers assemble specialist teams around milestone-scoped briefs.
                        </p>
                        <div class="tln-prog-points">
                            <span class="tln-prog-point"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Venture Deal Rooms</span>
                            <span class="tln-prog-point"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Verified Hiring Teams</span>
                        </div>
                        <a href="{{ route('about') }}" class="tln-prog-link">
                            Learn About TLN
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     FAQ
========================================================= -->
<section class="faq-wrap">
    <div>
        <p style="color: #3376F2;">Everything you need to know</p>
        <h2 class="faq-heading">Frequently asked<br><span>questions</span></h2>
        <p class="desc">Answers to the most common questions about using Tech Leaders Network — whatever portal you're coming
            from. Browse by topic below, or reach out to our support team if you can't find what you need.</p>
    </div>

    <div class="accordion" id="accordion">

        <div class="item open" data-index="0">
            <div class="item-header">
                <span>How do I create an account on Tech Leaders Network?</span>
                <div class="icon-btn"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9" /></svg></div>
            </div>
            <div class="item-body">
                <p>Click "Membership" on the homepage, choose the portal that matches you (Employer, Employee, Student,
                    Freelancer, Investor or Mentor), and fill in your details to get started in minutes</p>
            </div>
        </div>

        <div class="item" data-index="1">
            <div class="item-header">
                <span>Is my personal data safe on Tech Leaders Network?</span>
                <div class="icon-btn"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9" /></svg></div>
            </div>
            <div class="item-body">
                <p>Yes. We use industry-standard encryption and never sell your personal data to third parties.</p>
            </div>
        </div>

        <div class="item" data-index="2">
            <div class="item-header">
                <span>Can I switch between portals later?</span>
                <div class="icon-btn"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9" /></svg></div>
            </div>
            <div class="item-body">
                <p>Yes. Your account isn't locked to a single portal — you can access multiple portals (for example,
                    Freelancer and Investor) from the same login.</p>
            </div>
        </div>

        <div class="item" data-index="3">
            <div class="item-header">
                <span>Who can I contact for support?</span>
                <div class="icon-btn"><svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9" /></svg></div>
            </div>
            <div class="item-body">
                <p>You can reach our support team anytime through the contact form linked in the footer, or email us
                    directly and we'll get back to you within 24 hours.</p>
            </div>
        </div>

    </div>
</section>


<!-- =========================================================
     CTA SECTION — PREMIUM SAAS SPLIT REDESIGN
========================================================= -->
<style>
    body.tln-public-page .cta-banner-section {
        position: relative;
        padding: 72px 0 88px;
        background: linear-gradient(180deg, #f7faff 0%, #eef4fd 100%);
        overflow-x: clip;
        overflow-y: visible;
    }

    body.tln-public-page .cta-banner-section .container {
        width: 100%;
        max-width: 1160px !important;
        margin-left: auto;
        margin-right: auto;
        padding-left: 24px;
        padding-right: 24px;
        box-sizing: border-box;
    }

    :root:root body.tln-public-page .cta-banner-section .cta-banner {
        position: relative;
        display: grid;
        grid-template-columns: 1.12fr 0.94fr;
        align-items: center;
        gap: 44px;
        min-height: 0;
        padding: 50px 52px;
        border-radius: 30px;
        background: linear-gradient(130deg, #0b1c44 0%, #1d44a8 44%, #3376f2 76%, #6d52e8 100%);
        background-size: 185% 185%;
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow:
            0 28px 64px -20px rgba(15, 34, 82, 0.44),
            0 1px 0 rgba(255, 255, 255, 0.18) inset;
        overflow: hidden;
        isolation: isolate;
        animation: ctaGradientShift 14s ease infinite;
    }

    @keyframes ctaGradientShift {
        0%, 100% { background-position: 0% 50%; }
        50%      { background-position: 100% 50%; }
    }

    /* Architectural dot matrix & radial glows inside CTA card */
    :root:root body.tln-public-page .cta-banner-section .cta-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1px, transparent 1px);
        background-size: 24px 24px;
        mask-image: radial-gradient(ellipse 85% 85% at 75% 45%, #000 35%, transparent 100%);
        -webkit-mask-image: radial-gradient(ellipse 85% 85% at 75% 45%, #000 35%, transparent 100%);
        opacity: 0.55;
    }

    .cta-decor {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .cta-decor-orb {
        position: absolute;
        border-radius: 50%;
    }

    .cta-decor-orb--one {
        width: 340px;
        height: 340px;
        top: -140px;
        left: -90px;
        background: radial-gradient(circle, rgba(96, 165, 250, 0.34) 0%, transparent 70%);
    }

    .cta-decor-orb--two {
        width: 380px;
        height: 380px;
        bottom: -150px;
        right: -80px;
        background: radial-gradient(circle, rgba(167, 139, 250, 0.32) 0%, transparent 70%);
    }

    .cta-decor-ring {
        position: absolute;
        width: 440px;
        height: 440px;
        right: -110px;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        border: 1px dashed rgba(255, 255, 255, 0.16);
    }

    /* Left Text Column */
    :root:root body.tln-public-page .cta-banner-section .cta-banner-content {
        position: relative;
        z-index: 2;
        max-width: 100%;
        text-align: left;
    }

    :root:root body.tln-public-page .cta-banner-section .cta-banner-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 18px;
        padding: 7px 16px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #e0edff !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        letter-spacing: 0.14em !important;
        text-transform: uppercase;
        line-height: 1.2 !important;
    }

    .cta-eyebrow-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #5eead4;
        box-shadow: 0 0 0 4px rgba(94, 234, 212, 0.25);
        flex-shrink: 0;
    }

    :root:root body.tln-public-page .cta-banner-section .cta-banner-content h2,
    :root:root body.tln-public-page .cta-banner-section .cta-banner-content h2 * {
        margin: 0 0 14px !important;
        color: #ffffff !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: clamp(23px, 2.75vw, 33px) !important;
        font-weight: 700 !important;
        line-height: 1.25 !important;
        letter-spacing: -0.02em !important;
    }

    :root:root body.tln-public-page .cta-banner-section .cta-banner-sub {
        max-width: 480px;
        margin: 0 0 26px !important;
        color: rgba(235, 243, 255, 0.88) !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 15px !important;
        font-weight: 500 !important;
        line-height: 1.62 !important;
    }

    :root:root body.tln-public-page .cta-banner-section .cta-banner-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    :root:root body.tln-public-page .cta-banner-section .btn-cta-primary {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 14px;
        width: auto;
        min-height: 48px;
        padding: 7px 9px 7px 24px !important;
        border-radius: 999px !important;
        border: 1px solid rgba(255, 255, 255, 0.9);
        background: #ffffff !important;
        color: #0f1e3d !important;
        font-family: 'Poppins', sans-serif !important;
        font-size: 14.5px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        text-decoration: none;
        box-shadow: 0 14px 30px -10px rgba(7, 17, 46, 0.45);
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, background 0.2s ease !important;
    }

    .cta-btn-arrow {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3376f2 0%, #7257e8 100%);
        color: #ffffff !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12.5px !important;
        flex-shrink: 0;
        transition: transform 0.25s ease;
    }

    :root:root body.tln-public-page .cta-banner-section .btn-cta-primary:hover {
        background: #f8fbff !important;
        color: #0b1938 !important;
        transform: translateY(-2px);
        box-shadow: 0 20px 38px -10px rgba(7, 17, 46, 0.56);
    }

    :root:root body.tln-public-page .cta-banner-section .btn-cta-primary:hover .cta-btn-arrow {
        transform: translateX(3px);
    }

    /* Right Column: Floating Glass Image Composition */
    :root:root body.tln-public-page .cta-banner-section .cta-banner-image {
        position: relative;
        z-index: 2;
        flex: none;
        width: 100%;
        max-width: 490px;
        margin: 0 auto;
        display: block;
    }

    .cta-visual-frame {
        position: relative;
        padding: 10px;
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.26);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        box-shadow: 0 26px 56px -18px rgba(5, 12, 34, 0.56);
        animation: ctaVisualFloat 6.5s ease-in-out infinite;
    }

    @keyframes ctaVisualFloat {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-7px); }
    }

    .cta-visual-inner {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 16px;
        overflow: hidden;
        background: #17347c;
    }

    :root:root body.tln-public-page .cta-banner-section .cta-visual-inner img {
        display: block;
        width: 100% !important;
        max-width: 100% !important;
        height: 100% !important;
        object-fit: cover;
        object-position: center 14%;
        transform: none;
        transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .cta-visual-frame:hover .cta-visual-inner img {
        transform: scale(1.04);
    }

    .cta-visual-chip {
        position: absolute;
        left: 14px;
        bottom: 14px;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(15, 30, 61, 0.84);
        border: 1px solid rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #ffffff !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        box-shadow: 0 10px 24px rgba(5, 12, 34, 0.35);
    }

    .cta-chip-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34d399;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.24);
        flex-shrink: 0;
    }

    /* Section Scroll-Reveal Progressive Enhancement */
    body.tln-public-page .cta-banner.cta--ready .cta-banner-content,
    body.tln-public-page .cta-banner.cta--ready .cta-banner-image {
        opacity: 0;
    }

    body.tln-public-page .cta-banner.cta--in .cta-banner-content {
        opacity: 1;
        animation: ctaFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) backwards;
    }

    body.tln-public-page .cta-banner.cta--in .cta-banner-image {
        opacity: 1;
        animation: ctaSlideIn 0.72s cubic-bezier(0.22, 1, 0.36, 1) 0.1s backwards;
    }

    @keyframes ctaFadeUp {
        from { opacity: 0; transform: translateY(22px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes ctaSlideIn {
        from { opacity: 0; transform: translateX(26px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    /* Tablet Breakpoint (600px–1024px) */
    @media (max-width: 1024px) {
        :root:root body.tln-public-page .cta-banner-section .cta-banner {
            gap: 32px;
            padding: 42px 36px;
        }
    }

    @media (max-width: 991.98px) {
        body.tln-public-page .cta-banner-section {
            padding: 58px 0 68px;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 40px 30px;
            border-radius: 26px;
            text-align: center;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-content {
            text-align: center;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-eyebrow,
        :root:root body.tln-public-page .cta-banner-section .cta-banner-sub {
            margin-left: auto;
            margin-right: auto;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-actions {
            justify-content: center;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-image {
            max-width: 500px;
        }

        @keyframes ctaSlideIn {
            from { opacity: 0; transform: translateY(22px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    }

    /* Mobile Breakpoints (320px–430px / <= 599px) */
    @media (max-width: 599.98px) {
        body.tln-public-page .cta-banner-section {
            padding: 44px 0 54px;
        }

        body.tln-public-page .cta-banner-section .container {
            padding-left: 16px;
            padding-right: 16px;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner {
            padding: 30px 20px;
            gap: 26px;
            border-radius: 22px;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-eyebrow {
            font-size: 10px !important;
            padding: 6px 13px;
            margin-bottom: 14px;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-content h2,
        :root:root body.tln-public-page .cta-banner-section .cta-banner-content h2 * {
            font-size: clamp(20px, 5.5vw, 25px) !important;
            margin-bottom: 10px !important;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner-sub {
            font-size: 13.5px !important;
            margin-bottom: 20px !important;
        }

        :root:root body.tln-public-page .cta-banner-section .btn-cta-primary {
            min-height: 42px;
            padding: 5px 7px 5px 18px !important;
            gap: 10px;
            font-size: 13px !important;
        }

        .cta-btn-arrow {
            width: 30px;
            height: 30px;
            font-size: 11px !important;
        }

        .cta-visual-frame {
            padding: 7px;
            border-radius: 18px;
        }

        .cta-visual-inner {
            border-radius: 13px;
        }

        .cta-visual-chip {
            left: 10px;
            bottom: 10px;
            padding: 5px 11px;
            font-size: 11px !important;
        }
    }

    @media (max-width: 374.98px) {
        body.tln-public-page .cta-banner-section .container {
            padding-left: 12px;
            padding-right: 12px;
        }

        :root:root body.tln-public-page .cta-banner-section .cta-banner {
            padding: 26px 16px;
            gap: 22px;
            border-radius: 20px;
        }

        :root:root body.tln-public-page .cta-banner-section .btn-cta-primary {
            min-height: 40px;
            padding: 5px 6px 5px 16px !important;
            font-size: 12.5px !important;
        }

        .cta-btn-arrow {
            width: 28px;
            height: 28px;
        }

        .cta-visual-chip {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        :root:root body.tln-public-page .cta-banner-section .cta-banner,
        .cta-visual-frame {
            animation: none !important;
        }

        body.tln-public-page .cta-banner.cta--ready .cta-banner-content,
        body.tln-public-page .cta-banner.cta--ready .cta-banner-image {
            opacity: 1 !important;
            animation: none !important;
        }

        :root:root body.tln-public-page .cta-banner-section .btn-cta-primary,
        .cta-btn-arrow,
        :root:root body.tln-public-page .cta-banner-section .cta-visual-inner img {
            transition: none !important;
        }
    }
</style>

<section class="cta-banner-section" id="get-started">
    <div class="container">
        <div class="cta-banner">

            <div class="cta-decor" aria-hidden="true">
                <span class="cta-decor-orb cta-decor-orb--one"></span>
                <span class="cta-decor-orb cta-decor-orb--two"></span>
                <span class="cta-decor-ring"></span>
            </div>

            <div class="cta-banner-content">
                <span class="cta-banner-eyebrow">
                    <span class="cta-eyebrow-dot" aria-hidden="true"></span>
                    Ready to Get Started
                </span>

                <h2 style="font-size: clamp(20px, 2.5vw, 28px); line-height: 1.3;">
                    Join thousands of professionals and
                    start your journey with Tech Leaders Network today!
                </h2>

                <p class="cta-banner-sub">
                    Connect with mentors, employers, startups, freelancers, and peers inside one thriving ecosystem.
                </p>

                <div class="cta-banner-actions">
                    <a href="{{ url('registration') }}?open=1#registration-section" class="btn btn-cta-primary">
                        <span>Create Your Account</span>
                        <span class="cta-btn-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>

            <div class="cta-banner-image">
                <div class="cta-visual-frame">
                    <div class="cta-visual-inner">
                        <img src="{{ asset('assets/img/77.webp') }}"
                             alt="Technology professionals collaborating together on Tech Leaders Network"
                             loading="lazy" decoding="async" width="1696" height="927">
                        <span class="cta-visual-chip">
                            <span class="cta-chip-dot" aria-hidden="true"></span>
                            6 Portals · Built for Growth
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* ===== SCROLL REVEAL ===== */
    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window && revealElements.length) {
        const revealObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.15 });

        revealElements.forEach(function (element) {
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach(function (element) {
            element.classList.add('is-visible');
        });
    }

    /* ===== HOME STAT COUNTERS ===== */
    const statNumbers = document.querySelectorAll('.home-stats-bar-number');

    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-count'), 10);
        if (Number.isNaN(target)) return;

        const duration = 1500;
        const startTime = performance.now();

        function updateCounter(currentTime) {
            const progress = Math.min((currentTime - startTime) / duration, 1);
            element.textContent = Math.floor(progress * target).toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target.toLocaleString();
            }
        }

        requestAnimationFrame(updateCounter);
    }

    if ('IntersectionObserver' in window && statNumbers.length) {
        const statObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.4 });

        statNumbers.forEach(function (element) {
            statObserver.observe(element);
        });
    } else {
        statNumbers.forEach(function (element) {
            const target = parseInt(element.getAttribute('data-count'), 10);
            if (!Number.isNaN(target)) {
                element.textContent = target.toLocaleString();
            }
        });
    }

    /* ===== HOW TLN WORKS STEPPER ===== */
    const jrnSteps = document.getElementById('tlnJrnSteps');
    const jrnStage = document.getElementById('tlnJrnStage');
    const jrnTag = document.getElementById('tlnJrnStageTag');
    const jrnNote = document.getElementById('tlnJrnStageNote');

    if (jrnSteps && jrnStage) {
        const jrnMeta = [
            { tag: 'STEP 01 · VERIFIED IDENTITY', note: 'Single verified profile connecting all six technology industry roles' },
            { tag: 'STEP 02 · DEDICATED WORKSPACES', note: 'Role-separated dashboards built for hiring, teaching, freelancing, and ventures' },
            { tag: 'STEP 03 · DIRECT COLLABORATION', note: 'Direct employer hiring alongside mentor-led trainings, workshops, and webinars' },
            { tag: 'STEP 04 · VERIFIED TRACKING', note: 'Unified logs across participation credentials, job applications, and project milestones' }
        ];
        const stepButtons = Array.from(jrnSteps.querySelectorAll('.tln-jrn-step'));
        const stagePanels = Array.from(jrnStage.querySelectorAll('.tln-jrn-panel'));
        const stageDots = Array.from(jrnStage.querySelectorAll('.tln-jrn-stage-dots span'));

        function setActiveJrnStep(idx) {
            const safeIdx = Math.max(0, Math.min(idx, stepButtons.length - 1));
            stepButtons.forEach(function (btn, i) {
                const active = i === safeIdx;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            stagePanels.forEach(function (panel, i) {
                panel.classList.toggle('is-active', i === safeIdx);
            });
            stageDots.forEach(function (dot, i) {
                dot.classList.toggle('is-active', i === safeIdx);
            });
            if (jrnTag && jrnMeta[safeIdx]) jrnTag.textContent = jrnMeta[safeIdx].tag;
            if (jrnNote && jrnMeta[safeIdx]) jrnNote.textContent = jrnMeta[safeIdx].note;
        }

        jrnSteps.addEventListener('click', function (event) {
            const btn = event.target.closest('.tln-jrn-step');
            if (!btn || !jrnSteps.contains(btn)) return;
            const idx = parseInt(btn.getAttribute('data-jrn-step'), 10);
            if (!Number.isNaN(idx)) setActiveJrnStep(idx);
        });

        jrnSteps.addEventListener('keydown', function (event) {
            const btn = event.target.closest('.tln-jrn-step');
            if (!btn || !jrnSteps.contains(btn)) return;
            const current = parseInt(btn.getAttribute('data-jrn-step'), 10);
            if (Number.isNaN(current)) return;
            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                event.preventDefault();
                const next = (current + 1) % stepButtons.length;
                setActiveJrnStep(next);
                stepButtons[next].focus();
            } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                event.preventDefault();
                const prev = (current - 1 + stepButtons.length) % stepButtons.length;
                setActiveJrnStep(prev);
                stepButtons[prev].focus();
            }
        });
    }

    /* ===== PROCESS SECTION REVEAL ===== */
    const processTrack = document.querySelector('.process-track');

    if (processTrack && 'IntersectionObserver' in window) {
        const processObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.4 });

        processObserver.observe(processTrack);
    }

    /* ===== HOW IT WORKS REVEAL ===== */
    const hiwTrack = document.querySelector('.hiw-track');

    if (hiwTrack && 'IntersectionObserver' in window) {
        const hiwObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.35 });

        hiwObserver.observe(hiwTrack);
    }

    /* ===== FAQ ACCORDION ===== */
    const faqItems = document.querySelectorAll('.faq-wrap .item');

    faqItems.forEach(function (item) {
        const header = item.querySelector('.item-header');
        const body = item.querySelector('.item-body');

        if (!header || !body) return;

        body.style.maxHeight = item.classList.contains('open')
            ? body.scrollHeight + 'px'
            : '0px';

        header.addEventListener('click', function () {
            const isOpen = item.classList.contains('open');

            faqItems.forEach(function (faqItem) {
                faqItem.classList.remove('open');
                const faqBody = faqItem.querySelector('.item-body');
                if (faqBody) faqBody.style.maxHeight = '0px';
            });

            if (!isOpen) {
                item.classList.add('open');
                body.style.maxHeight = body.scrollHeight + 'px';
            }
        });
    });

    /* ===== WHY TLN: SCROLL REVEAL & GROWTH PROGRESS ANIMATION ===== */
    const tlSection = document.querySelector('.tl-feature-section');
    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (tlSection) {
        const tlReveals = tlSection.querySelectorAll('.tl-reveal-el');
        const tlGrowthCard = tlSection.querySelector('.tl-growth-card');
        const tlPctEls = tlSection.querySelectorAll('.tl-progress-pct[data-target]');
        let tlGrowthAnimated = false;

        function animateGrowthNumbers() {
            if (tlGrowthAnimated) return;
            tlGrowthAnimated = true;
            tlSection.classList.add('tl-growth-in');

            if (prefersReducedMotion) {
                tlPctEls.forEach(function (el) {
                    el.textContent = el.getAttribute('data-target') + '%';
                });
                return;
            }

            const duration = 1100;
            const startTime = performance.now();

            function step(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);

                tlPctEls.forEach(function (el) {
                    const target = parseInt(el.getAttribute('data-target'), 10);
                    if (Number.isNaN(target)) return;
                    el.textContent = Math.round(target * eased) + '%';
                });

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    tlPctEls.forEach(function (el) {
                        el.textContent = el.getAttribute('data-target') + '%';
                    });
                }
            }

            requestAnimationFrame(step);
        }

        function revealElement(el) {
            el.classList.add('tl-in-view');
            if (el === tlGrowthCard) {
                animateGrowthNumbers();
            }
        }

        function checkVisibleElements() {
            const vh = window.innerHeight || document.documentElement.clientHeight;
            tlReveals.forEach(function (el) {
                if (el.classList.contains('tl-in-view')) return;
                const rect = el.getBoundingClientRect();
                if (rect.top <= vh * 0.94 && rect.bottom >= 0) {
                    revealElement(el);
                }
            });
        }

        if (!prefersReducedMotion && 'IntersectionObserver' in window) {
            tlSection.classList.add('tl-anim-ready');

            const tlObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    revealElement(entry.target);
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

            tlReveals.forEach(function (el) {
                tlObserver.observe(el);
            });

            let scrollTicking = false;
            window.addEventListener('scroll', function () {
                if (scrollTicking) return;
                scrollTicking = true;
                requestAnimationFrame(function () {
                    checkVisibleElements();
                    scrollTicking = false;
                });
            }, { passive: true });

            requestAnimationFrame(checkVisibleElements);
        } else {
            tlReveals.forEach(function (el) {
                el.classList.add('tl-in-view');
            });
            animateGrowthNumbers();
        }
    }

    /* ===== ECOSYSTEM PROGRAMS ENTRANCE ANIMATION ===== */
    const progSection = document.querySelector('.tln-programs-section');

    if (progSection) {
        if (!prefersReducedMotion && 'IntersectionObserver' in window) {
            progSection.classList.add('tln-prog--ready');

            function checkProgInView() {
                if (progSection.classList.contains('tln-prog--in')) return;
                const rect = progSection.getBoundingClientRect();
                const vh = window.innerHeight || document.documentElement.clientHeight;
                if (rect.top <= vh * 0.92 && rect.bottom >= 0) {
                    progSection.classList.add('tln-prog--in');
                }
            }

            const progObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    progSection.classList.add('tln-prog--in');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.1 });

            progObserver.observe(progSection);
            window.addEventListener('scroll', checkProgInView, { passive: true });
            requestAnimationFrame(checkProgInView);
        } else {
            progSection.classList.add('tln-prog--in');
        }
    }

    /* ===== PORTAL SECTION ENTRANCE ANIMATION ===== */
    const portalsSection = document.getElementById('portals');

    if (portalsSection) {
        if (!prefersReducedMotion && 'IntersectionObserver' in window) {
            portalsSection.classList.add('portals--ready');

            function checkPortalsInView() {
                if (portalsSection.classList.contains('portals--in')) return;
                const rect = portalsSection.getBoundingClientRect();
                const vh = window.innerHeight || document.documentElement.clientHeight;
                if (rect.top <= vh * 0.92 && rect.bottom >= 0) {
                    portalsSection.classList.add('portals--in');
                }
            }

            const portalsObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    portalsSection.classList.add('portals--in');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.1 });

            portalsObserver.observe(portalsSection);
            window.addEventListener('scroll', checkPortalsInView, { passive: true });
            requestAnimationFrame(checkPortalsInView);
        } else {
            portalsSection.classList.add('portals--in');
        }
    }

    /* ===== CTA SECTION ENTRANCE ANIMATION ===== */
    const ctaBanner = document.querySelector('.cta-banner-section .cta-banner');

    if (ctaBanner) {
        if (!prefersReducedMotion && 'IntersectionObserver' in window) {
            ctaBanner.classList.add('cta--ready');

            function checkCtaInView() {
                if (ctaBanner.classList.contains('cta--in')) return;
                const rect = ctaBanner.getBoundingClientRect();
                const vh = window.innerHeight || document.documentElement.clientHeight;
                if (rect.top <= vh * 0.94 && rect.bottom >= 0) {
                    ctaBanner.classList.add('cta--in');
                }
            }

            const ctaObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    ctaBanner.classList.add('cta--in');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.1 });

            ctaObserver.observe(ctaBanner);
            window.addEventListener('scroll', checkCtaInView, { passive: true });
            requestAnimationFrame(checkCtaInView);
        } else {
            ctaBanner.classList.add('cta--in');
        }
    }

    /* ===== PORTAL ARROWS (page slide with left/right arrows & dots) ===== */
    const portalsGrid = document.getElementById('portalsGrid');
    const portalPrev = document.querySelector('.portals__arrow--prev');
    const portalNext = document.querySelector('.portals__arrow--next');
    const portalDotsWrap = document.getElementById('portalsDots');

    if (portalsGrid && portalPrev && portalNext) {
        const EDGE_TOLERANCE = 8;
        const cards = Array.from(portalsGrid.querySelectorAll('.portal-card'));

        function visibleCols() {
            const w = window.innerWidth;
            if (w >= 1024) return 3;
            if (w >= 640) return 2;
            return 1;
        }

        function pageStep() {
            const card = cards[0];
            if (!card) return 0;
            const styles = getComputedStyle(portalsGrid);
            const gap = parseFloat(styles.columnGap || styles.gap) || 0;
            return (card.getBoundingClientRect().width + gap) * visibleCols();
        }

        function totalPages() {
            return Math.max(1, Math.ceil(cards.length / visibleCols()));
        }

        function currentPage() {
            const step = pageStep();
            if (!step) return 0;
            return Math.min(totalPages() - 1, Math.round(portalsGrid.scrollLeft / step));
        }

        function renderDots() {
            if (!portalDotsWrap) return;
            const count = totalPages();
            if (portalDotsWrap.children.length !== count) {
                portalDotsWrap.innerHTML = '';
                for (let i = 0; i < count; i++) {
                    const dot = document.createElement('button');
                    dot.type = 'button';
                    dot.className = 'portals__dot' + (i === 0 ? ' is-active' : '');
                    dot.setAttribute('aria-label', 'Go to portal slide ' + (i + 1));
                    dot.addEventListener('click', function () {
                        portalsGrid.scrollTo({ left: i * pageStep(), behavior: 'smooth' });
                    });
                    portalDotsWrap.appendChild(dot);
                }
            }
            const cur = currentPage();
            Array.from(portalDotsWrap.children).forEach(function (dot, idx) {
                dot.classList.toggle('is-active', idx === cur);
            });
        }

        function updatePortalArrows() {
            const maxScroll = portalsGrid.scrollWidth - portalsGrid.clientWidth;
            const current = Math.round(portalsGrid.scrollLeft);

            portalPrev.disabled = current <= EDGE_TOLERANCE;
            portalNext.disabled = current >= maxScroll - EDGE_TOLERANCE;
            renderDots();
        }

        portalPrev.addEventListener('click', function () {
            if (portalPrev.disabled) return;
            const target = Math.max(0, currentPage() - 1) * pageStep();
            portalsGrid.scrollTo({ left: target, behavior: 'smooth' });
        });

        portalNext.addEventListener('click', function () {
            if (portalNext.disabled) return;
            const target = Math.min(totalPages() - 1, currentPage() + 1) * pageStep();
            portalsGrid.scrollTo({ left: target, behavior: 'smooth' });
        });

        portalsGrid.addEventListener('scroll', updatePortalArrows, { passive: true });
        portalsGrid.addEventListener('scrollend', updatePortalArrows);
        window.addEventListener('resize', updatePortalArrows);
        window.addEventListener('load', updatePortalArrows);
        updatePortalArrows();
    }
});
</script>

    {{-- Footer --}}
    @include('partials.footer')

    {{-- Navbar JS --}}
    <script src="{{ asset('js/navbar.js') }}"></script>

    {{-- Profile JS --}}
    <script src="{{ asset('js/profile.js') }}"></script>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Page-specific JavaScript --}}
    @stack('scripts')

</body>

</html>