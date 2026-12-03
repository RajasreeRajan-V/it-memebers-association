@extends('layouts.app')

@section('title', 'Browse Services')

@section('content')
<div class="market-page">
    <div class="market-container">

        {{-- ================= PAGE HEADER ================= --}}
        <div class="market-header">
            <div class="market-header-content">
                <div class="market-eyebrow">
                    <span class="market-eyebrow-icon">
                        <i class="fas fa-store"></i>
                    </span>
                    FREELANCER MARKETPLACE
                </div>

                <h1>Browse Services</h1>

                <p>
                    Discover skilled freelancers, explore their services,
                    and find the right expertise for your next project.
                </p>

                <div class="market-header-points">
                    <span>
                        <i class="fas fa-check-circle"></i>
                        Verified marketplace listings
                    </span>
                    <span>
                        <i class="fas fa-handshake"></i>
                        Connect with freelancers
                    </span>
                </div>
            </div>

            <div class="market-header-visual">
                <div class="market-visual-circle market-circle-one"></div>
                <div class="market-visual-circle market-circle-two"></div>

                <div class="market-visual-icon">
                    <i class="fas fa-briefcase"></i>
                </div>

                <div class="market-visual-tag market-tag-top">
                    <i class="fas fa-check-circle"></i>
                    Quality Services
                </div>

                <div class="market-visual-tag market-tag-bottom">
                    <i class="fas fa-users"></i>
                    Skilled Freelancers
                </div>
            </div>
        </div>

        {{-- ================= SEARCH AND FILTER ================= --}}
        <div class="market-search-panel">
            <div class="market-search-heading">
                <div>
                    <h2>Find the Right Service</h2>
                    <p>Search by service name, skills, or category.</p>
                </div>

                <span class="market-search-heading-icon">
                    <i class="fas fa-sliders-h"></i>
                </span>
            </div>

            <form
                method="GET"
                action="{{ route('employer.marketplace.index') }}"
                class="market-search-form"
            >
                {{-- Search --}}
                <div class="market-input-group market-search-input">
                    <label for="market-search">Search services</label>

                    <div class="market-input-wrapper">
                        <i class="fas fa-search"></i>

                        <input
                            id="market-search"
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            placeholder="e.g. Web development, UI design..."
                        >
                    </div>
                </div>

                {{-- Category --}}
                <div class="market-input-group market-category-input">
                    <label for="market-category">Service category</label>

                    <div class="market-input-wrapper market-select-wrapper">
                        <i class="fas fa-layer-group"></i>

                        <select id="market-category" name="category">
                            <option value="">All categories</option>

                            @foreach(\App\Models\FreelancerService::CATEGORIES as $c)
                                <option
                                    value="{{ $c }}"
                                    @selected(request('category') === $c)
                                >
                                    {{ $c }}
                                </option>
                            @endforeach
                        </select>

                        <i class="fas fa-chevron-down market-select-arrow"></i>
                    </div>
                </div>

                <div class="market-search-actions">
                    <button type="submit" class="market-search-button">
                        <i class="fas fa-search"></i>
                        Search Services
                    </button>

                    @if(request()->filled('q') || request()->filled('category'))
                        <a
                            href="{{ route('employer.marketplace.index') }}"
                            class="market-clear-button"
                        >
                            <i class="fas fa-times"></i>
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>

        {{-- ================= RESULTS HEADER ================= --}}
        <div class="market-results-heading">
            <div>
                <h2>Available Services</h2>
                <p>Explore services offered by talented freelancers.</p>
            </div>

            @if(method_exists($services, 'total'))
                <div class="market-results-count">
                    <span class="market-results-count-icon">
                        <i class="fas fa-th-large"></i>
                    </span>

                    <span>
                        <strong>{{ $services->total() }}</strong>
                        <small>{{ $services->total() === 1 ? 'service available' : 'services available' }}</small>
                    </span>
                </div>
            @else
                <div class="market-results-count">
                    <span class="market-results-count-icon">
                        <i class="fas fa-th-large"></i>
                    </span>

                    <span>
                        <strong>{{ $services->count() }}</strong>
                        <small>{{ $services->count() === 1 ? 'service available' : 'services available' }}</small>
                    </span>
                </div>
            @endif
        </div>

        {{-- ================= SERVICES GRID ================= --}}
        <div class="market-services-grid">
            @forelse($services as $s)
                @php
                    $provider = $s->user;
                    $providerName = $provider?->name ?? 'Freelancer';
                    $initial = \Illuminate\Support\Str::upper(
                        \Illuminate\Support\Str::substr(
                            \Illuminate\Support\Str::trim($providerName),
                            0,
                            1
                        )
                    );

                    $description = trim((string) ($s->description ?? ''));
                    $category = $s->category ?: 'General';
                @endphp

                <a
                    href="{{ route('employer.marketplace.show', $s) }}"
                    class="market-service-card"
                >
                    {{-- Card top --}}
                    <div class="market-card-top">
                        <div class="market-service-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>

                        <span class="market-approved-badge">
                            <span class="market-approved-dot"></span>
                            Approved
                        </span>
                    </div>

                    {{-- Service title --}}
                    <div class="market-service-title-row">
                        <span class="market-service-label">SERVICE</span>

                        <h3>{{ $s->title }}</h3>
                    </div>

                    {{-- Category --}}
                    <div class="market-category-row">
                        <span class="market-category-icon">
                            <i class="fas fa-tag"></i>
                        </span>
                        <span>{{ $category }}</span>
                    </div>

                    {{-- Description --}}
                    <div class="market-description">
                        <p>
                            {{ $description !== ''
                                ? \Illuminate\Support\Str::limit($description, 155)
                                : 'Contact the freelancer to learn more about this service and the available options.' }}
                        </p>
                    </div>

                    {{-- Service details --}}
                    <div class="market-service-details">
                        <div class="market-detail-box">
                            <span class="market-detail-icon market-price-icon">
                                <i class="fas fa-rupee-sign"></i>
                            </span>

                            <div class="market-detail-content">
                                <span class="market-detail-label">Service Price</span>
                                <strong>₹{{ number_format((float) $s->price, 2) }}</strong>
                            </div>
                        </div>

                        <div class="market-detail-box">
                            <span class="market-detail-icon market-delivery-icon">
                                <i class="fas fa-clock"></i>
                            </span>

                            <div class="market-detail-content">
                                <span class="market-detail-label">Delivery Time</span>

                                <strong>
                                    @if($s->delivery_days)
                                        {{ $s->delivery_days }}
                                        {{ (int) $s->delivery_days === 1 ? 'day' : 'days' }}
                                    @else
                                        To be discussed
                                    @endif
                                </strong>
                            </div>
                        </div>
                    </div>

                    {{-- Freelancer and action --}}
                    <div class="market-card-footer">
                        <div class="market-provider">
                            <div class="market-provider-avatar">
                                {{ $initial }}
                            </div>

                            <div class="market-provider-info">
                                <span>Service provided by</span>
                                <strong>{{ $providerName }}</strong>
                            </div>
                        </div>

                        <span class="market-view-link">
                            View Service
                            <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </a>

            @empty
                {{-- Empty state --}}
                <div class="market-empty-state">
                    <div class="market-empty-illustration">
                        <span class="market-empty-circle"></span>

                        <span class="market-empty-main-icon">
                            <i class="fas fa-search"></i>
                        </span>

                        <span class="market-empty-small-icon">
                            <i class="fas fa-briefcase"></i>
                        </span>
                    </div>

                    <h3>No Services Found</h3>

                    <p>
                        We couldn't find any approved services matching your search.
                        Try another keyword or choose a different category.
                    </p>

                    <a
                        href="{{ route('employer.marketplace.index') }}"
                        class="market-empty-button"
                    >
                        <i class="fas fa-redo-alt"></i>
                        Explore All Services
                    </a>
                </div>
            @endforelse
        </div>

        {{-- ================= PAGINATION ================= --}}
        @if($services->hasPages())
            <div class="market-pagination">
                {{ $services->appends(request()->query())->links() }}
            </div>
        @endif

        {{-- ================= BOTTOM NOTE ================= --}}
        @if($services->count() > 0)
            <div class="market-bottom-note">
                <span class="market-bottom-note-icon">
                    <i class="fas fa-info-circle"></i>
                </span>

                <p>
                    Found a service that matches your needs?
                    Open its details to learn more about the freelancer's offering.
                </p>
            </div>
        @endif

    </div>
</div>
@endsection

@push('styles')
<style>
    .market-page {
        --market-primary: #3376e8;
        --market-primary-dark: #245fc7;
        --market-primary-soft: #edf4ff;
        --market-ink: #26344a;
        --market-text: #48566b;
        --market-muted: #718096;
        --market-border: #d5deea;
        --market-border-soft: #e4e9f1;
        --market-green: #18845b;

        min-height: 100vh;
        padding: 34px 24px 50px;
        background: #f5f7fb;
        color: var(--market-ink);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        font-size: 15px;
        line-height: 1.6;
    }

    .market-page *,
    .market-page *::before,
    .market-page *::after {
        box-sizing: border-box;
    }

    .market-container {
        width: 100%;
        max-width: 1160px;
        margin: 0 auto;
    }

    /* Header */
    .market-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        min-height: 245px;
        margin-bottom: 24px;
        padding: 32px 36px;
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 19px;
        box-shadow: 0 3px 12px rgba(35, 55, 85, 0.035);
        overflow: hidden;
    }

    .market-header-content {
        position: relative;
        z-index: 2;
        flex: 1 1 auto;
        min-width: 0;
    }

    .market-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin-bottom: 12px;
        color: var(--market-primary-dark);
        font-size: 11px;
        font-weight: 750;
        letter-spacing: 1.2px;
    }

    .market-eyebrow-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 29px;
        height: 29px;
        color: var(--market-primary);
        background: var(--market-primary-soft);
        border: 1px solid #d6e5fc;
        border-radius: 9px;
        font-size: 13px;
    }

    .market-header h1 {
        margin: 0;
        color: var(--market-ink);
        font-size: clamp(27px, 3vw, 33px);
        font-weight: 780;
        letter-spacing: -0.9px;
        line-height: 1.3;
    }

    .market-header-content > p {
        max-width: 590px;
        margin: 11px 0 0;
        color: var(--market-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .market-header-points {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 11px 22px;
        margin-top: 19px;
    }

    .market-header-points span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--market-text);
        font-size: 12px;
        font-weight: 600;
    }

    .market-header-points i {
        color: var(--market-green);
        font-size: 13px;
    }

    /* Header decorative illustration */
    .market-header-visual {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 235px;
        width: 235px;
        height: 180px;
    }

    .market-visual-circle {
        position: absolute;
        border-radius: 50%;
    }

    .market-circle-one {
        width: 166px;
        height: 166px;
        background: #edf4ff;
        border: 1px solid #d9e7fc;
    }

    .market-circle-two {
        width: 126px;
        height: 126px;
        background: #e2edff;
        border: 1px solid #cbdcf7;
    }

    .market-visual-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 83px;
        height: 83px;
        color: #fff;
        background: linear-gradient(140deg, #4e8cf0, #2867d5);
        border: 5px solid #fff;
        border-radius: 25px;
        box-shadow: 0 8px 22px rgba(51, 118, 232, 0.22);
        font-size: 32px;
        transform: rotate(-5deg);
    }

    .market-visual-tag {
        position: absolute;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        color: var(--market-text);
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(35, 55, 85, 0.07);
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .market-visual-tag i {
        color: var(--market-primary);
    }

    .market-tag-top {
        top: 4px;
        right: -1px;
    }

    .market-tag-bottom {
        bottom: 4px;
        left: -1px;
    }

    /* Search Panel */
    .market-search-panel {
        margin-bottom: 29px;
        padding: 24px;
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 17px;
        box-shadow: 0 3px 12px rgba(35, 55, 85, 0.03);
    }

    .market-search-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
    }

    .market-search-heading h2 {
        margin: 0;
        color: var(--market-ink);
        font-size: 19px;
        font-weight: 750;
        letter-spacing: -0.35px;
    }

    .market-search-heading p {
        margin: 5px 0 0;
        color: var(--market-muted);
        font-size: 13px;
    }

    .market-search-heading-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 40px;
        width: 40px;
        height: 40px;
        color: var(--market-primary);
        background: var(--market-primary-soft);
        border: 1px solid #d7e5fb;
        border-radius: 11px;
        font-size: 15px;
    }

    .market-search-form {
        display: flex;
        align-items: flex-end;
        gap: 15px;
    }

    .market-input-group {
        min-width: 0;
    }

    .market-search-input {
        flex: 1 1 auto;
    }

    .market-category-input {
        flex: 0 0 255px;
    }

    .market-input-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--market-text);
        font-size: 12px;
        font-weight: 700;
    }

    .market-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 47px;
        background: #fff;
        border: 1px solid #cbd5e2;
        border-radius: 10px;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .market-input-wrapper:focus-within {
        border-color: var(--market-primary);
        box-shadow: 0 0 0 3px rgba(51, 118, 232, 0.10);
    }

    .market-input-wrapper > i:first-child {
        position: absolute;
        left: 14px;
        color: #7c8ba0;
        font-size: 14px;
        pointer-events: none;
    }

    .market-input-wrapper input,
    .market-input-wrapper select {
        width: 100%;
        min-width: 0;
        min-height: 45px;
        padding: 10px 13px 10px 41px;
        color: var(--market-ink);
        background: transparent;
        border: none;
        border-radius: 10px;
        outline: none;
        box-shadow: none;
        font-family: inherit;
        font-size: 14px;
        font-weight: 500;
    }

    .market-input-wrapper input::placeholder {
        color: #8995a7;
        opacity: 1;
    }

    .market-select-wrapper select {
        padding-right: 36px;
        appearance: none;
        -webkit-appearance: none;
        cursor: pointer;
    }

    .market-input-wrapper .market-select-arrow {
        position: absolute;
        right: 13px;
        left: auto;
        color: #7c8ba0;
        font-size: 11px;
        pointer-events: none;
    }

    .market-search-actions {
        display: flex;
        align-items: center;
        gap: 9px;
        flex: 0 0 auto;
    }

    .market-search-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 47px;
        padding: 0 19px;
        color: #fff;
        background: var(--market-primary);
        border: 1px solid var(--market-primary);
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: background 0.2s ease, box-shadow 0.2s ease;
    }

    .market-search-button:hover {
        background: var(--market-primary-dark);
        border-color: var(--market-primary-dark);
        box-shadow: 0 4px 10px rgba(51, 118, 232, 0.18);
    }

    .market-clear-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 43px;
        padding: 0 12px;
        color: var(--market-text);
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 9px;
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
    }

    .market-clear-button:hover {
        color: var(--market-primary-dark);
        background: #f5f8ff;
        border-color: #b8ccec;
    }

    /* Results heading */
    .market-results-heading {
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
    }

    .market-results-heading h2 {
        margin: 0;
        color: var(--market-ink);
        font-size: 22px;
        font-weight: 780;
        letter-spacing: -0.5px;
    }

    .market-results-heading > div:first-child p {
        margin: 5px 0 0;
        color: var(--market-muted);
        font-size: 13px;
    }

    .market-results-count {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 13px;
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 11px;
    }

    .market-results-count-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        color: var(--market-primary);
        background: var(--market-primary-soft);
        border-radius: 9px;
        font-size: 13px;
    }

    .market-results-count strong {
        display: block;
        color: var(--market-ink);
        font-size: 16px;
        font-weight: 800;
        line-height: 1.2;
    }

    .market-results-count small {
        display: block;
        margin-top: 3px;
        color: var(--market-muted);
        font-size: 10px;
        font-weight: 600;
    }

    /* Services Grid */
    .market-services-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: stretch;
        gap: 20px;
    }

    .market-service-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 23px 23px 0;
        color: inherit;
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 16px;
        text-decoration: none !important;
        box-shadow: 0 3px 10px rgba(35, 55, 85, 0.025);
        overflow: hidden;
        transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
    }

    .market-service-card:hover {
        color: inherit;
        border-color: #a9c5ee;
        box-shadow: 0 9px 25px rgba(35, 55, 85, 0.075);
        transform: translateY(-3px);
    }

    .market-service-card:focus-visible {
        outline: 3px solid rgba(51, 118, 232, 0.30);
        outline-offset: 3px;
    }

    .market-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .market-service-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 49px;
        height: 49px;
        color: var(--market-primary);
        background: #edf4ff;
        border: 1px solid #d9e7fc;
        border-radius: 13px;
        font-size: 20px;
    }

    .market-approved-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 7px 10px;
        color: #18744f;
        background: #eaf7f0;
        border: 1px solid #cbe9d9;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 750;
        white-space: nowrap;
    }

    .market-approved-dot {
        width: 7px;
        height: 7px;
        background: #249568;
        border-radius: 50%;
    }

    .market-service-title-row {
        margin-top: 18px;
    }

    .market-service-label {
        display: inline-flex;
        align-items: center;
        margin-bottom: 5px;
        color: var(--market-primary-dark);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    .market-service-title-row h3 {
        margin: 0;
        color: var(--market-ink);
        font-size: 19px;
        font-weight: 760;
        line-height: 1.45;
        letter-spacing: -0.35px;
        overflow-wrap: anywhere;
        transition: color 0.2s ease;
    }

    .market-service-card:hover .market-service-title-row h3 {
        color: var(--market-primary-dark);
    }

    .market-category-row {
        display: inline-flex;
        align-items: center;
        align-self: flex-start;
        gap: 8px;
        margin-top: 12px;
        padding: 6px 10px;
        color: var(--market-text);
        background: #f7f9fc;
        border: 1px solid #e0e6ef;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
    }

    .market-category-icon {
        color: var(--market-primary);
        font-size: 11px;
    }

    .market-description {
        flex: 1 1 auto;
        min-height: 73px;
        margin-top: 15px;
    }

    .market-description p {
        display: -webkit-box;
        margin: 0;
        color: #5f6d81;
        font-size: 13px;
        line-height: 1.8;
        overflow: hidden;
        overflow-wrap: anywhere;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
    }

    /* Price and delivery boxes */
    .market-service-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
        margin-top: 19px;
    }

    .market-detail-box {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        min-height: 74px;
        padding: 12px;
        background: #f8faff;
        border: 1px solid #dce5f1;
        border-radius: 11px;
    }

    .market-detail-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border-radius: 9px;
        font-size: 13px;
    }

    .market-price-icon {
        color: #18845b;
        background: #e9f7f0;
    }

    .market-delivery-icon {
        color: #7956c8;
        background: #f2edff;
    }

    .market-detail-content {
        flex: 1 1 auto;
        min-width: 0;
    }

    .market-detail-label {
        display: block;
        margin-bottom: 3px;
        color: var(--market-muted);
        font-size: 10px;
        font-weight: 650;
        line-height: 1.5;
    }

    .market-detail-content strong {
        display: block;
        color: var(--market-ink);
        font-size: 14px;
        font-weight: 800;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    /* Freelancer footer */
    .market-card-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin: 21px -23px 0;
        padding: 16px 23px;
        background: #fafbfd;
        border-top: 1px solid #e0e6ef;
    }

    .market-provider {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1 1 auto;
        min-width: 0;
    }

    .market-provider-avatar {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 41px;
        width: 41px;
        height: 41px;
        color: var(--market-primary-dark);
        background: #eaf2ff;
        border: 1px solid #d1e1fb;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 800;
    }

    .market-provider-info {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .market-provider-info > span {
        margin-bottom: 2px;
        color: var(--market-muted);
        font-size: 10px;
        font-weight: 550;
        line-height: 1.4;
    }

    .market-provider-info strong {
        color: var(--market-ink);
        font-size: 13px;
        font-weight: 750;
        line-height: 1.5;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .market-view-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        flex: 0 0 auto;
        min-height: 39px;
        padding: 9px 12px;
        color: var(--market-primary-dark);
        background: #fff;
        border: 1px solid #cbd8eb;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
        transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
    }

    .market-view-link i {
        font-size: 11px;
        transition: transform 0.2s ease;
    }

    .market-service-card:hover .market-view-link {
        color: #fff;
        background: var(--market-primary);
        border-color: var(--market-primary);
    }

    .market-service-card:hover .market-view-link i {
        transform: translateX(3px);
    }

    /* Empty State */
    .market-empty-state {
        grid-column: 1 / -1;
        padding: 55px 25px;
        text-align: center;
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 17px;
        box-shadow: 0 3px 10px rgba(35, 55, 85, 0.025);
    }

    .market-empty-illustration {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 90px;
        height: 90px;
        margin: 0 auto 20px;
    }

    .market-empty-circle {
        position: absolute;
        width: 82px;
        height: 82px;
        background: #edf4ff;
        border: 1px solid #d9e7fc;
        border-radius: 26px;
        transform: rotate(-8deg);
    }

    .market-empty-main-icon {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 53px;
        height: 53px;
        color: var(--market-primary);
        background: #fff;
        border: 1px solid #d9e7fc;
        border-radius: 16px;
        font-size: 21px;
    }

    .market-empty-small-icon {
        position: absolute;
        right: -1px;
        bottom: 0;
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        color: #18845b;
        background: #e9f7f0;
        border: 2px solid #fff;
        border-radius: 10px;
        font-size: 11px;
    }

    .market-empty-state h3 {
        margin: 0;
        color: var(--market-ink);
        font-size: 22px;
        font-weight: 780;
    }

    .market-empty-state > p {
        max-width: 480px;
        margin: 10px auto 0;
        color: var(--market-muted);
        font-size: 14px;
        line-height: 1.8;
    }

    .market-empty-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        min-height: 43px;
        margin-top: 23px;
        padding: 11px 18px;
        color: #fff !important;
        background: var(--market-primary);
        border: 1px solid var(--market-primary);
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: background 0.2s ease;
    }

    .market-empty-button:hover {
        background: var(--market-primary-dark);
        border-color: var(--market-primary-dark);
    }

    /* Pagination */
    .market-pagination {
        display: flex;
        justify-content: center;
        margin-top: 29px;
        padding: 15px;
        background: #fff;
        border: 1px solid var(--market-border);
        border-radius: 13px;
        overflow-x: auto;
    }

    .market-pagination nav {
        max-width: 100%;
    }

    .market-pagination svg {
        display: inline-block;
        vertical-align: middle;
    }

    /* Bottom note */
    .market-bottom-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-top: 24px;
        padding: 15px 17px;
        background: #edf4ff;
        border: 1px solid #d2e1f7;
        border-radius: 12px;
    }

    .market-bottom-note-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 29px;
        width: 29px;
        height: 29px;
        color: var(--market-primary);
        background: #fff;
        border: 1px solid #d2e1f7;
        border-radius: 9px;
        font-size: 12px;
    }

    .market-bottom-note p {
        margin: 3px 0 0;
        color: #4c6385;
        font-size: 12px;
        line-height: 1.7;
    }

    /* Tablet */
    @media (max-width: 950px) {
        .market-header {
            padding: 28px;
        }

        .market-header-visual {
            flex-basis: 190px;
            width: 190px;
        }

        .market-tag-top {
            right: -5px;
        }

        .market-tag-bottom {
            left: -5px;
        }

        .market-search-form {
            flex-wrap: wrap;
        }

        .market-search-input {
            flex: 1 1 55%;
        }

        .market-category-input {
            flex: 1 1 35%;
        }

        .market-search-actions {
            width: 100%;
        }

        .market-search-button {
            flex: 1 1 auto;
        }
    }

    @media (max-width: 720px) {
        .market-page {
            padding: 25px 17px 38px;
        }

        .market-header {
            min-height: 0;
            padding: 25px 23px;
        }

        .market-header-visual {
            display: none;
        }

        .market-services-grid {
            gap: 15px;
        }

        .market-service-card {
            padding: 19px 18px 0;
        }

        .market-card-footer {
            margin-right: -18px;
            margin-left: -18px;
            padding-right: 18px;
            padding-left: 18px;
        }

        .market-service-title-row h3 {
            font-size: 17px;
        }
    }

    /* Mobile */
    @media (max-width: 540px) {
        .market-page {
            padding: 19px 13px 30px;
            font-size: 14px;
        }

        .market-header {
            margin-bottom: 17px;
            padding: 22px 18px;
            border-radius: 14px;
        }

        .market-eyebrow {
            gap: 7px;
            margin-bottom: 10px;
            font-size: 9px;
            letter-spacing: 0.85px;
        }

        .market-eyebrow-icon {
            width: 25px;
            height: 25px;
            font-size: 11px;
        }

        .market-header h1 {
            font-size: 26px;
            letter-spacing: -0.6px;
        }

        .market-header-content > p {
            margin-top: 8px;
            font-size: 13px;
            line-height: 1.75;
        }

        .market-header-points {
            gap: 9px;
            margin-top: 15px;
        }

        .market-header-points span {
            font-size: 11px;
        }

        .market-search-panel {
            margin-bottom: 22px;
            padding: 17px 15px;
            border-radius: 13px;
        }

        .market-search-heading {
            margin-bottom: 15px;
        }

        .market-search-heading h2 {
            font-size: 17px;
        }

        .market-search-heading p {
            font-size: 12px;
            line-height: 1.65;
        }

        .market-search-heading-icon {
            flex-basis: 34px;
            width: 34px;
            height: 34px;
            font-size: 13px;
        }

        .market-search-form {
            flex-direction: column;
            align-items: stretch;
            gap: 13px;
        }

        .market-search-input,
        .market-category-input {
            flex: 1 1 auto;
            width: 100%;
        }

        .market-input-group label {
            margin-bottom: 6px;
            font-size: 12px;
        }

        .market-input-wrapper,
        .market-input-wrapper input,
        .market-input-wrapper select {
            min-height: 45px;
        }

        .market-input-wrapper input,
        .market-input-wrapper select {
            font-size: 14px;
        }

        .market-search-actions {
            width: 100%;
        }

        .market-search-button {
            min-height: 45px;
            padding: 0 13px;
            font-size: 12px;
        }

        .market-results-heading {
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
        }

        .market-results-heading h2 {
            font-size: 19px;
        }

        .market-results-heading > div:first-child p {
            font-size: 12px;
            line-height: 1.6;
        }

        .market-results-count {
            gap: 7px;
            padding: 7px;
        }

        .market-results-count-icon {
            width: 29px;
            height: 29px;
            font-size: 11px;
        }

        .market-results-count strong {
            font-size: 14px;
        }

        .market-results-count small {
            max-width: 76px;
            font-size: 9px;
        }

        .market-services-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
        }

        .market-service-card {
            padding: 18px 16px 0;
            border-radius: 13px;
        }

        .market-service-icon {
            width: 43px;
            height: 43px;
            border-radius: 11px;
            font-size: 17px;
        }

        .market-approved-badge {
            padding: 6px 9px;
            font-size: 10px;
        }

        .market-service-title-row {
            margin-top: 15px;
        }

        .market-service-title-row h3 {
            font-size: 18px;
        }

        .market-category-row {
            margin-top: 10px;
            font-size: 11px;
        }

        .market-description {
            min-height: 0;
            margin-top: 12px;
        }

        .market-description p {
            font-size: 13px;
            line-height: 1.75;
        }

        .market-service-details {
            gap: 9px;
            margin-top: 15px;
        }

        .market-detail-box {
            min-height: 69px;
            gap: 8px;
            padding: 10px 9px;
            border-radius: 9px;
        }

        .market-detail-icon {
            flex-basis: 29px;
            width: 29px;
            height: 29px;
            font-size: 11px;
        }

        .market-detail-label {
            font-size: 9px;
        }

        .market-detail-content strong {
            font-size: 12px;
        }

        .market-card-footer {
            gap: 8px;
            margin: 17px -16px 0;
            padding: 13px 16px;
        }

        .market-provider {
            gap: 8px;
        }

        .market-provider-avatar {
            flex-basis: 35px;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            font-size: 14px;
        }

        .market-provider-info > span {
            font-size: 9px;
        }

        .market-provider-info strong {
            font-size: 12px;
        }

        .market-view-link {
            gap: 6px;
            min-height: 36px;
            padding: 8px 9px;
            font-size: 11px;
        }

        .market-view-link i {
            font-size: 10px;
        }

        .market-empty-state {
            padding: 40px 17px;
            border-radius: 13px;
        }

        .market-empty-state h3 {
            font-size: 20px;
        }

        .market-empty-state > p {
            font-size: 13px;
        }

        .market-bottom-note {
            gap: 9px;
            margin-top: 18px;
            padding: 12px;
        }

        .market-bottom-note p {
            font-size: 11px;
        }

        .market-pagination {
            justify-content: flex-start;
            margin-top: 20px;
            padding: 10px;
        }
    }

    @media (max-width: 360px) {
        .market-results-count {
            flex-direction: column;
            align-items: flex-start;
        }

        .market-card-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .market-view-link {
            align-self: flex-end;
        }

        .market-detail-box {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .market-page *,
        .market-page *::before,
        .market-page *::after {
            transition-duration: 0.01ms !important;
            animation-duration: 0.01ms !important;
        }
    }
</style>
@endpush
