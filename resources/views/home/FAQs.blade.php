@extends('layouts.app')

@section('title', 'FAQs | Tech Leaders Network')

@section('content')

<style>
/* =========================================================
   TLN FAQ PAGE — EXECUTIVE KNOWLEDGE BASE DESIGN
========================================================= */

.tln-faq-page {
    --faq-bg: #f6f8fc;
    --faq-surface: #ffffff;
    --faq-navy: #0b1c3d;
    --faq-ink: #1e293b;
    --faq-muted: #475569;
    --faq-subtle: #64748b;
    --faq-border: #e2e8f0;
    --faq-primary: #2563eb;
    --faq-primary-dark: #1d4ed8;
    --faq-primary-soft: #eff6ff;

    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    color: var(--faq-ink);
    background: var(--faq-bg);
    padding-bottom: 72px;
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

.tln-faq-page *,
.tln-faq-page *::before,
.tln-faq-page *::after {
    box-sizing: border-box;
}

/* EXECUTIVE CENTERED HERO */
:root:root .tln-faq-page .tln-faq-hero {
    position: relative;
    isolation: isolate;
    display: block;
    min-height: 0;
    overflow: clip;
    padding: clamp(48px, 5.5vw, 72px) 0 clamp(44px, 5vw, 62px);
    text-align: center;
    color: var(--faq-navy);
    background: linear-gradient(180deg, #eff5ff 0%, #f8fbff 64%, #ffffff 100%);
    border-bottom: 1px solid var(--faq-border);
}

:root:root .tln-faq-page .tln-faq-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background-image:
        linear-gradient(rgba(37, 99, 235, 0.045) 1px, transparent 1px),
        linear-gradient(90deg, rgba(37, 99, 235, 0.045) 1px, transparent 1px);
    background-size: 46px 46px;
    -webkit-mask-image: radial-gradient(ellipse 80% 80% at 50% 40%, #000 30%, transparent 90%);
    mask-image: radial-gradient(ellipse 80% 80% at 50% 40%, #000 30%, transparent 90%);
    pointer-events: none;
}

:root:root .tln-faq-page .tln-faq-hero::after {
    content: "";
    position: absolute;
    top: -120px;
    left: 50%;
    transform: translateX(-50%);
    width: 780px;
    height: 360px;
    z-index: -1;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(37, 99, 235, 0.14) 0%, rgba(99, 102, 241, 0.07) 48%, transparent 74%);
    pointer-events: none;
}

:root:root .tln-faq-page .tln-faq-hero-blobs {
    position: absolute;
    inset: 0;
    z-index: -1;
    overflow: clip;
    pointer-events: none;
}

:root:root .tln-faq-page .tln-faq-hero-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(48px);
}

:root:root .tln-faq-page .tln-faq-hero-blob--blue {
    top: -110px;
    left: -80px;
    width: 420px;
    height: 420px;
    background: radial-gradient(circle, rgba(147, 197, 253, 0.42) 0%, rgba(191, 219, 254, 0.16) 62%, transparent 82%);
}

:root:root .tln-faq-page .tln-faq-hero-blob--lavender {
    top: -80px;
    right: -70px;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(196, 181, 253, 0.36) 0%, rgba(221, 214, 254, 0.15) 62%, transparent 82%);
}

:root:root .tln-faq-page .tln-faq-hero-blob--mint {
    bottom: -140px;
    left: 44%;
    transform: translateX(-50%);
    width: 440px;
    height: 340px;
    background: radial-gradient(circle, rgba(167, 243, 208, 0.30) 0%, rgba(165, 243, 252, 0.14) 62%, transparent 82%);
}

:root:root .tln-faq-page .tln-faq-hero-center {
    max-width: 740px;
    margin: 0 auto;
    text-align: center;
}

:root:root .tln-faq-page .tln-faq-eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    margin-bottom: 16px;
    padding: 6px 15px;
    border: 1px solid rgba(37, 99, 235, 0.22);
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.08);
    color: var(--faq-primary-dark);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

:root:root .tln-faq-page .tln-faq-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--faq-primary);
    box-shadow: 0 0 0 3px rgba(44, 64, 109, 0.18);
    flex-shrink: 0;
}

