@extends('admin.layout.app')

@section('title', 'Active Mentorships')
@section('page-title', 'Active Mentorships')
@section('content')
<div class="am-page">
    <div class="am-container">

        {{-- Page Header --}}
        <div class="am-header">
            <div>
                <div class="am-eyebrow">MENTORSHIP MANAGEMENT</div>
                <h1>Active Mentorships</h1>
                <p>View and monitor all currently active mentorships.</p>
            </div>

            <a href="{{ url()->previous() }}" class="am-back-btn">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="am-alert" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span>{{ session('success') }}</span>
                <button type="button"
                        onclick="this.parentElement.remove()"
                        aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        @endif

        {{-- Summary --}}
        <div class="am-summary">
            <div>
                <span class="am-summary-label">Total Active Mentorships</span>
                <div class="am-summary-value">
                    {{ $mentorships->total() }}
                </div>
            </div>

            <span class="am-live">
                <span></span> Currently active
            </span>
        </div>

        {{-- Mentorship Records --}}
        <section class="am-records">

            <div class="am-records-header">
                <div>
                    <h2>Mentorship Records</h2>
                    <p>Mentor details, career goals, and session progress.</p>
                </div>

                <span class="am-count">
                    {{ $mentorships->total() }} records
                </span>
            </div>

            @if($mentorships->count())

                <div class="table-responsive am-table-wrapper">
                    <table class="table am-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="am-number-col">#</th>
                                <th>MENTOR</th>
                                <th>CAREER GOAL</th>
                                <th>SESSIONS</th>
                                <th>STARTED</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($mentorships as $mentorship)
                                <tr>
                                    {{-- Number --}}
                                    <td class="am-number">
                                        {{ $mentorships->firstItem() + $loop->index }}
                                    </td>

                                    {{-- Mentor --}}
                                    <td>
                                        <div class="am-person">
                                            <div class="am-avatar am-mentor">
                                                {{ strtoupper(substr($mentorship->mentor?->name ?? 'M', 0, 1)) }}
                                            </div>

                                            <div class="am-person-info">
                                                <span class="am-name">
                                                    {{ $mentorship->mentor?->name ?? 'N/A' }}
                                                </span>

                                                <span class="am-email">
                                                    {{ $mentorship->mentor?->email ?? 'Mentor' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Career Goal --}}
                                    <td>
                                        <div class="am-goal">
                                            {{ $mentorship->career_goal ?: 'Not specified' }}
                                        </div>
                                    </td>

                                    {{-- Sessions --}}
                                    <td>
                                        <div class="am-sessions">
                                            <span class="am-session-icon">
                                                <i class="bi bi-calendar2-check"></i>
                                            </span>
                                            <strong>{{ $mentorship->sessions_count ?? 0 }}</strong>
                                            <span>sessions</span>
                                        </div>
                                    </td>

                                    {{-- Started --}}
                                    <td class="am-date">
                                        {{ $mentorship->started_at?->format('d M Y') ?? 'N/A' }}
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        <span class="am-status">
                                            <span class="am-status-dot"></span>
                                            {{ strtoupper($mentorship->status ?? 'ACTIVE') }}
                                        </span>
                                    </td>

                                    {{-- Action --}}
                                    <td>
                                        <a href="{{ route('admin.mentorship.active.show', $mentorship) }}"
                                           class="am-view-btn">
                                            View <i class="bi bi-arrow-up-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="am-pagination">
                    <div class="am-pagination-info">
                        Showing
                        <strong>{{ $mentorships->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $mentorships->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $mentorships->total() }}</strong>
                        mentorships
                    </div>

                    <div class="am-pagination-links">
                        {{ $mentorships->links() }}
                    </div>
                </div>

            @else
                {{-- Empty State --}}
                <div class="am-empty">
                    <div class="am-empty-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h3>No Active Mentorships</h3>
                    <p>There are currently no active mentorships to display.</p>
                </div>
            @endif

        </section>
    </div>
</div>

