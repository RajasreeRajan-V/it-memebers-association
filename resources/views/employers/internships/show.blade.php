@extends('layouts.app')

@section('title', $internship->title . ' - Internship Details')

@section('content')

<style>
    :root {
        --internship-blue: #3376F2;
        --internship-blue-dark: #245ED1;
        --internship-blue-light: #EEF4FF;

        --internship-bg: #F6F8FC;
        --internship-card: #FFFFFF;

        --internship-heading: #0F172A;
        --internship-text: #172033;
        --internship-muted: #64748B;

        --internship-border: #E5EAF1;

        --internship-green: #16A34A;
        --internship-green-bg: #ECFDF3;

        --internship-orange: #D97706;
        --internship-orange-bg: #FFF7ED;

        --internship-purple: #7C3AED;
        --internship-purple-bg: #F5F3FF;

        --internship-red: #DC2626;
        --internship-red-bg: #FEF2F2;

        --internship-radius: 18px;
    }

    * {
        box-sizing: border-box;
    }

    body {
        background: var(--internship-bg);
    }

    /* =====================================================
       PAGE
    ====================================================== */

    .internship-detail-page {
        min-height: calc(100vh - 70px);
        background: var(--internship-bg);
        padding: 32px 0 70px;
    }

    .internship-detail-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* =====================================================
       TOP HEADER
    ====================================================== */

    .internship-header {
        background: #ffffff;
        border: 1px solid var(--internship-border);
        border-radius: 20px;
        padding: 28px 30px;
        margin-bottom: 22px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.035);
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        font-size: 12.5px;
    }

    .breadcrumb a {
        color: var(--internship-blue);
        text-decoration: none;
        font-weight: 650;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb-separator {
        color: #94A3B8;
    }

    .breadcrumb-current {
        color: var(--internship-muted);
    }

    .header-main {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 30px;
    }

    .header-content {
        flex: 1;
        min-width: 0;
    }

    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 10px;
        border-radius: 8px;
        background: var(--internship-blue-light);
        color: var(--internship-blue);
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 10px;
    }

    .eyebrow-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--internship-blue);
    }

    .internship-header h1 {
        margin: 0 0 9px;
        color: var(--internship-heading);
        font-size: 29px;
        line-height: 1.25;
        font-weight: 750;
        letter-spacing: -.6px;
    }

    .header-subtitle {
        color: var(--internship-muted);
        font-size: 13.5px;
        line-height: 1.6;
        margin: 0;
        max-width: 720px;
    }

    /* =====================================================
       STATUS
    ====================================================== */

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 11px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 800;
        margin-top: 13px;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
    }

    .status-active {
        background: var(--internship-green-bg);
        color: #15803D;
        border: 1px solid #BBF7D0;
    }

    .status-active .status-dot {
        background: #22C55E;
    }

    .status-inactive {
        background: #F1F5F9;
        color: #64748B;
        border: 1px solid #E2E8F0;
    }

    .status-inactive .status-dot {
        background: #94A3B8;
    }

    .status-pending {
        background: var(--internship-orange-bg);
        color: #B45309;
        border: 1px solid #FED7AA;
    }

    .status-pending .status-dot {
        background: #F59E0B;
    }

    /* =====================================================
       ACTIONS
    ====================================================== */

    .header-actions {
        display: flex;
        gap: 8px;
        flex-shrink: 0;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 38px;
        padding: 9px 14px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        border: 1px solid transparent;
        transition: all .18s ease;
        white-space: nowrap;
    }

    .btn-edit {
        background: #ffffff;
        color: #334155;
        border-color: #D7DFE9;
    }

    .btn-edit:hover {
        background: #F8FAFC;
        border-color: #CBD5E1;
    }

    .btn-danger {
        background: #ffffff;
        color: var(--internship-red);
        border-color: #FECACA;
    }

    .btn-danger:hover {
        background: var(--internship-red-bg);
        border-color: #FCA5A5;
    }

    .btn-primary {
        background: var(--internship-blue);
        color: #ffffff;
        border-color: var(--internship-blue);
    }

    .btn-primary:hover {
        background: var(--internship-blue-dark);
    }

    /* =====================================================
       SUCCESS ALERT
    ====================================================== */

    .success-alert {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 13px 16px;
        margin-bottom: 22px;
        border-radius: 12px;
        background: var(--internship-green-bg);
        border: 1px solid #BBF7D0;
        color: #166534;
        font-size: 13px;
        font-weight: 600;
    }

    .success-icon {
        width: 28px;
        height: 28px;
        min-width: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #DCFCE7;
        font-size: 14px;
    }

    /* =====================================================
       MAIN LAYOUT
    ====================================================== */

    .detail-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 300px;
        gap: 20px;
        align-items: start;
    }

    .main-column {
        min-width: 0;
    }

    .side-column {
        min-width: 0;
    }

    /* =====================================================
       CARD
    ====================================================== */

    .detail-card {
        background: var(--internship-card);
        border: 1px solid var(--internship-border);
        border-radius: var(--internship-radius);
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.025);
        overflow: hidden;
    }

    .card-section {
        padding: 24px;
        border-bottom: 1px solid #EEF2F6;
    }

    .card-section:last-child {
        border-bottom: 0;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .section-icon {
        width: 34px;
        height: 34px;
        min-width: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: var(--internship-blue-light);
        color: var(--internship-blue);
        font-size: 15px;
        font-weight: 800;
    }

    .section-title h2 {
        margin: 0;
        color: var(--internship-heading);
        font-size: 16px;
        font-weight: 750;
    }

    .section-title p {
        margin: 2px 0 0;
        color: var(--internship-muted);
        font-size: 11px;
    }

    /* =====================================================
       INFORMATION GRID
    ====================================================== */

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1px;
        background: var(--internship-border);
        border: 1px solid var(--internship-border);
        border-radius: 13px;
        overflow: hidden;
    }

    .info-item {
        background: #ffffff;
        padding: 15px 16px;
        min-width: 0;
    }

    .info-label {
        display: block;
        margin-bottom: 6px;
        color: #94A3B8;
        font-size: 10px;
        line-height: 1.2;
        text-transform: uppercase;
        letter-spacing: .45px;
        font-weight: 800;
    }

    .info-value {
        display: block;
        color: var(--internship-heading);
        font-size: 13px;
        line-height: 1.5;
        font-weight: 600;
        word-break: break-word;
    }

    .info-value.muted {
        color: #94A3B8;
        font-weight: 500;
    }

    /* =====================================================
       SKILLS
    ====================================================== */

    .skills-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .skill-tag {
        display: inline-flex;
        align-items: center;
        padding: 7px 11px;
        border-radius: 8px;
        background: var(--internship-blue-light);
        border: 1px solid #DCE8FF;
        color: #285BC7;
        font-size: 11px;
        font-weight: 700;
    }

    /* =====================================================
       DESCRIPTION
    ====================================================== */

    .description {
        margin: 0;
        color: #475569;
        font-size: 13px;
        line-height: 1.85;
        white-space: pre-line;
    }

    .empty-description {
        color: #94A3B8;
        font-size: 13px;
        font-style: italic;
    }

    /* =====================================================
       SIDEBAR
    ====================================================== */

    .side-card {
        background: #ffffff;
        border: 1px solid var(--internship-border);
        border-radius: var(--internship-radius);
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.025);
        margin-bottom: 16px;
    }

    .side-card-header {
        padding: 18px 18px 14px;
        border-bottom: 1px solid #EEF2F6;
    }

    .side-card-header h3 {
        margin: 0;
        color: var(--internship-heading);
        font-size: 14px;
        font-weight: 750;
    }

    .side-card-header p {
        margin: 4px 0 0;
        color: var(--internship-muted);
        font-size: 11px;
    }

    .side-card-body {
        padding: 16px 18px;
    }

    .summary-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 11px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .summary-item:first-child {
        padding-top: 0;
    }

    .summary-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .summary-icon {
        width: 31px;
        height: 31px;
        min-width: 31px;
        border-radius: 8px;
        background: #F8FAFC;
        color: var(--internship-blue);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
    }

    .summary-content {
        min-width: 0;
    }

    .summary-label {
        display: block;
        color: #94A3B8;
        font-size: 9.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 3px;
    }

    .summary-value {
        display: block;
        color: var(--internship-heading);
        font-size: 12px;
        line-height: 1.5;
        font-weight: 650;
        word-break: break-word;
    }

    /* =====================================================
       FOOTER
    ====================================================== */

    .posted-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 17px 24px;
        background: #FAFBFD;
        border-top: 1px solid #EEF2F6;
        color: #94A3B8;
        font-size: 11px;
    }

    .posted-info strong {
        color: #64748B;
        font-weight: 650;
    }

    /* =====================================================
       QUICK ACTION
    ====================================================== */

    .manage-card {
        padding: 18px;
        background: linear-gradient(
            145deg,
            #EEF4FF 0%,
            #F8FAFF 100%
        );
        border: 1px solid #DCE8FF;
        border-radius: var(--internship-radius);
        margin-bottom: 16px;
    }

    .manage-card h3 {
        margin: 0 0 6px;
        color: var(--internship-heading);
        font-size: 14px;
        font-weight: 750;
    }

    .manage-card p {
        margin: 0 0 14px;
        color: var(--internship-muted);
        font-size: 11px;
        line-height: 1.55;
    }

    .manage-card .btn {
        width: 100%;
    }

    /* =====================================================
       RESPONSIVE
    ====================================================== */

    @media (max-width: 950px) {

        .detail-layout {
            grid-template-columns: 1fr;
        }

        .side-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .side-card,
        .manage-card {
            margin-bottom: 0;
        }
    }

    @media (max-width: 720px) {

        .internship-detail-page {
            padding: 20px 0 50px;
        }

        .internship-detail-container {
            width: min(100% - 24px, 1180px);
        }

        .internship-header {
            padding: 21px;
            border-radius: 16px;
        }

        .header-main {
            flex-direction: column;
            gap: 18px;
        }

        .internship-header h1 {
            font-size: 23px;
        }

        .header-actions {
            width: 100%;
        }

        .header-actions .btn {
            flex: 1;
        }

        .card-section {
            padding: 19px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .side-column {
            display: block;
        }

        .side-card,
        .manage-card {
            margin-bottom: 14px;
        }

        .posted-info {
            padding: 15px 19px;
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 450px) {

        .breadcrumb {
            font-size: 11px;
        }

        .header-actions {
            flex-direction: column;
        }

        .header-actions .btn {
            width: 100%;
        }

        .section-title h2 {
            font-size: 15px;
        }

        .skill-tag {
            font-size: 10.5px;
        }
    }
</style>


<div class="internship-detail-page">

    <div class="internship-detail-container">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="internship-header">

            <div class="breadcrumb">

                <a href="{{ route('employer.internships.index') }}">
                    Internships
                </a>

                <span class="breadcrumb-separator">
                    /
                </span>

                <span class="breadcrumb-current">
                    Internship Details
                </span>

            </div>


            <div class="header-main">

                <div class="header-content">

                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        Internship Opportunity
                    </div>

                    <h1>
                        {{ $internship->title }}
                    </h1>

                    <p class="header-subtitle">
                        Review and manage the details of this internship opportunity,
                        including requirements, duration, skills and location.
                    </p>


                    @php
                        $status = strtolower($internship->status ?? 'inactive');

                        $statusClass = match($status) {
                            'active' => 'status-active',
                            'pending' => 'status-pending',
                            default => 'status-inactive',
                        };
                    @endphp


                    <span class="status-badge {{ $statusClass }}">

                        <span class="status-dot"></span>

                        {{ ucfirst($internship->status ?? 'Inactive') }}

                    </span>

                </div>


                <div class="header-actions">

                    <a
                        href="{{ route('employer.internships.edit', $internship) }}"
                        class="btn btn-edit"
                    >
                        <span>✎</span>
                        Edit
                    </a>


                    <form
                        action="{{ route('employer.internships.destroy', $internship) }}"
                        method="POST"
                        onsubmit="return confirm('Delete this internship? This cannot be undone.');"
                        style="margin:0;"
                    >

                        @csrf

                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            <span>⌫</span>
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        </div>


        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}
        @if (session('success'))

            <div class="success-alert">

                <div class="success-icon">
                    ✓
                </div>

                <div>
                    {{ session('success') }}
                </div>

            </div>

        @endif


        {{-- =====================================================
             MAIN CONTENT
        ====================================================== --}}
        <div class="detail-layout">


            {{-- =================================================
                 LEFT / MAIN COLUMN
            ================================================== --}}
            <div class="main-column">

                <div class="detail-card">


                    {{-- =========================================
                         INTERNSHIP INFORMATION
                    ========================================== --}}
                    <div class="card-section">

                        <div class="section-title">

                            <div class="section-icon">
                                i
                            </div>

                            <div>

                                <h2>
                                    Internship Information
                                </h2>

                                <p>
                                    Key details about this opportunity
                                </p>

                            </div>

                        </div>


                        <div class="info-grid">

                            {{-- Type --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Internship Type
                                </span>

                                <span class="info-value">
                                    {{ $internship->internship_type ? ucfirst($internship->internship_type) : '—' }}
                                </span>

                            </div>


                            {{-- Work Mode --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Work Mode
                                </span>

                                <span class="info-value">
                                    {{ $internship->work_mode ? ucfirst($internship->work_mode) : '—' }}
                                </span>

                            </div>


                            {{-- Duration --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Duration
                                </span>

                                <span class="info-value">
                                    {{ $internship->duration ?: '—' }}
                                </span>

                            </div>


                            {{-- Stipend --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Stipend
                                </span>

                                <span class="info-value">
                                    {{ $internship->stipend ?: '—' }}
                                </span>

                            </div>


                            {{-- Start Date --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Start Date
                                </span>

                                <span class="info-value">

                                    {{ optional($internship->start_date)->format('M d, Y') ?: '—' }}

                                </span>

                            </div>


                            {{-- End Date --}}
                            <div class="info-item">

                                <span class="info-label">
                                    End Date
                                </span>

                                <span class="info-value">

                                    {{ optional($internship->end_date)->format('M d, Y') ?: '—' }}

                                </span>

                            </div>


                            {{-- Positions --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Available Positions
                                </span>

                                <span class="info-value">

                                    {{ $internship->positions ?: 1 }}

                                </span>

                            </div>


                            {{-- Qualification --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Qualification
                                </span>

                                <span class="info-value">

                                    {{ $internship->qualification ?: '—' }}

                                </span>

                            </div>


                            {{-- Location --}}
                            <div class="info-item">

                                <span class="info-label">
                                    Location
                                </span>

                                <span class="info-value">

                                    @php
                                        $location = collect([
                                            $internship->city,
                                            $internship->district,
                                            $internship->state,
                                            $internship->country
                                        ])->filter()->implode(', ');
                                    @endphp

                                    {{ $location ?: '—' }}

                                </span>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                         REQUIRED SKILLS
                    ========================================== --}}
                    @if ($internship->skills)

                        <div class="card-section">

                            <div class="section-title">

                                <div class="section-icon">
                                    #
                                </div>

                                <div>

                                    <h2>
                                        Required Skills
                                    </h2>

                                    <p>
                                        Skills expected from applicants
                                    </p>

                                </div>

                            </div>


                            <div class="skills-wrapper">

                                @foreach ($internship->skills as $skill)

                                    @if(trim($skill) !== '')

                                        <span class="skill-tag">
                                            {{ trim($skill) }}
                                        </span>

                                    @endif

                                @endforeach

                            </div>

                        </div>

                    @endif


                    {{-- =========================================
                         DESCRIPTION
                    ========================================== --}}
                    <div class="card-section">

                        <div class="section-title">

                            <div class="section-icon">
                                ≡
                            </div>

                            <div>

                                <h2>
                                    Internship Description
                                </h2>

                                <p>
                                    Overview and responsibilities
                                </p>

                            </div>

                        </div>


                        @if($internship->description)

                            <p class="description">
                                {{ $internship->description }}
                            </p>

                        @else

                            <div class="empty-description">
                                No internship description has been added yet.
                            </div>

                        @endif

                    </div>


                    {{-- =========================================
                         POSTED FOOTER
                    ========================================== --}}
                    <div class="posted-info">

                        <span>
                            Posted on
                            <strong>
                                {{ $internship->created_at->format('M d, Y') }}
                            </strong>
                        </span>

                        <span>
                            Internship ID:
                            <strong>
                                #{{ $internship->id }}
                            </strong>
                        </span>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 RIGHT SIDEBAR
            ================================================== --}}
            <aside class="side-column">


                {{-- =============================================
                     QUICK SUMMARY
                ============================================== --}}
                <div class="side-card">

                    <div class="side-card-header">

                        <h3>
                            Quick Summary
                        </h3>

                        <p>
                            Important internship details
                        </p>

                    </div>


                    <div class="side-card-body">


                        {{-- Type --}}
                        <div class="summary-item">

                            <div class="summary-icon">
                                ◇
                            </div>

                            <div class="summary-content">

                                <span class="summary-label">
                                    Type
                                </span>

                                <span class="summary-value">
                                    {{ $internship->internship_type ? ucfirst($internship->internship_type) : '—' }}
                                </span>

                            </div>

                        </div>


                        {{-- Mode --}}
                        <div class="summary-item">

                            <div class="summary-icon">
                                ↔
                            </div>

                            <div class="summary-content">

                                <span class="summary-label">
                                    Work Mode
                                </span>

                                <span class="summary-value">
                                    {{ $internship->work_mode ? ucfirst($internship->work_mode) : '—' }}
                                </span>

                            </div>

                        </div>


                        {{-- Duration --}}
                        <div class="summary-item">

                            <div class="summary-icon">
                                ◷
                            </div>

                            <div class="summary-content">

                                <span class="summary-label">
                                    Duration
                                </span>

                                <span class="summary-value">
                                    {{ $internship->duration ?: '—' }}
                                </span>

                            </div>

                        </div>


                        {{-- Stipend --}}
                        <div class="summary-item">

                            <div class="summary-icon">
                                ₹
                            </div>

                            <div class="summary-content">

                                <span class="summary-label">
                                    Stipend
                                </span>

                                <span class="summary-value">
                                    {{ $internship->stipend ?: 'Not specified' }}
                                </span>

                            </div>

                        </div>


                        {{-- Positions --}}
                        <div class="summary-item">

                            <div class="summary-icon">
                                #
                            </div>

                            <div class="summary-content">

                                <span class="summary-label">
                                    Positions
                                </span>

                                <span class="summary-value">
                                    {{ $internship->positions ?: 1 }}
                                </span>

                            </div>

                        </div>


                        {{-- Location --}}
                        <div class="summary-item">

                            <div class="summary-icon">
                                ⌖
                            </div>

                            <div class="summary-content">

                                <span class="summary-label">
                                    Location
                                </span>

                                <span class="summary-value">
                                    {{ $location ?: 'Not specified' }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =============================================
                     MANAGEMENT CARD
                ============================================== --}}
                <div class="manage-card">

                    <h3>
                        Manage Internship
                    </h3>

                    <p>
                        Update this internship or continue managing
                        its learning modules and student activities.
                    </p>


                    <a
                        href="{{ route('employer.internships.edit', $internship) }}"
                        class="btn btn-primary"
                    >
                        ✎
                        Edit Internship
                    </a>

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection