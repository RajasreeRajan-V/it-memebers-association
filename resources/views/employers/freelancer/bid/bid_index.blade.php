{{-- resources/views/employers/freelancer/bid/bid_index.blade.php --}}
@extends('layouts.app')

@section('title', 'Freelancer Bids')
@section('page-title', 'Freelancer Bids')
@section('page-subtitle', 'Review and manage freelancer bids')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
.fb-page {
    --fb-primary: #3268df;
    --fb-primary-dark: #2452bd;
    --fb-ink: #17233b;
    --fb-text: #566783;
    --fb-muted: #8794aa;
    --fb-border: #e4eaf4;
    --fb-green: #13966b;
    --fb-orange: #d88a20;
    --fb-red: #d84b55;

    /* Typography scale (standard) */
    --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;

    --fs-xs: 12px;
    --fs-sm: 13px;
    --fs-base: 14px;
    --fs-md: 16px;
    --fs-lg: 18px;
    --fs-xl: 22px;
    --fs-hero: 40px;

    --fw-regular: 400;
    --fw-medium: 500;
    --fw-semibold: 600;
    --fw-bold: 700;

    --fb-shadow-sm: 0 1px 2px rgba(15, 23, 42, .04), 0 2px 8px rgba(15, 23, 42, .04);
    --fb-shadow-md: 0 6px 18px rgba(15, 23, 42, .07), 0 14px 32px rgba(15, 23, 42, .05);

    width: 100%;
    max-width: 1500px;
    margin: 0 auto;
    padding: 24px;
    color: var(--fb-ink);
    font-family: var(--font-sans);
    font-size: var(--fs-base);
    line-height: 1.6;
    font-weight: var(--fw-regular);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-rendering: optimizeLegibility;
}

.fb-page *,
.fb-page *::before,
.fb-page *::after {
    box-sizing: border-box;
}

.fb-page button,
.fb-page input,
.fb-page select,
.fb-page textarea {
    font-family: var(--font-sans);
}

.fb-page h1,
.fb-page h2,
.fb-page h3,
.fb-page p {
    margin-top: 0;
}

.fb-page a {
    text-decoration: none;
}

/* =====================================================
   HERO
===================================================== */

.fb-hero {
    position: relative;
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
    align-items: center;
    gap: 32px;
    min-height: 370px;
    margin-bottom: 26px;
    padding: 44px;
    overflow: hidden;
    isolation: isolate;
    border: 1px solid #e2eaff;
    border-radius: 24px;
    background:
        radial-gradient(circle at 90% 8%, rgba(91, 143, 247, .14), transparent 28%),
        linear-gradient(115deg, #f8faff 0%, #f1f5ff 55%, #eaf1ff 100%);
    box-shadow: var(--fb-shadow-md);
}

.fb-hero::before {
    content: "";
    position: absolute;
    z-index: -1;
    top: -150px;
    right: -60px;
    width: 390px;
    height: 390px;
    border-radius: 50%;
    background: rgba(87, 133, 229, .05);
}

.fb-hero::after {
    content: "";
    position: absolute;
    z-index: -1;
    bottom: -190px;
    left: 28%;
    width: 300px;
    height: 300px;
    border-radius: 50%;
    background: rgba(6, 182, 212, .05);
}

.fb-hero-content {
    position: relative;
    z-index: 2;
    min-width: 0;
}

.fb-hero-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 18px;
    padding: 9px 16px;
    color: #2861d9;
    background: #e4edff;
    border-radius: 999px;
    font-size: var(--fs-xs);
    font-weight: var(--fw-semibold);
    letter-spacing: .06em;
    line-height: 1;
}

.fb-hero-label i {
    font-size: var(--fs-base);
}

.fb-hero h1 {
    margin: 0 0 16px;
    color: #0f172a;
    font-size: clamp(30px, 3.2vw, var(--fs-hero));
    font-weight: var(--fw-bold);
    line-height: 1.15;
    letter-spacing: -.03em;
}

.fb-hero h1 span {
    display: inline-block;
    color: #2f6fed;
}

.fb-hero-description {
    max-width: 560px;
    margin: 0;
    color: #5b6b80;
    font-size: var(--fs-md);
    line-height: 1.7;
}

