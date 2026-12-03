@extends('layouts.app')

@section('title', $cfg['section'])

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =========================================================
   INVESTMENT PAGE
========================================================= */

.inv-page {
    --inv-blue: #3376f2;
    --inv-blue-dark: #245fd0;
    --inv-text: #172033;
    --inv-muted: #64748b;
    --inv-border: #e2e8f0;

    min-height: 100vh;
    background: #fff;
    color: var(--inv-text);
    font-family: inherit;
}

.inv-page *,
.inv-page *::before,
.inv-page *::after {
    box-sizing: border-box;
}

.inv-page a {
    text-decoration: none;
}

.inv-page .inv-container {
    width: min(1200px, calc(100% - 160px));
    margin: 0 auto;
}

/* =========================================================
   HERO SECTION
========================================================= */

.inv-page .inv-hero {
    position: relative;
    overflow: hidden;
    padding: 48px 0 54px;
    min-height: 490px;
    background:
        radial-gradient(circle at 82% 38%, rgba(51, 118, 242, .07), transparent 32%),
        linear-gradient(135deg, #f2f6ff 0%, #f7f9ff 48%, #ffffff 100%);
    border-bottom: 1px solid #e7edf8;
}

.inv-page .inv-hero::before {
    content: "";
    position: absolute;
    width: 350px;
    height: 350px;
    top: -190px;
    right: -70px;
    border-radius: 50%;
    background: rgba(51, 118, 242, .04);
    pointer-events: none;
}

.inv-page .inv-hero::after {
    content: "";
    position: absolute;
    width: 240px;
    height: 240px;
    bottom: -180px;
    left: 30%;
    border-radius: 50%;
    background: rgba(6, 182, 212, .04);
    pointer-events: none;
}

.inv-page .inv-hero-grid {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    align-items: center;
    gap: 38px;
}

.inv-page .inv-hero-copy {
    max-width: 570px;
    padding: 8px 0;
}

.inv-page .inv-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    margin-bottom: 19px;
    border-radius: 50px;
    background: #e0ebff;
    color: #1d58e7;
    font-size: 12px;
    font-weight: 750;
    letter-spacing: .45px;
    text-transform: uppercase;
}

.inv-page .inv-hero-label i {
    font-size: 14px;
}

.inv-page .inv-hero-title {
    margin: 0 0 17px;
    color: #111a2e;
    font-size: clamp(34px, 3.5vw, 47px);
    font-weight: 800;
    letter-spacing: -1.6px;
    line-height: 1.15;
}

.inv-page .inv-hero-title span {
    display: block;
    color: var(--inv-blue);
}

.inv-page .inv-hero-description {
    max-width: 535px;
    margin: 0 0 24px;
    color: #5e6e86;
    font-size: 16px;
    line-height: 1.85;
}

.inv-page .inv-hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.inv-page .inv-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 48px;
    padding: 12px 19px;
    border: 1px solid transparent;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease, color .2s ease,
                border-color .2s ease, transform .2s ease;
}

.inv-page .inv-btn:hover {
    transform: translateY(-2px);
}

.inv-page .inv-btn-primary {
    background: var(--inv-blue);
    color: #fff;
    box-shadow: 0 8px 20px rgba(51, 118, 242, .15);
}

.inv-page .inv-btn-primary:hover {
    background: var(--inv-blue-dark);
    color: #fff;
}

.inv-page .inv-btn-secondary {
    background: #fff;
    color: #334155;
    border-color: #dce5f3;
}

.inv-page .inv-btn-secondary:hover {
    background: #f8faff;
    border-color: #b8cdf9;
    color: var(--inv-blue);
}

.inv-page .inv-hero-note {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 18px;
    color: #77859a;
    font-size: 11px;
}

.inv-page .inv-hero-note i {
    color: #10b981;
}

/* =========================================================
   HERO IMAGE — NARROWER WIDTH
========================================================= */

.inv-page .inv-hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    min-width: 0;
    padding: 21px 0;
}

