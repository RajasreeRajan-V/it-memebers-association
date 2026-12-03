<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Internship Certificate</title>

    <style>

        /*
        |--------------------------------------------------------------------------
        | A4 LANDSCAPE — DOMPDF
        |--------------------------------------------------------------------------
        */

        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 297mm;
            height: 210mm;
            margin: 0;
            padding: 0;
            background: #ffffff;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #172033;

            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }


        /*
        |--------------------------------------------------------------------------
        | PAGE
        |--------------------------------------------------------------------------
        */

        .certificate-page {
            position: relative;

            width: 297mm;
            height: 210mm;

            margin: 0;
            padding: 0;

            overflow: hidden;

            background: #ffffff;

            page-break-before: avoid;
            page-break-after: avoid;
            page-break-inside: avoid;
        }


        /*
        |--------------------------------------------------------------------------
        | MAIN CERTIFICATE
        |--------------------------------------------------------------------------
        */

        .certificate {
            position: absolute;

            left: 6mm;
            top: 6mm;

            width: 285mm;
            height: 198mm;

            margin: 0;
            padding: 0;

            overflow: hidden;

            background: #ffffff;

            border: 2.5mm solid #3376F2;

            page-break-before: avoid;
            page-break-after: avoid;
            page-break-inside: avoid;
        }


        /*
        |--------------------------------------------------------------------------
        | INNER BORDER
        |--------------------------------------------------------------------------
        */

        .certificate-inner {
            position: absolute;

            left: 4mm;
            top: 4mm;

            width: 275mm;
            height: 188mm;

            overflow: hidden;

            border: 0.35mm solid #d7e3f7;

            background: #ffffff;
        }


        /*
        |--------------------------------------------------------------------------
        | TOP BLUE ACCENT
        |--------------------------------------------------------------------------
        */

        .top-accent {
            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 2.5mm;

            background: #3376F2;
        }


        /*
        |--------------------------------------------------------------------------
        | DECORATIVE CORNERS
        |--------------------------------------------------------------------------
        */

        .corner-top-left {
            position: absolute;

            top: 7mm;
            left: 7mm;

            width: 18mm;
            height: 18mm;

            border-top: 0.7mm solid #3376F2;
            border-left: 0.7mm solid #3376F2;
        }

        .corner-top-right {
            position: absolute;

            top: 7mm;
            right: 7mm;

            width: 18mm;
            height: 18mm;

            border-top: 0.7mm solid #3376F2;
            border-right: 0.7mm solid #3376F2;
        }

        .corner-bottom-left {
            position: absolute;

            bottom: 7mm;
            left: 7mm;

            width: 18mm;
            height: 18mm;

            border-bottom: 0.7mm solid #3376F2;
            border-left: 0.7mm solid #3376F2;
        }

        .corner-bottom-right {
            position: absolute;

            bottom: 7mm;
            right: 7mm;

            width: 18mm;
            height: 18mm;

            border-bottom: 0.7mm solid #3376F2;
            border-right: 0.7mm solid #3376F2;
        }


        /*
        |--------------------------------------------------------------------------
        | CENTERED CONTENT AREA
        |--------------------------------------------------------------------------
        |
        | The complete certificate content is placed inside a fixed,
        | vertically balanced area. This avoids DomPDF flex/100vh issues.
        |--------------------------------------------------------------------------
        */

        .certificate-content {
            position: absolute;

            top: 15mm;
            left: 18mm;
            right: 18mm;

            height: 158mm;

            text-align: center;

            overflow: hidden;
        }


        /*
        |--------------------------------------------------------------------------
        | LOGO
        |--------------------------------------------------------------------------
        */

        .logo-wrapper {
            width: 17mm;
            height: 17mm;

            margin: 0 auto 2mm;

            border: 0.5mm solid #e2eafa;

            background: #f5f8ff;

            text-align: center;

            overflow: hidden;
        }

        .logo-wrapper img {
            width: 100%;
            height: 100%;

            object-fit: contain;
        }


        /*
        |--------------------------------------------------------------------------
        | ORGANIZATION
        |--------------------------------------------------------------------------
        */

        .organization-name {
            margin: 0 0 2mm;

            color: #3376F2;

            font-size: 8px;
            line-height: 1.3;

            font-weight: 700;

            letter-spacing: 3.5px;

            text-transform: uppercase;

            text-align: center;
        }


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE LABEL
        |--------------------------------------------------------------------------
        */

        .certificate-label {
            margin: 0 0 1.5mm;

            color: #64748B;

            font-size: 7px;
            line-height: 1.3;

            font-weight: 700;

            letter-spacing: 2.5px;

            text-transform: uppercase;

            text-align: center;
        }


        /*
        |--------------------------------------------------------------------------
        | MAIN TITLE
        |--------------------------------------------------------------------------
        */

        .certificate-title {
            margin: 0 0 2mm;

            color: #10213f;

            font-family: Georgia, "Times New Roman", serif;

            font-size: 29px;

            line-height: 1.15;

            font-weight: 700;

            text-align: center;
        }


        /*
        |--------------------------------------------------------------------------
        | TITLE DIVIDER
        |--------------------------------------------------------------------------
        */

        .title-divider {
            width: 38mm;

            height: 0.5mm;

            margin: 0 auto 3mm;

            background: #3376F2;
        }


        /*
        |--------------------------------------------------------------------------
        | PRESENTED TEXT
        |--------------------------------------------------------------------------
        */

        .presented-text {
            margin: 0 0 1.5mm;

            color: #64748B;

            font-size: 8.5px;

            line-height: 1.5;

            text-align: center;
        }


        /*
        |--------------------------------------------------------------------------
        | STUDENT NAME
        |--------------------------------------------------------------------------
        */

        .student-name {
            margin: 0 0 1.5mm;

            color: #3376F2;

            font-family: Georgia, "Times New Roman", serif;

            font-size: 25px;

            line-height: 1.2;

            font-weight: 700;

            text-align: center;

            word-wrap: break-word;
        }


        /*
        |--------------------------------------------------------------------------
        | NAME LINE
        |--------------------------------------------------------------------------
        */

        .name-line {
            width: 65mm;

            height: 0.3mm;

            margin: 0 auto 3.5mm;

            background: #b9c8dc;
        }


        /*
        |--------------------------------------------------------------------------
        | DESCRIPTION
        |--------------------------------------------------------------------------
        */

        .description {
            width: 82%;

            margin: 0 auto;

            color: #334155;

            font-size: 8.5px;

            line-height: 1.65;

            text-align: center;
        }

        .description strong {
            color: #172033;

            font-weight: 700;
        }


        /*
        |--------------------------------------------------------------------------
        | DATE INFORMATION
        |--------------------------------------------------------------------------
        */

        .meta-table {
            width: 64%;

            margin: 3.5mm auto 0;

            border-collapse: collapse;

            table-layout: fixed;
        }

        .meta-table td {
            width: 33.33%;

            padding: 0 5mm;

            text-align: center;

            vertical-align: top;

            border-left: 0.3mm solid #dce4ef;
        }

        .meta-table td:first-child {
            border-left: none;
        }

        .meta-label {
            margin-bottom: 1mm;

            color: #64748B;

            font-size: 6px;

            line-height: 1.3;

            font-weight: 700;

            letter-spacing: 1.2px;

            text-transform: uppercase;
        }

        .meta-value {
            color: #172033;

            font-size: 8.5px;

            line-height: 1.4;

            font-weight: 700;
        }


        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .footer-table {
            width: 88%;

            margin: 4mm auto 0;

            border-collapse: collapse;

            table-layout: fixed;
        }

        .footer-table td {
            width: 33.33%;

            text-align: center;

            vertical-align: bottom;
        }


        /*
        |--------------------------------------------------------------------------
        | SIGNATURE AREA
        |--------------------------------------------------------------------------
        */

        .signature-area {
            height: 16mm;

            vertical-align: bottom;
        }

        .signature-name {
            height: 6mm;

            color: #172033;

            font-family: "DejaVu Serif", Georgia, serif;

            font-size: 12px;

            line-height: 1.2;

            font-style: italic;

            font-weight: 700;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }

        .signature-line {
            width: 38mm;

            margin: 0 auto 1.2mm;

            border-top: 0.3mm solid #94A3B8;
        }

        .signature-label {
            color: #64748B;

            font-size: 5.8px;

            line-height: 1.3;

            font-weight: 700;

            letter-spacing: 0.8px;

            text-transform: uppercase;
        }


        /*
        |--------------------------------------------------------------------------
        | CENTER SEAL
        |--------------------------------------------------------------------------
        */

        .seal {
            position: relative;

            width: 22mm;
            height: 22mm;

            margin: 0 auto;

            border: 0.6mm solid #3376F2;

            border-radius: 50%;

            text-align: center;

            background: #ffffff;
        }

        .seal-inner {
            position: absolute;

            top: 1.7mm;
            left: 1.7mm;

            width: 17.6mm;
            height: 17.6mm;

            border: 0.3mm dashed #3376F2;

            border-radius: 50%;
        }

        .seal-content {
            position: absolute;

            top: 6.1mm;
            left: 0;

            width: 100%;

            color: #3376F2;

            font-size: 5px;

            line-height: 1.4;

            font-weight: 700;

            text-transform: uppercase;

            text-align: center;
        }

        .seal-star {
            margin-bottom: 0.7mm;

            font-size: 7px;

            line-height: 1;
        }


        /*
        |--------------------------------------------------------------------------
        | CERTIFICATE NUMBER
        |--------------------------------------------------------------------------
        */

        .certificate-number {
            margin-top: 2.5mm;

            color: #64748B;

            font-size: 5.8px;

            line-height: 1.4;

            letter-spacing: 0.3px;

            text-align: center;
        }

        .certificate-number strong {
            color: #172033;

            font-weight: 700;
        }


        /*
        |--------------------------------------------------------------------------
        | BOTTOM BRAND
        |--------------------------------------------------------------------------
        */

        .bottom-brand {
            position: absolute;

            left: 0;
            right: 0;

            bottom: 2.5mm;

            color: #94A3B8;

            font-size: 5px;

            line-height: 1.3;

            letter-spacing: 1.5px;

            text-align: center;

            text-transform: uppercase;
        }


        /*
        |--------------------------------------------------------------------------
        | DOMPDF PAGE BREAK PROTECTION
        |--------------------------------------------------------------------------
        */

        .certificate,
        .certificate-inner,
        .certificate-content,
        .meta-table,
        .footer-table {
            page-break-before: avoid;
            page-break-after: avoid;
            page-break-inside: avoid;
        }

    </style>
