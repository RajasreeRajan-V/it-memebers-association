
{{-- resources/views/employees/legal-help/partials/request-details.blade.php --}}

@push('styles')
<style>
/* =========================================================
   LEGAL REQUEST DETAILS — SCOPED PROFESSIONAL DESIGN
========================================================= */

.legal-details {
    --details-primary: #2563eb;
    --details-text: #172554;
    --details-muted: #7b8ba8;
    --details-border: #e5edf8;

    width: 100%;
    min-width: 0;
    padding: 23px;
    color: var(--details-text);
    background: #fff;
    overflow-wrap: anywhere;
}

.legal-details *,
.legal-details *::before,
.legal-details *::after {
    box-sizing: border-box;
}

.legal-details-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--details-border);
}

.legal-details-heading {
    display: flex;
    align-items: flex-start;
    gap: 13px;
    min-width: 0;
}

.legal-details-document-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 14px;
    background: #eaf1ff;
    color: var(--details-primary);
}

.legal-details-document-icon svg {
    width: 22px;
    height: 22px;
}

.legal-details-request-label {
    margin: 1px 0 5px;
    color: var(--details-muted);
    font-size: 12px;
    line-height: 1.5;
}

.legal-details-request-number {
    display: block;
    color: var(--details-text);
    font-size: 15px;
    font-weight: 600;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.legal-details-issue {
    margin: 19px 0 0;
    color: #253858;
    font-size: 17px;
    font-weight: 600;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.legal-details-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    max-width: 100%;
    flex-shrink: 0;
    padding: 8px 11px;
    border: 1px solid transparent;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.legal-details-status svg {
    width: 14px;
    height: 14px;
    flex-shrink: 0;
}

.legal-details-status.green {
    border-color: #c7f0d8;
    background: #ecfdf3;
    color: #15803d;
}

.legal-details-status.blue {
    border-color: #d7e6ff;
    background: #eff6ff;
    color: #245ed0;
}

.legal-details-status.orange {
    border-color: #fde4b3;
    background: #fff7e6;
    color: #b76a08;
}

.legal-details-status.gray {
    border-color: #e2e8f0;
    background: #f1f5f9;
    color: #64748b;
}

/* Timeline */

.legal-details-section-title {
    display: flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 20px;
    color: #253858;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.5;
}

.legal-details-section-title svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    color: var(--details-primary);
}

.legal-details-timeline {
    position: relative;
    display: grid;
    gap: 0;
    margin: 23px 0 0;
    padding: 0;
    list-style: none;
}

.legal-details-timeline-item {
    position: relative;
    display: grid;
    grid-template-columns: 31px minmax(0, 1fr);
    gap: 12px;
    min-width: 0;
    padding-bottom: 25px;
}

.legal-details-timeline-item:last-child {
    padding-bottom: 0;
}

.legal-details-timeline-track {
    position: relative;
    display: flex;
    justify-content: center;
}

.legal-details-timeline-track::after {
    position: absolute;
    top: 33px;
    bottom: -1px;
    left: 50%;
    width: 2px;
    background: #e3eaf5;
    content: "";
    transform: translateX(-50%);
}

.legal-details-timeline-item:last-child .legal-details-timeline-track::after {
    display: none;
}

.legal-details-timeline-icon {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 31px;
    height: 31px;
    border-radius: 50%;
    color: #fff;
}

.legal-details-timeline-icon svg {
    width: 16px;
    height: 16px;
}

.legal-details-timeline-icon.completed {
    background: #20b968;
    box-shadow: 0 3px 8px rgba(32, 185, 104, .15);
}

.legal-details-timeline-icon.in_progress {
    background: var(--details-primary);
    box-shadow: 0 3px 8px rgba(37, 99, 235, .15);
}

.legal-details-timeline-icon.pending {
    border: 1px solid #dce5f1;
    background: #f1f5f9;
    color: #94a3b8;
}

.legal-details-timeline-content {
    min-width: 0;
    padding-top: 3px;
}

.legal-details-timeline-title {
    margin: 0;
    color: #253858;
    font-size: 13px;
    font-weight: 600;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.legal-details-timeline-description {
    margin: 4px 0 0;
    color: #667995;
    font-size: 12px;
    line-height: 1.75;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.legal-details-timeline-date {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-top: 7px;
    color: #91a0b8;
    font-size: 11px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.legal-details-timeline-date svg {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
}

/* Empty timeline */

.legal-details-empty {
    padding: 17px;
    border: 1px dashed #dce5f3;
    border-radius: 12px;
    color: var(--details-muted);
    background: #fafcff;
    font-size: 12px;
    line-height: 1.7;
}

/* Documents */

.legal-details-documents {
    margin-top: 25px;
    padding: 15px;
    border: 1px solid #dce9ff;
    border-radius: 13px;
    background: linear-gradient(145deg, #f6f9ff, #fbfdff);
}

.legal-details-documents-heading {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 13px;
    color: var(--details-text);
    font-size: 12px;
    font-weight: 600;
}

.legal-details-documents-heading svg {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    color: var(--details-primary);
}

.legal-details-document-list {
    display: grid;
    gap: 8px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.legal-details-document-item {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
    padding: 11px;
    border: 1px solid #e6edf8;
    border-radius: 11px;
    background: #fff;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.legal-details-document-item:hover {
    border-color: #c9dcff;
    box-shadow: 0 3px 9px rgba(37, 99, 235, .05);
}

.legal-details-pdf-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 39px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #fff0f0;
    color: #e5484d;
}

.legal-details-pdf-icon svg {
    width: 20px;
    height: 20px;
}

.legal-details-document-info {
    flex: 1;
    min-width: 0;
}

.legal-details-document-name {
    display: block;
    color: var(--details-primary);
    font-size: 12px;
    font-weight: 500;
    line-height: 1.6;
    text-decoration: none;
    overflow-wrap: anywhere;
    word-break: break-word;
}

.legal-details-document-name:hover {
    color: #1d4ed8;
    text-decoration: underline;
}

.legal-details-document-size {
    display: block;
    margin-top: 3px;
    color: #8a9bb5;
    font-size: 10px;
    line-height: 1.5;
}

.legal-details-document-open {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 8px;
    color: var(--details-primary);
    transition: background .2s ease;
}

.legal-details-document-open:hover {
    background: #edf4ff;
}

.legal-details-document-open svg {
    width: 17px;
    height: 17px;
}

/* Mobile */

@media (max-width: 767px) {
    .legal-details {
        padding: 17px;
    }

    .legal-details-header {
        gap: 9px;
        padding-bottom: 17px;
    }

    .legal-details-heading {
        gap: 10px;
    }

    .legal-details-document-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
    }

    .legal-details-request-label {
        font-size: 11px;
    }

    .legal-details-request-number {
        font-size: 13px;
    }

    .legal-details-issue {
        margin-top: 15px;
        font-size: 15px;
    }

    .legal-details-status {
        gap: 5px;
        padding: 7px 8px;
        font-size: 10px;
    }

    .legal-details-timeline {
        margin-top: 20px;
    }

    .legal-details-timeline-item {
        grid-template-columns: 28px minmax(0, 1fr);
        gap: 10px;
        padding-bottom: 22px;
    }

    .legal-details-timeline-icon {
        width: 28px;
        height: 28px;
    }

    .legal-details-timeline-track::after {
        top: 30px;
    }

    .legal-details-documents {
        margin-top: 21px;
        padding: 12px;
    }

    .legal-details-document-item {
        gap: 8px;
        padding: 9px;
    }
}

@media (max-width: 380px) {
    .legal-details {
        padding: 13px;
    }

    .legal-details-header {
        flex-wrap: wrap;
    }

    .legal-details-status {
        margin-left: 48px;
    }

    .legal-details-document-name {
        font-size: 11px;
    }
}
</style>
@endpush

@php
    $statusKey = strtolower((string) ($legalRequest->status_color ?? 'gray'));

    $allowedStatusColors = ['gray', 'orange', 'blue', 'green'];

    $statusColor = in_array($statusKey, $allowedStatusColors, true)
        ? $statusKey
        : 'gray';
@endphp

<div class="legal-details">

    {{-- Request header --}}
    <div class="legal-details-header">

        <div class="legal-details-heading">

            <div class="legal-details-document-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                    <path d="M13 2v7h7"/>
                    <path d="M8 14h8M8 18h5"/>
                </svg>
            </div>

            <div style="min-width:0;">
                <p class="legal-details-request-label">Request ID</p>

                <span class="legal-details-request-number">
                    {{ $legalRequest->request_number }}
                </span>
            </div>

        </div>

        <span class="legal-details-status {{ $statusColor }}">
            @if($statusColor === 'green')
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="m5 12 4 4L19 6"/>
                </svg>
            @elseif($statusColor === 'orange')
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            @else
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4M12 16h.01"/>
                </svg>
            @endif

            {{ $legalRequest->status_label }}
        </span>

    </div>

    <h3 class="legal-details-issue">
        {{ $legalRequest->issue_title }}
    </h3>

    {{-- Request timeline --}}
    <ol class="legal-details-timeline"
        aria-label="Request progress timeline">

        @forelse($legalRequest->timelines as $step)
            @php
                $stepStatus = strtolower((string) $step->status);

                $validStepStatuses = [
                    'completed',
                    'in_progress',
                    'pending',
                ];

                if (!in_array($stepStatus, $validStepStatuses, true)) {
                    $stepStatus = 'pending';
                }
            @endphp

            <li class="legal-details-timeline-item">

                <div class="legal-details-timeline-track">
                    <span class="legal-details-timeline-icon {{ $stepStatus }}">

                        @if($stepStatus === 'completed')
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2.4"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-label="Completed">
                                <path d="m5 12 4 4L19 6"/>
                            </svg>

                        @elseif($stepStatus === 'in_progress')
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-label="In progress">
                                <circle cx="12" cy="12" r="8"/>
                                <path d="M12 8v4l2.5 1.5"/>
                            </svg>

                        @else
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-label="Pending">
                                <circle cx="12" cy="12" r="8"/>
                            </svg>
                        @endif

                    </span>
                </div>

                <div class="legal-details-timeline-content">

                    <h4 class="legal-details-timeline-title">
                        {{ $step->title }}
                    </h4>

                    @if($step->description)
                        <p class="legal-details-timeline-description">
                            {{ $step->description }}
                        </p>
                    @endif

                    <p class="legal-details-timeline-date">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 11h18"/>
                        </svg>

                        <time datetime="{{ $step->created_at->toIso8601String() }}">
                            {{ $step->created_at->format('d M Y, h:i A') }}
                        </time>
                    </p>

                </div>
            </li>

        @empty
            <li class="legal-details-empty">
                No timeline updates are available yet.
            </li>
        @endforelse

    </ol>

    {{-- Uploaded documents --}}
    @if($legalRequest->documents->count())
        <section class="legal-details-documents"
                 aria-label="Uploaded documents">

            <h4 class="legal-details-documents-heading">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <path d="m21.4 11.1-8.5 8.5a6 6 0 0 1-8.5-8.5l9.2-9.2a4 4 0 0 1 5.7 5.7L10 17.4a2 2 0 0 1-2.8-2.8l8.5-8.5"/>
                </svg>

                Uploaded Documents
            </h4>

            <ul class="legal-details-document-list">

                @foreach($legalRequest->documents as $document)
                    <li class="legal-details-document-item">

                        <span class="legal-details-pdf-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7"
                                 stroke-linecap="round" stroke-linejoin="round">
                                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/>
                                <path d="M13 2v7h7"/>
                                <path d="M8 14h8M8 18h5"/>
                            </svg>
                        </span>

                        <div class="legal-details-document-info">

                            <a href="{{ Storage::disk('public')->url($document->file_path) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="legal-details-document-name">
                                {{ $document->file_name }}
                            </a>

                            <span class="legal-details-document-size">
                                {{ $document->file_size_human }}
                            </span>

                        </div>

                        <a href="{{ Storage::disk('public')->url($document->file_path) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="legal-details-document-open"
                           aria-label="Open {{ $document->file_name }}"
                           title="Open document">

                            <svg viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.8"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 aria-hidden="true">
                                <path d="M14 3h7v7"/>
                                <path d="M10 14 21 3"/>
                                <path d="M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/>
                            </svg>

                        </a>

                    </li>
                @endforeach

            </ul>
        </section>
    @endif

</div>
