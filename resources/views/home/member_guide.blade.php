@extends('layouts.app')

@section('title', 'How to Be a Member | Tech Leaders Network')

@section('content')

<style>
/* =====================================================
   TECH LEADERS NETWORK — HOW TO BE A MEMBER PAGE
   Executive SaaS Onboarding & Role Guide
   All styles isolated to .cs-page
===================================================== */

.cs-page {
    --cs-primary: #2563eb;
    --cs-primary-dark: #1d4ed8;
    --cs-primary-soft: #eff6ff;
    --cs-navy: #0b1c3d;
    --cs-ink: #1e293b;
    --cs-muted: #475569;
    --cs-subtle: #64748b;
    --cs-line: #e2e8f0;
    --cs-surface: #f7faff;

    width: 100%;
    overflow: clip;
    isolation: isolate;
    background: #ffffff;
    color: var(--cs-ink);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    font-size: 14px;
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
}

.cs-page *,
.cs-page *::before,
.cs-page *::after {
    box-sizing: border-box;
}

.cs-page h1,
.cs-page h2,
.cs-page h3,
.cs-page h4,
.cs-page p {
    margin-top: 0;
}

.cs-page a {
    color: inherit;
    text-decoration: none;
}

.cs-page .cs-wrap {
    width: min(100% - 40px, 1180px);
    margin: 0 auto;
}

/* =====================================================
   1. LIGHT EXECUTIVE HERO WITH PASTEL BLOBS
===================================================== */

.cs-page .cs-hero {
    position: relative;
    isolation: isolate;
    padding: clamp(46px, 5vw, 68px) 0 clamp(48px, 5.2vw, 72px);
    background: linear-gradient(180deg, #eff5ff 0%, #f8fbff 58%, #ffffff 100%);
    border-bottom: 1px solid var(--cs-line);
    overflow: clip;
}

.cs-page .cs-hero-decor {
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    overflow: clip;
}

.cs-page .cs-hero-grid-bg {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(37, 99, 235, 0.045) 1px, transparent 1px),
        linear-gradient(90deg, rgba(37, 99, 235, 0.045) 1px, transparent 1px);
    background-size: 46px 46px;
    -webkit-mask-image: radial-gradient(ellipse 85% 85% at 50% 45%, #000 30%, transparent 92%);
    mask-image: radial-gradient(ellipse 85% 85% at 50% 45%, #000 30%, transparent 92%);
}

.cs-page .cs-hero-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(48px);
}

.cs-page .cs-hero-blob--blue {
    top: -115px;
    left: -80px;
    width: 440px;
    height: 440px;
    background: radial-gradient(circle, rgba(147, 197, 253, 0.42) 0%, rgba(191, 219, 254, 0.16) 62%, transparent 82%);
}

.cs-page .cs-hero-blob--lavender {
    bottom: -140px;
    left: 34%;
    width: 420px;
    height: 360px;
    background: radial-gradient(circle, rgba(196, 181, 253, 0.36) 0%, rgba(221, 214, 254, 0.14) 62%, transparent 82%);
}

.cs-page .cs-hero-blob--aqua {
    top: 4%;
    right: -60px;
    width: 390px;
    height: 390px;
    background: radial-gradient(circle, rgba(165, 243, 252, 0.36) 0%, rgba(186, 230, 253, 0.14) 62%, transparent 82%);
}

.cs-page .cs-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.12fr) minmax(320px, 0.88fr);
    align-items: center;
    gap: clamp(30px, 4.5vw, 56px);
}

.cs-page .cs-hero-content {
    min-width: 0;
}

.cs-page .cs-pill {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 16px;
    padding: 6px 15px;
    border: 1px solid rgba(37, 99, 235, 0.22);
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.08);
    color: var(--cs-primary-dark);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
}

.cs-page .cs-pill-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--cs-primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
    flex-shrink: 0;
}

