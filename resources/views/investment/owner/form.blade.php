@extends('layouts.app')

@section('title', $opportunity->exists ? 'Edit Investment Project' : 'Seek Investment')

@php
    $isEdit = $opportunity->exists;

    $action = $isEdit
        ? route($role . '.investments.update', $opportunity)
        : route($role . '.investments.store');

    $ownershipText = match ($role) {
        'employee' => 'I confirm this is my own personal project, built independently, and it is not my employer\'s property or startup.',
        'employer' => 'I confirm I am authorised to seek investment on behalf of this startup.',
        'student' => 'I confirm I own this project and have the right to seek funding for it.',
        default => 'I confirm I own this product/project and have the right to seek funding for it.',
    };

    $f = fn ($k, $d = null) => old($k, $opportunity->$k ?? $d);
@endphp

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =========================================================
   INVESTMENT FORM - PROFESSIONAL DECONGESTED RESPONSIVE UI
========================================================= */

.inv-form-page {
    --if-primary: #3267dc;
    --if-primary-dark: #2453bd;
    --if-primary-light: #eef4ff;
    --if-ink: #0f172a;
    --if-muted: #64748b;
    --if-border: #e2e8f0;
    --if-bg: #f8fafc;
    --if-success: #15803d;
    --if-danger: #dc2626;

    background: var(--if-bg);
    padding: 32px 20px 48px;
    min-height: 70vh;
    font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
    color: var(--if-ink);
}

.inv-form-page *,
.inv-form-page *::before,
.inv-form-page *::after {
    box-sizing: border-box;
}

.inv-form-container {
    width: 100%;
    max-width: 960px;
    margin: 0 auto;
}

/* PAGE HEADER */

.if-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
}

.if-heading-group {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.if-heading-icon {
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 14px;
    background: #e8efff;
    color: var(--if-primary);
    font-size: 20px;
}

.if-page-title {
    margin: 0;
    color: var(--if-ink);
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -.5px;
    line-height: 1.25;
}

.if-page-subtitle {
    margin: 6px 0 0;
    color: var(--if-muted);
    font-size: 13.5px;
    line-height: 1.55;
    max-width: 640px;
}

/* BUTTONS */

.if-btn {
    min-height: 42px;
    padding: 10px 18px;
    border: 1px solid transparent;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 650;
    line-height: 1.3;
    text-decoration: none;
    cursor: pointer;
    transition: all .18s ease;
    white-space: nowrap;
}

.if-btn-primary {
    background: var(--if-primary);
    border-color: var(--if-primary);
    color: #fff;
    box-shadow: 0 4px 14px rgba(50, 103, 220, .24);
}

.if-btn-primary:hover {
    background: var(--if-primary-dark);
    border-color: var(--if-primary-dark);
    color: #fff;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(50, 103, 220, .3);
}

.if-btn-secondary {
    background: #fff;
    border-color: #cbd5e1;
    color: #334155;
}

.if-btn-secondary:hover {
    background: #f8fafc;
    border-color: #94a3b8;
    color: var(--if-ink);
    transform: translateY(-1px);
}

/* ALERTS */

.if-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 16px;
    margin-bottom: 18px;
    border: 1px solid;
    border-radius: 11px;
    font-size: 13px;
    line-height: 1.6;
}

.if-alert > i {
    margin-top: 3px;
    font-size: 15px;
}

.if-alert-success {
    color: #166534;
    background: #f0fdf4;
    border-color: #bbf7d0;
}

.if-alert-error {
    color: #991b1b;
    background: #fef2f2;
    border-color: #fecaca;
}

.if-alert-info {
    color: #1e40af;
    background: #eff6ff;
    border-color: #bfdbfe;
}

/* CHECKLIST PROGRESS */

.if-progress-card {
    padding: 16px 20px;
    margin-bottom: 22px;
    border: 1px solid var(--if-border);
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(15, 23, 42, .03);
}

.if-progress-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 12px;
}

.if-progress-title {
    margin: 0;
    font-size: 13.5px;
    font-weight: 750;
    color: var(--if-ink);
    display: flex;
    align-items: center;
    gap: 7px;
}

.if-progress-count {
    color: var(--if-primary);
    font-size: 12px;
    font-weight: 700;
}

.if-progress-track {
    width: 100%;
    height: 6px;
    overflow: hidden;
    border-radius: 20px;
    background: #e2e8f0;
}