:root:root .tln-faq-page .tln-faq-hero h1 {
    margin: 0 0 14px;
    color: var(--faq-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(31px, 4vw, 46px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.028em;
}

:root:root .tln-faq-page .tln-faq-hero h1 span {
    color: var(--faq-primary);
}

:root:root .tln-faq-page .tln-faq-hero p {
    max-width: 56ch;
    margin: 0 auto;
    color: var(--faq-muted);
    font-size: 15.5px;
    line-height: 1.72;
}

/* CENTERED COMMAND SEARCH BAR */
:root:root .tln-faq-page .tln-faq-container {
    width: calc(100% - 36px);
    max-width: 1180px;
    margin: 0 auto;
}

:root:root .tln-faq-page .tln-faq-search-section {
    position: relative;
    z-index: 2;
    max-width: 680px;
    margin: 26px auto 0;
}

:root:root .tln-faq-page .tln-faq-search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    padding: 6px 6px 6px 18px;
    border: 1px solid #d5dfef;
    border-radius: 16px;
    background: #ffffff;
    box-shadow:
        0 18px 38px -12px rgba(15, 23, 42, 0.12),
        0 4px 12px rgba(37, 99, 235, 0.05);
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

:root:root .tln-faq-page .tln-faq-search-box:focus-within {
    border-color: var(--faq-primary);
    box-shadow:
        0 20px 42px -12px rgba(15, 23, 42, 0.14),
        0 0 0 4px rgba(37, 99, 235, 0.12);
}

:root:root .tln-faq-page .tln-faq-search-icon {
    flex-shrink: 0;
    color: var(--faq-primary);
    font-size: 17px;
}

/* 16px keeps mobile browsers from zooming on focus */
:root:root .tln-faq-page .tln-faq-search-input {
    display: block;
    width: 100%;
    min-width: 0;
    height: 42px;
    margin: 0;
    padding: 5px 0;
    border: 0 !important;
    outline: none !important;
    background: transparent !important;
    color: var(--faq-navy);
    font-family: inherit;
    font-size: 16px !important;
    font-weight: 500;
    line-height: 1.5;
    box-shadow: none !important;
    -webkit-appearance: none;
    appearance: none;
}

:root:root .tln-faq-page .tln-faq-search-input::placeholder {
    color: #94a3b8;
    font-weight: 400;
}

:root:root .tln-faq-page .tln-faq-search-input::-webkit-search-decoration,
:root:root .tln-faq-page .tln-faq-search-input::-webkit-search-cancel-button,
:root:root .tln-faq-page .tln-faq-search-input::-webkit-search-results-button,
:root:root .tln-faq-page .tln-faq-search-input::-webkit-search-results-decoration {
    -webkit-appearance: none;
    appearance: none;
}

:root:root .tln-faq-page .tln-faq-search-clear {
    display: none;
    align-items: center;
    justify-content: center;
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    border: 0;
    border-radius: 50%;
    background: #f1f5f9;
    color: var(--faq-subtle);
    font-size: 12px;
    cursor: pointer;
    transition: background-color 0.2s ease, color 0.2s ease;
}

:root:root .tln-faq-page .tln-faq-search-clear.visible {
    display: inline-flex;
}

:root:root .tln-faq-page .tln-faq-search-clear:hover {
    background: #e2e8f0;
    color: var(--faq-navy);
}

:root:root .tln-faq-page .tln-faq-search-submit {
    flex-shrink: 0;
    height: 40px;
    padding: 0 20px;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 6px 16px rgba(37, 99, 235, 0.24);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

:root:root .tln-faq-page .tln-faq-search-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.32);
}

:root:root .tln-faq-page .tln-faq-quick-tags {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
}

:root:root .tln-faq-page .tln-faq-quick-label {
    font-size: 12px;
    font-weight: 600;
    color: var(--faq-subtle);
}

:root:root .tln-faq-page .tln-faq-quick-tag {
    padding: 4px 12px;
    border: 1px solid #dbe4f2;
    border-radius: 999px;
    background: #ffffff;
    color: var(--faq-muted);
    font-family: inherit;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
}

:root:root .tln-faq-page .tln-faq-quick-tag:hover {
    border-color: rgba(37, 99, 235, 0.4);
    background: var(--faq-primary-soft);
    color: var(--faq-primary-dark);
}

/* CENTERED QUICK-JUMP TOPIC CARDS */
:root:root .tln-faq-page .tln-faq-hero-topics {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    max-width: 1060px;
    margin: 34px auto 0;
    text-align: left;
}

:root:root .tln-faq-page .tln-faq-hero-topic {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    padding: 14px 16px;
    border: 1px solid var(--faq-border);
    border-radius: 15px;
    background: #ffffff;
    box-shadow: 0 8px 20px -6px rgba(15, 23, 42, 0.06);
    font-family: inherit;
    text-align: left;
    cursor: pointer;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

:root:root .tln-faq-page .tln-faq-hero-topic:hover {
    border-color: rgba(37, 99, 235, 0.42);
    box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.13);
    transform: translateY(-2px);
}

:root:root .tln-faq-page .tln-faq-hero-topic-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--faq-primary-soft);
    color: var(--faq-primary);
    font-size: 16px;
}

:root:root .tln-faq-page .tln-faq-hero-topic-meta {
    min-width: 0;
    flex: 1 1 auto;
}

