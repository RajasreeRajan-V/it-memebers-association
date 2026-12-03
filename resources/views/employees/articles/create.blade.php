@extends('layouts.app')

@section('content')

@push('styles')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,500;8..60,600;8..60,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* =========================================================
   ARTICLE CREATE PAGE
   ========================================================= */

.article-create-page {
    --article-ink: #14171f;
    --article-paper: #f5f7fa;
    --article-card: #ffffff;
    --article-border: #e4e7ec;
    --article-border-dark: #cbd0d9;
    --article-blue: #2563eb;
    --article-blue-dark: #1d4ed8;
    --article-blue-soft: #eff6ff;
    --article-muted: #667085;
    --article-green: #15803d;
    --article-green-soft: #ecfdf3;
    --article-orange: #b45309;
    --article-orange-soft: #fff7ed;

    min-height: calc(100vh - 70px);
    background: var(--article-paper);
    color: var(--article-ink);
    font-family: 'Inter', sans-serif;
    padding: 36px 20px 60px;
}

.article-create-page *,
.article-create-page *::before,
.article-create-page *::after {
    box-sizing: border-box;
}

.article-create-container {
    width: min(1180px, 100%);
    margin: 0 auto;
}

/* =========================================================
   TOP HEADER
   ========================================================= */

.article-top {
    margin-bottom: 25px;
}

.article-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #667085;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 17px;
    transition: .2s ease;
}

.article-back:hover {
    color: var(--article-blue);
}

.article-back svg {
    width: 16px;
    height: 16px;
}

.article-rule {
    height: 3px;
    width: 100%;
    border-radius: 10px;
    background:
        linear-gradient(
            90deg,
            var(--article-blue) 0,
            var(--article-blue) 55px,
            #dfe4eb 55px,
            #dfe4eb 100%
        );
    margin-bottom: 17px;
}

.article-eyebrow {
    margin: 0 0 5px;
    color: #667085;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .11em;
    text-transform: uppercase;
}

.article-heading {
    margin: 0;
    color: #101828;
    font-family: 'Source Serif 4', Georgia, serif;
    font-size: 34px;
    line-height: 1.18;
    font-weight: 600;
    letter-spacing: -.02em;
}

.article-subheading {
    margin: 7px 0 0;
    color: #667085;
    font-size: 14px;
    line-height: 1.6;
}

/* =========================================================
   MAIN GRID
   ========================================================= */

.article-editor-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 315px;
    gap: 24px;
    align-items: start;
}

.article-main-column {
    min-width: 0;
}

.article-sidebar {
    min-width: 0;
}

/* =========================================================
   CARD
   ========================================================= */

.article-card {
    background: #fff;
    border: 1px solid var(--article-border);
    border-radius: 18px;
    box-shadow:
        0 1px 2px rgba(16, 24, 40, .03),
        0 12px 35px rgba(16, 24, 40, .045);
}

.article-form-card {
    padding: 28px;
}

/* =========================================================
   FORM
   ========================================================= */

.article-field {
    margin-bottom: 24px;
}

.article-field:last-child {
    margin-bottom: 0;
}

.article-label {
    display: block;
    margin-bottom: 7px;
    color: #344054;
    font-size: 11px;
    line-height: 1.3;
    font-weight: 800;
    letter-spacing: .075em;
    text-transform: uppercase;
}

.article-label .optional {
    color: #98a2b3;
    font-weight: 500;
    letter-spacing: normal;
    text-transform: none;
}

.article-two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px;
    margin-bottom: 24px;
}

.article-input,
.article-select,
.article-textarea {
    width: 100%;
    border: 1px solid var(--article-border-dark);
    border-radius: 10px;
    background: #fff;
    color: #1d2939;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    transition:
        border-color .18s ease,
        box-shadow .18s ease,
        background-color .18s ease;
}

.article-input,
.article-select {
    min-height: 44px;
    padding: 10px 13px;
}