.if-progress-fill {
    height: 100%;
    width: 0;
    border-radius: inherit;
    background: linear-gradient(90deg, #3267dc, #06b6d4);
    transition: width .25s ease;
}

.if-checklist {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px 20px;
    margin-top: 14px;
}

.if-checklist-item {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    font-size: 12px;
    font-weight: 600;
}

.if-checklist-item i {
    font-size: 13px;
    color: #cbd5e1;
}

.if-checklist-item.is-complete {
    color: #15803d;
}

.if-checklist-item.is-complete i {
    color: #16a34a;
}

/* FORM SECTIONS */

.if-section {
    margin-bottom: 22px;
    overflow: visible;
    border: 1px solid var(--if-border);
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
}

.if-section-header {
    min-height: 60px;
    padding: 14px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    border-bottom: 1px solid #f1f5f9;
}

.if-section-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.if-section-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--if-primary-light);
    color: var(--if-primary);
    font-size: 15px;
}

.if-section-title {
    margin: 0;
    font-size: 15px;
    font-weight: 750;
    color: var(--if-ink);
    line-height: 1.35;
}

.if-section-description {
    margin: 3px 0 0;
    color: var(--if-muted);
    font-size: 12px;
    line-height: 1.5;
}

.if-section-tag {
    flex-shrink: 0;
    padding: 4px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    background: #f8fafc;
    color: #64748b;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: .4px;
}

.if-section-body {
    padding: 22px;
}

/* FORM GRID */

.if-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px 22px;
}

.if-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px 22px;
}

.if-field {
    min-width: 0;
    margin: 0;
}

.if-field-full {
    grid-column: 1 / -1;
}

.if-label {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    margin: 0 0 8px;
    color: #1e293b;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1.4;
}

.if-required {
    color: #ef4444;
    font-size: 13px;
    font-weight: 800;
}

.if-optional {
    color: #64748b;
    font-size: 11.5px;
    font-weight: 500;
}

.if-input,
.if-select,
.if-textarea {
    display: block;
    width: 100%;
    min-width: 0;
    min-height: 44px;
    padding: 10px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    outline: none;
    background: #fff;
    color: #0f172a;
    font-family: inherit;
    font-size: 14px;
    font-weight: 450;
    line-height: 1.5;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .03);
    transition: border-color .18s ease, box-shadow .18s ease;
}

.if-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%2364748b' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px 16px;
    padding-right: 38px;
}

.if-input::placeholder,
.if-textarea::placeholder {
    color: #94a3b8;
    opacity: 1;
}

.if-input:hover,
.if-select:hover,
.if-textarea:hover {
    border-color: #94a3b8;
}

.if-input:focus,
.if-select:focus,
.if-textarea:focus {
    border-color: var(--if-primary);
    box-shadow: 0 0 0 3px rgba(50, 103, 220, .14);
}

.if-input.is-invalid,
.if-select.is-invalid,
.if-textarea.is-invalid {
    border-color: #ef4444;
    background-color: #fffafa;
}

.if-textarea {
    min-height: 96px;
    resize: vertical;
    line-height: 1.6;
}

.if-textarea.if-textarea-short {
    min-height: 80px;
}

.if-hint {
    display: block;
    margin-top: 6px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
}

.if-hint a {
    color: var(--if-primary);
    font-weight: 650;
    text-decoration: none;
}

.if-hint a:hover {
    text-decoration: underline;
}

.if-error {
    margin-top: 6px;
    color: #dc2626;
    font-size: 12px;
    line-height: 1.45;
    font-weight: 600;
}

/* INPUT PREFIX */

.if-input-prefix {
    display: flex;
    align-items: stretch;
    width: 100%;
    min-width: 0;
}

.if-input-prefix .if-input {
    flex: 1 1 auto;
    min-width: 0;
    padding: 10px 12px;
    border-radius: 0 9px 9px 0;
}

.if-prefix {
    min-width: 52px;
    padding: 0 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #cbd5e1;
    border-right: 0;
    border-radius: 9px 0 0 9px;
    background: #f8fafc;
    color: #334155;
    font-size: 13.5px;
    font-weight: 700;
}

.if-input-prefix .if-input {
    border-radius: 0 9px 9px 0;
}

/* FILE UPLOAD CARDS */

