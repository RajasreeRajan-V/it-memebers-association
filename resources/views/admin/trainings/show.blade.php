@extends('admin.layout.app')

@section('title', 'Review Training')

@section('content')

<style>
    /* =========================================
       TRAINING REVIEW - MINIMAL ADMIN UI
    ========================================= */

    .td-page {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 24px;
        color: #1e293b;
        font-family: inherit;
    }

    .td-page * {
        box-sizing: border-box;
    }

    /* Back link */

    .td-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 18px;
        color: #64748b;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .td-back:hover {
        color: #2563eb;
    }

    /* Alerts */

    .td-alert {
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

    .td-alert i {
        margin-top: 3px;
    }

    .td-alert-error {
        border-color: #fecaca;
        background: #fef2f2;
        color: #b91c1c;
    }

    /* Layout */

    .td-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        align-items: start;
    }

    @media (min-width: 1024px) {
        .td-grid {
            grid-template-columns: 1fr 360px;
        }
    }

    .td-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
        min-width: 0;
    }

    /* Cards */

    .td-card {
        overflow: hidden;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #ffffff;
    }

    .td-card-body {
        padding: 20px;
    }

    .td-card-title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 14px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 600;
    }

    .td-card-title i {
        color: #3376f2;
        font-size: 13px;
    }

    /* Hero */

    .td-thumb {
        display: block;
        width: 100%;
        height: 260px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .td-thumb-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 200px;
        background: linear-gradient(135deg, #eef4ff 0%, #dbeafe 100%);
        color: #3376f2;
        font-size: 44px;
    }

    .td-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 8px;
    }

    .td-title {
        margin: 0;
        color: #0f172a;
        font-size: 21px;
        font-weight: 600;
        line-height: 1.4;
        letter-spacing: -0.3px;
        overflow-wrap: anywhere;
    }

    .td-submitted {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin: 0 0 16px;
        color: #64748b;
        font-size: 12.5px;
    }

    .td-submitted strong {
        color: #334155;
        font-weight: 500;
    }

    .td-short {
        margin: 0 0 12px;
        color: #334155;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.7;
    }

    .td-full {
        margin: 0;
        color: #475569;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    /* Status */

    .td-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 6px 10px;
        border: 1px solid transparent;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .td-status-pending_approval { border-color: #fde68a; background: #fffbeb; color: #92400e; }
    .td-status-approved         { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
    .td-status-published        { border-color: #bbf7d0; background: #f0fdf4; color: #166534; }
    .td-status-rejected         { border-color: #fecaca; background: #fef2f2; color: #b91c1c; }
    .td-status-unknown          { border-color: #e2e8f0; background: #f8fafc; color: #475569; }

    /* Lists */

    .td-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .td-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        color: #475569;
        font-size: 13px;
        line-height: 1.65;
        overflow-wrap: anywhere;
    }

    .td-list li i {
        margin-top: 4px;
        flex-shrink: 0;
        font-size: 12px;
    }

    .td-list-green li i { color: #16a34a; }
    .td-list-blue li i  { color: #3376f2; }

    /* Curriculum */

    .td-module {
        margin-bottom: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #ffffff;
        overflow: hidden;
    }

    .td-module:last-child {
        margin-bottom: 0;
    }

    .td-module summary {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 16px;
        color: #1e293b;
        font-size: 13px;
        font-weight: 600;
        list-style: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .td-module summary::-webkit-details-marker {
        display: none;
    }

    .td-module summary:hover {
        background: #fbfdff;
    }

    .td-module-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        border: 1px solid #dbeafe;
        border-radius: 6px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 12px;
        font-weight: 600;
    }

    .td-module-name {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .td-module-meta {
        color: #94a3b8;
        font-size: 11.5px;
        font-weight: 500;
        white-space: nowrap;
    }

    .td-module summary .td-caret {
        color: #94a3b8;
        font-size: 11px;
        transition: transform 0.2s ease;
    }

    .td-module[open] summary .td-caret {
        transform: rotate(180deg);
    }

    .td-module[open] summary {
        border-bottom: 1px solid #f1f5f9;
    }

    .td-sessions {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin: 0;
        padding: 14px 16px;
        list-style: none;
        background: #fbfdff;
    }

    .td-session {
        display: flex;
        align-items: flex-start;
        gap: 11px;
    }

    .td-session-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        flex-shrink: 0;
        border-radius: 6px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 11px;
    }

    .td-session-title {
        color: #1e293b;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.5;
    }

    .td-session-desc {
        margin: 2px 0 0;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.6;
    }

    .td-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 6px;
    }

    .td-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border: 1px solid #e2e8f0;
        border-radius: 5px;
        background: #ffffff;
        color: #475569;
        font-size: 11px;
        font-weight: 500;
    }

    .td-tag-video { border-color: #bfdbfe; background: #eff6ff; color: #1d4ed8; }
    .td-tag-pdf   { border-color: #fecaca; background: #fef2f2; color: #b91c1c; }

    /* Info list */

    .td-info {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .td-info li {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }

    .td-info li:first-child {
        padding-top: 0;
    }

    .td-info li:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .td-info-label {
        flex-shrink: 0;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 500;
    }

    .td-info-value {
        color: #1e293b;
        font-weight: 500;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* Live details */

    .td-live-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 10px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .td-live-row:last-child {
        margin-bottom: 0;
    }

    .td-live-row i {
        width: 14px;
        margin-top: 4px;
        flex-shrink: 0;
        color: #94a3b8;
        font-size: 12px;
        text-align: center;
    }

    .td-live-row a {
        color: #2563eb;
        text-decoration: none;
    }

    .td-live-row a:hover {
        text-decoration: underline;
    }

    /* Decision */

    .td-decision-text {
        margin: 0 0 14px;
        color: #64748b;
        font-size: 13px;
        line-height: 1.65;
    }

    .td-decision-text.success {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #166534;
    }

    .td-decision-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .td-decision-actions form {
        margin: 0;
    }

    .td-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        min-height: 40px;
        padding: 8px 16px;
        border: 1px solid transparent;
        border-radius: 6px;
        background: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .td-btn:focus-visible {
        outline: 3px solid rgba(37, 99, 235, 0.16);
        outline-offset: 2px;
    }

    .td-btn-approve {
        border-color: #16a34a;
        background: #16a34a;
        color: #ffffff;
    }

    .td-btn-approve:hover {
        border-color: #15803d;
        background: #15803d;
    }

    .td-btn-reject {
        border-color: #fecaca;
        color: #b91c1c;
    }

    .td-btn-reject:hover {
        border-color: #fca5a5;
        background: #fef2f2;
    }

    .td-btn-publish {
        border-color: #3376f2;
        background: #3376f2;
        color: #ffffff;
    }

    .td-btn-publish:hover {
        border-color: #2563eb;
        background: #2563eb;
    }

    .td-btn-warning {
        border-color: #fde68a;
        color: #92400e;
    }

    .td-btn-warning:hover {
        border-color: #fcd34d;
        background: #fffbeb;
    }

    .td-btn-cancel {
        border-color: #e2e8f0;
        color: #475569;
    }

    .td-btn-cancel:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .td-btn-danger {
        border-color: #dc2626;
        background: #dc2626;
        color: #ffffff;
    }

    .td-btn-danger:hover {
        border-color: #b91c1c;
        background: #b91c1c;
    }

    /* Modal */

    .td-modal {
        position: fixed;
        inset: 0;
        z-index: 1100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(15, 23, 42, 0.45);
    }

    .td-modal.open {
        display: flex;
    }

    .td-modal-box {
        width: 100%;
        max-width: 440px;
        padding: 22px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #ffffff;
        box-shadow: 0 20px 50px rgba(15, 23, 42, 0.18);
        animation: tdModalIn 0.18s ease;
    }

    @keyframes tdModalIn {
        from { opacity: 0; transform: translateY(8px) scale(0.98); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .td-modal-head {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
    }

    .td-modal-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border: 1px solid #fecaca;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
        font-size: 15px;
    }

    .td-modal-title {
        margin: 0;
        color: #0f172a;
        font-size: 15px;
        font-weight: 600;
    }

    .td-modal-sub {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 12.5px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .td-label {
        display: block;
        margin-bottom: 6px;
        color: #64748b;
        font-size: 12px;
        font-weight: 500;
    }

    .td-textarea {
        display: block;
        width: 100%;
        min-height: 100px;
        padding: 9px 11px;
        margin-bottom: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.6;
        resize: vertical;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .td-textarea::placeholder {
        color: #94a3b8;
    }

    .td-textarea:focus {
        border-color: #3376f2;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, 0.12);
    }

    .td-modal-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .td-modal-actions .td-btn {
        width: auto;
        min-height: 36px;
        padding: 7px 14px;
    }

    /* Responsive */

    @media (max-width: 768px) {
        .td-page {
            padding: 20px 14px;
        }

        .td-card-body {
            padding: 16px;
        }

        .td-thumb {
            height: 190px;
        }

        .td-title {
            font-size: 18px;
        }
    }

    @media (max-width: 480px) {
        .td-page {
            padding: 16px 10px;
        }
    }
</style>

@php
    $statusKey = strtolower(trim($training->status ?? ''));

    $statusMeta = [
        'pending_approval' => ['label' => 'Pending Approval', 'icon' => 'fa-regular fa-clock'],
        'approved'         => ['label' => 'Approved',         'icon' => 'fa-solid fa-circle-check'],
        'published'        => ['label' => 'Published',        'icon' => 'fa-solid fa-globe'],
        'rejected'         => ['label' => 'Rejected',         'icon' => 'fa-solid fa-circle-xmark'],
    ];

    $meta = $statusMeta[$statusKey] ?? null;

    $meetingLink    = $training->meeting_link;
    $meetingIsLink  = $meetingLink && \Illuminate\Support\Str::startsWith($meetingLink, ['http://', 'https://']);
@endphp

<div class="td-page">

    <a href="{{ route('admin.trainings.index') }}" class="td-back">
        <i class="fa-solid fa-arrow-left"></i> Back to list
    </a>

    @if(session('success'))
        <div class="td-alert" role="status">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="td-alert td-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    @if($training->status === 'rejected' && $training->rejection_reason)
        <div class="td-alert td-alert-error" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span><strong>Previous rejection reason:</strong> {{ $training->rejection_reason }}</span>
        </div>
    @endif

    <div class="td-grid">

        {{-- ===================== MAIN COLUMN ===================== --}}
        <div class="td-col">

            {{-- Overview --}}
            <div class="td-card">

                @if($training->thumbnail)
                    <img src="{{ tln_media_url($training->thumbnail) }}"
                         alt="{{ $training->title }}"
                         class="td-thumb">
                @else
                    <div class="td-thumb-placeholder"><i class="fa-solid fa-book-open"></i></div>
                @endif

                <div class="td-card-body">

                    <div class="td-top">
                        <h1 class="td-title">{{ $training->title }}</h1>

                        @if($meta)
                            <span class="td-status td-status-{{ $statusKey }}">
                                <i class="{{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                            </span>
                        @else
                            <span class="td-status td-status-unknown">
                                {{ ucfirst(str_replace('_', ' ', $statusKey ?: 'unknown')) }}
                            </span>
                        @endif
                    </div>

                    <p class="td-submitted">
                        <i class="fa-regular fa-user"></i>
                        Submitted by <strong>{{ $training->mentor->name ?? '—' }}</strong>
                        on {{ optional($training->submitted_at)->format('d M Y, h:i A') ?? '—' }}
                    </p>

                    @if($training->short_description)
                        <p class="td-short">{{ $training->short_description }}</p>
                    @endif

                    @if($training->full_description)
                        <p class="td-full">{{ $training->full_description }}</p>
                    @endif

                </div>
            </div>

            {{-- Outcomes --}}
            @if($training->outcomes->count())
                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title"><i class="fa-solid fa-graduation-cap"></i> What Students Will Learn</h3>

                        <ul class="td-list td-list-green">
                            @foreach($training->outcomes as $o)
                                <li><i class="fa-solid fa-circle-check"></i><span>{{ $o->outcome }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Requirements --}}
            @if($training->requirements->count())
                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title"><i class="fa-solid fa-list-check"></i> Requirements</h3>

                        <ul class="td-list td-list-blue">
                            @foreach($training->requirements as $r)
                                <li><i class="fa-solid fa-circle-dot"></i><span>{{ $r->requirement }}</span></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Curriculum --}}
            @if($training->modules->count())
                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title">
                            <i class="fa-solid fa-layer-group"></i>
                            Curriculum ({{ $training->modules->count() }} {{ \Illuminate\Support\Str::plural('module', $training->modules->count()) }})
                        </h3>

                        @foreach($training->modules as $mi => $module)
                            <details class="td-module" @if($loop->first) open @endif>

                                <summary>
                                    <span class="td-module-num">{{ $mi + 1 }}</span>
                                    <span class="td-module-name">{{ $module->title }}</span>
                                    <span class="td-module-meta">
                                        {{ $module->sessions->count() }} {{ \Illuminate\Support\Str::plural('session', $module->sessions->count()) }}
                                    </span>
                                    <i class="fa-solid fa-chevron-down td-caret"></i>
                                </summary>

                                <ol class="td-sessions">
                                    @forelse($module->sessions as $session)
                                        <li class="td-session">
                                            <span class="td-session-icon"><i class="fa-regular fa-circle-play"></i></span>

                                            <div>
                                                <div class="td-session-title">{{ $session->title }}</div>

                                                @if($session->description)
                                                    <p class="td-session-desc">{{ $session->description }}</p>
                                                @endif

                                                @if($session->video_path || $session->pdf_path)
                                                    <div class="td-tags">
                                                        @if($session->video_path)
                                                            <span class="td-tag td-tag-video"><i class="fa-solid fa-video"></i> Video attached</span>
                                                        @endif
                                                        @if($session->pdf_path)
                                                            <span class="td-tag td-tag-pdf"><i class="fa-solid fa-file-pdf"></i> PDF attached</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </li>
                                    @empty
                                        <li class="td-session-desc">No sessions in this module.</li>
                                    @endforelse
                                </ol>

                            </details>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- ===================== SIDE COLUMN ===================== --}}
        <div class="td-col">

            {{-- Decision --}}
            @if($training->status === 'pending_approval')

                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title"><i class="fa-solid fa-gavel"></i> Decision</h3>
                        <p class="td-decision-text">Approve this training or send it back to the mentor with a reason.</p>

                        <div class="td-decision-actions">
                            <form action="{{ route('admin.trainings.approve', $training) }}" method="POST">
                                @csrf
                                <button type="submit" class="td-btn td-btn-approve">
                                    <i class="fa-solid fa-check"></i> Approve
                                </button>
                            </form>

                            <button type="button" class="td-btn td-btn-reject" onclick="openTdModal('tdRejectModal')">
                                <i class="fa-solid fa-xmark"></i> Reject
                            </button>
                        </div>
                    </div>
                </div>

            @elseif($training->status === 'approved')

                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title"><i class="fa-solid fa-gavel"></i> Decision</h3>
                        <p class="td-decision-text">This training is approved. Publish it to make it visible to students.</p>

                        <div class="td-decision-actions">
                            <form action="{{ route('admin.trainings.publish', $training) }}" method="POST">
                                @csrf
                                <button type="submit" class="td-btn td-btn-publish">
                                    <i class="fa-solid fa-globe"></i> Publish
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @elseif($training->status === 'published')

                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title"><i class="fa-solid fa-gavel"></i> Decision</h3>
                        <p class="td-decision-text success">
                            <i class="fa-solid fa-circle-check"></i> Published and visible to students.
                        </p>

                        <div class="td-decision-actions">
                            <form action="{{ route('admin.trainings.unpublish', $training) }}" method="POST">
                                @csrf
                                <button type="submit" class="td-btn td-btn-warning">
                                    <i class="fa-solid fa-eye-slash"></i> Unpublish
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            @endif

            {{-- Details --}}
            <div class="td-card">
                <div class="td-card-body">
                    <h3 class="td-card-title"><i class="fa-solid fa-circle-info"></i> Training Details</h3>

                    <ul class="td-info">
                        <li><span class="td-info-label">Category</span><span class="td-info-value">{{ $training->category ?: '—' }}</span></li>
                        <li><span class="td-info-label">Technology</span><span class="td-info-value">{{ $training->technology ?: '—' }}</span></li>
                        <li><span class="td-info-label">Level</span><span class="td-info-value">{{ $training->level ? ucfirst($training->level) : '—' }}</span></li>
                        <li><span class="td-info-label">Type</span><span class="td-info-value">{{ $training->training_type ? ucfirst($training->training_type) : '—' }}</span></li>
                        <li><span class="td-info-label">Duration</span><span class="td-info-value">{{ $training->duration ?: '—' }}</span></li>
                        <li><span class="td-info-label">Total Sessions</span><span class="td-info-value">{{ $training->total_sessions ?? '—' }}</span></li>
                        <li>
                            <span class="td-info-label">Start – End</span>
                            <span class="td-info-value">
                                {{ optional($training->start_date)->format('d M Y') ?? '—' }} –
                                {{ optional($training->end_date)->format('d M Y') ?? '—' }}
                            </span>
                        </li>
                        <li><span class="td-info-label">Max Participants</span><span class="td-info-value">{{ $training->max_participants ?? 'Unlimited' }}</span></li>
                        <li><span class="td-info-label">Certificate</span><span class="td-info-value">{{ $training->certificate_enabled ? 'Yes' : 'No' }}</span></li>
                    </ul>
                </div>
            </div>

            {{-- Live details --}}
            @if($training->training_type !== 'recorded')
                <div class="td-card">
                    <div class="td-card-body">
                        <h3 class="td-card-title"><i class="fa-solid fa-tower-broadcast"></i> Live Details</h3>

                        <div class="td-live-row">
                            <i class="fa-solid fa-display"></i>
                            <span>{{ $training->platform ?: '—' }}</span>
                        </div>

                        <div class="td-live-row">
                            <i class="fa-solid fa-link"></i>
                            <span>
                                @if($meetingIsLink)
                                    <a href="{{ $meetingLink }}" target="_blank" rel="noopener noreferrer">{{ $meetingLink }}</a>
                                @else
                                    {{ $meetingLink ?: '—' }}
                                @endif
                            </span>
                        </div>

                        <div class="td-live-row">
                            <i class="fa-regular fa-calendar"></i>
                            <span>{{ $training->schedule ?: '—' }}</span>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>

{{-- Reject modal --}}
@if($training->status === 'pending_approval')
    <div class="td-modal"
         id="tdRejectModal"
         role="dialog"
         aria-modal="true"
         onclick="if (event.target === this) closeTdModal(this.id)">

        <div class="td-modal-box">

            <div class="td-modal-head">
                <span class="td-modal-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <div>
                    <h4 class="td-modal-title">Reject Training</h4>
                    <p class="td-modal-sub">{{ $training->title }}</p>
                </div>
            </div>

            <form action="{{ route('admin.trainings.reject', $training) }}" method="POST">
                @csrf

                <label class="td-label" for="tdReason">Rejection Reason *</label>
                <textarea name="rejection_reason"
                          id="tdReason"
                          class="td-textarea"
                          required
                          placeholder="Explain what the mentor needs to change..."></textarea>

                <div class="td-modal-actions">
                    <button type="button" class="td-btn td-btn-cancel" onclick="closeTdModal('tdRejectModal')">
                        Cancel
                    </button>
                    <button type="submit" class="td-btn td-btn-danger">Confirm Rejection</button>
                </div>
            </form>

        </div>
    </div>
@endif

<script>
    function openTdModal(id) {
        var modal = document.getElementById(id);
        if (!modal) return;

        modal.classList.add('open');

        var field = modal.querySelector('textarea');
        if (field) field.focus();
    }

    function closeTdModal(id) {
        var modal = document.getElementById(id);
        if (modal) modal.classList.remove('open');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;

        document.querySelectorAll('.td-modal.open').forEach(function (modal) {
            modal.classList.remove('open');
        });
    });
</script>

@endsection