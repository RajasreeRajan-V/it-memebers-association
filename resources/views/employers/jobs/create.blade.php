@extends('layouts.app')

@section('title', 'Post a New Job')

@section('content')

<div class="jobpost-page">

    <div class="container-fluid">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="jobpost-header">
            <h1>Post a New Job</h1>
            <p>Create a job posting and connect with qualified candidates.</p>
        </div>


        {{-- =====================================================
             ALERTS
        ====================================================== --}}

        @if ($errors->any())
            <div class="jobpost-alert jobpost-alert-danger">
                <i class="bi bi-exclamation-circle"></i>
                <div>
                    <strong>Please check the form.</strong>
                    <div>{{ $errors->first() }}</div>
                </div>
            </div>
        @endif

        @if (session('success'))
            <div class="jobpost-alert jobpost-alert-success">
                <i class="bi bi-check-circle"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif


        {{-- =====================================================
             MAIN LAYOUT
        ====================================================== --}}

        <div class="jobpost-layout">

            {{-- ================= MAIN ================= --}}

            <div class="jobpost-main">

                {{-- PROGRESS --}}

                <div class="job-progress">
                    <div class="job-progress-track">

                        {{-- STEP 1 --}}
                        <div class="job-progress-item active" data-step="1">
                            <div class="job-progress-circle">1</div>
                            <div class="job-progress-label">Basic Information</div>
                        </div>

                        <div class="job-progress-line"></div>

                        {{-- STEP 2 --}}
                        <div class="job-progress-item" data-step="2">
                            <div class="job-progress-circle">2</div>
                            <div class="job-progress-label">Description</div>
                        </div>

                        <div class="job-progress-line"></div>

                        {{-- STEP 3 --}}
                        <div class="job-progress-item" data-step="3">
                            <div class="job-progress-circle">3</div>
                            <div class="job-progress-label">Location</div>
                        </div>

                    </div>
                </div>


                {{-- FORM CARD --}}

                <div class="jobpost-card">

                    <form
                        action="{{ route('employer.jobs.store') }}"
                        method="POST"
                        class="jobpost-form"
                    >

                        @csrf


                        {{-- ============ STARTUP PROFILE ============
                             Shown ONLY when the job is being posted for a
                             specific startup (create?startup=ID).
                             The startup is pre-selected and locked, so the
                             employer does not have to choose it again.
                             For a normal job post nothing is shown here.
                        --}}

                        @if (!empty($selectedStartup))

                            <div class="job-startup-profile-card">

                                <div class="job-startup-profile-header">
                                    <div class="job-startup-profile-icon">
                                        <i class="bi bi-buildings"></i>
                                    </div>
                                    <div>
                                        <h3>Posting for Startup</h3>
                                        <p>This job will appear on this startup's public profile.</p>
                                    </div>
                                </div>

                                <div class="job-startup-selected">
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>{{ $selectedStartup->startup_name }}</span>
                                </div>

                                <input
                                    type="hidden"
                                    name="startup_profile_id"
                                    value="{{ $selectedStartup->id }}"
                                >

                                @error('startup_profile_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>

                        @endif


                        {{-- ============ EXISTING JOB FORM ============ --}}

                        @include('employers.jobs._form')


                        {{-- ============ ACTIONS ============ --}}

                        <div class="jobpost-actions">

                            <div class="jobpost-actions-left">
                                <a
                                    href="{{ route('employer.jobs.index') }}"
                                    class="jobpost-btn jobpost-btn-secondary"
                                >
                                    <i class="bi bi-x-lg"></i>
                                    Cancel
                                </a>
                            </div>

                            <div class="jobpost-actions-right">

                                {{-- STEP 2 BACK --}}
                                <button
                                    type="button"
                                    class="jobpost-btn jobpost-btn-secondary"
                                    data-prev-step="1"
                                >
                                    <i class="bi bi-arrow-left"></i>
                                    Back
                                </button>

                                {{-- STEP 1 NEXT --}}
                                <button
                                    type="button"
                                    class="jobpost-btn jobpost-btn-primary"
                                    data-next-step="2"
                                >
                                    Next
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                {{-- STEP 3 BACK --}}
                                <button
                                    type="button"
                                    class="jobpost-btn jobpost-btn-secondary"
                                    data-prev-step="2"
                                >
                                    <i class="bi bi-arrow-left"></i>
                                    Back
                                </button>

                                {{-- STEP 2 NEXT --}}
                                <button
                                    type="button"
                                    class="jobpost-btn jobpost-btn-primary"
                                    data-next-step="3"
                                >
                                    Next
                                    <i class="bi bi-arrow-right"></i>
                                </button>

                                {{-- PUBLISH --}}
                                <button
                                    type="submit"
                                    class="jobpost-btn jobpost-btn-success"
                                    data-publish-button
                                >
                                    <i class="bi bi-check2-circle"></i>
                                    Publish Job
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>


            {{-- ================= SIDEBAR ================= --}}

            <aside class="jobpost-sidebar">

                {{-- POSTING TIPS --}}

                <div class="jobpost-side-card">

                    <h3>Posting Tips</h3>

                    <div class="jobpost-tips">

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-type"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Clear Job Title</strong>
                                <span>Use a simple and specific title.</span>
                            </div>
                        </div>

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-list-check"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Relevant Skills</strong>
                                <span>Add the technical skills candidates need.</span>
                            </div>
                        </div>

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-file-text"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Detailed Description</strong>
                                <span>Explain responsibilities and requirements.</span>
                            </div>
                        </div>

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-geo-alt"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Location</strong>
                                <span>Location requirements depend on work mode.</span>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- NOTICE --}}

                <div class="jobpost-side-card">

                    <h3>Important</h3>

                    <div class="jobpost-notice">
                        <strong>Review before publishing</strong>
                        <p>Make sure your job details are accurate before publishing the job.</p>
                    </div>

                </div>


                {{-- CHECKLIST --}}

                <div class="jobpost-side-card">

                    <h3>Job Checklist</h3>

                    <div class="jobpost-checklist">

                        <div class="jobpost-check-item" data-check="title">
                            <i class="bi bi-circle"></i>
                            Job title added
                        </div>

                        <div class="jobpost-check-item" data-check="employment">
                            <i class="bi bi-circle"></i>
                            Employment type selected
                        </div>

                        <div class="jobpost-check-item" data-check="description">
                            <i class="bi bi-circle"></i>
                            Description added
                        </div>

                        <div class="jobpost-check-item" data-check="location">
                            <i class="bi bi-circle"></i>
                            Location completed
                        </div>

                    </div>

                </div>

            </aside>

        </div>

    </div>

