@extends('layouts.app')

@section('title', 'Contact Us | Tech Leaders Network')

@section('content')

<style>
/* =========================================================
   TECH LEADERS NETWORK — CONTACT PAGE
   Scoped under .network-contact-page
========================================================= */

.network-contact-page {
    --nc-primary: #2563eb;
    --nc-primary-dark: #1d4ed8;
    --nc-accent: #0ea5e9;
    --nc-emerald: #059669;
    --nc-navy: #0f172a;
    --nc-ink: #1e293b;
    --nc-text: #334155;
    --nc-muted: #64748b;
    --nc-border: #e2e8f0;
    --nc-surface: #f8fafc;

    position: relative;
    width: 100%;
    margin: 0;
    padding: 0;
    background: var(--nc-surface);
    color: var(--nc-text);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    line-height: 1.6;
    isolation: isolate;
    overflow-x: clip;
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

.network-contact-page *,
.network-contact-page *::before,
.network-contact-page *::after {
    box-sizing: border-box;
}

.network-contact-page h1,
.network-contact-page h2,
.network-contact-page h3,
.network-contact-page h4,
.network-contact-page p {
    margin-top: 0;
}

.network-contact-page a {
    text-decoration: none;
}

.network-contact-container {
    position: relative;
    z-index: 1;
    width: min(100% - 40px, 1160px);
    margin: 0 auto;
}

/* =========================================================
   1. LIGHT ARCHITECTURAL HERO WITH SOFT AMBIENT BLOBS
========================================================= */

.network-contact-hero {
    position: relative;
    padding: 58px 0 54px;
    overflow: hidden;
    background:
        radial-gradient(circle at 12% 14%, rgba(37, 99, 235, 0.08), transparent 44%),
        radial-gradient(circle at 88% 12%, rgba(14, 165, 233, 0.08), transparent 40%),
        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border-bottom: 1px solid #e7edf6;
}

.network-contact-hero-grid-bg {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(to right, rgba(15, 23, 42, 0.028) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(15, 23, 42, 0.028) 1px, transparent 1px);
    background-size: 46px 46px;
    mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.72), transparent 95%);
    -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.72), transparent 95%);
    pointer-events: none;
}

.network-contact-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(88px);
    pointer-events: none;
    z-index: 0;
}

.network-contact-blob--blue {
    width: 390px;
    height: 390px;
    top: -115px;
    left: -80px;
    background: rgba(147, 197, 253, 0.35);
}

.network-contact-blob--lavender {
    width: 360px;
    height: 360px;
    bottom: -115px;
    left: 34%;
    background: rgba(196, 181, 253, 0.25);
}

.network-contact-blob--aqua {
    width: 380px;
    height: 380px;
    top: -60px;
    right: -75px;
    background: rgba(165, 243, 252, 0.34);
}

.network-contact-hero-inner {
    position: relative;
    z-index: 1;
    max-width: 820px;
    margin: 0 auto;
    text-align: center;
}

.network-contact-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
    padding: 6px 15px;
    border: 1px solid rgba(37, 99, 235, 0.20);
    border-radius: 999px;
    background: #eef4ff;
    color: var(--nc-primary-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.network-contact-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
}

.network-contact-hero h1 {
    margin: 0 0 14px;
    color: var(--nc-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(32px, 4.3vw, 48px);
    font-weight: 800;
    line-height: 1.14;
    letter-spacing: -0.03em;
}

.network-contact-hero h1 span {
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 52%, #0284c7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.network-contact-hero-subtitle {
    margin: 0 0 10px;
    color: var(--nc-navy);
    font-size: 16.5px;
    font-weight: 600;
}

.network-contact-hero-subtitle strong {
    color: var(--nc-primary);
    font-weight: 700;
}

.network-contact-hero-description {
    max-width: 620px;
    margin: 0 auto 24px;
    color: var(--nc-muted);
    font-size: 15px;
    line-height: 1.72;
}

.network-contact-hero-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 30px;
}

.network-contact-primary-btn,
.network-contact-email-btn {
    display: inline-flex;
    min-height: 46px;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 22px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1.3;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
}