/* Reduced width; image box remains centered */
.inv-page .inv-hero-image-wrap {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 84%;
    max-width: 440px;
    height: 260px;
    margin: 0 auto;
    border: 0;
    border-radius: 0;
    background: transparent;
    box-shadow: none;
}

.inv-page .inv-hero-image {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
}

/* Floating information cards */

.inv-page .inv-float-card {
    position: absolute;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 190px;
    padding: 11px 13px;
    border: 1px solid rgba(235, 241, 250, .95);
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 12px 30px rgba(15, 23, 42, .09);
}

.inv-page .inv-float-top {
    top: 0;
    left: 0;
}

.inv-page .inv-float-right {
    top: 75px;
    right: 0;
}

.inv-page .inv-float-bottom {
    bottom: 0;
    left: 0;
}

.inv-page .inv-float-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 37px;
    width: 37px;
    height: 37px;
    border-radius: 11px;
    background: #eaf2ff;
    color: #2563eb;
    font-size: 15px;
}

.inv-page .inv-float-icon.purple {
    background: #f2e8ff;
    color: #9333ea;
}

.inv-page .inv-float-icon.green {
    background: #e7fbf2;
    color: #10a878;
}

.inv-page .inv-float-title {
    margin: 0 0 3px;
    color: #172033;
    font-size: 12px;
    font-weight: 750;
    line-height: 1.35;
}

.inv-page .inv-float-subtitle {
    margin: 0;
    color: #8491a7;
    font-size: 10px;
    line-height: 1.4;
}

/* =========================================================
   CONTENT SECTION
========================================================= */

.inv-page .inv-content {
    padding: 28px 0 56px;
    background: #F6F8FC;
}

.inv-page .inv-content .inv-container {
    width: min(1240px, calc(100% - 96px));
}


.inv-page .inv-main {
    min-width: 0;
}

.inv-page .inv-section-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin: 0 0 17px;
    text-align: left;
}

.inv-page .inv-section-eyebrow {
    margin: 0 0 6px;
    color: var(--inv-blue);
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.inv-page .inv-section-title {
    margin: 0 0 4px;
    color: #172033;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -.3px;
}

.inv-page .inv-section-description {
    margin: 0;
    color: var(--inv-muted);
    font-size: 14px;
    line-height: 1.8;
}

.inv-page .inv-total-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 12px;
    border: 1px solid #e2eaff;
    border-radius: 11px;
    background: #f4f7ff;
    color: #315ec4;
    font-size: 13px;
    font-weight: 700;
}

.inv-page .inv-content-grid {
    display: grid;
    grid-template-columns: 280px minmax(0, 1fr);
    align-items: start;
    gap: 22px;
}

.inv-page .inv-opportunity-list {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    min-width: 0;
    align-items: stretch;
}

.inv-page .inv-opportunity-list > .inv-empty,
.inv-page .inv-opportunity-list > .inv-no-match {
    grid-column: 1 / -1;
}

/* =========================================================
   OPPORTUNITY CARDS  (same style as the trainings cards)
========================================================= */

.inv-page .inv-opportunity-card {
    display: flex;
    flex-direction: column;
    min-width: 0;
    overflow: hidden;
    border: 1px solid #E5EAF2;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(25, 45, 80, .025);
    transition: .2s ease;
}

.inv-page .inv-opportunity-card:hover {
    transform: translateY(-3px);
    border-color: #D5E1FA;
    box-shadow: 0 12px 30px rgba(31, 65, 114, .09);
}

.inv-page .inv-card-body {
    display: flex;
    flex: 1;
    flex-direction: column;
    padding: 18px;
}

.inv-page .inv-card-badges {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 7px;
    margin-bottom: 12px;
}

.inv-page .inv-card-badges .inv-status {
    margin-left: auto;
}

.inv-page .inv-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    background: #EFF6FF;
    color: var(--inv-blue);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
}

.inv-page .inv-project-title {
    display: -webkit-box;
    margin: 0 0 7px;
    overflow: hidden;
    color: #172033;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.45;
    overflow-wrap: anywhere;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.inv-page .inv-card-startup {
    display: flex;
    align-items: center;
    gap: 7px;
    margin: 0 0 14px;
    color: var(--inv-muted);
    font-size: 13px;
    line-height: 1.5;
}

.inv-page .inv-card-startup i {
    color: #7195e7;
    font-size: 12px;
}

.inv-page .inv-funding-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
    padding: 11px 13px;
    border: 1px solid #eaf0fa;
    border-radius: 10px;
    background: #f8faff;
}

