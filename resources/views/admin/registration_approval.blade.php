@extends('admin.layout.app')

@section('title', 'Registration Approvals')
@section('page-title', 'Registration Approvals')

@push('styles')
<style>
    /* =========================================
       REGISTRATION APPROVALS - MINIMAL ADMIN UI
    ========================================= */

    .ra-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .ra-page * {
        box-sizing: border-box;
    }

    /* Header */

    .ra-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 28px;
        text-align: center;
    }

    .ra-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
    }

    .ra-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .ra-header-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ra-pending {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        white-space: nowrap;
    }

    .ra-pending-count {
        color: #2563eb;
        font-weight: 600;
    }

    .ra-header-actions form {
        margin: 0;
    }

    /* Card + Table */

    .ra-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .ra-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .ra-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .ra-table thead {
        background: #f8fafc;
    }

    .ra-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .ra-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .ra-table tbody tr {
        transition: background 0.15s ease;
    }

    .ra-table tbody tr.ra-data-row:hover {
        background: #fbfdff;
    }

    .ra-col-no {
        width: 48px;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
    }

    /* User */

    .ra-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
    }

    .ra-avatar {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border: 1px solid #dbeafe;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .ra-user-name {
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .ra-contact {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 180px;
    }

    .ra-contact span {
        color: #475569;
        font-size: 12.5px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .ra-contact i {
        width: 14px;
        margin-right: 4px;
        color: #94a3b8;
        font-size: 11px;
        text-align: center;
    }

    .ra-role {
        display: inline-block;
        padding: 5px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .ra-date {
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Status */

    .ra-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 9px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .ra-status-pending {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .ra-status-approved {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .ra-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .ra-status-unknown {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    /* Buttons */

    .ra-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        white-space: nowrap;
    }

    .ra-action-form {
        margin: 0;
    }

    .ra-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 7px 11px;
        border: 1px solid transparent;
        border-radius: 6px;
        background: #ffffff;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .ra-btn:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.16);
        outline-offset: 2px;
    }

    .ra-btn-approve {
        border-color: #bbf7d0;
        color: #166534;
    }

    .ra-btn-approve:hover {
        border-color: #86efac;
        background: #f0fdf4;
    }

    .ra-btn-reject {
        border-color: #fecaca;
        color: #b91c1c;
    }

    .ra-btn-reject:hover {
        border-color: #fca5a5;
        background: #fef2f2;
    }

    .ra-btn-more {
        border-color: #e2e8f0;
        color: #475569;
    }

    .ra-btn-more:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    .ra-btn-more i {
        font-size: 10px;
        transition: transform 0.2s ease;
    }

    .ra-btn-more[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    .ra-btn-primary {
        border-color: #3376f2;
        background: #3376f2;
        color: #ffffff;
    }

    .ra-btn-primary:hover {
        border-color: #2563eb;
        background: #2563eb;
    }

    .ra-reviewed-text {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Details row */

    .ra-table tbody tr.ra-details-row.is-hidden {
        display: none;
    }

    .ra-details-row td {
        padding: 0 18px 18px;
        background: #fbfdff;
        border-bottom: 1px solid #f1f5f9;
    }

    .ra-detail-panel {
        padding: 18px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
    }

    .ra-detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 14px 24px;
    }

    .ra-field-label {
        display: block;
        margin-bottom: 3px;
        color: #94a3b8;
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .ra-field-value {
        display: block;
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .ra-field-value a {
        color: #2563eb;
        font-weight: 500;
        text-decoration: none;
    }

    .ra-field-value a:hover {
        text-decoration: underline;
    }

    /* Documents */

    .ra-doc-section {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .ra-doc-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 12px;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .ra-doc-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ra-doc-card {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 240px;
        max-width: 320px;
        padding: 9px 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        transition: border-color 0.15s ease;
    }

    .ra-doc-card:hover {
        border-color: #3376f2;
    }

    .ra-doc-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 7px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .ra-doc-info {
        flex: 1;
        min-width: 0;
    }

    .ra-doc-label {
        display: block;
        color: #1e293b;
        font-size: 12px;
        font-weight: 500;
    }

    .ra-doc-filename {
        display: block;
        max-width: 150px;
        overflow: hidden;
        color: #94a3b8;
        font-size: 11px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .ra-doc-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        flex-shrink: 0;
        padding: 5px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #2563eb;
        font-size: 11.5px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .ra-doc-link:hover {
        border-color: #3376f2;
        background: #eef4ff;
    }

    .ra-doc-empty {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    /* Empty State */

    .ra-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .ra-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin: 0 auto 16px;
        border: 1px solid #e2e8f0;
        border-radius: 50%;
        background: #f8fafc;
        color: #94a3b8;
        font-size: 20px;
    }

    .ra-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .ra-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Pagination */

    .ra-pagination {
        margin-top: 20px;
    }

    .aa-pg {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .aa-pg-info {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .aa-pg-list {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .aa-pg-list li a,
    .aa-pg-list li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #ffffff;
        color: #475569;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.15s, color 0.15s, border-color 0.15s;
    }

    .aa-pg-list li a:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    .aa-pg-list li.active span {
        border-color: #3376f2;
        background: #3376f2;
        color: #ffffff;
    }

    .aa-pg-list li.disabled span {
        background: #f8fafc;
        color: #cbd5e1;
        cursor: not-allowed;
    }

    .aa-pg-list i {
        font-size: 11px;
    }

    .ra-pagination svg {
        width: 16px;
        height: 16px;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .ra-page {
            padding: 20px 14px;
        }

        .ra-heading {
            font-size: 21px;
        }

        .ra-card {
            border: none;
            background: transparent;
        }

        .ra-table-wrapper {
            overflow: visible;
        }

        .ra-table {
            display: block;
            min-width: 0;
        }

        .ra-table thead {
            display: none;
        }

        .ra-table tbody {
            display: block;
        }

        .ra-table tbody tr.ra-data-row {
            display: block;
            margin-bottom: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
        }

        .ra-table tbody tr.ra-details-row {
            display: block;
            margin: -8px 0 12px;
        }

        .ra-table td {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .ra-table td:last-child {
            border-bottom: none;
        }

        .ra-table td::before {
            content: attr(data-label);
            min-width: 84px;
            flex-shrink: 0;
            color: #94a3b8;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .ra-table td.ra-col-no {
            display: none;
        }

        .ra-details-row td {
            display: block;
            padding: 0;
            background: transparent;
            border: none;
        }

        .ra-details-row td::before {
            display: none;
        }

        .ra-actions {
            flex-wrap: wrap;
            justify-content: flex-start;
            width: 100%;
        }

        .ra-detail-grid {
            grid-template-columns: 1fr;
        }

        .ra-doc-card {
            min-width: 100%;
            max-width: 100%;
        }

        .aa-pg {
            flex-direction: column;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .ra-page {
            padding: 16px 10px;
        }

        .ra-heading {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')

<div class="ra-page">

    {{-- Header --}}
    <div class="ra-header">

        <div>
            <h1 class="ra-heading">Registration Approvals</h1>
            <p class="ra-subtitle">
                Review new registrations and approve or reject member access.
            </p>
        </div>

        <div class="ra-header-actions">

            <div class="ra-pending">
                <i class="fa-regular fa-clock"></i>
                <span class="ra-pending-count">
                    {{ method_exists($users, 'total') ? $users->total() : count($users) }}
                </span>
                <span>Pending Registrations</span>
            </div>

            <form action="{{ route('admin.registrations.approveAllInvestors') }}" method="POST">
                @csrf
                <button type="submit"
                        class="ra-btn ra-btn-primary"
                        onclick="return confirm('Approve all pending investors?')">
                    <i class="fa-solid fa-check-double"></i>
                    Approve All Investors
                </button>
            </form>

        </div>

    </div>

    {{-- Table --}}
    <div class="ra-card">
        <div class="ra-table-wrapper">

            <table class="ra-table">

                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col">Registered</th>
                        <th scope="col" style="text-align:right;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($users as $user)

                        @php
                            $userStatus = strtolower(trim($user->verification_status ?? 'pending'));
                        @endphp

                        {{-- Main row --}}
                        <tr class="ra-data-row">

                            <td class="ra-col-no" data-label="#">
                                {{ ($users->firstItem() ?? 1) + $loop->index }}
                            </td>

                            <td data-label="Name">
                                <div class="ra-user">
                                    <span class="ra-avatar">{{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}</span>
                                    <span class="ra-user-name">{{ $user->name }}</span>
                                </div>
                            </td>

                            <td data-label="Contact">
                                <div class="ra-contact">
                                    <span><i class="fa-regular fa-envelope"></i>{{ $user->email }}</span>
                                    @if ($user->phone)
                                        <span><i class="fa-solid fa-phone"></i>{{ $user->phone }}</span>
                                    @endif
                                </div>
                            </td>

                            <td data-label="Role">
                                <span class="ra-role">{{ $user->role }}</span>
                            </td>

                            <td data-label="Status">
                                @if ($userStatus === 'approved')
                                    <span class="ra-status ra-status-approved">
                                        <i class="fa-solid fa-circle-check"></i> Approved
                                    </span>
                                @elseif ($userStatus === 'rejected')
                                    <span class="ra-status ra-status-rejected">
                                        <i class="fa-solid fa-circle-xmark"></i> Rejected
                                    </span>
                                @elseif ($userStatus === 'pending')
                                    <span class="ra-status ra-status-pending">
                                        <i class="fa-regular fa-clock"></i> Pending
                                    </span>
                                @else
                                    <span class="ra-status ra-status-unknown">{{ ucfirst($userStatus) }}</span>
                                @endif
                            </td>

                            <td data-label="Registered">
                                <span class="ra-date">{{ $user->created_at?->format('d M Y') ?? '—' }}</span>
                            </td>

                            <td data-label="Actions">
                                <div class="ra-actions">

                                    @if ($userStatus === 'pending')

                                        {{-- Approve --}}
                                        <form action="{{ route('admin.registrations.approve', $user->id) }}"
                                              method="POST" class="ra-action-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="ra-btn ra-btn-approve"
                                                    onclick="return confirm('Approve {{ addslashes($user->name) }}?')">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>

                                        {{-- Reject --}}
                                        <form action="{{ route('admin.registrations.reject', $user->id) }}"
                                              method="POST" class="ra-action-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="ra-btn ra-btn-reject"
                                                    onclick="return confirm('Reject {{ addslashes($user->name) }}?')">
                                                <i class="fa-solid fa-xmark"></i> Reject
                                            </button>
                                        </form>

                                    @else

                                        <span class="ra-reviewed-text">
                                            <i class="fa-solid fa-check-double"></i> Reviewed
                                        </span>

                                    @endif

                                    {{-- Details toggle --}}
                                    <button type="button"
                                            class="ra-btn ra-btn-more"
                                            aria-expanded="false"
                                            onclick="toggleDetails(this, {{ $loop->index }})">
                                        <span>More</span>
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                            </td>
                        </tr>

                        {{-- Details row --}}
                        <tr class="ra-details-row is-hidden" data-index="{{ $loop->index }}">
                            <td colspan="7">
                                <div class="ra-detail-panel">

                                    @php
                                        // Collect uploaded documents
                                        $documents = [];
                                        switch ($user->role) {
                                            case 'student':
                                                if ($user->studentRegistration) {
                                                    if ($user->studentRegistration->resume) $documents[] = ['label' => 'Resume', 'path' => $user->studentRegistration->resume];
                                                    if ($user->studentRegistration->college_id_card) $documents[] = ['label' => 'College ID Card', 'path' => $user->studentRegistration->college_id_card];
                                                }
                                                break;
                                            case 'employee':
                                                if ($user->employeeRegistration && $user->employeeRegistration->resume) {
                                                    $documents[] = ['label' => 'Resume', 'path' => $user->employeeRegistration->resume];
                                                }
                                                break;
                                            case 'employer':
                                                if ($user->employerRegistration && $user->employerRegistration->company_documents) {
                                                    $documents[] = ['label' => 'Company Documents', 'path' => $user->employerRegistration->company_documents];
                                                }
                                                break;
                                            case 'investor':
                                                if ($user->investorRegistration && $user->investorRegistration->verification_document) {
                                                    $documents[] = ['label' => 'Verification Document', 'path' => $user->investorRegistration->verification_document];
                                                }
                                                break;
                                        }

                                        $docIcon = function ($path) {
                                            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                            if ($ext === 'pdf') return 'fa-solid fa-file-pdf';
                                            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) return 'fa-solid fa-file-image';
                                            if (in_array($ext, ['doc', 'docx'])) return 'fa-solid fa-file-word';
                                            return 'fa-solid fa-file';
                                        };
                                    @endphp

                                    {{-- Info grid --}}
                                    <div class="ra-detail-grid">
                                        @switch($user->role)

                                            @case('student')
                                                @if ($user->studentRegistration)
                                                    <div><span class="ra-field-label">College</span><span class="ra-field-value">{{ $user->studentRegistration->college_name }}</span></div>
                                                    <div><span class="ra-field-label">University</span><span class="ra-field-value">{{ $user->studentRegistration->university }}</span></div>
                                                    <div><span class="ra-field-label">Course</span><span class="ra-field-value">{{ $user->studentRegistration->course }}</span></div>
                                                    <div><span class="ra-field-label">Year</span><span class="ra-field-value">{{ $user->studentRegistration->year }}</span></div>
                                                    <div><span class="ra-field-label">Interested Domain</span><span class="ra-field-value">{{ $user->studentRegistration->interested_domain ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Skills</span><span class="ra-field-value">{{ $user->studentRegistration->skills ?? '-' }}</span></div>
                                                @endif
                                                @break

                                            @case('employee')
                                                @if ($user->employeeRegistration)
                                                    <div><span class="ra-field-label">Company</span><span class="ra-field-value">{{ $user->employeeRegistration->company_name }}</span></div>
                                                    <div><span class="ra-field-label">Designation</span><span class="ra-field-value">{{ $user->employeeRegistration->designation }}</span></div>
                                                    <div><span class="ra-field-label">Experience</span><span class="ra-field-value">{{ $user->employeeRegistration->experience_years }} yrs</span></div>
                                                    <div><span class="ra-field-label">Current CTC</span><span class="ra-field-value">{{ $user->employeeRegistration->current_ctc ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Expected CTC</span><span class="ra-field-value">{{ $user->employeeRegistration->expected_ctc ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Skills</span><span class="ra-field-value">{{ $user->employeeRegistration->skills ?? '-' }}</span></div>
                                                    @if ($user->employeeRegistration->linkedin)
                                                        <div><span class="ra-field-label">LinkedIn</span><span class="ra-field-value"><a href="{{ $user->employeeRegistration->linkedin }}" target="_blank" rel="noopener">View profile</a></span></div>
                                                    @endif
                                                @endif
                                                @break

                                            @case('employer')
                                                @if ($user->employerRegistration)
                                                    <div><span class="ra-field-label">Company</span><span class="ra-field-value">{{ $user->employerRegistration->company_name }}</span></div>
                                                    <div><span class="ra-field-label">GST No.</span><span class="ra-field-value">{{ $user->employerRegistration->gst_number ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">PAN No.</span><span class="ra-field-value">{{ $user->employerRegistration->pan_number ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Industry</span><span class="ra-field-value">{{ $user->employerRegistration->industry ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Company Size</span><span class="ra-field-value">{{ $user->employerRegistration->company_size ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Address</span><span class="ra-field-value">{{ $user->employerRegistration->company_address }}</span></div>
                                                    @if ($user->employerRegistration->website)
                                                        <div><span class="ra-field-label">Website</span><span class="ra-field-value"><a href="{{ $user->employerRegistration->website }}" target="_blank" rel="noopener">Visit website</a></span></div>
                                                    @endif
                                                @endif
                                                @break

                                            @case('freelancer')
                                                @if ($user->freelancerRegistration)
                                                    <div><span class="ra-field-label">Specialization</span><span class="ra-field-value">{{ $user->freelancerRegistration->specialization }}</span></div>
                                                    <div><span class="ra-field-label">Experience</span><span class="ra-field-value">{{ $user->freelancerRegistration->experience }} yrs</span></div>
                                                    <div><span class="ra-field-label">Hourly Rate</span><span class="ra-field-value">{{ $user->freelancerRegistration->hourly_rate ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Availability</span><span class="ra-field-value">{{ $user->freelancerRegistration->availability ?? '-' }}</span></div>
                                                    <div><span class="ra-field-label">Skills</span><span class="ra-field-value">{{ $user->freelancerRegistration->skills ?? '-' }}</span></div>
                                                    @if ($user->freelancerRegistration->portfolio_link)
                                                        <div><span class="ra-field-label">Portfolio</span><span class="ra-field-value"><a href="{{ $user->freelancerRegistration->portfolio_link }}" target="_blank" rel="noopener">View portfolio</a></span></div>
                                                    @endif
                                                    @if ($user->freelancerRegistration->github)
                                                        <div><span class="ra-field-label">GitHub</span><span class="ra-field-value"><a href="{{ $user->freelancerRegistration->github }}" target="_blank" rel="noopener">View profile</a></span></div>
                                                    @endif
                                                @endif
                                                @break

                                            @case('investor')
                                                @if ($user->investorRegistration)
                                                    <div><span class="ra-field-label">Organization</span><span class="ra-field-value">{{ $user->investorRegistration->organization }}</span></div>
                                                    <div><span class="ra-field-label">Investment Range</span><span class="ra-field-value">{{ $user->investorRegistration->investment_range }}</span></div>
                                                    <div><span class="ra-field-label">Preferred Sectors</span><span class="ra-field-value">{{ $user->investorRegistration->preferred_sectors }}</span></div>
                                                    <div><span class="ra-field-label">Stage</span><span class="ra-field-value">{{ $user->investorRegistration->investment_stage }}</span></div>
                                                    @if ($user->investorRegistration->website)
                                                        <div><span class="ra-field-label">Website</span><span class="ra-field-value"><a href="{{ $user->investorRegistration->website }}" target="_blank" rel="noopener">Visit website</a></span></div>
                                                    @endif
                                                @endif
                                                @break

                                            @case('mentor')
                                                @if ($user->mentorRegistration)
                                                    <div><span class="ra-field-label">Company</span><span class="ra-field-value">{{ $user->mentorRegistration->company }}</span></div>
                                                    <div><span class="ra-field-label">Designation</span><span class="ra-field-value">{{ $user->mentorRegistration->designation }}</span></div>
                                                    <div><span class="ra-field-label">Expertise</span><span class="ra-field-value">{{ $user->mentorRegistration->expertise }}</span></div>
                                                    <div><span class="ra-field-label">Experience</span><span class="ra-field-value">{{ $user->mentorRegistration->years_of_experience }} yrs</span></div>
                                                    <div><span class="ra-field-label">Availability</span><span class="ra-field-value">{{ $user->mentorRegistration->availability ?? '-' }}</span></div>
                                                    @if ($user->mentorRegistration->linkedin)
                                                        <div><span class="ra-field-label">LinkedIn</span><span class="ra-field-value"><a href="{{ $user->mentorRegistration->linkedin }}" target="_blank" rel="noopener">View profile</a></span></div>
                                                    @endif
                                                @endif
                                                @break

                                        @endswitch
                                    </div>

                                    {{-- Documents --}}
                                    <div class="ra-doc-section">
                                        <div class="ra-doc-title">
                                            <i class="fa-regular fa-folder-open"></i> Uploaded Documents
                                        </div>

                                        @if (count($documents))
                                            <div class="ra-doc-list">
                                                @foreach ($documents as $doc)
                                                    <div class="ra-doc-card">
                                                        <div class="ra-doc-icon">
                                                            <i class="{{ $docIcon($doc['path']) }}"></i>
                                                        </div>
                                                        <div class="ra-doc-info">
                                                            <span class="ra-doc-label">{{ $doc['label'] }}</span>
                                                            <span class="ra-doc-filename" title="{{ basename($doc['path']) }}">{{ basename($doc['path']) }}</span>
                                                        </div>
                                                        <a href="{{ tln_media_url($doc['path']) }}"
                                                           target="_blank" rel="noopener" class="ra-doc-link">
                                                            <i class="fa-regular fa-eye"></i> View
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="ra-doc-empty">No documents uploaded for this registration.</p>
                                        @endif
                                    </div>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="ra-empty">
                                    <div class="ra-empty-icon">
                                        <i class="fa-regular fa-circle-check"></i>
                                    </div>
                                    <h3 class="ra-empty-title">No pending registrations</h3>
                                    <p class="ra-empty-text">You're all caught up. New registrations will appear here.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Pagination --}}
    @if ($users->hasPages())
        <div class="ra-pagination">
            {{ $users->links('vendor.pagination.admin') }}
        </div>
    @endif

</div>

@endsection

@push('scripts')
<script>
    function setToggleState(btn, expanded) {
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');

        const label = btn.querySelector('span');
        if (label) {
            label.textContent = expanded ? 'Less' : 'More';
        }
    }

    function toggleDetails(btn, index) {
        const row = document.querySelector('tr.ra-details-row[data-index="' + index + '"]');
        if (!row) return;

        const isHidden = row.classList.contains('is-hidden');

        row.classList.toggle('is-hidden', !isHidden);
        setToggleState(btn, isHidden);
    }

    // Close all expanded detail panels on Escape.
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;

        document.querySelectorAll('tr.ra-details-row:not(.is-hidden)').forEach(function (row) {
            row.classList.add('is-hidden');
        });

        document.querySelectorAll('.ra-btn-more[aria-expanded="true"]').forEach(function (btn) {
            setToggleState(btn, false);
        });
    });
</script>
@endpush