.network-contact-primary-btn {
    border: 1px solid var(--nc-primary);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff !important;
    box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.42);
}

.network-contact-primary-btn:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    transform: translateY(-2px);
    box-shadow: 0 14px 28px -6px rgba(37, 99, 235, 0.5);
}

.network-contact-email-btn {
    border: 1px solid #cbd5e1;
    background: rgba(255, 255, 255, 0.9);
    color: var(--nc-navy) !important;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
}

.network-contact-email-btn:hover {
    border-color: var(--nc-primary);
    background: #eff6ff;
    color: var(--nc-primary-dark) !important;
    transform: translateY(-2px);
}

.network-contact-hero-highlights {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    max-width: 820px;
    margin: 0 auto;
    text-align: left;
}

.network-contact-highlight-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.035);
}

.network-contact-highlight-ico {
    display: grid;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    place-items: center;
    border-radius: 10px;
    background: #eff6ff;
    color: var(--nc-primary);
    font-size: 14px;
}

.network-contact-highlight-ico--green {
    background: #ecfdf5;
    color: var(--nc-emerald);
}

.network-contact-highlight-ico--cyan {
    background: #f0f9ff;
    color: #0284c7;
}

.network-contact-highlight-item strong {
    display: block;
    color: var(--nc-navy);
    font-size: 13px;
    font-weight: 700;
    line-height: 1.25;
}

.network-contact-highlight-item span {
    display: block;
    margin-top: 2px;
    color: var(--nc-muted);
    font-size: 11.5px;
    line-height: 1.35;
}

/* =========================================================
   2. MAIN CONTACT SECTION & FORM
========================================================= */

.network-contact-section {
    padding: 60px 0 76px;
}

.network-contact-section-header {
    max-width: 640px;
    margin: 0 auto 38px;
    text-align: center;
}

.network-contact-section-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
    padding: 5px 14px;
    border: 1px solid rgba(37, 99, 235, 0.20);
    border-radius: 999px;
    background: #eef4ff;
    color: var(--nc-primary-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.network-contact-section-header h2 {
    margin: 0 0 10px;
    color: var(--nc-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(26px, 3vw, 34px);
    font-weight: 800;
    line-height: 1.22;
    letter-spacing: -0.025em;
}

.network-contact-section-header h2 span {
    color: var(--nc-primary);
}

.network-contact-section-header p {
    margin: 0;
    color: var(--nc-muted);
    font-size: 15px;
    line-height: 1.7;
}

.network-contact-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.95fr);
    gap: 28px;
    align-items: start;
}

/* FORM CARD */
.network-contact-form-card {
    position: relative;
    overflow: hidden;
    padding: 32px;
    border: 1px solid var(--nc-border);
    border-radius: 22px;
    background: #ffffff;
    box-shadow: 0 14px 36px -12px rgba(15, 23, 42, 0.08);
}

.network-contact-form-card::before {
    position: absolute;
    top: 0;
    right: 0;
    left: 0;
    height: 4px;
    background: linear-gradient(90deg, #2563eb 0%, #0ea5e9 100%);
    content: "";
}

.network-contact-form-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 24px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f1f5f9;
}

.network-contact-form-header-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.network-contact-form-icon {
    display: grid;
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    place-items: center;
    border-radius: 13px;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    font-size: 18px;
    box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.35);
}

.network-contact-form-header h3 {
    margin: 0 0 3px;
    color: var(--nc-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 19px;
    font-weight: 700;
}

.network-contact-form-header p {
    margin: 0;
    color: var(--nc-muted);
    font-size: 13px;
}

.network-contact-form-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    background: #ecfdf5;
    border: 1px solid #bbf7d0;
    color: #047857;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* QUICK TOPIC PILLS */
.network-contact-topics {
    margin-bottom: 20px;
}

.network-contact-topics-label {
    display: block;
    margin-bottom: 8px;
    color: var(--nc-muted);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.network-contact-topic-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.network-contact-topic-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border: 1px solid #dbe3ef;
    border-radius: 999px;
    background: #f8fafc;
    color: var(--nc-text);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: border-color 0.18s ease, background-color 0.18s ease, color 0.18s ease;
}

.network-contact-topic-pill:hover,
.network-contact-topic-pill.is-active {
    border-color: var(--nc-primary);
    background: #eff6ff;
    color: var(--nc-primary-dark);
}

/* ALERTS & VALIDATION */
.network-contact-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 20px;
    padding: 13px 16px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 500;
}

