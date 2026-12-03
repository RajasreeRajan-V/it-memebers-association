@extends('layouts.app')

@section('content')

@push('styles')
<style>
    /* ARTICLES INDEX (Mentor) - same design language as Trainings page.
       Left: Filters | Middle: Browse Articles | Right: Quick Actions, Trending, Tips */

    :root {
        --art-primary: #3376F2;
        --art-primary-dark: #245FD0;
        --art-purple: #7257E8;
        --art-green: #22B573;
        --art-orange: #F5A623;
        --art-red: #EF5350;
        --art-bg: #F7F9FD;
        --art-white: #FFFFFF;
        --art-text: #17213A;
        --art-text-dark: #1F2937;
        --art-muted: #7B879A;
        --art-light-muted: #9CA3AF;
        --art-border: #E8EDF5;
        --art-radius: 13px;
        --art-shadow: 0 4px 15px rgba(35, 61, 105, .035);

        /* Distance from top of viewport where the sidebars stay pinned.
           Increase this if your layout has a fixed/sticky top navbar (e.g. 80px). */
        --art-sticky-top: 16px;
    }

    /* Keeps the article list from sitting under a sticky navbar when jumped to */
    #browse-articles {
        scroll-margin-top: calc(var(--art-sticky-top) + 8px);
    }

    .art-page {
        width: 100%;
        min-height: 100vh;
        background: var(--art-bg);
        color: var(--art-text);
        font-family: inherit;
        padding: 0 28px 40px;
        font-size: 15px;
    }

    .art-page .container-fluid {
        width: 100%;
        max-width: 1800px;
        margin: 0 auto;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    /* Alert */
    .art-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 17px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 14px;
        font-weight: 600;
        color: #16764C;
        background: #EAF9F1;
        border: 1px solid #CBEEDC;
    }

    /* Grid */
    .art-row {
        display: grid;
        grid-template-columns: 260px minmax(0, 1fr) 340px;
        gap: 20px;
        width: 100%;
        align-items: start;
    }

    .art-col-filter,
    .art-col-main,
    .art-col-side {
        width: 100%;
        min-width: 0;
    }

    .art-col-filter > .card:not(:last-child) {
        margin-bottom: 18px !important;
    }

    .art-col-side > .card:not(:last-child) {
        margin-bottom: 18px !important;
    }

    /* FIXED SIDEBARS: left (filters) and right (quick actions/trending/tips)
       stay in place while the middle article list scrolls.
       If a sidebar is taller than the screen, it scrolls internally. */
    .art-col-filter,
    .art-col-side {
        position: sticky;
        top: var(--art-sticky-top);
        align-self: start;
        max-height: calc(100vh - var(--art-sticky-top) - 16px);
        overflow-y: auto;
        overflow-x: hidden;
        padding-bottom: 4px;
        scrollbar-width: thin;
        scrollbar-color: #D5DCE8 transparent;
        overscroll-behavior: contain;
    }

    .art-col-filter::-webkit-scrollbar,
    .art-col-side::-webkit-scrollbar {
        width: 5px;
    }

    .art-col-filter::-webkit-scrollbar-thumb,
    .art-col-side::-webkit-scrollbar-thumb {
        background: #D5DCE8;
        border-radius: 999px;
    }

    /* Hero - light blue/white banner with search + top reads panel */
    .art-hero {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, .7fr);
        gap: 36px;
        align-items: center;
        padding: 44px 46px;
        margin-bottom: 20px;
        border-radius: 22px;
        color: var(--art-text);
        border: 1px solid #DCE6F7;
        background: #FFFFFF;
        box-shadow: 0 8px 26px rgba(51, 118, 242, .08);
    }

    /* Single light blue blob */
    .art-hero::after {
        content: "";
        position: absolute;
        width: 400px;
        height: 400px;
        right: -120px;
        top: -170px;
        border-radius: 50%;
        background: rgba(143, 180, 255, .3);
        pointer-events: none;
    }

    .art-hero-content,
    .art-hero-panel {
        position: relative;
        z-index: 2;
        min-width: 0;
    }

    .art-breadcrumb {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 16px;
        color: var(--art-primary);
        font-size: 13px;
        font-weight: 700;
    }

    .art-breadcrumb span {
        color: #9BA5B5;
    }

    .art-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 13px;
        margin-bottom: 14px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #D6E3FB;
        color: var(--art-primary);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .art-hero-title {
        margin: 0;
        font-size: 44px;
        line-height: 1.12;
        font-weight: 800;
        letter-spacing: -1px;
        color: #17213A;
    }

    .art-hero-title .blue {
        background: linear-gradient(90deg, #3376F2, #7257E8);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
    }

    .art-hero-description {
        max-width: 560px;
        margin: 14px 0 22px;
        color: #6B7689;
        font-size: 15px;
        line-height: 1.7;
    }

    /* Hero search */
    .art-hero-search {
        display: flex;
        align-items: center;
        gap: 8px;
        max-width: 560px;
        padding: 6px 6px 6px 16px;
        margin-bottom: 24px;
        background: #fff;
        border-radius: 12px;
        border: 1px solid #DCE6F7;
        box-shadow: 0 8px 20px rgba(51, 118, 242, .12);
    }

    .art-hero-search > i {
        color: #9CA3AF;
        font-size: 14px;
    }

    .art-hero-search input {
        flex: 1;
        min-width: 0;
        height: 42px;
        border: 0;
        outline: none;
        background: transparent;
        font-size: 16px;
        color: #1F2937;
        -webkit-text-size-adjust: 100%;
    }

    .art-hero-search input::placeholder {
        color: #9CA3AF;
    }

    .art-hero-search button {
        flex-shrink: 0;
        height: 42px;
        padding: 0 22px;
        border: 0;
        border-radius: 9px;
        background: var(--art-primary);
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease;
    }

    .art-hero-search button:hover {
        background: var(--art-primary-dark);
    }

    /* Hero stats */
    .art-hero-stats {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .art-mini-stat {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 150px;
        padding: 11px 15px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid #E3EAF6;
        box-shadow: 0 5px 14px rgba(35, 61, 105, .05);
    }

    .art-mini-icon {
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #EEF4FF;
        color: var(--art-primary);
        font-size: 14px;
    }

    .art-mini-stat.orange .art-mini-icon {
        background: #FFF6E7;
        color: var(--art-orange);
    }

    .art-mini-stat.green .art-mini-icon {
        background: #EAF9F2;
        color: var(--art-green);
    }

    .art-mini-value {
        margin: 0;
        font-size: 21px;
        line-height: 1;
        font-weight: 800;
        color: #25304A;
    }

    .art-mini-label {
        margin: 4px 0 0;
        font-size: 12px;
        color: #8993A4;
    }

    /* Hero right panel: top reads */
    .art-hero-panel {
        padding: 18px;
        border-radius: 16px;
        background: rgba(255,255,255,.85);
        border: 1px solid #DCE6F7;
        box-shadow: 0 10px 26px rgba(51, 118, 242, .12);
    }

    .art-hero-panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        font-size: 14px;
        font-weight: 700;
        color: #1F2937;
    }

    .art-hero-panel-head i {
        color: var(--art-orange);
        margin-right: 7px;
    }

    .art-hero-panel-head small {
        font-size: 11px;
        font-weight: 600;
        color: #8993A4;
    }

    .art-hero-top-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 11px 12px;
        margin-top: 8px;
        border-radius: 11px;
        background: #F5F8FF;
        text-decoration: none;
        transition: background .15s ease, transform .15s ease;
    }

    .art-hero-top-item:hover {
        background: #E8F0FF;
        transform: translateX(3px);
    }

    .art-hero-rank {
        width: 28px;
        height: 28px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: linear-gradient(145deg, #5C8DFF, #7A5CF0);
        color: #fff;
        font-size: 13px;
        font-weight: 800;
    }

    .art-hero-top-text {
        min-width: 0;
    }

    .art-hero-top-text p {
        margin: 0;
        font-size: 13px;
        font-weight: 700;
        color: #1F2937;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .art-hero-top-text small {
        display: block;
        margin-top: 2px;
        font-size: 11.5px;
        color: #8993A4;
    }

    .art-hero-panel-empty {
        margin: 0;
        padding: 10px 0;
        font-size: 12.5px;
        color: #8993A4;
    }

    /* Cards */
    .art-card {
        background: #fff;
        border: 1px solid var(--art-border) !important;
        border-radius: var(--art-radius);
        box-shadow: var(--art-shadow);
        overflow: hidden;
    }

    .art-col-main .card-header {
        padding: 18px 16px !important;
    }

    .art-col-main .card-header h2 {
        font-size: 17px !important;
        color: #1F2937;
        font-weight: 700 !important;
    }

    .art-section-title {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 17px;
        font-weight: 700;
        color: #1F2937;
        margin: 0 0 2px;
    }

    .art-section-title i {
        color: var(--art-primary);
    }

    .art-section-sub {
        font-size: 12.5px;
        color: #8993A4;
        margin: 0;
    }

    /* Search */
    .art-search {
        width: 100%;
        border: 1px solid #E2E6ED;
        border-radius: 8px;
        overflow: hidden;
    }

    .art-search .input-group-text {
        border: 0 !important;
        background: #fff !important;
        padding-left: 10px;
        padding-right: 6px;
    }

    .art-search .form-control {
        border: 0 !important;
        box-shadow: none !important;
        height: 42px;
        font-size: 16px;
        color: #374151;
        -webkit-text-size-adjust: 100%;
    }

    .art-search .form-control::placeholder {
        color: #9CA3AF;
        font-size: 13px;
    }

    /* Article list item */
    .art-article-item {
        padding: 15px 14px !important;
        border-bottom: 1px solid #F0F2F5 !important;
        transition: background .15s ease;
        background: #fff;
        cursor: pointer;
    }

    .art-article-item:hover {
        background: #F8FAFF;
    }

    .art-article-item .fw-semibold {
        font-size: 15px;
        color: #1F2937;
    }

    .art-article-item .small {
        font-size: 13px;
    }

    .art-item-thumb {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 10px;
        background: #EEF2F8;
    }

    .art-item-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 20px;
        width: 56px;
        height: 56px;
    }

    .art-tag {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .art-tag-0 {
        background: #EEF4FF;
        color: var(--art-primary);
    }

    .art-tag-1 {
        background: #EAF9F2;
        color: var(--art-green);
    }

    .art-tag-2 {
        background: #F3EFFF;
        color: var(--art-purple);
    }

    /* Inline like/comment buttons - visually same as old meta text */
    .art-inline-action {
        border: 0;
        background: transparent;
        padding: 0;
        margin-left: 8px;
        color: #6B7280;
        font: inherit;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: color .15s ease;
    }

    .art-inline-action:hover {
        color: var(--art-primary);
    }

    .art-inline-action.like-active {
        color: var(--art-red);
    }

    .art-inline-action.like-active i {
        color: var(--art-red);
    }

    .art-inline-action:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    /* Inline comments */
    .art-inline-comments {
        display: none;
        margin: 14px 0 0 70px;
        padding: 14px;
        background: #F8FAFF;
        border: 1px solid #E8EDF5;
        border-radius: 10px;
    }

    .art-inline-comments.open {
        display: block;
    }

    .art-inline-comments-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .art-inline-comments-title {
        margin: 0;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }

    .art-inline-comments-close {
        border: 0;
        background: transparent;
        color: #94A3B8;
        cursor: pointer;
        font-size: 11px;
        padding: 3px;
    }

    .art-inline-comment-list {
        display: flex;
        flex-direction: column;
        gap: 9px;
        margin-bottom: 12px;
    }

    .art-inline-comment {
        display: flex;
        gap: 8px;
    }

    .art-inline-comment-avatar {
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--art-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 700;
    }

    .art-inline-comment-content {
        min-width: 0;
    }

    .art-inline-comment-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 1px;
    }

    .art-inline-comment-name {
        font-size: 10px;
        color: #334155;
        font-weight: 600;
    }

    .art-inline-comment-date {
        font-size: 8px;
        color: #94A3B8;
    }

    .art-inline-comment-text {
        font-size: 10px;
        color: #64748B;
        line-height: 1.5;
        word-break: break-word;
    }

    .art-inline-comment-empty {
        margin: 0;
        padding: 5px 0;
        color: #94A3B8;
        font-size: 10px;
    }

    .art-inline-comment-form {
        display: flex;
        gap: 8px;
        align-items: flex-end;
    }

    .art-inline-comment-form textarea {
        flex: 1;
        min-height: 48px;
        resize: vertical;
        border: 1px solid var(--art-border);
        border-radius: 8px;
        padding: 8px 10px;
        font: inherit;
        font-size: 10px;
        outline: none;
        color: #334155;
        background: #fff;
    }

    .art-inline-comment-form textarea:focus {
        border-color: var(--art-primary);
        box-shadow: 0 0 0 3px rgba(51,118,242,.08);
    }

    .art-inline-comment-submit {
        border: 0;
        min-height: 34px;
        padding: 0 12px;
        border-radius: 7px;
        background: var(--art-primary);
        color: #fff;
        font-size: 10px;
        cursor: pointer;
    }

    .art-inline-comment-submit:hover {
        background: var(--art-primary-dark);
    }

    .art-inline-comment-submit:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    /* 3-dot row actions */
    .art-row-actions-wrap {
        position: relative;
    }

    .art-row-actions-btn {
        width: 30px;
        height: 30px;
        border: none;
        background: #F3F4F6;
        border-radius: 8px;
        color: #6B7280;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .art-row-actions-btn:hover {
        background: #EEF4FF;
        color: var(--art-primary);
    }

    .art-row-actions-menu {
        display: none;
        position: absolute;
        right: 0;
        top: calc(100% + 6px);
        background: #fff;
        border: 1px solid #E7EAF0;
        border-radius: 10px;
        box-shadow: var(--art-shadow);
        min-width: 200px;
        z-index: 20;
        overflow: hidden;
    }

    .art-row-actions-menu.open {
        display: block;
    }

    .art-row-menu-item {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 10px 14px;
        font-size: 13px;
        color: #374151;
        text-decoration: none;
        background: none;
        border: none;
        text-align: left;
        cursor: pointer;
    }

    .art-row-menu-item:hover {
        background: #F8FAFF;
        color: var(--art-primary);
    }

    .art-row-menu-danger {
        color: var(--art-red);
    }

    .art-row-menu-danger:hover {
        background: #FFF0F2;
        color: var(--art-red);
    }

    /* Side / filter cards */
    .art-side-card {
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    .art-side-card-accent {
        height: 3px;
        width: 100%;
        background: var(--art-primary);
    }

    .art-side-card .card-body {
        padding: 18px !important;
    }

    .art-side-label {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #374151;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 15px !important;
    }

    .art-side-label i {
        color: var(--art-primary);
    }

    .art-side-card h3 {
        font-size: 14px !important;
        color: #1F2937;
        font-weight: 700;
    }

    .art-side-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--art-primary);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .art-side-link:hover {
        color: var(--art-primary-dark);
    }

    .art-side-link-sm {
        font-size: 11px;
    }

    /* Quick actions */
    .art-quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 10px;
        text-decoration: none;
        margin-bottom: 8px;
        transition: background .15s ease;
    }

    .art-quick-action:last-child {
        margin-bottom: 0;
    }

    .art-quick-action:hover {
        background: #F8FAFF;
    }

    .art-qa-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .art-qa-text {
        display: flex;
        flex-direction: column;
        font-size: 13px;
        font-weight: 600;
        color: #1F2937;
    }

    .art-qa-text small {
        font-size: 11.5px;
        font-weight: 400;
        color: #6B7280;
    }

    /* Categories dropdown */
    .art-category-select-wrap {
        position: relative;
    }

    .art-category-select {
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background: #F8FAFF;
        border: 1px solid #E2E6ED;
        border-radius: 9px;
        padding: 11px 34px 11px 14px;
        font-size: 13.5px;
        font-weight: 600;
        color: #1F2937;
        cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .art-category-select:hover {
        border-color: #C9D6EF;
    }

    .art-category-select:focus {
        outline: none;
        border-color: var(--art-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    }

    .art-category-select-wrap::after {
        content: "";
        position: absolute;
        right: 14px;
        top: 50%;
        width: 8px;
        height: 8px;
        border-right: 2px solid #7B879A;
        border-bottom: 2px solid #7B879A;
        transform: translateY(-70%) rotate(45deg);
        pointer-events: none;
    }

    /* Popular tags */
    .art-popular-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .art-popular-tags a {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background: #F3F4F6;
        color: #6B7280;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        transition: all .15s ease;
    }

    .art-popular-tags a:hover,
    .art-popular-tags a.active {
        background: #EEF4FF;
        color: var(--art-primary);
    }

    /* Clear filters */
    .art-clear-filters {
        display: block;
        text-align: center;
        font-size: 12px;
        font-weight: 700;
        color: var(--art-muted);
        text-decoration: none;
        padding: 8px;
        border-radius: 8px;
        border: 1px dashed #E2E6ED;
        margin-top: 14px;
        transition: all .15s ease;
    }

    .art-clear-filters:hover {
        color: var(--art-red);
        border-color: #FFD2D6;
        background: #FFF7F7;
    }

    /* Pagination */
    .art-col-main .pagination {
        justify-content: center;
        margin: 10px 0;
    }

    .art-col-main .pagination .page-link {
        font-size: 13px;
        border-radius: 6px;
        margin: 0 2px;
        color: var(--art-primary);
    }

    .art-col-main .pagination .active .page-link {
        background: var(--art-primary);
        border-color: var(--art-primary);
        color: #fff;
    }

    /* Article modal */
    .art-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(17, 24, 39, .55);
        align-items: center;
        justify-content: center;
        z-index: 1050;
        padding: 20px;
        overscroll-behavior: contain;
    }

    .art-modal-overlay.open {
        display: flex;
    }

    .art-modal {
        width: 100%;
        max-width: 620px;
        max-height: 88vh;
        overflow-y: auto;
        background: #fff;
        border-radius: var(--art-radius);
        box-shadow: var(--art-shadow);
        position: relative;
    }

    .art-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 32px;
        height: 32px;
        border: none;
        background: rgba(255,255,255,.9);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 2;
        color: #374151;
        box-shadow: 0 2px 6px rgba(0,0,0,.15);
    }

    .art-modal-cover {
        width: 100%;
        height: 200px;
        overflow: hidden;
        border-radius: var(--art-radius) var(--art-radius) 0 0;
        background: #EEF2F8;
    }

    .art-modal-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .art-modal-body {
        padding: 24px;
    }

    .art-modal-body .modal-body-text {
        white-space: pre-line;
    }

    .art-modal-meta-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 10px;
        margin: 16px 0;
    }

    .art-modal-meta-item {
        background: #F8FAFF;
        border-radius: 10px;
        padding: 10px 14px;
    }

    .art-modal-meta-item .label {
        display: block;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #9CA3AF;
        margin-bottom: 2px;
    }

    .art-modal-meta-item .value {
        font-size: 14px;
        font-weight: 600;
        color: #1F2937;
    }

    .art-modal-like-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border: none;
        background: transparent;
        font-size: 14px;
        font-weight: 600;
        color: #6B7280;
        cursor: pointer;
        border-radius: 6px;
        transition: all .15s ease;
    }

    .art-modal-like-btn:hover {
        background: #FFF0F2;
        color: #EF5350;
    }

    .art-modal-like-btn.liked {
        color: #EF5350;
    }

    .art-modal-like-btn .like-icon {
        width: 18px;
        height: 18px;
    }

    /* Comments in modal */
    .art-comment-form {
        display: flex;
        gap: 10px;
        margin: 12px 0 16px;
    }

    .art-comment-form textarea {
        flex: 1;
        border: 1px solid #E2E6ED;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        resize: vertical;
        min-height: 50px;
        outline: none;
        transition: border-color .15s ease;
    }

    .art-comment-form textarea:focus {
        border-color: var(--art-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .1);
    }

    .art-comment-form button {
        padding: 8px 18px;
        background: var(--art-primary);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s ease;
        align-self: flex-end;
    }

    .art-comment-form button:hover {
        background: var(--art-primary-dark);
    }

    .art-comment-item {
        display: flex;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #F0F2F5;
    }

    .art-comment-item:last-child {
        border-bottom: none;
    }

    .art-comment-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #EEF4FF;
        color: var(--art-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .art-comment-body .name {
        font-size: 13px;
        font-weight: 600;
        color: #1F2937;
    }

    .art-comment-body .date {
        font-size: 11px;
        color: #9CA3AF;
        margin-left: 8px;
    }

    .art-comment-body .text {
        font-size: 13px;
        color: #4B5563;
        margin-top: 2px;
        line-height: 1.5;
    }

    /* iPhone / iOS Safari: inputs must be at least 16px to prevent
       automatic page zoom when the field receives focus. */
    @media screen and (max-width: 991px) {
        .art-page input,
        .art-page textarea,
        .art-page select {
            font-size: 16px !important;
            -webkit-text-size-adjust: 100%;
        }
    }

    /* Responsive */
    @media (min-width: 1500px) {
        .art-row {
            grid-template-columns: 280px minmax(0, 1fr) 380px;
            gap: 24px;
        }

        .art-hero-title {
            font-size: 48px;
        }
    }

    @media (max-width: 1200px) {
        .art-page {
            padding-left: 20px;
            padding-right: 20px;
        }

        .art-row {
            grid-template-columns: 230px minmax(0, 1fr) 300px;
            gap: 16px;
        }

        .art-hero {
            padding: 36px 34px;
            gap: 26px;
        }

        .art-hero-title {
            font-size: 36px;
        }
    }

    @media (max-width: 991px) {
        .art-row {
            grid-template-columns: 1fr;
        }

        /* On tablet/mobile the columns stack, so sidebars are NOT fixed */
        .art-col-filter,
        .art-col-side {
            position: static;
            max-height: none;
            overflow: visible;
            padding-bottom: 0;
        }

        .art-col-filter {
            order: 1;
        }

        .art-col-main {
            order: 2;
        }

        .art-col-side {
            order: 3;
        }

        .art-hero {
            grid-template-columns: 1fr;
            padding: 30px 26px;
        }

        .art-hero-description,
        .art-hero-search {
            max-width: 100%;
        }

        .art-inline-comments {
            margin-left: 0;
        }
    }

    @media (max-width: 767px) {
        .art-page {
            font-size: 14px;
            padding-left: 12px;
            padding-right: 12px;
        }

        .art-hero {
            padding: 24px 18px;
            border-radius: 18px;
        }

        .art-hero-title {
            font-size: 28px;
        }

        .art-hero-description {
            font-size: 13px;
        }

        .art-hero-panel {
            display: none;
        }

        .art-hero-stats {
            flex-direction: column;
            width: 100%;
        }

        .art-mini-stat {
            min-width: 100%;
        }

        .art-article-item .fw-semibold {
            font-size: 14px;
        }

        .art-article-item .small {
            font-size: 12px;
        }

        .art-item-thumb,
        .art-item-icon {
            width: 44px;
            height: 44px;
        }

        .art-modal-meta-grid {
            grid-template-columns: 1fr 1fr;
        }

        .art-inline-comments {
            margin-left: 0;
        }

        .art-inline-comment-form {
            flex-direction: column;
            align-items: stretch;
        }

        .art-inline-comment-submit {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .art-page {
            font-size: 13px;
        }

        .art-hero-title {
            font-size: 24px;
        }

        .art-hero-description {
            font-size: 12px;
        }

        .art-hero-search button {
            padding: 0 14px;
        }

        .art-modal-meta-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush


@php
    /* ---------------- FALLBACK DATA ---------------- */

    $categories = $categories ?? [
        ['slug' => null, 'label' => 'All Articles', 'count' => 0],
        ['slug' => 'software-development', 'label' => 'Software Development', 'count' => 0],
        ['slug' => 'web-development', 'label' => 'Web Development', 'count' => 0],
        ['slug' => 'career-advice', 'label' => 'Career Advice', 'count' => 0],
    ];

    $demoArticles = collect([
        (object)[
            'id' => 1,
            'title' => 'Building Scalable Web Apps with React.js and TypeScript',
            'excerpt' => 'Learn how to build and structure large-scale web applications using React and TypeScript.',
            'body' => 'Learn how to build and structure large-scale web applications using React and TypeScript, with performance and maintainability best practices baked in from the start.',
            'category' => 'Web Development',
            'category_slug' => 'web-development',
            'author' => 'John Doe',
            'published_at' => now()->subDays(2),
            'read_minutes' => 8,
            'views_count' => 3200,
            'likes_count' => 128,
            'comments_count' => 24,
            'image' => 'https://picsum.photos/seed/article1/480/280',
            'comments' => collect(),
        ],
        (object)[
            'id' => 2,
            'title' => '10 Soft Skills That Make You Stand Out at Work',
            'excerpt' => 'Technical skills get you the interview, but soft skills get you the promotion.',
            'body' => 'Technical skills get you the interview, but soft skills get you the promotion.',
            'category' => 'Career Advice',
            'category_slug' => 'career-advice',
            'author' => 'Sarah Wilson',
            'published_at' => now()->subDays(4),
            'read_minutes' => 6,
            'views_count' => 2100,
            'likes_count' => 96,
            'comments_count' => 18,
            'image' => 'https://picsum.photos/seed/article2/480/280',
            'comments' => collect(),
        ],
    ]);

    $articles = $articles ?? $demoArticles;
    $trendingArticles = $trendingArticles ?? $demoArticles->sortByDesc('views_count')->values();

    $activeTab = $activeTab ?? 'all';
    $activeCategory = $activeCategory ?? request('category');
    $activeTag = $activeTag ?? request('q');
    $sort = $sort ?? request('sort', 'latest');

    $totalArticlesCount = method_exists($articles, 'total')
        ? $articles->total()
        : $articles->count();

    $categoriesCount = collect($categories)
        ->filter(fn ($c) => $c['slug'])
        ->count();

    $newThisWeek = $categories[0]['count'] ?? 0;

    $iconPalette = ['art-tag-0', 'art-tag-1', 'art-tag-2'];

    $popularTags = [
        'Career Advice',
        'Web Development',
        'Machine Learning',
        'AI',
        'DevOps',
        'Cybersecurity',
        'Data Science',
        'Cloud Computing'
    ];

    $hasActiveFilters = !empty($activeCategory) || !empty($activeTag);

    $isMentor = auth()->check() && (
        auth()->user()->role === 'mentor' ||
        auth()->user()->is_mentor === true ||
        (method_exists(auth()->user(), 'hasRole') && auth()->user()->hasRole('mentor'))
    );

    $imgUrl = function ($path) {
        return tln_media_url($path) ?? '';
    };
@endphp


<div class="art-page">
    <div class="container-fluid px-3 px-md-4 py-4">

        @if (session('success'))
            <div class="art-alert">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif


        {{-- ================= HERO ================= --}}
        <section class="art-hero">


            <div class="art-hero-content">


                <span class="art-hero-eyebrow">
                    <i class="fa-solid fa-book-open"></i>
                    Knowledge Hub
                </span>

                <h1 class="art-hero-title">
                    Discover. <span class="blue">Learn. Grow.</span>
                </h1>

                <p class="art-hero-description">
                    Explore expert insights, tutorials, career advice &amp; industry trends
                    published by employers &amp; professionals like you.
                </p>

                <form
                    method="GET"
                    action="{{ route('mentor.articles.index') }}#browse-articles"
                    class="art-hero-search"
                >

                    @if(!empty($activeCategory))
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search articles, topics, authors..."
                        aria-label="Search articles"
                    >

                    <button type="submit">Search</button>

                </form>

                <div class="art-hero-stats">

                    <div class="art-mini-stat">
                        <div class="art-mini-icon">
                            <i class="fa-solid fa-newspaper"></i>
                        </div>

                        <div>
                            <p class="art-mini-value">{{ $totalArticlesCount }}</p>
                            <p class="art-mini-label">Total Articles</p>
                        </div>
                    </div>

                    <div class="art-mini-stat orange">
                        <div class="art-mini-icon">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>

                        <div>
                            <p class="art-mini-value">{{ $categoriesCount }}</p>
                            <p class="art-mini-label">Categories</p>
                        </div>
                    </div>

                    <div class="art-mini-stat green">
                        <div class="art-mini-icon">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>

                        <div>
                            <p class="art-mini-value">{{ $newThisWeek }}+</p>
                            <p class="art-mini-label">Published</p>
                        </div>
                    </div>

                </div>

            </div>


            <aside class="art-hero-panel">

                <div class="art-hero-panel-head">
                    <span>
                        <i class="fa-solid fa-fire"></i>
                        Top Reads
                    </span>
                    <small>Most viewed</small>
                </div>

                @forelse ($trendingArticles->take(3) as $heroIndex => $heroArticle)

                    <a
                        href="{{ route('mentor.articles.index', ['sort' => 'most-viewed']) }}#browse-articles"
                        class="art-hero-top-item"
                    >
                        <span class="art-hero-rank">{{ $heroIndex + 1 }}</span>

                        <div class="art-hero-top-text">
                            <p>{{ $heroArticle->title }}</p>
                            <small>
                                {{ $heroArticle->category }}
                                ¡¤
                                {{ number_format($heroArticle->views_count ?? 0) }} views
                            </small>
                        </div>
                    </a>

                @empty

                    <p class="art-hero-panel-empty">
                        No articles yet. Check back soon.
                    </p>

                @endforelse

            </aside>

        </section>


        {{-- ================= MAIN GRID ================= --}}
        <div class="art-row">


            {{-- LEFT: FILTERS (fixed while scrolling) --}}
            <div class="art-col-filter">

                <div class="card art-card art-side-card border-0 mb-4">

                    <div class="art-side-card-accent"></div>

                    <div class="card-body">

                        <p class="art-side-label mb-3">
                            <i class="fa-solid fa-layer-group"></i>
                            Categories
                        </p>

                        <div class="art-category-select-wrap">

                            <select
                                class="art-category-select"
                                id="artCategorySelect"
                                aria-label="Filter by category"
                            >

                                @foreach ($categories as $cat)

                                    @php
                                        $isActive = $cat['slug']
                                            ? ($activeCategory === $cat['slug'])
                                            : empty($activeCategory);

                                        // Keep the current search and sort when switching category.
                                        $keep = array_filter([
                                            'q'    => request('q'),
                                            'sort' => request('sort'),
                                        ]);

                                        $optionUrl = $cat['slug']
                                            ? route('mentor.articles.index', array_merge($keep, ['category' => $cat['slug']]))
                                            : route('mentor.articles.index', $keep);
                                    @endphp

                                    <option
                                        value="{{ $optionUrl }}"
                                        {{ $isActive ? 'selected' : '' }}
                                    >
                                        {{ $cat['label'] }}
                                        {{ $cat['count'] ? ' (' . $cat['count'] . ')' : '' }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>
                </div>


                <div class="card art-card art-side-card border-0 mb-4">

                    <div class="art-side-card-accent"></div>

                    <div class="card-body">

                        <p class="art-side-label mb-3">
                            <i class="fa-solid fa-tags"></i>
                            Popular Tags
                        </p>

                        <div class="art-popular-tags">

                            @foreach ($popularTags as $tag)

                                <a
                                    href="{{ route('mentor.articles.index', ['q' => $tag]) }}#browse-articles"
                                    class="{{ $activeTag === $tag ? 'active' : '' }}"
                                >
                                    {{ $tag }}
                                </a>

                            @endforeach

                        </div>

                    </div>
                </div>


                @if ($hasActiveFilters)

                    <a
                        href="{{ route('mentor.articles.index') }}#browse-articles"
                        class="art-clear-filters"
                    >
                        <i class="fa-solid fa-xmark me-1"></i>
                        Clear all filters
                    </a>

                @endif

            </div>


            {{-- MIDDLE: BROWSE ARTICLES (only this part scrolls) --}}
            <div class="art-col-main">

                <section
                    id="browse-articles"
                    class="card art-card border-0 mb-4"
                >

                    <div class="card-header bg-white border-0 pb-3 pt-3 px-3">

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

                            <div>

                                <h2 class="art-section-title mb-0">
                                    <i class="fa-regular fa-newspaper"></i>
                                    Browse Articles
                                </h2>

                                <p class="art-section-sub">
                                    {{ $totalArticlesCount }}
                                    article{{ $totalArticlesCount === 1 ? '' : 's' }} found
                                </p>

                            </div>


                            <form
                                method="GET"
                                action="{{ route('mentor.articles.index') }}#browse-articles"
                                class="flex-grow-1 max-w-sm"
                            >

                                @if(!empty($activeCategory))
                                    <input
                                        type="hidden"
                                        name="category"
                                        value="{{ $activeCategory }}"
                                    >
                                @endif

                                <div class="input-group input-group-sm art-search">

                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="fa-solid fa-magnifying-glass text-muted"></i>
                                    </span>

                                    <input
                                        type="text"
                                        name="q"
                                        value="{{ request('q') }}"
                                        placeholder="Search articles..."
                                        class="form-control border-start-0 ps-0"
                                    >

                                </div>

                            </form>

                        </div>

                    </div>


                    <div class="list-group list-group-flush">

                        @forelse ($articles as $index => $article)

                            @php

                                $accent = $iconPalette[$index % count($iconPalette)];

                                $liked = in_array(
                                    $article->id,
                                    $likedArticleIds ?? []
                                );

                                $authorName = is_string($article->author ?? null)
                                    ? $article->author
                                    : ($article->author->name ?? 'Unknown Author');

                                $articleImage = $imgUrl(
                                    $article->image_url
                                    ?? $article->image
                                    ?? null
                                );

                            @endphp


                            <div
                                class="list-group-item py-3 border-0 border-bottom art-article-item"
                                role="button"
                                tabindex="0"

                                onclick="artOpenArticleModal(this)"

                                onkeydown="
                                    if(event.key==='Enter'){
                                        artOpenArticleModal(this)
                                    }
                                "

                                data-article-id="{{ $article->id }}"
                                data-title="{{ $article->title }}"
                                data-excerpt="{{ $article->excerpt }}"
                                data-body="{{ $article->body }}"
                                data-category="{{ $article->category }}"
                                data-author="{{ $authorName }}"
                                data-published="{{ optional($article->published_at)->diffForHumans() ?? 'Draft' }}"
                                data-read-minutes="{{ $article->read_minutes ?? 5 }}"
                                data-views="{{ number_format($article->views_count ?? 0) }}"
                                data-likes="{{ $article->likes_count ?? 0 }}"
                                data-comments-count="{{ $article->comments_count ?? 0 }}"
                                data-image="{{ $articleImage }}"
                                data-liked="{{ $liked ? '1' : '0' }}"
                            >

                                <div class="d-flex align-items-start gap-3">


                                    @if($articleImage)

                                        <img
                                            src="{{ $articleImage }}"
                                            class="art-item-thumb flex-shrink-0"
                                            alt=""
                                            loading="lazy"
                                        >

                                    @else

                                        <div class="art-item-icon {{ $accent }} flex-shrink-0">
                                            <i class="fa-solid fa-file-lines"></i>
                                        </div>

                                    @endif


                                    <div class="flex-grow-1 min-w-0">

                                        <div class="d-flex justify-content-between align-items-start gap-2">

                                            <p class="fw-semibold mb-0 text-truncate">
                                                {{ $article->title }}
                                            </p>

                                        </div>


                                        <p class="small text-muted mb-1 text-truncate">
                                            {{ $authorName }}
                                            ¡¤
                                            {{ $article->read_minutes ?? 5 }} min read
                                        </p>


                                        <div class="d-flex flex-wrap gap-1 align-items-center">

                                            <span class="art-tag {{ $accent }}">
                                                {{ $article->category }}
                                            </span>


                                            {{-- VIEWS --}}
                                            <span
                                                class="small text-muted ms-1"
                                                title="Views"
                                            >
                                                <i class="fa-regular fa-eye"></i>
                                                <span data-view-count>
                                                    {{ number_format($article->views_count ?? 0) }}
                                                </span>
                                            </span>


                                            {{-- LIKE BUTTON --}}
                                            <button
                                                type="button"
                                                class="art-inline-action {{ $liked ? 'like-active' : '' }}"
                                                data-inline-like
                                                data-article-id="{{ $article->id }}"
                                                onclick="artToggleInlineLike(this, event)"
                                                title="Like"
                                            >
                                                <i class="{{ $liked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>

                                                <span data-like-count>
                                                    {{ $article->likes_count ?? 0 }}
                                                </span>
                                            </button>


                                            {{-- COMMENT BUTTON --}}
                                            <button
                                                type="button"
                                                class="art-inline-action"
                                                data-inline-comment
                                                data-article-id="{{ $article->id }}"
                                                onclick="artToggleInlineComments(this, event)"
                                                title="Comments"
                                            >
                                                <i class="fa-regular fa-comment"></i>

                                                <span data-comment-count>
                                                    {{ $article->comments_count ?? 0 }}
                                                </span>
                                            </button>

                                        </div>

                                    </div>


                                    {{-- THREE DOT --}}
                                    <div
                                        class="art-row-actions-wrap flex-shrink-0"
                                        onclick="event.stopPropagation()"
                                    >

                                        <button
                                            type="button"
                                            class="art-row-actions-btn"
                                            onclick="artToggleRowMenu(this)"
                                            aria-label="Row actions"
                                        >
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>


                                        <div class="art-row-actions-menu">

                                            <button
                                                type="button"
                                                class="art-row-menu-item"
                                                onclick="artOpenArticleFromMenu(this)"
                                                data-article-id="{{ $article->id }}"
                                            >
                                                <i class="fa-regular fa-eye"></i>
                                                Read
                                            </button>

                                        </div>

                                    </div>

                                </div>


                                {{-- INLINE COMMENTS --}}
                                <div
                                    class="art-inline-comments"
                                    id="art-inline-comments-{{ $article->id }}"
                                    data-inline-comments-panel
                                    onclick="event.stopPropagation()"
                                >

                                    <div class="art-inline-comments-head">

                                        <h4 class="art-inline-comments-title">
                                            <i class="fa-regular fa-comment me-1"></i>
                                            Comments
                                        </h4>

                                        <button
                                            type="button"
                                            class="art-inline-comments-close"
                                            onclick="artCloseInlineComments({{ $article->id }}, event)"
                                        >
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>

                                    </div>


                                    <div
                                        class="art-inline-comment-list"
                                        data-inline-comment-list
                                    >
                                        <p class="art-inline-comment-empty">
                                            Loading comments...
                                        </p>
                                    </div>


                                    <form
                                        class="art-inline-comment-form"
                                        data-inline-comment-form
                                        data-article-id="{{ $article->id }}"
                                    >

                                        @csrf

                                        <textarea
                                            name="body"
                                            maxlength="1000"
                                            required
                                            placeholder="Write a comment..."
                                        ></textarea>

                                        <button
                                            type="submit"
                                            class="art-inline-comment-submit"
                                        >
                                            Post
                                        </button>

                                    </form>

                                </div>

                            </div>

                        @empty

                            <div class="text-center text-muted py-5">
                                No articles found.
                                Try a different search or filter.
                            </div>

                        @endforelse

                    </div>


                    @if (
                        isset($articles)
                        && method_exists($articles, 'links')
                        && $articles->hasPages()
                    )

                        <div class="card-footer bg-white text-center border-0">
                            {{ $articles->withQueryString()->fragment('browse-articles')->links() }}
                        </div>

                    @endif

                </section>

            </div>


            {{-- RIGHT: Quick Actions, Trending, Tips (fixed while scrolling) --}}
            <div class="art-col-side">


                {{-- QUICK ACTIONS --}}
                <div class="card art-card art-side-card border-0 mb-4">

                    <div class="art-side-card-accent"></div>

                    <div class="card-body">

                        <p class="art-side-label mb-3">
                            <i class="fa-solid fa-bolt"></i>
                            Quick Actions
                        </p>


                        <a
                            href="{{ route('mentor.articles.index', ['tab' => 'all']) }}#browse-articles"
                            class="art-quick-action"
                        >

                            <span class="art-qa-icon art-tag-0">
                                <i class="fa-regular fa-newspaper"></i>
                            </span>

                            <span class="art-qa-text">
                                All Articles
                                <small>Browse all published content</small>
                            </span>

                        </a>


                        <a
                            href="{{ route('mentor.articles.index', ['sort' => 'most-viewed']) }}#browse-articles"
                            class="art-quick-action"
                        >

                            <span class="art-qa-icon art-tag-1">
                                <i class="fa-solid fa-fire"></i>
                            </span>

                            <span class="art-qa-text">
                                Most Viewed
                                <small>See what's popular right now</small>
                            </span>

                        </a>


                        <a
                            href="{{ route('mentor.articles.index', ['sort' => 'most-liked']) }}#browse-articles"
                            class="art-quick-action"
                        >

                            <span class="art-qa-icon art-tag-2">
                                <i class="fa-regular fa-heart"></i>
                            </span>

                            <span class="art-qa-text">
                                Most Liked
                                <small>Reader favorites</small>
                            </span>

                        </a>

                    </div>

                </div>


                {{-- TRENDING --}}
                <div class="card art-card art-side-card border-0 mb-4">

                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-0">

                        <h3 class="h6 fw-semibold mb-0">
                            <i
                                class="fa-solid fa-fire me-2"
                                style="color:var(--art-orange);"
                            ></i>
                            Trending
                        </h3>

                        <a
                            href="{{ route('mentor.articles.index', ['sort' => 'most-viewed']) }}#browse-articles"
                            class="art-side-link art-side-link-sm"
                        >
                            View All
                        </a>

                    </div>


                    <div class="list-group list-group-flush">

                        @forelse ($trendingArticles->take(4) as $t)

                            @php

                                $trendImage = $imgUrl(
                                    $t->image_url
                                    ?? $t->image
                                    ?? null
                                );

                                $trendAuthor = is_string($t->author ?? null)
                                    ? $t->author
                                    : ($t->author->name ?? 'Unknown');

                            @endphp


                            <div
                                class="list-group-item py-3 border-0 border-bottom art-article-item"
                                role="button"
                                tabindex="0"

                                onclick="artOpenArticleModal(this)"

                                onkeydown="
                                    if(event.key==='Enter'){
                                        artOpenArticleModal(this)
                                    }
                                "

                                data-article-id="{{ $t->id }}"
                                data-title="{{ $t->title }}"
                                data-excerpt="{{ $t->excerpt }}"
                                data-body="{{ $t->body }}"
                                data-category="{{ $t->category }}"
                                data-author="{{ $trendAuthor }}"
                                data-published="{{ optional($t->published_at)->diffForHumans() }}"
                                data-read-minutes="{{ $t->read_minutes ?? 5 }}"
                                data-views="{{ number_format($t->views_count ?? 0) }}"
                                data-likes="{{ $t->likes_count ?? 0 }}"
                                data-comments-count="{{ $t->comments_count ?? 0 }}"
                                data-image="{{ $trendImage }}"
                                data-liked="0"
                            >

                                <div class="d-flex align-items-center gap-2">

                                    @if($trendImage)

                                        <img
                                            src="{{ $trendImage }}"
                                            class="rounded-3 flex-shrink-0"
                                            width="40"
                                            height="40"
                                            style="object-fit:cover;"
                                            alt=""
                                            loading="lazy"
                                        >

                                    @else

                                        <span
                                            class="art-item-icon art-tag-0 flex-shrink-0"
                                            style="width:40px;height:40px;font-size:13px;"
                                        >
                                            <i class="fa-solid fa-file-lines"></i>
                                        </span>

                                    @endif


                                    <div class="flex-grow-1 min-w-0">

                                        <p class="small fw-semibold mb-0 text-truncate">
                                            {{ \Illuminate\Support\Str::limit($t->title, 32) }}
                                        </p>

                                        <p class="small text-muted mb-0 text-truncate">
                                            {{ $t->read_minutes ?? 5 }} min read
                                            ¡¤
                                            <span data-view-count>
                                                {{ number_format($t->views_count ?? 0) }}
                                            </span>
                                            views
                                        </p>

                                    </div>


                                    <span
                                        class="art-tag art-tag-1 flex-shrink-0"
                                        style="font-size:10px;padding:2px 8px;"
                                    >
                                        {{ $t->category }}
                                    </span>

                                </div>

                            </div>

                        @empty

                            <div class="list-group-item text-center text-muted py-4 small border-0">
                                No trending articles.
                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- TIPS --}}
                <div class="card art-card art-side-card border-0">

                    <div class="art-side-card-accent"></div>

                    <div class="card-body">

                        <p class="art-side-label mb-3">
                            <i class="fa-regular fa-lightbulb"></i>
                            Tips for Readers
                        </p>

                        <ul
                            class="small text-muted mb-0"
                            style="padding-left:18px;margin:0;line-height:1.7;"
                        >
                            <li>Bookmark articles you find valuable</li>
                            <li>Engage with authors through comments</li>
                            <li>Share insights with your network</li>
                            <li>Follow topics that interest you</li>
                            <li>Check back daily for fresh content</li>
                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>
</div>


{{-- ================= ARTICLE MODAL ================= --}}
<div
    class="art-modal-overlay"
    id="artModalOverlay"
    onclick="artCloseModal(event)"
>

    <div
        class="art-modal"
        onclick="event.stopPropagation()"
    >

        <button
            type="button"
            class="art-modal-close"
            onclick="artCloseModal()"
            aria-label="Close"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>


        <div
            class="art-modal-cover"
            id="artModalCover"
            style="display:none;"
        ></div>


        <div class="art-modal-body">

            <span
                class="art-tag mb-3 d-inline-flex"
                id="artModalCategory"
            >
                Category
            </span>


            <h2
                id="artModalTitle"
                class="h5 fw-semibold mb-2"
            ></h2>


            <p class="small text-muted mb-3">
                By
                <span id="artModalAuthor"></span>
                ¡¤
                <span id="artModalDate"></span>
            </p>


            <div class="art-modal-meta-grid">

                <div class="art-modal-meta-item">

                    <span class="label">
                        Read Time
                    </span>

                    <span
                        class="value"
                        id="artModalReadTime"
                    >
                        5 min read
                    </span>

                </div>


                <div class="art-modal-meta-item">

                    <span class="label">
                        Views
                    </span>

                    <span
                        class="value"
                        id="artModalViews"
                    >
                        0
                    </span>

                </div>


                <div class="art-modal-meta-item">

                    <span class="label">
                        Likes
                    </span>

                    <button
                        type="button"
                        class="art-modal-like-btn"
                        id="artModalLikeBtn"
                        data-article-id=""
                    >

                        <svg
                            class="like-icon"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="2"
                            fill="none"
                        >
                            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8z"/>
                        </svg>

                        <span
                            class="like-count"
                            id="artModalLikeCount"
                        >
                            0
                        </span>

                    </button>

                </div>


                <div class="art-modal-meta-item">

                    <span class="label">
                        Comments
                    </span>

                    <span
                        class="value"
                        id="artModalCommentsCount"
                    >
                        0
                    </span>

                </div>

            </div>


            <div
                id="artModalBody"
                class="modal-body-text text-base text-slate-700 leading-relaxed mb-4"
            ></div>


            <div class="pt-2 border-top border-slate-100">

                <h4 class="text-xs font-semibold tracking-widest text-slate-400 uppercase mb-3">
                    Comments
                </h4>


                <form
                    class="art-comment-form"
                    id="artModalCommentForm"
                    data-article-id=""
                >

                    @csrf

                    <textarea
                        name="body"
                        rows="2"
                        required
                        maxlength="1000"
                        placeholder="Write a comment..."
                    ></textarea>

                    <button type="submit">
                        Post
                    </button>

                </form>


                <div
                    id="artModalCommentList"
                    class="space-y-0"
                ></div>

            </div>

        </div>

    </div>

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Laravel Routes
    |--------------------------------------------------------------------------
    */

    const ARTICLE_ROUTES = {
        show: @json(route('mentor.articles.show', ['article' => '__ARTICLE__'])),
        like: @json(route('mentor.articles.like', ['article' => '__ARTICLE__'])),
        comments: @json(route('mentor.articles.comments.index', ['article' => '__ARTICLE__'])),
        commentStore: @json(route('mentor.articles.comments.store', ['article' => '__ARTICLE__']))
    };

    const CSRF_TOKEN = @json(csrf_token());


    /*
    |--------------------------------------------------------------------------
    | URL HELPER
    |--------------------------------------------------------------------------
    */

    function articleUrl(routeTemplate, articleId) {
        return routeTemplate.replace(
            '__ARTICLE__',
            encodeURIComponent(articleId)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | COMMON AJAX HEADERS
    |--------------------------------------------------------------------------
    */

    function ajaxHeaders() {

        return {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': CSRF_TOKEN
        };

    }


    /*
    |--------------------------------------------------------------------------
    | RESPONSE HANDLER
    |--------------------------------------------------------------------------
    */

    async function parseResponse(response) {

        const text = await response.text();

        let data = {};

        try {
            data = text ? JSON.parse(text) : {};
        } catch (e) {
            data = {};
        }


        if (!response.ok) {

            let message =
                data.message ||
                'Something went wrong.';


            if (response.status === 401) {
                message = 'Please login again.';
            }


            if (response.status === 403) {
                message = 'You are not allowed to perform this action.';
            }


            if (response.status === 419) {
                message = 'Your session expired. Please refresh the page and try again.';
            }


            if (response.status === 422) {

                const errors =
                    data.errors || {};

                const firstError =
                    Object.values(errors)
                        .flat()
                        .find(Boolean);

                message =
                    firstError ||
                    'Please enter a valid comment.';

            }


            throw new Error(message);

        }


        return data;

    }


    /*
    |--------------------------------------------------------------------------
    | ESCAPE HTML
    |--------------------------------------------------------------------------
    */

    function escapeHtml(value) {

        const div =
            document.createElement('div');

        div.textContent =
            value == null
                ? ''
                : String(value);

        return div.innerHTML;

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE LIKE UI
    |--------------------------------------------------------------------------
    */

    function updateLikeUI(
        articleId,
        liked,
        likesCount
    ) {

        document
            .querySelectorAll(
                '.art-article-item[data-article-id="' +
                CSS.escape(String(articleId)) +
                '"]'
            )
            .forEach(function (article) {

                article.dataset.liked =
                    liked ? '1' : '0';

                article.dataset.likes =
                    likesCount;


                const count =
                    article.querySelector(
                        '[data-like-count]'
                    );

                if (count) {

                    count.textContent =
                        likesCount;

                }


                const button =
                    article.querySelector(
                        '[data-inline-like]'
                    );

                if (button) {

                    button.classList.toggle(
                        'like-active',
                        liked
                    );


                    const icon =
                        button.querySelector('i');

                    if (icon) {

                        icon.classList.remove(
                            'fa-regular',
                            'fa-solid'
                        );

                        icon.classList.add(
                            liked
                                ? 'fa-solid'
                                : 'fa-regular'
                        );

                        icon.classList.add(
                            'fa-heart'
                        );

                    }

                }

            });


        /*
        |--------------------------------------------------------------------------
        | Modal
        |--------------------------------------------------------------------------
        */

        const modalLike =
            document.getElementById(
                'artModalLikeBtn'
            );

        if (
            modalLike &&
            String(modalLike.dataset.articleId) ===
            String(articleId)
        ) {

            modalLike.classList.toggle(
                'liked',
                liked
            );

            modalLike.dataset.liked =
                liked ? '1' : '0';


            const icon =
                modalLike.querySelector(
                    '.like-icon'
                );

            if (icon) {

                icon.setAttribute(
                    'fill',
                    liked
                        ? 'currentColor'
                        : 'none'
                );

            }


            const modalCount =
                document.getElementById(
                    'artModalLikeCount'
                );

            if (modalCount) {

                modalCount.textContent =
                    likesCount;

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE COMMENT COUNT
    |--------------------------------------------------------------------------
    */

    function updateCommentCount(
        articleId,
        commentsCount
    ) {

        document
            .querySelectorAll(
                '.art-article-item[data-article-id="' +
                CSS.escape(String(articleId)) +
                '"]'
            )
            .forEach(function (article) {

                article.dataset.commentsCount =
                    commentsCount;


                const count =
                    article.querySelector(
                        '[data-comment-count]'
                    );

                if (count) {

                    count.textContent =
                        commentsCount;

                }

            });


        const modalForm =
            document.getElementById(
                'artModalCommentForm'
            );


        if (
            modalForm &&
            String(modalForm.dataset.articleId) ===
            String(articleId)
        ) {

            const modalCount =
                document.getElementById(
                    'artModalCommentsCount'
                );

            if (modalCount) {

                modalCount.textContent =
                    commentsCount;

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | INLINE LIKE BUTTON
    |--------------------------------------------------------------------------
    */

    window.artToggleInlineLike =
        async function(button, event) {

            if (event) {

                event.preventDefault();
                event.stopPropagation();

            }


            const articleId =
                button.dataset.articleId;


            if (!articleId) {

                console.error(
                    'Article ID missing.'
                );

                return;

            }


            if (
                button.dataset.loading === '1'
            ) {
                return;
            }


            button.dataset.loading = '1';


            try {

                const response =
                    await fetch(
                        articleUrl(
                            ARTICLE_ROUTES.like,
                            articleId
                        ),
                        {
                            method: 'POST',

                            headers:
                                ajaxHeaders(),

                            credentials:
                                'same-origin'
                        }
                    );


                const data =
                    await parseResponse(
                        response
                    );


                updateLikeUI(
                    articleId,
                    Boolean(data.liked),
                    Number(
                        data.likes_count || 0
                    )
                );


            } catch (error) {

                console.error(
                    'LIKE ERROR:',
                    error
                );

                alert(
                    error.message ||
                    'Unable to like this article.'
                );

            } finally {

                button.dataset.loading =
                    '0';

            }

        };


    /*
    |--------------------------------------------------------------------------
    | MODAL LIKE BUTTON
    |--------------------------------------------------------------------------
    */

    const modalLikeButton =
        document.getElementById(
            'artModalLikeBtn'
        );


    if (modalLikeButton) {

        modalLikeButton.addEventListener(
            'click',
            async function(event) {

                event.preventDefault();
                event.stopPropagation();


                const button = this;

                const articleId =
                    button.dataset.articleId;


                if (!articleId) {

                    console.error(
                        'Modal article ID missing.'
                    );

                    return;

                }


                if (
                    button.dataset.loading === '1'
                ) {
                    return;
                }


                button.dataset.loading = '1';


                try {

                    const response =
                        await fetch(
                            articleUrl(
                                ARTICLE_ROUTES.like,
                                articleId
                            ),
                            {
                                method: 'POST',

                                headers:
                                    ajaxHeaders(),

                                credentials:
                                    'same-origin'
                            }
                        );


                    const data =
                        await parseResponse(
                            response
                        );


                    updateLikeUI(
                        articleId,
                        Boolean(data.liked),
                        Number(
                            data.likes_count || 0
                        )
                    );


                } catch (error) {

                    console.error(
                        'MODAL LIKE ERROR:',
                        error
                    );

                    alert(
                        error.message ||
                        'Unable to like this article.'
                    );

                } finally {

                    button.dataset.loading =
                        '0';

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | GET COMMENTS
    |--------------------------------------------------------------------------
    */

    async function loadComments(
        articleId,
        container
    ) {

        if (!container) {
            return;
        }


        container.innerHTML = `
            <p class="text-muted small">
                Loading comments...
            </p>
        `;


        try {

            const response =
                await fetch(
                    articleUrl(
                        ARTICLE_ROUTES.comments,
                        articleId
                    ),
                    {
                        method: 'GET',

                        headers:
                            ajaxHeaders(),

                        credentials:
                            'same-origin'
                    }
                );


            const data =
                await parseResponse(
                    response
                );


            const comments =
                Array.isArray(data.comments)
                    ? data.comments
                    : [];


            if (!comments.length) {

                container.innerHTML = `
                    <p class="text-muted small art-no-comments">
                        No comments yet. Be the first to comment.
                    </p>
                `;

                return;

            }


            container.innerHTML =
                comments
                    .map(function(comment) {

                        return `
                            <div class="art-comment-item">

                                <div class="art-comment-avatar">
                                    ${escapeHtml(
                                        (
                                            comment.user_name ||
                                            'U'
                                        ).charAt(0)
                                    ).toUpperCase()}
                                </div>

                                <div class="art-comment-body">

                                    <span class="name">
                                        ${escapeHtml(
                                            comment.user_name ||
                                            'Unknown User'
                                        )}
                                    </span>

                                    <span class="date">
                                        ${escapeHtml(
                                            comment.created_at ||
                                            ''
                                        )}
                                    </span>

                                    <div class="text">
                                        ${escapeHtml(
                                            comment.body ||
                                            ''
                                        )}
                                    </div>

                                </div>

                            </div>
                        `;

                    })
                    .join('');


        } catch (error) {

            console.error(
                'COMMENTS ERROR:',
                error
            );

            container.innerHTML = `
                <p class="text-danger small">
                    ${escapeHtml(
                        error.message ||
                        'Unable to load comments.'
                    )}
                </p>
            `;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | INLINE COMMENT BUTTON
    |--------------------------------------------------------------------------
    */

    window.artToggleInlineComments =
        async function(button, event) {

            if (event) {

                event.preventDefault();
                event.stopPropagation();

            }


            const articleId =
                button.dataset.articleId;


            const panel =
                document.getElementById(
                    'art-inline-comments-' +
                    articleId
                );


            if (!panel) {

                console.error(
                    'Comment panel not found:',
                    articleId
                );

                return;

            }


            const isOpen =
                panel.classList.contains(
                    'open'
                );


            /*
             * Close other comment panels.
             */
            document
                .querySelectorAll(
                    '.art-inline-comments.open'
                )
                .forEach(function(item) {

                    item.classList.remove(
                        'open'
                    );

                });


            if (isOpen) {

                return;

            }


            panel.classList.add(
                'open'
            );


            const list =
                panel.querySelector(
                    '[data-inline-comment-list]'
                );


            await loadComments(
                articleId,
                list
            );

        };


    /*
    |--------------------------------------------------------------------------
    | CLOSE INLINE COMMENTS
    |--------------------------------------------------------------------------
    */

    window.artCloseInlineComments =
        function(articleId, event) {

            if (event) {

                event.preventDefault();
                event.stopPropagation();

            }


            const panel =
                document.getElementById(
                    'art-inline-comments-' +
                    articleId
                );


            if (panel) {

                panel.classList.remove(
                    'open'
                );

            }

        };


    /*
    |--------------------------------------------------------------------------
    | INLINE COMMENT FORM
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-inline-comment-form]'
        )
        .forEach(function(form) {

            form.addEventListener(
                'submit',
                async function(event) {

                    event.preventDefault();
                    event.stopPropagation();


                    const articleId =
                        form.dataset.articleId;


                    const textarea =
                        form.querySelector(
                            'textarea'
                        );


                    const submit =
                        form.querySelector(
                            'button[type="submit"]'
                        );


                    const body =
                        textarea.value.trim();


                    if (!body) {

                        alert(
                            'Please enter a comment.'
                        );

                        textarea.focus();

                        return;

                    }


                    if (
                        form.dataset.loading === '1'
                    ) {
                        return;
                    }


                    form.dataset.loading = '1';

                    submit.disabled = true;

                    submit.textContent =
                        'Posting...';


                    try {

                        const formData =
                            new FormData();

                        formData.append(
                            'body',
                            body
                        );


                        const response =
                            await fetch(
                                articleUrl(
                                    ARTICLE_ROUTES.commentStore,
                                    articleId
                                ),
                                {
                                    method: 'POST',

                                    headers:
                                        ajaxHeaders(),

                                    credentials:
                                        'same-origin',

                                    body:
                                        formData
                                }
                            );


                        const data =
                            await parseResponse(
                                response
                            );


                        updateCommentCount(
                            articleId,
                            Number(
                                data.comments_count || 0
                            )
                        );


                        const panel =
                            document.getElementById(
                                'art-inline-comments-' +
                                articleId
                            );


                        const list =
                            panel.querySelector(
                                '[data-inline-comment-list]'
                            );


                        list
                            .querySelector(
                                '.art-inline-comment-empty'
                            )
                            ?.remove();


                        list.insertAdjacentHTML(
                            'afterbegin',
                            `
                                <div class="art-inline-comment">

                                    <div class="art-inline-comment-avatar">
                                        ${escapeHtml(
                                            (
                                                data.user_name ||
                                                'Y'
                                            ).charAt(0)
                                        ).toUpperCase()}
                                    </div>

                                    <div class="art-inline-comment-content">

                                        <div class="art-inline-comment-meta">

                                            <span class="art-inline-comment-name">
                                                ${escapeHtml(
                                                    data.user_name ||
                                                    'You'
                                                )}
                                            </span>

                                            <span class="art-inline-comment-date">
                                                ${escapeHtml(
                                                    data.created_at ||
                                                    'Just now'
                                                )}
                                            </span>

                                        </div>

                                        <div class="art-inline-comment-text">
                                            ${escapeHtml(
                                                data.body ||
                                                body
                                            )}
                                        </div>

                                    </div>

                                </div>
                            `
                        );


                        textarea.value = '';


                    } catch (error) {

                        console.error(
                            'COMMENT POST ERROR:',
                            error
                        );

                        alert(
                            error.message ||
                            'Unable to post comment.'
                        );

                    } finally {

                        form.dataset.loading =
                            '0';

                        submit.disabled =
                            false;

                        submit.textContent =
                            'Post';

                    }

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | MODAL COMMENT FORM
    |--------------------------------------------------------------------------
    */

    const modalCommentForm =
        document.getElementById(
            'artModalCommentForm'
        );


    if (modalCommentForm) {

        modalCommentForm.addEventListener(
            'submit',
            async function(event) {

                event.preventDefault();
                event.stopPropagation();


                const form = this;

                const articleId =
                    form.dataset.articleId;


                const textarea =
                    form.querySelector(
                        'textarea'
                    );


                const submit =
                    form.querySelector(
                        'button[type="submit"]'
                    );


                const body =
                    textarea.value.trim();


                if (!body) {

                    alert(
                        'Please enter a comment.'
                    );

                    textarea.focus();

                    return;

                }


                if (
                    form.dataset.loading === '1'
                ) {
                    return;
                }


                form.dataset.loading = '1';

                submit.disabled = true;

                submit.textContent =
                    'Posting...';


                try {

                    const formData =
                        new FormData();

                    formData.append(
                        'body',
                        body
                    );


                    const response =
                        await fetch(
                            articleUrl(
                                ARTICLE_ROUTES.commentStore,
                                articleId
                            ),
                            {
                                method: 'POST',

                                headers:
                                    ajaxHeaders(),

                                credentials:
                                    'same-origin',

                                body:
                                    formData
                            }
                        );


                    const data =
                        await parseResponse(
                            response
                        );


                    updateCommentCount(
                        articleId,
                        Number(
                            data.comments_count || 0
                        )
                    );


                    const list =
                        document.getElementById(
                            'artModalCommentList'
                        );


                    list
                        .querySelector(
                            '.art-no-comments'
                        )
                        ?.remove();


                    list.insertAdjacentHTML(
                        'afterbegin',
                        `
                            <div class="art-comment-item">

                                <div class="art-comment-avatar">
                                    ${escapeHtml(
                                        (
                                            data.user_name ||
                                            'Y'
                                        ).charAt(0)
                                    ).toUpperCase()}
                                </div>

                                <div class="art-comment-body">

                                    <span class="name">
                                        ${escapeHtml(
                                            data.user_name ||
                                            'You'
                                        )}
                                    </span>

                                    <span class="date">
                                        ${escapeHtml(
                                            data.created_at ||
                                            'Just now'
                                        )}
                                    </span>

                                    <div class="text">
                                        ${escapeHtml(
                                            data.body ||
                                            body
                                        )}
                                    </div>

                                </div>

                            </div>
                        `
                    );


                    textarea.value = '';


                } catch (error) {

                    console.error(
                        'MODAL COMMENT ERROR:',
                        error
                    );

                    alert(
                        error.message ||
                        'Unable to post comment.'
                    );

                } finally {

                    form.dataset.loading =
                        '0';

                    submit.disabled =
                        false;

                    submit.textContent =
                        'Post';

                }

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | OPEN ARTICLE
    |--------------------------------------------------------------------------
    */

    window.artOpenArticleModal =
        async function(card) {

            if (!card) return;


            const d =
                card.dataset;


            const articleId =
                d.articleId;


            /*
             * Fill modal immediately.
             */
            document.getElementById(
                'artModalTitle'
            ).textContent =
                d.title || 'Untitled';


            document.getElementById(
                'artModalCategory'
            ).textContent =
                d.category || 'Article';


            document.getElementById(
                'artModalAuthor'
            ).textContent =
                d.author || 'Unknown Author';


            document.getElementById(
                'artModalDate'
            ).textContent =
                d.published || '';


            document.getElementById(
                'artModalReadTime'
            ).textContent =
                (d.readMinutes || 5) +
                ' min read';


            document.getElementById(
                'artModalViews'
            ).textContent =
                d.views || '0';


            document.getElementById(
                'artModalLikeCount'
            ).textContent =
                d.likes || '0';


            document.getElementById(
                'artModalCommentsCount'
            ).textContent =
                d.commentsCount || '0';


            document.getElementById(
                'artModalBody'
            ).textContent =
                d.body ||
                d.excerpt ||
                'No content available.';


            /*
             * Image.
             */
            const cover =
                document.getElementById(
                    'artModalCover'
                );


            cover.innerHTML = '';


            if (d.image) {

                const image =
                    document.createElement(
                        'img'
                    );

                image.src =
                    d.image;

                image.alt =
                    d.title || '';

                cover.appendChild(
                    image
                );

                cover.style.display =
                    'block';

            } else {

                cover.style.display =
                    'none';

            }


            /*
             * Set modal article ID.
             */
            document.getElementById(
                'artModalLikeBtn'
            ).dataset.articleId =
                articleId;


            document.getElementById(
                'artModalCommentForm'
            ).dataset.articleId =
                articleId;


            /*
             * Initial like state.
             */
            updateLikeUI(
                articleId,
                d.liked === '1',
                Number(d.likes || 0)
            );


            /*
             * Open.
             */
            document
                .getElementById(
                    'artModalOverlay'
                )
                .classList.add('open');


            document.body.style.overflow =
                'hidden';


            /*
             * Load comments.
             */
            await loadComments(
                articleId,
                document.getElementById(
                    'artModalCommentList'
                )
            );


            /*
             |--------------------------------------------------------------------------
             | IMPORTANT:
             | Call show endpoint.
             | Your controller increments views_count here.
             |--------------------------------------------------------------------------
             */

            try {

                const response =
                    await fetch(
                        articleUrl(
                            ARTICLE_ROUTES.show,
                            articleId
                        ),
                        {
                            method: 'GET',

                            headers:
                                ajaxHeaders(),

                            credentials:
                                'same-origin'
                        }
                    );


                const data =
                    await parseResponse(
                        response
                    );


                /*
                 * Latest views.
                 */
                if (
                    data.views_count !== undefined
                ) {

                    document.getElementById(
                        'artModalViews'
                    ).textContent =
                        Number(
                            data.views_count
                        ).toLocaleString();


                    document
                        .querySelectorAll(
                            '.art-article-item[data-article-id="' +
                            CSS.escape(String(articleId)) +
                            '"]'
                        )
                        .forEach(function(row) {

                            row.dataset.views =
                                data.views_count;


                            const view =
                                row.querySelector(
                                    '[data-view-count]'
                                );

                            if (view) {

                                view.textContent =
                                    Number(
                                        data.views_count
                                    ).toLocaleString();

                            }

                        });

                }


                /*
                 * Latest likes.
                 */
                if (
                    data.likes_count !== undefined
                ) {

                    updateLikeUI(
                        articleId,
                        Boolean(data.liked),
                        Number(
                            data.likes_count
                        )
                    );

                }


                /*
                 * Latest comments count.
                 */
                if (
                    data.comments_count !== undefined
                ) {

                    updateCommentCount(
                        articleId,
                        Number(
                            data.comments_count
                        )
                    );

                }


                /*
                 * Latest comments.
                 */
                if (
                    Array.isArray(data.comments)
                ) {

                    const list =
                        document.getElementById(
                            'artModalCommentList'
                        );


                    if (!data.comments.length) {

                        list.innerHTML = `
                            <p class="text-muted small art-no-comments">
                                No comments yet. Be the first to comment.
                            </p>
                        `;

                    } else {

                        list.innerHTML =
                            data.comments
                                .map(function(comment) {

                                    return `
                                        <div class="art-comment-item">

                                            <div class="art-comment-avatar">
                                                ${escapeHtml(
                                                    (
                                                        comment.user_name ||
                                                        'U'
                                                    ).charAt(0)
                                                ).toUpperCase()}
                                            </div>

                                            <div class="art-comment-body">

                                                <span class="name">
                                                    ${escapeHtml(
                                                        comment.user_name ||
                                                        'Unknown User'
                                                    )}
                                                </span>

                                                <span class="date">
                                                    ${escapeHtml(
                                                        comment.created_at ||
                                                        ''
                                                    )}
                                                </span>

                                                <div class="text">
                                                    ${escapeHtml(
                                                        comment.body ||
                                                        ''
                                                    )}
                                                </div>

                                            </div>

                                        </div>
                                    `;

                                })
                                .join('');

                    }

                }


            } catch (error) {

                console.error(
                    'ARTICLE LOAD ERROR:',
                    error
                );

            }

        };


    /*
    |--------------------------------------------------------------------------
    | 3 DOT MENU
    |--------------------------------------------------------------------------
    */

    window.artToggleRowMenu =
        function(button) {

            event?.stopPropagation();


            const menu =
                button.nextElementSibling;


            document
                .querySelectorAll(
                    '.art-row-actions-menu.open'
                )
                .forEach(function(item) {

                    if (item !== menu) {

                        item.classList.remove(
                            'open'
                        );

                    }

                });


            if (menu) {

                menu.classList.toggle(
                    'open'
                );

            }

        };


    /*
    |--------------------------------------------------------------------------
    | READ FROM THREE-DOT MENU
    |--------------------------------------------------------------------------
    */

    window.artOpenArticleFromMenu =
        function(button) {

            if (event) {

                event.preventDefault();
                event.stopPropagation();

            }


            const articleId =
                button.dataset.articleId;


            const card =
                document.querySelector(
                    '.art-article-item[data-article-id="' +
                    CSS.escape(String(articleId)) +
                    '"]'
                );


            if (card) {

                artOpenArticleModal(
                    card
                );

            }

        };


    /*
    |--------------------------------------------------------------------------
    | CLOSE MODAL
    |--------------------------------------------------------------------------
    */

    window.artCloseModal =
        function(event) {

            if (
                event &&
                event.target !==
                document.getElementById(
                    'artModalOverlay'
                )
            ) {
                return;
            }


            document
                .getElementById(
                    'artModalOverlay'
                )
                .classList.remove(
                    'open'
                );


            document.body.style.overflow =
                '';

        };


    /*
    |--------------------------------------------------------------------------
    | CLOSE WITH ESC
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'keydown',
        function(event) {

            if (
                event.key === 'Escape'
            ) {

                const overlay =
                    document.getElementById(
                        'artModalOverlay'
                    );


                if (
                    overlay &&
                    overlay.classList.contains(
                        'open'
                    )
                ) {

                    artCloseModal();

                }

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CLOSE MENUS WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'click',
        function(event) {

            if (
                !event.target.closest(
                    '.art-row-actions-wrap'
                )
            ) {

                document
                    .querySelectorAll(
                        '.art-row-actions-menu.open'
                    )
                    .forEach(function(menu) {

                        menu.classList.remove(
                            'open'
                        );

                    });

            }

        }
    );


    /*
    |--------------------------------------------------------------------------
    | CATEGORY FILTER (navigate on change)
    |--------------------------------------------------------------------------
    | Each <option> value is a full URL such as
    | /mentor/articles?category=web-development.
    | Without this listener, choosing a category did nothing.
    */

    const categorySelect = document.getElementById('artCategorySelect');

    if (categorySelect) {
        categorySelect.addEventListener('change', function () {
            const url = this.value;

            if (url) {
                window.location.href = url + '#browse-articles';
            }
        });
    }


    /*
    |--------------------------------------------------------------------------
    | SCROLL TO ARTICLE LIST AFTER SEARCH / SORT / FILTER / PAGINATION
    |--------------------------------------------------------------------------
    | The page reloads on every filter action. Browsers often restore an old
    | scroll position or ignore the #browse-articles anchor on form submits,
    | so we scroll there explicitly (and again after images finish loading,
    | because late layout shifts move the target).
    */

    if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
    }

    function scrollToBrowseArticles() {
        const target = document.getElementById('browse-articles');

        if (!target) {
            return;
        }

        const offset =
            (parseInt(
                getComputedStyle(document.documentElement)
                    .getPropertyValue('--art-sticky-top'),
                10
            ) || 16) + 8;

        const y =
            target.getBoundingClientRect().top +
            window.pageYOffset -
            offset;

        window.scrollTo({ top: Math.max(y, 0), behavior: 'auto' });
    }

    const urlParams = new URLSearchParams(window.location.search);

    const shouldScrollToList =
        window.location.hash === '#browse-articles' ||
        ['q', 'category', 'sort', 'tab', 'page'].some(function (key) {
            return urlParams.has(key);
        });

    if (shouldScrollToList) {
        scrollToBrowseArticles();
        setTimeout(scrollToBrowseArticles, 150);
        window.addEventListener('load', scrollToBrowseArticles);
    }

});
</script>
@endpush
@endsection