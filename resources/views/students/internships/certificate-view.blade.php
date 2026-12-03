@extends('layouts.app')

@section('title', 'Internship Certificate')

@section('content')

<style>
    /* =========================================================
       PAGE
    ========================================================== */

    .certificate-page {
        min-height: calc(100vh - 70px);
        padding: 42px 20px 80px;
        background:
            radial-gradient(circle at 10% 10%, rgba(51, 118, 242, .08), transparent 28%),
            radial-gradient(circle at 90% 90%, rgba(114, 87, 232, .07), transparent 28%),
            #f6f8fc;
    }

    .certificate-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
    }


    /* =========================================================
       TOP BAR
    ========================================================== */

    .certificate-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }

    .certificate-topbar-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .certificate-page-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 13px;
        background: #eaf1ff;
        color: #3376F2;
        font-size: 20px;
    }

    .certificate-page-title {
        margin: 0;
        color: #172033;
        font-size: 20px;
        line-height: 1.3;
        font-weight: 700;
        letter-spacing: -.2px;
    }

    .certificate-page-subtitle {
        margin: 3px 0 0;
        color: #7a8799;
        font-size: 13px;
    }


    /* =========================================================
       ACTIONS
    ========================================================== */

    .certificate-actions {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .certificate-btn {
        min-height: 42px;
        padding: 9px 16px;

        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;

        border: 1px solid #e1e7f0;
        border-radius: 10px;

        background: #ffffff;
        color: #334155;

        text-decoration: none;

        font-size: 13px;
        font-weight: 700;

        cursor: pointer;

        transition:
            transform .2s ease,
            box-shadow .2s ease,
            border-color .2s ease,
            background .2s ease;
    }

    .certificate-btn:hover {
        color: #172033;
        transform: translateY(-1px);
        border-color: #cfd8e6;
        box-shadow: 0 7px 20px rgba(15, 23, 42, .07);
    }

    .certificate-btn.primary {
        color: #ffffff;
        background: #3376F2;
        border-color: #3376F2;
        box-shadow: 0 5px 14px rgba(51, 118, 242, .18);
    }

    .certificate-btn.primary:hover {
        color: #ffffff;
        background: #2865d8;
        border-color: #2865d8;
    }


    /* =========================================================
       CERTIFICATE OUTER FRAME
    ========================================================== */

    .certificate-stage {
        position: relative;
        padding: 15px;

        background: #ffffff;

        border: 1px solid #e2e8f0;
        border-radius: 18px;

        box-shadow:
            0 25px 70px rgba(15, 23, 42, .10),
            0 5px 18px rgba(15, 23, 42, .04);
    }


    /* =========================================================
       CERTIFICATE
    ========================================================== */

    .certificate-card {
        position: relative;

        width: 100%;

        overflow: hidden;

        background:
            radial-gradient(
                circle at 100% 0%,
                rgba(51, 118, 242, .09),
                transparent 25%
            ),
            radial-gradient(
                circle at 0% 100%,
                rgba(114, 87, 232, .07),
                transparent 25%
            ),
            #ffffff;

        border: 2px solid #3376F2;

        padding: 10px;

        box-shadow: inset 0 0 0 1px rgba(255,255,255,.8);
    }


    /* =========================================================
       INNER BORDER
    ========================================================== */

    .certificate-card::before {
        content: "";

        position: absolute;

        top: 20px;
        right: 20px;
        bottom: 20px;
        left: 20px;

        border: 1px solid #dbe4f0;

        pointer-events: none;
    }


    /* =========================================================
       DECORATIVE CORNERS
    ========================================================== */

    .certificate-corner {
        position: absolute;

        width: 70px;
        height: 70px;

        z-index: 2;

        pointer-events: none;
    }

    .certificate-corner::before,
    .certificate-corner::after {
        content: "";

        position: absolute;

        background: #3376F2;
    }

    .certificate-corner::before {
        width: 100%;
        height: 2px;
    }

    .certificate-corner::after {
        width: 2px;
        height: 100%;
    }

    .corner-tl {
        top: 28px;
        left: 28px;
    }

    .corner-tr {
        top: 28px;
        right: 28px;
        transform: rotate(90deg);
    }

    .corner-bl {
        bottom: 28px;
        left: 28px;
        transform: rotate(-90deg);
    }

    .corner-br {
        bottom: 28px;
        right: 28px;
        transform: rotate(180deg);
    }


    /* =========================================================
       CERTIFICATE CONTENT
    ========================================================== */

    .certificate-inner {
        position: relative;
        z-index: 3;

        min-height: 650px;

        padding: 58px 75px 48px;

        display: flex;
        flex-direction: column;
        align-items: center;

        text-align: center;
    }


    /* =========================================================
       BRAND
    ========================================================== */

    .certificate-brand {
        display: flex;
        flex-direction: column;
        align-items: center;

        margin-bottom: 14px;
    }

    .certificate-logo {
        width: 62px;
        height: 62px;

        margin-bottom: 12px;

        padding: 8px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: #ffffff;

        border: 1px solid #dce6f5;

        border-radius: 50%;

        box-shadow:
            0 7px 20px rgba(51, 118, 242, .10);
    }

    .certificate-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .certificate-brand-name {
        color: #3376F2;

        font-size: 11px;
        line-height: 1.4;

        font-weight: 800;

        letter-spacing: 3.5px;

        text-transform: uppercase;
    }


    /* =========================================================
       EYEBROW
    ========================================================== */

    .certificate-eyebrow {
        margin-top: 10px;
        margin-bottom: 10px;

        color: #7a8799;

        font-size: 11px;
        font-weight: 700;

        letter-spacing: 2.5px;

        text-transform: uppercase;
    }


    /* =========================================================
       TITLE
    ========================================================== */

    .certificate-heading {
        margin: 0;

        color: #111827;

        font-family: Georgia, "Times New Roman", serif;

        font-size: 42px;
        line-height: 1.15;

        font-weight: 700;

        letter-spacing: .5px;
    }

    .certificate-heading-decoration {
        display: flex;
        align-items: center;
        justify-content: center;

        gap: 10px;

        width: 190px;

        margin: 17px auto 23px;
    }

    .certificate-heading-decoration span {
        height: 1px;
        flex: 1;

        background: #cbd5e1;
    }

    .certificate-heading-decoration i {
        width: 7px;
        height: 7px;

        display: block;

        background: #3376F2;

        transform: rotate(45deg);
    }


    /* =========================================================
       PRESENTED TEXT
    ========================================================== */

    .certificate-presented {
        margin: 0 0 9px;

        color: #64748b;

        font-size: 14px;
        line-height: 1.7;
    }


    /* =========================================================
       STUDENT NAME
    ========================================================== */

    .certificate-name {
        max-width: 850px;

        margin: 0;

        color: #3376F2;

        font-family: Georgia, "Times New Roman", serif;

        font-size: 38px;
        line-height: 1.25;

        font-weight: 700;

        word-break: break-word;
    }

    .certificate-name-line {
        width: 180px;
        height: 1px;

        margin: 12px auto 22px;

        background: #cbd5e1;
    }


    /* =========================================================
       DESCRIPTION
    ========================================================== */

    .certificate-description {
        max-width: 780px;

        margin: 0 auto;

        color: #475569;

        font-size: 14px;
        line-height: 1.9;
    }

    .certificate-description strong {
        color: #172033;
        font-weight: 700;
    }


    /* =========================================================
       INTERNSHIP INFO
    ========================================================== */

    .certificate-program {
        margin-top: 25px;

        color: #172033;

        font-family: Georgia, "Times New Roman", serif;

        font-size: 22px;
        line-height: 1.4;

        font-weight: 700;
    }

    .certificate-company {
        margin-top: 4px;

        color: #64748b;

        font-size: 14px;
    }


    /* =========================================================
       INFORMATION ROW
    ========================================================== */

    .certificate-info {
        width: 80%;

        margin-top: 28px;

        display: grid;

        grid-template-columns: repeat(3, 1fr);

        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }

    .certificate-info-item {
        padding: 15px 18px;

        border-left: 1px solid #e2e8f0;
    }

    .certificate-info-item:first-child {
        border-left: none;
    }

    .certificate-info-label {
        margin-bottom: 5px;

        color: #94a3b8;

        font-size: 9px;
        font-weight: 800;

        letter-spacing: 1.2px;

        text-transform: uppercase;
    }

    .certificate-info-value {
        color: #172033;

        font-size: 12px;

        font-weight: 700;
    }


    /* =========================================================
       BOTTOM SECTION
    ========================================================== */

    .certificate-bottom {
        width: 86%;

        margin-top: 36px;

        display: grid;

        grid-template-columns: 1fr 120px 1fr;

        align-items: end;

        gap: 35px;
    }


    /* =========================================================
       SIGNATURES
    ========================================================== */

    .certificate-signature {
        min-width: 0;
    }

    .certificate-signature-line {
        width: 170px;
        max-width: 100%;

        margin: 0 auto 8px;

        border-top: 1px solid #94a3b8;
    }

    .certificate-signature-name {
        min-height: 18px;

        margin-bottom: 2px;

        color: #172033;

        font-family: "DejaVu Serif", Georgia, serif;

        font-size: 13px;

        font-style: italic;

        font-weight: 700;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .certificate-signature-label {
        color: #64748b;

        font-size: 9px;

        font-weight: 700;

        letter-spacing: .8px;

        text-transform: uppercase;
    }


    /* =========================================================
       CENTER SEAL
    ========================================================== */

    .certificate-seal {
        width: 92px;
        height: 92px;

        position: relative;

        margin: 0 auto;

        display: flex;
        align-items: center;
        justify-content: center;

        border: 2px solid #3376F2;

        border-radius: 50%;

        background: rgba(255,255,255,.92);
    }

    .certificate-seal::before {
        content: "";

        position: absolute;

        inset: 6px;

        border: 1px dashed #3376F2;

        border-radius: 50%;
    }

    .certificate-seal::after {
        content: "★";

        position: absolute;

        top: 12px;

        color: #3376F2;

        font-size: 12px;
    }

    .certificate-seal-text {
        margin-top: 12px;

        color: #3376F2;

        font-size: 8px;

        line-height: 1.45;

        font-weight: 800;

        letter-spacing: .7px;

        text-transform: uppercase;
    }


    /* =========================================================
       CERTIFICATE NUMBER
    ========================================================== */

    .certificate-number {
        margin-top: 25px;

        color: #94a3b8;

        font-size: 10px;

        letter-spacing: .4px;
    }

    .certificate-number strong {
        color: #475569;
    }


    /* =========================================================
       MOBILE
    ========================================================== */

    @media (max-width: 900px) {

        .certificate-page {
            padding: 25px 14px 55px;
        }

        .certificate-inner {
            padding: 50px 35px 40px;
        }

        .certificate-heading {
            font-size: 34px;
        }

        .certificate-name {
            font-size: 32px;
        }

        .certificate-info {
            width: 90%;
        }

        .certificate-bottom {
            width: 95%;
        }
    }


    @media (max-width: 700px) {

        .certificate-topbar {
            flex-direction: column;
            align-items: stretch;
        }

        .certificate-actions {
            width: 100%;
        }

        .certificate-btn {
            flex: 1;
        }

        .certificate-stage {
            padding: 8px;
            border-radius: 13px;
        }

        .certificate-card {
            padding: 6px;
        }

        .certificate-card::before {
            top: 12px;
            right: 12px;
            bottom: 12px;
            left: 12px;
        }

        .certificate-inner {
            min-height: auto;
            padding: 45px 20px 35px;
        }

        .certificate-corner {
            width: 40px;
            height: 40px;
        }

        .corner-tl,
        .corner-tr {
            top: 17px;
        }

        .corner-tl,
        .corner-bl {
            left: 17px;
        }

        .corner-tr,
        .corner-br {
            right: 17px;
        }

        .corner-bl,
        .corner-br {
            bottom: 17px;
        }

        .certificate-logo {
            width: 54px;
            height: 54px;
        }

        .certificate-brand-name {
            font-size: 9px;
            letter-spacing: 2.4px;
        }

        .certificate-eyebrow {
            font-size: 9px;
            letter-spacing: 1.8px;
        }

        .certificate-heading {
            font-size: 28px;
            letter-spacing: 0;
        }

        .certificate-name {
            font-size: 28px;
        }

        .certificate-description {
            font-size: 13px;
            line-height: 1.75;
        }

        .certificate-program {
            font-size: 18px;
        }

        .certificate-info {
            width: 100%;
            grid-template-columns: 1fr;
        }

        .certificate-info-item {
            border-left: none;
            border-top: 1px solid #e2e8f0;
        }

        .certificate-info-item:first-child {
            border-top: none;
        }

        .certificate-bottom {
            width: 100%;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .certificate-seal {
            order: -1;
        }
    }


    @media (max-width: 480px) {

        .certificate-page {
            padding: 16px 8px 35px;
        }

        .certificate-topbar-left {
            align-items: flex-start;
        }

        .certificate-page-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
        }

        .certificate-page-title {
            font-size: 17px;
        }

        .certificate-page-subtitle {
            font-size: 11px;
        }

        .certificate-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .certificate-actions .certificate-btn:first-child {
            grid-column: 1 / -1;
        }

        .certificate-btn {
            min-height: 40px;
            padding: 8px 10px;
            font-size: 12px;
        }

        .certificate-inner {
            padding: 38px 14px 30px;
        }

        .certificate-brand {
            margin-bottom: 10px;
        }

        .certificate-logo {
            width: 48px;
            height: 48px;
        }

        .certificate-brand-name {
            font-size: 8px;
            letter-spacing: 1.8px;
        }

        .certificate-heading {
            font-size: 23px;
        }

        .certificate-heading-decoration {
            width: 130px;
            margin: 13px auto 19px;
        }

        .certificate-presented {
            font-size: 12px;
        }

        .certificate-name {
            font-size: 25px;
        }

        .certificate-description {
            font-size: 12px;
        }

        .certificate-program {
            font-size: 17px;
        }

        .certificate-company {
            font-size: 12px;
        }

        .certificate-info-value {
            font-size: 11px;
        }

        .certificate-seal {
            width: 82px;
            height: 82px;
        }
    }


    /* =========================================================
       PRINT / PDF
    ========================================================== */

    @media print {

        @page {
            size: A4 landscape;
            margin: 0;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
        }

        body * {
            visibility: hidden;
        }

        .certificate-page,
        .certificate-page * {
            visibility: visible;
        }

        .certificate-page {
            position: absolute;

            inset: 0;

            width: 100%;
            height: 100%;

            min-height: 0;

            padding: 0;

            background: #ffffff;
        }

        .certificate-container {
            width: 100%;
            max-width: none;
        }

        .certificate-topbar {
            display: none !important;
        }

        .certificate-stage {
            padding: 0;

            border: none;

            border-radius: 0;

            box-shadow: none;
        }

        .certificate-card {
            width: 100%;
            height: 100vh;

            padding: 10px;

            border: 7px solid #3376F2;

            border-radius: 0;

            box-shadow: none;
        }

        .certificate-card::before {
            top: 18px;
            right: 18px;
            bottom: 18px;
            left: 18px;
        }

        .certificate-inner {
            height: calc(100vh - 34px);

            min-height: 0;

            padding: 42px 65px 30px;
        }

        .certificate-logo {
            width: 55px;
            height: 55px;
        }

        .certificate-brand {
            margin-bottom: 8px;
        }

        .certificate-brand-name {
            font-size: 9px;
        }

        .certificate-eyebrow {
            margin-top: 5px;
            margin-bottom: 6px;
            font-size: 8px;
        }

        .certificate-heading {
            font-size: 30px;
        }

        .certificate-heading-decoration {
            margin: 10px auto 14px;
        }

        .certificate-presented {
            margin-bottom: 5px;
            font-size: 10px;
        }

        .certificate-name {
            font-size: 27px;
        }

        .certificate-name-line {
            margin: 7px auto 12px;
        }

        .certificate-description {
            max-width: 700px;
            font-size: 9px;
            line-height: 1.55;
        }

        .certificate-program {
            margin-top: 13px;
            font-size: 16px;
        }

        .certificate-company {
            font-size: 10px;
        }

        .certificate-info {
            width: 72%;
            margin-top: 15px;
        }

        .certificate-info-item {
            padding: 8px 12px;
        }

        .certificate-info-label {
            margin-bottom: 2px;
            font-size: 6px;
        }

        .certificate-info-value {
            font-size: 8px;
        }

        .certificate-bottom {
            width: 78%;
            margin-top: 17px;
            grid-template-columns: 1fr 90px 1fr;
            gap: 20px;
        }

        .certificate-seal {
            width: 67px;
            height: 67px;
        }

        .certificate-seal::before {
            inset: 4px;
        }

        .certificate-seal::after {
            top: 8px;
            font-size: 8px;
        }

        .certificate-seal-text {
            margin-top: 8px;
            font-size: 5.5px;
        }

        .certificate-signature-line {
            width: 125px;
            margin-bottom: 4px;
        }

        .certificate-signature-name {
            font-size: 8px;
            min-height: 12px;
        }

        .certificate-signature-label {
            font-size: 5.5px;
        }

        .certificate-number {
            margin-top: 10px;
            font-size: 6px;
        }

        .certificate-corner {
            width: 45px;
            height: 45px;
        }
    }
</style>


@php

    /*
    |--------------------------------------------------------------------------
    | INTERNSHIP
    |--------------------------------------------------------------------------
    */

    $internship = $application->internship;


    /*
    |--------------------------------------------------------------------------
    | COMPANY
    |--------------------------------------------------------------------------
    */

    $companyName =
        optional($internship?->employer)->company_name
        ?? optional($internship?->employer)->name
        ?? $internship?->company_name
        ?? $internship?->company
        ?? 'Company';


    /*
    |--------------------------------------------------------------------------
    | STUDENT
    |--------------------------------------------------------------------------
    */

    $studentName =
        optional($application->student)->name
        ?? optional($application->user)->name
        ?? 'Student';


    /*
    |--------------------------------------------------------------------------
    | CERTIFICATE
    |--------------------------------------------------------------------------
    */

    $certificate =
        $application->certificate;


    $certificateNumber =
        optional($certificate)->certificate_number
        ?? optional($certificate)->certificate_no
        ?? '—';


    /*
    |--------------------------------------------------------------------------
    | DATES
    |--------------------------------------------------------------------------
    */

    $startDate =
        $application->selected_at
        ?? $application->start_date
        ?? null;


    $completionDate =
        $application->completed_at
        ?? $application->end_date
        ?? null;


    $issuedDate =
        optional($certificate)->issued_at
        ?? optional($certificate)->issue_date
        ?? $application->completed_at
        ?? now();


    /*
    |--------------------------------------------------------------------------
    | LOGO
    |--------------------------------------------------------------------------
    */

    $logoPath =
        $internship?->company_logo
        ?? $internship?->logo
        ?? null;


    if ($logoPath) {

        $logoUrl = tln_media_url($logoPath);

    }

@endphp


<div class="certificate-page">

    <div class="certificate-container">


        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="certificate-topbar">

            <div class="certificate-topbar-left">

                <div class="certificate-page-icon">
                    <i class="bi bi-award"></i>
                </div>

                <div>

                    <h1 class="certificate-page-title">
                        Internship Certificate
                    </h1>

                    <p class="certificate-page-subtitle">
                        View, print or download your official certificate
                    </p>

                </div>

            </div>


            {{-- ACTIONS --}}

            <div class="certificate-actions">

                <a
                    href="{{ route('student.internships.certificates') }}"
                    class="certificate-btn"
                >
                    <i class="bi bi-arrow-left"></i>
                    Back
                </a>


                <a
                    href="{{ route(
                        'student.internships.certificates.download',
                        ['application' => $application->id]
                    ) }}"
                    class="certificate-btn primary"
                >
                    <i class="bi bi-download"></i>
                    Download
                </a>


                <button
                    type="button"
                    class="certificate-btn primary"
                    onclick="window.print()"
                >
                    <i class="bi bi-printer"></i>
                    Print
                </button>

            </div>

        </div>


        {{-- =====================================================
             CERTIFICATE STAGE
        ====================================================== --}}

        <div class="certificate-stage">

            <div class="certificate-card">


                {{-- DECORATIVE CORNERS --}}

                <div class="certificate-corner corner-tl"></div>
                <div class="certificate-corner corner-tr"></div>
                <div class="certificate-corner corner-bl"></div>
                <div class="certificate-corner corner-br"></div>


                <div class="certificate-inner">


                    {{-- =================================================
                         BRAND / LOGO
                    ================================================== --}}

                    <div class="certificate-brand">

                        @if(!empty($logoPath))

                            <div class="certificate-logo">

                                <img
                                    src="{{ $logoUrl }}"
                                    alt="{{ $companyName }}"
                                >

                            </div>

                        @endif

                        <div class="certificate-brand-name">
                            Tech Leaders Network
                        </div>

                    </div>


                    {{-- EYEBROW --}}

                    <div class="certificate-eyebrow">
                        Official Recognition
                    </div>


                    {{-- =================================================
                         TITLE
                    ================================================== --}}

                    <h2 class="certificate-heading">
                        Certificate of Internship
                    </h2>


                    <div class="certificate-heading-decoration">
                        <span></span>
                        <i></i>
                        <span></span>
                    </div>


                    {{-- =================================================
                         STUDENT
                    ================================================== --}}

                    <p class="certificate-presented">
                        This certificate is proudly presented to
                    </p>


                    <div class="certificate-name">
                        {{ $studentName }}
                    </div>


                    <div class="certificate-name-line"></div>


                    {{-- =================================================
                         DESCRIPTION
                    ================================================== --}}

                    <div class="certificate-description">

                        This is to certify that

                        <strong>
                            {{ $studentName }}
                        </strong>

                        has successfully completed the internship
                        program and demonstrated commitment,
                        participation and professional development
                        throughout the internship period.

                    </div>


                    {{-- =================================================
                         INTERNSHIP
                    ================================================== --}}

                    <div class="certificate-program">
                        {{ $internship?->title ?? 'Internship Program' }}
                    </div>


                    <div class="certificate-company">
                        Successfully completed at
                        <strong>{{ $companyName }}</strong>
                    </div>


                    {{-- =================================================
                         INFORMATION
                    ================================================== --}}

                    <div class="certificate-info">


                        {{-- START DATE --}}

                        <div class="certificate-info-item">

                            <div class="certificate-info-label">
                                Start Date
                            </div>

                            <div class="certificate-info-value">

                                @if($startDate)

                                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}

                                @else

                                    —

                                @endif

                            </div>

                        </div>


                        {{-- COMPLETION DATE --}}

                        <div class="certificate-info-item">

                            <div class="certificate-info-label">
                                Completion Date
                            </div>

                            <div class="certificate-info-value">

                                @if($completionDate)

                                    {{ \Carbon\Carbon::parse($completionDate)->format('d M Y') }}

                                @else

                                    —

                                @endif

                            </div>

                        </div>


                        {{-- ISSUE DATE --}}

                        <div class="certificate-info-item">

                            <div class="certificate-info-label">
                                Issued On
                            </div>

                            <div class="certificate-info-value">

                                {{ \Carbon\Carbon::parse($issuedDate)->format('d M Y') }}

                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         SIGNATURES + SEAL
                    ================================================== --}}

                    <div class="certificate-bottom">


                        {{-- STUDENT --}}

                        <div class="certificate-signature">

                            <div class="certificate-signature-line"></div>

                            <div class="certificate-signature-name">
                                {{ $studentName }}
                            </div>

                            <div class="certificate-signature-label">
                                Intern
                            </div>

                        </div>


                        {{-- SEAL --}}

                        <div class="certificate-seal">

                            <div class="certificate-seal-text">
                                Internship<br>
                                Successfully<br>
                                Completed
                            </div>

                        </div>


                        {{-- ORGANIZATION --}}

                        <div class="certificate-signature">

                            <div class="certificate-signature-line"></div>

                            <div class="certificate-signature-name">
                                {{ $companyName }}
                            </div>

                            <div class="certificate-signature-label">
                                Authorized Organization
                            </div>

                        </div>

                    </div>


                    {{-- =================================================
                         CERTIFICATE NUMBER
                    ================================================== --}}

                    <div class="certificate-number">

                        Certificate No.
                        <strong>{{ $certificateNumber }}</strong>

                        &nbsp;&nbsp;•&nbsp;&nbsp;

                        Issued by
                        <strong>Tech Leaders Network</strong>

                    </div>


                </div>

            </div>

        </div>

    </div>

</div>

@endsection