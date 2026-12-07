{{-- resources/views/admin/members/index.blade.php --}}

@extends('admin.layout.app')

@section('title', 'Member Management')

@section('content')
@php
    $roleNames = [
        'employer' => 'Employers',
        'employee' => 'Employees',
        'student' => 'Students',
        'freelancer' => 'Freelancers',
        'mentor' => 'Mentors',
        'investor' => 'Investors',
    ];

    $roleIcons = [
        'employer' => 'fa-building',
        'employee' => 'fa-briefcase',
        'student' => 'fa-graduation-cap',
        'freelancer' => 'fa-laptop-code',
        'mentor' => 'fa-user-tie',
        'investor' => 'fa-chart-line',
    ];

    $statusClass = function ($status) {
        return match (strtolower((string) $status)) {
            'active', 'approved' => 'am-status-success',
            'pending' => 'am-status-pending',
            'inactive', 'rejected', 'suspended' => 'am-status-danger',
            default => 'am-status-neutral',
        };
    };

    $memberRoute = fn ($selectedRole) => route(
        'admin.members.role',
        ['role' => $selectedRole]
    );

    $listingUrl = $currentRole
        ? $memberRoute($currentRole)
        : route('admin.members.index');

    $paginationStart = max(1, $members->currentPage() - 2);
    $paginationEnd = min($members->lastPage(), $members->currentPage() + 2);
@endphp

