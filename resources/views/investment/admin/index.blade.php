@extends('admin.layout.app')
@section('title', 'Investment review')

@push('styles')
<style>
    .ir-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    .ir-head h1 {
        margin: 0 0 0.3rem;
        font-size: 1.45rem;
        font-weight: 700;
        color: #1a1a2e;
        letter-spacing: -0.3px;
    }

    .ir-head p {
        margin: 0;
        font-size: 0.9rem;
        color: #8a8fa8;
        max-width: 620px;
        line-height: 1.55;
    }

    .ir-alert {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 1.2rem;
        margin-bottom: 1.25rem;
        border-radius: 10px;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        font-size: 0.9rem;
    }

    .ir-alert i { color: #10b981; }

    /* ===== Status tabs ===== */
    .ir-tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .ir-tab {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.5rem 0.95rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #5a5f7a;
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 999px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ir-tab:hover {
        color: #4a6cf7;
        border-color: #4a6cf7;
        background: rgba(74, 108, 247, 0.05);
    }

    .ir-tab .ir-tab-count {
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        color: #5a5f7a;
        background: #f0f2f5;
        border-radius: 999px;
    }

    .ir-tab.active {
        color: #fff;
        background: #4a6cf7;
        border-color: #4a6cf7;
        box-shadow: 0 4px 12px rgba(74, 108, 247, 0.3);
    }

    .ir-tab.active .ir-tab-count {
        color: #4a6cf7;
        background: #fff;
    }

    /* ===== Card ===== */
    .ir-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        padding: 1.5rem;
        margin-bottom: 1.1rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .ir-card:hover {
        box-shadow: 0 8px 24px rgba(74, 108, 247, 0.08);
        border-color: #d5ddf5;
    }

    .ir-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.1rem;
    }

    .ir-card-top h2 {
        margin: 0 0 0.45rem;
        font-size: 1.15rem;
        font-weight: 650;
        color: #1a1a2e;
        letter-spacing: -0.2px;
    }

    .ir-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem 1rem;
        font-size: 0.82rem;
        color: #8a8fa8;
    }

    .ir-meta span {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .ir-meta i { color: #b0b5c8; font-size: 0.75rem; }

    /* ===== Status badge ===== */
    .ir-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.8rem;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.2px;
        border-radius: 999px;
        background: #f0f2f5;
        color: #5a5f7a;
        white-space: nowrap;
    }

    .ir-badge::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .ir-badge.b-pending  { background: #fff7e6; color: #b45309; }
    .ir-badge.b-approved { background: #ecfdf5; color: #047857; }
    .ir-badge.b-rejected { background: #fef2f2; color: #b91c1c; }

    /* ===== Info grid ===== */
    .ir-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 0.75rem;
        margin-bottom: 1rem;
    }

    .ir-tile {
        padding: 0.8rem 0.95rem;
        background: #f8f9fb;
        border: 1px solid #eef0f6;
        border-radius: 10px;
    }

    .ir-label {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 0.3rem;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        color: #8a8fa8;
    }

    .ir-label i { font-size: 0.7rem; color: #b0b5c8; }

    .ir-value {
        font-size: 0.9rem;
        font-weight: 500;
        color: #1a1a2e;
        line-height: 1.5;
    }

    .ir-value small {
        display: block;
        margin-top: 0.15rem;
        font-size: 0.8rem;
        font-weight: 400;
        color: #6b7090;
    }

    .ir-yes { color: #047857; }
    .ir-no  { color: #b91c1c; }

    /* ===== Text blocks ===== */
    .ir-block {
        margin-bottom: 1rem;
    }

    .ir-block p {
        margin: 0;
        font-size: 0.9rem;
        color: #3d4259;
        line-height: 1.65;
    }

    .ir-reject-note {
        display: flex;
        gap: 0.7rem;
        padding: 0.85rem 1rem;
        margin-bottom: 1rem;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 10px;
        color: #991b1b;
        font-size: 0.88rem;
        line-height: 1.55;
    }

    .ir-reject-note i { margin-top: 0.15rem; }
    .ir-reject-note strong { display: block; font-size: 0.75rem; letter-spacing: 0.4px; text-transform: uppercase; margin-bottom: 0.15rem; }

    /* ===== Documents ===== */
    .ir-docs {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .ir-doc {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.4rem 0.8rem;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    a.ir-doc {
        color: #4a6cf7;
        background: rgba(74, 108, 247, 0.08);
        border: 1px solid rgba(74, 108, 247, 0.18);
    }

    a.ir-doc:hover {
        background: #4a6cf7;
        color: #fff;
    }

    span.ir-doc {
        color: #a5aabf;
        background: #f5f6f9;
        border: 1px dashed #dfe3ee;
        font-weight: 500;
    }

    /* ===== Actions ===== */
    .ir-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: center;
        margin-top: 1.1rem;
        padding-top: 1.1rem;
        border-top: 1px solid #f0f2f5;
    }

    .ir-actions form { margin: 0; }

    .ir-reject-form {
        display: flex;
        gap: 0.5rem;
        flex: 1;
        min-width: 280px;
        align-items: center;
    }

    .ir-reject-form input[type="text"] {
        flex: 1;
        min-width: 0;
        font: inherit;
        font-size: 0.85rem;
        padding: 0.55rem 0.85rem;
        border: 1px solid #e9edf4;
        border-radius: 8px;
        background: #f8f9fb;
        color: #1a1a2e;
        transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    }

    .ir-reject-form input[type="text"]:focus {
        outline: none;
        border-color: #4a6cf7;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(74, 108, 247, 0.12);
    }

    .ir-reject-form input[type="text"]::placeholder { color: #a5aabf; }

    .ir-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font: inherit;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.55rem 1.1rem;
        border: 1px solid transparent;
        border-radius: 8px;
        color: #fff;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .ir-btn i { font-size: 0.8rem; }

    .ir-btn-ok {
        background: #10b981;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
    }

    .ir-btn-ok:hover {
        background: #059669;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        transform: translateY(-1px);
    }

    .ir-btn-danger {
        background: #ef4444;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.25);
    }

    .ir-btn-danger:hover {
        background: #dc2626;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        transform: translateY(-1px);
    }

    /* ===== Empty state ===== */
    .ir-empty {
        text-align: center;
        padding: 3rem 1.5rem;
        background: #fff;
        border: 1px dashed #d5ddf5;
        border-radius: 14px;
        color: #8a8fa8;
    }

    .ir-empty i {
        display: block;
        margin-bottom: 1rem;
        font-size: 2.5rem;
        color: #c5cbe0;
    }

    .ir-empty p { margin: 0; font-size: 0.95rem; font-weight: 500; }

    /* ===== Pagination ===== */
    .ir-pagination {
        margin-top: 1.5rem;
        display: flex;
        justify-content: center;
    }

    .ir-pagination nav > div:first-child { display: none; }

    .ir-pagination nav > div {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.82rem;
        color: #8a8fa8;
    }

    .ir-pagination nav a,
    .ir-pagination nav span[aria-current="page"] span,
    .ir-pagination nav span[aria-disabled="true"] span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 0.5rem;
        margin: 0 2px;
        border-radius: 8px;
        border: 1px solid #e9edf4;
        background: #fff;
        color: #5a5f7a;
        font-size: 0.82rem;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ir-pagination nav a:hover {
        border-color: #4a6cf7;
        color: #4a6cf7;
        background: rgba(74, 108, 247, 0.05);
    }

    .ir-pagination nav span[aria-current="page"] span {
        background: #4a6cf7;
        border-color: #4a6cf7;
        color: #fff;
        box-shadow: 0 2px 8px rgba(74, 108, 247, 0.3);
    }

    .ir-pagination nav span[aria-disabled="true"] span {
        opacity: 0.4;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .ir-card { padding: 1.15rem; }
        .ir-actions { flex-direction: column; align-items: stretch; }
        .ir-reject-form { min-width: 0; }
        .ir-btn { justify-content: center; }
    }
</style>
@endpush

@section('content')

    <div class="ir-head">
        <div>
            <h1>Investment review</h1>
            <p>Check eligibility, ownership and project information before publishing to investors.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="ir-alert">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('status') }}
        </div>
    @endif

    {{-- Status tabs --}}
    <div class="ir-tabs">
        @foreach (\App\Models\InvestmentOpportunity::STATUS_LABELS as $k => $label)
            <a class="ir-tab {{ $status === $k ? 'active' : '' }}"
               href="{{ route('admin.investments.index', ['status' => $k]) }}">
                {{ $label }}
                <span class="ir-tab-count">{{ $counts[$k] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    @forelse ($opportunities as $o)
        <div class="ir-card">

            <div class="ir-card-top">
                <div>
                    <h2>{{ $o->title }}</h2>
                    <div class="ir-meta">
                        <span><i class="fa-solid fa-user-tag"></i> {{ $o->owner_type_label }}</span>
                        <span><i class="fa-solid fa-user"></i> {{ $o->owner->name ?? 'Unknown' }}</span>
                        @if (!empty($o->owner->email))
                            <span><i class="fa-solid fa-envelope"></i> {{ $o->owner->email }}</span>
                        @endif
                        @if ($o->startupProfile)
                            <span><i class="fa-solid fa-rocket"></i> {{ $o->startupProfile->startup_name }}</span>
                        @endif
                    </div>
                </div>

                <span class="ir-badge b-{{ $o->status }}">{{ $o->status_label }}</span>
            </div>

            <div class="ir-grid">
                <div class="ir-tile">
                    <div class="ir-label"><i class="fa-solid fa-industry"></i> Industry / stage</div>
                    <div class="ir-value">{{ $o->industry }} · {{ $o->stage_label }}</div>
                </div>

                <div class="ir-tile">
                    <div class="ir-label"><i class="fa-solid fa-coins"></i> Funding</div>
                    <div class="ir-value">
                        {{ $o->formatted_amount }}
                        <small>{{ $o->funds_purpose }}</small>
                    </div>
                </div>

                <div class="ir-tile">
                    <div class="ir-label"><i class="fa-solid fa-shield-halved"></i> Ownership confirmed</div>
                    <div class="ir-value {{ $o->ownership_confirmed ? 'ir-yes' : 'ir-no' }}">
                        <i class="fa-solid {{ $o->ownership_confirmed ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
                        {{ $o->ownership_confirmed ? 'Yes' : 'No' }}
                    </div>
                </div>
            </div>

            <div class="ir-block">
                <div class="ir-label"><i class="fa-solid fa-align-left"></i> Summary</div>
                <p>{{ $o->summary }}</p>
            </div>

            @if ($o->traction)
                <div class="ir-block">
                    <div class="ir-label"><i class="fa-solid fa-chart-line"></i> Traction</div>
                    <p>{{ $o->traction }}</p>
                </div>
            @endif

            <div class="ir-block">
                <div class="ir-label"><i class="fa-solid fa-paperclip"></i> Documents</div>
                <div class="ir-docs">
                    @if ($o->pitch_deck_path)
                        <a class="ir-doc" href="{{ route('admin.investments.documents.download', [$o, 'pitch_deck']) }}">
                            <i class="fa-solid fa-file-powerpoint"></i> Pitch deck
                        </a>
                    @else
                        <span class="ir-doc"><i class="fa-solid fa-file-powerpoint"></i> No pitch deck</span>
                    @endif

                    @if ($o->confidential_document_path)
                        <a class="ir-doc" href="{{ route('admin.investments.documents.download', [$o, 'confidential']) }}">
                            <i class="fa-solid fa-lock"></i> Confidential
                        </a>
                    @else
                        <span class="ir-doc"><i class="fa-solid fa-lock"></i> No confidential file</span>
                    @endif
                </div>
            </div>

            @if ($o->rejection_reason)
                <div class="ir-reject-note">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <strong>Rejection reason</strong>
                        {{ $o->rejection_reason }}
                    </div>
                </div>
            @endif

            @if (in_array($o->status, ['pending', 'approved']))
                <div class="ir-actions">
                    @if ($o->status === 'pending')
                        <form method="POST" action="{{ route('admin.investments.approve', $o) }}">
                            @csrf
                            <button type="submit" class="ir-btn ir-btn-ok">
                                <i class="fa-solid fa-check"></i> Approve &amp; publish
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.investments.reject', $o) }}" class="ir-reject-form">
                        @csrf
                        <input type="text" name="rejection_reason" placeholder="Reason shown to the owner" required>
                        <button type="submit" class="ir-btn ir-btn-danger">
                            <i class="fa-solid fa-xmark"></i>
                            {{ $o->status === 'approved' ? 'Unpublish & reject' : 'Reject' }}
                        </button>
                    </form>
                </div>
            @endif

        </div>
    @empty
        <div class="ir-empty">
            <i class="fa-solid fa-circle-check"></i>
            <p>Nothing in this list.</p>
        </div>
    @endforelse

    @if ($opportunities->hasPages())
        <div class="ir-pagination">
            {{ $opportunities->links() }}
        </div>
    @endif

@endsection