.if-upload-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.if-upload-card {
    min-width: 0;
    padding: 16px;
    border: 1.5px dashed #cbd5e1;
    border-radius: 12px;
    background: #fbfcff;
    transition: border-color .18s ease, background .18s ease;
}

.if-upload-card:hover,
.if-upload-card.has-file {
    border-color: #7da2f5;
    background: #f5f8ff;
}

.if-upload-top {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
}

.if-upload-icon {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #eaf0ff;
    color: var(--if-primary);
    font-size: 17px;
}

.if-upload-title {
    margin: 1px 0 4px;
    color: #1e293b;
    font-size: 14px;
    font-weight: 750;
    line-height: 1.4;
}

.if-upload-description {
    margin: 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
}

.if-file-input {
    display: block;
    width: 100%;
    min-width: 0;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    background: #fff;
    color: #334155;
    font-family: inherit;
    font-size: 12.5px;
}

.if-file-input::file-selector-button {
    margin-right: 10px;
    padding: 7px 12px;
    border: 0;
    border-radius: 6px;
    background: #eaf0ff;
    color: #2453bd;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background .18s ease;
}

.if-file-input::file-selector-button:hover {
    background: #dbe7ff;
}

.if-current-file {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 10px;
    color: #15803d;
    font-size: 12px;
    line-height: 1.5;
}

.if-current-file i {
    margin-top: 3px;
}

/* OWNERSHIP CHECKLIST */

.if-confirmation {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px 20px;
    border: 1px solid #dbe5fa;
    border-radius: 12px;
    background: #f5f8ff;
}

.if-confirmation-icon {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #e2ebff;
    color: #3267dc;
    font-size: 16px;
}

.if-confirmation-content {
    flex: 1;
    min-width: 0;
}

.if-confirmation-title {
    margin: 0 0 6px;
    color: #1e293b;
    font-size: 14px;
    font-weight: 750;
}

.if-checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    color: #334155;
    font-size: 13px;
    font-weight: 500;
    line-height: 1.6;
    cursor: pointer;
}

.if-checkbox {
    width: 18px !important;
    height: 18px !important;
    min-width: 18px;
    margin: 2px 0 0;
    accent-color: var(--if-primary);
    cursor: pointer;
}

.if-checkbox:focus-visible {
    outline: 3px solid rgba(50, 103, 220, .2);
    outline-offset: 2px;
}

/* FORM FOOTER */

.if-form-footer {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-top: 24px;
    padding: 14px 20px;
    border: 1px solid var(--if-border);
    border-radius: 13px;
    background: #ffffff;
    box-shadow: 0 2px 10px rgba(15, 23, 42, .04);
}

.if-footer-note {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.5;
}

.if-footer-note i {
    color: #16a34a;
    font-size: 14px;
}

.if-footer-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 10px;
}

.if-submit-btn {
    min-height: 44px;
    padding: 11px 20px;
    font-size: 13.5px;
    font-weight: 700;
}

.if-draft-btn {
    min-height: 44px;
    padding: 11px 16px;
    font-size: 13.5px;
    font-weight: 650;
}

/* RESPONSIVE (DECONGESTED MOBILE EXPERIENCE) */

@media (max-width: 768px) {
    .inv-form-page {
        padding: 20px 14px 36px;
    }

    .if-page-header {
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
    }

    .if-heading-group {
        gap: 12px;
    }

    .if-heading-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        border-radius: 12px;
        font-size: 17px;
    }

    .if-page-title {
        font-size: 20px;
    }

    .if-page-subtitle {
        font-size: 12px;
        margin-top: 4px;
    }

    .if-page-header > .if-btn {
        flex-shrink: 0;
        min-height: 38px;
        padding: 8px 12px;
        font-size: 12.5px;
    }

    .if-section {
        margin-bottom: 18px;
        border-radius: 13px;
    }

    .if-section-header {
        min-height: 54px;
        padding: 12px 16px;
    }

    .if-section-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 14px;
    }

    .if-section-title {
        font-size: 14px;
    }

    .if-section-description {
        font-size: 11.5px;
    }

    .if-section-body {
        padding: 18px 16px;
    }

    /* Generous vertical breathing room between fields */
    .if-grid,
    .if-grid-3,
    .if-upload-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 18px;
    }

    .if-field-full {
        grid-column: auto;
    }

    .if-label {
        font-size: 13px;
        margin-bottom: 7px;
    }

    .if-input,
    .if-select,
    .if-textarea {
        min-height: 44px;
        padding: 10px 13px;
        font-size: 14px;
    }

    .if-textarea {
        min-height: 90px;
    }

    .if-textarea.if-textarea-short {
        min-height: 74px;
    }

    .if-progress-card {
        padding: 14px 16px;
        margin-bottom: 18px;
    }

    .if-checklist {
        gap: 9px 16px;
    }

    .if-checklist-item {
        font-size: 11.5px;
    }

    .if-form-footer {
        position: static;
        align-items: stretch;
        flex-direction: column;
        padding: 14px 16px;
        gap: 12px;
        margin-top: 18px;
    }

    .if-footer-actions {
        width: 100%;
        gap: 10px;
    }

    .if-footer-actions .if-btn {
        flex: 1;
        min-height: 44px;
    }
}