.article-textarea {
    padding: 12px 14px;
    resize: vertical;
    line-height: 1.65;
}

.article-input::placeholder,
.article-textarea::placeholder {
    color: #98a2b3;
}

.article-input:focus,
.article-select:focus,
.article-textarea:focus {
    outline: none;
    border-color: var(--article-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.article-title-input {
    width: 100%;
    border: 0;
    border-bottom: 2px solid #e4e7ec;
    border-radius: 0;
    background: transparent;
    color: #101828;
    font-family: 'Source Serif 4', Georgia, serif;
    font-size: 30px;
    line-height: 1.3;
    font-weight: 600;
    padding: 4px 2px 13px;
    transition: border-color .18s ease;
}

.article-title-input:focus {
    outline: none;
    border-bottom-color: var(--article-blue);
}

.article-title-input::placeholder {
    color: #b7bec9;
    font-weight: 500;
}

.article-title-help {
    margin: 8px 2px 0;
    color: #98a2b3;
    font-size: 11px;
}

.article-content-wrap {
    position: relative;
}

.article-body {
    min-height: 340px;
    font-family: 'Source Serif 4', Georgia, serif;
    font-size: 16px;
    color: #344054;
    line-height: 1.8;
}

.article-body::placeholder {
    font-family: 'Inter', sans-serif;
    font-size: 14px;
}

/* =========================================================
   WORD COUNT
   ========================================================= */

.article-content-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 7px;
}

.article-word-count {
    color: #98a2b3;
    font-size: 11px;
    white-space: nowrap;
}

/* =========================================================
   FILE INPUT
   ========================================================= */

.article-file {
    width: 100%;
    color: #667085;
    font-size: 13px;
}

.article-file::file-selector-button {
    margin-right: 12px;
    padding: 9px 14px;
    border: 0;
    border-radius: 9px;
    background: var(--article-blue-soft);
    color: var(--article-blue-dark);
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.article-file::file-selector-button:hover {
    background: #dbeafe;
}

.article-image-hint {
    margin-top: 7px;
    color: #98a2b3;
    font-size: 11px;
}

/* =========================================================
   PREVIEW
   ========================================================= */

.article-preview-section {
    margin-top: 24px;
}

.article-section-kicker {
    margin: 0 0 9px 2px;
    color: #667085;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.article-preview {
    display: flex;
    overflow: hidden;
    min-height: 132px;
    border: 1px solid var(--article-border);
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 1px 2px rgba(16, 24, 40, .03);
}

.article-preview-thumb {
    width: 145px;
    flex: 0 0 145px;
    min-height: 132px;
    background: #f2f4f7;
    background-position: center;
    background-size: cover;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #b7bec9;
}

.article-preview-content {
    min-width: 0;
    padding: 18px 19px;
}

.article-preview-meta {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 6px;
}

.article-preview-category {
    color: var(--article-blue);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: .06em;
    text-transform: uppercase;
}

.article-preview-dot {
    color: #d0d5dd;
}

.article-preview-readtime {
    color: #98a2b3;
    font-size: 11px;
}

.article-preview-title {
    margin: 0;
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    color: #101828;
    font-family: 'Source Serif 4', Georgia, serif;
    font-size: 18px;
    line-height: 1.3;
    font-weight: 600;
}

.article-preview-excerpt {
    margin: 5px 0 0;
    display: -webkit-box;
    overflow: hidden;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    color: #667085;
    font-size: 12px;
    line-height: 1.5;
}

/* =========================================================
   SIDEBAR
   ========================================================= */

.article-sidebar-stack {
    position: sticky;
    top: 90px;
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.article-side-card {
    padding: 20px;
    background: #fff;
    border: 1px solid var(--article-border);
    border-radius: 16px;
    box-shadow:
        0 1px 2px rgba(16, 24, 40, .03),
        0 8px 24px rgba(16, 24, 40, .035);
}

.article-side-header {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 17px;
}

.article-side-icon {
    width: 36px;
    height: 36px;
    flex: 0 0 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--article-blue-soft);
    color: var(--article-blue);
}

.article-side-icon svg {
    width: 18px;
    height: 18px;
}

.article-side-title {
    margin: 0;
    color: #101828;
    font-size: 14px;
    font-weight: 800;
}

.article-side-subtitle {
    margin: 2px 0 0;
    color: #98a2b3;
    font-size: 11px;
}

/* =========================================================
   CHECKLIST
   ========================================================= */

.article-checklist {
    display: flex;
    flex-direction: column;
}

.article-check {
    display: flex;
    gap: 11px;
    padding: 12px 0;
    border-bottom: 1px solid #eef0f3;
}

.article-check:first-child {
    padding-top: 0;
}

.article-check:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.article-check-icon {
    width: 21px;
    height: 21px;
    flex: 0 0 21px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: var(--article-green-soft);
    color: var(--article-green);
    margin-top: 1px;
}

.article-check-icon svg {
    width: 12px;
    height: 12px;
    stroke-width: 3;
}

.article-check-content {
    min-width: 0;
}

.article-check-title {
    margin: 0;
    color: #344054;
    font-size: 12px;
    line-height: 1.4;
    font-weight: 700;
}

.article-check-text {
    margin: 3px 0 0;
    color: #98a2b3;
    font-size: 11px;
    line-height: 1.45;
}

/* =========================================================
   TIP BOX
   ========================================================= */

.article-tip {
    background: var(--article-blue-soft);
    border-color: #dbeafe;
}

.article-tip .article-side-icon {
    background: #dbeafe;
}

.article-tip-text {
    margin: 0;
    color: #475467;
    font-size: 12px;
    line-height: 1.65;
}

.article-tip-text strong {
    color: #1d4ed8;
}

/* =========================================================
   PUBLISH STATUS
   ========================================================= */

.article-publish-card {
    padding: 18px 20px;
}

.article-publish-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}

.article-publish-info {
    min-width: 0;
}

.article-publish-title {
    margin: 0;
    color: #344054;
    font-size: 13px;
    font-weight: 800;
}

.article-publish-description {
    margin: 3px 0 0;
    color: #98a2b3;
    font-size: 10.5px;
    line-height: 1.4;
}

/* =========================================================
   TOGGLE
   ========================================================= */

.article-status-toggle {
    position: relative;
    display: inline-flex;
    align-items: center;
    flex: 0 0 auto;
    cursor: pointer;
}

.article-status-toggle input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.article-toggle-track {
    position: relative;
    width: 42px;
    height: 24px;
    border-radius: 999px;
    background: #d0d5dd;
    transition: background-color .18s ease;
}

.article-toggle-thumb {
    position: absolute;
    top: 3px;
    left: 3px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    box-shadow: 0 1px 3px rgba(16, 24, 40, .25);
    transition: transform .18s ease;
}

.article-status-toggle input:checked ~ .article-toggle-track {
    background: var(--article-green);
}

.article-status-toggle input:checked ~ .article-toggle-track .article-toggle-thumb {
    transform: translateX(18px);
}

/* =========================================================
   STATUS BADGE
   ========================================================= */

.article-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 9px;
    border-radius: 999px;
    font-size: 10px;
    line-height: 1;
    font-weight: 800;
}

