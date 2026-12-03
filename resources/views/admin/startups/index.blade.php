@extends('admin.layout.app')

@section('title', 'Startup Approvals')
@section('page-title', 'Startup Approvals')
@section('content')

<style>
    /* =========================================
       STARTUP APPROVALS - MINIMAL ADMIN UI
    ========================================= */

    .sa-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .sa-page * {
        box-sizing: border-box;
    }

    /* Header */

    .sa-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 28px;
        text-align: center;
    }

    .sa-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
    }

    .sa-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .sa-count {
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

    .sa-count-number {
        color: #2563eb;
        font-weight: 600;
    }

    /* Alerts */

    .sa-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 15px;
        margin-bottom: 20px;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        background: #f0fdf4;
        color: #166534;
        font-size: 13px;
        line-height: 1.6;
    }

    .sa-alert i {
        margin-top: 3px;
    }

    .sa-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Table */

    .sa-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .sa-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .sa-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .sa-table thead {
        background: #f8fafc;
    }

    .sa-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sa-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
    }

    .sa-table tbody tr {
        transition: background 0.15s ease;
    }

    .sa-table tbody tr:hover {
        background: #fbfdff;
    }

    .sa-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Startup + people cells */

    .sa-startup {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .sa-startup-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        flex-shrink: 0;
        border: 1px solid #dbeafe;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 14px;
    }

    .sa-startup-name {
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .sa-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .sa-avatar {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 1px solid #e2e8f0;
        border-radius: 50%;
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .sa-person-name {
        color: #334155;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .sa-muted {
        color: #94a3b8;
    }

    /* Status */

    .sa-status {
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

    .sa-status-pending {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .sa-status-approved {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .sa-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .sa-status-unknown {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    /* Buttons */

    .sa-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        white-space: nowrap;
    }

    .sa-actions form {
        margin: 0;
    }

    .sa-btn {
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

    .sa-btn:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.16);
        outline-offset: 2px;
    }

    .sa-btn-approve {
        border-color: #bbf7d0;
        color: #166534;
    }

    .sa-btn-approve:hover {
        border-color: #86efac;
        background: #f0fdf4;
    }

    .sa-btn-reject {
        border-color: #fecaca;
        color: #b91c1c;
    }

    .sa-btn-reject:hover {
        border-color: #fca5a5;
        background: #fef2f2;
    }

    .sa-btn-cancel {
        border-color: #e2e8f0;
        color: #475569;
    }

    .sa-btn-cancel:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .sa-btn-danger {
        border-color: #dc2626;
        background: #dc2626;
        color: #ffffff;
    }

    .sa-btn-danger:hover {
        border-color: #b91c1c;
        background: #b91c1c;
    }

    .sa-reviewed {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #94a3b8;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Modal */

    .sa-modal {
        position: fixed;
        inset: 0;
        z-index: 1100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.45);
    }

    .sa-modal.open {
        display: flex;
    }

    .sa-modal-box {
        width: 100%;
        max-width: 420px;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        animation: saModalIn 0.18s ease;
    }

    @keyframes saModalIn {
        from { opacity: 0; transform: translateY(8px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .sa-modal-head {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
    }

    .sa-modal-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border: 1px solid #fecaca;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
        font-size: 15px;
    }

    .sa-modal-title {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
    }

    .sa-modal-sub {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .sa-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    .sa-textarea {
        display: block;
        width: 100%;
        min-height: 96px;
        padding: 9px 11px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.6;
        resize: vertical;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .sa-textarea::placeholder {
        color: #94a3b8;
    }

    .sa-textarea:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.12);
    }

    .sa-modal-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .sa-modal-actions .sa-btn {
        min-height: 36px;
        padding: 7px 14px;
        font-size: 13px;
    }

    /* Empty state */

    .sa-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .sa-empty-icon {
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

    .sa-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .sa-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Pagination */

    .sa-pagination {
        margin-top: 20px;
    }

    .sa-pagination svg {
        width: 16px;
        height: 16px;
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

    /* Responsive */

    @media (max-width: 768px) {
        .sa-page {
            padding: 20px 14px;
        }

        .sa-heading {
            font-size: 21px;
        }

        .sa-table th,
        .sa-table td {
            padding: 13px 14px;
        }

        .aa-pg {
            flex-direction: column;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .sa-page {
            padding: 16px 10px;
        }

        .sa-heading {
            font-size: 19px;
        }
    }
</style>

<div class="sa-page">

    {{-- Header --}}
    <div class="sa-header">

        <div>
            <h1 class="sa-heading">Startup Approvals</h1>
            <p class="sa-subtitle">
                Review startup submissions and manage approval requests.
            </p>
        </div>

        <div class="sa-count">
            <i class="fa-solid fa-rocket"></i>
            <span class="sa-count-number">
                {{ method_exists($startups, 'total') ? $startups->total() : count($startups) }}
            </span>
            <span>Startups</span>
        </div>

    </div>

    {{-- Success message --}}
    @if (session('success'))
        <div class="sa-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="sa-alert sa-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Table --}}
    <div class="sa-card">
        <div class="sa-table-wrapper">

            <table class="sa-table">

                <thead>
                    <tr>
                        <th scope="col">Startup</th>
                        <th scope="col">Founder</th>
                        <th scope="col">Employer</th>
                        <th scope="col">Status</th>
                        <th scope="col" style="text-align:right;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($startups as $startup)

                        @php
                            $startupStatus = strtolower(trim($startup->status ?? 'pending'));
                            $employerName  = $startup->employer->name ?? null;
                        @endphp

                        <tr>

                            {{-- Startup --}}
                            <td>
                                <div class="sa-startup">
                                    <span class="sa-startup-icon"><i class="fa-solid fa-rocket"></i></span>
                                    <span class="sa-startup-name">{{ $startup->startup_name }}</span>
                                </div>
                            </td>

                            {{-- Founder --}}
                            <td>
                                @if ($startup->founder_name)
                                    <div class="sa-person">
                                        <span class="sa-avatar">{{ strtoupper(substr($startup->founder_name, 0, 1)) }}</span>
                                        <span class="sa-person-name">{{ $startup->founder_name }}</span>
                                    </div>
                                @else
                                    <span class="sa-muted">—</span>
                                @endif
                            </td>

                            {{-- Employer --}}
                            <td>
                                @if ($employerName)
                                    <div class="sa-person">
                                        <span class="sa-avatar">{{ strtoupper(substr($employerName, 0, 1)) }}</span>
                                        <span class="sa-person-name">{{ $employerName }}</span>
                                    </div>
                                @else
                                    <span class="sa-muted">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                @if ($startupStatus === 'approved')
                                    <span class="sa-status sa-status-approved">
                                        <i class="fa-solid fa-circle-check"></i> Approved
                                    </span>
                                @elseif ($startupStatus === 'rejected')
                                    <span class="sa-status sa-status-rejected">
                                        <i class="fa-solid fa-circle-xmark"></i> Rejected
                                    </span>
                                @elseif ($startupStatus === 'pending')
                                    <span class="sa-status sa-status-pending">
                                        <i class="fa-regular fa-clock"></i> Pending
                                    </span>
                                @else
                                    <span class="sa-status sa-status-unknown">{{ ucfirst($startupStatus) }}</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>
                                @if ($startupStatus === 'pending')

                                    <div class="sa-actions">

                                        <form action="{{ route('admin.startups.approve', $startup) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="sa-btn sa-btn-approve">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>

                                        <button type="button"
                                                class="sa-btn sa-btn-reject"
                                                onclick="openRejectModal('rejectModal{{ $startup->id }}')">
                                            <i class="fa-solid fa-xmark"></i> Reject
                                        </button>

                                    </div>

                                    {{-- Reject modal --}}
                                    <div class="sa-modal"
                                         id="rejectModal{{ $startup->id }}"
                                         role="dialog"
                                         aria-modal="true"
                                         aria-labelledby="rejectTitle{{ $startup->id }}"
                                         onclick="if (event.target === this) closeRejectModal(this.id)">

                                        <div class="sa-modal-box">

                                            <div class="sa-modal-head">
                                                <span class="sa-modal-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                                                <div>
                                                    <h4 class="sa-modal-title" id="rejectTitle{{ $startup->id }}">Reject startup</h4>
                                                    <p class="sa-modal-sub">{{ $startup->startup_name }}</p>
                                                </div>
                                            </div>

                                            <form action="{{ route('admin.startups.reject', $startup) }}" method="POST">
                                                @csrf

                                                <label class="sa-label" for="reason{{ $startup->id }}">Reason for rejection</label>
                                                <textarea name="rejection_reason"
                                                          id="reason{{ $startup->id }}"
                                                          class="sa-textarea"
                                                          placeholder="Explain why this startup is being rejected..."
                                                          required></textarea>

                                                <div class="sa-modal-actions">
                                                    <button type="button"
                                                            class="sa-btn sa-btn-cancel"
                                                            onclick="closeRejectModal('rejectModal{{ $startup->id }}')">
                                                        Cancel
                                                    </button>
                                                    <button type="submit" class="sa-btn sa-btn-danger">
                                                        Confirm Reject
                                                    </button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>

                                @else

                                    <div class="sa-actions">
                                        <span class="sa-reviewed">
                                            <i class="fa-solid fa-check-double"></i> Reviewed
                                        </span>
                                    </div>

                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="sa-empty">
                                    <div class="sa-empty-icon">
                                        <i class="fa-solid fa-rocket"></i>
                                    </div>
                                    <h3 class="sa-empty-title">No startup submissions yet</h3>
                                    <p class="sa-empty-text">Submitted startups will appear here when they are available.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Pagination --}}
    @if ($startups->hasPages())
        <div class="sa-pagination">
            {{ $startups->links('vendor.pagination.admin') }}
        </div>
    @endif

</div>

<script>
    function openRejectModal(id) {
        var modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('open');

        var field = modal.querySelector('textarea');
        if (field) field.focus();
    }

    function closeRejectModal(id) {
        var modal = document.getElementById(id);
        if (modal) modal.classList.remove('open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;

        document.querySelectorAll('.sa-modal.open').forEach(function (modal) {
            modal.classList.remove('open');
        });
    });
</script>

@endsection