</div>


{{-- =========================================================
     STARTUP PROFILE STYLES
========================================================= --}}

<style>

.job-startup-profile-card {
    margin-bottom: 28px;
    padding: 22px 24px;
    background: #f8faff;
    border: 1px solid #e5eaf3;
    border-radius: 14px;
}

.job-startup-profile-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
}

.job-startup-profile-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eef4ff;
    color: #3376f2;
    font-size: 20px;
    flex-shrink: 0;
}

.job-startup-profile-header h3 {
    margin: 0 0 4px;
    font-size: 17px;
    font-weight: 700;
    color: #172033;
}

.job-startup-profile-header p {
    margin: 0;
    font-size: 13px;
    color: #7b8498;
}

/* Locked / pre-selected startup name */
.job-startup-selected {
    display: flex;
    align-items: center;
    gap: 10px;
    max-width: 650px;
    min-height: 46px;
    padding: 10px 14px;
    border: 1px solid #cfe0ff;
    border-radius: 9px;
    background: #ffffff;
    color: #172033;
    font-size: 15px;
    font-weight: 600;
}

.job-startup-selected i {
    color: #22a06b;
    font-size: 17px;
    flex-shrink: 0;
}

.job-startup-selected span {
    overflow-wrap: anywhere;
}

.job-startup-profile-card .invalid-feedback {
    display: block;
    margin-top: 6px;
    font-size: 12px;
    color: #dc3545;
}

@media (max-width: 575px) {
    .job-startup-profile-card { padding: 18px; }
    .job-startup-profile-header { align-items: flex-start; }
}

</style>


{{-- =========================================================
     EXISTING STYLES
========================================================= --}}

@include('employers.jobs._styles')


{{-- =========================================================
     MOBILE RESPONSIVE + iOS ZOOM FIX
     (placed AFTER the includes so these rules override them)
========================================================= --}}

<style>

*, *::before, *::after { box-sizing: border-box; }

