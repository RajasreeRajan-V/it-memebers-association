@extends('layouts.app')

@section('title', 'About Us | Tech Leaders Network')

@push('styles')
    {{-- Preload above-the-fold About hero photograph --}}
    <link rel="preload" as="image" href="{{ asset('assets/img/about-hero-editorial.webp') }}" fetchpriority="high">
@endpush

@section('content')

<style>
/* =========================================================
   TLN ABOUT US PAGE — MODERN EDITORIAL SAAS DESIGN
   Spacious, unboxed storytelling | Original generated media
   Palette: #FFFFFF, #F7F9FD, #0C1B3A, #3376F2, #7257E8
========================================================= */

.tln-ed-about {
    --ed-blue: #3376F2;
    --ed-blue-deep: #1E4FBC;
    --ed-purple: #7257E8;
    --ed-navy: #0D1B38;
    --ed-ink: #172744;
    --ed-muted: #52637D;
    --ed-line: #E3EAF6;
    --ed-surface: #F7F9FD;
    --ed-white: #FFFFFF;
    --ed-gradient: linear-gradient(135deg, #3376F2 0%, #7257E8 100%);
    --ed-ease: cubic-bezier(0.22, 1, 0.36, 1);

    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    color: var(--ed-ink);
    background: var(--ed-white);
    overflow-x: clip;
}

.tln-ed-about *,
.tln-ed-about *::before,
.tln-ed-about *::after {
    box-sizing: border-box;
}

.tln-ed-about img {
    display: block;
    max-width: 100%;
}

.tln-ed-wrap {
    width: min(1100px, calc(100% - 112px));
    margin: 0 auto;
}

.tln-ed-band {
    position: relative;
    padding: clamp(68px, 7.8vw, 108px) 0;
    overflow-x: clip;
}

.tln-ed-band--tinted {
    background: var(--ed-surface);
    border-top: 1px solid var(--ed-line);
    border-bottom: 1px solid var(--ed-line);
}

/* Editorial Eyebrows & Display Type */
.tln-ed-kicker {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    color: var(--ed-blue-deep);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

.tln-ed-kicker::before {
    content: "";
    width: 24px;
    height: 2px;
    border-radius: 999px;
    background: var(--ed-gradient);
    flex-shrink: 0;
}

.tln-ed-kicker--center {
    justify-content: center;
}

.tln-ed-h2 {
    margin: 0 0 20px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: clamp(29px, 3.4vw, 44px);
    font-weight: 800;
    line-height: 1.16;
    letter-spacing: -0.028em;
}

.tln-ed-h2 span {
    background: var(--ed-gradient);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.tln-ed-prose {
    color: var(--ed-muted);
    font-size: 16px;
    line-height: 1.82;
}

.tln-ed-prose p {
    margin: 0 0 18px;
}

.tln-ed-prose p:last-child {
    margin-bottom: 0;
}

.tln-ed-intro-head {
    max-width: 680px;
    margin: 0 auto clamp(44px, 5vw, 64px);
    text-align: center;
}

.tln-ed-intro-head .tln-ed-prose {
    max-width: 56ch;
    margin: 0 auto;
}

/* =========================================================
   KEYFRAMES & LIGHTWEIGHT MOTION
========================================================= */

@keyframes edFadeUp {
    0% {
        opacity: 0;
        transform: translate3d(0, 20px, 0);
    }
    100% {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }
}

@keyframes edHeroBgZoom {
    0% {
        transform: scale(1) translate3d(0, 0, 0);
    }
    100% {
        transform: scale(1.035) translate3d(0, -0.3%, 0);
    }
}

@keyframes edPhilBeam {
    0% {
        background-position: 0% 50%;
    }
    100% {
        background-position: 200% 50%;
    }
}

@keyframes edFloatHalo {
    0% {
        transform: translate3d(0, 0, 0) scale(1);
    }
    100% {
        transform: translate3d(20px, -16px, 0) scale(1.06);
    }
}

@keyframes edPulseDot {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7);
    }
    50% {
        transform: scale(1.15);
        box-shadow: 0 0 0 6px rgba(56, 189, 248, 0);
    }
}

.tln-ed-about [data-ed-reveal] {
    opacity: 0;
    transform: translate3d(0, 22px, 0);
    transition:
        opacity 0.68s var(--ed-ease),
        transform 0.68s var(--ed-ease);
    transition-delay: var(--ed-delay, 0ms);
}

.tln-ed-about [data-ed-reveal].is-visible {
    opacity: 1;
    transform: translate3d(0, 0, 0);
}

.tln-ed-about [data-ed-media] {
    opacity: 0;
    transform: translate3d(0, 20px, 0) scale(0.98);
    transition:
        opacity 0.78s var(--ed-ease),
        transform 0.78s var(--ed-ease);
    transition-delay: var(--ed-delay, 0ms);
}

.tln-ed-about [data-ed-media].is-visible {
    opacity: 1;
    transform: translate3d(0, 0, 0) scale(1);
}

/* =========================================================
   1. PROFESSIONAL EXECUTIVE SPLIT HERO
========================================================= */

.tln-ed-hero {
    position: relative;
    isolation: isolate;
    padding: clamp(46px, 5.2vw, 72px) 0 clamp(48px, 5.4vw, 76px);
    background: linear-gradient(180deg, #eff5ff 0%, #f8fbff 55%, #ffffff 100%);
    border-bottom: 1px solid var(--ed-line);
    overflow: clip;
}

.tln-ed-hero-decor {
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    overflow: clip;
}

.tln-ed-hero-grid-bg {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(37, 99, 235, 0.045) 1px, transparent 1px),
        linear-gradient(90deg, rgba(37, 99, 235, 0.045) 1px, transparent 1px);
    background-size: 46px 46px;
    -webkit-mask-image: radial-gradient(ellipse 85% 85% at 50% 45%, #000 30%, transparent 92%);
    mask-image: radial-gradient(ellipse 85% 85% at 50% 45%, #000 30%, transparent 92%);
}

.tln-ed-hero-halo {
    position: absolute;
    top: -140px;
    right: -100px;
    width: 560px;
    height: 460px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.14) 0%, rgba(114, 87, 232, 0.08) 46%, transparent 72%);
    animation: edFloatHalo 14s ease-in-out infinite alternate;
}

.tln-ed-hero-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(48px);
    pointer-events: none;
    opacity: 0.9;
}

.tln-ed-hero-blob--blue {
    top: -120px;
    left: -90px;
    width: 440px;
    height: 440px;
    background: radial-gradient(circle, rgba(147, 197, 253, 0.42) 0%, rgba(191, 219, 254, 0.16) 62%, transparent 82%);
}

.tln-ed-hero-blob--lavender {
    bottom: -140px;
    left: 34%;
    width: 420px;
    height: 360px;
    background: radial-gradient(circle, rgba(196, 181, 253, 0.36) 0%, rgba(221, 214, 254, 0.14) 62%, transparent 82%);
}

.tln-ed-hero-blob--aqua {
    top: 8%;
    right: -60px;
    width: 390px;
    height: 390px;
    background: radial-gradient(circle, rgba(165, 243, 252, 0.36) 0%, rgba(186, 230, 253, 0.15) 62%, transparent 82%);
}

.tln-ed-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
    align-items: center;
    gap: clamp(32px, 4.5vw, 56px);
}

.tln-ed-hero-copy {
    min-width: 0;
}

.tln-ed-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    padding: 6px 15px;
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.09);
    border: 1px solid rgba(37, 99, 235, 0.22);
    color: var(--ed-blue-deep);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    animation: edFadeUp 0.55s var(--ed-ease) 0.04s both;
}

.tln-ed-hero-badge span {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--ed-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
    animation: edPulseDot 2.8s ease-in-out infinite;
    flex-shrink: 0;
}

.tln-ed-hero h1 {
    margin: 0 0 16px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: clamp(29px, 3.1vw, 42px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.028em;
    animation: edFadeUp 0.62s var(--ed-ease) 0.12s both;
}

.tln-ed-hero h1 span {
    display: block;
    background: linear-gradient(120deg, #2563EB 0%, #4F46E5 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.tln-ed-hero-lead {
    max-width: 52ch;
    margin: 0;
    color: var(--ed-muted);
    font-size: 15.5px;
    font-weight: 400;
    line-height: 1.74;
    animation: edFadeUp 0.62s var(--ed-ease) 0.22s both;
}

.tln-ed-hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-top: 24px;
    animation: edFadeUp 0.64s var(--ed-ease) 0.26s both;
}

.tln-ed-hero-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 45px;
    padding: 10px 22px;
    border-radius: 999px;
    font-family: 'Inter', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease;
}

.tln-ed-hero-btn--primary {
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
    color: #FFFFFF;
    border: 1px solid transparent;
    box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.42);
}

.tln-ed-hero-btn--primary:hover {
    color: #FFFFFF;
    transform: translateY(-2px);
    box-shadow: 0 16px 28px -8px rgba(37, 99, 235, 0.50);
}

.tln-ed-hero-btn--primary i {
    font-size: 12px;
    transition: transform 0.22s ease;
}

.tln-ed-hero-btn--primary:hover i {
    transform: translateX(3px);
}

.tln-ed-hero-btn--secondary {
    background: #FFFFFF;
    color: var(--ed-navy);
    border: 1px solid #CBD5E1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
}

.tln-ed-hero-btn--secondary:hover {
    background: #EFF6FF;
    border-color: #2563EB;
    color: #1D4ED8;
    transform: translateY(-2px);
}

.tln-ed-hero-pillars {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-top: 24px;
    padding-top: 18px;
    border-top: 1px solid var(--ed-line);
    animation: edFadeUp 0.64s var(--ed-ease) 0.30s both;
}

.tln-ed-hero-pillars span {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border-radius: 999px;
    background: #FFFFFF;
    border: 1px solid #DCE6F7;
    color: #273C60;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.10em;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
}