@media (max-width: 480px) {
    .inv-form-page {
        padding: 16px 12px 32px;
    }

    .if-page-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    .if-page-header > .if-btn {
        align-self: flex-start;
    }

    .if-page-title {
        font-size: 19px;
    }

    .if-section-body {
        padding: 16px 14px;
    }

    .if-grid,
    .if-grid-3,
    .if-upload-grid {
        gap: 18px;
    }

    .if-section-tag {
        display: none;
    }

    .if-footer-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .if-footer-actions .if-btn {
        width: 100%;
        min-height: 44px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .inv-form-page *,
    .inv-form-page *::before,
    .inv-form-page *::after {
        transition: none !important;
        animation: none !important;
    }
}
</style>
@endpush

@section('content')

<div class="inv-form-page">
<div class="inv-form-container">

    {{-- ALERTS --}}

    @if(session('success'))
        <div class="if-alert if-alert-success" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="if-alert if-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="if-alert if-alert-error" role="alert">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <div>
                <strong>Please check your form.</strong>
                <div>Correct the highlighted fields below and try again.</div>
            </div>
        </div>
    @endif

    {{-- PAGE HEADER --}}

    <div class="if-page-header">
        <div class="if-heading-group">
            <div class="if-heading-icon">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>

            <div>
                <h1 class="if-page-title">
                    {{ $isEdit ? 'Edit Investment Project' : 'Seek Investment' }}
                </h1>

                <p class="if-page-subtitle">
                    Share your project details and funding needs with potential investors.
                    Only projects submitted here are considered for investment.
                </p>
            </div>
        </div>

        <a class="if-btn if-btn-secondary"
           href="{{ route($role . '.investments.index') }}">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>
    </div>

    @if($isEdit && in_array($opportunity->status, ['pending', 'approved']))
        <div class="if-alert if-alert-info">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                Saving changes will send this project back for review and hide it
                from investors until it is approved again.
            </div>
        </div>
    @endif

    {{-- COMPLETION CHECKLIST --}}

    <div class="if-progress-card">
        <div class="if-progress-top">
            <h2 class="if-progress-title">
                <i class="fa-solid fa-list-check" style="color:#3267dc;margin-right:6px"></i>
                Application checklist
            </h2>

            <span class="if-progress-count" id="ifProgressCount">
                0 of 4 sections
            </span>
        </div>

        <div class="if-progress-track"
             role="progressbar"
             aria-label="Form completion"
             aria-valuemin="0"
             aria-valuemax="4"
             aria-valuenow="0"
             id="ifProgressBar">
            <div class="if-progress-fill" id="ifProgressFill"></div>
        </div>

        <div class="if-checklist">

            <span class="if-checklist-item" data-check-section="project">
                <i class="fa-regular fa-circle"></i>
                Project details
            </span>

            <span class="if-checklist-item" data-check-section="funding">
                <i class="fa-regular fa-circle"></i>
                Funding
            </span>

            <span class="if-checklist-item" data-check-section="documents">
                <i class="fa-regular fa-circle"></i>
                Documents
            </span>

            <span class="if-checklist-item" data-check-section="ownership">
                <i class="fa-regular fa-circle"></i>
                Confirmation
            </span>

        </div>
    </div>

    {{-- MAIN FORM --}}

    <form method="POST"
          action="{{ $action }}"
          enctype="multipart/form-data"
          id="investmentOpportunityForm">

        @csrf

        @if($isEdit)
            @method('PUT')
        @endif

        {{-- ==========================================
             SECTION 1: PROJECT DETAILS
        ========================================== --}}

        <section class="if-section" data-form-section="project">

            <div class="if-section-header">
                <div class="if-section-heading">
                    <div class="if-section-icon">
                        <i class="fa-solid fa-lightbulb"></i>
                    </div>

                    <div>
                        <h2 class="if-section-title">Project Details</h2>
                        <p class="if-section-description">
                            Tell investors about your idea and its potential.
                        </p>
                    </div>
                </div>

                <span class="if-section-tag">SECTION 01</span>
            </div>

            <div class="if-section-body">

                @if($role === 'employer')
                    <div class="if-field" style="margin-bottom:13px">
                        <label for="startup_profile_id" class="if-label">
                            Startup Profile <span class="if-required">*</span>
                        </label>

                        <select name="startup_profile_id"
                                id="startup_profile_id"
                                class="if-select @error('startup_profile_id') is-invalid @enderror"
                                required>
                            <option value="">Select your approved startup</option>

                            @foreach($startups as $s)
                                <option value="{{ $s->id }}"
                                    @selected((string) $f('startup_profile_id') === (string) $s->id)>
                                    {{ $s->startup_name }}
                                </option>
                            @endforeach
                        </select>

                        @if($startups->isEmpty())
                            <span class="if-hint">
                                You need an approved startup profile first.
                                <a href="{{ route('employer.startup-profile.index') }}">
                                    Manage startup profiles
                                </a>
                            </span>
                        @endif

                        @error('startup_profile_id')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <div class="if-grid">

                    {{-- PROJECT NAME --}}

                    <div class="if-field if-field-full">
                        <label for="title" class="if-label">
                            Project / Product Name
                            <span class="if-required">*</span>
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               class="if-input @error('title') is-invalid @enderror"
                               value="{{ $f('title') }}"
                               maxlength="150"
                               placeholder="e.g. DesignFlow SaaS"
                               required>

                        @error('title')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- INDUSTRY --}}

                    <div class="if-field">
                        <label for="industry" class="if-label">
                            Industry <span class="if-required">*</span>
                        </label>

                        <select name="industry"
                                id="industry"
                                class="if-select @error('industry') is-invalid @enderror"
                                required>
                            <option value="">Select industry</option>

                            @foreach(config('investment.industries') as $i)
                                <option value="{{ $i }}"
                                    @selected($f('industry') === $i)>
                                    {{ $i }}
                                </option>
                            @endforeach
                        </select>

                        @error('industry')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- STAGE --}}

                    <div class="if-field">
                        <label for="stage" class="if-label">
                            Current Stage <span class="if-required">*</span>
                        </label>

                        <select name="stage"
                                id="stage"
                                class="if-select @error('stage') is-invalid @enderror"
                                required>
                            <option value="">Select project stage</option>

                            @foreach(\App\Models\InvestmentOpportunity::STAGES as $k => $label)
                                <option value="{{ $k }}"
                                    @selected($f('stage') === $k)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                        @error('stage')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SUMMARY --}}

                    <div class="if-field if-field-full">
                        <label for="summary" class="if-label">
                            Short Summary <span class="if-required">*</span>
                            <span class="if-optional">What does your project do?</span>
                        </label>

                        <textarea id="summary"
                                  name="summary"
                                  class="if-textarea @error('summary') is-invalid @enderror"
                                  maxlength="1000"
                                  placeholder="Describe your product, its main features and value..."
                                  required>{{ $f('summary') }}</textarea>

                        @error('summary')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PROBLEM --}}

                    <div class="if-field if-field-full">
                        <label for="problem" class="if-label">
                            Problem It Solves
                            <span class="if-optional">Optional</span>
                        </label>

                        <textarea id="problem"
                                  name="problem"
                                  class="if-textarea if-textarea-short @error('problem') is-invalid @enderror"
                                  maxlength="3000"
                                  placeholder="What problem are you solving, and why does it matter?">{{ $f('problem') }}</textarea>

                        @error('problem')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BUSINESS MODEL --}}

                    <div class="if-field">
                        <label for="business_model" class="if-label">
                            Business / Revenue Model
                            <span class="if-optional">Optional</span>
                        </label>

                        <input list="models"
                               type="text"
                               id="business_model"
                               name="business_model"
                               class="if-input @error('business_model') is-invalid @enderror"
                               value="{{ $f('business_model') }}"
                               maxlength="255"
                               placeholder="e.g. Subscription">

                        <datalist id="models">
                            @foreach(config('investment.business_models') as $m)
                                <option value="{{ $m }}"></option>
                            @endforeach
                        </datalist>

                        @error('business_model')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- WEBSITE --}}

                    <div class="if-field">
                        <label for="website" class="if-label">
                            Website / Demo Link
                            <span class="if-optional">Optional</span>
                        </label>

                        <input type="url"
                               id="website"
                               name="website"
                               class="if-input @error('website') is-invalid @enderror"
                               value="{{ $f('website') }}"
                               placeholder="https://example.com">

                        @error('website')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TARGET CUSTOMERS --}}

                    <div class="if-field if-field-full">
                        <label for="target_customers" class="if-label">
                            Target Customers
                            <span class="if-optional">Optional</span>
                        </label>

                        <textarea id="target_customers"
                                  name="target_customers"
                                  class="if-textarea if-textarea-short @error('target_customers') is-invalid @enderror"
                                  maxlength="1000"
                                  placeholder="Who will use or pay for your product?">{{ $f('target_customers') }}</textarea>

                        @error('target_customers')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </section>

        {{-- ==========================================
             SECTION 2: FUNDING
        ========================================== --}}

        <section class="if-section" data-form-section="funding">

            <div class="if-section-header">
                <div class="if-section-heading">
                    <div class="if-section-icon">
                        <i class="fa-solid fa-coins"></i>
                    </div>

                    <div>
                        <h2 class="if-section-title">Funding Requirements</h2>
                        <p class="if-section-description">
                            Explain the amount you need and how you will use it.
                        </p>
                    </div>
                </div>

                <span class="if-section-tag">SECTION 02</span>
            </div>

            <div class="if-section-body">

                <div class="if-grid">

                    {{-- FUNDING AMOUNT --}}

                    <div class="if-field if-field-full">
                        <label for="funding_amount" class="if-label">
                            Funding Required
                            <span class="if-required">*</span>
                        </label>

                        <div class="if-input-prefix">
                            <span class="if-prefix">₹ INR</span>

                            <input type="number"
                                   id="funding_amount"
                                   name="funding_amount"
                                   class="if-input @error('funding_amount') is-invalid @enderror"
                                   min="1000"
                                   step="1"
                                   value="{{ $f('funding_amount') ? (int) $f('funding_amount') : '' }}"
                                   placeholder="50000"
                                   required>
                        </div>

                        <span class="if-hint">
                            Enter the total investment amount you are seeking in Indian rupees.
                        </span>

                        @error('funding_amount')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PURPOSE --}}

                    <div class="if-field if-field-full">
                        <label for="funds_purpose" class="if-label">
                            How Will You Use the Funds?
                            <span class="if-required">*</span>
                        </label>

                        <textarea id="funds_purpose"
                                  name="funds_purpose"
                                  class="if-textarea @error('funds_purpose') is-invalid @enderror"
                                  maxlength="3000"
                                  placeholder="e.g. Product development, hiring, marketing, infrastructure..."
                                  required>{{ $f('funds_purpose') }}</textarea>

                        @error('funds_purpose')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TRACTION --}}

                    <div class="if-field if-field-full">
                        <label for="traction" class="if-label">
                            Progress &amp; Traction
                            <span class="if-optional">Optional</span>
                        </label>

                        <textarea id="traction"
                                  name="traction"
                                  class="if-textarea @error('traction') is-invalid @enderror"
                                  maxlength="3000"
                                  placeholder="Prototype, active users, customers, revenue, partnerships or achievements...">{{ $f('traction') }}</textarea>

                        @error('traction')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </section>

        {{-- ==========================================
             SECTION 3: SUPPORTING DOCUMENTS
        ========================================== --}}

        <section class="if-section" data-form-section="documents">

            <div class="if-section-header">
                <div class="if-section-heading">
                    <div class="if-section-icon">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>

                    <div>
                        <h2 class="if-section-title">Supporting Documents</h2>
                        <p class="if-section-description">
                            Add documents that help investors evaluate your project.
                        </p>
                    </div>
                </div>

                <span class="if-section-tag">SECTION 03</span>
            </div>

            <div class="if-section-body">

                <div class="if-alert if-alert-info">
                    <i class="fa-solid fa-lock"></i>
                    <div>
                        <strong>Confidential files</strong>
                        <div>
                            Your uploaded documents are intended to remain private.
                            Investors can download them only after you approve their request.
                        </div>
                    </div>
                </div>

                <div class="if-upload-grid">

                    {{-- PITCH DECK --}}

                    <div class="if-upload-card" id="ifPitchCard">

                        <div class="if-upload-top">
                            <div class="if-upload-icon">
                                <i class="fa-solid fa-file-powerpoint"></i>
                            </div>

                            <div>
                                <h3 class="if-upload-title">Pitch Deck</h3>
                                <p class="if-upload-description">
                                    PDF or PowerPoint presentation, up to 10 MB.
                                </p>
                            </div>
                        </div>

                        <label for="pitch_deck" class="if-label">
                            Upload pitch deck
                            <span class="if-optional">Optional</span>
                        </label>

                        <input type="file"
                               id="pitch_deck"
                               name="pitch_deck"
                               class="if-file-input @error('pitch_deck') is-invalid @enderror"
                               accept=".pdf,.ppt,.pptx">

                        <span class="if-hint" id="ifPitchName">
                            Accepted: PDF, PPT, PPTX
                        </span>

                        @if($isEdit && $opportunity->pitch_deck_path)
                            <div class="if-current-file">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>
                                    An existing pitch deck is uploaded.
                                    Select another file only if you want to replace it.
                                </span>
                            </div>
                        @endif

                        @error('pitch_deck')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- CONFIDENTIAL DOCUMENTS --}}

                    <div class="if-upload-card" id="ifDocumentCard">

                        <div class="if-upload-top">
                            <div class="if-upload-icon">
                                <i class="fa-solid fa-file-shield"></i>
                            </div>

                            <div>
                                <h3 class="if-upload-title">Confidential Documents</h3>
                                <p class="if-upload-description">
                                    Business plan, financial projections or supporting files.
                                </p>
                            </div>
                        </div>

                        <label for="confidential_document" class="if-label">
                            Upload documents
                            <span class="if-optional">Optional</span>
                        </label>

                        <input type="file"
                               id="confidential_document"
                               name="confidential_document"
                               class="if-file-input @error('confidential_document') is-invalid @enderror"
                               accept=".pdf,.doc,.docx,.xls,.xlsx">

                        <span class="if-hint" id="ifDocumentName">
                            Accepted: PDF, DOC, DOCX, XLS, XLSX
                        </span>

                        @if($isEdit && $opportunity->confidential_document_path)
                            <div class="if-current-file">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>
                                    An existing document is uploaded.
                                    Select another file only if you want to replace it.
                                </span>
                            </div>
                        @endif

                        @error('confidential_document')
                            <div class="if-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </section>

        {{-- ==========================================
             SECTION 4: OWNERSHIP CONFIRMATION
        ========================================== --}}

        <section class="if-section" data-form-section="ownership">

            <div class="if-section-header">
                <div class="if-section-heading">
                    <div class="if-section-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <h2 class="if-section-title">Ownership Confirmation</h2>
                        <p class="if-section-description">
                            Confirm that you have the right to seek investment.
                        </p>
                    </div>
                </div>

                <span class="if-section-tag">SECTION 04</span>
            </div>

            <div class="if-section-body">

                <div class="if-confirmation">

                    <div class="if-confirmation-icon">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>

                    <div class="if-confirmation-content">

                        <h3 class="if-confirmation-title">
                            Declaration checklist
                        </h3>

                        <label for="ownership_confirmed" class="if-checkbox-label">

                            <input type="checkbox"
                                   id="ownership_confirmed"
                                   name="ownership_confirmed"
                                   value="1"
                                   class="if-checkbox @error('ownership_confirmed') is-invalid @enderror"
                                   required
                                   @checked(old('ownership_confirmed', $opportunity->ownership_confirmed))>

                            <span>{{ $ownershipText }}</span>

                        </label>

                        @error('ownership_confirmed')
                            <div class="if-error">
                                You must confirm ownership to continue.
                            </div>
                        @enderror

                    </div>
                </div>

            </div>
        </section>

        {{-- ==========================================
             SUBMIT / SAVE DRAFT
        ========================================== --}}

        <div class="if-form-footer">

            <div class="if-footer-note">
                <i class="fa-solid fa-lock"></i>
                <span>
                    Your information is submitted through Tech Leaders Network.
                    Review the details before submitting.
                </span>
            </div>

            <div class="if-footer-actions">

                <button type="submit"
                        name="action"
                        value="draft"
                        class="if-btn if-btn-secondary if-draft-btn">
                    <i class="fa-regular fa-floppy-disk"></i>
                    Save as Draft
                </button>

                <button type="submit"
                        name="action"
                        value="submit"
                        class="if-btn if-btn-primary if-submit-btn">
                    <i class="fa-solid fa-paper-plane"></i>
                    {{ $isEdit ? 'Update & Submit' : 'Submit for Review' }}
                </button>

            </div>
        </div>

    </form>