</head>


<body>

@php

    /*
    |--------------------------------------------------------------------------
    | APPLICATION DATA
    |--------------------------------------------------------------------------
    */

    $student = $application->student
        ?? $application->user
        ?? null;

    $internship = $application->internship
        ?? null;

    $certificate = $application->certificate
        ?? null;


    /*
    |--------------------------------------------------------------------------
    | STUDENT
    |--------------------------------------------------------------------------
    */

    $studentName = $student?->name
        ?? 'Student';


    /*
    |--------------------------------------------------------------------------
    | INTERNSHIP
    |--------------------------------------------------------------------------
    */

    $internshipTitle = $internship?->title
        ?? $internship?->name
        ?? 'Internship Program';


    /*
    |--------------------------------------------------------------------------
    | COMPANY / ORGANIZATION
    |--------------------------------------------------------------------------
    */

    $companyName = $internship?->company_name
        ?? $internship?->company
        ?? $internship?->employer_name
        ?? $internship?->employer?->company_name
        ?? $internship?->employer?->name
        ?? 'Organization';


    /*
    |--------------------------------------------------------------------------
    | DATES
    |--------------------------------------------------------------------------
    */

    $startDate = $application->selected_at
        ?? $application->start_date
        ?? null;

    $completionDate = $application->completed_at
        ?? $application->end_date
        ?? null;


    /*
    |--------------------------------------------------------------------------
    | CERTIFICATE NUMBER
    |--------------------------------------------------------------------------
    */

    $certificateNumber = $certificate?->certificate_number
        ?? $certificate?->certificate_no
        ?? ('CERT-' . str_pad(
            $application->id,
            6,
            '0',
            STR_PAD_LEFT
        ));


    /*
    |--------------------------------------------------------------------------
    | ISSUE DATE
    |--------------------------------------------------------------------------
    */

    $issueDate = $certificate?->issued_at
        ?? $certificate?->issue_date
        ?? $application->completed_at
        ?? now();


    /*
    |--------------------------------------------------------------------------
    | LOGO
    |--------------------------------------------------------------------------
    */

    $logoPath = $internship?->company_logo
        ?? $internship?->logo
        ?? null;