.tln-ed-hero-pillars span::before {
    content: "";
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: var(--ed-blue);
    flex-shrink: 0;
}

.tln-ed-hero-media {
    position: relative;
    min-width: 0;
    padding: 9px;
    border-radius: 24px;
    background: #FFFFFF;
    border: 1px solid #DCE6F7;
    box-shadow:
        0 30px 64px -26px rgba(13, 27, 56, 0.24),
        0 8px 20px rgba(37, 99, 235, 0.06);
    animation: edFadeUp 0.7s var(--ed-ease) 0.18s both;
}

.tln-ed-hero-frame {
    position: relative;
    aspect-ratio: 4 / 3;
    border-radius: 17px;
    overflow: hidden;
    background: #E8EFFC;
}

.tln-ed-hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: 50% 42%;
    animation: edHeroBgZoom 22s ease-in-out infinite alternate;
    will-change: transform;
}

.tln-ed-hero-frame::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(11, 28, 61, 0.02) 40%, rgba(11, 28, 61, 0.34) 100%);
    pointer-events: none;
}

.tln-ed-hero-topchip {
    position: absolute;
    top: 14px;
    left: 14px;
    z-index: 2;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 13px;
    border-radius: 999px;
    background: rgba(11, 28, 61, 0.78);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
}

.tln-ed-hero-topchip .tln-ed-topdot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #34D399;
    box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.25);
}

.tln-ed-hero-caption {
    position: absolute;
    left: 14px;
    right: 14px;
    bottom: 14px;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px;
    border-radius: 13px;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.96);
    box-shadow: 0 12px 26px rgba(13, 27, 56, 0.16);
}

.tln-ed-hero-cap-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.tln-ed-hero-cap-icon {
    width: 32px;
    height: 32px;
    flex: 0 0 32px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #2563EB;
    color: #FFFFFF !important;
    font-size: 13px;
}

.tln-ed-hero-caption strong {
    display: block;
    color: var(--ed-navy);
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 12.5px;
    font-weight: 700;
    line-height: 1.25;
}

.tln-ed-hero-cap-left > div > span {
    display: block;
    color: var(--ed-muted);
    font-size: 11px;
    font-weight: 500;
    line-height: 1.25;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.tln-ed-hero-cap-pill {
    flex: 0 0 auto;
    padding: 4px 10px;
    border-radius: 8px;
    background: #EFF6FF;
    color: #1D4ED8;
    font-size: 11px;
    font-weight: 700;
}

/* =========================================================
   2. OUR STORY — SPACIOUS UNBOXED EDITORIAL SPLIT
========================================================= */

.tln-ed-story-section {
    padding: clamp(64px, 6.2vw, 88px) 0;
    background: linear-gradient(180deg, #FFFFFF 0%, #F7FAFF 100%);
    border-top: 1px solid #E8EEF8;
}

.tln-ed-story-header {
    max-width: 780px;
    margin: 0 auto 44px;
    text-align: center;
}

.tln-ed-story-header .tln-ed-kicker {
    justify-content: center;
}

.tln-ed-story-header .tln-ed-h2 {
    margin-bottom: 0;
}

.tln-ed-story-header .tln-ed-h2 span {
    display: block;
}

.tln-ed-story-grid {
    display: grid;
    grid-template-columns: minmax(0, 0.96fr) minmax(0, 1.04fr);
    align-items: center;
    gap: clamp(32px, 4.6vw, 60px);
}

.tln-ed-story-media {
    min-width: 0;
}

.tln-ed-story-frame {
    padding: clamp(7px, 1.2vw, 10px);
    background: #FFFFFF;
    border: 1px solid #DCE6F7;
    border-radius: clamp(18px, 2.2vw, 24px);
    box-shadow: 0 28px 60px -28px rgba(13, 27, 56, 0.18);
}

.tln-ed-story-photo {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3;
    border-radius: clamp(12px, 1.6vw, 16px);
    overflow: hidden;
    background: #E8EEF9;
}

.tln-ed-story-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 22%;
    transition: transform 0.75s var(--ed-ease);
}

.tln-ed-story-frame:hover .tln-ed-story-photo img {
    transform: scale(1.03);
}

.tln-ed-story-pill {
    position: absolute;
    left: 14px;
    top: 14px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 13px;
    border-radius: 999px;
    background: rgba(11, 28, 61, 0.80);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
}

.tln-ed-story-pill i {
    color: #60A5FA;
    font-size: 12px;
}

.tln-ed-story-highlights {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-top: 14px;
}

.tln-ed-story-hl {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 13px 14px;
    border-radius: 14px;
    background: #FFFFFF;
    border: 1px solid #DCE6F7;
    box-shadow: 0 8px 20px -12px rgba(13, 27, 56, 0.12);
}

.tln-ed-story-hl-icon {
    flex: 0 0 32px;
    width: 32px;
    height: 32px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #EFF6FF;
    color: #2563EB;
    font-size: 13px;
}

.tln-ed-story-hl strong {
    display: block;
    color: var(--ed-navy);
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.25;
}

.tln-ed-story-hl > div > span {
    display: block;
    margin-top: 2px;
    color: var(--ed-muted);
    font-size: 11.5px;
    line-height: 1.45;
}

.tln-ed-story-copy {
    min-width: 0;
    max-width: 600px;
}

.tln-ed-story-lead {
    margin: 0 0 18px;
    padding: 4px 0 4px 16px;
    border-left: 3px solid #2563EB;
    font-size: clamp(16px, 1.35vw, 17.5px);
    line-height: 1.72;
    font-weight: 500;
    color: #162849;
}

.tln-ed-story-callout {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    margin: 24px 0 0;
    padding: clamp(16px, 2vw, 20px) clamp(18px, 2.5vw, 22px);
    border-radius: 16px;
    background: #FFFFFF;
    border: 1px solid #D3E1FA;
    box-shadow: 0 14px 32px -20px rgba(29, 78, 216, 0.24);
    transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
}

.tln-ed-story-callout::before {
    content: "";
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #2563EB 0%, #4F46E5 100%);
}

.tln-ed-story-callout:hover {
    border-color: #93C5FD;
    transform: translateY(-2px);
    box-shadow: 0 18px 36px -18px rgba(29, 78, 216, 0.30);
}

.tln-ed-story-callout-icon {
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #2563EB 0%, #4F46E5 100%);
    color: #FFFFFF;
    font-size: 16px;
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
}

.tln-ed-story-callout-text {
    min-width: 0;
}

.tln-ed-story-callout strong {
    display: block;
    margin-bottom: 4px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: 16.5px;
    font-weight: 700;
    letter-spacing: -0.01em;
}

.tln-ed-story-callout span {
    display: block;
    color: var(--ed-muted);
    font-size: 14.5px;
    line-height: 1.66;
}

.tln-ed-photo {
    position: relative;
    width: 100%;
    min-width: 0;
    border-radius: 22px;
    overflow: clip;
    background: #E8EEF9;
    box-shadow: 0 28px 60px -24px rgba(13, 27, 56, 0.20);
}

.tln-ed-photo--4x3 {
    aspect-ratio: 4 / 3;
}

.tln-ed-photo--16x9 {
    aspect-ratio: 16 / 9;
}

.tln-ed-photo--panoramic {
    aspect-ratio: 21 / 10;
}

.tln-ed-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 22%;
    transition: transform 0.75s var(--ed-ease);
}

.tln-ed-photo:hover img {
    transform: scale(1.035);
}

/* =========================================================
   3. VISION & MISSION — ALTERNATING OPEN CHAPTERS (NO BOXES)
========================================================= */

.tln-ed-chapters {
    display: grid;
    gap: clamp(56px, 7.5vw, 96px);
}

.tln-ed-chapter {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    align-items: center;
    gap: clamp(36px, 5.5vw, 76px);
}

.tln-ed-chapter-copy {
    min-width: 0;
    max-width: 540px;
}

.tln-ed-chapter-tag {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
    color: var(--ed-blue-deep);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.tln-ed-chapter-tag i {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(51, 118, 242, 0.10);
    color: var(--ed-blue);
    font-size: 13px;
}

.tln-ed-chapter--mission .tln-ed-chapter-tag {
    color: #5B35D5;
}

.tln-ed-chapter--mission .tln-ed-chapter-tag i {
    background: rgba(114, 87, 232, 0.11);
    color: var(--ed-purple);
}

.tln-ed-chapter-copy h3 {
    margin: 0 0 18px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: clamp(24px, 2.5vw, 32px);
    font-weight: 800;
    line-height: 1.24;
    letter-spacing: -0.02em;
}

/* =========================================================
   4. CORE PRINCIPLES — ANIMATED 4-ACROSS SQUARE CARDS
========================================================= */

.tln-ed-wrap--principles {
    width: min(1240px, calc(100% - 72px));
}

.tln-ed-principles-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: clamp(16px, 1.6vw, 22px);
}

