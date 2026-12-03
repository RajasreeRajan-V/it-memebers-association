@extends('layouts.app')

@section('title', 'Edit Job')

@section('content')

<div class="jobpost-page">

    <div class="container-fluid">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="jobpost-header">
            <h1>Edit Job</h1>
            <p>Update your job posting and keep the information accurate.</p>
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

                        <div class="job-progress-item active" data-step="1">
                            <div class="job-progress-circle">1</div>
                            <div class="job-progress-label">Basic Information</div>
                        </div>

                        <div class="job-progress-line"></div>

                        <div class="job-progress-item" data-step="2">
                            <div class="job-progress-circle">2</div>
                            <div class="job-progress-label">Description</div>
                        </div>

                        <div class="job-progress-line"></div>

                        <div class="job-progress-item" data-step="3">
                            <div class="job-progress-circle">3</div>
                            <div class="job-progress-label">Location</div>
                        </div>

                    </div>
                </div>


                {{-- FORM CARD --}}

                <div class="jobpost-card">

                    <form
                        action="{{ route('employer.jobs.update', $job) }}"
                        method="POST"
                        class="jobpost-form"
                    >

                        @csrf
                        @method('PUT')


                        {{-- ============ STARTUP PROFILE ============ --}}

                        <div class="job-startup-profile-card">

                            <div class="job-startup-profile-header">
                                <div class="job-startup-profile-icon">
                                    <i class="bi bi-buildings"></i>
                                </div>
                                <div>
                                    <h3>Startup Profile</h3>
                                    <p>Connect this job with one of your existing startup profiles.</p>
                                </div>
                            </div>

                            <div class="job-startup-profile-field">

                                <label for="startup_profile_id">
                                    Startup Profile
                                    <span class="optional">(Optional)</span>
                                </label>

                                <select
                                    name="startup_profile_id"
                                    id="startup_profile_id"
                                    class="form-control @error('startup_profile_id') is-invalid @enderror"
                                >
                                    <option value="">No specific startup</option>

                                    @foreach($startupProfiles as $startup)
                                        <option
                                            value="{{ $startup->id }}"
                                            {{ old('startup_profile_id', $job->startup_profile_id) == $startup->id ? 'selected' : '' }}
                                        >
                                            {{ $startup->startup_name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('startup_profile_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="form-text text-muted">
                                    If you select a startup, this job will automatically appear
                                    under that startup's public profile.
                                </small>

                            </div>

                        </div>


                        {{-- ============ FORM FIELDS ============ --}}

                        @include(
                            'employers.jobs._form',
                            ['job' => $job]
                        )


                        {{-- ============ ACTIONS ============ --}}

                        <div class="jobpost-actions">

                            <div class="jobpost-actions-left">
                                <a
                                    href="{{ route('employer.jobs.show', $job) }}"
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

                                {{-- SAVE --}}
                                <button
                                    type="submit"
                                    class="jobpost-btn jobpost-btn-success"
                                    data-publish-button
                                >
                                    <i class="bi bi-check2-circle"></i>
                                    Save Changes
                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>


            {{-- ================= SIDEBAR ================= --}}

            <aside class="jobpost-sidebar">

                {{-- EDITING TIPS --}}

                <div class="jobpost-side-card">

                    <h3>Editing Tips</h3>

                    <div class="jobpost-tips">

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-pencil"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Keep It Accurate</strong>
                                <span>Make sure the job information is up to date.</span>
                            </div>
                        </div>

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-list-check"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Update Skills</strong>
                                <span>Add or remove skills based on the current role.</span>
                            </div>
                        </div>

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-file-text"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Improve Description</strong>
                                <span>Keep responsibilities and requirements clear.</span>
                            </div>
                        </div>

                        <div class="jobpost-tip">
                            <div class="jobpost-tip-icon"><i class="bi bi-geo-alt"></i></div>
                            <div class="jobpost-tip-text">
                                <strong>Check Location</strong>
                                <span>Location requirements depend on work mode.</span>
                            </div>
                        </div>

                    </div>

                </div>


                {{-- NOTICE --}}

                <div class="jobpost-side-card">

                    <h3>Important</h3>

                    <div class="jobpost-notice">
                        <strong>Save your changes</strong>
                        <p>Review the updated information before saving the job posting.</p>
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
    margin-bottom: 20px;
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

.job-startup-profile-field {
    max-width: 650px;
}

.job-startup-profile-field label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: 600;
    color: #172033;
}

.job-startup-profile-field .optional {
    color: #8a94a6;
    font-size: 12px;
    font-weight: 500;
}

.job-startup-profile-field .form-control {
    width: 100%;
    min-height: 46px;
    padding: 10px 14px;
    border: 1px solid #dfe5ef;
    border-radius: 9px;
    background: #fff;
    color: #172033;
    font-size: 16px; /* 16px prevents iOS zoom-in on focus */
    outline: none;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.job-startup-profile-field .form-control:focus {
    border-color: #3376f2;
    box-shadow: 0 0 0 3px rgba(51, 118, 242, .10);
}

.job-startup-profile-field .form-control.is-invalid {
    border-color: #dc3545;
}

.job-startup-profile-field .form-text {
    display: block;
    margin-top: 8px;
    font-size: 12px;
    line-height: 1.5;
    color: #7b8498;
}

.job-startup-profile-field .invalid-feedback {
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

    .jobpost-page input:not([type="checkbox"]):not([type="radio"]),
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
     SCRIPTS
========================================================= --}}

@include('employers.jobs._scripts')

@endsection