html {
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

.jobpost-page {
    width: 100%;
    overflow-x: hidden;
}

.jobpost-page img,
.jobpost-page svg,
.jobpost-page video { max-width: 100%; }

.jobpost-layout > *,
.jobpost-main,
.jobpost-card,
.jobpost-form { min-width: 0; }

.jobpost-page h1,
.jobpost-page h3,
.jobpost-page p,
.jobpost-alert,
.jobpost-tip-text {
    overflow-wrap: anywhere;
    word-break: break-word;
}


/* ---------- iOS: stop zoom-in on focus (inputs must be >= 16px) ---------- */

@media (max-width: 991px) {

    .jobpost-page input,
    .jobpost-page select,
    .jobpost-page textarea,
    .jobpost-page input[type="text"],
    .jobpost-page input[type="search"],
    .jobpost-page input[type="email"],
    .jobpost-page input[type="tel"],
    .jobpost-page input[type="url"],
    .jobpost-page input[type="number"],
    .jobpost-page input[type="password"],
    .jobpost-page .form-control,
    .jobpost-page .form-select {
        font-size: 16px !important;
        max-width: 100%;
    }

    .jobpost-page input[type="search"] {
        -webkit-appearance: none;
        appearance: none;
    }

    .jobpost-page input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
    .jobpost-page select,
    .jobpost-page .form-control {
        min-height: 46px;
    }

    .jobpost-page select {
        -webkit-appearance: none;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%237b8498' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 36px;
    }

    .jobpost-page textarea {
        min-height: 120px;
        line-height: 1.6;
    }
}


/* ---------- Tablet and below: single-column layout ---------- */

@media (max-width: 991px) {

    .jobpost-layout {
        display: flex !important;
        flex-direction: column;
        gap: 20px;
    }

    .jobpost-main,
    .jobpost-sidebar {
        width: 100% !important;
        max-width: 100% !important;
        flex: none !important;
    }

    .jobpost-sidebar {
        position: static !important;
    }

    .jobpost-header h1 { font-size: 1.5rem; }
}


/* ---------- Phones ---------- */

@media (max-width: 640px) {

    .jobpost-page .container-fluid {
        padding-left: max(14px, env(safe-area-inset-left));
        padding-right: max(14px, env(safe-area-inset-right));
        padding-bottom: calc(24px + env(safe-area-inset-bottom));
    }

    .jobpost-header { margin-bottom: 18px; }
    .jobpost-header h1 { font-size: 1.35rem; line-height: 1.25; }
    .jobpost-header p { font-size: 0.88rem; }

    .jobpost-alert {
        padding: 12px 14px;
        font-size: 0.88rem;
    }

    .jobpost-card {
        padding: 18px 16px !important;
        border-radius: 14px;
    }

    /* Progress steps: compact so all 3 fit on one row */
    .job-progress { padding: 14px 10px !important; }

    .job-progress-track {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 4px;
    }

    .job-progress-item {
        flex: 0 1 auto;
        min-width: 0;
        text-align: center;
    }

    .job-progress-circle {
        width: 30px !important;
        height: 30px !important;
        font-size: 0.8rem !important;
        margin-left: auto;
        margin-right: auto;
    }

    .job-progress-label {
        font-size: 0.68rem !important;
        line-height: 1.25;
        max-width: 74px;
        margin: 6px auto 0;
    }

    .job-progress-line {
        flex: 1 1 14px;
        min-width: 10px;
        margin-top: 15px;
    }

    /* Any 2/3/4-column grid rows inside the form (from _form) stack up */
    .jobpost-form .row > [class*="col-"],
    .jobpost-form .form-row > [class*="col-"] {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .jobpost-form [class*="grid"],
    .jobpost-form .jobpost-grid,
    .jobpost-form .jobpost-row {
        grid-template-columns: 1fr !important;
    }

    .jobpost-form label { font-size: 0.88rem; }

    /* Action buttons: stacked, full width, big tap targets */
    .jobpost-actions {
        display: flex !important;
        flex-direction: column-reverse;
        align-items: stretch !important;
        gap: 10px;
    }

    .jobpost-actions-left,
    .jobpost-actions-right {
        display: flex;
        flex-direction: column;
        gap: 10px;
        width: 100%;
    }

    .jobpost-actions-right { flex-direction: column-reverse; }

    .jobpost-btn {
        width: 100%;
        min-height: 46px;
        justify-content: center;
        font-size: 0.92rem;
        -webkit-tap-highlight-color: transparent;
    }

    /* Sidebar cards */
    .jobpost-side-card { padding: 16px !important; }

    .jobpost-tip { gap: 10px; }
}


/* ---------- Small phones ---------- */

@media (max-width: 380px) {

    .job-progress-label { font-size: 0.62rem !important; max-width: 62px; }
    .jobpost-card { padding: 16px 12px !important; }
}

</style>


{{-- =========================================================
     EXISTING SCRIPTS
========================================================= --}}

@include('employers.jobs._scripts')

@endsection