.tln-ed-principle-card {
    --pc-accent: #3376F2;
    --pc-accent-soft: rgba(51, 118, 242, 0.12);
    --pc-gradient: linear-gradient(90deg, #3376F2 0%, #60A5FA 100%);
    position: relative;
    display: flex;
    flex-direction: column;
    min-width: 0;
    background: var(--ed-white);
    border-radius: 14px;
    border: 1px solid rgba(21, 56, 125, 0.12);
    box-shadow: 0 16px 36px -22px rgba(13, 27, 56, 0.22);
    overflow: hidden;
    transition:
        transform 0.42s var(--ed-ease),
        box-shadow 0.42s var(--ed-ease),
        border-color 0.35s ease;
}

.tln-ed-principle-card[data-theme="learn"] {
    --pc-accent: #0284C7;
    --pc-accent-soft: rgba(14, 165, 233, 0.14);
    --pc-gradient: linear-gradient(90deg, #0284C7 0%, #38BDF8 100%);
}

.tln-ed-principle-card[data-theme="grow"] {
    --pc-accent: #059669;
    --pc-accent-soft: rgba(16, 185, 129, 0.14);
    --pc-gradient: linear-gradient(90deg, #059669 0%, #34D399 100%);
}

.tln-ed-principle-card[data-theme="lead"] {
    --pc-accent: #7257E8;
    --pc-accent-soft: rgba(114, 87, 232, 0.14);
    --pc-gradient: linear-gradient(90deg, #6366F1 0%, #A78BFA 100%);
}

.tln-ed-principle-card:hover {
    transform: translateY(-7px);
    border-color: rgba(51, 118, 242, 0.28);
    box-shadow: 0 28px 56px -24px rgba(15, 39, 92, 0.28);
}

.tln-ed-principle-card[data-theme="learn"]:hover {
    border-color: rgba(2, 132, 199, 0.32);
}

.tln-ed-principle-card[data-theme="grow"]:hover {
    border-color: rgba(5, 150, 105, 0.32);
}

.tln-ed-principle-card[data-theme="lead"]:hover {
    border-color: rgba(114, 87, 232, 0.34);
}

.tln-ed-principle-media {
    position: relative;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    background: #E8EFFC;
}

.tln-ed-principle-media::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.28) 50%, transparent 65%);
    transform: translateX(-120%);
    transition: transform 0.85s var(--ed-ease);
}

.tln-ed-principle-card:hover .tln-ed-principle-media::before {
    transform: translateX(120%);
}

.tln-ed-principle-media::after {
    content: "";
    position: absolute;
    inset: 0;
    z-index: 1;
    pointer-events: none;
    background: linear-gradient(180deg, rgba(9, 21, 50, 0.16) 0%, rgba(9, 21, 50, 0) 45%, rgba(9, 21, 50, 0.18) 100%);
}

.tln-ed-principle-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
    transition: transform 0.72s var(--ed-ease);
}

.tln-ed-principle-card:hover .tln-ed-principle-img {
    transform: scale(1.06);
}

.tln-ed-principle-float {
    position: absolute;
    top: 11px;
    left: 11px;
    right: 11px;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: space-between;
    pointer-events: none;
}

.tln-ed-principle-num {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(10, 24, 58, 0.72);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.22);
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.10em;
}

.tln-ed-principle-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.94);
    color: var(--pc-accent);
    font-size: 13px;
    box-shadow: 0 8px 20px rgba(8, 22, 54, 0.18);
    transition: transform 0.35s var(--ed-ease), background 0.3s ease, color 0.3s ease;
}

.tln-ed-principle-card:hover .tln-ed-principle-icon {
    transform: translateY(-2px) rotate(-6deg) scale(1.08);
    background: var(--pc-accent);
    color: #FFFFFF;
}

.tln-ed-principle-bar {
    position: relative;
    height: 3px;
    background: #EDF2FC;
    overflow: hidden;
}

.tln-ed-principle-bar::after {
    content: "";
    position: absolute;
    inset: 0 auto 0 0;
    width: 34%;
    background: var(--pc-gradient);
    transition: width 0.45s var(--ed-ease);
}

.tln-ed-principle-card:hover .tln-ed-principle-bar::after {
    width: 100%;
}

.tln-ed-principle-body {
    flex: 1;
    padding: 15px 17px 17px;
}

.tln-ed-principle-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 6px;
}

.tln-ed-principle-head h3 {
    margin: 0;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: 18px;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.tln-ed-principle-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--pc-accent);
    box-shadow: 0 0 0 4px var(--pc-accent-soft);
    flex-shrink: 0;
    transition: transform 0.3s var(--ed-ease), box-shadow 0.3s ease;
}

.tln-ed-principle-card:hover .tln-ed-principle-dot {
    transform: scale(1.2);
    box-shadow: 0 0 0 7px var(--pc-accent-soft);
}

.tln-ed-principle-body p {
    margin: 0;
    color: var(--ed-muted);
    font-size: 13.2px;
    line-height: 1.54;
}

/* =========================================================
   4B. THE PHILOSOPHY BEHIND TLN — STANDARD HORIZONTAL PILLAR TRACK (NO CARDS, NO BG)
========================================================= */

.tln-ed-phil-section {
    position: relative;
    padding: clamp(68px, 7.8vw, 108px) 0;
    background: transparent;
    border-top: 1px solid var(--ed-line);
    overflow-x: clip;
}

.tln-ed-phil-timeline {
    position: relative;
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: clamp(24px, 2.8vw, 36px);
}

.tln-ed-phil-timeline::before {
    content: "";
    position: absolute;
    top: 26px;
    left: 28px;
    right: 8%;
    height: 1.5px;
    background: linear-gradient(90deg,
        #DCE6F7 0%,
        #93C5FD 35%,
        #C4B5FD 68%,
        #DCE6F7 100%);
    background-size: 200% 100%;
    animation: edPhilBeam 7s linear infinite;
    z-index: 0;
    pointer-events: none;
}

.tln-ed-phil-step-col {
    --ps-color: #3376F2;
    position: relative;
    z-index: 1;
    min-width: 0;
    background: transparent;
}

.tln-ed-phil-step-col:nth-child(2) {
    --ps-color: #0284C7;
}

.tln-ed-phil-step-col:nth-child(3) {
    --ps-color: #059669;
}

.tln-ed-phil-step-col:nth-child(4) {
    --ps-color: #7257E8;
}

.tln-ed-phil-marker {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
    padding-right: 14px;
    background: var(--ed-white);
}

.tln-ed-phil-circle {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--ps-color);
    border: 1.5px solid var(--ps-color);
    color: #FFFFFF;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: 0 12px 24px -10px rgba(37, 99, 235, 0.42);
    transition:
        transform 0.32s var(--ed-ease),
        box-shadow 0.32s ease;
}

.tln-ed-phil-step-col:hover .tln-ed-phil-circle {
    transform: translateY(-3px) scale(1.06);
    box-shadow: 0 16px 28px -8px rgba(37, 99, 235, 0.52);
}

.tln-ed-phil-step-num {
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 0.14em;
    color: var(--ps-color);
}

.tln-ed-phil-rule {
    width: 48px;
    height: 3px;
    margin-bottom: 14px;
    border-radius: 999px;
    background: var(--ps-color);
    opacity: 1;
    transition: width 0.35s var(--ed-ease);
}

.tln-ed-phil-step-col:hover .tln-ed-phil-rule {
    width: 64px;
}

.tln-ed-phil-step-col h3 {
    margin: 0 0 10px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: 15px;
    font-weight: 800;
    letter-spacing: 0.16em;
    transition: color 0.25s ease;
}

.tln-ed-phil-step-col:hover h3 {
    color: var(--ps-color);
}

.tln-ed-phil-step-col p {
    margin: 0;
    color: var(--ed-muted);
    font-size: 14.5px;
    line-height: 1.72;
}

/* =========================================================
   5. MISSION IN ACTION — 3-ACROSS SQUARE SLIDESHOW CAROUSEL
========================================================= */

.tln-ed-mission-slider {
    max-width: 1120px;
    margin: 0 auto;
}

.tln-ed-mission-stage {
    position: relative;
    padding: 0 54px;
}

.tln-ed-mission-viewport {
    overflow: hidden;
    padding: 6px 2px 14px;
}

.tln-ed-mission-grid {
    --m-cols: 3;
    --m-gap: 20px;
    display: flex;
    align-items: stretch;
    gap: var(--m-gap);
    transition: transform 0.52s var(--ed-ease);
    will-change: transform;
}

.tln-ed-mission-box {
    --mb-accent: #2563EB;
    --mb-border: #BFDBFE;
    --mb-border-hover: #60A5FA;
    --mb-tint: rgba(239, 246, 255, 0.85);
    --mb-badge: rgba(59, 130, 246, 0.12);
    --mb-glow: rgba(59, 130, 246, 0.18);
    position: relative;
    flex: 0 0 calc((100% - (var(--m-cols) - 1) * var(--m-gap)) / var(--m-cols));
    display: flex;
    flex-direction: column;
    min-width: 0;
    min-height: 290px;
    padding: 24px 22px 24px;
    border-radius: 16px;
    background: linear-gradient(180deg, #FFFFFF 0%, var(--mb-tint) 100%);
    border: 1.5px solid var(--mb-border);
    box-shadow: 0 12px 28px -20px rgba(13, 27, 56, 0.20);
    overflow: hidden;
    transition:
        transform 0.35s var(--ed-ease),
        border-color 0.3s ease,
        box-shadow 0.35s var(--ed-ease),
        background 0.3s ease;
}

.tln-ed-mission-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: var(--mb-border-hover);
    opacity: 0.7;
    transform: scaleX(0.32);
    transform-origin: left center;
    transition: transform 0.38s var(--ed-ease), opacity 0.3s ease;
}

.tln-ed-mission-box:nth-child(2) {
    --mb-accent: #4F46E5;
    --mb-border: #C7D2FE;
    --mb-border-hover: #818CF8;
    --mb-tint: rgba(238, 242, 255, 0.85);
    --mb-badge: rgba(79, 70, 229, 0.12);
    --mb-glow: rgba(79, 70, 229, 0.16);
}

.tln-ed-mission-box:nth-child(3) {
    --mb-accent: #059669;
    --mb-border: #A7F3D0;
    --mb-border-hover: #34D399;
    --mb-tint: rgba(236, 253, 245, 0.88);
    --mb-badge: rgba(5, 150, 105, 0.12);
    --mb-glow: rgba(5, 150, 105, 0.16);
}

.tln-ed-mission-box:nth-child(4) {
    --mb-accent: #7C3AED;
    --mb-border: #DDD6FE;
    --mb-border-hover: #A78BFA;
    --mb-tint: rgba(245, 243, 255, 0.88);
    --mb-badge: rgba(124, 58, 237, 0.12);
    --mb-glow: rgba(124, 58, 237, 0.16);
}