.inv-page .inv-funding-label {
    color: #8290a5;
    font-size: 12px;
    font-weight: 650;
}

.inv-page .inv-funding-value {
    color: #24334d;
    font-size: 14px;
    font-weight: 800;
    text-align: right;
    overflow-wrap: anywhere;
}

.inv-page .inv-card-stats {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px 14px;
    margin-bottom: 16px;
}

.inv-page .inv-card-stat {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #718096;
    font-size: 12.5px;
}

.inv-page .inv-card-stat i {
    color: #7195e7;
    font-size: 13px;
}

.inv-page .inv-open-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 40px;
    margin-top: auto;
    border-radius: 8px;
    background: var(--inv-blue);
    color: #fff !important;
    font-size: 13px;
    font-weight: 600;
    transition: .2s ease;
}

.inv-page .inv-open-btn:hover {
    background: var(--inv-blue-dark);
    color: #fff !important;
}

.inv-page .inv-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
    padding: 6px 10px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 750;
    white-space: nowrap;
}

.inv-page .inv-status::before {
    content: "";
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.inv-page .inv-status-pending,
.inv-page .inv-status-under-review,
.inv-page .inv-status-under_review {
    background: #fff7e6;
    color: #b7791f;
}

.inv-page .inv-status-approved,
.inv-page .inv-status-published,
.inv-page .inv-status-active {
    background: #e8f9ef;
    color: #15803d;
}

.inv-page .inv-status-rejected,
.inv-page .inv-status-declined {
    background: #fff0f0;
    color: #dc2626;
}

.inv-page .inv-status-draft {
    background: #f1f5f9;
    color: #64748b;
}

.inv-page .inv-status-closed,
.inv-page .inv-status-completed {
    background: #f1eefe;
    color: #6d4bd1;
}

/* =========================================================
   SIDEBAR
========================================================= */

.inv-page .inv-sidebar {
    display: grid;
    gap: 16px;
    align-self: start;
}

.inv-page .inv-side-card {
    padding: 19px;
    border: 1px solid var(--inv-border);
    border-radius: 16px;
    background: #fff;
}

.inv-page .inv-side-card-blue {
    border-color: #dce8ff;
    background: linear-gradient(150deg, #f1f6ff, #fff);
}

.inv-page .inv-side-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    margin-bottom: 13px;
    border-radius: 12px;
    background: #e2ecff;
    color: var(--inv-blue);
    font-size: 16px;
}

.inv-page .inv-side-title {
    margin: 0 0 9px;
    color: #172033;
    font-size: 16px;
    font-weight: 800;
}

.inv-page .inv-side-description {
    margin: 0;
    color: #6c7a90;
    font-size: 13px;
    line-height: 1.8;
}

.inv-page .inv-tips-list {
    display: grid;
    gap: 13px;
    margin-top: 16px;
}

.inv-page .inv-tip {
    display: flex;
    align-items: flex-start;
    gap: 9px;
}

.inv-page .inv-tip i {
    margin-top: 3px;
    color: #16a878;
    font-size: 12px;
}

.inv-page .inv-tip span {
    color: #64748b;
    font-size: 12.5px;
    line-height: 1.7;
}

.inv-page .inv-workflow {
    display: grid;
    gap: 15px;
    margin-top: 16px;
}

.inv-page .inv-workflow-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.inv-page .inv-step-number {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 27px;
    width: 27px;
    height: 27px;
    border-radius: 8px;
    background: #edf3ff;
    color: #326be2;
    font-size: 12px;
    font-weight: 800;
}

.inv-page .inv-step-title {
    display: block;
    margin: 1px 0 4px;
    color: #26344c;
    font-size: 13.5px;
    font-weight: 750;
}

.inv-page .inv-step-description {
    display: block;
    color: #8491a4;
    font-size: 12px;
    line-height: 1.6;
}

/* =========================================================
   EMPTY STATE AND ALERTS
========================================================= */

.inv-page .inv-empty {
    padding: 38px 23px;
    border: 1px dashed #cbd8ed;
    border-radius: 17px;
    background: #fbfcff;
    text-align: center;
}

.inv-page .inv-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    margin: 0 auto 16px;
    border-radius: 18px;
    background: #eaf2ff;
    color: var(--inv-blue);
    font-size: 23px;
}