<style>
/* Active Mentorships — isolated styles */

.am-page {
    --am-primary: #3376f2;
    --am-text: #172033;
    --am-muted: #7c879b;
    --am-border: #e8edf5;

    width: 100%;
    min-height: 100vh;
    padding: 28px 24px 40px;
    background: #f7f9fc;
    color: var(--am-text);
}

.am-container {
    width: 100%;
    max-width: none;
    margin: 0;
    padding: 0;
}

/* Header */

.am-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    margin-bottom: 24px;
}

.am-eyebrow {
    margin-bottom: 6px;
    color: var(--am-primary);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
}

.am-header h1 {
    margin: 0 0 7px;
    color: var(--am-text);
    font-size: 26px;
    font-weight: 600;
    letter-spacing: -.5px;
}

.am-header p {
    margin: 0;
    color: var(--am-muted);
    font-size: 13px;
    line-height: 1.6;
}

.am-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    border: 1px solid #dfe5ef;
    border-radius: 8px;
    background: #fff;
    color: #46536a;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s ease;
}

.am-back-btn:hover {
    background: #edf3ff;
    color: var(--am-primary);
    border-color: #cbdcff;
}

/* Success */

.am-alert {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 20px;
    padding: 13px 16px;
    border: 1px solid #ccebd8;
    border-radius: 8px;
    background: #f0fbf4;
    color: #217744;
    font-size: 13px;
}

.am-alert > span {
    flex: 1;
}

.am-alert button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 6px;
    background: transparent;
    color: inherit;
    cursor: pointer;
}

.am-alert button:hover {
    background: #dff5e7;
}

/* Summary */

.am-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 24px;
    padding: 18px 20px;
    border: 1px solid var(--am-border);
    border-radius: 10px;
    background: #fff;
}

.am-summary-label {
    display: block;
    margin-bottom: 5px;
    color: var(--am-muted);
    font-size: 12px;
}

.am-summary-value {
    color: var(--am-text);
    font-size: 28px;
    line-height: 1.2;
    font-weight: 700;
}

.am-live {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 11px;
    border-radius: 6px;
    background: #effaf3;
    color: #218449;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.am-live > span,
.am-status-dot {
    width: 7px;
    height: 7px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #25a45a;
}

/* Records */

.am-records {
    width: 100%;
    overflow: hidden;
    border: 1px solid var(--am-border);
    border-radius: 11px;
    background: #fff;
}

.am-records-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 22px 24px;
    border-bottom: 1px solid var(--am-border);
}

.am-records-header h2 {
    margin: 0 0 7px;
    color: var(--am-text);
    font-size: 19px;
    font-weight: 600;
}

.am-records-header p {
    margin: 0;
    color: var(--am-muted);
    font-size: 13px;
    line-height: 1.6;
}

.am-count {
    padding: 8px 11px;
    border: 1px solid #e6ecf6;
    border-radius: 7px;
    background: #f8faff;
    color: #596781;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

/* Table */

.am-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.am-table {
    width: 100%;
    min-width: 850px;
    border-collapse: separate;
    border-spacing: 0;
}

.am-table thead th {
    padding: 16px 17px;
    border-bottom: 1px solid var(--am-border);
    background: #f8faff;
    color: #8490a6;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .55px;
    white-space: nowrap;
}

.am-table tbody td {
    padding: 17px;
    border-bottom: 1px solid #edf0f6;
    color: #46516a;
    font-size: 12px;
    vertical-align: middle;
}

.am-table tbody tr {
    background: #fff;
    transition: background .15s ease;
}

.am-table tbody tr:nth-child(even) {
    background: #fbfcff;
}

.am-table tbody tr:hover {
    background: #f4f7ff;
}

.am-table tbody tr:last-child td {
    border-bottom: 0;
}

.am-number-col {
    width: 55px;
}

.am-number {
    color: #8994a8 !important;
    font-weight: 600;
}

/* Mentor */

.am-person {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 175px;
}

.am-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 700;
}