.tln-ed-mission-box:nth-child(5) {
    --mb-accent: #0891B2;
    --mb-border: #A5F3FC;
    --mb-border-hover: #22D3EE;
    --mb-tint: rgba(236, 254, 255, 0.88);
    --mb-badge: rgba(8, 145, 178, 0.12);
    --mb-glow: rgba(8, 145, 178, 0.16);
}

.tln-ed-mission-box:nth-child(6) {
    --mb-accent: #D97706;
    --mb-border: #FDE68A;
    --mb-border-hover: #FBBF24;
    --mb-tint: rgba(255, 251, 235, 0.90);
    --mb-badge: rgba(217, 119, 6, 0.12);
    --mb-glow: rgba(217, 119, 6, 0.16);
}

.tln-ed-mission-box:nth-child(7) {
    --mb-accent: #DB2777;
    --mb-border: #FBCFE8;
    --mb-border-hover: #F472B6;
    --mb-tint: rgba(253, 242, 248, 0.88);
    --mb-badge: rgba(219, 39, 119, 0.12);
    --mb-glow: rgba(219, 39, 119, 0.16);
}

.tln-ed-mission-box:nth-child(8) {
    --mb-accent: #0D9488;
    --mb-border: #99F6E4;
    --mb-border-hover: #2DD4BF;
    --mb-tint: rgba(240, 253, 250, 0.88);
    --mb-badge: rgba(13, 148, 136, 0.12);
    --mb-glow: rgba(13, 148, 136, 0.16);
}

.tln-ed-mission-box:hover {
    transform: translateY(-5px);
    border-color: var(--mb-border-hover);
    box-shadow: 0 20px 38px -18px var(--mb-glow);
}

.tln-ed-mission-box:hover::before {
    transform: scaleX(1);
    opacity: 1;
}

.tln-ed-mission-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
}

.tln-ed-mission-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--mb-badge);
    border: 1px solid var(--mb-border);
    color: var(--mb-accent);
    font-size: 15px;
    transition: transform 0.3s var(--ed-ease), background 0.3s ease, color 0.3s ease, border-color 0.3s ease;
}

.tln-ed-mission-box:hover .tln-ed-mission-icon {
    transform: scale(1.08) rotate(-4deg);
    background: var(--mb-accent);
    border-color: var(--mb-accent);
    color: #FFFFFF;
}

.tln-ed-mission-num {
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.14em;
    color: var(--mb-accent);
    opacity: 0.72;
}

.tln-ed-mission-box h3 {
    margin: 0 0 10px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: 18px;
    font-weight: 800;
    line-height: 1.32;
    letter-spacing: -0.015em;
}

.tln-ed-mission-box p {
    margin: 0;
    color: var(--ed-muted);
    font-size: 14px;
    line-height: 1.62;
}

.tln-ed-mission-arrow {
    position: absolute;
    top: calc(50% - 4px);
    transform: translateY(-50%);
    z-index: 4;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid #D3DFF4;
    background: #FFFFFF;
    color: var(--ed-navy);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    cursor: pointer;
    box-shadow: 0 10px 24px -10px rgba(13, 27, 56, 0.25);
    transition:
        transform 0.28s var(--ed-ease),
        background 0.25s ease,
        color 0.25s ease,
        border-color 0.25s ease,
        box-shadow 0.28s ease;
}

.tln-ed-mission-arrow--prev {
    left: 0;
}

.tln-ed-mission-arrow--next {
    right: 0;
}

.tln-ed-mission-arrow:hover {
    background: var(--ed-gradient);
    border-color: transparent;
    color: #FFFFFF;
    transform: translateY(-50%) scale(1.08);
    box-shadow: 0 14px 28px -10px rgba(51, 118, 242, 0.55);
}

.tln-ed-mission-arrow:focus-visible {
    outline: 2px solid var(--ed-blue);
    outline-offset: 2px;
}

.tln-ed-mission-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 12px;
}

.tln-ed-mission-dot {
    width: 8px;
    height: 8px;
    padding: 0;
    border: 0;
    border-radius: 999px;
    background: #CFD9EC;
    cursor: pointer;
    transition: width 0.3s var(--ed-ease), background 0.25s ease;
}

.tln-ed-mission-dot.is-active {
    width: 24px;
    background: var(--ed-gradient);
}

/* =========================================================
   6. OUR ECOSYSTEM & APPROACH — STANDARD EDITORIAL SPLIT + LIST
========================================================= */

.tln-ed-eco-std {
    display: grid;
    grid-template-columns: minmax(0, 1.02fr) minmax(0, 0.98fr);
    align-items: center;
    gap: clamp(32px, 5vw, 68px);
}

.tln-ed-eco-std-copy {
    min-width: 0;
}

.tln-ed-eco-std-copy h3 {
    margin: 0 0 12px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: var(--ed-navy);
    font-size: clamp(21px, 2.2vw, 27px);
    font-weight: 800;
    line-height: 1.28;
    letter-spacing: -0.02em;
}

.tln-ed-eco-std-copy .tln-ed-prose {
    margin-bottom: 24px;
}

.tln-ed-eco-list {
    display: grid;
}

.tln-ed-eco-list-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 13px 4px;
    border-bottom: 1px solid var(--ed-line);
    color: var(--ed-ink);
    font-size: 15px;
    font-weight: 600;
    line-height: 1.48;
    transition: padding-left 0.24s var(--ed-ease), color 0.22s ease, border-color 0.22s ease;
}

.tln-ed-eco-list-item:first-child {
    border-top: 1px solid var(--ed-line);
}

.tln-ed-eco-list-item:hover {
    padding-left: 10px;
    color: var(--ed-blue-deep);
    border-bottom-color: rgba(51, 118, 242, 0.42);
}

.tln-ed-eco-list-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(51, 118, 242, 0.09);
    color: var(--ed-blue-deep);
    font-size: 13.5px;
    transition: transform 0.25s var(--ed-ease), background 0.25s ease, color 0.25s ease;
}

.tln-ed-eco-list-item:nth-child(even) .tln-ed-eco-list-icon {
    background: rgba(114, 87, 232, 0.10);
    color: var(--ed-purple);
}

.tln-ed-eco-list-item:hover .tln-ed-eco-list-icon {
    transform: scale(1.06);
    background: var(--ed-blue);
    color: #FFFFFF;
}

.tln-ed-eco-list-item:nth-child(even):hover .tln-ed-eco-list-icon {
    background: var(--ed-purple);
}

.tln-ed-eco-frame {
    position: relative;
    aspect-ratio: 4 / 3;
    border-radius: 20px;
    overflow: hidden;
    background: #F4F8FF;
    border: 1px solid #D9E4F7;
    box-shadow: 0 24px 52px -28px rgba(13, 27, 56, 0.22);
}

.tln-ed-eco-frame img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    transition: transform 0.72s var(--ed-ease);
}

.tln-ed-eco-frame:hover img {
    transform: scale(1.03);
}

/* =========================================================
   7. EXECUTIVE NAVY CLOSING CTA BANNER WITH FRAMED PHOTOGRAPHY
========================================================= */

.tln-ed-cta-band {
    padding: clamp(56px, 6.8vw, 96px) 0;
    background: var(--ed-white);
    border-top: 1px solid var(--ed-line);
    overflow-x: clip;
}

.tln-ed-cta-shell {
    position: relative;
    isolation: isolate;
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, 0.92fr);
    align-items: center;
    gap: clamp(28px, 4.2vw, 56px);
    padding: clamp(30px, 4.2vw, 52px);
    border-radius: 28px;
    background: linear-gradient(128deg, #091736 0%, #102658 55%, #1E2564 100%);
    border: 1px solid rgba(147, 197, 253, 0.16);
    box-shadow: 0 30px 68px -28px rgba(9, 23, 54, 0.42);
    overflow: hidden;
}

.tln-ed-cta-shell::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background-image: radial-gradient(rgba(147, 197, 253, 0.12) 1px, transparent 1px);
    background-size: 28px 28px;
    opacity: 0.45;
    pointer-events: none;
}

.tln-ed-cta-shell::after {
    content: "";
    position: absolute;
    top: -120px;
    right: -80px;
    z-index: -1;
    width: 380px;
    height: 380px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.20) 0%, rgba(114, 87, 232, 0.10) 52%, transparent 74%);
    pointer-events: none;
}

.tln-ed-cta-content {
    position: relative;
    z-index: 1;
    min-width: 0;
    color: #FFFFFF;
}

.tln-ed-cta-brand {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    margin-bottom: 18px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.10);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(191, 219, 254, 0.24);
    color: #93C5FD;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.12em;
    text-transform: uppercase;
}

.tln-ed-cta-content h2 {
    margin: 0 0 16px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    color: #FFFFFF;
    font-size: clamp(27px, 3.2vw, 40px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.025em;
}

.tln-ed-cta-content h2 span {
    color: #60A5FA;
}

.tln-ed-cta-tagline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px 16px;
    margin: 0 0 18px;
    padding: 12px 0;
    border-top: 1px solid rgba(191, 219, 254, 0.18);
    border-bottom: 1px solid rgba(191, 219, 254, 0.18);
}

.tln-ed-cta-tagline span {
    display: inline-flex;
    align-items: center;
    gap: 14px;
    color: #E0EEFF;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.16em;
}

.tln-ed-cta-tagline span:not(:last-child)::after {
    content: "";
    width: 4px;
    height: 4px;
    border-radius: 50%;
    background: #38BDF8;
}

.tln-ed-cta-copy {
    max-width: 52ch;
    margin: 0 0 26px;
    color: rgba(219, 234, 254, 0.85);
    font-size: 15.5px;
    line-height: 1.76;
}

