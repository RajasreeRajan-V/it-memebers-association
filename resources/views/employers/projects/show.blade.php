@extends('layouts.app')

@section('content')

{{-- Styles come FIRST so the page never paints with the layout's global styles (fixes the button flash) --}}
<style>
    .detail-wrapper {
        --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;

        --fs-xs: 12px;
        --fs-sm: 13px;
        --fs-base: 14px;
        --fs-md: 16px;
        --fs-lg: 18px;
        --fs-title: 26px;

        --fw-regular: 400;
        --fw-medium: 500;
        --fw-semibold: 600;
        --fw-bold: 700;

        --dt-primary: #2563eb;
        --dt-primary-soft: #eef4ff;
        --dt-heading: #0f172a;
        --dt-text: #475569;
        --dt-muted: #8391a5;
        --dt-border: #e3e9f1;

        --dt-shadow-md: 0 6px 18px rgba(15, 23, 42, .07), 0 14px 32px rgba(15, 23, 42, .05);

        max-width: 800px;
        margin: 0 auto;
        padding: 40px 20px 56px;
        font-family: var(--font-sans);
        font-size: var(--fs-base);
        line-height: 1.6;
        font-weight: var(--fw-regular);
        color: var(--dt-text);
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
    }

    .detail-wrapper *,
    .detail-wrapper *::before,
    .detail-wrapper *::after {
        box-sizing: border-box;
    }

    .detail-wrapper button,
    .detail-wrapper input,
    .detail-wrapper select,
    .detail-wrapper textarea {
        font-family: var(--font-sans);
    }

    /* ================= HEADER ================= */

    .detail-wrapper .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .detail-wrapper .detail-header > div:first-child {
        flex: 1 1 320px;
        min-width: 0;
    }

    .detail-wrapper .back-link {
        display: flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
        margin-bottom: 12px;
        color: #64748b;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        text-decoration: none;
        transition: color .2s ease;
    }

    .detail-wrapper .back-link:hover {
        color: var(--dt-primary);
    }

    .detail-wrapper .detail-header h1 {
        display: inline;
        margin: 0 10px 0 0;
        padding: 0;
        color: var(--dt-heading);
        font-family: var(--font-sans);
        font-size: var(--fs-title);
        font-weight: var(--fw-bold);
        line-height: 1.3;
        letter-spacing: -.025em;
        overflow-wrap: anywhere;
    }

    .detail-wrapper .detail-actions {
        display: flex;
        align-items: center;
        flex-shrink: 0;
        gap: 10px;
    }

    .detail-wrapper .detail-actions form {
        margin: 0;
        padding: 0;
    }

    /* ================= ALERT ================= */

    .detail-wrapper .alert-success {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 20px;
        padding: 13px 16px;
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #bbf0d9;
        border-radius: 12px;
        font-size: var(--fs-base);
        font-weight: var(--fw-medium);
        line-height: 1.5;
    }

    /* ================= BADGE ================= */

    .detail-wrapper .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: var(--fs-xs);
        font-weight: var(--fw-semibold);
        line-height: 1;
        vertical-align: middle;
        box-shadow: none;
        text-transform: none;
        letter-spacing: normal;
    }

    .detail-wrapper .badge-green {
        color: #047857;
        background: #ecfdf5;
        border-color: #bbf0d9;
    }

    .detail-wrapper .badge-gray {
        color: #64748b;
        background: #f1f5f9;
        border-color: #e2e8f0;
    }

    /* ================= DETAIL CARD ================= */

    .detail-wrapper .detail-card {
        margin-bottom: 24px;
        padding: 32px;
        background: #fff;
        border: 1px solid var(--dt-border);
        border-radius: 18px;
        box-shadow: var(--dt-shadow-md);
    }

    .detail-wrapper .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 24px;
    }

    .detail-wrapper .detail-item {
        display: flex;
        flex-direction: column;
        gap: 5px;
        min-width: 0;
        padding: 14px 16px;
        background: #fafbfd;
        border: 1px solid #eef2f7;
        border-radius: 12px;
        transition: border-color .2s ease, background-color .2s ease;
    }

    .detail-wrapper .detail-item:hover {
        background: #fff;
        border-color: #d6e2fd;
    }

    .detail-wrapper .detail-label {
        color: var(--dt-muted);
        font-size: var(--fs-xs);
        font-weight: var(--fw-semibold);
        line-height: 1.3;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .detail-wrapper .detail-value {
        color: var(--dt-heading);
        font-size: var(--fs-md);
        font-weight: var(--fw-semibold);
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .detail-wrapper .detail-section {
        margin-bottom: 24px;
        padding-top: 22px;
        border-top: 1px solid #f1f5f9;
    }

    /* ================= SKILLS ================= */

    .detail-wrapper .skill-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .detail-wrapper .skill-tag {
        display: inline-flex;
        align-items: center;
        min-height: 32px;
        padding: 0 14px;
        color: #2f5fc4;
        background: var(--dt-primary-soft);
        border: 1px solid #d6e2fd;
        border-radius: 999px;
        font-size: var(--fs-sm);
        font-weight: var(--fw-semibold);
        line-height: 1.3;
    }

    /* ================= DESCRIPTION / FOOTER ================= */

    .detail-wrapper .detail-description {
        margin: 10px 0 0;
        color: #5b6b80;
        font-size: var(--fs-base);
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .detail-wrapper .detail-footer {
        padding-top: 18px;
        color: var(--dt-muted);
        font-size: var(--fs-sm);
        border-top: 1px solid #f1f5f9;
    }

    /* ================= BUTTONS =================
       Fully scoped + every property that a global .btn / .btn-danger
       might set is declared here, so nothing leaks in and nothing animates on load. */

    .detail-wrapper .btn {
        -webkit-appearance: none;
        appearance: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: auto;
        min-height: 40px;
        margin: 0;
        padding: 0 18px;
        border: 1px solid transparent;
        border-radius: 10px;
        box-shadow: none;
        text-shadow: none;
        text-transform: none;
        letter-spacing: normal;
        font-family: inherit;
        font-size: var(--fs-base);
        font-weight: var(--fw-semibold);
        line-height: 1;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transform: none;
        /* only colour properties animate (was: all) */
        transition: color .2s ease, background-color .2s ease, border-color .2s ease;
    }

    .detail-wrapper .btn-secondary {
        color: #475569;
        background: #fff;
        border-color: #dbe3ee;
    }

    .detail-wrapper .btn-secondary:hover,
    .detail-wrapper .btn-secondary:focus-visible {
        color: var(--dt-primary);
        background: var(--dt-primary-soft);
        border-color: #bfd3fb;
        box-shadow: none;
        transform: none;
    }

    .detail-wrapper .btn-danger {
        color: #dc2626;
        background: #fff;
        border-color: #fecaca;
    }

    .detail-wrapper .btn-danger:hover,
    .detail-wrapper .btn-danger:focus-visible {
        color: #b91c1c;
        background: #fef2f2;
        border-color: #fca5a5;
        box-shadow: none;
        transform: none;
    }

    .detail-wrapper .btn:active {
        box-shadow: none;
        transform: none;
    }

    /* ================= RESPONSIVE ================= */

    @media (max-width: 767px) {

        .detail-wrapper {
            padding: 22px 14px 48px;
        }

        .detail-wrapper .detail-header h1 {
            font-size: 22px;
        }

        .detail-wrapper .detail-card {
            padding: 20px 16px;
            border-radius: 16px;
        }

        .detail-wrapper .detail-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .detail-wrapper .detail-actions {
            width: 100%;
        }

        .detail-wrapper .detail-actions form {
            flex: 1;
        }

        .detail-wrapper .detail-actions .btn {
            flex: 1;
            width: 100%;
            min-height: 44px;
        }

        .detail-wrapper .detail-actions > .btn {
            flex: 1;
        }
    }

    @media (hover: none) {

        .detail-wrapper .detail-item:hover {
            background: #fafbfd;
            border-color: #eef2f7;
        }
    }
</style>

<div class="detail-wrapper">

    <div class="detail-header">
        <div>
            <a href="{{ route('employer.projects.index') }}" class="back-link">&larr; Back to Projects</a>
            <h1>{{ $project->title }}</h1>
            <span class="badge badge-{{ $project->status == 'open' ? 'green' : 'gray' }}">{{ ucfirst($project->status) }}</span>
        </div>
        <div class="detail-actions">
            <a href="{{ route('employer.projects.edit', $project) }}" class="btn btn-secondary">Edit</a>
            <form action="{{ route('employer.projects.destroy', $project) }}" method="POST"
                  onsubmit="return confirm('Delete this project? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="detail-card">
        <div class="detail-grid">
            <div class="detail-item">
                <span class="detail-label">Budget Type</span>
                <span class="detail-value">{{ ucfirst($project->project_type) }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Budget</span>
                <span class="detail-value">{{ $project->budget }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Duration</span>
                <span class="detail-value">{{ $project->duration }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Experience Level</span>
                <span class="detail-value">{{ $project->experience_level ? ucfirst($project->experience_level) : '—' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Submission Deadline</span>
                <span class="detail-value">{{ optional($project->deadline)->format('M d, Y') ?: '—' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Location</span>
                <span class="detail-value">{{ collect([$project->city, $project->district, $project->state, $project->country])->filter()->implode(', ') }}</span>
            </div>
        </div>

        @if ($project->skills)
            <div class="detail-section">
                <span class="detail-label">Required Skills</span>
                <div class="skill-tags">
                    @foreach (explode(',', $project->skills) as $skill)
                        <span class="skill-tag">{{ trim($skill) }}</span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="detail-section">
            <span class="detail-label">Description</span>
            <p class="detail-description">{{ $project->description }}</p>
        </div>

        <div class="detail-footer">
            Posted on {{ $project->created_at->format('M d, Y') }}
        </div>
    </div>

    {{-- ================= PROPOSALS FROM EMPLOYEES ================= --}}
    {{-- Requires the controller to eager-load: $project->load(['applications.applicant']) --}}
    @include('employers.projects._proposals', ['project' => $project])

</div>

@endsection