@endphp


<div class="certificate-page">

    <div class="certificate">

        <div class="certificate-inner">

            {{-- TOP ACCENT --}}
            <div class="top-accent"></div>


            {{-- DECORATIVE CORNERS --}}
            <div class="corner-top-left"></div>
            <div class="corner-top-right"></div>

            <div class="corner-bottom-left"></div>
            <div class="corner-bottom-right"></div>


            {{-- =========================================================
                 CENTERED CERTIFICATE CONTENT
            ========================================================== --}}

            <div class="certificate-content">


                {{-- =====================================================
                     COMPANY LOGO
                ====================================================== --}}

                @if($logoPath)

                    @php

                        $logoUrl = tln_media_url($logoPath);

                    @endphp

                    <div class="logo-wrapper">

                        <img
                            src="{{ $logoUrl }}"
                            alt="{{ $companyName }}"
                        >

                    </div>

                @endif


                {{-- =====================================================
                     ORGANIZATION
                ====================================================== --}}

                <div class="organization-name">
                    TECH LEADERS NETWORK
                </div>


                {{-- =====================================================
                     LABEL
                ====================================================== --}}

                <div class="certificate-label">
                    Certificate of Completion
                </div>


                {{-- =====================================================
                     MAIN TITLE
                ====================================================== --}}

                <div class="certificate-title">
                    Internship Certificate
                </div>


                {{-- DIVIDER --}}

                <div class="title-divider"></div>


                {{-- =====================================================
                     PRESENTED TO
                ====================================================== --}}

                <div class="presented-text">
                    This certificate is proudly presented to
                </div>


                {{-- =====================================================
                     STUDENT NAME
                ====================================================== --}}

                <div class="student-name">
                    {{ $studentName }}
                </div>


                <div class="name-line"></div>


                {{-- =====================================================
                     DESCRIPTION
                ====================================================== --}}

                <div class="description">

                    This is to certify that

                    <strong>
                        {{ $studentName }}
                    </strong>

                    has successfully completed the

                    <strong>
                        {{ $internshipTitle }}
                    </strong>

                    internship program with

                    <strong>
                        {{ $companyName }}
                    </strong>,

                    demonstrating the required participation,
                    commitment and professional performance
                    throughout the internship period.

                </div>


                {{-- =====================================================
                     DATE INFORMATION
                ====================================================== --}}

                <table class="meta-table">

                    <tr>

                        {{-- START DATE --}}

                        <td>

                            <div class="meta-label">
                                Start Date
                            </div>

                            <div class="meta-value">

                                @if($startDate)

                                    {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}

                                @else

                                    —

                                @endif

                            </div>

                        </td>


                        {{-- COMPLETION DATE --}}

                        <td>

                            <div class="meta-label">
                                Completion Date
                            </div>

                            <div class="meta-value">

                                @if($completionDate)

                                    {{ \Carbon\Carbon::parse($completionDate)->format('d M Y') }}

                                @else

                                    —

                                @endif

                            </div>

                        </td>


                        {{-- ISSUE DATE --}}

                        <td>

                            <div class="meta-label">
                                Issued On
                            </div>

                            <div class="meta-value">

                                {{ \Carbon\Carbon::parse($issueDate)->format('d M Y') }}

                            </div>

                        </td>

                    </tr>

                </table>


                {{-- =====================================================
                     SIGNATURE + SEAL SECTION
                ====================================================== --}}

                <table class="footer-table">

                    <tr>


                        {{-- =================================================
                             STUDENT
                        ================================================== --}}

                        <td>

                            <div class="signature-area"></div>

                            <div class="signature-line"></div>

                            <div class="signature-label">
                                Student
                            </div>

                        </td>


                        {{-- =================================================
                             CENTER SEAL
                        ================================================== --}}

                        <td>

                            <div class="seal">

                                <div class="seal-inner"></div>

                                <div class="seal-content">

                                    <div class="seal-star">
                                        ★
                                    </div>

                                    Internship<br>
                                    Completed

                                </div>

                            </div>

                        </td>


                        {{-- =================================================
                             ORGANIZATION
                        ================================================== --}}

                        <td>

                            <div class="signature-area">

                                <div class="signature-name">
                                    {{ $companyName }}
                                </div>

                            </div>

                            <div class="signature-line"></div>

                            <div class="signature-label">
                                Authorized Organization
                            </div>

                        </td>

                    </tr>

                </table>


                {{-- =====================================================
                     CERTIFICATE NUMBER
                ====================================================== --}}

                <div class="certificate-number">

                    Certificate No:

                    <strong>
                        {{ $certificateNumber }}
                    </strong>

                </div>


            </div>


            {{-- =========================================================
                 BOTTOM BRAND
            ========================================================== --}}

            <div class="bottom-brand">
                Tech Leaders Network
                &nbsp; • &nbsp;
                Internship Certification
            </div>

        </div>

    </div>

</div>

</body>

</html>