.fb-hero-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 26px;
}

.fb-hero-btn {
    display: inline-flex;
    min-height: 46px;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0 22px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: var(--fs-base);
    font-weight: var(--fw-semibold);
    line-height: 1;
    transition: all .2s ease;
}

.fb-hero-btn-primary {
    color: #fff !important;
    background: #2f6fed;
    box-shadow: 0 8px 20px rgba(47, 111, 237, .22);
}

.fb-hero-btn-primary:hover {
    color: #fff !important;
    background: #245fd7;
    transform: translateY(-1px);
    box-shadow: 0 11px 24px rgba(47, 111, 237, .27);
}

.fb-hero-btn-secondary {
    color: #263d65 !important;
    background: #fff;
    border-color: #d9e3f7;
}

.fb-hero-btn-secondary:hover {
    color: #245fd7 !important;
    background: #f7f9ff;
    border-color: #b9cdf7;
    transform: translateY(-1px);
}

.fb-hero-note {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 22px;
    color: #6b7b93;
    font-size: var(--fs-sm);
    line-height: 1.6;
}

.fb-hero-note i {
    color: #08a77b;
}

/* HERO IMAGE */

.fb-hero-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 0;
    min-height: 270px;
}

.fb-hero-image-frame {
    position: relative;
    z-index: 1;
    display: flex;
    width: 100%;
    max-width: 410px;
    min-height: 250px;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, .95);
    border-radius: 22px;
    background: rgba(255, 255, 255, .7);
    box-shadow: 0 20px 45px rgba(38, 68, 124, .1);
}

.fb-hero-image {
    display: block;
    width: 100%;
    height: 265px;
    object-fit: contain;
    object-position: center;
}

.fb-hero-float {
    position: absolute;
    z-index: 3;
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: 260px;
    padding: 13px 16px;
    border: 1px solid #edf1f8;
    border-radius: 14px;
    background: #fff;
    box-shadow: var(--fb-shadow-md);
}

.fb-hero-float--top {
    top: 4px;
    left: 0;
}

.fb-hero-float--bottom {
    right: 0;
    bottom: 0;
}

.fb-hero-float-icon {
    display: flex;
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    align-items: center;
    justify-content: center;
    color: #3268df;
    background: #edf3ff;
    border-radius: 12px;
    font-size: var(--fs-md);
}

.fb-hero-float-icon--green {
    color: #07986e;
    background: #e6faf2;
}

.fb-hero-float-text strong,
.fb-hero-float-text span {
    display: block;
}

.fb-hero-float-text strong {
    margin-bottom: 2px;
    color: #1b2943;
    font-size: var(--fs-sm);
    font-weight: var(--fw-semibold);
    line-height: 1.35;
}

.fb-hero-float-text span {
    color: #7b8ba4;
    font-size: var(--fs-xs);
    line-height: 1.45;
}

/* =====================================================
   STATISTICS
===================================================== */

.fb-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.fb-stat {
    position: relative;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
    padding: 20px 20px;
    overflow: hidden;
    border: 1px solid var(--fb-border);
    border-radius: 16px;
    background: #fff;
    box-shadow: var(--fb-shadow-sm);
    transition: all .2s ease;
}

.fb-stat:hover {
    transform: translateY(-2px);
    border-color: #d3e0f8;
    box-shadow: var(--fb-shadow-md);
}

.fb-stat::after {
    content: "";
    position: absolute;
    top: 0;
    right: 0;
    width: 56px;
    height: 56px;
    border-radius: 0 0 0 56px;
    opacity: .55;
    pointer-events: none;
}

