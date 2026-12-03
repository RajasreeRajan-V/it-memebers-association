@extends('admin.layout.app')

@section('title', 'Service Review Queue')
@section('page-title', 'Service Review Queue')
@section('page-subtitle', $services->total() . ' pending')

@push('styles')
<style>
    /* Prevent long unbroken text from stretching the page */
    .sr-page,
    .sr-page * {
        min-width: 0;
    }

    .sr-page {
        max-width: 100%;
    }

    /* ===== Header ===== */
    .sr-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .sr-header h1 {
        margin: 0 0 0.25rem;
        font-size: 1.5rem;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.4px;
    }

    .sr-header p {
        margin: 0;
        font-size: 0.88rem;
        color: #8a8fa8;
    }

    .sr-count {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #3b5bdb;
        background: #eef2ff;
        border: 1px solid #dbe4ff;
        border-radius: 999px;
    }

    .sr-alert {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 1.2rem;
        margin-bottom: 1.25rem;
        font-size: 0.9rem;
        color: #065f46;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        animation: srSlide 0.3s ease;
    }

    .sr-alert i { color: #10b981; font-size: 1.05rem; }

    @keyframes srSlide {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ===== Card ===== */
    .sr-card {
        position: relative;
        margin-bottom: 1.25rem;
        padding: 1.6rem 1.6rem 1.4rem 1.85rem;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
        overflow: hidden;
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .sr-card::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 4px;
        background: linear-gradient(180deg, #4a6cf7, #7c93ff);
    }

    .sr-card:hover {
        border-color: #d5ddf5;
        box-shadow: 0 10px 28px rgba(74, 108, 247, 0.09);
    }

    .sr-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
    }

    .sr-title-wrap {
        flex: 1;
    }

    .sr-category {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 0.55rem;
        padding: 0.25rem 0.65rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        color: #3b5bdb;
        background: #eef2ff;
        border-radius: 6px;
    }

    .sr-title {
        margin: 0 0 0.7rem;
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1.3;
        color: #111827;
        letter-spacing: -0.3px;
        overflow-wrap: anywhere;
    }

    .sr-by {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.85rem;
        color: #6b7090;
    }

    .sr-avatar {
        width: 30px;
        height: 30px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #4a6cf7, #7c93ff);
        border-radius: 50%;
    }

    .sr-by strong {
        font-weight: 600;
        color: #1f2540;
    }

    .sr-price {
        flex-shrink: 0;
        text-align: right;
        padding: 0.7rem 1.1rem;
        background: #f6f8ff;
        border: 1px solid #e3e9ff;
        border-radius: 12px;
    }

    .sr-price small {
        display: block;
        margin-bottom: 0.1rem;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #8a8fa8;
    }

    .sr-price strong {
        font-size: 1.35rem;
        font-weight: 700;
        color: #3b5bdb;
        letter-spacing: -0.3px;
    }

    /* ===== Info tiles ===== */
    .sr-tiles {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.25rem;
    }

    .sr-tile {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        padding: 0.75rem 0.9rem;
        background: #f8f9fb;
        border: 1px solid #eef0f6;
        border-radius: 10px;
    }

    .sr-tile-icon {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        color: #4a6cf7;
        background: #fff;
        border: 1px solid #e3e9ff;
        border-radius: 9px;
    }

    .sr-tile-label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #8a8fa8;
    }

    .sr-tile-value {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1f2540;
        overflow-wrap: anywhere;
    }

    /* ===== Sections ===== */
    .sr-section {
        margin-bottom: 1.15rem;
    }

    .sr-section-label {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 0.5rem;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        color: #8a8fa8;
    }

    .sr-section-label i { color: #b0b5c8; font-size: 0.72rem; }

    .sr-description {
        margin: 0;
        font-size: 0.92rem;
        line-height: 1.7;
        color: #3d4259;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .sr-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }

    .sr-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.75rem;
        font-size: 0.78rem;
        font-weight: 500;
        color: #3b5bdb;
        background: #eef2ff;
        border: 1px solid #dbe4ff;
        border-radius: 999px;
        overflow-wrap: anywhere;
    }

    .sr-chip i { font-size: 0.65rem; }

    .sr-policy {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.85rem;
        font-size: 0.85rem;
        color: #3d4259;
        background: #f8f9fb;
        border: 1px solid #eef0f6;
        border-radius: 8px;
        overflow-wrap: anywhere;
    }

    .sr-policy i { color: #8a8fa8; }

    .sr-portfolio {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.95rem;
        font-size: 0.83rem;
        font-weight: 600;
        color: #3b5bdb;
        text-decoration: none;
        background: #fff;
        border: 1px solid #c9d6ff;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .sr-portfolio:hover {
        color: #fff;
        background: #4a6cf7;
        border-color: #4a6cf7;
    }

    /* ===== Actions ===== */
    .sr-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        margin-top: 1.25rem;
        padding-top: 1.25rem;
        border-top: 1px solid #f0f2f5;
    }

    .sr-actions form { margin: 0; }

    .sr-reject-form {
        display: flex;
        flex: 1;
        align-items: center;
        gap: 0.5rem;
        min-width: 280px;
    }

    .sr-reject-form input[type="text"] {
        flex: 1;
        padding: 0.6rem 0.9rem;
        font: inherit;
        font-size: 0.85rem;
        color: #111827;
        background: #f8f9fb;
        border: 1px solid #e3e7f0;
        border-radius: 8px;
        transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    }

    .sr-reject-form input[type="text"]:focus {
        outline: none;
        background: #fff;
        border-color: #4a6cf7;
        box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.12);
    }

    .sr-reject-form input[type="text"]::placeholder { color: #a5aabf; }

    .sr-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.6rem 1.15rem;
        font: inherit;
        font-size: 0.85rem;
        font-weight: 600;
        color: #fff;
        white-space: nowrap;
        cursor: pointer;
        border: 1px solid transparent;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .sr-btn i { font-size: 0.8rem; }

    .sr-btn-approve {
        background: #10b981;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
    }

    .sr-btn-approve:hover {
        background: #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.32);
        transform: translateY(-1px);
    }

    .sr-btn-reject {
        background: #ef4444;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
    }

    .sr-btn-reject:hover {
        background: #dc2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.32);
        transform: translateY(-1px);
    }

    /* ===== Empty state ===== */
    .sr-empty {
        padding: 3.5rem 1.5rem;
        text-align: center;
        color: #8a8fa8;
        background: #fff;
        border: 1px dashed #d5ddf5;
        border-radius: 14px;
    }

    .sr-empty i {
        display: block;
        margin-bottom: 1rem;
        font-size: 2.6rem;
        color: #c5cbe0;
    }

    .sr-empty p { margin: 0; font-size: 0.95rem; font-weight: 500; }

    /* ===== Pagination ===== */
    .sr-pagination {
        display: flex;
        justify-content: center;
        margin-top: 1.5rem;
    }

    .sr-pagination nav > div:first-child { display: none; }

    .sr-pagination nav > div {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.82rem;
        color: #8a8fa8;
    }

    .sr-pagination nav a,
    .sr-pagination nav span[aria-current="page"] span,
    .sr-pagination nav span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        margin: 0 2px;
        padding: 0 0.5rem;
        font-size: 0.82rem;
        font-weight: 500;
        color: #5a5f7a;
        text-decoration: none;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .sr-pagination nav a:hover {
        color: #4a6cf7;
        border-color: #4a6cf7;
        background: rgba(74, 108, 247, 0.05);
    }

    .sr-pagination nav span[aria-current="page"] span {
        color: #fff;
        background: #4a6cf7;
        border-color: #4a6cf7;
        box-shadow: 0 2px 8px rgba(74, 108, 247, 0.3);
    }

    .sr-pagination nav span[aria-disabled="true"] span {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
        .sr-card { padding: 1.2rem 1.1rem 1.1rem 1.35rem; }
        .sr-top { flex-direction: column; }
        .sr-price { text-align: left; }
        .sr-actions { flex-direction: column; align-items: stretch; }
        .sr-reject-form { min-width: 0; }
        .sr-btn { justify-content: center; }
    }
</style>
@endpush

@section('content')
<div class="sr-page">

    <div class="sr-header">
        <div>
            <h1>Review Queue</h1>
            <p>Check each service before it is published to clients.</p>
        </div>
        <span class="sr-count">
            <i class="fas fa-inbox"></i>
            {{ $services->total() }} pending {{ Str::plural('service', $services->total()) }}
        </span>
    </div>

    @if (session('status'))
        <div class="sr-alert">
            <i class="fas fa-check-circle"></i>
            {{ session('status') }}
        </div>
    @endif

    @forelse ($services as $s)
        @php
            $initial = mb_strtoupper(mb_substr(trim($s->user->name ?? 'U'), 0, 1));
            $skills = collect(explode(',', (string) $s->skills))
                ->map(fn ($skill) => trim($skill))
                ->filter()
                ->values();
        @endphp

        <div class="sr-card">

            <div class="sr-top">
                <div class="sr-title-wrap">
                    <span class="sr-category">
                        <i class="fas fa-folder"></i> {{ $s->category }}
                    </span>
                    <h2 class="sr-title">{{ $s->title }}</h2>
                    <div class="sr-by">
                        <span class="sr-avatar">{{ $initial }}</span>
                        <span>Submitted by <strong>{{ $s->user->name ?? 'Unknown' }}</strong></span>
                    </div>
                </div>

                <div class="sr-price">
                    <small>Price</small>
                    <strong>{{ is_numeric($s->price) ? number_format($s->price) : $s->price }}</strong>
                </div>
            </div>

            <div class="sr-tiles">
                <div class="sr-tile">
                    <span class="sr-tile-icon"><i class="fas fa-clock"></i></span>
                    <div>
                        <span class="sr-tile-label">Delivery</span>
                        <span class="sr-tile-value">{{ $s->delivery_days }} {{ Str::plural('day', (int) $s->delivery_days) }}</span>
                    </div>
                </div>

                <div class="sr-tile">
                    <span class="sr-tile-icon"><i class="fas fa-rotate"></i></span>
                    <div>
                        <span class="sr-tile-label">Revisions</span>
                        <span class="sr-tile-value">{{ $s->revision_policy ?: 'Not specified' }}</span>
                    </div>
                </div>
            </div>

            <div class="sr-section">
                <div class="sr-section-label"><i class="fas fa-align-left"></i> Description</div>
                <p class="sr-description">{{ $s->description }}</p>
            </div>

            @if ($skills->isNotEmpty())
                <div class="sr-section">
                    <div class="sr-section-label"><i class="fas fa-layer-group"></i> Skills</div>
                    <div class="sr-chips">
                        @foreach ($skills as $skill)
                            <span class="sr-chip"><i class="fas fa-check"></i> {{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($s->portfolio_url)
                <div class="sr-section">
                    <a href="{{ $s->portfolio_url }}" target="_blank" rel="noopener" class="sr-portfolio">
                        <i class="fas fa-arrow-up-right-from-square"></i> View portfolio
                    </a>
                </div>
            @endif

            <div class="sr-actions">
                <form method="POST" action="{{ route('admin.services.approve', $s) }}">
                    @csrf
                    <button type="submit" class="sr-btn sr-btn-approve">
                        <i class="fas fa-check"></i> Approve
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.services.reject', $s) }}" class="sr-reject-form">
                    @csrf
                    <input type="text" name="rejection_reason" placeholder="Reason for rejection" required>
                    <button type="submit" class="sr-btn sr-btn-reject">
                        <i class="fas fa-xmark"></i> Reject
                    </button>
                </form>
            </div>

        </div>
    @empty
        <div class="sr-empty">
            <i class="fas fa-circle-check"></i>
            <p>Nothing to review — the queue is all caught up.</p>
        </div>
    @endforelse

    @if ($services->hasPages())
        <div class="sr-pagination">
            {{ $services->links() }}
        </div>
    @endif

</div>
@endsection