<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate – {{ $webinar->title }}</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            background: #ffffff;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            color: #0f172a;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .certificate {
            position: relative;
            width: 297mm;
            height: 210mm;
            background: #ffffff;
            overflow: hidden;
            page-break-inside: avoid;
            page-break-before: avoid;
            page-break-after: avoid;
        }

        /* =====================================================
           LUXURY BLACK BORDER SYSTEM (100% SYMMETRICAL)
        ====================================================== */

        /* Outer Solid Frame */
        .frame-outer {
            position: absolute;
            top: 8mm;
            left: 8mm;
            right: 8mm;
            bottom: 8mm;
            border: 3.2mm solid #0f172a;
        }

        /* Inner Accent Frame */
        .frame-inner {
            position: absolute;
            top: 13.5mm;
            left: 13.5mm;
            right: 13.5mm;
            bottom: 13.5mm;
            border: 0.8mm solid #0f172a;
        }

        /* Delicate Inset Hairline */
        .frame-hairline {
            position: absolute;
            top: 15.8mm;
            left: 15.8mm;
            right: 15.8mm;
            bottom: 15.8mm;
            border: 0.25mm solid #cbd5e1;
        }

        /* Corner Architectural Ornaments */
        .corner-ornament {
            position: absolute;
            width: 6mm;
            height: 6mm;
            line-height: 6mm;
            text-align: center;
            color: #0f172a;
            font-size: 10px;
        }

        .co-tl { top: 17mm; left: 17mm; }
        .co-tr { top: 17mm; right: 17mm; }
        .co-bl { bottom: 17mm; left: 17mm; }
        .co-br { bottom: 17mm; right: 17mm; }

        /* =====================================================
           CENTERED CERTIFICATE BODY
        ====================================================== */

        .content {
            position: absolute;
            top: 23mm;
            left: 24mm;
            right: 24mm;
            text-align: center;
        }

        /* Brand / Eyebrow Header */
        .cert-crest {
            margin: 0 auto 3mm;
            text-align: center;
        }

        .cert-org-name {
            color: #475569;
            font-size: 9.5px;
            font-weight: bold;
            letter-spacing: 5px;
            text-indent: 5px;
            text-transform: uppercase;
        }

        .cert-credential-tag {
            margin-top: 1.5mm;
            color: #64748b;
            font-size: 7.5px;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-indent: 2.5px;
            text-transform: uppercase;
        }

        /* Main Heading */
        .certificate-title {
            margin: 3mm 0 0;
            color: #0f172a;
            font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif;
            font-size: 40px;
            font-weight: bold;
            letter-spacing: 8px;
            text-indent: 8px;
            line-height: 1;
            text-align: center;
        }

        .certificate-subtitle {
            margin-top: 2.5mm;
            color: #334155;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 5px;
            text-indent: 5px;
            text-transform: uppercase;
            text-align: center;
        }

        /* Symmetrical Ornamental Divider */
        .cert-divider {
            width: 85mm;
            margin: 4.5mm auto;
            text-align: center;
            line-height: 0;
        }

        .cert-divider table {
            width: 100%;
            border-collapse: collapse;
        }

        .cert-divider td {
            vertical-align: middle;
        }

        .cert-divider .d-line {
            height: 1px;
            border-top: 0.35mm solid #0f172a;
        }

        .cert-divider .d-star {
            width: 6mm;
            color: #0f172a;
            font-size: 8px;
            line-height: 1;
            text-align: center;
        }

        .cert-divider .d-gem {
            width: 8mm;
            color: #0f172a;
            font-size: 10px;
            line-height: 1;
            text-align: center;
        }

        /* Presentation Prompt */
        .cert-presented {
            margin: 0 0 3.5mm;
            color: #64748b;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 3px;
            text-indent: 3px;
            text-transform: uppercase;
            text-align: center;
        }

        /* Recipient Name */
        .student-name-wrap {
            margin: 0 auto;
            text-align: center;
        }

        .student-name {
            display: inline-block;
            min-width: 125mm;
            max-width: 215mm;
            margin: 0 auto;
            padding: 0 16mm 2.5mm;
            color: #0f172a;
            font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif;
            font-size: 33px;
            font-style: italic;
            font-weight: normal;
            line-height: 1.2;
            text-align: center;
            border-bottom: 0.6mm solid #0f172a;
        }

        /* Completion & Event Details */
        .cert-lead {
            margin-top: 5mm;
            color: #475569;
            font-size: 10px;
            letter-spacing: 0.8px;
            text-align: center;
        }

        .program-label {
            margin-top: 2.5mm;
            color: #0f172a;
            font-family: 'DejaVu Serif', Georgia, 'Times New Roman', serif;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-indent: 1.5px;
            text-transform: uppercase;
            text-align: center;
        }

        .cert-narrative {
            width: 185mm;
            max-width: 100%;
            margin: 3.5mm auto 0;
            color: #475569;
            font-size: 10px;
            line-height: 1.65;
            text-align: center;
        }

        .cert-narrative strong {
            color: #0f172a;
        }

        /* =====================================================
           FOOTER (Date | Certified Seal | Authorized Signature)
        ====================================================== */

        .footer-wrap {
            position: absolute;
            left: 24mm;
            right: 24mm;
            bottom: 20mm;
            text-align: center;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .footer-cell {
            vertical-align: bottom;
            text-align: center;
            padding: 0 4mm;
        }

        .footer-cell.side {
            width: 35%;
        }

        .footer-cell.center {
            width: 30%;
        }

        .footer-value {
            padding-bottom: 2mm;
            color: #0f172a;
            font-family: 'DejaVu Serif', Georgia, serif;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-align: center;
        }

        .footer-value.signature {
            font-style: italic;
            font-size: 13px;
        }

        .footer-line {
            border-top: 0.45mm solid #0f172a;
            width: 58mm;
            margin: 0 auto;
            padding-top: 2mm;
            color: #64748b;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 2px;
            text-indent: 2px;
            text-transform: uppercase;
            text-align: center;
        }

        /* Certified Official Seal */
        .seal-outer {
            width: 25mm;
            height: 25mm;
            margin: 0 auto;
            border-radius: 50%;
            background: #ffffff;
            border: 0.8mm solid #0f172a;
            padding: 1mm;
        }

        .seal-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: #ffffff;
            border: 0.35mm dashed #0f172a;
            text-align: center;
            padding-top: 2.8mm;
        }

        .seal-star {
            color: #0f172a;
            font-size: 11px;
            line-height: 1;
        }

        .seal-text {
            margin-top: 0.8mm;
            color: #0f172a;
            font-size: 6px;
            font-weight: bold;
            letter-spacing: 1.4px;
            text-indent: 1.4px;
            text-transform: uppercase;
            text-align: center;
        }

        .seal-text.sub {
            margin-top: 0.3mm;
            color: #475569;
            font-size: 5px;
            font-weight: bold;
            letter-spacing: 1px;
            text-indent: 1px;
            text-transform: uppercase;
            text-align: center;
        }

        /* Certificate Verification ID Bottom Bar */
        .verification-bar {
            margin-top: 3.5mm;
            text-align: center;
            color: #94a3b8;
            font-size: 7.5px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-indent: 1.5px;
            text-transform: uppercase;
        }

        /* =====================================================
           PRINT SAFETY
        ====================================================== */

        .certificate,
        .content,
        .footer-wrap {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

<div class="certificate">

    {{-- Symmetrical Triple Black Border System --}}
    <div class="frame-outer"></div>
    <div class="frame-inner"></div>
    <div class="frame-hairline"></div>

    {{-- Corner Geometric Accents --}}
    <div class="corner-ornament co-tl">&#9670;</div>
    <div class="corner-ornament co-tr">&#9670;</div>
    <div class="corner-ornament co-bl">&#9670;</div>
    <div class="corner-ornament co-br">&#9670;</div>

    {{-- Main Centered Certificate Body --}}
    <div class="content">

        {{-- Institution Header --}}
        <div class="cert-crest">
            <div class="cert-org-name">Tech Leaders Network</div>
            <div class="cert-credential-tag">Professional Accreditation &bull; Verified Attestation</div>
        </div>

        {{-- Certificate Title --}}
        <h1 class="certificate-title">
            CERTIFICATE
        </h1>

        <div class="certificate-subtitle">
            OF PARTICIPATION &amp; EXCELLENCE
        </div>

        {{-- Symmetrical Ornamental Divider --}}
        <div class="cert-divider">
            <table>
                <tr>
                    <td class="d-line"></td>
                    <td class="d-star">&#9733;</td>
                    <td class="d-gem">&#9670;</td>
                    <td class="d-star">&#9733;</td>
                    <td class="d-line"></td>
                </tr>
            </table>
        </div>

        {{-- Presentation Lead --}}
        <div class="cert-presented">
            This is proudly conferred upon
        </div>

        {{-- Recipient Name --}}
        <div class="student-name-wrap">
            <div class="student-name">
                {{ ucwords($student->name) }}
            </div>
        </div>

        {{-- Completion Description --}}
        <div class="cert-lead">
            for actively participating in and successfully completing the technical masterclass on
        </div>

        <div class="program-label">
            {{ strtoupper($webinar->title) }}
        </div>

        <div class="cert-narrative">
            A comprehensive professional session on <strong>{{ $webinar->type ?? 'Technical Webinar' }}</strong> conducted by
            <strong>{{ $webinar->mentor->name ?? 'Distinguished Industry Specialist' }}</strong> on
            <strong>{{ $date }}</strong> through Tech Leaders Network, demonstrating dedication to continuous professional development, innovation, and technical skill mastery.
        </div>

    </div>

    {{-- Official Centered Certificate Footer --}}
    <div class="footer-wrap">

        <table class="footer-table">
            <tr>
                {{-- Date of Issue --}}
                <td class="footer-cell side">
                    <div class="footer-value">
                        {{ $date }}
                    </div>
                    <div class="footer-line">
                        Date of Issue
                    </div>
                </td>

                {{-- Certified Official Seal --}}
                <td class="footer-cell center">
                    <div class="seal-outer">
                        <div class="seal-inner">
                            <div class="seal-star">&#9733;</div>
                            <div class="seal-text">Certified</div>
                            <div class="seal-text sub">Authentic</div>
                        </div>
                    </div>
                </td>

                {{-- Authorized Signatory --}}
                <td class="footer-cell side">
                    <div class="footer-value signature">
                        {{ $webinar->mentor->name ?? 'Program Instructor' }}
                    </div>
                    <div class="footer-line">
                        Authorized Signature
                    </div>
                </td>
            </tr>
        </table>

        {{-- Verification Bar --}}
        <div class="verification-bar">
            Certificate ID: WB{{ $webinar->id }}-{{ $student->id }} &bull; Authenticity Verified &bull; Tech Leaders Network
        </div>

    </div>

</div>

</body>
</html>