.inv-page .inv-empty-title {
    margin: 0 0 8px;
    color: #1e293b;
    font-size: 18px;
    font-weight: 800;
}

.inv-page .inv-empty-description {
    max-width: 440px;
    margin: 0 auto 20px;
    color: #718096;
    font-size: 14px;
    line-height: 1.8;
}

.inv-page .inv-alert {
    padding: 12px 15px;
    margin-bottom: 17px;
    border: 1px solid transparent;
    border-radius: 11px;
    font-size: 14px;
}

.inv-page .inv-alert-success {
    border-color: #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.inv-page .inv-alert-error {
    border-color: #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

/* =========================================================
   LEFT SIDEBAR — OVERVIEW + FILTER
========================================================= */

.inv-page .inv-side-card {
    box-shadow: 0 4px 16px rgba(15, 23, 42, .03);
}

.inv-page .inv-side-cta {
    display: flex;
    width: 100%;
    margin-top: 14px;
    min-height: 44px;
    font-size: 13px;
}

.inv-page .inv-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
    margin-top: 14px;
}

.inv-page .inv-stat {
    padding: 11px 6px;
    border: 1px solid #e6edfb;
    border-radius: 12px;
    background: #fff;
    text-align: center;
}

.inv-page .inv-stat strong {
    display: block;
    color: var(--inv-blue);
    font-size: 20px;
    font-weight: 800;
    line-height: 1.2;
}

.inv-page .inv-stat span {
    display: block;
    margin-top: 3px;
    color: #8491a7;
    font-size: 11px;
    font-weight: 650;
}

.inv-page .inv-filter-list {
    display: grid;
    gap: 4px;
    margin-top: 14px;
}

.inv-page .inv-filter-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100%;
    padding: 9px 11px;
    border: 0;
    border-radius: 10px;
    background: transparent;
    color: #4b5a70;
    font-family: inherit;
    font-size: 14px;
    font-weight: 600;
    text-align: left;
    cursor: pointer;
    transition: background .15s ease, color .15s ease;
}

.inv-page .inv-filter-btn:hover {
    background: #f4f7ff;
}

.inv-page .inv-filter-btn.is-active {
    background: #eaf1ff;
    color: var(--inv-blue);
}

.inv-page .inv-filter-count {
    min-width: 24px;
    padding: 2px 7px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 12px;
    font-weight: 750;
    text-align: center;
}

.inv-page .inv-filter-btn.is-active .inv-filter-count {
    background: var(--inv-blue);
    color: #fff;
}

.inv-page .inv-no-match {
    display: none;
    padding: 30px 20px;
    border: 1px dashed #cbd8ed;
    border-radius: 16px;
    background: #fbfcff;
    color: #718096;
    font-size: 14px;
    text-align: center;
}

/* =========================================================
   PAGINATION (blue square boxes)
========================================================= */

.inv-page .inv-pagination {
    display: flex;
    justify-content: center;
    margin-top: 26px;
}

