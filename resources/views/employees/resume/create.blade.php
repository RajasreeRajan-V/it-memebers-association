{{-- resources/views/employees/resume/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Get Expert Feedback')

@section('content')

<style>
    /* =========================================================
       RESUME REVIEW PAGE
       ========================================================= */

    .resume-review-page {
        background: #f7f9fd;
        min-height: 100vh;
        padding: 18px 0 40px;
    }

    .resume-review-container {
        max-width: 1380px;
    }

    /* Header */
    .review-header {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 28px;
    }

    .review-header-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(51, 118, 242, 0.10);
        color: #3376f2;
    }

    .review-eyebrow {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .08em;
        color: #3376f2;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .review-title {
        font-size: 28px;
        line-height: 1.25;
        font-weight: 700;
        color: #172033;
        margin: 0 0 6px;
    }

    .review-subtitle {
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
        max-width: 760px;
    }

    /* Cards */
    .review-card {
        background: #fff;
        border: 1px solid #e9edf5;
        border-radius: 18px;
        box-shadow: 0 6px 24px rgba(25, 42, 70, 0.055);
        height: 100%;
        overflow: hidden;
    }

    .review-card-body {
        padding: 24px;
    }

    .review-card-title {
        color: #182033;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .review-card-description {
        color: #7a8496;
        font-size: 13px;
        line-height: 1.55;
        margin-bottom: 22px;
    }

    /* Form */
    .form-label {
        color: #344054;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        min-height: 45px;
        border: 1px solid #dfe4ec;
        border-radius: 10px;
        font-size: 14px;
        color: #273142;
        background-color: #fff;
        box-shadow: none !important;
    }

    textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .form-control::placeholder {
        color: #a1a9b7;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.10) !important;
    }

    /* Upload */
    .resume-upload-box {
        min-height: 170px;
        border: 1.5px dashed #cdd5e3;
        border-radius: 14px;
        background: #f9fbff;
        transition: all .2s ease;
    }

    .resume-upload-box:hover {
        border-color: #3376f2;
        background: #f5f8ff;
    }

    .resume-upload-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(51, 118, 242, .10);
        color: #3376f2;
    }

    .upload-main-text {
        color: #344054;
        font-size: 14px;
        font-weight: 600;
    }

    .upload-sub-text {
        color: #8a94a6;
        font-size: 12px;
    }

    #resume-filename {
        word-break: break-word;
    }

    /* Feedback pills */
    .feedback-options {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .feedback-option {
        margin: 0 !important;
        padding: 7px 12px;
        border: 1px solid #e1e6ef;
        border-radius: 999px;
        background: #fff;
        transition: all .2s ease;
        cursor: pointer;
    }

    .feedback-option:hover {
        border-color: #3376f2;
        background: #f6f9ff;
    }

    .feedback-option .form-check-input {
        margin-top: .18em;
        cursor: pointer;
    }

    .feedback-option .form-check-label {
        cursor: pointer;
        color: #475467;
        font-size: 12px;
    }

    /* Submit */
    .submit-btn {
        min-height: 46px;
        border: 0;
        border-radius: 11px;
        background: linear-gradient(135deg, #3376f2, #2867da);
        font-size: 14px;
        font-weight: 600;
        box-shadow: 0 7px 18px rgba(51, 118, 242, .18);
        transition: all .2s ease;
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, #2867da, #205cc9);
        transform: translateY(-1px);
        box-shadow: 0 9px 22px rgba(51, 118, 242, .24);
    }

    .submit-note {
        color: #8a94a6;
        font-size: 11px;
        line-height: 1.5;
    }

    /* Mentor */
    .mentor-list {
        max-height: 560px;
        overflow-y: auto;
        padding-right: 3px;
    }

    .mentor-list::-webkit-scrollbar {
        width: 5px;
    }

    .mentor-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .mentor-list::-webkit-scrollbar-thumb {
        background: #d9dfeb;
        border-radius: 10px;
    }

    .mentor-item {
        display: flex;
        align-items: center;
        gap: 11px;
        width: 100%;
        padding: 11px;
        margin-bottom: 8px;
        border: 1px solid #e7ebf2;
        border-radius: 13px;
        background: #fff;
        cursor: pointer;
        transition: all .2s ease;
    }

    .mentor-item:last-child {
        margin-bottom: 0;
    }

    .mentor-item:hover {
        border-color: #b9cdf7;
        background: #f8faff;
        transform: translateY(-1px);
    }

    .mentor-item.selected {
        border-color: #3376f2;
        background: #f4f7ff;
        box-shadow: 0 4px 12px rgba(51, 118, 242, .08);
    }

    .mentor-avatar {
        width: 43px;
        height: 43px;
        min-width: 43px;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 7px rgba(0, 0, 0, .08);
    }

    .mentor-info {
        min-width: 0;
        flex: 1;
    }

    .mentor-name {
        color: #263044;
        font-size: 13px;
        font-weight: 600;
        margin: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mentor-title {
        color: #8993a5;
        font-size: 11px;
        margin: 2px 0 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .mentor-select-badge {
        flex-shrink: 0;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f1f3f7;
        color: #667085;
        font-size: 10px;
        font-weight: 600;
    }

    .mentor-item.selected .mentor-select-badge {
        background: #3376f2;
        color: #fff;
    }

    .mentor-note {
        color: #8a94a6;
        font-size: 11px;
        line-height: 1.5;
        padding-top: 3px;
    }

    .view-mentors-link {
        color: #3376f2;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .view-mentors-link:hover {
        color: #225fcf;
        text-decoration: underline;
    }

    /* How it works */
    .steps-list {
        margin: 0;
        padding: 0;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 23px;
    }

    .step-item:last-child {
        margin-bottom: 0;
    }

    .step-number {
        width: 31px;
        height: 31px;
        min-width: 31px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(51, 118, 242, .10);
        color: #3376f2;
        font-size: 12px;
        font-weight: 700;
        position: relative;
    }

    .step-item:not(:last-child) .step-number::after {
        content: "";
        position: absolute;
        top: 31px;
        left: 15px;
        width: 1px;
        height: 23px;
        background: #e3e8f1;
    }

    .step-content {
        min-width: 0;
    }

    .step-title {
        color: #30394b;
        font-size: 13px;
        font-weight: 600;
        margin: 2px 0 3px;
    }

    .step-description {
        color: #8993a5;
        font-size: 11px;
        line-height: 1.55;
        margin: 0;
    }

    /* Trust */
    .trust-section {
        margin-top: 24px;
    }

    .trust-card {
        height: 100%;
        padding: 17px 14px;
        border: 1px solid #e8ecf3;
        border-radius: 13px;
        background: #fff;
        text-align: center;
        transition: all .2s ease;
    }

    .trust-card:hover {
        border-color: #d4def1;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(25, 42, 70, .05);
    }

    .trust-title {
        color: #344054;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .trust-description {
        color: #8a94a6;
        font-size: 11px;
        line-height: 1.45;
        margin: 0;
    }

    /* Error */
    .review-alert {
        border: 0;
        border-radius: 12px;
        font-size: 13px;
        box-shadow: 0 4px 15px rgba(220, 53, 69, .06);
    }

    /* =========================================================
       TABLET
       ========================================================= */

    @media (max-width: 991.98px) {

        .resume-review-page {
            padding-top: 14px;
        }

        .review-title {
            font-size: 24px;
        }

        .review-card-body {
            padding: 21px;
        }

        .mentor-list {
            max-height: 450px;
        }

        .trust-section {
            margin-top: 20px;
        }
    }

    /* =========================================================
       MOBILE
       ========================================================= */

    @media (max-width: 767.98px) {

        .resume-review-page {
            padding: 8px 0 30px;
        }

        .resume-review-container {
            width: 100%;
            padding-left: 14px;
            padding-right: 14px;
        }

        .review-header {
            gap: 11px;
            margin-bottom: 20px;
        }

        .review-header-icon {
            width: 43px;
            height: 43px;
            min-width: 43px;
            border-radius: 11px;
        }

        .review-header-icon i {
            font-size: 16px;
        }

        .review-eyebrow {
            font-size: 10px;
            margin-bottom: 3px;
        }

        .review-title {
            font-size: 21px;
            line-height: 1.3;
            margin-bottom: 5px;
        }

        .review-subtitle {
            font-size: 12px;
            line-height: 1.55;
        }

        .review-card {
            border-radius: 15px;
        }

        .review-card-body {
            padding: 18px 15px;
        }

        .review-card-title {
            font-size: 15px;
        }

        .review-card-description {
            font-size: 12px;
            margin-bottom: 18px;
        }

        .form-label {
            font-size: 12px;
        }

        .form-control,
        .form-select {
            min-height: 44px;
            font-size: 16px;
            border-radius: 9px;
        }

        textarea.form-control {
            min-height: 95px;
        }

        .resume-upload-box {
            min-height: 155px;
            padding: 20px 12px !important;
        }

        .resume-upload-icon {
            width: 42px;
            height: 42px;
        }

        .upload-main-text {
            font-size: 13px;
        }

        .upload-sub-text {
            font-size: 11px;
        }

        .feedback-options {
            gap: 7px;
        }

        .feedback-option {
            padding: 7px 10px;
        }

        .feedback-option .form-check-label {
            font-size: 11px;
        }

        .submit-btn {
            min-height: 46px;
        }

        /* Mentor mobile */
        .mentor-list {
            max-height: none;
            overflow: visible;
        }

        .mentor-item {
            padding: 10px;
            min-height: 62px;
        }

        .mentor-avatar {
            width: 40px;
            height: 40px;
            min-width: 40px;
        }

        .mentor-name {
            font-size: 12px;
        }

        .mentor-title {
            font-size: 10px;
        }

        .mentor-select-badge {
            font-size: 9px;
            padding: 5px 7px;
        }

        .view-mentors-link {
            font-size: 11px;
        }

        .mentor-note {
            font-size: 10px;
        }

        /* Steps */
        .step-item {
            gap: 11px;
            margin-bottom: 20px;
        }

        .step-number {
            width: 29px;
            height: 29px;
            min-width: 29px;
            font-size: 11px;
        }

        .step-item:not(:last-child) .step-number::after {
            top: 29px;
            left: 14px;
            height: 20px;
        }

        .step-title {
            font-size: 12px;
        }

        .step-description {
            font-size: 10.5px;
        }

        /* Trust cards */
        .trust-section {
            margin-top: 18px;
        }

        .trust-card {
            padding: 14px 9px;
        }

        .trust-title {
            font-size: 11px;
        }

        .trust-description {
            font-size: 9.5px;
        }

        .review-alert {
            font-size: 12px;
            padding: 12px;
        }
    }

    /* =========================================================
       SMALL MOBILE
       ========================================================= */

    @media (max-width: 380px) {

        .resume-review-container {
            padding-left: 10px;
            padding-right: 10px;
        }

        .review-header {
            align-items: flex-start;
        }

        .review-title {
            font-size: 19px;
        }

        .review-subtitle {
            font-size: 11px;
        }

        .review-card-body {
            padding: 16px 12px;
        }

        .feedback-option {
            padding: 6px 8px;
        }

        .feedback-option .form-check-label {
            font-size: 10px;
        }

        .mentor-select-badge {
            display: none;
        }

        .trust-card {
            min-height: 82px;
        }
    }

    /* Prevent iOS input zoom */
    @media (max-width: 767.98px) {
        input,
        select,
        textarea {
            font-size: 16px !important;
        }
    }
</style>

<div class="resume-review-page">

    <div class="container resume-review-container">

        {{-- =====================================================
             HEADER
             ===================================================== --}}
        <div class="review-header">

            <div class="review-header-icon">
                <i class="fa-solid fa-file-lines fa-lg"></i>
            </div>

            <div class="min-w-0">
                <div class="review-eyebrow">Resume Review</div>

                <h1 class="review-title">
                    Get Expert Feedback. Build a Better Resume.
                </h1>

                <p class="review-subtitle">
                    Our mentors will review your resume and provide personalized
                    feedback to help you stand out.
                </p>
            </div>

        </div>


        {{-- =====================================================
             VALIDATION ERRORS
             ===================================================== --}}
        @if ($errors->any())

            <div class="alert alert-danger review-alert mb-4">

                <p class="fw-semibold mb-1">
                    Please fix the following:
                </p>

                <ul class="mb-0 ps-3">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        <form action="{{ route('employee.resume-reviews.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf


            <div class="row g-4 align-items-stretch">


                {{-- =================================================
                     LEFT — SUBMIT REQUEST
                     ================================================= --}}
                <div class="col-lg-4">

                    <div class="review-card">

                        <div class="review-card-body">

                            <h2 class="review-card-title">
                                1. Submit Resume Review Request
                            </h2>

                            <p class="review-card-description">
                                Fill in the details below to request a resume review.
                            </p>


                            {{-- Upload --}}
                            <div class="mb-4">

                                <label class="form-label">
                                    Upload Your Resume
                                </label>

                                <label for="resume"
                                       class="resume-upload-box d-flex flex-column align-items-center justify-content-center text-center">

                                    <div class="resume-upload-icon mb-2">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>

                                    <span class="upload-main-text">
                                        Click to upload or drag and drop
                                    </span>

                                    <span class="upload-sub-text mt-1">
                                        PDF, DOC, DOCX (Max 5MB)
                                    </span>

                                    <input
                                        id="resume"
                                        name="resume"
                                        type="file"
                                        accept=".pdf,.doc,.docx"
                                        class="d-none"
                                        required
                                        onchange="document.getElementById('resume-filename').textContent = this.files[0]?.name ?? ''"
                                    >

                                </label>

                                <p id="resume-filename"
                                   class="small fw-semibold text-primary mt-2 mb-0"></p>

                            </div>


                            {{-- Review Type --}}
                            <div class="mb-4">

                                <label for="review_type" class="form-label">
                                    What type of review do you need?
                                </label>

                                <select id="review_type"
                                        name="review_type"
                                        class="form-select"
                                        required>

                                    <option value="General Review">
                                        General Review
                                    </option>

                                    <option value="ATS Optimization">
                                        ATS Optimization
                                    </option>

                                    <option value="Skills Review">
                                        Skills Review
                                    </option>

                                    <option value="Experience Review">
                                        Experience Review
                                    </option>

                                    <option value="Formatting Review">
                                        Formatting Review
                                    </option>

                                </select>

                            </div>


                            {{-- Goal --}}
                            <div class="mb-4">

                                <label for="goal" class="form-label">
                                    What is your goal?
                                </label>

                                <textarea
                                    id="goal"
                                    name="goal"
                                    rows="3"
                                    class="form-control"
                                    placeholder="e.g. I want to improve my resume for job applications in software development">{{ old('goal') }}</textarea>

                            </div>


                            {{-- Feedback Focus --}}
                            <div class="mb-4">

                                <label class="form-label">
                                    What specific feedback would you like?
                                </label>

                                <div class="feedback-options">

                                    @foreach ([
                                        'Overall Feedback',
                                        'Skills Review',
                                        'Experience',
                                        'Formatting'
                                    ] as $focus)

                                        <div class="form-check form-check-inline feedback-option">

                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                name="feedback_focus[]"
                                                value="{{ $focus }}"
                                                id="focus-{{ Str::slug($focus) }}"
                                                {{ in_array($focus, old('feedback_focus', [])) ? 'checked' : '' }}
                                            >

                                            <label
                                                class="form-check-label"
                                                for="focus-{{ Str::slug($focus) }}"
                                            >
                                                {{ $focus }}
                                            </label>

                                        </div>

                                    @endforeach

                                </div>

                            </div>


                            {{-- Timing --}}
                            <div class="mb-4">

                                <label for="preferred_completion_time"
                                       class="form-label">

                                    Preferred Completion Time

                                </label>

                                <select
                                    id="preferred_completion_time"
                                    name="preferred_completion_time"
                                    class="form-select"
                                >

                                    <option value="Within 3 days">
                                        Within 3 days
                                    </option>

                                    <option value="Within 5 days">
                                        Within 5 days
                                    </option>

                                    <option value="Within 7 days">
                                        Within 7 days
                                    </option>

                                    <option value="No preference">
                                        No preference
                                    </option>

                                </select>

                            </div>


                            {{-- Additional Notes --}}
                            <div class="mb-0">

                                <label for="additional_instructions"
                                       class="form-label">

                                    Additional Notes
                                    <span class="text-muted fw-normal">
                                        (Optional)
                                    </span>

                                </label>

                                <input
                                    id="additional_instructions"
                                    name="additional_instructions"
                                    type="text"
                                    class="form-control"
                                    placeholder="Any specific instructions for the reviewer"
                                    value="{{ old('additional_instructions') }}"
                                >

                            </div>


                            {{-- Hidden Mentor --}}
                            <input
                                type="hidden"
                                name="mentor_id"
                                id="mentor_id"
                                value="{{ old('mentor_id', request('mentor')) }}"
                            >


                            {{-- Submit --}}
                            <button
                                type="submit"
                                class="btn btn-primary submit-btn w-100 mt-4"
                            >
                                <i class="fa-solid fa-paper-plane me-1"></i>
                                Submit Request
                            </button>

                            <p class="submit-note text-center mt-2 mb-0">
                                Your request will be sent to the mentor for confirmation.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     MIDDLE — SELECT MENTOR
                     ================================================= --}}
                <div class="col-lg-4">

                    <div class="review-card">

                        <div class="review-card-body">

                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">

                                <h2 class="review-card-title mb-0">
                                    2. Select a Mentor
                                </h2>

                                <a
                                    href="{{ route('employee.mentors.index') }}"
                                    class="view-mentors-link"
                                >
                                    View All
                                </a>

                            </div>

                            <p class="review-card-description mb-3">
                                Choose a mentor for your resume review.
                            </p>


                            <div class="mentor-list">

                                @forelse ($mentors as $mentor)

                                    @php
                                        $checked = (int) old(
                                            'mentor_id',
                                            request('mentor')
                                        ) === $mentor->id;
                                    @endphp


                                    <label
                                        class="mentor-item {{ $checked ? 'selected' : '' }}"
                                        onclick="selectMentor(this, '{{ $mentor->id }}')"
                                    >

                                        <input
                                            type="radio"
                                            name="mentor_id_radio"
                                            value="{{ $mentor->id }}"
                                            class="d-none mentor-radio"
                                            {{ $checked ? 'checked' : '' }}
                                        >


                                        <img
                                            src="{{ $mentor->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($mentor->name) }}"
                                            alt="{{ $mentor->name }}"
                                            class="rounded-circle mentor-avatar"
                                        >


                                        <div class="mentor-info">

                                            <p class="mentor-name">
                                                {{ $mentor->name }}
                                            </p>

                                            <p class="mentor-title">
                                                {{ $mentor->title ?? 'Mentor' }}
                                            </p>

                                        </div>


                                        <span class="mentor-select-badge">
                                            {{ $checked ? 'Selected' : 'Select' }}
                                        </span>

                                    </label>

                                @empty

                                    <div class="text-center py-5">

                                        <div
                                            class="d-flex align-items-center justify-content-center mx-auto mb-3"
                                            style="width:48px;height:48px;border-radius:14px;background:#f3f5f9;color:#98a2b3;"
                                        >
                                            <i class="fa-solid fa-user-group"></i>
                                        </div>

                                        <p class="text-muted small mb-0">
                                            No mentors available right now.
                                        </p>

                                    </div>

                                @endforelse

                            </div>


                            <p class="mentor-note mt-3 mb-0">

                                <i class="fa-solid fa-circle-info me-1"></i>

                                Leaving no mentor selected lets any available
                                mentor pick up your request.

                            </p>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                     RIGHT — HOW IT WORKS
                     ================================================= --}}
                <div class="col-lg-4">

                    <div class="review-card">

                        <div class="review-card-body">

                            <h2 class="review-card-title mb-4">
                                3. How It Works
                            </h2>


                            <ol class="steps-list list-unstyled">

                                @foreach ([
                                    [
                                        'Submit Request',
                                        'Upload your resume and share details about your goals.'
                                    ],
                                    [
                                        'Mentor Reviews',
                                        'A mentor reviews your resume and provides detailed feedback.'
                                    ],
                                    [
                                        'Get Feedback',
                                        "You'll receive feedback and suggestions within the promised time."
                                    ],
                                    [
                                        'Improve & Apply',
                                        'Update your resume and increase your chances of success.'
                                    ],
                                ] as $index => $step)

                                    <li class="step-item">

                                        <span class="step-number">
                                            {{ $index + 1 }}
                                        </span>

                                        <div class="step-content">

                                            <p class="step-title">
                                                {{ $step[0] }}
                                            </p>

                                            <p class="step-description">
                                                {{ $step[1] }}
                                            </p>

                                        </div>

                                    </li>

                                @endforeach

                            </ol>

                        </div>

                    </div>

                </div>

            </div>

        </form>


        {{-- =====================================================
             TRUST BAR
             ===================================================== --}}
        <div class="row g-3 trust-section">

            @foreach ([
                [
                    'Expert Mentors',
                    'Learn from experienced professionals'
                ],
                [
                    'Detailed Feedback',
                    'Get in-depth review and suggestions'
                ],
                [
                    'Fast Turnaround',
                    'Reviews completed within the selected time'
                ],
                [
                    'Secure & Private',
                    'Your data is safe with us'
                ],
            ] as $item)

                <div class="col-6 col-md-3">

                    <div class="trust-card">

                        <p class="trust-title">
                            {{ $item[0] }}
                        </p>

                        <p class="trust-description">
                            {{ $item[1] }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</div>


<script>
    function selectMentor(element, mentorId) {

        // Update hidden mentor ID
        const mentorInput = document.getElementById('mentor_id');

        if (mentorInput) {
            mentorInput.value = mentorId;
        }

        // Remove selected state from all mentors
        document.querySelectorAll('.mentor-item').forEach(function(item) {

            item.classList.remove('selected');

            const badge = item.querySelector('.mentor-select-badge');

            if (badge) {
                badge.textContent = 'Select';
            }

        });

        // Add selected state
        element.classList.add('selected');

        const badge = element.querySelector('.mentor-select-badge');

        if (badge) {
            badge.textContent = 'Selected';
        }

        // Check the corresponding radio
        const radio = element.querySelector('.mentor-radio');

        if (radio) {
            radio.checked = true;
        }
    }
</script>

@endsection