.cs-page .cs-hero h1 {
    margin: 0 0 14px;
    color: var(--cs-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(30px, 3.4vw, 44px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.028em;
}

.cs-page .cs-hero h1 span {
    display: block;
    background: linear-gradient(120deg, #2563eb 0%, #4f46e5 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.cs-page .cs-sub {
    max-width: 56ch;
    margin: 0 0 22px;
    color: var(--cs-muted);
    font-size: 15.5px;
    line-height: 1.72;
}

.cs-page .cs-roles-label {
    margin: 0 0 10px;
    color: var(--cs-subtle);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.cs-page .cs-roles {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    max-width: 540px;
}

.cs-page .cs-role {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
    min-height: 44px;
    padding: 7px 11px;
    border: 1px solid #d8e2f3;
    border-radius: 12px;
    background: #ffffff;
    color: var(--cs-navy);
    font-size: 12.5px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.035);
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.cs-page .cs-role:hover {
    border-color: rgba(37, 99, 235, 0.45);
    box-shadow: 0 10px 22px rgba(37, 99, 235, 0.12);
    color: var(--cs-primary-dark);
    transform: translateY(-2px);
}

.cs-page .cs-role-icon {
    display: grid;
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    place-items: center;
    border-radius: 8px;
    font-size: 12.5px;
}

.cs-page .cs-role-label {
    min-width: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* HERO EXECUTIVE ACTION CARD */
.cs-page .cs-hero-right {
    display: flex;
    justify-content: flex-end;
    min-width: 0;
}

.cs-page .cs-unlock {
    position: relative;
    width: 100%;
    max-width: 400px;
    padding: 28px;
    overflow: hidden;
    border: 1px solid rgba(59, 130, 246, 0.26);
    border-radius: 22px;
    background:
        radial-gradient(circle at 88% 12%, rgba(59, 130, 246, 0.28) 0%, transparent 50%),
        linear-gradient(145deg, #07193a 0%, #0f2e6b 65%, #164096 100%);
    box-shadow: 0 28px 56px -18px rgba(11, 28, 61, 0.34);
    color: #ffffff;
}

.cs-page .cs-unlock-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.cs-page .cs-star {
    display: grid;
    width: 42px;
    height: 42px;
    place-items: center;
    border: 1px solid rgba(255, 255, 255, 0.28);
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    font-size: 17px;
}

.cs-page .cs-unlock-tag {
    padding: 5px 11px;
    border-radius: 999px;
    border: 1px solid rgba(255, 255, 255, 0.20);
    background: rgba(255, 255, 255, 0.10);
    color: #dbeafe;
    font-size: 11px;
    font-weight: 600;
}

.cs-page .cs-unlock h3 {
    margin: 0 0 8px;
    color: #ffffff;
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.3;
}

.cs-page .cs-unlock p {
    margin: 0 0 18px;
    color: #cbd5e1;
    font-size: 13.5px;
    line-height: 1.65;
}

.cs-page .cs-unlock-list {
    display: grid;
    gap: 8px;
    margin: 0 0 22px;
    padding: 0;
    list-style: none;
}

.cs-page .cs-unlock-list li {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #e2e8f0;
    font-size: 12.5px;
    font-weight: 500;
}

.cs-page .cs-unlock-list i {
    color: #34d399;
    font-size: 12px;
}

.cs-page .cs-btn-w {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    min-height: 45px;
    padding: 11px 18px;
    border: 1px solid transparent;
    border-radius: 12px;
    background: #ffffff;
    color: var(--cs-navy) !important;
    font-size: 13.5px;
    font-weight: 700;
    box-shadow: 0 8px 20px rgba(7, 25, 58, 0.24);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.cs-page .cs-btn-w:hover {
    background: #eff6ff;
    color: var(--cs-primary-dark) !important;
    transform: translateY(-2px);
}

/* =====================================================
   2. HOW TO JOIN — 4-STEP ONBOARDING PATHWAY
===================================================== */

.cs-page .cs-steps-section {
    padding: 58px 0;
    background: #ffffff;
    border-bottom: 1px solid #eef2f8;
}

.cs-page .cs-steps-grid {
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 20px;
}

.cs-page .cs-step-card {
    position: relative;
    padding: 22px 20px;
    border: 1px solid var(--cs-line);
    border-radius: 16px;
    background: #fafcff;
    transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
}

.cs-page .cs-step-card:hover {
    border-color: rgba(37, 99, 235, 0.35);
    background: #ffffff;
    box-shadow: 0 12px 28px -8px rgba(37, 99, 235, 0.12);
    transform: translateY(-2px);
}

.cs-page .cs-step-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}

.cs-page .cs-step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--cs-primary);
    color: #ffffff;
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 6px 14px rgba(37, 99, 235, 0.24);
}

.cs-page .cs-step-icon {
    color: var(--cs-primary);
    font-size: 16px;
    opacity: 0.78;
}

.cs-page .cs-step-card h3 {
    margin: 0 0 6px;
    color: var(--cs-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 15.5px;
    font-weight: 700;
    line-height: 1.3;
}

.cs-page .cs-step-card p {
    margin: 0;
    color: var(--cs-muted);
    font-size: 13px;
    line-height: 1.6;
}

/* =====================================================
   3. ROLE SUPPORT CARDS (6 CANONICAL ROLES)
===================================================== */

.cs-page .cs-support {
    padding: 64px 0 72px;
    background: var(--cs-surface);
}

.cs-page .cs-section-heading {
    max-width: 680px;
    margin: 0 auto 38px;
    text-align: center;
}

.cs-page .cs-section-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    padding: 5px 14px;
    border: 1px solid rgba(37, 99, 235, 0.20);
    border-radius: 999px;
    background: #eef4ff;
    color: var(--cs-primary-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.cs-page .cs-support h2,
.cs-page .cs-steps-section h2 {
    margin: 0 0 10px;
    color: var(--cs-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(26px, 3vw, 34px);
    font-weight: 800;
    line-height: 1.22;
    letter-spacing: -0.025em;
}

.cs-page .cs-lead {
    max-width: 560px;
    margin: 0 auto;
    color: var(--cs-muted);
    font-size: 15px;
    line-height: 1.7;
}

.cs-page .cs-cards {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    align-items: stretch;
}

.cs-page .cs-card {
    --cs-card-color: #2563eb;
    --cs-card-tint: #eff6ff;

    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    padding: 24px;
    overflow: hidden;
    border: 1px solid var(--cs-line);
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.035);
    transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
    scroll-margin-top: 100px;
}

.cs-page .cs-card::before {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 3.5px;
    background: var(--cs-card-color);
    content: "";
}

.cs-page .cs-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 18px 36px -10px rgba(15, 23, 42, 0.10);
    transform: translateY(-4px);
}

.cs-page .cs-card-head {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 16px;
}

.cs-page .cs-ico {
    display: grid;
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    place-items: center;
    border-radius: 13px;
    font-size: 19px;
}

.cs-page .cs-card-head > div:last-child {
    min-width: 0;
    flex: 1;
}

.cs-page .cs-card-title-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.cs-page .cs-card-step {
    font-size: 11px;
    font-weight: 700;
    color: var(--cs-card-color);
    opacity: 0.85;
}

.cs-page .cs-card-head h4 {
    margin: 0 0 4px;
    color: var(--cs-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 16.5px;
    font-weight: 700;
    line-height: 1.35;
}

.cs-page .cs-card-head p {
    margin: 0;
    color: var(--cs-muted);
    font-size: 12.5px;
    line-height: 1.65;
}

.cs-page .cs-kb {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 14px;
    padding: 9px 12px;
    border: 1px solid #edf2f9;
    border-radius: 10px;
    background: #f8faff;
    color: var(--cs-navy);
    font-size: 12px;
    font-weight: 700;
}

.cs-page .cs-kb-icon {
    color: var(--cs-card-color);
    font-size: 12px;
}

.cs-page .cs-card ul {
    display: grid;
    gap: 10px;
    margin: 0 0 20px;
    padding: 0;
    list-style: none;
    flex: 1 1 auto;
}

.cs-page .cs-card li {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    color: var(--cs-subtle);
    font-size: 12.5px;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

.cs-page .cs-benefit-check {
    display: grid;
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
    margin-top: 2px;
    place-items: center;
    border-radius: 50%;
    background: var(--cs-card-tint);
    color: var(--cs-card-color);
    font-size: 9px;
}

.cs-page .cs-card li b {
    color: var(--cs-ink);
    font-weight: 600;
}

.cs-page .cs-card-cta {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--cs-card-color);
    border-radius: 11px;
    background: var(--cs-card-tint);
    color: var(--cs-card-color) !important;
    font-size: 12.5px;
    font-weight: 700;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.cs-page .cs-card-cta i {
    color: var(--cs-card-color);
    font-size: 12px;
    transition: transform 0.2s ease, color 0.2s ease;
}

.cs-page .cs-card-cta:hover,
.cs-page .cs-card-cta:focus-visible {
    border-color: var(--cs-card-color);
    background: var(--cs-card-color);
    color: #ffffff !important;
    box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.22);
    transform: translateY(-1px);
}

.cs-page .cs-card-cta:hover i,
.cs-page .cs-card-cta:focus-visible i {
    color: #ffffff;
    transform: translateX(3px);
}

/* =====================================================
   4. EXECUTIVE NEXT-STEP CTA BANNER
===================================================== */

.cs-page .cs-upgrade {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
    margin-top: 40px;
    padding: 36px 40px;
    border-radius: 22px;
    background:
        radial-gradient(circle at 86% 20%, rgba(59, 130, 246, 0.28) 0%, transparent 45%),
        linear-gradient(135deg, #061838 0%, #0f2f6b 65%, #19459c 100%);
    color: #ffffff;
    box-shadow: 0 22px 48px -14px rgba(11, 28, 61, 0.28);
}

.cs-page .cs-upgrade-copy {
    max-width: 580px;
}

.cs-page .cs-upgrade-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 10px;
    padding: 5px 12px;
    border: 1px solid rgba(255, 255, 255, 0.22);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.10);
    color: #dbeafe;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.cs-page .cs-upgrade h4 {
    margin: 0 0 8px;
    color: #ffffff;
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(22px, 2.4vw, 27px);
    font-weight: 700;
    line-height: 1.25;
}

.cs-page .cs-upgrade p {
    margin: 0;
    color: #cbd5e1;
    font-size: 14.5px;
    line-height: 1.65;
}

.cs-page .cs-upgrade-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.cs-page .cs-btn-b {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 12px 22px;
    border: 1px solid transparent;
    border-radius: 999px;
    background: #2563eb;
    color: #ffffff !important;
    font-size: 13.5px;
    font-weight: 600;
    box-shadow: 0 10px 24px rgba(37, 99, 235, 0.34);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.cs-page .cs-btn-b:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
}

.cs-page .cs-btn-ghost {
    border-color: rgba(255, 255, 255, 0.28);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: none;
}

.cs-page .cs-btn-ghost:hover {
    background: rgba(255, 255, 255, 0.16);
}

/* =====================================================
   RESPONSIVE BREAKPOINTS
===================================================== */

@media (max-width: 1023.98px) {
    .cs-page .cs-hero-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .cs-page .cs-hero-right {
        justify-content: flex-start;
    }

    .cs-page .cs-unlock {
        max-width: 100%;
    }

    .cs-page .cs-steps-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .cs-page .cs-cards {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .cs-page .cs-wrap {
        width: calc(100% - 28px);
    }

    .cs-page .cs-hero {
        padding: 34px 0 38px;
    }

    .cs-page .cs-hero h1 {
        font-size: 28px;
    }

    .cs-page .cs-sub {
        font-size: 14px;
        margin-bottom: 18px;
    }

    .cs-page .cs-roles {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .cs-page .cs-role {
        padding: 7px 9px;
        font-size: 12px;
    }

    .cs-page .cs-unlock {
        padding: 22px 20px;
        border-radius: 18px;
    }

    .cs-page .cs-steps-section {
        padding: 42px 0;
    }

    .cs-page .cs-steps-grid {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .cs-page .cs-support {
        padding: 44px 0 52px;
    }

    .cs-page .cs-cards {
        grid-template-columns: 1fr;
        gap: 16px;
    }

    .cs-page .cs-card {
        padding: 20px;
    }

    .cs-page .cs-upgrade {
        margin-top: 28px;
        padding: 24px 18px;
        border-radius: 18px;
    }

    .cs-page .cs-upgrade-actions,
    .cs-page .cs-btn-b {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .cs-page *,
    .cs-page *::before,
    .cs-page *::after {
        scroll-behavior: auto !important;
        animation: none !important;
        transition: none !important;
    }
}
</style>

<div class="cs-page">

    {{-- 1. EXECUTIVE HERO --}}
    <section class="cs-hero">
        <div class="cs-hero-decor" aria-hidden="true">
            <div class="cs-hero-grid-bg"></div>
            <div class="cs-hero-blob cs-hero-blob--blue"></div>
            <div class="cs-hero-blob cs-hero-blob--lavender"></div>
            <div class="cs-hero-blob cs-hero-blob--aqua"></div>
        </div>

        <div class="cs-wrap cs-hero-grid">

            <div class="cs-hero-content">
                <span class="cs-pill">
                    <span class="cs-pill-dot" aria-hidden="true"></span>
                    Membership &amp; Onboarding Guide
                </span>

                <h1>
                    How to Be a Member of
                    <span>Tech Leaders Network</span>
                </h1>

                <p class="cs-sub">
                    Whether you're a student, employee, freelancer, mentor, employer,
                    or investor — pick your role below to review tailored member
                    benefits and get started on the right portal.
                </p>

                <div class="cs-roles-label">Jump to Role Benefits</div>
                <div class="cs-roles" id="cs-roles">
                    {{-- Role links injected cleanly in canonical 6-role order --}}
                </div>
            </div>

            <div class="cs-hero-right">
                <div class="cs-unlock">
                    <div class="cs-unlock-top">
                        <div class="cs-star" aria-hidden="true">
                            <i class="fa-solid fa-crown"></i>
                        </div>
                        <span class="cs-unlock-tag">6 Dedicated Portals</span>
                    </div>

                    <h3>Unlock Full Member Access</h3>

                    <p>
                        Register in your dedicated portal to explore verified
                        opportunities, mentorship clinics, projects, and hiring tools.
                    </p>

                    <ul class="cs-unlock-list">
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Role-specific dashboard &amp; tools</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Verified community directory access</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Transparent onboarding &amp; approval</li>
                    </ul>

                    <a class="cs-btn-w" href="{{ route('registration') }}">
                        <span>Take Membership</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    {{-- 2. 4-STEP HOW-TO-JOIN PROCESS --}}
    <section class="cs-steps-section">
        <div class="cs-wrap">
            <header class="cs-section-heading">
                <span class="cs-section-label">Simple Onboarding</span>
                <h2>Become a Member in 4 Simple Steps</h2>
                <p class="cs-lead">
                    Join the ecosystem in minutes with a streamlined path tailored to your career or business role.
                </p>
            </header>

            <div class="cs-steps-grid">
                <article class="cs-step-card">
                    <div class="cs-step-top">
                        <span class="cs-step-num">01</span>
                        <i class="fa-solid fa-compass cs-step-icon" aria-hidden="true"></i>
                    </div>
                    <h3>Choose Your Portal</h3>
                    <p>Select your primary role from Student, Employee, Freelancer, Mentor, Employer, or Investor.</p>
                </article>

                <article class="cs-step-card">
                    <div class="cs-step-top">
                        <span class="cs-step-num">02</span>
                        <i class="fa-solid fa-id-card cs-step-icon" aria-hidden="true"></i>
                    </div>
                    <h3>Complete Registration</h3>
                    <p>Fill out your profile details, professional background, and review any applicable role fee.</p>
                </article>

                <article class="cs-step-card">
                    <div class="cs-step-top">
                        <span class="cs-step-num">03</span>
                        <i class="fa-solid fa-shield-halved cs-step-icon" aria-hidden="true"></i>
                    </div>
                    <h3>Quick Verification</h3>
                    <p>Your account undergoes quick platform verification so community listings remain trusted.</p>
                </article>

                <article class="cs-step-card">
                    <div class="cs-step-top">
                        <span class="cs-step-num">04</span>
                        <i class="fa-solid fa-rocket cs-step-icon" aria-hidden="true"></i>
                    </div>
                    <h3>Access Your Ecosystem</h3>
                    <p>Sign in to apply for roles, host sessions, publish projects, or connect with founders.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. DETAILED ROLE SUPPORT CARDS --}}
    <section class="cs-support">
        <div class="cs-wrap">

            <header class="cs-section-heading">
                <span class="cs-section-label">Role Benefits</span>
                <h2>How Can We Support Your Journey?</h2>
                <p class="cs-lead">
                    Compare benefits across all six portals and start registration directly under your role.
                </p>
            </header>

            <div class="cs-cards" id="cs-cards">
                {{-- Support cards generated in canonical order: Student, Employee, Freelancer, Mentor, Employer, Investor --}}
            </div>

            {{-- EXECUTIVE BOTTOM CTA --}}
            <div class="cs-upgrade">
                <div class="cs-upgrade-copy">
                    <span class="cs-upgrade-badge">
                        <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                        Get Started Today
                    </span>
                    <h4>Ready to Take the Next Step?</h4>
                    <p>
                        Explore membership plans or begin onboarding in your chosen portal to unlock every TLN tool and community resource.
                    </p>
                </div>

                <div class="cs-upgrade-actions">
                    <a class="cs-btn-b" href="{{ route('registration') }}">
                        <span>Take Membership</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a class="cs-btn-b cs-btn-ghost" href="{{ route('FAQs') }}">
                        <span>Read FAQs</span>
                    </a>
                </div>
            </div>

        </div>
    </section>

</div>

<script>
(function () {
    'use strict';

    const page = document.querySelector('.cs-page');
    if (!page || page.dataset.csInitialized === 'true') {
        return;
    }
    page.dataset.csInitialized = 'true';

    const regBaseUrl = @json(route('registration'));

    // Canonical 6-role order: Student, Employee, Freelancer, Mentor, Employer, Investor
    const roles = [
        {
            k: 'Student',
            slug: 'student',
            num: '01',
            i: 'fa-user-graduate',
            c: '#2563eb',
            bg: '#eff6ff',
            t: 'Student Portal',
            d: 'Start your career, develop practical skills, and discover verified internships.',
            items: [
                ['Career Launchpad', 'Jobs and internships'],
                ['Skill Development', 'Courses and training'],
                ['Mentorship Network', 'Guidance from industry experts'],
                ['Resume Building', 'Professional portfolio reviews'],
                ['Networking Events', 'Webinars and hands-on workshops']
            ]
        },
        {
            k: 'Employee',
            slug: 'employee',
            num: '02',
            i: 'fa-briefcase',
            c: '#059669',
            bg: '#ecfdf5',
            t: 'Employee Portal',
            d: 'Advance your tech career, switch roles, and expand your executive network.',
            items: [
                ['Career Advancement', 'Curated tech job openings'],
                ['Side Projects', 'Freelance and consulting gigs'],
                ['Knowledge Sharing', 'Publish industry articles'],
                ['Career Support', 'Guidance and peer insights'],
                ['Continuous Learning', 'Training and workshops']
            ]
        },
        {
            k: 'Freelancer',
            slug: 'freelancer',
            num: '03',
            i: 'fa-laptop-code',
            c: '#7c3aed',
            bg: '#f5f3ff',
            t: 'Freelancer Portal',
            d: 'Showcase your portfolio and win client projects that match your expertise.',
            items: [
                ['Project Opportunities', 'Discover verified freelance work'],
                ['Portfolio Showcase', 'Highlight completed builds'],
                ['Service Visibility', 'Present your core skills'],
                ['Client Networking', 'Connect directly with teams'],
                ['Skill Growth', 'Learn emerging workflows']
            ]
        },
        {
            k: 'Mentor',
            slug: 'mentor',
            num: '04',
            i: 'fa-chalkboard-user',
            c: '#0284c7',
            bg: '#f0f9ff',
            t: 'Mentor Portal',
            d: 'Share real-world engineering insights, lead trainings, and mentor emerging talent.',
            items: [
                ['Mentorship Sessions', 'Guide students and professionals'],
                ['Trainings & Workshops', 'Host live learning sessions'],
                ['Live Webinars', 'Lead community talks'],
                ['Resume Reviews', 'Share actionable feedback'],
                ['Leader Network', 'Collaborate with peers']
            ]
        },
        {
            k: 'Employer',
            slug: 'employer',
            num: '05',
            i: 'fa-building',
            c: '#ea580c',
            bg: '#fff7ed',
            t: 'Employer Portal',
            d: 'Post jobs and internships, screen applicants, and build high-performing teams.',
            items: [
                ['Job & Internship Posts', 'Reach skilled IT candidates'],
                ['Applicant Screening', 'Shortlist and track talent'],
                ['Freelance Hiring', 'Find specialized contractors'],
                ['Startup Connections', 'Partner with innovators'],
                ['Employer Branding', 'Showcase company culture']
            ]
        },
        {
            k: 'Investor',
            slug: 'investor',
            num: '06',
            i: 'fa-chart-line',
            c: '#dc2626',
            bg: '#fef2f2',
            t: 'Investor Portal',
            d: 'Discover promising technology startups, meet founders, and back high-growth ventures.',
            items: [
                ['Startup Discovery', 'Explore vetted tech ventures'],
                ['Founder Access', 'Connect directly with builders'],
                ['Venture Insights', 'Review pitch highlights'],
                ['Co-Investor Network', 'Meet strategic partners'],
                ['Deal Exploration', 'Identify early opportunities']
            ]
        }
    ];

    const rolesContainer = page.querySelector('#cs-roles');
    const cardsContainer = page.querySelector('#cs-cards');
    if (!rolesContainer || !cardsContainer) {
        return;
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    rolesContainer.innerHTML = roles.map(function (role) {
        const roleName = escapeHtml(role.k);
        const iconName = escapeHtml(role.i);
        return `
            <a class="cs-role" href="#cs-${roleName}">
                <span class="cs-role-icon" style="background:${role.bg};color:${role.c}" aria-hidden="true">
                    <i class="fa-solid ${iconName}"></i>
                </span>
                <span class="cs-role-label">${roleName}</span>
            </a>
        `;
    }).join('');

    cardsContainer.innerHTML = roles.map(function (role) {
        const benefits = role.items.map(function (item) {
            return `
                <li>
                    <span class="cs-benefit-check" aria-hidden="true">
                        <i class="fa-solid fa-check"></i>
                    </span>
                    <span>
                        <b>${escapeHtml(item[0])}</b> — ${escapeHtml(item[1])}
                    </span>
                </li>
            `;
        }).join('');

        const roleName = escapeHtml(role.k);
        const iconName = escapeHtml(role.i);
        const regHref = `${regBaseUrl}?role=${encodeURIComponent(role.slug)}`;

        return `
            <article class="cs-card" id="cs-${roleName}" style="--cs-card-color:${role.c};--cs-card-tint:${role.bg}">
                <div class="cs-card-head">
                    <div class="cs-ico" style="background:${role.bg};color:${role.c}" aria-hidden="true">
                        <i class="fa-solid ${iconName}"></i>
                    </div>
                    <div>
                        <div class="cs-card-title-row">
                            <h4>${escapeHtml(role.t)}</h4>
                            <span class="cs-card-step">${escapeHtml(role.num)}</span>
                        </div>
                        <p>${escapeHtml(role.d)}</p>
                    </div>
                </div>

                <div class="cs-kb">
                    <i class="fa-solid fa-star cs-kb-icon" aria-hidden="true"></i>
                    <span>Key Benefits for ${roleName}s</span>
                </div>

                <ul>${benefits}</ul>

                <a class="cs-card-cta" href="${escapeHtml(regHref)}">
                    <span>Register as ${roleName}</span>
                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
        `;
    }).join('');

    rolesContainer.querySelectorAll('a[href^="#cs-"]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            const targetId = link.getAttribute('href');
            const target = page.querySelector(targetId);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                    block: 'start'
                });
            }
        });
    });
})();
</script>

@endsection
