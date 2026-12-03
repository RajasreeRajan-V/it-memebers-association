@extends('admin.layout.app')

@section('title', 'Webinar Management')
@section('page-title', 'Webinars')
@section('content')

<style>
    /* =========================================
       WEBINAR MANAGEMENT - MINIMAL ADMIN UI
    ========================================= */

    .wm-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .wm-page * {
        box-sizing: border-box;
    }

    /* Header */

    .wm-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 28px;
        text-align: center;
    }

    .wm-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
    }

    .wm-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .wm-count {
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

    .wm-count-number {
        color: #2563eb;
        font-weight: 600;
    }

    /* Alerts */

    .wm-alert {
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

    .wm-alert i {
        margin-top: 3px;
    }

    .wm-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Table */

    .wm-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .wm-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .wm-table {
        width: 100%;
        min-width: 860px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .wm-table thead {
        background: #f8fafc;
    }

    .wm-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .wm-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
    }

    .wm-table tbody tr {
        transition: background 0.15s ease;
    }

    .wm-table tbody tr:hover {
        background: #fbfdff;
    }

    .wm-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* Cells */

    .wm-webinar {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 220px;
    }

    .wm-webinar-icon {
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

    .wm-webinar-title {
        max-width: 300px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .wm-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .wm-avatar {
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

    .wm-person-name {
        color: #334155;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .wm-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #64748b;
        font-size: 12.5px;
        white-space: nowrap;
    }

    .wm-date i {
        color: #94a3b8;
        font-size: 11px;
    }

    .wm-muted {
        color: #94a3b8;
    }

    /* Status */

    .wm-status {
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

    .wm-status-pending {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .wm-status-approved {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .wm-status-published {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .wm-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .wm-status-unknown {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    /* Buttons */

    .wm-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .wm-actions form {
        margin: 0;
    }

    .wm-btn {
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

    .wm-btn:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.16);
        outline-offset: 2px;
    }

    .wm-btn-approve {
        border-color: #bbf7d0;
        color: #166534;
    }

    .wm-btn-approve:hover {
        border-color: #86efac;
        background: #f0fdf4;
    }

    .wm-btn-reject {
        border-color: #fecaca;
        color: #b91c1c;
    }

    .wm-btn-reject:hover {
        border-color: #fca5a5;
        background: #fef2f2;
    }

    .wm-btn-publish {
        border-color: #3376f2;
        background: #3376f2;
        color: #ffffff;
    }

    .wm-btn-publish:hover {
        border-color: #2563eb;
        background: #2563eb;
    }

    .wm-btn-cancel {
        border-color: #e2e8f0;
        color: #475569;
    }

    .wm-btn-cancel:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .wm-btn-danger {
        border-color: #dc2626;
        background: #dc2626;
        color: #ffffff;
    }

    .wm-btn-danger:hover {
        border-color: #b91c1c;
        background: #b91c1c;
    }

    .wm-remarks {
        display: inline-flex;
        align-items: flex-start;
        gap: 7px;
        max-width: 260px;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.55;
        overflow-wrap: anywhere;
        white-space: normal;
    }

    .wm-remarks i {
        margin-top: 3px;
        color: #94a3b8;
        font-size: 11px;
    }

    .wm-done {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #94a3b8;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Modal */

    .wm-modal {
        position: fixed;
        inset: 0;
        z-index: 1100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.45);
    }

    .wm-modal.open {
        display: flex;
    }

    .wm-modal-box {
        width: 100%;
        max-width: 420px;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        animation: wmModalIn 0.18s ease;
    }

    @keyframes wmModalIn {
        from { opacity: 0; transform: translateY(8px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .wm-modal-head {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
    }

    .wm-modal-icon {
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

    .wm-modal-title {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
        line-height: 1.4;
    }

    .wm-modal-sub {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .wm-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    .wm-textarea {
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

    .wm-textarea::placeholder {
        color: #94a3b8;
    }

    .wm-textarea:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.12);
    }

    .wm-modal-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .wm-modal-actions .wm-btn {
        min-height: 36px;
        padding: 7px 14px;
        font-size: 13px;
    }

    /* Empty state */

    .wm-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .wm-empty-icon {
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

    .wm-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .wm-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Pagination */

    .wm-pagination {
        margin-top: 20px;
    }

    .wm-pagination svg {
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
        .wm-page {
            padding: 20px 14px;
        }

        .wm-heading {
            font-size: 21px;
        }

        .wm-table th,
        .wm-table td {
            padding: 13px 14px;
        }

        .aa-pg {
            flex-direction: column;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .wm-page {
            padding: 16px 10px;
        }

        .wm-heading {
            font-size: 19px;
        }
    }
</style>

<div class="wm-page">

    {{-- Header --}}
    <div class="wm-header">

        <div>
            <h1 class="wm-heading">Webinar Management</h1>
            <p class="wm-subtitle">
                Approve, reject, or publish mentor-submitted webinars.
            </p>
        </div>

        <div class="wm-count">
            <i class="fa-solid fa-video"></i>
            <span class="wm-count-number">
                {{ method_exists($webinars, 'total') ? $webinars->total() : count($webinars) }}
            </span>
            <span>Webinars</span>
        </div>

    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="wm-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="wm-alert wm-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="wm-alert wm-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Table --}}
    <div class="wm-card">
        <div class="wm-table-wrapper">

            <table class="wm-table">

                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Mentor</th>
                        <th scope="col">Date</th>
                        <th scope="col">Status</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($webinars as $webinar)

                        @php
                            $webinarStatus = strtolower(trim($webinar->status ?? 'pending_approval'));
                            $isPending     = in_array($webinarStatus, ['pending', 'pending_approval'], true);
                            $mentorName    = $webinar->mentor->name ?? null;
                        @endphp

                        <tr>

                            {{-- Title --}}
                            <td>
                                <div class="wm-webinar">
                                    <span class="wm-webinar-icon"><i class="fa-solid fa-video"></i></span>
                                    <span class="wm-webinar-title">{{ $webinar->title }}</span>
                                </div>
                            </td>

                            {{-- Mentor --}}
                            <td>
                                @if($mentorName)
                                    <div class="wm-person">
                                        <span class="wm-avatar">{{ strtoupper(substr($mentorName, 0, 1)) }}</span>
                                        <span class="wm-person-name">{{ $mentorName }}</span>
                                    </div>
                                @else
                                    <span class="wm-muted">-</span>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td>
                                <span class="wm-date">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $webinar->scheduled_date?->format('d M Y') ?? '-' }}
                                </span>
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($isPending)
                                    <span class="wm-status wm-status-pending">
                                        <i class="fa-regular fa-clock"></i> Pending Approval
                                    </span>
                                @elseif($webinarStatus === 'approved')
                                    <span class="wm-status wm-status-approved">
                                        <i class="fa-solid fa-circle-check"></i> Approved
                                    </span>
                                @elseif($webinarStatus === 'published')
                                    <span class="wm-status wm-status-published">
                                        <i class="fa-solid fa-globe"></i> Published
                                    </span>
                                @elseif($webinarStatus === 'rejected')
                                    <span class="wm-status wm-status-rejected">
                                        <i class="fa-solid fa-circle-xmark"></i> Rejected
                                    </span>
                                @else
                                    <span class="wm-status wm-status-unknown">{{ ucwords(str_replace('_', ' ', $webinarStatus)) }}</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td>

                                @if($isPending)

                                    <div class="wm-actions">

                                        <form method="POST" action="{{ route('admin.webinars.approve', $webinar) }}">
                                            @csrf
                                            <button type="submit" class="wm-btn wm-btn-approve">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                        </form>

                                        <button type="button"
                                                class="wm-btn wm-btn-reject"
                                                onclick="openWmModal('wmReject{{ $webinar->id }}')">
                                            <i class="fa-solid fa-xmark"></i> Reject
                                        </button>

                                    </div>

                                    {{-- Reject modal --}}
                                    <div class="wm-modal"
                                         id="wmReject{{ $webinar->id }}"
                                         role="dialog"
                                         aria-modal="true"
                                         onclick="if (event.target === this) closeWmModal(this.id)">

                                        <div class="wm-modal-box">

                                            <div class="wm-modal-head">
                                                <span class="wm-modal-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                                                <div>
                                                    <h4 class="wm-modal-title">Reject webinar</h4>
                                                    <p class="wm-modal-sub">{{ $webinar->title }}</p>
                                                </div>
                                            </div>

                                            <form method="POST" action="{{ route('admin.webinars.reject', $webinar) }}">
                                                @csrf

                                                <label class="wm-label" for="wmRemarks{{ $webinar->id }}">Reason for rejection</label>
                                                <textarea name="admin_remarks"
                                                          id="wmRemarks{{ $webinar->id }}"
                                                          class="wm-textarea"
                                                          required
                                                          placeholder="Explain why this webinar is being rejected..."></textarea>

                                                <div class="wm-modal-actions">
                                                    <button type="button"
                                                            class="wm-btn wm-btn-cancel"
                                                            onclick="closeWmModal('wmReject{{ $webinar->id }}')">
                                                        Cancel
                                                    </button>
                                                    <button type="submit" class="wm-btn wm-btn-danger">Confirm Reject</button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>

                                @elseif($webinarStatus === 'approved')

                                    <div class="wm-actions">
                                        @if(filled($webinar->meeting_link))
                                            <form method="POST" action="{{ route('admin.webinars.publish', $webinar) }}">
                                                @csrf
                                                <button type="submit" class="wm-btn wm-btn-publish">
                                                    <i class="fa-solid fa-globe"></i> Publish
                                                </button>
                                            </form>
                                        @else
                                            <span class="wm-remarks">
                                                <i class="fa-solid fa-link"></i>
                                                <span>Waiting for mentor's meeting link</span>
                                            </span>
                                        @endif
                                    </div>

                                @elseif($webinar->admin_remarks)

                                    <span class="wm-remarks">
                                        <i class="fa-regular fa-comment-dots"></i>
                                        <span>{{ $webinar->admin_remarks }}</span>
                                    </span>

                                @else

                                    <span class="wm-done">
                                        <i class="fa-solid fa-check-double"></i> No actions
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5">
                                <div class="wm-empty">
                                    <div class="wm-empty-icon"><i class="fa-solid fa-video"></i></div>
                                    <h3 class="wm-empty-title">No webinars submitted yet</h3>
                                    <p class="wm-empty-text">Mentor-submitted webinars will appear here.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Pagination --}}
    @if($webinars->hasPages())
        <div class="wm-pagination">
            {{ $webinars->links('vendor.pagination.admin') }}
        </div>
    @endif

</div>

<script>
    function openWmModal(id) {
        var modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('open');

        var field = modal.querySelector('textarea');
        if (field) field.focus();
    }

    function closeWmModal(id) {
        var modal = document.getElementById(id);
        if (modal) modal.classList.remove('open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;

        document.querySelectorAll('.wm-modal.open').forEach(function (modal) {
            modal.classList.remove('open');
        });
    });
</script>

@endsection