@extends('layouts.app')

@section('title', 'Project Bids')
@section('page-title', 'Project Bids')
@section('page-subtitle', 'Review freelancer bids for this project')

@section('content')

@php
    $budgetText = preg_replace_callback(
        '/\d+(\.\d+)?/',
        fn ($m) => number_format((float) $m[0]),
        (string) $project->budget
    );

    $totalBids = $bids->total();
@endphp

<div class="pb-page">

    <a href="{{ route('employer.freelancer.bids.index') }}" class="pb-back">
        <i class="fa-solid fa-arrow-left"></i>
        <span>Back to projects</span>
    </a>

    {{-- Hero --}}
    <section class="pb-hero">

        <div class="pb-hero__content">
            <span class="pb-hero__eyebrow">
                <span class="pb-hero__eyebrow-dot"></span>
                FREELANCER MARKETPLACE
            </span>

            <h1 class="pb-hero__title">
                Find the right talent<br>
                for your <span>project.</span>
            </h1>

            <p class="pb-hero__description">
                Compare proposals, explore freelancer offers, and choose
                the right professional to bring your project to life.
            </p>

            <div class="pb-hero__features">
                <span><i class="fa-solid fa-circle-check"></i> Review proposals</span>
                <span><i class="fa-solid fa-circle-check"></i> Compare budgets</span>
                <span><i class="fa-solid fa-circle-check"></i> Track bid status</span>
            </div>
        </div>

        <div class="pb-hero__visual" aria-hidden="true">
            <div class="pb-hero__orb pb-hero__orb--one"></div>
            <div class="pb-hero__orb pb-hero__orb--two"></div>

            <div class="pb-hero__main-icon">
                <i class="fa-solid fa-briefcase"></i>
            </div>

            <div class="pb-hero__floating pb-hero__floating--top">
                <span class="pb-hero__floating-icon pb-hero__floating-icon--blue">
                    <i class="fa-solid fa-user-check"></i>
                </span>
                <span>
                    <strong>Expert freelancers</strong>
                    <small>Ready to collaborate</small>
                </span>
            </div>

            <div class="pb-hero__floating pb-hero__floating--bottom">
                <span class="pb-hero__floating-icon pb-hero__floating-icon--green">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
                <span>
                    <strong>{{ $totalBids }} proposal{{ $totalBids === 1 ? '' : 's' }}</strong>
                    <small>Project bid activity</small>
                </span>
            </div>

            <div class="pb-hero__decor pb-hero__decor--one">
                <i class="fa-solid fa-star"></i>
            </div>

            <div class="pb-hero__decor pb-hero__decor--two">
                <i class="fa-solid fa-sparkles"></i>
            </div>
        </div>

    </section>

    {{-- Project overview --}}
    <section class="pb-project">

        <div class="pb-project__main">
            <div class="pb-project__icon">
                <i class="fa-solid fa-layer-group"></i>
            </div>

            <div class="pb-project__details">
                <span class="pb-section-label">CURRENT PROJECT</span>

                <h2 class="pb-project__title">{{ $project->title }}</h2>

                <div class="pb-project__meta">
                    <span class="pb-project__id">
                        <i class="fa-solid fa-hashtag"></i>
                        Project ID: {{ $project->id }}
                    </span>

                    <span class="pb-project__meta-divider"></span>

                    <span>
                        <i class="fa-solid fa-users"></i>
                        Freelancer proposals
                    </span>
                </div>
            </div>
        </div>

        <div class="pb-project__budget">
            <div class="pb-project__budget-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div>
                <span class="pb-section-label">PROJECT BUDGET</span>
                <strong>₹{{ $budgetText }}</strong>
                <small>Budget for this project</small>
            </div>
        </div>

    </section>

    {{-- Bids --}}
    <section class="pb-bids-card">

        <header class="pb-bids-header">
            <div class="pb-bids-header__heading">
                <div class="pb-bids-header__icon">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <h2>Freelancer Bids</h2>
                    <p>Review and compare the proposals submitted for your project.</p>
                </div>
            </div>

            <div class="pb-bids-count">
                <span class="pb-bids-count__dot"></span>
                {{ $totalBids }} bid{{ $totalBids === 1 ? '' : 's' }} received
            </div>
        </header>

        @if($bids->count())

            <div class="pb-table-wrap">
                <table class="pb-table">

                    <thead>
                        <tr>
                            <th>Bid ID</th>
                            <th>Freelancer</th>
                            <th>Bid Amount</th>
                            <th>Timeline</th>
                            <th>Cover Letter</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="pb-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($bids as $bid)

                            @php
                                $freelancerName = $bid->freelancer->name
                                    ?? $bid->freelancer->full_name
                                    ?? $bid->freelancer->user->name
                                    ?? 'N/A';

                                $days = $bid->estimated_days;

                                $timeline = $days
                                    ? (
                                        preg_match('/[a-zA-Z]/', (string) $days)
                                            ? $days
                                            : $days . ' days'
                                    )
                                    : 'N/A';

                                $status = strtolower((string) $bid->status);
                            @endphp

                            <tr>
                                <td>
                                    <span class="pb-bid-id">
                                        {{ $bid->bid_number ?? '#' . $bid->id }}
                                    </span>
                                </td>

                                <td>
                                    <div class="pb-person">
                                        <div class="pb-avatar">
                                            {{ strtoupper(substr($freelancerName, 0, 1)) }}
                                        </div>

                                        <div class="pb-person__details">
                                            <strong>{{ $freelancerName }}</strong>
                                            <small>Freelancer</small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="pb-amount">
                                        ₹{{ number_format((float) $bid->bid_amount, 2) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pb-timeline">
                                        <i class="fa-regular fa-clock"></i>
                                        {{ $timeline }}
                                    </span>
                                </td>

                                <td>
                                    <span class="pb-cover-letter"
                                          title="{{ $bid->cover_letter ?? 'N/A' }}">
                                        {{ $bid->cover_letter ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    @if($status === 'pending')
                                        <span class="pb-status pb-status--pending">
                                            <i class="fa-regular fa-clock"></i> Pending
                                        </span>
                                    @elseif($status === 'accepted')
                                        <span class="pb-status pb-status--accepted">
                                            <i class="fa-solid fa-circle-check"></i> Accepted
                                        </span>
                                    @elseif($status === 'rejected')
                                        <span class="pb-status pb-status--rejected">
                                            <i class="fa-solid fa-circle-xmark"></i> Rejected
                                        </span>
                                    @else
                                        <span class="pb-status pb-status--default">
                                            {{ ucfirst($bid->status ?? 'Unknown') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="pb-date">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $bid->created_at?->format('d M Y') ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="pb-center">
                                    <a href="{{ route('employer.freelancer.bids.show', $bid->id) }}"
                                       class="pb-view-btn"
                                       aria-label="View bid {{ $bid->bid_number ?? $bid->id }}">
                                        <i class="fa-regular fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>

            <footer class="pb-footer">
                <div class="pb-footer__info">
                    <span class="pb-footer__icon">
                        <i class="fa-solid fa-list-check"></i>
                    </span>

                    <span>
                        Showing
                        <strong>{{ $bids->firstItem() ?? 0 }}</strong>
                        to
                        <strong>{{ $bids->lastItem() ?? 0 }}</strong>
                        of
                        <strong>{{ $totalBids }}</strong>
                        bids
                    </span>
                </div>

                @if($bids->hasPages())
                    <div class="pb-pagination">
                        {{ $bids->appends(request()->query())->links() }}
                    </div>
                @endif
            </footer>

        @else

            <div class="pb-empty">
                <div class="pb-empty__illustration">
                    <div class="pb-empty__illustration-circle">
                        <i class="fa-solid fa-file-circle-question"></i>
                    </div>

                    <span class="pb-empty__spark pb-empty__spark--one">
                        <i class="fa-solid fa-plus"></i>
                    </span>

                    <span class="pb-empty__spark pb-empty__spark--two">
                        <i class="fa-solid fa-circle"></i>
                    </span>
                </div>

                <span class="pb-empty__eyebrow">WAITING FOR PROPOSALS</span>

                <h3>No bids received yet</h3>

                <p>
                    Freelancers' proposals for this project will appear here.
                    Check back soon to review incoming bids.
                </p>

                <a href="{{ route('employer.freelancer.bids.index') }}"
                   class="pb-empty__button">
                    <i class="fa-solid fa-arrow-left"></i>
                    Back to all projects
                </a>
            </div>

        @endif

    </section>

    {{-- Tip --}}
    <div class="pb-help">
        <span class="pb-help__icon">
            <i class="fa-solid fa-lightbulb"></i>
        </span>

        <p>
            <strong>Tip:</strong>
            Compare each freelancer's bid amount, delivery timeline, and cover letter
            before deciding which proposal best fits your project.
        </p>
    </div>

</div>

@endsection

@push('styles')
<style>
    .pb-page {
        --pb-primary: #3376f2;
        --pb-primary-dark: #215bd0;
        --pb-primary-soft: #edf4ff;
        --pb-text: #111827;
        --pb-text-secondary: #252f40;
        --pb-muted: #374151;
        --pb-border: #e1e5ed;
        --pb-green: #087f50;

        max-width: 1440px;
        width: 100%;
        margin: 0 auto;
        padding: 28px 30px 46px;
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: var(--pb-text);
        font-family: inherit;
        box-sizing: border-box;
    }

    .pb-page *,
    .pb-page *::before,
    .pb-page *::after {
        box-sizing: border-box;
    }

    .pb-page a {
        text-decoration: none;
    }

    /* Back button */

    .pb-back {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        gap: 9px;
        padding: 10px 15px;
        color: #202938;
        background: #fff;
        border: 1px solid var(--pb-border);
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        transition: .2s ease;
    }

    .pb-back i {
        font-size: 12px;
        transition: transform .2s ease;
    }

    .pb-back:hover {
        color: var(--pb-primary);
        border-color: #b9cefa;
        background: #f7faff;
    }

    .pb-back:hover i {
        transform: translateX(-3px);
    }

    /* Hero */

    .pb-hero {
        position: relative;
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(260px, .65fr);
        align-items: center;
        gap: 25px;
        min-height: 285px;
        padding: 37px 44px;
        overflow: hidden;
        border: 1px solid #dce6fa;
        border-radius: 22px;
        background:
            radial-gradient(ellipse at 82% 12%, rgba(119, 161, 255, .15), transparent 32%),
            linear-gradient(115deg, #f5f8ff 0%, #edf4ff 52%, #f7faff 100%);
    }

    .pb-hero::before {
        content: "";
        position: absolute;
        width: 390px;
        height: 390px;
        right: 3%;
        top: -225px;
        border: 1px solid rgba(51, 118, 242, .12);
        border-radius: 50%;
        pointer-events: none;
    }

    .pb-hero::after {
        content: "";
        position: absolute;
        width: 270px;
        height: 270px;
        right: 9%;
        bottom: -210px;
        border: 1px solid rgba(51, 118, 242, .14);
        border-radius: 50%;
        pointer-events: none;
    }

    .pb-hero__content {
        position: relative;
        z-index: 2;
        max-width: 660px;
    }

    .pb-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 17px;
        color: #294d88;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.7px;
    }

    .pb-hero__eyebrow-dot {
        width: 8px;
        height: 8px;
        flex-shrink: 0;
        border-radius: 50%;
        background: var(--pb-primary);
        box-shadow: 0 0 0 4px rgba(51, 118, 242, .11);
    }

    .pb-hero__title {
        margin: 0 0 14px;
        color: #111827;
        font-size: clamp(27px, 3vw, 39px);
        line-height: 1.2;
        letter-spacing: -1.3px;
        font-weight: 800;
    }

    .pb-hero__title span {
        color: var(--pb-primary);
    }

    .pb-hero__description {
        max-width: 520px;
        margin: 0;
        color: #252f40;
        font-size: 13px;
        line-height: 1.85;
        font-weight: 500;
    }

    .pb-hero__features {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 17px;
        margin-top: 23px;
    }

    .pb-hero__features span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #202d42;
        font-size: 11px;
        font-weight: 700;
    }

    .pb-hero__features i {
        color: var(--pb-primary);
        font-size: 12px;
    }

    /* Hero illustration */

    .pb-hero__visual {
        position: relative;
        z-index: 1;
        min-height: 205px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pb-hero__orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .pb-hero__orb--one {
        width: 190px;
        height: 190px;
        background: linear-gradient(145deg, rgba(51, 118, 242, .12), rgba(51, 118, 242, .025));
        border: 1px solid rgba(51, 118, 242, .13);
    }

    .pb-hero__orb--two {
        width: 143px;
        height: 143px;
        border: 1px dashed rgba(51, 118, 242, .27);
    }

    .pb-hero__main-icon {
        position: relative;
        z-index: 1;
        width: 103px;
        height: 103px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 30px;
        color: #fff;
        background: linear-gradient(145deg, #5792ff, #3376f2 65%, #245bd1);
        box-shadow: 0 18px 40px rgba(51, 118, 242, .27);
        transform: rotate(-7deg);
    }

    .pb-hero__main-icon i {
        font-size: 40px;
        transform: rotate(7deg);
    }

    .pb-hero__floating {
        position: absolute;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        background: #fff;
        border: 1px solid #dce5f4;
        border-radius: 13px;
        box-shadow: 0 10px 28px rgba(40, 72, 130, .09);
        white-space: nowrap;
    }

    .pb-hero__floating--top {
        top: 10px;
        right: -3px;
    }

    .pb-hero__floating--bottom {
        bottom: 7px;
        left: -7px;
    }

    .pb-hero__floating-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        flex-shrink: 0;
        font-size: 14px;
    }

    .pb-hero__floating-icon--blue {
        color: #245bc4;
        background: #edf4ff;
    }

    .pb-hero__floating-icon--green {
        color: #087f50;
        background: #e8faf2;
    }

    .pb-hero__floating strong,
    .pb-hero__floating small {
        display: block;
    }

    .pb-hero__floating strong {
        margin-bottom: 3px;
        color: #111827;
        font-size: 11px;
        font-weight: 800;
    }

    .pb-hero__floating small {
        color: #374151;
        font-size: 10px;
        font-weight: 500;
    }

    .pb-hero__decor {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3a6ecb;
    }

    .pb-hero__decor--one {
        top: 27px;
        left: 15%;
        font-size: 18px;
        transform: rotate(12deg);
    }

    .pb-hero__decor--two {
        right: 12%;
        bottom: 23px;
        font-size: 16px;
    }

    /* Project summary */

    .pb-project {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 25px;
        padding: 24px 27px;
        background: #fff;
        border: 1px solid var(--pb-border);
        border-radius: 17px;
        box-shadow: 0 3px 14px rgba(28, 48, 88, .025);
    }

    .pb-project__main {
        display: flex;
        align-items: center;
        gap: 17px;
        min-width: 0;
    }

    .pb-project__icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 57px;
        height: 57px;
        flex-shrink: 0;
        color: #245bc4;
        background: linear-gradient(145deg, #eff5ff, #e4edff);
        border: 1px solid #e0eaff;
        border-radius: 15px;
        font-size: 21px;
    }

    .pb-project__details {
        min-width: 0;
    }

    .pb-section-label {
        display: block;
        margin-bottom: 7px;
        color: #303b4d;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.25px;
    }

    .pb-project__title {
        margin: 0 0 10px;
        color: #111827;
        font-size: 20px;
        line-height: 1.35;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .pb-project__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 11px;
        color: #303b4d;
        font-size: 11px;
        font-weight: 600;
    }

    .pb-project__meta span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .pb-project__meta i {
        color: #4269a8;
        font-size: 11px;
    }

    .pb-project__meta-divider {
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #8994a5;
    }

    .pb-project__budget {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 235px;
        padding: 17px 20px;
        background: linear-gradient(135deg, #effbf5, #f7fdf9);
        border: 1px solid #d9f3e5;
        border-radius: 14px;
    }

    .pb-project__budget-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: #ddf8e9;
        color: #087f50;
        font-size: 16px;
    }

    .pb-project__budget .pb-section-label {
        margin-bottom: 5px;
        color: #155e41;
    }

    .pb-project__budget strong {
        display: block;
        color: #087f50;
        font-size: 22px;
        line-height: 1.3;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .pb-project__budget small {
        display: block;
        margin-top: 4px;
        color: #285e48;
        font-size: 10px;
        font-weight: 500;
    }

    /* Bids card */

    .pb-bids-card {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--pb-border);
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(28, 48, 88, .035);
    }

    .pb-bids-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 24px 27px;
        border-bottom: 1px solid #e5e9f0;
    }

    .pb-bids-header__heading {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .pb-bids-header__icon {
        width: 47px;
        height: 47px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #245bc4;
        background: #edf4ff;
        border: 1px solid #e1ebff;
        border-radius: 13px;
        font-size: 18px;
    }

    .pb-bids-header h2 {
        margin: 0 0 5px;
        color: #111827;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: -.3px;
    }

    .pb-bids-header p {
        margin: 0;
        color: #303b4d;
        font-size: 11px;
        line-height: 1.7;
        font-weight: 500;
    }

    .pb-bids-count {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 13px;
        color: #244c94;
        background: #f1f5ff;
        border: 1px solid #dce7ff;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pb-bids-count__dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .1);
    }

    /* Table */

    .pb-table-wrap {
        width: 100%;
        overflow-x: auto;
        overscroll-behavior-x: contain;
    }

    .pb-table {
        width: 100%;
        min-width: 1100px;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
    }

    .pb-table thead th {
        padding: 15px 17px;
        color: #202938;
        background: #f5f7fb;
        border-bottom: 1px solid #e1e5ed;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        text-align: left;
        white-space: nowrap;
    }

    .pb-table thead th:first-child,
    .pb-table tbody td:first-child {
        padding-left: 27px;
    }

    .pb-table thead th:last-child,
    .pb-table tbody td:last-child {
        padding-right: 27px;
    }

    .pb-table tbody td {
        padding: 17px;
        color: #252f40;
        border-bottom: 1px solid #e9edf3;
        vertical-align: middle;
    }

    .pb-table tbody tr {
        transition: background .18s ease;
    }

    .pb-table tbody tr:hover {
        background: #f6f9ff;
    }

    .pb-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .pb-center {
        text-align: center !important;
    }

    .pb-bid-id {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        color: #244c94;
        background: #f0f5ff;
        border: 1px solid #dce7ff;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Freelancer */

    .pb-person {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 150px;
    }

    .pb-avatar {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #fff;
        background: linear-gradient(145deg, #6ca0ff, #3376f2 65%, #285bd0);
        border: 2px solid #e9f0ff;
        border-radius: 13px;
        box-shadow: 0 3px 8px rgba(51, 118, 242, .12);
        font-size: 14px;
        font-weight: 800;
    }

    .pb-person__details {
        min-width: 0;
    }

    .pb-person__details strong {
        display: block;
        max-width: 175px;
        overflow: hidden;
        color: #111827;
        font-size: 12px;
        font-weight: 800;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .pb-person__details small {
        display: block;
        margin-top: 4px;
        color: #374151;
        font-size: 10px;
        font-weight: 500;
    }

    /* Amount */

    .pb-amount {
        display: inline-block;
        color: #087f50;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Timeline */

    .pb-timeline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #252f40;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
    }

    .pb-timeline i {
        color: #425e8b;
        font-size: 12px;
    }

    /* Cover letter */

    .pb-cover-letter {
        display: inline-block;
        max-width: 190px;
        overflow: hidden;
        color: #252f40;
        font-size: 11px;
        line-height: 1.7;
        font-weight: 500;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
        cursor: help;
    }

    /* Status */

    .pb-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 10px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .pb-status i {
        font-size: 10px;
    }

    .pb-status--pending {
        color: #854d00;
        background: #fff6df;
        border-color: #f5e4b3;
    }

    .pb-status--accepted {
        color: #076b45;
        background: #e4f8ed;
        border-color: #c9edd9;
    }

    .pb-status--rejected {
        color: #a51e2b;
        background: #ffebed;
        border-color: #f3d0d5;
    }

    .pb-status--default {
        color: #273449;
        background: #edf0f5;
        border-color: #dce2eb;
    }

    /* Date */

    .pb-date {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #252f40;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pb-date i {
        color: #425e8b;
        font-size: 12px;
    }

    /* View button */

    .pb-view-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-width: 77px;
        padding: 9px 12px;
        color: #245bc4;
        background: #fff;
        border: 1px solid #c9d9f7;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 800;
        transition: all .2s ease;
        white-space: nowrap;
    }

    .pb-view-btn i {
        font-size: 12px;
    }

    .pb-view-btn:hover {
        color: #fff;
        background: #3376f2;
        border-color: #3376f2;
        box-shadow: 0 5px 12px rgba(51, 118, 242, .19);
        transform: translateY(-1px);
    }

    /* Footer */

    .pb-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 17px 27px;
        background: #f8faff;
        border-top: 1px solid #e5e9f0;
    }

    .pb-footer__info {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #303b4d;
        font-size: 11px;
        font-weight: 500;
    }

    .pb-footer__info strong {
        color: #111827;
        font-weight: 800;
    }

    .pb-footer__icon {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #244c94;
        background: #eaf1ff;
        border-radius: 8px;
        font-size: 12px;
    }

    /* Pagination */

    .pb-pagination nav {
        display: flex;
        align-items: center;
    }

    .pb-pagination nav > div:first-child {
        display: none;
    }

    .pb-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pb-pagination nav p {
        margin: 0;
        color: #303b4d;
        font-size: 11px;
    }

    .pb-pagination nav span[aria-current="page"] span,
    .pb-pagination nav a,
    .pb-pagination nav span[aria-disabled="true"] span {
        min-width: 33px;
        height: 33px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 9px;
        color: #252f40;
        background: #fff;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .pb-pagination nav span[aria-current="page"] span {
        color: #fff;
        background: #3376f2;
        border-color: #3376f2;
    }

    .pb-pagination nav a:hover {
        color: #245bc4;
        background: #edf4ff;
        border-color: #c9d9f7;
    }

    .pb-pagination nav span[aria-disabled="true"] span {
        color: #7a8495;
        background: #f2f4f8;
    }

    /* Empty state */

    .pb-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 58px 24px 62px;
        text-align: center;
    }

    .pb-empty__illustration {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 112px;
        height: 112px;
        margin-bottom: 22px;
        background: #f2f6ff;
        border: 1px solid #dce7ff;
        border-radius: 50%;
    }

    .pb-empty__illustration-circle {
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #245bc4;
        background: #fff;
        border: 1px solid #dce7ff;
        border-radius: 22px;
        box-shadow: 0 7px 22px rgba(51, 118, 242, .09);
        font-size: 29px;
    }

    .pb-empty__spark {
        position: absolute;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #245bc4;
        background: #fff;
        border: 1px solid #dce7ff;
        border-radius: 50%;
        box-shadow: 0 3px 10px rgba(51, 118, 242, .08);
    }

    .pb-empty__spark--one {
        top: 10px;
        right: 4px;
        width: 26px;
        height: 26px;
        font-size: 10px;
    }

    .pb-empty__spark--two {
        bottom: 10px;
        left: 3px;
        width: 19px;
        height: 19px;
        font-size: 5px;
    }

    .pb-empty__eyebrow {
        margin-bottom: 10px;
        color: #244c94;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .pb-empty h3 {
        margin: 0 0 10px;
        color: #111827;
        font-size: 21px;
        font-weight: 800;
        letter-spacing: -.4px;
    }

    .pb-empty p {
        max-width: 420px;
        margin: 0;
        color: #303b4d;
        font-size: 12px;
        line-height: 1.9;
        font-weight: 500;
    }

    .pb-empty__button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 22px;
        padding: 11px 16px;
        color: #fff;
        background: #3376f2;
        border: 1px solid #3376f2;
        border-radius: 10px;
        font-size: 11px;
        font-weight: 800;
        transition: .2s ease;
    }

    .pb-empty__button:hover {
        color: #fff;
        background: #215bd0;
        box-shadow: 0 6px 16px rgba(51, 118, 242, .2);
        transform: translateY(-1px);
    }

    /* Tip */

    .pb-help {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 19px;
        background: #f5f8ff;
        border: 1px solid #dce7ff;
        border-radius: 13px;
    }

    .pb-help__icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #245bc4;
        background: #e6efff;
        border-radius: 9px;
        font-size: 13px;
    }

    .pb-help p {
        margin: 0;
        padding-top: 2px;
        color: #252f40;
        font-size: 11px;
        line-height: 1.85;
        font-weight: 500;
    }

    .pb-help strong {
        color: #111827;
        font-weight: 800;
    }

    /* Responsive */

    @media (max-width: 1100px) {
        .pb-page {
            padding-right: 22px;
            padding-left: 22px;
        }

        .pb-hero {
            padding: 32px;
            grid-template-columns: minmax(0, 1.2fr) minmax(220px, .8fr);
        }

        .pb-project {
            align-items: flex-start;
        }

        .pb-project__budget {
            min-width: 205px;
        }
    }

    @media (max-width: 768px) {
        .pb-page {
            padding: 18px 14px 32px;
            gap: 17px;
        }

        .pb-hero {
            grid-template-columns: 1fr;
            gap: 12px;
            padding: 28px 23px 18px;
            border-radius: 18px;
        }

        .pb-hero__content {
            max-width: none;
        }

        .pb-hero__title {
            font-size: 30px;
            letter-spacing: -.8px;
        }

        .pb-hero__description {
            font-size: 12px;
        }

        .pb-hero__features {
            gap: 12px;
            margin-top: 18px;
        }

        .pb-hero__features span {
            font-size: 10px;
        }

        .pb-hero__visual {
            min-height: 195px;
            max-width: 370px;
            width: 100%;
            margin: 0 auto;
        }

        .pb-hero__floating--top {
            right: 0;
        }

        .pb-hero__floating--bottom {
            left: 0;
        }

        .pb-project {
            flex-direction: column;
            align-items: stretch;
            gap: 19px;
            padding: 20px;
        }

        .pb-project__title {
            font-size: 18px;
        }

        .pb-project__budget {
            width: 100%;
            min-width: 0;
        }

        .pb-bids-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            padding: 20px;
        }

        .pb-bids-header__heading {
            align-items: flex-start;
        }

        .pb-bids-header h2 {
            font-size: 16px;
        }

        .pb-bids-count {
            align-self: flex-start;
        }

        .pb-table {
            min-width: 1050px;
        }

        .pb-table thead th:first-child,
        .pb-table tbody td:first-child {
            padding-left: 20px;
        }

        .pb-table thead th:last-child,
        .pb-table tbody td:last-child {
            padding-right: 20px;
        }

        .pb-footer {
            align-items: flex-start;
            padding: 17px 20px;
        }

        .pb-pagination {
            width: 100%;
            overflow-x: auto;
        }

        .pb-pagination nav {
            justify-content: flex-start;
            min-width: max-content;
        }

        .pb-help {
            padding: 14px;
        }
    }

    @media (max-width: 420px) {
        .pb-page {
            padding-right: 10px;
            padding-left: 10px;
        }

        .pb-hero {
            padding: 25px 17px 14px;
        }

        .pb-hero__title {
            font-size: 27px;
        }

        .pb-hero__features {
            gap: 10px;
        }

        .pb-hero__features span {
            font-size: 9px;
        }

        .pb-hero__visual {
            min-height: 175px;
        }

        .pb-hero__orb--one {
            width: 165px;
            height: 165px;
        }

        .pb-hero__orb--two {
            width: 125px;
            height: 125px;
        }

        .pb-hero__main-icon {
            width: 82px;
            height: 82px;
            border-radius: 24px;
        }

        .pb-hero__main-icon i {
            font-size: 32px;
        }

        .pb-hero__floating {
            gap: 7px;
            padding: 9px;
        }

        .pb-hero__floating-icon {
            width: 30px;
            height: 30px;
        }

        .pb-hero__floating strong {
            font-size: 10px;
        }

        .pb-hero__floating small {
            font-size: 9px;
        }

        .pb-project {
            padding: 17px;
        }

        .pb-project__main {
            gap: 12px;
        }

        .pb-project__icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            font-size: 17px;
        }

        .pb-project__title {
            font-size: 16px;
        }

        .pb-project__meta {
            gap: 7px;
            font-size: 10px;
        }

        .pb-project__budget {
            padding: 15px;
        }

        .pb-bids-header {
            padding: 17px;
        }

        .pb-bids-header__icon {
            width: 41px;
            height: 41px;
        }

        .pb-bids-header p {
            font-size: 10px;
        }

        .pb-footer {
            padding: 15px 17px;
        }

        .pb-empty {
            padding: 43px 18px;
        }

        .pb-empty h3 {
            font-size: 19px;
        }

        .pb-empty p {
            font-size: 11px;
        }
    }

    .pb-page a:focus-visible {
        outline: 3px solid rgba(51, 118, 242, .35);
        outline-offset: 3px;
    }

    @media (prefers-reduced-motion: reduce) {
        .pb-page *,
        .pb-page *::before,
        .pb-page *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>
@endpush