.tln-ed-cta-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.tln-ed-cta-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 13px 26px;
    border-radius: 999px;
    font-family: 'Plus Jakarta Sans', 'Poppins', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    transition: transform 0.28s var(--ed-ease), box-shadow 0.28s ease, background 0.28s ease, color 0.28s ease, border-color 0.28s ease;
}

.tln-ed-cta-btn--primary {
    background: #FFFFFF;
    color: #0D1B38;
    box-shadow: 0 12px 28px -10px rgba(4, 12, 32, 0.45);
}

.tln-ed-cta-btn--primary:hover {
    background: #EFF6FF;
    color: #1E4FBC;
    transform: translateY(-2px);
    box-shadow: 0 18px 36px -10px rgba(56, 189, 248, 0.35);
}

.tln-ed-cta-btn--primary i {
    color: #2563EB;
    transition: transform 0.25s var(--ed-ease);
}

.tln-ed-cta-btn--primary:hover i {
    transform: translateX(3px);
}

.tln-ed-cta-btn--ghost {
    background: rgba(255, 255, 255, 0.08);
    color: #FFFFFF;
    border: 1px solid rgba(191, 219, 254, 0.30);
}

.tln-ed-cta-btn--ghost:hover {
    background: rgba(255, 255, 255, 0.16);
    color: #FFFFFF;
    border-color: rgba(255, 255, 255, 0.55);
    transform: translateY(-2px);
}

.tln-ed-cta-media {
    position: relative;
    z-index: 1;
    aspect-ratio: 4 / 3;
    border-radius: 20px;
    overflow: hidden;
    background: #102658;
    border: 1px solid rgba(255, 255, 255, 0.18);
    box-shadow: 0 24px 48px -20px rgba(3, 10, 28, 0.58);
}

.tln-ed-cta-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 35%;
    transition: transform 0.72s var(--ed-ease);
}

.tln-ed-cta-shell:hover .tln-ed-cta-media img {
    transform: scale(1.045);
}

/* =========================================================
   RESPONSIVE BREAKPOINTS (1120 / 991 / 767 / 430 / 374)
========================================================= */

@media (max-width: 1120px) {
    .tln-ed-wrap {
        width: min(1020px, calc(100% - 72px));
    }

    .tln-ed-wrap--principles {
        width: calc(100% - 56px);
    }
}

@media (max-width: 991.98px) {
    .tln-ed-hero {
        padding: 40px 0 46px;
    }

    .tln-ed-hero-grid,
    .tln-ed-story-grid,
    .tln-ed-chapter,
    .tln-ed-eco-std,
    .tln-ed-cta-shell {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .tln-ed-hero-copy {
        max-width: 680px;
    }

    .tln-ed-principles-grid,
    .tln-ed-phil-timeline {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 28px 24px;
    }

    .tln-ed-phil-timeline::before {
        display: none;
    }

    .tln-ed-mission-stage {
        padding: 0 48px;
    }

    .tln-ed-mission-grid {
        --m-cols: 2;
        --m-gap: 18px;
    }

    .tln-ed-mission-box {
        min-height: 264px;
    }

    .tln-ed-chapter--mission .tln-ed-chapter-copy {
        order: 1;
    }

    .tln-ed-chapter--mission .tln-ed-photo {
        order: 2;
    }

    .tln-ed-story-copy,
    .tln-ed-chapter-copy {
        max-width: 680px;
    }

    .tln-ed-story-header {
        margin-bottom: 32px;
    }

    .tln-ed-story-copy {
        order: -1;
        max-width: 100%;
    }

    .tln-ed-photo--panoramic {
        aspect-ratio: 16 / 9;
    }
}

@media (max-width: 767.98px) {
    .tln-ed-wrap,
    .tln-ed-wrap--principles {
        width: calc(100% - 40px);
    }

    .tln-ed-band,
    .tln-ed-phil-section,
    .tln-ed-cta-band {
        padding: 52px 0;
    }

    .tln-ed-hero {
        padding: 34px 0 40px;
    }

    .tln-ed-hero-badge {
        margin-bottom: 14px;
    }

    .tln-ed-hero h1 {
        font-size: clamp(26px, 7.2vw, 36px);
        margin-bottom: 12px;
    }

    .tln-ed-hero-lead {
        font-size: 14.5px;
    }

    .tln-ed-hero-pillars {
        gap: 8px;
        margin-top: 18px;
        padding-top: 14px;
    }

    .tln-ed-hero-pillars span {
        padding: 4px 10px;
        font-size: 10.5px;
        letter-spacing: 0.09em;
    }

    .tln-ed-hero-actions {
        margin-top: 18px;
        gap: 10px;
    }

    .tln-ed-hero-btn {
        width: 100%;
    }

    .tln-ed-hero-topchip {
        top: 10px;
        left: 10px;
        padding: 5px 10px;
        font-size: 10.5px;
    }

    .tln-ed-hero-caption {
        left: 10px;
        right: 10px;
        bottom: 10px;
        padding: 8px 10px;
    }

    .tln-ed-hero-cap-pill {
        display: none;
    }

    .tln-ed-hero-media {
        padding: 6px;
        border-radius: 18px;
    }

    .tln-ed-hero-frame {
        border-radius: 13px;
    }

    .tln-ed-story-highlights {
        grid-template-columns: 1fr;
    }

    .tln-ed-intro-head {
        margin-bottom: 36px;
    }

    .tln-ed-principles-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .tln-ed-phil-timeline {
        grid-template-columns: 1fr;
        gap: 22px;
    }

    .tln-ed-phil-timeline::before {
        display: none;
    }

    .tln-ed-phil-step-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .tln-ed-phil-marker {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 10px;
        padding: 0;
        background: transparent;
    }

    .tln-ed-phil-circle {
        width: 40px;
        height: 40px;
        font-size: 13.5px;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.42);
    }

    .tln-ed-phil-step-num {
        font-size: 11px;
        letter-spacing: 0.12em;
    }

    .tln-ed-phil-rule {
        width: 32px;
        height: 2px;
        margin: 0 auto 10px;
    }

    .tln-ed-phil-step-col h3 {
        font-size: 14px;
        letter-spacing: 0.14em;
        margin: 0 0 6px;
    }

    .tln-ed-phil-step-col p {
        max-width: 320px;
        margin: 0 auto;
        font-size: 13.5px;
        line-height: 1.58;
    }

    .tln-ed-mission-stage {
        padding: 0 42px;
    }

    .tln-ed-mission-grid {
        --m-cols: 1;
        --m-gap: 14px;
    }

    .tln-ed-mission-box {
        min-height: 230px;
        padding: 20px 18px;
    }

    .tln-ed-mission-arrow {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }

    .tln-ed-photo,
    .tln-ed-eco-frame {
        border-radius: 16px;
    }

    .tln-ed-photo--panoramic {
        aspect-ratio: 16 / 10;
    }

    .tln-ed-cta-shell {
        padding: 26px 20px;
        border-radius: 22px;
    }

    .tln-ed-cta-tagline {
        gap: 8px 12px;
    }

    .tln-ed-cta-tagline span {
        gap: 12px;
        font-size: 10.5px;
        letter-spacing: 0.12em;
    }

    .tln-ed-cta-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .tln-ed-cta-btn {
        width: 100%;
    }
}

@media (max-width: 374.98px) {
    .tln-ed-wrap,
    .tln-ed-wrap--principles {
        width: calc(100% - 32px);
    }

    .tln-ed-hero {
        padding: 28px 0 34px;
    }

    .tln-ed-hero h1 {
        font-size: 24px;
    }

    .tln-ed-hero-pillars {
        gap: 6px 8px;
    }

    .tln-ed-hero-pillars span {
        gap: 8px;
        font-size: 10px;
        letter-spacing: 0.09em;
    }

    .tln-ed-cta-tagline {
        gap: 6px 8px;
    }

    .tln-ed-cta-tagline span {
        gap: 8px;
        font-size: 9.8px;
        letter-spacing: 0.08em;
    }

    .tln-ed-h2,
    .tln-ed-cta-content h2 {
        font-size: 25px;
    }

    .tln-ed-mission-stage {
        padding: 0 38px;
    }

    .tln-ed-mission-arrow {
        width: 30px;
        height: 30px;
        font-size: 11px;
    }

    .tln-ed-mission-box {
        min-height: 220px;
        padding: 18px 15px;
    }

    .tln-ed-phil-circle {
        width: 36px;
        height: 36px;
        font-size: 12.5px;
    }

    .tln-ed-phil-step-col p {
        font-size: 13px;
        max-width: 280px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .tln-ed-about *,
    .tln-ed-about *::before,
    .tln-ed-about *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }

    .tln-ed-about [data-ed-reveal],
    .tln-ed-about [data-ed-media],
    .tln-ed-hero-badge,
    .tln-ed-hero h1,
    .tln-ed-hero-lead,
    .tln-ed-hero-pillars,
    .tln-ed-hero-media {
        opacity: 1 !important;
        transform: none !important;
    }
}
</style>