.network-contact-alert-success {
    border: 1px solid #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.network-contact-alert-error,
.network-contact-validation-summary {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin-bottom: 20px;
    padding: 13px 16px;
    border: 1px solid #fecaca;
    border-radius: 12px;
    background: #fef2f2;
    color: #991b1b;
    font-size: 13px;
}

.network-contact-validation-summary p {
    margin: 0 0 6px;
    font-weight: 700;
}

.network-contact-validation-summary ul {
    margin: 0;
    padding-left: 18px;
}

/* FORM FIELDS */
.network-contact-form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.network-contact-field {
    margin-bottom: 18px;
}

.network-contact-field label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 7px;
    color: var(--nc-navy);
    font-size: 13px;
    font-weight: 600;
}

.network-contact-char-count {
    color: var(--nc-muted);
    font-size: 11px;
    font-weight: 500;
}

.network-contact-input-wrap,
.network-contact-textarea-wrap {
    position: relative;
    display: flex;
    align-items: center;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    background: #f8fafc;
    transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
}

.network-contact-textarea-wrap {
    align-items: flex-start;
}

.network-contact-input-wrap:focus-within,
.network-contact-textarea-wrap:focus-within {
    border-color: var(--nc-primary);
    background: #ffffff;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
}

.network-contact-input-wrap.network-contact-invalid,
.network-contact-textarea-wrap.network-contact-invalid {
    border-color: #ef4444;
    background: #fffafa;
}

.network-contact-input-wrap > i {
    position: absolute;
    left: 14px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    transition: color 0.2s ease;
}

.network-contact-textarea-wrap > i {
    position: absolute;
    top: 15px;
    left: 14px;
    color: #94a3b8;
    font-size: 14px;
    pointer-events: none;
    transition: color 0.2s ease;
}

.network-contact-input-wrap:focus-within > i,
.network-contact-textarea-wrap:focus-within > i {
    color: var(--nc-primary);
}

.network-contact-form input:not([type="hidden"]):not([type="checkbox"]),
.network-contact-form textarea {
    width: 100%;
    border: 0;
    outline: none;
    background: transparent;
    color: var(--nc-navy);
    font-family: inherit;
    font-size: 14px;
    font-weight: 500;
}

.network-contact-form input:not([type="hidden"]):not([type="checkbox"]) {
    height: 46px;
    padding: 0 14px 0 40px;
}

.network-contact-form textarea {
    min-height: 140px;
    padding: 13px 14px 13px 40px;
    resize: vertical;
    line-height: 1.65;
}

.network-contact-form input::placeholder,
.network-contact-form textarea::placeholder {
    color: #94a3b8;
    font-weight: 400;
}

.network-contact-hint {
    display: block;
    margin-top: 6px;
    color: #64748b;
    font-size: 11.5px;
}

.network-contact-field-error {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 6px;
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
}

.network-contact-submit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    height: 50px;
    border: 0;
    border-radius: 13px;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    font-family: inherit;
    font-size: 14.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.42);
    transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
}

.network-contact-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.5);
    filter: brightness(1.04);
}

.network-contact-submit-btn:disabled {
    opacity: 0.72;
    cursor: not-allowed;
    transform: none;
}

/* =========================================================
   3. RIGHT SIDEBAR — EXECUTIVE SUPPORT & DIRECT CHANNELS
========================================================= */

.network-contact-info-column {
    display: grid;
    gap: 18px;
}

