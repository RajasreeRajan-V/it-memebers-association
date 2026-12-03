@extends('admin.layout.app')

@section('title', 'Manage Trainings')
@section('page-title', 'Trainings')
@section('content')

<style>
    /* =========================================
       TRAINING APPROVALS - MINIMAL ADMIN UI
    ========================================= */

    .tm-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .tm-page * {
        box-sizing: border-box;
    }

    /* Header */

    .tm-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 24px;
        text-align: center;
    }

    .tm-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
    }

    .tm-subtitle {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    .tm-count {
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

    .tm-count-number {
        color: #2563eb;
        font-weight: 600;
    }

    /* Alerts */

    .tm-alert {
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

    .tm-alert i {
        margin-top: 3px;
    }

    .tm-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Tabs */

    .tm-tabs {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 5px;
        margin-bottom: 20px;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        scrollbar-width: none;
    }

    .tm-tabs::-webkit-scrollbar {
        display: none;
    }

    .tm-tab {
        flex-shrink: 0;
        padding: 8px 16px;
        border-radius: 7px;
        color: #64748b;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .tm-tab:hover {
        background: #f5f8fc;
        color: #2563eb;
    }

    .tm-tab.active {
        background: #eef4ff;
        color: #2563eb;
        font-weight: 600;
    }

    /* Table */

    .tm-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .tm-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .tm-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .tm-table thead {
        background: #f8fafc;
    }

    .tm-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .tm-table td {
        padding: 16px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
    }

    .tm-table tbody tr {
        transition: background 0.15s ease;
    }

    .tm-table tbody tr:hover {
        background: #fbfdff;
    }

    .tm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .tm-training {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 220px;
    }

    .tm-training-icon {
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

    .tm-training-title {
        max-width: 300px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .tm-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .tm-avatar {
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

    .tm-person-name {
        color: #334155;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .tm-category {
        display: inline-block;
        max-width: 170px;
        padding: 5px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .tm-date {
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    .tm-muted {
        color: #94a3b8;
    }

    /* Status */

    .tm-status {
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

    .tm-status-pending_approval {
        border-color: #fde68a;
        background: #fffbeb;
        color: #92400e;
    }

    .tm-status-approved {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .tm-status-published {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #166534;
    }

    .tm-status-rejected {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    .tm-status-unknown {
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #475569;
    }

    /* Button */

    .tm-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .tm-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 7px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #2563eb;
        font-family: inherit;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .tm-btn:hover {
        border-color: #3376f2;
        background: #eef4ff;
        color: #2563eb;
    }

    /* Empty state */

    .tm-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .tm-empty-icon {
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

    .tm-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .tm-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Pagination */

    .tm-pagination {
        margin-top: 20px;
    }

    .tm-pagination svg {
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
        .tm-page {
            padding: 20px 14px;
        }

        .tm-heading {
            font-size: 21px;
        }

        .tm-table th,
        .tm-table td {
            padding: 13px 14px;
        }

        .aa-pg {
            flex-direction: column;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .tm-page {
            padding: 16px 10px;
        }

        .tm-heading {
            font-size: 19px;
        }
    }
</style>

@php
    $tabs = [
        'pending_approval' => 'Pending Approval',
        'approved'         => 'Approved',
        'published'        => 'Published',
        'rejected'         => 'Rejected',
        'all'              => 'All',
    ];

    $statusMeta = [
        'pending_approval' => ['label' => 'Pending Approval', 'icon' => 'fa-regular fa-clock'],
        'approved'         => ['label' => 'Approved',         'icon' => 'fa-solid fa-circle-check'],
        'published'        => ['label' => 'Published',        'icon' => 'fa-solid fa-globe'],
        'rejected'         => ['label' => 'Rejected',         'icon' => 'fa-solid fa-circle-xmark'],
    ];
@endphp

<div class="tm-page">

    {{-- Header --}}
    <div class="tm-header">

        <div>
            <h1 class="tm-heading">Training Approvals</h1>
            <p class="tm-subtitle">
                Review mentor-submitted trainings, then approve, reject or publish them.
            </p>
        </div>

        <div class="tm-count">
            <i class="fa-solid fa-book"></i>
            <span class="tm-count-number">
                {{ method_exists($trainings, 'total') ? $trainings->total() : count($trainings) }}
            </span>
            <span>Trainings</span>
        </div>

    </div>

    {{-- Messages --}}
    @if(session('success'))
        <div class="tm-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="tm-alert tm-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Tabs --}}
    <nav class="tm-tabs" aria-label="Filter trainings by status">
        @foreach($tabs as $key => $label)
            <a class="tm-tab {{ $status === $key ? 'active' : '' }}"
               href="{{ route('admin.trainings.index', ['status' => $key]) }}">
                {{ $label }}
            </a>
        @endforeach
    </nav>

    {{-- Table --}}
    <div class="tm-card">
        <div class="tm-table-wrapper">

            <table class="tm-table">

                <thead>
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Mentor</th>
                        <th scope="col">Category</th>
                        <th scope="col">Status</th>
                        <th scope="col">Submitted</th>
                        <th scope="col" style="text-align:right;">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($trainings as $training)

                        @php
                            $key        = strtolower(trim($training->status ?? ''));
                            $meta       = $statusMeta[$key] ?? null;
                            $mentorName = $training->mentor->name ?? null;
                        @endphp

                        <tr>

                            {{-- Title --}}
                            <td>
                                <div class="tm-training">
                                    <span class="tm-training-icon"><i class="fa-solid fa-book-open"></i></span>
                                    <span class="tm-training-title">{{ $training->title }}</span>
                                </div>
                            </td>

                            {{-- Mentor --}}
                            <td>
                                @if($mentorName)
                                    <div class="tm-person">
                                        <span class="tm-avatar">{{ strtoupper(substr($mentorName, 0, 1)) }}</span>
                                        <span class="tm-person-name">{{ $mentorName }}</span>
                                    </div>
                                @else
                                    <span class="tm-muted">—</span>
                                @endif
                            </td>

                            {{-- Category --}}
                            <td>
                                @if($training->category)
                                    <span class="tm-category">{{ $training->category }}</span>
                                @else
                                    <span class="tm-muted">—</span>
                                @endif
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($meta)
                                    <span class="tm-status tm-status-{{ $key }}">
                                        <i class="{{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                                    </span>
                                @else
                                    <span class="tm-status tm-status-unknown">
                                        {{ ucfirst(str_replace('_', ' ', $key ?: 'unknown')) }}
                                    </span>
                                @endif
                            </td>

                            {{-- Submitted --}}
                            <td>
                                <span class="tm-date">
                                    {{ optional($training->submitted_at)->format('d M Y') ?? '—' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="tm-actions">
                                    <a href="{{ route('admin.trainings.show', $training) }}" class="tm-btn">
                                        <i class="fa-regular fa-eye"></i> Review
                                    </a>
                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="tm-empty">
                                    <div class="tm-empty-icon"><i class="fa-solid fa-book-open"></i></div>
                                    <h3 class="tm-empty-title">No trainings found</h3>
                                    <p class="tm-empty-text">Trainings in this category will appear here.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Pagination --}}
    @if($trainings->hasPages())
        <div class="tm-pagination">
            {{ $trainings->withQueryString()->links('vendor.pagination.admin') }}
        </div>
    @endif

</div>

@endsection