</div>
</div>

<script>
(function () {
    'use strict';

    const form = document.getElementById('investmentOpportunityForm');

    if (!form) return;

    /* ==========================================
       CHECKLIST COMPLETION
    ========================================== */

    const sections = ['project', 'funding', 'documents', 'ownership'];

    function sectionIsComplete(sectionName) {
        const section = form.querySelector(
            '[data-form-section="' + sectionName + '"]'
        );

        if (!section) return false;

        if (sectionName === 'ownership') {
            const checkbox = section.querySelector(
                '[name="ownership_confirmed"]'
            );

            return !!(checkbox && checkbox.checked);
        }

        if (sectionName === 'documents') {
            const fileInputs = section.querySelectorAll('input[type="file"]');
            const hasNewFile = Array.from(fileInputs).some(function (input) {
                return input.files && input.files.length > 0;
            });
            const hasExistingDoc = !!section.querySelector('.if-file-current, a[href*="/documents/"]');
            return hasNewFile || hasExistingDoc;
        }

        const requiredFields = section.querySelectorAll(
            'input[required], select[required], textarea[required]'
        );

        if (!requiredFields.length) return true;

        return Array.from(requiredFields).every(function (field) {
            return String(field.value || '').trim() !== '';
        });
    }

    function updateChecklist() {
        let completed = 0;

        sections.forEach(function (sectionName) {
            const item = document.querySelector(
                '[data-check-section="' + sectionName + '"]'
            );

            if (!item) return;

            const icon = item.querySelector('i');
            const isComplete = sectionIsComplete(sectionName);

            item.classList.toggle('is-complete', isComplete);

            if (icon) {
                icon.className = isComplete
                    ? 'fa-solid fa-circle-check'
                    : 'fa-regular fa-circle';
            }

            if (isComplete) completed++;
        });

        const count = document.getElementById('ifProgressCount');
        const fill = document.getElementById('ifProgressFill');
        const bar = document.getElementById('ifProgressBar');

        if (count) {
            count.textContent = completed + ' of ' + sections.length + ' sections';
        }

        if (fill) {
            fill.style.width = ((completed / sections.length) * 100) + '%';
        }

        if (bar) {
            bar.setAttribute('aria-valuenow', completed);
        }
    }

    form.addEventListener('input', updateChecklist);
    form.addEventListener('change', updateChecklist);

    /* ==========================================
       FILE NAME DISPLAY
    ========================================== */

    function setupFileInput(inputId, labelId, cardId, defaultText) {
        const input = document.getElementById(inputId);
        const label = document.getElementById(labelId);
        const card = document.getElementById(cardId);

        if (!input || !label) return;

        input.addEventListener('change', function () {
            const file = input.files && input.files.length
                ? input.files[0]
                : null;

            if (file) {
                label.textContent = file.name;
                if (card) card.classList.add('has-file');
            } else {
                label.textContent = defaultText;
                if (card) card.classList.remove('has-file');
            }
        });
    }

    setupFileInput(
        'pitch_deck',
        'ifPitchName',
        'ifPitchCard',
        'Accepted: PDF, PPT, PPTX'
    );

    setupFileInput(
        'confidential_document',
        'ifDocumentName',
        'ifDocumentCard',
        'Accepted: PDF, DOC, DOCX, XLS, XLSX'
    );

    /* ==========================================
       INITIALIZE
    ========================================== */

    updateChecklist();

})();
</script>

@endsection
