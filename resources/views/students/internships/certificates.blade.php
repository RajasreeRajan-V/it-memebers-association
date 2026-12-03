@extends('layouts.app')

@section('title', 'My Certificates')

@section('content')

<style>
    :root {
        --cert-primary: #3376F2;
        --cert-primary-dark: #245ED1;
        --cert-bg: #f7f9fc;
        --cert-card: #ffffff;
        --cert-text: #172033;
        --cert-muted: #64748b;
        --cert-border: #e2e8f0;
        --cert-success: #16a34a;
        --cert-success-bg: #ecfdf3;
    }

    body {
        background: var(--cert-bg);
    }

    .certificates-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 35px 20px 60px;
    }

    .page-header {
        margin-bottom: 28px;
    }

    .page-header h1 {
        margin: 0 0 8px;
        font-size: 30px;
        font-weight: 700;
        color: var(--cert-text);
    }

    .page-header p {
        margin: 0;
        color: var(--cert-muted);
        font-size: 15px;
    }

    .certificate-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px;
    }

    .certificate-card {
        background: var(--cert-card);
        border: 1px solid var(--cert-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 18px rgba(15, 23, 42, 0.05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .certificate-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
    }

    .certificate-top {
        padding: 22px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        border-bottom: 1px solid var(--cert-border);
    }

    .certificate-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
        border-radius: 14px;
        background: #eef4ff;
        color: var(--cert-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .certificate-title {
        flex: 1;
        min-width: 0;
    }

    .certificate-title h2 {
        margin: 0 0 7px;
        color: var(--cert-text);
        font-size: 18px;
        font-weight: 700;
        line-height: 1.35;
    }

    .certificate-title p {
        margin: 0;
        color: var(--cert-muted);
        font-size: 14px;
    }

    .completed-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--cert-success-bg);
        color: var(--cert-success);
        font-size: 12px;
        font-weight: 700;
    }

    .certificate-details {
        padding: 20px 22px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 9px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .detail-row:last-child {
        border-bottom: 0;
    }

    .detail-label {
        color: var(--cert-muted);
        font-size: 13px;
    }

    .detail-value {
        color: var(--cert-text);
        font-size: 13px;
        font-weight: 600;
        text-align: right;
    }

    .certificate-actions {
        padding: 17px 22px;
        background: #fafbfe;
        border-top: 1px solid var(--cert-border);
        display: flex;
        gap: 10px;
    }

    .btn {
        flex: 1;
        min-height: 42px;
        padding: 10px 14px;
        border-radius: 9px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-primary {
        background: var(--cert-primary);
        color: #fff;
    }

    .btn-primary:hover {
        background: var(--cert-primary-dark);
        color: #fff;
    }

    .btn-outline {
        background: #fff;
        color: var(--cert-primary);
        border: 1px solid #cbd5e1;
    }

    .btn-outline:hover {
        border-color: var(--cert-primary);
        background: #eef4ff;
        color: var(--cert-primary-dark);
    }

    .empty-state {
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: 16px;
        padding: 65px 25px;
        text-align: center;
    }

    .empty-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: #eef4ff;
        color: var(--cert-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .empty-state h3 {
        margin: 0 0 8px;
        color: var(--cert-text);
        font-size: 20px;
    }

    .empty-state p {
        margin: 0 auto 22px;
        max-width: 500px;
        color: var(--cert-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .pagination-wrapper {
        margin-top: 30px;
    }

    @media (max-width: 850px) {
        .certificate-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .certificates-page {
            padding: 25px 14px 45px;
        }

        .page-header h1 {
            font-size: 25px;
        }

        .certificate-top {
            padding: 18px;
        }

        .certificate-details {
            padding: 16px 18px;
        }

        .certificate-actions {
            padding: 14px 18px;
            flex-direction: column;
        }

        .detail-row {
            flex-direction: column;
            gap: 4px;
        }

        .detail-value {
            text-align: left;
        }
    }
</style>

<div class="certificates-page">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h1>My Certificates</h1>

        <p>
            View and download certificates for your completed internships.
        </p>
    </div>


    {{-- CERTIFICATES --}}
    @if($applications->count())

        <div class="certificate-grid">

            @foreach($applications as $application)

                @php

                    $certificate = $application->certificate;
                    $internship = $application->internship;

                    $certificateNumber =
                        $certificate?->certificate_number
                        ?? $certificate?->certificate_no
                        ?? 'N/A';

                    $issuedDate =
                        $certificate?->issued_at
                        ?? $certificate?->issue_date;

                    $duration =
                        $internship?->duration ?? null;

                @endphp


                <div class="certificate-card">

                    {{-- TOP --}}
                    <div class="certificate-top">

                        <div class="certificate-icon">
                            <i class="fas fa-certificate"></i>
                        </div>


                        <div class="certificate-title">

                            <h2>
                                {{ $internship?->title ?? 'Internship Certificate' }}
                            </h2>


                            @if($internship?->employer)

                                <p>
                                    {{ $internship->employer?->displayCompanyName('Employer') ?? 'Employer' }}
                                </p>

                            @endif


                            <span class="completed-badge">

                                <i class="fas fa-check-circle"></i>

                                Completed

                            </span>

                        </div>

                    </div>


                    {{-- DETAILS --}}
                    <div class="certificate-details">

                        <div class="detail-row">

                            <span class="detail-label">
                                Certificate No.
                            </span>

                            <span class="detail-value">
                                {{ $certificateNumber }}
                            </span>

                        </div>


                        @if($issuedDate)

                            <div class="detail-row">

                                <span class="detail-label">
                                    Issued Date
                                </span>

                                <span class="detail-value">
                                    {{ \Carbon\Carbon::parse($issuedDate)->format('d M Y') }}
                                </span>

                            </div>

                        @endif


                        @if($duration)

                            <div class="detail-row">

                                <span class="detail-label">
                                    Duration
                                </span>

                                <span class="detail-value">
                                    {{ $duration }}
                                </span>

                            </div>

                        @endif


                        @if($internship?->work_mode)

                            <div class="detail-row">

                                <span class="detail-label">
                                    Work Mode
                                </span>

                                <span class="detail-value">
                                    {{ ucfirst(str_replace('_', ' ', $internship->work_mode)) }}
                                </span>

                            </div>

                        @endif

                    </div>


                    {{-- ACTIONS --}}
                    <div class="certificate-actions">

                        <a
                            href="{{ route('student.internships.certificates.show', $application) }}"
                            class="btn btn-primary"
                        >
                            <i class="fas fa-eye"></i>

                            View Certificate

                        </a>


                        <a
                            href="{{ route('student.internships.certificates.download', $application) }}"
                            class="btn btn-outline"
                        >
                            <i class="fas fa-download"></i>

                            Download PDF

                        </a>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- PAGINATION --}}
        @if($applications->hasPages())

            <div class="pagination-wrapper">

                {{ $applications->links() }}

            </div>

        @endif


    @else

        {{-- EMPTY STATE --}}
        <div class="empty-state">

            <div class="empty-icon">
                <i class="fas fa-certificate"></i>
            </div>


            <h3>
                No Certificates Yet
            </h3>


            <p>
                You don't have any internship certificates yet.
                Once you complete an internship and your employer issues
                your certificate, it will appear here.
            </p>


            <a
                href="{{ route('student.internships.index') }}"
                class="btn btn-primary"
                style="display:inline-flex; width:auto; padding-left:22px; padding-right:22px;"
            >

                <i class="fas fa-briefcase"></i>

                Browse Internships

            </a>

        </div>

    @endif

</div>

@endsection