.article-status-badge.draft {
    background: var(--article-orange-soft);
    color: var(--article-orange);
}

.article-status-badge.live {
    background: var(--article-green-soft);
    color: var(--article-green);
}

/* =========================================================
   BOTTOM ACTIONS
   ========================================================= */

.article-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    margin-top: 24px;
    padding-top: 21px;
    border-top: 1px solid #eef0f3;
}

.article-action-status {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.article-action-description {
    color: #98a2b3;
    font-size: 11px;
    line-height: 1.4;
}

.article-buttons {
    display: flex;
    align-items: center;
    gap: 9px;
    flex: 0 0 auto;
}

.article-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 18px;
    border-radius: 10px;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    transition: .18s ease;
}

.article-btn-cancel {
    background: #fff;
    color: #475467;
    border-color: var(--article-border-dark);
}

.article-btn-cancel:hover {
    background: #f9fafb;
    border-color: #98a2b3;
}

.article-btn-submit {
    background: var(--article-blue);
    color: #fff;
    border-color: var(--article-blue);
    box-shadow: 0 2px 5px rgba(37, 99, 235, .18);
}

.article-btn-submit:hover {
    background: var(--article-blue-dark);
    border-color: var(--article-blue-dark);
    transform: translateY(-1px);
}

.article-btn-submit svg {
    width: 15px;
    height: 15px;
    margin-right: 7px;
}