.network-contact-concierge {
    position: relative;
    overflow: hidden;
    padding: 26px;
    border-radius: 20px;
    background: linear-gradient(145deg, #0f172a 0%, #172554 55%, #1e3a8a 100%);
    color: #ffffff;
    box-shadow: 0 20px 40px -12px rgba(15, 23, 42, 0.30);
}

.network-contact-concierge::before {
    position: absolute;
    top: -60px;
    right: -60px;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.24), transparent 70%);
    content: "";
    pointer-events: none;
}

.network-contact-concierge-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
}

.network-contact-concierge-icon {
    display: grid;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #ffffff;
    font-size: 16px;
}

.network-contact-concierge-pill {
    padding: 4px 10px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #e0f2fe;
    font-size: 11px;
    font-weight: 600;
}

.network-contact-concierge h3 {
    position: relative;
    margin: 0 0 8px;
    color: #ffffff;
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 18px;
    font-weight: 700;
}

.network-contact-concierge p {
    position: relative;
    margin: 0 0 18px;
    color: #cbd5e1;
    font-size: 13px;
    line-height: 1.6;
}

.network-contact-concierge-links {
    position: relative;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.network-contact-concierge-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 9px 12px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.20);
    color: #ffffff !important;
    font-size: 12px;
    font-weight: 600;
    transition: background-color 0.2s ease, transform 0.2s ease;
}

.network-contact-concierge-link:hover {
    background: rgba(255, 255, 255, 0.18);
    transform: translateY(-1px);
}

.network-contact-info-card {
    --nc-card-accent: #2563eb;
    --nc-card-tint: #eff6ff;

    display: flex;
    flex-direction: column;
    gap: 14px;
    padding: 22px 24px;
    border: 1px solid var(--nc-border);
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.035);
    transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
}

.network-contact-info-card--green {
    --nc-card-accent: #059669;
    --nc-card-tint: #ecfdf5;
}

.network-contact-info-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 14px 30px -10px rgba(15, 23, 42, 0.09);
    transform: translateY(-2px);
}