<div class="tln-ed-about">

    {{-- =====================================================
         1. PROFESSIONAL SPLIT HERO SECTION
    ====================================================== --}}
    <section class="tln-ed-hero">
        <div class="tln-ed-hero-decor" aria-hidden="true">
            <div class="tln-ed-hero-grid-bg"></div>
            <div class="tln-ed-hero-blob tln-ed-hero-blob--blue"></div>
            <div class="tln-ed-hero-blob tln-ed-hero-blob--lavender"></div>
            <div class="tln-ed-hero-blob tln-ed-hero-blob--aqua"></div>
            <div class="tln-ed-hero-halo"></div>
        </div>

        <div class="tln-ed-wrap">
            <div class="tln-ed-hero-grid">

                <div class="tln-ed-hero-copy">
                    <div class="tln-ed-hero-badge">
                        <span aria-hidden="true"></span>
                        About Tech Leaders Network
                    </div>

                    <h1>
                        Connecting People.<br>
                        <span>Creating Possibilities.</span>
                    </h1>

                    <p class="tln-ed-hero-lead">
                        Tech Leaders Network (TLN) is a professional technology
                        ecosystem connecting IT professionals, technology leaders,
                        students, entrepreneurs, startups, employers and industry
                        experts to create meaningful opportunities and lasting growth.
                    </p>

                    <div class="tln-ed-hero-actions">
                        <a href="{{ route('registration') }}" class="tln-ed-hero-btn tln-ed-hero-btn--primary">
                            <span>Join the Network</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('membership') }}" class="tln-ed-hero-btn tln-ed-hero-btn--secondary">
                            <span>Explore Membership</span>
                        </a>
                    </div>

                    <div class="tln-ed-hero-pillars">
                        <span>CONNECT</span>
                        <span>LEARN</span>
                        <span>GROW</span>
                        <span>LEAD</span>
                    </div>
                </div>

                <div class="tln-ed-hero-media">
                    <div class="tln-ed-hero-frame">
                        <img
                            class="tln-ed-hero-img"
                            src="{{ asset('assets/img/about-hero-editorial.webp') }}"
                            alt="Technology leaders and IT professionals collaborating around a table inside a sunlit modern office"
                            width="1376"
                            height="688"
                            fetchpriority="high"
                            decoding="async"
                        >
                        <span class="tln-ed-hero-topchip">
                            <span class="tln-ed-topdot" aria-hidden="true"></span>
                            Technology Ecosystem
                        </span>
                        <div class="tln-ed-hero-caption">
                            <div class="tln-ed-hero-cap-left">
                                <span class="tln-ed-hero-cap-icon" aria-hidden="true">
                                    <i class="fa-solid fa-layer-group"></i>
                                </span>
                                <div style="min-width:0;">
                                    <strong>Built for Every Stage of Tech</strong>
                                    <span>Students · Pros · Mentors · Startups</span>
                                </div>
                            </div>
                            <span class="tln-ed-hero-cap-pill">6 Portals</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =====================================================
         2. OUR STORY (STANDARD EXECUTIVE SPLIT)
    ====================================================== --}}
    <section class="tln-ed-band tln-ed-story-section">
        <div class="tln-ed-wrap">

            <div class="tln-ed-story-header" data-ed-reveal>
                <div class="tln-ed-kicker">About TLN</div>
                <h2 class="tln-ed-h2">
                    More Than a Network.
                    <span>A Complete Ecosystem.</span>
                </h2>
            </div>

            <div class="tln-ed-story-grid">

                <div class="tln-ed-story-media" data-ed-media style="--ed-delay: 80ms;">
                    <div class="tln-ed-story-frame">
                        <div class="tln-ed-story-photo">
                            <img
                                src="{{ asset('assets/img/about-story-editorial.webp') }}"
                                alt="Diverse technology professionals and founders collaborating around laptops and blueprints"
                                width="1120"
                                height="836"
                                decoding="async"
                            >
                            <span class="tln-ed-story-pill">
                                <i class="fa-solid fa-globe" aria-hidden="true"></i>
                                India to Global Tech Network
                            </span>
                        </div>
                    </div>

                    <div class="tln-ed-story-highlights">
                        <div class="tln-ed-story-hl">
                            <span class="tln-ed-story-hl-icon" aria-hidden="true"><i class="fa-solid fa-earth-asia"></i></span>
                            <div>
                                <strong>Global Vision</strong>
                                <span>Rooted in India, expanding internationally</span>
                            </div>
                        </div>
                        <div class="tln-ed-story-hl">
                            <span class="tln-ed-story-hl-icon" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
                            <div>
                                <strong>Unified Access</strong>
                                <span>6 dedicated role portals in one platform</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tln-ed-story-copy" data-ed-reveal style="--ed-delay: 140ms;">
                    <p class="tln-ed-story-lead">
                        Tech Leaders Network (TLN) is a professional technology
                        ecosystem created to connect, empower, and develop IT
                        professionals, technology leaders, students,
                        entrepreneurs, startups, employers, and industry experts.
                    </p>

                    <div class="tln-ed-prose">
                        <p>
                            TLN aims to create a strong platform where people can
                            connect with the right network, learn from industry
                            leaders, discover career and business opportunities,
                            develop professionally, and contribute to the growth
                            of the technology ecosystem.
                        </p>

                        <p>
                            Starting in India with a vision for international
                            expansion, TLN brings together individuals and
                            organizations across the technology industry to
                            encourage meaningful networking, knowledge sharing,
                            collaboration, employment opportunities, leadership
                            development, and innovation.
                        </p>
                    </div>

                    <div class="tln-ed-story-callout">
                        <div class="tln-ed-story-callout-icon">
                            <i class="fa-solid fa-circle-nodes" aria-hidden="true"></i>
                        </div>
                        <div class="tln-ed-story-callout-text">
                            <strong>One Connected Community</strong>
                            <span>
                                People, knowledge and opportunities working together
                                for a better technology future.
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =====================================================
         3. VISION & MISSION (TWO ALTERNATING EDITORIAL CHAPTERS)
    ====================================================== --}}
    <section class="tln-ed-band tln-ed-band--tinted">
        <div class="tln-ed-wrap">

            <div class="tln-ed-intro-head" data-ed-reveal>
                <div class="tln-ed-kicker tln-ed-kicker--center">Our Direction</div>

                <h2 class="tln-ed-h2">
                    Building a Better <span>Technology Future</span>
                </h2>

                <p class="tln-ed-prose">
                    Our vision defines where we want to go, while our mission
                    guides how we create value for our community.
                </p>
            </div>

            <div class="tln-ed-chapters">

                {{-- Chapter 01: Vision --}}
                <div class="tln-ed-chapter">
                    <div class="tln-ed-photo tln-ed-photo--4x3" data-ed-media style="--ed-delay: 60ms;">
                        <img
                            src="{{ asset('assets/img/about-vision-editorial.webp') }}"
                            alt="Senior technology leaders reviewing a globally connected network ecosystem overlooking a skyline"
                            width="1120"
                            height="836"
                            decoding="async"
                        >
                    </div>

                    <div class="tln-ed-chapter-copy" data-ed-reveal style="--ed-delay: 120ms;">
                        <div class="tln-ed-chapter-tag">
                            <i class="fa-solid fa-globe" aria-hidden="true"></i>
                            <span>01 / OUR VISION</span>
                        </div>

                        <h3>A Globally Connected Technology Ecosystem</h3>

                        <div class="tln-ed-prose">
                            <p>
                                To build a globally connected technology ecosystem where
                                people, ideas, opportunities, and organizations come
                                together to create meaningful professional and economic
                                growth. Our long-term vision is to establish TLN as a
                                trusted global platform for technology professionals
                                and organizations, connecting talent and industry
                                across India and international markets.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Chapter 02: Mission --}}
                <div class="tln-ed-chapter tln-ed-chapter--mission">
                    <div class="tln-ed-chapter-copy" data-ed-reveal style="--ed-delay: 60ms;">
                        <div class="tln-ed-chapter-tag">
                            <i class="fa-solid fa-compass" aria-hidden="true"></i>
                            <span>02 / OUR MISSION</span>
                        </div>

                        <h3>Empowering People and Organizations</h3>

                        <div class="tln-ed-prose">
                            <p>
                                Our mission is to create meaningful networking
                                opportunities, provide access to industry knowledge,
                                support career and business development, encourage
                                leadership and innovation, connect talent with
                                opportunities, strengthen employer relationships,
                                build an inclusive technology community and gradually
                                expand TLN across international markets.
                            </p>
                        </div>
                    </div>

                    <div class="tln-ed-photo tln-ed-photo--16x9" data-ed-media style="--ed-delay: 120ms;">
                        <img
                            src="{{ asset('assets/img/about-mission-editorial.webp') }}"
                            alt="Senior technology mentor guiding engineers and startup builders in a sunlit workshop"
                            width="1280"
                            height="714"
                            decoding="async"
                        >
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =====================================================
         4. CORE PRINCIPLES (ANIMATED 4-ACROSS SQUARE CARDS)
    ====================================================== --}}
    <section class="tln-ed-band">
        <div class="tln-ed-wrap tln-ed-wrap--principles">

            <div class="tln-ed-intro-head" data-ed-reveal>
                <div class="tln-ed-kicker tln-ed-kicker--center">What Drives Us</div>

                <h2 class="tln-ed-h2">
                    Our Four Core <span>Principles</span>
                </h2>

                <p class="tln-ed-prose">
                    Everything we do is built around four simple principles
                    that help people and organizations move forward together.
                </p>
            </div>

            <div class="tln-ed-principles-grid">

                <article class="tln-ed-principle-card" data-theme="connect" data-ed-reveal style="--ed-delay: 40ms;">
                    <div class="tln-ed-principle-media">
                        <img
                            class="tln-ed-principle-img"
                            src="{{ asset('assets/img/about-principle-connect.webp') }}"
                            alt="Two technology professionals shaking hands across a conference table in a bright glass office"
                            width="960"
                            height="600"
                            decoding="async"
                        >
                        <div class="tln-ed-principle-float">
                            <span class="tln-ed-principle-num">01 &middot; CONNECT</span>
                            <span class="tln-ed-principle-icon" aria-hidden="true"><i class="fa-solid fa-people-group"></i></span>
                        </div>
                    </div>
                    <div class="tln-ed-principle-bar" aria-hidden="true"></div>
                    <div class="tln-ed-principle-body">
                        <div class="tln-ed-principle-head">
                            <h3>Connect</h3>
                            <span class="tln-ed-principle-dot" aria-hidden="true"></span>
                        </div>
                        <p>
                            Build meaningful professional relationships between
                            technology professionals, leaders, students,
                            entrepreneurs, startups and employers.
                        </p>
                    </div>
                </article>

                <article class="tln-ed-principle-card" data-theme="learn" data-ed-reveal style="--ed-delay: 110ms;">
                    <div class="tln-ed-principle-media">
                        <img
                            class="tln-ed-principle-img"
                            src="{{ asset('assets/img/about-principle-learn.webp') }}"
                            alt="Diverse software engineers and mentors exchanging knowledge during an interactive laptop workshop"
                            width="960"
                            height="600"
                            decoding="async"
                        >
                        <div class="tln-ed-principle-float">
                            <span class="tln-ed-principle-num">02 &middot; LEARN</span>
                            <span class="tln-ed-principle-icon" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                        </div>
                    </div>
                    <div class="tln-ed-principle-bar" aria-hidden="true"></div>
                    <div class="tln-ed-principle-body">
                        <div class="tln-ed-principle-head">
                            <h3>Learn</h3>
                            <span class="tln-ed-principle-dot" aria-hidden="true"></span>
                        </div>
                        <p>
                            Continuously develop knowledge and skills through
                            industry insights, mentorship, training, workshops
                            and learning opportunities.
                        </p>
                    </div>
                </article>

                <article class="tln-ed-principle-card" data-theme="grow" data-ed-reveal style="--ed-delay: 180ms;">
                    <div class="tln-ed-principle-media">
                        <img
                            class="tln-ed-principle-img"
                            src="{{ asset('assets/img/about-principle-grow.webp') }}"
                            alt="Tech startup builders planning innovation and business growth alongside a strategy board"
                            width="960"
                            height="600"
                            decoding="async"
                        >
                        <div class="tln-ed-principle-float">
                            <span class="tln-ed-principle-num">03 &middot; GROW</span>
                            <span class="tln-ed-principle-icon" aria-hidden="true"><i class="fa-solid fa-arrow-trend-up"></i></span>
                        </div>
                    </div>
                    <div class="tln-ed-principle-bar" aria-hidden="true"></div>
                    <div class="tln-ed-principle-body">
                        <div class="tln-ed-principle-head">
                            <h3>Grow</h3>
                            <span class="tln-ed-principle-dot" aria-hidden="true"></span>
                        </div>
                        <p>
                            Create opportunities for professional development,
                            career advancement, entrepreneurship, leadership
                            and business growth.
                        </p>
                    </div>
                </article>

                <article class="tln-ed-principle-card" data-theme="lead" data-ed-reveal style="--ed-delay: 250ms;">
                    <div class="tln-ed-principle-media">
                        <img
                            class="tln-ed-principle-img"
                            src="{{ asset('assets/img/about-principle-lead.webp') }}"
                            alt="Senior technology leader guiding an executive team in a glass boardroom overlooking the skyline"
                            width="960"
                            height="600"
                            decoding="async"
                        >
                        <div class="tln-ed-principle-float">
                            <span class="tln-ed-principle-num">04 &middot; LEAD</span>
                            <span class="tln-ed-principle-icon" aria-hidden="true"><i class="fa-solid fa-award"></i></span>
                        </div>
                    </div>
                    <div class="tln-ed-principle-bar" aria-hidden="true"></div>
                    <div class="tln-ed-principle-body">
                        <div class="tln-ed-principle-head">
                            <h3>Lead</h3>
                            <span class="tln-ed-principle-dot" aria-hidden="true"></span>
                        </div>
                        <p>
                            Develop the next generation of technology leaders
                            through innovation, collaboration and responsible
                            contributions to the industry.
                        </p>
                    </div>
                </article>

            </div>

        </div>
    </section>

    {{-- =====================================================
         4B. THE PHILOSOPHY BEHIND TLN (STANDARD OPEN HORIZONTAL PILLAR TRACK)
    ====================================================== --}}
    <section class="tln-ed-phil-section">
        <div class="tln-ed-wrap">

            <div class="tln-ed-intro-head" data-ed-reveal>
                <div class="tln-ed-kicker tln-ed-kicker--center">What We Believe</div>

                <h2 class="tln-ed-h2">
                    The Philosophy Behind <span>TLN</span>
                </h2>

                <p class="tln-ed-prose">
                    Our core philosophy shapes how we connect people,
                    share knowledge and create meaningful progress.
                </p>
            </div>

            <div class="tln-ed-phil-timeline">

                <div class="tln-ed-phil-step-col" data-ed-reveal style="--ed-delay: 40ms;">
                    <div class="tln-ed-phil-marker">
                        <span class="tln-ed-phil-circle" aria-hidden="true"><i class="fa-solid fa-people-arrows"></i></span>
                        <span class="tln-ed-phil-step-num">01</span>
                    </div>
                    <div class="tln-ed-phil-rule" aria-hidden="true"></div>
                    <h3>CONNECT</h3>
                    <p>
                        Build meaningful professional relationships
                        that bring people and opportunities together.
                    </p>
                </div>

                <div class="tln-ed-phil-step-col" data-ed-reveal style="--ed-delay: 110ms;">
                    <div class="tln-ed-phil-marker">
                        <span class="tln-ed-phil-circle" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                        <span class="tln-ed-phil-step-num">02</span>
                    </div>
                    <div class="tln-ed-phil-rule" aria-hidden="true"></div>
                    <h3>LEARN</h3>
                    <p>
                        Continuously develop knowledge and skills
                        through learning and knowledge sharing.
                    </p>
                </div>

                <div class="tln-ed-phil-step-col" data-ed-reveal style="--ed-delay: 180ms;">
                    <div class="tln-ed-phil-marker">
                        <span class="tln-ed-phil-circle" aria-hidden="true"><i class="fa-solid fa-arrow-trend-up"></i></span>
                        <span class="tln-ed-phil-step-num">03</span>
                    </div>
                    <div class="tln-ed-phil-rule" aria-hidden="true"></div>
                    <h3>GROW</h3>
                    <p>
                        Create opportunities for professional,
                        personal and business growth.
                    </p>
                </div>

                <div class="tln-ed-phil-step-col" data-ed-reveal style="--ed-delay: 250ms;">
                    <div class="tln-ed-phil-marker">
                        <span class="tln-ed-phil-circle" aria-hidden="true"><i class="fa-solid fa-compass"></i></span>
                        <span class="tln-ed-phil-step-num">04</span>
                    </div>
                    <div class="tln-ed-phil-rule" aria-hidden="true"></div>
                    <h3>LEAD</h3>
                    <p>
                        Develop people who can shape the future
                        of technology through responsible leadership.
                    </p>
                </div>

            </div>

        </div>
    </section>

    {{-- =====================================================
         5. MISSION IN ACTION (3-PER-ROW SLIDESHOW WITH SIDE ARROWS)
    ====================================================== --}}
    <section class="tln-ed-band tln-ed-band--tinted">
        <div class="tln-ed-wrap tln-ed-wrap--principles">

            <div class="tln-ed-intro-head" data-ed-reveal>
                <div class="tln-ed-kicker tln-ed-kicker--center">What We Work Towards</div>

                <h2 class="tln-ed-h2">
                    Our Mission in <span>Action</span>
                </h2>

                <p class="tln-ed-prose">
                    We focus on creating practical pathways for people,
                    businesses and the wider technology community.
                </p>
            </div>

            <div class="tln-ed-mission-slider" data-ed-reveal role="region" aria-roledescription="carousel" aria-label="Our Mission in Action">
                <div class="tln-ed-mission-stage">
                    <button
                        type="button"
                        class="tln-ed-mission-arrow tln-ed-mission-arrow--prev"
                        aria-label="Previous mission principles"
                    >
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>

                    <div class="tln-ed-mission-viewport">
                        <div class="tln-ed-mission-grid">

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-people-arrows"></i></span>
                                    <span class="tln-ed-mission-num">01</span>
                                </div>
                                <h3>Connect People</h3>
                                <p>
                                    Create meaningful networking opportunities between
                                    technology professionals, leaders, entrepreneurs,
                                    students, startups and employers.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-book-open-reader"></i></span>
                                    <span class="tln-ed-mission-num">02</span>
                                </div>
                                <h3>Enable Continuous Learning</h3>
                                <p>
                                    Provide access to industry knowledge, mentorship,
                                    training, workshops, conferences and continuous
                                    learning opportunities.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-arrow-trend-up"></i></span>
                                    <span class="tln-ed-mission-num">03</span>
                                </div>
                                <h3>Support Professional Growth</h3>
                                <p>
                                    Support career development, skill enhancement,
                                    entrepreneurship, leadership development
                                    and new opportunities.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></span>
                                    <span class="tln-ed-mission-num">04</span>
                                </div>
                                <h3>Create Opportunities</h3>
                                <p>
                                    Build pathways for employment, internships,
                                    recruitment, freelancing, entrepreneurship,
                                    partnerships and business development.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-building"></i></span>
                                    <span class="tln-ed-mission-num">05</span>
                                </div>
                                <h3>Support Employers</h3>
                                <p>
                                    Help organizations connect with skilled talent,
                                    strengthen employer branding, improve access to
                                    technology professionals and build industry relationships.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></span>
                                    <span class="tln-ed-mission-num">06</span>
                                </div>
                                <h3>Build a Strong Community</h3>
                                <p>
                                    Create an inclusive, collaborative ecosystem
                                    where members share knowledge, experiences,
                                    ideas, resources and opportunities.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-lightbulb"></i></span>
                                    <span class="tln-ed-mission-num">07</span>
                                </div>
                                <h3>Encourage Leadership</h3>
                                <p>
                                    Develop future technology leaders by encouraging
                                    leadership, innovation, collaboration and
                                    responsible industry contributions.
                                </p>
                            </article>

                            <article class="tln-ed-mission-box">
                                <div class="tln-ed-mission-top">
                                    <span class="tln-ed-mission-icon" aria-hidden="true"><i class="fa-solid fa-globe"></i></span>
                                    <span class="tln-ed-mission-num">08</span>
                                </div>
                                <h3>Expand Globally</h3>
                                <p>
                                    Build a strong technology community in India
                                    and gradually establish TLN's presence across
                                    international markets.
                                </p>
                            </article>

                        </div>
                    </div>

                    <button
                        type="button"
                        class="tln-ed-mission-arrow tln-ed-mission-arrow--next"
                        aria-label="Next mission principles"
                    >
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="tln-ed-mission-dots" aria-label="Slide pagination"></div>
            </div>

        </div>
    </section>

    {{-- =====================================================
         6. OUR ECOSYSTEM & APPROACH (STANDARD SPLIT LAYOUT)
    ====================================================== --}}
    <section class="tln-ed-band tln-ed-eco-section">
        <div class="tln-ed-wrap">

            <div class="tln-ed-intro-head" data-ed-reveal>
                <div class="tln-ed-kicker tln-ed-kicker--center">Our Approach</div>

                <h2 class="tln-ed-h2">
                    A Complete Ecosystem for the
                    <span>Technology Industry</span>
                </h2>

                <p class="tln-ed-prose">
                    TLN is designed to be more than an IT association
                    or a job platform. It brings together professionals,
                    leaders, students, entrepreneurs, employers,
                    startups, mentors and technology organizations
                    in one connected ecosystem.
                </p>
            </div>

            <div class="tln-ed-eco-std">

                <div class="tln-ed-eco-std-copy" data-ed-reveal style="--ed-delay: 60ms;">
                    <h3>Connecting every part of the technology community.</h3>

                    <div class="tln-ed-prose">
                        <p>
                            Our approach emphasizes professional development,
                            opportunity creation, collaboration, leadership
                            and long-term ecosystem building.
                        </p>

                        <p>
                            TLN encourages meaningful relationships between
                            individuals and organizations at different stages
                            of their professional journey.
                        </p>
                    </div>

                    <div class="tln-ed-eco-list">
                        <div class="tln-ed-eco-list-item">
                            <span class="tln-ed-eco-list-icon" aria-hidden="true"><i class="fa-solid fa-user-tie"></i></span>
                            <span>Technology professionals and industry leaders</span>
                        </div>

                        <div class="tln-ed-eco-list-item">
                            <span class="tln-ed-eco-list-icon" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></span>
                            <span>Students and aspiring professionals</span>
                        </div>

                        <div class="tln-ed-eco-list-item">
                            <span class="tln-ed-eco-list-icon" aria-hidden="true"><i class="fa-solid fa-building"></i></span>
                            <span>Employers, recruiters and organizations</span>
                        </div>

                        <div class="tln-ed-eco-list-item">
                            <span class="tln-ed-eco-list-icon" aria-hidden="true"><i class="fa-solid fa-rocket"></i></span>
                            <span>Startups, entrepreneurs and freelancers</span>
                        </div>

                        <div class="tln-ed-eco-list-item">
                            <span class="tln-ed-eco-list-icon" aria-hidden="true"><i class="fa-solid fa-chalkboard-user"></i></span>
                            <span>Mentors and industry experts</span>
                        </div>
                    </div>
                </div>

                <div class="tln-ed-eco-frame" data-ed-media style="--ed-delay: 120ms;">
                    <img
                        src="{{ asset('assets/img/about-ecosystem-standard.webp') }}"
                        alt="Connected Tech Leaders Network ecosystem hub linking students, employers, mentors, startups and global industry"
                        width="1080"
                        height="810"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

            </div>

        </div>
    </section>

    {{-- =====================================================
         7. MODERN SPLIT CLOSING CTA WITH ORIGINAL PHOTOGRAPHY
    ====================================================== --}}
    <section class="tln-ed-cta-band">
        <div class="tln-ed-wrap">
            <div class="tln-ed-cta-shell" data-ed-reveal>

                <div class="tln-ed-cta-content">
                    <div class="tln-ed-cta-brand">
                        Tech Leaders Network (TLN)
                    </div>

                    <h2>
                        People. Knowledge. Opportunities.
                        <span>Growth.</span>
                    </h2>

                    <div class="tln-ed-cta-tagline">
                        <span>CONNECT</span>
                        <span>LEARN</span>
                        <span>GROW</span>
                        <span>LEAD</span>
                    </div>

                    <p class="tln-ed-cta-copy">
                        A professional technology ecosystem connecting people,
                        knowledge, opportunities and organizations for meaningful
                        growth in India and across the world.
                    </p>

                    <div class="tln-ed-cta-actions">
                        <a href="{{ route('registration') }}" class="tln-ed-cta-btn tln-ed-cta-btn--primary">
                            Become a Member
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('members') }}" class="tln-ed-cta-btn tln-ed-cta-btn--ghost">
                            Explore Member Guide
                        </a>
                    </div>
                </div>

                <div class="tln-ed-cta-media" data-ed-media style="--ed-delay: 100ms;">
                    <img
                        src="{{ asset('assets/img/about-cta-community.webp') }}"
                        alt="Diverse students, engineers, entrepreneurs and mentors walking together inside a sunlit campus atrium"
                        width="1040"
                        height="777"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

            </div>
        </div>
    </section>