/* =========================================================
   ERROR
   ========================================================= */

.article-errors {
    margin-bottom: 20px;
    padding: 14px 16px;
    border: 1px solid #fecaca;
    border-radius: 12px;
    background: #fef2f2;
    color: #b42318;
    font-size: 13px;
}

.article-errors-title {
    margin: 0 0 7px;
    font-weight: 800;
}

.article-errors ul {
    margin: 0;
    padding-left: 19px;
}

.article-errors li {
    margin: 2px 0;
}

/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 980px) {
    .article-editor-grid {
        grid-template-columns: 1fr;
    }

    .article-sidebar-stack {
        position: static;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: start;
    }

    .article-publish-card {
        grid-column: 1 / -1;
    }
}

@media (max-width: 700px) {
    .article-create-page {
        padding: 25px 13px 45px;
    }

    .article-heading {
        font-size: 28px;
    }

    .article-form-card {
        padding: 20px 16px;
    }

    .article-two-col {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .article-title-input {
        font-size: 25px;
    }

    .article-sidebar-stack {
        grid-template-columns: 1fr;
    }

    .article-publish-card {
        grid-column: auto;
    }

    .article-preview-thumb {
        width: 105px;
        flex-basis: 105px;
    }

    .article-actions {
        align-items: stretch;
        flex-direction: column;
    }

    .article-action-status {
        align-items: flex-start;
    }

    .article-buttons {
        width: 100%;
    }

    .article-btn {
        flex: 1;
    }
}

@media (max-width: 480px) {
    .article-preview {
        display: block;
    }

    .article-preview-thumb {
        width: 100%;
        height: 130px;
        min-height: 130px;
    }

    .article-preview-content {
        padding: 15px;
    }

    .article-body {
        min-height: 280px;
    }

    .article-buttons {
        flex-direction: column-reverse;
    }

    .article-btn {
        width: 100%;
    }
}
</style>

@endpush

<div class="article-create-page">


<div class="article-create-container">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="article-top">

        <a href="{{ route('employee.articles.index') }}" class="article-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Back to Articles
        </a>

        <div class="article-rule"></div>

        <p class="article-eyebrow">New Draft</p>

        <h1 class="article-heading">
            Write a New Article
        </h1>

        <p class="article-subheading">
            Share insights, tutorials, experiences, or useful advice with your peers.
        </p>

    </div>


    {{-- =====================================================
         VALIDATION ERRORS
    ====================================================== --}}
    @if ($errors->any())
        <div class="article-errors">

            <p class="article-errors-title">
                Please fix the following:
            </p>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- =====================================================
         EDITOR + SIDEBAR
    ====================================================== --}}
    <div class="article-editor-grid">


        {{-- =================================================
             MAIN EDITOR
        ================================================== --}}
        <div class="article-main-column">

            <form
                action="{{ isset($article) ? route('employee.articles.update', $article) : route('employee.articles.store') }}"
                method="POST"
                enctype="multipart/form-data"
                id="article-create-form"
            >

                @csrf
                @if (isset($article))
                    @method('PUT')
                @endif


                <div class="article-card article-form-card">


                    {{-- CATEGORY + READ TIME --}}
                    <div class="article-two-col">

                        <div>

                            <label
                                for="category_slug"
                                class="article-label"
                            >
                                Category
                            </label>

                            <select
                                name="category_slug"
                                id="category_slug"
                                required
                                class="article-select"
                            >

                                <option
                                    value=""
                                    disabled
                                    {{ old('category_slug', $article->category_slug ?? '') ? '' : 'selected' }}
                                >
                                    Select a category
                                </option>

                                @foreach ($categoryOptions as $slug => $label)

                                    <option
                                        value="{{ $slug }}"
                                        {{ old('category_slug', $article->category_slug ?? '') === $slug ? 'selected' : '' }}
                                    >
                                        {{ $label }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div>

                            <label
                                for="read_minutes"
                                class="article-label"
                            >
                                Read Time
                            </label>

                            <input
                                type="number"
                                name="read_minutes"
                                id="read_minutes"
                                min="1"
                                max="120"
                                value="{{ old('read_minutes', $article->read_minutes ?? 5) }}"
                                class="article-input"
                            >

                        </div>

                    </div>


                    {{-- TITLE --}}
                    <div class="article-field">

                        <label
                            for="title"
                            class="article-label"
                        >
                            Article Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $article->title ?? '') }}"
                            required
                            placeholder="Your article title..."
                            class="article-title-input"
                        >

                        <p class="article-title-help">
                            Keep your headline clear, specific, and easy to understand.
                        </p>

                    </div>


                    {{-- EXCERPT --}}
                    <div class="article-field">

                        <label
                            for="excerpt"
                            class="article-label"
                        >
                            Excerpt
                            <span class="optional">
                                — optional, shown on the articles list
                            </span>
                        </label>

                        <textarea
                            name="excerpt"
                            id="excerpt"
                            rows="3"
                            maxlength="500"
                            placeholder="Write a short summary of your article..."
                            class="article-textarea"
                        >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>

                    </div>


                    {{-- BODY --}}
                    <div class="article-field">

                        <div class="article-content-header">

                            <label
                                for="body"
                                class="article-label"
                                style="margin-bottom:0;"
                            >
                                Article Content
                            </label>

                            <span
                                id="word-count"
                                class="article-word-count"
                            >
                                0 words
                            </span>

                        </div>

                        <div class="article-content-wrap">

                            <textarea
                                name="body"
                                id="body"
                                rows="16"
                                required
                                placeholder="Start writing your article here..."
                                class="article-textarea article-body"
                            >{{ old('body', $article->body ?? '') }}</textarea>

                        </div>

                    </div>


                    {{-- IMAGE --}}
                    <div class="article-field">

                        <label
                            for="image"
                            class="article-label"
                        >
                            Cover Image
                            <span class="optional">
                                — optional
                            </span>
                        </label>

                        <input
                            type="file"
                            name="image"
                            id="image"
                            accept="image/*"
                            class="article-file"
                        >

                        <p class="article-image-hint">
                            A clean landscape image works best for article cards.
                        </p>

                    </div>


                    {{-- LIVE PREVIEW --}}
                    <div class="article-preview-section">

                        <p class="article-section-kicker">
                            Live Preview
                        </p>

                        <div class="article-preview">

                            <div
                                id="preview-thumb"
                                class="article-preview-thumb"
                            >
                                <svg
                                    width="28"
                                    height="28"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <rect
                                        x="3"
                                        y="3"
                                        width="18"
                                        height="18"
                                        rx="2"
                                    />
                                    <circle
                                        cx="9"
                                        cy="9"
                                        r="1.5"
                                    />
                                    <path d="m21 15-5-5L5 21"/>
                                </svg>
                            </div>


                            <div class="article-preview-content">

                                <div class="article-preview-meta">

                                    <span
                                        id="preview-category"
                                        class="article-preview-category"
                                    >
                                        Category
                                    </span>

                                    <span class="article-preview-dot">
                                        ·
                                    </span>

                                    <span
                                        id="preview-readtime"
                                        class="article-preview-readtime"
                                    >
                                        5 min read
                                    </span>

                                </div>


                                <h3
                                    id="preview-title"
                                    class="article-preview-title"
                                >
                                    Your article title will appear here
                                </h3>


                                <p
                                    id="preview-excerpt"
                                    class="article-preview-excerpt"
                                >
                                    Your excerpt will appear here once you add one.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- ACTIONS --}}
                    <div class="article-actions">

                        <div class="article-action-status">

                            <label class="article-status-toggle">

                                <input
                                    type="checkbox"
                                    name="published"
                                    id="published"
                                    value="1"
                                    {{ old('published') ? 'checked' : '' }}
                                >

                                <span class="article-toggle-track">
                                    <span class="article-toggle-thumb"></span>
                                </span>

                            </label>


                            <span
                                id="status-label"
                                class="article-status-badge draft"
                            >
                                Draft
                            </span>


                            <span class="article-action-description">
                                Publish immediately, or leave it as a draft.
                            </span>

                        </div>


                        <div class="article-buttons">

                            <a
                                href="{{ route('employee.articles.index') }}"
                                class="article-btn article-btn-cancel"
                            >
                                Cancel
                            </a>


                            <button
                                type="submit"
                                name="action"
                                value="draft"
                                class="article-btn article-btn-cancel"
                            >
                                Save as Draft
                            </button>

                            <button
                                type="submit"
                                name="action"
                                value="submit"
                                class="article-btn article-btn-submit"
                            >

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="M12 3v12"/>
                                    <path d="m7 8 5-5 5 5"/>
                                    <path d="M5 13v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5"/>
                                </svg>

                                Publish Article

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>


        {{-- =================================================
             SIDEBAR
        ================================================== --}}
        <aside class="article-sidebar">

            <div class="article-sidebar-stack">


                {{-- BEFORE YOU PUBLISH --}}
                <div class="article-side-card">

                    <div class="article-side-header">

                        <div class="article-side-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="m9 11 3 3L22 4"/>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                            </svg>

                        </div>

                        <div>

                            <h3 class="article-side-title">
                                Before You Publish
                            </h3>

                            <p class="article-side-subtitle">
                                Quick article checklist
                            </p>

                        </div>

                    </div>


                    <div class="article-checklist">


                        <div class="article-check">

                            <div class="article-check-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Use a clear title
                                </p>

                                <p class="article-check-text">
                                    Make the topic immediately understandable.
                                </p>

                            </div>

                        </div>


                        <div class="article-check">

                            <div class="article-check-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Choose the right category
                                </p>

                                <p class="article-check-text">
                                    Help readers find your article easily.
                                </p>

                            </div>

                        </div>


                        <div class="article-check">

                            <div class="article-check-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Add useful content
                                </p>

                                <p class="article-check-text">
                                    Share practical knowledge readers can use.
                                </p>

                            </div>

                        </div>


                        <div class="article-check">

                            <div class="article-check-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Review before publishing
                                </p>

                                <p class="article-check-text">
                                    Check spelling, clarity, and formatting.
                                </p>

                            </div>

                        </div>


                        <div class="article-check">

                            <div class="article-check-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <path d="m5 12 4 4L19 6"/>
                                </svg>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Add a cover image
                                </p>

                                <p class="article-check-text">
                                    A relevant image makes your article easier to notice.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- WRITING TIP --}}
                <div class="article-side-card article-tip">

                    <div class="article-side-header">

                        <div class="article-side-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M9 18h6"/>
                                <path d="M10 22h4"/>
                                <path d="M12 2a7 7 0 0 0-4 12.74V17h8v-2.26A7 7 0 0 0 12 2Z"/>
                            </svg>

                        </div>

                        <div>

                            <h3 class="article-side-title">
                                Writing Tip
                            </h3>

                            <p class="article-side-subtitle">
                                Make your article useful
                            </p>

                        </div>

                    </div>


                    <p class="article-tip-text">
                        Start with the problem or idea you want to explain.
                        Use <strong>short paragraphs</strong> and practical examples
                        so readers can easily follow your article.
                    </p>

                </div>


                {{-- ARTICLE STRUCTURE --}}
                <div class="article-side-card">

                    <div class="article-side-header">

                        <div class="article-side-icon">

                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M4 5h16"/>
                                <path d="M4 10h16"/>
                                <path d="M4 15h10"/>
                                <path d="M4 20h7"/>
                            </svg>

                        </div>

                        <div>

                            <h3 class="article-side-title">
                                Simple Structure
                            </h3>

                            <p class="article-side-subtitle">
                                A useful writing flow
                            </p>

                        </div>

                    </div>


                    <div class="article-checklist">

                        <div class="article-check">

                            <div class="article-check-icon">

                                <span style="font-size:10px;font-weight:800;">
                                    1
                                </span>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Introduce the topic
                                </p>

                                <p class="article-check-text">
                                    Explain what the reader will learn.
                                </p>

                            </div>

                        </div>


                        <div class="article-check">

                            <div class="article-check-icon">

                                <span style="font-size:10px;font-weight:800;">
                                    2
                                </span>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Explain the main points
                                </p>

                                <p class="article-check-text">
                                    Break complicated ideas into sections.
                                </p>

                            </div>

                        </div>


                        <div class="article-check">

                            <div class="article-check-icon">

                                <span style="font-size:10px;font-weight:800;">
                                    3
                                </span>

                            </div>

                            <div class="article-check-content">

                                <p class="article-check-title">
                                    Finish with value
                                </p>

                                <p class="article-check-text">
                                    Give the reader a useful takeaway.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- PUBLISH STATUS --}}
                <div class="article-side-card article-publish-card">

                    <div class="article-publish-row">

                        <div class="article-publish-info">

                            <p class="article-publish-title">
                                Publication Status
                            </p>

                            <p class="article-publish-description">
                                You can save this article as a draft.
                            </p>

                        </div>


                        <span
                            id="sidebar-status-label"
                            class="article-status-badge draft"
                        >
                            Draft
                        </span>

                    </div>

                </div>


            </div>

        </aside>

    </div>