<div class="am-page">

    {{-- Heading --}}
    <div class="am-heading">
        <div class="am-heading-content">
            <div class="am-eyebrow">
                <i class="fa-solid fa-users"></i>
                ADMINISTRATION
            </div>

            <h1>Member Management</h1>

            <p>
                Manage registered employers, employees, students and
                other members of Tech Leaders Network.
            </p>
        </div>

        <a href="{{ route('admin.admin-dashboard') }}" class="am-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Dashboard
        </a>
    </div>

    {{-- Statistics --}}
    <div class="am-stats">
        <div class="am-stat-card">
            <div class="am-stat-icon am-blue">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="am-stat-info">
                <span>Total Members</span>
                <strong>{{ number_format($totalMembers) }}</strong>
                <small>Across all six roles</small>
            </div>
        </div>

        <div class="am-stat-card">
            <div class="am-stat-icon am-green">
                <i class="fa-solid fa-user-check"></i>
            </div>
            <div class="am-stat-info">
                <span>Active Members</span>
                <strong>{{ number_format($activeMembers) }}</strong>
                <small>Active accounts</small>
            </div>
        </div>

        <div class="am-stat-card">
            <div class="am-stat-icon am-orange">
                <i class="fa-solid fa-clock"></i>
            </div>
            <div class="am-stat-info">
                <span>Pending Verification</span>
                <strong>{{ number_format($pendingMembers) }}</strong>
                <small>Awaiting verification</small>
            </div>
        </div>
    </div>

    {{-- Role selector --}}
    <section class="am-panel">
        <div class="am-panel-heading">
            <div>
                <h2>Browse by Role</h2>
                <p>Select a category to view its registered members.</p>
            </div>
        </div>

        <div class="am-role-grid">
            <a href="{{ route('admin.members.index') }}"
               class="am-role-card {{ $currentRole === null ? 'am-role-active' : '' }}">
                <span class="am-role-icon am-blue">
                    <i class="fa-solid fa-users"></i>
                </span>
                <span class="am-role-name">All Members</span>
                <span class="am-role-count">{{ number_format($totalMembers) }}</span>
            </a>

            @foreach($roles as $roleKey => $roleData)
                <a href="{{ $memberRoute($roleKey) }}"
                   class="am-role-card {{ $currentRole === $roleKey ? 'am-role-active' : '' }}">
                    <span class="am-role-icon am-blue">
                        <i class="fa-solid {{ $roleIcons[$roleKey] ?? 'fa-user' }}"></i>
                    </span>
                    <span class="am-role-name">{{ $roleData['label'] }}</span>
                    <span class="am-role-count">
                        {{ number_format($roleCounts[$roleKey] ?? 0) }}
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Member listing --}}
    <section class="am-panel am-table-panel">
        <div class="am-panel-heading">
            <div>
                <h2>
                    {{ $currentRole ? ($roles[$currentRole]['label'] ?? 'Members') : 'All Registered Members' }}
                </h2>
                <p>{{ number_format($members->total()) }} record(s) found</p>
            </div>
        </div>

        {{-- Search and filters --}}
        <form method="GET" action="{{ $listingUrl }}" class="am-filters">
            <div class="am-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name, email or phone..."
                    aria-label="Search members">
            </div>

            <select name="status" aria-label="Filter by account status">
                <option value="">All account statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            </select>

            <select name="verification" aria-label="Filter by verification">
                <option value="">All verification statuses</option>
                <option value="pending" @selected(request('verification') === 'pending')>Pending verification</option>
                <option value="approved" @selected(request('verification') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('verification') === 'rejected')>Rejected</option>
            </select>

            <button type="submit" class="am-filter-btn">
                <i class="fa-solid fa-filter"></i>
                Filter
            </button>

            @if(request()->hasAny(['search', 'status', 'verification']))
                <a href="{{ $listingUrl }}" class="am-reset-btn">Reset</a>
            @endif
        </form>

        {{-- Responsive table --}}
        <div class="am-table-wrap">
            <table class="am-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Account Status</th>
                        <th>Verification</th>
                        <th>Registered</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($members as $member)
                        <tr>
                            <td>
                                <div class="am-member">
                                    <div class="am-avatar">
                                        {{ strtoupper(substr($member->name ?: 'U', 0, 1)) }}
                                    </div>
                                    <div class="am-member-details">
                                        <strong>{{ $member->name ?: 'Unnamed member' }}</strong>
                                        <span>{{ $member->email }}</span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="am-role-badge">
                                    <i class="fa-solid {{ $roleIcons[$member->role] ?? 'fa-user' }}"></i>
                                    {{ $roleNames[$member->role] ?? ucfirst($member->role ?? 'Member') }}
                                </span>
                            </td>

                            <td>{{ $member->phone ?: '—' }}</td>

                            <td>
                                <span class="am-status {{ $statusClass($member->status) }}">
                                    {{ ucfirst($member->status ?: 'Unknown') }}
                                </span>
                            </td>

                            <td>
                                <span class="am-status {{ $statusClass($member->verification_status) }}">
                                    {{ ucfirst($member->verification_status ?: 'Unknown') }}
                                </span>
                            </td>

                            <td>{{ $member->created_at?->format('d M Y') ?? '—' }}</td>

                            <td class="am-action-cell">
                                <button
                                    type="button"
                                    class="am-view-btn am-open-member"
                                    data-url="{{ route('admin.members.show', $member->id) }}"
                                    data-name="{{ $member->name ?: 'Member' }}">
                                    <i class="fa-regular fa-eye"></i> View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="am-empty">
                                    <div class="am-empty-icon">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <h3>No members found</h3>
                                    <p>Try changing your search or filters.</p>
                                    <a href="{{ $listingUrl }}" class="am-reset-btn">Clear filters</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($members->hasPages())
            <div class="am-pagination">
                <div class="am-pagination-info">
                    Showing
                    <strong>{{ $members->firstItem() ?? 0 }}</strong>–<strong>{{ $members->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $members->total() }}</strong> members
                </div>

                <nav class="am-pagination-controls" aria-label="Member pagination">
                    @if($members->onFirstPage())
                        <span class="am-page-btn am-page-disabled" aria-disabled="true">
                            <i class="fa-solid fa-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $members->previousPageUrl() }}"
                           class="am-page-btn" aria-label="Previous page">
                            <i class="fa-solid fa-chevron-left"></i>
                        </a>
                    @endif

                    @if($paginationStart > 1)
                        <a href="{{ $members->url(1) }}" class="am-page-btn">1</a>
                        @if($paginationStart > 2)
                            <span class="am-page-ellipsis">…</span>
                        @endif
                    @endif

                    @if($paginationStart <= $paginationEnd)
                        @foreach($members->getUrlRange($paginationStart, $paginationEnd) as $page => $url)
                            @if($page === $members->currentPage())
                                <span class="am-page-btn am-page-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="am-page-btn" aria-label="Page {{ $page }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif

                    @if($paginationEnd < $members->lastPage())
                        @if($paginationEnd < $members->lastPage() - 1)
                            <span class="am-page-ellipsis">…</span>
                        @endif
                        <a href="{{ $members->url($members->lastPage()) }}" class="am-page-btn">
                            {{ $members->lastPage() }}
                        </a>
                    @endif

                    @if($members->hasMorePages())
                        <a href="{{ $members->nextPageUrl() }}"
                           class="am-page-btn" aria-label="Next page">
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    @else
                        <span class="am-page-btn am-page-disabled" aria-disabled="true">
                            <i class="fa-solid fa-chevron-right"></i>
                        </span>
                    @endif
                </nav>
            </div>
        @endif
    </section>
</div>

<style>
    /* Scoped layout */
    .am-page {
        --am-blue: #3376f2;
        --am-blue-dark: #245bd1;
        --am-blue-light: #edf4ff;
        --am-text: #172033;
        --am-muted: #7b8798;
        --am-border: #e7ebf2;

        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding: 24px;
        color: var(--am-text);
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        font-size: 14px;
        overflow-x: clip;
    }

    .am-page *,
    .am-page *::before,
    .am-page *::after {
        box-sizing: border-box;
    }

    .am-page a {
        text-decoration: none;
    }

    .am-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .am-heading-content {
        min-width: 0;
    }

    .am-eyebrow {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: var(--am-blue);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: .8px;
    }

    .am-heading h1 {
        margin: 0 0 7px;
        font-size: clamp(23px, 3vw, 29px);
        line-height: 1.25;
        font-weight: 600;
        letter-spacing: -.5px;
    }

    .am-heading p,
    .am-panel-heading p {
        margin: 0;
        color: var(--am-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .am-back-btn,
    .am-filter-btn,
    .am-reset-btn,
    .am-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 7px;
        font: inherit;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        transition: background .18s, border-color .18s, color .18s;
    }

    .am-back-btn {
        flex-shrink: 0;
        padding: 10px 14px;
        border: 1px solid var(--am-border);
        background: #fff;
        color: #475569;
    }

    .am-back-btn:hover {
        background: #f1f5f9;
        color: var(--am-text);
    }

    /* Statistics */
    .am-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .am-stat-card {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        padding: 19px;
        border: 1px solid var(--am-border);
        border-radius: 11px;
        background: #fff;
    }

    .am-stat-icon,
    .am-role-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: var(--am-blue-light);
        color: var(--am-blue);
    }

    .am-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        font-size: 18px;
    }

    .am-stat-icon.am-green {
        background: #eaf8ef;
        color: #219653;
    }

    .am-stat-icon.am-orange {
        background: #fff5e7;
        color: #c47a13;
    }

    .am-stat-info {
        display: flex;
        flex-direction: column;
        gap: 3px;
        min-width: 0;
    }

    .am-stat-info span {
        color: #64748b;
        font-size: 12px;
    }

    .am-stat-info strong {
        font-size: 25px;
        line-height: 1.25;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
    }

    .am-stat-info small {
        color: #94a3b8;
        font-size: 11px;
    }

    /* Panels */
    .am-panel {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        margin-bottom: 22px;
        border: 1px solid var(--am-border);
        border-radius: 11px;
        background: #fff;
        overflow: hidden;
    }

    .am-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 20px 22px 17px;
    }

    .am-panel-heading h2 {
        margin: 0 0 5px;
        font-size: 16px;
        line-height: 1.4;
        font-weight: 600;
        letter-spacing: -.2px;
    }

    /* Role cards */
    .am-role-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        padding: 0 22px 22px;
    }

    .am-role-card {
        display: grid;
        grid-template-columns: 39px minmax(0, 1fr);
        grid-template-rows: auto auto;
        align-items: center;
        gap: 4px 11px;
        min-width: 0;
        padding: 13px;
        border: 1px solid var(--am-border);
        border-radius: 9px;
        background: #fff;
        color: var(--am-text);
        transition: border-color .18s, background .18s;
    }

    .am-role-card:hover,
    .am-role-card.am-role-active {
        border-color: #8cb3ff;
        background: #f5f8ff;
    }

    .am-role-icon {
        grid-row: 1 / 3;
        width: 39px;
        height: 39px;
        border-radius: 9px;
        font-size: 15px;
    }

    .am-role-name {
        overflow-wrap: anywhere;
        font-size: 12px;
        font-weight: 600;
    }

    .am-role-count {
        color: var(--am-muted);
        font-size: 12px;
        font-variant-numeric: tabular-nums;
    }

    /* Search and filters */
    .am-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        min-width: 0;
        padding: 0 22px 19px;
    }

    .am-search {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1 1 220px;
        min-width: 0;
        padding: 0 12px;
        border: 1px solid #dfe5ed;
        border-radius: 7px;
        background: #fff;
        color: #94a3b8;
    }

    .am-search:focus-within {
        border-color: var(--am-blue);
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .09);
    }

    .am-search input {
        width: 100%;
        min-width: 0;
        min-height: 40px;
        padding: 9px 0;
        border: 0;
        outline: none;
        background: transparent;
        color: var(--am-text);
        font-family: inherit;
        font-size: 14px;
    }

    .am-filters select {
        width: auto;
        max-width: 100%;
        min-width: 0;
        min-height: 42px;
        padding: 9px 30px 9px 11px;
        border: 1px solid #dfe5ed;
        border-radius: 7px;
        background: #fff;
        color: #475569;
        font-family: inherit;
        font-size: 12px;
    }

    .am-filter-btn {
        min-height: 42px;
        padding: 10px 15px;
        border: 1px solid var(--am-blue);
        background: var(--am-blue);
        color: #fff;
    }

    .am-filter-btn:hover {
        background: var(--am-blue-dark);
    }

    .am-reset-btn {
        min-height: 38px;
        padding: 9px 12px;
        border: 1px solid var(--am-border);
        background: #fff;
        color: #475569;
        font-size: 12px;
    }

    .am-reset-btn:hover {
        background: #f8fafc;
    }

    /* Table: no forced 970px width */
    .am-table-wrap {
        width: 100%;
        max-width: 100%;
        min-width: 0;
        overflow: visible;
    }

    .am-table {
        width: 100%;
        max-width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        text-align: left;
    }

    .am-table th,
    .am-table td {
        min-width: 0;
        overflow-wrap: anywhere;
        word-break: normal;
    }

    .am-table thead {
        background: #f8fafc;
    }

    .am-table th {
        padding: 13px 10px;
        border-top: 1px solid #edf0f5;
        border-bottom: 1px solid #edf0f5;
        color: #748196;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .25px;
        text-transform: uppercase;
    }

    .am-table td {
        padding: 13px 10px;
        border-bottom: 1px solid #f0f2f6;
        color: #536176;
        font-size: 12px;
        white-space: normal;
    }

    .am-table th:nth-child(1) { width: 23%; }
    .am-table th:nth-child(2) { width: 13%; }
    .am-table th:nth-child(3) { width: 12%; }
    .am-table th:nth-child(4) { width: 13%; }
    .am-table th:nth-child(5) { width: 13%; }
    .am-table th:nth-child(6) { width: 12%; }
    .am-table th:nth-child(7) { width: 14%; }

    .am-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .am-table tbody tr:hover {
        background: #fbfcff;
    }

    .am-member {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .am-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #eaf1ff;
        color: #285fce;
        font-size: 13px;
        font-weight: 600;
    }

    .am-member-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .am-member-details strong,
    .am-member-details span {
        display: block;
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .am-member-details strong {
        color: #273449;
        font-size: 12px;
        font-weight: 600;
    }

    .am-member-details span {
        color: #8490a2;
        font-size: 11px;
    }

    .am-role-badge,
    .am-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        max-width: 100%;
        padding: 5px 7px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .am-role-badge {
        background: #edf3ff;
        color: #315fc0;
    }

    .am-status-success {
        background: #eaf8ef;
        color: #16834b;
    }

    .am-status-pending {
        background: #fff5e5;
        color: #a7670d;
    }

    .am-status-danger {
        background: #fff0f0;
        color: #c43d46;
    }

    .am-status-neutral {
        background: #f1f5f9;
        color: #64748b;
    }

    .am-view-btn {
        padding: 7px 12px;
        background: var(--am-blue);
        color: #fff;
        font-size: 11.5px;
        border: 1px solid var(--am-blue);
    }

    .am-view-btn:hover {
        background: var(--am-blue-dark);
        border-color: var(--am-blue-dark);
        color: #fff;
    }

    .am-action-cell {
        text-align: center;
    }

    /* Empty state */
    .am-empty {
        padding: 42px 15px;
        text-align: center;
    }

    .am-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        margin-bottom: 12px;
        border-radius: 50%;
        background: #edf3ff;
        color: #6c91dc;
        font-size: 20px;
    }

    .am-empty h3 {
        margin: 0 0 6px;
        color: var(--am-text);
        font-size: 16px;
        font-weight: 600;
    }

    .am-empty p {
        margin: 0 0 17px;
        color: var(--am-muted);
        font-size: 12px;
    }

    /* Pagination */
    .am-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
        max-width: 100%;
        min-width: 0;
        padding: 16px 18px;
        border-top: 1px solid #edf0f5;
        background: #fff;
        color: var(--am-muted);
        font-size: 12px;
    }

    .am-pagination-info {
        line-height: 1.6;
    }

    .am-pagination-info strong {
        color: #263449;
        font-weight: 600;
    }

    .am-pagination-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 5px;
        min-width: 0;
        max-width: 100%;
    }

    .am-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        border: 1px solid #e1e7f0;
        border-radius: 7px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 500;
        line-height: 1;
        white-space: nowrap;
        transition: background .18s, border-color .18s, color .18s;
    }

    a.am-page-btn:hover {
        border-color: var(--am-blue);
        background: #edf4ff;
        color: var(--am-blue-dark);
    }

    .am-page-btn.am-page-current {
        border-color: var(--am-blue);
        background: var(--am-blue);
        color: #fff;
        font-weight: 600;
    }

    .am-page-btn.am-page-disabled {
        background: #f8fafc;
        color: #b8c1ce;
        cursor: not-allowed;
    }

    .am-page-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 12px;
        color: #94a3b8;
    }

    .am-page-btn:focus-visible {
        outline: 2px solid var(--am-blue);
        outline-offset: 2px;
    }

    /* Tablet */
    @media (max-width: 1100px) {
        .am-page {
            padding: 20px 16px;
        }

        .am-role-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .am-stats {
            gap: 11px;
        }

        .am-stat-card {
            padding: 15px;
        }

        .am-filters select {
            flex: 1 1 145px;
        }

        .am-table th,
        .am-table td {
            padding: 10px 7px;
        }

        .am-role-badge,
        .am-status {
            font-size: 9px;
            padding: 4px 5px;
        }
    }

    /* Mobile */
    @media (max-width: 700px) {
        .am-page {
            padding: 16px 12px;
        }

        .am-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 18px;
        }

        .am-stats {
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 16px;
        }

        .am-stat-card {
            padding: 14px;
        }

        .am-stat-info strong {
            font-size: 22px;
        }

        .am-panel {
            margin-bottom: 16px;
        }

        .am-panel-heading {
            padding: 16px 13px 13px;
        }

        .am-role-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
            padding: 0 13px 15px;
        }

        .am-role-card {
            grid-template-columns: 30px minmax(0, 1fr);
            gap: 4px 7px;
            padding: 9px;
        }

        .am-role-icon {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .am-role-name {
            font-size: 11px;
        }

        .am-filters {
            align-items: stretch;
            flex-direction: column;
            padding: 0 13px 15px;
        }

        .am-search,
        .am-filters select,
        .am-filter-btn {
            width: 100%;
            min-width: 0;
            flex: auto;
        }

        .am-reset-btn {
            align-self: flex-start;
        }

        .am-table {
            table-layout: auto;
        }

        .am-table th {
            font-size: 9px;
            letter-spacing: 0;
        }

        .am-table th,
        .am-table td {
            padding: 9px 6px;
            font-size: 10px;
        }

        .am-member {
            gap: 5px;
        }

        .am-avatar {
            width: 27px;
            height: 27px;
            font-size: 11px;
        }

        .am-member-details strong,
        .am-member-details span {
            font-size: 10px;
        }

        .am-role-badge,
        .am-status {
            padding: 4px;
            font-size: 9px;
        }

        .am-view-btn {
            padding: 6px;
            font-size: 10px;
        }

        .am-pagination {
            align-items: flex-start;
            flex-direction: column;
            padding: 13px;
        }

        .am-pagination-controls {
            justify-content: flex-start;
            gap: 4px;
        }

        .am-page-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 6px;
        }
    }

    @media (max-width: 380px) {
        .am-role-grid {
            grid-template-columns: 1fr;
        }

        .am-pagination-controls {
            gap: 3px;
        }

        .am-page-btn {
            min-width: 27px;
            height: 29px;
            padding: 0 5px;
        }
    }

    /*
     * Prevent this page from creating a horizontal scrollbar.
     * The layout's sidebar/header may also need their own overflow fix
     * if they extend beyond the viewport.
     */
    html,
    body {
        max-width: 100%;
    }

    .am-page {
        overflow-x: clip;
    }