.am-mentor {
    background: #e8f8f2;
    color: #15976c;
}

.am-person-info {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.am-name {
    color: #202b40;
    font-size: 13px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.am-email {
    color: #8994a8;
    font-size: 11px;
    overflow-wrap: anywhere;
}

/* Career Goal */

.am-goal {
    max-width: 240px;
    color: #56627a;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

/* Sessions */

.am-sessions {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.am-session-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #eef3ff;
    color: var(--am-primary);
}

.am-sessions strong {
    color: #26334b;
    font-size: 14px;
}

.am-sessions > span:last-child {
    color: #8994a8;
    font-size: 11px;
}

.am-date {
    color: #69758b !important;
    white-space: nowrap;
}

/* Status */

.am-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 10px;
    border: 1px solid #d8f0e1;
    border-radius: 7px;
    background: #effaf3;
    color: #218449;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

/* View Action */

.am-view-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid #d8e5ff;
    border-radius: 7px;
    background: #f1f6ff;
    color: #2867e8;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s ease;
}

.am-view-btn:hover {
    border-color: var(--am-primary);
    background: var(--am-primary);
    color: #fff;
}

/* Pagination */

.am-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding: 18px 23px;
    border-top: 1px solid var(--am-border);
    background: #fff;
}

.am-pagination-info {
    color: #8994a8;
    font-size: 12px;
}

.am-pagination-info strong {
    color: #46516a;
    font-weight: 700;
}

.am-pagination-links nav {
    margin: 0;
}

.am-pagination-links nav > div:first-child {
    display: none;
}

.am-pagination-links nav > div:last-child {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 5px;
}

.am-pagination-links nav a,
.am-pagination-links nav span[aria-current="page"] span,
.am-pagination-links nav span[aria-disabled="true"] span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    min-height: 34px;
    padding: 5px 10px;
    border: 1px solid #e3e9f3;
    border-radius: 7px;
    background: #fff;
    color: #596781;
    font-size: 12px;
    text-decoration: none;
    box-shadow: none;
}

.am-pagination-links nav a:hover {
    border-color: #b9d0ff;
    background: #f1f6ff;
    color: var(--am-primary);
}

.am-pagination-links nav span[aria-current="page"] span {
    border-color: var(--am-primary);
    background: var(--am-primary);
    color: #fff;
}

.am-pagination-links nav span[aria-disabled="true"] span {
    opacity: .45;
}

/* Empty State */

.am-empty {
    padding: 55px 20px;
    text-align: center;
}

.am-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 64px;
    height: 64px;
    margin: 0 auto 17px;
    border-radius: 18px;
    background: #edf3ff;
    color: var(--am-primary);
    font-size: 27px;
}

.am-empty h3 {
    margin: 0 0 9px;
    color: #202b40;
    font-size: 18px;
    font-weight: 600;
}

.am-empty p {
    margin: 0;
    color: #8490a5;
    font-size: 13px;
}

/* Responsive */

@media (max-width: 767px) {
    .am-page {
        padding: 20px 13px 30px;
    }

    .am-header {
        align-items: flex-start;
    }

    .am-header h1 {
        font-size: 22px;
    }

    .am-header p {
        max-width: 270px;
    }

    .am-back-btn {
        padding: 9px 11px;
    }

    .am-summary {
        padding: 16px;
    }

    .am-summary-value {
        font-size: 24px;
    }

    .am-live {
        padding: 7px 9px;
        font-size: 10px;
    }

    .am-records-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 18px;
    }

    .am-records-header h2 {
        font-size: 17px;
    }

    .am-pagination {
        align-items: flex-start;
        flex-direction: column;
        padding: 16px;
    }

    .am-pagination-links {
        max-width: 100%;
        overflow-x: auto;
    }
}

@media (max-width: 420px) {
    .am-header {
        flex-wrap: wrap;
    }

    .am-back-btn {
        margin-left: auto;
    }

    .am-summary {
        align-items: flex-start;
    }
}
</style>
@endsection
