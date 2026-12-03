@extends('layouts.app')

@section('title', 'Work Report Analysis')

@section('content')
<div class="wra-page">
    <div class="wra-container">

        {{-- Page Header --}}
        <div class="wra-header">
            <div class="wra-header-content">
                <div class="wra-eyebrow">
                    <span class="wra-eyebrow-icon">
                        <i class="fas fa-chart-line"></i>
                    </span>
                    FREELANCER MANAGEMENT
                </div>

                <h1>Work Report Analysis</h1>

                <p>
                    Monitor freelancer progress, track report submissions,
                    and identify contracts that need attention.
                </p>
            </div>

            <div class="wra-header-icon">
                <i class="fas fa-chart-pie"></i>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="wra-summary-grid">

            <div class="wra-summary-card">
                <div class="wra-summary-top">
                    <span class="wra-summary-label">Active Contracts</span>
                    <span class="wra-summary-icon wra-icon-blue">
                        <i class="fas fa-file-contract"></i>
                    </span>
                </div>
                <div class="wra-summary-value">
                    {{ $summary['total'] }}
                </div>
                <div class="wra-summary-note">Contracts being monitored</div>
            </div>

            <div class="wra-summary-card">
                <div class="wra-summary-top">
                    <span class="wra-summary-label">On Track</span>
                    <span class="wra-summary-icon wra-icon-green">
                        <i class="fas fa-check-circle"></i>
                    </span>
                </div>
                <div class="wra-summary-value wra-text-green">
                    {{ $summary['on_track'] }}
                </div>
                <div class="wra-summary-note">Progress is on schedule</div>
            </div>

            <div class="wra-summary-card">
                <div class="wra-summary-top">
                    <span class="wra-summary-label">Need Attention</span>
                    <span class="wra-summary-icon wra-icon-red">
                        <i class="fas fa-exclamation-circle"></i>
                    </span>
                </div>
                <div class="wra-summary-value {{ $summary['attention'] ? 'wra-text-red' : '' }}">
                    {{ $summary['attention'] }}
                </div>
                <div class="wra-summary-note">Require closer monitoring</div>
            </div>

            <div class="wra-summary-card">
                <div class="wra-summary-top">
                    <span class="wra-summary-label">Average Submission</span>
                    <span class="wra-summary-icon wra-icon-purple">
                        <i class="fas fa-chart-bar"></i>
                    </span>
                </div>
                <div class="wra-summary-value">
                    {{ $summary['avg_rate'] === null ? '—' : $summary['avg_rate'] . '%' }}
                </div>
                <div class="wra-summary-note">Report submission rate</div>
            </div>

        </div>

        {{-- Filter Section --}}
        <div class="wra-filter-panel">
            <div class="wra-filter-heading">
                <div>
                    <h2>Contract Reports</h2>
                    <p>Filter contracts by their current progress status.</p>
                </div>

                <span class="wra-filter-icon">
                    <i class="fas fa-sliders-h"></i>
                </span>
            </div>

            <div class="wra-filter-list">
                @foreach ([
                    null => 'All Contracts',
                    'attention' => 'Need Attention',
                    'on_track' => 'On Track',
                    'completed' => 'Completed',
                    'not_started' => 'Not Started'
                ] as $key => $text)
                    <a
                        href="{{ route('employer.work-reports.index', $key ? ['status' => $key] : []) }}"
                        class="wra-filter-chip {{ ($filter ?? null) === $key ? 'is-active' : '' }}"
                    >
                        @if ($key === null)
                            <i class="fas fa-layer-group"></i>
                        @elseif ($key === 'attention')
                            <i class="fas fa-exclamation-circle"></i>
                        @elseif ($key === 'on_track')
                            <i class="fas fa-check-circle"></i>
                        @elseif ($key === 'completed')
                            <i class="fas fa-flag-checkered"></i>
                        @else
                            <i class="fas fa-hourglass-start"></i>
                        @endif

                        {{ $text }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Contract List --}}
        <div class="wra-contract-list">

            @forelse ($rows as $row)
                @php
                    $bid = $row['bid'];
                    $a = $row['a'];

                    $title = $bid->project?->title
                        ?? ('Project #' . $bid->project_id);

                    $who = $bid->freelancer?->user?->name
                        ?? 'Freelancer';

                    $latest = max(0, min(100, (float) ($a['latest'] ?? 0)));
                    $expected = max(0, min(100, (float) ($a['expected'] ?? 0)));

                    $submitted = (int) ($a['submitted'] ?? 0);
                    $missed = (int) ($a['missed'] ?? 0);
                    $totalReports = $submitted + $missed;

                    $lastReport = $a['last_report'] ?? null;
                    $startDate = $a['start'] ?? null;
                    $endDate = $a['end'] ?? null;
                @endphp

                <a
                    href="{{ route('employer.work-reports.show', $bid->id) }}"
                    class="wra-contract-card"
                >
                    {{-- Card Header --}}
                    <div class="wra-card-header">
                        <div class="wra-project-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>

                        <div class="wra-project-info">
                            <h3>{{ $title }}</h3>

                            <div class="wra-freelancer-name">
                                <span class="wra-person-icon">
                                    <i class="fas fa-user"></i>
                                </span>
                                {{ $who }}
                            </div>
                        </div>

                        <div class="wra-status-area">
                            @include(
                                'employers.freelance-bid.work-report.status',
                                [
                                    'status' => $a['status'],
                                    'label' => $a['status_label']
                                ]
                            )

                            <span class="wra-card-arrow">
                                <i class="fas fa-arrow-up-right-from-square"></i>
                            </span>
                        </div>
                    </div>

                    {{-- Progress Section --}}
                    <div class="wra-progress-section">
                        <div class="wra-progress-heading">
                            <div>
                                <span class="wra-section-label">WORK PROGRESS</span>
                                <h4>Reported vs Expected</h4>
                            </div>

                            <div class="wra-progress-values">
                                <span class="wra-reported-value">
                                    {{ $latest }}%
                                </span>
                                <span class="wra-progress-divider">/</span>
                                <span class="wra-expected-value">
                                    {{ $expected }}%
                                </span>
                            </div>
                        </div>

                        <div
                            class="wra-progress-track"
                            role="img"
                            aria-label="Reported progress {{ $latest }} percent; expected progress {{ $expected }} percent"
                        >
                            <div
                                class="wra-progress-fill"
                                style="width: {{ $latest }}%"
                            ></div>

                            <div
                                class="wra-progress-marker"
                                style="left: {{ $expected }}%"
                                title="Expected progress: {{ $expected }}%"
                            ></div>
                        </div>

                        <div class="wra-progress-legend">
                            <span>
                                <span class="wra-legend-dot wra-dot-blue"></span>
                                Reported progress
                            </span>

                            <span>
                                <span class="wra-legend-dot wra-dot-gray"></span>
                                Expected progress
                            </span>
                        </div>
                    </div>

                    {{-- Report Statistics --}}
                    <div class="wra-stats-grid">

                        <div class="wra-stat-box">
                            <span class="wra-stat-icon wra-stat-blue">
                                <i class="fas fa-clipboard-check"></i>
                            </span>

                            <div>
                                <span class="wra-stat-label">Reports Submitted</span>
                                <strong>{{ $submitted }} <small>of {{ $totalReports }}</small></strong>
                            </div>
                        </div>

                        <div class="wra-stat-box">
                            <span class="wra-stat-icon {{ $missed ? 'wra-stat-red' : 'wra-stat-green' }}">
                                <i class="fas {{ $missed ? 'fa-exclamation-triangle' : 'fa-check' }}"></i>
                            </span>

                            <div>
                                <span class="wra-stat-label">Missed Reports</span>
                                <strong class="{{ $missed ? 'wra-text-red' : 'wra-text-green' }}">
                                    {{ $missed }}
                                </strong>
                            </div>
                        </div>

                        <div class="wra-stat-box">
                            <span class="wra-stat-icon wra-stat-purple">
                                <i class="fas fa-calendar-check"></i>
                            </span>

                            <div>
                                <span class="wra-stat-label">Last Report</span>
                                <strong>
                                    {{ $lastReport?->report_date?->format('M j, Y') ?? 'Not submitted' }}
                                </strong>
                            </div>
                        </div>

                        <div class="wra-stat-box">
                            <span class="wra-stat-icon wra-stat-orange">
                                <i class="fas fa-calendar-alt"></i>
                            </span>

                            <div>
                                <span class="wra-stat-label">Contract Period</span>
                                <strong>
                                    {{ $startDate?->format('M j') ?? '—' }}
                                    <span class="wra-date-separator">–</span>
                                    {{ $endDate?->format('M j, Y') ?? '—' }}
                                </strong>
                            </div>
                        </div>

                    </div>

                    {{-- Insight --}}
                    @if (!empty($a['insights']) && ($a['status'] ?? '') !== 'not_started')
                        <div class="wra-insight">
                            <span class="wra-insight-icon">
                                <i class="fas fa-lightbulb"></i>
                            </span>

                            <div>
                                <strong>Progress Insight</strong>
                                <p>{{ $a['insights'][0]['text'] }}</p>
                            </div>
                        </div>
                    @endif

                    {{-- Footer --}}
                    <div class="wra-card-footer">
                        <span>
                            <i class="fas fa-chart-line"></i>
                            View detailed work reports
                        </span>

                        <span class="wra-view-link">
                            View Details
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </a>

            @empty
                {{-- Empty State --}}
                <div class="wra-empty-state">
                    <div class="wra-empty-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>

                    <h2>No Contracts to Analyse</h2>

                    <p>
                        There are no contracts matching this filter yet.
                        Work reports will appear here once a freelancer
                        begins working under a contract.
                    </p>

                    @if (($filter ?? null) !== null)
                        <a
                            href="{{ route('employer.work-reports.index') }}"
                            class="wra-empty-button"
                        >
                            <i class="fas fa-arrow-left"></i>
                            View All Contracts
                        </a>
                    @endif
                </div>
            @endforelse

        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    .wra-page {
        --wra-ink: #25334a;
        --wra-text: #45546a;
        --wra-muted: #718096;
        --wra-border: #d6deea;
        --wra-border-soft: #e4e9f1;
        --wra-primary: #3376e8;
        --wra-primary-dark: #245fc7;
        --wra-primary-soft: #edf4ff;
        --wra-green: #18845b;
        --wra-red: #cf414b;
        --wra-purple: #7956c8;
        --wra-orange: #bd761c;

        width: 100%;
        min-height: 100vh;
        padding: 34px 24px 52px;
        background: #f5f7fb;
        color: var(--wra-ink);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 15px;
        line-height: 1.55;
    }

    .wra-page *,
    .wra-page *::before,
    .wra-page *::after {
        box-sizing: border-box;
    }

    .wra-container {
        width: 100%;
        max-width: 1120px;
        margin: 0 auto;
    }

    /* Header */
    .wra-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        margin-bottom: 27px;
        padding: 27px 30px;
        background: #fff;
        border: 1px solid var(--wra-border);
        border-radius: 18px;
        box-shadow: 0 3px 12px rgba(31, 50, 81, 0.035);
    }

    .wra-header-content {
        min-width: 0;
    }

    .wra-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 10px;
        color: var(--wra-primary-dark);
        font-size: 11px;
        font-weight: 750;
        letter-spacing: 1.15px;
    }

    .wra-eyebrow-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 27px;
        height: 27px;
        color: var(--wra-primary);
        background: var(--wra-primary-soft);
        border: 1px solid #d5e4ff;
        border-radius: 8px;
        font-size: 12px;
    }

    .wra-header h1 {
        margin: 0;
        color: var(--wra-ink);
        font-size: clamp(25px, 3vw, 30px);
        font-weight: 750;
        line-height: 1.3;
        letter-spacing: -0.8px;
    }

    .wra-header-content > p {
        margin: 9px 0 0;
        color: var(--wra-muted);
        font-size: 14px;
        line-height: 1.7;
    }

    .wra-header-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 68px;
        width: 68px;
        height: 68px;
        color: var(--wra-primary);
        background: #eef4ff;
        border: 1px solid #d5e3fb;
        border-radius: 17px;
        font-size: 28px;
    }

    /* Summary Cards */
    .wra-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .wra-summary-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 151px;
        padding: 19px 19px 17px;
        background: #fff;
        border: 1px solid var(--wra-border);
        border-radius: 15px;
        box-shadow: 0 2px 8px rgba(31, 50, 81, 0.025);
        transition: border-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .wra-summary-card:hover {
        border-color: #b9cce9;
        box-shadow: 0 5px 16px rgba(31, 50, 81, 0.06);
        transform: translateY(-2px);
    }

    .wra-summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .wra-summary-label {
        color: var(--wra-text);
        font-size: 13px;
        font-weight: 650;
        line-height: 1.5;
    }

    .wra-summary-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 37px;
        width: 37px;
        height: 37px;
        border-radius: 11px;
        font-size: 15px;
    }

    .wra-icon-blue {
        color: #3376e8;
        background: #edf4ff;
    }

    .wra-icon-green {
        color: #18845b;
        background: #e9f7f0;
    }

    .wra-icon-red {
        color: #cf414b;
        background: #fff0f0;
    }

    .wra-icon-purple {
        color: #7956c8;
        background: #f2edff;
    }

    .wra-summary-value {
        margin-top: 10px;
        color: var(--wra-ink);
        font-size: 30px;
        font-weight: 780;
        line-height: 1.15;
        letter-spacing: -0.7px;
        overflow-wrap: anywhere;
    }

    .wra-summary-note {
        margin-top: auto;
        padding-top: 8px;
        color: var(--wra-muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .wra-text-green {
        color: var(--wra-green) !important;
    }

    .wra-text-red {
        color: var(--wra-red) !important;
    }

    /* Filter Panel */
    .wra-filter-panel {
        margin-bottom: 22px;
        padding: 22px 23px;
        background: #fff;
        border: 1px solid var(--wra-border);
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(31, 50, 81, 0.025);
    }

    .wra-filter-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 17px;
    }

    .wra-filter-heading h2 {
        margin: 0;
        color: var(--wra-ink);
        font-size: 18px;
        font-weight: 750;
        letter-spacing: -0.25px;
    }

    .wra-filter-heading p {
        margin: 5px 0 0;
        color: var(--wra-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    .wra-filter-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 39px;
        width: 39px;
        height: 39px;
        color: var(--wra-primary);
        background: var(--wra-primary-soft);
        border: 1px solid #d7e5fb;
        border-radius: 11px;
        font-size: 15px;
    }

    .wra-filter-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 9px;
    }

    .wra-filter-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 39px;
        padding: 9px 14px;
        color: var(--wra-text);
        background: #fff;
        border: 1px solid #cfd8e5;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.4;
        text-decoration: none !important;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .wra-filter-chip i {
        font-size: 12px;
    }

    .wra-filter-chip:hover {
        color: var(--wra-primary-dark);
        background: #f2f7ff;
        border-color: #a9c5f5;
    }

    .wra-filter-chip.is-active {
        color: #fff;
        background: var(--wra-primary);
        border-color: var(--wra-primary);
        box-shadow: 0 3px 7px rgba(51, 118, 232, 0.16);
    }

    .wra-filter-chip.is-active:hover {
        color: #fff;
        background: var(--wra-primary-dark);
        border-color: var(--wra-primary-dark);
    }

    /* Contract List */
    .wra-contract-list {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .wra-contract-card {
        display: block;
        min-width: 0;
        padding: 23px 24px 0;
        color: inherit;
        background: #fff;
        border: 1px solid var(--wra-border);
        border-radius: 16px;
        text-decoration: none !important;
        box-shadow: 0 2px 8px rgba(31, 50, 81, 0.025);
        overflow: hidden;
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }

    .wra-contract-card:hover {
        color: inherit;
        border-color: #a9c5ee;
        box-shadow: 0 8px 24px rgba(31, 50, 81, 0.075);
        transform: translateY(-2px);
    }

    .wra-contract-card:focus-visible {
        outline: 3px solid rgba(51, 118, 232, 0.35);
        outline-offset: 3px;
    }

    .wra-card-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        min-width: 0;
    }

    .wra-project-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 47px;
        width: 47px;
        height: 47px;
        color: var(--wra-primary);
        background: #edf4ff;
        border: 1px solid #d9e7fc;
        border-radius: 13px;
        font-size: 18px;
    }

    .wra-project-info {
        flex: 1 1 auto;
        min-width: 0;
        padding-top: 1px;
    }

    .wra-project-info h3 {
        margin: 0;
        color: var(--wra-ink);
        font-size: 18px;
        font-weight: 750;
        line-height: 1.45;
        letter-spacing: -0.3px;
        overflow-wrap: anywhere;
    }

    .wra-freelancer-name {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
        margin-top: 5px;
        color: var(--wra-muted);
        font-size: 13px;
        font-weight: 500;
    }

    .wra-person-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 19px;
        height: 19px;
        color: #64748b;
        background: #f0f3f8;
        border-radius: 50%;
        font-size: 9px;
    }

    .wra-status-area {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex: 0 0 auto;
        flex-wrap: wrap;
        gap: 11px;
        max-width: 42%;
    }

    .wra-status-area > * {
        max-width: 100%;
    }

    .wra-card-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 31px;
        height: 31px;
        color: #718096;
        background: #f7f9fc;
        border: 1px solid var(--wra-border-soft);
        border-radius: 9px;
        font-size: 12px;
        transition: color 0.2s ease, background 0.2s ease;
    }

    .wra-contract-card:hover .wra-card-arrow {
        color: #fff;
        background: var(--wra-primary);
        border-color: var(--wra-primary);
    }

    /* Progress */
    .wra-progress-section {
        margin-top: 23px;
        padding: 18px 19px 15px;
        background: #f8faff;
        border: 1px solid #dce5f1;
        border-radius: 12px;
    }

    .wra-progress-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 16px;
    }

    .wra-section-label {
        display: block;
        margin-bottom: 3px;
        color: #7a879a;
        font-size: 10px;
        font-weight: 750;
        letter-spacing: 1px;
    }

    .wra-progress-heading h4 {
        margin: 0;
        color: var(--wra-ink);
        font-size: 14px;
        font-weight: 700;
    }

    .wra-progress-values {
        display: flex;
        align-items: baseline;
        gap: 6px;
        white-space: nowrap;
    }

    .wra-reported-value {
        color: var(--wra-primary-dark);
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .wra-progress-divider {
        color: #9aa6b7;
        font-size: 15px;
    }

    .wra-expected-value {
        color: #64748b;
        font-size: 16px;
        font-weight: 700;
    }

    .wra-progress-track {
        position: relative;
        height: 9px;
        background: #e1e7f0;
        border: 1px solid #d6deea;
        border-radius: 20px;
        overflow: visible;
    }

    .wra-progress-fill {
        position: relative;
        height: 100%;
        max-width: 100%;
        background: linear-gradient(90deg, #3376e8 0%, #5592f4 100%);
        border-radius: 20px;
        transition: width 0.35s ease;
    }

    .wra-progress-marker {
        position: absolute;
        top: -5px;
        width: 3px;
        height: 17px;
        background: #34445d;
        border: 1px solid #fff;
        border-radius: 3px;
        transform: translateX(-50%);
        box-shadow: 0 0 0 1px rgba(52, 68, 93, 0.15);
        z-index: 2;
    }

    .wra-progress-legend {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 17px;
        margin-top: 12px;
        color: #68778c;
        font-size: 11px;
        font-weight: 600;
    }

    .wra-progress-legend > span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .wra-legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    .wra-dot-blue {
        background: var(--wra-primary);
    }

    .wra-dot-gray {
        background: #64748b;
    }

    /* Report Statistics */
    .wra-stats-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 17px;
    }

    .wra-stat-box {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        min-height: 77px;
        padding: 13px 14px;
        background: #fff;
        border: 1px solid #d6deea;
        border-radius: 11px;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .wra-stat-box:hover {
        background: #fbfcff;
        border-color: #bdcde2;
    }

    .wra-stat-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        font-size: 14px;
    }

    .wra-stat-blue {
        color: #3376e8;
        background: #edf4ff;
    }

    .wra-stat-green {
        color: #18845b;
        background: #e9f7f0;
    }

    .wra-stat-red {
        color: #cf414b;
        background: #fff0f0;
    }

    .wra-stat-purple {
        color: #7956c8;
        background: #f2edff;
    }

    .wra-stat-orange {
        color: #bd761c;
        background: #fff5e7;
    }

    .wra-stat-box > div {
        flex: 1 1 auto;
        min-width: 0;
    }

    .wra-stat-label {
        display: block;
        margin-bottom: 3px;
        color: var(--wra-muted);
        font-size: 11px;
        font-weight: 600;
        line-height: 1.45;
    }

    .wra-stat-box strong {
        display: block;
        color: var(--wra-ink);
        font-size: 14px;
        font-weight: 750;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .wra-stat-box strong small {
        color: var(--wra-muted);
        font-size: 12px;
        font-weight: 600;
    }

    .wra-date-separator {
        padding: 0 2px;
        color: #94a0b1;
    }

    /* Insight */
    .wra-insight {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-top: 16px;
        padding: 14px 15px;
        background: #fff9ec;
        border: 1px solid #ead9b5;
        border-radius: 11px;
    }

    .wra-insight-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        color: #a66a13;
        background: #fff0cc;
        border-radius: 9px;
        font-size: 13px;
    }

    .wra-insight > div {
        min-width: 0;
    }

    .wra-insight strong {
        display: block;
        margin-bottom: 3px;
        color: #79521b;
        font-size: 12px;
        font-weight: 750;
    }

    .wra-insight p {
        margin: 0;
        color: #735d3b;
        font-size: 13px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    /* Card Footer */
    .wra-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 19px -24px 0;
        padding: 14px 24px;
        color: #68778c;
        background: #fafbfd;
        border-top: 1px solid #e0e6ef;
        font-size: 12px;
        font-weight: 600;
    }

    .wra-card-footer > span:first-child {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .wra-card-footer > span:first-child i {
        color: var(--wra-primary);
    }

    .wra-view-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--wra-primary-dark);
        font-weight: 750;
        white-space: nowrap;
    }

    .wra-view-link i {
        transition: transform 0.2s ease;
    }

    .wra-contract-card:hover .wra-view-link i {
        transform: translateX(3px);
    }

    /* Empty State */
    .wra-empty-state {
        padding: 56px 28px;
        text-align: center;
        background: #fff;
        border: 1px solid var(--wra-border);
        border-radius: 17px;
        box-shadow: 0 2px 8px rgba(31, 50, 81, 0.025);
    }

    .wra-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 70px;
        height: 70px;
        margin: 0 auto 19px;
        color: var(--wra-primary);
        background: #edf4ff;
        border: 1px solid #d7e5fb;
        border-radius: 20px;
        font-size: 27px;
    }

    .wra-empty-state h2 {
        margin: 0;
        color: var(--wra-ink);
        font-size: 21px;
        font-weight: 750;
    }

    .wra-empty-state p {
        max-width: 475px;
        margin: 10px auto 0;
        color: var(--wra-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .wra-empty-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 42px;
        margin-top: 22px;
        padding: 10px 17px;
        color: #fff !important;
        background: var(--wra-primary);
        border: 1px solid var(--wra-primary);
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }

    .wra-empty-button:hover {
        background: var(--wra-primary-dark);
        border-color: var(--wra-primary-dark);
    }

    /* Responsive Layout */
    @media (max-width: 900px) {
        .wra-page {
            padding: 27px 20px 40px;
        }

        .wra-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .wra-summary-card {
            min-height: 142px;
        }
    }

    @media (max-width: 600px) {
        .wra-page {
            padding: 19px 13px 32px;
            font-size: 14px;
        }

        .wra-header {
            gap: 12px;
            margin-bottom: 17px;
            padding: 20px 17px;
            border-radius: 14px;
        }

        .wra-eyebrow {
            font-size: 9px;
            letter-spacing: 0.8px;
        }

        .wra-eyebrow-icon {
            width: 24px;
            height: 24px;
            font-size: 10px;
        }

        .wra-header h1 {
            font-size: 23px;
            letter-spacing: -0.5px;
        }

        .wra-header-content > p {
            font-size: 13px;
            line-height: 1.65;
        }

        .wra-header-icon {
            flex-basis: 44px;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            font-size: 19px;
        }

        .wra-summary-grid {
            gap: 10px;
            margin-bottom: 17px;
        }

        .wra-summary-card {
            min-height: 130px;
            padding: 14px 13px;
            border-radius: 12px;
        }

        .wra-summary-label {
            font-size: 12px;
        }

        .wra-summary-icon {
            flex-basis: 30px;
            width: 30px;
            height: 30px;
            border-radius: 9px;
            font-size: 12px;
        }

        .wra-summary-value {
            margin-top: 8px;
            font-size: 26px;
        }

        .wra-summary-note {
            padding-top: 7px;
            font-size: 11px;
        }

        .wra-filter-panel {
            margin-bottom: 17px;
            padding: 17px 15px;
            border-radius: 13px;
        }

        .wra-filter-heading {
            margin-bottom: 13px;
        }

        .wra-filter-heading h2 {
            font-size: 17px;
        }

        .wra-filter-heading p {
            font-size: 12px;
        }

        .wra-filter-icon {
            flex-basis: 34px;
            width: 34px;
            height: 34px;
            font-size: 13px;
        }

        .wra-filter-list {
            gap: 8px;
        }

        .wra-filter-chip {
            min-height: 36px;
            padding: 8px 10px;
            gap: 6px;
            font-size: 12px;
        }

        .wra-contract-list {
            gap: 13px;
        }

        .wra-contract-card {
            padding: 17px 15px 0;
            border-radius: 13px;
        }

        .wra-card-header {
            gap: 10px;
        }

        .wra-project-icon {
            flex-basis: 39px;
            width: 39px;
            height: 39px;
            border-radius: 10px;
            font-size: 15px;
        }

        .wra-project-info h3 {
            font-size: 15px;
            line-height: 1.45;
        }

        .wra-freelancer-name {
            font-size: 12px;
        }

        .wra-status-area {
            gap: 6px;
            max-width: 43%;
        }

        .wra-card-arrow {
            display: none;
        }

        .wra-progress-section {
            margin-top: 17px;
            padding: 14px 12px 12px;
            border-radius: 10px;
        }

        .wra-progress-heading {
            gap: 8px;
            margin-bottom: 14px;
        }

        .wra-progress-heading h4 {
            font-size: 12px;
        }

        .wra-section-label {
            font-size: 9px;
        }

        .wra-reported-value {
            font-size: 19px;
        }

        .wra-expected-value {
            font-size: 14px;
        }

        .wra-progress-values {
            gap: 4px;
        }

        .wra-progress-legend {
            gap: 12px;
            font-size: 10px;
        }

        .wra-stats-grid {
            gap: 8px;
            margin-top: 12px;
        }

        .wra-stat-box {
            min-height: 72px;
            gap: 8px;
            padding: 10px 9px;
            border-radius: 9px;
        }

        .wra-stat-icon {
            flex-basis: 29px;
            width: 29px;
            height: 29px;
            border-radius: 8px;
            font-size: 11px;
        }

        .wra-stat-label {
            font-size: 10px;
        }

        .wra-stat-box strong {
            font-size: 12px;
        }

        .wra-stat-box strong small {
            font-size: 10px;
        }

        .wra-insight {
            gap: 9px;
            margin-top: 12px;
            padding: 11px;
        }

        .wra-insight-icon {
            flex-basis: 27px;
            width: 27px;
            height: 27px;
        }

        .wra-insight p {
            font-size: 12px;
        }

        .wra-card-footer {
            gap: 8px;
            margin: 15px -15px 0;
            padding: 12px 15px;
            font-size: 11px;
        }

        .wra-card-footer > span:first-child {
            gap: 6px;
        }

        .wra-view-link {
            gap: 5px;
        }

        .wra-empty-state {
            padding: 42px 18px;
        }

        .wra-empty-state h2 {
            font-size: 19px;
        }

        .wra-empty-state p {
            font-size: 13px;
        }
    }

    @media (max-width: 380px) {
        .wra-header-icon {
            display: none;
        }

        .wra-status-area {
            max-width: 40%;
        }

        .wra-progress-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .wra-progress-values {
            align-self: flex-end;
            margin-top: -3px;
        }

        .wra-stat-box {
            align-items: flex-start;
            flex-direction: column;
        }

        .wra-stat-box > div {
            width: 100%;
        }

        .wra-card-footer > span:first-child {
            max-width: 58%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .wra-page *,
        .wra-page *::before,
        .wra-page *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
        }
    }
</style>
@endpush
