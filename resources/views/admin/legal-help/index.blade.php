@extends('admin.layout.app')

@section('title', 'Legal Help')
@section('page-title', 'Legal Help')


@push('styles')
<style>
    /* =========================================
       LEGAL HELP - MINIMAL ADMIN UI
    ========================================= */

    .lh-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .lh-page * {
        box-sizing: border-box;
    }

    /* Header */

    .lh-header {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 28px;
        text-align: center;
    }

    .lh-heading {
        margin: 0;
        color: #0f172a;
        font-size: 24px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.5px;
    }

    .lh-subtitle {
        margin: 0;
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
    }

    /* Alert */

    .lh-alert {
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

    .lh-alert i {
        margin-top: 3px;
    }

    /* Stat cards */

    .lh-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    @media (min-width: 640px) {
        .lh-stats { grid-template-columns: repeat(4, 1fr); }
    }

    @media (min-width: 1100px) {
        .lh-stats { grid-template-columns: repeat(7, 1fr); }
    }

    .lh-stat-card {
        display: block;
        padding: 14px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
        text-decoration: none;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .lh-stat-card:hover {
        border-color: #3376f2;
        background: #fbfdff;
    }

    .lh-stat-card.active {
        border-color: #3376f2;
        background: #eef4ff;
    }

    .lh-stat-value {
        color: #0f172a;
        font-size: 22px;
        font-weight: 600;
        line-height: 1.2;
    }

    .lh-stat-card.active .lh-stat-value {
        color: #2563eb;
    }

    .lh-stat-label {
        margin-top: 4px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    /* Filters */

    .lh-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        padding: 14px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .lh-filters input[type="text"],
    .lh-filters select {
        min-height: 36px;
        padding: 7px 11px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .lh-filters input[type="text"] {
        flex: 1;
        min-width: 220px;
    }

    .lh-filters input[type="text"]::placeholder {
        color: #94a3b8;
    }

    .lh-filters input:focus,
    .lh-filters select:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.12);
    }

    .lh-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 36px;
        padding: 7px 16px;
        border: 1px solid #3376f2;
        border-radius: 6px;
        background: #3376f2;
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .lh-btn-primary:hover {
        border-color: #2563eb;
        background: #2563eb;
    }

    .lh-clear-link {
        padding: 0 6px;
        color: #64748b;
        font-size: 13px;
        text-decoration: none;
    }

    .lh-clear-link:hover {
        color: #2563eb;
    }

    /* Table card */

    .lh-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .lh-table-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .lh-table {
        width: 100%;
        min-width: 820px;
        border-collapse: collapse;
        text-align: left;
        font-size: 13px;
    }

    .lh-table thead {
        background: #f8fafc;
    }

    .lh-table th {
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lh-table td {
        padding: 15px 18px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        vertical-align: middle;
    }

    .lh-table tbody tr {
        transition: background 0.15s ease;
    }

    .lh-table tbody tr:hover {
        background: #fbfdff;
    }

    .lh-table tbody tr:last-child td {
        border-bottom: none;
    }

    .lh-req-link {
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .lh-req-link:hover {
        text-decoration: underline;
    }

    .lh-employee {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
    }

    .lh-avatar {
        display: inline-flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 1px solid #dbeafe;
        border-radius: 50%;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .lh-employee-name {
        color: #334155;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .lh-title {
        display: block;
        max-width: 260px;
        color: #1e293b;
        font-weight: 500;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .lh-category {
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

    .lh-muted {
        color: #94a3b8;
    }

    .lh-date {
        color: #64748b;
        font-size: 12px;
        white-space: nowrap;
    }

    .lh-manage-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 32px;
        padding: 6px 11px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #2563eb;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    .lh-manage-link:hover {
        border-color: #3376f2;
        background: #eef4ff;
    }

    /* Pills */

    .lh-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .lh-pill-red    { border-color: #fecaca; background: #fef2f2; color: #b91c1c; }
    .lh-pill-orange { border-color: #fde68a; background: #fffbeb; color: #92400e; }
    .lh-pill-green  { border-color: #bbf7d0; background: #f0fdf4; color: #166534; }
    .lh-pill-blue   { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
    .lh-pill-gray   { border-color: #e2e8f0; background: #f8fafc; color: #475569; }

    /* Empty state */

    .lh-empty {
        padding: 65px 20px;
        text-align: center;
    }

    .lh-empty-icon {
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

    .lh-empty-title {
        margin: 0 0 6px;
        color: #334155;
        font-size: 15px;
        font-weight: 600;
    }

    .lh-empty-text {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    /* Pagination */

    .lh-pagination {
        margin-top: 20px;
    }

    .lh-pagination svg {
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
        .lh-page {
            padding: 20px 14px;
        }

        .lh-heading {
            font-size: 21px;
        }

        .lh-filters input[type="text"],
        .lh-filters select,
        .lh-btn-primary {
            width: 100%;
        }

        .lh-table th,
        .lh-table td {
            padding: 13px 14px;
        }

        .aa-pg {
            flex-direction: column;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .lh-page {
            padding: 16px 10px;
        }

        .lh-heading {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')

<div class="lh-page">

    {{-- Header --}}
    <div class="lh-header">
        <h1 class="lh-heading">Legal Help Requests</h1>
        <p class="lh-subtitle">All legal requests raised by employees.</p>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="lh-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Stat cards --}}
    <div class="lh-stats">
        @foreach([
            ['label' => 'Total',        'value' => $stats['total'],        'params' => [],                          'active' => !request()->hasAny(['status', 'assigned'])],
            ['label' => 'Submitted',    'value' => $stats['submitted'],    'params' => ['status' => 'submitted'],    'active' => request('status') === 'submitted'],
            ['label' => 'Under Review', 'value' => $stats['under_review'], 'params' => ['status' => 'under_review'], 'active' => request('status') === 'under_review'],
            ['label' => 'In Progress',  'value' => $stats['in_progress'],  'params' => ['status' => 'in_progress'],  'active' => request('status') === 'in_progress'],
            ['label' => 'Resolved',     'value' => $stats['resolved'],     'params' => ['status' => 'resolved'],     'active' => request('status') === 'resolved'],
            ['label' => 'Closed',       'value' => $stats['closed'],       'params' => ['status' => 'closed'],       'active' => request('status') === 'closed'],
            ['label' => 'Unassigned',   'value' => $stats['unassigned'],   'params' => ['assigned' => 'unassigned'], 'active' => request('assigned') === 'unassigned'],
        ] as $card)
            <a href="{{ route('admin.legal-help.index', $card['params']) }}"
               class="lh-stat-card {{ $card['active'] ? 'active' : '' }}">
                <div class="lh-stat-value">{{ str_pad($card['value'], 2, '0', STR_PAD_LEFT) }}</div>
                <div class="lh-stat-label">{{ $card['label'] }}</div>
            </a>
        @endforeach
    </div>

    {{-- Filters --}}
    <form method="GET" class="lh-filters">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search request # / title / category...">

        <select name="status">
            <option value="">All Statuses</option>
            @foreach(['submitted' => 'Submitted', 'under_review' => 'Under Review', 'assigned' => 'Assigned', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="priority">
            <option value="">All Priorities</option>
            @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'] as $value => $label)
                <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <select name="assigned">
            <option value="">Anyone</option>
            <option value="me" @selected(request('assigned') === 'me')>Assigned to me</option>
            <option value="unassigned" @selected(request('assigned') === 'unassigned')>Unassigned</option>
        </select>

        <button type="submit" class="lh-btn-primary">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'status', 'priority', 'assigned']))
            <a href="{{ route('admin.legal-help.index') }}" class="lh-clear-link">Clear</a>
        @endif
    </form>

    {{-- Table --}}
    <div class="lh-card">
        <div class="lh-table-wrapper">

            <table class="lh-table">

                <thead>
                    <tr>
                        <th scope="col">Request ID</th>
                        <th scope="col">Employee</th>
                        <th scope="col">Issue Title</th>
                        <th scope="col">Priority</th>
                        <th scope="col">Status</th>
                        <th scope="col">Last Updated</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($legalRequests as $legalRequest)

                        @php
                            $priorityPill = ['red' => 'lh-pill-red', 'orange' => 'lh-pill-orange', 'green' => 'lh-pill-green'][$legalRequest->priority_color] ?? 'lh-pill-gray';
                            $statusPill   = ['gray' => 'lh-pill-gray', 'orange' => 'lh-pill-orange', 'blue' => 'lh-pill-blue', 'green' => 'lh-pill-green'][$legalRequest->status_color] ?? 'lh-pill-gray';
                            $employeeName = $legalRequest->employee->name ?? null;
                        @endphp

                        <tr>

                            <td>
                                <a href="{{ route('admin.legal-help.show', $legalRequest) }}" class="lh-req-link">
                                    {{ $legalRequest->request_number }}
                                </a>
                            </td>

                            <td>
                                @if($employeeName)
                                    <div class="lh-employee">
                                        <span class="lh-avatar">{{ strtoupper(substr($employeeName, 0, 1)) }}</span>
                                        <span class="lh-employee-name">{{ $employeeName }}</span>
                                    </div>
                                @else
                                    <span class="lh-muted">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="lh-title">{{ $legalRequest->issue_title }}</span>
                            </td>

                            <td>
                                <span class="lh-pill {{ $priorityPill }}">{{ $legalRequest->priority_label }}</span>
                            </td>

                            <td>
                                <span class="lh-pill {{ $statusPill }}">{{ $legalRequest->status_label }}</span>
                            </td>

                            <td>
                                <span class="lh-date">{{ $legalRequest->updated_at->format('d M Y') }}</span>
                            </td>

                            <td>
                                <a href="{{ route('admin.legal-help.show', $legalRequest) }}" class="lh-manage-link">
                                    <i class="fa-solid fa-arrow-right"></i> Manage
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="lh-empty">
                                    <div class="lh-empty-icon">
                                        <i class="fa-solid fa-scale-balanced"></i>
                                    </div>
                                    <h3 class="lh-empty-title">No legal requests found</h3>
                                    <p class="lh-empty-text">Requests raised by employees will appear here.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    {{-- Pagination --}}
    @if($legalRequests->hasPages())
        <div class="lh-pagination">
            {{ $legalRequests->links('vendor.pagination.admin') }}
        </div>
    @endif

</div>

@endsection