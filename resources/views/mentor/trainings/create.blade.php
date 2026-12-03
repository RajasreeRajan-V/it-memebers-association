@extends('layouts.app')
@section('title', 'Create Training')

@section('content')

<style>
    /* =========================================================
       CREATE TRAINING - RESPONSIVE / MOBILE SAFE
       Scoped to .training-page so existing site styles are not
       affected.
    ========================================================= */

    html {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .training-page {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
        padding: 24px 16px 40px;
        box-sizing: border-box;
    }

    .training-page *,
    .training-page *::before,
    .training-page *::after {
        box-sizing: border-box;
    }

    .training-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
    }

    /* Top description + back button */
    .training-page .training-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 20px;
        width: 100%;
    }

    .training-page .training-intro {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .training-page .training-back {
        flex: 0 0 auto;
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        border-radius: 8px;
        padding: 7px 13px;
        text-decoration: none;
    }

    /* Form wrapper */
    .training-page #training-form {
        width: 100%;
        max-width: 100%;
    }

    /* Make common form controls comfortable on every screen.
       16px is important on iPhone Safari because smaller inputs
       can trigger automatic page zoom when focused. */
    .training-page input,
    .training-page select,
    .training-page textarea {
        max-width: 100%;
        font-size: 16px;
    }

    .training-page input[type="text"],
    .training-page input[type="email"],
    .training-page input[type="number"],
    .training-page input[type="date"],
    .training-page input[type="time"],
    .training-page input[type="url"],
    .training-page input[type="search"],
    .training-page input[type="tel"],
    .training-page input[type="file"],
    .training-page select,
    .training-page textarea {
        width: 100%;
    }

    .training-page textarea {
        min-height: 110px;
        resize: vertical;
    }

    /* Prevent long content from creating horizontal scroll */
    .training-page img,
    .training-page video,
    .training-page iframe,
    .training-page table {
        max-width: 100%;
    }

    .training-page .row {
        max-width: 100%;
    }

    /* Bootstrap rows can create negative margins on small screens.
       Keep the included form inside the viewport. */
    .training-page .row {
        margin-left: 0;
        margin-right: 0;
    }

    .training-page .row > * {
        min-width: 0;
    }

    /* Buttons remain easy to tap */
    .training-page button,
    .training-page .btn,
    .training-page a.btn {
        min-height: 40px;
    }

    /* Tables inside the included form can scroll instead of
       breaking the entire page on phones. */
    .training-page .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* =========================================================
       TABLET
    ========================================================= */
    @media (max-width: 991.98px) {
        .training-page {
            padding: 20px 14px 32px;
        }

        .training-container {
            max-width: 100%;
        }

        .training-page .training-topbar {
            gap: 14px;
        }
    }

    /* =========================================================
       MOBILE
    ========================================================= */
    @media (max-width: 767.98px) {

        .training-page {
            padding: 14px 10px 28px;
        }

        .training-page .training-topbar {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            margin-bottom: 16px;
        }

        .training-page .training-intro {
            font-size: 14px;
            line-height: 1.55;
        }

        .training-page .training-back {
            width: 100%;
            min-height: 42px;
        }

        /* iPhone Safari zoom fix:
           Keep ALL editable controls at 16px or larger. */
        .training-page input,
        .training-page select,
        .training-page textarea,
        .training-page .form-control,
        .training-page .form-select {
            font-size: 16px !important;
            line-height: 1.4;
        }

        .training-page input::placeholder,
        .training-page textarea::placeholder {
            font-size: 16px;
        }

        /* Bootstrap columns become full width */
        .training-page .col,
        .training-page [class*="col-"] {
            width: 100%;
            max-width: 100%;
            flex: 0 0 100%;
        }

        /* Keep small checkbox/radio controls small */
        .training-page input[type="checkbox"],
        .training-page input[type="radio"] {
            width: auto;
            max-width: none;
            min-width: 18px;
            min-height: 18px;
        }

        /* File inputs */
        .training-page input[type="file"] {
            min-height: 44px;
            padding: 9px 10px;
        }

        /* Buttons in form sections */
        .training-page .btn {
            max-width: 100%;
        }

        .training-page .d-flex {
            flex-wrap: wrap;
        }

        /* If the included form has action button rows,
           stack them neatly on phones. */
        .training-page .form-actions,
        .training-page .training-actions,
        .training-page .action-buttons {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .training-page .form-actions .btn,
        .training-page .training-actions .btn,
        .training-page .action-buttons .btn {
            width: 100%;
        }

        /* Cards/sections from the included form */
        .training-page .card {
            width: 100%;
            max-width: 100%;
        }

        .training-page .card-body {
            max-width: 100%;
        }

        /* Long module/session content */
        .training-page .table {
            min-width: 620px;
        }

        .training-page .table-responsive {
            margin-left: 0;
            margin-right: 0;
            max-width: 100%;
        }
    }

    /* =========================================================
       SMALL PHONES
    ========================================================= */
    @media (max-width: 575.98px) {

        .training-page {
            padding: 10px 8px 24px;
        }

        .training-page .training-intro {
            font-size: 13px;
        }

        .training-page .training-back {
            min-height: 44px;
            font-size: 14px;
        }

        .training-page .card-body {
            padding: 14px !important;
        }

        .training-page .form-label,
        .training-page label {
            line-height: 1.4;
        }

        .training-page input,
        .training-page select,
        .training-page textarea,
        .training-page .form-control,
        .training-page .form-select {
            min-height: 44px;
        }

        .training-page textarea {
            min-height: 120px;
        }
    }

    /* =========================================================
       VERY SMALL IPHONES
    ========================================================= */
    @media (max-width: 380px) {

        .training-page {
            padding-left: 6px;
            padding-right: 6px;
        }

        .training-page .card-body {
            padding: 12px !important;
        }

        .training-page .training-intro {
            font-size: 13px;
        }
    }

    /* =========================================================
       iOS / TOUCH SAFETY
    ========================================================= */
    @supports (-webkit-touch-callout: none) {
        .training-page input,
        .training-page select,
        .training-page textarea,
        .training-page .form-control,
        .training-page .form-select {
            font-size: 16px !important;
        }

        .training-page select {
            -webkit-appearance: auto;
        }
    }
</style>

<div class="training-page">
    <div class="training-container">

        <div class="training-topbar">
            <p class="training-intro">
                Follow the steps below to build your training program, curriculum,
                requirements and learning outcomes.
            </p>

            <a href="{{ route('mentor.trainings.index') }}"
               class="btn btn-sm btn-outline-secondary training-back">
                <i class="bi bi-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>

        <form action="{{ route('mentor.trainings.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="training-form">
            @include('mentor.trainings._form', ['training' => $training])
        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
     * iPhone focus/zoom protection.
     * CSS already keeps form controls at 16px. This also prevents
     * accidental double-tap zoom behavior inside the form without
     * disabling normal page pinch zoom.
     */
    const trainingForm = document.getElementById('training-form');

    if (!trainingForm) {
        return;
    }

    /*
     * Automatic filtering support:
     * If the included form contains any select/input marked with
     * data-auto-filter, it will submit automatically after the
     * value changes. Existing fields without this attribute are
     * not affected.
     */
    const autoFilterFields = trainingForm.querySelectorAll(
        '[data-auto-filter="true"]'
    );

    autoFilterFields.forEach(function (field) {
        field.addEventListener('change', function () {
            if (this.form) {
                this.form.submit();
            }
        });
    });

});
</script>

@endsection