.fb-stat--total::after { background: #eaf0ff; }
.fb-stat--pending::after { background: #fff2dc; }
.fb-stat--accepted::after { background: #e1f7ed; }
.fb-stat--rejected::after { background: #ffebed; }

.fb-stat__icon {
    display: flex;
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    align-items: center;
    justify-content: center;
    border-radius: 13px;
    font-size: var(--fs-lg);
}

.fb-stat__icon--total { color: #3569dc; background: #edf3ff; }
.fb-stat__icon--pending { color: #c58218; background: #fff4df; }
.fb-stat__icon--accepted { color: #0b9569; background: #e3f8ee; }
.fb-stat__icon--rejected { color: #d74753; background: #ffedef; }

.fb-stat__text {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.fb-stat__label {
    color: #6b7b93;
    font-size: var(--fs-sm);
    font-weight: var(--fw-medium);
    line-height: 1.2;
}

.fb-stat__value {
    color: #0f172a;
    font-size: 28px;
    font-weight: var(--fw-bold);
    line-height: 1;
    letter-spacing: -.02em;
}

/* =====================================================
   SHARED CARDS
===================================================== */

.fb-card {
    margin-bottom: 24px;
    overflow: hidden;
    border: 1px solid var(--fb-border);
    border-radius: 18px;
    background: #fff;
    box-shadow: var(--fb-shadow-sm);
}

/* =====================================================
   SEARCH / FILTER SECTION
===================================================== */

.fb-filters {
    padding: 32px 28px 30px;
    overflow: visible;
}

.fb-filters__heading {
    width: 100%;
    margin: 0 auto 26px;
    text-align: center;
}

.fb-filters__eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-bottom: 12px;
    padding: 7px 14px;
    color: #3564c7;
    background: #edf3ff;
    border: 1px solid #e0e9ff;
    border-radius: 999px;
    font-size: var(--fs-xs);
    font-weight: var(--fw-semibold);
    letter-spacing: .06em;
    line-height: 1.2;
}

.fb-filters__heading h2 {
    margin: 0 0 8px;
    color: #0f172a;
    font-size: var(--fs-xl);
    font-weight: var(--fw-bold);
    line-height: 1.3;
    letter-spacing: -.02em;
}

.fb-filters__heading p {
    max-width: 560px;
    margin: 0 auto;
    color: #7b8ba4;
    font-size: var(--fs-base);
    line-height: 1.65;
}

.fb-filters__divider {
    width: 48px;
    height: 3px;
    margin: 16px auto 0;
    border-radius: 5px;
    background: var(--fb-primary);
}

.fb-filters__form {
    display: flex;
    align-items: flex-end;
    justify-content: center;
    flex-wrap: wrap;
    gap: 14px;
    max-width: 1120px;
    margin: 0 auto;
}

.fb-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 170px;
    margin: 0;
}

.fb-field--grow {
    flex: 1 1 280px;
}

.fb-field label {
    margin: 0;
    color: #475569;
    font-size: var(--fs-sm);
    font-weight: var(--fw-semibold);
    line-height: 1.3;
}

.fb-field input,
.fb-field select {
    width: 100%;
    height: 44px;
    padding: 0 14px;
    color: #1e293b;
    background: #fff;
    border: 1px solid #dbe3ee;
    border-radius: 10px;
    outline: none;
    font-family: inherit;
    font-size: var(--fs-base);
    transition: border-color .2s ease, box-shadow .2s ease;
}

.fb-field input::placeholder {
    color: #94a3b8;
}

.fb-field select { cursor: pointer; }

.fb-field input:focus,
.fb-field select:focus {
    border-color: var(--fb-primary);
    box-shadow: 0 0 0 3px rgba(50, 104, 223, .12);
}

.fb-search {
    position: relative;
}

.fb-search > i {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #8b97ab;
    font-size: var(--fs-base);
    pointer-events: none;
}

.fb-search input { padding-left: 40px; }

/* BUTTONS */

.fb-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 0 20px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-family: inherit;
    font-size: var(--fs-base);
    font-weight: var(--fw-semibold);
    line-height: 1;
    white-space: nowrap;
    cursor: pointer;
    transition: all .2s ease;
}

.fb-btn i { font-size: var(--fs-sm); }

.fb-btn--primary {
    color: #fff;
    background: var(--fb-primary);
    box-shadow: 0 6px 16px rgba(50, 104, 223, .2);
}

.fb-btn--primary:hover {
    color: #fff;
    background: var(--fb-primary-dark);
    transform: translateY(-1px);
}

.fb-btn--outline {
    color: #315fc5;
    background: #f5f8ff;
    border-color: #dce6fb;
}

.fb-btn--outline:hover {
    color: #fff;
    background: var(--fb-primary);
    border-color: var(--fb-primary);
}

.fb-btn--sm {
    min-height: 36px;
    padding: 0 14px;
    font-size: var(--fs-sm);
}

/* =====================================================
   CENTERED PROJECTS HEADING
===================================================== */

.fb-card__head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 30px 22px 24px;
    text-align: center;
    border-bottom: 1px solid #edf0f6;
    background:
        radial-gradient(circle at 50% 0%, rgba(237, 243, 255, .85), transparent 65%),
        #fff;
}

.fb-card__title-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    width: 100%;
}

.fb-card__title-icon {
    display: flex;
    width: 48px;
    height: 48px;
    align-items: center;
    justify-content: center;
    color: var(--fb-primary);
    background: #edf3ff;
    border: 1px solid #e0e9ff;
    border-radius: 14px;
    font-size: var(--fs-lg);
}

.fb-card__title {
    margin: 0;
    color: #0f172a;
    font-size: var(--fs-xl);
    font-weight: var(--fw-bold);
    line-height: 1.3;
    letter-spacing: -.02em;
}

.fb-card__subtitle {
    margin: 6px auto 0;
    color: #7b8ba4;
    font-size: var(--fs-base);
    line-height: 1.65;
}

.fb-card__meta {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 7px 14px;
    color: #315fc5;
    background: #edf3ff;
    border: 1px solid #e0e9ff;
    border-radius: 999px;
    font-size: var(--fs-xs);
    font-weight: var(--fw-semibold);
    line-height: 1.3;
}

/* =====================================================
   TABLE
===================================================== */

.fb-table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.fb-table {
    width: 100%;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

.fb-table thead th {
    padding: 14px 16px;
    color: #6b7b93;
    background: #f8faff;
    border-bottom: 1px solid #e9eef7;
    font-size: var(--fs-xs);
    font-weight: var(--fw-semibold);
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .05em;
    white-space: nowrap;
}

.fb-table tbody td {
    padding: 18px 16px;
    color: #475569;
    background: #fff;
    border-bottom: 1px solid #eef1f6;
    font-size: var(--fs-sm);
    vertical-align: middle;
    transition: background .15s ease;
}

.fb-table tbody tr:last-child td { border-bottom: none; }
.fb-table tbody tr:hover td { background: #fafbff; }

.fb-center { text-align: center !important; }
.fb-right { text-align: right !important; }

/* PROJECT */

.fb-project {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 190px;
    max-width: 300px;
}

.fb-project__top {
    display: flex;
    align-items: center;
    gap: 12px;
}

.fb-project__icon {
    display: flex;
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    align-items: center;
    justify-content: center;
    color: #3569dc;
    background: #edf3ff;
    border: 1px solid #e2eaff;
    border-radius: 11px;
    font-size: var(--fs-base);
}

.fb-project__details {
    display: flex;
    flex-direction: column;
    gap: 3px;
    min-width: 0;
}

.fb-project__title {
    overflow-wrap: anywhere;
    color: #1e293b;
    font-size: var(--fs-base);
    font-weight: var(--fw-semibold);
    line-height: 1.45;
}

.fb-project__id {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #8391a5;
    font-size: var(--fs-xs);
}

/* EMPLOYER */

.fb-person {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 140px;
    white-space: nowrap;
}

.fb-avatar {
    display: inline-flex;
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    align-items: center;
    justify-content: center;
    color: #fff;
    background: linear-gradient(135deg, #5686ee, #3859c8);
    border: 2px solid #eaf0ff;
    border-radius: 11px;
    font-size: var(--fs-sm);
    font-weight: var(--fw-bold);
}

.fb-person__name {
    overflow: hidden;
    max-width: 150px;
    color: #334155;
    font-size: var(--fs-sm);
    font-weight: var(--fw-semibold);
    text-overflow: ellipsis;
}

/* BUDGET */

.fb-budget-wrap {
    display: flex;
    flex-direction: column;
    gap: 3px;
    white-space: nowrap;
}

.fb-budget-label {
    color: #8391a5;
    font-size: var(--fs-xs);
}

.fb-budget {
    color: #0f172a;
    font-size: var(--fs-base);
    font-weight: var(--fw-bold);
}

/* STATUS */

.fb-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-width: 38px;
    min-height: 30px;
    padding: 0 11px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-size: var(--fs-xs);
    font-weight: var(--fw-semibold);
    line-height: 1;
}

.fb-pill--total { color: #3564ca; background: #edf3ff; border-color: #e0e9ff; }
.fb-pill--pending { color: #a56a12; background: #fff5e2; border-color: #ffebc7; }
.fb-pill--accepted { color: #087b57; background: #e6f8f0; border-color: #d4f1e4; }
.fb-pill--rejected { color: #c33e49; background: #fff0f1; border-color: #ffe1e4; }
.fb-pill--zero { color: #94a3b8; background: #f5f6f9; border-color: #eceff4; }

/* FOOTER AND PAGINATION */

.fb-card__foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    padding: 16px 22px;
    background: #fcfdff;
    border-top: 1px solid #edf0f6;
}

.fb-card__foot-text {
    color: #6b7b93;
    font-size: var(--fs-sm);
}

.fb-card__foot-text strong {
    color: #1e293b;
    font-weight: var(--fw-semibold);
}

.fb-pagination nav > div:first-child { display: none; }

.fb-pagination nav,
.fb-pagination ul {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.fb-pagination a,
.fb-pagination span {
    display: inline-flex;
    min-width: 36px;
    height: 36px;
    align-items: center;
    justify-content: center;
    padding: 0 10px;
    color: #64748b;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    font-size: var(--fs-sm);
    font-weight: var(--fw-semibold);
    text-decoration: none;
    transition: all .18s ease;
}

.fb-pagination a:hover {
    color: var(--fb-primary);
    background: #edf3ff;
    border-color: #d6e2fc;
}

.fb-pagination .active span,
.fb-pagination [aria-current="page"] span {
    color: #fff;
    background: var(--fb-primary);
    border-color: var(--fb-primary);
    box-shadow: 0 4px 12px rgba(50, 104, 223, .25);
}

/* EMPTY STATE */

.fb-empty {
    padding: 60px 20px;
    text-align: center;
}

.fb-empty__icon {
    display: flex;
    width: 76px;
    height: 76px;
    align-items: center;
    justify-content: center;
    margin: 0 auto 18px;
    color: #527de0;
    background: #edf3ff;
    border: 1px solid #e1eaff;
    border-radius: 22px;
    font-size: 26px;
}

.fb-empty h3 {
    margin: 0 0 8px;
    color: #0f172a;
    font-size: var(--fs-lg);
    font-weight: var(--fw-bold);
}

.fb-empty p {
    max-width: 440px;
    margin: 0 auto;
    color: #7b8ba4;
    font-size: var(--fs-base);
    line-height: 1.7;
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 1150px) {
    .fb-page { padding: 18px; }

    .fb-hero {
        gap: 22px;
        padding: 32px;
    }

    .fb-hero-visual { min-height: 250px; }

    .fb-hero-image-frame {
        max-width: 350px;
        min-height: 220px;
    }

    .fb-hero-image { height: 235px; }

    .fb-stats { gap: 12px; }

    .fb-stat { padding: 17px 14px; }

    .fb-stat__icon {
        width: 44px;
        height: 44px;
        flex-basis: 44px;
    }

    .fb-table thead th,
    .fb-table tbody td { padding: 14px 12px; }
}

@media (max-width: 850px) {
    .fb-hero {
        grid-template-columns: 1fr;
        padding: 32px;
    }

    .fb-hero-content { max-width: 650px; }

    .fb-hero-visual {
        min-height: 260px;
        margin-top: 5px;
    }

    .fb-hero-image-frame {
        max-width: 400px;
        min-height: 240px;
    }

    .fb-hero-image { height: 250px; }

    .fb-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }

    .fb-field { min-width: 145px; }

    .fb-filters__form { justify-content: stretch; }

    .fb-field--grow { flex-basis: 100%; }
}

/* iOS Safari zooms into any field under 16px, so force 16px on touch screens */
@media (max-width: 991px) {
    .fb-field input,
    .fb-field select {
        height: 46px;
        font-size: 16px !important;
    }

    .fb-search input { padding-left: 42px; }

    .fb-search > i { font-size: var(--fs-md); }
}

@media (max-width: 600px) {
    .fb-page { padding: 12px; }

    .fb-hero {
        gap: 16px;
        padding: 26px 20px;
        border-radius: 18px;
    }

    .fb-hero-label {
        margin-bottom: 16px;
    }

    .fb-hero h1 {
        font-size: 30px;
    }

    .fb-hero-description { font-size: var(--fs-base); }

    .fb-hero-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .fb-hero-btn {
        width: 100%;
        min-height: 48px;
    }

    .fb-hero-visual {
        min-height: 205px;
        padding: 5px 0 12px;
    }

    .fb-hero-image-frame {
        max-width: 300px;
        min-height: 185px;
    }

    .fb-hero-image { height: 195px; }

    .fb-hero-float {
        gap: 8px;
        max-width: 195px;
        padding: 9px 11px;
        border-radius: 12px;
    }

    .fb-hero-float-icon {
        width: 32px;
        height: 32px;
        flex-basis: 32px;
        font-size: var(--fs-sm);
    }

    .fb-hero-float-text strong { font-size: var(--fs-xs); }
    .fb-hero-float-text span { font-size: 11px; }

    .fb-stats { gap: 10px; }

    .fb-stat {
        gap: 10px;
        padding: 15px 12px;
        border-radius: 14px;
    }

    .fb-stat__icon {
        width: 40px;
        height: 40px;
        flex-basis: 40px;
        border-radius: 10px;
        font-size: var(--fs-md);
    }

    .fb-stat__label { font-size: var(--fs-xs); }
    .fb-stat__value { font-size: 24px; }

    .fb-filters { padding: 24px 16px; }

    .fb-filters__heading h2,
    .fb-card__title { font-size: 20px; }

    .fb-filters__heading p,
    .fb-card__subtitle { font-size: var(--fs-sm); }

    .fb-filters__form {
        flex-direction: column;
        align-items: stretch;
    }

    .fb-field,
    .fb-field--grow {
        width: 100%;
        min-width: 0;
        flex-basis: auto;
    }

    .fb-filters__form .fb-btn {
        width: 100%;
        min-height: 46px;
    }

    .fb-card__head { padding: 24px 15px; }

    .fb-card__foot {
        align-items: flex-start;
        flex-direction: column;
        padding: 15px 16px;
    }

    .fb-pagination {
        max-width: 100%;
        overflow-x: auto;
    }

    .fb-table { min-width: 920px; }
}

@media (max-width: 380px) {
    .fb-hero h1 { font-size: 26px; }

    .fb-hero { padding: 22px 16px; }

    .fb-stats { grid-template-columns: 1fr; }

    .fb-stat { padding: 15px; }
}

@media (hover: none) {
    .fb-hero-btn-primary:hover,
    .fb-hero-btn-secondary:hover,
    .fb-btn--primary:hover,
    .fb-stat:hover { transform: none; }
}
</style>
@endpush

@section('content')
<div class="fb-page">

    {{-- HERO SECTION --}}
    <section class="fb-hero">

        <div class="fb-hero-content">

            <div class="fb-hero-label">
                <i class="fas fa-bolt"></i>
                FREELANCER PROJECT MANAGEMENT
            </div>

            <h1>
                Find the Right<br>
                <span>Freelance Talent</span>
            </h1>

            <p class="fb-hero-description">
                Review project proposals from talented freelancers, compare
                bids and budgets, and find the right people to bring your
                ideas to life — all in one place with Tech Leaders Network.
            </p>

            <div class="fb-hero-actions">
                <a href="#fb-projects" class="fb-hero-btn fb-hero-btn-primary">
                    <i class="fas fa-arrow-right"></i>
                    Review Freelancer Bids
                </a>

                <a href="#fb-filters" class="fb-hero-btn fb-hero-btn-secondary">
                    <i class="fas fa-folder-open"></i>
                    Find Your Projects
                </a>
            </div>

            <div class="fb-hero-note">
                <i class="fas fa-shield-alt"></i>
                Review proposals and track bid decisions in one place.
            </div>

        </div>

        {{-- Replace this image path with your own image --}}
        <div class="fb-hero-visual">

            <div class="fb-hero-image-frame">
                <img
                    src="{{ asset('assets/img/bb.webp') }}"
                    alt="Freelancer project bids and collaboration"
                    class="fb-hero-image"
                    onerror="this.style.display='none';">
            </div>

            <div class="fb-hero-float fb-hero-float--top">
                <div class="fb-hero-float-icon">
                    <i class="fas fa-handshake"></i>
                </div>

                <div class="fb-hero-float-text">
                    <strong>Review Freelancer Bids</strong>
                    <span>Compare project proposals</span>
                </div>
            </div>

            <div class="fb-hero-float fb-hero-float--bottom">
                <div class="fb-hero-float-icon fb-hero-float-icon--green">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="fb-hero-float-text">
                    <strong>Track Your Projects</strong>
                    <span>Manage responses with ease</span>
                </div>
            </div>

        </div>

    </section>

    {{-- BID STATISTICS --}}
    <div class="fb-stats">

        <div class="fb-stat fb-stat--total">
            <div class="fb-stat__icon fb-stat__icon--total">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="fb-stat__text">
                <span class="fb-stat__label">Total bids</span>
                <span class="fb-stat__value">{{ $totalBids }}</span>
            </div>
        </div>

        <div class="fb-stat fb-stat--pending">
            <div class="fb-stat__icon fb-stat__icon--pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="fb-stat__text">
                <span class="fb-stat__label">Pending bids</span>
                <span class="fb-stat__value">{{ $pendingBids }}</span>
            </div>
        </div>

        <div class="fb-stat fb-stat--accepted">
            <div class="fb-stat__icon fb-stat__icon--accepted">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="fb-stat__text">
                <span class="fb-stat__label">Accepted bids</span>
                <span class="fb-stat__value">{{ $acceptedBids }}</span>
            </div>
        </div>

        <div class="fb-stat fb-stat--rejected">
            <div class="fb-stat__icon fb-stat__icon--rejected">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="fb-stat__text">
                <span class="fb-stat__label">Rejected bids</span>
                <span class="fb-stat__value">{{ $rejectedBids }}</span>
            </div>
        </div>

    </div>

    {{-- SEARCH AND FILTERS --}}
    <section class="fb-card fb-filters" id="fb-filters">

        <div class="fb-filters__heading">
            <div class="fb-filters__eyebrow">
                <i class="fas fa-search"></i>
                PROJECT DISCOVERY
            </div>

            <h2>Find your projects</h2>

            <p>
                Search and filter projects to review their freelancer bids.
            </p>

            <div class="fb-filters__divider"></div>
        </div>

        <form action="{{ route('employer.freelancer.bids.index') }}"
              method="GET"
              class="fb-filters__form">

            <div class="fb-field fb-field--grow">
                <label for="fb-search">Search projects</label>

                <div class="fb-search">
                    <i class="fas fa-search"></i>
                    <input
                        type="text"
                        id="fb-search"
                        name="search"
                        placeholder="Search by bid number or project"
                        value="{{ request('search') }}">
                </div>
            </div>

            <div class="fb-field">
                <label for="fb-status">Bid status</label>

                <select id="fb-status" name="status">
                    <option value="">All statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>
                    <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>
                        Accepted
                    </option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>
                </select>
            </div>

            <div class="fb-field">
                <label for="fb-sort">Sort projects</label>

                <select id="fb-sort" name="sort">
                    <option value="newest" {{ request('sort', 'newest') == 'newest' ? 'selected' : '' }}>
                        Newest first
                    </option>
                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                        Oldest first
                    </option>
                    <option value="amount_high" {{ request('sort') == 'amount_high' ? 'selected' : '' }}>
                        Amount (high to low)
                    </option>
                    <option value="amount_low" {{ request('sort') == 'amount_low' ? 'selected' : '' }}>
                        Amount (low to high)
                    </option>
                </select>
            </div>

            <button type="submit" class="fb-btn fb-btn--primary">
                <i class="fas fa-filter"></i>
                Apply filters
            </button>

        </form>

    </section>

    {{-- PROJECTS RECEIVING BIDS --}}
    <section class="fb-card" id="fb-projects">

        <div class="fb-card__head">

            <div class="fb-card__title-wrap">
                <div class="fb-card__title-icon">
                    <i class="fas fa-briefcase"></i>
                </div>

                <div>
                    <h2 class="fb-card__title">Projects receiving bids</h2>

                    <p class="fb-card__subtitle">
                        Review proposal activity and manage freelancer responses.
                    </p>
                </div>
            </div>

            <span class="fb-card__meta">
                <i class="fas fa-folder-open"></i>
                {{ $projects->total() }}
                {{ \Illuminate\Support\Str::plural('project', $projects->total()) }}
            </span>

        </div>

        @if ($projects->count())

            <div class="fb-table-wrap">
                <table class="fb-table">

                    <thead>
                        <tr>
                            <th>Project details</th>
                            <th>Employer</th>
                            <th>Project budget</th>
                            <th class="fb-center">Total bids</th>
                            <th class="fb-center">Pending</th>
                            <th class="fb-center">Accepted</th>
                            <th class="fb-center">Rejected</th>
                            <th class="fb-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($projects as $project)

                            @php
                                $bids = $project->freelancerBids;

                                $pendingCount = $bids->where('status', 'pending')->count();
                                $acceptedCount = $bids->where('status', 'accepted')->count();
                                $rejectedCount = $bids->where('status', 'rejected')->count();

                                $rawBudget = (string) $project->budget;

                                $budget = str_contains($rawBudget, '₹')
                                    ? $rawBudget
                                    : '₹' . $rawBudget;
                            @endphp

                            <tr>

                                <td>
                                    <div class="fb-project">
                                        <div class="fb-project__top">
                                            <div class="fb-project__icon">
                                                <i class="fas fa-layer-group"></i>
                                            </div>

                                            <div class="fb-project__details">
                                                <span class="fb-project__title">
                                                    {{ $project->title }}
                                                </span>

                                                <span class="fb-project__id">
                                                    <i class="fas fa-hashtag"></i>
                                                    Project {{ $project->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="fb-person">
                                        <span class="fb-avatar">
                                            {{ strtoupper(substr($project->employer->name ?? 'N', 0, 1)) }}
                                        </span>

                                        <span class="fb-person__name">
                                            {{ $project->employer->name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="fb-budget-wrap">
                                        <span class="fb-budget-label">Estimated budget</span>
                                        <span class="fb-budget">{{ $budget }}</span>
                                    </div>
                                </td>

                                <td class="fb-center">
                                    <span class="fb-pill fb-pill--total">
                                        <i class="fas fa-users"></i>
                                        {{ $project->freelancer_bids_count }}
                                    </span>
                                </td>

                                <td class="fb-center">
                                    <span class="fb-pill {{ $pendingCount ? 'fb-pill--pending' : 'fb-pill--zero' }}">
                                        {{ $pendingCount }}
                                    </span>
                                </td>

                                <td class="fb-center">
                                    <span class="fb-pill {{ $acceptedCount ? 'fb-pill--accepted' : 'fb-pill--zero' }}">
                                        {{ $acceptedCount }}
                                    </span>
                                </td>

                                <td class="fb-center">
                                    <span class="fb-pill {{ $rejectedCount ? 'fb-pill--rejected' : 'fb-pill--zero' }}">
                                        {{ $rejectedCount }}
                                    </span>
                                </td>

                                <td class="fb-right">
                                    <a
                                        href="{{ route('employer.freelancer.bids.project', $project->id) }}"
                                        class="fb-btn fb-btn--outline fb-btn--sm">
                                        View bids
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>

                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="fb-card__foot">

                <div class="fb-card__foot-text">
                    Showing
                    <strong>{{ $projects->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $projects->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $projects->total() }}</strong>
                    projects
                </div>

                <div class="fb-pagination">
                    {{ $projects->appends(request()->query())->links() }}
                </div>

            </div>

        @else

            <div class="fb-empty">
                <div class="fb-empty__icon">
                    <i class="fas fa-folder-open"></i>
                </div>

                <h3>No projects found</h3>

                <p>
                    No projects have received freelancer bids yet, or no
                    projects match your current filters. Try changing your
                    search or status filter.
                </p>
            </div>

        @endif

    </section>

</div>
@endsection