:root:root .tln-faq-page .tln-faq-hero-topic-title {
    display: block;
    color: var(--faq-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1.25;
}

:root:root .tln-faq-page .tln-faq-hero-topic-sub {
    display: block;
    margin-top: 2px;
    color: var(--faq-subtle);
    font-size: 11.5px;
    font-weight: 500;
    line-height: 1.3;
}

/* SPLIT WORKSPACE */
.tln-faq-workspace {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    align-items: start;
    gap: 34px;
    padding-top: 42px;
}

/* LEFT STICKY SIDEBAR */
.tln-faq-sidebar {
    position: sticky;
    top: 96px;
    display: flex;
    flex-direction: column;
    gap: 18px;
    min-width: 0;
}

.tln-faq-nav-card {
    padding: 18px;
    border: 1px solid var(--faq-border);
    border-radius: 18px;
    background: var(--faq-surface);
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
}

.tln-faq-nav-title {
    margin: 0 0 12px;
    padding: 0 6px;
    color: var(--faq-subtle);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.tln-faq-categories {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.tln-faq-category {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    padding: 10px 12px;
    border: 1px solid transparent;
    border-radius: 12px;
    background: transparent;
    color: var(--faq-muted);
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    touch-action: manipulation;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.tln-faq-category-left {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.tln-faq-category-left i {
    flex-shrink: 0;
    font-size: 14px;
    color: var(--faq-subtle);
    transition: color 0.2s ease;
}

.tln-faq-category-count {
    flex-shrink: 0;
    min-width: 24px;
    padding: 2px 7px;
    border-radius: 999px;
    background: #f1f5f9;
    color: var(--faq-subtle);
    font-size: 11.5px;
    font-weight: 700;
    text-align: center;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.tln-faq-category:hover {
    background: #f8fafc;
    color: var(--faq-navy);
}

.tln-faq-category:hover .tln-faq-category-left i {
    color: var(--faq-primary);
}

.tln-faq-category.active {
    background: var(--faq-primary-soft);
    border-color: rgba(37, 99, 235, 0.22);
    color: var(--faq-primary-dark);
}

.tln-faq-category.active .tln-faq-category-left i {
    color: var(--faq-primary);
}

.tln-faq-category.active .tln-faq-category-count {
    background: var(--faq-primary);
    color: #ffffff;
}

.tln-faq-side-help {
    padding: 20px;
    border: 1px solid var(--faq-border);
    border-radius: 18px;
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
}

.tln-faq-side-help h3 {
    margin: 0 0 6px;
    color: var(--faq-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 15px;
    font-weight: 700;
}

.tln-faq-side-help p {
    margin: 0 0 14px;
    color: var(--faq-muted);
    font-size: 12.5px;
    line-height: 1.6;
}

.tln-faq-side-links {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.tln-faq-side-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #ffffff;
    color: var(--faq-navy) !important;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none !important;
    transition: border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
}

.tln-faq-side-link i {
    color: var(--faq-primary);
    font-size: 12px;
}

.tln-faq-side-link:hover {
    border-color: var(--faq-primary);
    color: var(--faq-primary-dark) !important;
    transform: translateX(2px);
}

/* RIGHT ACCORDION AREA */
.tln-faq-main {
    min-width: 0;
}

.tln-faq-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--faq-border);
}

.tln-faq-toolbar-title {
    margin: 0;
    color: var(--faq-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.3;
}

.tln-faq-toolbar-meta {
    display: flex;
    align-items: center;
    gap: 12px;
}

.tln-faq-result-count {
    color: var(--faq-subtle);
    font-size: 13px;
    font-weight: 500;
}

.tln-faq-expand-all {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border: 1px solid var(--faq-border);
    border-radius: 999px;
    background: #ffffff;
    color: var(--faq-ink);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
}

.tln-faq-expand-all:hover {
    border-color: var(--faq-primary);
    background: var(--faq-primary-soft);
    color: var(--faq-primary-dark);
}

/* ACCORDION CARDS */
.tln-faq-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.tln-faq-item {
    border: 1px solid var(--faq-border);
    border-radius: 16px;
    background: var(--faq-surface);
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.025);
    transition: border-color 0.22s ease, box-shadow 0.22s ease, background-color 0.22s ease;
}

.tln-faq-item:hover {
    border-color: rgba(37, 99, 235, 0.32);
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
}

.tln-faq-item.open {
    border-color: rgba(37, 99, 235, 0.48);
    background: #ffffff;
    box-shadow: 0 12px 28px rgba(37, 99, 235, 0.09);
}

.tln-faq-item[hidden] {
    display: none !important;
}

.tln-faq-question {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    width: 100%;
    padding: 18px 20px;
    border: 0 !important;
    border-radius: 16px;
    background: transparent !important;
    color: var(--faq-navy);
    font-family: inherit;
    text-align: left;
    box-shadow: none !important;
    cursor: pointer;
    touch-action: manipulation;
}

.tln-faq-question:focus-visible {
    outline: 2px solid var(--faq-primary) !important;
    outline-offset: -3px;
}

.tln-faq-question-text {
    display: flex;
    align-items: center;
    gap: 14px;
    flex: 1 1 auto;
    min-width: 0;
}

.tln-faq-number {
    display: inline-flex;
    flex: 0 0 34px;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: var(--faq-primary-soft);
    color: var(--faq-primary-dark);
    font-size: 12px;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.tln-faq-item.open .tln-faq-number {
    background: var(--faq-primary);
    color: #ffffff;
}

.tln-faq-q-title {
    color: var(--faq-navy);
    font-size: 15px;
    font-weight: 600;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.tln-faq-right-meta {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
}

.tln-faq-cat-pill {
    padding: 4px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    color: var(--faq-subtle);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.01em;
}

.tln-faq-item.open .tln-faq-cat-pill {
    background: var(--faq-primary-soft);
    color: var(--faq-primary-dark);
}

.tln-faq-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #f1f5f9;
    color: var(--faq-ink);
    font-size: 18px;
    font-weight: 500;
    line-height: 1;
    transition: transform 0.22s ease, background-color 0.22s ease, color 0.22s ease;
}

.tln-faq-item.open .tln-faq-toggle {
    transform: rotate(45deg);
    background: var(--faq-primary-soft);
    color: var(--faq-primary-dark);
}

:root:root .tln-faq-page .tln-faq-answer {
    display: block;
    width: 100%;
    height: auto !important;
    max-height: none !important;
    min-height: 0;
    overflow: visible !important;
    padding: 0 22px 20px 68px;
    color: var(--faq-muted);
    font-size: 14.5px;
    line-height: 1.75;
    overflow-wrap: anywhere;
}

:root:root .tln-faq-page .tln-faq-answer[hidden] {
    display: none !important;
}

.tln-faq-answer p {
    max-width: 68ch;
    margin: 0;
    padding-top: 14px;
    border-top: 1px solid #f1f5f9;
}

/* EMPTY STATE */
.tln-faq-empty {
    display: none;
    padding: 44px 24px;
    border: 1px dashed #cbd5e1;
    border-radius: 16px;
    background: #ffffff;
    text-align: center;
}

.tln-faq-empty.show {
    display: block;
}

.tln-faq-empty i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    margin-bottom: 12px;
    border-radius: 14px;
    background: var(--faq-primary-soft);
    color: var(--faq-primary);
    font-size: 20px;
}

.tln-faq-empty h3 {
    margin: 0 0 6px;
    color: var(--faq-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 18px;
    font-weight: 700;
}

.tln-faq-empty p {
    margin: 0 0 18px;
    color: var(--faq-subtle);
    font-size: 14px;
}

.tln-faq-reset-btn {
    padding: 9px 18px;
    border: 1px solid var(--faq-primary);
    border-radius: 999px;
    background: var(--faq-primary);
    color: #ffffff;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

/* EXECUTIVE BOTTOM SUPPORT BANNER */
.tln-faq-contact {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 24px;
    margin-top: 52px;
    padding: 36px 40px;
    border-radius: 22px;
    background:
        radial-gradient(circle at 85% 20%, rgba(59, 130, 246, 0.28) 0%, transparent 45%),
        linear-gradient(135deg, #061838 0%, #0f2f6b 65%, #19459c 100%);
    color: #ffffff;
    box-shadow: 0 22px 48px -12px rgba(11, 28, 61, 0.28);
}

.tln-faq-contact-copy {
    max-width: 560px;
}

.tln-faq-contact-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 10px;
    padding: 5px 12px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.1);
    color: #dbeafe;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.tln-faq-contact h2 {
    margin: 0 0 8px;
    color: #ffffff;
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(22px, 2.5vw, 28px);
    font-weight: 700;
}

.tln-faq-contact p {
    margin: 0;
    color: #cbd5e1;
    font-size: 14.5px;
    line-height: 1.65;
}

.tln-faq-contact-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.tln-faq-contact-btn {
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
    text-decoration: none !important;
    box-shadow: 0 10px 24px rgba(37, 99, 235, 0.34);
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.tln-faq-contact-btn:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
}

.tln-faq-contact-btn--ghost {
    border-color: rgba(255, 255, 255, 0.28);
    background: rgba(255, 255, 255, 0.08);
    box-shadow: none;
}

.tln-faq-contact-btn--ghost:hover {
    background: rgba(255, 255, 255, 0.16);
}

/* TABLET BREAKPOINT */
@media (max-width: 959px) {
    :root:root .tln-faq-page .tln-faq-hero {
        padding: 42px 0;
    }

    :root:root .tln-faq-page .tln-faq-hero-topics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 26px;
    }

    .tln-faq-workspace {
        grid-template-columns: 1fr;
        gap: 24px;
        padding-top: 30px;
    }

    .tln-faq-sidebar {
        position: static;
    }

    .tln-faq-side-help {
        display: none;
    }

    .tln-faq-nav-card {
        padding: 14px;
    }

    .tln-faq-categories {
        flex-direction: row;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tln-faq-category {
        width: auto;
        padding: 8px 13px;
        border: 1px solid var(--faq-border);
        border-radius: 999px;
        background: #ffffff;
        font-size: 13px;
    }

    .tln-faq-category-left i {
        display: none;
    }

    .tln-faq-contact {
        padding: 28px 24px;
    }
}

/* MOBILE BREAKPOINT */
@media (max-width: 600px) {
    :root:root .tln-faq-page .tln-faq-hero {
        padding: 36px 0 34px;
    }

    :root:root .tln-faq-page .tln-faq-hero p {
        font-size: 14px;
    }

    :root:root .tln-faq-page .tln-faq-hero-topics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin-top: 22px;
    }

    :root:root .tln-faq-page .tln-faq-hero-topic {
        padding: 11px 12px;
        gap: 9px;
        border-radius: 12px;
    }

    :root:root .tln-faq-page .tln-faq-hero-topic-icon {
        width: 32px;
        height: 32px;
        flex-basis: 32px;
        font-size: 14px;
    }

    :root:root .tln-faq-page .tln-faq-hero-topic-title {
        font-size: 12.5px;
    }

    :root:root .tln-faq-page .tln-faq-hero-topic-sub {
        font-size: 10.5px;
    }

    :root:root .tln-faq-page .tln-faq-search-submit {
        padding: 0 14px;
        font-size: 12.5px;
        height: 36px;
    }

    :root:root .tln-faq-page .tln-faq-container {
        width: calc(100% - 26px);
    }

    :root:root .tln-faq-page .tln-faq-search-section {
        margin: 20px auto 0;
    }

    :root:root .tln-faq-page .tln-faq-search-box {
        padding: 5px 12px 5px 14px;
        border-radius: 13px;
    }

    .tln-faq-nav-title {
        display: none;
    }

    .tln-faq-nav-card {
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .tln-faq-categories {
        flex-wrap: nowrap;
        overflow-x: auto;
        padding-bottom: 4px;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
    }

    .tln-faq-categories::-webkit-scrollbar {
        display: none;
    }

    .tln-faq-category {
        flex: 0 0 auto;
    }

    .tln-faq-toolbar-title {
        font-size: 18px;
    }

    .tln-faq-question {
        align-items: flex-start;
        padding: 15px 14px;
        gap: 10px;
    }

    .tln-faq-question-text {
        align-items: flex-start;
        gap: 11px;
    }

    .tln-faq-number {
        flex-basis: 30px;
        width: 30px;
        height: 30px;
        border-radius: 9px;
    }

    .tln-faq-q-title {
        font-size: 14px;
    }

    .tln-faq-cat-pill {
        display: none;
    }

    :root:root .tln-faq-page .tln-faq-answer {
        padding: 0 15px 16px 55px;
        font-size: 13.5px;
    }

    .tln-faq-contact {
        margin-top: 34px;
        padding: 24px 18px;
        border-radius: 18px;
    }

    .tln-faq-contact-actions,
    .tln-faq-contact-btn {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .tln-faq-page *,
    .tln-faq-page *::before,
    .tln-faq-page *::after {
        transition: none !important;
    }
}
</style>

<div class="tln-faq-page">

    {{-- EXECUTIVE CENTERED HERO --}}
    <section class="tln-faq-hero">
        <div class="tln-faq-hero-blobs" aria-hidden="true">
            <span class="tln-faq-hero-blob tln-faq-hero-blob--blue"></span>
            <span class="tln-faq-hero-blob tln-faq-hero-blob--lavender"></span>
            <span class="tln-faq-hero-blob tln-faq-hero-blob--mint"></span>
        </div>
        <div class="tln-faq-container">
            <div class="tln-faq-hero-center">
                <span class="tln-faq-eyebrow">
                    <span class="tln-faq-eyebrow-dot" aria-hidden="true"></span>
                    Help Centre · Knowledge Base
                </span>

                <h1>Frequently Asked <span>Questions</span></h1>

                <p>
                    Find clear answers about Tech Leaders Network, membership portals,
                    career opportunities, mentorship tracks, and account management.
                </p>

                {{-- CENTERED COMMAND SEARCH BAR --}}
                <div class="tln-faq-search-section">
                    <div class="tln-faq-search-box">
                        <i class="bi bi-search tln-faq-search-icon" aria-hidden="true"></i>
                        <input
                            type="search"
                            id="tlnFaqSearch"
                            class="tln-faq-search-input"
                            placeholder="Search questions (e.g., membership fees, internships, mentor)..."
                            aria-label="Search frequently asked questions"
                            autocomplete="off"
                        >
                        <button type="button" id="tlnFaqSearchClear" class="tln-faq-search-clear" aria-label="Clear search">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                        <button type="button" id="tlnFaqSearchSubmit" class="tln-faq-search-submit">
                            Search
                        </button>
                    </div>

                    <div class="tln-faq-quick-tags" aria-label="Popular topics">
                        <span class="tln-faq-quick-label">Popular:</span>
                        <button type="button" class="tln-faq-quick-tag" data-query="membership">Membership fees</button>
                        <button type="button" class="tln-faq-quick-tag" data-query="internship">Internships</button>
                        <button type="button" class="tln-faq-quick-tag" data-query="mentor">Find a mentor</button>
                        <button type="button" class="tln-faq-quick-tag" data-query="employer">Post a job</button>
                        <button type="button" class="tln-faq-quick-tag" data-query="approval">Approval</button>
                    </div>
                </div>
            </div>

            {{-- CENTERED QUICK-JUMP TOPIC CARDS --}}
            <div class="tln-faq-hero-topics" aria-label="Quick topic jump cards">
                <button type="button" class="tln-faq-hero-topic" data-jump-category="general">
                    <span class="tln-faq-hero-topic-icon" aria-hidden="true"><i class="bi bi-compass"></i></span>
                    <span class="tln-faq-hero-topic-meta">
                        <span class="tln-faq-hero-topic-title">General Guide</span>
                        <span class="tln-faq-hero-topic-sub">Platform &amp; roles · 3 guides</span>
                    </span>
                </button>
                <button type="button" class="tln-faq-hero-topic" data-jump-category="membership">
                    <span class="tln-faq-hero-topic-icon" aria-hidden="true"><i class="bi bi-person-badge"></i></span>
                    <span class="tln-faq-hero-topic-meta">
                        <span class="tln-faq-hero-topic-title">Membership</span>
                        <span class="tln-faq-hero-topic-sub">Plans &amp; approval · 3 guides</span>
                    </span>
                </button>
                <button type="button" class="tln-faq-hero-topic" data-jump-category="jobs">
                    <span class="tln-faq-hero-topic-icon" aria-hidden="true"><i class="bi bi-briefcase"></i></span>
                    <span class="tln-faq-hero-topic-meta">
                        <span class="tln-faq-hero-topic-title">Jobs &amp; Internships</span>
                        <span class="tln-faq-hero-topic-sub">Hiring &amp; applying · 3 guides</span>
                    </span>
                </button>
                <button type="button" class="tln-faq-hero-topic" data-jump-category="learning">
                    <span class="tln-faq-hero-topic-icon" aria-hidden="true"><i class="bi bi-mortarboard"></i></span>
                    <span class="tln-faq-hero-topic-meta">
                        <span class="tln-faq-hero-topic-title">Mentorship</span>
                        <span class="tln-faq-hero-topic-sub">Workshops &amp; CV · 3 guides</span>
                    </span>
                </button>
            </div>
        </div>
    </section>

    <div class="tln-faq-container">

        {{-- MAIN SPLIT WORKSPACE --}}
        <div class="tln-faq-workspace" id="tlnFaqWorkspace">

            {{-- LEFT SIDEBAR: CATEGORIES & QUICK LINKS --}}
            <aside class="tln-faq-sidebar" aria-label="FAQ categories and quick links">
                <div class="tln-faq-nav-card">
                    <div class="tln-faq-nav-title">Browse by Topic</div>
                    <div class="tln-faq-categories" role="group" aria-label="FAQ categories">
                        <button type="button" class="tln-faq-category active" data-category="all" data-label="All Questions">
                            <span class="tln-faq-category-left"><i class="bi bi-grid-1x2" aria-hidden="true"></i><span>All Questions</span></span>
                            <span class="tln-faq-category-count">15</span>
                        </button>
                        <button type="button" class="tln-faq-category" data-category="general" data-label="General">
                            <span class="tln-faq-category-left"><i class="bi bi-compass" aria-hidden="true"></i><span>General</span></span>
                            <span class="tln-faq-category-count">3</span>
                        </button>
                        <button type="button" class="tln-faq-category" data-category="membership" data-label="Membership">
                            <span class="tln-faq-category-left"><i class="bi bi-person-badge" aria-hidden="true"></i><span>Membership</span></span>
                            <span class="tln-faq-category-count">3</span>
                        </button>
                        <button type="button" class="tln-faq-category" data-category="jobs" data-label="Jobs & Internships">
                            <span class="tln-faq-category-left"><i class="bi bi-briefcase" aria-hidden="true"></i><span>Jobs &amp; Internships</span></span>
                            <span class="tln-faq-category-count">3</span>
                        </button>
                        <button type="button" class="tln-faq-category" data-category="learning" data-label="Learning & Mentorship">
                            <span class="tln-faq-category-left"><i class="bi bi-mortarboard" aria-hidden="true"></i><span>Learning &amp; Mentorship</span></span>
                            <span class="tln-faq-category-count">3</span>
                        </button>
                        <button type="button" class="tln-faq-category" data-category="account" data-label="Account & Support">
                            <span class="tln-faq-category-left"><i class="bi bi-shield-check" aria-hidden="true"></i><span>Account</span></span>
                            <span class="tln-faq-category-count">3</span>
                        </button>
                    </div>
                </div>

                <div class="tln-faq-side-help">
                    <h3>Quick Resources</h3>
                    <p>Explore portals, role eligibility, or get direct help from our support team.</p>
                    <div class="tln-faq-side-links">
                        <a href="{{ route('members') }}" class="tln-faq-side-link">
                            <span>How to Be a Member</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('membership') }}" class="tln-faq-side-link">
                            <span>Membership Pathways</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('contact') }}" class="tln-faq-side-link">
                            <span>Contact Support</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </aside>

            {{-- RIGHT CONTENT: TOOLBAR + SINGLE-COLUMN ACCORDION --}}
            <main class="tln-faq-main">

                <div class="tln-faq-toolbar">
                    <h2 class="tln-faq-toolbar-title" id="tlnFaqCurrentTitle">All Questions</h2>
                    <div class="tln-faq-toolbar-meta">
                        <span class="tln-faq-result-count" id="tlnFaqResultCount">15 answers</span>
                        <button type="button" class="tln-faq-expand-all" id="tlnFaqExpandAll">
                            <i class="bi bi-arrows-expand" aria-hidden="true"></i>
                            <span>Expand all</span>
                        </button>
                    </div>
                </div>

                <div class="tln-faq-list" id="tlnFaqList">

                    <article class="tln-faq-item open" data-category="general">
                        <button type="button" class="tln-faq-question" aria-expanded="true" aria-controls="tlnFaqAnswer1">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">01</span>
                                <span class="tln-faq-q-title">What is Tech Leaders Network?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">General</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer1">
                            <p>Tech Leaders Network is a professional community designed to connect students, employees, freelancers, employers, investors, and mentors through career opportunities, learning, collaboration, and networking.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="general">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer2">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">02</span>
                                <span class="tln-faq-q-title">Who can join Tech Leaders Network?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">General</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer2" hidden>
                            <p>Students, working professionals, freelancers, employers, investors, and mentors can join by registering through the membership option that matches their role.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="general">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer3">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">03</span>
                                <span class="tln-faq-q-title">What opportunities are available on the platform?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">General</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer3" hidden>
                            <p>Depending on your membership and available listings, you can explore jobs, internships, projects, mentorship, training sessions, webinars, resume reviews, articles, mock interviews, and startup-related opportunities.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="membership">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer4">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">04</span>
                                <span class="tln-faq-q-title">How do I become a member?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Membership</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer4" hidden>
                            <p>Visit the membership or registration section, choose the appropriate portal for your role, complete the registration form, and follow the instructions displayed during registration.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="membership">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer5">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">05</span>
                                <span class="tln-faq-q-title">Is membership free?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Membership</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer5" hidden>
                            <p>Membership fees depend on the selected role. The registration page displays the applicable fee before you complete registration. Mentors may register without a membership fee.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="membership">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer6">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">06</span>
                                <span class="tln-faq-q-title">Do I need approval after registering?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Membership</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer6" hidden>
                            <p>Some membership types may require verification or approval before all features become available. Check your account status or the message displayed after registration for the next steps.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="jobs">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer7">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">07</span>
                                <span class="tln-faq-q-title">How can I apply for a job?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Jobs &amp; Internships</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer7" hidden>
                            <p>Sign in using your employee account, browse available job listings, review the requirements, and select the application option for a suitable position. Keep your profile and resume up to date.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="jobs">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer8">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">08</span>
                                <span class="tln-faq-q-title">Can students apply for internships?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Jobs &amp; Internships</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer8" hidden>
                            <p>Yes. Students can browse available internships, review eligibility requirements, and apply through their student portal. The employer manages the application and selection process.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="jobs">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer9">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">09</span>
                                <span class="tln-faq-q-title">How can an employer post a job or internship?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Jobs &amp; Internships</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer9" hidden>
                            <p>Register or sign in with an employer account, open your employer dashboard, and use the relevant job or internship section to create and publish a listing. Complete all required fields before submitting it.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="learning">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer10">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">10</span>
                                <span class="tln-faq-q-title">How can I find a mentor?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Learning</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer10" hidden>
                            <p>Sign in to your portal and visit the mentorship or Find Mentor section, where available. Explore mentor profiles and skills to identify someone whose experience aligns with your goals.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="learning">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer11">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">11</span>
                                <span class="tln-faq-q-title">Are training sessions and webinars available?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Learning</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer11" hidden>
                            <p>Available training sessions and webinars can be explored through the relevant events section of your portal. Registration requirements and session details depend on each event.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="learning">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer12">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">12</span>
                                <span class="tln-faq-q-title">Can I get help with my resume?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Learning</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer12" hidden>
                            <p>Resume review features may be available through your portal. Check the Resume Reviews section for available services, submission instructions, and review status.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="account">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer13">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">13</span>
                                <span class="tln-faq-q-title">I cannot log in to my account. What should I do?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Account</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer13" hidden>
                            <p>Check that you are using the correct login details and the appropriate account portal. If the issue continues, use the password recovery option if available or contact the platform support team.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="account">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer14">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">14</span>
                                <span class="tln-faq-q-title">How do I update my profile?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Account</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer14" hidden>
                            <p>Sign in to your account, open your profile or account settings, update the available information, and save your changes. Keeping your skills, experience, and contact details current helps other members understand your professional background.</p>
                        </div>
                    </article>

                    <article class="tln-faq-item" data-category="account">
                        <button type="button" class="tln-faq-question" aria-expanded="false" aria-controls="tlnFaqAnswer15">
                            <span class="tln-faq-question-text">
                                <span class="tln-faq-number">15</span>
                                <span class="tln-faq-q-title">Where can I find my application or request status?</span>
                            </span>
                            <span class="tln-faq-right-meta">
                                <span class="tln-faq-cat-pill">Account</span>
                                <span class="tln-faq-toggle" aria-hidden="true">+</span>
                            </span>
                        </button>
                        <div class="tln-faq-answer" id="tlnFaqAnswer15" hidden>
                            <p>Open the relevant section of your dashboard, such as job applications, internship applications, mentorship, or resume reviews. The status displayed there reflects the latest information available for that request.</p>
                        </div>
                    </article>

                </div>

                {{-- NO RESULTS --}}
                <div class="tln-faq-empty" id="tlnFaqEmpty">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <h3>No matching questions found</h3>
                    <p>Try a different keyword or switch back to all categories.</p>
                    <button type="button" class="tln-faq-reset-btn" id="tlnFaqResetBtn">Reset Filters</button>
                </div>

            </main>

        </div>

        {{-- EXECUTIVE SUPPORT BANNER --}}
        <section class="tln-faq-contact">
            <div class="tln-faq-contact-copy">
                <span class="tln-faq-contact-badge">
                    <i class="bi bi-headset" aria-hidden="true"></i>
                    Direct Assistance
                </span>
                <h2>Still have questions?</h2>
                <p>
                    Can't find the exact answer you're looking for? Our support team is ready to assist you with onboarding, portals, and membership guidance.
                </p>
            </div>

            <div class="tln-faq-contact-actions">
                <a href="{{ url('/contact') }}" class="tln-faq-contact-btn">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <span>Contact Support</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="{{ route('members') }}" class="tln-faq-contact-btn tln-faq-contact-btn--ghost">
                    <span>Member Guide</span>
                </a>
            </div>
        </section>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const faqPage = document.querySelector('.tln-faq-page');
    if (!faqPage) return;

    const searchInput = faqPage.querySelector('#tlnFaqSearch');
    const searchClear = faqPage.querySelector('#tlnFaqSearchClear');
    const searchSubmit = faqPage.querySelector('#tlnFaqSearchSubmit');
    const heroTopicCards = faqPage.querySelectorAll('.tln-faq-hero-topic');
    const workspaceEl = faqPage.querySelector('#tlnFaqWorkspace');
    const quickTags = faqPage.querySelectorAll('.tln-faq-quick-tag');
    const categoryButtons = faqPage.querySelectorAll('.tln-faq-category');
    const faqItems = Array.from(faqPage.querySelectorAll('.tln-faq-item'));
    const emptyMessage = faqPage.querySelector('#tlnFaqEmpty');
    const resetBtn = faqPage.querySelector('#tlnFaqResetBtn');
    const currentTitleEl = faqPage.querySelector('#tlnFaqCurrentTitle');
    const resultCountEl = faqPage.querySelector('#tlnFaqResultCount');
    const expandAllBtn = faqPage.querySelector('#tlnFaqExpandAll');

    let activeCategory = 'all';
    let activeLabel = 'All Questions';

    function setItemState(item, shouldOpen) {
        const button = item.querySelector('.tln-faq-question');
        const answer = item.querySelector('.tln-faq-answer');
        item.classList.toggle('open', shouldOpen);
        button.setAttribute('aria-expanded', String(shouldOpen));
        answer.hidden = !shouldOpen;
    }

    function updateExpandAllLabel() {
        const visibleItems = faqItems.filter((item) => !item.hidden);
        const allOpen = visibleItems.length > 0 && visibleItems.every((item) => item.classList.contains('open'));
        expandAllBtn.querySelector('span').textContent = allOpen ? 'Collapse all' : 'Expand all';
    }

    function filterFaqs() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        searchClear.classList.toggle('visible', searchTerm.length > 0);
        let visibleCount = 0;

        faqItems.forEach(function (item) {
            const category = item.dataset.category;
            const question = item.querySelector('.tln-faq-q-title').textContent.toLowerCase();
            const answer = item.querySelector('.tln-faq-answer').textContent.toLowerCase();

            const matchesCategory = activeCategory === 'all' || category === activeCategory;
            const matchesSearch = !searchTerm || question.includes(searchTerm) || answer.includes(searchTerm);
            const visible = matchesCategory && matchesSearch;

            item.hidden = !visible;
            if (visible) {
                visibleCount++;
            } else {
                setItemState(item, false);
            }
        });

        currentTitleEl.textContent = searchTerm ? 'Search Results' : activeLabel;
        resultCountEl.textContent = visibleCount === 1 ? '1 answer' : visibleCount + ' answers';
        emptyMessage.classList.toggle('show', visibleCount === 0);
        expandAllBtn.style.display = visibleCount > 0 ? 'inline-flex' : 'none';
        updateExpandAllLabel();
    }

    categoryButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            activeCategory = button.dataset.category;
            activeLabel = button.dataset.label || button.textContent.trim();

            categoryButtons.forEach(function (catBtn) {
                catBtn.classList.toggle('active', catBtn === button);
            });

            filterFaqs();
        });
    });

    quickTags.forEach(function (tag) {
        tag.addEventListener('click', function () {
            activeCategory = 'all';
            activeLabel = 'All Questions';
            categoryButtons.forEach((btn) => btn.classList.toggle('active', btn.dataset.category === 'all'));
            searchInput.value = tag.dataset.query || '';
            filterFaqs();
            const firstVisible = faqItems.find((item) => !item.hidden);
            if (firstVisible) setItemState(firstVisible, true);
            updateExpandAllLabel();
        });
    });

    searchClear.addEventListener('click', function () {
        searchInput.value = '';
        filterFaqs();
        searchInput.focus();
    });

    resetBtn.addEventListener('click', function () {
        activeCategory = 'all';
        activeLabel = 'All Questions';
        categoryButtons.forEach((btn) => btn.classList.toggle('active', btn.dataset.category === 'all'));
        searchInput.value = '';
        filterFaqs();
    });

    searchInput.addEventListener('input', filterFaqs);

    if (searchSubmit) {
        searchSubmit.addEventListener('click', function () {
            filterFaqs();
            if (workspaceEl) {
                workspaceEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    }

    heroTopicCards.forEach(function (card) {
        card.addEventListener('click', function () {
            const cat = card.dataset.jumpCategory;
            const targetBtn = faqPage.querySelector('.tln-faq-category[data-category="' + cat + '"]');
            if (targetBtn) {
                targetBtn.click();
            }
            if (workspaceEl) {
                workspaceEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    faqItems.forEach(function (item) {
        item.querySelector('.tln-faq-question').addEventListener('click', function () {
            setItemState(item, !item.classList.contains('open'));
            updateExpandAllLabel();
        });
    });

    expandAllBtn.addEventListener('click', function () {
        const visibleItems = faqItems.filter((item) => !item.hidden);
        const allOpen = visibleItems.every((item) => item.classList.contains('open'));
        visibleItems.forEach((item) => setItemState(item, !allOpen));
        updateExpandAllLabel();
    });

    updateExpandAllLabel();
});
</script>

@endsection