</div>

@endsection

@push('scripts')
<script>
(function () {
    const targets = Array.from(document.querySelectorAll('.tln-ed-about [data-ed-reveal], .tln-ed-about [data-ed-media]'));
    if (!targets.length) return;

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion || typeof IntersectionObserver === 'undefined') {
        targets.forEach(function (el) { el.classList.add('is-visible'); });
        return;
    }

    const revealInView = function () {
        const vh = window.innerHeight || document.documentElement.clientHeight;
        targets.forEach(function (el) {
            if (el.classList.contains('is-visible')) return;
            const rect = el.getBoundingClientRect();
            if (rect.top <= vh - 30) {
                el.classList.add('is-visible');
            }
        });
    };

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -36px 0px' });

    targets.forEach(function (el) { observer.observe(el); });
    window.addEventListener('scroll', revealInView, { passive: true });
    requestAnimationFrame(revealInView);
    setTimeout(function () {
        targets.forEach(function (el) { el.classList.add('is-visible'); });
    }, 1800);
})();

(function () {
    const slider = document.querySelector('.tln-ed-mission-slider');
    if (!slider) return;

    const viewport = slider.querySelector('.tln-ed-mission-viewport');
    const track = slider.querySelector('.tln-ed-mission-grid');
    const cards = Array.from(slider.querySelectorAll('.tln-ed-mission-box'));
    const prevBtn = slider.querySelector('.tln-ed-mission-arrow--prev');
    const nextBtn = slider.querySelector('.tln-ed-mission-arrow--next');
    const dotsWrap = slider.querySelector('.tln-ed-mission-dots');
    if (!viewport || !track || !cards.length || !prevBtn || !nextBtn || !dotsWrap) return;

    let currentStop = 0;
    let stops = [0];

    const getVisibleCols = function () {
        const raw = getComputedStyle(track).getPropertyValue('--m-cols');
        return Math.max(1, parseInt(raw, 10) || 3);
    };

    const computeStops = function (cols) {
        if (cols >= cards.length) return [0];
        const list = [];
        for (let i = 0; i <= cards.length - cols; i += cols) {
            list.push(i);
        }
        const last = cards.length - cols;
        if (list[list.length - 1] !== last) {
            list.push(last);
        }
        return list;
    };

    const renderDots = function () {
        dotsWrap.innerHTML = '';
        stops.forEach(function (_, idx) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'tln-ed-mission-dot' + (idx === currentStop ? ' is-active' : '');
            dot.setAttribute('aria-label', 'Show mission slide ' + (idx + 1));
            dot.addEventListener('click', function () {
                currentStop = idx;
                applySlide();
            });
            dotsWrap.appendChild(dot);
        });
    };

    const applySlide = function () {
        const startIdx = stops[currentStop] || 0;
        const baseLeft = cards[0].offsetLeft;
        const targetLeft = cards[startIdx].offsetLeft - baseLeft;
        const maxShift = Math.max(0, track.scrollWidth - viewport.clientWidth);
        const shift = Math.min(maxShift, Math.max(0, targetLeft));
        track.style.transform = 'translate3d(' + (-shift) + 'px, 0, 0)';

        Array.from(dotsWrap.children).forEach(function (dot, idx) {
            dot.classList.toggle('is-active', idx === currentStop);
        });
    };

    const rebuild = function (preserveCardIdx) {
        const cols = getVisibleCols();
        stops = computeStops(cols);
        if (typeof preserveCardIdx === 'number') {
            let best = 0;
            stops.forEach(function (s, idx) {
                if (s <= preserveCardIdx) best = idx;
            });
            currentStop = best;
        } else {
            currentStop = Math.min(currentStop, stops.length - 1);
        }
        renderDots();
        applySlide();
    };

    prevBtn.addEventListener('click', function () {
        currentStop = currentStop > 0 ? currentStop - 1 : stops.length - 1;
        applySlide();
    });

    nextBtn.addEventListener('click', function () {
        currentStop = currentStop < stops.length - 1 ? currentStop + 1 : 0;
        applySlide();
    });

    slider.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') {
            e.preventDefault();
            prevBtn.click();
        } else if (e.key === 'ArrowRight') {
            e.preventDefault();
            nextBtn.click();
        }
    });

    let touchStartX = 0;
    viewport.addEventListener('touchstart', function (e) {
        if (e.touches && e.touches.length) {
            touchStartX = e.touches[0].clientX;
        }
    }, { passive: true });

    viewport.addEventListener('touchend', function (e) {
        if (!e.changedTouches || !e.changedTouches.length) return;
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 40) {
            if (dx < 0) nextBtn.click();
            else prevBtn.click();
        }
    }, { passive: true });

    let resizeTimer = null;
    window.addEventListener('resize', function () {
        const activeCard = stops[currentStop] || 0;
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            rebuild(activeCard);
        }, 60);
    });

    rebuild();
})();
</script>
@endpush