.inv-page .inv-pagination ul {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.inv-page .inv-page-box {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid #E0E6F0;
    border-radius: 8px;
    background: #fff;
    color: #4B5563;
    font-size: 13px;
    font-weight: 600;
    transition: .15s ease;
}

.inv-page a.inv-page-box:hover {
    border-color: var(--inv-blue);
    background: var(--inv-blue);
    color: #fff;
}

.inv-page .inv-page-box.is-active {
    border-color: var(--inv-blue);
    background: var(--inv-blue);
    color: #fff;
    box-shadow: 0 4px 10px rgba(51, 118, 242, .28);
}

.inv-page .inv-page-box.is-disabled {
    background: #F8FAFC;
    color: #CBD2DD;
    cursor: not-allowed;
}

.inv-page .inv-page-box svg {
    width: 16px;
    height: 16px;
}

.inv-page .inv-page-dots {
    display: inline-block;
    width: 30px;
    color: #9AA3B2;
    font-weight: 700;
    text-align: center;
}

/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1050px) {
    .inv-page .inv-container {
        width: calc(100% - 96px);
    }

    .inv-page .inv-hero-grid {
        gap: 28px;
    }

    .inv-page .inv-hero-title {
        font-size: 39px;
    }

    .inv-page .inv-hero-image-wrap {
        width: 86%;
        height: 245px;
    }

    .inv-page .inv-float-top {
        left: 0;
    }

    .inv-page .inv-float-right {
        right: 0;
    }

    .inv-page .inv-float-bottom {
        left: 0;
    }

    .inv-page .inv-content-grid {
        grid-template-columns: 240px minmax(0, 1fr);
        gap: 17px;
    }

    .inv-page .inv-opportunity-list {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 800px) {
    .inv-page .inv-hero {
        padding: 40px 0 48px;
    }

    .inv-page .inv-hero-grid {
        grid-template-columns: 1fr;
        gap: 28px;
    }

    .inv-page .inv-hero-copy {
        max-width: 650px;
    }

    .inv-page .inv-hero-title {
        font-size: clamp(34px, 6vw, 43px);
    }

    .inv-page .inv-hero-description {
        font-size: 14px;
    }

    .inv-page .inv-hero-visual {
        width: 100%;
        max-width: 550px;
        margin: 0 auto;
        padding: 20px 10px;
    }

    .inv-page .inv-hero-image-wrap {
        width: 82%;
        max-width: 420px;
        height: 260px;
    }

    .inv-page .inv-content-grid {
        grid-template-columns: 1fr;
    }

    .inv-page .inv-sidebar {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        position: static;
    }
}

@media (max-width: 540px) {
    .inv-page .inv-container {
        width: calc(100% - 40px);
    }

    .inv-page .inv-hero {
        padding: 32px 0 38px;
    }

    .inv-page .inv-hero-label {
        padding: 9px 13px;
        margin-bottom: 16px;
        font-size: 10px;
    }

    .inv-page .inv-hero-title {
        margin-bottom: 14px;
        font-size: 32px;
        letter-spacing: -1px;
    }

    .inv-page .inv-hero-description {
        margin-bottom: 20px;
        font-size: 13px;
        line-height: 1.8;
    }

    .inv-page .inv-btn {
        min-height: 44px;
        padding: 10px 13px;
        border-radius: 10px;
        font-size: 12px;
    }

    .inv-page .inv-hero-visual {
        padding: 18px 0;
    }

    .inv-page .inv-hero-image-wrap {
        width: 88%;
        max-width: 360px;
        height: 230px;
    }

    .inv-page .inv-float-card {
        min-width: 0;
        max-width: 160px;
        gap: 8px;
        padding: 9px;
        border-radius: 11px;
    }

    .inv-page .inv-float-top {
        top: 0;
        left: 0;
    }

    .inv-page .inv-float-right {
        top: 85px;
        right: 0;
    }

    .inv-page .inv-float-bottom {
        bottom: 0;
        left: 0;
    }

    .inv-page .inv-float-icon {
        flex-basis: 31px;
        width: 31px;
        height: 31px;
        border-radius: 9px;
        font-size: 12px;
    }

    .inv-page .inv-float-title {
        font-size: 9px;
    }

    .inv-page .inv-float-subtitle {
        font-size: 8px;
    }

    .inv-page .inv-content {
        padding: 32px 0 42px;
    }

    .inv-page .inv-section-title {
        font-size: 22px;
    }











    .inv-page .inv-sidebar {
        grid-template-columns: 1fr;
    }

    .inv-page .inv-opportunity-list {
        grid-template-columns: 1fr;
    }

    .inv-page .inv-opportunity-card:hover {
        transform: none;
    }
}
</style>
@endpush

@section('content')
<div class="inv-page">

    {{-- HERO SECTION --}}
    <section class="inv-hero">
        <div class="inv-container">
            <div class="inv-hero-grid">

                <div class="inv-hero-copy">

                    <div class="inv-hero-label">
                        <i class="fa-solid fa-bolt"></i>
                        <span>GROW YOUR BUSINESS</span>
                    </div>

                    <h1 class="inv-hero-title">
                        Find the Right
                        <span>Investment Partners</span>
                    </h1>

                    <p class="inv-hero-description">
                        Present your business opportunity to potential investors.
                        Share your funding goals, explain your vision, and manage
                        investor interest — all in one place with Tech Leaders Network.
                    </p>

                    <div class="inv-hero-actions">
                        <a href="{{ route($role . '.investments.create') }}"
                           class="inv-btn inv-btn-primary">
                            <i class="fa-solid fa-plus"></i>
                            Seek Investment
                        </a>

                        <a href="#investment-list"
                           class="inv-btn inv-btn-secondary">
                            <i class="fa-solid fa-folder-open"></i>
                            My Opportunities
                        </a>
                    </div>

                    <div class="inv-hero-note">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Submit your opportunity and track its review status.</span>
                    </div>

                </div>

                {{-- HERO IMAGE --}}
                <div class="inv-hero-visual">

                    <div class="inv-hero-image-wrap">
                        <img
                            src="{{ asset('assets/img/bow.webp') }}"
                            alt="Investment opportunities and business growth"
                            class="inv-hero-image"
                        >
                    </div>

                    <div class="inv-float-card inv-float-top">
                        <div class="inv-float-icon">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <div>
                            <p class="inv-float-title">Connect with Investors</p>
                            <p class="inv-float-subtitle">Build valuable connections</p>
                        </div>
                    </div>

                    <div class="inv-float-card inv-float-right">
                        <div class="inv-float-icon purple">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div>
                            <p class="inv-float-title">Share Your Vision</p>
                            <p class="inv-float-subtitle">Show your growth potential</p>
                        </div>
                    </div>

                    <div class="inv-float-card inv-float-bottom">
                        <div class="inv-float-icon green">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                            <p class="inv-float-title">Track Your Requests</p>
                            <p class="inv-float-subtitle">Keep opportunities organized</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- INVESTMENT OPPORTUNITIES --}}
    <section class="inv-content" id="investment-list">
        <div class="inv-container">

            @if(session('success'))
                <div class="inv-alert inv-alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="inv-alert inv-alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ session('error') }}
                </div>
            @endif

            <div class="inv-content-grid">

                {{-- SIDEBAR (LEFT) --}}
                <aside class="inv-sidebar">

                    {{-- OVERVIEW + FILTER --}}
                    <div class="inv-side-card">
                        <div class="inv-side-icon">
                            <i class="fa-solid fa-chart-simple"></i>
                        </div>

                        <h3 class="inv-side-title">Your Overview</h3>

                        <div class="inv-stat-grid">
                            <div class="inv-stat">
                                <strong>{{ $stats['total'] }}</strong>
                                <span>Total</span>
                            </div>
                            <div class="inv-stat">
                                <strong>{{ $stats['interests'] }}</strong>
                                <span>Interests</span>
                            </div>
                            <div class="inv-stat">
                                <strong>{{ $stats['meetings'] }}</strong>
                                <span>Meetings</span>
                            </div>
                        </div>

                        <a href="{{ route($role . '.investments.create') }}"
                           class="inv-btn inv-btn-primary inv-side-cta">
                            <i class="fa-solid fa-plus"></i>
                            Seek Investment
                        </a>
                    </div>

                    @if($stats['total'] > 0)
                        <div class="inv-side-card">
                            <div class="inv-side-icon">
                                <i class="fa-solid fa-filter"></i>
                            </div>

                            <h3 class="inv-side-title">Filter by Status</h3>

                            <div class="inv-filter-list">
                                <a href="{{ route($role . '.investments.index') }}#investment-list"
                                   class="inv-filter-btn {{ $activeStatus === null ? 'is-active' : '' }}">
                                    <span>All Opportunities</span>
                                    <span class="inv-filter-count">{{ $stats['total'] }}</span>
                                </a>

                                @foreach($statusFilters as $f)
                                    <a href="{{ route($role . '.investments.index', ['status' => $f['key']]) }}#investment-list"
                                       class="inv-filter-btn {{ $activeStatus === $f['key'] ? 'is-active' : '' }}">
                                        <span>{{ $f['label'] }}</span>
                                        <span class="inv-filter-count">{{ $f['count'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="inv-side-card inv-side-card-blue">
                        <div class="inv-side-icon">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>

                        <h3 class="inv-side-title">
                            Make Your Opportunity Stand Out
                        </h3>

                        <p class="inv-side-description">
                            A clear and well-prepared proposal helps investors
                            understand your business and funding needs.
                        </p>

                        <div class="inv-tips-list">
                            <div class="inv-tip">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Explain your business model and target market.</span>
                            </div>

                            <div class="inv-tip">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Clearly describe your funding requirement and use of funds.</span>
                            </div>

                            <div class="inv-tip">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Share realistic growth plans and business milestones.</span>
                            </div>

                            <div class="inv-tip">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Keep your supporting information accurate and up to date.</span>
                            </div>
                        </div>
                    </div>

                    <div class="inv-side-card">
                        <div class="inv-side-icon">
                            <i class="fa-solid fa-route"></i>
                        </div>

                        <h3 class="inv-side-title">How It Works</h3>

                        <p class="inv-side-description">
                            Follow the funding opportunity process on Tech Leaders Network.
                        </p>

                        <div class="inv-workflow">
                            <div class="inv-workflow-item">
                                <div class="inv-step-number">1</div>
                                <div>
                                    <span class="inv-step-title">Create Opportunity</span>
                                    <span class="inv-step-description">
                                        Add your project and funding details.
                                    </span>
                                </div>
                            </div>

                            <div class="inv-workflow-item">
                                <div class="inv-step-number">2</div>
                                <div>
                                    <span class="inv-step-title">Review Process</span>
                                    <span class="inv-step-description">
                                        Track the opportunity's review status.
                                    </span>
                                </div>
                            </div>

                            <div class="inv-workflow-item">
                                <div class="inv-step-number">3</div>
                                <div>
                                    <span class="inv-step-title">Investor Interest</span>
                                    <span class="inv-step-description">
                                        Monitor interest and meeting requests.
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </aside>

                <main class="inv-main">

                    {{-- SECTION HEADER --}}
                    <div class="inv-section-header">
                        <div>
                            <p class="inv-section-eyebrow">YOUR FUNDING JOURNEY</p>
                            <h2 class="inv-section-title">My Investment Opportunities</h2>
                            <p class="inv-section-description">
                                Manage your funding proposals and monitor investor engagement.
                            </p>
                        </div>

                        <div class="inv-total-label">
                            <i class="fa-solid fa-briefcase"></i>
                            {{ $opportunities->total() }}
                            {{ $opportunities->total() === 1 ? 'Opportunity' : 'Opportunities' }}
                        </div>
                    </div>

                <div class="inv-opportunity-list">

                    @if($opportunities->isEmpty())

                        <div class="inv-empty">
                            <div class="inv-empty-icon">
                                <i class="fa-solid fa-chart-pie"></i>
                            </div>

                            <h3 class="inv-empty-title">
                                No investment opportunities yet
                            </h3>

                            <p class="inv-empty-description">
                                Ready to grow your business? Create an investment
                                opportunity with your funding requirements, business
                                goals, and supporting information.
                            </p>

                            <a href="{{ route($role . '.investments.create') }}"
                               class="inv-btn inv-btn-primary">
                                <i class="fa-solid fa-plus"></i>
                                Create Opportunity
                            </a>
                        </div>

                    @else

                        @foreach($opportunities as $o)

                            @php
                                $statusClass = \Illuminate\Support\Str::slug(
                                    (string) $o->status,
                                    '_'
                                );
                            @endphp

                            <article class="inv-opportunity-card" data-status="{{ $statusClass }}">

                                <div class="inv-card-body">

                                    {{-- BADGES --}}
                                    <div class="inv-card-badges">
                                        @if($o->industry)
                                            <span class="inv-badge">{{ $o->industry }}</span>
                                        @endif

                                        @if($o->stage_label)
                                            <span class="inv-badge">{{ $o->stage_label }}</span>
                                        @endif

                                        <span class="inv-status inv-status-{{ $statusClass }}">
                                            {{ $o->status_label }}
                                        </span>
                                    </div>

                                    {{-- TITLE --}}
                                    <h3 class="inv-project-title">
                                        {{ $o->title }}
                                    </h3>

                                    @if($o->startupProfile)
                                        <p class="inv-card-startup">
                                            <i class="fa-solid fa-building"></i>
                                            {{ $o->startupProfile->startup_name }}
                                        </p>
                                    @endif

                                    {{-- FUNDING --}}
                                    <div class="inv-funding-row">
                                        <span class="inv-funding-label">Funding Required</span>
                                        <span class="inv-funding-value">{{ $o->formatted_amount }}</span>
                                    </div>

                                    {{-- STATS --}}
                                    <div class="inv-card-stats">
                                        <span class="inv-card-stat" title="Interests">
                                            <i class="fa-solid fa-heart"></i>
                                            {{ $o->interests_count }} Interest
                                        </span>

                                        <span class="inv-card-stat" title="Document Requests">
                                            <i class="fa-solid fa-file-shield"></i>
                                            {{ $o->document_requests_count }} Docs
                                        </span>

                                        <span class="inv-card-stat" title="Meetings">
                                            <i class="fa-solid fa-calendar-check"></i>
                                            {{ $o->meetings_count }} Meetings
                                        </span>
                                    </div>

                                    {{-- DETAILS BUTTON --}}
                                    <a href="{{ route($role . '.investments.show', $o) }}"
                                       class="inv-open-btn">
                                        View Opportunity
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    @endif

                </div>

                {{-- PAGINATION (blue square boxes) --}}
                @if($opportunities->hasPages())
                    @php
                        $pgCurrent = $opportunities->currentPage();
                        $pgLast    = $opportunities->lastPage();

                        // window: current +/- 1, always show first & last
                        $pgPages = collect([1, $pgLast])
                            ->merge(range(max(1, $pgCurrent - 1), min($pgLast, $pgCurrent + 1)))
                            ->unique()->sort()->values();
                    @endphp

                    <nav class="inv-pagination" role="navigation" aria-label="Pagination Navigation">
                        <ul>

                            {{-- Previous --}}
                            <li>
                                @if($opportunities->onFirstPage())
                                    <span class="inv-page-box is-disabled" aria-disabled="true">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                    </span>
                                @else
                                    <a href="{{ $opportunities->previousPageUrl() }}#investment-list" rel="prev" aria-label="Previous page" class="inv-page-box">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                                    </a>
                                @endif
                            </li>

                            {{-- Page numbers --}}
                            @foreach($pgPages as $i => $page)
                                @if($i > 0 && $page - $pgPages[$i - 1] > 1)
                                    <li><span class="inv-page-dots">&hellip;</span></li>
                                @endif
                                <li>
                                    @if($page === $pgCurrent)
                                        <span class="inv-page-box is-active" aria-current="page">{{ $page }}</span>
                                    @else
                                        <a href="{{ $opportunities->url($page) }}#investment-list" aria-label="Go to page {{ $page }}" class="inv-page-box">{{ $page }}</a>
                                    @endif
                                </li>
                            @endforeach

                            {{-- Next --}}
                            <li>
                                @if($opportunities->hasMorePages())
                                    <a href="{{ $opportunities->nextPageUrl() }}#investment-list" rel="next" aria-label="Next page" class="inv-page-box">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                    </a>
                                @else
                                    <span class="inv-page-box is-disabled" aria-disabled="true">
                                        <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                    </span>
                                @endif
                            </li>

                        </ul>
                    </nav>
                @endif

                </main>

            </div>
        </div>
    </section>

</div>

@endsection