</div>


</div>

{{-- =========================================================
JAVASCRIPT
========================================================== --}}

<script>
(function () {

    'use strict';


    var categoryOptions = @json($categoryOptions);


    var titleInput = document.getElementById('title');
    var excerptInput = document.getElementById('excerpt');
    var categorySelect = document.getElementById('category_slug');
    var readMinutesInput = document.getElementById('read_minutes');
    var bodyInput = document.getElementById('body');
    var imageInput = document.getElementById('image');
    var publishedCheckbox = document.getElementById('published');


    var previewTitle = document.getElementById('preview-title');
    var previewExcerpt = document.getElementById('preview-excerpt');
    var previewCategory = document.getElementById('preview-category');
    var previewReadtime = document.getElementById('preview-readtime');
    var previewThumb = document.getElementById('preview-thumb');

    var wordCount = document.getElementById('word-count');

    var statusLabel = document.getElementById('status-label');
    var sidebarStatusLabel = document.getElementById('sidebar-status-label');


    /* =====================================================
       TITLE
    ====================================================== */

    function updateTitle() {

        if (!titleInput || !previewTitle) {
            return;
        }

        var value = titleInput.value.trim();

        previewTitle.textContent =
            value || 'Your article title will appear here';

    }


    /* =====================================================
       EXCERPT
    ====================================================== */

    function updateExcerpt() {

        if (!excerptInput || !previewExcerpt) {
            return;
        }

        var value = excerptInput.value.trim();

        previewExcerpt.textContent =
            value || 'Your excerpt will appear here once you add one.';

    }


    /* =====================================================
       CATEGORY
    ====================================================== */

    function updateCategory() {

        if (!categorySelect || !previewCategory) {
            return;
        }

        var label = categoryOptions[categorySelect.value];

        previewCategory.textContent =
            label || 'Category';

    }


    /* =====================================================
       READ TIME
    ====================================================== */

    function updateReadtime() {

        if (!readMinutesInput || !previewReadtime) {
            return;
        }

        var mins = parseInt(
            readMinutesInput.value,
            10
        );

        if (!mins || mins < 1) {
            mins = 5;
        }

        previewReadtime.textContent =
            mins + ' min read';

    }


    /* =====================================================
       WORD COUNT
    ====================================================== */

    function updateWordCount() {

        if (!bodyInput || !wordCount) {
            return;
        }

        var text = bodyInput.value.trim();

        var words = text.length
            ? text.split(/\s+/).length
            : 0;

        wordCount.textContent =
            words +
            ' word' +
            (words === 1 ? '' : 's');

    }


    /* =====================================================
       PUBLISH STATUS
    ====================================================== */

    function updateStatus() {

        if (!publishedCheckbox) {
            return;
        }


        if (publishedCheckbox.checked) {

            if (statusLabel) {

                statusLabel.textContent = 'Published';

                statusLabel.classList.remove('draft');
                statusLabel.classList.add('live');

            }


            if (sidebarStatusLabel) {

                sidebarStatusLabel.textContent = 'Published';

                sidebarStatusLabel.classList.remove('draft');
                sidebarStatusLabel.classList.add('live');

            }

        } else {

            if (statusLabel) {

                statusLabel.textContent = 'Draft';

                statusLabel.classList.remove('live');
                statusLabel.classList.add('draft');

            }


            if (sidebarStatusLabel) {

                sidebarStatusLabel.textContent = 'Draft';

                sidebarStatusLabel.classList.remove('live');
                sidebarStatusLabel.classList.add('draft');

            }

        }

    }


    /* =====================================================
       IMAGE PREVIEW
    ====================================================== */

    function updateThumb() {

        if (!imageInput || !previewThumb) {
            return;
        }


        if (
            imageInput.files &&
            imageInput.files.length > 0
        ) {

            var file = imageInput.files[0];

            if (!file.type.startsWith('image/')) {
                return;
            }


            var url = URL.createObjectURL(file);

            previewThumb.style.backgroundImage =
                'url("' + url + '")';

            previewThumb.innerHTML = '';

        }

    }


    /* =====================================================
       EVENT LISTENERS
    ====================================================== */

    if (titleInput) {
        titleInput.addEventListener(
            'input',
            updateTitle
        );
    }


    if (excerptInput) {
        excerptInput.addEventListener(
            'input',
            updateExcerpt
        );
    }


    if (categorySelect) {
        categorySelect.addEventListener(
            'change',
            updateCategory
        );
    }


    if (readMinutesInput) {
        readMinutesInput.addEventListener(
            'input',
            updateReadtime
        );
    }


    if (bodyInput) {
        bodyInput.addEventListener(
            'input',
            updateWordCount
        );
    }


    if (publishedCheckbox) {
        publishedCheckbox.addEventListener(
            'change',
            updateStatus
        );
    }


    if (imageInput) {
        imageInput.addEventListener(
            'change',
            updateThumb
        );
    }


    /* =====================================================
       INITIAL STATE
    ====================================================== */

    updateTitle();
    updateExcerpt();
    updateCategory();
    updateReadtime();
    updateWordCount();
    updateStatus();


})();
</script>

@endsection