.network-contact-info-top {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.network-contact-info-icon {
    display: grid;
    width: 46px;
    height: 46px;
    flex: 0 0 46px;
    place-items: center;
    border-radius: 12px;
    background: var(--nc-card-tint);
    color: var(--nc-card-accent);
    font-size: 18px;
}

.network-contact-info-label {
    display: block;
    margin-bottom: 3px;
    color: var(--nc-card-accent);
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.network-contact-info-card h3 {
    margin: 0 0 4px;
    color: var(--nc-navy);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 16.5px;
    font-weight: 700;
}

.network-contact-info-card p {
    margin: 0;
    color: var(--nc-muted);
    font-size: 13px;
    line-height: 1.55;
}

.network-contact-info-link {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    width: 100%;
    padding: 10px 14px;
    border: 1px solid var(--nc-card-accent);
    border-radius: 11px;
    background: var(--nc-card-tint);
    color: var(--nc-card-accent) !important;
    font-size: 13px;
    font-weight: 700;
    word-break: break-word;
    transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.network-contact-info-link:hover,
.network-contact-info-link:focus-visible {
    background: var(--nc-card-accent);
    color: #ffffff !important;
    box-shadow: 0 8px 18px -6px rgba(15, 23, 42, 0.2);
    transform: translateY(-1px);
}

.network-contact-help-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 18px 20px;
    border: 1px solid #dbeafe;
    border-radius: 16px;
    background: linear-gradient(135deg, #f8fbff 0%, #eff6ff 100%);
}

.network-contact-help-icon {
    display: grid;
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    place-items: center;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid #dbeafe;
    color: var(--nc-primary);
    font-size: 16px;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.08);
}

.network-contact-help-card strong {
    display: block;
    margin-bottom: 2px;
    color: var(--nc-navy);
    font-size: 13.5px;
    font-weight: 700;
}

.network-contact-help-card span {
    display: block;
    color: var(--nc-muted);
    font-size: 12.5px;
    line-height: 1.5;
}

/* REVEAL ANIMATION */
.network-contact-reveal {
    opacity: 0;
    transform: translateY(16px);
    transition: opacity 0.45s ease, transform 0.45s ease;
}

.network-contact-reveal.network-contact-visible {
    opacity: 1;
    transform: translateY(0);
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1023.98px) {
    .network-contact-main-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .network-contact-info-column {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .network-contact-concierge,
    .network-contact-help-card {
        grid-column: span 2;
    }
}

@media (max-width: 767.98px) {
    .network-contact-hero-highlights {
        grid-template-columns: 1fr;
        gap: 10px;
    }
}

@media (max-width: 600px) {
    .network-contact-container {
        width: calc(100% - 28px);
    }

    .network-contact-hero {
        padding: 40px 0 38px;
    }

    .network-contact-hero h1 {
        font-size: 29px;
    }

    .network-contact-hero-actions {
        flex-direction: column;
        width: 100%;
    }

    .network-contact-primary-btn,
    .network-contact-email-btn {
        width: 100%;
    }

    .network-contact-section {
        padding: 42px 0 54px;
    }

    .network-contact-form-card {
        padding: 22px 18px;
        border-radius: 18px;
    }

    .network-contact-form-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .network-contact-form-row {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .network-contact-info-column {
        grid-template-columns: 1fr;
    }

    .network-contact-concierge,
    .network-contact-help-card {
        grid-column: auto;
    }

    .network-contact-concierge-links {
        grid-template-columns: 1fr;
    }
}

@media (prefers-reduced-motion: reduce) {
    .network-contact-page *,
    .network-contact-page *::before,
    .network-contact-page *::after {
        animation: none !important;
        transition: none !important;
        scroll-behavior: auto !important;
    }

    .network-contact-page .network-contact-reveal {
        opacity: 1;
        transform: none;
    }
}
</style>

<div class="network-contact-page">

    {{-- =====================================================
         1. EXECUTIVE HERO SECTION
    ====================================================== --}}
    <section class="network-contact-hero" id="network-contact">
        <div class="network-contact-hero-grid-bg" aria-hidden="true"></div>
        <div class="network-contact-blob network-contact-blob--blue" aria-hidden="true"></div>
        <div class="network-contact-blob network-contact-blob--lavender" aria-hidden="true"></div>
        <div class="network-contact-blob network-contact-blob--aqua" aria-hidden="true"></div>

        <div class="network-contact-container">
            <div class="network-contact-hero-inner">

                <div class="network-contact-eyebrow">
                    <span class="network-contact-eyebrow-dot" aria-hidden="true"></span>
                    Get in Touch &middot; Direct Support
                </div>

                <h1>
                    We'd Love <span>to Hear From You.</span>
                </h1>

                <p class="network-contact-hero-subtitle">
                    Real people. Real answers. <strong>No bots.</strong>
                </p>

                <p class="network-contact-hero-description">
                    Questions, feedback, membership support, or partnership ideas? Send us a message and our dedicated team will get back to you promptly.
                </p>

                <div class="network-contact-hero-actions">
                    <a href="#network-contact-form" class="network-contact-primary-btn">
                        <span>Send a Message</span>
                        <i class="fa-solid fa-arrow-down" aria-hidden="true"></i>
                    </a>

                    <a href="mailto:connect@techleadersnetwork.co.in" class="network-contact-email-btn">
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        <span>Email Us</span>
                    </a>
                </div>

                <div class="network-contact-hero-highlights">
                    <div class="network-contact-highlight-item">
                        <div class="network-contact-highlight-ico">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                        </div>
                        <div>
                            <strong>Fast Response</strong>
                            <span>Usually within 24 hours</span>
                        </div>
                    </div>

                    <div class="network-contact-highlight-item">
                        <div class="network-contact-highlight-ico network-contact-highlight-ico--green">
                            <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        </div>
                        <div>
                            <strong>Direct Phone Line</strong>
                            <span>+91 9961276289</span>
                        </div>
                    </div>

                    <div class="network-contact-highlight-item">
                        <div class="network-contact-highlight-ico network-contact-highlight-ico--cyan">
                            <i class="fa-solid fa-user-check" aria-hidden="true"></i>
                        </div>
                        <div>
                            <strong>Human Team</strong>
                            <span>Dedicated member support</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =====================================================
         2. CONTACT FORM & DIRECT CHANNELS
    ====================================================== --}}
    <section class="network-contact-section" id="network-contact-form">
        <div class="network-contact-container">

            <header class="network-contact-section-header">
                <span class="network-contact-section-label">Contact Us</span>

                <h2>
                    Let's Start a <span>Conversation.</span>
                </h2>

                <p>
                    Have a question, suggestion, or partnership enquiry? Reach out using the form below or connect directly through our official channels.
                </p>
            </header>

            <div class="network-contact-main-grid">

                {{-- LEFT: CONTACT FORM --}}
                <div class="network-contact-form-column">
                    <div class="network-contact-form-card network-contact-reveal">

                        <div class="network-contact-form-header">
                            <div class="network-contact-form-header-left">
                                <div class="network-contact-form-icon">
                                    <i class="fa-regular fa-paper-plane" aria-hidden="true"></i>
                                </div>

                                <div>
                                    <h3>Send us a message</h3>
                                    <p>Fill in the details below and we'll get back to you.</p>
                                </div>
                            </div>

                            <span class="network-contact-form-badge">
                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                Direct Inbox
                            </span>
                        </div>

                        {{-- QUICK TOPIC SHORTCUTS --}}
                        <div class="network-contact-topics">
                            <span class="network-contact-topics-label">Quick Topic (Optional)</span>
                            <div class="network-contact-topic-pills">
                                <button type="button" class="network-contact-topic-pill" data-topic="General Enquiry">General Enquiry</button>
                                <button type="button" class="network-contact-topic-pill" data-topic="Membership Support">Membership Support</button>
                                <button type="button" class="network-contact-topic-pill" data-topic="Partnership &amp; Sponsorship">Partnership</button>
                                <button type="button" class="network-contact-topic-pill" data-topic="Technical Assistance">Technical Support</button>
                            </div>
                        </div>

                        {{-- SUCCESS MESSAGE --}}
                        @if(session('contact_success'))
                            <div class="network-contact-alert network-contact-alert-success" role="status">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                <span>{{ session('contact_success') }}</span>
                            </div>
                        @endif

                        {{-- VALIDATION SUMMARY --}}
                        @if($errors->any())
                            <div class="network-contact-validation-summary" role="alert" aria-live="assertive">
                                <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                                <div>
                                    <p>Please correct the following errors:</p>
                                    <ul>
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <form
                            class="network-contact-form"
                            method="POST"
                            action="{{ route('contact.store') }}"
                        >
                            @csrf

                            {{-- HONEYPOT SPAM PROTECTION --}}
                            <div aria-hidden="true"
                                 style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">
                                <label for="network_contact_website">Website</label>
                                <input
                                    type="text"
                                    id="network_contact_website"
                                    name="website"
                                    tabindex="-1"
                                    autocomplete="off"
                                >
                            </div>

                            <div class="network-contact-form-row">

                                {{-- FULL NAME --}}
                                <div class="network-contact-field">
                                    <label for="network_contact_name">Full Name</label>

                                    <div class="network-contact-input-wrap {{ $errors->has('name') ? 'network-contact-invalid' : '' }}">
                                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                                        <input
                                            type="text"
                                            id="network_contact_name"
                                            name="name"
                                            placeholder="Your full name"
                                            value="{{ old('name') }}"
                                            autocomplete="name"
                                            maxlength="120"
                                            pattern="[^0-9]+"
                                            title="Name cannot contain numbers"
                                            inputmode="text"
                                            required
                                            aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                                            aria-describedby="{{ $errors->has('name') ? 'network_contact_name_error' : 'network_contact_name_hint' }}"
                                        >
                                    </div>

                                    <small id="network_contact_name_hint" class="network-contact-hint">
                                        Letters only, no numbers. Max 120 characters.
                                    </small>

                                    @error('name')
                                        <span class="network-contact-field-error" id="network_contact_name_error" role="alert">
                                            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- EMAIL --}}
                                <div class="network-contact-field">
                                    <label for="network_contact_email">Email Address</label>

                                    <div class="network-contact-input-wrap {{ $errors->has('email') ? 'network-contact-invalid' : '' }}">
                                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                                        <input
                                            type="email"
                                            id="network_contact_email"
                                            name="email"
                                            placeholder="you@example.com"
                                            value="{{ old('email') }}"
                                            autocomplete="email"
                                            maxlength="190"
                                            required
                                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                            aria-describedby="{{ $errors->has('email') ? 'network_contact_email_error' : '' }}"
                                        >
                                    </div>

                                    @error('email')
                                        <span class="network-contact-field-error" id="network_contact_email_error" role="alert">
                                            <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>

                            {{-- SUBJECT --}}
                            <div class="network-contact-field">
                                <label for="network_contact_subject">Subject</label>

                                <div class="network-contact-input-wrap {{ $errors->has('subject') ? 'network-contact-invalid' : '' }}">
                                    <i class="fa-regular fa-bookmark" aria-hidden="true"></i>
                                    <input
                                        type="text"
                                        id="network_contact_subject"
                                        name="subject"
                                        placeholder="What's this about?"
                                        value="{{ old('subject') }}"
                                        maxlength="190"
                                        required
                                        aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}"
                                        aria-describedby="{{ $errors->has('subject') ? 'network_contact_subject_error' : '' }}"
                                    >
                                </div>

                                @error('subject')
                                    <span class="network-contact-field-error" id="network_contact_subject_error" role="alert">
                                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- MESSAGE --}}
                            <div class="network-contact-field">
                                <label for="network_contact_message">
                                    <span>Message</span>
                                    <span class="network-contact-char-count" id="network_contact_char_count">0 / 5000</span>
                                </label>

                                <div class="network-contact-textarea-wrap {{ $errors->has('message') ? 'network-contact-invalid' : '' }}">
                                    <i class="fa-regular fa-message" aria-hidden="true"></i>
                                    <textarea
                                        id="network_contact_message"
                                        name="message"
                                        rows="5"
                                        placeholder="Write your message..."
                                        maxlength="5000"
                                        required
                                        aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                                        aria-describedby="{{ $errors->has('message') ? 'network_contact_message_error' : '' }}"
                                    >{{ old('message') }}</textarea>
                                </div>

                                @error('message')
                                    <span class="network-contact-field-error" id="network_contact_message_error" role="alert">
                                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            {{-- GENERAL FORM ERROR --}}
                            @error('contact')
                                <div class="network-contact-alert network-contact-alert-error" role="alert">
                                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                                    <span>{{ $message }}</span>
                                </div>
                            @enderror

                            {{-- SUBMIT BUTTON --}}
                            <button type="submit" class="network-contact-submit-btn">
                                <span>Send Message</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </button>

                        </form>
                    </div>
                </div>

                {{-- RIGHT: DIRECT CHANNELS & CONCIERGE --}}
                <aside class="network-contact-info-column">

                    {{-- DARK SAPPHIRE CONCIERGE CARD --}}
                    <div class="network-contact-concierge network-contact-reveal">
                        <div class="network-contact-concierge-top">
                            <div class="network-contact-concierge-icon">
                                <i class="fa-solid fa-headset" aria-hidden="true"></i>
                            </div>
                            <span class="network-contact-concierge-pill">Member Support Desk</span>
                        </div>

                        <h3>Looking for Quick Answers?</h3>
                        <p>
                            Explore our self-service guides for instant details on onboarding, roles, and membership plans before writing in.
                        </p>

                        <div class="network-contact-concierge-links">
                            <a href="{{ route('FAQs') }}" class="network-contact-concierge-link">
                                <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
                                <span>Read FAQs</span>
                            </a>
                            <a href="{{ route('members') }}" class="network-contact-concierge-link">
                                <i class="fa-solid fa-user-plus" aria-hidden="true"></i>
                                <span>Member Guide</span>
                            </a>
                        </div>
                    </div>

                    {{-- EMAIL CARD --}}
                    <article class="network-contact-info-card network-contact-reveal">
                        <div class="network-contact-info-top">
                            <div class="network-contact-info-icon">
                                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                            </div>

                            <div>
                                <span class="network-contact-info-label">Email</span>
                                <h3>Email us</h3>
                                <p>For general questions, support, and partnership enquiries.</p>
                            </div>
                        </div>

                        <a href="mailto:connect@techleadersnetwork.co.in" class="network-contact-info-link">
                            <span>connect@techleadersnetwork.co.in</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </article>

                    {{-- PHONE CARD --}}
                    <article class="network-contact-info-card network-contact-info-card--green network-contact-reveal">
                        <div class="network-contact-info-top">
                            <div class="network-contact-info-icon">
                                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                            </div>

                            <div>
                                <span class="network-contact-info-label">Phone</span>
                                <h3>Call us</h3>
                                <p>Talk directly with our support team during working hours.</p>
                            </div>
                        </div>

                        <a href="tel:+919961276289" class="network-contact-info-link">
                            <span>+91 9961276289</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                        </a>
                    </article>

                    {{-- HELP NOTICE CARD --}}
                    <div class="network-contact-help-card network-contact-reveal">
                        <div class="network-contact-help-icon">
                            <i class="fa-regular fa-clock" aria-hidden="true"></i>
                        </div>

                        <div>
                            <strong>Need immediate help?</strong>
                            <span>Every enquiry is reviewed by a human team member within 24 business hours.</span>
                        </div>
                    </div>

                </aside>

            </div>
        </div>
    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const contactPage = document.querySelector('.network-contact-page');
    if (!contactPage) {
        return;
    }

    /* Reveal animations */
    const revealElements = contactPage.querySelectorAll('.network-contact-reveal');
    if (!('IntersectionObserver' in window)) {
        revealElements.forEach(function (element) {
            element.classList.add('network-contact-visible');
        });
    } else {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('network-contact-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        revealElements.forEach(function (element) {
            observer.observe(element);
        });
    }

    /* Quick topic pills -> fill Subject smoothly */
    const subjectInput = contactPage.querySelector('#network_contact_subject');
    const topicPills = contactPage.querySelectorAll('.network-contact-topic-pill');
    if (subjectInput && topicPills.length) {
        topicPills.forEach(function (pill) {
            pill.addEventListener('click', function () {
                topicPills.forEach(function (btn) {
                    btn.classList.remove('is-active');
                });
                pill.classList.add('is-active');
                subjectInput.value = pill.getAttribute('data-topic') || '';
                subjectInput.focus();
            });
        });
    }

    /* Live message character counter */
    const messageInput = contactPage.querySelector('#network_contact_message');
    const charCount = contactPage.querySelector('#network_contact_char_count');
    if (messageInput && charCount) {
        const updateCount = function () {
            charCount.textContent = messageInput.value.length + ' / 5000';
        };
        updateCount();
        messageInput.addEventListener('input', updateCount);
    }

    /* Focus the first invalid field summary after Laravel returns errors. */
    const firstInvalidField = contactPage.querySelector('[aria-invalid="true"]');
    if (firstInvalidField) {
        const errorSummary = contactPage.querySelector('.network-contact-validation-summary');
        if (errorSummary) {
            errorSummary.setAttribute('tabindex', '-1');
            errorSummary.focus({ preventScroll: true });
        }
    }

    /* Full Name: block numbers and unsupported symbols while typing or pasting. */
    const nameInput = contactPage.querySelector('#network_contact_name');
    if (nameInput) {
        nameInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^\p{L}\p{M}\s.'\-]/gu, '');
        });
    }

    /* Prevent accidental double-click submissions. */
    const contactForm = contactPage.querySelector('.network-contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function () {
            if (!contactForm.checkValidity()) {
                return;
            }
            const submitButton = contactForm.querySelector('.network-contact-submit-btn');
            if (submitButton) {
                submitButton.disabled = true;
                const buttonText = submitButton.querySelector('span');
                if (buttonText) {
                    buttonText.textContent = 'Sending...';
                }
            }
        });
    }
});
</script>

@endsection