</style>


{{-- MEMBER DETAILS POPUP: reuses the existing show.blade.php content --}}
<div class="am-member-modal" id="amMemberModal" aria-hidden="true">
    <div class="am-member-modal-backdrop" data-am-close></div>
    <section class="am-member-modal-card" role="dialog" aria-modal="true" aria-labelledby="amMemberModalTitle">
        <header class="am-member-modal-header">
            <div>
                <h2 id="amMemberModalTitle">Member Details</h2>
                <p>Account and registration information</p>
            </div>
            <button type="button" class="am-member-modal-close" data-am-close aria-label="Close member details">&times;</button>
        </header>
        <div class="am-member-modal-content" id="amMemberModalContent">
            <div class="am-member-modal-loading"><i class="fa-solid fa-spinner fa-spin"></i> Loading member details...</div>
        </div>
    </section>
</div>

<style>
    .am-member-modal, .am-member-modal * { box-sizing: border-box; }
    .am-member-modal { position: fixed; inset: 0; z-index: 100000; display: none; align-items: center; justify-content: center; padding: 20px; }
    .am-member-modal.am-visible { display: flex; }
    .am-member-modal-backdrop { position: absolute; inset: 0; background: rgba(15, 23, 42, .64); backdrop-filter: blur(3px); }
    .am-member-modal-card { position: relative; z-index: 1; display: flex; flex-direction: column; width: min(920px, 100%); max-height: 91vh; overflow: hidden; border: 1px solid #dbeafe; border-radius: 16px; background: #f8fafc; box-shadow: 0 25px 80px rgba(15, 23, 42, .28); animation: amMemberModalIn .18s ease-out; }
    .am-member-modal-header { display: flex; align-items: center; justify-content: space-between; gap: 15px; flex: 0 0 auto; padding: 18px 24px; border-bottom: 1px solid #dbeafe; background: linear-gradient(135deg, #2563eb 0%, #3376f2 100%); }
    .am-member-modal-header h2 { margin: 0 0 3px; color: #ffffff; font-size: 18px; font-weight: 600; }
    .am-member-modal-header p { margin: 0; color: #dbeafe; font-size: 12px; }
    .am-member-modal-close { display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; width: 36px; height: 36px; border: 1px solid rgba(255,255,255,.35); border-radius: 9px; background: rgba(255,255,255,.15); color: #ffffff; font-size: 24px; line-height: 1; cursor: pointer; }
    .am-member-modal-close:hover { background: rgba(255,255,255,.28); color: #ffffff; }
    .am-member-modal-content { min-height: 180px; overflow: auto; padding: 20px; background: #ffffff; }
    .am-member-modal-loading { display: flex; align-items: center; justify-content: center; gap: 10px; min-height: 160px; color: #64748b; font-size: 13px; }
    .am-member-modal-error { padding: 30px 18px; color: #b4232f; text-align: center; }
    .am-member-modal-error i { display: block; margin-bottom: 10px; font-size: 25px; }
    .am-member-modal-content .amd-page { padding: 0 !important; width: 100%; max-width: 100%; }
    .am-member-modal-content .amd-heading { display: none !important; }
    .am-member-modal-content .amd-profile-card, .am-member-modal-content .amd-section { margin-bottom: 14px; }
    body.am-member-modal-open { overflow: hidden; }
    @keyframes amMemberModalIn { from { opacity: 0; transform: translateY(8px) scale(.99); } to { opacity: 1; transform: translateY(0) scale(1); } }
    @media (max-width: 600px) { .am-member-modal { padding: 8px; } .am-member-modal-card { max-height: 94vh; border-radius: 12px; } .am-member-modal-header { padding: 14px 15px; } .am-member-modal-content { padding: 9px; } }
</style>

<script>
(function () {
    const modal = document.getElementById('amMemberModal');
    const content = document.getElementById('amMemberModalContent');
    const title = document.getElementById('amMemberModalTitle');
    if (!modal || !content || !title) return;

    let previousFocus = null;
    let requestNumber = 0;

    function openModal() {
        previousFocus = document.activeElement;
        modal.classList.add('am-visible');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('am-member-modal-open');
        const closeButton = modal.querySelector('.am-member-modal-close');
        if (closeButton) closeButton.focus();
    }

    function closeModal() {
        requestNumber++;
        modal.classList.remove('am-visible');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('am-member-modal-open');
        content.innerHTML = '<div class="am-member-modal-loading"><i class="fa-solid fa-spinner fa-spin"></i> Loading member details...</div>';
        if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
    }

    document.querySelectorAll('.am-open-member').forEach(function (button) {
        button.addEventListener('click', async function () {
            const url = button.getAttribute('data-url');
            if (!url) return;
            const thisRequest = ++requestNumber;
            title.textContent = (button.getAttribute('data-name') || 'Member') + ' — Details';
            content.innerHTML = '<div class="am-member-modal-loading"><i class="fa-solid fa-spinner fa-spin"></i> Loading member details...</div>';
            openModal();

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }
                });
                if (!response.ok) throw new Error(response.status === 404 ? 'Member details were not found.' : 'Unable to load member details.');
                const html = await response.text();
                if (thisRequest !== requestNumber) return;

                const parsed = new DOMParser().parseFromString(html, 'text/html');
                const details = parsed.querySelector('.amd-page');
                if (!details) throw new Error('The member details page could not be found in the response. Check that the member route opens the existing show view.');

                // Reuse the existing details markup and styles; no extra Blade partial is needed.
                const styles = Array.from(parsed.querySelectorAll('style'))
                    .map(function (style) { return style.textContent || ''; })
                    .join('\n');
                content.innerHTML = '';
                if (styles) {
                    const styleElement = document.createElement('style');
                    styleElement.textContent = styles;
                    content.appendChild(styleElement);
                }
                content.appendChild(details.cloneNode(true));
            } catch (error) {
                if (thisRequest !== requestNumber) return;
                content.innerHTML = '';
                const errorBox = document.createElement('div');
                errorBox.className = 'am-member-modal-error';
                const icon = document.createElement('i');
                icon.className = 'fa-solid fa-circle-exclamation';
                const message = document.createElement('div');
                message.textContent = error.message || 'An error occurred while loading this member.';
                errorBox.append(icon, message);
                content.appendChild(errorBox);
            }
        });
    });

    modal.querySelectorAll('[data-am-close]').forEach(function (element) {
        element.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('am-visible')) closeModal();
    });
})();
</script>

@endsection